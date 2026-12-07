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
        Schema::create('curso_grados', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('turno', 100);
            $table->string('descripcion')->nullable();
            $table->string('slug')->unique();
            $table->unsignedBigInteger('nivele_id');
            $table->foreign('nivele_id')->references('id')->on('niveles')->onDelete('cascade');
            $table->unsignedBigInteger('profesore_id')->nullable();
            $table->foreign('profesore_id')->references('id')->on('profesores')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('curso_grados');
    }
};
