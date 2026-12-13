<form class="audit" method="POST" action="{{ route('audit.store') }}" novalidate data-steps="{{ $errors->any() ? 'off' : 'on' }}">
    @csrf

    <div class="audit__hp" aria-hidden="true">
        <label for="azienda_web">Non compilare questo campo</label>
        <input type="text" id="azienda_web" name="azienda_web" tabindex="-1" autocomplete="off">
    </div>

    <p class="audit__progress" data-progress aria-live="polite">Passo <span data-step-now>1</span> di 2</p>

    <fieldset class="audit__step" data-step="1">
        <legend class="audit__legend">La tua attività</legend>

        <div class="field" data-field="business_type">
            <p class="field__label" id="lbl-type">Che tipo di attività hai?</p>
            <div class="choices" role="radiogroup" aria-labelledby="lbl-type">
                @foreach (config('pav.business_types') as $value => $label)
                    <label class="choice">
                        <input type="radio" name="business_type" value="{{ $value }}" @checked(old('business_type') === $value) required>
                        <span>{{ $label }}</span>
                    </label>
                @endforeach
            </div>
            @error('business_type')<p class="field__error">{{ $message }}</p>@enderror
        </div>

        <div class="field" data-field="monthly_spend">
            <p class="field__label" id="lbl-spend">Quanto investi al mese in pubblicità?</p>
            <div class="choices" role="radiogroup" aria-labelledby="lbl-spend">
                @foreach (config('pav.spend_ranges') as $value => $label)
                    <label class="choice">
                        <input type="radio" name="monthly_spend" value="{{ $value }}" @checked(old('monthly_spend') === $value) required>
                        <span>{{ $label }}</span>
                    </label>
                @endforeach
            </div>
            @error('monthly_spend')<p class="field__error">{{ $message }}</p>@enderror
        </div>

        <button class="btn audit__next" type="button" data-next>Continua al passo 2</button>
    </fieldset>

    <fieldset class="audit__step" data-step="2">
        <legend class="audit__legend">Dove ti mandiamo l’audit</legend>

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

        <div class="field" data-field="website">
            <label class="field__label" for="website">Sito o store da analizzare</label>
            <input class="input" type="text" id="website" name="website" value="{{ old('website') }}" autocomplete="url" inputmode="url" required>
            @error('website')<p class="field__error">{{ $message }}</p>@enderror
        </div>

        <div class="field" data-field="problem">
            <label class="field__label" for="problem">Cosa non funziona oggi <span class="field__opt">facoltativo</span></label>
            <textarea class="input input--area" id="problem" name="problem" rows="3">{{ old('problem') }}</textarea>
        </div>

        <div class="field" data-field="privacy">
            <label class="check">
                <input type="checkbox" name="privacy" value="1" @checked(old('privacy')) required>
                <span>Acconsento al trattamento dei dati per ricevere l’audit, come da <a href="{{ route('privacy') }}">informativa privacy</a>.</span>
            </label>
            @error('privacy')<p class="field__error">{{ $message }}</p>@enderror
        </div>

        <div class="audit__actions">
            <button class="btn audit__submit" type="submit">Richiedi l’audit gratuito</button>
            <button class="audit__back" type="button" data-back>Torna al passo 1</button>
        </div>
    </fieldset>
</form>
