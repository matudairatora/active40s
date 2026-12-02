@php
    $activityLevels = [
        'sedentary' => '座りがち（ほぼ運動なし）',
        'light'     => '軽い活動（週1〜2回）',
        'moderate'  => '中程度（週3〜5回）',
        'active'    => '活発（週6〜7回）',
    ];
    $targetCalories = $profile ? (int) $profile->calcTargetCalories() : null;
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-1">
            <a href="{{ route('dashboard') }}" aria-label="ホームへ戻る" class="-ml-3 flex h-11 w-11 items-center justify-center text-ink">
                <svg class="h-[22px] w-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg>
            </a>
            <h1 class="text-[22px] font-bold">プロフィール</h1>
        </div>
    </x-slot>

    <form method="POST" action="{{ route('calorie.profile.update') }}" class="flex flex-col gap-3">
        @csrf
        @method('PUT')

        {{-- 体のデータ --}}
        <section aria-labelledby="body-h" class="card flex flex-col gap-4">
            <h2 id="body-h" class="card-title">体のデータ</h2>

            <fieldset>
                <legend class="field-label">性別（目標カロリーの計算に使います）</legend>
                <div class="grid grid-cols-2 gap-2">
                    @foreach(['male' => '男性', 'female' => '女性'] as $value => $label)
                        <div>
                            <input type="radio" name="gender" value="{{ $value }}" id="gender-{{ $value }}" class="seg-input"
                                   @checked(old('gender', $profile?->gender) === $value)>
                            <label for="gender-{{ $value }}" class="seg-label text-[15px]">{{ $label }}</label>
                        </div>
                    @endforeach
                </div>
                @error('gender') <p class="error-text">{{ $message }}</p> @enderror
            </fieldset>

            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label for="age" class="field-label">年齢</label>
                    <div class="flex h-12 items-center gap-1.5 rounded-xl border-[1.5px] border-line px-3 focus-within:border-brand">
                        <input type="number" name="age" id="age" min="1" max="120" inputmode="numeric"
                               value="{{ old('age', $profile?->age) }}" class="min-w-0 flex-1 border-0 p-0 text-base focus:ring-0">
                        <span class="text-[15px] text-muted">歳</span>
                    </div>
                    @error('age') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="height" class="field-label">身長</label>
                    <div class="flex h-12 items-center gap-1.5 rounded-xl border-[1.5px] border-line px-3 focus-within:border-brand">
                        <input type="number" name="height" id="height" min="50" max="300" step="0.1" inputmode="decimal"
                               value="{{ old('height', $profile?->height) }}" class="min-w-0 flex-1 border-0 p-0 text-base focus:ring-0">
                        <span class="text-[15px] text-muted">cm</span>
                    </div>
                    @error('height') <p class="error-text">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="weight" class="field-label">今の体重</label>
                <div class="flex h-12 items-center gap-1.5 rounded-xl border-[1.5px] border-line px-3 focus-within:border-brand">
                    <input type="number" name="weight" id="weight" min="20" max="300" step="0.1" inputmode="decimal"
                           value="{{ old('weight', $profile?->weight) }}" class="min-w-0 flex-1 border-0 p-0 text-base focus:ring-0">
                    <span class="text-[15px] text-muted">kg</span>
                </div>
                @error('weight') <p class="error-text">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="activity_level" class="field-label">ふだんの活動量</label>
                <select name="activity_level" id="activity_level" class="field">
                    @foreach($activityLevels as $value => $label)
                        <option value="{{ $value }}" @selected(old('activity_level', $profile?->activity_level) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('activity_level') <p class="error-text">{{ $message }}</p> @enderror
            </div>
        </section>

        {{-- 目標 --}}
        <section aria-labelledby="goal-h" class="card flex flex-col gap-4">
            <h2 id="goal-h" class="card-title">目標</h2>
            <div>
                <label for="goal_weight" class="field-label">目標体重</label>
                <div class="flex h-12 items-center gap-1.5 rounded-xl border-[1.5px] border-line px-3 focus-within:border-brand">
                    <input type="number" name="goal_weight" id="goal_weight" min="20" max="300" step="0.1" inputmode="decimal"
                           value="{{ old('goal_weight', $profile?->goal_weight) }}" class="min-w-0 flex-1 border-0 p-0 text-base focus:ring-0">
                    <span class="text-[15px] text-muted">kg</span>
                </div>
                @error('goal_weight') <p class="error-text">{{ $message }}</p> @enderror
            </div>
            @if($targetCalories)
                <div class="flex items-center justify-between rounded-xl bg-canvas px-3.5 py-3">
                    <div>
                        <p class="text-[15px] font-medium">1日の目標カロリー</p>
                        <p class="text-[13px] text-muted">体のデータから自動で計算</p>
                    </div>
                    <p class="font-num text-xl font-bold text-brand">{{ number_format($targetCalories) }}<span class="text-[13px]"> kcal</span></p>
                </div>
            @endif
        </section>

        <button type="submit" class="btn-primary">保存する</button>
    </form>

    {{-- アカウント --}}
    <section aria-labelledby="acc-h" class="card mt-3 py-3.5">
        <h2 id="acc-h" class="card-title mb-1.5">アカウント</h2>
        <div class="flex min-h-[52px] items-center justify-between gap-3 border-t border-divider">
            <span class="text-[15px]">メールアドレス</span>
            <span class="truncate text-sm text-muted">{{ Auth::user()->email }}</span>
        </div>
        <a href="{{ route('profile.edit') }}" class="flex min-h-[52px] items-center justify-between border-t border-divider text-[15px] text-ink no-underline">
            名前・メール・パスワードの変更
            <svg class="h-4 w-4 text-[#8A9A91]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>
        </a>
    </section>

    <form method="POST" action="{{ route('logout') }}" class="mt-2 text-center">
        @csrf
        <button type="submit" class="h-11 px-4 text-[15px] text-muted underline">ログアウト</button>
    </form>
</x-app-layout>
