<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Support\CertificatePdf;
use Illuminate\Support\Facades\Auth;

class CertificateController extends Controller
{
    public function index()
    {
        $certificates = Certificate::where('student_id', Auth::guard('student')->id())
            ->latest('issued_on')->get();

        return view('student.certificates.index', compact('certificates'));
    }

    public function download(Certificate $certificate)
    {
        abort_unless($certificate->student_id === Auth::guard('student')->id(), 404);

        if (! $certificate->isValid()) {
            return redirect()->route('student.certificates.index')
                ->with('error', 'This certificate has been revoked and cannot be downloaded.');
        }

        return CertificatePdf::make($certificate)
            ->download('Intenext-Certificate-' . $certificate->certificate_no . '.pdf');
    }
}
