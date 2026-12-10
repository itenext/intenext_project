<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoSetting;
use App\Support\Activity;
use App\Support\ImageStore;
use App\Support\Nav;
use App\Support\Seo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RuntimeException;

class SeoController extends Controller
{
    /** page_key => [label, public address]. Keys match App\Support\Seo::PAGES. */
    public const PAGES = [
        'home' => ['Homepage', '/'],
        'about' => ['About Us', '/about'],
        'services' => ['Services (all)', '/services'],
        'industries' => ['Industries (all)', '/industries'],
        'portfolio' => ['Portfolio (all)', '/portfolio'],
        'brands' => ['Brands & Initiatives (all)', '/brands'],
        'clients' => ['Clients', '/clients'],
        'testimonials' => ['Testimonials', '/testimonials'],
        'team' => ['Team', '/team'],
        'blog' => ['Blog (all)', '/blog'],
        'careers' => ['Careers (all)', '/careers'],
        'events' => ['Events (all)', '/events'],
        'locations' => ['Locations (all)', '/locations'],
        'contact' => ['Contact', '/contact'],
        'quote' => ['Get a Quote', '/get-a-quote'],
    ];

    public const ROBOTS = [
        'index,follow' => 'Allow search engines (default)',
        'noindex,follow' => 'Keep out of search results, but follow links',
        'index,nofollow' => 'Allow in search results, do not follow links',
        'noindex,nofollow' => 'Keep out of search results and do not follow links',
    ];

    public function index(): View
    {
        return view('admin.seo.index', [
            'pages' => self::PAGES,
            'rows' => SeoSetting::all()->keyBy('page_key'),
            'robots' => self::ROBOTS,
        ]);
    }

    public function update(Request $request, string $pageKey): RedirectResponse
    {
        abort_unless(array_key_exists($pageKey, self::PAGES), 404);

        $data = $request->validateWithBag($pageKey, [
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'robots' => ['required', Rule::in(Seo::ROBOTS)],
            'og_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'robots.in' => 'Please choose one of the listed options.',
            'og_image.mimes' => 'The share image must be a JPG, PNG or WebP file.',
            'og_image.max' => 'The share image must be 5 MB or smaller.',
            'og_image.uploaded' => 'The image could not be uploaded. It may be larger than the server limit.',
        ]);

        $anchor = route('admin.seo.index') . '#seo-' . $pageKey;
        $label = self::PAGES[$pageKey][0];

        $newImage = null;
        if ($request->hasFile('og_image')) {
            try {
                $newImage = ImageStore::upload($request->file('og_image'), 'seo', Str::limit($label . ' share image', 200, ''))->path;
            } catch (RuntimeException $e) {
                return redirect($anchor)->withErrors(['og_image' => $e->getMessage()], $pageKey);
            }
        }

        $row = SeoSetting::firstOrNew(['page_key' => $pageKey]);
        $row->meta_title = filled($data['meta_title'] ?? null) ? trim($data['meta_title']) : null;
        $row->meta_description = filled($data['meta_description'] ?? null) ? trim($data['meta_description']) : null;
        $row->robots = $data['robots'];

        if ($newImage) {
            $row->og_image = $newImage; // the old file stays in the Media Library
        } elseif ($request->boolean('remove_og_image')) {
            $row->og_image = null;
        }

        // Nothing customised any more: drop the row so the page uses its automatic text again.
        $isDefault = blank($row->meta_title) && blank($row->meta_description) && blank($row->og_image) && $row->robots === 'index,follow';

        if ($isDefault) {
            if ($row->exists) {
                $row->delete();
            }
        } else {
            $row->save();
        }

        Nav::flush();
        Activity::log('seo_updated', "Updated SEO for {$label}");

        return redirect($anchor)->with('success', "SEO saved for {$label}.");
    }

    public function destroy(string $pageKey): RedirectResponse
    {
        abort_unless(array_key_exists($pageKey, self::PAGES), 404);

        SeoSetting::where('page_key', $pageKey)->delete();

        Nav::flush();
        Activity::log('seo_reset', 'Reset SEO for ' . self::PAGES[$pageKey][0]);

        return redirect(route('admin.seo.index') . '#seo-' . $pageKey)->with('success', 'Reset. This page now uses its automatic title and description.');
    }
}
