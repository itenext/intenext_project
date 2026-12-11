@extends('layouts.student')

@section('title', 'Payment receipt | Intenext Solutions')

@section('content')
<x-site.page-header :title="$payment->status === 'paid' ? 'Payment received' : 'Payment'" :subtitle="$payment->course->title"
    :breadcrumbs="[['Home', '/'], ['My Courses', '/student/dashboard'], ['Receipt', null]]" />

<section class="section">
    <div class="container-x">
        <div class="mx-auto max-w-lg space-y-5">
            @if(session('success'))
            <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
            @endif
            @if(session('error'))
            <div role="alert" class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm font-medium text-amber-800">{{ session('error') }}</div>
            @endif

            <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm sm:p-8">
                <h2 class="text-lg font-bold">Payment receipt</h2>

                <dl class="mt-5 space-y-3 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-muted">Program</dt>
                        <dd class="text-right font-semibold text-brand-deep">{{ $payment->course->title }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-muted">Amount</dt>
                        <dd class="font-semibold text-brand-deep">{{ $payment->amount_label }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-muted">Status</dt>
                        <dd class="font-semibold {{ $payment->status === 'paid' ? 'text-emerald-700' : 'text-ink' }}">{{ \App\Models\Payment::STATUSES[$payment->status] ?? $payment->status }}</dd>
                    </div>
                    @if($payment->paid_at)
                    <div class="flex justify-between gap-4">
                        <dt class="text-muted">Date</dt>
                        <dd class="text-ink">{{ $payment->paid_at->format('d M Y, h:i A') }}</dd>
                    </div>
                    @endif
                    @if($payment->razorpay_payment_id)
                    <div class="flex justify-between gap-4">
                        <dt class="text-muted">Payment ID</dt>
                        <dd class="break-all text-right text-ink">{{ $payment->razorpay_payment_id }}</dd>
                    </div>
                    @endif
                    @if($payment->razorpay_order_id)
                    <div class="flex justify-between gap-4">
                        <dt class="text-muted">Order ID</dt>
                        <dd class="break-all text-right text-ink">{{ $payment->razorpay_order_id }}</dd>
                    </div>
                    @endif
                </dl>

                @if($payment->status === 'created')
                <p class="mt-5 rounded-xl bg-surface p-3 text-sm text-muted">
                    This payment is not confirmed yet. If money was deducted, your access appears automatically within a few minutes.
                    If it does not, please <a href="/contact" class="text-accent underline">contact us</a> with the payment ID.
                </p>
                @endif

                <div class="mt-6 flex flex-wrap gap-3">
                    @if($payment->status === 'paid' && $payment->enrollment_id)
                    <a href="{{ route('student.learn', $payment->enrollment_id) }}" class="btn btn-primary">Start learning</a>
                    @endif
                    <a href="{{ route('student.dashboard') }}" class="btn btn-outline">My Courses</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection