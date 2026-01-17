@extends('layouts.app')

@section('content')
    <div class="grid gap-6 lg:grid-cols-[2fr_1fr]">
        <div class="card">
            <h1 class="text-2xl font-semibold">Scan Absensi</h1>
            <p class="mt-2 text-sm text-slate-500">Scan QR lewat kamera, atau gunakan input manual untuk barcode NIS.</p>

            <div class="mt-4 flex flex-wrap gap-3">
                <button
                    id="start-camera"
                    class="btn-dark"
                    type="button"
                >
                    Aktifkan Kamera
                </button>
                <button
                    id="stop-camera"
                    class="btn-ghost"
                    type="button"
                    disabled
                >
                    Matikan Kamera
                </button>
            </div>

            <div class="mt-4 rounded-lg border border-dashed border-slate-200 p-4">
                <div id="qr-reader" class="mx-auto max-w-md"></div>
                <p class="mt-3 text-xs text-slate-500">Pastikan izin kamera aktif di browser.</p>
            </div>

            <form id="scan-form" class="mt-6 space-y-4">
                <div>
                    <label class="text-sm font-semibold" for="barcode">Barcode / NIS</label>
                    <input
                        class="mt-2 w-full rounded-lg border border-slate-200 px-4 py-3 text-lg outline-none focus:border-amber-400 focus:ring-2 focus:ring-amber-100"
                        id="barcode"
                        name="barcode"
                        type="text"
                        autocomplete="off"
                        placeholder="Scan di sini"
                        autofocus
                    >
                </div>
                <button
                    class="w-full rounded-lg bg-amber-500 px-4 py-3 font-semibold text-white hover:bg-amber-600"
                    type="submit"
                >
                    Simpan Absensi
                </button>
            </form>

            <div class="mt-6 border-t border-slate-100 pt-6">
                <h2 class="text-lg font-semibold">Absensi Manual</h2>
                <p class="mt-1 text-sm text-slate-500">Gunakan jika siswa lupa membawa kartu.</p>
                <form id="manual-form" class="mt-4 grid gap-3 md:grid-cols-3">
                    <div class="md:col-span-1">
                        <label class="text-sm font-semibold" for="manual_nis">NIS</label>
                        <input class="mt-1 form-input" id="manual_nis" name="nis" type="text" autocomplete="off">
                    </div>
                    <div>
                        <label class="text-sm font-semibold" for="manual_status">Status</label>
                        <select class="mt-1 form-input" id="manual_status" name="status">
                            <option value="hadir">Hadir</option>
                            <option value="sakit">Sakit</option>
                            <option value="izin">Izin</option>
                            <option value="alpha">Alpha</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-sm font-semibold" for="manual_notes">Catatan</label>
                        <input class="mt-1 form-input" id="manual_notes" name="notes" type="text" placeholder="Opsional">
                    </div>
                    <div class="md:col-span-3">
                        <button class="btn-dark" type="submit">
                            Simpan Manual
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <h2 class="text-lg font-semibold">Status Scan</h2>
            <div id="status-box" class="mt-4 rounded-lg border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">
                Menunggu scan berikutnya...
            </div>
            <div id="student-box" class="mt-4 text-sm text-slate-600"></div>
        </div>
    </div>

    <script>
        const input = document.getElementById('barcode');
        const form = document.getElementById('scan-form');
        const statusBox = document.getElementById('status-box');
        const studentBox = document.getElementById('student-box');
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const startButton = document.getElementById('start-camera');
        const stopButton = document.getElementById('stop-camera');
        const manualForm = document.getElementById('manual-form');
        const manualNis = document.getElementById('manual_nis');
        const manualStatus = document.getElementById('manual_status');
        const manualNotes = document.getElementById('manual_notes');
        const qrReader = document.getElementById('qr-reader');
        let qrScanner = null;
        let lastValue = '';
        let lastScanAt = 0;

        const beep = (success) => {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const oscillator = ctx.createOscillator();
            const gain = ctx.createGain();
            oscillator.frequency.value = success ? 880 : 220;
            oscillator.type = 'sine';
            gain.gain.value = 0.1;
            oscillator.connect(gain);
            gain.connect(ctx.destination);
            oscillator.start();
            oscillator.stop(ctx.currentTime + 0.15);
        };

        const setStatus = (type, message) => {
            const colors = {
                success: 'border-emerald-200 bg-emerald-50 text-emerald-700',
                error: 'border-rose-200 bg-rose-50 text-rose-700',
                info: 'border-blue-200 bg-blue-50 text-blue-700',
            };
            statusBox.className = `mt-4 rounded-lg border p-4 text-sm ${colors[type] || 'border-slate-200 bg-slate-50 text-slate-600'}`;
            statusBox.textContent = message;
        };

        const keepFocus = () => {
            if (document.activeElement !== input) {
                input.focus();
            }
        };

        setInterval(keepFocus, 500);

        const submitBarcode = async (barcode) => {
            const trimmed = barcode.trim();
            if (!trimmed) {
                return;
            }

            setStatus('info', 'Menyimpan absensi...');
            studentBox.textContent = '';

            try {
                const response = await fetch('{{ url('/scan') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': token,
                    },
                    body: JSON.stringify({ barcode: trimmed }),
                });

                const data = await response.json();
                if (response.ok) {
                    setStatus(data.status || 'success', data.message);
                    beep(true);
                } else {
                    setStatus('error', data.message || 'Gagal menyimpan absensi.');
                    beep(false);
                }

                if (data.student) {
                    studentBox.textContent = `${data.student.name} | ${data.student.nis} | ${data.student.class || '-'}`;
                }
            } catch (error) {
                setStatus('error', 'Koneksi gagal. Coba lagi.');
                beep(false);
            }

            input.value = '';
            input.focus();
        };

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            submitBarcode(input.value);
        });

        manualForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            const nis = manualNis.value.trim();
            if (!nis) {
                return;
            }

            setStatus('info', 'Menyimpan absensi manual...');
            studentBox.textContent = '';

            try {
                const response = await fetch('{{ url('/attendance/manual') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': token,
                    },
                    body: JSON.stringify({
                        nis,
                        status: manualStatus.value,
                        notes: manualNotes.value.trim(),
                    }),
                });

                const data = await response.json();
                if (response.ok) {
                    setStatus(data.status || 'success', data.message);
                    beep(true);
                } else {
                    setStatus('error', data.message || 'Gagal menyimpan absensi manual.');
                    beep(false);
                }

                if (data.student) {
                    studentBox.textContent = `${data.student.name} | ${data.student.nis} | ${data.student.class || '-'}`;
                }
            } catch (error) {
                setStatus('error', 'Koneksi gagal. Coba lagi.');
                beep(false);
            }

            manualNis.value = '';
            manualNotes.value = '';
            input.focus();
        });

        startButton.addEventListener('click', async () => {
            if (!qrReader) {
                setStatus('error', 'Area kamera tidak ditemukan. Refresh halaman.');
                return;
            }

            if (!window.Html5Qrcode) {
                setStatus('error', 'Library QR belum siap. Refresh halaman.');
                return;
            }

            setStatus('info', 'Meminta izin kamera...');
            startButton.disabled = true;
            stopButton.disabled = false;

            try {
                qrScanner = new Html5Qrcode('qr-reader');
                await qrScanner.start(
                    { facingMode: 'environment' },
                    { fps: 10, qrbox: 250 },
                    (decodedText) => {
                        const now = Date.now();
                        if (decodedText && (decodedText !== lastValue || now - lastScanAt > 2000)) {
                            lastValue = decodedText;
                            lastScanAt = now;
                            submitBarcode(decodedText);
                        }
                    }
                );
                setStatus('info', 'Kamera aktif. Arahkan QR ke area scan.');
            } catch (error) {
                const name = error && error.name ? error.name : 'UnknownError';
                const message = error && error.message ? error.message : 'Tidak dapat mengakses kamera.';
                setStatus('error', `Gagal mengaktifkan kamera: ${name}. ${message}`);
                startButton.disabled = false;
                stopButton.disabled = true;
            }
        });

        stopButton.addEventListener('click', async () => {
            if (qrScanner) {
                await qrScanner.stop();
                await qrScanner.clear();
                qrScanner = null;
            }
            setStatus('info', 'Kamera dimatikan.');
            startButton.disabled = false;
            stopButton.disabled = true;
        });
    </script>
@endsection
