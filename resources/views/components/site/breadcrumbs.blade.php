@props(['items'])

@php
$list = [];
foreach ($items as $i => [$label, $url]) {
$entry = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $label];
if ($url) {
$entry['item'] = url($url);
}
$list[] = $entry;
}
$schema = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $list];
@endphp

<nav aria-label="Breadcrumb" class="text-sm text-white/70">
    <ol class="flex flex-wrap items-center gap-2">
        @foreach($items as [$label, $url])
        <li class="flex items-center gap-2">
            @if(! $loop->first)<span aria-hidden="true">/</span>@endif
            @if($url)
            <a href="{{ $url }}" class="transition hover:text-white">{{ $label }}</a>
            @else
            <span class="text-white" aria-current="page">{{ $label }}</span>
            @endif
        </li>
        @endforeach
    </ol>
</nav>
<script type="application/ld+json">
    {
        !!json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!
    }
</script>