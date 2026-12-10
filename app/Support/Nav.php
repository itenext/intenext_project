<?php

namespace App\Support;

use App\Models\ServiceCategory;
use Illuminate\Support\Facades\Cache;

class Nav
{
    public const KEY = 'nav.service_categories';

    /** Active service categories for the header and footer menus (cached for an hour). */
    public static function serviceCategories(): array
    {
        try {
            $items = Cache::remember(self::KEY, 3600, fn() => ServiceCategory::active()
                ->get(['name', 'slug'])
                ->map(fn($c) => ['name' => $c->name, 'slug' => $c->slug])
                ->all());
        } catch (\Throwable $e) {
            $items = [];
        }

        // Before any category exists, fall back to the fixed list in config.
        return $items ?: config('intenext.services', []);
    }

    /** Call after any change to categories, services or industries. */
    public static function flush(): void
    {
        Cache::forget(self::KEY);
        Cache::forget('sitemap.xml');
    }
}
