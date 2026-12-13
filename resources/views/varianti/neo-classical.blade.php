{{--
    Variante estetica: NEO-CLASSICAL.
    Stessi contenuti della home (config/pav.php), solo lo stile cambia.
    Avorio, inchiostro bruno, oro antico per filetti e ornamenti, rosso pompeiano come unico accento.
    Cinzel per i titoletti in maiuscoletto, Cormorant Garamond per i titoli, EB Garamond per il testo.
    Composizione simmetrica, numeri romani, filetti doppi, cornici con angoli ornati, fregi SVG.
--}}
@php
    $services = config('pav.services');
    $cases = config('pav.cases');
    $roman = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII'];
@endphp
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Neo-Classical — Produce a Value</title>
    <meta name="theme-color" content="#F6F1E7">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=EB+Garamond:ital,wght@0,400;0,500;1,400&display=swap">
    <style>
        :root {
            --paper: #F6F1E7;
            --paper-2: #EFE7D7;
            --ink: #2A2118;
            --muted: #6B5D4C;
            --gold: #A8843A;
            --gold-soft: rgba(168, 132, 58, .45);
            --red: #9E3B2C;
            --pad: clamp(20px, 5vw, 72px);
            --max: 1180px;
            --caps: "Cinzel", "Trajan Pro", Georgia, serif;
            --display: "Cormorant Garamond", Garamond, Georgia, serif;
            --text: "EB Garamond", Garamond, Georgia, serif;
            --ease: cubic-bezier(.25, .6, .2, 1);
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body { margin: 0; background: var(--paper); color: var(--ink); font: 400 19px/1.6 var(--text); -webkit-font-smoothing: antialiased; font-feature-settings: "liga", "onum"; }
        a { color: inherit; }
        h1, h2, h3, p, ol, ul, dl, dd { margin: 0; padding: 0; }
        ol, ul { list-style: none; }
        :focus-visible { outline: 2px solid var(--red); outline-offset: 3px; }

        .skip { position: absolute; left: var(--pad); top: -60px; background: var(--ink); color: var(--paper); padding: 10px 14px; z-index: 100; font-family: var(--caps); font-size: 13px; }
        .skip:focus { top: 12px; }
        .wrap { width: 100%; max-width: calc(var(--max) + var(--pad) * 2); margin: 0 auto; padding: 0 var(--pad); }

        .caps { font: 500 13px/1.4 var(--caps); letter-spacing: .22em; text-transform: uppercase; color: var(--gold); }
        .rule2 { height: 5px; border-top: 1px solid var(--gold); border-bottom: 1px solid var(--gold); }
        .orn { display: block; width: 160px; height: 18px; margin: 0 auto; color: var(--gold); }

        /* buttons and links */
        .btn { position: relative; display: inline-flex; align-items: center; justify-content: center; min-height: 52px; padding: 0 30px; background: var(--ink); color: var(--paper); text-decoration: none; font: 500 13px/1 var(--caps); letter-spacing: .2em; text-transform: uppercase; outline: 1px solid var(--ink); outline-offset: 4px; transition: background .3s var(--ease), outline-color .3s var(--ease); }
        .btn:hover { background: var(--red); outline-color: var(--red); }
        .btn:active { transform: translateY(1px); }
        .btn:focus-visible { outline: 2px solid var(--red); }
        .link { display: inline-flex; align-items: center; min-height: 44px; text-decoration: none; font: italic 400 20px/1 var(--display); background: linear-gradient(var(--gold), var(--gold)) 50% calc(100% - 8px) / 30% 1px no-repeat; transition: background-size .4s var(--ease), color .3s; }
        .link:hover { background-size: 100% 1px; color: var(--red); }

        /* nav */
        .nav { position: sticky; top: 0; z-index: 50; background: rgba(246, 241, 231, .94); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); }
        .nav__bar { display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; height: 76px; border-bottom: 1px solid var(--gold-soft); }
        .nav__left, .nav__right { display: flex; align-items: center; gap: clamp(16px, 2.6vw, 36px); }
        .nav__right { justify-content: flex-end; }
        .nav__item { font: 500 12px/1 var(--caps); letter-spacing: .2em; text-transform: uppercase; text-decoration: none; min-height: 44px; display: inline-flex; align-items: center; transition: color .3s; }
        .nav__item:hover { color: var(--red); }
        .mark { text-align: center; text-decoration: none; display: inline-flex; flex-direction: column; align-items: center; gap: 2px; }
        .mark b { font: 600 19px/1 var(--caps); letter-spacing: .16em; }
        .mark small { font: italic 400 14px/1 var(--display); color: var(--muted); }
        .nav .btn { min-height: 44px; padding: 0 18px; font-size: 11px; outline-offset: 3px; }

        /* sections */
        main > section { padding: clamp(80px, 12vh, 140px) 0; }
        main > section + section::before { content: ""; position: absolute; left: 50%; top: 0; transform: translateX(-50%); width: min(calc(100% - var(--pad) * 2), var(--max)); height: 5px; border-top: 1px solid var(--gold-soft); border-bottom: 1px solid var(--gold-soft); }
        main > section { position: relative; }
        @media (min-width: 900px) and (min-height: 700px) {
            main > section { min-height: 100svh; display: flex; flex-direction: column; justify-content: center; }
            main > section.hero { min-height: calc(100svh - 76px); }
        }
        .sec__head { text-align: center; max-width: 820px; margin: 0 auto clamp(48px, 7vh, 80px); }
        .sec__num { display: block; font: 500 15px/1 var(--caps); letter-spacing: .3em; color: var(--gold); margin-bottom: 18px; }
        .sec__title { font: 500 clamp(36px, 4.4vw, 62px)/1.06 var(--display); letter-spacing: -.005em; margin-top: 18px; text-wrap: balance; }
        .sec__title em { font-style: italic; color: var(--red); }
        .sec__lead { font-size: 20px; color: var(--muted); max-width: 46ch; margin: 22px auto 0; font-style: italic; }

        /* hero */
        .hero { text-align: center; padding: clamp(24px, 3.5vh, 48px) 0 clamp(28px, 4vh, 48px); }
        .hero .wrap { display: flex; flex-direction: column; align-items: center; }
        .hero__frieze { width: min(100%, 520px); height: 30px; color: var(--gold); margin-bottom: 18px; }
        .hero__title { font: 500 clamp(46px, min(5.8vw, 9.4vh), 86px)/1 var(--display); letter-spacing: -.01em; margin: 14px 0 18px; max-width: 15ch; }
        .hero__title em { display: block; font-style: italic; font-weight: 400; color: var(--red); }
        .hero__sub { max-width: 54ch; color: var(--muted); font-size: clamp(18px, 1.4vw, 20px); }
        .hero__actions { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 32px; margin-top: 30px; }

        .plaque { position: relative; width: 100%; max-width: 980px; margin-top: clamp(36px, 6vh, 64px); padding: 22px 28px 18px; border: 1px solid var(--gold); outline: 1px solid var(--gold-soft); outline-offset: -7px; }
        .plaque__h { position: absolute; left: 50%; top: 0; transform: translate(-50%, -50%); background: var(--paper); padding: 0 16px; white-space: nowrap; }
        .plaque dl { display: grid; grid-template-columns: repeat(4, 1fr); }
        .plaque dl div { padding: 6px 12px; }
        .plaque dl div + div { border-left: 1px solid var(--gold-soft); }
        .plaque dd { font: 500 clamp(26px, 2.6vw, 38px)/1.1 var(--display); font-feature-settings: "lnum"; }
        .plaque dt { font-size: 15px; font-style: italic; color: var(--muted); }
        .plaque__foot { margin-top: 8px; font: 500 11px/1.4 var(--caps); letter-spacing: .18em; text-transform: uppercase; color: var(--muted); }

        /* ornate corners, used by .frame */
        .frame { position: relative; border: 1px solid var(--gold); }
        .frame::before, .frame::after, .frame > .c1, .frame > .c2 { content: ""; position: absolute; width: 18px; height: 18px; border: 1px solid var(--gold); background: var(--paper); }
        .frame::before { left: -9px; top: -9px; transform: rotate(45deg); }
        .frame::after { right: -9px; top: -9px; transform: rotate(45deg); }
        .frame > .c1 { left: -9px; bottom: -9px; transform: rotate(45deg); }
        .frame > .c2 { right: -9px; bottom: -9px; transform: rotate(45deg); }

        /* entrance, once: slow fade */
        .js [data-enter] .wrap > * { opacity: 0; transform: translateY(10px); }
        .js .is-in[data-enter] .wrap > * { opacity: 1; transform: none; transition: opacity 1.6s var(--ease), transform 1.6s var(--ease); }
        .js .is-in[data-enter] .wrap > *:nth-child(2) { transition-delay: .15s; }
        .js .is-in[data-enter] .wrap > *:nth-child(3) { transition-delay: .3s; }
        .js .is-in[data-enter] .wrap > *:nth-child(4) { transition-delay: .45s; }
        .js .is-in[data-enter] .wrap > *:nth-child(5) { transition-delay: .6s; }
        .js .is-in[data-enter] .wrap > *:nth-child(6) { transition-delay: .75s; }

        /* pain */
        .pain { display: grid; grid-template-columns: repeat(2, 1fr); gap: 0 clamp(32px, 5vw, 80px); max-width: 1000px; margin: 0 auto; }
        .pain li { display: grid; grid-template-columns: 56px 1fr; gap: 16px; padding: 22px 0; border-top: 1px solid var(--gold-soft); }
        .pain__n { font: 500 22px/1.3 var(--caps); color: var(--gold); text-align: center; }
        .pain li:first-child p::first-letter { float: left; font: 500 3.4em/.8 var(--display); color: var(--red); margin: 6px 8px 0 0; }
        .pain__last { grid-column: 1 / -1; text-align: center; display: block !important; padding: 32px 0 0 !important; border-top: 0 !important; }
        .pain__last .pain__n { display: block; margin-bottom: 10px; }
        .pain__last p { font: italic 400 clamp(22px, 2vw, 28px)/1.35 var(--display); max-width: 40ch; margin: 0 auto; }
        .pain__last strong { font-style: normal; font-weight: 600; color: var(--red); }

        /* paths */
        .paths { display: grid; grid-template-columns: repeat(3, 1fr); gap: clamp(20px, 2.6vw, 36px); }
        .path { display: flex; flex-direction: column; align-items: center; text-align: center; height: 100%; padding: 40px 28px 30px; text-decoration: none; background: var(--paper); transition: background .4s var(--ease); }
        .path:hover { background: var(--paper-2); }
        .path__col { width: 34px; height: 64px; color: var(--gold); margin-bottom: 18px; }
        .path__for { font: 500 12px/1.4 var(--caps); letter-spacing: .22em; text-transform: uppercase; color: var(--gold); }
        .path__title { font: 500 clamp(24px, 2.2vw, 31px)/1.15 var(--display); margin: 14px 0 12px; }
        .path__note { font-style: italic; color: var(--muted); font-size: 17px; }
        .path__go { margin-top: auto; padding-top: 24px; font: 500 11px/1 var(--caps); letter-spacing: .22em; text-transform: uppercase; display: inline-flex; min-height: 44px; align-items: center; background: linear-gradient(var(--gold), var(--gold)) 50% calc(100% - 10px) / 24px 1px no-repeat; transition: background-size .4s var(--ease), color .3s; }
        .path:hover .path__go { background-size: 100% 1px; color: var(--red); }
        .dev { display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 8px 24px; margin-top: clamp(32px, 5vh, 56px); text-align: center; text-decoration: none; min-height: 44px; }
        .dev .caps { color: var(--muted); }
        .dev .it { font: italic 400 21px/1.3 var(--display); }
        .dev:hover .it { color: var(--red); }

        /* cases: framed plates */
        .cases { display: grid; grid-template-columns: repeat(2, 1fr); gap: clamp(32px, 4vw, 56px); }
        .case { padding: clamp(28px, 3vw, 44px); text-align: center; display: flex; flex-direction: column; align-items: center; outline: 1px solid var(--gold-soft); outline-offset: -8px; }
        .case__num { font: 500 12px/1 var(--caps); letter-spacing: .3em; color: var(--gold); }
        .case__name { font: 600 22px/1.2 var(--caps); letter-spacing: .08em; margin-top: 12px; }
        .case__what { font-style: italic; color: var(--muted); font-size: 17px; margin-top: 6px; max-width: 36ch; }
        .case__value { display: block; font: 500 clamp(44px, 4.6vw, 66px)/1 var(--display); margin-top: 22px; font-feature-settings: "lnum"; color: var(--red); }
        .case__label { display: block; font-size: 16px; margin-top: 6px; max-width: 34ch; }
        .case__rows { width: 100%; max-width: 380px; margin-top: 22px; }
        .case__rows div { display: flex; justify-content: space-between; gap: 12px; padding: 6px 0; border-top: 1px dotted var(--gold); font-size: 16px; }
        .case__rows dt { font-style: italic; color: var(--muted); }
        .case__rows dd { font-feature-settings: "lnum"; text-align: right; }
        .case .link { margin-top: 14px; font-size: 18px; }
        .cases__more { text-align: center; margin-top: clamp(32px, 5vh, 56px); }

        /* guarantee: a contract with a seal */
        .contract { max-width: 860px; margin: 0 auto; padding: clamp(36px, 5vw, 64px); text-align: center; background: var(--paper); box-shadow: 0 1px 0 var(--gold-soft), 0 24px 48px -32px rgba(42, 33, 24, .35); }
        .contract .sec__title { margin-top: 10px; }
        .contract__body { font-size: 20px; max-width: 48ch; margin: 22px auto 0; }
        .contract__sign { display: grid; grid-template-columns: 1fr auto 1fr; align-items: end; gap: 24px; margin-top: 36px; }
        .contract__line { border-top: 1px solid var(--ink); padding-top: 8px; font: 500 11px/1.4 var(--caps); letter-spacing: .18em; text-transform: uppercase; color: var(--muted); }
        .seal { width: 112px; height: 112px; color: var(--red); }
        .seal text { font: 600 9px var(--caps); letter-spacing: .24em; fill: currentColor; }
        .contract .link { margin-top: 26px; }

        /* close */
        .close { text-align: center; display: flex; flex-direction: column; align-items: center; }
        .close__title { font: 500 clamp(40px, 5vw, 74px)/1.04 var(--display); max-width: 18ch; margin: 18px 0 20px; }
        .close__title em { display: block; font-style: italic; font-weight: 400; color: var(--red); }
        .close__sub { max-width: 52ch; color: var(--muted); margin-bottom: 34px; }
        .ps { display: grid; grid-template-columns: 120px 1fr; gap: 24px; max-width: 760px; margin-top: clamp(48px, 8vh, 88px); text-align: left; padding-top: 22px; border-top: 1px solid var(--gold-soft); }
        .ps b { font: italic 500 30px/1 var(--display); color: var(--gold); text-align: right; }
        .ps p { font-style: italic; color: var(--muted); font-size: 18px; }

        /* footer */
        .foot { padding: 0 0 110px; font-size: 16px; }
        .foot .rule2 { margin-bottom: 56px; }
        .foot__mark { text-align: center; margin-bottom: 40px; }
        .foot__cols { display: grid; grid-template-columns: repeat(3, 1fr); gap: 32px; text-align: center; }
        .foot__h { margin-bottom: 12px; }
        .foot nav a { display: block; padding: 4px 0; text-decoration: none; color: var(--muted); transition: color .3s; }
        .foot nav a:hover { color: var(--red); }
        .foot__legal { display: flex; flex-wrap: wrap; justify-content: center; gap: 6px 24px; margin-top: 48px; font-size: 14px; font-style: italic; color: var(--muted); }

        @media (max-width: 1000px) {
            .paths { grid-template-columns: 1fr; max-width: 560px; margin: 0 auto; }
        }
        @media (max-width: 899px) {
            .nav__bar { grid-template-columns: 1fr auto; }
            .nav__left, .nav__right .nav__item { display: none; }
            .mark { align-items: flex-start; text-align: left; }
            .plaque dl { grid-template-columns: repeat(2, 1fr); row-gap: 12px; }
            .plaque dl div:nth-child(3) { border-left: 0; }
            .pain { grid-template-columns: 1fr; }
            .cases { grid-template-columns: 1fr; }
            .foot__cols { grid-template-columns: 1fr; }
        }
        @media (max-width: 520px) {
            .mark small { display: none; }
            .mark b { font-size: 15px; }
            .hero__actions .btn, .close .btn { width: 100%; }
            .plaque { padding: 22px 12px 16px; }
            .plaque__h { white-space: normal; width: max-content; max-width: 85%; text-align: center; }
            .ps { grid-template-columns: 1fr; gap: 8px; }
            .ps b { text-align: left; }
            .contract__sign { grid-template-columns: 1fr; justify-items: center; }
            .contract__line { width: 100%; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; animation: none !important; }
            .js [data-enter] .wrap > * { opacity: 1; transform: none; }
        }
    </style>
    <script>document.documentElement.classList.add('js');</script>
</head>
<body>
<a class="skip" href="#contenuto">Vai al contenuto</a>

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <defs>
        <symbol id="orn" viewBox="0 0 160 18"><path d="M0 9h62M98 9h62" stroke="currentColor" stroke-width="1"/><path d="M80 2l7 7-7 7-7-7z" fill="none" stroke="currentColor"/><circle cx="80" cy="9" r="1.6" fill="currentColor"/><circle cx="66" cy="9" r="1.4" fill="currentColor"/><circle cx="94" cy="9" r="1.4" fill="currentColor"/></symbol>
        <symbol id="column" viewBox="0 0 34 64"><g fill="none" stroke="currentColor" stroke-width="1"><path d="M2 4h30M4 8h26"/><path d="M4 8c0 3 3 4 5 4h16c2 0 5-1 5-4"/><path d="M8 12v44M12 12v44M17 12v44M22 12v44M26 12v44"/><path d="M5 56h24M2 60h30"/></g></symbol>
    </defs>
</svg>

<header class="nav">
    <div class="wrap nav__bar">
        <nav class="nav__left" aria-label="Principale">
            <a class="nav__item" href="{{ route('servizi') }}">Servizi</a>
            <a class="nav__item" href="{{ route('risultati') }}">Risultati</a>
            <a class="nav__item" href="{{ route('garanzia') }}">Garanzia</a>
        </nav>
        <a class="mark" href="{{ route('home') }}" aria-label="Produce a Value, home"><b>PRODUCE A VALUE</b><small>agenzia di performance marketing</small></a>
        <div class="nav__right">
            <a class="btn" href="{{ route('audit') }}">Audit gratuito</a>
        </div>
    </div>
</header>

<main id="contenuto">

    <section class="hero" data-enter>
        <div class="wrap">
            <svg class="hero__frieze" viewBox="0 0 520 30" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-width="1"><path d="M0 4h520M0 26h520"/><path d="M8 22V10h12v8h-8v-4h4M36 22V10h12v8h-8v-4h4M64 22V10h12v8h-8v-4h4M92 22V10h12v8h-8v-4h4M120 22V10h12v8h-8v-4h4M148 22V10h12v8h-8v-4h4M176 22V10h12v8h-8v-4h4M204 22V10h12v8h-8v-4h4M232 22V10h12v8h-8v-4h4M260 22V10h12v8h-8v-4h4M288 22V10h12v8h-8v-4h4M316 22V10h12v8h-8v-4h4M344 22V10h12v8h-8v-4h4M372 22V10h12v8h-8v-4h4M400 22V10h12v8h-8v-4h4M428 22V10h12v8h-8v-4h4M456 22V10h12v8h-8v-4h4M484 22V10h12v8h-8v-4h4"/></g></svg>
            <p class="caps">Performance marketing per e-commerce e lead generation</p>
            <h1 class="hero__title">+25% di ROAS in 90&nbsp;giorni. <em>O ti ridiamo la&nbsp;fee.</em></h1>
            <p class="hero__sub">Gestiamo Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è salito almeno del 25%, rimborsiamo tutto il costo agenzia. Scritto nel contratto.</p>
            <div class="hero__actions">
                <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito</a>
                <a class="link" href="{{ route('risultati') }}">Guarda i risultati</a>
            </div>
            <div class="plaque">
                <p class="plaque__h caps">Concord Supply · primi 6 mesi</p>
                <dl aria-label="Risultati Concord Supply, primi 6 mesi">
                    <div><dd>$870.740</dd><dt>revenue</dt></div>
                    <div><dd>37</dd><dt>ROAS globale</dt></div>
                    <div><dd>55%</dd><dt>utile netto ante imposte</dt></div>
                    <div><dd>$1,7 mln</dd><dt>previsione primo anno</dt></div>
                </dl>
                <p class="plaque__foot">Brand reale · numeri pubblicabili · nessun NDA</p>
            </div>
        </div>
    </section>

    <section class="sec--pain">
        <div class="wrap">
            <header class="sec__head">
                <span class="sec__num">— I —</span>
                <p class="caps">Il problema</p>
                <h2 class="sec__title">Il tuo budget pubblicitario sta pagando <em>gli errori di qualcun altro.</em></h2>
            </header>
            <ol class="pain">
                <li><span class="pain__n">I</span><p>Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.</p></li>
                <li><span class="pain__n">II</span><p>Le creatività girano da mesi. Il CPM sale, il CTR scende, e la risposta è sempre «alziamo il budget».</p></li>
                <li><span class="pain__n">III</span><p>Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.</p></li>
                <li><span class="pain__n">IV</span><p>Ogni tentativo di scalare finisce con il costo per acquisto raddoppiato.</p></li>
                <li class="pain__last"><span class="pain__n">V</span><svg class="orn" aria-hidden="true"><use href="#orn"/></svg><p>Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi. <strong>Questo è il punto che abbiamo eliminato.</strong></p></li>
            </ol>
        </div>
    </section>

    <section class="sec--paths">
        <div class="wrap">
            <header class="sec__head">
                <span class="sec__num">— II —</span>
                <p class="caps">Servizi</p>
                <h2 class="sec__title">Scegli il tuo caso. <em>Ognuno ha la sua garanzia.</em></h2>
            </header>
            <ul class="paths">
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'marketing')
                    <li class="frame"><span class="c1"></span><span class="c2"></span>
                        <a class="path" href="{{ route('servizi.show', $slug) }}">
                            <svg class="path__col" aria-hidden="true"><use href="#column"/></svg>
                            <span class="path__for">{{ $s['nav'] }}</span>
                            <span class="path__title">{{ strip_tags($s['title']) }}</span>
                            <span class="path__note">{{ $s['nav_note'] }}</span>
                            <span class="path__go">Vedi il servizio</span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <a class="dev" href="{{ route('servizi') }}">
                <span class="caps">Sviluppo su misura</span>
                <span class="it">Funnel custom, ticketing per eventi, e-commerce Shopify o 100% custom.</span>
                <span class="caps">Vedi tutti i servizi</span>
            </a>
        </div>
    </section>

    <section class="sec--cases">
        <div class="wrap">
            <header class="sec__head">
                <span class="sec__num">— III —</span>
                <p class="caps">Risultati</p>
                <h2 class="sec__title">Risultati con nome, cognome e sito.</h2>
                <p class="sec__lead">Niente «+300%» senza contesto: brand, periodo, cifra. Apri i siti e controlla.</p>
            </header>
            <div class="cases">
                @foreach (array_values($cases) as $n => $case)
                    <article class="case frame"><span class="c1"></span><span class="c2"></span>
                        <p class="case__num">Tavola {{ $roman[$n] }}</p>
                        <h3 class="case__name">{{ $case['name'] }}</h3>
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
        <div class="wrap">
            <div class="contract frame"><span class="c1"></span><span class="c2"></span>
                <span class="sec__num">— IV —</span>
                <p class="caps">Garanzia</p>
                <h2 class="sec__title">Se non portiamo il +25%, <em>la fee te la ridiamo.</em></h2>
                <p class="contract__body">Per gli e-commerce, rimborso totale dopo 90 giorni. Per la lead generation, lavoriamo gratis finché non ci arriviamo. Le condizioni le trovi scritte prima di firmare, non dopo.</p>
                <div class="contract__sign">
                    <p class="contract__line">Produce a Value</p>
                    <svg class="seal" viewBox="0 0 112 112" aria-hidden="true">
                        <defs><path id="sealpath" d="M56 56m-40 0a40 40 0 1 1 80 0a40 40 0 1 1-80 0"/></defs>
                        <circle cx="56" cy="56" r="52" fill="none" stroke="currentColor" stroke-width="1.5"/>
                        <circle cx="56" cy="56" r="47" fill="none" stroke="currentColor" stroke-width=".8"/>
                        <circle cx="56" cy="56" r="31" fill="none" stroke="currentColor" stroke-width=".8"/>
                        <text><textPath href="#sealpath">Scritto nel contratto · Scritto nel contratto ·</textPath></text>
                        <text x="56" y="62" text-anchor="middle" style="font: 600 17px var(--display); letter-spacing: 0">+25%</text>
                    </svg>
                    <p class="contract__line">Il cliente</p>
                </div>
                <a class="link" href="{{ route('garanzia') }}">Leggi la garanzia</a>
            </div>
        </div>
    </section>

    <section class="sec--close">
        <div class="wrap close">
            <span class="sec__num">— V —</span>
            <p class="caps">Audit gratuito</p>
            <h2 class="close__title">Almeno 10 errori nel tuo account. <em>Trovati prima della call, gratis.</em></h2>
            <p class="close__sub">Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget. Valore 340 €, per te zero.</p>
            <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito</a>
            <div class="ps"><b>P.S.</b><p>Riassunto per chi è arrivato qui scorrendo: ti mostriamo almeno 10 errori gratis. Se poi lavoriamo insieme e il ROAS non sale del 25% in 90 giorni, la fee te la ridiamo. L’unico modo per perderci è continuare a pagare chi non garantisce niente.</p></div>
        </div>
    </section>

</main>

<footer class="foot">
    <div class="wrap">
        <div class="rule2"></div>
        <div class="foot__mark"><a class="mark" href="{{ route('home') }}"><b>PRODUCE A VALUE</b><small>agenzia di performance marketing</small></a></div>
        <div class="foot__cols">
            <nav aria-label="Marketing con garanzia">
                <p class="foot__h caps">Marketing con garanzia</p>
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'marketing')
                    <a href="{{ route('servizi.show', $slug) }}">{{ $s['nav'] }}</a>
                @endforeach
            </nav>
            <nav aria-label="Sviluppo su misura">
                <p class="foot__h caps">Sviluppo su misura</p>
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'sviluppo')
                    <a href="{{ route('servizi.show', $slug) }}">{{ $s['nav'] }}</a>
                @endforeach
            </nav>
            <nav aria-label="Agenzia">
                <p class="foot__h caps">Agenzia</p>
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
</footer>


<script>
    requestAnimationFrame(() => document.querySelectorAll('[data-enter]').forEach(el => el.classList.add('is-in')));
</script>
</body>
</html>
