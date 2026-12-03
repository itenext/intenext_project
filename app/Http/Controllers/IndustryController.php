<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Industry;
use App\Models\Project;
use App\Models\ServiceCategory;
use Illuminate\Contracts\View\View;

class IndustryController extends Controller
{
    public function index(): View
    {
        return view('industries.index', [
            'industries' => Industry::active()->get(),
        ]);
    }

    public function show(string $slug): View
    {
        $industry = Industry::active()->where('slug', $slug)->firstOrFail();

        return view('industries.show', [
            'industry' => $industry,
            'projects' => Project::active()->where('industry_id', $industry->id)->with('category')->limit(6)->get(),
            'clients' => Client::active()->where('industry_id', $industry->id)->limit(12)->get(),
            'serviceCategories' => ServiceCategory::active()->get(),
        ]);
    }
}
