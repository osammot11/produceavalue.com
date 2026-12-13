{{--
    Variante estetica: PIXEL ART.
    Stessi contenuti della home (config/pav.php), solo lo stile cambia.
    Palette 8-bit limitata (blu notte, arancio #FF3D00, giallo, verde, bianco), Press Start 2P per titoli
    ed etichette, VT323 per il testo, bordi a gradini con box-shadow a pixel, sprite in SVG a pixel,
    barre HP/XP solo con numeri già presenti, bottoni da menu con cursore ▶ al passaggio del mouse.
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
    <title>Pixel Art — Produce a Value</title>
    <meta name="theme-color" content="#14183A">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=VT323&display=swap">
    <style>
        :root {
            --night: #14183A;
            --night-2: #1F2556;
            --night-3: #2C3478;
            --orange: #FF3D00;
            --yellow: #FFD23F;
            --green: #3DDC84;
            --white: #F4F4E8;
            --black: #07081A;
            --px: 4px;
            --pad: clamp(16px, 4vw, 56px);
            --max: 1240px;
            --pixel: "Press Start 2P", ui-monospace, monospace;
            --text: "VT323", ui-monospace, monospace;
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body { margin: 0; background: var(--night); color: var(--white); font: 400 24px/1.25 var(--text); -webkit-font-smoothing: none; overflow-x: hidden;
            background-image: radial-gradient(var(--night-3) 1px, transparent 1px); background-size: 16px 16px; }
        a { color: inherit; }
        h1, h2, h3, p, ol, ul, dl, dd { margin: 0; padding: 0; }
        ol, ul { list-style: none; }
        :focus-visible { outline: 4px solid var(--yellow); outline-offset: 4px; }
        .skip { position: absolute; left: var(--pad); top: -60px; background: var(--yellow); color: var(--black); padding: 10px 14px; z-index: 100; font-family: var(--pixel); font-size: 12px; }
        .skip:focus { top: 12px; }
        .wrap { width: 100%; max-width: calc(var(--max) + var(--pad) * 2); margin: 0 auto; padding: 0 var(--pad); }
        svg.sprite { image-rendering: pixelated; shape-rendering: crispEdges; }

        /* stepped pixel frame: a box with notched corners */
        .box {
            position: relative; background: var(--night-2); color: var(--white);
            box-shadow:
                0 calc(var(--px) * -1) 0 0 var(--white),
                0 var(--px) 0 0 var(--white),
                calc(var(--px) * -1) 0 0 0 var(--white),
                var(--px) 0 0 0 var(--white),
                0 0 0 var(--px) var(--black),
                calc(var(--px) * 2) calc(var(--px) * 2) 0 var(--px) var(--black);
            margin: calc(var(--px) * 2);
        }
        .box--yellow { background: var(--yellow); color: var(--black); }
        .box--orange { background: var(--orange); color: var(--white); }
        .box--green { background: var(--green); color: var(--black); }
        .box--white { background: var(--white); color: var(--black); }
        .box--black { background: var(--black); }

        .tag { display: inline-block; font: 400 10px/1.6 var(--pixel); text-transform: uppercase; color: var(--yellow); letter-spacing: .04em; }
        .box--yellow .tag, .box--green .tag, .box--white .tag { color: var(--orange); }

        /* buttons: menu items with cursor */
        .btn { position: relative; display: inline-flex; align-items: center; gap: 12px; min-height: 56px; padding: 0 24px 0 36px; text-decoration: none; font: 400 13px/1.4 var(--pixel); text-transform: uppercase; color: var(--black); background: var(--yellow);
            box-shadow: 0 -4px 0 0 var(--white), 0 4px 0 0 #C99A10, -4px 0 0 0 var(--white), 4px 0 0 0 #C99A10, 0 0 0 4px var(--black), 8px 8px 0 4px var(--black);
            margin: 8px; transition: none; }
        .btn::before { content: "▶"; position: absolute; left: 12px; opacity: 0; font-size: 12px; }
        .btn:hover::before { opacity: 1; animation: blink .6s steps(2) infinite; }
        .btn:hover { background: var(--white); }
        .btn:active { transform: translate(4px, 4px); box-shadow: 0 -4px 0 0 var(--white), 0 4px 0 0 #C99A10, -4px 0 0 0 var(--white), 4px 0 0 0 #C99A10, 0 0 0 4px var(--black), 4px 4px 0 4px var(--black); }
        .btn--orange { background: var(--orange); color: var(--white); box-shadow: 0 -4px 0 0 #FF8A5C, 0 4px 0 0 #A82800, -4px 0 0 0 #FF8A5C, 4px 0 0 0 #A82800, 0 0 0 4px var(--black), 8px 8px 0 4px var(--black); }
        .btn--orange:hover { background: #FF5A26; }
        .btn--orange:active { box-shadow: 0 -4px 0 0 #FF8A5C, 0 4px 0 0 #A82800, -4px 0 0 0 #FF8A5C, 4px 0 0 0 #A82800, 0 0 0 4px var(--black), 4px 4px 0 4px var(--black); }
        .link { position: relative; display: inline-flex; align-items: center; min-height: 44px; padding-left: 22px; font: 400 12px/1.4 var(--pixel); text-transform: uppercase; color: var(--yellow); text-decoration: none; }
        .link::before { content: "▶"; position: absolute; left: 0; font-size: 11px; opacity: 0; }
        .link:hover::before { opacity: 1; animation: blink .6s steps(2) infinite; }
        .link:hover { color: var(--white); }
        @keyframes blink { 50% { opacity: 0; } }

        /* nav */
        .nav { position: sticky; top: 0; z-index: 50; background: var(--black); border-bottom: 4px solid var(--white); }
        .nav__bar { display: flex; align-items: center; justify-content: space-between; gap: 16px; height: 76px; }
        .mark { display: inline-flex; align-items: center; gap: 12px; text-decoration: none; font: 400 12px/1.3 var(--pixel); }
        .mark svg { width: 36px; height: 36px; }
        .nav__links { display: flex; align-items: center; gap: 22px; }
        .nav .btn { min-height: 44px; font-size: 10px; padding: 0 16px 0 30px; }

        /* sections */
        main > section { position: relative; padding: clamp(72px, 11vh, 120px) 0; overflow: hidden; }
        @media (min-width: 900px) and (min-height: 700px) {
            main > section { min-height: 100svh; display: flex; align-items: center; }
            main > section.hero { min-height: calc(100svh - 80px); padding: clamp(28px, 4vh, 48px) 0; }
        }
        .sec__title { font: 400 clamp(20px, 2.4vw, 34px)/1.5 var(--pixel); margin-top: 18px; max-width: 26ch; text-shadow: 4px 4px 0 var(--black); }
        .sec__title span { color: var(--yellow); }
        .sec__lead { margin-top: 18px; max-width: 46ch; font-size: 26px; }

        /* hero */
        .hero__grid { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr); gap: clamp(32px, 4vw, 64px); align-items: center; }
        .hero__lvl { display: flex; align-items: center; gap: 12px; }
        .hero__title { font: 400 clamp(26px, min(3.3vw, 5.6vh), 48px)/1.45 var(--pixel); margin: 22px 0 22px; text-shadow: 4px 4px 0 var(--black); }
        .hero__title .hl { color: var(--black); background: var(--yellow); padding: 0 .2em; text-shadow: none; box-decoration-break: clone; -webkit-box-decoration-break: clone; }
        .hero__title em { display: block; font-style: normal; color: var(--orange); margin-top: .3em; }
        .hero__sub { font-size: clamp(22px, 1.7vw, 26px); max-width: 46ch; }
        .hero__actions { display: flex; flex-wrap: wrap; align-items: center; gap: 12px 24px; margin-top: 22px; }

        .stats { padding: 22px 22px 18px; }
        .stats__head { display: flex; justify-content: space-between; gap: 12px; font: 400 10px/1.6 var(--pixel); color: var(--yellow); padding-bottom: 12px; border-bottom: 4px dashed var(--night-3); }
        .stats__coin { display: flex; align-items: center; gap: 14px; margin: 16px 0 10px; }
        .stats__coin svg { width: 44px; height: 44px; flex: none; animation: spin 1.2s steps(4) infinite; }
        @keyframes spin { 25% { transform: scaleX(.6); } 50% { transform: scaleX(.15); } 75% { transform: scaleX(.6); } }
        .stats__num { font: 400 clamp(20px, 2.1vw, 30px)/1.3 var(--pixel); color: var(--yellow); }
        .stats__unit { font-size: 22px; }
        .meter { margin-top: 12px; }
        .meter__row { display: flex; justify-content: space-between; gap: 8px; font-size: 22px; }
        .meter__row b { font-weight: 400; color: var(--yellow); }
        .meter__bar { height: 16px; margin-top: 4px; background: var(--black); padding: 3px; }
        .meter__bar i { display: block; height: 100%; width: var(--w); background: repeating-linear-gradient(90deg, var(--c, var(--green)) 0 10px, transparent 10px 12px); }
        .stats__foot { margin-top: 14px; font: 400 9px/1.6 var(--pixel); color: #A9B0E8; text-transform: uppercase; }

        .js [data-enter] .hero__copy, .js [data-enter] .stats-wrap { visibility: hidden; }
        .js .is-in[data-enter] .hero__copy { visibility: visible; animation: boot .5s steps(5) both; }
        .js .is-in[data-enter] .stats-wrap { visibility: visible; animation: boot .5s .25s steps(5) both; }
        @keyframes boot { from { clip-path: inset(0 0 100% 0); } to { clip-path: inset(0 0 0 0); } }

        /* pain */
        .pain { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.25fr); gap: clamp(32px, 4vw, 64px); align-items: center; }
        .pain ol { display: grid; gap: 14px; }
        .pain li { display: grid; grid-template-columns: 52px minmax(0, 1fr); align-items: center; gap: 16px; padding: 14px 18px; font-size: 23px; }
        .pain li svg { width: 40px; height: 40px; }
        .pain__n { font: 400 11px/1 var(--pixel); color: var(--yellow); display: block; margin-bottom: 4px; }
        .pain li.box--orange .pain__n { color: var(--black); }
        .pain strong { font-weight: 400; color: var(--yellow); }
        .pain li.box--orange strong { color: var(--black); background: var(--yellow); padding: 0 4px; }
        .hearts { display: flex; gap: 6px; margin-top: 24px; }
        .hearts svg { width: 32px; height: 32px; }

        /* services: level select */
        .levels { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 28px; margin-top: 44px; }
        .lvl { display: flex; flex-direction: column; min-height: 300px; padding: 22px; text-decoration: none; }
        .lvl:hover { background: var(--night-3); }
        .lvl.box--yellow:hover, .lvl.box--green:hover { background: var(--white); }
        .lvl__n { font: 400 10px/1.6 var(--pixel); }
        .lvl svg { width: 52px; height: 52px; margin: 16px 0 6px; }
        .lvl__for { font: 400 12px/1.6 var(--pixel); text-transform: uppercase; }
        .lvl__title { font-size: 28px; line-height: 1.1; margin-top: 10px; }
        .lvl__note { font-size: 22px; margin-top: 8px; opacity: .85; }
        .lvl__go { margin-top: auto; padding-top: 16px; font: 400 11px/1.6 var(--pixel); text-transform: uppercase; }
        .lvl:hover .lvl__go::before { content: "▶ "; animation: blink .6s steps(2) infinite; }
        .dev { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px 24px; margin-top: 32px; padding: 18px 22px; text-decoration: none; }
        .dev:hover { background: var(--night-3); }
        .dev__v { flex: 1; min-width: 240px; font-size: 26px; }

        /* cases: scoreboard */
        .cases { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 28px; margin-top: 44px; }
        .case { padding: 22px; display: flex; flex-direction: column; min-width: 0; overflow-wrap: anywhere; }
        .case__head { display: flex; justify-content: space-between; gap: 12px; align-items: start; }
        .case__name { font: 400 13px/1.6 var(--pixel); color: var(--yellow); }
        .box--yellow .case__name, .box--green .case__name, .box--white .case__name { color: var(--black); }
        .case__svc { font: 400 8px/1.6 var(--pixel); text-transform: uppercase; text-align: right; background: var(--black); color: var(--white); padding: 4px 6px; }
        .case__what { font-size: 21px; margin-top: 8px; opacity: .9; }
        .case__score { display: flex; align-items: center; gap: 12px; margin-top: 16px; }
        .case__score svg { width: 36px; height: 36px; flex: none; }
        .case__value { font: 400 clamp(20px, 2.2vw, 30px)/1.3 var(--pixel); }
        .case__label { font-size: 21px; margin-top: 6px; }
        .case__rows { margin-top: 12px; }
        .case__rows div { display: flex; justify-content: space-between; gap: 12px; padding: 4px 0; border-top: 3px dotted currentColor; font-size: 21px; }
        .case__rows dd { text-align: right; }
        .case .link { margin-top: 8px; font-size: 10px; }
        .box--yellow .link, .box--green .link, .box--white .link { color: var(--black); }

        /* guarantee */
        .guar { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.2fr); gap: clamp(32px, 5vw, 72px); align-items: center; }
        .shield { justify-self: center; text-align: center; }
        .shield svg { width: min(70vw, 300px); height: auto; filter: drop-shadow(8px 8px 0 var(--black)); }
        .shield p { font: 400 clamp(26px, 3.2vw, 44px)/1.3 var(--pixel); color: var(--yellow); margin-top: 18px; text-shadow: 4px 4px 0 var(--black); }
        .shield small { display: block; font-size: 24px; color: var(--white); text-shadow: none; font-family: var(--text); }
        .guar__box { padding: clamp(22px, 2.8vw, 36px); }
        .guar__body { margin: 18px 0 22px; font-size: 25px; max-width: 46ch; }

        /* close */
        .close { text-align: center; display: flex; flex-direction: column; align-items: center; }
        .close__box { padding: clamp(28px, 4vw, 56px) clamp(18px, 4vw, 56px); max-width: 980px; }
        .close__title { font: 400 clamp(22px, 3vw, 42px)/1.45 var(--pixel); margin: 18px auto 18px; max-width: 22ch; }
        .close__title span { display: block; color: var(--orange); margin-top: .3em; }
        .close__sub { font-size: 26px; max-width: 46ch; margin: 0 auto 26px; }
        .ps { margin-top: 44px; max-width: 760px; text-align: left; padding: 18px 22px; font-size: 23px; }
        .ps b { font: 400 13px/1 var(--pixel); color: var(--orange); margin-right: 8px; }
        .blinker { font: 400 11px/1.6 var(--pixel); color: var(--yellow); margin-top: 26px; animation: blink 1s steps(2) infinite; }

        /* footer */
        .foot { background: var(--black); border-top: 4px solid var(--white); padding: 48px 0 56px; }
        .foot__cols { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 28px; }
        .foot__h { font: 400 10px/1.6 var(--pixel); color: var(--yellow); margin-bottom: 10px; text-transform: uppercase; }
        .foot nav a { display: block; padding: 4px 0; text-decoration: none; font-size: 22px; }
        .foot nav a:hover { color: var(--green); }
        .foot nav a:hover::before { content: "▶ "; }
        .foot__legal { display: flex; flex-wrap: wrap; gap: 6px 22px; margin-top: 32px; padding-top: 16px; border-top: 4px dashed var(--night-3); font-size: 20px; color: #A9B0E8; }

        @media (max-width: 1080px) {
            .levels { grid-template-columns: minmax(0, 1fr); }
            .lvl { min-height: 0; }
        }
        @media (max-width: 899px) {
            .nav__links .link { display: none; }
            .hero__grid, .pain, .guar, .cases { grid-template-columns: minmax(0, 1fr); }
            .foot__cols { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 520px) {
            .mark span { display: none; }
            .hero__actions .btn, .close .btn { width: calc(100% - 16px); justify-content: center; }
            .case__head { flex-direction: column; }
            .case__svc { text-align: left; }
            body { font-size: 22px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; }
            .js [data-enter] .hero__copy, .js [data-enter] .stats-wrap { visibility: visible; }
        }
    </style>
    <script>document.documentElement.classList.add('js');</script>
</head>
<body>
{{-- Sprite riutilizzabili, disegnati a pixel (griglia 8x8 / 12x12). --}}
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <defs>
        <symbol id="s-coin" viewBox="0 0 8 8"><path fill="#07081A" d="M2 0h4v1h1v1h1v4H7v1H6v1H2V7H1V6H0V2h1V1h1z"/><path fill="#FFD23F" d="M2 1h4v1h1v4H6v1H2V6H1V2h1z"/><path fill="#FFF3B0" d="M2 2h1v3H2z"/><path fill="#C99A10" d="M4 2h1v4H4z"/></symbol>
        <symbol id="s-heart" viewBox="0 0 8 8"><path fill="#07081A" d="M1 1h2v1h2V1h2v1h1v3H7v1H6v1H5v1H3V7H2V6H1V5H0V2h1z"/><path fill="#FF3D00" d="M1 2h2v1h2V2h2v3H6v1H5v1H3V6H2V5H1z"/><path fill="#FF9A7A" d="M2 2h1v1H2z"/></symbol>
        <symbol id="s-heart-empty" viewBox="0 0 8 8"><path fill="#07081A" d="M1 1h2v1h2V1h2v1h1v3H7v1H6v1H5v1H3V7H2V6H1V5H0V2h1z"/><path fill="#2C3478" d="M1 2h2v1h2V2h2v3H6v1H5v1H3V6H2V5H1z"/></symbol>
        <symbol id="s-skull" viewBox="0 0 8 8"><path fill="#07081A" d="M2 0h4v1h1v1h1v3H7v2H6v1H2V7H1V5H0V2h1V1h1z"/><path fill="#F4F4E8" d="M2 1h4v1h1v3H6v2H2V5H1V2h1z"/><path fill="#07081A" d="M2 3h1v1H2zM5 3h1v1H5zM3 6h1v1H3zM4 6h1v1H4z"/></symbol>
        <symbol id="s-trophy" viewBox="0 0 8 8"><path fill="#07081A" d="M1 0h6v1h1v2H7v1H6v1H5v1h1v2H2V6h1V5H2V4H1V3H0V1h1z"/><path fill="#FFD23F" d="M2 1h4v3H5v1H3V4H2z"/><path fill="#C99A10" d="M3 6h2v1H3z"/><path fill="#FFF3B0" d="M2 1h1v2H2z"/></symbol>
        <symbol id="s-shield" viewBox="0 0 12 12"><path fill="#07081A" d="M1 0h10v1h1v6h-1v2h-1v1H9v1H8v1H4v-1H3v-1H2V9H1V7H0V1h1z"/><path fill="#FF3D00" d="M1 1h10v6h-1v2H9v1H8v1H4v-1H3V9H2V7H1z"/><path fill="#FF8A5C" d="M2 2h2v4H2z"/><path fill="#FFD23F" d="M5 3h2v1h1v1h1v1H8v1H7v1H5V7H4V6H3V5h1V4h1z"/></symbol>
        <symbol id="s-arrow" viewBox="0 0 8 8"><path fill="#07081A" d="M3 0h2v1h1v1h1v1h1v2H7v1H6v1H5v1H3V6H0V2h3z"/><path fill="#3DDC84" d="M4 1h1v1h1v1h1v2H6v1H5v1H4V5H1V3h3z"/></symbol>
        <symbol id="s-cart" viewBox="0 0 8 8"><path fill="#F4F4E8" d="M0 1h2v1h6v3H2v1h5v1H1V2H0z"/><path fill="#FFD23F" d="M2 7h1v1H2zM6 7h1v1H6z"/></symbol>
        <symbol id="s-chat" viewBox="0 0 8 8"><path fill="#07081A" d="M0 1h8v5H3v1H2v1H1V6H0z"/><path fill="#F4F4E8" d="M1 2h6v3H1z"/><path fill="#07081A" d="M2 3h1v1H2zM4 3h1v1H4z"/></symbol>
        <symbol id="s-mask" viewBox="0 0 8 8"><path fill="#07081A" d="M0 2h8v4H5V5H3v1H0z"/><path fill="#FF3D00" d="M1 3h2v1H1zM5 3h2v1H5z"/></symbol>
    </defs>
</svg>

<a class="skip" href="#contenuto">Vai al contenuto</a>

<header class="nav">
    <div class="wrap nav__bar">
        <a class="mark" href="{{ route('home') }}" aria-label="Produce a Value, home"><svg class="sprite" aria-hidden="true"><use href="#s-coin"/></svg><span>PRODUCE A VALUE</span></a>
        <nav class="nav__links" aria-label="Principale">
            <a class="link" href="{{ route('servizi') }}">Servizi</a>
            <a class="link" href="{{ route('risultati') }}">Risultati</a>
            <a class="link" href="{{ route('garanzia') }}">Garanzia</a>
            <a class="btn btn--orange" href="{{ route('audit') }}">Audit gratuito</a>
        </nav>
    </div>
</header>

<main id="contenuto">

    <section class="hero" data-enter>
        <div class="wrap hero__grid">
            <div class="hero__copy">
                <p class="tag">Performance marketing per e-commerce e lead generation</p>
                <h1 class="hero__title"><span class="hl">+25% di ROAS</span> in 90 giorni. <em>O ti ridiamo la fee.</em></h1>
                <p class="hero__sub">Gestiamo Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è salito almeno del 25%, rimborsiamo tutto il costo agenzia. Scritto nel contratto.</p>
                <div class="hero__actions">
                    <a class="btn btn--orange" href="{{ route('audit') }}">Richiedi l’audit gratuito</a>
                    <a class="link" href="{{ route('risultati') }}">Guarda i risultati</a>
                </div>
            </div>
            <div class="stats-wrap">
                <aside class="box stats" aria-label="Risultati Concord Supply, primi 6 mesi">
                    <div class="stats__head"><span>CONCORD SUPPLY</span><span>PRIMI 6 MESI</span></div>
                    <div class="stats__coin"><svg class="sprite" aria-hidden="true"><use href="#s-coin"/></svg><p><span class="stats__num">$870.740</span><br><span class="stats__unit">di revenue</span></p></div>
                    <div class="meter">
                        <p class="meter__row"><span>ROAS globale</span><b>37</b></p>
                    </div>
                    <div class="meter">
                        <p class="meter__row"><span>Utile netto ante imposte</span><b>55%</b></p>
                        <div class="meter__bar" aria-hidden="true"><i style="--w:55%"></i></div>
                    </div>
                    <div class="meter">
                        <p class="meter__row"><span>Ordine medio</span><b>oltre $2.950</b></p>
                    </div>
                    <div class="meter">
                        <p class="meter__row"><span>Previsione primo anno</span><b>$1,7 mln</b></p>
                    </div>
                    <p class="stats__foot">Brand reale · numeri pubblicabili · nessun NDA</p>
                </aside>
            </div>
        </div>
    </section>

    <section class="sec--pain">
        <div class="wrap pain">
            <div>
                <p class="tag">Il problema</p>
                <h2 class="sec__title">Il tuo budget pubblicitario sta pagando <span>gli errori di qualcun altro.</span></h2>
                <div class="hearts" aria-hidden="true">
                    <svg class="sprite"><use href="#s-heart"/></svg><svg class="sprite"><use href="#s-heart"/></svg><svg class="sprite"><use href="#s-heart-empty"/></svg><svg class="sprite"><use href="#s-heart-empty"/></svg><svg class="sprite"><use href="#s-heart-empty"/></svg>
                </div>
            </div>
            <ol>
                @php
                    $pains = [
                        'Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.',
                        'Le creatività girano da mesi. Il CPM sale, il CTR scende, e la risposta è sempre «alziamo il budget».',
                        'Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.',
                        'Ogni tentativo di scalare finisce con il costo per acquisto raddoppiato.',
                    ];
                @endphp
                @foreach ($pains as $i => $p)
                    <li class="box"><svg class="sprite" aria-hidden="true"><use href="#s-skull"/></svg><p><span class="pain__n">{{ chr(65 + $i) }}</span>{{ $p }}</p></li>
                @endforeach
                <li class="box box--orange"><svg class="sprite" aria-hidden="true"><use href="#s-heart"/></svg><p><span class="pain__n">E</span>Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi. <strong>Questo è il punto che abbiamo eliminato.</strong></p></li>
            </ol>
        </div>
    </section>

    <section class="sec--paths">
        <div class="wrap">
            <p class="tag">Servizi · scegli il livello</p>
            <h2 class="sec__title">Scegli il tuo caso. <span>Ognuno ha la sua garanzia.</span></h2>
            <ul class="levels">
                @php $i = 0; $icons = ['s-cart', 's-chat', 's-mask']; $tones = ['box--yellow', '', 'box--green']; @endphp
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'marketing')
                    <li>
                        <a class="box lvl {{ $tones[$i] }}" href="{{ route('servizi.show', $slug) }}">
                            <span class="lvl__n">LIVELLO {{ $i + 1 }}</span>
                            <svg class="sprite" aria-hidden="true"><use href="#{{ $icons[$i] }}"/></svg>
                            <span class="lvl__for">{{ $s['nav'] }}</span>
                            <span class="lvl__title">{{ strip_tags($s['title']) }}</span>
                            <span class="lvl__note">{{ $s['nav_note'] }}</span>
                            <span class="lvl__go">Vedi il servizio</span>
                        </a>
                    </li>
                    @php $i++; @endphp
                @endforeach
            </ul>
            <a class="box dev" href="{{ route('servizi') }}">
                <span class="tag">Sviluppo su misura</span>
                <span class="dev__v">Funnel custom, ticketing per eventi, e-commerce Shopify o 100% custom.</span>
                <span class="link" style="pointer-events:none">Vedi tutti i servizi</span>
            </a>
        </div>
    </section>

    <section class="sec--cases">
        <div class="wrap">
            <p class="tag">Risultati · high score</p>
            <h2 class="sec__title">Risultati con nome, cognome <span>e sito.</span></h2>
            <p class="sec__lead">Niente «+300%» senza contesto: brand, periodo, cifra. Apri i siti e controlla.</p>
            <div class="cases">
                @foreach (array_values($cases) as $n => $case)
                    <article class="box case {{ ['', 'box--white', 'box--green', 'box--black'][$n % 4] }}">
                        <header class="case__head">
                            <h3 class="case__name">{{ $case['name'] }}</h3>
                            <span class="case__svc">{{ $case['service'] }}</span>
                        </header>
                        <p class="case__what">{{ $case['what'] }}</p>
                        <div class="case__score"><svg class="sprite" aria-hidden="true"><use href="#s-trophy"/></svg><p class="case__value">{{ $case['headline']['value'] }}</p></div>
                        <p class="case__label">{{ $case['headline']['label'] }}</p>
                        <dl class="case__rows">
                            @foreach (array_slice($case['rows'], 0, 3) as [$k, $v])
                                <div><dt>{{ $k }}</dt><dd>{{ $v }}</dd></div>
                            @endforeach
                        </dl>
                        <a class="link" href="{{ $case['url'] }}" target="_blank" rel="noopener">{{ $case['domain'] }} ↗</a>
                    </article>
                @endforeach
            </div>
            <p style="margin-top:36px"><a class="btn" href="{{ route('risultati') }}">Leggi i casi completi</a></p>
        </div>
    </section>

    <section class="sec--guarantee">
        <div class="wrap guar">
            <div class="shield" aria-hidden="true">
                <svg class="sprite" viewBox="0 0 12 12"><use href="#s-shield"/></svg>
                <p>+25%<small>o la fee torna a te</small></p>
            </div>
            <div class="box box--yellow guar__box">
                <p class="tag">Garanzia · power-up</p>
                <h2 class="sec__title" style="text-shadow:none">Se non portiamo il +25%, <span style="color:var(--orange)">la fee te la ridiamo.</span></h2>
                <p class="guar__body">Per gli e-commerce, rimborso totale dopo 90 giorni. Per la lead generation, lavoriamo gratis finché non ci arriviamo. Le condizioni le trovi scritte prima di firmare, non dopo.</p>
                <a class="btn btn--orange" href="{{ route('garanzia') }}">Leggi la garanzia</a>
            </div>
        </div>
    </section>

    <section class="sec--close">
        <div class="wrap close">
            <div class="box close__box">
                <p class="tag">Audit gratuito · valore 340 €</p>
                <h2 class="close__title">Almeno 10 errori nel tuo account. <span>Trovati prima della call, gratis.</span></h2>
                <p class="close__sub">Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget. Valore 340 €, per te zero.</p>
                <a class="btn btn--orange" href="{{ route('audit') }}">Richiedi l’audit gratuito</a>
                <p class="blinker" aria-hidden="true">PREMI START</p>
            </div>
            <p class="box box--white ps"><b>P.S.</b> Riassunto per chi è arrivato qui scorrendo: ti mostriamo almeno 10 errori gratis. Se poi lavoriamo insieme e il ROAS non sale del 25% in 90 giorni, la fee te la ridiamo. L’unico modo per perderci è continuare a pagare chi non garantisce niente.</p>
        </div>
    </section>

</main>

<footer class="foot">
    <div class="wrap">
        <div class="foot__cols">
            <div><a class="mark" href="{{ route('home') }}"><svg class="sprite" aria-hidden="true"><use href="#s-coin"/></svg><span>PRODUCE A VALUE</span></a></div>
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
</footer>

<script>
    requestAnimationFrame(() => document.querySelectorAll('[data-enter]').forEach(el => el.classList.add('is-in')));
</script>
</body>
</html>
