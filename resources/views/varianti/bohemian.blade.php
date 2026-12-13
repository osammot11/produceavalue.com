{{--
    Variante estetica: BOHEMIAN.
    Stessi contenuti della home (config/pav.php), solo lo stile cambia.
    Boho caldo e artigianale: terracotta, senape, salvia, crema, ruggine; motivi kilim in CSS/SVG, archi,
    forme organiche, nappe, foglie secche stilizzate. Fraunces morbido + Amatic SC per accenti + Karla.
    La terracotta (vicina all'arancio del brand) fa da primario. Niente foto.
--}}
@php
    $services = config('pav.services');
    $cases = config('pav.cases');
    $archColors = ['var(--terra)', 'var(--sage)', 'var(--mustard)'];
    $tagColors = ['var(--sand)', 'var(--sage-l)', 'var(--mustard-l)', 'var(--terra-l)'];
@endphp
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Bohemian — Produce a Value</title>
    <meta name="theme-color" content="#F4EADB">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght,SOFT@0,9..144,400..800,100;1,9..144,400..700,100&family=Amatic+SC:wght@700&family=Karla:wght@400;500;700&display=swap">
    <style>
        :root {
            --cream: #F4EADB;
            --sand: #EBD9BE;
            --terra: #C4532D;
            --terra-l: #E8B49B;
            --rust: #8E3A1F;
            --mustard: #D69E2E;
            --mustard-l: #EFD08C;
            --sage: #8C9A72;
            --sage-l: #C9D1B3;
            --ink: #3A2A20;
            --soft: #6B5646;
            --orange: #FF3D00;
            --pad: clamp(18px, 4.5vw, 64px);
            --max: 1220px;
            --display: "Fraunces", Georgia, serif;
            --accent: "Amatic SC", cursive;
            --text: "Karla", system-ui, sans-serif;
            --kilim: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='24' viewBox='0 0 48 24'%3E%3Cpath d='M0 12 12 0l12 12-12 12z' fill='%23C4532D'/%3E%3Cpath d='M24 12 36 0l12 12-12 12z' fill='%23D69E2E'/%3E%3Cpath d='M8 12l4-4 4 4-4 4z' fill='%23F4EADB'/%3E%3Cpath d='M32 12l4-4 4 4-4 4z' fill='%233A2A20'/%3E%3C/svg%3E");
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body { margin: 0; background: var(--cream); color: var(--ink); font: 400 17px/1.6 var(--text); -webkit-font-smoothing: antialiased; overflow-x: hidden;
            background-image: radial-gradient(rgba(142,58,31,.06) 1px, transparent 1.4px); background-size: 9px 9px; }
        a { color: inherit; }
        h1, h2, h3, p, ol, ul, dl, dd { margin: 0; padding: 0; }
        ol, ul { list-style: none; }
        :focus-visible { outline: 3px dashed var(--terra); outline-offset: 4px; }
        .skip { position: absolute; left: var(--pad); top: -60px; background: var(--ink); color: var(--cream); padding: 10px 14px; z-index: 100; }
        .skip:focus { top: 12px; }
        .wrap { position: relative; z-index: 1; width: 100%; max-width: calc(var(--max) + var(--pad) * 2); margin: 0 auto; padding: 0 var(--pad); }

        .kilim { height: 24px; background: var(--kilim) repeat-x; background-size: 48px 24px; }
        .accent { font: 700 clamp(26px, 2.2vw, 32px)/1 var(--accent); letter-spacing: .06em; color: var(--terra); }
        .leaf { position: absolute; pointer-events: none; color: var(--sage); }
        .leaf path { fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; }
        .blob { position: absolute; pointer-events: none; border-radius: 62% 38% 55% 45% / 48% 60% 40% 52%; }

        /* buttons and links */
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 12px; min-height: 54px; padding: 0 28px; border-radius: 999px; background: var(--terra); color: var(--cream); text-decoration: none; font: 700 16px/1 var(--text); letter-spacing: .03em; box-shadow: 0 4px 0 var(--rust); transition: transform .2s, box-shadow .2s, background .2s; }
        .btn:hover { background: #B4471F; transform: translateY(-2px); box-shadow: 0 6px 0 var(--rust); }
        .btn:active { transform: translateY(3px); box-shadow: 0 1px 0 var(--rust); }
        .btn svg { width: 18px; height: 18px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; }
        .btn--sage { background: var(--sage); box-shadow: 0 4px 0 #5f6b4a; }
        .btn--sage:hover { background: #7d8b63; box-shadow: 0 6px 0 #5f6b4a; }
        .link { display: inline-flex; align-items: center; min-height: 44px; font: italic 600 19px/1 var(--display); font-variation-settings: "SOFT" 100; color: var(--rust); text-decoration: underline; text-decoration-style: wavy; text-decoration-thickness: 1.5px; text-underline-offset: 6px; transition: color .2s; }
        .link:hover { color: var(--terra); }

        /* nav */
        .nav { position: sticky; top: 0; z-index: 50; background: rgba(244,234,219,.94); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); }
        .nav .kilim { height: 10px; background-size: 20px 10px; }
        .nav__bar { display: flex; align-items: center; justify-content: space-between; gap: 16px; height: 70px; }
        .mark { display: inline-flex; align-items: center; gap: 10px; text-decoration: none; white-space: nowrap; }
        .mark svg { width: 38px; height: 38px; }
        .mark span { font: 700 21px/1 var(--display); font-variation-settings: "SOFT" 100; }
        .nav__links { display: flex; align-items: center; gap: 30px; }
        .nav__links .l { display: inline-flex; align-items: center; min-height: 44px; text-decoration: none; font-weight: 700; font-size: 15px; }
        .nav__links .l:hover { color: var(--terra); }
        .nav .btn { min-height: 44px; padding: 0 20px; font-size: 14px; white-space: nowrap; }

        /* sections */
        main > section { position: relative; padding: clamp(80px, 12vh, 140px) 0; overflow: hidden; }
        @media (min-width: 900px) and (min-height: 700px) {
            main > section { min-height: 100svh; display: flex; align-items: center; }
            main > section.hero { min-height: calc(100svh - 80px); padding: clamp(28px, 4vh, 52px) 0; }
        }
        .sec__title { font: 600 clamp(36px, 4.2vw, 62px)/1.05 var(--display); font-variation-settings: "SOFT" 100; letter-spacing: -.015em; max-width: 18ch; margin-top: 10px; }
        .sec__title em { font-style: italic; font-weight: 500; color: var(--terra); }

        /* hero */
        .hero__grid { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr); gap: clamp(32px, 5vw, 72px); align-items: center; }
        .hero__title { font: 700 clamp(44px, min(5.6vw, 9vh), 86px)/1 var(--display); font-variation-settings: "SOFT" 100; letter-spacing: -.02em; margin: 12px 0 20px; }
        .hero__title em { display: block; font-style: italic; font-weight: 500; color: var(--terra); }
        .hero__sub { color: var(--soft); max-width: 50ch; font-size: clamp(16px, 1.3vw, 18px); }
        .hero__actions { display: flex; flex-wrap: wrap; align-items: center; gap: 18px 30px; margin-top: 28px; }
        .portal { position: relative; justify-self: center; width: min(100%, 420px); }
        .portal__arch { position: relative; padding: 70px 30px 28px; border-radius: 220px 220px 18px 18px; background: var(--sand); border: 3px solid var(--ink); overflow: hidden; }
        .portal__arch::before { content: ""; position: absolute; inset: 10px; border-radius: 210px 210px 12px 12px; border: 2px dashed rgba(58,42,32,.4); pointer-events: none; }
        .portal__sun { position: absolute; left: 50%; top: 22px; width: 64px; height: 64px; margin-left: -32px; border-radius: 50%; background: var(--terra); }
        .portal__sun::after { content: ""; position: absolute; inset: -12px; border-radius: 50%; border: 2px dashed var(--terra); }
        .portal__head { position: relative; text-align: center; font: 700 26px/1 var(--accent); letter-spacing: .08em; margin-top: 48px; }
        .portal__num { display: block; text-align: center; font: 700 clamp(44px, 4.2vw, 62px)/1 var(--display); font-variation-settings: "SOFT" 100; color: var(--rust); margin-top: 6px; }
        .portal__unit { display: block; text-align: center; font-style: italic; color: var(--soft); }
        .portal dl { margin-top: 16px; }
        .portal dl div { display: flex; justify-content: space-between; gap: 12px; padding: 7px 0; border-top: 1.5px dotted rgba(58,42,32,.45); font-size: 15px; }
        .portal dd { font-weight: 700; text-align: right; }
        .portal__foot { margin-top: 10px; text-align: center; font-size: 12px; letter-spacing: .08em; text-transform: uppercase; color: var(--soft); }
        .tassels { display: flex; justify-content: space-around; padding: 0 30px; margin-top: -2px; }
        .tassels span { width: 10px; height: 46px; background: linear-gradient(var(--ink) 0 8px, transparent 8px), repeating-linear-gradient(90deg, var(--terra) 0 2px, transparent 2px 3px); border-radius: 0 0 4px 4px; transform-origin: top; animation: sway 4.5s ease-in-out infinite; }
        .tassels span:nth-child(even) { background: linear-gradient(var(--ink) 0 8px, transparent 8px), repeating-linear-gradient(90deg, var(--mustard) 0 2px, transparent 2px 3px); animation-delay: -1.5s; }
        @keyframes sway { 0%, 100% { transform: rotate(-4deg); } 50% { transform: rotate(4deg); } }

        /* entrance */
        .js [data-enter] .hero__copy, .js [data-enter] .portal { opacity: 0; }
        .js .is-in[data-enter] .hero__copy { animation: rise .9s cubic-bezier(.2,.8,.2,1) both; }
        .js .is-in[data-enter] .portal { animation: rise .9s .2s cubic-bezier(.2,.8,.2,1) both; }
        @keyframes rise { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: none; } }

        /* pain */
        .sec--pain { background: var(--sand); }
        .sec--pain::before, .sec--pain::after { content: ""; position: absolute; left: 0; right: 0; height: 24px; background: var(--kilim) repeat-x; background-size: 48px 24px; }
        .sec--pain::before { top: 0; } .sec--pain::after { bottom: 0; }
        .pain { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.4fr); gap: clamp(32px, 5vw, 72px); align-items: center; }
        .pebbles { display: grid; gap: 14px; }
        .pebble { display: grid; grid-template-columns: 54px minmax(0, 1fr); gap: 16px; align-items: center; padding: 16px 22px 16px 14px; background: var(--cream); border: 2px solid var(--ink); border-radius: 40px 18px 40px 18px; transition: transform .25s; }
        .pebble:nth-child(even) { border-radius: 18px 40px 18px 40px; margin-left: 24px; }
        .pebble:hover { transform: translateX(6px); }
        .pebble__n { display: grid; place-items: center; width: 54px; height: 54px; border-radius: 50%; background: var(--c, var(--mustard-l)); border: 2px solid var(--ink); font: 700 30px/1 var(--accent); }
        .pebble--last { background: var(--ink); color: var(--cream); }
        .pebble--last .pebble__n { background: var(--terra); color: var(--cream); border-color: var(--cream); }
        .pebble--last strong { color: var(--mustard-l); }

        /* paths: arches */
        .paths { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 26px; margin-top: 48px; }
        .arch { display: flex; flex-direction: column; height: 100%; padding: 80px 28px 28px; border-radius: 200px 200px 22px 22px; background: var(--a); color: var(--cream); text-decoration: none; position: relative; overflow: hidden; transition: transform .3s; }
        .arch::before { content: ""; position: absolute; left: 50%; top: 22px; width: 44px; height: 44px; margin-left: -22px; border-radius: 50%; border: 2px solid currentColor; opacity: .7; }
        .arch:hover { transform: translateY(-6px); }
        .arch--mustard { color: var(--ink); }
        .arch__for { font: 700 26px/1 var(--accent); letter-spacing: .08em; text-align: center; }
        .arch__title { font: 600 clamp(24px, 2.2vw, 31px)/1.1 var(--display); font-variation-settings: "SOFT" 100; margin-top: 14px; text-align: center; }
        .arch__note { text-align: center; margin-top: 12px; font-weight: 500; opacity: .9; }
        .arch__go { margin-top: auto; padding-top: 22px; text-align: center; font: italic 600 18px/1 var(--display); text-decoration: underline wavy; text-underline-offset: 6px; }
        .dev { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px 26px; margin-top: 30px; padding: 18px 26px; border: 2px dashed var(--ink); border-radius: 999px; text-decoration: none; transition: background .2s; }
        .dev:hover { background: var(--sand); }
        .dev__v { font: italic 500 20px/1.3 var(--display); flex: 1; min-width: 220px; }

        /* cases: tags on a string */
        .string { position: relative; margin-top: 56px; }
        .string::before { content: ""; position: absolute; left: -2%; right: -2%; top: 0; height: 40px; border-top: 2px solid var(--soft); border-radius: 50%; }
        .cases { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 20px; }
        .tag { position: relative; margin-top: 46px; padding: 30px 18px 20px; background: var(--t); border: 2px solid var(--ink); border-radius: 14px 14px 16px 16px; transform-origin: top center; transform: rotate(var(--r)); transition: transform .4s; }
        .tag:hover { transform: rotate(0); }
        .tag::before { content: ""; position: absolute; top: 10px; left: 50%; width: 14px; height: 14px; margin-left: -7px; border-radius: 50%; background: var(--cream); border: 2px solid var(--ink); }
        .tag::after { content: ""; position: absolute; top: -40px; left: 50%; width: 2px; height: 52px; background: var(--soft); }
        .tag__name { font: 700 21px/1.1 var(--display); font-variation-settings: "SOFT" 100; margin-top: 10px; }
        .tag__svc { font: 700 20px/1 var(--accent); letter-spacing: .06em; color: var(--rust); margin-top: 6px; }
        .tag__what { font-size: 14px; color: var(--soft); margin-top: 6px; }
        .tag__value { display: block; font: 700 clamp(30px, 2.6vw, 40px)/1 var(--display); font-variation-settings: "SOFT" 100; margin-top: 16px; overflow-wrap: anywhere; }
        .tag__label { display: block; font-size: 14px; margin-top: 6px; }
        .tag__rows { margin-top: 12px; }
        .tag__rows div { display: flex; justify-content: space-between; gap: 8px; padding: 6px 0; border-top: 1.5px dotted rgba(58,42,32,.45); font-size: 13px; }
        .tag__rows dd { font-weight: 700; text-align: right; }
        .tag .link { font-size: 15px; overflow-wrap: anywhere; word-break: break-word; }

        /* guarantee */
        .sec--guarantee { background: var(--terra); color: var(--cream); }
        .sec--guarantee .sec__title em { color: var(--mustard-l); }
        .sec--guarantee .accent { color: var(--mustard-l); }
        .guar { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.2fr); gap: clamp(32px, 5vw, 72px); align-items: center; }
        .medal { justify-self: center; position: relative; width: min(100%, 380px); aspect-ratio: 1; display: grid; place-items: center; text-align: center; }
        .medal svg { position: absolute; inset: 0; width: 100%; height: 100%; animation: turn 60s linear infinite; }
        @keyframes turn { to { transform: rotate(360deg); } }
        .medal__big { position: relative; font: 700 clamp(56px, 5.6vw, 84px)/1 var(--display); font-variation-settings: "SOFT" 100; color: var(--ink); }
        .medal__small { position: relative; font: 700 26px/1 var(--accent); letter-spacing: .06em; color: var(--rust); margin-top: 4px; }
        .guar__body { margin: 22px 0 28px; max-width: 48ch; font-size: 18px; }
        .sec--guarantee .btn { background: var(--cream); color: var(--ink); box-shadow: 0 4px 0 var(--rust); }
        .sec--guarantee .btn:hover { background: #fff; }

        /* close */
        .close { text-align: center; display: flex; flex-direction: column; align-items: center; }
        .close__title { font: 700 clamp(40px, 5.2vw, 78px)/1.02 var(--display); font-variation-settings: "SOFT" 100; letter-spacing: -.02em; max-width: 15ch; margin: 10px 0 20px; }
        .close__title em { display: block; font-style: italic; font-weight: 500; color: var(--terra); }
        .close__sub { color: var(--soft); max-width: 50ch; margin-bottom: 32px; }
        .ps { position: relative; margin-top: 56px; max-width: 660px; text-align: left; padding: 26px 30px; background: var(--sage-l); border: 2px solid var(--ink); border-radius: 30px 10px 30px 10px; }
        .ps b { font: 700 30px/1 var(--accent); color: var(--rust); margin-right: 8px; }

        /* footer */
        .foot { background: var(--ink); color: var(--cream); padding: 0 0 72px; }
        .foot .kilim { margin-bottom: 52px; }
        .foot__cols { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 28px; }
        .foot .mark span { color: var(--cream); }
        .foot__h { font: 700 24px/1 var(--accent); letter-spacing: .06em; color: var(--mustard-l); margin-bottom: 10px; }
        .foot nav a { display: block; padding: 5px 0; text-decoration: none; font-size: 15px; }
        .foot nav a:hover { color: var(--terra-l); }
        .foot__legal { display: flex; flex-wrap: wrap; gap: 6px 22px; margin-top: 40px; padding-top: 16px; border-top: 1px dashed rgba(244,234,219,.35); font-size: 13px; color: rgba(244,234,219,.75); }

        @media (max-width: 1080px) {
            .paths { grid-template-columns: minmax(0, 1fr); max-width: 560px; }
            .cases { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .string::before { display: none; }
        }
        @media (max-width: 899px) {
            .nav__links .l { display: none; }
            .hero__grid, .pain, .guar { grid-template-columns: minmax(0, 1fr); }
            .portal { margin-top: 20px; }
            .pebble:nth-child(even) { margin-left: 0; }
            .medal { width: min(76vw, 320px); }
            .foot__cols { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .foot__cols > div:first-child { grid-column: 1 / -1; }
        }
        @media (max-width: 560px) {
            .mark span { font-size: 18px; }
            .nav .btn { padding: 0 14px; }
            .hero__actions .btn, .close .btn { width: 100%; }
            .cases { grid-template-columns: minmax(0, 1fr); }
            .dev { border-radius: 26px; }
            .tag { --r: 0deg !important; transform: rotate(calc(var(--r) * 0)); }
            .tag:nth-child(odd) { transform: rotate(-1deg); } .tag:nth-child(even) { transform: rotate(1deg); }
            .hero .leaf { display: none; }
            .medal__big { font-size: 58px; }
            .foot nav a { padding: 10px 0; }
            .foot__legal a { display: inline-flex; align-items: center; min-height: 44px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .js [data-enter] .hero__copy, .js [data-enter] .portal { opacity: 1; }
        }
    </style>
    <script>document.documentElement.classList.add('js');</script>
</head>
<body>
<a class="skip" href="#contenuto">Vai al contenuto</a>

<header class="nav">
    <div class="kilim" aria-hidden="true"></div>
    <div class="wrap nav__bar">
        <a class="mark" href="{{ route('home') }}" aria-label="Produce a Value, home">
            <svg viewBox="0 0 40 40" aria-hidden="true"><circle cx="20" cy="20" r="18" fill="#C4532D"/><path d="M20 6v28M6 20h28M10 10l20 20M30 10 10 30" stroke="#F4EADB" stroke-width="2"/><circle cx="20" cy="20" r="6" fill="#D69E2E" stroke="#3A2A20" stroke-width="2"/></svg>
            <span>Produce a Value</span>
        </a>
        <nav class="nav__links" aria-label="Principale">
            <a class="l" href="{{ route('servizi') }}">Servizi</a>
            <a class="l" href="{{ route('risultati') }}">Risultati</a>
            <a class="l" href="{{ route('garanzia') }}">Garanzia</a>
            <a class="btn" href="{{ route('audit') }}">Audit gratuito</a>
        </nav>
    </div>
</header>

<main id="contenuto">

    <section class="hero" data-enter>
        <span class="blob" style="width:38vw;height:38vw;right:-12vw;top:-10vw;background:var(--mustard-l);opacity:.55" aria-hidden="true"></span>
        <span class="blob" style="width:22vw;height:22vw;left:-8vw;bottom:-6vw;background:var(--sage-l);opacity:.7" aria-hidden="true"></span>
        <svg class="leaf" style="left:2%;top:12%;width:90px;height:160px" viewBox="0 0 90 160" aria-hidden="true"><path d="M45 158C45 110 40 60 46 4M46 30c-14-6-26-2-32 6 10 6 24 6 32-6zM46 30c14-8 26-6 32 2-10 6-24 8-32-2zM45 62c-16-6-28-2-34 8 12 6 26 4 34-8zM45 62c16-8 28-4 34 4-12 8-26 8-34-4zM44 96c-16-4-28 0-32 10 12 4 26 2 32-10zM44 96c16-6 28-2 32 8-12 6-26 4-32-8z"/></svg>
        <div class="wrap hero__grid">
            <div class="hero__copy">
                <p class="accent">Performance marketing per e-commerce e lead generation</p>
                <h1 class="hero__title">+25% di ROAS in 90&nbsp;giorni. <em>O ti ridiamo la fee.</em></h1>
                <p class="hero__sub">Gestiamo Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è salito almeno del 25%, rimborsiamo tutto il costo agenzia. Scritto nel contratto.</p>
                <div class="hero__actions">
                    <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
                    <a class="link" href="{{ route('risultati') }}">Guarda i risultati</a>
                </div>
            </div>
            <aside class="portal" aria-label="Risultati Concord Supply, primi 6 mesi">
                <div class="portal__arch">
                    <span class="portal__sun" aria-hidden="true"></span>
                    <p class="portal__head">Concord Supply · Primi 6 mesi</p>
                    <p><span class="portal__num">$870.740</span><span class="portal__unit">di revenue</span></p>
                    <dl>
                        <div><dt>ROAS globale</dt><dd>37</dd></div>
                        <div><dt>Ordine medio</dt><dd>oltre $2.950</dd></div>
                        <div><dt>Utile netto ante imposte</dt><dd>55%</dd></div>
                        <div><dt>Previsione primo anno</dt><dd>$1,7 mln</dd></div>
                    </dl>
                    <p class="portal__foot">Brand reale · numeri pubblicabili · nessun NDA</p>
                </div>
                <div class="tassels" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span><span></span><span></span></div>
            </aside>
        </div>
    </section>

    <section class="sec--pain">
        <div class="wrap pain">
            <div>
                <p class="accent">Il problema</p>
                <h2 class="sec__title">Il tuo budget pubblicitario sta pagando <em>gli errori di qualcun altro.</em></h2>
            </div>
            <ol class="pebbles">
                <li class="pebble" style="--c: var(--mustard-l)"><span class="pebble__n">A</span><p>Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.</p></li>
                <li class="pebble" style="--c: var(--sage-l)"><span class="pebble__n">B</span><p>Le creatività girano da mesi. Il CPM sale, il CTR scende, e la risposta è sempre «alziamo il budget».</p></li>
                <li class="pebble" style="--c: var(--terra-l)"><span class="pebble__n">C</span><p>Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.</p></li>
                <li class="pebble" style="--c: var(--mustard-l)"><span class="pebble__n">D</span><p>Ogni tentativo di scalare finisce con il costo per acquisto raddoppiato.</p></li>
                <li class="pebble pebble--last"><span class="pebble__n">E</span><p>Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi. <strong>Questo è il punto che abbiamo eliminato.</strong></p></li>
            </ol>
        </div>
    </section>

    <section class="sec--paths">
        <svg class="leaf" style="right:3%;top:8%;width:90px;height:160px;color:var(--mustard);transform:scaleX(-1)" viewBox="0 0 90 160" aria-hidden="true"><path d="M45 158C45 110 40 60 46 4M46 30c-14-6-26-2-32 6 10 6 24 6 32-6zM46 30c14-8 26-6 32 2-10 6-24 8-32-2zM45 62c-16-6-28-2-34 8 12 6 26 4 34-8zM45 62c16-8 28-4 34 4-12 8-26 8-34-4z"/></svg>
        <div class="wrap">
            <p class="accent">Servizi</p>
            <h2 class="sec__title">Scegli il tuo caso. <em>Ognuno ha la sua garanzia.</em></h2>
            <ul class="paths">
                @php $i = 0; @endphp
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'marketing')
                    <li>
                        <a class="arch {{ $i === 2 ? 'arch--mustard' : '' }}" style="--a: {{ $archColors[$i % 3] }}" href="{{ route('servizi.show', $slug) }}">
                            <span class="arch__for">{{ $s['nav'] }}</span>
                            <span class="arch__title">{{ strip_tags($s['title']) }}</span>
                            <span class="arch__note">{{ $s['nav_note'] }}</span>
                            <span class="arch__go">Vedi il servizio</span>
                        </a>
                    </li>
                    @php $i++; @endphp
                @endforeach
            </ul>
            <a class="dev" href="{{ route('servizi') }}">
                <span class="accent">Sviluppo su misura</span>
                <span class="dev__v">Funnel custom, ticketing per eventi, e-commerce Shopify o 100% custom.</span>
                <span class="link">Vedi tutti i servizi</span>
            </a>
        </div>
    </section>

    <section class="sec--cases">
        <div class="wrap">
            <p class="accent">Risultati</p>
            <h2 class="sec__title">Risultati con nome, cognome <em>e sito.</em></h2>
            <p style="margin-top:14px;max-width:46ch;color:var(--soft)">Niente «+300%» senza contesto: brand, periodo, cifra. Apri i siti e controlla.</p>
            <div class="string">
                <div class="cases">
                    @php $rots = [-3, 2, -2, 3]; @endphp
                    @foreach (array_values($cases) as $n => $case)
                        <article class="tag" style="--t: {{ $tagColors[$n % 4] }}; --r: {{ $rots[$n % 4] }}deg">
                            <h3 class="tag__name">{{ $case['name'] }}</h3>
                            <p class="tag__svc">{{ $case['service'] }}</p>
                            <p class="tag__what">{{ $case['what'] }}</p>
                            <p><span class="tag__value">{{ $case['headline']['value'] }}</span><span class="tag__label">{{ $case['headline']['label'] }}</span></p>
                            <dl class="tag__rows">
                                @foreach (array_slice($case['rows'], 0, 3) as [$k, $v])
                                    <div><dt>{{ $k }}</dt><dd>{{ $v }}</dd></div>
                                @endforeach
                            </dl>
                            <a class="link" href="{{ $case['url'] }}" target="_blank" rel="noopener">{{ $case['domain'] }} ↗</a>
                        </article>
                    @endforeach
                </div>
            </div>
            <p style="margin-top:44px"><a class="btn btn--sage" href="{{ route('risultati') }}">Leggi i casi completi</a></p>
        </div>
    </section>

    <section class="sec--guarantee">
        <div class="wrap guar">
            <div class="medal" aria-hidden="true">
                <svg viewBox="0 0 200 200">
                    <circle cx="100" cy="100" r="96" fill="#D69E2E" stroke="#3A2A20" stroke-width="3"/>
                    <g fill="#F4EADB" stroke="#3A2A20" stroke-width="2">
                        @for ($k = 0; $k < 12; $k++)
                            <path d="M100 8 112 30 100 40 88 30z" transform="rotate({{ $k * 30 }} 100 100)"/>
                        @endfor
                    </g>
                    <circle cx="100" cy="100" r="62" fill="#F4EADB" stroke="#3A2A20" stroke-width="3"/>
                    <circle cx="100" cy="100" r="54" fill="none" stroke="#C4532D" stroke-width="2" stroke-dasharray="4 6"/>
                </svg>
                <div><p class="medal__big">+25%</p><p class="medal__small">o la fee torna</p></div>
            </div>
            <div>
                <p class="accent">Garanzia</p>
                <h2 class="sec__title">Se non portiamo il +25%, <em>la fee te la ridiamo.</em></h2>
                <p class="guar__body">Per gli e-commerce, rimborso totale dopo 90 giorni. Per la lead generation, lavoriamo gratis finché non ci arriviamo. Le condizioni le trovi scritte prima di firmare, non dopo.</p>
                <a class="btn" href="{{ route('garanzia') }}">Leggi la garanzia</a>
            </div>
        </div>
    </section>

    <section class="sec--close">
        <span class="blob" style="width:30vw;height:30vw;left:-10vw;top:10%;background:var(--terra-l);opacity:.5" aria-hidden="true"></span>
        <span class="blob" style="width:26vw;height:26vw;right:-8vw;bottom:5%;background:var(--sage-l);opacity:.7" aria-hidden="true"></span>
        <div class="wrap close">
            <p class="accent">Audit gratuito · valore 340 €</p>
            <h2 class="close__title">Almeno 10 errori nel tuo account. <em>Trovati prima della call, gratis.</em></h2>
            <p class="close__sub">Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget. Valore 340 €, per te zero.</p>
            <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
            <p class="ps"><b>P.S.</b> Riassunto per chi è arrivato qui scorrendo: ti mostriamo almeno 10 errori gratis. Se poi lavoriamo insieme e il ROAS non sale del 25% in 90 giorni, la fee te la ridiamo. L’unico modo per perderci è continuare a pagare chi non garantisce niente.</p>
        </div>
    </section>

</main>

<footer class="foot">
    <div class="kilim" aria-hidden="true"></div>
    <div class="wrap">
        <div class="foot__cols">
            <div><a class="mark" href="{{ route('home') }}"><svg viewBox="0 0 40 40" aria-hidden="true"><circle cx="20" cy="20" r="18" fill="#C4532D"/><path d="M20 6v28M6 20h28M10 10l20 20M30 10 10 30" stroke="#F4EADB" stroke-width="2"/><circle cx="20" cy="20" r="6" fill="#D69E2E" stroke="#3A2A20" stroke-width="2"/></svg><span>Produce a Value</span></a></div>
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
