{{-- Domande frequenti a riquadri: $faq = [[domanda, risposta], ...], $title opzionale. --}}
<section class="sec--faq">
    <div class="wrap bento">
        <div class="t t--grey s4" style="align-self:start">
            <p class="k">Domande frequenti</p>
            <h2 class="sec__title" style="margin-top:14px">{{ $title ?? 'Domande che ci fanno prima di firmare.' }}</h2>
        </div>
        <div class="s8" style="display:grid; gap:var(--gap); align-content:start">
            @foreach ($faq as [$q, $a])
                <details class="t faq-t" @if($loop->first) open @endif>
                    <summary>{{ $q }}<span class="faq__icon" aria-hidden="true"></span></summary>
                    <p class="faq__a">{{ $a }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
