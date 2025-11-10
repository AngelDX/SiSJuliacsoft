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
        Schema::create('sensorqais', function (Blueprint $table) {
            $table->id();
            $table->foreignId('location_id')->constrained('locations')->onDelete('cascade');
            // Reading data
            $table->timestamp('datetime');
            $table->decimal('temperature', 5, 2)->nullable();     // °C
            $table->decimal('humidity', 5, 2)->nullable();        // %
            $table->decimal('AQI', 10, 2)->nullable();// MQ135 ppm
            $table->decimal('TVOC', 10, 2)->nullable(); // MQ7 ppm
            $table->decimal('eCO2', 10, 2)->nullable(); // MQ7 ppm
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sensorqais');
    }
};
