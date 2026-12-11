<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorkshopEnquiry;
use App\Models\WorkshopQuotation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WorkshopQuotationController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $status = $request->query('status');

        $quotations = WorkshopQuotation::with('enquiry')
            ->when($q !== '', fn($query) => $query->where('quotation_no', 'like', "%{$q}%")
                ->orWhereHas('enquiry', fn($e) => $e->where('college_name', 'like', "%{$q}%")))
            ->when(array_key_exists($status, WorkshopQuotation::STATUSES), fn($query) => $query->where('status', $status))
            ->latest('id')->paginate(20)->withQueryString();

        return view('admin.quotations.index', compact('quotations', 'q', 'status'));
    }

    public function create(WorkshopEnquiry $enquiry)
    {
        // Pehli line enquiry ke package se bharti hai (fee admin ne set ki hui hai); admin badal sakta hai.
        $items = [[
            'description' => trim(($enquiry->duration ?: 'Workshop') . ' - ' . $enquiry->topic_name),
            'qty' => 1,
            'rate' => $enquiry->package?->starting_fee ?: '',
        ]];

        return view('admin.quotations.form', [
            'enquiry' => $enquiry,
            'quotation' => new WorkshopQuotation(['status' => 'draft', 'valid_until' => now()->addDays(15)]),
            'items' => old('items', $items),
        ]);
    }

    public function store(Request $request, WorkshopEnquiry $enquiry)
    {
        $payload = $this->payload($request);
        if ($payload instanceof \Illuminate\Http\RedirectResponse) {
            return $payload;
        }

        $quotation = WorkshopQuotation::create($payload + [
            'enquiry_id' => $enquiry->id,
            'quotation_no' => 'TMP-' . Str::random(20),
        ]);
        $quotation->update(['quotation_no' => sprintf('INX-Q-%d-%04d', now()->year, $quotation->id)]);

        $this->syncEnquiry($quotation);

        return redirect()->route('admin.workshop_enquiries.show', $enquiry)->with('success', 'Quotation ' . $quotation->quotation_no . ' created.');
    }

    public function edit(WorkshopQuotation $quotation)
    {
        return view('admin.quotations.form', [
            'enquiry' => $quotation->enquiry,
            'quotation' => $quotation,
            'items' => old('items', $quotation->items),
        ]);
    }

    public function update(Request $request, WorkshopQuotation $quotation)
    {
        $payload = $this->payload($request);
        if ($payload instanceof \Illuminate\Http\RedirectResponse) {
            return $payload;
        }

        $quotation->update($payload);
        $this->syncEnquiry($quotation);

        return redirect()->route('admin.workshop_enquiries.show', $quotation->enquiry_id)->with('success', 'Quotation updated.');
    }

    public function destroy(WorkshopQuotation $quotation)
    {
        if ($quotation->status !== 'draft') {
            return back()->with('error', 'Only draft quotations can be deleted. Mark this one Rejected instead.');
        }

        $enquiryId = $quotation->enquiry_id;
        $quotation->delete();

        return redirect()->route('admin.workshop_enquiries.show', $enquiryId)->with('success', 'Draft quotation deleted.');
    }

    public function pdf(WorkshopQuotation $quotation)
    {
        $quotation->load('enquiry');

        return Pdf::loadView('quotations.pdf', [
            'q' => $quotation,
            'e' => $quotation->enquiry,
            'logo' => public_path('images/certificate/logo.png'),
        ])->setPaper('a4', 'portrait')->download('Intenext-Quotation-' . $quotation->quotation_no . '.pdf');
    }

    /** Validates the form and returns clean data (or a redirect with errors). */
    private function payload(Request $request): array|\Illuminate\Http\RedirectResponse
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'max:20'],
            'items.*.description' => ['nullable', 'string', 'max:200'],
            'items.*.qty' => ['nullable', 'numeric', 'min:0.01', 'max:10000'],
            'items.*.rate' => ['nullable', 'numeric', 'min:0', 'max:10000000'],
            'valid_until' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:' . implode(',', array_keys(WorkshopQuotation::STATUSES))],
        ]);

        $items = collect($data['items'])
            ->filter(fn($i) => filled($i['description'] ?? null))
            ->map(fn($i) => [
                'description' => trim($i['description']),
                'qty' => (float) ($i['qty'] ?? 1),
                'rate' => (float) ($i['rate'] ?? 0),
            ])->values();

        if ($items->isEmpty()) {
            return back()->withInput()->withErrors(['items' => 'Add at least one line item with a description.']);
        }

        return [
            'items' => $items->all(),
            'total' => round($items->sum(fn($i) => $i['qty'] * $i['rate']), 2),
            'valid_until' => $data['valid_until'] ?? null,
            'notes' => $data['notes'] ?? null,
            'status' => $data['status'],
            'sent_at' => $data['status'] === 'draft' ? null : ($request->route('quotation')?->sent_at ?? now()),
        ];
    }

    /** Quotation sent / accepted hone par enquiry ka status bhi aage badhao (peeche nahi). */
    private function syncEnquiry(WorkshopQuotation $quotation): void
    {
        $enquiry = $quotation->enquiry;

        if ($quotation->status === 'sent' && in_array($enquiry->status, ['new', 'contacted'], true)) {
            $enquiry->update(['status' => 'quotation_sent']);
        }

        if ($quotation->status === 'accepted' && in_array($enquiry->status, ['new', 'contacted', 'quotation_sent'], true)) {
            $enquiry->update(['status' => 'confirmed']);
        }
    }
}
