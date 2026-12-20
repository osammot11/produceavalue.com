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
    <link rel="preload" href="{{ asset('fonts/inter-tight-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}?v={{ filemtime(public_path('css/fonts.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
    <script>document.documentElement.classList.add('js');</script>
</head>
<body
    @if (config('services.meta.pixel_id'))
        data-pixel="{{ config('services.meta.pixel_id') }}"
        data-pixel-view="{{ $metaPageViewId ?? '' }}"
        @if (session('meta_lead_id')) data-pixel-lead="{{ session('meta_lead_id') }}" @endif
    @endif
    data-consent-version="{{ \App\Support\Consent::VERSION }}"
    data-consent-days="{{ \App\Support\Consent::DAYS }}"
>
    <a class="skip" href="#contenuto">Vai al contenuto</a>

    @include('partials.nav')

    <main id="contenuto">
        @yield('content')
    </main>

    @include('partials.footer', ['hidePs' => trim($__env->yieldContent('hide_ps')) === '1'])

    @include('partials.consent')

    <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
</body>
</html>
