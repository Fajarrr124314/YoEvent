<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Services\CertificatePdfBuilder;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class CertificateController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->query('q');
        $certificates = collect();

        if ($query) {
            $certificates = Certificate::with(['event', 'participant'])
                ->where('certificate_number', 'like', "%{$query}%")
                ->orWhere('verify_token', 'like', "%{$query}%")
                ->orWhereHas('participant', function ($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                      ->orWhere('email', 'like', "%{$query}%");
                })
                ->orWhereHas('event', function ($q) use ($query) {
                    $q->where('title', 'like', "%{$query}%");
                })
                ->get();
        }

        return view('certificates.search', compact('certificates', 'query'));
    }

    public function verify($token)
    {
        $certificate = Certificate::with(['event', 'participant'])
            ->where('verify_token', $token)
            ->firstOrFail();

        $verifyUrl = route('certificates.verify', $certificate->verify_token);
        $qrCodeSvg = QrCode::size(140)->color(216, 26, 34)->generate($verifyUrl);

        return view('certificates.verify', compact('certificate', 'qrCodeSvg'));
    }

    public function downloadPdf($id, CertificatePdfBuilder $builder)
    {
        $certificate = Certificate::with(['event', 'participant'])
            ->findOrFail($id);

        return $builder->make($certificate)->download($builder->filename($certificate));
    }

    /**
     * Unduh sertifikat lewat token (dipakai di link WhatsApp dan halaman Tiket Saya).
     * Hanya bisa setelah panitia menyimpan desain/pengaturan sertifikat event tersebut.
     */
    public function downloadByToken($token, CertificatePdfBuilder $builder)
    {
        $certificate = Certificate::with(['event', 'participant'])
            ->where('verify_token', $token)
            ->firstOrFail();

        if (!$certificate->event || !$certificate->event->certificate_ready) {
            return redirect()->route('certificates.verify', $certificate->verify_token)
                ->with('info', 'Sertifikat belum bisa diunduh. Panitia masih menyiapkan desainnya.');
        }

        return $builder->make($certificate)->download($builder->filename($certificate));
    }
}
