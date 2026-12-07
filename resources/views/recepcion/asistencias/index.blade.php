@extends('app', ['title' => 'Control de Asistencias & Aforo'])

@section('content')
<div class="space-y-8">

    <!-- Header Principal & Control de Aforo (Editorial Morado) -->
    <div class="relative overflow-hidden rounded-2xl bg-brand-800 p-6 sm:p-8 text-white shadow-floating fm-fade-up">
        @if(file_exists(public_path('img/branding/studio_hero.jpg')))
            <img src="{{ asset('img/branding/studio_hero.jpg') }}" alt="Control de Aforo" class="absolute inset-0 w-full h-full object-cover opacity-30 fm-hero-bg pointer-events-none">
        @endif
        <div class="absolute inset-0 bg-gradient-to-r from-[#420093]/95 via-[#5B21B6]/85 to-[#420093]/75 pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 border border-white/25 text-xs font-bold uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-accent"></span>
                    Monitoreo en Tiempo Real
                </div>
                <h1 class="font-headline text-3xl sm:text-4xl font-bold tracking-tight text-white">
                    Control de Asistencias &amp; Aforo
                </h1>
                <p class="text-white/85 text-xs sm:text-sm max-w-xl leading-relaxed">
                    Visualiza la ocupación en vivo, valida entradas por token QR o CI al instante y gestiona salidas.
                </p>
            </div>

            <!-- Botones de Acción Rápida -->
            <div class="flex items-center gap-2.5 shrink-0 flex-wrap">
                <a href="{{ route('recepcion.dashboard') }}" class="fm-btn px-4 py-3 rounded-xl bg-white/15 hover:bg-white/25 text-white font-bold text-xs border border-white/25 flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">qr_code_2</span>
                    <span>Kiosko QR</span>
                </a>
                <button type="button" onclick="document.getElementById('modal-registro-asistencia').classList.remove('hidden')" class="fm-btn px-5 py-3 rounded-xl bg-accent hover:bg-[#fbbf24] text-on-accent font-bold text-xs shadow-amber-glow flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">person_add</span>
                    <span>Marcar Ingreso Manual</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Barra Rápida de Validación QR / CI en Recepción -->
    <div class="fm-card rounded-2xl p-4 sm:p-5 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <span class="w-10 h-10 rounded-xl bg-studio-secondary-container text-brand-800 flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[22px]">qr_code_scanner</span>
            </span>
            <div>
                <h3 class="font-headline font-bold text-sm text-studio-ink">Validación Express (Token QR o CI)</h3>
                <p class="text-xs text-studio-muted">Marca automáticamente entrada o salida verificando vigencia de membresía</p>
            </div>
        </div>
        <form onsubmit="validarRapidoAforo(event)" class="flex gap-2 flex-1 max-w-md">
            <input type="text" id="aforo-qr-input" required placeholder="Escanea QR o escribe CI..."
                   class="flex-1 px-3.5 py-2.5 rounded-xl border border-studio-outline bg-studio-surface font-mono text-xs font-semibold focus:bg-white focus:border-brand-600">
            <button type="submit" class="fm-btn px-4 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-800 text-white font-bold text-xs shrink-0">
                Validar
            </button>
        </form>
    </div>
    <div id="aforo-qr-feedback" class="hidden p-3.5 rounded-xl text-xs font-semibold border"></div>

    <!-- Alertas Flash -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200/60 text-emerald-800 rounded-2xl font-semibold flex items-center gap-3 shadow-sm text-sm">
            <span class="w-7 h-7 rounded-xl bg-emerald-500 text-white flex items-center justify-center font-bold text-xs">✓</span>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 bg-rose-50 border border-rose-200/60 text-rose-800 rounded-2xl font-semibold flex items-center gap-3 shadow-sm text-sm">
            <span class="w-7 h-7 rounded-xl bg-rose-500 text-white flex items-center justify-center font-bold text-xs">✕</span>
            {{ session('error') }}
        </div>
    @endif

    <!-- Métricas de Aforo y Ocupación -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Tarjeta Aforo Actual -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-card hover:shadow-floating transition-all duration-300 relative group overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Atletas Entrenando Ahora</span>
                    <div class="flex items-baseline gap-2 mt-1">
                        <h3 class="text-3xl font-black text-slate-900">{{ $aforoActual }}</h3>
                        <span class="text-sm font-bold text-slate-400">/ {{ $capacidadMaxima }} max</span>
                    </div>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center text-2xl group-hover:scale-110 transition duration-300">
                    🏃‍♂️
                </div>
            </div>
            
            <!-- Barra de Ocupación Visual -->
            <div class="mt-4">
                <div class="flex justify-between text-xs font-bold mb-1.5">
                    <span class="text-slate-500">Capacidad de Sala</span>
                    <span class="{{ $porcentajeAforo > 85 ? 'text-rose-600' : ($porcentajeAforo > 60 ? 'text-amber-600' : 'text-emerald-600') }}">{{ $porcentajeAforo }}%</span>
                </div>
                <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-full rounded-full transition-all duration-500 {{ $porcentajeAforo > 85 ? 'bg-rose-500' : ($porcentajeAforo > 60 ? 'bg-amber-500' : 'bg-emerald-500') }}" style="width: {{ $porcentajeAforo }}%"></div>
                </div>
            </div>
        </div>

        <!-- Tarjeta Visitas Hoy -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-card hover:shadow-floating transition-all duration-300 relative group overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Accesos Hoy</span>
                    <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $totalHoy }}</h3>
                    <p class="text-xs text-emerald-600 font-bold mt-2">Registros de entrada contabilizados</p>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl group-hover:scale-110 transition duration-300">
                    ⚡
                </div>
            </div>
        </div>

        <!-- Tarjeta Estado del Club -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-card hover:shadow-floating transition-all duration-300 relative group overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Estado de Fluidez</span>
                    <h3 class="text-2xl font-black text-slate-900 mt-1">
                        @if($porcentajeAforo < 50)
                            Baja Afluencia
                        @elseif($porcentajeAforo < 80)
                            Afluencia Moderada
                        @else
                            Hora Pico
                        @endif
                    </h3>
                    <p class="text-xs text-slate-400 font-medium mt-1">Torniquetes & lector QR activos</p>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-2xl group-hover:scale-110 transition duration-300">
                    📊
                </div>
            </div>
        </div>
    </div>

    <!-- Lista Rápida: Atletas Actualmente en Sala (Activos) -->
    @if($atletasAdentro->count() > 0)
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-card">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-3">
                    <span class="w-3 h-3 rounded-full bg-emerald-500 animate-ping"></span>
                    <h3 class="text-base font-extrabold text-slate-900">En Instalaciones Actualmente ({{ $atletasAdentro->count() }})</h3>
                </div>
                <span class="text-xs text-slate-400 font-medium">Haz click en "Marcar Salida" al terminar</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                @foreach($atletasAdentro as $activo)
                    <div class="p-4 rounded-2xl bg-slate-50/80 border border-slate-200/60 flex items-center justify-between hover:bg-brand-50/40 transition">
                        <div class="flex items-center gap-3 overflow-hidden">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-brand-600 to-indigo-600 text-white flex items-center justify-center font-bold text-xs shrink-0 shadow-sm">
                                {{ strtoupper(substr($activo->usuario->nombre ?? 'A', 0, 1)) }}
                            </div>
                            <div class="overflow-hidden">
                                <p class="text-xs font-bold text-slate-800 truncate">{{ $activo->usuario->nombre }} {{ $activo->usuario->apellido }}</p>
                                <span class="text-[10px] text-slate-400 font-medium">Entró: {{ $activo->fecha_hora_entrada->format('h:i A') }}</span>
                            </div>
                        </div>

                        <form action="{{ route('asistencias.salida', $activo->id_asistencia) }}" method="POST">
                            @csrf
                            <button type="submit" title="Registrar Salida" class="px-2.5 py-1.5 rounded-xl bg-emerald-100 hover:bg-emerald-200 text-emerald-800 font-bold text-[11px] transition shrink-0">
                                Salida 🚪
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Historial Completo de Asistencias con Filtros -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-card overflow-hidden">
        
        <!-- Barra de Búsqueda y Filtro de Fecha -->
        <div class="p-6 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <h3 class="text-lg font-extrabold text-slate-900">Historial de Accesos</h3>
            
            <form method="GET" action="{{ route('asistencias.index') }}" class="flex items-center gap-3 flex-wrap">
                <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar por nombre o correo..." class="px-4 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/30 w-56">
                
                <input type="date" name="fecha" value="{{ request('fecha') }}" class="px-4 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/30">

                <button type="submit" class="px-4 py-2 rounded-xl bg-brand-600 text-white font-bold text-xs hover:bg-brand-700 transition">
                    Filtrar
                </button>
                @if(request('buscar') || request('fecha'))
                    <a href="{{ route('asistencias.index') }}" class="px-3 py-2 rounded-xl text-slate-400 hover:text-slate-600 text-xs font-semibold">Limpiar</a>
                @endif
            </form>
        </div>

        <!-- Tabla de Registros -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-100 text-[11px] uppercase tracking-wider font-bold text-slate-400">
                        <th class="py-4 px-6">Atleta</th>
                        <th class="py-4 px-6">Fecha & Ingreso</th>
                        <th class="py-4 px-6">Salida</th>
                        <th class="py-4 px-6">Tiempo en Gimnasio</th>
                        <th class="py-4 px-6 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($asistencias as $asistencia)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-brand-50 text-brand-700 flex items-center justify-center font-bold text-xs">
                                        {{ strtoupper(substr($asistencia->usuario->nombre ?? 'A', 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-800">{{ $asistencia->usuario->nombre ?? 'Sin nombre' }} {{ $asistencia->usuario->apellido ?? '' }}</p>
                                        <p class="text-[10px] text-slate-400">{{ $asistencia->usuario->email ?? '' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-bold text-slate-700 block">{{ $asistencia->fecha_hora_entrada->format('d/m/Y') }}</span>
                                <span class="text-[11px] text-slate-400">{{ $asistencia->fecha_hora_entrada->format('h:i A') }}</span>
                            </td>
                            <td class="py-4 px-6">
                                @if($asistencia->fecha_hora_salida)
                                    <span class="font-bold text-slate-700 block">{{ $asistencia->fecha_hora_salida->format('h:i A') }}</span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Entrenando
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                @if($asistencia->fecha_hora_salida)
                                    @php
                                        $duracion = $asistencia->fecha_hora_entrada->diffInMinutes($asistencia->fecha_hora_salida);
                                        $horas = floor($duracion / 60);
                                        $minutos = $duracion % 60;
                                    @endphp
                                    <span class="font-semibold text-slate-600">
                                        @if($horas > 0) {{ $horas }}h @endif {{ $minutos }}m
                                    </span>
                                @else
                                    <span class="text-slate-400 italic text-[11px]">En curso...</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @if(!$asistencia->fecha_hora_salida)
                                        <form action="{{ route('asistencias.salida', $asistencia->id_asistencia) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-700 hover:bg-emerald-100 font-bold text-xs transition">
                                                Marcar Salida
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('asistencias.destroy', $asistencia->id_asistencia) }}" method="POST" onsubmit="return confirm('¿Eliminar este registro?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition" title="Eliminar">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3 text-xl">📋</div>
                                <p class="font-bold text-slate-600">No se encontraron registros de asistencias</p>
                                <p class="text-xs text-slate-400 mt-1">Registra accesos con el botón de entrada manual o escanea con el Kiosko QR.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($asistencias->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $asistencias->links() }}
            </div>
        @endif
    </div>

</div>

<!-- Modal: Marcar Ingreso Manual -->
<div id="modal-registro-asistencia" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 transform transition-all">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Registrar Entrada Manual</h3>
                <p class="text-xs text-slate-400">Selecciona el atleta para conceder acceso</p>
            </div>
            <button onclick="document.getElementById('modal-registro-asistencia').classList.add('hidden')" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 font-bold flex items-center justify-center">✕</button>
        </div>

        <form action="{{ route('asistencias.store') }}" method="POST" class="mt-4 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-2">Atleta / Miembro</label>
                <select name="id_usuario" required class="w-full px-4 py-2.5 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                    <option value="">-- Seleccionar Atleta --</option>
                    @foreach($clientes as $c)
                        <option value="{{ $c->id_usuario }}">{{ $c->nombre }} {{ $c->apellido }} ({{ $c->email }})</option>
                    @endforeach
                </select>
            </div>

            <div class="p-3 bg-brand-50 rounded-2xl text-[11px] text-brand-800 leading-relaxed">
                ℹ️ La hora de entrada se registrará automáticamente en tiempo real ({{ now()->format('h:i A') }}).
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modal-registro-asistencia').classList.add('hidden')" class="px-4 py-2.5 rounded-xl text-slate-500 font-bold text-xs hover:bg-slate-100 transition">Cancelar</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs shadow-md transition">Confirmar Entrada</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    async function validarRapidoAforo(e) {
        e.preventDefault();
        const input = document.getElementById('aforo-qr-input');
        const box = document.getElementById('aforo-qr-feedback');
        const token = (input.value || '').trim();
        if (!token) return;

        try {
            const res = await fetch("{{ route('qr.validar') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ token })
            });
            const data = await res.json();
            box.classList.remove('hidden');
            if (!res.ok || data.error) {
                box.className = 'p-3.5 rounded-xl text-xs font-semibold border bg-studio-error-container border-studio-error/30 text-[#410002]';
                box.textContent = data.error || 'Código inválido.';
            } else {
                box.className = 'p-3.5 rounded-xl text-xs font-semibold border bg-success-container border-success/30 text-on-success-container';
                box.textContent = data.mensaje + ' Recargando aforo...';
                input.value = '';
                setTimeout(() => window.location.reload(), 1200);
            }
        } catch (err) {
            box.classList.remove('hidden');
            box.className = 'p-3.5 rounded-xl text-xs font-semibold border bg-studio-error-container text-[#410002]';
            box.textContent = 'Error de conexión al validar el acceso.';
        }
    }
</script>
@endpush
@endsection
