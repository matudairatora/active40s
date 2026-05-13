<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            ダッシュボード
        </h2>
    </x-slot>

    <div class="py-6 max-w-xl mx-auto px-4">

        {{-- 成功メッセージ --}}
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
                {{ session('success') }}
            </div>
        @endif
                {{-- カロリーサマリー --}}
        <div class="bg-white rounded-2xl shadow p-4 mb-6">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
                <h3 class="text-lg font-bold">🔥 今日のカロリー</h3>
                <div style="display:flex;gap:8px;">
                    <a href="{{ route('meals.index') }}"
                        style="padding:4px 10px;background:#e0e7ff;color:#4338ca;border-radius:8px;font-size:0.75rem;font-weight:bold;text-decoration:none;">🍱 食事</a>
                    <a href="{{ route('exercises.index') }}"
                        style="padding:4px 10px;background:#e0e7ff;color:#4338ca;border-radius:8px;font-size:0.75rem;font-weight:bold;text-decoration:none;">🏃 運動</a>
                </div>
            </div>


            @if($targetCalories)
                {{-- プログレスバー --}}
                @php
                    $percent = $availableCalories > 0
                        ? min(100, round($todayMealCalories / $availableCalories * 100))
                        : 0;
                    $remaining = $availableCalories - $todayMealCalories;
                    $isOver = $remaining < 0;
                @endphp

                <div style="margin-bottom:12px;">
                    <div style="display:flex;justify-content:space-between;font-size:0.75rem;color:#6b7280;margin-bottom:4px;">
                        <span>摂取済み {{ number_format($todayMealCalories) }} kcal</span>
                        <span>摂取可能 {{ number_format($availableCalories) }} kcal</span>
                    </div>
                    <div style="background:#f3f4f6;border-radius:999px;height:12px;overflow:hidden;">
                        <div style="height:100%;border-radius:999px;width:{{ $percent }}%;background:{{ $isOver ? '#ef4444' : '#6366f1' }};transition:width 0.3s;"></div>
                    </div>
                </div>

                {{-- 数値カード --}}
                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px;">
                    <div style="background:#f5f3ff;border-radius:12px;padding:10px;text-align:center;">
                        <div style="font-size:0.7rem;color:#7c3aed;margin-bottom:2px;">目標</div>
                        <div style="font-size:1rem;font-weight:bold;color:#6366f1;">{{ number_format($targetCalories) }}</div>
                        <div style="font-size:0.65rem;color:#9ca3af;">kcal</div>
                    </div>
                    <div style="background:#f0fdf4;border-radius:12px;padding:10px;text-align:center;">
                        <div style="font-size:0.7rem;color:#16a34a;margin-bottom:2px;">運動ボーナス</div>
                        <div style="font-size:1rem;font-weight:bold;color:#16a34a;">+{{ number_format($todayExerciseCalories) }}</div>
                        <div style="font-size:0.65rem;color:#9ca3af;">kcal</div>
                    </div>
                    <div style="background:{{ $isOver ? '#fef2f2' : '#eff6ff' }};border-radius:12px;padding:10px;text-align:center;">
                        <div style="font-size:0.7rem;color:{{ $isOver ? '#dc2626' : '#2563eb' }};margin-bottom:2px;">残り</div>
                        <div style="font-size:1rem;font-weight:bold;color:{{ $isOver ? '#ef4444' : '#3b82f6' }};">{{ number_format($remaining) }}</div>
                        <div style="font-size:0.65rem;color:#9ca3af;">kcal</div>
                    </div>
                </div>

                @if($isOver)
                    <p style="text-align:center;color:#ef4444;font-size:0.8rem;margin-top:8px;">⚠️ 目標カロリーを超えています</p>
                @endif

                            @php
                    $lowCalorieMessages = [
                        '今日はまだ食べ足りないのでは？胃袋が寂しそうです😢',
                        '体が「もっとくれ〜！」と言っています🍚',
                        'カロリー不足です。冷蔵庫があなたを待っています🚪',
                        'このままでは筋肉が悲鳴をあげます💪😱',
                        '40代はしっかり食べてナンボです！もう一品どうぞ🍱',
                        '少食チャンピオン🏆…でも体には補給が必要です！',
                    ];
                @endphp

                @if(!$isOver && $todayMealCalories > 0 && $remaining > ($availableCalories * 0.3))
                    <p style="text-align:center;color:#f59e0b;font-size:0.82rem;margin-top:8px;">
                        {{ $lowCalorieMessages[date('H') % count($lowCalorieMessages)] }}
                    </p>
                @endif




            @else
                <div style="text-align:center;padding:16px;">
                    <p style="color:#9ca3af;font-size:0.9rem;margin-bottom:8px;">プロフィールを設定すると目標カロリーが表示されます</p>
                    <a href="{{ route('calorie.profile.edit') }}"
                        style="padding:8px 20px;background:#6366f1;color:#fff;border-radius:10px;font-size:0.85rem;font-weight:bold;text-decoration:none;">
                        プロフィールを設定する
                    </a>
                </div>
            @endif
        </div>

        {{-- 体重予測 --}}
            <div class="bg-white rounded-2xl shadow p-4 mb-6">
                <h3 class="text-lg font-bold mb-3">🔮 4週間後の体重予測</h3>

                @if($weightPrediction !== null)
                    @php
                        $diff = round($weightPrediction - $profile?->weight, 1);
                        $isLoss = $diff < 0;
                        $isSame = $diff == 0;
                    @endphp
                    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-bottom:12px;">
                        <div style="background:#f5f3ff;border-radius:12px;padding:10px;text-align:center;">
                            <div style="font-size:0.7rem;color:#7c3aed;margin-bottom:2px;">現在</div>
                            <div style="font-size:1.1rem;font-weight:bold;color:#6366f1;">{{ $profile?->weight }}</div>
                            <div style="font-size:0.65rem;color:#9ca3af;">kg</div>
                        </div>
                        <div style="background:#f0fdf4;border-radius:12px;padding:10px;text-align:center;">
                            <div style="font-size:0.7rem;color:#16a34a;margin-bottom:2px;">変化</div>
                            <div style="font-size:1.1rem;font-weight:bold;color:{{ $isLoss ? '#10b981' : ($isSame ? '#6b7280' : '#ef4444') }};">
                                {{ $diff > 0 ? '+' : '' }}{{ $diff }}
                            </div>
                            <div style="font-size:0.65rem;color:#9ca3af;">kg</div>
                        </div>
                        <div style="background:#eff6ff;border-radius:12px;padding:10px;text-align:center;">
                            <div style="font-size:0.7rem;color:#2563eb;margin-bottom:2px;">予測</div>
                            <div style="font-size:1.1rem;font-weight:bold;color:#3b82f6;">{{ $weightPrediction }}</div>
                            <div style="font-size:0.65rem;color:#9ca3af;">kg</div>
                        </div>
                    </div>

                    {{-- 目標体重との差 --}}
                    @if($profile?->goal_weight)
                        @php $toGoal = round($weightPrediction - $profile->goal_weight, 1); @endphp
                        <div style="text-align:center;font-size:0.85rem;color:#6b7280;">
                            目標体重 {{ $profile->goal_weight }}kg まで
                            <span style="font-weight:bold;color:{{ $toGoal <= 0 ? '#10b981' : '#f59e0b' }};">
                                {{ $toGoal <= 0 ? '達成見込み🎉' : $toGoal . 'kg' }}
                            </span>
                        </div>
                    @endif

                    <p style="text-align:center;font-size:0.7rem;color:#d1d5db;margin-top:8px;">
                        ※予測は参考値です。個人差があります。
                    </p>

                @elseif($predictionMessage)
                    <div style="text-align:center;padding:12px;">
                        <p style="color:#9ca3af;font-size:0.9rem;">📊 {{ $predictionMessage }}</p>
                        <a href="{{ route('meals.index') }}"
                            style="display:inline-block;margin-top:8px;padding:8px 20px;background:#6366f1;color:#fff;border-radius:10px;font-size:0.85rem;font-weight:bold;text-decoration:none;">
                            食事を記録する
                        </a>
                    </div>

                @else
                    <div style="text-align:center;padding:12px;">
                        <p style="color:#9ca3af;font-size:0.9rem;">プロフィールを設定すると体重予測が表示されます</p>
                    </div>
                @endif
            </div>

        {{-- 体重グラフ --}}
        <div class="bg-white rounded-2xl shadow p-4 mb-6">
        <div style="margin-bottom:16px;text-align:center;">
            <a href="https://40s-fitness-life.com" target="_blank"
                style="display:inline-block;padding:10px 24px;background:#10b981;color:#fff;border-radius:12px;font-weight:bold;text-decoration:none;">
                🌐 ブログサイトへ
            </a>
        </div>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                    <h3 class="text-lg font-bold">📈 体重推移</h3>
                    <div style="display:flex;gap:6px;">
                        <button onclick="filterChart(7)"  id="btn7"  style="padding:4px 10px;border-radius:8px;font-size:0.75rem;font-weight:bold;border:none;cursor:pointer;background:#6366f1;color:#fff;">週</button>
                        <button onclick="filterChart(30)" id="btn30" style="padding:4px 10px;border-radius:8px;font-size:0.75rem;font-weight:bold;border:none;cursor:pointer;background:#e0e7ff;color:#4338ca;">月</button>
                        <button onclick="filterChart(365)" id="btn365" style="padding:4px 10px;border-radius:8px;font-size:0.75rem;font-weight:bold;border:none;cursor:pointer;background:#e0e7ff;color:#4338ca;">年</button>
                    </div>
                </div>
                <canvas id="weightChart" height="120"></canvas>
        </div>

        {{-- 記録フォーム --}}
        <div class="bg-white rounded-2xl shadow p-4 mb-6">
            <h3 class="text-lg font-bold mb-4">📝 今日の記録</h3>
            <form method="POST" action="{{ route('records.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700">日付</label>
                    <input type="date" name="date" value="{{ date('Y-m-d') }}"
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm" required>
                <div class="mb-3">
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700">今日の疲労度</label>
                    <div class="flex gap-2 mt-2">
                        <label class="flex-1 text-center cursor-pointer">
                            <input type="radio" name="fatigue" value="😄" id="f1" class="hidden">
                            <div onclick="selectFatigue(this,'f1')" id="d1" class="rounded-xl p-2 bg-gray-100 hover:bg-indigo-50"><div class="text-2xl">😄</div><div class="text-xs text-gray-600">元気</div></div>
                        </label>
                        <label class="flex-1 text-center cursor-pointer">
                            <input type="radio" name="fatigue" value="😊" id="f2" class="hidden">
                            <div onclick="selectFatigue(this,'f2')" id="d2" class="rounded-xl p-2 bg-gray-100 hover:bg-indigo-50"><div class="text-2xl">😊</div><div class="text-xs text-gray-600">普通</div></div>
                        </label>
                        <label class="flex-1 text-center cursor-pointer">
                            <input type="radio" name="fatigue" value="😴" id="f3" class="hidden">
                            <div onclick="selectFatigue(this,'f3')" id="d3" class="rounded-xl p-2 bg-gray-100 hover:bg-indigo-50"><div class="text-2xl">😴</div><div class="text-xs text-gray-600">疲れた</div></div>
                        </label>
                        <label class="flex-1 text-center cursor-pointer">
                            <input type="radio" name="fatigue" value="🥵" id="f4" class="hidden">
                            <div onclick="selectFatigue(this,'f4')" id="d4" class="rounded-xl p-2 bg-gray-100 hover:bg-indigo-50"><div class="text-2xl">🥵</div><div class="text-xs text-gray-600">へとへと</div></div>
                        </label>
                    </div>
                </div>
                <script>
                function selectFatigue(el, id) {
                    ["d1","d2","d3","d4"].forEach(d => document.getElementById(d).style.outline = "");
                    el.style.outline = "3px solid #6366f1";
                    el.style.borderRadius = "12px";
                    document.getElementById(id).checked = true;
                }
                </script>
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700">体重 (kg)</label>
                    <input type="number" name="weight" step="0.1" placeholder="例：68.5"
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700">練習・筋トレメモ</label>
                    <textarea name="practice_memo" rows="3" placeholder="今日の練習内容..."
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm"></textarea>
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700">食事メモ</label>
                    <textarea name="meal_memo" rows="3" placeholder="今日の食事内容..."
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm"></textarea>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">写真</label>
                    <input type="file" name="image" accept="image/*"
                        class="mt-1 block w-full text-sm text-gray-500">
                </div>
                <button type="submit" style="width:100%;background:#4f46e5;color:#ffffff;font-size:1.2rem;font-weight:bold;padding:1rem;border-radius:12px;border:none;cursor:pointer;margin-top:8px;">💪 記録する</button>
            </form>
        </div>

        {{-- 直近の記録一覧 --}}
        <div class="bg-white rounded-2xl shadow p-4">
            <h3 class="text-lg font-bold mb-4">📋 最近の記録</h3>
                @forelse($records->take(5) as $record)
                <div class="border-b py-3">
                    <div class="flex justify-between items-center">
                        <span class="font-bold">{{ $record->date->format("m/d") }}</span>
                        <div class="flex items-center gap-3">
                            <span class="text-indigo-600 font-bold">{{ $record->weight ?? "-" }} kg</span>
                            <form method="POST" action="{{ route("records.destroy", $record) }}" onsubmit="return confirm('削除しますか？')">
                                @csrf
                                @method("DELETE")
                                <button type="submit" style="color:#ef4444;font-size:0.8rem;background:none;border:none;cursor:pointer;">🗑 削除</button>
                            </form>
                        </div>
                    </div>
                    @if($record->fatigue)
                        <p class="text-sm text-gray-600 mt-1">{{ $record->fatigue }} {{ ["😄"=>"元気","😊"=>"普通","😴"=>"疲れた","🥵"=>"へとへと"][$record->fatigue] ?? "" }}</p>
                    @endif
                    @if($record->practice_memo)
                        <p class="text-sm text-gray-600 mt-1">🏓 {{ $record->practice_memo }}</p>
                    @endif
                    @if($record->meal_memo)
                        <p class="text-sm text-gray-600">🍱 {{ $record->meal_memo }}</p>
                    @endif
                </div>
                @empty
                    <p class="text-gray-400 text-center py-4">まだ記録がありません</p>
                @endforelse
        </div>
    </div>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const allWeights = @json($weights);
        const ctx = document.getElementById("weightChart").getContext("2d");
        let chart;

        function filterChart(days) {
            const now = new Date();
            const filtered = allWeights.filter(w => {
                const d = new Date(w.date);
                const diff = (now - d) / (1000 * 60 * 60 * 24);
                return diff <= days;
            });
            ["btn7","btn30","btn365"].forEach(id => {
                document.getElementById(id).style.background = "#e0e7ff";
                document.getElementById(id).style.color = "#4338ca";
            });
            const btnMap = {7:"btn7",30:"btn30",365:"btn365"};
            document.getElementById(btnMap[days]).style.background = "#6366f1";
            document.getElementById(btnMap[days]).style.color = "#fff";
            if (chart) chart.destroy();
            chart = new Chart(ctx, {
                type: "line",
                data: {
                    labels: filtered.map(w => w.date),
                    datasets: [{
                        label: "体重 (kg)",
                        data: filtered.map(w => w.weight),
                        borderColor: "#6366f1",
                        backgroundColor: "rgba(99,102,241,0.1)",
                        borderWidth: 2,
                        pointRadius: 4,
                        tension: 0.3,
                        fill: true,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: false } }
                }
            });
        }
        filterChart(7);
    </script>
</x-app-layout>
