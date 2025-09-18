import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', function () {

    // --- Bagian Jam Digital ---
    const timeEl = document.getElementById('live-time');
    const dateEl = document.getElementById('live-date');

    if (timeEl && dateEl) {
        function updateLiveClock() {
            const now = new Date();
            const padZero = num => num.toString().padStart(2, '0');
            timeEl.textContent = `${padZero(now.getHours())}:${padZero(now.getMinutes())}:${padZero(now.getSeconds())}`;
            const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            dateEl.textContent = now.toLocaleDateString('id-ID', dateOptions);
        }
        setInterval(updateLiveClock, 1000);
        updateLiveClock();
    }

    // --- Bagian Inti Laravel Echo ---
    const inputKaryawanId = document.getElementById('karyawan_id');
    const scanForm = document.getElementById('scan-form');
    const actionInput = document.getElementById('action-input');
    const statusDisplay = document.getElementById('status-display');
    const statusText = document.getElementById('status-text');

    if (scanForm && actionInput && statusText) {
        console.log('Mendengarkan event broadcast di channel scan-kehadiran...');
        
        const statusModes = {
            'masuk': { text: 'MASUK', bgColor: 'bg-emerald-100', textColor: 'text-emerald-600' },
            'istirahat': { text: 'ISTIRAHAT', bgColor: 'bg-blue-100', textColor: 'text-blue-600' },
            'kembali': { text: 'KEMBALI', bgColor: 'bg-yellow-100', textColor: 'text-yellow-600' },
            'pulang': { text: 'PULANG', bgColor: 'bg-orange-100', textColor: 'text-orange-600' }
        };

        // Ganti 'rfid-scan' dan '.RfidScanned' jika nama channel/event Anda berbeda
        window.Echo.channel('scan-kehadiran')
            .listen('.RfidScanned', (e) => {
                console.log('Data diterima dari Pusher:', e);

                // 1. Perbarui tampilan status di halaman
                const mode = statusModes[e.action] || statusModes['masuk'];
                statusText.textContent = mode.text;
                statusText.className = `text-3xl font-bold ${mode.textColor}`;
                statusDisplay.className = `mb-6 p-4 rounded-lg transition-all duration-300 ${mode.bgColor}`;
                
                // 2. Isi form dengan data dari Arduino
                inputKaryawanId.value = e.karyawan_id;
                actionInput.value = e.action;
                
                // 3. Kirim form secara otomatis
                setTimeout(() => {
                    scanForm.submit();
                }, 500); // Jeda 0.5 detik agar pengguna sempat melihat perubahan
            });
    }
});
