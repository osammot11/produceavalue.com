<?php

namespace App\Http\Controllers;

use App\Models\AuditRequest;
use App\Services\MetaConversions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AuditRequestController extends Controller
{
    public function store(Request $request, MetaConversions $meta): RedirectResponse
    {
        // Honeypot: i bot compilano il campo nascosto, le persone no.
        if (filled($request->input('azienda_web'))) {
            return redirect()->route('audit')->with('audit_sent', true);
        }

        $data = $request->validate([
            'business_type' => ['required', Rule::in(array_keys(config('pav.business_types')))],
            'monthly_spend' => ['required', Rule::in(array_keys(config('pav.spend_ranges')))],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'website' => ['required', 'string', 'max:255'],
            'problem' => ['nullable', 'string', 'max:2000'],
            'privacy' => ['accepted'],
        ], [
            'business_type.required' => 'Scegli il tipo di attività.',
            'business_type.in' => 'Scegli il tipo di attività.',
            'monthly_spend.required' => 'Indica quanto investi al mese in pubblicità.',
            'monthly_spend.in' => 'Indica quanto investi al mese in pubblicità.',
            'name.required' => 'Scrivi nome e cognome.',
            'email.required' => 'Scrivi l’email a cui inviarti l’audit.',
            'email.email' => 'Questa email non sembra valida: controlla la chiocciola e il dominio.',
            'website.required' => 'Scrivi l’indirizzo del sito o dello store da analizzare.',
            'privacy.accepted' => 'Serve il consenso al trattamento dei dati per analizzare il tuo account.',
        ]);

        unset($data['privacy']);
        $data['ip'] = $request->ip();

        $audit = AuditRequest::create($data);

        if ($to = config('pav.notify_email')) {
            try {
                Mail::raw($this->summary($audit), function ($message) use ($to, $audit) {
                    $message->to($to)
                        ->replyTo($audit->email, $audit->name)
                        ->subject('Nuova richiesta audit: '.$audit->website);
                });
            } catch (\Throwable $e) {
                Log::error('Invio email audit fallito', ['id' => $audit->id, 'error' => $e->getMessage()]);
            }
        }

        // Lead: stesso event_id per Pixel (nella pagina di conferma) e Conversions API.
        $leadId = (string) Str::uuid();
        $meta->send($request, 'Lead', $leadId, ['email' => $audit->email, 'name' => $audit->name]);

        return redirect()->route('audit')->with(['audit_sent' => true, 'meta_lead_id' => $leadId]);
    }

    private function summary(AuditRequest $audit): string
    {
        return implode("\n", [
            'Nome: '.$audit->name,
            'Email: '.$audit->email,
            'Sito: '.$audit->website,
            'Attività: '.config('pav.business_types.'.$audit->business_type),
            'Spesa mensile: '.config('pav.spend_ranges.'.$audit->monthly_spend),
            '',
            'Cosa non funziona:',
            $audit->problem ?: '(non indicato)',
        ]);
    }
}
