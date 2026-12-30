<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Su HTTPS: porta www.produceavalue.com sul dominio principale (301)
 * e chiede al browser di usare sempre HTTPS (HSTS, un anno).
 * includeSubDomains manca di proposito: va aggiunto solo dopo aver
 * verificato che ogni sottodominio risponde in HTTPS.
 */
class SecureHost
{
    public function handle(Request $request, Closure $next): Response
    {
        $canonical = parse_url((string) config('app.url'), PHP_URL_HOST);

        if ($canonical && $request->getHost() === 'www.'.$canonical) {
            return redirect()->away('https://'.$canonical.$request->getRequestUri(), 301);
        }

        $response = $next($request);

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000');
        }

        return $response;
    }
}
