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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            // Relasi customer dan mobil
            $table->foreignId('user_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('car_id')
                ->constrained()
                ->restrictOnDelete();

            // Jadwal sewa
            $table->dateTime('start_at');
            $table->dateTime('end_at');

            // Status pemesanan
            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'rented',
                'completed'
            ])->default('pending');

            // Biaya sewa
            $table->unsignedBigInteger('daily_rate');
            $table->unsignedBigInteger('base_cost');
            $table->unsignedBigInteger('late_fee')->default(0);

            // Pengambilan dan pengembalian
            $table->dateTime('picked_up_at')->nullable();
            $table->dateTime('returned_at')->nullable();

            // Index pencarian
            $table->index(['car_id', 'status', 'start_at', 'end_at']);
            $table->index(['user_id', 'status']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};