<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            運動記録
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
                <a href="{{ route('exercises.index', ['date' => \Carbon\Carbon::parse($date)->subDay()->toDateString()]) }}"
                    style="padding:0.4rem 1rem; background:#e5e7eb; border-radius:0.375rem;">◀ 前日</a>
                <span class="text-lg font-semibold">{{ \Carbon\Carbon::parse($date)->format('Y年m月d日') }}</span>
                <a href="{{ route('exercises.index', ['date' => \Carbon\Carbon::parse($date)->addDay()->toDateString()]) }}"
                    style="padding:0.4rem 1rem; background:#e5e7eb; border-radius:0.375rem;">翌日 ▶</a>
            </div>

            {{-- 運動追加フォーム --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="font-semibold text-gray-700 mb-4">運動を追加</h3>
                <form method="POST" action="{{ route('exercises.store') }}" id="exercise-form">
                    @csrf
                    <input type="hidden" name="recorded_date" value="{{ $date }}">

                    {{-- 運動選択 --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">運動を選択</label>
                        <select id="exercise-select" class="w-full border-gray-300 rounded-md shadow-sm"
                            onchange="fillExerciseInfo(this)">
                            <option value="">-- カテゴリから選ぶ --</option>
                            @foreach($exerciseList as $category => $items)
                                <optgroup label="{{ $category }}">
                                    @foreach($items as $item)
                                        <option value="{{ $item['name'] }}"
                                            data-met="{{ $item['met'] }}">
                                            {{ $item['name'] }}（MET: {{ $item['met'] }}）
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>

                    {{-- 運動名（手動入力も可） --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">運動名</label>
                        <input type="text" name="exercise_name" id="exercise-name"
                            placeholder="リストにない場合は直接入力"
                            class="w-full border-gray-300 rounded-md shadow-sm"
                            value="{{ old('exercise_name') }}">
                        @error('exercise_name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        {{-- MET値 --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">MET値</label>
                            <input type="number" name="met_value" id="met-value"
                                class="w-full border-gray-300 rounded-md shadow-sm"
                                min="1" max="20" step="0.1"
                                value="{{ old('met_value') }}"
                                oninput="calcCalories()">
                            @error('met_value')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- 運動時間 --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">運動時間（分）</label>
                            <input type="number" name="duration_minutes" id="duration"
                                class="w-full border-gray-300 rounded-md shadow-sm"
                                min="1" max="600"
                                value="{{ old('duration_minutes') }}"
                                oninput="calcCalories()">
                            @error('duration_minutes')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- 消費カロリー --}}
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1">消費カロリー（自動計算）</label>
                        <input type="number" name="calories_burned" id="calories-burned"
                            class="w-full border-gray-300 rounded-md shadow-sm"
                            style="background:#f9fafb;"
                            min="0"
                            value="{{ old('calories_burned') }}">
                        <p class="text-xs text-gray-400 mt-1">MET値 × 体重(kg) × 時間(h) で自動計算されます</p>
                        @error('calories_burned')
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

            {{-- 運動記録一覧 --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6 mb-4">
                <h3 class="font-semibold text-gray-700 mb-3">本日の運動記録</h3>
                @if($exercises->count() > 0)
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left py-1">運動名</th>
                                <th class="text-right py-1">時間</th>
                                <th class="text-right py-1">消費</th>
                                <th class="text-right py-1"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($exercises as $exercise)
                                <tr class="border-b">
                                    <td class="py-1">{{ $exercise->exercise_name }}</td>
                                    <td class="text-right py-1">{{ $exercise->duration_minutes }}分</td>
                                    <td class="text-right py-1">{{ $exercise->calories_burned }} kcal</td>
                                    <td class="text-right py-1">
                                        <form method="POST" action="{{ route('exercises.destroy', $exercise) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="color:#ef4444; font-size:0.75rem;">削除</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    {{-- 合計 --}}
                    <div class="flex justify-between items-center mt-3 font-semibold">
                        <span>合計消費カロリー</span>
                        <span>{{ $exercises->sum('calories_burned') }} kcal</span>
                    </div>
                @else
                    <p class="text-gray-400 text-sm">記録なし</p>
                @endif
            </div>

        </div>
    </div>

    <script>
        // プロフィールから体重を取得（なければ60kgをデフォルト）
        const userWeight = {{ Auth::user()->profile?->weight ?? 60 }};

        function fillExerciseInfo(select) {
            const option = select.options[select.selectedIndex];
            if (option.value) {
                document.getElementById('exercise-name').value = option.value;
                document.getElementById('met-value').value = option.dataset.met;
                calcCalories();
            }
        }

        function calcCalories() {
            const met = parseFloat(document.getElementById('met-value').value) || 0;
            const minutes = parseFloat(document.getElementById('duration').value) || 0;
            const calories = Math.round(met * userWeight * (minutes / 60));
            document.getElementById('calories-burned').value = calories > 0 ? calories : '';
        }
    </script>
</x-app-layout>