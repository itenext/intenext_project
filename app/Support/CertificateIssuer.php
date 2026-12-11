<?php

namespace App\Support;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\QuizAttempt;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class CertificateIssuer
{
    private const ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // 0,O,1,I nahi

    public static function newNumber(): string
    {
        do {
            $code = '';
            for ($i = 0; $i < 8; $i++) {
                $code .= self::ALPHABET[random_int(0, strlen(self::ALPHABET) - 1)];
            }
            $no = 'INX-' . now()->year . '-' . $code;
        } while (Certificate::where('certificate_no', $no)->exists());

        return $no;
    }

    /** Pass hui attempt par certificate banata hai. Pehle se ho to wahi return karta hai. */
    public static function issueFor(QuizAttempt $attempt): ?Certificate
    {
        if (! $attempt->passed) {
            return null;
        }

        $enrollment = Enrollment::find($attempt->enrollment_id);

        return $enrollment ? self::create($enrollment, $attempt->id) : null;
    }

    /** Enrollment mein passed_at set ho to certificate banata hai (attempt row na ho tab bhi). */
    public static function issueForEnrollment(Enrollment $enrollment): ?Certificate
    {
        if (! $enrollment->passed_at) {
            return null;
        }

        $attemptId = QuizAttempt::where('enrollment_id', $enrollment->id)
            ->where('passed', true)->latest('id')->value('id');

        return self::create($enrollment, $attemptId);
    }

    private static function create(Enrollment $enrollment, ?int $attemptId): ?Certificate
    {
        return DB::transaction(function () use ($enrollment, $attemptId) {
            $existing = Certificate::where('student_id', $enrollment->student_id)
                ->where('course_id', $enrollment->course_id)
                ->lockForUpdate()->first();

            if ($existing) {
                return $existing;
            }

            $student = Student::find($enrollment->student_id);
            $course  = Course::find($enrollment->course_id);

            if (! $student || ! $course) {
                return null;
            }

            return Certificate::create([
                'certificate_no'  => self::newNumber(),
                'student_id'      => $student->id,
                'course_id'       => $course->id,
                'quiz_attempt_id' => $attemptId,
                'student_name'    => $student->name,
                'course_title'    => $course->title,
                'issued_on'       => ($enrollment->passed_at ?? now())->toDateString(),
                'status'          => 'valid',
            ]);
        });
    }
}
