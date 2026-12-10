<?php

namespace App\Http\Controllers;

use App\Models\ServiceCategory;
use App\Models\Statistic;
use App\Models\TeamMember;
use App\Models\WebsiteSetting;
use App\Support\SiteDefaults;
use Illuminate\Contracts\View\View;

class AboutController extends Controller
{
    public function __invoke(): View
    {
        return view('about', [
            'aboutText' => WebsiteSetting::get('about_text', SiteDefaults::ABOUT_TEXT),
            'mission' => WebsiteSetting::get('about_mission', SiteDefaults::ABOUT_MISSION),
            'aim' => WebsiteSetting::get('about_aim', SiteDefaults::ABOUT_AIM),
            'serves' => WebsiteSetting::get('about_serves', SiteDefaults::ABOUT_SERVES),
            'stats' => Statistic::visible()->get(),
            'serviceCategories' => ServiceCategory::active()->get(),
            'team' => TeamMember::active()->get(),
        ]);
    }
}
