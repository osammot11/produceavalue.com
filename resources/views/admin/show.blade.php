@extends('admin.layout')

@section('title', $title)

@section('content')
<div class="adm__bar">
    <a style="color:var(--ink);font-weight:600" href="{{ route('admin', $tab === 'preventivi' ? ['tipo' => 'preventivi'] : []) }}">Torna all’elenco</a>
</div>

<article class="t">
    <p class="k">{{ $title }} · {{ $item->created_at->timezone('Europe/Rome')->format('d/m/Y H:i') }}</p>
    <h1 style="font-size:26px;margin-top:8px">{{ $item->name }}</h1>

    <dl class="adm__dl">
        @foreach($rows as $label => $value)
            <dt>{{ $label }}</dt>
            <dd>
                @if($label === 'Email')
                    <a href="mailto:{{ $value }}">{{ $value }}</a>
                @else
                    {{ filled($value) ? $value : '(non indicato)' }}
                @endif
            </dd>
        @endforeach
    </dl>

    <p class="k">{{ $longLabel }}</p>
    <div class="adm__long">{{ filled($long) ? $long : '(non indicato)' }}</div>

    <p style="margin-top:24px">
        <a class="btn" href="mailto:{{ $item->email }}">Rispondi via email</a>
    </p>
</article>
@endsection
