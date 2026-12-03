@if($stats->isNotEmpty())
<section class="border-b border-slate-200/70 bg-white">
    <div class="container-x flex flex-wrap items-center justify-center gap-x-20 gap-y-8 py-10 text-center">
        @foreach($stats as $stat)
        <div class="reveal">
            <p class="font-display text-4xl font-extrabold text-brand sm:text-5xl">
                <span data-count="{{ $stat->display_value }}">{{ $stat->display_value }}</span>{{ $stat->suffix }}
            </p>
            <p class="mt-1 text-sm font-medium text-muted">{{ $stat->label }}</p>
        </div>
        @endforeach
    </div>
</section>
@endif