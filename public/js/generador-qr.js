document.addEventListener('DOMContentLoaded', () => {
    const btnGenerar = document.getElementById('btn-generar-qr');
    const btnRefrescar = document.getElementById('btn-refrescar-qr');
    const qrContainer = document.getElementById('qr-container');
    const qrPlaceholder = document.getElementById('qr-placeholder');
    const qrImage = document.getElementById('qr-image');
    const qrTimer = document.getElementById('qr-timer');
    const qrProgressRing = document.getElementById('qr-ring-bar');
    const qrShortCode = document.getElementById('qr-short-code');
    const qrActionBadge = document.getElementById('qr-action-badge');
    const qrError = document.getElementById('qr-error');

    let timerInterval = null;
    let totalDuration = 60;

    async function solicitarPaseQR() {
        const activeBtn = btnGenerar || btnRefrescar;
        if (activeBtn) {
            activeBtn.disabled = true;
            activeBtn.classList.add('opacity-75', 'cursor-not-allowed');
        }
        if (btnGenerar) {
            btnGenerar.innerHTML = '<span class="material-symbols-outlined text-[18px] animate-spin">progress_activity</span><span>Generando Pase Seguro...</span>';
        }
        if (qrError) {
            qrError.classList.add('hidden');
            qrError.textContent = '';
        }

        try {
            const response = await fetch(window.generarQrUrl || '/generar-qr', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json();

            if (!response.ok || data.error) {
                throw new Error(data.error || 'No se pudo generar el pase QR.');
            }

            const qrUrl = `https://api.qrserver.com/v1/create-qr-code/?size=260x260&margin=6&color=1D1A23&bgcolor=FFFFFF&data=${encodeURIComponent(data.token)}`;
            if (qrImage) {
                qrImage.src = qrUrl;
            }
            if (qrShortCode && data.codigo_corto) {
                qrShortCode.textContent = data.codigo_corto;
            }
            if (qrActionBadge) {
                const esSalida = data.accion_sugerida === 'salida';
                qrActionBadge.textContent = esSalida ? 'Pase QR de Salida' : 'Pase QR de Entrada';
                qrActionBadge.className = esSalida
                    ? 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-[#FFEEDE] text-[#472A00]'
                    : 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-[#C8EAD7] text-[#003826]';
            }

            if (qrPlaceholder) qrPlaceholder.classList.add('hidden');
            if (btnGenerar) btnGenerar.classList.add('hidden');
            if (qrContainer) qrContainer.classList.remove('hidden');

            totalDuration = Number(data.expira_en_segundos || 60);
            iniciarTemporizador(totalDuration);
        } catch (error) {
            if (qrError) {
                qrError.textContent = error.message || 'Error al conectar con el servidor.';
                qrError.classList.remove('hidden');
            }
            resetearBoton();
        } finally {
            if (btnRefrescar) {
                btnRefrescar.disabled = false;
                btnRefrescar.classList.remove('opacity-75', 'cursor-not-allowed');
            }
        }
    }

    function resetearBoton() {
        if (!btnGenerar) return;
        btnGenerar.disabled = false;
        btnGenerar.classList.remove('opacity-75', 'cursor-not-allowed');
        btnGenerar.innerHTML = '<span class="material-symbols-outlined text-[20px]">qr_code_2</span><span>Generar Nuevo Pase QR</span>';
    }

    function iniciarTemporizador(segundos) {
        let restante = segundos;
        clearInterval(timerInterval);
        actualizarVisualTemporizador(restante);

        timerInterval = setInterval(() => {
            restante--;
            actualizarVisualTemporizador(Math.max(0, restante));

            if (restante <= 0) {
                clearInterval(timerInterval);
                if (qrContainer) qrContainer.classList.add('hidden');
                if (qrPlaceholder) qrPlaceholder.classList.remove('hidden');
                if (btnGenerar) {
                    btnGenerar.classList.remove('hidden');
                    resetearBoton();
                }
            }
        }, 1000);
    }

    function actualizarVisualTemporizador(segundos) {
        const s = String(segundos).padStart(2, '0');
        if (qrTimer) {
            qrTimer.textContent = `Expira en ${s}s`;
        }
        if (qrProgressRing) {
            const pct = Math.max(0, Math.min(100, (segundos / totalDuration) * 100));
            qrProgressRing.style.width = `${pct}%`;
            if (segundos <= 10) {
                qrProgressRing.classList.remove('bg-[#5B21B6]', 'bg-[#0D6E4F]');
                qrProgressRing.classList.add('bg-[#F59E0B]');
            } else {
                qrProgressRing.classList.remove('bg-[#F59E0B]');
                qrProgressRing.classList.add('bg-[#0D6E4F]');
            }
        }
    }

    if (btnGenerar) {
        btnGenerar.addEventListener('click', solicitarPaseQR);
    }
    if (btnRefrescar) {
        btnRefrescar.addEventListener('click', solicitarPaseQR);
    }
});
