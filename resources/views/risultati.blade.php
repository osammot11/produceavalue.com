@extends('layouts.app')

@section('title', 'Risultati dei clienti — Produce a Value')
@section('description', 'Case study con nome e numeri: Concord Supply $870.740 in 6 mesi con ROAS 37, Sunseters 840.000 € l’anno, PrintaQui 180 clienti in 2 mesi, Francigena da 66 a 336 iscritti.')

@section('content')
@include('partials.page-hero', [
    'kicker' => 'Risultati dei clienti di Produce a Value',
    'title' => 'Nomi, numeri e siti. <em>Vai a controllare.</em>',
    'sub' => 'Qualsiasi agenzia può scrivere «+300%». Questi sono quattro clienti che ci permettono di pubblicare brand, periodo e cifra. Gli altri sono coperti da NDA e restano privati.',
    'facts' => [
        ['37', 'ROAS globale di Concord Supply'],
        ['43', 'paesi con clienti Sunseters'],
        ['5×', 'gli iscritti di Francigena in un anno'],
    ],
])

<section class="sec--cases">
    <div class="wrap bento" data-moment="tally">
        <div class="t s12 t--grey head-t">
            <div>
                <p class="k">E-commerce</p>
                <h2 class="sec__title">E-commerce: Meta Ads, email e CRO.</h2>
            </div>
            <p class="lead">Tre store, tre settori diversi, lo stesso servizio: gestione totale di campagne, email e conversion rate.</p>
        </div>
        @foreach (['concord' => '', 'sunseters' => 't--grey', 'printaqui' => ''] as $key => $tone)
            @include('partials.case', ['case' => config('pav.cases.'.$key), 'detailed' => true, 'span' => 's12', 'tone' => $tone])
        @endforeach
        <a class="t t--orange s12 row" href="{{ route('servizi.show', 'ecommerce') }}" style="justify-content:space-between; min-height:76px">
            <span style="font:600 18px/1.2 var(--sans)">Vedi il servizio e-commerce</span>
            <span class="arrow arrow--static" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span>
        </a>
    </div>
</section>

<section class="sec--cases">
    <div class="wrap bento" data-moment="tally">
        <div class="t s12 t--grey head-t">
            <div>
                <p class="k">Sviluppo</p>
                <h2 class="sec__title">Sviluppo: ticketing su misura.</h2>
            </div>
            <p class="lead">Una maratona che vendeva iscrizioni da una piattaforma esterna. Ora le vende dal proprio sito.</p>
        </div>
        @include('partials.case', ['case' => config('pav.cases.francigena'), 'detailed' => true, 'span' => 's12', 'tone' => 't--dark', 'compare' => true])
        <a class="t s12 row" href="{{ route('servizi.show', 'ticketing') }}" style="justify-content:space-between; min-height:76px">
            <span style="font:600 18px/1.2 var(--sans)">Vedi il servizio ticketing</span>
            <span class="arrow arrow--static" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span>
        </a>
    </div>
</section>

<section class="sec--own">
    <div class="wrap bento">
        <div class="t s12 t--grey head-t">
            <div>
                <p class="k">Le nostre campagne</p>
                <h2 class="sec__title">Anche le nostre campagne sono pubbliche.</h2>
            </div>
            <p class="lead">Luglio 2025: una campagna Meta per far richiedere l’audit gratuito. Stesso metodo che usiamo per i clienti lead generation.</p>
        </div>
        @foreach ([['223,80 €', 'di spesa pubblicitaria', ''], ['26', 'richieste di audit', 't--dark'], ['8,61 €', 'per richiesta', 't--orange']] as [$v, $l, $tone])
            <div class="t s4 {{ $tone }}" style="min-height:min(34vh, 300px)">
                <p class="k">{{ $l }}</p>
                <p class="stat-v">{{ $v }}</p>
            </div>
        @endforeach
    </div>
</section>

@include('partials.cta-band', ['type' => 'audit'])
@endsection
