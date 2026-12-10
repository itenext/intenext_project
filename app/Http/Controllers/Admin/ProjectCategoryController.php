<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProjectCategory;
use App\Support\Activity;
use App\Support\Nav;
use App\Support\Slug;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProjectCategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.portfolio.categories', [
            'categories' => ProjectCategory::withCount('projects')->orderBy('sort_order')->orderBy('name')->get(),
            'nextOrder' => (int) ProjectCategory::max('sort_order') + 1,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $data['slug'] ?? Slug::unique(ProjectCategory::class, null, $data['name'], null, 'category');

        $category = ProjectCategory::create($data);

        Nav::flush();
        Activity::log('project_category_created', "Created project category {$category->name}", $category);

        return back()->with('success', 'Category added.');
    }

    public function update(Request $request, ProjectCategory $category): RedirectResponse
    {
        $data = $this->validated($request, $category);

        // A blank URL name keeps the current one, so public filter links never change by accident.
        $data['slug'] = $data['slug'] ?? $category->slug;

        $category->update($data);

        Nav::flush();
        Activity::log('project_category_updated', "Updated project category {$category->name}", $category);

        return back()->with('success', 'Category saved.');
    }

    public function destroy(Request $request, ProjectCategory $category): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['super_admin', 'admin'], true), 403);

        $count = $category->projects()->count();

        if ($count > 0) {
            return back()->with('error', "This category still has {$count} project(s). Move or delete them first.");
        }

        $name = $category->name;
        $category->delete();

        Nav::flush();
        Activity::log('project_category_deleted', "Deleted project category {$name}");

        return back()->with('success', 'Category deleted.');
    }

    private function validated(Request $request, ?ProjectCategory $category = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('project_categories', 'slug')->ignore($category?->id)],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'slug.regex' => 'The URL name may only contain lowercase letters, numbers and single hyphens.',
            'slug.unique' => 'Another category already uses this URL name.',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
