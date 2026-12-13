{{-- Chiusura con azione, a riquadri. $type = audit | preventivo --}}
@php $isQuote = ($type ?? 'audit') === 'preventivo'; @endphp
<section class="sec--close">
    <div class="wrap bento">
        @if ($isQuote)
            <div class="t t--dark s8 r2" style="justify-content:space-between; gap:28px; padding:clamp(28px,3vw,48px)">
                <p class="k">Preventivo su misura</p>
                <div>
                    <h2 class="c-title">Raccontaci il progetto. <span>Ti diciamo come lo costruiremmo.</span></h2>
                    <p class="c-sub">Descrivi cosa ti serve in qualche riga. Ti rispondiamo con le domande giuste e una proposta su misura.</p>
                </div>
                <p><a class="btn" href="{{ route('preventivo') }}@isset($project)?progetto={{ $project }}@endisset">Richiedi un preventivo <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a></p>
            </div>
            <div class="t t--orange s4">
                @php $fr = config('pav.cases.francigena'); @endphp
                <p class="k">{{ $fr['name'] }}</p>
                <p class="big push" style="margin-top:14px">{{ $fr['headline']['value'] }}</p>
                <p class="cap">{{ $fr['headline']['label'] }}</p>
            </div>
            <a class="t t--grey s4" href="{{ route('risultati') }}">
                <span class="arrow" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 12h15M13 6l6 6-6 6"/></svg></span>
                <span class="k">Risultati</span>
                <span class="svc__title" style="font-size:clamp(20px,1.8vw,26px)">Guarda i progetti già costruiti.</span>
            </a>
        @else
            <div class="t t--dark s8 r2" style="justify-content:space-between; gap:28px; padding:clamp(28px,3vw,48px)">
                <p class="k">Audit gratuito</p>
                <div>
                    <h2 class="c-title">Almeno 10 errori nel tuo account. <span>Trovati prima della call, gratis.</span></h2>
                    <p class="c-sub">Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget. Valore 340 €, per te zero.</p>
                </div>
                <p><a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a></p>
            </div>
            <div class="t t--orange s4">
                <p class="k">Errori trovati</p>
                <p class="big push" style="margin-top:14px">almeno 10</p>
                <p class="cap">prima della call</p>
            </div>
            <div class="t s4 t--grey">
                <p class="k">Valore</p>
                <p class="big push" style="margin-top:14px">340 €</p>
                <p class="cap">per te zero</p>
            </div>
        @endif
    </div>
</section>
