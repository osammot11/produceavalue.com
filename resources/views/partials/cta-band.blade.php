{{-- Chiusura con azione. $type = audit | preventivo --}}
@php $isQuote = ($type ?? 'audit') === 'preventivo'; $fr = config('pav.cases.francigena'); @endphp
<section class="sec--close">
    <div class="wrap bento">
        <div class="t t--dark s8 close-t">
            @if ($isQuote)
                <div>
                    <h2 class="c-title">Raccontaci il progetto. <span>Ti diciamo come lo costruiremmo.</span></h2>
                    <p class="c-sub">Descrivi cosa ti serve in qualche riga. Ti rispondiamo con le domande giuste e una proposta su misura.</p>
                </div>
                <p><a class="btn" href="{{ route('preventivo') }}@isset($project)?progetto={{ $project }}@endisset">Richiedi un preventivo</a></p>
            @else
                <div>
                    <h2 class="c-title">Troviamo almeno 10 errori nel tuo account. <span>Prima della call, gratis.</span></h2>
                    <p class="c-sub">Analizziamo a mano campagne, store o funnel ed email. In call ti mostriamo cosa sta bruciando budget.</p>
                </div>
                <p><a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito</a></p>
            @endif
        </div>
        <div class="t t--orange s4">
            @if ($isQuote)
                <p class="big push">{{ $fr['headline']['value'] }}</p>
                <p class="cap">{{ $fr['headline']['label'] }}, {{ $fr['name'] }}</p>
            @else
                <p class="big push">340 €</p>
                <p class="cap">è il valore dell’audit. Per te è gratuito.</p>
            @endif
        </div>
    </div>
</section>
