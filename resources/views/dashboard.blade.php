@php
    $weekdays = ['日', '月', '火', '水', '木', '金', '土'];
    $now = now();
    $mealLabels = ['breakfast' => '朝', 'lunch' => '昼', 'dinner' => '夜', 'snack' => '間食'];
    $missingMeals = collect($mealLabels)->except($recordedMealTypes)->values();

    if ($targetCalories) {
        $remaining = $availableCalories - $todayMealCalories;
        $isOver = $remaining < 0;
        $ratio = $availableCalories > 0 ? min(1, $todayMealCalories / $availableCalories) : 0;
        $circumference = 2 * M_PI * 56;
        $dash = round($circumference * $ratio, 1);
    }
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[13px] text-muted">{{ $now->format('n月j日') }}（{{ $weekdays[$now->dayOfWeek] }}）</p>
                <h1 class="text-[22px] font-bold">今日のようす</h1>
            </div>
            <a href="{{ route('calorie.profile.edit') }}" aria-label="プロフィール"
               class="flex h-11 w-11 items-center justify-center rounded-full border-[1.5px] border-line bg-white text-muted">
                <svg class="h-[22px] w-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c1-4 4-6 8-6s7 2 8 6"/></svg>
            </a>
        </div>
    </x-slot>

    <div class="flex flex-col gap-3">

        {{-- 今日のカロリー --}}
        <section aria-labelledby="kcal-h" class="card">
            <h2 id="kcal-h" class="card-title mb-3">今日のカロリー</h2>

            @if($targetCalories)
                <div class="flex items-center gap-4">
                    <div class="relative h-[136px] w-[136px] shrink-0">
                        <svg width="136" height="136" viewBox="0 0 136 136" role="img"
                             aria-label="食べてよい{{ number_format($availableCalories) }}kcalのうち{{ number_format($todayMealCalories) }}kcalを食べた">
                            <circle cx="68" cy="68" r="56" fill="none" stroke="#E3EFE8" stroke-width="12"/>
                            @if($dash > 0)
                                <circle cx="68" cy="68" r="56" fill="none" stroke="{{ $isOver ? '#DC2626' : '#F59E0B' }}" stroke-width="12"
                                        stroke-linecap="round" stroke-dasharray="{{ $dash }} {{ round($circumference, 1) }}" transform="rotate(-90 68 68)"/>
                            @endif
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            @if($isOver)
                                <span class="text-xs text-danger">オーバー</span>
                                <span class="font-num text-[30px] font-bold leading-tight text-danger">{{ number_format(abs($remaining)) }}</span>
                            @else
                                <span class="text-xs text-muted">あと</span>
                                <span class="font-num text-[32px] font-bold leading-tight text-brand">{{ number_format($remaining) }}</span>
                            @endif
                            <span class="text-xs text-muted">kcal</span>
                        </div>
                    </div>
                    <dl class="flex flex-1 flex-col gap-2">
                        <div class="flex items-center justify-between border-b border-divider pb-2">
                            <dt class="text-sm text-muted">目標</dt>
                            <dd class="font-num text-[17px] font-bold">{{ number_format($targetCalories) }}</dd>
                        </div>
                        <div class="flex items-center justify-between border-b border-divider pb-2">
                            <dt class="flex items-center gap-1.5 text-sm text-meal"><span class="h-2 w-2 rounded-full bg-meal-bar"></span>食事</dt>
                            <dd class="font-num text-[17px] font-bold text-meal">−{{ number_format($todayMealCalories) }}</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="flex items-center gap-1.5 text-sm text-brand"><span class="h-2 w-2 rounded-full bg-brand-chart"></span>運動</dt>
                            <dd class="font-num text-[17px] font-bold text-brand">+{{ number_format($todayExerciseCalories) }}</dd>
                        </div>
                    </dl>
                </div>
            @else
                <p class="mb-3 text-[15px] text-muted">プロフィールを設定すると、1日の目標カロリーが表示されます。</p>
                <a href="{{ route('calorie.profile.edit') }}" class="btn-primary">プロフィールを設定する</a>
            @endif
        </section>

        {{-- ほかの画面への入口 --}}
        <nav aria-label="ほかの画面へ" class="grid grid-cols-2 gap-2.5">
            {{-- 食事 --}}
            <a href="{{ route('meals.index') }}" class="card flex min-h-[118px] flex-col justify-between border-[1.5px] border-meal-border px-3.5 py-3 no-underline">
                <span class="flex items-center justify-between">
                    <span class="flex items-center gap-2">
                        <span class="flex h-[34px] w-[34px] items-center justify-center rounded-full bg-meal-soft">
                            <svg class="h-[19px] w-[19px]" viewBox="0 0 24 24" fill="none" stroke="#B45309" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 3v8M5 3v5a2 2 0 0 0 4 0V3M7 11v10M17 3c-2 0-3 3-3 6s1 4 3 4v8"/></svg>
                        </span>
                        <span class="text-base font-bold">食事</span>
                    </span>
                    <svg class="h-[18px] w-[18px] text-[#8A9A91]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>
                </span>
                <span class="flex flex-col">
                    <span class="font-num text-[22px] font-bold text-meal">{{ number_format($todayMealCalories) }}<span class="text-[13px] font-medium"> kcal</span></span>
                    @if($missingMeals->isEmpty())
                        <span class="text-[13px] text-muted">今日の食事を記録済み</span>
                    @elseif($missingMeals->count() === 4)
                        <span class="text-[13px] font-medium text-meal-icon">今日はまだ記録なし</span>
                    @else
                        <span class="text-[13px] text-muted">{{ $missingMeals->implode('・') }}が未記録</span>
                    @endif
                </span>
            </a>

            {{-- 運動 --}}
            <a href="{{ route('exercises.index') }}" class="card flex min-h-[118px] flex-col justify-between border-[1.5px] border-brand-border px-3.5 py-3 no-underline">
                <span class="flex items-center justify-between">
                    <span class="flex items-center gap-2">
                        <span class="flex h-[34px] w-[34px] items-center justify-center rounded-full bg-brand-soft">
                            <svg class="h-[19px] w-[19px]" viewBox="0 0 24 24" fill="none" stroke="#1F7A52" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12h4l3-8 4 16 3-8h4"/></svg>
                        </span>
                        <span class="text-base font-bold">運動</span>
                    </span>
                    <svg class="h-[18px] w-[18px] text-[#8A9A91]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>
                </span>
                <span class="flex flex-col">
                    <span class="font-num text-[22px] font-bold text-brand">+{{ number_format($todayExerciseCalories) }}<span class="text-[13px] font-medium"> kcal</span></span>
                    @if($todayExercises->isEmpty())
                        <span class="text-[13px] text-muted">今日はまだ記録なし</span>
                    @else
                        @php $firstExercise = $todayExercises->first(); @endphp
                        <span class="truncate text-[13px] text-muted">{{ $firstExercise->exercise_name }} {{ $firstExercise->duration_minutes }}分@if($todayExercises->count() > 1) ほか@endif</span>
                    @endif
                </span>
            </a>

            {{-- 体重・体調 --}}
            <a href="{{ route('body') }}" class="card flex min-h-[118px] flex-col justify-between border-[1.5px] border-line px-3.5 py-3 no-underline">
                <span class="flex items-center justify-between">
                    <span class="flex items-center gap-2">
                        <span class="flex h-[34px] w-[34px] items-center justify-center rounded-full bg-[#EEF2F7]">
                            <svg class="h-[19px] w-[19px]" viewBox="0 0 24 24" fill="none" stroke="#1E3A5F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="3"/><path d="M8 10a4 4 0 0 1 8 0"/><path d="M12 10l1.5-2"/></svg>
                        </span>
                        <span class="text-base font-bold">体重・体調</span>
                    </span>
                    <svg class="h-[18px] w-[18px] text-[#8A9A91]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>
                </span>
                <span class="flex flex-col">
                    @if($latestWeightRecord)
                        <span class="font-num text-[22px] font-bold">{{ number_format((float) $latestWeightRecord->weight, 1) }}<span class="text-[13px] font-medium"> kg</span></span>
                    @else
                        <span class="font-num text-[22px] font-bold text-muted">−</span>
                    @endif
                    @if($hasTodayRecord)
                        <span class="text-[13px] text-muted">今日は記録済み</span>
                    @else
                        <span class="text-[13px] font-medium text-meal-icon">今日はまだ記録なし</span>
                    @endif
                </span>
            </a>

            {{-- カレンダー --}}
            <a href="{{ route('calendar') }}" class="card flex min-h-[118px] flex-col justify-between border-[1.5px] border-line px-3.5 py-3 no-underline">
                <span class="flex items-center justify-between">
                    <span class="flex items-center gap-2">
                        <span class="flex h-[34px] w-[34px] items-center justify-center rounded-full bg-[#F1F3F2]">
                            <svg class="h-[19px] w-[19px]" viewBox="0 0 24 24" fill="none" stroke="#4F5E56" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>
                        </span>
                        <span class="text-base font-bold">カレンダー</span>
                    </span>
                    <svg class="h-[18px] w-[18px] text-[#8A9A91]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>
                </span>
                <span class="flex flex-col">
                    <span class="font-num text-[22px] font-bold">{{ $monthRecordDays }}<span class="text-[13px] font-medium"> 日</span></span>
                    <span class="text-[13px] text-muted">{{ $now->format('n') }}月に記録した日</span>
                </span>
            </a>
        </nav>

        {{-- 4週間後の体重予測（文字だけ） --}}
        <a href="{{ route('body') }}" class="card flex items-center gap-2.5 px-4 py-3.5 no-underline">
            <svg class="h-5 w-5 shrink-0 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 17l6-6 4 4 8-8"/><path d="M15 7h6v6"/></svg>
            <span class="flex-1 text-sm leading-relaxed">
                @if($weightPrediction !== null)
                    @php $diff = round($weightPrediction - $profile->weight, 1); @endphp
                    4週間後の予測：<strong class="font-num text-brand">約{{ number_format($weightPrediction, 1) }}kg</strong>
                    <span class="text-muted">（{{ $diff > 0 ? '+' : '' }}{{ $diff }}kg）</span>
                @elseif($predictionMessage)
                    4週間後の体重予測は、{{ $predictionMessage }}
                @else
                    プロフィールを設定すると、4週間後の体重予測が表示されます
                @endif
            </span>
        </a>

        <a href="https://40s-fitness-life.com" target="_blank" rel="noopener"
           class="flex min-h-[44px] items-center justify-center gap-1 self-center text-[13px] text-brand">
            ブログ「40代フィットネスライフ」を読む
            <svg class="h-[13px] w-[13px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8"/></svg>
        </a>
    </div>
</x-app-layout>
