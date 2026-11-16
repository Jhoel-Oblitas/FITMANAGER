<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistorialMantenimiento extends Model
{
    protected $table = 'historial_mantenimientos';
    protected $primaryKey = 'id_mantenimiento';
    public $timestamps = false;

    protected $fillable = [
        'id_maquina',
        'descripcion_falla',
        'fecha_inicio',
        'fecha_resolucion',
        'costo'
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_resolucion' => 'date',
    ];

    public function maquina()
    {
        return $this->belongsTo(Maquina::class, 'id_maquina', 'id_maquina');
    }
}
