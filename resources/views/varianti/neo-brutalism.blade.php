{{--
    Variante estetica: NEO-BRUTALISM.
    Stessi contenuti della home (config/pav.php), solo lo stile cambia.
    Crema piatto, card in pastelli piatti (burro, menta, cielo, pesca, salmone), bordi neri 3px,
    ombre piene sfalsate senza sfocatura, angoli 14px, Space Grotesk + Archivo Black, arancio sui bottoni.
    Niente rotazioni, pattern o nastri: layout ordinato a card su griglia.
--}}
@php
    $services = config('pav.services');
    $cases = config('pav.cases');
    $pathColors = ['var(--butter)', 'var(--sky)', 'var(--mint)'];
    $caseColors = ['var(--peach)', 'var(--mint)', 'var(--butter)', 'var(--sky)'];
    $painColors = ['var(--butter)', 'var(--sky)', 'var(--mint)', 'var(--peach)'];
@endphp
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Neo-brutalism — Produce a Value</title>
    <meta name="theme-color" content="#FFF4E0">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Space+Grotesk:wght@400;500;700&display=swap">
    <style>
        :root {
            --bg: #FFF4E0;
            --ink: #111111;
            --white: #FFFFFF;
            --butter: #FFE58A;
            --mint: #A8EFCB;
            --sky: #A9D8FF;
            --peach: #FFC59E;
            --salmon: #FF9C8A;
            --orange: #FF3D00;
            --bd: 3px solid var(--ink);
            --r: 14px;
            --sh: 5px 5px 0 var(--ink);
            --pad: clamp(16px, 4vw, 56px);
            --max: 1280px;
            --display: "Archivo Black", "Arial Black", sans-serif;
            --text: "Space Grotesk", system-ui, sans-serif;
            --ease: cubic-bezier(.3, .7, .3, 1);
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body { margin: 0; background: var(--bg); color: var(--ink); font: 400 18px/1.5 var(--text); -webkit-font-smoothing: antialiased; }
        a { color: inherit; }
        h1, h2, h3, p, ol, ul, dl, dd { margin: 0; padding: 0; }
        ol, ul { list-style: none; }
        :focus-visible { outline: 3px solid var(--orange); outline-offset: 3px; }

        .skip { position: absolute; left: var(--pad); top: -60px; background: var(--ink); color: var(--white); padding: 10px 14px; border-radius: 8px; z-index: 100; }
        .skip:focus { top: 12px; }
        .wrap { width: 100%; max-width: calc(var(--max) + var(--pad) * 2); margin: 0 auto; padding: 0 var(--pad); }

        /* the shared surface: a card */
        .card { background: var(--white); border: var(--bd); border-radius: var(--r); box-shadow: var(--sh); }
        a.card, .lift { transition: transform .15s var(--ease), box-shadow .15s var(--ease); }
        a.card:hover, .lift:hover { transform: translate(3px, 3px); box-shadow: 2px 2px 0 var(--ink); }
        a.card:active, .lift:active { transform: translate(5px, 5px); box-shadow: 0 0 0 var(--ink); }

        .pill { display: inline-flex; align-items: center; gap: 8px; padding: 6px 14px; border: var(--bd); border-radius: 999px; background: var(--white); font: 700 14px/1.2 var(--text); }
        .pill svg { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 2.6; stroke-linecap: round; stroke-linejoin: round; }

        /* buttons */
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 10px; min-height: 56px; padding: 0 24px; background: var(--orange); color: var(--white); border: var(--bd); border-radius: 12px; box-shadow: var(--sh); font: 700 18px/1 var(--text); text-decoration: none; transition: transform .15s var(--ease), box-shadow .15s var(--ease); }
        .btn:hover { transform: translate(3px, 3px); box-shadow: 2px 2px 0 var(--ink); }
        .btn:active { transform: translate(5px, 5px); box-shadow: 0 0 0 var(--ink); }
        .btn svg { width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-width: 2.8; stroke-linecap: round; stroke-linejoin: round; }
        .btn--white { background: var(--white); color: var(--ink); }
        .btn--sm { min-height: 44px; padding: 0 16px; font-size: 15px; box-shadow: 3px 3px 0 var(--ink); }
        .btn--sm:hover { transform: translate(2px, 2px); box-shadow: 1px 1px 0 var(--ink); }

        /* nav */
        .nav { position: sticky; top: 0; z-index: 50; background: var(--bg); border-bottom: var(--bd); }
        .nav__bar { display: flex; align-items: center; justify-content: space-between; height: 72px; gap: 16px; }
        .mark { display: inline-flex; align-items: center; gap: 10px; text-decoration: none; font: 400 19px/1 var(--display); }
        .mark b { display: grid; place-items: center; width: 40px; height: 40px; background: var(--orange); color: var(--white); border: var(--bd); border-radius: 10px; box-shadow: 3px 3px 0 var(--ink); font: 400 14px/1 var(--display); }
        .nav__links { display: flex; align-items: center; gap: 6px; }
        .nav__links .item { display: inline-flex; align-items: center; min-height: 44px; padding: 0 14px; border: 3px solid transparent; border-radius: 10px; font-weight: 700; font-size: 16px; text-decoration: none; transition: background .15s, border-color .15s; }
        .nav__links .item:hover { background: var(--butter); border-color: var(--ink); }
        .nav .btn { margin-left: 10px; }

        /* sections */
        main > section { border-bottom: var(--bd); padding: clamp(72px, 11vh, 128px) 0; }
        @media (min-width: 900px) and (min-height: 700px) {
            main > section { min-height: 100svh; display: flex; align-items: center; }
            main > section.hero { min-height: calc(100svh - 72px); padding: clamp(32px, 5vh, 64px) 0; }
        }
        .sec__head { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: end; gap: 24px; margin-bottom: clamp(36px, 6vh, 64px); }
        .sec__title { font: 400 clamp(38px, 4.8vw, 72px)/1 var(--display); letter-spacing: -.02em; max-width: 18ch; margin-top: 20px; }
        .sec__title .hl { background: var(--butter); border: var(--bd); border-radius: 12px; padding: 0 .18em; box-decoration-break: clone; -webkit-box-decoration-break: clone; line-height: 1.25; }
        .sec__lead { font-size: clamp(17px, 1.4vw, 20px); max-width: 42ch; }

        /* hero */
        .hero__grid { display: grid; grid-template-columns: 1.25fr 1fr; gap: clamp(28px, 4vw, 56px); align-items: center; }
        .hero__title { font: 400 clamp(46px, 5.8vw, 92px)/.98 var(--display); letter-spacing: -.025em; margin: 22px 0 22px; }
        .hero__title .hl { display: inline-block; background: var(--orange); color: var(--white); border: var(--bd); border-radius: 14px; box-shadow: var(--sh); padding: .02em .16em .06em; margin-top: .14em; }
        .hero__sub { font-size: clamp(17px, 1.35vw, 20px); max-width: 48ch; }
        .hero__actions { display: flex; flex-wrap: wrap; align-items: center; gap: 18px; margin-top: 30px; }

        .receipt { padding: 0; overflow: hidden; background: var(--sky); }
        .receipt__head { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 16px 22px; border-bottom: var(--bd); background: var(--white); font-weight: 700; font-size: 15px; }
        .receipt__body { padding: 22px; }
        .receipt__num { display: block; font: 400 clamp(46px, 4.8vw, 76px)/1 var(--display); letter-spacing: -.02em; }
        .receipt__unit { display: block; font-weight: 700; margin-top: 6px; }
        .receipt__rows { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 20px; }
        .receipt__rows div { background: var(--white); border: var(--bd); border-radius: 10px; padding: 12px 14px; }
        .receipt__rows dt { font-size: 14px; font-weight: 500; }
        .receipt__rows dd { font: 400 22px/1.2 var(--display); margin-top: 4px; }
        .receipt__foot { padding: 12px 22px; border-top: var(--bd); background: var(--mint); font-weight: 700; font-size: 14px; display: flex; align-items: center; gap: 8px; }
        .receipt__foot svg { width: 18px; height: 18px; fill: none; stroke: currentColor; stroke-width: 2.8; stroke-linecap: round; stroke-linejoin: round; }

        /* entrance, once */
        .js [data-enter] .hero__copy, .js [data-enter] .receipt { opacity: 0; }
        .js .is-in[data-enter] .hero__copy { animation: up .6s var(--ease) both; }
        .js .is-in[data-enter] .receipt { animation: up .6s .12s var(--ease) both; }
        @keyframes up { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: none; } }

        /* pain */
        .pain { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
        .pain li { display: flex; gap: 16px; align-items: flex-start; padding: 22px; background: var(--c); }
        .pain__n { flex: none; display: grid; place-items: center; width: 48px; height: 48px; border: var(--bd); border-radius: 10px; background: var(--white); font: 400 22px/1 var(--display); }
        .pain p { font-size: clamp(16px, 1.3vw, 19px); }
        .pain li.pain__last { grid-column: 1 / -1; background: var(--ink); color: var(--white); box-shadow: 5px 5px 0 var(--orange); }
        .pain__last .pain__n { background: var(--orange); color: var(--white); border-color: var(--white); }
        .pain__last strong { background: var(--butter); color: var(--ink); padding: 0 6px; border-radius: 6px; }

        /* paths */
        .paths { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
        .path { display: flex; flex-direction: column; min-height: 300px; padding: 26px; background: var(--c); text-decoration: none; }
        .path__title { font: 400 clamp(24px, 2.2vw, 32px)/1.08 var(--display); margin-top: 22px; letter-spacing: -.01em; }
        .path__note { margin-top: 12px; font-weight: 500; }
        .path__go { margin-top: auto; padding-top: 24px; display: flex; justify-content: space-between; align-items: center; font-weight: 700; }
        .path__go span:last-child { display: grid; place-items: center; width: 48px; height: 48px; border: var(--bd); border-radius: 12px; background: var(--white); }
        .path__go svg { width: 22px; height: 22px; fill: none; stroke: currentColor; stroke-width: 2.8; stroke-linecap: round; stroke-linejoin: round; transition: transform .2s var(--ease); }
        .path:hover .path__go svg { transform: translateX(3px); }
        .dev { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px 28px; margin-top: 22px; padding: 20px 26px; background: var(--white); text-decoration: none; }
        .dev__v { font-weight: 500; font-size: clamp(17px, 1.4vw, 20px); flex: 1 1 360px; }
        .dev__go { font-weight: 700; display: inline-flex; align-items: center; gap: 8px; min-height: 44px; }
        .dev__go svg { width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-width: 2.8; stroke-linecap: round; stroke-linejoin: round; }

        /* cases */
        .cases { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; }
        .case { display: flex; flex-direction: column; overflow: hidden; padding: 0; }
        .case__top { padding: 22px 24px; background: var(--c); border-bottom: var(--bd); }
        .case__head { display: flex; justify-content: space-between; align-items: start; gap: 12px; }
        .case__name { font: 400 22px/1.1 var(--display); }
        .case__service { font-size: 12px; padding: 4px 10px; white-space: nowrap; }
        .case__what { margin-top: 8px; font-size: 15px; font-weight: 500; }
        .case__value { display: block; font: 400 clamp(44px, 4.4vw, 68px)/1 var(--display); letter-spacing: -.02em; margin-top: 18px; }
        .case__label { display: block; font-size: 15px; margin-top: 6px; max-width: 36ch; }
        .case__body { padding: 16px 24px 20px; display: flex; flex-direction: column; flex: 1; }
        .case__rows div { display: flex; justify-content: space-between; gap: 12px; padding: 9px 0; border-bottom: 2px dashed rgba(17,17,17,.25); font-size: 15px; }
        .case__rows dd { font-weight: 700; text-align: right; }
        .case__link { margin-top: auto; padding-top: 14px; display: inline-flex; align-items: center; gap: 8px; min-height: 44px; font-weight: 700; text-decoration: underline; text-decoration-thickness: 3px; text-underline-offset: 5px; text-decoration-color: var(--orange); align-self: flex-start; }
        .case__link:hover { text-decoration-color: var(--ink); }
        .cases__more { margin-top: 36px; }

        /* guarantee */
        .guar { display: grid; grid-template-columns: 1fr 1.2fr; gap: clamp(28px, 4vw, 56px); align-items: center; }
        .badge { display: grid; place-items: center; text-align: center; aspect-ratio: 1; width: min(100%, 420px); justify-self: center; background: var(--orange); color: var(--white); border: var(--bd); border-radius: 32px; box-shadow: 10px 10px 0 var(--ink); padding: 32px; }
        .badge__icon { width: 64px; height: 64px; margin: 0 auto 10px; fill: none; stroke: currentColor; stroke-width: 2.6; stroke-linecap: round; stroke-linejoin: round; }
        .badge__big { font: 400 clamp(80px, 9vw, 136px)/.9 var(--display); letter-spacing: -.03em; }
        .badge__small { font-weight: 700; font-size: 18px; margin-top: 10px; }
        .guar__box { padding: clamp(24px, 3vw, 40px); background: var(--mint); }
        .guar__title { font: 400 clamp(32px, 3.6vw, 54px)/1.02 var(--display); letter-spacing: -.02em; margin-top: 18px; }
        .guar__body { font-size: clamp(17px, 1.4vw, 20px); margin: 20px 0 28px; max-width: 46ch; }

        /* close */
        .close { display: flex; flex-direction: column; align-items: center; text-align: center; }
        .close__box { width: 100%; max-width: 1000px; padding: clamp(32px, 5vw, 64px); background: var(--butter); display: flex; flex-direction: column; align-items: center; }
        .close__title { font: 400 clamp(38px, 5vw, 76px)/1 var(--display); letter-spacing: -.02em; max-width: 16ch; margin: 20px 0; }
        .close__title span { display: block; color: var(--orange); }
        .close__sub { font-size: clamp(17px, 1.4vw, 20px); max-width: 48ch; margin-bottom: 32px; }
        .ps { width: 100%; max-width: 1000px; margin-top: 28px; padding: 22px 26px; text-align: left; font-size: 17px; display: flex; gap: 16px; align-items: flex-start; }
        .ps b { flex: none; background: var(--salmon); border: var(--bd); border-radius: 10px; padding: 4px 10px; font: 400 16px/1.3 var(--display); }

        /* footer */
        .foot { padding: 64px 0 112px; }
        .foot__box { padding: clamp(24px, 3vw, 40px); background: var(--ink); color: var(--white); border-radius: var(--r); box-shadow: 6px 6px 0 var(--orange); }
        .foot__cols { display: grid; grid-template-columns: 1.2fr 1fr 1fr 1fr; gap: 28px; }
        .foot .mark { color: var(--white); }
        .foot__h { font-weight: 700; color: var(--butter); margin-bottom: 10px; font-size: 15px; }
        .foot nav a { display: block; padding: 5px 0; text-decoration: none; font-size: 16px; }
        .foot nav a:hover { color: var(--mint); text-decoration: underline; }
        .foot__legal { display: flex; flex-wrap: wrap; gap: 8px 24px; margin-top: 40px; padding-top: 20px; border-top: 2px solid rgba(255,255,255,.25); font-size: 14px; color: rgba(255,255,255,.75); }

        @media (max-width: 1080px) {
            .paths { grid-template-columns: 1fr; }
            .path { min-height: 0; }
        }
        @media (max-width: 899px) {
            .nav__links .item { display: none; }
            .hero__grid, .guar { grid-template-columns: 1fr; }
            .pain, .cases { grid-template-columns: 1fr; }
            .foot__cols { grid-template-columns: 1fr 1fr; }
            .badge { width: min(78vw, 360px); }
        }
        @media (max-width: 520px) {
            .mark span { display: none; }
            .hero__actions .btn, .close .btn { width: 100%; }
            .receipt__rows { grid-template-columns: 1fr; }
            .case__head { flex-direction: column; }
            .ps { flex-direction: column; }
            .foot__cols { grid-template-columns: 1fr; }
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
            <a class="item" href="{{ route('servizi') }}">Servizi</a>
            <a class="item" href="{{ route('risultati') }}">Risultati</a>
            <a class="item" href="{{ route('garanzia') }}">Garanzia</a>
            <a class="btn btn--sm" href="{{ route('audit') }}">Audit gratuito</a>
        </nav>
    </div>
</header>

<main id="contenuto">

    <section class="hero" data-enter>
        <div class="wrap hero__grid">
            <div class="hero__copy">
                <p class="pill"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 17l6-6 4 4 8-8M15 7h6v6"/></svg>Performance marketing per e-commerce e lead generation</p>
                <h1 class="hero__title">+25% di ROAS in 90&nbsp;giorni. <span class="hl">O ti ridiamo la&nbsp;fee.</span></h1>
                <p class="hero__sub">Gestiamo Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è salito almeno del 25%, rimborsiamo tutto il costo agenzia. Scritto nel contratto.</p>
                <div class="hero__actions">
                    <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
                    <a class="btn btn--white" href="{{ route('risultati') }}">Guarda i risultati</a>
                </div>
            </div>

            <aside class="card receipt" aria-label="Risultati Concord Supply, primi 6 mesi">
                <div class="receipt__head"><span>Concord Supply</span><span class="pill">Primi 6 mesi</span></div>
                <div class="receipt__body">
                    <p><span class="receipt__num">$870.740</span><span class="receipt__unit">di revenue</span></p>
                    <dl class="receipt__rows">
                        <div><dt>ROAS globale</dt><dd>37</dd></div>
                        <div><dt>Ordine medio</dt><dd>oltre $2.950</dd></div>
                        <div><dt>Utile netto ante imposte</dt><dd>55%</dd></div>
                        <div><dt>Previsione primo anno</dt><dd>$1,7 mln</dd></div>
                    </dl>
                </div>
                <p class="receipt__foot"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg>Brand reale · numeri pubblicabili · nessun NDA</p>
            </aside>
        </div>
    </section>

    <section class="sec--pain">
        <div class="wrap">
            <header class="sec__head">
                <div>
                    <p class="pill">Il problema</p>
                    <h2 class="sec__title">Il tuo budget pubblicitario sta pagando <span class="hl">gli errori di qualcun altro.</span></h2>
                </div>
            </header>
            <ol class="pain">
                @foreach ([
                    ['A', 'Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.'],
                    ['B', 'Le creatività girano da mesi. Il CPM sale, il CTR scende, e la risposta è sempre «alziamo il budget».'],
                    ['C', 'Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.'],
                    ['D', 'Ogni tentativo di scalare finisce con il costo per acquisto raddoppiato.'],
                ] as $n => [$l, $t])
                    <li class="card" style="--c: {{ $painColors[$n] }}"><span class="pain__n">{{ $l }}</span><p>{{ $t }}</p></li>
                @endforeach
                <li class="card pain__last"><span class="pain__n">E</span><p>Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi. <strong>Questo è il punto che abbiamo eliminato.</strong></p></li>
            </ol>
        </div>
    </section>

    <section class="sec--paths">
        <div class="wrap">
            <header class="sec__head">
                <div>
                    <p class="pill">Servizi</p>
                    <h2 class="sec__title">Scegli il tuo caso. <span class="hl">Ognuno ha la sua garanzia.</span></h2>
                </div>
            </header>
            <ul class="paths">
                @php $i = 0; @endphp
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'marketing')
                    <li>
                        <a class="card path" style="--c: {{ $pathColors[$i % 3] }}" href="{{ route('servizi.show', $slug) }}">
                            <span><span class="pill">{{ $s['nav'] }}</span></span>
                            <span class="path__title">{{ strip_tags($s['title']) }}</span>
                            <span class="path__note">{{ $s['nav_note'] }}</span>
                            <span class="path__go"><span>Vedi il servizio</span><span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span></span>
                        </a>
                    </li>
                    @php $i++; @endphp
                @endforeach
            </ul>
            <a class="card dev" href="{{ route('servizi') }}">
                <span class="pill" style="background: var(--peach)">Sviluppo su misura</span>
                <span class="dev__v">Funnel custom, ticketing per eventi, e-commerce Shopify o 100% custom.</span>
                <span class="dev__go">Vedi tutti i servizi <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span>
            </a>
        </div>
    </section>

    <section class="sec--cases">
        <div class="wrap">
            <header class="sec__head">
                <div>
                    <p class="pill">Risultati</p>
                    <h2 class="sec__title">Risultati con nome, cognome <span class="hl">e sito.</span></h2>
                </div>
                <p class="sec__lead">Niente «+300%» senza contesto: brand, periodo, cifra. Apri i siti e controlla.</p>
            </header>
            <div class="cases">
                @foreach (array_values($cases) as $n => $case)
                    <article class="card case" style="--c: {{ $caseColors[$n % 4] }}">
                        <div class="case__top">
                            <header class="case__head">
                                <h3 class="case__name">{{ $case['name'] }}</h3>
                                <span class="pill case__service">{{ $case['service'] }}</span>
                            </header>
                            <p class="case__what">{{ $case['what'] }}</p>
                            <p><span class="case__value">{{ $case['headline']['value'] }}</span><span class="case__label">{{ $case['headline']['label'] }}</span></p>
                        </div>
                        <div class="case__body">
                            <dl class="case__rows">
                                @foreach (array_slice($case['rows'], 0, 3) as [$k, $v])
                                    <div><dt>{{ $k }}</dt><dd>{{ $v }}</dd></div>
                                @endforeach
                            </dl>
                            <a class="case__link" href="{{ $case['url'] }}" target="_blank" rel="noopener">{{ $case['domain'] }} ↗</a>
                        </div>
                    </article>
                @endforeach
            </div>
            <p class="cases__more"><a class="btn btn--white" href="{{ route('risultati') }}">Leggi i casi completi</a></p>
        </div>
    </section>

    <section class="sec--guarantee">
        <div class="wrap guar">
            <div class="badge" aria-hidden="true">
                <div>
                    <svg class="badge__icon" viewBox="0 0 24 24"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z"/><path d="M8.5 12l2.5 2.5 4.5-5"/></svg>
                    <p class="badge__big">+25%</p>
                    <p class="badge__small">Scritto nel contratto</p>
                </div>
            </div>
            <div class="card guar__box">
                <p class="pill">Garanzia</p>
                <h2 class="guar__title">Se non portiamo il +25%, la fee te la ridiamo.</h2>
                <p class="guar__body">Per gli e-commerce, rimborso totale dopo 90 giorni. Per la lead generation, lavoriamo gratis finché non ci arriviamo. Le condizioni le trovi scritte prima di firmare, non dopo.</p>
                <a class="btn btn--white" href="{{ route('garanzia') }}">Leggi la garanzia</a>
            </div>
        </div>
    </section>

    <section class="sec--close">
        <div class="wrap close">
            <div class="card close__box">
                <p class="pill">Audit gratuito · valore 340 €</p>
                <h2 class="close__title">Almeno 10 errori nel tuo account. <span>Trovati prima della call, gratis.</span></h2>
                <p class="close__sub">Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget. Valore 340 €, per te zero.</p>
                <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
            </div>
            <div class="card ps"><b>P.S.</b><p>Riassunto per chi è arrivato qui scorrendo: ti mostriamo almeno 10 errori gratis. Se poi lavoriamo insieme e il ROAS non sale del 25% in 90 giorni, la fee te la ridiamo. L’unico modo per perderci è continuare a pagare chi non garantisce niente.</p></div>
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
