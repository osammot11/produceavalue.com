@php
    $services = config('pav.services');
    $groups = [
        'marketing' => 'Marketing con garanzia',
        'sviluppo' => 'Sviluppo su misura',
    ];
    $onServices = request()->routeIs('servizi', 'servizi.show');
@endphp
<header class="nav" data-nav>
    <div class="wrap nav__bar">
        <a class="mark" href="{{ route('home') }}" aria-label="Produce a Value, home">
            <b aria-hidden="true"><i></i><i></i><i></i><i></i></b><span class="mark__name">Produce a Value</span>
        </a>

        <nav class="nav__links" id="menu" aria-label="Principale">
            <div class="nav__drop" data-drop>
                <button class="nav__item nav__drop-btn" type="button" aria-expanded="false" aria-controls="mega" data-drop-btn @if($onServices) aria-current="true" @endif>
                    Servizi
                    <svg class="nav__chev" viewBox="0 0 12 12" aria-hidden="true"><path d="M2 4l4 4 4-4"/></svg>
                </button>
                <div class="mega" id="mega" data-drop-panel>
                    <div class="mega__inner">
                        @foreach ($groups as $gKey => $gLabel)
                            <div class="mega__group">
                                <p class="mega__h">{{ $gLabel }}</p>
                                <ul class="mega__list">
                                    @foreach ($services as $slug => $s)
                                        @continue($s['group'] !== $gKey)
                                        <li>
                                            <a class="mega__link" href="{{ route('servizi.show', $slug) }}" @if(request()->is('servizi/'.$slug)) aria-current="page" @endif>
                                                <span class="mega__name">{{ $s['nav'] }}</span>
                                                <span class="mega__note">{{ $s['nav_note'] }}</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                        <a class="mega__all" href="{{ route('servizi') }}">Vedi tutti i servizi</a>
                    </div>
                </div>
            </div>
            <a class="nav__item" href="{{ route('risultati') }}" @if(request()->routeIs('risultati')) aria-current="page" @endif>Risultati</a>
            <a class="nav__item" href="{{ route('consulenza') }}" @if(request()->routeIs('consulenza')) aria-current="page" @endif>Consulenza</a>
            <a class="nav__item" href="{{ route('garanzia') }}" @if(request()->routeIs('garanzia')) aria-current="page" @endif>Garanzia</a>
            <a class="btn btn--sm nav__cta" href="{{ route('audit') }}">Richiedi l’audit gratuito</a>
        </nav>

        <button class="nav__toggle" type="button" aria-expanded="false" aria-controls="menu" data-menu-toggle>
            <span class="nav__toggle-label">Menu</span>
        </button>
    </div>
</header>
