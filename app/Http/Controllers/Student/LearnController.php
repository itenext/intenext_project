<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Student\Concerns\OwnsEnrollment;
use App\Models\Enrollment;
use App\Models\LearningMaterial;
use App\Support\QuizEngine;
use App\Support\VideoEmbed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LearnController extends Controller
{
    use OwnsEnrollment;

    public function show(Request $request, Enrollment $enrollment, ?LearningMaterial $material = null)
    {
        $enrollment = $this->owned($request, $enrollment);

        if (! $enrollment->isUsable()) {
            return $this->locked($enrollment);
        }

        $course = $enrollment->course;
        $materials = $course->materials()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();

        // A material from another course (or a hidden one) is never shown.
        $current = $material ? $materials->firstWhere('id', $material->id) : $materials->first();
        abort_if($material && ! $current, 404);

        return view('student.learn.show', [
            'enrollment' => $enrollment,
            'course' => $course,
            'materials' => $materials,
            'current' => $current,
            'embed' => $current && $current->type === 'video' ? VideoEmbed::from($current->video_url) : null,
            'quizReady' => QuizEngine::availableCount($course) > 0,
            'attemptsLeft' => $enrollment->attemptsLeft(),
            'hasOpenAttempt' => $enrollment->attempts()->whereNull('submitted_at')->exists(),
        ]);
    }

    /** PDFs live on the private disk and are only handed to the enrolled student. */
    public function download(Request $request, Enrollment $enrollment, LearningMaterial $material)
    {
        $enrollment = $this->owned($request, $enrollment);

        abort_unless($enrollment->isUsable(), 403);
        abort_unless(
            $material->course_id === $enrollment->course_id && $material->is_active && $material->type === 'file',
            404
        );

        $path = (string) $material->file_path;

        abort_unless(
            str_starts_with($path, 'materials/') && ! str_contains($path, '..') && Storage::disk('local')->exists($path),
            404
        );

        return Storage::disk('local')->download($path, (Str::slug($material->title) ?: 'material') . '.pdf', ['X-Content-Type-Options' => 'nosniff']);
    }
}
