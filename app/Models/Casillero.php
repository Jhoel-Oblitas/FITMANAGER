<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Casillero extends Model
{
    protected $table = 'casilleros';
    protected $primaryKey = 'id_casillero';
    public $timestamps = false;

    protected $fillable = [
        'numero',
        'estado'
    ];

    public function usos()
    {
        return $this->hasMany(UsoCasillero::class, 'id_casillero', 'id_casillero');
    }

    public function usoActivo()
    {
        return $this->hasOne(UsoCasillero::class, 'id_casillero', 'id_casillero')
            ->whereNull('fecha_hora_liberacion')
            ->latest('fecha_hora_asignacion');
    }
}
