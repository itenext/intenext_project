<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\QuizQuestion;
use App\Support\Activity;
use App\Support\Lists;
use App\Support\QuizEngine;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class QuizController extends Controller
{
    public function index(): View
    {
        $courses = Course::ofType('certification')
            ->withCount(['questions', 'questions as active_questions_count' => fn($q) => $q->where('is_active', true)])
            ->ordered()
            ->get();

        return view('admin.quiz.index', compact('courses'));
    }

    public function show(Course $course): View
    {
        $this->certificationOnly($course);

        return view('admin.quiz.show', [
            'course' => $course,
            'questions' => $course->questions()->orderBy('sort_order')->orderBy('id')->get(),
            'nextOrder' => (int) $course->questions()->max('sort_order') + 1,
            'ready' => QuizEngine::availableCount($course),
        ]);
    }

    public function settings(Request $request, Course $course): RedirectResponse
    {
        $this->certificationOnly($course);

        $data = $request->validate([
            'pass_percentage' => ['required', 'integer', 'between:30,100'],
            'quiz_time_limit_minutes' => ['nullable', 'integer', 'between:5,300'],
            'quiz_max_attempts' => ['nullable', 'integer', 'between:1,20'],
            'quiz_question_count' => ['nullable', 'integer', 'between:1,200'],
        ], [
            'pass_percentage.between' => 'The pass mark must be between 30 and 100 percent.',
            'quiz_time_limit_minutes.between' => 'The time limit must be between 5 and 300 minutes.',
            'quiz_max_attempts.between' => 'Attempts must be between 1 and 20.',
            'quiz_question_count.between' => 'Questions per attempt must be between 1 and 200.',
        ]);

        $course->update([
            'pass_percentage' => (int) $data['pass_percentage'],
            'quiz_time_limit_minutes' => filled($data['quiz_time_limit_minutes'] ?? null) ? (int) $data['quiz_time_limit_minutes'] : null,
            'quiz_max_attempts' => filled($data['quiz_max_attempts'] ?? null) ? (int) $data['quiz_max_attempts'] : null,
            'quiz_question_count' => filled($data['quiz_question_count'] ?? null) ? (int) $data['quiz_question_count'] : null,
        ]);

        Activity::log('quiz_settings_updated', "Updated assessment settings of {$course->title}", $course);

        return redirect()->route('admin.quiz.show', $course)->with('success', 'Assessment settings saved.');
    }

    public function storeQuestion(Request $request, Course $course): RedirectResponse
    {
        $this->certificationOnly($course);
        $data = $this->validatedQuestion($request);

        $question = $course->questions()->create($data);

        Activity::log('quiz_question_created', "Added a question to {$course->title}", $question);

        return redirect(route('admin.quiz.show', $course) . '#questions')->with('success', 'Question added.');
    }

    public function updateQuestion(Request $request, Course $course, QuizQuestion $question): RedirectResponse
    {
        $this->certificationOnly($course);
        abort_unless($question->course_id === $course->id, 404);

        $question->update($this->validatedQuestion($request));

        Activity::log('quiz_question_updated', "Updated a question of {$course->title}", $question);

        return redirect(route('admin.quiz.show', $course) . '#questions')->with('success', 'Question saved.');
    }

    public function destroyQuestion(Course $course, QuizQuestion $question): RedirectResponse
    {
        $this->certificationOnly($course);
        abort_unless($question->course_id === $course->id, 404);

        $question->delete(); // attempts already taken keep their own copy of the questions

        Activity::log('quiz_question_deleted', "Deleted a question of {$course->title}");

        return redirect(route('admin.quiz.show', $course) . '#questions')->with('success', 'Question deleted.');
    }

    private function certificationOnly(Course $course): void
    {
        abort_unless($course->type === 'certification', 404);
    }

    private function validatedQuestion(Request $request): array
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:500'],
            'options' => ['required', 'string', 'max:2000'],
            'correct' => ['required', 'integer', 'between:1,6'],
            'explanation' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'options.required' => 'Write the answer options, one per line.',
            'correct.between' => 'The correct answer must be a number from 1 to 6.',
        ]);

        $options = Lists::parse($data['options'], 'options', 6, 200) ?? [];

        if (count($options) < 2) {
            throw ValidationException::withMessages(['options' => 'Write at least 2 answer options, one per line.']);
        }

        if ((int) $data['correct'] > count($options)) {
            throw ValidationException::withMessages(['correct' => 'The correct answer number must be between 1 and ' . count($options) . '.']);
        }

        return [
            'question' => trim($data['question']),
            'options' => $options,
            'correct_index' => (int) $data['correct'] - 1,
            'explanation' => filled($data['explanation'] ?? null) ? trim($data['explanation']) : null,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
