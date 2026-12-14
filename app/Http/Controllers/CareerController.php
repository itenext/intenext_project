<?php

namespace App\Http\Controllers;

use App\Models\Career;
use App\Models\JobApplication;
use App\Support\TeamMail;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    public function index(): View
    {
        return view('careers.index', [
            'careers' => Career::open()->get(),
        ]);
    }

    public function show(string $slug): View
    {
        $career = Career::open()->where('slug', $slug)->firstOrFail();

        return view('careers.show', compact('career'));
    }

    public function apply(Request $request, string $slug): RedirectResponse
    {
        $career = Career::open()->where('slug', $slug)->firstOrFail();

        // Honeypot: real people never fill this hidden field. Pretend success to bots.
        if ($request->filled('website')) {
            return redirect()->route('careers.show', $career->slug)
                ->with('success', 'Thank you. Your application has been received.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'cover_letter' => ['nullable', 'string', 'max:3000'],
            'resume' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:2048'],
        ], [
            'phone.regex' => 'Please enter a valid phone number.',
            'resume.mimes' => 'The resume must be a PDF, DOC or DOCX file.',
            'resume.max' => 'The resume must not be larger than 2 MB.',
        ]);

        // Stored on the PRIVATE disk (storage/app/private/resumes) with a random file name.
        $path = $request->file('resume')->store('resumes', 'local');

        $application = JobApplication::create([
            'career_id' => $career->id,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'cover_letter' => $data['cover_letter'] ?? null,
            'resume_path' => $path,
            'status' => 'new',
        ]);

        $this->notifyAdmin($application, $career);

        return redirect()->route('careers.show', $career->slug)
            ->with('success', 'Thank you. Your application has been received.');
    }

    /**
     * Alert to the team inbox (INTENEXT_NOTIFY_EMAIL). The resume is NOT attached:
     * it stays private and is opened only inside the admin panel.
     */
    private function notifyAdmin(JobApplication $a, Career $career): void
    {
        $body = "New job application\n\n"
            . "Position: {$career->title}\n"
            . "Name: {$a->name}\nEmail: {$a->email}\nPhone: {$a->phone}\n"
            . 'Received: ' . now()->format('d M Y, h:i A') . "\n\n"
            . 'Open in admin (resume is inside): ' . url('/admin/applications/' . $a->id);

        TeamMail::send('New job application: ' . $career->title, $body, $a->email, $a->name);
    }
}
