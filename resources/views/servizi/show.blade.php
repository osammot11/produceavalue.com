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
    'secondary' => $service['proof'] ? ['Guarda le prove', '#prove'] : ['Leggi la garanzia', route('garanzia')],
])

{{-- Il problema --}}
@php
    $pain = $service['pain']['items'];
    $painSpans = \App\Support\Bento::spans(count($pain));
@endphp
<section class="sec--pain">
    <div class="wrap bento">
        <div class="t s12 head-t">
            <div>
                <h2 class="sec__title">{{ $service['pain']['title'] }}</h2>
            </div>
            <p class="lead">{{ $service['pain']['lead'] }}</p>
        </div>
        @foreach ($pain as $i => $item)
            <div class="t s{{ $painSpans[$i] }} t--open pain-t">
                <p>{{ $item }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Cosa facciamo --}}
@php
    $offer = $service['offer']['items'];
    $offerSpans = \App\Support\Bento::spans(count($offer));
@endphp
<section class="sec--offer">
    <div class="wrap bento">
        <div class="t s12 head-t">
            <div>
                <h2 class="sec__title">{{ $service['offer']['title'] }}</h2>
            </div>
            <p class="lead">{{ $service['offer']['lead'] }}</p>
        </div>
        @foreach ($offer as $i => [$t, $d])
            <div class="t s{{ $offerSpans[$i] }} t--open">
                <h3 class="spec-t">{{ $t }}</h3>
                <p class="spec-d">{{ $d }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Prove --}}
@if ($service['proof'])
@php
    $proofCases = $service['proof']['cases'] ?? [];
    $caseSpans = match (count($proofCases)) { 1 => ['s12'], 2 => ['s7', 's5'], 3 => ['s4', 's4', 's4'], default => array_fill(0, count($proofCases), 's6') };
    $caseTones = ['', 't--grey', 't--dark'];
@endphp
<section class="sec--cases" id="prove">
    <div class="wrap bento">
        <div class="t s12 head-t">
            <div>
                <h2 class="sec__title">{{ $service['proof']['title'] }}</h2>
            </div>
            <p class="lead">{{ $service['proof']['lead'] }}</p>
        </div>

        @foreach ($service['proof']['stats'] ?? [] as $i => [$v, $l])
            <div class="t s4 {{ ['t--orange', '', 't--dark'][$i % 3] }}" style="min-height:min(30vh, 260px)">
                <p class="stat-v">{{ $v }}</p>
                <p class="cap">{{ $l }}</p>
            </div>
        @endforeach

        @foreach ($proofCases as $i => $key)
            @include('partials.case', ['case' => $cases[$key], 'span' => $caseSpans[$i], 'tone' => $caseTones[$i % 3], 'compare' => $key === 'francigena'])
        @endforeach
    </div>
</section>
@endif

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
            <div class="t s12 head-t">
                <div>
                    <h2 class="sec__title">A chi diciamo di no.</h2>
                </div>
                <p class="lead">La garanzia funziona solo se possiamo mantenerla. Per questo una parte delle richieste la rifiutiamo.</p>
            </div>
            @foreach ($service['notfor'] as $i => [$b, $t])
                <div class="t t--open s{{ $nopeSpans[$i] }}">
                    <p class="nope-t"><b>{{ $b }}</b> {{ $t }}</p>
                </div>
            @endforeach
        </div>
    </section>
@endif

@include('partials.faq', ['faq' => $service['faq']])

@include('partials.cta-band', ['type' => $service['cta'], 'project' => $slug])

@if ($others->isNotEmpty())
    <section class="sec--others sec--auto">
        <div class="wrap bento">
            <div class="s12">
                <h2 class="sec__title">{{ $service['group'] === 'marketing' ? 'Altri servizi con garanzia.' : 'Altri progetti su misura.' }}</h2>
            </div>
            @foreach ($others as $oSlug => $o)
                <a class="s12 svc-row" href="{{ route('servizi.show', $oSlug) }}">
                    <span class="svc-row__t">{{ $o['nav'] }}</span>
                    <span class="svc-row__d">{{ $o['nav_note'] }}</span>
                </a>
            @endforeach
        </div>
    </section>
@endif
@endsection
