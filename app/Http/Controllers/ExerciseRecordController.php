<?php

namespace App\Http\Controllers;

use App\Models\ExerciseRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExerciseRecordController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->get('date', today()->toDateString());
        $exercises = ExerciseRecord::where('user_id', Auth::id())
            ->where('recorded_date', $date)
            ->orderBy('created_at')
            ->get();

        $exerciseList = $this->getExerciseList();

        return view('exercises.index', compact('exercises', 'exerciseList', 'date'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'recorded_date'    => 'required|date',
            'exercise_name'    => 'required|string|max:100',
            'duration_minutes' => 'required|integer|min:1|max:600',
            'met_value'        => 'required|numeric|min:1|max:20',
            'calories_burned'  => 'required|integer|min:0',
        ]);

        $validated['user_id'] = Auth::id();

        ExerciseRecord::create($validated);

        return redirect()->route('exercises.index', ['date' => $validated['recorded_date']])
            ->with('success', '運動を記録しました。');
    }

    public function destroy(ExerciseRecord $exerciseRecord)
    {
        abort_if($exerciseRecord->user_id !== Auth::id(), 403);
        $date = $exerciseRecord->recorded_date;
        $exerciseRecord->delete();

        return redirect()->route('exercises.index', ['date' => $date])
            ->with('success', '削除しました。');
    }

    private function getExerciseList(): array
    {
        return [
            'スポーツ' => [
                ['name' => 'ゴルフ（歩き）',         'met' => 4.3],
                ['name' => '卓球',                   'met' => 4.0],
                ['name' => 'テニス（シングルス）',    'met' => 7.3],
                ['name' => 'テニス（ダブルス）',      'met' => 6.0],
                ['name' => 'バドミントン',            'met' => 5.5],
                ['name' => '水泳（クロール）',        'met' => 8.0],
                ['name' => '水泳（平泳ぎ）',          'met' => 5.3],
                ['name' => 'サッカー',               'met' => 7.0],
                ['name' => 'バスケットボール',        'met' => 6.5],
                ['name' => '野球',                   'met' => 5.0],
            ],
            '有酸素運動' => [
                ['name' => 'ウォーキング（普通）',    'met' => 3.5],
                ['name' => 'ウォーキング（速歩）',    'met' => 4.5],
                ['name' => 'ジョギング',              'met' => 7.0],
                ['name' => 'ランニング',              'met' => 9.0],
                ['name' => '自転車（普通）',          'met' => 4.0],
                ['name' => '自転車（速い）',          'met' => 6.0],
                ['name' => '縄跳び',                 'met' => 10.0],
                ['name' => 'エアロビクス',            'met' => 6.5],
                ['name' => '階段昇降',               'met' => 4.0],
            ],
            '筋トレ' => [
                ['name' => '筋トレ（中程度）',        'met' => 3.5],
                ['name' => 'スクワット',              'met' => 5.0],
                ['name' => '腕立て伏せ',              'met' => 3.8],
                ['name' => '腹筋',                   'met' => 3.8],
                ['name' => 'ダンベルトレーニング',    'met' => 3.5],
                ['name' => 'ベンチプレス',            'met' => 5.0],
                ['name' => 'デッドリフト',            'met' => 6.0],
                ['name' => 'ヨガ',                   'met' => 2.5],
                ['name' => 'ストレッチ',              'met' => 2.3],
            ],
        ];
    }
}