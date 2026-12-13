{{-- Un caso cliente come riquadro bento. $case da config('pav.cases'), $span (classe s*), $tone (t--grey|t--dark|''), $detailed per la pagina risultati. --}}
<article class="t {{ $span ?? 's6' }} {{ $tone ?? '' }} {{ !empty($detailed) ? 'case--detailed' : '' }}">
    <header class="case__head">
        <h3 class="case__name">{{ $case['name'] }}</h3>
        <span class="k" style="text-align:right">{{ $case['service'] }}</span>
    </header>
    <p class="case__what">{{ $case['what'] }}</p>
    <p class="case__value" data-tally>{{ $case['headline']['value'] }}</p>
    <p class="case__label">{{ $case['headline']['label'] }}</p>
    @if (!empty($compare))
        <div class="compare" aria-hidden="true"><span style="height:max(20%, 24px)">66</span><span class="now" style="height:100%">336</span></div>
    @endif
    @if (!empty($detailed))
        <p class="case__story">{{ $case['story'] }}</p>
    @endif
    <dl class="case__rows">
        @foreach (!empty($detailed) ? $case['rows'] : array_slice($case['rows'], 0, 3) as [$k, $v])
            <div><dt>{{ $k }}</dt><dd>{{ $v }}</dd></div>
        @endforeach
    </dl>
    <a class="case__link" href="{{ $case['url'] }}" target="_blank" rel="noopener">{{ $case['domain'] }} <svg class="ico-ext" viewBox="0 0 16 16" aria-hidden="true"><path d="M5 3h8v8M13 3L3 13"/></svg></a>
</article>
