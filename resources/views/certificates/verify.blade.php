@extends('layouts.app')

@section('title', 'Verify Certificate | Intenext Solutions')
@push('head')
<meta name="robots" content="noindex,follow">
@endpush

@section('content')
<x-site.page-header title="Verify a Certificate" subtitle="Check that an Intenext certificate is genuine"
    :breadcrumbs="[['Home', '/'], ['Verify Certificate', null]]" />

<section class="section">
    <div class="container-x">
        <div class="mx-auto max-w-2xl">
            <p class="text-muted">Enter the certificate ID printed on the certificate (or scan its QR code).</p>

            <form method="POST" action="{{ route('certificates.verify.lookup') }}" class="mt-6 flex flex-col gap-3 sm:flex-row">
                @csrf
                <input type="text" name="number" value="{{ old('number', $searched) }}" maxlength="30"
                    placeholder="INX-2026-K7M3Q9XR"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 uppercase focus:border-brand focus:outline-none" required>
                <button type="submit" class="btn btn-primary">Verify</button>
            </form>
            @error('number') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror

            @if($searched !== null)
            <div class="mt-8">
                @if(! $certificate)
                <div class="rounded-xl border border-red-200 bg-red-50 p-6">
                    <p class="font-semibold text-red-700">Certificate not found</p>
                    <p class="mt-1 text-sm text-red-700">No certificate matches <b>{{ $searched }}</b>. Please check the ID and try again.</p>
                </div>
                @elseif(! $certificate->isValid())
                <div class="rounded-xl border border-amber-200 bg-amber-50 p-6">
                    <p class="font-semibold text-amber-800">This certificate has been revoked</p>
                    <p class="mt-1 text-sm text-amber-800">Certificate ID: {{ $certificate->certificate_no }}</p>
                </div>
                @else
                <div class="rounded-xl border border-green-200 bg-green-50 p-6">
                    <p class="text-lg font-semibold text-green-700">&#10003; Valid certificate</p>
                    <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="text-muted">Name</dt>
                            <dd class="font-semibold text-ink">{{ $certificate->student_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-muted">Program</dt>
                            <dd class="font-semibold text-ink">{{ $certificate->course_title }}</dd>
                        </div>
                        <div>
                            <dt class="text-muted">Issue date</dt>
                            <dd class="font-semibold text-ink">{{ $certificate->issued_on->format('d F Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-muted">Certificate ID</dt>
                            <dd class="font-semibold text-ink">{{ $certificate->certificate_no }}</dd>
                        </div>
                    </dl>
                    <p class="mt-4 text-xs text-muted">Issued by {{ config('certificate.company') }}.</p>
                </div>
                @endif
            </div>
            @endif
        </div>
    </div>
</section>
@endsection