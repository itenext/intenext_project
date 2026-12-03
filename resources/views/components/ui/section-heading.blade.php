@props(['eyebrow' => null, 'title', 'text' => null, 'center' => true])

<div {{ $attributes->class(['max-w-3xl', 'mx-auto text-center' => $center]) }}>
    @if($eyebrow)
    <p class="eyebrow">{{ $eyebrow }}</p>
    @endif
    <h2 class="mt-3 text-3xl font-bold sm:text-4xl">{{ $title }}</h2>
    @if($text)
    <p class="mt-4 text-base leading-relaxed text-muted sm:text-lg">{{ $text }}</p>
    @endif
</div>