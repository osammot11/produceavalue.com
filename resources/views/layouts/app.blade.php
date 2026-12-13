@php
    $title = trim($__env->yieldContent('title')) ?: 'Produce a Value — Agenzia di performance marketing';
    $description = trim($__env->yieldContent('description')) ?: 'Agenzia di performance marketing per e-commerce e lead generation. +25% di ROAS in 90 giorni o rimborso totale della fee agenzia.';
@endphp
<!doctype html>
<html lang="it" data-type="service" data-radius="soft">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="page-type" content="service">
    <meta name="site-kind" content="other">
    <meta name="theme-color" content="#F4F4F2">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="it_IT">
    <meta property="og:site_name" content="Produce a Value">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;600;700&family=Geist+Mono:wght@400;500&display=swap">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
    <script>document.documentElement.classList.add('js');</script>
</head>
<body>
    <a class="skip" href="#contenuto">Vai al contenuto</a>

    @include('partials.nav')

    <main id="contenuto">
        @yield('content')
    </main>

    @include('partials.footer', ['hidePs' => trim($__env->yieldContent('hide_ps')) === '1'])

    <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
</body>
</html>
