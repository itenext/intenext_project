<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Career;
use App\Models\JobApplication;
use App\Support\Activity;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class JobApplicationController extends Controller
{
    private const RESUME_TYPES = ['pdf', 'doc', 'docx'];

    public function index(Request $request): View
    {
        $q = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $career = is_string($request->query('career')) ? $request->query('career') : '';
        $status = is_string($request->query('status')) ? $request->query('status') : '';
        $like = '%' . addcslashes($q, '%_\\') . '%';

        $applications = JobApplication::query()
            ->with('career')
            ->when($q !== '', fn($query) => $query->where(
                fn($w) => $w->where('name', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('phone', 'like', $like)
            ))
            ->when($career === 'none', fn($query) => $query->whereNull('career_id'))
            ->when(ctype_digit($career), fn($query) => $query->where('career_id', (int) $career))
            ->when(array_key_exists($status, JobApplication::STATUSES), fn($query) => $query->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.applications.index', [
            'applications' => $applications,
            'careers' => Career::orderBy('title')->get(['id', 'title']),
            'q' => $q,
            'career' => $career,
            'status' => $status,
            'counts' => JobApplication::query()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status'),
            'allCount' => JobApplication::count(),
        ]);
    }

    public function show(JobApplication $application): View
    {
        $application->load('career');

        return view('admin.applications.show', [
            'application' => $application,
            'hasResume' => $this->resumeExists($application),
        ]);
    }

    public function update(Request $request, JobApplication $application): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(JobApplication::STATUSES))],
            'admin_note' => ['nullable', 'string', 'max:3000'],
        ]);

        $application->update([
            'status' => $data['status'],
            'admin_note' => filled($data['admin_note'] ?? null) ? trim($data['admin_note']) : null,
        ]);

        Activity::log('application_updated', "Updated application #{$application->id} ({$data['status']})", $application);

        return back()->with('success', 'Application updated.');
    }

    /** Resumes live on the private disk, so they can only be fetched through this logged-in route. */
    public function resume(JobApplication $application): StreamedResponse
    {
        abort_unless($this->resumeExists($application), 404);

        $path = $application->resume_path;
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $filename = (Str::slug($application->name) ?: 'applicant') . '-resume.' . $extension;

        Activity::log('resume_downloaded', "Downloaded resume of application #{$application->id}", $application);

        return Storage::disk('local')->download($path, $filename, ['X-Content-Type-Options' => 'nosniff']);
    }

    public function destroy(Request $request, JobApplication $application): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['super_admin', 'admin'], true), 403);

        $id = $application->id;
        $application->delete(); // soft delete: the record and the resume file are kept on the server

        Activity::log('application_deleted', "Deleted application #{$id}");

        return redirect()->route('admin.applications.index')->with('success', 'Application deleted.');
    }

    private function resumeExists(JobApplication $application): bool
    {
        $path = (string) $application->resume_path;

        return $path !== ''
            && str_starts_with($path, 'resumes/')
            && ! str_contains($path, '..')
            && in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), self::RESUME_TYPES, true)
            && Storage::disk('local')->exists($path);
    }
}
