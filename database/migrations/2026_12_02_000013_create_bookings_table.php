<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('showtime_id')->constrained()->cascadeOnDelete();
            $table->foreignId('coupon_id')->nullable()->constrained()->nullOnDelete();
            $table->string('code', 12)->unique();
            $table->decimal('total_price', 10, 2)->default(0);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->string('status', 20)->default('pending'); // pending, confirmed, cancelled, expired
            $table->dateTime('expires_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'expires_at']); // süresi dolanları temizlemek için
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
