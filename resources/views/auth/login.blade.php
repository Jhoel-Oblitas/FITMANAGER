<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - FitManager Pro</title>
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f5f3ff',
                            100: '#ede9fe',
                            200: '#ddd6fe',
                            300: '#c4b5fd',
                            400: '#a78bfa',
                            500: '#8b5cf6',
                            600: '#7c3aed',
                            700: '#6d28d9',
                            800: '#5b21b6',
                            900: '#4c1d95',
                        }
                    },
                    boxShadow: {
                        'glow': '0 10px 30px -5px rgba(124, 58, 237, 0.35)',
                        'floating': '0 25px 50px -12px rgba(124, 58, 237, 0.18)',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #1e1145 0%, #2e1065 40%, #4c1d95 80%, #6d28d9 100%);
            min-height: 100vh;
        }
        
        .bg-pattern {
            background-image: 
                radial-gradient(circle at 20% 20%, rgba(139, 92, 246, 0.25) 0%, transparent 40%),
                radial-gradient(circle at 80% 80%, rgba(217, 70, 239, 0.2) 0%, transparent 40%);
        }
    </style>
</head>
@php
    $bgLogin = null;
    if(file_exists(public_path('img/branding/login_hero.jpg'))) {
        $bgLogin = asset('img/branding/login_hero.jpg');
    } elseif(file_exists(public_path('img/branding/gym_bg.jpg'))) {
        $bgLogin = asset('img/branding/gym_bg.jpg');
    }
    
    $logoLogin = null;
    if(file_exists(public_path('img/branding/logo.png'))) {
        $logoLogin = asset('img/branding/logo.png');
    } elseif(file_exists(public_path('img/branding/logo.svg'))) {
        $logoLogin = asset('img/branding/logo.svg');
    }
@endphp
<body class="h-full flex items-center justify-center p-4 bg-pattern relative selection:bg-brand-500 selection:text-white"
      @if($bgLogin) style="background: linear-gradient(rgba(15, 7, 36, 0.85), rgba(46, 16, 101, 0.9)), url('{{ $bgLogin }}') center/cover no-repeat fixed;" @endif>
    
    <!-- Elementos decorativos circulares de fondo -->
    <div class="absolute top-12 left-12 w-64 h-64 bg-purple-500/20 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-12 right-12 w-80 h-80 bg-fuchsia-500/20 rounded-full blur-3xl pointer-events-none"></div>
    
    <div class="w-full max-w-md relative z-10 py-6">
        <!-- Logo Branding Top -->
        <div class="text-center mb-6">
            @if($logoLogin)
                <img src="{{ $logoLogin }}" alt="Logo" class="w-16 h-16 mx-auto object-contain rounded-3xl shadow-floating mb-4">
            @else
                <div class="w-16 h-16 mx-auto rounded-3xl bg-white/10 backdrop-blur-xl border border-white/20 flex items-center justify-center text-white text-2xl shadow-floating mb-4">
                    ⚡
                </div>
            @endif
            <h1 class="text-3xl font-extrabold text-white tracking-tight">
                FitManager <span class="text-brand-300">Pro</span>
            </h1>
            <p class="text-brand-200 text-xs mt-1.5 font-medium">Plataforma Inteligente de Fitness & Entrenamiento</p>
        </div>

        <!-- Tarjeta Principal Glassmorphic Blanco -->
        <div class="bg-white/95 backdrop-blur-2xl p-8 md:p-10 rounded-3xl shadow-floating border border-white/60 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-brand-600 via-indigo-600 to-fuchsia-500"></div>

            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Iniciar Sesión</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Ingresa a tu cuenta para continuar</p>
                </div>
                <button type="button" onclick="openModalQR()" title="Escanear QR con tu teléfono para registrarte"
                        class="p-2.5 rounded-2xl bg-brand-50 hover:bg-brand-100 text-brand-700 transition border border-brand-100/60 flex items-center gap-1.5 text-xs font-bold">
                    <span>📱</span> QR
                </button>
            </div>

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-3.5 rounded-2xl mb-5 text-xs font-semibold flex items-center gap-2">
                    <span class="w-5 h-5 rounded-lg bg-emerald-500 text-white flex items-center justify-center font-bold text-[10px]">✓</span>
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-700 p-3.5 rounded-2xl mb-6 text-xs font-semibold flex items-center gap-2">
                    <span class="w-5 h-5 rounded-lg bg-rose-500 text-white flex items-center justify-center font-bold text-[10px]">!</span>
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf
                
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Correo Electrónico</label>
                    <div class="relative">
                        <input type="email" id="input-email" name="email" value="{{ old('email', 'admin@fitmanager.com') }}" required 
                               class="w-full pl-4 pr-4 py-3 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-500 transition text-sm bg-slate-50/70 font-medium text-slate-900 placeholder-slate-400">
                    </div>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-1.5">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600">Contraseña</label>
                    </div>
                    <div class="relative">
                        <input type="password" id="input-password" name="password" value="admin123" required 
                               class="w-full pl-4 pr-4 py-3 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-500 transition text-sm bg-slate-50/70 font-medium text-slate-900 placeholder-slate-400">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-brand-600 hover:bg-brand-500 text-white font-bold py-3.5 px-4 rounded-2xl transition-all duration-200 shadow-glow transform hover:-translate-y-0.5 text-xs tracking-wider uppercase">
                        Acceder al Sistema
                    </button>
                </div>
            </form>

            <!-- Sección de Registro Nuevo Usuario / QR -->
            <div class="mt-6 pt-5 border-t border-slate-100 flex flex-col gap-2.5">
                <a href="{{ route('registro') }}" 
                   class="w-full py-3 px-4 rounded-2xl bg-gradient-to-r from-brand-50 to-indigo-50 hover:from-brand-100 hover:to-indigo-100 text-brand-700 font-bold text-xs tracking-wide transition border border-brand-200/60 text-center flex items-center justify-center gap-2">
                    <span>✨</span> ¿Nuevo atleta? Regístrate aquí
                </a>

                <button type="button" onclick="openModalQR()" 
                        class="w-full py-2.5 px-4 rounded-2xl bg-slate-50 hover:bg-slate-100 text-slate-600 font-semibold text-xs transition border border-slate-200 text-center flex items-center justify-center gap-2">
                    <span>📷</span> Registrarse Escaneando Código QR con el Móvil
                </button>
            </div>

            <!-- Acceso Rápido para Pruebas (Quick Test Pills) -->
            <div class="mt-6 pt-5 border-t border-slate-100">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2.5 text-center">
                    Cuentas Rápidas de Prueba (1-Click)
                </span>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" onclick="setCredentials('admin@fitmanager.com', 'admin123')" 
                            class="px-3 py-2 rounded-xl bg-slate-50 hover:bg-brand-50 hover:text-brand-700 text-slate-600 text-xs font-semibold transition border border-slate-100 flex items-center justify-center gap-1.5">
                        👑 Admin
                    </button>
                    <button type="button" onclick="setCredentials('recepcion@fitmanager.com', 'recepcion123')" 
                            class="px-3 py-2 rounded-xl bg-slate-50 hover:bg-brand-50 hover:text-brand-700 text-slate-600 text-xs font-semibold transition border border-slate-100 flex items-center justify-center gap-1.5">
                        📋 Recepción
                    </button>
                    <button type="button" onclick="setCredentials('entrenador@fitmanager.com', 'entrenador123')" 
                            class="px-3 py-2 rounded-xl bg-slate-50 hover:bg-brand-50 hover:text-brand-700 text-slate-600 text-xs font-semibold transition border border-slate-100 flex items-center justify-center gap-1.5">
                        🏋️ Entrenador
                    </button>
                    <button type="button" onclick="setCredentials('cliente@fitmanager.com', 'cliente123')" 
                            class="px-3 py-2 rounded-xl bg-slate-50 hover:bg-brand-50 hover:text-brand-700 text-slate-600 text-xs font-semibold transition border border-slate-100 flex items-center justify-center gap-1.5">
                        👤 Atleta / Cliente
                    </button>
                </div>
            </div>
        </div>

        <p class="text-center text-xs text-brand-200/70 mt-6">
            © {{ date('Y') }} FitManager Studio. Todos los derechos reservados.
        </p>
    </div>

    <!-- Modal Emergente QR de Registro Express -->
    <div id="modal-qr-registro" class="fixed inset-0 z-50 bg-slate-900/70 backdrop-blur-sm hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl p-8 max-w-sm w-full text-center shadow-floating border border-slate-100 relative">
            <button onclick="closeModalQR()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 text-xl font-bold p-1">
                ✕
            </button>
            <div class="w-12 h-12 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center text-2xl mx-auto mb-3">
                📱
            </div>
            <h3 class="text-lg font-extrabold text-slate-900">Registro Rápido con QR</h3>
            <p class="text-xs text-slate-400 mt-1 mb-5">
                Apunta con la cámara de tu celular a este código para abrir el formulario de membresía al instante.
            </p>
            
            <div class="bg-gradient-to-tr from-brand-600 to-indigo-600 p-2 rounded-3xl inline-block shadow-glow mb-4">
                <div class="bg-white p-3 rounded-2xl">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data={{ urlencode(url('/registro-qr')) }}" 
                         alt="QR de Registro Express" 
                         class="w-48 h-48 mx-auto rounded-lg">
                </div>
            </div>

            <p class="text-[11px] font-mono text-brand-600 font-bold bg-brand-50 py-1.5 px-3 rounded-xl border border-brand-100/60 truncate">
                {{ url('/registro-qr') }}
            </p>
            
            <div class="mt-5">
                <a href="{{ route('registro') }}" class="text-xs font-bold text-slate-500 hover:text-brand-600 hover:underline">
                    O abre el formulario directamente en esta pantalla →
                </a>
            </div>
        </div>
    </div>

    <script>
        function setCredentials(email, pwd) {
            document.getElementById('input-email').value = email;
            document.getElementById('input-password').value = pwd;
        }

        function openModalQR() {
            document.getElementById('modal-qr-registro').classList.remove('hidden');
        }

        function closeModalQR() {
            document.getElementById('modal-qr-registro').classList.add('hidden');
        }
    </script>
</body>
</html>
