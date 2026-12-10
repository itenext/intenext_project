<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Industry;
use App\Support\Activity;
use App\Support\Icons;
use App\Support\ImageStore;
use App\Support\Nav;
use App\Support\Slug;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RuntimeException;

class IndustryController extends Controller
{
    public function index(): View
    {
        return view('admin.industries.index', [
            'industries' => Industry::orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        $industry = new Industry([
            'sort_order' => (int) Industry::max('sort_order') + 1,
            'is_active' => true,
        ]);

        return view('admin.industries.form', ['industry' => $industry, 'icons' => Icons::CHOICES]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $data['slug'] ?? Slug::unique(Industry::class, null, $data['name'], null, 'industry');

        try {
            $image = $this->storeImage($request, $data['name']);
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['image' => $e->getMessage()]);
        }

        unset($data['image']);
        $industry = Industry::create($data + ['image' => $image]);

        Nav::flush();
        Activity::log('industry_created', "Created industry {$industry->name}", $industry);

        return redirect()->route('admin.industries.edit', $industry)->with('success', 'Industry created.');
    }

    public function edit(Industry $industry): View
    {
        return view('admin.industries.form', ['industry' => $industry, 'icons' => Icons::CHOICES]);
    }

    public function update(Request $request, Industry $industry): RedirectResponse
    {
        $data = $this->validated($request, $industry);

        // A blank URL name keeps the current one, so the public address never changes by accident.
        $data['slug'] = $data['slug'] ?? $industry->slug;

        try {
            $newImage = $this->storeImage($request, $data['name']);
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['image' => $e->getMessage()]);
        }

        unset($data['image']);
        $industry->fill($data);

        if ($newImage) {
            $industry->image = $newImage; // the old file stays in the Media Library
        } elseif ($request->boolean('remove_image')) {
            $industry->image = null;
        }

        $industry->save();

        Nav::flush();
        Activity::log('industry_updated', "Updated industry {$industry->name}", $industry);

        return redirect()->route('admin.industries.edit', $industry)->with('success', 'Industry saved.');
    }

    public function destroy(Request $request, Industry $industry): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['super_admin', 'admin'], true), 403);

        $name = $industry->name;
        $industry->delete(); // clients and projects are kept; they just lose the industry link

        Nav::flush();
        Activity::log('industry_deleted', "Deleted industry {$name}");

        return redirect()->route('admin.industries.index')->with('success', 'Industry deleted.');
    }

    private function storeImage(Request $request, string $name): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        return ImageStore::upload($request->file('image'), 'industries', Str::limit($name, 200, ''))->path;
    }

    private function validated(Request $request, ?Industry $industry = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:150', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('industries', 'slug')->ignore($industry?->id)],
            'icon' => ['nullable', Rule::in(Icons::keys())],
            'short_description' => ['nullable', 'string', 'max:300'],
            'description' => ['nullable', 'string', 'max:20000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'slug.regex' => 'The URL name may only contain lowercase letters, numbers and single hyphens.',
            'slug.unique' => 'Another industry already uses this URL name.',
            'icon.in' => 'Please choose an icon from the list.',
            'image.mimes' => 'The image must be a JPG, PNG or WebP file.',
            'image.max' => 'The image must be 5 MB or smaller.',
            'image.uploaded' => 'The image could not be uploaded. It may be larger than the server limit.',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
