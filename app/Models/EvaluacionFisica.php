<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvaluacionFisica extends Model
{
    protected $table = 'evaluaciones_fisicas';
    protected $primaryKey = 'id_evaluacion';
    public $timestamps = false;

    protected $fillable = [
        'id_usuario',
        'peso_kg',
        'altura_cm',
        'porcentaje_grasa',
        'meta_corporal',
        'fecha_registro'
    ];

    protected $casts = [
        'fecha_registro' => 'date',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }
}
