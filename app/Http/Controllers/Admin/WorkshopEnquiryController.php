<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorkshopEnquiry;
use Illuminate\Http\Request;

class WorkshopEnquiryController extends Controller
{
    private function filtered(Request $request)
    {
        $q = trim((string) $request->query('q'));

        return WorkshopEnquiry::query()
            ->when($q !== '', fn($query) => $query->where(function ($w) use ($q) {
                $w->where('college_name', 'like', "%{$q}%")->orWhere('contact_person', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%");
            }))
            ->when(
                array_key_exists($request->query('status'), WorkshopEnquiry::STATUSES),
                fn($query) => $query->where('status', $request->query('status'))
            )
            ->when(
                in_array($request->query('type'), ['government', 'private'], true),
                fn($query) => $query->where('institution_type', $request->query('type'))
            )
            ->latest('id');
    }

    public function index(Request $request)
    {
        return view('admin.workshop-enquiries.index', [
            'enquiries' => $this->filtered($request)->withCount('quotations')->paginate(20)->withQueryString(),
            'filters' => $request->only(['q', 'status', 'type']),
        ]);
    }

    public function show(WorkshopEnquiry $enquiry)
    {
        $enquiry->load(['quotations' => fn($q) => $q->latest('id'), 'package', 'topic']);

        return view('admin.workshop-enquiries.show', compact('enquiry'));
    }

    public function update(Request $request, WorkshopEnquiry $enquiry)
    {
        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', array_keys(WorkshopEnquiry::STATUSES))],
            'admin_notes' => ['nullable', 'string', 'max:3000'],
        ]);

        $enquiry->update($data);

        return back()->with('success', 'Enquiry updated.');
    }

    public function destroy(WorkshopEnquiry $enquiry)
    {
        if ($enquiry->quotations()->exists()) {
            return back()->with('error', 'This enquiry has quotations, so it cannot be deleted. Mark it Declined instead.');
        }

        $enquiry->delete();

        return redirect()->route('admin.workshop_enquiries.index')->with('success', 'Enquiry deleted.');
    }

    public function export(Request $request)
    {
        $rows = $this->filtered($request)->get();

        // Excel mein formula ban jaane se rokne ke liye.
        $safe = fn($v) => is_string($v) && preg_match('/^[=+\-@]/', $v) ? "'" . $v : $v;

        return response()->streamDownload(function () use ($rows, $safe) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Date', 'College', 'Type', 'Address', 'Contact person', 'Designation', 'Email', 'Mobile', 'Topic', 'Package', 'Students', 'Preferred date', 'Status', 'Requirements']);
            foreach ($rows as $e) {
                fputcsv($out, array_map($safe, [
                    $e->created_at->format('Y-m-d H:i'),
                    $e->college_name,
                    ucfirst($e->institution_type),
                    $e->address,
                    $e->contact_person,
                    $e->designation,
                    $e->email,
                    $e->phone,
                    $e->topic_name,
                    $e->duration,
                    $e->students_count,
                    $e->preferred_date?->format('Y-m-d'),
                    WorkshopEnquiry::STATUSES[$e->status] ?? $e->status,
                    $e->requirements,
                ]));
            }
            fclose($out);
        }, 'workshop-enquiries-' . now()->format('Ymd') . '.csv', ['Content-Type' => 'text/csv']);
    }
}
