<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Brand;
use App\Models\Client;
use App\Models\Industry;
use App\Models\Project;
use App\Models\ServiceCategory;
use App\Models\Statistic;
use App\Models\Testimonial;
use App\Models\WebsiteSetting;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $hero = [
            'title' => WebsiteSetting::get('hero_title', 'Building Digital Bihar.'),
            'subtitle' => WebsiteSetting::get(
                'hero_subtitle',
                'Empowering businesses, institutions and organisations with innovative software, digital solutions and strategic marketing.'
            ),
            'text' => WebsiteSetting::get(
                'hero_text',
                'From custom software development to digital marketing, we help businesses transform ideas into powerful digital experiences.'
            ),
        ];

        $aboutText = WebsiteSetting::get(
            'about_text',
            'Intenext Solutions is a technology and digital transformation company based in Patna, Bihar, established in 2013. Our mission is to empower businesses, educational institutions, government organisations, startups and enterprises with innovative technology, software solutions and digital marketing services.'
        );

        $serviceCategories = ServiceCategory::active()
            ->with(['services' => fn($q) => $q->where('is_active', true)->orderBy('sort_order')])
            ->get();

        return view('home', [
            'hero' => $hero,
            'aboutText' => $aboutText,
            'stats' => Statistic::visible()->get(),
            'serviceCategories' => $serviceCategories,
            'industries' => Industry::active()->get(),

            // A brand is shown only if it is active AND its relationship type has been set.
            'brands' => Brand::where('is_active', true)
                ->whereNotNull('relationship_type')
                ->orderByDesc('is_featured')
                ->orderBy('sort_order')
                ->limit(8)
                ->get(),

            'projects' => Project::active()->featured()->with('category')->limit(6)->get(),
            'clients' => Client::active()->limit(18)->get(),
            'testimonials' => Testimonial::approved()->limit(6)->get(),
            'blogs' => Blog::published()->with('category')->limit(3)->get(),
        ]);
    }
}
