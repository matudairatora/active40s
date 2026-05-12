<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ \Carbon\Carbon::parse($date)->format('Y年n月j日') }}の記録
        </h2>
    </x-slot>

    <div class="py-6 max-w-xl mx-auto px-4">
        @if($record)
        <div class="bg-white rounded-2xl shadow p-6 space-y-4">

            @if($record->fatigue)
            <div class="flex items-center gap-3">
                <span class="text-3xl">{{ $record->fatigue }}</span>
                <span class="text-gray-600 font-bold">疲労度</span>
            </div>
            @endif

            @if($record->weight)
            <div class="flex items-center gap-3">
                <span class="text-2xl">⚖️</span>
                <span class="text-indigo-600 font-bold text-xl">{{ $record->weight }} kg</span>
            </div>
            @endif

            @if($record->practice_memo)
            <div>
                <p class="text-sm font-bold text-gray-500 mb-1">🏓 練習・筋トレ</p>
                <p class="text-gray-700 bg-gray-50 rounded-xl p-3">{{ $record->practice_memo }}</p>
            </div>
            @endif

            @if($record->meal_memo)
            <div>
                <p class="text-sm font-bold text-gray-500 mb-1">🍱 食事</p>
                <p class="text-gray-700 bg-gray-50 rounded-xl p-3">{{ $record->meal_memo }}</p>
            </div>
            @endif

            @if($record->image_path)
            <div>
                <p class="text-sm font-bold text-gray-500 mb-1">📷 写真</p>
                <img src="{{ Storage::url($record->image_path) }}"
                    class="rounded-xl w-full object-cover max-h-64">
            </div>
            @endif

        </div>
        @else
        <div class="bg-white rounded-2xl shadow p-6 text-center text-gray-400">
            <p class="text-4xl mb-2">📭</p>
            <p>この日の記録はありません</p>
        </div>
        @endif

        <div class="mt-4 flex gap-3">
            <a href="{{ route('calendar') }}"
                style="flex:1;text-align:center;padding:10px;background:#e0e7ff;color:#4338ca;border-radius:12px;font-weight:bold;">
                ◀ カレンダーに戻る
            </a>
            <a href="{{ route('dashboard') }}"
                style="flex:1;text-align:center;padding:10px;background:#6366f1;color:#fff;border-radius:12px;font-weight:bold;">
                📝 記録する
            </a>
        </div>
    </div>
</x-app-layout>
