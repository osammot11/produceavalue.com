<?php

/*
| Contenuti di Produce a Value.
| Fonti (Tommi Brain): "PAV/Servizi di riferimento Produce a Value.md",
| "PAV/Case Study Produce a Value NO NDA.md", HALO dei servizi 001, 002, 007,
| "PAV/Output su base sabri/Analisi vecchie ads PAV secondo Sabri".
| Ogni numero viene da quelle note: non aggiungere cifre senza fonte.
*/

return [

    'notify_email' => env('PAV_NOTIFY_EMAIL'),

    // Password della pagina riservata /admin (vuota = pagina disattivata).
    'admin_password' => env('PAV_ADMIN_PASSWORD'),

    /* ------------------------------------------------------------------ form */

    'business_types' => [
        'ecommerce' => 'E-commerce',
        'leadgen' => 'Vendo con una call',
        'agenzia' => 'Agenzia di marketing',
        'altro' => 'Altro',
    ],

    'spend_ranges' => [
        'meno-1k' => 'Meno di 1.000 €',
        '1k-5k' => '1.000 – 5.000 €',
        '5k-20k' => '5.000 – 20.000 €',
        'oltre-20k' => 'Oltre 20.000 €',
    ],

    'project_types' => [
        'funnel-custom' => 'Funnel custom',
        'ticketing' => 'Ticketing per eventi',
        'shopify' => 'E-commerce Shopify',
        'ecommerce-custom' => 'E-commerce custom',
    ],

    /* ----------------------------------------------------- consulenza a ore */
    // Prezzi IVA esclusa. Ogni pacchetto costa meno all'ora del precedente.
    'consulting' => [
        'hour_price' => 297,
        'packages' => [
            1 => 297,
            3 => 797,
            9 => 2197,
            30 => 6497,
            60 => 11997,
        ],
    ],

    /* ------------------------------------------------------------ case study */

    'cases' => [
        'concord' => [
            'name' => 'Concord Supply',
            'url' => 'https://concord.supply/',
            'domain' => 'concord.supply',
            'what' => 'Arredo di design ispirato alle cabine degli aerei di linea',
            'service' => 'Meta Ads + email + CRO',
            'headline' => ['value' => '$744.988', 'label' => 'di vendite totali dal 1 giugno 2025'],
            'rows' => [
                ['ROAS globale', '13,22'],
                ['Ordini totali', '384'],
                ['Utile netto ante imposte', '36%'],
                ['Clienti che ricomprano', '24,54%'],
                ['Reel più visto', '1,1 milioni di impression'],
            ],
            'story' => 'Arredo di design venduto con Meta Ads. Abbiamo costruito un sistema di test delle creatività sempre attivo, che continua a produrre inserzioni nuove invece di spremere le vecchie. Un reel ha superato 1,1 milioni di impression, un altro 506.000.',
        ],
        'sunseters' => [
            'name' => 'Sunseters Brand',
            'url' => 'https://sunsetersbrand.com',
            'domain' => 'sunsetersbrand.com',
            'what' => 'Abbigliamento per chi vive il tramonto: t-shirt, felpe, cappellini',
            'service' => 'Meta Ads + email + CRO',
            'headline' => ['value' => '840.000 €', 'label' => 'di fatturato annuo nei primi 2 anni dal lancio'],
            'rows' => [
                ['Paesi con clienti', '43'],
                ['Continenti', '4'],
                ['Utile netto ante imposte', '18%'],
            ],
            'story' => 'Un brand di abbigliamento partito da zero, con clienti in 43 paesi su 4 continenti nei primi due anni. Oltre 840.000 € l’anno di fatturato, con un utile netto ante imposte del 18%.',
        ],
        'printaqui' => [
            'name' => 'PrintaQui',
            'url' => 'https://printaqui.it',
            'domain' => 'printaqui.it',
            'what' => 'Abbigliamento personalizzato in stampa DTG e DTF',
            'service' => 'Meta Ads + email + CRO',
            'headline' => ['value' => '180', 'label' => 'clienti nei primi 2 mesi di collaborazione'],
            'rows' => [
                ['ROAS globale', '5,14'],
                ['Ordine medio', 'oltre 430 €'],
                ['Utile netto ante imposte', '23%'],
            ],
            'story' => 'Stampa personalizzata con un ordine medio sopra i 430 €. In due mesi di collaborazione 180 nuovi clienti, con un ROAS globale di 5,14 e il 23% di utile netto ante imposte.',
        ],
        'iconwear' => [
            'name' => 'IconWear',
            'url' => null, // il cliente non ha un sito
            'domain' => null,
            'what' => 'Campagna di lead generation su Meta Ads',
            'service' => 'Lead generation',
            'headline' => ['value' => '83.000 €', 'label' => 'di fatturato in 30 giorni di campagna'],
            'rows' => [
                ['Spesa pubblicitaria', '2.500 €'],
                ['ROAS', '33,21'],
                ['Contatti generati', '4.629'],
                ['Costo per contatto', '0,54 €'],
            ],
            'story' => 'Una campagna di lead generation durata 30 giorni. Con 2.500 € di spesa ha raccolto 4.629 contatti, che hanno portato oltre 83.000 € di fatturato.',
        ],
        'francigena' => [
            'name' => 'Francigena Tuscany Marathon',
            'url' => 'https://francigenatuscanymarathon.com/',
            'domain' => 'francigenatuscanymarathon.com',
            'what' => 'Maratona in Toscana: sistema di ticketing custom in Laravel',
            'service' => 'Ticketing su misura',
            'headline' => ['value' => 'da 1.008 a 1.502', 'label' => 'iscritti, edizione 2025 contro 2026'],
            'rows' => [
                ['Commissione media per biglietto', 'da 3,16 € a 0,67 €'],
                ['Velocità del sito', '+86%'],
                ['Stack', 'Laravel + Blade + CSS'],
                ['Pagamenti', 'integrazione diretta'],
            ],
            'story' => 'L’edizione 2025 ha chiuso con 1.008 iscritti. Abbiamo sostituito la piattaforma con un ticketing scritto da zero e collegato direttamente ai provider di pagamento. Nel 2026 gli iscritti sono stati 1.502, la commissione media è scesa da 3,16 € a 0,67 € per biglietto e il sito è più veloce dell’86%.',
        ],
        'valdorcia' => [
            'name' => 'Val d’Orcia Gravel',
            'url' => 'https://valdorciagravel.it/',
            'domain' => 'valdorciagravel.it',
            'what' => 'Manifestazione cicloturistica sulle strade bianche della Val d’Orcia: iscrizioni su misura in Laravel',
            'service' => 'Ticketing su misura',
            'headline' => ['value' => 'da 4,50 € a 1,19 €', 'label' => 'di commissione media per biglietto'],
            'rows' => [
                ['Risparmio sulle commissioni', '−74%'],
                ['Pagamenti', 'Stripe e PayPal'],
                ['Biglietti', 'PDF via email'],
                ['Stack', 'Laravel + CSS su misura'],
            ],
            'story' => 'Le iscrizioni passano dal sito dell’evento, con pagamento diretto su Stripe o PayPal, biglietti PDF inviati via email e un’area admin su misura. La commissione media è scesa da 4,50 € a 1,19 € per biglietto.',
        ],
    ],

    /* --------------------------------------------------------------- servizi */

    'services' => [

        'ecommerce' => [
            'group' => 'marketing',
            'nav' => 'E-commerce',
            'nav_note' => '+25% di ROAS o rimborso',
            'meta_title' => 'Meta Ads, email e CRO per e-commerce con +25% di ROAS garantito',
            'meta_description' => 'Gestione Meta Ads, email marketing e conversion rate per e-commerce. +25% di ROAS globale in 90 giorni o rimborso totale del costo agenzia.',
            'kicker' => 'Meta Ads, email e CRO per e-commerce.',
            'title' => '+25% di ROAS in 90 giorni. <em>O ti ridiamo tutto.</em>',
            'sub' => 'Prendiamo in mano Meta Ads, email e conversion rate del tuo store. Se dopo 90 giorni il ROAS globale non è cresciuto almeno del 25%, ti restituiamo tutto quello che ci hai pagato.',
            'facts' => [
                ['13,22', 'il ROAS globale di Concord Supply'],
                ['$744.988', 'le vendite di Concord da giugno 2025'],
                ['90 giorni', 'per il +25%, o rimborso totale'],
            ],
            'cta' => 'audit',
            'pain' => [
                'title' => 'Fatturi, ma a fine mese non resta niente.',
                'lead' => 'Se hai uno store che vende ma non ti paga uno stipendio decente, almeno tre di questi li hai vissuti questo mese.',
                'items' => [
                    'Alzi il budget del 20% e il ROAS crolla. Torni indietro, e non risale più dov’era.',
                    'Da mesi giri le stesse due inserzioni, perché sono le uniche che vendono. Le nuove muoiono in fase di apprendimento.',
                    'Il ROAS globale sta appena sopra il pareggio. Il margine non arriva al 15%.',
                    'Il traffico c’è. Il tasso di conversione resta sotto l’1%.',
                    'Le email partono ogni settimana. Nessuno sa dirti quanto vendono.',
                    'Hai chiesto vendite. La tua agenzia ti risponde con branding e visibilità.',
                ],
            ],
            'offer' => [
                'title' => 'Tre leve e un solo responsabile del risultato.',
                'lead' => 'Lavoriamo su tutto ciò che sposta il ROAS globale, perché è lì che ci giochiamo la fee.',
                'items' => [
                    ['Meta Ads', 'Strategia, struttura, creatività e copy. Testiamo angoli nuovi in continuazione, così smetti di dipendere da due inserzioni.'],
                    ['Email marketing', 'Campagne e automazioni: carrello abbandonato, post-acquisto, riattivazione. Vendite che non paghi a Meta.'],
                    ['Conversion rate dello store', 'A/B test e test multivariati su pagine prodotto, carrello e checkout. Più conversioni, meno spesa per ogni ordine.'],
                ],
            ],
            'proof' => [
                'title' => 'Tre store, tre ricevute.',
                'lead' => 'Sono brand che ci permettono di pubblicare nome e numeri. Apri i siti e guarda tu.',
                'cases' => ['concord', 'sunseters', 'printaqui'],
            ],
            'guarantee' => [
                'text' => 'Se nei primi 90 giorni il ROAS globale del tuo store non cresce almeno del 25%, ti rimborsiamo l’intero costo agenzia. Non uno sconto sul prossimo trimestre: tutto.',
                'conditions' => [
                    'Contratto trimestrale firmato.',
                    'Collaborazione approvata da noi dopo l’audit.',
                    'ROAS globale di partenza misurato e messo per iscritto prima di iniziare.',
                    'Gestione totale di Meta Ads, email e CRO affidata a noi.',
                ],
            ],
            'notfor' => [
                ['Store che non hanno ancora venduto.', 'Il +25% si misura su un numero che esiste già.'],
                ['Chi vuole tenere le campagne in mano.', 'Gestiamo tutto noi, o la garanzia non regge.'],
                ['Chi cerca un contratto mese per mese.', 'Novanta giorni sono il minimo per misurare un risultato.'],
            ],
            'faq' => [
                ['Cosa intendete per ROAS globale?', 'Il fatturato totale dello store diviso la spesa pubblicitaria totale, nello stesso periodo. Non il ROAS che Ads Manager si attribuisce: quello che vedi in cassa. Lo fissiamo per iscritto prima di partire.'],
                ['Quanto costa?', 'Dipende da canali e volumi. Te lo diciamo in call, dopo l’audit, con la garanzia scritta accanto. Se il ROAS non sale del 25%, torna tutto indietro.'],
                ['Lavorate anche con store su Shopify?', 'Sì. Abbiamo creato, gestito e ottimizzato store Shopify da oltre un milione di euro l’anno.'],
            ],
        ],

        'lead-generation' => [
            'group' => 'marketing',
            'nav' => 'Lead generation',
            'nav_note' => '+25% di call o lavoriamo gratis',
            'meta_title' => 'Lead generation con +25% di call qualificate garantite',
            'meta_description' => 'Meta Ads, funnel, email e prenotazioni per chi vende con una call. +25% di call qualificate ogni 1.000 € investiti o lavoriamo gratis fino al risultato.',
            'kicker' => 'Lead generation per chi vende con una call.',
            'title' => '+25% di call qualificate. <em>O lavoriamo gratis.</em>',
            'sub' => 'Gestiamo Meta Ads, funnel, email e prenotazioni. Se le call qualificate ogni 1.000 € investiti non crescono almeno del 25% sulla tua baseline, la fee va a zero e continuiamo finché non ci arriviamo.',
            'facts' => [
                ['+25%', 'call qualificate ogni 1.000 € investiti'],
                ['0 €', 'di fee finché non ci arriviamo'],
                ['83.000 €', 'di fatturato per IconWear, con 2.500 € di ads in 30 giorni'],
            ],
            'cta' => 'audit',
            'pain' => [
                'title' => 'Il problema non è il costo per lead.',
                'lead' => 'È quello che succede dopo il modulo. Se vendi con una call, questa giornata la conosci.',
                'items' => [
                    'Richiami il contatto e non si ricorda di aver compilato il modulo.',
                    'Su dieci lead ne risponde uno. Gli altri spariscono, o hanno lasciato un numero che non è il loro.',
                    'La call è in calendario, prepari tutto e non si presenta nessuno.',
                    'Per avere contatti migliori rendi il funnel più selettivo. Il costo per lead sale e l’agenzia ti dice che le campagne peggiorano.',
                    'Il report del mese è pieno di impression e copertura. Nessuna riga dice quanti clienti hai chiuso.',
                ],
            ],
            'offer' => [
                'title' => 'Lavoriamo per le call qualificate, non per i moduli compilati.',
                'lead' => 'Prima di partire scriviamo insieme cosa vuol dire «call qualificata» per te. Poi ogni campagna, pagina ed email lavora su quel numero.',
                'items' => [
                    ['Meta Ads', 'Campagne, creatività e copy per attirare chi può comprare, non chi clicca per curiosità.'],
                    ['Funnel e CRO', 'Landing e form multi-step, con A/B test e test multivariati che filtrano prima della prenotazione.'],
                    ['Email automation', 'Conferme, promemoria e follow-up che accompagnano il contatto fino alla call.'],
                    ['Prenotazioni su Cal.com', 'Il sistema di prenotazione lo gestiamo noi: ogni call è tracciata dal clic all’appuntamento.'],
                ],
            ],
            'proof' => [
                'title' => 'La campagna di IconWear, dal budget al fatturato.',
                'lead' => 'Trenta giorni di lead generation su Meta Ads, con 4.629 contatti raccolti a 0,54 € l’uno.',
                'stats' => [
                    ['83.000 €', 'di fatturato generato'],
                    ['2.500 €', 'di spesa pubblicitaria'],
                    ['33,21', 'di ROAS'],
                ],
                'cases' => [],
            ],
            'guarantee' => [
                'text' => 'Se le call qualificate prenotate ogni 1.000 € investiti non crescono almeno del 25% rispetto alla baseline, la fee di gestione si azzera e continuiamo a lavorare gratis fino al risultato.',
                'conditions' => [
                    'Progetto approvato, con campagne già attive e profittevoli.',
                    'Una baseline che si possa verificare.',
                    'Contratto trimestrale firmato.',
                    'Definizione di call qualificata, baseline, periodo di misura e budget concordati per iscritto prima dell’avvio.',
                    'Controllo operativo a noi: campagne, creatività, funnel, automazioni e Cal.com.',
                ],
            ],
            'notfor' => [
                ['Chi non ha ancora un’offerta che vende.', 'Le campagne amplificano un’offerta valida. Non la inventano.'],
                ['Chi non ha nessuno che richiama i contatti.', 'Una call prenotata va gestita da una persona.'],
                ['Chi giudica tutto dal costo per lead.', 'Un lead che costa il doppio e compra vale più di dieci che spariscono.'],
            ],
            'faq' => [
                ['Cos’è una call qualificata?', 'Quella che definiamo insieme prima di partire, per iscritto: chi deve essere, cosa deve avere, cosa deve sapere. Contiamo solo quelle.'],
                ['Perché volete il controllo di funnel e Cal.com?', 'Perché garantiamo un numero che dipende da tutto il percorso. Se un pezzo lo gestisce qualcun altro, non possiamo rispondere del risultato.'],
                ['Quanto costa?', 'Dipende da canali e volumi. Te lo diciamo in call, dopo l’audit. Se non arriviamo al +25%, la fee va a zero.'],
            ],
        ],

        'agenzie' => [
            'group' => 'marketing',
            'nav' => 'White label per agenzie',
            'nav_note' => 'Meta Ads sotto il tuo brand',
            'meta_title' => 'Meta Ads in white label per agenzie di marketing',
            'meta_description' => 'Gestiamo in white label le Meta Ads dei clienti della tua agenzia e formiamo la tua figura interna. +25% sugli account affidati o rimborso della fee.',
            'kicker' => 'Meta Ads in white label per agenzie di marketing.',
            'title' => 'Il reparto Meta Ads della tua agenzia. <em>Invisibile e garantito.</em>',
            'sub' => 'Gestiamo le Meta Ads dei tuoi clienti dietro le quinte, con il tuo brand sui report. Il cliente vede solo te. Se in 90 giorni gli account non migliorano del 25%, ti rimborsiamo la fee.',
            'facts' => [
                ['0', 'tuoi clienti contattati da noi, mai'],
                ['+25%', 'di ROAS o call qualificate in 90 giorni'],
                ['1 call', 'a settimana con il tuo team'],
            ],
            'cta' => 'audit',
            'pain' => [
                'title' => 'Per un’agenzia le ads sono il punto debole.',
                'lead' => 'Il cliente che perdi per le ads non si porta via solo la fee delle campagne. Si porta via anche sito, social e branding.',
                'items' => [
                    'I clienti ti chiedono le Meta Ads. Dici di sì, e poi speri.',
                    'Il tuo ragazzo interno impara sugli account dei clienti. Con i loro soldi.',
                    'Il freelance a cui le avevi passate risponde quando vuole. A volte sparisce.',
                    'A fine mese difendi un report che neanche tu sai spiegare.',
                    'Esternalizzeresti domani, se non avessi paura che il partner ti porti via il cliente.',
                ],
            ],
            'offer' => [
                'title' => 'Il lavoro lo facciamo noi. Il merito resta a te.',
                'lead' => 'Lo stesso metodo dei nostri servizi e-commerce e lead generation, sotto il tuo nome.',
                'items' => [
                    ['Audit di ogni account', 'Prima di toccare qualcosa troviamo i problemi principali. Li porti al cliente come piano tuo.'],
                    ['Gestione white label', 'Strategia, struttura, creatività, copy e test. Il cliente finale vede solo il brand della tua agenzia.'],
                    ['Report pronti da inoltrare', 'Ogni mese, con il tuo brand. Li giri al cliente così come sono.'],
                    ['Call settimanale', 'Allineamento con il tuo team: cosa sta succedendo e cosa rispondere al cliente.'],
                    ['Formazione della tua figura interna', 'Lavora al nostro fianco su account che rendono, finché non li gestisce da sola.'],
                    ['Non sollecitazione', 'Non contattiamo mai i clienti della tua agenzia. È un impegno scritto.'],
                ],
            ],
            'proof' => [
                'title' => 'Il metodo che porterai ai tuoi clienti.',
                'lead' => 'Sono i risultati dei nostri clienti diretti. Sui tuoi account lavoriamo nello stesso modo.',
                'cases' => ['concord', 'printaqui'],
            ],
            'guarantee' => [
                'text' => 'Sugli account che ci affidi: +25% di ROAS globale per gli e-commerce, o +25% di call qualificate ogni 1.000 € investiti per la lead generation, nei primi 90 giorni rispetto alla baseline. Altrimenti ti rimborsiamo tutta la fee.',
                'conditions' => [
                    'Account approvati, con campagne già attive e una baseline verificabile.',
                    'Contratto trimestrale firmato.',
                    'Collaborazione approvata da noi prima dell’avvio.',
                ],
            ],
            'notfor' => [
                ['Agenzie con media buyer senior interni.', 'Il problema che risolviamo, voi non lo avete.'],
                ['Chi vuole sparire dopo averci passato il cliente.', 'Il rapporto con il cliente resta tuo, e va curato.'],
                ['Chi non vuole darci accesso agli account.', 'Senza accesso non si garantisce niente.'],
            ],
            'faq' => [
                ['Il mio cliente se ne accorgerà?', 'No. Report, comunicazioni e call con il cliente passano da te, con il tuo brand. Noi restiamo dietro.'],
                ['E se poi contattate i miei clienti?', 'Non li contattiamo mai: è un impegno di non sollecitazione. Il nostro lavoro con le agenzie regge solo se le agenzie si fidano di noi.'],
                ['Ho già un ragazzo che fa le ads. Che fine fa?', 'Lavora con noi. Lo affianchiamo e lo formiamo finché non gestisce gli account da solo.'],
            ],
        ],

        'funnel-custom' => [
            'group' => 'sviluppo',
            'nav' => 'Funnel custom',
            'nav_note' => 'Form, calcolatori, pagamenti',
            'meta_title' => 'Funnel custom per lead generation',
            'meta_description' => 'Funnel per lead generation scritti da zero: form multi-step, calcolatori in JavaScript, pagamenti, AI via API, PDF e QR code.',
            'kicker' => 'Funnel custom per lead generation.',
            'title' => 'Il funnel che il page builder <em>non ti fa costruire.</em>',
            'sub' => 'Form multi-step, calcolatori, pagamenti, PDF e AI in un unico percorso, scritto da zero sulle tue regole di vendita.',
            'facts' => [
                ['100%', 'codice su misura, zero template'],
                ['Multi-step', 'form che qualificano mentre raccolgono'],
                ['4 metodi', 'carte, PayPal, Apple Pay, Buy Now Pay Later'],
            ],
            'cta' => 'preventivo',
            'pain' => [
                'title' => 'Quando il funnel lo decide il tool, non tu.',
                'lead' => 'I page builder vanno bene finché il tuo processo di vendita è uguale a quello di tutti.',
                'items' => [
                    'Vuoi un form che cambia domande in base alle risposte. Il builder non lo fa.',
                    'Ti serve un preventivo calcolato al momento. Lo mandi a mano, il giorno dopo.',
                    'Ogni integrazione è un plugin in più, un abbonamento in più, un punto in più che si rompe.',
                    'Il cliente prenota, paga e riceve il PDF da tre sistemi che non si parlano.',
                ],
            ],
            'offer' => [
                'title' => 'Cosa colleghiamo nel tuo funnel.',
                'lead' => 'Integrazioni senza limiti: se il tuo processo lo richiede, lo scriviamo.',
                'items' => [
                    ['Form multi-step', 'Domande condizionali che qualificano il contatto prima che arrivi a te.'],
                    ['Calcolatori in JavaScript', 'Preventivi, simulazioni e configuratori con il risultato a schermo, subito.'],
                    ['AI generativa via API', 'Testi, analisi o risposte generate dentro il funnel, sui dati che inserisce l’utente.'],
                    ['Pagamenti', 'Carte, PayPal, Buy Now Pay Later e Apple Pay direttamente nel percorso.'],
                    ['PDF, codici a barre e QR code', 'Documenti e codici generati e inviati in automatico.'],
                    ['Email automation', 'Ogni passaggio del funnel fa partire l’email giusta.'],
                ],
            ],
            'proof' => [
                'title' => 'Lo stesso codice del nostro ticketing.',
                'lead' => 'Stesso approccio, stesso stack: scritto da zero, collegato direttamente ai provider.',
                'cases' => ['francigena'],
            ],
            'guarantee' => null,
            'notfor' => [],
            'faq' => [
                ['Posso collegarlo alle mie campagne?', 'Sì. Tracciamo ogni passaggio per Meta Ads, TikTok Ads e Google Analytics, così sai quanto rende ogni step.'],
                ['Chi lo gestisce dopo?', 'Possiamo gestirlo noi insieme alle campagne, con il servizio di lead generation. Oppure lo consegniamo al tuo team.'],
            ],
        ],

        'ticketing' => [
            'group' => 'sviluppo',
            'nav' => 'Ticketing per eventi',
            'nav_note' => 'da 1.008 a 1.502 iscritti',
            'meta_title' => 'Sistemi di ticketing su misura per eventi',
            'meta_description' => 'Biglietteria custom per eventi: multi-ticket, pagamenti diretti, biglietti PDF via email, pannello admin. Francigena Tuscany Marathon: da 1.008 a 1.502 iscritti.',
            'kicker' => 'Sistemi di ticketing su misura per eventi.',
            'title' => 'Da 1.008 a 1.502 iscritti <em>con una biglietteria tua.</em>',
            'sub' => 'Una biglietteria tua, sul tuo dominio, con pagamenti diretti e commissioni più basse. Per Francigena Tuscany Marathon ha voluto dire 0,67 € di commissione media per biglietto invece di 3,16 €, e un sito più veloce dell’86%.',
            'facts' => [
                ['+49%', 'di iscritti: 1.502 nel 2026, contro 1.008 nel 2025'],
                ['0,67 €', 'di commissione media per biglietto, contro 3,16 €'],
                ['+86%', 'di velocità del sito'],
            ],
            'cta' => 'preventivo',
            'pain' => [
                'title' => 'Le piattaforme di biglietteria guadagnano su ogni tuo iscritto.',
                'lead' => 'E tu paghi due volte: in commissioni e in iscrizioni perse.',
                'items' => [
                    'Paghi una commissione su ogni biglietto, oltre a quella del provider di pagamento.',
                    'Il checkout ha il loro logo, i loro colori e i loro tempi di caricamento.',
                    'Un gruppo di amici si iscrive insieme e tu ti ritrovi cinque ordini scollegati.',
                    'Per esportare i dati dei tuoi iscritti passi dal pannello di qualcun altro.',
                ],
            ],
            'offer' => [
                'title' => 'Tutto quello che serve. Niente che paghi due volte.',
                'lead' => 'Stack Laravel, Node.js, Go o Ruby on Rails, estetica cucita sul tuo evento.',
                'items' => [
                    ['Acquisto multi-ticket', 'Più biglietti in una sola transazione, raggruppati e riconoscibili nel pannello admin.'],
                    ['Pagamenti multi-provider', 'Stripe, PayPal, bonifico, contanti e Buy Now Pay Later. Checkout Stripe esterno o integrato con Stripe Elements.'],
                    ['Biglietti PDF via email', 'Codici univoci, PDF generati e inviati in automatico tramite Brevo.'],
                    ['Pannello admin su misura', 'Filtri per data e ricerca, biglietti in blocco da CSV, export del database in CSV.'],
                    ['Coupon e sconti', 'Codici sconto e promozioni gestiti da te, quando vuoi.'],
                    ['Tracking e analytics', 'Meta Ads, TikTok Ads e Google Analytics collegati: sai quale campagna porta iscritti.'],
                    ['Velocità', 'Cache in memoria con Redis o Valkey, su server VPS dalle massime prestazioni.'],
                    ['Assistenza annuale', 'Un anno di assistenza completa incluso.'],
                ],
            ],
            'proof' => [
                'title' => 'Due eventi che hanno tagliato le commissioni.',
                'lead' => 'Una maratona e una gravel. Entrambe vendono le iscrizioni dal proprio sito, con pagamenti diretti.',
                'cases' => ['francigena', 'valdorcia'],
            ],
            'guarantee' => null,
            'notfor' => [],
            'faq' => [
                ['Costa più di una piattaforma?', 'Rispetto a piattaforme e builder come Elementor o Webflow risparmi ogni mese: niente abbonamenti, e sul biglietto resta solo la commissione del provider di pagamento.'],
                ['Con quale tecnologia lo costruite?', 'Laravel, Node.js, Go o Ruby on Rails, in base al progetto. Francigena Tuscany Marathon è in Laravel con Blade e CSS su misura.'],
            ],
        ],

        'shopify' => [
            'group' => 'sviluppo',
            'nav' => 'E-commerce Shopify',
            'nav_note' => 'Temi Liquid o 100% custom',
            'meta_title' => 'Creazione e-commerce Shopify',
            'meta_description' => 'Store Shopify da zero, temi Liquid personalizzati o 100% custom, multi-country e multi-valuta. Esperienza su store da oltre 1 milione di euro l’anno.',
            'kicker' => 'Creazione e-commerce Shopify.',
            'title' => 'Uno store costruito <em>da chi lo deve far vendere.</em>',
            'sub' => 'Creiamo il tuo Shopify da zero, con un tema Liquid personalizzato o scritto al 100% su misura. Lo progettiamo pensando alle campagne che ci porteranno traffico.',
            'facts' => [
                ['+1 mln €', 'l’anno: gli store che abbiamo creato e gestito'],
                ['Multi-country', 'mercati e valute nello stesso store'],
                ['Liquid', 'temi personalizzati o 100% custom'],
            ],
            'cta' => 'preventivo',
            'pain' => [
                'title' => 'Lo store bello che non vende.',
                'lead' => 'Il problema di molti Shopify non è il design. È che chi li costruisce non deve poi riempirli di ordini.',
                'items' => [
                    'Il tema che hai comprato è lo stesso di altri mille store.',
                    'Ogni modifica richiede un’app in più, e ogni app rallenta il sito.',
                    'Vendi all’estero, ma prezzi e valute li gestisci a mano.',
                    'Chi l’ha costruito non ha mai aperto un report di Meta Ads.',
                ],
            ],
            'offer' => [
                'title' => 'Shopify, fatto per le campagne.',
                'lead' => 'Esperienza di creazione, gestione e ottimizzazione di store da oltre un milione di euro l’anno.',
                'items' => [
                    ['Store da zero', 'Struttura, catalogo, pagamenti e spedizioni configurati dall’inizio.'],
                    ['Temi Liquid personalizzati', 'Partiamo da un tema e lo modifichiamo nel codice, senza dipendere dalle app.'],
                    ['Tema 100% custom', 'Quando il brand lo chiede, scriviamo il tema da zero.'],
                    ['Multi-country e multi-valuta', 'Mercati, lingue e valute ottimizzati per vendere fuori dall’Italia.'],
                ],
            ],
            'proof' => [
                'title' => 'Store che vendono in 43 paesi.',
                'lead' => 'Gli store che gestiamo, con i numeri pubblicabili.',
                'cases' => ['sunseters', 'concord'],
            ],
            'guarantee' => null,
            'notfor' => [],
            'faq' => [
                ['Potete anche gestire le campagne?', 'Sì: con il servizio e-commerce gestiamo Meta Ads, email e CRO, con +25% di ROAS globale in 90 giorni o rimborso della fee.'],
                ['Meglio Shopify o un e-commerce custom?', 'Dipende da volumi, processo d’acquisto e integrazioni. Ne parliamo nel preventivo e ti diciamo quale ti conviene.'],
            ],
        ],

        'ecommerce-custom' => [
            'group' => 'sviluppo',
            'nav' => 'E-commerce custom',
            'nav_note' => 'Laravel, Rails, Next.js',
            'meta_title' => 'E-commerce 100% custom in Laravel, Ruby on Rails o Next.js',
            'meta_description' => 'E-commerce scritto da zero con le funzioni di Shopify, pagamenti collegati direttamente ai provider e commissioni più basse.',
            'kicker' => 'E-commerce 100% custom.',
            'title' => 'Tutto quello che fa Shopify. <em>Con commissioni più basse.</em>',
            'sub' => 'Uno store scritto da zero in Laravel, Ruby on Rails o Next.js, collegato direttamente ai provider di pagamento. Le regole del tuo processo d’acquisto le decidi tu.',
            'facts' => [
                ['3 stack', 'Laravel, Ruby on Rails, Next.js'],
                ['Diretto', 'con i provider di pagamento: fee più basse'],
                ['VPS', 'server dalle massime prestazioni'],
            ],
            'cta' => 'preventivo',
            'pain' => [
                'title' => 'Quando lo store cresce, la piattaforma diventa un costo fisso.',
                'lead' => 'All’inizio è comoda. Poi ogni funzione che ti serve diventa un abbonamento.',
                'items' => [
                    'Ogni funzione che ti serve è un’app a pagamento.',
                    'Il processo d’acquisto che hai in mente non entra nei limiti del checkout.',
                    'Integrare AI, gestionali o generazione di documenti richiede soluzioni di ripiego.',
                    'Una parte di ogni vendita va in commissioni che potresti non pagare.',
                ],
            ],
            'offer' => [
                'title' => 'Uno store tuo, senza intermediari.',
                'lead' => 'Esperienza di creazione, gestione e ottimizzazione di store da oltre un milione di euro l’anno.',
                'items' => [
                    ['Le funzioni di Shopify', 'Catalogo, varianti, carrello, checkout, ordini e sconti: tutto quello che ti aspetti da uno store.'],
                    ['Pagamenti diretti', 'Carte, PayPal, Buy Now Pay Later e Apple Pay collegati senza intermediari, con le fee più basse del mercato.'],
                    ['Integrazioni senza limiti', 'AI generativa via API, email automation, PDF, codici a barre e QR code.'],
                    ['Tracking pubblicitario avanzato', 'Gli eventi per le campagne sono scritti nel codice, non affidati a un plugin.'],
                    ['Server VPS', 'Prestazioni alte e nessuna risorsa condivisa con altri siti.'],
                ],
            ],
            'proof' => [
                'title' => 'Con i pagamenti diretti le commissioni scendono del 79%.',
                'lead' => 'Il ticketing di Francigena Tuscany Marathon usa la stessa integrazione diretta con i provider.',
                'cases' => ['francigena'],
            ],
            'guarantee' => null,
            'notfor' => [],
            'faq' => [
                ['Quale stack scegliere?', 'Laravel, Ruby on Rails o Next.js: lo decidiamo insieme in base a integrazioni, team e crescita prevista.'],
                ['Potete gestire anche le campagne?', 'Sì: con il servizio e-commerce gestiamo Meta Ads, email e CRO, con +25% di ROAS globale in 90 giorni o rimborso della fee.'],
            ],
        ],
    ],

];
