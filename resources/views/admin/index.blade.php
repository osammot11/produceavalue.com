@extends('admin.layout')

@section('title', $tab === 'audit' ? 'Richieste audit' : 'Richieste preventivo')

@section('content')
<div class="adm__bar">
    <h1 style="font-size:28px">Richieste ricevute</h1>
    <form method="post" action="{{ route('admin.logout') }}">
        @csrf
        <button class="btn btn--ghost btn--sm" type="submit">Esci</button>
    </form>
</div>

<nav class="adm__tabs" aria-label="Tipo di richiesta">
    <a class="adm__tab" href="{{ route('admin') }}" @if($tab === 'audit') aria-current="page" @endif>Audit ({{ $counts['audit'] }})</a>
    <a class="adm__tab" href="{{ route('admin', ['tipo' => 'preventivi']) }}" @if($tab === 'preventivi') aria-current="page" @endif>Preventivi ({{ $counts['preventivi'] }})</a>
</nav>

<div class="t">
    @if($items->isEmpty())
        <p class="adm__muted">Nessuna richiesta per ora.</p>
    @else
        <table class="adm__table">
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Nome</th>
                    <th class="adm__hide-sm">Email</th>
                    <th class="adm__hide-sm">{{ $tab === 'audit' ? 'Sito' : 'Progetto' }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                    @php($url = $tab === 'audit' ? route('admin.audit', $item) : route('admin.quote', $item))
                    <tr>
                        <td class="adm__muted">{{ $item->created_at->timezone('Europe/Rome')->format('d/m/Y H:i') }}</td>
                        <td><a href="{{ $url }}">{{ $item->name }}</a></td>
                        <td class="adm__hide-sm">{{ $item->email }}</td>
                        <td class="adm__hide-sm">
                            {{ $tab === 'audit' ? $item->website : config('pav.project_types.'.$item->project_type, $item->project_type) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if($items->hasPages())
            <div class="adm__pager">
                <span>@if($items->previousPageUrl())<a href="{{ $items->previousPageUrl() }}">Più recenti</a>@endif</span>
                <span class="adm__muted">Pagina {{ $items->currentPage() }} di {{ $items->lastPage() }}</span>
                <span>@if($items->nextPageUrl())<a href="{{ $items->nextPageUrl() }}">Meno recenti</a>@endif</span>
            </div>
        @endif
    @endif
</div>
@endsection
