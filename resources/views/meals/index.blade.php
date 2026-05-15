<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            食事記録
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- 日付切り替え --}}
            <div class="flex items-center justify-between mb-6">
                <a href="{{ route('meals.index', ['date' => \Carbon\Carbon::parse($date)->subDay()->toDateString()]) }}"
                    style="padding: 0.4rem 1rem; background:#e5e7eb; border-radius:0.375rem;">◀ 前日</a>
                <span class="text-lg font-semibold">{{ \Carbon\Carbon::parse($date)->format('Y年m月d日') }}</span>
                <a href="{{ route('meals.index', ['date' => \Carbon\Carbon::parse($date)->addDay()->toDateString()]) }}"
                    style="padding: 0.4rem 1rem; background:#e5e7eb; border-radius:0.375rem;">翌日 ▶</a>
            </div>

            {{-- 食事追加フォーム --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="font-semibold text-gray-700 mb-4">食事を追加</h3>
                <form method="POST" action="{{ route('meals.store') }}" id="meal-form">
                    @csrf
                    <input type="hidden" name="recorded_date" value="{{ $date }}">

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        {{-- 食事区分 --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">食事区分</label>
                            <select name="meal_type" id="meal-type" class="w-full border-gray-300 rounded-md shadow-sm"
                                onchange="saveMealType(this.value)">
                                <option value="breakfast" id="opt-breakfast">朝食</option>
                                <option value="lunch" id="opt-lunch">昼食</option>
                                <option value="dinner" id="opt-dinner">夕食</option>
                                <option value="snack" id="opt-snack">間食</option>
                            </select>
                        </div>

                        {{-- 数量 --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">数量</label>
                            <input type="number" name="quantity" value="1" min="0.1" max="99" step="0.1"
    class="w-full border-gray-300 rounded-md shadow-sm"
    oninput="updateCalories(this.value)">
                        </div>
                    </div>

                    {{-- 食品検索 --}}
<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-1">食品を検索</label>
    <input type="text" id="food-search" placeholder="例：ビッグマック、白米、ビール"
        class="w-full border-gray-300 rounded-md shadow-sm mb-2"
        oninput="searchFood(this.value)">
    <div id="search-results" style="display:none; border:1px solid #d1d5db; border-radius:0.375rem; max-height:200px; overflow-y:auto; background:#fff;"></div>
    <input type="hidden" name="food_item_id" id="food-item-id">
</div>

                    {{-- 品名（手動入力も可） --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">品名</label>
                        <input type="text" name="food_name" id="food-name"
                            placeholder="リストにない場合は直接入力"
                            class="w-full border-gray-300 rounded-md shadow-sm"
                            value="{{ old('food_name') }}">
                        @error('food_name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- カロリー --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">カロリー（kcal）</label>
                        <input type="number" name="calories" id="food-calories"
                            placeholder="kcal"
                            class="w-full border-gray-300 rounded-md shadow-sm"
                            value="{{ old('calories') }}" min="0">
                        @error('calories')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                            style="background-color:#2563eb; color:#ffffff; padding:0.5rem 1.5rem; border-radius:0.375rem; cursor:pointer;">
                            追加する
                        </button>
                    </div>
                </form>
            </div>

            {{-- 食事記録一覧 --}}
            @php
                $totalCalories = 0;
                $mealTypes = ['breakfast' => '朝食', 'lunch' => '昼食', 'dinner' => '夕食', 'snack' => '間食'];
            @endphp

            @foreach($mealTypes as $type => $label)
                <div class="bg-white shadow-sm sm:rounded-lg p-6 mb-4">
                    <h3 class="font-semibold text-gray-700 mb-3">{{ $label }}</h3>
                    @if(isset($meals[$type]) && $meals[$type]->count() > 0)
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b">
                                    <th class="text-left py-1">品名</th>
                                    <th class="text-right py-1">数量</th>
                                    <th class="text-right py-1">カロリー</th>
                                    <th class="text-right py-1"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($meals[$type] as $meal)
                                    @php $totalCalories += $meal->calories; @endphp
                                    <tr class="border-b">
                                        <td class="py-1">{{ $meal->food_name }}</td>
                                        <td class="text-right py-1">× {{ $meal->quantity }}</td>
                                        <td class="text-right py-1">{{ $meal->calories }} kcal</td>
                                        <td class="text-right py-1">
                                            <form method="POST" action="{{ route('meals.destroy', $meal) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" style="color:#ef4444; font-size:0.75rem;">削除</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td colspan="2" class="text-right py-1 font-semibold">小計</td>
                                    <td class="text-right py-1 font-semibold">
                                        {{ $meals[$type]->sum('calories') }} kcal
                                    </td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    @else
                        <p class="text-gray-400 text-sm">記録なし</p>
                    @endif
                </div>
            @endforeach

            {{-- 合計 --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center text-lg font-bold">
                    <span>本日の合計摂取カロリー</span>
                    <span>{{ $totalCalories }} kcal</span>
                </div>
            </div>

        </div>
    </div>

    <script>
       const foodItems = @json($foodItems);

       // ページ読み込み時に前回の選択を復元
const savedMealType = sessionStorage.getItem('meal_type') || 'breakfast';
document.getElementById('meal-type').value = savedMealType;

function saveMealType(value) {
    sessionStorage.setItem('meal_type', value);
}

function searchFood(keyword) {
    const results = document.getElementById('search-results');
    if (keyword.length < 1) {
        results.style.display = 'none';
        return;
    }
    const filtered = foodItems.filter(item =>
        item.name.includes(keyword) || item.category.includes(keyword)
    );
    if (filtered.length === 0) {
        results.innerHTML = '<div style="padding:0.5rem 1rem; color:#9ca3af;">見つかりませんでした</div>';
    } else {
        results.innerHTML = filtered.slice(0, 20).map(item => `
            <div onclick="selectFood(${item.id}, '${item.name}', ${item.calories})"
                style="padding:0.5rem 1rem; cursor:pointer; border-bottom:1px solid #f3f4f6;"
                onmouseover="this.style.background='#eff6ff'"
                onmouseout="this.style.background='#fff'">
                <span style="font-weight:500;">${item.name}</span>
                <span style="color:#6b7280; font-size:0.8rem;">（${item.unit}）${item.calories}kcal　${item.category}</span>
            </div>
        `).join('');
    }
    results.style.display = 'block';
}

function selectFood(id, name, calories) {
    document.getElementById('food-item-id').value = id;
    document.getElementById('food-name').value = name;
    document.getElementById('food-search').value = name;
    document.getElementById('search-results').style.display = 'none';

    // 基準カロリーを保存
    document.getElementById('food-calories').dataset.base = calories;
    
    // 数量×カロリーを計算
    const quantity = parseFloat(document.querySelector('[name="quantity"]').value) || 1;
    document.getElementById('food-calories').value = Math.round(calories * quantity);
}

function updateCalories(quantity) {
    const caloriesInput = document.getElementById('food-calories');
    const base = parseFloat(caloriesInput.dataset.base);
    if (base) {
        caloriesInput.value = Math.round(base * quantity);
    }
}
    </script>
</x-app-layout>