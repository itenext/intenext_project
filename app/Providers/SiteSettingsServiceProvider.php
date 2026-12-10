<?php

namespace App\Providers;

use App\Models\WebsiteSetting;
use Illuminate\Support\ServiceProvider;

class SiteSettingsServiceProvider extends ServiceProvider
{
    /** website_settings key => config path. A saved setting always wins over .env. */
    private const MAP = [
        'phone' => 'intenext.phone',
        'email' => 'intenext.email',
        'whatsapp' => 'intenext.whatsapp',
        'address' => 'intenext.address',
        'notify_email' => 'intenext.notify_email',
        'map_embed' => 'intenext.map_embed',
        'ga_id' => 'intenext.ga_id',
        'gsc_verification' => 'intenext.gsc_verification',
        'social_facebook' => 'intenext.social.Facebook',
        'social_instagram' => 'intenext.social.Instagram',
        'social_linkedin' => 'intenext.social.LinkedIn',
        'social_youtube' => 'intenext.social.YouTube',
    ];

    public function boot(): void
    {
        try {
            $settings = WebsiteSetting::allCached();
        } catch (\Throwable $e) {
            return; // e.g. during the first migration, before the tables exist
        }

        foreach (self::MAP as $key => $path) {
            if (array_key_exists($key, $settings)) {
                $value = $settings[$key];
                config([$path => ($value === null || $value === '') ? null : $value]);
            }
        }

        foreach (['geo_lat' => 'lat', 'geo_lng' => 'lng'] as $key => $part) {
            if (isset($settings[$key]) && is_numeric($settings[$key])) {
                config(["intenext.geo.{$part}" => (float) $settings[$key]]);
            }
        }
    }
}
