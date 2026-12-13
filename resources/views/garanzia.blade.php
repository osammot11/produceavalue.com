@extends('layouts.app')

@section('title', 'La garanzia: +25% o rimborso — Produce a Value')
@section('description', '+25% di ROAS globale in 90 giorni o rimborso totale della fee. +25% di call qualificate o lavoriamo gratis. Tutte le condizioni, scritte prima.')

@section('content')
@include('partials.page-hero', [
    'kicker' => 'La garanzia di Produce a Value',
    'title' => 'Se non portiamo il +25%, <em>il rischio è nostro.</em>',
    'sub' => 'La maggior parte delle agenzie si fa pagare comunque, anche nei mesi in cui perdi soldi. Noi mettiamo il risultato nel contratto. Qui sotto trovi cosa promettiamo e a quali condizioni, prima che tu firmi qualsiasi cosa.',
    'facts' => [
        ['+25%', 'di ROAS o di call qualificate'],
        ['90 giorni', 'per gli e-commerce e le agenzie'],
        ['100%', 'della fee rimborsata se non ci arriviamo'],
    ],
])

@include('partials.guarantee', [
    'title' => 'Tre promesse, scritte nel contratto.',
    'terms' => [
        ['E-commerce', 'Se il ROAS globale non cresce almeno del 25% nei primi 90 giorni, ti rimborsiamo l’intero costo agenzia.'],
        ['Lead generation', 'Se le call qualificate ogni 1.000 € investiti non crescono almeno del 25% sulla baseline, la fee va a zero e lavoriamo gratis fino al risultato.'],
        ['Agenzie', 'Sugli account affidati, +25% di ROAS o di call qualificate in 90 giorni rispetto alla baseline, oppure rimborso totale della fee.'],
    ],
    'conditions' => [
        'Contratto trimestrale firmato.',
        'Collaborazione approvata da noi dopo l’audit.',
        'Campagne già attive e una baseline verificabile. Per la lead generation, campagne già profittevoli.',
        'Baseline, budget, periodo di misura e, per la lead generation, definizione di call qualificata concordati per iscritto prima di partire.',
        'Controllo operativo a noi: campagne, creatività, funnel e automazioni.',
    ],
])

<section class="sec--why">
    <div class="wrap bento">
        <div class="t s12 head-t">
            <div>
                <p class="k">Perché</p>
                <h2 class="sec__title">Perché possiamo permetterci di garantire.</h2>
            </div>
            <p class="lead">Non è generosità. È selezione.</p>
        </div>
        <div class="t s4 t--dark" style="min-height:min(36vh, 320px)">
            <p class="spec-n">01</p>
            <h3 class="spec-t">Scegliamo noi i progetti</h3>
            <p class="spec-d">Prima di firmare analizziamo il tuo account a mano. Se non vediamo margine per il +25%, te lo diciamo e non firmiamo.</p>
        </div>
        <div class="t s4 " style="min-height:min(36vh, 320px)">
            <p class="spec-n">02</p>
            <h3 class="spec-t">Misuriamo da un numero scritto</h3>
            <p class="spec-d">La baseline la fissiamo insieme, per iscritto, prima di partire. Nessuna discussione su da dove si parte.</p>
        </div>
        <div class="t s4 t--grey" style="min-height:min(36vh, 320px)">
            <p class="spec-n">03</p>
            <h3 class="spec-t">Controlliamo tutto il percorso</h3>
            <p class="spec-d">Campagne, creatività, funnel ed email li gestiamo noi. Rispondiamo di un risultato che dipende da noi.</p>
        </div>
    </div>
</section>

<section class="sec--nope">
    <div class="wrap bento">
        <div class="t s12 t--grey head-t">
            <div>
                <p class="k">Selezione</p>
                <h2 class="sec__title">Quattro richieste a cui diciamo di no.</h2>
            </div>
            <p class="lead">La garanzia funziona solo se possiamo mantenerla. Per questo una parte delle richieste la rifiutiamo.</p>
        </div>
        <div class="t t--dark s6">
            <span class="nope-x" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg></span>
            <p class="nope-t"><b>Chi non ha mai fatto pubblicità.</b> Senza una baseline non c’è niente da migliorare del 25%.</p>
        </div>
        <div class="t t--dark s6">
            <span class="nope-x" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg></span>
            <p class="nope-t"><b>Chi vuole approvare ogni creatività.</b> Senza controllo operativo non garantiamo nulla.</p>
        </div>
        <div class="t t--dark s6">
            <span class="nope-x" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg></span>
            <p class="nope-t"><b>Chi cerca un contratto mese per mese.</b> Novanta giorni sono il minimo per misurare un risultato vero.</p>
        </div>
        <div class="t t--dark s6">
            <span class="nope-x" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg></span>
            <p class="nope-t"><b>Chi sceglie l’agenzia che costa meno.</b> Non siamo noi. In cambio, il rischio è nostro.</p>
        </div>
    </div>
</section>

@include('partials.faq', [
    'title' => 'Domande sulla garanzia.',
    'faq' => [
        ['Cosa intendete per ROAS globale?', 'Il fatturato totale dello store diviso la spesa pubblicitaria totale, nello stesso periodo. Non il ROAS che Ads Manager si attribuisce: quello che vedi in cassa. Lo fissiamo per iscritto prima di partire.'],
        ['Se non arrivate al risultato, cosa succede?', 'Per gli e-commerce e le agenzie ti rimborsiamo tutta la fee dei 90 giorni. Per la lead generation la fee si azzera e continuiamo a lavorare gratis finché non arriviamo al +25%.'],
        ['Perché serve il contratto trimestrale?', 'Perché in meno di tre mesi non si separa un risultato vero da una settimana fortunata. Con un trimestre il numero è nostro, nel bene e nel male.'],
        ['E se l’audit dice che non potete aiutarmi?', 'Te lo diciamo in call, con i motivi. Gli errori che abbiamo trovato restano tuoi.'],
    ],
])

@include('partials.cta-band', ['type' => 'audit'])
@endsection
