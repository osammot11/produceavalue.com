{{--
    Variante estetica: DARK MODE UI.
    Stessi contenuti della home (config/pav.php), solo lo stile cambia.
    Interfaccia scura da prodotto digitale: superfici a strati, bordi 1px, Inter + Geist Mono,
    accento arancio #FF3D00 con glow leggero, card che si illuminano dove passa il mouse.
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
    <title>Dark Mode UI — Produce a Value</title>
    <meta name="theme-color" content="#0B0B0C">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Geist+Mono:wght@400;500&display=swap">
    <style>
        :root {
            --bg: #0B0B0C;
            --s1: #141416;
            --s2: #1B1B1E;
            --line: rgba(255,255,255,.08);
            --line2: rgba(255,255,255,.14);
            --text: #EDEDED;
            --muted: #A1A1A6;
            --dim: #8A8A90;
            --accent: #FF3D00;
            --accent-soft: rgba(255,61,0,.14);
            --pad: clamp(16px, 4vw, 48px);
            --max: 1200px;
            --sans: "Inter", ui-sans-serif, system-ui, sans-serif;
            --mono: "Geist Mono", ui-monospace, monospace;
            --ease: cubic-bezier(.2, .7, .2, 1);
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; color-scheme: dark; }
        body { margin: 0; background: var(--bg); color: var(--text); font: 400 16px/1.6 var(--sans); -webkit-font-smoothing: antialiased; }
        a { color: inherit; }
        h1, h2, h3, p, ol, ul, dl, dd { margin: 0; padding: 0; }
        ol, ul { list-style: none; }
        :focus-visible { outline: 2px solid var(--accent); outline-offset: 3px; border-radius: 6px; }
        .skip { position: absolute; left: var(--pad); top: -60px; background: var(--text); color: var(--bg); padding: 10px 14px; z-index: 100; border-radius: 8px; }
        .skip:focus { top: 12px; }
        .wrap { width: 100%; max-width: calc(var(--max) + var(--pad) * 2); margin: 0 auto; padding: 0 var(--pad); }

        .badge { display: inline-flex; align-items: center; gap: 8px; min-height: 28px; padding: 6px 12px; text-align: left; border: 1px solid var(--line2); border-radius: 999px; background: var(--s1); font: 500 13px/1.3 var(--sans); color: var(--muted); }
        .badge i { width: 6px; height: 6px; border-radius: 50%; background: var(--accent); box-shadow: 0 0 10px var(--accent); }
        .eyebrow { font: 500 12px/1 var(--mono); text-transform: uppercase; letter-spacing: .08em; color: var(--dim); }
        kbd { font: 500 12px/1 var(--mono); color: var(--muted); border: 1px solid var(--line2); border-bottom-width: 2px; border-radius: 5px; padding: 3px 6px; background: var(--s2); }

        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 10px; min-height: 44px; padding: 0 18px; border-radius: 10px; text-decoration: none; font: 600 15px/1 var(--sans); transition: background .2s, box-shadow .2s, transform .1s, border-color .2s; }
        .btn--primary { background: var(--accent); color: #fff; box-shadow: 0 0 0 1px rgba(255,255,255,.12) inset, 0 8px 28px -8px rgba(255,61,0,.6); }
        .btn--primary:hover { background: #FF5420; box-shadow: 0 0 0 1px rgba(255,255,255,.2) inset, 0 10px 36px -6px rgba(255,61,0,.8); }
        .btn--ghost { border: 1px solid var(--line2); background: var(--s1); color: var(--text); }
        .btn--ghost:hover { background: var(--s2); border-color: rgba(255,255,255,.24); }
        .btn:active { transform: translateY(1px); }
        .btn svg { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 2; transition: transform .2s var(--ease); }
        .btn:hover svg { transform: translateX(2px); }
        .link { display: inline-flex; align-items: center; gap: 6px; min-height: 44px; color: var(--muted); text-decoration: none; font-weight: 500; transition: color .2s; }
        .link:hover { color: var(--text); }
        .link svg { width: 14px; height: 14px; fill: none; stroke: currentColor; stroke-width: 2; transition: transform .2s; }
        .link:hover svg { transform: translate(2px, -2px); }

        /* glow card */
        .card { position: relative; background: var(--s1); border: 1px solid var(--line); border-radius: 16px; overflow: hidden; isolation: isolate; transition: border-color .25s, transform .25s var(--ease); }
        .card::before { content: ""; position: absolute; inset: 0; z-index: -1; background: radial-gradient(420px circle at var(--mx, 50%) var(--my, -20%), rgba(255,61,0,.12), transparent 45%); opacity: 0; transition: opacity .3s; }
        .card:hover { border-color: var(--line2); }
        .card:hover::before { opacity: 1; }
        a.card:hover { transform: translateY(-2px); }

        /* nav */
        .nav { position: sticky; top: 0; z-index: 50; background: rgba(11,11,12,.72); backdrop-filter: blur(14px) saturate(1.3); -webkit-backdrop-filter: blur(14px) saturate(1.3); border-bottom: 1px solid var(--line); }
        .nav__bar { display: flex; align-items: center; justify-content: space-between; height: 64px; gap: 16px; }
        .mark { display: inline-flex; align-items: center; gap: 10px; text-decoration: none; font-weight: 600; letter-spacing: -.01em; }
        .mark b { display: grid; place-items: center; width: 26px; height: 26px; border-radius: 7px; background: linear-gradient(140deg, #FF6A33, var(--accent)); font: 700 11px/1 var(--sans); color: #fff; box-shadow: 0 0 16px rgba(255,61,0,.5); }
        .nav__links { display: flex; align-items: center; gap: 4px; }
        .nav__links .item { display: inline-flex; align-items: center; min-height: 44px; padding: 0 12px; color: var(--muted); text-decoration: none; font-size: 14px; font-weight: 500; border-radius: 8px; transition: color .2s, background .2s; }
        .nav__links .item:hover { color: var(--text); background: var(--s1); }
        .nav .btn { min-height: 36px; font-size: 14px; margin-left: 10px; }

        /* sections */
        main > section { position: relative; padding: clamp(80px, 12vh, 128px) 0; border-top: 1px solid var(--line); }
        main > section.hero { border-top: 0; }
        @media (min-width: 900px) and (min-height: 700px) {
            main > section { min-height: 100svh; display: flex; align-items: center; }
            main > section.hero { min-height: calc(100svh - 64px); padding: clamp(32px, 5vh, 56px) 0; }
        }
        .sec__head { max-width: 720px; margin-bottom: clamp(36px, 6vh, 64px); }
        .sec__title { font: 600 clamp(32px, 3.8vw, 52px)/1.08 var(--sans); letter-spacing: -.035em; margin-top: 16px; }
        .sec__title span { color: var(--dim); }
        .sec__lead { color: var(--muted); margin-top: 16px; max-width: 52ch; font-size: 17px; }

        /* hero */
        .hero { overflow: hidden; }
        .hero::before { content: ""; position: absolute; inset: 0; pointer-events: none; background:
            radial-gradient(600px 300px at 50% -60px, rgba(255,61,0,.22), transparent 70%),
            linear-gradient(var(--line) 1px, transparent 1px) 0 0 / 64px 64px,
            linear-gradient(90deg, var(--line) 1px, transparent 1px) 0 0 / 64px 64px;
            -webkit-mask-image: radial-gradient(ellipse 70% 70% at 50% 0%, #000 30%, transparent 75%); mask-image: radial-gradient(ellipse 70% 70% at 50% 0%, #000 30%, transparent 75%); }
        .hero .wrap { position: relative; display: flex; flex-direction: column; align-items: center; text-align: center; }
        .hero__title { font: 600 clamp(42px, min(6.2vw, 9.4vh), 84px)/1.02 var(--sans); letter-spacing: -.045em; margin: 24px 0 20px; max-width: 16ch; background: linear-gradient(180deg, #fff 30%, #A9A9AE); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .hero__title em { font-style: normal; display: block; background: linear-gradient(90deg, #FF8A5C, var(--accent)); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .hero__sub { color: var(--muted); font-size: clamp(16px, 1.3vw, 18px); max-width: 56ch; }
        .hero__actions { display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 12px; margin-top: 30px; }
        .hero__hint { margin-top: 14px; font-size: 13px; color: var(--dim); display: flex; align-items: center; gap: 6px; }
        .panel { width: 100%; max-width: 980px; margin-top: clamp(32px, 5vh, 52px); text-align: left; }
        .panel__bar { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 12px 16px; border-bottom: 1px solid var(--line); font: 500 13px/1 var(--mono); color: var(--dim); }
        .panel__dots { display: flex; gap: 6px; } .panel__dots i { width: 10px; height: 10px; border-radius: 50%; background: var(--s2); border: 1px solid var(--line2); }
        .panel__live { display: inline-flex; align-items: center; gap: 6px; color: var(--muted); }
        .panel__live i { width: 6px; height: 6px; border-radius: 50%; background: #3DDC84; box-shadow: 0 0 8px #3DDC84; }
        .panel dl { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .panel dl div { padding: 18px 20px; border-right: 1px solid var(--line); }
        .panel dl div:last-child { border-right: 0; }
        .panel dd { font: 500 clamp(22px, 2.2vw, 30px)/1.1 var(--mono); letter-spacing: -.02em; }
        .panel dl div:first-child dd { color: var(--accent); text-shadow: 0 0 22px rgba(255,61,0,.45); }
        .panel dt { font-size: 13px; color: var(--dim); margin-top: 6px; }

        .js [data-enter] .wrap > * { opacity: 0; transform: translateY(10px); filter: blur(4px); }
        .js .is-in[data-enter] .wrap > * { opacity: 1; transform: none; filter: none; transition: opacity .7s var(--ease), transform .7s var(--ease), filter .7s var(--ease); }
        .js .is-in[data-enter] .wrap > *:nth-child(2) { transition-delay: .06s; }
        .js .is-in[data-enter] .wrap > *:nth-child(3) { transition-delay: .12s; }
        .js .is-in[data-enter] .wrap > *:nth-child(4) { transition-delay: .18s; }
        .js .is-in[data-enter] .wrap > *:nth-child(5) { transition-delay: .24s; }
        .js .is-in[data-enter] .wrap > *:nth-child(6) { transition-delay: .3s; }

        /* pain */
        .pain { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.3fr); gap: clamp(32px, 5vw, 72px); align-items: start; }
        .pain__list { display: grid; gap: 10px; }
        .pain__item { display: grid; grid-template-columns: 36px minmax(0, 1fr); gap: 14px; align-items: start; padding: 16px 18px; }
        .pain__n { display: grid; place-items: center; width: 28px; height: 28px; border-radius: 7px; border: 1px solid var(--line2); background: var(--s2); font: 500 13px/1 var(--mono); color: var(--muted); }
        .pain__item p { color: #D4D4D8; }
        .pain__item--last { border-color: rgba(255,61,0,.35); background: linear-gradient(180deg, rgba(255,61,0,.08), var(--s1)); }
        .pain__item--last .pain__n { background: var(--accent-soft); border-color: rgba(255,61,0,.5); color: #FF8A5C; }
        .pain__item--last strong { color: var(--text); font-weight: 600; }

        /* paths */
        .paths { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
        .path { display: flex; flex-direction: column; min-height: 260px; padding: 24px; text-decoration: none; }
        .path__icon { display: grid; place-items: center; width: 40px; height: 40px; border-radius: 10px; border: 1px solid var(--line2); background: var(--s2); }
        .path__icon svg { width: 20px; height: 20px; fill: none; stroke: var(--accent); stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .path__for { margin-top: 20px; font: 500 12px/1 var(--mono); text-transform: uppercase; letter-spacing: .08em; color: var(--dim); }
        .path__title { font: 600 21px/1.25 var(--sans); letter-spacing: -.02em; margin-top: 10px; }
        .path__note { color: var(--muted); font-size: 14px; margin-top: 8px; }
        .path__go { margin-top: auto; padding-top: 20px; display: flex; align-items: center; justify-content: space-between; font-size: 14px; color: var(--muted); font-weight: 500; }
        .path:hover .path__go { color: var(--text); }
        .path__go svg { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 2; transition: transform .2s var(--ease); }
        .path:hover .path__go svg { transform: translateX(3px); }
        .dev { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px 24px; margin-top: 14px; padding: 18px 24px; text-decoration: none; }
        .dev span:nth-child(2) { color: var(--muted); flex: 1; min-width: 220px; }

        /* cases */
        .cases { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
        .case { padding: 24px; display: flex; flex-direction: column; overflow-wrap: anywhere; }
        .case__head { display: flex; justify-content: space-between; align-items: center; gap: 12px; }
        .case__name { font: 600 17px/1.3 var(--sans); }
        .case__svc { font: 500 11px/1 var(--mono); color: var(--muted); border: 1px solid var(--line2); border-radius: 999px; padding: 6px 9px; white-space: nowrap; }
        .case__what { color: var(--dim); font-size: 14px; margin-top: 4px; }
        .case__value { display: block; font: 500 clamp(36px, 3.8vw, 52px)/1 var(--mono); letter-spacing: -.04em; margin-top: 26px; }
        .case__label { display: block; color: var(--muted); font-size: 14px; margin-top: 8px; }
        .case__rows { margin-top: 20px; border-top: 1px solid var(--line); }
        .case__rows div { display: flex; justify-content: space-between; gap: 12px; padding: 10px 0; border-bottom: 1px solid var(--line); font-size: 14px; }
        .case__rows dt { color: var(--dim); }
        .case__rows dd { font: 500 13px/1.6 var(--mono); text-align: right; }
        .case .link { margin-top: 8px; align-self: flex-start; font-size: 14px; }
        .cases__more { margin-top: 28px; }

        /* guarantee */
        .guar { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: clamp(32px, 5vw, 72px); align-items: center; }
        .meter { padding: 32px; }
        .meter__top { display: flex; justify-content: space-between; align-items: center; font: 500 13px/1 var(--mono); color: var(--dim); }
        .meter__big { font: 600 clamp(80px, 10vw, 140px)/1 var(--sans); letter-spacing: -.06em; margin: 22px 0 18px; background: linear-gradient(180deg, #FF8A5C, var(--accent)); -webkit-background-clip: text; background-clip: text; color: transparent; filter: drop-shadow(0 0 30px rgba(255,61,0,.35)); }
        .meter__track { height: 8px; border-radius: 99px; background: var(--s2); border: 1px solid var(--line); overflow: hidden; }
        .meter__fill { height: 100%; width: 100%; border-radius: 99px; background: linear-gradient(90deg, #FF8A5C, var(--accent)); box-shadow: 0 0 16px rgba(255,61,0,.6); }
        .meter__legend { display: flex; justify-content: space-between; margin-top: 10px; font: 500 12px/1 var(--mono); color: var(--dim); }
        .guar__body { color: var(--muted); font-size: 17px; margin: 18px 0 28px; max-width: 48ch; }

        /* close */
        .close { text-align: center; display: flex; flex-direction: column; align-items: center; }
        .close__card { width: 100%; max-width: 920px; padding: clamp(36px, 5vw, 64px) clamp(20px, 4vw, 56px); }
        .close__card::after { content: ""; position: absolute; left: 50%; top: 0; width: 60%; height: 1px; transform: translateX(-50%); background: linear-gradient(90deg, transparent, var(--accent), transparent); }
        .close__title { font: 600 clamp(32px, 4.4vw, 60px)/1.06 var(--sans); letter-spacing: -.04em; margin: 18px auto 16px; max-width: 18ch; }
        .close__title span { display: block; color: var(--dim); }
        .close__sub { color: var(--muted); max-width: 52ch; margin: 0 auto 28px; }
        .ps { margin-top: 28px; max-width: 720px; text-align: left; padding: 18px 20px; border: 1px dashed var(--line2); border-radius: 12px; color: var(--muted); font-size: 15px; }
        .ps b { font: 500 13px/1 var(--mono); color: var(--accent); margin-right: 8px; }

        /* footer */
        .foot { border-top: 1px solid var(--line); padding: 56px 0 64px; font-size: 14px; }
        .foot__cols { display: grid; grid-template-columns: 1.4fr repeat(3, minmax(0, 1fr)); gap: 28px; }
        .foot__h { color: var(--text); font-weight: 500; margin-bottom: 10px; }
        .foot nav a { display: block; padding: 6px 0; color: var(--dim); text-decoration: none; transition: color .2s; }
        .foot nav a:hover { color: var(--text); }
        .foot__legal { display: flex; flex-wrap: wrap; gap: 8px 24px; margin-top: 48px; padding-top: 20px; border-top: 1px solid var(--line); color: var(--dim); font-size: 13px; }

        @media (max-width: 899px) {
            .nav__links .item { display: none; }
            .pain, .guar, .cases { grid-template-columns: minmax(0, 1fr); }
            .paths { grid-template-columns: minmax(0, 1fr); }
            .path { min-height: 0; }
            .panel dl { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .panel dl div:nth-child(2) { border-right: 0; }
            .panel dl div:nth-child(-n+2) { border-bottom: 1px solid var(--line); }
            .foot__cols { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 520px) {
            .hero__actions .btn { width: 100%; }
            .hero__hint, .panel__dots { display: none; }
            .badge i { flex: none; }
            .case__head { flex-direction: column; align-items: flex-start; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; animation: none !important; }
            .js [data-enter] .wrap > * { opacity: 1; transform: none; filter: none; }
        }
    </style>
    <script>document.documentElement.classList.add('js');</script>
</head>
<body>
<a class="skip" href="#contenuto">Vai al contenuto</a>

<header class="nav">
    <div class="wrap nav__bar">
        <a class="mark" href="{{ route('home') }}" aria-label="Produce a Value, home"><b>PAV</b>Produce a Value</a>
        <nav class="nav__links" aria-label="Principale">
            <a class="item" href="{{ route('servizi') }}">Servizi</a>
            <a class="item" href="{{ route('risultati') }}">Risultati</a>
            <a class="item" href="{{ route('garanzia') }}">Garanzia</a>
            <a class="btn btn--primary" href="{{ route('audit') }}">Audit gratuito</a>
        </nav>
    </div>
</header>

<main id="contenuto">

    <section class="hero" data-enter>
        <div class="wrap">
            <span class="badge"><i aria-hidden="true"></i>Performance marketing per e-commerce e lead generation</span>
            <h1 class="hero__title">+25% di ROAS in 90&nbsp;giorni. <em>O ti ridiamo la fee.</em></h1>
            <p class="hero__sub">Gestiamo Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è salito almeno del 25%, rimborsiamo tutto il costo agenzia. Scritto nel contratto.</p>
            <div class="hero__actions">
                <a class="btn btn--primary" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
                <a class="btn btn--ghost" href="{{ route('risultati') }}">Guarda i risultati</a>
            </div>
            <div class="panel card" data-glow>
                <div class="panel__bar">
                    <span class="panel__dots" aria-hidden="true"><i></i><i></i><i></i></span>
                    <span>concord-supply · primi 6 mesi</span>
                    <span class="panel__live"><i aria-hidden="true"></i>nessun NDA</span>
                </div>
                <dl aria-label="Risultati Concord Supply, primi 6 mesi">
                    <div><dd>$870.740</dd><dt>revenue in 6 mesi</dt></div>
                    <div><dd>37</dd><dt>ROAS globale</dt></div>
                    <div><dd>55%</dd><dt>utile netto ante imposte</dt></div>
                    <div><dd>$1,7 mln</dd><dt>previsione primo anno</dt></div>
                </dl>
            </div>
        </div>
    </section>

    <section class="sec--pain">
        <div class="wrap pain">
            <div>
                <p class="eyebrow">Il problema</p>
                <h2 class="sec__title">Il tuo budget pubblicitario sta pagando <span>gli errori di qualcun altro.</span></h2>
            </div>
            <ol class="pain__list">
                <li class="pain__item card" data-glow><span class="pain__n">A</span><p>Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.</p></li>
                <li class="pain__item card" data-glow><span class="pain__n">B</span><p>Le creatività girano da mesi. Il CPM sale, il CTR scende, e la risposta è sempre «alziamo il budget».</p></li>
                <li class="pain__item card" data-glow><span class="pain__n">C</span><p>Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.</p></li>
                <li class="pain__item card" data-glow><span class="pain__n">D</span><p>Ogni tentativo di scalare finisce con il costo per acquisto raddoppiato.</p></li>
                <li class="pain__item pain__item--last card" data-glow><span class="pain__n">E</span><p>Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi. <strong>Questo è il punto che abbiamo eliminato.</strong></p></li>
            </ol>
        </div>
    </section>

    <section class="sec--paths">
        <div class="wrap">
            <header class="sec__head">
                <p class="eyebrow">Servizi</p>
                <h2 class="sec__title">Scegli il tuo caso. <span>Ognuno ha la sua garanzia.</span></h2>
            </header>
            @php
                $icons = [
                    '<path d="M4 6h16l-2 9H6L4 6zM9 20a1 1 0 100-2 1 1 0 000 2zM17 20a1 1 0 100-2 1 1 0 000 2z"/>',
                    '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a1 1 0 01-1 1A16 16 0 014 5a1 1 0 011-1z"/>',
                    '<path d="M4 7l8-4 8 4-8 4-8-4zM4 12l8 4 8-4M4 17l8 4 8-4"/>',
                ];
                $i = 0;
            @endphp
            <ul class="paths">
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'marketing')
                    <li>
                        <a class="path card" data-glow href="{{ route('servizi.show', $slug) }}">
                            <span class="path__icon" aria-hidden="true"><svg viewBox="0 0 24 24">{!! $icons[$i++ % 3] !!}</svg></span>
                            <span class="path__for">{{ $s['nav'] }}</span>
                            <span class="path__title">{{ strip_tags($s['title']) }}</span>
                            <span class="path__note">{{ $s['nav_note'] }}</span>
                            <span class="path__go">Vedi il servizio <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <a class="dev card link" data-glow href="{{ route('servizi') }}">
                <span class="eyebrow">Sviluppo su misura</span>
                <span>Funnel custom, ticketing per eventi, e-commerce Shopify o 100% custom.</span>
                <span>Vedi tutti i servizi →</span>
            </a>
        </div>
    </section>

    <section class="sec--cases">
        <div class="wrap">
            <header class="sec__head">
                <p class="eyebrow">Risultati</p>
                <h2 class="sec__title">Risultati con nome, cognome e sito.</h2>
                <p class="sec__lead">Niente «+300%» senza contesto: brand, periodo, cifra. Apri i siti e controlla.</p>
            </header>
            <div class="cases">
                @foreach ($cases as $case)
                    <article class="case card" data-glow>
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
                        <a class="link" href="{{ $case['url'] }}" target="_blank" rel="noopener">{{ $case['domain'] }} <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17L17 7M8 7h9v9"/></svg></a>
                    </article>
                @endforeach
            </div>
            <p class="cases__more"><a class="btn btn--ghost" href="{{ route('risultati') }}">Leggi i casi completi</a></p>
        </div>
    </section>

    <section class="sec--guarantee">
        <div class="wrap guar">
            <div class="meter card" data-glow aria-hidden="true">
                <div class="meter__top"><span>garanzia.contratto</span><kbd>90 giorni</kbd></div>
                <p class="meter__big">+25%</p>
                <div class="meter__track"><div class="meter__fill"></div></div>
                <div class="meter__legend"><span>ROAS globale</span><span>o la fee torna a te</span></div>
            </div>
            <div>
                <p class="eyebrow">Garanzia</p>
                <h2 class="sec__title">Se non portiamo il +25%, <span>la fee te la ridiamo.</span></h2>
                <p class="guar__body">Per gli e-commerce, rimborso totale dopo 90 giorni. Per la lead generation, lavoriamo gratis finché non ci arriviamo. Le condizioni le trovi scritte prima di firmare, non dopo.</p>
                <a class="btn btn--ghost" href="{{ route('garanzia') }}">Leggi la garanzia</a>
            </div>
        </div>
    </section>

    <section class="sec--close">
        <div class="wrap close">
            <div class="close__card card" data-glow>
                <span class="badge"><i aria-hidden="true"></i>Audit gratuito · valore 340 €</span>
                <h2 class="close__title">Almeno 10 errori nel tuo account. <span>Trovati prima della call, gratis.</span></h2>
                <p class="close__sub">Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget. Valore 340 €, per te zero.</p>
                <a class="btn btn--primary" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
            </div>
            <p class="ps"><b>P.S.</b>Riassunto per chi è arrivato qui scorrendo: ti mostriamo almeno 10 errori gratis. Se poi lavoriamo insieme e il ROAS non sale del 25% in 90 giorni, la fee te la ridiamo. L’unico modo per perderci è continuare a pagare chi non garantisce niente.</p>
        </div>
    </section>

</main>

<footer class="foot">
    <div class="wrap">
        <div class="foot__cols">
            <div><a class="mark" href="{{ route('home') }}"><b>PAV</b>Produce a Value</a></div>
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
    document.querySelectorAll('[data-glow]').forEach(el => el.addEventListener('pointermove', e => {
        const r = el.getBoundingClientRect();
        el.style.setProperty('--mx', (e.clientX - r.left) + 'px');
        el.style.setProperty('--my', (e.clientY - r.top) + 'px');
    }));
</script>
</body>
</html>
