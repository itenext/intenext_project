<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\StoresImage;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Support\Activity;
use App\Support\Icons;
use App\Support\Lists;
use App\Support\Nav;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class CourseController extends Controller
{
    use StoresImage;

    /** Only these roles may see or change fees. */
    private const PRICE_ROLES = ['super_admin', 'admin'];

    public function index(Request $request): View
    {
        $q = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $type = is_string($request->query('type')) ? $request->query('type') : '';
        $status = is_string($request->query('status')) ? $request->query('status') : '';
        $like = '%' . addcslashes($q, '%_\\') . '%';

        $courses = Course::query()
            ->when($q !== '', fn($query) => $query->where('title', 'like', $like))
            ->when(array_key_exists($type, Course::TYPES), fn($query) => $query->where('type', $type))
            ->when($status === 'live', fn($query) => $query->where('is_active', true))
            ->when($status === 'hidden', fn($query) => $query->where('is_active', false))
            ->when($status === 'empty', fn($query) => $query
                ->where(fn($w) => $w->whereNull('overview')->orWhere('overview', ''))
                ->where(fn($w) => $w->whereNull('syllabus')->orWhere('syllabus', ''))
                ->whereNull('what_you_learn'))
            ->orderBy('type')
            ->orderBy('sort_order')
            ->orderBy('title')
            ->paginate(25)
            ->withQueryString();

        return view('admin.courses.index', [
            'courses' => $courses,
            'q' => $q,
            'type' => $type,
            'status' => $status,
            'counts' => [
                'all' => Course::count(),
                'certification' => Course::where('type', 'certification')->count(),
                'training' => Course::where('type', 'training')->count(),
            ],
            'canPrice' => $this->canPrice($request),
        ]);
    }

    public function create(Request $request): View
    {
        $type = $this->typeFrom($request->query('type'));

        $course = new Course([
            'type' => $type,
            'is_active' => false,
            'pass_percentage' => 60,
            'sort_order' => (int) Course::where('type', $type)->max('sort_order') + 1,
        ]);

        return view('admin.courses.form', $this->formData($request, $course));
    }

    public function store(Request $request): RedirectResponse
    {
        $type = $this->typeFrom($request->input('type'));
        $data = $this->validated($request, $type);
        $data['slug'] = $data['slug'] ?? $this->uniqueSlug($type, $data['title']);
        $data['type'] = $type;

        try {
            $thumbnail = $this->storeImage($request, 'thumbnail', 'courses', $data['title']);
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['thumbnail' => $e->getMessage()]);
        }

        unset($data['thumbnail']);
        $course = Course::create($data + ['thumbnail' => $thumbnail]);

        Nav::flush();
        Activity::log('course_created', "Created {$type} course {$course->title}", $course);

        return redirect()->route('admin.courses.edit', $course)->with('success', 'Course saved.');
    }

    public function edit(Request $request, Course $course): View
    {
        return view('admin.courses.form', $this->formData($request, $course));
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $data = $this->validated($request, $course->type, $course);

        // A blank URL name keeps the current one, so the public address never changes by accident.
        $data['slug'] = $data['slug'] ?? $course->slug;

        try {
            $newThumbnail = $this->storeImage($request, 'thumbnail', 'courses', $data['title']);
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['thumbnail' => $e->getMessage()]);
        }

        unset($data['thumbnail']);
        $oldFee = $course->fee;
        $course->fill($data);

        if ($newThumbnail) {
            $course->thumbnail = $newThumbnail; // the old file stays in the Media Library
        } elseif ($request->boolean('remove_thumbnail')) {
            $course->thumbnail = null;
        }

        $course->save();

        Nav::flush();
        Activity::log('course_updated', "Updated course {$course->title}", $course);

        if (array_key_exists('fee', $data) && (float) $oldFee !== (float) $course->fee) {
            Activity::log('price_changed', "Changed the fee of {$course->title}", $course, [
                'from' => $oldFee === null ? null : (float) $oldFee,
                'to' => $course->fee === null ? null : (float) $course->fee,
            ]);
        }

        return redirect()->route('admin.courses.edit', $course)->with('success', 'Course saved.');
    }

    /** Quick publish / unpublish from the list. */
    public function toggle(Course $course): RedirectResponse
    {
        $activate = ! $course->is_active;

        if ($activate && $course->type === 'certification' && (float) $course->fee <= 0) {
            return back()->with('error', "\"{$course->title}\" needs a fee before it can be published. An Admin can set it on the Course Pricing page.");
        }

        $course->update(['is_active' => $activate]);

        Nav::flush();
        Activity::log($activate ? 'course_published' : 'course_unpublished', ($activate ? 'Published' : 'Unpublished') . " course {$course->title}", $course);

        return back()->with('success', $activate ? 'Course published.' : 'Course unpublished.');
    }

    public function destroy(Request $request, Course $course): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['super_admin', 'admin'], true), 403);

        // Once students enrol, a course can only be unpublished, never deleted (the table arrives in a later step).
        if (Schema::hasTable('enrollments') && DB::table('enrollments')->where('course_id', $course->id)->exists()) {
            return back()->with('error', 'This course has student enrolments, so it cannot be deleted. Unpublish it instead.');
        }

        $title = $course->title;
        $course->delete(); // the thumbnail stays in the Media Library

        Nav::flush();
        Activity::log('course_deleted', "Deleted course {$title}");

        return redirect()->route('admin.courses.index')->with('success', 'Course deleted.');
    }

    private function canPrice(Request $request): bool
    {
        return in_array($request->user()->role, self::PRICE_ROLES, true);
    }

    private function typeFrom(mixed $value): string
    {
        return is_string($value) && array_key_exists($value, Course::TYPES) ? $value : 'certification';
    }

    private function formData(Request $request, Course $course): array
    {
        return [
            'course' => $course,
            'type' => $course->type,
            'icons' => Icons::CHOICES,
            'canPrice' => $this->canPrice($request),
        ];
    }

    private function uniqueSlug(string $type, string $title): string
    {
        $base = Str::slug($title) ?: 'course';
        $candidate = $base;
        $i = 2;

        while (Course::where('type', $type)->where('slug', $candidate)->exists()) {
            $candidate = $base . '-' . $i++;
        }

        return $candidate;
    }

    private function validated(Request $request, string $type, ?Course $course = null): array
    {
        $canPrice = $this->canPrice($request);

        $rules = [
            'title' => ['required', 'string', 'max:150'],
            'slug' => [
                'nullable',
                'string',
                'max:170',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('courses', 'slug')->where('type', $type)->ignore($course?->id)
            ],
            'icon' => ['nullable', Rule::in(Icons::keys())],
            'short_description' => ['nullable', 'string', 'max:300'],
            'overview' => ['nullable', 'string', 'max:30000'],
            'syllabus' => ['nullable', 'string', 'max:60000'],
            'eligibility' => ['nullable', 'string', 'max:1000'],
            'duration' => ['nullable', 'string', 'max:60'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'thumbnail' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];

        if ($type === 'certification') {
            $rules['what_you_learn'] = ['nullable', 'string', 'max:4000'];
            $rules['skills'] = ['nullable', 'string', 'max:1000'];
            $rules['pass_percentage'] = ['required', 'integer', 'between:30,100'];
        } else {
            $rules['projects'] = ['nullable', 'string', 'max:4000'];
        }

        if ($canPrice) {
            $rules['fee'] = ['nullable', 'numeric', 'min:0', 'max:1000000', 'decimal:0,2'];
            $rules['fee_note'] = ['nullable', 'string', 'max:100'];
        }

        $data = $request->validate($rules, [
            'slug.regex' => 'The URL name may only contain lowercase letters, numbers and single hyphens.',
            'slug.unique' => 'Another course of this type already uses this URL name.',
            'icon.in' => 'Please choose an icon from the list.',
            'pass_percentage.between' => 'The pass mark must be between 30 and 100 percent.',
            'fee.numeric' => 'The fee must be a number.',
            'fee.min' => 'The fee cannot be negative.',
            'fee.max' => 'The fee is too large.',
            'fee.decimal' => 'The fee can have at most 2 decimal places.',
            'thumbnail.mimes' => 'The thumbnail must be a JPG, PNG or WebP image.',
            'thumbnail.max' => 'The thumbnail must be 5 MB or smaller.',
            'thumbnail.uploaded' => 'The thumbnail could not be uploaded. It may be larger than the server limit.',
        ]);

        if ($type === 'certification') {
            $data['what_you_learn'] = Lists::parse($data['what_you_learn'] ?? null, 'what_you_learn', 20, 150);
            $data['skills'] = Lists::parse($data['skills'] ?? null, 'skills', 20, 40, true);
        } else {
            $data['projects'] = Lists::parse($data['projects'] ?? null, 'projects', 15, 150);
        }

        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        if ($canPrice) {
            $data['fee'] = filled($data['fee'] ?? null) ? $data['fee'] : null;
            $data['fee_note'] = filled($data['fee_note'] ?? null) ? trim($data['fee_note']) : null;
            $fee = $data['fee'];
        } else {
            // Editors never touch prices.
            unset($data['fee'], $data['fee_note']);
            $fee = $course?->fee;
        }

        // A certification program can only be sold when it has a fee.
        if ($data['is_active'] && $type === 'certification' && (float) $fee <= 0) {
            throw ValidationException::withMessages([
                'is_active' => $canPrice
                    ? 'Set a fee above zero before publishing a certification program.'
                    : 'This program has no fee yet. Save it as a draft and ask an Admin to set the fee, then publish it.',
            ]);
        }

        return $data;
    }
}
