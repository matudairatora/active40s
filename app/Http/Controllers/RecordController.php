<?php

namespace App\Http\Controllers;

use App\Models\ExerciseRecord;
use App\Models\MealRecord;
use App\Models\Record;
use App\Models\UserProfile;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class RecordController extends Controller
{
    /**
     * ダッシュボード（見る・ほかの画面へ移動する専用）
     */
    public function index()
    {
        $userId = Auth::id();
        $today = today()->toDateString();

        // 今日の食事・運動カロリー
        $todayMealCalories = MealRecord::where('user_id', $userId)
            ->where('recorded_date', $today)
            ->sum('calories');

        $todayExercises = ExerciseRecord::where('user_id', $userId)
            ->where('recorded_date', $today)
            ->orderBy('created_at')
            ->get();
        $todayExerciseCalories = $todayExercises->sum('calories_burned');

        // まだ記録していない食事の区分
        $recordedMealTypes = MealRecord::where('user_id', $userId)
            ->where('recorded_date', $today)
            ->distinct()
            ->pluck('meal_type')
            ->all();

        // プロフィールから目標カロリーを計算
        $profile = UserProfile::where('user_id', $userId)->first();
        $targetCalories = $profile ? (int) $profile->calcTargetCalories() : null;
        $availableCalories = $targetCalories ? $targetCalories + $todayExerciseCalories : null;

        // 体重・体調
        $latestWeightRecord = Record::where('user_id', $userId)
            ->whereNotNull('weight')
            ->orderBy('date', 'desc')
            ->first();
        $hasTodayRecord = Record::where('user_id', $userId)
            ->where('date', $today)
            ->exists();

        // 今月、何か1つでも記録した日の数
        $monthStart = today()->startOfMonth()->toDateString();
        $monthEnd = today()->endOfMonth()->toDateString();
        $monthRecordDays = collect()
            ->merge(Record::where('user_id', $userId)->whereBetween('date', [$monthStart, $monthEnd])->pluck('date')
                ->map(fn ($d) => Carbon::parse($d)->toDateString()))
            ->merge(MealRecord::where('user_id', $userId)->whereBetween('recorded_date', [$monthStart, $monthEnd])->pluck('recorded_date')
                ->map(fn ($d) => Carbon::parse($d)->toDateString()))
            ->merge(ExerciseRecord::where('user_id', $userId)->whereBetween('recorded_date', [$monthStart, $monthEnd])->pluck('recorded_date')
                ->map(fn ($d) => Carbon::parse($d)->toDateString()))
            ->unique()
            ->count();

        [$weightPrediction, $predictionMessage] = $this->predictWeight($profile);

        return view('dashboard', compact(
            'todayMealCalories', 'todayExerciseCalories', 'todayExercises', 'recordedMealTypes',
            'targetCalories', 'availableCalories',
            'latestWeightRecord', 'hasTodayRecord', 'monthRecordDays',
            'weightPrediction', 'predictionMessage',
            'profile'
        ));
    }

    /**
     * 体重・体調（入力と体重の推移）
     */
    public function body(Request $request)
    {
        $userId = Auth::id();

        $date = $request->query('date');
        try {
            $date = $date ? Carbon::createFromFormat('Y-m-d', $date)->toDateString() : today()->toDateString();
        } catch (\Throwable $e) {
            $date = today()->toDateString();
        }

        $record = Record::where('user_id', $userId)
            ->where('date', $date)
            ->first();

        $previousWeightRecord = Record::where('user_id', $userId)
            ->where('date', '<', $date)
            ->whereNotNull('weight')
            ->orderBy('date', 'desc')
            ->first();

        $weights = Record::where('user_id', $userId)
            ->whereNotNull('weight')
            ->orderBy('date')
            ->get()
            ->map(fn ($r) => [
                'date' => $r->date->format('Y-m-d'),
                'weight' => (float) $r->weight,
            ])
            ->values();

        $profile = UserProfile::where('user_id', $userId)->first();
        [$weightPrediction, $predictionMessage] = $this->predictWeight($profile);

        return view('body', compact(
            'date', 'record', 'previousWeightRecord', 'weights',
            'weightPrediction', 'predictionMessage', 'profile'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date'          => 'required|date',
            'weight'        => 'nullable|numeric|between:0,300',
            'practice_memo' => 'nullable|string|max:1000',
            'meal_memo'     => 'nullable|string|max:1000',
            'image'         => 'nullable|image|max:5120',
        ]);

        $values = [
            'weight'        => $validated['weight'] ?? null,
            'practice_memo' => $validated['practice_memo'] ?? null,
            'meal_memo'     => $validated['meal_memo'] ?? null,
            'fatigue'       => $request->input('fatigue'),
        ];

        // 写真は、新しく選んだときだけ差し替える（選ばなかったときは前の写真を残す）
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = uniqid() . '.jpg';
            $dir = storage_path('app/public/records');
            File::ensureDirectoryExists($dir);
            $img = imagecreatefromstring(file_get_contents($file->getRealPath()));
            $w = imagesx($img);
            $h = imagesy($img);
            $ratio = min(800/$w, 800/$h, 1);
            $nw = (int)($w * $ratio);
            $nh = (int)($h * $ratio);
            $resized = imagecreatetruecolor($nw, $nh);
            imagecopyresampled($resized, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
            imagejpeg($resized, $dir . '/' . $filename, 80);
            imagedestroy($img);
            imagedestroy($resized);
            $values['image_path'] = 'records/' . $filename;
        }

        Record::updateOrCreate(
            ['user_id' => Auth::id(), 'date' => $validated['date']],
            $values
        );

        return back()->with('success', 'お疲れ様！記録を保存しました');
    }

    public function destroy(Record $record)
    {
        if ($record->user_id !== Auth::id()) {
            abort(403);
        }
        if ($record->image_path) {
            File::delete(storage_path('app/public/' . $record->image_path));
        }
        $record->delete();
        return back()->with('success', '記録を削除しました');
    }

    /**
     * 4週間後の体重予測（計算のしかたは今までと同じ）
     *
     * @return array{0: float|null, 1: string|null}
     */
    private function predictWeight(?UserProfile $profile): array
    {
        if (! $profile) {
            return [null, null];
        }

        $fourWeeksAgo = today()->subDays(28)->toDateString();
        $tdee = $profile->calcTdee();

        $dailyRecords = MealRecord::where('user_id', Auth::id())
            ->where('recorded_date', '>=', $fourWeeksAgo)
            ->selectRaw('recorded_date, SUM(calories) as total_calories')
            ->groupBy('recorded_date')
            ->get();

        $exerciseRecords = ExerciseRecord::where('user_id', Auth::id())
            ->where('recorded_date', '>=', $fourWeeksAgo)
            ->selectRaw('recorded_date, SUM(calories_burned) as total_burned')
            ->groupBy('recorded_date')
            ->get()
            ->keyBy('recorded_date');

        $recordCount = $dailyRecords->count();

        if ($recordCount < 7) {
            return [null, 'あと' . (7 - $recordCount) . '日分の食事記録で表示されます'];
        }

        $totalBalance = 0;
        foreach ($dailyRecords as $day) {
            $burned = $exerciseRecords->get((string) $day->recorded_date)?->total_burned ?? 0;
            $totalBalance += $day->total_calories - ($tdee + $burned);
        }
        // 記録日数に基づいて28日分に換算
        $projected = $totalBalance / $recordCount * 28;
        $weightChange = round($projected / 7200, 1);

        return [round($profile->weight + $weightChange, 1), null];
    }
}
