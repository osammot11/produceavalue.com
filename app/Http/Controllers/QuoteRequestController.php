<?php

namespace App\Http\Controllers;

use App\Models\QuoteRequest;
use App\Services\MetaConversions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class QuoteRequestController extends Controller
{
    public function store(Request $request, MetaConversions $meta): RedirectResponse
    {
        if (filled($request->input('azienda_web'))) {
            return redirect()->route('preventivo')->with('quote_sent', true);
        }

        $data = $request->validate([
            'project_type' => ['required', Rule::in(array_keys(config('pav.project_types')))],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'website' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:20', 'max:3000'],
            'privacy' => ['accepted'],
        ], [
            'project_type.required' => 'Scegli il tipo di progetto.',
            'project_type.in' => 'Scegli il tipo di progetto.',
            'name.required' => 'Scrivi nome e cognome.',
            'email.required' => 'Scrivi l’email a cui inviarti il preventivo.',
            'email.email' => 'Questa email non sembra valida: controlla la chiocciola e il dominio.',
            'description.required' => 'Descrivi il progetto in qualche riga.',
            'description.min' => 'Aggiungi qualche dettaglio in più: almeno un paio di frasi.',
            'privacy.accepted' => 'Serve il consenso al trattamento dei dati per risponderti.',
        ]);

        unset($data['privacy']);
        $data['ip'] = $request->ip();
        $quote = QuoteRequest::create($data);

        if ($to = config('pav.notify_email')) {
            try {
                Mail::raw(implode("\n", [
                    'Nome: '.$quote->name,
                    'Email: '.$quote->email,
                    'Sito: '.($quote->website ?: '(non indicato)'),
                    'Progetto: '.config('pav.project_types.'.$quote->project_type),
                    '',
                    $quote->description,
                ]), fn ($m) => $m->to($to)->replyTo($quote->email, $quote->name)
                    ->subject('Nuova richiesta preventivo: '.config('pav.project_types.'.$quote->project_type)));
            } catch (\Throwable $e) {
                Log::error('Invio email preventivo fallito', ['id' => $quote->id, 'error' => $e->getMessage()]);
            }
        }

        // Lead: stesso event_id per Pixel (nella pagina di conferma) e Conversions API.
        $leadId = (string) Str::uuid();
        $meta->send($request, 'Lead', $leadId, ['email' => $quote->email, 'name' => $quote->name]);

        return redirect()->route('preventivo')->with(['quote_sent' => true, 'meta_lead_id' => $leadId]);
    }
}
