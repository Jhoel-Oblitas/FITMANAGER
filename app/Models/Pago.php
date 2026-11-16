<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    protected $table = 'pagos';
    protected $primaryKey = 'id_pago';
    public $timestamps = false;

    protected $fillable = [
        'id_membresia',
        'id_recepcionista',
        'monto',
        'fecha_pago',
        'metodo_pago'
    ];

    protected $casts = [
        'fecha_pago' => 'datetime',
    ];

    public function membresia()
    {
        return $this->belongsTo(Membresia::class, 'id_membresia', 'id_membresia');
    }

    public function recepcionista()
    {
        return $this->belongsTo(Usuario::class, 'id_recepcionista', 'id_usuario');
    }
}
