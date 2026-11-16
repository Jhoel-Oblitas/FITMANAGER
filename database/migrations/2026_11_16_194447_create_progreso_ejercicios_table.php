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
        Schema::create('progreso_ejercicios', function (Blueprint $table) {
            $table->id('id_progreso');
            $table->unsignedBigInteger('id_usuario');
            $table->unsignedBigInteger('id_rutina')->nullable();
            $table->unsignedBigInteger('id_detalle_ejercicio')->nullable();
            $table->string('nombre_ejercicio', 150);
            $table->integer('series_completadas')->default(1);
            $table->integer('repeticiones_logradas')->default(10);
            $table->decimal('peso_utilizado_kg', 6, 2)->nullable();
            $table->string('estado', 30)->default('Completado');
            $table->date('fecha_registro');
            $table->timestamps();

            $table->foreign('id_usuario')->references('id_usuario')->on('usuarios')->onDelete('cascade');
            $table->foreign('id_rutina')->references('id_rutina')->on('rutinas')->onDelete('cascade');
            $table->foreign('id_detalle_ejercicio')->references('id_detalle')->on('detalle_rutina_ejercicios')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('progreso_ejercicios');
    }
};
