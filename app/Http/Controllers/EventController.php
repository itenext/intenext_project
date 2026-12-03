<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Contracts\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $upcoming = Event::upcoming()->with('brand')->get();

        $past = Event::active()
            ->whereNotNull('start_date')
            ->where('start_date', '<', now())
            ->with('brand')
            ->orderByDesc('start_date')
            ->limit(12)
            ->get();

        return view('events.index', compact('upcoming', 'past'));
    }

    public function show(string $slug): View
    {
        $event = Event::active()->where('slug', $slug)->with('brand')->firstOrFail();

        return view('events.show', compact('event'));
    }
}
