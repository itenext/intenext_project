<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use App\Support\Activity;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    private const SOCIAL = [
        'Facebook' => 'social_facebook',
        'Instagram' => 'social_instagram',
        'LinkedIn' => 'social_linkedin',
        'YouTube' => 'social_youtube',
    ];

    public function index(): View
    {
        // The form shows what the site is using right now (saved settings, or .env until the first save).
        $values = [
            'phone' => config('intenext.phone'),
            'email' => config('intenext.email'),
            'whatsapp' => config('intenext.whatsapp'),
            'address' => config('intenext.address'),
            'notify_email' => config('intenext.notify_email'),
            'map_embed' => config('intenext.map_embed'),
            'geo_lat' => config('intenext.geo.lat'),
            'geo_lng' => config('intenext.geo.lng'),
            'ga_id' => config('intenext.ga_id'),
            'gsc_verification' => config('intenext.gsc_verification'),
            'footer_text' => WebsiteSetting::get('footer_text'),
        ];

        foreach (self::SOCIAL as $name => $key) {
            $values[$key] = config("intenext.social.{$name}");
        }

        return view('admin.settings.index', [
            'v' => $values,
            'social' => self::SOCIAL,
            'saved' => WebsiteSetting::hasKey('address'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        // Tidy pasted values first: keep only digits in the WhatsApp number, and pull the link
        // out of a pasted Google Maps iframe or the code out of a pasted Search Console tag.
        $request->merge([
            'whatsapp' => preg_replace('/\D/', '', (string) $request->input('whatsapp')),
            'map_embed' => $this->attribute((string) $request->input('map_embed'), 'src'),
            'gsc_verification' => $this->attribute((string) $request->input('gsc_verification'), 'content'),
            'ga_id' => strtoupper(trim((string) $request->input('ga_id'))),
        ]);

        $rules = [
            'phone' => ['nullable', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'email' => ['nullable', 'email:rfc', 'max:190'],
            'whatsapp' => ['nullable', 'regex:/^[0-9]{10,15}$/'],
            'address' => ['required', 'string', 'max:300'],
            'notify_email' => ['nullable', 'email:rfc', 'max:190'],
            'map_embed' => ['nullable', 'string', 'max:2000', 'starts_with:https://www.google.com/maps/embed'],
            'geo_lat' => ['nullable', 'numeric', 'between:-90,90', 'required_with:geo_lng'],
            'geo_lng' => ['nullable', 'numeric', 'between:-180,180', 'required_with:geo_lat'],
            'ga_id' => ['nullable', 'regex:/^G-[A-Z0-9]{4,20}$/'],
            'gsc_verification' => ['nullable', 'regex:/^[A-Za-z0-9_-]{20,100}$/'],
            'footer_text' => ['nullable', 'string', 'max:500'],
        ];

        foreach (self::SOCIAL as $key) {
            $rules[$key] = ['nullable', 'url:http,https', 'max:255'];
        }

        $data = $request->validate($rules, [
            'phone.regex' => 'Enter a valid phone number (digits, spaces, + - and brackets only).',
            'whatsapp.regex' => 'Enter the WhatsApp number with country code, 10 to 15 digits (for example 91XXXXXXXXXX).',
            'address.required' => 'The address is required.',
            'map_embed.starts_with' => 'Paste the Google Maps "Embed a map" code (or just its link starting with https://www.google.com/maps/embed).',
            'geo_lat.required_with' => 'Enter both latitude and longitude, or leave both empty.',
            'geo_lng.required_with' => 'Enter both latitude and longitude, or leave both empty.',
            'ga_id.regex' => 'The Analytics ID looks like G-XXXXXXXXXX.',
            'gsc_verification.regex' => 'Paste only the verification code, or the whole Search Console meta tag.',
            '*.url' => 'Enter a full address starting with http:// or https://.',
        ]);

        $clean = fn(array $keys) => collect($keys)
            ->mapWithKeys(fn($key) => [$key => ($data[$key] ?? '') === '' ? null : (string) $data[$key]])
            ->all();

        WebsiteSetting::putMany($clean(['phone', 'email', 'whatsapp', 'address', 'notify_email', 'map_embed', 'geo_lat', 'geo_lng']), 'contact');
        WebsiteSetting::putMany($clean(array_values(self::SOCIAL)), 'social');
        WebsiteSetting::putMany($clean(['ga_id', 'gsc_verification']), 'analytics');
        WebsiteSetting::putMany($clean(['footer_text']), 'general');

        Activity::log('settings_updated', 'Updated website settings');

        return redirect()->route('admin.settings.index')->with('success', 'Settings saved. The website now uses these values.');
    }

    /** Value of an HTML attribute from pasted code, or the pasted text itself if it is not HTML. */
    private function attribute(string $text, string $attribute): string
    {
        $text = trim($text);

        if (preg_match('/\b' . preg_quote($attribute, '/') . '\s*=\s*["\']([^"\']+)["\']/i', $text, $m)) {
            return html_entity_decode($m[1]);
        }

        return $text;
    }
}
