<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('casilleros', function (Blueprint $table) {
            $table->id('id_casillero');
            $table->string('numero', 10)->unique();
            $table->enum('estado', ['Disponible', 'Ocupado', 'Mantenimiento'])->default('Disponible');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('casilleros');
    }
};
