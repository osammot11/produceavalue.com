{{--
    Variante estetica: WABI SABI.
    Stessi contenuti della home (config/pav.php), solo lo stile cambia.
    Imperfezione quieta: carta di riso con fibre (CSS), terre naturali (argilla, sabbia, carbone, muschio),
    cerchio ensō e pennellate in SVG, asimmetria, molto spazio, bordi irregolari.
    Shippori Mincho per i titoli, Zen Kaku Gothic New per il testo. L'arancio solo nel sigillo hanko.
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
    <title>Wabi Sabi — Produce a Value</title>
    <meta name="theme-color" content="#EFE9DE">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Shippori+Mincho:wght@400;500;600&family=Zen+Kaku+Gothic+New:wght@400;500;700&display=swap">
    <style>
        :root {
            --rice: #EFE9DE;
            --rice-2: #E6DED0;
            --sand: #D8CBB4;
            --clay: #A86F4C;
            --clay-d: #7E4E33;
            --moss: #6E7457;
            --charcoal: #2E2B27;
            --ash: #6D665C;
            --hanko: #FF3D00;
            --pad: clamp(20px, 5vw, 80px);
            --max: 1180px;
            --serif: "Shippori Mincho", "Noto Serif JP", Georgia, serif;
            --sans: "Zen Kaku Gothic New", system-ui, sans-serif;
            --slow: cubic-bezier(.25, .1, .25, 1);
            --rough: polygon(0 3%, 6% 0, 18% 2%, 31% .4%, 46% 1.8%, 60% .2%, 74% 1.6%, 88% .3%, 100% 2%, 99.4% 22%, 100% 47%, 99.2% 71%, 100% 97%, 87% 99.4%, 72% 98.2%, 58% 100%, 43% 98.6%, 28% 99.8%, 14% 98.4%, 0 100%, .6% 76%, 0 52%, .8% 27%);
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body {
            margin: 0; color: var(--charcoal); font: 400 17px/1.9 var(--sans); letter-spacing: .02em; -webkit-font-smoothing: antialiased; overflow-x: hidden;
            background-color: var(--rice);
            background-image:
                repeating-linear-gradient(17deg, transparent 0 38px, rgba(120,95,60,.035) 38px 39px, transparent 39px 91px),
                repeating-linear-gradient(-23deg, transparent 0 57px, rgba(120,95,60,.03) 57px 58px, transparent 58px 133px),
                repeating-linear-gradient(71deg, transparent 0 113px, rgba(255,255,255,.16) 113px 115px, transparent 115px 211px),
                radial-gradient(ellipse at 15% 20%, rgba(216,203,180,.5), transparent 55%),
                radial-gradient(ellipse at 85% 80%, rgba(216,203,180,.45), transparent 55%);
        }
        a { color: inherit; }
        h1, h2, h3, p, ol, ul, dl, dd { margin: 0; padding: 0; }
        ol, ul { list-style: none; }
        :focus-visible { outline: 1px solid var(--charcoal); outline-offset: 6px; }
        .skip { position: absolute; left: var(--pad); top: -60px; background: var(--charcoal); color: var(--rice); padding: 10px 14px; z-index: 100; }
        .skip:focus { top: 12px; }
        .wrap { width: 100%; max-width: calc(var(--max) + var(--pad) * 2); margin: 0 auto; padding: 0 var(--pad); }

        .whisper { font: 500 13px/1.6 var(--sans); letter-spacing: .28em; text-transform: uppercase; color: var(--ash); }
        .stroke { display: block; color: var(--clay); }
        .stroke path { fill: currentColor; }
        .hanko { display: inline-grid; place-items: center; width: 46px; height: 46px; background: var(--hanko); color: #fff; font: 600 12px/1.05 var(--serif); text-align: center; border-radius: 6px 9px 7px 10px; transform: rotate(-4deg); opacity: .9; box-shadow: inset 0 0 0 2px rgba(255,255,255,.25); }

        /* buttons and links */
        .btn { display: inline-flex; align-items: center; gap: 14px; min-height: 54px; padding: 0 30px; background: var(--charcoal); color: var(--rice); text-decoration: none; font: 500 15px/1 var(--sans); letter-spacing: .14em; border-radius: 3px 9px 4px 11px / 10px 4px 9px 3px; transition: background .8s var(--slow), padding .8s var(--slow); }
        .btn:hover { background: var(--clay-d); padding-right: 38px; }
        .btn:active { transform: translateY(1px); }
        .btn svg { width: 22px; height: 10px; } .btn path { fill: none; stroke: currentColor; stroke-width: 1.4; stroke-linecap: round; }
        .link { display: inline-flex; align-items: center; min-height: 44px; font: 500 15px/1 var(--sans); letter-spacing: .12em; text-decoration: none; color: var(--charcoal); background: linear-gradient(var(--clay), var(--clay)) 0 calc(100% - 10px) / 30% 1px no-repeat; transition: background-size .9s var(--slow); }
        .link:hover { background-size: 100% 1px; }

        /* nav */
        .nav { position: sticky; top: 0; z-index: 50; background: rgba(239,233,222,.9); backdrop-filter: blur(6px); }
        .nav__bar { display: flex; align-items: center; justify-content: space-between; height: 80px; gap: 16px; }
        .mark { display: inline-flex; align-items: center; min-height: 44px; gap: 14px; text-decoration: none; font: 500 19px/1 var(--serif); letter-spacing: .06em; }
        .mark .enso-s { width: 30px; height: 30px; color: var(--charcoal); }
        .nav__links { display: flex; align-items: center; gap: 40px; }
        .nav__links .link { color: var(--ash); background-size: 0 1px; }
        .nav__links .link:hover { color: var(--charcoal); background-size: 100% 1px; }
        .nav .btn { min-height: 44px; padding: 0 20px; font-size: 13px; }

        /* sections */
        main > section { position: relative; padding: clamp(96px, 15vh, 180px) 0; overflow: hidden; }
        @media (min-width: 900px) and (min-height: 700px) {
            main > section { min-height: 100svh; display: flex; align-items: center; }
            main > section.hero { min-height: calc(100svh - 80px); padding: clamp(32px, 5vh, 64px) 0; }
        }
        .sec__title { font: 500 clamp(30px, 3.2vw, 46px)/1.45 var(--serif); letter-spacing: .02em; max-width: 20ch; margin-top: 22px; }
        .sec__title span { color: var(--ash); }

        /* hero: ensō + quiet copy, asymmetric */
        .hero .wrap { display: grid; grid-template-columns: minmax(0, 1.05fr) minmax(0, 1fr); gap: clamp(32px, 6vw, 110px); align-items: center; }
        .hero__title { font: 500 clamp(40px, min(4.8vw, 8vh), 70px)/1.3 var(--serif); letter-spacing: .01em; margin: 26px 0 0; }
        .hero__title span { display: block; color: var(--clay-d); }
        .hero__sub { color: var(--ash); max-width: 44ch; margin-top: 26px; }
        .hero__actions { display: flex; flex-wrap: wrap; align-items: center; gap: 20px 36px; margin-top: 36px; }
        .hero__art { position: relative; justify-self: end; width: min(100%, 480px); }
        .enso { width: 100%; height: auto; color: var(--charcoal); }
        .enso path { fill: none; stroke: currentColor; stroke-linecap: round; }
        .enso .dry { stroke-width: 2; opacity: .35; }
        .js [data-enter] .enso .main { stroke-dasharray: 1200; stroke-dashoffset: 1200; }
        .js .is-in[data-enter] .enso .main { animation: brush 2.6s .2s var(--slow) forwards; }
        @keyframes brush { to { stroke-dashoffset: 0; } }
        .js [data-enter] .hero__copy > * { opacity: 0; }
        .js .is-in[data-enter] .hero__copy > * { animation: settle 1.8s var(--slow) both; }
        .js .is-in[data-enter] .hero__copy > *:nth-child(2) { animation-delay: .25s; }
        .js .is-in[data-enter] .hero__copy > *:nth-child(3) { animation-delay: .5s; }
        .js .is-in[data-enter] .hero__copy > *:nth-child(4) { animation-delay: .75s; }
        @keyframes settle { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
        .enso-wrap { position: relative; width: 72%; margin: 0 auto; }
        .facts__core { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; }
        .facts__big { font: 500 clamp(32px, 3vw, 46px)/1.1 var(--serif); }
        .facts__unit { display: block; font-size: 13px; color: var(--ash); letter-spacing: .14em; margin-top: 6px; }
        .facts__table { margin-top: 18px; }
        .facts__head { font-size: 12px; letter-spacing: .2em; text-transform: uppercase; color: var(--moss); }
        .facts dl { margin-top: 8px; font-size: 14px; line-height: 1.5; }
        .facts dl div { display: flex; justify-content: space-between; gap: 10px; padding: 6px 0; border-top: 1px solid rgba(46,43,39,.14); }
        .facts dt { color: var(--ash); text-align: left; }
        .facts__src { margin-top: 8px; font-size: 12px; color: var(--ash); letter-spacing: .08em; }
        .hero__art .hanko { position: absolute; right: 8%; top: 52%; }

        /* pain: a scroll of five lines, uneven indents */
        .pain { display: grid; grid-template-columns: minmax(0, .9fr) minmax(0, 1.3fr); gap: clamp(32px, 6vw, 110px); align-items: start; }
        .pain ol li { display: grid; grid-template-columns: 54px 1fr; gap: 16px; padding: 22px 0; font-size: clamp(16px, 1.25vw, 18px); color: var(--charcoal); }
        .pain ol li:nth-child(2) { margin-left: 4%; } .pain ol li:nth-child(3) { margin-left: 1%; } .pain ol li:nth-child(4) { margin-left: 6%; } .pain ol li:nth-child(5) { margin-left: 2%; }
        .pain ol li + li { border-top: 1px solid rgba(46,43,39,.12); }
        .pain__n { font: 500 22px/1.4 var(--serif); color: var(--clay); }
        .pain__last { background: rgba(110,116,87,.12); padding-left: 14px !important; padding-right: 14px !important; clip-path: var(--rough); }
        .pain__last strong { font-weight: 500; color: var(--moss); }
        .pain .stroke { width: min(100%, 320px); height: 26px; margin-top: 30px; }

        /* services: three stones */
        .stones { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: clamp(20px, 3vw, 44px); margin-top: 64px; align-items: start; }
        .stones li:nth-child(2) { margin-top: 48px; } .stones li:nth-child(3) { margin-top: 18px; }
        .stone { display: flex; flex-direction: column; min-height: 320px; padding: 40px 32px 30px; text-decoration: none; background: var(--rice-2); border-radius: 46% 54% 42% 58% / 12% 10% 14% 12%; transition: background 1s var(--slow), transform 1s var(--slow); }
        .stone:hover { background: var(--sand); transform: translateY(-4px); }
        .stone__for { font: 500 12px/1.4 var(--sans); letter-spacing: .26em; text-transform: uppercase; color: var(--moss); }
        .stone__title { font: 500 clamp(21px, 1.8vw, 26px)/1.5 var(--serif); margin-top: 18px; }
        .stone__note { color: var(--ash); font-size: 15px; margin-top: 10px; }
        .stone__go { margin-top: auto; padding-top: 22px; font: 500 14px/1 var(--sans); letter-spacing: .14em; color: var(--clay-d); }
        .dev { display: flex; flex-wrap: wrap; align-items: baseline; gap: 10px 32px; margin-top: 56px; padding-top: 26px; border-top: 1px solid rgba(46,43,39,.14); text-decoration: none; }
        .dev__v { font: 500 18px/1.6 var(--serif); flex: 1; min-width: 240px; color: var(--ash); }

        /* cases: four paper panels */
        .cases { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: clamp(24px, 3vw, 48px) clamp(24px, 4vw, 64px); margin-top: 60px; }
        .case { position: relative; padding: 38px 34px 30px; background: rgba(255,255,255,.4); clip-path: var(--rough); min-width: 0; overflow-wrap: anywhere; }
        .cases > .case:nth-child(2) { margin-top: 34px; } .cases > .case:nth-child(4) { margin-top: 34px; }
        .case__head { display: flex; justify-content: space-between; align-items: baseline; gap: 12px; }
        .case__name { font: 500 22px/1.3 var(--serif); }
        .case__svc { font-size: 11px; letter-spacing: .14em; color: var(--ash); text-align: right; }
        .case__what { color: var(--ash); font-size: 14px; margin-top: 6px; line-height: 1.6; }
        .case__value { display: block; font: 400 clamp(40px, 4vw, 58px)/1.1 var(--serif); color: var(--clay-d); margin-top: 22px; }
        .case__label { display: block; color: var(--ash); font-size: 14px; line-height: 1.6; margin-top: 6px; }
        .case__rows { margin-top: 18px; }
        .case__rows div { display: flex; justify-content: space-between; gap: 12px; padding: 6px 0; border-top: 1px solid rgba(46,43,39,.12); font-size: 14px; line-height: 1.6; }
        .case__rows dt { color: var(--ash); }
        .case__rows dd { text-align: right; }
        .case .link { margin-top: 10px; font-size: 13px; }

        /* guarantee */
        .guar { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: clamp(32px, 6vw, 110px); align-items: center; }
        .bowl { position: relative; justify-self: center; width: min(100%, 420px); display: flex; flex-direction: column; align-items: center; }
        .bowl svg { width: 100%; height: auto; align-self: stretch; }
        .bowl__num { order: -1; margin-bottom: -22%; position: relative; z-index: 1; font: 400 clamp(64px, 6.4vw, 96px)/1 var(--serif); color: var(--charcoal); }
        .bowl__note { margin-top: 10px; font-size: 13px; letter-spacing: .24em; color: var(--ash); }
        .guar__body { color: var(--ash); max-width: 44ch; margin: 24px 0 32px; }

        /* close */
        .close { display: grid; grid-template-columns: minmax(0, 1.3fr) minmax(0, .8fr); gap: clamp(32px, 6vw, 110px); align-items: end; }
        .close__title { font: 500 clamp(34px, 4vw, 58px)/1.4 var(--serif); margin-top: 22px; max-width: 18ch; }
        .close__title span { display: block; color: var(--clay-d); }
        .close__sub { color: var(--ash); max-width: 44ch; margin: 26px 0 34px; }
        .ps { font-size: 15px; color: var(--ash); padding-left: 22px; border-left: 1px solid rgba(46,43,39,.25); line-height: 1.9; }
        .ps b { font: 500 18px/1 var(--serif); color: var(--charcoal); margin-right: 8px; }
        .ps .hanko { display: grid; margin-top: 22px; }

        /* footer */
        .foot { padding: 64px 0 80px; font-size: 14px; }
        .foot__cols { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 32px; padding-top: 40px; border-top: 1px solid rgba(46,43,39,.14); }
        .foot__h { font: 500 12px/1.4 var(--sans); letter-spacing: .24em; text-transform: uppercase; color: var(--moss); margin-bottom: 12px; }
        .foot nav a { display: flex; align-items: center; min-height: 44px; padding: 0; text-decoration: none; color: var(--ash); }
        .foot nav a:hover { color: var(--charcoal); }
        .foot__legal { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 26px; margin-top: 48px; font-size: 12px; color: var(--ash); letter-spacing: .06em; }
        .foot__legal a { display: inline-flex; align-items: center; min-height: 44px; }

        @media (max-width: 899px) {
            main > section.hero { padding-top: 44px; }
            .nav__links .link { display: none; }
            .hero .wrap, .pain, .guar, .close, .cases { grid-template-columns: minmax(0, 1fr); }
            .hero__art { justify-self: center; width: min(92vw, 420px); }
            .stones { grid-template-columns: minmax(0, 1fr); max-width: 560px; }
            .stones li:nth-child(n) { margin-top: 0; }
            .stone { min-height: 0; }
            .cases > .case:nth-child(n) { margin-top: 0; }
            .foot__cols { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 520px) {
            .mark span { display: none; }
            .hero__actions .btn, .close .btn { width: 100%; justify-content: center; }
            .pain ol li:nth-child(n) { margin-left: 0; }
            .pain ol li { grid-template-columns: 34px 1fr; }
            .case { padding: 32px 20px 26px; }
            .case__head { flex-direction: column; }
            .case__svc { text-align: left; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .js [data-enter] .hero__copy > * { opacity: 1; }
            .js [data-enter] .enso .main { stroke-dashoffset: 0; }
        }
    </style>
    <script>document.documentElement.classList.add('js');</script>
</head>
<body>
<a class="skip" href="#contenuto">Vai al contenuto</a>

<header class="nav">
    <div class="wrap nav__bar">
        <a class="mark" href="{{ route('home') }}" aria-label="Produce a Value, home">
            <svg class="enso-s" viewBox="0 0 40 40" aria-hidden="true"><path d="M30 8C22 2 8 6 6 18s8 18 16 17 12-8 11-16" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round"/></svg>
            <span>Produce a Value</span>
        </a>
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
            <div class="hero__copy">
                <p class="whisper">Performance marketing per e-commerce e lead generation</p>
                <h1 class="hero__title">+25% di ROAS in 90&nbsp;giorni. <span>O ti ridiamo la fee.</span></h1>
                <p class="hero__sub">Gestiamo Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è salito almeno del 25%, rimborsiamo tutto il costo agenzia. Scritto nel contratto.</p>
                <div class="hero__actions">
                    <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 22 10" aria-hidden="true"><path d="M1 5h19M16 1l4 4-4 4"/></svg></a>
                    <a class="link" href="{{ route('risultati') }}">Guarda i risultati</a>
                </div>
            </div>
            <aside class="hero__art facts" aria-label="Risultati Concord Supply, primi 6 mesi">
                <div class="enso-wrap">
                    <svg class="enso" viewBox="0 0 400 400" aria-hidden="true">
                        <path class="main" d="M300 78C250 30 150 28 92 84 34 140 34 250 96 310c62 60 170 66 232 12 50-44 66-118 40-182" stroke-width="18"/>
                        <path class="dry" d="M296 84C246 40 156 38 100 90"/>
                        <path class="dry" d="M104 304c60 54 160 58 218 8"/>
                    </svg>
                    <p class="facts__core"><span class="facts__big">$870.740</span><span class="facts__unit">di revenue</span></p>
                </div>
                <div class="facts__table">
                    <p class="facts__head">Concord Supply · primi 6 mesi</p>
                    <dl>
                        <div><dt>ROAS globale</dt><dd>37</dd></div>
                        <div><dt>Ordine medio</dt><dd>oltre $2.950</dd></div>
                        <div><dt>Utile netto ante imposte</dt><dd>55%</dd></div>
                        <div><dt>Previsione primo anno</dt><dd>$1,7 mln</dd></div>
                    </dl>
                    <p class="facts__src">Brand reale, nessun NDA</p>
                </div>
                <span class="hanko" aria-hidden="true">価<br>値</span>
            </aside>
        </div>
    </section>

    <section class="sec--pain">
        <div class="wrap pain">
            <div>
                <p class="whisper">Il problema</p>
                <h2 class="sec__title">Il tuo budget pubblicitario sta pagando <span>gli errori di qualcun altro.</span></h2>
                <svg class="stroke" viewBox="0 0 320 26" preserveAspectRatio="none" aria-hidden="true"><path d="M2 14C40 6 90 4 150 8s110 2 166-2c4 0 4 4 0 5-60 8-120 10-180 9S40 20 4 20c-4 0-5-5-2-6z"/></svg>
            </div>
            <ol>
                <li><span class="pain__n">一</span><p>Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.</p></li>
                <li><span class="pain__n">二</span><p>Le creatività girano da mesi. Il CPM sale, il CTR scende, e la risposta è sempre «alziamo il budget».</p></li>
                <li><span class="pain__n">三</span><p>Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.</p></li>
                <li><span class="pain__n">四</span><p>Ogni tentativo di scalare finisce con il costo per acquisto raddoppiato.</p></li>
                <li class="pain__last"><span class="pain__n">五</span><p>Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi. <strong>Questo è il punto che abbiamo eliminato.</strong></p></li>
            </ol>
        </div>
    </section>

    <section class="sec--paths">
        <div class="wrap">
            <p class="whisper">Servizi</p>
            <h2 class="sec__title">Scegli il tuo caso. <span>Ognuno ha la sua garanzia.</span></h2>
            <ul class="stones">
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'marketing')
                    <li>
                        <a class="stone" href="{{ route('servizi.show', $slug) }}">
                            <span class="stone__for">{{ $s['nav'] }}</span>
                            <span class="stone__title">{{ strip_tags($s['title']) }}</span>
                            <span class="stone__note">{{ $s['nav_note'] }}</span>
                            <span class="stone__go">Vedi il servizio —</span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <a class="dev" href="{{ route('servizi') }}">
                <span class="whisper">Sviluppo su misura</span>
                <span class="dev__v">Funnel custom, ticketing per eventi, e-commerce Shopify o 100% custom.</span>
                <span class="link">Vedi tutti i servizi</span>
            </a>
        </div>
    </section>

    <section class="sec--cases">
        <div class="wrap">
            <p class="whisper">Risultati</p>
            <h2 class="sec__title">Risultati con nome, cognome e sito.</h2>
            <p style="margin-top:18px; max-width:46ch; color:var(--ash)">Niente «+300%» senza contesto: brand, periodo, cifra. Apri i siti e controlla.</p>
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
            <p style="margin-top:52px"><a class="link" href="{{ route('risultati') }}">Leggi i casi completi</a></p>
        </div>
    </section>

    <section class="sec--guarantee">
        <div class="wrap guar">
            <div class="bowl" aria-hidden="true">
                <svg viewBox="0 0 400 300">
                    <path d="M30 120c4 90 70 150 170 150s166-60 170-150c-60 14-110 18-170 18S90 134 30 120z" fill="#D8CBB4"/>
                    <path d="M30 120c60 14 110 18 170 18s110-4 170-18" fill="none" stroke="#2E2B27" stroke-width="2.4" stroke-linecap="round"/>
                    <path d="M124 168c10 30 14 56 8 84M232 172c-6 26 6 48 26 70" fill="none" stroke="#C29A55" stroke-width="3" stroke-linecap="round" opacity=".9"/>
                    <ellipse cx="200" cy="272" rx="60" ry="8" fill="#2E2B27" opacity=".08"/>
                </svg>
                <p class="bowl__num">+25%</p>
                <p class="bowl__note">o la fee torna a te</p>
            </div>
            <div>
                <p class="whisper">Garanzia</p>
                <h2 class="sec__title">Se non portiamo il +25%, <span>la fee te la ridiamo.</span></h2>
                <p class="guar__body">Per gli e-commerce, rimborso totale dopo 90 giorni. Per la lead generation, lavoriamo gratis finché non ci arriviamo. Le condizioni le trovi scritte prima di firmare, non dopo.</p>
                <a class="link" href="{{ route('garanzia') }}">Leggi la garanzia</a>
            </div>
        </div>
    </section>

    <section class="sec--close">
        <div class="wrap close">
            <div>
                <p class="whisper">Audit gratuito · valore 340 €</p>
                <h2 class="close__title">Almeno 10 errori nel tuo account. <span>Trovati prima della call, gratis.</span></h2>
                <p class="close__sub">Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget. Valore 340 €, per te zero.</p>
                <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 22 10" aria-hidden="true"><path d="M1 5h19M16 1l4 4-4 4"/></svg></a>
            </div>
            <div class="ps"><p><b>P.S.</b> Riassunto per chi è arrivato qui scorrendo: ti mostriamo almeno 10 errori gratis. Se poi lavoriamo insieme e il ROAS non sale del 25% in 90 giorni, la fee te la ridiamo. L’unico modo per perderci è continuare a pagare chi non garantisce niente.</p><span class="hanko" aria-hidden="true">価<br>値</span></div>
        </div>
    </section>

</main>

<footer class="foot">
    <div class="wrap">
        <div class="foot__cols">
            <div><a class="mark" href="{{ route('home') }}"><svg class="enso-s" viewBox="0 0 40 40" aria-hidden="true"><path d="M30 8C22 2 8 6 6 18s8 18 16 17 12-8 11-16" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round"/></svg>Produce a Value</a></div>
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
