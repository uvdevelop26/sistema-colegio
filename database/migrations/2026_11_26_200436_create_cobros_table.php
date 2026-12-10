<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cobros', function (Blueprint $table) {
            $table->id();
            $table->string('numero_recibo', 100)->unique();
            $table->date('fecha_pago');
            $table->string('metodo_pago', 100);
            $table->decimal('monto_pagado', 14, 2);
            $table->unsignedBigInteger('cuota_id')->nullable();
            $table->foreign('cuota_id')->references('id')->on('cuotas')->onDelete('set null');
            $table->unsignedBigInteger('matriculacione_id')->nullable();
            $table->foreign('matriculacione_id')->references('id')->on('matriculaciones')->onDelete('set null');
            $table->unsignedBigInteger('padre_id');
            $table->foreign('padre_id')->references('id')->on('padres')->onDelete('cascade');
            $table->unsignedBigInteger('caja_id');
            $table->foreign('caja_id')->references('id')->on('cajas')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cobros');
    }
};
