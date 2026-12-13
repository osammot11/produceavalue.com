@extends('layouts.app')

@section('title', 'Informativa privacy — Produce a Value')
@section('description', 'Come Produce a Value tratta i dati inviati con la richiesta di audit gratuito.')

@section('content')
{{-- Bozza: da completare con titolare del trattamento, sede e contatti reali prima della pubblicazione. --}}
<section class="sec--legal sec--auto">
    <div class="wrap bento">
        <div class="t s4 t--grey" style="align-self:start">
            <p class="k">Documenti</p>
            <p class="cap">Regolamento UE 2016/679 (GDPR)</p>
        </div>
        <article class="t s8 legal-t">
            <h1>Informativa privacy</h1>
            <h2>Quali dati raccogliamo</h2>
            <p>Con il modulo di richiesta audit raccogliamo nome e cognome, email, indirizzo del sito, tipo di attività, fascia di spesa pubblicitaria e, se lo scrivi, cosa non funziona oggi.</p>
            <h2>Perché li usiamo</h2>
            <p>Solo per valutare la richiesta, preparare l’audit e contattarti per fissare la call. Non li vendiamo e non li cediamo a terzi per fini commerciali.</p>
            <h2>Per quanto tempo</h2>
            <p>Per il tempo necessario a gestire la richiesta e l’eventuale collaborazione, poi li cancelliamo.</p>
            <h2>I tuoi diritti</h2>
            <p>Puoi chiedere in ogni momento accesso, rettifica o cancellazione dei tuoi dati, come previsto dal Regolamento UE 2016/679 (GDPR).</p>
            <p style="margin-top:24px"><a class="link-arrow" href="{{ route('home') }}">Torna alla home</a></p>
        </article>
    </div>
</section>
@endsection
