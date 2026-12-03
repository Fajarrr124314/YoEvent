<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Event;
use App\Models\Participant;
use App\Models\Registration;
use App\Models\Certificate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

echo "=== MEMULAI SEEDING DATA DUMMY QUALITY CONTROL ===\n";

DB::transaction(function () {
    // 1. Bersihkan sertifikat, registrasi, peserta, dan event lama
    echo "1. Menghapus data sertifikat, registrasi, peserta, dan event lama...\n";
    Certificate::query()->delete();
    Registration::query()->delete();
    Participant::query()->delete();
    Event::query()->delete();

    // 2. Buat Acara Dummy 1: Lomba Mewarnai (Ada Juara & Peserta Biasa)
    echo "2. Membuat Acara 1: Lomba Mewarnai Anak Ceria Yogya (Acara Lomba)...\n";
    $event1 = Event::create([
        'title' => 'Lomba Mewarnai Anak Ceria Yogya',
        'slug' => 'lomba-mewarnai-anak-ceria-yogya',
        'category' => 'LOMBA',
        'short_desc' => 'Lomba mewarnai anak tingkat TK & SD se-Kabupaten Karawang berhadiah piala & sertifikat.',
        'description' => 'Ajang kreativitas anak menyambut liburan sekolah bersama Yogya Grand Karawang. Dilengkapi fasilitas meja mewarnai, goody bag, dan sertifikat resmi.',
        'banner_url' => 'https://images.unsplash.com/photo-1596495578065-6e0763fa1178?auto=format&fit=crop&w=1200&q=80',
        'location' => 'Lantai 3 FoodLife, Yogya Grand Karawang',
        'event_date' => Carbon::now()->addDays(7),
        'start_time' => '09:00',
        'end_time' => '12:00',
        'registration_opens_at' => Carbon::now()->subDays(5),
        'registration_closes_at' => Carbon::now()->addDays(6),
        'quota' => 50,
        'registered_count' => 8,
        'price' => 0,
        'is_paid' => false,
        'certificate_ready' => true,
        'certificate_top_pos' => 52.8,
        'certificate_font_size' => 32,
        'certificate_show_qr' => true,
        'certificate_qr_position' => 'bottom_center',
        'certificate_qr_size' => 75,
        'certificate_qr_top_pos' => 83.5,
        'certificate_qr_left_pos' => 50.0,
        'certificate_template_path' => 'templates/cert_6_1795670712.jpg',
        'certificate_winner_template_path' => 'templates/cert_winner_6_juara-1_1795678874.jpg',
        'certificate_award_templates' => [
            'Juara 1' => 'templates/cert_winner_6_juara-1_1795678874.jpg',
        ],
        'status' => 'UPCOMING',
        'terms' => [
            'Usia peserta 4 - 8 tahun.',
            'Membawa meja gambar & alat mewarnai sendiri (krayon).',
            'Kertas gambar A3 disediakan oleh panitia.',
        ],
        'benefits' => [
            'Sertifikat Resmi Cetak & Digital',
            'Goody bag & Snack',
            'Piala & Voucher Belanja untuk Pemenang',
        ],
    ]);

    // Data Pendaftar Acara 1: 4 Pemenang Juara & 4 Peserta Biasa
    $participantsEvent1 = [
        ['name' => 'FAJAR NUR FARRIJAL', 'email' => 'fajar@yogyakarawang.com', 'phone' => '081234567890', 'award' => 'Juara 1'],
        ['name' => 'SITI AISYAH NURJANAH', 'email' => 'siti.aisyah@example.com', 'phone' => '081234567891', 'award' => 'Juara 2'],
        ['name' => 'BIMA ADITYA PUTRA', 'email' => 'bima.aditya@example.com', 'phone' => '081234567892', 'award' => 'Juara 3'],
        ['name' => 'CLARA ANGGRAINI', 'email' => 'clara.anggra@example.com', 'phone' => '081234567893', 'award' => 'Juara Favorit'],
        ['name' => 'AHMAD HIDAYAT', 'email' => 'ahmad.hidayat@example.com', 'phone' => '081234567894', 'award' => null],
        ['name' => 'DINA MARLINA', 'email' => 'dina.marlina@example.com', 'phone' => '081234567895', 'award' => null],
        ['name' => 'EKO PRASETYO', 'email' => 'eko.prasetyo@example.com', 'phone' => '081234567896', 'award' => null],
        ['name' => 'GITA LESTARI', 'email' => 'gita.lestari@example.com', 'phone' => '081234567897', 'award' => null],
    ];

    $certNumSeq = 1;
    foreach ($participantsEvent1 as $pData) {
        $p = Participant::create([
            'name' => $pData['name'],
            'email' => $pData['email'],
            'phone' => $pData['phone'],
        ]);

        $r = Registration::create([
            'reg_code' => 'YKR-REG-' . strtoupper(Str::random(6)),
            'event_id' => $event1->id,
            'participant_id' => $p->id,
            'is_checked_in' => true,
            'status' => 'CHECKED_IN',
            'checked_in_at' => Carbon::now()->subMinutes(rand(10, 120)),
            'award_title' => $pData['award'],
            'payment_status' => 'free',
        ]);

        Certificate::create([
            'certificate_number' => 'YKR-CERT-' . date('Y') . '-' . str_pad($certNumSeq++, 5, '0', STR_PAD_LEFT),
            'verify_token' => 'ykr-' . Str::lower(Str::random(12)),
            'event_id' => $event1->id,
            'participant_id' => $p->id,
            'registration_id' => $r->id,
            'role' => $pData['award'] ? 'Sebagai ' . $pData['award'] : 'Sebagai Peserta',
            'award_title' => $pData['award'],
            'issued_at' => Carbon::now(),
        ]);
    }

    // 3. Buat Acara Dummy 2: Cooking Class & Baking Master (Non-Lomba, Semua Peserta Biasa)
    echo "3. Membuat Acara 2: Cooking Class & Baking Master (Acara Non-Lomba)...\n";
    $event2 = Event::create([
        'title' => 'Cooking Class & Baking Master Yogya',
        'slug' => 'cooking-class-baking-master-yogya',
        'category' => 'WORKSHOP',
        'short_desc' => 'Workshop kreasi kue & masakan nusantara bersama chef profesional Yogya Grand Karawang.',
        'description' => 'Pelatihan memasak praktis, tips membuat pastry lezat, dan teknik baking langsung dipandu oleh Chef berpengalaman. Seluruh peserta mendapatkan apron dan bahan masakan.',
        'banner_url' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1200&q=80',
        'location' => 'Area Cooking Ground Lt. 2, Yogya Grand Karawang',
        'event_date' => Carbon::now()->addDays(14),
        'start_time' => '10:00',
        'end_time' => '14:00',
        'registration_opens_at' => Carbon::now()->subDays(3),
        'registration_closes_at' => Carbon::now()->addDays(13),
        'quota' => 30,
        'registered_count' => 5,
        'price' => 25000,
        'is_paid' => true,
        'payment_bank_info' => 'BCA 1234567890 a.n PT Yogya Grand Karawang',
        'payment_instructions' => 'Transfer sesuai nominal Rp 25.000 dan konfirmasi pembayaran di meja registrasi.',
        'certificate_ready' => true,
        'certificate_top_pos' => 52.8,
        'certificate_font_size' => 32,
        'certificate_show_qr' => true,
        'certificate_qr_position' => 'bottom_center',
        'certificate_qr_size' => 75,
        'certificate_qr_top_pos' => 83.5,
        'certificate_qr_left_pos' => 50.0,
        'certificate_template_path' => 'templates/cert_6_1795670712.jpg',
        'status' => 'UPCOMING',
        'terms' => [
            'Wajib hadir 15 menit sebelum acara dimulai.',
            'Mengenakan pakaian yang nyaman untuk memasak.',
        ],
        'benefits' => [
            'Sertifikat Workshop Resmi',
            'Apron Eksklusif Yogya',
            'Hasil Olahan Masakan Boleh Dibawa Pulang',
        ],
    ]);

    // Data Pendaftar Acara 2: 5 Peserta Biasa (Semua non-juara)
    $participantsEvent2 = [
        ['name' => 'RIZKY RAMADHAN', 'email' => 'rizky.ramadhan@example.com', 'phone' => '081345678901'],
        ['name' => 'DEWI SUSANTI', 'email' => 'dewi.susanti@example.com', 'phone' => '081345678902'],
        ['name' => 'HENDRA KURNIAWAN', 'email' => 'hendra.kurniawan@example.com', 'phone' => '081345678903'],
        ['name' => 'INDAH PERMATASARI', 'email' => 'indah.permatasari@example.com', 'phone' => '081345678904'],
        ['name' => 'JOKO WIDODO', 'email' => 'joko.widodo@example.com', 'phone' => '081345678905'],
    ];

    foreach ($participantsEvent2 as $pData) {
        $p = Participant::create([
            'name' => $pData['name'],
            'email' => $pData['email'],
            'phone' => $pData['phone'],
        ]);

        $r = Registration::create([
            'reg_code' => 'YKR-REG-' . strtoupper(Str::random(6)),
            'event_id' => $event2->id,
            'participant_id' => $p->id,
            'is_checked_in' => true,
            'status' => 'CHECKED_IN',
            'checked_in_at' => Carbon::now()->subMinutes(rand(10, 120)),
            'award_title' => null, // Tidak ada juara
            'payment_status' => 'verified',
        ]);

        Certificate::create([
            'certificate_number' => 'YKR-CERT-' . date('Y') . '-' . str_pad($certNumSeq++, 5, '0', STR_PAD_LEFT),
            'verify_token' => 'ykr-' . Str::lower(Str::random(12)),
            'event_id' => $event2->id,
            'participant_id' => $p->id,
            'registration_id' => $r->id,
            'role' => 'Sebagai Peserta',
            'award_title' => null,
            'issued_at' => Carbon::now(),
        ]);
    }
});

echo "=== SEEDING BERHASIL SELESAI DENGAN SEMPURNA! ===\n";
echo "Ringkasan Data:\n";
echo "- Acara 1: Lomba Mewarnai Anak Ceria Yogya (4 Juara: Juara 1, 2, 3, Favorit + 4 Peserta Biasa)\n";
echo "- Acara 2: Cooking Class & Baking Master Yogya (5 Peserta Biasa, Non-Lomba)\n";
