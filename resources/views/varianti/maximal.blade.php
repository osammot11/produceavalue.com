{{--
    Variante estetica: MAXIMALISM.
    Stessi contenuti della home (config/pav.php), solo lo stile cambia.
    Tanti colori pieni (arancio brand, giallo, cobalto, rosa, verde acido), tre caratteri in contrasto
    (Bricolage Grotesque larghissimo, Instrument Serif corsivo, Space Mono), pattern CSS,
    bordi spessi con ombre piene, adesivi, nastro scorrevole. Niente foto.
--}}
@php
    $services = config('pav.services');
    $cases = config('pav.cases');
    $caseColors = ['var(--yellow)', 'var(--pink)', 'var(--lime)', 'var(--cobalt)'];
    $pathColors = ['var(--orange)', 'var(--cobalt)', 'var(--pink)'];
@endphp
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Maximalism — Produce a Value</title>
    <meta name="theme-color" content="#FF3D00">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wdth,wght@12..96,75..100,400..800&family=Instrument+Serif:ital@0;1&family=Space+Mono:wght@400;700&display=swap">
    <style>
        :root {
            --ink: #0D0D0D;
            --cream: #FFF6E5;
            --orange: #FF3D00;
            --yellow: #FFE14D;
            --cobalt: #2B3BFF;
            --pink: #FF8AD8;
            --lime: #C6F432;
            --pad: clamp(16px, 4vw, 56px);
            --max: 1320px;
            --display: "Bricolage Grotesque", system-ui, sans-serif;
            --serif: "Instrument Serif", Georgia, serif;
            --mono: "Space Mono", ui-monospace, monospace;
            --bd: 3px solid var(--ink);
            --shadow: 8px 8px 0 var(--ink);
            --ease: cubic-bezier(.2, .8, .2, 1.2);
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body { margin: 0; background: var(--cream); color: var(--ink); font: 400 18px/1.5 var(--display); -webkit-font-smoothing: antialiased; overflow-x: hidden; }
        a { color: inherit; }
        h1, h2, h3, p, ol, ul, dl, dd { margin: 0; padding: 0; }
        ol, ul { list-style: none; }
        :focus-visible { outline: 4px solid var(--cobalt); outline-offset: 3px; }
        em, .it { font-family: var(--serif); font-style: italic; font-weight: 400; letter-spacing: -.01em; }

        .skip { position: absolute; left: var(--pad); top: -60px; background: var(--ink); color: var(--yellow); padding: 10px 14px; z-index: 100; }
        .skip:focus { top: 12px; }
        .wrap { width: 100%; max-width: calc(var(--max) + var(--pad) * 2); margin: 0 auto; padding: 0 var(--pad); }
        .tag { display: inline-block; font: 700 13px/1 var(--mono); text-transform: uppercase; letter-spacing: .06em; padding: 8px 12px; background: var(--ink); color: var(--yellow); }

        /* buttons */
        .btn { display: inline-flex; align-items: center; gap: 12px; min-height: 56px; padding: 0 26px; background: var(--yellow); color: var(--ink); border: var(--bd); box-shadow: 6px 6px 0 var(--ink); font: 800 18px/1 var(--display); text-decoration: none; transition: transform .15s var(--ease), box-shadow .15s var(--ease); }
        .btn:hover { transform: translate(-2px, -2px); box-shadow: 8px 8px 0 var(--ink); }
        .btn:active { transform: translate(4px, 4px); box-shadow: 2px 2px 0 var(--ink); }
        .btn svg { width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-width: 2.6; }
        .btn--ink { background: var(--ink); color: var(--yellow); box-shadow: 6px 6px 0 var(--orange); }
        .btn--ink:hover { box-shadow: 8px 8px 0 var(--orange); }
        .btn--ink:active { box-shadow: 2px 2px 0 var(--orange); }
        .link { display: inline-flex; align-items: center; min-height: 44px; font-weight: 800; text-decoration: underline; text-decoration-thickness: 3px; text-underline-offset: 6px; text-decoration-color: var(--orange); transition: text-underline-offset .2s; }
        .link:hover { text-underline-offset: 10px; }

        /* nav */
        .nav { position: sticky; top: 0; z-index: 50; background: var(--orange); border-bottom: var(--bd); }
        .nav__bar { display: flex; align-items: center; justify-content: space-between; height: 76px; gap: 16px; }
        .mark { display: inline-flex; align-items: center; gap: 10px; text-decoration: none; font: 800 20px/1 var(--display); font-stretch: 75%; text-transform: uppercase; letter-spacing: -.01em; }
        .mark b { display: grid; place-items: center; width: 44px; height: 44px; background: var(--yellow); border: var(--bd); border-radius: 50%; font-size: 13px; transform: rotate(-12deg); transition: transform .4s var(--ease); }
        .mark:hover b { transform: rotate(12deg) scale(1.08); }
        .nav__links { display: flex; align-items: center; gap: 8px; }
        .nav__links .pill { display: inline-flex; align-items: center; min-height: 44px; padding: 0 16px; border: var(--bd); border-radius: 999px; background: var(--cream); font-weight: 700; font-size: 15px; text-decoration: none; transition: background .15s, transform .15s var(--ease); }
        .nav__links .pill:hover { background: var(--pink); transform: rotate(-3deg); }
        .nav .btn { min-height: 48px; font-size: 15px; padding: 0 18px; box-shadow: 4px 4px 0 var(--ink); }

        /* marquee */
        .tape { background: var(--ink); color: var(--yellow); border-bottom: var(--bd); overflow: hidden; white-space: nowrap; }
        .tape__track { display: inline-flex; animation: tape 28s linear infinite; }
        .tape:hover .tape__track { animation-play-state: paused; }
        .tape span { font: 800 20px/1 var(--display); font-stretch: 75%; text-transform: uppercase; padding: 16px 0; }
        .tape span::after { content: "✺"; color: var(--orange); margin: 0 24px; }
        @keyframes tape { to { transform: translateX(-50%); } }

        /* sections */
        main > section { position: relative; border-bottom: var(--bd); padding: clamp(80px, 12vh, 140px) 0; overflow: hidden; }
        @media (min-width: 900px) and (min-height: 700px) {
            main > section { min-height: 100svh; display: flex; align-items: center; }
            main > section.hero { min-height: calc(100svh - 76px - 53px); }
        }
        .sec__title { font: 800 clamp(44px, 6.4vw, 104px)/.92 var(--display); font-stretch: 75%; text-transform: uppercase; letter-spacing: -.02em; margin: 24px 0 0; max-width: 16ch; }
        .sec__title em { text-transform: none; font-size: 1.05em; }
        .sec__lead { font-size: clamp(18px, 1.6vw, 22px); max-width: 44ch; margin-top: 24px; }

        /* hero */
        .hero { background: var(--cream); background-image: radial-gradient(var(--ink) 1.4px, transparent 1.6px); background-size: 22px 22px; }
        .hero__grid { display: grid; grid-template-columns: 1.35fr 1fr; gap: clamp(32px, 4vw, 64px); align-items: center; }
        .hero__copy { background: var(--cream); border: var(--bd); box-shadow: var(--shadow); padding: clamp(24px, 3vw, 44px); }
        .hero__title { font: 800 clamp(48px, 6.6vw, 112px)/.88 var(--display); font-stretch: 75%; text-transform: uppercase; letter-spacing: -.025em; margin: 20px 0 24px; }
        .hero__title .hl { background: var(--orange); color: var(--cream); padding: 0 .08em; box-decoration-break: clone; -webkit-box-decoration-break: clone; }
        .hero__title em { display: block; text-transform: none; color: var(--cobalt); font-size: .92em; line-height: 1; margin-top: .12em; }
        .hero__sub { font-size: clamp(17px, 1.4vw, 20px); max-width: 48ch; }
        .hero__actions { display: flex; flex-wrap: wrap; align-items: center; gap: 24px; margin-top: 32px; }

        .receipt { position: relative; background: var(--cobalt); color: var(--cream); border: var(--bd); box-shadow: var(--shadow); padding: clamp(24px, 2.6vw, 36px); transform: rotate(2deg); }
        .receipt__head { display: flex; justify-content: space-between; font: 700 13px/1.3 var(--mono); text-transform: uppercase; letter-spacing: .05em; padding: 0 84px 16px 0; border-bottom: 2px dashed var(--cream); }
        .receipt__num { display: block; font: 800 clamp(48px, 5.4vw, 88px)/.9 var(--display); font-stretch: 75%; color: var(--yellow); margin: 20px 0 4px; letter-spacing: -.02em; }
        .receipt__unit { font-family: var(--serif); font-style: italic; font-size: 26px; }
        .receipt dl { margin-top: 20px; }
        .receipt dl div { display: flex; justify-content: space-between; gap: 12px; padding: 10px 0; border-top: 2px dashed rgba(255,246,229,.5); font-size: 16px; }
        .receipt dd { font: 700 16px/1.4 var(--mono); color: var(--yellow); }
        .receipt__foot { margin-top: 12px; font: 400 12px/1.4 var(--mono); text-transform: uppercase; }

        .sticker { position: absolute; display: grid; place-items: center; text-align: center; width: 132px; height: 132px; border-radius: 50%; background: var(--pink); border: var(--bd); font: 800 15px/1.05 var(--display); font-stretch: 75%; text-transform: uppercase; padding: 14px; box-shadow: 4px 4px 0 var(--ink); }
        .sticker--hero { top: -52px; right: -28px; transform: rotate(14deg); background: var(--lime); }
        .sticker__spin { position: absolute; inset: 6px; animation: spin 14s linear infinite; }
        .sticker__spin text { font: 700 10.5px var(--mono); letter-spacing: .18em; text-transform: uppercase; fill: var(--ink); }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* entrance, once */
        .js [data-enter] .hero__copy, .js [data-enter] .receipt { opacity: 0; }
        .js .is-in[data-enter] .hero__copy { animation: pop .7s var(--ease) both; }
        .js .is-in[data-enter] .receipt { animation: popr .8s .15s var(--ease) both; }
        @keyframes pop { from { opacity: 0; transform: translateY(30px) scale(.96); } to { opacity: 1; transform: none; } }
        @keyframes popr { from { opacity: 0; transform: translateY(40px) rotate(-6deg); } to { opacity: 1; transform: rotate(2deg); } }

        /* pain */
        .sec--pain { background: var(--yellow); background-image: repeating-linear-gradient(-45deg, transparent 0 22px, rgba(13,13,13,.06) 22px 24px); }
        .pain { display: grid; grid-template-columns: 1fr 1.3fr; gap: clamp(32px, 4vw, 64px); align-items: start; }
        .pain ol { display: grid; gap: 14px; }
        .pain li { display: grid; grid-template-columns: 64px 1fr; align-items: center; gap: 16px; background: var(--cream); border: var(--bd); box-shadow: 5px 5px 0 var(--ink); padding: 16px 20px 16px 16px; font-size: clamp(16px, 1.3vw, 19px); transition: transform .2s var(--ease); }
        .pain li:nth-child(odd) { transform: rotate(-.6deg); }
        .pain li:nth-child(even) { transform: rotate(.6deg); }
        .pain li:hover { transform: rotate(0) scale(1.02); }
        .pain__n { display: grid; place-items: center; width: 56px; height: 56px; border: var(--bd); border-radius: 50%; font: 800 26px/1 var(--display); background: var(--pink); }
        .pain li:nth-child(2) .pain__n { background: var(--lime); }
        .pain li:nth-child(3) .pain__n { background: var(--cobalt); color: var(--cream); }
        .pain li:nth-child(4) .pain__n { background: var(--yellow); }
        .pain__last { background: var(--ink) !important; color: var(--cream); box-shadow: 5px 5px 0 var(--orange) !important; }
        .pain__last .pain__n { background: var(--orange) !important; color: var(--cream); border-color: var(--cream); }
        .pain__last strong { color: var(--yellow); }

        /* paths */
        .sec--paths { background: var(--ink); color: var(--cream); }
        .sec--paths .sec__title em { color: var(--pink); }
        .sec--paths .tag { background: var(--yellow); color: var(--ink); }
        .paths { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: clamp(40px, 6vh, 64px); }
        .path { position: relative; display: flex; flex-direction: column; min-height: 340px; padding: 28px; color: var(--ink); background: var(--c); border: 3px solid var(--cream); box-shadow: 8px 8px 0 var(--cream); text-decoration: none; transition: transform .2s var(--ease), box-shadow .2s var(--ease); }
        .path:hover { transform: translate(-3px, -3px) rotate(-1deg); box-shadow: 12px 12px 0 var(--cream); }
        .path--blue { color: var(--cream); }
        .path__for { font: 700 13px/1 var(--mono); text-transform: uppercase; letter-spacing: .06em; }
        .path__title { font: 800 clamp(28px, 2.6vw, 40px)/.98 var(--display); font-stretch: 75%; text-transform: uppercase; margin-top: 20px; letter-spacing: -.01em; }
        .path__go { margin-top: auto; padding-top: 24px; display: flex; justify-content: space-between; align-items: center; font-weight: 800; }
        .path__go svg { width: 44px; height: 44px; padding: 10px; border-radius: 50%; background: var(--ink); stroke: var(--cream); fill: none; stroke-width: 2.6; transition: transform .25s var(--ease); }
        .path:hover .path__go svg { transform: rotate(-45deg); }
        .dev { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px 32px; margin-top: 28px; padding: 22px 28px; border: 3px dashed var(--cream); text-decoration: none; transition: background .2s; }
        .dev:hover { background: rgba(255,246,229,.08); }
        .dev .it { font-size: clamp(22px, 2vw, 30px); color: var(--lime); }

        /* cases */
        .sec--cases { background: var(--pink); background-image: linear-gradient(rgba(13,13,13,.07) 2px, transparent 2px), linear-gradient(90deg, rgba(13,13,13,.07) 2px, transparent 2px); background-size: 48px 48px; }
        .cases__head { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: end; gap: 24px; }
        .cases { display: grid; grid-template-columns: repeat(2, 1fr); gap: 28px; margin-top: clamp(40px, 6vh, 64px); }
        .case { position: relative; display: flex; flex-direction: column; background: var(--c); border: var(--bd); box-shadow: var(--shadow); padding: clamp(22px, 2.4vw, 34px); }
        .case:nth-child(odd) { transform: rotate(-.8deg); }
        .case:nth-child(even) { transform: rotate(.8deg); }
        .case--blue { color: var(--cream); }
        .case__head { display: flex; justify-content: space-between; gap: 12px; align-items: start; }
        .case__name { font: 800 24px/1 var(--display); font-stretch: 75%; text-transform: uppercase; }
        .case__service { font: 700 11px/1.3 var(--mono); text-transform: uppercase; background: var(--ink); color: var(--cream); padding: 6px 8px; white-space: nowrap; }
        .case__what { font-family: var(--serif); font-style: italic; font-size: 20px; line-height: 1.25; margin-top: 8px; }
        .case__value { display: block; font: 800 clamp(52px, 5.6vw, 92px)/.9 var(--display); font-stretch: 75%; letter-spacing: -.02em; margin-top: 24px; }
        .case__label { display: block; font-size: 16px; margin-top: 8px; max-width: 34ch; }
        .case__rows { margin-top: 20px; }
        .case__rows div { display: flex; justify-content: space-between; gap: 12px; padding: 8px 0; border-top: 2px solid currentColor; font-size: 15px; }
        .case__rows dd { font: 700 14px/1.5 var(--mono); text-align: right; }
        .case .link { margin-top: 12px; align-self: flex-start; text-decoration-color: currentColor; }

        /* guarantee */
        .sec--guarantee { background: var(--orange); color: var(--cream); }
        .guar { display: grid; grid-template-columns: 1fr 1fr; gap: clamp(32px, 4vw, 64px); align-items: center; }
        .stamp { justify-self: center; position: relative; width: min(100%, 460px); aspect-ratio: 1; border-radius: 50%; background: var(--yellow); color: var(--ink); border: var(--bd); box-shadow: 10px 10px 0 var(--ink); display: grid; place-items: center; text-align: center; transform: rotate(-8deg); }
        .stamp__ring { position: absolute; inset: 14px; animation: spin 30s linear infinite; }
        .stamp__ring text { font: 700 15px var(--mono); letter-spacing: .3em; text-transform: uppercase; fill: var(--ink); }
        .stamp__big { font: 800 clamp(88px, 10vw, 150px)/.85 var(--display); font-stretch: 75%; letter-spacing: -.03em; }
        .stamp__small { font-family: var(--serif); font-style: italic; font-size: clamp(22px, 2.2vw, 32px); }
        .guar .tag { background: var(--cream); color: var(--ink); }
        .guar .sec__title { color: var(--cream); }
        .guar .sec__title em { color: var(--yellow); }
        .guar__body { font-size: clamp(18px, 1.5vw, 21px); max-width: 46ch; margin: 24px 0 32px; }

        /* close */
        .sec--close { background: var(--lime); }
        .close { text-align: center; display: flex; flex-direction: column; align-items: center; }
        .close__title { font: 800 clamp(48px, 7.4vw, 124px)/.88 var(--display); font-stretch: 75%; text-transform: uppercase; letter-spacing: -.025em; max-width: 14ch; margin: 24px 0; }
        .close__title em { display: block; text-transform: none; font-size: .78em; color: var(--cobalt); line-height: 1.05; }
        .close__sub { font-size: clamp(18px, 1.5vw, 21px); max-width: 48ch; margin-bottom: 36px; }
        .ps { margin-top: clamp(56px, 8vh, 96px); max-width: 720px; text-align: left; background: var(--cream); border: var(--bd); box-shadow: var(--shadow); padding: 24px 28px; transform: rotate(-1deg); font-size: 17px; }
        .ps b { font-family: var(--serif); font-style: italic; font-weight: 400; font-size: 34px; color: var(--orange); margin-right: 8px; line-height: 0; }

        /* footer */
        .foot { background: var(--ink); color: var(--cream); padding: 72px 0 110px; overflow: hidden; }
        .foot__cols { display: grid; grid-template-columns: repeat(3, 1fr); gap: 32px; }
        .foot__h { font: 700 13px/1 var(--mono); text-transform: uppercase; letter-spacing: .06em; color: var(--yellow); margin-bottom: 14px; }
        .foot nav a { display: block; padding: 6px 0; text-decoration: none; font-size: 16px; }
        .foot nav a:hover { color: var(--pink); }
        .foot__word { font: 800 clamp(64px, 14.5vw, 230px)/.82 var(--display); font-stretch: 75%; text-transform: uppercase; letter-spacing: -.03em; margin: 64px 0 32px; color: var(--orange); white-space: nowrap; }
        .foot__legal { display: flex; flex-wrap: wrap; gap: 8px 24px; font: 400 13px/1.5 var(--mono); color: rgba(255,246,229,.7); }

        @media (max-width: 1080px) {
            .paths { grid-template-columns: 1fr; }
            .path { min-height: 0; }
        }
        @media (max-width: 899px) {
            .nav__links .pill { display: none; }
            .hero__grid, .pain, .guar { grid-template-columns: 1fr; }
            .receipt { transform: rotate(1deg); margin: 0 6px; }
            .sticker--hero { top: -44px; right: -4px; width: 108px; height: 108px; font-size: 13px; }
            .cases { grid-template-columns: 1fr; }
            .stamp { width: min(80vw, 380px); }
            .foot__cols { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 520px) {
            .mark span { display: none; }
            .hero__actions .btn, .close .btn { width: 100%; justify-content: center; }
            .pain li { grid-template-columns: 44px 1fr; padding: 14px; }
            .pain__n { width: 44px; height: 44px; font-size: 20px; }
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
    <div class="wrap nav__bar">
        <a class="mark" href="{{ route('home') }}" aria-label="Produce a Value, home"><b>PAV</b><span>Produce a Value</span></a>
        <nav class="nav__links" aria-label="Principale">
            <a class="pill" href="{{ route('servizi') }}">Servizi</a>
            <a class="pill" href="{{ route('risultati') }}">Risultati</a>
            <a class="pill" href="{{ route('garanzia') }}">Garanzia</a>
            <a class="btn" href="{{ route('audit') }}">Audit gratuito</a>
        </nav>
    </div>
</header>

<div class="tape" aria-hidden="true">
    <div class="tape__track">
        @for ($i = 0; $i < 2; $i++)
            <span>+25% di ROAS in 90 giorni</span><span>O ti ridiamo la fee</span><span>Meta Ads</span><span>Email</span><span>CRO</span><span>Case study senza NDA</span><span>Audit gratuito: almeno 10 errori</span>
        @endfor
    </div>
</div>

<main id="contenuto">

    <section class="hero" data-enter>
        <div class="wrap hero__grid">
            <div class="hero__copy">
                <p class="tag">Performance marketing per e-commerce e lead generation</p>
                <h1 class="hero__title"><span class="hl">+25% di ROAS</span> in 90&nbsp;giorni. <em>O ti ridiamo la fee.</em></h1>
                <p class="hero__sub">Gestiamo Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è salito almeno del 25%, rimborsiamo tutto il costo agenzia. Scritto nel contratto.</p>
                <div class="hero__actions">
                    <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
                    <a class="link" href="{{ route('risultati') }}">Guarda i risultati</a>
                </div>
            </div>

            <aside class="receipt" aria-label="Risultati Concord Supply, primi 6 mesi">
                <div class="sticker sticker--hero" aria-hidden="true">
                    <svg class="sticker__spin" viewBox="0 0 120 120"><defs><path id="c1" d="M60 60m-48 0a48 48 0 1 1 96 0a48 48 0 1 1-96 0"/></defs><text><textPath href="#c1">Nessun NDA · Nessun NDA · Nessun NDA ·</textPath></text></svg>
                    <span>Brand<br>reale</span>
                </div>
                <div class="receipt__head"><span>Concord Supply</span><span>Primi 6 mesi</span></div>
                <p><span class="receipt__num">$870.740</span><span class="receipt__unit">di revenue</span></p>
                <dl>
                    <div><dt>ROAS globale</dt><dd>37</dd></div>
                    <div><dt>Ordine medio</dt><dd>oltre $2.950</dd></div>
                    <div><dt>Utile netto ante imposte</dt><dd>55%</dd></div>
                    <div><dt>Previsione primo anno</dt><dd>$1,7 mln</dd></div>
                </dl>
                <p class="receipt__foot">Numeri pubblicabili · concord.supply</p>
            </aside>
        </div>
    </section>

    <section class="sec--pain">
        <div class="wrap pain">
            <div>
                <p class="tag">Il problema</p>
                <h2 class="sec__title">Il tuo budget pubblicitario sta pagando <em>gli errori di qualcun altro.</em></h2>
            </div>
            <ol>
                <li><span class="pain__n">A</span><p>Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.</p></li>
                <li><span class="pain__n">B</span><p>Le creatività girano da mesi. Il CPM sale, il CTR scende, e la risposta è sempre «alziamo il budget».</p></li>
                <li><span class="pain__n">C</span><p>Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.</p></li>
                <li><span class="pain__n">D</span><p>Ogni tentativo di scalare finisce con il costo per acquisto raddoppiato.</p></li>
                <li class="pain__last"><span class="pain__n">E</span><p>Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi. <strong>Questo è il punto che abbiamo eliminato.</strong></p></li>
            </ol>
        </div>
    </section>

    <section class="sec--paths">
        <div class="wrap">
            <p class="tag">Servizi</p>
            <h2 class="sec__title">Scegli il tuo caso. <em>Ognuno ha la sua garanzia.</em></h2>
            <ul class="paths">
                @php $i = 0; @endphp
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'marketing')
                    <li>
                        <a class="path {{ $i === 1 ? 'path--blue' : '' }}" style="--c: {{ $pathColors[$i % 3] }}" href="{{ route('servizi.show', $slug) }}">
                            <span class="path__for">{{ $s['nav'] }}</span>
                            <span class="path__title">{{ strip_tags($s['title']) }}</span>
                            <span class="path__go">Vedi il servizio <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span>
                        </a>
                    </li>
                    @php $i++; @endphp
                @endforeach
            </ul>
            <a class="dev" href="{{ route('servizi') }}">
                <span><span class="tag">Sviluppo su misura</span></span>
                <span class="it">Funnel custom, ticketing per eventi, e-commerce Shopify o 100% custom.</span>
                <span class="link">Vedi tutti i servizi</span>
            </a>
        </div>
    </section>

    <section class="sec--cases">
        <div class="wrap">
            <div class="cases__head">
                <div>
                    <p class="tag">Risultati</p>
                    <h2 class="sec__title">Risultati con nome, cognome <em>e sito.</em></h2>
                </div>
                <p class="sec__lead">Niente «+300%» senza contesto: brand, periodo, cifra. Apri i siti e controlla.</p>
            </div>
            <div class="cases">
                @foreach (array_values($cases) as $n => $case)
                    <article class="case {{ $n === 3 ? 'case--blue' : '' }}" style="--c: {{ $caseColors[$n % 4] }}">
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
                    </article>
                @endforeach
            </div>
            <p style="margin-top:40px"><a class="btn btn--ink" href="{{ route('risultati') }}">Leggi i casi completi</a></p>
        </div>
    </section>

    <section class="sec--guarantee">
        <div class="wrap guar">
            <div class="stamp" aria-hidden="true">
                <svg class="stamp__ring" viewBox="0 0 200 200"><defs><path id="c2" d="M100 100m-86 0a86 86 0 1 1 172 0a86 86 0 1 1-172 0"/></defs><text><textPath href="#c2">Scritto nel contratto · Scritto nel contratto · </textPath></text></svg>
                <div><p class="stamp__big">+25%</p><p class="stamp__small">o la fee torna a te</p></div>
            </div>
            <div>
                <p class="tag">Garanzia</p>
                <h2 class="sec__title">Se non portiamo il +25%, <em>la fee te la ridiamo.</em></h2>
                <p class="guar__body">Per gli e-commerce, rimborso totale dopo 90 giorni. Per la lead generation, lavoriamo gratis finché non ci arriviamo. Le condizioni le trovi scritte prima di firmare, non dopo.</p>
                <a class="btn btn--ink" href="{{ route('garanzia') }}">Leggi la garanzia</a>
            </div>
        </div>
    </section>

    <section class="sec--close">
        <div class="wrap close">
            <p class="tag">Audit gratuito · valore 340 €</p>
            <h2 class="close__title">Almeno 10 errori nel tuo account. <em>Trovati prima della call, gratis.</em></h2>
            <p class="close__sub">Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget. Valore 340 €, per te zero.</p>
            <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
            <p class="ps"><b>P.S.</b> Riassunto per chi è arrivato qui scorrendo: ti mostriamo almeno 10 errori gratis. Se poi lavoriamo insieme e il ROAS non sale del 25% in 90 giorni, la fee te la ridiamo. L’unico modo per perderci è continuare a pagare chi non garantisce niente.</p>
        </div>
    </section>

</main>

<footer class="foot">
    <div class="wrap">
        <div class="foot__cols">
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
        <p class="foot__word" aria-hidden="true">Produce a Value</p>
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
