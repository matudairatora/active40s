@php
    $current = \Carbon\Carbon::parse($date);
    $weekdays = ['日', '月', '火', '水', '木', '金', '土'];
    $mealTypes = ['breakfast' => '朝食', 'lunch' => '昼食', 'dinner' => '夕食', 'snack' => '間食'];
    $totalCalories = collect($meals)->flatten()->sum('calories');
    $profile = Auth::user()->profile;
    $targetCalories = $profile ? (int) $profile->calcTargetCalories() : null;
    $percent = $targetCalories ? min(100, round($totalCalories / max(1, $targetCalories) * 100)) : 0;
    $isOver = $targetCalories && $totalCalories > $targetCalories;
@endphp

<x-app-layout>
    <x-slot name="header">
        <h1 class="text-[22px] font-bold">食事</h1>
    </x-slot>

    <div class="flex flex-col gap-3">

        {{-- 日付の切り替え --}}
        <div class="flex items-center justify-between">
            <a href="{{ route('meals.index', ['date' => $current->copy()->subDay()->toDateString()]) }}" aria-label="前の日"
               class="flex h-11 w-11 items-center justify-center rounded-xl text-ink hover:bg-white">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg>
            </a>
            <span class="text-base font-bold">{{ $current->format('n月j日') }}（{{ $weekdays[$current->dayOfWeek] }}）@if($current->isToday())<span class="ml-1 text-[13px] font-medium text-brand">今日</span>@endif</span>
            <a href="{{ route('meals.index', ['date' => $current->copy()->addDay()->toDateString()]) }}" aria-label="次の日"
               class="flex h-11 w-11 items-center justify-center rounded-xl text-ink hover:bg-white">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>
            </a>
        </div>

        {{-- 食べた量 --}}
        <section aria-label="この日に食べた量" class="card flex flex-col gap-2.5">
            <div class="flex items-baseline justify-between">
                <span class="text-[15px] font-medium">食べた量</span>
                <span>
                    <strong class="font-num text-[26px] {{ $isOver ? 'text-danger' : 'text-meal' }}">{{ number_format($totalCalories) }}</strong>
                    @if($targetCalories)<span class="text-sm text-muted"> / {{ number_format($targetCalories) }} kcal</span>@else<span class="text-sm text-muted"> kcal</span>@endif
                </span>
            </div>
            @if($targetCalories)
                <div role="progressbar" aria-valuemin="0" aria-valuemax="{{ $targetCalories }}" aria-valuenow="{{ $totalCalories }}"
                     aria-label="目標{{ number_format($targetCalories) }}kcalのうち{{ number_format($totalCalories) }}kcal"
                     class="h-2.5 overflow-hidden rounded-full bg-[#F3EBDD]">
                    <div class="h-2.5 rounded-full {{ $isOver ? 'bg-danger' : 'bg-meal-bar' }}" style="width: {{ $percent }}%"></div>
                </div>
                <span class="text-[13px] text-muted">
                    @if($isOver)
                        目標を {{ number_format($totalCalories - $targetCalories) }} kcal オーバー（運動の分は含みません）
                    @else
                        目標まであと {{ number_format($targetCalories - $totalCalories) }} kcal（運動の分は含みません）
                    @endif
                </span>
            @endif
        </section>

        {{-- 食事を追加 --}}
        <section aria-labelledby="add-h" class="card">
            <h2 id="add-h" class="card-title mb-3">食事を追加</h2>
            <form method="POST" action="{{ route('meals.store') }}" id="meal-form" class="flex flex-col gap-4">
                @csrf
                <input type="hidden" name="recorded_date" value="{{ $date }}">

                <fieldset>
                    <legend class="field-label">食事の種類</legend>
                    <div class="grid grid-cols-4 gap-1.5">
                        @foreach($mealTypes as $value => $label)
                            <div>
                                <input type="radio" name="meal_type" value="{{ $value }}" id="type-{{ $value }}" class="seg-input meal-type"
                                       @checked(old('meal_type', 'breakfast') === $value)>
                                <label for="type-{{ $value }}" class="seg-label">{{ $label }}</label>
                            </div>
                        @endforeach
                    </div>
                </fieldset>

                <div class="relative">
                    <label for="food-search" class="field-label">食品をさがす</label>
                    <input type="text" id="food-search" placeholder="例：白米、ビール、コロッケ" autocomplete="off" class="field">
                    <div id="search-results" class="absolute inset-x-0 z-10 mt-1 hidden max-h-60 overflow-y-auto rounded-xl border border-line bg-white shadow-lg"></div>
                    <input type="hidden" name="food_item_id" id="food-item-id" value="{{ old('food_item_id') }}">
                </div>

                <div>
                    <label for="food-name" class="field-label">品名</label>
                    <input type="text" name="food_name" id="food-name" placeholder="リストにない場合は直接入力"
                           value="{{ old('food_name') }}" class="field">
                    @error('food_name') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label for="quantity" class="field-label">数量</label>
                        <input type="number" name="quantity" id="quantity" value="{{ old('quantity', 1) }}" min="0.1" max="99" step="0.1" inputmode="decimal" class="field">
                        @error('quantity') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="food-calories" class="field-label">カロリー</label>
                        <div class="flex h-12 items-center gap-1.5 rounded-xl border-[1.5px] border-line px-3 focus-within:border-brand">
                            <input type="number" name="calories" id="food-calories" value="{{ old('calories') }}" min="0" inputmode="numeric"
                                   class="min-w-0 flex-1 border-0 p-0 text-base focus:ring-0">
                            <span class="text-[15px] text-muted">kcal</span>
                        </div>
                        @error('calories') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                </div>

                <button type="submit" class="btn-primary">追加する</button>
            </form>
        </section>

        {{-- 食事の一覧 --}}
        @foreach($mealTypes as $type => $label)
            @php $items = $meals[$type] ?? collect(); @endphp
            <section aria-labelledby="list-{{ $type }}" class="card py-3.5">
                <div class="flex items-center justify-between">
                    <h2 id="list-{{ $type }}" class="text-[17px] font-bold">{{ $label }}</h2>
                    @if($items->count() > 0)
                        <span class="font-num text-[15px] font-bold text-meal">{{ number_format($items->sum('calories')) }} kcal</span>
                    @else
                        <span class="text-[13px] text-muted">記録なし</span>
                    @endif
                </div>
                @if($items->count() > 0)
                    <ul class="mt-1.5">
                        @foreach($items as $meal)
                            <li class="flex min-h-[48px] items-center gap-2 border-t border-divider text-[15px]">
                                <span class="flex-1">{{ $meal->food_name }}@if((float) $meal->quantity != 1)<span class="text-[13px] text-muted"> × {{ rtrim(rtrim(number_format((float) $meal->quantity, 1), '0'), '.') }}</span>@endif</span>
                                <span class="font-num text-muted">{{ number_format($meal->calories) }}</span>
                                <form method="POST" action="{{ route('meals.destroy', $meal) }}" onsubmit="return confirm(@js('「' . $meal->food_name . '」を削除しますか？'))">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="link-delete" aria-label="{{ $meal->food_name }}を削除">削除</button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        @endforeach
    </div>

    <script>
        (function () {
            const foodItems = @json($foodItems);
            const search = document.getElementById('food-search');
            const results = document.getElementById('search-results');
            const nameInput = document.getElementById('food-name');
            const idInput = document.getElementById('food-item-id');
            const qtyInput = document.getElementById('quantity');
            const kcalInput = document.getElementById('food-calories');

            // 前回選んだ食事の種類を覚えておく
            const typeRadios = document.querySelectorAll('.meal-type');
            @if(!old('meal_type'))
            const saved = sessionStorage.getItem('meal_type');
            typeRadios.forEach(r => { if (r.value === saved) r.checked = true; });
            @endif
            typeRadios.forEach(r => r.addEventListener('change', () => sessionStorage.setItem('meal_type', r.value)));

            function escapeHtml(s) {
                return String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
            }

            search.addEventListener('input', () => {
                const keyword = search.value.trim();
                if (!keyword) { results.classList.add('hidden'); return; }
                const filtered = foodItems.filter(item => item.name.includes(keyword) || item.category.includes(keyword)).slice(0, 20);
                if (filtered.length === 0) {
                    results.innerHTML = '<div class="px-4 py-3 text-sm text-muted">見つかりませんでした。下の品名に直接入力してください。</div>';
                } else {
                    results.innerHTML = filtered.map(item => `
                        <button type="button" data-id="${item.id}" class="food-option flex w-full min-h-[48px] flex-col items-start justify-center border-b border-divider px-4 py-2 text-left hover:bg-brand-soft">
                            <span class="text-[15px] font-medium">${escapeHtml(item.name)}</span>
                            <span class="text-[13px] text-muted">${escapeHtml(item.unit)}・${item.calories}kcal・${escapeHtml(item.category)}</span>
                        </button>`).join('');
                }
                results.classList.remove('hidden');
            });

            results.addEventListener('click', (e) => {
                const btn = e.target.closest('.food-option');
                if (!btn) return;
                const item = foodItems.find(f => String(f.id) === btn.dataset.id);
                if (!item) return;
                idInput.value = item.id;
                nameInput.value = item.name;
                search.value = item.name;
                results.classList.add('hidden');
                kcalInput.dataset.base = item.calories;
                const qty = parseFloat(qtyInput.value) || 1;
                kcalInput.value = Math.round(item.calories * qty);
            });

            // 品名を手で書き換えたら、リストの食品との紐付けを外す
            nameInput.addEventListener('input', () => { idInput.value = ''; delete kcalInput.dataset.base; });

            qtyInput.addEventListener('input', () => {
                const base = parseFloat(kcalInput.dataset.base);
                if (base) kcalInput.value = Math.round(base * (parseFloat(qtyInput.value) || 0));
            });

            document.addEventListener('click', (e) => {
                if (!results.contains(e.target) && e.target !== search) results.classList.add('hidden');
            });
        })();
    </script>
</x-app-layout>
