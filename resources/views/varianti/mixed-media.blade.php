{{--
    Variante estetica: MIXED MEDIA.
    Stessi contenuti della home (config/pav.php), solo lo stile cambia.
    Collage da poster: blocchi di colore piatti, fotocopia con retinatura halftone (CSS), pennellate SVG,
    scotch, cucitura a punti, segni a pastello. Tipografia mescolata: Playfair (giornale),
    Anton (grottesco grosso), Special Elite (macchina da scrivere), Reenie Beanie (mano).
    Arancio #FF3D00 dominante con blu cobalto e nero. Niente foto.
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
    <title>Mixed Media — Produce a Value</title>
    <meta name="theme-color" content="#F2EEE6">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Anton&family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=Special+Elite&family=Reenie+Beanie&family=Inter:wght@400;500;700&display=swap">
    <style>
        html, body { overflow-x: clip; }
        :root {
            --paper: #F2EEE6;
            --white: #FFFFFF;
            --ink: #121212;
            --orange: #FF3D00;
            --blue: #1B3BD1;
            --sky: #9EC5FF;
            --grey: #CFCAC0;
            --pad: clamp(16px, 4vw, 56px);
            --max: 1280px;
            --news: "Playfair Display", Georgia, serif;
            --bold: "Anton", Impact, sans-serif;
            --type: "Special Elite", "Courier New", monospace;
            --hand: "Reenie Beanie", cursive;
            --sans: "Inter", system-ui, sans-serif;
            --cut: polygon(1% 0, 99% 2%, 100% 97%, 2% 100%);
            --cut2: polygon(0 3%, 97% 0, 100% 100%, 3% 96%);
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body {
            margin: 0; color: var(--ink); font: 400 17px/1.55 var(--sans); -webkit-font-smoothing: antialiased; overflow-x: hidden;
            background-color: var(--paper);
            background-image: radial-gradient(rgba(0,0,0,.05) 1px, transparent 1.3px);
            background-size: 5px 5px;
        }
        a { color: inherit; }
        h1, h2, h3, p, ol, ul, dl, dd { margin: 0; padding: 0; }
        ol, ul { list-style: none; }
        :focus-visible { outline: 3px solid var(--blue); outline-offset: 3px; }
        .skip { position: absolute; left: var(--pad); top: -60px; background: var(--ink); color: #fff; padding: 10px 14px; z-index: 100; }
        .skip:focus { top: 12px; }
        .wrap { width: 100%; max-width: calc(var(--max) + var(--pad) * 2); margin: 0 auto; padding: 0 var(--pad); }

        /* media */
        .cut { clip-path: var(--cut); }
        .cut2 { clip-path: var(--cut2); }
        .copy { position: relative; background: var(--white); color: var(--ink); }
        .halftone { background-color: var(--c, var(--orange)); background-image: radial-gradient(rgba(0,0,0,.28) 30%, transparent 32%); background-size: 9px 9px; }
        .halftone-blue { background-color: var(--blue); background-image: radial-gradient(rgba(255,255,255,.22) 28%, transparent 30%); background-size: 8px 8px; color: #fff; }
        .xerox { background-color: var(--grey); background-image: repeating-linear-gradient(0deg, rgba(0,0,0,.05) 0 1px, transparent 1px 3px), radial-gradient(rgba(0,0,0,.18) 1px, transparent 1.4px); background-size: 100% 3px, 4px 4px; }
        .scotch { position: absolute; width: 104px; height: 28px; background: rgba(255,255,255,.55); border: 1px solid rgba(0,0,0,.06); backdrop-filter: blur(1px); z-index: 3; }
        .scotch--tl { top: -11px; left: 10%; transform: rotate(-6deg); }
        .scotch--tr { top: -11px; right: 12%; transform: rotate(5deg); }
        .stitch { position: absolute; inset: 10px; border: 2px dashed rgba(0,0,0,.35); pointer-events: none; }
        .stitch--light { border-color: rgba(255,255,255,.55); }
        .brush { position: absolute; pointer-events: none; z-index: 0; }
        .typed { font-family: var(--type); }
        .hand { font-family: var(--hand); font-size: 1.6em; line-height: .8; }
        .label { display: inline-block; font: 400 15px/1 var(--type); padding: 8px 10px 6px; background: var(--ink); color: var(--white); }

        /* buttons and links */
        .btn { position: relative; display: inline-flex; align-items: center; gap: 14px; min-height: 58px; padding: 0 28px; background: var(--orange); color: var(--white); text-decoration: none; font: 400 22px/1 var(--bold); letter-spacing: .04em; text-transform: uppercase; clip-path: polygon(0 4%, 100% 0, 98% 100%, 2% 96%); transition: background .2s, transform .2s; }
        .btn::after { content: ""; position: absolute; inset: 6px; border: 2px dashed rgba(255,255,255,.6); pointer-events: none; }
        .btn:hover { background: var(--blue); transform: rotate(-1deg); }
        .btn:active { transform: scale(.97); }
        .btn svg { width: 22px; height: 22px; fill: none; stroke: currentColor; stroke-width: 2.4; }
        .btn--ink { background: var(--ink); }
        .btn--ink:hover { background: var(--orange); }
        .link { display: inline-flex; align-items: center; min-height: 44px; font: 400 18px/1 var(--type); text-decoration: none; background: linear-gradient(var(--orange), var(--orange)) 0 calc(100% - 9px) / 100% 3px no-repeat; transition: background-size .25s, color .25s; }
        .link:hover { background-size: 100% 100%; color: var(--white); }

        /* nav */
        .nav { position: sticky; top: 0; z-index: 50; background: var(--paper); border-bottom: 3px solid var(--ink); }
        .nav__bar { display: flex; align-items: center; justify-content: space-between; height: 72px; gap: 16px; }
        .mark { display: inline-flex; align-items: center; min-height: 44px; gap: 0; text-decoration: none; }
        .mark b { font: 400 26px/1 var(--bold); background: var(--orange); color: #fff; padding: 6px 8px 4px; }
        .mark i { font: italic 700 22px/1 var(--news); padding: 0 8px; }
        .mark em { font: 400 32px/1 var(--hand); font-style: normal; color: var(--blue); }
        .nav__links { display: flex; align-items: center; gap: 26px; }
        .nav__links .link { font-size: 17px; background-size: 0 3px; }
        .nav__links .link:hover { background-size: 100% 3px; color: var(--ink); }
        .nav .btn { min-height: 46px; font-size: 17px; padding: 0 18px; }

        /* sections */
        main > section { position: relative; padding: clamp(80px, 12vh, 130px) 0; overflow: hidden; }
        @media (min-width: 900px) and (min-height: 700px) {
            main > section { min-height: 100svh; display: flex; align-items: center; }
            main > section.hero { min-height: calc(100svh - 75px); padding: clamp(28px, 4.5vh, 52px) 0; }
        }
        .sec__title { font: 900 clamp(38px, 4.4vw, 66px)/1.02 var(--news); max-width: 17ch; margin-top: 18px; position: relative; z-index: 1; }
        .sec__title .big { font: 400 1.15em/.95 var(--bold); text-transform: uppercase; color: var(--orange); letter-spacing: .01em; }
        .sec__title .hand { color: var(--blue); font-weight: 400; }

        /* hero: poster collage */
        .hero__grid { display: grid; grid-template-columns: minmax(0, 1.3fr) minmax(0, 1fr); gap: clamp(28px, 4vw, 64px); align-items: center; }
        .hero__copy { position: relative; }
        .hero__title { position: relative; z-index: 1; margin: 18px 0 0; }
        .hero__title .l1 { display: inline-block; font: 400 clamp(64px, min(8vw, 12.5vh), 132px)/.88 var(--bold); text-transform: uppercase; background: var(--orange); color: var(--white); padding: .04em .1em 0; clip-path: var(--cut); }
        .hero__title .l2 { display: block; font: 900 clamp(40px, min(4.6vw, 7.4vh), 74px)/1 var(--news); margin-top: .12em; }
        .hero__title .l3 { display: inline-block; font: 400 clamp(54px, min(5.6vw, 9vh), 92px)/.8 var(--hand); color: var(--blue); transform: rotate(-3deg); margin-top: .1em; }
        .hero__brush { left: -30px; top: 40%; width: 70%; height: 120px; color: var(--sky); opacity: .85; }
        .hero__sub { position: relative; max-width: 50ch; margin-top: 18px; padding: 16px 18px; font-family: var(--type); font-size: clamp(15px, 1.1vw, 17px); line-height: 1.55; }
        .hero__actions { display: flex; flex-wrap: wrap; align-items: center; gap: 18px 28px; margin-top: 22px; }

        .clip { position: relative; padding: 30px 28px 24px; transform: rotate(1.4deg); }
        .clip__head { display: flex; justify-content: space-between; font: 400 13px/1.3 var(--type); text-transform: uppercase; border-bottom: 2px solid currentColor; padding-bottom: 10px; }
        .clip__num { display: block; font: 400 clamp(48px, 5vw, 78px)/1 var(--bold); margin-top: 14px; letter-spacing: .01em; }
        .clip__unit { font: 400 30px/1 var(--hand); }
        .clip dl { margin-top: 12px; position: relative; }
        .clip dl div { display: flex; justify-content: space-between; gap: 12px; padding: 7px 0; border-top: 1px solid rgba(255,255,255,.4); font-size: 15px; }
        .clip dd { font-family: var(--type); }
        .clip__foot { margin-top: 10px; font: 400 12px/1.4 var(--type); text-transform: uppercase; opacity: .85; }
        .hero__side { position: relative; }
        .hero__side .xerox { position: absolute; inset: 18px -14px -18px 22px; transform: rotate(-3deg); z-index: -1; }
        .circle-mark { position: absolute; right: -16px; top: -46px; width: 132px; color: var(--orange); z-index: 4; font: 400 30px/1 var(--hand); text-align: center; transform: rotate(10deg); }
        .circle-mark svg { position: absolute; inset: -14px -10px; width: calc(100% + 20px); height: calc(100% + 28px); }
        .circle-mark path { fill: none; stroke: currentColor; stroke-width: 3; stroke-linecap: round; }

        .js [data-enter] .hero__copy > *, .js [data-enter] .hero__side { opacity: 0; }
        .js .is-in[data-enter] .hero__copy > * { animation: paste .55s cubic-bezier(.2,.9,.3,1.2) both; }
        .js .is-in[data-enter] .hero__copy > *:nth-child(2) { animation-delay: .08s; }
        .js .is-in[data-enter] .hero__copy > *:nth-child(3) { animation-delay: .16s; }
        .js .is-in[data-enter] .hero__copy > *:nth-child(4) { animation-delay: .24s; }
        .js .is-in[data-enter] .hero__copy > *:nth-child(5) { animation-delay: .32s; }
        .js .is-in[data-enter] .hero__side { animation: paste .6s .3s cubic-bezier(.2,.9,.3,1.2) both; }
        @keyframes paste { from { opacity: 0; transform: translate(-10px, 10px) rotate(-2deg); } to { opacity: 1; transform: none; } }

        /* pain: torn strips of mixed media */
        .pain { display: grid; grid-template-columns: minmax(0, .9fr) minmax(0, 1.3fr); gap: clamp(28px, 4vw, 64px); align-items: start; position: relative; }
        .pain__brush { right: -60px; top: -40px; width: 360px; height: 360px; color: var(--orange); opacity: .14; }
        .strips { display: grid; gap: 14px; position: relative; z-index: 1; }
        .strip { position: relative; display: grid; grid-template-columns: 68px 1fr; align-items: center; gap: 16px; padding: 14px 22px 14px 14px; font-size: clamp(15px, 1.2vw, 17px); transition: transform .2s; }
        .strip:hover { transform: translateX(6px) rotate(-.4deg); }
        .strip:nth-child(odd) { clip-path: var(--cut); } .strip:nth-child(even) { clip-path: var(--cut2); margin-left: 4%; }
        .strip__n { display: grid; place-items: center; width: 56px; height: 56px; font: 400 32px/1 var(--bold); color: #fff; background: var(--ink); border-radius: 50%; }
        .strip--a { background: var(--white); } .strip--b { background: var(--sky); } .strip--c { background: var(--white); font-family: var(--type); } .strip--d { background: #FFB199; }
        .strip--e { color: #fff; }
        .strip--e .strip__n { background: var(--orange); }
        .strip--e strong { font: 400 1.5em/1 var(--hand); color: #FFE14D; display: inline-block; }

        /* services */
        .boards { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 26px; margin-top: 48px; }
        .board { position: relative; display: flex; flex-direction: column; min-height: 330px; padding: 32px 28px 26px; text-decoration: none; transition: transform .2s; }
        .board:hover { transform: translateY(-6px) rotate(-.6deg); }
        .board__for { font: 400 15px/1 var(--type); text-transform: uppercase; }
        .board__title { font: 400 clamp(30px, 2.8vw, 42px)/.98 var(--bold); text-transform: uppercase; margin-top: 18px; letter-spacing: .01em; }
        .board__note { font: 400 30px/.9 var(--hand); margin-top: 14px; }
        .board__go { margin-top: auto; padding-top: 20px; font: 900 18px/1 var(--news); font-style: italic; display: flex; justify-content: space-between; align-items: center; }
        .board__go svg { width: 44px; height: 44px; padding: 11px; background: var(--ink); color: #fff; border-radius: 50%; fill: none; stroke: currentColor; stroke-width: 2.4; transition: transform .2s; }
        .board:hover .board__go svg { transform: rotate(-35deg); }
        .board--1 { background: var(--orange); color: #fff; clip-path: var(--cut); }
        .board--2 { clip-path: var(--cut2); }
        .board--3 { background: var(--white); clip-path: var(--cut); }
        .board--3 .board__note { color: var(--blue); }
        .dev { position: relative; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px 28px; margin-top: 34px; padding: 22px 28px; text-decoration: none; }
        .dev__v { font: 700 italic 22px/1.2 var(--news); flex: 1; min-width: 240px; }

        /* cases */
        .cases { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 36px; margin-top: 50px; }
        .case { position: relative; padding: 32px 28px 24px; min-width: 0; overflow-wrap: anywhere; }
        .case:nth-child(1) { background: var(--white); clip-path: var(--cut); }
        .case:nth-child(2) { clip-path: var(--cut2); }
        .case:nth-child(3) { background: var(--sky); clip-path: var(--cut2); }
        .case:nth-child(4) { clip-path: var(--cut); }
        .case__head { display: flex; justify-content: space-between; align-items: start; gap: 12px; }
        .case__name { font: 900 26px/1.05 var(--news); }
        .case__svc { font: 400 12px/1.3 var(--type); text-transform: uppercase; background: var(--ink); color: #fff; padding: 5px 8px; white-space: nowrap; }
        .case__what { font-family: var(--type); font-size: 14px; margin-top: 8px; }
        .case__value { display: block; font: 400 clamp(52px, 5.4vw, 82px)/1 var(--bold); color: var(--orange); margin-top: 16px; letter-spacing: .01em; }
        .case:nth-child(4) .case__value { color: #FFE14D; }
        .case__label { display: block; font: 400 26px/.95 var(--hand); margin-top: 6px; }
        .case__rows { margin-top: 14px; }
        .case__rows div { display: flex; justify-content: space-between; gap: 12px; padding: 7px 0; border-top: 1px solid currentColor; font-size: 14px; }
        .case__rows dd { font-family: var(--type); text-align: right; }
        .case .link { margin-top: 8px; font-size: 16px; }
        .case:nth-child(4) .link:hover { color: var(--ink); background-image: linear-gradient(#FFE14D, #FFE14D); }

        /* guarantee */
        .sec--guarantee { background: var(--ink); color: #fff; }
        .guar { display: grid; grid-template-columns: minmax(0, 1.1fr) minmax(0, 1fr); gap: clamp(28px, 5vw, 72px); align-items: center; }
        .guar__poster { position: relative; justify-self: center; width: min(100%, 520px); aspect-ratio: 1 / 1.05; }
        .guar__poster .halftone { position: absolute; inset: 0; clip-path: polygon(3% 0, 100% 4%, 96% 100%, 0 95%); }
        .guar__poster .xerox { position: absolute; left: 9%; top: 58%; width: 78%; height: 24%; transform: rotate(-4deg); }
        .guar__big { position: absolute; left: 7%; top: 12%; font: 400 clamp(96px, 11vw, 168px)/.8 var(--bold); color: var(--white); letter-spacing: .01em; }
        .guar__small { position: absolute; left: 14%; right: 16%; top: 63%; font: 400 clamp(30px, 2.8vw, 42px)/.9 var(--hand); color: var(--ink); transform: rotate(-4deg); }
        .guar .sec__title { color: #fff; }
        .guar .sec__title .hand { color: var(--sky); }
        .guar__body { font-family: var(--type); margin: 20px 0 28px; max-width: 46ch; color: rgba(255,255,255,.88); }

        /* close */
        .close { text-align: center; display: flex; flex-direction: column; align-items: center; position: relative; }
        .close__title { position: relative; z-index: 1; margin: 18px auto 0; max-width: min(100%, 980px); }
        .close__title .l1 { display: block; font: 400 clamp(52px, 7vw, 116px)/.9 var(--bold); text-transform: uppercase; }
        .close__title .l2 { display: inline-block; font: 400 clamp(46px, 5vw, 84px)/.85 var(--hand); color: var(--blue); transform: rotate(-2deg); margin-top: .1em; }
        .close__brush { left: 50%; top: 18%; width: 80%; height: 180px; transform: translateX(-50%); color: var(--orange); opacity: .25; }
        .close__sub { position: relative; z-index: 1; max-width: 52ch; margin: 22px auto 32px; font-family: var(--type); }
        .ps { position: relative; margin-top: 56px; max-width: 680px; text-align: left; padding: 26px 28px 24px; font-size: 16px; transform: rotate(-1deg); }
        .ps b { font: 400 30px/1 var(--hand); color: var(--orange); margin-right: 6px; }

        /* footer */
        .foot { background: var(--orange); color: #fff; padding: 56px 0 72px; }
        .foot__cols { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 28px; }
        .foot__h { font: 400 15px/1 var(--type); text-transform: uppercase; margin-bottom: 12px; color: var(--ink); }
        .foot nav a { display: flex; align-items: center; min-height: 44px; padding: 0; text-decoration: none; font-size: 15px; }
        .foot nav a:hover { text-decoration: underline wavy; }
        .foot .mark b { background: var(--ink); } .foot .mark em { color: var(--white); }
        .foot__word { font: 400 clamp(56px, 11vw, 170px)/.85 var(--bold); text-transform: uppercase; color: var(--ink); margin: 44px 0 22px; white-space: nowrap; }
        .foot__legal { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 22px; font: 400 13px/1.5 var(--type); }
        .foot__legal a { display: inline-flex; align-items: center; min-height: 44px; }

        @media (max-width: 1080px) {
            .boards { grid-template-columns: minmax(0, 1fr); max-width: 640px; }
            .board { min-height: 0; }
        }
        @media (max-width: 899px) {
            main > section.hero { padding-top: 44px; }
            .nav__links .link { display: none; }
            .hero__grid, .pain, .guar, .cases { grid-template-columns: minmax(0, 1fr); }
            .hero__side { margin: 56px 10px 30px; }
            .circle-mark { right: 0; width: 110px; font-size: 26px; }
            .strip:nth-child(even) { margin-left: 0; }
            .hero__brush { left: 0; width: 90%; }
            .pain__brush { right: 0; width: 220px; height: 220px; }
            .close__brush { width: 100%; }
            .foot__cols { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 520px) {
            .mark b { font-size: 22px; } .mark i { font-size: 18px; padding: 0 6px; } .mark em { font-size: 26px; }
            .nav .btn { padding: 0 12px; font-size: 15px; }
            .hero__actions .btn, .close .btn { width: 100%; justify-content: center; }
            .strip { grid-template-columns: 46px 1fr; gap: 12px; }
            .strip__n { width: 42px; height: 42px; font-size: 24px; }
            .case { padding: 28px 18px 22px; }
            .case__head { flex-direction: column; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .js [data-enter] .hero__copy > *, .js [data-enter] .hero__side { opacity: 1; }
        }
    </style>
    <script>document.documentElement.classList.add('js');</script>
</head>
<body>
<a class="skip" href="#contenuto">Vai al contenuto</a>

<header class="nav">
    <div class="wrap nav__bar">
        <a class="mark" href="{{ route('home') }}" aria-label="Produce a Value, home"><b>PRODUCE</b><i>a</i><em>Value</em></a>
        <nav class="nav__links" aria-label="Principale">
            <a class="link" href="{{ route('servizi') }}">Servizi</a>
            <a class="link" href="{{ route('risultati') }}">Risultati</a>
            <a class="link" href="{{ route('garanzia') }}">Garanzia</a>
            <a class="btn" href="{{ route('audit') }}">Audit gratuito</a>
        </nav>
    </div>
</header>

<main id="contenuto">

    <section class="hero" data-enter>
        <div class="wrap hero__grid">
            <div class="hero__copy">
                <svg class="brush hero__brush" viewBox="0 0 600 120" preserveAspectRatio="none" aria-hidden="true"><path fill="currentColor" d="M8 62C60 20 170 8 300 14s230 10 290 30c8 3 6 14-2 14-70-4-150 4-230 14S90 110 20 98C4 95 0 70 8 62z"/></svg>
                <p class="label">Performance marketing per e-commerce e lead generation</p>
                <h1 class="hero__title"><span class="l1">+25% di ROAS</span> <span class="l2">in 90 giorni.</span> <span class="l3">O ti ridiamo la fee.</span></h1>
                <p class="hero__sub copy cut2"><span class="scotch scotch--tr" aria-hidden="true"></span>Gestiamo Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è salito almeno del 25%, rimborsiamo tutto il costo agenzia. Scritto nel contratto.</p>
                <div class="hero__actions">
                    <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
                    <a class="link" href="{{ route('risultati') }}">Guarda i risultati</a>
                </div>
            </div>

            <div class="hero__side">
                <div class="xerox" aria-hidden="true"></div>
                <p class="circle-mark" aria-hidden="true">no NDA!<svg viewBox="0 0 140 70" preserveAspectRatio="none"><path d="M24 10C70-2 130 6 136 32c6 26-50 38-96 34C8 63 0 44 6 30 12 16 46 6 90 8"/></svg></p>
                <aside class="clip halftone-blue cut" aria-label="Risultati Concord Supply, primi 6 mesi">
                    <span class="stitch stitch--light" aria-hidden="true"></span>
                    <div class="clip__head"><span>Concord Supply</span><span>Primi 6 mesi</span></div>
                    <p><span class="clip__num">$870.740</span><span class="clip__unit">di revenue</span></p>
                    <dl>
                        <div><dt>ROAS globale</dt><dd>37</dd></div>
                        <div><dt>Ordine medio</dt><dd>oltre $2.950</dd></div>
                        <div><dt>Utile netto ante imposte</dt><dd>55%</dd></div>
                        <div><dt>Previsione primo anno</dt><dd>$1,7 mln</dd></div>
                    </dl>
                    <p class="clip__foot">Brand reale · numeri pubblicabili</p>
                </aside>
            </div>
        </div>
    </section>

    <section class="sec--pain">
        <div class="wrap pain">
            <svg class="brush pain__brush" viewBox="0 0 200 200" aria-hidden="true"><path fill="currentColor" d="M100 8c50 4 90 40 92 90s-36 94-92 94S6 156 8 100 50 4 100 8z"/></svg>
            <div style="position:relative; z-index:1">
                <p class="label">Il problema</p>
                <h2 class="sec__title">Il tuo budget pubblicitario sta pagando <span class="big">gli errori di qualcun altro.</span></h2>
            </div>
            <ol class="strips">
                <li class="strip strip--a"><span class="strip__n">A</span><p>Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.</p></li>
                <li class="strip strip--b"><span class="strip__n">B</span><p>Le creatività girano da mesi. Il CPM sale, il CTR scende, e la risposta è sempre «alziamo il budget».</p></li>
                <li class="strip strip--c"><span class="strip__n">C</span><p>Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.</p></li>
                <li class="strip strip--d"><span class="strip__n">D</span><p>Ogni tentativo di scalare finisce con il costo per acquisto raddoppiato.</p></li>
                <li class="strip strip--e halftone-blue"><span class="strip__n">E</span><p>Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi. <strong>Questo è il punto che abbiamo eliminato.</strong></p></li>
            </ol>
        </div>
    </section>

    <section class="sec--paths">
        <div class="wrap">
            <p class="label">Servizi</p>
            <h2 class="sec__title">Scegli il tuo caso. <span class="hand">Ognuno ha la sua garanzia.</span></h2>
            <ul class="boards">
                @php $i = 0; @endphp
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'marketing')
                    @php $i++; @endphp
                    <li>
                        <a class="board board--{{ $i }} {{ $i === 2 ? 'halftone-blue' : '' }}" href="{{ route('servizi.show', $slug) }}">
                            <span class="stitch {{ $i < 3 ? 'stitch--light' : '' }}" aria-hidden="true"></span>
                            <span class="board__for">{{ $s['nav'] }}</span>
                            <span class="board__title">{{ strip_tags($s['title']) }}</span>
                            <span class="board__note">{{ $s['nav_note'] }}</span>
                            <span class="board__go">Vedi il servizio <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <a class="dev xerox cut2" href="{{ route('servizi') }}">
                <span class="label">Sviluppo su misura</span>
                <span class="dev__v">Funnel custom, ticketing per eventi, e-commerce Shopify o 100% custom.</span>
                <span class="link">Vedi tutti i servizi</span>
            </a>
        </div>
    </section>

    <section class="sec--cases">
        <div class="wrap">
            <p class="label">Risultati</p>
            <h2 class="sec__title">Risultati con nome, cognome <span class="hand">e sito.</span></h2>
            <p class="typed" style="margin-top:14px; max-width:48ch">Niente «+300%» senza contesto: brand, periodo, cifra. Apri i siti e controlla.</p>
            <div class="cases">
                @foreach (array_values($cases) as $n => $case)
                    <article class="case {{ $n === 1 ? 'xerox' : '' }} {{ $n === 3 ? 'halftone-blue' : '' }}">
                        <span class="scotch {{ $n % 2 ? 'scotch--tr' : 'scotch--tl' }}" aria-hidden="true"></span>
                        <header class="case__head">
                            <h3 class="case__name">{{ $case['name'] }}</h3>
                            <span class="case__svc">{{ $case['service'] }}</span>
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
            <p style="margin-top:44px"><a class="btn btn--ink" href="{{ route('risultati') }}">Leggi i casi completi</a></p>
        </div>
    </section>

    <section class="sec--guarantee">
        <div class="wrap guar">
            <div class="guar__poster" aria-hidden="true">
                <div class="halftone"></div>
                <div class="xerox"></div>
                <p class="guar__big">+25%</p>
                <p class="guar__small">o la fee torna a te</p>
            </div>
            <div>
                <p class="label" style="background:#fff; color:var(--ink)">Garanzia</p>
                <h2 class="sec__title">Se non portiamo il +25%, <span class="hand">la fee te la ridiamo.</span></h2>
                <p class="guar__body">Per gli e-commerce, rimborso totale dopo 90 giorni. Per la lead generation, lavoriamo gratis finché non ci arriviamo. Le condizioni le trovi scritte prima di firmare, non dopo.</p>
                <a class="btn" href="{{ route('garanzia') }}">Leggi la garanzia</a>
            </div>
        </div>
    </section>

    <section class="sec--close">
        <div class="wrap close">
            <svg class="brush close__brush" viewBox="0 0 600 180" preserveAspectRatio="none" aria-hidden="true"><path fill="currentColor" d="M10 90C50 30 160 10 300 14s240 20 286 60c10 9 4 26-8 24-80-10-160 0-250 20S80 170 22 150C4 144 0 110 10 90z"/></svg>
            <p class="label" style="position:relative; z-index:1">Audit gratuito · valore 340 €</p>
            <h2 class="close__title"><span class="l1">Almeno 10 errori nel tuo account.</span> <span class="l2">Trovati prima della call, gratis.</span></h2>
            <p class="close__sub">Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget. Valore 340 €, per te zero.</p>
            <a class="btn" href="{{ route('audit') }}" style="z-index:1">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
            <p class="ps copy cut"><span class="scotch scotch--tl" aria-hidden="true"></span><span class="stitch" aria-hidden="true"></span><b>P.S.</b> Riassunto per chi è arrivato qui scorrendo: ti mostriamo almeno 10 errori gratis. Se poi lavoriamo insieme e il ROAS non sale del 25% in 90 giorni, la fee te la ridiamo. L’unico modo per perderci è continuare a pagare chi non garantisce niente.</p>
        </div>
    </section>

</main>

<footer class="foot">
    <div class="wrap">
        <div class="foot__cols">
            <div><a class="mark" href="{{ route('home') }}"><b>PRODUCE</b><i>a</i><em>Value</em></a></div>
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
        <p class="foot__word" aria-hidden="true">Produce a Value</p>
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
