@extends('layouts.app')

@section('title', 'Pagina non trovata — Produce a Value')

@section('content')
<section class="phero">
    <div class="wrap bento">
        <div class="t s8 r2 h-main">
            <div>
                <p class="k">Errore 404: pagina non trovata</p>
                <h1 class="ph-title">Questa pagina non esiste. <em>Il tuo budget sì.</em></h1>
            </div>
            <div>
                <p class="hero__sub">Il link che hai seguito è sbagliato o la pagina è stata spostata. Da qui puoi tornare ai servizi o richiedere l’audit gratuito.</p>
                <div class="hero__actions">
                    <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
                    <a class="btn btn--ghost" href="{{ route('servizi') }}">Vedi i servizi</a>
                </div>
            </div>
        </div>
        <div class="t t--orange s4">
            <p class="k">Errore</p>
            <p class="g-num push" style="font-size:clamp(80px,9vw,140px)">404</p>
        </div>
        <a class="t t--grey s4" href="{{ route('home') }}">
            <span class="arrow" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span>
            <span class="k">Home</span>
            <span class="svc__title" style="font-size:clamp(20px,1.8vw,26px)">Torna alla pagina principale.</span>
        </a>
    </div>
</section>
@endsection
