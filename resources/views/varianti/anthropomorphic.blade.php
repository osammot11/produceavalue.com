{{--
    Variante estetica: ANTHROPOMORPHIC.
    Stessi contenuti della home (config/pav.php), solo lo stile cambia.
    L'interfaccia come personaggi: card, bottoni e numeri hanno occhi (che seguono il mouse
    e sbattono le palpebre) e bocche con espressioni diverse. Mascotte arancio "+25%".
    Fredoka per i titoli, Nunito per il testo. Facce sempre fuori dal testo.
--}}
@php
    $services = config('pav.services');
    $cases = config('pav.cases');
    $mouths = [
        'happy'   => 'M7 9 Q16 21 25 9',
        'smile'   => 'M8 11 Q16 18 24 11',
        'worried' => 'M8 16 Q16 9 24 16',
        'angry'   => 'M9 14 L23 14',
        'shocked' => 'M16 8 a5 6 0 1 0 0.01 0',
        'bored'   => 'M10 13 L22 13',
        'grin'    => 'M7 8 L25 8 Q16 22 7 8 Z',
    ];
    /* volto: espressione, sopracciglia */
    $face = function (string $mood, string $size = 'm', bool $wink = false) use ($mouths) {
        $closed = in_array($mood, ['happy'], true);
        $eye = $closed ? '<i class="eye eye--closed"></i>' : '<i class="eye"><b></b></i>';
        $right = $wink ? '<i class="eye eye--closed"></i>' : $eye;
        $fill = in_array($mood, ['shocked', 'grin'], true) ? ' class="fill"' : '';
        return '<span class="face face--'.$mood.' face--'.$size.'" aria-hidden="true">'
            .'<span class="brows"><i></i><i></i></span>'
            .'<span class="eyes">'.$eye.$right.'</span>'
            .'<svg class="mouth" viewBox="0 0 32 24"><path'.$fill.' d="'.$mouths[$mood].'"/></svg>'
            .'</span>';
    };
    $painMoods = ['worried', 'angry', 'bored', 'shocked'];
    $pathColors = ['var(--orange)', 'var(--sky)', 'var(--pink)'];
    $caseColors = ['var(--sun)', 'var(--mint)', 'var(--sky)', 'var(--pink)'];
@endphp
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Anthropomorphic — Produce a Value</title>
    <meta name="theme-color" content="#FFF6EA">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Nunito:wght@500;700;800&display=swap">
    <style>
        :root {
            --cream: #FFF6EA;
            --ink: #1F1A17;
            --soft: #5C524B;
            --orange: #FF3D00;
            --sun: #FFC93C;
            --sky: #7CCBFF;
            --mint: #74E0AE;
            --pink: #FFA8CB;
            --white: #FFFFFF;
            --pad: clamp(16px, 4vw, 52px);
            --max: 1220px;
            --head: "Fredoka", system-ui, sans-serif;
            --body: "Nunito", system-ui, sans-serif;
            --bd: 3px solid var(--ink);
            --bounce: cubic-bezier(.34, 1.56, .64, 1);
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body { margin: 0; background: var(--cream); color: var(--ink); font: 500 18px/1.55 var(--body); -webkit-font-smoothing: antialiased; overflow-x: hidden; }
        a { color: inherit; }
        h1, h2, h3, p, ol, ul, dl, dd { margin: 0; padding: 0; }
        ol, ul { list-style: none; }
        :focus-visible { outline: 3px solid var(--ink); outline-offset: 4px; border-radius: 12px; }
        .skip { position: absolute; left: var(--pad); top: -60px; background: var(--ink); color: #fff; padding: 10px 14px; z-index: 100; border-radius: 10px; }
        .skip:focus { top: 12px; }
        .wrap { width: 100%; max-width: calc(var(--max) + var(--pad) * 2); margin: 0 auto; padding: 0 var(--pad); }

        /* ---------- the face ---------- */
        .face { --s: 56px; position: relative; display: inline-flex; flex-direction: column; align-items: center; width: var(--s); flex: none; }
        .face--s { --s: 40px; } .face--l { --s: 96px; } .face--xl { --s: 150px; }
        .eyes { display: flex; gap: calc(var(--s) * .14); }
        .eye { position: relative; display: block; width: calc(var(--s) * .3); height: calc(var(--s) * .3); border-radius: 50%; background: var(--white); border: max(2px, calc(var(--s) * .045)) solid var(--ink); overflow: hidden; animation: blink 5.2s infinite; transform-origin: center 60%; }
        .eyes .eye:nth-child(2) { animation-delay: .04s; }
        .eye b { position: absolute; left: 50%; top: 50%; width: 46%; height: 46%; margin: -23% 0 0 -23%; border-radius: 50%; background: var(--ink); transform: translate(var(--px, 0), var(--py, 0)); transition: transform .12s ease-out; }
        .eye b::after { content: ""; position: absolute; top: 18%; left: 22%; width: 30%; height: 30%; border-radius: 50%; background: #fff; }
        .eye--closed { background: none; border: 0; border-radius: 0; animation: none; height: calc(var(--s) * .3); }
        .eye--closed::before { content: ""; position: absolute; left: 0; right: 0; top: 30%; height: 60%; border: max(2px, calc(var(--s) * .05)) solid var(--ink); border-bottom: 0; border-radius: 99px 99px 0 0; }
        @keyframes blink { 0%, 94%, 100% { transform: scaleY(1); } 96.5% { transform: scaleY(.08); } }
        .mouth { width: calc(var(--s) * .5); height: calc(var(--s) * .36); margin-top: calc(var(--s) * .02); overflow: visible; }
        .mouth path { fill: none; stroke: var(--ink); stroke-width: 2.6; stroke-linecap: round; stroke-linejoin: round; }
        .mouth path.fill { fill: var(--ink); }
        .face--grin .mouth path.fill { fill: #7A1F12; }
        .brows { position: absolute; top: calc(var(--s) * -.14); display: flex; gap: calc(var(--s) * .2); opacity: 0; }
        .brows i { display: block; width: calc(var(--s) * .22); height: max(2px, calc(var(--s) * .05)); border-radius: 9px; background: var(--ink); }
        .face--worried .brows, .face--angry .brows, .face--shocked .brows { opacity: 1; }
        .face--worried .brows i:first-child { transform: rotate(-16deg); } .face--worried .brows i:last-child { transform: rotate(16deg); }
        .face--angry .brows i:first-child { transform: rotate(22deg) translateY(3px); } .face--angry .brows i:last-child { transform: rotate(-22deg) translateY(3px); }
        .face--shocked .brows { top: calc(var(--s) * -.22); }
        .face--bored .eye::after { content: ""; position: absolute; inset: 0 0 50% 0; background: var(--lid, var(--white)); border-bottom: 2px solid var(--ink); z-index: 1; }
        .cheeks { position: absolute; top: calc(var(--s) * .32); left: -8%; right: -8%; display: flex; justify-content: space-between; pointer-events: none; }
        .cheeks i { width: calc(var(--s) * .18); height: calc(var(--s) * .1); border-radius: 50%; background: rgba(255,61,0,.35); }

        /* ---------- buttons with eyes ---------- */
        .btn { position: relative; display: inline-flex; align-items: center; gap: 12px; min-height: 58px; padding: 0 26px 0 14px; background: var(--orange); color: #fff; border: var(--bd); border-radius: 999px; box-shadow: 0 5px 0 var(--ink); text-decoration: none; font: 600 19px/1 var(--head); transition: transform .2s var(--bounce), box-shadow .2s; }
        .btn .face { --s: 34px; }
        .btn .eye { border-width: 2px; }
        .btn .mouth path { stroke: var(--ink); }
        .btn__face { display: grid; place-items: center; width: 42px; height: 42px; border-radius: 50%; background: var(--sun); border: 2px solid var(--ink); padding-top: 6px; }
        .btn:hover { transform: translateY(-3px) rotate(-1.5deg); box-shadow: 0 8px 0 var(--ink); }
        .btn:active { transform: translateY(3px); box-shadow: 0 2px 0 var(--ink); }
        .btn--plain { padding: 0 24px; background: var(--white); color: var(--ink); }
        .link { display: inline-flex; align-items: center; gap: 8px; min-height: 44px; font: 600 19px/1 var(--head); text-decoration: none; border-bottom: 3px solid var(--orange); padding-bottom: 2px; transition: gap .2s var(--bounce); }
        .link:hover { gap: 14px; }

        /* ---------- nav ---------- */
        .nav { position: sticky; top: 0; z-index: 50; background: rgba(255,246,234,.92); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border-bottom: var(--bd); }
        .nav__bar { display: flex; align-items: center; justify-content: space-between; height: 76px; gap: 16px; }
        .mark { display: inline-flex; align-items: center; gap: 12px; text-decoration: none; font: 700 21px/1 var(--head); }
        .mark__blob { display: grid; place-items: center; width: 50px; height: 50px; border-radius: 46% 54% 52% 48% / 55% 45% 55% 45%; background: var(--orange); border: var(--bd); padding-top: 6px; }
        .mark__blob .face { --s: 34px; }
        .nav__links { display: flex; align-items: center; gap: 26px; }
        .nav__links > a:not(.btn) { display: inline-flex; align-items: center; min-height: 44px; font: 600 17px/1 var(--head); text-decoration: none; transition: transform .2s var(--bounce); }
        .nav__links > a:not(.btn):hover { transform: translateY(-2px) rotate(-3deg); color: var(--orange); }
        .nav .btn { min-height: 48px; font-size: 16px; }
        .nav .btn__face { width: 34px; height: 34px; padding-top: 4px; } .nav .btn .face { --s: 28px; }

        /* ---------- sections ---------- */
        main > section { position: relative; padding: clamp(80px, 12vh, 130px) 0; overflow: hidden; }
        @media (min-width: 900px) and (min-height: 700px) {
            main > section { min-height: 100svh; display: flex; align-items: center; }
            main > section.hero { min-height: calc(100svh - 76px); padding: clamp(32px, 5vh, 56px) 0; }
        }
        .tag { display: inline-flex; align-items: center; gap: 8px; font: 600 15px/1 var(--head); background: var(--white); border: var(--bd); border-radius: 999px; padding: 9px 16px; }
        .sec__title { font: 700 clamp(36px, 4.4vw, 62px)/1.04 var(--head); letter-spacing: -.01em; margin-top: 18px; max-width: 18ch; }
        .sec__title span { color: var(--orange); }
        .sec__lead { color: var(--soft); max-width: 48ch; margin-top: 16px; }

        /* ---------- hero ---------- */
        .hero__grid { display: grid; grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr); gap: clamp(32px, 4vw, 64px); align-items: center; }
        .hero__title { font: 700 clamp(44px, min(5.8vw, 9vh), 86px)/1 var(--head); letter-spacing: -.015em; margin: 20px 0 20px; }
        .hero__title span { color: var(--orange); display: block; }
        .hero__sub { color: var(--soft); font-size: clamp(17px, 1.35vw, 20px); max-width: 48ch; }
        .hero__actions { display: flex; flex-wrap: wrap; align-items: center; gap: 18px 28px; margin-top: 28px; }

        .buddy { position: relative; display: flex; flex-direction: column; align-items: center; }
        .mascot { position: relative; z-index: 2; display: grid; place-items: center; width: clamp(170px, 15vw, 220px); aspect-ratio: 1; border-radius: 48% 52% 46% 54% / 54% 46% 54% 46%; background: var(--orange); border: var(--bd); box-shadow: 0 8px 0 var(--ink); margin-bottom: -26px; animation: wobble 5s ease-in-out infinite; }
        .mascot__in { display: flex; flex-direction: column; align-items: center; gap: 4px; }
        .mascot__label { font: 700 clamp(30px, 2.6vw, 38px)/1 var(--head); color: #fff; -webkit-text-stroke: 1.5px var(--ink); paint-order: stroke fill; }
        .mascot .face { --s: 76px; }
        .arm { position: absolute; top: 58%; width: 54px; height: 16px; background: var(--orange); border: var(--bd); border-radius: 99px; z-index: -1; }
        .arm--l { left: -38px; transform: rotate(28deg); } .arm--r { right: -38px; transform: rotate(-28deg); }
        @keyframes wobble { 0%, 100% { transform: rotate(-2deg); } 50% { transform: rotate(2deg) translateY(-4px); } }
        .receipt { position: relative; width: 100%; max-width: 440px; padding: 40px 26px 22px; background: var(--white); border: var(--bd); border-radius: 26px; box-shadow: 0 8px 0 var(--ink); }
        .receipt__head { display: flex; justify-content: space-between; font: 600 15px/1.3 var(--head); color: var(--soft); }
        .receipt__num { display: block; font: 700 clamp(40px, 3.8vw, 56px)/1 var(--head); margin-top: 10px; }
        .receipt__unit { font: 700 15px/1 var(--body); color: var(--soft); }
        .receipt dl { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; margin-top: 16px; }
        .receipt dl div { background: var(--cream); border: 2px solid var(--ink); border-radius: 16px; padding: 10px 12px; }
        .receipt dd { font: 700 21px/1.1 var(--head); }
        .receipt dt { font-size: 13px; color: var(--soft); margin-top: 2px; font-weight: 700; }
        .receipt__foot { margin-top: 12px; font-size: 13px; color: var(--soft); font-weight: 700; text-align: center; }

        .js [data-enter] .hero__copy, .js [data-enter] .buddy { opacity: 0; }
        .js .is-in[data-enter] .hero__copy { animation: pop .7s var(--bounce) both; }
        .js .is-in[data-enter] .buddy { animation: pop .8s .15s var(--bounce) both; }
        @keyframes pop { from { opacity: 0; transform: translateY(30px) scale(.9); } to { opacity: 1; transform: none; } }

        /* ---------- pain: the troubled crowd ---------- */
        .sec--pain { background: var(--sun); border-top: var(--bd); border-bottom: var(--bd); }
        .crowd { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 18px; margin-top: clamp(36px, 6vh, 56px); align-items: stretch; }
        .critter { display: flex; flex-direction: column; align-items: center; text-align: center; gap: 14px; padding: 22px 16px 22px; background: var(--white); border: var(--bd); border-radius: 30px 30px 26px 26px; box-shadow: 0 6px 0 var(--ink); transition: transform .25s var(--bounce); }
        .critter:hover { transform: translateY(-6px) rotate(-1.5deg); }
        .critter__head { position: relative; display: grid; place-items: center; width: 84px; height: 84px; border-radius: 50%; border: var(--bd); background: var(--c); padding-top: 10px; flex: none; --lid: var(--c); }
        .critter__head .eye { --lid: var(--white); }
        .critter__n { position: absolute; top: -10px; right: -10px; display: grid; place-items: center; width: 30px; height: 30px; border-radius: 50%; background: var(--ink); color: #fff; font: 700 15px/1 var(--head); }
        .critter p { font-size: 16px; line-height: 1.45; }
        .critter--happy { background: var(--ink); color: #fff; }
        .critter--happy strong { color: var(--sun); }
        .critter--happy .critter__n { background: var(--orange); }

        /* ---------- paths ---------- */
        .paths { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; margin-top: clamp(36px, 6vh, 56px); }
        .path { display: flex; flex-direction: column; height: 100%; padding: 24px; background: var(--c); border: var(--bd); border-radius: 30px; box-shadow: 0 7px 0 var(--ink); text-decoration: none; transition: transform .25s var(--bounce), box-shadow .25s; }
        .path:hover { transform: translateY(-6px); box-shadow: 0 12px 0 var(--ink); }
        .path__top { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .path__face { display: grid; place-items: center; width: 74px; height: 74px; border-radius: 50%; background: var(--white); border: var(--bd); padding-top: 8px; }
        .path__for { font: 600 15px/1.2 var(--head); background: var(--white); border: 2px solid var(--ink); border-radius: 999px; padding: 7px 12px; }
        .path__title { font: 700 clamp(23px, 2vw, 29px)/1.12 var(--head); margin-top: 20px; }
        .path__note { margin-top: 8px; font-weight: 700; }
        .path__go { margin-top: auto; padding-top: 20px; font: 600 18px/1 var(--head); display: inline-flex; align-items: center; gap: 8px; }
        .path__go svg { width: 24px; height: 24px; fill: none; stroke: currentColor; stroke-width: 2.6; stroke-linecap: round; transition: transform .25s var(--bounce); }
        .path:hover .path__go svg { transform: translateX(6px); }
        .path--light { color: var(--ink); } .path--dark { color: #fff; }
        .path--dark .path__for { color: var(--ink); }
        .dev { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px 28px; margin-top: 26px; padding: 18px 26px; background: var(--white); border: 3px dashed var(--ink); border-radius: 24px; text-decoration: none; transition: transform .2s var(--bounce); }
        .dev:hover { transform: rotate(-.6deg); }
        .dev__k { font: 700 19px/1 var(--head); color: var(--orange); }
        .dev__v { flex: 1; min-width: 220px; }

        /* ---------- cases ---------- */
        .sec--cases { background: var(--white); border-top: var(--bd); border-bottom: var(--bd); }
        .cases { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; margin-top: clamp(36px, 6vh, 56px); }
        .case { display: grid; grid-template-columns: auto minmax(0, 1fr); gap: 18px; padding: 24px; background: var(--cream); border: var(--bd); border-radius: 28px; box-shadow: 0 6px 0 var(--ink); overflow-wrap: anywhere; transition: transform .25s var(--bounce); }
        .case:hover { transform: translateY(-4px); }
        .case__face { display: grid; place-items: center; width: 76px; height: 76px; border-radius: 50%; background: var(--c); border: var(--bd); padding-top: 8px; position: relative; }
        .case__name { font: 700 23px/1.1 var(--head); }
        .case__svc { display: inline-block; font: 700 12px/1 var(--body); text-transform: uppercase; letter-spacing: .05em; background: var(--ink); color: #fff; border-radius: 999px; padding: 6px 10px; margin-top: 8px; }
        .case__what { color: var(--soft); font-size: 15px; margin-top: 8px; }
        .case__value { display: block; font: 700 clamp(40px, 4vw, 58px)/1 var(--head); color: var(--orange); margin-top: 16px; -webkit-text-stroke: 1px var(--ink); }
        .case__label { display: block; font-size: 15px; font-weight: 700; margin-top: 6px; }
        .case__rows { margin-top: 14px; }
        .case__rows div { display: flex; justify-content: space-between; gap: 12px; padding: 7px 0; border-top: 2px dotted rgba(31,26,23,.3); font-size: 15px; }
        .case__rows dt { color: var(--soft); }
        .case__rows dd { font-weight: 800; text-align: right; }
        .case .link { margin-top: 10px; font-size: 17px; }

        /* ---------- guarantee: the winking buddy ---------- */
        .guar { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.15fr); gap: clamp(32px, 5vw, 72px); align-items: center; }
        .winker { justify-self: center; position: relative; display: grid; place-items: center; width: min(100%, 380px); aspect-ratio: 1; border-radius: 52% 48% 55% 45% / 47% 55% 45% 53%; background: var(--orange); border: var(--bd); box-shadow: 0 10px 0 var(--ink); animation: wobble 6s ease-in-out infinite; }
        .winker__in { display: flex; flex-direction: column; align-items: center; gap: 8px; }
        .winker .face { --s: 130px; }
        .winker__big { font: 700 clamp(56px, 6vw, 84px)/1 var(--head); color: #fff; -webkit-text-stroke: 2px var(--ink); paint-order: stroke fill; }
        .bubble { position: absolute; top: 6%; right: -6%; background: var(--white); border: var(--bd); border-radius: 22px; padding: 10px 14px; font: 600 17px/1.15 var(--head); transform: rotate(6deg); box-shadow: 0 4px 0 var(--ink); }
        .bubble::after { content: ""; position: absolute; left: 18px; bottom: -14px; width: 20px; height: 20px; background: var(--white); border-right: var(--bd); border-bottom: var(--bd); transform: rotate(45deg); }
        .guar__body { color: var(--soft); max-width: 48ch; margin: 18px 0 28px; font-size: 19px; }

        /* ---------- close ---------- */
        .sec--close { background: var(--sky); border-top: var(--bd); }
        .close { text-align: center; display: flex; flex-direction: column; align-items: center; }
        .close__faces { display: flex; gap: 10px; margin-bottom: 8px; }
        .close__faces > span { display: grid; place-items: center; width: 64px; height: 64px; border-radius: 50%; background: var(--c); border: var(--bd); padding-top: 7px; }
        .close__title { font: 700 clamp(40px, 5.4vw, 80px)/1.02 var(--head); letter-spacing: -.015em; max-width: 15ch; margin: 18px auto; }
        .close__title span { display: block; color: var(--white); -webkit-text-stroke: 2px var(--ink); paint-order: stroke fill; }
        .close__sub { max-width: 50ch; margin: 0 auto 30px; font-weight: 700; }
        .ps { display: grid; grid-template-columns: auto minmax(0, 1fr); gap: 16px; align-items: start; margin-top: clamp(48px, 8vh, 80px); max-width: 760px; text-align: left; background: var(--white); border: var(--bd); border-radius: 26px; padding: 20px 24px; box-shadow: 0 6px 0 var(--ink); font-size: 16px; }
        .ps__face { display: grid; place-items: center; width: 60px; height: 60px; border-radius: 50%; background: var(--sun); border: var(--bd); padding-top: 6px; }
        .ps b { font: 700 20px/1 var(--head); color: var(--orange); margin-right: 6px; }

        /* ---------- footer ---------- */
        .foot { background: var(--ink); color: #fff; padding: 56px 0 64px; }
        .foot__cols { display: grid; grid-template-columns: 1.3fr repeat(3, minmax(0, 1fr)); gap: 28px; }
        .foot .mark { color: #fff; }
        .foot__h { font: 600 17px/1 var(--head); color: var(--sun); margin-bottom: 12px; }
        .foot nav a { display: block; padding: 6px 0; text-decoration: none; color: rgba(255,255,255,.82); }
        .foot nav a:hover { color: var(--sun); }
        .foot__legal { display: flex; flex-wrap: wrap; gap: 8px 24px; margin-top: 44px; padding-top: 18px; border-top: 2px dashed rgba(255,255,255,.25); font-size: 14px; color: rgba(255,255,255,.7); }

        @media (max-width: 1080px) {
            .crowd { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .paths { grid-template-columns: minmax(0, 1fr); max-width: 640px; }
        }
        @media (max-width: 899px) {
            .nav__links > a:not(.btn) { display: none; }
            .hero__grid, .guar, .cases { grid-template-columns: minmax(0, 1fr); }
            .crowd { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .critter--happy { grid-column: 1 / -1; }
            .bubble { right: 0; }
            .foot__cols { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 520px) {
            .mark__name { display: none; }
            .hero__actions .btn, .close .btn { width: 100%; justify-content: center; }
            .crowd { grid-template-columns: minmax(0, 1fr); }
            .critter { flex-direction: row; text-align: left; align-items: center; }
            .case { grid-template-columns: minmax(0, 1fr); }
            .receipt dl { grid-template-columns: minmax(0, 1fr); }
            .arm { display: none; }
            .winker { width: min(100%, 280px); }
            .winker .face { --s: 90px; }
            .bubble { font-size: 15px; top: 0; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .js [data-enter] .hero__copy, .js [data-enter] .buddy { opacity: 1; }
        }
    </style>
    <script>document.documentElement.classList.add('js');</script>
</head>
<body>
<a class="skip" href="#contenuto">Vai al contenuto</a>

<header class="nav">
    <div class="wrap nav__bar">
        <a class="mark" href="{{ route('home') }}" aria-label="Produce a Value, home"><span class="mark__blob">{!! $face('smile', 's') !!}</span><span class="mark__name">Produce a Value</span></a>
        <nav class="nav__links" aria-label="Principale">
            <a href="{{ route('servizi') }}">Servizi</a>
            <a href="{{ route('risultati') }}">Risultati</a>
            <a href="{{ route('garanzia') }}">Garanzia</a>
            <a class="btn" href="{{ route('audit') }}"><span class="btn__face">{!! $face('smile', 's') !!}</span>Audit gratuito</a>
        </nav>
    </div>
</header>

<main id="contenuto">

    <section class="hero" data-enter>
        <div class="wrap hero__grid">
            <div class="hero__copy">
                <p class="tag">Performance marketing per e-commerce e lead generation</p>
                <h1 class="hero__title">+25% di ROAS in 90&nbsp;giorni. <span>O ti ridiamo la fee.</span></h1>
                <p class="hero__sub">Gestiamo Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è salito almeno del 25%, rimborsiamo tutto il costo agenzia. Scritto nel contratto.</p>
                <div class="hero__actions">
                    <a class="btn" href="{{ route('audit') }}"><span class="btn__face">{!! $face('grin', 's') !!}</span>Richiedi l’audit gratuito</a>
                    <a class="link" href="{{ route('risultati') }}">Guarda i risultati →</a>
                </div>
            </div>

            <div class="buddy">
                <div class="mascot" aria-hidden="true">
                    <span class="arm arm--l"></span><span class="arm arm--r"></span>
                    <span class="mascot__in">{!! $face('happy', 'l') !!}<span class="mascot__label">+25%</span></span>
                </div>
                <aside class="receipt" aria-label="Risultati Concord Supply, primi 6 mesi">
                    <div class="receipt__head"><span>Concord Supply</span><span>Primi 6 mesi</span></div>
                    <p><span class="receipt__num">$870.740</span><span class="receipt__unit">di revenue</span></p>
                    <dl>
                        <div><dd>37</dd><dt>ROAS globale</dt></div>
                        <div><dd>oltre $2.950</dd><dt>Ordine medio</dt></div>
                        <div><dd>55%</dd><dt>Utile netto ante imposte</dt></div>
                        <div><dd>$1,7 mln</dd><dt>Previsione primo anno</dt></div>
                    </dl>
                    <p class="receipt__foot">Brand reale · numeri pubblicabili · nessun NDA</p>
                </aside>
            </div>
        </div>
    </section>

    <section class="sec--pain">
        <div class="wrap">
            <p class="tag">Il problema</p>
            <h2 class="sec__title">Il tuo budget pubblicitario sta pagando <span>gli errori di qualcun altro.</span></h2>
            @php
                $pains = [
                    'Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.',
                    'Le creatività girano da mesi. Il CPM sale, il CTR scende, e la risposta è sempre «alziamo il budget».',
                    'Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.',
                    'Ogni tentativo di scalare finisce con il costo per acquisto raddoppiato.',
                ];
                $heads = ['var(--sky)', 'var(--pink)', 'var(--mint)', 'var(--sun)'];
            @endphp
            <ol class="crowd">
                @foreach ($pains as $i => $p)
                    <li class="critter">
                        <span class="critter__head" style="--c: {{ $heads[$i] }}"><span class="critter__n">{{ chr(65 + $i) }}</span>{!! $face($painMoods[$i]) !!}</span>
                        <p>{{ $p }}</p>
                    </li>
                @endforeach
                <li class="critter critter--happy">
                    <span class="critter__head" style="--c: var(--orange)"><span class="critter__n">E</span>{!! $face('happy') !!}</span>
                    <p>Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi. <strong>Questo è il punto che abbiamo eliminato.</strong></p>
                </li>
            </ol>
        </div>
    </section>

    <section class="sec--paths">
        <div class="wrap">
            <p class="tag">Servizi</p>
            <h2 class="sec__title">Scegli il tuo caso. <span>Ognuno ha la sua garanzia.</span></h2>
            <ul class="paths">
                @php $i = 0; $pathMoods = ['grin', 'smile', 'happy']; @endphp
                @foreach ($services as $slug => $s)
                    @continue($s['group'] !== 'marketing')
                    <li>
                        <a class="path {{ $i === 0 ? 'path--dark' : 'path--light' }}" style="--c: {{ $pathColors[$i % 3] }}" href="{{ route('servizi.show', $slug) }}">
                            <span class="path__top"><span class="path__face">{!! $face($pathMoods[$i % 3]) !!}</span><span class="path__for">{{ $s['nav'] }}</span></span>
                            <span class="path__title">{{ strip_tags($s['title']) }}</span>
                            <span class="path__note">{{ $s['nav_note'] }}</span>
                            <span class="path__go">Vedi il servizio <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span>
                        </a>
                    </li>
                    @php $i++; @endphp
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
            <p class="tag">Risultati</p>
            <h2 class="sec__title">Risultati con nome, cognome <span>e sito.</span></h2>
            <p class="sec__lead">Niente «+300%» senza contesto: brand, periodo, cifra. Apri i siti e controlla.</p>
            <div class="cases">
                @foreach (array_values($cases) as $n => $case)
                    <article class="case">
                        <span class="case__face" style="--c: {{ $caseColors[$n % 4] }}">{!! $face($n % 2 ? 'grin' : 'happy') !!}</span>
                        <div>
                            <h3 class="case__name">{{ $case['name'] }}</h3>
                            <span class="case__svc">{{ $case['service'] }}</span>
                            <p class="case__what">{{ $case['what'] }}</p>
                            <p><span class="case__value">{{ $case['headline']['value'] }}</span><span class="case__label">{{ $case['headline']['label'] }}</span></p>
                            <dl class="case__rows">
                                @foreach (array_slice($case['rows'], 0, 3) as [$k, $v])
                                    <div><dt>{{ $k }}</dt><dd>{{ $v }}</dd></div>
                                @endforeach
                            </dl>
                            <a class="link" href="{{ $case['url'] }}" target="_blank" rel="noopener">{{ $case['domain'] }} ↗</a>
                        </div>
                    </article>
                @endforeach
            </div>
            <p style="margin-top:36px"><a class="btn btn--plain" href="{{ route('risultati') }}">Leggi i casi completi</a></p>
        </div>
    </section>

    <section class="sec--guarantee">
        <div class="wrap guar">
            <div class="winker" aria-hidden="true">
                <span class="bubble">Scritto nel contratto!</span>
                <span class="winker__in">{!! $face('grin', 'xl', true) !!}<span class="winker__big">+25%</span></span>
            </div>
            <div>
                <p class="tag">Garanzia</p>
                <h2 class="sec__title">Se non portiamo il +25%, <span>la fee te la ridiamo.</span></h2>
                <p class="guar__body">Per gli e-commerce, rimborso totale dopo 90 giorni. Per la lead generation, lavoriamo gratis finché non ci arriviamo. Le condizioni le trovi scritte prima di firmare, non dopo.</p>
                <a class="btn btn--plain" href="{{ route('garanzia') }}">Leggi la garanzia</a>
            </div>
        </div>
    </section>

    <section class="sec--close">
        <div class="wrap close">
            <div class="close__faces" aria-hidden="true">
                <span style="--c: var(--sun)">{!! $face('shocked', 's') !!}</span>
                <span style="--c: var(--orange)">{!! $face('grin', 's') !!}</span>
                <span style="--c: var(--mint)">{!! $face('smile', 's') !!}</span>
            </div>
            <p class="tag">Audit gratuito · valore 340 €</p>
            <h2 class="close__title">Almeno 10 errori nel tuo account. <span>Trovati prima della call, gratis.</span></h2>
            <p class="close__sub">Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget. Valore 340 €, per te zero.</p>
            <a class="btn" href="{{ route('audit') }}"><span class="btn__face">{!! $face('grin', 's') !!}</span>Richiedi l’audit gratuito</a>
            <div class="ps">
                <span class="ps__face">{!! $face('smile', 's', true) !!}</span>
                <p><b>P.S.</b> Riassunto per chi è arrivato qui scorrendo: ti mostriamo almeno 10 errori gratis. Se poi lavoriamo insieme e il ROAS non sale del 25% in 90 giorni, la fee te la ridiamo. L’unico modo per perderci è continuare a pagare chi non garantisce niente.</p>
            </div>
        </div>
    </section>

</main>

<footer class="foot">
    <div class="wrap">
        <div class="foot__cols">
            <div><a class="mark" href="{{ route('home') }}"><span class="mark__blob">{!! $face('smile', 's') !!}</span><span>Produce a Value</span></a></div>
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
    /* gli occhi seguono il puntatore (fermi con "riduci movimento") */
    if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
        const pupils = [...document.querySelectorAll('.eye b')];
        let x = 0, y = 0, queued = false;
        const look = () => {
            queued = false;
            for (const p of pupils) {
                const r = p.parentElement.getBoundingClientRect();
                if (r.bottom < 0 || r.top > innerHeight) continue;
                const dx = x - (r.left + r.width / 2), dy = y - (r.top + r.height / 2);
                const d = Math.hypot(dx, dy) || 1, m = r.width * .22;
                p.style.setProperty('--px', (dx / d * Math.min(m, d / 12)) + 'px');
                p.style.setProperty('--py', (dy / d * Math.min(m, d / 12)) + 'px');
            }
        };
        addEventListener('pointermove', e => { x = e.clientX; y = e.clientY; if (!queued) { queued = true; requestAnimationFrame(look); } }, { passive: true });
    }
</script>
</body>
</html>
