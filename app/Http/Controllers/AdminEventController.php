<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AdminEventController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        // Acara yang diarsipkan punya halaman sendiri (Arsip Acara).
        $query = Event::active()->withCount(['registrations', 'certificates']);

        if ($status && $status !== 'ALL') {
            $query->where('status', $status);
        }

        $events = $query->orderBy('event_date', 'desc')->paginate(10);
        $archivedCount = Event::archived()->count();

        return view('admin.events.index', compact('events', 'status', 'archivedCount'));
    }

    /**
     * Halaman Arsip Acara: acara yang sudah tidak tampil di publik, tapi data & sertifikatnya tetap utuh.
     */
    public function archived(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $query = Event::archived()->withCount([
            'registrations',
            'registrations as checked_in_count' => fn ($q) => $q->where('is_checked_in', true),
            'certificates',
        ]);

        if ($search !== '') {
            $query->where('title', 'like', "%{$search}%");
        }

        $events = $query->orderByDesc('archived_at')->paginate(15)->withQueryString();

        return view('admin.events.archived', compact('events', 'search'));
    }

    /**
     * Pindahkan acara ke arsip. Tidak menghapus apa pun.
     */
    public function archive($id)
    {
        $event = Event::findOrFail($id);

        if (!$event->archived_at) {
            $event->archived_at = now();
            $event->save();
        }

        return redirect()->route('admin.events.index')
            ->with('success', 'Acara dipindah ke Arsip Acara. Sertifikatnya tetap berlaku dan tetap bisa diunduh peserta.');
    }

    /**
     * Kembalikan acara dari arsip ke daftar event aktif.
     */
    public function restore($id)
    {
        $event = Event::findOrFail($id);
        $event->archived_at = null;
        $event->save();

        return redirect()->route('admin.events.archived')
            ->with('success', 'Acara dipulihkan dan tampil lagi di daftar event.');
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'event_date' => 'required|date',
            'start_time' => 'required|string|max:50',
            'end_time' => 'required|string|max:50',
            'registration_opens_at' => 'nullable|date',
            'registration_closes_at' => 'nullable|date|after_or_equal:registration_opens_at',
            'location' => 'required|string|max:255',
            'quota' => 'required|integer|min:1',
            'price' => 'nullable|numeric|min:0',
            'description' => 'required|string',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'certificate_template' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $slug = Str::slug($request->title);
        $originalSlug = $slug;
        $counter = 1;
        while (Event::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        $bannerPath = null;
        if ($request->hasFile('banner_image')) {
            $file = $request->file('banner_image');
            $filename = 'banner_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $bannerPath = $file->storeAs('banners', $filename, 'public');
        }

        $certTemplatePath = null;
        if ($request->hasFile('certificate_template')) {
            $file = $request->file('certificate_template');
            $filename = 'template_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $certTemplatePath = $file->storeAs('templates', $filename, 'public');
        }

        // Process terms & benefits lines
        $terms = array_filter(array_map('trim', explode("\n", $request->input('terms', ''))));
        $benefits = array_filter(array_map('trim', explode("\n", $request->input('benefits', ''))));

        // Process dynamic custom fields if submitted
        $customFields = [];
        if ($request->has('custom_fields_json') && !empty($request->custom_fields_json)) {
            $decoded = json_decode($request->custom_fields_json, true);
            if (is_array($decoded)) {
                $customFields = $decoded;
            }
        }

        $isPaid = $request->has('is_paid') && ($request->price > 0);

        $event = Event::create([
            'slug' => $slug,
            'title' => $request->title,
            'category' => $request->category,
            'short_desc' => $request->short_desc,
            'description' => $request->description,
            'banner_url' => $request->banner_url,
            'banner_path' => $bannerPath,
            'location' => $request->location,
            'event_date' => $request->event_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'registration_opens_at' => $request->registration_opens_at ? Carbon::parse($request->registration_opens_at) : null,
            'registration_closes_at' => $request->registration_closes_at ? Carbon::parse($request->registration_closes_at) : null,
            'quota' => $request->quota,
            'registered_count' => 0,
            'price' => $request->price ?? 0,
            'is_paid' => $isPaid,
            'payment_bank_info' => $request->payment_bank_info,
            'payment_instructions' => $request->payment_instructions,
            'certificate_template_path' => $certTemplatePath,
            'status' => $request->status ?? 'UPCOMING',
            'certificate_ready' => $request->has('certificate_ready'),
            'organizer_contact' => $request->organizer_contact,
            'terms' => array_values($terms),
            'benefits' => array_values($benefits),
            'custom_fields' => $customFields,
        ]);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event baru berhasil ditambahkan!')
            ->with('newly_created_event_id', $event->id);
    }

    public function edit($id)
    {
        $event = Event::findOrFail($id);
        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'event_date' => 'required|date',
            'start_time' => 'required|string|max:50',
            'end_time' => 'required|string|max:50',
            'registration_opens_at' => 'nullable|date',
            'registration_closes_at' => 'nullable|date|after_or_equal:registration_opens_at',
            'location' => 'required|string|max:255',
            'quota' => 'required|integer|min:1',
            'price' => 'nullable|numeric|min:0',
            'description' => 'required|string',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'certificate_template' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $bannerPath = $event->banner_path;
        if ($request->hasFile('banner_image')) {
            $file = $request->file('banner_image');
            $filename = 'banner_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $bannerPath = $file->storeAs('banners', $filename, 'public');
        }

        $certTemplatePath = $event->certificate_template_path;
        if ($request->hasFile('certificate_template')) {
            $file = $request->file('certificate_template');
            $filename = 'template_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $certTemplatePath = $file->storeAs('templates', $filename, 'public');
        }

        $terms = array_filter(array_map('trim', explode("\n", $request->input('terms', ''))));
        $benefits = array_filter(array_map('trim', explode("\n", $request->input('benefits', ''))));

        $customFields = $event->custom_fields ?? [];
        if ($request->has('custom_fields_json') && !empty($request->custom_fields_json)) {
            $decoded = json_decode($request->custom_fields_json, true);
            if (is_array($decoded)) {
                $customFields = $decoded;
            }
        }

        $isPaid = $request->has('is_paid') && ($request->price > 0);

        $event->update([
            'title' => $request->title,
            'category' => $request->category,
            'short_desc' => $request->short_desc,
            'description' => $request->description,
            'banner_url' => $request->banner_url ?? $event->banner_url,
            'banner_path' => $bannerPath,
            'location' => $request->location,
            'event_date' => $request->event_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'registration_opens_at' => $request->registration_opens_at ? Carbon::parse($request->registration_opens_at) : null,
            'registration_closes_at' => $request->registration_closes_at ? Carbon::parse($request->registration_closes_at) : null,
            'quota' => $request->quota,
            'price' => $request->price ?? 0,
            'is_paid' => $isPaid,
            'payment_bank_info' => $request->payment_bank_info,
            'payment_instructions' => $request->payment_instructions,
            'certificate_template_path' => $certTemplatePath,
            'status' => $request->status,
            'certificate_ready' => $request->has('certificate_ready'),
            'organizer_contact' => $request->organizer_contact,
            'terms' => array_values($terms),
            'benefits' => array_values($benefits),
            'custom_fields' => $customFields,
        ]);

        return redirect()->route('admin.events.index')->with('success', 'Perubahan event berhasil disimpan!');
    }

    /**
     * Hapus permanen. Hanya untuk acara di arsip yang BELUM punya sertifikat (misalnya salah input).
     * Acara yang sudah punya sertifikat cukup diarsipkan agar sertifikatnya tetap berlaku.
     */
    public function destroy($id)
    {
        $event = Event::withCount('certificates')->findOrFail($id);

        if (!$event->archived_at) {
            return back()->with('error', 'Arsipkan acara dulu. Hapus permanen hanya bisa dari halaman Arsip Acara.');
        }

        if ((int) $event->certificates_count > 0) {
            return back()->with('error', "Acara ini punya {$event->certificates_count} sertifikat yang sudah terbit, jadi tidak bisa dihapus permanen. Biarkan di arsip agar sertifikatnya tetap berlaku.");
        }

        $event->delete();

        return redirect()->route('admin.events.archived')->with('success', 'Acara dihapus permanen.');
    }

    public function quickSchedule(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        $action = $request->input('action', 'save_dates');

        if ($action === 'toggle') {
            $enabled = $request->boolean('timer_enabled');
            if (!$enabled) {
                $event->registration_opens_at = null;
                $event->registration_closes_at = null;
                $event->save();

                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Timer otomatis dinonaktifkan. Pendaftaran sekarang dibuka langsung tanpa batas waktu.',
                        'is_enabled' => false,
                        'state' => $event->registration_state,
                    ]);
                }
                return back()->with('info', 'Timer otomatis dinonaktifkan. Pendaftaran sekarang dibuka langsung tanpa batasan waktu.');
            } else {
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Silakan atur waktu buka dan tutup pendaftaran, lalu klik Simpan.',
                        'is_enabled' => true,
                    ]);
                }
                return back()->with('info', 'Silakan atur waktu buka dan tutup pendaftaran, lalu klik Simpan Timer.');
            }
        }

        if ($action === 'reset') {
            $event->registration_opens_at = null;
            $event->registration_closes_at = null;
            $event->save();

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pengaturan timer berhasil direset.',
                    'is_enabled' => false,
                    'state' => $event->registration_state,
                ]);
            }
            return back()->with('info', 'Pengaturan timer berhasil direset. Pendaftaran sekarang dibuka langsung tanpa batas waktu.');
        }

        // Action: save_dates
        $request->validate([
            'registration_opens_at' => 'nullable|date',
            'registration_closes_at' => 'nullable|date|after_or_equal:registration_opens_at',
        ]);

        $opensAt = $request->filled('registration_opens_at') ? Carbon::parse($request->registration_opens_at, 'Asia/Jakarta') : null;
        $closesAt = $request->filled('registration_closes_at') ? Carbon::parse($request->registration_closes_at, 'Asia/Jakarta') : null;

        $event->registration_opens_at = $opensAt;
        $event->registration_closes_at = $closesAt;
        $event->save();

        $msg = 'Pengaturan timer & jadwal pendaftaran berhasil diperbarui!';
        if ($opensAt && now()->lt($opensAt)) {
            $msg = 'Timer berhasil aktif! Pendaftaran akan otomatis dibuka pada: ' . $opensAt->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') . ' WIB.';
        } elseif ($closesAt && now()->gte($closesAt)) {
            $msg = 'Timer berhasil disimpan. Pendaftaran telah ditutup otomatis sesuai jadwal.';
        } elseif ($closesAt) {
            $msg = 'Timer berhasil aktif! Pendaftaran dibuka dan akan ditutup otomatis pada: ' . $closesAt->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') . ' WIB.';
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'is_enabled' => ($opensAt || $closesAt),
                'state' => $event->registration_state,
                'countdown' => $event->countdown_target,
            ]);
        }

        return back()->with('success', $msg);
    }

    /**
     * Generate or download official QR Code SVG for event registration link
     */
    public function getQrSvg($id, Request $request)
    {
        $event = Event::findOrFail($id);
        $url = route('events.show', $event->slug);

        $size = (int) $request->query('size', 400);
        if ($size < 100 || $size > 1200) {
            $size = 400;
        }

        $qrSvg = QrCode::size($size)
            ->color(216, 26, 34) // Yogya Red (#D81A22)
            ->margin(1)
            ->generate($url);

        $headers = [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'public, max-age=86400',
        ];

        if ($request->query('download') === '1') {
            $headers['Content-Disposition'] = 'attachment; filename="QR-' . $event->slug . '.svg"';
        }

        return response($qrSvg, 200, $headers);
    }
}

