document.addEventListener('DOMContentLoaded', () => {
    const btnGenerar = document.getElementById('btn-generar-qr');
    const qrContainer = document.getElementById('qr-container');
    const qrImage = document.getElementById('qr-image');
    const qrTimer = document.getElementById('qr-timer');
    const qrError = document.getElementById('qr-error');
    
    let timerInterval = null;

    if(btnGenerar) {
        btnGenerar.addEventListener('click', () => {
            btnGenerar.disabled = true;
            btnGenerar.classList.add('opacity-75', 'cursor-not-allowed');
            btnGenerar.textContent = "Generando...";
            qrError.classList.add('hidden');

            // Hacemos el fetch asíncrono
            fetch(window.generarQrUrl || '/generar-qr', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if(data.error) {
                    qrError.textContent = data.error;
                    qrError.classList.remove('hidden');
                    resetBtn();
                } else {
                    // Mostrar QR (usando api de google para crear qr desde token)
                    const qrUrl = `https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=${data.token}`;
                    qrImage.src = qrUrl;
                    
                    btnGenerar.classList.add('hidden');
                    qrContainer.classList.remove('hidden');
                    
                    startTimer(30); // 30 segundos de vigencia en la UI
                }
            })
            .catch(error => {
                qrError.textContent = "Error al conectar con el servidor.";
                qrError.classList.remove('hidden');
                resetBtn();
            });
        });
    }

    function resetBtn() {
        btnGenerar.disabled = false;
        btnGenerar.classList.remove('opacity-75', 'cursor-not-allowed');
        btnGenerar.textContent = "Generar QR de Ingreso";
    }

    function startTimer(duration) {
        let timer = duration;
        clearInterval(timerInterval);
        
        timerInterval = setInterval(function () {
            let seconds = parseInt(timer % 60, 10);
            seconds = seconds < 10 ? "0" + seconds : seconds;
            
            qrTimer.textContent = "Expira en: " + seconds + "s";
            
            if (--timer < 0) {
                clearInterval(timerInterval);
                qrContainer.classList.add('hidden');
                btnGenerar.classList.remove('hidden');
                resetBtn();
                // Opcionalmente hacer fetch para invalidar o simplemente expira el backend
            }
        }, 1000);
    }
});
