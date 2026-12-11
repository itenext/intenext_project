<?php

namespace App\Support;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class QuizEngine
{
    /** Extra seconds allowed after the time limit, for slow connections. */
    public const GRACE_SECONDS = 60;

    /** Active questions that are complete (2 to 6 options and a valid correct answer). */
    public static function pool(Course $course)
    {
        return QuizQuestion::where('course_id', $course->id)
            ->where('is_active', true)
            ->get()
            ->filter(fn($q) => is_array($q->options)
                && count($q->options) >= 2
                && count($q->options) <= 6
                && $q->correct_index >= 0
                && $q->correct_index < count($q->options))
            ->values();
    }

    public static function availableCount(Course $course): int
    {
        return self::pool($course)->count();
    }

    /** How many questions one attempt will have. */
    public static function perAttempt(Course $course): int
    {
        $available = self::availableCount($course);

        return $course->quiz_question_count ? min($course->quiz_question_count, $available) : $available;
    }

    public static function deadline(QuizAttempt $attempt, Course $course): ?Carbon
    {
        return $course->quiz_time_limit_minutes
            ? $attempt->started_at->copy()->addMinutes($course->quiz_time_limit_minutes)
            : null;
    }

    public static function isLate(QuizAttempt $attempt, Course $course): bool
    {
        $deadline = self::deadline($attempt, $course);

        return $deadline !== null && now()->greaterThan($deadline->copy()->addSeconds(self::GRACE_SECONDS));
    }

    /** Opens a new attempt, or returns the one already in progress. */
    public static function start(Enrollment $enrollment): QuizAttempt
    {
        return DB::transaction(function () use ($enrollment) {
            $locked = Enrollment::query()->whereKey($enrollment->id)->lockForUpdate()->firstOrFail();
            $locked->load('course');
            $course = $locked->course;

            if (! $locked->isUsable()) {
                throw new RuntimeException('Your access to this course is not active.');
            }

            $open = $locked->attempts()->whereNull('submitted_at')->latest('id')->first();

            if ($open) {
                if (! self::isLate($open, $course)) {
                    return $open;
                }

                // Time ran out without submitting: that attempt counts, with no answers.
                self::finish($open, $locked, $course, [], true);
                $locked->refresh();
            }

            if ($locked->passed_at) {
                throw new RuntimeException('You have already passed this assessment.');
            }

            $max = $course->quiz_max_attempts;
            if ($max !== null && $locked->attempts()->count() >= $max) {
                throw new RuntimeException('You have used all your attempts for this assessment.');
            }

            $pool = self::pool($course);
            if ($pool->isEmpty()) {
                throw new RuntimeException('The assessment for this course is not ready yet.');
            }

            $take = $course->quiz_question_count ? min($course->quiz_question_count, $pool->count()) : $pool->count();

            $snapshot = $pool->shuffle()->take($take)->values()->map(fn($q) => [
                'id' => $q->id,
                'question' => $q->question,
                'options' => array_values($q->options),
                'correct_index' => (int) $q->correct_index,
                'explanation' => $q->explanation,
            ])->all();

            return QuizAttempt::create([
                'enrollment_id' => $locked->id,
                'questions' => $snapshot,
                'total' => count($snapshot),
                'started_at' => now(),
            ]);
        });
    }

    /** Grades an attempt on the server. Safe to call twice: a graded attempt is returned unchanged. */
    public static function submit(QuizAttempt $attempt, array $rawAnswers): QuizAttempt
    {
        return DB::transaction(function () use ($attempt, $rawAnswers) {
            $locked = QuizAttempt::query()->whereKey($attempt->id)->lockForUpdate()->firstOrFail();

            if ($locked->submitted_at) {
                return $locked;
            }

            $enrollment = Enrollment::query()->whereKey($locked->enrollment_id)->lockForUpdate()->firstOrFail();
            $enrollment->load('course');

            return self::finish($locked, $enrollment, $enrollment->course, $rawAnswers, self::isLate($locked, $enrollment->course));
        });
    }

    private static function finish(QuizAttempt $attempt, Enrollment $enrollment, Course $course, array $rawAnswers, bool $late): QuizAttempt
    {
        $questions = $attempt->questions ?? [];
        $answers = [];

        // Answers that arrive after the time limit (plus grace) are ignored.
        if (! $late) {
            foreach ($questions as $q) {
                $given = $rawAnswers[$q['id']] ?? null;

                if (is_scalar($given) && ctype_digit((string) $given) && (int) $given < count($q['options'])) {
                    $answers[$q['id']] = (int) $given;
                }
            }
        }

        $correct = 0;
        foreach ($questions as $q) {
            if (($answers[$q['id']] ?? null) === (int) $q['correct_index']) {
                $correct++;
            }
        }

        $total = count($questions);
        $score = $total > 0 ? intdiv($correct * 100, $total) : 0;
        $passed = $total > 0 && $score >= (int) $course->pass_percentage;

        $attempt->forceFill([
            'answers' => $answers,
            'correct_count' => $correct,
            'total' => $total,
            'score_percent' => $score,
            'passed' => $passed,
            'submitted_at' => now(),
        ])->save();

        if ($passed && ! $enrollment->passed_at) {
            $enrollment->passed_at = now();
        }
        $enrollment->best_score = max((int) $enrollment->best_score, $score);
        $enrollment->save();

        return $attempt;
    }
}
