<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Brand;
use App\Models\Career;
use App\Models\Client;
use App\Models\Course;
use App\Models\Event;
use App\Models\Industry;
use App\Models\Location;
use App\Models\Page;
use App\Models\Project;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    /** Landing and location pages shorter than this are noindex, so they are left out of the sitemap too. */
    public const MIN_CHARS = 600;

    public function __invoke(): Response
    {
        $xml = Cache::remember('sitemap.xml', 3600, fn() => view('sitemap', ['urls' => $this->urls()])->render());

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    private function urls(): array
    {
        $base = rtrim((string) config('app.url'), '/');
        $urls = [];

        $add = function (string $path, $lastmod = null) use (&$urls, $base) {
            $urls[] = ['loc' => $base . $path, 'lastmod' => $lastmod?->toDateString()];
        };
        $long = fn(?string $text) => mb_strlen(strip_tags((string) $text)) >= self::MIN_CHARS;

        // Always-available pages.
        $add('/');
        foreach (['about', 'services.index', 'industries.index', 'contact', 'quote'] as $name) {
            $add(route($name, [], false));
        }
        // Courses & Programs
        foreach (['courses.index', 'courses.certification.index', 'courses.training.index', 'courses.workshops'] as $name) {
            $add(route($name, [], false));
        }
        foreach (Course::published()->get() as $course) {
            if ($course->has_content) {
                $add(route($course->type === 'certification' ? 'courses.certification.show' : 'courses.training.show', $course->slug, false), $course->updated_at);
            }
        }

        // Services: categories always; a service only once it has real content.
        foreach (ServiceCategory::active()->get() as $category) {
            $add(route('services.category', $category->slug, false), $category->updated_at);
        }
        foreach (Service::active()->with('category')->get() as $service) {
            if (! $service->category?->is_active) {
                continue;
            }
            if (blank($service->description) && blank($service->features)) {
                continue;
            }
            $add(route('services.show', [$service->category->slug, $service->slug], false), $service->updated_at);
        }

        foreach (Industry::active()->get() as $industry) {
            if (filled($industry->description)) {
                $add(route('industries.show', $industry->slug, false), $industry->updated_at);
            }
        }

        // Pages that exist only once they have data.
        $projects = Project::active()->get(['slug', 'updated_at']);
        if ($projects->isNotEmpty()) {
            $add(route('portfolio.index', [], false));
            foreach ($projects as $p) {
                $add(route('portfolio.show', $p->slug, false), $p->updated_at);
            }
        }

        $brands = Brand::where('is_active', true)->whereNotNull('relationship_type')->get(['slug', 'updated_at']);
        if ($brands->isNotEmpty()) {
            $add(route('brands.index', [], false));
            foreach ($brands as $b) {
                $add(route('brands.show', $b->slug, false), $b->updated_at);
            }
        }

        if (Client::where('is_active', true)->exists()) {
            $add(route('clients', [], false));
        }
        if (Testimonial::where('status', 'approved')->exists()) {
            $add(route('testimonials', [], false));
        }
        if (TeamMember::where('is_active', true)->exists()) {
            $add(route('team', [], false));
        }

        $blogs = Blog::published()->reorder()->get(['slug', 'updated_at']);
        if ($blogs->isNotEmpty()) {
            $add(route('blog.index', [], false));
            foreach ($blogs as $b) {
                $add(route('blog.show', $b->slug, false), $b->updated_at);
            }
        }

        $careers = Career::open()->reorder()->get(['slug', 'updated_at']);
        if ($careers->isNotEmpty()) {
            $add(route('careers.index', [], false));
            foreach ($careers as $c) {
                $add(route('careers.show', $c->slug, false), $c->updated_at);
            }
        }

        $events = Event::where('is_active', true)->get(['slug', 'updated_at']);
        if ($events->isNotEmpty()) {
            $add(route('events.index', [], false));
            foreach ($events as $e) {
                $add(route('events.show', $e->slug, false), $e->updated_at);
            }
        }

        // SEO landing pages and legal pages.
        foreach (Page::active()->get() as $page) {
            if ($page->type === 'landing' && $long($page->content)) {
                $add(route('landing.show', $page->slug, false), $page->updated_at);
            } elseif ($page->type === 'static' && in_array($page->slug, ['privacy-policy', 'terms-and-conditions'], true) && filled($page->content)) {
                $add('/' . $page->slug, $page->updated_at);
            }
        }

        // District pages.
        $locations = Location::published()->get()->filter(fn($l) => $long($l->content));
        if ($locations->isNotEmpty()) {
            $add(route('locations.index', [], false));
            foreach ($locations as $l) {
                $add(route('locations.show', $l->slug, false), $l->updated_at);
            }
        }

        return $urls;
    }
}
