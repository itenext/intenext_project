<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\StoresImage;
use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\User;
use App\Support\Activity;
use App\Support\Nav;
use App\Support\Slug;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class BlogController extends Controller
{
    use StoresImage;

    private const WRITER_ROLES = ['super_admin', 'admin', 'editor'];

    /** A post needs at least this much text before it can be published. */
    private const MIN_PUBLISH_CHARS = 200;

    public function index(Request $request): View
    {
        $q = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $cat = is_string($request->query('category')) ? $request->query('category') : '';
        $status = is_string($request->query('status')) ? $request->query('status') : '';
        $like = '%' . addcslashes($q, '%_\\') . '%';

        $blogs = Blog::query()
            ->with(['category', 'author'])
            ->when($q !== '', fn($query) => $query->where('title', 'like', $like))
            ->when(ctype_digit($cat), fn($query) => $query->where('blog_category_id', (int) $cat))
            ->when($status === 'draft', fn($query) => $query->where('status', 'draft'))
            ->when($status === 'scheduled', fn($query) => $query->where('status', 'published')->where('published_at', '>', now()))
            ->when($status === 'published', fn($query) => $query->where('status', 'published')
                ->where(fn($w) => $w->whereNull('published_at')->orWhere('published_at', '<=', now())))
            ->latest('updated_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.blogs.index', [
            'blogs' => $blogs,
            'categories' => BlogCategory::orderBy('name')->get(['id', 'name']),
            'q' => $q,
            'cat' => $cat,
            'status' => $status,
            'counts' => [
                'all' => Blog::count(),
                'draft' => Blog::where('status', 'draft')->count(),
                'scheduled' => Blog::where('status', 'published')->where('published_at', '>', now())->count(),
                'published' => Blog::where('status', 'published')
                    ->where(fn($w) => $w->whereNull('published_at')->orWhere('published_at', '<=', now()))
                    ->count(),
            ],
        ]);
    }

    public function create(Request $request): View
    {
        $blog = new Blog([
            'status' => 'draft',
            'author_id' => $request->user()->id,
        ]);

        return view('admin.blogs.form', $this->formData($blog));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $data['slug'] ?? Slug::unique(Blog::class, null, $data['title'], null, 'post');

        try {
            $image = $this->storeImage($request, 'featured_image', 'blog', $data['title']);
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['featured_image' => $e->getMessage()]);
        }

        unset($data['featured_image']);
        $blog = Blog::create($data + ['featured_image' => $image]);

        Nav::flush();
        Activity::log('blog_created', "Created blog post {$blog->title} ({$blog->status})", $blog);

        return redirect()->route('admin.blogs.edit', $blog)->with('success', 'Post saved.');
    }

    public function edit(Blog $blog): View
    {
        return view('admin.blogs.form', $this->formData($blog));
    }

    public function update(Request $request, Blog $blog): RedirectResponse
    {
        $data = $this->validated($request, $blog);

        // A blank URL name keeps the current one, so the public address never changes by accident.
        $data['slug'] = $data['slug'] ?? $blog->slug;

        try {
            $newImage = $this->storeImage($request, 'featured_image', 'blog', $data['title']);
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['featured_image' => $e->getMessage()]);
        }

        unset($data['featured_image']);
        $blog->fill($data);

        if ($newImage) {
            $blog->featured_image = $newImage; // the old file stays in the Media Library
        } elseif ($request->boolean('remove_featured_image')) {
            $blog->featured_image = null;
        }

        $blog->save();

        Nav::flush();
        Activity::log('blog_updated', "Updated blog post {$blog->title} ({$blog->status})", $blog);

        return redirect()->route('admin.blogs.edit', $blog)->with('success', 'Post saved.');
    }

    /** Shows the post exactly like the public page, even while it is still a draft. Admins only. */
    public function preview(Blog $blog): View
    {
        $blog->load(['category', 'author']);

        if (! $blog->published_at) {
            $blog->published_at = now(); // only in memory, nothing is saved
        }

        return view('blog.show', ['blog' => $blog, 'related' => collect()]);
    }

    public function destroy(Request $request, Blog $blog): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['super_admin', 'admin'], true), 403);

        $title = $blog->title;
        $blog->delete(); // the featured image stays in the Media Library

        Nav::flush();
        Activity::log('blog_deleted', "Deleted blog post {$title}");

        return redirect()->route('admin.blogs.index')->with('success', 'Post deleted.');
    }

    private function formData(Blog $blog): array
    {
        return [
            'blog' => $blog,
            'categories' => BlogCategory::orderBy('name')->get(['id', 'name', 'is_active']),
            'authors' => User::where('is_active', true)->whereIn('role', self::WRITER_ROLES)->orderBy('name')->get(['id', 'name']),
        ];
    }

    private function validated(Request $request, ?Blog $blog = null): array
    {
        $data = $request->validate([
            'blog_category_id' => ['required', Rule::exists('blog_categories', 'id')],
            'author_id' => ['nullable', Rule::exists('users', 'id')
                ->where(fn($q) => $q->where('is_active', true)->whereIn('role', self::WRITER_ROLES))],
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:190', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('blogs', 'slug')->ignore($blog?->id)],
            'excerpt' => ['nullable', 'string', 'max:400'],
            'content' => ['required', 'string', 'max:60000'],
            'status' => ['required', Rule::in(array_keys(Blog::STATUSES))],
            'published_at' => ['nullable', 'date'],
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'featured_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'blog_category_id.required' => 'Please choose a category.',
            'blog_category_id.exists' => 'Please choose a valid category.',
            'author_id.exists' => 'Please choose a valid author.',
            'slug.regex' => 'The URL name may only contain lowercase letters, numbers and single hyphens.',
            'slug.unique' => 'Another post already uses this URL name.',
            'content.required' => 'Please write the post content.',
            'published_at.date' => 'Enter a valid publish date and time.',
            'featured_image.mimes' => 'The image must be a JPG, PNG or WebP file.',
            'featured_image.max' => 'The image must be 5 MB or smaller.',
            'featured_image.uploaded' => 'The image could not be uploaded. It may be larger than the server limit.',
        ]);

        // The date typed in the form wins; otherwise the post keeps the date it already had.
        $publishedAt = filled($data['published_at'] ?? null)
            ? Carbon::parse($data['published_at'])
            : $blog?->published_at;

        if ($data['status'] === 'published') {
            if (mb_strlen(trim(strip_tags($data['content']))) < self::MIN_PUBLISH_CHARS) {
                throw ValidationException::withMessages([
                    'content' => 'A post needs at least ' . self::MIN_PUBLISH_CHARS . ' characters of content before it can be published. Save it as a draft for now.',
                ]);
            }

            $publishedAt ??= now();
        }

        $data['published_at'] = $publishedAt;
        $data['author_id'] = $data['author_id'] ?? $blog?->author_id ?? $request->user()->id;

        return $data;
    }
}
