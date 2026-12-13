{{--
    Variante estetica: BRUTALISM (web grezzo).
    Stessi contenuti della home (config/pav.php), solo lo stile cambia.
    Font di sistema (Times per il testo, Arial Black per i titoli, Courier per i dati),
    link blu sottolineati, tabelle HTML vere, <hr>, bottoni grigi da form di sistema,
    fondo bianco con fasce #C0C0C0, un solo blocco giallo evidenziatore e il rosso per la garanzia.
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
    <title>Brutalism — Produce a Value</title>
    <meta name="theme-color" content="#C0C0C0">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <style>
        :root {
            --serif: "Times New Roman", Times, serif;
            --heavy: "Arial Black", "Arial", Helvetica, sans-serif;
            --mono: "Courier New", Courier, monospace;
            --grey: #C0C0C0;
            --red: #FF3D00;
            --yellow: #FFFF00;
            --pad: clamp(10px, 2vw, 24px);
        }
        * { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body { margin: 0; background: #FFFFFF; color: #000; font: 19px/1.35 var(--serif); }
        a { color: #0000EE; text-decoration: underline; }
        a:visited { color: #551A8B; }
        a:hover { background: #0000EE; color: #FFF; text-decoration: none; }
        a:active { background: #FF0000; color: #FFF; }
        :focus-visible { outline: 3px dotted #000; outline-offset: 2px; }
        hr { border: 0; border-top: 3px double #000; margin: 0; }
        h1, h2, h3 { margin: 0; }
        p { margin: 0 0 .8em; }

        .skip { position: absolute; left: 0; top: -80px; background: var(--yellow); color: #000; padding: 12px; z-index: 100; }
        .skip:focus { top: 0; }

        .wrap { padding: 0 var(--pad); max-width: 1600px; margin: 0 auto; }
        .mono { font-family: var(--mono); }

        /* system button */
        .btn {
            display: inline-flex; align-items: center; min-height: 48px; padding: 0 18px;
            font: 700 17px/1 Arial, Helvetica, sans-serif; color: #000 !important; text-decoration: none;
            background: var(--grey); border: 3px outset #FFF; outline: 1px solid #000; cursor: pointer;
        }
        .btn:visited { color: #000; }
        .btn:hover { background: #000; color: var(--yellow) !important; }
        .btn:active { border-style: inset; background: #A0A0A0; color: #000 !important; }

        /* top bar */
        .bar { background: var(--grey); border-bottom: 2px solid #000; font: 15px/1.3 var(--mono); }
        .bar .wrap { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 6px 20px; min-height: 52px; }
        .bar__name { font: 900 18px/1 var(--heavy); color: #000 !important; text-decoration: none; text-transform: uppercase; }
        .bar__name:hover { background: #000; color: var(--grey) !important; }
        .bar nav { display: flex; flex-wrap: wrap; align-items: center; gap: 0 4px; }
        .bar nav a { display: inline-flex; align-items: center; min-height: 44px; padding: 0 6px; }
        .bar .btn { min-height: 40px; font-size: 14px; }

        main > section { border-bottom: 2px solid #000; padding: 28px 0 40px; }
        @media (min-width: 900px) and (min-height: 700px) {
            main > section { min-height: 100svh; }
            main > section.hero { min-height: calc(100svh - 54px); display: flex; flex-direction: column; }
        }

        .crumb { font: 14px/1.3 var(--mono); margin: 0 0 14px; }
        .crumb b { background: #000; color: #FFF; padding: 2px 6px; font-weight: 400; }

        .h2 { font: 900 clamp(40px, 6.4vw, 108px)/.9 var(--heavy); text-transform: uppercase; letter-spacing: -.03em; margin: 0 0 24px; word-break: break-word; }

        /* hero */
        .hero .wrap { flex: 1; display: flex; flex-direction: column; }
        .hero__title { font: 900 clamp(48px, min(8.4vw, 13.5vh), 136px)/.84 var(--heavy); text-transform: uppercase; letter-spacing: -.045em; margin: 6px 0 18px; }
        .hero__title .k { display: block; font: italic 400 clamp(17px, 1.5vw, 22px)/1.3 var(--serif); text-transform: none; letter-spacing: 0; margin-bottom: 14px; }
        .hero__title mark { background: var(--yellow); color: #000; padding: 0 .06em; }
        .hero__row { display: grid; grid-template-columns: 1.1fr 1fr; gap: 24px; align-items: start; margin-top: auto; }
        .hero__sub { font-size: clamp(18px, 1.5vw, 22px); max-width: 52ch; }
        .hero__actions { display: flex; flex-wrap: wrap; align-items: center; gap: 12px 20px; margin-top: 8px; }
        .hero__actions a:not(.btn) { display: inline-flex; align-items: center; min-height: 44px; }

        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 6px 10px; text-align: left; vertical-align: top; }
        th { background: var(--grey); font: 700 14px/1.3 var(--mono); text-transform: uppercase; }
        td.n { font-family: var(--mono); text-align: right; white-space: nowrap; }
        caption { text-align: left; font: 14px/1.4 var(--mono); padding: 0 0 6px; }
        .receipt td:first-child { width: 60%; }
        .receipt .big td { font: 900 clamp(30px, 3vw, 46px)/1 var(--heavy); background: var(--yellow); }

        /* entrance: abrupt, once */
        .js [data-enter] .hero__title { visibility: hidden; }
        .js .is-in[data-enter] .hero__title { visibility: visible; animation: blink .36s steps(3) 1; }
        @keyframes blink { 0% { opacity: 0; } 50% { opacity: 1; } 75% { opacity: 0; } 100% { opacity: 1; } }

        /* pain */
        .pain { margin: 0; padding: 0 0 0 1.4em; font-size: clamp(20px, 1.8vw, 26px); max-width: 60ch; }
        .pain li { padding: 10px 0; border-bottom: 1px dashed #000; }
        .pain li::marker { font: 900 1em var(--heavy); }
        .pain .last { background: #000; color: #FFF; padding: 12px; margin-left: -1.4em; padding-left: 1.4em; list-style-position: inside; }
        .pain .last strong { background: var(--yellow); color: #000; }

        /* services table */
        .svc td:first-child { white-space: nowrap; font-weight: 700; }
        .svc td.t { font: 900 clamp(18px, 1.7vw, 26px)/1.1 Arial, Helvetica, sans-serif; }
        .svc a { display: inline-flex; align-items: center; min-height: 44px; }
        .sec--paths { background: var(--grey); }
        .sec--paths table { background: #FFF; }

        /* cases */
        .cases { display: grid; grid-template-columns: repeat(2, 1fr); gap: 18px; }
        .case { border: 2px solid #000; padding: 12px; background: #FFF; min-width: 0; overflow-wrap: anywhere; }
        .case h3 { font: 900 22px/1.1 var(--heavy); text-transform: uppercase; }
        .case .what { font-style: italic; margin: 4px 0 10px; }
        .case .val { font: 900 clamp(40px, 4.4vw, 72px)/.9 var(--heavy); margin: 6px 0; }
        .case .lbl { font-size: 16px; }
        .case a { display: inline-flex; align-items: center; min-height: 44px; font-family: var(--mono); font-size: 15px; }

        /* guarantee */
        .sec--guarantee { background: var(--red); color: #000; }
        .sec--guarantee .h2 { color: #FFF; -webkit-text-stroke: 2px #000; }
        .guar__num { font: 900 clamp(120px, 26vw, 420px)/.8 var(--heavy); letter-spacing: -.06em; color: #000; margin: 0 0 18px; }
        .guar__body { font-size: clamp(20px, 1.8vw, 26px); max-width: 52ch; background: #FFF; border: 2px solid #000; padding: 12px; }

        /* close */
        .close__sub { font-size: clamp(20px, 1.7vw, 24px); max-width: 56ch; }
        .ps { border: 3px dashed #000; padding: 14px; max-width: 72ch; margin-top: 32px; font-family: var(--mono); font-size: 16px; }
        .ps b { background: var(--yellow); }

        /* footer */
        .foot { background: var(--grey); padding: 24px 0 110px; font-size: 16px; }
        .foot table { background: #FFF; }
        .foot td a { display: inline-flex; align-items: center; min-height: 36px; }
        .foot ul { margin: 0; padding-left: 1.2em; }
        .foot__legal { font: 14px/1.6 var(--mono); margin-top: 14px; }
        .foot__legal a { display: inline-flex; align-items: center; min-height: 44px; }

        @media (max-width: 899px) {
            .hero__row, .cases { grid-template-columns: minmax(0, 1fr); }
            .bar nav .lnk { display: none; }
        }
        @media (max-width: 640px) {
            /* stacked tables */
            .stack, .stack tbody, .stack tr, .stack td, .stack th { display: block; width: 100%; }
            .stack thead { display: none; }
            .stack tr { border: 2px solid #000; margin-bottom: 10px; }
            .stack td { border: 0; border-bottom: 1px solid #000; }
            .stack td:last-child { border-bottom: 0; }
            .svc td:first-child { white-space: normal; }
            .hero__actions .btn { width: 100%; justify-content: center; }
        }
        @media (prefers-reduced-motion: reduce) {
            .js [data-enter] .hero__title, .js .is-in[data-enter] .hero__title { visibility: visible; animation: none; }
        }
    </style>
    <script>document.documentElement.classList.add('js');</script>
</head>
<body>
<a class="skip" href="#contenuto">Vai al contenuto</a>

<header class="bar">
    <div class="wrap">
        <a class="bar__name" href="{{ route('home') }}" aria-label="Produce a Value, home">[PAV] Produce a Value</a>
        <nav aria-label="Principale">
            <a class="lnk" href="{{ route('servizi') }}">Servizi</a> <span class="lnk" aria-hidden="true">|</span>
            <a class="lnk" href="{{ route('risultati') }}">Risultati</a> <span class="lnk" aria-hidden="true">|</span>
            <a class="lnk" href="{{ route('garanzia') }}">Garanzia</a>
            <a class="btn" href="{{ route('audit') }}">Audit gratuito</a>
        </nav>
    </div>
</header>

<main id="contenuto">

    <section class="hero" data-enter>
        <div class="wrap">
            <p class="crumb"><b>home.html</b> / agenzia di performance marketing</p>
            <h1 class="hero__title"><span class="k">Agenzia di performance marketing per e-commerce e lead generation.</span><mark>+25% di ROAS</mark> in 90&nbsp;giorni. O&nbsp;ti&nbsp;ridiamo la&nbsp;fee.</h1>
            <hr>
            <div class="hero__row" style="padding-top:16px">
                <div>
                    <p class="hero__sub">Gestiamo Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è salito almeno del 25%, rimborsiamo tutto il costo agenzia. Scritto nel contratto.</p>
                    <div class="hero__actions">
                        <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito &raquo;</a>
                        <a href="{{ route('risultati') }}">Guarda i risultati</a>
                    </div>
                </div>
                <table class="receipt" aria-label="Risultati Concord Supply, primi 6 mesi">
                    <caption>Concord Supply — primi 6 mesi — brand reale, nessun NDA</caption>
                    <tr class="big"><td>Revenue</td><td class="n">$870.740</td></tr>
                    <tr><td>ROAS globale</td><td class="n">37</td></tr>
                    <tr><td>Ordine medio</td><td class="n">oltre $2.950</td></tr>
                    <tr><td>Utile netto ante imposte</td><td class="n">55%</td></tr>
                    <tr><td>Previsione primo anno</td><td class="n">$1,7 mln</td></tr>
                </table>
            </div>
        </div>
    </section>

    <section class="sec--pain">
        <div class="wrap">
            <p class="crumb"><b>01</b> il problema</p>
            <h2 class="h2">Il tuo budget pubblicitario sta pagando gli errori di qualcun altro.</h2>
            <ol class="pain" type="A">
                <li>Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.</li>
                <li>Le creatività girano da mesi. Il CPM sale, il CTR scende, e la risposta è sempre «alziamo il budget».</li>
                <li>Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.</li>
                <li>Ogni tentativo di scalare finisce con il costo per acquisto raddoppiato.</li>
                <li class="last">Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi. <strong>Questo è il punto che abbiamo eliminato.</strong></li>
            </ol>
        </div>
    </section>

    <section class="sec--paths">
        <div class="wrap">
            <p class="crumb"><b>02</b> servizi</p>
            <h2 class="h2">Scegli il tuo caso. Ognuno ha la sua garanzia.</h2>
            <table class="svc stack">
                <thead><tr><th scope="col">Per chi</th><th scope="col">Cosa promettiamo</th><th scope="col">In breve</th><th scope="col">Link</th></tr></thead>
                <tbody>
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'marketing')
                    <tr>
                        <td>{{ $s['nav'] }}</td>
                        <td class="t">{{ strip_tags($s['title']) }}</td>
                        <td class="mono">{{ $s['nav_note'] }}</td>
                        <td><a href="{{ route('servizi.show', $slug) }}">Vedi il servizio &raquo;</a></td>
                    </tr>
                @endforeach
                    <tr>
                        <td>Sviluppo su misura</td>
                        <td class="t">Funnel custom, ticketing per eventi, e-commerce Shopify o 100% custom.</td>
                        <td class="mono">—</td>
                        <td><a href="{{ route('servizi') }}">Vedi tutti i servizi &raquo;</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="sec--cases">
        <div class="wrap">
            <p class="crumb"><b>03</b> risultati</p>
            <h2 class="h2">Risultati con nome, cognome e sito.</h2>
            <p style="font-size:22px;max-width:56ch">Niente «+300%» senza contesto: brand, periodo, cifra. Apri i siti e controlla.</p>
            <div class="cases">
                @foreach ($cases as $case)
                    <article class="case">
                        <h3>{{ $case['name'] }}</h3>
                        <p class="what">{{ $case['what'] }} — <span class="mono">{{ $case['service'] }}</span></p>
                        <p class="val">{{ $case['headline']['value'] }}</p>
                        <p class="lbl">{{ $case['headline']['label'] }}</p>
                        <table>
                            @foreach (array_slice($case['rows'], 0, 3) as [$k, $v])
                                <tr><td>{{ $k }}</td><td class="n">{{ $v }}</td></tr>
                            @endforeach
                        </table>
                        <a href="{{ $case['url'] }}" target="_blank" rel="noopener">{{ $case['domain'] }} [link esterno]</a>
                    </article>
                @endforeach
            </div>
            <p style="margin-top:18px"><a href="{{ route('risultati') }}" style="display:inline-flex;align-items:center;min-height:44px">Leggi i casi completi &raquo;</a></p>
        </div>
    </section>

    <section class="sec--guarantee">
        <div class="wrap">
            <p class="crumb"><b>04</b> garanzia</p>
            <p class="guar__num" aria-hidden="true">+25%</p>
            <h2 class="h2">Se non portiamo il +25%, la fee te la ridiamo.</h2>
            <p class="guar__body">Per gli e-commerce, rimborso totale dopo 90 giorni. Per la lead generation, lavoriamo gratis finché non ci arriviamo. Le condizioni le trovi scritte prima di firmare, non dopo.</p>
            <p><a class="btn" href="{{ route('garanzia') }}">Leggi la garanzia</a></p>
        </div>
    </section>

    <section class="sec--close">
        <div class="wrap">
            <p class="crumb"><b>05</b> audit gratuito</p>
            <h2 class="h2">Almeno 10 errori nel tuo account. Trovati prima della call, gratis.</h2>
            <p class="close__sub">Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget. Valore 340 €, per te zero.</p>
            <p><a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito &raquo;</a></p>
            <p class="ps"><b>P.S.</b> Riassunto per chi è arrivato qui scorrendo: ti mostriamo almeno 10 errori gratis. Se poi lavoriamo insieme e il ROAS non sale del 25% in 90 giorni, la fee te la ridiamo. L’unico modo per perderci è continuare a pagare chi non garantisce niente.</p>
        </div>
    </section>

</main>

<footer class="foot">
    <div class="wrap">
        <table class="stack">
            <thead><tr><th scope="col">Marketing con garanzia</th><th scope="col">Sviluppo su misura</th><th scope="col">Agenzia</th></tr></thead>
            <tbody>
                <tr>
                    <td><nav aria-label="Marketing con garanzia"><ul>
                        @foreach ($services as $slug => $s)
                            @continue($s['group'] !== 'marketing')
                            <li><a href="{{ route('servizi.show', $slug) }}">{{ $s['nav'] }}</a></li>
                        @endforeach
                    </ul></nav></td>
                    <td><nav aria-label="Sviluppo su misura"><ul>
                        @foreach ($services as $slug => $s)
                            @continue($s['group'] !== 'sviluppo')
                            <li><a href="{{ route('servizi.show', $slug) }}">{{ $s['nav'] }}</a></li>
                        @endforeach
                    </ul></nav></td>
                    <td><nav aria-label="Agenzia"><ul>
                        <li><a href="{{ route('risultati') }}">Risultati</a></li>
                        <li><a href="{{ route('garanzia') }}">Garanzia</a></li>
                        <li><a href="{{ route('audit') }}">Audit gratuito</a></li>
                        <li><a href="{{ route('preventivo') }}">Preventivo sviluppo</a></li>
                    </ul></nav></td>
                </tr>
            </tbody>
        </table>
        <p class="foot__legal">© {{ date('Y') }} Produce a Value — <a href="{{ route('privacy') }}">Privacy</a> — I nomi dei brand citati appartengono ai rispettivi proprietari.</p>
    </div>
</footer>


<script>
    requestAnimationFrame(() => document.querySelectorAll('[data-enter]').forEach(el => el.classList.add('is-in')));
</script>
</body>
</html>
