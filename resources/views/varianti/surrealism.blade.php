{{--
    Variante estetica: SURREALISM.
    Stessi contenuti della home (config/pav.php), solo lo stile cambia.
    Cieli a gradiente diversi per ogni sezione (alba, tramonto, notte), oggetti disegnati in SVG
    che fluttuano piano (occhio, scala nel vuoto, porta nel cielo, orologio che si scioglie, nuvole),
    l'arancio #FF3D00 come sole. DM Serif Display per i titoli, Instrument Sans per il testo.
    Niente foto. Con "riduci movimento" tutto resta fermo.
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
    <title>Surrealism — Produce a Value</title>
    <meta name="theme-color" content="#A9D2F2">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Instrument+Sans:wght@400;500;600&display=swap">
    <style>
        :root {
            --ink: #18213A;
            --ink-soft: #3C4560;
            --sun: #FF3D00;
            --cream: #FBF4EA;
            --wall: #EFE4D4;
            --night: #0F1B33;
            --sky-a: #9FCBF0;
            --sky-b: #F7D9C4;
            --sky-c: #F5B6A0;
            --pad: clamp(20px, 5vw, 72px);
            --max: 1240px;
            --serif: "DM Serif Display", Georgia, serif;
            --sans: "Instrument Sans", system-ui, sans-serif;
            --ease: cubic-bezier(.22, .7, .2, 1);
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body { margin: 0; background: var(--cream); color: var(--ink); font: 400 17px/1.6 var(--sans); -webkit-font-smoothing: antialiased; overflow-x: hidden; }
        a { color: inherit; }
        h1, h2, h3, p, ol, ul, dl, dd { margin: 0; padding: 0; }
        ol, ul { list-style: none; }
        em { font-family: var(--serif); font-style: italic; font-weight: 400; }
        :focus-visible { outline: 3px solid var(--sun); outline-offset: 3px; }

        .skip { position: absolute; left: var(--pad); top: -60px; background: var(--ink); color: #fff; padding: 10px 14px; z-index: 100; }
        .skip:focus { top: 12px; }
        .wrap { position: relative; z-index: 2; width: 100%; max-width: calc(var(--max) + var(--pad) * 2); margin: 0 auto; padding: 0 var(--pad); }
        .label { font: 600 12px/1.4 var(--sans); letter-spacing: .16em; text-transform: uppercase; color: var(--ink-soft); }

        /* buttons and links */
        .btn { display: inline-flex; align-items: center; gap: 12px; min-height: 52px; padding: 0 26px; background: var(--ink); color: var(--cream); text-decoration: none; font: 600 16px/1 var(--sans); border-radius: 999px; box-shadow: 0 14px 30px -12px rgba(24,33,58,.55); transition: transform .3s var(--ease), box-shadow .3s var(--ease), background .3s; }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 20px 36px -14px rgba(24,33,58,.6); background: #222C4A; }
        .btn:active { transform: translateY(1px) scale(.99); }
        .btn i { width: 10px; height: 10px; border-radius: 50%; background: var(--sun); box-shadow: 0 0 0 4px rgba(255,61,0,.25); transition: transform .3s var(--ease); }
        .btn:hover i { transform: scale(1.3); }
        .link { display: inline-flex; align-items: center; min-height: 44px; font-weight: 600; text-decoration: none; background: linear-gradient(currentColor, currentColor) 0 calc(100% - 10px) / 100% 1px no-repeat; transition: background-size .35s var(--ease); }
        .link:hover { background-size: 0 1px; background-position: 100% calc(100% - 10px); }

        /* nav */
        .nav { position: sticky; top: 0; z-index: 50; background: rgba(169, 210, 242, .72); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); border-bottom: 1px solid rgba(24,33,58,.08); }
        .nav__bar { display: flex; align-items: center; justify-content: space-between; height: 72px; gap: 16px; }
        .mark { display: inline-flex; align-items: center; gap: 10px; text-decoration: none; font: 400 22px/1 var(--serif); }
        .mark b { width: 22px; height: 22px; border-radius: 50%; background: var(--sun); box-shadow: 0 0 0 5px rgba(255,61,0,.18); }
        .nav__links { display: flex; align-items: center; gap: 32px; font-size: 15px; }
        .nav__links .link { font-weight: 500; }
        .nav .btn { min-height: 44px; padding: 0 18px; font-size: 14px; }

        /* sections */
        main > section { position: relative; overflow: hidden; padding: clamp(88px, 13vh, 150px) 0; }
        @media (min-width: 900px) and (min-height: 700px) {
            main > section { min-height: 100svh; display: flex; align-items: center; }
            main > section.hero { min-height: calc(100svh - 72px); padding: clamp(32px, 5vh, 56px) 0; }
        }
        .sec__title { font: 400 clamp(38px, 4.6vw, 68px)/1.04 var(--serif); letter-spacing: -.01em; max-width: 18ch; margin-top: 18px; }
        .sec__lead { color: var(--ink-soft); max-width: 46ch; margin-top: 20px; font-size: 18px; }
        .deco { position: absolute; pointer-events: none; z-index: 1; }

        /* floating motion */
        @keyframes float { 0%, 100% { transform: translateY(0) rotate(var(--r, 0deg)); } 50% { transform: translateY(-18px) rotate(calc(var(--r, 0deg) + 2deg)); } }
        @keyframes drift { from { transform: translateX(-6vw); } to { transform: translateX(6vw); } }
        @keyframes blink { 0%, 92%, 100% { transform: scaleY(1); } 95% { transform: scaleY(.08); } }
        @keyframes sway { 0%, 100% { transform: rotate(-1.6deg); } 50% { transform: rotate(1.6deg); } }
        .float { animation: float 9s ease-in-out infinite; }
        .float--slow { animation-duration: 13s; }
        .float--late { animation-delay: -4s; }
        .cloud { animation: drift 38s ease-in-out infinite alternate; }
        .cloud--b { animation-duration: 52s; animation-delay: -20s; }

        /* hero */
        .hero { background: linear-gradient(180deg, var(--sky-a) 0%, #CFE3F2 38%, var(--sky-b) 72%, var(--sky-c) 100%); }
        .hero .wrap { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr); gap: 40px; align-items: center; }
        .hero__copy { position: relative; }
        .hero__title { font: 400 clamp(44px, min(5.4vw, 8.6vh), 80px)/.98 var(--serif); letter-spacing: -.015em; margin: 16px 0 0; text-shadow: 10px 12px 0 rgba(24,33,58,.06); }
        .hero__title em { display: block; color: var(--sun); }
        .mirror { display: block; font: italic 400 clamp(44px, min(5.4vw, 8.6vh), 80px)/.98 var(--serif); color: var(--sun); transform: scaleY(-1); height: .5em; overflow: hidden; opacity: .22; filter: blur(.6px); -webkit-mask-image: linear-gradient(to top, #000 0%, transparent 80%); mask-image: linear-gradient(to top, #000 0%, transparent 80%); margin-bottom: 14px; user-select: none; }
        .hero__sub { font-size: clamp(17px, 1.35vw, 19px); color: var(--ink-soft); max-width: 50ch; }
        .hero__actions { display: flex; flex-wrap: wrap; align-items: center; gap: 28px; margin-top: 30px; }
        .note { display: inline-flex; flex-wrap: wrap; gap: 4px 14px; align-items: baseline; margin-top: 30px; padding: 12px 18px; background: rgba(251,244,234,.75); border-radius: 14px; font-size: 14px; color: var(--ink-soft); box-shadow: 0 10px 30px -18px rgba(24,33,58,.5); }
        .note b { font: 400 22px/1 var(--serif); color: var(--ink); }

        .hero__scene { position: relative; height: min(66vh, 600px); }
        .sun { position: absolute; width: 58%; aspect-ratio: 1; right: 12%; top: 18%; border-radius: 50%; background: radial-gradient(circle at 40% 38%, #FF7A4D, var(--sun) 62%); box-shadow: 0 0 120px 30px rgba(255,61,0,.28); }
        .horizon { position: absolute; left: -20%; right: -40%; bottom: 8%; height: 1px; background: rgba(24,33,58,.25); }
        .door { position: absolute; left: 6%; bottom: 8%; width: 30%; --r: -2deg; }
        .ladder { position: absolute; right: 2%; bottom: 8%; height: 92%; width: 14%; }
        .eye { position: absolute; left: 26%; top: 2%; width: 34%; --r: 4deg; }
        .eye__lid { transform-origin: center; transform-box: fill-box; animation: blink 7s infinite; }
        .cloud-svg { fill: rgba(255,255,255,.88); }

        /* entrance, once */
        .js [data-enter] .hero__copy, .js [data-enter] .hero__scene { opacity: 0; }
        .js .is-in[data-enter] .hero__copy { animation: rise 1.1s var(--ease) both; }
        .js .is-in[data-enter] .hero__scene { animation: dawn 1.6s .15s var(--ease) both; }
        @keyframes rise { from { opacity: 0; transform: translateY(24px); filter: blur(6px); } to { opacity: 1; transform: none; filter: none; } }
        @keyframes dawn { from { opacity: 0; transform: translateY(60px); } to { opacity: 1; transform: none; } }

        /* pain: tags hanging on threads */
        .sec--pain { background: linear-gradient(180deg, var(--sky-c) 0%, #F1C9B3 40%, #D7DCE6 100%); }
        .pain__head { max-width: 760px; }
        .tags { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 20px; margin-top: clamp(80px, 12vh, 130px); align-items: start; }
        .tag { position: relative; background: var(--cream); border-radius: 6px 6px 18px 18px; padding: 30px 20px 24px; box-shadow: 0 24px 40px -24px rgba(24,33,58,.55); transform-origin: 50% -90px; animation: sway 7s ease-in-out infinite; transition: transform .4s var(--ease); }
        .tag::before { content: ""; position: absolute; left: 50%; bottom: 100%; width: 1px; height: var(--thread, 90px); background: rgba(24,33,58,.4); }
        .tag::after { content: ""; position: absolute; left: calc(50% - 6px); top: 10px; width: 12px; height: 12px; border-radius: 50%; border: 1px solid rgba(24,33,58,.35); background: var(--wall); }
        .tag:nth-child(2) { margin-top: 70px; --thread: 160px; animation-delay: -2s; }
        .tag:nth-child(3) { margin-top: 20px; --thread: 110px; animation-delay: -4s; }
        .tag:nth-child(4) { margin-top: 100px; --thread: 190px; animation-delay: -1s; }
        .tag:nth-child(5) { margin-top: 40px; --thread: 130px; animation-delay: -3s; background: var(--ink); color: var(--cream); }
        .tag__n { display: block; font: italic 400 40px/1 var(--serif); color: var(--sun); margin-bottom: 12px; }
        .tag p { font-size: 15.5px; line-height: 1.5; }
        .tag strong { color: #FFB89F; font-weight: 600; }
        .clock { right: 4%; top: 10%; width: min(18vw, 220px); --r: -8deg; }

        /* paths: doors in the sky */
        .sec--paths { background: linear-gradient(180deg, #D7DCE6 0%, var(--sky-a) 100%); }
        .doors { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: clamp(20px, 3vw, 44px); margin-top: clamp(48px, 7vh, 80px); perspective: 1400px; }
        .doorway { position: relative; display: flex; flex-direction: column; min-height: 400px; text-decoration: none; border-radius: 999px 999px 10px 10px; background: linear-gradient(180deg, #5FA3DB 0%, #BFDCF2 55%, #FBD9C6 100%); padding: 0; overflow: hidden; box-shadow: inset 0 0 0 10px var(--cream), 0 30px 60px -30px rgba(24,33,58,.6); }
        .doorway__sun { position: absolute; width: 90px; aspect-ratio: 1; border-radius: 50%; background: var(--sun); left: calc(50% - 45px); top: 34%; opacity: .9; transition: transform .8s var(--ease); }
        .doorway:hover .doorway__sun { transform: translateY(-30px) scale(1.1); }
        .doorway__panel { position: absolute; inset: 10px; border-radius: 999px 999px 4px 4px; background: var(--cream); transform-origin: 0 50%; transition: transform .9s var(--ease); display: flex; flex-direction: column; padding: 70px 30px 30px; box-shadow: 0 0 0 1px rgba(24,33,58,.06); }
        .doorway:hover .doorway__panel, .doorway:focus-visible .doorway__panel { transform: rotateY(-62deg); }
        .doorway__panel::after { content: ""; position: absolute; right: 22px; top: 58%; width: 12px; height: 12px; border-radius: 50%; background: var(--ink); }
        .doorway__for { font: 600 12px/1.4 var(--sans); letter-spacing: .16em; text-transform: uppercase; color: var(--ink-soft); text-align: center; }
        .doorway__title { font: 400 clamp(24px, 2.2vw, 32px)/1.12 var(--serif); text-align: center; margin-top: 18px; }
        .doorway__note { margin-top: auto; text-align: center; font-size: 14px; color: var(--ink-soft); }
        .dev { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px 32px; margin-top: 36px; padding: 18px 28px; border-radius: 999px; background: rgba(251,244,234,.7); text-decoration: none; transition: background .3s; }
        .dev:hover { background: var(--cream); }
        .dev span:first-child { font: italic 400 22px/1.3 var(--serif); }
        .dev .label { white-space: nowrap; }
        .ladder--paths { left: 3%; top: -6%; height: 70%; width: 70px; opacity: .55; }

        /* cases: framed pictures on a wall */
        .sec--cases { background: var(--wall); background-image: radial-gradient(rgba(24,33,58,.05) 1px, transparent 1px); background-size: 18px 18px; }
        .frames { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: clamp(36px, 4vw, 64px); margin-top: clamp(48px, 7vh, 80px); }
        .frame { position: relative; padding: 16px; background: linear-gradient(145deg, #3A2E26, #1E1814); border-radius: 4px; box-shadow: 0 30px 50px -28px rgba(24,33,58,.7); transition: transform .5s var(--ease); }
        .frame:hover { transform: translateY(-2px) rotate(-.4deg); }
        .frame::before { content: ""; position: absolute; left: 50%; top: -34px; width: 1px; height: 34px; background: rgba(24,33,58,.35); }
        .frame::after { content: ""; position: absolute; left: calc(50% - 5px); top: -40px; width: 10px; height: 10px; border-radius: 50%; background: #18213A; }
        .frame__mat { position: relative; background: var(--cream); padding: clamp(22px, 2.6vw, 36px); box-shadow: inset 0 0 0 1px rgba(24,33,58,.1); overflow: hidden; display: flex; flex-direction: column; height: 100%; }
        .frame__mat::after { content: ""; position: absolute; right: -40px; top: -40px; width: 140px; aspect-ratio: 1; border-radius: 50%; background: radial-gradient(circle, rgba(255,61,0,.22), transparent 70%); }
        .case__head { display: flex; justify-content: space-between; gap: 12px; align-items: baseline; }
        .case__name { font: 400 26px/1.1 var(--serif); }
        .case__service { font-size: 12px; color: var(--ink-soft); letter-spacing: .08em; text-transform: uppercase; text-align: right; }
        .case__what { color: var(--ink-soft); font-size: 15px; margin-top: 6px; font-style: italic; }
        .case__value { display: block; font: 400 clamp(44px, 4.6vw, 70px)/1 var(--serif); margin-top: 22px; color: var(--sun); }
        .case__label { display: block; font-size: 15px; margin-top: 8px; max-width: 36ch; }
        .case__rows { margin-top: 20px; }
        .case__rows div { display: flex; justify-content: space-between; gap: 12px; padding: 8px 0; border-top: 1px dashed rgba(24,33,58,.25); font-size: 14px; }
        .case__rows dt { color: var(--ink-soft); }
        .case__rows dd { font-weight: 600; text-align: right; }
        .case .link { margin-top: 10px; align-self: flex-start; font-size: 14px; }
        .cases__more { margin-top: 48px; }

        /* guarantee: a scale in the night */
        .sec--guarantee { background: radial-gradient(ellipse at 70% 20%, #23365C 0%, var(--night) 60%); color: var(--cream); }
        .sec--guarantee .label { color: #A9B6CF; }
        .stars { inset: 0; background-image: radial-gradient(1.4px 1.4px at 12% 18%, #fff, transparent), radial-gradient(1px 1px at 28% 62%, #fff, transparent), radial-gradient(1.6px 1.6px at 46% 12%, #fff, transparent), radial-gradient(1px 1px at 64% 44%, #fff, transparent), radial-gradient(1.2px 1.2px at 82% 22%, #fff, transparent), radial-gradient(1px 1px at 90% 70%, #fff, transparent), radial-gradient(1.4px 1.4px at 8% 84%, #fff, transparent), radial-gradient(1px 1px at 38% 88%, #fff, transparent), radial-gradient(1.2px 1.2px at 72% 86%, #fff, transparent); opacity: .7; }
        .guar { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: clamp(40px, 5vw, 80px); align-items: center; }
        .scale { width: 100%; max-width: 520px; justify-self: center; overflow: visible; }
        .scale text { font-family: var(--serif); }
        .scale__beam { transform-origin: 260px 120px; transform: rotate(-9deg); animation: weigh 8s ease-in-out infinite; }
        @keyframes weigh { 0%, 100% { transform: rotate(-9deg); } 50% { transform: rotate(-6deg); } }
        .guar .sec__title em { color: #FF8A63; }
        .guar__body { color: #C9D2E3; max-width: 46ch; margin: 24px 0 32px; font-size: 18px; }
        .guar .link { color: var(--cream); }

        /* close: sunrise */
        .sec--close { background: linear-gradient(180deg, #1B2B4D 0%, #6C7FA6 30%, var(--sky-c) 72%, #FCE3CF 100%); }
        .close { text-align: center; display: flex; flex-direction: column; align-items: center; }
        .close .label { color: #E9EEF7; }
        .close__title { font: 400 clamp(40px, 5.6vw, 84px)/1.02 var(--serif); max-width: 17ch; margin: 22px 0; color: #fff; text-shadow: 0 2px 30px rgba(24,33,58,.35); }
        .close__title em { display: block; color: var(--ink); text-shadow: none; }
        .close__sub { color: var(--ink); max-width: 50ch; margin-bottom: 36px; font-size: 18px; }
        .rising { left: calc(50% - 170px); bottom: -160px; width: 340px; aspect-ratio: 1; border-radius: 50%; background: radial-gradient(circle at 50% 40%, #FF7A4D, var(--sun) 64%); box-shadow: 0 0 160px 40px rgba(255,61,0,.35); }
        .ps { position: relative; z-index: 2; margin-top: clamp(56px, 9vh, 100px); max-width: 680px; text-align: left; background: rgba(251,244,234,.85); border-radius: 18px; padding: 22px 26px; font-size: 16px; color: var(--ink-soft); box-shadow: 0 20px 40px -24px rgba(24,33,58,.5); }
        .ps b { font: italic 400 24px/1 var(--serif); color: var(--sun); margin-right: 8px; }

        /* footer */
        .foot { background: var(--night); color: #C9D2E3; padding: 64px 0 110px; font-size: 15px; }
        .foot__cols { display: grid; grid-template-columns: 1.2fr 1fr 1fr 1fr; gap: 32px; }
        .foot .mark { color: var(--cream); }
        .foot__h { font: italic 400 20px/1.2 var(--serif); color: var(--cream); margin-bottom: 12px; }
        .foot nav a { display: block; padding: 5px 0; text-decoration: none; }
        .foot nav a:hover { color: #FF8A63; }
        .foot__legal { display: flex; flex-wrap: wrap; gap: 8px 24px; margin-top: 56px; font-size: 13px; color: #8C98B2; }

        @media (max-width: 1080px) {
            .tags { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .tag:nth-child(n) { margin-top: 0; --thread: 60px; }
            .tags { row-gap: 90px; }
        }
        @media (max-width: 899px) {
            .nav__links .link { display: none; }
            .hero .wrap, .guar { grid-template-columns: 1fr; }
            .hero__scene { height: 300px; order: -1; margin-bottom: -20px; }
            .eye { width: 26%; left: 34%; }
            .door { width: 22%; left: 10%; }
            .ladder { width: 10%; right: 10%; }
            .sun { width: 44%; right: 28%; top: 14%; }
            .clock { display: none; }
            .doors { grid-template-columns: 1fr; }
            .doorway { min-height: 300px; }
            .frames { grid-template-columns: 1fr; }
            .foot__cols { grid-template-columns: 1fr 1fr; }
            .ladder--paths { display: none; }
        }
        @media (max-width: 620px) {
            .tags { grid-template-columns: 1fr; row-gap: 70px; }
            .tag:nth-child(n) { --thread: 50px; transform-origin: 50% -50px; }
            .hero__actions .btn, .close .btn { width: 100%; justify-content: center; }
            .hero__scene { height: 230px; }
            .case__head { flex-direction: column; gap: 4px; }
            .case__service { text-align: left; }
            .dev { border-radius: 24px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .js [data-enter] .hero__copy, .js [data-enter] .hero__scene { opacity: 1; }
        }
    </style>
    <script>document.documentElement.classList.add('js');</script>
</head>
<body>
<a class="skip" href="#contenuto">Vai al contenuto</a>

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <defs>
        <symbol id="cloud" viewBox="0 0 200 80"><path d="M28 70c-15 0-24-9-24-21 0-11 9-20 21-20 3-15 16-25 31-25 13 0 24 7 29 18 4-2 9-3 14-3 17 0 30 12 31 28 2-1 5-1 7-1 12 0 22 9 22 21 0 2 0 2-1 3z"/></symbol>
    </defs>
</svg>

<header class="nav">
    <div class="wrap nav__bar">
        <a class="mark" href="{{ route('home') }}" aria-label="Produce a Value, home"><b aria-hidden="true"></b>Produce a Value</a>
        <nav class="nav__links" aria-label="Principale">
            <a class="link" href="{{ route('servizi') }}">Servizi</a>
            <a class="link" href="{{ route('risultati') }}">Risultati</a>
            <a class="link" href="{{ route('garanzia') }}">Garanzia</a>
            <a class="btn" href="{{ route('audit') }}">Audit gratuito <i aria-hidden="true"></i></a>
        </nav>
    </div>
</header>

<main id="contenuto">

    <section class="hero" data-enter>
        <svg class="deco cloud cloud-svg" style="left:4%;top:8%;width:220px" aria-hidden="true"><use href="#cloud"/></svg>
        <svg class="deco cloud cloud--b cloud-svg" style="left:42%;top:62%;width:160px;opacity:.7" aria-hidden="true"><use href="#cloud"/></svg>
        <div class="wrap">
            <div class="hero__copy">
                <p class="label">Performance marketing per e-commerce e lead generation</p>
                <h1 class="hero__title">+25% di ROAS in 90&nbsp;giorni. <em>O ti ridiamo la fee.</em></h1>
                <span class="mirror" aria-hidden="true">O ti ridiamo la fee.</span>
                <p class="hero__sub">Gestiamo Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è salito almeno del 25%, rimborsiamo tutto il costo agenzia. Scritto nel contratto.</p>
                <div class="hero__actions">
                    <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito <i aria-hidden="true"></i></a>
                    <a class="link" href="{{ route('risultati') }}">Guarda i risultati</a>
                </div>
                <p class="note"><b>$870.740</b> di revenue in 6 mesi per Concord Supply · ROAS globale 37 · nessun NDA</p>
            </div>

            <div class="hero__scene" aria-hidden="true">
                <div class="sun"></div>
                <div class="horizon"></div>
                {{-- una porta aperta in mezzo al nulla, dentro un altro cielo --}}
                <svg class="door float float--slow" viewBox="0 0 120 200">
                    <defs><linearGradient id="dsky" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#18213A"/><stop offset="1" stop-color="#3B5486"/></linearGradient></defs>
                    <rect x="8" y="6" width="80" height="188" fill="url(#dsky)" stroke="#18213A" stroke-width="3"/>
                    <circle cx="30" cy="40" r="1.8" fill="#fff"/><circle cx="62" cy="70" r="1.4" fill="#fff"/><circle cx="44" cy="120" r="1.6" fill="#fff"/><circle cx="70" cy="30" r="5" fill="#FF3D00"/>
                    <path d="M88 6 L116 20 L116 184 L88 194 Z" fill="#FBF4EA" stroke="#18213A" stroke-width="3" stroke-linejoin="round"/>
                    <circle cx="96" cy="104" r="3" fill="#18213A"/>
                    <ellipse cx="60" cy="196" rx="56" ry="3" fill="#18213A" opacity=".15"/>
                </svg>
                {{-- una scala che sale nel vuoto --}}
                <svg class="ladder" viewBox="0 0 60 400" preserveAspectRatio="xMidYMax meet">
                    <defs><linearGradient id="fade" x1="0" y1="1" x2="0" y2="0"><stop offset="0" stop-color="#18213A"/><stop offset="1" stop-color="#18213A" stop-opacity="0"/></linearGradient></defs>
                    <g stroke="url(#fade)" stroke-width="3" fill="none" stroke-linecap="round">
                        <path d="M10 400 L16 0 M50 400 L44 0"/>
                        @for ($y = 380; $y > 0; $y -= 32)<path d="M{{ 10 + (400 - $y) * 0.015 }} {{ $y }} H{{ 50 - (400 - $y) * 0.015 }}"/>@endfor
                    </g>
                </svg>
                {{-- l'occhio che guarda i conti --}}
                <svg class="eye float float--late" viewBox="0 0 200 110">
                    <g class="eye__lid">
                        <path d="M6 55 Q100 -20 194 55 Q100 130 6 55 Z" fill="#FBF4EA" stroke="#18213A" stroke-width="3"/>
                        <circle cx="100" cy="55" r="30" fill="#5FA3DB"/>
                        <circle cx="100" cy="55" r="30" fill="none" stroke="#18213A" stroke-width="2"/>
                        <circle cx="100" cy="55" r="13" fill="#18213A"/>
                        <circle cx="108" cy="47" r="5" fill="#fff"/>
                    </g>
                    <path d="M40 22 L32 6 M70 10 L66 -4 M100 6 V-8 M130 10 L134 -4 M160 22 L168 6" stroke="#18213A" stroke-width="3" stroke-linecap="round"/>
                </svg>
            </div>
        </div>
    </section>

    <section class="sec--pain">
        {{-- un orologio che si scioglie: il tempo che passa mentre il budget brucia --}}
        <svg class="deco clock float float--slow" viewBox="0 0 200 220" aria-hidden="true">
            <path d="M20 70 C20 25 60 6 100 6 C150 6 184 36 184 80 C184 110 170 124 160 140 C152 154 156 186 146 200 C138 212 126 206 128 190 C130 170 120 150 100 150 C80 150 74 168 66 172 C56 177 50 168 52 156 C54 140 40 132 30 120 C22 110 20 92 20 70 Z" fill="#FBF4EA" stroke="#18213A" stroke-width="3"/>
            <circle cx="102" cy="74" r="4" fill="#18213A"/>
            <path d="M102 74 L102 34 M102 74 L134 92" stroke="#18213A" stroke-width="4" stroke-linecap="round"/>
            <path d="M102 16 V24 M172 76 H164 M40 76 H32" stroke="#18213A" stroke-width="3" stroke-linecap="round"/>
            <path d="M102 74 L66 100" stroke="#FF3D00" stroke-width="2" stroke-linecap="round"/>
        </svg>
        <div class="wrap">
            <div class="pain__head">
                <p class="label">Il problema</p>
                <h2 class="sec__title">Il tuo budget pubblicitario sta pagando <em>gli errori di qualcun altro.</em></h2>
            </div>
            <ol class="tags">
                <li class="tag"><span class="tag__n">A</span><p>Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.</p></li>
                <li class="tag"><span class="tag__n">B</span><p>Le creatività girano da mesi. Il CPM sale, il CTR scende, e la risposta è sempre «alziamo il budget».</p></li>
                <li class="tag"><span class="tag__n">C</span><p>Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.</p></li>
                <li class="tag"><span class="tag__n">D</span><p>Ogni tentativo di scalare finisce con il costo per acquisto raddoppiato.</p></li>
                <li class="tag"><span class="tag__n">E</span><p>Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi. <strong>Questo è il punto che abbiamo eliminato.</strong></p></li>
            </ol>
        </div>
    </section>

    <section class="sec--paths">
        <svg class="deco cloud cloud-svg" style="right:6%;top:6%;width:200px" aria-hidden="true"><use href="#cloud"/></svg>
        <svg class="deco ladder ladder--paths" viewBox="0 0 60 400" preserveAspectRatio="xMidYMax meet" aria-hidden="true">
            <g stroke="#18213A" stroke-width="3" fill="none" stroke-linecap="round">
                <path d="M10 400 L16 0 M50 400 L44 0"/>
                @for ($y = 380; $y > 0; $y -= 32)<path d="M12 {{ $y }} H48"/>@endfor
            </g>
        </svg>
        <div class="wrap">
            <p class="label">Servizi</p>
            <h2 class="sec__title">Scegli il tuo caso. <em>Ognuno ha la sua garanzia.</em></h2>
            <ul class="doors">
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'marketing')
                    <li>
                        <a class="doorway" href="{{ route('servizi.show', $slug) }}">
                            <span class="doorway__sun" aria-hidden="true"></span>
                            <span class="doorway__panel">
                                <span class="doorway__for">{{ $s['nav'] }}</span>
                                <span class="doorway__title">{{ strip_tags($s['title']) }}</span>
                                <span class="doorway__note">{{ $s['nav_note'] }} · Vedi il servizio</span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <a class="dev" href="{{ route('servizi') }}">
                <span>Funnel custom, ticketing per eventi, e-commerce Shopify o 100% custom.</span>
                <span class="label">Sviluppo su misura · Vedi tutti i servizi →</span>
            </a>
        </div>
    </section>

    <section class="sec--cases">
        <div class="wrap">
            <p class="label">Risultati</p>
            <h2 class="sec__title">Risultati con nome, cognome <em>e sito.</em></h2>
            <p class="sec__lead">Niente «+300%» senza contesto: brand, periodo, cifra. Apri i siti e controlla.</p>
            <div class="frames">
                @foreach ($cases as $case)
                    <article class="frame case">
                        <div class="frame__mat">
                            <header class="case__head">
                                <h3 class="case__name">{{ $case['name'] }}</h3>
                                <span class="case__service">{{ $case['service'] }}</span>
                            </header>
                            <p class="case__what">{{ $case['what'] }}</p>
                            <p><span class="case__value">{{ $case['headline']['value'] }}</span><span class="case__label">{{ $case['headline']['label'] }}</span></p>
                            <dl class="case__rows">
                                @foreach (array_slice($case['rows'], 0, 3) as [$k, $v])
                                    <div><dt>{{ $k }}</dt><dd>{{ $v }}</dd></div>
                                @endforeach
                            </dl>
                            <a class="link" href="{{ $case['url'] }}" target="_blank" rel="noopener">{{ $case['domain'] }} ↗</a>
                        </div>
                    </article>
                @endforeach
            </div>
            <p class="cases__more"><a class="btn" href="{{ route('risultati') }}">Leggi i casi completi <i aria-hidden="true"></i></a></p>
        </div>
    </section>

    <section class="sec--guarantee">
        <div class="deco stars" aria-hidden="true"></div>
        <div class="wrap guar">
            {{-- una bilancia sospesa nel cielo: il +25% pesa più della fee --}}
            <svg class="scale float float--slow" viewBox="0 0 520 420" aria-hidden="true">
                <path d="M260 0 V120" stroke="#C9D2E3" stroke-width="2" stroke-dasharray="4 6"/>
                <circle cx="260" cy="120" r="9" fill="#FF3D00"/>
                <g class="scale__beam">
                    <path d="M60 120 H460" stroke="#FBF4EA" stroke-width="5" stroke-linecap="round"/>
                    <path d="M80 120 L40 240 M80 120 L120 240 M440 120 L400 240 M440 120 L480 240" stroke="#C9D2E3" stroke-width="1.5"/>
                    <path d="M20 240 Q80 290 140 240 Z" fill="#FF3D00"/>
                    <path d="M380 240 Q440 290 500 240 Z" fill="#FBF4EA"/>
                    <text x="80" y="226" text-anchor="middle" font-size="44" fill="#FBF4EA">+25%</text>
                    <text x="440" y="226" text-anchor="middle" font-size="30" font-style="italic" fill="#C9D2E3">la fee</text>
                </g>
                <ellipse cx="260" cy="400" rx="140" ry="8" fill="#000" opacity=".25"/>
            </svg>
            <div>
                <p class="label">Garanzia</p>
                <h2 class="sec__title">Se non portiamo il +25%, <em>la fee te la ridiamo.</em></h2>
                <p class="guar__body">Per gli e-commerce, rimborso totale dopo 90 giorni. Per la lead generation, lavoriamo gratis finché non ci arriviamo. Le condizioni le trovi scritte prima di firmare, non dopo.</p>
                <a class="link" href="{{ route('garanzia') }}">Leggi la garanzia</a>
            </div>
        </div>
    </section>

    <section class="sec--close">
        <div class="deco rising float float--slow" aria-hidden="true"></div>
        <svg class="deco cloud cloud-svg" style="left:6%;top:40%;width:180px;opacity:.8" aria-hidden="true"><use href="#cloud"/></svg>
        <svg class="deco cloud cloud--b cloud-svg" style="right:8%;top:22%;width:240px;opacity:.6" aria-hidden="true"><use href="#cloud"/></svg>
        <div class="wrap close">
            <p class="label">Audit gratuito</p>
            <h2 class="close__title">Almeno 10 errori nel tuo account. <em>Trovati prima della call, gratis.</em></h2>
            <p class="close__sub">Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget. Valore 340 €, per te zero.</p>
            <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito <i aria-hidden="true"></i></a>
            <p class="ps"><b>P.S.</b>Riassunto per chi è arrivato qui scorrendo: ti mostriamo almeno 10 errori gratis. Se poi lavoriamo insieme e il ROAS non sale del 25% in 90 giorni, la fee te la ridiamo. L’unico modo per perderci è continuare a pagare chi non garantisce niente.</p>
        </div>
    </section>

</main>

<footer class="foot">
    <div class="wrap">
        <div class="foot__cols">
            <div><a class="mark" href="{{ route('home') }}"><b aria-hidden="true"></b>Produce a Value</a></div>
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
