<form id="newsletter" method="POST" action="{{ route('newsletter.store') }}" {{ $attributes->class('relative') }}>
    @csrf

    <div class="absolute -left-[9999px] h-0 w-0 overflow-hidden" aria-hidden="true">
        <label>Leave this field empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
    </div>

    <label for="newsletter-email" class="sr-only">Email address</label>
    <div class="flex gap-2">
        <input id="newsletter-email" name="email" type="email" required maxlength="190" autocomplete="email"
            placeholder="Your email address" value="{{ old('email') }}"
            class="field-input !py-2.5">
        <button type="submit" class="btn btn-light !px-4 !py-2.5">Subscribe</button>
    </div>

    @if(isset($errors) && $errors->newsletter->has('email'))
    <p class="mt-2 text-xs font-medium text-red-300">{{ $errors->newsletter->first('email') }}</p>
    @endif

    @if(session('newsletter'))
    <p role="status" class="mt-2 text-xs font-medium text-emerald-300">{{ session('newsletter') }}</p>
    @endif
</form>