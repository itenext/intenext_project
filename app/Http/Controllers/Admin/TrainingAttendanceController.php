<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TrainingApplication;
use App\Models\TrainingAttendance;
use App\Models\TrainingBatch;
use Illuminate\Http\Request;

class TrainingAttendanceController extends Controller
{
    public function index(Request $request)
    {
        $batches = TrainingBatch::with('course')->where('is_active', true)
            ->orderByDesc('start_date')->get();

        $batch = $request->filled('batch') ? TrainingBatch::with('course')->find($request->query('batch')) : null;

        $date = $request->query('date');
        $date = $date && strtotime($date) ? date('Y-m-d', strtotime($date)) : now()->toDateString();

        $students = collect();
        $marks = collect();
        $summary = [];

        if ($batch) {
            $students = TrainingApplication::where('batch_id', $batch->id)->where('status', 'admitted')
                ->orderBy('name')->get();

            $marks = TrainingAttendance::where('batch_id', $batch->id)->whereDate('date', $date)
                ->get()->keyBy('application_id');

            $held = TrainingAttendance::where('batch_id', $batch->id)->distinct('date')->count('date');
            $present = TrainingAttendance::where('batch_id', $batch->id)->where('status', 'present')
                ->selectRaw('application_id, count(*) as c')->groupBy('application_id')->pluck('c', 'application_id');

            $summary = ['held' => $held, 'present' => $present];
        }

        return view('admin.attendance.index', compact('batches', 'batch', 'date', 'students', 'marks', 'summary'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'batch_id' => ['required', 'exists:training_batches,id'],
            'date' => ['required', 'date'],
            'status' => ['required', 'array'],
            'status.*' => ['in:present,absent,leave'],
        ]);

        $date = date('Y-m-d', strtotime($data['date']));

        $allowed = TrainingApplication::where('batch_id', $data['batch_id'])->where('status', 'admitted')
            ->pluck('id')->all();

        foreach ($data['status'] as $applicationId => $status) {
            if (! in_array((int) $applicationId, $allowed, true)) {
                continue;
            }

            TrainingAttendance::updateOrCreate(
                ['application_id' => (int) $applicationId, 'date' => $date],
                ['batch_id' => $data['batch_id'], 'status' => $status]
            );
        }

        return redirect()->route('admin.attendance.index', ['batch' => $data['batch_id'], 'date' => $date])
            ->with('success', 'Attendance saved for ' . date('d M Y', strtotime($date)) . '.');
    }
}
