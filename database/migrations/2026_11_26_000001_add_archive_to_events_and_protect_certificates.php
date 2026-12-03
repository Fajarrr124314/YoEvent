<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Arsip acara + pengaman sertifikat.
     * - events.archived_at: acara yang diarsipkan disembunyikan dari publik & daftar admin, datanya tetap utuh.
     * - certificates: sebelumnya ikut terhapus (CASCADE) saat acara/peserta dihapus. Sekarang database
     *   MENOLAK penghapusan acara/peserta yang masih punya sertifikat, jadi sertifikat terbit tidak bisa hilang.
     */
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->timestamp('archived_at')->nullable()->index()->after('status');
        });

        Schema::table('certificates', function (Blueprint $table) {
            $table->dropForeign(['event_id']);
            $table->dropForeign(['participant_id']);
        });

        Schema::table('certificates', function (Blueprint $table) {
            $table->foreign('event_id')->references('id')->on('events')->restrictOnDelete();
            $table->foreign('participant_id')->references('id')->on('participants')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->dropForeign(['event_id']);
            $table->dropForeign(['participant_id']);
        });

        Schema::table('certificates', function (Blueprint $table) {
            $table->foreign('event_id')->references('id')->on('events')->cascadeOnDelete();
            $table->foreign('participant_id')->references('id')->on('participants')->cascadeOnDelete();
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropIndex(['archived_at']);
            $table->dropColumn('archived_at');
        });
    }
};
