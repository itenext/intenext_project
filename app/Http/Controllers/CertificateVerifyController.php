<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;

class CertificateVerifyController extends Controller
{
    private const FORMAT = '/^INX-\d{4}-[A-Z0-9]{8}$/';

    public function index()
    {
        return view('certificates.verify', ['certificate' => null, 'searched' => null]);
    }

    public function lookup(Request $request)
    {
        $data = $request->validate(['number' => ['required', 'string', 'max:30']]);
        $number = strtoupper(trim($data['number']));

        if (! preg_match(self::FORMAT, $number)) {
            return back()->withInput()->withErrors(['number' => 'Please enter a valid certificate ID, e.g. INX-2026-K7M3Q9XR.']);
        }

        return redirect()->route('certificates.verify', $number);
    }

    public function show(string $number)
    {
        $number = strtoupper(trim($number));
        $certificate = preg_match(self::FORMAT, $number)
            ? Certificate::where('certificate_no', $number)->first()
            : null;

        return view('certificates.verify', ['certificate' => $certificate, 'searched' => $number]);
    }
}
