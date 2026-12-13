{{--
    Variante estetica: GLASSMORPHISM.
    Stessi contenuti della home (config/pav.php), solo lo stile cambia.
    Macchie di colore sfocate che si muovono piano (arancio, pesca, rosa, azzurro, giallo),
    sopra pannelli di vetro smerigliato. Plus Jakarta Sans. Niente foto.
--}}
@php
    $services = config('pav.services');
    $cases = config('pav.cases');
@endphp
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Glassmorphism — Produce a Value</title>
    <meta name="theme-color" content="#FFE9DD">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    <style>
        :root {
            --ink: #16130F;
            --muted: #4A433B;
            --accent: #FF3D00;
            --glass: rgba(255, 255, 255, .42);
            --glass-strong: rgba(255, 255, 255, .62);
            --edge: rgba(255, 255, 255, .7);
            --pad: clamp(16px, 4vw, 56px);
            --max: 1240px;
            --r: 24px;
            --sans: "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif;
            --ease: cubic-bezier(.2, .7, .2, 1);
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body { margin: 0; color: var(--ink); font: 400 17px/1.55 var(--sans); -webkit-font-smoothing: antialiased; background: #FFF1E8; overflow-x: hidden; }
        a { color: inherit; }
        h1, h2, h3, p, ol, ul, dl, dd { margin: 0; padding: 0; }
        ol, ul { list-style: none; }
        :focus-visible { outline: 3px solid var(--ink); outline-offset: 3px; border-radius: 8px; }
        .skip { position: absolute; left: var(--pad); top: -60px; background: var(--ink); color: #fff; padding: 10px 14px; z-index: 100; border-radius: 10px; }
        .skip:focus { top: 12px; }
        .wrap { width: 100%; max-width: calc(var(--max) + var(--pad) * 2); margin: 0 auto; padding: 0 var(--pad); }

        /* the coloured light behind the glass */
        .blobs { position: fixed; inset: 0; z-index: -1; overflow: hidden; pointer-events: none; }
        .blob { position: absolute; border-radius: 50%; filter: blur(70px); opacity: .85; animation: float 26s ease-in-out infinite alternate; }
        .b1 { width: 52vw; height: 52vw; left: -12vw; top: -14vw; background: #FF7A45; }
        .b2 { width: 44vw; height: 44vw; right: -10vw; top: 6vh; background: #7CC8FF; animation-duration: 32s; animation-delay: -8s; }
        .b3 { width: 40vw; height: 40vw; left: 26vw; bottom: -18vw; background: #FFB3C7; animation-duration: 29s; animation-delay: -14s; }
        .b4 { width: 30vw; height: 30vw; right: 12vw; bottom: 4vh; background: #FFD66B; animation-duration: 35s; animation-delay: -4s; }
        .b5 { width: 26vw; height: 26vw; left: 8vw; top: 46vh; background: var(--accent); opacity: .55; animation-duration: 38s; }
        @keyframes float {
            0% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(6vw, 4vh) scale(1.08); }
            100% { transform: translate(-4vw, 8vh) scale(.95); }
        }

        /* glass */
        .glass { position: relative; background: var(--glass-strong); border: 1px solid var(--edge); border-radius: var(--r); box-shadow: 0 10px 40px -12px rgba(80, 40, 10, .25), inset 0 1px 0 rgba(255,255,255,.8); overflow: hidden; }
        .glass::before { content: ""; position: absolute; inset: 0; pointer-events: none; background: linear-gradient(125deg, rgba(255,255,255,.55) 0%, rgba(255,255,255,0) 32%, rgba(255,255,255,0) 68%, rgba(255,255,255,.18) 100%); }
        .glass > * { position: relative; }
        @supports ((backdrop-filter: blur(1px)) or (-webkit-backdrop-filter: blur(1px))) {
            .glass { background: var(--glass); backdrop-filter: blur(22px) saturate(160%); -webkit-backdrop-filter: blur(22px) saturate(160%); }
        }

        .chip { display: inline-flex; align-items: center; gap: 8px; padding: 7px 14px; border-radius: 999px; font: 600 13px/1 var(--sans); background: rgba(255,255,255,.55); border: 1px solid var(--edge); }
        .chip::before { content: ""; width: 8px; height: 8px; border-radius: 50%; background: var(--accent); box-shadow: 0 0 10px var(--accent); }

        .btn { display: inline-flex; align-items: center; gap: 10px; min-height: 52px; padding: 0 24px; border-radius: 999px; background: var(--ink); color: #fff; text-decoration: none; font: 700 16px/1 var(--sans); box-shadow: 0 10px 24px -10px rgba(22,19,15,.6); transition: transform .2s var(--ease), box-shadow .2s var(--ease), background .2s; }
        .btn:hover { transform: translateY(-2px); background: #2A241E; box-shadow: 0 16px 30px -12px rgba(22,19,15,.6); }
        .btn:active { transform: translateY(0) scale(.98); }
        .btn svg { width: 18px; height: 18px; fill: none; stroke: currentColor; stroke-width: 2; transition: transform .2s var(--ease); }
        .btn:hover svg { transform: translateX(3px); }
        .btn--glass { background: rgba(255,255,255,.5); color: var(--ink); border: 1px solid var(--edge); box-shadow: none; }
        .btn--glass:hover { background: rgba(255,255,255,.75); }
        @supports ((backdrop-filter: blur(1px)) or (-webkit-backdrop-filter: blur(1px))) { .btn--glass { backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); } }
        .link { display: inline-flex; align-items: center; min-height: 44px; font-weight: 700; text-decoration: none; background: linear-gradient(currentColor, currentColor) 0 calc(100% - 10px) / 0 2px no-repeat; transition: background-size .3s var(--ease); }
        .link:hover { background-size: 100% 2px; }

        /* nav */
        .nav { position: sticky; top: 12px; z-index: 50; margin-top: 12px; }
        .nav__bar { display: flex; align-items: center; justify-content: space-between; height: 64px; padding: 0 10px 0 22px; border-radius: 999px; }
        .mark { display: inline-flex; align-items: center; gap: 10px; min-height: 44px; text-decoration: none; font-weight: 800; letter-spacing: -.01em; }
        .mark i { width: 22px; height: 22px; border-radius: 50%; background: radial-gradient(circle at 30% 30%, #FFB08C, var(--accent)); box-shadow: 0 0 14px rgba(255,61,0,.5); }
        .nav__links { display: flex; align-items: center; gap: 28px; font-size: 15px; font-weight: 500; }
        .nav__links .link { font-weight: 600; }
        .nav .btn { min-height: 44px; padding: 0 18px; font-size: 14px; }

        /* sections */
        main > section { padding: clamp(72px, 11vh, 120px) 0; }
        @media (min-width: 900px) and (min-height: 700px) {
            main > section { min-height: 100svh; display: flex; align-items: center; }
            main > section.hero { min-height: calc(100svh - 76px); padding: clamp(28px, 4vh, 48px) 0; }
        }
        .sec__title { font: 800 clamp(34px, 4vw, 56px)/1.06 var(--sans); letter-spacing: -.035em; max-width: 20ch; margin-top: 18px; text-wrap: balance; }
        .sec__title span { color: var(--muted); font-weight: 600; }
        .sec__lead { color: var(--muted); max-width: 46ch; margin-top: 16px; font-size: 18px; }

        /* hero */
        .hero__grid { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr); gap: clamp(24px, 3vw, 48px); align-items: center; }
        .hero__copy { padding: clamp(28px, 3.4vw, 52px); }
        .hero__title { font: 800 clamp(44px, min(5.6vw, 9vh), 84px)/1 var(--sans); letter-spacing: -.045em; margin: 22px 0 20px; }
        .hero__title em { font-style: normal; display: block; background: linear-gradient(90deg, var(--accent), #FF7A45 60%, #E8590C); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .hero__sub { color: var(--muted); font-size: clamp(16px, 1.3vw, 18px); max-width: 50ch; }
        .hero__actions { display: flex; flex-wrap: wrap; align-items: center; gap: 14px; margin-top: 28px; }
        .receipt { padding: clamp(24px, 2.6vw, 36px); }
        .receipt__head { display: flex; justify-content: space-between; gap: 12px; font: 600 14px/1.3 var(--sans); color: var(--muted); }
        .receipt__num { display: block; font: 800 clamp(44px, 4.6vw, 68px)/1 var(--sans); letter-spacing: -.04em; margin-top: 18px; }
        .receipt__unit { color: var(--muted); font-weight: 600; }
        .receipt__grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-top: 22px; }
        .receipt__grid div { padding: 14px 16px; border-radius: 16px; background: rgba(255,255,255,.5); border: 1px solid var(--edge); }
        .receipt__grid dd { font: 800 22px/1.1 var(--sans); letter-spacing: -.02em; }
        .receipt__grid dt { font-size: 13px; color: var(--muted); margin-top: 4px; }
        .receipt__foot { margin-top: 16px; font-size: 13px; color: var(--muted); }

        .js [data-enter] .hero__copy, .js [data-enter] .receipt { opacity: 0; transform: translateY(18px); filter: blur(6px); }
        .js .is-in[data-enter] .hero__copy, .js .is-in[data-enter] .receipt { opacity: 1; transform: none; filter: none; transition: opacity .9s var(--ease), transform .9s var(--ease), filter .9s var(--ease); }
        .js .is-in[data-enter] .receipt { transition-delay: .15s; }

        /* pain */
        .pain { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.25fr); gap: clamp(28px, 4vw, 64px); align-items: center; }
        .pain ol { display: grid; gap: 12px; }
        .pain li { display: grid; grid-template-columns: 48px minmax(0, 1fr); align-items: center; gap: 16px; padding: 16px 20px 16px 16px; border-radius: 20px; transition: transform .25s var(--ease); }
        .pain li:hover { transform: translateX(6px); }
        .pain__n { display: grid; place-items: center; width: 48px; height: 48px; border-radius: 14px; background: rgba(255,255,255,.65); border: 1px solid var(--edge); font-weight: 800; }
        .pain li.last { background: rgba(22,19,15,.82); color: #fff; border-color: rgba(255,255,255,.25); }
        .pain li.last .pain__n { background: var(--accent); color: #fff; border-color: transparent; }
        .pain li.last strong { color: #FFD3C2; }

        /* paths */
        .paths { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px; margin-top: 44px; }
        .path { display: flex; flex-direction: column; min-height: 280px; padding: 28px; text-decoration: none; transition: transform .25s var(--ease), box-shadow .25s var(--ease); }
        .path:hover { transform: translateY(-4px); box-shadow: 0 22px 48px -16px rgba(80,40,10,.35), inset 0 1px 0 rgba(255,255,255,.8); }
        .path__for { font: 700 13px/1 var(--sans); text-transform: uppercase; letter-spacing: .08em; color: var(--accent); }
        .path__title { font: 800 clamp(22px, 2vw, 28px)/1.15 var(--sans); letter-spacing: -.025em; margin-top: 16px; }
        .path__note { color: var(--muted); margin-top: 10px; font-size: 15px; }
        .path__go { margin-top: auto; padding-top: 20px; display: flex; align-items: center; justify-content: space-between; font-weight: 700; }
        .path__go svg { width: 40px; height: 40px; padding: 10px; border-radius: 50%; background: rgba(255,255,255,.65); border: 1px solid var(--edge); fill: none; stroke: currentColor; stroke-width: 2; transition: transform .25s var(--ease), background .25s; }
        .path:hover .path__go svg { transform: translateX(4px); background: var(--ink); stroke: #fff; }
        .dev { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px 28px; margin-top: 20px; padding: 20px 28px; text-decoration: none; border-radius: 20px; }
        .dev__k { font-weight: 800; }
        .dev__v { color: var(--muted); flex: 1; min-width: 240px; }

        /* cases */
        .cases { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; margin-top: 44px; }
        .case { padding: clamp(22px, 2.4vw, 32px); display: flex; flex-direction: column; min-width: 0; overflow-wrap: anywhere; }
        .case__head { display: flex; justify-content: space-between; gap: 12px; align-items: start; }
        .case__name { font: 800 20px/1.2 var(--sans); }
        .case__service { font: 600 12px/1.2 var(--sans); padding: 6px 10px; border-radius: 999px; background: rgba(255,255,255,.6); border: 1px solid var(--edge); white-space: nowrap; }
        .case__what { color: var(--muted); font-size: 15px; margin-top: 6px; }
        .case__value { display: block; font: 800 clamp(40px, 4vw, 60px)/1 var(--sans); letter-spacing: -.04em; margin-top: 22px; }
        .case__label { display: block; color: var(--muted); font-size: 15px; margin-top: 8px; }
        .case__rows { margin-top: 18px; }
        .case__rows div { display: flex; justify-content: space-between; gap: 12px; padding: 9px 0; border-top: 1px solid rgba(255,255,255,.7); font-size: 14px; }
        .case__rows dt { color: var(--muted); }
        .case__rows dd { font-weight: 700; text-align: right; }
        .case .link { margin-top: 10px; align-self: flex-start; font-size: 15px; }

        /* guarantee */
        .guar { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.2fr); gap: clamp(28px, 4vw, 64px); align-items: center; }
        .orb { justify-self: center; position: relative; width: min(100%, 420px); aspect-ratio: 1; border-radius: 50%; display: grid; place-items: center; text-align: center; }
        .orb__big { font: 800 clamp(80px, 9vw, 132px)/.9 var(--sans); letter-spacing: -.05em; background: linear-gradient(160deg, var(--accent), #FF8A5B); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .orb__small { color: var(--muted); font-weight: 600; margin-top: 8px; }
        .orb::after { content: ""; position: absolute; inset: 14px; border-radius: 50%; border: 1px dashed rgba(22,19,15,.25); }
        .guar__card { padding: clamp(28px, 3.2vw, 48px); }
        .guar__body { color: var(--muted); max-width: 48ch; margin: 18px 0 26px; font-size: 18px; }

        /* close */
        .close { text-align: center; display: flex; flex-direction: column; align-items: center; padding: clamp(36px, 5vw, 72px) clamp(20px, 4vw, 64px); }
        .close__title { font: 800 clamp(38px, 5vw, 72px)/1.04 var(--sans); letter-spacing: -.04em; max-width: 16ch; margin: 18px 0; text-wrap: balance; }
        .close__title span { display: block; color: var(--muted); font-weight: 600; }
        .close__sub { color: var(--muted); max-width: 50ch; margin-bottom: 30px; font-size: 18px; }
        .ps { margin-top: 40px; max-width: 680px; text-align: left; padding: 20px 24px; border-radius: 18px; background: rgba(255,255,255,.5); border: 1px solid var(--edge); font-size: 15px; color: var(--muted); }
        .ps b { color: var(--ink); margin-right: 6px; }

        /* footer */
        .foot { padding: 0 0 48px; }
        .foot__inner { padding: 36px clamp(22px, 3vw, 40px) 28px; }
        .foot__cols { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 28px; font-size: 14px; }
        .foot__h { font-weight: 700; margin-bottom: 10px; }
        .foot nav a { display: block; padding: 5px 0; text-decoration: none; color: var(--muted); }
        .foot nav a:hover { color: var(--ink); }
        .foot__legal { display: flex; flex-wrap: wrap; gap: 6px 22px; margin-top: 28px; padding-top: 16px; border-top: 1px solid rgba(255,255,255,.7); font-size: 13px; color: var(--muted); }

        @media (max-width: 1080px) {
            .paths { grid-template-columns: minmax(0, 1fr); }
            .path { min-height: 0; }
        }
        @media (max-width: 899px) {
            .nav__links .link { display: none; }
            .hero__grid, .pain, .guar, .cases { grid-template-columns: minmax(0, 1fr); }
            .orb { width: min(80vw, 340px); }
            .foot__cols { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .blob { filter: blur(50px); }
        }
        @media (max-width: 520px) {
            .hero__actions .btn, .close .btn { width: 100%; justify-content: center; }
            .case__head { flex-direction: column; }
            .pain li { grid-template-columns: 40px minmax(0, 1fr); padding: 14px; }
            .pain__n { width: 40px; height: 40px; }
            .nav__bar { padding-left: 16px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .js [data-enter] .hero__copy, .js [data-enter] .receipt { opacity: 1; transform: none; filter: none; }
        }
    </style>
    <script>document.documentElement.classList.add('js');</script>
</head>
<body>
<a class="skip" href="#contenuto">Vai al contenuto</a>

<div class="blobs" aria-hidden="true"><span class="blob b1"></span><span class="blob b2"></span><span class="blob b3"></span><span class="blob b4"></span><span class="blob b5"></span></div>

<header class="nav">
    <div class="wrap">
        <div class="nav__bar glass">
            <a class="mark" href="{{ route('home') }}" aria-label="Produce a Value, home"><i aria-hidden="true"></i>Produce a Value</a>
            <nav class="nav__links" aria-label="Principale">
                <a class="link" href="{{ route('servizi') }}">Servizi</a>
                <a class="link" href="{{ route('risultati') }}">Risultati</a>
                <a class="link" href="{{ route('garanzia') }}">Garanzia</a>
                <a class="btn" href="{{ route('audit') }}">Audit gratuito</a>
            </nav>
        </div>
    </div>
</header>

<main id="contenuto">

    <section class="hero" data-enter>
        <div class="wrap hero__grid">
            <div class="hero__copy glass">
                <p class="chip">Performance marketing per e-commerce e lead generation</p>
                <h1 class="hero__title">+25% di ROAS in 90&nbsp;giorni. <em>O ti ridiamo la&nbsp;fee.</em></h1>
                <p class="hero__sub">Gestiamo Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è salito almeno del 25%, rimborsiamo tutto il costo agenzia. Scritto nel contratto.</p>
                <div class="hero__actions">
                    <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
                    <a class="btn btn--glass" href="{{ route('risultati') }}">Guarda i risultati</a>
                </div>
            </div>
            <aside class="receipt glass" aria-label="Risultati Concord Supply, primi 6 mesi">
                <div class="receipt__head"><span>Concord Supply</span><span>Primi 6 mesi</span></div>
                <p><span class="receipt__num">$870.740</span><span class="receipt__unit">di revenue</span></p>
                <dl class="receipt__grid">
                    <div><dd>37</dd><dt>ROAS globale</dt></div>
                    <div><dd>oltre $2.950</dd><dt>Ordine medio</dt></div>
                    <div><dd>55%</dd><dt>Utile netto ante imposte</dt></div>
                    <div><dd>$1,7 mln</dd><dt>Previsione primo anno</dt></div>
                </dl>
                <p class="receipt__foot">Brand reale · numeri pubblicabili · nessun NDA</p>
            </aside>
        </div>
    </section>

    <section class="sec--pain">
        <div class="wrap pain">
            <div>
                <p class="chip">Il problema</p>
                <h2 class="sec__title">Il tuo budget pubblicitario sta pagando <span>gli errori di qualcun altro.</span></h2>
            </div>
            <ol>
                <li class="glass"><span class="pain__n">A</span><p>Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.</p></li>
                <li class="glass"><span class="pain__n">B</span><p>Le creatività girano da mesi. Il CPM sale, il CTR scende, e la risposta è sempre «alziamo il budget».</p></li>
                <li class="glass"><span class="pain__n">C</span><p>Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.</p></li>
                <li class="glass"><span class="pain__n">D</span><p>Ogni tentativo di scalare finisce con il costo per acquisto raddoppiato.</p></li>
                <li class="glass last"><span class="pain__n">E</span><p>Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi. <strong>Questo è il punto che abbiamo eliminato.</strong></p></li>
            </ol>
        </div>
    </section>

    <section class="sec--paths">
        <div class="wrap">
            <p class="chip">Servizi</p>
            <h2 class="sec__title">Scegli il tuo caso. <span>Ognuno ha la sua garanzia.</span></h2>
            <ul class="paths">
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'marketing')
                    <li>
                        <a class="path glass" href="{{ route('servizi.show', $slug) }}">
                            <span class="path__for">{{ $s['nav'] }}</span>
                            <span class="path__title">{{ strip_tags($s['title']) }}</span>
                            <span class="path__note">{{ $s['nav_note'] }}</span>
                            <span class="path__go">Vedi il servizio <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <a class="dev glass" href="{{ route('servizi') }}">
                <span class="dev__k">Sviluppo su misura</span>
                <span class="dev__v">Funnel custom, ticketing per eventi, e-commerce Shopify o 100% custom.</span>
                <span class="link">Vedi tutti i servizi</span>
            </a>
        </div>
    </section>

    <section class="sec--cases">
        <div class="wrap">
            <p class="chip">Risultati</p>
            <h2 class="sec__title">Risultati con nome, cognome e sito.</h2>
            <p class="sec__lead">Niente «+300%» senza contesto: brand, periodo, cifra. Apri i siti e controlla.</p>
            <div class="cases">
                @foreach ($cases as $case)
                    <article class="case glass">
                        <header class="case__head">
                            <h3 class="case__name">{{ $case['name'] }}</h3>
                            <span class="case__service">{{ $case['service'] }}</span>
                        </header>
                        <p class="case__what">{{ $case['what'] }}</p>
                        <p><span class="case__value">{{ $case['headline']['value'] }}</span><span class="case__label">{{ $case['headline']['label'] }}</span></p>
                        <dl class="case__rows">
                            @foreach (array_slice($case['rows'], 0, 3) as [$k, $v])
                                <div><dt>{{ $k }}</dt><dd>{{ $v }}</dd></div>
                            @endforeach
                        </dl>
                        <a class="link" href="{{ $case['url'] }}" target="_blank" rel="noopener">{{ $case['domain'] }} ↗</a>
                    </article>
                @endforeach
            </div>
            <p style="margin-top:32px"><a class="btn btn--glass" href="{{ route('risultati') }}">Leggi i casi completi</a></p>
        </div>
    </section>

    <section class="sec--guarantee">
        <div class="wrap guar">
            <div class="orb glass" aria-hidden="true">
                <div><p class="orb__big">+25%</p><p class="orb__small">o la fee torna a te</p></div>
            </div>
            <div class="guar__card glass">
                <p class="chip">Garanzia</p>
                <h2 class="sec__title">Se non portiamo il +25%, <span>la fee te la ridiamo.</span></h2>
                <p class="guar__body">Per gli e-commerce, rimborso totale dopo 90 giorni. Per la lead generation, lavoriamo gratis finché non ci arriviamo. Le condizioni le trovi scritte prima di firmare, non dopo.</p>
                <a class="btn" href="{{ route('garanzia') }}">Leggi la garanzia</a>
            </div>
        </div>
    </section>

    <section class="sec--close">
        <div class="wrap">
            <div class="close glass">
                <p class="chip">Audit gratuito</p>
                <h2 class="close__title">Almeno 10 errori nel tuo account. <span>Trovati prima della call, gratis.</span></h2>
                <p class="close__sub">Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget. Valore 340 €, per te zero.</p>
                <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
                <p class="ps"><b>P.S.</b>Riassunto per chi è arrivato qui scorrendo: ti mostriamo almeno 10 errori gratis. Se poi lavoriamo insieme e il ROAS non sale del 25% in 90 giorni, la fee te la ridiamo. L’unico modo per perderci è continuare a pagare chi non garantisce niente.</p>
            </div>
        </div>
    </section>

</main>

<footer class="foot">
    <div class="wrap">
        <div class="foot__inner glass">
            <div class="foot__cols">
                <div><a class="mark" href="{{ route('home') }}"><i aria-hidden="true"></i>Produce a Value</a></div>
                <nav aria-label="Marketing con garanzia">
                    <p class="foot__h">Marketing con garanzia</p>
                    @foreach ($services as $slug => $s)
                        @continue($s['group'] !== 'marketing')
                        <a href="{{ route('servizi.show', $slug) }}">{{ $s['nav'] }}</a>
                    @endforeach
                </nav>
                <nav aria-label="Sviluppo su misura">
                    <p class="foot__h">Sviluppo su misura</p>
                    @foreach ($services as $slug => $s)
                        @continue($s['group'] !== 'sviluppo')
                        <a href="{{ route('servizi.show', $slug) }}">{{ $s['nav'] }}</a>
                    @endforeach
                </nav>
                <nav aria-label="Agenzia">
                    <p class="foot__h">Agenzia</p>
                    <a href="{{ route('risultati') }}">Risultati</a>
                    <a href="{{ route('garanzia') }}">Garanzia</a>
                    <a href="{{ route('audit') }}">Audit gratuito</a>
                    <a href="{{ route('preventivo') }}">Preventivo sviluppo</a>
                </nav>
            </div>
            <div class="foot__legal">
                <span>© {{ date('Y') }} Produce a Value</span>
                <a href="{{ route('privacy') }}">Privacy</a>
                <span>I nomi dei brand citati appartengono ai rispettivi proprietari.</span>
            </div>
        </div>
    </div>
</footer>

<script>
    requestAnimationFrame(() => document.querySelectorAll('[data-enter]').forEach(el => el.classList.add('is-in')));
</script>
</body>
</html>
