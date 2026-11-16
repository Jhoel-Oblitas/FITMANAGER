<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pasarela de Pago QR - FitManager Studio</title>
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
    
    <div class="fixed top-10 left-10 w-72 h-72 bg-purple-500/20 rounded-full blur-3xl pointer-events-none"></div>
    <div class="fixed bottom-10 right-10 w-80 h-80 bg-fuchsia-500/20 rounded-full blur-3xl pointer-events-none"></div>

    <div class="w-full max-w-md relative z-10 py-6">
        
        <!-- Header -->
        <div class="text-center mb-6">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-brand-200 text-xs font-semibold mb-3">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                Pasarela de Pago QR FitManager
            </div>
            <h1 class="text-3xl font-extrabold text-white tracking-tight">
                Completar Abono
            </h1>
            <p class="text-brand-200 text-xs mt-1">Transacción cifrada y acreditada al instante</p>
        </div>

        <!-- Tarjeta de Cobro -->
        <div id="card-pago" class="bg-white/95 backdrop-blur-2xl p-7 md:p-8 rounded-3xl shadow-floating border border-white/60 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-brand-600 via-indigo-600 to-fuchsia-500"></div>

            <!-- Resumen de Pago -->
            <div class="bg-brand-50/70 p-5 rounded-2xl border border-brand-100/80 mb-6 text-center">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">Total a Pagar</span>
                <span class="text-4xl font-black text-brand-900 mt-1 block">${{ number_format($monto, 2) }}</span>
                <span class="text-xs font-semibold text-brand-700 mt-1 block">{{ $concepto }}</span>
                <span class="text-[10px] text-slate-400 font-mono mt-1 block">Ref: {{ $codigoTransaccion }}</span>
            </div>

            <form id="form-pago-qr" class="space-y-4">
                @csrf
                <input type="hidden" name="monto" value="{{ $monto }}">
                <input type="hidden" name="id_membresia" value="{{ $idMembresia }}">

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nombre del Titular</label>
                    <input type="text" id="nombre_titular" name="nombre_titular" placeholder="Ej. Juan Pérez" required 
                           class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/30 focus:border-brand-500 transition text-sm bg-slate-50/70 font-medium text-slate-900">
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">Método de Acreditación</label>
                    <div class="grid grid-cols-3 gap-2">
                        <label class="cursor-pointer border border-slate-200 rounded-2xl p-3 text-center hover:border-brand-500 has-[:checked]:border-brand-600 has-[:checked]:bg-brand-50/60 transition">
                            <input type="radio" name="metodo" value="QR Simple" checked class="hidden">
                            <span class="text-xl block">📱</span>
                            <span class="text-[10px] font-bold text-slate-700 mt-1 block">QR Simple</span>
                        </label>
                        <label class="cursor-pointer border border-slate-200 rounded-2xl p-3 text-center hover:border-brand-500 has-[:checked]:border-brand-600 has-[:checked]:bg-brand-50/60 transition">
                            <input type="radio" name="metodo" value="Transferencia" class="hidden">
                            <span class="text-xl block">🏦</span>
                            <span class="text-[10px] font-bold text-slate-700 mt-1 block">Transf.</span>
                        </label>
                        <label class="cursor-pointer border border-slate-200 rounded-2xl p-3 text-center hover:border-brand-500 has-[:checked]:border-brand-600 has-[:checked]:bg-brand-50/60 transition">
                            <input type="radio" name="metodo" value="Tarjeta Débito" class="hidden">
                            <span class="text-xl block">💳</span>
                            <span class="text-[10px] font-bold text-slate-700 mt-1 block">Tarjeta</span>
                        </label>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" id="btn-confirmar-pago" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold py-3.5 px-4 rounded-2xl transition shadow-lg shadow-emerald-600/30 transform hover:-translate-y-0.5 text-xs tracking-wider uppercase flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        Simular Depósito / Confirmar Pago
                    </button>
                </div>
            </form>
        </div>

        <!-- Pantalla de Éxito al Pagar -->
        <div id="card-exito" class="hidden bg-white/95 backdrop-blur-2xl p-8 rounded-3xl shadow-floating border border-white/60 text-center relative overflow-hidden">
            <div class="w-16 h-16 rounded-3xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-3xl mx-auto mb-4">
                ✓
            </div>
            <h2 class="text-2xl font-black text-slate-900">¡Pago Confirmado!</h2>
            <p id="msg-exito" class="text-xs text-slate-500 mt-2">Tu depósito ha sido registrado exitosamente en el sistema de FitManager Studio.</p>
            <div class="mt-6 p-4 rounded-2xl bg-slate-50 border border-slate-100 text-xs font-mono text-slate-600">
                <p id="ref-pago"></p>
                <p class="text-emerald-600 font-bold mt-1">Estado: ACREDITADO</p>
            </div>
            <div class="mt-6">
                <a href="{{ route('home') }}" class="inline-block px-6 py-3 rounded-2xl bg-brand-600 text-white font-bold text-xs shadow-glow hover:bg-brand-500 transition">
                    Volver a FitManager
                </a>
            </div>
        </div>

        <p class="text-center text-xs text-brand-200/70 mt-6">
            FitManager Financial Cloud • Certificado de Transacción Segura
        </p>
    </div>

    <script>
        document.getElementById('form-pago-qr').addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById('btn-confirmar-pago');
            btn.disabled = true;
            btn.textContent = 'Procesando transacción...';

            const formData = new FormData(this);

            fetch('{{ route("qr.pago.post") }}', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                document.getElementById('card-pago').classList.add('hidden');
                document.getElementById('card-exito').classList.remove('hidden');
                document.getElementById('msg-exito').textContent = data.mensaje;
                document.getElementById('ref-pago').textContent = 'Comprobante: ' + data.referencia;
            })
            .catch(err => {
                alert('Ocurrió un error al procesar el pago.');
                btn.disabled = false;
                btn.textContent = 'Simular Depósito / Confirmar Pago';
            });
        });
    </script>
</body>
</html>
