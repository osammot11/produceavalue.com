@extends('admin.layout')

@section('title', 'Accesso')

@section('content')
<div class="t" style="max-width:420px;margin:10vh auto 0">
    <p class="k">Area riservata</p>
    <h1 style="font-size:24px;margin:8px 0 20px">Richieste ricevute</h1>
    <form method="post" action="{{ route('admin.login.store') }}" class="field">
        @csrf
        <label class="field__label" for="password">Password</label>
        <input class="input" type="password" id="password" name="password" required autofocus autocomplete="current-password">
        @error('password')<p class="adm__err">{{ $message }}</p>@enderror
        <button class="btn" type="submit" style="margin-top:12px">Entra</button>
    </form>
</div>
@endsection
