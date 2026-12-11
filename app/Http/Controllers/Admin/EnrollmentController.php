<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use App\Support\Activity;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EnrollmentController extends Controller
{
    public function index(Request $request): View
    {
        $str = fn(string $key) => is_string($request->query($key)) ? trim($request->query($key)) : '';

        $q = $str('q');
        $course = $str('course');
        $status = $str('status');
        $passed = $str('passed');
        $like = '%' . addcslashes($q, '%_\\') . '%';

        $enrollments = Enrollment::query()
            ->with(['student', 'course', 'grantedBy'])
            ->when($q !== '', fn($query) => $query->whereHas('student', fn($s) => $s
                ->where('name', 'like', $like)->orWhere('email', 'like', $like)))
            ->when(ctype_digit($course), fn($query) => $query->where('course_id', (int) $course))
            ->when(array_key_exists($status, Enrollment::STATUSES), fn($query) => $query->where('status', $status))
            ->when($passed === 'yes', fn($query) => $query->whereNotNull('passed_at'))
            ->when($passed === 'no', fn($query) => $query->whereNull('passed_at'))
            ->latest('id')
            ->paginate(25)
            ->withQueryString();

        return view('admin.enrollments.index', [
            'enrollments' => $enrollments,
            'courses' => Course::ofType('certification')->ordered()->get(['id', 'title']),
            'q' => $q,
            'course' => $course,
            'status' => $status,
            'passed' => $passed,
            'total' => Enrollment::count(),
        ]);
    }

    /** Gives a student access by hand (before online payment exists, or for a scholarship or a correction). */
    public function store(Request $request): RedirectResponse
    {
        $request->merge(['student_email' => strtolower(trim((string) $request->input('student_email')))]);

        $data = $request->validate([
            'student_email' => ['required', 'email'],
            'course_id' => ['required', Rule::exists('courses', 'id')->where('type', 'certification')],
            'access_expires_at' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:today'],
        ], [
            'course_id.required' => 'Please choose a program.',
            'course_id.exists' => 'Please choose a valid certification program.',
            'access_expires_at.after_or_equal' => 'The end date cannot be in the past.',
        ]);

        $student = Student::where('email', $data['student_email'])->first();

        if (! $student) {
            throw ValidationException::withMessages(['student_email' => 'No student account has this email. Ask the student to register first.']);
        }

        if (! $student->is_active) {
            throw ValidationException::withMessages(['student_email' => 'This student account is deactivated.']);
        }

        $expires = filled($data['access_expires_at'] ?? null) ? Carbon::parse($data['access_expires_at'])->endOfDay() : null;
        $course = Course::findOrFail($data['course_id']);

        $enrollment = Enrollment::where('student_id', $student->id)->where('course_id', $course->id)->first();

        if ($enrollment && $enrollment->isUsable()) {
            throw ValidationException::withMessages(['student_email' => 'This student already has active access to this program.']);
        }

        if ($enrollment) {
            $enrollment->update(['status' => 'active', 'access_expires_at' => $expires, 'granted_by' => $request->user()->id]);
            $verb = 'Reactivated';
        } else {
            $enrollment = Enrollment::create([
                'student_id' => $student->id,
                'course_id' => $course->id,
                'status' => 'active',
                'source' => 'manual',
                'granted_by' => $request->user()->id,
                'access_expires_at' => $expires,
            ]);
            $verb = 'Granted';
        }

        Activity::log('enrollment_granted', "{$verb} access to {$course->title} for {$student->email}", $enrollment);

        return back()->with('success', "{$verb} access to {$course->title} for {$student->name}.");
    }

    public function update(Request $request, Enrollment $enrollment): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Enrollment::STATUSES))],
            'access_expires_at' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $old = $enrollment->status;

        $enrollment->update([
            'status' => $data['status'],
            'access_expires_at' => filled($data['access_expires_at'] ?? null) ? Carbon::parse($data['access_expires_at'])->endOfDay() : null,
        ]);

        Activity::log('enrollment_updated', "Updated enrolment #{$enrollment->id} ({$old} to {$enrollment->status})", $enrollment);

        return back()->with('success', 'Enrolment updated.');
    }
}
