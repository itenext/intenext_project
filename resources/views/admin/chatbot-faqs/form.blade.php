@extends('layouts.admin')

@php $editing = $faq->exists; @endphp

@section('title', $editing ? 'Edit FAQ' : 'Add FAQ')
@section('heading', $editing ? 'Edit FAQ' : 'Add FAQ')

@section('content')
<a href="{{ route('admin.chatbot_faqs.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-muted hover:text-brand">
    <i data-lucide="arrow-left" class="h-4 w-4"></i> Back to FAQs
</a>

<div class="mt-5"><x-admin.errors /></div>

<form method="POST" class="space-y-6"
    action="{{ $editing ? route('admin.chatbot_faqs.update', $faq) : route('admin.chatbot_faqs.store') }}">
    @csrf
    @if($editing) @method('PUT') @endif

    <section class="space-y-5 rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <div>
            <label for="question" class="field-label">Question</label>
            <input id="question" name="question" type="text" maxlength="200" required class="field-input"
                value="{{ old('question', $faq->question) }}" placeholder="e.g. What is the fee for a certification course?">
            <p class="mt-1.5 text-xs text-muted">Shown as the button or heading in the chat.</p>
        </div>

        <div>
            <label for="keywords" class="field-label">Keywords</label>
            <textarea id="keywords" name="keywords" rows="3" maxlength="1000" required class="field-input"
                placeholder="fees, fee, price, kitna, cost, certificate course">{{ old('keywords', $faq->keywords) }}</textarea>
            <p class="mt-1.5 text-xs text-muted">Separate with commas. Write the words a visitor would type, in English and Hinglish. The more FAQs share a word, the more careful you should be with it.</p>
        </div>

        <div>
            <label for="answer" class="field-label">Answer</label>
            <textarea id="answer" name="answer" rows="5" maxlength="1500" required class="field-input"
                placeholder="Write the exact answer you want visitors to read.">{{ old('answer', $faq->answer) }}</textarea>
            <p class="mt-1.5 text-xs text-muted">Plain text, up to 1500 characters. Only write facts you are sure about, such as fees, dates and timings.</p>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="link_label" class="field-label">Link button text (optional)</label>
                <input id="link_label" name="link_label" type="text" maxlength="60" class="field-input"
                    value="{{ old('link_label', $faq->link_label) }}" placeholder="View courses">
            </div>
            <div>
                <label for="link_url" class="field-label">Link address (optional)</label>
                <input id="link_url" name="link_url" type="text" maxlength="255" class="field-input"
                    value="{{ old('link_url', $faq->link_url) }}" placeholder="/courses">
            </div>
        </div>

        <div class="grid items-end gap-5 sm:grid-cols-2">
            <div>
                <label for="sort_order" class="field-label">Order</label>
                <input id="sort_order" name="sort_order" type="number" min="0" max="9999" class="field-input"
                    value="{{ old('sort_order', $faq->sort_order) }}">
            </div>
            <label class="flex items-center gap-3 pb-3 text-sm font-semibold text-brand-deep">
                <input type="checkbox" name="is_active" value="1" class="h-4 w-4 rounded border-slate-300"
                    @checked(old('is_active', $faq->is_active))>
                Live on the website
            </label>
        </div>
    </section>

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="btn btn-primary">{{ $editing ? 'Save changes' : 'Create FAQ' }}</button>
        <a href="{{ route('admin.chatbot_faqs.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Cancel</a>
    </div>
</form>

@if($editing && in_array(auth()->user()->role, ['super_admin', 'admin'], true))
<section class="mt-10 rounded-2xl border border-red-200 bg-white p-6 shadow-sm">
    <h2 class="text-lg font-bold text-red-700">Delete FAQ</h2>
    <p class="mt-1 text-sm text-muted">The chatbot will stop answering this question. You can also just switch it to hidden.</p>
    <form method="POST" action="{{ route('admin.chatbot_faqs.destroy', $faq) }}" class="mt-4"
        onsubmit="return confirm('Delete this FAQ permanently? This cannot be undone.');">
        @csrf
        @method('DELETE')
        <button type="submit" class="rounded-full border border-red-200 px-5 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-600 hover:text-white">Delete this FAQ</button>
    </form>
</section>
@endif
@endsection