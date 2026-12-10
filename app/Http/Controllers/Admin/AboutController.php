<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use App\Support\Activity;
use App\Support\SiteDefaults;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index(): View
    {
        return view('admin.about.index', [
            'v' => [
                'about_text' => WebsiteSetting::get('about_text', SiteDefaults::ABOUT_TEXT),
                'about_mission' => WebsiteSetting::get('about_mission', SiteDefaults::ABOUT_MISSION),
                'about_aim' => WebsiteSetting::get('about_aim', SiteDefaults::ABOUT_AIM),
                'about_serves' => WebsiteSetting::get('about_serves', SiteDefaults::ABOUT_SERVES),
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'about_text' => ['nullable', 'string', 'max:1500'],
            'about_mission' => ['nullable', 'string', 'max:600'],
            'about_aim' => ['nullable', 'string', 'max:600'],
            'about_serves' => ['nullable', 'string', 'max:400'],
        ]);

        WebsiteSetting::putMany(
            collect($data)->map(fn($v) => trim((string) $v) === '' ? null : trim((string) $v))->all(),
            'about'
        );

        Activity::log('about_updated', 'Updated About page content');

        return redirect()->route('admin.about.index')->with('success', 'About content saved.');
    }
}
