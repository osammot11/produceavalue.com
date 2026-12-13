<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('servizi.index', ['services' => config('pav.services')]);
    }

    public function show(string $slug): View
    {
        $service = config("pav.services.$slug");
        abort_unless($service, 404);

        $others = collect(config('pav.services'))
            ->except($slug)
            ->filter(fn ($s) => $s['group'] === $service['group']);

        return view('servizi.show', compact('slug', 'service', 'others'));
    }
}
