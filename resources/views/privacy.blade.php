@extends('layouts.app')

@section('title', 'Informativa privacy — Produce a Value')
@section('description', 'Come Produce a Value tratta i dati inviati con le richieste di audit gratuito e di preventivo.')

@section('content')
<section class="sec--legal sec--auto">
    <div class="wrap bento">
        <div class="t s4 t--grey" style="align-self:start">
            <p class="k">Documenti</p>
            <p class="cap">Art. 13 del Regolamento UE 2016/679 (GDPR)</p>
            <p class="cap">Ultimo aggiornamento: 20 dicembre 2026</p>
        </div>
        <article class="t s8 legal-t">
            <h1>Informativa privacy</h1>
            <p>Questa pagina spiega quali dati raccogliamo su questo sito, perché, per quanto tempo e quali diritti hai. La scriviamo in modo semplice, ma vale come informativa ai sensi dell’art. 13 del GDPR.</p>

            <h2>Chi è il titolare del trattamento</h2>
            <p>ITALPRINTER S.R.L., P.IVA IT02698780463, con sede in Via dei Bichi 340, 55100 Lucca (LU). Per qualsiasi domanda sulla privacy scrivi a <a href="mailto:info@tommasogiovannoni.com">info@tommasogiovannoni.com</a>.</p>

            <h2>Quali dati raccogliamo</h2>
            <p><b>Richiesta di audit gratuito:</b> nome e cognome, email, indirizzo del sito o dello store, tipo di attività, fascia di spesa pubblicitaria mensile e, se lo scrivi, cosa non funziona oggi.</p>
            <p><b>Richiesta di preventivo sviluppo:</b> tipo di progetto, nome e cognome, email, indirizzo del sito (se lo indichi) e la descrizione del progetto.</p>
            <p><b>Dati tecnici:</b> quando invii uno dei due moduli registriamo l’indirizzo IP da cui parte la richiesta. Il sito usa inoltre cookie tecnici necessari al funzionamento (sessione, protezione dei moduli da invii fraudolenti e memorizzazione della tua scelta sul banner cookie).</p>
            <p><b>Dati di navigazione per la pubblicità, solo con il tuo consenso:</b> se accetti i cookie di marketing dal banner, il Meta Pixel e la Conversions API di Meta registrano le pagine che visiti e le azioni che compi sul sito (per esempio l’invio di un modulo), insieme a indirizzo IP, tipo di browser e identificativi dei cookie di Meta. Quando invii un modulo, alla Conversions API passano anche email, nome e cognome in forma cifrata (hash SHA-256), per collegare la richiesta all’annuncio da cui arrivi. Se non accetti, il Pixel non si carica e la Conversions API non invia nulla. I dettagli sui singoli cookie sono nella <a href="{{ url('/cookie') }}">pagina Cookie</a>.</p>
            <p>Ti chiediamo di non inserire nei campi liberi dati sensibili o dati di altre persone che non servono alla richiesta.</p>

            <h2>Perché li usiamo e su quale base</h2>
            <p><b>Rispondere alla tua richiesta</b> (preparare l’audit o il preventivo e contattarti per parlarne): il trattamento serve a eseguire misure precontrattuali richieste da te (art. 6.1.b GDPR).</p>
            <p><b>Sicurezza e prevenzione degli abusi</b> (indirizzo IP, filtri antispam): legittimo interesse a proteggere il sito e i moduli (art. 6.1.f GDPR).</p>
            <p><b>Misurare e migliorare le nostre campagne pubblicitarie su Facebook e Instagram</b> (Meta Pixel e Conversions API): solo con il tuo consenso (art. 6.1.a GDPR), che puoi revocare in ogni momento dal link «Preferenze cookie» in fondo a ogni pagina, senza conseguenze sulla richiesta.</p>
            <p><b>Eventuale collaborazione</b>: se poi lavoriamo insieme, i dati servono a gestire il contratto (art. 6.1.b) e ad adempiere agli obblighi fiscali e contabili (art. 6.1.c).</p>
            <p>Non vendiamo i tuoi dati, non li cediamo a terzi per fini commerciali e non ti iscriviamo a newsletter senza un consenso separato.</p>

            <h2>Sei obbligato a darceli?</h2>
            <p>No, ma i campi segnati come obbligatori servono per risponderti: senza, non possiamo preparare l’audit o il preventivo.</p>

            <h2>Chi li vede</h2>
            <p>I dati sono trattati da noi e da fornitori che ci aiutano a far funzionare il sito, nominati responsabili del trattamento quando previsto:</p>
            <p>IONOS SE (Germania), che ospita il sito e il database in cui salviamo le richieste;<br>
            Hostinger International Ltd. (Cipro), che gestisce le email con cui riceviamo le richieste e ti rispondiamo.</p>
            <p>Solo se dai il consenso ai cookie di marketing, i dati di navigazione descritti sopra vanno a Meta Platforms Ireland Ltd. Per la raccolta e la trasmissione di questi dati siamo contitolari con Meta, secondo i <a href="https://www.facebook.com/legal/controller_addendum" rel="noopener">termini di Meta per i contitolari</a>; il trattamento successivo è di Meta, come spiega la sua <a href="https://www.facebook.com/privacy/policy" rel="noopener">informativa privacy</a>. Meta può trasferire i dati a Meta Platforms Inc. negli Stati Uniti, che aderisce all’EU-U.S. Data Privacy Framework.</p>
            <p>I caratteri tipografici sono ospitati sul nostro server: nessun dato va a servizi esterni per caricarli.</p>

            <h2>Per quanto tempo li teniamo</h2>
            <p>Se la richiesta non porta a una collaborazione, cancelliamo i dati entro 12 mesi dall’ultimo contatto. Se lavoriamo insieme, li conserviamo per la durata del rapporto e poi per il tempo richiesto dalla legge per i documenti fiscali e contabili (in genere 10 anni).</p>
            <p>I cookie di Meta (_fbp e, se arrivi da un annuncio, _fbc) restano sul tuo browser per 90 giorni. Ricordiamo la tua scelta sul banner per 6 mesi, poi te la richiediamo; te la richiediamo prima se cambiamo questa informativa.</p>

            <h2>I tuoi diritti</h2>
            <p>Puoi chiederci in ogni momento accesso, rettifica, cancellazione, limitazione del trattamento e portabilità dei tuoi dati, e puoi opporti al trattamento basato sul legittimo interesse (artt. 15–22 GDPR). Basta scrivere a <a href="mailto:info@tommasogiovannoni.com">info@tommasogiovannoni.com</a>: rispondiamo entro un mese.</p>
            <p>Se ritieni che il trattamento violi il GDPR puoi presentare reclamo al Garante per la protezione dei dati personali (<a href="https://www.garanteprivacy.it" rel="noopener">garanteprivacy.it</a>).</p>
            <p>Non prendiamo decisioni automatizzate con effetti giuridici o altrettanto rilevanti su di te. Se acconsenti ai cookie di marketing, Meta usa i dati per mostrarti annunci più pertinenti.</p>

            <p style="margin-top:24px"><a class="link-arrow" href="{{ route('home') }}">Torna alla home</a></p>
        </article>
    </div>
</section>
@endsection
