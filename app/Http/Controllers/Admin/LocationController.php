<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Support\Activity;
use App\Support\ContentCheck;
use App\Support\Nav;
use App\Support\Slug;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LocationController extends Controller
{
    public const TYPES = ['district' => 'District', 'city' => 'City or town', 'area' => 'Other area'];

    public function index(Request $request): View
    {
        $q = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $status = is_string($request->query('status')) ? $request->query('status') : '';
        $like = '%' . addcslashes($q, '%_\\') . '%';

        $locations = Location::query()
            ->when($q !== '', fn($query) => $query->where('name', 'like', $like))
            ->when($status === 'published', fn($query) => $query->where('is_published', true))
            ->when($status === 'draft', fn($query) => $query->where('is_published', false)
                ->whereNotNull('content')->where('content', '!=', ''))
            ->when($status === 'empty', fn($query) => $query
                ->where(fn($w) => $w->whereNull('content')->orWhere('content', '')))
            ->orderBy('name')
            ->paginate(40)
            ->withQueryString();

        return view('admin.locations.index', [
            'locations' => $locations,
            'q' => $q,
            'status' => $status,
            'total' => Location::count(),
            'publishedCount' => Location::where('is_published', true)->count(),
            'min' => ContentCheck::minLanding(),
        ]);
    }

    public function create(): View
    {
        return view('admin.locations.form', [
            'location' => new Location(['type' => 'city', 'is_published' => false]),
            'types' => self::TYPES,
            'min' => ContentCheck::minLanding(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $data['slug'] ?? Slug::unique(Location::class, null, $data['name'], null, 'location');

        $location = Location::create($data);

        Nav::flush();
        Activity::log('location_created', "Created location {$location->name}", $location);

        return redirect()->route('admin.locations.edit', $location)->with('success', 'Location saved.');
    }

    public function edit(Location $location): View
    {
        return view('admin.locations.form', [
            'location' => $location,
            'types' => self::TYPES,
            'min' => ContentCheck::minLanding(),
        ]);
    }

    public function update(Request $request, Location $location): RedirectResponse
    {
        $data = $this->validated($request, $location);

        // A blank URL name keeps the current one, so the public address never changes by accident.
        $data['slug'] = $data['slug'] ?? $location->slug;

        $location->update($data);

        Nav::flush();
        Activity::log('location_updated', "Updated location {$location->name}", $location);

        return redirect()->route('admin.locations.edit', $location)->with('success', 'Location saved.');
    }

    public function destroy(Request $request, Location $location): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['super_admin', 'admin'], true), 403);

        $name = $location->name;
        $location->delete(); // landing pages linked to it are kept and just lose the link

        Nav::flush();
        Activity::log('location_deleted', "Deleted location {$name}");

        return redirect()->route('admin.locations.index')->with('success', 'Location deleted.');
    }

    private function validated(Request $request, ?Location $location = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('locations', 'slug')->ignore($location?->id)],
            'type' => ['required', Rule::in(array_keys(self::TYPES))],
            'introduction' => ['nullable', 'string', 'max:400'],
            'content' => ['nullable', 'string', 'max:60000'],
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:320'],
        ], [
            'slug.regex' => 'The URL name may only contain lowercase letters, numbers and single hyphens.',
            'slug.unique' => 'Another location already uses this URL name.',
            'type.in' => 'Please choose one of the listed types.',
        ]);

        $data['is_published'] = $request->boolean('is_published');

        if ($data['is_published']) {
            $this->assertPublishable((string) ($data['content'] ?? ''), $data['name'], $location);
        }

        return $data;
    }

    /** A location page may only go live when it has enough text of its own. */
    private function assertPublishable(string $content, string $name, ?Location $location): void
    {
        $length = ContentCheck::length($content);
        $min = ContentCheck::minLanding();

        if ($length === 0) {
            throw ValidationException::withMessages(['content' => 'Write the page content before publishing this location.']);
        }

        if ($left = ContentCheck::placeholders($content)) {
            throw ValidationException::withMessages([
                'content' => 'Replace the ' . count($left) . ' [[ ... ]] item(s) in the text before publishing.',
            ]);
        }

        if ($length < $min) {
            throw ValidationException::withMessages([
                'content' => "A location page needs at least {$min} characters of useful, original content to be published (it has {$length}).",
            ]);
        }

        // The same text with only the place name changed is not allowed.
        $others = Location::query()
            ->when($location, fn($q) => $q->where('id', '!=', $location->id))
            ->whereNotNull('content')
            ->get(['id', 'name', 'content']);

        foreach ($others as $other) {
            if (ContentCheck::length($other->content) < ContentCheck::MIN_LEGAL) {
                continue;
            }

            if (ContentCheck::similarity($content, $name, $other->content, $other->name) >= ContentCheck::SIMILAR_LIMIT) {
                throw ValidationException::withMessages([
                    'content' => "This text is almost the same as the page for {$other->name}. Each location page needs its own useful information (local businesses, institutions, examples), not the same text with the place name changed.",
                ]);
            }
        }
    }
}
