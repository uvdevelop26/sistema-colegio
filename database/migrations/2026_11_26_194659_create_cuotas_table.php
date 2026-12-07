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
        Schema::create('cuotas', function (Blueprint $table) {
            $table->id();
            $table->string('mes', 50);
            $table->decimal('monto', 14,0);
            $table->date('fecha_vencimiento');
            $table->string('estado', 100);
            $table->unsignedBigInteger('matriculacione_id');
            $table->foreign('matriculacione_id')->references('id')->on('matriculaciones')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cuotas');
    }
};
