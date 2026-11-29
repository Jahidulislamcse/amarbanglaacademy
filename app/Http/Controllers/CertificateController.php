<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    /**
     * Public Verification View for Certificate
     */
    public function verify(Request $request, ?string $certificate_number = null)
    {
        $number = trim($certificate_number ?? $request->query('number', ''));

        if (empty($number)) {
            return view('certificates.verify', [
                'certificate' => null,
                'searched_number' => null,
            ]);
        }

        $certificate = Certificate::with(['user', 'course', 'batch', 'enrollment'])
            ->where('certificate_number', $number)
            ->first();

        if (!$certificate) {
            return response()->view('certificates.verify', [
                'certificate' => null,
                'searched_number' => $number,
            ], 404);
        }

        return view('certificates.verify', [
            'certificate' => $certificate,
            'searched_number' => $number,
        ]);
    }

    /**
     * View Certificate in Landscape Printable Format
     */
    public function show(string $certificate_number)
    {
        $certificate = Certificate::with(['user', 'course', 'batch', 'enrollment'])
            ->where('certificate_number', trim($certificate_number))
            ->where('status', 'issued')
            ->firstOrFail();

        return view('certificates.show', [
            'certificate' => $certificate,
            'autoPrint' => false,
        ]);
    }

    /**
     * Download / Print Certificate Action
     */
    public function download(string $certificate_number)
    {
        $certificate = Certificate::with(['user', 'course', 'batch', 'enrollment'])
            ->where('certificate_number', trim($certificate_number))
            ->where('status', 'issued')
            ->firstOrFail();

        return view('certificates.show', [
            'certificate' => $certificate,
            'autoPrint' => true,
        ]);
    }
}
