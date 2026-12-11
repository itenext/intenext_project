@extends('layouts.admin')

@section('content')
<a href="{{ route('admin.workshop_enquiries.show', $enquiry) }}" class="text-sm font-semibold text-brand">&larr; Back to enquiry</a>
<h1 class="mt-2 text-2xl font-bold text-brand">
    {{ $quotation->exists ? 'Edit ' . $quotation->quotation_no : 'New quotation' }} &ndash; {{ $enquiry->college_name }}
</h1>

<form method="POST" class="mt-6 max-w-3xl space-y-5 rounded-xl border border-gray-200 bg-white p-6"
    action="{{ $quotation->exists ? route('admin.quotations.update', $quotation) : route('admin.quotations.store', $enquiry) }}">
    @csrf
    @if($quotation->exists) @method('PUT') @endif

    <div>
        <p class="text-sm font-semibold">Line items</p>
        @error('items')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        <div id="rows" class="mt-2 space-y-2">
            @php $rows = array_values($items); while (count($rows) < 3) { $rows[]=['description'=> '', 'qty' => '', 'rate' => '']; } @endphp
                @foreach($rows as $i => $row)
                <div class="grid grid-cols-12 gap-2">
                    <input name="items[{{ $i }}][description]" value="{{ $row['description'] ?? '' }}" maxlength="200" placeholder="Description"
                        class="col-span-12 rounded-lg border border-gray-300 px-3 py-2 sm:col-span-7">
                    <input type="number" step="0.01" min="0.01" name="items[{{ $i }}][qty]" value="{{ $row['qty'] ?? '' }}" placeholder="Qty"
                        class="col-span-5 rounded-lg border border-gray-300 px-3 py-2 sm:col-span-2">
                    <input type="number" step="0.01" min="0" name="items[{{ $i }}][rate]" value="{{ $row['rate'] ?? '' }}" placeholder="Rate (₹)"
                        class="col-span-7 rounded-lg border border-gray-300 px-3 py-2 sm:col-span-3">
                </div>
                @endforeach
        </div>
        <button type="button" id="addRow" class="mt-2 text-sm font-semibold text-brand">+ Add another line</button>
        <p class="mt-1 text-xs text-muted">Khali description wali lines ignore ho jaati hain. Total apne aap banta hai.</p>
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label class="text-sm font-semibold">Valid until</label>
            <input type="date" name="valid_until" value="{{ old('valid_until', $quotation->valid_until?->format('Y-m-d')) }}" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
        </div>
        <div>
            <label class="text-sm font-semibold">Status</label>
            <select name="status" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">
                @foreach(\App\Models\WorkshopQuotation::STATUSES as $k => $label)
                <option value="{{ $k }}" @selected(old('status', $quotation->status) === $k)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div>
        <label class="text-sm font-semibold">Notes (shown on the PDF)</label>
        <textarea name="notes" rows="4" maxlength="2000" class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2">{{ old('notes', $quotation->notes) }}</textarea>
    </div>

    <div class="flex flex-wrap gap-3">
        <button class="btn btn-primary">Save quotation</button>
        @if($quotation->exists)
        <a href="{{ route('admin.quotations.pdf', $quotation) }}" class="btn btn-outline">Download PDF</a>
        @endif
    </div>
</form>

@if($quotation->exists && $quotation->status === 'draft')
<form method="POST" action="{{ route('admin.quotations.destroy', $quotation) }}" class="mt-4" onsubmit="return confirm('Delete this draft?')">
    @csrf @method('DELETE')
    <button class="text-sm font-semibold text-red-600">Delete draft</button>
</form>
@endif

<script>
    (function() {
        var rows = document.getElementById('rows');
        document.getElementById('addRow').addEventListener('click', function() {
            var i = rows.children.length;
            var div = document.createElement('div');
            div.className = 'grid grid-cols-12 gap-2';
            div.innerHTML =
                '<input name="items[' + i + '][description]" maxlength="200" placeholder="Description" class="col-span-12 rounded-lg border border-gray-300 px-3 py-2 sm:col-span-7">' +
                '<input type="number" step="0.01" min="0.01" name="items[' + i + '][qty]" placeholder="Qty" class="col-span-5 rounded-lg border border-gray-300 px-3 py-2 sm:col-span-2">' +
                '<input type="number" step="0.01" min="0" name="items[' + i + '][rate]" placeholder="Rate" class="col-span-7 rounded-lg border border-gray-300 px-3 py-2 sm:col-span-3">';
            rows.appendChild(div);
        });
    })();
</script>
@endsection