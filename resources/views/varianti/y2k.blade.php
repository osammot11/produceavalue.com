{{--
    Variante estetica: Y2K AESTHETIC.
    Stessi contenuti della home (config/pav.php), solo lo stile cambia.
    Cromature argento, bottoni gel lucidi, sparkle, cuori e farfalle in SVG, finestrelle da sistema operativo
    anni 2000. Rosa baby + azzurro ghiaccio + argento, arancio #FF3D00 come accento. Niente foto.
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
    <title>Y2K Aesthetic — Produce a Value</title>
    <meta name="theme-color" content="#FFD6EC">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Rubik+Mono+One&family=Syne:wght@600;800&family=Nunito:wght@500;700;800&display=swap">
    <style>
        :root {
            --pink: #FFD6EC;
            --pink-d: #FF8FC8;
            --ice: #D4F1FF;
            --ice-d: #7FD3FF;
            --silver: #E9EDF2;
            --ink: #1F1A3A;
            --orange: #FF3D00;
            --pad: clamp(16px, 4vw, 56px);
            --max: 1260px;
            --mono: "Rubik Mono One", system-ui, sans-serif;
            --display: "Syne", system-ui, sans-serif;
            --text: "Nunito", system-ui, sans-serif;
            --chrome: linear-gradient(180deg, #FFFFFF 0%, #DDE3EA 38%, #9AA6B4 50%, #E8ECF1 62%, #FFFFFF 100%);
            --gel-pink: linear-gradient(180deg, #FFC2E2 0%, #FF6FB5 55%, #FF3D9A 100%);
            --gel-orange: linear-gradient(180deg, #FFB08F 0%, #FF5A1F 55%, #FF3D00 100%);
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body { margin: 0; color: var(--ink); font: 500 17px/1.55 var(--text); -webkit-font-smoothing: antialiased; overflow-x: hidden;
            background: linear-gradient(160deg, var(--pink) 0%, #FFF0F8 35%, var(--ice) 70%, #EAF8FF 100%) fixed; }
        a { color: inherit; }
        h1, h2, h3, p, ol, ul, dl, dd { margin: 0; padding: 0; }
        ol, ul { list-style: none; }
        :focus-visible { outline: 3px solid var(--orange); outline-offset: 3px; }
        .skip { position: absolute; left: var(--pad); top: -60px; background: var(--ink); color: #fff; padding: 10px 14px; z-index: 100; border-radius: 8px; }
        .skip:focus { top: 12px; }
        .wrap { width: 100%; max-width: calc(var(--max) + var(--pad) * 2); margin: 0 auto; padding: 0 var(--pad); }

        .chrome-text { background: linear-gradient(180deg, #FFFFFF 0%, #C9D2DC 30%, #5D6B7C 50%, #B9C3CF 68%, #FFFFFF 100%); -webkit-background-clip: text; background-clip: text; color: transparent; -webkit-text-stroke: 1.5px #3A3F63; filter: drop-shadow(0 3px 0 rgba(31,26,58,.25)); }
        .badge { display: inline-flex; align-items: center; gap: 8px; padding: 7px 14px; border-radius: 999px; background: var(--chrome); border: 1px solid #A9B4C2; font: 800 12px/1 var(--text); text-transform: uppercase; letter-spacing: .1em; box-shadow: inset 0 1px 0 #fff, 0 2px 6px rgba(31,26,58,.15); }
        .badge i { width: 8px; height: 8px; border-radius: 50%; background: var(--orange); box-shadow: 0 0 8px var(--orange); }
        .sparkle { position: absolute; width: 26px; height: 26px; pointer-events: none; animation: twinkle 2.8s ease-in-out infinite; }
        .sparkle { fill: #fff; stroke: #9FB0C4; stroke-width: 1; }
        @keyframes twinkle { 0%, 100% { transform: scale(.7) rotate(0); opacity: .6; } 50% { transform: scale(1.1) rotate(20deg); opacity: 1; } }

        /* gel buttons */
        .btn { position: relative; display: inline-flex; align-items: center; justify-content: center; gap: 10px; min-height: 54px; padding: 0 28px; border-radius: 999px; background: var(--gel-orange); color: #fff; text-decoration: none; font: 800 17px/1 var(--text); text-shadow: 0 1px 1px rgba(120,20,0,.5); border: 1px solid #C42F00; box-shadow: inset 0 -4px 10px rgba(150,20,0,.35), 0 6px 16px rgba(255,61,0,.35); overflow: hidden; transition: transform .15s, box-shadow .15s; }
        .btn::before { content: ""; position: absolute; left: 10%; right: 10%; top: 3px; height: 45%; border-radius: 999px; background: linear-gradient(180deg, rgba(255,255,255,.85), rgba(255,255,255,.1)); }
        .btn span { position: relative; }
        .btn:hover { transform: translateY(-2px); box-shadow: inset 0 -4px 10px rgba(150,20,0,.35), 0 10px 22px rgba(255,61,0,.45); }
        .btn:active { transform: translateY(1px) scale(.98); }
        .btn--pink { background: var(--gel-pink); border-color: #D9267F; text-shadow: 0 1px 1px rgba(140,0,70,.5); box-shadow: inset 0 -4px 10px rgba(160,0,80,.3), 0 6px 16px rgba(255,61,154,.35); }
        .btn--chrome { background: var(--chrome); color: var(--ink); border-color: #9AA6B4; text-shadow: 0 1px 0 #fff; box-shadow: inset 0 -3px 8px rgba(60,70,90,.2), 0 6px 14px rgba(31,26,58,.18); }
        .link { display: inline-flex; align-items: center; min-height: 44px; font-weight: 800; color: #D9267F; text-decoration: underline wavy; text-underline-offset: 6px; }
        .link:hover { color: var(--orange); }

        /* nav */
        .nav { position: sticky; top: 10px; z-index: 50; margin: 10px var(--pad) 0; }
        .nav__bar { display: flex; align-items: center; justify-content: space-between; gap: 16px; height: 64px; max-width: var(--max); margin: 0 auto; padding: 0 10px 0 18px; border-radius: 999px; background: var(--chrome); border: 1px solid #A9B4C2; box-shadow: inset 0 1px 0 #fff, 0 8px 22px rgba(31,26,58,.16); }
        .mark { display: inline-flex; align-items: center; gap: 10px; text-decoration: none; font: 800 18px/1 var(--display); }
        .mark b { display: grid; place-items: center; width: 40px; height: 40px; border-radius: 50%; background: var(--gel-pink); color: #fff; font: 400 11px/1 var(--mono); box-shadow: inset 0 -3px 6px rgba(160,0,80,.35); }
        .nav__links { display: flex; align-items: center; gap: 22px; font-weight: 800; font-size: 15px; }
        .nav__links .l { text-decoration: none; min-height: 44px; display: inline-flex; align-items: center; }
        .nav__links .l:hover { color: #D9267F; }
        .nav .btn { min-height: 44px; padding: 0 18px; font-size: 14px; }

        /* sections */
        main > section { position: relative; padding: clamp(80px, 12vh, 130px) 0; overflow: hidden; }
        @media (min-width: 900px) and (min-height: 700px) {
            main > section { min-height: 100svh; display: flex; align-items: center; }
            main > section.hero { min-height: calc(100svh - 74px); padding: clamp(28px, 4vh, 48px) 0; }
        }
        .sec__title { font: 400 clamp(30px, 3.6vw, 52px)/1.08 var(--mono); letter-spacing: -.01em; max-width: 20ch; margin-top: 18px; }
        .sec__title em { font-style: normal; color: #D9267F; }

        /* windows */
        .win { position: relative; background: rgba(255,255,255,.88); border: 1px solid #9AA6B4; border-radius: 14px; box-shadow: 0 14px 30px rgba(31,26,58,.16), inset 0 0 0 1px #fff; overflow: hidden; }
        .win__bar { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 9px 12px; background: linear-gradient(180deg, #C7E9FF, #7FC8F5 55%, #5FB2EA); color: #fff; font: 800 13px/1 var(--text); text-shadow: 0 1px 1px rgba(0,60,110,.6); border-bottom: 1px solid #4A9AD0; }
        .win__bar--pink { background: linear-gradient(180deg, #FFD3EA, #FF94C9 55%, #FF6FB5); border-bottom-color: #E25A9E; text-shadow: 0 1px 1px rgba(140,0,70,.5); }
        .win__dots { display: flex; gap: 5px; }
        .win__dots i { width: 13px; height: 13px; border-radius: 50%; background: radial-gradient(circle at 35% 30%, #fff, #cfd6de 60%, #8b97a6); border: 1px solid #6c7888; }
        .win__body { padding: 20px; }

        /* hero */
        .hero__grid { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr); gap: clamp(28px, 4vw, 64px); align-items: center; }
        .hero__title { font: 400 clamp(40px, min(5vw, 8.4vh), 76px)/1.02 var(--mono); margin: 20px 0 18px; letter-spacing: -.02em; }
        .hero__title .pk { display: block; color: #FF3D9A; -webkit-text-stroke: 0; filter: none; font-family: var(--display); font-weight: 800; font-size: .82em; letter-spacing: -.01em; margin-top: .12em; text-shadow: 3px 3px 0 #fff, 5px 5px 0 rgba(255,61,154,.25); }
        .hero__sub { font-size: clamp(16px, 1.25vw, 19px); max-width: 52ch; }
        .hero__actions { display: flex; flex-wrap: wrap; align-items: center; gap: 18px 28px; margin-top: 26px; }
        .hero__side { position: relative; }
        .hero__side .win__body { padding: 22px 22px 18px; }
        .big { display: block; font: 400 clamp(36px, 3.6vw, 54px)/1 var(--mono); color: var(--orange); letter-spacing: -.02em; }
        .big-label { font-weight: 800; font-size: 15px; color: #5a5478; }
        .rows { margin-top: 14px; }
        .rows div { display: flex; justify-content: space-between; gap: 12px; padding: 8px 10px; border-radius: 8px; font-size: 15px; }
        .rows div:nth-child(odd) { background: #F2F7FC; }
        .rows dd { font-weight: 800; text-align: right; }
        .win__foot { margin-top: 12px; font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: .08em; color: #6b6588; }
        .sticker { position: absolute; display: grid; place-items: center; width: 92px; height: 92px; border-radius: 50%; background: var(--gel-orange); color: #fff; font: 400 14px/1.05 var(--mono); text-align: center; transform: rotate(-14deg); box-shadow: inset 0 -4px 8px rgba(150,20,0,.35), 0 6px 14px rgba(255,61,0,.35); z-index: 3; }
        .sticker::before { content: ""; position: absolute; left: 18%; right: 18%; top: 8%; height: 34%; border-radius: 50%; background: linear-gradient(180deg, rgba(255,255,255,.75), rgba(255,255,255,0)); }
        .sticker--hero { top: -36px; right: -18px; }
        .butterfly { position: absolute; width: 64px; height: 52px; animation: flutter 4s ease-in-out infinite; z-index: 3; pointer-events: none; }
        .butterfly--hero { left: -30px; bottom: -26px; }
        @keyframes flutter { 0%, 100% { transform: translateY(0) rotate(-6deg); } 50% { transform: translateY(-10px) rotate(6deg); } }

        /* entrance */
        .js [data-enter] .hero__copy, .js [data-enter] .hero__side { opacity: 0; }
        .js .is-in[data-enter] .hero__copy { animation: pop .7s cubic-bezier(.2,.9,.3,1.25) both; }
        .js .is-in[data-enter] .hero__side { animation: pop .7s .15s cubic-bezier(.2,.9,.3,1.25) both; }
        @keyframes pop { from { opacity: 0; transform: scale(.92) translateY(20px); } to { opacity: 1; transform: none; } }

        /* pain */
        .bubbles { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; margin-top: 44px; }
        .bubble { display: grid; grid-template-columns: 52px minmax(0, 1fr); gap: 16px; align-items: center; padding: 18px 22px 18px 16px; border-radius: 26px; background: rgba(255,255,255,.75); border: 1px solid #fff; box-shadow: 0 10px 24px rgba(31,26,58,.1), inset 0 -3px 0 rgba(127,211,255,.35); transition: transform .2s; }
        .bubble:hover { transform: translateY(-3px); }
        .bubble__n { display: grid; place-items: center; width: 52px; height: 52px; border-radius: 50%; background: var(--chrome); border: 1px solid #A9B4C2; font: 400 18px/1 var(--mono); box-shadow: inset 0 1px 0 #fff; }
        .bubble--last { grid-column: 1 / -1; background: var(--ink); color: #fff; border-color: var(--ink); box-shadow: 0 10px 24px rgba(31,26,58,.25); }
        .bubble--last .bubble__n { background: var(--gel-orange); color: #fff; border-color: #C42F00; }
        .bubble--last strong { color: var(--pink-d); }

        /* paths */
        .paths { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 22px; margin-top: 44px; }
        .path { display: flex; flex-direction: column; height: 100%; text-decoration: none; transition: transform .2s; }
        .path:hover { transform: translateY(-4px) rotate(-.5deg); }
        .path .win__body { display: flex; flex-direction: column; flex: 1; }
        .path__title { font: 800 clamp(22px, 2vw, 28px)/1.12 var(--display); margin-bottom: 10px; }
        .path__note { color: #5a5478; font-weight: 700; }
        .path .btn { margin-top: auto; align-self: flex-start; min-height: 46px; padding: 0 20px; font-size: 15px; }
        .path .btn { margin-top: 22px; }
        .dev { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px 24px; margin-top: 26px; padding: 18px 24px; border-radius: 999px; background: var(--chrome); border: 1px solid #A9B4C2; text-decoration: none; box-shadow: inset 0 1px 0 #fff, 0 8px 18px rgba(31,26,58,.12); }
        .dev__v { font-weight: 800; flex: 1; min-width: 220px; }

        /* cases */
        .cases { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 26px; margin-top: 44px; }
        .case .win__body { padding: 22px; }
        .case__what { color: #5a5478; font-size: 15px; }
        .case__value { display: block; font: 400 clamp(38px, 3.8vw, 58px)/1 var(--mono); margin-top: 16px; letter-spacing: -.02em; overflow-wrap: anywhere; }
        .case__label { display: block; font-weight: 700; margin-top: 8px; }
        .case .link { overflow-wrap: anywhere; }
        .case__new { position: absolute; top: 44px; right: 14px; padding: 5px 10px; border-radius: 999px; background: var(--gel-pink); color: #fff; font: 400 11px/1 var(--mono); transform: rotate(6deg); box-shadow: inset 0 -2px 4px rgba(160,0,80,.35); }

        /* guarantee */
        .guar { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.15fr); gap: clamp(32px, 4vw, 64px); align-items: center; }
        .heart { position: relative; justify-self: center; width: min(100%, 420px); aspect-ratio: 1.08; display: grid; place-items: center; }
        .heart svg { position: absolute; inset: 0; width: 100%; height: 100%; filter: drop-shadow(0 16px 26px rgba(255,61,154,.35)); animation: beat 2.8s ease-in-out infinite; }
        @keyframes beat { 0%, 100% { transform: scale(1); } 14% { transform: scale(1.04); } 28% { transform: scale(1); } 42% { transform: scale(1.03); } }
        .heart__txt { position: relative; text-align: center; color: #fff; margin-top: -6%; }
        .heart__big { font: 400 clamp(56px, 6.4vw, 96px)/1 var(--mono); text-shadow: 0 3px 0 rgba(160,0,80,.4); }
        .heart__small { font: 800 20px/1.1 var(--text); }
        .guar__body { margin: 20px 0 26px; max-width: 48ch; font-size: 18px; }

        /* close */
        .close { text-align: center; display: flex; flex-direction: column; align-items: center; }
        .close__title { font: 400 clamp(34px, 4.6vw, 66px)/1.06 var(--mono); margin: 18px 0; max-width: 18ch; letter-spacing: -.02em; }
        .close__title em { display: block; font: 800 .78em/1.1 var(--display); font-style: normal; color: #FF3D9A; margin-top: .2em; }
        .close__sub { max-width: 52ch; margin-bottom: 30px; font-size: 18px; }
        .ps { margin-top: 52px; max-width: 680px; text-align: left; }
        .ps .win__body { font-size: 16px; }
        .ps b { font-family: var(--mono); font-weight: 400; color: var(--orange); margin-right: 6px; }

        /* footer */
        .foot { padding: 40px 0 64px; }
        .foot__box { padding: 32px; border-radius: 28px; background: var(--chrome); border: 1px solid #A9B4C2; box-shadow: inset 0 1px 0 #fff, 0 10px 24px rgba(31,26,58,.12); }
        .foot__cols { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 24px; }
        .foot__h { font: 400 12px/1.3 var(--mono); margin-bottom: 10px; color: #D9267F; }
        .foot nav a { display: block; padding: 5px 0; text-decoration: none; font-weight: 700; font-size: 15px; }
        .foot nav a:hover { color: var(--orange); }
        .foot__legal { display: flex; flex-wrap: wrap; gap: 6px 22px; margin-top: 26px; padding-top: 14px; border-top: 1px solid #A9B4C2; font-size: 13px; color: #5a5478; }

        @media (max-width: 1080px) { .paths { grid-template-columns: minmax(0, 1fr); max-width: 640px; } }
        @media (max-width: 899px) {
            .nav__links .l { display: none; }
            .hero__grid, .guar, .cases, .bubbles { grid-template-columns: minmax(0, 1fr); }
            .hero__side { margin-top: 30px; }
            .sticker--hero { right: -4px; }
            .butterfly--hero { left: auto; right: 30px; bottom: -34px; }
            .heart { width: min(80vw, 340px); }
            .foot__cols { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 520px) {
            .mark span { display: none; }
            .hero__actions .btn, .close .btn { width: 100%; }
            .dev { border-radius: 24px; }
            .sticker { width: 78px; height: 78px; font-size: 12px; }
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

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <defs>
        <symbol id="spark" viewBox="0 0 24 24"><path d="M12 0c1 7 5 11 12 12-7 1-11 5-12 12-1-7-5-11-12-12 7-1 11-5 12-12z"/></symbol>
        <symbol id="bfly" viewBox="0 0 64 52"><g stroke="#3A3F63" stroke-width="1.6"><path d="M32 26C24 6 6 2 4 12s10 16 28 14z" fill="#FF8FC8"/><path d="M32 26C40 6 58 2 60 12s-10 16-28 14z" fill="#7FD3FF"/><path d="M32 26C22 30 12 44 20 48s12-10 12-22z" fill="#FFC2E2"/><path d="M32 26c10 4 20 18 12 22s-12-10-12-22z" fill="#C7E9FF"/><path d="M32 14v28" stroke-width="3" stroke-linecap="round"/></g></symbol>
    </defs>
</svg>

<header class="nav">
    <div class="nav__bar">
        <a class="mark" href="{{ route('home') }}" aria-label="Produce a Value, home"><b>PAV</b><span>Produce a Value</span></a>
        <nav class="nav__links" aria-label="Principale">
            <a class="l" href="{{ route('servizi') }}">Servizi</a>
            <a class="l" href="{{ route('risultati') }}">Risultati</a>
            <a class="l" href="{{ route('garanzia') }}">Garanzia</a>
            <a class="btn" href="{{ route('audit') }}"><span>Audit gratuito</span></a>
        </nav>
    </div>
</header>

<main id="contenuto">

    <section class="hero" data-enter>
        <svg class="sparkle" style="top:14%;left:46%" aria-hidden="true"><use href="#spark"/></svg>
        <svg class="sparkle" style="top:70%;left:4%;animation-delay:.8s" aria-hidden="true"><use href="#spark"/></svg>
        <svg class="sparkle" style="top:20%;right:4%;animation-delay:1.4s" aria-hidden="true"><use href="#spark"/></svg>
        <div class="wrap hero__grid">
            <div class="hero__copy">
                <p class="badge"><i aria-hidden="true"></i>Performance marketing per e-commerce e lead generation</p>
                <h1 class="hero__title"><span class="chrome-text">+25% di ROAS in 90&nbsp;giorni.</span> <span class="pk">O ti ridiamo la fee.</span></h1>
                <p class="hero__sub">Gestiamo Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è salito almeno del 25%, rimborsiamo tutto il costo agenzia. Scritto nel contratto.</p>
                <div class="hero__actions">
                    <a class="btn" href="{{ route('audit') }}"><span>Richiedi l’audit gratuito</span></a>
                    <a class="link" href="{{ route('risultati') }}">Guarda i risultati</a>
                </div>
            </div>
            <aside class="hero__side" aria-label="Risultati Concord Supply, primi 6 mesi">
                <div class="sticker sticker--hero" aria-hidden="true">NEW!<br>no NDA</div>
                <svg class="butterfly butterfly--hero" aria-hidden="true"><use href="#bfly"/></svg>
                <div class="win">
                    <div class="win__bar"><span>concord_supply.exe</span><span class="win__dots" aria-hidden="true"><i></i><i></i><i></i></span></div>
                    <div class="win__body">
                        <p class="big-label">Concord Supply · Primi 6 mesi</p>
                        <p><span class="big">$870.740</span><span class="big-label">di revenue</span></p>
                        <dl class="rows">
                            <div><dt>ROAS globale</dt><dd>37</dd></div>
                            <div><dt>Ordine medio</dt><dd>oltre $2.950</dd></div>
                            <div><dt>Utile netto ante imposte</dt><dd>55%</dd></div>
                            <div><dt>Previsione primo anno</dt><dd>$1,7 mln</dd></div>
                        </dl>
                        <p class="win__foot">Brand reale · numeri pubblicabili · nessun NDA</p>
                    </div>
                </div>
            </aside>
        </div>
    </section>

    <section class="sec--pain">
        <svg class="sparkle" style="top:12%;right:8%" aria-hidden="true"><use href="#spark"/></svg>
        <div class="wrap">
            <p class="badge"><i aria-hidden="true"></i>Il problema</p>
            <h2 class="sec__title">Il tuo budget pubblicitario sta pagando <em>gli errori di qualcun altro.</em></h2>
            <ol class="bubbles">
                <li class="bubble"><span class="bubble__n">A</span><p>Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.</p></li>
                <li class="bubble"><span class="bubble__n">B</span><p>Le creatività girano da mesi. Il CPM sale, il CTR scende, e la risposta è sempre «alziamo il budget».</p></li>
                <li class="bubble"><span class="bubble__n">C</span><p>Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.</p></li>
                <li class="bubble"><span class="bubble__n">D</span><p>Ogni tentativo di scalare finisce con il costo per acquisto raddoppiato.</p></li>
                <li class="bubble bubble--last"><span class="bubble__n">E</span><p>Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi. <strong>Questo è il punto che abbiamo eliminato.</strong></p></li>
            </ol>
        </div>
    </section>

    <section class="sec--paths">
        <div class="wrap">
            <p class="badge"><i aria-hidden="true"></i>Servizi</p>
            <h2 class="sec__title">Scegli il tuo caso. <em>Ognuno ha la sua garanzia.</em></h2>
            <ul class="paths">
                @php $i = 0; @endphp
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'marketing')
                    <li>
                        <a class="path win" href="{{ route('servizi.show', $slug) }}">
                            <span class="win__bar {{ $i % 2 ? 'win__bar--pink' : '' }}"><span>{{ $s['nav'] }}</span><span class="win__dots" aria-hidden="true"><i></i><i></i><i></i></span></span>
                            <span class="win__body">
                                <span class="path__title">{{ strip_tags($s['title']) }}</span>
                                <span class="path__note">{{ $s['nav_note'] }}</span>
                                <span class="btn btn--chrome"><span>Vedi il servizio</span></span>
                            </span>
                        </a>
                    </li>
                    @php $i++; @endphp
                @endforeach
            </ul>
            <a class="dev" href="{{ route('servizi') }}">
                <span class="badge">Sviluppo su misura</span>
                <span class="dev__v">Funnel custom, ticketing per eventi, e-commerce Shopify o 100% custom.</span>
                <span class="link">Vedi tutti i servizi</span>
            </a>
        </div>
    </section>

    <section class="sec--cases">
        <svg class="butterfly" style="top:8%;right:6%" aria-hidden="true"><use href="#bfly"/></svg>
        <div class="wrap">
            <p class="badge"><i aria-hidden="true"></i>Risultati</p>
            <h2 class="sec__title">Risultati con nome, cognome e sito.</h2>
            <p style="margin-top:14px;max-width:46ch">Niente «+300%» senza contesto: brand, periodo, cifra. Apri i siti e controlla.</p>
            <div class="cases">
                @foreach (array_values($cases) as $n => $case)
                    <article class="case win">
                        <div class="win__bar {{ $n % 2 ? 'win__bar--pink' : '' }}"><span>{{ $case['domain'] }}</span><span class="win__dots" aria-hidden="true"><i></i><i></i><i></i></span></div>
                        @if ($n === 0)<span class="case__new" aria-hidden="true">NEW!</span>@endif
                        <div class="win__body">
                            <h3 class="path__title">{{ $case['name'] }}</h3>
                            <p class="case__what">{{ $case['what'] }} · {{ $case['service'] }}</p>
                            <p><span class="case__value">{{ $case['headline']['value'] }}</span><span class="case__label">{{ $case['headline']['label'] }}</span></p>
                            <dl class="rows">
                                @foreach (array_slice($case['rows'], 0, 3) as [$k, $v])
                                    <div><dt>{{ $k }}</dt><dd>{{ $v }}</dd></div>
                                @endforeach
                            </dl>
                            <a class="link" href="{{ $case['url'] }}" target="_blank" rel="noopener">{{ $case['domain'] }} ↗</a>
                        </div>
                    </article>
                @endforeach
            </div>
            <p style="margin-top:36px"><a class="btn btn--pink" href="{{ route('risultati') }}"><span>Leggi i casi completi</span></a></p>
        </div>
    </section>

    <section class="sec--guarantee">
        <svg class="sparkle" style="top:16%;left:6%" aria-hidden="true"><use href="#spark"/></svg>
        <svg class="sparkle" style="bottom:14%;left:40%;animation-delay:1s" aria-hidden="true"><use href="#spark"/></svg>
        <div class="wrap guar">
            <div class="heart" aria-hidden="true">
                <svg viewBox="0 0 220 200"><defs><linearGradient id="hg" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#FFC2E2"/><stop offset=".55" stop-color="#FF6FB5"/><stop offset="1" stop-color="#FF3D9A"/></linearGradient></defs><path d="M110 192C40 140 6 104 6 62 6 30 30 8 60 8c22 0 38 12 50 30C122 20 138 8 160 8c30 0 54 22 54 54 0 42-34 78-104 130z" fill="url(#hg)" stroke="#D9267F" stroke-width="3"/><path d="M40 40c10-14 30-18 44-10" fill="none" stroke="#fff" stroke-width="10" stroke-linecap="round" opacity=".7"/></svg>
                <div class="heart__txt"><p class="heart__big">+25%</p><p class="heart__small">o la fee torna a te</p></div>
            </div>
            <div>
                <p class="badge"><i aria-hidden="true"></i>Garanzia</p>
                <h2 class="sec__title">Se non portiamo il +25%, <em>la fee te la ridiamo.</em></h2>
                <p class="guar__body">Per gli e-commerce, rimborso totale dopo 90 giorni. Per la lead generation, lavoriamo gratis finché non ci arriviamo. Le condizioni le trovi scritte prima di firmare, non dopo.</p>
                <a class="btn btn--chrome" href="{{ route('garanzia') }}"><span>Leggi la garanzia</span></a>
            </div>
        </div>
    </section>

    <section class="sec--close">
        <div class="wrap close">
            <p class="badge"><i aria-hidden="true"></i>Audit gratuito · valore 340 €</p>
            <h2 class="close__title"><span class="chrome-text">Almeno 10 errori nel tuo account.</span> <em>Trovati prima della call, gratis.</em></h2>
            <p class="close__sub">Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget. Valore 340 €, per te zero.</p>
            <a class="btn" href="{{ route('audit') }}"><span>Richiedi l’audit gratuito</span></a>
            <div class="ps win">
                <div class="win__bar win__bar--pink"><span>ps.txt</span><span class="win__dots" aria-hidden="true"><i></i><i></i><i></i></span></div>
                <p class="win__body"><b>P.S.</b> Riassunto per chi è arrivato qui scorrendo: ti mostriamo almeno 10 errori gratis. Se poi lavoriamo insieme e il ROAS non sale del 25% in 90 giorni, la fee te la ridiamo. L’unico modo per perderci è continuare a pagare chi non garantisce niente.</p>
            </div>
        </div>
    </section>

</main>

<footer class="foot">
    <div class="wrap">
        <div class="foot__box">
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
    </div>
</footer>

<script>
    requestAnimationFrame(() => document.querySelectorAll('[data-enter]').forEach(el => el.classList.add('is-in')));
</script>
</body>
</html>
