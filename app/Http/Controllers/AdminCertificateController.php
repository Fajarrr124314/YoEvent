<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use App\Models\Certificate;
use App\Services\CertificatePdfBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AdminCertificateController extends Controller
{
    public function index(Request $request)
    {
        // Acara aktif + acara arsip yang sedang dibuka (sertifikat acara arsip tetap bisa diunduh/dikirim).
        $events = Event::where(fn ($q) => $q->whereNull('archived_at')->orWhere('id', $request->query('event_id')))->withCount([
            'registrations as total_registered',
            'registrations as checked_in_count' => function ($q) {
                $q->where('is_checked_in', true);
            }
        ])->orderBy('event_date', 'desc')->get();

        $selectedEventId = $request->query('event_id');
        $filter = $request->query('filter', 'all'); // 'all' or 'checked_in'
        $certType = $request->query('cert_type', 'all'); // 'all', 'regular', 'winner'

        $selectedEvent = null;
        $namesText = '';
        $participantCount = 0;
        $winnerCount = 0;
        $regularCount = 0;

        if ($selectedEventId) {
            $selectedEvent = $events->firstWhere('id', $selectedEventId) ?? Event::find($selectedEventId);

            if ($selectedEvent) {
                // Hitung jumlah juara & reguler
                $winnerCount = Registration::where('event_id', $selectedEvent->id)
                    ->whereNotNull('award_title')
                    ->where('award_title', '!=', '')
                    ->count();

                $regularCount = Registration::where('event_id', $selectedEvent->id)
                    ->where(fn($q) => $q->whereNull('award_title')->orWhere('award_title', ''))
                    ->count();

                $query = Registration::with('participant')
                    ->where('event_id', $selectedEvent->id)
                    ->where(fn($q) => $q->whereNull('award_title')->orWhere('award_title', ''));

                if ($filter === 'checked_in') {
                    $query->where('is_checked_in', true);
                }

                $registrations = $query->get();
                
                // Ensure every registered participant has a verified certificate record
                $participantsData = $registrations->map(function ($reg) use ($selectedEvent) {
                    if (!$reg->participant) return null;

                    $cert = $this->certificateFor($reg, $selectedEvent);
                    $bgImage = $selectedEvent->getAwardTemplateSrc($reg->award_title);

                    return [
                        'id' => $reg->id,
                        'name' => mb_strtoupper(trim($reg->participant->name), 'UTF-8'),
                        'award_title' => $reg->award_title,
                        'bg_image' => $bgImage,
                        'cert_number' => $cert->certificate_number,
                        'verify_url' => route('certificates.verify', $cert->verify_token),
                        'verify_token' => $cert->verify_token,
                        'download_url' => route('certificates.download_token', $cert->verify_token),
                        'whatsapp_url' => $cert->setRelation('participant', $reg->participant)->setRelation('event', $selectedEvent)->whatsapp_share_url,
                    ];
                })->filter()->values();

                $participantCount = $participantsData->count();
                $namesText = $participantsData->pluck('name')->implode("\n");
            }
        }

        $awardTemplates = $selectedEvent ? $selectedEvent->getAllAwardTemplatesMap() : [];
        $shareList = $participantsData ?? collect();
        // JSON_HEX_* agar nama peserta tidak bisa memutus tag <script> saat dicetak ke halaman.
        $participantsDataJson = json_encode($shareList, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);

        return view('admin.certificates.print_hub', compact(
            'events',
            'selectedEvent',
            'selectedEventId',
            'filter',
            'certType',
            'namesText',
            'participantCount',
            'winnerCount',
            'regularCount',
            'participantsDataJson',
            'shareList',
            'awardTemplates'
        ));
    }

    /**
     * Halaman Dedicated: Cetak Sertifikat Juara (Khusus Pemenang Lomba)
     */
    public function winnerHub(Request $request)
    {
        $events = Event::where(fn ($q) => $q->whereNull('archived_at')->orWhere('id', $request->query('event_id')))->withCount([
            'registrations as total_registered',
            'registrations as checked_in_count' => function ($q) {
                $q->where('is_checked_in', true);
            }
        ])->orderBy('event_date', 'desc')->get();

        $selectedEventId = $request->query('event_id');
        $selectedEvent = null;
        $winners = collect();
        $participantsData = collect();

        if ($selectedEventId) {
            $selectedEvent = $events->firstWhere('id', $selectedEventId) ?? Event::find($selectedEventId);

            if ($selectedEvent) {
                $registrations = Registration::with('participant')
                    ->where('event_id', $selectedEvent->id)
                    ->whereNotNull('award_title')
                    ->where('award_title', '!=', '')
                    ->orderBy('id', 'asc')
                    ->get();

                $participantsData = $registrations->map(function ($reg) use ($selectedEvent) {
                    if (!$reg->participant) return null;

                    $cert = $this->certificateFor($reg, $selectedEvent);
                    $bgImage = $selectedEvent->getAwardTemplateSrc($reg->award_title);

                    return [
                        'id' => $reg->id,
                        'name' => mb_strtoupper(trim($reg->participant->name), 'UTF-8'),
                        'award_title' => $reg->award_title,
                        'bg_image' => $bgImage,
                        'cert_number' => $cert->certificate_number,
                        'verify_url' => route('certificates.verify', $cert->verify_token),
                        'verify_token' => $cert->verify_token,
                        'download_url' => route('certificates.download_token', $cert->verify_token),
                        'whatsapp_url' => $cert->setRelation('participant', $reg->participant)->setRelation('event', $selectedEvent)->whatsapp_share_url,
                    ];
                })->filter()->values();

                $winners = $registrations;
            }
        }

        $awardTemplates = $selectedEvent ? $selectedEvent->getAllAwardTemplatesMap() : [];
        $participantsDataJson = json_encode($participantsData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
        $namesText = $participantsData->pluck('name')->implode("\n");
        $participantCount = $participantsData->count();

        return view('admin.certificates.winner_hub', compact(
            'events',
            'selectedEvent',
            'selectedEventId',
            'winners',
            'participantsData',
            'participantsDataJson',
            'namesText',
            'participantCount',
            'awardTemplates'
        ));
    }

    /**
     * Upload template JPG khusus untuk gelar pemenang lomba tertentu.
     */
    public function uploadWinnerTemplate(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $request->validate([
            'template_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:8192',
            'award_title' => 'required|string|max:100',
        ]);

        $awardTitle = trim($request->input('award_title'));
        $file = $request->file('template_image');
        $slug = Str::slug($awardTitle);
        $filename = 'cert_winner_' . $event->id . '_' . $slug . '_' . time() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('templates', $filename, 'public');

        $awardTemplates = $event->certificate_award_templates ?? [];
        $awardTemplates[$awardTitle] = $path;
        $event->certificate_award_templates = $awardTemplates;
        if (!$event->certificate_winner_template_path) {
            $event->certificate_winner_template_path = $path;
        }
        $event->certificate_ready = true;
        $event->save();

        $imageUrl = asset('storage/' . $path);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Desain JPG untuk {$awardTitle} berhasil diunggah & disimpan!",
                'image_url' => $imageUrl,
                'award_title' => $awardTitle,
            ]);
        }

        return back()->with('success', "Desain JPG untuk {$awardTitle} berhasil diunggah & disimpan!");
    }

    /**
     * Unduh ZIP khusus pemenang juara lomba.
     */
    public function downloadWinnerZip(Request $request, $id, CertificatePdfBuilder $builder)
    {
        $request->merge(['cert_type' => 'winner']);
        return $this->downloadZip($request, $id, $builder);
    }

    /**
     * Unduh semua sertifikat satu event sebagai ZIP: satu PDF per peserta, nama file = nama peserta.
     * Mengikuti filter di halaman (semua pendaftar / hanya yang hadir).
     */
    public function downloadZip(Request $request, $id, CertificatePdfBuilder $builder)
    {
        $event = Event::findOrFail($id);
        $filter = $request->query('filter') === 'checked_in' ? 'checked_in' : 'all';
        $certType = $request->query('cert_type', 'regular'); // 'regular' atau 'winner'

        if (!$event->certificate_ready) {
            return back()->with('error', 'Simpan desain atau pengaturan sertifikat dulu sebelum mengunduh semua.');
        }

        if (!class_exists(\ZipArchive::class)) {
            return back()->with('error', 'Ekstensi ZIP PHP belum aktif di server, jadi file ZIP tidak bisa dibuat.');
        }

        $query = Registration::with('participant')->where('event_id', $event->id);
        if ($filter === 'checked_in') {
            $query->where('is_checked_in', true);
        }
        if ($certType === 'winner') {
            $query->whereNotNull('award_title')->where('award_title', '!=', '');
        } else {
            $query->where(fn($q) => $q->whereNull('award_title')->orWhere('award_title', ''));
        }

        $registrations = $query->get()->filter(fn ($reg) => $reg->participant !== null)->values();

        if ($registrations->isEmpty()) {
            return back()->with('error', 'Belum ada peserta untuk filter sertifikat ini.');
        }

        // Satu PDF butuh beberapa detik; jangan sampai terputus di tengah jalan.
        @set_time_limit(0);

        $workDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'ykr-sertifikat-' . Str::lower(Str::random(10));
        File::ensureDirectoryExists($workDir);
        $zipPath = $workDir . '.zip';

        try {
            $zip = new \ZipArchive();
            if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
                File::deleteDirectory($workDir);
                return back()->with('error', 'Gagal membuat file ZIP.');
            }

            $usedNames = [];
            $doneCertificates = [];

            foreach ($registrations as $reg) {
                $cert = $this->certificateFor($reg, $event);

                // Satu peserta yang terdaftar dua kali tetap satu sertifikat.
                if (isset($doneCertificates[$cert->id])) {
                    continue;
                }
                $doneCertificates[$cert->id] = true;

                $cert->setRelation('event', $event)->setRelation('participant', $reg->participant);

                // PDF ditulis ke file sementara agar memori tidak penuh saat peserta banyak.
                $pdfPath = $workDir . DIRECTORY_SEPARATOR . $cert->id . '.pdf';
                file_put_contents($pdfPath, $builder->make($cert)->output());
                
                $prefix = $reg->award_title ? ($reg->award_title . ' - ') : '';
                $zip->addFile($pdfPath, $this->zipEntryName($prefix . $reg->participant->name, $usedNames));
            }

            // ZipArchive baru membaca file PDF saat close(), jadi folder sementara dihapus sesudahnya.
            $zip->close();
            File::deleteDirectory($workDir);
        } catch (\Throwable $e) {
            File::deleteDirectory($workDir);
            if (is_file($zipPath)) {
                @unlink($zipPath);
            }
            throw $e;
        }

        $typeSuffix = $certType === 'winner' ? '-Juara' : '';
        $zipName = 'Sertifikat-' . Str::slug($event->title) . $typeSuffix . ($filter === 'checked_in' ? '-hadir' : '') . '.zip';

        return response()->download($zipPath, $zipName, ['Content-Type' => 'application/zip'])
            ->deleteFileAfterSend(true);
    }

    /**
     * Ambil sertifikat peserta untuk event ini, buat baru jika belum ada.
     */
    private function certificateFor(Registration $reg, Event $event): Certificate
    {
        $cert = Certificate::firstOrCreate(
            [
                'event_id' => $event->id,
                'participant_id' => $reg->participant_id,
            ],
            [
                'registration_id' => $reg->id,
                'certificate_number' => 'YKR-CERT-' . date('Y') . '-' . str_pad($reg->id, 5, '0', STR_PAD_LEFT),
                'verify_token' => 'ykr-' . Str::lower(Str::random(12)),
                'role' => $reg->award_title ? ($reg->award_title . ' - ' . $event->title) : ('Peserta ' . $event->category),
                'award_title' => $reg->award_title,
                'issued_at' => now(),
            ]
        );

        if ($reg->award_title && $cert->award_title !== $reg->award_title) {
            $cert->update([
                'award_title' => $reg->award_title,
                'role' => $reg->award_title . ' - ' . $event->title,
            ]);
        }

        return $cert;
    }

    /**
     * Nama file di dalam ZIP: "Nama Peserta.pdf". Nama kembar diberi (2), (3), dst.
     */
    private function zipEntryName(string $name, array &$used): string
    {
        $base = preg_replace('/[\\\\\/:*?"<>|\x00-\x1F]+/u', ' ', $name) ?? '';
        $base = trim(preg_replace('/\s+/u', ' ', $base) ?? '', " .");
        $base = $base === '' ? 'Peserta' : mb_convert_case(mb_strtolower($base, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
        $base = mb_substr($base, 0, 100, 'UTF-8');

        $candidate = $base;
        $n = 2;
        while (isset($used[mb_strtolower($candidate, 'UTF-8')])) {
            $candidate = "{$base} ({$n})";
            $n++;
        }
        $used[mb_strtolower($candidate, 'UTF-8')] = true;

        return $candidate . '.pdf';
    }

    public function uploadTemplate(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $request->validate([
            'template_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:8192',
            'template_category' => 'nullable|string|max:100',
            'template_type' => 'nullable|string|max:100',
        ]);

        $category = $request->input('template_category') ?: $request->input('template_type', 'regular');

        if ($request->hasFile('template_image')) {
            $file = $request->file('template_image');
            $slugCategory = Str::slug($category);
            $filename = 'cert_' . $event->id . '_' . $slugCategory . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('templates', $filename, 'public');

            if ($category === 'regular' || $category === 'Peserta') {
                $event->certificate_template_path = $path;
                $label = 'Template Sertifikat Peserta';
            } elseif ($category === 'winner' || $category === 'Juara Umum') {
                $event->certificate_winner_template_path = $path;
                $label = 'Template Sertifikat Juara Umum';
            } else {
                $awardTemplates = $event->certificate_award_templates ?? [];
                $awardTemplates[$category] = $path;
                $event->certificate_award_templates = $awardTemplates;
                $label = "Template Sertifikat {$category}";
            }

            $event->certificate_ready = true;
            $event->save();

            $imageUrl = asset('storage/' . $path);

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => "{$label} berhasil diunggah & disimpan untuk event {$event->title}",
                    'image_url' => $imageUrl,
                    'category' => $category,
                    'template_type' => $category,
                ]);
            }

            return back()->with('success', "{$label} berhasil diunggah & disimpan untuk event {$event->title}");
        }

        return back()->with('error', 'Gagal mengunggah file template.');
    }

    public function deleteTemplate(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        $category = $request->input('template_category', 'regular');

        if ($category === 'regular' || $category === 'Peserta') {
            if ($event->certificate_template_path) {
                File::delete(public_path('storage/' . $event->certificate_template_path));
                $event->certificate_template_path = null;
            }
        } elseif ($category === 'winner' || $category === 'Juara Umum') {
            if ($event->certificate_winner_template_path) {
                File::delete(public_path('storage/' . $event->certificate_winner_template_path));
                $event->certificate_winner_template_path = null;
            }
        } else {
            $awardTemplates = $event->certificate_award_templates ?? [];
            if (isset($awardTemplates[$category])) {
                File::delete(public_path('storage/' . $awardTemplates[$category]));
                unset($awardTemplates[$category]);
                $event->certificate_award_templates = $awardTemplates;
            }
        }

        $event->save();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Template {$category} berhasil dihapus/direset.",
                'image_url' => $event->getAwardTemplateSrc($category),
            ]);
        }

        return back()->with('success', "Template {$category} berhasil dihapus/direset.");
    }

    public function saveSettings(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $request->validate([
            'top_pos' => 'required|numeric|min:10|max:90',
            'font_size' => 'required|integer|min:12|max:80',
            'show_qr' => 'nullable|boolean',
            'qr_position' => 'nullable|string|in:bottom_center,bottom_left,bottom_right,custom',
            'qr_size' => 'nullable|integer|min:35|max:160',
            'qr_top_pos' => 'nullable|numeric|min:5|max:98',
            'qr_left_pos' => 'nullable|numeric|min:3|max:97',
            'template_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:8192',
            'template_category' => 'nullable|string|max:100',
            'template_type' => 'nullable|string|max:100',
        ]);

        $category = $request->input('template_category') ?: $request->input('template_type', 'regular');

        if ($request->hasFile('template_image')) {
            $file = $request->file('template_image');
            $slugCategory = Str::slug($category);
            $filename = 'cert_' . $event->id . '_' . $slugCategory . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('templates', $filename, 'public');

            if ($category === 'regular' || $category === 'Peserta') {
                $event->certificate_template_path = $path;
            } elseif ($category === 'winner' || $category === 'Juara Umum') {
                $event->certificate_winner_template_path = $path;
            } else {
                $awardTemplates = $event->certificate_award_templates ?? [];
                $awardTemplates[$category] = $path;
                $event->certificate_award_templates = $awardTemplates;
            }
        }

        $event->certificate_top_pos = $request->input('top_pos', 52.8);
        $event->certificate_font_size = $request->input('font_size', 32);
        $event->certificate_show_qr = $request->boolean('show_qr', true);
        $event->certificate_qr_position = $request->input('qr_position', 'bottom_center');
        $event->certificate_qr_size = $request->input('qr_size', 75);
        $event->certificate_qr_top_pos = $request->input('qr_top_pos', 83.5);
        $event->certificate_qr_left_pos = $request->filled('qr_left_pos') ? $request->input('qr_left_pos') : null;
        $event->certificate_ready = true;
        $event->save();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Pengaturan posisi teks nama, QR Code, dan desain sertifikat berhasil disimpan!',
                'top_pos' => $event->certificate_top_pos,
                'font_size' => $event->certificate_font_size,
                'show_qr' => $event->certificate_show_qr,
                'qr_position' => $event->certificate_qr_position,
                'qr_size' => $event->certificate_qr_size,
                'qr_top_pos' => $event->certificate_qr_top_pos,
                'qr_left_pos' => $event->certificate_qr_left_pos,
                'image_url' => $event->getAwardTemplateSrc($category),
            ]);
        }

        return back()->with('success', 'Pengaturan teks, QR Code keaslian, dan desain berhasil disimpan ke database!');
    }
}

