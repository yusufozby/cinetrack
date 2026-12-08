<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('showtimes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('movie_id')->constrained()->cascadeOnDelete();
            $table->foreignId('hall_id')->constrained()->cascadeOnDelete();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->decimal('price', 8, 2);
            $table->string('format', 20)->default('2D');
            $table->string('subtitle_lang', 10)->nullable();   // tr, en ...
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['hall_id', 'starts_at', 'ends_at']); // çakışma kontrolü için
            $table->index(['movie_id', 'starts_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('showtimes');
    }
};
