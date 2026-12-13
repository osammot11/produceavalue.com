{{--
    Variante estetica: NEUMORPHISM (soft UI).
    Stessi contenuti della home (config/pav.php), solo lo stile cambia.
    Un'unica superficie grigio-azzurra; gli elementi sono estrusi (ombra doppia chiara/scura)
    o incavati (inset). Angoli 20–32px, nessun bordo. Manrope. Testo #2E3440 per il contrasto.
    L'arancio #FF3D00 solo nel bottone primario e in pochi indicatori (pallino acceso, anello +25%).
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
    <title>Neumorphism — Produce a Value</title>
    <meta name="theme-color" content="#E4E9F0">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap">
    <style>
        :root {
            --bg: #E4E9F0;
            --ink: #2E3440;
            --muted: #4C566A;
            --light: rgba(255, 255, 255, .9);
            --dark: rgba(163, 177, 198, .75);
            --orange: #FF3D00;
            --out: 9px 9px 18px var(--dark), -9px -9px 18px var(--light);
            --out-lg: 14px 14px 28px var(--dark), -14px -14px 28px var(--light);
            --out-sm: 5px 5px 10px var(--dark), -5px -5px 10px var(--light);
            --in: inset 6px 6px 12px var(--dark), inset -6px -6px 12px var(--light);
            --in-sm: inset 3px 3px 6px var(--dark), inset -3px -3px 6px var(--light);
            --pad: clamp(18px, 4vw, 56px);
            --max: 1240px;
            --r: 28px;
            --font: "Manrope", ui-sans-serif, system-ui, sans-serif;
            --ease: cubic-bezier(.2, .7, .2, 1);
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body { margin: 0; background: var(--bg); color: var(--ink); font: 500 17px/1.6 var(--font); -webkit-font-smoothing: antialiased; overflow-x: hidden; }
        a { color: inherit; }
        h1, h2, h3, p, ol, ul, dl, dd { margin: 0; padding: 0; }
        ol, ul { list-style: none; }
        :focus-visible { outline: 3px solid var(--ink); outline-offset: 4px; }

        .skip { position: absolute; left: var(--pad); top: -60px; background: var(--ink); color: #fff; padding: 10px 14px; border-radius: 12px; z-index: 100; }
        .skip:focus { top: 12px; }
        .wrap { width: 100%; max-width: calc(var(--max) + var(--pad) * 2); margin: 0 auto; padding: 0 var(--pad); }

        /* small inset chip used as label */
        .chip { display: inline-flex; align-items: center; gap: 10px; padding: 8px 16px; border-radius: 999px; box-shadow: var(--in-sm); font-size: 13px; font-weight: 700; color: var(--muted); letter-spacing: .02em; }
        .led { width: 10px; height: 10px; border-radius: 50%; background: var(--orange); box-shadow: 0 0 0 3px rgba(255, 61, 0, .15), 0 0 10px rgba(255, 61, 0, .6); }

        /* buttons: raised, pressed on click */
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 12px; min-height: 60px; padding: 0 30px; border-radius: 999px; text-decoration: none; font: 800 19px/1 var(--font); background: var(--orange); color: #fff; box-shadow: 8px 8px 16px rgba(163, 177, 198, .9), -8px -8px 16px var(--light); transition: box-shadow .2s var(--ease), transform .2s var(--ease); }
        .btn:hover { box-shadow: 12px 12px 22px rgba(163, 177, 198, .95), -12px -12px 22px var(--light); }
        .btn:active { box-shadow: inset 4px 4px 10px rgba(150, 30, 0, .55), inset -4px -4px 10px rgba(255, 140, 100, .5); transform: scale(.99); }
        .btn svg { width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-width: 2.4; }
        .soft { display: inline-flex; align-items: center; justify-content: center; gap: 10px; min-height: 52px; padding: 0 24px; border-radius: 999px; text-decoration: none; font-weight: 700; background: var(--bg); box-shadow: var(--out-sm); transition: box-shadow .2s var(--ease), color .2s; }
        .soft:hover { box-shadow: var(--out); }
        .soft:active { box-shadow: var(--in-sm); }

        /* nav: a floating raised bar */
        .nav { position: sticky; top: 14px; z-index: 50; padding: 0 var(--pad); }
        .nav__bar { max-width: var(--max); margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 16px; height: 72px; padding: 0 12px 0 20px; border-radius: 999px; background: var(--bg); box-shadow: var(--out); }
        .mark { display: inline-flex; align-items: center; gap: 12px; text-decoration: none; font-weight: 800; font-size: 17px; }
        .mark b { display: grid; place-items: center; width: 44px; height: 44px; border-radius: 50%; box-shadow: var(--in-sm); font-size: 12px; }
        .nav__links { display: flex; align-items: center; gap: 8px; }
        .nav__links .soft { min-height: 48px; padding: 0 18px; font-size: 15px; box-shadow: none; }
        .nav__links .soft:hover { box-shadow: var(--out-sm); }
        .nav__links .soft:active { box-shadow: var(--in-sm); }
        .nav .btn { min-height: 52px; font-size: 16px; padding: 0 22px; }

        /* sections */
        main > section { padding: clamp(80px, 12vh, 140px) 0; }
        @media (min-width: 900px) and (min-height: 700px) {
            main > section { min-height: 100svh; display: flex; align-items: center; }
            main > section.hero { min-height: calc(100svh - 86px); padding: 32px 0; }
        }
        .sec__title { font-size: clamp(32px, 3.8vw, 52px); line-height: 1.1; font-weight: 800; letter-spacing: -.03em; max-width: 20ch; margin-top: 22px; text-wrap: balance; }
        .sec__title span { color: var(--muted); font-weight: 600; }
        .sec__lead { color: var(--muted); max-width: 48ch; margin-top: 18px; font-size: 18px; }

        /* hero */
        .hero__grid { display: grid; grid-template-columns: 1.2fr 1fr; gap: clamp(32px, 4vw, 72px); align-items: center; }
        .hero__title { font-size: clamp(42px, 5.4vw, 80px); line-height: 1.02; font-weight: 800; letter-spacing: -.04em; margin: 24px 0 22px; }
        .hero__title span { display: block; color: var(--muted); font-weight: 600; }
        .hero__sub { color: var(--muted); font-size: clamp(17px, 1.3vw, 19px); max-width: 50ch; }
        .hero__actions { display: flex; flex-wrap: wrap; gap: 20px; margin-top: 34px; }

        .panel { border-radius: 36px; background: var(--bg); box-shadow: var(--out-lg); padding: clamp(24px, 2.6vw, 36px); }
        .panel__head { display: flex; justify-content: space-between; align-items: center; gap: 12px; }
        .panel__head strong { font-weight: 800; }
        .well { margin-top: 22px; border-radius: 24px; box-shadow: var(--in); padding: 22px 24px; }
        .well__num { display: block; font-size: clamp(40px, 4.2vw, 60px); font-weight: 800; letter-spacing: -.04em; line-height: 1; font-variant-numeric: tabular-nums; }
        .well__unit { display: block; color: var(--muted); margin-top: 6px; font-size: 15px; }
        .panel dl { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-top: 18px; }
        .panel dl div { border-radius: 20px; box-shadow: var(--out-sm); padding: 14px 16px; }
        .panel dd { font-size: 22px; font-weight: 800; letter-spacing: -.02em; font-variant-numeric: tabular-nums; }
        .panel dt { font-size: 13px; color: var(--muted); font-weight: 600; line-height: 1.3; }
        .panel__foot { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: 18px; font-size: 13px; color: var(--muted); font-weight: 600; }
        .switch { width: 52px; height: 30px; border-radius: 999px; box-shadow: var(--in-sm); position: relative; flex: none; }
        .switch::after { content: ""; position: absolute; top: 4px; left: 26px; width: 22px; height: 22px; border-radius: 50%; background: var(--orange); box-shadow: 2px 2px 5px rgba(150, 30, 0, .4); }

        /* entrance, once */
        .js [data-enter] .hero__copy, .js [data-enter] .panel { opacity: 0; transform: translateY(18px); }
        .js .is-in[data-enter] .hero__copy, .js .is-in[data-enter] .panel { opacity: 1; transform: none; transition: opacity .9s var(--ease), transform .9s var(--ease); }
        .js .is-in[data-enter] .panel { transition-delay: .12s; }

        /* pain: keys */
        .pain { display: grid; grid-template-columns: 1fr 1.4fr; gap: clamp(32px, 4vw, 72px); align-items: center; }
        .keys { display: grid; gap: 18px; }
        .key { display: grid; grid-template-columns: 56px 1fr; gap: 18px; align-items: center; padding: 16px 22px 16px 16px; border-radius: 24px; background: var(--bg); box-shadow: var(--out); transition: box-shadow .25s var(--ease); }
        .key:hover { box-shadow: var(--out-lg); }
        .key__n { display: grid; place-items: center; width: 56px; height: 56px; border-radius: 18px; box-shadow: var(--in-sm); font-weight: 800; font-size: 20px; color: var(--muted); }
        .key p { font-size: clamp(16px, 1.25vw, 18px); }
        .key--on { box-shadow: var(--in); }
        .key--on:hover { box-shadow: var(--in); }
        .key--on .key__n { box-shadow: var(--out-sm); color: var(--orange); }
        .key strong { font-weight: 800; }

        /* paths: big buttons */
        .paths { display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px; margin-top: clamp(40px, 6vh, 64px); }
        .path { display: flex; flex-direction: column; min-height: 300px; padding: 28px; border-radius: 32px; background: var(--bg); box-shadow: var(--out); text-decoration: none; transition: box-shadow .25s var(--ease); }
        .path:hover { box-shadow: var(--out-lg); }
        .path:active { box-shadow: var(--in); }
        .path__icon { display: grid; place-items: center; width: 56px; height: 56px; border-radius: 50%; box-shadow: var(--in-sm); color: var(--muted); font-weight: 800; }
        .path__for { margin-top: 24px; font-size: 14px; font-weight: 700; color: var(--muted); }
        .path__title { margin-top: 8px; font-size: clamp(22px, 1.9vw, 27px); font-weight: 800; line-height: 1.2; letter-spacing: -.02em; }
        .path__go { margin-top: auto; padding-top: 24px; display: flex; justify-content: space-between; align-items: center; font-weight: 700; }
        .path__go svg { width: 48px; height: 48px; padding: 14px; border-radius: 50%; box-shadow: var(--out-sm); fill: none; stroke: currentColor; stroke-width: 2.2; transition: box-shadow .2s, transform .25s var(--ease); }
        .path:hover .path__go svg { transform: translateX(4px); }
        .dev { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px 32px; margin-top: 28px; padding: 22px 28px; border-radius: 28px; box-shadow: var(--in); text-decoration: none; }
        .dev__k { font-weight: 800; }
        .dev__v { color: var(--muted); flex: 1 1 360px; }
        .dev .soft { min-height: 48px; }

        /* cases */
        .cases { display: grid; grid-template-columns: repeat(2, 1fr); gap: 28px; margin-top: clamp(40px, 6vh, 64px); }
        .case { display: flex; flex-direction: column; padding: clamp(22px, 2.4vw, 32px); border-radius: 32px; box-shadow: var(--out); }
        .case__head { display: flex; justify-content: space-between; gap: 12px; align-items: center; }
        .case__name { font-size: 19px; font-weight: 800; }
        .case__service { font-size: 12px; font-weight: 700; color: var(--muted); padding: 6px 12px; border-radius: 999px; box-shadow: var(--in-sm); white-space: nowrap; }
        .case__what { color: var(--muted); font-size: 15px; margin-top: 6px; }
        .case .well { margin-top: 18px; padding: 18px 22px; }
        .case__rows { display: grid; gap: 10px; margin-top: 18px; }
        .case__rows div { display: flex; justify-content: space-between; gap: 12px; font-size: 14px; padding: 0 4px; }
        .case__rows dt { color: var(--muted); }
        .case__rows dd { font-weight: 800; text-align: right; }
        .case .soft { margin-top: 20px; align-self: flex-start; min-height: 46px; font-size: 14px; }
        .cases__more { margin-top: 36px; }

        /* guarantee: gauge */
        .guar { display: grid; grid-template-columns: 1fr 1.2fr; gap: clamp(32px, 4vw, 72px); align-items: center; }
        .gauge { justify-self: center; position: relative; width: min(100%, 400px); aspect-ratio: 1; border-radius: 50%; box-shadow: var(--out-lg); display: grid; place-items: center; }
        .gauge__inner { position: absolute; inset: 15%; border-radius: 50%; box-shadow: var(--in); display: grid; place-items: center; text-align: center; }
        .gauge svg { position: absolute; inset: 7%; width: 86%; height: 86%; transform: rotate(-90deg); }
        .gauge circle { fill: none; stroke-width: 10; stroke-linecap: round; }
        .gauge .track { stroke: rgba(163, 177, 198, .35); }
        .gauge .val { stroke: var(--orange); stroke-dasharray: 0 1000; transition: stroke-dasharray 1.6s var(--ease); }
        .gauge.is-on .val { stroke-dasharray: var(--len) 1000; }
        .gauge__big { font-size: clamp(56px, 6vw, 88px); font-weight: 800; letter-spacing: -.05em; line-height: 1; }
        .gauge__small { color: var(--muted); font-weight: 600; font-size: 15px; margin-top: 6px; }
        .guar__body { color: var(--muted); max-width: 48ch; margin: 22px 0 30px; font-size: 18px; }

        /* close */
        .close { display: flex; flex-direction: column; align-items: center; text-align: center; }
        .close__card { width: 100%; max-width: 980px; border-radius: 40px; box-shadow: var(--out-lg); padding: clamp(36px, 6vw, 80px) clamp(24px, 5vw, 72px); display: flex; flex-direction: column; align-items: center; }
        .close__title { font-size: clamp(34px, 4.6vw, 64px); line-height: 1.06; font-weight: 800; letter-spacing: -.04em; max-width: 18ch; margin: 22px 0 18px; }
        .close__title span { display: block; color: var(--muted); font-weight: 600; }
        .close__sub { color: var(--muted); max-width: 50ch; margin-bottom: 34px; }
        .ps { margin-top: 40px; max-width: 760px; text-align: left; border-radius: 24px; box-shadow: var(--in); padding: 22px 26px; font-size: 15px; color: var(--muted); }
        .ps b { color: var(--ink); font-weight: 800; margin-right: 6px; }

        /* footer */
        .foot { padding: 40px 0 120px; font-size: 14px; }
        .foot__card { border-radius: 36px; box-shadow: var(--out); padding: clamp(28px, 4vw, 48px); }
        .foot__cols { display: grid; grid-template-columns: repeat(3, 1fr); gap: 32px; }
        .foot__h { font-weight: 800; margin-bottom: 10px; }
        .foot nav a { display: flex; align-items: center; min-height: 36px; text-decoration: none; color: var(--muted); font-weight: 600; }
        .foot nav a:hover { color: var(--ink); }
        .foot__legal { display: flex; flex-wrap: wrap; gap: 8px 24px; margin-top: 32px; padding-top: 20px; color: var(--muted); font-size: 13px; box-shadow: inset 0 2px 2px -1px var(--dark), inset 0 3px 2px -1px var(--light); }

        @media (max-width: 1080px) {
            .paths { grid-template-columns: 1fr; }
            .path { min-height: 0; }
        }
        @media (max-width: 899px) {
            .nav__links .soft { display: none; }
            .hero__grid, .pain, .guar { grid-template-columns: 1fr; }
            .cases { grid-template-columns: 1fr; }
            .foot__cols { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 520px) {
            .mark span { display: none; }
            .nav__bar { padding: 0 10px 0 12px; }
            .hero__actions .btn, .hero__actions .soft, .close .btn { width: 100%; }
            .panel dl { grid-template-columns: 1fr; }
            .key { grid-template-columns: 44px 1fr; gap: 14px; padding: 14px; }
            .key__n { width: 44px; height: 44px; font-size: 17px; border-radius: 14px; }
            .case__head { flex-direction: column; align-items: flex-start; }
            .foot__cols { grid-template-columns: 1fr; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; }
            .js [data-enter] .hero__copy, .js [data-enter] .panel { opacity: 1; transform: none; }
            .gauge .val { stroke-dasharray: var(--len) 1000; }
        }
    </style>
    <script>document.documentElement.classList.add('js');</script>
</head>
<body>
<a class="skip" href="#contenuto">Vai al contenuto</a>

<header class="nav">
    <div class="nav__bar">
        <a class="mark" href="{{ route('home') }}" aria-label="Produce a Value, home"><b aria-hidden="true">PAV</b><span>Produce a Value</span></a>
        <nav class="nav__links" aria-label="Principale">
            <a class="soft" href="{{ route('servizi') }}">Servizi</a>
            <a class="soft" href="{{ route('risultati') }}">Risultati</a>
            <a class="soft" href="{{ route('garanzia') }}">Garanzia</a>
            <a class="btn" href="{{ route('audit') }}">Audit gratuito</a>
        </nav>
    </div>
</header>

<main id="contenuto">

    <section class="hero" data-enter>
        <div class="wrap hero__grid">
            <div class="hero__copy">
                <p class="chip"><span class="led" aria-hidden="true"></span>Performance marketing per e-commerce e lead generation</p>
                <h1 class="hero__title">+25% di ROAS in 90&nbsp;giorni. <span>O ti ridiamo la&nbsp;fee.</span></h1>
                <p class="hero__sub">Gestiamo Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è salito almeno del 25%, rimborsiamo tutto il costo agenzia. Scritto nel contratto.</p>
                <div class="hero__actions">
                    <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
                    <a class="soft" href="{{ route('risultati') }}">Guarda i risultati</a>
                </div>
            </div>

            <aside class="panel" aria-label="Risultati Concord Supply, primi 6 mesi">
                <div class="panel__head">
                    <strong>Concord Supply</strong>
                    <span class="chip">Primi 6 mesi</span>
                </div>
                <p class="well"><span class="well__num">$870.740</span><span class="well__unit">revenue</span></p>
                <dl>
                    <div><dd>37</dd><dt>ROAS globale</dt></div>
                    <div><dd>oltre $2.950</dd><dt>Ordine medio</dt></div>
                    <div><dd>55%</dd><dt>Utile netto ante imposte</dt></div>
                    <div><dd>$1,7 mln</dd><dt>Previsione primo anno</dt></div>
                </dl>
                <div class="panel__foot">
                    <span>Brand reale · numeri pubblicabili · nessun NDA</span>
                    <span class="switch" aria-hidden="true"></span>
                </div>
            </aside>
        </div>
    </section>

    <section class="sec--pain">
        <div class="wrap pain">
            <div>
                <p class="chip">Il problema</p>
                <h2 class="sec__title">Il tuo budget pubblicitario sta pagando <span>gli errori di qualcun altro.</span></h2>
            </div>
            <ol class="keys">
                <li class="key"><span class="key__n">A</span><p>Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.</p></li>
                <li class="key"><span class="key__n">B</span><p>Le creatività girano da mesi. Il CPM sale, il CTR scende, e la risposta è sempre «alziamo il budget».</p></li>
                <li class="key"><span class="key__n">C</span><p>Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.</p></li>
                <li class="key"><span class="key__n">D</span><p>Ogni tentativo di scalare finisce con il costo per acquisto raddoppiato.</p></li>
                <li class="key key--on"><span class="key__n">E</span><p>Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi. <strong>Questo è il punto che abbiamo eliminato.</strong></p></li>
            </ol>
        </div>
    </section>

    <section class="sec--paths">
        <div class="wrap">
            <p class="chip">Servizi</p>
            <h2 class="sec__title">Scegli il tuo caso. <span>Ognuno ha la sua garanzia.</span></h2>
            <ul class="paths">
                @php $n = 1; @endphp
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'marketing')
                    <li>
                        <a class="path" href="{{ route('servizi.show', $slug) }}">
                            <span class="path__icon" aria-hidden="true">0{{ $n++ }}</span>
                            <span class="path__for">{{ $s['nav'] }}</span>
                            <span class="path__title">{{ strip_tags($s['title']) }}</span>
                            <span class="path__go">Vedi il servizio <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <a class="dev" href="{{ route('servizi') }}">
                <span class="dev__k">Sviluppo su misura</span>
                <span class="dev__v">Funnel custom, ticketing per eventi, e-commerce Shopify o 100% custom.</span>
                <span class="soft">Vedi tutti i servizi</span>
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
                    <article class="case">
                        <header class="case__head">
                            <h3 class="case__name">{{ $case['name'] }}</h3>
                            <span class="case__service">{{ $case['service'] }}</span>
                        </header>
                        <p class="case__what">{{ $case['what'] }}</p>
                        <p class="well"><span class="well__num">{{ $case['headline']['value'] }}</span><span class="well__unit">{{ $case['headline']['label'] }}</span></p>
                        <dl class="case__rows">
                            @foreach (array_slice($case['rows'], 0, 3) as [$k, $v])
                                <div><dt>{{ $k }}</dt><dd>{{ $v }}</dd></div>
                            @endforeach
                        </dl>
                        <a class="soft" href="{{ $case['url'] }}" target="_blank" rel="noopener">{{ $case['domain'] }} ↗</a>
                    </article>
                @endforeach
            </div>
            <p class="cases__more"><a class="soft" href="{{ route('risultati') }}">Leggi i casi completi</a></p>
        </div>
    </section>

    <section class="sec--guarantee">
        <div class="wrap guar">
            {{-- L'anello mostra il 25% di una circonferenza: rappresenta il +25%, nessun dato nuovo. --}}
            <div class="gauge" data-gauge aria-hidden="true">
                <svg viewBox="0 0 200 200"><circle class="track" cx="100" cy="100" r="88"/><circle class="val" cx="100" cy="100" r="88" style="--len: 138.2"/></svg>
                <div class="gauge__inner"><div><p class="gauge__big">+25%</p><p class="gauge__small">in 90 giorni</p></div></div>
            </div>
            <div>
                <p class="chip"><span class="led" aria-hidden="true"></span>Garanzia</p>
                <h2 class="sec__title">Se non portiamo il +25%, la fee te la ridiamo.</h2>
                <p class="guar__body">Per gli e-commerce, rimborso totale dopo 90 giorni. Per la lead generation, lavoriamo gratis finché non ci arriviamo. Le condizioni le trovi scritte prima di firmare, non dopo.</p>
                <a class="soft" href="{{ route('garanzia') }}">Leggi la garanzia</a>
            </div>
        </div>
    </section>

    <section class="sec--close">
        <div class="wrap close">
            <div class="close__card">
                <p class="chip">Audit gratuito</p>
                <h2 class="close__title">Almeno 10 errori nel tuo account. <span>Trovati prima della call, gratis.</span></h2>
                <p class="close__sub">Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget. Valore 340 €, per te zero.</p>
                <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
            </div>
            <p class="ps"><b>P.S.</b>Riassunto per chi è arrivato qui scorrendo: ti mostriamo almeno 10 errori gratis. Se poi lavoriamo insieme e il ROAS non sale del 25% in 90 giorni, la fee te la ridiamo. L’unico modo per perderci è continuare a pagare chi non garantisce niente.</p>
        </div>
    </section>

</main>

<footer class="foot">
    <div class="wrap">
        <div class="foot__card">
            <div class="foot__cols">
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
    const gauge = document.querySelector('[data-gauge]');
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { gauge.classList.add('is-on'); io.disconnect(); } }), { threshold: .4 });
        io.observe(gauge);
    } else { gauge.classList.add('is-on'); }
</script>
</body>
</html>
