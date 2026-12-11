<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Support\Activity;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $q = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $status = is_string($request->query('status')) ? $request->query('status') : '';
        $like = '%' . addcslashes($q, '%_\\') . '%';

        $students = Student::query()
            ->withCount('enrollments')
            ->when($q !== '', fn($query) => $query->where(
                fn($w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like)->orWhere('phone', 'like', $like)
            ))
            ->when($status === 'active', fn($query) => $query->where('is_active', true))
            ->when($status === 'inactive', fn($query) => $query->where('is_active', false))
            ->latest('id')
            ->paginate(25)
            ->withQueryString();

        return view('admin.students.index', [
            'students' => $students,
            'q' => $q,
            'status' => $status,
            'total' => Student::count(),
        ]);
    }

    public function toggle(Student $student): RedirectResponse
    {
        $student->update(['is_active' => ! $student->is_active]);

        Activity::log($student->is_active ? 'student_activated' : 'student_deactivated', ($student->is_active ? 'Activated' : 'Deactivated') . " student {$student->email}", $student);

        return back()->with('success', $student->is_active ? 'Student activated.' : 'Student deactivated. They are signed out on their next click.');
    }
}
