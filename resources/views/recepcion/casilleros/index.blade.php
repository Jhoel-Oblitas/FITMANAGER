@extends('app', ['title' => 'Casilleros Inteligentes'])

@section('content')
<div class="space-y-8">
    
    <!-- Header Banner con estilo moderno púrpura -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-brand-900 via-brand-700 to-indigo-600 p-8 md:p-10 text-white shadow-floating">
        <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-fuchsia-500/20 blur-3xl pointer-events-none"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-brand-100 text-xs font-semibold">
                    <span>🔐</span> Asignación & Lockers
                </div>
                <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-white">
                    Casilleros Inteligentes
                </h1>
                <p class="text-brand-100 text-sm max-w-xl leading-relaxed">
                    Monitoreo visual del estado de los lockers en vestuarios, asignación directa a atletas y liberación en tiempo real.
                </p>
            </div>
            
            <div class="flex items-center gap-3 shrink-0 flex-wrap">
                <button onclick="document.getElementById('modal-nuevo-casillero').classList.remove('hidden')" class="px-5 py-3 rounded-2xl bg-white text-brand-900 font-extrabold text-xs hover:bg-brand-50 transition shadow-lg shadow-black/10 flex items-center gap-2 transform hover:-translate-y-0.5 duration-200">
                    <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    Añadir Casillero
                </button>
            </div>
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

    <!-- Resumen de Estado de Casilleros -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-5">
        <div class="bg-white rounded-3xl p-5 border border-slate-100 shadow-card flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Lockers</span>
                <h4 class="text-2xl font-black text-slate-900 mt-1">{{ $totalCasilleros ?? $casilleros->count() }}</h4>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center font-bold text-lg">
                🔐
            </div>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-slate-100 shadow-card flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Disponibles</span>
                <h4 class="text-2xl font-black text-emerald-600 mt-1">{{ $totalDisponibles ?? $casilleros->where('estado', 'Disponible')->count() }}</h4>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-lg">
                🔓
            </div>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-slate-100 shadow-card flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Ocupados</span>
                <h4 class="text-2xl font-black text-rose-600 mt-1">{{ $totalOcupados ?? $casilleros->where('estado', 'Ocupado')->count() }}</h4>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center font-bold text-lg">
                🔒
            </div>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-slate-100 shadow-card flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Mantenimiento</span>
                <h4 class="text-2xl font-black text-amber-600 mt-1">{{ $totalMantenimiento ?? $casilleros->where('estado', 'Mantenimiento')->count() }}</h4>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-lg">
                🛠️
            </div>
        </div>
    </div>

    <!-- Filtro de Visualización Rápida -->
    <div class="flex items-center justify-between flex-wrap gap-4 bg-white p-4 rounded-3xl border border-slate-100 shadow-card">
        <div class="flex items-center gap-2">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider mr-2">Filtrar vista:</span>
            <button onclick="filtrarLockers('todos')" id="btn-filtro-todos" class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-brand-600 text-white transition">Todos</button>
            <button onclick="filtrarLockers('Disponible')" id="btn-filtro-disponible" class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">Disponibles</button>
            <button onclick="filtrarLockers('Ocupado')" id="btn-filtro-ocupado" class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">Ocupados</button>
        </div>
        <p class="text-xs text-slate-400 font-medium">Haz clic en un casillero para gestionarlo</p>
    </div>

    <!-- Cuadrícula de Casilleros con Estilo Minimalista de Vanguardia -->
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-5" id="grid-lockers">
        @foreach($casilleros as $c)
            @php
                $isDisponible = $c->estado === 'Disponible';
                $isOcupado = $c->estado === 'Ocupado';
                $atletaUso = $c->usoActivo?->usuario;
            @endphp
            <div class="locker-card rounded-3xl p-5 border text-center transition-all duration-300 hover:shadow-floating transform hover:-translate-y-1 flex flex-col justify-between relative group"
                 data-estado="{{ $c->estado }}">
                
                <div>
                    <!-- Indicador Icono -->
                    <div class="w-12 h-12 mx-auto mb-3 rounded-2xl flex items-center justify-center text-xl transition-transform duration-300 group-hover:scale-110
                        {{ $isDisponible 
                            ? 'bg-emerald-50 text-emerald-600' 
                            : ($isOcupado 
                                ? 'bg-rose-50 text-rose-600' 
                                : 'bg-amber-50 text-amber-600') }}">
                        {{ $isDisponible ? '🔓' : ($isOcupado ? '🔒' : '🛠️') }}
                    </div>

                    <span class="text-[10px] font-extrabold uppercase tracking-widest block text-slate-400">
                        Casillero
                    </span>
                    <h3 class="text-2xl font-black mt-0.5 tracking-tight text-slate-900">
                        #{{ $c->numero }}
                    </h3>
                    
                    <div class="mt-2">
                        @if($isDisponible)
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Libre
                            </span>
                        @elseif($isOcupado)
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span> Ocupado
                            </span>
                            @if($atletaUso)
                                <div class="mt-2 p-2 bg-slate-50 rounded-xl border border-slate-100 text-left">
                                    <span class="block text-[9px] uppercase font-bold text-slate-400">Atleta:</span>
                                    <p class="text-xs font-bold text-slate-800 truncate">{{ $atletaUso->nombre }} {{ $atletaUso->apellido }}</p>
                                    <span class="block text-[10px] text-slate-400 mt-0.5">{{ \Carbon\Carbon::parse($c->usoActivo->fecha_hora_asignacion)->diffForHumans() }}</span>
                                </div>
                            @endif
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                En Revisión
                            </span>
                        @endif
                    </div>
                </div>

                <div class="mt-5 pt-3.5 border-t border-slate-100 space-y-1.5">
                    @if($isDisponible)
                        <button type="button" onclick="abrirModalAsignar('{{ $c->id_casillero }}', '{{ $c->numero }}')" class="w-full py-2 px-3 bg-brand-600 hover:bg-brand-500 text-white rounded-xl text-xs font-bold transition shadow-sm hover:shadow-glow">
                            Asignar
                        </button>
                    @elseif($isOcupado)
                        <form action="{{ route('casilleros.liberar', $c->id_casillero) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full py-2 px-3 bg-rose-600 hover:bg-rose-500 text-white rounded-xl text-xs font-bold transition shadow-sm">
                                Liberar
                            </button>
                        </form>
                    @else
                        <form action="{{ route('casilleros.update', $c->id_casillero) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="estado" value="Disponible">
                            <button type="submit" class="w-full py-2 px-3 bg-amber-600 hover:bg-amber-500 text-white rounded-xl text-xs font-bold transition shadow-sm">
                                Habilitar
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Modal Asignar Casillero a Atleta -->
<div id="modal-asignar-casillero" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-md flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-3xl shadow-floating max-w-md w-full p-8 border border-slate-100 relative">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="text-xl font-extrabold text-slate-900">Asignar Casillero <span id="modal-locker-num"></span></h3>
                <p class="text-xs text-slate-400 mt-0.5">Selecciona el atleta que ocupará el locker</p>
            </div>
            <button onclick="document.getElementById('modal-asignar-casillero').classList.add('hidden')" class="w-9 h-9 rounded-2xl bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center font-bold">✕</button>
        </div>

        <form id="form-asignar-locker" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Seleccionar Atleta:</label>
                <select name="id_usuario" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold bg-slate-50 focus:ring-2 focus:ring-brand-500/20 focus:outline-none">
                    <option value="">-- Elige un atleta registrado --</option>
                    @foreach($usuarios as $u)
                        <option value="{{ $u->id_usuario }}">{{ $u->nombre }} {{ $u->apellido }} (CI: {{ $u->ci_nit }})</option>
                    @endforeach
                </select>
            </div>

            <div class="pt-4 flex gap-3">
                <button type="button" onclick="document.getElementById('modal-asignar-casillero').classList.add('hidden')" class="flex-1 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition">
                    Cancelar
                </button>
                <button type="submit" class="flex-1 py-3 rounded-2xl bg-brand-600 hover:bg-brand-500 text-white font-extrabold text-xs shadow-glow transition">
                    Confirmar Asignación
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Crear Nuevo Casillero -->
<div id="modal-nuevo-casillero" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-md flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-3xl shadow-floating max-w-sm w-full p-8 border border-slate-100 relative">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="text-xl font-extrabold text-slate-900">Añadir Casillero</h3>
                <p class="text-xs text-slate-400 mt-0.5">Incrementa la capacidad de lockers</p>
            </div>
            <button onclick="document.getElementById('modal-nuevo-casillero').classList.add('hidden')" class="w-9 h-9 rounded-2xl bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center font-bold">✕</button>
        </div>

        <form action="{{ route('casilleros.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Número o Código:</label>
                <input type="text" name="numero" required placeholder="Ej: 13, 14, VIP-01" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold bg-slate-50 focus:ring-2 focus:ring-brand-500/20 focus:outline-none">
            </div>

            <div class="pt-4 flex gap-3">
                <button type="button" onclick="document.getElementById('modal-nuevo-casillero').classList.add('hidden')" class="flex-1 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition">
                    Cancelar
                </button>
                <button type="submit" class="flex-1 py-3 rounded-2xl bg-brand-600 hover:bg-brand-500 text-white font-extrabold text-xs shadow-glow transition">
                    Guardar Locker
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function abrirModalAsignar(id, numero) {
        document.getElementById('modal-locker-num').textContent = '#' + numero;
        const form = document.getElementById('form-asignar-locker');
        form.action = `/casilleros/${id}/asignar`;
        document.getElementById('modal-asignar-casillero').classList.remove('hidden');
    }

    function filtrarLockers(estado) {
        const cards = document.querySelectorAll('.locker-card');
        const bTodos = document.getElementById('btn-filtro-todos');
        const bDisp = document.getElementById('btn-filtro-disponible');
        const bOcup = document.getElementById('btn-filtro-ocupado');

        // Reset button classes
        [bTodos, bDisp, bOcup].forEach(b => {
            b.className = 'px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition';
        });

        if (estado === 'todos') {
            bTodos.className = 'px-3.5 py-1.5 rounded-xl text-xs font-bold bg-brand-600 text-white transition';
            cards.forEach(c => c.classList.remove('hidden'));
        } else if (estado === 'Disponible') {
            bDisp.className = 'px-3.5 py-1.5 rounded-xl text-xs font-bold bg-emerald-600 text-white transition';
            cards.forEach(c => {
                if (c.dataset.estado === 'Disponible') c.classList.remove('hidden');
                else c.classList.add('hidden');
            });
        } else if (estado === 'Ocupado') {
            bOcup.className = 'px-3.5 py-1.5 rounded-xl text-xs font-bold bg-rose-600 text-white transition';
            cards.forEach(c => {
                if (c.dataset.estado === 'Ocupado') c.classList.remove('hidden');
                else c.classList.add('hidden');
            });
        }
    }
</script>
@endsection
