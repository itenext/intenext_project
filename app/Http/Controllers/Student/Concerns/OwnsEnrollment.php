<?php

namespace App\Http\Controllers\Student\Concerns;

use App\Models\Enrollment;
use Illuminate\Http\Request;

trait OwnsEnrollment
{
    /** A student can only ever open their own enrolments. Anyone else's ID gives a 404. */
    protected function owned(Request $request, Enrollment $enrollment): Enrollment
    {
        abort_unless($enrollment->student_id === $request->user('student')->id, 404);

        return $enrollment->loadMissing('course');
    }

    protected function locked(Enrollment $enrollment)
    {
        return response()->view('student.learn.locked', ['enrollment' => $enrollment], 403);
    }
}
