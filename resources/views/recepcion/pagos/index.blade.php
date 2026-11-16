@extends('app', ['title' => 'Historial de Pagos'])

@section('content')
<div class="space-y-8">
    
    <!-- Header Banner con estilo moderno púrpura -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-brand-900 via-brand-700 to-indigo-600 p-8 md:p-10 text-white shadow-floating">
        <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-fuchsia-500/20 blur-3xl pointer-events-none"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-brand-100 text-xs font-semibold">
                    <span>💵</span> Finanzas & Transacciones
                </div>
                <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-white">
                    Historial de Cobros y Pagos
                </h1>
                <p class="text-brand-100 text-sm max-w-xl leading-relaxed">
                    Registro auditable de todas las transacciones de membresías, métodos de cobro y recaudación total.
                </p>
            </div>
            
            <div class="flex items-center gap-3 flex-wrap">
                <a href="{{ route('recepcion.dashboard') }}" class="px-5 py-3.5 rounded-2xl bg-gradient-to-r from-amber-400 to-orange-400 hover:from-amber-300 hover:to-orange-300 text-slate-900 font-extrabold text-xs transition shadow-lg shadow-black/10 flex items-center gap-2 transform hover:-translate-y-0.5 duration-200 shrink-0">
                    <span>📱</span> Kiosko QR
                </a>
                <button onclick="document.getElementById('modal-nuevo-pago').classList.remove('hidden')" class="px-6 py-3.5 rounded-2xl bg-white text-brand-800 font-bold text-xs hover:bg-brand-50 transition shadow-lg shadow-black/10 flex items-center gap-2 transform hover:-translate-y-0.5 duration-200 shrink-0">
                    <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    Registrar Cobro Manual
                </button>
            </div>
        </div>
    </div>

    <!-- Stats Cards estilo SaaS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-card hover:shadow-floating transition-all duration-300 relative group overflow-hidden">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-emerald-500 rounded-l-3xl"></div>
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Recaudado</span>
                    <h3 class="text-3xl font-black text-slate-900 mt-1">${{ number_format($totalRecaudado, 2) }}</h3>
                    <p class="text-xs text-emerald-600 font-bold mt-2 flex items-center gap-1">
                        Liquidado en caja
                    </p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl font-bold">
                    💰
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-card hover:shadow-floating transition-all duration-300 relative group overflow-hidden">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-brand-500 rounded-l-3xl"></div>
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Ingresos Hoy</span>
                    <h3 class="text-3xl font-black text-slate-900 mt-1">${{ number_format($totalHoy ?? 0, 2) }}</h3>
                    <p class="text-xs text-brand-600 font-bold mt-2 flex items-center gap-1">
                        Cobrado durante el día
                    </p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center text-2xl font-bold">
                    ⚡
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-card hover:shadow-floating transition-all duration-300 relative group overflow-hidden">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-indigo-500 rounded-l-3xl"></div>
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Efectivo Físico</span>
                    <h3 class="text-3xl font-black text-slate-900 mt-1">${{ number_format($totalEfectivo ?? 0, 2) }}</h3>
                    <p class="text-xs text-indigo-600 font-bold mt-2">Caja mostrador</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-2xl font-bold">
                    💵
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-card hover:shadow-floating transition-all duration-300 relative group overflow-hidden">
            <div class="absolute top-0 left-0 w-1.5 h-full bg-fuchsia-500 rounded-l-3xl"></div>
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">QR / Transferencias</span>
                    <h3 class="text-3xl font-black text-slate-900 mt-1">${{ number_format($totalDigital ?? 0, 2) }}</h3>
                    <p class="text-xs text-fuchsia-600 font-bold mt-2">Canales digitales</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-fuchsia-50 text-fuchsia-600 flex items-center justify-center text-2xl font-bold">
                    📱
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200/60 text-emerald-800 rounded-2xl font-semibold flex items-center gap-3 shadow-sm text-sm">
            <span class="w-7 h-7 rounded-xl bg-emerald-500 text-white flex items-center justify-center font-bold text-xs">✓</span>
            {{ session('success') }}
        </div>
    @endif

    <!-- Barra de Filtros -->
    <div class="bg-white rounded-3xl p-6 shadow-card border border-slate-100">
        <form method="GET" action="{{ route('pagos.index') }}" class="flex flex-col md:flex-row gap-4 items-center justify-between">
            <div class="relative w-full md:w-96">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </span>
                <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar por atleta o correo..." 
                       class="w-full pl-10 pr-4 py-2.5 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 bg-slate-50/70 text-sm font-medium text-slate-800">
            </div>

            <div class="flex items-center gap-2 w-full md:w-auto">
                <select name="metodo" onchange="this.form.submit()" class="px-4 py-2.5 rounded-2xl border border-slate-200 bg-slate-50/70 text-xs font-bold text-slate-700">
                    <option value="">Todos los Métodos</option>
                    <option value="Efectivo" {{ request('metodo') === 'Efectivo' ? 'selected' : '' }}>Efectivo</option>
                    <option value="QR" {{ request('metodo') === 'QR' ? 'selected' : '' }}>QR Dinámico</option>
                    <option value="Transferencia" {{ request('metodo') === 'Transferencia' ? 'selected' : '' }}>Transferencia</option>
                </select>
                <button type="submit" class="px-5 py-2.5 rounded-2xl bg-brand-600 text-white text-xs font-bold shadow-glow hover:bg-brand-500 transition">
                    Filtrar
                </button>
            </div>
        </form>
    </div>

    <!-- Tabla de Pagos -->
    <div class="bg-white rounded-3xl shadow-card border border-slate-100 overflow-hidden">
        <div class="px-8 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <div>
                <h3 class="font-bold text-slate-800 text-base">Libro de Ingresos Recientes</h3>
                <p class="text-xs text-slate-400">Total transacciones: {{ $pagos->total() ?? $pagos->count() }}</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 text-slate-400 text-xs font-bold uppercase tracking-wider border-b border-slate-100">
                        <th class="py-4 px-8">N° Comprobante</th>
                        <th class="py-4 px-6">Atleta / Cliente</th>
                        <th class="py-4 px-6">Monto Cobrado</th>
                        <th class="py-4 px-6">Método</th>
                        <th class="py-4 px-6">Fecha & Hora</th>
                        <th class="py-4 px-6">Operador</th>
                        <th class="py-4 px-8 text-right">Recibo</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($pagos as $pago)
                        @php
                            $atleta = $pago->membresia?->usuario;
                            $plan = $pago->membresia?->plan;
                        @endphp
                        <tr class="hover:bg-brand-50/30 transition-colors">
                            <td class="py-4 px-8 font-mono text-xs font-bold text-slate-400">
                                #REC-{{ str_pad($pago->id_pago, 5, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-brand-600 to-indigo-600 text-white font-bold flex items-center justify-center text-xs shadow-sm">
                                        {{ strtoupper(substr($atleta->nombre ?? 'A', 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-900">{{ $atleta->nombre ?? 'Atleta' }} {{ $atleta->apellido ?? '' }}</p>
                                        <span class="block text-xs text-slate-400">{{ $plan->nombre_plan ?? 'Membresía General' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="text-sm font-black text-slate-900">${{ number_format($pago->monto, 2) }}</span>
                            </td>
                            <td class="py-4 px-6">
                                @if(str_contains(strtolower($pago->metodo_pago), 'qr'))
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        📱 {{ $pago->metodo_pago }}
                                    </span>
                                @elseif(str_contains(strtolower($pago->metodo_pago), 'efectivo'))
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        💵 Efectivo
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                        🏦 {{ $pago->metodo_pago }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-xs text-slate-600 font-medium">
                                {{ \Carbon\Carbon::parse($pago->fecha_pago)->format('d/m/Y H:i') }}
                            </td>
                            <td class="py-4 px-6 text-xs font-semibold text-slate-700">
                                {{ $pago->recepcionista->nombre ?? 'Caja Central' }}
                            </td>
                            <td class="py-4 px-8 text-right">
                                <button type="button" 
                                        onclick="verRecibo('{{ $pago->id_pago }}', '{{ $atleta->nombre ?? 'Atleta' }} {{ $atleta->apellido ?? '' }}', '{{ $plan->nombre_plan ?? 'Plan' }}', '{{ number_format($pago->monto, 2) }}', '{{ $pago->metodo_pago }}', '{{ \Carbon\Carbon::parse($pago->fecha_pago)->format('d/m/Y H:i') }}', '{{ $pago->recepcionista->nombre ?? 'Caja' }}')"
                                        class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-brand-50 hover:text-brand-700 text-slate-600 text-xs font-bold transition">
                                    Ver Recibo
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                No hay pagos registrados con los filtros actuales.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pagos->hasPages())
            <div class="p-6 border-t border-slate-100">
                {{ $pagos->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Registrar Nuevo Pago -->
<div id="modal-nuevo-pago" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-md flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-3xl shadow-floating max-w-md w-full p-8 border border-slate-100 relative">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="text-xl font-extrabold text-slate-900">Registrar Cobro Manual</h3>
                <p class="text-xs text-slate-400 mt-0.5">Ingresa el abono de membresía</p>
            </div>
            <button onclick="document.getElementById('modal-nuevo-pago').classList.add('hidden')" class="w-9 h-9 rounded-2xl bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center font-bold">✕</button>
        </div>

        <form action="{{ route('pagos.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Membresía / Atleta:</label>
                <select name="id_membresia" required id="pago-select-membresia" onchange="actualizarMontoSugerido()" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold bg-slate-50 focus:ring-2 focus:ring-brand-500/20 focus:outline-none">
                    <option value="">-- Elige la membresía activa --</option>
                    @foreach($membresias as $mb)
                        <option value="{{ $mb->id_membresia }}" data-precio="{{ $mb->plan->precio ?? 35 }}">
                            {{ $mb->usuario->nombre ?? '' }} {{ $mb->usuario->apellido ?? '' }} — {{ $mb->plan->nombre_plan ?? 'Plan' }} (${{ number_format($mb->plan->precio ?? 0, 2) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Monto Cobrado ($):</label>
                <input type="number" name="monto" id="pago-monto" required min="1" step="0.5" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold bg-slate-50 focus:ring-2 focus:ring-brand-500/20 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Método de Cobro:</label>
                <select name="metodo_pago" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 text-xs font-semibold bg-slate-50 focus:ring-2 focus:ring-brand-500/20 focus:outline-none">
                    <option value="Efectivo">Efectivo en Caja</option>
                    <option value="QR">Cobro QR</option>
                    <option value="Transferencia">Transferencia Bancaria</option>
                </select>
            </div>

            <div class="pt-4 flex gap-3">
                <button type="button" onclick="document.getElementById('modal-nuevo-pago').classList.add('hidden')" class="flex-1 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition">
                    Cancelar
                </button>
                <button type="submit" class="flex-1 py-3 rounded-2xl bg-brand-600 hover:bg-brand-500 text-white font-extrabold text-xs shadow-glow transition">
                    Guardar Cobro
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Recibo Digital Imprimible -->
<div id="modal-recibo" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-md flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-3xl shadow-floating max-w-sm w-full p-8 border border-slate-100 relative">
        <div class="text-center pb-4 border-b border-slate-100">
            <span class="text-2xl block mb-1">⚡</span>
            <h3 class="text-lg font-black text-slate-900">FitManager Pro Studio</h3>
            <p class="text-[11px] text-slate-400">Comprobante Oficial de Pago</p>
            <p id="recibo-num" class="font-mono text-xs font-bold text-brand-600 mt-1"></p>
        </div>

        <div class="py-4 space-y-2.5 text-xs">
            <div class="flex justify-between">
                <span class="text-slate-400 font-semibold">Atleta:</span>
                <span id="recibo-atleta" class="font-bold text-slate-800"></span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-400 font-semibold">Concepto / Plan:</span>
                <span id="recibo-plan" class="font-bold text-slate-800"></span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-400 font-semibold">Método:</span>
                <span id="recibo-metodo" class="font-bold text-slate-800"></span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-400 font-semibold">Fecha:</span>
                <span id="recibo-fecha" class="font-bold text-slate-800"></span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-400 font-semibold">Cajero / Operador:</span>
                <span id="recibo-cajero" class="font-bold text-slate-800"></span>
            </div>
            <div class="pt-3 border-t border-dashed border-slate-200 flex justify-between items-center text-sm">
                <span class="font-black text-slate-900">TOTAL PAGADO:</span>
                <span id="recibo-monto" class="font-black text-brand-600 text-lg"></span>
            </div>
        </div>

        <div class="pt-4 flex gap-2">
            <button type="button" onclick="window.print()" class="flex-1 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition">
                🖨️ Imprimir
            </button>
            <button type="button" onclick="document.getElementById('modal-recibo').classList.add('hidden')" class="flex-1 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition">
                Cerrar
            </button>
        </div>
    </div>
</div>

<script>
    function actualizarMontoSugerido() {
        const select = document.getElementById('pago-select-membresia');
        const opt = select.options[select.selectedIndex];
        if (opt && opt.dataset.precio) {
            document.getElementById('pago-monto').value = opt.dataset.precio;
        }
    }

    function verRecibo(id, atleta, plan, monto, metodo, fecha, cajero) {
        document.getElementById('recibo-num').textContent = '#REC-' + String(id).padStart(5, '0');
        document.getElementById('recibo-atleta').textContent = atleta;
        document.getElementById('recibo-plan').textContent = plan;
        document.getElementById('recibo-metodo').textContent = metodo;
        document.getElementById('recibo-fecha').textContent = fecha;
        document.getElementById('recibo-cajero').textContent = cajero;
        document.getElementById('recibo-monto').textContent = '$' + monto;

        document.getElementById('modal-recibo').classList.remove('hidden');
    }
</script>
@endsection
