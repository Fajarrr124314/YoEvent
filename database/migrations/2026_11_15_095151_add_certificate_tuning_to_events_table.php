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
            $table->decimal('certificate_top_pos', 5, 2)->default(52.8)->nullable()->after('certificate_ready');
            $table->integer('certificate_font_size')->default(32)->nullable()->after('certificate_top_pos');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['certificate_top_pos', 'certificate_font_size']);
        });
    }
};
