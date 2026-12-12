@extends('layouts.admin')

@section('title', 'Chatbot FAQs')
@section('heading', 'Chatbot FAQs')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-muted">The chatbot only shows the answers you write here. It never makes up facts such as fees or dates.</p>
    <a href="{{ route('admin.chatbot_faqs.create') }}" class="btn btn-primary !py-2.5">
        <i data-lucide="plus" class="h-4 w-4"></i> Add FAQ
    </a>
</div>

<div class="mt-5 rounded-2xl border border-slate-200/70 bg-white shadow-sm">
    @if($faqs->isEmpty())
    <p class="p-6 text-sm text-muted">No FAQs yet. Add your first question and answer.</p>
    @else
    <div class="overflow-x-auto">
        <table class="w-full min-w-[48rem] text-left text-sm">
            <thead class="bg-surface text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-6 py-3 font-semibold">Question</th>
                    <th class="px-6 py-3 font-semibold">Keywords</th>
                    <th class="px-6 py-3 font-semibold">Status</th>
                    <th class="px-6 py-3 font-semibold">Shown</th>
                    <th class="px-6 py-3 font-semibold">Order</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($faqs as $faq)
                <tr class="hover:bg-surface/60">
                    <td class="px-6 py-3">
                        <a href="{{ route('admin.chatbot_faqs.edit', $faq) }}" class="font-semibold text-brand-deep hover:text-accent">{{ $faq->question }}</a>
                        <p class="mt-0.5 max-w-md text-xs text-muted">{{ \Illuminate\Support\Str::limit($faq->answer, 90) }}</p>
                    </td>
                    <td class="max-w-[16rem] px-6 py-3 text-xs text-ink/70">{{ \Illuminate\Support\Str::limit($faq->keywords, 70) }}</td>
                    <td class="px-6 py-3">
                        @if($faq->is_active)
                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Live</span>
                        @else
                        <span class="inline-flex rounded-full bg-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700">Hidden</span>
                        @endif
                    </td>
                    <td class="px-6 py-3 text-ink/80">{{ $faq->times_shown }}</td>
                    <td class="px-6 py-3 text-ink/80">{{ $faq->sort_order }}</td>
                    <td class="whitespace-nowrap px-6 py-3 text-right">
                        <a href="{{ route('admin.chatbot_faqs.edit', $faq) }}" class="text-sm font-semibold text-accent hover:underline">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

<section class="mt-10">
    <h2 class="text-lg font-bold text-brand-deep">Questions the bot could not answer</h2>
    <p class="mt-1 text-sm text-muted">Visitors typed these and the bot found no match. Add an FAQ for the ones that come up often.</p>

    <div class="mt-4 rounded-2xl border border-slate-200/70 bg-white shadow-sm">
        @if($unanswered->isEmpty())
        <p class="p-6 text-sm text-muted">Nothing here yet.</p>
        @else
        <ul class="divide-y divide-slate-100">
            @foreach($unanswered as $item)
            <li class="flex flex-wrap items-center justify-between gap-3 px-6 py-3">
                <div class="min-w-0">
                    <p class="break-words text-sm font-medium text-ink">{{ $item->text }}</p>
                    <p class="text-xs text-muted">Asked {{ $item->times_asked }} {{ \Illuminate\Support\Str::plural('time', $item->times_asked) }}
                        @if($item->last_asked_at) · last {{ $item->last_asked_at->diffForHumans() }} @endif
                    </p>
                </div>
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.chatbot_faqs.create', ['question' => $item->text]) }}" class="text-sm font-semibold text-accent hover:underline">Add as FAQ</a>
                    <form method="POST" action="{{ route('admin.chatbot_faqs.unanswered.destroy', $item) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm font-semibold text-muted hover:text-red-600">Dismiss</button>
                    </form>
                </div>
            </li>
            @endforeach
        </ul>
        @endif
    </div>
</section>
@endsection