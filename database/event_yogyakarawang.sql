-- Database Dump for Event.YogyaGrandKarawang
-- Generated for cPanel / Shared Hosting / Laragon
-- Date: 2026-11-13 03:06:03

SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS `events`;
CREATE TABLE `events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_desc` text COLLATE utf8mb4_unicode_ci,
  `description` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `banner_url` text COLLATE utf8mb4_unicode_ci,
  `banner_path` text COLLATE utf8mb4_unicode_ci,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Lantai 1 - Atrium Utama, Yogya Grand Karawang (Jl. Kertabumi No. 43)',
  `event_date` date NOT NULL,
  `start_time` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '08:00 WIB',
  `end_time` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '12:00 WIB',
  `quota` int NOT NULL DEFAULT '100',
  `registered_count` int NOT NULL DEFAULT '0',
  `price` decimal(12,2) NOT NULL DEFAULT '0.00',
  `is_paid` tinyint(1) NOT NULL DEFAULT '0',
  `payment_bank_info` text COLLATE utf8mb4_unicode_ci,
  `payment_instructions` text COLLATE utf8mb4_unicode_ci,
  `certificate_template_path` text COLLATE utf8mb4_unicode_ci,
  `status` enum('UPCOMING','ONGOING','COMPLETED') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'UPCOMING',
  `certificate_ready` tinyint(1) NOT NULL DEFAULT '0',
  `organizer_contact` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `terms` json DEFAULT NULL,
  `benefits` json DEFAULT NULL,
  `custom_fields` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `events_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `events` (`id`, `slug`, `title`, `category`, `short_desc`, `description`, `banner_url`, `banner_path`, `location`, `event_date`, `start_time`, `end_time`, `quota`, `registered_count`, `price`, `is_paid`, `payment_bank_info`, `payment_instructions`, `certificate_template_path`, `status`, `certificate_ready`, `organizer_contact`, `terms`, `benefits`, `custom_fields`, `created_at`, `updated_at`) VALUES
('1', 'fun-walk-zumba-yogya-2026', 'Fun Walk & Zumba Party Grand Karawang 2026', 'Olahraga & Sehat', 'Jalan santai keluarga dan zumba bersama instruktur berlisensi nasional berhadiah sepeda motor!', 'Ajang kumpul sehat keluarga terbesar di Karawang! Menempuh rute seru mengelilingi pusat kota Karawang dan kembali finish di Yogya Grand Karawang Jl. Kertabumi. Dilanjutkan dengan festival zumba massal, panggung musik, food bazaar FoodLife, dan pengundian doorprize utama sepeda motor serta aneka hadiah elektronik menarik.', 'https://images.unsplash.com/photo-1476480862126-209bfaa8edc8?q=80&w=1200&auto=format&fit=crop', NULL, 'Lobby & Parkir Utama, Yogya Grand Karawang (Jl. Kertabumi No. 43)', '2026-11-28', '06:00 WIB', '11:30 WIB', '350', '2', '0.00', '0', NULL, NULL, NULL, 'UPCOMING', '0', '0812-9876-5432 (CS Event Yogya Karawang)', '[\"Pendaftaran terbuka untuk umum dan seluruh anggota keluarga.\", \"Peserta wajib mengenakan pakaian olahraga yang nyaman dan bersepatu.\", \"Check-in dibuka mulai pukul 05:30 WIB di booth Registrasi Jl. Kertabumi.\", \"Kupon doorprize dan e-Sertifikat kehadiran akan diberikan saat check-in.\"]', '[\"T-Shirt Fun Walk eksklusif Yogya Grand Karawang\", \"Goodie Bag & Voucher Belanja Supermarket Yogya Rp 50.000\", \"Medali finisher bagi 100 pelari pertama\", \"Snack box & air mineral gratis\", \"e-Sertifikat Resmi Kehadiran\"]', '[{\"id\": \"ukuran_baju\", \"type\": \"select\", \"label\": \"Ukuran Kaos Fun Walk\", \"options\": [\"S\", \"M\", \"L\", \"XL\", \"XXL\"], \"required\": true}]', '2026-11-13 01:55:37', '2026-11-13 02:05:19'),
('2', 'lomba-mewarnai-anak-ceria', 'Lomba Mewarnai & Menggambar Anak Ceria Grand Karawang', 'Anak & Keluarga', 'Asah kreativitas buah hati Anda! Kategori TK & SD dengan total hadiah tabungan & trofi jutaan rupiah.', 'Kompetisi mewarnai dan menggambar bertema \"Cita-citaku dan Kebersamaan Keluarga\". Diselenggarakan untuk mengasah motorik dan imajinasi anak-anak Karawang di arena bermain KiDZiLLA Yogya Grand Karawang Jl. Kertabumi No. 43.', 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?q=80&w=1200&auto=format&fit=crop', NULL, 'Lantai 2 - Area Bermain KiDZiLLA, Yogya Grand Karawang (Jl. Kertabumi No. 43)', '2026-12-05', '09:00 WIB', '13:00 WIB', '150', '0', '35000.00', '1', 'Bank BCA: 109-8877-665\na.n. PT Akur Pratama (YOGYA GROUP)\natau QRIS Yogya Karawang di kasir Lt. 1', '1. Transfer biaya pendaftaran sebesar Rp 35.000 ke rekening BCA di atas.\n2. Simpan struk/tangkapan layar bukti pembayaran.\n3. Unggah bukti saat pengisian formulir pendaftaran ini.', NULL, 'UPCOMING', '0', '0857-1122-3344 (Panitia Lomba Anak)', '[\"Kategori A: PAUD/TK (Mewarnai pola kertas disediakan panitia)\", \"Kategori B: SD Kelas 1-3 (Mewarnai & melengkapi background)\", \"Membawa meja lipat dan alat mewarnai (crayon/pensil warna) sendiri.\", \"Waktu pengerjaan karya maksimal 90 menit.\"]', '[\"Piala Juara 1, 2, 3 dan Juara Harapan\", \"Uang pembinaan total Rp 5.000.000\", \"Goodie Bag produk perlengkapan sekolah\", \"Voucher bermain KiDZiLLA senilai Rp 50.000\", \"e-Sertifikat Resmi untuk seluruh peserta\"]', '[{\"id\": \"kategori_lomba\", \"type\": \"select\", \"label\": \"Kategori Lomba\", \"options\": [\"Kategori A (PAUD/TK)\", \"Kategori B (SD Kelas 1-3)\"], \"required\": true}, {\"id\": \"nama_anak\", \"type\": \"text\", \"label\": \"Nama Lengkap Anak (Peserta Lomba)\", \"required\": true}, {\"id\": \"usia_anak\", \"type\": \"number\", \"label\": \"Usia Anak (Tahun)\", \"required\": true}]', '2026-11-13 01:55:37', '2026-11-13 01:55:37'),
('3', 'nusantara-cooking-festival', 'Nusantara Cooking Festival & Masterclass Bersama Chef Yogya', 'Kuliner & Lifestyle', 'Eksplorasi resep legendaris nusantara dan live cooking demo bersama chef profesional FoodLife.', 'Belajar teknik masak masakan khas Sunda modern dan fusion nusantara langsung dari chef ternama di FoodLife Yogya Grand Karawang Jl. Kertabumi. Nikmati sesi mencicipi gratis dan tips belanja bahan segar dari Supermarket Yogya.', 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?q=80&w=1200&auto=format&fit=crop', NULL, 'Lantai 3 - Area FoodLife, Yogya Grand Karawang (Jl. Kertabumi No. 43)', '2026-11-15', '13:30 WIB', '17:00 WIB', '80', '0', '0.00', '0', NULL, NULL, NULL, 'ONGOING', '0', '0813-4455-6677 (Divisi Kuliner FoodLife)', '[\"Peserta hadir 15 menit sebelum acara dimulai.\", \"Sesi interaktif tanya jawab & praktek plating terbatas untuk peserta terdaftar.\"]', '[\"Buku e-Recipe Nusantara eksklusif\", \"Tasting portion masakan demo chef\", \"Apron memasak Yogya Grand Karawang\", \"e-Sertifikat Workshop Kuliner Resmi\"]', NULL, '2026-11-13 01:55:37', '2026-11-13 01:55:37'),
('4', 'kpop-dance-cover-championship-2026', 'Karawang K-Pop Dance Cover Championship 2026', 'Komunitas & Seni', 'Kompetisi dance cover K-Pop paling bergengsi di Karawang dengan panggung megah Atrium Utama!', 'Panggung unjuk bakat dance cover grup dan solois bertalenta se-Jawa Barat di Atrium Utama Yogya Grand Karawang Jl. Kertabumi No. 43.', 'https://images.unsplash.com/photo-1547153760-18fc86324498?q=80&w=1200&auto=format&fit=crop', NULL, 'Atrium Utama Lantai 1, Yogya Grand Karawang (Jl. Kertabumi No. 43)', '2026-10-25', '10:00 WIB', '19:00 WIB', '60', '2', '0.00', '0', NULL, NULL, NULL, 'COMPLETED', '1', '0878-9988-7766 (K-Community Karawang)', '[\"Event telah selesai dilaksanakan dengan sukses.\", \"Sertifikat resmi penghargaan telah diterbitkan dan dapat diunduh/diverifikasi.\"]', '[\"Piala Bergilir Yogya Grand Karawang\", \"Uang tunai pembinaan Rp 10.000.000\", \"e-Sertifikat Kejuaraan & Partisipasi Ber-QR Code Terverifikasi\"]', NULL, '2026-11-13 01:55:37', '2026-11-13 01:55:37');

DROP TABLE IF EXISTS `participants`;
CREATE TABLE `participants` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `institution` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `participants` (`id`, `name`, `email`, `phone`, `institution`, `created_at`, `updated_at`) VALUES
('1', 'Nadhira Putri Salsabila', 'nadhira.putri@gmail.com', '081287654321', 'Karawang Dance Academy', '2026-11-13 01:55:37', '2026-11-13 01:55:37'),
('2', 'Rizky Ramadhan', 'rizky.ramadhan@gmail.com', '085712349876', 'SMKN 1 Karawang', '2026-11-13 01:55:37', '2026-11-13 01:55:37'),
('3', 'Siti Aminah Wijaya', 'siti.aminah@gmail.com', '081399887711', 'Komunitas Senam Karawang', '2026-11-13 01:55:37', '2026-11-13 01:55:37'),
('4', 'Ahmad Fauzi Karawang', 'ahmad.fauzi@gmail.com', '081234567890', 'Warga Karawang Kulon', '2026-11-13 02:05:19', '2026-11-13 02:05:19');

DROP TABLE IF EXISTS `registrations`;
CREATE TABLE `registrations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `reg_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_id` bigint unsigned NOT NULL,
  `participant_id` bigint unsigned NOT NULL,
  `status` enum('REGISTERED','CHECKED_IN','CANCELLED') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'REGISTERED',
  `is_checked_in` tinyint(1) NOT NULL DEFAULT '0',
  `checked_in_at` timestamp NULL DEFAULT NULL,
  `custom_data` json DEFAULT NULL,
  `payment_status` enum('free','pending','verified','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'free',
  `payment_proof_path` text COLLATE utf8mb4_unicode_ci,
  `verified_at` timestamp NULL DEFAULT NULL,
  `verified_by` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `registrations_reg_code_unique` (`reg_code`),
  KEY `registrations_event_id_foreign` (`event_id`),
  KEY `registrations_participant_id_foreign` (`participant_id`),
  CONSTRAINT `registrations_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  CONSTRAINT `registrations_participant_id_foreign` FOREIGN KEY (`participant_id`) REFERENCES `participants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `registrations` (`id`, `reg_code`, `event_id`, `participant_id`, `status`, `is_checked_in`, `checked_in_at`, `custom_data`, `payment_status`, `payment_proof_path`, `verified_at`, `verified_by`, `created_at`, `updated_at`) VALUES
('1', 'YGK-KPOP-001', '4', '1', 'CHECKED_IN', '1', '2026-10-25 09:45:00', NULL, 'free', NULL, NULL, NULL, '2026-11-13 01:55:37', '2026-11-13 01:55:37'),
('2', 'YGK-KPOP-002', '4', '2', 'CHECKED_IN', '1', '2026-10-25 10:05:00', NULL, 'free', NULL, NULL, NULL, '2026-11-13 01:55:37', '2026-11-13 01:55:37'),
('3', 'YGK-FW-001', '1', '3', 'REGISTERED', '0', NULL, '{\"ukuran_baju\": \"L\"}', 'free', NULL, NULL, NULL, '2026-11-13 01:55:37', '2026-11-13 01:55:37'),
('4', 'YGK-FUNW-2604', '1', '4', 'CHECKED_IN', '1', '2026-11-13 02:05:19', '{\"ukuran_baju\": \"XL\"}', 'free', NULL, NULL, NULL, '2026-11-13 02:05:19', '2026-11-13 02:05:19');

DROP TABLE IF EXISTS `certificates`;
CREATE TABLE `certificates` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `certificate_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `verify_token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_id` bigint unsigned NOT NULL,
  `participant_id` bigint unsigned NOT NULL,
  `registration_id` bigint unsigned DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Peserta',
  `issued_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `pdf_path` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `certificates_certificate_number_unique` (`certificate_number`),
  UNIQUE KEY `certificates_verify_token_unique` (`verify_token`),
  KEY `certificates_event_id_foreign` (`event_id`),
  KEY `certificates_participant_id_foreign` (`participant_id`),
  KEY `certificates_registration_id_foreign` (`registration_id`),
  CONSTRAINT `certificates_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  CONSTRAINT `certificates_participant_id_foreign` FOREIGN KEY (`participant_id`) REFERENCES `participants` (`id`) ON DELETE CASCADE,
  CONSTRAINT `certificates_registration_id_foreign` FOREIGN KEY (`registration_id`) REFERENCES `registrations` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `certificates` (`id`, `certificate_number`, `verify_token`, `event_id`, `participant_id`, `registration_id`, `role`, `issued_at`, `pdf_path`, `created_at`, `updated_at`) VALUES
('1', 'YGK-CERT-2026-88001', 'ygk-token-kpop-01', '4', '1', '1', 'Juara 1 K-Pop Dance Cover', '2026-10-25 20:00:00', NULL, '2026-11-13 01:55:37', '2026-11-13 01:55:37'),
('2', 'YGK-CERT-2026-88002', 'ygk-token-kpop-02', '4', '2', '2', 'Peserta Terbaik', '2026-10-25 20:00:00', NULL, '2026-11-13 01:55:37', '2026-11-13 01:55:37'),
('3', 'YGK-CERT-2026-53306', 'ygk-mDN2zUKRY8bE', '1', '4', '4', 'Peserta', '2026-11-13 02:05:19', NULL, '2026-11-13 02:05:19', '2026-11-13 02:05:19');

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
('1', '0001_01_01_000000_create_users_table', '1'),
('2', '0001_01_01_000001_create_cache_table', '1'),
('3', '0001_01_01_000002_create_jobs_table', '1'),
('4', '2026_11_13_000001_create_events_table', '1'),
('5', '2026_11_13_000002_create_participants_table', '1'),
('6', '2026_11_13_000003_create_registrations_table', '1'),
('7', '2026_11_13_000004_create_certificates_table', '1');

SET FOREIGN_KEY_CHECKS=1;
