@extends('layouts.student')

@section('title', 'Buy ' . $course->title . ' | Intenext Solutions')

@section('content')
<x-site.page-header :title="'Buy: ' . $course->title" subtitle="Review your order and pay securely online."
    :breadcrumbs="[['Home', '/'], ['Courses & Programs', '/courses'], ['Certification Programs', '/courses/certification'], [$course->title, $course->url()], ['Buy', null]]" />

<section class="section">
    <div class="container-x">
        <div class="mx-auto max-w-2xl space-y-5">

            @if($test)
            <p class="rounded-xl border border-amber-200 bg-amber-50 p-3 text-sm font-semibold text-amber-800">Test mode: no real money is charged.</p>
            @endif
            @if(session('error'))
            <div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-700">{{ session('error') }}</div>
            @endif

            <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm sm:p-8">
                <h2 class="text-lg font-bold">Your order</h2>

                <dl class="mt-5 space-y-3 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-muted">Program</dt>
                        <dd class="text-right font-semibold text-brand-deep">{{ $course->title }}</dd>
                    </div>
                    @if($course->duration)
                    <div class="flex justify-between gap-4">
                        <dt class="text-muted">Duration</dt>
                        <dd class="font-semibold text-brand-deep">{{ $course->duration }}</dd>
                    </div>
                    @endif
                    <div class="flex justify-between gap-4">
                        <dt class="text-muted">Account</dt>
                        <dd class="text-right text-ink">{{ $student->name }}<br><span class="text-xs text-muted">{{ $student->email }}</span></dd>
                    </div>
                    <div class="flex justify-between gap-4 border-t border-slate-200 pt-3">
                        <dt class="font-semibold text-brand-deep">Total</dt>
                        <dd class="text-right">
                            <span class="font-display text-2xl font-extrabold text-brand-deep">{{ $course->fee_label }}</span>
                            @if($course->fee_note)<br><span class="text-xs text-muted">{{ $course->fee_note }}</span>@endif
                        </dd>
                    </div>
                </dl>

                @if($hadAccess)
                <p class="mt-5 rounded-xl bg-surface p-3 text-sm text-muted">Your earlier access to this program has ended. Paying again restores it.</p>
                @endif

                @if($available)
                <form method="POST" action="{{ route('courses.certification.order', $course->slug) }}" class="mt-6">
                    @csrf

                    <label class="flex items-start gap-3 text-sm text-ink">
                        <input type="checkbox" name="terms" value="1" required class="mt-0.5 h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent">
                        <span>
                            I agree to the <a href="/terms-and-conditions" target="_blank" rel="noopener" class="font-medium text-accent underline">Terms &amp; Conditions</a>
                            and <a href="/privacy-policy" target="_blank" rel="noopener" class="font-medium text-accent underline">Privacy Policy</a>,
                            and I understand that <strong>the fee is non-refundable</strong>.
                        </span>
                    </label>
                    @error('terms')<p class="field-error">{{ $message }}</p>@enderror

                    <button type="submit" class="btn btn-primary mt-6 w-full">Pay {{ $course->fee_label }} securely</button>
                    <p class="mt-3 text-center text-xs text-muted">Payment is processed by Razorpay. We never see or store your card details.</p>
                </form>
                @else
                <p class="mt-6 rounded-xl bg-surface p-4 text-sm font-semibold text-muted">Online payment is not available right now. Please <a href="/contact" class="text-accent underline">contact us</a>.</p>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection