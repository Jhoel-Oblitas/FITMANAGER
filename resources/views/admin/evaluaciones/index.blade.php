@extends('app', ['title' => 'Evaluaciones Físicas & Biometría'])

@section('content')
<div class="space-y-8">

    <!-- Header Principal -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-brand-900 via-indigo-900 to-purple-900 p-8 md:p-10 text-white shadow-floating">
        <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-fuchsia-500/20 blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-brand-200 text-xs font-semibold">
                    <span>🧬</span> Biometría & Composición Corporal
                </div>
                <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-white">
                    Evaluaciones Físicas & Antropometría
                </h1>
                <p class="text-brand-100/90 text-sm max-w-xl leading-relaxed">
                    Monitorea el progreso de los atletas: cálculo de IMC, porcentaje de grasa, peso, altura y metas de acondicionamiento.
                </p>
            </div>

            <button onclick="document.getElementById('modal-nueva-evaluacion').classList.remove('hidden')" class="px-6 py-3.5 rounded-2xl bg-white text-brand-900 font-extrabold text-xs hover:bg-brand-50 transition shadow-lg shadow-black/10 flex items-center gap-2 transform hover:-translate-y-0.5 duration-200 shrink-0">
                <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                Nueva Evaluación
            </button>
        </div>
    </div>

    <!-- Alertas Flash -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200/60 text-emerald-800 rounded-2xl font-semibold flex items-center gap-3 shadow-sm text-sm">
            <span class="w-7 h-7 rounded-xl bg-emerald-500 text-white flex items-center justify-center font-bold text-xs">✓</span>
            {{ session('success') }}
        </div>
    @endif

    <!-- Tarjetas de Estadísticas Globales -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-card hover:shadow-floating transition-all duration-300 relative group overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Evaluaciones</span>
                    <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $totalEvaluaciones }}</h3>
                    <p class="text-xs text-brand-600 font-bold mt-2">Mediciones registradas</p>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center text-2xl group-hover:scale-110 transition duration-300">
                    📊
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-card hover:shadow-floating transition-all duration-300 relative group overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">% Grasa Promedio</span>
                    <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $promedioGrasa }}%</h3>
                    <p class="text-xs text-emerald-600 font-bold mt-2">Promedio de atletas evaluados</p>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl group-hover:scale-110 transition duration-300">
                    📉
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-card hover:shadow-floating transition-all duration-300 relative group overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Peso Medio General</span>
                    <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $promedioPeso }} kg</h3>
                    <p class="text-xs text-indigo-600 font-bold mt-2">Composición balanceada</p>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-2xl group-hover:scale-110 transition duration-300">
                    ⚖️
                </div>
            </div>
        </div>
    </div>

    <!-- Buscador de Atleta -->
    <div class="flex items-center justify-between">
        <h3 class="text-lg font-extrabold text-slate-900">Fichas Antropométricas</h3>
        <form method="GET" action="{{ route('evaluaciones.index') }}" class="flex items-center gap-2">
            <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar por atleta..." class="px-4 py-2 text-xs rounded-xl bg-white border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/30 w-64 shadow-sm">
            <button type="submit" class="px-4 py-2 rounded-xl bg-brand-600 text-white font-bold text-xs hover:bg-brand-700 transition">Buscar</button>
            @if(request('buscar'))
                <a href="{{ route('evaluaciones.index') }}" class="px-3 py-2 text-xs text-slate-400 hover:text-slate-600 font-semibold">Limpiar</a>
            @endif
        </form>
    </div>

    <!-- Grid de Fichas Biométricas -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($evaluaciones as $ev)
            @php
                // Cálculo de IMC: Peso / (Altura en metros)^2
                $alturaM = ($ev->altura_cm ?? 170) / 100;
                $imc = $alturaM > 0 ? round(($ev->peso_kg / ($alturaM * $alturaM)), 1) : 0;
                
                $imcEstado = 'Saludable';
                $imcClase = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                if ($imc < 18.5) {
                    $imcEstado = 'Bajo Peso';
                    $imcClase = 'bg-amber-50 text-amber-700 border-amber-200';
                } elseif ($imc >= 25 && $imc < 30) {
                    $imcEstado = 'Sobrepeso';
                    $imcClase = 'bg-orange-50 text-orange-700 border-orange-200';
                } elseif ($imc >= 30) {
                    $imcEstado = 'Obesidad';
                    $imcClase = 'bg-rose-50 text-rose-700 border-rose-200';
                }
            @endphp
            <div class="bg-white rounded-3xl border border-slate-100 shadow-card hover:shadow-floating transition-all duration-300 p-6 flex flex-col justify-between group">
                <div>
                    <!-- Header Tarjeta -->
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-brand-600 to-indigo-600 text-white flex items-center justify-center font-bold text-sm shadow-sm group-hover:scale-105 transition">
                                {{ strtoupper(substr($ev->usuario->nombre ?? 'A', 0, 1)) }}
                            </div>
                            <div>
                                <h4 class="font-extrabold text-slate-900 text-sm leading-tight">{{ $ev->usuario->nombre ?? 'Atleta' }} {{ $ev->usuario->apellido ?? '' }}</h4>
                                <span class="text-[10px] text-slate-400 font-medium">Evaluado: {{ $ev->fecha_registro ? $ev->fecha_registro->format('d M, Y') : 'Reciente' }}</span>
                            </div>
                        </div>

                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-extrabold border {{ $imcClase }}">
                            IMC {{ $imc }} ({{ $imcEstado }})
                        </span>
                    </div>

                    <!-- Métricas Antropométricas Principales -->
                    <div class="grid grid-cols-3 gap-2 p-3 bg-slate-50/80 rounded-2xl border border-slate-100 text-center mb-4">
                        <div>
                            <span class="block text-[10px] font-bold uppercase text-slate-400">Peso</span>
                            <span class="text-sm font-black text-slate-800">{{ $ev->peso_kg }} <span class="text-[10px] font-semibold text-slate-400">kg</span></span>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold uppercase text-slate-400">Altura</span>
                            <span class="text-sm font-black text-slate-800">{{ $ev->altura_cm }} <span class="text-[10px] font-semibold text-slate-400">cm</span></span>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold uppercase text-slate-400">% Grasa</span>
                            <span class="text-sm font-black text-slate-800">{{ $ev->porcentaje_grasa ?? '--' }} <span class="text-[10px] font-semibold text-slate-400">%</span></span>
                        </div>
                    </div>

                    <!-- Meta Corporal & Objetivos -->
                    <div class="flex items-center gap-2 text-xs">
                        <span class="text-slate-400 font-semibold">Meta:</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg bg-brand-50 text-brand-700 font-extrabold text-[11px]">
                            🎯 {{ $ev->meta_corporal ?? 'Acondicionamiento General' }}
                        </span>
                    </div>
                </div>

                <!-- Footer Tarjeta -->
                <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[11px] text-slate-400">ID Eval #{{ $ev->id_evaluacion }}</span>

                    <form action="{{ route('evaluaciones.destroy', $ev->id_evaluacion) }}" method="POST" onsubmit="return confirm('¿Deseas eliminar este registro biométrico?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition" title="Eliminar Evaluación">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 bg-white rounded-3xl border border-slate-100 text-center text-slate-400 shadow-card">
                <div class="w-14 h-14 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center mx-auto mb-3 text-2xl">🧬</div>
                <h4 class="text-base font-extrabold text-slate-800">Aún no hay evaluaciones físicas registradas</h4>
                <p class="text-xs text-slate-400 max-w-sm mx-auto mt-1">Registra la primera medición antropométrica de un atleta con el botón superior.</p>
            </div>
        @endforelse
    </div>

    @if($evaluaciones->hasPages())
        <div class="p-4 bg-white rounded-3xl border border-slate-100 shadow-card">
            {{ $evaluaciones->links() }}
        </div>
    @endif

</div>

<!-- Modal: Nueva Evaluación Física -->
<div id="modal-nueva-evaluacion" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 md:p-8 shadow-2xl border border-slate-100 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <div>
                <h3 class="text-lg font-extrabold text-slate-900">Registrar Evaluación Biométrica</h3>
                <p class="text-xs text-slate-400">Datos antropométricos y objetivos del atleta</p>
            </div>
            <button onclick="document.getElementById('modal-nueva-evaluacion').classList.add('hidden')" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 font-bold flex items-center justify-center">✕</button>
        </div>

        <form action="{{ route('evaluaciones.store') }}" method="POST" class="mt-6 space-y-4">
            @csrf
            
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Atleta / Miembro *</label>
                <select name="id_usuario" required class="w-full px-4 py-2.5 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                    <option value="">-- Seleccionar Atleta --</option>
                    @foreach($atletas as $at)
                        <option value="{{ $at->id_usuario }}">{{ $at->nombre }} {{ $at->apellido }} ({{ $at->email }})</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Peso (kg) *</label>
                    <input type="number" step="0.1" name="peso_kg" id="input-peso" required placeholder="Ej. 74.5" class="w-full px-4 py-2.5 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Altura (cm) *</label>
                    <input type="number" step="0.1" name="altura_cm" id="input-altura" required placeholder="Ej. 175" class="w-full px-4 py-2.5 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">% Grasa Estimado</label>
                    <input type="number" step="0.1" name="porcentaje_grasa" placeholder="Ej. 15.2" class="w-full px-4 py-2.5 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Fecha de Medición *</label>
                    <input type="date" name="fecha_registro" value="{{ date('Y-m-d') }}" required class="w-full px-4 py-2.5 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Objetivo / Meta Corporal *</label>
                <select name="meta_corporal" required class="w-full px-4 py-2.5 text-xs rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                    <option value="Hipertrofia">Hipertrofia (Aumento de masa muscular)</option>
                    <option value="Pérdida de Peso">Pérdida de Peso & Tonificación</option>
                    <option value="Resistencia">Resistencia & Rendimiento Atlético</option>
                    <option value="Mantenimiento">Mantenimiento General & Salud</option>
                </select>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modal-nueva-evaluacion').classList.add('hidden')" class="px-5 py-2.5 rounded-xl text-slate-500 font-bold text-xs hover:bg-slate-100 transition">Cancelar</button>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs shadow-md transition">Guardar Evaluación</button>
            </div>
        </form>
    </div>
</div>
@endsection
