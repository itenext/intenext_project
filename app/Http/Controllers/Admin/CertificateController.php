<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Support\CertificatePdf;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $status = $request->query('status');

        $certificates = Certificate::with('student')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('certificate_no', 'like', "%{$q}%")
                        ->orWhere('student_name', 'like', "%{$q}%")
                        ->orWhere('course_title', 'like', "%{$q}%")
                        ->orWhereHas('student', fn($s) => $s->where('email', 'like', "%{$q}%"));
                });
            })
            ->when(in_array($status, ['valid', 'revoked'], true), fn($query) => $query->where('status', $status))
            ->latest('id')->paginate(20)->withQueryString();

        return view('admin.certificates.index', compact('certificates', 'q', 'status'));
    }

    public function download(Certificate $certificate)
    {
        return CertificatePdf::make($certificate)
            ->download('Intenext-Certificate-' . $certificate->certificate_no . '.pdf');
    }

    public function revoke(Request $request, Certificate $certificate)
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:255']]);

        $certificate->update([
            'status' => 'revoked',
            'revoked_reason' => $data['reason'],
            'revoked_at' => now(),
        ]);

        return back()->with('success', "Certificate {$certificate->certificate_no} revoked.");
    }

    public function restore(Certificate $certificate)
    {
        $certificate->update(['status' => 'valid', 'revoked_reason' => null, 'revoked_at' => null]);

        return back()->with('success', "Certificate {$certificate->certificate_no} restored.");
    }

    /** Student ne naam theek karaya ho to certificate par naya naam chhapo (ID wahi rehti hai). */
    public function refreshName(Certificate $certificate)
    {
        $certificate->update([
            'student_name' => $certificate->student->name,
            'course_title' => $certificate->course->title,
        ]);

        return back()->with('success', 'Certificate name and course title updated from current records.');
    }
}
