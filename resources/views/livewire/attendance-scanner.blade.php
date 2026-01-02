<div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

    <div class="relative flex flex-col items-center justify-center min-h-screen bg-gradient-to-br from-slate-900 via-blue-900 to-slate-900 p-4 font-['Inter']">

        <a href="/admin" class="absolute top-6 left-6 z-50 flex items-center gap-2 px-5 py-2.5 bg-white/5 border border-white/10 rounded-full text-white/60 hover:bg-white/20 hover:text-white hover:border-white/30 transition-all group backdrop-blur-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span class="text-xs font-medium tracking-wide uppercase">Dashboard</span>
        </a>

        <div class="w-full max-w-lg flex justify-between items-end mb-6 px-2">
            <div>
                <h1 class="text-2xl font-bold text-white tracking-wider uppercase opacity-90">
                    Attendance<span class="text-blue-400">Hub</span>
                </h1>
                <p class="text-blue-200/60 text-xs tracking-widest uppercase mt-1">System Online</p>
            </div>
            <div class="text-right">
                <div id="digital-clock" class="text-3xl font-['Orbitron'] font-bold text-white tabular-nums drop-shadow-[0_0_10px_rgba(59,130,246,0.5)]">
                    00:00:00
                </div>
                <div id="date-display" class="text-blue-200/60 text-xs font-medium uppercase tracking-wider">
                    Monday, Jan 01
                </div>
            </div>
        </div>

        <div class="relative bg-white/10 backdrop-blur-xl border border-white/20 p-1 rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden">

            <div class="flex justify-between items-center px-6 py-4 border-b border-white/10 bg-black/20 rounded-t-2xl">
                <div class="flex items-center gap-2">
                    <div id="status-dot" class="w-2.5 h-2.5 rounded-full bg-green-500 shadow-[0_0_8px_#22c55e] animate-pulse"></div>
                    <span id="status-text" class="text-sm font-medium text-white/90 tracking-wide">Ready to Scan</span>
                </div>
                <div class="text-xs text-white/40 font-mono bg-white/5 px-2 py-1 rounded">CAM-01</div>
            </div>

            <div class="p-6 relative">
                <div wire:ignore class="relative overflow-hidden rounded-2xl bg-black aspect-square shadow-inner border border-white/10 group">

                    <div id="reader" style="width: 100%; height: 100%; object-fit: cover; transform: scaleX(-1);"></div>

                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                        <div class="w-64 h-64 border-2 border-white/30 rounded-3xl relative">
                            <div class="absolute top-0 left-0 w-6 h-6 border-t-4 border-l-4 border-blue-400 rounded-tl-xl -mt-1 -ml-1"></div>
                            <div class="absolute top-0 right-0 w-6 h-6 border-t-4 border-r-4 border-blue-400 rounded-tr-xl -mt-1 -mr-1"></div>
                            <div class="absolute bottom-0 left-0 w-6 h-6 border-b-4 border-l-4 border-blue-400 rounded-bl-xl -mb-1 -ml-1"></div>
                            <div class="absolute bottom-0 right-0 w-6 h-6 border-b-4 border-r-4 border-blue-400 rounded-br-xl -mb-1 -mr-1"></div>

                            <div id="laser-line" class="absolute top-0 left-2 right-2 h-0.5 bg-blue-400 shadow-[0_0_20px_rgba(96,165,250,0.8)] animate-scan opacity-80"></div>
                        </div>
                    </div>

                    <div id="flash-overlay" class="absolute inset-0 bg-white pointer-events-none opacity-0 transition-opacity duration-300"></div>
                </div>
            </div>

            <div class="bg-black/20 p-4 text-center border-t border-white/10 rounded-b-2xl">
                <p class="text-white/50 text-sm">Position QR Code within the frame</p>
            </div>
        </div>

        <div class="mt-8 opacity-40">
            <p class="text-white text-xs tracking-[0.2em] uppercase">Secure Access Terminal</p>
        </div>

    </div>

    <style>
        @keyframes scan {
            0%, 100% { top: 10%; opacity: 0; }
            10% { opacity: 1; }
            50% { top: 90%; }
            90% { opacity: 1; }
        }
        .animate-scan { animation: scan 3s ease-in-out infinite; }

        div:where(.swal2-container) div:where(.swal2-popup) {
            background: rgba(15, 23, 42, 0.95) !important;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px;
        }
        div:where(.swal2-title) { color: #fff !important; }
        div:where(.swal2-html-container) { color: #cbd5e1 !important; }
    </style>

    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

    <script>
        // --- CLOCK ---
        function updateClock() {
            const now = new Date();
            document.getElementById('digital-clock').innerText = now.toLocaleTimeString('en-US', { hour12: false });
            document.getElementById('date-display').innerText = now.toLocaleDateString('en-US', { weekday: 'long', month: 'short', day: 'numeric' });
        }
        setInterval(updateClock, 1000);
        updateClock();

        // --- AUDIO ---
        const audioCtx = new (window.AudioContext || window.webkitAudioContext)();

        function playBeep(type) {
            if (audioCtx.state === 'suspended') audioCtx.resume();
            const oscillator = audioCtx.createOscillator();
            const gainNode = audioCtx.createGain();

            oscillator.connect(gainNode);
            gainNode.connect(audioCtx.destination);

            if (type === 'success') {
                oscillator.type = 'sine';
                oscillator.frequency.setValueAtTime(880, audioCtx.currentTime);
                oscillator.frequency.exponentialRampToValueAtTime(1760, audioCtx.currentTime + 0.1);
                gainNode.gain.setValueAtTime(0.1, audioCtx.currentTime);
                gainNode.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.3);
                oscillator.start();
                oscillator.stop(audioCtx.currentTime + 0.3);
            } else {
                oscillator.type = 'sawtooth';
                oscillator.frequency.setValueAtTime(150, audioCtx.currentTime);
                gainNode.gain.setValueAtTime(0.1, audioCtx.currentTime);
                gainNode.gain.linearRampToValueAtTime(0.01, audioCtx.currentTime + 0.3);
                oscillator.start();
                oscillator.stop(audioCtx.currentTime + 0.3);
            }
        }

        // --- SCANNER ---
        let html5QrCode;
        let isLocked = false;
        const config = { fps: 10, qrbox: { width: 250, height: 250 }, aspectRatio: 1.0 };

        const onScanSuccess = (decodedText, decodedResult) => {
            if (isLocked) return;
            isLocked = true;

            document.getElementById('status-text').innerText = "Verifying...";
            document.getElementById('status-text').classList.add('text-blue-400');
            document.getElementById('status-dot').className = "w-2.5 h-2.5 rounded-full bg-blue-500 animate-ping";

            const flash = document.getElementById('flash-overlay');
            flash.style.opacity = '0.5';
            setTimeout(() => flash.style.opacity = '0', 100);

            @this.call('handleScan', decodedText);
        };

        function startCamera() {
            if (html5QrCode) return;
            html5QrCode = new Html5Qrcode("reader");
            html5QrCode.start({ facingMode: "environment" }, config, onScanSuccess)
                .catch(err => {
                    document.getElementById('status-text').innerText = "Camera Error";
                    document.getElementById('status-dot').className = "w-2.5 h-2.5 rounded-full bg-red-500";
                });
        }

        document.addEventListener('DOMContentLoaded', startCamera);
        document.addEventListener('livewire:navigated', startCamera);

        // --- EVENTS ---
        document.addEventListener('livewire:initialized', () => {

            function resetScanner() {
                setTimeout(() => {
                    isLocked = false;
                    document.getElementById('status-text').innerText = "Ready to Scan";
                    document.getElementById('status-text').classList.remove('text-blue-400', 'text-green-400', 'text-red-400');
                    document.getElementById('status-dot').className = "w-2.5 h-2.5 rounded-full bg-green-500 shadow-[0_0_8px_#22c55e] animate-pulse";
                }, 2500);
            }

            @this.on('scan-success', (event) => {
                playBeep('success');
                let msg = event.message || event[0]?.message || "Success";

                document.getElementById('status-text').innerText = "Access Granted";
                document.getElementById('status-text').classList.add('text-green-400');
                document.getElementById('status-dot').className = "w-2.5 h-2.5 rounded-full bg-green-500";

                Swal.fire({
                    title: 'Approved',
                    text: msg,
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false,
                }).then(resetScanner);
            });

            @this.on('scan-error', (event) => {
                playBeep('error');
                let msg = event.message || event[0]?.message || "Error";

                document.getElementById('status-text').innerText = "Access Denied";
                document.getElementById('status-text').classList.add('text-red-400');
                document.getElementById('status-dot').className = "w-2.5 h-2.5 rounded-full bg-red-500";

                Swal.fire({
                    title: 'Alert',
                    text: msg,
                    icon: 'error',
                    timer: 3000,
                    showConfirmButton: false,
                }).then(resetScanner);
            });
        });
    </script>
</div>