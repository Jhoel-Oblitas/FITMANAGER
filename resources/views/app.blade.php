<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'FitManager' }} - Next-Gen Fitness Management</title>
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Tailwind CSS CDN con configuración personalizada -->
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
                            950: '#2e1065',
                        }
                    },
                    boxShadow: {
                        'glow': '0 10px 25px -5px rgba(124, 58, 237, 0.25), 0 8px 10px -6px rgba(124, 58, 237, 0.2)',
                        'card': '0 4px 20px -2px rgba(15, 23, 42, 0.05), 0 2px 6px -1px rgba(15, 23, 42, 0.02)',
                        'floating': '0 20px 35px -10px rgba(124, 58, 237, 0.15)',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #faf8ff;
            background-image: 
                radial-gradient(at 0% 0%, rgba(139, 92, 246, 0.07) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(217, 70, 239, 0.05) 0px, transparent 50%);
            background-attachment: fixed;
        }

        /* Scrollbar refinado */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: rgba(241, 245, 249, 0.5);
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(167, 139, 250, 0.4);
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(124, 58, 237, 0.6);
        }

        /* Glassmorphism utility */
        .glass-panel {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.6);
        }

        .glass-nav {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        /* Gradientes sutiles y animación */
        .gradient-purple-hero {
            background: linear-gradient(135deg, #7c3aed 0%, #6366f1 50%, #4f46e5 100%);
        }

        .gradient-accent {
            background: linear-gradient(135deg, #a855f7 0%, #ec4899 100%);
        }
    </style>
</head>
<body class="h-full flex overflow-hidden text-slate-800 antialiased selection:bg-brand-500 selection:text-white">
    
    <!-- Sidebar Navegación Lateral -->
    <aside class="w-72 bg-white/90 backdrop-blur-xl border-r border-slate-100 flex flex-col hidden lg:flex shrink-0 z-30 transition-all duration-300">
        <!-- Logo Branding Dinámico -->
        <div class="h-24 px-8 flex items-center justify-between border-b border-slate-100/80">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                @if(file_exists(public_path('img/branding/logo.png')))
                    <img src="{{ asset('img/branding/logo.png') }}" alt="Logo" class="w-11 h-11 object-contain rounded-2xl shadow-glow group-hover:scale-105 transition duration-300">
                @elseif(file_exists(public_path('img/branding/logo.svg')))
                    <img src="{{ asset('img/branding/logo.svg') }}" alt="Logo" class="w-11 h-11 object-contain rounded-2xl shadow-glow group-hover:scale-105 transition duration-300">
                @else
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-brand-700 via-brand-600 to-indigo-500 flex items-center justify-center text-white shadow-glow group-hover:scale-105 transition duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                @endif
                <div>
                    <div class="text-xl font-extrabold tracking-tight bg-gradient-to-r from-brand-700 to-indigo-600 bg-clip-text text-transparent">
                        FitManager
                    </div>
                    <span class="text-[10px] tracking-widest uppercase font-bold text-slate-400 block -mt-1">Pro Studio</span>
                </div>
            </a>
        </div>

        <!-- Links del Menú -->
        <div class="px-5 py-6 space-y-1.5 flex-1 overflow-y-auto">
            @if(auth()->check())
                @php 
                    $rol = strtoupper(auth()->user()->rol->nombre_rol ?? ''); 
                    $currentRoute = request()->route()->getName();
                    $userAvatar = null;
                    if(file_exists(public_path('img/usuarios/' . auth()->id() . '.jpg'))) {
                        $userAvatar = asset('img/usuarios/' . auth()->id() . '.jpg');
                    } elseif(file_exists(public_path('img/usuarios/' . auth()->id() . '.png'))) {
                        $userAvatar = asset('img/usuarios/' . auth()->id() . '.png');
                    } elseif(file_exists(public_path('img/usuarios/avatar.jpg'))) {
                        $userAvatar = asset('img/usuarios/avatar.jpg');
                    }
                @endphp
                
                <div class="px-3 pb-2 text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                    Menú Principal
                </div>

                @if($rol === 'CLIENTE')
                    <a href="{{ route('cliente.dashboard') }}" 
                       class="flex items-center gap-3.5 px-4 py-3 rounded-2xl font-semibold text-sm transition-all duration-200 {{ $currentRoute === 'cliente.dashboard' ? 'bg-brand-600 text-white shadow-glow' : 'text-slate-600 hover:bg-brand-50 hover:text-brand-700' }}">
                        <div class="w-8 h-8 rounded-xl flex items-center justify-center {{ $currentRoute === 'cliente.dashboard' ? 'bg-white/20 text-white' : 'bg-brand-100 text-brand-600' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                        </div>
                        <span>Pase QR & Acceso</span>
                    </a>
                @endif
                
                @if(in_array($rol, ['RECEPCION', 'RECEPCIONISTA', 'ADMIN', 'ADMINISTRADOR']))
                    <a href="{{ route('recepcion.dashboard') }}" 
                       class="flex items-center gap-3.5 px-4 py-3 rounded-2xl font-semibold text-sm transition-all duration-200 {{ $currentRoute === 'recepcion.dashboard' ? 'bg-brand-600 text-white shadow-glow' : 'text-slate-600 hover:bg-brand-50 hover:text-brand-700' }}">
                        <div class="w-8 h-8 rounded-xl flex items-center justify-center {{ $currentRoute === 'recepcion.dashboard' ? 'bg-white/20 text-white' : 'bg-brand-100 text-brand-600' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                        </div>
                        <span>Kiosko & Recepción</span>
                    </a>

                    <a href="{{ route('asistencias.index') }}" 
                       class="flex items-center gap-3.5 px-4 py-3 rounded-2xl font-semibold text-sm transition-all duration-200 {{ str_starts_with($currentRoute ?? '', 'asistencias') ? 'bg-brand-600 text-white shadow-glow' : 'text-slate-600 hover:bg-brand-50 hover:text-brand-700' }}">
                        <div class="w-8 h-8 rounded-xl flex items-center justify-center {{ str_starts_with($currentRoute ?? '', 'asistencias') ? 'bg-white/20 text-white' : 'bg-brand-100 text-brand-600' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span>Control de Aforo</span>
                    </a>

                    <a href="{{ route('membresias.index') }}" 
                       class="flex items-center gap-3.5 px-4 py-3 rounded-2xl font-semibold text-sm transition-all duration-200 {{ str_starts_with($currentRoute ?? '', 'membresias') ? 'bg-brand-600 text-white shadow-glow' : 'text-slate-600 hover:bg-brand-50 hover:text-brand-700' }}">
                        <div class="w-8 h-8 rounded-xl flex items-center justify-center {{ str_starts_with($currentRoute ?? '', 'membresias') ? 'bg-white/20 text-white' : 'bg-brand-100 text-brand-600' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                        </div>
                        <span>Membresías</span>
                    </a>

                    <a href="{{ route('casilleros.index') }}" 
                       class="flex items-center gap-3.5 px-4 py-3 rounded-2xl font-semibold text-sm transition-all duration-200 {{ str_starts_with($currentRoute ?? '', 'casilleros') ? 'bg-brand-600 text-white shadow-glow' : 'text-slate-600 hover:bg-brand-50 hover:text-brand-700' }}">
                        <div class="w-8 h-8 rounded-xl flex items-center justify-center {{ str_starts_with($currentRoute ?? '', 'casilleros') ? 'bg-white/20 text-white' : 'bg-brand-100 text-brand-600' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <span>Casilleros Inteligentes</span>
                    </a>

                    <a href="{{ route('pagos.index') }}" 
                       class="flex items-center gap-3.5 px-4 py-3 rounded-2xl font-semibold text-sm transition-all duration-200 {{ str_starts_with($currentRoute ?? '', 'pagos') ? 'bg-brand-600 text-white shadow-glow' : 'text-slate-600 hover:bg-brand-50 hover:text-brand-700' }}">
                        <div class="w-8 h-8 rounded-xl flex items-center justify-center {{ str_starts_with($currentRoute ?? '', 'pagos') ? 'bg-white/20 text-white' : 'bg-brand-100 text-brand-600' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <span>Pagos & Finanzas</span>
                    </a>

                    <div class="pt-5 px-3 pb-2 text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                        Gestión & Equipamiento
                    </div>

                    <a href="{{ route('maquinas.index') }}" 
                       class="flex items-center gap-3.5 px-4 py-3 rounded-2xl font-semibold text-sm transition-all duration-200 {{ str_starts_with($currentRoute ?? '', 'maquinas') ? 'bg-brand-600 text-white shadow-glow' : 'text-slate-600 hover:bg-brand-50 hover:text-brand-700' }}">
                        <div class="w-8 h-8 rounded-xl flex items-center justify-center {{ str_starts_with($currentRoute ?? '', 'maquinas') ? 'bg-white/20 text-white' : 'bg-brand-100 text-brand-600' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <span>Máquinas & Biomecánica</span>
                    </a>

                    <a href="{{ route('planes.index') }}" 
                       class="flex items-center gap-3.5 px-4 py-3 rounded-2xl font-semibold text-sm transition-all duration-200 {{ str_starts_with($currentRoute ?? '', 'planes') ? 'bg-brand-600 text-white shadow-glow' : 'text-slate-600 hover:bg-brand-50 hover:text-brand-700' }}">
                        <div class="w-8 h-8 rounded-xl flex items-center justify-center {{ str_starts_with($currentRoute ?? '', 'planes') ? 'bg-white/20 text-white' : 'bg-brand-100 text-brand-600' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                        </div>
                        <span>Planes & Tarifas</span>
                    </a>

                    <a href="{{ route('usuarios.index') }}" 
                       class="flex items-center gap-3.5 px-4 py-3 rounded-2xl font-semibold text-sm transition-all duration-200 {{ str_starts_with($currentRoute ?? '', 'usuarios') ? 'bg-brand-600 text-white shadow-glow' : 'text-slate-600 hover:bg-brand-50 hover:text-brand-700' }}">
                        <div class="w-8 h-8 rounded-xl flex items-center justify-center {{ str_starts_with($currentRoute ?? '', 'usuarios') ? 'bg-white/20 text-white' : 'bg-brand-100 text-brand-600' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                        <span>Atletas & Personal</span>
                    </a>
                @endif


                <div class="pt-5 px-3 pb-2 text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                    Entrenamiento & Rendimiento
                </div>

                @if(in_array($rol, ['RECEPCION', 'RECEPCIONISTA', 'ADMIN', 'ADMINISTRADOR']))
                    <a href="{{ route('evaluaciones.index') }}" 
                       class="flex items-center gap-3.5 px-4 py-3 rounded-2xl font-semibold text-sm transition-all duration-200 {{ str_starts_with($currentRoute ?? '', 'evaluaciones') ? 'bg-brand-600 text-white shadow-glow' : 'text-slate-600 hover:bg-brand-50 hover:text-brand-700' }}">
                        <div class="w-8 h-8 rounded-xl flex items-center justify-center {{ str_starts_with($currentRoute ?? '', 'evaluaciones') ? 'bg-white/20 text-white' : 'bg-brand-100 text-brand-600' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <span>Biometría & Evaluaciones</span>
                    </a>
                @endif

                <a href="{{ route('rutinas.index') }}" 
                   class="flex items-center gap-3.5 px-4 py-3 rounded-2xl font-semibold text-sm transition-all duration-200 {{ str_starts_with($currentRoute ?? '', 'rutinas') ? 'bg-brand-600 text-white shadow-glow' : 'text-slate-600 hover:bg-brand-50 hover:text-brand-700' }}">
                    <div class="w-8 h-8 rounded-xl flex items-center justify-center {{ str_starts_with($currentRoute ?? '', 'rutinas') ? 'bg-white/20 text-white' : 'bg-brand-100 text-brand-600' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <span>Rutinas & Motor IA</span>
                </a>
            @endif
        </div>

        <!-- Banner Upgrade / Quick tip estilo App Moderno -->
        <div class="px-5 pb-4">
            <div class="p-4 rounded-3xl bg-gradient-to-br from-brand-500/10 via-indigo-500/10 to-purple-500/5 border border-brand-200/50 relative overflow-hidden">
                <div class="absolute -right-4 -bottom-4 w-16 h-16 bg-brand-400/20 rounded-full blur-xl"></div>
                <div class="flex items-center gap-2 text-xs font-bold text-brand-700">
                    <span class="w-2 h-2 rounded-full bg-brand-500 animate-ping"></span>
                    FitCloud Sync
                </div>
                <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">Control en tiempo real conectado al gimnasio.</p>
            </div>
        </div>

        <!-- Perfil Usuario & Botón Salir -->
        <div class="p-4 border-t border-slate-100 bg-slate-50/70">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    @if($userAvatar)
                        <img src="{{ $userAvatar }}" alt="Avatar" class="w-10 h-10 rounded-2xl object-cover ring-2 ring-brand-200 shadow-sm">
                    @else
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-brand-600 to-indigo-500 text-white flex items-center justify-center font-bold text-sm shadow-sm ring-2 ring-brand-200">
                            {{ strtoupper(substr(auth()->user()->nombre ?? 'U', 0, 1)) }}
                        </div>
                    @endif
                    <div class="overflow-hidden">
                        <p class="text-xs font-bold text-slate-900 truncate max-w-[110px]">{{ auth()->user()->nombre ?? 'Usuario' }}</p>
                        <span class="inline-block text-[9px] uppercase font-extrabold tracking-wider px-2 py-0.5 rounded-full bg-brand-100 text-brand-700">
                            {{ auth()->user()->rol->nombre_rol ?? 'Usuario' }}
                        </span>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" title="Cerrar Sesión" class="w-9 h-9 flex items-center justify-center text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Área Principal de la Aplicación -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        
        <!-- Navbar Superior Moderno Glassmorphism -->
        <header class="h-20 glass-nav border-b border-slate-100/90 px-6 lg:px-10 flex items-center justify-between z-20 shrink-0">
            <!-- Mobile Menu Toggle & Brand -->
            <div class="flex items-center gap-4">
                <button onclick="document.getElementById('mobile-drawer').classList.toggle('-translate-x-full')" class="lg:hidden p-2 rounded-xl text-slate-500 hover:bg-slate-100 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                </button>
                <form action="{{ route('usuarios.index') }}" method="GET" class="hidden sm:flex items-center gap-3">
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </span>
                        <input type="text" name="buscar" placeholder="Buscar atletas, personal o CI..." class="w-72 lg:w-96 pl-10 pr-4 py-2 text-xs rounded-2xl bg-slate-100/80 border border-slate-200/60 focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-500 focus:bg-white transition duration-200" />
                    </div>
                </form>
            </div>

            <!-- Acciones Top Right (Notificaciones, Status, Perfil) -->
            <div class="flex items-center gap-3 sm:gap-4">
                <!-- Indicador de Status Sistema -->
                <div class="hidden md:flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-50 border border-emerald-200/60 text-emerald-700 text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Sistema Activo
                </div>

                <!-- Notificaciones -->
                <div class="relative">
                    <button id="notif-btn" onclick="document.getElementById('notif-dropdown').classList.toggle('hidden')" class="relative w-10 h-10 rounded-2xl bg-white border border-slate-200/80 hover:bg-brand-50 text-slate-600 hover:text-brand-600 flex items-center justify-center transition shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        <span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-brand-600"></span>
                    </button>

                    <div id="notif-dropdown" class="hidden absolute right-0 mt-2 w-72 bg-white rounded-2xl shadow-floating border border-slate-100 p-3 z-50">
                        <div class="px-2 py-1.5 border-b border-slate-100 mb-2 flex justify-between items-center">
                            <span class="text-xs font-bold text-slate-900">Notificaciones</span>
                            <span class="text-[10px] font-bold text-brand-600">Sistema</span>
                        </div>
                        <div class="space-y-2 text-xs">
                            <div class="p-2 rounded-xl bg-slate-50 border border-slate-100">
                                <p class="font-bold text-slate-800">Sincronización en Directo</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">Control de torniquetes y pases QR activo.</p>
                            </div>
                            <div class="p-2 rounded-xl bg-emerald-50/70 border border-emerald-100">
                                <p class="font-bold text-emerald-800">Caja Operativa</p>
                                <p class="text-[11px] text-emerald-600 mt-0.5">Módulo de cobros y pagos listo.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Menú Desplegable de Usuario -->
                <div class="relative" x-data="{ open: false }">
                    <button id="user-menu-btn" onclick="document.getElementById('user-dropdown').classList.toggle('hidden')" class="flex items-center gap-3 p-1.5 pr-3 rounded-2xl hover:bg-slate-100/70 transition border border-transparent hover:border-slate-200/60">
                        @if($userAvatar)
                            <img src="{{ $userAvatar }}" alt="Avatar" class="w-9 h-9 rounded-xl object-cover ring-1 ring-slate-200 shadow-sm">
                        @else
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-brand-600 to-indigo-600 text-white flex items-center justify-center font-bold text-xs shadow-sm">
                                {{ strtoupper(substr(auth()->user()->nombre ?? 'U', 0, 1)) }}
                            </div>
                        @endif
                        <div class="text-left hidden sm:block">
                            <span class="block text-xs font-bold text-slate-800 leading-tight">{{ auth()->user()->nombre ?? 'Usuario' }}</span>
                            <span class="block text-[10px] text-slate-400 font-medium">{{ auth()->user()->email ?? '' }}</span>
                        </div>
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>

                    <!-- Dropdown Content -->
                    <div id="user-dropdown" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-floating border border-slate-100 p-2 z-50">
                        <div class="px-3 py-2 border-b border-slate-100 mb-1">
                            <p class="text-xs font-bold text-slate-800">{{ auth()->user()->nombre }} {{ auth()->user()->apellido }}</p>
                            <p class="text-[11px] text-slate-400 truncate">{{ auth()->user()->email }}</p>
                        </div>
                        <a href="{{ route('home') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-600 hover:text-brand-600 hover:bg-brand-50 rounded-xl transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                            Panel de Control
                        </a>
                        <div class="my-1 border-t border-slate-100"></div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 rounded-xl transition text-left">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                Cerrar Sesión
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Mobile Drawer -->
        <div id="mobile-drawer" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 -translate-x-full transition-transform duration-300 lg:hidden">
            <div class="w-72 h-full bg-white flex flex-col p-6 shadow-2xl">
                <div class="flex items-center justify-between pb-6 border-b border-slate-100">
                    <span class="text-xl font-extrabold bg-gradient-to-r from-brand-700 to-indigo-600 bg-clip-text text-transparent">FitManager</span>
                    <button onclick="document.getElementById('mobile-drawer').classList.add('-translate-x-full')" class="text-slate-400 hover:text-slate-700 text-lg font-bold">✕</button>
                </div>
                <div class="py-6 space-y-2 flex-1 overflow-y-auto">
                    @if(auth()->check())
                        @if($rol === 'CLIENTE')
                            <a href="{{ route('cliente.dashboard') }}" class="block px-4 py-3 rounded-xl font-bold text-sm bg-brand-50 text-brand-700">📱 Pase QR & Acceso</a>
                        @endif
                        @if(in_array($rol, ['RECEPCION', 'RECEPCIONISTA', 'ADMIN', 'ADMINISTRADOR']))
                            <a href="{{ route('recepcion.dashboard') }}" class="block px-4 py-3 rounded-xl font-bold text-sm text-slate-700 hover:bg-brand-50">📱 Kiosko QR</a>
                            <a href="{{ route('asistencias.index') }}" class="block px-4 py-3 rounded-xl font-bold text-sm text-slate-700 hover:bg-brand-50">⏱️ Control de Aforo</a>
                            <a href="{{ route('membresias.index') }}" class="block px-4 py-3 rounded-xl font-bold text-sm text-slate-700 hover:bg-brand-50">💳 Membresías</a>
                            <a href="{{ route('casilleros.index') }}" class="block px-4 py-3 rounded-xl font-bold text-sm text-slate-700 hover:bg-brand-50">🔐 Casilleros</a>
                            <a href="{{ route('pagos.index') }}" class="block px-4 py-3 rounded-xl font-bold text-sm text-slate-700 hover:bg-brand-50">💰 Pagos</a>
                            <a href="{{ route('maquinas.index') }}" class="block px-4 py-3 rounded-xl font-bold text-sm text-slate-700 hover:bg-brand-50">⚙️ Máquinas</a>
                            <a href="{{ route('planes.index') }}" class="block px-4 py-3 rounded-xl font-bold text-sm text-slate-700 hover:bg-brand-50">💎 Planes</a>
                            <a href="{{ route('usuarios.index') }}" class="block px-4 py-3 rounded-xl font-bold text-sm text-slate-700 hover:bg-brand-50">👥 Usuarios</a>
                            <a href="{{ route('evaluaciones.index') }}" class="block px-4 py-3 rounded-xl font-bold text-sm text-slate-700 hover:bg-brand-50">🧬 Biometría & Evaluaciones</a>
                        @endif

                        <a href="{{ route('rutinas.index') }}" class="block px-4 py-3 rounded-xl font-bold text-sm text-slate-700 hover:bg-brand-50">🏋️ Rutinas & IA</a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Scrollable Main View Content -->
        <main class="flex-1 overflow-y-auto p-6 md:p-10 lg:px-12 relative">
            <div class="max-w-7xl mx-auto pb-12">
                @yield('content')
            </div>
        </main>
    </div>
    
    <script>
        // Cerrar dropdown al hacer click afuera
        window.addEventListener('click', function(e) {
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
