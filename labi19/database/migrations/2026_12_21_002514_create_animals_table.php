<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('animals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enclosure_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->string('nickname', 60);
            $table->string('species', 80);
            $table->integer('birth_year');
            $table->decimal('daily_food_kg', 6, 2);
            $table->boolean('is_endangered')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('animals');
    }
};
