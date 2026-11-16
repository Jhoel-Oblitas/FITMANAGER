<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historial_mantenimientos', function (Blueprint $table) {
            $table->id('id_mantenimiento');
            $table->unsignedBigInteger('id_maquina');
            $table->text('descripcion_falla');
            $table->date('fecha_inicio');
            $table->date('fecha_resolucion')->nullable();
            $table->decimal('costo', 8, 2)->nullable();
            
            $table->foreign('id_maquina')->references('id_maquina')->on('maquinas')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historial_mantenimientos');
    }
};
