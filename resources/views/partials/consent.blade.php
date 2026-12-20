{{-- Banner cookie (linee guida Garante 2021): Accetta e Rifiuta con lo stesso peso, la X vale come rifiuto, scelta per categoria. Logica in public/js/app.js. --}}
<section class="consent" data-consent hidden aria-labelledby="consent-title" role="dialog" aria-modal="false">
    <button class="consent__x" type="button" data-consent-reject aria-label="Chiudi e rifiuta i cookie non necessari">
        <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3 3l10 10M13 3L3 13"/></svg>
    </button>
    <p class="list-h" id="consent-title">Cookie</p>
    <p class="consent__txt">Usiamo cookie tecnici, sempre attivi, e, solo se accetti, il Meta Pixel e la Conversions API per misurare le campagne su Facebook e Instagram. <a href="{{ route('cookie') }}">Cookie policy</a></p>

    <form class="consent__prefs" data-consent-prefs hidden>
        <label class="consent__opt">
            <input type="checkbox" checked disabled>
            <span><b>Tecnici</b> Servono al sito per funzionare. Sempre attivi.</span>
        </label>
        <label class="consent__opt">
            <input type="checkbox" name="marketing" data-consent-marketing>
            <span><b>Marketing</b> Meta Pixel e Conversions API: misurano chi arriva dagli annunci e chi invia una richiesta.</span>
        </label>
    </form>

    <div class="consent__btns">
        <button class="btn btn--sm" type="button" data-consent-reject>Rifiuta</button>
        <button class="btn btn--ghost btn--sm" type="button" data-consent-custom>Personalizza</button>
        <button class="btn btn--sm" type="button" data-consent-save hidden>Salva le scelte</button>
        <button class="btn btn--sm" type="button" data-consent-accept>Accetta</button>
    </div>
</section>
