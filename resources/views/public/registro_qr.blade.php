<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#420093">
    <title>Registro Express QR — FitManager Pro Studio</title>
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
    <script>tailwind.config = { darkMode: 'class' };</script>
    <style>
        body { font-family: 'Geist', sans-serif; }
        html.dark { color-scheme: dark; }
        html.dark body { background-color: #090910 !important; color: #F1F5F9 !important; }
        html.dark .bg-white { background-color: #131526 !important; }
        html.dark .bg-\[\#F8F6FC\],
        html.dark .bg-slate-50 { background-color: #191C32 !important; }
        html.dark .text-\[\#F8F6FC\] { color: #090910 !important; }
        html.dark .text-\[\#1D1A23\],
        html.dark .text-slate-900,
        html.dark .text-slate-800 { color: #F1F5F9 !important; }
        html.dark .text-slate-600,
        html.dark .text-slate-500 { color: #94A3B8 !important; }
        html.dark .border-slate-200,
        html.dark .border-slate-100 { border-color: #2B2547 !important; }
        html.dark input:not([type="checkbox"]):not([type="radio"]):not([type="submit"]):not([type="button"]),
        html.dark select {
            background-color: #191C32 !important;
            border-color: #362F57 !important;
            color: #F1F5F9 !important;
        }
        .font-headline { font-family: 'Outfit', sans-serif; }
        .font-mono { font-family: 'Geist Mono', monospace; }
        .material-symbols-outlined { display: inline-flex; align-items: center; justify-content: center; line-height: 1; }
    </style>
</head>
<body class="min-h-screen bg-[#F8F6FC] text-[#1D1A23] antialiased">
    <x-loader />
    @php
        $heroBg = file_exists(public_path('img/branding/studio_hero.jpg'))
            ? asset('img/branding/studio_hero.jpg')
            : asset('img/branding/login_hero.jpg');
    @endphp
    <button type="button" onclick="toggleFitManagerTheme()"
            aria-label="Cambiar tema claro/oscuro"
            aria-pressed="false"
            title="Cambiar a modo oscuro"
            class="fm-theme-toggle fixed top-4 right-4 z-30 w-10 h-10 rounded-xl bg-[#420093]/80 hover:bg-[#5B21B6] backdrop-blur-md border border-white/20 text-white flex items-center justify-center active:scale-95 transition shadow-lg">
        <span class="material-symbols-outlined text-[20px] fm-theme-icon">dark_mode</span>
    </button>

    <!-- Hero Superior Editorial Morado -->
    <section class="relative overflow-hidden bg-[#420093] text-white pt-6 pb-24 px-4">
        @if(file_exists(public_path('img/branding/studio_hero.jpg')) || file_exists(public_path('img/branding/login_hero.jpg')))
            <img src="{{ $heroBg }}" alt="FitManager Studio" class="absolute inset-0 w-full h-full object-cover opacity-30">
        @endif
        <div class="absolute inset-0 bg-gradient-to-br from-[#420093]/95 via-[#5B21B6]/85 to-[#2E006B]/95"></div>

        <div class="relative z-10 max-w-xl mx-auto text-center space-y-2.5">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 border border-white/25 text-xs font-semibold">
                <span class="w-2 h-2 rounded-full bg-[#F59E0B]"></span>
                Alta Express Móvil • Activación Inmediata
            </div>
            <h1 class="font-headline text-3xl sm:text-4xl font-bold tracking-tight">Únete a FitManager Pro</h1>
            <p class="text-xs sm:text-sm text-white/85 max-w-md mx-auto">
                Elige tu membresía, crea tu cuenta y obtén tu Pase QR de acceso al gimnasio en segundos.
            </p>
        </div>

        <svg class="absolute bottom-0 left-0 w-full h-10 text-[#F8F6FC] pointer-events-none" viewBox="0 0 1440 48" preserveAspectRatio="none">
            <path d="M0,12 Q720,48 1440,12 L1440,48 L0,48 Z" fill="currentColor"></path>
        </svg>
    </section>

    <main class="relative z-10 -mt-14 max-w-xl mx-auto px-4 pb-12">
        <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-xl border border-[#DDD4E8]">
            @if($errors->any())
                <div class="bg-[#FFDAD6] border border-[#BA1A1A]/30 text-[#410002] p-3.5 rounded-xl mb-5 text-xs font-semibold flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px] text-[#BA1A1A]">error</span>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('qr.registro.post') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Selector Visual de Plan con Imágenes Reales -->
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#4A4453] mb-2">1. Elige tu Plan de Membresía</label>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        @foreach($planes as $p)
                            @php
                                $nombreLower = strtolower($p->nombre_plan);
                                $planImg = asset('img/planes/vip.jpg');
                                if (str_contains($nombreLower, 'black') || str_contains($nombreLower, 'anual')) {
                                    $planImg = file_exists(public_path('img/planes/black.jpg')) ? asset('img/planes/black.jpg') : asset('img/planes/pro.jpg');
                                } elseif (str_contains($nombreLower, 'pro') || str_contains($nombreLower, 'trimestral')) {
                                    $planImg = asset('img/planes/pro.jpg');
                                }
                            @endphp
    <button type="button" onclick="toggleFitManagerTheme()"
            aria-label="Cambiar tema claro/oscuro"
            aria-pressed="false"
            title="Cambiar a modo oscuro"
            class="fm-theme-toggle fixed top-4 right-4 z-30 w-10 h-10 rounded-xl bg-[#420093]/80 hover:bg-[#5B21B6] backdrop-blur-md border border-white/20 text-white flex items-center justify-center active:scale-95 transition shadow-lg">
        <span class="material-symbols-outlined text-[20px] fm-theme-icon">dark_mode</span>
    </button>
                            <label class="cursor-pointer group relative rounded-xl overflow-hidden border-2 border-[#E4DCEB] has-[:checked]:border-[#5B21B6] has-[:checked]:ring-2 has-[:checked]:ring-[#5B21B6]/20 transition-all duration-200 hover:-translate-y-1 bg-white">
                                <input type="radio" name="id_plan" value="{{ $p->id_plan }}" {{ (string) $planSeleccionado === (string) $p->id_plan ? 'checked' : '' }} required class="sr-only peer">
                                <div class="h-20 relative overflow-hidden bg-[#420093]">
                                    <img src="{{ $planImg }}" alt="{{ $p->nombre_plan }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500 opacity-85">
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#1D1A23]/80 to-transparent"></div>
                                    <span class="absolute top-2 right-2 w-5 h-5 rounded-full bg-white/90 text-[#5B21B6] hidden peer-checked:flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[15px]">check</span>
                                    </span>
                                    <span class="absolute bottom-1.5 left-2 font-mono text-[10px] font-bold text-white bg-black/40 px-2 py-0.5 rounded-full">
                                        {{ $p->duracion_dias }} días
                                    </span>
                                </div>
                                <div class="p-3">
                                    <p class="font-headline font-bold text-sm text-[#1D1A23] leading-tight">{{ $p->nombre_plan }}</p>
                                    <p class="font-mono font-bold text-base text-[#5B21B6] mt-1">${{ number_format($p->precio, 2) }}</p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Datos Personales -->
                <div class="space-y-3.5 pt-2 border-t border-[#EDE5F2]">
                    <span class="block text-[11px] font-bold uppercase tracking-wider text-[#4A4453]">2. Tus Datos de Atleta</span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-[#4A4453] mb-1">Nombre *</label>
                            <input type="text" name="nombre" value="{{ old('nombre') }}" placeholder="Ej. Alex" required
                                   class="w-full px-4 py-3 rounded-xl border border-[#CCC3D6] bg-[#F8F6FC] focus:bg-white focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 text-base sm:text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#4A4453] mb-1">Apellido *</label>
                            <input type="text" name="apellido" value="{{ old('apellido') }}" placeholder="Ej. Morales" required
                                   class="w-full px-4 py-3 rounded-xl border border-[#CCC3D6] bg-[#F8F6FC] focus:bg-white focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 text-base sm:text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-[#4A4453] mb-1">Correo Electrónico *</label>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="alex@email.com" required
                                   class="w-full px-4 py-3 rounded-xl border border-[#CCC3D6] bg-[#F8F6FC] focus:bg-white focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 text-base sm:text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#4A4453] mb-1">Teléfono / WhatsApp</label>
                            <input type="tel" name="telefono" value="{{ old('telefono') }}" placeholder="+591 70000000"
                                   class="w-full px-4 py-3 rounded-xl border border-[#CCC3D6] bg-[#F8F6FC] focus:bg-white focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 text-base sm:text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-[#4A4453] mb-1">Documento / C.I.</label>
                            <input type="text" name="ci_nit" value="{{ old('ci_nit') }}" placeholder="Ej. 10928374"
                                   class="w-full px-4 py-3 rounded-xl border border-[#CCC3D6] bg-[#F8F6FC] focus:bg-white focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 text-base sm:text-sm font-mono">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#4A4453] mb-1">Contraseña *</label>
                            <input type="password" name="password" placeholder="Mínimo 4 caracteres" required
                                   class="w-full px-4 py-3 rounded-xl border border-[#CCC3D6] bg-[#F8F6FC] focus:bg-white focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 text-base sm:text-sm">
                        </div>
                    </div>
                </div>

                <!-- Método de Pago Inicial -->
                <div class="pt-2 border-t border-[#EDE5F2]">
                    <span class="block text-[11px] font-bold uppercase tracking-wider text-[#4A4453] mb-2">3. Método de Acreditación</span>
                    <div class="grid grid-cols-3 gap-2.5">
                        <label class="cursor-pointer border border-[#CCC3D6] rounded-xl p-3 text-center has-[:checked]:border-[#5B21B6] has-[:checked]:bg-[#F6EEFB] transition">
                            <input type="radio" name="metodo_pago" value="QR" checked class="sr-only">
                            <span class="material-symbols-outlined text-[22px] text-[#5B21B6] block mx-auto">qr_code_2</span>
                            <span class="text-xs font-bold text-[#1D1A23] mt-1 block">Pago QR</span>
                        </label>
                        <label class="cursor-pointer border border-[#CCC3D6] rounded-xl p-3 text-center has-[:checked]:border-[#5B21B6] has-[:checked]:bg-[#F6EEFB] transition">
                            <input type="radio" name="metodo_pago" value="Transferencia" class="sr-only">
                            <span class="material-symbols-outlined text-[22px] text-[#5B21B6] block mx-auto">account_balance</span>
                            <span class="text-xs font-bold text-[#1D1A23] mt-1 block">Transf.</span>
                        </label>
                        <label class="cursor-pointer border border-[#CCC3D6] rounded-xl p-3 text-center has-[:checked]:border-[#5B21B6] has-[:checked]:bg-[#F6EEFB] transition">
                            <input type="radio" name="metodo_pago" value="Efectivo" class="sr-only">
                            <span class="material-symbols-outlined text-[22px] text-[#0D6E4F] block mx-auto">payments</span>
                            <span class="text-xs font-bold text-[#1D1A23] mt-1 block">En Caja</span>
                        </label>
                    </div>
                </div>

                <button type="submit" class="w-full min-h-[50px] bg-[#5B21B6] hover:bg-[#420093] active:scale-[0.98] text-white font-bold py-3.5 px-4 rounded-xl shadow-lg shadow-[#5B21B6]/30 transition text-sm flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[20px]">verified</span>
                    <span>Activar Mi Membresía y Pase QR</span>
                </button>
            </form>

            <div class="mt-5 text-center">
                <a href="{{ route('login') }}" class="text-xs font-bold text-[#5B21B6] hover:underline">
                    ¿Ya tienes cuenta? Inicia sesión aquí
                </a>
            </div>
        </div>
    </main>
</body>
</html>
