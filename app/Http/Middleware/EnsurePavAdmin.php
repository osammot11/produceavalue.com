<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Protegge la pagina riservata /admin.
 * Senza PAV_ADMIN_PASSWORD la pagina non esiste (404).
 */
class EnsurePavAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(filled(config('pav.admin_password')), 404);

        if (! $request->session()->get('pav_admin')) {
            return redirect()->route('admin.login');
        }

        $response = $next($request);
        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        $response->headers->set('Cache-Control', 'no-store, private');

        return $response;
    }
}
