<!DOCTYPE html>
<html lang="es" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#420093">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'FitManager' }} — FitManager Pro Studio</title>
    <script>
        (function () {
            try {
                if (localStorage.getItem('fitmanager_theme') === 'dark') {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>

    <!-- Google Fonts: Outfit (Headlines), Geist (UI Body), Geist Mono (Tabular Metrics) & Material Symbols -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@500;600;700&family=Geist:wght@400;500;600;700;800&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@200..600,0..1&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN con Design System FitManager Pro Studio (Paleta Original Preservada) -->
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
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
                        'glow': '0 14px 32px -6px rgba(91, 33, 182, 0.38), 0 6px 14px -4px rgba(66, 0, 147, 0.24)',
                        'amber-glow': '0 10px 24px -6px rgba(245, 158, 11, 0.45)',
                        'card': '0 4px 16px -4px rgba(29, 26, 35, 0.06), 0 2px 6px rgba(29, 26, 35, 0.04)',
                        'floating': '0 22px 46px -12px rgba(66, 0, 147, 0.26), 0 8px 18px -6px rgba(29, 26, 35, 0.08)',
                        'flip-hover': '0 28px 56px -12px rgba(66, 0, 147, 0.36), 0 12px 24px -8px rgba(29, 26, 35, 0.14)',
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
        ::-webkit-scrollbar { width: 7px; height: 7px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(104, 84, 143, 0.3); border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(91, 33, 182, 0.58); }

        /* Barra de Navegación Flotante Editorial (Estilo Referencia con Paleta FitManager) */
        .fm-floating-nav {
            background: linear-gradient(135deg, rgba(46, 0, 107, 0.86) 0%, rgba(66, 0, 147, 0.84) 55%, rgba(91, 33, 182, 0.82) 100%);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 18px 40px -12px rgba(29, 0, 69, 0.42), inset 0 1px 0 rgba(255, 255, 255, 0.16);
            transition: background 240ms ease, box-shadow 240ms ease, transform 240ms ease;
        }
        .fm-floating-nav.is-scrolled {
            background: linear-gradient(135deg, rgba(46, 0, 107, 0.96) 0%, rgba(66, 0, 147, 0.95) 100%);
            box-shadow: 0 20px 44px -10px rgba(29, 0, 69, 0.52);
        }

        /* ===================================================================== */
        /* TARJETAS INTERACTIVAS 3D FLIP + SCALE-UP AL ACERCAR (HOVER / TAP)     */
        /* ===================================================================== */
        .fm-flip-card {
            perspective: 1400px;
            position: relative;
            z-index: 1;
            display: block;
            text-decoration: none;
            transition: transform 380ms cubic-bezier(0.22, 1, 0.36, 1), z-index 0s;
            cursor: pointer;
            will-change: transform;
        }
        .fm-flip-card:hover,
        .fm-flip-card:focus-visible,
        .fm-flip-card.is-flipped {
            z-index: 35;
            transform: scale(1.06) translateY(-10px);
            outline: none;
        }
        .fm-flip-inner {
            position: relative;
            width: 100%;
            height: 100%;
            transform-style: preserve-3d;
            transition: transform 700ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 380ms ease;
            border-radius: 1.25rem;
            box-shadow: 0 14px 32px -10px rgba(66, 0, 147, 0.18), 0 4px 12px -4px rgba(29, 26, 35, 0.08);
        }
        .fm-flip-card:hover .fm-flip-inner,
        .fm-flip-card:focus-visible .fm-flip-inner,
        .fm-flip-card.is-flipped .fm-flip-inner {
            transform: rotateY(180deg);
            box-shadow: 0 28px 56px -12px rgba(66, 0, 147, 0.38), 0 10px 24px -8px rgba(29, 26, 35, 0.16);
        }
        .fm-flip-face {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
            border-radius: 1.25rem;
            overflow: hidden;
        }
        .fm-flip-front {
            transform: rotateY(0deg);
        }
        .fm-flip-back {
            transform: rotateY(180deg);
        }

        /* Tarjetas estándar interactivas */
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

        /* Botones con barrido de brillo al hover */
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
        .fm-btn:hover::after { transform: translateX(120%); }
        .fm-btn:hover { transform: translateY(-2px); }
        .fm-btn:active { transform: translateY(0) scale(0.97); }

        /* Animaciones de entrada */
        @keyframes fmFadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fm-fade-up { animation: fmFadeUp 460ms cubic-bezier(0.2, 0.8, 0.2, 1) both; }
        .fm-stagger > * { animation: fmFadeUp 460ms cubic-bezier(0.2, 0.8, 0.2, 1) both; }
        .fm-stagger > *:nth-child(1) { animation-delay: 50ms; }
        .fm-stagger > *:nth-child(2) { animation-delay: 110ms; }
        .fm-stagger > *:nth-child(3) { animation-delay: 170ms; }
        .fm-stagger > *:nth-child(4) { animation-delay: 230ms; }
        .fm-stagger > *:nth-child(5) { animation-delay: 290ms; }
        .fm-stagger > *:nth-child(6) { animation-delay: 350ms; }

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

        /* Flotación suave */
        @keyframes fmFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }
        .fm-float { animation: fmFloat 4.8s ease-in-out infinite; }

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
        .fm-pulse-live { animation: fmPulseRing 2.2s infinite; }

        .fm-glass-bar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }

        .pb-safe { padding-bottom: max(0.65rem, env(safe-area-inset-bottom)); }

        @media (prefers-reduced-motion: reduce) {
            .fm-card, .fm-btn, .fm-fade-up, .fm-stagger > *, .fm-hero-bg, .fm-float, .fm-qr-laser, .fm-pulse-live, .fm-flip-card, .fm-flip-inner {
                animation: none !important;
                transition: none !important;
            }
        }

        /* ===================================================================== */
        /* MODO OSCURO GLOBAL (FITMANAGER PRO STUDIO)                            */
        /* ===================================================================== */
        html.dark {
            color-scheme: dark;
            --studio-surface: #090910;
            --studio-ink: #F1F5F9;
            --studio-outline: #2B2547;
        }
        html.dark body {
            background-color: #090910;
            color: #F1F5F9;
            background-image:
                radial-gradient(circle at 0% 0%, rgba(124, 58, 237, 0.14) 0%, transparent 45%),
                radial-gradient(circle at 100% 100%, rgba(245, 158, 11, 0.08) 0%, transparent 40%);
        }
        html.dark .fm-glass-bar {
            background: rgba(15, 16, 30, 0.92);
            border-color: rgba(139, 92, 246, 0.22);
        }
        html.dark .bg-white {
            background-color: #131526 !important;
        }
        html.dark .bg-studio-surface {
            background-color: #090910 !important;
        }
        html.dark .text-studio-surface {
            color: #090910 !important;
        }
        html.dark .bg-studio-surface-low,
        html.dark .bg-slate-50,
        html.dark .bg-gray-50 {
            background-color: #191C32 !important;
        }
        html.dark .bg-slate-100,
        html.dark .bg-gray-100,
        html.dark .bg-studio-surface-high {
            background-color: #212540 !important;
        }
        html.dark .text-studio-ink,
        html.dark .text-slate-900,
        html.dark .text-slate-800,
        html.dark .text-gray-900,
        html.dark .text-gray-800 {
            color: #F1F5F9 !important;
        }
        html.dark .text-studio-muted,
        html.dark .text-slate-700,
        html.dark .text-slate-600,
        html.dark .text-slate-500,
        html.dark .text-gray-700,
        html.dark .text-gray-600,
        html.dark .text-gray-500 {
            color: #94A3B8 !important;
        }
        html.dark .border-studio-outline,
        html.dark .border-slate-200,
        html.dark .border-slate-100,
        html.dark .border-gray-200,
        html.dark .border-gray-100,
        html.dark .divide-slate-100 > :not([hidden]) ~ :not([hidden]),
        html.dark .divide-slate-200 > :not([hidden]) ~ :not([hidden]) {
            border-color: #2B2547 !important;
        }
        html.dark input:not([type="checkbox"]):not([type="radio"]):not([type="submit"]):not([type="button"]),
        html.dark select,
        html.dark textarea {
            background-color: #191C32 !important;
            border-color: #362F57 !important;
            color: #F1F5F9 !important;
        }
        html.dark input::placeholder,
        html.dark textarea::placeholder {
            color: #64748B !important;
        }
        html.dark table thead {
            background-color: #191C32 !important;
        }
        html.dark table tbody tr:hover {
            background-color: rgba(124, 58, 237, 0.1) !important;
        }
        html.dark .hover\:bg-slate-50:hover,
        html.dark .hover\:bg-gray-50:hover,
        html.dark .hover\:bg-studio-surface-low:hover {
            background-color: #212540 !important;
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-full text-studio-ink antialiased selection:bg-studio-secondary-container selection:text-brand-800">
    <x-loader />
    @php
        $rol = auth()->check() ? strtoupper(auth()->user()->rol->nombre_rol ?? '') : '';
        $isCliente = $rol === 'CLIENTE';
        $isStaff = in_array($rol, ['RECEPCION', 'RECEPCIONISTA', 'ADMIN', 'ADMINISTRADOR'], true);
        $currentRoute = request()->route()?->getName() ?? '';
        $isFullBleedHero = $fullBleedHero ?? false;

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

    <!-- ====================================================================== -->
    <!-- BARRA DE NAVEGACIÓN FLOTANTE SUPERIOR (ESTILO REFERENCIA GLASS VIOLET) -->
    <!-- ====================================================================== -->
    <header class="fixed top-3 sm:top-4 inset-x-0 z-40 px-3 sm:px-6 pointer-events-none">
        <div id="fm-top-navbar" class="pointer-events-auto max-w-6xl mx-auto rounded-2xl fm-floating-nav px-3.5 sm:px-5 h-16 flex items-center justify-between gap-3">
            <!-- Izquierda: Logo + Separador Vertical (como en la referencia) -->
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleMobileDrawer()" aria-label="Abrir menú"
                        class="lg:hidden w-10 h-10 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 text-white flex items-center justify-center active:scale-95 transition shrink-0">
                    <span class="material-symbols-outlined text-[22px]">menu</span>
                </button>

                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group shrink-0">
                    @if($logoUrl)
                        <div class="w-9 h-9 rounded-xl bg-white/95 p-1 flex items-center justify-center shadow-sm group-hover:scale-105 transition duration-200">
                            <img src="{{ $logoUrl }}" alt="FitManager Logo" class="w-full h-full object-contain">
                        </div>
                    @else
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-accent to-brand-400 flex items-center justify-center text-white shadow-glow group-hover:scale-105 transition">
                            <span class="material-symbols-outlined text-[20px]">bolt</span>
                        </div>
                    @endif
                    <div class="leading-tight">
                        <span class="font-headline font-bold text-base sm:text-[17px] tracking-tight text-white block">FITMANAGER</span>
                        <span class="font-mono text-[9px] tracking-[0.2em] uppercase text-brand-200 block">PRO STUDIO</span>
                    </div>
                </a>

                <span class="hidden lg:block h-7 w-px bg-white/20 ml-1"></span>
            </div>

            <!-- Centro: Enlaces Horizontales Limpios -->
            <nav class="hidden lg:flex items-center gap-1" aria-label="Navegación principal">
                @if(auth()->check())
                    @if($isCliente)
                        <a href="{{ route('cliente.dashboard') }}#top-inicio"
                           class="px-3.5 py-2 rounded-xl text-[13px] font-semibold transition {{ $currentRoute === 'cliente.dashboard' ? 'bg-white/15 text-white border border-white/20' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
                            Inicio
                        </a>
                        <a href="{{ route('cliente.dashboard') }}#seccion-qr"
                           class="px-3.5 py-2 rounded-xl text-[13px] font-semibold text-white/80 hover:text-white hover:bg-white/10 transition">
                            Pase QR
                        </a>
                        <a href="{{ route('cliente.dashboard') }}#seccion-membresia"
                           class="px-3.5 py-2 rounded-xl text-[13px] font-semibold text-white/80 hover:text-white hover:bg-white/10 transition">
                            Membresía &amp; Planes
                        </a>
                        <a href="{{ route('cliente.dashboard') }}#seccion-rutina"
                           class="px-3.5 py-2 rounded-xl text-[13px] font-semibold text-white/80 hover:text-white hover:bg-white/10 transition">
                            Entrenamiento
                        </a>
                        <a href="{{ route('rutinas.index') }}"
                           class="px-3.5 py-2 rounded-xl text-[13px] font-semibold transition {{ str_starts_with($currentRoute, 'rutinas') ? 'bg-white/15 text-white border border-white/20' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
                            Rutinas IA
                        </a>
                    @elseif($isStaff)
                        <a href="{{ route('recepcion.dashboard') }}"
                           class="px-3.5 py-2 rounded-xl text-[13px] font-semibold transition {{ $currentRoute === 'recepcion.dashboard' ? 'bg-white/15 text-white border border-white/20' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
                            Inicio
                        </a>
                        <a href="{{ route('asistencias.index') }}"
                           class="px-3.5 py-2 rounded-xl text-[13px] font-semibold transition {{ str_starts_with($currentRoute, 'asistencias') ? 'bg-white/15 text-white border border-white/20' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
                            Aforo
                        </a>
                        <a href="{{ route('membresias.index') }}"
                           class="px-3.5 py-2 rounded-xl text-[13px] font-semibold transition {{ str_starts_with($currentRoute, 'membresias') ? 'bg-white/15 text-white border border-white/20' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
                            Membresías
                        </a>
                        <a href="{{ route('pagos.index') }}"
                           class="px-3.5 py-2 rounded-xl text-[13px] font-semibold transition {{ str_starts_with($currentRoute, 'pagos') ? 'bg-white/15 text-white border border-white/20' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
                            Pagos
                        </a>
                        <a href="{{ route('maquinas.index') }}"
                           class="px-3.5 py-2 rounded-xl text-[13px] font-semibold transition {{ str_starts_with($currentRoute, 'maquinas') ? 'bg-white/15 text-white border border-white/20' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
                            Máquinas
                        </a>
                        <a href="{{ route('rutinas.index') }}"
                           class="px-3.5 py-2 rounded-xl text-[13px] font-semibold transition {{ str_starts_with($currentRoute, 'rutinas') ? 'bg-white/15 text-white border border-white/20' : 'text-white/80 hover:text-white hover:bg-white/10' }}">
                            Rutinas IA
                        </a>
                    @else
                        <a href="{{ route('rutinas.index') }}"
                           class="px-3.5 py-2 rounded-xl text-[13px] font-semibold bg-white/15 text-white border border-white/20">
                            Rutinas &amp; Entrenamiento
                        </a>
                    @endif
                @endif
            </nav>

            <!-- Derecha: Controles + Botón Grid 9-Puntos (como en la referencia) -->
            <div class="flex items-center gap-2">
                <!-- Estado en vivo -->
                <div class="hidden xl:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold text-white/90">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 fm-pulse-live"></span>
                    <span>En vivo</span>
                </div>

                <!-- Selector de Tema (Claro / Oscuro) -->
                <button type="button" onclick="toggleFitManagerTheme()"
                        aria-label="Cambiar tema claro/oscuro"
                        aria-pressed="false"
                        title="Cambiar a modo oscuro"
                        class="fm-theme-toggle w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 text-white flex items-center justify-center active:scale-95 transition">
                    <span class="material-symbols-outlined text-[20px] fm-theme-icon">dark_mode</span>
                </button>

                <!-- Notificaciones -->
                <div class="relative">
                    <button id="notif-btn" type="button" onclick="document.getElementById('notif-dropdown').classList.toggle('hidden')"
                            aria-label="Notificaciones"
                            class="relative w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 text-white flex items-center justify-center transition">
                        <span class="material-symbols-outlined text-[20px]">notifications</span>
                        <span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-accent"></span>
                    </button>

                    <div id="notif-dropdown" class="hidden absolute right-0 mt-3 w-72 sm:w-80 bg-white rounded-2xl shadow-floating border border-studio-outline/70 p-3 z-50 text-studio-ink">
                        <div class="px-2 py-1.5 border-b border-studio-outline/50 mb-2 flex justify-between items-center">
                            <span class="font-headline text-sm font-bold text-studio-ink">Centro de Actividad</span>
                            <span class="font-mono text-[10px] font-semibold px-2 py-0.5 rounded-full bg-studio-secondary-container text-brand-800">En vivo</span>
                        </div>
                        <div class="space-y-2 text-xs">
                            <div class="p-2.5 rounded-xl bg-studio-surface-low flex items-start gap-2.5">
                                <span class="material-symbols-outlined text-[18px] text-success mt-0.5">qr_code_scanner</span>
                                <div>
                                    <p class="font-semibold text-studio-ink">Control QR Operativo</p>
                                    <p class="text-[11px] text-studio-muted mt-0.5">Marca entrada desde tu móvil o escanea en recepción.</p>
                                </div>
                            </div>
                            <div class="p-2.5 rounded-xl bg-studio-surface-low flex items-start gap-2.5">
                                <span class="material-symbols-outlined text-[18px] text-brand-600 mt-0.5">cloud_done</span>
                                <div>
                                    <p class="font-semibold text-studio-ink">FitCloud Sync Activo</p>
                                    <p class="text-[11px] text-studio-muted mt-0.5">Membresías y aforo actualizados al instante.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Perfil -->
                @if(auth()->check())
                    <div class="relative">
                        <button id="user-menu-btn" type="button" onclick="document.getElementById('user-dropdown').classList.toggle('hidden')"
                                class="flex items-center gap-2 p-1 pr-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 transition">
                            @if($userAvatar)
                                <img src="{{ $userAvatar }}" alt="Avatar" class="w-8 h-8 rounded-lg object-cover ring-2 ring-accent/70">
                            @else
                                <div class="w-8 h-8 rounded-lg bg-accent text-on-accent flex items-center justify-center font-bold text-xs">
                                    {{ strtoupper(substr(auth()->user()->nombre ?? 'U', 0, 1)) }}
                                </div>
                            @endif
                            <span class="hidden md:block text-xs font-bold text-white max-w-[96px] truncate">{{ auth()->user()->nombre }}</span>
                            <span class="material-symbols-outlined text-[16px] text-white/80 hidden sm:inline-flex">expand_more</span>
                        </button>

                        <div id="user-dropdown" class="hidden absolute right-0 mt-3 w-60 bg-white rounded-2xl shadow-floating border border-studio-outline/70 p-2 z-50 text-studio-ink">
                            <div class="px-3 py-2 border-b border-studio-outline/50 mb-1">
                                <p class="text-xs font-bold text-studio-ink">{{ auth()->user()->nombre }} {{ auth()->user()->apellido }}</p>
                                <span class="inline-block mt-1 font-mono text-[9px] uppercase font-semibold tracking-wider px-2 py-0.5 rounded-full bg-studio-secondary-container text-brand-800">
                                    {{ auth()->user()->rol->nombre_rol ?? 'Usuario' }}
                                </span>
                            </div>
                            <a href="{{ route('home') }}" class="flex items-center gap-2.5 px-3 py-2.5 text-xs font-semibold text-studio-muted hover:text-brand-700 hover:bg-studio-surface-low rounded-xl transition">
                                <span class="material-symbols-outlined text-[18px]">home</span>
                                Panel Principal
                            </a>
                            <a href="{{ route('rutinas.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 text-xs font-semibold text-studio-muted hover:text-brand-700 hover:bg-studio-surface-low rounded-xl transition">
                                <span class="material-symbols-outlined text-[18px]">fitness_center</span>
                                Mis Rutinas
                            </a>
                            <div class="my-1 border-t border-studio-outline/50"></div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2.5 text-xs font-semibold text-studio-error hover:bg-studio-error-container/50 rounded-xl transition text-left">
                                    <span class="material-symbols-outlined text-[18px]">logout</span>
                                    Cerrar Sesión
                                </button>
                            </form>
                        </div>
                    </div>
                @endif

                <!-- Icono de 9 Puntos (App Launcher de todos los paneles — icónico de la referencia) -->
                @if(auth()->check())
                    <button type="button" onclick="toggleAppLauncher()" title="Todos los Paneles y Módulos" aria-label="Abrir paneles"
                            class="w-10 h-10 rounded-xl bg-white/15 hover:bg-accent hover:text-on-accent border border-white/20 text-white flex items-center justify-center transition active:scale-95">
                        <span class="material-symbols-outlined text-[22px]">apps</span>
                    </button>
                @endif
            </div>
        </div>
    </header>

    <!-- ====================================================================== -->
    <!-- LAUNCHER VISUAL DE TODOS LOS PANELES (AL CLICAR EL BOTÓN 9-PUNTOS)     -->
    <!-- ====================================================================== -->
    @if(auth()->check())
        <div id="app-launcher-modal" onclick="if(event.target === this) toggleAppLauncher(false)"
             class="hidden fixed inset-0 z-50 bg-[#1D0045]/75 backdrop-blur-md flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl shadow-floating border border-studio-outline/80 max-w-3xl w-full p-6 sm:p-7 relative overflow-hidden max-h-[88vh] overflow-y-auto fm-fade-up">
                <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-[#420093] via-[#7C3AED] to-[#F59E0B]"></div>

                <div class="flex items-center justify-between gap-3 mb-5">
                    <div>
                        <span class="font-mono text-[10px] font-bold uppercase tracking-widest text-brand-600">Navegación Directa</span>
                        <h3 class="font-headline text-2xl font-bold text-studio-ink">Todos los Paneles FitManager</h3>
                    </div>
                    <button type="button" onclick="toggleAppLauncher(false)" class="w-10 h-10 rounded-xl bg-studio-surface-low hover:bg-studio-secondary-container text-brand-800 flex items-center justify-center transition">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>

                @if($isStaff)
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        @php
                            $launcherItems = [
                                ['route' => 'recepcion.dashboard', 'title' => 'Recepción & Kiosko', 'sub' => 'Panel principal en vivo', 'icon' => 'space_dashboard', 'img' => 'img/modulos/hero_panoramic.jpg'],
                                ['route' => 'asistencias.index', 'title' => 'Control de Aforo', 'sub' => 'Entradas y salidas QR', 'icon' => 'schedule', 'img' => 'img/modulos/aforo.jpg'],
                                ['route' => 'membresias.index', 'title' => 'Membresías', 'sub' => 'Suscripciones activas', 'icon' => 'credit_card', 'img' => 'img/modulos/membresias.jpg'],
                                ['route' => 'casilleros.index', 'title' => 'Casilleros', 'sub' => 'Asignación inteligente', 'icon' => 'lock', 'img' => 'img/modulos/casilleros.jpg'],
                                ['route' => 'pagos.index', 'title' => 'Pagos & Finanzas', 'sub' => 'Caja y comprobantes', 'icon' => 'payments', 'img' => 'img/modulos/pagos.jpg'],
                                ['route' => 'maquinas.index', 'title' => 'Máquinas', 'sub' => 'Biomecánica y estado', 'icon' => 'settings', 'img' => 'img/modulos/maquinas.jpg'],
                                ['route' => 'planes.index', 'title' => 'Planes & Tarifas', 'sub' => 'Catálogo comercial', 'icon' => 'sell', 'img' => 'img/modulos/planes.jpg'],
                                ['route' => 'usuarios.index', 'title' => 'Atletas & Staff', 'sub' => 'Directorio completo', 'icon' => 'group', 'img' => 'img/modulos/atletas.jpg'],
                                ['route' => 'evaluaciones.index', 'title' => 'Biometría', 'sub' => 'Evaluaciones físicas', 'icon' => 'monitoring', 'img' => 'img/modulos/evaluaciones.jpg'],
                                ['route' => 'rutinas.index', 'title' => 'Rutinas & IA', 'sub' => 'Entrenamiento guiado', 'icon' => 'auto_awesome', 'img' => 'img/modulos/rutinas.jpg'],
                            ];
                        @endphp
                        @foreach($launcherItems as $item)
                            <a href="{{ route($item['route']) }}"
                               class="group relative h-28 rounded-2xl overflow-hidden border border-studio-outline/70 shadow-card hover:shadow-glow hover:scale-[1.03] transition duration-300 flex flex-col justify-end p-3.5 text-white">
                                <img src="{{ asset($item['img']) }}" alt="{{ $item['title'] }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#2E006B]/95 via-[#420093]/65 to-[#420093]/20"></div>
                                <div class="relative z-10 flex items-center gap-2">
                                    <span class="w-8 h-8 rounded-lg bg-white/15 backdrop-blur-md border border-white/25 flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[18px] text-accent">{{ $item['icon'] }}</span>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="font-headline font-bold text-sm leading-tight truncate">{{ $item['title'] }}</p>
                                        <p class="text-[10px] text-white/80 truncate">{{ $item['sub'] }}</p>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @elseif($isCliente)
                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('cliente.dashboard') }}#seccion-qr" onclick="toggleAppLauncher(false)"
                           class="group relative h-32 rounded-2xl overflow-hidden border border-studio-outline/70 shadow-card hover:shadow-glow hover:scale-[1.03] transition duration-300 flex flex-col justify-end p-4 text-white">
                            <img src="{{ asset('img/modulos/qr_access.jpg') }}" alt="Pase QR" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#2E006B]/95 via-[#420093]/60 to-transparent"></div>
                            <div class="relative z-10">
                                <span class="material-symbols-outlined text-accent text-[22px]">qr_code_2</span>
                                <p class="font-headline font-bold text-base">Mi Pase QR</p>
                                <p class="text-[11px] text-white/80">Entrada y escáner móvil</p>
                            </div>
                        </a>
                        <a href="{{ route('cliente.dashboard') }}#seccion-membresia" onclick="toggleAppLauncher(false)"
                           class="group relative h-32 rounded-2xl overflow-hidden border border-studio-outline/70 shadow-card hover:shadow-glow hover:scale-[1.03] transition duration-300 flex flex-col justify-end p-4 text-white">
                            <img src="{{ asset('img/modulos/membresias.jpg') }}" alt="Membresía" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#2E006B]/95 via-[#420093]/60 to-transparent"></div>
                            <div class="relative z-10">
                                <span class="material-symbols-outlined text-accent text-[22px]">card_membership</span>
                                <p class="font-headline font-bold text-base">Mi Membresía</p>
                                <p class="text-[11px] text-white/80">Planes y recibos digitales</p>
                            </div>
                        </a>
                        <a href="{{ route('cliente.dashboard') }}#seccion-rutina" onclick="toggleAppLauncher(false)"
                           class="group relative h-32 rounded-2xl overflow-hidden border border-studio-outline/70 shadow-card hover:shadow-glow hover:scale-[1.03] transition duration-300 flex flex-col justify-end p-4 text-white">
                            <img src="{{ asset('img/modulos/rutinas.jpg') }}" alt="Entrenamiento" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#2E006B]/95 via-[#420093]/60 to-transparent"></div>
                            <div class="relative z-10">
                                <span class="material-symbols-outlined text-accent text-[22px]">fitness_center</span>
                                <p class="font-headline font-bold text-base">Entrenamiento Hoy</p>
                                <p class="text-[11px] text-white/80">Series, cargas y descanso</p>
                            </div>
                        </a>
                        <a href="{{ route('rutinas.index') }}"
                           class="group relative h-32 rounded-2xl overflow-hidden border border-studio-outline/70 shadow-card hover:shadow-glow hover:scale-[1.03] transition duration-300 flex flex-col justify-end p-4 text-white">
                            <img src="{{ asset('img/modulos/maquinas.jpg') }}" alt="Rutinas IA" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#2E006B]/95 via-[#420093]/60 to-transparent"></div>
                            <div class="relative z-10">
                                <span class="material-symbols-outlined text-accent text-[22px]">auto_awesome</span>
                                <p class="font-headline font-bold text-base">Motor Rutinas IA</p>
                                <p class="text-[11px] text-white/80">Catálogo de rutinas</p>
                            </div>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- ====================================================================== -->
    <!-- DRAWER LATERAL MÓVIL                                                   -->
    <!-- ====================================================================== -->
    <div id="mobile-drawer-overlay" onclick="toggleMobileDrawer(false)" class="fixed inset-0 bg-studio-ink/55 backdrop-blur-sm z-40 hidden lg:hidden transition-opacity"></div>
    <aside id="mobile-drawer" class="fixed inset-y-0 left-0 w-72 max-w-[85vw] bg-white z-50 -translate-x-full transition-transform duration-200 ease-out lg:hidden flex flex-col shadow-2xl border-r border-studio-outline/60">
        <div class="h-16 px-5 flex items-center justify-between border-b border-studio-outline/50 bg-gradient-to-r from-brand-900 to-brand-700 text-white">
            <div class="flex items-center gap-2.5">
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="Logo" class="w-8 h-8 rounded-lg object-contain bg-white p-1">
                @endif
                <span class="font-headline font-bold text-lg">FitManager</span>
            </div>
            <button type="button" onclick="toggleMobileDrawer(false)" aria-label="Cerrar menú"
                    class="w-9 h-9 rounded-lg bg-white/15 text-white flex items-center justify-center">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <div class="p-4 space-y-1 flex-1 overflow-y-auto">
            @if(auth()->check())
                @if($isCliente)
                    <a href="{{ route('cliente.dashboard') }}" onclick="toggleMobileDrawer(false)" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm {{ $currentRoute === 'cliente.dashboard' ? 'bg-brand-600 text-white shadow-glow' : 'text-studio-ink hover:bg-studio-surface-low' }}">
                        <span class="material-symbols-outlined text-[20px]">qr_code_2</span> Mi Portal &amp; Pase QR
                    </a>
                    <a href="{{ route('cliente.dashboard') }}#seccion-membresia" onclick="toggleMobileDrawer(false)" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm text-studio-ink hover:bg-studio-surface-low">
                        <span class="material-symbols-outlined text-[20px] text-brand-600">card_membership</span> Mi Membresía &amp; Planes
                    </a>
                    <a href="{{ route('cliente.dashboard') }}#seccion-rutina" onclick="toggleMobileDrawer(false)" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm text-studio-ink hover:bg-studio-surface-low">
                        <span class="material-symbols-outlined text-[20px] text-brand-600">fitness_center</span> Entrenamiento de Hoy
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

    <!-- ====================================================================== -->
    <!-- CONTENIDO PRINCIPAL                                                    -->
    <!-- ====================================================================== -->
    @if($isFullBleedHero)
        <main id="main-scroll-area" class="min-h-screen w-full overflow-x-hidden pb-24 lg:pb-16">
            @yield('content')
        </main>
    @else
        <main id="main-scroll-area" class="min-h-screen w-full overflow-x-hidden pt-24 sm:pt-28 px-4 sm:px-6 lg:px-8 pb-24 lg:pb-16">
            <div class="max-w-6xl mx-auto">
                @yield('content')
            </div>
        </main>
    @endif

    <!-- ====================================================================== -->
    <!-- BARRA DE NAVEGACIÓN INFERIOR MÓVIL                                     -->
    <!-- ====================================================================== -->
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
                    <button type="button" onclick="toggleAppLauncher(true)" class="flex flex-col items-center justify-center py-1.5 rounded-xl text-studio-muted font-semibold transition active:scale-95">
                        <span class="material-symbols-outlined text-[21px]">apps</span>
                        <span class="text-[10px] mt-0.5">Paneles</span>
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

    <script>
        function toggleMobileDrawer(forceOpen = null) {
            const drawer = document.getElementById('mobile-drawer');
            const overlay = document.getElementById('mobile-drawer-overlay');
            if (!drawer || !overlay) return;
            const isClosed = drawer.classList.contains('-translate-x-full');
            const shouldOpen = forceOpen !== null ? forceOpen : isClosed;
            drawer.classList.toggle('-translate-x-full', !shouldOpen);
            overlay.classList.toggle('hidden', !shouldOpen);
        }

        function toggleAppLauncher(forceOpen = null) {
            const modal = document.getElementById('app-launcher-modal');
            if (!modal) return;
            const shouldOpen = forceOpen !== null ? forceOpen : modal.classList.contains('hidden');
            modal.classList.toggle('hidden', !shouldOpen);
        }

        // Efecto de scroll en barra flotante
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('fm-top-navbar');
            if (nav) nav.classList.toggle('is-scrolled', window.scrollY > 24);
        }, { passive: true });

        // Soporte táctil inteligente para tarjetas 3D Flip (1er toque voltea y agranda, 2do toque navega)
        document.addEventListener('click', (e) => {
            const flipCard = e.target.closest('.fm-flip-card');
            if (flipCard && window.matchMedia('(hover: none)').matches) {
                if (!flipCard.classList.contains('is-flipped') && !e.target.closest('button, .fm-flip-cta')) {
                    e.preventDefault();
                    document.querySelectorAll('.fm-flip-card.is-flipped').forEach((c) => {
                        if (c !== flipCard) c.classList.remove('is-flipped');
                    });
                    flipCard.classList.add('is-flipped');
                }
            }
        });

        // Cierre de dropdowns y modales al hacer clic fuera o con ESC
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

        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                toggleAppLauncher(false);
                toggleMobileDrawer(false);
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
