{{--
    Variante estetica: MINIMALISM.
    Stessi contenuti della home (config/pav.php), solo lo stile cambia.
    Bianco, un solo font (Geist) in pesi leggeri, linee da 1px, niente box né ombre,
    l'arancio #FF3D00 solo come punto nel marchio e nel numero della garanzia.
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
    <title>Minimalism — Produce a Value</title>
    <meta name="theme-color" content="#FFFFFF">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Geist:wght@300..600&family=Geist+Mono:wght@400;500&display=swap">
    <style>
        :root {
            --bg: #FFFFFF;
            --ink: #111111;
            --muted: #6E6E6B;
            --faint: #A3A3A0;
            --line: #E9E9E6;
            --soft: #F7F7F5;
            --accent: #FF3D00;
            --pad: clamp(20px, 5vw, 72px);
            --max: 1240px;
            --sans: "Geist", ui-sans-serif, system-ui, sans-serif;
            --mono: "Geist Mono", ui-monospace, monospace;
            --ease: cubic-bezier(.2, .7, .2, 1);
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body { margin: 0; background: var(--bg); color: var(--ink); font: 400 17px/1.6 var(--sans); -webkit-font-smoothing: antialiased; }
        a { color: inherit; }
        h1, h2, h3, p, ol, ul, dl, dd { margin: 0; padding: 0; }
        ol, ul { list-style: none; }
        :focus-visible { outline: 2px solid var(--ink); outline-offset: 3px; }

        .skip { position: absolute; left: var(--pad); top: -60px; background: var(--ink); color: #fff; padding: 10px 14px; z-index: 100; text-decoration: none; }
        .skip:focus { top: 12px; }

        .wrap { width: 100%; max-width: calc(var(--max) + var(--pad) * 2); margin: 0 auto; padding: 0 var(--pad); }

        /* small label, the only “decoration” of the system */
        .label { font: 500 12px/1.4 var(--mono); letter-spacing: .04em; text-transform: uppercase; color: var(--muted); }

        /* buttons and links */
        .btn { display: inline-flex; align-items: center; gap: 10px; min-height: 48px; padding: 0 22px; background: var(--ink); color: #fff; text-decoration: none; font: 500 15px/1 var(--sans); border-radius: 999px; transition: background .2s var(--ease), transform .15s var(--ease); }
        .btn:hover { background: #2A2A2A; }
        .btn:active { transform: scale(.98); }
        .btn svg { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 1.6; transition: transform .2s var(--ease); }
        .btn:hover svg { transform: translateX(3px); }

        .link { display: inline-flex; align-items: center; min-height: 44px; text-decoration: none; font-weight: 500; background: linear-gradient(currentColor, currentColor) 0 calc(100% - 10px) / 0 1px no-repeat; transition: background-size .3s var(--ease); }
        .link:hover { background-size: 100% 1px; }

        /* nav */
        .nav { position: sticky; top: 0; z-index: 50; background: rgba(255,255,255,.86); backdrop-filter: saturate(1.4) blur(12px); -webkit-backdrop-filter: saturate(1.4) blur(12px); border-bottom: 1px solid transparent; transition: border-color .2s; }
        .nav.is-scrolled { border-bottom-color: var(--line); }
        .nav__bar { display: flex; align-items: center; justify-content: space-between; height: 72px; }
        .mark { display: inline-flex; align-items: baseline; gap: 2px; text-decoration: none; font-weight: 600; font-size: 17px; letter-spacing: -.01em; }
        .mark i { width: 6px; height: 6px; border-radius: 50%; background: var(--accent); display: inline-block; }
        .nav__links { display: flex; align-items: center; gap: 36px; font-size: 15px; }
        .nav__links .link { color: var(--muted); font-weight: 400; }
        .nav__links .link:hover { color: var(--ink); }
        .nav .btn { min-height: 40px; padding: 0 18px; font-size: 14px; }

        /* sections: one per screen, generous air */
        main > section { border-top: 1px solid var(--line); padding: clamp(96px, 14vh, 160px) 0; }
        main > section.hero { border-top: 0; padding: clamp(56px, 8vh, 96px) 0 clamp(40px, 6vh, 64px); }
        @media (min-width: 900px) and (min-height: 700px) {
            main > section { min-height: 100svh; display: flex; align-items: center; }
            main > section.hero { min-height: calc(100svh - 72px); }
        }
        .sec__head { display: grid; grid-template-columns: 1fr 2fr; gap: 48px; margin-bottom: clamp(48px, 8vh, 88px); }
        .sec__title { font-size: clamp(30px, 3.6vw, 48px); line-height: 1.12; font-weight: 400; letter-spacing: -.025em; max-width: 22ch; text-wrap: balance; }
        .sec__title span { color: var(--faint); }
        .sec__lead { color: var(--muted); max-width: 46ch; margin-top: 20px; }

        /* hero */
        .hero .wrap { display: flex; flex-direction: column; justify-content: center; }
        .hero__title { font-size: clamp(44px, 6.2vw, 92px); line-height: 1; font-weight: 300; letter-spacing: -.045em; max-width: 15ch; margin: 24px 0 28px; }
        .hero__title span { color: var(--faint); }
        .hero__sub { font-size: clamp(17px, 1.4vw, 19px); color: var(--muted); max-width: 52ch; }
        .hero__actions { display: flex; flex-wrap: wrap; align-items: center; gap: 28px; margin-top: 32px; }
        .facts { display: grid; grid-template-columns: repeat(4, 1fr); margin-top: clamp(40px, 7vh, 80px); border-top: 1px solid var(--line); }
        .facts div { padding: 22px 24px 0 0; }
        .facts dd { font-size: clamp(22px, 2.2vw, 30px); font-weight: 400; letter-spacing: -.02em; line-height: 1.2; }
        .facts dt { font-size: 14px; color: var(--muted); margin-top: 6px; }
        .facts__src { margin-top: 20px; font-size: 13px; color: var(--faint); }

        /* entrance, once */
        .js [data-enter] > .wrap > * { opacity: 0; transform: translateY(14px); }
        .js .is-in[data-enter] > .wrap > * { opacity: 1; transform: none; transition: opacity .9s var(--ease), transform .9s var(--ease); }
        .js .is-in[data-enter] > .wrap > *:nth-child(2) { transition-delay: .08s; }
        .js .is-in[data-enter] > .wrap > *:nth-child(3) { transition-delay: .16s; }
        .js .is-in[data-enter] > .wrap > *:nth-child(4) { transition-delay: .24s; }
        .js .is-in[data-enter] > .wrap > *:nth-child(5) { transition-delay: .32s; }

        /* pain */
        .pain { display: grid; grid-template-columns: 1fr 2fr; gap: 48px; }
        .pain ol { counter-reset: p; }
        .pain li { counter-increment: p; display: grid; grid-template-columns: 56px 1fr; gap: 16px; padding: 24px 0; border-top: 1px solid var(--line); font-size: clamp(17px, 1.5vw, 20px); line-height: 1.5; }
        .pain li:last-child { border-bottom: 1px solid var(--line); }
        .pain li::before { content: counter(p, decimal-leading-zero); font: 500 13px/2.2 var(--mono); color: var(--faint); }
        .pain strong { font-weight: 500; }

        /* paths */
        .paths { border-top: 1px solid var(--line); }
        .path { display: grid; grid-template-columns: 1fr 2fr auto; align-items: center; gap: 48px; padding: 32px 0; border-bottom: 1px solid var(--line); text-decoration: none; transition: padding .3s var(--ease); }
        .path__for { font-weight: 500; }
        .path__title { font-size: clamp(20px, 2vw, 28px); font-weight: 300; letter-spacing: -.02em; line-height: 1.25; }
        .path__note { display: block; font-size: 14px; color: var(--muted); margin-top: 4px; font-weight: 400; letter-spacing: 0; }
        .path svg { width: 22px; height: 22px; fill: none; stroke: currentColor; stroke-width: 1.4; transition: transform .3s var(--ease); }
        .path:hover { padding-left: 12px; }
        .path:hover svg { transform: translateX(6px); }
        .path--dev .path__title { color: var(--muted); }

        /* cases */
        .cases { display: grid; grid-template-columns: repeat(2, 1fr); border-top: 1px solid var(--line); border-left: 1px solid var(--line); }
        .case { padding: clamp(28px, 3vw, 44px); border-right: 1px solid var(--line); border-bottom: 1px solid var(--line); display: flex; flex-direction: column; }
        .case__head { display: flex; justify-content: space-between; gap: 16px; align-items: baseline; }
        .case__name { font-size: 17px; font-weight: 500; }
        .case__what { color: var(--muted); font-size: 15px; margin-top: 4px; }
        .case__big { margin: 36px 0 28px; }
        .case__value { display: block; font-size: clamp(40px, 4.4vw, 64px); font-weight: 300; letter-spacing: -.04em; line-height: 1; font-variant-numeric: tabular-nums; }
        .case__label { display: block; color: var(--muted); font-size: 15px; margin-top: 10px; max-width: 34ch; }
        .case__rows { margin-top: auto; }
        .case__rows div { display: flex; justify-content: space-between; gap: 16px; padding: 10px 0; border-top: 1px solid var(--line); font-size: 14px; }
        .case__rows dt { color: var(--muted); }
        .case__rows dd { font-family: var(--mono); font-size: 13px; text-align: right; }
        .case .link { font-size: 14px; margin-top: 12px; align-self: flex-start; color: var(--muted); }
        .case .link:hover { color: var(--ink); }
        .cases__more { margin-top: 32px; }

        /* guarantee */
        .guar { display: grid; grid-template-columns: 1fr 2fr; gap: 48px; align-items: end; }
        .guar__num { font-size: clamp(120px, 20vw, 280px); font-weight: 300; letter-spacing: -.06em; line-height: .82; color: var(--accent); }
        .guar__title { font-size: clamp(30px, 3.6vw, 48px); line-height: 1.12; font-weight: 400; letter-spacing: -.025em; max-width: 18ch; }
        .guar__body { color: var(--muted); max-width: 52ch; margin: 28px 0 32px; font-size: 18px; }

        /* close */
        .sec--close { background: var(--soft); }
        .close { text-align: center; display: flex; flex-direction: column; align-items: center; }
        .close__title { font-size: clamp(36px, 5vw, 72px); line-height: 1.05; font-weight: 300; letter-spacing: -.04em; max-width: 16ch; margin: 24px 0; }
        .close__title span { color: var(--faint); }
        .close__sub { color: var(--muted); max-width: 50ch; margin-bottom: 40px; }
        .ps { margin-top: clamp(64px, 10vh, 112px); padding-top: 28px; border-top: 1px solid var(--line); max-width: 64ch; text-align: left; font-size: 15px; color: var(--muted); }
        .ps b { color: var(--ink); font-weight: 500; margin-right: 6px; }

        /* footer */
        .foot { border-top: 1px solid var(--line); padding: 64px 0 96px; font-size: 14px; }
        .foot__cols { display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 32px; }
        .foot__h { color: var(--faint); margin-bottom: 12px; }
        .foot nav a { display: block; text-decoration: none; color: var(--muted); padding: 4px 0; }
        .foot nav a:hover { color: var(--ink); }
        .foot__legal { display: flex; flex-wrap: wrap; gap: 8px 24px; margin-top: 64px; color: var(--faint); font-size: 13px; }
        .foot__legal a { color: inherit; }

        @media (max-width: 899px) {
            .nav__links .link { display: none; }
            .sec__head, .pain, .guar { grid-template-columns: 1fr; gap: 24px; }
            .facts { grid-template-columns: 1fr 1fr; }
            .facts div { padding-bottom: 20px; }
            .path { grid-template-columns: 1fr auto; gap: 8px 24px; }
            .path__for { grid-column: 1 / -1; font-size: 14px; color: var(--muted); }
            .cases { grid-template-columns: 1fr; }
            .foot__cols { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 520px) {
            .hero__actions .btn { width: 100%; justify-content: center; }
            .nav .btn { padding: 0 14px; }
            .pain li { grid-template-columns: 40px 1fr; }
            .case__head { flex-direction: column; gap: 6px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; }
            .js [data-enter] > .wrap > * { opacity: 1; transform: none; }
        }
    </style>
    <script>document.documentElement.classList.add('js');</script>
</head>
<body>
<a class="skip" href="#contenuto">Vai al contenuto</a>

<header class="nav" data-nav>
    <div class="wrap nav__bar">
        <a class="mark" href="{{ route('home') }}" aria-label="Produce a Value, home">Produce a Value<i aria-hidden="true"></i></a>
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
            <p class="label">Performance marketing per e-commerce e lead generation</p>
            <h1 class="hero__title">+25% di ROAS in 90&nbsp;giorni. <span>O ti ridiamo la&nbsp;fee.</span></h1>
            <p class="hero__sub">Gestiamo Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è salito almeno del 25%, rimborsiamo tutto il costo agenzia. Scritto nel contratto.</p>
            <div class="hero__actions">
                <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
                <a class="link" href="{{ route('risultati') }}">Guarda i risultati</a>
            </div>
            <div>
                <dl class="facts" aria-label="Risultati Concord Supply, primi 6 mesi">
                    <div><dd>$870.740</dd><dt>revenue in 6 mesi</dt></div>
                    <div><dd>37</dd><dt>ROAS globale</dt></div>
                    <div><dd>55%</dd><dt>utile netto ante imposte</dt></div>
                    <div><dd>$1,7 mln</dd><dt>previsione primo anno</dt></div>
                </dl>
                <p class="facts__src">Concord Supply, primi 6 mesi. Brand reale, nessun NDA.</p>
            </div>
        </div>
    </section>

    <section class="sec--pain">
        <div class="wrap pain">
            <div>
                <p class="label">Il problema</p>
                <h2 class="sec__title" style="margin-top:20px">Il tuo budget pubblicitario sta pagando gli errori di qualcun altro.</h2>
            </div>
            <ol>
                <li><p>Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.</p></li>
                <li><p>Le creatività girano da mesi. Il CPM sale, il CTR scende, e la risposta è sempre «alziamo il budget».</p></li>
                <li><p>Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.</p></li>
                <li><p>Ogni tentativo di scalare finisce con il costo per acquisto raddoppiato.</p></li>
                <li><p>Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi. <strong>Questo è il punto che abbiamo eliminato.</strong></p></li>
            </ol>
        </div>
    </section>

    <section class="sec--paths">
        <div class="wrap">
            <header class="sec__head">
                <p class="label">Servizi</p>
                <h2 class="sec__title">Scegli il tuo caso. <span>Ognuno ha la sua garanzia.</span></h2>
            </header>
            <ul class="paths">
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'marketing')
                    <li>
                        <a class="path" href="{{ route('servizi.show', $slug) }}">
                            <span class="path__for">{{ $s['nav'] }}</span>
                            <span class="path__title">{{ strip_tags($s['title']) }}<span class="path__note">{{ $s['nav_note'] }}</span></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg>
                        </a>
                    </li>
                @endforeach
                <li>
                    <a class="path path--dev" href="{{ route('servizi') }}">
                        <span class="path__for">Sviluppo su misura</span>
                        <span class="path__title">Funnel custom, ticketing per eventi, e-commerce Shopify o 100% custom.</span>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg>
                    </a>
                </li>
            </ul>
        </div>
    </section>

    <section class="sec--cases">
        <div class="wrap">
            <header class="sec__head">
                <p class="label">Risultati</p>
                <div>
                    <h2 class="sec__title">Risultati con nome, cognome e sito.</h2>
                    <p class="sec__lead">Niente «+300%» senza contesto: brand, periodo, cifra. Apri i siti e controlla.</p>
                </div>
            </header>
            <div class="cases">
                @foreach ($cases as $case)
                    <article class="case">
                        <header class="case__head">
                            <h3 class="case__name">{{ $case['name'] }}</h3>
                            <span class="label">{{ $case['service'] }}</span>
                        </header>
                        <p class="case__what">{{ $case['what'] }}</p>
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
            <p class="cases__more"><a class="link" href="{{ route('risultati') }}">Leggi i casi completi</a></p>
        </div>
    </section>

    <section class="sec--guarantee">
        <div class="wrap guar">
            <p class="guar__num" aria-hidden="true">+25%</p>
            <div>
                <p class="label">Garanzia</p>
                <h2 class="guar__title" style="margin-top:20px">Se non portiamo il +25%, la fee te la ridiamo.</h2>
                <p class="guar__body">Per gli e-commerce, rimborso totale dopo 90 giorni. Per la lead generation, lavoriamo gratis finché non ci arriviamo. Le condizioni le trovi scritte prima di firmare, non dopo.</p>
                <a class="link" href="{{ route('garanzia') }}">Leggi la garanzia</a>
            </div>
        </div>
    </section>

    <section class="sec--close">
        <div class="wrap close">
            <p class="label">Audit gratuito</p>
            <h2 class="close__title">Almeno 10 errori nel tuo account. <span>Trovati prima della call, gratis.</span></h2>
            <p class="close__sub">Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget. Valore 340 €, per te zero.</p>
            <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
            <p class="ps"><b>P.S.</b>Riassunto per chi è arrivato qui scorrendo: ti mostriamo almeno 10 errori gratis. Se poi lavoriamo insieme e il ROAS non sale del 25% in 90 giorni, la fee te la ridiamo. L’unico modo per perderci è continuare a pagare chi non garantisce niente.</p>
        </div>
    </section>

</main>

<footer class="foot">
    <div class="wrap">
        <div class="foot__cols">
            <div><a class="mark" href="{{ route('home') }}">Produce a Value<i aria-hidden="true"></i></a></div>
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
    const nav = document.querySelector('[data-nav]');
    const onScroll = () => nav.classList.toggle('is-scrolled', scrollY > 8);
    addEventListener('scroll', onScroll, { passive: true }); onScroll();
</script>
</body>
</html>
