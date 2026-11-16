<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleRutinaEjercicio extends Model
{
    protected $table = 'detalle_rutina_ejercicios';
    protected $primaryKey = 'id_detalle';
    public $timestamps = false;

    protected $fillable = [
        'id_rutina',
        'id_maquina',
        'nombre_ejercicio',
        'series',
        'repeticiones',
        'descanso_segundos'
    ];

    public function rutina()
    {
        return $this->belongsTo(Rutina::class, 'id_rutina', 'id_rutina');
    }

    public function maquina()
    {
        return $this->belongsTo(Maquina::class, 'id_maquina', 'id_maquina');
    }
}
