@php
    $current = \Carbon\Carbon::parse($date);
    $weekdays = ['日', '月', '火', '水', '木', '金', '土'];
    $isToday = $current->isToday();
    $fatigueOptions = ['😄' => '元気', '😊' => '普通', '😴' => '疲れた', '🥵' => 'へとへと'];
    $selectedFatigue = old('fatigue', $record?->fatigue);
    $hasMemo = $record?->practice_memo || $record?->meal_memo || $record?->image_path;
@endphp

<x-app-layout>
    <x-slot name="header">
        <p class="text-[13px] text-muted">{{ $current->format('n月j日') }}（{{ $weekdays[$current->dayOfWeek] }}）</p>
        <h1 class="text-[22px] font-bold">体重・体調</h1>
    </x-slot>

    <div class="flex flex-col gap-3">

        {{-- 記録の入力 --}}
        <section aria-labelledby="in-h" class="card flex flex-col gap-4">
            <div class="flex items-center justify-between gap-2">
                <h2 id="in-h" class="card-title">{{ $isToday ? '今日の記録' : 'この日の記録' }}</h2>
                <label class="flex items-center gap-1.5 text-sm text-muted">日付
                    <input type="date" value="{{ $date }}" max="{{ today()->toDateString() }}"
                           onchange="if(this.value){location.href='{{ route('body') }}?date='+this.value}"
                           class="h-10 rounded-lg border-[1.5px] border-line px-2 text-[15px] text-ink focus:border-brand focus:ring-brand">
                </label>
            </div>

            <form method="POST" action="{{ route('records.store') }}" enctype="multipart/form-data" class="flex flex-col gap-4">
                @csrf
                <input type="hidden" name="date" value="{{ $date }}">

                <div>
                    <label for="b-weight" class="field-label">体重</label>
                    <div class="flex h-[52px] items-center gap-2 rounded-xl border-[1.5px] border-line px-3.5 focus-within:border-brand">
                        <input id="b-weight" type="number" name="weight" step="0.1" min="0" max="300" inputmode="decimal"
                               value="{{ old('weight', $record?->weight !== null ? number_format((float) $record->weight, 1, '.', '') : '') }}"
                               placeholder="例：85.0"
                               class="min-w-0 flex-1 border-0 p-0 font-num text-xl text-ink focus:ring-0">
                        <span class="text-base text-muted">kg</span>
                    </div>
                    @if($previousWeightRecord)
                        <p class="mt-1.5 text-[13px] text-muted">前回：{{ number_format((float) $previousWeightRecord->weight, 1) }} kg（{{ $previousWeightRecord->date->format('n/j') }}）</p>
                    @endif
                    @error('weight') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <fieldset>
                    <legend class="field-label">疲労度</legend>
                    <div class="grid grid-cols-4 gap-1.5">
                        @foreach($fatigueOptions as $value => $label)
                            <div>
                                <input type="radio" name="fatigue" value="{{ $value }}" id="fatigue-{{ $loop->index }}" class="seg-input"
                                       @checked($selectedFatigue === $value)>
                                <label for="fatigue-{{ $loop->index }}" class="seg-label">{{ $label }}</label>
                            </div>
                        @endforeach
                    </div>
                </fieldset>

                <details class="group rounded-xl border-[1.5px] border-dashed border-[#C7D8CE]" @if($hasMemo) open @endif>
                    <summary class="flex h-11 cursor-pointer list-none items-center justify-between px-3.5 text-[15px] [&::-webkit-details-marker]:hidden">
                        メモ・写真（任意）
                        <svg class="h-[18px] w-[18px] text-muted transition group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                    </summary>
                    <div class="flex flex-col gap-3 border-t border-divider p-3.5">
                        <div>
                            <label for="b-practice" class="field-label">練習・筋トレメモ</label>
                            <textarea id="b-practice" name="practice_memo" rows="2" placeholder="今日の練習内容…"
                                      class="block w-full rounded-xl border-[1.5px] border-line text-base focus:border-brand focus:ring-brand">{{ old('practice_memo', $record?->practice_memo) }}</textarea>
                        </div>
                        <div>
                            <label for="b-meal" class="field-label">食事メモ</label>
                            <textarea id="b-meal" name="meal_memo" rows="2" placeholder="今日の食事内容…"
                                      class="block w-full rounded-xl border-[1.5px] border-line text-base focus:border-brand focus:ring-brand">{{ old('meal_memo', $record?->meal_memo) }}</textarea>
                        </div>
                        <div>
                            <label for="b-image" class="field-label">写真</label>
                            @if($record?->image_path)
                                <img src="{{ Storage::url($record->image_path) }}" alt="この日の写真" class="mb-2 max-h-40 rounded-xl object-cover">
                                <p class="mb-1 text-[13px] text-muted">新しい写真を選ぶと差し替わります。</p>
                            @endif
                            <input id="b-image" type="file" name="image" accept="image/*"
                                   class="block w-full text-sm text-muted file:mr-3 file:h-10 file:rounded-lg file:border-0 file:bg-brand-soft file:px-3 file:font-medium file:text-brand">
                            @error('image') <p class="error-text">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </details>

                <button type="submit" class="btn-primary">記録する</button>
            </form>

            @if($record)
                <form method="POST" action="{{ route('records.destroy', $record) }}" onsubmit="return confirm('この日の体重・体調の記録を削除しますか？')" class="-mt-2 text-center">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="link-delete">この日の記録を削除</button>
                </form>
            @endif
        </section>

        {{-- 体重の推移 --}}
        <section aria-labelledby="w-h" class="card flex flex-col gap-3">
            <div class="flex items-center justify-between">
                <h2 id="w-h" class="card-title">体重の推移</h2>
                <div role="group" aria-label="表示期間" class="flex gap-0.5 rounded-xl bg-[#F0F5F2] p-[3px]">
                    <button type="button" data-days="7" class="range-btn h-[38px] min-w-[44px] rounded-lg text-sm text-muted">週</button>
                    <button type="button" data-days="30" class="range-btn h-[38px] min-w-[44px] rounded-lg text-sm text-muted">月</button>
                    <button type="button" data-days="365" class="range-btn h-[38px] min-w-[44px] rounded-lg text-sm text-muted">年</button>
                </div>
            </div>
            <div class="relative h-44">
                <canvas id="weightChart" role="img" aria-label="体重の推移グラフ"></canvas>
                <p id="chart-empty" class="absolute inset-0 hidden items-center justify-center text-sm text-muted">この期間の記録はありません</p>
            </div>
            <p class="border-t border-divider pt-2.5 text-sm">
                @if($weightPrediction !== null)
                    @php $diff = round($weightPrediction - $profile->weight, 1); @endphp
                    4週間後の予測：<strong class="font-num text-brand">約{{ number_format($weightPrediction, 1) }}kg</strong>
                    <span class="text-muted">（{{ $diff > 0 ? '+' : '' }}{{ $diff }}kg）</span>
                @elseif($predictionMessage)
                    4週間後の予測：{{ $predictionMessage }}
                @else
                    プロフィールを設定すると、4週間後の体重予測が表示されます
                @endif
            </p>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        (function () {
            const allWeights = @json($weights);
            const canvas = document.getElementById('weightChart');
            const empty = document.getElementById('chart-empty');
            const buttons = document.querySelectorAll('.range-btn');
            let chart;

            function show(days) {
                const now = new Date();
                const filtered = allWeights.filter(w => (now - new Date(w.date)) / 86400000 <= days);

                buttons.forEach(b => {
                    const on = Number(b.dataset.days) === days;
                    b.setAttribute('aria-pressed', on ? 'true' : 'false');
                    b.classList.toggle('bg-white', on);
                    b.classList.toggle('font-bold', on);
                    b.classList.toggle('text-brand', on);
                    b.classList.toggle('shadow-sm', on);
                    b.classList.toggle('text-muted', !on);
                });

                if (chart) chart.destroy();
                if (filtered.length === 0) {
                    canvas.style.visibility = 'hidden';
                    empty.style.display = 'flex';
                    return;
                }
                canvas.style.visibility = 'visible';
                empty.style.display = 'none';

                chart = new Chart(canvas, {
                    type: 'line',
                    data: {
                        labels: filtered.map(w => w.date.slice(5).replace('-', '/')),
                        datasets: [{
                            data: filtered.map(w => w.weight),
                            borderColor: '#2E9E6B',
                            backgroundColor: 'rgba(46,158,107,0.08)',
                            borderWidth: 2.5,
                            pointRadius: filtered.length > 40 ? 0 : 3,
                            pointBackgroundColor: '#2E9E6B',
                            tension: 0.3,
                            fill: true,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { grid: { display: false }, ticks: { color: '#4F5E56', maxTicksLimit: 6 } },
                            y: { beginAtZero: false, grid: { color: '#EDF2EF' }, ticks: { color: '#4F5E56' } }
                        }
                    }
                });
            }

            buttons.forEach(b => b.addEventListener('click', () => show(Number(b.dataset.days))));
            show(30);
        })();
    </script>
</x-app-layout>
