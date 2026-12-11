<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\TrainingApplication;
use App\Models\TrainingBatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class TrainingApplyController extends Controller
{
    private function course(string $slug): Course
    {
        return Course::ofType('training')->published()->where('slug', $slug)->firstOrFail();
    }

    public function show(string $slug)
    {
        $course = $this->course($slug);
        $batches = TrainingBatch::where('course_id', $course->id)->openForApplication()
            ->orderBy('start_date')->get();

        return view('courses.training.apply', compact('course', 'batches'));
    }

    public function store(Request $request, string $slug)
    {
        $course = $this->course($slug);
        $thanks = 'Thank you! Your application has been received. Our team will contact you soon about batches and admission.';

        // Honeypot: bots fill this hidden field, people never see it.
        if ($request->filled('website')) {
            return redirect()->route('courses.training.apply', $slug)->with('success', $thanks);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:150'],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s]{10,15}$/'],
            'city' => ['nullable', 'string', 'max:100'],
            'qualification' => ['nullable', 'string', 'max:150'],
            'batch_id' => ['nullable', 'integer', Rule::exists('training_batches', 'id')
                ->where('course_id', $course->id)->where('is_active', true)],
            'message' => ['nullable', 'string', 'max:1500'],
        ], [
            'phone.regex' => 'Please enter a valid mobile number (10 to 15 digits).',
        ]);

        // Same person applying again for the same course while the first one is still open.
        $duplicate = TrainingApplication::where('course_id', $course->id)
            ->where('email', $data['email'])->whereIn('status', ['new', 'contacted'])->exists();

        if (! $duplicate) {
            $application = TrainingApplication::create($data + [
                'course_id' => $course->id,
                'status' => 'new',
                'ip_address' => $request->ip(),
            ]);

            $this->notifyAdmin($application, $course);
        }

        return redirect()->route('courses.training.apply', $slug)->with('success', $thanks);
    }

    private function notifyAdmin(TrainingApplication $a, Course $course): void
    {
        $to = config('intenext.email');
        if (! $to) {
            return;
        }

        try {
            $body = "New training application\n\n"
                . "Course: {$course->title}\n"
                . "Name: {$a->name}\nEmail: {$a->email}\nMobile: {$a->phone}\n"
                . 'City: ' . ($a->city ?: '-') . "\n"
                . 'Qualification: ' . ($a->qualification ?: '-') . "\n"
                . 'Message: ' . ($a->message ?: '-') . "\n\n"
                . 'Open in admin: ' . url('/admin/training-enquiries/' . $a->id);

            Mail::raw($body, fn($m) => $m->to($to)->subject('New training application: ' . $course->title));
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
