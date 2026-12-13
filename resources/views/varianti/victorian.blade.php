{{--
    Variante estetica: VICTORIAN.
    Stessi contenuti della home (config/pav.php), solo lo stile cambia.
    Carta da parati damascata verde bottiglia, carta anticata, cornici incise e volute in SVG,
    tipografia da manifesto ottocentesco (Abril Fatface, Playfair Display SC, IM Fell English, Rye),
    ottone, etichette da apotecario per i casi. Niente foto.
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
    <title>Victorian — Produce a Value</title>
    <meta name="theme-color" content="#16301F">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Abril+Fatface&family=IM+Fell+English:ital@0;1&family=Playfair+Display+SC:wght@400;700&family=Rye&display=swap">
    <style>
        :root {
            --green: #16301F;
            --green-2: #1F4029;
            --wine: #6B1A22;
            --paper: #F1E6CC;
            --paper-2: #E6D6B2;
            --ink: #241A12;
            --brass: #B8913E;
            --brass-l: #D9B866;
            --accent: #FF3D00;
            --pad: clamp(16px, 4vw, 56px);
            --max: 1240px;
            --display: "Abril Fatface", Georgia, serif;
            --sc: "Playfair Display SC", Georgia, serif;
            --text: "IM Fell English", Georgia, serif;
            --western: "Rye", Georgia, serif;
            --damask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='160' viewBox='0 0 120 160'%3E%3Cg fill='none' stroke='%23B8913E' stroke-opacity='.22' stroke-width='1.6'%3E%3Cpath d='M60 10c14 18 30 22 30 42 0 16-14 26-30 26S30 68 30 52c0-20 16-24 30-42z'/%3E%3Cpath d='M60 30c6 8 14 12 14 22 0 8-6 13-14 13s-14-5-14-13c0-10 8-14 14-22z'/%3E%3Cpath d='M60 78v30M44 96c6-6 26-6 32 0M38 120c10 10 34 10 44 0M60 108c-10 10-10 24 0 32 10-8 10-22 0-32z'/%3E%3Cpath d='M0 80c10-8 20-8 20 4S8 98 0 92M120 80c-10-8-20-8-20 4s12 14 20 8'/%3E%3C/g%3E%3C/svg%3E");
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body { margin: 0; background: var(--green) var(--damask); background-size: 120px 160px; color: var(--ink); font: 400 18px/1.55 var(--text); -webkit-font-smoothing: antialiased; overflow-x: hidden; }
        a { color: inherit; }
        h1, h2, h3, p, ol, ul, dl, dd { margin: 0; padding: 0; }
        ol, ul { list-style: none; }
        :focus-visible { outline: 3px solid var(--brass-l); outline-offset: 3px; }
        .skip { position: absolute; left: var(--pad); top: -60px; background: var(--wine); color: var(--paper); padding: 10px 14px; z-index: 100; }
        .skip:focus { top: 12px; }
        .wrap { width: 100%; max-width: calc(var(--max) + var(--pad) * 2); margin: 0 auto; padding: 0 var(--pad); }

        /* the antique sheet with an engraved frame */
        .sheet { position: relative; background: radial-gradient(ellipse at 50% 40%, var(--paper) 55%, var(--paper-2) 100%); color: var(--ink); padding: clamp(28px, 3.4vw, 56px); box-shadow: 0 20px 40px -18px rgba(0,0,0,.7), inset 0 0 60px rgba(120,80,30,.25); }
        .sheet::before { content: ""; position: absolute; inset: 10px; border: 2px solid var(--ink); outline: 1px solid var(--ink); outline-offset: 4px; pointer-events: none; }
        .corner { position: absolute; width: 46px; height: 46px; color: var(--ink); pointer-events: none; }
        .corner path { fill: none; stroke: currentColor; stroke-width: 1.6; }
        .corner--tl { top: 4px; left: 4px; } .corner--tr { top: 4px; right: 4px; transform: scaleX(-1); }
        .corner--bl { bottom: 4px; left: 4px; transform: scaleY(-1); } .corner--br { bottom: 4px; right: 4px; transform: scale(-1); }

        .rule { display: flex; align-items: center; justify-content: center; gap: 12px; color: var(--brass); }
        .rule::before, .rule::after { content: ""; flex: 1; max-width: 160px; height: 5px; border-top: 1px solid currentColor; border-bottom: 2px solid currentColor; }
        .rule svg { width: 40px; height: 16px; } .rule path { fill: currentColor; }
        .sheet .rule { color: var(--ink); }
        .label { font: 700 14px/1.3 var(--sc); letter-spacing: .22em; text-transform: uppercase; }
        .western { font-family: var(--western); }

        /* buttons and links */
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 12px; min-height: 56px; padding: 0 30px; background: var(--wine); color: var(--paper); text-decoration: none; font: 400 17px/1 var(--western); letter-spacing: .06em; border: 2px solid var(--brass); outline: 1px solid var(--wine); outline-offset: 3px; transition: background .2s, color .2s, transform .15s; }
        .btn:hover { background: var(--brass); color: var(--ink); }
        .btn:active { transform: translateY(2px); }
        .btn::before, .btn::after { content: "❦"; font-family: var(--text); font-size: 18px; color: var(--brass-l); transition: color .2s; }
        .btn::after { transform: scaleX(-1); }
        .btn:hover::before, .btn:hover::after { color: var(--wine); }
        .link { display: inline-flex; align-items: center; min-height: 44px; font: italic 400 20px/1 var(--text); text-decoration: underline; text-decoration-color: var(--brass); text-underline-offset: 5px; text-decoration-thickness: 1px; transition: color .2s, text-underline-offset .2s; }
        .link:hover { color: var(--wine); text-underline-offset: 8px; }

        /* nav */
        .nav { position: sticky; top: 0; z-index: 50; background: var(--wine); color: var(--paper); border-bottom: 3px double var(--brass); box-shadow: 0 6px 18px -8px rgba(0,0,0,.6); }
        .nav__bar { display: flex; align-items: center; justify-content: space-between; height: 74px; gap: 16px; }
        .mark { text-decoration: none; display: flex; flex-direction: column; align-items: flex-start; line-height: 1; }
        .mark b { font: 400 26px/1 var(--display); letter-spacing: .02em; }
        .mark small { font: italic 400 14px/1.2 var(--text); color: var(--brass-l); }
        .nav__links { display: flex; align-items: center; gap: 30px; }
        .nav__links .link { color: var(--paper); font-size: 19px; text-decoration-color: transparent; }
        .nav__links .link:hover { color: var(--brass-l); text-decoration-color: var(--brass-l); }
        .nav .btn { min-height: 46px; padding: 0 18px; font-size: 14px; background: var(--green); }
        .nav .btn:hover { background: var(--brass); }

        /* sections */
        main > section { position: relative; padding: clamp(72px, 11vh, 120px) 0; }
        @media (min-width: 900px) and (min-height: 700px) {
            main > section { min-height: 100svh; display: flex; align-items: center; }
            main > section.hero { min-height: calc(100svh - 77px); padding: clamp(24px, 3.6vh, 40px) 0; }
        }
        .sec__head { text-align: center; color: var(--paper); margin-bottom: clamp(36px, 6vh, 60px); }
        .sec__head .label { color: var(--brass-l); }
        .sec__title { font: 400 clamp(38px, 4.6vw, 66px)/1.05 var(--display); margin: 14px auto 0; max-width: 20ch; }
        .sec__title em { font: italic 400 .82em/1.1 var(--text); color: var(--brass-l); display: block; margin-top: 6px; }
        .sheet .sec__title em { color: var(--wine); }

        /* hero: a theatre poster */
        .hero .wrap { display: flex; justify-content: center; }
        .poster { width: 100%; max-width: 1060px; text-align: center; padding: clamp(26px, 3.2vh, 40px) clamp(24px, 4vw, 64px); }
        .poster__top { display: flex; justify-content: space-between; align-items: center; gap: 16px; font: 700 13px/1.3 var(--sc); letter-spacing: .2em; text-transform: uppercase; border-bottom: 1px solid var(--ink); padding-bottom: 8px; }
        .poster__kicker { font: italic 400 clamp(17px, 1.4vw, 21px)/1.3 var(--text); margin-top: clamp(10px, 1.6vh, 18px); }
        .hero__title { margin: clamp(6px, 1vh, 12px) 0; }
        .hero__title .a { display: block; font: 400 clamp(46px, min(6.8vw, 10vh), 100px)/.95 var(--display); color: var(--wine); letter-spacing: .01em; }
        .hero__title .b { display: block; font: 400 clamp(26px, min(3.4vw, 5.2vh), 50px)/1.1 var(--western); letter-spacing: .04em; }
        .hero__title .c { display: block; font: italic 400 clamp(26px, min(3.4vw, 5.4vh), 50px)/1.15 var(--text); border-top: 1px solid var(--ink); border-bottom: 1px solid var(--ink); display: inline-block; padding: 0 .5em; margin-top: 6px; }
        .hero__sub { max-width: 60ch; margin: clamp(10px, 1.6vh, 16px) auto 0; font-size: clamp(16px, 1.2vw, 18px); }
        .hero__actions { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 16px 32px; margin-top: clamp(14px, 2.2vh, 22px); }
        .bill { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); margin-top: clamp(14px, 2.4vh, 24px); border-top: 3px double var(--ink); border-bottom: 3px double var(--ink); }
        .bill div { padding: 10px 8px; }
        .bill div + div { border-left: 1px solid var(--ink); }
        .bill dd { font: 400 clamp(24px, min(2.6vw, 4vh), 36px)/1 var(--display); color: var(--wine); }
        .bill dt { font: 700 12px/1.3 var(--sc); letter-spacing: .14em; text-transform: uppercase; margin-top: 4px; }
        .poster__foot { font: italic 400 14px/1.3 var(--text); margin-top: 8px; }

        /* entrance, once: the curtain rises */
        .js [data-enter] .poster { opacity: 0; }
        .js .is-in[data-enter] .poster { animation: curtain 1.2s cubic-bezier(.2,.7,.2,1) both; }
        @keyframes curtain { from { opacity: 0; clip-path: inset(0 0 100% 0); } to { opacity: 1; clip-path: inset(0 0 0 0); } }

        /* pain: numbered placards */
        .placards { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 20px; }
        .placard { position: relative; text-align: center; padding: 34px 20px 28px; background: var(--paper); box-shadow: 0 16px 30px -14px rgba(0,0,0,.7); transition: transform .25s; }
        .placard::before { content: ""; position: absolute; inset: 7px; border: 1px solid var(--ink); pointer-events: none; }
        .placard:hover { transform: translateY(-4px); }
        .placard__n { display: block; font: 400 34px/1 var(--display); color: var(--wine); margin-bottom: 4px; }
        .placard__n + span { display: block; color: var(--brass); font-size: 18px; margin-bottom: 12px; }
        .placard p { font-size: 17px; }
        .placard--last { background: var(--wine); color: var(--paper); }
        .placard--last::before { border-color: var(--brass); }
        .placard--last .placard__n { color: var(--brass-l); }
        .placard--last strong { color: var(--brass-l); font-weight: 400; font-style: italic; }

        /* services: cartouches */
        .cartouches { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 26px; }
        .cart { position: relative; display: flex; flex-direction: column; align-items: center; text-align: center; min-height: 300px; padding: 46px 28px 32px; background: var(--paper); text-decoration: none; clip-path: polygon(14% 0, 86% 0, 100% 8%, 100% 92%, 86% 100%, 14% 100%, 0 92%, 0 8%); transition: transform .25s, background .25s; }
        .cart::before { content: ""; position: absolute; inset: 10px; border: 1px solid var(--ink); clip-path: polygon(13% 0, 87% 0, 100% 7.5%, 100% 92.5%, 87% 100%, 13% 100%, 0 92.5%, 0 7.5%); pointer-events: none; }
        .cart:hover { transform: translateY(-5px); background: #F8EED6; }
        .cart__for { font: 700 13px/1.3 var(--sc); letter-spacing: .2em; text-transform: uppercase; color: var(--wine); }
        .cart__title { font: 400 clamp(24px, 2.2vw, 32px)/1.1 var(--display); margin-top: 16px; }
        .cart__note { font: italic 400 18px/1.3 var(--text); margin-top: 12px; color: #5b4a36; }
        .cart__go { margin-top: auto; padding-top: 20px; font: 400 15px/1 var(--western); letter-spacing: .06em; color: var(--wine); }
        .cart__go::after { content: " ☞"; font-family: var(--text); }
        .dev { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 10px 28px; margin-top: 30px; padding: 18px 28px; color: var(--paper); border-top: 1px solid var(--brass); border-bottom: 1px solid var(--brass); text-decoration: none; text-align: center; }
        .dev__k { font: 700 14px/1.3 var(--sc); letter-spacing: .2em; text-transform: uppercase; color: var(--brass-l); }
        .dev__v { font: italic 400 20px/1.3 var(--text); }
        .dev .link { color: var(--brass-l); }

        /* cases: apothecary labels */
        .labels { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 30px; }
        .apo { position: relative; display: flex; flex-direction: column; text-align: center; padding: 40px 34px 30px; background: var(--paper); border-radius: 50% 50% 14px 14px / 70px 70px 14px 14px; box-shadow: 0 18px 30px -14px rgba(0,0,0,.7); }
        .apo::before { content: ""; position: absolute; inset: 9px; border: 2px solid var(--ink); border-radius: 50% 50% 8px 8px / 62px 62px 8px 8px; pointer-events: none; }
        .apo__no { font: 700 12px/1 var(--sc); letter-spacing: .24em; text-transform: uppercase; color: var(--wine); }
        .apo__name { font: 400 clamp(26px, 2.4vw, 34px)/1.05 var(--display); margin-top: 8px; }
        .apo__svc { font: 400 13px/1.3 var(--western); letter-spacing: .06em; margin-top: 6px; color: #5b4a36; }
        .apo__what { font-style: italic; font-size: 16px; margin-top: 10px; }
        .apo__value { display: block; font: 400 clamp(42px, 4.4vw, 64px)/1 var(--display); color: var(--wine); margin-top: 16px; overflow-wrap: anywhere; }
        .apo__label { display: block; font-style: italic; font-size: 16px; margin-top: 6px; }
        .apo__rows { margin-top: 16px; text-align: left; border-top: 3px double var(--ink); }
        .apo__rows div { display: flex; justify-content: space-between; gap: 12px; padding: 6px 2px; border-bottom: 1px dotted var(--ink); font-size: 15px; }
        .apo__rows dd { font-family: var(--sc); font-weight: 700; text-align: right; }
        .apo .link { align-self: center; margin-top: 10px; font-size: 18px; overflow-wrap: anywhere; }
        .cases__more { text-align: center; margin-top: 40px; }

        /* guarantee: a certificate with a seal */
        .cert { max-width: 980px; margin: 0 auto; text-align: center; padding: clamp(40px, 5vw, 72px) clamp(28px, 5vw, 80px); }
        .cert__big { font: 400 clamp(96px, 13vw, 190px)/.9 var(--display); color: var(--wine); margin: 10px 0 6px; }
        .cert .sec__title { margin-top: 6px; }
        .cert__body { max-width: 58ch; margin: 18px auto 26px; }
        .seal { position: absolute; right: clamp(16px, 4vw, 56px); bottom: clamp(16px, 4vw, 48px); width: 118px; height: 118px; display: grid; place-items: center; text-align: center; border-radius: 50%; background: radial-gradient(circle at 35% 30%, #B8343E, var(--wine) 60%, #3E0D12); color: var(--paper); font: 400 13px/1.1 var(--western); box-shadow: 0 6px 12px rgba(0,0,0,.4), inset 0 0 0 6px rgba(255,255,255,.08); transform: rotate(-12deg); }
        .seal::before { content: ""; position: absolute; inset: 9px; border: 1px dashed rgba(241,230,204,.6); border-radius: 50%; }

        /* close */
        .close { max-width: 1000px; margin: 0 auto; text-align: center; }
        .close__title { font: 400 clamp(40px, 5.2vw, 76px)/1.02 var(--display); margin: 14px 0 10px; color: var(--paper); }
        .close__title em { display: block; font: italic 400 .7em/1.15 var(--text); color: var(--brass-l); }
        .close__sub { color: var(--paper); max-width: 56ch; margin: 0 auto 28px; }
        .ps { margin: clamp(44px, 7vh, 72px) auto 0; max-width: 760px; text-align: left; padding: 30px 36px; }
        .ps b { font: 400 30px/1 var(--display); color: var(--wine); margin-right: 8px; }

        /* footer */
        .foot { background: var(--ink); color: var(--paper); padding: 56px 0 64px; border-top: 3px double var(--brass); }
        .foot__cols { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 28px; }
        .foot__h { font: 700 13px/1.3 var(--sc); letter-spacing: .2em; text-transform: uppercase; color: var(--brass-l); margin-bottom: 12px; }
        .foot nav a { display: block; padding: 5px 0; text-decoration: none; font-size: 17px; }
        .foot nav a:hover { color: var(--brass-l); text-decoration: underline; }
        .foot .mark b { font-size: 30px; }
        .foot__legal { display: flex; flex-wrap: wrap; gap: 6px 24px; margin-top: 40px; padding-top: 16px; border-top: 1px solid rgba(184,145,62,.5); font: italic 400 14px/1.4 var(--text); color: rgba(241,230,204,.75); }

        @media (max-width: 1080px) {
            .placards { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .cartouches { grid-template-columns: minmax(0, 1fr); max-width: 620px; margin: 0 auto; }
            .cart { min-height: 0; }
        }
        @media (max-width: 899px) {
            .nav__links .link { display: none; }
            main > section.hero { padding: 28px 0 56px; }
            .mark b { font-size: 22px; }
            .bill { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .bill div:nth-child(3) { border-left: 0; }
            .bill div:nth-child(n+3) { border-top: 1px solid var(--ink); }
            .placards { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .placard--last { grid-column: 1 / -1; }
            .labels { grid-template-columns: minmax(0, 1fr); }
            .seal { position: relative; right: auto; bottom: auto; margin: 26px auto 0; }
            .foot__cols { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 520px) {
            .mark small { display: none; }
            .poster__top span:last-child { display: none; }
            .hero__actions .btn, .close .btn, .cert .btn { width: 100%; }
            .placards { grid-template-columns: minmax(0, 1fr); }
            .apo { padding: 40px 22px 26px; }
            .ps { padding: 28px 24px; }
            .corner { width: 34px; height: 34px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .js [data-enter] .poster { opacity: 1; }
        }
    </style>
    <script>document.documentElement.classList.add('js');</script>
</head>
<body>
<a class="skip" href="#contenuto">Vai al contenuto</a>

@php
    $corner = '<svg viewBox="0 0 46 46" aria-hidden="true"><path d="M4 42V14C4 8 8 4 14 4h28M10 36V18c0-5 3-8 8-8h18M4 4c8 0 12 4 12 12 0-8 4-12 12-12M16 16c3 0 5 2 5 5"/></svg>';
    $frame = '<span class="corner corner--tl">'.$corner.'</span><span class="corner corner--tr">'.$corner.'</span><span class="corner corner--bl">'.$corner.'</span><span class="corner corner--br">'.$corner.'</span>';
    $orn = '<svg viewBox="0 0 40 16" aria-hidden="true"><path d="M20 2c3 4 7 6 11 6-4 0-8 2-11 6-3-4-7-6-11-6 4 0 8-2 11-6zM2 8a2 2 0 1 0 4 0 2 2 0 1 0-4 0M34 8a2 2 0 1 0 4 0 2 2 0 1 0-4 0"/></svg>';
@endphp

<header class="nav">
    <div class="wrap nav__bar">
        <a class="mark" href="{{ route('home') }}" aria-label="Produce a Value, home"><b>Produce a Value</b><small>agenzia di performance marketing</small></a>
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
        <div class="wrap">
            <div class="poster sheet">
                {!! $frame !!}
                <div class="poster__top"><span>Performance marketing</span><span>E-commerce · Lead generation</span></div>
                <p class="poster__kicker">Agenzia di performance marketing per e-commerce e lead generation.</p>
                <h1 class="hero__title">
                    <span class="a">+25% di ROAS</span>
                    <span class="b">in 90 giorni.</span>
                    <span class="c">O ti ridiamo la fee.</span>
                </h1>
                <p class="hero__sub">Gestiamo Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è salito almeno del 25%, rimborsiamo tutto il costo agenzia. Scritto nel contratto.</p>
                <div class="hero__actions">
                    <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito</a>
                    <a class="link" href="{{ route('risultati') }}">Guarda i risultati</a>
                </div>
                <dl class="bill" aria-label="Risultati Concord Supply, primi 6 mesi">
                    <div><dd>$870.740</dd><dt>revenue in 6 mesi</dt></div>
                    <div><dd>37</dd><dt>ROAS globale</dt></div>
                    <div><dd>55%</dd><dt>utile netto ante imposte</dt></div>
                    <div><dd>$1,7 mln</dd><dt>previsione primo anno</dt></div>
                </dl>
                <p class="poster__foot">Concord Supply, primi 6 mesi · brand reale · numeri pubblicabili · nessun NDA</p>
            </div>
        </div>
    </section>

    <section class="sec--pain">
        <div class="wrap">
            <header class="sec__head">
                <div class="rule">{!! $orn !!}</div>
                <p class="label" style="margin-top:14px">Capitolo primo · Il problema</p>
                <h2 class="sec__title">Il tuo budget pubblicitario sta pagando <em>gli errori di qualcun altro.</em></h2>
            </header>
            <ol class="placards">
                @php
                    $pains = [
                        'Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.',
                        'Le creatività girano da mesi. Il CPM sale, il CTR scende, e la risposta è sempre «alziamo il budget».',
                        'Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.',
                        'Ogni tentativo di scalare finisce con il costo per acquisto raddoppiato.',
                    ];
                @endphp
                @foreach ($pains as $i => $p)
                    <li class="placard"><span class="placard__n">{{ chr(65 + $i) }}</span><span aria-hidden="true">❧</span><p>{{ $p }}</p></li>
                @endforeach
                <li class="placard placard--last"><span class="placard__n">E</span><span aria-hidden="true">❧</span><p>Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi. <strong>Questo è il punto che abbiamo eliminato.</strong></p></li>
            </ol>
        </div>
    </section>

    <section class="sec--paths">
        <div class="wrap">
            <header class="sec__head">
                <div class="rule">{!! $orn !!}</div>
                <p class="label" style="margin-top:14px">Capitolo secondo · Servizi</p>
                <h2 class="sec__title">Scegli il tuo caso. <em>Ognuno ha la sua garanzia.</em></h2>
            </header>
            <ul class="cartouches">
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'marketing')
                    <li>
                        <a class="cart" href="{{ route('servizi.show', $slug) }}">
                            <span class="cart__for">{{ $s['nav'] }}</span>
                            <span class="cart__title">{{ strip_tags($s['title']) }}</span>
                            <span class="cart__note">{{ $s['nav_note'] }}</span>
                            <span class="cart__go">Vedi il servizio</span>
                        </a>
                    </li>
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
            <header class="sec__head">
                <div class="rule">{!! $orn !!}</div>
                <p class="label" style="margin-top:14px">Capitolo terzo · Risultati</p>
                <h2 class="sec__title">Risultati con nome, cognome e sito.</h2>
                <p style="margin:14px auto 0; max-width:50ch; font-style:italic">Niente «+300%» senza contesto: brand, periodo, cifra. Apri i siti e controlla.</p>
            </header>
            <div class="labels">
                @foreach (array_values($cases) as $n => $case)
                    <article class="apo">
                        <p class="apo__no">Preparato N° {{ $roman[$n] }}</p>
                        <h3 class="apo__name">{{ $case['name'] }}</h3>
                        <p class="apo__svc">{{ $case['service'] }}</p>
                        <p class="apo__what">{{ $case['what'] }}</p>
                        <p><span class="apo__value">{{ $case['headline']['value'] }}</span><span class="apo__label">{{ $case['headline']['label'] }}</span></p>
                        <dl class="apo__rows">
                            @foreach (array_slice($case['rows'], 0, 3) as [$k, $v])
                                <div><dt>{{ $k }}</dt><dd>{{ $v }}</dd></div>
                            @endforeach
                        </dl>
                        <a class="link" href="{{ $case['url'] }}" target="_blank" rel="noopener">{{ $case['domain'] }} ↗</a>
                    </article>
                @endforeach
            </div>
            <p class="cases__more"><a class="btn" href="{{ route('risultati') }}">Leggi i casi completi</a></p>
        </div>
    </section>

    <section class="sec--guarantee">
        <div class="wrap">
            <div class="cert sheet">
                {!! $frame !!}
                <p class="label">Capitolo quarto · Garanzia</p>
                <p class="cert__big" aria-hidden="true">+25%</p>
                <div class="rule">{!! $orn !!}</div>
                <h2 class="sec__title">Se non portiamo il +25%, <em>la fee te la ridiamo.</em></h2>
                <p class="cert__body">Per gli e-commerce, rimborso totale dopo 90 giorni. Per la lead generation, lavoriamo gratis finché non ci arriviamo. Le condizioni le trovi scritte prima di firmare, non dopo.</p>
                <a class="btn" href="{{ route('garanzia') }}">Leggi la garanzia</a>
                <div class="seal" aria-hidden="true">Scritto<br>nel<br>contratto</div>
            </div>
        </div>
    </section>

    <section class="sec--close">
        <div class="wrap close">
            <div class="rule">{!! $orn !!}</div>
            <p class="label" style="margin-top:14px; color:var(--brass-l)">Audit gratuito · valore 340 €</p>
            <h2 class="close__title">Almeno 10 errori nel tuo account. <em>Trovati prima della call, gratis.</em></h2>
            <p class="close__sub">Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget. Valore 340 €, per te zero.</p>
            <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito</a>
            <p class="ps sheet"><b>P.S.</b> Riassunto per chi è arrivato qui scorrendo: ti mostriamo almeno 10 errori gratis. Se poi lavoriamo insieme e il ROAS non sale del 25% in 90 giorni, la fee te la ridiamo. L’unico modo per perderci è continuare a pagare chi non garantisce niente.</p>
        </div>
    </section>

</main>

<footer class="foot">
    <div class="wrap">
        <div class="foot__cols">
            <div><a class="mark" href="{{ route('home') }}"><b>Produce a Value</b><small>agenzia di performance marketing</small></a></div>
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
