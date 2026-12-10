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
        Schema::create('matriculaciones', function (Blueprint $table) {
            $table->id();
            $table->string('anio_lectivo', 10);
            $table->date('fecha_matricula');
            $table->decimal('monto_matricula');
            $table->string('estado_pago', 100);
            $table->string('observacion')->nullable();
            $table->unsignedBigInteger('alumno_id');
            $table->foreign('alumno_id')->references('id')->on('alumnos')->onDelete('cascade');
            $table->unsignedBigInteger('padre_id');
            $table->foreign('padre_id')->references('id')->on('padres')->onDelete('cascade');
            $table->unsignedBigInteger('curso_grado_id');
            $table->foreign('curso_grado_id')->references('id')->on('curso_grados')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matriculaciones');
    }
};
