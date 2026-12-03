<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        // Only categories that really have published posts are offered as filters.
        $categories = BlogCategory::active()
            ->whereHas('blogs', function ($q) {
                $q->where('status', 'published')
                    ->whereNotNull('published_at')
                    ->where('published_at', '<=', now());
            })
            ->get();

        $selected = $categories->firstWhere('slug', $request->query('category'))?->slug;

        $blogs = Blog::published()
            ->with(['category', 'author'])
            ->when($selected, fn($q) => $q->whereHas('category', fn($c) => $c->where('slug', $selected)))
            ->paginate(9)
            ->withQueryString();

        return view('blog.index', compact('categories', 'blogs', 'selected'));
    }

    public function show(string $slug): View
    {
        $blog = Blog::published()
            ->where('slug', $slug)
            ->with(['category', 'author'])
            ->firstOrFail();

        $related = Blog::published()
            ->where('blog_category_id', $blog->blog_category_id)
            ->where('id', '!=', $blog->id)
            ->limit(3)
            ->get();

        return view('blog.show', compact('blog', 'related'));
    }
}
