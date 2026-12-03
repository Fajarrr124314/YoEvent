<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\Participant;
use App\Models\Registration;
use App\Models\Certificate;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Fun Walk & Zumba Party
        $evt1 = Event::create([
            'slug' => 'fun-walk-zumba-yogya-2026',
            'title' => 'Fun Walk & Zumba Party Grand Karawang 2026',
            'category' => 'Olahraga & Sehat',
            'short_desc' => 'Jalan santai keluarga dan zumba bersama instruktur berlisensi nasional berhadiah sepeda motor!',
            'description' => 'Ajang kumpul sehat keluarga terbesar di Karawang! Menempuh rute seru mengelilingi pusat kota Karawang dan kembali finish di Yogya Grand Karawang Jl. Kertabumi. Dilanjutkan dengan festival zumba massal, panggung musik, food bazaar FoodLife, dan pengundian doorprize utama sepeda motor serta aneka hadiah elektronik menarik.',
            'banner_url' => 'https://images.unsplash.com/photo-1476480862126-209bfaa8edc8?q=80&w=1200&auto=format&fit=crop',
            'location' => 'Lobby & Parkir Utama, Yogya Grand Karawang (Jl. Kertabumi No. 43)',
            'event_date' => '2026-11-28',
            'start_time' => '06:00 WIB',
            'end_time' => '11:30 WIB',
            'quota' => 350,
            'registered_count' => 1,
            'price' => 0,
            'is_paid' => false,
            'status' => 'UPCOMING',
            'certificate_ready' => false,
            'organizer_contact' => '0812-9876-5432 (CS Event Yogya Karawang)',
            'terms' => [
                'Pendaftaran terbuka untuk umum dan seluruh anggota keluarga.',
                'Peserta wajib mengenakan pakaian olahraga yang nyaman dan bersepatu.',
                'Check-in dibuka mulai pukul 05:30 WIB di booth Registrasi Jl. Kertabumi.',
                'Kupon doorprize dan e-Sertifikat kehadiran akan diberikan saat check-in.'
            ],
            'benefits' => [
                'T-Shirt Fun Walk eksklusif Yogya Grand Karawang',
                'Goodie Bag & Voucher Belanja Supermarket Yogya Rp 50.000',
                'Medali finisher bagi 100 pelari pertama',
                'Snack box & air mineral gratis',
                'e-Sertifikat Resmi Kehadiran'
            ],
            'custom_fields' => [
                [
                    'id' => 'ukuran_baju',
                    'label' => 'Ukuran Kaos Fun Walk',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['S', 'M', 'L', 'XL', 'XXL']
                ]
            ]
        ]);

        // 2. Lomba Mewarnai (Event Berbayar dengan Konfirmasi Bukti Transfer)
        $evt2 = Event::create([
            'slug' => 'lomba-mewarnai-anak-ceria',
            'title' => 'Lomba Mewarnai & Menggambar Anak Ceria Grand Karawang',
            'category' => 'Anak & Keluarga',
            'short_desc' => 'Asah kreativitas buah hati Anda! Kategori TK & SD dengan total hadiah tabungan & trofi jutaan rupiah.',
            'description' => 'Kompetisi mewarnai dan menggambar bertema "Cita-citaku dan Kebersamaan Keluarga". Diselenggarakan untuk mengasah motorik dan imajinasi anak-anak Karawang di arena bermain KiDZiLLA Yogya Grand Karawang Jl. Kertabumi No. 43.',
            'banner_url' => 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?q=80&w=1200&auto=format&fit=crop',
            'location' => 'Lantai 2 - Area Bermain KiDZiLLA, Yogya Grand Karawang (Jl. Kertabumi No. 43)',
            'event_date' => '2026-12-05',
            'start_time' => '09:00 WIB',
            'end_time' => '13:00 WIB',
            'quota' => 150,
            'registered_count' => 0,
            'price' => 35000,
            'is_paid' => true,
            'payment_bank_info' => "Bank BCA: 109-8877-665\na.n. PT Akur Pratama (YOGYA GROUP)\natau QRIS Yogya Karawang di kasir Lt. 1",
            'payment_instructions' => "1. Transfer biaya pendaftaran sebesar Rp 35.000 ke rekening BCA di atas.\n2. Simpan struk/tangkapan layar bukti pembayaran.\n3. Unggah bukti saat pengisian formulir pendaftaran ini.",
            'status' => 'UPCOMING',
            'certificate_ready' => false,
            'organizer_contact' => '0857-1122-3344 (Panitia Lomba Anak)',
            'terms' => [
                'Kategori A: PAUD/TK (Mewarnai pola kertas disediakan panitia)',
                'Kategori B: SD Kelas 1-3 (Mewarnai & melengkapi background)',
                'Membawa meja lipat dan alat mewarnai (crayon/pensil warna) sendiri.',
                'Waktu pengerjaan karya maksimal 90 menit.'
            ],
            'benefits' => [
                'Piala Juara 1, 2, 3 dan Juara Harapan',
                'Uang pembinaan total Rp 5.000.000',
                'Goodie Bag produk perlengkapan sekolah',
                'Voucher bermain KiDZiLLA senilai Rp 50.000',
                'e-Sertifikat Resmi untuk seluruh peserta'
            ],
            'custom_fields' => [
                [
                    'id' => 'kategori_lomba',
                    'label' => 'Kategori Lomba',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Kategori A (PAUD/TK)', 'Kategori B (SD Kelas 1-3)']
                ],
                [
                    'id' => 'usia_anak',
                    'label' => 'Usia Anak (Tahun)',
                    'type' => 'number',
                    'required' => true
                ]
            ]
        ]);

        // 3. Nusantara Cooking Festival
        $evt3 = Event::create([
            'slug' => 'nusantara-cooking-festival',
            'title' => 'Nusantara Cooking Festival & Masterclass Bersama Chef Yogya',
            'category' => 'Kuliner & Lifestyle',
            'short_desc' => 'Eksplorasi resep legendaris nusantara dan live cooking demo bersama chef profesional FoodLife.',
            'description' => 'Belajar teknik masak masakan khas Sunda modern dan fusion nusantara langsung dari chef ternama di FoodLife Yogya Grand Karawang Jl. Kertabumi. Nikmati sesi mencicipi gratis dan tips belanja bahan segar dari Supermarket Yogya.',
            'banner_url' => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?q=80&w=1200&auto=format&fit=crop',
            'location' => 'Lantai 3 - Area FoodLife, Yogya Grand Karawang (Jl. Kertabumi No. 43)',
            'event_date' => '2026-11-15',
            'start_time' => '13:30 WIB',
            'end_time' => '17:00 WIB',
            'quota' => 80,
            'registered_count' => 0,
            'price' => 0,
            'is_paid' => false,
            'status' => 'ONGOING',
            'certificate_ready' => false,
            'organizer_contact' => '0813-4455-6677 (Divisi Kuliner FoodLife)',
            'terms' => [
                'Peserta hadir 15 menit sebelum acara dimulai.',
                'Sesi interaktif tanya jawab & praktek plating terbatas untuk peserta terdaftar.'
            ],
            'benefits' => [
                'Buku e-Recipe Nusantara eksklusif',
                'Tasting portion masakan demo chef',
                'Apron memasak Yogya Grand Karawang',
                'e-Sertifikat Workshop Kuliner Resmi'
            ]
        ]);

        // 4. K-Pop Dance Cover
        $evt4 = Event::create([
            'slug' => 'kpop-dance-cover-championship-2026',
            'title' => 'Karawang K-Pop Dance Cover Championship 2026',
            'category' => 'Komunitas & Seni',
            'short_desc' => 'Kompetisi dance cover K-Pop paling bergengsi di Karawang dengan panggung megah Atrium Utama!',
            'description' => 'Panggung unjuk bakat dance cover grup dan solois bertalenta se-Jawa Barat di Atrium Utama Yogya Grand Karawang Jl. Kertabumi No. 43.',
            'banner_url' => 'https://images.unsplash.com/photo-1547153760-18fc86324498?q=80&w=1200&auto=format&fit=crop',
            'location' => 'Atrium Utama Lantai 1, Yogya Grand Karawang (Jl. Kertabumi No. 43)',
            'event_date' => '2026-10-25',
            'start_time' => '10:00 WIB',
            'end_time' => '19:00 WIB',
            'quota' => 60,
            'registered_count' => 2,
            'price' => 0,
            'is_paid' => false,
            'status' => 'COMPLETED',
            'certificate_ready' => true,
            'organizer_contact' => '0878-9988-7766 (K-Community Karawang)',
            'terms' => [
                'Event telah selesai dilaksanakan dengan sukses.',
                'Sertifikat resmi penghargaan telah diterbitkan dan dapat diunduh/diverifikasi.'
            ],
            'benefits' => [
                'Piala Bergilir Yogya Grand Karawang',
                'Uang tunai pembinaan Rp 10.000.000',
                'e-Sertifikat Kejuaraan & Partisipasi Ber-QR Code Terverifikasi'
            ]
        ]);

        // Initial Participants
        $part1 = Participant::create([
            'name' => 'Nadhira Putri Salsabila',
            'email' => 'nadhira.putri@gmail.com',
            'phone' => '081287654321',
            'institution' => 'Karawang Dance Academy'
        ]);

        $part2 = Participant::create([
            'name' => 'Rizky Ramadhan',
            'email' => 'rizky.ramadhan@gmail.com',
            'phone' => '085712349876',
            'institution' => 'SMKN 1 Karawang'
        ]);

        $part3 = Participant::create([
            'name' => 'Siti Aminah Wijaya',
            'email' => 'siti.aminah@gmail.com',
            'phone' => '081399887711',
            'institution' => 'Komunitas Senam Karawang'
        ]);

        // Initial Registrations
        $reg1 = Registration::create([
            'reg_code' => 'YKR-KPOP-001',
            'event_id' => $evt4->id,
            'participant_id' => $part1->id,
            'status' => 'CHECKED_IN',
            'is_checked_in' => true,
            'checked_in_at' => '2026-10-25 09:45:00',
            'payment_status' => 'free',
        ]);

        $reg2 = Registration::create([
            'reg_code' => 'YKR-KPOP-002',
            'event_id' => $evt4->id,
            'participant_id' => $part2->id,
            'status' => 'CHECKED_IN',
            'is_checked_in' => true,
            'checked_in_at' => '2026-10-25 10:05:00',
            'payment_status' => 'free',
        ]);

        $reg3 = Registration::create([
            'reg_code' => 'YKR-FW-001',
            'event_id' => $evt1->id,
            'participant_id' => $part3->id,
            'status' => 'REGISTERED',
            'is_checked_in' => false,
            'checked_in_at' => null,
            'payment_status' => 'free',
            'custom_data' => ['ukuran_baju' => 'L']
        ]);

        // Initial Certificates
        Certificate::create([
            'certificate_number' => 'YKR-CERT-2026-88001',
            'verify_token' => 'ykr-token-kpop-01',
            'event_id' => $evt4->id,
            'participant_id' => $part1->id,
            'registration_id' => $reg1->id,
            'role' => 'Juara 1 K-Pop Dance Cover',
            'issued_at' => '2026-10-25 20:00:00',
        ]);

        Certificate::create([
            'certificate_number' => 'YKR-CERT-2026-88002',
            'verify_token' => 'ykr-token-kpop-02',
            'event_id' => $evt4->id,
            'participant_id' => $part2->id,
            'registration_id' => $reg2->id,
            'role' => 'Peserta Terbaik',
            'issued_at' => '2026-10-25 20:00:00',
        ]);
    }
}

