<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Contracts\View\View;

class TestimonialController extends Controller
{
    public function __invoke(): View
    {
        return view('testimonials', [
            // approved() guarantees pending/rejected ones never appear.
            'testimonials' => Testimonial::approved()->get(),
        ]);
    }
}