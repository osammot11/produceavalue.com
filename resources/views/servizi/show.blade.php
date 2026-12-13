@extends('layouts.app')

@section('title', $service['meta_title'].' — Produce a Value')
@section('description', $service['meta_description'])

@section('content')
@php
    $cases = config('pav.cases');
@endphp

@include('partials.page-hero', [
    'kicker' => $service['kicker'],
    'title' => $service['title'],
    'sub' => $service['sub'],
    'facts' => $service['facts'],
    'cta' => $service['cta'],
    'project' => $slug,
    'secondary' => ['Guarda le prove', '#prove'],
])

{{-- Il problema --}}
@php
    $pain = $service['pain']['items'];
    $painSpans = \App\Support\Bento::spans(count($pain));
@endphp
<section class="sec--pain">
    <div class="wrap bento">
        <div class="t s12 t--grey head-t">
            <div>
                <p class="k">Il problema</p>
                <h2 class="sec__title">{{ $service['pain']['title'] }}</h2>
            </div>
            <p class="lead">{{ $service['pain']['lead'] }}</p>
        </div>
        @foreach ($pain as $i => $item)
            @php $last = $loop->last && $painSpans[$i] === 12; @endphp
            <div class="t s{{ $painSpans[$i] }} pain-t {{ $last ? 't--dark row' : '' }}">
                <span class="letter">{{ chr(65 + $i) }}</span>
                <p>{{ $item }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Cosa facciamo --}}
@php
    $offer = $service['offer']['items'];
    $offerSpans = \App\Support\Bento::spans(count($offer));
    $offerTones = ['t--dark', '', 't--grey', '', 't--grey', ''];
@endphp
<section class="sec--offer">
    <div class="wrap bento">
        <div class="t s12 head-t">
            <div>
                <p class="k">Cosa facciamo</p>
                <h2 class="sec__title">{{ $service['offer']['title'] }}</h2>
            </div>
            <p class="lead">{{ $service['offer']['lead'] }}</p>
        </div>
        @foreach ($offer as $i => [$t, $d])
            <div class="t s{{ $offerSpans[$i] }} {{ $offerTones[$i % count($offerTones)] }}">
                <p class="spec-n">{{ sprintf('%02d', $i + 1) }}</p>
                <h3 class="spec-t">{{ $t }}</h3>
                <p class="spec-d">{{ $d }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Prove --}}
@php
    $stats = $service['proof']['stats'] ?? [];
    $proofCases = $service['proof']['cases'] ?? [];
    $caseSpans = match (count($proofCases)) { 1 => ['s12'], 2 => ['s7', 's5'], 3 => ['s12', 's6', 's6'], default => array_fill(0, count($proofCases), 's6') };
    $caseTones = ['', 't--grey', 't--dark'];
@endphp
<section class="sec--cases" id="prove">
    <div class="wrap bento" @if ($proofCases) data-moment="tally" @endif>
        <div class="t s12 t--grey head-t">
            <div>
                <p class="k">Le prove</p>
                <h2 class="sec__title">{{ $service['proof']['title'] }}</h2>
            </div>
            <p class="lead">{{ $service['proof']['lead'] }}</p>
        </div>

        @foreach ($stats as $i => [$v, $l])
            <div class="t s4 {{ ['t--orange', '', 't--dark'][$i % 3] }}" style="min-height:min(30vh, 260px)">
                <p class="k">{{ $l }}</p>
                <p class="stat-v">{{ $v }}</p>
            </div>
        @endforeach
        @if ($stats)
            <a class="t s12 row" href="{{ route('risultati') }}" style="justify-content:space-between; min-height:76px">
                <span style="font:600 18px/1.2 var(--sans)">Vedi i risultati dei clienti</span>
                <span class="arrow arrow--static" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span>
            </a>
        @endif

        @foreach ($proofCases as $i => $key)
            @include('partials.case', ['case' => $cases[$key], 'span' => $caseSpans[$i], 'tone' => $caseTones[$i % 3], 'compare' => $key === 'francigena'])
        @endforeach
    </div>
</section>

@if ($service['guarantee'])
    @include('partials.guarantee', [
        'terms' => [['La promessa', $service['guarantee']['text']]],
        'conditions' => $service['guarantee']['conditions'],
    ])
@endif

@if (!empty($service['notfor']))
    @php $nopeSpans = \App\Support\Bento::spans(count($service['notfor'])); @endphp
    <section class="sec--nope">
        <div class="wrap bento">
            <div class="t s12 t--grey head-t">
                <div>
                    <p class="k">Selezione</p>
                    <h2 class="sec__title">A chi diciamo di no.</h2>
                </div>
                <p class="lead">La garanzia funziona solo se possiamo mantenerla. Per questo una parte delle richieste la rifiutiamo.</p>
            </div>
            @foreach ($service['notfor'] as $i => [$b, $t])
                <div class="t t--dark s{{ $nopeSpans[$i] }}">
                    <span class="nope-x" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg></span>
                    <p class="nope-t"><b>{{ $b }}</b> {{ $t }}</p>
                </div>
            @endforeach
        </div>
    </section>
@endif

@include('partials.faq', ['faq' => $service['faq']])

@include('partials.cta-band', ['type' => $service['cta'], 'project' => $slug])

@if ($others->isNotEmpty())
    @php $otherSpans = \App\Support\Bento::spans($others->count()); $j = 0; @endphp
    <section class="sec--others sec--auto">
        <div class="wrap bento">
            <div class="t s12 t--grey">
                <p class="k">Altri servizi</p>
                <h2 class="sec__title" style="margin-top:12px">{{ $service['group'] === 'marketing' ? 'Altri servizi con garanzia.' : 'Altri progetti su misura.' }}</h2>
            </div>
            @foreach ($others as $oSlug => $o)
                <a class="t s{{ $otherSpans[$j] }}" href="{{ route('servizi.show', $oSlug) }}">
                    <span class="arrow" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span>
                    <span class="k">{{ $o['nav'] }}</span>
                    <span class="svc__note" style="font-size:16px; color:var(--ink); padding-right:48px">{{ $o['nav_note'] }}</span>
                </a>
                @php $j++; @endphp
            @endforeach
        </div>
    </section>
@endif
@endsection
