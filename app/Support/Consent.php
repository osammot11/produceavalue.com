<?php

namespace App\Support;

use Illuminate\Http\Request;

/**
 * Consenso cookie salvato dal banner (public/js/app.js) nel cookie "pav_consent".
 * Formato: "<versione>.<marketing 0|1>.<timestamp unix>", per esempio "1.1.1766240000".
 * Se cambia VERSION (nuovi strumenti o finalità) il banner richiede di nuovo la scelta.
 */
class Consent
{
    public const COOKIE = 'pav_consent';

    public const VERSION = 1;

    /** Giorni dopo cui la scelta scade e il banner ricompare (linee guida Garante: non prima di 6 mesi). */
    public const DAYS = 180;

    public static function marketing(Request $request): bool
    {
        $parts = explode('.', (string) $request->cookie(self::COOKIE));

        if (count($parts) !== 3 || (int) $parts[0] !== self::VERSION || $parts[1] !== '1') {
            return false;
        }

        return (int) $parts[2] > now()->subDays(self::DAYS)->getTimestamp();
    }
}
