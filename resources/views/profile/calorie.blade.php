<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            カロリープロフィール設定
        </h2>
    </x-slot>

    <div class="py-12">
       <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('calorie.profile.update') }}">
                    @csrf
                    @method('PUT')

                    {{-- 性別 --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">性別</label>
                        <div class="flex gap-6">
                            <label class="flex items-center gap-2">
                                <input type="radio" name="gender" value="male"
                                    {{ old('gender', $profile?->gender) === 'male' ? 'checked' : '' }}>
                                男性
                            </label>
                            <label class="flex items-center gap-2">
                                <input type="radio" name="gender" value="female"
                                    {{ old('gender', $profile?->gender) === 'female' ? 'checked' : '' }}>
                                女性
                            </label>
                        </div>
                        @error('gender')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- 年齢 --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">年齢（歳）</label>
                        <input type="number" name="age" value="{{ old('age', $profile?->age) }}"
                            class="w-full border-gray-300 rounded-md shadow-sm" min="1" max="120">
                        @error('age')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- 身長 --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">身長（cm）</label>
                        <input type="number" name="height" value="{{ old('height', $profile?->height) }}"
                            class="w-full border-gray-300 rounded-md shadow-sm" min="50" max="300" step="0.1">
                        @error('height')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- 現在の体重 --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">現在の体重（kg）</label>
                        <input type="number" name="weight" value="{{ old('weight', $profile?->weight) }}"
                            class="w-full border-gray-300 rounded-md shadow-sm" min="20" max="300" step="0.1">
                        @error('weight')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- 目標体重 --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">目標体重（kg）</label>
                        <input type="number" name="goal_weight" value="{{ old('goal_weight', $profile?->goal_weight) }}"
                            class="w-full border-gray-300 rounded-md shadow-sm" min="20" max="300" step="0.1">
                        @error('goal_weight')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- 活動レベル --}}
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1">活動レベル</label>
                        <select name="activity_level" class="w-full border-gray-300 rounded-md shadow-sm">
                            <option value="sedentary" {{ old('activity_level', $profile?->activity_level) === 'sedentary' ? 'selected' : '' }}>座りがち（ほぼ運動なし）</option>
                            <option value="light"     {{ old('activity_level', $profile?->activity_level) === 'light'     ? 'selected' : '' }}>軽い活動（週1〜2回）</option>
                            <option value="moderate"  {{ old('activity_level', $profile?->activity_level) === 'moderate'  ? 'selected' : '' }}>中程度（週3〜5回）</option>
                            <option value="active"    {{ old('activity_level', $profile?->activity_level) === 'active'    ? 'selected' : '' }}>活発（週6〜7回）</option>
                        </select>
                        @error('activity_level')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                                style="background-color: #2563eb; color: #ffffff; padding: 0.   5rem 1.5rem; border-radius: 0.375rem; cursor: pointer;">
                            保存する
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>