<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auto-Registro Express - FitManager</title>
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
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
    </style>
</head>
<body class="h-full flex items-center justify-center p-4 selection:bg-brand-500 selection:text-white">
    
    <!-- Esferas de luz -->
    <div class="fixed top-10 left-10 w-72 h-72 bg-purple-500/20 rounded-full blur-3xl pointer-events-none"></div>
    <div class="fixed bottom-10 right-10 w-80 h-80 bg-fuchsia-500/20 rounded-full blur-3xl pointer-events-none"></div>

    <div class="w-full max-w-lg relative z-10 py-6">
        
        <!-- Header -->
        <div class="text-center mb-6">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-brand-200 text-xs font-semibold mb-3">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                Registro Express por QR
            </div>
            <h1 class="text-3xl font-extrabold text-white tracking-tight">
                Únete a FitManager
            </h1>
            <p class="text-brand-200 text-xs mt-1">Completa estos datos rápidos para activar tu pase de gimnasio hoy mismo.</p>
        </div>

        <!-- Tarjeta del Formulario -->
        <div class="bg-white/95 backdrop-blur-2xl p-7 md:p-9 rounded-3xl shadow-floating border border-white/60 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-brand-600 via-indigo-600 to-fuchsia-500"></div>

            @if($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-700 p-3.5 rounded-2xl mb-5 text-xs font-semibold">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('qr.registro.post') }}" method="POST" class="space-y-4">
                @csrf
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">Nombre</label>
                        <input type="text" name="nombre" value="{{ old('nombre') }}" placeholder="Ej. Alex" required 
                               class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-500 transition text-sm bg-slate-50/70 font-medium text-slate-900">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">Apellido</label>
                        <input type="text" name="apellido" value="{{ old('apellido') }}" placeholder="Ej. Morales" required 
                               class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-500 transition text-sm bg-slate-50/70 font-medium text-slate-900">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">Correo Electrónico</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="alex@email.com" required 
                               class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-500 transition text-sm bg-slate-50/70 font-medium text-slate-900">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">Teléfono / WhatsApp</label>
                        <input type="text" name="telefono" value="{{ old('telefono') }}" placeholder="+591 70000000" 
                               class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-500 transition text-sm bg-slate-50/70 font-medium text-slate-900">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">Documento / C.I.</label>
                    <input type="text" name="ci_nit" value="{{ old('ci_nit') }}" placeholder="Ej. 10928374" 
                           class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-500 transition text-sm bg-slate-50/70 font-medium text-slate-900">
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">Plan de Entrenamiento Seleccionado</label>
                    <select name="id_plan" required class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-500 transition text-sm bg-slate-50/70 font-semibold text-slate-800">
                        @foreach($planes as $p)
                            <option value="{{ $p->id_plan }}" {{ $planSeleccionado == $p->id_plan ? 'selected' : '' }}>
                                {{ $p->nombre_plan }} — ${{ number_format($p->precio, 2) }} ({{ $p->duracion_dias }} días)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">Crea tu Contraseña</label>
                    <input type="password" name="password" placeholder="Mínimo 4 caracteres" required 
                           class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-500 transition text-sm bg-slate-50/70 font-medium text-slate-900">
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-brand-600 hover:bg-brand-500 text-white font-extrabold py-3.5 px-4 rounded-2xl transition shadow-glow transform hover:-translate-y-0.5 text-xs tracking-wider uppercase">
                        Confirmar y Activar Mi Pase
                    </button>
                </div>
            </form>

            <div class="mt-5 text-center">
                <a href="{{ route('login') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-800">
                    ¿Ya tienes cuenta? Inicia sesión aquí
                </a>
            </div>
        </div>
    </div>
</body>
</html>
