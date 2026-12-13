{{--
    Variante estetica: CONCEPTUAL SKETCH.
    Stessi contenuti della home (config/pav.php), solo lo stile cambia.
    La pagina come schizzo di progetto su carta millimetrata: linee a matita tremolanti
    (filtro SVG feTurbulence), riquadri wireframe con la X, quote e misure, annotazioni
    a mano in blu e rosso, l'arancio #FF3D00 come evidenziatore. Niente foto.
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
    <title>Conceptual Sketch — Produce a Value</title>
    <meta name="theme-color" content="#F7F6F1">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Architects+Daughter&family=Kalam:wght@400;700&family=Gochi+Hand&display=swap">
    <style>
        html, body { overflow-x: clip; }
        :root {
            --paper: #F7F6F1;
            --grid: rgba(70, 110, 160, .10);
            --grid-b: rgba(70, 110, 160, .20);
            --pencil: #3A3A3A;
            --soft: #6A6A6A;
            --blue: #1F4FB8;
            --red: #D6332A;
            --hl: #FF3D00;
            --pad: clamp(18px, 4vw, 56px);
            --max: 1240px;
            --sketch: "Architects Daughter", "Kalam", cursive;
            --hand: "Gochi Hand", "Kalam", cursive;
            --text: "Kalam", cursive;
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body {
            margin: 0; color: var(--pencil); font: 400 18px/1.55 var(--text); -webkit-font-smoothing: antialiased; overflow-x: hidden;
            background-color: var(--paper);
            background-image:
                linear-gradient(var(--grid-b) 1px, transparent 1px),
                linear-gradient(90deg, var(--grid-b) 1px, transparent 1px),
                linear-gradient(var(--grid) 1px, transparent 1px),
                linear-gradient(90deg, var(--grid) 1px, transparent 1px);
            background-size: 100px 100px, 100px 100px, 20px 20px, 20px 20px;
        }
        a { color: inherit; }
        h1, h2, h3, p, ol, ul, dl, dd { margin: 0; padding: 0; }
        ol, ul { list-style: none; }
        :focus-visible { outline: 2px dashed var(--blue); outline-offset: 4px; }
        .skip { position: absolute; left: var(--pad); top: -60px; background: var(--pencil); color: #fff; padding: 10px 14px; z-index: 100; }
        .skip:focus { top: 12px; }
        .wrap { width: 100%; max-width: calc(var(--max) + var(--pad) * 2); margin: 0 auto; padding: 0 var(--pad); }

        /* pencil boxes: a doubled, wobbly stroke */
        .box { position: relative; padding: clamp(20px, 2.4vw, 34px); }
        .box::before, .box::after { content: ""; position: absolute; inset: 0; border: 2px solid var(--pencil); border-radius: 3px 6px 4px 7px / 6px 3px 7px 4px; filter: url(#wobble); pointer-events: none; }
        .box::after { inset: 3px -2px -3px 2px; border-width: 1px; opacity: .45; border-radius: 6px 3px 7px 4px / 3px 7px 4px 6px; }
        .ph { position: relative; min-height: 120px; }
        .ph svg { position: absolute; inset: 0; width: 100%; height: 100%; }
        .ph line, .ph rect { stroke: var(--soft); stroke-width: 1.5; fill: none; filter: url(#wobble); }
        .note { font: 400 21px/1.15 var(--hand); color: var(--blue); }
        .note--red { color: var(--red); }
        .arrow path { fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; filter: url(#wobble); }
        .tag { display: inline-block; font: 400 15px/1 var(--sketch); letter-spacing: .08em; text-transform: uppercase; color: var(--soft); border-bottom: 1.5px dashed var(--soft); padding-bottom: 4px; }
        .dim { display: flex; align-items: center; gap: 8px; font: 400 14px/1 var(--sketch); color: var(--red); }
        .dim::before, .dim::after { content: ""; flex: 1; height: 0; border-top: 1px solid var(--red); }
        .dim span { white-space: nowrap; }
        .mark-hl { background: linear-gradient(100deg, transparent 2%, rgba(255,61,0,.38) 4%, rgba(255,61,0,.32) 94%, transparent 97%) 0 60% / 100% 62% no-repeat; padding: 0 .1em; }

        /* buttons and links */
        .btn { position: relative; display: inline-flex; align-items: center; gap: 12px; min-height: 56px; padding: 0 26px; color: var(--pencil); text-decoration: none; font: 400 21px/1 var(--sketch); background: rgba(255,61,0,.85); color: #fff; transition: transform .2s; }
        .btn::before { content: ""; position: absolute; inset: -3px; border: 2px solid var(--pencil); border-radius: 4px 8px 5px 9px / 8px 4px 9px 5px; filter: url(#wobble); }
        .btn:hover { transform: translate(-2px, -2px) rotate(-.6deg); }
        .btn:active { transform: translate(1px, 1px); }
        .btn--ghost { background: transparent; color: var(--pencil); }
        .link { display: inline-flex; align-items: center; gap: 8px; min-height: 44px; font: 400 22px/1 var(--hand); color: var(--blue); text-decoration: none; background: linear-gradient(currentColor, currentColor) 0 calc(100% - 8px) / 100% 1.5px no-repeat; transition: background-size .3s; }
        .link:hover { background-size: 30% 1.5px; }

        /* nav */
        .nav { position: sticky; top: 0; z-index: 50; background: rgba(247,246,241,.94); border-bottom: 2px solid var(--pencil); }
        .nav__bar { display: flex; align-items: center; justify-content: space-between; height: 72px; gap: 16px; }
        .mark { display: inline-flex; align-items: center; gap: 12px; text-decoration: none; font: 400 22px/1 var(--sketch); }
        .mark b { display: grid; place-items: center; width: 42px; height: 42px; font: 400 14px/1 var(--sketch); position: relative; }
        .mark b::before { content: ""; position: absolute; inset: 0; border: 2px solid var(--pencil); border-radius: 50% 46% 52% 48%; filter: url(#wobble); }
        .nav__links { display: flex; align-items: center; gap: 30px; }
        .nav__links .link { color: var(--pencil); font: 400 19px/1 var(--sketch); background-size: 0 1.5px; }
        .nav__links .link:hover { background-size: 100% 1.5px; }
        .nav .btn { min-height: 46px; font-size: 17px; padding: 0 18px; }

        /* sections */
        main > section { position: relative; padding: clamp(80px, 12vh, 130px) 0; border-top: 1.5px dashed rgba(58,58,58,.35); }
        main > section.hero { border-top: 0; }
        @media (min-width: 900px) and (min-height: 700px) {
            main > section { min-height: 100svh; display: flex; align-items: center; }
            main > section.hero { min-height: calc(100svh - 72px); padding: clamp(28px, 4vh, 48px) 0; }
        }
        .sec-n { position: absolute; top: 96px; right: var(--pad); font: 400 15px/1 var(--sketch); color: var(--red); border: 1.5px solid var(--red); border-radius: 50%; width: 46px; height: 46px; display: grid; place-items: center; }
        .sec__title { font: 400 clamp(36px, 4.2vw, 60px)/1.1 var(--sketch); max-width: 20ch; margin-top: 16px; }
        .sec__title span { color: var(--soft); }

        /* hero */
        .hero__grid { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr); gap: clamp(32px, 5vw, 72px); align-items: center; }
        .hero__title { font: 400 clamp(44px, min(5.4vw, 8.6vh), 80px)/1.05 var(--sketch); margin: 18px 0 18px; }
        .hero__title em { font-style: normal; display: block; color: var(--blue); font-family: var(--hand); font-size: 1.04em; }
        .hero__sub { max-width: 48ch; font-size: clamp(17px, 1.3vw, 19px); }
        .hero__actions { display: flex; flex-wrap: wrap; align-items: center; gap: 20px 32px; margin-top: 28px; }
        .hero__dim { margin-top: 26px; max-width: 520px; }
        .board { position: relative; }
        .board .box { background: rgba(255,255,255,.55); }
        .board__head { display: flex; justify-content: space-between; font: 400 15px/1.2 var(--sketch); text-transform: uppercase; letter-spacing: .06em; color: var(--soft); padding-bottom: 12px; border-bottom: 1.5px dashed var(--soft); }
        .board__num { display: block; font: 700 clamp(42px, 4.4vw, 66px)/1 var(--text); margin-top: 14px; }
        .board__unit { font: 400 22px/1 var(--hand); color: var(--blue); }
        .board dl { margin-top: 12px; }
        .board dl div { display: flex; justify-content: space-between; gap: 10px; padding: 7px 0; border-top: 1px solid rgba(58,58,58,.18); font-size: 16px; }
        .board dd { font-weight: 700; }
        .board__foot { margin-top: 10px; font: 400 14px/1.3 var(--sketch); color: var(--soft); }
        .board .note { position: absolute; }
        .board .n1 { top: -54px; left: 10px; transform: rotate(-4deg); }
        .board .n1 svg { width: 46px; height: 40px; vertical-align: top; }
        .board .n2 { bottom: -46px; right: 0; transform: rotate(3deg); }
        .board .ph { position: absolute; right: -26px; top: -30px; width: 70px; height: 70px; min-height: 0; background: var(--paper); }

        /* entrance, once: the sketch draws itself */
        .js [data-enter] .hero__grid > * { opacity: 0; }
        .js .is-in[data-enter] .hero__grid > * { animation: sketch-in .9s ease both; }
        .js .is-in[data-enter] .hero__grid > *:nth-child(2) { animation-delay: .2s; }
        @keyframes sketch-in { from { opacity: 0; filter: blur(3px) grayscale(1); transform: translateY(10px); } to { opacity: 1; filter: none; transform: none; } }

        /* pain */
        .pain { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.4fr); gap: clamp(32px, 5vw, 72px); align-items: start; }
        .pain__side .note { margin-top: 26px; display: block; max-width: 22ch; }
        .pain__list { display: grid; gap: 16px; }
        .pain__list li { display: grid; grid-template-columns: 48px minmax(0, 1fr); gap: 16px; align-items: start; }
        .pain__n { display: grid; place-items: center; width: 44px; height: 44px; font: 400 20px/1 var(--sketch); position: relative; }
        .pain__n::before { content: ""; position: absolute; inset: 0; border: 2px solid var(--pencil); border-radius: 48% 52% 46% 54%; filter: url(#wobble); }
        .pain__list p { padding-top: 6px; font-size: 18px; }
        .pain__list li.last .pain__n { color: #fff; }
        .pain__list li.last .pain__n::after { content: ""; position: absolute; inset: 4px; background: var(--hl); border-radius: 50%; z-index: -1; }
        .pain__list li.last strong { font-weight: 700; }

        /* paths */
        .paths { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 32px; margin-top: 48px; }
        .path { display: flex; flex-direction: column; min-height: 320px; text-decoration: none; transition: transform .2s; }
        .path:hover { transform: translateY(-4px) rotate(-.4deg); }
        .path .ph { min-height: 90px; margin-bottom: 18px; }
        .path__for { font: 400 15px/1 var(--sketch); text-transform: uppercase; letter-spacing: .08em; color: var(--red); }
        .path__title { font: 400 clamp(22px, 2vw, 28px)/1.2 var(--sketch); margin-top: 12px; }
        .path__note { font: 400 20px/1.1 var(--hand); color: var(--blue); margin-top: 10px; }
        .path__go { margin-top: auto; padding-top: 16px; display: flex; align-items: center; gap: 8px; font: 400 18px/1 var(--sketch); }
        .path__go svg { width: 40px; height: 20px; }
        .dev { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px 28px; margin-top: 32px; text-decoration: none; }
        .dev__v { flex: 1; min-width: 240px; font-size: 19px; }

        /* cases */
        .cases { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 40px; margin-top: 48px; }
        .case { display: flex; flex-direction: column; overflow-wrap: anywhere; }
        .case__head { display: flex; justify-content: space-between; align-items: baseline; gap: 12px; }
        .case__name { font: 400 26px/1.1 var(--sketch); }
        .case__svc { font: 400 18px/1.1 var(--hand); color: var(--red); text-align: right; }
        .case__what { color: var(--soft); margin-top: 6px; font-size: 16px; }
        .case__value { display: inline-block; font: 700 clamp(42px, 4.4vw, 64px)/1 var(--text); margin-top: 16px; }
        .case__label { display: block; font: 400 20px/1.15 var(--hand); color: var(--blue); margin-top: 8px; }
        .case__rows { margin-top: 14px; }
        .case__rows div { display: flex; justify-content: space-between; gap: 12px; padding: 6px 0; border-top: 1px solid rgba(58,58,58,.18); font-size: 16px; }
        .case__rows dd { font-weight: 700; text-align: right; }
        .case .link { margin-top: 8px; align-self: flex-start; font-size: 20px; }

        /* guarantee */
        .guar { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.2fr); gap: clamp(32px, 5vw, 72px); align-items: center; }
        .guar__fig { position: relative; text-align: center; }
        .guar__fig .big { display: inline-block; font: 700 clamp(110px, 14vw, 210px)/1 var(--text); color: var(--hl); position: relative; }
        .guar__fig .big svg { position: absolute; inset: -12% -14%; width: 128%; height: 124%; }
        .guar__fig .big path { fill: none; stroke: var(--pencil); stroke-width: 2.4; stroke-linecap: round; filter: url(#wobble); }
        .guar__fig .note { display: block; margin-top: 14px; }
        .guar__body { margin: 20px 0 26px; max-width: 48ch; }

        /* close */
        .close { text-align: center; display: flex; flex-direction: column; align-items: center; }
        .close__title { font: 400 clamp(40px, 5vw, 72px)/1.08 var(--sketch); max-width: 16ch; margin: 16px 0 18px; }
        .close__title span { display: block; color: var(--blue); font-family: var(--hand); }
        .close__sub { max-width: 50ch; margin-bottom: 30px; }
        .ps { margin-top: 56px; max-width: 680px; text-align: left; }
        .ps b { font: 400 26px/1 var(--hand); color: var(--red); margin-right: 8px; }

        /* footer */
        .foot { border-top: 2px solid var(--pencil); padding: 48px 0 64px; font-size: 16px; }
        .foot__cols { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 28px; }
        .foot__h { font: 400 16px/1 var(--sketch); text-transform: uppercase; letter-spacing: .08em; color: var(--red); margin-bottom: 10px; }
        .foot nav a { display: block; padding: 5px 0; text-decoration: none; }
        .foot nav a:hover { color: var(--blue); text-decoration: underline; }
        .foot__legal { display: flex; flex-wrap: wrap; gap: 6px 22px; margin-top: 32px; padding-top: 14px; border-top: 1.5px dashed rgba(58,58,58,.35); font-size: 14px; color: var(--soft); }

        @media (max-width: 1080px) {
            .paths { grid-template-columns: minmax(0, 1fr); }
            .path { min-height: 0; }
            .path .ph { display: none; }
        }
        @media (max-width: 899px) {
            .nav__links .link { display: none; }
            .hero__grid, .pain, .guar, .cases { grid-template-columns: minmax(0, 1fr); }
            .board { margin: 64px 4px 54px; }
            .board .ph { display: none; }
            .foot__cols { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .sec-n { top: 24px; }
        }
        @media (max-width: 520px) {
            .mark span { display: none; }
            .hero__actions .btn, .close .btn { width: 100%; justify-content: center; }
            .case__head { flex-direction: column; }
            .case__svc { text-align: left; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .js [data-enter] .hero__grid > * { opacity: 1; }
        }
    </style>
    <script>document.documentElement.classList.add('js');</script>
</head>
<body>
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <filter id="wobble"><feTurbulence type="fractalNoise" baseFrequency=".035" numOctaves="2" seed="4"/><feDisplacementMap in="SourceGraphic" scale="3.2"/></filter>
</svg>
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
        <div class="wrap hero__grid">
            <div>
                <p class="tag">Performance marketing per e-commerce e lead generation</p>
                <h1 class="hero__title"><span class="mark-hl">+25% di ROAS</span> in 90&nbsp;giorni. <em>O ti ridiamo la fee.</em></h1>
                <p class="hero__sub">Gestiamo Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è salito almeno del 25%, rimborsiamo tutto il costo agenzia. Scritto nel contratto.</p>
                <div class="hero__actions">
                    <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito</a>
                    <a class="link" href="{{ route('risultati') }}">Guarda i risultati</a>
                </div>
                <p class="dim hero__dim" aria-hidden="true"><span>90 giorni</span></p>
            </div>

            <div class="board">
                <p class="note n1" aria-hidden="true">dati reali! <svg class="arrow" viewBox="0 0 46 40"><path d="M4 6c12 0 26 8 32 26M36 32l1-11M36 32l-10-4"/></svg></p>
                <div class="ph" aria-hidden="true"><svg viewBox="0 0 70 70" preserveAspectRatio="none"><rect x="2" y="2" width="66" height="66"/><line x1="2" y1="2" x2="68" y2="68"/><line x1="68" y1="2" x2="2" y2="68"/></svg></div>
                <aside class="box" aria-label="Risultati Concord Supply, primi 6 mesi">
                    <div class="board__head"><span>Concord Supply</span><span>Primi 6 mesi</span></div>
                    <p><span class="board__num"><span class="mark-hl">$870.740</span></span><span class="board__unit">di revenue</span></p>
                    <dl>
                        <div><dt>ROAS globale</dt><dd>37</dd></div>
                        <div><dt>Ordine medio</dt><dd>oltre $2.950</dd></div>
                        <div><dt>Utile netto ante imposte</dt><dd>55%</dd></div>
                        <div><dt>Previsione primo anno</dt><dd>$1,7 mln</dd></div>
                    </dl>
                    <p class="board__foot">Brand reale · numeri pubblicabili · nessun NDA</p>
                </aside>
                <p class="note note--red n2" aria-hidden="true">← nessun NDA</p>
            </div>
        </div>
    </section>

    <section class="sec--pain">
        <span class="sec-n" aria-hidden="true">01</span>
        <div class="wrap pain">
            <div class="pain__side">
                <p class="tag">Il problema</p>
                <h2 class="sec__title">Il tuo budget pubblicitario sta pagando <span>gli errori di qualcun altro.</span></h2>
                <p class="note note--red" aria-hidden="true">↳ questo è il punto da eliminare</p>
            </div>
            <ol class="pain__list box">
                <li><span class="pain__n">A</span><p>Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.</p></li>
                <li><span class="pain__n">B</span><p>Le creatività girano da mesi. Il CPM sale, il CTR scende, e la risposta è sempre «alziamo il budget».</p></li>
                <li><span class="pain__n">C</span><p>Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.</p></li>
                <li><span class="pain__n">D</span><p>Ogni tentativo di scalare finisce con il costo per acquisto raddoppiato.</p></li>
                <li class="last"><span class="pain__n">E</span><p>Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi. <strong class="mark-hl">Questo è il punto che abbiamo eliminato.</strong></p></li>
            </ol>
        </div>
    </section>

    <section class="sec--paths">
        <span class="sec-n" aria-hidden="true">02</span>
        <div class="wrap">
            <p class="tag">Servizi</p>
            <h2 class="sec__title">Scegli il tuo caso. <span>Ognuno ha la sua garanzia.</span></h2>
            <ul class="paths">
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'marketing')
                    <li>
                        <a class="path box" href="{{ route('servizi.show', $slug) }}">
                            <span class="ph" aria-hidden="true"><svg viewBox="0 0 300 90" preserveAspectRatio="none"><rect x="1" y="1" width="298" height="88"/><line x1="1" y1="1" x2="299" y2="89"/><line x1="299" y1="1" x2="1" y2="89"/></svg></span>
                            <span class="path__for">{{ $s['nav'] }}</span>
                            <span class="path__title">{{ strip_tags($s['title']) }}</span>
                            <span class="path__note">{{ $s['nav_note'] }}</span>
                            <span class="path__go">Vedi il servizio <svg class="arrow" viewBox="0 0 40 20" aria-hidden="true"><path d="M2 11c10-3 22-3 34-1M36 10l-7-6M36 10l-6 7"/></svg></span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <a class="dev box" href="{{ route('servizi') }}">
                <span class="path__for">Sviluppo su misura</span>
                <span class="dev__v">Funnel custom, ticketing per eventi, e-commerce Shopify o 100% custom.</span>
                <span class="link">Vedi tutti i servizi</span>
            </a>
        </div>
    </section>

    <section class="sec--cases">
        <span class="sec-n" aria-hidden="true">03</span>
        <div class="wrap">
            <p class="tag">Risultati</p>
            <h2 class="sec__title">Risultati con nome, cognome e sito.</h2>
            <p style="margin-top:14px; max-width:46ch">Niente «+300%» senza contesto: brand, periodo, cifra. Apri i siti e controlla.</p>
            <div class="cases">
                @foreach ($cases as $case)
                    <article class="case box">
                        <header class="case__head">
                            <h3 class="case__name">{{ $case['name'] }}</h3>
                            <span class="case__svc">{{ $case['service'] }}</span>
                        </header>
                        <p class="case__what">{{ $case['what'] }}</p>
                        <p><span class="case__value"><span class="mark-hl">{{ $case['headline']['value'] }}</span></span><span class="case__label">{{ $case['headline']['label'] }}</span></p>
                        <dl class="case__rows">
                            @foreach (array_slice($case['rows'], 0, 3) as [$k, $v])
                                <div><dt>{{ $k }}</dt><dd>{{ $v }}</dd></div>
                            @endforeach
                        </dl>
                        <a class="link" href="{{ $case['url'] }}" target="_blank" rel="noopener">{{ $case['domain'] }} ↗</a>
                    </article>
                @endforeach
            </div>
            <p style="margin-top:44px"><a class="btn btn--ghost" href="{{ route('risultati') }}">Leggi i casi completi</a></p>
        </div>
    </section>

    <section class="sec--guarantee">
        <span class="sec-n" aria-hidden="true">04</span>
        <div class="wrap guar">
            <div class="guar__fig" aria-hidden="true">
                <span class="big">+25%<svg viewBox="0 0 200 100" preserveAspectRatio="none"><path d="M28 14C80 0 176 6 192 44c12 32-56 54-114 50C22 90 4 66 10 42 16 20 60 6 116 8"/></svg></span>
                <span class="note">o la fee torna indietro</span>
            </div>
            <div class="box">
                <p class="tag">Garanzia</p>
                <h2 class="sec__title">Se non portiamo il +25%, la fee te la ridiamo.</h2>
                <p class="guar__body">Per gli e-commerce, rimborso totale dopo 90 giorni. Per la lead generation, lavoriamo gratis finché non ci arriviamo. Le condizioni le trovi scritte prima di firmare, non dopo.</p>
                <a class="btn btn--ghost" href="{{ route('garanzia') }}">Leggi la garanzia</a>
            </div>
        </div>
    </section>

    <section class="sec--close">
        <span class="sec-n" aria-hidden="true">05</span>
        <div class="wrap close">
            <p class="tag">Audit gratuito</p>
            <h2 class="close__title">Almeno 10 errori nel tuo account. <span>Trovati prima della call, gratis.</span></h2>
            <p class="close__sub">Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget. Valore 340 €, per te zero.</p>
            <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito</a>
            <p class="ps box"><b>P.S.</b> Riassunto per chi è arrivato qui scorrendo: ti mostriamo almeno 10 errori gratis. Se poi lavoriamo insieme e il ROAS non sale del 25% in 90 giorni, la fee te la ridiamo. L’unico modo per perderci è continuare a pagare chi non garantisce niente.</p>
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
