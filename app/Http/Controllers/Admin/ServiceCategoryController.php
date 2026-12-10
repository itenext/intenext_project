<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceCategory;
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

class ServiceCategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.service-categories.index', [
            'categories' => ServiceCategory::withCount('services')->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        $category = new ServiceCategory([
            'sort_order' => (int) ServiceCategory::max('sort_order') + 1,
            'is_active' => true,
        ]);

        return view('admin.service-categories.form', ['category' => $category, 'icons' => Icons::CHOICES]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $data['slug'] ?? Slug::unique(ServiceCategory::class, null, $data['name'], null, 'category');

        try {
            $image = $this->storeImage($request, $data['name']);
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['image' => $e->getMessage()]);
        }

        unset($data['image']);
        $category = ServiceCategory::create($data + ['image' => $image]);

        Nav::flush();
        Activity::log('service_category_created', "Created service category {$category->name}", $category);

        return redirect()->route('admin.services.categories.edit', $category)->with('success', 'Category created.');
    }

    public function edit(ServiceCategory $category): View
    {
        return view('admin.service-categories.form', ['category' => $category, 'icons' => Icons::CHOICES]);
    }

    public function update(Request $request, ServiceCategory $category): RedirectResponse
    {
        $data = $this->validated($request, $category);

        // A blank URL name keeps the current one, so public addresses never change by accident.
        $data['slug'] = $data['slug'] ?? $category->slug;

        try {
            $newImage = $this->storeImage($request, $data['name']);
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['image' => $e->getMessage()]);
        }

        unset($data['image']);
        $category->fill($data);

        if ($newImage) {
            $category->image = $newImage; // the old file stays in the Media Library
        } elseif ($request->boolean('remove_image')) {
            $category->image = null;
        }

        $category->save();

        Nav::flush();
        Activity::log('service_category_updated', "Updated service category {$category->name}", $category);

        return redirect()->route('admin.services.categories.edit', $category)->with('success', 'Category saved.');
    }

    public function destroy(Request $request, ServiceCategory $category): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['super_admin', 'admin'], true), 403);

        $count = $category->services()->count();

        if ($count > 0) {
            return back()->with('error', "This category still has {$count} service(s). Move or delete them first.");
        }

        $name = $category->name;
        $category->delete();

        Nav::flush();
        Activity::log('service_category_deleted', "Deleted service category {$name}");

        return redirect()->route('admin.services.categories.index')->with('success', 'Category deleted.');
    }

    private function storeImage(Request $request, string $name): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        return ImageStore::upload($request->file('image'), 'services', Str::limit($name, 200, ''))->path;
    }

    private function validated(Request $request, ?ServiceCategory $category = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:150', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('service_categories', 'slug')->ignore($category?->id)],
            'icon' => ['nullable', Rule::in(Icons::keys())],
            'short_description' => ['nullable', 'string', 'max:300'],
            'description' => ['nullable', 'string', 'max:20000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'slug.regex' => 'The URL name may only contain lowercase letters, numbers and single hyphens.',
            'slug.unique' => 'Another category already uses this URL name.',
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
