<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class WebsiteSetting extends Model
{
    public const CACHE_KEY = 'website_settings';

    protected $fillable = ['group', 'key', 'value'];

    /** Every setting as key => value (cached for an hour, cleared on every save). */
    public static function allCached(): array
    {
        return Cache::remember(self::CACHE_KEY, 3600, fn() => static::query()->pluck('value', 'key')->all());
    }

    /** True if the key has ever been saved (even as an empty value). */
    public static function hasKey(string $key): bool
    {
        return array_key_exists($key, self::allCached());
    }

    /** Read one setting. Empty values return the default. */
    public static function get(string $key, mixed $default = null): mixed
    {
        $value = self::allCached()[$key] ?? null;

        return ($value === null || $value === '') ? $default : $value;
    }

    /** Read a setting that holds a JSON list. Anything unreadable returns the default. */
    public static function getJson(string $key, array $default = []): array
    {
        $decoded = json_decode((string) self::get($key, ''), true);

        return is_array($decoded) && $decoded !== [] ? $decoded : $default;
    }

    public static function put(string $key, mixed $value, string $group = 'general'): void
    {
        self::putMany([$key => $value], $group);
    }

    /** Save several settings of one group, then clear the cache once. */
    public static function putMany(array $values, string $group = 'general'): void
    {
        foreach ($values as $key => $value) {
            static::updateOrCreate(['key' => $key], ['group' => $group, 'value' => $value]);
        }

        Cache::forget(self::CACHE_KEY);
    }

    public static function forget(string $key): void
    {
        static::where('key', $key)->delete();
        Cache::forget(self::CACHE_KEY);
    }
}
