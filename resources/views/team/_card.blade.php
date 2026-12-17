@php
    $linkOk = filled($member->linkedin_url) && \Illuminate\Support\Str::startsWith($member->linkedin_url, ['http://', 'https://']);
    $long = !$lead && mb_strlen((string) $member->bio) > 180;
@endphp

<article class="card reveal tm-card {{ $lead ? 'tm-featured' : '' }}">
    <div class="tm-head">
        @if ($member->photo)
            <img src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->name }}" width="112" height="112"
                loading="lazy" class="tm-av">
        @else
            <span class="tm-av" aria-hidden="true">{{ mb_substr($member->name, 0, 1) }}</span>
        @endif
        <div>
            <h3 class="tm-name">{{ $member->name }}</h3>
            @if ($member->designation)
                <p class="tm-role text-accent">{{ $member->designation }}</p>
            @endif
        </div>
    </div>

    <div class="tm-body">
        @if ($member->bio)
            <p class="tm-bio text-muted {{ $long ? 'is-clamped' : '' }}">{{ $member->bio }}</p>
            @if ($long)
                <button type="button" class="tm-more" aria-expanded="false">Read more</button>
            @endif
        @endif

        @if ($linkOk)
            <a href="{{ $member->linkedin_url }}" target="_blank" rel="noopener noreferrer" class="tm-link">
                LinkedIn
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M7 17 17 7M8 7h9v9" />
                </svg>
            </a>
        @endif
    </div>
</article>