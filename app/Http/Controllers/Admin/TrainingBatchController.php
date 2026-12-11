<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\TrainingBatch;
use Illuminate\Http\Request;

class TrainingBatchController extends Controller
{
    public function index(Request $request)
    {
        $courseId = $request->query('course');

        $batches = TrainingBatch::with('course')
            ->withCount(['applications', 'admitted'])
            ->when($courseId, fn($q) => $q->where('course_id', $courseId))
            ->orderByDesc('start_date')->orderByDesc('id')->paginate(20)->withQueryString();

        $courses = Course::ofType('training')->ordered()->get(['id', 'title']);

        return view('admin.batches.index', compact('batches', 'courses', 'courseId'));
    }

    public function create()
    {
        return view('admin.batches.form', [
            'batch' => new TrainingBatch(['status' => 'open', 'is_active' => true]),
            'courses' => Course::ofType('training')->ordered()->get(['id', 'title']),
        ]);
    }

    public function store(Request $request)
    {
        TrainingBatch::create($this->validated($request));

        return redirect()->route('admin.batches.index')->with('success', 'Batch created.');
    }

    public function edit(TrainingBatch $batch)
    {
        return view('admin.batches.form', [
            'batch' => $batch,
            'courses' => Course::ofType('training')->ordered()->get(['id', 'title']),
        ]);
    }

    public function update(Request $request, TrainingBatch $batch)
    {
        $batch->update($this->validated($request));

        return redirect()->route('admin.batches.index')->with('success', 'Batch updated.');
    }

    public function destroy(TrainingBatch $batch)
    {
        if ($batch->applications()->exists()) {
            return back()->with('error', 'This batch has applications. Mark it Cancelled or inactive instead of deleting.');
        }

        $batch->delete();

        return back()->with('success', 'Batch deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'name' => ['required', 'string', 'max:150'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'timing' => ['nullable', 'string', 'max:150'],
            'seats' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'fee' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
            'status' => ['required', 'in:' . implode(',', array_keys(TrainingBatch::STATUSES))],
        ]);

        // Sirf training courses ke batch bante hain.
        abort_unless(Course::ofType('training')->whereKey($data['course_id'])->exists(), 422);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
