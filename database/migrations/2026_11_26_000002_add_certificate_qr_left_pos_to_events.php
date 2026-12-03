<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Posisi horizontal QR sertifikat dalam persen (titik tengah QR), agar QR bisa digeser bebas.
     * Null = pakai preset lama (certificate_qr_position: kiri/tengah/kanan bawah).
     */
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->decimal('certificate_qr_left_pos', 5, 2)->nullable()->after('certificate_qr_top_pos');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn('certificate_qr_left_pos');
        });
    }
};
