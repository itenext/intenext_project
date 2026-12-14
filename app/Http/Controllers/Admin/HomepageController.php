<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Statistic;
use App\Models\WebsiteSetting;
use App\Support\Activity;
use App\Support\Icons;
use App\Support\SiteDefaults;
use App\Support\PopupSettings;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class HomepageController extends Controller
{
    private const WHY_SLOTS = 6;

    public function index(): View
    {
        $why = array_slice(array_values(WebsiteSetting::getJson('why_choose', SiteDefaults::WHY_CHOOSE)), 0, self::WHY_SLOTS);
        $why = array_pad($why, self::WHY_SLOTS, ['icon' => 'sparkles', 'title' => '', 'text' => '']);

        return view('admin.homepage.index', [
            'v' => [
                'hero_title' => WebsiteSetting::get('hero_title', SiteDefaults::HERO_TITLE),
                'hero_subtitle' => WebsiteSetting::get('hero_subtitle', SiteDefaults::HERO_SUBTITLE),
                'hero_text' => WebsiteSetting::get('hero_text', SiteDefaults::HERO_TEXT),
                'cta_title' => WebsiteSetting::get('cta_title', SiteDefaults::CTA_TITLE),
                'cta_text' => WebsiteSetting::get('cta_text', SiteDefaults::CTA_TEXT),
            ],
            'why' => $why,
            'stats' => Statistic::orderBy('sort_order')->orderBy('id')->get(),
            'icons' => Icons::CHOICES,
            'popup' => PopupSettings::all(),
            'established' => (int) config('intenext.established'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'hero_title' => ['nullable', 'string', 'max:120'],
            'hero_subtitle' => ['nullable', 'string', 'max:300'],
            'hero_text' => ['nullable', 'string', 'max:300'],
            'cta_title' => ['nullable', 'string', 'max:120'],
            'cta_text' => ['nullable', 'string', 'max:300'],
            'why' => ['nullable', 'array', 'max:' . self::WHY_SLOTS],
            'why.*.icon' => ['nullable', Rule::in(Icons::keys())],
            'why.*.title' => ['nullable', 'string', 'max:80'],
            'why.*.text' => ['nullable', 'string', 'max:200'],
            'stats' => ['nullable', 'array'],
            'stats.*.label' => ['required', 'string', 'max:60'],
            'stats.*.value' => ['nullable', 'integer', 'min:0', 'max:999999999'],
            'stats.*.suffix' => ['nullable', 'string', 'max:10'],
            'stats.*.is_active' => ['nullable', 'boolean'],
            'popup_enabled' => ['nullable', 'boolean'],
            'popup_delay' => ['nullable', 'integer', 'min:0', 'max:30'],
            'popup_autoclose' => ['nullable', 'integer', 'min:0', 'max:60'],
            'popup_cooldown' => ['nullable', 'integer', 'min:1', 'max:720'],
        ], [
            'why.*.icon.in' => 'Please choose an icon from the list.',
            'stats.*.label.required' => 'Every statistic needs a label.',
            'stats.*.value.integer' => 'Statistic numbers must be whole numbers.',
            'stats.*.value.min' => 'Statistic numbers cannot be negative.',
            'popup_delay.max' => 'The popup delay can be at most 30 seconds.',
            'popup_autoclose.max' => 'The popup can stay open for at most 60 seconds.',
            'popup_cooldown.min' => 'Show it again after at least 1 hour.',
            'popup_cooldown.max' => 'Show it again after at most 720 hours (30 days).',
        ]);

        // "Why choose" points: a point needs both title and text; at least 3, or none (= use defaults).
        $rows = [];
        foreach ($data['why'] ?? [] as $row) {
            $title = trim((string) ($row['title'] ?? ''));
            $text = trim((string) ($row['text'] ?? ''));

            if ($title === '' && $text === '') {
                continue;
            }
            if ($title === '' || $text === '') {
                throw ValidationException::withMessages(['why' => 'Each "Why choose" point needs both a title and a short text.']);
            }

            $rows[] = ['icon' => ($row['icon'] ?? '') ?: 'sparkles', 'title' => $title, 'text' => $text];
        }

        if ($rows !== [] && count($rows) < 3) {
            throw ValidationException::withMessages(['why' => 'Add at least 3 "Why choose" points, or leave all empty to use the default points.']);
        }

        // Statistics: nothing unverified may go live.
        $stats = Statistic::all();
        foreach ($stats as $stat) {
            $row = $data['stats'][$stat->id] ?? null;

            if ($row && $stat->key !== 'years' && ! empty($row['is_active']) && ($row['value'] ?? null) === null) {
                throw ValidationException::withMessages([
                    'stats' => '"' . trim($row['label']) . '" cannot be turned on without a verified number. Enter the number first.',
                ]);
            }
        }

        $text = fn(string $key) => trim((string) ($data[$key] ?? '')) === '' ? null : trim((string) $data[$key]);
        $popupEnabled = $request->boolean('popup_enabled') ? '1' : '0';

        DB::transaction(function () use ($data, $rows, $stats, $text, $popupEnabled) {
            WebsiteSetting::putMany([
                'hero_title' => $text('hero_title'),
                'hero_subtitle' => $text('hero_subtitle'),
                'hero_text' => $text('hero_text'),
                'cta_title' => $text('cta_title'),
                'cta_text' => $text('cta_text'),
                'popup_enabled' => $popupEnabled,
                'popup_delay' => $data['popup_delay'] ?? null,
                'popup_autoclose' => $data['popup_autoclose'] ?? null,
                'popup_cooldown' => $data['popup_cooldown'] ?? null,
            ], 'homepage');

            $rows
                ? WebsiteSetting::put('why_choose', json_encode($rows, JSON_UNESCAPED_UNICODE), 'homepage')
                : WebsiteSetting::forget('why_choose');

            foreach ($stats as $stat) {
                $row = $data['stats'][$stat->id] ?? null;
                if (! $row) {
                    continue;
                }

                $stat->label = trim($row['label']);
                $stat->suffix = filled($row['suffix'] ?? null) ? trim($row['suffix']) : null;
                $stat->is_active = ! empty($row['is_active']);

                if ($stat->key !== 'years') {
                    $stat->value = ($row['value'] ?? null) === null ? null : (int) $row['value'];
                }

                $stat->save();
            }
        });

        Activity::log('homepage_updated', 'Updated homepage content and statistics');

        return redirect()->route('admin.homepage.index')->with('success', 'Homepage saved.');
    }
}
