<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detalle_rutina_ejercicios', function (Blueprint $table) {
            $table->id('id_detalle');
            $table->unsignedBigInteger('id_rutina');
            $table->unsignedBigInteger('id_maquina');
            $table->string('nombre_ejercicio', 80);
            $table->integer('series');
            $table->integer('repeticiones');
            $table->integer('descanso_segundos');
            
            $table->foreign('id_rutina')->references('id_rutina')->on('rutinas')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_maquina')->references('id_maquina')->on('maquinas')->onDelete('restrict')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalle_rutina_ejercicios');
    }
};
