@extends('app', ['title' => 'Gestión de Planes & Tarifas'])

@section('content')
<div class="space-y-8">
    
    <!-- Hero Banner Planes -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-brand-900 via-brand-700 to-indigo-600 p-8 md:p-10 text-white shadow-floating">
        <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-fuchsia-500/20 blur-3xl pointer-events-none"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-brand-100 text-xs font-semibold">
                    <span>💎</span> Tarifas Comerciales
                </div>
                <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-white">
                    Planes de Membresía & Precios
                </h1>
                <p class="text-brand-100 text-sm max-w-xl leading-relaxed">
                    Crea y administra los paquetes de suscripción del gimnasio, duración en días, costos y estado de comercialización.
                </p>
            </div>
            
            <button onclick="document.getElementById('modal-nuevo-plan').classList.remove('hidden')" class="px-6 py-3.5 rounded-2xl bg-white text-brand-800 font-bold text-xs hover:bg-brand-50 transition shadow-lg shadow-black/10 flex items-center gap-2 transform hover:-translate-y-0.5 duration-200 shrink-0">
                <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                Crear Nuevo Plan
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200/60 text-emerald-800 rounded-2xl font-semibold flex items-center gap-3 shadow-sm text-sm">
            <span class="w-7 h-7 rounded-xl bg-emerald-500 text-white flex items-center justify-center font-bold text-xs">✓</span>
            {{ session('success') }}
        </div>
    @endif

    <!-- Catálogo de Planes en Tarjetas estilo SaaS Premium -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($planes as $p)
            @php
                $isActivo = $p->estado === 'Activo';
            @endphp
            <div class="bg-white rounded-3xl border border-slate-100 shadow-card hover:shadow-floating transition-all duration-300 p-8 flex flex-col justify-between relative group hover:border-brand-200">
                <div>
                    <div class="flex justify-between items-start mb-4">
                        <span class="w-12 h-12 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center text-2xl font-bold shadow-sm">
                            🏷️
                        </span>
                        @if($isActivo)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Activo
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-500">
                                Inactivo
                            </span>
                        @endif
                    </div>

                    <h3 class="text-xl font-black text-slate-900 group-hover:text-brand-700 transition">
                        {{ $p->nombre_plan }}
                    </h3>
                    <p class="text-xs text-slate-400 mt-1">Vigencia por {{ $p->duracion_dias }} días naturales</p>

                    <div class="my-6">
                        <span class="text-4xl font-black text-slate-900">${{ number_format($p->precio, 2) }}</span>
                        <span class="text-xs text-slate-400 font-medium">/ suscripción</span>
                    </div>

                    <div class="space-y-2.5 pt-4 border-t border-slate-100 text-xs text-slate-600">
                        <div class="flex items-center gap-2">
                            <span class="text-emerald-500 font-bold">✓</span>
                            <span>Acceso con Pase QR temporal</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-emerald-500 font-bold">✓</span>
                            <span>Asignación de casilleros inteligentes</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-brand-500 font-bold">★</span>
                            <span class="font-bold text-slate-800">{{ $p->membresias_count ?? 0 }} atletas suscritos</span>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-4 border-t border-slate-100 flex items-center gap-2">
                    <button type="button" 
                            onclick="abrirModalEditarPlan('{{ $p->id_plan }}', '{{ $p->nombre_plan }}', '{{ $p->duracion_dias }}', '{{ $p->precio }}', '{{ $p->estado }}')"
                            class="w-1/2 py-2.5 rounded-xl bg-slate-100 hover:bg-brand-50 hover:text-brand-700 font-bold text-xs text-slate-700 transition">
                        Editar
                    </button>
                    <form action="{{ route('planes.destroy', $p->id_plan) }}" method="POST" class="w-1/2" onsubmit="return confirm('¿Seguro de deshabilitar o eliminar este plan?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full py-2.5 rounded-xl border border-slate-200 hover:bg-rose-50 hover:text-rose-600 hover:border-rose-200 text-slate-600 font-bold text-xs transition">
                            Deshabilitar
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 text-center bg-white rounded-3xl border border-slate-100 shadow-card">
                <span class="text-4xl block mb-2">💎</span>
                <h3 class="text-lg font-bold text-slate-800">No hay planes registrados</h3>
                <p class="text-xs text-slate-400 mt-1">Crea tu primer paquete de membresía.</p>
            </div>
        @endforelse
    </div>
</div>

<!-- Modal Nuevo Plan -->
<div id="modal-nuevo-plan" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-md flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-3xl shadow-floating max-w-lg w-full p-8 border border-slate-100 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-brand-600 to-indigo-600"></div>

        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="text-xl font-extrabold text-slate-900">Crear Plan Comercial</h3>
                <p class="text-xs text-slate-400 mt-0.5">Define precio, días de vigencia y nombre público</p>
            </div>
            <button onclick="document.getElementById('modal-nuevo-plan').classList.add('hidden')" class="w-9 h-9 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center font-bold text-sm transition">✕</button>
        </div>

        <form action="{{ route('planes.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nombre del Plan</label>
                <input type="text" name="nombre_plan" placeholder="Ej. Plan Semestral Gold" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-sm font-semibold">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Duración (Días)</label>
                    <input type="number" name="duracion_dias" value="30" min="1" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-sm font-bold">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Precio ($)</label>
                    <input type="number" step="0.5" name="precio" value="40.00" min="0" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-sm font-black text-brand-900">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Estado</label>
                <select name="estado" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-sm font-medium">
                    <option value="Activo">Activo (Disponible en registro y venta)</option>
                    <option value="Inactivo">Inactivo (Ocultar temporalmente)</option>
                </select>
            </div>

            <div class="flex gap-3 pt-3">
                <button type="button" onclick="document.getElementById('modal-nuevo-plan').classList.add('hidden')" class="w-1/2 py-3.5 rounded-2xl border border-slate-200 font-bold text-xs text-slate-600 hover:bg-slate-50 transition">
                    Cancelar
                </button>
                <button type="submit" class="w-1/2 py-3.5 rounded-2xl bg-brand-600 hover:bg-brand-500 text-white font-bold text-xs shadow-glow transition transform hover:-translate-y-0.5 duration-200">
                    Guardar Plan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Editar Plan -->
<div id="modal-editar-plan" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-md flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-3xl shadow-floating max-w-lg w-full p-8 border border-slate-100 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-brand-600 to-indigo-600"></div>

        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="text-xl font-extrabold text-slate-900">Modificar Plan Comercial</h3>
                <p class="text-xs text-slate-400 mt-0.5">Actualiza tarifas y condiciones</p>
            </div>
            <button onclick="document.getElementById('modal-editar-plan').classList.add('hidden')" class="w-9 h-9 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center font-bold text-sm transition">✕</button>
        </div>

        <form id="form-editar-plan" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nombre del Plan</label>
                <input type="text" name="nombre_plan" id="edit-plan-nombre" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-sm font-semibold">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Duración (Días)</label>
                    <input type="number" name="duracion_dias" id="edit-plan-dias" min="1" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-sm font-bold">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Precio ($)</label>
                    <input type="number" step="0.5" name="precio" id="edit-plan-precio" min="0" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-sm font-black text-brand-900">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Estado</label>
                <select name="estado" id="edit-plan-estado" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-sm font-medium">
                    <option value="Activo">Activo (Disponible en registro y venta)</option>
                    <option value="Inactivo">Inactivo (Ocultar temporalmente)</option>
                </select>
            </div>

            <div class="flex gap-3 pt-3">
                <button type="button" onclick="document.getElementById('modal-editar-plan').classList.add('hidden')" class="w-1/2 py-3.5 rounded-2xl border border-slate-200 font-bold text-xs text-slate-600 hover:bg-slate-50 transition">
                    Cancelar
                </button>
                <button type="submit" class="w-1/2 py-3.5 rounded-2xl bg-brand-600 hover:bg-brand-500 text-white font-bold text-xs shadow-glow transition transform hover:-translate-y-0.5 duration-200">
                    Actualizar Plan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function abrirModalEditarPlan(id, nombre, dias, precio, estado) {
        document.getElementById('edit-plan-nombre').value = nombre;
        document.getElementById('edit-plan-dias').value = dias;
        document.getElementById('edit-plan-precio').value = precio;
        document.getElementById('edit-plan-estado').value = estado;

        const form = document.getElementById('form-editar-plan');
        form.action = `/planes/${id}`;

        document.getElementById('modal-editar-plan').classList.remove('hidden');
    }
</script>
@endsection
