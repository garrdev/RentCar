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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('code', 16)->unique();
            $table->string('plate_no', 20)->unique();
            $table->string('model', 100);
            $table->unsignedTinyInteger('seats');
            $table->enum('transmission', ['A', 'M']);
            $table->unsignedBigInteger('daily_rate');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};