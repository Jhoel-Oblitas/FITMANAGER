<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $table = 'planes';
    protected $primaryKey = 'id_plan';
    public $timestamps = false;

    protected $fillable = [
        'nombre_plan',
        'duracion_dias',
        'precio',
        'estado'
    ];

    public function membresias()
    {
        return $this->hasMany(Membresia::class, 'id_plan', 'id_plan');
    }
}
