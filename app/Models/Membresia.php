<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
        'estado_membresia',
    ];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date',
            'fecha_fin' => 'date',
        ];
    }

    /**
     * Marca automáticamente como Vencida cualquier membresía cuya fecha de fin ya expiró.
     */
    public static function sincronizarEstadosVencidos(): int
    {
        return static::where('estado_membresia', 'Vigente')
            ->whereDate('fecha_fin', '<', Carbon::today()->toDateString())
            ->update(['estado_membresia' => 'Vencida']);
    }

    /**
     * Filtra únicamente membresías realmente vigentes (estado Vigente y fecha_fin >= hoy).
     */
    public function scopeVigentesReales(Builder $query): Builder
    {
        return $query->where('estado_membresia', 'Vigente')
            ->whereDate('fecha_fin', '>=', Carbon::today()->toDateString());
    }

    /**
     * Indica si la membresía está activa y dentro de su periodo de vigencia.
     */
    public function estaVigente(): bool
    {
        if ($this->estado_membresia !== 'Vigente' || ! $this->fecha_fin) {
            return false;
        }

        return Carbon::parse($this->fecha_fin)->endOfDay()->isFuture()
            || Carbon::parse($this->fecha_fin)->isToday();
    }

    /**
     * Calcula los días restantes de vigencia (mínimo 0).
     */
    public function diasRestantes(): int
    {
        if (! $this->estaVigente() || ! $this->fecha_fin) {
            return 0;
        }

        $hoy = Carbon::today();
        $fin = Carbon::parse($this->fecha_fin)->startOfDay();

        return max(0, (int) $hoy->diffInDays($fin, false));
    }

    /**
     * Indica si la membresía vence dentro del umbral de días especificado.
     */
    public function estaPorVencer(int $umbralDias = 7): bool
    {
        return $this->estaVigente() && $this->diasRestantes() <= $umbralDias;
    }

    /**
     * Calcula el porcentaje de tiempo restante de la membresía (0 a 100).
     */
    public function porcentajeRestante(): int
    {
        if (! $this->estaVigente() || ! $this->fecha_inicio || ! $this->fecha_fin) {
            return 0;
        }

        $inicio = Carbon::parse($this->fecha_inicio)->startOfDay();
        $fin = Carbon::parse($this->fecha_fin)->startOfDay();
        $totalDias = max(1, (int) $inicio->diffInDays($fin, false));

        return (int) min(100, max(5, round(($this->diasRestantes() / $totalDias) * 100)));
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class, 'id_plan', 'id_plan');
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class, 'id_membresia', 'id_membresia');
    }
}
