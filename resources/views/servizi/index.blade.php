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
        $spans = \App\Support\Bento::spans(count($items));
        $tones = $group === 'marketing' ? ['t--orange', '', 't--dark'] : ['', 't--dark', '', 't--grey'];
        $i = 0;
    @endphp
    <section class="sec--catalog">
        <div class="wrap bento">
            <div class="t s12 t--grey head-t">
                <div>
                    <p class="k">{{ $group === 'marketing' ? 'Con garanzia' : 'Su misura' }}</p>
                    <h2 class="sec__title">{{ $gTitle }}</h2>
                </div>
                <p class="lead">{{ $gLead }}</p>
            </div>
            @foreach ($items as $slug => $s)
                <a class="t s{{ $spans[$i] }} {{ $tones[$i % count($tones)] }}" href="{{ route('servizi.show', $slug) }}" style="min-height:min(34vh, 300px)">
                    <span class="arrow" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span>
                    <span class="k">{{ $s['nav'] }}</span>
                    <span class="svc__title">{{ strip_tags($s['title']) }}</span>
                    <span class="svc__note" style="font-size:15px; max-width:52ch">{{ $s['sub'] }}</span>
                    <span class="svc__go">Vedi il servizio</span>
                </a>
                @php $i++; @endphp
            @endforeach
        </div>
    </section>
@endforeach

@include('partials.cta-band', ['type' => 'audit'])
@endsection
