<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('membresias', function (Blueprint $table) {
            $table->id('id_membresia');
            $table->unsignedBigInteger('id_usuario');
            $table->unsignedBigInteger('id_plan');
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->enum('estado_membresia', ['Vigente', 'Vencida', 'Cancelada'])->default('Vigente');
            
            $table->foreign('id_usuario')->references('id_usuario')->on('usuarios')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_plan')->references('id_plan')->on('planes')->onDelete('restrict')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('membresias');
    }
};
