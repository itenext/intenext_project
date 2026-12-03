@if($blogs->isNotEmpty())
<section class="section">
    <div class="container-x">
        <x-ui.section-heading eyebrow="Blog & Insights" title="Latest insights"
            text="Practical thinking on software, digital marketing and technology for Bihar." />

        <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($blogs as $blog)
            <a href="/blog/{{ $blog->slug }}" class="card reveal group overflow-hidden !p-0">
                @if($blog->featured_image)
                <img src="{{ asset('storage/' . $blog->featured_image) }}" alt="{{ $blog->title }}"
                    width="640" height="400" loading="lazy" class="aspect-[16/10] w-full object-cover">
                @else
                <div class="aspect-[16/10] w-full bg-hero"></div>
                @endif
                <div class="p-6">
                    <p class="text-xs font-medium text-muted">
                        @if($blog->category)<span class="text-accent">{{ $blog->category->name }}</span> &middot; @endif
                        {{ $blog->published_at->format('d M Y') }}
                    </p>
                    <h3 class="mt-2 text-lg font-bold">{{ $blog->title }}</h3>
                    @if($blog->excerpt)
                    <p class="mt-2 text-sm leading-relaxed text-muted">{{ \Illuminate\Support\Str::limit($blog->excerpt, 120) }}</p>
                    @endif
                </div>
            </a>
            @endforeach
        </div>

        <div class="mt-10 text-center">
            <a href="/blog" class="btn btn-outline">Read More Insights</a>
        </div>
    </div>
</section>
@endif