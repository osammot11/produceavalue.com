@extends('layouts.app')

@section('title', 'Servizi — Produce a Value')
@section('description', 'Meta Ads, email e CRO con garanzia per e-commerce, lead generation e agenzie. Funnel, ticketing ed e-commerce su misura.')

@section('content')
@include('partials.page-hero', [
    'kicker' => 'Servizi di Produce a Value',
    'title' => 'Tre servizi con il risultato garantito. <em>Quattro costruiti su misura.</em>',
    'sub' => 'Se vendi online o con una call, ti portiamo risultati misurabili o ti ridiamo la fee. Se ti serve uno strumento che le piattaforme non ti danno, lo scriviamo da zero.',
    'secondary' => ['Guarda i risultati', route('risultati')],
])

@foreach (['marketing' => ['Marketing con garanzia.', 'Meta Ads, email, funnel e conversion rate, con un numero scritto nel contratto. Se non lo raggiungiamo, paghiamo noi.'], 'sviluppo' => ['Sviluppo su misura.', 'Funnel, biglietterie ed e-commerce scritti da zero, collegati direttamente ai provider di pagamento.']] as $group => [$gTitle, $gLead])
    @php
        $items = array_filter($services, fn ($s) => $s['group'] === $group);
    @endphp
    <section class="sec--catalog">
        <div class="wrap bento">
            <div class="t s12 head-t">
                <div>
                    <h2 class="sec__title">{{ $gTitle }}</h2>
                </div>
                <p class="lead">{{ $gLead }}</p>
            </div>
            @foreach ($items as $slug => $s)
                <a class="s12 svc-row" href="{{ route('servizi.show', $slug) }}">
                    <span class="svc-row__t">{{ $s['nav'] }}</span>
                    <span class="svc-row__d">{{ $s['sub'] }}</span>
                </a>
            @endforeach
        </div>
    </section>
@endforeach

@include('partials.cta-band', ['type' => 'audit'])
@endsection
