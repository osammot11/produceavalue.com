@extends('layouts.app')

@section('title', 'Risultati dei clienti — Produce a Value')
@section('description', 'Case study con nome e numeri: Concord Supply $744.988 da giugno 2025 con ROAS 13,22, Sunseters 840.000 € l’anno, PrintaQui 180 clienti in 2 mesi, IconWear 83.000 € in 30 giorni, Francigena da 1.008 a 1.502 iscritti, Val d’Orcia Gravel da 4,50 € a 1,19 € di commissioni per biglietto.')

@section('content')
@include('partials.page-hero', [
    'kicker' => 'Risultati dei clienti di Produce a Value',
    'title' => 'Nomi, numeri e siti. <em>Vai a controllare.</em>',
    'sub' => 'Qualsiasi agenzia può scrivere «+300%». Questi sono sei clienti che ci permettono di pubblicare brand, periodo e cifra. Gli altri sono coperti da NDA e restano privati.',
    'facts' => [
        ['13,22', 'ROAS globale di Concord Supply'],
        ['43', 'paesi con clienti Sunseters'],
        ['+49%', 'di iscritti per Francigena in un anno'],
    ],
])

<section class="sec--cases">
    <div class="wrap bento">
        <div class="t s12 head-t">
            <div>
                <h2 class="sec__title">Tre e-commerce seguiti con Meta Ads, email e CRO.</h2>
            </div>
            <p class="lead">Tre store, tre settori diversi, lo stesso servizio: gestione totale di campagne, email e conversion rate.</p>
        </div>
        @foreach (['concord' => '', 'sunseters' => 't--grey', 'printaqui' => ''] as $key => $tone)
            @include('partials.case', ['case' => config('pav.cases.'.$key), 'detailed' => true, 'span' => 's12', 'tone' => $tone])
        @endforeach
        <p class="s12"><a class="link-u" href="{{ route('servizi.show', 'ecommerce') }}">Vedi il servizio e-commerce</a></p>
    </div>
</section>

<section class="sec--cases">
    <div class="wrap bento">
        <div class="t s12 head-t">
            <div>
                <h2 class="sec__title">Una campagna lead generation, dal budget al fatturato.</h2>
            </div>
            <p class="lead">Qui non c’è un carrello: la campagna raccoglie contatti, e contiamo quanto fatturato portano.</p>
        </div>
        @include('partials.case', ['case' => config('pav.cases.iconwear'), 'detailed' => true, 'span' => 's12', 'tone' => 't--grey'])
        <p class="s12"><a class="link-u" href="{{ route('servizi.show', 'lead-generation') }}">Vedi il servizio lead generation</a></p>
    </div>
</section>

<section class="sec--cases">
    <div class="wrap bento">
        <div class="t s12 head-t">
            <div>
                <h2 class="sec__title">Due biglietterie scritte da zero.</h2>
            </div>
            <p class="lead">Una maratona e una gravel che vendono le iscrizioni dal proprio sito, con pagamenti diretti e commissioni più basse.</p>
        </div>
        @include('partials.case', ['case' => config('pav.cases.francigena'), 'detailed' => true, 'span' => 's12', 'tone' => 't--dark', 'compare' => true])
        @include('partials.case', ['case' => config('pav.cases.valdorcia'), 'detailed' => true, 'span' => 's12', 'tone' => ''])
        <p class="s12"><a class="link-u" href="{{ route('servizi.show', 'ticketing') }}">Vedi il servizio ticketing</a></p>
    </div>
</section>

@include('partials.cta-band', ['type' => 'audit'])
@endsection
