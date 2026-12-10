<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\LeadNote;
use App\Models\Service;
use App\Models\User;
use App\Support\Activity;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EnquiryController extends Controller
{
    private const ASSIGNABLE_ROLES = ['super_admin', 'admin', 'sales'];

    private const SOURCES = ['contact' => 'Contact form', 'quote' => 'Quote form'];

    /** A query-string value as a plain string (arrays and junk become ''). */
    private function str(Request $request, string $key): string
    {
        $value = $request->query($key);

        return is_string($value) ? trim($value) : '';
    }

    private function filters(Request $request): array
    {
        return [
            'q' => $this->str($request, 'q'),
            'status' => $this->str($request, 'status'),
            'source' => $this->str($request, 'source'),
            'service' => $this->str($request, 'service'),
            'district' => $this->str($request, 'district'),
            'assigned' => $this->str($request, 'assigned'),
            'from' => $this->str($request, 'from'),
            'to' => $this->str($request, 'to'),
        ];
    }

    private function filtered(Request $request): Builder
    {
        $request->validate([
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $f = $this->filters($request);

        return Enquiry::query()
            ->with(['service', 'assignee'])
            ->when($f['q'] !== '', function (Builder $query) use ($f) {
                $like = '%' . addcslashes($f['q'], '%_\\') . '%';
                $query->where(fn(Builder $w) => $w
                    ->where('name', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('company', 'like', $like));
            })
            ->when(array_key_exists($f['status'], Enquiry::STATUSES), fn($q) => $q->where('status', $f['status']))
            ->when(array_key_exists($f['source'], self::SOURCES), fn($q) => $q->where('source', $f['source']))
            ->when(ctype_digit($f['service']), fn($q) => $q->where('service_id', (int) $f['service']))
            ->when($f['district'] !== '', fn($q) => $q->where('district', $f['district']))
            ->when($f['assigned'] === 'none', fn($q) => $q->whereNull('assigned_to'))
            ->when(ctype_digit($f['assigned']), fn($q) => $q->where('assigned_to', (int) $f['assigned']))
            ->when($f['from'] !== '', fn($q) => $q->whereDate('created_at', '>=', $f['from']))
            ->when($f['to'] !== '', fn($q) => $q->whereDate('created_at', '<=', $f['to']))
            ->latest();
    }

    private function assignees()
    {
        return User::where('is_active', true)
            ->whereIn('role', self::ASSIGNABLE_ROLES)
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    public function index(Request $request): View
    {
        $enquiries = $this->filtered($request)->paginate(15)->withQueryString();

        return view('admin.enquiries.index', [
            'enquiries' => $enquiries,
            'f' => $this->filters($request),
            'counts' => Enquiry::query()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status'),
            'allCount' => Enquiry::count(),
            'services' => Service::orderBy('name')->get(['id', 'name']),
            'districts' => Enquiry::query()->whereNotNull('district')->distinct()->orderBy('district')->pluck('district'),
            'assignees' => $this->assignees(),
            'sources' => self::SOURCES,
        ]);
    }

    public function show(Enquiry $enquiry): View
    {
        $enquiry->load(['service', 'assignee', 'notes.user']);

        return view('admin.enquiries.show', [
            'enquiry' => $enquiry,
            'assignees' => $this->assignees(),
            'noteTypes' => ['note' => 'Note', 'call' => 'Call log'],
        ]);
    }

    public function update(Request $request, Enquiry $enquiry): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Enquiry::STATUSES))],
            'assigned_to' => ['nullable', Rule::exists('users', 'id')
                ->where(fn($q) => $q->where('is_active', true)->whereIn('role', self::ASSIGNABLE_ROLES))],
            'follow_up_at' => ['nullable', 'date'],
        ]);

        $oldStatus = $enquiry->status;
        $oldAssignee = $enquiry->assigned_to;

        $enquiry->status = $data['status'];
        $enquiry->assigned_to = $data['assigned_to'] ?? null;
        $enquiry->follow_up_at = filled($data['follow_up_at'] ?? null) ? Carbon::parse($data['follow_up_at']) : null;
        $enquiry->save();

        $userId = $request->user()->id;

        if ($oldStatus !== $enquiry->status) {
            $enquiry->notes()->create([
                'user_id' => $userId,
                'type' => 'status_change',
                'note' => 'Status changed from ' . (Enquiry::STATUSES[$oldStatus] ?? $oldStatus)
                    . ' to ' . Enquiry::STATUSES[$enquiry->status] . '.',
            ]);
        }

        if ($oldAssignee !== $enquiry->assigned_to) {
            $enquiry->notes()->create([
                'user_id' => $userId,
                'type' => 'assigned',
                'note' => $enquiry->assigned_to
                    ? 'Assigned to ' . User::find($enquiry->assigned_to)?->name . '.'
                    : 'Assignment removed.',
            ]);
        }

        Activity::log('enquiry_updated', "Updated enquiry #{$enquiry->id}", $enquiry);

        return back()->with('success', 'Enquiry updated.');
    }

    public function addNote(Request $request, Enquiry $enquiry): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['note', 'call'])],
            'note' => ['required', 'string', 'max:2000'],
        ]);

        $enquiry->notes()->create([
            'user_id' => $request->user()->id,
            'type' => $data['type'],
            'note' => $data['note'],
        ]);

        Activity::log('enquiry_note', "Added a note to enquiry #{$enquiry->id}", $enquiry);

        return back()->with('success', 'Note added.');
    }

    public function destroy(Request $request, Enquiry $enquiry): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['super_admin', 'admin'], true), 403);

        $enquiry->delete(); // soft delete: the record is kept in the database
        Activity::log('enquiry_deleted', "Deleted enquiry #{$enquiry->id}", $enquiry);

        return redirect()->route('admin.enquiries.index')->with('success', 'Enquiry deleted.');
    }

    public function export(Request $request): StreamedResponse
    {
        $query = $this->filtered($request);
        $filename = 'enquiries-' . now()->format('Y-m-d-His') . '.csv';

        Activity::log('enquiries_exported', 'Exported enquiries to CSV');

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // lets Excel read the file as UTF-8

            fputcsv($out, [
                'ID',
                'Received',
                'Name',
                'Company',
                'Email',
                'Phone',
                'District',
                'Service',
                'Budget',
                'Status',
                'Assigned To',
                'Follow-up',
                'Source',
                'Message',
            ], ',', '"', '');

            $query->reorder()->chunkById(200, function ($rows) use ($out) {
                foreach ($rows as $e) {
                    fputcsv($out, array_map([$this, 'csvSafe'], [
                        $e->id,
                        $e->created_at->format('Y-m-d H:i'),
                        $e->name,
                        $e->company,
                        $e->email,
                        $e->phone,
                        $e->district,
                        $e->service?->name,
                        $e->budget,
                        $e->status_label,
                        $e->assignee?->name,
                        $e->follow_up_at?->format('Y-m-d H:i'),
                        $e->source,
                        $e->message,
                    ]), ',', '"', '');
                }
            });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Stops spreadsheet formula injection (cells starting with = + - @). Phone numbers are left alone. */
    private function csvSafe(mixed $value): string
    {
        $value = (string) $value;

        if (preg_match('/^\+[0-9\s\-()]+$/', $value)) {
            return $value;
        }

        return preg_match('/^[=+\-@\t\r]/', $value) ? "'" . $value : $value;
    }
}
