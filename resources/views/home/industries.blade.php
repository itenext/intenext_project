@if($industries->isNotEmpty())
    <style>
        .ind-card {
            padding: 1.25rem;
        }

        .ind-name {
            min-width: 0;
            overflow-wrap: break-word;
        }

        @media (max-width: 639px) {
            .ind-card {
                flex-direction: column;
                align-items: flex-start;
                gap: .6rem;
                padding: .75rem;
            }

            .ind-name {
                font-size: .8125rem;
                line-height: 1.3;
            }
        }
    </style>
    <section class="section">
        <div class="container-x">
            <x-ui.section-heading eyebrow="Industries We Serve" title="Solutions shaped around your sector"
                text="We work with organisations across education, healthcare, government, commerce and more." />

            <div class="mt-12 grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
                @foreach($industries as $industry)
                    <a href="/industries/{{ $industry->slug }}" class="ind-card card reveal group flex items-center gap-4">
                        <span
                            class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-accent-soft text-accent transition group-hover:bg-brand group-hover:text-white">
                            <i data-lucide="{{ $industry->icon ?: 'sparkles' }}" class="h-5 w-5"></i>
                        </span>
                        <span class="ind-name text-sm font-semibold text-brand-deep">{{ $industry->name }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif