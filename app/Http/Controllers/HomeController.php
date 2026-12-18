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
use App\Models\TrainingBatch;
use App\Models\WebsiteSetting;
use App\Support\SiteDefaults;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $hero = [
            'title' => WebsiteSetting::get('hero_title', SiteDefaults::HERO_TITLE),
            'subtitle' => WebsiteSetting::get('hero_subtitle', SiteDefaults::HERO_SUBTITLE),
            'text' => WebsiteSetting::get('hero_text', SiteDefaults::HERO_TEXT),
        ];

        $serviceCategories = ServiceCategory::active()
            ->with(['services' => fn($q) => $q->where('is_active', true)->orderBy('sort_order')])
            ->get();

        // Batches a visitor can still join or has just missed: open, running or full.
        $trainingBatches = TrainingBatch::query()
            ->where('is_active', true)
            ->whereIn('status', ['open', 'running', 'full'])
            ->whereHas('course', fn($q) => $q->published())
            ->with('course')
            ->withCount(['applications as admitted_count' => fn($q) => $q->where('status', 'admitted')])
            ->orderByRaw("FIELD(status, 'open', 'running', 'full')")
            ->orderByRaw('start_date IS NULL')
            ->orderBy('start_date')
            ->limit(12)
            ->get();

        return view('home', [
            'hero' => $hero,
            'aboutText' => WebsiteSetting::get('about_text', SiteDefaults::ABOUT_TEXT),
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
            'trainingBatches' => $trainingBatches,
            'testimonials' => Testimonial::approved()->limit(6)->get(),
            'blogs' => Blog::published()->with('category')->limit(3)->get(),
        ]);
    }
}
