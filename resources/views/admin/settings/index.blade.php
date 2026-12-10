@extends('layouts.admin')

@section('title', 'Website Settings')
@section('heading', 'Website Settings')

@section('content')
<p class="rounded-xl border p-3 text-sm font-medium {{ $saved ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-amber-200 bg-amber-50 text-amber-800' }}">
    @if($saved)
    These values are saved in the admin panel and are used by the whole website.
    @else
    These values currently come from the <code>.env</code> file. After you press Save, the values on this page are used instead.
    @endif
</p>

<div class="mt-5"><x-admin.errors /></div>

<form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
    @csrf
    @method('PUT')

    <section class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">Contact details</h2>
        <p class="mt-1 text-sm text-muted">Shown in the footer, on the Contact page and in Google's business information. Leave a field empty to hide it.</p>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="phone" class="field-label">Phone</label>
                <input id="phone" name="phone" type="tel" maxlength="20" value="{{ old('phone', $v['phone']) }}" class="field-input">
            </div>
            <div>
                <label for="email" class="field-label">Public email</label>
                <input id="email" name="email" type="email" maxlength="190" value="{{ old('email', $v['email']) }}" class="field-input">
            </div>
            <div>
                <label for="whatsapp" class="field-label">WhatsApp number</label>
                <input id="whatsapp" name="whatsapp" type="text" maxlength="25" value="{{ old('whatsapp', $v['whatsapp']) }}" placeholder="91XXXXXXXXXX" class="field-input">
                <p class="mt-1.5 text-xs text-muted">With country code, no + sign. The green WhatsApp button appears on the site only when this is filled.</p>
            </div>
            <div>
                <label for="notify_email" class="field-label">Enquiry notification email</label>
                <input id="notify_email" name="notify_email" type="email" maxlength="190" value="{{ old('notify_email', $v['notify_email']) }}" class="field-input">
                <p class="mt-1.5 text-xs text-muted">New enquiries are emailed here. Leave empty to turn email alerts off.</p>
            </div>
            <div class="sm:col-span-2">
                <label for="address" class="field-label">Address *</label>
                <textarea id="address" name="address" rows="2" required maxlength="300" class="field-input">{{ old('address', $v['address']) }}</textarea>
            </div>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">Google Map</h2>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="map_embed" class="field-label">Map embed code</label>
                <textarea id="map_embed" name="map_embed" rows="4" maxlength="2000" class="field-input font-mono text-xs">{{ old('map_embed', $v['map_embed']) }}</textarea>
                <p class="mt-1.5 text-xs text-muted">In Google Maps: Share, then Embed a map, then COPY HTML. Paste the whole code here.</p>
            </div>
            <div>
                <label for="geo_lat" class="field-label">Latitude</label>
                <input id="geo_lat" name="geo_lat" type="text" value="{{ old('geo_lat', $v['geo_lat']) }}" class="field-input">
            </div>
            <div>
                <label for="geo_lng" class="field-label">Longitude</label>
                <input id="geo_lng" name="geo_lng" type="text" value="{{ old('geo_lng', $v['geo_lng']) }}" class="field-input">
                <p class="mt-1.5 text-xs text-muted">Used for Google's local business information. Right-click your office in Google Maps to copy these.</p>
            </div>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">Social media</h2>
        <p class="mt-1 text-sm text-muted">Full links, starting with https://. Empty ones are not shown.</p>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            @foreach($social as $name => $key)
            <div>
                <label for="{{ $key }}" class="field-label">{{ $name }}</label>
                <input id="{{ $key }}" name="{{ $key }}" type="url" maxlength="255" value="{{ old($key, $v[$key]) }}" placeholder="https://" class="field-input">
            </div>
            @endforeach
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">Analytics and Search Console</h2>
        <p class="mt-1 text-sm text-muted">These work only on the live website, never on your local copy.</p>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="ga_id" class="field-label">Google Analytics ID</label>
                <input id="ga_id" name="ga_id" type="text" maxlength="30" value="{{ old('ga_id', $v['ga_id']) }}" placeholder="G-XXXXXXXXXX" class="field-input">
            </div>
            <div>
                <label for="gsc_verification" class="field-label">Search Console verification</label>
                <input id="gsc_verification" name="gsc_verification" type="text" maxlength="400" value="{{ old('gsc_verification', $v['gsc_verification']) }}" class="field-input">
                <p class="mt-1.5 text-xs text-muted">Paste the verification code, or the whole meta tag Google gives you.</p>
            </div>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">Footer</h2>
        <div class="mt-5">
            <label for="footer_text" class="field-label">Footer description</label>
            <textarea id="footer_text" name="footer_text" rows="3" maxlength="500" class="field-input">{{ old('footer_text', $v['footer_text']) }}</textarea>
            <p class="mt-1.5 text-xs text-muted">Leave empty to use the standard description.</p>
        </div>
    </section>

    <p class="text-xs text-muted">Email sending passwords (SMTP) are kept in the server's <code>.env</code> file for safety and cannot be changed here.</p>

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="btn btn-primary">Save settings</button>
        <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-muted hover:text-brand">Cancel</a>
    </div>
</form>
@endsection