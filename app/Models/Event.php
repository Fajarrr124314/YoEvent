<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'title',
        'category',
        'short_desc',
        'description',
        'banner_url',
        'banner_path',
        'location',
        'event_date',
        'start_time',
        'end_time',
        'registration_opens_at',
        'registration_closes_at',
        'quota',
        'registered_count',
        'price',
        'is_paid',
        'payment_bank_info',
        'payment_instructions',
        'certificate_template_path',
        'certificate_winner_template_path',
        'certificate_award_templates',
        'certificate_top_pos',
        'certificate_font_size',
        'certificate_award_top_pos',
        'certificate_award_font_size',
        'certificate_show_qr',
        'certificate_qr_position',
        'certificate_qr_size',
        'certificate_qr_top_pos',
        'certificate_qr_left_pos',
        'status',
        'certificate_ready',
        'organizer_contact',
        'terms',
        'benefits',
        'custom_fields',
    ];

    protected $casts = [
        'event_date' => 'date',
        'registration_opens_at' => 'datetime',
        'registration_closes_at' => 'datetime',
        'is_paid' => 'boolean',
        'certificate_ready' => 'boolean',
        'certificate_award_templates' => 'array',
        'certificate_top_pos' => 'float',
        'certificate_font_size' => 'integer',
        'certificate_award_top_pos' => 'float',
        'certificate_award_font_size' => 'integer',
        'certificate_show_qr' => 'boolean',
        'certificate_qr_size' => 'integer',
        'certificate_qr_top_pos' => 'float',
        'certificate_qr_left_pos' => 'float',
        'price' => 'float',
        'quota' => 'integer',
        'registered_count' => 'integer',
        'terms' => 'array',
        'benefits' => 'array',
        'custom_fields' => 'array',
        'archived_at' => 'datetime',
    ];

    /**
     * Acara aktif (belum diarsipkan). Dipakai untuk web pengunjung dan daftar admin.
     */
    public function scopeActive($query)
    {
        return $query->whereNull('archived_at');
    }

    /**
     * Acara yang sudah diarsipkan. Sertifikatnya tetap berlaku.
     */
    public function scopeArchived($query)
    {
        return $query->whereNotNull('archived_at');
    }

    public function getIsArchivedAttribute(): bool
    {
        return $this->archived_at !== null;
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function getBannerSrcAttribute()
    {
        if ($this->banner_path && file_exists(public_path('storage/' . $this->banner_path))) {
            return asset('storage/' . $this->banner_path);
        }
        if ($this->banner_url) {
            return $this->banner_url;
        }
        return asset('default-banner.svg');
    }

    public function getTemplateSrcAttribute()
    {
        if ($this->certificate_template_path && file_exists(public_path('storage/' . $this->certificate_template_path))) {
            return asset('storage/' . $this->certificate_template_path);
        }
        return null;
    }

    public function getWinnerTemplateSrcAttribute()
    {
        if ($this->certificate_winner_template_path && file_exists(public_path('storage/' . $this->certificate_winner_template_path))) {
            return asset('storage/' . $this->certificate_winner_template_path);
        }
        // Fallback ke template reguler jika template juara belum diunggah
        return $this->template_src;
    }

    /**
     * Mengambil path file template spesifik per kategori juara atau fallback.
     */
    public function getAwardTemplatePath(?string $awardTitle = null): ?string
    {
        if (!empty($awardTitle)) {
            $awardTemplates = $this->certificate_award_templates;
            if (is_array($awardTemplates)) {
                foreach ($awardTemplates as $key => $path) {
                    if (strcasecmp(trim($key), trim($awardTitle)) === 0 && !empty($path)) {
                        return $path;
                    }
                }
            }

            // Fallback ke template umum juara jika ada
            if ($this->certificate_winner_template_path) {
                return $this->certificate_winner_template_path;
            }
        }

        // Fallback ke template peserta reguler
        return $this->certificate_template_path;
    }

    /**
     * Mengambil URL asset template spesifik per kategori juara atau fallback.
     */
    public function getAwardTemplateSrc(?string $awardTitle = null): ?string
    {
        $path = $this->getAwardTemplatePath($awardTitle);
        if ($path && file_exists(public_path('storage/' . $path))) {
            return asset('storage/' . $path);
        }
        return $this->template_src;
    }

    /**
     * Mendapatkan daftar template per kategori juara yang terpasang di event.
     */
    public function getAllAwardTemplatesMap(): array
    {
        $list = [
            'regular' => [
                'label' => 'Peserta Biasa',
                'path' => $this->certificate_template_path,
                'src' => $this->template_src,
            ],
            'winner' => [
                'label' => 'Juara Umum (Fallback Semua Juara)',
                'path' => $this->certificate_winner_template_path,
                'src' => ($this->certificate_winner_template_path && file_exists(public_path('storage/' . $this->certificate_winner_template_path)))
                    ? asset('storage/' . $this->certificate_winner_template_path)
                    : null,
            ],
        ];

        $presets = ['Juara 1', 'Juara 2', 'Juara 3', 'Harapan 1', 'Harapan 2', 'Harapan 3', 'Juara Favorit'];
        $awardTemplates = is_array($this->certificate_award_templates) ? $this->certificate_award_templates : [];

        foreach ($presets as $p) {
            $path = $awardTemplates[$p] ?? null;
            $list[$p] = [
                'label' => $p,
                'path' => $path,
                'src' => ($path && file_exists(public_path('storage/' . $path))) ? asset('storage/' . $path) : null,
            ];
        }

        foreach ($awardTemplates as $key => $path) {
            if (!isset($list[$key])) {
                $list[$key] = [
                    'label' => $key,
                    'path' => $path,
                    'src' => ($path && file_exists(public_path('storage/' . $path))) ? asset('storage/' . $path) : null,
                ];
            }
        }

        return $list;
    }

    public function getFormattedPriceAttribute()
    {
        if (!$this->is_paid || $this->price <= 0) {
            return 'GRATIS';
        }
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getFormattedDateAttribute()
    {
        if (!$this->event_date) return '';
        return Carbon::parse($this->event_date)->translatedFormat('l, d F Y');
    }

    public function getAvailableQuotaAttribute()
    {
        return max(0, $this->quota - $this->registered_count);
    }

    public function getRegistrationStateAttribute()
    {
        if ($this->status === 'COMPLETED') {
            return 'COMPLETED';
        }
        if ($this->available_quota <= 0) {
            return 'FULL';
        }
        if ($this->registration_opens_at && now()->lt($this->registration_opens_at)) {
            return 'UPCOMING_OPEN';
        }
        if ($this->registration_closes_at && now()->gte($this->registration_closes_at)) {
            return 'CLOSED';
        }
        return 'OPEN';
    }

    public function getIsRegistrationOpenAttribute()
    {
        return $this->registration_state === 'OPEN';
    }

    public function getCountdownTargetAttribute()
    {
        if ($this->registration_state === 'UPCOMING_OPEN' && $this->registration_opens_at) {
            return [
                'type' => 'opens',
                'label' => 'Pendaftaran Dibuka Dalam',
                'datetime' => $this->registration_opens_at->timezone('Asia/Jakarta')->toIso8601String(),
                'formatted' => $this->registration_opens_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') . ' WIB',
            ];
        }
        if ($this->registration_state === 'OPEN' && $this->registration_closes_at) {
            return [
                'type' => 'closes',
                'label' => 'Pendaftaran Ditutup Dalam',
                'datetime' => $this->registration_closes_at->timezone('Asia/Jakarta')->toIso8601String(),
                'formatted' => $this->registration_closes_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') . ' WIB',
            ];
        }
        return null;
    }
}

