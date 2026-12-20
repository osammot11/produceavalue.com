@extends('layouts.app')

{{-- Il P.S. qui è lo step 17 della pagina: quello comune del footer sarebbe un doppione. --}}
@section('hide_ps', '1')

@section('content')
{{--
    Produce a Value — home, stile Bento Grid.
    Struttura: 17-Step Sales Page di Sabri Suby, nell'ordine
    (Tommi Brain: "Sabri Suby/06 - FUNNELS & LANDING PAGES/17-Step Sales Page.md").
    Versione lead gen: la pagina vende l'audit gratuito; il prezzo del servizio si dice in call.
    Pubblico: titolari di e-commerce. Gli altri trovano la loro strada in fondo allo step 6.
--}}
@php
    $cases = config('pav.cases');
    $concord = $cases['concord'];
    $guarantee = config('pav.services.ecommerce.guarantee');
@endphp

{{-- 1 pubblico, 2 promessa, 3 sottotitolo --}}
<section class="hero hero--home" data-enter>
    <div class="wrap bento">
        <div class="t s8 h-main" style="--i:0">
            <div>
                <p class="for-who">Per e-commerce che vendono già, ma non riescono a scalare con margine</p>
                <h1 class="hero__title">+25% di ROAS in 90&nbsp;giorni. <span>O ti ridiamo la fee.</span></h1>
            </div>
            <div>
                <p class="hero__sub">Gestiamo Meta Ads, store ed email come un unico sistema. Se in 90 giorni il ROAS globale non sale almeno del 25%, rimborsiamo tutto il costo agenzia.</p>
                <div class="hero__actions">
                    <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito</a>
                </div>
            </div>
        </div>
        <a class="t t--orange s4 h-proof" href="{{ route('risultati') }}" style="--i:1">
            <p class="proof-n">{{ $concord['name'] }}</p>
            <div class="push">
                <p class="big">{{ $concord['headline']['value'] }}</p>
                <p class="cap">{{ $concord['headline']['label'] }}</p>
            </div>
            <p class="svc__go">Guarda i risultati</p>
        </a>
    </div>
</section>

{{-- 4 intrigo --}}
<section class="sec--intrigue">
    <div class="wrap bento">
        <div class="s12 intrigue">
            <h2 class="c-title">Il tuo problema potrebbe non essere Meta. <span>È quello che succede dopo il clic.</span></h2>
            <p class="c-sub">Se la pagina prodotto non regge la promessa dell’inserzione, o il carrello abbandonato dorme, paghi Meta per riempire un secchio bucato. Il buco quasi mai è dove te lo aspetti. Più sotto ti diciamo come lo troviamo, prima ancora di parlarti.</p>
        </div>
    </div>
</section>

{{-- 5 dolore --}}
<section class="sec--pain">
    <div class="wrap bento">
        <h2 class="s5 sec__title sec__title--l">Il tuo budget pubblicitario sta pagando <span>gli errori di qualcun altro.</span></h2>
        <ul class="s7 lines">
            <li>Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.</li>
            <li>Alzi il budget del 20% e il ROAS crolla. Torni indietro, e non risale più dov’era.</li>
            <li>Le creatività girano da mesi, e la risposta è sempre «alziamo il budget».</li>
            <li>Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.</li>
            <li><strong>E la fee dell’agenzia la paghi anche nei mesi in cui perdi soldi.</strong></li>
        </ul>
    </div>
</section>

{{-- 6 soluzione --}}
<section class="sec--system">
    <div class="wrap bento">
        <div class="t t--dark s12 system-t">
            <h2 class="c-title">Un solo team risponde del risultato.</h2>
            <p class="c-sub">Di solito chi fa le ads, chi fa le email e chi tocca lo store guardano tre dashboard diverse. Con il nostro E-commerce Growth System tutto lavora sul ROAS globale: fatturato totale diviso spesa pubblicitaria totale.</p>
            <dl class="system-l">
                @foreach (config('pav.services.ecommerce.offer.items') as [$t, $d])
                    <div><dt>{{ $t }}</dt><dd>{{ $d }}</dd></div>
                @endforeach
            </dl>
        </div>
        <p class="s12 others">Non hai un e-commerce?
            <a href="{{ route('servizi.show', 'lead-generation') }}">Vendo con una call</a>
            <a href="{{ route('servizi.show', 'agenzie') }}">Ho un’agenzia</a>
            <a href="{{ route('servizi') }}">Mi serve uno sviluppo su misura</a>
        </p>
    </div>
</section>

{{-- 7 credenziali, 8 benefici --}}
<section class="sec--why">
    <div class="wrap bento">
        <div class="s5">
            <h2 class="sec__title sec__title--l">Abbiamo gestito store da oltre un milione di euro l’anno.</h2>
            <p class="lead">Li abbiamo creati, gestiti e ottimizzati. Campagne, codice ed email li fa lo stesso team.</p>
        </div>
        <dl class="s7 lines lines--dl">
            <div><dt>Più ordini dallo stesso traffico</dt><dd>Prima chiudiamo le perdite tra clic e checkout, poi aumentiamo il budget.</dd></div>
            <div><dt>Vendite che non paghi a Meta</dt><dd>Le email recuperano i carrelli e riportano chi ha già comprato.</dd></div>
            <div><dt>Un numero solo da guardare</dt><dd>Quello che vedi in cassa, non quello che Ads Manager si attribuisce.</dd></div>
            <div><dt>Basta inseguire l’agenzia</dt><dd>I test li proponiamo e li gestiamo noi. Tu torni a guidare l’azienda.</dd></div>
        </dl>
    </div>
</section>

{{-- 9 prova sociale --}}
<section class="sec--cases">
    <div class="wrap bento">
        <div class="t s12 head-t">
            <h2 class="sec__title">Risultati con nome, cognome e sito.</h2>
            <a class="link-u" href="{{ route('risultati') }}">Leggi i casi completi</a>
        </div>
        @foreach (['concord', 'sunseters', 'printaqui'] as $n => $key)
            @include('partials.case', ['case' => $cases[$key], 'span' => 's4', 'tone' => ['', 't--dark', ''][$n]])
        @endforeach
    </div>
</section>

{{-- 10 offerta, 11 bonus, 12 valore, 13 prezzo, 14 scarsità --}}
<section class="sec--offer" id="offerta">
    <div class="wrap bento">
        <div class="s7 offer-t">
            <h2 class="sec__title sec__title--l">Troviamo gratis almeno 10 errori che ti costano vendite. <span>Prima ancora di parlarci.</span></h2>
            <p class="lead">L’audit è gratuito. Analizziamo a mano campagne, tracciamento, store ed email. In call te li mostriamo uno per uno, con gli screenshot.</p>
            <h3 class="list-h offer-t__k">Compresi nell’audit</h3>
            <ul class="lines lines--plus">
                <li><b>Le priorità:</b> cosa sistemare per primo.</li>
                <li><b>Il conto:</b> quanto ti sta costando ogni errore.</li>
                <li><b>La lista resta tua,</b> anche se non lavoreremo mai insieme.</li>
            </ul>
        </div>
        <div class="t t--orange s5 price-t">
            <p>Un’analisi così vale <span class="price-old">340 €</span></p>
            <div class="push">
                <p class="g-num">0 €</p>
                <p>è quello che paghi tu</p>
            </div>
        </div>
        <div class="s12 note-t">
            <p><strong>Ne facciamo pochi.</strong> Ogni audit richiede ore di analisi manuale prima della call. Quando la settimana è piena, si passa alla successiva.</p>
        </div>
    </div>
</section>

{{-- 15 garanzia --}}
<section class="sec--guarantee">
    <div class="wrap bento">
        <div class="t t--dark s7 g-tile">
            <h2 class="c-title" style="margin-top:0">Se poi lavoriamo insieme, <span>il rischio è nostro.</span></h2>
            <div>
                <p class="g-num" aria-hidden="true">+25%</p>
                <p class="c-sub">{{ $guarantee['text'] }}</p>
            </div>
        </div>
        <div class="s5 side-l">
            <h3 class="list-h">Le condizioni, da leggere prima</h3>
            <ol class="rules">
                @foreach ($guarantee['conditions'] as $c)
                    <li>{{ $c }}</li>
                @endforeach
            </ol>
            <a class="link-u" href="{{ route('garanzia') }}">Leggi la garanzia completa</a>
        </div>
    </div>
</section>

{{-- 16 azione: cosa fare e cosa succede dopo --}}
<section class="sec--steps">
    <div class="wrap bento">
        <div class="t t--orange s5 cta-t">
            <h2 class="c-title" style="margin-top:0">Richiedi il tuo audit.</h2>
            <div>
                <p class="cap">Tre minuti, nessun pagamento, nessun obbligo.</p>
                <a class="btn btn--white" href="{{ route('audit') }}">Richiedi l’audit gratuito</a>
            </div>
        </div>
        <div class="s7 side-l">
            <h3 class="list-h">Cosa succede dopo il clic</h3>
            <ol class="rules rules--l">
                <li><span><b>Compili il modulo.</b> Sito, tipo di attività, quanto investi al mese.</span></li>
                <li><span><b>Analizziamo i tuoi account.</b> Se il progetto è adatto ti scriviamo, fissiamo la call e iniziamo.</span></li>
                <li><span><b>Ti mostriamo gli errori.</b> In call, con screenshot e priorità.</span></li>
                <li><span><b>Ricevi la proposta.</b> Solo se vediamo margine per il +25%. Altrimenti te lo diciamo.</span></li>
            </ol>
        </div>
    </div>
</section>

{{-- 17 P.S. --}}
<section class="sec--ps sec--auto">
    <div class="wrap bento">
        <div class="s12 ps ps--l">
            <p><b>P.S.</b>Se hai letto solo questo: troviamo gratis almeno 10 errori che costano vendite al tuo e-commerce. Se poi lavoriamo insieme e il ROAS globale non sale del 25% in 90 giorni, ti ridiamo la fee. Se invece non cambi niente, tra 90 giorni avrai pagato altre tre fee a chi non ti garantisce nulla.</p>
            <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito</a>
        </div>
    </div>
</section>
@endsection
