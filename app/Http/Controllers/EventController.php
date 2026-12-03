<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Participant;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function show($slug)
    {
        $event = Event::active()->where('slug', $slug)->firstOrFail();
        return view('events.show', compact('event'));
    }

    public function register(Request $request, $slug)
    {
        // Wajib login Google terlebih dahulu
        if (!Auth::check()) {
            $request->session()->put('user_return_to', '/' . ltrim($request->path(), '/'));
            return redirect()->route('user.google.redirect')
                ->with('info', 'Silakan masuk dengan akun Google terlebih dahulu untuk mendaftar event.');
        }

        $user = $request->user();
        $event = Event::active()->where('slug', $slug)->firstOrFail();

        // Validation
        if ($event->status === 'COMPLETED') {
            return back()->with('error', 'Pendaftaran untuk event ini telah ditutup karena kegiatan telah selesai.');
        }

        if ($event->available_quota <= 0) {
            return back()->with('error', 'Mohon maaf, kuota peserta untuk event ini sudah penuh.');
        }

        if ($event->registration_opens_at && now()->lt($event->registration_opens_at)) {
            $timeStr = $event->registration_opens_at->timezone('Asia/Jakarta')->translatedFormat('l, d F Y H:i') . ' WIB';
            return back()->with('error', "Pendaftaran untuk event ini belum dibuka. Pendaftaran akan dibuka otomatis pada {$timeStr}.");
        }

        if ($event->registration_closes_at && now()->gte($event->registration_closes_at)) {
            return back()->with('error', 'Mohon maaf, waktu pendaftaran untuk event ini telah resmi ditutup.');
        }

        // Email dikunci dari akun Google — tidak bisa dimanipulasi via form
        $email = strtolower($user->email);
        $name = $request->input('name', $user->name);

        $rules = [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'institution' => 'nullable|string|max:255',
        ];

        if ($event->is_paid) {
            $rules['payment_proof'] = 'required|image|mimes:jpeg,png,jpg,webp|max:4096';
        }

        // Custom fields validation
        $customFields = $event->custom_fields ?? [];
        foreach ($customFields as $field) {
            $fieldId = 'custom_' . $field['id'];
            if (!empty($field['required'])) {
                $rules[$fieldId] = 'required';
            }
        }

        $request->validate($rules, [
            'name.required' => 'Nama lengkap wajib diisi.',
            'phone.required' => 'Nomor WhatsApp / HP wajib diisi.',
            'payment_proof.required' => 'Bukti pembayaran wajib diunggah untuk event berbayar ini.',
            'payment_proof.image' => 'File bukti transfer harus berupa gambar (JPG/PNG/WEBP).',
            'payment_proof.max' => 'Ukuran gambar maksimal 4MB.',
        ]);

        // Find or create participant — email terkunci dari akun Google
        $cleanPhone = preg_replace('/[^0-9]/', '', $request->phone);
        $participant = Participant::where('email', $email)->first();

        if ($participant) {
            $participant->update([
                'name' => $name,
                'phone' => $cleanPhone,
                'institution' => $request->institution ?? $participant->institution,
            ]);
        } else {
            $participant = Participant::create([
                'name' => $name,
                'email' => $email,
                'phone' => $cleanPhone,
                'institution' => $request->institution,
            ]);
        }

        // Check if already registered for this event
        $existing = Registration::where('event_id', $event->id)
            ->where('participant_id', $participant->id)
            ->first();

        if ($existing) {
            return redirect()->route('tickets.show', $existing->reg_code)
                ->with('info', 'Anda sudah pernah mendaftar pada event ini. Berikut adalah e-tiket Anda.');
        }

        // Handle custom data
        $customData = [];
        foreach ($customFields as $field) {
            $key = 'custom_' . $field['id'];
            if ($request->has($key)) {
                $customData[$field['id']] = $request->input($key);
            }
        }

        // Handle payment upload
        $paymentProofPath = null;
        $paymentStatus = $event->is_paid ? 'pending' : 'free';

        if ($request->hasFile('payment_proof')) {
            $file = $request->file('payment_proof');
            $filename = 'proof_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $paymentProofPath = $file->storeAs('payments', $filename, 'public');
        }

        // Generate reg_code: e.g. YKR-FW26-7842
        $prefix = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $event->slug), 0, 4));
        $regCode = 'YKR-' . $prefix . '-' . mt_rand(1000, 9999);
        while (Registration::where('reg_code', $regCode)->exists()) {
            $regCode = 'YKR-' . $prefix . '-' . mt_rand(1000, 9999);
        }

        $registration = Registration::create([
            'reg_code' => $regCode,
            'event_id' => $event->id,
            'participant_id' => $participant->id,
            'status' => 'REGISTERED',
            'is_checked_in' => false,
            'custom_data' => $customData,
            'payment_status' => $paymentStatus,
            'payment_proof_path' => $paymentProofPath,
        ]);

        $event->increment('registered_count');

        return redirect()->route('tickets.show', $registration->reg_code)
            ->with('success', 'Pendaftaran Berhasil! Simpan e-tiket ini dan kirimkan ke WhatsApp Anda.');
    }
}

