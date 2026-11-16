<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluaciones_fisicas', function (Blueprint $table) {
            $table->id('id_evaluacion');
            $table->unsignedBigInteger('id_usuario');
            $table->decimal('peso_kg', 5, 2);
            $table->integer('altura_cm');
            $table->decimal('porcentaje_grasa', 5, 2)->nullable();
            $table->enum('meta_corporal', ['Hipertrofia', 'Pérdida de Peso', 'Resistencia', 'Mantenimiento']);
            $table->date('fecha_registro');
            
            $table->foreign('id_usuario')->references('id_usuario')->on('usuarios')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluaciones_fisicas');
    }
};
