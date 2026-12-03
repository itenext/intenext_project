@if($clients->isNotEmpty())
<section class="section">
    <div class="container-x">
        <x-ui.section-heading eyebrow="Our Clients" title="Organisations that trust us" />

        <div class="mt-12 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
            @foreach($clients as $client)
            <div class="reveal flex h-24 items-center justify-center rounded-2xl border border-slate-200/70 bg-white p-4">
                @if($client->logo)
                <img src="{{ asset('storage/' . $client->logo) }}" alt="{{ $client->name }}"
                    loading="lazy" class="max-h-14 w-auto max-w-full object-contain">
                @else
                <span class="text-center text-sm font-semibold text-brand">{{ $client->name }}</span>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif