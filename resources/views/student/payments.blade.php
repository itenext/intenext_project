@extends('layouts.student')

@section('title', 'My Payments | Intenext Solutions')

@section('content')
<x-site.page-header title="My Payments" :breadcrumbs="[['Home', '/'], ['My Courses', '/student/dashboard'], ['Payments', null]]" />

<section class="section">
    <div class="container-x">
        @if($payments->isEmpty())
        <p class="mx-auto max-w-xl text-center text-muted">You have not made any payment yet.</p>
        @else
        <div class="mx-auto max-w-3xl overflow-x-auto rounded-2xl border border-slate-200/70 bg-white shadow-sm">
            <table class="w-full min-w-[34rem] text-left text-sm">
                <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Date</th>
                        <th class="px-5 py-3 font-semibold">Program</th>
                        <th class="px-5 py-3 font-semibold">Amount</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($payments as $payment)
                    <tr>
                        <td class="whitespace-nowrap px-5 py-3 text-muted">{{ ($payment->paid_at ?? $payment->created_at)->format('d M Y') }}</td>
                        <td class="px-5 py-3 font-semibold text-brand-deep">{{ $payment->course->title }}</td>
                        <td class="px-5 py-3 text-ink/85">{{ $payment->amount_label }}</td>
                        <td class="px-5 py-3 text-ink/85">{{ \App\Models\Payment::STATUSES[$payment->status] ?? $payment->status }}</td>
                        <td class="px-5 py-3 text-right"><a href="{{ route('student.payment.receipt', $payment) }}" class="font-semibold text-accent hover:underline">Receipt</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</section>
@endsection