<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\ServiceCategory;
use Illuminate\Contracts\View\View;

class LandingPageController extends Controller
{
    public function __invoke(string $slug): View
    {
        $page = Page::active()
            ->where('type', 'landing')
            ->where('slug', $slug)
            ->firstOrFail();

        // A landing page without any content does not exist publicly.
        abort_if(blank($page->content), 404);

        return view('landing.show', [
            'page' => $page,
            'serviceCategories' => ServiceCategory::active()->get(),
        ]);
    }
}
