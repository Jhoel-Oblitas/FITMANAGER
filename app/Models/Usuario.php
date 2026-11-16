<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';
    
    protected $fillable = [
        'id_rol',
        'ci_nit',
        'nombre',
        'apellido',
        'email',
        'password',
        'telefono',
        'codigo_qr_token',
        'estado'
    ];

    protected $hidden = [
        'password',
    ];

    public function rol()
    {
        return $this->belongsTo(Role::class, 'id_rol', 'id_rol');
    }

    public function membresias()
    {
        return $this->hasMany(Membresia::class, 'id_usuario', 'id_usuario');
    }

    public function asistencias()
    {
        return $this->hasMany(Asistencia::class, 'id_usuario', 'id_usuario');
    }

    public function usoCasilleros()
    {
        return $this->hasMany(UsoCasillero::class, 'id_usuario', 'id_usuario');
    }

    public function evaluacionesFisicas()
    {
        return $this->hasMany(EvaluacionFisica::class, 'id_usuario', 'id_usuario');
    }

    public function rutinasCliente()
    {
        return $this->hasMany(Rutina::class, 'id_cliente', 'id_usuario');
    }

    public function rutinasEntrenador()
    {
        return $this->hasMany(Rutina::class, 'id_entrenador', 'id_usuario');
    }

    public function pagosRecepcionista()
    {
        return $this->hasMany(Pago::class, 'id_recepcionista', 'id_usuario');
    }
}
