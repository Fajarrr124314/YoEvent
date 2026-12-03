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
        Schema::table('events', function (Blueprint $table) {
            $table->boolean('certificate_show_qr')->default(true)->after('certificate_font_size');
            $table->string('certificate_qr_position', 50)->default('bottom_center')->after('certificate_show_qr');
            $table->integer('certificate_qr_size')->default(75)->after('certificate_qr_position');
            $table->decimal('certificate_qr_top_pos', 5, 2)->default(83.50)->after('certificate_qr_size');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn([
                'certificate_show_qr',
                'certificate_qr_position',
                'certificate_qr_size',
                'certificate_qr_top_pos',
            ]);
        });
    }
};
