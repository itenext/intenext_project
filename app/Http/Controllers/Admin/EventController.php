<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\StoresImage;
use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Event;
use App\Support\Activity;
use App\Support\Nav;
use App\Support\Slug;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use RuntimeException;

class EventController extends Controller
{
    use StoresImage;

    public function index(Request $request): View
    {
        $q = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $status = is_string($request->query('status')) ? $request->query('status') : '';
        $like = '%' . addcslashes($q, '%_\\') . '%';

        $events = Event::query()
            ->with('brand')
            ->when($q !== '', fn($query) => $query->where('title', 'like', $like))
            ->when($status === 'upcoming', fn($query) => $query->where('is_active', true)
                ->where(fn($w) => $w->whereNull('start_date')->orWhereRaw('COALESCE(end_date, start_date) >= ?', [now()])))
            ->when($status === 'past', fn($query) => $query->where('is_active', true)
                ->whereNotNull('start_date')->whereRaw('COALESCE(end_date, start_date) < ?', [now()]))
            ->when($status === 'hidden', fn($query) => $query->where('is_active', false))
            ->orderByRaw('start_date IS NULL DESC')
            ->orderByDesc('start_date')
            ->paginate(20)
            ->withQueryString();

        return view('admin.events.index', [
            'events' => $events,
            'q' => $q,
            'status' => $status,
            'total' => Event::count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.events.form', [
            'event' => new Event(['is_active' => false, 'is_featured' => false]),
            'brands' => Brand::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $data['slug'] ?? Slug::unique(Event::class, null, $data['title'], null, 'event');

        try {
            $image = $this->storeImage($request, 'image', 'events', $data['title']);
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['image' => $e->getMessage()]);
        }

        unset($data['image']);
        $event = Event::create($data + ['image' => $image]);

        Nav::flush();
        Activity::log('event_created', "Created event {$event->title}", $event);

        return redirect()->route('admin.events.edit', $event)->with('success', 'Event saved.');
    }

    public function edit(Event $event): View
    {
        return view('admin.events.form', [
            'event' => $event,
            'brands' => Brand::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $data = $this->validated($request, $event);

        // A blank URL name keeps the current one, so the public address never changes by accident.
        $data['slug'] = $data['slug'] ?? $event->slug;

        try {
            $newImage = $this->storeImage($request, 'image', 'events', $data['title']);
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['image' => $e->getMessage()]);
        }

        unset($data['image']);
        $event->fill($data);

        if ($newImage) {
            $event->image = $newImage; // the old file stays in the Media Library
        } elseif ($request->boolean('remove_image')) {
            $event->image = null;
        }

        $event->save();

        Nav::flush();
        Activity::log('event_updated', "Updated event {$event->title}", $event);

        return redirect()->route('admin.events.edit', $event)->with('success', 'Event saved.');
    }

    public function destroy(Request $request, Event $event): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['super_admin', 'admin'], true), 403);

        $title = $event->title;
        $event->delete(); // the image stays in the Media Library

        Nav::flush();
        Activity::log('event_deleted', "Deleted event {$title}");

        return redirect()->route('admin.events.index')->with('success', 'Event deleted.');
    }

    private function validated(Request $request, ?Event $event = null): array
    {
        $data = $request->validate([
            'brand_id' => ['nullable', Rule::exists('brands', 'id')],
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('events', 'slug')->ignore($event?->id)],
            'description' => ['nullable', 'string', 'max:20000'],
            'venue' => ['nullable', 'string', 'max:200'],
            'start_date' => ['nullable', 'date', 'required_with:end_date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'registration_url' => ['nullable', 'url:http,https', 'max:255'],
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'brand_id.exists' => 'Please choose a valid brand.',
            'slug.regex' => 'The URL name may only contain lowercase letters, numbers and single hyphens.',
            'slug.unique' => 'Another event already uses this URL name.',
            'start_date.required_with' => 'Enter a start date, or clear the end date.',
            'end_date.after_or_equal' => 'The end must be at or after the start.',
            'registration_url.url' => 'Enter a full address starting with http:// or https://.',
            'image.mimes' => 'The image must be a JPG, PNG or WebP file.',
            'image.max' => 'The image must be 5 MB or smaller.',
            'image.uploaded' => 'The image could not be uploaded. It may be larger than the server limit.',
        ]);

        $data['start_date'] = filled($data['start_date'] ?? null) ? Carbon::parse($data['start_date']) : null;
        $data['end_date'] = filled($data['end_date'] ?? null) ? Carbon::parse($data['end_date']) : null;
        $data['brand_id'] = $data['brand_id'] ?? null;
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');

        return $data;
    }
}
