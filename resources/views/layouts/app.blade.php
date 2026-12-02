<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@500;700&family=Noto+Sans+JP:wght@400;500;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link rel="manifest" href="/manifest.json">
        <meta name="theme-color" content="#1F7A52">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="default">
        <meta name="apple-mobile-web-app-title" content="Active40s">
        <link rel="apple-touch-icon" href="/icon-512.png">
        <script>if("serviceWorker" in navigator){navigator.serviceWorker.register("/sw.js");}</script>
    </head>
    <body class="font-sans antialiased bg-canvas text-ink">
        <div class="min-h-screen mx-auto max-w-md pb-28">
            <!-- Page Heading -->
            @isset($header)
                <header class="px-4 pt-5 pb-2">
                    {{ $header }}
                </header>
            @endisset

            <!-- Page Content -->
            <main class="px-4 pt-2">
                @if(session('success'))
                    <div role="status" class="mb-3 flex items-center gap-2 rounded-xl bg-brand-soft px-4 py-3 text-[15px] font-medium text-brand">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5L20 7"/></svg>
                        {{ session('success') }}
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>

        @include('layouts.navigation')
    </body>
</html>
