<?php

namespace App\Http\Controllers;

use App\Models\ServiceCategory;
use App\Models\Statistic;
use App\Models\TeamMember;
use App\Models\WebsiteSetting;
use Illuminate\Contracts\View\View;

class AboutController extends Controller
{
    public function __invoke(): View
    {
        return view('about', [
            'aboutText' => WebsiteSetting::get(
                'about_text',
                'Intenext Solutions is a technology and digital transformation company based in Patna, Bihar, established in 2013. Our mission is to empower businesses, educational institutions, government organisations, startups and enterprises with innovative technology, software solutions and digital marketing services.'
            ),
            'stats' => Statistic::visible()->get(),
            'serviceCategories' => ServiceCategory::active()->get(),
            'team' => TeamMember::active()->get(),
        ]);
    }
}
