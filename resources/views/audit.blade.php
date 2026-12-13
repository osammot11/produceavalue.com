@extends('layouts.app')

@section('title', 'Audit gratuito del tuo account Meta Ads — Produce a Value')
@section('description', 'Analizziamo a mano il tuo account e in call ti mostriamo almeno 10 errori che stanno bruciando budget. Valore 340 €, gratis.')
@section('hide_ps', '1')

@section('content')
<section class="phero" data-enter>
    <div class="wrap bento">
        <div class="t s5 h-main" style="--i:0; align-self:start">
            <div>
                <p class="k">Audit gratuito del tuo account pubblicitario</p>
                <h1 class="ph-title">Almeno 10 errori. <em>Trovati prima di parlarci.</em></h1>
            </div>
            <p class="hero__sub" style="margin-top:20px">Non è una call conoscitiva. Apriamo i tuoi account, li analizziamo a mano e in call ti mostriamo dove stai perdendo soldi. Gli errori restano tuoi, anche se non lavoreremo mai insieme.</p>
            <dl class="form-facts">
                <div><dt>Errori minimi trovati</dt><dd>10</dd></div>
                <div><dt>Valore dell’audit</dt><dd>340 €</dd></div>
                <div><dt>Costo per te</dt><dd>0 €</dd></div>
            </dl>
        </div>

        <div class="t s7 form-t" id="modulo" style="--i:1">
            @if (session('audit_sent'))
                <div class="sent" role="status" tabindex="-1" data-sent>
                    <p class="sent__k">Richiesta ricevuta.</p>
                    <p class="sent__v">Guardiamo sito e account. Se il progetto è in linea con la garanzia, ti scriviamo per fissare la call e iniziamo l’analisi.</p>
                    <a class="link-arrow" href="{{ route('risultati') }}">Intanto guarda i risultati dei clienti</a>
                </div>
            @else
                @include('partials.audit-form')
            @endif
        </div>
    </div>
</section>

<section class="sec--method">
    <div class="wrap bento">
        <div class="t s12 t--grey head-t">
            <div>
                <p class="k">Il metodo</p>
                <h2 class="sec__title">Come funziona l’audit, in quattro passi.</h2>
            </div>
            <p class="lead">Dal modulo alla proposta. Nessun passaggio in cui ti chiediamo di pagare qualcosa.</p>
        </div>
        <div class="t s3 t--orange" style="min-height:min(34vh, 300px)">
            <p class="spec-n">01</p>
            <h3 class="spec-t">Compili il modulo</h3>
            <p class="spec-d">Tre minuti: sito, tipo di attività, quanto investi al mese.</p>
        </div>
        <div class="t s3 " style="min-height:min(34vh, 300px)">
            <p class="spec-n">02</p>
            <h3 class="spec-t">Analizziamo gli account</h3>
            <p class="spec-d">Meta Ads, store o funnel, email. A mano, campagna per campagna.</p>
        </div>
        <div class="t s3 t--grey" style="min-height:min(34vh, 300px)">
            <p class="spec-n">03</p>
            <h3 class="spec-t">Ti mostriamo gli errori</h3>
            <p class="spec-d">In call, con screenshot e priorità: cosa sistemare prima e quanto ti sta costando.</p>
        </div>
        <div class="t s3 t--dark" style="min-height:min(34vh, 300px)">
            <p class="spec-n">04</p>
            <h3 class="spec-t">Ricevi la proposta</h3>
            <p class="spec-d">Solo se vediamo margine per il +25%, con la garanzia scritta. Altrimenti te lo diciamo.</p>
        </div>
        <div class="t s12 note-t">
            <p><strong>Perché gli audit sono pochi:</strong> ognuno richiede ore di analisi manuale prima della call. Ne prendiamo quanti riusciamo a fare bene, e solo su progetti che approviamo.</p>
        </div>
    </div>
</section>

<section class="sec--offer">
    <div class="wrap bento">
        <div class="t s12 head-t">
            <div>
                <p class="k">Cosa controlliamo</p>
                <h2 class="sec__title">Cosa guardiamo nel tuo account.</h2>
            </div>
            <p class="lead">Gli stessi punti che controlliamo il primo giorno su ogni cliente.</p>
        </div>
        <div class="t s4 t--dark">
            <p class="spec-n">01</p>
            <h3 class="spec-t">Tracciamento</h3>
            <p class="spec-d">Pixel, Conversions API ed eventi: se i dati sono sbagliati, Meta ottimizza sul nulla.</p>
        </div>
        <div class="t s4 ">
            <p class="spec-n">02</p>
            <h3 class="spec-t">Struttura delle campagne</h3>
            <p class="spec-d">Budget, pubblici, fasi di apprendimento: dove si disperde la spesa.</p>
        </div>
        <div class="t s4 t--grey">
            <p class="spec-n">03</p>
            <h3 class="spec-t">Creatività e copy</h3>
            <p class="spec-d">Angoli, hook e stanchezza delle inserzioni: cosa vende e cosa sta morendo.</p>
        </div>
        <div class="t s4 ">
            <p class="spec-n">04</p>
            <h3 class="spec-t">Offerta</h3>
            <p class="spec-d">Quello che prometti, come lo prometti e cosa rende difficile dirti di sì.</p>
        </div>
        <div class="t s4 t--grey">
            <p class="spec-n">05</p>
            <h3 class="spec-t">Store o funnel</h3>
            <p class="spec-d">Pagine, form e checkout: dove si perde chi aveva già cliccato.</p>
        </div>
        <div class="t s4 ">
            <p class="spec-n">06</p>
            <h3 class="spec-t">Email</h3>
            <p class="spec-d">Automazioni e campagne: le vendite che stai lasciando sul tavolo.</p>
        </div>
    </div>
</section>

@include('partials.faq', [
    'title' => 'Domande sull’audit.',
    'faq' => [
        ['L’audit è davvero gratuito?', 'Sì. Non ti chiediamo carte né anticipi. Se dopo la call non vuoi lavorare con noi, gli errori che abbiamo trovato restano tuoi.'],
        ['Dovete accedere ai miei account?', 'Per un’analisi seria sì, con accesso in sola lettura dove possibile. Ti spieghiamo come darcelo dopo la richiesta.'],
        ['E se il mio progetto non è adatto?', 'Te lo diciamo con i motivi. Accettiamo solo progetti su cui possiamo mantenere la garanzia.'],
        ['Faccio sviluppo, non campagne. Posso usarlo?', 'Per funnel, ticketing ed e-commerce su misura c’è il modulo di preventivo: è più adatto.'],
    ],
])
@endsection
