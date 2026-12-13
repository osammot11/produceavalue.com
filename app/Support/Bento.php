<?php

namespace App\Support;

/**
 * Larghezze dei riquadri della griglia bento (12 colonne) per n elementi:
 * righe da tre, con l'ultima riga che riempie sempre tutta la larghezza.
 */
class Bento
{
    /** @return list<int> */
    public static function spans(int $n): array
    {
        if ($n <= 0) {
            return [];
        }
        if ($n <= 2) {
            return array_fill(0, $n, intdiv(12, $n));
        }
        if ($n === 4) {
            return [6, 6, 6, 6];
        }

        $rest = $n % 3;
        $spans = array_fill(0, $n - $rest, 4);

        return match ($rest) {
            1 => [...$spans, 12],
            2 => [...$spans, 6, 6],
            default => $spans,
        };
    }
}
