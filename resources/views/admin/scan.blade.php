@extends('layouts.admin')

@section('title', 'Scanner Tiket Masuk - Admin Yogya Grand Karawang')
@section('page_title', 'Scanner QR Code Tiket Masuk')

@push('styles')
<style>
    /* Laser line animation across targeting box */
    @keyframes scannerLaser {
        0% { top: 4%; }
        50% { top: 94%; }
        100% { top: 4%; }
    }
    .animate-scanner-laser {
        position: absolute;
        left: 5%;
        right: 5%;
        height: 3px;
        background: #009640;
        box-shadow: none;
        border-radius: 0;
        animation: scannerLaser 2.2s infinite ease-in-out;
        z-index: 15;
    }

    /* Video element filling inside html5-qrcode container */
    #reader {
        width: 100% !important;
        height: 100% !important;
        border: none !important;
        position: relative;
        overflow: hidden;
    }
    #reader video {
        width: 100% !important;
        height: 100% !important;
        object-fit: cover !important;
    }
    #reader canvas {
        display: none !important;
    }
    #reader div {
        border: none !important;
    }

    /* True Fullscreen Viewport Mode */
    .scanner-is-fullscreen {
        position: fixed !important;
        inset: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        max-width: 100vw !important;
        max-height: 100vh !important;
        z-index: 99999 !important;
        border-radius: 0 !important;
        margin: 0 !important;
    }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto space-y-4">

    <!-- Header Description Bar (Compact) -->
    <div class="bg-white rounded-lg p-3.5 sm:p-4 border border-gray-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2.5">
        <div>
            <h2 class="font-semibold text-gray-900 text-sm sm:text-base flex items-center gap-2">
                <i class="fa-solid fa-qrcode"></i>
                <span>Meja Registrasi & Pintu Masuk (Entrance)</span>
            </h2>
            <p class="text-xs text-gray-500">Scan QR Code tiket peserta untuk check-in instan dan update kehadiran real-time.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 bg-green-100 text-green-800 px-2 py-0.5 rounded-md text-xs font-semibold">
                <span class="w-2 h-2 rounded-full bg-yogya-green"></span>
                <span>Mode Siap Scan</span>
            </span>
        </div>
    </div>

    <!-- Hidden Native File & Camera Inputs -->
    <input type="file" id="camera_file_input" accept="image/*" capture="environment" class="hidden" onchange="handleFileScan(this)">
    <input type="file" id="gallery_file_input" accept="image/*" class="hidden" onchange="handleFileScan(this)">

    <!-- MAIN SCANNER CONTAINER (FULL SCREEN VIEWPORT, SOLID OVERLAYS) -->
    <div id="scanner_container" class="relative w-full h-[72vh] sm:h-[78vh] md:h-[620px] bg-gray-900 rounded-lg overflow-hidden border border-gray-800">

        <!-- 1. Video Element Viewport -->
        <div id="reader" class="w-full h-full bg-gray-900"></div>

        <!-- 2. Floating Top Header Overlay (WIB Clock) -->
        <div class="absolute top-3 inset-x-3 z-30 flex items-center justify-between gap-2 pointer-events-none">
            <!-- Left: Live Indicator -->
            <div class="pointer-events-auto flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-gray-900 border border-gray-700 text-white text-xs font-semibold">
                <span class="w-2 h-2 rounded-full bg-yogya-green"></span>
                <span class="hidden xs:inline">SCANNER</span>
                <span class="text-yogya-green text-[10px] font-mono">LIVE</span>
            </div>

            <!-- Center: Realtime WIB Clock -->
            <div class="pointer-events-auto flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-gray-900 border border-gray-700 text-yogya-yellow font-mono font-semibold text-xs">
                <i class="fa-regular fa-clock text-xs"></i>
                <span id="live_clock_wib">--:--:-- WIB</span>
            </div>

            <!-- Right: Action Buttons (Flip Camera & Fullscreen Toggle) -->
            <div class="pointer-events-auto flex items-center gap-1.5">
                <button type="button" id="switch_cam_btn" onclick="switchCameraNext()" title="Ganti Kamera"
                        class="w-8 h-8 rounded-md bg-gray-900 border border-gray-700 text-white hover:text-yogya-yellow flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-camera-rotate text-xs"></i>
                </button>
                <button type="button" id="fullscreen_toggle_btn" onclick="toggleScannerFullscreen()" title="Layar Penuh"
                        class="h-8 px-2.5 rounded-md bg-gray-900 border border-gray-700 text-white hover:text-yogya-yellow flex items-center gap-1.5 text-xs font-semibold transition-colors">
                    <i id="fullscreen_icon" class="fa-solid fa-expand text-xs"></i>
                    <span id="fullscreen_label" class="hidden sm:inline text-[11px]">Layar Penuh</span>
                </button>
            </div>
        </div>

        <!-- 3. Targeting Reticle in Center (Yellow Box with Laser) -->
        <div id="scan_reticle" class="absolute inset-0 flex items-center justify-center pointer-events-none z-20 p-4">
            <div class="relative w-60 h-60 sm:w-72 sm:h-72 border-2 border-yogya-yellow rounded-lg overflow-hidden flex items-center justify-center">
                <!-- Moving Laser Line -->
                <div class="animate-scanner-laser"></div>

                <!-- Corner Accents -->
                <div class="absolute top-2 left-2 w-4 h-4 border-t-2 border-l-2 border-white pointer-events-none"></div>
                <div class="absolute top-2 right-2 w-4 h-4 border-t-2 border-r-2 border-white pointer-events-none"></div>
                <div class="absolute bottom-2 left-2 w-4 h-4 border-b-2 border-l-2 border-white pointer-events-none"></div>
                <div class="absolute bottom-2 right-2 w-4 h-4 border-b-2 border-r-2 border-white pointer-events-none"></div>

                <div class="px-3 py-1 bg-gray-900 rounded-md text-[10px] font-semibold text-white text-center pointer-events-none">
                    Arahkan QR Tiket
                </div>
            </div>
        </div>

        <!-- Camera Off / Blocked Fallback Overlay -->
        <div id="camera_off_overlay" class="hidden absolute inset-0 bg-gray-900 text-white p-6 flex flex-col items-center justify-center text-center space-y-3 z-25">
            <div class="w-16 h-16 rounded-lg bg-gray-800 border border-gray-700 text-yogya-green flex items-center justify-center text-3xl">
                <i class="fa-solid fa-camera"></i>
            </div>
            <div>
                <div class="font-semibold text-base text-white">Kamera HP Siap Digunakan</div>
                <p class="text-xs text-gray-400 mt-1 max-w-xs">Tekan tombol hijau di bawah untuk memotret QR Code tiket peserta secara instan.</p>
            </div>
            <button type="button" onclick="document.getElementById('camera_file_input').click()" class="bg-yogya-green hover:bg-yogya-greendark text-white px-4 py-2 rounded-md font-semibold text-sm flex items-center gap-2 transition-colors">
                <i class="fa-solid fa-camera"></i> Buka Kamera & Foto QR
            </button>
        </div>

        <!-- 4. Floating Bottom Overlay (Result & Controls) -->
        <div class="absolute bottom-3 inset-x-3 z-30 pointer-events-none space-y-2">
            <!-- Dynamic Result Card -->
            <div id="result_floating_box" class="pointer-events-auto transition-colors bg-gray-900 border border-gray-700 rounded-lg p-3 sm:p-3.5 text-white">
                <div id="result_content" class="flex items-center justify-between gap-2.5">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-9 h-9 rounded-md bg-gray-800 flex items-center justify-center text-yogya-yellow flex-shrink-0">
                            <i class="fa-solid fa-qrcode text-base"></i>
                        </div>
                        <div class="truncate">
                            <div class="text-xs font-semibold text-white truncate">Siap Memindai Tiket</div>
                            <div class="text-[10px] text-gray-300 truncate">Arahkan kamera ke QR Code peserta</div>
                        </div>
                    </div>
                    <button type="button" onclick="openManualModal()" class="px-3 py-1.5 rounded-md bg-white hover:bg-gray-50 border border-gray-300 text-gray-700 text-[11px] font-semibold transition-colors flex items-center gap-1.5 flex-shrink-0">
                        <i class="fa-solid fa-keyboard text-xs"></i>
                        <span>Input Manual</span>
                    </button>
                </div>
                <!-- Countdown Bar for auto-dismissing results -->
                <div id="result_timer_bar" class="hidden w-full h-1 bg-gray-700 rounded-sm mt-2.5 overflow-hidden">
                    <div id="result_timer_fill" class="h-full bg-white transition-all ease-linear"></div>
                </div>
            </div>

            <!-- Quick Action Floating Buttons -->
            <div class="pointer-events-auto flex items-center gap-2">
                <button type="button" onclick="document.getElementById('camera_file_input').click()"
                        class="flex-1 bg-yogya-green hover:bg-yogya-greendark text-white py-2.5 px-3 rounded-md text-xs font-semibold flex items-center justify-center gap-1.5 transition-colors">
                    <i class="fa-solid fa-camera text-sm"></i>
                    <span>Foto Kamera HP</span>
                </button>
                <button type="button" onclick="document.getElementById('gallery_file_input').click()"
                        class="bg-gray-900 hover:bg-gray-800 text-white p-2.5 rounded-md text-xs font-semibold border border-gray-700 flex items-center justify-center transition-colors"
                        title="Upload Gambar/Galeri">
                    <i class="fa-solid fa-image text-sm"></i>
                </button>
                <button type="button" id="toggle_cam_btn" onclick="toggleCamera()"
                        class="bg-gray-900 hover:bg-gray-800 text-white p-2.5 rounded-md text-xs font-semibold border border-gray-700 flex items-center justify-center transition-colors"
                        title="Nyalakan / Matikan Live Video">
                    <i id="cam_icon" class="fa-solid fa-video text-sm text-yogya-green"></i>
                </button>
            </div>
        </div>

    </div>

    <!-- RECENT CHECK-INS SECTION (Below Camera in normal mode) -->
    <div class="bg-white rounded-lg border border-gray-200 p-4 sm:p-5">
        <div class="flex items-center justify-between mb-3">
            <h4 class="font-semibold text-gray-900 text-xs flex items-center gap-2">
                <i class="fa-solid fa-clock-rotate-left"></i>
                <span>Riwayat Scan Sesi Ini</span>
            </h4>
            <span class="text-[10px] text-gray-400 font-mono">Format Waktu: WIB</span>
        </div>
        <div id="recent_scans_list" class="space-y-2 text-xs">
            <div class="text-gray-500 italic text-[11px] text-center py-4 bg-gray-50 rounded-md border border-gray-200">
                Belum ada tiket yang di-scan pada sesi ini.
            </div>
        </div>
    </div>

</div>

<!-- Manual Code Input Modal -->
<div id="manual_input_modal" class="hidden fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg max-w-sm w-full overflow-hidden border border-gray-200 p-5 space-y-4">
        <div class="flex items-center justify-between pb-2 border-b border-gray-100">
            <h3 class="font-semibold text-sm text-gray-900 flex items-center gap-2">
                <i class="fa-solid fa-keyboard"></i>
                <span>Input Manual Kode Tiket</span>
            </h3>
            <button type="button" onclick="closeManualModal()" class="text-gray-400 hover:text-gray-700">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>
        <p class="text-xs text-gray-500">Ketik kode registrasi pada tiket peserta jika QR Code rusak atau buram.</p>
        <form onsubmit="event.preventDefault(); submitManualCode();" class="space-y-3">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kode Tiket</label>
                <input type="text" id="manual_code_input" placeholder="Contoh: YKR-KPOP-001"
                       class="w-full uppercase font-mono px-3 py-2 border border-gray-300 rounded-md text-sm font-semibold focus:outline-none focus:border-yogya-red">
            </div>
            <div class="flex gap-2 pt-1">
                <button type="button" onclick="closeManualModal()" class="flex-1 bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 py-2 rounded-md text-sm font-semibold transition-colors">
                    Batal
                </button>
                <button type="submit" class="flex-1 bg-yogya-green hover:bg-yogya-greendark text-white py-2 rounded-md text-sm font-semibold transition-colors">
                    Verifikasi Tiket
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<!-- HTML5 QR Code Scanner Library -->
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<script>
    let html5QrCode = null;
    let isScanning = false;
    let lastScannedCode = '';
    let lastScanTime = 0;
    let availableCameras = [];
    let currentCamIndex = 0;
    let isFullscreenMode = false;
    let resultDismissTimeout = null;
    let resultTimerInterval = null;

    // --- 1. Realtime WIB Live Clock ---
    function updateLiveClock() {
        try {
            const now = new Date();
            const formatter = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false
            });
            const timeStr = formatter.format(now).replace(/\./g, ':');
            const el = document.getElementById('live_clock_wib');
            if (el) el.textContent = `${timeStr} WIB`;
        } catch(e) {
            console.warn("Live clock error:", e);
        }
    }
    setInterval(updateLiveClock, 1000);
    updateLiveClock();

    // --- 2. Fullscreen Toggle (Edge-to-edge scanner) ---
    function toggleScannerFullscreen() {
        const container = document.getElementById('scanner_container');
        const icon = document.getElementById('fullscreen_icon');
        const label = document.getElementById('fullscreen_label');

        if (!isFullscreenMode) {
            // Enter fullscreen
            isFullscreenMode = true;
            container.classList.add('scanner-is-fullscreen');
            if (icon) {
                icon.className = 'fa-solid fa-compress text-xs';
            }
            if (label) {
                label.textContent = 'Keluar';
            }

            if (container.requestFullscreen) {
                container.requestFullscreen().catch(() => {});
            } else if (container.webkitRequestFullscreen) {
                container.webkitRequestFullscreen();
            }
            document.body.classList.add('overflow-hidden');
        } else {
            // Exit fullscreen
            exitScannerFullscreen();
        }
    }

    function exitScannerFullscreen() {
        const container = document.getElementById('scanner_container');
        const icon = document.getElementById('fullscreen_icon');
        const label = document.getElementById('fullscreen_label');

        isFullscreenMode = false;
        container.classList.remove('scanner-is-fullscreen');
        if (icon) {
            icon.className = 'fa-solid fa-expand text-xs';
        }
        if (label) {
            label.textContent = 'Layar Penuh';
        }

        if (document.fullscreenElement && document.exitFullscreen) {
            document.exitFullscreen().catch(() => {});
        } else if (document.webkitFullscreenElement && document.webkitExitFullscreen) {
            document.webkitExitFullscreen();
        }
        document.body.classList.remove('overflow-hidden');
    }

    document.addEventListener('fullscreenchange', () => {
        if (!document.fullscreenElement && isFullscreenMode) {
            exitScannerFullscreen();
        }
    });

    // --- 3. Web Audio Feedback Synthesizer ---
    function playAudio(type) {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.connect(gain);
            gain.connect(ctx.destination);

            if (type === 'success') {
                osc.type = 'sine';
                osc.frequency.setValueAtTime(587.33, ctx.currentTime);
                osc.frequency.setValueAtTime(880, ctx.currentTime + 0.1);
                gain.gain.setValueAtTime(0.3, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.35);
                osc.start();
                osc.stop(ctx.currentTime + 0.35);
            } else if (type === 'warning') {
                osc.type = 'sawtooth';
                osc.frequency.setValueAtTime(240, ctx.currentTime);
                osc.frequency.setValueAtTime(160, ctx.currentTime + 0.15);
                gain.gain.setValueAtTime(0.3, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.4);
                osc.start();
                osc.stop(ctx.currentTime + 0.4);
            } else {
                osc.type = 'triangle';
                osc.frequency.setValueAtTime(150, ctx.currentTime);
                gain.gain.setValueAtTime(0.3, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.3);
                osc.start();
                osc.stop(ctx.currentTime + 0.3);
            }
        } catch(e) {
            console.log('Audio not supported:', e);
        }
    }

    // --- 4. QR Code Scanning Event ---
    function onScanSuccess(decodedText) {
        const now = Date.now();
        // Prevent rapid duplicate fire within 2.5s for same code
        if (decodedText === lastScannedCode && (now - lastScanTime) < 2500) {
            return;
        }
        lastScannedCode = decodedText;
        lastScanTime = now;

        processCheckIn(decodedText);
    }

    // --- 5. File / Native Camera Snapshot Processing ---
    async function handleFileScan(input) {
        if (!input.files || input.files.length === 0) return;
        const file = input.files[0];

        renderFloatingLoading('Membaca QR Code Foto...');

        try {
            if (!html5QrCode) {
                html5QrCode = new Html5Qrcode("reader");
            }
            const decodedText = await html5QrCode.scanFile(file, true);
            onScanSuccess(decodedText);
        } catch (err) {
            console.error("Scan file error:", err);
            renderFloatingError('QR Code Tidak Terdeteksi', 'Pastikan foto QR tiket terang & jelas. Silakan coba lagi.');
            playAudio('warning');
        } finally {
            input.value = '';
        }
    }

    // --- 6. Manual Ticket Code Modal ---
    function openManualModal() {
        document.getElementById('manual_input_modal').classList.remove('hidden');
        setTimeout(() => document.getElementById('manual_code_input').focus(), 100);
    }

    function closeManualModal() {
        document.getElementById('manual_input_modal').classList.add('hidden');
    }

    function submitManualCode() {
        const codeInput = document.getElementById('manual_code_input');
        const code = codeInput.value.trim();
        if (code) {
            closeManualModal();
            processCheckIn(code);
            codeInput.value = '';
        }
    }

    // --- 7. Server Check-In API Request ---
    async function processCheckIn(code) {
        renderFloatingLoading(`Memeriksa tiket [${code}]...`);

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const res = await fetch('/api/checkin', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ reg_code: code })
            });

            const data = await res.json();
            displayResult(data, code);
        } catch(err) {
            renderFloatingError('Gagal Menghubungi Server', err.message);
            playAudio('error');
        }
    }

    // --- 8. Floating Result Display ---
    function displayResult(res, code) {
        const box = document.getElementById('result_floating_box');
        const content = document.getElementById('result_content');
        const timerBar = document.getElementById('result_timer_bar');
        const timerFill = document.getElementById('result_timer_fill');

        clearTimeout(resultDismissTimeout);
        clearInterval(resultTimerInterval);

        if (res.status === 'SUCCESS') {
            playAudio('success');
            box.className = "pointer-events-auto transition-colors bg-yogya-green rounded-lg p-3.5 text-white";
            content.innerHTML = `
                <div class="flex items-center gap-3 w-full">
                    <div class="w-11 h-11 rounded-md bg-white text-yogya-green flex items-center justify-center text-2xl flex-shrink-0">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="bg-white text-gray-900 text-[10px] font-semibold px-2 py-0.5 rounded-md">CHECK-IN BERHASIL</span>
                            <span class="text-xs font-mono font-semibold text-white">${res.data.checked_in_at}</span>
                        </div>
                        <div class="text-sm sm:text-base font-semibold truncate mt-0.5 text-white">${res.data.participant_name}</div>
                        <div class="text-[11px] text-white truncate">${res.data.reg_code} • ${res.data.event_title}</div>
                    </div>
                </div>
            `;
            addRecentScan(res.data.participant_name, res.data.reg_code, res.data.checked_in_at, 'SUCCESS');
            startAutoDismiss(4000);
        } else if (res.status === 'ALREADY_CHECKED_IN') {
            playAudio('warning');
            box.className = "pointer-events-auto transition-colors bg-yogya-orange rounded-lg p-3.5 text-gray-900";
            content.innerHTML = `
                <div class="flex items-center gap-3 w-full">
                    <div class="w-11 h-11 rounded-md bg-white text-yogya-orange flex items-center justify-center text-2xl flex-shrink-0">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <span class="bg-white text-gray-900 text-[10px] font-semibold px-2 py-0.5 rounded-md">SUDAH CHECK-IN</span>
                        <div class="text-sm sm:text-base font-semibold truncate mt-0.5 text-gray-900">${res.data.participant_name}</div>
                        <div class="text-[11px] text-gray-900">Tercatat masuk: <strong>${res.data.checked_in_at}</strong></div>
                    </div>
                </div>
            `;
            addRecentScan(res.data.participant_name, res.data.reg_code, res.data.checked_in_at, 'ALREADY');
            startAutoDismiss(4500);
        } else if (res.status === 'UNPAID') {
            playAudio('warning');
            box.className = "pointer-events-auto transition-colors bg-yogya-red rounded-lg p-3.5 text-white";
            content.innerHTML = `
                <div class="flex items-center gap-3 w-full">
                    <div class="w-11 h-11 rounded-md bg-white text-yogya-red flex items-center justify-center text-2xl flex-shrink-0">
                        <i class="fa-solid fa-hand"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <span class="bg-white text-gray-900 text-[10px] font-semibold px-2 py-0.5 rounded-md">TIKET BELUM LUNAS</span>
                        <div class="text-sm sm:text-base font-semibold truncate mt-0.5 text-white">${res.data.participant_name}</div>
                        <div class="text-[11px] text-white">Biaya: <strong>${res.data.price}</strong> • Belum Diverifikasi</div>
                    </div>
                </div>
            `;
            addRecentScan(res.data.participant_name, res.data.reg_code, 'Belum Lunas', 'UNPAID');
            startAutoDismiss(5000);
        } else {
            playAudio('error');
            box.className = "pointer-events-auto transition-colors bg-yogya-red rounded-lg p-3.5 text-white";
            content.innerHTML = `
                <div class="flex items-center gap-3 w-full">
                    <div class="w-11 h-11 rounded-md bg-white text-yogya-red flex items-center justify-center text-2xl flex-shrink-0">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <span class="bg-white text-gray-900 text-[10px] font-semibold px-2 py-0.5 rounded-md">${res.status === 'ARCHIVED' ? 'ACARA DIARSIPKAN' : 'TIKET TIDAK DITEMUKAN'}</span>
                        <div class="text-xs font-semibold text-white mt-1">${res.message}</div>
                    </div>
                </div>
            `;
            startAutoDismiss(4000);
        }
    }

    function renderFloatingLoading(msg) {
        const box = document.getElementById('result_floating_box');
        const content = document.getElementById('result_content');
        box.className = "pointer-events-auto transition-colors bg-gray-900 border border-gray-700 rounded-lg p-3 text-white";
        content.innerHTML = `
            <div class="flex items-center gap-3 w-full">
                <div class="animate-spin text-xl text-yogya-yellow"><i class="fa-solid fa-spinner"></i></div>
                <div class="text-xs font-semibold text-white">${msg}</div>
            </div>
        `;
    }

    function renderFloatingError(title, desc) {
        const box = document.getElementById('result_floating_box');
        const content = document.getElementById('result_content');
        box.className = "pointer-events-auto transition-colors bg-yogya-red rounded-lg p-3 text-white";
        content.innerHTML = `
            <div class="flex items-center gap-2.5 w-full">
                <i class="fa-solid fa-triangle-exclamation text-yogya-yellow text-lg"></i>
                <div class="flex-1 min-w-0">
                    <div class="text-xs font-semibold text-white">${title}</div>
                    <div class="text-[10px] text-white truncate">${desc}</div>
                </div>
            </div>
        `;
        startAutoDismiss(4000);
    }

    function resetFloatingBox() {
        const box = document.getElementById('result_floating_box');
        const content = document.getElementById('result_content');
        const timerBar = document.getElementById('result_timer_bar');
        if (timerBar) timerBar.classList.add('hidden');

        box.className = "pointer-events-auto transition-colors bg-gray-900 border border-gray-700 rounded-lg p-3 sm:p-3.5 text-white";
        content.innerHTML = `
            <div class="flex items-center justify-between gap-2.5 w-full">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-9 h-9 rounded-md bg-gray-800 flex items-center justify-center text-yogya-yellow flex-shrink-0">
                        <i class="fa-solid fa-qrcode text-base"></i>
                    </div>
                    <div class="truncate">
                        <div class="text-xs font-semibold text-white truncate">Siap Memindai Tiket</div>
                        <div class="text-[10px] text-gray-300 truncate">Arahkan kamera ke QR Code peserta</div>
                    </div>
                </div>
                <button type="button" onclick="openManualModal()" class="px-3 py-1.5 rounded-md bg-white hover:bg-gray-50 border border-gray-300 text-gray-700 text-[11px] font-semibold transition-colors flex items-center gap-1.5 flex-shrink-0">
                    <i class="fa-solid fa-keyboard text-xs"></i>
                    <span>Input Manual</span>
                </button>
            </div>
        `;
    }

    function startAutoDismiss(durationMs) {
        const timerBar = document.getElementById('result_timer_bar');
        const timerFill = document.getElementById('result_timer_fill');
        if (timerBar && timerFill) {
            timerBar.classList.remove('hidden');
            timerFill.style.width = '100%';
            timerFill.style.transitionDuration = '0ms';

            setTimeout(() => {
                timerFill.style.transitionDuration = `${durationMs}ms`;
                timerFill.style.width = '0%';
            }, 50);
        }

        clearTimeout(resultDismissTimeout);
        resultDismissTimeout = setTimeout(() => {
            resetFloatingBox();
        }, durationMs);
    }

    // --- 9. Riwayat Scan Sesi Ini (Strictly WIB) ---
    function addRecentScan(name, code, timeStr, type) {
        const list = document.getElementById('recent_scans_list');
        if (list.querySelector('div.italic')) {
            list.innerHTML = '';
        }

        const colorClass = type === 'SUCCESS' ? 'text-green-800 bg-green-50 border-green-200' : (type === 'ALREADY' ? 'text-orange-800 bg-orange-50 border-orange-200' : 'text-red-800 bg-red-50 border-red-200');
        const iconClass = type === 'SUCCESS' ? 'fa-check' : (type === 'ALREADY' ? 'fa-triangle-exclamation' : 'fa-hand');

        // Ensure timeStr has WIB suffix
        let finalTime = timeStr || '';
        if (finalTime && !finalTime.includes('WIB')) {
            finalTime += ' WIB';
        }

        const item = document.createElement('div');
        item.className = `p-3 rounded-md border flex items-center justify-between gap-3 ${colorClass}`;
        item.innerHTML = `
            <div class="min-w-0">
                <div class="font-bold text-gray-900 text-xs sm:text-sm truncate">${name}</div>
                <div class="font-mono text-[10px] text-gray-500">${code}</div>
            </div>
            <div class="font-bold text-xs flex items-center gap-1.5 flex-shrink-0 font-mono">
                <i class="fa-solid ${iconClass}"></i>
                <span>${finalTime}</span>
            </div>
        `;
        list.prepend(item);
    }

    // --- 10. Camera Stream Controller & Switcher ---
    function startCamera() {
        if (!html5QrCode) {
            html5QrCode = new Html5Qrcode("reader");
        }
        const config = { fps: 15, qrbox: { width: 260, height: 260 } };

        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            document.getElementById('camera_off_overlay')?.classList.remove('hidden');
            return;
        }

        Html5Qrcode.getCameras().then(cameras => {
            if (cameras && cameras.length > 0) {
                availableCameras = cameras;

                // Prefer environment / rear camera
                let rearIndex = cameras.findIndex(c =>
                    c.label.toLowerCase().includes('back') ||
                    c.label.toLowerCase().includes('rear') ||
                    c.label.toLowerCase().includes('environment') ||
                    c.label.toLowerCase().includes('belakang')
                );

                currentCamIndex = rearIndex !== -1 ? rearIndex : (cameras.length - 1);
                const targetCamera = cameras[currentCamIndex];

                html5QrCode.start(targetCamera.id, config, onScanSuccess)
                    .then(() => {
                        isScanning = true;
                        updateCamUI(true);
                    })
                    .catch(() => {
                        startWithFacingMode(config);
                    });
            } else {
                startWithFacingMode(config);
            }
        }).catch(() => {
            startWithFacingMode(config);
        });
    }

    function startWithFacingMode(config) {
        html5QrCode.start({ facingMode: "environment" }, config, onScanSuccess)
            .then(() => {
                isScanning = true;
                updateCamUI(true);
            })
            .catch(() => {
                html5QrCode.start({ facingMode: "user" }, config, onScanSuccess)
                    .then(() => {
                        isScanning = true;
                        updateCamUI(true);
                    })
                    .catch(() => {
                        isScanning = false;
                        updateCamUI(false);
                    });
            });
    }

    function switchCameraNext() {
        if (!html5QrCode || availableCameras.length <= 1) return;
        currentCamIndex = (currentCamIndex + 1) % availableCameras.length;
        const newCameraId = availableCameras[currentCamIndex].id;
        const config = { fps: 15, qrbox: { width: 260, height: 260 } };

        if (isScanning) {
            html5QrCode.stop().then(() => {
                html5QrCode.start(newCameraId, config, onScanSuccess).then(() => {
                    isScanning = true;
                    updateCamUI(true);
                });
            });
        }
    }

    function toggleCamera() {
        if (!html5QrCode) {
            startCamera();
            return;
        }
        if (isScanning) {
            html5QrCode.stop().then(() => {
                isScanning = false;
                updateCamUI(false);
            }).catch(() => {
                isScanning = false;
                updateCamUI(false);
            });
        } else {
            startCamera();
        }
    }

    function updateCamUI(active) {
        const camIcon = document.getElementById('cam_icon');
        const overlay = document.getElementById('camera_off_overlay');
        const reticle = document.getElementById('scan_reticle');

        if (active) {
            if (camIcon) camIcon.className = "fa-solid fa-video text-sm text-yogya-green";
            if (overlay) overlay.classList.add('hidden');
            if (reticle) reticle.classList.remove('hidden');
        } else {
            if (camIcon) camIcon.className = "fa-solid fa-video-slash text-sm text-gray-400";
            if (overlay) overlay.classList.remove('hidden');
            if (reticle) reticle.classList.add('hidden');
        }
    }

    window.addEventListener('DOMContentLoaded', () => {
        startCamera();
    });
</script>
@endpush
@endsection
