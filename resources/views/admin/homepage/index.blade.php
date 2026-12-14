@extends('layouts.admin')

@section('title', 'Homepage')
@section('heading', 'Homepage')

@section('content')
<p class="text-sm text-muted">
    Leave any text empty to use the standard text. The About section on the homepage uses the text from
    @if($u = \App\Support\AdminAccess::url('about'))<a href="{{ $u }}" class="font-semibold text-accent hover:underline">About</a>@else About @endif.
</p>

<div class="mt-5"><x-admin.errors /></div>

<form method="POST" action="{{ route('admin.homepage.update') }}" class="space-y-6">
    @csrf
    @method('PUT')

    <section class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">Hero (top of the homepage)</h2>

        <div class="mt-5 space-y-5">
            <div>
                <label for="hero_title" class="field-label">Headline</label>
                <input id="hero_title" name="hero_title" type="text" maxlength="120" value="{{ old('hero_title', $v['hero_title']) }}" class="field-input">
            </div>
            <div>
                <label for="hero_subtitle" class="field-label">Subheading</label>
                <textarea id="hero_subtitle" name="hero_subtitle" rows="2" maxlength="300" class="field-input">{{ old('hero_subtitle', $v['hero_subtitle']) }}</textarea>
            </div>
            <div>
                <label for="hero_text" class="field-label">Supporting text</label>
                <textarea id="hero_text" name="hero_text" rows="2" maxlength="300" class="field-input">{{ old('hero_text', $v['hero_text']) }}</textarea>
            </div>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">Welcome popup</h2>
        <p class="mt-1 text-sm text-muted">
            A short popup with the course categories and popular certification programs. It appears a few seconds after a visitor opens the website,
            and is not shown on course, student, payment, certificate, contact and legal pages.
        </p>

        <div class="mt-5 space-y-5">
            <input type="hidden" name="popup_enabled" value="0">
            <label class="flex items-center gap-3 text-sm font-semibold text-brand-deep">
                <input type="checkbox" name="popup_enabled" value="1"
                    @checked((bool) old('popup_enabled', $popup['enabled']))
                    class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent">
                Show the welcome popup on the website
            </label>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="popup_delay" class="field-label">Show after (seconds)</label>
                    <input id="popup_delay" name="popup_delay" type="number" min="0" max="30"
                        value="{{ old('popup_delay', $popup['delay']) }}" class="field-input">
                    <p class="mt-1.5 text-xs text-muted">0 to 30. Recommended: 3.</p>
                </div>
                <div>
                    <label for="popup_autoclose" class="field-label">Close by itself after (seconds)</label>
                    <input id="popup_autoclose" name="popup_autoclose" type="number" min="0" max="60"
                        value="{{ old('popup_autoclose', $popup['autoclose']) }}" class="field-input">
                    <p class="mt-1.5 text-xs text-muted">0 means it stays until the visitor closes it. Recommended: 12.</p>
                </div>
                <div>
                    <label for="popup_cooldown" class="field-label">Show again after (hours)</label>
                    <input id="popup_cooldown" name="popup_cooldown" type="number" min="1" max="720"
                        value="{{ old('popup_cooldown', $popup['cooldown']) }}" class="field-input">
                    <p class="mt-1.5 text-xs text-muted">A visitor who saw it will not see it again for this long. Recommended: 24.</p>
                </div>
            </div>

            <p class="text-xs text-muted">
                To test it yourself, open the homepage with <strong>?popup=preview</strong> at the end of the address, for example
                <span class="font-mono">{{ url('/') }}?popup=preview</span>.
            </p>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">Statistics</h2>
        <p class="mt-1 text-sm text-muted">
            Enter only <strong>verified</strong> numbers. A statistic is shown on the website only when it is turned on and has a number.
        </p>

        <div class="mt-5 space-y-4">
            @foreach($stats as $stat)
            <div class="grid items-end gap-4 rounded-xl border border-slate-200/70 bg-surface/50 p-4 sm:grid-cols-12">
                <div class="sm:col-span-4">
                    <label for="stat-label-{{ $stat->id }}" class="field-label">Label</label>
                    <input id="stat-label-{{ $stat->id }}" name="stats[{{ $stat->id }}][label]" type="text" maxlength="60" required
                        value="{{ old("stats.{$stat->id}.label", $stat->label) }}" class="field-input">
                </div>

                <div class="sm:col-span-3">
                    @if($stat->key === 'years')
                    <p class="field-label">Number</p>
                    <p class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-muted">
                        Automatic: {{ max(0, now()->year - $established) }} (since {{ $established }})
                    </p>
                    @else
                    <label for="stat-value-{{ $stat->id }}" class="field-label">Verified number</label>
                    <input id="stat-value-{{ $stat->id }}" name="stats[{{ $stat->id }}][value]" type="number" min="0" max="999999999"
                        value="{{ old("stats.{$stat->id}.value", $stat->value) }}" class="field-input">
                    @endif
                </div>

                <div class="sm:col-span-2">
                    <label for="stat-suffix-{{ $stat->id }}" class="field-label">After number</label>
                    <input id="stat-suffix-{{ $stat->id }}" name="stats[{{ $stat->id }}][suffix]" type="text" maxlength="10"
                        value="{{ old("stats.{$stat->id}.suffix", $stat->suffix) }}" placeholder="+" class="field-input">
                </div>

                <div class="sm:col-span-3">
                    <input type="hidden" name="stats[{{ $stat->id }}][is_active]" value="0">
                    <label class="flex items-center gap-3 pb-3 text-sm font-medium text-ink">
                        <input type="checkbox" name="stats[{{ $stat->id }}][is_active]" value="1"
                            @checked((bool) old("stats.{$stat->id}.is_active", $stat->is_active))
                        class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent">
                        Show on website
                    </label>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">"Why choose Intenext" points</h2>
        <p class="mt-1 text-sm text-muted">Up to 6 points. Fill at least 3, or empty all of them to use the standard points. Empty rows are skipped.</p>

        <div class="mt-5 space-y-4">
            @foreach($why as $i => $row)
            <div class="grid gap-4 rounded-xl border border-slate-200/70 bg-surface/50 p-4 sm:grid-cols-12">
                <div class="sm:col-span-3">
                    <label for="why-icon-{{ $i }}" class="field-label">Icon</label>
                    <select id="why-icon-{{ $i }}" name="why[{{ $i }}][icon]" class="field-input">
                        @foreach($icons as $value => $label)
                        <option value="{{ $value }}" @selected(old("why.{$i}.icon", $row['icon'] ?? 'sparkles' )===$value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-9">
                    <label for="why-title-{{ $i }}" class="field-label">Title</label>
                    <input id="why-title-{{ $i }}" name="why[{{ $i }}][title]" type="text" maxlength="80"
                        value="{{ old("why.{$i}.title", $row['title'] ?? '') }}" class="field-input">
                </div>
                <div class="sm:col-span-12">
                    <label for="why-text-{{ $i }}" class="field-label">Short text</label>
                    <input id="why-text-{{ $i }}" name="why[{{ $i }}][text]" type="text" maxlength="200"
                        value="{{ old("why.{$i}.text", $row['text'] ?? '') }}" class="field-input">
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">Call-to-action band</h2>
        <p class="mt-1 text-sm text-muted">The dark band at the bottom of the homepage and most inner pages.</p>

        <div class="mt-5 space-y-5">
            <div>
                <label for="cta_title" class="field-label">Heading</label>
                <input id="cta_title" name="cta_title" type="text" maxlength="120" value="{{ old('cta_title', $v['cta_title']) }}" class="field-input">
            </div>
            <div>
                <label for="cta_text" class="field-label">Text</label>
                <textarea id="cta_text" name="cta_text" rows="2" maxlength="300" class="field-input">{{ old('cta_text', $v['cta_text']) }}</textarea>
            </div>
        </div>
    </section>

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="btn btn-primary">Save homepage</button>
        <a href="{{ url('/') }}" target="_blank" rel="noopener" class="text-sm font-semibold text-muted hover:text-brand">View homepage</a>
    </div>
</form>
@endsection