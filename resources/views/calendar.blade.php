<x-app-layout>
    <x-slot name="header">
        <h1 class="text-[22px] font-bold">カレンダー</h1>
    </x-slot>

    <section aria-label="{{ $current->format('Y年n月') }}" class="card px-3 pb-4 pt-2">
        {{-- 月の切り替え --}}
        <div class="flex items-center justify-between">
            <a href="{{ route('calendar', ['month' => $prev]) }}" aria-label="前の月"
               class="flex h-11 w-11 items-center justify-center rounded-xl text-ink hover:bg-canvas">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg>
            </a>
            <h2 class="text-lg font-bold">{{ $current->format('Y年n月') }}</h2>
            <a href="{{ route('calendar', ['month' => $next]) }}" aria-label="次の月"
               class="flex h-11 w-11 items-center justify-center rounded-xl text-ink hover:bg-canvas">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>
            </a>
        </div>

        {{-- 曜日 --}}
        <div class="mt-1 grid grid-cols-7 text-center text-[13px]">
            @foreach(['日','月','火','水','木','金','土'] as $i => $dow)
                <span class="py-1 {{ $i === 0 ? 'text-danger' : ($i === 6 ? 'text-[#1D4ED8]' : 'text-muted') }}">{{ $dow }}</span>
            @endforeach
        </div>

        {{-- 日付 --}}
        <div class="grid grid-cols-7 gap-y-1">
            @foreach($weeks as $week)
                @foreach($week as $i => $day)
                    @php
                        $hasBody = (bool) $day['record'];
                        $hasMeal = $day['inMonth'] && $day['mealCalories'] > 0;
                        $label = $day['date']->format('n月j日') . ($hasBody ? '・体重体調の記録あり' : '') . ($hasMeal ? '・食事の記録あり' : '');
                        $numColor = ! $day['inMonth'] ? 'text-[#C4CEC8]' : ($i === 0 ? 'text-danger' : ($i === 6 ? 'text-[#1D4ED8]' : 'text-ink'));
                    @endphp
                    <a href="{{ route('calendar.show', $day['date']->format('Y-m-d')) }}" aria-label="{{ $label }}"
                       class="flex h-[52px] flex-col items-center justify-center gap-1 rounded-xl no-underline hover:bg-canvas">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full font-num text-[15px]
                            {{ $day['isToday'] ? 'bg-brand font-bold text-white' : $numColor }}">{{ $day['date']->day }}</span>
                        <span class="flex h-1.5 gap-1" aria-hidden="true">
                            @if($hasBody)<span class="h-1.5 w-1.5 rounded-full bg-brand-chart"></span>@endif
                            @if($hasMeal)<span class="h-1.5 w-1.5 rounded-full bg-meal-bar"></span>@endif
                        </span>
                    </a>
                @endforeach
            @endforeach
        </div>

        <div class="mt-2 flex items-center gap-4 px-1 text-[13px] text-muted">
            <span class="flex items-center gap-1.5"><span class="h-1.5 w-1.5 rounded-full bg-brand-chart"></span>体重・体調</span>
            <span class="flex items-center gap-1.5"><span class="h-1.5 w-1.5 rounded-full bg-meal-bar"></span>食事</span>
        </div>
    </section>

    <p class="mt-3 text-center text-[13px] text-muted">日付をタップすると、その日の記録が見られます</p>
</x-app-layout>
