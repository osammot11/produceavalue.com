{{-- Blocco garanzia a riquadri: $terms = [[etichetta, testo], ...], $conditions = [...], $title opzionale --}}
@php
    $spans = \App\Support\Bento::spans(count($terms));
    $tones = ['t--orange', '', 't--dark'];
@endphp
<section class="sec--guarantee">
    <div class="wrap bento">
        <div class="t s12 head-t">
            <div>
                <h2 class="sec__title">{{ $title ?? 'La garanzia, senza asterischi.' }}</h2>
            </div>
            @unless (request()->routeIs('garanzia'))
                <a class="link-u" href="{{ route('garanzia') }}">Leggi la garanzia completa</a>
            @endunless
        </div>
        @foreach ($terms as $i => [$k, $v])
            <div class="t s{{ count($terms) === 1 ? 7 : $spans[$i] }} {{ $tones[$i % 3] }}">
                <h3 class="spec-t" style="margin-top:0">{{ $k }}</h3>
                <p class="term__v">{{ $v }}</p>
                @if (count($terms) === 1)
                    <p class="g-num push" aria-hidden="true" style="font-size:clamp(80px,9vw,140px); padding-top:24px">+25%</p>
                @endif
            </div>
        @endforeach
        <div class="t t--open {{ count($terms) === 1 ? 's5' : 's12' }}">
            <h3 class="list-h">Le condizioni, da leggere prima</h3>
            <ol class="rules">
                @foreach ($conditions as $c)
                    <li>{{ $c }}</li>
                @endforeach
            </ol>
        </div>
    </div>
</section>
