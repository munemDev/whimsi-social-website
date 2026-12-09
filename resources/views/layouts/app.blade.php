<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="no-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <x-seo />
    <meta name="theme-color" content="{{ brand('colors.primary') }}">
    <link rel="icon" href="{{ asset(brand('logo.favicon')) }}" type="image/svg+xml">
    <script>document.documentElement.classList.replace('no-js', 'js');</script>
    {{-- Brand tokens: the ONLY place colour values enter the CSS. Edit config/brand.php. --}}
    <style>:root{@foreach (brand('colors') as $token => $hex)--brand-{{ $token }}:{{ $hex }};@endforeach}</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="@yield('body_class')">
    <a class="skip-link" href="#main">Skip to main content</a>
    @include('partials.header')
    <main id="main" tabindex="-1">
        @yield('content')
    </main>
    @include('partials.footer')
    @if (brand('show_placeholders') && app()->environment('production'))
        {{-- Safety net: should never render in production. --}}
        <div class="ph-warning" role="status">Placeholder content is enabled. Set SHOW_PLACEHOLDER_CONTENT=false.</div>
    @endif
</body>
</html>
