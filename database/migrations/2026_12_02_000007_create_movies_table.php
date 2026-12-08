<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string('title')->index();
            $table->string('slug')->unique();
            $table->foreignId('genre_id')->nullable()->constrained()->nullOnDelete();
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('duration'); // dakika
            $table->date('release_date')->nullable();
            $table->string('poster')->nullable();
            $table->string('trailer_url')->nullable();
            $table->string('age_rating', 10)->nullable(); // 7+, 13+, 18+
            $table->string('language', 50)->nullable();
            $table->string('status', 20)->default('coming_soon'); // coming_soon, now_showing, ended
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};
