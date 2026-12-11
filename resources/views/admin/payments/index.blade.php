@extends('layouts.admin')

@section('title', 'Payments')
@section('heading', 'Payments')

@section('content')
<p class="text-sm text-muted">
    Online payments for certification programs. This list is read-only. If a refund is ever given, do it in the Razorpay dashboard:
    a full refund cancels the student's access automatically.
</p>

<div class="mt-5 grid gap-4 sm:grid-cols-2">
    <div class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm">
        <p class="text-sm font-medium text-muted">Paid (matching the filters)</p>
        <p class="mt-1 font-display text-3xl font-extrabold text-brand-deep">{{ \App\Support\Money::inr($paidTotal) ?? '₹0' }}</p>
    </div>
    <div class="rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm">
        <p class="text-sm font-medium text-muted">Paid orders</p>
        <p class="mt-1 font-display text-3xl font-extrabold text-brand-deep">{{ number_format($paidCount) }}</p>
    </div>
</div>

<form method="GET" action="{{ route('admin.payments.index') }}" class="mt-5 grid gap-3 rounded-2xl border border-slate-200/70 bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-5">
    <div class="lg:col-span-2">
        <label for="q" class="field-label">Search</label>
        <input id="q" name="q" type="search" value="{{ $f['q'] }}" placeholder="Student, email, payment or order ID" class="field-input">
    </div>
    <div>
        <label for="course" class="field-label">Program</label>
        <select id="course" name="course" class="field-input">
            <option value="">All</option>
            @foreach($courses as $item)<option value="{{ $item->id }}" @selected($f['course']===(string) $item->id)>{{ $item->title }}</option>@endforeach
        </select>
    </div>
    <div>
        <label for="status" class="field-label">Status</label>
        <select id="status" name="status" class="field-input">
            <option value="">All</option>
            @foreach(\App\Models\Payment::STATUSES as $key => $label)<option value="{{ $key }}" @selected($f['status']===$key)>{{ $label }}</option>@endforeach
        </select>
    </div>
    <div></div>
    <div>
        <label for="from" class="field-label">From</label>
        <input id="from" name="from" type="date" value="{{ $f['from'] }}" class="field-input">
        @error('from')<p class="field-error">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="to" class="field-label">To</label>
        <input id="to" name="to" type="date" value="{{ $f['to'] }}" class="field-input">
        @error('to')<p class="field-error">{{ $message }}</p>@enderror
    </div>
    <div class="flex items-end gap-3 lg:col-span-3">
        <button type="submit" class="btn btn-primary !py-2.5">Apply</button>
        <a href="{{ route('admin.payments.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Reset</a>
        <a href="{{ route('admin.payments.export', request()->query()) }}" class="btn btn-outline ml-auto !py-2.5"><i data-lucide="download" class="h-4 w-4"></i> Export CSV</a>
    </div>
</form>

<div class="mt-5 rounded-2xl border border-slate-200/70 bg-white shadow-sm">
    <div class="border-b border-slate-200/70 p-4 text-sm text-muted sm:px-6">{{ number_format($payments->total()) }} {{ $payments->total() === 1 ? 'payment' : 'payments' }}</div>

    @if($payments->isEmpty())
    <p class="p-6 text-sm text-muted">No payments match these filters.</p>
    @else
    <div class="overflow-x-auto">
        <table class="w-full min-w-[60rem] text-left text-sm">
            <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-6 py-3 font-semibold">Date</th>
                    <th class="px-6 py-3 font-semibold">Student</th>
                    <th class="px-6 py-3 font-semibold">Program</th>
                    <th class="px-6 py-3 font-semibold">Amount</th>
                    <th class="px-6 py-3 font-semibold">Status</th>
                    <th class="px-6 py-3 font-semibold">Razorpay IDs</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 align-top">
                @foreach($payments as $payment)
                <tr class="hover:bg-surface/60">
                    <td class="whitespace-nowrap px-6 py-3 text-muted">{{ ($payment->paid_at ?? $payment->created_at)->format('d M Y, h:i A') }}</td>
                    <td class="px-6 py-3">
                        <p class="font-semibold text-brand-deep">{{ $payment->student?->name }}</p>
                        <p class="text-xs text-muted">{{ $payment->student?->email }}</p>
                    </td>
                    <td class="px-6 py-3 text-ink/85">{{ $payment->course?->title }}</td>
                    <td class="whitespace-nowrap px-6 py-3 font-semibold text-brand-deep">{{ $payment->amount_label }}</td>
                    <td class="px-6 py-3">
                        @php $style = ['paid' => 'bg-emerald-100 text-emerald-700', 'refunded' => 'bg-slate-200 text-slate-700', 'created' => 'bg-amber-100 text-amber-700'][$payment->status] ?? 'bg-slate-100 text-slate-700'; @endphp
                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $style }}">{{ \App\Models\Payment::STATUSES[$payment->status] ?? $payment->status }}</span>
                        @if($payment->failure_reason && $payment->status === 'created')
                        <p class="mt-1 max-w-[14rem] text-xs text-muted">{{ $payment->failure_reason }}</p>
                        @endif
                    </td>
                    <td class="px-6 py-3 text-xs text-muted">
                        <p class="break-all">{{ $payment->razorpay_order_id ?: '—' }}</p>
                        @if($payment->razorpay_payment_id)
                        <p class="mt-1 break-all"><a href="https://dashboard.razorpay.com/app/payments/{{ $payment->razorpay_payment_id }}" target="_blank" rel="noopener" class="font-semibold text-accent hover:underline">{{ $payment->razorpay_payment_id }}</a></p>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="border-t border-slate-200/70 p-4 sm:px-6">{{ $payments->links() }}</div>
    @endif
</div>
@endsection