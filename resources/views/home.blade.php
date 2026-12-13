@extends('layouts.app')

@section('content')
{{--
    Produce a Value — home, stile Bento Grid (scelto tra le varianti il 2026-12-13).
    Copy: dottrina Sabri Suby — proof come ricevuta, un percorso per ogni tipo di cliente,
    risk reversal con condizioni in chiaro, P.S. nel footer.
--}}
@php
    $services = config('pav.services');
    $cases = config('pav.cases');
    $mk = array_filter($services, fn ($s) => $s['group'] === 'marketing');
@endphp

<section class="hero" data-enter>
    <div class="wrap bento">
        <div class="t s8 r2 h-main" style="--i:0">
            <div>
                <p class="k">Agenzia di performance marketing per e-commerce e lead generation</p>
                <h1 class="hero__title">+25% di ROAS in 90&nbsp;giorni. <span>O ti ridiamo la fee.</span></h1>
            </div>
            <div>
                <p class="hero__sub">Gestiamo Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è salito almeno del 25%, rimborsiamo tutto il costo agenzia. Scritto nel contratto.</p>
                <div class="hero__actions">
                    <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
                    <a class="btn btn--ghost" href="{{ route('risultati') }}">Guarda i risultati</a>
                </div>
            </div>
        </div>
        <div class="t t--orange s4" style="--i:1">
            <p class="k">Concord Supply · primi 6 mesi</p>
            <p class="big push" style="margin-top:18px">$870.740</p>
            <p class="cap">di revenue</p>
            <svg class="spark" viewBox="0 0 200 64" preserveAspectRatio="none" aria-hidden="true"><path class="a" d="M0 60 C40 56 60 50 90 40 S150 18 200 6 V64 H0Z"/><path class="l" d="M0 60 C40 56 60 50 90 40 S150 18 200 6"/></svg>
        </div>
        <div class="t s2 t--grey" style="--i:2; grid-column: span 2">
            <p class="k">ROAS globale</p>
            <p class="big push">37</p>
        </div>
        <div class="t t--dark s2" style="--i:3; grid-column: span 2">
            <p class="k">Utile netto</p>
            <p class="big push">55%</p>
            <div class="bar" aria-hidden="true"><i style="--w:55%"></i></div>
        </div>
        <div class="t s4" style="--i:4">
            <p class="k">Ordine medio</p>
            <p class="big push" style="margin-top:12px">oltre $2.950</p>
        </div>
        <div class="t s4 t--grey" style="--i:5">
            <p class="k">Previsione primo anno</p>
            <p class="big push" style="margin-top:12px">$1,7 mln</p>
        </div>
        <div class="t s4" style="--i:6; justify-content:center">
            <p class="k">Brand reale · numeri pubblicabili · nessun NDA</p>
        </div>
    </div>
</section>

<section class="sec--pain">
    <div class="wrap bento">
        <div class="t s5 r2 t--grey" style="justify-content:space-between; gap:24px">
            <p class="k">Il problema</p>
            <h2 class="sec__title" style="font-size:clamp(32px,3.6vw,56px)">Il tuo budget pubblicitario sta pagando <span>gli errori di qualcun altro.</span></h2>
        </div>
        <div class="t s4 pain-t"><span class="letter">A</span><p>Ads Manager ti dice ROAS 4. Il conto in banca, a fine mese, racconta un’altra storia.</p></div>
        <div class="t s3 pain-t"><span class="letter">B</span><p>Le creatività girano da mesi. Il CPM sale, il CTR scende, e la risposta è sempre «alziamo il budget».</p></div>
        <div class="t s3 pain-t"><span class="letter">C</span><p>Ogni mese arriva un report di 30 slide. Nessuna ti dice quanto hai guadagnato.</p></div>
        <div class="t s4 pain-t"><span class="letter">D</span><p>Ogni tentativo di scalare finisce con il costo per acquisto raddoppiato.</p></div>
        <div class="t t--dark s12 pain-t" style="flex-direction:row; align-items:center; gap:18px"><span class="letter" style="flex:none">E</span><p style="margin:0">Paghi la fee dell’agenzia anche nei mesi in cui perdi soldi. <strong>Questo è il punto che abbiamo eliminato.</strong></p></div>
    </div>
</section>

<section class="sec--paths">
    <div class="wrap bento">
        <div class="t s4 t--grey">
            <p class="k">Servizi</p>
            <h2 class="sec__title" style="margin-top:14px">Scegli il tuo caso. <span>Ognuno ha la sua garanzia.</span></h2>
        </div>
        @php
            $tones = ['t--orange', 't--dark', ''];
            $spans = ['s8', 's6', 's6'];
            $icons = [
                '<path d="M4 6h3l3 11h9l2-8H8"/><circle cx="10" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/>',
                '<path d="M5 5h14v10H9l-4 4z"/><path d="M9 10h6"/>',
                '<rect x="4" y="4" width="16" height="16" rx="3"/><path d="M8 12h8M12 8v8"/>',
            ];
            $i = 0;
        @endphp
        @foreach ($mk as $slug => $s)
            <a class="t {{ $tones[$i] }} {{ $spans[$i] }}" href="{{ route('servizi.show', $slug) }}">
                <span class="arrow" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span>
                <span class="k">{{ $s['nav'] }}</span>
                <span class="svc__title">{{ strip_tags($s['title']) }}</span>
                <span class="svc__note">{{ $s['nav_note'] }}</span>
                <svg class="svc__icon" viewBox="0 0 24 24" aria-hidden="true">{!! $icons[$i] !!}</svg>
            </a>
            @php $i++; @endphp
        @endforeach
        <a class="t t--grey s12" href="{{ route('servizi') }}" style="flex-direction:row; flex-wrap:wrap; align-items:center; gap:10px 28px; padding-right:80px">
            <span class="arrow" aria-hidden="true" style="top:50%; translate:0 -50%"><svg viewBox="0 0 24 24"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span>
            <span class="k">Sviluppo su misura</span>
            <span style="font:600 clamp(18px,1.6vw,22px)/1.25 var(--sans); letter-spacing:-.02em">Funnel custom, ticketing per eventi, e-commerce Shopify o 100% custom.</span>
            <span class="cap" style="margin:0">Vedi tutti i servizi</span>
        </a>
    </div>
</section>

<section class="sec--cases">
    <div class="wrap bento" data-moment="tally">
        <div class="t s12 t--grey head-t">
            <div>
                <p class="k">Risultati</p>
                <h2 class="sec__title">Risultati con nome, cognome e sito.</h2>
            </div>
            <p class="lead">Niente «+300%» senza contesto: brand, periodo, cifra. Apri i siti e controlla.</p>
        </div>
        @php
            $cspan = ['s7', 's5', 's5', 's7'];
            $ctone = ['', 't--grey', '', 't--dark'];
        @endphp
        @foreach (array_values($cases) as $n => $case)
            @include('partials.case', ['case' => $case, 'span' => $cspan[$n], 'tone' => $ctone[$n], 'compare' => $n === 3])
        @endforeach
        <a class="t t--orange s12 row" href="{{ route('risultati') }}" style="justify-content:space-between; min-height:76px">
            <span style="font:600 18px/1.2 var(--sans)">Leggi i casi completi</span>
            <span class="arrow arrow--static" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span>
        </a>
    </div>
</section>

<section class="sec--guarantee">
    <div class="wrap bento">
        <div class="t t--orange s7 r2 g-tile" style="justify-content:space-between; gap:24px">
            <p class="k">Garanzia</p>
            <p class="g-num" aria-hidden="true">+25%</p>
            <p style="font:500 18px/1.3 var(--sans)">o la fee torna a te</p>
        </div>
        <div class="t s5">
            <h2 class="g-title" style="margin-top:0">Se non portiamo il +25%, la fee te la ridiamo.</h2>
            <p class="g-body">Per gli e-commerce, rimborso totale dopo 90 giorni. Per la lead generation, lavoriamo gratis finché non ci arriviamo. Le condizioni le trovi scritte prima di firmare, non dopo.</p>
        </div>
        <div class="t t--dark s3">
            <p class="k">E-commerce</p>
            <p class="big push" style="margin-top:14px">90 giorni</p>
            <p class="cap">o rimborso totale</p>
        </div>
        <a class="t t--grey s2" href="{{ route('garanzia') }}" style="grid-column: span 2; justify-content:flex-end; min-height:140px">
            <span class="arrow" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span>
            <span style="font-weight:600">Leggi la garanzia</span>
        </a>
    </div>
</section>

@include('partials.cta-band', ['type' => 'audit'])
@endsection
