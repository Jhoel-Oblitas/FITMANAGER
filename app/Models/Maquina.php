<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maquina extends Model
{
    protected $table = 'maquinas';
    protected $primaryKey = 'id_maquina';
    public $timestamps = false;

    protected $fillable = [
        'nombre_maquina',
        'zona_gimnasio',
        'tiempo_maximo_uso_min',
        'estado'
    ];

    public function mantenimientos()
    {
        return $this->hasMany(HistorialMantenimiento::class, 'id_maquina', 'id_maquina');
    }

    public function rutinas()
    {
        return $this->hasMany(DetalleRutinaEjercicio::class, 'id_maquina', 'id_maquina');
    }
}
