<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Richieste') · Produce a Value</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
    <style>
        body { background: var(--bg); }
        .adm { max-width: 1100px; margin: 0 auto; padding: 32px var(--pad) 64px; }
        .adm__bar { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 24px; }
        .adm__tabs { display: flex; gap: 8px; margin-bottom: 16px; flex-wrap: wrap; }
        .adm__tab { padding: 10px 16px; border-radius: 999px; background: var(--tile-2); color: var(--ink); text-decoration: none; font-weight: 600; font-size: 14px; }
        .adm__tab[aria-current="page"] { background: var(--ink); color: var(--on-dark); }
        .adm__table { width: 100%; border-collapse: collapse; font-size: 15px; }
        .adm__table th { text-align: left; padding: 10px 12px; font: 500 12px/1.3 var(--mono); text-transform: uppercase; letter-spacing: .06em; color: var(--muted); border-bottom: 1px solid var(--line); }
        .adm__table td { padding: 14px 12px; border-bottom: 1px solid var(--line); vertical-align: top; }
        .adm__table tr:last-child td { border-bottom: 0; }
        .adm__table a { color: var(--ink); font-weight: 600; }
        .adm__muted { color: var(--muted); }
        .adm__dl { display: grid; grid-template-columns: 160px 1fr; gap: 12px 20px; margin: 20px 0; }
        .adm__dl dt { color: var(--muted); }
        .adm__long { white-space: pre-wrap; background: var(--bg); border-radius: var(--r-s); padding: 16px; margin-top: 8px; }
        .adm__pager { display: flex; justify-content: space-between; margin-top: 16px; }
        .adm__err { color: var(--error); margin-top: 8px; font-size: 14px; }
        @media (max-width: 700px) {
            .adm__hide-sm { display: none; }
            .adm__dl { grid-template-columns: 1fr; gap: 4px; }
            .adm__dl dd { margin-bottom: 10px; }
        }
    </style>
</head>
<body>
<main class="adm">
    @yield('content')
</main>
</body>
</html>
