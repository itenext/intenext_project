@if($projects->isNotEmpty())
<section class="section bg-surface">
    <div class="container-x">
        <x-ui.section-heading eyebrow="Featured Portfolio" title="Work we are proud of"
            text="A selection of projects delivered for organisations across Bihar." />

        <div class="hs-scroll mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($projects as $project)
            <a href="/portfolio/{{ $project->slug }}" class="card reveal group overflow-hidden !p-0">
                @if($project->thumbnail)
                <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}"
                    width="640" height="400" loading="lazy" class="aspect-[16/10] w-full object-cover">
                @else
                <div class="aspect-[16/10] w-full bg-hero"></div>
                @endif
                <div class="p-6">
                    @if($project->category)
                    <p class="eyebrow">{{ $project->category->name }}</p>
                    @endif
                    <h3 class="mt-2 text-lg font-bold">{{ $project->title }}</h3>
                    @if($project->short_description)
                    <p class="mt-2 text-sm leading-relaxed text-muted">{{ $project->short_description }}</p>
                    @endif
                </div>
            </a>
            @endforeach
        </div>

        <div class="mt-10 text-center">
            <a href="/portfolio" class="btn btn-outline">View Full Portfolio</a>
        </div>
    </div>
</section>
@endif