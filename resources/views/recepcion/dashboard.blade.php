@extends('app', ['title' => 'Dashboard Recepción'])

@section('content')
<div class="space-y-8">
    
    <!-- Hero Banner Recepción con estilo SaaS moderno (Purple gradient) -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-brand-900 via-brand-700 to-indigo-600 p-8 md:p-10 text-white shadow-floating">
        <!-- Elementos decorativos de fondo abstractos -->
        <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-fuchsia-500/20 blur-3xl pointer-events-none"></div>
        <div class="absolute -left-16 -bottom-16 w-64 h-64 rounded-full bg-indigo-500/20 blur-3xl pointer-events-none"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-brand-100 text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Terminal de Recepción en Directo
                </div>
                <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-white">
                    Panel de Control & Accesos
                </h1>
                <p class="text-brand-100 text-sm max-w-xl leading-relaxed">
                    Monitorización de asistencia de atletas, validación QR express, aforo en vivo y control de suscripciones.
                </p>
            </div>
            
            <div class="flex flex-wrap items-center gap-3">
                <button onclick="abrirModalKioskoQR()" class="px-5 py-3 rounded-2xl bg-gradient-to-r from-amber-400 to-orange-400 hover:from-amber-300 hover:to-orange-300 text-slate-900 font-extrabold text-xs transition shadow-lg shadow-black/10 flex items-center gap-2 transform hover:-translate-y-0.5 duration-200">
                    <span class="text-base">📱</span>
                    Kiosko QR (Registro & Pagos)
                </button>
                <a href="{{ route('membresias.index') }}" class="px-5 py-3 rounded-2xl bg-white text-brand-800 font-bold text-xs hover:bg-brand-50 transition shadow-lg shadow-black/10 flex items-center gap-2 transform hover:-translate-y-0.5 duration-200">
                    <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Nueva Membresía
                </a>
                <a href="{{ route('pagos.index') }}" class="px-5 py-3 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 text-white font-bold text-xs hover:bg-white/20 transition flex items-center gap-2">
                    <svg class="w-4 h-4 text-brand-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    Cobro Rápido
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200/60 text-emerald-800 rounded-2xl font-semibold flex items-center gap-3 shadow-sm text-sm">
            <span class="w-7 h-7 rounded-xl bg-emerald-500 text-white flex items-center justify-center font-bold text-xs">✓</span>
            {{ session('success') }}
        </div>
    @endif

    <!-- Tarjetas de Estadísticas Reales estilo Neumorphic / Glass -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <!-- Stat 1: Aforo Actual -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-card hover:shadow-floating transition-all duration-300 relative group overflow-hidden">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-brand-500 rounded-l-3xl"></div>
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Atletas en Sala</span>
                    <div class="flex items-baseline gap-2 mt-1">
                        <h3 class="text-3xl font-black text-slate-900">{{ $aforoActual }}</h3>
                        <span class="text-xs text-slate-400 font-semibold">/ {{ $capacidadMaxima }} max</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1.5">
                        <div class="w-20 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full rounded-full {{ $porcentajeAforo > 85 ? 'bg-rose-500' : ($porcentajeAforo > 60 ? 'bg-amber-500' : 'bg-brand-500') }}" style="width: {{ $porcentajeAforo }}%"></div>
                        </div>
                        <span class="text-[11px] font-bold text-slate-500">{{ $porcentajeAforo }}%</span>
                    </div>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center text-2xl group-hover:scale-110 transition duration-300">
                    🏋️
                </div>
            </div>
        </div>

        <!-- Stat 2: Asistencias Hoy -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-card hover:shadow-floating transition-all duration-300 relative group overflow-hidden">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-indigo-500 rounded-l-3xl"></div>
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Asistencias Hoy</span>
                    <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $asistenciasHoy }}</h3>
                    <p class="text-xs text-indigo-600 font-bold mt-2 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                        Pases validados
                    </p>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-2xl group-hover:scale-110 transition duration-300">
                    ⚡
                </div>
            </div>
        </div>

        <!-- Stat 3: Membresías Activas -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-card hover:shadow-floating transition-all duration-300 relative group overflow-hidden">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-emerald-500 rounded-l-3xl"></div>
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Membresías Activas</span>
                    <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $membresiasActivas }}</h3>
                    <p class="text-xs text-emerald-600 font-bold mt-2 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Planes vigentes
                    </p>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl group-hover:scale-110 transition duration-300">
                    💳
                </div>
            </div>
        </div>

        <!-- Stat 4: Por Vencer -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-card hover:shadow-floating transition-all duration-300 relative group overflow-hidden">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-amber-500 rounded-l-3xl"></div>
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Por Vencer (7 días)</span>
                    <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $membresiasPorVencer }}</h3>
                    <p class="text-xs text-amber-600 font-bold mt-2 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        Próximas renovaciones
                    </p>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl group-hover:scale-110 transition duration-300">
                    ⏳
                </div>
            </div>
        </div>
    </div>

    <!-- Registro de Accesos Recientes (Live Feed Real de Base de Datos) -->
    <div class="bg-white rounded-3xl shadow-card border border-slate-100 overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-slate-50/40">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Accesos Recientes en Tiempo Real</h2>
                <p class="text-xs text-slate-400 mt-0.5">Control de entrada mediante lectura de código QR temporal y registros en sala</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('asistencias.index') }}" class="text-xs font-bold text-brand-600 hover:text-brand-700 hover:underline">
                    Ver Registro Completo →
                </a>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                    En línea
                </span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-slate-400 text-xs font-bold uppercase tracking-wider border-b border-slate-100 bg-slate-50/70">
                        <th class="py-4 px-8">Cliente / Atleta</th>
                        <th class="py-4 px-6">Hora de Entrada</th>
                        <th class="py-4 px-6">Membresía</th>
                        <th class="py-4 px-6">Estado en Sala</th>
                        <th class="py-4 px-8 text-right">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($accesosRecientes as $acc)
                        @php
                            $atleta = $acc->usuario;
                            $membresiaActiva = $atleta?->membresias?->where('estado_membresia', 'Vigente')->first();
                            $enSala = is_null($acc->fecha_hora_salida);
                        @endphp
                        <tr class="hover:bg-brand-50/30 transition-colors">
                            <td class="py-4 px-8">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-brand-600 to-indigo-600 text-white font-extrabold flex items-center justify-center text-xs shadow-sm">
                                        {{ strtoupper(substr($atleta->nombre ?? 'A', 0, 1)) }}{{ strtoupper(substr($atleta->apellido ?? '', 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-900">{{ $atleta->nombre ?? 'Atleta' }} {{ $atleta->apellido ?? '' }}</p>
                                        <p class="text-xs text-slate-400">CI: {{ $atleta->ci_nit ?? 'S/N' }} • {{ $atleta->email ?? '' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-slate-600 font-medium">
                                <span class="inline-flex items-center gap-1.5 text-xs">
                                    <svg class="w-3.5 h-3.5 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    {{ \Carbon\Carbon::parse($acc->fecha_hora_entrada)->format('H:i A') }}
                                    <span class="text-slate-400 font-normal">({{ \Carbon\Carbon::parse($acc->fecha_hora_entrada)->diffForHumans() }})</span>
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-semibold text-slate-800 text-xs">
                                    {{ $membresiaActiva?->plan?->nombre_plan ?? 'Plan Estándar' }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                @if($enSala)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Entrenando
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Salió ({{ \Carbon\Carbon::parse($acc->fecha_hora_salida)->format('H:i') }})
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-8 text-right">
                                @if($enSala)
                                    <form action="{{ route('asistencias.salida', $acc->id_asistencia) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-50 text-rose-700 text-xs font-bold hover:bg-rose-600 hover:text-white transition">
                                            Marcar Salida
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400 font-medium">Completada</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400 text-sm">
                                <span class="text-3xl block mb-2">⏱️</span>
                                No hay accesos registrados el día de hoy. Utiliza el Kiosko QR para el ingreso de atletas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Monitoreo en Vivo de Ejercicios y Entrenamientos -->
    <div class="bg-white rounded-3xl shadow-card border border-slate-100 overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-slate-50/40">
            <div>
                <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold mb-1">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    En Vivo
                </div>
                <h2 class="text-lg font-bold text-slate-900">Actividad de Ejercicios en Tiempo Real</h2>
                <p class="text-xs text-slate-400 mt-0.5">Avance de rutinas completadas por atletas en la sala de pesas</p>
            </div>
            <button onclick="cargarEntrenamientosEnVivo()" class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-brand-50 hover:text-brand-700 text-slate-600 text-xs font-semibold transition border border-slate-200 flex items-center gap-1.5">
                <span>🔄</span> Actualizar Feed
            </button>
        </div>

        <div class="p-6">
            <div id="live-workouts-feed" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse($entrenamientosEnVivo ?? [] as $ent)
                    <div class="p-4 rounded-2xl border border-slate-100 bg-slate-50/50 hover:bg-white hover:shadow-card hover:border-brand-200 transition">
                        <div class="flex items-center justify-between mb-2">
                            <span class="font-extrabold text-slate-900 text-xs truncate max-w-[150px]">
                                {{ $ent->usuario->nombre ?? 'Atleta' }} {{ $ent->usuario->apellido ?? '' }}
                            </span>
                            <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-lg">
                                {{ $ent->updated_at->format('H:i') }}
                            </span>
                        </div>
                        <p class="font-bold text-slate-800 text-sm mb-1 truncate">{{ $ent->nombre_ejercicio }}</p>
                        <div class="flex justify-between items-center text-[11px] text-slate-500 font-medium">
                            <span>{{ $ent->series_completadas }} series × {{ $ent->repeticiones_logradas }} reps</span>
                            @if($ent->peso_utilizado_kg)
                                <span class="font-bold text-brand-600">{{ $ent->peso_utilizado_kg }} kg</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-8 text-center text-slate-400 text-xs">
                        <span>🏋️</span> No hay ejercicios registrados recientemente hoy. Los atletas verán sus avances aquí en tiempo real a medida que marquen sus ejercicios.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Modal Kiosko QR Dinámico (Auto-Registro & Pagos/Depósitos) -->
<div id="modal-kiosko-qr" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-md flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-3xl shadow-floating max-w-xl w-full p-8 border border-slate-100 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-amber-500 via-orange-500 to-brand-600"></div>

        <div class="flex justify-between items-center mb-6">
            <div class="flex items-center gap-3">
                <span class="w-10 h-10 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center text-xl font-bold">
                    📱
                </span>
                <div>
                    <h3 class="text-xl font-extrabold text-slate-900">Kiosko QR Dinámico</h3>
                    <p class="text-xs text-slate-400">Genera códigos QR listos para que los atletas los escaneen con la cámara de su móvil</p>
                </div>
            </div>
            <button onclick="document.getElementById('modal-kiosko-qr').classList.add('hidden')" class="w-9 h-9 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center font-bold text-sm transition">✕</button>
        </div>

        <!-- Selector de Tipo de QR -->
        <div class="grid grid-cols-2 gap-3 mb-6 bg-slate-100/80 p-1.5 rounded-2xl">
            <button type="button" id="tab-registro" onclick="cambiarTipoQR('registro')" class="py-2.5 rounded-xl text-xs font-bold transition shadow-sm bg-white text-brand-700">
                📝 Auto-Registro Express
            </button>
            <button type="button" id="tab-pago" onclick="cambiarTipoQR('pago')" class="py-2.5 rounded-xl text-xs font-bold transition text-slate-600 hover:text-slate-900">
                💳 Pago / Depósito Móvil
            </button>
        </div>

        <!-- Controles para Registro QR -->
        <div id="controles-registro" class="space-y-4 mb-6">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Plan Comercial a Seleccionar:</label>
                <select id="kiosko-plan-id" onchange="actualizarQRRegistro()" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold bg-slate-50 focus:ring-2 focus:ring-brand-500/20 focus:outline-none">
                    @if(isset($planes) && $planes->count() > 0)
                        @foreach($planes as $p)
                            <option value="{{ $p->id_plan }}">{{ $p->nombre_plan }} — ${{ number_format($p->precio, 2) }} ({{ $p->duracion_dias }} días)</option>
                        @endforeach
                    @else
                        <option value="1">Plan Mensual VIP — $35.00 (30 días)</option>
                        <option value="2">Plan Trimestral Pro — $90.00 (90 días)</option>
                        <option value="3">Plan Anual Black — $300.00 (365 días)</option>
                    @endif
                </select>
            </div>
        </div>

        <!-- Controles para Pago QR -->
        <div id="controles-pago" class="space-y-4 mb-6 hidden">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Monto a Cobrar ($):</label>
                    <input type="number" id="kiosko-monto" value="35" min="1" step="0.5" oninput="actualizarQRPago()" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold bg-slate-50 focus:ring-2 focus:ring-brand-500/20 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Concepto:</label>
                    <input type="text" id="kiosko-concepto" value="Abono de Membresía" oninput="actualizarQRPago()" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold bg-slate-50 focus:ring-2 focus:ring-brand-500/20 focus:outline-none">
                </div>
            </div>
        </div>

        <!-- Display del Código QR Central -->
        <div class="text-center py-4 bg-slate-50 rounded-3xl border border-slate-100 relative group">
            <div class="inline-block p-4 bg-white rounded-3xl shadow-card border border-slate-100">
                <img id="kiosko-qr-img" src="" alt="Código QR Dinámico" class="w-52 h-52 mx-auto rounded-xl" />
            </div>
            
            <p id="kiosko-url-texto" class="text-[11px] font-mono text-slate-400 mt-3 truncate max-w-sm mx-auto"></p>
            <div class="mt-3 flex items-center justify-center gap-3">
                <a id="kiosko-link-probar" href="#" target="_blank" class="px-4 py-2 rounded-xl bg-brand-50 text-brand-700 text-xs font-bold hover:bg-brand-600 hover:text-white transition shadow-sm">
                    🔗 Abrir Formulario en Nueva Pestaña (Para Probar)
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    let tipoQRActual = 'registro';

    function abrirModalKioskoQR() {
        document.getElementById('modal-kiosko-qr').classList.remove('hidden');
        cambiarTipoQR('registro');
    }

    function cambiarTipoQR(tipo) {
        tipoQRActual = tipo;
        const tabReg = document.getElementById('tab-registro');
        const tabPago = document.getElementById('tab-pago');
        const cReg = document.getElementById('controles-registro');
        const cPago = document.getElementById('controles-pago');

        if(tipo === 'registro') {
            tabReg.className = 'py-2.5 rounded-xl text-xs font-bold transition shadow-sm bg-white text-brand-700';
            tabPago.className = 'py-2.5 rounded-xl text-xs font-bold transition text-slate-600 hover:text-slate-900';
            cReg.classList.remove('hidden');
            cPago.classList.add('hidden');
            actualizarQRRegistro();
        } else {
            tabPago.className = 'py-2.5 rounded-xl text-xs font-bold transition shadow-sm bg-white text-brand-700';
            tabReg.className = 'py-2.5 rounded-xl text-xs font-bold transition text-slate-600 hover:text-slate-900';
            cPago.classList.remove('hidden');
            cReg.classList.add('hidden');
            actualizarQRPago();
        }
    }

    function actualizarQRRegistro() {
        const planSelect = document.getElementById('kiosko-plan-id');
        const planId = planSelect ? planSelect.value : '1';
        const baseUrl = window.location.origin;
        const targetUrl = `${baseUrl}/registro-qr?plan_id=${planId}`;
        
        generarImagenQR(targetUrl);
    }

    function actualizarQRPago() {
        const monto = document.getElementById('kiosko-monto').value || '35';
        const concepto = encodeURIComponent(document.getElementById('kiosko-concepto').value || 'Abono');
        const baseUrl = window.location.origin;
        const targetUrl = `${baseUrl}/pago-qr?monto=${monto}&concepto=${concepto}`;

        generarImagenQR(targetUrl);
    }

    function generarImagenQR(url) {
        const qrApi = `https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=${encodeURIComponent(url)}`;
        document.getElementById('kiosko-qr-img').src = qrApi;
        document.getElementById('kiosko-url-texto').textContent = url;
        document.getElementById('kiosko-link-probar').href = url;
    }

    // Polling en tiempo real para ejercicios en curso
    const liveWorkoutsUrl = "{{ route('recepcion.entrenamientos-en-vivo') }}";
    async function cargarEntrenamientosEnVivo() {
        try {
            const res = await fetch(liveWorkoutsUrl);
            const data = await res.json();
            if (data.success && data.entrenamientos) {
                const container = document.getElementById('live-workouts-feed');
                if (!container) return;

                if (data.entrenamientos.length === 0) {
                    container.innerHTML = `
                        <div class="col-span-full py-8 text-center text-slate-400 text-xs">
                            <span>🏋️</span> No hay ejercicios registrados recientemente hoy. Los atletas verán sus avances aquí en tiempo real a medida que marquen sus ejercicios.
                        </div>
                    `;
                    return;
                }

                container.innerHTML = data.entrenamientos.map(e => `
                    <div class="p-4 rounded-2xl border border-slate-100 bg-slate-50/50 hover:bg-white hover:shadow-card hover:border-brand-200 transition">
                        <div class="flex items-center justify-between mb-2">
                            <span class="font-extrabold text-slate-900 text-xs truncate max-w-[150px]">
                                ${e.atleta}
                            </span>
                            <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-lg">
                                ${e.hora}
                            </span>
                        </div>
                        <p class="font-bold text-slate-800 text-sm mb-1 truncate">${e.ejercicio}</p>
                        <div class="flex justify-between items-center text-[11px] text-slate-500 font-medium">
                            <span>${e.series} series × ${e.reps} reps</span>
                            ${e.peso_kg ? `<span class="font-bold text-brand-600">${e.peso_kg} kg</span>` : ''}
                        </div>
                    </div>
                `).join('');
            }
        } catch (err) {
            console.error('Error actualizando feed en vivo:', err);
        }
    }

    // Actualizar cada 10 segundos
    setInterval(cargarEntrenamientosEnVivo, 10000);
</script>
@endsection
