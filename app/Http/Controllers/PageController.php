<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    private const TITLES = [
        'privacy-policy' => 'Privacy Policy',
        'terms-and-conditions' => 'Terms & Conditions',
    ];

    public function show(string $slug): View
    {
        abort_unless(isset(self::TITLES[$slug]), 404);

        return view('pages.show', [
            'page' => Page::active()->where('slug', $slug)->first(),
            'fallbackTitle' => self::TITLES[$slug],
        ]);
    }
}
