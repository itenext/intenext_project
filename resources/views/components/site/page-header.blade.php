@props(['title', 'subtitle' => null, 'breadcrumbs' => []])

<section class="bg-hero relative overflow-hidden text-white">
    <div class="container-x py-14 sm:py-20">
        @if($breadcrumbs)
        <x-site.breadcrumbs :items="$breadcrumbs" />
        @endif

        <h1 class="mt-5 max-w-3xl text-3xl font-extrabold text-white sm:text-5xl">{{ $title }}</h1>

        @if($subtitle)
        <p class="mt-5 max-w-2xl text-base leading-relaxed text-white/80 sm:text-lg">{{ $subtitle }}</p>
        @endif

        @if(isset($actions) && $actions->isNotEmpty())
        <div class="mt-8 flex flex-wrap gap-4">{{ $actions }}</div>
        @endif
    </div>
</section>