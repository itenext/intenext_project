<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Page;
use App\Support\Activity;
use App\Support\ContentCheck;
use App\Support\Nav;
use App\Support\Slug;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PageController extends Controller
{
    /** Legal pages have fixed addresses used by the footer links. */
    private const LEGAL = ['privacy-policy', 'terms-and-conditions'];

    /** Addresses already used by other parts of the website. A landing page may not take them. */
    private const RESERVED = [
        'about',
        'services',
        'industries',
        'portfolio',
        'brands',
        'clients',
        'testimonials',
        'team',
        'blog',
        'careers',
        'events',
        'locations',
        'contact',
        'get-a-quote',
        'newsletter',
        'privacy-policy',
        'terms-and-conditions',
        'admin',
        'storage',
        'build',
        'design-system',
        'login',
        'logout',
        'sitemap',
        'robots',
        'api',
        'up',
        'courses',
        'student',
        'students',
        'certificate',
        'certificates',
        'verify',
        'payment',
        'payments',
    ];

    public function index(): View
    {
        return view('admin.pages.index', [
            'legal' => Page::where('type', 'static')->whereIn('slug', self::LEGAL)->orderBy('title')->get(),
            'landing' => Page::where('type', 'landing')->with('location')->orderBy('title')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.pages.form', [
            'page' => new Page(['type' => 'landing', 'is_active' => false]),
            'locations' => Location::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $slug = $data['slug'] ?? Slug::unique(Page::class, null, $data['title'], null, 'page');
        $this->assertNotReserved($slug);

        $data['slug'] = $slug;
        $data['type'] = 'landing';

        $page = Page::create($data);

        Nav::flush();
        Activity::log('page_created', "Created landing page {$page->title}", $page);

        return redirect()->route('admin.pages.edit', $page)->with('success', 'Page saved.');
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.form', [
            'page' => $page,
            'locations' => Location::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $data = $this->validated($request, $page);

        if ($page->type === 'static') {
            // Legal pages keep their fixed address and type.
            unset($data['slug'], $data['location_id']);
        } else {
            // A blank URL name keeps the current one, so the public address never changes by accident.
            $data['slug'] = $data['slug'] ?? $page->slug;
            $this->assertNotReserved($data['slug']);
        }

        $page->fill($data)->save();

        Nav::flush();
        Activity::log('page_updated', "Updated page {$page->title}", $page);

        return redirect()->route('admin.pages.edit', $page)->with('success', 'Page saved.');
    }

    public function destroy(Request $request, Page $page): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['super_admin', 'admin'], true), 403);
        abort_unless($page->type === 'landing', 403);

        $title = $page->title;
        $page->delete();

        Nav::flush();
        Activity::log('page_deleted', "Deleted landing page {$title}");

        return redirect()->route('admin.pages.index')->with('success', 'Page deleted.');
    }

    private function assertNotReserved(string $slug): void
    {
        if (in_array($slug, self::RESERVED, true)) {
            throw ValidationException::withMessages([
                'slug' => 'This URL name is already used by another part of the website. Please choose a different one.',
            ]);
        }
    }

    private function validated(Request $request, ?Page $page = null): array
    {
        $isStatic = $page?->type === 'static';

        $rules = [
            'title' => ['required', 'string', 'max:150'],
            'summary' => ['nullable', 'string', 'max:300'],
            'content' => ['nullable', 'string', 'max:60000'],
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:320'],
        ];

        if (! $isStatic) {
            $rules['slug'] = ['nullable', 'string', 'max:170', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('pages', 'slug')->ignore($page?->id)];
            $rules['location_id'] = ['nullable', Rule::exists('locations', 'id')];
        }

        $data = $request->validate($rules, [
            'slug.regex' => 'The URL name may only contain lowercase letters, numbers and single hyphens.',
            'slug.unique' => 'Another page already uses this URL name.',
            'location_id.exists' => 'Please choose a valid location.',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        if (! $isStatic) {
            $data['location_id'] = $data['location_id'] ?? null;
        }

        // A page may only go live when it is really finished.
        if ($data['is_active']) {
            $content = (string) ($data['content'] ?? '');
            $length = ContentCheck::length($content);
            $min = $isStatic ? ContentCheck::MIN_LEGAL : ContentCheck::minLanding();

            if ($length === 0) {
                throw ValidationException::withMessages(['content' => 'Write the page content before making the page active.']);
            }

            if ($left = ContentCheck::placeholders($content)) {
                throw ValidationException::withMessages([
                    'content' => 'Replace the ' . count($left) . ' [[ ... ]] item(s) in the text with real information before making the page active.',
                ]);
            }

            if ($length < $min) {
                throw ValidationException::withMessages([
                    'content' => "The page needs at least {$min} characters of content to go live (it has {$length}). Pages with very little text are kept out of search engines, so they should not be published.",
                ]);
            }
        }

        return $data;
    }
}
