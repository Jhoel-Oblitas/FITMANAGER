@extends('app', ['title' => 'Planes & Tarifas'])

@section('content')
@php
    $heroStudio = file_exists(public_path('img/branding/studio_hero.jpg'))
        ? asset('img/branding/studio_hero.jpg')
        : asset('img/branding/login_hero.jpg');

    $resolverImgPlan = function (?string $nombre): string {
        $n = strtolower((string) $nombre);
        if ((str_contains($n, 'black') || str_contains($n, 'anual') || str_contains($n, 'elite')) && file_exists(public_path('img/planes/black.jpg'))) {
            return asset('img/planes/black.jpg');
        }
        if ((str_contains($n, 'pro') || str_contains($n, 'trimestral')) && file_exists(public_path('img/planes/pro.jpg'))) {
            return asset('img/planes/pro.jpg');
        }
        if (file_exists(public_path('img/planes/vip.jpg'))) {
            return asset('img/planes/vip.jpg');
        }

        return asset('img/branding/studio_hero.jpg');
    };
@endphp

<div class="space-y-6 sm:space-y-8">
    <!-- Hero Editorial Morado -->
    <section class="relative overflow-hidden rounded-2xl bg-brand-800 text-white shadow-floating fm-fade-up">
        <img src="{{ $heroStudio }}" alt="Planes y Tarifas FitManager" class="absolute inset-0 w-full h-full object-cover opacity-30 fm-hero-bg pointer-events-none">
        <div class="absolute inset-0 bg-gradient-to-r from-[#420093]/95 via-[#5B21B6]/85 to-[#420093]/75 pointer-events-none"></div>

        <div class="relative z-10 p-6 sm:p-8 pb-16 sm:pb-20 flex flex-col md:flex-row md:items-center justify-between gap-5">
            <div class="space-y-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 border border-white/25 text-[11px] font-bold uppercase tracking-wider">
                    <span class="w-1.5 h-1.5 rounded-full bg-accent"></span>
                    Catálogo Comercial
                </span>
                <h1 class="font-headline text-3xl sm:text-4xl font-bold tracking-tight">Planes de Membresía &amp; Tarifas</h1>
                <p class="text-xs sm:text-sm text-white/85 max-w-xl">
                    Administra los paquetes de suscripción disponibles en recepción, registro QR y el portal móvil del atleta.
                </p>
            </div>

            <button type="button" onclick="document.getElementById('modal-nuevo-plan').classList.remove('hidden')"
                    class="fm-btn min-h-[48px] px-5 py-3 rounded-xl bg-accent hover:bg-[#fbbf24] text-on-accent font-bold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-amber-glow shrink-0">
                <span class="material-symbols-outlined text-[20px]">add</span>
                <span>Crear Nuevo Plan</span>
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

    <!-- Catálogo Visual de Planes con Fotos Reales -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 fm-stagger">
        @forelse($planes as $p)
            @php
                $isActivo = $p->estado === 'Activo';
                $imgPlan = $resolverImgPlan($p->nombre_plan);
            @endphp
            <article class="fm-card rounded-2xl overflow-hidden flex flex-col justify-between group">
                <div>
                    <div class="h-44 relative overflow-hidden bg-brand-900">
                        <img src="{{ $imgPlan }}" alt="{{ $p->nombre_plan }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#1D1A23]/90 via-[#420093]/35 to-transparent"></div>
                        <div class="absolute top-3 left-3 right-3 flex items-center justify-between">
                            <span class="font-mono text-[11px] font-bold px-2.5 py-1 rounded-full bg-black/50 backdrop-blur-sm text-white border border-white/20">
                                {{ $p->duracion_dias }} días
                            </span>
                            @if($isActivo)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-success-container text-on-success-container">
                                    <span class="w-1.5 h-1.5 rounded-full bg-success"></span> Activo
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-studio-surface-high text-studio-muted">Inactivo</span>
                            @endif
                        </div>
                        <h3 class="absolute bottom-3 left-4 right-4 font-headline text-xl font-bold text-white leading-tight">
                            {{ $p->nombre_plan }}
                        </h3>
                    </div>

                    <div class="p-5">
                        <div class="flex items-baseline gap-1.5 mb-4">
                            <span class="font-headline text-4xl font-bold text-studio-ink tabular-nums">${{ number_format($p->precio, 2) }}</span>
                            <span class="text-xs text-studio-muted">/ suscripción</span>
                        </div>

                        <div class="space-y-2 pt-3 border-t border-studio-outline/50 text-xs text-studio-muted">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[16px] text-success">check_circle</span>
                                <span>Pase QR temporal y marca desde móvil</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[16px] text-success">check_circle</span>
                                <span>Casilleros inteligentes y rutinas IA</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[16px] text-brand-600">group</span>
                                <span class="font-bold text-studio-ink">{{ $p->membresias_count ?? 0 }} atletas suscritos</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-5 pt-0 flex items-center gap-2">
                    <button type="button"
                            onclick="abrirModalEditarPlan('{{ $p->id_plan }}', '{{ addslashes($p->nombre_plan) }}', '{{ $p->duracion_dias }}', '{{ $p->precio }}', '{{ $p->estado }}')"
                            class="fm-btn flex-1 py-2.5 rounded-xl bg-studio-surface-low hover:bg-studio-secondary-container text-brand-800 font-bold text-xs">
                        Editar
                    </button>
                    <form action="{{ route('planes.destroy', $p->id_plan) }}" method="POST" class="flex-1" onsubmit="return confirm('¿Seguro de deshabilitar o eliminar este plan?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full py-2.5 rounded-xl border border-studio-outline hover:bg-studio-error-container hover:text-studio-error text-studio-muted font-bold text-xs transition">
                            Deshabilitar
                        </button>
                    </form>
                </div>
            </article>
        @empty
            <div class="col-span-full py-12 text-center bg-white rounded-2xl border border-studio-outline/70">
                <p class="font-headline text-lg font-bold text-studio-ink">No hay planes registrados</p>
                <p class="text-xs text-studio-muted mt-1">Crea tu primer paquete comercial con el botón superior.</p>
            </div>
        @endforelse
    </div>
</div>

<!-- Modal Nuevo Plan -->
<div id="modal-nuevo-plan" class="hidden fixed inset-0 bg-studio-ink/60 backdrop-blur-sm flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-2xl shadow-floating max-w-lg w-full p-6 sm:p-7 border border-studio-outline/70 relative overflow-hidden">
        <div class="flex justify-between items-center mb-5">
            <div>
                <h3 class="font-headline text-xl font-bold text-studio-ink">Crear Plan Comercial</h3>
                <p class="text-xs text-studio-muted mt-0.5">Define precio, días de vigencia y estado</p>
            </div>
            <button type="button" onclick="document.getElementById('modal-nuevo-plan').classList.add('hidden')" class="w-9 h-9 rounded-xl bg-studio-surface-low text-studio-muted flex items-center justify-center">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <form action="{{ route('planes.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-studio-ink mb-1">Nombre del Plan</label>
                <input type="text" name="nombre_plan" placeholder="Ej. Plan Semestral Gold" required class="w-full px-3.5 py-2.5 rounded-xl border border-studio-outline bg-studio-surface text-sm font-semibold">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-studio-ink mb-1">Duración (Días)</label>
                    <input type="number" name="duracion_dias" value="30" min="1" required class="w-full px-3.5 py-2.5 rounded-xl border border-studio-outline bg-studio-surface font-mono text-sm font-bold">
                </div>
                <div>
                    <label class="block text-xs font-bold text-studio-ink mb-1">Precio ($)</label>
                    <input type="number" step="0.5" name="precio" value="40.00" min="0" required class="w-full px-3.5 py-2.5 rounded-xl border border-studio-outline bg-studio-surface font-mono text-sm font-bold text-brand-800">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-studio-ink mb-1">Estado</label>
                <select name="estado" required class="w-full px-3.5 py-2.5 rounded-xl border border-studio-outline bg-studio-surface text-sm">
                    <option value="Activo">Activo</option>
                    <option value="Inactivo">Inactivo</option>
                </select>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="document.getElementById('modal-nuevo-plan').classList.add('hidden')" class="flex-1 py-3 rounded-xl bg-studio-surface-low font-bold text-xs text-studio-ink">Cancelar</button>
                <button type="submit" class="fm-btn flex-1 py-3 rounded-xl bg-brand-600 hover:bg-brand-800 text-white font-bold text-xs shadow-glow">Guardar Plan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Editar Plan -->
<div id="modal-editar-plan" class="hidden fixed inset-0 bg-studio-ink/60 backdrop-blur-sm flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-2xl shadow-floating max-w-lg w-full p-6 sm:p-7 border border-studio-outline/70 relative overflow-hidden">
        <div class="flex justify-between items-center mb-5">
            <div>
                <h3 class="font-headline text-xl font-bold text-studio-ink">Modificar Plan</h3>
                <p class="text-xs text-studio-muted mt-0.5">Actualiza tarifas y vigencia</p>
            </div>
            <button type="button" onclick="document.getElementById('modal-editar-plan').classList.add('hidden')" class="w-9 h-9 rounded-xl bg-studio-surface-low text-studio-muted flex items-center justify-center">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <form id="form-editar-plan" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold text-studio-ink mb-1">Nombre del Plan</label>
                <input type="text" name="nombre_plan" id="edit-plan-nombre" required class="w-full px-3.5 py-2.5 rounded-xl border border-studio-outline bg-studio-surface text-sm font-semibold">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-studio-ink mb-1">Duración (Días)</label>
                    <input type="number" name="duracion_dias" id="edit-plan-dias" min="1" required class="w-full px-3.5 py-2.5 rounded-xl border border-studio-outline bg-studio-surface font-mono text-sm font-bold">
                </div>
                <div>
                    <label class="block text-xs font-bold text-studio-ink mb-1">Precio ($)</label>
                    <input type="number" step="0.5" name="precio" id="edit-plan-precio" min="0" required class="w-full px-3.5 py-2.5 rounded-xl border border-studio-outline bg-studio-surface font-mono text-sm font-bold text-brand-800">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-studio-ink mb-1">Estado</label>
                <select name="estado" id="edit-plan-estado" required class="w-full px-3.5 py-2.5 rounded-xl border border-studio-outline bg-studio-surface text-sm">
                    <option value="Activo">Activo</option>
                    <option value="Inactivo">Inactivo</option>
                </select>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="document.getElementById('modal-editar-plan').classList.add('hidden')" class="flex-1 py-3 rounded-xl bg-studio-surface-low font-bold text-xs text-studio-ink">Cancelar</button>
                <button type="submit" class="fm-btn flex-1 py-3 rounded-xl bg-brand-600 hover:bg-brand-800 text-white font-bold text-xs shadow-glow">Actualizar</button>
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
        document.getElementById('form-editar-plan').action = `/planes/${id}`;
        document.getElementById('modal-editar-plan').classList.remove('hidden');
    }
</script>
@endsection
