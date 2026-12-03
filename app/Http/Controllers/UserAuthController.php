<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\GoogleProvider;

/**
 * Satu pintu login Google untuk semua orang.
 * Email yang ada di ADMIN_GOOGLE_EMAILS otomatis dapat akses Panel Admin,
 * email lain masuk sebagai pengunjung biasa.
 */
class UserAuthController extends Controller
{
    /**
     * Arahkan ke halaman persetujuan Google.
     */
    public function redirectToGoogle(Request $request)
    {
        $parts = parse_url(url()->previous());
        $path = $parts['path'] ?? '/';
        $sameHost = ($parts['host'] ?? null) === $request->getHost();

        // Ingat halaman asal agar pengguna kembali ke sana setelah login.
        if ($sameHost && !str_starts_with($path, '/masuk') && !str_starts_with($path, '/keluar')) {
            $request->session()->put('user_return_to', $path . (isset($parts['query']) ? '?' . $parts['query'] : ''));
        }

        return $this->googleDriver()->redirect();
    }

    /**
     * Callback Google. Satu alur untuk semua; admin dibedakan dari daftar email.
     */
    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = $this->googleDriver()->user();
        } catch (\Throwable $e) {
            report($e);
            return redirect()->route('home')->with('error', 'Login Google gagal. Silakan coba lagi.');
        }

        $email = strtolower((string) $googleUser->getEmail());
        $verified = (bool) ($googleUser->user['email_verified'] ?? $googleUser->user['verified_email'] ?? false);

        if (!$verified || $email === '') {
            return redirect()->route('home')->with('error', 'Email Google belum terverifikasi. Silakan gunakan akun lain.');
        }

        // Akun pengunjung disimpan di tabel users. Hanya masuk lewat Google, jadi password acak tidak dipakai.
        $user = User::firstOrNew(['email' => $email]);
        if (!$user->exists) {
            $user->password = Str::random(40);
            $user->email_verified_at = now();
        }
        $user->name = $googleUser->getName() ?: $email;
        $user->save();

        $request->session()->regenerate();
        Auth::login($user, true);

        $returnTo = $this->safePath((string) $request->session()->pull('user_return_to', '/'));

        if (in_array($email, $this->adminEmails(), true)) {
            // Admin: tandai sesi admin lalu arahkan ke dashboard (kecuali sebelumnya dari halaman admin).
            $request->session()->put(['admin_authenticated' => true, 'admin_email' => $email]);
            $target = str_starts_with($returnTo, '/admin') ? $returnTo : route('admin.dashboard');

            return redirect($target)->with('success', 'Selamat datang di Panel Manajemen Event, ' . $user->name . '!');
        }

        // Bukan admin: pastikan tidak ada sisa sesi admin.
        $request->session()->forget(['admin_authenticated', 'admin_email']);
        if (str_starts_with($returnTo, '/admin')) {
            $returnTo = '/';
        }

        return redirect($returnTo)->with('success', 'Selamat datang, ' . $user->name . '!');
    }

    /**
     * Keluar (berlaku untuk pengunjung dan admin).
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('info', 'Anda telah keluar.');
    }

    private function adminEmails(): array
    {
        return array_map('strtolower', config('services.google.admin_emails', []));
    }

    /**
     * Hanya izinkan path relatif di situs ini (cegah open redirect).
     */
    private function safePath(string $path): string
    {
        $valid = str_starts_with($path, '/') && !str_starts_with($path, '//') && !str_contains($path, '\\');

        return $valid ? $path : '/';
    }

    private function googleDriver()
    {
        // buildProvider membuat instance baru (tidak memakai cache driver Socialite), jadi aman per request.
        return Socialite::buildProvider(GoogleProvider::class, config('services.google'))
            ->with(['prompt' => 'select_account']);
    }
}
