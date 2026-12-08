<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->foreignId('showtime_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('seat_id')->constrained();
            $table->foreignId('ticket_type_id')->constrained();
            $table->decimal('price', 8, 2);
            $table->string('qr_code')->nullable()->unique();
            $table->timestamp('used_at')->nullable(); // girişte okutuldu
            $table->timestamps();

            // Aynı seansta aynı koltuğun iki kez satılmasını önler.
            // İptal edilen biletler silinmeli (veya bu kuralı soft delete'e göre uyarlayın).
            $table->unique(['showtime_id', 'seat_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
