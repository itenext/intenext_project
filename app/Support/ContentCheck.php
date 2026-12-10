<?php

namespace App\Support;

use App\Http\Controllers\SitemapController;

class ContentCheck
{
    /** Text shorter than this is "thin": such pages stay out of Google. Same value the sitemap uses. */
    public static function minLanding(): int
    {
        return SitemapController::MIN_CHARS;
    }

    public const MIN_LEGAL = 200;

    /** Two location texts that overlap this much (0 to 1) are treated as the same text. */
    public const SIMILAR_LIMIT = 0.5;

    public static function length(?string $text): int
    {
        return mb_strlen(trim(strip_tags((string) $text)));
    }

    /** Items written as [[like this]] that still have to be filled in. */
    public static function placeholders(?string $text): array
    {
        preg_match_all('/\[\[(.+?)\]\]/su', (string) $text, $matches);

        return array_values(array_unique($matches[1] ?? []));
    }

    /**
     * How much two texts overlap (0 = nothing in common, 1 = identical).
     * Each place name is replaced by a marker first, so "same text with the city name swapped" counts as the same.
     */
    public static function similarity(string $a, string $nameA, string $b, string $nameB): float
    {
        $x = self::shingles($a, $nameA);
        $y = self::shingles($b, $nameB);

        if ($x === [] || $y === []) {
            return 0.0;
        }

        $common = count(array_intersect_key($x, $y));
        $total = count($x) + count($y) - $common;

        return $total > 0 ? $common / $total : 0.0;
    }

    /** Set of 4-word groups from the text. */
    private static function shingles(string $text, string $name): array
    {
        $text = mb_strtolower(strip_tags($text));

        if ($name !== '') {
            $text = str_ireplace(mb_strtolower($name), ' xxplace ', $text);
        }

        $text = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $text) ?? '';
        $words = preg_split('/\s+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if (count($words) < 4) {
            return [];
        }

        $set = [];
        for ($i = 0, $last = count($words) - 3; $i < $last; $i++) {
            $set[crc32(implode(' ', array_slice($words, $i, 4)))] = true;
        }

        return $set;
    }
}
