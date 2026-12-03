<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class WebsiteSetting extends Model
{
    protected $fillable = ['group', 'key', 'value'];

    /** Read one setting (cached for an hour). */
    public static function get(string $key, mixed $default = null): mixed
    {
        $all = Cache::remember('website_settings', 3600, function () {
            return static::query()->pluck('value', 'key')->all();
        });

        return $all[$key] ?? $default;
    }

    /** Save one setting and clear the cache. */
    public static function put(string $key, mixed $value, string $group = 'general'): void
    {
        static::updateOrCreate(['key' => $key], ['group' => $group, 'value' => $value]);
        Cache::forget('website_settings');
    }
}
