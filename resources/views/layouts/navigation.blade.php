{{-- 画面下のタブ（仕様書 3章：ホーム・カレンダー・食事・運動・体重） --}}
@php
    $tabs = [
        ['route' => 'dashboard',       'active' => 'dashboard',  'label' => 'ホーム',
         'icon' => '<path d="M3 11l9-7 9 7v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>'],
        ['route' => 'calendar',        'active' => 'calendar*',  'label' => 'カレンダー',
         'icon' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>'],
        ['route' => 'meals.index',     'active' => 'meals.*',    'label' => '食事',
         'icon' => '<path d="M7 3v8M5 3v5a2 2 0 0 0 4 0V3M7 11v10M17 3c-2 0-3 3-3 6s1 4 3 4v8"/>'],
        ['route' => 'exercises.index', 'active' => 'exercises.*','label' => '運動',
         'icon' => '<path d="M3 12h4l3-8 4 16 3-8h4"/>'],
        ['route' => 'body',            'active' => 'body',       'label' => '体重',
         'icon' => '<rect x="3" y="4" width="18" height="16" rx="3"/><path d="M8 10a4 4 0 0 1 8 0"/><path d="M12 10l1.5-2"/>'],
    ];
@endphp
<nav aria-label="メインメニュー" class="fixed inset-x-0 bottom-0 z-40 border-t border-[#E3EAE6] bg-white pb-[env(safe-area-inset-bottom)]">
    <div class="mx-auto grid h-[68px] max-w-md grid-cols-5">
        @foreach($tabs as $tab)
            @php $isActive = request()->routeIs($tab['active']); @endphp
            <a href="{{ route($tab['route']) }}"
               @if($isActive) aria-current="page" @endif
               class="flex flex-col items-center justify-center gap-0.5 text-xs no-underline {{ $isActive ? 'font-bold text-brand' : 'text-muted' }}">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $tab['icon'] !!}</svg>
                {{ $tab['label'] }}
            </a>
        @endforeach
    </div>
</nav>
