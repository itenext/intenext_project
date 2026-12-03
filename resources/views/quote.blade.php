@extends('layouts.app')

@section('title', 'Get a Quote | Intenext Solutions')
@section('meta_description', 'Request a quote from Intenext Solutions for software development, websites, digital marketing and IT solutions in Bihar.')

@section('content')
<x-site.page-header title="Get a Quote"
    subtitle="Share your requirement and budget range. Our team will review it and get back to you."
    :breadcrumbs="[['Home', '/'], ['Get a Quote', null]]" />

<section class="section">
    <div class="container-x">
        <div class="mx-auto max-w-3xl rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-2xl font-bold">Tell us about your project</h2>
            <p class="mb-6 mt-2 text-sm text-muted">Fields marked * are required.</p>
            <x-form.enquiry-form :action="route('quote.store')" :groups="$groups"
                :districts="$districts" :budgets="$budgets" :selected-service="$selectedService"
                submit-label="Request a Quote" />
        </div>
    </div>
</section>
@endsection