<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maquinas', function (Blueprint $table) {
            $table->id('id_maquina');
            $table->string('nombre_maquina', 60);
            $table->string('zona_gimnasio', 50);
            $table->integer('tiempo_maximo_uso_min')->default(20);
            $table->enum('estado', ['Operativa', 'En Mantenimiento'])->default('Operativa');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maquinas');
    }
};
