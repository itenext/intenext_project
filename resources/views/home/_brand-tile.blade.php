@php
$meta = collect([$brand->category, $brand->relationship_label])->filter()->implode(' · ');
$desc = \Illuminate\Support\Str::limit(strip_tags((string) $brand->short_description), 140);
@endphp
<a href="/brands/{{ $brand->slug }}" data-brand-tile
    data-name="{{ $brand->name }}" data-meta="{{ $meta }}" data-desc="{{ $desc }}"
    data-url="{{ $brand->website_url }}" data-href="/brands/{{ $brand->slug }}"
    @if($hidden) tabindex="-1" @endif
    class="flex h-24 w-44 shrink-0 items-center justify-center rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm transition duration-300 hover:z-10 hover:scale-105 hover:border-accent hover:shadow-lg hover:shadow-brand/15 focus-visible:scale-105 focus-visible:border-accent focus-visible:outline-none sm:h-28 sm:w-52">
    @if($brand->logo)
    <img src="{{ asset('storage/' . $brand->logo) }}" alt="{{ $hidden ? '' : $brand->name . ' logo' }}"
        width="160" height="80" decoding="async"
        class="max-h-14 w-auto max-w-full object-contain sm:max-h-16"
        onerror="this.style.display='none';this.nextElementSibling.classList.remove('hidden')">
    <span class="hidden text-center font-display text-base font-bold text-brand-deep">{{ $brand->name }}</span>
    @else
    <span class="text-center font-display text-base font-bold text-brand-deep">{{ $brand->name }}</span>
    @endif
</a>