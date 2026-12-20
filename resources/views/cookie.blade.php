@extends('layouts.app')

@section('title', 'Cookie policy — Produce a Value')
@section('description', 'Quali cookie usa il sito Produce a Value, a cosa servono e come cambiare la tua scelta.')

@section('content')
<section class="sec--legal sec--auto">
    <div class="wrap bento">
        <div class="t s4 t--grey" style="align-self:start">
            <p class="k">Documenti</p>
            <p class="cap">Provvedimento del Garante privacy del 10 giugno 2021 e Regolamento UE 2016/679 (GDPR)</p>
        </div>
        <article class="t s8 legal-t">
            <h1>Cookie policy</h1>

            <h2>In breve</h2>
            <p>Usiamo solo due tipi di cookie: quelli tecnici, che servono al sito per funzionare, e quelli di marketing di Meta, che partono solo se li accetti. Niente Google Analytics, niente altri strumenti di statistica. I font sono ospitati sul nostro server, quindi aprire il sito non manda dati a Google.</p>

            <h2>Cookie tecnici (sempre attivi)</h2>
            <p>Non richiedono consenso perché senza di loro il sito non funziona.</p>
            <div class="legal-table" role="region" aria-label="Cookie tecnici" tabindex="0">
                <table>
                    <thead><tr><th scope="col">Nome</th><th scope="col">A cosa serve</th><th scope="col">Durata</th></tr></thead>
                    <tbody>
                        <tr><td><code>{{ \App\Support\Consent::COOKIE }}</code></td><td>Ricorda la scelta che hai fatto nel banner.</td><td>6 mesi</td></tr>
                        <tr><td><code>{{ config('session.cookie') }}</code></td><td>Sessione: tiene insieme i passaggi dei moduli e i messaggi di conferma.</td><td>{{ config('session.lifetime') }} minuti</td></tr>
                        <tr><td><code>XSRF-TOKEN</code></td><td>Sicurezza: protegge i moduli da invii falsificati.</td><td>{{ config('session.lifetime') }} minuti</td></tr>
                    </tbody>
                </table>
            </div>

            <h2>Cookie di marketing (solo con il tuo consenso)</h2>
            <p>Se accetti, attiviamo il Meta Pixel di Meta Platforms Ireland Ltd. Ci dice quante persone arrivano dagli annunci su Facebook e Instagram e chi chiede un audit o un preventivo, così paghiamo solo gli annunci che funzionano e mostriamo i nostri a chi può essere interessato.</p>
            <div class="legal-table" role="region" aria-label="Cookie di marketing" tabindex="0">
                <table>
                    <thead><tr><th scope="col">Nome</th><th scope="col">A cosa serve</th><th scope="col">Durata</th></tr></thead>
                    <tbody>
                        <tr><td><code>_fbp</code></td><td>Meta Pixel: riconosce il browser tra una visita e l’altra per misurare le campagne.</td><td>90 giorni</td></tr>
                        <tr><td><code>_fbc</code></td><td>Meta Pixel: ricorda che sei arrivato da un annuncio. Si crea solo se arrivi da un clic su un annuncio.</td><td>90 giorni</td></tr>
                    </tbody>
                </table>
            </div>
            <p>Con lo stesso consenso il nostro server invia a Meta gli stessi eventi tramite la Conversions API: pagina vista e, quando invii un modulo, la richiesta. Insieme all’evento passano indirizzo IP, browser e i cookie qui sopra; per le richieste anche email, nome e cognome, trasformati prima in un codice non leggibile (hash SHA-256). Meta può trattare questi dati anche negli Stati Uniti, nel quadro dell’EU-US Data Privacy Framework.</p>
            <p>Se rifiuti, né il Pixel né il nostro server inviano nulla a Meta.</p>

            <h2>Come cambiare idea</h2>
            <p>La tua scelta vale 6 mesi, poi te la chiediamo di nuovo. Puoi cambiarla quando vuoi da qui o dal link “Preferenze cookie” in fondo a ogni pagina.</p>
            <p style="margin-top:16px"><button class="btn btn--ghost btn--sm" type="button" data-consent-open>Apri le preferenze cookie</button></p>
            <p>Puoi anche cancellare i cookie dalle impostazioni del browser. Per il resto del trattamento dei dati vedi l’<a href="{{ route('privacy') }}">informativa privacy</a>.</p>

            <p style="margin-top:24px"><a class="link-arrow" href="{{ route('home') }}">Torna alla home</a></p>
        </article>
    </div>
</section>
@endsection
