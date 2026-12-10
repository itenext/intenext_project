<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Support\Activity;
use App\Support\Nav;
use App\Support\Slug;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BlogCategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.blog-categories.index', [
            'categories' => BlogCategory::withCount('blogs')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $data['slug'] ?? Slug::unique(BlogCategory::class, null, $data['name'], null, 'category');

        $category = BlogCategory::create($data);

        Nav::flush();
        Activity::log('blog_category_created', "Created blog category {$category->name}", $category);

        return back()->with('success', 'Category added.');
    }

    public function update(Request $request, BlogCategory $category): RedirectResponse
    {
        $data = $this->validated($request, $category);

        // A blank URL name keeps the current one, so public filter links never change by accident.
        $data['slug'] = $data['slug'] ?? $category->slug;

        $category->update($data);

        Nav::flush();
        Activity::log('blog_category_updated', "Updated blog category {$category->name}", $category);

        return back()->with('success', 'Category saved.');
    }

    public function destroy(Request $request, BlogCategory $category): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['super_admin', 'admin'], true), 403);

        $count = $category->blogs()->count();

        if ($count > 0) {
            return back()->with('error', "This category still has {$count} post(s). Move or delete them first.");
        }

        $name = $category->name;
        $category->delete();

        Nav::flush();
        Activity::log('blog_category_deleted', "Deleted blog category {$name}");

        return back()->with('success', 'Category deleted.');
    }

    private function validated(Request $request, ?BlogCategory $category = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('blog_categories', 'slug')->ignore($category?->id)],
        ], [
            'slug.regex' => 'The URL name may only contain lowercase letters, numbers and single hyphens.',
            'slug.unique' => 'Another category already uses this URL name.',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
