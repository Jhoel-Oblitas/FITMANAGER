@extends('app', ['title' => 'Portal del Atleta', 'fullBleedHero' => true])

@section('content')
@php
    $heroImg = file_exists(public_path('img/modulos/hero_panoramic.jpg'))
        ? asset('img/modulos/hero_panoramic.jpg')
        : (file_exists(public_path('img/branding/athlete_training.jpg')) ? asset('img/branding/athlete_training.jpg') : asset('img/branding/login_hero.jpg'));
    $coachImg = file_exists(public_path('img/modulos/coach_hero.jpg'))
        ? asset('img/modulos/coach_hero.jpg')
        : (file_exists(public_path('img/branding/coach_studio.jpg')) ? asset('img/branding/coach_studio.jpg') : asset('img/branding/studio_hero.jpg'));
    $logoImg = file_exists(public_path('img/branding/logo.png')) ? asset('img/branding/logo.png') : null;

    $tieneMembresiaVigente = isset($membresia) && $membresia && $membresia->estaVigente();
    $enSalaAhora = isset($asistenciaActiva) && $asistenciaActiva !== null;

    $detallesEjercicios = isset($rutinaActiva) && $rutinaActiva->detalles->count() > 0
        ? $rutinaActiva->detalles
        : collect([
            (object)[
                'id_detalle' => null,
                'nombre_ejercicio' => 'Press Banca Plano con Barra',
                'series' => 4,
                'repeticiones' => 10,
                'descanso_segundos' => 60,
                'maquina' => (object)['nombre_maquina' => 'Banco Plano Olímpico'],
            ],
            (object)[
                'id_detalle' => null,
                'nombre_ejercicio' => 'Jalón Dorsal en Polea Alta',
                'series' => 4,
                'repeticiones' => 12,
                'descanso_segundos' => 60,
                'maquina' => (object)['nombre_maquina' => 'Polea Alta Dorsal'],
            ],
            (object)[
                'id_detalle' => null,
                'nombre_ejercicio' => 'Prensa Inclinada 45°',
                'series' => 4,
                'repeticiones' => 12,
                'descanso_segundos' => 90,
                'maquina' => (object)['nombre_maquina' => 'Prensa de Piernas'],
            ],
            (object)[
                'id_detalle' => null,
                'nombre_ejercicio' => 'Intervalos Cardio AirBike',
                'series' => 3,
                'repeticiones' => 15,
                'descanso_segundos' => 45,
                'maquina' => (object)['nombre_maquina' => 'Bicicleta AirBike'],
            ],
        ]);

    $totalEjercicios = count($detallesEjercicios);
    $completadosCount = count(array_intersect($detallesEjercicios->pluck('nombre_ejercicio')->toArray(), $completadosNombres ?? []));
    $porcentajeInicial = $totalEjercicios > 0 ? min(100, round(($completadosCount / $totalEjercicios) * 100)) : 0;

    $resolverImagenMaquina = function (?string $texto): string {
        $t = strtolower((string) $texto);
        $mapa = [
            'prensa' => 'img/maquinas/prensa.jpg',
            'pierna' => 'img/maquinas/prensa.jpg',
            'caminadora' => 'img/maquinas/caminadora.jpg',
            'cardio' => 'img/maquinas/caminadora.jpg',
            'polea' => 'img/maquinas/polea.jpg',
            'dorsal' => 'img/maquinas/polea.jpg',
            'jalón' => 'img/maquinas/polea.jpg',
            'airbike' => 'img/maquinas/airbike.jpg',
            'bici' => 'img/maquinas/airbike.jpg',
            'spinning' => 'img/maquinas/airbike.jpg',
            'banco' => 'img/maquinas/banco.jpg',
            'press' => 'img/maquinas/banco.jpg',
            'pecho' => 'img/maquinas/banco.jpg',
        ];
        foreach ($mapa as $clave => $ruta) {
            if (str_contains($t, $clave) && file_exists(public_path($ruta))) {
                return asset($ruta);
            }
        }

        return file_exists(public_path('img/branding/studio_hero.jpg'))
            ? asset('img/branding/studio_hero.jpg')
            : asset('img/maquinas/banco.jpg');
    };

    $resolverImagenPlan = function (?string $nombre): string {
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

<div id="top-inicio">
    <!-- ====================================================================== -->
    <!-- HERO PANORÁMICO EDITORIAL CON ONDA CURVA (ESTILO REFERENCIA + PALETA)  -->
    <!-- ====================================================================== -->
    <section class="relative overflow-hidden bg-[#1D0045] text-white pt-28 sm:pt-32 pb-36 sm:pb-44">
        <img src="{{ $heroImg }}" alt="Entrenamiento FitManager Pro Studio"
             class="absolute inset-0 w-full h-full object-cover object-center opacity-40 fm-hero-bg pointer-events-none">
        <div class="absolute inset-0 bg-gradient-to-r from-[#1D0045]/95 via-[#420093]/82 to-[#5B21B6]/55 pointer-events-none"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-[#1D0045]/85 via-transparent to-[#1D0045]/50 pointer-events-none"></div>

        <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 space-y-5 fm-fade-up">
                    <div class="flex flex-wrap items-center gap-2">
                        <span id="hero-status-pill"
                              class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full border text-xs font-bold uppercase tracking-wider {{ $enSalaAhora ? 'bg-success-container text-on-success-container border-success/30' : 'bg-white/15 text-white border-white/25' }}">
                            <span class="w-2 h-2 rounded-full {{ $enSalaAhora ? 'bg-success fm-pulse-live' : 'bg-accent' }}"></span>
                            <span id="hero-status-text">{{ $enSalaAhora ? 'Entrenando en Sala' : 'Bienvenidos a FitManager Pro' }}</span>
                        </span>
                        <span id="cliente-live-clock" class="font-mono text-xs text-white/90 tabular-nums px-3 py-1.5 rounded-full bg-black/25 border border-white/15">--:--:--</span>
                        <span class="font-mono text-xs text-white/90 px-3 py-1.5 rounded-full bg-white/10 border border-white/15">
                            Aforo: {{ $aforoActual ?? 0 }}/{{ $capacidadMaxima ?? 60 }}
                        </span>
                    </div>

                    <div>
                        <h1 class="font-headline text-4xl sm:text-5xl lg:text-[52px] font-extrabold tracking-tight leading-[1.06] text-white">
                            ¡A entrenar,<br class="hidden sm:inline"> {{ auth()->user()->nombre }}!
                        </h1>
                        <p class="text-base sm:text-lg text-brand-100 font-medium mt-3">
                            Tu Gimnasio Inteligente • Pase QR y Rutinas en Vivo
                        </p>
                        <p class="text-xs sm:text-sm text-white/80 mt-2 max-w-xl leading-relaxed">
                            Acércate a las tarjetas interactivas para voltearlas y descubrir tu progreso, o haz clic para acceder directo a tu pase QR, membresía o rutina.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:flex sm:flex-wrap gap-3 pt-2">
                        <button type="button" id="btn-marcar-movil" onclick="marcarAsistenciaMovil()"
                                class="fm-btn min-h-[50px] px-6 py-3 rounded-xl font-bold text-sm flex items-center justify-center gap-2 shadow-amber-glow {{ $enSalaAhora ? 'bg-[#FFDAD6] text-[#410002] hover:bg-[#ffc7c0]' : 'bg-accent text-on-accent hover:bg-[#fbbf24]' }}">
                            <span id="btn-marcar-icon" class="material-symbols-outlined text-[21px]">{{ $enSalaAhora ? 'logout' : 'login' }}</span>
                            <span id="btn-marcar-label">{{ $enSalaAhora ? 'Marcar Salida Ahora' : 'Marcar Entrada desde Teléfono' }}</span>
                        </button>

                        <button type="button" onclick="irAlEscanerMovil()"
                                class="fm-btn min-h-[50px] px-6 py-3 rounded-xl border-2 border-white/70 bg-white/10 hover:bg-white hover:text-brand-900 backdrop-blur-md text-white font-bold text-sm flex items-center justify-center gap-2 transition">
                            <span class="material-symbols-outlined text-[20px]">qr_code_scanner</span>
                            <span>Escanear QR Puerta</span>
                        </button>
                    </div>
                </div>

                <!-- Retrato Editorial Destacado -->
                <div class="hidden lg:flex lg:col-span-5 justify-end">
                    <div class="relative w-72 h-[340px] fm-float">
                        <div class="absolute inset-0 rounded-[28px] overflow-hidden border-2 border-white/25 shadow-floating bg-brand-900">
                            <img src="{{ $coachImg }}" alt="FitManager Studio Coach" class="w-full h-full object-cover object-top">
                            <div class="absolute inset-x-0 bottom-0 p-4 bg-gradient-to-t from-[#1D0045]/95 via-[#2E006B]/70 to-transparent flex items-center justify-between">
                                <div>
                                    <p class="font-headline font-bold text-base text-white">{{ $membresia->plan->nombre_plan ?? 'Sin Plan Activo' }}</p>
                                    <p class="font-mono text-[11px] text-brand-200 tabular-nums">
                                        {{ $tieneMembresiaVigente ? $diasRestantes . ' días restantes' : 'Requiere renovación' }}
                                    </p>
                                </div>
                                <span class="w-3 h-3 rounded-full {{ $tieneMembresiaVigente ? 'bg-accent' : 'bg-rose-400' }}"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Onda Curva Inferior Asimétrica -->
        <svg class="absolute bottom-0 left-0 w-full h-16 sm:h-24 text-studio-surface pointer-events-none" viewBox="0 0 1440 120" preserveAspectRatio="none">
            <path d="M0,45 Q540,125 1440,10 L1440,120 L0,120 Z" fill="currentColor"></path>
        </svg>
    </section>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10 sm:space-y-12">
        <!-- Alertas Flash -->
        @if(session('success'))
            <div class="fm-fade-up p-4 rounded-2xl bg-success-container border border-success/25 text-on-success-container text-xs sm:text-sm font-semibold flex items-center gap-3 shadow-card">
                <span class="material-symbols-outlined text-[20px] text-success shrink-0">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="fm-fade-up p-4 rounded-2xl bg-studio-error-container border border-studio-error/25 text-[#410002] text-xs sm:text-sm font-semibold flex items-center gap-3 shadow-card">
                <span class="material-symbols-outlined text-[20px] text-studio-error shrink-0">error</span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- ================================================================== -->
        <!-- 4 TARJETAS ESCALONADAS 3D FLIP + SCALE SUPERPUESTAS AL HERO        -->
        <!-- ================================================================== -->
        <section class="relative z-20 -mt-28 sm:-mt-32">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 lg:gap-6 items-stretch">
                <!-- TARJETA 1 DESTACADA ROYAL VIOLET: Estado en Sala -->
                <div id="card-estado-sala" onclick="marcarAsistenciaMovil()" role="button" tabindex="0"
                     class="fm-flip-card h-[300px] lg:translate-y-6">
                    <div class="fm-flip-inner">
                        <div class="fm-flip-face fm-flip-front bg-gradient-to-br from-[#7C3AED] via-[#5B21B6] to-[#420093] text-white border border-brand-400/50 flex flex-col justify-between">
                            <div class="relative h-32 overflow-hidden">
                                <img src="{{ asset('img/modulos/qr_access.jpg') }}" alt="Estado en Sala" class="w-full h-full object-cover opacity-80">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#5B21B6] via-[#5B21B6]/40 to-transparent"></div>
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-white/20 backdrop-blur-md text-[10px] font-bold uppercase">Check-In 1-Tap</span>
                            </div>
                            <div class="p-5 pt-2 flex-1 flex flex-col justify-between">
                                <div>
                                    <h3 id="kpi-sala-estado" class="font-headline text-xl font-bold leading-tight">
                                        {{ $enSalaAhora ? 'En Sala' : 'Fuera del Club' }}
                                    </h3>
                                    <p id="kpi-sala-detalle" class="font-mono text-[11px] text-white/85 mt-1 tabular-nums">
                                        @if($enSalaAhora)
                                            Entró {{ $asistenciaActiva->fecha_hora_entrada->format('H:i') }} • <span id="live-session-duration">00:00</span>
                                        @else
                                            Acerca para voltear o marcar ingreso
                                        @endif
                                    </p>
                                </div>
                                <div class="flex items-center justify-between pt-2 border-t border-white/15">
                                    <span class="px-3 py-1 rounded-lg bg-white text-brand-900 font-bold text-[11px]">
                                        <span id="kpi-sala-btn-txt">{{ $enSalaAhora ? 'Registrar salida' : 'Marcar entrada' }}</span>
                                    </span>
                                    <span class="material-symbols-outlined text-accent text-[18px]">flip</span>
                                </div>
                            </div>
                        </div>
                        <div class="fm-flip-face fm-flip-back bg-gradient-to-br from-[#2E006B] to-[#5B21B6] text-white border border-accent/50 p-5 flex flex-col justify-between">
                            <div>
                                <span class="font-mono text-[10px] uppercase tracking-widest text-accent font-bold">Acceso Biométrico</span>
                                <h3 class="font-headline text-xl font-bold mt-1.5">Tu Estado en el Club</h3>
                                <p class="text-xs text-white/85 mt-2 leading-relaxed">
                                    Registra tu entrada o salida directo desde tu teléfono sin hacer fila en recepción.
                                </p>
                            </div>
                            <span class="fm-flip-cta w-full py-2.5 px-4 rounded-xl bg-accent text-on-accent font-bold text-xs flex items-center justify-center gap-1.5">
                                <span id="kpi-sala-btn-icon" class="material-symbols-outlined text-[16px]">{{ $enSalaAhora ? 'logout' : 'login' }}</span>
                                <span>{{ $enSalaAhora ? 'Marcar Salida Ahora' : 'Marcar Entrada Ahora' }}</span>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- TARJETA 2: Mi Membresía -->
                <a href="#seccion-membresia" class="fm-flip-card h-[300px] lg:translate-y-2">
                    <div class="fm-flip-inner">
                        <div class="fm-flip-face fm-flip-front bg-white border border-studio-outline/70 flex flex-col justify-between">
                            <div class="relative h-32 overflow-hidden">
                                <img src="{{ asset('img/modulos/membresias.jpg') }}" alt="Mi Membresía" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/55 to-transparent"></div>
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full {{ $tieneMembresiaVigente ? 'bg-success-container text-on-success-container' : 'bg-studio-error-container text-[#410002]' }} font-mono text-[10px] font-bold">
                                    <span id="kpi-dias-restantes">{{ $diasRestantes ?? 0 }}</span> DÍAS
                                </span>
                            </div>
                            <div class="p-5 pt-3 flex-1 flex flex-col justify-between">
                                <div>
                                    <h3 class="font-headline text-xl font-bold text-brand-900 leading-tight">Mi Membresía</h3>
                                    <p class="text-xs text-studio-muted mt-1 truncate">
                                        {{ $membresia->plan->nombre_plan ?? ($ultimaMembresia->plan->nombre_plan ?? 'Elige tu plan ideal') }}
                                    </p>
                                </div>
                                <div class="flex items-center justify-between pt-2 border-t border-studio-outline/50">
                                    <span class="px-3 py-1.5 rounded-lg bg-brand-600 text-white font-bold text-[11px]">Ver Plan</span>
                                    <span class="material-symbols-outlined text-brand-500 text-[18px]">flip</span>
                                </div>
                            </div>
                        </div>
                        <div class="fm-flip-face fm-flip-back bg-gradient-to-br from-[#420093] to-[#5B21B6] text-white p-5 flex flex-col justify-between border border-brand-400/60">
                            <div>
                                <span class="font-mono text-[10px] uppercase tracking-widest text-brand-200 font-bold">Suscripción Activa</span>
                                <h3 class="font-headline text-xl font-bold mt-1.5">{{ $diasRestantes ?? 0 }} días vigentes</h3>
                                <p class="text-xs text-white/85 mt-2 leading-relaxed">
                                    Revisa tu tarjeta VIP, comprobantes digitales o renueva en segundos desde tu móvil.
                                </p>
                                <div class="w-full h-2 rounded-full bg-white/20 overflow-hidden mt-3">
                                    <div class="h-full rounded-full bg-accent" style="width: {{ $porcentajeMembresia ?? 0 }}%"></div>
                                </div>
                            </div>
                            <span class="fm-flip-cta w-full py-2.5 px-4 rounded-xl bg-accent text-on-accent font-bold text-xs flex items-center justify-center gap-1.5">
                                <span>Ir a Membresía</span>
                                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                            </span>
                        </div>
                    </div>
                </a>

                <!-- TARJETA 3: Entrenamiento Hoy -->
                <a href="#seccion-rutina" class="fm-flip-card h-[300px] lg:-translate-y-2">
                    <div class="fm-flip-inner">
                        <div class="fm-flip-face fm-flip-front bg-white border border-studio-outline/70 flex flex-col justify-between">
                            <div class="relative h-32 overflow-hidden">
                                <img src="{{ asset('img/modulos/rutinas.jpg') }}" alt="Entrenamiento Hoy" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/55 to-transparent"></div>
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-white/90 text-brand-800 font-mono text-[10px] font-bold">
                                    <span id="kpi-asistencias-mes">{{ $asistenciasMes ?? 0 }}</span> VISITAS MES
                                </span>
                            </div>
                            <div class="p-5 pt-3 flex-1 flex flex-col justify-between">
                                <div>
                                    <h3 class="font-headline text-xl font-bold text-brand-900 leading-tight">Rutina de Hoy</h3>
                                    <p class="text-xs text-studio-muted mt-1">{{ $completadosCount }} de {{ $totalEjercicios }} ejercicios completados.</p>
                                </div>
                                <div class="flex items-center justify-between pt-2 border-t border-studio-outline/50">
                                    <span class="px-3 py-1.5 rounded-lg bg-brand-600 text-white font-bold text-[11px]">Entrenar</span>
                                    <span class="material-symbols-outlined text-brand-500 text-[18px]">flip</span>
                                </div>
                            </div>
                        </div>
                        <div class="fm-flip-face fm-flip-back bg-gradient-to-br from-[#420093] to-[#5B21B6] text-white p-5 flex flex-col justify-between border border-brand-400/60">
                            <div>
                                <span class="font-mono text-[10px] uppercase tracking-widest text-brand-200 font-bold">Sesión Interactiva</span>
                                <h3 class="font-headline text-xl font-bold mt-1.5">Progreso {{ $porcentajeInicial }}%</h3>
                                <p class="text-xs text-white/85 mt-2 leading-relaxed">
                                    Registra tus cargas en kg, activa el cronómetro de descanso automático y sincroniza con tu coach.
                                </p>
                            </div>
                            <span class="fm-flip-cta w-full py-2.5 px-4 rounded-xl bg-accent text-on-accent font-bold text-xs flex items-center justify-center gap-1.5">
                                <span>Ir a mi Rutina</span>
                                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                            </span>
                        </div>
                    </div>
                </a>

                <!-- TARJETA 4: Aforo del Club & Motor IA -->
                <a href="{{ route('rutinas.index') }}" class="fm-flip-card h-[300px] lg:-translate-y-6">
                    <div class="fm-flip-inner">
                        <div class="fm-flip-face fm-flip-front bg-white border border-studio-outline/70 flex flex-col justify-between">
                            <div class="relative h-32 overflow-hidden">
                                <img src="{{ asset('img/modulos/aforo.jpg') }}" alt="Aforo y Rutinas IA" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/55 to-transparent"></div>
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-warning-container text-on-warning-container font-mono text-[10px] font-bold">
                                    AFORO {{ $aforoActual ?? 0 }}/{{ $capacidadMaxima ?? 60 }}
                                </span>
                            </div>
                            <div class="p-5 pt-3 flex-1 flex flex-col justify-between">
                                <div>
                                    <h3 class="font-headline text-xl font-bold text-brand-900 leading-tight">Rutinas &amp; IA</h3>
                                    <p class="text-xs text-studio-muted mt-1">
                                        {{ ($porcentajeAforo ?? 0) > 80 ? 'Hora Pico en sala' : (($porcentajeAforo ?? 0) > 50 ? 'Afluencia Moderada' : 'Sala Despejada ahora') }}
                                    </p>
                                </div>
                                <div class="flex items-center justify-between pt-2 border-t border-studio-outline/50">
                                    <span class="px-3 py-1.5 rounded-lg bg-brand-600 text-white font-bold text-[11px]">Explorar</span>
                                    <span class="material-symbols-outlined text-brand-500 text-[18px]">flip</span>
                                </div>
                            </div>
                        </div>
                        <div class="fm-flip-face fm-flip-back bg-gradient-to-br from-[#420093] to-[#5B21B6] text-white p-5 flex flex-col justify-between border border-brand-400/60">
                            <div>
                                <span class="font-mono text-[10px] uppercase tracking-widest text-brand-200 font-bold">Catálogo Completo</span>
                                <h3 class="font-headline text-xl font-bold mt-1.5">Motor de Rutinas IA</h3>
                                <p class="text-xs text-white/85 mt-2 leading-relaxed">
                                    Explora todas tus rutinas asignadas, descubre ejercicios por músculo y entrena con guía visual.
                                </p>
                            </div>
                            <span class="fm-flip-cta w-full py-2.5 px-4 rounded-xl bg-accent text-on-accent font-bold text-xs flex items-center justify-center gap-1.5">
                                <span>Entrar a Rutinas IA</span>
                                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                            </span>
                        </div>
                    </div>
                </a>
            </div>
        </section>

    <!-- ====================================================================== -->
    <!-- SECCIÓN 1: PASE QR DE ACCESO SEGURO & ESCÁNER MÓVIL DE ENTRADA         -->
    <!-- ====================================================================== -->
    <section id="seccion-qr" class="grid grid-cols-1 lg:grid-cols-12 gap-5 scroll-mt-20">
        <!-- Tarjeta Principal QR Interactiva -->
        <div class="lg:col-span-7 fm-card rounded-2xl p-5 sm:p-7 flex flex-col justify-between">
            <div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                    <div>
                        <span class="inline-flex items-center gap-1.5 font-mono text-[10px] font-bold uppercase tracking-wider text-brand-700 bg-studio-secondary-container px-2.5 py-1 rounded-full">
                            <span class="material-symbols-outlined text-[14px]">shield_lock</span>
                            Control Biométrico &amp; QR
                        </span>
                        <h2 class="font-headline text-xl sm:text-2xl font-bold text-studio-ink mt-1.5">
                            Pase QR de Acceso Seguro
                        </h2>
                        <p class="text-xs text-studio-muted mt-0.5">
                            Muestra tu pase dinámico en recepción o escanea el QR de la puerta con tu celular.
                        </p>
                    </div>
                </div>

                <!-- Switcher de 2 Pestañas cómodo para el pulgar -->
                <div class="grid grid-cols-2 gap-1.5 p-1.5 rounded-xl bg-studio-surface-low border border-studio-outline/70 mb-5">
                    <button type="button" id="qr-tab-pase" onclick="cambiarModoQrCliente('pase')"
                            class="min-h-[42px] px-3 py-2 rounded-lg text-xs font-bold bg-white text-brand-800 shadow-card transition flex items-center justify-center gap-1.5">
                        <span class="material-symbols-outlined text-[18px]">qr_code_2</span>
                        <span>Mi Pase QR</span>
                    </button>
                    <button type="button" id="qr-tab-escanear" onclick="cambiarModoQrCliente('escanear')"
                            class="min-h-[42px] px-3 py-2 rounded-lg text-xs font-bold text-studio-muted hover:text-studio-ink transition flex items-center justify-center gap-1.5">
                        <span class="material-symbols-outlined text-[18px]">photo_camera</span>
                        <span>Escanear Puerta</span>
                    </button>
                </div>

                <!-- PANEL A: MI PASE QR DINÁMICO -->
                <div id="panel-qr-pase" class="text-center">
                    <div id="qr-placeholder" class="py-6 px-4 rounded-2xl bg-studio-surface border border-dashed border-studio-outline flex flex-col items-center justify-center gap-3">
                        <div class="w-16 h-16 rounded-2xl bg-studio-secondary-container text-brand-800 flex items-center justify-center shadow-sm">
                            <span class="material-symbols-outlined text-[34px]">qr_code_2</span>
                        </div>
                        <div class="max-w-xs">
                            <p class="font-headline font-bold text-base text-studio-ink">Tu código se renueva cada 60 segundos</p>
                            <p class="text-xs text-studio-muted mt-1">
                                {{ $tieneMembresiaVigente ? 'Toca el botón para generar tu pase de un solo uso y presentarlo en recepción.' : 'Tu membresía está inactiva. Activa o renueva tu plan para habilitar el pase QR.' }}
                            </p>
                        </div>
                    </div>

                    <!-- Contenedor QR Activo -->
                    <div id="qr-container" class="hidden my-2 space-y-4">
                        <div class="flex items-center justify-center gap-2">
                            <span id="qr-action-badge" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-success-container text-on-success-container">
                                Pase QR de Entrada
                            </span>
                            <span class="font-mono text-xs font-bold text-brand-700 bg-studio-surface-low px-2.5 py-1 rounded-full border border-studio-outline/70">
                                #<span id="qr-short-code">--------</span>
                            </span>
                        </div>

                        <div class="relative inline-block p-2 rounded-2xl bg-gradient-to-tr from-[#420093] via-[#5B21B6] to-[#F59E0B] shadow-glow">
                            <div class="bg-white p-4 rounded-xl relative overflow-hidden">
                                <img id="qr-image" src="" alt="Código QR de Acceso" class="w-52 h-52 sm:w-56 sm:h-56 mx-auto rounded-lg">
                                <div class="fm-qr-laser"></div>
                            </div>
                        </div>

                        <!-- Barra de Vigencia en Vivo -->
                        <div class="max-w-xs mx-auto space-y-1.5">
                            <div class="flex items-center justify-between text-xs font-mono font-bold">
                                <span class="text-success inline-flex items-center gap-1">
                                    <span class="w-2 h-2 rounded-full bg-success fm-pulse-live"></span> Válido
                                </span>
                                <span id="qr-timer" class="text-brand-800 tabular-nums">Expira en 60s</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-studio-surface-high overflow-hidden">
                                <div id="qr-ring-bar" class="h-full bg-success rounded-full transition-all duration-1000 linear" style="width: 100%;"></div>
                            </div>
                        </div>

                        <button id="btn-refrescar-qr" type="button"
                                class="fm-btn inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-studio-surface-low hover:bg-studio-secondary-container text-brand-800 font-bold text-xs border border-studio-outline/70">
                            <span class="material-symbols-outlined text-[17px]">refresh</span>
                            <span>Regenerar Código</span>
                        </button>
                    </div>

                    <div class="mt-5">
                        @if($tieneMembresiaVigente)
                            <button id="btn-generar-qr" type="button"
                                    class="fm-btn w-full min-h-[50px] px-6 py-3.5 rounded-xl bg-brand-600 hover:bg-brand-800 text-white font-bold text-sm shadow-glow flex items-center justify-center gap-2">
                                <span class="material-symbols-outlined text-[20px]">qr_code_2</span>
                                <span>Generar Nuevo Pase QR</span>
                            </button>
                        @else
                            <a href="#seccion-membresia"
                               class="fm-btn w-full min-h-[50px] px-6 py-3.5 rounded-xl bg-accent hover:bg-[#fbbf24] text-on-accent font-bold text-sm shadow-amber-glow flex items-center justify-center gap-2">
                                <span class="material-symbols-outlined text-[20px]">bolt</span>
                                <span>Renovar Membresía para Habilitar QR</span>
                            </a>
                        @endif
                    </div>

                    <p id="qr-error" class="text-studio-error text-xs font-semibold mt-3 hidden bg-studio-error-container/60 p-2.5 rounded-lg"></p>
                </div>

                <!-- PANEL B: ESCÁNER DE CÁMARA DEL TELÉFONO PARA QR DE PUERTA -->
                <div id="panel-qr-escanear" class="hidden space-y-4">
                    <div class="rounded-2xl overflow-hidden bg-[#1D1A23] border border-studio-outline relative min-h-[250px] flex flex-col items-center justify-center p-4 text-center">
                        <div id="mobile-qr-reader" class="w-full max-w-sm mx-auto rounded-xl overflow-hidden"></div>
                        <div id="mobile-scanner-idle" class="space-y-3 py-4">
                            <div class="w-14 h-14 rounded-2xl bg-white/10 text-accent flex items-center justify-center mx-auto">
                                <span class="material-symbols-outlined text-[30px]">qr_code_scanner</span>
                            </div>
                            <p class="text-white font-headline font-bold text-base">Escanea el QR de la Puerta</p>
                            <p class="text-white/70 text-xs max-w-xs mx-auto">
                                Apunta la cámara de tu teléfono al QR del Kiosko en recepción para registrar tu entrada o salida automáticamente.
                            </p>
                            <button type="button" onclick="iniciarCamaraCliente()"
                                    class="fm-btn min-h-[46px] px-5 py-2.5 rounded-xl bg-accent text-on-accent font-bold text-xs inline-flex items-center gap-2">
                                <span class="material-symbols-outlined text-[18px]">videocam</span>
                                <span>Activar Cámara Ahora</span>
                            </button>
                        </div>
                    </div>

                    <div id="mobile-scanner-controls" class="hidden flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-success inline-flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-success fm-pulse-live"></span> Cámara buscando código QR...
                        </span>
                        <button type="button" onclick="detenerCamaraCliente()"
                                class="px-3.5 py-2 rounded-lg bg-studio-error-container text-[#410002] text-xs font-bold">
                            Detener
                        </button>
                    </div>

                    <div class="p-3.5 rounded-xl bg-studio-surface-low border border-studio-outline/70 flex flex-col sm:flex-row items-center justify-between gap-3">
                        <p class="text-xs text-studio-muted">¿Sin cámara disponible? Marca tu entrada directo con un toque:</p>
                        <button type="button" onclick="marcarAsistenciaMovil()"
                                class="fm-btn w-full sm:w-auto px-4 py-2.5 rounded-xl bg-brand-600 text-white font-bold text-xs shrink-0">
                            Marcar 1-Tap
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Historial Reciente de Accesos del Atleta -->
        <div class="lg:col-span-5 fm-card rounded-2xl p-5 sm:p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 pb-4 border-b border-studio-outline/60">
                    <div>
                        <h3 class="font-headline text-lg font-bold text-studio-ink">Mis Últimas Entradas</h3>
                        <p class="text-xs text-studio-muted">Historial sincronizado en tiempo real</p>
                    </div>
                    <span class="w-10 h-10 rounded-xl bg-studio-surface-low text-brand-700 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">history</span>
                    </span>
                </div>

                <div id="historial-asistencias-lista" class="divide-y divide-studio-outline/50 mt-2 max-h-[340px] overflow-y-auto pr-1">
                    @forelse($historialAsistencias ?? [] as $asist)
                        @php
                            $estaActiva = is_null($asist->fecha_hora_salida);
                            $durMin = $asist->fecha_hora_salida
                                ? max(1, (int) $asist->fecha_hora_entrada->diffInMinutes($asist->fecha_hora_salida))
                                : null;
                        @endphp
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 {{ $estaActiva ? 'bg-success-container text-success' : 'bg-studio-surface-low text-brand-700' }}">
                                    <span class="material-symbols-outlined text-[19px]">{{ $estaActiva ? 'directions_run' : 'check_circle' }}</span>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-studio-ink">{{ $asist->fecha_hora_entrada->format('d/m/Y') }}</p>
                                    <p class="font-mono text-[11px] text-studio-muted tabular-nums">
                                        {{ $asist->fecha_hora_entrada->format('H:i') }} → {{ $asist->fecha_hora_salida ? $asist->fecha_hora_salida->format('H:i') : 'En curso' }}
                                    </p>
                                </div>
                            </div>
                            @if($estaActiva)
                                <span class="px-2.5 py-1 rounded-full bg-success-container text-on-success-container text-[10px] font-bold shrink-0">En Sala</span>
                            @else
                                <span class="font-mono text-xs font-semibold text-studio-muted bg-studio-surface-low px-2.5 py-1 rounded-full shrink-0">{{ $durMin }}m</span>
                            @endif
                        </div>
                    @empty
                        <div class="py-10 text-center space-y-2">
                            <span class="material-symbols-outlined text-[34px] text-studio-outline">event_available</span>
                            <p class="text-xs font-semibold text-studio-muted">Aún no registras asistencias.</p>
                            <p class="text-[11px] text-studio-muted/80">Usa el botón "Marcar Entrada" al llegar al club.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-studio-outline/50 flex items-center justify-between text-[11px] text-studio-muted">
                <span>CI Atleta: <strong class="font-mono text-studio-ink">{{ $user->ci_nit ?? 'S/N' }}</strong></span>
                <span class="inline-flex items-center gap-1 text-brand-700 font-semibold">
                    <span class="material-symbols-outlined text-[14px]">cloud_done</span> Supabase Live
                </span>
            </div>
        </div>
    </section>

    <!-- ====================================================================== -->
    <!-- SECCIÓN 2: MI MEMBRESÍA DIGITAL, CATÁLOGO DE PLANES Y COMPROBANTES     -->
    <!-- ====================================================================== -->
    <section id="seccion-membresia" class="space-y-5 scroll-mt-20">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
            <div>
                <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-brand-700">Suscripción &amp; Beneficios</span>
                <h2 class="font-headline text-2xl sm:text-3xl font-bold text-studio-ink">Mi Membresía &amp; Planes</h2>
                <p class="text-xs text-studio-muted mt-0.5">Consulta tu vigencia, renueva en segundos o cambia de plan directamente desde tu móvil.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <!-- Tarjeta Digital VIP de Membresía -->
            <div class="lg:col-span-5 relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#2E006B] via-[#420093] to-[#5B21B6] text-white p-6 shadow-floating flex flex-col justify-between min-h-[250px] group">
                <div class="absolute -right-12 -top-12 w-44 h-44 rounded-full bg-accent/20 blur-2xl group-hover:scale-125 transition duration-500 pointer-events-none"></div>
                <div class="absolute -left-10 -bottom-10 w-44 h-44 rounded-full bg-purple-400/20 blur-2xl pointer-events-none"></div>

                <div class="relative z-10 flex items-start justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        @if($logoImg)
                            <img src="{{ $logoImg }}" alt="FitManager" class="w-9 h-9 rounded-xl bg-white/95 p-1 object-contain">
                        @endif
                        <div>
                            <p class="font-headline font-bold text-sm leading-tight">FitManager Pass</p>
                            <p class="font-mono text-[10px] uppercase tracking-widest text-white/75">Member ID • {{ $user->ci_nit ?? 'S/N' }}</p>
                        </div>
                    </div>
                    @if($tieneMembresiaVigente)
                        <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-success-container text-on-success-container inline-flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-success"></span> Vigente
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-warning-container text-on-warning-container inline-flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-warning"></span> {{ $ultimaMembresia->estado_membresia ?? 'Sin Plan' }}
                        </span>
                    @endif
                </div>

                <div class="relative z-10 my-5">
                    <p class="text-[11px] uppercase tracking-wider text-white/70 font-semibold">Plan Contratado</p>
                    <h3 class="font-headline text-2xl sm:text-3xl font-bold mt-0.5">
                        {{ $membresia->plan->nombre_plan ?? ($ultimaMembresia->plan->nombre_plan ?? 'Elige un Plan') }}
                    </h3>
                    <p class="text-xs text-white/80 mt-1">{{ $user->nombre }} {{ $user->apellido }}</p>
                </div>

                <div class="relative z-10 space-y-3">
                    <div class="grid grid-cols-2 gap-3 bg-white/10 border border-white/15 rounded-xl p-3 font-mono text-xs">
                        <div>
                            <span class="text-[10px] text-white/70 block uppercase">Inicio</span>
                            <span class="font-bold">{{ $membresia?->fecha_inicio?->format('d/m/Y') ?? ($ultimaMembresia?->fecha_inicio?->format('d/m/Y') ?? '--/--/----') }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] text-white/70 block uppercase">Vencimiento</span>
                            <span class="font-bold text-accent">{{ $membresia?->fecha_fin?->format('d/m/Y') ?? ($ultimaMembresia?->fecha_fin?->format('d/m/Y') ?? '--/--/----') }}</span>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between text-[11px] font-mono mb-1">
                            <span class="text-white/80">Vigencia restante</span>
                            <span class="font-bold text-accent">{{ $diasRestantes ?? 0 }} días</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-white/20 overflow-hidden">
                            <div class="h-full bg-accent rounded-full transition-all duration-500" style="width: {{ $porcentajeMembresia ?? 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Comprobantes de Pago del Cliente -->
            <div class="lg:col-span-7 fm-card rounded-2xl p-5 sm:p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 pb-3.5 border-b border-studio-outline/60">
                        <div>
                            <h3 class="font-headline text-lg font-bold text-studio-ink">Mis Comprobantes de Pago</h3>
                            <p class="text-xs text-studio-muted">Historial de renovaciones y abonos acreditados</p>
                        </div>
                        <span class="font-mono text-xs font-bold text-brand-700 bg-studio-surface-low px-3 py-1 rounded-full">
                            {{ count($pagosCliente ?? []) }} recibos
                        </span>
                    </div>

                    <div class="divide-y divide-studio-outline/50 mt-2 max-h-[220px] overflow-y-auto pr-1">
                        @forelse($pagosCliente ?? [] as $pago)
                            <div class="py-3 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-xl bg-studio-surface-low text-brand-700 flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[19px]">receipt_long</span>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-studio-ink truncate">
                                            {{ $pago->membresia->plan->nombre_plan ?? 'Membresía FitManager' }}
                                        </p>
                                        <p class="font-mono text-[11px] text-studio-muted">
                                            #REC-{{ str_pad((string) $pago->id_pago, 5, '0', STR_PAD_LEFT) }} • {{ \Carbon\Carbon::parse($pago->fecha_pago)->format('d/m/Y H:i') }}
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <p class="font-mono text-sm font-bold text-success tabular-nums">${{ number_format($pago->monto, 2) }}</p>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-studio-secondary-container text-brand-800">{{ $pago->metodo_pago }}</span>
                                </div>
                            </div>
                        @empty
                            <div class="py-8 text-center text-xs text-studio-muted">
                                Aún no tienes comprobantes registrados. Al activar o renovar un plan aparecerá tu recibo aquí.
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-studio-outline/50 flex flex-wrap items-center justify-between gap-2 text-xs text-studio-muted">
                    <span>¿Necesitas renovar hoy? Selecciona un plan abajo:</span>
                    <span class="font-semibold text-brand-700">Activación 100% inmediata</span>
                </div>
            </div>
        </div>

        <!-- Catálogo Visual de Planes con Tarjetas 3D Flip + Scale -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($planes ?? [] as $p)
                @php
                    $esPlanActual = $tieneMembresiaVigente && (int) $membresia->id_plan === (int) $p->id_plan;
                    $planImg = $resolverImagenPlan($p->nombre_plan);
                @endphp
                <div onclick="abrirModalContratarPlan({{ $p->id_plan }}, '{{ addslashes($p->nombre_plan) }}', '{{ number_format($p->precio, 2) }}', {{ $p->duracion_dias }}, {{ $esPlanActual ? 'true' : 'false' }})"
                     role="button" tabindex="0"
                     class="fm-flip-card h-[320px]">
                    <div class="fm-flip-inner">
                        <!-- CARA FRONTAL: Fotografía + Precio + Subtítulo -->
                        <div class="fm-flip-face fm-flip-front bg-brand-950 text-white border {{ $esPlanActual ? 'border-accent ring-2 ring-accent/60' : 'border-studio-outline/50' }}">
                            <img src="{{ $planImg }}" alt="{{ $p->nombre_plan }}" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#1D0045]/95 via-[#420093]/45 to-transparent"></div>
                            <div class="absolute top-3.5 left-3.5 right-3.5 flex items-center justify-between gap-2">
                                <span class="font-mono text-[11px] font-bold px-3 py-1 rounded-full bg-black/50 backdrop-blur-md text-white border border-white/20">
                                    {{ $p->duracion_dias }} días
                                </span>
                                @if($esPlanActual)
                                    <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full bg-accent text-on-accent">
                                        Tu Plan Actual
                                    </span>
                                @endif
                            </div>
                            <div class="absolute bottom-5 inset-x-5">
                                <h3 class="font-headline text-2xl font-extrabold leading-tight">{{ $p->nombre_plan }}</h3>
                                <div class="flex items-baseline gap-1.5 mt-1">
                                    <span class="font-headline text-3xl font-extrabold text-accent tabular-nums">${{ number_format($p->precio, 2) }}</span>
                                    <span class="text-xs text-white/80">/ {{ $p->duracion_dias }} días</span>
                                </div>
                                <p class="text-[11px] text-brand-100 mt-2 inline-flex items-center gap-1">
                                    <span>Acerca para ver beneficios</span>
                                    <span class="material-symbols-outlined text-[15px] text-accent">360</span>
                                </p>
                            </div>
                        </div>

                        <!-- CARA TRASERA: Beneficios + Botón Activar/Renovar -->
                        <div class="fm-flip-face fm-flip-back bg-white border-2 border-brand-500 p-6 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="font-mono text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full bg-studio-secondary-container text-brand-800">
                                        {{ $p->duracion_dias }} días de acceso
                                    </span>
                                    <span class="font-headline text-xl font-extrabold text-brand-800 tabular-nums">${{ number_format($p->precio, 2) }}</span>
                                </div>
                                <h3 class="font-headline text-xl font-bold text-studio-ink mt-3">{{ $p->nombre_plan }}</h3>
                                <ul class="space-y-2 text-xs text-studio-muted mt-3">
                                    <li class="flex items-center gap-2">
                                        <span class="material-symbols-outlined text-[16px] text-success">check_circle</span>
                                        <span>Pase QR dinámico + Marca desde teléfono</span>
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <span class="material-symbols-outlined text-[16px] text-success">check_circle</span>
                                        <span>Acceso completo a musculación y cardio</span>
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <span class="material-symbols-outlined text-[16px] text-success">check_circle</span>
                                        <span>Rutinas IA y seguimiento de cargas en vivo</span>
                                    </li>
                                </ul>
                            </div>

                            <span class="fm-flip-cta w-full min-h-[44px] py-2.5 px-4 rounded-xl font-bold text-xs flex items-center justify-center gap-2 {{ $esPlanActual ? 'bg-accent text-on-accent shadow-amber-glow' : 'bg-brand-600 text-white shadow-glow' }}">
                                <span class="material-symbols-outlined text-[18px]">{{ $esPlanActual ? 'autorenew' : 'bolt' }}</span>
                                <span>{{ $esPlanActual ? 'Renovar +' . $p->duracion_dias . ' Días' : 'Activar Este Plan' }}</span>
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- ====================================================================== -->
    <!-- SECCIÓN 3: RUTINA INTERACTIVA EN TIEMPO REAL CON FOTOS DE MÁQUINAS     -->
    <!-- ====================================================================== -->
    <section id="seccion-rutina" class="fm-card rounded-2xl p-5 sm:p-7 space-y-6 scroll-mt-20">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-success-container text-on-success-container text-[11px] font-bold mb-2">
                    <span class="w-2 h-2 rounded-full bg-success fm-pulse-live"></span>
                    Sesión en Tiempo Real
                </span>
                <h2 class="font-headline text-2xl font-bold text-studio-ink">
                    {{ isset($rutinaActiva) && $rutinaActiva ? 'Tu Rutina de Hoy' : 'Rutina Sugerida para Hoy' }}
                </h2>
                <p class="text-xs text-studio-muted mt-0.5">
                    Enfoque: <strong class="text-brand-700">{{ $rutinaActiva->objetivo ?? 'Fuerza & Acondicionamiento' }}</strong>
                </p>
            </div>

            <!-- Temporizador de Descanso Táctil para Móvil -->
            <div class="bg-[#1D1A23] text-white p-4 rounded-2xl flex items-center justify-between sm:justify-start gap-4 shadow-floating">
                <div>
                    <span class="font-mono text-[10px] uppercase tracking-wider text-white/60 block">Descanso</span>
                    <span id="timer-display" class="font-mono text-2xl sm:text-3xl font-bold text-accent tabular-nums">00:00</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <button type="button" onclick="startRestTimer(60)" class="px-2.5 py-2 rounded-lg bg-white/10 hover:bg-white/20 font-mono text-[11px] font-bold transition">60s</button>
                    <button type="button" id="btn-timer-toggle" onclick="toggleTimer()" title="Iniciar/Pausar"
                            class="w-10 h-10 rounded-xl bg-brand-600 hover:bg-brand-500 text-white flex items-center justify-center transition">
                        <span class="material-symbols-outlined text-[20px]">play_arrow</span>
                    </button>
                    <button type="button" onclick="resetTimer()" title="Reiniciar"
                            class="w-10 h-10 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition">
                        <span class="material-symbols-outlined text-[19px]">restart_alt</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Barra de Progreso -->
        <div class="p-4 rounded-xl bg-studio-surface-low border border-studio-outline/70">
            <div class="flex justify-between items-center text-xs font-bold mb-2">
                <span class="text-studio-ink">Progreso de tu Entrenamiento</span>
                <span id="label-progreso" class="font-mono text-brand-700">{{ $completadosCount }} de {{ $totalEjercicios }} ({{ $porcentajeInicial }}%)</span>
            </div>
            <div class="w-full h-2.5 bg-white rounded-full overflow-hidden border border-studio-outline/50">
                <div id="bar-progreso" class="h-full bg-gradient-to-r from-[#420093] via-[#5B21B6] to-[#0D6E4F] rounded-full transition-all duration-500"
                     style="width: {{ $porcentajeInicial }}%;"></div>
            </div>
        </div>

        <!-- Tarjetas de Ejercicios con Fotos de Máquinas -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 fm-stagger" id="workout-cards-container">
            @foreach($detallesEjercicios as $index => $det)
                @php
                    $isCompleted = in_array($det->nombre_ejercicio, $completadosNombres ?? [], true);
                    $progresoGuardado = ($progresosHoy ?? collect())->firstWhere('nombre_ejercicio', $det->nombre_ejercicio);
                    $fotoEjercicio = $resolverImagenMaquina(($det->maquina->nombre_maquina ?? '') . ' ' . $det->nombre_ejercicio);
                @endphp
                <article class="exercise-card border rounded-2xl overflow-hidden transition-all duration-200 hover:-translate-y-1 {{ $isCompleted ? 'bg-[#F0FAF4] border-success/40 shadow-sm' : 'bg-white border-studio-outline/80 hover:border-brand-400 hover:shadow-floating' }}"
                         id="card-exercise-{{ $index }}"
                         data-index="{{ $index }}"
                         data-exercise="{{ $det->nombre_ejercicio }}"
                         data-rest="{{ $det->descanso_segundos ?? 60 }}"
                         data-series="{{ $det->series }}"
                         data-reps="{{ $det->repeticiones }}"
                         data-routine-id="{{ $rutinaActiva->id_rutina ?? '' }}"
                         data-detail-id="{{ $det->id_detalle ?? '' }}">

                    <!-- Mini Banner Fotográfico de Estación -->
                    <div class="h-28 relative overflow-hidden bg-brand-900">
                        <img src="{{ $fotoEjercicio }}" alt="{{ $det->nombre_ejercicio }}" class="w-full h-full object-cover opacity-85 transition duration-500 hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#1D1A23]/85 via-[#1D1A23]/30 to-transparent"></div>
                        <div class="absolute top-2.5 left-3 right-3 flex items-center justify-between">
                            <span class="w-7 h-7 rounded-lg font-mono text-xs font-bold flex items-center justify-center {{ $isCompleted ? 'bg-success text-white' : 'bg-white/95 text-brand-800' }}">
                                {{ $index + 1 }}
                            </span>
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full bg-black/50 backdrop-blur-sm text-white truncate max-w-[175px]">
                                {{ $det->maquina->nombre_maquina ?? 'Estación Libre' }}
                            </span>
                        </div>
                        <h4 class="absolute bottom-2.5 left-3 right-3 font-headline font-bold text-white text-base leading-tight {{ $isCompleted ? 'line-through opacity-80' : '' }}" id="title-{{ $index }}">
                            {{ $det->nombre_ejercicio }}
                        </h4>
                    </div>

                    <div class="p-4 space-y-3.5">
                        <div class="grid grid-cols-3 gap-2 text-center font-mono">
                            <div class="bg-studio-surface rounded-xl py-2 px-1 border border-studio-outline/50">
                                <span class="text-[10px] text-studio-muted uppercase block">Series</span>
                                <span class="font-bold text-studio-ink text-sm">{{ $det->series }}</span>
                            </div>
                            <div class="bg-studio-surface rounded-xl py-2 px-1 border border-studio-outline/50">
                                <span class="text-[10px] text-studio-muted uppercase block">Reps</span>
                                <span class="font-bold text-brand-700 text-sm">{{ $det->repeticiones }}</span>
                            </div>
                            <div class="bg-studio-surface rounded-xl py-2 px-1 border border-studio-outline/50">
                                <span class="text-[10px] text-studio-muted uppercase block">Pausa</span>
                                <span class="font-bold text-studio-ink text-sm">{{ $det->descanso_segundos ?? 60 }}s</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <label for="weight-{{ $index }}" class="text-xs font-bold text-studio-muted shrink-0">Peso:</label>
                            <input type="number" step="0.5" id="weight-{{ $index }}"
                                   value="{{ $progresoGuardado->peso_utilizado_kg ?? '' }}"
                                   placeholder="Ej. 40"
                                   class="w-full px-3 py-2 rounded-xl border border-studio-outline bg-studio-surface text-base sm:text-xs font-mono font-bold text-studio-ink focus:bg-white focus:border-brand-600 focus:ring-2 focus:ring-brand-500/20">
                            <span class="font-mono text-xs font-bold text-studio-muted">kg</span>
                        </div>

                        <button type="button" onclick="toggleExercise({{ $index }})" id="btn-complete-{{ $index }}"
                                class="fm-btn w-full min-h-[46px] py-2.5 px-4 rounded-xl font-bold text-xs uppercase tracking-wider flex items-center justify-center gap-2 {{ $isCompleted ? 'bg-success text-white hover:bg-[#09533B]' : 'bg-studio-surface-low text-brand-800 hover:bg-brand-600 hover:text-white border border-studio-outline/70' }}">
                            <span id="icon-{{ $index }}" class="material-symbols-outlined text-[18px]">{{ $isCompleted ? 'check_circle' : 'radio_button_unchecked' }}</span>
                            <span id="btn-text-{{ $index }}">{{ $isCompleted ? 'Completado' : 'Marcar Completado' }}</span>
                        </button>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="pt-3 border-t border-studio-outline/60 flex flex-col sm:flex-row items-center justify-between gap-3">
            <span class="text-xs text-studio-muted flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px] text-brand-600">bolt</span>
                Cada ejercicio completado inicia tu cronómetro de descanso y se sincroniza con recepción.
            </span>
            <a href="{{ route('rutinas.index') }}" class="text-xs font-bold text-brand-700 hover:underline inline-flex items-center gap-1 shrink-0">
                <span>Explorar Todas las Rutinas</span>
                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
        </div>
    </section>

    <!-- ====================================================================== -->
    <!-- SECCIÓN 4: EQUIPAMIENTO OPERATIVO EN SALA (CARRUSEL TÁCTIL CON FOTOS)  -->
    <!-- ====================================================================== -->
    @if(isset($maquinasDestacadas) && $maquinasDestacadas->count() > 0)
        <section class="space-y-3">
            <div class="flex items-center justify-between">
                <div>
                    <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-brand-700">Estaciones del Studio</span>
                    <h3 class="font-headline text-xl font-bold text-studio-ink">Equipamiento Disponible Hoy</h3>
                </div>
            </div>
            <div class="flex gap-3.5 overflow-x-auto pb-2 snap-x snap-mandatory -mx-1 px-1">
                @foreach($maquinasDestacadas as $maq)
                    @php $imgMaq = $resolverImagenMaquina($maq->nombre_maquina); @endphp
                    <div class="snap-start shrink-0 w-60 sm:w-64 fm-card rounded-2xl overflow-hidden group">
                        <div class="h-32 relative overflow-hidden bg-brand-900">
                            <img src="{{ $imgMaq }}" alt="{{ $maq->nombre_maquina }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#1D1A23]/80 to-transparent"></div>
                            <span class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-success-container text-on-success-container">Operativa</span>
                            <span class="absolute bottom-2.5 left-3 font-mono text-[10px] font-semibold text-white/90">{{ $maq->zona_gimnasio }}</span>
                        </div>
                        <div class="p-3.5">
                            <p class="font-headline font-bold text-sm text-studio-ink truncate">{{ $maq->nombre_maquina }}</p>
                            <p class="font-mono text-[11px] text-studio-muted mt-0.5">Uso sugerido: {{ $maq->tiempo_maximo_uso_min }} min</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
    </div>
</div>

<!-- MODAL MÓVIL: ACTIVAR O RENOVAR PLAN DESDE EL TELÉFONO -->
<div id="modal-contratar-plan" class="hidden fixed inset-0 z-50 bg-studio-ink/60 backdrop-blur-sm flex items-end sm:items-center justify-center p-0 sm:p-4">
    <div class="bg-white w-full sm:max-w-md rounded-t-3xl sm:rounded-2xl p-6 shadow-floating border border-studio-outline/70 animate-[fmFadeUp_220ms_ease-out]">
        <div class="w-12 h-1.5 rounded-full bg-studio-outline/60 mx-auto mb-4 sm:hidden"></div>

        <div class="flex items-start justify-between gap-3 mb-4">
            <div>
                <span id="modal-plan-badge" class="font-mono text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-studio-secondary-container text-brand-800">Activación Inmediata</span>
                <h3 id="modal-plan-titulo" class="font-headline text-2xl font-bold text-studio-ink mt-1">Plan</h3>
                <p id="modal-plan-sub" class="text-xs text-studio-muted mt-0.5"></p>
            </div>
            <button type="button" onclick="cerrarModalPlan()" class="w-9 h-9 rounded-xl bg-studio-surface-low text-studio-muted flex items-center justify-center">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <form id="form-contratar-plan" action="{{ route('cliente.membresia.contratar') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="id_plan" id="modal-plan-id">

            <div class="p-4 rounded-xl bg-studio-surface-low border border-studio-outline/70 flex items-center justify-between">
                <span class="text-xs font-semibold text-studio-muted">Monto a acreditar</span>
                <span id="modal-plan-precio" class="font-headline text-2xl font-bold text-brand-800 tabular-nums">$0.00</span>
            </div>

            <div>
                <span class="block text-[11px] font-bold uppercase tracking-wider text-studio-muted mb-2">Selecciona Método de Pago</span>
                <div class="grid grid-cols-2 gap-2.5">
                    <label class="cursor-pointer border-2 border-studio-outline rounded-xl p-3.5 text-center has-[:checked]:border-brand-600 has-[:checked]:bg-studio-surface-low transition">
                        <input type="radio" name="metodo_pago" value="QR" checked class="sr-only">
                        <span class="material-symbols-outlined text-[24px] text-brand-600 block mx-auto">qr_code_2</span>
                        <span class="text-xs font-bold text-studio-ink mt-1 block">QR Simple</span>
                    </label>
                    <label class="cursor-pointer border-2 border-studio-outline rounded-xl p-3.5 text-center has-[:checked]:border-brand-600 has-[:checked]:bg-studio-surface-low transition">
                        <input type="radio" name="metodo_pago" value="Transferencia" class="sr-only">
                        <span class="material-symbols-outlined text-[24px] text-brand-600 block mx-auto">account_balance</span>
                        <span class="text-xs font-bold text-studio-ink mt-1 block">Transferencia</span>
                    </label>
                </div>
            </div>

            <div class="flex flex-col gap-2.5 pt-1">
                <button type="submit" id="btn-submit-plan"
                        class="fm-btn w-full min-h-[50px] rounded-xl bg-brand-600 hover:bg-brand-800 text-white font-bold text-sm shadow-glow flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[20px]">verified</span>
                    <span>Confirmar y Activar Ahora</span>
                </button>
                <a id="modal-plan-pasarela-link" href="{{ route('qr.pago') }}"
                   class="w-full min-h-[42px] rounded-xl border border-studio-outline bg-white hover:bg-studio-surface-low text-studio-muted font-semibold text-xs flex items-center justify-center gap-1.5 transition">
                    <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                    <span>Abrir en Pasarela de Pago Completa</span>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Toast Notificación Flotante -->
<div id="workout-toast" role="status" aria-live="polite"
     class="fixed bottom-24 lg:bottom-6 right-4 left-4 sm:left-auto sm:max-w-sm z-50 bg-[#1D1A23] text-white px-4 py-3.5 rounded-2xl shadow-floating border border-white/15 transform translate-y-28 opacity-0 pointer-events-none transition-all duration-300 flex items-center gap-3">
    <span id="toast-icon-wrap" class="w-9 h-9 rounded-xl bg-success/25 text-[#6EE7B7] flex items-center justify-center shrink-0">
        <span id="toast-icon" class="material-symbols-outlined text-[20px]">check_circle</span>
    </span>
    <div class="min-w-0">
        <h5 class="text-xs font-bold text-white" id="toast-title">Listo</h5>
        <p class="text-[11px] text-white/75 leading-snug" id="toast-message">Sincronizado en tiempo real.</p>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script src="{{ asset('js/generador-qr.js') }}"></script>
<script>
    window.generarQrUrl = "{{ route('qr.generar') }}";
    const marcarMovilUrl = "{{ route('cliente.asistencia.marcar') }}";
    const completarUrl = "{{ route('cliente.ejercicio.completar') }}";
    const desmarcarUrl = "{{ route('cliente.ejercicio.desmarcar') }}";
    const csrfToken = "{{ csrf_token() }}";
    const pagoQrBaseUrl = "{{ route('qr.pago') }}";

    let enSalaState = {{ $enSalaAhora ? 'true' : 'false' }};
    let entradaIso = @json($enSalaAhora ? $asistenciaActiva->fecha_hora_entrada->toIso8601String() : null);
    let mobileQrScanner = null;
    let mobileScannerActive = false;

    // Reloj en vivo + contador de sesión activa en sala
    function actualizarRelojYDuracion() {
        const now = new Date();
        const pad = (n) => String(n).padStart(2, '0');
        const clockEl = document.getElementById('cliente-live-clock');
        if (clockEl) {
            clockEl.textContent = `${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`;
        }
        const durEl = document.getElementById('live-session-duration');
        if (enSalaState && entradaIso && durEl) {
            const diffSec = Math.max(0, Math.floor((now - new Date(entradaIso)) / 1000));
            const h = Math.floor(diffSec / 3600);
            const m = Math.floor((diffSec % 3600) / 60);
            const s = diffSec % 60;
            durEl.textContent = h > 0 ? `${pad(h)}:${pad(m)}:${pad(s)}` : `${pad(m)}:${pad(s)}`;
        }
    }
    setInterval(actualizarRelojYDuracion, 1000);
    actualizarRelojYDuracion();

    // =========================================================================
    // CHECK-IN / CHECK-OUT DIRECTO DESDE EL TELÉFONO (1-TAP O ESCANEO DE PUERTA)
    // =========================================================================
    async function marcarAsistenciaMovil(codigoPuerta = null) {
        const btn = document.getElementById('btn-marcar-movil');
        if (btn) btn.disabled = true;

        try {
            const payload = codigoPuerta ? { codigo_puerta: codigoPuerta } : {};
            const res = await fetch(marcarMovilUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(payload)
            });

            const data = await res.json();
            if (!res.ok || !data.success) {
                showToast('Acceso no habilitado', data.error || 'Verifica tu membresía.', true);
                return;
            }

            enSalaState = Boolean(data.en_sala);
            if (enSalaState) {
                entradaIso = data.entrada_iso || new Date().toISOString();
            } else {
                entradaIso = null;
            }

            actualizarUISala(data);
            showToast(
                data.accion === 'entrada' ? '¡Entrada Registrada!' : '¡Salida Registrada!',
                data.mensaje,
                false
            );
        } catch (err) {
            console.error(err);
            showToast('Error de conexión', 'No pudimos conectar con el servidor.', true);
        } finally {
            if (btn) btn.disabled = false;
        }
    }

    function actualizarUISala(data) {
        const btn = document.getElementById('btn-marcar-movil');
        const btnIcon = document.getElementById('btn-marcar-icon');
        const btnLabel = document.getElementById('btn-marcar-label');
        const heroPill = document.getElementById('hero-status-pill');
        const heroTxt = document.getElementById('hero-status-text');
        const kpiEstado = document.getElementById('kpi-sala-estado');
        const kpiDetalle = document.getElementById('kpi-sala-detalle');
        const kpiBtnIcon = document.getElementById('kpi-sala-btn-icon');
        const kpiBtnTxt = document.getElementById('kpi-sala-btn-txt');
        const kpiMes = document.getElementById('kpi-asistencias-mes');

        if (kpiMes && data.asistencias_mes !== undefined) {
            kpiMes.textContent = data.asistencias_mes;
        }

        if (enSalaState) {
            if (btn) {
                btn.className = 'fm-btn min-h-[50px] px-5 py-3 rounded-xl font-bold text-sm flex items-center justify-center gap-2 shadow-card bg-[#FFDAD6] text-[#410002] hover:bg-[#ffc7c0]';
            }
            if (btnIcon) btnIcon.textContent = 'logout';
            if (btnLabel) btnLabel.textContent = 'Marcar Salida Ahora';
            if (heroPill) heroPill.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full border text-[11px] font-bold uppercase tracking-wider bg-success-container text-on-success-container border-success/30';
            if (heroTxt) heroTxt.textContent = 'Entrenando en Sala';
            if (kpiEstado) kpiEstado.textContent = 'En Sala';
            if (kpiDetalle) kpiDetalle.innerHTML = `Entró ${data.hora_entrada || 'ahora'} • <span id="live-session-duration">00:00</span>`;
            if (kpiBtnIcon) kpiBtnIcon.textContent = 'logout';
            if (kpiBtnTxt) kpiBtnTxt.textContent = 'Registrar salida';
        } else {
            if (btn) {
                btn.className = 'fm-btn min-h-[50px] px-5 py-3 rounded-xl font-bold text-sm flex items-center justify-center gap-2 shadow-amber-glow bg-accent text-on-accent hover:bg-[#fbbf24]';
            }
            if (btnIcon) btnIcon.textContent = 'login';
            if (btnLabel) btnLabel.textContent = 'Marcar Entrada desde Teléfono';
            if (heroPill) heroPill.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full border text-[11px] font-bold uppercase tracking-wider bg-white/15 text-white border-white/25';
            if (heroTxt) heroTxt.textContent = 'Portal Móvil Activo';
            if (kpiEstado) kpiEstado.textContent = 'Fuera del Club';
            if (kpiDetalle) kpiDetalle.textContent = `Salió ${data.hora_salida || ''} (${data.duracion_min || 1} min)`;
            if (kpiBtnIcon) kpiBtnIcon.textContent = 'login';
            if (kpiBtnTxt) kpiBtnTxt.textContent = 'Marcar entrada';
        }
    }

    // =========================================================================
    // PESTANAS QR & ESCÁNER DE CÁMARA MÓVIL (HTML5-QRCODE)
    // =========================================================================
    function cambiarModoQrCliente(modo) {
        const tabPase = document.getElementById('qr-tab-pase');
        const tabEsc = document.getElementById('qr-tab-escanear');
        const panelPase = document.getElementById('panel-qr-pase');
        const panelEsc = document.getElementById('panel-qr-escanear');

        if (modo === 'pase') {
            detenerCamaraCliente();
            tabPase.className = 'min-h-[42px] px-3 py-2 rounded-lg text-xs font-bold bg-white text-brand-800 shadow-card transition flex items-center justify-center gap-1.5';
            tabEsc.className = 'min-h-[42px] px-3 py-2 rounded-lg text-xs font-bold text-studio-muted hover:text-studio-ink transition flex items-center justify-center gap-1.5';
            panelPase.classList.remove('hidden');
            panelEsc.classList.add('hidden');
        } else {
            tabEsc.className = 'min-h-[42px] px-3 py-2 rounded-lg text-xs font-bold bg-white text-brand-800 shadow-card transition flex items-center justify-center gap-1.5';
            tabPase.className = 'min-h-[42px] px-3 py-2 rounded-lg text-xs font-bold text-studio-muted hover:text-studio-ink transition flex items-center justify-center gap-1.5';
            panelEsc.classList.remove('hidden');
            panelPase.classList.add('hidden');
        }
    }

    function irAlEscanerMovil() {
        cambiarModoQrCliente('escanear');
        const sec = document.getElementById('seccion-qr');
        if (sec) sec.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    async function iniciarCamaraCliente() {
        if (mobileScannerActive) return;
        if (typeof Html5Qrcode === 'undefined') {
            showToast('Escáner no disponible', 'Usa el botón "Marcar Entrada" de 1 toque.', true);
            return;
        }
        try {
            document.getElementById('mobile-scanner-idle').classList.add('hidden');
            document.getElementById('mobile-scanner-controls').classList.remove('hidden');

            mobileQrScanner = new Html5Qrcode('mobile-qr-reader');
            mobileScannerActive = true;
            await mobileQrScanner.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 220, height: 220 } },
                async (decodedText) => {
                    await detenerCamaraCliente();
                    await marcarAsistenciaMovil(decodedText);
                }
            );
        } catch (err) {
            mobileScannerActive = false;
            document.getElementById('mobile-scanner-idle').classList.remove('hidden');
            document.getElementById('mobile-scanner-controls').classList.add('hidden');
            showToast('Permiso de cámara requerido', 'Autoriza la cámara o marca tu entrada con el botón 1-Tap.', true);
        }
    }

    async function detenerCamaraCliente() {
        if (mobileQrScanner && mobileScannerActive) {
            try {
                await mobileQrScanner.stop();
                await mobileQrScanner.clear();
            } catch (e) {}
        }
        mobileScannerActive = false;
        const idle = document.getElementById('mobile-scanner-idle');
        const ctrls = document.getElementById('mobile-scanner-controls');
        if (idle) idle.classList.remove('hidden');
        if (ctrls) ctrls.classList.add('hidden');
    }

    // =========================================================================
    // MODAL CONTRATAR / RENOVAR PLAN DESDE EL TELÉFONO
    // =========================================================================
    function abrirModalContratarPlan(idPlan, nombre, precio, dias, esActual) {
        document.getElementById('modal-plan-id').value = idPlan;
        document.getElementById('modal-plan-titulo').textContent = nombre;
        document.getElementById('modal-plan-precio').textContent = `$${precio}`;
        document.getElementById('modal-plan-badge').textContent = esActual ? 'Renovación Extendida' : 'Nuevo Plan';
        document.getElementById('modal-plan-sub').textContent = esActual
            ? `Se sumarán +${dias} días adicionales a tu fecha actual de vencimiento.`
            : `Activa acceso inmediato por ${dias} días con pase QR y rutinas.`;
        document.getElementById('modal-plan-pasarela-link').href = `${pagoQrBaseUrl}?plan_id=${idPlan}`;
        document.getElementById('modal-contratar-plan').classList.remove('hidden');
    }

    function cerrarModalPlan() {
        document.getElementById('modal-contratar-plan').classList.add('hidden');
    }

    // =========================================================================
    // TEMPORIZADOR DE DESCANSO & SEGUIMIENTO DE EJERCICIOS EN VIVO
    // =========================================================================
    let timerInterval = null;
    let timerSecondsLeft = 0;
    let isTimerRunning = false;

    function formatTime(secs) {
        const m = String(Math.floor(secs / 60)).padStart(2, '0');
        const s = String(secs % 60).padStart(2, '0');
        return `${m}:${s}`;
    }

    function setTimerIcon(iconName) {
        const btn = document.getElementById('btn-timer-toggle');
        if (btn) btn.innerHTML = `<span class="material-symbols-outlined text-[20px]">${iconName}</span>`;
    }

    function startRestTimer(seconds) {
        clearInterval(timerInterval);
        timerSecondsLeft = seconds;
        isTimerRunning = true;
        updateTimerDisplay();
        setTimerIcon('pause');

        timerInterval = setInterval(() => {
            if (timerSecondsLeft > 0) {
                timerSecondsLeft--;
                updateTimerDisplay();
                if (timerSecondsLeft === 0) {
                    clearInterval(timerInterval);
                    isTimerRunning = false;
                    setTimerIcon('play_arrow');
                    showToast('¡Descanso Terminado!', 'A darle a tu siguiente serie.');
                }
            }
        }, 1000);
    }

    function toggleTimer() {
        if (isTimerRunning) {
            clearInterval(timerInterval);
            isTimerRunning = false;
            setTimerIcon('play_arrow');
        } else {
            startRestTimer(timerSecondsLeft > 0 ? timerSecondsLeft : 60);
        }
    }

    function resetTimer() {
        clearInterval(timerInterval);
        isTimerRunning = false;
        timerSecondsLeft = 0;
        updateTimerDisplay();
        setTimerIcon('play_arrow');
    }

    function updateTimerDisplay() {
        const disp = document.getElementById('timer-display');
        if (!disp) return;
        disp.textContent = formatTime(timerSecondsLeft);
        disp.className = timerSecondsLeft <= 5 && timerSecondsLeft > 0
            ? 'font-mono text-2xl sm:text-3xl font-bold text-rose-400 tabular-nums'
            : 'font-mono text-2xl sm:text-3xl font-bold text-accent tabular-nums';
    }

    function showToast(title, message, isError = false) {
        const toast = document.getElementById('workout-toast');
        const tTitle = document.getElementById('toast-title');
        const tMsg = document.getElementById('toast-message');
        const iconWrap = document.getElementById('toast-icon-wrap');
        const icon = document.getElementById('toast-icon');
        if (!toast) return;

        tTitle.textContent = title;
        tMsg.textContent = message;
        if (iconWrap && icon) {
            iconWrap.className = isError
                ? 'w-9 h-9 rounded-xl bg-rose-500/25 text-rose-300 flex items-center justify-center shrink-0'
                : 'w-9 h-9 rounded-xl bg-success/25 text-[#6EE7B7] flex items-center justify-center shrink-0';
            icon.textContent = isError ? 'warning' : 'check_circle';
        }

        toast.classList.remove('translate-y-28', 'opacity-0', 'pointer-events-none');
        toast.classList.add('translate-y-0', 'opacity-100');

        clearTimeout(window.__fmToastTimer);
        window.__fmToastTimer = setTimeout(() => {
            toast.classList.remove('translate-y-0', 'opacity-100');
            toast.classList.add('translate-y-28', 'opacity-0', 'pointer-events-none');
        }, 3800);
    }

    async function toggleExercise(index) {
        const card = document.getElementById(`card-exercise-${index}`);
        const btn = document.getElementById(`btn-complete-${index}`);
        const icon = document.getElementById(`icon-${index}`);
        const btnText = document.getElementById(`btn-text-${index}`);
        const title = document.getElementById(`title-${index}`);
        const weightInput = document.getElementById(`weight-${index}`);

        const exerciseName = card.dataset.exercise;
        const restSecs = parseInt(card.dataset.rest, 10) || 60;
        const seriesVal = parseInt(card.dataset.series, 10) || 4;
        const repsVal = parseInt(card.dataset.reps, 10) || 10;
        const routineId = card.dataset.routineId;
        const detailId = card.dataset.detailId;
        const weightVal = weightInput ? weightInput.value : null;

        const isCompleted = card.classList.contains('bg-[#F0FAF4]');

        try {
            const response = await fetch(isCompleted ? desmarcarUrl : completarUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    nombre_ejercicio: exerciseName,
                    id_rutina: routineId || null,
                    id_detalle_ejercicio: detailId || null,
                    peso_utilizado_kg: weightVal || null,
                    series_completadas: seriesVal,
                    repeticiones_logradas: repsVal
                })
            });

            const data = await response.json();
            if (!data.success) return;

            if (!isCompleted) {
                card.classList.remove('bg-white', 'border-studio-outline/80');
                card.classList.add('bg-[#F0FAF4]', 'border-success/40', 'shadow-sm');
                title.classList.add('line-through', 'opacity-80');
                btn.className = 'fm-btn w-full min-h-[46px] py-2.5 px-4 rounded-xl font-bold text-xs uppercase tracking-wider flex items-center justify-center gap-2 bg-success text-white hover:bg-[#09533B]';
                icon.textContent = 'check_circle';
                btnText.textContent = 'Completado';
                startRestTimer(restSecs);
                showToast('¡Ejercicio Completado!', `Descanso automático de ${restSecs}s activado.`);
            } else {
                card.classList.add('bg-white', 'border-studio-outline/80');
                card.classList.remove('bg-[#F0FAF4]', 'border-success/40', 'shadow-sm');
                title.classList.remove('line-through', 'opacity-80');
                btn.className = 'fm-btn w-full min-h-[46px] py-2.5 px-4 rounded-xl font-bold text-xs uppercase tracking-wider flex items-center justify-center gap-2 bg-studio-surface-low text-brand-800 hover:bg-brand-600 hover:text-white border border-studio-outline/70';
                icon.textContent = 'radio_button_unchecked';
                btnText.textContent = 'Marcar Completado';
                showToast('Ejercicio Desmarcado', 'Progreso actualizado.');
            }

            const total = document.querySelectorAll('.exercise-card').length;
            const done = document.querySelectorAll('.exercise-card.bg-\\[\\#F0FAF4\\]').length;
            const pct = total > 0 ? Math.min(100, Math.round((done / total) * 100)) : 0;
            const label = document.getElementById('label-progreso');
            const bar = document.getElementById('bar-progreso');
            if (label) label.textContent = `${done} de ${total} (${pct}%)`;
            if (bar) bar.style.width = `${pct}%`;
        } catch (err) {
            console.error(err);
            showToast('Error al guardar', 'Revisa tu conexión e intenta de nuevo.', true);
        }
    }
</script>
@endpush
