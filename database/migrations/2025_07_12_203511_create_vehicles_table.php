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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('placa');
            $table->string('marca');
            $table->string('modelo');
            $table->string('color');
            $table->string('anio')->nullable();
            $table->string('estado');
            $table->string('carroceria')->nullable();
            $table->string('vin')->nullable();
            $table->string('asientos')->nullable();
            $table->string('sede');
            $table->string('propietario1')->nullable();
            $table->string('propietario2')->nullable();
            $table->string('categoria');
            $table->enum('condicion',['HABILITADO','DESHABILITADO']);
            $table->string('cargo')->nullable();
            $table->string('detalle')->nullable();
            $table->text('anotaciones')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
