<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->id('id_pago');
            $table->unsignedBigInteger('id_membresia');
            $table->unsignedBigInteger('id_recepcionista');
            $table->decimal('monto', 8, 2);
            $table->dateTime('fecha_pago');
            $table->enum('metodo_pago', ['Efectivo', 'Transferencia', 'QR']);
            
            $table->foreign('id_membresia')->references('id_membresia')->on('membresias')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_recepcionista')->references('id_usuario')->on('usuarios')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
