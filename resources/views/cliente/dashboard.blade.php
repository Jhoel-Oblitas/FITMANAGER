@extends('app', ['title' => 'Portal del Atleta'])

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    
    <!-- Header Banner Bienvenida Atleta -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-brand-900 via-brand-700 to-indigo-600 p-8 md:p-10 text-white shadow-floating">
        <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-fuchsia-500/20 blur-3xl pointer-events-none"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-brand-100 text-xs font-semibold">
                    <span>👋</span> Bienvenido de nuevo
                </div>
                <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-white">
                    ¡A entrenar, {{ auth()->user()->nombre }}!
                </h1>
                <p class="text-brand-100 text-sm max-w-md leading-relaxed">
                    Tu pase digital y tu plan de entrenamiento en tiempo real están listos para hoy.
                </p>
            </div>
            
            <div class="bg-white/15 backdrop-blur-xl border border-white/25 px-5 py-4 rounded-3xl text-center shrink-0">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-brand-200">
                    {{ $membresia->plan->nombre_plan ?? 'Membresía' }}
                </span>
                <span class="text-2xl font-black text-white mt-0.5 block">{{ $diasRestantes ?? 0 }} días</span>
                <span class="text-[11px] {{ ($diasRestantes ?? 0) > 0 ? 'text-emerald-300' : 'text-rose-300' }} font-semibold flex items-center justify-center gap-1 mt-1">
                    <span class="w-2 h-2 rounded-full {{ ($diasRestantes ?? 0) > 0 ? 'bg-emerald-400 animate-ping' : 'bg-rose-400' }}"></span> 
                    {{ ($diasRestantes ?? 0) > 0 ? 'Acceso Habilitado' : 'Membresía por Renovar' }}
                </span>
            </div>
        </div>
    </div>

    <!-- Quick Stats Atleta -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="bg-white rounded-3xl p-5 border border-slate-100 shadow-card flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center text-xl font-bold">
                🗓️
            </div>
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">Asistencias este Mes</span>
                <h4 class="text-xl font-black text-slate-900 mt-0.5">{{ $asistenciasMes ?? 0 }} sesiones</h4>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-slate-100 shadow-card flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl font-bold">
                📍
            </div>
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">Estado en el Gimnasio</span>
                <h4 class="text-xs font-bold text-slate-900 mt-1 flex items-center gap-1.5">
                    @if(isset($asistenciaActiva) && $asistenciaActiva)
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Entrenando Ahora
                    @else
                        <span class="w-2 h-2 rounded-full bg-slate-400"></span> Fuera del Club
                    @endif
                </h4>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-slate-100 shadow-card flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl font-bold">
                🎯
            </div>
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">Objetivo Actual</span>
                <h4 class="text-xs font-bold text-brand-700 mt-1 truncate">
                    {{ $rutinaActiva->objetivo ?? 'Acondicionamiento Físico' }}
                </h4>
            </div>
        </div>
    </div>

    <!-- Generador QR Interactivo Estilo App Móvil Premium -->
    <div class="bg-white rounded-3xl p-8 md:p-10 border border-slate-100 shadow-card text-center relative overflow-hidden group">
        <div class="max-w-md mx-auto space-y-6">
            <div>
                <span class="w-14 h-14 rounded-3xl bg-brand-50 text-brand-600 flex items-center justify-center text-2xl mx-auto mb-3 shadow-sm">
                    📱
                </span>
                <h2 class="text-2xl font-extrabold text-slate-900">Pase QR de Acceso Seguro</h2>
                <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">
                    Los códigos son temporales y dinámicos para garantizar tu seguridad y la del gimnasio.
                </p>
            </div>
            
            <!-- Contenedor QR dinámico -->
            <div id="qr-container" class="hidden my-6">
                <div class="bg-gradient-to-tr from-brand-600 to-indigo-600 p-1.5 rounded-3xl inline-block shadow-floating">
                    <div class="bg-white p-5 rounded-[22px]">
                        <img id="qr-image" src="" alt="Código QR de Acceso" class="w-52 h-52 mx-auto rounded-xl" />
                    </div>
                </div>
                <div class="mt-4 flex items-center justify-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-ping"></span>
                    <p id="qr-timer" class="text-brand-700 font-bold font-mono text-sm"></p>
                </div>
            </div>

            <div>
                <button id="btn-generar-qr" class="w-full sm:w-auto px-8 py-4 rounded-2xl bg-brand-600 hover:bg-brand-500 text-white font-extrabold text-sm shadow-glow transition transform hover:-translate-y-0.5 duration-200">
                    Generar Nuevo Pase QR
                </button>
            </div>
            
            <p id="qr-error" class="text-rose-500 text-xs font-semibold hidden"></p>
        </div>
    </div>

    <!-- SECCIÓN DE RUTINA EN TIEMPO REAL CON REGISTRO DE EJERCICIOS Y TEMPORIZADOR -->
    @php
        $detallesEjercicios = isset($rutinaActiva) && $rutinaActiva->detalles->count() > 0 
            ? $rutinaActiva->detalles 
            : collect([
                (object)[
                    'id_detalle' => null,
                    'nombre_ejercicio' => 'Press Banca Plano con Barra',
                    'series' => 4,
                    'repeticiones' => 10,
                    'descanso_segundos' => 60,
                    'maquina' => (object)['nombre_maquina' => 'Banco Plano Olímpico']
                ],
                (object)[
                    'id_detalle' => null,
                    'nombre_ejercicio' => 'Jalón Dorsal en Polea Alta',
                    'series' => 4,
                    'repeticiones' => 12,
                    'descanso_segundos' => 60,
                    'maquina' => (object)['nombre_maquina' => 'Polea Alta Dorsal']
                ],
                (object)[
                    'id_detalle' => null,
                    'nombre_ejercicio' => 'Prensa Inclinada 45°',
                    'series' => 4,
                    'repeticiones' => 12,
                    'descanso_segundos' => 90,
                    'maquina' => (object)['nombre_maquina' => 'Prensa de Piernas']
                ],
                (object)[
                    'id_detalle' => null,
                    'nombre_ejercicio' => 'Elevaciones Laterales con Mancuerna',
                    'series' => 3,
                    'repeticiones' => 15,
                    'descanso_segundos' => 45,
                    'maquina' => (object)['nombre_maquina' => 'Área de Mancuernas']
                ]
            ]);

        $totalEjercicios = count($detallesEjercicios);
        $completadosCount = count(array_intersect($detallesEjercicios->pluck('nombre_ejercicio')->toArray(), $completadosNombres ?? []));
        $porcentajeInicial = $totalEjercicios > 0 ? min(100, round(($completadosCount / $totalEjercicios) * 100)) : 0;
    @endphp

    <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-card space-y-6">
        <!-- Encabezado de la Rutina y Progreso en Vivo -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold mb-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Sesión en Tiempo Real
                </div>
                <h3 class="text-xl font-extrabold text-slate-900">
                    {{ isset($rutinaActiva) && $rutinaActiva ? 'Tu Rutina de Hoy' : 'Rutina Sugerida para Hoy' }}
                </h3>
                <p class="text-xs text-slate-400 mt-0.5">
                    Enfoque: <span class="font-semibold text-slate-700">{{ $rutinaActiva->objetivo ?? 'Fuerza & Acondicionamiento' }}</span>
                </p>
            </div>
            
            <!-- Widget Cronómetro Flotante de Descanso -->
            <div id="timer-box" class="bg-slate-900 text-white px-5 py-3.5 rounded-2xl flex items-center gap-4 shrink-0 shadow-glow">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Descanso</span>
                    <span id="timer-display" class="font-mono text-2xl font-black text-emerald-400">00:00</span>
                </div>
                <div class="flex gap-1.5">
                    <button id="btn-timer-toggle" onclick="toggleTimer()" title="Iniciar/Pausar descanso"
                            class="w-8 h-8 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-xs font-bold transition">
                        ▶
                    </button>
                    <button onclick="resetTimer()" title="Reiniciar descanso"
                            class="w-8 h-8 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-xs font-bold transition">
                        ↺
                    </button>
                </div>
            </div>
        </div>

        <!-- Barra Dinámica de Progreso Diario -->
        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
            <div class="flex justify-between items-center text-xs font-bold text-slate-700 mb-2">
                <span>Progreso de la Rutina</span>
                <span id="label-progreso" class="text-brand-600 font-extrabold">{{ $completadosCount }} de {{ $totalEjercicios }} ejercicios ({{ $porcentajeInicial }}%)</span>
            </div>
            <div class="w-full h-3 bg-slate-200 rounded-full overflow-hidden">
                <div id="bar-progreso" class="h-full bg-gradient-to-r from-brand-600 via-indigo-600 to-emerald-500 rounded-full transition-all duration-500 ease-out" 
                     style="width: {{ $porcentajeInicial }}%;"></div>
            </div>
        </div>

        <!-- Tarjetas Interactivas de Ejercicios -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5" id="workout-cards-container">
            @foreach($detallesEjercicios as $index => $det)
                @php
                    $isCompleted = in_array($det->nombre_ejercicio, $completadosNombres ?? []);
                    $progresoGuardado = ($progresosHoy ?? collect())->firstWhere('nombre_ejercicio', $det->nombre_ejercicio);
                @endphp
                <div class="exercise-card border rounded-3xl p-5 transition-all duration-300 relative group {{ $isCompleted ? 'bg-emerald-50/60 border-emerald-300 shadow-sm' : 'bg-white border-slate-100 hover:border-brand-200 hover:shadow-card' }}"
                     id="card-exercise-{{ $index }}"
                     data-index="{{ $index }}"
                     data-exercise="{{ $det->nombre_ejercicio }}"
                     data-rest="{{ $det->descanso_segundos ?? 60 }}"
                     data-routine-id="{{ $rutinaActiva->id_rutina ?? '' }}"
                     data-detail-id="{{ $det->id_detalle ?? '' }}">
                    
                    <div class="flex justify-between items-start mb-3">
                        <span class="w-8 h-8 rounded-xl {{ $isCompleted ? 'bg-emerald-600 text-white' : 'bg-brand-50 text-brand-700' }} font-extrabold text-xs flex items-center justify-center transition">
                            {{ $index + 1 }}
                        </span>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate max-w-[140px]">
                            {{ $det->maquina->nombre_maquina ?? 'Estación Libre' }}
                        </span>
                    </div>

                    <h4 class="font-extrabold text-slate-900 text-base mb-1 {{ $isCompleted ? 'line-through text-slate-500' : '' }}" id="title-{{ $index }}">
                        {{ $det->nombre_ejercicio }}
                    </h4>

                    <div class="grid grid-cols-3 gap-2 my-3 text-center">
                        <div class="bg-slate-50 rounded-xl p-2 border border-slate-100">
                            <span class="text-[10px] text-slate-400 uppercase font-bold block">Series</span>
                            <span class="font-extrabold text-slate-800 text-sm">{{ $det->series }}</span>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-2 border border-slate-100">
                            <span class="text-[10px] text-slate-400 uppercase font-bold block">Reps</span>
                            <span class="font-extrabold text-brand-600 text-sm">{{ $det->repeticiones }}</span>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-2 border border-slate-100">
                            <span class="text-[10px] text-slate-400 uppercase font-bold block">Descanso</span>
                            <span class="font-extrabold text-slate-600 text-sm">{{ $det->descanso_segundos ?? 60 }}s</span>
                        </div>
                    </div>

                    <!-- Input opcional de peso utilizado -->
                    <div class="flex items-center gap-2 mb-4">
                        <label class="text-[11px] font-bold text-slate-400 shrink-0">Carga:</label>
                        <input type="number" step="0.5" id="weight-{{ $index }}" 
                               value="{{ $progresoGuardado->peso_utilizado_kg ?? '' }}" 
                               placeholder="Ej. 40" 
                               class="w-full px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                        <span class="text-xs font-bold text-slate-400">kg</span>
                    </div>

                    <!-- Botón Interactivo de Finalización en Tiempo Real -->
                    <button type="button" 
                            onclick="toggleExercise({{ $index }})" 
                            id="btn-complete-{{ $index }}"
                            class="w-full py-2.5 px-4 rounded-2xl font-bold text-xs tracking-wider uppercase transition flex items-center justify-center gap-2 {{ $isCompleted ? 'bg-emerald-600 text-white hover:bg-emerald-700' : 'bg-slate-100 text-slate-700 hover:bg-brand-600 hover:text-white' }}">
                        <span id="icon-{{ $index }}">{{ $isCompleted ? '✓' : '○' }}</span>
                        <span id="btn-text-{{ $index }}">{{ $isCompleted ? 'Completado' : 'Marcar Completado' }}</span>
                    </button>
                </div>
            @endforeach
        </div>

        <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
            <span class="text-xs text-slate-400">
                ⚡ Tus ejercicios se guardan automáticamente y se sincronizan en vivo con el panel del gimnasio.
            </span>
            <a href="{{ route('rutinas.index') }}" class="text-xs font-bold text-brand-600 hover:text-brand-700 hover:underline">
                Explorar Más Rutinas →
            </a>
        </div>
    </div>
</div>

<!-- Toast Notificación Flotante -->
<div id="workout-toast" class="fixed bottom-6 right-6 z-50 bg-slate-900 text-white px-5 py-3.5 rounded-2xl shadow-floating border border-slate-800 transform translate-y-24 opacity-0 transition-all duration-300 flex items-center gap-3">
    <span class="w-8 h-8 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center font-bold text-base">✓</span>
    <div>
        <h5 class="text-xs font-extrabold text-white" id="toast-title">¡Ejercicio Guardado!</h5>
        <p class="text-[11px] text-slate-300" id="toast-message">Registrado en tiempo real.</p>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/generador-qr.js') }}"></script>
<script>
    window.generarQrUrl = "{{ route('qr.generar') }}";
    const completarUrl = "{{ route('cliente.ejercicio.completar') }}";
    const desmarcarUrl = "{{ route('cliente.ejercicio.desmarcar') }}";
    const csrfToken = "{{ csrf_token() }}";

    // Variables de Temporizador de Descanso
    let timerInterval = null;
    let timerSecondsLeft = 0;
    let isTimerRunning = false;

    function formatTime(secs) {
        const m = Math.floor(secs / 60).toString().padStart(2, '0');
        const s = (secs % 60).toString().padStart(2, '0');
        return `${m}:${s}`;
    }

    function startRestTimer(seconds) {
        clearInterval(timerInterval);
        timerSecondsLeft = seconds;
        isTimerRunning = true;
        updateTimerDisplay();

        const btn = document.getElementById('btn-timer-toggle');
        if (btn) btn.innerText = '⏸';

        timerInterval = setInterval(() => {
            if (timerSecondsLeft > 0) {
                timerSecondsLeft--;
                updateTimerDisplay();
                if (timerSecondsLeft === 0) {
                    clearInterval(timerInterval);
                    isTimerRunning = false;
                    if (btn) btn.innerText = '▶';
                    showToast('¡Descanso Terminado!', 'Es hora de tu siguiente serie o ejercicio.', true);
                }
            }
        }, 1000);
    }

    function toggleTimer() {
        const btn = document.getElementById('btn-timer-toggle');
        if (isTimerRunning) {
            clearInterval(timerInterval);
            isTimerRunning = false;
            if (btn) btn.innerText = '▶';
        } else {
            if (timerSecondsLeft <= 0) timerSecondsLeft = 60;
            isTimerRunning = true;
            if (btn) btn.innerText = '⏸';
            timerInterval = setInterval(() => {
                if (timerSecondsLeft > 0) {
                    timerSecondsLeft--;
                    updateTimerDisplay();
                    if (timerSecondsLeft === 0) {
                        clearInterval(timerInterval);
                        isTimerRunning = false;
                        if (btn) btn.innerText = '▶';
                    }
                }
            }, 1000);
        }
    }

    function resetTimer() {
        clearInterval(timerInterval);
        isTimerRunning = false;
        timerSecondsLeft = 0;
        updateTimerDisplay();
        const btn = document.getElementById('btn-timer-toggle');
        if (btn) btn.innerText = '▶';
    }

    function updateTimerDisplay() {
        const disp = document.getElementById('timer-display');
        if (disp) {
            disp.innerText = formatTime(timerSecondsLeft);
            if (timerSecondsLeft <= 5 && timerSecondsLeft > 0) {
                disp.classList.add('text-rose-400');
                disp.classList.remove('text-emerald-400');
            } else {
                disp.classList.remove('text-rose-400');
                disp.classList.add('text-emerald-400');
            }
        }
    }

    function showToast(title, message, isAlert = false) {
        const toast = document.getElementById('workout-toast');
        const tTitle = document.getElementById('toast-title');
        const tMsg = document.getElementById('toast-message');
        if (!toast) return;

        tTitle.innerText = title;
        tMsg.innerText = message;

        toast.classList.remove('translate-y-24', 'opacity-0');
        toast.classList.add('translate-y-0', 'opacity-100');

        setTimeout(() => {
            toast.classList.remove('translate-y-0', 'opacity-100');
            toast.classList.add('translate-y-24', 'opacity-0');
        }, 3500);
    }

    // Toggle Exercise Completion
    async function toggleExercise(index) {
        const card = document.getElementById(`card-exercise-${index}`);
        const btn = document.getElementById(`btn-complete-${index}`);
        const icon = document.getElementById(`icon-${index}`);
        const btnText = document.getElementById(`btn-text-${index}`);
        const title = document.getElementById(`title-${index}`);
        const weightInput = document.getElementById(`weight-${index}`);

        const exerciseName = card.dataset.exercise;
        const restSecs = parseInt(card.dataset.rest) || 60;
        const routineId = card.dataset.routineId;
        const detailId = card.dataset.detailId;
        const weightVal = weightInput ? weightInput.value : null;

        const isCurrentlyCompleted = card.classList.contains('bg-emerald-50/60');

        if (!isCurrentlyCompleted) {
            // Marcar como completado
            try {
                const response = await fetch(completarUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        nombre_ejercicio: exerciseName,
                        id_rutina: routineId || null,
                        id_detalle_ejercicio: detailId || null,
                        peso_utilizado_kg: weightVal || null,
                        series_completadas: 4,
                        repeticiones_logradas: 10
                    })
                });

                const data = await response.json();

                if (data.success) {
                    card.classList.remove('bg-white', 'border-slate-100', 'hover:border-brand-200');
                    card.classList.add('bg-emerald-50/60', 'border-emerald-300', 'shadow-sm');
                    title.classList.add('line-through', 'text-slate-500');

                    btn.classList.remove('bg-slate-100', 'text-slate-700', 'hover:bg-brand-600', 'hover:text-white');
                    btn.classList.add('bg-emerald-600', 'text-white', 'hover:bg-emerald-700');
                    icon.innerText = '✓';
                    btnText.innerText = 'Completado';

                    // Actualizar barra de progreso
                    updateProgressUI(data.total_completados, data.total_ejercicios, data.porcentaje);

                    // Iniciar temporizador de descanso automáticamente
                    startRestTimer(restSecs);

                    showToast('¡Ejercicio Completado!', `Descansando ${restSecs}s. Datos guardados en tiempo real.`);
                }
            } catch (err) {
                console.error(err);
            }
        } else {
            // Desmarcar
            try {
                const response = await fetch(desmarcarUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        nombre_ejercicio: exerciseName,
                        id_rutina: routineId || null
                    })
                });

                const data = await response.json();

                if (data.success) {
                    card.classList.add('bg-white', 'border-slate-100', 'hover:border-brand-200');
                    card.classList.remove('bg-emerald-50/60', 'border-emerald-300', 'shadow-sm');
                    title.classList.remove('line-through', 'text-slate-500');

                    btn.classList.add('bg-slate-100', 'text-slate-700', 'hover:bg-brand-600', 'hover:text-white');
                    btn.classList.remove('bg-emerald-600', 'text-white', 'hover:bg-emerald-700');
                    icon.innerText = '○';
                    btnText.innerText = 'Marcar Completado';

                    updateProgressUI(data.total_completados, data.total_ejercicios, data.porcentaje);
                    showToast('Ejercicio Desmarcado', 'Progreso actualizado.');
                }
            } catch (err) {
                console.error(err);
            }
        }
    }

    function updateProgressUI(completados, total, porcentaje) {
        const label = document.getElementById('label-progreso');
        const bar = document.getElementById('bar-progreso');
        if (label) {
            label.innerText = `${completados} de ${total} ejercicios (${porcentaje}%)`;
        }
        if (bar) {
            bar.style.width = `${porcentaje}%`;
        }
    }
</script>
@endpush
