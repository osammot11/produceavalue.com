{{--
    Variante estetica: CYBERPUNK.
    Stessi contenuti della home (config/pav.php), solo lo stile cambia.
    Notte neon: nero-blu, giallo #FCEE0A, ciano #00F0FF, rosa #FF2A6D, arancio #FF3D00.
    Angoli tagliati, HUD con bracket, scanline, glitch leggero sui titoli, pioggia in CSS.
    Orbitron (display), Rajdhani (testo), Share Tech Mono (terminale).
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
    <title>Cyberpunk — Produce a Value</title>
    <meta name="theme-color" content="#05060D">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600;800;900&family=Rajdhani:wght@500;600;700&family=Share+Tech+Mono&display=swap">
    <style>
        :root {
            --night: #05060D;
            --deep: #0B0F1E;
            --panel: rgba(12, 18, 36, .86);
            --yellow: #FCEE0A;
            --cyan: #00F0FF;
            --pink: #FF2A6D;
            --orange: #FF3D00;
            --text: #E6F1FF;
            --muted: #9FB3CC;
            --pad: clamp(16px, 4vw, 52px);
            --max: 1240px;
            --display: "Orbitron", system-ui, sans-serif;
            --body: "Rajdhani", system-ui, sans-serif;
            --mono: "Share Tech Mono", ui-monospace, monospace;
            --cut: polygon(0 0, calc(100% - 18px) 0, 100% 18px, 100% 100%, 18px 100%, 0 calc(100% - 18px));
            --cut-sm: polygon(0 0, calc(100% - 10px) 0, 100% 10px, 100% 100%, 10px 100%, 0 calc(100% - 10px));
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; color-scheme: dark; }
        body { margin: 0; background: var(--night); color: var(--text); font: 500 18px/1.5 var(--body); -webkit-font-smoothing: antialiased; overflow-x: hidden; }
        body::after { content: ""; position: fixed; inset: 0; z-index: 90; pointer-events: none; background: repeating-linear-gradient(0deg, rgba(0,0,0,.18) 0 1px, transparent 1px 3px); mix-blend-mode: multiply; }
        a { color: inherit; }
        h1, h2, h3, p, ol, ul, dl, dd { margin: 0; padding: 0; }
        ol, ul { list-style: none; }
        :focus-visible { outline: 2px solid var(--yellow); outline-offset: 3px; }
        .skip { position: absolute; left: var(--pad); top: -60px; background: var(--yellow); color: #000; padding: 10px 14px; z-index: 100; font-family: var(--mono); }
        .skip:focus { top: 12px; }
        .wrap { width: 100%; max-width: calc(var(--max) + var(--pad) * 2); margin: 0 auto; padding: 0 var(--pad); }

        .sys { font: 400 14px/1.3 var(--mono); color: var(--cyan); text-transform: uppercase; letter-spacing: .06em; }
        .sys::before { content: "> "; color: var(--pink); }
        .blink { display: inline-block; width: .6em; height: 1em; background: var(--cyan); vertical-align: -2px; margin-left: 4px; animation: blink 1s steps(1) infinite; }
        @keyframes blink { 50% { opacity: 0; } }
        .neon-y { color: var(--yellow); text-shadow: 0 0 8px rgba(252,238,10,.6), 0 0 24px rgba(252,238,10,.3); }
        .neon-c { color: var(--cyan); text-shadow: 0 0 8px rgba(0,240,255,.6), 0 0 24px rgba(0,240,255,.3); }
        .neon-p { color: var(--pink); text-shadow: 0 0 8px rgba(255,42,109,.6), 0 0 24px rgba(255,42,109,.3); }

        /* glitch: two coloured ghosts that jitter briefly */
        .glitch { position: relative; }
        .glitch::before, .glitch::after { content: attr(data-text); position: absolute; inset: 0; pointer-events: none; }
        .glitch::before { color: var(--cyan); transform: translate(-2px, 0); clip-path: inset(0 0 60% 0); opacity: .7; animation: g1 4s infinite steps(1); }
        .glitch::after { color: var(--pink); transform: translate(2px, 0); clip-path: inset(55% 0 0 0); opacity: .7; animation: g2 4s infinite steps(1); }
        @keyframes g1 { 0%, 88%, 100% { transform: translate(-2px, 0); clip-path: inset(0 0 60% 0); } 90% { transform: translate(-6px, -1px); clip-path: inset(10% 0 70% 0); } 93% { transform: translate(4px, 1px); clip-path: inset(40% 0 30% 0); } }
        @keyframes g2 { 0%, 88%, 100% { transform: translate(2px, 0); clip-path: inset(55% 0 0 0); } 91% { transform: translate(6px, 1px); clip-path: inset(70% 0 5% 0); } 94% { transform: translate(-4px, 0); clip-path: inset(20% 0 55% 0); } }

        /* HUD frame with corner brackets */
        .hud { position: relative; padding: 26px; background: var(--panel); clip-path: var(--cut); }
        .hud::before { content: ""; position: absolute; inset: 0; pointer-events: none; clip-path: var(--cut); background:
            linear-gradient(var(--c, var(--cyan)), var(--c, var(--cyan))) 0 0 / 22px 2px no-repeat,
            linear-gradient(var(--c, var(--cyan)), var(--c, var(--cyan))) 0 0 / 2px 22px no-repeat,
            linear-gradient(var(--c, var(--cyan)), var(--c, var(--cyan))) 100% 100% / 22px 2px no-repeat,
            linear-gradient(var(--c, var(--cyan)), var(--c, var(--cyan))) 100% 100% / 2px 22px no-repeat; }
        .hud::after { content: ""; position: absolute; inset: 0; pointer-events: none; clip-path: var(--cut); box-shadow: inset 0 0 0 1px rgba(0,240,255,.22); }

        /* buttons and links */
        .btn { position: relative; display: inline-flex; align-items: center; gap: 12px; min-height: 52px; padding: 0 26px; background: var(--yellow); color: #05060D; text-decoration: none; font: 800 14px/1 var(--display); text-transform: uppercase; letter-spacing: .08em; clip-path: var(--cut-sm); transition: background .15s, transform .1s, box-shadow .15s; }
        .btn::after { content: ""; position: absolute; right: 14px; bottom: 6px; width: 18px; height: 3px; background: #05060D; opacity: .5; }
        .btn:hover { background: var(--cyan); }
        .btn:active { transform: translate(1px, 1px); }
        .btn--pink { background: var(--pink); color: #fff; }
        .btn--pink::after { background: #fff; }
        .btn--pink:hover { background: var(--yellow); color: #05060D; }
        .btn--ghost { background: transparent; color: var(--cyan); box-shadow: inset 0 0 0 2px var(--cyan); }
        .btn--ghost::after { background: var(--cyan); }
        .btn--ghost:hover { background: rgba(0,240,255,.12); color: var(--yellow); box-shadow: inset 0 0 0 2px var(--yellow); }
        .link { display: inline-flex; align-items: center; gap: 8px; min-height: 44px; font: 400 15px/1 var(--mono); color: var(--cyan); text-decoration: none; text-transform: uppercase; letter-spacing: .04em; }
        .link::before { content: "["; color: var(--pink); }
        .link::after { content: "]"; color: var(--pink); }
        .link:hover { color: var(--yellow); text-shadow: 0 0 10px rgba(252,238,10,.6); }

        /* nav */
        .nav { position: sticky; top: 0; z-index: 50; background: rgba(5,6,13,.88); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); border-bottom: 1px solid rgba(0,240,255,.3); box-shadow: 0 1px 18px rgba(0,240,255,.12); }
        .nav__bar { display: flex; align-items: center; justify-content: space-between; height: 66px; gap: 16px; }
        .mark { display: inline-flex; align-items: center; gap: 10px; text-decoration: none; font: 800 15px/1 var(--display); letter-spacing: .1em; text-transform: uppercase; }
        .mark b { display: grid; place-items: center; height: 30px; padding: 0 8px; background: var(--pink); color: #fff; font-size: 12px; clip-path: var(--cut-sm); }
        .nav__links { display: flex; align-items: center; gap: 22px; }
        .nav__links .link::before, .nav__links .link::after { opacity: 0; transition: opacity .15s; }
        .nav__links .link:hover::before, .nav__links .link:hover::after { opacity: 1; }
        .nav .btn { min-height: 42px; padding: 0 18px; font-size: 12px; }

        /* sections */
        main > section { position: relative; padding: clamp(80px, 12vh, 130px) 0; overflow: hidden; border-top: 1px solid rgba(255,42,109,.25); }
        main > section.hero { border-top: 0; }
        @media (min-width: 900px) and (min-height: 700px) {
            main > section { min-height: 100svh; display: flex; align-items: center; }
            main > section.hero { min-height: calc(100svh - 66px); padding: clamp(32px, 5vh, 56px) 0; }
        }
        .sec__title { font: 800 clamp(30px, 3.8vw, 54px)/1.08 var(--display); text-transform: uppercase; letter-spacing: .01em; margin-top: 16px; max-width: 20ch; }
        .sec__lead { color: var(--muted); max-width: 50ch; margin-top: 16px; font-size: 19px; }

        /* grounds */
        .city { position: absolute; inset: 0; pointer-events: none; z-index: 0; }
        .city::before { content: ""; position: absolute; inset: 0; background:
            radial-gradient(900px 420px at 80% 10%, rgba(255,42,109,.22), transparent 65%),
            radial-gradient(700px 380px at 10% 90%, rgba(0,240,255,.16), transparent 65%),
            linear-gradient(180deg, #070A18, var(--night)); }
        .city::after { content: ""; position: absolute; left: -10%; right: -10%; bottom: -2px; height: 46%; background:
            linear-gradient(rgba(0,240,255,.35) 1px, transparent 1px) 0 0 / 100% 36px,
            linear-gradient(90deg, rgba(0,240,255,.35) 1px, transparent 1px) 0 0 / 64px 100%;
            transform: perspective(420px) rotateX(62deg); transform-origin: bottom; -webkit-mask-image: linear-gradient(to top, #000 10%, transparent 90%); mask-image: linear-gradient(to top, #000 10%, transparent 90%); }
        .rain { position: absolute; inset: -100px 0 0; pointer-events: none; z-index: 0; opacity: .35; background:
            repeating-linear-gradient(100deg, transparent 0 46px, rgba(0,240,255,.5) 46px 47px, transparent 47px 120px);
            background-size: 240px 140px; animation: rain .7s linear infinite; }
        @keyframes rain { to { background-position: -24px 140px; } }
        .wrap { position: relative; z-index: 1; }

        /* hero */
        .hero__grid { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr); gap: clamp(32px, 4vw, 64px); align-items: center; }
        .hero__title { font: 900 clamp(40px, min(5.4vw, 8.6vh), 80px)/1.02 var(--display); text-transform: uppercase; letter-spacing: -.005em; margin: 20px 0 22px; }
        .hero__title > span { display: block; }
        .hero__sub { color: var(--muted); font-size: clamp(18px, 1.4vw, 21px); max-width: 48ch; }
        .hero__actions { display: flex; flex-wrap: wrap; align-items: center; gap: 16px 24px; margin-top: 30px; }
        .readout { --c: var(--yellow); }
        .readout__head { display: flex; justify-content: space-between; gap: 12px; font: 400 13px/1.3 var(--mono); color: var(--muted); text-transform: uppercase; padding-bottom: 14px; border-bottom: 1px dashed rgba(0,240,255,.35); }
        .readout__head span:last-child { color: var(--yellow); }
        .readout__big { display: block; font: 900 clamp(40px, 4.2vw, 64px)/1 var(--display); margin: 18px 0 4px; }
        .readout__unit { font: 400 14px/1 var(--mono); color: var(--muted); text-transform: uppercase; }
        .readout dl { margin-top: 18px; display: grid; gap: 8px; }
        .readout dl div { display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: 12px; align-items: center; font: 400 15px/1.3 var(--mono); }
        .readout dt { color: var(--muted); text-transform: uppercase; }
        .readout dt::before { content: "> STATUS: "; color: var(--pink); }
        .readout dd { color: var(--cyan); }
        .readout__bar { height: 6px; margin-top: 18px; background: rgba(0,240,255,.12); position: relative; overflow: hidden; }
        .readout__bar::after { content: ""; position: absolute; inset: 0; width: 100%; background: linear-gradient(90deg, var(--pink), var(--yellow)); box-shadow: 0 0 14px var(--yellow); }
        .readout__foot { margin-top: 12px; font: 400 12px/1.3 var(--mono); color: var(--muted); text-transform: uppercase; }

        .js [data-enter] .hero__copy, .js [data-enter] .readout { opacity: 0; }
        .js .is-in[data-enter] .hero__copy { animation: boot .6s steps(6) both; }
        .js .is-in[data-enter] .readout { animation: boot .6s .2s steps(6) both; }
        @keyframes boot { 0% { opacity: 0; transform: translateX(-12px); filter: brightness(3); } 50% { opacity: .6; } 100% { opacity: 1; transform: none; filter: none; } }

        /* pain */
        .pain { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.4fr); gap: clamp(32px, 5vw, 64px); align-items: start; }
        .errors { display: grid; gap: 12px; }
        .err { --c: var(--pink); display: grid; grid-template-columns: 74px minmax(0, 1fr); gap: 16px; align-items: center; padding: 16px 20px; }
        .err__code { font: 400 13px/1.2 var(--mono); color: var(--pink); text-transform: uppercase; }
        .err__code b { display: block; font: 900 26px/1 var(--display); color: var(--text); }
        .err p { font-size: 18px; }
        .err--last { --c: var(--yellow); background: rgba(252,238,10,.08); }
        .err--last .err__code { color: var(--yellow); }
        .err--last strong { color: var(--yellow); font-weight: 700; }

        /* paths */
        .paths { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; margin-top: clamp(36px, 6vh, 56px); }
        .path { display: flex; flex-direction: column; min-height: 290px; text-decoration: none; transition: transform .15s, background .15s; }
        .path:nth-child(1) { --c: var(--yellow); } .path:nth-child(2) { --c: var(--cyan); } .path:nth-child(3) { --c: var(--pink); }
        li:nth-child(1) .path { --c: var(--yellow); } li:nth-child(2) .path { --c: var(--cyan); } li:nth-child(3) .path { --c: var(--pink); }
        .path:hover { transform: translateY(-3px); background: rgba(18,28,56,.95); }
        .path__for { font: 400 13px/1 var(--mono); color: var(--c); text-transform: uppercase; letter-spacing: .08em; }
        .path__title { font: 800 clamp(20px, 1.8vw, 26px)/1.2 var(--display); text-transform: uppercase; margin-top: 18px; }
        .path__note { color: var(--muted); margin-top: 10px; }
        .path__go { margin-top: auto; padding-top: 20px; font: 400 14px/1 var(--mono); text-transform: uppercase; color: var(--c); display: flex; justify-content: space-between; align-items: center; }
        .path__go::after { content: ">>"; transition: transform .15s; }
        .path:hover .path__go::after { transform: translateX(6px); }
        .dev { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px 24px; margin-top: 18px; padding: 18px 24px; text-decoration: none; border: 1px dashed rgba(0,240,255,.45); transition: background .15s; }
        .dev:hover { background: rgba(0,240,255,.06); }
        .dev__v { flex: 1; min-width: 220px; color: var(--muted); }

        /* cases */
        .cases { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; margin-top: clamp(36px, 6vh, 56px); }
        .case { display: flex; flex-direction: column; overflow-wrap: anywhere; }
        .cases > :nth-child(1) { --c: var(--yellow); } .cases > :nth-child(2) { --c: var(--pink); } .cases > :nth-child(3) { --c: var(--cyan); } .cases > :nth-child(4) { --c: var(--orange); }
        .case__id { font: 400 12px/1 var(--mono); color: var(--c); text-transform: uppercase; letter-spacing: .08em; }
        .case__name { font: 800 22px/1.15 var(--display); text-transform: uppercase; margin-top: 10px; }
        .case__what { color: var(--muted); margin-top: 6px; font-size: 17px; }
        .case__value { display: block; font: 900 clamp(38px, 4vw, 58px)/1 var(--display); margin-top: 22px; color: var(--c); text-shadow: 0 0 18px color-mix(in srgb, var(--c) 50%, transparent); }
        .case__label { display: block; color: var(--muted); margin-top: 8px; font-size: 17px; }
        .case__rows { margin-top: 18px; }
        .case__rows div { display: flex; justify-content: space-between; gap: 12px; padding: 8px 0; border-top: 1px solid rgba(0,240,255,.16); font: 400 14px/1.4 var(--mono); }
        .case__rows dt { color: var(--muted); text-transform: uppercase; }
        .case__rows dd { color: var(--text); text-align: right; }
        .case .link { margin-top: 10px; align-self: flex-start; }

        /* guarantee */
        .guar { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.1fr); gap: clamp(32px, 5vw, 72px); align-items: center; }
        .lock { --c: var(--yellow); text-align: center; padding: clamp(32px, 4vw, 52px) 24px; }
        .lock__big { font: 900 clamp(84px, 11vw, 160px)/1 var(--display); }
        .lock__small { font: 400 15px/1.3 var(--mono); color: var(--muted); text-transform: uppercase; margin-top: 10px; }
        .lock__small::before { content: "> "; color: var(--pink); }
        .guar__body { color: var(--muted); margin: 20px 0 28px; max-width: 48ch; font-size: 19px; }

        /* close */
        .close { text-align: center; display: flex; flex-direction: column; align-items: center; }
        .close__title { font: 900 clamp(34px, 5vw, 72px)/1.04 var(--display); text-transform: uppercase; max-width: 18ch; margin: 20px auto; }
        .close__title > span { display: block; }
        .close__sub { color: var(--muted); max-width: 52ch; margin: 0 auto 32px; font-size: 19px; }
        .ps { --c: var(--pink); margin-top: clamp(48px, 8vh, 80px); max-width: 760px; text-align: left; font: 400 15px/1.55 var(--mono); color: var(--muted); }
        .ps b { color: var(--pink); margin-right: 8px; }

        /* footer */
        .foot { border-top: 1px solid rgba(0,240,255,.3); padding: 56px 0 64px; background: #04050B; }
        .foot__cols { display: grid; grid-template-columns: 1.3fr repeat(3, minmax(0, 1fr)); gap: 28px; }
        .foot__h { font: 400 13px/1 var(--mono); color: var(--yellow); text-transform: uppercase; letter-spacing: .08em; margin-bottom: 12px; }
        .foot nav a { display: block; padding: 6px 0; text-decoration: none; color: var(--muted); }
        .foot nav a:hover { color: var(--cyan); }
        .foot__legal { display: flex; flex-wrap: wrap; gap: 8px 24px; margin-top: 44px; padding-top: 18px; border-top: 1px dashed rgba(0,240,255,.25); font: 400 13px/1.4 var(--mono); color: var(--muted); }

        @media (max-width: 1080px) { .paths { grid-template-columns: minmax(0, 1fr); } .path { min-height: 0; } }
        @media (max-width: 899px) {
            .nav__links .link { display: none; }
            .hero__grid, .pain, .guar, .cases { grid-template-columns: minmax(0, 1fr); }
            .foot__cols { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 520px) {
            .hero__actions .btn, .close .btn { width: 100%; justify-content: center; }
            .err { grid-template-columns: minmax(0, 1fr); gap: 8px; }
            .readout dt::before { content: "> "; }
            .mark span { display: none; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .js [data-enter] .hero__copy, .js [data-enter] .readout { opacity: 1; }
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
        <div class="city" aria-hidden="true"></div>
        <div class="rain" aria-hidden="true"></div>
        <div class="wrap hero__grid">
            <div class="hero__copy">
                <p class="sys">Performance marketing per e-commerce e lead generation<span class="blink" aria-hidden="true"></span></p>
                <h1 class="hero__title">
                    <span class="glitch neon-y" data-text="+25% di ROAS">+25% di ROAS</span>
                    <span>in 90&nbsp;giorni.</span>
                    <span class="neon-p">O ti ridiamo la fee.</span>
                </h1>
                <p class="hero__sub">Gestiamo Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è salito almeno del 25%, rimborsiamo tutto il costo agenzia. Scritto nel contratto.</p>
                <div class="hero__actions">
                    <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito</a>
                    <a class="link" href="{{ route('risultati') }}">Guarda i risultati</a>
                </div>
            </div>
            <aside class="readout hud" aria-label="Risultati Concord Supply, primi 6 mesi">
                <div class="readout__head"><span>Concord Supply</span><span>Primi 6 mesi</span></div>
                <p><span class="readout__big neon-y">$870.740</span><span class="readout__unit">revenue</span></p>
                <dl>
                    <div><dt>ROAS</dt><dd>37</dd></div>
                    <div><dt>Ordine medio</dt><dd>oltre $2.950</dd></div>
                    <div><dt>Utile netto ante imposte</dt><dd>55%</dd></div>
                    <div><dt>Previsione primo anno</dt><dd>$1,7 mln</dd></div>
                </dl>
                <div class="readout__bar" aria-hidden="true"></div>
                <p class="readout__foot">Brand reale · numeri pubblicabili · nessun NDA</p>
            </aside>
        </div>
    </section>

    <section class="sec--pain">
        <div class="city" aria-hidden="true"></div>
        <div class="wrap pain">
            <div>
                <p class="sys">Il problema</p>
                <h2 class="sec__title">Il tuo budget pubblicitario sta pagando <span class="neon-p">gli errori di qualcun altro.</span></h2>
            </div>
            <ol class="errors">
                <li class="err hud"><span class="err__code">Errore<b>A</b></span><p>Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.</p></li>
                <li class="err hud"><span class="err__code">Errore<b>B</b></span><p>Le creatività girano da mesi. Il CPM sale, il CTR scende, e la risposta è sempre «alziamo il budget».</p></li>
                <li class="err hud"><span class="err__code">Errore<b>C</b></span><p>Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.</p></li>
                <li class="err hud"><span class="err__code">Errore<b>D</b></span><p>Ogni tentativo di scalare finisce con il costo per acquisto raddoppiato.</p></li>
                <li class="err err--last hud"><span class="err__code">Patch<b>E</b></span><p>Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi. <strong>Questo è il punto che abbiamo eliminato.</strong></p></li>
            </ol>
        </div>
    </section>

    <section class="sec--paths">
        <div class="wrap">
            <p class="sys">Servizi</p>
            <h2 class="sec__title">Scegli il tuo caso. <span class="neon-c">Ognuno ha la sua garanzia.</span></h2>
            <ul class="paths">
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'marketing')
                    <li>
                        <a class="path hud" href="{{ route('servizi.show', $slug) }}">
                            <span class="path__for">{{ $s['nav'] }}</span>
                            <span class="path__title">{{ strip_tags($s['title']) }}</span>
                            <span class="path__note">{{ $s['nav_note'] }}</span>
                            <span class="path__go">Vedi il servizio</span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <a class="dev" href="{{ route('servizi') }}">
                <span class="sys">Sviluppo su misura</span>
                <span class="dev__v">Funnel custom, ticketing per eventi, e-commerce Shopify o 100% custom.</span>
                <span class="link">Vedi tutti i servizi</span>
            </a>
        </div>
    </section>

    <section class="sec--cases">
        <div class="city" aria-hidden="true"></div>
        <div class="wrap">
            <p class="sys">Risultati</p>
            <h2 class="sec__title">Risultati con nome, cognome e sito.</h2>
            <p class="sec__lead">Niente «+300%» senza contesto: brand, periodo, cifra. Apri i siti e controlla.</p>
            <div class="cases">
                @foreach (array_values($cases) as $n => $case)
                    <article class="case hud">
                        <p class="case__id">Caso_0{{ $n + 1 }} // {{ $case['service'] }}</p>
                        <h3 class="case__name">{{ $case['name'] }}</h3>
                        <p class="case__what">{{ $case['what'] }}</p>
                        <p><span class="case__value">{{ $case['headline']['value'] }}</span><span class="case__label">{{ $case['headline']['label'] }}</span></p>
                        <dl class="case__rows">
                            @foreach (array_slice($case['rows'], 0, 3) as [$k, $v])
                                <div><dt>{{ $k }}</dt><dd>{{ $v }}</dd></div>
                            @endforeach
                        </dl>
                        <a class="link" href="{{ $case['url'] }}" target="_blank" rel="noopener">{{ $case['domain'] }}</a>
                    </article>
                @endforeach
            </div>
            <p style="margin-top:36px"><a class="btn btn--ghost" href="{{ route('risultati') }}">Leggi i casi completi</a></p>
        </div>
    </section>

    <section class="sec--guarantee">
        <div class="wrap guar">
            <div class="lock hud" aria-hidden="true">
                <p class="lock__big glitch neon-y" data-text="+25%">+25%</p>
                <p class="lock__small">Scritto nel contratto · 90 giorni</p>
            </div>
            <div>
                <p class="sys">Garanzia</p>
                <h2 class="sec__title">Se non portiamo il +25%, <span class="neon-y">la fee te la ridiamo.</span></h2>
                <p class="guar__body">Per gli e-commerce, rimborso totale dopo 90 giorni. Per la lead generation, lavoriamo gratis finché non ci arriviamo. Le condizioni le trovi scritte prima di firmare, non dopo.</p>
                <a class="btn btn--ghost" href="{{ route('garanzia') }}">Leggi la garanzia</a>
            </div>
        </div>
    </section>

    <section class="sec--close">
        <div class="city" aria-hidden="true"></div>
        <div class="rain" aria-hidden="true"></div>
        <div class="wrap close">
            <p class="sys">Audit gratuito · valore 340 €</p>
            <h2 class="close__title"><span>Almeno 10 errori nel tuo account.</span> <span class="neon-c">Trovati prima della call, gratis.</span></h2>
            <p class="close__sub">Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget. Valore 340 €, per te zero.</p>
            <a class="btn btn--pink" href="{{ route('audit') }}">Richiedi l’audit gratuito</a>
            <p class="ps hud"><b>P.S.</b>Riassunto per chi è arrivato qui scorrendo: ti mostriamo almeno 10 errori gratis. Se poi lavoriamo insieme e il ROAS non sale del 25% in 90 giorni, la fee te la ridiamo. L’unico modo per perderci è continuare a pagare chi non garantisce niente.</p>
        </div>
    </section>

</main>

<footer class="foot">
    <div class="wrap">
        <div class="foot__cols">
            <div><a class="mark" href="{{ route('home') }}"><b>PAV</b><span>Produce a Value</span></a></div>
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
