@extends('app', ['title' => 'Gestión de Membresías'])

@section('content')
@php
    $heroStudio = file_exists(public_path('img/branding/studio_hero.jpg'))
        ? asset('img/branding/studio_hero.jpg')
        : asset('img/branding/login_hero.jpg');
@endphp

<div class="space-y-6 sm:space-y-8">
    <!-- Hero Editorial Morado -->
    <section class="relative overflow-hidden rounded-2xl bg-brand-800 text-white shadow-floating fm-fade-up">
        <img src="{{ $heroStudio }}" alt="Membresías FitManager" class="absolute inset-0 w-full h-full object-cover opacity-30 fm-hero-bg pointer-events-none">
        <div class="absolute inset-0 bg-gradient-to-r from-[#420093]/95 via-[#5B21B6]/85 to-[#420093]/75 pointer-events-none"></div>

        <div class="relative z-10 p-6 sm:p-8 pb-16 sm:pb-20 flex flex-col md:flex-row md:items-center justify-between gap-5">
            <div class="space-y-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 border border-white/25 text-[11px] font-bold uppercase tracking-wider">
                    <span class="w-1.5 h-1.5 rounded-full bg-accent"></span>
                    Suscripciones &amp; Vigencias
                </span>
                <h1 class="font-headline text-3xl sm:text-4xl font-bold tracking-tight">Gestión de Membresías</h1>
                <p class="text-xs sm:text-sm text-white/85 max-w-xl">
                    Control centralizado de altas, auto-expiración, renovaciones en 1 clic y habilitación de pases QR.
                </p>
            </div>

            <button type="button" onclick="document.getElementById('modal-nueva-membresia').classList.remove('hidden')"
                    class="fm-btn min-h-[48px] px-5 py-3 rounded-xl bg-accent hover:bg-[#fbbf24] text-on-accent font-bold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-amber-glow shrink-0">
                <span class="material-symbols-outlined text-[20px]">add</span>
                <span>Asignar Nueva Membresía</span>
            </button>
        </div>

        <svg class="absolute bottom-0 left-0 w-full h-8 text-studio-surface pointer-events-none" viewBox="0 0 1440 48" preserveAspectRatio="none">
            <path d="M0,12 Q720,48 1440,12 L1440,48 L0,48 Z" fill="currentColor"></path>
        </svg>
    </section>

    @if(session('success'))
        <div class="p-4 bg-success-container border border-success/30 text-on-success-container rounded-xl font-semibold flex items-center gap-3 text-xs sm:text-sm">
            <span class="material-symbols-outlined text-[20px] text-success">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 bg-studio-error-container border border-studio-error/30 text-[#410002] rounded-xl font-semibold flex items-center gap-3 text-xs sm:text-sm">
            <span class="material-symbols-outlined text-[20px] text-studio-error">error</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Métricas Flotantes -->
    <section class="relative z-10 -mt-12 sm:-mt-14 px-1 sm:px-3">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 fm-stagger">
            <div class="rounded-2xl bg-gradient-to-br from-[#5B21B6] to-[#420093] text-white p-5 flex items-center justify-between shadow-glow">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-white/80">Membresías Vigentes</span>
                    <h3 class="font-headline text-3xl font-bold mt-1 tabular-nums">{{ $totalVigentes ?? 0 }}</h3>
                    <p class="text-xs text-white/80 mt-0.5">Con pase QR habilitado</p>
                </div>
                <span class="w-12 h-12 rounded-xl bg-white/15 flex items-center justify-center">
                    <span class="material-symbols-outlined text-[24px] text-accent">verified</span>
                </span>
            </div>

            <div class="fm-card rounded-2xl p-5 flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-studio-muted">Vencidas</span>
                    <h3 class="font-headline text-3xl font-bold text-warning mt-1 tabular-nums">{{ $totalVencidas ?? 0 }}</h3>
                    <p class="text-xs text-studio-muted mt-0.5">Pendientes de renovación</p>
                </div>
                <span class="w-12 h-12 rounded-xl bg-warning-container text-warning flex items-center justify-center">
                    <span class="material-symbols-outlined text-[24px]">hourglass_empty</span>
                </span>
            </div>

            <div class="fm-card rounded-2xl p-5 flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-studio-muted">Canceladas / Reemplazadas</span>
                    <h3 class="font-headline text-3xl font-bold text-studio-muted mt-1 tabular-nums">{{ $totalCanceladas ?? 0 }}</h3>
                    <p class="text-xs text-studio-muted mt-0.5">Histórico inactivo</p>
                </div>
                <span class="w-12 h-12 rounded-xl bg-studio-surface-low text-studio-muted flex items-center justify-center">
                    <span class="material-symbols-outlined text-[24px]">cancel</span>
                </span>
            </div>
        </div>
    </section>

    <!-- Filtros -->
    <div class="bg-white rounded-2xl p-4 sm:p-5 border border-studio-outline/80 shadow-card">
        <form method="GET" action="{{ route('membresias.index') }}" class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center justify-between">
            <div class="relative flex-1 max-w-md">
                <span class="material-symbols-outlined text-[18px] text-studio-muted absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
                <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar por atleta, CI o email..."
                       class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-studio-outline bg-studio-surface-low focus:bg-white focus:border-brand-600 text-sm">
            </div>

            <div class="flex items-center gap-2">
                <select name="estado" onchange="this.form.submit()" class="px-3.5 py-2.5 rounded-xl border border-studio-outline bg-studio-surface-low text-xs font-bold text-studio-ink">
                    <option value="">Todos los Estados</option>
                    <option value="Vigente" {{ request('estado') === 'Vigente' ? 'selected' : '' }}>Vigentes</option>
                    <option value="Vencida" {{ request('estado') === 'Vencida' ? 'selected' : '' }}>Vencidas</option>
                    <option value="Cancelada" {{ request('estado') === 'Cancelada' ? 'selected' : '' }}>Canceladas</option>
                </select>
                <button type="submit" class="fm-btn px-5 py-2.5 rounded-xl bg-brand-600 text-white text-xs font-bold shadow-glow">
                    Filtrar
                </button>
            </div>
        </form>
    </div>

    <!-- Tabla Membresías -->
    <div class="bg-white rounded-2xl border border-studio-outline/80 shadow-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-studio-surface-low border-b border-studio-outline/60">
                    <tr class="text-[11px] font-bold uppercase tracking-wider text-studio-muted">
                        <th class="py-3.5 px-6">ID</th>
                        <th class="py-3.5 px-4">Cliente / Atleta</th>
                        <th class="py-3.5 px-4">Plan</th>
                        <th class="py-3.5 px-4">Vigencia</th>
                        <th class="py-3.5 px-4 text-center">Estado</th>
                        <th class="py-3.5 px-6 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-studio-outline/50 text-sm">
                    @forelse($membresias as $m)
                        @php $diasRest = $m->diasRestantes(); @endphp
                        <tr class="hover:bg-studio-surface-low/60 transition-colors">
                            <td class="py-3.5 px-6 font-mono text-xs font-semibold text-studio-muted">#{{ str_pad((string) $m->id_membresia, 4, '0', STR_PAD_LEFT) }}</td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-studio-secondary-container text-brand-800 font-bold flex items-center justify-center text-xs shrink-0">
                                        {{ strtoupper(substr($m->usuario->nombre ?? 'A', 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-studio-ink text-sm">{{ $m->usuario->nombre ?? 'N/A' }} {{ $m->usuario->apellido ?? '' }}</p>
                                        <p class="font-mono text-[11px] text-studio-muted">CI: {{ $m->usuario->ci_nit ?? 'S/N' }} • {{ $m->usuario->email ?? '' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-studio-ink text-xs block">{{ $m->plan->nombre_plan ?? 'Plan' }}</span>
                                <span class="font-mono text-[11px] font-semibold text-success">${{ number_format($m->plan->precio ?? 0, 2) }} • {{ $m->plan->duracion_dias ?? 30 }}d</span>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-xs">
                                <span class="text-studio-muted block">{{ $m->fecha_inicio?->format('Y-m-d') }} → <strong class="text-studio-ink">{{ $m->fecha_fin?->format('Y-m-d') }}</strong></span>
                                @if($m->estado_membresia === 'Vigente')
                                    <span class="text-[10px] font-bold {{ $diasRest <= 7 ? 'text-warning' : 'text-brand-700' }}">{{ $diasRest }} días restantes</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if($m->estado_membresia === 'Vigente')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-success-container text-on-success-container">
                                        <span class="w-1.5 h-1.5 rounded-full bg-success"></span> Activa
                                    </span>
                                @elseif($m->estado_membresia === 'Vencida')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-warning-container text-on-warning-container">
                                        <span class="w-1.5 h-1.5 rounded-full bg-warning"></span> Vencida
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-studio-surface-high text-studio-muted">
                                        Cancelada
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-6 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <form action="{{ route('membresias.renovar', $m->id_membresia) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="metodo_pago" value="Efectivo">
                                        <button type="submit" title="Renovar inmediatamente +{{ $m->plan->duracion_dias ?? 30 }} días y registrar pago"
                                                class="px-2.5 py-1.5 rounded-lg bg-success-container hover:bg-success text-on-success-container hover:text-white text-xs font-bold transition">
                                            +Renovar
                                        </button>
                                    </form>

                                    <button type="button"
                                            onclick="abrirModalEditarMembresia('{{ $m->id_membresia }}', '{{ addslashes($m->usuario->nombre ?? '') }}', '{{ $m->estado_membresia }}', '{{ $m->fecha_inicio?->format('Y-m-d') }}', '{{ $m->fecha_fin?->format('Y-m-d') }}')"
                                            class="px-2.5 py-1.5 rounded-lg bg-studio-surface-low hover:bg-studio-secondary-container text-brand-800 text-xs font-bold transition">
                                        Gestionar
                                    </button>

                                    <form action="{{ route('membresias.destroy', $m->id_membresia) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar esta membresía?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg bg-studio-surface-low hover:bg-studio-error-container text-studio-muted hover:text-studio-error transition" title="Eliminar">
                                            <span class="material-symbols-outlined text-[18px]">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-studio-muted text-xs">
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
<div id="modal-nueva-membresia" class="hidden fixed inset-0 bg-studio-ink/60 backdrop-blur-sm flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-2xl shadow-floating max-w-lg w-full p-6 sm:p-7 border border-studio-outline/70 relative">
        <div class="flex justify-between items-center mb-5">
            <div>
                <h3 class="font-headline text-xl font-bold text-studio-ink">Asignar Membresía</h3>
                <p class="text-xs text-studio-muted mt-0.5">Activa una suscripción comercial para un atleta</p>
            </div>
            <button type="button" onclick="document.getElementById('modal-nueva-membresia').classList.add('hidden')" class="w-9 h-9 rounded-xl bg-studio-surface-low text-studio-muted flex items-center justify-center">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <form action="{{ route('membresias.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-studio-ink mb-1">Seleccionar Atleta:</label>
                <select name="id_usuario" required class="w-full px-3.5 py-2.5 rounded-xl border border-studio-outline text-xs font-semibold bg-studio-surface">
                    <option value="">-- Selecciona el cliente --</option>
                    @foreach($usuarios as $u)
                        <option value="{{ $u->id_usuario }}">{{ $u->nombre }} {{ $u->apellido }} ({{ $u->email }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-studio-ink mb-1">Plan Comercial:</label>
                <select name="id_plan" required class="w-full px-3.5 py-2.5 rounded-xl border border-studio-outline text-xs font-semibold bg-studio-surface">
                    @foreach($planes as $p)
                        <option value="{{ $p->id_plan }}">{{ $p->nombre_plan }} — ${{ number_format($p->precio, 2) }} ({{ $p->duracion_dias }} días)</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-studio-ink mb-1">Fecha de Inicio:</label>
                <input type="date" name="fecha_inicio" value="{{ date('Y-m-d') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-studio-outline text-xs font-mono font-semibold bg-studio-surface">
            </div>

            <div class="pt-3 border-t border-studio-outline/50 space-y-2">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="registrar_pago" value="1" checked class="w-4 h-4 rounded text-brand-600 focus:ring-brand-500">
                    <span class="text-xs font-bold text-studio-ink">Registrar cobro de caja inmediatamente</span>
                </label>
                <select name="metodo_pago" class="w-full px-3.5 py-2 rounded-xl border border-studio-outline text-xs font-medium bg-studio-surface">
                    <option value="Efectivo">Efectivo</option>
                    <option value="QR">QR</option>
                    <option value="Transferencia">Transferencia</option>
                </select>
            </div>

            <div class="pt-3 flex gap-3">
                <button type="button" onclick="document.getElementById('modal-nueva-membresia').classList.add('hidden')" class="flex-1 py-3 rounded-xl bg-studio-surface-low text-studio-ink font-bold text-xs">Cancelar</button>
                <button type="submit" class="fm-btn flex-1 py-3 rounded-xl bg-brand-600 hover:bg-brand-800 text-white font-bold text-xs shadow-glow">Crear Membresía</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Gestionar Membresía -->
<div id="modal-editar-membresia" class="hidden fixed inset-0 bg-studio-ink/60 backdrop-blur-sm flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-2xl shadow-floating max-w-md w-full p-6 sm:p-7 border border-studio-outline/70 relative">
        <div class="flex justify-between items-center mb-5">
            <div>
                <h3 class="font-headline text-xl font-bold text-studio-ink">Gestionar Membresía</h3>
                <p id="edit-atleta-nombre" class="text-xs text-brand-700 font-bold mt-0.5"></p>
            </div>
            <button type="button" onclick="document.getElementById('modal-editar-membresia').classList.add('hidden')" class="w-9 h-9 rounded-xl bg-studio-surface-low text-studio-muted flex items-center justify-center">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <form id="form-editar-membresia" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold text-studio-ink mb-1">Estado:</label>
                <select name="estado_membresia" id="edit-estado" required class="w-full px-3.5 py-2.5 rounded-xl border border-studio-outline text-xs font-semibold bg-studio-surface">
                    <option value="Vigente">Vigente (Activa)</option>
                    <option value="Vencida">Vencida</option>
                    <option value="Cancelada">Cancelada</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-studio-ink mb-1">Inicio:</label>
                    <input type="date" name="fecha_inicio" id="edit-inicio" class="w-full px-3 py-2 rounded-xl border border-studio-outline text-xs font-mono bg-studio-surface">
                </div>
                <div>
                    <label class="block text-xs font-bold text-studio-ink mb-1">Vencimiento:</label>
                    <input type="date" name="fecha_fin" id="edit-fin" class="w-full px-3 py-2 rounded-xl border border-studio-outline text-xs font-mono bg-studio-surface">
                </div>
            </div>

            <div>
                <span class="block text-[10px] font-bold uppercase tracking-wider text-studio-muted mb-1.5">Extensión Rápida:</span>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" onclick="sumarDiasFin(30)" class="py-2 rounded-lg bg-studio-surface-low hover:bg-studio-secondary-container text-brand-800 text-xs font-bold transition">+30 Días</button>
                    <button type="button" onclick="sumarDiasFin(90)" class="py-2 rounded-lg bg-studio-surface-low hover:bg-studio-secondary-container text-brand-800 text-xs font-bold transition">+90 Días</button>
                    <button type="button" onclick="sumarDiasFin(365)" class="py-2 rounded-lg bg-studio-surface-low hover:bg-studio-secondary-container text-brand-800 text-xs font-bold transition">+1 Año</button>
                </div>
            </div>

            <div class="pt-3 flex gap-3">
                <button type="button" onclick="document.getElementById('modal-editar-membresia').classList.add('hidden')" class="flex-1 py-3 rounded-xl bg-studio-surface-low text-studio-ink font-bold text-xs">Cancelar</button>
                <button type="submit" class="fm-btn flex-1 py-3 rounded-xl bg-brand-600 hover:bg-brand-800 text-white font-bold text-xs shadow-glow">Actualizar</button>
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
        document.getElementById('form-editar-membresia').action = `/membresias/${id}`;
        document.getElementById('modal-editar-membresia').classList.remove('hidden');
    }

    function sumarDiasFin(dias) {
        const finInput = document.getElementById('edit-fin');
        let fechaBase = finInput.value ? new Date(finInput.value) : new Date();
        if (fechaBase < new Date()) fechaBase = new Date();
        fechaBase.setDate(fechaBase.getDate() + dias);
        const yyyy = fechaBase.getFullYear();
        const mm = String(fechaBase.getMonth() + 1).padStart(2, '0');
        const dd = String(fechaBase.getDate()).padStart(2, '0');
        finInput.value = `${yyyy}-${mm}-${dd}`;
        document.getElementById('edit-estado').value = 'Vigente';
    }
</script>
@endsection
