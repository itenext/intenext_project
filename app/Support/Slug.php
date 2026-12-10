<?php

namespace App\Support;

use Illuminate\Support\Str;

class Slug
{
    /** A web-safe slug that is not used yet (adds -2, -3 ... if needed). */
    public static function unique(string $model, ?string $slug, string $name, ?int $ignoreId = null, string $fallback = 'item'): string
    {
        $base = Str::slug($slug ?: $name) ?: $fallback;
        $candidate = $base;
        $i = 2;

        while ($model::query()
            ->where('slug', $candidate)
            ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $candidate = $base . '-' . $i++;
        }

        return $candidate;
    }
}
