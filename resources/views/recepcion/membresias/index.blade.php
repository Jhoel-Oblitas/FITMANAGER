@extends('app', ['title' => 'Gestión de Membresías'])

@section('content')
<div class="space-y-8">
    
    <!-- Header Banner con estilo moderno púrpura -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-brand-900 via-brand-700 to-indigo-600 p-8 md:p-10 text-white shadow-floating">
        <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-fuchsia-500/20 blur-3xl pointer-events-none"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-brand-100 text-xs font-semibold">
                    <span>💳</span> Suscripciones & Planes
                </div>
                <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-white">
                    Gestión de Membresías
                </h1>
                <p class="text-brand-100 text-sm max-w-xl leading-relaxed">
                    Control centralizado de altas, estados de vigencia, asignación de planes y renovaciones de tus atletas.
                </p>
            </div>
            
            <button onclick="document.getElementById('modal-nueva-membresia').classList.remove('hidden')" class="px-6 py-3.5 rounded-2xl bg-white text-brand-800 font-bold text-xs hover:bg-brand-50 transition shadow-lg shadow-black/10 flex items-center gap-2 transform hover:-translate-y-0.5 duration-200 shrink-0">
                <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                Asignar Nueva Membresía
            </button>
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

    <!-- Métricas Resumen -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-card flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Membresías Vigentes</span>
                <h3 class="text-3xl font-black text-emerald-600 mt-1">{{ $totalVigentes ?? 0 }}</h3>
                <p class="text-xs text-slate-400 mt-1">Con acceso activo al club</p>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl font-bold">
                ✓
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-card flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Membresías Vencidas</span>
                <h3 class="text-3xl font-black text-amber-600 mt-1">{{ $totalVencidas ?? 0 }}</h3>
                <p class="text-xs text-slate-400 mt-1">Requieren reactivación</p>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl font-bold">
                ⏳
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-card flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Canceladas</span>
                <h3 class="text-3xl font-black text-slate-400 mt-1">{{ $totalCanceladas ?? 0 }}</h3>
                <p class="text-xs text-slate-400 mt-1">Bajas de suscripción</p>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-500 flex items-center justify-center text-2xl font-bold">
                ✕
            </div>
        </div>
    </div>

    <!-- Barra de Búsqueda y Filtros Rápidos -->
    <div class="bg-white rounded-3xl p-6 shadow-card border border-slate-100">
        <form method="GET" action="{{ route('membresias.index') }}" class="flex flex-col md:flex-row gap-4 items-center justify-between">
            <div class="relative w-full md:w-96">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </span>
                <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar por atleta, CI o email..." 
                       class="w-full pl-10 pr-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-sm font-medium text-slate-800">
            </div>

            <div class="flex items-center gap-2 w-full md:w-auto">
                <select name="estado" onchange="this.form.submit()" class="px-4 py-2.5 rounded-2xl border border-slate-200 bg-slate-50/70 text-xs font-bold text-slate-700">
                    <option value="">Todos los Estados</option>
                    <option value="Vigente" {{ request('estado') === 'Vigente' ? 'selected' : '' }}>Vigentes</option>
                    <option value="Vencida" {{ request('estado') === 'Vencida' ? 'selected' : '' }}>Vencidas</option>
                    <option value="Cancelada" {{ request('estado') === 'Cancelada' ? 'selected' : '' }}>Canceladas</option>
                </select>
                <button type="submit" class="px-5 py-2.5 rounded-2xl bg-brand-600 text-white text-xs font-bold shadow-glow hover:bg-brand-500 transition">
                    Filtrar
                </button>
            </div>
        </form>
    </div>

    <!-- Tabla de Membresías Estilo Moderno -->
    <div class="bg-white rounded-3xl shadow-card border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 text-slate-400 text-xs font-bold uppercase tracking-wider border-b border-slate-100">
                        <th class="py-4 px-8">ID</th>
                        <th class="py-4 px-6">Cliente / Atleta</th>
                        <th class="py-4 px-6">Plan Contratado</th>
                        <th class="py-4 px-6">Fecha Inicio</th>
                        <th class="py-4 px-6">Fecha Vencimiento</th>
                        <th class="py-4 px-6 text-center">Estado</th>
                        <th class="py-4 px-8 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($membresias as $m)
                        <tr class="hover:bg-brand-50/30 transition-colors">
                            <td class="py-4 px-8 font-mono text-xs font-semibold text-slate-400">#{{ str_pad($m->id_membresia, 4, '0', STR_PAD_LEFT) }}</td>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-brand-500 to-indigo-500 text-white font-bold flex items-center justify-center text-xs shadow-sm">
                                        {{ strtoupper(substr($m->usuario->nombre ?? 'A', 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-900">{{ $m->usuario->nombre ?? 'N/A' }} {{ $m->usuario->apellido ?? '' }}</p>
                                        <span class="block text-xs font-medium text-slate-400">{{ $m->usuario->email ?? '' }} • CI: {{ $m->usuario->ci_nit ?? 'S/N' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-bold text-slate-800 text-xs block">{{ $m->plan->nombre_plan ?? 'Plan Personalizado' }}</span>
                                <span class="inline-block text-[11px] font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md mt-0.5">${{ number_format($m->plan->precio ?? 0, 2) }}</span>
                            </td>
                            <td class="py-4 px-6 text-slate-600 font-medium text-xs">{{ $m->fecha_inicio }}</td>
                            <td class="py-4 px-6 text-slate-800 font-bold text-xs">{{ $m->fecha_fin }}</td>
                            <td class="py-4 px-6 text-center">
                                @if($m->estado_membresia === 'Vigente')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Activa
                                    </span>
                                @elseif($m->estado_membresia === 'Vencida')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Vencida
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Cancelada
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-8 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <!-- Botón Editar / Renovar -->
                                    <button type="button" onclick="abrirModalEditarMembresia('{{ $m->id_membresia }}', '{{ $m->usuario->nombre ?? '' }}', '{{ $m->estado_membresia }}', '{{ $m->fecha_inicio }}', '{{ $m->fecha_fin }}')" 
                                            class="px-2.5 py-1.5 rounded-xl bg-slate-100 hover:bg-brand-50 hover:text-brand-700 text-slate-600 text-xs font-bold transition">
                                        Gestionar
                                    </button>
                                    
                                    <form action="{{ route('membresias.destroy', $m->id_membresia) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar esta membresía?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-400 hover:text-rose-600 transition" title="Eliminar">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                No se encontraron membresías con los criterios seleccionados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Asignar Nueva Membresía -->
<div id="modal-nueva-membresia" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-md flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-3xl shadow-floating max-w-lg w-full p-8 border border-slate-100 relative">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="text-xl font-extrabold text-slate-900">Asignar Membresía</h3>
                <p class="text-xs text-slate-400 mt-0.5">Activa una suscripción comercial para un atleta</p>
            </div>
            <button onclick="document.getElementById('modal-nueva-membresia').classList.add('hidden')" class="w-9 h-9 rounded-2xl bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center font-bold">✕</button>
        </div>

        <form action="{{ route('membresias.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Seleccionar Atleta:</label>
                <select name="id_usuario" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold bg-slate-50 focus:ring-2 focus:ring-brand-500/20 focus:outline-none">
                    <option value="">-- Selecciona el cliente --</option>
                    @foreach($usuarios as $u)
                        <option value="{{ $u->id_usuario }}">{{ $u->nombre }} {{ $u->apellido }} ({{ $u->email }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Plan Comercial:</label>
                <select name="id_plan" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold bg-slate-50 focus:ring-2 focus:ring-brand-500/20 focus:outline-none">
                    @foreach($planes as $p)
                        <option value="{{ $p->id_plan }}">{{ $p->nombre_plan }} — ${{ number_format($p->precio, 2) }} ({{ $p->duracion_dias }} días)</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Fecha de Inicio:</label>
                <input type="date" name="fecha_inicio" value="{{ date('Y-m-d') }}" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold bg-slate-50 focus:ring-2 focus:ring-brand-500/20 focus:outline-none">
            </div>

            <div class="pt-3 border-t border-slate-100">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="registrar_pago" value="1" checked class="w-4 h-4 rounded text-brand-600 focus:ring-brand-500">
                    <span class="text-xs font-bold text-slate-800">Registrar cobro de caja inmediatamente</span>
                </label>
                
                <div class="mt-2 pl-6">
                    <select name="metodo_pago" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-medium bg-slate-50">
                        <option value="Efectivo">Cobro en Efectivo</option>
                        <option value="QR">Cobro por QR Móvil</option>
                        <option value="Transferencia">Transferencia Bancaria</option>
                    </select>
                </div>
            </div>

            <div class="pt-4 flex gap-3">
                <button type="button" onclick="document.getElementById('modal-nueva-membresia').classList.add('hidden')" class="flex-1 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition">
                    Cancelar
                </button>
                <button type="submit" class="flex-1 py-3 rounded-2xl bg-brand-600 hover:bg-brand-500 text-white font-extrabold text-xs shadow-glow transition">
                    Crear Membresía
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Gestionar / Renovar Membresía -->
<div id="modal-editar-membresia" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-md flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-3xl shadow-floating max-w-md w-full p-8 border border-slate-100 relative">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="text-xl font-extrabold text-slate-900">Gestionar Membresía</h3>
                <p id="edit-atleta-nombre" class="text-xs text-brand-600 font-bold mt-0.5"></p>
            </div>
            <button onclick="document.getElementById('modal-editar-membresia').classList.add('hidden')" class="w-9 h-9 rounded-2xl bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center font-bold">✕</button>
        </div>

        <form id="form-editar-membresia" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Estado de la Membresía:</label>
                <select name="estado_membresia" id="edit-estado" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold bg-slate-50 focus:ring-2 focus:ring-brand-500/20 focus:outline-none">
                    <option value="Vigente">Vigente (Activa)</option>
                    <option value="Vencida">Vencida</option>
                    <option value="Cancelada">Cancelada</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Fecha Inicio:</label>
                    <input type="date" name="fecha_inicio" id="edit-inicio" class="w-full px-3 py-2 rounded-2xl border border-slate-200 text-xs font-medium bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Fecha Vencimiento:</label>
                    <input type="date" name="fecha_fin" id="edit-fin" class="w-full px-3 py-2 rounded-2xl border border-slate-200 text-xs font-medium bg-slate-50">
                </div>
            </div>

            <!-- Botones de Renovación Rápida -->
            <div class="pt-2">
                <span class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Renovación Rápida:</span>
                <div class="flex gap-2">
                    <button type="button" onclick="sumarDiasFin(30)" class="flex-1 py-2 rounded-xl bg-slate-100 hover:bg-brand-50 hover:text-brand-700 text-xs font-bold text-slate-600 transition">
                        +30 Días
                    </button>
                    <button type="button" onclick="sumarDiasFin(90)" class="flex-1 py-2 rounded-xl bg-slate-100 hover:bg-brand-50 hover:text-brand-700 text-xs font-bold text-slate-600 transition">
                        +90 Días
                    </button>
                    <button type="button" onclick="sumarDiasFin(365)" class="flex-1 py-2 rounded-xl bg-slate-100 hover:bg-brand-50 hover:text-brand-700 text-xs font-bold text-slate-600 transition">
                        +1 Año
                    </button>
                </div>
            </div>

            <div class="pt-4 flex gap-3">
                <button type="button" onclick="document.getElementById('modal-editar-membresia').classList.add('hidden')" class="flex-1 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition">
                    Cancelar
                </button>
                <button type="submit" class="flex-1 py-3 rounded-2xl bg-brand-600 hover:bg-brand-500 text-white font-extrabold text-xs shadow-glow transition">
                    Actualizar
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function abrirModalEditarMembresia(id, atleta, estado, inicio, fin) {
        document.getElementById('edit-atleta-nombre').textContent = 'Atleta: ' + atleta;
        document.getElementById('edit-estado').value = estado;
        document.getElementById('edit-inicio').value = inicio;
        document.getElementById('edit-fin').value = fin;

        const form = document.getElementById('form-editar-membresia');
        form.action = `/membresias/${id}`;

        document.getElementById('modal-editar-membresia').classList.remove('hidden');
    }

    function sumarDiasFin(dias) {
        const finInput = document.getElementById('edit-fin');
        let fechaBase = finInput.value ? new Date(finInput.value) : new Date();
        
        // Si la fecha ya pasó, renovamos desde hoy
        if (fechaBase < new Date()) {
            fechaBase = new Date();
        }

        fechaBase.setDate(fechaBase.getDate() + dias);
        const yyyy = fechaBase.getFullYear();
        const mm = String(fechaBase.getMonth() + 1).padStart(2, '0');
        const dd = String(fechaBase.getDate()).padStart(2, '0');

        finInput.value = `${yyyy}-${mm}-${dd}`;
        document.getElementById('edit-estado').value = 'Vigente';
    }
</script>
@endsection
