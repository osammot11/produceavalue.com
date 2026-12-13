{{--
    Variante estetica: GRAFFITI.
    Stessi contenuti della home (config/pav.php), solo lo stile cambia.
    Muro di mattoni in CSS, scritte spray (Sedgwick Ave Display, Permanent Marker), colature SVG,
    manifesti incollati per il testo lungo (Archivo), adesivi, nastro, stencil.
    Arancio #FF3D00, giallo, verde acido, nero, bianco. Niente foto.
--}}
@php
    $services = config('pav.services');
    $cases = config('pav.cases');
    $tilts = [-1.6, 1.2, -.8, 1.8, -1.2, .9];
    $stickerColors = ['var(--yellow)', 'var(--acid)', '#fff', 'var(--orange)'];
@endphp
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Graffiti — Produce a Value</title>
    <meta name="theme-color" content="#2B2725">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Sedgwick+Ave+Display&family=Permanent+Marker&family=Archivo:wdth,wght@75..100,400..900&family=Space+Mono:wght@400;700&display=swap">
    <style>
        :root {
            --wall: #3A3431;
            --mortar: #2A2523;
            --ink: #111;
            --paper: #F7F4EC;
            --orange: #FF3D00;
            --yellow: #FFE600;
            --acid: #B6FF2E;
            --pink: #FF5FA2;
            --pad: clamp(16px, 4vw, 56px);
            --max: 1280px;
            --spray: "Sedgwick Ave Display", "Permanent Marker", cursive;
            --marker: "Permanent Marker", cursive;
            --sans: "Archivo", system-ui, sans-serif;
            --mono: "Space Mono", ui-monospace, monospace;
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body {
            margin: 0; color: #fff; font: 400 17px/1.5 var(--sans); -webkit-font-smoothing: antialiased; overflow-x: hidden;
            background-color: var(--wall);
            background-image:
                radial-gradient(ellipse at 20% 10%, rgba(255,255,255,.06), transparent 60%),
                linear-gradient(var(--mortar) 3px, transparent 3px),
                linear-gradient(90deg, var(--mortar) 3px, transparent 3px),
                linear-gradient(90deg, var(--mortar) 3px, transparent 3px);
            background-size: 100% 100%, 100% 46px, 120px 92px, 120px 92px;
            background-position: 0 0, 0 0, 0 0, 60px 46px;
        }
        a { color: inherit; }
        h1, h2, h3, p, ol, ul, dl, dd { margin: 0; padding: 0; }
        ol, ul { list-style: none; }
        :focus-visible { outline: 4px solid var(--acid); outline-offset: 3px; }
        .skip { position: absolute; left: var(--pad); top: -60px; background: var(--yellow); color: var(--ink); padding: 10px 14px; z-index: 100; }
        .skip:focus { top: 12px; }
        .wrap { width: 100%; max-width: calc(var(--max) + var(--pad) * 2); margin: 0 auto; padding: 0 var(--pad); }

        /* pieces */
        .poster { position: relative; background: var(--paper); color: var(--ink); box-shadow: 0 10px 24px -10px rgba(0,0,0,.7);
            background-image: linear-gradient(115deg, transparent 40%, rgba(0,0,0,.04) 41%, transparent 43%), linear-gradient(20deg, transparent 70%, rgba(0,0,0,.035) 71%, transparent 73%); }
        .poster::before { content: ""; position: absolute; inset: 0; pointer-events: none; background: radial-gradient(circle at 90% 0%, rgba(0,0,0,.06), transparent 40%); }
        .tape { position: absolute; width: 96px; height: 28px; background: rgba(230, 220, 190, .85); z-index: 2; box-shadow: 0 1px 2px rgba(0,0,0,.3); }
        .tape--tl { top: -10px; left: -14px; transform: rotate(-28deg); }
        .tape--tr { top: -10px; right: -6px; transform: rotate(26deg); }
        .tape--br { bottom: -10px; right: -14px; transform: rotate(-24deg); }
        .tag { display: inline-block; font: 700 13px/1 var(--mono); text-transform: uppercase; letter-spacing: .1em; padding: 8px 10px; background: var(--ink); color: var(--yellow); transform: rotate(-2deg); }
        .spray { font-family: var(--spray); font-weight: 400; letter-spacing: 0; }
        .drip { display: block; width: 100%; height: 34px; margin-top: -4px; }
        .stencil { font: 900 clamp(14px, 1.2vw, 16px)/1 var(--sans); font-stretch: 75%; letter-spacing: .14em; text-transform: uppercase; }

        /* buttons */
        .btn { position: relative; display: inline-flex; align-items: center; gap: 12px; min-height: 58px; padding: 0 26px; background: var(--yellow); color: var(--ink); text-decoration: none; font: 400 21px/1 var(--marker); border-radius: 999px 40px 999px 60px; border: 3px solid var(--ink); box-shadow: 4px 5px 0 var(--ink); transform: rotate(-2deg); transition: transform .15s; }
        .btn:hover { transform: rotate(1deg) scale(1.05); }
        .btn:active { transform: rotate(0) scale(.96); box-shadow: 1px 2px 0 var(--ink); }
        .btn svg { width: 22px; height: 22px; fill: none; stroke: currentColor; stroke-width: 3; stroke-linecap: round; }
        .btn--orange { background: var(--orange); color: #fff; }
        .btn--acid { background: var(--acid); }
        .link { display: inline-flex; align-items: center; min-height: 44px; font: 400 21px/1 var(--marker); color: var(--ink); text-decoration: none; background: linear-gradient(var(--orange), var(--orange)) 0 calc(100% - 9px) / 100% 4px no-repeat; transition: background-size .2s; }
        .link:hover { background-size: 100% 100%; color: #fff; }
        .link--light { color: #fff; background-image: linear-gradient(var(--acid), var(--acid)); }
        .link--light:hover { color: var(--ink); }

        /* nav */
        .nav { position: sticky; top: 0; z-index: 50; background: var(--ink); border-bottom: 4px solid var(--orange); }
        .nav__bar { display: flex; align-items: center; justify-content: space-between; height: 72px; gap: 16px; }
        .mark { display: inline-flex; align-items: center; min-height: 44px; gap: 10px; text-decoration: none; }
        .mark b { font: 400 30px/1 var(--spray); color: var(--acid); transform: rotate(-6deg); text-shadow: 2px 2px 0 var(--orange); }
        .mark span { font: 900 15px/1 var(--sans); font-stretch: 75%; letter-spacing: .14em; text-transform: uppercase; }
        .nav__links { display: flex; align-items: center; gap: 28px; }
        .nav__links .link { color: #fff; font-size: 19px; background-image: linear-gradient(var(--acid), var(--acid)); background-size: 0 4px; }
        .nav__links .link:hover { background-size: 100% 4px; color: #fff; }
        .nav .btn { min-height: 46px; font-size: 17px; padding: 0 18px; box-shadow: 3px 3px 0 var(--orange); border-color: var(--yellow); }

        /* sections */
        main > section { position: relative; padding: clamp(80px, 12vh, 130px) 0; overflow: hidden; }
        @media (min-width: 900px) and (min-height: 700px) {
            main > section { min-height: 100svh; display: flex; align-items: center; }
            main > section.hero { min-height: calc(100svh - 76px); padding: clamp(32px, 5vh, 56px) 0; }
        }
        .sec__title { font: 400 clamp(46px, 5.6vw, 86px)/.95 var(--spray); max-width: 15ch; margin-top: 16px; text-shadow: 4px 4px 0 rgba(0,0,0,.45); }
        .sec__title .hl { color: var(--yellow); }
        .sec__title .ac { color: var(--acid); }
        .sec__title .or { color: var(--orange); }

        /* hero */
        .hero__grid { display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr); gap: clamp(32px, 5vw, 72px); align-items: center; }
        .hero__title { font: 400 clamp(52px, min(6.4vw, 10.4vh), 104px)/.92 var(--spray); margin: 18px 0 0; text-shadow: 5px 5px 0 rgba(0,0,0,.5); }
        .hero__title .big { color: var(--yellow); display: inline-block; transform: rotate(-2deg); }
        .hero__title .fee { display: block; color: var(--acid); margin-top: .08em; }
        .hero__drip { width: min(100%, 520px); height: 46px; color: var(--yellow); margin: -6px 0 6px; }
        .hero__panel { padding: 22px 24px 24px; max-width: 560px; transform: rotate(-.8deg); }
        .hero__sub { font-size: clamp(16px, 1.2vw, 18px); }
        .hero__actions { display: flex; flex-wrap: wrap; align-items: center; gap: 18px 28px; margin-top: 20px; }

        .piece { position: relative; padding: 28px 26px 24px; transform: rotate(1.6deg); }
        .piece__head { display: flex; justify-content: space-between; font: 700 13px/1.3 var(--mono); text-transform: uppercase; letter-spacing: .06em; border-bottom: 3px solid var(--ink); padding-bottom: 10px; }
        .piece__num { display: block; font: 900 clamp(46px, 4.8vw, 74px)/.95 var(--sans); font-stretch: 75%; margin-top: 14px; letter-spacing: -.02em; }
        .piece__unit { font: 400 22px/1 var(--marker); color: var(--orange); }
        .piece dl { margin-top: 12px; }
        .piece dl div { display: flex; justify-content: space-between; gap: 12px; padding: 7px 0; border-top: 2px dashed rgba(0,0,0,.25); font-size: 15px; }
        .piece dd { font: 700 15px/1.4 var(--mono); }
        .piece__foot { margin-top: 10px; font: 400 12px/1.4 var(--mono); text-transform: uppercase; color: #555; }
        .sticker { position: absolute; display: grid; place-items: center; text-align: center; width: 116px; height: 116px; border-radius: 50%; background: var(--pink); color: var(--ink); border: 3px solid var(--ink); font: 400 18px/1 var(--marker); transform: rotate(14deg); box-shadow: 3px 4px 0 rgba(0,0,0,.6); z-index: 3; }
        .sticker--hero { top: -58px; right: -26px; }
        .arrow-tag { position: absolute; left: -40px; bottom: -66px; width: 160px; color: var(--acid); }
        .arrow-tag path { fill: none; stroke: currentColor; stroke-width: 6; stroke-linecap: round; stroke-linejoin: round; }

        /* entrance: sprayed on once */
        .js [data-enter] .hero__copy, .js [data-enter] .hero__side { opacity: 0; }
        .js .is-in[data-enter] .hero__copy { animation: spray .7s ease-out both; }
        .js .is-in[data-enter] .hero__side { animation: slap .5s .25s cubic-bezier(.2,.9,.3,1.4) both; }
        @keyframes spray { from { opacity: 0; filter: blur(14px); transform: scale(1.04); } to { opacity: 1; filter: none; transform: none; } }
        @keyframes slap { from { opacity: 0; transform: scale(1.25) rotate(-8deg); } to { opacity: 1; transform: none; } }

        /* pain: wheatpaste flyers */
        .flyers { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 20px; margin-top: 46px; align-items: start; }
        .flyer { position: relative; padding: 22px 18px 20px; min-height: 210px; transform: rotate(var(--r)); transition: transform .2s; font-size: 16px; }
        .flyer:hover { transform: rotate(0) scale(1.04); z-index: 2; }
        .flyer__n { display: block; font: 400 46px/1 var(--spray); color: var(--orange); margin-bottom: 8px; }
        .flyer--last { background: var(--ink); color: #fff; }
        .flyer--last .flyer__n { color: var(--acid); }
        .flyer--last strong { color: var(--yellow); }

        /* services: stickers on the wall */
        .slaps { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 28px; margin-top: 50px; }
        .slap { position: relative; display: flex; flex-direction: column; min-height: 300px; padding: 30px 26px 24px; color: var(--ink); background: var(--c); border: 4px solid var(--ink); border-radius: 22px; text-decoration: none; transform: rotate(var(--r)); box-shadow: 6px 7px 0 rgba(0,0,0,.6); transition: transform .2s; }
        .slap:hover { transform: rotate(0) translateY(-6px); }
        .slap--dark { color: #fff; }
        .slap__for { font: 900 13px/1 var(--sans); letter-spacing: .14em; text-transform: uppercase; }
        .slap__title { font: 900 clamp(26px, 2.4vw, 36px)/1 var(--sans); font-stretch: 75%; text-transform: uppercase; margin-top: 18px; }
        .slap__note { font: 400 20px/1.15 var(--marker); margin-top: 12px; }
        .slap__go { margin-top: auto; padding-top: 20px; font: 400 19px/1 var(--marker); display: flex; align-items: center; justify-content: space-between; }
        .slap__go svg { width: 46px; height: 46px; padding: 11px; border-radius: 50%; background: var(--ink); stroke: #fff; fill: none; stroke-width: 3; stroke-linecap: round; transition: transform .2s; }
        .slap:hover .slap__go svg { transform: rotate(-30deg); }
        .dev { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px 28px; margin-top: 36px; padding: 20px 26px; text-decoration: none; transform: rotate(-.4deg); }
        .dev__v { font: 700 19px/1.3 var(--sans); flex: 1; min-width: 240px; }

        /* cases */
        .cases { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 40px 36px; margin-top: 50px; }
        .case { position: relative; padding: 30px 28px 24px; transform: rotate(var(--r)); min-width: 0; overflow-wrap: anywhere; }
        .case__head { display: flex; justify-content: space-between; align-items: start; gap: 12px; }
        .case__name { font: 900 26px/1 var(--sans); font-stretch: 75%; text-transform: uppercase; }
        .case__svc { font: 700 11px/1.3 var(--mono); text-transform: uppercase; background: var(--ink); color: var(--yellow); padding: 5px 8px; white-space: nowrap; }
        .case__what { font-size: 15px; margin-top: 8px; color: #333; }
        .case__value { display: inline-block; font: 400 clamp(48px, 5vw, 76px)/1 var(--spray); color: var(--orange); margin-top: 16px; }
        .case__label { display: block; font-size: 15px; margin-top: 4px; }
        .case__rows { margin-top: 14px; }
        .case__rows div { display: flex; justify-content: space-between; gap: 12px; padding: 7px 0; border-top: 2px dashed rgba(0,0,0,.22); font-size: 14px; }
        .case__rows dd { font: 700 14px/1.4 var(--mono); text-align: right; }
        .case .link { margin-top: 8px; font-size: 18px; }

        /* guarantee */
        .sec--guarantee { background: rgba(0,0,0,.35); }
        .guar { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: clamp(32px, 5vw, 72px); align-items: center; }
        .throwup { position: relative; justify-self: center; text-align: center; }
        .throwup__big { font: 400 clamp(110px, 16vw, 240px)/.85 var(--spray); color: var(--orange); -webkit-text-stroke: 4px var(--ink); text-shadow: 8px 8px 0 var(--yellow), 14px 14px 0 rgba(0,0,0,.5); transform: rotate(-6deg); }
        .throwup__small { font: 400 clamp(24px, 2.4vw, 34px)/1 var(--marker); color: var(--acid); margin-top: 18px; transform: rotate(-3deg); }
        .throwup svg { display: block; width: 80%; height: 60px; margin: -6px auto 0; color: var(--orange); }
        .guar__panel { padding: 30px 30px 28px; transform: rotate(1deg); }
        .guar__panel .sec__title { color: var(--ink); text-shadow: none; font-size: clamp(38px, 4vw, 60px); }
        .guar__panel .sec__title .or { color: var(--orange); }
        .guar__body { margin: 18px 0 24px; max-width: 48ch; }

        /* close */
        .close { text-align: center; display: flex; flex-direction: column; align-items: center; }
        .close__title { font: 400 clamp(48px, 6.6vw, 104px)/.95 var(--spray); max-width: 14ch; margin: 18px auto 0; text-shadow: 5px 5px 0 rgba(0,0,0,.5); }
        .close__title .ac { display: block; color: var(--acid); }
        .close__drip { width: min(80%, 640px); height: 50px; color: var(--acid); margin: -8px auto 18px; display: block; }
        .close__panel { padding: 22px 26px 26px; max-width: 640px; transform: rotate(-.6deg); }
        .close__sub { margin-bottom: 20px; }
        .ps { position: relative; margin-top: 48px; max-width: 660px; text-align: left; padding: 22px 24px; background: var(--yellow); color: var(--ink); border: 3px solid var(--ink); transform: rotate(1.4deg); box-shadow: 5px 6px 0 rgba(0,0,0,.55); font-size: 16px; }
        .ps b { font: 400 24px/1 var(--marker); color: var(--orange); margin-right: 8px; }

        /* footer */
        .foot { background: var(--ink); padding: 56px 0 72px; border-top: 4px solid var(--acid); }
        .foot__cols { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 28px; }
        .foot__h { font: 900 13px/1 var(--sans); letter-spacing: .14em; text-transform: uppercase; color: var(--yellow); margin-bottom: 12px; }
        .foot nav a { display: flex; align-items: center; min-height: 44px; padding: 0; text-decoration: none; font-size: 15px; }
        .foot nav a:hover { color: var(--acid); }
        .foot__word { font: 400 clamp(56px, 11vw, 170px)/.9 var(--spray); color: var(--orange); margin: 44px 0 22px; transform: rotate(-2deg); white-space: nowrap; }
        .foot__legal { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 22px; font: 400 13px/1.5 var(--mono); color: rgba(255,255,255,.65); }
        .foot__legal a { display: inline-flex; align-items: center; min-height: 44px; }

        @media (max-width: 1080px) {
            .flyers { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .slaps { grid-template-columns: minmax(0, 1fr); max-width: 640px; }
            .slap { min-height: 0; }
        }
        @media (max-width: 899px) {
            main > section.hero { padding-top: 44px; }
            .nav__links .link { display: none; }
            .hero__grid, .guar, .cases { grid-template-columns: minmax(0, 1fr); }
            .hero__side { margin: 60px 6px 30px; }
            .sticker--hero { top: -50px; right: -4px; width: 96px; height: 96px; font-size: 15px; }
            .arrow-tag { display: none; }
            .flyers { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .flyer--last { grid-column: 1 / -1; min-height: 0; }
            .foot__cols { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 520px) {
            .mark span { display: none; }
            .hero__actions .btn, .close .btn { width: 100%; justify-content: center; }
            .flyers { grid-template-columns: minmax(0, 1fr); }
            .flyer { min-height: 0; }
            .case { padding: 26px 18px 20px; }
            .case__head { flex-direction: column; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .js [data-enter] .hero__copy, .js [data-enter] .hero__side { opacity: 1; }
        }
    </style>
    <script>document.documentElement.classList.add('js');</script>
</head>
<body>
<a class="skip" href="#contenuto">Vai al contenuto</a>

<header class="nav">
    <div class="wrap nav__bar">
        <a class="mark" href="{{ route('home') }}" aria-label="Produce a Value, home"><b>PAV</b><span>Produce a Value</span></a>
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
                <p class="tag">Performance marketing per e-commerce e lead generation</p>
                <h1 class="hero__title"><span class="big">+25% di ROAS</span> in 90&nbsp;giorni. <span class="fee">O ti ridiamo la fee.</span></h1>
                <svg class="hero__drip" viewBox="0 0 520 46" preserveAspectRatio="none" aria-hidden="true"><path fill="currentColor" d="M0 0h520v6c-8 0-10 4-11 12-1 9-7 9-8 0-1-6-5-8-12-8-9 0-12 3-13 16-1 14-9 14-10 0-1-9-6-12-20-12-12 0-15 2-16 9-1 6-6 6-7 0-1-7-10-9-30-9-16 0-22 5-23 22s-11 17-12 0c-1-15-8-20-28-20-14 0-18 2-19 8s-6 6-7 0-8-8-26-8c-15 0-19 4-20 14-1 9-8 9-9 0-1-10-6-14-25-14-12 0-16 3-17 8-1 4-6 4-7 0-1-6-8-8-24-8H0z"/></svg>
                <div class="hero__panel poster">
                    <span class="tape tape--tl" aria-hidden="true"></span>
                    <p class="hero__sub">Gestiamo Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è salito almeno del 25%, rimborsiamo tutto il costo agenzia. Scritto nel contratto.</p>
                    <div class="hero__actions">
                        <a class="btn btn--orange" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
                        <a class="link" href="{{ route('risultati') }}">Guarda i risultati</a>
                    </div>
                </div>
            </div>

            <div class="hero__side" style="position:relative">
                <div class="sticker sticker--hero" aria-hidden="true">Nessun<br>NDA</div>
                <aside class="piece poster" aria-label="Risultati Concord Supply, primi 6 mesi">
                    <span class="tape tape--tr" aria-hidden="true"></span>
                    <span class="tape tape--br" aria-hidden="true"></span>
                    <div class="piece__head"><span>Concord Supply</span><span>Primi 6 mesi</span></div>
                    <p><span class="piece__num">$870.740</span><span class="piece__unit">di revenue</span></p>
                    <dl>
                        <div><dt>ROAS globale</dt><dd>37</dd></div>
                        <div><dt>Ordine medio</dt><dd>oltre $2.950</dd></div>
                        <div><dt>Utile netto ante imposte</dt><dd>55%</dd></div>
                        <div><dt>Previsione primo anno</dt><dd>$1,7 mln</dd></div>
                    </dl>
                    <p class="piece__foot">Brand reale · numeri pubblicabili</p>
                </aside>
                <svg class="arrow-tag" viewBox="0 0 160 70" aria-hidden="true"><path d="M150 8C110 30 60 50 14 52M14 52l18-18M14 52l22 10"/></svg>
            </div>
        </div>
    </section>

    <section class="sec--pain">
        <div class="wrap">
            <p class="tag">Il problema</p>
            <h2 class="sec__title">Il tuo budget pubblicitario sta pagando <span class="hl">gli errori di qualcun altro.</span></h2>
            <ol class="flyers">
                @php
                    $pains = [
                        'Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.',
                        'Le creatività girano da mesi. Il CPM sale, il CTR scende, e la risposta è sempre «alziamo il budget».',
                        'Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.',
                        'Ogni tentativo di scalare finisce con il costo per acquisto raddoppiato.',
                    ];
                @endphp
                @foreach ($pains as $i => $p)
                    <li class="flyer poster" style="--r: {{ $tilts[$i] }}deg"><span class="tape tape--tl" aria-hidden="true"></span><span class="flyer__n">{{ chr(65 + $i) }}</span>{{ $p }}</li>
                @endforeach
                <li class="flyer flyer--last poster" style="--r: {{ $tilts[4] }}deg"><span class="tape tape--tr" aria-hidden="true"></span><span class="flyer__n">E</span>Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi. <strong>Questo è il punto che abbiamo eliminato.</strong></li>
            </ol>
        </div>
    </section>

    <section class="sec--paths">
        <div class="wrap">
            <p class="tag">Servizi</p>
            <h2 class="sec__title">Scegli il tuo caso. <span class="ac">Ognuno ha la sua garanzia.</span></h2>
            <ul class="slaps">
                @php $i = 0; @endphp
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'marketing')
                    <li>
                        <a class="slap {{ $i === 3 ? 'slap--dark' : '' }}" style="--c: {{ $stickerColors[$i % 4] }}; --r: {{ $tilts[$i + 1] }}deg" href="{{ route('servizi.show', $slug) }}">
                            <span class="slap__for">{{ $s['nav'] }}</span>
                            <span class="slap__title">{{ strip_tags($s['title']) }}</span>
                            <span class="slap__note">{{ $s['nav_note'] }}</span>
                            <span class="slap__go">Vedi il servizio <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span>
                        </a>
                    </li>
                    @php $i++; @endphp
                @endforeach
            </ul>
            <a class="dev poster" href="{{ route('servizi') }}">
                <span class="stencil">Sviluppo su misura</span>
                <span class="dev__v">Funnel custom, ticketing per eventi, e-commerce Shopify o 100% custom.</span>
                <span class="link">Vedi tutti i servizi</span>
            </a>
        </div>
    </section>

    <section class="sec--cases">
        <div class="wrap">
            <p class="tag">Risultati</p>
            <h2 class="sec__title">Risultati con nome, cognome <span class="or">e sito.</span></h2>
            <p style="margin-top:14px; max-width:46ch; font-size:18px">Niente «+300%» senza contesto: brand, periodo, cifra. Apri i siti e controlla.</p>
            <div class="cases">
                @foreach (array_values($cases) as $n => $case)
                    <article class="case poster" style="--r: {{ $tilts[($n + 2) % 6] }}deg">
                        <span class="tape {{ $n % 2 ? 'tape--tr' : 'tape--tl' }}" aria-hidden="true"></span>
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
            <p style="margin-top:44px"><a class="btn btn--acid" href="{{ route('risultati') }}">Leggi i casi completi</a></p>
        </div>
    </section>

    <section class="sec--guarantee">
        <div class="wrap guar">
            <div class="throwup" aria-hidden="true">
                <p class="throwup__big">+25%</p>
                <svg viewBox="0 0 300 60" preserveAspectRatio="none"><path fill="currentColor" d="M10 0h280c-6 4-8 10-9 22-1 14-8 14-9 0s-6-16-18-16-15 6-16 26-10 20-11 0-7-22-26-22-24 4-25 14-8 10-9 0-6-12-30-12-30 6-31 30-12 24-13 0-8-26-33-26-25 4-26 10-7 6-8 0S30 4 10 0z"/></svg>
                <p class="throwup__small">o la fee torna a te</p>
            </div>
            <div class="guar__panel poster">
                <span class="tape tape--tl" aria-hidden="true"></span>
                <p class="tag">Garanzia</p>
                <h2 class="sec__title">Se non portiamo il +25%, <span class="or">la fee te la ridiamo.</span></h2>
                <p class="guar__body">Per gli e-commerce, rimborso totale dopo 90 giorni. Per la lead generation, lavoriamo gratis finché non ci arriviamo. Le condizioni le trovi scritte prima di firmare, non dopo.</p>
                <a class="btn" href="{{ route('garanzia') }}">Leggi la garanzia</a>
            </div>
        </div>
    </section>

    <section class="sec--close">
        <div class="wrap close">
            <p class="tag">Audit gratuito · valore 340 €</p>
            <h2 class="close__title">Almeno 10 errori nel tuo account. <span class="ac">Trovati prima della call, gratis.</span></h2>
            <svg class="close__drip" viewBox="0 0 520 50" preserveAspectRatio="none" aria-hidden="true"><path fill="currentColor" d="M0 0h520v5c-9 0-11 5-12 14-1 11-8 11-9 0-1-7-6-9-14-9-10 0-13 4-14 18-1 16-10 16-11 0-1-10-7-14-22-14-13 0-16 3-17 10-1 7-7 7-8 0-1-8-11-10-32-10-17 0-24 6-25 24s-12 18-13 0c-1-16-9-22-30-22-15 0-19 3-20 9s-7 6-8 0-9-9-28-9c-16 0-20 5-21 15-1 10-9 10-10 0-1-11-7-15-27-15H0z"/></svg>
            <div class="close__panel poster">
                <p class="close__sub">Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget. Valore 340 €, per te zero.</p>
                <a class="btn btn--orange" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
            </div>
            <p class="ps"><b>P.S.</b> Riassunto per chi è arrivato qui scorrendo: ti mostriamo almeno 10 errori gratis. Se poi lavoriamo insieme e il ROAS non sale del 25% in 90 giorni, la fee te la ridiamo. L’unico modo per perderci è continuare a pagare chi non garantisce niente.</p>
        </div>
    </section>

</main>

<footer class="foot">
    <div class="wrap">
        <div class="foot__cols">
            <div><a class="mark" href="{{ route('home') }}"><b>PAV</b></a></div>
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
