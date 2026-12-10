@props(['name' => 'image', 'label' => 'Image', 'current' => null, 'removeName' => null, 'help' => null])

<div>
    <label for="{{ $name }}" class="field-label">{{ $label }}</label>

    @if($current)
    <div class="mb-3 flex items-center gap-4 rounded-xl border border-slate-200/70 bg-surface p-3">
        <img src="{{ asset('storage/' . $current) }}" alt="Current image" class="h-16 w-16 rounded-lg bg-white object-contain">
        @if($removeName)
        <label class="flex items-center gap-2 text-sm text-muted">
            <input type="checkbox" name="{{ $removeName }}" value="1" class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent">
            Remove current image
        </label>
        @endif
    </div>
    @endif

    <input id="{{ $name }}" name="{{ $name }}" type="file"
        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="field-input !py-2.5">

    @if($help)<p class="mt-1.5 text-xs text-muted">{{ $help }}</p>@endif
    @error($name)<p class="field-error">{{ $message }}</p>@enderror
</div>