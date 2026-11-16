@extends('app', ['title' => 'Gestión de Máquinas & Equipamiento'])

@section('content')
<div class="space-y-8">
    
    <!-- Hero Banner Maquinaria -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-brand-900 via-brand-700 to-indigo-600 p-8 md:p-10 text-white shadow-floating">
        <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-fuchsia-500/20 blur-3xl pointer-events-none"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-brand-100 text-xs font-semibold">
                    <span>⚙️</span> Inventario & Biomecánica
                </div>
                <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-white">
                    Equipamiento & Máquinas Deportivas
                </h1>
                <p class="text-brand-100 text-sm max-w-xl leading-relaxed">
                    Administra estaciones de entrenamiento, zonas de musculación y cardio, tiempos de uso y mantenimiento preventivo.
                </p>
            </div>
            
            <button onclick="document.getElementById('modal-nueva-maquina').classList.remove('hidden')" class="px-6 py-3.5 rounded-2xl bg-white text-brand-800 font-bold text-xs hover:bg-brand-50 transition shadow-lg shadow-black/10 flex items-center gap-2 transform hover:-translate-y-0.5 duration-200 shrink-0">
                <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                Registrar Máquina
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200/60 text-emerald-800 rounded-2xl font-semibold flex items-center gap-3 shadow-sm text-sm">
            <span class="w-7 h-7 rounded-xl bg-emerald-500 text-white flex items-center justify-center font-bold text-xs">✓</span>
            {{ session('success') }}
        </div>
    @endif

    <!-- Tarjetas de Resumen -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-card hover:shadow-floating transition-all duration-300 relative group overflow-hidden">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-emerald-500 rounded-l-3xl"></div>
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Máquinas Operativas</span>
                    <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $totalOperativas }}</h3>
                    <p class="text-xs text-emerald-600 font-bold mt-2">100% calibradas para entrenamiento</p>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl group-hover:scale-110 transition duration-300">
                    🏋️‍♂️
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-card hover:shadow-floating transition-all duration-300 relative group overflow-hidden">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-amber-500 rounded-l-3xl"></div>
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">En Mantenimiento</span>
                    <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $totalMantenimiento }}</h3>
                    <p class="text-xs text-amber-600 font-bold mt-2">Revisión técnica preventiva</p>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl group-hover:scale-110 transition duration-300">
                    🛠️
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-card hover:shadow-floating transition-all duration-300 relative group overflow-hidden">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-brand-500 rounded-l-3xl"></div>
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Zonas Deportivas</span>
                    <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $zonas->count() }}</h3>
                    <p class="text-xs text-brand-600 font-bold mt-2">Cardio, Musculación, Pesas</p>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center text-2xl group-hover:scale-110 transition duration-300">
                    📍
                </div>
            </div>
        </div>
    </div>

    <!-- Catálogo de Máquinas con Estilo Tarjeta e Imagen Interactiva -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($maquinas as $m)
            @php
                $isOperativa = $m->estado === 'Operativa';
                
                $imgMachine = null;
                $extensions = ['jpg', 'jpeg', 'png', 'webp'];
                
                foreach($extensions as $ext) {
                    if(file_exists(public_path("img/maquinas/{$m->id_maquina}.{$ext}"))) {
                        $imgMachine = asset("img/maquinas/{$m->id_maquina}.{$ext}");
                        break;
                    }
                }

                if(!$imgMachine) {
                    $posibles = ['prensa', 'caminadora', 'polea', 'airbike', 'bici', 'banco', 'rack', 'mancuerna'];
                    foreach($posibles as $p) {
                        if(str_contains(strtolower($m->nombre_maquina), $p)) {
                            foreach($extensions as $ext) {
                                if(file_exists(public_path("img/maquinas/{$p}.{$ext}"))) {
                                    $imgMachine = asset("img/maquinas/{$p}.{$ext}");
                                    break 2;
                                }
                            }
                        }
                    }
                }
            @endphp
            <div class="bg-white rounded-3xl border border-slate-100 shadow-card hover:shadow-floating transition-all duration-300 flex flex-col justify-between overflow-hidden group">
                <div>
                    <!-- Banner de cabecera de la máquina con imagen / badge -->
                    <div class="h-44 bg-gradient-to-tr from-brand-900 via-indigo-900 to-purple-900 p-6 flex items-start justify-between relative overflow-hidden">
                        @if($imgMachine)
                            <img src="{{ $imgMachine }}" alt="{{ $m->nombre_maquina }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500 brightness-75">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-slate-900/30 to-transparent"></div>
                        @else
                            <div class="absolute inset-0 opacity-20 bg-[radial-gradient(#8b5cf6_1px,transparent_1px)] [background-size:16px_16px]"></div>
                            <div class="absolute -right-4 -bottom-4 text-7xl opacity-20 select-none">
                                ⚙️
                            </div>
                        @endif
                        
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-white/20 backdrop-blur-md text-white border border-white/20 relative z-10">
                            📍 {{ $m->zona_gimnasio }}
                        </span>

                        @if($isOperativa)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/30 backdrop-blur-md text-emerald-300 border border-emerald-400/40 relative z-10">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Operativa
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-500/30 backdrop-blur-md text-amber-300 border border-amber-400/40 relative z-10">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span> Mantenimiento
                            </span>
                        @endif
                    </div>

                    <!-- Detalles -->
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-slate-900 group-hover:text-brand-600 transition">
                            {{ $m->nombre_maquina }}
                        </h3>
                        <p class="text-xs text-slate-400 mt-1">Estación #{{ $m->id_maquina }} • FitManager Pro Series</p>

                        <div class="mt-4 bg-slate-50 p-3.5 rounded-2xl border border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-600">
                            <span>⏱️ Límite recomendado:</span>
                            <span class="font-bold text-brand-700 bg-brand-50 px-2.5 py-1 rounded-xl">{{ $m->tiempo_maximo_uso_min }} min</span>
                        </div>
                    </div>
                </div>

                <!-- Acciones CRUD Interactivas -->
                <div class="p-6 pt-0 flex gap-2">
                    <form action="{{ route('maquinas.cambiar-estado', $m->id_maquina) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full py-2.5 rounded-xl font-bold text-xs transition border {{ $isOperativa ? 'border-amber-200 text-amber-700 bg-amber-50 hover:bg-amber-100' : 'border-emerald-200 text-emerald-700 bg-emerald-50 hover:bg-emerald-100' }}">
                            {{ $isOperativa ? '🛠️ A Mant.' : '✓ Operativa' }}
                        </button>
                    </form>
                    
                    <button type="button" 
                            onclick="abrirModalEditarMaquina('{{ $m->id_maquina }}', '{{ $m->nombre_maquina }}', '{{ $m->zona_gimnasio }}', '{{ $m->tiempo_maximo_uso_min }}', '{{ $m->estado }}')"
                            class="px-3 py-2.5 rounded-xl bg-slate-100 hover:bg-brand-50 hover:text-brand-700 text-slate-700 font-bold text-xs transition">
                        Editar
                    </button>

                    <form action="{{ route('maquinas.destroy', $m->id_maquina) }}" method="POST" onsubmit="return confirm('¿Seguro de eliminar esta máquina?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-9 h-9 flex items-center justify-center rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-400 hover:text-rose-600 transition" title="Eliminar Máquina">
                            🗑️
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 text-center bg-white rounded-3xl border border-slate-100 shadow-card">
                <span class="text-4xl block mb-2">⚙️</span>
                <h3 class="text-lg font-bold text-slate-800">No hay máquinas registradas</h3>
                <p class="text-xs text-slate-400 mt-1">Agrega una estación deportiva usando el botón superior.</p>
            </div>
        @endforelse
    </div>
</div>

<!-- Modal Nueva Máquina -->
<div id="modal-nueva-maquina" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-md flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-3xl shadow-floating max-w-lg w-full p-8 border border-slate-100 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-brand-600 to-indigo-600"></div>

        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="text-xl font-extrabold text-slate-900">Registrar Equipamiento</h3>
                <p class="text-xs text-slate-400 mt-0.5">Añade una máquina o estación deportiva al inventario</p>
            </div>
            <button onclick="document.getElementById('modal-nueva-maquina').classList.add('hidden')" class="w-9 h-9 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center font-bold text-sm transition">✕</button>
        </div>

        <form action="{{ route('maquinas.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nombre de la Máquina / Estación</label>
                <input type="text" name="nombre_maquina" placeholder="Ej. Hack Squat 45° con discos" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-sm font-semibold">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Zona del Gimnasio</label>
                    <select name="zona_gimnasio" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-sm font-medium">
                        <option value="Musculación">Musculación</option>
                        <option value="Cardio">Cardio</option>
                        <option value="Pesas Libres">Pesas Libres</option>
                        <option value="Funcional / Cross">Funcional / Cross</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Tiempo Límite (min)</label>
                    <input type="number" name="tiempo_maximo_uso_min" value="25" min="5" max="180" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-sm font-bold">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Estado Inicial</label>
                <select name="estado" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-sm font-medium">
                    <option value="Operativa">Operativa</option>
                    <option value="En Mantenimiento">En Mantenimiento</option>
                </select>
            </div>

            <div class="flex gap-3 pt-3">
                <button type="button" onclick="document.getElementById('modal-nueva-maquina').classList.add('hidden')" class="w-1/2 py-3.5 rounded-2xl border border-slate-200 font-bold text-xs text-slate-600 hover:bg-slate-50 transition">
                    Cancelar
                </button>
                <button type="submit" class="w-1/2 py-3.5 rounded-2xl bg-brand-600 hover:bg-brand-500 text-white font-bold text-xs shadow-glow transition transform hover:-translate-y-0.5 duration-200">
                    Guardar Máquina
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Editar Máquina -->
<div id="modal-editar-maquina" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-md flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-3xl shadow-floating max-w-lg w-full p-8 border border-slate-100 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-brand-600 to-indigo-600"></div>

        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="text-xl font-extrabold text-slate-900">Editar Máquina</h3>
                <p class="text-xs text-slate-400 mt-0.5">Modifica los detalles técnicos de la estación</p>
            </div>
            <button onclick="document.getElementById('modal-editar-maquina').classList.add('hidden')" class="w-9 h-9 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center font-bold text-sm transition">✕</button>
        </div>

        <form id="form-editar-maquina" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nombre de la Máquina</label>
                <input type="text" name="nombre_maquina" id="edit-maq-nombre" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-sm font-semibold">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Zona del Gimnasio</label>
                    <select name="zona_gimnasio" id="edit-maq-zona" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-sm font-medium">
                        <option value="Musculación">Musculación</option>
                        <option value="Cardio">Cardio</option>
                        <option value="Pesas Libres">Pesas Libres</option>
                        <option value="Funcional / Cross">Funcional / Cross</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Tiempo Límite (min)</label>
                    <input type="number" name="tiempo_maximo_uso_min" id="edit-maq-tiempo" min="5" max="180" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-sm font-bold">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Estado</label>
                <select name="estado" id="edit-maq-estado" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-sm font-medium">
                    <option value="Operativa">Operativa</option>
                    <option value="En Mantenimiento">En Mantenimiento</option>

                </select>
            </div>

            <div class="flex gap-3 pt-3">
                <button type="button" onclick="document.getElementById('modal-editar-maquina').classList.add('hidden')" class="w-1/2 py-3.5 rounded-2xl border border-slate-200 font-bold text-xs text-slate-600 hover:bg-slate-50 transition">
                    Cancelar
                </button>
                <button type="submit" class="w-1/2 py-3.5 rounded-2xl bg-brand-600 hover:bg-brand-500 text-white font-bold text-xs shadow-glow transition transform hover:-translate-y-0.5 duration-200">
                    Actualizar
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function abrirModalEditarMaquina(id, nombre, zona, tiempo, estado) {
        document.getElementById('edit-maq-nombre').value = nombre;
        document.getElementById('edit-maq-zona').value = zona;
        document.getElementById('edit-maq-tiempo').value = tiempo;
        document.getElementById('edit-maq-estado').value = estado;

        const form = document.getElementById('form-editar-maquina');
        form.action = `/maquinas/${id}`;

        document.getElementById('modal-editar-maquina').classList.remove('hidden');
    }
</script>
@endsection
