{{--
    Variante estetica: GOTHIC.
    Stessi contenuti della home (config/pav.php), solo lo stile cambia.
    Nero, cremisi profondo, oro antico. Blackletter (Pirata One) per i titoli brevi,
    Cormorant Garamond / EB Garamond per il testo. Archi a sesto acuto come cornici,
    rosone in SVG, filetti e croci ornamentali, luce calda di candela. Niente foto.
--}}
@php
    $services = config('pav.services');
    $cases = config('pav.cases');
    $roman = ['I', 'II', 'III', 'IV', 'V'];
@endphp
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Gothic — Produce a Value</title>
    <meta name="theme-color" content="#0E0B0C">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Pirata+One&family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=EB+Garamond:ital,wght@0,400;0,500;1,400&display=swap">
    <style>
        :root {
            --night: #0E0B0C;
            --stone: #17121399;
            --stone-s: #1A1415;
            --crimson: #7A0F1C;
            --blood: #A3172A;
            --gold: #C29A55;
            --gold-d: #8E6E37;
            --bone: #EDE3D1;
            --muted: #B9AC98;
            --pad: clamp(16px, 4vw, 56px);
            --max: 1200px;
            --black: "Pirata One", "UnifrakturMaguntia", serif;
            --display: "Cormorant Garamond", Georgia, serif;
            --text: "EB Garamond", Georgia, serif;
            --arch: polygon(0 100%, 0 34%, 4% 22%, 11% 12%, 21% 5%, 34% 1%, 50% 0, 66% 1%, 79% 5%, 89% 12%, 96% 22%, 100% 34%, 100% 100%);
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body {
            margin: 0; color: var(--bone); font: 400 19px/1.6 var(--text); -webkit-font-smoothing: antialiased; overflow-x: hidden;
            background: var(--night);
            background-image: radial-gradient(ellipse 60% 40% at 50% 0%, rgba(122,15,28,.22), transparent 70%);
        }
        a { color: inherit; }
        h1, h2, h3, p, ol, ul, dl, dd { margin: 0; padding: 0; }
        ol, ul { list-style: none; }
        :focus-visible { outline: 2px solid var(--gold); outline-offset: 4px; }
        .skip { position: absolute; left: var(--pad); top: -60px; background: var(--gold); color: var(--night); padding: 10px 14px; z-index: 100; }
        .skip:focus { top: 12px; }
        .wrap { width: 100%; max-width: calc(var(--max) + var(--pad) * 2); margin: 0 auto; padding: 0 var(--pad); }

        .kicker { font: 600 14px/1.3 var(--display); letter-spacing: .3em; text-transform: uppercase; color: var(--gold); }
        .rule { display: flex; align-items: center; justify-content: center; gap: 14px; color: var(--gold); margin: 0 auto; }
        .rule::before, .rule::after { content: ""; height: 1px; width: min(120px, 18vw); background: linear-gradient(90deg, transparent, var(--gold)); }
        .rule::after { transform: scaleX(-1); }
        .rule svg { width: 18px; height: 18px; }
        .bl { font-family: var(--black); font-weight: 400; letter-spacing: .01em; }

        /* buttons and links */
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 12px; min-height: 54px; padding: 0 30px; background: var(--crimson); color: var(--bone); text-decoration: none; font: 700 17px/1 var(--display); letter-spacing: .14em; text-transform: uppercase; border: 1px solid var(--gold); box-shadow: inset 0 0 0 4px var(--crimson), inset 0 0 0 5px rgba(194,154,85,.6); transition: background .3s, box-shadow .3s; }
        .btn:hover { background: var(--blood); box-shadow: inset 0 0 0 4px var(--blood), inset 0 0 0 5px var(--gold), 0 0 28px rgba(163,23,42,.45); }
        .btn:active { transform: translateY(1px); }
        .btn--ghost { background: transparent; box-shadow: none; color: var(--gold); }
        .btn--ghost:hover { background: rgba(194,154,85,.1); box-shadow: none; }
        .link { display: inline-flex; align-items: center; min-height: 44px; font: italic 500 20px/1 var(--display); color: var(--gold); text-decoration: none; background: linear-gradient(var(--gold), var(--gold)) 50% calc(100% - 10px) / 0 1px no-repeat; transition: background-size .35s; }
        .link:hover { background-size: 100% 1px; }

        /* nav */
        .nav { position: sticky; top: 0; z-index: 50; background: rgba(14,11,12,.92); backdrop-filter: blur(6px); border-bottom: 1px solid rgba(194,154,85,.35); }
        .nav__bar { display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; height: 76px; gap: 16px; }
        .nav__left { display: flex; gap: 28px; }
        .nav__left .link { font-style: normal; font-size: 15px; letter-spacing: .2em; text-transform: uppercase; color: var(--bone); }
        .nav__left .link:hover { color: var(--gold); }
        .mark { display: inline-flex; align-items: center; justify-content: center; gap: .22em; min-height: 44px; text-decoration: none; text-align: center; font: 400 30px/1 var(--black); color: var(--bone); }
        .mark span { color: var(--blood); }
        .nav__right { justify-self: end; }
        .nav .btn { min-height: 44px; padding: 0 18px; font-size: 13px; }

        /* sections */
        main > section { position: relative; padding: clamp(80px, 12vh, 130px) 0; overflow: hidden; }
        main > section + section::before { content: ""; position: absolute; top: 0; left: 50%; width: min(70%, 760px); height: 1px; transform: translateX(-50%); background: linear-gradient(90deg, transparent, var(--gold-d), transparent); }
        @media (min-width: 900px) and (min-height: 700px) {
            main > section { min-height: 100svh; display: flex; align-items: center; }
            main > section.hero { min-height: calc(100svh - 77px); padding: clamp(24px, 4vh, 48px) 0; }
        }
        .sec__head { text-align: center; max-width: 820px; margin: 0 auto; }
        .sec__num { font: 400 clamp(40px, 4vw, 56px)/1 var(--black); color: var(--blood); }
        .sec__title { font: 600 clamp(36px, 4.2vw, 62px)/1.06 var(--display); margin-top: 14px; }
        .sec__title em { font-style: italic; color: var(--gold); font-weight: 500; }
        .sec__lead { color: var(--muted); margin-top: 16px; font-style: italic; }

        /* hero: a pointed arch window */
        .hero .wrap { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.25fr); gap: clamp(32px, 5vw, 80px); align-items: center; }
        .window { position: relative; justify-self: center; width: min(100%, 420px); aspect-ratio: 3 / 4.1; }
        .window__frame { position: absolute; inset: 0; clip-path: var(--arch); background: linear-gradient(var(--gold-d), var(--gold)); padding: 3px; }
        .window__inner { width: 100%; height: 100%; clip-path: var(--arch); background: radial-gradient(ellipse at 50% 30%, #3B0B13, #120708 75%); display: flex; flex-direction: column; align-items: center; justify-content: flex-end; text-align: center; padding: 0 22px 26px; }
        .rose { position: absolute; top: 9%; left: 50%; width: 58%; transform: translateX(-50%); color: var(--gold); filter: drop-shadow(0 0 18px rgba(255,170,90,.25)); }
        .rose .glass-a { fill: rgba(163,23,42,.75); } .rose .glass-b { fill: rgba(194,154,85,.35); } .rose .glass-c { fill: rgba(40,60,120,.55); }
        .rose path, .rose circle { stroke: currentColor; stroke-width: 1.4; }
        .rose__spin { transform-origin: 100px 100px; animation: rose 120s linear infinite; }
        @keyframes rose { to { transform: rotate(360deg); } }
        .window__num { font: 400 clamp(40px, 3.6vw, 54px)/1 var(--black); color: var(--bone); margin-top: 6px; }
        .window__label { font: 600 13px/1.4 var(--display); letter-spacing: .26em; text-transform: uppercase; color: var(--gold); }
        .window dl { width: 100%; margin-top: 12px; font-size: 15px; }
        .window dl div { display: flex; justify-content: space-between; gap: 10px; padding: 5px 0; border-top: 1px solid rgba(194,154,85,.25); }
        .window dt { color: var(--muted); text-align: left; }
        .window dd { font-weight: 500; }
        .window__foot { margin-top: 8px; font: italic 400 13px/1.3 var(--text); color: var(--muted); }
        .candle { position: absolute; bottom: -6px; width: 14px; height: 54px; background: linear-gradient(90deg, #d9cdb4, #f4ecdc, #cbbd9f); border-radius: 3px 3px 0 0; }
        .candle::before { content: ""; position: absolute; left: 50%; top: -22px; width: 10px; height: 20px; margin-left: -5px; border-radius: 50% 50% 50% 50% / 60% 60% 40% 40%; background: radial-gradient(ellipse at 50% 70%, #fff6c9, #ffb347 55%, rgba(255,120,40,0) 75%); animation: flame 2.4s ease-in-out infinite; }
        .candle::after { content: ""; position: absolute; left: 50%; top: -60px; width: 120px; height: 120px; margin-left: -60px; border-radius: 50%; background: radial-gradient(rgba(255,180,80,.18), transparent 65%); pointer-events: none; }
        .candle--l { left: -34px; } .candle--r { right: -34px; height: 70px; }
        @keyframes flame { 0%, 100% { transform: scale(1) rotate(-2deg); } 50% { transform: scale(1.08, .94) rotate(2deg); } }

        .hero__copy { text-align: left; }
        .hero__title { font: 400 clamp(54px, min(6.4vw, 10vh), 100px)/.98 var(--black); margin: 16px 0 6px; }
        .hero__title .r { color: var(--blood); }
        .hero__title em { display: block; font: italic 500 .62em/1.1 var(--display); color: var(--gold); margin-top: .25em; }
        .hero__sub { color: var(--muted); max-width: 50ch; margin-top: 18px; }
        .hero__sub::first-letter { font: 400 3.1em/.8 var(--black); float: left; margin: .06em .1em 0 0; color: var(--blood); }
        .hero__actions { display: flex; flex-wrap: wrap; align-items: center; gap: 18px 28px; margin-top: 28px; }

        .js [data-enter] .window, .js [data-enter] .hero__copy > * { opacity: 0; }
        .js .is-in[data-enter] .window { animation: rise 1.6s ease both; }
        .js .is-in[data-enter] .hero__copy > * { animation: rise 1.2s ease both; }
        .js .is-in[data-enter] .hero__copy > *:nth-child(2) { animation-delay: .2s; }
        .js .is-in[data-enter] .hero__copy > *:nth-child(3) { animation-delay: .4s; }
        .js .is-in[data-enter] .hero__copy > *:nth-child(4) { animation-delay: .6s; }
        @keyframes rise { from { opacity: 0; transform: translateY(14px); filter: blur(3px); } to { opacity: 1; transform: none; filter: none; } }

        /* pain: litany */
        .litany { max-width: 860px; margin: 48px auto 0; }
        .litany li { display: grid; grid-template-columns: 70px 1fr; gap: 18px; align-items: baseline; padding: 18px 0; border-bottom: 1px solid rgba(194,154,85,.22); font-size: clamp(18px, 1.5vw, 21px); }
        .litany li:first-child { border-top: 1px solid rgba(194,154,85,.22); }
        .litany__n { font: 400 30px/1 var(--black); color: var(--gold); text-align: right; }
        .litany__last { background: linear-gradient(90deg, rgba(122,15,28,.0), rgba(122,15,28,.35), rgba(122,15,28,0)); }
        .litany__last strong { color: var(--gold); font-weight: 500; font-style: italic; }

        /* services: three arches */
        .arches { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 28px; margin-top: 52px; }
        .arch { position: relative; display: block; text-decoration: none; padding: 3px; clip-path: var(--arch); background: linear-gradient(var(--gold-d), rgba(194,154,85,.35)); transition: transform .4s; }
        .arch__in { display: flex; flex-direction: column; align-items: center; text-align: center; min-height: 380px; padding: 92px 26px 28px; clip-path: var(--arch); background: linear-gradient(#1C1416, #120D0E); transition: background .4s; }
        .arch:hover { transform: translateY(-6px); }
        .arch:hover .arch__in { background: linear-gradient(#2A1418, #140B0D); }
        .arch__cross { width: 22px; height: 30px; color: var(--blood); margin-bottom: 14px; }
        .arch__for { font: 600 13px/1.3 var(--display); letter-spacing: .26em; text-transform: uppercase; color: var(--gold); }
        .arch__title { font: 600 clamp(24px, 2.2vw, 32px)/1.12 var(--display); margin-top: 14px; }
        .arch__note { font-style: italic; color: var(--muted); margin-top: 10px; font-size: 17px; }
        .arch__go { margin-top: auto; padding-top: 18px; font: italic 500 18px/1 var(--display); color: var(--gold); }
        .dev { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 10px 28px; text-align: center; margin-top: 40px; padding: 20px; text-decoration: none; border-top: 1px solid rgba(194,154,85,.3); border-bottom: 1px solid rgba(194,154,85,.3); }
        .dev .kicker { color: var(--blood); }
        .dev__v { font: italic 500 21px/1.3 var(--display); }

        /* cases: reliquary panels */
        .cases { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 30px; margin-top: 52px; }
        .case { position: relative; padding: 34px 32px 26px; background: var(--stone-s); border: 1px solid rgba(194,154,85,.4); outline: 1px solid rgba(194,154,85,.18); outline-offset: -8px; min-width: 0; overflow-wrap: anywhere; }
        .case::before, .case::after { content: "✠"; position: absolute; top: 10px; color: var(--gold-d); font-size: 14px; }
        .case::before { left: 14px; } .case::after { right: 14px; }
        .case__head { text-align: center; }
        .case__num { font: 400 22px/1 var(--black); color: var(--blood); }
        .case__name { font: 700 26px/1.1 var(--display); margin-top: 6px; }
        .case__what { font-style: italic; color: var(--muted); font-size: 16px; margin-top: 6px; }
        .case__svc { font: 600 12px/1.3 var(--display); letter-spacing: .22em; text-transform: uppercase; color: var(--gold); margin-top: 6px; }
        .case__big { text-align: center; margin: 20px 0 14px; }
        .case__value { display: block; font: 400 clamp(46px, 4.6vw, 70px)/1 var(--black); color: var(--bone); }
        .case__label { display: block; font-style: italic; color: var(--muted); font-size: 16px; margin-top: 6px; }
        .case__rows div { display: flex; justify-content: space-between; gap: 12px; padding: 7px 0; border-top: 1px solid rgba(194,154,85,.2); font-size: 16px; }
        .case__rows dt { color: var(--muted); }
        .case__rows dd { text-align: right; font-weight: 500; }
        .case .link { margin-top: 10px; font-size: 18px; }
        .cases__more { text-align: center; margin-top: 40px; }

        /* guarantee: the seal */
        .sec--guarantee { background: radial-gradient(ellipse at 50% 50%, rgba(122,15,28,.35), transparent 70%); }
        .guar { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.2fr); gap: clamp(32px, 5vw, 80px); align-items: center; }
        .seal { justify-self: center; position: relative; width: min(100%, 360px); aspect-ratio: 1; }
        .seal svg { width: 100%; height: 100%; }
        .seal__ring { transform-origin: 100px 100px; animation: rose 90s linear infinite reverse; }
        .seal text { font: 600 10.5px var(--display); letter-spacing: .32em; text-transform: uppercase; fill: var(--gold); }
        .seal__big { position: absolute; inset: 0; display: grid; place-items: center; text-align: center; font: 400 clamp(64px, 7vw, 96px)/1 var(--black); color: var(--bone); }
        .guar__title { font: 600 clamp(34px, 3.8vw, 56px)/1.06 var(--display); margin-top: 14px; }
        .guar__title em { font-style: italic; color: var(--gold); font-weight: 500; }
        .guar__body { color: var(--muted); margin: 20px 0 28px; max-width: 48ch; }

        /* close */
        .close { text-align: center; display: flex; flex-direction: column; align-items: center; }
        .close__title { font: 400 clamp(46px, 6vw, 92px)/1 var(--black); max-width: 15ch; margin: 18px auto 0; }
        .close__title em { display: block; font: italic 500 .6em/1.2 var(--display); color: var(--gold); margin-top: .2em; }
        .close__sub { color: var(--muted); max-width: 50ch; margin: 22px auto 32px; }
        .ps { margin-top: 64px; max-width: 640px; padding: 22px 28px; border-left: 2px solid var(--blood); text-align: left; font-style: italic; color: var(--muted); background: rgba(26,20,21,.7); }
        .ps b { font: 400 26px/1 var(--black); color: var(--blood); font-style: normal; margin-right: 8px; }

        /* footer */
        .foot { border-top: 1px solid rgba(194,154,85,.35); padding: 56px 0 72px; font-size: 16px; }
        .foot__cols { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 28px; }
        .foot .mark { justify-content: flex-start; }
        .foot__h { font: 600 13px/1.3 var(--display); letter-spacing: .24em; text-transform: uppercase; color: var(--gold); margin-bottom: 12px; }
        .foot nav a { display: flex; align-items: center; min-height: 44px; padding: 0; text-decoration: none; color: var(--muted); }
        .foot nav a:hover { color: var(--bone); }
        .foot__legal { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 6px 22px; margin-top: 44px; padding-top: 18px; border-top: 1px solid rgba(194,154,85,.2); font-size: 14px; color: var(--muted); }
        .foot__legal a { display: inline-flex; align-items: center; min-height: 44px; }

        @media (max-width: 1000px) {
            .arches { grid-template-columns: minmax(0, 1fr); max-width: 520px; margin-left: auto; margin-right: auto; }
            .arch__in { min-height: 0; padding-top: 80px; }
        }
        @media (max-width: 899px) {
            main > section.hero { padding-top: 44px; }
            .nav__bar { grid-template-columns: 1fr auto; }
            .nav__left { display: none; }
            .mark { text-align: left; justify-content: flex-start; }
            .hero .wrap, .guar, .cases { grid-template-columns: minmax(0, 1fr); }
            .window { width: min(84vw, 380px); order: 2; margin-top: 20px; aspect-ratio: 3 / 4.8; }
            .rose { width: 50%; top: 7%; }
            .candle--l { left: -18px; } .candle--r { right: -18px; }
            .foot__cols { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 520px) {
            .hero__actions .btn, .close .btn { width: 100%; }
            .litany li { grid-template-columns: 44px 1fr; gap: 12px; }
            .case { padding: 32px 18px 22px; }
            .nav .btn { padding: 0 12px; letter-spacing: .08em; }
            .mark { font-size: 24px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .js [data-enter] .window, .js [data-enter] .hero__copy > * { opacity: 1; }
        }
    </style>
    <script>document.documentElement.classList.add('js');</script>
</head>
<body>
<a class="skip" href="#contenuto">Vai al contenuto</a>

<header class="nav">
    <div class="wrap nav__bar">
        <nav class="nav__left" aria-label="Principale">
            <a class="link" href="{{ route('servizi') }}">Servizi</a>
            <a class="link" href="{{ route('risultati') }}">Risultati</a>
            <a class="link" href="{{ route('garanzia') }}">Garanzia</a>
        </nav>
        <a class="mark" href="{{ route('home') }}" aria-label="Produce a Value, home">Produce <span>a</span> Value</a>
        <div class="nav__right"><a class="btn" href="{{ route('audit') }}">Audit gratuito</a></div>
    </div>
</header>

<main id="contenuto">

    <section class="hero" data-enter>
        <div class="wrap">
            <div class="window">
                <span class="candle candle--l" aria-hidden="true"></span>
                <span class="candle candle--r" aria-hidden="true"></span>
                <div class="window__frame"><div class="window__inner">
                    <svg class="rose" viewBox="0 0 200 200" aria-hidden="true">
                        <g class="rose__spin">
                            <circle cx="100" cy="100" r="96" fill="none"/>
                            @for ($k = 0; $k < 12; $k++)
                                <path class="{{ ['glass-a','glass-b','glass-c'][$k % 3] }}" transform="rotate({{ $k * 30 }} 100 100)" d="M100 100 L92 18 Q100 6 108 18 Z"/>
                            @endfor
                            @for ($k = 0; $k < 12; $k++)
                                <circle class="{{ ['glass-b','glass-a','glass-c'][$k % 3] }}" transform="rotate({{ $k * 30 + 15 }} 100 100)" cx="100" cy="22" r="8"/>
                            @endfor
                            <circle cx="100" cy="100" r="26" class="glass-a"/>
                            <circle cx="100" cy="100" r="12" class="glass-b"/>
                        </g>
                    </svg>
                    <aside aria-label="Risultati Concord Supply, primi 6 mesi" style="width:100%">
                        <p class="window__label">Concord Supply · primi 6 mesi</p>
                        <p class="window__num">$870.740</p>
                        <dl>
                            <div><dt>ROAS globale</dt><dd>37</dd></div>
                            <div><dt>Ordine medio</dt><dd>oltre $2.950</dd></div>
                            <div><dt>Utile netto ante imposte</dt><dd>55%</dd></div>
                            <div><dt>Previsione primo anno</dt><dd>$1,7 mln</dd></div>
                        </dl>
                        <p class="window__foot">di revenue · brand reale, nessun NDA</p>
                    </aside>
                </div></div>
            </div>
            <div class="hero__copy">
                <p class="kicker">Performance marketing per e-commerce e lead generation</p>
                <h1 class="hero__title"><span class="r">+25%</span> di ROAS in 90&nbsp;giorni. <em>O ti ridiamo la fee.</em></h1>
                <p class="hero__sub">Gestiamo Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è salito almeno del 25%, rimborsiamo tutto il costo agenzia. Scritto nel contratto.</p>
                <div class="hero__actions">
                    <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito</a>
                    <a class="link" href="{{ route('risultati') }}">Guarda i risultati</a>
                </div>
            </div>
        </div>
    </section>

    <section class="sec--pain">
        <div class="wrap">
            <header class="sec__head">
                <p class="sec__num">I</p>
                <p class="kicker" style="margin-top:6px">Il problema</p>
                <h2 class="sec__title">Il tuo budget pubblicitario sta pagando <em>gli errori di qualcun altro.</em></h2>
            </header>
            <ol class="litany">
                <li><span class="litany__n">A</span><p>Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.</p></li>
                <li><span class="litany__n">B</span><p>Le creatività girano da mesi. Il CPM sale, il CTR scende, e la risposta è sempre «alziamo il budget».</p></li>
                <li><span class="litany__n">C</span><p>Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.</p></li>
                <li><span class="litany__n">D</span><p>Ogni tentativo di scalare finisce con il costo per acquisto raddoppiato.</p></li>
                <li class="litany__last"><span class="litany__n">E</span><p>Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi. <strong>Questo è il punto che abbiamo eliminato.</strong></p></li>
            </ol>
        </div>
    </section>

    <section class="sec--paths">
        <div class="wrap">
            <header class="sec__head">
                <p class="sec__num">II</p>
                <p class="kicker" style="margin-top:6px">Servizi</p>
                <h2 class="sec__title">Scegli il tuo caso. <em>Ognuno ha la sua garanzia.</em></h2>
            </header>
            <ul class="arches">
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'marketing')
                    <li>
                        <a class="arch" href="{{ route('servizi.show', $slug) }}">
                            <span class="arch__in">
                                <svg class="arch__cross" viewBox="0 0 22 30" aria-hidden="true"><path fill="currentColor" d="M9 0h4v9h9v4h-9v17H9V13H0V9h9z"/></svg>
                                <span class="arch__for">{{ $s['nav'] }}</span>
                                <span class="arch__title">{{ strip_tags($s['title']) }}</span>
                                <span class="arch__note">{{ $s['nav_note'] }}</span>
                                <span class="arch__go">Vedi il servizio →</span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <a class="dev" href="{{ route('servizi') }}">
                <span class="kicker">Sviluppo su misura</span>
                <span class="dev__v">Funnel custom, ticketing per eventi, e-commerce Shopify o 100% custom.</span>
                <span class="link">Vedi tutti i servizi</span>
            </a>
        </div>
    </section>

    <section class="sec--cases">
        <div class="wrap">
            <header class="sec__head">
                <p class="sec__num">III</p>
                <p class="kicker" style="margin-top:6px">Risultati</p>
                <h2 class="sec__title">Risultati con nome, cognome <em>e sito.</em></h2>
                <p class="sec__lead">Niente «+300%» senza contesto: brand, periodo, cifra. Apri i siti e controlla.</p>
            </header>
            <div class="cases">
                @foreach (array_values($cases) as $n => $case)
                    <article class="case">
                        <header class="case__head">
                            <p class="case__num">{{ $roman[$n] }}</p>
                            <h3 class="case__name">{{ $case['name'] }}</h3>
                            <p class="case__what">{{ $case['what'] }}</p>
                            <p class="case__svc">{{ $case['service'] }}</p>
                        </header>
                        <p class="case__big"><span class="case__value">{{ $case['headline']['value'] }}</span><span class="case__label">{{ $case['headline']['label'] }}</span></p>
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
        <div class="wrap guar">
            <div class="seal" aria-hidden="true">
                <svg viewBox="0 0 200 200">
                    <circle cx="100" cy="100" r="96" fill="#5E0B16" stroke="#C29A55" stroke-width="1.5"/>
                    <circle cx="100" cy="100" r="66" fill="none" stroke="#C29A55" stroke-width="1"/>
                    <g class="seal__ring">
                        <defs><path id="sealpath" d="M100 100m-80 0a80 80 0 1 1 160 0a80 80 0 1 1-160 0"/></defs>
                        <text><textPath href="#sealpath">Scritto nel contratto ✠ Scritto nel contratto ✠ </textPath></text>
                    </g>
                </svg>
                <p class="seal__big">+25%</p>
            </div>
            <div>
                <p class="sec__num">IV</p>
                <p class="kicker" style="margin-top:6px">Garanzia</p>
                <h2 class="guar__title">Se non portiamo il +25%, <em>la fee te la ridiamo.</em></h2>
                <p class="guar__body">Per gli e-commerce, rimborso totale dopo 90 giorni. Per la lead generation, lavoriamo gratis finché non ci arriviamo. Le condizioni le trovi scritte prima di firmare, non dopo.</p>
                <a class="btn btn--ghost" href="{{ route('garanzia') }}">Leggi la garanzia</a>
            </div>
        </div>
    </section>

    <section class="sec--close">
        <div class="wrap close">
            <p class="sec__num">V</p>
            <p class="kicker" style="margin-top:6px">Audit gratuito · valore 340 €</p>
            <h2 class="close__title">Almeno 10 errori nel tuo account. <em>Trovati prima della call, gratis.</em></h2>
            <p class="close__sub">Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget. Valore 340 €, per te zero.</p>
            <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito</a>
            <div class="rule" style="margin-top:56px" aria-hidden="true"><svg viewBox="0 0 22 30"><path fill="currentColor" d="M9 0h4v9h9v4h-9v17H9V13H0V9h9z"/></svg></div>
            <p class="ps"><b>P.S.</b> Riassunto per chi è arrivato qui scorrendo: ti mostriamo almeno 10 errori gratis. Se poi lavoriamo insieme e il ROAS non sale del 25% in 90 giorni, la fee te la ridiamo. L’unico modo per perderci è continuare a pagare chi non garantisce niente.</p>
        </div>
    </section>

</main>

<footer class="foot">
    <div class="wrap">
        <div class="foot__cols">
            <div><a class="mark" href="{{ route('home') }}">Produce <span>a</span> Value</a></div>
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
