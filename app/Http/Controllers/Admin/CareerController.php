<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Career;
use App\Support\Activity;
use App\Support\Nav;
use App\Support\Slug;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CareerController extends Controller
{
    public const TYPES = ['Full-time', 'Part-time', 'Contract', 'Internship', 'Freelance'];

    public function index(Request $request): View
    {
        $q = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $status = is_string($request->query('status')) ? $request->query('status') : '';
        $like = '%' . addcslashes($q, '%_\\') . '%';
        $today = today();

        $careers = Career::query()
            ->withCount([
                'applications',
                'applications as new_applications_count' => fn($a) => $a->where('status', 'new'),
            ])
            ->when($q !== '', fn($query) => $query->where(
                fn($w) => $w->where('title', 'like', $like)->orWhere('department', 'like', $like)
            ))
            ->when($status === 'live', fn($query) => $query->where('is_active', true)
                ->where(fn($w) => $w->whereNull('closing_date')->orWhere('closing_date', '>=', $today)))
            ->when($status === 'closed', fn($query) => $query->where('is_active', true)
                ->whereNotNull('closing_date')->where('closing_date', '<', $today))
            ->when($status === 'hidden', fn($query) => $query->where('is_active', false))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.careers.index', [
            'careers' => $careers,
            'q' => $q,
            'status' => $status,
            'total' => Career::count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.careers.form', [
            'career' => new Career(['is_active' => true, 'location' => 'Patna']),
            'types' => self::TYPES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $data['slug'] ?? Slug::unique(Career::class, null, $data['title'], null, 'job');

        $career = Career::create($data);

        Nav::flush();
        Activity::log('career_created', "Created job post {$career->title}", $career);

        return redirect()->route('admin.careers.edit', $career)->with('success', 'Job saved.');
    }

    public function edit(Career $career): View
    {
        return view('admin.careers.form', [
            'career' => $career,
            'types' => self::TYPES,
            'applicationCount' => $career->applications()->count(),
        ]);
    }

    public function update(Request $request, Career $career): RedirectResponse
    {
        $data = $this->validated($request, $career);

        // A blank URL name keeps the current one, so the public address never changes by accident.
        $data['slug'] = $data['slug'] ?? $career->slug;

        $career->update($data);

        Nav::flush();
        Activity::log('career_updated', "Updated job post {$career->title}", $career);

        return redirect()->route('admin.careers.edit', $career)->with('success', 'Job saved.');
    }

    public function destroy(Request $request, Career $career): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['super_admin', 'admin'], true), 403);

        $count = $career->applications()->count();

        if ($count > 0) {
            return back()->with('error', "This job has {$count} application(s), so it cannot be deleted. Untick \"Active\" to hide it instead.");
        }

        $title = $career->title;
        $career->delete();

        Nav::flush();
        Activity::log('career_deleted', "Deleted job post {$title}");

        return redirect()->route('admin.careers.index')->with('success', 'Job deleted.');
    }

    private function validated(Request $request, ?Career $career = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:170', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('careers', 'slug')->ignore($career?->id)],
            'department' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:100'],
            'employment_type' => ['nullable', Rule::in(self::TYPES)],
            'experience' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'min:30', 'max:20000'],
            'requirements' => ['nullable', 'string', 'max:10000'],
            'closing_date' => ['nullable', 'date_format:Y-m-d'],
        ], [
            'slug.regex' => 'The URL name may only contain lowercase letters, numbers and single hyphens.',
            'slug.unique' => 'Another job already uses this URL name.',
            'employment_type.in' => 'Please choose one of the listed job types.',
            'description.min' => 'Please describe the role in at least 30 characters.',
            'closing_date.date_format' => 'Enter a valid closing date.',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['closing_date'] = $data['closing_date'] ?? null;

        return $data;
    }
}
