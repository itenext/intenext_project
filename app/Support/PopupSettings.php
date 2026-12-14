<?php

namespace App\Support;

use App\Models\WebsiteSetting;

class PopupSettings
{
    /** The welcome popup settings: what the admin saved, else the defaults in config/popup.php. */
    public static function all(): array
    {
        $enabled = (string) WebsiteSetting::get('popup_enabled', config('popup.enabled') ? '1' : '0');

        return [
            'enabled' => $enabled === '1',
            'delay' => self::number('popup_delay', (int) config('popup.delay'), 0, 30),
            'autoclose' => self::number('popup_autoclose', (int) config('popup.autoclose'), 0, 60),
            'cooldown' => self::number('popup_cooldown', (int) config('popup.cooldown_hours'), 1, 720),
        ];
    }

    private static function number(string $key, int $default, int $min, int $max): int
    {
        return max($min, min($max, (int) WebsiteSetting::get($key, $default)));
    }
}
