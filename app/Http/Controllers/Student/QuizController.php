<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Student\Concerns\OwnsEnrollment;
use App\Models\Enrollment;
use App\Models\QuizAttempt;
use App\Support\QuizEngine;
use Illuminate\Http\Request;
use RuntimeException;

class QuizController extends Controller
{
    use OwnsEnrollment;

    public function intro(Request $request, Enrollment $enrollment)
    {
        $enrollment = $this->owned($request, $enrollment);

        if (! $enrollment->isUsable()) {
            return $this->locked($enrollment);
        }

        $course = $enrollment->course;

        return view('student.quiz.intro', [
            'enrollment' => $enrollment,
            'course' => $course,
            'perAttempt' => QuizEngine::perAttempt($course),
            'attemptsLeft' => $enrollment->attemptsLeft(),
            'past' => $enrollment->attempts()->whereNotNull('submitted_at')->latest('id')->get(),
            'open' => $enrollment->attempts()->whereNull('submitted_at')->latest('id')->first(),
        ]);
    }

    public function start(Request $request, Enrollment $enrollment)
    {
        $enrollment = $this->owned($request, $enrollment);

        try {
            $attempt = QuizEngine::start($enrollment);
        } catch (RuntimeException $e) {
            return redirect()->route('student.quiz', $enrollment)->with('error', $e->getMessage());
        }

        return redirect()->route('student.quiz.attempt', [$enrollment, $attempt]);
    }

    public function attempt(Request $request, Enrollment $enrollment, QuizAttempt $attempt)
    {
        $enrollment = $this->owned($request, $enrollment);
        abort_unless($attempt->enrollment_id === $enrollment->id, 404);

        if ($attempt->submitted_at) {
            return redirect()->route('student.quiz.result', [$enrollment, $attempt]);
        }

        if (! $enrollment->isUsable()) {
            return $this->locked($enrollment);
        }

        $course = $enrollment->course;

        // The time is up: grade what we have (nothing) and show the result.
        if (QuizEngine::isLate($attempt, $course)) {
            QuizEngine::submit($attempt, []);

            return redirect()->route('student.quiz.result', [$enrollment, $attempt]);
        }

        $deadline = QuizEngine::deadline($attempt, $course);

        return view('student.quiz.attempt', [
            'enrollment' => $enrollment,
            'course' => $course,
            'attempt' => $attempt,
            // The correct answers are NOT sent to the browser.
            'questions' => collect($attempt->questions)->map(fn($q) => [
                'id' => $q['id'],
                'question' => $q['question'],
                'options' => $q['options'],
            ])->all(),
            'remaining' => $deadline ? max(0, (int) now()->diffInSeconds($deadline, false)) : null,
        ]);
    }

    public function submit(Request $request, Enrollment $enrollment, QuizAttempt $attempt)
    {
        $enrollment = $this->owned($request, $enrollment);
        abort_unless($attempt->enrollment_id === $enrollment->id, 404);
        abort_unless($enrollment->isUsable(), 403);

        $answers = $request->input('answers', []);

        QuizEngine::submit($attempt, is_array($answers) ? $answers : []);

        return redirect()->route('student.quiz.result', [$enrollment, $attempt]);
    }

    public function result(Request $request, Enrollment $enrollment, QuizAttempt $attempt)
    {
        $enrollment = $this->owned($request, $enrollment);
        abort_unless($attempt->enrollment_id === $enrollment->id, 404);

        if (! $attempt->submitted_at) {
            return redirect()->route('student.quiz.attempt', [$enrollment, $attempt]);
        }

        return view('student.quiz.result', [
            'enrollment' => $enrollment,
            'course' => $enrollment->course,
            'attempt' => $attempt,
            'attemptsLeft' => $enrollment->attemptsLeft(),
        ]);
    }
}
