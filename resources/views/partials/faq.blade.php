{{-- Domande frequenti a riquadri: $faq = [[domanda, risposta], ...], $title opzionale. --}}
<section class="sec--faq">
    <div class="wrap bento">
        <div class="s4" style="align-self:start">
            <h2 class="sec__title" >{{ $title ?? 'Domande che ci fanno prima di firmare.' }}</h2>
        </div>
        <div class="s8" style="align-content:start">
            @foreach ($faq as [$q, $a])
                <details class="faq-t" @if($loop->first) open @endif>
                    <summary>{{ $q }}<span class="faq__icon" aria-hidden="true"></span></summary>
                    <p class="faq__a">{{ $a }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
