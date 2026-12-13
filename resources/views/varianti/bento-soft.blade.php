{{--
    Variante estetica: IBRIDO Bento Grid + Neumorphism + Minimalism.
    Stessi contenuti della home (config/pav.php), solo lo stile cambia.
    Impaginazione a riquadri del Bento Grid; superficie unica grigio-azzurra con riquadri in rilievo
    e incavati del Neumorphism; Geist in pesi leggeri, tanta aria e l'arancio solo come accento
    (bottone primario, cifre chiave, indicatori) del Minimalism.
    Base: copia di bento-grid.blade.php con un blocco di override in fondo allo <style>.
--}}
@php
    $services = config('pav.services');
    $cases = config('pav.cases');
    $mk = array_filter($services, fn ($s) => $s['group'] === 'marketing');
@endphp
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Bento Soft — Produce a Value</title>
    <meta name="theme-color" content="#E8ECF1">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Geist:wght@200..600&family=Geist+Mono:wght@400;500&display=swap">
    <style>
        :root {
            --bg: #F4F4F2;
            --tile: #FFFFFF;
            --tile-2: #EAEAE6;
            --ink: #111110;
            --muted: #66665F;
            --line: #E2E2DD;
            --dark: #151514;
            --orange: #FF3D00;
            --pad: clamp(14px, 3vw, 40px);
            --gap: clamp(10px, 1.1vw, 16px);
            --r: 24px;
            --max: 1320px;
            --sans: "Inter Tight", system-ui, sans-serif;
            --mono: "Geist Mono", ui-monospace, monospace;
            --ease: cubic-bezier(.2, .7, .2, 1);
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body { margin: 0; background: var(--bg); color: var(--ink); font: 400 16px/1.5 var(--sans); -webkit-font-smoothing: antialiased; }
        a { color: inherit; }
        h1, h2, h3, p, ol, ul, dl, dd { margin: 0; padding: 0; }
        ol, ul { list-style: none; }
        :focus-visible { outline: 2px solid var(--orange); outline-offset: 3px; border-radius: 8px; }
        .skip { position: absolute; left: var(--pad); top: -60px; background: var(--ink); color: #fff; padding: 10px 14px; z-index: 100; border-radius: 10px; }
        .skip:focus { top: 12px; }
        .wrap { width: 100%; max-width: calc(var(--max) + var(--pad) * 2); margin: 0 auto; padding: 0 var(--pad); }

        /* the bento */
        .bento { display: grid; grid-template-columns: repeat(12, minmax(0, 1fr)); gap: var(--gap); }
        .t { position: relative; min-width: 0; overflow-wrap: anywhere; background: var(--tile); border-radius: var(--r); padding: clamp(20px, 2vw, 30px); border: 1px solid var(--line); display: flex; flex-direction: column; }
        .t--grey { background: var(--tile-2); border-color: transparent; }
        .t--dark { background: var(--dark); color: #F4F4F2; border-color: transparent; }
        .t--orange { background: var(--orange); color: #fff; border-color: transparent; }
        a.t { text-decoration: none; transition: transform .25s var(--ease), box-shadow .25s var(--ease); }
        a.t:hover { transform: translateY(-3px); box-shadow: 0 14px 30px -18px rgba(0,0,0,.35); }
        .s3 { grid-column: span 3; } .s4 { grid-column: span 4; } .s5 { grid-column: span 5; } .s6 { grid-column: span 6; }
        .s7 { grid-column: span 7; } .s8 { grid-column: span 8; } .s12 { grid-column: span 12; }
        .r2 { grid-row: span 2; }

        .k { font: 500 12px/1.3 var(--mono); text-transform: uppercase; letter-spacing: .06em; color: var(--muted); }
        .t--dark .k { color: #9A9A92; } .t--orange .k { color: rgba(255,255,255,.8); }
        .big { font: 600 clamp(36px, 3.6vw, 56px)/1 var(--sans); letter-spacing: -.04em; font-variant-numeric: tabular-nums; }
        .cap { color: var(--muted); font-size: 14px; margin-top: 8px; }
        .t--dark .cap { color: #A6A69E; } .t--orange .cap { color: rgba(255,255,255,.85); }
        .push { margin-top: auto; }

        /* buttons and links */
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 10px; min-height: 50px; padding: 0 22px; border-radius: 999px; background: var(--orange); color: #fff; text-decoration: none; font: 600 15px/1 var(--sans); transition: background .2s, transform .15s; }
        .btn:hover { background: #E63600; }
        .btn:active { transform: scale(.97); }
        .btn svg { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 2; transition: transform .2s; }
        .btn:hover svg { transform: translateX(3px); }
        .btn--ghost { background: var(--tile-2); color: var(--ink); }
        .btn--ghost:hover { background: #DDDDD8; }
        .btn--white { background: #fff; color: var(--ink); }
        .btn--white:hover { background: #F0F0EC; }
        .arrow { position: absolute; top: clamp(18px, 1.8vw, 26px); right: clamp(18px, 1.8vw, 26px); width: 40px; height: 40px; border-radius: 50%; display: grid; place-items: center; background: var(--tile-2); transition: transform .25s var(--ease), background .2s; }
        .t--dark .arrow { background: #2A2A28; } .t--orange .arrow { background: rgba(255,255,255,.2); }
        .arrow svg { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 2; }
        a.t:hover .arrow { transform: rotate(-45deg); background: var(--orange); color: #fff; }

        /* nav */
        .nav { position: sticky; top: 0; z-index: 50; background: rgba(244,244,242,.85); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); }
        .nav__bar { display: flex; align-items: center; justify-content: space-between; gap: 16px; height: 68px; }
        .mark { display: inline-flex; align-items: center; gap: 10px; text-decoration: none; font: 600 17px/1 var(--sans); letter-spacing: -.01em; }
        .mark b { display: grid; grid-template-columns: 1fr 1fr; gap: 3px; width: 26px; height: 26px; }
        .mark b i { border-radius: 4px; background: var(--ink); } .mark b i:nth-child(2) { background: var(--orange); }
        .nav__links { display: flex; align-items: center; gap: 4px; padding: 4px; border-radius: 999px; background: var(--tile); border: 1px solid var(--line); }
        .nav__links a.item { display: inline-flex; align-items: center; min-height: 40px; padding: 0 16px; border-radius: 999px; font-size: 14px; font-weight: 500; text-decoration: none; transition: background .2s; }
        .nav__links a.item:hover { background: var(--tile-2); }
        .nav .btn { min-height: 40px; font-size: 14px; padding: 0 16px; }

        /* sections */
        main > section { padding: clamp(40px, 7vh, 80px) 0; }
        @media (min-width: 900px) and (min-height: 700px) {
            main > section { min-height: 100svh; display: flex; align-items: center; }
            main > section.hero { min-height: calc(100svh - 68px); padding: 8px 0 clamp(16px, 2.5vh, 28px); }
        }
        .sec__title { font: 600 clamp(28px, 3vw, 44px)/1.05 var(--sans); letter-spacing: -.035em; }
        .sec__title span { color: var(--muted); }
        .t--dark .sec__title span { color: #8E8E86; }

        /* hero */
        .hero .bento { grid-auto-rows: minmax(0, auto); }
        .h-main { justify-content: space-between; gap: 24px; }
        .hero__title { font: 600 clamp(42px, min(5.2vw, 8.4vh), 80px)/.98 var(--sans); letter-spacing: -.045em; margin-top: 18px; }
        .hero__title span { color: var(--orange); }
        .hero__sub { color: var(--muted); max-width: 54ch; font-size: clamp(15px, 1.15vw, 17px); }
        .hero__actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 20px; }
        .spark { width: 100%; height: 64px; margin-top: 14px; }
        .spark path.l { fill: none; stroke: #fff; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round; }
        .spark path.a { fill: rgba(255,255,255,.18); }
        .bar { height: 10px; border-radius: 999px; background: var(--tile-2); overflow: hidden; margin-top: 14px; }
        .bar i { display: block; height: 100%; width: var(--w); border-radius: inherit; background: var(--orange); }
        .t--dark .bar { background: #2A2A28; }

        .js [data-enter] .t { opacity: 0; transform: translateY(16px) scale(.98); }
        .js .is-in[data-enter] .t { opacity: 1; transform: none; transition: opacity .6s var(--ease), transform .6s var(--ease); transition-delay: calc(var(--i, 0) * 70ms); }

        /* pain */
        .pain-t p { font-size: clamp(16px, 1.25vw, 18px); line-height: 1.45; margin-top: 14px; }
        .pain-t .letter { width: 40px; height: 40px; border-radius: 12px; display: grid; place-items: center; font: 600 17px/1 var(--sans); background: var(--tile-2); }
        .t--dark .letter { background: var(--orange); color: #fff; }
        .pain-t strong { font-weight: 600; color: var(--orange); }

        /* services */
        .svc__title { font: 600 clamp(22px, 2vw, 30px)/1.1 var(--sans); letter-spacing: -.025em; margin-top: 14px; padding-right: 48px; }
        .svc__note { margin-top: 10px; color: var(--muted); font-size: 14px; }
        .t--dark .svc__note { color: #A6A69E; } .t--orange .svc__note { color: rgba(255,255,255,.85); }
        .svc__icon { width: 44px; height: 44px; margin-top: auto; padding-top: 24px; box-sizing: content-box; }
        .svc__icon path, .svc__icon circle, .svc__icon rect { fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }

        /* cases */
        .case__head { display: flex; justify-content: space-between; align-items: baseline; gap: 12px; }
        .case__name { font: 600 19px/1.15 var(--sans); letter-spacing: -.02em; }
        .case__what { font-size: 14px; color: var(--muted); margin-top: 4px; }
        .t--dark .case__what { color: #A6A69E; }
        .case__value { font: 600 clamp(36px, 3.4vw, 54px)/1 var(--sans); letter-spacing: -.045em; margin-top: 22px; font-variant-numeric: tabular-nums; }
        .case__label { font-size: 14px; color: var(--muted); margin-top: 6px; }
        .t--dark .case__label { color: #A6A69E; }
        .case__rows { margin-top: 16px; }
        .case__rows div { display: flex; justify-content: space-between; gap: 10px; padding: 7px 0; border-top: 1px solid var(--line); font-size: 13px; }
        .t--dark .case__rows div { border-color: #2C2C2A; }
        .case__rows dt { color: var(--muted); } .t--dark .case__rows dt { color: #A6A69E; }
        .case__rows dd { font: 500 13px/1.4 var(--mono); text-align: right; }
        .case__link { display: inline-flex; align-items: center; gap: 6px; min-height: 44px; margin-top: 8px; font-size: 14px; font-weight: 500; text-decoration: none; }
        .case__link:hover { color: var(--orange); }
        .compare { display: flex; align-items: flex-end; gap: 10px; height: 70px; margin-top: 14px; }
        .compare span { flex: 1; border-radius: 8px 8px 4px 4px; background: #2C2C2A; display: flex; align-items: flex-start; justify-content: center; font: 500 11px/1 var(--mono); padding-top: 6px; color: #A6A69E; }
        .compare span.now { background: var(--orange); color: #fff; }

        /* guarantee */
        .g-num { font: 600 clamp(96px, 13vw, 200px)/.85 var(--sans); letter-spacing: -.06em; }
        .g-tile { min-height: min(64vh, 560px); }
        .g-ring { width: 120px; height: 120px; margin-top: auto; }
        .g-ring circle { fill: none; stroke-width: 12; }
        .g-title { font: 600 clamp(26px, 2.6vw, 38px)/1.08 var(--sans); letter-spacing: -.03em; margin-top: 14px; }
        .g-body { color: var(--muted); margin-top: 14px; max-width: 48ch; }

        /* close */
        .c-title { font: 600 clamp(36px, 4.6vw, 68px)/1 var(--sans); letter-spacing: -.045em; margin-top: 14px; max-width: 16ch; }
        .c-title span { display: block; color: #8E8E86; }
        .c-sub { color: #B4B4AC; max-width: 50ch; margin-top: 18px; }
        .ps b { font-weight: 700; color: var(--orange); margin-right: 6px; }
        .ps p { font-size: 15px; color: var(--muted); }

        /* footer */
        .foot { padding: 0 0 40px; }
        .foot__h { font: 500 12px/1.3 var(--mono); text-transform: uppercase; letter-spacing: .06em; color: var(--muted); margin-bottom: 10px; }
        .foot nav a { display: block; padding: 5px 0; text-decoration: none; font-size: 14px; }
        .foot nav a:hover { color: var(--orange); }
        .foot__legal { display: flex; flex-wrap: wrap; gap: 6px 22px; font-size: 13px; color: var(--muted); align-items: center; }

        @media (max-width: 1100px) {
            .s3 { grid-column: span 6; } .s4 { grid-column: span 6; } .s5 { grid-column: span 6; } .s7 { grid-column: span 6; } .s8 { grid-column: span 12; }
        }
        @media (max-width: 899px) {
            .nav__links a.item { display: none; }
            .nav__links { padding: 0; border: 0; background: none; }
            .bento { grid-template-columns: minmax(0, 1fr); }
            .bento > * { grid-column: 1 / -1 !important; grid-row: auto !important; }
            .g-num { font-size: clamp(96px, 30vw, 160px); }
            .g-tile { min-height: 0; }
        }
        @media (max-width: 520px) {
            .hero__actions .btn { width: 100%; }
            .mark span { display: none; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; animation: none !important; }
            .js [data-enter] .t { opacity: 1; transform: none; }
        }
        /* ============ IBRIDO: neumorphism + minimalism sopra la griglia bento ============ */
        :root {
            --bg: #E8ECF1; --tile: #E8ECF1; --tile-2: #E8ECF1; --dark: #E8ECF1;
            --ink: #1F2430; --muted: #596173; --faint: #8A92A3; --line: transparent;
            --hi: #FFFFFF; --lo: #C3CAD5;
            --out: 10px 10px 24px var(--lo), -10px -10px 24px var(--hi);
            --out-s: 5px 5px 12px var(--lo), -5px -5px 12px var(--hi);
            --in: inset 6px 6px 14px var(--lo), inset -6px -6px 14px var(--hi);
            --in-s: inset 3px 3px 7px var(--lo), inset -3px -3px 7px var(--hi);
            --gap: clamp(16px, 1.7vw, 26px);
            --r: 30px;
            --sans: "Geist", system-ui, sans-serif;
        }
        body { background: var(--bg); color: var(--ink); }
        .t { border: 0; box-shadow: var(--out); padding: clamp(22px, 2.2vw, 34px); }
        .t--grey { box-shadow: var(--in); }
        .t--dark { color: var(--ink); box-shadow: var(--in); }
        .t--dark::before { content: ""; position: absolute; top: 18px; right: 18px; width: 8px; height: 8px; border-radius: 50%; background: var(--orange); box-shadow: 0 0 0 4px rgba(255,61,0,.14); }
        .t--orange { background: var(--bg); color: var(--ink); }
        .t--orange::after { content: ""; position: absolute; left: clamp(22px, 2.2vw, 34px); bottom: 0; width: 44px; height: 3px; border-radius: 3px 3px 0 0; background: var(--orange); }
        .t--orange .big, .t--orange .g-num, .t--orange .case__value { color: var(--orange); }
        a.t:hover { transform: none; box-shadow: 14px 14px 30px var(--lo), -14px -14px 30px var(--hi); }
        a.t:active { box-shadow: var(--in); }
        a.t--grey:hover, a.t--dark:hover { box-shadow: var(--out-s); }

        .k, .t--dark .k, .t--orange .k { color: var(--muted); font-weight: 400; letter-spacing: .08em; }
        .cap, .t--dark .cap, .t--orange .cap,
        .svc__note, .t--dark .svc__note, .t--orange .svc__note,
        .case__what, .t--dark .case__what, .case__label, .t--dark .case__label,
        .case__rows dt, .t--dark .case__rows dt { color: var(--muted); }
        .case__rows div, .t--dark .case__rows div { border-top: 1px solid rgba(89,97,115,.16); }

        /* type: light, airy */
        .hero__title { font-weight: 300; letter-spacing: -.05em; }
        .hero__title span { color: var(--faint); }
        .big { font-weight: 300; letter-spacing: -.045em; }
        .sec__title { font-weight: 400; letter-spacing: -.035em; }
        .sec__title span, .t--dark .sec__title span { color: var(--faint); }
        .svc__title { font-weight: 400; }
        .case__name { font-weight: 500; }
        .case__value { font-weight: 300; }
        .g-num { font-weight: 200; color: var(--orange); }
        .g-title { font-weight: 400; }
        .c-title { font-weight: 300; }
        .c-title span { color: var(--faint); }
        .c-sub { color: var(--muted); }
        .pain-t strong { font-weight: 500; color: var(--ink); }

        /* controls */
        .btn { box-shadow: 6px 6px 14px rgba(255,61,0,.28), -6px -6px 14px var(--hi); }
        .btn:hover { background: #F23A00; }
        .btn:active { transform: none; box-shadow: inset 3px 3px 8px rgba(0,0,0,.22); }
        .btn--ghost { background: var(--bg); color: var(--ink); box-shadow: var(--out-s); }
        .btn--ghost:hover { background: var(--bg); box-shadow: 7px 7px 16px var(--lo), -7px -7px 16px var(--hi); }
        .btn--ghost:active { box-shadow: var(--in-s); }
        .arrow, .t--dark .arrow, .t--orange .arrow { background: var(--bg); box-shadow: var(--out-s); color: var(--ink); }
        a.t:hover .arrow { transform: none; background: var(--orange); color: #fff; box-shadow: none; }
        .pain-t .letter { background: var(--bg); box-shadow: var(--out-s); font-weight: 500; }
        .t--dark .letter { background: var(--bg); color: var(--orange); box-shadow: var(--out-s); }

        /* data bits */
        .spark path.l { stroke: var(--orange); stroke-width: 2; }
        .spark path.a { fill: rgba(255,61,0,.10); }
        .bar, .t--dark .bar { background: var(--bg); box-shadow: var(--in-s); height: 12px; }
        .compare span { background: var(--bg); box-shadow: var(--out-s); color: var(--muted); }
        .compare span.now { background: var(--orange); color: #fff; box-shadow: 4px 4px 10px rgba(255,61,0,.3); }

        /* nav */
        .nav { background: rgba(232,236,241,.82); }
        .mark b i { background: var(--ink); }
        .nav__links { background: var(--bg); border: 0; box-shadow: var(--out-s); padding: 5px; }
        .nav__links a.item { color: var(--muted); }
        .nav__links a.item:hover { background: var(--bg); color: var(--ink); box-shadow: var(--in-s); }

        .ps p { color: var(--muted); }
        .ps b { color: var(--orange); font-weight: 500; }
        .foot nav a { color: var(--muted); min-height: 32px; display: flex; align-items: center; }
        .foot nav a:hover { color: var(--ink); }
        @media (max-width: 899px) { .nav__links { box-shadow: none; padding: 0; background: none; } }
        .mark, .foot__legal a { min-height: 44px; display: inline-flex; align-items: center; }
    </style>
    <script>document.documentElement.classList.add('js');</script>
</head>
<body>
<a class="skip" href="#contenuto">Vai al contenuto</a>

<header class="nav">
    <div class="wrap nav__bar">
        <a class="mark" href="{{ route('home') }}" aria-label="Produce a Value, home"><b aria-hidden="true"><i></i><i></i><i></i><i></i></b><span>Produce a Value</span></a>
        <nav class="nav__links" aria-label="Principale">
            <a class="item" href="{{ route('servizi') }}">Servizi</a>
            <a class="item" href="{{ route('risultati') }}">Risultati</a>
            <a class="item" href="{{ route('garanzia') }}">Garanzia</a>
            <a class="btn" href="{{ route('audit') }}">Audit gratuito</a>
        </nav>
    </div>
</header>

<main id="contenuto">

    <section class="hero" data-enter>
        <div class="wrap bento">
            <div class="t s8 r2 h-main" style="--i:0">
                <div>
                    <p class="k">Performance marketing per e-commerce e lead generation</p>
                    <h1 class="hero__title">+25% di ROAS in 90&nbsp;giorni. <span>O ti ridiamo la fee.</span></h1>
                </div>
                <div>
                    <p class="hero__sub">Gestiamo Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è salito almeno del 25%, rimborsiamo tutto il costo agenzia. Scritto nel contratto.</p>
                    <div class="hero__actions">
                        <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
                        <a class="btn btn--ghost" href="{{ route('risultati') }}">Guarda i risultati</a>
                    </div>
                </div>
            </div>
            <div class="t t--orange s4" style="--i:1">
                <p class="k">Concord Supply · primi 6 mesi</p>
                <p class="big push" style="margin-top:18px">$870.740</p>
                <p class="cap">di revenue</p>
                <svg class="spark" viewBox="0 0 200 64" preserveAspectRatio="none" aria-hidden="true"><path class="a" d="M0 60 C40 56 60 50 90 40 S150 18 200 6 V64 H0Z"/><path class="l" d="M0 60 C40 56 60 50 90 40 S150 18 200 6"/></svg>
            </div>
            <div class="t s2 t--grey" style="--i:2; grid-column: span 2">
                <p class="k">ROAS globale</p>
                <p class="big push">37</p>
            </div>
            <div class="t t--dark s2" style="--i:3; grid-column: span 2">
                <p class="k">Utile netto</p>
                <p class="big push">55%</p>
                <div class="bar" aria-hidden="true"><i style="--w:55%"></i></div>
            </div>
            <div class="t s4" style="--i:4">
                <p class="k">Ordine medio</p>
                <p class="big push" style="margin-top:12px">oltre $2.950</p>
            </div>
            <div class="t s4 t--grey" style="--i:5">
                <p class="k">Previsione primo anno</p>
                <p class="big push" style="margin-top:12px">$1,7 mln</p>
            </div>
            <div class="t s4" style="--i:6; justify-content:center">
                <p class="k">Brand reale · numeri pubblicabili · nessun NDA</p>
            </div>
        </div>
    </section>

    <section class="sec--pain">
        <div class="wrap bento">
            <div class="t s5 r2 t--grey" style="justify-content:space-between; gap:24px">
                <p class="k">Il problema</p>
                <h2 class="sec__title" style="font-size:clamp(32px,3.6vw,56px)">Il tuo budget pubblicitario sta pagando <span>gli errori di qualcun altro.</span></h2>
            </div>
            <div class="t s4 pain-t"><span class="letter">A</span><p>Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.</p></div>
            <div class="t s3 pain-t"><span class="letter">B</span><p>Le creatività girano da mesi. Il CPM sale, il CTR scende, e la risposta è sempre «alziamo il budget».</p></div>
            <div class="t s3 pain-t"><span class="letter">C</span><p>Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.</p></div>
            <div class="t s4 pain-t"><span class="letter">D</span><p>Ogni tentativo di scalare finisce con il costo per acquisto raddoppiato.</p></div>
            <div class="t t--dark s12 pain-t" style="flex-direction:row; align-items:center; gap:18px"><span class="letter" style="flex:none">E</span><p style="margin:0">Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi. <strong>Questo è il punto che abbiamo eliminato.</strong></p></div>
        </div>
    </section>

    <section class="sec--paths">
        <div class="wrap bento">
            <div class="t s4 t--grey">
                <p class="k">Servizi</p>
                <h2 class="sec__title" style="margin-top:14px">Scegli il tuo caso. <span>Ognuno ha la sua garanzia.</span></h2>
            </div>
            @php
                $tones = ['t--orange', 't--dark', ''];
                $spans = ['s8', 's6', 's6'];
                $icons = [
                    '<path d="M4 6h3l3 11h9l2-8H8"/><circle cx="10" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/>',
                    '<path d="M5 5h14v10H9l-4 4z"/><path d="M9 10h6"/>',
                    '<rect x="4" y="4" width="16" height="16" rx="3"/><path d="M8 12h8M12 8v8"/>',
                ];
                $i = 0;
            @endphp
            @foreach ($mk as $slug => $s)
                <a class="t {{ $tones[$i] }} {{ $spans[$i] }}" href="{{ route('servizi.show', $slug) }}">
                    <span class="arrow" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span>
                    <span class="k">{{ $s['nav'] }}</span>
                    <span class="svc__title">{{ strip_tags($s['title']) }}</span>
                    <span class="svc__note">{{ $s['nav_note'] }}</span>
                    <svg class="svc__icon" viewBox="0 0 24 24" aria-hidden="true">{!! $icons[$i] !!}</svg>
                </a>
                @php $i++; @endphp
            @endforeach
            <a class="t t--grey s12" href="{{ route('servizi') }}" style="flex-direction:row; flex-wrap:wrap; align-items:center; gap:10px 28px; padding-right:80px">
                <span class="arrow" aria-hidden="true" style="top:50%; translate:0 -50%"><svg viewBox="0 0 24 24"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span>
                <span class="k">Sviluppo su misura</span>
                <span style="font:600 clamp(18px,1.6vw,22px)/1.25 var(--sans); letter-spacing:-.02em">Funnel custom, ticketing per eventi, e-commerce Shopify o 100% custom.</span>
                <span class="cap" style="margin:0">Vedi tutti i servizi</span>
            </a>
        </div>
    </section>

    <section class="sec--cases">
        <div class="wrap bento">
            <div class="t s12 t--grey" style="flex-direction:row; flex-wrap:wrap; justify-content:space-between; align-items:flex-end; gap:16px 40px">
                <div>
                    <p class="k">Risultati</p>
                    <h2 class="sec__title" style="margin-top:12px">Risultati con nome, cognome e sito.</h2>
                </div>
                <p style="color:var(--muted); max-width:42ch">Niente «+300%» senza contesto: brand, periodo, cifra. Apri i siti e controlla.</p>
            </div>
            @php
                $cs = array_values($cases);
                $cspan = ['s7', 's5', 's5', 's7'];
                $ctone = ['', 't--grey', '', 't--dark'];
            @endphp
            @foreach ($cs as $n => $case)
                <article class="t {{ $cspan[$n] }} {{ $ctone[$n] }}">
                    <header class="case__head">
                        <h3 class="case__name">{{ $case['name'] }}</h3>
                        <span class="k" style="text-align:right">{{ $case['service'] }}</span>
                    </header>
                    <p class="case__what">{{ $case['what'] }}</p>
                    <p class="case__value">{{ $case['headline']['value'] }}</p>
                    <p class="case__label">{{ $case['headline']['label'] }}</p>
                    @if ($n === 3)
                        <div class="compare" aria-hidden="true"><span style="height:max(20%, 24px)">66</span><span class="now" style="height:100%">336</span></div>
                    @endif
                    <dl class="case__rows">
                        @foreach (array_slice($case['rows'], 0, 3) as [$k, $v])
                            <div><dt>{{ $k }}</dt><dd>{{ $v }}</dd></div>
                        @endforeach
                    </dl>
                    <a class="case__link" href="{{ $case['url'] }}" target="_blank" rel="noopener">{{ $case['domain'] }} ↗</a>
                </article>
            @endforeach
            <a class="t t--orange s12" href="{{ route('risultati') }}" style="flex-direction:row; align-items:center; justify-content:space-between; min-height:76px">
                <span style="font:600 18px/1.2 var(--sans)">Leggi i casi completi</span>
                <span class="arrow" aria-hidden="true" style="position:static"><svg viewBox="0 0 24 24"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span>
            </a>
        </div>
    </section>

    <section class="sec--guarantee">
        <div class="wrap bento">
            <div class="t t--orange s7 r2 g-tile" style="justify-content:space-between; gap:24px">
                <p class="k">Garanzia</p>
                <p class="g-num" aria-hidden="true">+25%</p>
                <p style="font:500 18px/1.3 var(--sans)">o la fee torna a te</p>
            </div>
            <div class="t s5">
                <h2 class="g-title" style="margin-top:0">Se non portiamo il +25%, la fee te la ridiamo.</h2>
                <p class="g-body">Per gli e-commerce, rimborso totale dopo 90 giorni. Per la lead generation, lavoriamo gratis finché non ci arriviamo. Le condizioni le trovi scritte prima di firmare, non dopo.</p>
            </div>
            <div class="t t--dark s3">
                <p class="k">E-commerce</p>
                <p class="big push" style="margin-top:14px">90 giorni</p>
                <p class="cap">o rimborso totale</p>
            </div>
            <a class="t t--grey s2" href="{{ route('garanzia') }}" style="grid-column: span 2; justify-content:flex-end; min-height:140px">
                <span class="arrow" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span>
                <span style="font-weight:600">Leggi la garanzia</span>
            </a>
        </div>
    </section>

    <section class="sec--close">
        <div class="wrap bento">
            <div class="t t--dark s8 r2" style="justify-content:space-between; gap:28px; padding:clamp(28px,3vw,48px)">
                <p class="k">Audit gratuito</p>
                <div>
                    <h2 class="c-title">Almeno 10 errori nel tuo account. <span>Trovati prima della call, gratis.</span></h2>
                    <p class="c-sub">Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget. Valore 340 €, per te zero.</p>
                </div>
                <p><a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a></p>
            </div>
            <div class="t t--orange s4">
                <p class="k">Errori trovati</p>
                <p class="big push" style="margin-top:14px">almeno 10</p>
                <p class="cap">prima della call</p>
            </div>
            <div class="t s4 t--grey">
                <p class="k">Valore</p>
                <p class="big push" style="margin-top:14px">340 €</p>
                <p class="cap">per te zero</p>
            </div>
            <div class="t s12 ps">
                <p><b>P.S.</b>Riassunto per chi è arrivato qui scorrendo: ti mostriamo almeno 10 errori gratis. Se poi lavoriamo insieme e il ROAS non sale del 25% in 90 giorni, la fee te la ridiamo. L’unico modo per perderci è continuare a pagare chi non garantisce niente.</p>
            </div>
        </div>
    </section>

</main>

<footer class="foot">
    <div class="wrap bento">
        <div class="t s3 t--dark">
            <a class="mark" href="{{ route('home') }}"><b aria-hidden="true"><i></i><i></i><i></i><i></i></b><span>Produce a Value</span></a>
        </div>
        <nav class="t s3" aria-label="Marketing con garanzia">
            <p class="foot__h">Marketing con garanzia</p>
            @foreach ($services as $slug => $s)
                @continue($s['group'] !== 'marketing')
                <a href="{{ route('servizi.show', $slug) }}">{{ $s['nav'] }}</a>
            @endforeach
        </nav>
        <nav class="t s3" aria-label="Sviluppo su misura">
            <p class="foot__h">Sviluppo su misura</p>
            @foreach ($services as $slug => $s)
                @continue($s['group'] !== 'sviluppo')
                <a href="{{ route('servizi.show', $slug) }}">{{ $s['nav'] }}</a>
            @endforeach
        </nav>
        <nav class="t s3" aria-label="Agenzia">
            <p class="foot__h">Agenzia</p>
            <a href="{{ route('risultati') }}">Risultati</a>
            <a href="{{ route('garanzia') }}">Garanzia</a>
            <a href="{{ route('audit') }}">Audit gratuito</a>
            <a href="{{ route('preventivo') }}">Preventivo sviluppo</a>
        </nav>
        <div class="t s12 t--grey foot__legal" style="flex-direction:row">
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
