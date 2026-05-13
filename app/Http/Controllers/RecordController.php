<?php

namespace App\Http\Controllers;

use App\Models\Record;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class RecordController extends Controller
{
   public function index()
{
    $records = Record::where('user_id', Auth::id())
        ->orderBy('date', 'desc')
        ->get();

    $weights = $records->sortBy('date')->map(fn($r) => [
        'date' => $r->date->format('Y-m-d'),
        'weight' => $r->weight,
    ])->values();

    $today = today()->toDateString();

    // 今日の食事・運動カロリー
    $todayMealCalories = \App\Models\MealRecord::where('user_id', Auth::id())
        ->where('recorded_date', $today)
        ->sum('calories');

    $todayExerciseCalories = \App\Models\ExerciseRecord::where('user_id', Auth::id())
        ->where('recorded_date', $today)
        ->sum('calories_burned');

    // プロフィールから目標カロリーを計算
    $profile = \App\Models\UserProfile::where('user_id', Auth::id())->first();
    $targetCalories = $profile ? (int) $profile->calcTargetCalories() : null;
    $exerciseBonus = $todayExerciseCalories;
    $availableCalories = $targetCalories ? $targetCalories + $exerciseBonus : null;

    // 4週間の体重予測
$weightPrediction = null;
$predictionMessage = null;

if ($profile) {
    $fourWeeksAgo = today()->subDays(28)->toDateString();
    $tdee = $profile->calcTdee();

    $dailyRecords = \App\Models\MealRecord::where('user_id', Auth::id())
        ->where('recorded_date', '>=', $fourWeeksAgo)
        ->selectRaw('recorded_date, SUM(calories) as total_calories')
        ->groupBy('recorded_date')
        ->get();

    $exerciseRecords = \App\Models\ExerciseRecord::where('user_id', Auth::id())
        ->where('recorded_date', '>=', $fourWeeksAgo)
        ->selectRaw('recorded_date, SUM(calories_burned) as total_burned')
        ->groupBy('recorded_date')
        ->get()
        ->keyBy('recorded_date');

    $recordCount = $dailyRecords->count();

    if ($recordCount >= 7) {
        $totalBalance = 0;
        foreach ($dailyRecords as $day) {
            $burned = $exerciseRecords->get((string) $day->recorded_date)?->total_burned ?? 0;
            $balance = $day->total_calories - ($tdee + $burned);
            $totalBalance += $balance;
        }
        // 記録日数に基づいて28日分に換算
        $projected = $totalBalance / $recordCount * 28;
        $weightChange = round($projected / 7200, 1);
        $weightPrediction = round($profile->weight + $weightChange, 1);
    } else {
        $predictionMessage = '予測にはあと' . (7 - $recordCount) . '日分の食事記録が必要です';
    }
}

    return view('dashboard', compact(
            'records', 'weights',
            'todayMealCalories', 'todayExerciseCalories',
            'targetCalories', 'availableCalories',
            'weightPrediction', 'predictionMessage',
            'profile'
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

        $imagePath = null;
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
            $imagePath = 'records/' . $filename;
        }

        Record::updateOrCreate(
            ['user_id' => Auth::id(), 'date' => $validated['date']],
            [
                'weight'        => $validated['weight'] ?? null,
                'practice_memo' => $validated['practice_memo'] ?? null,
                'meal_memo'     => $validated['meal_memo'] ?? null,
                'image_path'    => $imagePath,
                'fatigue'          => $request->input('fatigue'),
            ]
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
}
