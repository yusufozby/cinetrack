<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hall_id')->constrained()->cascadeOnDelete();
            $table->string('row', 3);                      // A, B, C ...
            $table->unsignedSmallInteger('number');        // 1, 2, 3 ...
            $table->string('type', 20)->default('standard'); // standard, vip, disabled
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['hall_id', 'row', 'number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seats');
    }
};
