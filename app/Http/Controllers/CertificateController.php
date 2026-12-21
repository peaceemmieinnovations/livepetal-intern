<?php

namespace App\Http\Controllers;

use App\Models\CourseCertificate;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\View\View;

class CertificateController extends Controller
{
    public function verify(string $uuid): View
    {
        $certificate = CourseCertificate::query()
            ->with(['course', 'user'])
            ->where('uuid', $uuid)
            ->firstOrFail();

        return view('certificates.verify', ['certificate' => $certificate]);
    }

    public function download(string $uuid): Response
    {
        $certificate = CourseCertificate::query()
            ->with(['course', 'user'])
            ->where('uuid', $uuid)
            ->firstOrFail();

        abort_unless(auth()->check() && (auth()->id() === $certificate->user_id || auth()->user()->isStaff()), 403);

        return Pdf::loadView('certificates.pdf', ['certificate' => $certificate])
            ->setPaper('a4', 'landscape')
            ->download('livepetal-certificate-'.$certificate->serial_number.'.pdf');
    }
}
