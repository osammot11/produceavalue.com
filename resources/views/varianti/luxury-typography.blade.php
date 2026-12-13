{{--
    Variante estetica: LUXURY TYPOGRAPHY.
    Stessi contenuti della home (config/pav.php), solo lo stile cambia.
    Maison di lusso: nero profondo e avorio alternati, Bodoni Moda ad altissimo contrasto,
    Italiana per i numeri sottili, maiuscole a tracking ampio, filetti champagne, molto vuoto.
    L'arancio compare solo come un punto nel marchio. Niente foto.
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
    <title>Luxury Typography — Produce a Value</title>
    <meta name="theme-color" content="#0B0A09">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,400..700;1,6..96,400..600&family=Italiana&family=Jost:wght@300;400;500&display=swap">
    <style>
        :root {
            --black: #0B0A09;
            --ivory: #F4EFE6;
            --ivory-d: #E9E2D5;
            --gold: #C8A96A;
            --muted-d: #A59F94;
            --muted-l: #6E675C;
            --dot: #FF3D00;
            --pad: clamp(22px, 5vw, 88px);
            --max: 1280px;
            --serif: "Bodoni Moda", "Didot", Georgia, serif;
            --thin: "Italiana", "Bodoni Moda", serif;
            --sans: "Jost", "Futura", system-ui, sans-serif;
            --ease: cubic-bezier(.22, .61, .36, 1);
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body { margin: 0; background: var(--black); color: var(--ivory); font: 300 17px/1.7 var(--sans); -webkit-font-smoothing: antialiased; }
        a { color: inherit; }
        h1, h2, h3, p, ol, ul, dl, dd { margin: 0; padding: 0; }
        ol, ul { list-style: none; }
        :focus-visible { outline: 1px solid var(--gold); outline-offset: 5px; }
        .skip { position: absolute; left: var(--pad); top: -60px; background: var(--ivory); color: var(--black); padding: 10px 14px; z-index: 100; }
        .skip:focus { top: 12px; }
        .wrap { width: 100%; max-width: calc(var(--max) + var(--pad) * 2); margin: 0 auto; padding: 0 var(--pad); }

        .cap { font: 400 11px/1.6 var(--sans); letter-spacing: .42em; text-transform: uppercase; color: var(--gold); }
        .rule { display: block; width: 64px; height: 1px; background: var(--gold); }
        .light { background: var(--ivory); color: var(--black); }
        .light .cap { color: #8C7240; }

        /* buttons: thin outline, fills on hover */
        .btn { position: relative; display: inline-flex; align-items: center; justify-content: center; gap: 14px; min-height: 56px; padding: 0 36px; border: 1px solid currentColor; color: inherit; text-decoration: none; font: 400 12px/1 var(--sans); letter-spacing: .32em; text-transform: uppercase; overflow: hidden; isolation: isolate; transition: color .5s var(--ease); }
        .btn::before { content: ""; position: absolute; inset: 0; background: var(--ivory); transform: scaleX(0); transform-origin: right; transition: transform .5s var(--ease); z-index: -1; }
        .btn:hover { color: var(--black); }
        .btn:hover::before { transform: scaleX(1); transform-origin: left; }
        .btn:active { opacity: .85; }
        .light .btn::before { background: var(--black); }
        .light .btn:hover { color: var(--ivory); }
        .link { display: inline-flex; align-items: center; min-height: 44px; font: 400 12px/1 var(--sans); letter-spacing: .32em; text-transform: uppercase; text-decoration: none; background: linear-gradient(var(--gold), var(--gold)) 0 calc(100% - 12px) / 100% 1px no-repeat; transition: background-size .5s var(--ease); }
        .link:hover { background-size: 0 1px; background-position: 100% calc(100% - 12px); }

        /* nav */
        .nav { position: sticky; top: 0; z-index: 50; background: rgba(11,10,9,.9); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border-bottom: 1px solid rgba(200,169,106,.25); }
        .nav__bar { display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; height: 80px; }
        .nav__left { display: flex; gap: 36px; }
        .nav__left .link { background-size: 0 1px; }
        .nav__left .link:hover { background-size: 100% 1px; background-position: 0 calc(100% - 12px); }
        .mark { font: 500 20px/1 var(--serif); letter-spacing: .34em; text-transform: uppercase; text-decoration: none; text-align: center; }
        .mark i { display: inline-block; width: 5px; height: 5px; border-radius: 50%; background: var(--dot); margin-left: 2px; vertical-align: middle; }
        .nav .btn { justify-self: end; min-height: 44px; padding: 0 22px; font-size: 11px; }

        /* sections */
        main > section { padding: clamp(110px, 16vh, 190px) 0; }
        @media (min-width: 900px) and (min-height: 700px) {
            main > section { min-height: 100svh; display: flex; align-items: center; }
            main > section.hero { min-height: calc(100svh - 80px); padding: clamp(40px, 6vh, 72px) 0; }
        }
        .sec__head { text-align: center; display: flex; flex-direction: column; align-items: center; gap: 28px; margin-bottom: clamp(64px, 10vh, 112px); }
        .sec__title { font: 400 clamp(38px, 4.6vw, 70px)/1.08 var(--serif); letter-spacing: -.01em; max-width: 18ch; }
        .sec__title em { font-style: italic; color: var(--gold); }
        .light .sec__title em { color: #8C7240; }

        /* hero */
        .hero .wrap { display: flex; flex-direction: column; align-items: center; text-align: center; }
        .hero__title { font: 400 clamp(50px, min(6.2vw, 9.8vh), 104px)/.98 var(--serif); letter-spacing: -.02em; margin: 26px 0 22px; max-width: 14ch; }
        .hero__title em { display: block; font-style: italic; font-weight: 400; color: var(--gold); }
        .hero__sub { max-width: 52ch; color: var(--muted-d); font-size: clamp(16px, 1.2vw, 18px); }
        .hero__actions { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 24px 44px; margin-top: 30px; }
        .hero__facts { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); width: 100%; max-width: 1040px; margin-top: clamp(36px, 6vh, 64px); border-top: 1px solid rgba(200,169,106,.3); }
        .hero__facts div { padding: 24px 12px 0; }
        .hero__facts div + div { border-left: 1px solid rgba(200,169,106,.18); }
        .hero__facts dd { font: 400 clamp(30px, 2.8vw, 44px)/1 var(--thin); letter-spacing: .02em; }
        .hero__facts dt { margin-top: 10px; font: 400 10px/1.5 var(--sans); letter-spacing: .3em; text-transform: uppercase; color: var(--muted-d); }
        .hero__src { margin-top: 22px; font: 400 10px/1.5 var(--sans); letter-spacing: .3em; text-transform: uppercase; color: var(--muted-d); }

        /* entrance, once: a slow reveal */
        .js [data-enter] .wrap > * { opacity: 0; transform: translateY(18px); }
        .js .is-in[data-enter] .wrap > * { opacity: 1; transform: none; transition: opacity 1.6s var(--ease), transform 1.6s var(--ease); }
        .js .is-in[data-enter] .wrap > *:nth-child(2) { transition-delay: .18s; }
        .js .is-in[data-enter] .wrap > *:nth-child(3) { transition-delay: .36s; }
        .js .is-in[data-enter] .wrap > *:nth-child(4) { transition-delay: .54s; }
        .js .is-in[data-enter] .wrap > *:nth-child(5) { transition-delay: .72s; }
        .js .is-in[data-enter] .wrap > *:nth-child(6) { transition-delay: .9s; }

        /* pain */
        .pain { max-width: 980px; margin: 0 auto; }
        .pain li { display: grid; grid-template-columns: 90px minmax(0, 1fr); gap: 24px; align-items: baseline; padding: 28px 0; border-top: 1px solid rgba(11,10,9,.14); }
        .pain li:last-child { border-bottom: 1px solid rgba(11,10,9,.14); }
        .pain__n { font: 400 40px/1 var(--thin); color: #8C7240; }
        .pain p { font: 400 clamp(19px, 1.6vw, 24px)/1.45 var(--serif); }
        .pain strong { font-style: italic; font-weight: 400; color: #8C7240; }

        /* paths */
        .paths { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); border-top: 1px solid rgba(200,169,106,.3); }
        .path { display: flex; flex-direction: column; align-items: center; text-align: center; min-height: 380px; padding: 56px 32px 40px; text-decoration: none; transition: background .6s var(--ease); }
        li + li .path { border-left: 1px solid rgba(200,169,106,.18); }
        .path:hover { background: rgba(244,239,230,.04); }
        .path__n { font: 400 64px/1 var(--thin); color: var(--gold); }
        .path__for { margin-top: 24px; }
        .path__title { font: 400 clamp(22px, 2vw, 30px)/1.25 var(--serif); margin-top: 18px; max-width: 16ch; }
        .path__note { margin-top: 14px; color: var(--muted-d); font-size: 15px; }
        .path__go { margin-top: auto; padding-top: 28px; }
        .path__go .rule { transition: width .5s var(--ease); margin: 0 auto; }
        .path:hover .path__go .rule { width: 120px; }
        .dev { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 14px 40px; padding: 36px 0; border-top: 1px solid rgba(200,169,106,.3); border-bottom: 1px solid rgba(200,169,106,.3); text-decoration: none; text-align: center; }
        .dev__v { font: italic 400 clamp(18px, 1.6vw, 22px)/1.4 var(--serif); color: var(--muted-d); }

        /* cases */
        .cases { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0; border-top: 1px solid rgba(11,10,9,.14); }
        .case { display: flex; flex-direction: column; align-items: center; text-align: center; padding: clamp(40px, 5vw, 72px) clamp(20px, 3vw, 48px); border-bottom: 1px solid rgba(11,10,9,.14); overflow-wrap: anywhere; }
        .case:nth-child(odd) { border-right: 1px solid rgba(11,10,9,.14); }
        .case__name { font: 400 26px/1.2 var(--serif); margin-top: 18px; }
        .case__what { font: italic 400 16px/1.5 var(--serif); color: var(--muted-l); margin-top: 8px; max-width: 34ch; }
        .case__value { display: block; font: 400 clamp(54px, 5.6vw, 92px)/1 var(--thin); margin-top: 32px; letter-spacing: .01em; }
        .case__label { display: block; margin-top: 12px; color: var(--muted-l); font-size: 15px; max-width: 34ch; }
        .case__rows { width: 100%; max-width: 360px; margin-top: 28px; }
        .case__rows div { display: flex; justify-content: space-between; gap: 12px; padding: 9px 0; border-top: 1px solid rgba(11,10,9,.1); font-size: 14px; text-align: left; }
        .case__rows dt { color: var(--muted-l); }
        .case__rows dd { text-align: right; }
        .case .link { margin-top: 18px; letter-spacing: .2em; text-transform: none; font-size: 13px; }
        .cases__more { text-align: center; margin-top: 64px; }

        /* guarantee */
        .guar { display: flex; flex-direction: column; align-items: center; text-align: center; }
        .guar__num { font: 400 clamp(130px, 22vw, 340px)/.85 var(--thin); color: var(--gold); letter-spacing: -.01em; margin: 30px 0 40px; }
        .guar__title { font: italic 400 clamp(30px, 3.4vw, 50px)/1.15 var(--serif); max-width: 22ch; }
        .guar__body { max-width: 54ch; color: var(--muted-d); margin: 28px 0 40px; }

        /* close */
        .close { display: flex; flex-direction: column; align-items: center; text-align: center; }
        .close__title { font: 400 clamp(42px, 5.6vw, 86px)/1.04 var(--serif); max-width: 15ch; margin: 30px 0 28px; }
        .close__title em { display: block; font-style: italic; color: #8C7240; }
        .close__sub { max-width: 52ch; color: var(--muted-l); margin-bottom: 44px; }
        .ps { margin-top: clamp(72px, 10vh, 120px); max-width: 640px; padding-top: 32px; border-top: 1px solid rgba(11,10,9,.16); font: italic 400 18px/1.6 var(--serif); color: var(--muted-l); }
        .ps b { display: block; font: 400 11px/1 var(--sans); letter-spacing: .42em; color: #8C7240; margin-bottom: 14px; font-style: normal; }

        /* footer */
        .foot { padding: 88px 0 72px; border-top: 1px solid rgba(200,169,106,.25); }
        .foot__mark { text-align: center; margin-bottom: 64px; }
        .foot__mark .mark { font-size: clamp(28px, 4vw, 52px); }
        .foot__cols { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 32px; text-align: center; }
        .foot__h { margin-bottom: 18px; }
        .foot nav a { display: block; padding: 10px 0; text-decoration: none; color: var(--muted-d); font-size: 15px; transition: color .4s; }
        .foot nav a:hover { color: var(--ivory); }
        .foot__legal { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px 32px; margin-top: 72px; font: 400 10px/1.8 var(--sans); letter-spacing: .26em; text-transform: uppercase; color: var(--muted-d); align-items: center; }
        .foot__legal a { display: inline-flex; align-items: center; min-height: 44px; }

        @media (max-width: 899px) {
            .nav__bar { grid-template-columns: 1fr auto; }
            .nav__left { display: none; }
            .mark { text-align: left; font-size: 14px; letter-spacing: .18em; white-space: nowrap; display: inline-flex; align-items: center; min-height: 44px; }
            .hero__facts { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .hero__facts div:nth-child(3) { border-left: 0; }
            .hero__facts div { padding-bottom: 22px; }
            .paths, .cases { grid-template-columns: minmax(0, 1fr); }
            li + li .path { border-left: 0; border-top: 1px solid rgba(200,169,106,.18); }
            .path { min-height: 0; padding: 48px 12px 36px; }
            .case:nth-child(odd) { border-right: 0; }
            .foot__cols { grid-template-columns: minmax(0, 1fr); }
        }
        @media (max-width: 520px) {
            .nav .btn { padding: 0 14px; letter-spacing: .2em; }
            .hero__actions .btn, .close .btn { width: 100%; }
            .pain li { grid-template-columns: 52px minmax(0, 1fr); gap: 14px; }
            .pain__n { font-size: 30px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; }
            .js [data-enter] .wrap > * { opacity: 1; transform: none; }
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
        <a class="mark" href="{{ route('home') }}" aria-label="Produce a Value, home">Produce a Value<i aria-hidden="true"></i></a>
        <a class="btn" href="{{ route('audit') }}">Audit gratuito</a>
    </div>
</header>

<main id="contenuto">

    <section class="hero" data-enter>
        <div class="wrap">
            <p class="cap">Performance marketing per e-commerce e lead generation</p>
            <h1 class="hero__title">+25% di ROAS in 90&nbsp;giorni. <em>O ti ridiamo la fee.</em></h1>
            <p class="hero__sub">Gestiamo Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è salito almeno del 25%, rimborsiamo tutto il costo agenzia. Scritto nel contratto.</p>
            <div class="hero__actions">
                <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito</a>
                <a class="link" href="{{ route('risultati') }}">Guarda i risultati</a>
            </div>
            <dl class="hero__facts" aria-label="Risultati Concord Supply, primi 6 mesi">
                <div><dd>$870.740</dd><dt>Revenue in 6 mesi</dt></div>
                <div><dd>37</dd><dt>ROAS globale</dt></div>
                <div><dd>55%</dd><dt>Utile netto ante imposte</dt></div>
                <div><dd>$1,7 mln</dd><dt>Previsione primo anno</dt></div>
            </dl>
            <p class="hero__src">Concord Supply · primi 6 mesi · nessun NDA</p>
        </div>
    </section>

    <section class="sec--pain light">
        <div class="wrap">
            <header class="sec__head">
                <p class="cap">Il problema</p>
                <h2 class="sec__title">Il tuo budget pubblicitario sta pagando <em>gli errori di qualcun altro.</em></h2>
                <span class="rule" aria-hidden="true"></span>
            </header>
            <ol class="pain">
                <li><span class="pain__n">A</span><p>Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.</p></li>
                <li><span class="pain__n">B</span><p>Le creatività girano da mesi. Il CPM sale, il CTR scende, e la risposta è sempre «alziamo il budget».</p></li>
                <li><span class="pain__n">C</span><p>Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.</p></li>
                <li><span class="pain__n">D</span><p>Ogni tentativo di scalare finisce con il costo per acquisto raddoppiato.</p></li>
                <li><span class="pain__n">E</span><p>Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi. <strong>Questo è il punto che abbiamo eliminato.</strong></p></li>
            </ol>
        </div>
    </section>

    <section class="sec--paths">
        <div class="wrap">
            <header class="sec__head">
                <p class="cap">Servizi</p>
                <h2 class="sec__title">Scegli il tuo caso. <em>Ognuno ha la sua garanzia.</em></h2>
                <span class="rule" aria-hidden="true"></span>
            </header>
            <ul class="paths">
                @php $n = 1; @endphp
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'marketing')
                    <li>
                        <a class="path" href="{{ route('servizi.show', $slug) }}">
                            <span class="path__n" aria-hidden="true">{{ ['I', 'II', 'III'][$n - 1] ?? $n }}</span>
                            <span class="path__for cap">{{ $s['nav'] }}</span>
                            <span class="path__title">{{ strip_tags($s['title']) }}</span>
                            <span class="path__note">{{ $s['nav_note'] }}</span>
                            <span class="path__go"><span class="cap">Vedi il servizio</span><span class="rule" aria-hidden="true" style="margin-top:12px"></span></span>
                        </a>
                    </li>
                    @php $n++; @endphp
                @endforeach
            </ul>
            <a class="dev" href="{{ route('servizi') }}">
                <span class="cap">Sviluppo su misura</span>
                <span class="dev__v">Funnel custom, ticketing per eventi, e-commerce Shopify o 100% custom.</span>
                <span class="link">Vedi tutti i servizi</span>
            </a>
        </div>
    </section>

    <section class="sec--cases light">
        <div class="wrap">
            <header class="sec__head">
                <p class="cap">Risultati</p>
                <h2 class="sec__title">Risultati con nome, cognome <em>e sito.</em></h2>
                <p style="max-width:46ch; color:var(--muted-l)">Niente «+300%» senza contesto: brand, periodo, cifra. Apri i siti e controlla.</p>
            </header>
            <div class="cases">
                @foreach ($cases as $case)
                    <article class="case">
                        <p class="cap">{{ $case['service'] }}</p>
                        <h3 class="case__name">{{ $case['name'] }}</h3>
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
            <p class="cases__more"><a class="btn" href="{{ route('risultati') }}">Leggi i casi completi</a></p>
        </div>
    </section>

    <section class="sec--guarantee">
        <div class="wrap guar">
            <p class="cap">Garanzia</p>
            <p class="guar__num" aria-hidden="true">+25%</p>
            <h2 class="guar__title">Se non portiamo il +25%, la fee te la ridiamo.</h2>
            <p class="guar__body">Per gli e-commerce, rimborso totale dopo 90 giorni. Per la lead generation, lavoriamo gratis finché non ci arriviamo. Le condizioni le trovi scritte prima di firmare, non dopo.</p>
            <a class="btn" href="{{ route('garanzia') }}">Leggi la garanzia</a>
        </div>
    </section>

    <section class="sec--close light">
        <div class="wrap close">
            <p class="cap">Audit gratuito · valore 340 €</p>
            <h2 class="close__title">Almeno 10 errori nel tuo account. <em>Trovati prima della call, gratis.</em></h2>
            <p class="close__sub">Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget. Valore 340 €, per te zero.</p>
            <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito</a>
            <p class="ps"><b>P.S.</b>Riassunto per chi è arrivato qui scorrendo: ti mostriamo almeno 10 errori gratis. Se poi lavoriamo insieme e il ROAS non sale del 25% in 90 giorni, la fee te la ridiamo. L’unico modo per perderci è continuare a pagare chi non garantisce niente.</p>
        </div>
    </section>

</main>

<footer class="foot">
    <div class="wrap">
        <div class="foot__mark"><a class="mark" href="{{ route('home') }}">Produce a Value<i aria-hidden="true"></i></a></div>
        <div class="foot__cols">
            <nav aria-label="Marketing con garanzia">
                <p class="foot__h cap">Marketing con garanzia</p>
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'marketing')
                    <a href="{{ route('servizi.show', $slug) }}">{{ $s['nav'] }}</a>
                @endforeach
            </nav>
            <nav aria-label="Sviluppo su misura">
                <p class="foot__h cap">Sviluppo su misura</p>
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'sviluppo')
                    <a href="{{ route('servizi.show', $slug) }}">{{ $s['nav'] }}</a>
                @endforeach
            </nav>
            <nav aria-label="Agenzia">
                <p class="foot__h cap">Agenzia</p>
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
