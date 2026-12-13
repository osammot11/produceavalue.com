{{--
    Variante estetica: CYBERCORE.
    Stessi contenuti della home (config/pav.php), solo lo stile cambia.
    Web "digitale" fine anni '90 / primi 2000, ottimista: blu elettrico su nero, griglia 3D wireframe,
    globo wireframe, finestre di sistema con barra del titolo, barre di caricamento, testo da terminale,
    font Michroma / Tektur / VT323, glow blu. Niente foto.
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
    <title>Cybercore — Produce a Value</title>
    <meta name="theme-color" content="#020617">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Michroma&family=Tektur:wght@400;600;800&family=VT323&display=swap">
    <style>
        :root {
            --bg: #020617;
            --bg-2: #05103A;
            --blue: #1F6BFF;
            --blue-l: #5EA8FF;
            --cyan: #3FF0FF;
            --green: #5CFF9D;
            --white: #EAF4FF;
            --muted: #9DB6D9;
            --orange: #FF3D00;
            --pad: clamp(16px, 4vw, 56px);
            --max: 1260px;
            --wide: "Michroma", "Tektur", sans-serif;
            --sans: "Tektur", system-ui, sans-serif;
            --term: "VT323", ui-monospace, monospace;
            --glow: 0 0 12px rgba(63,240,255,.55), 0 0 30px rgba(31,107,255,.35);
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body { margin: 0; background: var(--bg); color: var(--white); font: 400 17px/1.55 var(--sans); -webkit-font-smoothing: antialiased; overflow-x: hidden; }
        body::before { content: ""; position: fixed; inset: 0; pointer-events: none; z-index: 0; background: radial-gradient(ellipse at 50% -10%, rgba(31,107,255,.28), transparent 60%), repeating-linear-gradient(0deg, rgba(255,255,255,.025) 0 1px, transparent 1px 3px); }
        a { color: inherit; }
        h1, h2, h3, p, ol, ul, dl, dd { margin: 0; padding: 0; }
        ol, ul { list-style: none; }
        :focus-visible { outline: 2px solid var(--cyan); outline-offset: 3px; }
        .skip { position: absolute; left: var(--pad); top: -60px; background: var(--cyan); color: var(--bg); padding: 10px 14px; z-index: 100; }
        .skip:focus { top: 12px; }
        .wrap { position: relative; z-index: 1; width: 100%; max-width: calc(var(--max) + var(--pad) * 2); margin: 0 auto; padding: 0 var(--pad); }

        .term { font-family: var(--term); color: var(--green); font-size: 20px; line-height: 1.2; }
        .term::before { content: "> "; color: var(--cyan); }
        .cursor { display: inline-block; width: .55em; height: 1em; background: var(--green); vertical-align: -2px; margin-left: 4px; animation: blink 1s steps(1) infinite; }
        @keyframes blink { 50% { opacity: 0; } }

        /* the system window */
        .win { position: relative; background: linear-gradient(180deg, rgba(9,24,80,.92), rgba(3,10,40,.94)); border: 1px solid rgba(94,168,255,.6); border-radius: 8px; box-shadow: 0 0 0 1px rgba(2,6,23,.8), 0 18px 40px -16px rgba(0,0,0,.8), inset 0 1px 0 rgba(255,255,255,.12); overflow: hidden; }
        .win__bar { display: flex; align-items: center; gap: 10px; height: 32px; padding: 0 10px; background: linear-gradient(180deg, #2E7BFF, #0B3FC2 55%, #08329E); border-bottom: 1px solid rgba(94,168,255,.7); font: 400 11px/1 var(--wide); letter-spacing: .08em; text-transform: uppercase; color: #fff; }
        .win__ico { width: 16px; height: 16px; border-radius: 3px; background: radial-gradient(circle at 30% 30%, #fff, var(--cyan) 40%, var(--blue) 80%); box-shadow: inset 0 0 0 1px rgba(255,255,255,.5); flex: none; }
        .win__title { flex: 1; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .win__btns { display: flex; gap: 4px; }
        .win__btns i { width: 16px; height: 16px; border-radius: 3px; background: linear-gradient(180deg, #7DB4FF, #2F6FE0); box-shadow: inset 0 0 0 1px rgba(255,255,255,.55); }
        .win__btns i:last-child { background: linear-gradient(180deg, #FF8A66, #E0461C); }
        .win__body { padding: clamp(18px, 2.2vw, 30px); }

        .load { height: 14px; border: 1px solid rgba(94,168,255,.7); border-radius: 3px; padding: 2px; background: rgba(2,6,23,.6); }
        .load i { display: block; height: 100%; width: var(--w, 100%); background: repeating-linear-gradient(90deg, var(--cyan) 0 10px, transparent 10px 13px); box-shadow: var(--glow); animation: loadin 1.6s cubic-bezier(.3,.7,.2,1) both; }
        @keyframes loadin { from { width: 0; } }

        .tag { display: inline-flex; align-items: center; gap: 8px; font: 400 11px/1 var(--wide); letter-spacing: .14em; text-transform: uppercase; color: var(--cyan); padding: 7px 10px; border: 1px solid rgba(63,240,255,.5); border-radius: 3px; background: rgba(63,240,255,.06); }
        .tag::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: var(--green); box-shadow: 0 0 8px var(--green); }

        /* buttons and links */
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 10px; min-height: 52px; padding: 0 24px; border-radius: 6px; background: linear-gradient(180deg, #4D93FF 0%, #1F6BFF 45%, #0A49D6 100%); color: #fff; text-decoration: none; font: 600 16px/1 var(--sans); letter-spacing: .02em; border: 1px solid #9CC6FF; box-shadow: inset 0 1px 0 rgba(255,255,255,.55), 0 0 18px rgba(31,107,255,.5); transition: box-shadow .2s, transform .15s, filter .2s; }
        .btn:hover { box-shadow: inset 0 1px 0 rgba(255,255,255,.55), 0 0 28px rgba(63,240,255,.8); filter: brightness(1.12); }
        .btn:active { transform: translateY(1px); box-shadow: inset 0 2px 6px rgba(0,0,0,.4); }
        .btn svg { width: 18px; height: 18px; fill: none; stroke: currentColor; stroke-width: 2; }
        .btn--orange { background: linear-gradient(180deg, #FF7A4D, #FF3D00 50%, #D02F00); border-color: #FFB399; box-shadow: inset 0 1px 0 rgba(255,255,255,.5), 0 0 18px rgba(255,61,0,.45); }
        .btn--orange:hover { box-shadow: inset 0 1px 0 rgba(255,255,255,.5), 0 0 28px rgba(255,61,0,.75); }
        .link { display: inline-flex; align-items: center; min-height: 44px; color: var(--cyan); text-decoration: none; font-weight: 600; border-bottom: 1px dashed rgba(63,240,255,.6); transition: text-shadow .2s, border-color .2s; }
        .link:hover { text-shadow: var(--glow); border-bottom-style: solid; }

        /* nav */
        .nav { position: sticky; top: 0; z-index: 50; background: rgba(2,6,23,.85); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); border-bottom: 1px solid rgba(94,168,255,.35); }
        .nav__bar { display: flex; align-items: center; justify-content: space-between; height: 68px; gap: 16px; }
        .mark { display: inline-flex; align-items: center; gap: 10px; text-decoration: none; font: 400 14px/1 var(--wide); letter-spacing: .12em; text-transform: uppercase; }
        .mark svg { width: 34px; height: 34px; filter: drop-shadow(0 0 6px rgba(63,240,255,.7)); }
        .mark svg * { fill: none; stroke: var(--cyan); stroke-width: 1.2; }
        .nav__links { display: flex; align-items: center; gap: 28px; font-size: 15px; }
        .nav__links .link { color: var(--white); border-bottom-color: transparent; font-weight: 400; }
        .nav__links .link:hover { color: var(--cyan); border-bottom-color: var(--cyan); }
        .nav .btn { min-height: 42px; font-size: 14px; padding: 0 16px; }

        /* sections */
        main > section { position: relative; padding: clamp(72px, 11vh, 120px) 0; overflow: hidden; }
        @media (min-width: 900px) and (min-height: 700px) {
            main > section { min-height: 100svh; display: flex; align-items: center; }
            main > section.hero { min-height: calc(100svh - 69px); padding: clamp(28px, 4vh, 48px) 0; }
        }
        .floor { position: absolute; left: -50%; right: -50%; bottom: -10%; height: 55%; z-index: 0; pointer-events: none; background-image: linear-gradient(rgba(31,107,255,.55) 1px, transparent 1px), linear-gradient(90deg, rgba(31,107,255,.55) 1px, transparent 1px); background-size: 60px 60px; transform: perspective(500px) rotateX(62deg); transform-origin: 50% 0; -webkit-mask-image: linear-gradient(to bottom, transparent, #000 40%); mask-image: linear-gradient(to bottom, transparent, #000 40%); }
        .sec__title { font: 800 clamp(34px, 4.2vw, 60px)/1.05 var(--sans); letter-spacing: -.01em; max-width: 20ch; margin-top: 16px; }
        .sec__title span { color: var(--cyan); text-shadow: var(--glow); }
        .sec__lead { color: var(--muted); max-width: 52ch; margin-top: 14px; }

        /* hero */
        .hero__grid { display: grid; grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr); gap: clamp(28px, 4vw, 64px); align-items: center; }
        .hero__title { font: 400 clamp(36px, min(4.6vw, 7.4vh), 68px)/1.08 var(--wide); letter-spacing: -.01em; margin: 18px 0 18px; text-transform: uppercase; }
        .hero__title span { display: block; color: var(--cyan); text-shadow: var(--glow); }
        .hero__sub { color: var(--muted); max-width: 52ch; font-size: clamp(16px, 1.25vw, 18px); }
        .hero__actions { display: flex; flex-wrap: wrap; align-items: center; gap: 16px 28px; margin-top: 26px; }
        .hero__term { margin-top: 22px; }

        .globe { display: block; width: 120px; height: 120px; margin: 0 auto 6px; }
        .globe * { fill: none; stroke: var(--cyan); stroke-width: 1; }
        .globe .spin { animation: spin 14s linear infinite; transform-origin: 60px 60px; transform-box: view-box; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .stat__big { text-align: center; font: 800 clamp(40px, 4.4vw, 64px)/1 var(--sans); color: var(--white); text-shadow: var(--glow); }
        .stat__unit { text-align: center; font-family: var(--term); color: var(--green); font-size: 22px; margin-top: 2px; }
        .stat__rows { margin-top: 16px; }
        .stat__rows div { display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: 12px; align-items: center; padding: 8px 0; border-top: 1px dashed rgba(94,168,255,.35); font-size: 15px; }
        .stat__rows dt { color: var(--muted); }
        .stat__rows dd { font: 400 22px/1 var(--term); color: var(--cyan); }
        .stat__foot { margin-top: 12px; font: 400 18px/1.2 var(--term); color: var(--muted); }

        /* entrance, once: the window opens */
        .js [data-enter] .hero__copy, .js [data-enter] .win { opacity: 0; }
        .js .is-in[data-enter] .hero__copy { animation: boot .7s ease-out both; }
        .js .is-in[data-enter] .win { animation: open .6s .2s cubic-bezier(.2,.9,.3,1.2) both; }
        @keyframes boot { from { opacity: 0; filter: blur(6px); transform: translateY(12px); } to { opacity: 1; filter: none; transform: none; } }
        @keyframes open { from { opacity: 0; transform: scale(.85); } to { opacity: 1; transform: none; } }

        /* pain: error dialogs */
        .errors { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px; margin-top: clamp(32px, 5vh, 52px); }
        .err { transition: transform .2s, box-shadow .2s; }
        .err:hover { transform: translateY(-4px); box-shadow: 0 0 0 1px rgba(63,240,255,.6), 0 0 26px rgba(31,107,255,.45); }
        .err .win__body { display: grid; grid-template-columns: 44px minmax(0, 1fr); gap: 14px; align-items: start; }
        .err__ico { width: 40px; height: 40px; border-radius: 50%; display: grid; place-items: center; font: 800 20px/1 var(--sans); color: #fff; background: radial-gradient(circle at 35% 30%, #FFE08A, #F2A60C 55%, #A86400); box-shadow: inset 0 0 0 1px rgba(255,255,255,.5); }
        .err p { font-size: 16px; }
        .err--last { grid-column: span 2; }
        .err--last .win__bar { background: linear-gradient(180deg, #FF7A4D, #FF3D00 55%, #B92A00); }
        .err--last .err__ico { background: radial-gradient(circle at 35% 30%, #A6FFD0, var(--green) 55%, #138A4A); color: var(--bg); }
        .err--last strong { color: var(--green); }

        /* services: app icons */
        .apps { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 22px; margin-top: clamp(32px, 5vh, 52px); }
        .app { display: flex; flex-direction: column; min-height: 290px; text-decoration: none; transition: transform .2s, box-shadow .2s; }
        .app:hover { transform: translateY(-5px); box-shadow: 0 0 0 1px rgba(63,240,255,.7), 0 0 30px rgba(63,240,255,.35); }
        .app .win__body { display: flex; flex-direction: column; flex: 1; }
        .app__icon { width: 56px; height: 56px; border-radius: 14px; display: grid; place-items: center; background: linear-gradient(160deg, #6BB0FF, #1F6BFF 50%, #0A3BB0); box-shadow: inset 0 1px 0 rgba(255,255,255,.6), 0 6px 14px -4px rgba(31,107,255,.8); }
        .app__icon svg { width: 30px; height: 30px; fill: none; stroke: #fff; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .app__for { font: 400 11px/1 var(--wide); letter-spacing: .12em; text-transform: uppercase; color: var(--cyan); margin-top: 18px; }
        .app__title { font: 800 clamp(22px, 2vw, 28px)/1.12 var(--sans); margin-top: 10px; }
        .app__note { font-family: var(--term); font-size: 20px; color: var(--green); margin-top: 10px; }
        .app__go { margin-top: auto; padding-top: 18px; display: flex; align-items: center; gap: 10px; font-size: 14px; color: var(--muted); }
        .app__go .load { flex: 1; }
        .dev { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px 28px; margin-top: 24px; padding: 18px 22px; border: 1px dashed rgba(94,168,255,.6); border-radius: 8px; text-decoration: none; background: rgba(5,16,58,.5); }
        .dev:hover { border-style: solid; }
        .dev__k { font: 400 11px/1 var(--wide); letter-spacing: .12em; text-transform: uppercase; color: var(--cyan); }
        .dev__v { flex: 1; min-width: 240px; }

        /* cases: data panels */
        .cases { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; margin-top: clamp(32px, 5vh, 52px); }
        .case .win__body { display: flex; flex-direction: column; }
        .case__svc { font-family: var(--term); color: var(--green); font-size: 19px; }
        .case__name { font: 800 24px/1.1 var(--sans); margin-top: 4px; }
        .case__what { color: var(--muted); font-size: 15px; margin-top: 6px; }
        .case__value { display: block; font: 800 clamp(40px, 4.2vw, 60px)/1 var(--sans); color: var(--white); text-shadow: var(--glow); margin-top: 18px; overflow-wrap: anywhere; }
        .case__label { display: block; color: var(--muted); font-size: 15px; margin-top: 6px; }
        .case .load { margin-top: 14px; }
        .case__rows { margin-top: 14px; }
        .case__rows div { display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: 12px; padding: 7px 0; border-top: 1px dashed rgba(94,168,255,.35); font-size: 14px; }
        .case__rows dt { color: var(--muted); }
        .case__rows dd { font: 400 20px/1 var(--term); color: var(--cyan); text-align: right; }
        .case .link { margin-top: 10px; align-self: flex-start; font-size: 15px; overflow-wrap: anywhere; }
        .cases__more { margin-top: 32px; }

        /* guarantee */
        .guar { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: clamp(28px, 4vw, 64px); align-items: center; }
        .shield { width: min(100%, 420px); justify-self: center; }
        .shield .win__body { text-align: center; padding: 34px 24px 30px; }
        .shield__big { font: 400 clamp(46px, 5.4vw, 80px)/1 var(--wide); white-space: nowrap; color: var(--white); text-shadow: var(--glow); }
        .shield .load { margin: 18px 0 10px; }
        .shield__ok { font-family: var(--term); font-size: 22px; color: var(--green); }
        .guar__body { color: var(--muted); max-width: 52ch; margin: 18px 0 26px; font-size: 18px; }

        /* close */
        .close { text-align: center; display: flex; flex-direction: column; align-items: center; }
        .close__title { font: 400 clamp(32px, 4.4vw, 62px)/1.1 var(--wide); text-transform: uppercase; max-width: 22ch; margin: 18px 0; }
        .close__title span { display: block; color: var(--cyan); text-shadow: var(--glow); }
        .close__sub { color: var(--muted); max-width: 54ch; margin-bottom: 30px; }
        .ps { margin-top: clamp(44px, 7vh, 72px); max-width: 760px; text-align: left; }
        .ps .win__body { font-family: var(--term); font-size: 21px; line-height: 1.3; color: var(--white); }
        .ps b { color: var(--green); font-weight: 400; }

        /* footer */
        .foot { position: relative; z-index: 1; border-top: 1px solid rgba(94,168,255,.35); padding: 52px 0 60px; background: rgba(2,6,23,.9); }
        .foot__cols { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 28px; }
        .foot__h { font: 400 11px/1.3 var(--wide); letter-spacing: .12em; text-transform: uppercase; color: var(--cyan); margin-bottom: 12px; }
        .foot nav a { display: block; padding: 5px 0; text-decoration: none; color: var(--muted); font-size: 15px; }
        .foot nav a:hover { color: var(--cyan); text-shadow: var(--glow); }
        .foot__legal { display: flex; flex-wrap: wrap; gap: 6px 24px; margin-top: 40px; padding-top: 16px; border-top: 1px dashed rgba(94,168,255,.35); font: 400 17px/1.3 var(--term); color: var(--muted); }

        @media (max-width: 1080px) {
            .apps { grid-template-columns: minmax(0, 1fr); max-width: 640px; }
            .app { min-height: 0; }
        }
        @media (max-width: 899px) {
            .nav__links .link { display: none; }
            .hero__grid, .guar, .cases { grid-template-columns: minmax(0, 1fr); }
            .errors { grid-template-columns: minmax(0, 1fr); }
            .err--last { grid-column: auto; }
            .foot__cols { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 520px) {
            .mark span { display: none; }
            .hero__actions .btn, .close .btn { width: 100%; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .js [data-enter] .hero__copy, .js [data-enter] .win { opacity: 1; }
        }
    </style>
    <script>document.documentElement.classList.add('js');</script>
</head>
<body>
<a class="skip" href="#contenuto">Vai al contenuto</a>

@php
    $bar = fn ($t) => '<div class="win__bar"><span class="win__ico" aria-hidden="true"></span><span class="win__title">'.e($t).'</span><span class="win__btns" aria-hidden="true"><i></i><i></i><i></i></span></div>';
    $icons = [
        '<svg viewBox="0 0 24 24"><path d="M3 4h2l2.4 11h11L21 7H6.2"/><circle cx="9" cy="19" r="1.6"/><circle cx="17" cy="19" r="1.6"/></svg>',
        '<svg viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>',
        '<svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4M7 9h4M7 12h8"/></svg>',
    ];
@endphp

<header class="nav">
    <div class="wrap nav__bar">
        <a class="mark" href="{{ route('home') }}" aria-label="Produce a Value, home">
            <svg viewBox="0 0 34 34" aria-hidden="true"><circle cx="17" cy="17" r="15"/><ellipse cx="17" cy="17" rx="7" ry="15"/><path d="M2 17h30M5 9h24M5 25h24"/></svg>
            <span>Produce a Value</span>
        </a>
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
        <div class="floor" aria-hidden="true"></div>
        <div class="wrap hero__grid">
            <div class="hero__copy">
                <p class="tag">Performance marketing per e-commerce e lead generation</p>
                <h1 class="hero__title">+25% di ROAS in 90&nbsp;giorni. <span>O ti ridiamo la&nbsp;fee.</span></h1>
                <p class="hero__sub">Gestiamo Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è salito almeno del 25%, rimborsiamo tutto il costo agenzia. Scritto nel contratto.</p>
                <div class="hero__actions">
                    <a class="btn btn--orange" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
                    <a class="link" href="{{ route('risultati') }}">Guarda i risultati</a>
                </div>
                <p class="term hero__term" aria-hidden="true">garanzia scritta nel contratto<span class="cursor"></span></p>
            </div>

            <aside class="win" aria-label="Risultati Concord Supply, primi 6 mesi">
                {!! $bar('concord_supply.dat — primi 6 mesi') !!}
                <div class="win__body">
                    <svg class="globe" viewBox="0 0 120 120" aria-hidden="true"><circle cx="60" cy="60" r="54"/><g class="spin"><ellipse cx="60" cy="60" rx="24" ry="54"/><ellipse cx="60" cy="60" rx="44" ry="54"/></g><path d="M6 60h108M14 32h92M14 88h92"/></svg>
                    <p class="stat__big">$870.740</p>
                    <p class="stat__unit">revenue</p>
                    <div class="load" aria-hidden="true"><i></i></div>
                    <dl class="stat__rows">
                        <div><dt>ROAS globale</dt><dd>37</dd></div>
                        <div><dt>Ordine medio</dt><dd>oltre $2.950</dd></div>
                        <div><dt>Utile netto ante imposte</dt><dd>55%</dd></div>
                        <div><dt>Previsione primo anno</dt><dd>$1,7 mln</dd></div>
                    </dl>
                    <p class="stat__foot">Brand reale · numeri pubblicabili · nessun NDA</p>
                </div>
            </aside>
        </div>
    </section>

    <section class="sec--pain">
        <div class="wrap">
            <p class="tag">Il problema</p>
            <h2 class="sec__title">Il tuo budget pubblicitario sta pagando <span>gli errori di qualcun altro.</span></h2>
            <ol class="errors">
                @php
                    $pains = [
                        'Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.',
                        'Le creatività girano da mesi. Il CPM sale, il CTR scende, e la risposta è sempre «alziamo il budget».',
                        'Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.',
                        'Ogni tentativo di scalare finisce con il costo per acquisto raddoppiato.',
                    ];
                @endphp
                @foreach ($pains as $i => $p)
                    <li class="win err">
                        {!! $bar('errore_'.chr(97 + $i).'.exe') !!}
                        <div class="win__body"><span class="err__ico" aria-hidden="true">!</span><p><b class="term" style="font-size:20px">{{ chr(65 + $i) }}</b> {{ $p }}</p></div>
                    </li>
                @endforeach
                <li class="win err err--last">
                    {!! $bar('errore_e.exe — risolto') !!}
                    <div class="win__body"><span class="err__ico" aria-hidden="true">✓</span><p><b class="term" style="font-size:20px">E</b> Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi. <strong>Questo è il punto che abbiamo eliminato.</strong></p></div>
                </li>
            </ol>
        </div>
    </section>

    <section class="sec--paths">
        <div class="wrap">
            <p class="tag">Servizi</p>
            <h2 class="sec__title">Scegli il tuo caso. <span>Ognuno ha la sua garanzia.</span></h2>
            <ul class="apps">
                @php $i = 0; @endphp
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'marketing')
                    <li>
                        <a class="win app" href="{{ route('servizi.show', $slug) }}">
                            {!! $bar(\Illuminate\Support\Str::slug($s['nav']).'.app') !!}
                            <div class="win__body">
                                <span class="app__icon" aria-hidden="true">{!! $icons[$i % 3] !!}</span>
                                <span class="app__for">{{ $s['nav'] }}</span>
                                <span class="app__title">{{ strip_tags($s['title']) }}</span>
                                <span class="app__note">{{ $s['nav_note'] }}</span>
                                <span class="app__go">Vedi il servizio <span class="load" aria-hidden="true"><i style="--w: {{ 40 + $i * 25 }}%"></i></span></span>
                            </div>
                        </a>
                    </li>
                    @php $i++; @endphp
                @endforeach
            </ul>
            <a class="dev" href="{{ route('servizi') }}">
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
                @foreach ($cases as $key => $case)
                    <article class="win case">
                        {!! $bar($key.'.log') !!}
                        <div class="win__body">
                            <p class="case__svc">{{ $case['service'] }}</p>
                            <h3 class="case__name">{{ $case['name'] }}</h3>
                            <p class="case__what">{{ $case['what'] }}</p>
                            <p><span class="case__value">{{ $case['headline']['value'] }}</span><span class="case__label">{{ $case['headline']['label'] }}</span></p>
                            <div class="load" aria-hidden="true"><i></i></div>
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
            <p class="cases__more"><a class="btn" href="{{ route('risultati') }}">Leggi i casi completi</a></p>
        </div>
    </section>

    <section class="sec--guarantee">
        <div class="floor" aria-hidden="true"></div>
        <div class="wrap guar">
            <div class="win shield" aria-hidden="true">
                {!! $bar('garanzia.sys') !!}
                <div class="win__body">
                    <p class="shield__big">+25%</p>
                    <div class="load"><i></i></div>
                    <p class="shield__ok">o la fee torna a te · OK</p>
                </div>
            </div>
            <div>
                <p class="tag">Garanzia</p>
                <h2 class="sec__title">Se non portiamo il +25%, <span>la fee te la ridiamo.</span></h2>
                <p class="guar__body">Per gli e-commerce, rimborso totale dopo 90 giorni. Per la lead generation, lavoriamo gratis finché non ci arriviamo. Le condizioni le trovi scritte prima di firmare, non dopo.</p>
                <a class="btn" href="{{ route('garanzia') }}">Leggi la garanzia</a>
            </div>
        </div>
    </section>

    <section class="sec--close">
        <div class="wrap close">
            <p class="tag">Audit gratuito · valore 340 €</p>
            <h2 class="close__title">Almeno 10 errori nel tuo account. <span>Trovati prima della call, gratis.</span></h2>
            <p class="close__sub">Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget. Valore 340 €, per te zero.</p>
            <a class="btn btn--orange" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
            <div class="win ps">
                {!! $bar('ps.txt') !!}
                <p class="win__body"><b>P.S.</b> Riassunto per chi è arrivato qui scorrendo: ti mostriamo almeno 10 errori gratis. Se poi lavoriamo insieme e il ROAS non sale del 25% in 90 giorni, la fee te la ridiamo. L’unico modo per perderci è continuare a pagare chi non garantisce niente.</p>
            </div>
        </div>
    </section>

</main>

<footer class="foot">
    <div class="wrap">
        <div class="foot__cols">
            <div><a class="mark" href="{{ route('home') }}"><svg viewBox="0 0 34 34" aria-hidden="true"><circle cx="17" cy="17" r="15"/><ellipse cx="17" cy="17" rx="7" ry="15"/><path d="M2 17h30M5 9h24M5 25h24"/></svg><span>Produce a Value</span></a></div>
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
