<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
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
use Illuminate\Validation\ValidationException;
use RuntimeException;

class ServiceController extends Controller
{
    private const MAX_FEATURES = 20;

    public function index(Request $request): View
    {
        $q = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $cat = is_string($request->query('category')) ? $request->query('category') : '';
        $status = is_string($request->query('status')) ? $request->query('status') : '';
        $like = '%' . addcslashes($q, '%_\\') . '%';

        $services = Service::query()
            ->with('category')
            ->when($q !== '', fn($query) => $query->where('name', 'like', $like))
            ->when(ctype_digit($cat), fn($query) => $query->where('service_category_id', (int) $cat))
            ->when($status === 'active', fn($query) => $query->where('is_active', true))
            ->when($status === 'hidden', fn($query) => $query->where('is_active', false))
            ->when($status === 'empty', fn($query) => $query
                ->where(fn($w) => $w->whereNull('description')->orWhere('description', ''))
                ->whereNull('features'))
            ->orderBy('service_category_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        return view('admin.services.index', [
            'services' => $services,
            'categories' => ServiceCategory::orderBy('sort_order')->get(['id', 'name']),
            'q' => $q,
            'cat' => $cat,
            'status' => $status,
            'total' => Service::count(),
        ]);
    }

    public function create(Request $request): View
    {
        $categoryId = ctype_digit((string) $request->query('category')) ? (int) $request->query('category') : null;

        $service = new Service([
            'service_category_id' => $categoryId,
            'sort_order' => (int) Service::max('sort_order') + 1,
            'is_active' => true,
        ]);

        return view('admin.services.form', $this->formData($service));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $data['slug'] ?? Slug::unique(Service::class, null, $data['name'], null, 'service');

        try {
            $image = $this->storeImage($request, $data['name']);
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['image' => $e->getMessage()]);
        }

        unset($data['image']);
        $service = Service::create($data + ['image' => $image]);

        Nav::flush();
        Activity::log('service_created', "Created service {$service->name}", $service);

        return redirect()->route('admin.services.edit', $service)->with('success', 'Service created.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.form', $this->formData($service));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $data = $this->validated($request, $service);

        // A blank URL name keeps the current one, so the public address never changes by accident.
        $data['slug'] = $data['slug'] ?? $service->slug;

        try {
            $newImage = $this->storeImage($request, $data['name']);
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['image' => $e->getMessage()]);
        }

        unset($data['image']);
        $service->fill($data);

        if ($newImage) {
            $service->image = $newImage; // the old file stays in the Media Library
        } elseif ($request->boolean('remove_image')) {
            $service->image = null;
        }

        $service->save();

        Nav::flush();
        Activity::log('service_updated', "Updated service {$service->name}", $service);

        return redirect()->route('admin.services.edit', $service)->with('success', 'Service saved.');
    }

    public function destroy(Request $request, Service $service): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['super_admin', 'admin'], true), 403);

        $name = $service->name;
        $service->delete(); // enquiries about this service are kept; they just lose the service link

        Nav::flush();
        Activity::log('service_deleted', "Deleted service {$name}");

        return redirect()->route('admin.services.index')->with('success', 'Service deleted.');
    }

    private function formData(Service $service): array
    {
        return [
            'service' => $service,
            'categories' => ServiceCategory::orderBy('sort_order')->get(['id', 'name', 'slug']),
            'icons' => Icons::CHOICES,
        ];
    }

    private function storeImage(Request $request, string $name): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        return ImageStore::upload($request->file('image'), 'services', Str::limit($name, 200, ''))->path;
    }

    /** One feature per line; blank lines and duplicates are dropped. */
    private function parseFeatures(?string $text): ?array
    {
        $lines = collect(preg_split('/\R/u', (string) $text) ?: [])
            ->map(fn($line) => trim($line))
            ->filter()
            ->unique()
            ->values();

        if ($lines->count() > self::MAX_FEATURES) {
            throw ValidationException::withMessages(['features' => 'Add at most ' . self::MAX_FEATURES . ' features.']);
        }

        if ($lines->contains(fn($line) => mb_strlen($line) > 120)) {
            throw ValidationException::withMessages(['features' => 'Each feature must be 120 characters or fewer.']);
        }

        return $lines->isEmpty() ? null : $lines->all();
    }

    private function validated(Request $request, ?Service $service = null): array
    {
        $data = $request->validate([
            'service_category_id' => ['required', Rule::exists('service_categories', 'id')],
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:150', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('services', 'slug')->ignore($service?->id)],
            'icon' => ['nullable', Rule::in(Icons::keys())],
            'short_description' => ['nullable', 'string', 'max:300'],
            'description' => ['nullable', 'string', 'max:20000'],
            'features' => ['nullable', 'string', 'max:4000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'service_category_id.required' => 'Please choose a category.',
            'service_category_id.exists' => 'Please choose a valid category.',
            'slug.regex' => 'The URL name may only contain lowercase letters, numbers and single hyphens.',
            'slug.unique' => 'Another service already uses this URL name.',
            'icon.in' => 'Please choose an icon from the list.',
            'image.mimes' => 'The image must be a JPG, PNG or WebP file.',
            'image.max' => 'The image must be 5 MB or smaller.',
            'image.uploaded' => 'The image could not be uploaded. It may be larger than the server limit.',
        ]);

        $data['features'] = $this->parseFeatures($data['features'] ?? null);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
