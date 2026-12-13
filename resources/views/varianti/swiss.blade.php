{{--
    Variante estetica: SWISS DESIGN (International Typographic Style).
    Stessi contenuti della home (config/pav.php), solo lo stile cambia.
    Griglia a 12 colonne rigorosa, un solo carattere grottesco (Inter Tight / Inter),
    allineamento a sinistra a bandiera, sezioni numerate, filetti neri, rosso + nero + bianco.
    Tasto G (o il bottone "Griglia"): mostra le colonne.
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
    <title>Swiss Design — Produce a Value</title>
    <meta name="theme-color" content="#FFFFFF">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;700;800&family=Inter:wght@400;500;700&display=swap">
    <style>
        :root {
            --white: #FFFFFF;
            --ink: #000000;
            --grey: #5C5C5C;
            --rule: #000000;
            --hair: #D6D6D6;
            --red: #FF3D00;
            --pad: clamp(16px, 3.4vw, 48px);
            --gap: clamp(12px, 1.6vw, 24px);
            --max: 1440px;
            --display: "Inter Tight", "Helvetica Neue", Helvetica, Arial, sans-serif;
            --text: "Inter", "Helvetica Neue", Helvetica, Arial, sans-serif;
            --ease: cubic-bezier(.3, 0, 0, 1);
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body { margin: 0; background: var(--white); color: var(--ink); font: 400 17px/1.45 var(--text); -webkit-font-smoothing: antialiased; font-feature-settings: "ss01", "cv11"; }
        a { color: inherit; }
        h1, h2, h3, p, ol, ul, dl, dd { margin: 0; padding: 0; }
        ol, ul { list-style: none; }
        :focus-visible { outline: 3px solid var(--red); outline-offset: 2px; }

        .skip { position: absolute; left: var(--pad); top: -60px; background: var(--ink); color: #fff; padding: 10px 14px; z-index: 100; }
        .skip:focus { top: 12px; }

        /* the grid */
        .wrap { width: 100%; max-width: var(--max); margin: 0 auto; padding: 0 var(--pad); }
        .g { display: grid; grid-template-columns: repeat(12, minmax(0, 1fr)); column-gap: var(--gap); }
        .gridlines { position: fixed; inset: 0; z-index: 60; pointer-events: none; opacity: 0; transition: opacity .25s; }
        .gridlines .wrap, .gridlines .g { height: 100%; }
        .gridlines span { background: rgba(255, 61, 0, .09); border-left: 1px solid rgba(255, 61, 0, .35); border-right: 1px solid rgba(255, 61, 0, .35); }
        .show-grid .gridlines { opacity: 1; }

        .meta { font: 500 13px/1.3 var(--text); }
        .num { font: 700 13px/1.3 var(--text); font-variant-numeric: tabular-nums; }

        /* buttons and links */
        .btn { display: inline-flex; align-items: center; justify-content: space-between; gap: 40px; min-height: 56px; padding: 0 20px; background: var(--red); color: var(--white); text-decoration: none; font: 700 16px/1 var(--display); transition: background .2s var(--ease); }
        .btn:hover { background: var(--ink); }
        .btn:active { transform: translateY(1px); }
        .btn svg { width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-width: 2; transition: transform .25s var(--ease); }
        .btn:hover svg { transform: translateX(4px); }
        .link { display: inline-flex; align-items: center; gap: 10px; min-height: 44px; font-weight: 700; text-decoration: none; border-bottom: 2px solid currentColor; transition: color .2s, border-color .2s; }
        .link:hover { color: var(--red); }

        /* nav */
        .nav { position: sticky; top: 0; z-index: 50; background: var(--white); border-bottom: 2px solid var(--ink); }
        .nav .g { align-items: center; height: 64px; }
        .mark { grid-column: 1 / 4; font: 800 18px/1 var(--display); letter-spacing: -.02em; text-decoration: none; display: inline-flex; align-items: center; gap: 10px; }
        .mark i { width: 14px; height: 14px; background: var(--red); display: inline-block; }
        .nav__links { grid-column: 4 / 13; display: flex; align-items: center; justify-content: space-between; }
        .nav__links .main { display: flex; gap: clamp(16px, 3vw, 48px); }
        .nav__links a.item { font-weight: 500; font-size: 15px; text-decoration: none; min-height: 44px; display: inline-flex; align-items: center; }
        .nav__links a.item:hover { color: var(--red); }
        .nav__tools { display: flex; align-items: center; gap: 16px; }
        .gbtn { font: 500 13px/1 var(--text); background: none; border: 1px solid var(--ink); padding: 8px 10px; cursor: pointer; min-height: 32px; }
        .gbtn[aria-pressed="true"] { background: var(--ink); color: var(--white); }
        .nav .btn { min-height: 44px; gap: 16px; font-size: 14px; padding: 0 16px; }

        /* sections */
        main > section { padding: clamp(56px, 9vh, 104px) 0; border-top: 2px solid var(--ink); }
        main > section.hero { border-top: 0; padding: clamp(24px, 4vh, 48px) 0 clamp(32px, 5vh, 56px); }
        @media (min-width: 900px) and (min-height: 700px) {
            main > section { min-height: 100svh; display: flex; flex-direction: column; justify-content: center; }
            main > section.hero { min-height: calc(100svh - 64px); }
        }
        .sec__side { grid-column: 1 / 4; display: flex; flex-direction: column; gap: 6px; }
        .sec__side .big { font: 800 clamp(56px, 6vw, 96px)/.8 var(--display); letter-spacing: -.05em; color: var(--red); margin-bottom: 14px; }
        .sec__main { grid-column: 4 / 13; }
        .sec__title { font: 700 clamp(36px, 4.6vw, 72px)/1 var(--display); letter-spacing: -.035em; max-width: 17ch; }
        .sec__title span { color: var(--grey); }
        .sec__lead { max-width: 46ch; margin-top: 24px; font-size: 19px; }

        /* hero */
        .hero { display: flex; }
        .hero .g { row-gap: 0; align-content: space-between; height: 100%; }
        .hero__top { grid-column: 1 / 13; display: grid; grid-template-columns: subgrid; padding-top: 8px; }
        .hero__top .meta:nth-child(1) { grid-column: 1 / 4; }
        .hero__top .meta:nth-child(2) { grid-column: 4 / 7; }
        .hero__top .meta:nth-child(3) { grid-column: 7 / 10; }
        .hero__top .meta:nth-child(4) { grid-column: 10 / 13; }
        .hero__title { grid-column: 1 / 13; font: 800 clamp(54px, 8.6vw, 136px)/.86 var(--display); letter-spacing: -.055em; margin: clamp(32px, 6vh, 72px) 0 clamp(28px, 4.5vh, 48px); }
        .hero__title span { display: block; }
        .hero__title .r { color: var(--red); }
        .hero__sub { grid-column: 4 / 9; font-size: clamp(17px, 1.35vw, 20px); }
        .hero__cta { grid-column: 10 / 13; display: flex; flex-direction: column; gap: 8px; align-self: end; }
        .hero__cta .btn { width: 100%; }
        .hero__facts { grid-column: 1 / 13; display: grid; grid-template-columns: subgrid; margin-top: clamp(32px, 5vh, 56px); border-top: 2px solid var(--ink); padding-top: 14px; }
        .hero__facts > div { grid-column: span 3; }
        .hero__facts dd { font: 700 clamp(28px, 2.8vw, 44px)/1 var(--display); letter-spacing: -.035em; font-variant-numeric: tabular-nums; }
        .hero__facts dt { font-size: 14px; color: var(--grey); margin-top: 8px; }
        .hero__src { grid-column: 1 / 13; margin-top: 14px; font-size: 13px; color: var(--grey); }

        /* entrance, once: lines slide up from a mask */
        .js [data-enter] .hero__title span { clip-path: inset(0 0 100% 0); transform: translateY(30%); }
        .js .is-in[data-enter] .hero__title span { clip-path: inset(0 0 -10% 0); transform: none; transition: clip-path .9s var(--ease), transform .9s var(--ease); }
        .js .is-in[data-enter] .hero__title span:nth-child(2) { transition-delay: .1s; }
        .js .is-in[data-enter] .hero__title span:nth-child(3) { transition-delay: .2s; }

        /* pain */
        .pain { grid-column: 4 / 13; margin-top: clamp(40px, 6vh, 72px); display: grid; grid-template-columns: subgrid; }
        .pain li { grid-column: span 3; border-top: 2px solid var(--ink); padding: 14px 0 32px; }
        .pain li:nth-child(4), .pain li:nth-child(5) { grid-column: span 3; }
        .pain li:nth-child(5) { grid-column: span 6; background: var(--red); color: var(--white); border-top-color: var(--red); padding: 14px 16px 24px; }
        .pain__n { display: block; font: 800 32px/1 var(--display); margin-bottom: 18px; }
        .pain p { font-size: 17px; max-width: 30ch; }
        .pain li:nth-child(5) p { max-width: 44ch; font-size: 19px; }
        .pain strong { font-weight: 700; }

        /* paths: a table */
        .paths { grid-column: 1 / 13; margin-top: clamp(40px, 6vh, 72px); border-top: 2px solid var(--ink); }
        .path { display: grid; grid-template-columns: repeat(12, minmax(0, 1fr)); column-gap: var(--gap); align-items: baseline; padding: 22px 0; border-bottom: 1px solid var(--hair); text-decoration: none; position: relative; }
        .path::before { content: ""; position: absolute; left: 0; top: -1px; height: 2px; width: 0; background: var(--red); transition: width .4s var(--ease); }
        .path:hover::before { width: 100%; }
        .path__n { grid-column: 1 / 2; }
        .path__for { grid-column: 2 / 4; font-weight: 700; }
        .path__title { grid-column: 4 / 10; font: 700 clamp(22px, 2.2vw, 34px)/1.08 var(--display); letter-spacing: -.025em; }
        .path__note { grid-column: 10 / 12; color: var(--grey); font-size: 14px; }
        .path svg { grid-column: 12 / 13; justify-self: end; width: 24px; height: 24px; fill: none; stroke: currentColor; stroke-width: 2; transition: transform .3s var(--ease), color .2s; }
        .path:hover svg { transform: translateX(6px); color: var(--red); }
        .path--dev .path__title { color: var(--grey); }

        /* cases */
        .cases { grid-column: 1 / 13; display: grid; grid-template-columns: subgrid; margin-top: clamp(40px, 6vh, 72px); row-gap: 48px; }
        .case { grid-column: span 3; border-top: 2px solid var(--ink); padding-top: 14px; display: flex; flex-direction: column; }
        .case__head { display: flex; justify-content: space-between; gap: 8px; }
        .case__name { font: 700 17px/1.2 var(--display); }
        .case__what { color: var(--grey); font-size: 14px; margin-top: 6px; min-height: 3.9em; }
        .case__value { display: block; font: 800 clamp(36px, 3.5vw, 56px)/.9 var(--display); letter-spacing: -.05em; margin-top: 28px; color: var(--red); font-variant-numeric: tabular-nums; }
        .case__label { display: block; font-size: 14px; margin-top: 10px; min-height: 2.9em; }
        .case__rows { margin-top: 20px; }
        .case__rows div { display: flex; justify-content: space-between; gap: 8px; padding: 7px 0; border-top: 1px solid var(--hair); font-size: 13px; }
        .case__rows dt { color: var(--grey); }
        .case__rows dd { font-weight: 700; text-align: right; font-variant-numeric: tabular-nums; }
        .case .link { margin-top: 16px; align-self: flex-start; font-size: 14px; }
        .cases__more { grid-column: 1 / 13; margin-top: 40px; }

        /* guarantee: a red field */
        .sec--guarantee { background: var(--red); color: var(--white); border-top-color: var(--red); }
        .sec--guarantee .sec__side .big { color: var(--white); }
        .guar__num { grid-column: 1 / 13; font: 800 clamp(120px, 24vw, 380px)/.78 var(--display); letter-spacing: -.07em; margin: 24px 0 clamp(32px, 6vh, 64px); }
        .guar__title { grid-column: 1 / 7; font: 700 clamp(30px, 3.4vw, 52px)/1.02 var(--display); letter-spacing: -.03em; }
        .guar__body { grid-column: 7 / 11; font-size: 18px; }
        .guar__cta { grid-column: 11 / 13; align-self: end; }
        .sec--guarantee .link:hover { color: var(--ink); }

        /* close */
        .close__title { grid-column: 4 / 13; font: 800 clamp(44px, 6.4vw, 104px)/.92 var(--display); letter-spacing: -.05em; }
        .close__title span { display: block; color: var(--grey); }
        .close__sub { grid-column: 4 / 9; margin-top: 40px; font-size: 19px; }
        .close__cta { grid-column: 10 / 13; margin-top: 40px; align-self: end; }
        .close__cta .btn { width: 100%; }
        .ps { grid-column: 4 / 13; margin-top: clamp(48px, 8vh, 96px); display: grid; grid-template-columns: subgrid; border-top: 2px solid var(--ink); padding-top: 14px; }
        .ps b { grid-column: 1 / 2; font: 800 22px/1 var(--display); color: var(--red); }
        .ps p { grid-column: 2 / 8; font-size: 16px; }

        /* footer */
        .foot { border-top: 2px solid var(--ink); padding: 32px 0 110px; font-size: 14px; }
        .foot .g { row-gap: 32px; }
        .foot__mark { grid-column: 1 / 4; }
        .foot nav { grid-column: span 3; }
        .foot__h { font-weight: 700; margin-bottom: 10px; }
        .foot nav a { display: block; text-decoration: none; padding: 4px 0; color: var(--grey); }
        .foot nav a:hover { color: var(--red); }
        .foot__legal { grid-column: 4 / 13; display: flex; flex-wrap: wrap; gap: 8px 24px; color: var(--grey); font-size: 13px; padding-top: 14px; border-top: 1px solid var(--hair); }

        @media (max-width: 899px) {
            .g { grid-template-columns: repeat(6, minmax(0, 1fr)); }
            .gridlines span:nth-child(n+7) { display: none; }
            .mark { grid-column: 1 / 4; }
            .nav__links { grid-column: 4 / 7; justify-content: flex-end; }
            .nav__links .main, .gbtn { display: none; }
            .sec__side, .sec__main, .hero__top, .hero__title, .hero__sub, .hero__cta, .hero__facts, .hero__src,
            .pain, .paths, .cases, .cases__more, .guar__num, .guar__title, .guar__body, .guar__cta,
            .close__title, .close__sub, .close__cta, .ps, .foot__mark, .foot__legal { grid-column: 1 / -1; }
            .sec__side { flex-direction: row; align-items: baseline; gap: 16px; margin-bottom: 24px; }
            .sec__side .big { margin: 0; font-size: 48px; }
            .hero__top .meta:nth-child(n) { grid-column: span 3; }
            .hero__cta { margin-top: 28px; }
            .hero__facts > div { grid-column: span 3; padding-bottom: 20px; }
            .pain li, .pain li:nth-child(4) { grid-column: span 3; }
            .pain li:nth-child(5) { grid-column: 1 / -1; }
            .path { grid-template-columns: repeat(6, minmax(0, 1fr)); row-gap: 6px; }
            .path__n { grid-column: 1 / 2; } .path__for { grid-column: 2 / 6; }
            .path__title { grid-column: 1 / 6; } .path__note { grid-column: 1 / 6; }
            .path svg { grid-column: 6 / 7; grid-row: 1; }
            .case { grid-column: span 3; }
            .guar__body { margin-top: 24px; } .guar__cta { margin-top: 24px; }
            .ps b { grid-column: 1 / -1; margin-bottom: 8px; } .ps p { grid-column: 1 / -1; }
            .foot nav { grid-column: span 3; }
        }
        @media (max-width: 560px) {
            .hero__top .meta:nth-child(n+3) { display: none; }
            .pain li, .pain li:nth-child(4), .case { grid-column: 1 / -1; }
            .case__what, .case__label { min-height: 0; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; }
            .js [data-enter] .hero__title span { clip-path: none; transform: none; }
        }
    </style>
    <script>document.documentElement.classList.add('js');</script>
</head>
<body>
<a class="skip" href="#contenuto">Vai al contenuto</a>

<div class="gridlines" aria-hidden="true"><div class="wrap"><div class="g">@for ($i = 0; $i < 12; $i++)<span></span>@endfor</div></div></div>

<header class="nav">
    <div class="wrap g">
        <a class="mark" href="{{ route('home') }}" aria-label="Produce a Value, home"><i aria-hidden="true"></i>Produce a Value</a>
        <div class="nav__links">
            <nav class="main" aria-label="Principale">
                <a class="item" href="{{ route('servizi') }}">Servizi</a>
                <a class="item" href="{{ route('risultati') }}">Risultati</a>
                <a class="item" href="{{ route('garanzia') }}">Garanzia</a>
            </nav>
            <div class="nav__tools">
                <button class="gbtn" type="button" aria-pressed="false" data-grid>Griglia (G)</button>
                <a class="btn" href="{{ route('audit') }}">Audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
            </div>
        </div>
    </div>
</header>

<main id="contenuto">

    <section class="hero" data-enter>
        <div class="wrap g">
            <div class="hero__top">
                <p class="meta">Performance marketing</p>
                <p class="meta">E-commerce e lead generation</p>
                <p class="meta">Meta Ads, email, CRO</p>
                <p class="meta">Garanzia scritta nel contratto</p>
            </div>
            <h1 class="hero__title"><span>+25% di ROAS</span><span>in 90 giorni.</span><span class="r">O ti ridiamo la fee.</span></h1>
            <p class="hero__sub">Gestiamo Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è salito almeno del 25%, rimborsiamo tutto il costo agenzia. Scritto nel contratto.</p>
            <div class="hero__cta">
                <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
                <a class="link" href="{{ route('risultati') }}">Guarda i risultati</a>
            </div>
            <dl class="hero__facts" aria-label="Risultati Concord Supply, primi 6 mesi">
                <div><dd>$870.740</dd><dt>revenue in 6 mesi</dt></div>
                <div><dd>37</dd><dt>ROAS globale</dt></div>
                <div><dd>55%</dd><dt>utile netto ante imposte</dt></div>
                <div><dd>$1,7 mln</dd><dt>previsione primo anno</dt></div>
            </dl>
            <p class="hero__src">Concord Supply, primi 6 mesi. Brand reale, numeri pubblicabili, nessun NDA.</p>
        </div>
    </section>

    <section class="sec--pain">
        <div class="wrap g">
            <div class="sec__side"><span class="big">01</span><span class="num">Il problema</span></div>
            <div class="sec__main">
                <h2 class="sec__title">Il tuo budget pubblicitario sta pagando <span>gli errori di qualcun altro.</span></h2>
            </div>
            <ol class="pain">
                <li><span class="pain__n">A</span><p>Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.</p></li>
                <li><span class="pain__n">B</span><p>Le creatività girano da mesi. Il CPM sale, il CTR scende, e la risposta è sempre «alziamo il budget».</p></li>
                <li><span class="pain__n">C</span><p>Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.</p></li>
                <li><span class="pain__n">D</span><p>Ogni tentativo di scalare finisce con il costo per acquisto raddoppiato.</p></li>
                <li><span class="pain__n">E</span><p>Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi. <strong>Questo è il punto che abbiamo eliminato.</strong></p></li>
            </ol>
        </div>
    </section>

    <section class="sec--paths">
        <div class="wrap g">
            <div class="sec__side"><span class="big">02</span><span class="num">Servizi</span></div>
            <div class="sec__main">
                <h2 class="sec__title">Scegli il tuo caso. <span>Ognuno ha la sua garanzia.</span></h2>
            </div>
            <ul class="paths">
                @php $n = 1; @endphp
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'marketing')
                    <li>
                        <a class="path" href="{{ route('servizi.show', $slug) }}">
                            <span class="path__n num">2.{{ $n++ }}</span>
                            <span class="path__for">{{ $s['nav'] }}</span>
                            <span class="path__title">{{ strip_tags($s['title']) }}</span>
                            <span class="path__note">{{ $s['nav_note'] }}</span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg>
                        </a>
                    </li>
                @endforeach
                <li>
                    <a class="path path--dev" href="{{ route('servizi') }}">
                        <span class="path__n num">2.{{ $n }}</span>
                        <span class="path__for">Sviluppo su misura</span>
                        <span class="path__title">Funnel custom, ticketing per eventi, e-commerce Shopify o 100% custom.</span>
                        <span class="path__note">Vedi tutti i servizi</span>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg>
                    </a>
                </li>
            </ul>
        </div>
    </section>

    <section class="sec--cases">
        <div class="wrap g">
            <div class="sec__side"><span class="big">03</span><span class="num">Risultati</span></div>
            <div class="sec__main">
                <h2 class="sec__title">Risultati con nome, cognome e sito.</h2>
                <p class="sec__lead">Niente «+300%» senza contesto: brand, periodo, cifra. Apri i siti e controlla.</p>
            </div>
            <div class="cases">
                @foreach ($cases as $case)
                    <article class="case">
                        <header class="case__head">
                            <h3 class="case__name">{{ $case['name'] }}</h3>
                        </header>
                        <p class="case__what">{{ $case['what'] }}. {{ $case['service'] }}.</p>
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
            <p class="cases__more"><a class="link" href="{{ route('risultati') }}">Leggi i casi completi</a></p>
        </div>
    </section>

    <section class="sec--guarantee">
        <div class="wrap g">
            <div class="sec__side"><span class="big">04</span><span class="num">Garanzia</span></div>
            <p class="guar__num" aria-hidden="true">+25%</p>
            <h2 class="guar__title">Se non portiamo il +25%, la fee te la ridiamo.</h2>
            <p class="guar__body">Per gli e-commerce, rimborso totale dopo 90 giorni. Per la lead generation, lavoriamo gratis finché non ci arriviamo. Le condizioni le trovi scritte prima di firmare, non dopo.</p>
            <p class="guar__cta"><a class="link" href="{{ route('garanzia') }}">Leggi la garanzia</a></p>
        </div>
    </section>

    <section class="sec--close">
        <div class="wrap g">
            <div class="sec__side"><span class="big">05</span><span class="num">Audit gratuito</span></div>
            <h2 class="close__title">Almeno 10 errori nel tuo account. <span>Trovati prima della call, gratis.</span></h2>
            <p class="close__sub">Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget. Valore 340 €, per te zero.</p>
            <div class="close__cta"><a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a></div>
            <div class="ps"><b>P.S.</b><p>Riassunto per chi è arrivato qui scorrendo: ti mostriamo almeno 10 errori gratis. Se poi lavoriamo insieme e il ROAS non sale del 25% in 90 giorni, la fee te la ridiamo. L’unico modo per perderci è continuare a pagare chi non garantisce niente.</p></div>
        </div>
    </section>

</main>

<footer class="foot">
    <div class="wrap g">
        <a class="mark foot__mark" href="{{ route('home') }}"><i aria-hidden="true"></i>Produce a Value</a>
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
        <div class="foot__legal">
            <span>© {{ date('Y') }} Produce a Value</span>
            <a href="{{ route('privacy') }}">Privacy</a>
            <span>I nomi dei brand citati appartengono ai rispettivi proprietari.</span>
        </div>
    </div>
</footer>


<script>
    requestAnimationFrame(() => document.querySelectorAll('[data-enter]').forEach(el => el.classList.add('is-in')));
    const gbtn = document.querySelector('[data-grid]');
    const toggleGrid = () => {
        const on = document.documentElement.classList.toggle('show-grid');
        gbtn.setAttribute('aria-pressed', on);
    };
    gbtn.addEventListener('click', toggleGrid);
    addEventListener('keydown', e => {
        if ((e.key === 'g' || e.key === 'G') && !e.metaKey && !e.ctrlKey && !/INPUT|TEXTAREA/.test(document.activeElement.tagName)) toggleGrid();
    });
</script>
</body>
</html>
