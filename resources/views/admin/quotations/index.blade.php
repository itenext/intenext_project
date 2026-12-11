@extends('layouts.admin')

@section('content')
<h1 class="text-2xl font-bold text-brand">Quotations</h1>
<p class="mt-1 text-sm text-muted">Nayi quotation banane ke liye Workshop Enquiries mein enquiry kholo aur "Create quotation" dabao.</p>

<form method="GET" class="mt-4 flex flex-wrap gap-3">
    <input name="q" value="{{ $q }}" placeholder="Quotation no. or college" class="w-full rounded-lg border border-gray-300 px-3 py-2 sm:w-64">
    <select name="status" class="rounded-lg border border-gray-300 px-3 py-2">
        <option value="">All statuses</option>
        @foreach(\App\Models\WorkshopQuotation::STATUSES as $k => $label)
        <option value="{{ $k }}" @selected($status===$k)>{{ $label }}</option>
        @endforeach
    </select>
    <button class="btn btn-primary">Filter</button>
</form>

<div class="mt-6 overflow-x-auto rounded-xl border border-gray-200 bg-white">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-left text-muted">
            <tr>
                <th class="p-3">No.</th>
                <th class="p-3">College</th>
                <th class="p-3">Total</th>
                <th class="p-3">Valid until</th>
                <th class="p-3">Status</th>
                <th class="p-3"></th>
            </tr>
        </thead>
        <tbody>
            @forelse($quotations as $q)
            <tr class="border-t border-gray-100">
                <td class="p-3 font-mono">{{ $q->quotation_no }}</td>
                <td class="p-3">{{ $q->enquiry?->college_name }}</td>
                <td class="p-3">{{ \App\Support\Money::inr($q->total) }}</td>
                <td class="p-3">{{ $q->valid_until?->format('d M Y') ?: '-' }}</td>
                <td class="p-3">{{ \App\Models\WorkshopQuotation::STATUSES[$q->status] }}</td>
                <td class="p-3">
                    <div class="flex gap-3">
                        <a href="{{ route('admin.quotations.pdf', $q) }}" class="font-semibold text-brand">PDF</a>
                        <a href="{{ route('admin.quotations.edit', $q) }}" class="font-semibold text-brand">Edit</a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="p-6 text-center text-muted">No quotations yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $quotations->links() }}</div>
@endsection