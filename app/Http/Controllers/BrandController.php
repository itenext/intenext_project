<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    /** A brand is public only if it is active AND its relationship type has been set. */
    private function visible()
    {
        return Brand::where('is_active', true)->whereNotNull('relationship_type');
    }

    public function index(Request $request): View
    {
        $available = $this->visible()->distinct()->pluck('relationship_type')->all();

        // Only relationship types that really exist are offered as filters.
        $types = array_intersect_key(Brand::RELATIONSHIPS, array_flip($available));

        $selected = array_key_exists((string) $request->query('type'), $types)
            ? $request->query('type')
            : null;

        $brands = $this->visible()
            ->when($selected, fn($q) => $q->where('relationship_type', $selected))
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->get();

        return view('brands.index', compact('brands', 'types', 'selected'));
    }

    public function show(string $slug): View
    {
        $brand = $this->visible()
            ->where('slug', $slug)
            ->with(['media' => fn($q) => $q->where('collection', 'gallery')->orderBy('id')])
            ->firstOrFail();

        $events = $brand->events()->where('is_active', true)->orderByDesc('start_date')->limit(3)->get();
        $projects = $brand->projects()->where('is_active', true)->orderBy('sort_order')->limit(3)->get();

        return view('brands.show', compact('brand', 'events', 'projects'));
    }
}
