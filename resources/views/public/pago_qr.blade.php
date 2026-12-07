<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#420093">
    <title>Pasarela de Pago QR — FitManager Pro Studio</title>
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
    <link href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@500;600;700&family=Geist:wght@400;500;600;700&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">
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
    <section class="relative overflow-hidden bg-[#420093] text-white pt-6 pb-24 px-4">
        <button type="button" onclick="toggleFitManagerTheme()"
                aria-label="Cambiar tema claro/oscuro"
                aria-pressed="false"
                title="Cambiar a modo oscuro"
                class="fm-theme-toggle absolute top-4 right-4 z-20 w-10 h-10 rounded-xl bg-white/15 hover:bg-white/25 border border-white/20 text-white flex items-center justify-center active:scale-95 transition">
            <span class="material-symbols-outlined text-[20px] fm-theme-icon">dark_mode</span>
        </button>
        @if(file_exists(public_path('img/branding/studio_hero.jpg')))
            <img src="{{ asset('img/branding/studio_hero.jpg') }}" alt="FitManager" class="absolute inset-0 w-full h-full object-cover opacity-30">
        @endif
        <div class="absolute inset-0 bg-gradient-to-br from-[#420093]/95 via-[#5B21B6]/85 to-[#2E006B]/95"></div>

        <div class="relative z-10 max-w-md mx-auto text-center space-y-2">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 border border-white/25 text-xs font-semibold">
                <span class="w-2 h-2 rounded-full bg-[#F59E0B]"></span>
                Pasarela de Pago QR • FitCloud
            </div>
            <h1 class="font-headline text-3xl font-bold tracking-tight">Completar Abono</h1>
            <p class="text-xs text-white/80">Acreditación inmediata y sincronizada con tu membresía</p>
        </div>

        <svg class="absolute bottom-0 left-0 w-full h-10 text-[#F8F6FC] pointer-events-none" viewBox="0 0 1440 48" preserveAspectRatio="none">
            <path d="M0,12 Q720,48 1440,12 L1440,48 L0,48 Z" fill="currentColor"></path>
        </svg>
    </section>

    <main class="relative z-10 -mt-14 max-w-md mx-auto px-4 pb-12">
        <!-- Tarjeta de Cobro -->
        <div id="card-pago" class="bg-white rounded-2xl p-6 sm:p-7 shadow-xl border border-[#DDD4E8]">
            <div class="bg-[#F6EEFB] p-5 rounded-xl border border-[#D3BBFF]/70 mb-5 text-center">
                <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-[#68548F] block">Total a Pagar</span>
                <span class="font-headline text-4xl font-bold text-[#420093] mt-1 block tabular-nums">${{ number_format($monto, 2) }}</span>
                <span class="text-xs font-semibold text-[#1D1A23] mt-1 block">{{ $concepto }}</span>
                <span class="font-mono text-[10px] text-[#7B7485] mt-1 block">Ref: {{ $codigoTransaccion }}</span>
            </div>

            <form id="form-pago-qr" class="space-y-4">
                @csrf
                <input type="hidden" name="monto" value="{{ $monto }}">
                <input type="hidden" name="id_membresia" value="{{ $idMembresia }}">
                @if(isset($planSeleccionado) && $planSeleccionado)
                    <input type="hidden" name="id_plan" value="{{ $planSeleccionado->id_plan }}">
                @endif

                <div>
                    <label for="nombre_titular" class="block text-[11px] font-bold uppercase tracking-wider text-[#4A4453] mb-1.5">Nombre del Titular</label>
                    <input type="text" id="nombre_titular" name="nombre_titular"
                           value="{{ auth()->check() ? trim(auth()->user()->nombre . ' ' . auth()->user()->apellido) : '' }}"
                           placeholder="Ej. Juan Pérez" required
                           class="w-full px-4 py-3 rounded-xl border border-[#CCC3D6] bg-[#F8F6FC] focus:bg-white focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 text-base sm:text-sm font-medium">
                </div>

                <div>
                    <span class="block text-[11px] font-bold uppercase tracking-wider text-[#4A4453] mb-2">Método de Acreditación</span>
                    <div class="grid grid-cols-3 gap-2.5">
                        <label class="cursor-pointer border border-[#CCC3D6] rounded-xl p-3 text-center has-[:checked]:border-[#5B21B6] has-[:checked]:bg-[#F6EEFB] transition">
                            <input type="radio" name="metodo" value="QR" checked class="sr-only">
                            <span class="material-symbols-outlined text-[22px] text-[#5B21B6] block mx-auto">qr_code_2</span>
                            <span class="text-[11px] font-bold text-[#1D1A23] mt-1 block">QR Simple</span>
                        </label>
                        <label class="cursor-pointer border border-[#CCC3D6] rounded-xl p-3 text-center has-[:checked]:border-[#5B21B6] has-[:checked]:bg-[#F6EEFB] transition">
                            <input type="radio" name="metodo" value="Transferencia" class="sr-only">
                            <span class="material-symbols-outlined text-[22px] text-[#5B21B6] block mx-auto">account_balance</span>
                            <span class="text-[11px] font-bold text-[#1D1A23] mt-1 block">Transf.</span>
                        </label>
                        <label class="cursor-pointer border border-[#CCC3D6] rounded-xl p-3 text-center has-[:checked]:border-[#5B21B6] has-[:checked]:bg-[#F6EEFB] transition">
                            <input type="radio" name="metodo" value="Efectivo" class="sr-only">
                            <span class="material-symbols-outlined text-[22px] text-[#0D6E4F] block mx-auto">payments</span>
                            <span class="text-[11px] font-bold text-[#1D1A23] mt-1 block">Efectivo</span>
                        </label>
                    </div>
                </div>

                <div id="pago-error-box" class="hidden p-3 rounded-xl bg-[#FFDAD6] text-[#410002] text-xs font-semibold"></div>

                <button type="submit" id="btn-confirmar-pago" class="w-full min-h-[50px] bg-[#0D6E4F] hover:bg-[#09533B] active:scale-[0.98] text-white font-bold py-3.5 px-4 rounded-xl shadow-lg transition text-sm flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[20px]">check_circle</span>
                    <span>Confirmar Pago Ahora</span>
                </button>
            </form>
        </div>

        <!-- Pantalla de Éxito -->
        <div id="card-exito" class="hidden bg-white rounded-2xl p-7 shadow-xl border border-[#DDD4E8] text-center">
            <div class="w-16 h-16 rounded-2xl bg-[#C8EAD7] text-[#0D6E4F] flex items-center justify-center mx-auto mb-4">
                <span class="material-symbols-outlined text-[36px]">verified</span>
            </div>
            <h2 class="font-headline text-2xl font-bold text-[#1D1A23]">¡Pago Confirmado!</h2>
            <p id="msg-exito" class="text-xs text-[#4A4453] mt-2 leading-relaxed"></p>
            <div class="mt-5 p-4 rounded-xl bg-[#F8F6FC] border border-[#E4DCEB] font-mono text-xs text-[#4A4453] space-y-1">
                <p id="ref-pago" class="font-bold text-[#5B21B6]"></p>
                <p class="text-[#0D6E4F] font-bold">ESTADO: ACREDITADO EN SUPABASE</p>
            </div>
            <div class="mt-6 flex flex-col gap-2.5">
                <a href="{{ route('home') }}" class="w-full min-h-[46px] px-6 py-3 rounded-xl bg-[#5B21B6] text-white font-bold text-sm hover:bg-[#420093] transition flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">home</span>
                    <span>Volver a FitManager</span>
                </a>
            </div>
        </div>
    </main>

    <script>
        document.getElementById('form-pago-qr').addEventListener('submit', async function (e) {
            e.preventDefault();
            const btn = document.getElementById('btn-confirmar-pago');
            const errBox = document.getElementById('pago-error-box');
            errBox.classList.add('hidden');
            btn.disabled = true;
            btn.innerHTML = '<span class="material-symbols-outlined text-[18px] animate-spin">progress_activity</span><span>Procesando...</span>';

            try {
                const res = await fetch('{{ route("qr.pago.post") }}', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: new FormData(this)
                });
                const data = await res.json();
                if (!res.ok) {
                    throw new Error(data.message || data.error || 'No se pudo procesar el pago.');
                }
                document.getElementById('card-pago').classList.add('hidden');
                document.getElementById('card-exito').classList.remove('hidden');
                document.getElementById('msg-exito').textContent = data.mensaje;
                document.getElementById('ref-pago').textContent = 'Comprobante: ' + data.referencia;
            } catch (err) {
                errBox.textContent = err.message || 'Ocurrió un error al procesar el pago.';
                errBox.classList.remove('hidden');
                btn.disabled = false;
                btn.innerHTML = '<span class="material-symbols-outlined text-[20px]">check_circle</span><span>Confirmar Pago Ahora</span>';
            }
        });
    </script>
</body>
</html>
