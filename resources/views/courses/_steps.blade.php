@php
$cols = match (count($steps)) {
4 => 'lg:grid-cols-4',
5 => 'lg:grid-cols-5',
default => 'lg:grid-cols-6',
};
@endphp

<div class="container-x">
    <x-ui.section-heading :eyebrow="$eyebrow ?? 'How it works'" :title="$heading" />

    <ol class="mt-10 grid gap-4 sm:grid-cols-2 {{ $cols }}">
        @foreach($steps as $i => $step)
        <li class="reveal flex items-start gap-3 rounded-2xl border border-slate-200/70 bg-white p-4">
            <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand text-sm font-bold text-white">{{ $i + 1 }}</span>
            <span class="pt-1 text-sm font-semibold text-brand-deep">{{ $step }}</span>
        </li>
        @endforeach
    </ol>
</div>