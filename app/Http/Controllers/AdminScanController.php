<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminScanController extends Controller
{
    public function index()
    {
        return view('admin.scan');
    }

    public function processCheckIn(Request $request)
    {
        $code = trim($request->input('reg_code') ?? $request->json('reg_code') ?? '');
        if (empty($code) && $request->getContent()) {
            $data = json_decode($request->getContent(), true);
            $code = trim($data['reg_code'] ?? '');
        }

        if (empty($code)) {
            return response()->json([
                'success' => false,
                'message' => 'Kode tiket kosong.',
            ], 400);
        }

        $registration = Registration::with(['event', 'participant'])
            ->where('reg_code', $code)
            ->first();

        if (!$registration) {
            return response()->json([
                'success' => false,
                'status' => 'NOT_FOUND',
                'message' => "Tiket dengan kode [{$code}] tidak ditemukan dalam database!",
            ]);
        }

        // Acara yang sudah diarsipkan tidak menerima check-in lagi.
        if ($registration->event && $registration->event->archived_at) {
            return response()->json([
                'success' => false,
                'status' => 'ARCHIVED',
                'message' => 'Acara "' . $registration->event->title . '" sudah diarsipkan. Check-in tidak bisa dilakukan lagi.',
            ]);
        }

        // Unpaid ticket check
        if ($registration->event->is_paid && $registration->payment_status !== 'verified') {
            return response()->json([
                'success' => false,
                'status' => 'UNPAID',
                'message' => "PERINGATAN: Pembayaran tiket ini belum diverifikasi panitia!",
                'data' => [
                    'reg_code' => $registration->reg_code,
                    'participant_name' => $registration->participant->name,
                    'event_title' => $registration->event->title,
                    'payment_status' => $registration->payment_status,
                    'price' => $registration->event->formatted_price,
                ]
            ]);
        }

        // Already checked in check
        if ($registration->is_checked_in) {
            $formattedTime = optional($registration->checked_in_at)->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i:s') . ' WIB';
            return response()->json([
                'success' => false,
                'status' => 'ALREADY_CHECKED_IN',
                'message' => "Peserta ini SUDAH CHECK-IN sebelumnya pada " . $formattedTime,
                'data' => [
                    'reg_code' => $registration->reg_code,
                    'participant_name' => $registration->participant->name,
                    'event_title' => $registration->event->title,
                    'checked_in_at' => $formattedTime,
                ]
            ]);
        }

        // Check in successful
        $nowWib = now()->timezone('Asia/Jakarta');
        $registration->update([
            'is_checked_in' => true,
            'status' => 'CHECKED_IN',
            'checked_in_at' => $nowWib,
        ]);

        // Auto create certificate
        if (!Certificate::where('registration_id', $registration->id)->exists()) {
            Certificate::create([
                'certificate_number' => 'YKR-CERT-' . date('Y') . '-' . mt_rand(10000, 99999),
                'verify_token' => 'ykr-' . Str::random(12),
                'event_id' => $registration->event_id,
                'participant_id' => $registration->participant_id,
                'registration_id' => $registration->id,
                'role' => 'Peserta',
                'issued_at' => $nowWib,
            ]);
        }

        return response()->json([
            'success' => true,
            'status' => 'SUCCESS',
            'message' => "Check-in Berhasil! Selamat Datang di Yogya Grand Karawang.",
            'data' => [
                'reg_code' => $registration->reg_code,
                'participant_name' => $registration->participant->name,
                'event_title' => $registration->event->title,
                'phone' => $registration->participant->phone,
                'checked_in_at' => $nowWib->format('H:i:s') . ' WIB',
                'checked_in_date' => $nowWib->translatedFormat('d M Y'),
            ]
        ]);
    }
}

