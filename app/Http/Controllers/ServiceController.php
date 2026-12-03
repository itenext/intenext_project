<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Contracts\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $categories = ServiceCategory::active()
            ->with(['services' => fn($q) => $q->where('is_active', true)->orderBy('sort_order')])
            ->get();

        return view('services.index', compact('categories'));
    }

    public function category(string $categorySlug): View
    {
        $category = ServiceCategory::active()
            ->where('slug', $categorySlug)
            ->with(['services' => fn($q) => $q->where('is_active', true)->orderBy('sort_order')])
            ->firstOrFail();

        return view('services.category', compact('category'));
    }

    public function show(string $categorySlug, string $serviceSlug): View
    {
        $category = ServiceCategory::active()->where('slug', $categorySlug)->firstOrFail();

        // The service must belong to this category, otherwise 404.
        $service = Service::active()
            ->where('service_category_id', $category->id)
            ->where('slug', $serviceSlug)
            ->firstOrFail();

        $siblings = Service::active()
            ->where('service_category_id', $category->id)
            ->where('id', '!=', $service->id)
            ->get();

        return view('services.show', compact('category', 'service', 'siblings'));
    }
}
