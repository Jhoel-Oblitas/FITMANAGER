<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Membresia extends Model
{
    protected $table = 'membresias';
    protected $primaryKey = 'id_membresia';
    public $timestamps = false;

    protected $fillable = [
        'id_usuario',
        'id_plan',
        'fecha_inicio',
        'fecha_fin',
        'estado_membresia'
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class, 'id_plan', 'id_plan');
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class, 'id_membresia', 'id_membresia');
    }
}
