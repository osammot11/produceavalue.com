<?php

namespace App\Http\Middleware;

use App\Services\MetaConversions;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Dà a ogni pagina un event_id per il PageView: il Pixel lo usa nel browser,
 * la Conversions API lo usa dal server, e Meta tiene un solo evento.
 */
class TrackPageView
{
    public function __construct(private MetaConversions $meta) {}

    public function handle(Request $request, Closure $next): Response
    {
        // Niente tracciamento sulla pagina riservata /admin.
        if (! $request->isMethod('GET') || $request->is('admin', 'admin/*')) {
            return $next($request);
        }

        $eventId = (string) Str::uuid();
        View::share('metaPageViewId', $eventId);

        $response = $next($request);

        if ($response->getStatusCode() === 200 && str_contains((string) $response->headers->get('Content-Type'), 'text/html')) {
            $this->meta->send($request, 'PageView', $eventId);
        }

        return $response;
    }
}
