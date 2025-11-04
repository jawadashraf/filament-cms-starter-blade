@props([
    'title' => null,
    'seo' => [],
    'globals' => [],
    'currentLocale' => app()->getLocale(),
    'availableLocales' => [],
])

@php
    $appName = config('app.name', 'Laravel');
    $seoArray = is_array($seo) ? $seo : [];
    $fallbackTitle = $title ?? $appName;
    $pageTitle = data_get($seoArray, 'title', $fallbackTitle);
    $fullTitle = $pageTitle ? "{$pageTitle} - {$appName}" : $appName;
    $seoDescription = data_get($seoArray, 'description');
    $seoImage = data_get($seoArray, 'image');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $fullTitle }}</title>

        @if($seoDescription)
            <meta name="description" content="{{ $seoDescription }}">
            <meta property="og:description" content="{{ $seoDescription }}">
            <meta name="twitter:description" content="{{ $seoDescription }}">
        @endif

        <meta property="og:title" content="{{ $pageTitle }}">
        <meta name="twitter:title" content="{{ $pageTitle }}">
        @if($seoImage)
            <meta property="og:image" content="{{ frontend_asset($seoImage) }}">
            <meta name="twitter:image" content="{{ frontend_asset($seoImage) }}">
        @endif
        <meta name="twitter:card" content="summary_large_image">

        <link rel="icon" type="image/x-icon" href="/favicon.ico">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
        @stack('head')
    </head>
    <body class="antialiased">
        <div class="wrap">
            @livewire('navigation', [
                'globals' => $globals,
                'locale' => $currentLocale,
                'availableLocales' => $availableLocales,
            ])
            <main>
                {{ $slot }}
            </main>
            @livewire('site-footer', [
                'globals' => $globals,
            ])
        </div>

        @livewireScripts
        @stack('scripts')
    </body>
</html>
