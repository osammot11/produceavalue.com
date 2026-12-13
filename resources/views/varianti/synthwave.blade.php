{{--
    Variante estetica: SYNTHWAVE.
    Stessi contenuti della home (config/pav.php), solo lo stile cambia.
    Tramonto retrò anni '80: cielo blu notte → magenta → arancio, sole a strisce con l'arancio #FF3D00,
    griglia prospettica che scorre, montagne wireframe, palme in silhouette, testo cromato e neon rosa/ciano.
    Monoton / Audiowide per i titoli brevi, Outfit per il testo. Pannelli scuri dietro il testo lungo. Niente foto.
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
    <title>Synthwave — Produce a Value</title>
    <meta name="theme-color" content="#0B0627">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Audiowide&family=Monoton&family=Outfit:wght@400;600;800&display=swap">
    <style>
        :root {
            --night: #0B0627;
            --night-2: #1A0B45;
            --plum: #3A0F5E;
            --magenta: #FF2E97;
            --pink: #FF7AD9;
            --cyan: #2DE2FF;
            --orange: #FF3D00;
            --sun-y: #FFD23F;
            --white: #FFF3FB;
            --muted: #D6C3EE;
            --panel: rgba(11, 6, 39, .78);
            --pad: clamp(16px, 4vw, 56px);
            --max: 1260px;
            --neon: "Monoton", cursive;
            --retro: "Audiowide", sans-serif;
            --sans: "Outfit", system-ui, sans-serif;
            --glow-p: 0 0 6px rgba(255,46,151,.9), 0 0 18px rgba(255,46,151,.6), 0 0 40px rgba(255,46,151,.35);
            --glow-c: 0 0 6px rgba(45,226,255,.9), 0 0 18px rgba(45,226,255,.55);
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body { margin: 0; background: var(--night); color: var(--white); font: 400 17px/1.6 var(--sans); -webkit-font-smoothing: antialiased; overflow-x: hidden; }
        a { color: inherit; }
        h1, h2, h3, p, ol, ul, dl, dd { margin: 0; padding: 0; }
        ol, ul { list-style: none; }
        :focus-visible { outline: 2px solid var(--cyan); outline-offset: 3px; }
        .skip { position: absolute; left: var(--pad); top: -60px; background: var(--cyan); color: var(--night); padding: 10px 14px; z-index: 100; }
        .skip:focus { top: 12px; }
        .wrap { position: relative; z-index: 2; width: 100%; max-width: calc(var(--max) + var(--pad) * 2); margin: 0 auto; padding: 0 var(--pad); }

        .chrome { background: linear-gradient(180deg, #FFFFFF 0%, #C9E9FF 38%, #3B4C8C 50%, #FFB3E6 56%, #FFFFFF 78%); -webkit-background-clip: text; background-clip: text; color: transparent; -webkit-text-stroke: 1px rgba(255,255,255,.25); filter: drop-shadow(0 3px 0 var(--magenta)) drop-shadow(0 0 16px rgba(255,46,151,.55)); }
        .neon-p { color: var(--pink); text-shadow: var(--glow-p); }
        .neon-c { color: var(--cyan); text-shadow: var(--glow-c); }
        .tag { display: inline-block; font: 400 13px/1 var(--retro); letter-spacing: .18em; text-transform: uppercase; color: var(--cyan); text-shadow: var(--glow-c); padding: 8px 12px; border: 1px solid rgba(45,226,255,.6); box-shadow: 0 0 10px rgba(45,226,255,.3), inset 0 0 10px rgba(45,226,255,.15); }
        .panel { background: var(--panel); border: 1px solid rgba(255,122,217,.45); box-shadow: 0 0 0 1px rgba(11,6,39,.6), 0 0 24px rgba(255,46,151,.18), inset 0 0 30px rgba(255,46,151,.06); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); }

        /* buttons and links */
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 12px; min-height: 54px; padding: 0 26px; background: linear-gradient(90deg, var(--orange), var(--magenta)); color: #fff; text-decoration: none; font: 400 15px/1 var(--retro); letter-spacing: .1em; text-transform: uppercase; border-radius: 4px; box-shadow: 0 0 20px rgba(255,46,151,.55), inset 0 1px 0 rgba(255,255,255,.4); transition: box-shadow .2s, transform .15s, filter .2s; }
        .btn:hover { box-shadow: 0 0 34px rgba(255,46,151,.9), 0 0 60px rgba(255,61,0,.4), inset 0 1px 0 rgba(255,255,255,.4); filter: brightness(1.1); }
        .btn:active { transform: translateY(2px); }
        .btn--ghost { background: transparent; color: var(--cyan); border: 2px solid var(--cyan); box-shadow: 0 0 14px rgba(45,226,255,.45), inset 0 0 14px rgba(45,226,255,.2); text-shadow: var(--glow-c); }
        .btn--ghost:hover { background: rgba(45,226,255,.12); box-shadow: 0 0 26px rgba(45,226,255,.8), inset 0 0 18px rgba(45,226,255,.3); }
        .link { display: inline-flex; align-items: center; min-height: 44px; color: var(--cyan); text-decoration: none; font-weight: 600; border-bottom: 2px solid rgba(45,226,255,.5); transition: text-shadow .2s, border-color .2s; }
        .link:hover { text-shadow: var(--glow-c); border-color: var(--cyan); }

        /* nav */
        .nav { position: sticky; top: 0; z-index: 50; background: rgba(11,6,39,.82); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border-bottom: 1px solid rgba(255,46,151,.5); box-shadow: 0 0 20px rgba(255,46,151,.25); }
        .nav__bar { display: flex; align-items: center; justify-content: space-between; height: 70px; gap: 16px; }
        .mark { display: inline-flex; align-items: center; min-height: 44px; text-decoration: none; font: 400 22px/1 var(--neon); color: var(--pink); text-shadow: var(--glow-p); letter-spacing: .02em; white-space: nowrap; }
        .nav__links { display: flex; align-items: center; gap: 28px; }
        .nav__links .link { color: var(--white); border-color: transparent; font-weight: 400; }
        .nav__links .link:hover { color: var(--cyan); border-color: var(--cyan); }
        .nav .btn { min-height: 44px; padding: 0 16px; font-size: 13px; }

        /* sections */
        main > section { position: relative; padding: clamp(72px, 11vh, 120px) 0; overflow: hidden; }
        @media (min-width: 900px) and (min-height: 700px) {
            main > section { min-height: 100svh; display: flex; align-items: center; }
            main > section.hero { min-height: calc(100svh - 71px); padding: clamp(28px, 4vh, 44px) 0 clamp(36px, 5vh, 56px); }
        }
        .sec__title { font: 800 clamp(36px, 4.4vw, 64px)/1.05 var(--sans); letter-spacing: -.01em; max-width: 20ch; margin-top: 18px; text-transform: uppercase; }
        .sec__title span { display: block; }
        .sec__lead { color: var(--muted); max-width: 52ch; margin-top: 14px; }

        /* the sunset scene */
        .sky { position: absolute; inset: 0; z-index: 0; background: linear-gradient(180deg, var(--night) 0%, var(--night-2) 28%, var(--plum) 46%, #8A1E78 60%, #E2337C 70%, #FF7A3D 76%, var(--night) 76.4%); }
        .stars { position: absolute; inset: 0 0 40% 0; z-index: 0; background-image: radial-gradient(1.4px 1.4px at 12% 18%, #fff 50%, transparent 52%), radial-gradient(1px 1px at 28% 8%, #fff 50%, transparent 52%), radial-gradient(1.6px 1.6px at 46% 22%, #ffd9f3 50%, transparent 52%), radial-gradient(1px 1px at 62% 12%, #fff 50%, transparent 52%), radial-gradient(1.4px 1.4px at 78% 26%, #fff 50%, transparent 52%), radial-gradient(1px 1px at 90% 6%, #cdf6ff 50%, transparent 52%), radial-gradient(1px 1px at 6% 34%, #fff 50%, transparent 52%), radial-gradient(1.2px 1.2px at 36% 36%, #fff 50%, transparent 52%), radial-gradient(1px 1px at 70% 40%, #fff 50%, transparent 52%); opacity: .8; }
        .sun { position: absolute; z-index: 0; left: 50%; top: 76%; width: min(46vw, 520px); aspect-ratio: 1; transform: translate(-50%, -62%); border-radius: 50%; background: linear-gradient(180deg, var(--sun-y) 0%, #FF9A3D 38%, var(--orange) 62%, var(--magenta) 100%); box-shadow: 0 0 80px rgba(255,61,0,.55), 0 0 160px rgba(255,46,151,.35);
            -webkit-mask-image: linear-gradient(180deg, #000 0 48%, transparent 48% 51%, #000 51% 60%, transparent 60% 64%, #000 64% 71%, transparent 71% 76%, #000 76% 81%, transparent 81% 87%, #000 87% 91%, transparent 91% 100%);
            mask-image: linear-gradient(180deg, #000 0 48%, transparent 48% 51%, #000 51% 60%, transparent 60% 64%, #000 64% 71%, transparent 71% 76%, #000 76% 81%, transparent 81% 87%, #000 87% 91%, transparent 91% 100%); }
        .mountains { position: absolute; z-index: 1; left: 0; right: 0; top: calc(76% - 120px); height: 122px; width: 100%; }
        .mountains path { fill: var(--night); stroke: var(--magenta); stroke-width: 1.5; vector-effect: non-scaling-stroke; filter: drop-shadow(0 0 4px rgba(255,46,151,.8)); }
        .grid { position: absolute; z-index: 1; left: -50%; right: -50%; top: 76%; bottom: -30%; perspective: 340px; overflow: hidden; }
        .grid::before { content: ""; position: absolute; inset: 0 0 -100px 0; transform: rotateX(68deg); transform-origin: 50% 0; background-image: linear-gradient(var(--magenta) 2px, transparent 2px), linear-gradient(90deg, var(--magenta) 2px, transparent 2px); background-size: 70px 70px; box-shadow: 0 0 40px rgba(255,46,151,.5) inset; animation: run 1.6s linear infinite; filter: drop-shadow(0 0 3px var(--magenta)); }
        .grid::after { content: ""; position: absolute; inset: 0; background: linear-gradient(180deg, var(--night) 0%, transparent 30%); }
        @keyframes run { to { background-position: 0 70px; } }
        .palm { position: absolute; z-index: 1; bottom: 24%; width: clamp(90px, 11vw, 170px); fill: #120830; filter: drop-shadow(0 0 6px rgba(255,46,151,.35)); }
        .palm--l { left: 2%; } .palm--r { right: 2%; transform: scaleX(-1); bottom: 23%; }

        /* hero */
        .hero .wrap { display: flex; flex-direction: column; align-items: center; text-align: center; }
        .hero__card { max-width: 980px; padding: clamp(18px, 2.4vh, 28px) clamp(20px, 3.4vw, 48px); border-radius: 6px; }
        .hero__title { margin: clamp(10px, 1.6vh, 16px) 0 clamp(8px, 1.4vh, 14px); }
        .hero__title .a { display: block; font: 400 clamp(44px, min(6.6vw, 10vh), 100px)/1.02 var(--retro); letter-spacing: .01em; }
        .hero__title .b { display: block; font: 400 clamp(28px, min(3.6vw, 5.4vh), 54px)/1.15 var(--neon); letter-spacing: .02em; margin-top: 4px; }
        .hero__sub { color: var(--muted); max-width: 58ch; margin: 0 auto; font-size: clamp(15px, 1.2vw, 18px); }
        .hero__actions { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 14px 24px; margin-top: clamp(14px, 2vh, 22px); }
        .hud { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; margin-top: clamp(14px, 2vh, 22px); width: 100%; max-width: 980px; }
        .hud div { padding: 10px 12px; border-radius: 4px; text-align: left; }
        .hud dd { font: 400 clamp(20px, min(2vw, 3.4vh), 30px)/1.1 var(--retro); color: var(--cyan); text-shadow: var(--glow-c); }
        .hud dt { font-size: 13px; color: var(--muted); }
        .hud__src { margin-top: 8px; font-size: 13px; color: var(--muted); }

        /* entrance, once: the sun rises */
        .js [data-enter] .sun { opacity: 0; }
        .js [data-enter] .hero__card, .js [data-enter] .hud { opacity: 0; }
        .js .is-in[data-enter] .sun { animation: rise 1.6s cubic-bezier(.2,.7,.2,1) both; }
        .js .is-in[data-enter] .hero__card { animation: fade .8s .3s ease-out both; }
        .js .is-in[data-enter] .hud { animation: fade .8s .5s ease-out both; }
        @keyframes rise { from { opacity: 0; transform: translate(-50%, -10%); } to { opacity: 1; transform: translate(-50%, -62%); } }
        @keyframes fade { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }

        /* pain: cassette labels */
        .sec--pain { background: linear-gradient(180deg, var(--night) 0%, var(--night-2) 100%); }
        .tapes { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px; margin-top: clamp(32px, 5vh, 52px); }
        .cass { position: relative; padding: 20px 22px 22px; border-radius: 10px; background: linear-gradient(160deg, #2A1160, #170838); border: 1px solid rgba(255,122,217,.5); box-shadow: 0 0 20px rgba(255,46,151,.15); transition: transform .2s, box-shadow .2s; }
        .cass:hover { transform: translateY(-4px); box-shadow: 0 0 30px rgba(255,46,151,.45); }
        .cass__top { display: flex; align-items: center; gap: 12px; margin-bottom: 12px; }
        .cass__n { font: 400 30px/1 var(--neon); color: var(--pink); text-shadow: var(--glow-p); }
        .cass__reels { flex: 1; height: 26px; border-radius: 13px; background: rgba(11,6,39,.8); border: 1px solid rgba(255,255,255,.15); display: flex; align-items: center; justify-content: space-between; padding: 0 8px; }
        .cass__reels i { width: 16px; height: 16px; border-radius: 50%; border: 3px dotted var(--muted); animation: reel 3s linear infinite; }
        @keyframes reel { to { transform: rotate(360deg); } }
        .cass p { color: var(--white); }
        .cass--last { grid-column: span 2; background: linear-gradient(90deg, rgba(255,61,0,.25), rgba(255,46,151,.25)), #170838; border-color: var(--magenta); }
        .cass--last strong { color: var(--sun-y); }

        /* services */
        .sec--paths { background: linear-gradient(180deg, var(--night-2), var(--plum) 120%); }
        .cards { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 22px; margin-top: clamp(32px, 5vh, 52px); }
        .card { position: relative; display: flex; flex-direction: column; min-height: 300px; padding: 28px 26px; border-radius: 8px; text-decoration: none; transition: transform .2s, box-shadow .2s; }
        .card::before { content: ""; position: absolute; left: 0; right: 0; top: 0; height: 4px; border-radius: 8px 8px 0 0; background: linear-gradient(90deg, var(--orange), var(--magenta), var(--cyan)); }
        .card:hover { transform: translateY(-6px); box-shadow: 0 0 34px rgba(255,46,151,.5); }
        .card__for { font: 400 12px/1 var(--retro); letter-spacing: .16em; text-transform: uppercase; color: var(--cyan); text-shadow: var(--glow-c); }
        .card__title { font: 800 clamp(22px, 2vw, 30px)/1.12 var(--sans); margin-top: 16px; text-transform: uppercase; }
        .card__note { color: var(--pink); margin-top: 12px; font-weight: 600; }
        .card__go { margin-top: auto; padding-top: 20px; font: 400 13px/1 var(--retro); letter-spacing: .12em; text-transform: uppercase; display: flex; align-items: center; gap: 10px; }
        .card__go svg { width: 22px; height: 22px; fill: none; stroke: currentColor; stroke-width: 2; transition: transform .2s; }
        .card:hover .card__go svg { transform: translateX(5px); }
        .dev { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px 28px; margin-top: 24px; padding: 18px 24px; border-radius: 8px; text-decoration: none; }
        .dev__k { font: 400 12px/1 var(--retro); letter-spacing: .16em; text-transform: uppercase; color: var(--pink); }
        .dev__v { flex: 1; min-width: 240px; }

        /* cases */
        .sec--cases { background: radial-gradient(ellipse at 50% 120%, rgba(255,46,151,.35), transparent 60%), var(--night); }
        .cases { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; margin-top: clamp(32px, 5vh, 52px); }
        .case { display: flex; flex-direction: column; padding: clamp(22px, 2.4vw, 34px); border-radius: 8px; }
        .case__head { display: flex; justify-content: space-between; align-items: baseline; gap: 12px; }
        .case__name { font: 800 22px/1.1 var(--sans); text-transform: uppercase; }
        .case__svc { font: 400 11px/1.3 var(--retro); letter-spacing: .1em; text-transform: uppercase; color: var(--cyan); text-align: right; }
        .case__what { color: var(--muted); font-size: 15px; margin-top: 6px; }
        .case__value { display: block; font: 400 clamp(40px, 4.4vw, 64px)/1.05 var(--retro); margin-top: 18px; overflow-wrap: anywhere; }
        .case__label { display: block; color: var(--muted); font-size: 15px; margin-top: 6px; }
        .case__rows { margin-top: 16px; }
        .case__rows div { display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: 12px; padding: 8px 0; border-top: 1px solid rgba(255,122,217,.25); font-size: 15px; }
        .case__rows dt { color: var(--muted); }
        .case__rows dd { font-weight: 600; color: var(--pink); text-align: right; }
        .case .link { margin-top: 10px; align-self: flex-start; overflow-wrap: anywhere; }
        .cases__more { margin-top: 32px; }

        /* guarantee: a second sunset */
        .guar { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: clamp(28px, 4vw, 64px); align-items: center; }
        .guar__big { font: 400 clamp(88px, 12vw, 180px)/1 var(--retro); text-align: center; }
        .guar__small { text-align: center; font: 400 clamp(22px, 2.4vw, 34px)/1.2 var(--neon); margin-top: 8px; }
        .guar__card { padding: clamp(26px, 3vw, 40px); border-radius: 8px; }
        .guar__body { color: var(--muted); max-width: 52ch; margin: 16px 0 24px; font-size: 18px; }
        .sec--guarantee .sun { top: 90%; width: min(60vw, 700px); opacity: .55; }
        .sec--guarantee .grid { top: 90%; }

        /* close */
        .sec--close { background: linear-gradient(180deg, var(--night), var(--night-2)); }
        .close { text-align: center; display: flex; flex-direction: column; align-items: center; }
        .close__title { font: 400 clamp(34px, 4.8vw, 70px)/1.08 var(--retro); max-width: 20ch; margin: 18px 0; text-transform: uppercase; }
        .close__title span { display: block; font-family: var(--neon); font-size: .8em; line-height: 1.25; margin-top: 6px; text-transform: none; }
        .close__sub { color: var(--muted); max-width: 54ch; margin-bottom: 28px; }
        .ps { margin-top: clamp(44px, 7vh, 72px); max-width: 760px; text-align: left; padding: 24px 28px; border-radius: 8px; }
        .ps b { font: 400 22px/1 var(--neon); color: var(--pink); text-shadow: var(--glow-p); margin-right: 8px; }

        /* footer */
        .foot { position: relative; z-index: 2; background: #07041A; border-top: 1px solid rgba(255,46,151,.5); padding: 52px 0 60px; }
        .foot__cols { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 28px; }
        .foot__h { font: 400 12px/1.3 var(--retro); letter-spacing: .14em; text-transform: uppercase; color: var(--cyan); margin-bottom: 12px; }
        .foot nav a { display: block; padding: 5px 0; text-decoration: none; color: var(--muted); }
        .foot nav a:hover { color: var(--pink); text-shadow: var(--glow-p); }
        .foot__legal { display: flex; flex-wrap: wrap; gap: 6px 24px; margin-top: 40px; padding-top: 16px; border-top: 1px solid rgba(255,122,217,.25); font-size: 14px; color: var(--muted); }

        @media (max-width: 1080px) {
            .cards { grid-template-columns: minmax(0, 1fr); max-width: 640px; }
            .card { min-height: 0; }
        }
        @media (max-width: 899px) {
            .nav__links .link { display: none; }
            main > section.hero { padding: 32px 0 64px; }
            .hud { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .tapes, .cases, .guar { grid-template-columns: minmax(0, 1fr); }
            .cass--last { grid-column: auto; }
            .sun { width: 80vw; }
            .palm { width: 80px; bottom: 30%; }
            .foot__cols { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 520px) {
            .mark { font-size: 17px; }
            .hero__actions .btn, .close .btn { width: 100%; }
            .palm--l { left: -20px; } .palm--r { right: -20px; }
            .case__head { flex-direction: column; } .case__svc { text-align: left; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .js [data-enter] .sun { opacity: 1; }
            .js [data-enter] .hero__card, .js [data-enter] .hud { opacity: 1; }
        }
    </style>
    <script>document.documentElement.classList.add('js');</script>
</head>
<body>
<a class="skip" href="#contenuto">Vai al contenuto</a>

@php
    $palm = '<svg viewBox="0 0 120 200" aria-hidden="true"><path d="M62 200c-4-50-2-100 4-140l-6-1c-6 40-8 90-4 141z"/><path d="M62 62c-20-18-44-20-60-8 22-4 40 2 56 14zM64 60c10-24 32-38 54-36-22 6-38 18-50 40zM60 64c-24-4-44 8-52 26 16-14 34-20 52-20zM66 62c24-6 44 4 52 22-16-12-34-16-52-14zM62 58c-6-22-2-42 12-56-6 18-8 36-6 56z"/></svg>';
@endphp

<header class="nav">
    <div class="wrap nav__bar">
        <a class="mark" href="{{ route('home') }}" aria-label="Produce a Value, home">Produce a Value</a>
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
        <div class="sky" aria-hidden="true"></div>
        <div class="stars" aria-hidden="true"></div>
        <div class="sun" aria-hidden="true"></div>
        <svg class="mountains" viewBox="0 0 1440 122" preserveAspectRatio="none" aria-hidden="true"><path d="M0 122L0 96 90 60 170 92 260 30 330 80 410 48 470 86 560 70 620 100 820 100 880 64 960 92 1040 26 1130 84 1200 52 1270 90 1350 44 1440 88 1440 122z"/></svg>
        <div class="grid" aria-hidden="true"></div>
        <span class="palm palm--l">{!! $palm !!}</span>
        <span class="palm palm--r">{!! $palm !!}</span>
        <div class="wrap">
            <div class="hero__card panel">
                <p class="tag">Performance marketing per e-commerce e lead generation</p>
                <h1 class="hero__title">
                    <span class="a chrome">+25% di ROAS in 90&nbsp;giorni.</span>
                    <span class="b neon-p">O ti ridiamo la fee.</span>
                </h1>
                <p class="hero__sub">Gestiamo Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è salito almeno del 25%, rimborsiamo tutto il costo agenzia. Scritto nel contratto.</p>
                <div class="hero__actions">
                    <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito</a>
                    <a class="btn btn--ghost" href="{{ route('risultati') }}">Guarda i risultati</a>
                </div>
            </div>
            <dl class="hud" aria-label="Risultati Concord Supply, primi 6 mesi">
                <div class="panel"><dd>$870.740</dd><dt>revenue in 6 mesi</dt></div>
                <div class="panel"><dd>37</dd><dt>ROAS globale</dt></div>
                <div class="panel"><dd>55%</dd><dt>utile netto ante imposte</dt></div>
                <div class="panel"><dd>$1,7 mln</dd><dt>previsione primo anno</dt></div>
            </dl>
            <p class="hud__src">Concord Supply, primi 6 mesi · brand reale · numeri pubblicabili · nessun NDA</p>
        </div>
    </section>

    <section class="sec--pain">
        <div class="wrap">
            <p class="tag">Il problema</p>
            <h2 class="sec__title">Il tuo budget pubblicitario sta pagando <span class="neon-p">gli errori di qualcun altro.</span></h2>
            <ol class="tapes">
                @php
                    $pains = [
                        'Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.',
                        'Le creatività girano da mesi. Il CPM sale, il CTR scende, e la risposta è sempre «alziamo il budget».',
                        'Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.',
                        'Ogni tentativo di scalare finisce con il costo per acquisto raddoppiato.',
                    ];
                @endphp
                @foreach ($pains as $i => $p)
                    <li class="cass">
                        <div class="cass__top"><span class="cass__n">{{ chr(65 + $i) }}</span><span class="cass__reels" aria-hidden="true"><i></i><i></i></span></div>
                        <p>{{ $p }}</p>
                    </li>
                @endforeach
                <li class="cass cass--last">
                    <div class="cass__top"><span class="cass__n">E</span><span class="cass__reels" aria-hidden="true"><i></i><i></i></span></div>
                    <p>Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi. <strong>Questo è il punto che abbiamo eliminato.</strong></p>
                </li>
            </ol>
        </div>
    </section>

    <section class="sec--paths">
        <div class="wrap">
            <p class="tag">Servizi</p>
            <h2 class="sec__title">Scegli il tuo caso. <span class="neon-c">Ognuno ha la sua garanzia.</span></h2>
            <ul class="cards">
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'marketing')
                    <li>
                        <a class="card panel" href="{{ route('servizi.show', $slug) }}">
                            <span class="card__for">{{ $s['nav'] }}</span>
                            <span class="card__title">{{ strip_tags($s['title']) }}</span>
                            <span class="card__note">{{ $s['nav_note'] }}</span>
                            <span class="card__go">Vedi il servizio <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <a class="dev panel" href="{{ route('servizi') }}">
                <span class="dev__k">Sviluppo su misura</span>
                <span class="dev__v">Funnel custom, ticketing per eventi, e-commerce Shopify o 100% custom.</span>
                <span class="link">Vedi tutti i servizi</span>
            </a>
        </div>
    </section>

    <section class="sec--cases">
        <div class="wrap">
            <p class="tag">Risultati</p>
            <h2 class="sec__title">Risultati con nome, cognome e sito.</h2>
            <p class="sec__lead">Niente «+300%» senza contesto: brand, periodo, cifra. Apri i siti e controlla.</p>
            <div class="cases">
                @foreach ($cases as $case)
                    <article class="case panel">
                        <header class="case__head">
                            <h3 class="case__name">{{ $case['name'] }}</h3>
                            <span class="case__svc">{{ $case['service'] }}</span>
                        </header>
                        <p class="case__what">{{ $case['what'] }}</p>
                        <p><span class="case__value chrome">{{ $case['headline']['value'] }}</span><span class="case__label">{{ $case['headline']['label'] }}</span></p>
                        <dl class="case__rows">
                            @foreach (array_slice($case['rows'], 0, 3) as [$k, $v])
                                <div><dt>{{ $k }}</dt><dd>{{ $v }}</dd></div>
                            @endforeach
                        </dl>
                        <a class="link" href="{{ $case['url'] }}" target="_blank" rel="noopener">{{ $case['domain'] }} ↗</a>
                    </article>
                @endforeach
            </div>
            <p class="cases__more"><a class="btn btn--ghost" href="{{ route('risultati') }}">Leggi i casi completi</a></p>
        </div>
    </section>

    <section class="sec--guarantee">
        <div class="sky" aria-hidden="true" style="background: linear-gradient(180deg, var(--night) 0%, var(--night-2) 40%, var(--plum) 62%, #8A1E78 80%, #E2337C 88%, #FF7A3D 90%, var(--night) 90.4%)"></div>
        <div class="sun" aria-hidden="true"></div>
        <div class="grid" aria-hidden="true"></div>
        <div class="wrap guar">
            <div aria-hidden="true">
                <p class="guar__big chrome">+25%</p>
                <p class="guar__small neon-c">o la fee torna a te</p>
            </div>
            <div class="guar__card panel">
                <p class="tag">Garanzia</p>
                <h2 class="sec__title">Se non portiamo il +25%, <span class="neon-p">la fee te la ridiamo.</span></h2>
                <p class="guar__body">Per gli e-commerce, rimborso totale dopo 90 giorni. Per la lead generation, lavoriamo gratis finché non ci arriviamo. Le condizioni le trovi scritte prima di firmare, non dopo.</p>
                <a class="btn" href="{{ route('garanzia') }}">Leggi la garanzia</a>
            </div>
        </div>
    </section>

    <section class="sec--close">
        <div class="wrap close">
            <p class="tag">Audit gratuito · valore 340 €</p>
            <h2 class="close__title"><span class="chrome" style="display:block; font-family:var(--retro); font-size:1em; margin:0">Almeno 10 errori nel tuo account.</span> <span class="neon-c">Trovati prima della call, gratis.</span></h2>
            <p class="close__sub">Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget. Valore 340 €, per te zero.</p>
            <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito</a>
            <p class="ps panel"><b>P.S.</b> Riassunto per chi è arrivato qui scorrendo: ti mostriamo almeno 10 errori gratis. Se poi lavoriamo insieme e il ROAS non sale del 25% in 90 giorni, la fee te la ridiamo. L’unico modo per perderci è continuare a pagare chi non garantisce niente.</p>
        </div>
    </section>

</main>

<footer class="foot">
    <div class="wrap">
        <div class="foot__cols">
            <div><a class="mark" href="{{ route('home') }}">Produce a Value</a></div>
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
