@extends('app', ['title' => 'Detalle de Rutina'])

@section('content')
<div class="max-w-5xl mx-auto space-y-8">
    
    <!-- Top Action Bar -->
    <div class="flex items-center justify-between flex-wrap gap-4">
        <a href="{{ route('rutinas.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-brand-600 bg-white px-4 py-2.5 rounded-2xl border border-slate-100 shadow-card hover:shadow-floating transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Volver al Catálogo de Rutinas
        </a>
        <div class="flex items-center gap-2">
            <button onclick="window.print()" class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 bg-white px-4 py-2.5 rounded-2xl border border-slate-200 shadow-sm hover:bg-slate-50 transition">
                <span>🖨️</span> Imprimir Ficha
            </button>
            <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-bold bg-brand-50 text-brand-700 border border-brand-200">
                🎯 Objetivo: {{ $rutina->objetivo }}
            </span>
        </div>
    </div>

    <!-- Header Banner Gradient Purple -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-brand-900 via-brand-700 to-indigo-600 p-8 md:p-10 text-white shadow-floating">
        <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-fuchsia-500/20 blur-3xl pointer-events-none"></div>
        
        <div class="relative z-10 space-y-3">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-brand-100 text-xs font-semibold">
                <span>⚡</span> Programa Deportivo Asignado
            </div>
            <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight">
                Rutina Personalizada para {{ $rutina->cliente->nombre ?? 'Atleta' }} {{ $rutina->cliente->apellido ?? '' }}
            </h1>
            <div class="flex flex-wrap items-center gap-4 pt-2 text-xs text-brand-100 font-medium">
                <span class="flex items-center gap-1.5 bg-white/10 px-3 py-1 rounded-xl">
                    📅 Creada: {{ $rutina->fecha_creacion }}
                </span>
                <span class="flex items-center gap-1.5 bg-white/10 px-3 py-1 rounded-xl">
                    👤 Asignada por: {{ $rutina->entrenador->nombre ?? 'FitManager Coach' }}
                </span>
                <span class="flex items-center gap-1.5 bg-white/10 px-3 py-1 rounded-xl">
                    🔢 Total: {{ $rutina->detalles->count() }} ejercicios
                </span>
            </div>
        </div>
    </div>

    <!-- Lista Detallada de Ejercicios -->
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-extrabold text-slate-900">Circuito & Bloques del Programa</h2>
            <span class="text-xs text-slate-400 font-medium">Sigue el orden numérico indicado</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach($rutina->detalles as $index => $det)
                <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-card hover:shadow-floating transition-all duration-300 relative group hover:border-brand-200">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center gap-3.5">
                            <span class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-brand-600 to-indigo-600 text-white font-extrabold text-sm flex items-center justify-center shadow-sm">
                                {{ $index + 1 }}
                            </span>
                            <div>
                                <h3 class="font-bold text-slate-900 text-base group-hover:text-brand-700 transition">{{ $det->nombre_ejercicio }}</h3>
                                <p class="text-xs text-slate-400 mt-0.5">Estación / Zona: {{ $det->maquina->nombre_maquina ?? 'Área de Pesos Libres' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Métricas Series y Repeticiones -->
                    <div class="grid grid-cols-3 gap-3 mt-4 bg-slate-50/80 p-3.5 rounded-2xl text-center border border-slate-100">
                        <div>
                            <span class="block text-[10px] uppercase font-bold text-slate-400">Series</span>
                            <span class="text-lg font-black text-slate-800">{{ $det->series }}</span>
                        </div>
                        <div>
                            <span class="block text-[10px] uppercase font-bold text-slate-400">Repeticiones</span>
                            <span class="text-lg font-black text-slate-800">{{ $det->repeticiones }}</span>
                        </div>
                        <div>
                            <span class="block text-[10px] uppercase font-bold text-slate-400">Descanso</span>
                            <span class="text-lg font-black text-brand-600">{{ $det->descanso_segundos }}s</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
