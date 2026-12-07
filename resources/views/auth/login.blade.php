<!DOCTYPE html>
<html lang="es" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#420093">
    <title>FitManager Pro Studio — Acceso Inteligente</title>
    <script>
        (function () {
            try {
                if (localStorage.getItem('fitmanager_theme') === 'dark') {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@500;600&family=Geist:wght@400;500;600;700&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@200..600,0..1&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Geist"', 'sans-serif'],
                        headline: ['"Outfit"', 'sans-serif'],
                        mono: ['"Geist Mono"', 'monospace'],
                    },
                    colors: {
                        accent: '#F59E0B',
                        'on-accent': '#1D1A23',
                        studio: {
                            surface: '#F8F6FC',
                            ink: '#1D1A23',
                            muted: '#4A4453',
                            outline: '#CCC3D6',
                        },
                        brand: {
                            50: '#F6EEFB',
                            100: '#EBDDFF',
                            200: '#D3BBFF',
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
                        'glow': '0 14px 32px -6px rgba(91, 33, 182, 0.42)',
                        'amber-glow': '0 10px 24px -6px rgba(245, 158, 11, 0.45)',
                        'floating': '0 24px 50px -12px rgba(29, 0, 69, 0.32)',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Geist', sans-serif; background-color: #F8F6FC; color: #1D1A23; }
        html.dark { color-scheme: dark; }
        html.dark body { background-color: #090910 !important; color: #F1F5F9 !important; }
        html.dark .bg-white { background-color: #131526 !important; }
        html.dark .bg-studio-surface,
        html.dark .bg-slate-50 { background-color: #191C32 !important; }
        html.dark .text-studio-ink,
        html.dark .text-slate-900,
        html.dark .text-slate-800 { color: #F1F5F9 !important; }
        html.dark .text-studio-surface { color: #090910 !important; }
        html.dark .text-studio-muted,
        html.dark .text-slate-600,
        html.dark .text-slate-500 { color: #94A3B8 !important; }
        html.dark .border-studio-outline,
        html.dark .border-slate-200,
        html.dark .border-slate-100 { border-color: #2B2547 !important; }
        html.dark input:not([type="checkbox"]):not([type="radio"]):not([type="submit"]):not([type="button"]) {
            background-color: #191C32 !important;
            border-color: #362F57 !important;
            color: #F1F5F9 !important;
        }
        html.dark input::placeholder { color: #64748B !important; }
        .material-symbols-outlined { display: inline-flex; align-items: center; justify-content: center; line-height: 1; vertical-align: middle; }

        .fm-floating-nav {
            background: linear-gradient(135deg, rgba(46, 0, 107, 0.86) 0%, rgba(66, 0, 147, 0.84) 55%, rgba(91, 33, 182, 0.82) 100%);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 18px 40px -12px rgba(29, 0, 69, 0.45);
        }

        /* 3D Flip + Scale-up Card */
        .fm-flip-card {
            perspective: 1400px;
            position: relative;
            z-index: 1;
            transition: transform 380ms cubic-bezier(0.22, 1, 0.36, 1), z-index 0s;
            cursor: pointer;
        }
        .fm-flip-card:hover,
        .fm-flip-card.is-flipped {
            z-index: 30;
            transform: scale(1.06) translateY(-10px);
        }
        .fm-flip-inner {
            position: relative;
            width: 100%;
            height: 100%;
            transform-style: preserve-3d;
            transition: transform 700ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 380ms ease;
            border-radius: 1.25rem;
            box-shadow: 0 14px 32px -10px rgba(66, 0, 147, 0.2), 0 4px 12px -4px rgba(29, 26, 35, 0.08);
        }
        .fm-flip-card:hover .fm-flip-inner,
        .fm-flip-card.is-flipped .fm-flip-inner {
            transform: rotateY(180deg);
            box-shadow: 0 28px 56px -12px rgba(66, 0, 147, 0.38);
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
        .fm-flip-front { transform: rotateY(0deg); }
        .fm-flip-back { transform: rotateY(180deg); }

        @keyframes heroDrift {
            0%, 100% { transform: scale(1.02); }
            50% { transform: scale(1.08); }
        }
        .hero-drift { animation: heroDrift 24s ease-in-out infinite; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-up { animation: fadeUp 480ms cubic-bezier(0.2, 0.8, 0.2, 1) both; }

        .fm-btn { position: relative; overflow: hidden; transition: transform 160ms ease, box-shadow 200ms ease, background-color 160ms ease; }
        .fm-btn::after {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(110deg, transparent 20%, rgba(255,255,255,0.28) 50%, transparent 80%);
            transform: translateX(-120%); transition: transform 520ms ease; pointer-events: none;
        }
        .fm-btn:hover::after { transform: translateX(120%); }
        .fm-btn:hover { transform: translateY(-2px); }
        .fm-btn:active { transform: scale(0.97); }
    </style>
</head>
@php
    $bgLogin = file_exists(public_path('img/modulos/hero_panoramic.jpg'))
        ? asset('img/modulos/hero_panoramic.jpg')
        : asset('img/branding/studio_hero.jpg');
    $logoLogin = file_exists(public_path('img/branding/logo.png')) ? asset('img/branding/logo.png') : null;
@endphp
<body class="min-h-screen bg-studio-surface text-studio-ink antialiased">
    <x-loader />

    <!-- Barra Flotante Glass Violet (Estilo Referencia) -->
    <header class="fixed top-3 sm:top-4 inset-x-0 z-40 px-3 sm:px-6 pointer-events-none">
        <div class="pointer-events-auto max-w-6xl mx-auto rounded-2xl fm-floating-nav px-4 sm:px-6 h-16 flex items-center justify-between gap-4 text-white">
            <div class="flex items-center gap-3">
                @if($logoLogin)
                    <div class="w-9 h-9 rounded-xl bg-white/95 p-1 flex items-center justify-center shadow-sm">
                        <img src="{{ $logoLogin }}" alt="FitManager Logo" class="w-full h-full object-contain">
                    </div>
                @else
                    <div class="w-9 h-9 rounded-xl bg-accent text-on-accent flex items-center justify-center font-bold">
                        <span class="material-symbols-outlined text-[20px]">bolt</span>
                    </div>
                @endif
                <div class="leading-tight">
                    <span class="font-headline font-bold text-base tracking-tight block">FITMANAGER</span>
                    <span class="font-mono text-[9px] uppercase tracking-[0.2em] text-brand-200 block">PRO STUDIO</span>
                </div>
                <span class="hidden md:block h-7 w-px bg-white/20 ml-2"></span>
                <nav class="hidden md:flex items-center gap-1 ml-1 text-xs font-semibold">
                    <a href="#acceso" class="px-3 py-2 rounded-xl bg-white/15 text-white">Inicio</a>
                    <a href="#servicios-interactivos" class="px-3 py-2 rounded-xl text-white/80 hover:text-white hover:bg-white/10 transition">Paneles</a>
                    <a href="{{ route('registro') }}" class="px-3 py-2 rounded-xl text-white/80 hover:text-white hover:bg-white/10 transition">Planes &amp; Registro</a>
                </nav>
            </div>

            <div class="flex items-center gap-2">
                <button type="button" onclick="toggleFitManagerTheme()"
                        aria-label="Cambiar tema claro/oscuro"
                        aria-pressed="false"
                        title="Cambiar a modo oscuro"
                        class="fm-theme-toggle w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 text-white flex items-center justify-center active:scale-95 transition">
                    <span class="material-symbols-outlined text-[19px] fm-theme-icon">dark_mode</span>
                </button>
                <button type="button" onclick="openModalQR()"
                        class="fm-btn px-3.5 py-2 rounded-xl bg-accent text-on-accent font-bold text-xs inline-flex items-center gap-1.5 shadow-amber-glow">
                    <span class="material-symbols-outlined text-[18px]">qr_code_2</span>
                    <span class="hidden sm:inline">Registro QR</span>
                </button>
            </div>
        </div>
    </header>

    <!-- HERO PANORÁMICO CURVO CON LOGIN -->
    <section id="acceso" class="relative overflow-hidden bg-[#1D0045] text-white pt-28 sm:pt-32 pb-36 sm:pb-44">
        <img src="{{ $bgLogin }}" alt="FitManager Pro Studio" class="absolute inset-0 w-full h-full object-cover opacity-40 hero-drift pointer-events-none">
        <div class="absolute inset-0 bg-gradient-to-r from-[#1D0045]/95 via-[#420093]/85 to-[#5B21B6]/60 pointer-events-none"></div>

        <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
            <!-- Columna Editorial Izquierda -->
            <div class="lg:col-span-7 space-y-5 fade-up">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/12 backdrop-blur-md border border-white/20 text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-accent"></span>
                    Bienvenidos a FitManager Pro Studio
                </span>

                <h1 class="font-headline text-4xl sm:text-5xl lg:text-[54px] font-extrabold tracking-tight leading-[1.06]">
                    Tu Gimnasio Inteligente<br class="hidden sm:inline"> en Tiempo Real
                </h1>

                <p class="text-base sm:text-lg text-brand-100 font-medium">
                    Para Atletas, Coaches y Recepción
                </p>

                <p class="text-xs sm:text-sm text-white/80 max-w-lg leading-relaxed">
                    Control de accesos por QR dinámico, membresías digitales, rutinas interactivas con temporizador y gestión integral del club en un solo lugar.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a href="{{ route('registro') }}"
                       class="fm-btn min-h-[46px] px-6 py-3 rounded-xl border-2 border-white/70 bg-white/10 hover:bg-white hover:text-brand-900 backdrop-blur-md text-white font-bold text-sm inline-flex items-center gap-2 transition">
                        <span class="material-symbols-outlined text-[19px]">person_add</span>
                        <span>Crear Cuenta Nueva</span>
                    </a>
                    <a href="#servicios-interactivos"
                       class="min-h-[46px] px-4 py-3 rounded-xl text-white/85 hover:text-white font-semibold text-sm inline-flex items-center gap-1.5">
                        <span>Explorar Perfiles</span>
                        <span class="material-symbols-outlined text-[18px]">south</span>
                    </a>
                </div>
            </div>

            <!-- Tarjeta de Login Derecha -->
            <div class="lg:col-span-5 w-full max-w-md mx-auto fade-up" style="animation-delay: 80ms;">
                <div class="bg-white rounded-3xl p-6 sm:p-7 shadow-floating border border-white/70 relative overflow-hidden text-studio-ink">
                    <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-[#420093] via-[#5B21B6] to-[#F59E0B]"></div>

                    <div class="flex items-center justify-between gap-3 mb-5">
                        <div>
                            <h2 class="font-headline text-2xl font-bold text-[#1D1A23] leading-tight">Iniciar Sesión</h2>
                            <p class="text-xs text-[#4A4453] mt-0.5">Accede a tu portal o selecciona un perfil abajo</p>
                        </div>
                        <button type="button" onclick="openModalQR()"
                                class="fm-btn px-3 py-2 rounded-xl bg-[#FFEEDE] text-[#472A00] border border-[#FFDDB8] text-xs font-bold inline-flex items-center gap-1 shrink-0">
                            <span class="material-symbols-outlined text-[17px]">qr_code_2</span>
                            <span>QR</span>
                        </button>
                    </div>

                    @if(session('success'))
                        <div class="bg-[#C8EAD7] border border-[#0D6E4F]/30 text-[#003826] p-3 rounded-xl mb-4 text-xs font-semibold flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-[#0D6E4F]">check_circle</span>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="bg-[#FFDAD6] border border-[#BA1A1A]/30 text-[#410002] p-3 rounded-xl mb-4 text-xs font-semibold flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-[#BA1A1A]">error</span>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="bg-[#FFDAD6] border border-[#BA1A1A]/30 text-[#410002] p-3 rounded-xl mb-4 text-xs font-semibold flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-[#BA1A1A]">warning</span>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    <form id="login-form" action="{{ route('login.post') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="input-email" class="block text-[11px] font-bold uppercase tracking-wider text-[#4A4453] mb-1.5">Correo Electrónico</label>
                            <input type="email" id="input-email" name="email" value="{{ old('email', 'cliente@fitmanager.com') }}" required autocomplete="email"
                                   class="w-full px-4 py-3 rounded-xl border border-[#CCC3D6] bg-[#F8F6FC] focus:bg-white focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 text-sm font-medium text-[#1D1A23] transition">
                        </div>

                        <div>
                            <label for="input-password" class="block text-[11px] font-bold uppercase tracking-wider text-[#4A4453] mb-1.5">Contraseña</label>
                            <input type="password" id="input-password" name="password" value="cliente123" required autocomplete="current-password"
                                   class="w-full px-4 py-3 rounded-xl border border-[#CCC3D6] bg-[#F8F6FC] focus:bg-white focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 text-sm font-medium text-[#1D1A23] transition">
                        </div>

                        <button type="submit" class="fm-btn w-full min-h-[48px] bg-[#5B21B6] hover:bg-[#420093] text-white font-bold py-3.5 px-4 rounded-xl shadow-glow text-sm flex items-center justify-center gap-2">
                            <span>Ingresar a FitManager</span>
                            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Onda Curva Inferior -->
        <svg class="absolute bottom-0 left-0 w-full h-16 sm:h-24 text-studio-surface pointer-events-none" viewBox="0 0 1440 120" preserveAspectRatio="none">
            <path d="M0,45 Q540,125 1440,10 L1440,120 L0,120 Z" fill="currentColor"></path>
        </svg>
    </section>

    <!-- 4 TARJETAS ESCALONADAS 3D FLIP + SCALE (SELECCIÓN RÁPIDA DE PERFIL) -->
    <section id="servicios-interactivos" class="relative z-20 -mt-28 sm:-mt-32 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 lg:gap-6">
            @php
                $perfiles = [
                    [
                        'title' => 'Portal Atleta',
                        'sub' => 'Pase QR móvil, membresía y rutina diaria',
                        'desc' => 'Marca tu entrada desde el teléfono, consulta tu membresía VIP y registra tus pesos con temporizador en vivo.',
                        'email' => 'cliente@fitmanager.com',
                        'pwd' => 'cliente123',
                        'img' => asset('img/modulos/qr_access.jpg'),
                        'featured' => true,
                        'offset' => 'lg:translate-y-6',
                    ],
                    [
                        'title' => 'Recepción Live',
                        'sub' => 'Kiosko QR, control de aforo y pagos',
                        'desc' => 'Valida pases QR con cámara en segundos, gestiona el aforo en tiempo real y cobra renovaciones al instante.',
                        'email' => 'recepcion@fitmanager.com',
                        'pwd' => 'recepcion123',
                        'img' => asset('img/modulos/aforo.jpg'),
                        'featured' => false,
                        'offset' => 'lg:translate-y-2',
                    ],
                    [
                        'title' => 'Administración',
                        'sub' => 'Planes, máquinas, casilleros y finanzas',
                        'desc' => 'Control total de la operación del gimnasio: inventario de máquinas, reportes de caja, personal y suscripciones.',
                        'email' => 'admin@fitmanager.com',
                        'pwd' => 'admin123',
                        'img' => asset('img/modulos/membresias.jpg'),
                        'featured' => false,
                        'offset' => 'lg:-translate-y-2',
                    ],
                    [
                        'title' => 'Coach & IA',
                        'sub' => 'Rutinas personalizadas y seguimiento',
                        'desc' => 'Diseña planes de entrenamiento vinculados al equipamiento del club y monitorea el avance de cada atleta.',
                        'email' => 'entrenador@fitmanager.com',
                        'pwd' => 'entrenador123',
                        'img' => asset('img/modulos/rutinas.jpg'),
                        'featured' => false,
                        'offset' => 'lg:-translate-y-6',
                    ],
                ];
            @endphp

            @foreach($perfiles as $perf)
                <div onclick="setCredentialsAndSubmit('{{ $perf['email'] }}', '{{ $perf['pwd'] }}')" role="button" tabindex="0"
                     class="fm-flip-card h-[290px] {{ $perf['offset'] }}">
                    <div class="fm-flip-inner">
                        <!-- Frente -->
                        <div class="fm-flip-face fm-flip-front {{ $perf['featured'] ? 'bg-gradient-to-br from-[#7C3AED] via-[#5B21B6] to-[#420093] text-white border border-brand-400/50' : 'bg-white border border-studio-outline/70 text-studio-ink' }} flex flex-col justify-between">
                            <div class="relative h-32 overflow-hidden">
                                <img src="{{ $perf['img'] }}" alt="{{ $perf['title'] }}" class="w-full h-full object-cover">
                                <div class="absolute inset-0 {{ $perf['featured'] ? 'bg-gradient-to-t from-[#5B21B6] via-[#5B21B6]/35 to-transparent' : 'bg-gradient-to-t from-black/50 to-transparent' }}"></div>
                            </div>
                            <div class="p-5 pt-3 flex-1 flex flex-col justify-between">
                                <div>
                                    <h3 class="font-headline text-xl font-bold leading-tight {{ $perf['featured'] ? 'text-white' : 'text-brand-900' }}">{{ $perf['title'] }}</h3>
                                    <p class="text-xs mt-1 {{ $perf['featured'] ? 'text-white/85' : 'text-studio-muted' }}">{{ $perf['sub'] }}</p>
                                </div>
                                <div class="flex items-center justify-between pt-2 border-t {{ $perf['featured'] ? 'border-white/15' : 'border-studio-outline/50' }}">
                                    <span class="px-3 py-1.5 rounded-lg text-[11px] font-bold {{ $perf['featured'] ? 'bg-white text-brand-900' : 'bg-brand-600 text-white' }}">Ver Más</span>
                                    <span class="material-symbols-outlined text-[18px] {{ $perf['featured'] ? 'text-accent' : 'text-brand-500' }}">flip</span>
                                </div>
                            </div>
                        </div>

                        <!-- Reverso -->
                        <div class="fm-flip-face fm-flip-back bg-gradient-to-br from-[#2E006B] via-[#420093] to-[#5B21B6] text-white p-5 flex flex-col justify-between border border-accent/50">
                            <div>
                                <span class="font-mono text-[10px] uppercase tracking-widest text-accent font-bold">Acceso Demo 1-Clic</span>
                                <h3 class="font-headline text-xl font-bold mt-1.5">{{ $perf['title'] }}</h3>
                                <p class="text-xs text-white/85 mt-2 leading-relaxed">{{ $perf['desc'] }}</p>
                            </div>
                            <span class="w-full py-2.5 px-4 rounded-xl bg-accent text-on-accent font-bold text-xs flex items-center justify-center gap-1.5">
                                <span>Entrar como {{ $perf['title'] }}</span>
                                <span class="material-symbols-outlined text-[16px]">login</span>
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <p class="text-center text-xs text-studio-muted mt-12">
            © {{ date('Y') }} FitManager Pro Studio • Plataforma Inteligente de Gestión Fitness
        </p>
    </section>

    <!-- Modal QR Registro Express -->
    <div id="modal-qr-registro" class="fixed inset-0 z-50 bg-[#1D1A23]/70 backdrop-blur-sm hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl p-7 max-w-sm w-full text-center shadow-floating border border-[#E4DCEB] relative">
            <button type="button" onclick="closeModalQR()" class="absolute top-3.5 right-3.5 w-9 h-9 rounded-xl bg-[#F6EEFB] text-[#4A4453] hover:text-[#1D1A23] flex items-center justify-center">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
            <div class="w-12 h-12 rounded-xl bg-[#EBDDFF] text-[#420093] flex items-center justify-center mx-auto mb-3">
                <span class="material-symbols-outlined text-[26px]">qr_code_2</span>
            </div>
            <h3 class="font-headline text-xl font-bold text-[#1D1A23]">Registro Express por QR</h3>
            <p class="text-xs text-[#4A4453] mt-1 mb-5">
                Escanea con la cámara de tu teléfono para elegir tu plan y activar tu acceso al instante.
            </p>
            <div class="bg-gradient-to-tr from-[#420093] to-[#5B21B6] p-2 rounded-2xl inline-block shadow-glow mb-4">
                <div class="bg-white p-3 rounded-xl">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data={{ urlencode(url('/registro-qr')) }}"
                         alt="QR de Registro Express" class="w-48 h-48 mx-auto rounded-lg">
                </div>
            </div>
            <p class="font-mono text-[11px] text-[#5B21B6] font-semibold bg-[#F6EEFB] py-1.5 px-3 rounded-lg border border-[#D3BBFF] truncate">
                {{ url('/registro-qr') }}
            </p>
            <a href="{{ route('registro') }}" class="mt-4 inline-flex items-center gap-1 text-xs font-bold text-[#5B21B6] hover:underline">
                <span>Abrir formulario directamente</span>
                <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
            </a>
        </div>
    </div>

    <script>
        function setCredentialsAndSubmit(email, pwd) {
            document.getElementById('input-email').value = email;
            document.getElementById('input-password').value = pwd;
            document.getElementById('login-form').submit();
        }
        function openModalQR() { document.getElementById('modal-qr-registro').classList.remove('hidden'); }
        function closeModalQR() { document.getElementById('modal-qr-registro').classList.add('hidden'); }
    </script>
</body>
</html>
