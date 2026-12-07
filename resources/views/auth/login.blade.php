<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#420093">
    <title>Iniciar Sesión — FitManager Pro Studio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@500;600&family=Geist:wght@400;500;600;700&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@200..600,0..1&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script>
        tailwind.config = {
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
                        brand: {
                            50: '#F6EEFB',
                            100: '#EBDDFF',
                            200: '#D3BBFF',
                            500: '#7C3AED',
                            600: '#5B21B6',
                            700: '#4F18A5',
                            800: '#420093',
                            900: '#2E006B',
                        }
                    },
                    boxShadow: {
                        'glow': '0 12px 28px -6px rgba(91, 33, 182, 0.42)',
                        'floating': '0 24px 50px -12px rgba(29, 26, 35, 0.35)',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Geist', sans-serif; }
        .material-symbols-outlined { display: inline-flex; align-items: center; justify-content: center; line-height: 1; vertical-align: middle; }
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
    $bgLogin = file_exists(public_path('img/branding/studio_hero.jpg'))
        ? asset('img/branding/studio_hero.jpg')
        : (file_exists(public_path('img/branding/login_hero.jpg')) ? asset('img/branding/login_hero.jpg') : null);
    $logoLogin = file_exists(public_path('img/branding/logo.png')) ? asset('img/branding/logo.png') : null;
    $coachPortrait = file_exists(public_path('img/branding/coach_studio.jpg')) ? asset('img/branding/coach_studio.jpg') : null;
@endphp
<body class="min-h-screen bg-[#1B0D33] text-[#1D1A23] relative overflow-x-hidden flex items-center justify-center p-4 sm:p-6">
    @if($bgLogin)
        <img src="{{ $bgLogin }}" alt="FitManager Pro Studio" class="fixed inset-0 w-full h-full object-cover opacity-35 hero-drift pointer-events-none">
    @endif
    <div class="fixed inset-0 bg-gradient-to-br from-[#2B0063]/92 via-[#420093]/85 to-[#15082B]/94 pointer-events-none"></div>

    <div class="relative z-10 w-full max-w-5xl grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center py-4">
        <!-- Columna Editorial Desktop (oculta en móvil para carga instantánea) -->
        <div class="hidden lg:flex lg:col-span-6 flex-col gap-6 text-white pr-4 fade-up">
            <div class="inline-flex items-center gap-2 self-start px-3 py-1.5 rounded-full bg-white/10 border border-white/20 text-xs font-semibold">
                <span class="w-2 h-2 rounded-full bg-accent"></span>
                Precision Athletic Terminal • FitCloud Sync
            </div>

            <div class="space-y-3">
                <h1 class="font-headline text-5xl font-bold tracking-tight leading-[1.08]">
                    Tu Gimnasio Inteligente en la Palma de tu Mano
                </h1>
                <p class="text-sm text-white/80 leading-relaxed max-w-md">
                    Marca tu entrada desde el teléfono, muestra tu pase QR dinámico, gestiona tu membresía y sigue tu rutina en tiempo real.
                </p>
            </div>

            @if($coachPortrait)
                <div class="grid grid-cols-2 gap-4 pt-2">
                    <div class="relative h-56 rounded-2xl overflow-hidden border border-white/20 group">
                        <img src="{{ $coachPortrait }}" alt="Entrenamiento FitManager" class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-x-0 bottom-0 p-3 bg-gradient-to-t from-[#2B0063]/95 to-transparent">
                            <p class="text-xs font-bold">Acceso QR Express</p>
                            <p class="font-mono text-[10px] text-white/75">Check-in en 2 segundos</p>
                        </div>
                    </div>
                    @if(file_exists(public_path('img/branding/athlete_training.jpg')))
                        <div class="relative h-56 rounded-2xl overflow-hidden border border-white/20 group">
                            <img src="{{ asset('img/branding/athlete_training.jpg') }}" alt="Atleta FitManager" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <div class="absolute inset-x-0 bottom-0 p-3 bg-gradient-to-t from-[#2B0063]/95 to-transparent">
                                <p class="text-xs font-bold">Rutinas en Vivo</p>
                                <p class="font-mono text-[10px] text-white/75">Temporizador &amp; cargas</p>
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <!-- Tarjeta de Login Móvil-First -->
        <div class="lg:col-span-6 w-full max-w-md mx-auto fade-up" style="animation-delay: 80ms;">
            <!-- Header Marca Móvil -->
            <div class="text-center lg:hidden mb-5">
                @if($logoLogin)
                    <img src="{{ $logoLogin }}" alt="FitManager Logo" class="w-14 h-14 mx-auto rounded-2xl bg-white/95 p-2 shadow-floating mb-3 object-contain">
                @endif
                <h1 class="font-headline text-3xl font-bold text-white tracking-tight">FitManager <span class="text-accent">Pro</span></h1>
                <p class="text-xs text-white/75 mt-1">Tu pase QR y entrenamiento desde el móvil</p>
            </div>

            <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-floating border border-white/70 relative overflow-hidden">
                <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-[#420093] via-[#5B21B6] to-[#F59E0B]"></div>

                <div class="flex items-center justify-between gap-3 mb-6">
                    <div class="flex items-center gap-3">
                        @if($logoLogin)
                            <img src="{{ $logoLogin }}" alt="Logo" class="hidden lg:block w-10 h-10 rounded-xl bg-[#F6EEFB] p-1.5 object-contain border border-[#E4DCEB]">
                        @endif
                        <div>
                            <h2 class="font-headline text-2xl font-bold text-[#1D1A23] leading-tight">Iniciar Sesión</h2>
                            <p class="text-xs text-[#4A4453] mt-0.5">Accede a tu portal de atleta o recepción</p>
                        </div>
                    </div>
                    <button type="button" onclick="openModalQR()"
                            class="fm-btn px-3 py-2 rounded-xl bg-[#FFEEDE] text-[#472A00] border border-[#FFDDB8] text-xs font-bold inline-flex items-center gap-1.5 shrink-0">
                        <span class="material-symbols-outlined text-[18px]">qr_code_2</span>
                        <span>QR</span>
                    </button>
                </div>

                @if(session('success'))
                    <div class="bg-[#C8EAD7] border border-[#0D6E4F]/30 text-[#003826] p-3.5 rounded-xl mb-5 text-xs font-semibold flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[18px] text-[#0D6E4F]">check_circle</span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-[#FFDAD6] border border-[#BA1A1A]/30 text-[#410002] p-3.5 rounded-xl mb-5 text-xs font-semibold flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[18px] text-[#BA1A1A]">error</span>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="bg-[#FFDAD6] border border-[#BA1A1A]/30 text-[#410002] p-3.5 rounded-xl mb-5 text-xs font-semibold flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[18px] text-[#BA1A1A]">warning</span>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="input-email" class="block text-[11px] font-bold uppercase tracking-wider text-[#4A4453] mb-1.5">Correo Electrónico</label>
                        <input type="email" id="input-email" name="email" value="{{ old('email', 'cliente@fitmanager.com') }}" required autocomplete="email"
                               class="w-full px-4 py-3 rounded-xl border border-[#CCC3D6] bg-[#F8F6FC] focus:bg-white focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 text-base sm:text-sm font-medium text-[#1D1A23] transition">
                    </div>

                    <div>
                        <label for="input-password" class="block text-[11px] font-bold uppercase tracking-wider text-[#4A4453] mb-1.5">Contraseña</label>
                        <input type="password" id="input-password" name="password" value="cliente123" required autocomplete="current-password"
                               class="w-full px-4 py-3 rounded-xl border border-[#CCC3D6] bg-[#F8F6FC] focus:bg-white focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 text-base sm:text-sm font-medium text-[#1D1A23] transition">
                    </div>

                    <button type="submit" class="fm-btn w-full min-h-[48px] bg-[#5B21B6] hover:bg-[#420093] text-white font-bold py-3.5 px-4 rounded-xl shadow-glow text-sm flex items-center justify-center gap-2">
                        <span>Ingresar a FitManager</span>
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </button>
                </form>

                <!-- Registro Nuevo Atleta -->
                <div class="mt-5 pt-5 border-t border-[#E7E0EC] space-y-2.5">
                    <a href="{{ route('registro') }}"
                       class="fm-btn w-full min-h-[44px] py-3 px-4 rounded-xl bg-[#F6EEFB] hover:bg-[#EBDDFF] text-[#420093] font-bold text-xs border border-[#D3BBFF] flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">person_add</span>
                        <span>¿Nuevo atleta? Crear cuenta y activar membresía</span>
                    </a>
                </div>

                <!-- Accesos rápidos de prueba -->
                <div class="mt-5 pt-4 border-t border-[#E7E0EC]">
                    <span class="block font-mono text-[10px] font-semibold uppercase tracking-wider text-[#7B7485] mb-2.5 text-center">
                        Cuentas Rápidas de Prueba (1-Click)
                    </span>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" onclick="setCredentials('cliente@fitmanager.com', 'cliente123')"
                                class="px-3 py-2.5 rounded-xl bg-[#F6EEFB] hover:bg-[#EBDDFF] text-[#420093] text-xs font-bold transition border border-[#D3BBFF]/70 flex items-center justify-center gap-1.5 active:scale-95">
                            <span class="material-symbols-outlined text-[16px]">directions_run</span> Atleta / Móvil
                        </button>
                        <button type="button" onclick="setCredentials('admin@fitmanager.com', 'admin123')"
                                class="px-3 py-2.5 rounded-xl bg-[#F8F6FC] hover:bg-[#EDE5F2] text-[#1D1A23] text-xs font-semibold transition border border-[#E7E0EC] flex items-center justify-center gap-1.5 active:scale-95">
                            <span class="material-symbols-outlined text-[16px] text-[#5B21B6]">admin_panel_settings</span> Admin
                        </button>
                        <button type="button" onclick="setCredentials('recepcion@fitmanager.com', 'recepcion123')"
                                class="px-3 py-2.5 rounded-xl bg-[#F8F6FC] hover:bg-[#EDE5F2] text-[#1D1A23] text-xs font-semibold transition border border-[#E7E0EC] flex items-center justify-center gap-1.5 active:scale-95">
                            <span class="material-symbols-outlined text-[16px] text-[#5B21B6]">desk</span> Recepción
                        </button>
                        <button type="button" onclick="setCredentials('entrenador@fitmanager.com', 'entrenador123')"
                                class="px-3 py-2.5 rounded-xl bg-[#F8F6FC] hover:bg-[#EDE5F2] text-[#1D1A23] text-xs font-semibold transition border border-[#E7E0EC] flex items-center justify-center gap-1.5 active:scale-95">
                            <span class="material-symbols-outlined text-[16px] text-[#5B21B6]">fitness_center</span> Coach
                        </button>
                    </div>
                </div>
            </div>

            <p class="text-center text-xs text-white/60 mt-5">
                © {{ date('Y') }} FitManager Pro Studio • Supabase Cloud
            </p>
        </div>
    </div>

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
        function setCredentials(email, pwd) {
            document.getElementById('input-email').value = email;
            document.getElementById('input-password').value = pwd;
        }
        function openModalQR() { document.getElementById('modal-qr-registro').classList.remove('hidden'); }
        function closeModalQR() { document.getElementById('modal-qr-registro').classList.add('hidden'); }
    </script>
</body>
</html>
