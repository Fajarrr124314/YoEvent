<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class AdminRegistrationController extends Controller
{
    public function index(Request $request)
    {
        // Acara aktif + acara arsip yang sedang dibuka (dari halaman Arsip Acara).
        $events = Event::where(fn ($q) => $q->whereNull('archived_at')->orWhere('id', $request->query('event_id')))->withCount([
            'registrations as total_registered',
            'registrations as checked_in_count' => function ($q) {
                $q->where('is_checked_in', true);
            },
            'registrations as pending_count' => function ($q) {
                $q->where('payment_status', 'pending');
            }
        ])->orderBy('event_date', 'asc')->get();

        $eventId = $request->query('event_id');
        $status = $request->query('status');
        $paymentStatus = $request->query('payment_status');
        $search = $request->query('q');

        $query = Registration::with(['event', 'participant', 'certificate']);

        $selectedEvent = null;
        if ($eventId && $eventId !== 'ALL') {
            $query->where('event_id', $eventId);
            $selectedEvent = $events->firstWhere('id', $eventId) ?? Event::find($eventId);
        }

        if ($status && $status !== 'ALL') {
            if ($status === 'CHECKED_IN') {
                $query->where('is_checked_in', true);
            } elseif ($status === 'REGISTERED') {
                $query->where('is_checked_in', false);
            }
        }

        if ($paymentStatus && $paymentStatus !== 'ALL') {
            $query->where('payment_status', $paymentStatus);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('reg_code', 'like', "%{$search}%")
                  ->orWhereHas('participant', function ($p) use ($search) {
                      $p->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $registrations = $query->latest()->paginate(20)->withQueryString();

        // Global stats
        $totalAllRegistrations = Registration::count();
        $totalAllCheckedIn = Registration::where('is_checked_in', true)->count();
        $totalAllPending = Registration::where('payment_status', 'pending')->count();

        return view('admin.registrations.index', compact(
            'registrations', 
            'events', 
            'eventId', 
            'selectedEvent',
            'status', 
            'paymentStatus', 
            'search',
            'totalAllRegistrations',
            'totalAllCheckedIn',
            'totalAllPending'
        ));
    }

    public function export(Request $request)
    {
        // Fallback to plain CSV if user specifically requested format=csv
        if ($request->query('format') === 'csv') {
            return $this->exportCsv($request);
        }

        $eventId = $request->query('event_id');
        $query = Registration::with(['event', 'participant', 'certificate']);

        $event = null;
        if ($eventId && $eventId !== 'ALL') {
            $event = Event::findOrFail($eventId);
            $query->where('event_id', $eventId);
        }

        $registrations = $query->latest()->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Peserta');

        // Page setup
        $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
        $sheet->getPageSetup()->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);

        // Header Title (Row 1 & 2)
        $sheet->mergeCells('A1:L1');
        $sheet->setCellValue('A1', 'YOGYA GRAND KARAWANG - DAFTAR PESERTA & REKAP PEMBAYARAN');
        $sheet->getStyle('A1')->getFont()->setSize(14)->setBold(true)->getColor()->setARGB('FFD81A22');
        $sheet->getStyle('A1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getRowDimension(1)->setRowHeight(26);

        $subtitleText = ($event)
            ? "Wadah Kegiatan: {$event->title} | Tanggal: {$event->formatted_date} | Total Peserta: {$registrations->count()}"
            : "Semua Wadah Kegiatan (Gabungan) | Total Peserta: {$registrations->count()} | Diekspor pada: " . now()->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') . ' WIB';

        $sheet->mergeCells('A2:L2');
        $sheet->setCellValue('A2', $subtitleText);
        $sheet->getStyle('A2')->getFont()->setSize(9)->setItalic(true)->getColor()->setARGB('FF6B7280');
        $sheet->getRowDimension(2)->setRowHeight(18);

        // Row 3: Blank separator
        $sheet->getRowDimension(3)->setRowHeight(8);

        // Row 4: Table Headers
        $headers = [
            'A' => 'NO',
            'B' => 'KODE TIKET',
            'C' => 'WADAH KEGIATAN',
            'D' => 'NAMA LENGKAP PESERTA',
            'E' => 'NO. WHATSAPP',
            'F' => 'EMAIL',
            'G' => 'INSTANSI / SEKOLAH',
            'H' => 'INFORMASI KHUSUS',
            'I' => 'KEHADIRAN',
            'J' => 'WAKTU CHECK-IN',
            'K' => 'STATUS BAYAR',
            'L' => 'BUKTI PEMBAYARAN',
        ];

        foreach ($headers as $col => $title) {
            $sheet->setCellValue($col . '4', $title);
        }

        $sheet->getRowDimension(4)->setRowHeight(28);
        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['argb' => 'FFFFFFFF'],
                'size' => 10,
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FFD81A22'], // Yogya Red
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FFB91C1C'],
                ],
            ],
        ];
        $sheet->getStyle('A4:L4')->applyFromArray($headerStyle);

        // Data Rows starting from row 5
        $startRow = 5;
        foreach ($registrations as $idx => $reg) {
            $row = $startRow + $idx;

            // 1. No
            $sheet->setCellValue('A' . $row, $idx + 1);
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // 2. Kode Tiket
            $sheet->setCellValue('B' . $row, $reg->reg_code);
            $sheet->getStyle('B' . $row)->getFont()->setBold(true);
            $sheet->getStyle('B' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getCell('B' . $row)->getHyperlink()->setUrl(route('tickets.show', $reg->reg_code));
            $sheet->getCell('B' . $row)->getHyperlink()->setTooltip('Buka E-Tiket Digital di Web');

            // 3. Nama Kegiatan
            $sheet->setCellValue('C' . $row, $reg->event->title ?? '-');

            // 4. Nama Peserta
            $sheet->setCellValue('D' . $row, $reg->participant->name ?? '-');
            $sheet->getStyle('D' . $row)->getFont()->setBold(true);

            // 5. WhatsApp (Store explicitly as String so leading 0 is preserved)
            $sheet->setCellValueExplicit('E' . $row, $reg->participant->phone ?? '-', DataType::TYPE_STRING);
            $sheet->getStyle('E' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // 6. Email
            $sheet->setCellValue('F' . $row, $reg->participant->email ?? '-');

            // 7. Instansi
            $sheet->setCellValue('G' . $row, $reg->participant->institution ?? '-');

            // 8. Custom Data
            $customText = '';
            if (!empty($reg->custom_data)) {
                $parts = [];
                foreach ($reg->custom_data as $k => $v) {
                    $parts[] = ucwords(str_replace('_', ' ', $k)) . ': ' . $v;
                }
                $customText = implode("\n", $parts);
            }
            $sheet->setCellValue('H' . $row, $customText ?: '-');
            $sheet->getStyle('H' . $row)->getAlignment()->setWrapText(true);

            // 9. Status Hadir
            $hadirText = $reg->is_checked_in ? 'HADIR' : 'BELUM HADIR';
            $sheet->setCellValue('I' . $row, $hadirText);
            $sheet->getStyle('I' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('I' . $row)->getFont()->setBold(true);
            if ($reg->is_checked_in) {
                $sheet->getStyle('I' . $row)->getFont()->getColor()->setARGB('FF009640'); // Green
                $sheet->getStyle('I' . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFDCFCE7');
            } else {
                $sheet->getStyle('I' . $row)->getFont()->getColor()->setARGB('FF9CA3AF'); // Gray
            }

            // 10. Waktu Check-in
            $timeText = ($reg->checked_in_at)
                ? $reg->checked_in_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB'
                : '-';
            $sheet->setCellValue('J' . $row, $timeText);
            $sheet->getStyle('J' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // 11. Status Bayar
            $payStatus = strtoupper($reg->payment_status ?? 'FREE');
            $sheet->setCellValue('K' . $row, $payStatus);
            $sheet->getStyle('K' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('K' . $row)->getFont()->setBold(true);
            if ($reg->payment_status === 'verified') {
                $sheet->getStyle('K' . $row)->getFont()->getColor()->setARGB('FF009640');
                $sheet->getStyle('K' . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFDCFCE7');
            } elseif ($reg->payment_status === 'pending') {
                $sheet->getStyle('K' . $row)->getFont()->getColor()->setARGB('FFD97706');
                $sheet->getStyle('K' . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFFEF9C3');
            }

            // 12. Bukti Pembayaran (EMBEDDED DRAWING / IMAGE)
            $hasImage = false;
            if ($reg->payment_proof_path) {
                $fullPath = storage_path('app/public/' . $reg->payment_proof_path);
                if (!file_exists($fullPath)) {
                    $fullPath = public_path('storage/' . $reg->payment_proof_path);
                }

                if (file_exists($fullPath)) {
                    $hasImage = true;
                    // Allocate row height for image
                    $sheet->getRowDimension($row)->setRowHeight(78);

                    $drawing = new Drawing();
                    $drawing->setName('Bukti ' . $reg->reg_code);
                    $drawing->setDescription('Bukti Pembayaran ' . ($reg->participant->name ?? ''));
                    $drawing->setPath($fullPath);
                    $drawing->setCoordinates('L' . $row);
                    $drawing->setHeight(92);
                    $drawing->setOffsetX(12);
                    $drawing->setOffsetY(4);
                    $drawing->setWorksheet($sheet);

                    // Add hyperlink on cell to open full-size image in browser
                    $proofUrl = asset('storage/' . $reg->payment_proof_path);
                    $sheet->getCell('L' . $row)->getHyperlink()->setUrl($proofUrl);
                    $sheet->getCell('L' . $row)->getHyperlink()->setTooltip('Klik untuk melihat foto bukti pembayaran ukuran penuh di browser');
                } else {
                    $sheet->setCellValue('L' . $row, 'File Foto Hilang');
                    $sheet->getStyle('L' . $row)->getFont()->getColor()->setARGB('FFDC2626');
                }
            } else {
                if ($reg->event && $reg->event->is_paid) {
                    $sheet->setCellValue('L' . $row, 'Belum Upload Bukti');
                    $sheet->getStyle('L' . $row)->getFont()->getColor()->setARGB('FFD97706');
                } else {
                    $sheet->setCellValue('L' . $row, 'Event Gratis');
                    $sheet->getStyle('L' . $row)->getFont()->getColor()->setARGB('FF6B7280');
                }
            }

            if (!$hasImage) {
                $sheet->getRowDimension($row)->setRowHeight(26);
            }

            // Set vertical center on all cells in this row
            $sheet->getStyle("A{$row}:L{$row}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

            // Alternating row background (zebra striping) for rows without custom fill
            if ($idx % 2 === 1) {
                $sheet->getStyle("A{$row}:H{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF9FAFB');
                $sheet->getStyle("J{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF9FAFB');
                if (!$hasImage) {
                    $sheet->getStyle("L{$row}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFF9FAFB');
                }
            }

            // Cell borders
            $sheet->getStyle("A{$row}:L{$row}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN)->getColor()->setARGB('FFE5E7EB');
        }

        // Set Column Widths
        $columnWidths = [
            'A' => 6,
            'B' => 18,
            'C' => 28,
            'D' => 24,
            'E' => 18,
            'F' => 22,
            'G' => 20,
            'H' => 26,
            'I' => 16,
            'J' => 22,
            'K' => 18,
            'L' => 25,
        ];
        foreach ($columnWidths as $col => $w) {
            $sheet->getColumnDimension($col)->setWidth($w);
        }

        // Auto-filter on Header Row
        $lastRow = max(5, $startRow + $registrations->count() - 1);
        $sheet->setAutoFilter("A4:L{$lastRow}");

        $writer = new Xlsx($spreadsheet);
        $filename = ($event)
            ? 'peserta-' . Str::slug($event->title) . '-' . date('Ymd_His') . '.xlsx'
            : 'data-peserta-semua-event-' . date('Ymd_His') . '.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    public function exportCsv(Request $request)
    {
        // If not explicitly requesting format=csv, redirect to modern Excel with embedded images
        if ($request->query('format') !== 'csv') {
            return $this->export($request);
        }

        $eventId = $request->query('event_id');
        $query = Registration::with(['event', 'participant', 'certificate']);

        $filename = 'data-peserta-semua-event.csv';
        if ($eventId && $eventId !== 'ALL') {
            $event = Event::findOrFail($eventId);
            $query->where('event_id', $eventId);
            $filename = 'peserta-' . Str::slug($event->title) . '.csv';
        }

        $registrations = $query->latest()->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function () use ($registrations) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, [
                'No',
                'Kode Tiket',
                'Nama Kegiatan',
                'Nama Lengkap Peserta',
                'Nomor WhatsApp',
                'Email',
                'Instansi / Sekolah',
                'Informasi Khusus (Custom Data)',
                'Status Kehadiran',
                'Waktu Check-in',
                'Status Pembayaran',
                'Link Bukti Pembayaran'
            ]);

            foreach ($registrations as $i => $reg) {
                $customText = '';
                if (!empty($reg->custom_data)) {
                    $parts = [];
                    foreach ($reg->custom_data as $k => $v) {
                        $parts[] = "{$k}: {$v}";
                    }
                    $customText = implode(' | ', $parts);
                }

                $proofUrl = $reg->payment_proof_path ? asset('storage/' . $reg->payment_proof_path) : '-';

                fputcsv($handle, [
                    $i + 1,
                    $reg->reg_code,
                    $reg->event->title ?? '-',
                    $reg->participant->name ?? '-',
                    "'" . ($reg->participant->phone ?? '-'),
                    $reg->participant->email ?? '-',
                    $reg->participant->institution ?? '-',
                    $customText,
                    $reg->is_checked_in ? 'HADIR' : 'BELUM HADIR',
                    $reg->checked_in_at ? date('d/m/Y H:i', strtotime($reg->checked_in_at)) : '-',
                    strtoupper($reg->payment_status),
                    $proofUrl
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function toggleCheckIn($id)
    {
        $registration = Registration::with(['event', 'participant'])->findOrFail($id);

        if (!$registration->is_checked_in) {
            // Check if payment is required and not verified
            if ($registration->event->is_paid && $registration->payment_status !== 'verified') {
                return back()->with('error', 'Peserta ini belum diverifikasi pembayarannya!');
            }

            $registration->update([
                'is_checked_in' => true,
                'status' => 'CHECKED_IN',
                'checked_in_at' => now(),
            ]);

            // Auto create certificate if none exists
            if (!Certificate::where('registration_id', $registration->id)->exists()) {
                Certificate::create([
                    'certificate_number' => 'YKR-CERT-' . date('Y') . '-' . mt_rand(10000, 99999),
                    'verify_token' => 'ykr-' . Str::random(12),
                    'event_id' => $registration->event_id,
                    'participant_id' => $registration->participant_id,
                    'registration_id' => $registration->id,
                    'role' => 'Peserta',
                    'issued_at' => now(),
                ]);
            }

            return back()->with('success', "Check-in berhasil untuk peserta: {$registration->participant->name}");
        } else {
            $registration->update([
                'is_checked_in' => false,
                'status' => 'REGISTERED',
                'checked_in_at' => null,
            ]);

            return back()->with('info', "Check-in dibatalkan untuk peserta: {$registration->participant->name}");
        }
    }

    public function updatePayment(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
        ]);

        $registration = Registration::with('participant')->findOrFail($id);

        if ($request->action === 'approve') {
            $registration->update([
                'payment_status' => 'verified',
                'verified_at' => now(),
                'verified_by' => 'Admin Yogya Karawang',
            ]);
            return back()->with('success', "Pembayaran untuk {$registration->participant->name} BERHASIL DIVERIFIKASI.");
        } else {
            $registration->update([
                'payment_status' => 'rejected',
                'verified_at' => now(),
                'verified_by' => 'Admin Yogya Karawang',
            ]);
            return back()->with('info', "Pembayaran untuk {$registration->participant->name} DITOLAK.");
        }
    }

    public function updateAward(Request $request, $id)
    {
        $registration = Registration::with(['event', 'participant'])->findOrFail($id);

        $award = trim((string) $request->input('award_title'));
        $award = $award !== '' ? $award : null;

        $registration->update([
            'award_title' => $award,
        ]);

        // Sinkronkan ke sertifikat jika sudah terbit
        $certificate = Certificate::where('registration_id', $registration->id)->first();
        if ($certificate) {
            $certificate->update([
                'award_title' => $award,
                'role' => $award ? ($award . ' - ' . $registration->event->title) : ('Peserta ' . $registration->event->category),
            ]);
        }

        $message = $award 
            ? "Predikat Juara untuk {$registration->participant->name} berhasil disimpan sebagai: {$award}."
            : "Predikat Juara untuk {$registration->participant->name} dihapus (kembali ke Peserta biasa).";

        return back()->with('success', $message);
    }

    public function destroy($id)
    {
        $registration = Registration::findOrFail($id);
        $registration->event->decrement('registered_count');
        $registration->delete();

        return back()->with('success', 'Data pendaftaran berhasil dihapus.');
    }
}

