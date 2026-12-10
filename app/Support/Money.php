<?php

namespace App\Support;

class Money
{
    /** Formats an amount in rupees with Indian digit grouping, e.g. 150000 becomes ₹1,50,000. Empty gives null. */
    public static function inr(float|int|string|null $amount): ?string
    {
        if ($amount === null || $amount === '') {
            return null;
        }

        $n = (float) $amount;
        $negative = $n < 0;
        $n = abs($n);

        $whole = (int) floor($n);
        $paise = (int) round(($n - $whole) * 100);

        if ($paise === 100) {
            $whole++;
            $paise = 0;
        }

        $digits = (string) $whole;

        if (strlen($digits) > 3) {
            $lastThree = substr($digits, -3);
            $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', substr($digits, 0, -3));
            $digits = $rest . ',' . $lastThree;
        }

        return '₹' . ($negative ? '-' : '') . $digits . ($paise > 0 ? '.' . str_pad((string) $paise, 2, '0', STR_PAD_LEFT) : '');
    }
}
