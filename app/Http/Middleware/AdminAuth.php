<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    /**
     * Akses Panel Admin hanya untuk email di ADMIN_GOOGLE_EMAILS.
     * Daftar dicek ulang tiap request, jadi email yang dihapus dari .env langsung kehilangan akses.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $email = strtolower((string) $request->session()->get('admin_email', ''));
        $allowed = array_map('strtolower', config('services.google.admin_emails', []));

        $isAdmin = $request->session()->get('admin_authenticated') === true
            && $email !== ''
            && in_array($email, $allowed, true);

        if (!$isAdmin) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
            return redirect()->route('user.google.redirect');
        }

        return $next($request);
    }
}
