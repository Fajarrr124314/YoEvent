<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Certificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'certificate_number',
        'verify_token',
        'event_id',
        'participant_id',
        'registration_id',
        'role',
        'award_title',
        'issued_at',
        'pdf_path',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function participant()
    {
        return $this->belongsTo(Participant::class);
    }

    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }

    public function getFormattedIssuedAtAttribute()
    {
        return Carbon::parse($this->issued_at)->translatedFormat('d F Y');
    }

    public function getVerifyUrlAttribute()
    {
        return route('certificates.verify', $this->verify_token);
    }

    /**
     * Link unduh PDF berbasis token (tidak bisa ditebak seperti ID angka).
     */
    public function getDownloadUrlAttribute()
    {
        return route('certificates.download_token', $this->verify_token);
    }

    /**
     * Link WhatsApp langsung ke nomor peserta (dipakai admin).
     */
    public function getWhatsappShareUrlAttribute()
    {
        return $this->whatsappUrl(true);
    }

    /**
     * Link WhatsApp tanpa nomor tujuan, peserta bisa pilih kontak sendiri (dipakai di Tiket Saya).
     */
    public function getWhatsappForwardUrlAttribute()
    {
        return $this->whatsappUrl(false);
    }

    private function whatsappUrl(bool $toParticipant): ?string
    {
        $name = $this->participant->name ?? 'Peserta';
        $eventTitle = $this->event->title ?? 'Event Yogya Grand Karawang';

        $msg = $toParticipant ? "Halo {$name}! Sertifikat Anda sudah terbit.\n\n" : '';
        $msg .= "*Sertifikat {$eventTitle}*\n";
        $msg .= "Yogya Grand Karawang\n\n";
        $msg .= "Nama: {$name}\n";
        $msg .= "No. Sertifikat: {$this->certificate_number}\n\n";
        $msg .= "Unduh sertifikat (PDF):\n{$this->download_url}\n\n";
        $msg .= "Cek keaslian:\n{$this->verify_url}\n\n";
        $msg .= "Terima kasih sudah ikut serta!";

        if (!$toParticipant) {
            return 'https://wa.me/?text=' . rawurlencode($msg);
        }

        $phone = preg_replace('/[^0-9]/', '', (string) ($this->participant->phone ?? ''));
        if ($phone === '') {
            return null;
        }
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        } elseif (str_starts_with($phone, '8')) {
            $phone = '62' . $phone;
        }

        return "https://api.whatsapp.com/send?phone={$phone}&text=" . rawurlencode($msg);
    }
}
