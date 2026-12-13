{{--
    Variante estetica: EDITORIAL DESIGN.
    Stessi contenuti della home (config/pav.php), solo lo stile cambia.
    Impaginazione da rivista moderna: testata, griglia a 12 colonne asimmetrica, testo giustificato
    a colonne con capolettera, citazioni giganti, occhielli in sans, didascalie e filetti.
    Fraunces per titoli e testata, Newsreader per il testo, Inter Tight per occhielli. Niente foto.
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
    <title>Editorial Design — Produce a Value</title>
    <meta name="theme-color" content="#F3F0E8">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300..900;1,9..144,300..700&family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;1,6..72,400&family=Inter+Tight:wght@500;700&display=swap">
    <style>
        :root {
            --paper: #F3F0E8;
            --ink: #141210;
            --grey: #6A655C;
            --rule: #141210;
            --hair: rgba(20,18,16,.18);
            --accent: #FF3D00;
            --pad: clamp(18px, 4vw, 56px);
            --gap: clamp(14px, 2vw, 32px);
            --max: 1320px;
            --display: "Fraunces", Georgia, serif;
            --text: "Newsreader", Georgia, serif;
            --sans: "Inter Tight", "Helvetica Neue", Arial, sans-serif;
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body { margin: 0; background: var(--paper); color: var(--ink); font: 400 19px/1.5 var(--text); -webkit-font-smoothing: antialiased; }
        a { color: inherit; }
        h1, h2, h3, p, ol, ul, dl, dd, blockquote { margin: 0; padding: 0; }
        ol, ul { list-style: none; }
        :focus-visible { outline: 2px solid var(--accent); outline-offset: 3px; }
        .skip { position: absolute; left: var(--pad); top: -60px; background: var(--ink); color: #fff; padding: 10px 14px; z-index: 100; }
        .skip:focus { top: 12px; }
        .wrap { width: 100%; max-width: calc(var(--max) + var(--pad) * 2); margin: 0 auto; padding: 0 var(--pad); }
        .g { display: grid; grid-template-columns: repeat(12, minmax(0, 1fr)); column-gap: var(--gap); }

        .kicker { font: 700 12px/1.3 var(--sans); letter-spacing: .14em; text-transform: uppercase; color: var(--accent); }
        .byline { font: 500 12px/1.4 var(--sans); letter-spacing: .08em; text-transform: uppercase; color: var(--grey); }
        .caption { font: italic 400 15px/1.4 var(--text); color: var(--grey); }
        .cols { column-count: 2; column-gap: var(--gap); column-rule: 1px solid var(--hair); text-align: justify; hyphens: auto; -webkit-hyphens: auto; }
        .drop::first-letter { float: left; font: 800 5.1em/.78 var(--display); margin: .06em .08em 0 0; color: var(--accent); }

        /* buttons and links */
        .btn { display: inline-flex; align-items: center; gap: 12px; min-height: 52px; padding: 0 24px; background: var(--ink); color: var(--paper); text-decoration: none; font: 700 14px/1 var(--sans); letter-spacing: .06em; text-transform: uppercase; transition: background .2s; }
        .btn:hover { background: var(--accent); }
        .btn:active { transform: translateY(1px); }
        .btn svg { width: 18px; height: 18px; fill: none; stroke: currentColor; stroke-width: 2; transition: transform .2s; }
        .btn:hover svg { transform: translateX(4px); }
        .link { display: inline-flex; align-items: center; min-height: 44px; font: italic 500 19px/1 var(--text); text-decoration: underline; text-decoration-thickness: 1px; text-underline-offset: 5px; transition: color .2s, text-underline-offset .2s; }
        .link:hover { color: var(--accent); text-underline-offset: 8px; }

        /* masthead */
        .top { border-bottom: 1px solid var(--rule); }
        .top__bar { display: flex; justify-content: space-between; align-items: center; height: 40px; }
        .top__bar nav { display: flex; gap: 24px; }
        .top__bar a { font: 500 12px/1 var(--sans); letter-spacing: .1em; text-transform: uppercase; text-decoration: none; min-height: 40px; display: inline-flex; align-items: center; }
        .top__bar a:hover { color: var(--accent); }
        .top__audit { display: none !important; color: var(--accent); font-weight: 700 !important; }
        .masthead { display: grid; grid-template-columns: 1fr auto 1fr; align-items: end; gap: 20px; padding: 14px 0 12px; border-bottom: 4px double var(--rule); }
        .masthead__name { font: 900 clamp(40px, 6.4vw, 96px)/.9 var(--display); letter-spacing: -.035em; text-decoration: none; text-align: center; font-variation-settings: "opsz" 144; }
        .masthead__name i { font-style: italic; font-weight: 300; }
        .masthead .byline:last-child { text-align: right; }
        .masthead .btn { justify-self: end; min-height: 44px; font-size: 12px; padding: 0 16px; }

        /* sections */
        main > section { padding: clamp(64px, 10vh, 112px) 0; border-top: 1px solid var(--rule); }
        main > section.hero { border-top: 0; }
        @media (min-width: 900px) and (min-height: 700px) {
            main > section { min-height: 100svh; display: flex; align-items: center; }
            main > section.hero { min-height: calc(100svh - 172px); padding: clamp(28px, 4vh, 48px) 0; }
        }
        .sec__label { grid-column: 1 / -1; display: flex; justify-content: space-between; align-items: baseline; border-bottom: 1px solid var(--rule); padding-bottom: 10px; margin-bottom: clamp(28px, 4vh, 48px); }
        .sec__title { font: 700 clamp(40px, 5vw, 76px)/.98 var(--display); letter-spacing: -.03em; }
        .sec__title em { font-style: italic; font-weight: 300; }

        /* hero: the cover story */
        .hero__head { grid-column: 1 / 9; }
        .hero__title { font: 800 clamp(48px, min(6.6vw, 10.4vh), 112px)/.92 var(--display); letter-spacing: -.04em; margin: 16px 0 0; font-variation-settings: "opsz" 144; }
        .hero__title em { display: block; font-style: italic; font-weight: 300; color: var(--accent); }
        .hero__side { grid-column: 9 / 13; align-self: end; border-left: 1px solid var(--hair); padding-left: var(--gap); }
        .hero__side .stat { font: 300 clamp(48px, 4.6vw, 76px)/1 var(--display); letter-spacing: -.03em; }
        .hero__side .caption { margin-top: 8px; }
        .hero__side dl { margin-top: 18px; border-top: 1px solid var(--rule); }
        .hero__side dl div { display: flex; justify-content: space-between; gap: 10px; padding: 7px 0; border-bottom: 1px solid var(--hair); font: 500 13px/1.3 var(--sans); }
        .hero__side dt { color: var(--grey); text-transform: uppercase; letter-spacing: .06em; font-size: 11px; }
        .hero__body { grid-column: 1 / 9; display: grid; grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr); gap: var(--gap); margin-top: clamp(24px, 3.5vh, 40px); padding-top: 18px; border-top: 1px solid var(--rule); }
        .hero__lede { font-size: clamp(18px, 1.4vw, 21px); text-align: justify; hyphens: auto; -webkit-hyphens: auto; }
        .hero__actions { display: flex; flex-direction: column; align-items: flex-start; gap: 6px; }

        .js [data-enter] .hero__title, .js [data-enter] .hero__side, .js [data-enter] .hero__body { opacity: 0; }
        .js .is-in[data-enter] .hero__title { animation: rise .9s cubic-bezier(.2,.7,.2,1) both; }
        .js .is-in[data-enter] .hero__body { animation: rise .9s .15s cubic-bezier(.2,.7,.2,1) both; }
        .js .is-in[data-enter] .hero__side { animation: rise .9s .3s cubic-bezier(.2,.7,.2,1) both; }
        @keyframes rise { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: none; } }

        /* pain: table of contents */
        .pain__head { grid-column: 1 / 6; }
        .pain__quote { grid-column: 1 / 6; margin-top: 32px; font: italic 300 clamp(26px, 2.4vw, 36px)/1.2 var(--display); border-top: 4px solid var(--accent); padding-top: 18px; }
        .toc { grid-column: 7 / 13; grid-row: 2 / span 2; counter-reset: t; }
        .toc li { display: grid; grid-template-columns: 64px minmax(0, 1fr); gap: 16px; padding: 18px 0; border-top: 1px solid var(--rule); }
        .toc li:last-child { border-bottom: 1px solid var(--rule); }
        .toc__n { font: 800 34px/1 var(--display); color: var(--accent); }
        .toc p { font-size: 19px; }
        .toc strong { font-weight: 500; font-style: italic; }

        /* paths: three articles */
        .paths { grid-column: 1 / -1; display: grid; grid-template-columns: minmax(0, 2fr) minmax(0, 1fr) minmax(0, 1fr); gap: 0; border-top: 1px solid var(--rule); }
        .paths li + li { border-left: 1px solid var(--hair); }
        .path { display: flex; flex-direction: column; height: 100%; padding: 22px var(--gap) 26px; text-decoration: none; transition: background .25s; }
        .paths li:first-child .path { padding-left: 0; }
        .path:hover { background: rgba(20,18,16,.04); }
        .path__title { font: 700 clamp(24px, 2.2vw, 34px)/1.05 var(--display); letter-spacing: -.02em; margin-top: 12px; }
        .paths li:first-child .path__title { font-size: clamp(34px, 3.6vw, 56px); }
        .path__note { margin-top: 12px; }
        .path__go { margin-top: auto; padding-top: 22px; font: 700 12px/1 var(--sans); letter-spacing: .1em; text-transform: uppercase; display: flex; align-items: center; gap: 8px; }
        .path__go svg { width: 18px; height: 18px; fill: none; stroke: currentColor; stroke-width: 2; transition: transform .2s; }
        .path:hover .path__go svg { transform: translateX(5px); }
        .dev { grid-column: 1 / -1; display: flex; flex-wrap: wrap; align-items: baseline; gap: 10px 24px; padding: 18px 0; border-top: 1px solid var(--rule); border-bottom: 1px solid var(--rule); text-decoration: none; margin-top: 28px; }
        .dev__v { font: italic 400 21px/1.3 var(--text); flex: 1; min-width: 240px; }

        /* cases: four short articles */
        .cases__head { grid-column: 1 / 8; }
        .cases__lede { grid-column: 9 / 13; align-self: end; }
        .cases { grid-column: 1 / -1; display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); margin-top: clamp(32px, 5vh, 56px); border-top: 4px double var(--rule); }
        .case { padding: 20px var(--gap) 8px; display: flex; flex-direction: column; overflow-wrap: anywhere; }
        .case:first-child { padding-left: 0; }
        .case + .case { border-left: 1px solid var(--hair); }
        .case__name { font: 700 24px/1.05 var(--display); margin-top: 10px; }
        .case__what { margin-top: 8px; }
        .case__value { display: block; font: 300 clamp(40px, 3.6vw, 60px)/1 var(--display); letter-spacing: -.03em; margin-top: 20px; color: var(--accent); }
        .case__label { display: block; font-size: 16px; margin-top: 6px; }
        .case__rows { margin-top: 16px; border-top: 1px solid var(--rule); }
        .case__rows div { display: flex; justify-content: space-between; gap: 8px; padding: 6px 0; border-bottom: 1px solid var(--hair); font: 500 13px/1.3 var(--sans); }
        .case__rows dt { color: var(--grey); }
        .case__rows dd { text-align: right; }
        .case .link { margin-top: 10px; font-size: 16px; align-self: flex-start; }
        .cases__more { grid-column: 1 / -1; margin-top: 32px; }

        /* guarantee: pull quote */
        .guar__quote { grid-column: 1 / 10; font: 800 clamp(48px, 6.4vw, 108px)/.94 var(--display); letter-spacing: -.04em; position: relative; padding-top: .95em; }
        .guar__quote::before { content: "“"; position: absolute; left: -.06em; top: .02em; font: 900 2.4em/1 var(--display); color: var(--accent); opacity: .9; }
        .guar__quote em { font-style: italic; font-weight: 300; }
        .guar__meta { grid-column: 10 / 13; align-self: end; border-left: 1px solid var(--hair); padding-left: var(--gap); }
        .guar__num { font: 300 clamp(64px, 6vw, 100px)/1 var(--display); color: var(--accent); letter-spacing: -.04em; }
        .guar__body { grid-column: 1 / 7; margin-top: 36px; }
        .guar__cta { grid-column: 8 / 13; margin-top: 36px; align-self: end; }

        /* close: last page */
        .close__head { grid-column: 1 / 9; }
        .close__title { font: 800 clamp(44px, 5.8vw, 96px)/.94 var(--display); letter-spacing: -.04em; margin-top: 14px; }
        .close__title em { display: block; font-style: italic; font-weight: 300; color: var(--accent); }
        .close__aside { grid-column: 9 / 13; align-self: end; display: flex; flex-direction: column; gap: 22px; }
        .ps { grid-column: 1 / 9; margin-top: clamp(44px, 7vh, 80px); padding-top: 16px; border-top: 1px solid var(--rule); font-style: italic; }
        .ps b { font: 700 12px/1 var(--sans); letter-spacing: .14em; color: var(--accent); font-style: normal; margin-right: 10px; }

        /* footer: colophon */
        .foot { border-top: 4px double var(--rule); padding: 40px 0 64px; }
        .foot__name { grid-column: 1 / 5; font: 900 clamp(32px, 3.4vw, 52px)/.95 var(--display); letter-spacing: -.03em; text-decoration: none; }
        .foot__name i { font-style: italic; font-weight: 300; }
        .foot nav { grid-column: span 2; font-size: 16px; }
        .foot nav:first-of-type { grid-column: 6 / 8; }
        .foot__h { margin-bottom: 10px; }
        .foot nav a { display: block; padding: 10px 0; text-decoration: none; }
        .foot nav a:hover { color: var(--accent); text-decoration: underline; }
        .foot__legal { grid-column: 1 / -1; display: flex; flex-wrap: wrap; gap: 6px 24px; margin-top: 40px; padding-top: 12px; border-top: 1px solid var(--rule); align-items: center; }
        .foot__legal a { display: inline-flex; align-items: center; min-height: 44px; }
        .foot nav:nth-of-type(2) { grid-column: 8 / 10; }
        .foot nav:nth-of-type(3) { grid-column: 10 / 13; }

        @media (max-width: 1080px) {
            .cases { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .case:nth-child(3) { padding-left: 0; border-left: 0; }
            .case:nth-child(n+3) { border-top: 1px solid var(--rule); }
        }
        @media (max-width: 899px) {
            .g { grid-template-columns: minmax(0, 1fr); }
            .g > * { grid-column: 1 / -1 !important; grid-row: auto !important; }
            .top__bar nav a { display: none; }
            .masthead { grid-template-columns: minmax(0, 1fr) auto; }
            .masthead .byline:first-child { display: none; }
            .masthead__name { text-align: left; }
            .hero__side { border-left: 0; padding-left: 0; margin-top: 28px; }
            .hero__body { grid-template-columns: minmax(0, 1fr); }
            .toc { margin-top: 32px; }
            .cols { column-count: 1; }
            .paths { grid-template-columns: minmax(0, 1fr); }
            .paths li + li { border-left: 0; border-top: 1px solid var(--hair); }
            .path, .paths li:first-child .path { padding: 22px 0; }
            .cases__lede { margin-top: 16px; }
            .guar__meta { border-left: 0; padding-left: 0; margin-top: 28px; }
            .close__aside { margin-top: 28px; }
            .foot nav { margin-top: 24px; }
        }
        @media (max-width: 560px) {
            .cases { grid-template-columns: minmax(0, 1fr); }
            .case, .case:nth-child(3) { padding-left: 0; padding-right: 0; }
            .case + .case { border-left: 0; border-top: 1px solid var(--rule); }
            .masthead .btn { display: none; }
            .top__bar { height: auto; flex-wrap: wrap; gap: 0 16px; padding: 4px 0; }
            .top__bar .top__audit { display: inline-flex !important; min-height: 44px; }
            .masthead__name, .foot__name { display: inline-block; padding: 7px 0; }
            .hero__actions .btn, .close__aside .btn { width: 100%; justify-content: center; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .js [data-enter] .hero__title, .js [data-enter] .hero__side, .js [data-enter] .hero__body { opacity: 1; }
        }
    </style>
    <script>document.documentElement.classList.add('js');</script>
</head>
<body>
<a class="skip" href="#contenuto">Vai al contenuto</a>

<header class="top">
    <div class="wrap">
        <div class="top__bar">
            <span class="byline">Edizione speciale: performance marketing</span>
            <nav aria-label="Principale">
                <a href="{{ route('servizi') }}">Servizi</a>
                <a href="{{ route('risultati') }}">Risultati</a>
                <a href="{{ route('garanzia') }}">Garanzia</a>
                <a class="top__audit" href="{{ route('audit') }}">Audit gratuito →</a>
            </nav>
        </div>
        <div class="masthead">
            <span class="byline">E-commerce · Lead generation · White label</span>
            <a class="masthead__name" href="{{ route('home') }}" aria-label="Produce a Value, home">Produce <i>a</i> Value</a>
            <a class="btn" href="{{ route('audit') }}">Audit gratuito</a>
        </div>
    </div>
</header>

<main id="contenuto">

    <section class="hero" data-enter>
        <div class="wrap g">
            <div class="hero__head">
                <p class="kicker">Storia di copertina · Performance marketing per e-commerce e lead generation</p>
                <h1 class="hero__title">+25% di ROAS in 90&nbsp;giorni. <em>O ti ridiamo la fee.</em></h1>
            </div>
            <aside class="hero__side" aria-label="Risultati Concord Supply, primi 6 mesi">
                <p class="kicker">In cifre</p>
                <p class="stat">$870.740</p>
                <p class="caption">La revenue di Concord Supply nei primi 6 mesi. Brand reale, nessun NDA.</p>
                <dl>
                    <div><dt>ROAS globale</dt><dd>37</dd></div>
                    <div><dt>Ordine medio</dt><dd>oltre $2.950</dd></div>
                    <div><dt>Utile netto ante imposte</dt><dd>55%</dd></div>
                    <div><dt>Previsione primo anno</dt><dd>$1,7 mln</dd></div>
                </dl>
            </aside>
            <div class="hero__body">
                <p class="hero__lede drop">Gestiamo Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è salito almeno del 25%, rimborsiamo tutto il costo agenzia. Scritto nel contratto.</p>
                <div class="hero__actions">
                    <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
                    <a class="link" href="{{ route('risultati') }}">Guarda i risultati</a>
                </div>
            </div>
        </div>
    </section>

    <section class="sec--pain">
        <div class="wrap g">
            <div class="sec__label"><span class="kicker">Il problema</span><span class="byline">Sommario</span></div>
            <div class="pain__head">
                <h2 class="sec__title">Il tuo budget pubblicitario sta pagando <em>gli errori di qualcun altro.</em></h2>
            </div>
            <blockquote class="pain__quote">«Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi.»</blockquote>
            <ol class="toc">
                <li><span class="toc__n">A</span><p>Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.</p></li>
                <li><span class="toc__n">B</span><p>Le creatività girano da mesi. Il CPM sale, il CTR scende, e la risposta è sempre «alziamo il budget».</p></li>
                <li><span class="toc__n">C</span><p>Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.</p></li>
                <li><span class="toc__n">D</span><p>Ogni tentativo di scalare finisce con il costo per acquisto raddoppiato.</p></li>
                <li><span class="toc__n">E</span><p>Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi. <strong>Questo è il punto che abbiamo eliminato.</strong></p></li>
            </ol>
        </div>
    </section>

    <section class="sec--paths">
        <div class="wrap g">
            <div class="sec__label"><span class="kicker">Servizi</span><span class="byline">Tre percorsi</span></div>
            <h2 class="sec__title" style="grid-column: 1 / 10; margin-bottom: clamp(28px, 4vh, 48px)">Scegli il tuo caso. <em>Ognuno ha la sua garanzia.</em></h2>
            <ul class="paths">
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'marketing')
                    <li>
                        <a class="path" href="{{ route('servizi.show', $slug) }}">
                            <span class="kicker">{{ $s['nav'] }}</span>
                            <span class="path__title">{{ strip_tags($s['title']) }}</span>
                            <span class="path__note caption">{{ $s['nav_note'] }}</span>
                            <span class="path__go">Vedi il servizio <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <a class="dev" href="{{ route('servizi') }}">
                <span class="kicker">Sviluppo su misura</span>
                <span class="dev__v">Funnel custom, ticketing per eventi, e-commerce Shopify o 100% custom.</span>
                <span class="link">Vedi tutti i servizi</span>
            </a>
        </div>
    </section>

    <section class="sec--cases">
        <div class="wrap g">
            <div class="sec__label"><span class="kicker">Risultati</span><span class="byline">Casi senza NDA</span></div>
            <div class="cases__head"><h2 class="sec__title">Risultati con nome, cognome <em>e sito.</em></h2></div>
            <p class="cases__lede caption">Niente «+300%» senza contesto: brand, periodo, cifra. Apri i siti e controlla.</p>
            <div class="cases">
                @foreach ($cases as $case)
                    <article class="case">
                        <p class="kicker">{{ $case['service'] }}</p>
                        <h3 class="case__name">{{ $case['name'] }}</h3>
                        <p class="case__what caption">{{ $case['what'] }}</p>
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
            <p class="cases__more"><a class="btn" href="{{ route('risultati') }}">Leggi i casi completi <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a></p>
        </div>
    </section>

    <section class="sec--guarantee">
        <div class="wrap g">
            <div class="sec__label"><span class="kicker">Garanzia</span><span class="byline">Scritto nel contratto</span></div>
            <h2 class="guar__quote">Se non portiamo il +25%, <em>la fee te la ridiamo.</em></h2>
            <div class="guar__meta">
                <p class="guar__num" aria-hidden="true">+25%</p>
                <p class="caption">in 90 giorni, o rimborso totale della fee.</p>
            </div>
            <p class="guar__body drop">Per gli e-commerce, rimborso totale dopo 90 giorni. Per la lead generation, lavoriamo gratis finché non ci arriviamo. Le condizioni le trovi scritte prima di firmare, non dopo.</p>
            <p class="guar__cta"><a class="link" href="{{ route('garanzia') }}">Leggi la garanzia</a></p>
        </div>
    </section>

    <section class="sec--close">
        <div class="wrap g">
            <div class="sec__label"><span class="kicker">Audit gratuito</span><span class="byline">Valore 340 €</span></div>
            <div class="close__head"><h2 class="close__title">Almeno 10 errori nel tuo account. <em>Trovati prima della call, gratis.</em></h2></div>
            <div class="close__aside">
                <p>Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget. Valore 340 €, per te zero.</p>
                <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
            </div>
            <p class="ps"><b>P.S.</b>Riassunto per chi è arrivato qui scorrendo: ti mostriamo almeno 10 errori gratis. Se poi lavoriamo insieme e il ROAS non sale del 25% in 90 giorni, la fee te la ridiamo. L’unico modo per perderci è continuare a pagare chi non garantisce niente.</p>
        </div>
    </section>

</main>

<footer class="foot">
    <div class="wrap g">
        <a class="foot__name" href="{{ route('home') }}">Produce <i>a</i> Value</a>
        <nav aria-label="Marketing con garanzia">
            <p class="foot__h kicker">Marketing con garanzia</p>
            @foreach ($services as $slug => $s)
                @continue($s['group'] !== 'marketing')
                <a href="{{ route('servizi.show', $slug) }}">{{ $s['nav'] }}</a>
            @endforeach
        </nav>
        <nav aria-label="Sviluppo su misura">
            <p class="foot__h kicker">Sviluppo su misura</p>
            @foreach ($services as $slug => $s)
                @continue($s['group'] !== 'sviluppo')
                <a href="{{ route('servizi.show', $slug) }}">{{ $s['nav'] }}</a>
            @endforeach
        </nav>
        <nav aria-label="Agenzia">
            <p class="foot__h kicker">Agenzia</p>
            <a href="{{ route('risultati') }}">Risultati</a>
            <a href="{{ route('garanzia') }}">Garanzia</a>
            <a href="{{ route('audit') }}">Audit gratuito</a>
            <a href="{{ route('preventivo') }}">Preventivo sviluppo</a>
        </nav>
        <div class="foot__legal byline">
            <span>© {{ date('Y') }} Produce a Value</span>
            <a href="{{ route('privacy') }}">Privacy</a>
            <span>I nomi dei brand citati appartengono ai rispettivi proprietari.</span>
        </div>
    </div>
</footer>

<script>
    requestAnimationFrame(() => document.querySelectorAll('[data-enter]').forEach(el => el.classList.add('is-in')));
</script>
</body>
</html>
