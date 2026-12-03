@props(['action', 'groups', 'districts', 'budgets', 'selectedService' => null, 'submitLabel' => 'Send Enquiry'])

<form method="POST" action="{{ $action }}" class="relative space-y-5">
    @csrf

    {{-- Honeypot: hidden from people, bots tend to fill it. --}}
    <div class="absolute -left-[9999px] h-0 w-0 overflow-hidden" aria-hidden="true">
        <label>Leave this field empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
    </div>

    @if(session('success'))
        <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-700">
            Please correct the highlighted fields and try again.
        </div>
    @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="name" class="field-label">Full Name *</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="120" autocomplete="name" class="field-input">
            @error('name')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="company" class="field-label">Company Name</label>
            <input id="company" name="company" type="text" value="{{ old('company') }}" maxlength="150" autocomplete="organization" class="field-input">
            @error('company')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="email" class="field-label">Email *</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="190" autocomplete="email" class="field-input">
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="phone" class="field-label">Phone Number *</label>
            <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required maxlength="20" autocomplete="tel" class="field-input">
            @error('phone')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="district" class="field-label">District</label>
            <select id="district" name="district" class="field-input">
                <option value="">Select your district</option>
                @foreach($districts as $district)
                    <option value="{{ $district }}" @selected(old('district') === $district)>{{ $district }}</option>
                @endforeach
            </select>
            @error('district')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="service_id" class="field-label">Service Required</label>
            <select id="service_id" name="service_id" class="field-input">
                <option value="">Select a service</option>
                @foreach($groups as $group)
                    @if($group->services->isNotEmpty())
                        <optgroup label="{{ $group->name }}">
                            @foreach($group->services as $service)
                                <option value="{{ $service->id }}" @selected((string) old('service_id', $selectedService) === (string) $service->id)>{{ $service->name }}</option>
                            @endforeach
                        </optgroup>
                    @endif
                @endforeach
            </select>
            @error('service_id')<p class="field-error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <label for="budget" class="field-label">Project Budget (optional)</label>
        <select id="budget" name="budget" class="field-input">
            <option value="">Select a range</option>
            @foreach($budgets as $budget)
                <option value="{{ $budget }}" @selected(old('budget') === $budget)>{{ $budget }}</option>
            @endforeach
        </select>
        @error('budget')<p class="field-error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="message" class="field-label">Message *</label>
        <textarea id="message" name="message" rows="5" required minlength="10" maxlength="3000" class="field-input">{{ old('message') }}</textarea>
        @error('message')<p class="field-error">{{ $message }}</p>@enderror
    </div>

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
        <p class="text-xs text-muted">
            By submitting, you agree to be contacted about your enquiry. See our
            <a href="/privacy-policy" class="font-medium text-accent underline">Privacy Policy</a>.
        </p>
    </div>
</form>