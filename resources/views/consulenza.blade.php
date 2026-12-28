@extends('layouts.app')

@section('title', 'Consulenza a ore con Tommaso Giovannoni — Produce a Value')
@section('description', 'Consulenza diretta su Meta Ads, funnel, e-commerce e sviluppo. Pacchetti da 1, 3 o 9 ore: da 297 € a 157 € l’ora, IVA esclusa.')
@section('hide_ps', '1')

@section('content')
@php
    $hourPrice = config('pav.consulting.hour_price');
    $packages = config('pav.consulting.packages');
    $eur = fn ($n) => number_format($n, 0, ',', '.').' €';
    $spans = \App\Support\Bento::spans(count($packages));
    $tones = [1 => '', 3 => 't--grey', 9 => 't--orange'];
    $selected = (int) old('hours', request('pacchetto'));
    $bestHours = array_key_last($packages);
    $bestRate = round($packages[$bestHours] / $bestHours);
    $bestCut = round((1 - $packages[$bestHours] / ($hourPrice * $bestHours)) * 100);
@endphp

@include('partials.page-hero', [
    'title' => 'Consulenza diretta con Tommaso Giovannoni. <em>Paghi solo le ore che usi.</em>',
    'sub' => 'Niente contratto trimestrale e niente fee mensile. Scegli un pacchetto di ore e lo usiamo per lavorare insieme su campagne Meta, funnel, store o sviluppo. Più ore prendi, meno costa ogni ora.',
    'cta' => 'consulenza',
    'facts' => [
        [$eur($hourPrice), 'per un’ora singola, IVA esclusa'],
        [$eur($bestRate), 'l’ora con il pacchetto da '.$bestHours.' ore'],
        ['−'.$bestCut.'%', 'sul prezzo orario con '.$bestHours.' ore'],
    ],
])

<section class="sec--packs" id="pacchetti">
    <div class="wrap bento">
        <div class="t s12 head-t">
            <div>
                <h2 class="sec__title">Tre pacchetti, un solo prezzo pieno.</h2>
            </div>
            <p class="lead">L’ora singola costa {{ $eur($hourPrice) }}. Ogni pacchetto più grande abbassa il prezzo di ogni ora. Tutti i prezzi sono IVA esclusa.</p>
        </div>

        @foreach ($packages as $hours => $price)
            @php
                $rate = $price / $hours;
                $full = $hourPrice * $hours;
                $save = $full - $price;
                $cut = round((1 - $price / $full) * 100);
                $tone = $tones[$hours] ?? '';
            @endphp
            <div class="t s{{ $spans[$loop->index] }} {{ $tone }} pack-t">
                <h3 class="pack-t__h">{{ $hours }} {{ $hours === 1 ? 'ora' : 'ore' }}</h3>
                <div class="push">
                    <p class="big">{{ $eur($price) }}</p>
                    <p class="cap">+ IVA</p>
                </div>
                <dl class="pack-t__rows">
                    <div><dt>Prezzo all’ora</dt><dd>{{ $eur(round($rate)) }}</dd></div>
                    <div>
                        <dt>Risparmio</dt>
                        <dd>{{ $save > 0 ? $eur($save).' (−'.$cut.'%)' : 'prezzo pieno' }}</dd>
                    </div>
                </dl>
                <a class="btn {{ $tone === 't--orange' ? 'btn--white' : '' }} pack-t__btn" href="{{ route('consulenza', ['pacchetto' => $hours]) }}#modulo">Scegli {{ $hours }} {{ $hours === 1 ? 'ora' : 'ore' }}</a>
            </div>
        @endforeach
    </div>
</section>

<section class="sec--uses">
    <div class="wrap bento">
        <div class="s5 side-l">
            <h2 class="sec__title">Cosa facciamo in quelle ore.</h2>
            <p class="lead mt">L’argomento lo scegli tu. Lavoriamo sui tuoi account e sui tuoi dati, in diretta, non su esempi presi da un corso.</p>
        </div>
        <div class="s7">
            <ul class="lines lines--ico">
                <li>@include('partials.icon', ['name' => 'chart-column-increasing'])<span>Rivediamo il tuo account Meta Ads campagna per campagna e decidiamo cosa spegnere, cosa scalare e cosa testare.</span></li>
                <li>@include('partials.icon', ['name' => 'rocket'])<span>Prepariamo la strategia del prossimo lancio o della prossima promozione, con budget e creatività.</span></li>
                <li>@include('partials.icon', ['name' => 'pen-line'])<span>Correggiamo copy, angoli e creatività delle inserzioni prima che partano.</span></li>
                <li>@include('partials.icon', ['name' => 'shopping-cart'])<span>Analizziamo store, funnel e checkout e scegliamo i test da fare per primi.</span></li>
                <li>@include('partials.icon', ['name' => 'mail'])<span>Impostiamo campagne email e automazioni.</span></li>
                <li>@include('partials.icon', ['name' => 'graduation-cap'])<span>Formiamo la persona che nel tuo team gestisce le ads.</span></li>
                <li>@include('partials.icon', ['name' => 'code-xml'])<span>Risolviamo dubbi tecnici su Shopify, Laravel, pagamenti e tracciamento.</span></li>
            </ul>
        </div>
    </div>
</section>

<section class="sec--why">
    <div class="wrap bento">
        <div class="t s12 head-t">
            <div>
                <h2 class="sec__title">Dal pacchetto alla prima sessione.</h2>
            </div>
            <p class="lead">Tre passaggi, senza contratti da firmare.</p>
        </div>
        <div class="t t--open s4">
            <h3 class="spec-t">Scegli il pacchetto</h3>
            <p class="spec-d">Compili il modulo e scrivi su cosa vuoi lavorare, così arriviamo alla prima sessione già preparati.</p>
        </div>
        <div class="t t--open s4">
            <h3 class="spec-t">Ricevi fattura e calendario</h3>
            <p class="spec-d">Ti scriviamo con la fattura del pacchetto e il link per fissare le sessioni.</p>
        </div>
        <div class="t t--open s4">
            <h3 class="spec-t">Usi le ore come ti servono</h3>
            <p class="spec-d">Una sessione lunga o più incontri brevi, finché il pacchetto non finisce.</p>
        </div>
    </div>
</section>

<section class="sec--form" id="modulo">
    <div class="wrap bento">
        <div class="t s5 h-main" style="align-self:start">
            <div>
                <h2 class="sec__title">Richiedi il tuo pacchetto di ore.</h2>
            </div>
            <p class="hero__sub">Dopo la richiesta ti mandiamo fattura e link per prenotare. Se l’argomento è più adatto all’audit gratuito o a un servizio con garanzia, te lo diciamo prima.</p>
        </div>

        <div class="t s7 form-t">
            @if (session('consulting_sent'))
                <div class="sent" role="status" tabindex="-1" data-sent>
                    <p class="sent__k">Abbiamo ricevuto la tua richiesta.</p>
                    <p class="sent__v">Leggiamo su cosa vuoi lavorare e ti scriviamo con la fattura del pacchetto e il link per fissare la prima sessione.</p>
                    <a class="link-u" href="{{ route('risultati') }}">Intanto guarda i risultati dei clienti</a>
                </div>
            @else
                <form class="audit" method="POST" action="{{ route('consulenza.store') }}#modulo" novalidate data-steps="off">
                    @csrf
                    <div class="audit__hp" aria-hidden="true">
                        <label for="azienda_web">Non compilare questo campo</label>
                        <input type="text" id="azienda_web" name="azienda_web" tabindex="-1" autocomplete="off">
                    </div>
                    <fieldset class="audit__step">
                        <legend class="audit__legend">Il pacchetto</legend>

                        <div class="field" data-field="hours">
                            <p class="field__label" id="lbl-hours">Quante ore vuoi?</p>
                            <div class="choices" role="radiogroup" aria-labelledby="lbl-hours">
                                @foreach ($packages as $hours => $price)
                                    <label class="choice">
                                        <input type="radio" name="hours" value="{{ $hours }}" @checked($selected === $hours) required>
                                        <span>{{ $hours }} {{ $hours === 1 ? 'ora' : 'ore' }}, {{ $eur($price) }} + IVA</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('hours')<p class="field__error">{{ $message }}</p>@enderror
                        </div>

                        <div class="field" data-field="topic">
                            <label class="field__label" for="topic">Su cosa vuoi lavorare</label>
                            <textarea class="input input--area" id="topic" name="topic" rows="5" required>{{ old('topic') }}</textarea>
                            @error('topic')<p class="field__error">{{ $message }}</p>@enderror
                        </div>

                        <div class="field-row">
                            <div class="field" data-field="name">
                                <label class="field__label" for="name">Nome e cognome</label>
                                <input class="input" type="text" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required>
                                @error('name')<p class="field__error">{{ $message }}</p>@enderror
                            </div>
                            <div class="field" data-field="email">
                                <label class="field__label" for="email">Email</label>
                                <input class="input" type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" inputmode="email" required>
                                @error('email')<p class="field__error">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="field" data-field="website_opt">
                            <label class="field__label" for="website">Sito o store <span class="field__opt">facoltativo</span></label>
                            <input class="input" type="text" id="website" name="website" value="{{ old('website') }}" autocomplete="url" inputmode="url">
                        </div>

                        <div class="field" data-field="privacy">
                            <label class="check">
                                <input type="checkbox" name="privacy" value="1" @checked(old('privacy')) required>
                                <span>Ho letto l’<a href="{{ route('privacy') }}">informativa privacy</a>.</span>
                            </label>
                            @error('privacy')<p class="field__error">{{ $message }}</p>@enderror
                        </div>

                        <div class="audit__actions">
                            <button class="btn audit__submit" type="submit">Richiedi il pacchetto</button>
                        </div>
                    </fieldset>
                </form>
            @endif
        </div>
    </div>
</section>

@include('partials.faq', [
    'title' => 'Domande sulla consulenza.',
    'faq' => [
        ['I prezzi includono l’IVA?', 'No: tutti i prezzi sono IVA esclusa. Con l’IVA al 22% l’ora singola costa 362,34 €.'],
        ['Che differenza c’è con l’audit gratuito?', 'L’audit lo prepariamo noi, prima della call, e ti mostra gli errori del tuo account. La consulenza è tempo tuo: scegli l’argomento e ci lavoriamo insieme, in diretta.'],
        ['E con la gestione con garanzia?', 'Con la gestione le campagne le facciamo noi e il +25% è scritto nel contratto. Con la consulenza le porti avanti tu o il tuo team, con Tommaso accanto. Paghi le ore, senza garanzia sul risultato.'],
        ['Con chi parlo durante le sessioni?', 'Con Tommaso Giovannoni, direttamente. Nessun junior e nessun passaggio di consegne.'],
    ],
])
@endsection
