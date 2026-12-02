@php
    $current = \Carbon\Carbon::parse($date);
    $weekdays = ['日', '月', '火', '水', '木', '金', '土'];
    $totalBurned = $exercises->sum('calories_burned');
    $allExercises = collect($exerciseList)->flatten(1)->keyBy('name');
    // よく行う運動（ボタン1つで選べる）
    $quickNames = ['卓球', '筋トレ（中程度）', 'ウォーキング（普通）', 'ジョギング'];
    $quickExercises = collect($quickNames)->map(fn ($n) => $allExercises->get($n))->filter();
@endphp

<x-app-layout>
    <x-slot name="header">
        <h1 class="text-[22px] font-bold">運動</h1>
    </x-slot>

    <div class="flex flex-col gap-3">

        {{-- 日付の切り替え --}}
        <div class="flex items-center justify-between">
            <a href="{{ route('exercises.index', ['date' => $current->copy()->subDay()->toDateString()]) }}" aria-label="前の日"
               class="flex h-11 w-11 items-center justify-center rounded-xl text-ink hover:bg-white">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg>
            </a>
            <span class="text-base font-bold">{{ $current->format('n月j日') }}（{{ $weekdays[$current->dayOfWeek] }}）@if($current->isToday())<span class="ml-1 text-[13px] font-medium text-brand">今日</span>@endif</span>
            <a href="{{ route('exercises.index', ['date' => $current->copy()->addDay()->toDateString()]) }}" aria-label="次の日"
               class="flex h-11 w-11 items-center justify-center rounded-xl text-ink hover:bg-white">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>
            </a>
        </div>

        {{-- 運動ボーナス --}}
        <section aria-label="この日の運動ボーナス" class="flex items-center justify-between rounded-2xl bg-brand-soft p-4">
            <div>
                <p class="text-[15px] font-medium text-brand">運動ボーナス</p>
                <p class="text-[13px] text-[#1F5C40]">この分だけ多く食べられます</p>
            </div>
            <p class="font-num text-[30px] font-bold text-brand">+{{ number_format($totalBurned) }}<span class="text-[15px]"> kcal</span></p>
        </section>

        {{-- 運動を記録 --}}
        <section aria-labelledby="add-h" class="card">
            <h2 id="add-h" class="card-title mb-3">運動を記録</h2>
            <form method="POST" action="{{ route('exercises.store') }}" class="flex flex-col gap-4">
                @csrf
                <input type="hidden" name="recorded_date" value="{{ $date }}">

                <div>
                    <p id="quick-l" class="field-label">よく行う運動</p>
                    <div role="group" aria-labelledby="quick-l" class="flex flex-wrap gap-2">
                        @foreach($quickExercises as $ex)
                            <button type="button" class="quick-btn h-11 rounded-full border-[1.5px] border-line bg-white px-4 text-[15px] text-ink"
                                    data-name="{{ $ex['name'] }}" data-met="{{ $ex['met'] }}" aria-pressed="false">{{ $ex['name'] }}</button>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label for="exercise-select" class="field-label">ほかの運動から選ぶ</label>
                    <select id="exercise-select" class="field">
                        <option value="">選んでください</option>
                        @foreach($exerciseList as $category => $items)
                            <optgroup label="{{ $category }}">
                                @foreach($items as $item)
                                    <option value="{{ $item['name'] }}" data-met="{{ $item['met'] }}">{{ $item['name'] }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="exercise-name" class="field-label">運動名</label>
                    <input type="text" name="exercise_name" id="exercise-name" placeholder="リストにない場合は直接入力"
                           value="{{ old('exercise_name') }}" class="field">
                    @error('exercise_name') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label for="duration" class="field-label">時間</label>
                        <div class="flex h-12 items-center gap-1.5 rounded-xl border-[1.5px] border-line px-3 focus-within:border-brand">
                            <input type="number" name="duration_minutes" id="duration" min="1" max="600" inputmode="numeric"
                                   value="{{ old('duration_minutes') }}" class="min-w-0 flex-1 border-0 p-0 text-base focus:ring-0">
                            <span class="text-[15px] text-muted">分</span>
                        </div>
                        @error('duration_minutes') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="met-value" class="field-label">運動の強さ（MET）</label>
                        <input type="number" name="met_value" id="met-value" min="1" max="20" step="0.1" inputmode="decimal"
                               value="{{ old('met_value') }}" class="field">
                        @error('met_value') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="calories-burned" class="field-label">消費カロリー</label>
                    <div class="flex h-12 items-center gap-1.5 rounded-xl border-[1.5px] border-line px-3 focus-within:border-brand">
                        <input type="number" name="calories_burned" id="calories-burned" min="0" inputmode="numeric"
                               value="{{ old('calories_burned') }}" class="min-w-0 flex-1 border-0 p-0 text-base focus:ring-0">
                        <span class="text-[15px] text-muted">kcal</span>
                    </div>
                    <p class="mt-1.5 text-[13px] text-muted">時間と強さから自動で計算します。腕時計に出た数字を入れてもOKです。</p>
                    @error('calories_burned') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="btn-primary">記録する</button>
            </form>
        </section>

        {{-- この日の運動 --}}
        <section aria-labelledby="list-h" class="card py-3.5">
            <h2 id="list-h" class="text-[17px] font-bold">{{ $current->isToday() ? '今日の運動' : 'この日の運動' }}</h2>
            @if($exercises->count() > 0)
                <ul class="mt-1.5">
                    @foreach($exercises as $exercise)
                        <li class="flex min-h-[56px] items-center gap-3 border-t border-divider">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-brand-soft">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="#1F7A52" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12h4l3-8 4 16 3-8h4"/></svg>
                            </span>
                            <span class="flex flex-1 flex-col">
                                <span class="text-[15px] font-medium">{{ $exercise->exercise_name }}</span>
                                <span class="text-[13px] text-muted">{{ $exercise->duration_minutes }}分</span>
                            </span>
                            <span class="font-num text-base font-bold text-brand">+{{ number_format($exercise->calories_burned) }}</span>
                            <form method="POST" action="{{ route('exercises.destroy', $exercise) }}" onsubmit="return confirm(@js('「' . $exercise->exercise_name . '」を削除しますか？'))">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="link-delete" aria-label="{{ $exercise->exercise_name }}を削除">削除</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="mt-1 text-[15px] text-muted">記録なし</p>
            @endif
        </section>
    </div>

    <script>
        (function () {
            // プロフィールから体重を取得（なければ60kgで計算）
            const userWeight = {{ Auth::user()->profile?->weight ?? 60 }};
            const nameInput = document.getElementById('exercise-name');
            const metInput = document.getElementById('met-value');
            const durationInput = document.getElementById('duration');
            const kcalInput = document.getElementById('calories-burned');
            const select = document.getElementById('exercise-select');
            const quickButtons = document.querySelectorAll('.quick-btn');

            function calcCalories() {
                const met = parseFloat(metInput.value) || 0;
                const minutes = parseFloat(durationInput.value) || 0;
                const kcal = Math.round(met * userWeight * (minutes / 60));
                kcalInput.value = kcal > 0 ? kcal : '';
            }

            function markQuick(name) {
                quickButtons.forEach(b => {
                    const on = b.dataset.name === name;
                    b.setAttribute('aria-pressed', on ? 'true' : 'false');
                    b.classList.toggle('border-brand', on);
                    b.classList.toggle('bg-brand-soft', on);
                    b.classList.toggle('font-bold', on);
                    b.classList.toggle('text-brand', on);
                    b.classList.toggle('border-line', !on);
                    b.classList.toggle('bg-white', !on);
                });
            }

            function choose(name, met) {
                nameInput.value = name;
                metInput.value = met;
                markQuick(name);
                calcCalories();
                if (!durationInput.value) durationInput.focus();
            }

            quickButtons.forEach(b => b.addEventListener('click', () => {
                select.value = '';
                choose(b.dataset.name, b.dataset.met);
            }));

            select.addEventListener('change', () => {
                const opt = select.options[select.selectedIndex];
                if (opt.value) choose(opt.value, opt.dataset.met);
            });

            metInput.addEventListener('input', calcCalories);
            durationInput.addEventListener('input', calcCalories);
            nameInput.addEventListener('input', () => markQuick(nameInput.value));
        })();
    </script>
</x-app-layout>
