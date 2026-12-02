<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-1">
            <a href="{{ route('calorie.profile.edit') }}" aria-label="プロフィールへ戻る" class="-ml-3 flex h-11 w-11 items-center justify-center text-ink">
                <svg class="h-[22px] w-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg>
            </a>
            <h1 class="text-[22px] font-bold">アカウント設定</h1>
        </div>
    </x-slot>

    <div class="flex flex-col gap-3">
        <div class="card">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="card">
            @include('profile.partials.update-password-form')
        </div>

        <div class="card">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-app-layout>
