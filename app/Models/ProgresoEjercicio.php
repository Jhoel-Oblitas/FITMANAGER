<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgresoEjercicio extends Model
{
    use HasFactory;

    protected $table = 'progreso_ejercicios';
    protected $primaryKey = 'id_progreso';

    protected $fillable = [
        'id_usuario',
        'id_rutina',
        'id_detalle_ejercicio',
        'nombre_ejercicio',
        'series_completadas',
        'repeticiones_logradas',
        'peso_utilizado_kg',
        'estado',
        'fecha_registro',
    ];

    protected $casts = [
        'fecha_registro' => 'date',
        'peso_utilizado_kg' => 'float',
        'series_completadas' => 'integer',
        'repeticiones_logradas' => 'integer',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }

    public function rutina()
    {
        return $this->belongsTo(Rutina::class, 'id_rutina', 'id_rutina');
    }

    public function detalleEjercicio()
    {
        return $this->belongsTo(DetalleRutinaEjercicio::class, 'id_detalle_ejercicio', 'id_detalle');
    }
}
