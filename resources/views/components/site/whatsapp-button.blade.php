@php($wa = preg_replace('/\D/', '', (string) config('intenext.whatsapp')))

@if($wa)
<a href="https://wa.me/{{ $wa }}?text={{ urlencode('Hello Intenext Solutions, I would like to discuss a project.') }}"
    target="_blank" rel="noopener noreferrer" aria-label="Chat with us on WhatsApp"
    class="fixed bottom-5 right-5 z-40 inline-flex h-14 w-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-xl shadow-black/20 transition hover:scale-105">
    <i data-lucide="message-circle" class="h-7 w-7"></i>
</a>
@endif