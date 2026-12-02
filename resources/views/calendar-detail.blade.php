@php
    $current = \Carbon\Carbon::parse($date);
    $weekdays = ['日', '月', '火', '水', '木', '金', '土'];
    $fatigueLabels = ['😄' => '元気', '😊' => '普通', '😴' => '疲れた', '🥵' => 'へとへと'];
    $dateParam = $current->toDateString();
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-1">
            <a href="{{ route('calendar', ['month' => $current->format('Y-m')]) }}" aria-label="カレンダーへ戻る"
               class="-ml-3 flex h-11 w-11 items-center justify-center text-ink">
                <svg class="h-[22px] w-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg>
            </a>
            <h1 class="text-[22px] font-bold">{{ $current->format('n月j日') }}（{{ $weekdays[$current->dayOfWeek] }}）の記録</h1>
        </div>
    </x-slot>

    <div class="flex flex-col gap-3">
        <section aria-label="体重・体調" class="card flex flex-col gap-3">
            @if($record)
                <div class="grid grid-cols-2 gap-2">
                    <div class="rounded-xl bg-canvas px-3 py-2.5">
                        <p class="text-[13px] text-muted">体重</p>
                        <p class="font-num text-lg font-bold">{{ $record->weight !== null ? number_format((float) $record->weight, 1) . ' kg' : '−' }}</p>
                    </div>
                    <div class="rounded-xl bg-canvas px-3 py-2.5">
                        <p class="text-[13px] text-muted">疲労度</p>
                        <p class="text-[17px] font-bold">{{ $record->fatigue ? ($fatigueLabels[$record->fatigue] ?? $record->fatigue) : '−' }}</p>
                    </div>
                </div>

                @if($record->practice_memo)
                    <div>
                        <p class="text-[13px] text-muted">練習・筋トレメモ</p>
                        <p class="whitespace-pre-line text-[15px]">{{ $record->practice_memo }}</p>
                    </div>
                @endif
                @if($record->meal_memo)
                    <div>
                        <p class="text-[13px] text-muted">食事メモ</p>
                        <p class="whitespace-pre-line text-[15px]">{{ $record->meal_memo }}</p>
                    </div>
                @endif
                @if($record->image_path)
                    <img src="{{ Storage::url($record->image_path) }}" alt="この日の写真" class="max-h-64 w-full rounded-xl object-cover">
                @endif

                <a href="{{ route('body', ['date' => $dateParam]) }}" class="btn-secondary border-brand font-bold text-brand">体重・体調を編集する</a>
            @else
                <p class="text-[15px] text-muted">この日の体重・体調の記録はありません。</p>
                <a href="{{ route('body', ['date' => $dateParam]) }}" class="btn-primary">この日の体重・体調を記録する</a>
            @endif
        </section>

        <nav aria-label="この日のほかの記録" class="grid grid-cols-2 gap-2.5">
            <a href="{{ route('meals.index', ['date' => $dateParam]) }}" class="card flex min-h-[56px] items-center justify-between border-[1.5px] border-meal-border no-underline">
                <span class="text-[15px] font-bold">この日の食事</span>
                <svg class="h-[18px] w-[18px] text-[#8A9A91]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>
            </a>
            <a href="{{ route('exercises.index', ['date' => $dateParam]) }}" class="card flex min-h-[56px] items-center justify-between border-[1.5px] border-brand-border no-underline">
                <span class="text-[15px] font-bold">この日の運動</span>
                <svg class="h-[18px] w-[18px] text-[#8A9A91]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>
            </a>
        </nav>
    </div>
</x-app-layout>
