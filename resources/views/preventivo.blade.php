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
                <p class="k">Preventivo per sviluppo su misura</p>
                <h1 class="ph-title">Raccontaci il progetto. <em>Ti diciamo come lo costruiremmo.</em></h1>
            </div>
            <p class="hero__sub" style="margin-top:20px">Funnel, biglietteria o e-commerce: descrivi cosa ti serve e cosa non funziona con lo strumento che usi oggi. Ti rispondiamo con le domande giuste e una proposta su misura.</p>
            <dl class="form-facts">
                <div><dt>Ticketing Francigena</dt><dd>66 → 336</dd></div>
                <div><dt>Commissioni di pagamento</dt><dd>−60%</dd></div>
                <div><dt>Velocità del sito</dt><dd>+86%</dd></div>
            </dl>
        </div>

        <div class="t s7 form-t" id="modulo" style="--i:1">
            @if (session('quote_sent'))
                <div class="sent" role="status" tabindex="-1" data-sent>
                    <p class="sent__k">Richiesta ricevuta.</p>
                    <p class="sent__v">Leggiamo la descrizione del progetto e ti scriviamo per approfondire prima di mandarti la proposta.</p>
                    <a class="link-arrow" href="{{ route('risultati') }}">Intanto guarda i risultati dei clienti</a>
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
                                <span>Acconsento al trattamento dei dati per ricevere il preventivo, come da <a href="{{ route('privacy') }}">informativa privacy</a>.</span>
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
    $spans = \App\Support\Bento::spans(count($dev));
    $tones = ['', 't--dark', '', 't--grey'];
    $i = 0;
@endphp
<section class="sec--catalog">
    <div class="wrap bento">
        <div class="t s12 t--grey head-t">
            <div>
                <p class="k">Su misura</p>
                <h2 class="sec__title">Cosa costruiamo.</h2>
            </div>
            <p class="lead">Quattro tipi di progetto, tutti scritti da zero e collegati direttamente ai provider di pagamento.</p>
        </div>
        @foreach ($dev as $slug => $s)
            <a class="t s{{ $spans[$i] }} {{ $tones[$i % 4] }}" href="{{ route('servizi.show', $slug) }}" style="min-height:min(30vh, 260px)">
                <span class="arrow" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span>
                <span class="k">{{ $s['nav'] }}</span>
                <span class="svc__title">{{ strip_tags($s['title']) }}</span>
                <span class="svc__note" style="font-size:15px; max-width:52ch">{{ $s['sub'] }}</span>
            </a>
            @php $i++; @endphp
        @endforeach
    </div>
</section>
@endsection
