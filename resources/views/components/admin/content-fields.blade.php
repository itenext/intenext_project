@props([
'item',
'icons',
'editing' => false,
'urlPrefix' => '',
'activeNote' => null,
'descriptionNote' => null,
])

<div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
    <h2 class="text-lg font-bold">Details</h2>

    <div class="mt-5 grid gap-5 sm:grid-cols-2">
        <div>
            <label for="name" class="field-label">Name *</label>
            <input id="name" name="name" type="text" required maxlength="120" value="{{ old('name', $item->name) }}" class="field-input">
        </div>

        <div>
            <label for="slug" class="field-label">URL name</label>
            <input id="slug" name="slug" type="text" maxlength="150" value="{{ old('slug', $editing ? $item->slug : '') }}"
                placeholder="{{ $editing ? '' : 'Created from the name if left empty' }}" class="field-input">
            <p class="mt-1.5 text-xs text-muted">
                Public address: <code>{{ $urlPrefix }}</code>.
                {{ $editing ? 'Changing this changes the web address.' : 'Lowercase letters, numbers and hyphens only.' }}
            </p>
        </div>

        {{ $extra ?? '' }}

        <div>
            <label for="icon" class="field-label">Icon</label>
            <select id="icon" name="icon" class="field-input">
                <option value="">Default (sparkles)</option>
                @foreach($icons as $value => $label)
                <option value="{{ $value }}" @selected(old('icon', $item->icon) === $value)>{{ $label }} ({{ $value }})</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="sort_order" class="field-label">Display order</label>
            <input id="sort_order" name="sort_order" type="number" min="0" max="9999" value="{{ old('sort_order', $item->sort_order) }}" class="field-input">
            <p class="mt-1.5 text-xs text-muted">Lower numbers appear first.</p>
        </div>

        <div class="sm:col-span-2">
            <label for="short_description" class="field-label">Short description</label>
            <textarea id="short_description" name="short_description" rows="3" maxlength="300" class="field-input">{{ old('short_description', $item->short_description) }}</textarea>
            <p class="mt-1.5 text-xs text-muted">Shown on cards and as the page subtitle. Up to 300 characters.</p>
        </div>

        <div class="sm:col-span-2">
            <label for="description" class="field-label">Detailed description (page content)</label>
            <textarea id="description" name="description" rows="14" maxlength="20000" class="field-input font-mono">{{ old('description', $item->description) }}</textarea>
            <p class="mt-1.5 text-xs text-muted">
                Formatting: <code>## Heading</code>, <code>**bold**</code>, <code>- list item</code>, <code>[text](https://link)</code>,
                <code>![alt text](/storage/...)</code> for an image from the Media Library. HTML is not allowed.
            </p>
            @if($descriptionNote)
            <p class="mt-1.5 text-xs font-medium text-amber-700">{{ $descriptionNote }}</p>
            @endif
        </div>
    </div>
</div>

<div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm">
    <h2 class="text-lg font-bold">Image and visibility</h2>

    <div class="mt-5 space-y-5">
        <x-admin.image-field name="image" label="Image" :current="$item->image" remove-name="remove_image"
            help="JPG, PNG or WebP, up to 5 MB. A wide image (about 16:9) looks best. It is optimised automatically and also appears in the Media Library." />

        <div>
            <input type="hidden" name="is_active" value="0">
            <label class="flex items-center gap-3 text-sm font-medium text-ink">
                <input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $item->is_active)) class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent">
                Active (show on the website)
            </label>
            @if($activeNote)
            <p class="mt-1.5 text-xs text-muted">{{ $activeNote }}</p>
            @endif
        </div>
    </div>
</div>

<details class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm" @if($errors->has('meta_title') || $errors->has('meta_description')) open @endif>
    <summary class="cursor-pointer text-lg font-bold">Search engine (SEO)</summary>
    <p class="mt-2 text-sm text-muted">Optional. If left empty, a title and description are created automatically.</p>

    <div class="mt-5 space-y-5">
        <div>
            <label for="meta_title" class="field-label">SEO title</label>
            <input id="meta_title" name="meta_title" type="text" maxlength="160" value="{{ old('meta_title', $item->meta_title) }}" class="field-input">
        </div>
        <div>
            <label for="meta_description" class="field-label">SEO description</label>
            <textarea id="meta_description" name="meta_description" rows="3" maxlength="320" class="field-input">{{ old('meta_description', $item->meta_description) }}</textarea>
        </div>
    </div>
</details>