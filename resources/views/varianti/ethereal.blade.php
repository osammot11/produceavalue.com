{{--
    Variante estetica: ETHEREAL.
    Stessi contenuti della home (config/pav.php), solo lo stile cambia.
    Luce diffusa: fondo perla con aloni pastello sfumati (pesca, cipria, azzurro pallido, oro chiaro),
    Cormorant leggerissimo + Jost sottile, tanta aria, elementi che galleggiano con ombre quasi invisibili,
    animazioni lentissime e respiranti. L'arancio #FF3D00 solo come un sole lontano. Niente foto.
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
    <title>Ethereal — Produce a Value</title>
    <meta name="theme-color" content="#FBF7F2">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant:ital,wght@0,300;0,400;0,500;1,300;1,400&family=Jost:wght@300;400;500&display=swap">
    <style>
        :root {
            --pearl: #FBF7F2;
            --ink: #2D2A33;
            --soft: #5E5866;
            --faint: #8C8693;
            --line: rgba(45,42,51,.12);
            --peach: #FFD9C2;
            --blush: #F9D3DA;
            --sky: #D3E6F4;
            --gold: #F3E2B3;
            --sun: #FF3D00;
            --pad: clamp(20px, 5vw, 72px);
            --max: 1180px;
            --serif: "Cormorant", Georgia, serif;
            --sans: "Jost", system-ui, sans-serif;
            --float: 0 30px 60px -30px rgba(120,90,80,.22), 0 1px 0 rgba(255,255,255,.9) inset;
            --slow: cubic-bezier(.25, .1, .25, 1);
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body { margin: 0; background: var(--pearl); color: var(--ink); font: 300 18px/1.7 var(--sans); -webkit-font-smoothing: antialiased; overflow-x: hidden; }
        a { color: inherit; }
        h1, h2, h3, p, ol, ul, dl, dd { margin: 0; padding: 0; }
        ol, ul { list-style: none; }
        strong { font-weight: 500; }
        :focus-visible { outline: 1.5px solid var(--ink); outline-offset: 4px; }
        .skip { position: absolute; left: var(--pad); top: -60px; background: var(--ink); color: #fff; padding: 10px 14px; z-index: 100; }
        .skip:focus { top: 12px; }
        .wrap { position: relative; z-index: 1; width: 100%; max-width: calc(var(--max) + var(--pad) * 2); margin: 0 auto; padding: 0 var(--pad); }

        /* auras: soft blurred light behind each section */
        .aura { position: absolute; border-radius: 50%; filter: blur(70px); opacity: .85; pointer-events: none; animation: breathe 14s ease-in-out infinite; }
        .aura--peach { background: var(--peach); }
        .aura--blush { background: var(--blush); }
        .aura--sky { background: var(--sky); }
        .aura--gold { background: var(--gold); }
        @keyframes breathe { 0%, 100% { transform: translate(0, 0) scale(1); } 50% { transform: translate(2%, -3%) scale(1.08); } }
        .sun { position: absolute; width: 14px; height: 14px; border-radius: 50%; background: var(--sun); box-shadow: 0 0 30px 12px rgba(255,61,0,.25), 0 0 90px 40px rgba(255,140,90,.18); animation: glow 9s ease-in-out infinite; pointer-events: none; }
        @keyframes glow { 0%, 100% { opacity: .75; transform: scale(1); } 50% { opacity: 1; transform: scale(1.15); } }

        .eyebrow { font: 400 12px/1.4 var(--sans); letter-spacing: .32em; text-transform: uppercase; color: var(--soft); }

        /* buttons and links */
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 14px; min-height: 54px; padding: 0 32px; border-radius: 999px; background: rgba(255,255,255,.7); border: 1px solid rgba(45,42,51,.18); color: var(--ink); text-decoration: none; font: 400 15px/1 var(--sans); letter-spacing: .12em; text-transform: uppercase; box-shadow: var(--float); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); transition: background .6s var(--slow), box-shadow .6s var(--slow), transform .6s var(--slow); }
        .btn:hover { background: #fff; box-shadow: 0 34px 60px -26px rgba(255,61,0,.35), 0 1px 0 #fff inset; transform: translateY(-2px); }
        .btn:active { transform: translateY(0) scale(.99); }
        .btn i { width: 7px; height: 7px; border-radius: 50%; background: var(--sun); box-shadow: 0 0 10px 3px rgba(255,61,0,.35); }
        .btn--solid { background: var(--ink); color: var(--pearl); border-color: var(--ink); }
        .btn--solid:hover { background: #3c3843; }
        .link { display: inline-flex; align-items: center; min-height: 44px; font: italic 400 22px/1 var(--serif); text-decoration: none; background: linear-gradient(currentColor, currentColor) 0 calc(100% - 10px) / 100% 1px no-repeat; transition: background-size .8s var(--slow); }
        .link:hover { background-size: 0 1px; background-position: 100% calc(100% - 10px); }

        /* nav */
        .nav { position: sticky; top: 0; z-index: 50; background: rgba(251,247,242,.72); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); }
        .nav__bar { display: flex; align-items: center; justify-content: space-between; height: 76px; }
        .mark { display: inline-flex; align-items: center; gap: 12px; text-decoration: none; font: 400 24px/1 var(--serif); letter-spacing: .04em; }
        .mark i { width: 9px; height: 9px; border-radius: 50%; background: var(--sun); box-shadow: 0 0 14px 4px rgba(255,61,0,.3); }
        .nav__links { display: flex; align-items: center; gap: 40px; }
        .nav__links .l { display: inline-flex; align-items: center; min-height: 44px; text-decoration: none; font-size: 14px; letter-spacing: .18em; text-transform: uppercase; color: var(--soft); transition: color .6s; }
        .nav__links .l:hover { color: var(--ink); }
        .nav .btn { min-height: 44px; padding: 0 22px; font-size: 13px; white-space: nowrap; }
        .mark { white-space: nowrap; }

        /* sections */
        main > section { position: relative; padding: clamp(96px, 14vh, 170px) 0; overflow: hidden; }
        @media (min-width: 900px) and (min-height: 700px) {
            main > section { min-height: 100svh; display: flex; align-items: center; }
            main > section.hero { min-height: calc(100svh - 76px); padding: clamp(32px, 5vh, 64px) 0; }
        }
        .sec__head { text-align: center; max-width: 820px; margin: 0 auto; }
        .sec__title { font: 300 clamp(40px, 4.8vw, 72px)/1.04 var(--serif); letter-spacing: -.01em; margin-top: 22px; }
        .sec__title em { font-style: italic; color: var(--soft); }
        .sec__lead { color: var(--soft); margin: 22px auto 0; max-width: 46ch; }

        /* hero */
        .hero { text-align: center; }
        .hero .wrap { display: flex; flex-direction: column; align-items: center; }
        .hero__title { font: 300 clamp(50px, min(7vw, 11vh), 112px)/.98 var(--serif); letter-spacing: -.02em; margin: 26px 0 26px; max-width: 14ch; }
        .hero__title em { display: block; font-style: italic; color: var(--soft); }
        .hero__sub { color: var(--soft); max-width: 54ch; font-size: clamp(17px, 1.3vw, 19px); }
        .hero__actions { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 22px 36px; margin-top: 34px; }
        .facts { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 0; margin-top: clamp(40px, 7vh, 72px); width: 100%; max-width: 940px; padding: 26px 10px; border-radius: 999px; background: rgba(255,255,255,.55); box-shadow: var(--float); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); animation: floaty 10s ease-in-out infinite; }
        .facts div { padding: 0 12px; border-left: 1px solid var(--line); }
        .facts div:first-child { border-left: 0; }
        .facts dd { font: 400 clamp(26px, 2.6vw, 38px)/1 var(--serif); }
        .facts dt { font-size: 13px; color: var(--soft); margin-top: 6px; letter-spacing: .04em; }
        .facts__src { margin-top: 16px; font-size: 13px; color: var(--faint); letter-spacing: .06em; }
        @keyframes floaty { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-6px); } }

        /* entrance: light fading in, once */
        .js [data-enter] .wrap > * { opacity: 0; filter: blur(8px); }
        .js .is-in[data-enter] .wrap > * { opacity: 1; filter: blur(0); transition: opacity 1.8s var(--slow), filter 1.8s var(--slow); }
        .js .is-in[data-enter] .wrap > *:nth-child(2) { transition-delay: .2s; }
        .js .is-in[data-enter] .wrap > *:nth-child(3) { transition-delay: .4s; }
        .js .is-in[data-enter] .wrap > *:nth-child(4) { transition-delay: .6s; }
        .js .is-in[data-enter] .wrap > *:nth-child(5) { transition-delay: .8s; }
        .js .is-in[data-enter] .wrap > *:nth-child(6) { transition-delay: 1s; }

        /* pain */
        .veils { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 20px; margin-top: clamp(48px, 8vh, 80px); }
        .veil { padding: 34px 22px 30px; border-radius: 200px 200px 28px 28px; background: rgba(255,255,255,.55); box-shadow: var(--float); text-align: center; transition: transform 1s var(--slow); animation: floaty 12s ease-in-out infinite; }
        .veil:nth-child(2) { animation-delay: -3s; } .veil:nth-child(3) { animation-delay: -6s; } .veil:nth-child(4) { animation-delay: -9s; } .veil:nth-child(5) { animation-delay: -1.5s; }
        .veil:hover { transform: translateY(-6px); }
        .veil__n { display: block; font: italic 300 44px/1 var(--serif); color: var(--faint); margin: 12px 0 16px; }
        .veil p { font-size: 16px; line-height: 1.6; }
        .veil--last { background: rgba(255,236,226,.8); }
        .veil--last .veil__n { color: var(--sun); }

        /* paths */
        .paths { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; margin-top: clamp(48px, 8vh, 80px); }
        .path { display: flex; flex-direction: column; align-items: center; text-align: center; height: 100%; padding: 44px 30px 34px; border-radius: 40px; background: rgba(255,255,255,.5); box-shadow: var(--float); text-decoration: none; transition: transform 1s var(--slow), background 1s var(--slow); }
        .path:hover { transform: translateY(-8px); background: rgba(255,255,255,.8); }
        .path__for { font-size: 12px; letter-spacing: .3em; text-transform: uppercase; color: var(--soft); }
        .path__title { font: 400 clamp(26px, 2.4vw, 34px)/1.1 var(--serif); margin: 20px 0 14px; }
        .path__note { color: var(--soft); font-size: 15px; }
        .path__go { margin-top: auto; padding-top: 26px; font: italic 400 20px/1 var(--serif); }
        .dev { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 10px 28px; margin-top: 36px; padding: 20px 28px; border-radius: 999px; text-decoration: none; text-align: center; color: var(--soft); transition: color .8s; }
        .dev:hover { color: var(--ink); }
        .dev .eyebrow { color: inherit; }
        .dev__v { font: italic 400 22px/1.3 var(--serif); }

        /* cases */
        .cases { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 28px; margin-top: clamp(48px, 8vh, 80px); }
        .case { padding: clamp(30px, 3vw, 46px); border-radius: 36px; background: rgba(255,255,255,.55); box-shadow: var(--float); transition: transform 1s var(--slow); }
        .case:hover { transform: translateY(-6px); }
        .case__head { display: flex; justify-content: space-between; gap: 12px; align-items: baseline; flex-wrap: wrap; }
        .case__name { font: 400 28px/1.1 var(--serif); }
        .case__svc { font-size: 11px; letter-spacing: .2em; text-transform: uppercase; color: var(--faint); }
        .case__what { color: var(--soft); font-size: 15px; margin-top: 6px; }
        .case__value { display: block; font: 300 clamp(48px, 5vw, 76px)/1 var(--serif); margin-top: 26px; letter-spacing: -.02em; overflow-wrap: anywhere; }
        .case__label { display: block; color: var(--soft); font-size: 15px; margin-top: 8px; }
        .case__rows { margin-top: 22px; }
        .case__rows div { display: flex; justify-content: space-between; gap: 12px; padding: 9px 0; border-top: 1px solid var(--line); font-size: 15px; }
        .case__rows dt { color: var(--soft); }
        .case__rows dd { font-weight: 400; text-align: right; }
        .case .link { font-size: 19px; margin-top: 10px; overflow-wrap: anywhere; }

        /* guarantee */
        .guar { text-align: center; display: flex; flex-direction: column; align-items: center; }
        .orb { position: relative; width: min(64vw, 300px); aspect-ratio: 1; border-radius: 50%; display: grid; place-items: center; background: radial-gradient(circle at 50% 45%, #fff 0%, rgba(255,240,230,.9) 40%, rgba(255,217,194,.6) 70%, rgba(255,217,194,0) 72%); animation: floaty 11s ease-in-out infinite; margin-bottom: 18px; }
        .orb::after { content: ""; position: absolute; inset: 14%; border-radius: 50%; border: 1px solid rgba(255,61,0,.25); }
        .orb__big { font: 300 clamp(64px, 7vw, 104px)/1 var(--serif); color: var(--ink); }
        .orb .sun { top: 12%; right: 18%; }
        .guar__body { color: var(--soft); max-width: 50ch; margin: 22px auto 30px; }

        /* close */
        .close { text-align: center; display: flex; flex-direction: column; align-items: center; }
        .close__title { font: 300 clamp(44px, 5.8vw, 92px)/1.02 var(--serif); letter-spacing: -.015em; max-width: 15ch; margin: 22px 0; }
        .close__title em { display: block; font-style: italic; color: var(--soft); }
        .close__sub { color: var(--soft); max-width: 50ch; margin-bottom: 34px; }
        .ps { margin-top: clamp(60px, 9vh, 100px); max-width: 640px; font: italic 400 21px/1.55 var(--serif); color: var(--soft); }
        .ps b { font-style: normal; font-weight: 500; color: var(--ink); margin-right: 6px; }

        /* footer */
        .foot { position: relative; padding: 72px 0 80px; font-size: 15px; }
        .foot__cols { display: grid; grid-template-columns: 1.2fr repeat(3, minmax(0, 1fr)); gap: 32px; }
        .foot__h { font-size: 11px; letter-spacing: .28em; text-transform: uppercase; color: var(--faint); margin-bottom: 14px; }
        .foot nav a { display: block; padding: 5px 0; text-decoration: none; color: var(--soft); transition: color .6s; }
        .foot nav a:hover { color: var(--ink); }
        .foot__legal { display: flex; flex-wrap: wrap; gap: 6px 26px; margin-top: 56px; padding-top: 20px; border-top: 1px solid var(--line); font-size: 13px; color: var(--faint); }

        @media (max-width: 1080px) {
            .veils { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .paths { grid-template-columns: minmax(0, 1fr); max-width: 560px; margin-left: auto; margin-right: auto; }
        }
        @media (max-width: 899px) {
            .nav__links .l { display: none; }
            .facts { grid-template-columns: repeat(2, minmax(0, 1fr)); border-radius: 36px; row-gap: 22px; }
            .facts div:nth-child(3) { border-left: 0; }
            .veils { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .veil--last { grid-column: 1 / -1; border-radius: 120px 120px 28px 28px; }
            .cases { grid-template-columns: minmax(0, 1fr); }
            .foot__cols { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 520px) {
            .hero__actions .btn, .close .btn { width: 100%; }
            .veils { grid-template-columns: minmax(0, 1fr); }
            .veil, .veil--last { border-radius: 120px 120px 28px 28px; }
            .mark span { font-size: 19px; }
            .hero .sun { top: 6% !important; right: 10% !important; }
            .nav .btn { padding: 0 16px; letter-spacing: .08em; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .js [data-enter] .wrap > * { opacity: 1; filter: none; }
        }
    </style>
    <script>document.documentElement.classList.add('js');</script>
</head>
<body>
<a class="skip" href="#contenuto">Vai al contenuto</a>

<header class="nav">
    <div class="wrap nav__bar">
        <a class="mark" href="{{ route('home') }}" aria-label="Produce a Value, home"><i aria-hidden="true"></i><span>Produce a Value</span></a>
        <nav class="nav__links" aria-label="Principale">
            <a class="l" href="{{ route('servizi') }}">Servizi</a>
            <a class="l" href="{{ route('risultati') }}">Risultati</a>
            <a class="l" href="{{ route('garanzia') }}">Garanzia</a>
            <a class="btn" href="{{ route('audit') }}"><i aria-hidden="true"></i>Audit gratuito</a>
        </nav>
    </div>
</header>

<main id="contenuto">

    <section class="hero" data-enter>
        <span class="aura aura--peach" style="width:46vw;height:46vw;left:-10vw;top:-12vw" aria-hidden="true"></span>
        <span class="aura aura--sky" style="width:40vw;height:40vw;right:-8vw;top:10%;animation-delay:-5s" aria-hidden="true"></span>
        <span class="aura aura--gold" style="width:30vw;height:30vw;left:30%;bottom:-14vw;animation-delay:-9s" aria-hidden="true"></span>
        <span class="sun" style="top:16%;right:22%" aria-hidden="true"></span>
        <div class="wrap">
            <p class="eyebrow">Performance marketing per e-commerce e lead generation</p>
            <h1 class="hero__title">+25% di ROAS in 90&nbsp;giorni. <em>O ti ridiamo la fee.</em></h1>
            <p class="hero__sub">Gestiamo Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è salito almeno del 25%, rimborsiamo tutto il costo agenzia. Scritto nel contratto.</p>
            <div class="hero__actions">
                <a class="btn btn--solid" href="{{ route('audit') }}"><i aria-hidden="true"></i>Richiedi l’audit gratuito</a>
                <a class="link" href="{{ route('risultati') }}">Guarda i risultati</a>
            </div>
            <dl class="facts" aria-label="Risultati Concord Supply, primi 6 mesi">
                <div><dd>$870.740</dd><dt>revenue in 6 mesi</dt></div>
                <div><dd>37</dd><dt>ROAS globale</dt></div>
                <div><dd>55%</dd><dt>utile netto ante imposte</dt></div>
                <div><dd>$1,7 mln</dd><dt>previsione primo anno</dt></div>
            </dl>
            <p class="facts__src">Concord Supply, primi 6 mesi · brand reale, numeri pubblicabili, nessun NDA</p>
        </div>
    </section>

    <section class="sec--pain">
        <span class="aura aura--blush" style="width:44vw;height:44vw;right:-12vw;top:-10vw" aria-hidden="true"></span>
        <span class="aura aura--sky" style="width:34vw;height:34vw;left:-10vw;bottom:-8vw;animation-delay:-7s" aria-hidden="true"></span>
        <div class="wrap">
            <div class="sec__head">
                <p class="eyebrow">Il problema</p>
                <h2 class="sec__title">Il tuo budget pubblicitario sta pagando <em>gli errori di qualcun altro.</em></h2>
            </div>
            <ol class="veils">
                <li class="veil"><span class="veil__n">A</span><p>Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.</p></li>
                <li class="veil"><span class="veil__n">B</span><p>Le creatività girano da mesi. Il CPM sale, il CTR scende, e la risposta è sempre «alziamo il budget».</p></li>
                <li class="veil"><span class="veil__n">C</span><p>Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.</p></li>
                <li class="veil"><span class="veil__n">D</span><p>Ogni tentativo di scalare finisce con il costo per acquisto raddoppiato.</p></li>
                <li class="veil veil--last"><span class="veil__n">E</span><p>Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi. <strong>Questo è il punto che abbiamo eliminato.</strong></p></li>
            </ol>
        </div>
    </section>

    <section class="sec--paths">
        <span class="aura aura--gold" style="width:40vw;height:40vw;left:-12vw;top:0" aria-hidden="true"></span>
        <span class="aura aura--peach" style="width:36vw;height:36vw;right:-10vw;bottom:-10vw;animation-delay:-4s" aria-hidden="true"></span>
        <div class="wrap">
            <div class="sec__head">
                <p class="eyebrow">Servizi</p>
                <h2 class="sec__title">Scegli il tuo caso. <em>Ognuno ha la sua garanzia.</em></h2>
            </div>
            <ul class="paths">
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'marketing')
                    <li>
                        <a class="path" href="{{ route('servizi.show', $slug) }}">
                            <span class="path__for">{{ $s['nav'] }}</span>
                            <span class="path__title">{{ strip_tags($s['title']) }}</span>
                            <span class="path__note">{{ $s['nav_note'] }}</span>
                            <span class="path__go">Vedi il servizio →</span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <a class="dev" href="{{ route('servizi') }}">
                <span class="eyebrow">Sviluppo su misura</span>
                <span class="dev__v">Funnel custom, ticketing per eventi, e-commerce Shopify o 100% custom.</span>
                <span class="eyebrow">Vedi tutti i servizi →</span>
            </a>
        </div>
    </section>

    <section class="sec--cases">
        <span class="aura aura--sky" style="width:46vw;height:46vw;left:-14vw;top:10%" aria-hidden="true"></span>
        <span class="aura aura--blush" style="width:40vw;height:40vw;right:-12vw;bottom:5%;animation-delay:-6s" aria-hidden="true"></span>
        <div class="wrap">
            <div class="sec__head">
                <p class="eyebrow">Risultati</p>
                <h2 class="sec__title">Risultati con nome, cognome e sito.</h2>
                <p class="sec__lead">Niente «+300%» senza contesto: brand, periodo, cifra. Apri i siti e controlla.</p>
            </div>
            <div class="cases">
                @foreach ($cases as $case)
                    <article class="case">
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
            <p style="margin-top:44px;text-align:center"><a class="btn" href="{{ route('risultati') }}">Leggi i casi completi</a></p>
        </div>
    </section>

    <section class="sec--guarantee">
        <span class="aura aura--peach" style="width:50vw;height:50vw;left:25%;top:-10vw" aria-hidden="true"></span>
        <span class="aura aura--gold" style="width:30vw;height:30vw;right:-6vw;bottom:-6vw;animation-delay:-8s" aria-hidden="true"></span>
        <div class="wrap guar">
            <div class="orb" aria-hidden="true"><span class="sun"></span><p class="orb__big">+25%</p></div>
            <p class="eyebrow">Garanzia</p>
            <h2 class="sec__title">Se non portiamo il +25%, <em>la fee te la ridiamo.</em></h2>
            <p class="guar__body">Per gli e-commerce, rimborso totale dopo 90 giorni. Per la lead generation, lavoriamo gratis finché non ci arriviamo. Le condizioni le trovi scritte prima di firmare, non dopo.</p>
            <a class="link" href="{{ route('garanzia') }}">Leggi la garanzia</a>
        </div>
    </section>

    <section class="sec--close">
        <span class="aura aura--blush" style="width:44vw;height:44vw;left:-10vw;top:-6vw" aria-hidden="true"></span>
        <span class="aura aura--sky" style="width:40vw;height:40vw;right:-10vw;bottom:-10vw;animation-delay:-5s" aria-hidden="true"></span>
        <span class="sun" style="bottom:22%;left:16%" aria-hidden="true"></span>
        <div class="wrap close">
            <p class="eyebrow">Audit gratuito · valore 340 €</p>
            <h2 class="close__title">Almeno 10 errori nel tuo account. <em>Trovati prima della call, gratis.</em></h2>
            <p class="close__sub">Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget. Valore 340 €, per te zero.</p>
            <a class="btn btn--solid" href="{{ route('audit') }}"><i aria-hidden="true"></i>Richiedi l’audit gratuito</a>
            <p class="ps"><b>P.S.</b> Riassunto per chi è arrivato qui scorrendo: ti mostriamo almeno 10 errori gratis. Se poi lavoriamo insieme e il ROAS non sale del 25% in 90 giorni, la fee te la ridiamo. L’unico modo per perderci è continuare a pagare chi non garantisce niente.</p>
        </div>
    </section>

</main>

<footer class="foot">
    <div class="wrap">
        <div class="foot__cols">
            <div><a class="mark" href="{{ route('home') }}"><i aria-hidden="true"></i><span>Produce a Value</span></a></div>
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
