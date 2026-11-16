<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rutina extends Model
{
    protected $table = 'rutinas';
    protected $primaryKey = 'id_rutina';
    public $timestamps = false;

    protected $fillable = [
        'id_cliente',
        'id_entrenador',
        'objetivo',
        'fecha_creacion'
    ];

    protected $casts = [
        'fecha_creacion' => 'date',
    ];

    public function cliente()
    {
        return $this->belongsTo(Usuario::class, 'id_cliente', 'id_usuario');
    }

    public function entrenador()
    {
        return $this->belongsTo(Usuario::class, 'id_entrenador', 'id_usuario');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleRutinaEjercicio::class, 'id_rutina', 'id_rutina');
    }
}
