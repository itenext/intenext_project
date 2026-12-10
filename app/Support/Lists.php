<?php

namespace App\Support;

use Illuminate\Validation\ValidationException;

class Lists
{
    /**
     * Turns textarea text into a clean list: blanks and duplicates removed, limits enforced.
     * One item per line, or also split on commas when $commas is true.
     */
    public static function parse(?string $text, string $field, int $max, int $maxLength, bool $commas = false): ?array
    {
        $items = collect(preg_split($commas ? '/[\r\n,]+/u' : '/\R/u', (string) $text) ?: [])
            ->map(fn($item) => trim($item))
            ->filter()
            ->unique()
            ->values();

        if ($items->count() > $max) {
            throw ValidationException::withMessages([$field => "Add at most {$max} items."]);
        }

        if ($items->contains(fn($item) => mb_strlen($item) > $maxLength)) {
            throw ValidationException::withMessages([$field => "Each item must be {$maxLength} characters or fewer."]);
        }

        return $items->isEmpty() ? null : $items->all();
    }
}
