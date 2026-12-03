<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Event;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

/**
 * Membuat PDF sertifikat. Dipakai unduhan satuan (publik) dan unduhan ZIP massal (admin).
 * Logo dan gambar template disimpan sementara per event, jadi unduhan massal tidak membaca file yang sama berulang kali.
 */
class CertificatePdfBuilder
{
    private ?string $logoBase64 = null;

    /** @var array<int, string|null> */
    private array $templateCache = [];

    public function make(Certificate $certificate)
    {
        $event = $certificate->event;
        $verifyUrl = route('certificates.verify', $certificate->verify_token);

        // QR code base64 untuk ditanam di PDF (SVG, koreksi error Medium)
        $qrSvg = base64_encode(QrCode::format('svg')->size(140)->errorCorrection('M')->generate($verifyUrl));
        $qrPng = $qrSvg; // alias untuk view lama

        $logoBase64 = $this->logo();
        $templateBase64 = $this->template($event, $certificate->award_title);

        // Disamakan dengan pengaturan di halaman Cetak Sertifikat admin
        $topPos = (float) ($event->certificate_top_pos ?: 52.8);
        $fontSize = (int) ($event->certificate_font_size ?: 32);
        $showQr = (bool) ($event->certificate_show_qr ?? true);
        $qrPos = $event->certificate_qr_position ?: 'bottom_center';
        $qrSize = (int) ($event->certificate_qr_size ?: 75);
        $qrTopPos = (float) ($event->certificate_qr_top_pos ?: 83.5);
        $qrLeftPos = $event->certificate_qr_left_pos !== null ? (float) $event->certificate_qr_left_pos : null;

        return Pdf::loadView('certificates.pdf', compact(
            'certificate',
            'event',
            'qrSvg',
            'qrPng',
            'logoBase64',
            'templateBase64',
            'topPos',
            'fontSize',
            'showQr',
            'qrPos',
            'qrSize',
            'qrTopPos',
            'qrLeftPos'
        ))
            ->setPaper('a4', 'landscape')
            ->setOption(['isRemoteEnabled' => true, 'isHtml5ParserEnabled' => true]);
    }

    /**
     * Nama file untuk unduhan satuan.
     */
    public function filename(Certificate $certificate): string
    {
        return 'Sertifikat-' . Str::slug($certificate->participant->name) . '-' . $certificate->certificate_number . '.pdf';
    }

    private function logo(): string
    {
        if ($this->logoBase64 === null) {
            $logoPath = public_path('logo.png');
            $this->logoBase64 = file_exists($logoPath)
                ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
                : '';
        }

        return $this->logoBase64;
    }

    private function template(Event $event, ?string $awardTitle = null): ?string
    {
        $cacheKey = $event->id . '_' . ($awardTitle ? Str::slug($awardTitle) : 'regular');

        if (!array_key_exists($cacheKey, $this->templateCache)) {
            $data = null;
            $templatePath = $event->getAwardTemplatePath($awardTitle);

            if ($templatePath) {
                $fullPath = storage_path('app/public/' . $templatePath);
                if (file_exists($fullPath)) {
                    $mime = mime_content_type($fullPath);
                    $data = "data:{$mime};base64," . base64_encode(file_get_contents($fullPath));
                }
            }
            $this->templateCache[$cacheKey] = $data;
        }

        return $this->templateCache[$cacheKey];
    }
}
