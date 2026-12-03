<a href="{{ route('events.show', $event->slug) }}" class="card reveal group overflow-hidden !p-0">
    @if($event->image)
    <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}"
        width="640" height="400" loading="lazy" class="aspect-[16/10] w-full object-cover">
    @else
    <div class="aspect-[16/10] w-full bg-hero"></div>
    @endif
    <div class="p-6">
        <p class="text-xs font-semibold uppercase tracking-wider text-accent">
            {{ $event->start_date ? $event->start_date->format('d M Y') : 'Date to be announced' }}
        </p>
        <h3 class="mt-2 text-lg font-bold">{{ $event->title }}</h3>
        @if($event->venue)
        <p class="mt-1 text-sm text-muted">{{ $event->venue }}</p>
        @endif
        @if($event->brand)
        <p class="mt-2 text-xs font-medium text-muted">{{ $event->brand->name }}</p>
        @endif
    </div>
</a>