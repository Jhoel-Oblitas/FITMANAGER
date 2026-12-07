@extends('app', ['title' => 'Panel de Control & Accesos', 'fullBleedHero' => true])

@section('content')
@php
    $heroPanoramic = file_exists(public_path('img/modulos/hero_panoramic.jpg'))
        ? asset('img/modulos/hero_panoramic.jpg')
        : asset('img/branding/studio_hero.jpg');
    $coachHero = file_exists(public_path('img/modulos/coach_hero.jpg'))
        ? asset('img/modulos/coach_hero.jpg')
        : asset('img/branding/coach_studio.jpg');
    $puertaUrl = route('qr.puerta', ['code' => $codigoPuertaDiario ?? '']);

    $modulosInteractivos = [
        [
            'title' => 'Casilleros Inteligentes',
            'subtitle' => 'Asignación y liberación rápida de lockers',
            'desc' => 'Administra el estado de cada casillero en tiempo real, asigna lockers a socios activos y controla disponibilidad al instante.',
            'badge' => 'Zona Vestidores',
            'icon' => 'lock',
            'img' => asset('img/modulos/casilleros.jpg'),
            'url' => route('casilleros.index'),
            'cta' => 'Entrar a Casilleros',
        ],
        [
            'title' => 'Máquinas & Biomecánica',
            'subtitle' => 'Inventario, estado y mantenimiento',
            'desc' => 'Supervisa equipos de musculación y cardio, registra mantenimientos preventivos y consulta disponibilidad operativa.',
            'badge' => 'Equipamiento Pro',
            'icon' => 'settings',
            'img' => asset('img/modulos/maquinas.jpg'),
            'url' => route('maquinas.index'),
            'cta' => 'Ver Máquinas',
        ],
        [
            'title' => 'Planes & Tarifas',
            'subtitle' => 'Catálogo comercial y duraciones',
            'desc' => 'Configura membresías VIP, Pro y Black, ajusta precios, beneficios y promociones visibles para el auto-registro QR.',
            'badge' => 'Comercial',
            'icon' => 'sell',
            'img' => asset('img/modulos/planes.jpg'),
            'url' => route('planes.index'),
            'cta' => 'Gestionar Planes',
        ],
        [
            'title' => 'Atletas & Personal',
            'subtitle' => 'Directorio de socios, coaches y staff',
            'desc' => 'Consulta perfiles completos, carnets de identidad, roles de acceso y actividad de cada miembro del gimnasio.',
            'badge' => 'Comunidad',
            'icon' => 'group',
            'img' => asset('img/modulos/atletas.jpg'),
            'url' => route('usuarios.index'),
            'cta' => 'Abrir Directorio',
        ],
        [
            'title' => 'Biometría & Evaluaciones',
            'subtitle' => 'Peso, IMC y progreso corporal',
            'desc' => 'Registra mediciones antropométricas periódicas para seguir la evolución física de cada atleta con precisión.',
            'badge' => 'Salud & Datos',
            'icon' => 'monitoring',
            'img' => asset('img/modulos/evaluaciones.jpg'),
            'url' => route('evaluaciones.index'),
            'cta' => 'Ver Evaluaciones',
        ],
        [
            'title' => 'Rutinas & Motor IA',
            'subtitle' => 'Planes de entrenamiento personalizados',
            'desc' => 'Crea y asigna rutinas por objetivo con ejercicios vinculados a las máquinas del club y seguimiento móvil.',
            'badge' => 'Entrenamiento IA',
            'icon' => 'auto_awesome',
            'img' => asset('img/modulos/rutinas.jpg'),
            'url' => route('rutinas.index'),
            'cta' => 'Explorar Rutinas',
        ],
    ];
@endphp

<!-- ====================================================================== -->
<!-- HERO PANORÁMICO EDITORIAL CON ONDA CURVA (ESTILO REFERENCIA + PALETA)  -->
<!-- ====================================================================== -->
<section class="relative overflow-hidden bg-[#1D0045] text-white pt-28 sm:pt-32 pb-36 sm:pb-44">
    <!-- Fotografía Panorámica de Fondo + Degradado Royal Violet -->
    <img src="{{ $heroPanoramic }}" alt="FitManager Pro Studio"
         class="absolute inset-0 w-full h-full object-cover object-center opacity-40 fm-hero-bg pointer-events-none">
    <div class="absolute inset-0 bg-gradient-to-r from-[#1D0045]/95 via-[#420093]/82 to-[#5B21B6]/55 pointer-events-none"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-[#1D0045]/85 via-transparent to-[#1D0045]/50 pointer-events-none"></div>

    <!-- Halo decorativo sutil -->
    <div class="absolute -right-24 top-16 w-96 h-96 rounded-full bg-brand-400/20 blur-3xl pointer-events-none"></div>
    <div class="absolute left-10 bottom-20 w-72 h-72 rounded-full bg-accent/15 blur-3xl pointer-events-none"></div>

    <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <!-- Columna Izquierda: Titular Editorial + Botones -->
            <div class="lg:col-span-7 space-y-5 fm-fade-up">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/12 backdrop-blur-md border border-white/20 text-xs font-semibold text-white">
                        <span class="w-2 h-2 rounded-full bg-accent"></span>
                        Bienvenidos a FitManager Pro Studio
                    </span>
                    <span id="recep-live-clock" class="font-mono text-xs text-white/90 tabular-nums bg-black/25 backdrop-blur-md px-3 py-1.5 rounded-full border border-white/15">--:--:--</span>
                </div>

                <div>
                    <h1 class="font-headline text-4xl sm:text-5xl lg:text-[54px] font-extrabold tracking-tight leading-[1.06] text-white">
                        Gestión Inteligente<br class="hidden sm:inline"> en Tiempo Real
                    </h1>
                    <p class="text-base sm:text-lg text-brand-100 font-medium mt-3">
                        Para Recepción, Coaches y Atletas de Alto Rendimiento
                    </p>
                    <p class="text-xs sm:text-sm text-white/75 mt-2 max-w-xl leading-relaxed">
                        Acércate a cualquier tarjeta interactiva para descubrir métricas en vivo y haz clic para entrar directamente al panel correspondiente.
                    </p>
                </div>

                <!-- Botones estilo referencia (Contorno blanco + Acción Principal Ámbar) -->
                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <button type="button" onclick="abrirModalKioskoQR('puerta')"
                            class="fm-btn min-h-[48px] px-6 py-3 rounded-xl bg-accent hover:bg-[#fbbf24] text-on-accent font-bold text-sm inline-flex items-center gap-2 shadow-amber-glow">
                        <span class="material-symbols-outlined text-[20px]">qr_code_2</span>
                        <span>Kiosko QR en Vivo</span>
                    </button>

                    <button type="button" onclick="abrirModalValidadorQR()"
                            class="fm-btn min-h-[48px] px-6 py-3 rounded-xl border-2 border-white/70 bg-white/10 hover:bg-white hover:text-brand-900 backdrop-blur-md text-white font-bold text-sm inline-flex items-center gap-2 transition">
                        <span class="material-symbols-outlined text-[20px]">qr_code_scanner</span>
                        <span>Validar QR Atleta</span>
                    </button>

                    <a href="#explorar-paneles"
                       class="min-h-[48px] px-4 py-3 rounded-xl text-white/85 hover:text-white font-semibold text-sm inline-flex items-center gap-1.5 transition">
                        <span>Explorar Paneles</span>
                        <span class="material-symbols-outlined text-[18px]">south</span>
                    </a>
                </div>
            </div>

            <!-- Columna Derecha: Retrato Editorial Destacado (Estilo Referencia) -->
            <div class="hidden lg:flex lg:col-span-5 justify-end">
                <div class="relative w-80 h-[360px] fm-float">
                    <!-- Marco fotográfico editorial -->
                    <div class="absolute inset-0 rounded-[28px] overflow-hidden border-2 border-white/25 shadow-floating bg-brand-900">
                        <img src="{{ $coachHero }}" alt="Director FitManager Studio" class="w-full h-full object-cover object-top">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#1D0045]/90 via-transparent to-transparent"></div>
                        <div class="absolute bottom-4 inset-x-4 flex items-center justify-between gap-3">
                            <div>
                                <p class="font-headline font-bold text-base text-white leading-tight">Terminal Recepción</p>
                                <p class="font-mono text-[11px] text-brand-200">FitCloud Sync • 99.9% Live</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-accent text-on-accent font-mono text-[10px] font-bold">
                                ACTIVO
                            </span>
                        </div>
                    </div>

                    <!-- Chip flotante lateral -->
                    <div class="absolute -left-8 top-10 bg-white/95 backdrop-blur-md text-studio-ink px-3.5 py-2.5 rounded-2xl shadow-floating border border-white flex items-center gap-2.5">
                        <span class="w-9 h-9 rounded-xl bg-studio-secondary-container text-brand-800 flex items-center justify-center">
                            <span class="material-symbols-outlined text-[20px]">directions_run</span>
                        </span>
                        <div>
                            <p class="font-mono text-[10px] uppercase font-bold text-studio-muted">Aforo Actual</p>
                            <p class="font-headline font-bold text-base text-brand-800 tabular-nums leading-none mt-0.5">{{ $aforoActual }} / {{ $capacidadMaxima }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Onda Curva Inferior Asimétrica (Fiel al diseño de la referencia) -->
    <svg class="absolute bottom-0 left-0 w-full h-16 sm:h-24 text-studio-surface pointer-events-none" viewBox="0 0 1440 120" preserveAspectRatio="none">
        <path d="M0,45 Q540,125 1440,10 L1440,120 L0,120 Z" fill="currentColor"></path>
    </svg>
</section>

<!-- ====================================================================== -->
<!-- CONTENEDOR PRINCIPAL DE CONTENIDO                                      -->
<!-- ====================================================================== -->
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12 sm:space-y-16">
    @if(session('success'))
        <div class="p-4 bg-success-container border border-success/30 text-on-success-container rounded-2xl font-semibold flex items-center gap-3 text-xs sm:text-sm shadow-card">
            <span class="material-symbols-outlined text-[20px] text-success">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- ================================================================== -->
    <!-- 4 TARJETAS ESCALONADAS 3D FLIP + SCALE SUPERPUESTAS AL HERO        -->
    <!-- ================================================================== -->
    <section class="relative z-20 -mt-28 sm:-mt-32" aria-label="Accesos principales interactivos">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 lg:gap-6 items-stretch">

            <!-- TARJETA 1 (DESTACADA GRADIENTE ROYAL VIOLET — IGUAL QUE LA REFERENCIA) -->
            <div onclick="abrirModalValidadorQR()" role="button" tabindex="0"
                 class="fm-flip-card h-[310px] lg:translate-y-6">
                <div class="fm-flip-inner">
                    <!-- CARA FRONTAL: Imagen + Subtítulo + Indicador -->
                    <div class="fm-flip-face fm-flip-front bg-gradient-to-br from-[#7C3AED] via-[#5B21B6] to-[#420093] text-white border border-brand-400/50 flex flex-col justify-between">
                        <div class="relative h-36 overflow-hidden">
                            <img src="{{ asset('img/modulos/qr_access.jpg') }}" alt="Atletas en Sala" class="w-full h-full object-cover opacity-80">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#5B21B6] via-[#5B21B6]/40 to-transparent"></div>
                            <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/20 backdrop-blur-md text-[10px] font-bold uppercase tracking-wider">
                                <span class="w-1.5 h-1.5 rounded-full bg-accent"></span> En Vivo
                            </span>
                            <span class="absolute top-3 right-3 w-8 h-8 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center">
                                <span class="material-symbols-outlined text-[18px]">360</span>
                            </span>
                        </div>
                        <div class="p-5 pt-2 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="font-headline text-xl font-bold leading-tight">Atletas en Sala</h3>
                                <p class="text-xs text-white/85 mt-1">Control instantáneo de entradas y salidas QR.</p>
                            </div>
                            <div class="flex items-center justify-between pt-2 border-t border-white/15">
                                <div class="flex items-baseline gap-1">
                                    <span id="kpi-aforo-actual" class="font-headline text-2xl font-extrabold tabular-nums">{{ $aforoActual }}</span>
                                    <span class="font-mono text-[11px] text-white/75">/ {{ $capacidadMaxima }}</span>
                                </div>
                                <span class="inline-flex items-center gap-1 text-[11px] font-bold text-accent">
                                    Ver más <span class="material-symbols-outlined text-[15px]">flip</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- CARA TRASERA (AL ACERCAR SE AGRANDA Y VOLTEA) -->
                    <div class="fm-flip-face fm-flip-back bg-gradient-to-br from-[#2E006B] via-[#420093] to-[#5B21B6] text-white border border-accent/50 p-5 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-[10px] uppercase tracking-widest text-accent font-bold">Aforo en Directo</span>
                                <span class="material-symbols-outlined text-accent text-[22px]">qr_code_scanner</span>
                            </div>
                            <h3 class="font-headline text-xl font-bold mt-2">Ocupación del Club</h3>
                            <p class="text-xs text-white/80 mt-1.5 leading-relaxed">
                                Valida pases QR con cámara o CI para registrar ingresos y salidas al instante.
                            </p>

                            <div class="mt-4 bg-white/10 rounded-xl p-3 border border-white/15">
                                <div class="flex justify-between text-xs font-mono mb-1.5">
                                    <span class="text-white/80">Capacidad usada</span>
                                    <span id="kpi-aforo-pct" class="font-bold text-accent tabular-nums">{{ $porcentajeAforo }}%</span>
                                </div>
                                <div class="w-full h-2 rounded-full bg-white/20 overflow-hidden">
                                    <div id="kpi-aforo-bar" class="h-full bg-accent rounded-full transition-all duration-500" style="width: {{ max(4, $porcentajeAforo) }}%"></div>
                                </div>
                            </div>
                        </div>

                        <span class="fm-flip-cta w-full py-2.5 px-4 rounded-xl bg-white text-brand-900 font-bold text-xs flex items-center justify-center gap-1.5 shadow-card">
                            <span class="material-symbols-outlined text-[16px]">qr_code_scanner</span>
                            <span>Abrir Validador QR</span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- TARJETA 2 (BLANCA EDITORIAL — CONTROL DE AFORO) -->
            <a href="{{ route('asistencias.index') }}" class="fm-flip-card h-[310px] lg:translate-y-2">
                <div class="fm-flip-inner">
                    <!-- FRENTE -->
                    <div class="fm-flip-face fm-flip-front bg-white border border-studio-outline/70 flex flex-col justify-between">
                        <div class="relative h-36 overflow-hidden">
                            <img src="{{ asset('img/modulos/aforo.jpg') }}" alt="Control de Aforo" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-transparent"></div>
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-white/90 text-brand-800 font-mono text-[10px] font-bold shadow-sm">
                                HOY: <span id="kpi-asistencias-hoy">{{ $asistenciasHoy }}</span>
                            </span>
                        </div>
                        <div class="p-5 pt-3 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="font-headline text-xl font-bold text-brand-900 leading-tight">Control de Aforo</h3>
                                <p class="text-xs text-studio-muted mt-1">Historial diario de asistencias y salidas.</p>
                            </div>
                            <div class="flex items-center justify-between pt-2 border-t border-studio-outline/50">
                                <span class="px-3 py-1.5 rounded-lg bg-brand-600 text-white font-bold text-[11px]">Ver Más</span>
                                <span class="material-symbols-outlined text-brand-500 text-[18px]">flip</span>
                            </div>
                        </div>
                    </div>

                    <!-- REVERSO -->
                    <div class="fm-flip-face fm-flip-back bg-gradient-to-br from-[#420093] to-[#5B21B6] text-white p-5 flex flex-col justify-between border border-brand-400/60">
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-[10px] uppercase tracking-widest text-brand-200 font-bold">Panel Asistencias</span>
                                <span class="material-symbols-outlined text-accent text-[22px]">schedule</span>
                            </div>
                            <h3 class="font-headline text-xl font-bold mt-2">Registro de Accesos</h3>
                            <p class="text-xs text-white/85 mt-2 leading-relaxed">
                                Consulta todos los pases QR validados hoy, filtra atletas en sala y marca salidas con un solo clic.
                            </p>
                            <div class="mt-4 flex items-center gap-2 text-xs font-mono bg-white/10 px-3 py-2 rounded-xl border border-white/15">
                                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                <span>{{ $asistenciasHoy }} pases registrados hoy</span>
                            </div>
                        </div>
                        <span class="fm-flip-cta w-full py-2.5 px-4 rounded-xl bg-accent text-on-accent font-bold text-xs flex items-center justify-center gap-1.5">
                            <span>Entrar al Panel</span>
                            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </span>
                    </div>
                </div>
            </a>

            <!-- TARJETA 3 (BLANCA EDITORIAL — MEMBRESÍAS) -->
            <a href="{{ route('membresias.index') }}" class="fm-flip-card h-[310px] lg:-translate-y-2">
                <div class="fm-flip-inner">
                    <!-- FRENTE -->
                    <div class="fm-flip-face fm-flip-front bg-white border border-studio-outline/70 flex flex-col justify-between">
                        <div class="relative h-36 overflow-hidden">
                            <img src="{{ asset('img/modulos/membresias.jpg') }}" alt="Membresías Activas" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-transparent"></div>
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-success-container text-on-success-container font-mono text-[10px] font-bold shadow-sm">
                                ACTIVAS: <span id="kpi-membresias-activas">{{ $membresiasActivas }}</span>
                            </span>
                        </div>
                        <div class="p-5 pt-3 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="font-headline text-xl font-bold text-brand-900 leading-tight">Membresías</h3>
                                <p class="text-xs text-studio-muted mt-1">Altas, renovaciones y vigencias de socios.</p>
                            </div>
                            <div class="flex items-center justify-between pt-2 border-t border-studio-outline/50">
                                <span class="px-3 py-1.5 rounded-lg bg-brand-600 text-white font-bold text-[11px]">Ver Más</span>
                                <span class="material-symbols-outlined text-brand-500 text-[18px]">flip</span>
                            </div>
                        </div>
                    </div>

                    <!-- REVERSO -->
                    <div class="fm-flip-face fm-flip-back bg-gradient-to-br from-[#420093] to-[#5B21B6] text-white p-5 flex flex-col justify-between border border-brand-400/60">
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-[10px] uppercase tracking-widest text-brand-200 font-bold">Panel Suscripciones</span>
                                <span class="material-symbols-outlined text-accent text-[22px]">credit_card</span>
                            </div>
                            <h3 class="font-headline text-xl font-bold mt-2">Gestión de Socios</h3>
                            <p class="text-xs text-white/85 mt-2 leading-relaxed">
                                Activa nuevos planes, renueva membresías vencidas y sincroniza accesos móviles QR automáticamente.
                            </p>
                            <div class="mt-4 flex items-center gap-2 text-xs font-mono bg-white/10 px-3 py-2 rounded-xl border border-white/15">
                                <span class="w-2 h-2 rounded-full bg-accent"></span>
                                <span>{{ $membresiasActivas }} suscripciones vigentes</span>
                            </div>
                        </div>
                        <span class="fm-flip-cta w-full py-2.5 px-4 rounded-xl bg-accent text-on-accent font-bold text-xs flex items-center justify-center gap-1.5">
                            <span>Entrar a Membresías</span>
                            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </span>
                    </div>
                </div>
            </a>

            <!-- TARJETA 4 (BLANCA EDITORIAL — PAGOS & FINANZAS) -->
            <a href="{{ route('pagos.index') }}" class="fm-flip-card h-[310px] lg:-translate-y-6">
                <div class="fm-flip-inner">
                    <!-- FRENTE -->
                    <div class="fm-flip-face fm-flip-front bg-white border border-studio-outline/70 flex flex-col justify-between">
                        <div class="relative h-36 overflow-hidden">
                            <img src="{{ asset('img/modulos/pagos.jpg') }}" alt="Pagos y Finanzas" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-transparent"></div>
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-warning-container text-on-warning-container font-mono text-[10px] font-bold shadow-sm">
                                POR VENCER: <span id="kpi-por-vencer">{{ $membresiasPorVencer }}</span>
                            </span>
                        </div>
                        <div class="p-5 pt-3 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="font-headline text-xl font-bold text-brand-900 leading-tight">Pagos &amp; Caja</h3>
                                <p class="text-xs text-studio-muted mt-1">Cobros rápidos, QR y recibos acreditados.</p>
                            </div>
                            <div class="flex items-center justify-between pt-2 border-t border-studio-outline/50">
                                <span class="px-3 py-1.5 rounded-lg bg-brand-600 text-white font-bold text-[11px]">Ver Más</span>
                                <span class="material-symbols-outlined text-brand-500 text-[18px]">flip</span>
                            </div>
                        </div>
                    </div>

                    <!-- REVERSO -->
                    <div class="fm-flip-face fm-flip-back bg-gradient-to-br from-[#420093] to-[#5B21B6] text-white p-5 flex flex-col justify-between border border-brand-400/60">
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-[10px] uppercase tracking-widest text-brand-200 font-bold">Panel Finanzas</span>
                                <span class="material-symbols-outlined text-accent text-[22px]">payments</span>
                            </div>
                            <h3 class="font-headline text-xl font-bold mt-2">Cobros &amp; Renovación</h3>
                            <p class="text-xs text-white/85 mt-2 leading-relaxed">
                                Registra pagos en efectivo, tarjeta o QR y da seguimiento a los atletas próximos a vencer esta semana.
                            </p>
                            <div class="mt-4 flex items-center gap-2 text-xs font-mono bg-white/10 px-3 py-2 rounded-xl border border-white/15">
                                <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                <span>{{ $membresiasPorVencer }} renovaciones próximas</span>
                            </div>
                        </div>
                        <span class="fm-flip-cta w-full py-2.5 px-4 rounded-xl bg-accent text-on-accent font-bold text-xs flex items-center justify-center gap-1.5">
                            <span>Entrar a Finanzas</span>
                            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </span>
                    </div>
                </div>
            </a>
        </div>
    </section>

    <!-- ================================================================== -->
    <!-- GALERÍA INTERACTIVA DE PANELES (TARJETAS 3D FLIP + ZOOM CON FOTOS) -->
    <!-- ================================================================== -->
    <section id="explorar-paneles" class="space-y-6 scroll-mt-24">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
            <div>
                <span class="inline-flex items-center gap-1.5 font-mono text-[11px] font-bold uppercase tracking-widest text-brand-700 bg-studio-secondary-container px-3 py-1 rounded-full">
                    <span class="material-symbols-outlined text-[14px]">touch_app</span>
                    Experiencia Interactiva 3D
                </span>
                <h2 class="font-headline text-2xl sm:text-3xl font-extrabold text-studio-ink mt-2">
                    Explora los Paneles de FitManager
                </h2>
                <p class="text-xs sm:text-sm text-studio-muted mt-1">
                    Pasa el cursor sobre cualquier tarjeta para voltearla y descubrir más detalles; haz clic para entrar al panel.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($modulosInteractivos as $mod)
                <a href="{{ $mod['url'] }}" class="fm-flip-card h-[270px]">
                    <div class="fm-flip-inner">
                        <!-- CARA FRONTAL CON FOTO FULL + SUBTÍTULO -->
                        <div class="fm-flip-face fm-flip-front bg-brand-950 text-white border border-studio-outline/50">
                            <img src="{{ $mod['img'] }}" alt="{{ $mod['title'] }}" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#1D0045]/95 via-[#420093]/45 to-transparent"></div>

                            <div class="absolute top-3.5 left-3.5 right-3.5 flex items-center justify-between">
                                <span class="px-2.5 py-1 rounded-full bg-white/15 backdrop-blur-md border border-white/25 font-mono text-[10px] font-bold uppercase tracking-wider text-white">
                                    {{ $mod['badge'] }}
                                </span>
                                <span class="w-9 h-9 rounded-xl bg-white/15 backdrop-blur-md border border-white/25 flex items-center justify-center text-accent">
                                    <span class="material-symbols-outlined text-[20px]">{{ $mod['icon'] }}</span>
                                </span>
                            </div>

                            <div class="absolute bottom-4 inset-x-4">
                                <h3 class="font-headline text-xl font-bold text-white leading-tight">{{ $mod['title'] }}</h3>
                                <p class="text-xs text-brand-100 mt-1">{{ $mod['subtitle'] }}</p>
                                <div class="mt-2.5 inline-flex items-center gap-1 text-[11px] font-bold text-accent">
                                    <span>Acerca para voltear</span>
                                    <span class="material-symbols-outlined text-[15px]">360</span>
                                </div>
                            </div>
                        </div>

                        <!-- CARA TRASERA CON INFORMACIÓN DETALLADA + ACCESO AL PANEL -->
                        <div class="fm-flip-face fm-flip-back bg-white border-2 border-brand-500 p-6 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="w-11 h-11 rounded-2xl bg-gradient-to-br from-brand-700 to-brand-500 text-white flex items-center justify-center shadow-glow">
                                        <span class="material-symbols-outlined text-[22px]">{{ $mod['icon'] }}</span>
                                    </span>
                                    <span class="font-mono text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full bg-studio-secondary-container text-brand-800">
                                        {{ $mod['badge'] }}
                                    </span>
                                </div>
                                <h3 class="font-headline text-xl font-bold text-brand-900 mt-3.5">{{ $mod['title'] }}</h3>
                                <p class="text-xs text-studio-muted mt-2 leading-relaxed">
                                    {{ $mod['desc'] }}
                                </p>
                            </div>

                            <div class="pt-3 border-t border-studio-outline/60 flex items-center justify-between">
                                <span class="text-[11px] font-semibold text-brand-700">Clic para abrir</span>
                                <span class="fm-flip-cta inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-brand-600 text-white font-bold text-xs shadow-glow">
                                    <span>{{ $mod['cta'] }}</span>
                                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <!-- ================================================================== -->
    <!-- TABLA INTERACTIVA DE ACCESOS EN TIEMPO REAL                        -->
    <!-- ================================================================== -->
    <section class="bg-white rounded-3xl border border-studio-outline/80 shadow-card overflow-hidden">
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
                <a href="{{ route('asistencias.index') }}" class="inline-flex items-center gap-1 px-3.5 py-2 rounded-xl border border-studio-outline hover:bg-studio-surface-low text-xs font-bold text-brand-700 transition">
                    <span>Ver Registro Completo</span>
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="relative flex-1 min-w-[220px] max-w-md">
                    <span class="material-symbols-outlined text-[18px] text-studio-muted absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
                    <input id="recep-search-input" type="search" oninput="filtrarTablaAccesos()" placeholder="Filtrar por atleta, CI o plan..."
                           class="w-full pl-9 pr-4 py-2.5 rounded-xl bg-studio-surface-low border border-studio-outline/70 text-sm focus:bg-white focus:border-brand-600 focus:ring-1 focus:ring-brand-600">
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
    <section class="bg-white rounded-3xl border border-studio-outline/80 shadow-card overflow-hidden">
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
                    <div class="p-4 rounded-2xl border border-studio-outline/70 bg-studio-surface hover:bg-white hover:border-brand-400 transition">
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

        <form id="form-validar-qr" onsubmit="enviarValidacionQR(event)" class="flex gap-2">
            <input type="text" id="input-validar-token" required placeholder="Pega token QR o escribe CI del atleta..."
                   class="flex-1 px-4 py-3 rounded-xl border border-studio-outline bg-studio-surface font-mono text-xs font-semibold focus:bg-white focus:border-brand-600">
            <button type="submit" id="btn-validar-submit"
                    class="fm-btn px-5 py-3 rounded-xl bg-brand-600 hover:bg-brand-800 text-white font-bold text-xs shrink-0">
                Validar
            </button>
        </form>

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
            const aforo = document.getElementById('kpi-aforo-actual');
            const pct = document.getElementById('kpi-aforo-pct');
            const bar = document.getElementById('kpi-aforo-bar');
            const hoy = document.getElementById('kpi-asistencias-hoy');
            const act = document.getElementById('kpi-membresias-activas');
            const ven = document.getElementById('kpi-por-vencer');
            if (aforo) aforo.textContent = d.aforo_actual;
            if (pct) pct.textContent = `${d.porcentaje_aforo}%`;
            if (bar) bar.style.width = `${Math.max(4, d.porcentaje_aforo)}%`;
            if (hoy) hoy.textContent = d.asistencias_hoy;
            if (act) act.textContent = d.membresias_activas;
            if (ven) ven.textContent = d.membresias_por_vencer;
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
                <div class="p-4 rounded-2xl border border-studio-outline/70 bg-studio-surface hover:bg-white hover:border-brand-400 transition">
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
