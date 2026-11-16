<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsoCasillero extends Model
{
    protected $table = 'uso_casilleros';
    protected $primaryKey = 'id_uso';
    public $timestamps = false;

    protected $fillable = [
        'id_casillero',
        'id_usuario',
        'fecha_hora_asignacion',
        'fecha_hora_liberacion'
    ];

    protected $casts = [
        'fecha_hora_asignacion' => 'datetime',
        'fecha_hora_liberacion' => 'datetime',
    ];

    public function casillero()
    {
        return $this->belongsTo(Casillero::class, 'id_casillero', 'id_casillero');
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }
}
