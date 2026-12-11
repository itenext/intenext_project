<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\LearningMaterial;
use App\Support\Activity;
use App\Support\VideoEmbed;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class MaterialController extends Controller
{
    public function index(): View
    {
        return view('admin.materials.index', [
            'courses' => Course::ofType('certification')
                ->withCount(['materials', 'questions'])
                ->ordered()
                ->get(),
        ]);
    }

    public function show(Course $course): View
    {
        $this->certificationOnly($course);

        return view('admin.materials.show', [
            'course' => $course,
            'materials' => $course->materials()->orderBy('sort_order')->orderBy('id')->get(),
            'nextOrder' => (int) $course->materials()->max('sort_order') + 1,
        ]);
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        $this->certificationOnly($course);
        $data = $this->validated($request, null);

        $path = null;
        $name = null;

        if ($data['type'] === 'file') {
            $path = $request->file('file')->store('materials', 'local'); // private disk, random name
            $name = $this->cleanName($request->file('file')->getClientOriginalName());
        }

        $material = $course->materials()->create([
            'title' => $data['title'],
            'type' => $data['type'],
            'body' => $data['body'] ?? null,
            'video_url' => $data['type'] === 'video' ? $data['video_url'] : null,
            'file_path' => $path,
            'file_name' => $name,
            'sort_order' => $data['sort_order'],
            'is_active' => $data['is_active'],
        ]);

        Activity::log('material_created', "Added material \"{$material->title}\" to {$course->title}", $material);

        return back()->with('success', 'Material added.');
    }

    public function update(Request $request, Course $course, LearningMaterial $material): RedirectResponse
    {
        $this->certificationOnly($course);
        abort_unless($material->course_id === $course->id, 404);

        $data = $this->validated($request, $material);

        $oldPath = $material->file_path;
        $path = null;
        $name = null;

        if ($data['type'] === 'file') {
            if ($request->hasFile('file')) {
                $path = $request->file('file')->store('materials', 'local');
                $name = $this->cleanName($request->file('file')->getClientOriginalName());
            } else {
                $path = $oldPath;
                $name = $material->file_name;
            }
        }

        $material->update([
            'title' => $data['title'],
            'type' => $data['type'],
            'body' => $data['body'] ?? null,
            'video_url' => $data['type'] === 'video' ? $data['video_url'] : null,
            'file_path' => $path,
            'file_name' => $name,
            'sort_order' => $data['sort_order'],
            'is_active' => $data['is_active'],
        ]);

        // The old PDF is removed only after the new data is saved.
        if ($oldPath && $oldPath !== $path) {
            Storage::disk('local')->delete($oldPath);
        }

        Activity::log('material_updated', "Updated material \"{$material->title}\" of {$course->title}", $material);

        return back()->with('success', 'Material saved.');
    }

    public function destroy(Course $course, LearningMaterial $material): RedirectResponse
    {
        $this->certificationOnly($course);
        abort_unless($material->course_id === $course->id, 404);

        $title = $material->title;
        $material->delete(); // the model also deletes the PDF from the private disk

        Activity::log('material_deleted', "Deleted material \"{$title}\" of {$course->title}");

        return back()->with('success', 'Material deleted.');
    }

    private function certificationOnly(Course $course): void
    {
        abort_unless($course->type === 'certification', 404);
    }

    private function cleanName(string $original): string
    {
        return (Str::slug(Str::limit(pathinfo($original, PATHINFO_FILENAME), 80, '')) ?: 'material') . '.pdf';
    }

    private function validated(Request $request, ?LearningMaterial $material): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'type' => ['required', Rule::in(array_keys(LearningMaterial::TYPES))],
            'body' => ['nullable', 'string', 'max:60000'],
            'video_url' => ['nullable', 'url:https', 'max:255'],
            'file' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'type.in' => 'Please choose one of the listed types.',
            'video_url.url' => 'Enter a full link starting with https://.',
            'file.mimes' => 'The file must be a PDF.',
            'file.max' => 'The PDF must be 10 MB or smaller.',
            'file.uploaded' => 'The PDF could not be uploaded. It may be larger than the server limit.',
        ]);

        if ($data['type'] === 'video' && ! VideoEmbed::from($data['video_url'] ?? null)) {
            throw ValidationException::withMessages(['video_url' => 'Paste a YouTube or Vimeo link (https://...).']);
        }

        if ($data['type'] === 'text' && mb_strlen(trim((string) ($data['body'] ?? ''))) < 20) {
            throw ValidationException::withMessages(['body' => 'Write the lesson text (at least 20 characters).']);
        }

        if ($data['type'] === 'file' && ! $request->hasFile('file') && blank($material?->file_path)) {
            throw ValidationException::withMessages(['file' => 'Choose the PDF file to upload.']);
        }

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
