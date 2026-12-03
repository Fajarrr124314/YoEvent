<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Registration;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

/**
 * Halaman akun pengunjung: daftar event yang diikuti, QR tiket, dan sertifikat yang sudah terbit.
 * Data dicocokkan dengan email akun Google (email yang dipakai saat mendaftar).
 */
class UserAccountController extends Controller
{
    public function index(Request $request)
    {
        $email = strtolower((string) $request->user()->email);

        $registrations = Registration::with(['event', 'participant'])
            ->whereHas('participant', fn ($q) => $q->whereRaw('LOWER(email) = ?', [$email]))
            ->latest()
            ->get()
            ->filter(fn ($r) => $r->event !== null)
            ->values();

        // Sertifikat diambil langsung dari email peserta (bukan dari pendaftaran), jadi tetap muncul
        // walaupun acaranya diarsipkan atau data pendaftarannya dihapus admin.
        $allCertificates = Certificate::with(['event', 'participant'])
            ->whereHas('participant', fn ($q) => $q->whereRaw('LOWER(email) = ?', [$email]))
            ->latest('issued_at')
            ->get()
            ->filter(fn ($c) => $c->event !== null && $c->event->certificate_ready);

        $certificates = $allCertificates->keyBy(fn ($c) => $c->event_id . '-' . $c->participant_id);

        // Sertifikat yang pendaftarannya sudah tidak ada di daftar tiket.
        $shownKeys = $registrations->map(fn ($r) => $r->event_id . '-' . $r->participant_id)->flip();
        $otherCertificates = $allCertificates
            ->reject(fn ($c) => $shownKeys->has($c->event_id . '-' . $c->participant_id))
            ->unique(fn ($c) => $c->event_id . '-' . $c->participant_id)
            ->values();

        return view('account.index', compact('registrations', 'certificates', 'otherCertificates'));
    }

    public function ticket(Request $request, string $reg_code)
    {
        $email = strtolower((string) $request->user()->email);

        // Hanya pemilik tiket yang bisa membuka QR. Tiket milik orang lain dibalas 404.
        $registration = Registration::with(['event', 'participant'])
            ->where('reg_code', $reg_code)
            ->whereHas('participant', fn ($q) => $q->whereRaw('LOWER(email) = ?', [$email]))
            ->firstOrFail();

        $qrCodeSvg = QrCode::size(220)
            ->color(216, 26, 34)
            ->generate($registration->reg_code);

        $backUrl = route('user.account');

        return view('tickets.show', compact('registration', 'qrCodeSvg', 'backUrl'));
    }
}
