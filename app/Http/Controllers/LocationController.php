<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\ServiceCategory;
use Illuminate\Contracts\View\View;

class LocationController extends Controller
{
    public function index(): View
    {
        $locations = Location::published()->get()->filter(fn($l) => filled($l->content));

        return view('locations.index', compact('locations'));
    }

    public function show(string $slug): View
    {
        $location = Location::published()->where('slug', $slug)->firstOrFail();

        abort_if(blank($location->content), 404);

        return view('locations.show', [
            'location' => $location,
            'serviceCategories' => ServiceCategory::active()->get(),
        ]);
    }
}
