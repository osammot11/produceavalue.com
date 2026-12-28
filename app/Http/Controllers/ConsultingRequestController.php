<?php

namespace App\Http\Controllers;

use App\Models\ConsultingRequest;
use App\Services\MetaConversions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ConsultingRequestController extends Controller
{
    public function store(Request $request, MetaConversions $meta): RedirectResponse
    {
        if (filled($request->input('azienda_web'))) {
            return redirect()->route('consulenza')->with('consulting_sent', true);
        }

        $packages = config('pav.consulting.packages');

        $data = $request->validate([
            'hours' => ['required', 'integer', Rule::in(array_keys($packages))],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'website' => ['nullable', 'string', 'max:255'],
            'topic' => ['required', 'string', 'min:20', 'max:3000'],
            'privacy' => ['accepted'],
        ], [
            'hours.required' => 'Scegli il pacchetto di ore.',
            'hours.in' => 'Scegli il pacchetto di ore.',
            'name.required' => 'Scrivi nome e cognome.',
            'email.required' => 'Scrivi l’email a cui mandarti fattura e link per prenotare.',
            'email.email' => 'Questa email non sembra valida: controlla la chiocciola e il dominio.',
            'topic.required' => 'Scrivi su cosa vuoi lavorare.',
            'topic.min' => 'Aggiungi qualche dettaglio in più: almeno un paio di frasi.',
            'privacy.accepted' => 'Conferma di aver letto l’informativa privacy.',
        ]);

        unset($data['privacy']);
        $data['hours'] = (int) $data['hours'];
        $data['price'] = $packages[$data['hours']];
        $data['ip'] = $request->ip();
        $req = ConsultingRequest::create($data);

        if ($to = config('pav.notify_email')) {
            try {
                Mail::raw(implode("\n", [
                    'Nome: '.$req->name,
                    'Email: '.$req->email,
                    'Sito: '.($req->website ?: '(non indicato)'),
                    'Pacchetto: '.$req->hours.' ore, '.number_format($req->price, 0, ',', '.').' € + IVA',
                    '',
                    $req->topic,
                ]), fn ($m) => $m->to($to)->replyTo($req->email, $req->name)
                    ->subject('Nuova richiesta consulenza: '.$req->hours.' ore'));
            } catch (\Throwable $e) {
                Log::error('Invio email consulenza fallito', ['id' => $req->id, 'error' => $e->getMessage()]);
            }
        }

        $leadId = (string) Str::uuid();
        $meta->send($request, 'Lead', $leadId, ['email' => $req->email, 'name' => $req->name]);

        return redirect()->route('consulenza')->with(['consulting_sent' => true, 'meta_lead_id' => $leadId]);
    }
}
