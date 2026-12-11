<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\TrainingApplication;
use App\Models\TrainingBatch;
use Illuminate\Http\Request;

class TrainingApplicationController extends Controller
{
    private function filtered(Request $request)
    {
        $q = trim((string) $request->query('q'));

        return TrainingApplication::with(['course', 'batch'])
            ->when($q !== '', fn($query) => $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%");
            }))
            ->when(
                array_key_exists($request->query('status'), TrainingApplication::STATUSES),
                fn($query) => $query->where('status', $request->query('status'))
            )
            ->when($request->query('course'), fn($query, $c) => $query->where('course_id', $c))
            ->when($request->query('batch'), fn($query, $b) => $query->where('batch_id', $b))
            ->latest('id');
    }

    public function index(Request $request)
    {
        return view('admin.training-enquiries.index', [
            'applications' => $this->filtered($request)->paginate(20)->withQueryString(),
            'courses' => Course::ofType('training')->ordered()->get(['id', 'title']),
            'batches' => TrainingBatch::orderByDesc('start_date')->get(['id', 'name']),
            'filters' => $request->only(['q', 'status', 'course', 'batch']),
        ]);
    }

    public function show(TrainingApplication $application)
    {
        $application->load(['course', 'batch']);

        $batches = TrainingBatch::where('course_id', $application->course_id)
            ->orderByDesc('start_date')->get();

        return view('admin.training-enquiries.show', compact('application', 'batches'));
    }

    public function update(Request $request, TrainingApplication $application)
    {
        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', array_keys(TrainingApplication::STATUSES))],
            'batch_id' => ['nullable', 'integer', 'exists:training_batches,id'],
            'admin_notes' => ['nullable', 'string', 'max:3000'],
        ]);

        if ($data['batch_id']) {
            $batch = TrainingBatch::find($data['batch_id']);
            if ($batch->course_id !== $application->course_id) {
                return back()->withInput()->withErrors(['batch_id' => 'This batch belongs to a different course.']);
            }
        }

        if ($data['status'] === 'admitted') {
            if (! $data['batch_id']) {
                return back()->withInput()->withErrors(['batch_id' => 'Choose a batch before marking the student as admitted.']);
            }

            if ($batch->seats !== null) {
                $taken = $batch->admitted()->where('id', '!=', $application->id)->count();
                if ($taken >= $batch->seats) {
                    return back()->withInput()->withErrors(['batch_id' => 'This batch is full (' . $batch->seats . ' seats).']);
                }
            }
        }

        $data['admitted_at'] = $data['status'] === 'admitted'
            ? ($application->admitted_at ?? now())
            : null;

        $application->update($data);

        return back()->with('success', 'Application updated.');
    }

    public function destroy(TrainingApplication $application)
    {
        $application->delete();

        return redirect()->route('admin.training_enquiries.index')->with('success', 'Application deleted.');
    }

    public function export(Request $request)
    {
        $rows = $this->filtered($request)->get();

        // Excel mein formula ban jaane se rokne ke liye.
        $safe = fn($v) => is_string($v) && preg_match('/^[=+\-@]/', $v) ? "'" . $v : $v;

        return response()->streamDownload(function () use ($rows, $safe) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Date', 'Name', 'Email', 'Mobile', 'City', 'Qualification', 'Course', 'Batch', 'Status', 'Message']);
            foreach ($rows as $a) {
                fputcsv($out, array_map($safe, [
                    $a->created_at->format('Y-m-d H:i'),
                    $a->name,
                    $a->email,
                    $a->phone,
                    $a->city,
                    $a->qualification,
                    $a->course?->title,
                    $a->batch?->name,
                    TrainingApplication::STATUSES[$a->status] ?? $a->status,
                    $a->message,
                ]));
            }
            fclose($out);
        }, 'training-applications-' . now()->format('Ymd') . '.csv', ['Content-Type' => 'text/csv']);
    }
}
