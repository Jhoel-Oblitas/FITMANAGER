<!DOCTYPE html>
<html lang="es" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#420093">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'FitManager' }} — FitManager Pro Studio</title>

    <!-- Google Fonts: Outfit (Headlines), Geist (UI Body), Geist Mono (Tabular Metrics) & Material Symbols -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@500;600;700&family=Geist:wght@400;500;600;700;800&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@200..600,0..1&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN con Design System FitManager Pro Studio -->
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Geist"', 'system-ui', 'sans-serif'],
                        headline: ['"Outfit"', 'sans-serif'],
                        body: ['"Geist"', 'sans-serif'],
                        mono: ['"Geist Mono"', 'monospace'],
                    },
                    colors: {
                        accent: '#F59E0B',
                        'on-accent': '#1D1A23',
                        success: '#0D6E4F',
                        'success-container': '#C8EAD7',
                        'on-success-container': '#003826',
                        warning: '#855300',
                        'warning-container': '#FFEEDE',
                        'on-warning-container': '#472A00',
                        studio: {
                            primary: '#5B21B6',
                            container: '#420093',
                            secondary: '#68548F',
                            'secondary-container': '#EBDDFF',
                            surface: '#F8F6FC',
                            'surface-low': '#F6EEFB',
                            'surface-high': '#EDE5F2',
                            ink: '#1D1A23',
                            muted: '#4A4453',
                            outline: '#CCC3D6',
                            error: '#BA1A1A',
                            'error-container': '#FFDAD6',
                        },
                        brand: {
                            50: '#F6EEFB',
                            100: '#EBDDFF',
                            200: '#D3BBFF',
                            300: '#B794F4',
                            400: '#9F67FA',
                            500: '#7C3AED',
                            600: '#5B21B6',
                            700: '#4F18A5',
                            800: '#420093',
                            900: '#2E006B',
                            950: '#1D0045',
                        }
                    },
                    boxShadow: {
                        'glow': '0 10px 26px -6px rgba(91, 33, 182, 0.34), 0 4px 10px -4px rgba(91, 33, 182, 0.22)',
                        'amber-glow': '0 10px 24px -6px rgba(245, 158, 11, 0.42)',
                        'card': '0 2px 10px -2px rgba(29, 26, 35, 0.05), 0 1px 3px rgba(29, 26, 35, 0.04)',
                        'floating': '0 18px 36px -12px rgba(66, 0, 147, 0.18), 0 4px 12px -4px rgba(29, 26, 35, 0.06)',
                    }
                }
            }
        }
    </script>

    <style>
        :root {
            --studio-primary: #5B21B6;
            --studio-deep: #420093;
            --studio-accent: #F59E0B;
            --studio-surface: #F8F6FC;
            --studio-ink: #1D1A23;
            --studio-outline: #DDD4E8;
        }

        body {
            font-family: 'Geist', system-ui, -apple-system, sans-serif;
            background-color: var(--studio-surface);
            color: var(--studio-ink);
            background-image:
                radial-gradient(circle at 0% 0%, rgba(91, 33, 182, 0.06) 0%, transparent 45%),
                radial-gradient(circle at 100% 100%, rgba(245, 158, 11, 0.05) 0%, transparent 40%);
            background-attachment: fixed;
            -webkit-tap-highlight-color: transparent;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 450, 'GRAD' 0, 'opsz' 24;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            vertical-align: middle;
            line-height: 1;
            user-select: none;
        }

        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }

        /* Scrollbar estilizado */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(104, 84, 143, 0.28); border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(91, 33, 182, 0.55); }

        /* Tarjetas interactivas con micro-animación fluida (GPU-accelerated) */
        .fm-card {
            background: #FFFFFF;
            border: 1px solid #E4DCEB;
            transition: transform 220ms cubic-bezier(0.2, 0.8, 0.2, 1),
                        box-shadow 220ms cubic-bezier(0.2, 0.8, 0.2, 1),
                        border-color 180ms ease-out;
            will-change: transform;
        }
        .fm-card:hover {
            transform: translateY(-4px);
            border-color: #C7B2EA;
            box-shadow: 0 18px 34px -12px rgba(66, 0, 147, 0.16), 0 4px 12px -4px rgba(29, 26, 35, 0.06);
        }
        .fm-card:active {
            transform: translateY(-1px) scale(0.992);
        }

        /* Botones con barrido de brillo al hover y respuesta táctil móvil */
        .fm-btn {
            position: relative;
            overflow: hidden;
            transition: transform 160ms cubic-bezier(0.2, 0.8, 0.2, 1),
                        box-shadow 200ms ease-out,
                        background-color 160ms ease-out;
            will-change: transform;
        }
        .fm-btn::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(110deg, transparent 20%, rgba(255, 255, 255, 0.26) 50%, transparent 80%);
            transform: translateX(-120%);
            transition: transform 520ms cubic-bezier(0.2, 0.8, 0.2, 1);
            pointer-events: none;
        }
        .fm-btn:hover::after {
            transform: translateX(120%);
        }
        .fm-btn:hover {
            transform: translateY(-2px);
        }
        .fm-btn:active {
            transform: translateY(0) scale(0.97);
        }

        /* Animación de entrada escalonada para tarjetas y secciones */
        @keyframes fmFadeUp {
            from {
                opacity: 0;
                transform: translateY(14px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .fm-fade-up {
            animation: fmFadeUp 420ms cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }
        .fm-stagger > * {
            animation: fmFadeUp 420ms cubic-bezier(0.2, 0.8, 0.2, 1) both;
        }
        .fm-stagger > *:nth-child(1) { animation-delay: 40ms; }
        .fm-stagger > *:nth-child(2) { animation-delay: 90ms; }
        .fm-stagger > *:nth-child(3) { animation-delay: 140ms; }
        .fm-stagger > *:nth-child(4) { animation-delay: 190ms; }
        .fm-stagger > *:nth-child(5) { animation-delay: 240ms; }
        .fm-stagger > *:nth-child(6) { animation-delay: 290ms; }

        /* Movimiento Ken Burns sutil para fondos fotográficos */
        @keyframes fmHeroZoom {
            0% { transform: scale(1) translate3d(0, 0, 0); }
            50% { transform: scale(1.06) translate3d(-0.8%, -0.6%, 0); }
            100% { transform: scale(1) translate3d(0, 0, 0); }
        }
        .fm-hero-bg {
            animation: fmHeroZoom 22s ease-in-out infinite;
            will-change: transform;
        }

        /* Flotación suave para badges y retratos destacados */
        @keyframes fmFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }
        .fm-float {
            animation: fmFloat 4.5s ease-in-out infinite;
        }

        /* Línea láser animada para QR */
        @keyframes fmScanLaser {
            0%, 100% { top: 8%; opacity: 0.7; }
            50% { top: 88%; opacity: 1; }
        }
        .fm-qr-laser {
            position: absolute;
            left: 6%;
            right: 6%;
            height: 2.5px;
            background: linear-gradient(90deg, transparent, #F59E0B, #5B21B6, #F59E0B, transparent);
            box-shadow: 0 0 12px rgba(245, 158, 11, 0.85);
            border-radius: 9999px;
            animation: fmScanLaser 2.6s ease-in-out infinite;
            pointer-events: none;
        }

        /* Pulso radial suave en indicadores en vivo */
        @keyframes fmPulseRing {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(13, 110, 79, 0.45); }
            70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(13, 110, 79, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(13, 110, 79, 0); }
        }
        .fm-pulse-live {
            animation: fmPulseRing 2.2s infinite;
        }

        /* Glassmorfismo limpio para headers y barra móvil inferior */
        .fm-glass-bar {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }

        /* Safe area padding para notch / barra gestual en iPhone & Android */
        .pb-safe {
            padding-bottom: max(0.65rem, env(safe-area-inset-bottom));
        }

        /* Accesibilidad: respetar preferencia de movimiento reducido */
        @media (prefers-reduced-motion: reduce) {
            .fm-card, .fm-btn, .fm-fade-up, .fm-stagger > *, .fm-hero-bg, .fm-float, .fm-qr-laser, .fm-pulse-live {
                animation: none !important;
                transition: none !important;
                transform: none !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="h-full flex overflow-hidden text-studio-ink antialiased selection:bg-studio-secondary-container selection:text-brand-800">
    @php
        $rol = auth()->check() ? strtoupper(auth()->user()->rol->nombre_rol ?? '') : '';
        $isCliente = $rol === 'CLIENTE';
        $isStaff = in_array($rol, ['RECEPCION', 'RECEPCIONISTA', 'ADMIN', 'ADMINISTRADOR'], true);
        $currentRoute = request()->route()?->getName() ?? '';

        $userAvatar = null;
        if (auth()->check()) {
            if (file_exists(public_path('img/usuarios/' . auth()->id() . '.jpg'))) {
                $userAvatar = asset('img/usuarios/' . auth()->id() . '.jpg');
            } elseif (file_exists(public_path('img/usuarios/' . auth()->id() . '.png'))) {
                $userAvatar = asset('img/usuarios/' . auth()->id() . '.png');
            } elseif (file_exists(public_path('img/usuarios/avatar.jpg'))) {
                $userAvatar = asset('img/usuarios/avatar.jpg');
            }
        }

        $logoUrl = null;
        if (file_exists(public_path('img/branding/logo.png'))) {
            $logoUrl = asset('img/branding/logo.png');
        } elseif (file_exists(public_path('img/branding/logo.svg'))) {
            $logoUrl = asset('img/branding/logo.svg');
        }
    @endphp

    <!-- Sidebar Navegación Lateral Desktop (FitManager Pro Studio Rail 256px) -->
    <aside class="w-64 bg-white border-r border-studio-outline/70 hidden lg:flex flex-col shrink-0 z-30">
        <!-- Brand Header -->
        <div class="h-20 px-6 flex items-center border-b border-studio-outline/50">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                @if($logoUrl)
                    <div class="w-10 h-10 rounded-xl bg-studio-surface-low border border-studio-outline/60 p-1.5 flex items-center justify-center shadow-sm group-hover:scale-105 group-hover:border-brand-400 transition duration-200">
                        <img src="{{ $logoUrl }}" alt="FitManager Logo" class="w-full h-full object-contain">
                    </div>
                @else
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-brand-800 to-brand-500 flex items-center justify-center text-white shadow-glow group-hover:scale-105 transition duration-200">
                        <span class="material-symbols-outlined text-[22px]">bolt</span>
                    </div>
                @endif
                <div>
                    <div class="font-headline text-lg font-bold tracking-tight text-brand-800 leading-none">FitManager</div>
                    <span class="font-mono text-[10px] tracking-[0.16em] uppercase font-semibold text-studio-muted mt-0.5 block">Pro Studio</span>
                </div>
            </a>
        </div>

        <!-- Enlaces del Menú -->
        <nav class="px-3.5 py-5 space-y-1 flex-1 overflow-y-auto" aria-label="Navegación lateral">
            @if(auth()->check())
                <div class="px-3 pb-1.5 text-[10px] font-bold tracking-[0.12em] text-studio-muted/80 uppercase">
                    Menú Principal
                </div>

                @if($isCliente)
                    <a href="{{ route('cliente.dashboard') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-[13px] transition-all duration-150 {{ $currentRoute === 'cliente.dashboard' ? 'bg-brand-600 text-white shadow-glow' : 'text-studio-muted hover:bg-studio-surface-low hover:text-brand-700' }}">
                        <span class="material-symbols-outlined text-[20px]">qr_code_2</span>
                        <span>Mi Portal &amp; Pase QR</span>
                    </a>
                    <a href="{{ route('cliente.dashboard') }}#seccion-membresia"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-[13px] text-studio-muted hover:bg-studio-surface-low hover:text-brand-700 transition-all duration-150">
                        <span class="material-symbols-outlined text-[20px]">card_membership</span>
                        <span>Mi Membresía &amp; Planes</span>
                    </a>
                    <a href="{{ route('cliente.dashboard') }}#seccion-rutina"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-[13px] text-studio-muted hover:bg-studio-surface-low hover:text-brand-700 transition-all duration-150">
                        <span class="material-symbols-outlined text-[20px]">fitness_center</span>
                        <span>Entrenamiento Hoy</span>
                    </a>
                @endif

                @if($isStaff)
                    <a href="{{ route('recepcion.dashboard') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-[13px] transition-all duration-150 {{ $currentRoute === 'recepcion.dashboard' ? 'bg-brand-600 text-white shadow-glow' : 'text-studio-muted hover:bg-studio-surface-low hover:text-brand-700' }}">
                        <span class="material-symbols-outlined text-[20px]">space_dashboard</span>
                        <span>Kiosko &amp; Recepción</span>
                    </a>

                    <a href="{{ route('asistencias.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-[13px] transition-all duration-150 {{ str_starts_with($currentRoute, 'asistencias') ? 'bg-brand-600 text-white shadow-glow' : 'text-studio-muted hover:bg-studio-surface-low hover:text-brand-700' }}">
                        <span class="material-symbols-outlined text-[20px]">schedule</span>
                        <span>Control de Aforo</span>
                    </a>

                    <a href="{{ route('membresias.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-[13px] transition-all duration-150 {{ str_starts_with($currentRoute, 'membresias') ? 'bg-brand-600 text-white shadow-glow' : 'text-studio-muted hover:bg-studio-surface-low hover:text-brand-700' }}">
                        <span class="material-symbols-outlined text-[20px]">credit_card</span>
                        <span>Membresías</span>
                    </a>

                    <a href="{{ route('casilleros.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-[13px] transition-all duration-150 {{ str_starts_with($currentRoute, 'casilleros') ? 'bg-brand-600 text-white shadow-glow' : 'text-studio-muted hover:bg-studio-surface-low hover:text-brand-700' }}">
                        <span class="material-symbols-outlined text-[20px]">lock</span>
                        <span>Casilleros Inteligentes</span>
                    </a>

                    <a href="{{ route('pagos.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-[13px] transition-all duration-150 {{ str_starts_with($currentRoute, 'pagos') ? 'bg-brand-600 text-white shadow-glow' : 'text-studio-muted hover:bg-studio-surface-low hover:text-brand-700' }}">
                        <span class="material-symbols-outlined text-[20px]">payments</span>
                        <span>Pagos &amp; Finanzas</span>
                    </a>

                    <div class="pt-4 px-3 pb-1.5 text-[10px] font-bold tracking-[0.12em] text-studio-muted/80 uppercase">
                        Gestión &amp; Equipamiento
                    </div>

                    <a href="{{ route('maquinas.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-[13px] transition-all duration-150 {{ str_starts_with($currentRoute, 'maquinas') ? 'bg-brand-600 text-white shadow-glow' : 'text-studio-muted hover:bg-studio-surface-low hover:text-brand-700' }}">
                        <span class="material-symbols-outlined text-[20px]">settings</span>
                        <span>Máquinas &amp; Biomecánica</span>
                    </a>

                    <a href="{{ route('planes.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-[13px] transition-all duration-150 {{ str_starts_with($currentRoute, 'planes') ? 'bg-brand-600 text-white shadow-glow' : 'text-studio-muted hover:bg-studio-surface-low hover:text-brand-700' }}">
                        <span class="material-symbols-outlined text-[20px]">sell</span>
                        <span>Planes &amp; Tarifas</span>
                    </a>

                    <a href="{{ route('usuarios.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-[13px] transition-all duration-150 {{ str_starts_with($currentRoute, 'usuarios') ? 'bg-brand-600 text-white shadow-glow' : 'text-studio-muted hover:bg-studio-surface-low hover:text-brand-700' }}">
                        <span class="material-symbols-outlined text-[20px]">group</span>
                        <span>Atletas &amp; Personal</span>
                    </a>
                @endif

                <div class="pt-4 px-3 pb-1.5 text-[10px] font-bold tracking-[0.12em] text-studio-muted/80 uppercase">
                    Entrenamiento &amp; IA
                </div>

                @if($isStaff)
                    <a href="{{ route('evaluaciones.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-[13px] transition-all duration-150 {{ str_starts_with($currentRoute, 'evaluaciones') ? 'bg-brand-600 text-white shadow-glow' : 'text-studio-muted hover:bg-studio-surface-low hover:text-brand-700' }}">
                        <span class="material-symbols-outlined text-[20px]">monitoring</span>
                        <span>Biometría &amp; Evaluaciones</span>
                    </a>
                @endif

                <a href="{{ route('rutinas.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-semibold text-[13px] transition-all duration-150 {{ str_starts_with($currentRoute, 'rutinas') ? 'bg-brand-600 text-white shadow-glow' : 'text-studio-muted hover:bg-studio-surface-low hover:text-brand-700' }}">
                    <span class="material-symbols-outlined text-[20px]">auto_awesome</span>
                    <span>Rutinas &amp; Motor IA</span>
                </a>
            @endif
        </nav>

        <!-- Tarjeta FitCloud Sync (estilo Referencia) -->
        <div class="px-4 pb-3">
            <div class="p-3.5 rounded-xl bg-studio-surface-low border border-studio-outline/70 relative overflow-hidden">
                <div class="flex items-center gap-2 text-xs font-bold text-brand-700">
                    <span class="w-2 h-2 rounded-full bg-brand-600 fm-pulse-live"></span>
                    FitCloud Sync
                </div>
                <p class="text-[11px] text-studio-muted mt-1 leading-relaxed">
                    Sincronización en tiempo real conectada con el gimnasio.
                </p>
            </div>
        </div>

        <!-- Perfil de Usuario & Logout -->
        @if(auth()->check())
            <div class="p-3.5 border-t border-studio-outline/50 bg-studio-surface/70">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5 min-w-0">
                        @if($userAvatar)
                            <img src="{{ $userAvatar }}" alt="Avatar" class="w-9 h-9 rounded-full object-cover ring-2 ring-brand-200 shrink-0">
                        @else
                            <div class="w-9 h-9 rounded-full bg-brand-600 text-white flex items-center justify-center font-bold text-xs shrink-0">
                                {{ strtoupper(substr(auth()->user()->nombre ?? 'U', 0, 1)) }}
                            </div>
                        @endif
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-studio-ink truncate">{{ auth()->user()->nombre }}</p>
                            <span class="inline-block font-mono text-[9px] uppercase font-semibold tracking-wider px-2 py-0.5 rounded-full bg-studio-secondary-container text-brand-800">
                                {{ auth()->user()->rol->nombre_rol ?? 'Usuario' }}
                            </span>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" title="Cerrar Sesión" class="w-9 h-9 flex items-center justify-center text-studio-muted hover:text-studio-error hover:bg-studio-error-container/60 rounded-lg transition">
                            <span class="material-symbols-outlined text-[20px]">logout</span>
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </aside>

    <!-- Área Principal -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        <!-- Barra Superior Limpia & Móvil-Friendly -->
        <header class="h-16 lg:h-[72px] fm-glass-bar border-b border-studio-outline/60 px-4 sm:px-6 lg:px-8 flex items-center justify-between z-20 shrink-0">
            <div class="flex items-center gap-3 min-w-0">
                <!-- Botón menú móvil -->
                <button type="button" onclick="toggleMobileDrawer()" aria-label="Abrir menú"
                        class="lg:hidden w-10 h-10 rounded-xl bg-studio-surface-low border border-studio-outline/60 text-brand-800 flex items-center justify-center active:scale-95 transition shrink-0">
                    <span class="material-symbols-outlined text-[22px]">menu</span>
                </button>

                <!-- Logo compacto visible en móvil -->
                <a href="{{ route('home') }}" class="flex lg:hidden items-center gap-2 min-w-0">
                    @if($logoUrl)
                        <img src="{{ $logoUrl }}" alt="FitManager" class="w-8 h-8 rounded-lg object-contain bg-studio-surface-low p-1 border border-studio-outline/50 shrink-0">
                    @endif
                    <div class="truncate">
                        <span class="font-headline font-bold text-base text-brand-800 leading-none block">FitManager</span>
                        <span class="font-mono text-[9px] uppercase tracking-widest text-studio-muted block">Pro Studio</span>
                    </div>
                </a>

                <!-- Buscador Desktop para Recepción / Admin -->
                @if($isStaff)
                    <form action="{{ route('usuarios.index') }}" method="GET" class="hidden lg:flex items-center">
                        <div class="relative">
                            <span class="material-symbols-outlined text-[18px] text-studio-muted absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
                            <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar atletas, personal o CI..."
                                   class="w-80 xl:w-96 pl-10 pr-4 py-2 text-xs rounded-lg bg-studio-surface-low border border-studio-outline/70 focus:outline-none focus:ring-2 focus:ring-brand-500/25 focus:border-brand-600 focus:bg-white transition" />
                        </div>
                    </form>
                @else
                    <div class="hidden lg:flex items-center gap-2 text-xs font-semibold text-studio-muted">
                        <span class="material-symbols-outlined text-[18px] text-brand-600">verified_user</span>
                        <span>Portal Oficial del Atleta • Acceso Seguro QR</span>
                    </div>
                @endif
            </div>

            <!-- Controles Derecha -->
            <div class="flex items-center gap-2 sm:gap-3">
                <div class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-success-container text-on-success-container text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-success fm-pulse-live"></span>
                    Sistema Activo
                </div>

                @if($isCliente)
                    <a href="{{ route('cliente.dashboard') }}#seccion-qr"
                       class="sm:hidden inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-accent text-on-accent font-bold text-xs shadow-sm active:scale-95 transition">
                        <span class="material-symbols-outlined text-[17px]">qr_code_2</span>
                        <span>QR</span>
                    </a>
                @endif

                <!-- Notificaciones -->
                <div class="relative">
                    <button id="notif-btn" type="button" onclick="document.getElementById('notif-dropdown').classList.toggle('hidden')"
                            aria-label="Notificaciones"
                            class="relative w-10 h-10 rounded-xl bg-white border border-studio-outline/70 hover:bg-studio-surface-low text-studio-muted hover:text-brand-700 flex items-center justify-center transition">
                        <span class="material-symbols-outlined text-[20px]">notifications</span>
                        <span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-accent"></span>
                    </button>

                    <div id="notif-dropdown" class="hidden absolute right-0 mt-2 w-72 sm:w-80 bg-white rounded-xl shadow-floating border border-studio-outline/70 p-3 z-50">
                        <div class="px-2 py-1.5 border-b border-studio-outline/50 mb-2 flex justify-between items-center">
                            <span class="font-headline text-sm font-bold text-studio-ink">Centro de Actividad</span>
                            <span class="font-mono text-[10px] font-semibold px-2 py-0.5 rounded-full bg-studio-secondary-container text-brand-800">En vivo</span>
                        </div>
                        <div class="space-y-2 text-xs">
                            <div class="p-2.5 rounded-lg bg-studio-surface-low flex items-start gap-2.5">
                                <span class="material-symbols-outlined text-[18px] text-success mt-0.5">qr_code_scanner</span>
                                <div>
                                    <p class="font-semibold text-studio-ink">Control QR Operativo</p>
                                    <p class="text-[11px] text-studio-muted mt-0.5">Marca entrada desde tu móvil o escanea en recepción.</p>
                                </div>
                            </div>
                            <div class="p-2.5 rounded-lg bg-studio-surface-low flex items-start gap-2.5">
                                <span class="material-symbols-outlined text-[18px] text-brand-600 mt-0.5">cloud_done</span>
                                <div>
                                    <p class="font-semibold text-studio-ink">Sincronización Activa</p>
                                    <p class="text-[11px] text-studio-muted mt-0.5">Membresías y aforo actualizados en la nube.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Menú Perfil -->
                @if(auth()->check())
                    <div class="relative">
                        <button id="user-menu-btn" type="button" onclick="document.getElementById('user-dropdown').classList.toggle('hidden')"
                                class="flex items-center gap-2.5 p-1 pr-2 rounded-xl hover:bg-studio-surface-low transition border border-transparent hover:border-studio-outline/60">
                            @if($userAvatar)
                                <img src="{{ $userAvatar }}" alt="Avatar" class="w-9 h-9 rounded-full object-cover ring-2 ring-brand-200">
                            @else
                                <div class="w-9 h-9 rounded-full bg-brand-600 text-white flex items-center justify-center font-bold text-xs">
                                    {{ strtoupper(substr(auth()->user()->nombre ?? 'U', 0, 1)) }}
                                </div>
                            @endif
                            <div class="text-left hidden md:block">
                                <span class="block text-xs font-bold text-studio-ink leading-tight">{{ auth()->user()->nombre }}</span>
                                <span class="block text-[10px] text-studio-muted">{{ auth()->user()->email }}</span>
                            </div>
                            <span class="material-symbols-outlined text-[18px] text-studio-muted hidden sm:inline-flex">expand_more</span>
                        </button>

                        <div id="user-dropdown" class="hidden absolute right-0 mt-2 w-60 bg-white rounded-xl shadow-floating border border-studio-outline/70 p-2 z-50">
                            <div class="px-3 py-2 border-b border-studio-outline/50 mb-1">
                                <p class="text-xs font-bold text-studio-ink">{{ auth()->user()->nombre }} {{ auth()->user()->apellido }}</p>
                                <p class="font-mono text-[11px] text-studio-muted truncate">CI: {{ auth()->user()->ci_nit ?? 'S/N' }}</p>
                            </div>
                            <a href="{{ route('home') }}" class="flex items-center gap-2.5 px-3 py-2.5 text-xs font-semibold text-studio-muted hover:text-brand-700 hover:bg-studio-surface-low rounded-lg transition">
                                <span class="material-symbols-outlined text-[18px]">home</span>
                                Panel Principal
                            </a>
                            <a href="{{ route('rutinas.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 text-xs font-semibold text-studio-muted hover:text-brand-700 hover:bg-studio-surface-low rounded-lg transition">
                                <span class="material-symbols-outlined text-[18px]">fitness_center</span>
                                Mis Rutinas
                            </a>
                            <div class="my-1 border-t border-studio-outline/50"></div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2.5 text-xs font-semibold text-studio-error hover:bg-studio-error-container/50 rounded-lg transition text-left">
                                    <span class="material-symbols-outlined text-[18px]">logout</span>
                                    Cerrar Sesión
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        </header>

        <!-- Drawer Lateral Móvil -->
        <div id="mobile-drawer-overlay" onclick="toggleMobileDrawer(false)" class="fixed inset-0 bg-studio-ink/50 backdrop-blur-sm z-40 hidden lg:hidden transition-opacity"></div>
        <aside id="mobile-drawer" class="fixed inset-y-0 left-0 w-72 max-w-[85vw] bg-white z-50 -translate-x-full transition-transform duration-200 ease-out lg:hidden flex flex-col shadow-2xl border-r border-studio-outline/60">
            <div class="h-16 px-5 flex items-center justify-between border-b border-studio-outline/50">
                <div class="flex items-center gap-2.5">
                    @if($logoUrl)
                        <img src="{{ $logoUrl }}" alt="Logo" class="w-8 h-8 rounded-lg object-contain">
                    @endif
                    <span class="font-headline font-bold text-lg text-brand-800">FitManager</span>
                </div>
                <button type="button" onclick="toggleMobileDrawer(false)" aria-label="Cerrar menú"
                        class="w-9 h-9 rounded-lg bg-studio-surface-low text-studio-muted flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <div class="p-4 space-y-1 flex-1 overflow-y-auto">
                @if(auth()->check())
                    @if($isCliente)
                        <a href="{{ route('cliente.dashboard') }}" onclick="toggleMobileDrawer(false)" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm {{ $currentRoute === 'cliente.dashboard' ? 'bg-brand-600 text-white shadow-glow' : 'text-studio-ink hover:bg-studio-surface-low' }}">
                            <span class="material-symbols-outlined text-[20px]">qr_code_2</span>
                            Mi Portal &amp; Pase QR
                        </a>
                        <a href="{{ route('cliente.dashboard') }}#seccion-membresia" onclick="toggleMobileDrawer(false)" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm text-studio-ink hover:bg-studio-surface-low">
                            <span class="material-symbols-outlined text-[20px] text-brand-600">card_membership</span>
                            Mi Membresía &amp; Planes
                        </a>
                        <a href="{{ route('cliente.dashboard') }}#seccion-rutina" onclick="toggleMobileDrawer(false)" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm text-studio-ink hover:bg-studio-surface-low">
                            <span class="material-symbols-outlined text-[20px] text-brand-600">fitness_center</span>
                            Entrenamiento de Hoy
                        </a>
                    @endif

                    @if($isStaff)
                        <a href="{{ route('recepcion.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm {{ $currentRoute === 'recepcion.dashboard' ? 'bg-brand-600 text-white' : 'text-studio-ink hover:bg-studio-surface-low' }}">
                            <span class="material-symbols-outlined text-[20px]">space_dashboard</span> Kiosko &amp; Recepción
                        </a>
                        <a href="{{ route('asistencias.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm {{ str_starts_with($currentRoute, 'asistencias') ? 'bg-brand-600 text-white' : 'text-studio-ink hover:bg-studio-surface-low' }}">
                            <span class="material-symbols-outlined text-[20px]">schedule</span> Control de Aforo
                        </a>
                        <a href="{{ route('membresias.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm {{ str_starts_with($currentRoute, 'membresias') ? 'bg-brand-600 text-white' : 'text-studio-ink hover:bg-studio-surface-low' }}">
                            <span class="material-symbols-outlined text-[20px]">credit_card</span> Membresías
                        </a>
                        <a href="{{ route('casilleros.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm {{ str_starts_with($currentRoute, 'casilleros') ? 'bg-brand-600 text-white' : 'text-studio-ink hover:bg-studio-surface-low' }}">
                            <span class="material-symbols-outlined text-[20px]">lock</span> Casilleros
                        </a>
                        <a href="{{ route('pagos.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm {{ str_starts_with($currentRoute, 'pagos') ? 'bg-brand-600 text-white' : 'text-studio-ink hover:bg-studio-surface-low' }}">
                            <span class="material-symbols-outlined text-[20px]">payments</span> Pagos &amp; Finanzas
                        </a>
                        <a href="{{ route('maquinas.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm {{ str_starts_with($currentRoute, 'maquinas') ? 'bg-brand-600 text-white' : 'text-studio-ink hover:bg-studio-surface-low' }}">
                            <span class="material-symbols-outlined text-[20px]">settings</span> Máquinas
                        </a>
                        <a href="{{ route('planes.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm {{ str_starts_with($currentRoute, 'planes') ? 'bg-brand-600 text-white' : 'text-studio-ink hover:bg-studio-surface-low' }}">
                            <span class="material-symbols-outlined text-[20px]">sell</span> Planes &amp; Tarifas
                        </a>
                        <a href="{{ route('usuarios.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm {{ str_starts_with($currentRoute, 'usuarios') ? 'bg-brand-600 text-white' : 'text-studio-ink hover:bg-studio-surface-low' }}">
                            <span class="material-symbols-outlined text-[20px]">group</span> Atletas &amp; Personal
                        </a>
                        <a href="{{ route('evaluaciones.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm {{ str_starts_with($currentRoute, 'evaluaciones') ? 'bg-brand-600 text-white' : 'text-studio-ink hover:bg-studio-surface-low' }}">
                            <span class="material-symbols-outlined text-[20px]">monitoring</span> Biometría
                        </a>
                    @endif

                    <a href="{{ route('rutinas.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm {{ str_starts_with($currentRoute, 'rutinas') ? 'bg-brand-600 text-white' : 'text-studio-ink hover:bg-studio-surface-low' }}">
                        <span class="material-symbols-outlined text-[20px]">auto_awesome</span> Rutinas &amp; IA
                    </a>
                @endif
            </div>

            @if(auth()->check())
                <div class="p-4 border-t border-studio-outline/50">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-3 px-4 rounded-xl bg-studio-error-container/70 text-studio-error font-bold text-xs flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">logout</span>
                            Cerrar Sesión
                        </button>
                    </form>
                </div>
            @endif
        </aside>

        <!-- Contenido Principal con scroll fluido -->
        <main id="main-scroll-area" class="flex-1 overflow-y-auto overflow-x-hidden p-4 sm:p-6 lg:p-8 relative">
            <div class="max-w-6xl mx-auto pb-24 lg:pb-12">
                @yield('content')
            </div>
        </main>

        <!-- Barra de Navegación Inferior Móvil (Experiencia App Nativa cómoda con el pulgar) -->
        @if(auth()->check())
            <nav class="lg:hidden fixed bottom-0 inset-x-0 z-30 fm-glass-bar border-t border-studio-outline/70 px-2 pt-2 pb-safe shadow-[0_-8px_24px_-8px_rgba(29,26,35,0.12)]" aria-label="Navegación móvil inferior">
                @if($isCliente)
                    <div class="grid grid-cols-4 gap-1 max-w-md mx-auto">
                        <a href="{{ route('cliente.dashboard') }}#top-inicio" data-mobile-nav="inicio"
                           class="mobile-nav-item flex flex-col items-center justify-center py-1.5 rounded-xl text-brand-700 font-semibold transition active:scale-95">
                            <span class="material-symbols-outlined text-[22px]">home</span>
                            <span class="text-[10px] mt-0.5">Inicio</span>
                        </a>
                        <a href="{{ route('cliente.dashboard') }}#seccion-qr" data-mobile-nav="qr"
                           class="mobile-nav-item flex flex-col items-center justify-center py-1.5 rounded-xl bg-brand-600 text-white font-semibold shadow-glow transition active:scale-95">
                            <span class="material-symbols-outlined text-[22px]">qr_code_scanner</span>
                            <span class="text-[10px] mt-0.5">Pase QR</span>
                        </a>
                        <a href="{{ route('cliente.dashboard') }}#seccion-membresia" data-mobile-nav="membresia"
                           class="mobile-nav-item flex flex-col items-center justify-center py-1.5 rounded-xl text-studio-muted hover:text-brand-700 font-semibold transition active:scale-95">
                            <span class="material-symbols-outlined text-[22px]">card_membership</span>
                            <span class="text-[10px] mt-0.5">Membresía</span>
                        </a>
                        <a href="{{ route('cliente.dashboard') }}#seccion-rutina" data-mobile-nav="rutina"
                           class="mobile-nav-item flex flex-col items-center justify-center py-1.5 rounded-xl text-studio-muted hover:text-brand-700 font-semibold transition active:scale-95">
                            <span class="material-symbols-outlined text-[22px]">fitness_center</span>
                            <span class="text-[10px] mt-0.5">Rutina</span>
                        </a>
                    </div>
                @elseif($isStaff)
                    <div class="grid grid-cols-5 gap-1 max-w-lg mx-auto">
                        <a href="{{ route('recepcion.dashboard') }}" class="flex flex-col items-center justify-center py-1.5 rounded-xl {{ $currentRoute === 'recepcion.dashboard' ? 'bg-brand-600 text-white shadow-glow' : 'text-studio-muted' }} font-semibold transition active:scale-95">
                            <span class="material-symbols-outlined text-[21px]">space_dashboard</span>
                            <span class="text-[10px] mt-0.5">Panel</span>
                        </a>
                        <a href="{{ route('asistencias.index') }}" class="flex flex-col items-center justify-center py-1.5 rounded-xl {{ str_starts_with($currentRoute, 'asistencias') ? 'bg-brand-600 text-white shadow-glow' : 'text-studio-muted' }} font-semibold transition active:scale-95">
                            <span class="material-symbols-outlined text-[21px]">schedule</span>
                            <span class="text-[10px] mt-0.5">Aforo</span>
                        </a>
                        <a href="{{ route('membresias.index') }}" class="flex flex-col items-center justify-center py-1.5 rounded-xl {{ str_starts_with($currentRoute, 'membresias') ? 'bg-brand-600 text-white shadow-glow' : 'text-studio-muted' }} font-semibold transition active:scale-95">
                            <span class="material-symbols-outlined text-[21px]">credit_card</span>
                            <span class="text-[10px] mt-0.5">Planes</span>
                        </a>
                        <a href="{{ route('pagos.index') }}" class="flex flex-col items-center justify-center py-1.5 rounded-xl {{ str_starts_with($currentRoute, 'pagos') ? 'bg-brand-600 text-white shadow-glow' : 'text-studio-muted' }} font-semibold transition active:scale-95">
                            <span class="material-symbols-outlined text-[21px]">payments</span>
                            <span class="text-[10px] mt-0.5">Pagos</span>
                        </a>
                        <button type="button" onclick="toggleMobileDrawer(true)" class="flex flex-col items-center justify-center py-1.5 rounded-xl text-studio-muted font-semibold transition active:scale-95">
                            <span class="material-symbols-outlined text-[21px]">apps</span>
                            <span class="text-[10px] mt-0.5">Más</span>
                        </button>
                    </div>
                @else
                    <div class="grid grid-cols-2 gap-2 max-w-xs mx-auto">
                        <a href="{{ route('rutinas.index') }}" class="flex flex-col items-center justify-center py-1.5 rounded-xl bg-brand-600 text-white font-semibold">
                            <span class="material-symbols-outlined text-[21px]">fitness_center</span>
                            <span class="text-[10px] mt-0.5">Rutinas</span>
                        </a>
                        <button type="button" onclick="toggleMobileDrawer(true)" class="flex flex-col items-center justify-center py-1.5 rounded-xl text-studio-muted font-semibold">
                            <span class="material-symbols-outlined text-[21px]">menu</span>
                            <span class="text-[10px] mt-0.5">Menú</span>
                        </button>
                    </div>
                @endif
            </nav>
        @endif
    </div>

    <script>
        function toggleMobileDrawer(forceOpen = null) {
            const drawer = document.getElementById('mobile-drawer');
            const overlay = document.getElementById('mobile-drawer-overlay');
            if (!drawer || !overlay) return;
            const isClosed = drawer.classList.contains('-translate-x-full');
            const shouldOpen = forceOpen !== null ? forceOpen : isClosed;
            if (shouldOpen) {
                drawer.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            } else {
                drawer.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            }
        }

        window.addEventListener('click', function (e) {
            const btn = document.getElementById('user-menu-btn');
            const dropdown = document.getElementById('user-dropdown');
            if (btn && dropdown && !btn.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
            }

            const notifBtn = document.getElementById('notif-btn');
            const notifDrop = document.getElementById('notif-dropdown');
            if (notifBtn && notifDrop && !notifBtn.contains(e.target) && !notifDrop.contains(e.target)) {
                notifDrop.classList.add('hidden');
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
