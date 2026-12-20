@extends('layouts.app')

@section('title', 'Pagina non trovata — Produce a Value')

@section('content')
<section class="phero">
    <div class="wrap bento">
        <div class="t s8 h-main">
            <div>
                <h1 class="ph-title">Questa pagina non esiste. <em>Il tuo budget sì.</em></h1>
            </div>
            <div>
                <p class="hero__sub">Il link che hai seguito è sbagliato o la pagina è stata spostata. Da qui puoi tornare ai servizi o richiedere l’audit gratuito.</p>
                <div class="hero__actions">
                    <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito</a>
                    <a class="btn btn--ghost" href="{{ route('servizi') }}">Vedi i servizi</a>
                </div>
            </div>
        </div>
        <div class="t t--orange s4">
            <p class="g-num push" style="font-size:clamp(80px,9vw,140px)">404</p>
        </div>
    </div>
</section>
@endsection
