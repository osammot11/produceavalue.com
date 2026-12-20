{{-- Un caso cliente come riquadro bento. $case da config('pav.cases'), $span (classe s*), $tone (t--grey|t--dark|''), $detailed per la pagina risultati. --}}
<article class="t {{ $span ?? 's6' }} {{ $tone ?? '' }} {{ !empty($detailed) ? 'case--detailed' : '' }}">
    <header class="case__head">
        <h3 class="case__name">{{ $case['name'] }}</h3>
    </header>
    <p class="case__what">{{ $case['what'] }}</p>
    <p class="case__value">{{ $case['headline']['value'] }}</p>
    <p class="case__label">{{ $case['headline']['label'] }}</p>
    @if (!empty($compare))
        <div class="compare" aria-hidden="true"><span style="height:67.1%">1.008</span><span class="now" style="height:100%">1.502</span></div>
    @endif
    @if (!empty($detailed))
        <p class="case__story">{{ $case['story'] }}</p>
    @endif
    <dl class="case__rows">
        @foreach (!empty($detailed) ? $case['rows'] : array_slice($case['rows'], 0, 3) as [$k, $v])
            <div><dt>{{ $k }}</dt><dd>{{ $v }}</dd></div>
        @endforeach
    </dl>
    @if (!empty($case['url']))
    <a class="case__link" href="{{ $case['url'] }}" target="_blank" rel="noopener">{{ $case['domain'] }}</a>
    @endif
</article>
