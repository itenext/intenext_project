<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\StoresImage;
use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Testimonial;
use App\Support\Activity;
use App\Support\Nav;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use RuntimeException;

class TestimonialController extends Controller
{
    use StoresImage;

    public function index(Request $request): View
    {
        $q = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $status = is_string($request->query('status')) ? $request->query('status') : '';
        $like = '%' . addcslashes($q, '%_\\') . '%';

        $testimonials = Testimonial::query()
            ->with('client')
            ->when($q !== '', fn($query) => $query->where(
                fn($w) => $w->where('author_name', 'like', $like)
                    ->orWhere('company', 'like', $like)
                    ->orWhere('content', 'like', $like)
            ))
            ->when(array_key_exists($status, Testimonial::STATUSES), fn($query) => $query->where('status', $status))
            ->orderByRaw("FIELD(status, 'pending', 'approved', 'rejected')")
            ->orderBy('sort_order')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.testimonials.index', [
            'testimonials' => $testimonials,
            'q' => $q,
            'status' => $status,
            'counts' => Testimonial::query()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status'),
            'allCount' => Testimonial::count(),
        ]);
    }

    public function create(): View
    {
        $testimonial = new Testimonial([
            'status' => 'pending',
            'rating' => 5,
            'sort_order' => (int) Testimonial::max('sort_order') + 1,
        ]);

        return view('admin.testimonials.form', ['testimonial' => $testimonial, 'clients' => Client::orderBy('name')->get(['id', 'name'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        try {
            $photo = $this->storeImage($request, 'photo', 'testimonials', $data['author_name']);
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['photo' => $e->getMessage()]);
        }

        unset($data['photo']);
        $testimonial = Testimonial::create($data + ['photo' => $photo]);

        Nav::flush();
        Activity::log('testimonial_created', "Added testimonial by {$testimonial->author_name} ({$testimonial->status})", $testimonial);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial saved.');
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.form', ['testimonial' => $testimonial, 'clients' => Client::orderBy('name')->get(['id', 'name'])]);
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $data = $this->validated($request);

        try {
            $newPhoto = $this->storeImage($request, 'photo', 'testimonials', $data['author_name']);
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['photo' => $e->getMessage()]);
        }

        unset($data['photo']);
        $testimonial->fill($data);

        if ($newPhoto) {
            $testimonial->photo = $newPhoto;
        } elseif ($request->boolean('remove_photo')) {
            $testimonial->photo = null;
        }

        $testimonial->save();

        Nav::flush();
        Activity::log('testimonial_updated', "Updated testimonial by {$testimonial->author_name} ({$testimonial->status})", $testimonial);

        return redirect()->route('admin.testimonials.edit', $testimonial)->with('success', 'Testimonial saved.');
    }

    /** Quick approve / reject / set back to pending from the list. */
    public function status(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Testimonial::STATUSES))],
        ]);

        $testimonial->update(['status' => $data['status']]);

        Nav::flush();
        Activity::log('testimonial_status', "Testimonial by {$testimonial->author_name} set to {$data['status']}", $testimonial);

        return back()->with('success', 'Testimonial marked as ' . strtolower(Testimonial::STATUSES[$data['status']]) . '.');
    }

    public function destroy(Request $request, Testimonial $testimonial): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['super_admin', 'admin'], true), 403);

        $name = $testimonial->author_name;
        $testimonial->delete();

        Nav::flush();
        Activity::log('testimonial_deleted', "Deleted testimonial by {$name}");

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'author_name' => ['required', 'string', 'max:120'],
            'designation' => ['nullable', 'string', 'max:120'],
            'company' => ['nullable', 'string', 'max:150'],
            'client_id' => ['nullable', Rule::exists('clients', 'id')],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'content' => ['required', 'string', 'min:10', 'max:1500'],
            'status' => ['required', Rule::in(array_keys(Testimonial::STATUSES))],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'content.min' => 'The testimonial text must be at least 10 characters.',
            'rating.between' => 'The rating must be between 1 and 5.',
            'client_id.exists' => 'Please choose a valid client.',
            'photo.mimes' => 'The photo must be a JPG, PNG or WebP image.',
            'photo.max' => 'The photo must be 5 MB or smaller.',
            'photo.uploaded' => 'The photo could not be uploaded. It may be larger than the server limit.',
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['client_id'] = $data['client_id'] ?? null;
        $data['rating'] = $data['rating'] ?? null;

        return $data;
    }
}
