<?php

namespace App\Support;

use App\Models\SeoSetting;

class Seo
{
    /** Route name => seo_settings.page_key (only pages without their own record). */
    public const PAGES = [
        'home' => 'home',
        'about' => 'about',
        'services.index' => 'services',
        'industries.index' => 'industries',
        'portfolio.index' => 'portfolio',
        'brands.index' => 'brands',
        'clients' => 'clients',
        'testimonials' => 'testimonials',
        'team' => 'team',
        'blog.index' => 'blog',
        'careers.index' => 'careers',
        'events.index' => 'events',
        'locations.index' => 'locations',
        'contact' => 'contact',
        'quote' => 'quote',
    ];

    public const ROBOTS = ['index,follow', 'noindex,follow', 'index,nofollow', 'noindex,nofollow'];

    /** The SEO override row for the page being shown, or null. */
    public static function forCurrentRoute(): ?SeoSetting
    {
        $key = self::PAGES[request()->route()?->getName()] ?? null;

        return $key ? SeoSetting::where('page_key', $key)->first() : null;
    }
}
