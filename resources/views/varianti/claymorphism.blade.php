{{--
    Variante estetica: CLAYMORPHISM.
    Stessi contenuti della home (config/pav.php), solo lo stile cambia.
    Forme gonfie come plastilina: angoli 28–40px, doppia ombra interna (chiara in alto, scura in basso)
    più ombra esterna morbida colorata, pastelli caramella saturi, Fredoka + Nunito, sfere e pillole in CSS.
--}}
@php
    $services = config('pav.services');
    $cases = config('pav.cases');
    $clays = ['peach', 'mint', 'sky', 'pink', 'lemon'];
@endphp
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Claymorphism — Produce a Value</title>
    <meta name="theme-color" content="#FFEFE3">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Nunito:wght@500;700;800&display=swap">
    <style>
        :root {
            --bg: #FFEFE3;
            --ink: #2B2321;
            --muted: #5E504B;
            --peach: #FFB997; --peach-d: #E58E68;
            --mint: #9FE8C8; --mint-d: #5FBF98;
            --sky: #A8D8FF; --sky-d: #6AAEE6;
            --pink: #FFB3CF; --pink-d: #E57FA6;
            --lemon: #FFE17A; --lemon-d: #E0B93C;
            --orange: #FF3D00; --orange-d: #C42E00;
            --cream: #FFF8F1;
            --pad: clamp(16px, 4vw, 56px);
            --max: 1260px;
            --display: "Fredoka", "Nunito", system-ui, sans-serif;
            --text: "Nunito", system-ui, sans-serif;
            --ease: cubic-bezier(.34, 1.56, .64, 1);
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body { margin: 0; background: var(--bg); color: var(--ink); font: 600 17px/1.55 var(--text); -webkit-font-smoothing: antialiased; overflow-x: hidden; }
        a { color: inherit; }
        h1, h2, h3, p, ol, ul, dl, dd { margin: 0; padding: 0; }
        ol, ul { list-style: none; }
        :focus-visible { outline: 4px solid var(--sky-d); outline-offset: 4px; border-radius: 12px; }
        .skip { position: absolute; left: var(--pad); top: -60px; background: var(--ink); color: #fff; padding: 10px 14px; z-index: 100; border-radius: 12px; }
        .skip:focus { top: 12px; }
        .wrap { width: 100%; max-width: calc(var(--max) + var(--pad) * 2); margin: 0 auto; padding: 0 var(--pad); }

        /* the clay surface: --c base, --d darker edge */
        .clay {
            --c: var(--cream); --d: #E8D6C6;
            background: var(--c);
            border-radius: 36px;
            box-shadow:
                inset 0 8px 14px rgba(255,255,255,.65),
                inset 0 -10px 18px color-mix(in srgb, var(--d) 70%, transparent),
                0 18px 32px -10px color-mix(in srgb, var(--d) 85%, transparent),
                0 6px 10px -6px rgba(43,35,33,.18);
        }
        .clay--peach { --c: var(--peach); --d: var(--peach-d); }
        .clay--mint { --c: var(--mint); --d: var(--mint-d); }
        .clay--sky { --c: var(--sky); --d: var(--sky-d); }
        .clay--pink { --c: var(--pink); --d: var(--pink-d); }
        .clay--lemon { --c: var(--lemon); --d: var(--lemon-d); }
        .clay--ink { --c: #3A2F2C; --d: #120D0C; color: var(--cream); }

        .chip { display: inline-flex; align-items: center; gap: 8px; padding: 9px 16px; border-radius: 999px; font: 700 14px/1.2 var(--text); background: var(--cream);
            box-shadow: inset 0 3px 5px rgba(255,255,255,.8), inset 0 -4px 6px rgba(200,170,150,.55), 0 6px 12px -6px rgba(150,110,90,.5); }
        .chip i { width: 10px; height: 10px; border-radius: 50%; background: var(--orange); box-shadow: inset 0 -2px 3px var(--orange-d); }

        /* buttons */
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 10px; min-height: 58px; padding: 0 30px; border-radius: 999px; text-decoration: none; font: 600 18px/1 var(--display); color: #fff; background: var(--orange);
            box-shadow: inset 0 6px 10px rgba(255,255,255,.35), inset 0 -8px 12px var(--orange-d), 0 14px 24px -8px rgba(255,61,0,.55);
            transition: transform .35s var(--ease), box-shadow .25s; }
        .btn:hover { transform: translateY(-3px) scale(1.03); }
        .btn:active { transform: translateY(2px) scale(.97); box-shadow: inset 0 8px 12px var(--orange-d), inset 0 -4px 8px rgba(255,255,255,.2), 0 6px 12px -6px rgba(255,61,0,.5); }
        .btn svg { width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-width: 2.6; stroke-linecap: round; stroke-linejoin: round; }
        .btn--soft { color: var(--ink); background: var(--cream); box-shadow: inset 0 6px 10px rgba(255,255,255,.8), inset 0 -8px 12px rgba(200,170,150,.6), 0 14px 24px -10px rgba(150,110,90,.55); }
        .btn--soft:active { box-shadow: inset 0 8px 12px rgba(200,170,150,.6), 0 6px 12px -6px rgba(150,110,90,.4); }
        .btn--sm { min-height: 46px; padding: 0 22px; font-size: 16px; }

        /* nav */
        .nav { position: sticky; top: 12px; z-index: 50; padding: 0 var(--pad); margin-top: 12px; }
        .nav__bar { max-width: var(--max); margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 16px; height: 70px; padding: 0 12px 0 18px; border-radius: 999px; }
        .mark { display: inline-flex; align-items: center; gap: 10px; text-decoration: none; font: 700 19px/1 var(--display); }
        .mark b { width: 44px; height: 44px; border-radius: 50%; display: grid; place-items: center; font-size: 13px; color: #fff; background: var(--orange); box-shadow: inset 0 4px 6px rgba(255,255,255,.4), inset 0 -5px 8px var(--orange-d); }
        .nav__links { display: flex; align-items: center; gap: 6px; }
        .nav__links .pill { display: inline-flex; align-items: center; min-height: 44px; padding: 0 16px; border-radius: 999px; text-decoration: none; font-weight: 800; font-size: 15px; transition: background .2s, transform .3s var(--ease); }
        .nav__links .pill:hover { background: var(--lemon); transform: translateY(-2px); }

        /* sections */
        main > section { position: relative; padding: clamp(80px, 12vh, 130px) 0; overflow: hidden; }
        @media (min-width: 900px) and (min-height: 700px) {
            main > section { min-height: 100svh; display: flex; align-items: center; }
            main > section.hero { min-height: calc(100svh - 82px); padding: clamp(28px, 4vh, 48px) 0; }
        }
        .sec__title { font: 700 clamp(38px, 4.6vw, 66px)/1.02 var(--display); letter-spacing: -.01em; max-width: 17ch; margin-top: 18px; }
        .sec__title span { color: var(--orange); }
        .sec__lead { color: var(--muted); max-width: 46ch; margin-top: 18px; font-size: 18px; }

        /* 3D blobs */
        .orb { position: absolute; border-radius: 50%; pointer-events: none; background: radial-gradient(circle at 32% 28%, rgba(255,255,255,.85) 0 8%, var(--c) 30%, var(--d) 100%); box-shadow: 0 20px 30px -12px color-mix(in srgb, var(--d) 80%, transparent); }
        .pill3d { position: absolute; border-radius: 999px; pointer-events: none; background: linear-gradient(180deg, rgba(255,255,255,.6), transparent 40%), var(--c); box-shadow: inset 0 -8px 12px var(--d), 0 16px 24px -10px color-mix(in srgb, var(--d) 80%, transparent); }
        .float { animation: float 6s ease-in-out infinite; }
        .float--b { animation-duration: 7.5s; animation-delay: -2s; }
        .float--c { animation-duration: 5.2s; animation-delay: -1s; }
        @keyframes float { 50% { translate: 0 -14px; } }

        /* hero */
        .hero__grid { display: grid; grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr); gap: clamp(32px, 5vw, 72px); align-items: center; position: relative; z-index: 1; }
        .hero__title { font: 700 clamp(44px, min(5.8vw, 9.4vh), 88px)/1 var(--display); letter-spacing: -.015em; margin: 22px 0 20px; }
        .hero__title .blob { display: inline-block; padding: 0 .18em .04em; border-radius: .4em; color: #fff; background: var(--orange); box-shadow: inset 0 6px 8px rgba(255,255,255,.35), inset 0 -8px 12px var(--orange-d); }
        .hero__title em { display: block; font-style: normal; color: var(--peach-d); }
        .hero__sub { color: var(--muted); font-size: clamp(17px, 1.3vw, 19px); max-width: 50ch; }
        .hero__actions { display: flex; flex-wrap: wrap; align-items: center; gap: 16px; margin-top: 30px; }

        .receipt { padding: clamp(24px, 2.6vw, 36px); position: relative; }
        .receipt__head { display: flex; justify-content: space-between; gap: 12px; font: 800 14px/1.3 var(--text); }
        .receipt__big { margin: 16px 0 18px; padding: 18px 22px; border-radius: 26px; background: var(--cream); box-shadow: inset 0 6px 12px rgba(200,140,110,.45), inset 0 -4px 8px rgba(255,255,255,.7); }
        .receipt__num { display: block; font: 700 clamp(40px, 4.2vw, 62px)/1 var(--display); letter-spacing: -.02em; }
        .receipt__unit { color: var(--muted); font-weight: 800; }
        .receipt__grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .receipt__grid div { padding: 14px 16px; border-radius: 22px; background: rgba(255,255,255,.55); box-shadow: inset 0 3px 6px rgba(255,255,255,.8), inset 0 -4px 6px rgba(200,140,110,.35); }
        .receipt__grid dd { font: 700 22px/1.1 var(--display); }
        .receipt__grid dt { font-size: 13px; color: var(--muted); margin-top: 2px; }
        .receipt__foot { margin-top: 14px; font-size: 13px; font-weight: 800; color: var(--muted); }

        .js [data-enter] .hero__copy, .js [data-enter] .receipt { opacity: 0; }
        .js .is-in[data-enter] .hero__copy { animation: squish .8s var(--ease) both; }
        .js .is-in[data-enter] .receipt { animation: squish .8s .15s var(--ease) both; }
        @keyframes squish { 0% { opacity: 0; transform: scale(.85, .7) translateY(30px); } 60% { opacity: 1; transform: scale(1.04, .97); } 100% { opacity: 1; transform: none; } }

        /* pain */
        .pain { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.25fr); gap: clamp(32px, 4vw, 64px); align-items: center; position: relative; z-index: 1; }
        .pain ol { display: grid; gap: 16px; }
        .pain li { display: grid; grid-template-columns: 56px minmax(0, 1fr); gap: 16px; align-items: center; padding: 16px 22px 16px 16px; border-radius: 30px; font-size: 17px; transition: transform .35s var(--ease); }
        .pain li:hover { transform: scale(1.02); }
        .pain__n { width: 56px; height: 56px; border-radius: 50%; display: grid; place-items: center; font: 700 24px/1 var(--display); background: var(--cream); box-shadow: inset 0 4px 6px rgba(255,255,255,.8), inset 0 -5px 8px rgba(0,0,0,.12); }
        .pain strong { font-weight: 800; }
        .pain li.clay--ink strong { color: var(--lemon); }
        .pain li.clay--ink .pain__n { background: var(--orange); color: #fff; box-shadow: inset 0 4px 6px rgba(255,255,255,.35), inset 0 -5px 8px var(--orange-d); }

        /* paths */
        .paths { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; margin-top: 48px; position: relative; z-index: 1; }
        .path { display: flex; flex-direction: column; min-height: 300px; padding: 30px; text-decoration: none; transition: transform .4s var(--ease); }
        .path:hover { transform: translateY(-8px) scale(1.02); }
        .path__for { align-self: flex-start; }
        .path__title { font: 700 clamp(24px, 2.2vw, 32px)/1.1 var(--display); margin-top: 20px; }
        .path__note { font-weight: 800; margin-top: 10px; opacity: .8; }
        .path__go { margin-top: auto; padding-top: 22px; display: flex; justify-content: space-between; align-items: center; font: 600 17px/1 var(--display); }
        .path__go span.arrow { width: 50px; height: 50px; border-radius: 50%; display: grid; place-items: center; background: var(--cream); box-shadow: inset 0 4px 6px rgba(255,255,255,.8), inset 0 -5px 8px rgba(0,0,0,.14); transition: transform .4s var(--ease); }
        .path:hover .arrow { transform: rotate(-45deg); }
        .path__go svg { width: 20px; height: 20px; fill: none; stroke: var(--ink); stroke-width: 2.6; stroke-linecap: round; stroke-linejoin: round; }
        .dev { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px 28px; margin-top: 28px; padding: 22px 28px; border-radius: 32px; text-decoration: none; position: relative; z-index: 1; transition: transform .4s var(--ease); }
        .dev:hover { transform: translateY(-4px); }
        .dev__v { flex: 1; min-width: 240px; font: 600 20px/1.25 var(--display); }

        /* cases */
        .cases { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 28px; margin-top: 48px; position: relative; z-index: 1; }
        .case { padding: clamp(24px, 2.6vw, 34px); display: flex; flex-direction: column; min-width: 0; overflow-wrap: anywhere; }
        .case__head { display: flex; justify-content: space-between; gap: 12px; align-items: start; }
        .case__name { font: 700 24px/1.1 var(--display); }
        .case__what { color: var(--muted); margin-top: 6px; font-size: 15px; }
        .case.clay--ink .case__what { color: rgba(255,248,241,.75); }
        .case__big { margin: 18px 0 14px; padding: 16px 20px; border-radius: 24px; background: rgba(255,255,255,.55); box-shadow: inset 0 5px 10px rgba(0,0,0,.12), inset 0 -3px 6px rgba(255,255,255,.7); }
        .case.clay--ink .case__big { background: rgba(255,255,255,.08); box-shadow: inset 0 5px 10px rgba(0,0,0,.4), inset 0 -3px 6px rgba(255,255,255,.08); }
        .case__value { display: block; font: 700 clamp(38px, 4vw, 58px)/1 var(--display); letter-spacing: -.02em; }
        .case__label { display: block; font-size: 15px; margin-top: 6px; }
        .case__rows div { display: flex; justify-content: space-between; gap: 12px; padding: 8px 0; border-top: 2px dashed rgba(43,35,33,.18); font-size: 15px; }
        .case.clay--ink .case__rows div { border-top-color: rgba(255,248,241,.2); }
        .case__rows dd { font-weight: 800; text-align: right; }
        .case .btn { margin-top: 14px; align-self: flex-start; }

        /* guarantee */
        .guar { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.15fr); gap: clamp(32px, 5vw, 72px); align-items: center; position: relative; z-index: 1; }
        .medal { justify-self: center; width: min(100%, 420px); aspect-ratio: 1; border-radius: 50%; display: grid; place-items: center; text-align: center; color: #fff;
            background: radial-gradient(circle at 34% 28%, rgba(255,255,255,.55) 0 7%, transparent 26%), var(--orange);
            box-shadow: inset 0 18px 30px rgba(255,255,255,.35), inset 0 -26px 40px var(--orange-d), 0 34px 50px -18px rgba(255,61,0,.6); }
        .medal__big { font: 700 clamp(84px, 9vw, 136px)/.9 var(--display); letter-spacing: -.03em; }
        .medal__small { font: 600 clamp(20px, 2vw, 26px)/1.2 var(--display); margin-top: 8px; }
        .guar__card { padding: clamp(28px, 3.2vw, 48px); }
        .guar__body { color: var(--muted); margin: 18px 0 28px; max-width: 48ch; font-size: 18px; }

        /* close */
        .close { position: relative; z-index: 1; text-align: center; display: flex; flex-direction: column; align-items: center; }
        .close__card { padding: clamp(36px, 4.4vw, 64px) clamp(22px, 4vw, 64px); max-width: 960px; }
        .close__title { font: 700 clamp(40px, 5.4vw, 80px)/1 var(--display); letter-spacing: -.015em; margin: 20px auto; max-width: 15ch; }
        .close__title span { display: block; color: var(--orange); }
        .close__sub { color: var(--muted); max-width: 50ch; margin: 0 auto 32px; font-size: 18px; }
        .ps { margin-top: 36px; max-width: 760px; text-align: left; padding: 22px 26px; border-radius: 28px; font-size: 16px; }
        .ps b { font: 700 22px/1 var(--display); color: var(--orange); margin-right: 8px; }

        /* footer */
        .foot { padding: 0 var(--pad) 48px; }
        .foot__card { max-width: var(--max); margin: 0 auto; padding: 40px clamp(22px, 3vw, 44px) 28px; }
        .foot__cols { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 28px; }
        .foot__h { font: 600 16px/1.2 var(--display); color: var(--lemon); margin-bottom: 10px; }
        .foot nav a { display: block; padding: 6px 0; text-decoration: none; font-size: 15px; }
        .foot nav a:hover { color: var(--peach); }
        .foot__legal { display: flex; flex-wrap: wrap; gap: 6px 22px; margin-top: 28px; padding-top: 16px; border-top: 2px dashed rgba(255,248,241,.2); font-size: 13px; color: rgba(255,248,241,.7); }

        @media (max-width: 1080px) {
            .paths { grid-template-columns: minmax(0, 1fr); }
            .path { min-height: 0; }
        }
        @media (max-width: 899px) {
            .nav__links .pill { display: none; }
            .hero__grid, .pain, .guar, .cases { grid-template-columns: minmax(0, 1fr); }
            .medal { width: min(72vw, 320px); }
            .foot__cols { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .orb--hide, .pill3d--hide { display: none; }
        }
        @media (max-width: 520px) {
            .mark span { display: none; }
            .hero__actions .btn, .close .btn { width: 100%; }
            .receipt__grid div { padding: 12px; }
            .pain li { grid-template-columns: 46px minmax(0, 1fr); padding: 14px 16px 14px 12px; }
            .pain__n { width: 46px; height: 46px; font-size: 20px; }
            .case__head { flex-direction: column; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .js [data-enter] .hero__copy, .js [data-enter] .receipt { opacity: 1; }
        }
    </style>
    <script>document.documentElement.classList.add('js');</script>
</head>
<body>
<a class="skip" href="#contenuto">Vai al contenuto</a>

<header class="nav">
    <div class="nav__bar clay">
        <a class="mark" href="{{ route('home') }}" aria-label="Produce a Value, home"><b>PAV</b><span>Produce a Value</span></a>
        <nav class="nav__links" aria-label="Principale">
            <a class="pill" href="{{ route('servizi') }}">Servizi</a>
            <a class="pill" href="{{ route('risultati') }}">Risultati</a>
            <a class="pill" href="{{ route('garanzia') }}">Garanzia</a>
            <a class="btn btn--sm" href="{{ route('audit') }}">Audit gratuito</a>
        </nav>
    </div>
</header>

<main id="contenuto">

    <section class="hero" data-enter>
        <span class="orb clay--mint float orb--hide" style="width:120px;height:120px;left:-30px;top:16%" aria-hidden="true"></span>
        <span class="pill3d clay--lemon float float--b orb--hide" style="width:150px;height:56px;right:4%;top:6%;rotate:-18deg" aria-hidden="true"></span>
        <span class="orb clay--pink float float--c orb--hide" style="width:70px;height:70px;left:44%;bottom:6%" aria-hidden="true"></span>
        <div class="wrap hero__grid">
            <div class="hero__copy">
                <p class="chip"><i aria-hidden="true"></i>Performance marketing per e-commerce e lead generation</p>
                <h1 class="hero__title"><span class="blob">+25% di ROAS</span> in 90&nbsp;giorni. <em>O ti ridiamo la fee.</em></h1>
                <p class="hero__sub">Gestiamo Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è salito almeno del 25%, rimborsiamo tutto il costo agenzia. Scritto nel contratto.</p>
                <div class="hero__actions">
                    <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
                    <a class="btn btn--soft" href="{{ route('risultati') }}">Guarda i risultati</a>
                </div>
            </div>
            <aside class="receipt clay clay--peach" aria-label="Risultati Concord Supply, primi 6 mesi">
                <div class="receipt__head"><span>Concord Supply</span><span>Primi 6 mesi</span></div>
                <div class="receipt__big"><span class="receipt__num">$870.740</span><span class="receipt__unit">di revenue</span></div>
                <dl class="receipt__grid">
                    <div><dd>37</dd><dt>ROAS globale</dt></div>
                    <div><dd>oltre $2.950</dd><dt>Ordine medio</dt></div>
                    <div><dd>55%</dd><dt>Utile netto ante imposte</dt></div>
                    <div><dd>$1,7 mln</dd><dt>Previsione primo anno</dt></div>
                </dl>
                <p class="receipt__foot">Brand reale · numeri pubblicabili · nessun NDA</p>
            </aside>
        </div>
    </section>

    <section class="sec--pain">
        <span class="orb clay--sky float" style="width:160px;height:160px;right:-50px;top:10%" aria-hidden="true"></span>
        <span class="pill3d clay--peach float float--c orb--hide" style="width:120px;height:46px;left:3%;bottom:10%;rotate:22deg" aria-hidden="true"></span>
        <div class="wrap pain">
            <div>
                <p class="chip"><i aria-hidden="true"></i>Il problema</p>
                <h2 class="sec__title">Il tuo budget pubblicitario sta pagando <span>gli errori di qualcun altro.</span></h2>
            </div>
            <ol>
                <li class="clay clay--peach"><span class="pain__n">A</span><p>Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.</p></li>
                <li class="clay clay--mint"><span class="pain__n">B</span><p>Le creatività girano da mesi. Il CPM sale, il CTR scende, e la risposta è sempre «alziamo il budget».</p></li>
                <li class="clay clay--sky"><span class="pain__n">C</span><p>Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.</p></li>
                <li class="clay clay--lemon"><span class="pain__n">D</span><p>Ogni tentativo di scalare finisce con il costo per acquisto raddoppiato.</p></li>
                <li class="clay clay--ink"><span class="pain__n">E</span><p>Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi. <strong>Questo è il punto che abbiamo eliminato.</strong></p></li>
            </ol>
        </div>
    </section>

    <section class="sec--paths">
        <span class="orb clay--lemon float float--b" style="width:110px;height:110px;left:-36px;bottom:12%" aria-hidden="true"></span>
        <div class="wrap">
            <p class="chip"><i aria-hidden="true"></i>Servizi</p>
            <h2 class="sec__title">Scegli il tuo caso. <span>Ognuno ha la sua garanzia.</span></h2>
            <ul class="paths">
                @php $i = 0; @endphp
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'marketing')
                    <li>
                        <a class="path clay clay--{{ ['mint', 'sky', 'pink'][$i % 3] }}" href="{{ route('servizi.show', $slug) }}">
                            <span class="chip path__for">{{ $s['nav'] }}</span>
                            <span class="path__title">{{ strip_tags($s['title']) }}</span>
                            <span class="path__note">{{ $s['nav_note'] }}</span>
                            <span class="path__go">Vedi il servizio <span class="arrow"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span></span>
                        </a>
                    </li>
                    @php $i++; @endphp
                @endforeach
            </ul>
            <a class="dev clay" href="{{ route('servizi') }}">
                <span class="chip"><i aria-hidden="true"></i>Sviluppo su misura</span>
                <span class="dev__v">Funnel custom, ticketing per eventi, e-commerce Shopify o 100% custom.</span>
                <span class="btn btn--sm">Vedi tutti i servizi</span>
            </a>
        </div>
    </section>

    <section class="sec--cases">
        <span class="pill3d clay--pink float" style="width:170px;height:60px;right:-40px;top:8%;rotate:-14deg" aria-hidden="true"></span>
        <div class="wrap">
            <p class="chip"><i aria-hidden="true"></i>Risultati</p>
            <h2 class="sec__title">Risultati con nome, cognome <span>e sito.</span></h2>
            <p class="sec__lead">Niente «+300%» senza contesto: brand, periodo, cifra. Apri i siti e controlla.</p>
            <div class="cases">
                @foreach (array_values($cases) as $n => $case)
                    <article class="case clay clay--{{ ['lemon', 'pink', 'mint', 'ink'][$n % 4] }}">
                        <header class="case__head">
                            <h3 class="case__name">{{ $case['name'] }}</h3>
                            <span class="chip" style="font-size:12px;padding:7px 12px;color:var(--ink)">{{ $case['service'] }}</span>
                        </header>
                        <p class="case__what">{{ $case['what'] }}</p>
                        <p class="case__big"><span class="case__value">{{ $case['headline']['value'] }}</span><span class="case__label">{{ $case['headline']['label'] }}</span></p>
                        <dl class="case__rows">
                            @foreach (array_slice($case['rows'], 0, 3) as [$k, $v])
                                <div><dt>{{ $k }}</dt><dd>{{ $v }}</dd></div>
                            @endforeach
                        </dl>
                        <a class="btn btn--soft btn--sm" href="{{ $case['url'] }}" target="_blank" rel="noopener">{{ $case['domain'] }} ↗</a>
                    </article>
                @endforeach
            </div>
            <p style="margin-top:40px; position:relative; z-index:1"><a class="btn" href="{{ route('risultati') }}">Leggi i casi completi</a></p>
        </div>
    </section>

    <section class="sec--guarantee">
        <span class="orb clay--mint float float--c" style="width:90px;height:90px;left:8%;top:12%" aria-hidden="true"></span>
        <span class="orb clay--sky float orb--hide" style="width:56px;height:56px;left:38%;bottom:14%" aria-hidden="true"></span>
        <div class="wrap guar">
            <div class="medal" aria-hidden="true"><div><p class="medal__big">+25%</p><p class="medal__small">o la fee torna a te</p></div></div>
            <div class="guar__card clay clay--lemon">
                <p class="chip"><i aria-hidden="true"></i>Garanzia</p>
                <h2 class="sec__title">Se non portiamo il +25%, <span>la fee te la ridiamo.</span></h2>
                <p class="guar__body">Per gli e-commerce, rimborso totale dopo 90 giorni. Per la lead generation, lavoriamo gratis finché non ci arriviamo. Le condizioni le trovi scritte prima di firmare, non dopo.</p>
                <a class="btn btn--soft" href="{{ route('garanzia') }}">Leggi la garanzia</a>
            </div>
        </div>
    </section>

    <section class="sec--close">
        <span class="pill3d clay--peach float float--b" style="width:140px;height:52px;left:-30px;top:14%;rotate:16deg" aria-hidden="true"></span>
        <span class="orb clay--pink float orb--hide" style="width:100px;height:100px;right:5%;bottom:10%" aria-hidden="true"></span>
        <div class="wrap close">
            <div class="close__card clay clay--sky">
                <p class="chip"><i aria-hidden="true"></i>Audit gratuito · valore 340 €</p>
                <h2 class="close__title">Almeno 10 errori nel tuo account. <span>Trovati prima della call, gratis.</span></h2>
                <p class="close__sub">Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget. Valore 340 €, per te zero.</p>
                <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
            </div>
            <p class="ps clay"><b>P.S.</b> Riassunto per chi è arrivato qui scorrendo: ti mostriamo almeno 10 errori gratis. Se poi lavoriamo insieme e il ROAS non sale del 25% in 90 giorni, la fee te la ridiamo. L’unico modo per perderci è continuare a pagare chi non garantisce niente.</p>
        </div>
    </section>

</main>

<footer class="foot">
    <div class="foot__card clay clay--ink">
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
