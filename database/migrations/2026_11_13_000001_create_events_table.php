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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('category');
            $table->text('short_desc')->nullable();
            $table->longText('description');
            $table->text('banner_url')->nullable();
            $table->text('banner_path')->nullable();
            $table->string('location')->default('Lantai 1 - Atrium Utama, Yogya Grand Karawang (Jl. Kertabumi No. 43)');
            $table->date('event_date');
            $table->string('start_time')->default('08:00 WIB');
            $table->string('end_time')->default('12:00 WIB');
            $table->integer('quota')->default(100);
            $table->integer('registered_count')->default(0);
            $table->decimal('price', 12, 2)->default(0);
            $table->boolean('is_paid')->default(false);
            $table->text('payment_bank_info')->nullable();
            $table->text('payment_instructions')->nullable();
            $table->text('certificate_template_path')->nullable();
            $table->enum('status', ['UPCOMING', 'ONGOING', 'COMPLETED'])->default('UPCOMING');
            $table->boolean('certificate_ready')->default(false);
            $table->string('organizer_contact')->nullable();
            $table->json('terms')->nullable();
            $table->json('benefits')->nullable();
            $table->json('custom_fields')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};

