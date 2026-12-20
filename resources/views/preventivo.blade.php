@extends('layouts.app')

@section('title', 'Preventivo per sviluppo su misura — Produce a Value')
@section('description', 'Funnel custom, ticketing per eventi, e-commerce Shopify o 100% custom. Raccontaci il progetto e ricevi una proposta su misura.')
@section('hide_ps', '1')

@section('content')
@php $selected = old('project_type', request('progetto')); @endphp
<section class="phero" data-enter>
    <div class="wrap bento">
        <div class="t s5 h-main" style="--i:0; align-self:start">
            <div>
                <h1 class="ph-title">Raccontaci il progetto. <em>Ti diciamo come lo costruiremmo.</em></h1>
            </div>
            <p class="hero__sub">Funnel, biglietteria o e-commerce: descrivi cosa ti serve e cosa non funziona con lo strumento che usi oggi. Ti rispondiamo con le domande giuste e una proposta su misura.</p>
            <dl class="form-facts">
                <div><dt>Iscritti Francigena</dt><dd>+49%</dd></div>
                <div><dt>Commissioni per biglietto</dt><dd>−79%</dd></div>
                <div><dt>Velocità del sito</dt><dd>+86%</dd></div>
            </dl>
        </div>

        <div class="t s7 form-t" id="modulo" style="--i:1">
            @if (session('quote_sent'))
                <div class="sent" role="status" tabindex="-1" data-sent>
                    <p class="sent__k">Abbiamo ricevuto la tua richiesta.</p>
                    <p class="sent__v">Leggiamo la descrizione del progetto e ti scriviamo per approfondire prima di mandarti la proposta.</p>
                    <a class="link-u" href="{{ route('risultati') }}">Intanto guarda i risultati dei clienti</a>
                </div>
            @else
                <form class="audit" method="POST" action="{{ route('preventivo.store') }}" novalidate data-steps="off">
                    @csrf
                    <div class="audit__hp" aria-hidden="true">
                        <label for="azienda_web">Non compilare questo campo</label>
                        <input type="text" id="azienda_web" name="azienda_web" tabindex="-1" autocomplete="off">
                    </div>
                    <fieldset class="audit__step">
                        <legend class="audit__legend">Il tuo progetto</legend>

                        <div class="field" data-field="project_type">
                            <p class="field__label" id="lbl-project">Cosa ti serve?</p>
                            <div class="choices" role="radiogroup" aria-labelledby="lbl-project">
                                @foreach (config('pav.project_types') as $value => $label)
                                    <label class="choice">
                                        <input type="radio" name="project_type" value="{{ $value }}" @checked($selected === $value) required>
                                        <span>{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('project_type')<p class="field__error">{{ $message }}</p>@enderror
                        </div>

                        <div class="field" data-field="description">
                            <label class="field__label" for="description">Descrivi il progetto</label>
                            <textarea class="input input--area" id="description" name="description" rows="5" required>{{ old('description') }}</textarea>
                            @error('description')<p class="field__error">{{ $message }}</p>@enderror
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
                            <label class="field__label" for="website">Sito attuale <span class="field__opt">facoltativo</span></label>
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
                            <button class="btn audit__submit" type="submit">Richiedi un preventivo</button>
                        </div>
                    </fieldset>
                </form>
            @endif
        </div>
    </div>
</section>

@php
    $dev = array_filter(config('pav.services'), fn ($s) => $s['group'] === 'sviluppo');
@endphp
<section class="sec--catalog">
    <div class="wrap bento">
        <div class="t s12 head-t">
            <div>
                <h2 class="sec__title">I progetti che costruiamo su misura.</h2>
            </div>
            <p class="lead">Quattro tipi di progetto, tutti scritti da zero e collegati direttamente ai provider di pagamento.</p>
        </div>
        @foreach ($dev as $slug => $s)
            <a class="s12 svc-row" href="{{ route('servizi.show', $slug) }}">
                    <span class="svc-row__t">{{ $s['nav'] }}</span>
                    <span class="svc-row__d">{{ $s['sub'] }}</span>
                </a>
        @endforeach
    </div>
</section>
@endsection
