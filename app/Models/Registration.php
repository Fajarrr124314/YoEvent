<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class Registration extends Model
{
    use HasFactory;

    protected $fillable = [
        'reg_code',
        'event_id',
        'participant_id',
        'status',
        'is_checked_in',
        'checked_in_at',
        'custom_data',
        'payment_status',
        'payment_proof_path',
        'award_title',
        'verified_at',
        'verified_by',
    ];

    protected $casts = [
        'is_checked_in' => 'boolean',
        'checked_in_at' => 'datetime',
        'verified_at' => 'datetime',
        'custom_data' => 'array',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function participant()
    {
        return $this->belongsTo(Participant::class);
    }

    public function certificate()
    {
        return $this->hasOne(Certificate::class);
    }

    public function getPaymentProofSrcAttribute()
    {
        if ($this->payment_proof_path && file_exists(public_path('storage/' . $this->payment_proof_path))) {
            return asset('storage/' . $this->payment_proof_path);
        }
        return null;
    }

    /**
     * Generate WhatsApp ticket dispatch URL for participant
     */
    public function getWhatsappShareUrlAttribute()
    {
        $cleanPhone = preg_replace('/[^0-9]/', '', $this->participant->phone ?? '');
        if (str_starts_with($cleanPhone, '0')) {
            $cleanPhone = '62' . substr($cleanPhone, 1);
        } elseif (str_starts_with($cleanPhone, '8')) {
            // Form menyimpan nomor tanpa 0 (mis. 812...). Tanpa 62, WhatsApp membacanya sebagai kode negara lain.
            $cleanPhone = '62' . $cleanPhone;
        }

        $eventTitle = $this->event->title ?? 'Event Yogya Grand Karawang';
        $eventDate = $this->event->formatted_date ?? '';
        $eventTime = ($this->event->start_time ?? '') . ' - ' . ($this->event->end_time ?? '');
        $eventLocation = $this->event->location ?? 'Yogya Grand Karawang (Jl. Kertabumi No. 43)';
        $ticketUrl = route('tickets.show', $this->reg_code);

        $msg = "Halo {$this->participant->name}! 🌟\n\n";
        $msg .= "Berikut adalah Tiket Masuk Resmi Anda untuk event di *Yogya Grand Karawang*:\n\n";
        $msg .= "🎟️ *Kode Tiket*: {$this->reg_code}\n";
        $msg .= "📌 *Event*: {$eventTitle}\n";
        $msg .= "📅 *Tanggal*: {$eventDate}\n";
        $msg .= "⏰ *Waktu*: {$eventTime}\n";
        $msg .= "📍 *Lokasi*: {$eventLocation}\n\n";
        $msg .= "Tunjukkan link e-tiket berikut kepada panitia saat kedatangan untuk scan QR Code:\n";
        $msg .= "👉 {$ticketUrl}\n\n";
        $msg .= "Terima kasih dan sampai jumpa di Yogya Grand Karawang!\n_Belanja Cerdas, Seru, dan Bersahabat_";

        return "https://api.whatsapp.com/send?phone={$cleanPhone}&text=" . urlencode($msg);
    }
}

