<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /** Pagine pubbliche: i servizi arrivano da config/pav.php, quindi la sitemap si aggiorna da sola. */
    public function __invoke(): Response
    {
        $urls = collect(['home', 'servizi'])
            ->map(fn ($name) => route($name))
            ->merge(collect(array_keys(config('pav.services')))->map(fn ($slug) => route('servizi.show', $slug)))
            ->merge(collect(['risultati', 'garanzia', 'audit', 'preventivo', 'consulenza', 'privacy', 'cookie'])->map(fn ($name) => route($name)));

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
