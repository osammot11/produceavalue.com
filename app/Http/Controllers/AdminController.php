<?php

namespace App\Http\Controllers;

use App\Models\AuditRequest;
use App\Models\ConsultingRequest;
use App\Models\QuoteRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Pagina riservata per leggere le richieste di audit e preventivo.
 * Accesso con la sola password in PAV_ADMIN_PASSWORD, nessun utente nel DB.
 */
class AdminController extends Controller
{
    public function loginForm(Request $request): View|RedirectResponse
    {
        abort_unless(filled(config('pav.admin_password')), 404);

        if ($request->session()->get('pav_admin')) {
            return redirect()->route('admin');
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $expected = (string) config('pav.admin_password');
        abort_unless($expected !== '', 404);

        $password = (string) $request->input('password');

        if (! hash_equals($expected, $password)) {
            return back()->withErrors(['password' => 'Password non corretta.']);
        }

        $request->session()->regenerate();
        $request->session()->put('pav_admin', true);

        return redirect()->route('admin');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function index(Request $request): View
    {
        $tab = in_array($request->query('tipo'), ['preventivi', 'consulenze'], true) ? $request->query('tipo') : 'audit';

        $items = match ($tab) {
            'preventivi' => QuoteRequest::latest()->paginate(25)->withQueryString(),
            'consulenze' => ConsultingRequest::latest()->paginate(25)->withQueryString(),
            default => AuditRequest::latest()->paginate(25)->withQueryString(),
        };

        return view('admin.index', [
            'tab' => $tab,
            'items' => $items,
            'counts' => [
                'audit' => AuditRequest::count(),
                'preventivi' => QuoteRequest::count(),
                'consulenze' => ConsultingRequest::count(),
            ],
        ]);
    }

    public function audit(AuditRequest $audit): View
    {
        return view('admin.show', [
            'tab' => 'audit',
            'title' => 'Richiesta audit',
            'item' => $audit,
            'rows' => [
                'Nome' => $audit->name,
                'Email' => $audit->email,
                'Sito' => $audit->website,
                'Attività' => config('pav.business_types.'.$audit->business_type, $audit->business_type),
                'Spesa mensile' => config('pav.spend_ranges.'.$audit->monthly_spend, $audit->monthly_spend),
            ],
            'longLabel' => 'Cosa non funziona',
            'long' => $audit->problem,
        ]);
    }

    public function quote(QuoteRequest $quote): View
    {
        return view('admin.show', [
            'tab' => 'preventivi',
            'title' => 'Richiesta preventivo',
            'item' => $quote,
            'rows' => [
                'Nome' => $quote->name,
                'Email' => $quote->email,
                'Sito' => $quote->website,
                'Progetto' => config('pav.project_types.'.$quote->project_type, $quote->project_type),
            ],
            'longLabel' => 'Descrizione',
            'long' => $quote->description,
        ]);
    }

    public function consulting(ConsultingRequest $consulting): View
    {
        return view('admin.show', [
            'tab' => 'consulenze',
            'title' => 'Richiesta consulenza',
            'item' => $consulting,
            'rows' => [
                'Nome' => $consulting->name,
                'Email' => $consulting->email,
                'Sito' => $consulting->website,
                'Pacchetto' => $consulting->hours.' ore, '.number_format($consulting->price, 0, ',', '.').' € + IVA',
            ],
            'longLabel' => 'Su cosa vuole lavorare',
            'long' => $consulting->topic,
        ]);
    }
}
