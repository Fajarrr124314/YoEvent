<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Berita Acara Kehadiran - {{ $selectedEvent->title }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm 15mm 15mm 15mm;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 10pt;
            color: #1a1a1a;
            line-height: 1.3;
        }

        /* Letterhead */
        .kop-table {
            width: 100%;
            border-bottom: 2px solid #000000;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .kop-logo {
            width: 80px;
            vertical-align: middle;
        }
        .kop-text {
            text-align: left;
            padding-left: 10px;
            vertical-align: middle;
        }
        .kop-title {
            font-size: 14pt;
            font-weight: bold;
            color: #D81A22;
            letter-spacing: 0.5px;
        }
        .kop-address {
            font-size: 8pt;
            color: #444444;
        }

        /* Document Title */
        .doc-title {
            text-align: center;
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 10px 0 2px 0;
        }
        .doc-subtitle {
            text-align: center;
            font-size: 10pt;
            font-weight: bold;
            color: #D81A22;
            margin-bottom: 12px;
        }

        /* Metadata table */
        .meta-table {
            width: 100%;
            margin-bottom: 12px;
            border-collapse: collapse;
            font-size: 9pt;
            background: #f9f9f9;
            border: 1px solid #dddddd;
        }
        .meta-table td {
            padding: 5px 8px;
        }
        .meta-label {
            width: 25%;
            font-weight: bold;
            color: #555555;
        }

        /* Stats Strip */
        .stats-table {
            width: 100%;
            margin-bottom: 14px;
            border-collapse: collapse;
            text-align: center;
        }
        .stats-cell {
            border: 1px solid #cccccc;
            padding: 6px;
            background: #fdfdfd;
        }
        .stats-num {
            font-size: 13pt;
            font-weight: bold;
            color: #000000;
        }
        .stats-desc {
            font-size: 7.5pt;
            text-transform: uppercase;
            color: #666666;
        }

        /* Attendees Table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5pt;
            margin-bottom: 20px;
        }
        .data-table th {
            background-color: #f0f0f0;
            border: 1px solid #cccccc;
            padding: 6px 5px;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 7.5pt;
            text-align: left;
        }
        .data-table td {
            border: 1px solid #dddddd;
            padding: 5px;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-mono { font-family: monospace; }
        .font-bold { font-weight: bold; }

        /* Signature block */
        .sig-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            page-break-inside: avoid;
        }
        .sig-table td {
            width: 50%;
            text-align: center;
            font-size: 9pt;
            vertical-align: top;
        }
        .sig-space {
            height: 55px;
        }
        .sig-name {
            font-weight: bold;
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <!-- Official KOP -->
    <table class="kop-table">
        <tr>
            @if($logoBase64)
                <td class="kop-logo">
                    <img src="{{ $logoBase64 }}" style="width: 75px;" alt="Logo Yogya">
                </td>
            @endif
            <td class="kop-text">
                <div class="kop-title">YOGYA GRAND KARAWANG</div>
                <div class="kop-address">
                    Jl. Kertabumi No. 43, Karawang Kulon, Kec. Karawang Barat, Kab. Karawang, Jawa Barat 41311<br>
                    Customer Service: 0812-9876-5432 • Sistem Manajemen Event & Presensi Resmi
                </div>
            </td>
        </tr>
    </table>

    <div class="doc-title">BERITA ACARA REKAPITULASI KEHADIRAN PESERTA</div>
    <div class="doc-subtitle">{{ $selectedEvent->title }}</div>

    <!-- Metadata -->
    <table class="meta-table">
        <tr>
            <td class="meta-label">Hari / Tanggal</td>
            <td>: {{ $selectedEvent->formatted_date }}</td>
            <td class="meta-label">Waktu Acara</td>
            <td>: {{ $selectedEvent->start_time }} - {{ $selectedEvent->end_time }}</td>
        </tr>
        <tr>
            <td class="meta-label">Lokasi Kegiatan</td>
            <td>: {{ $selectedEvent->location }}</td>
            <td class="meta-label">Total Kuota</td>
            <td>: {{ $selectedEvent->quota }} Peserta</td>
        </tr>
    </table>

    <!-- Statistics -->
    <table class="stats-table">
        <tr>
            <td class="stats-cell">
                <div class="stats-num">{{ $stats['total_registered'] }}</div>
                <div class="stats-desc">Total Pendaftar</div>
            </td>
            <td class="stats-cell">
                <div class="stats-num" style="color: #009640;">{{ $stats['total_checked_in'] }}</div>
                <div class="stats-desc">Peserta Hadir (Check-in)</div>
            </td>
            <td class="stats-cell">
                <div class="stats-num" style="color: #666666;">{{ $stats['total_registered'] - $stats['total_checked_in'] }}</div>
                <div class="stats-desc">Belum Hadir</div>
            </td>
            <td class="stats-cell">
                <div class="stats-num" style="color: #D81A22;">{{ $stats['attendance_rate'] }}%</div>
                <div class="stats-desc">Persentase Kehadiran</div>
            </td>
        </tr>
    </table>

    <!-- Attendees Table -->
    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 25px;">No</th>
                <th style="width: 95px;">Kode Tiket</th>
                <th>Nama Peserta</th>
                <th style="width: 90px;">No. WhatsApp</th>
                <th style="width: 80px;">Waktu Hadir</th>
                <th class="text-center" style="width: 60px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($registrations as $idx => $r)
                <tr>
                    <td class="text-center font-bold">{{ $idx + 1 }}</td>
                    <td class="font-mono font-bold">{{ $r->reg_code }}</td>
                    <td class="font-bold">{{ $r->participant->name }}</td>
                    <td>{{ $r->participant->phone }}</td>
                    <td>{{ $r->is_checked_in ? optional($r->checked_in_at)->format('H:i') . ' WIB' : '-' }}</td>
                    <td class="text-center font-bold" style="color: {{ $r->is_checked_in ? '#009640' : '#888888' }}">
                        {{ $r->is_checked_in ? 'HADIR' : 'ABSEN' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center" style="padding: 15px; color: #888888;">
                        Belum ada peserta terdaftar.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Signature Block -->
    <table class="sig-table">
        <tr>
            <td>
                <div>Karawang, {{ date('d F Y') }}</div>
                <div>Petugas / Panitia Registrasi:</div>
                <div class="sig-space"></div>
                <div class="sig-name">( .................................................. )</div>
                <div style="font-size: 8pt; color: #555555;">Customer Relations Officer</div>
            </td>
            <td>
                <div>Mengetahui & Menyetujui:</div>
                <div>Yogya Grand Karawang:</div>
                <div class="sig-space"></div>
                <div class="sig-name">( .................................................. )</div>
                <div style="font-size: 8pt; color: #555555;">Store Manager</div>
            </td>
        </tr>
    </table>

</body>
</html>

