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
        Schema::create('religious_events', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->string('category', 100);
            $table->text('description');
            $table->string('speaker', 150)->nullable();
            $table->date('event_date');
            $table->time('start_time');
            $table->time('end_time')->nullable();
            $table->string('location', 200);
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->timestamps();

            // Query publik: status published + urutan tanggal/waktu
            $table->index(['status', 'event_date', 'start_time'], 'religious_events_status_date_time_idx');
            // Filter kategori pada halaman agenda publik
            $table->index(['status', 'category', 'event_date'], 'religious_events_status_category_date_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('religious_events');
    }
};
