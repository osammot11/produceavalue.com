<?php

namespace App\Services;

use App\Support\Consent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Meta Conversions API: stessi eventi del Pixel, inviati dal server.
 * Ogni evento porta lo stesso event_id del Pixel, così Meta li conta una volta sola.
 * Non invia nulla senza consenso marketing o senza token.
 */
class MetaConversions
{
    public function enabled(Request $request): bool
    {
        return filled(config('services.meta.pixel_id'))
            && filled(config('services.meta.capi_token'))
            && Consent::marketing($request);
    }

    /**
     * Prepara l'evento subito (la richiesta è ancora disponibile) e lo invia
     * dopo aver risposto al visitatore, così la pagina non aspetta Meta.
     *
     * @param  array{email?: string, name?: string}  $person
     */
    public function send(Request $request, string $eventName, string $eventId, array $person = []): void
    {
        if (! $this->enabled($request)) {
            return;
        }

        $payload = ['data' => [$this->event($request, $eventName, $eventId, $person)]];

        if ($code = config('services.meta.test_event_code')) {
            $payload['test_event_code'] = $code;
        }

        dispatch(fn () => self::post($payload))->afterResponse();
    }

    public function event(Request $request, string $eventName, string $eventId, array $person = []): array
    {
        $user = array_filter([
            'client_ip_address' => $request->ip(),
            'client_user_agent' => $request->userAgent(),
            'fbp' => $request->cookie('_fbp'),
            'fbc' => $request->cookie('_fbc') ?: $this->fbcFromClick($request),
        ]);

        if (filled($person['email'] ?? null)) {
            $user['em'] = [self::hash($person['email'])];
        }

        if (filled($person['name'] ?? null)) {
            $parts = preg_split('/\s+/', trim($person['name']), 2);
            $user['fn'] = [self::hash($parts[0])];
            if (isset($parts[1])) {
                $user['ln'] = [self::hash($parts[1])];
            }
        }

        return [
            'event_name' => $eventName,
            'event_time' => now()->getTimestamp(),
            'event_id' => $eventId,
            'event_source_url' => $eventName === 'PageView' ? $request->fullUrl() : (string) $request->headers->get('referer', $request->fullUrl()),
            'action_source' => 'website',
            'user_data' => $user,
        ];
    }

    /** Normalizzazione richiesta da Meta: minuscolo, senza spazi, poi SHA-256. */
    public static function hash(string $value): string
    {
        return hash('sha256', mb_strtolower(trim($value)));
    }

    private function fbcFromClick(Request $request): ?string
    {
        $click = $request->query('fbclid');

        return is_string($click) && $click !== ''
            ? 'fb.1.'.now()->getTimestampMs().'.'.$click
            : null;
    }

    private static function post(array $payload): void
    {
        $url = sprintf(
            'https://graph.facebook.com/%s/%s/events',
            config('services.meta.graph_version'),
            config('services.meta.pixel_id'),
        );

        try {
            $response = Http::timeout(5)
                ->asJson()
                ->post($url.'?access_token='.urlencode((string) config('services.meta.capi_token')), $payload);

            if ($response->failed()) {
                Log::warning('Meta CAPI: evento rifiutato', ['status' => $response->status(), 'body' => $response->json()]);
            }
        } catch (\Throwable $e) {
            Log::warning('Meta CAPI: invio fallito', ['error' => $e->getMessage()]);
        }
    }
}
