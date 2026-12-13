{{-- Hero delle pagine interne, a riquadri. $title può contenere <em> (testo da config, non da utenti). $facts = [[valore, etichetta], ...] --}}
@php
    $ctaMap = [
        'audit' => ['Richiedi l’audit gratuito', route('audit')],
        'preventivo' => ['Richiedi un preventivo', route('preventivo')],
    ];
    [$ctaLabel, $ctaUrl] = $ctaMap[$cta ?? 'audit'];
    if (($cta ?? '') === 'preventivo' && !empty($project)) { $ctaUrl .= '?progetto='.$project; }
    $facts = $facts ?? [];
    $tones = ['t--orange', 't--grey', 't--dark'];
@endphp
<section class="phero" data-enter>
    <div class="wrap bento">
        <div class="t {{ $facts ? 's8' : 's12' }} h-main" style="--i:0; {{ $facts ? 'grid-row: span '.count($facts) : '' }}">
            <div>
                <p class="k">{{ $kicker }}</p>
                <h1 class="ph-title">{!! $title !!}</h1>
            </div>
            <div>
                <p class="hero__sub">{{ $sub }}</p>
                <div class="hero__actions">
                    <a class="btn" href="{{ $ctaUrl }}">{{ $ctaLabel }} <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg></a>
                    @isset($secondary)
                        <a class="btn btn--ghost" href="{{ $secondary[1] }}">{{ $secondary[0] }}</a>
                    @endisset
                </div>
            </div>
        </div>
        @foreach ($facts as $i => [$v, $l])
            <div class="t s4 {{ $tones[$i % 3] }}" style="--i:{{ $i + 1 }}">
                <p class="big big--m push">{{ $v }}</p>
                <p class="cap">{{ $l }}</p>
            </div>
        @endforeach
    </div>
</section>
