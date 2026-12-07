@extends('app', ['title' => 'Panel de Control & Accesos'])

@section('content')
@php
    $heroStudio = file_exists(public_path('img/branding/studio_hero.jpg'))
        ? asset('img/branding/studio_hero.jpg')
        : asset('img/branding/login_hero.jpg');
    $coachStudio = file_exists(public_path('img/branding/coach_studio.jpg'))
        ? asset('img/branding/coach_studio.jpg')
        : asset('img/branding/athlete_training.jpg');
    $puertaUrl = route('qr.puerta', ['code' => $codigoPuertaDiario ?? '']);
@endphp

<div class="space-y-6 sm:space-y-8">
    <!-- Hero Editorial Morado (Fiel a REFERENCIA FitManager Pro Studio) -->
    <section class="relative overflow-hidden rounded-2xl bg-brand-800 text-white shadow-floating fm-fade-up">
        <img src="{{ $heroStudio }}" alt="Interior moderno FitManager Pro Studio"
             class="absolute inset-0 w-full h-full object-cover object-center opacity-35 fm-hero-bg pointer-events-none">
        <div class="absolute inset-0 bg-gradient-to-r from-[#420093]/95 via-[#5B21B6]/85 to-[#420093]/75 pointer-events-none"></div>

        <div class="relative z-10 p-5 sm:p-8 lg:p-10 pb-16 sm:pb-20 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <div class="lg:col-span-8 space-y-4">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 border border-white/25 text-[11px] font-bold uppercase tracking-wider text-white">
                        <span class="w-2 h-2 rounded-full bg-accent"></span>
                        Terminal de Recepción en Directo
                    </span>
                    <span id="recep-live-clock" class="font-mono text-xs text-white/85 tabular-nums bg-black/20 px-2.5 py-1 rounded-full">--:--:--</span>
                </div>

                <div>
                    <h1 class="font-headline text-3xl sm:text-4xl lg:text-[40px] font-bold tracking-tight leading-tight text-white">
                        Panel de Control &amp; Accesos
                    </h1>
                    <p class="text-xs sm:text-sm text-white/85 mt-2 max-w-xl leading-relaxed">
                        Monitorización de asistencia de atletas, validación QR express, aforo en vivo y control de suscripciones en tiempo real.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 pt-1">
                    <button type="button" onclick="abrirModalKioskoQR('puerta')"
                            class="fm-btn min-h-[46px] px-4 sm:px-5 py-2.5 rounded-xl bg-accent hover:bg-[#fbbf24] text-on-accent font-bold text-xs sm:text-sm flex items-center gap-2 shadow-amber-glow">
                        <span class="material-symbols-outlined text-[19px]">qr_code_2</span>
                        <span>Kiosko QR (Puerta, Registro &amp; Pagos)</span>
                    </button>

                    <button type="button" onclick="abrirModalValidadorQR()"
                            class="fm-btn min-h-[46px] px-4 sm:px-5 py-2.5 rounded-xl bg-white text-brand-800 hover:bg-studio-surface-low font-bold text-xs sm:text-sm flex items-center gap-2 shadow-card">
                        <span class="material-symbols-outlined text-[19px]">qr_code_scanner</span>
                        <span>Validar QR Atleta</span>
                    </button>

                    <a href="{{ route('membresias.index') }}"
                       class="fm-btn min-h-[44px] px-4 py-2.5 rounded-xl border border-white/40 bg-white/10 hover:bg-white/20 text-white font-semibold text-xs sm:text-sm flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[18px]">add</span>
                        <span>Nueva Membresía</span>
                    </a>

                    <a href="{{ route('pagos.index') }}"
                       class="fm-btn min-h-[44px] px-4 py-2.5 rounded-xl border border-white/40 bg-white/10 hover:bg-white/20 text-white font-semibold text-xs sm:text-sm flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[18px]">payments</span>
                        <span>Cobro Rápido</span>
                    </a>
                </div>
            </div>

            <!-- Retrato Editorial Studio -->
            <div class="hidden lg:flex lg:col-span-4 justify-end">
                <div class="relative w-64 h-64 rounded-2xl overflow-hidden border border-white/25 bg-brand-700 shadow-floating fm-float">
                    <img src="{{ $coachStudio }}" alt="Recepción FitManager Pro Studio" class="w-full h-full object-cover object-top">
                    <div class="absolute inset-x-0 bottom-0 p-3.5 bg-gradient-to-t from-[#2B0063]/95 to-transparent flex items-center justify-between gap-2">
                        <div>
                            <span class="block text-xs font-bold text-white">Recepción Activa</span>
                            <span class="font-mono text-[10px] text-white/80">FitCloud Sync 99.9%</span>
                        </div>
                        <span class="w-2.5 h-2.5 rounded-full bg-accent"></span>
                    </div>
                </div>
            </div>
        </div>

        <svg class="absolute bottom-0 left-0 w-full h-8 sm:h-10 text-studio-surface pointer-events-none" viewBox="0 0 1440 48" preserveAspectRatio="none">
            <path d="M0,12 Q720,48 1440,12 L1440,48 L0,48 Z" fill="currentColor"></path>
        </svg>
    </section>

    @if(session('success'))
        <div class="p-4 bg-success-container border border-success/30 text-on-success-container rounded-xl font-semibold flex items-center gap-3 text-xs sm:text-sm">
            <span class="material-symbols-outlined text-[20px] text-success">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- 4 TARJETAS KPI FLOTANTES SUPERPUESTAS (MATCHING REFERENCIA) -->
    <section class="relative z-10 -mt-12 sm:-mt-14 px-1 sm:px-3">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 fm-stagger">
            <!-- KPI 1 Destacada Royal Violet -->
            <article class="rounded-2xl bg-gradient-to-br from-[#5B21B6] to-[#420093] text-white border border-brand-500 p-5 flex flex-col justify-between gap-4 shadow-glow transition-transform duration-200 hover:-translate-y-1">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-white/85">Atletas en Sala</span>
                        <span class="material-symbols-outlined text-[20px] text-white/90">fitness_center</span>
                    </div>
                    <div class="flex items-baseline gap-1.5 mt-1.5">
                        <span id="kpi-aforo-actual" class="font-headline text-3xl font-bold tabular-nums">{{ $aforoActual }}</span>
                        <span class="font-mono text-xs text-white/80 tabular-nums">/ {{ $capacidadMaxima }} max</span>
                    </div>
                    <div class="flex items-center gap-2 mt-2.5">
                        <div class="w-full h-1.5 rounded-full bg-white/20 overflow-hidden">
                            <div id="kpi-aforo-bar" class="h-full bg-accent rounded-full transition-all duration-500" style="width: {{ max(2, $porcentajeAforo) }}%"></div>
                        </div>
                        <span id="kpi-aforo-pct" class="font-mono text-[11px] font-bold tabular-nums">{{ $porcentajeAforo }}%</span>
                    </div>
                </div>
                <button type="button" onclick="abrirModalValidadorQR()"
                        class="self-start inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white text-brand-800 font-bold text-xs hover:bg-studio-surface-low transition">
                    <span class="material-symbols-outlined text-[16px]">qr_code_scanner</span>
                    <span>Entrada rápida QR</span>
                </button>
            </article>

            <!-- KPI 2 -->
            <article class="fm-card rounded-2xl p-5 flex flex-col justify-between gap-4">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-studio-muted">Asistencias Hoy</span>
                        <span class="material-symbols-outlined text-[20px] text-brand-600">bolt</span>
                    </div>
                    <span id="kpi-asistencias-hoy" class="font-headline text-3xl font-bold text-studio-ink tabular-nums mt-1.5 block">{{ $asistenciasHoy }}</span>
                    <p class="text-xs text-studio-muted mt-1">Pases QR y registros validados durante la jornada.</p>
                </div>
                <a href="{{ route('asistencias.index') }}" class="self-start inline-flex items-center px-3 py-1.5 rounded-lg bg-brand-600 text-white font-bold text-xs hover:bg-brand-800 transition">
                    Ver pases
                </a>
            </article>

            <!-- KPI 3 -->
            <article class="fm-card rounded-2xl p-5 flex flex-col justify-between gap-4">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-studio-muted">Membresías Activas</span>
                        <span class="material-symbols-outlined text-[20px] text-success">credit_card</span>
                    </div>
                    <span id="kpi-membresias-activas" class="font-headline text-3xl font-bold text-studio-ink tabular-nums mt-1.5 block">{{ $membresiasActivas }}</span>
                    <p class="text-xs text-studio-muted mt-1">Suscripciones vigentes con acceso móvil y QR.</p>
                </div>
                <a href="{{ route('membresias.index') }}" class="self-start inline-flex items-center px-3 py-1.5 rounded-lg bg-brand-600 text-white font-bold text-xs hover:bg-brand-800 transition">
                    Gestionar altas
                </a>
            </article>

            <!-- KPI 4 -->
            <article class="fm-card rounded-2xl p-5 flex flex-col justify-between gap-4">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-studio-muted">Por Vencer (7 Días)</span>
                        <span class="material-symbols-outlined text-[20px] text-warning">hourglass_top</span>
                    </div>
                    <span id="kpi-por-vencer" class="font-headline text-3xl font-bold text-studio-ink tabular-nums mt-1.5 block">{{ $membresiasPorVencer }}</span>
                    <p class="text-xs text-studio-muted mt-1">Atletas próximos a renovar plan esta semana.</p>
                </div>
                <a href="{{ route('pagos.index') }}" class="self-start inline-flex items-center px-3 py-1.5 rounded-lg bg-brand-600 text-white font-bold text-xs hover:bg-brand-800 transition">
                    Cobrar ahora
                </a>
            </article>
        </div>
    </section>

    <!-- TABLA INTERACTIVA DE ACCESOS EN TIEMPO REAL CON BUSCADOR Y FILTROS -->
    <section class="bg-white rounded-2xl border border-studio-outline/80 shadow-card overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-studio-outline/60 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="font-headline text-xl font-bold text-studio-ink">Accesos Recientes en Tiempo Real</h2>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container text-[11px] font-bold">
                            <span class="w-1.5 h-1.5 rounded-full bg-success fm-pulse-live"></span> En línea
                        </span>
                    </div>
                    <p class="text-xs text-studio-muted mt-0.5">Control de entrada mediante lectura QR móvil y registros en sala</p>
                </div>
                <a href="{{ route('asistencias.index') }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-studio-outline hover:bg-studio-surface-low text-xs font-bold text-brand-700 transition">
                    <span>Ver Registro Completo</span>
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
            </div>

            <!-- Buscador + Filter Chips (Referencia) -->
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="relative flex-1 min-w-[220px] max-w-md">
                    <span class="material-symbols-outlined text-[18px] text-studio-muted absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
                    <input id="recep-search-input" type="search" oninput="filtrarTablaAccesos()" placeholder="Filtrar por atleta, CI o plan..."
                           class="w-full pl-9 pr-4 py-2 rounded-xl bg-studio-surface-low border border-studio-outline/70 text-sm focus:bg-white focus:border-brand-600 focus:ring-1 focus:ring-brand-600">
                </div>

                <div class="inline-flex items-center p-1 rounded-xl bg-studio-surface-low border border-studio-outline/70">
                    <button type="button" data-acc-filter="all" onclick="setFiltroAccesos('all')" class="acc-filter-btn px-3 py-1.5 rounded-lg bg-white text-studio-ink border border-studio-outline/60 text-xs font-bold transition">Todos</button>
                    <button type="button" data-acc-filter="active" onclick="setFiltroAccesos('active')" class="acc-filter-btn px-3 py-1.5 rounded-lg text-studio-muted hover:text-studio-ink text-xs font-semibold transition">Entrenando</button>
                    <button type="button" data-acc-filter="completed" onclick="setFiltroAccesos('completed')" class="acc-filter-btn px-3 py-1.5 rounded-lg text-studio-muted hover:text-studio-ink text-xs font-semibold transition">Salieron</button>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-studio-surface-low border-b border-studio-outline/60">
                    <tr class="text-[11px] font-bold uppercase tracking-wider text-studio-muted">
                        <th class="py-3.5 px-6">Cliente / Atleta</th>
                        <th class="py-3.5 px-4">Hora de Entrada</th>
                        <th class="py-3.5 px-4">Membresía</th>
                        <th class="py-3.5 px-4">Estado en Sala</th>
                        <th class="py-3.5 px-6 text-right">Acción</th>
                    </tr>
                </thead>
                <tbody id="tabla-accesos-body" class="divide-y divide-studio-outline/50 text-sm">
                    @forelse($accesosRecientes as $acc)
                        @php
                            $atleta = $acc->usuario;
                            $membresiaActiva = $atleta?->membresias?->where('estado_membresia', 'Vigente')->first();
                            $enSala = is_null($acc->fecha_hora_salida);
                        @endphp
                        <tr class="acc-row hover:bg-studio-surface-low/60 transition-colors"
                            data-status="{{ $enSala ? 'active' : 'completed' }}"
                            data-search="{{ strtolower(($atleta->nombre ?? '') . ' ' . ($atleta->apellido ?? '') . ' ' . ($atleta->ci_nit ?? '') . ' ' . ($membresiaActiva?->plan?->nombre_plan ?? '')) }}">
                            <td class="py-3.5 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-studio-secondary-container text-brand-800 font-bold flex items-center justify-center text-xs shrink-0">
                                        {{ strtoupper(substr($atleta->nombre ?? 'A', 0, 1)) }}{{ strtoupper(substr($atleta->apellido ?? '', 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-studio-ink text-sm">{{ $atleta->nombre ?? 'Atleta' }} {{ $atleta->apellido ?? '' }}</p>
                                        <p class="font-mono text-[11px] text-studio-muted">CI: {{ $atleta->ci_nit ?? 'S/N' }} • {{ $atleta->email ?? '' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-xs text-studio-ink tabular-nums">
                                {{ \Carbon\Carbon::parse($acc->fecha_hora_entrada)->format('H:i') }}
                                <span class="text-studio-muted font-sans">({{ \Carbon\Carbon::parse($acc->fecha_hora_entrada)->diffForHumans() }})</span>
                            </td>
                            <td class="py-3.5 px-4 text-xs font-semibold text-studio-ink">
                                {{ $membresiaActiva?->plan?->nombre_plan ?? 'Plan Estándar' }}
                            </td>
                            <td class="py-3.5 px-4">
                                @if($enSala)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-success-container text-on-success-container">
                                        <span class="w-1.5 h-1.5 rounded-full bg-success fm-pulse-live"></span> Entrenando
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-studio-surface-high text-studio-muted">
                                        Salió ({{ \Carbon\Carbon::parse($acc->fecha_hora_salida)->format('H:i') }})
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-6 text-right">
                                @if($enSala)
                                    <form action="{{ route('asistencias.salida', $acc->id_asistencia) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-studio-error-container text-[#410002] border border-studio-outline/50 text-xs font-bold hover:bg-studio-error hover:text-white transition">
                                            Marcar Salida
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs font-semibold text-studio-muted">Completada</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-studio-muted text-xs">
                                No hay accesos registrados aún. Muestra el Kiosko QR de Puerta o valida un pase QR.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- Monitoreo en Vivo de Ejercicios -->
    <section class="bg-white rounded-2xl border border-studio-outline/80 shadow-card overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-studio-outline/60 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-headline text-lg font-bold text-studio-ink">Actividad de Ejercicios en Vivo</h2>
                <p class="text-xs text-studio-muted">Avances completados desde los teléfonos de los atletas</p>
            </div>
            <button type="button" onclick="cargarEntrenamientosEnVivo()"
                    class="fm-btn px-3.5 py-2 rounded-xl bg-studio-surface-low hover:bg-studio-secondary-container text-brand-800 text-xs font-bold border border-studio-outline/70 inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]">sync</span>
                <span>Actualizar Feed</span>
            </button>
        </div>
        <div class="p-5">
            <div id="live-workouts-feed" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                @forelse($entrenamientosEnVivo ?? [] as $ent)
                    <div class="p-4 rounded-xl border border-studio-outline/70 bg-studio-surface hover:bg-white hover:border-brand-400 transition">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="font-bold text-studio-ink text-xs truncate">{{ $ent->usuario->nombre ?? 'Atleta' }} {{ $ent->usuario->apellido ?? '' }}</span>
                            <span class="font-mono text-[10px] font-bold text-success bg-success-container px-2 py-0.5 rounded-full">{{ $ent->updated_at->format('H:i') }}</span>
                        </div>
                        <p class="font-headline font-bold text-studio-ink text-sm truncate">{{ $ent->nombre_ejercicio }}</p>
                        <div class="flex justify-between items-center font-mono text-[11px] text-studio-muted mt-1.5">
                            <span>{{ $ent->series_completadas }}×{{ $ent->repeticiones_logradas }}</span>
                            @if($ent->peso_utilizado_kg)
                                <span class="font-bold text-brand-700">{{ $ent->peso_utilizado_kg }} kg</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-6 text-center text-studio-muted text-xs">
                        Sin ejercicios marcados todavía hoy. Aparecerán automáticamente cuando los atletas entrenen.
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</div>

<!-- MODAL 1: KIOSKO QR DINÁMICO (3 PESTAÑAS: PUERTA MÓVIL, AUTO-REGISTRO, PAGOS) -->
<div id="modal-kiosko-qr" class="hidden fixed inset-0 bg-studio-ink/65 backdrop-blur-sm flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-2xl shadow-floating max-w-xl w-full p-6 sm:p-7 border border-studio-outline/70 relative overflow-hidden max-h-[92vh] overflow-y-auto">
        <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-[#F59E0B] via-[#5B21B6] to-[#420093]"></div>

        <div class="flex justify-between items-start gap-3 mb-5">
            <div>
                <h3 class="font-headline text-xl font-bold text-studio-ink">Kiosko QR Dinámico</h3>
                <p class="text-xs text-studio-muted mt-0.5">Muestra este código para que los atletas lo escaneen con su celular</p>
            </div>
            <button type="button" onclick="document.getElementById('modal-kiosko-qr').classList.add('hidden')"
                    class="w-9 h-9 rounded-xl bg-studio-surface-low text-studio-muted flex items-center justify-center">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <div class="grid grid-cols-3 gap-1.5 mb-5 bg-studio-surface-low p-1.5 rounded-xl border border-studio-outline/60">
            <button type="button" id="tab-puerta" onclick="cambiarTipoQR('puerta')" class="py-2.5 px-2 rounded-lg text-xs font-bold bg-white text-brand-800 shadow-sm transition">
                🚪 Puerta Móvil
            </button>
            <button type="button" id="tab-registro" onclick="cambiarTipoQR('registro')" class="py-2.5 px-2 rounded-lg text-xs font-bold text-studio-muted transition">
                📝 Auto-Registro
            </button>
            <button type="button" id="tab-pago" onclick="cambiarTipoQR('pago')" class="py-2.5 px-2 rounded-lg text-xs font-bold text-studio-muted transition">
                💳 Pago Móvil
            </button>
        </div>

        <div id="controles-puerta" class="mb-4 p-3.5 rounded-xl bg-studio-surface-low border border-studio-outline/70 text-xs text-studio-muted">
            <strong class="text-brand-800 block mb-0.5">Auto-Ingreso desde el Teléfono</strong>
            El atleta apunta con la cámara de su móvil o desde su Portal FitManager para marcar su entrada o salida al instante. Código rotativo diario activo.
        </div>

        <div id="controles-registro" class="hidden space-y-3 mb-4">
            <label class="block text-xs font-bold text-studio-ink">Plan Comercial Preseleccionado:</label>
            <select id="kiosko-plan-id" onchange="actualizarQRRegistro()" class="w-full px-3.5 py-2.5 rounded-xl border border-studio-outline text-xs font-semibold bg-studio-surface">
                @foreach($planes as $p)
                    <option value="{{ $p->id_plan }}">{{ $p->nombre_plan }} — ${{ number_format($p->precio, 2) }} ({{ $p->duracion_dias }} días)</option>
                @endforeach
            </select>
        </div>

        <div id="controles-pago" class="hidden grid grid-cols-2 gap-3 mb-4">
            <div>
                <label class="block text-xs font-bold text-studio-ink mb-1">Monto ($):</label>
                <input type="number" id="kiosko-monto" value="35" min="1" step="0.5" oninput="actualizarQRPago()" class="w-full px-3.5 py-2.5 rounded-xl border border-studio-outline text-xs font-mono font-bold bg-studio-surface">
            </div>
            <div>
                <label class="block text-xs font-bold text-studio-ink mb-1">Concepto:</label>
                <input type="text" id="kiosko-concepto" value="Renovación de Membresía" oninput="actualizarQRPago()" class="w-full px-3.5 py-2.5 rounded-xl border border-studio-outline text-xs font-semibold bg-studio-surface">
            </div>
        </div>

        <div class="text-center py-5 px-4 bg-studio-surface rounded-2xl border border-studio-outline/70">
            <div class="relative inline-block p-3 bg-white rounded-2xl shadow-card border border-studio-outline/60 overflow-hidden">
                <img id="kiosko-qr-img" src="" alt="Código QR Kiosko" class="w-52 h-52 mx-auto rounded-lg">
                <div class="fm-qr-laser"></div>
            </div>
            <p id="kiosko-url-texto" class="font-mono text-[11px] text-studio-muted mt-3 truncate max-w-md mx-auto"></p>
            <div class="mt-3">
                <a id="kiosko-link-probar" href="#" target="_blank"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-studio-secondary-container text-brand-800 text-xs font-bold hover:bg-brand-600 hover:text-white transition">
                    <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                    <span>Abrir Enlace para Probar</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- MODAL 2: VALIDADOR / ESCÁNER QR DE RECEPCIÓN (CÁMARA + TOKEN + CI) -->
<div id="modal-validador-qr" class="hidden fixed inset-0 bg-studio-ink/65 backdrop-blur-sm flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-2xl shadow-floating max-w-lg w-full p-6 sm:p-7 border border-studio-outline/70 relative overflow-hidden max-h-[92vh] overflow-y-auto">
        <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-[#420093] via-[#5B21B6] to-[#0D6E4F]"></div>

        <div class="flex justify-between items-start gap-3 mb-5">
            <div>
                <h3 class="font-headline text-xl font-bold text-studio-ink">Validar Pase QR de Atleta</h3>
                <p class="text-xs text-studio-muted mt-0.5">Escanea el QR del celular del atleta o ingresa su token / CI</p>
            </div>
            <button type="button" onclick="cerrarModalValidadorQR()"
                    class="w-9 h-9 rounded-xl bg-studio-surface-low text-studio-muted flex items-center justify-center">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <!-- Cámara Lectora Recepción -->
        <div class="rounded-xl bg-[#1D1A23] p-3 mb-4 text-center">
            <div id="recep-qr-reader" class="w-full max-w-xs mx-auto rounded-lg overflow-hidden"></div>
            <div id="recep-camera-cta" class="py-4 space-y-2">
                <button type="button" onclick="iniciarCamaraRecepcion()"
                        class="fm-btn px-4 py-2.5 rounded-xl bg-accent text-on-accent font-bold text-xs inline-flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[18px]">photo_camera</span>
                    <span>Activar Lector de Cámara</span>
                </button>
                <p class="text-[11px] text-white/65">También puedes usar un lector USB o ingresar el CI abajo</p>
            </div>
        </div>

        <!-- Entrada Manual Token o CI -->
        <form id="form-validar-qr" onsubmit="enviarValidacionQR(event)" class="flex gap-2">
            <input type="text" id="input-validar-token" required placeholder="Pega token QR o escribe CI del atleta..."
                   class="flex-1 px-4 py-3 rounded-xl border border-studio-outline bg-studio-surface font-mono text-xs font-semibold focus:bg-white focus:border-brand-600">
            <button type="submit" id="btn-validar-submit"
                    class="fm-btn px-5 py-3 rounded-xl bg-brand-600 hover:bg-brand-800 text-white font-bold text-xs shrink-0">
                Validar
            </button>
        </form>

        <!-- Resultado de Validación -->
        <div id="resultado-validacion-qr" class="hidden mt-4 p-4 rounded-xl border text-xs"></div>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    const puertaQrUrl = @json($puertaUrl);
    const validarQrUrl = "{{ route('qr.validar') }}";
    const liveWorkoutsUrl = "{{ route('recepcion.entrenamientos-en-vivo') }}";
    const estadoRecepUrl = "{{ route('recepcion.estado-vivo') }}";
    const recepCsrf = "{{ csrf_token() }}";

    let filtroAccesosActual = 'all';
    let recepQrScanner = null;
    let recepCameraOn = false;

    function updateRecepClock() {
        const now = new Date();
        const pad = (n) => String(n).padStart(2, '0');
        const el = document.getElementById('recep-live-clock');
        if (el) el.textContent = `${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`;
    }
    setInterval(updateRecepClock, 1000);
    updateRecepClock();

    // Filtros en tabla de accesos
    function setFiltroAccesos(filtro) {
        filtroAccesosActual = filtro;
        document.querySelectorAll('.acc-filter-btn').forEach((btn) => {
            const activo = btn.dataset.accFilter === filtro;
            btn.className = activo
                ? 'acc-filter-btn px-3 py-1.5 rounded-lg bg-white text-studio-ink border border-studio-outline/60 text-xs font-bold transition'
                : 'acc-filter-btn px-3 py-1.5 rounded-lg text-studio-muted hover:text-studio-ink text-xs font-semibold transition';
        });
        filtrarTablaAccesos();
    }

    function filtrarTablaAccesos() {
        const q = (document.getElementById('recep-search-input')?.value || '').trim().toLowerCase();
        document.querySelectorAll('.acc-row').forEach((row) => {
            const matchFiltro = filtroAccesosActual === 'all' || row.dataset.status === filtroAccesosActual;
            const matchTexto = !q || (row.dataset.search || '').includes(q);
            row.classList.toggle('hidden', !(matchFiltro && matchTexto));
        });
    }

    // Kiosko QR (Puerta / Registro / Pago)
    function abrirModalKioskoQR(tipo = 'puerta') {
        document.getElementById('modal-kiosko-qr').classList.remove('hidden');
        cambiarTipoQR(tipo);
    }

    function cambiarTipoQR(tipo) {
        const tabs = ['puerta', 'registro', 'pago'];
        tabs.forEach((t) => {
            const btn = document.getElementById(`tab-${t}`);
            const box = document.getElementById(`controles-${t}`);
            const activo = t === tipo;
            if (btn) {
                btn.className = activo
                    ? 'py-2.5 px-2 rounded-lg text-xs font-bold bg-white text-brand-800 shadow-sm transition'
                    : 'py-2.5 px-2 rounded-lg text-xs font-bold text-studio-muted transition';
            }
            if (box) box.classList.toggle('hidden', !activo);
        });

        if (tipo === 'puerta') generarImagenQR(puertaQrUrl);
        if (tipo === 'registro') actualizarQRRegistro();
        if (tipo === 'pago') actualizarQRPago();
    }

    function actualizarQRRegistro() {
        const planId = document.getElementById('kiosko-plan-id')?.value || '1';
        generarImagenQR(`${window.location.origin}/registro-qr?plan_id=${planId}`);
    }

    function actualizarQRPago() {
        const monto = document.getElementById('kiosko-monto')?.value || '35';
        const concepto = encodeURIComponent(document.getElementById('kiosko-concepto')?.value || 'Abono');
        generarImagenQR(`${window.location.origin}/pago-qr?monto=${monto}&concepto=${concepto}`);
    }

    function generarImagenQR(url) {
        document.getElementById('kiosko-qr-img').src = `https://api.qrserver.com/v1/create-qr-code/?size=260x260&margin=6&data=${encodeURIComponent(url)}`;
        document.getElementById('kiosko-url-texto').textContent = url;
        document.getElementById('kiosko-link-probar').href = url;
    }

    // Validador QR Recepción
    function abrirModalValidadorQR() {
        document.getElementById('modal-validador-qr').classList.remove('hidden');
        document.getElementById('resultado-validacion-qr').classList.add('hidden');
        setTimeout(() => document.getElementById('input-validar-token')?.focus(), 100);
    }

    async function cerrarModalValidadorQR() {
        if (recepQrScanner && recepCameraOn) {
            try { await recepQrScanner.stop(); await recepQrScanner.clear(); } catch (e) {}
        }
        recepCameraOn = false;
        document.getElementById('recep-camera-cta')?.classList.remove('hidden');
        document.getElementById('modal-validador-qr').classList.add('hidden');
    }

    async function iniciarCamaraRecepcion() {
        if (recepCameraOn || typeof Html5Qrcode === 'undefined') return;
        try {
            document.getElementById('recep-camera-cta').classList.add('hidden');
            recepQrScanner = new Html5Qrcode('recep-qr-reader');
            recepCameraOn = true;
            await recepQrScanner.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 200, height: 200 } },
                async (decodedText) => {
                    document.getElementById('input-validar-token').value = decodedText;
                    try { await recepQrScanner.stop(); await recepQrScanner.clear(); } catch (e) {}
                    recepCameraOn = false;
                    document.getElementById('recep-camera-cta').classList.remove('hidden');
                    await procesarValidacionToken(decodedText);
                }
            );
        } catch (err) {
            recepCameraOn = false;
            document.getElementById('recep-camera-cta').classList.remove('hidden');
        }
    }

    async function enviarValidacionQR(e) {
        e.preventDefault();
        const val = document.getElementById('input-validar-token').value.trim();
        if (val) await procesarValidacionToken(val);
    }

    async function procesarValidacionToken(token) {
        const resBox = document.getElementById('resultado-validacion-qr');
        const btn = document.getElementById('btn-validar-submit');
        btn.disabled = true;

        try {
            const res = await fetch(validarQrUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': recepCsrf,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ token })
            });
            const data = await res.json();
            resBox.classList.remove('hidden');

            if (!res.ok || data.error) {
                resBox.className = 'mt-4 p-4 rounded-xl border bg-studio-error-container border-studio-error/30 text-[#410002] text-xs font-semibold';
                resBox.innerHTML = `<div class="flex items-center gap-2"><span class="material-symbols-outlined text-[20px] text-studio-error">cancel</span><span>${data.error || 'No se pudo validar el pase.'}</span></div>`;
            } else {
                const esSalida = data.accion === 'salida';
                resBox.className = esSalida
                    ? 'mt-4 p-4 rounded-xl border bg-warning-container border-warning/30 text-on-warning-container text-xs'
                    : 'mt-4 p-4 rounded-xl border bg-success-container border-success/30 text-on-success-container text-xs';
                resBox.innerHTML = `
                    <div class="flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-[22px]">${esSalida ? 'logout' : 'verified'}</span>
                        <div>
                            <p class="font-bold text-sm">${data.mensaje}</p>
                            <p class="font-mono text-[11px] mt-1">CI: ${data.ci || 'S/N'} • Hora: ${data.hora || ''} ${data.plan ? '• ' + data.plan : ''}</p>
                        </div>
                    </div>
                `;
                document.getElementById('input-validar-token').value = '';
                refrescarKpisRecepcion();
            }
        } catch (err) {
            resBox.classList.remove('hidden');
            resBox.className = 'mt-4 p-4 rounded-xl border bg-studio-error-container text-[#410002] text-xs font-semibold';
            resBox.textContent = 'Error de red al validar el código QR.';
        } finally {
            btn.disabled = false;
        }
    }

    async function refrescarKpisRecepcion() {
        try {
            const res = await fetch(estadoRecepUrl, { headers: { 'Accept': 'application/json' } });
            const d = await res.json();
            if (!d.success) return;
            document.getElementById('kpi-aforo-actual').textContent = d.aforo_actual;
            document.getElementById('kpi-aforo-pct').textContent = `${d.porcentaje_aforo}%`;
            document.getElementById('kpi-aforo-bar').style.width = `${Math.max(2, d.porcentaje_aforo)}%`;
            document.getElementById('kpi-asistencias-hoy').textContent = d.asistencias_hoy;
            document.getElementById('kpi-membresias-activas').textContent = d.membresias_activas;
            document.getElementById('kpi-por-vencer').textContent = d.membresias_por_vencer;
        } catch (e) {}
    }

    async function cargarEntrenamientosEnVivo() {
        try {
            const res = await fetch(liveWorkoutsUrl);
            const data = await res.json();
            const container = document.getElementById('live-workouts-feed');
            if (!data.success || !container) return;

            if (!data.entrenamientos.length) {
                container.innerHTML = '<div class="col-span-full py-6 text-center text-studio-muted text-xs">Sin ejercicios marcados todavía hoy.</div>';
                return;
            }
            container.innerHTML = data.entrenamientos.map((e) => `
                <div class="p-4 rounded-xl border border-studio-outline/70 bg-studio-surface hover:bg-white hover:border-brand-400 transition">
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="font-bold text-studio-ink text-xs truncate">${e.atleta}</span>
                        <span class="font-mono text-[10px] font-bold text-success bg-success-container px-2 py-0.5 rounded-full">${e.hora}</span>
                    </div>
                    <p class="font-headline font-bold text-studio-ink text-sm truncate">${e.ejercicio}</p>
                    <div class="flex justify-between items-center font-mono text-[11px] text-studio-muted mt-1.5">
                        <span>${e.series}×${e.reps}</span>
                        ${e.peso_kg ? `<span class="font-bold text-brand-700">${e.peso_kg} kg</span>` : ''}
                    </div>
                </div>
            `).join('');
        } catch (err) {}
    }

    setInterval(cargarEntrenamientosEnVivo, 12000);
    setInterval(refrescarKpisRecepcion, 15000);
</script>
@endpush
@endsection
