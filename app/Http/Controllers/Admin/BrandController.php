<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Media;
use App\Support\Activity;
use App\Support\ImageStore;
use App\Support\MediaUsage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RuntimeException;

class BrandController extends Controller
{
    private const MAX_GALLERY = 20;

    public function index(Request $request): View
    {
        $q = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $rel = is_string($request->query('relationship')) ? $request->query('relationship') : '';
        $status = is_string($request->query('status')) ? $request->query('status') : '';
        $like = '%' . addcslashes($q, '%_\\') . '%';

        $brands = Brand::query()
            ->when($q !== '', fn($query) => $query->where(
                fn($w) => $w->where('name', 'like', $like)->orWhere('category', 'like', $like)
            ))
            ->when($rel === 'none', fn($query) => $query->whereNull('relationship_type'))
            ->when(array_key_exists($rel, Brand::RELATIONSHIPS), fn($query) => $query->where('relationship_type', $rel))
            ->when($status === 'active', fn($query) => $query->where('is_active', true))
            ->when($status === 'hidden', fn($query) => $query->where('is_active', false))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.brands.index', [
            'brands' => $brands,
            'q' => $q,
            'rel' => $rel,
            'status' => $status,
            'relationships' => Brand::RELATIONSHIPS,
            'total' => Brand::count(),
        ]);
    }

    public function create(): View
    {
        $brand = new Brand([
            'sort_order' => (int) Brand::max('sort_order') + 1,
            'is_active' => false,
            'is_featured' => false,
        ]);

        return view('admin.brands.form', [
            'brand' => $brand,
            'relationships' => Brand::RELATIONSHIPS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?? null, $data['name']);

        $logo = null;
        if ($request->hasFile('logo')) {
            try {
                $logo = ImageStore::upload($request->file('logo'), 'brands', Str::limit($data['name'] . ' logo', 200, ''))->path;
            } catch (RuntimeException $e) {
                return back()->withInput()->withErrors(['logo' => $e->getMessage()]);
            }
        }

        unset($data['logo']);
        $brand = Brand::create($data + ['logo' => $logo]);

        Cache::forget('sitemap.xml');
        Activity::log('brand_created', "Created brand {$brand->name}", $brand);

        return redirect()->route('admin.brands.edit', $brand)
            ->with('success', 'Brand created. You can now add gallery images below.');
    }

    public function edit(Brand $brand): View
    {
        $brand->load(['media' => fn($q) => $q->where('collection', 'gallery')->orderBy('id')]);

        return view('admin.brands.form', [
            'brand' => $brand,
            'relationships' => Brand::RELATIONSHIPS,
        ]);
    }

    public function update(Request $request, Brand $brand): RedirectResponse
    {
        $data = $this->validated($request, $brand);

        // A blank slug keeps the current one, so the public URL never changes by accident.
        $data['slug'] = $data['slug'] ?? $brand->slug;

        $newLogo = null;
        if ($request->hasFile('logo')) {
            try {
                $newLogo = ImageStore::upload($request->file('logo'), 'brands', Str::limit($data['name'] . ' logo', 200, ''))->path;
            } catch (RuntimeException $e) {
                return back()->withInput()->withErrors(['logo' => $e->getMessage()]);
            }
        }

        unset($data['logo']);
        $brand->fill($data);

        if ($newLogo) {
            $brand->logo = $newLogo; // the old logo stays in the Media Library and can be deleted there
        } elseif ($request->boolean('remove_logo')) {
            $brand->logo = null;
        }

        $brand->save();

        Cache::forget('sitemap.xml');
        Activity::log('brand_updated', "Updated brand {$brand->name}", $brand);

        return redirect()->route('admin.brands.edit', $brand)->with('success', 'Brand saved.');
    }

    public function destroy(Request $request, Brand $brand): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['super_admin', 'admin'], true), 403);

        $name = $brand->name;
        $gallery = $brand->media()->where('collection', 'gallery')->get();

        $brand->delete(); // projects and events are kept; they are only unlinked from this brand

        foreach ($gallery as $image) {
            $image->delete(); // also removes the file from disk
        }

        Cache::forget('sitemap.xml');
        Activity::log('brand_deleted', "Deleted brand {$name}");

        return redirect()->route('admin.brands.index')->with('success', 'Brand deleted.');
    }

    public function galleryStore(Request $request, Brand $brand): RedirectResponse
    {
        $request->validate([
            'files' => ['required', 'array', 'max:10'],
            'files.*' => ['file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'alt_text' => ['nullable', 'string', 'max:200'],
        ], [
            'files.required' => 'Please choose at least one image. (If you did, it may be larger than the server upload limit.)',
            'files.max' => 'You can upload up to 10 images at a time.',
            'files.*.mimes' => 'Each file must be a JPG, PNG or WebP image.',
            'files.*.max' => 'Each image must be 5 MB or smaller.',
            'files.*.uploaded' => 'An image could not be uploaded. It may be larger than the server limit.',
        ]);

        $existing = Media::where('model_type', Brand::class)
            ->where('model_id', $brand->id)
            ->where('collection', 'gallery')
            ->count();

        $files = $request->file('files');

        if ($existing + count($files) > self::MAX_GALLERY) {
            return redirect(route('admin.brands.edit', $brand) . '#gallery')
                ->with('error', 'A brand can have at most ' . self::MAX_GALLERY . ' gallery images.');
        }

        $alt = filled($request->input('alt_text')) ? trim((string) $request->input('alt_text')) : $brand->name;

        $done = 0;
        $failed = [];

        foreach ($files as $file) {
            try {
                ImageStore::upload($file, 'brands', $alt, 'gallery', $brand);
                $done++;
            } catch (RuntimeException $e) {
                $failed[] = $file->getClientOriginalName() . ': ' . $e->getMessage();
            }
        }

        if ($done > 0) {
            Activity::log('brand_gallery_added', "Added {$done} gallery image(s) to {$brand->name}", $brand);
        }

        $redirect = redirect(route('admin.brands.edit', $brand) . '#gallery');

        if ($done > 0) {
            $redirect->with('success', $done . ($done === 1 ? ' image added.' : ' images added.'));
        }
        if ($failed) {
            $redirect->with('error', implode(' | ', $failed));
        }

        return $redirect;
    }

    public function galleryDestroy(Brand $brand, Media $media): RedirectResponse
    {
        // The image must really be a gallery image of THIS brand.
        abort_unless(
            $media->model_type === Brand::class
                && (int) $media->model_id === $brand->id
                && $media->collection === 'gallery',
            404
        );

        if ($usedIn = MediaUsage::find($media->path)) {
            return redirect(route('admin.brands.edit', $brand) . '#gallery')
                ->with('error', 'This image is used inside page content and was not deleted. Used in: ' . implode(', ', array_slice($usedIn, 0, 5)));
        }

        $media->delete(); // also removes the file from disk

        Activity::log('brand_gallery_removed', "Removed a gallery image from {$brand->name}", $brand);

        return redirect(route('admin.brands.edit', $brand) . '#gallery')->with('success', 'Image removed.');
    }

    private function validated(Request $request, ?Brand $brand = null): array
    {
        $active = $request->boolean('is_active');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:150', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('brands', 'slug')->ignore($brand?->id)],
            'category' => ['nullable', 'string', 'max:100'],
            'relationship_type' => [Rule::requiredIf($active), 'nullable', Rule::in(array_keys(Brand::RELATIONSHIPS))],
            'short_description' => ['nullable', 'string', 'max:300'],
            'description' => ['nullable', 'string', 'max:20000'],
            'website_url' => ['nullable', 'url:http,https', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'logo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'slug.regex' => 'The URL name may only contain lowercase letters, numbers and single hyphens (for example: patna-kart).',
            'slug.unique' => 'Another brand already uses this URL name.',
            'relationship_type.required' => 'Choose the relationship with Intenext before making the brand active.',
            'relationship_type.in' => 'Please choose one of the listed relationship types.',
            'website_url.url' => 'Enter a full website address starting with http:// or https://.',
            'logo.mimes' => 'The logo must be a JPG, PNG or WebP image.',
            'logo.max' => 'The logo must be 5 MB or smaller.',
            'logo.uploaded' => 'The logo could not be uploaded. It may be larger than the server limit.',
        ]);

        $data['is_active'] = $active;
        $data['is_featured'] = $request->boolean('is_featured');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }

    private function uniqueSlug(?string $slug, string $name): string
    {
        $base = Str::slug($slug ?: $name) ?: 'brand';
        $candidate = $base;
        $i = 2;

        while (Brand::where('slug', $candidate)->exists()) {
            $candidate = $base . '-' . $i++;
        }

        return $candidate;
    }
}
