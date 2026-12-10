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
        Schema::create('asistencias', function (Blueprint $table) {
            $table->id();
            $table->dateTime('fecha_hora');
            $table->tinyInteger('presente');
            $table->string('observacion')->nullable();
            $table->unsignedBigInteger('matriculacione_id');
            $table->foreign('matriculacione_id')->references('id')->on('matriculaciones')->onDelete('cascade');
            $table->unsignedBigInteger('profesore_id');
            $table->foreign('profesore_id')->references('id')->on('profesores')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asistencias');
    }
};
