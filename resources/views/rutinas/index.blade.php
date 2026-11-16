@extends('app', ['title' => 'Rutinas & Entrenamientos'])

@section('content')
<div class="space-y-8">
    
    <!-- Header Banner con estilo IA Purple/Indigo Gradient -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-brand-900 via-brand-700 to-indigo-600 p-8 md:p-10 text-white shadow-floating">
        <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-fuchsia-500/20 blur-3xl pointer-events-none"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-brand-100 text-xs font-semibold">
                    <span>⚡</span> Inteligencia Artificial Deportiva
                </div>
                <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-white">
                    Rutinas y Planes de Entrenamiento
                </h1>
                <p class="text-brand-100 text-sm max-w-xl leading-relaxed">
                    Generación asistida por IA para diseñar programas de hipertrofia, acondicionamiento y fuerza adaptados a cada atleta.
                </p>
            </div>
            
            @if(in_array(strtoupper(auth()->user()->rol->nombre_rol ?? ''), ['ADMIN', 'ENTRENADOR', 'RECEPCION']))
                <button onclick="document.getElementById('modal-generar-rutina').classList.remove('hidden')" class="px-6 py-3.5 rounded-2xl bg-white text-brand-800 font-bold text-xs hover:bg-brand-50 transition shadow-lg shadow-black/10 flex items-center gap-2 transform hover:-translate-y-0.5 duration-200 shrink-0">
                    <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    Generar Rutina con IA
                </button>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200/60 text-emerald-800 rounded-2xl font-semibold flex items-center gap-3 shadow-sm text-sm">
            <span class="w-7 h-7 rounded-xl bg-emerald-500 text-white flex items-center justify-center font-bold text-xs">✓</span>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 bg-rose-50 border border-rose-200/60 text-rose-800 rounded-2xl font-semibold flex items-center gap-3 shadow-sm text-sm">
            <span class="w-7 h-7 rounded-xl bg-rose-500 text-white flex items-center justify-center font-bold text-xs">!</span>
            {{ session('error') }}
        </div>
    @endif

    <!-- Cuadrícula de Rutinas Modernas -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($rutinas as $r)
            <div class="bg-white rounded-3xl p-7 border border-slate-100 shadow-card hover:shadow-floating transition-all duration-300 flex flex-col justify-between group hover:border-brand-200">
                <div>
                    <!-- Header Card -->
                    <div class="flex justify-between items-start mb-4">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-brand-50 text-brand-700 border border-brand-200/60">
                            🎯 {{ $r->objetivo }}
                        </span>
                        <span class="text-[11px] text-slate-400 font-medium">
                            {{ \Carbon\Carbon::parse($r->fecha_creacion)->diffForHumans() }}
                        </span>
                    </div>

                    <h3 class="text-xl font-bold text-slate-900 group-hover:text-brand-700 transition">
                        {{ $r->cliente->nombre ?? 'Plan Atleta' }} {{ $r->cliente->apellido ?? '' }}
                    </h3>
                    <p class="text-xs text-slate-400 mb-5 mt-1 flex items-center gap-1">
                        <span>Coach:</span>
                        <span class="font-bold text-slate-600">{{ $r->entrenador->nombre ?? 'FitManager Coach' }}</span>
                    </p>

                    <!-- Preview de Ejercicios -->
                    <div class="space-y-2 mb-6 bg-slate-50/80 p-4 rounded-2xl border border-slate-100">
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">
                            Ejercicios incluidos ({{ $r->detalles->count() }}):
                        </p>
                        @foreach($r->detalles->take(3) as $d)
                            <div class="flex justify-between items-center text-xs text-slate-700 py-0.5">
                                <span class="font-semibold flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-500"></span>
                                    {{ $d->nombre_ejercicio }}
                                </span>
                                <span class="font-mono text-slate-500 text-[11px] bg-white px-2 py-0.5 rounded-lg border border-slate-200/60">
                                    {{ $d->series }} x {{ $d->repeticiones }}
                                </span>
                            </div>
                        @endforeach
                        @if($r->detalles->count() > 3)
                            <p class="text-[11px] text-brand-600 font-bold text-right pt-1">+{{ $r->detalles->count() - 3 }} ejercicios adicionales</p>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-2 pt-2 border-t border-slate-100">
                    <a href="{{ route('rutinas.show', $r->id_rutina) }}" class="flex-1 text-center py-3 bg-slate-900 group-hover:bg-brand-600 text-white rounded-2xl text-xs font-bold transition-all duration-200 shadow-sm flex items-center justify-center gap-2">
                        <span>Ver Ficha Técnica</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                    
                    @if(in_array(strtoupper(auth()->user()->rol->nombre_rol ?? ''), ['ADMIN', 'ENTRENADOR']))
                        <form action="{{ route('rutinas.destroy', $r->id_rutina) }}" method="POST" onsubmit="return confirm('¿Deseas eliminar este plan de entrenamiento?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-3 bg-slate-100 hover:bg-rose-50 text-slate-400 hover:text-rose-600 rounded-2xl transition" title="Eliminar">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 text-center bg-white rounded-3xl border border-slate-100 shadow-card">
                <div class="w-16 h-16 rounded-3xl bg-brand-50 text-brand-600 flex items-center justify-center text-3xl mx-auto mb-4">
                    🏋️
                </div>
                <h3 class="text-lg font-bold text-slate-800">No hay rutinas creadas</h3>
                <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">Comienza diseñando un entrenamiento con nuestro asistente inteligente.</p>
            </div>
        @endforelse
    </div>
</div>

<!-- Modal Generar Rutina con IA Rediseñado UI/UX -->
@if(in_array(strtoupper(auth()->user()->rol->nombre_rol ?? ''), ['ADMIN', 'ENTRENADOR', 'RECEPCION']))
<div id="modal-generar-rutina" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-md flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-3xl shadow-floating max-w-lg w-full p-8 border border-slate-100 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-brand-600 to-indigo-600"></div>

        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="text-xl font-extrabold text-slate-900">Generar Plan Inteligente</h3>
                <p class="text-xs text-slate-400 mt-0.5">El motor de IA adaptará el volumen de entrenamiento</p>
            </div>
            <button onclick="document.getElementById('modal-generar-rutina').classList.add('hidden')" class="w-9 h-9 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center font-bold text-sm transition">✕</button>
        </div>

        <form action="{{ route('rutinas.store') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Atleta / Cliente</label>
                <select name="id_cliente" required class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 focus:outline-none bg-slate-50/70 text-sm font-medium text-slate-800 transition">
                    @foreach($clientes as $c)
                        <option value="{{ $c->id_usuario }}">{{ $c->nombre }} {{ $c->apellido }} ({{ $c->email }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Meta Corporal & Objetivo</label>
                <select name="meta_corporal" required class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 focus:outline-none bg-slate-50/70 text-sm font-medium text-slate-800 transition">
                    <option value="Hipertrofia">💪 Hipertrofia (Aumento de Masa Muscular)</option>
                    <option value="Pérdida de Peso">🔥 Pérdida de Peso & Definición Metabólica</option>
                    <option value="Resistencia">🏃 Resistencia Cardiovascular & VO2 Max</option>
                    <option value="Mantenimiento">⚡ Mantenimiento & Acondicionamiento General</option>
                </select>
            </div>

            <div class="flex gap-3 pt-4">
                <button type="button" onclick="document.getElementById('modal-generar-rutina').classList.add('hidden')" class="w-1/2 py-3.5 rounded-2xl border border-slate-200 font-bold text-xs text-slate-600 hover:bg-slate-50 transition">
                    Cancelar
                </button>
                <button type="submit" class="w-1/2 py-3.5 rounded-2xl bg-brand-600 hover:bg-brand-500 text-white font-bold text-xs shadow-glow transition transform hover:-translate-y-0.5 duration-200">
                    Generar Rutina
                </button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
