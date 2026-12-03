<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index(Request $request): View
    {
        // Only categories that actually have active projects are offered as filters.
        $categories = ProjectCategory::active()
            ->whereHas('projects', fn($q) => $q->where('is_active', true))
            ->get();

        $selected = $categories->firstWhere('slug', $request->query('category'))?->slug;

        $projects = Project::active()
            ->with(['category', 'industry'])
            ->when($selected, fn($q) => $q->whereHas('category', fn($c) => $c->where('slug', $selected)))
            ->paginate(9)
            ->withQueryString();

        return view('portfolio.index', compact('categories', 'projects', 'selected'));
    }

    public function show(string $slug): View
    {
        $project = Project::active()
            ->where('slug', $slug)
            ->with([
                'category',
                'industry',
                'client',
                'brand',
                'media' => fn($q) => $q->where('collection', 'gallery')->orderBy('id'),
            ])
            ->firstOrFail();

        $related = Project::active()
            ->where('project_category_id', $project->project_category_id)
            ->where('id', '!=', $project->id)
            ->limit(3)
            ->get();

        return view('portfolio.show', compact('project', 'related'));
    }
}
