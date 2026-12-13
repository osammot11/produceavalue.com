<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Varianti estetiche — Produce a Value</title>
    <style>
        body { margin: 0; font: 16px/1.5 system-ui, sans-serif; color: #111; background: #f6f6f4; }
        main { max-width: 760px; margin: 0 auto; padding: 72px 24px 120px; }
        h1 { font-size: 28px; font-weight: 600; margin: 0 0 8px; }
        p { color: #666; margin: 0 0 40px; }
        ul { list-style: none; margin: 0; padding: 0; border-top: 1px solid #ddd; }
        a { display: flex; justify-content: space-between; gap: 24px; padding: 20px 0; border-bottom: 1px solid #ddd; color: inherit; text-decoration: none; }
        a:hover strong { text-decoration: underline; }
        span { color: #777; text-align: right; }
    </style>
</head>
<body>
<main>
    <h1>Varianti estetiche della home</h1>
    <p>Stessi contenuti, stili diversi. Visibili solo in locale.</p>
    <ul>
        <li><a href="{{ route('home') }}"><strong>Originale</strong><span>Brutalista: carta, inchiostro, arancio segnale.</span></a></li>
        @foreach (config('varianti') as $k => $v)
            <li><a href="{{ route('varianti.show', $k) }}"><strong>{{ $v['nome'] }}</strong><span>{{ $v['nota'] }}</span></a></li>
        @endforeach
    </ul>
</main>
</body>
</html>
