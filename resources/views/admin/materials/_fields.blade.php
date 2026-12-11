{{-- $material (may be a new empty model), $idp (unique id prefix), $nextOrder --}}
<div class="grid gap-4 sm:grid-cols-12">
    <div class="sm:col-span-6">
        <label for="{{ $idp }}-title" class="field-label">Title *</label>
        <input id="{{ $idp }}-title" name="title" type="text" required maxlength="150" value="{{ $material->title }}" class="field-input">
    </div>
    <div class="sm:col-span-3">
        <label for="{{ $idp }}-type" class="field-label">Type *</label>
        <select id="{{ $idp }}-type" name="type" class="field-input">
            @foreach(\App\Models\LearningMaterial::TYPES as $value => $label)
            <option value="{{ $value }}" @selected(($material->type ?: 'video') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="sm:col-span-3">
        <label for="{{ $idp }}-order" class="field-label">Order</label>
        <input id="{{ $idp }}-order" name="sort_order" type="number" min="0" max="9999" value="{{ $material->exists ? $material->sort_order : $nextOrder }}" class="field-input">
    </div>

    <div class="sm:col-span-12">
        <label for="{{ $idp }}-video" class="field-label">Video link (for "Video link")</label>
        <input id="{{ $idp }}-video" name="video_url" type="url" maxlength="255" value="{{ $material->video_url }}" placeholder="https://www.youtube.com/watch?v=..." class="field-input">
        <p class="mt-1.5 text-xs text-muted">YouTube or Vimeo only. An unlisted video works, and is hidden from the public.</p>
    </div>

    <div class="sm:col-span-12">
        <label for="{{ $idp }}-body" class="field-label">Text (for "Text lesson", or notes under a video or PDF)</label>
        <textarea id="{{ $idp }}-body" name="body" rows="7" maxlength="60000" class="field-input font-mono">{{ $material->body }}</textarea>
        <p class="mt-1.5 text-xs text-muted">Formatting: <code>## Heading</code>, <code>**bold**</code>, <code>- list item</code>. HTML is not allowed.</p>
    </div>

    <div class="sm:col-span-12">
        <label for="{{ $idp }}-file" class="field-label">PDF file (for "PDF file")</label>
        @if($material->file_path)
        <p class="mb-2 text-xs text-muted">Current file: <strong>{{ $material->file_name }}</strong>. Choose a new one only to replace it.</p>
        @endif
        <input id="{{ $idp }}-file" name="file" type="file" accept=".pdf,application/pdf" class="field-input !py-2.5">
        <p class="mt-1.5 text-xs text-muted">PDF only, up to 10 MB. It is stored privately and never has a public link.</p>
    </div>

    <div class="sm:col-span-12">
        <input type="hidden" name="is_active" value="0">
        <label class="flex items-center gap-2 text-sm font-medium text-ink">
            <input type="checkbox" name="is_active" value="1" @checked($material->exists ? $material->is_active : true) class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent">
            Active (visible to enrolled students)
        </label>
    </div>
</div>