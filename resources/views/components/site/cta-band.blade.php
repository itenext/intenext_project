@props([
'title' => 'Let’s Build Something Great Together.',
'text' => 'Tell us about your requirement and our team will get back to you.',
'primaryLabel' => 'Get a Free Consultation',
'primaryUrl' => '/get-a-quote',
'secondaryLabel' => 'Discuss Your Project',
'secondaryUrl' => '/contact',
])

<section class="bg-hero relative overflow-hidden text-white">
    <div class="container-x section text-center">
        <h2 class="mx-auto max-w-3xl text-3xl font-extrabold text-white sm:text-4xl">{{ $title }}</h2>
        <p class="mx-auto mt-5 max-w-2xl text-base text-white/80 sm:text-lg">{{ $text }}</p>
        <div class="mt-8 flex flex-wrap justify-center gap-4">
            <a href="{{ $primaryUrl }}" class="btn btn-light">{{ $primaryLabel }}</a>
            <a href="{{ $secondaryUrl }}" class="btn border border-white/40 text-white hover:bg-white hover:text-brand">{{ $secondaryLabel }}</a>
        </div>
    </div>
</section>