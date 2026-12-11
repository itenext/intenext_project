@extends('layouts.student')

@section('title', 'Complete payment | Intenext Solutions')

@section('content')
<x-site.page-header title="Complete your payment" :subtitle="$payment->course->title"
    :breadcrumbs="[['Home', '/'], ['My Courses', '/student/dashboard'], ['Payment', null]]" />

<section class="section">
    <div class="container-x">
        <div class="mx-auto max-w-lg rounded-2xl border border-slate-200/70 bg-white p-6 text-center shadow-sm sm:p-8">
            @if($test)
            <p class="mb-5 rounded-xl border border-amber-200 bg-amber-50 p-3 text-sm font-semibold text-amber-800">Test mode: no real money is charged.</p>
            @endif
            @if(session('error'))
            <div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 p-3 text-sm font-medium text-red-700">{{ session('error') }}</div>
            @endif

            <p class="text-sm text-muted">Amount to pay</p>
            <p class="font-display text-4xl font-extrabold text-brand-deep">{{ $payment->amount_label }}</p>

            <button id="pay-btn" type="button" class="btn btn-primary mt-6 w-full">Pay now</button>
            <p id="pay-note" role="status" class="mt-4 min-h-[1.25rem] text-sm text-muted">The secure payment window opens automatically.</p>
            <p class="mt-2 text-xs text-muted">Please do not close this page until the payment is confirmed.</p>

            <form id="verify-form" method="POST" action="{{ route('student.payment.verify', $payment) }}" class="hidden">
                @csrf
                <input type="hidden" name="razorpay_payment_id" value="">
                <input type="hidden" name="razorpay_order_id" value="">
                <input type="hidden" name="razorpay_signature" value="">
            </form>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    (function() {
        var options = {
            {
                \
                Illuminate\ Support\ Js::from($options)
            }
        };
        var form = document.getElementById('verify-form');
        var note = document.getElementById('pay-note');

        options.handler = function(response) {
            form.razorpay_payment_id.value = response.razorpay_payment_id;
            form.razorpay_order_id.value = response.razorpay_order_id;
            form.razorpay_signature.value = response.razorpay_signature;
            note.textContent = 'Confirming your payment. Please wait...';
            form.submit();
        };

        options.modal = {
            ondismiss: function() {
                note.textContent = 'The payment window was closed. Press "Pay now" to try again.';
            }
        };

        var rzp = new Razorpay(options);

        rzp.on('payment.failed', function(r) {
            note.textContent = (r && r.error && r.error.description) ? r.error.description : 'The payment failed. Please try again.';
        });

        document.getElementById('pay-btn').addEventListener('click', function(e) {
            e.preventDefault();
            rzp.open();
        });

        window.addEventListener('load', function() {
            setTimeout(function() {
                rzp.open();
            }, 400);
        });
    })();
</script>
@endpush