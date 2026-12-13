{{--
    Variante estetica: SCRAPBOOK.
    Stessi contenuti della home (config/pav.php), solo lo stile cambia.
    Fondo cartoncino kraft, ritagli di carta con bordi strappati, nastro washi, post-it,
    biglietti, timbri, scarabocchi a pennarello in SVG. Caveat / Permanent Marker per la mano,
    Courier Prime per la macchina da scrivere, Fraunces per i titoli stampati. Niente foto.
--}}
@php
    $services = config('pav.services');
    $cases = config('pav.cases');
    $noteColors = ['#FFF27A', '#FFC9DE', '#BDEBFF', '#C9F2B0', '#FFD8A8'];
    $tilts = [-2.2, 1.6, -1.2, 2.4, -1.8, 1.1];
@endphp
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Scrapbook — Produce a Value</title>
    <meta name="theme-color" content="#C9A679">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Caveat:wght@500;700&family=Permanent+Marker&family=Courier+Prime:wght@400;700&family=Fraunces:opsz,wght@9..144,600;9..144,800&display=swap">
    <style>
        :root {
            --kraft: #CDAE83;
            --kraft-d: #B8956A;
            --paper: #FFFDF6;
            --lined: #FBF7EC;
            --ink: #23201C;
            --pen: #1E3FAE;
            --marker: #FF3D00;
            --pad: clamp(16px, 4vw, 56px);
            --max: 1240px;
            --hand: "Caveat", cursive;
            --marker-f: "Permanent Marker", cursive;
            --type: "Courier Prime", ui-monospace, monospace;
            --print: "Fraunces", Georgia, serif;
            --lift: 0 1px 1px rgba(0,0,0,.12), 0 8px 18px -8px rgba(60,40,10,.45);
            --torn: polygon(0% 2%, 4% 0%, 9% 2%, 14% .5%, 20% 2.4%, 26% .4%, 32% 2%, 38% .6%, 45% 2.2%, 51% .3%, 58% 2%, 64% .5%, 71% 2.3%, 77% .4%, 84% 2%, 90% .6%, 96% 2.2%, 100% .8%, 100% 98%, 96% 100%, 91% 98.2%, 85% 99.6%, 79% 97.8%, 73% 99.7%, 66% 98%, 60% 99.5%, 53% 97.9%, 47% 99.6%, 40% 98%, 34% 99.7%, 27% 98.1%, 21% 99.6%, 14% 97.9%, 8% 99.6%, 3% 98.2%, 0% 99.4%);
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body {
            margin: 0; color: var(--ink); font: 400 17px/1.55 var(--type); -webkit-font-smoothing: antialiased; overflow-x: hidden;
            background-color: var(--kraft);
            background-image:
                radial-gradient(rgba(90,60,20,.10) 1px, transparent 1.2px),
                radial-gradient(rgba(255,255,255,.08) 1px, transparent 1.2px);
            background-size: 7px 7px, 11px 11px;
            background-position: 0 0, 3px 5px;
        }
        a { color: inherit; }
        h1, h2, h3, p, ol, ul, dl, dd { margin: 0; padding: 0; }
        ol, ul { list-style: none; }
        :focus-visible { outline: 3px dashed var(--pen); outline-offset: 4px; }
        .skip { position: absolute; left: var(--pad); top: -60px; background: var(--ink); color: #fff; padding: 10px 14px; z-index: 100; }
        .skip:focus { top: 12px; }
        .wrap { width: 100%; max-width: calc(var(--max) + var(--pad) * 2); margin: 0 auto; padding: 0 var(--pad); }

        /* building blocks */
        .paper { position: relative; background: var(--paper); box-shadow: var(--lift); }
        .torn { clip-path: var(--torn); filter: drop-shadow(0 6px 8px rgba(60,40,10,.35)); box-shadow: none; }
        .lined { background: var(--lined) repeating-linear-gradient(transparent 0 31px, rgba(30,63,174,.16) 31px 32px); background-position: 0 14px; }
        .lined::before { content: ""; position: absolute; top: 0; bottom: 0; left: 44px; width: 2px; background: rgba(255,61,0,.35); }
        .tape { position: absolute; width: 110px; height: 30px; background: rgba(255, 242, 122, .78); box-shadow: 0 1px 2px rgba(0,0,0,.12); z-index: 2;
            -webkit-mask-image: linear-gradient(90deg, transparent 0 3px, #000 3px calc(100% - 3px), transparent calc(100% - 3px)); mask-image: linear-gradient(90deg, transparent 0 3px, #000 3px calc(100% - 3px), transparent calc(100% - 3px)); }
        .tape--stripe { background: repeating-linear-gradient(45deg, rgba(255,201,222,.85) 0 8px, rgba(255,255,255,.75) 8px 16px); }
        .tape--blue { background: rgba(189,235,255,.82); }
        .tape--tl { top: -12px; left: -18px; transform: rotate(-32deg); }
        .tape--tr { top: -12px; right: -18px; transform: rotate(30deg); }
        .tape--top { top: -15px; left: 50%; transform: translateX(-50%) rotate(-3deg); }
        .hand { font-family: var(--hand); font-weight: 700; }
        .marker { font-family: var(--marker-f); font-weight: 400; }
        .label { display: inline-block; font: 700 13px/1 var(--type); text-transform: uppercase; letter-spacing: .12em; background: var(--ink); color: var(--paper); padding: 7px 10px 6px; transform: rotate(-1.5deg); }
        .scribble { position: absolute; pointer-events: none; color: var(--marker); }
        .scribble path { fill: none; stroke: currentColor; stroke-width: 3; stroke-linecap: round; stroke-linejoin: round; }

        /* buttons and links */
        .btn { position: relative; display: inline-flex; align-items: center; gap: 12px; min-height: 56px; padding: 0 26px; background: var(--marker); color: #fff; text-decoration: none; font: 400 20px/1 var(--marker-f); transform: rotate(-1.5deg); box-shadow: 3px 4px 0 var(--ink); clip-path: polygon(0 6%, 3% 0, 97% 3%, 100% 0, 98% 94%, 100% 100%, 2% 97%, 0 100%); transition: transform .2s; }
        .btn:hover { transform: rotate(0deg) scale(1.04); }
        .btn:active { transform: rotate(0) scale(.97); }
        .btn--ink { background: var(--ink); box-shadow: 3px 4px 0 var(--marker); }
        .link { display: inline-flex; align-items: center; min-height: 44px; font: 700 26px/1 var(--hand); color: var(--pen); text-decoration: none; background: linear-gradient(var(--pen), var(--pen)) 0 calc(100% - 8px) / 100% 2px no-repeat; transition: background-size .25s; }
        .link:hover { background-size: 0 2px; background-position: 100% calc(100% - 8px); }

        /* nav */
        .nav { position: sticky; top: 0; z-index: 50; background: var(--kraft-d); box-shadow: 0 4px 10px -6px rgba(0,0,0,.35); }
        .nav::after { content: ""; position: absolute; left: 0; right: 0; bottom: -7px; height: 8px; background: var(--kraft-d); clip-path: polygon(0 0, 100% 0, 100% 40%, 96% 90%, 91% 30%, 86% 80%, 80% 20%, 74% 85%, 68% 35%, 62% 90%, 55% 25%, 49% 80%, 43% 30%, 37% 95%, 31% 25%, 25% 80%, 19% 35%, 13% 90%, 7% 30%, 3% 75%, 0 40%); }
        .nav__bar { display: flex; align-items: center; justify-content: space-between; height: 72px; gap: 16px; }
        .mark { display: inline-flex; align-items: center; gap: 10px; text-decoration: none; }
        .mark b { font: 400 24px/1 var(--marker-f); background: var(--paper); padding: 6px 12px 4px; transform: rotate(-3deg); box-shadow: var(--lift); }
        .mark span { font: 700 26px/1 var(--hand); }
        .nav__links { display: flex; align-items: center; gap: 28px; }
        .nav__links .link { font-size: 24px; color: var(--ink); background-image: linear-gradient(var(--ink), var(--ink)); background-size: 0 2px; }
        .nav__links .link:hover { background-size: 100% 2px; background-position: 0 calc(100% - 8px); }
        .nav .btn { min-height: 46px; font-size: 17px; padding: 0 18px; }

        /* sections */
        main > section { position: relative; padding: clamp(80px, 12vh, 130px) 0; overflow: hidden; }
        @media (min-width: 900px) and (min-height: 700px) {
            main > section { min-height: 100svh; display: flex; align-items: center; }
            main > section.hero { min-height: calc(100svh - 72px); padding: clamp(40px, 6vh, 64px) 0; }
        }
        .sec__title { font: 800 clamp(38px, 4.4vw, 64px)/1.02 var(--print); letter-spacing: -.02em; max-width: 18ch; margin-top: 18px; }
        .sec__title .hand { font-size: 1.12em; color: var(--marker); letter-spacing: 0; line-height: .9; }

        /* hero */
        .hero__grid { display: grid; grid-template-columns: minmax(0, 1.3fr) minmax(0, 1fr); gap: clamp(32px, 5vw, 72px); align-items: center; }
        .hero__note { padding: clamp(28px, 3.2vw, 48px) clamp(24px, 3vw, 44px) clamp(28px, 3vw, 40px) clamp(60px, 5.5vw, 78px); transform: rotate(-1deg); }
        .hero__title { font: 800 clamp(44px, min(5.6vw, 9vh), 84px)/.98 var(--print); letter-spacing: -.025em; margin: 18px 0 18px; }
        .hero__title .hl { background: linear-gradient(transparent 55%, rgba(255,242,122,.95) 55% 92%, transparent 92%); padding: 0 .06em; }
        .hero__title .hand { display: block; font-size: 1.08em; line-height: .95; color: var(--marker); letter-spacing: 0; transform: rotate(-1.5deg); transform-origin: left; margin-top: .08em; }
        .hero__sub { font-size: clamp(16px, 1.25vw, 18px); max-width: 50ch; }
        .hero__actions { display: flex; flex-wrap: wrap; align-items: center; gap: 22px 32px; margin-top: 26px; }
        .hero__circle { right: -10px; top: 92px; width: 56%; height: 120px; }

        .ticket { position: relative; padding: 26px 26px 22px; background: #FFF5E1; transform: rotate(2.4deg); box-shadow: var(--lift);
            -webkit-mask: radial-gradient(circle 12px at 0 50%, transparent 98%, #000) left / 51% 100% no-repeat, radial-gradient(circle 12px at 100% 50%, transparent 98%, #000) right / 51% 100% no-repeat;
            mask: radial-gradient(circle 12px at 0 50%, transparent 98%, #000) left / 51% 100% no-repeat, radial-gradient(circle 12px at 100% 50%, transparent 98%, #000) right / 51% 100% no-repeat; }
        .ticket__head { display: flex; justify-content: space-between; font: 700 13px/1.3 var(--type); text-transform: uppercase; letter-spacing: .08em; border-bottom: 2px dashed rgba(35,32,28,.45); padding-bottom: 12px; }
        .ticket__num { display: block; font: 800 clamp(44px, 4.4vw, 68px)/1 var(--print); margin-top: 16px; letter-spacing: -.02em; }
        .ticket__unit { font: 700 26px/1 var(--hand); color: var(--pen); }
        .ticket dl { margin-top: 14px; }
        .ticket dl div { display: flex; justify-content: space-between; gap: 12px; padding: 7px 0; border-top: 1px dotted rgba(35,32,28,.4); font-size: 15px; }
        .ticket dd { font-weight: 700; }
        .ticket__foot { margin-top: 12px; font-size: 12px; text-transform: uppercase; letter-spacing: .06em; color: #6b5e4c; }
        .ticket-wrap { position: relative; }
        .stamp { position: absolute; display: grid; place-items: center; text-align: center; width: 120px; height: 120px; border: 3px solid var(--marker); border-radius: 50%; color: var(--marker); font: 400 15px/1.05 var(--marker-f); text-transform: uppercase; transform: rotate(-14deg); opacity: .85; box-shadow: inset 0 0 0 5px var(--paper), inset 0 0 0 7px var(--marker); background: rgba(255,253,246,.0); mix-blend-mode: multiply; }
        .stamp--hero { right: -34px; bottom: -84px; }
        .ticket-wrap .hand-note { position: absolute; left: -10px; top: -58px; font: 700 26px/1.05 var(--hand); color: var(--paper); transform: rotate(-6deg); }
        .ticket-wrap .hand-note svg { width: 54px; height: 40px; vertical-align: middle; }
        .ticket-wrap .hand-note path { fill: none; stroke: var(--paper); stroke-width: 2.5; stroke-linecap: round; }

        /* entrance, once: pieces dropped on the page */
        .js [data-enter] .hero__note, .js [data-enter] .ticket-wrap { opacity: 0; }
        .js .is-in[data-enter] .hero__note { animation: drop .6s cubic-bezier(.2,.9,.3,1.3) both; }
        .js .is-in[data-enter] .ticket-wrap { animation: drop .6s .18s cubic-bezier(.2,.9,.3,1.3) both; }
        @keyframes drop { from { opacity: 0; transform: translateY(-24px) scale(1.06) rotate(-3deg); } to { opacity: 1; transform: none; } }

        /* pain: post-its */
        .pain__head { position: relative; max-width: 760px; }
        .pain__head .paper { display: inline-block; padding: 22px 30px 26px; transform: rotate(-.8deg); }
        .notes { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 22px; margin-top: 48px; align-items: start; }
        .note { position: relative; min-height: 200px; padding: 30px 18px 20px; background: var(--c); font: 700 23px/1.12 var(--hand); box-shadow: 0 10px 14px -8px rgba(60,40,10,.5); transform: rotate(var(--r)); transition: transform .25s; }
        .note::after { content: ""; position: absolute; right: 0; bottom: 0; width: 26px; height: 26px; background: linear-gradient(135deg, rgba(0,0,0,.14) 50%, var(--kraft) 50%); }
        .note:hover { transform: rotate(0) scale(1.05); z-index: 3; }
        .note__n { position: absolute; top: 6px; left: 12px; font: 400 18px/1 var(--marker-f); color: var(--marker); }
        .note--last { background: var(--ink); color: var(--paper); }
        .note--last strong { color: #FFF27A; font-weight: 700; }
        .note--last::after { background: linear-gradient(135deg, rgba(255,255,255,.18) 50%, var(--kraft) 50%); }
        .pin { position: absolute; top: -9px; left: 50%; width: 18px; height: 18px; margin-left: -9px; border-radius: 50%; background: radial-gradient(circle at 35% 35%, #ff9a7a, var(--marker) 60%, #a32700); box-shadow: 1px 3px 3px rgba(0,0,0,.35); }

        /* services: index cards */
        .cards { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 32px; margin-top: 52px; }
        .card { display: flex; flex-direction: column; min-height: 300px; padding: 34px 24px 22px 62px; text-decoration: none; transform: rotate(var(--r)); transition: transform .25s; }
        .card:hover { transform: rotate(0) translateY(-6px); }
        .card__for { font: 700 13px/1 var(--type); text-transform: uppercase; letter-spacing: .1em; color: var(--marker); }
        .card__title { font: 800 clamp(24px, 2.2vw, 32px)/1.06 var(--print); margin-top: 18px; letter-spacing: -.01em; }
        .card__note { font: 700 24px/1.1 var(--hand); color: var(--pen); margin-top: 14px; }
        .card__go { margin-top: auto; padding-top: 18px; font: 400 18px/1 var(--marker-f); display: flex; align-items: center; gap: 8px; }
        .card__go svg { width: 34px; height: 18px; } .card__go path { fill: none; stroke: currentColor; stroke-width: 2.5; stroke-linecap: round; }
        .clip { position: absolute; top: -18px; right: 26px; width: 22px; height: 58px; border: 3px solid #8b8f96; border-radius: 12px; z-index: 3; }
        .clip::after { content: ""; position: absolute; left: 3px; right: 3px; top: 8px; bottom: 12px; border: 3px solid #8b8f96; border-top: 0; border-radius: 0 0 8px 8px; }
        .dev { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px 28px; margin-top: 40px; padding: 18px 28px; text-decoration: none; transform: rotate(-.5deg); }
        .dev__k { font: 400 20px/1 var(--marker-f); color: var(--marker); }
        .dev__v { font: 700 26px/1.1 var(--hand); flex: 1; min-width: 240px; }

        /* cases: clippings */
        .cases { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 44px 40px; margin-top: 56px; }
        .clipping { padding: 34px 30px 26px; transform: rotate(var(--r)); }
        .clipping__head { display: flex; justify-content: space-between; align-items: baseline; gap: 12px; border-bottom: 3px double var(--ink); padding-bottom: 10px; }
        .clipping__name { font: 800 26px/1.05 var(--print); }
        .clipping__svc { font: 700 11px/1.2 var(--type); text-transform: uppercase; letter-spacing: .08em; text-align: right; }
        .clipping__what { font-style: italic; margin-top: 10px; font-size: 15px; }
        .clipping__value { display: inline-block; position: relative; font: 800 clamp(44px, 4.6vw, 70px)/1 var(--print); letter-spacing: -.03em; margin-top: 18px; }
        .clipping__value svg { position: absolute; inset: -14px -22px; width: calc(100% + 44px); height: calc(100% + 28px); }
        .clipping__value path { fill: none; stroke: var(--marker); stroke-width: 3; stroke-linecap: round; }
        .clipping__label { display: block; font: 700 23px/1.1 var(--hand); color: var(--pen); margin-top: 10px; }
        .clipping__rows { margin-top: 16px; }
        .clipping__rows div { display: flex; justify-content: space-between; gap: 12px; padding: 6px 0; border-top: 1px dotted rgba(35,32,28,.45); font-size: 14px; }
        .clipping__rows dd { font-weight: 700; text-align: right; }
        .clipping .link { margin-top: 10px; font-size: 22px; }

        /* guarantee: a signed letter */
        .guar { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.2fr); gap: clamp(32px, 5vw, 72px); align-items: center; }
        .badge { justify-self: center; position: relative; width: min(100%, 400px); aspect-ratio: 1; display: grid; place-items: center; text-align: center; color: var(--paper); transform: rotate(-8deg); }
        .badge svg.rosette { position: absolute; inset: 0; width: 100%; height: 100%; filter: drop-shadow(0 10px 12px rgba(60,40,10,.4)); }
        .badge__big { position: relative; font: 800 clamp(72px, 8vw, 120px)/.9 var(--print); letter-spacing: -.03em; }
        .badge__small { position: relative; font: 700 30px/1 var(--hand); margin-top: 6px; }
        .letter { padding: clamp(32px, 3.4vw, 52px) clamp(28px, 3vw, 48px) clamp(28px, 3vw, 44px) clamp(64px, 6vw, 84px); transform: rotate(1deg); }
        .letter .sec__title { margin-top: 14px; }
        .letter__body { margin: 20px 0 24px; max-width: 48ch; }
        .letter__sign { display: flex; align-items: end; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
        .letter__sign .hand { font-size: 34px; color: var(--pen); transform: rotate(-4deg); display: inline-block; }

        /* close */
        .close { text-align: center; display: flex; flex-direction: column; align-items: center; }
        .close__paper { padding: clamp(36px, 4vw, 60px) clamp(24px, 4vw, 64px); max-width: 900px; transform: rotate(-.6deg); }
        .close__title { font: 800 clamp(40px, 5.4vw, 80px)/1 var(--print); letter-spacing: -.025em; margin: 16px auto 18px; max-width: 15ch; }
        .close__title .hand { display: block; color: var(--marker); font-size: .9em; letter-spacing: 0; line-height: 1; }
        .close__sub { max-width: 50ch; margin: 0 auto 30px; }
        .ps { position: relative; margin-top: 56px; max-width: 640px; text-align: left; padding: 28px 28px 24px; background: #FFF27A; font: 700 24px/1.2 var(--hand); transform: rotate(1.6deg); box-shadow: 0 10px 14px -8px rgba(60,40,10,.5); }
        .ps b { font: 400 26px/1 var(--marker-f); color: var(--marker); margin-right: 8px; }

        /* footer */
        .foot { padding: 40px 0 72px; }
        .foot__paper { padding: 36px 36px 28px; transform: rotate(-.3deg); }
        .foot__cols { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 28px; }
        .foot__h { font: 400 18px/1 var(--marker-f); color: var(--marker); margin-bottom: 10px; }
        .foot nav a { display: block; padding: 5px 0; text-decoration: none; font-size: 15px; }
        .foot nav a:hover { color: var(--pen); text-decoration: underline wavy; }
        .foot__legal { display: flex; flex-wrap: wrap; gap: 6px 22px; margin-top: 28px; padding-top: 14px; border-top: 1px dashed rgba(35,32,28,.4); font-size: 13px; color: #5e5242; }

        @media (max-width: 1080px) {
            .notes { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .cards { grid-template-columns: minmax(0, 1fr); max-width: 640px; }
            .card { min-height: 0; }
        }
        @media (max-width: 899px) {
            .nav__links .link { display: none; }
            .hero__grid, .guar, .cases { grid-template-columns: minmax(0, 1fr); }
            .ticket-wrap { margin: 70px 8px 30px; }
            .stamp--hero { right: -6px; bottom: -78px; width: 92px; height: 92px; font-size: 12px; }
            .notes { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .note--last { grid-column: 1 / -1; min-height: 0; }
            .badge { width: min(70vw, 320px); }
            .foot__cols { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 520px) {
            .mark span { display: none; }
            .hero__note, .letter, .card { padding-left: 54px; }
            .lined::before { left: 36px; }
            .hero__actions .btn, .close .btn { width: 100%; justify-content: center; }
            .notes { grid-template-columns: minmax(0, 1fr); }
            .note { min-height: 0; }
            .clipping { padding: 30px 20px 22px; }
            .clipping__head { flex-direction: column; }
            .clipping__svc { text-align: left; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .js [data-enter] .hero__note, .js [data-enter] .ticket-wrap { opacity: 1; }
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
            <div class="hero__note paper lined">
                <span class="tape tape--tl" aria-hidden="true"></span>
                <span class="tape tape--stripe tape--tr" aria-hidden="true"></span>
                <p class="label">Performance marketing per e-commerce e lead generation</p>
                <h1 class="hero__title"><span class="hl">+25% di ROAS</span> in 90&nbsp;giorni. <span class="hand">O ti ridiamo la fee.</span></h1>
                <p class="hero__sub">Gestiamo Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è salito almeno del 25%, rimborsiamo tutto il costo agenzia. Scritto nel contratto.</p>
                <div class="hero__actions">
                    <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito</a>
                    <a class="link" href="{{ route('risultati') }}">Guarda i risultati</a>
                </div>
            </div>

            <div class="ticket-wrap">
                <p class="hand-note" aria-hidden="true">numeri veri, guarda qui <svg viewBox="0 0 54 40"><path d="M3 6c14 2 30 10 40 26M43 32l-1-12M43 32l-11-3"/></svg></p>
                <aside class="ticket" aria-label="Risultati Concord Supply, primi 6 mesi">
                    <div class="ticket__head"><span>Concord Supply</span><span>Primi 6 mesi</span></div>
                    <p><span class="ticket__num">$870.740</span><span class="ticket__unit">di revenue</span></p>
                    <dl>
                        <div><dt>ROAS globale</dt><dd>37</dd></div>
                        <div><dt>Ordine medio</dt><dd>oltre $2.950</dd></div>
                        <div><dt>Utile netto ante imposte</dt><dd>55%</dd></div>
                        <div><dt>Previsione primo anno</dt><dd>$1,7 mln</dd></div>
                    </dl>
                    <p class="ticket__foot">Brand reale · numeri pubblicabili</p>
                </aside>
                <div class="stamp stamp--hero" aria-hidden="true">Nessun<br>NDA</div>
            </div>
        </div>
    </section>

    <section class="sec--pain">
        <div class="wrap">
            <div class="pain__head">
                <div class="paper torn">
                    <p class="label">Il problema</p>
                    <h2 class="sec__title">Il tuo budget pubblicitario sta pagando <span class="hand">gli errori di qualcun altro.</span></h2>
                </div>
            </div>
            <ol class="notes">
                @php
                    $pains = [
                        'Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.',
                        'Le creatività girano da mesi. Il CPM sale, il CTR scende, e la risposta è sempre «alziamo il budget».',
                        'Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.',
                        'Ogni tentativo di scalare finisce con il costo per acquisto raddoppiato.',
                    ];
                @endphp
                @foreach ($pains as $i => $p)
                    <li class="note" style="--c: {{ $noteColors[$i] }}; --r: {{ $tilts[$i] }}deg"><span class="pin" aria-hidden="true"></span><span class="note__n">{{ chr(65 + $i) }}</span>{{ $p }}</li>
                @endforeach
                <li class="note note--last" style="--r: {{ $tilts[4] }}deg"><span class="pin" aria-hidden="true"></span><span class="note__n">E</span>Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi. <strong>Questo è il punto che abbiamo eliminato.</strong></li>
            </ol>
        </div>
    </section>

    <section class="sec--paths">
        <div class="wrap">
            <p class="label">Servizi</p>
            <h2 class="sec__title">Scegli il tuo caso. <span class="hand">Ognuno ha la sua garanzia.</span></h2>
            <ul class="cards">
                @php $i = 0; @endphp
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'marketing')
                    <li>
                        <a class="card paper lined" style="--r: {{ $tilts[$i + 1] }}deg" href="{{ route('servizi.show', $slug) }}">
                            <span class="clip" aria-hidden="true"></span>
                            <span class="card__for">{{ $s['nav'] }}</span>
                            <span class="card__title">{{ strip_tags($s['title']) }}</span>
                            <span class="card__note">{{ $s['nav_note'] }}</span>
                            <span class="card__go">Vedi il servizio <svg viewBox="0 0 34 18" aria-hidden="true"><path d="M2 10c8-3 18-3 29-1M31 9l-7-6M31 9l-6 7"/></svg></span>
                        </a>
                    </li>
                    @php $i++; @endphp
                @endforeach
            </ul>
            <a class="dev paper torn" href="{{ route('servizi') }}">
                <span class="dev__k">Sviluppo su misura</span>
                <span class="dev__v">Funnel custom, ticketing per eventi, e-commerce Shopify o 100% custom.</span>
                <span class="link">Vedi tutti i servizi</span>
            </a>
        </div>
    </section>

    <section class="sec--cases">
        <div class="wrap">
            <p class="label">Risultati</p>
            <h2 class="sec__title">Risultati con nome, cognome <span class="hand">e sito.</span></h2>
            <p style="margin-top:16px; max-width:46ch">Niente «+300%» senza contesto: brand, periodo, cifra. Apri i siti e controlla.</p>
            <div class="cases">
                @foreach (array_values($cases) as $n => $case)
                    <article class="clipping paper torn" style="--r: {{ $tilts[($n + 2) % 6] }}deg">
                        <header class="clipping__head">
                            <h3 class="clipping__name">{{ $case['name'] }}</h3>
                            <span class="clipping__svc">{{ $case['service'] }}</span>
                        </header>
                        <p class="clipping__what">{{ $case['what'] }}</p>
                        <p>
                            <span class="clipping__value">{{ $case['headline']['value'] }}<svg viewBox="0 0 200 100" preserveAspectRatio="none" aria-hidden="true"><path d="M30 12C80 2 170 6 190 40c14 30-50 54-110 52C20 90 4 66 10 42 16 20 60 8 110 10"/></svg></span>
                            <span class="clipping__label">{{ $case['headline']['label'] }}</span>
                        </p>
                        <dl class="clipping__rows">
                            @foreach (array_slice($case['rows'], 0, 3) as [$k, $v])
                                <div><dt>{{ $k }}</dt><dd>{{ $v }}</dd></div>
                            @endforeach
                        </dl>
                        <a class="link" href="{{ $case['url'] }}" target="_blank" rel="noopener">{{ $case['domain'] }} ↗</a>
                    </article>
                @endforeach
            </div>
            <p style="margin-top:48px"><a class="btn btn--ink" href="{{ route('risultati') }}">Leggi i casi completi</a></p>
        </div>
    </section>

    <section class="sec--guarantee">
        <div class="wrap guar">
            <div class="badge" aria-hidden="true">
                <svg class="rosette" viewBox="0 0 200 200">
                    <path d="M70 150l-18 46 22-10 12 20 14-48zM130 150l18 46-22-10-12 20-14-48z" fill="#1E3FAE"/>
                    <path fill="#FF3D00" d="M100 6l12 13 17-6 5 17 18 1-1 18 16 9-9 15 11 14-15 10 4 17-17 5-1 18-18-2-9 15-15-9-15 9-9-15-18 2-1-18-17-5 4-17-15-10 11-14-9-15 16-9-1-18 18-1 5-17 17 6z"/>
                    <circle cx="100" cy="100" r="66" fill="none" stroke="#FFFDF6" stroke-width="2" stroke-dasharray="4 5"/>
                </svg>
                <div><p class="badge__big">+25%</p><p class="badge__small">o la fee torna</p></div>
            </div>
            <div class="letter paper lined">
                <span class="tape tape--blue tape--top" aria-hidden="true"></span>
                <p class="label">Garanzia</p>
                <h2 class="sec__title">Se non portiamo il +25%, <span class="hand">la fee te la ridiamo.</span></h2>
                <p class="letter__body">Per gli e-commerce, rimborso totale dopo 90 giorni. Per la lead generation, lavoriamo gratis finché non ci arriviamo. Le condizioni le trovi scritte prima di firmare, non dopo.</p>
                <div class="letter__sign">
                    <a class="btn btn--ink" href="{{ route('garanzia') }}">Leggi la garanzia</a>
                    <span class="hand" aria-hidden="true">— Produce a Value</span>
                </div>
            </div>
        </div>
    </section>

    <section class="sec--close">
        <div class="wrap close">
            <div class="close__paper paper torn">
                <p class="label">Audit gratuito · valore 340 €</p>
                <h2 class="close__title">Almeno 10 errori nel tuo account. <span class="hand">Trovati prima della call, gratis.</span></h2>
                <p class="close__sub">Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget. Valore 340 €, per te zero.</p>
                <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito</a>
            </div>
            <p class="ps"><span class="pin" aria-hidden="true"></span><b>P.S.</b> Riassunto per chi è arrivato qui scorrendo: ti mostriamo almeno 10 errori gratis. Se poi lavoriamo insieme e il ROAS non sale del 25% in 90 giorni, la fee te la ridiamo. L’unico modo per perderci è continuare a pagare chi non garantisce niente.</p>
        </div>
    </section>

</main>

<footer class="foot">
    <div class="wrap">
        <div class="foot__paper paper">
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
