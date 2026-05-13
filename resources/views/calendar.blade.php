<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">カレンダー</h2>
    </x-slot>

    <div style="max-width:480px;margin:24px auto;padding:0 16px;">

        {{-- 月ナビゲーション --}}
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
            <a href="{{ route('calendar', ['month' => $prev]) }}"
                style="padding:8px 16px;background:#e0e7ff;border-radius:8px;color:#4338ca;font-weight:bold;text-decoration:none;">◀</a>
            <h3 style="font-size:1.2rem;font-weight:bold;">{{ $current->format('Y年n月') }}</h3>
            <a href="{{ route('calendar', ['month' => $next]) }}"
                style="padding:8px 16px;background:#e0e7ff;border-radius:8px;color:#4338ca;font-weight:bold;text-decoration:none;">▶</a>
        </div>

        {{-- 曜日ヘッダー --}}
        <div style="display:grid;grid-template-columns:repeat(7,1fr);margin-bottom:4px;">
            @foreach(['日','月','火','水','木','金','土'] as $i => $dow)
                <div style="text-align:center;font-size:0.75rem;font-weight:bold;padding:4px;
                    color:{{ $i===0 ? '#f87171' : ($i===6 ? '#60a5fa' : '#6b7280') }}">
                    {{ $dow }}
                </div>
            @endforeach
        </div>

        {{-- カレンダー本体 --}}
        <div style="background:#fff;border-radius:16px;box-shadow:0 1px 4px rgba(0,0,0,0.1);overflow:hidden;">
            @foreach($weeks as $week)
            <div style="display:grid;grid-template-columns:repeat(7,1fr);border-bottom:1px solid #f3f4f6;">
                @foreach($week as $i => $day)
                <a href="{{ route('calendar.show', $day['date']->format('Y-m-d')) }}"
                    style="min-height:60px;padding:4px;border-right:1px solid #f3f4f6;display:flex;flex-direction:column;align-items:center;text-decoration:none;
                    background:{{ $day['isToday'] ? '#eef2ff' : (!$day['inMonth'] ? '#f9fafb' : '#fff') }}">

                    {{-- 日付 --}}
                    <span style="font-size:0.75rem;font-weight:bold;margin-top:2px;
                        {{ $day['isToday'] ? 'background:#6366f1;color:#fff;border-radius:50%;width:20px;height:20px;display:flex;align-items:center;justify-content:center;' : '' }}
                        color:{{ !$day['inMonth'] ? '#d1d5db' : ($i===0 ? '#f87171' : ($i===6 ? '#60a5fa' : '#374151')) }}">
                        {{ $day['date']->day }}
                    </span>

                    {{-- 記録アイコン --}}
                    @if($day['record'])
                        <div style="display:flex;flex-direction:column;align-items:center;gap:2px;margin-top:2px;">
                            @if($day['record']->weight)
                                <span style="font-size:0.65rem;color:#6366f1;font-weight:bold;">{{ $day['record']->weight }}</span>
                            @endif
                            @if($day['record']->fatigue)
                                <span style="font-size:1rem;">{{ $day['record']->fatigue }}</span>
                            @endif
                            @if($day['record']->practice_memo)
                                <span style="font-size:0.75rem;">🏓</span>
                            @endif
                        </div>
                    @endif
                    {{-- カロリー表示 --}}
                    @if($day['inMonth'] && $day['mealCalories'] > 0)
                        @php
                            $isOver = $day['targetCalories'] && $day['mealCalories'] > $day['targetCalories'];
                        @endphp
                        <span style="font-size:0.6rem;font-weight:bold;margin-top:2px;color:{{ $isOver ? '#ef4444' : '#10b981' }};">
                            {{ number_format($day['mealCalories']) }}
                        </span>
                    @endif
                </a>
                @endforeach
            </div>
            @endforeach
        </div>

        {{-- ダッシュボードへ --}}
        <div style="margin-top:16px;text-align:center;">
            <a href="{{ route('dashboard') }}"
                style="display:inline-block;padding:10px 24px;background:#6366f1;color:#fff;border-radius:12px;font-weight:bold;text-decoration:none;">
                📝 記録する
            </a>
        </div>
    </div>
</x-app-layout>
