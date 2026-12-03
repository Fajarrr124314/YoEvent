<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->string('award_title', 100)->nullable()->after('payment_proof_path');
        });

        Schema::table('certificates', function (Blueprint $table) {
            $table->string('award_title', 100)->nullable()->after('role');
        });

        Schema::table('events', function (Blueprint $table) {
            $table->string('certificate_winner_template_path')->nullable()->after('certificate_template_path');
            $table->decimal('certificate_award_top_pos', 5, 2)->default(63.50)->nullable()->after('certificate_font_size');
            $table->integer('certificate_award_font_size')->default(22)->nullable()->after('certificate_award_top_pos');
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn('award_title');
        });

        Schema::table('certificates', function (Blueprint $table) {
            $table->dropColumn('award_title');
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn([
                'certificate_winner_template_path',
                'certificate_award_top_pos',
                'certificate_award_font_size',
            ]);
        });
    }
};
