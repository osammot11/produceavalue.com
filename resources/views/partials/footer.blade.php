<footer class="foot">
    <div class="wrap bento">
        @unless ($hidePs ?? false)
            <div class="s12 ps ps--l">
                <p><b>P.S.</b>Riassunto per chi è arrivato qui scorrendo: ti mostriamo almeno 10 errori gratis. Se poi lavoriamo insieme e il ROAS non sale del 25% in 90 giorni, la fee te la ridiamo. L’unico modo per perderci è continuare a pagare chi non garantisce niente.</p>
                <a class="btn" href="{{ route('audit') }}">Richiedi l’audit gratuito</a>
            </div>
        @endunless

        <div class="s3 foot__brand">
            <a class="mark" href="{{ route('home') }}" aria-label="Produce a Value, home"><b aria-hidden="true"><i></i><i></i><i></i><i></i></b><span>Produce a Value</span></a>
            <p class="cap push">Performance marketing per e-commerce e lead generation, con il risultato scritto nel contratto.</p>
        </div>
        <nav class="s3" aria-label="Marketing con garanzia">
            <p class="foot__h">Marketing con garanzia</p>
            @foreach (config('pav.services') as $slug => $s)
                @continue($s['group'] !== 'marketing')
                <a href="{{ route('servizi.show', $slug) }}">{{ $s['nav'] }}</a>
            @endforeach
        </nav>
        <nav class="s3" aria-label="Sviluppo su misura">
            <p class="foot__h">Sviluppo su misura</p>
            @foreach (config('pav.services') as $slug => $s)
                @continue($s['group'] !== 'sviluppo')
                <a href="{{ route('servizi.show', $slug) }}">{{ $s['nav'] }}</a>
            @endforeach
        </nav>
        <nav class="s3" aria-label="Agenzia">
            <p class="foot__h">Agenzia</p>
            <a href="{{ route('risultati') }}">Risultati</a>
            <a href="{{ route('garanzia') }}">Garanzia</a>
            <a href="{{ route('audit') }}">Audit gratuito</a>
            <a href="{{ route('preventivo') }}">Preventivo sviluppo</a>
            <a href="{{ route('consulenza') }}">Consulenza a ore</a>
        </nav>
        <div class="s12 foot__legal">
            <span>© {{ date('Y') }} Produce a Value</span>
            <a href="{{ route('privacy') }}">Privacy</a>
            <a href="{{ route('cookie') }}">Cookie</a>
            <button class="foot__link" type="button" data-consent-open>Preferenze cookie</button>
            <span>I nomi dei brand citati appartengono ai rispettivi proprietari.</span>
        </div>
    </div>
</footer>
