<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sertifikat - {{ $certificate->certificate_number }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800;900&display=swap');

        @page {
            size: A4 landscape;
            margin: 0;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Montserrat', 'DejaVu Sans', 'Helvetica', Arial, sans-serif;
            margin: 0;
            padding: 0;
            width: 297mm;
            height: 210mm;
            background-color: #ffffff;
            color: #111827;
            position: relative;
        }

        /* Custom Background Image */
        .custom-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 297mm;
            height: 210mm;
            z-index: 1;
        }

        /* Participant Name Text synchronized with Admin Generator */
        .name-text {
            position: absolute;
            left: 0;
            width: 100%;
            top: {{ $topPos ?? 52.8 }}%;
            margin-top: -{{ round(($fontSize ?? 32) * 0.58) }}pt;
            text-align: center;
            font-family: 'Montserrat', 'DejaVu Sans', 'Helvetica', Arial, sans-serif;
            font-weight: 800;
            font-size: {{ $fontSize ?? 32 }}pt;
            color: #111827;
            line-height: 1.15;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            z-index: 5;
        }

        /* Authentic QR Code & Verification Number Block synchronized with Admin Generator */
        .qr-block {
            position: absolute;
            top: {{ $qrTopPos ?? 83.5 }}%;
            margin-top: -{{ round((($qrSize ?? 75) + 26) / 2) }}px;
            z-index: 10;
            text-align: center;
        }
        .qr-pos-center {
            left: 0;
            width: 100%;
        }
        .qr-pos-left {
            left: 6%;
            width: 150px;
        }
        .qr-pos-right {
            right: 6%;
            width: 150px;
        }
        .qr-badge-inner {
            display: inline-block;
            text-align: center;
        }
        .qr-box-inner {
            background: #ffffff;
            padding: 5px;
            border-radius: 8px;
            border: 1px solid rgba(0, 0, 0, 0.12);
            display: inline-block;
            line-height: 0;
        }
        .qr-img {
            width: {{ $qrSize ?? 75 }}px;
            height: {{ $qrSize ?? 75 }}px;
            display: block;
            margin: 0 auto;
        }
        .qr-cert-number {
            font-family: 'Montserrat', 'DejaVu Sans', 'Helvetica', Arial, sans-serif;
            font-weight: 800;
            font-size: 7.5pt;
            color: #111827;
            margin-top: 3.5px;
            letter-spacing: 0.4px;
            white-space: nowrap;
        }
        .qr-subtext {
            font-family: 'Montserrat', 'DejaVu Sans', 'Helvetica', Arial, sans-serif;
            font-weight: 700;
            font-size: 5.5pt;
            color: #4b5563;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
            margin-top: 1px;
        }

        /* Standard Vector Certificate Frame (Fallback when no custom template) */
        .cert-container {
            position: absolute;
            top: 10mm;
            left: 10mm;
            right: 10mm;
            bottom: 10mm;
            border: 6px solid #D81A22;
            padding: 8mm;
            box-sizing: border-box;
            background: #ffffff;
        }
        .cert-inner-border {
            border: 2px solid #C5A059;
            height: 100%;
            box-sizing: border-box;
            padding: 8mm 12mm;
            text-align: center;
            position: relative;
        }
        .cert-header {
            margin-bottom: 5mm;
        }
        .logo-img {
            height: 42px;
            margin-bottom: 4px;
        }
        .cert-subtitle {
            font-size: 11px;
            letter-spacing: 3px;
            color: #666666;
            text-transform: uppercase;
            font-weight: bold;
        }
        .cert-title {
            font-size: 26px;
            font-weight: 900;
            color: #D81A22;
            letter-spacing: 1px;
            margin: 2mm 0 1mm 0;
            text-transform: uppercase;
        }
        .cert-present {
            font-size: 13px;
            color: #555555;
            font-style: italic;
            margin-bottom: 2mm;
        }
        .cert-name {
            font-size: 28px;
            font-weight: bold;
            color: #111111;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 2px solid #C5A059;
            display: inline-block;
            padding-bottom: 2px;
            margin: 2mm 0;
            min-width: 120mm;
        }
        .cert-role {
            font-size: 14px;
            font-weight: bold;
            color: #009640;
            text-transform: uppercase;
            margin-bottom: 3mm;
        }
        .cert-reason {
            font-size: 12px;
            color: #444444;
            max-width: 190mm;
            margin: 0 auto 3mm auto;
            line-height: 1.4;
        }
        .cert-event-title {
            font-size: 16px;
            font-weight: bold;
            color: #D81A22;
            margin-bottom: 2mm;
        }

        /* Footer Signatures & QR for Fallback Mode */
        .cert-footer {
            position: absolute;
            bottom: 6mm;
            left: 10mm;
            right: 10mm;
        }
        .cert-footer-table {
            width: 100%;
            border-collapse: collapse;
        }
        .qr-cell {
            width: 35mm;
            text-align: left;
            vertical-align: bottom;
        }
        .qr-img-fallback {
            width: 24mm;
            height: 24mm;
        }
        .qr-caption {
            font-size: 8px;
            color: #777777;
            margin-top: 2px;
        }
        .info-cell {
            text-align: center;
            vertical-align: bottom;
            font-size: 9px;
            color: #666666;
        }
        .sig-cell {
            width: 55mm;
            text-align: right;
            vertical-align: bottom;
            font-size: 11px;
        }
        .sig-name {
            font-weight: bold;
            text-decoration: underline;
            color: #111111;
            margin-top: 15mm;
        }
        .sig-title {
            font-size: 10px;
            color: #555555;
        }
    </style>
</head>
<body>

    @if($templateBase64)
        <!-- Custom Template Mode: Synchronized 1:1 with Admin Generator -->
        <img src="{{ $templateBase64 }}" class="custom-bg" alt="Certificate Background">

        <!-- 1. Participant Name -->
        <div class="name-text">
            {{ strtoupper($certificate->participant->name) }}
        </div>

        <!-- 2. Authentic QR Code & Verification Block -->
        @if($showQr ?? true)
            @php
                $isCustomQr = ($qrPos ?? '') === 'custom' || (isset($qrLeftPos) && $qrLeftPos !== null);
                $qrBlockWidth = max(($qrSize ?? 75) + 40, 160);
                $qrPosClass = ($qrPos ?? 'bottom_center') === 'bottom_left' ? 'qr-pos-left' : (($qrPos ?? 'bottom_center') === 'bottom_right' ? 'qr-pos-right' : 'qr-pos-center');
            @endphp
            <div class="qr-block {{ $isCustomQr ? '' : $qrPosClass }}"
                 @if($isCustomQr) style="left: {{ $qrLeftPos ?? 50 }}%; width: {{ $qrBlockWidth }}px; margin-left: -{{ round($qrBlockWidth / 2) }}px;" @endif>
                <div class="qr-badge-inner">
                    <div class="qr-box-inner">
                        <img src="data:image/svg+xml;base64,{{ $qrSvg ?? $qrPng }}" class="qr-img" alt="QR Code">
                    </div>
                    <div class="qr-cert-number">NO. REG: {{ $certificate->certificate_number }}</div>
                    <div class="qr-subtext">SCAN VERIFIKASI KEASLIAN</div>
                </div>
            </div>
        @endif

    @else
        <!-- Standard Vector Layout Mode with Yogya Grand Karawang Branding -->
        <div class="cert-container">
            <div class="cert-inner-border">

                <!-- Header -->
                <div class="cert-header">
                    @if($logoBase64)
                        <img src="{{ $logoBase64 }}" class="logo-img" alt="Yogya Grand Karawang">
                    @endif
                    <div class="cert-subtitle">YOGYA GRAND KARAWANG • JL. KERTABUMI NO. 43</div>
                    <div class="cert-title">SERTIFIKAT PENGHARGAAN</div>
                    <div class="cert-present">Diberikan secara resmi kepada:</div>
                </div>

                <!-- Recipient -->
                <div class="cert-name">{{ strtoupper($certificate->participant->name) }}</div>
                <div class="cert-role">{{ $certificate->role }}</div>

                <div class="cert-reason">
                    Atas partisipasi dan dedikasinya dalam menyukseskan kegiatan:
                </div>

                <div class="cert-event-title">{{ $certificate->event->title }}</div>

                <div style="font-size: 11px; color: #555555;">
                    Diselenggarakan di Yogya Grand Karawang pada {{ $certificate->formatted_issued_at }}.
                </div>

                <!-- Footer with QR and Signature -->
                <div class="cert-footer">
                    <table class="cert-footer-table">
                        <tr>
                            <!-- QR Code & Token -->
                            <td class="qr-cell">
                                <img src="data:image/svg+xml;base64,{{ $qrSvg ?? $qrPng }}" class="qr-img-fallback" alt="QR Code">
                                <div class="qr-caption">
                                    No: {{ $certificate->certificate_number }}<br>
                                    Scan untuk Verifikasi
                                </div>
                            </td>

                            <!-- Center Info -->
                            <td class="info-cell">
                                Dokumen ini diterbitkan secara sah dan terlacak di sistem resmi<br>
                                <strong>event.yogyakarawang.test</strong>
                            </td>

                            <!-- Signature Right -->
                            <td class="sig-cell">
                                <div>Karawang, {{ $certificate->formatted_issued_at }}</div>
                                <div class="sig-name">Management Event</div>
                                <div class="sig-title">Yogya Grand Karawang</div>
                            </td>
                        </tr>
                    </table>
                </div>

            </div>
        </div>
    @endif

</body>
</html>
