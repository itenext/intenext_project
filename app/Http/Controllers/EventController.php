<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Contracts\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        return view('events.index', [
            'upcoming' => Event::upcoming()->with('brand')->get(),
            'past' => Event::past()->with('brand')->limit(12)->get(),
        ]);
    }

    public function show(string $slug): View
    {
        $event = Event::active()->where('slug', $slug)->with('brand')->firstOrFail();

        return view('events.show', compact('event'));
    }
}
