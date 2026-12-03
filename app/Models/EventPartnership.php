<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class EventPartnership extends Model
{
    use HasFactory;

    protected $fillable = [
        'institution_name',
        'contact_person',
        'phone',
        'email',
        'event_title',
        'category',
        'estimated_date',
        'estimated_time',
        'estimated_participants',
        'preferred_location',
        'facility_needs',
        'description',
        'proposal_path',
        'status',
        'admin_notes',
    ];

    protected $casts = [
        'facility_needs' => 'array',
        'estimated_date' => 'date',
    ];

    public function getFormattedEstimatedDateAttribute()
    {
        if (!$this->estimated_date) {
            return 'Jadwal Fleksibel / Belum Ditentukan';
        }
        return Carbon::parse($this->estimated_date)->translatedFormat('l, d F Y');
    }

    public function getCleanPhoneAttribute()
    {
        // Format to international 62 for WhatsApp direct link
        $num = preg_replace('/[^0-9]/', '', $this->phone);
        if (str_starts_with($num, '0')) {
            $num = '62' . substr($num, 1);
        }
        return $num;
    }

    public function getStatusBadgeAttribute()
    {
        return match ($this->status) {
            'APPROVED' => ['bg' => 'bg-green-100', 'text' => 'text-green-800', 'label' => 'Disetujui', 'icon' => 'fa-circle-check'],
            'CONTACTED' => ['bg' => 'bg-yellow-100', 'text' => 'text-gray-800', 'label' => 'Dihubungi', 'icon' => 'fa-phone'],
            'REJECTED' => ['bg' => 'bg-red-100', 'text' => 'text-red-800', 'label' => 'Ditolak', 'icon' => 'fa-circle-xmark'],
            default => ['bg' => 'bg-orange-100', 'text' => 'text-orange-800', 'label' => 'Menunggu Review', 'icon' => 'fa-clock'],
        };
    }
}
