<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('uso_casilleros', function (Blueprint $table) {
            $table->id('id_uso');
            $table->unsignedBigInteger('id_casillero');
            $table->unsignedBigInteger('id_usuario');
            $table->dateTime('fecha_hora_asignacion');
            $table->dateTime('fecha_hora_liberacion')->nullable();
            
            $table->foreign('id_casillero')->references('id_casillero')->on('casilleros')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('id_usuario')->references('id_usuario')->on('usuarios')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('uso_casilleros');
    }
};
