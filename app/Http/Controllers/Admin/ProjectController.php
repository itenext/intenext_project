<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\StoresImage;
use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Client;
use App\Models\Industry;
use App\Models\Media;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Support\Activity;
use App\Support\ImageStore;
use App\Support\MediaUsage;
use App\Support\Nav;
use App\Support\Slug;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class ProjectController extends Controller
{
    use StoresImage;

    private const MAX_GALLERY = 20;

    private const MAX_TECH = 15;

    public function index(Request $request): View
    {
        $q = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $cat = is_string($request->query('category')) ? $request->query('category') : '';
        $status = is_string($request->query('status')) ? $request->query('status') : '';
        $like = '%' . addcslashes($q, '%_\\') . '%';

        $projects = Project::query()
            ->with(['category', 'client'])
            ->when($q !== '', fn($query) => $query->where('title', 'like', $like))
            ->when(ctype_digit($cat), fn($query) => $query->where('project_category_id', (int) $cat))
            ->when($status === 'active', fn($query) => $query->where('is_active', true))
            ->when($status === 'hidden', fn($query) => $query->where('is_active', false))
            ->when($status === 'featured', fn($query) => $query->where('is_featured', true))
            ->orderBy('sort_order')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.portfolio.index', [
            'projects' => $projects,
            'categories' => ProjectCategory::orderBy('sort_order')->get(['id', 'name']),
            'q' => $q,
            'cat' => $cat,
            'status' => $status,
            'total' => Project::count(),
        ]);
    }

    public function create(): View
    {
        $project = new Project([
            'sort_order' => (int) Project::max('sort_order') + 1,
            'is_active' => false,
            'is_featured' => false,
            'show_client_name' => false,
        ]);

        return view('admin.portfolio.form', $this->formData($project));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $data['slug'] ?? Slug::unique(Project::class, null, $data['title'], null, 'project');

        try {
            $thumbnail = $this->storeImage($request, 'thumbnail', 'projects', $data['title']);
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['thumbnail' => $e->getMessage()]);
        }

        unset($data['thumbnail']);
        $project = Project::create($data + ['thumbnail' => $thumbnail]);

        Nav::flush();
        Activity::log('project_created', "Created project {$project->title}", $project);

        return redirect()->route('admin.portfolio.edit', $project)
            ->with('success', 'Project created. You can now add gallery images below.');
    }

    public function edit(Project $project): View
    {
        $project->load(['media' => fn($q) => $q->where('collection', 'gallery')->orderBy('id')]);

        return view('admin.portfolio.form', $this->formData($project));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $data = $this->validated($request, $project);

        // A blank URL name keeps the current one, so the public address never changes by accident.
        $data['slug'] = $data['slug'] ?? $project->slug;

        try {
            $newThumb = $this->storeImage($request, 'thumbnail', 'projects', $data['title']);
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['thumbnail' => $e->getMessage()]);
        }

        unset($data['thumbnail']);
        $project->fill($data);

        if ($newThumb) {
            $project->thumbnail = $newThumb; // the old file stays in the Media Library
        } elseif ($request->boolean('remove_thumbnail')) {
            $project->thumbnail = null;
        }

        $project->save();

        Nav::flush();
        Activity::log('project_updated', "Updated project {$project->title}", $project);

        return redirect()->route('admin.portfolio.edit', $project)->with('success', 'Project saved.');
    }

    public function destroy(Request $request, Project $project): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['super_admin', 'admin'], true), 403);

        $title = $project->title;
        $gallery = $project->media()->where('collection', 'gallery')->get();

        $project->delete();

        foreach ($gallery as $image) {
            $image->delete(); // also removes the file from disk
        }

        Nav::flush();
        Activity::log('project_deleted', "Deleted project {$title}");

        return redirect()->route('admin.portfolio.index')->with('success', 'Project deleted.');
    }

    public function galleryStore(Request $request, Project $project): RedirectResponse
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

        $existing = Media::where('model_type', Project::class)
            ->where('model_id', $project->id)
            ->where('collection', 'gallery')
            ->count();

        $files = $request->file('files');

        if ($existing + count($files) > self::MAX_GALLERY) {
            return redirect(route('admin.portfolio.edit', $project) . '#gallery')
                ->with('error', 'A project can have at most ' . self::MAX_GALLERY . ' gallery images.');
        }

        $alt = filled($request->input('alt_text')) ? trim((string) $request->input('alt_text')) : $project->title;

        $done = 0;
        $failed = [];

        foreach ($files as $file) {
            try {
                ImageStore::upload($file, 'projects', $alt, 'gallery', $project);
                $done++;
            } catch (RuntimeException $e) {
                $failed[] = $file->getClientOriginalName() . ': ' . $e->getMessage();
            }
        }

        if ($done > 0) {
            Activity::log('project_gallery_added', "Added {$done} gallery image(s) to {$project->title}", $project);
        }

        $redirect = redirect(route('admin.portfolio.edit', $project) . '#gallery');

        if ($done > 0) {
            $redirect->with('success', $done . ($done === 1 ? ' image added.' : ' images added.'));
        }
        if ($failed) {
            $redirect->with('error', implode(' | ', $failed));
        }

        return $redirect;
    }

    public function galleryDestroy(Project $project, Media $media): RedirectResponse
    {
        // The image must really be a gallery image of THIS project.
        abort_unless(
            $media->model_type === Project::class
                && (int) $media->model_id === $project->id
                && $media->collection === 'gallery',
            404
        );

        if ($usedIn = MediaUsage::find($media->path)) {
            return redirect(route('admin.portfolio.edit', $project) . '#gallery')
                ->with('error', 'This image is used inside page content and was not deleted. Used in: ' . implode(', ', array_slice($usedIn, 0, 5)));
        }

        $media->delete(); // also removes the file from disk

        Activity::log('project_gallery_removed', "Removed a gallery image from {$project->title}", $project);

        return redirect(route('admin.portfolio.edit', $project) . '#gallery')->with('success', 'Image removed.');
    }

    private function formData(Project $project): array
    {
        return [
            'project' => $project,
            'categories' => ProjectCategory::orderBy('sort_order')->get(['id', 'name']),
            'industries' => Industry::orderBy('name')->get(['id', 'name']),
            'clients' => Client::orderBy('name')->get(['id', 'name']),
            'brands' => Brand::orderBy('name')->get(['id', 'name']),
        ];
    }

    /** Technologies: one per line or separated by commas. Blanks and duplicates are dropped. */
    private function parseTechnologies(?string $text): ?array
    {
        $items = collect(preg_split('/[\r\n,]+/u', (string) $text) ?: [])
            ->map(fn($item) => trim($item))
            ->filter()
            ->unique()
            ->values();

        if ($items->count() > self::MAX_TECH) {
            throw ValidationException::withMessages(['technologies' => 'Add at most ' . self::MAX_TECH . ' technologies.']);
        }

        if ($items->contains(fn($item) => mb_strlen($item) > 40)) {
            throw ValidationException::withMessages(['technologies' => 'Each technology name must be 40 characters or fewer.']);
        }

        return $items->isEmpty() ? null : $items->all();
    }

    private function validated(Request $request, ?Project $project = null): array
    {
        $data = $request->validate([
            'project_category_id' => ['required', Rule::exists('project_categories', 'id')],
            'industry_id' => ['nullable', Rule::exists('industries', 'id')],
            'client_id' => ['nullable', Rule::exists('clients', 'id')],
            'brand_id' => ['nullable', Rule::exists('brands', 'id')],
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:170', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('projects', 'slug')->ignore($project?->id)],
            'short_description' => ['nullable', 'string', 'max:300'],
            'description' => ['nullable', 'string', 'max:20000'],
            'case_study' => ['nullable', 'string', 'max:30000'],
            'results' => ['nullable', 'string', 'max:5000'],
            'technologies' => ['nullable', 'string', 'max:1000'],
            'project_url' => ['nullable', 'url:http,https', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'thumbnail' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'project_category_id.required' => 'Please choose a category.',
            'project_category_id.exists' => 'Please choose a valid category.',
            'slug.regex' => 'The URL name may only contain lowercase letters, numbers and single hyphens.',
            'slug.unique' => 'Another project already uses this URL name.',
            'project_url.url' => 'Enter a full address starting with http:// or https://.',
            'thumbnail.mimes' => 'The thumbnail must be a JPG, PNG or WebP image.',
            'thumbnail.max' => 'The thumbnail must be 5 MB or smaller.',
            'thumbnail.uploaded' => 'The thumbnail could not be uploaded. It may be larger than the server limit.',
        ]);

        $showClient = $request->boolean('show_client_name');

        if ($showClient && blank($data['client_id'] ?? null)) {
            throw ValidationException::withMessages([
                'client_id' => 'Choose a client first, or untick "Show the client name on the website".',
            ]);
        }

        $data['technologies'] = $this->parseTechnologies($data['technologies'] ?? null);
        $data['show_client_name'] = $showClient;
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        foreach (['industry_id', 'client_id', 'brand_id'] as $key) {
            $data[$key] = $data[$key] ?? null;
        }

        return $data;
    }
}
