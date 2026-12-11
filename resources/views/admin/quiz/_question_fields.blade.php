{{-- $question (may be a new empty model), $idp, $nextOrder --}}
<div class="grid gap-4 sm:grid-cols-12">
    <div class="sm:col-span-12">
        <label for="{{ $idp }}-q" class="field-label">Question *</label>
        <textarea id="{{ $idp }}-q" name="question" rows="2" required maxlength="500" class="field-input">{{ $question->question }}</textarea>
    </div>
    <div class="sm:col-span-9">
        <label for="{{ $idp }}-o" class="field-label">Answer options * (one per line, 2 to 6)</label>
        <textarea id="{{ $idp }}-o" name="options" rows="5" required maxlength="2000" class="field-input">{{ is_array($question->options) ? implode("\n", $question->options) : '' }}</textarea>
    </div>
    <div class="sm:col-span-3">
        <label for="{{ $idp }}-c" class="field-label">Correct answer no. *</label>
        <input id="{{ $idp }}-c" name="correct" type="number" min="1" max="6" required value="{{ $question->exists ? $question->correct_index + 1 : '' }}" class="field-input">
        <p class="mt-1.5 text-xs text-muted">The line number of the right option.</p>
    </div>
    <div class="sm:col-span-9">
        <label for="{{ $idp }}-e" class="field-label">Explanation (shown after the student passes)</label>
        <input id="{{ $idp }}-e" name="explanation" type="text" maxlength="1000" value="{{ $question->explanation }}" class="field-input">
    </div>
    <div class="sm:col-span-3">
        <label for="{{ $idp }}-s" class="field-label">Order</label>
        <input id="{{ $idp }}-s" name="sort_order" type="number" min="0" max="9999" value="{{ $question->exists ? $question->sort_order : $nextOrder }}" class="field-input">
    </div>
    <div class="sm:col-span-12">
        <input type="hidden" name="is_active" value="0">
        <label class="flex items-center gap-2 text-sm font-medium text-ink">
            <input type="checkbox" name="is_active" value="1" @checked($question->exists ? $question->is_active : true) class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-accent">
            Active (can appear in the assessment)
        </label>
    </div>
</div>