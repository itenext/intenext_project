@if($testimonials->isNotEmpty())
<section class="section bg-surface">
    <div class="container-x">
        <x-ui.section-heading eyebrow="Testimonials" title="What our clients say" />

        <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($testimonials as $testimonial)
            <figure class="card reveal flex flex-col">
                <i data-lucide="quote" class="h-8 w-8 text-accent"></i>

                @if($testimonial->rating)
                <div class="mt-3 flex gap-1" aria-label="Rated {{ $testimonial->rating }} out of 5">
                    @for($i = 0; $i < $testimonial->rating; $i++)
                        <i data-lucide="star" class="h-4 w-4 fill-current text-amber-500"></i>
                        @endfor
                </div>
                @endif

                <blockquote class="mt-4 flex-1 text-sm leading-relaxed text-ink/80">{{ $testimonial->content }}</blockquote>

                <figcaption class="mt-6 border-t border-slate-200/70 pt-4">
                    <p class="font-semibold text-brand-deep">{{ $testimonial->author_name }}</p>
                    @if($testimonial->designation || $testimonial->company)
                    <p class="text-xs text-muted">{{ collect([$testimonial->designation, $testimonial->company])->filter()->implode(', ') }}</p>
                    @endif
                </figcaption>
            </figure>
            @endforeach
        </div>
    </div>
</section>
@endif