<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('event_partnerships', function (Blueprint $table) {
            $table->id();
            $table->string('institution_name'); // Nama Komunitas / Instansi / Brand / EO
            $table->string('contact_person');   // Nama Penanggung Jawab
            $table->string('phone');            // Nomor WhatsApp / HP
            $table->string('email')->nullable(); // Email
            $table->string('event_title');      // Nama / Judul Event yang diajukan
            $table->string('category', 50)->default('KOMUNITAS'); // Kategori
            $table->date('estimated_date')->nullable(); // Rencana Tanggal
            $table->string('estimated_time', 50)->nullable(); // Estimasi Jam
            $table->string('estimated_participants', 100)->nullable(); // Jumlah perkiraan peserta/pengunjung
            $table->string('preferred_location', 100)->default('Atrium Utama Lantai 1'); // Pilihan Venue
            $table->json('facility_needs')->nullable(); // Kebutuhan Fasilitas (Array JSON)
            $table->text('description');        // Deskripsi / Konsep Acara & Bentuk Kerjasama
            $table->string('proposal_path')->nullable(); // Dokumen Proposal jika ada
            $table->string('status', 30)->default('PENDING'); // PENDING, CONTACTED, APPROVED, REJECTED
            $table->text('admin_notes')->nullable(); // Catatan admin
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_partnerships');
    }
};
