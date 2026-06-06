<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PBAK Scanner - Antigravity</title>
    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'Helvetica Neue', 'Helvetica', 'Arial', 'sans-serif'],
                    },
                    colors: {
                        neutral: {
                            50: '#fafafa',
                            100: '#f5f5f5',
                            900: '#171717',
                        }
                    }
                }
            }
        }
    </script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
    <style>
        body { background-color: #FAFAFA; }
        [x-cloak] { display: none !important; }
        .glass-panel { background: #FFFFFF; border: 1px solid rgba(0,0,0,0.06); box-shadow: 0 4px 24px -6px rgba(0,0,0,0.03); }
    </style>
</head>
<body class="text-neutral-900 antialiased min-h-screen flex items-center justify-center p-6">

    <div x-data="scannerApp()" x-init="initApp" class="w-full max-w-sm relative">
        
        <!-- Status Indicator (Top Right) -->
        <div class="absolute -top-12 right-0 flex items-center space-x-2">
            <span class="text-xs font-medium tracking-wide uppercase text-neutral-400" x-text="isOnline ? 'Online' : 'Offline'"></span>
            <span class="relative flex h-3 w-3">
                <span x-show="isOnline" class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-3 w-3" :class="isOnline ? 'bg-emerald-500' : 'bg-red-500'"></span>
            </span>
        </div>

        <!-- Main Scanner Container -->
        <div class="glass-panel rounded-[2rem] p-8 flex flex-col items-center">
            
            <h1 class="text-xl font-semibold tracking-tight mb-8">Scanner PBAK</h1>

            <!-- Scan Result Card -->
            <div x-show="scanResult" x-transition.opacity.duration.300ms class="w-full bg-neutral-50 rounded-2xl p-6 mb-8 border border-neutral-100 text-center" x-cloak>
                <p class="text-xs font-medium text-neutral-400 uppercase tracking-widest mb-1">Berhasil Discan</p>
                <h2 class="text-lg font-semibold text-neutral-900 mb-4" x-text="scanResult?.nama"></h2>
                
                <div class="pt-4 border-t border-neutral-200">
                    <p class="text-xs font-medium text-neutral-400 uppercase tracking-widest mb-1">Sisa Poin</p>
                    <div class="text-4xl font-light tabular-nums tracking-tight" x-text="scanResult?.poin"></div>
                </div>
            </div>

            <!-- Empty State / Instruction -->
            <div x-show="!scanResult" class="w-full text-center py-8 mb-4">
                <p class="text-neutral-400 text-sm">Arahkan kamera ke QR Code mahasiswa untuk memproses data.</p>
            </div>

            <!-- Big Scan Button -->
            <button 
                @click="simulateScan" 
                :disabled="isScanning"
                class="w-full relative overflow-hidden rounded-2xl bg-neutral-900 text-white px-6 py-4 font-medium transition-transform active:scale-[0.98] disabled:opacity-50 disabled:cursor-not-allowed">
                
                <span x-show="!isScanning" class="flex items-center justify-center space-x-2">
                    <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span>Scan QR</span>
                </span>
                
                <span x-show="isScanning" class="flex items-center justify-center space-x-2" x-cloak>
                    <svg class="animate-spin h-5 w-5 text-white opacity-70" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <span>Memindai...</span>
                </span>
            </button>
            
            <!-- Pending Data Alert -->
            <div x-show="pendingCount > 0" x-transition class="mt-6 text-center" x-cloak>
                <p class="text-xs font-medium text-amber-600 bg-amber-50 px-3 py-1.5 rounded-full inline-block">
                    <span x-text="pendingCount"></span> antrean offline
                </p>
            </div>
        </div>
    </div>

    <script>
        function scannerApp() {
            return {
                isOnline: navigator.onLine,
                isScanning: false,
                scanResult: null,
                pendingCount: 0,
                
                initApp() {
                    window.addEventListener('online', () => this.isOnline = true);
                    window.addEventListener('offline', () => this.isOnline = false);

                    // Listen ke event dari scanner-engine.js
                    window.addEventListener('scanner:queue-updated', (e) => {
                        this.pendingCount = e.detail.count;
                    });
                },

                simulateScan() {
                    this.isScanning = true;
                    this.scanResult = null;
                    
                    setTimeout(() => {
                        this.isScanning = false;
                        
                        const dummyMahasiswa = {
                            qr_token: 'dummy-token-' + Math.floor(Math.random() * 1000),
                            nama: 'Mahasiswa Dummy ' + Math.floor(Math.random() * 100),
                            poin: Math.floor(Math.random() * 50) + 50
                        };

                        this.scanResult = dummyMahasiswa;

                        // Integrasi: Kirim data scan ke ScannerEngine
                        if (window.ScannerEngine) {
                            window.ScannerEngine.handleNewScan({
                                qr_token: dummyMahasiswa.qr_token,
                                jenis_poin: 'kedisiplinan', // Contoh jenis poin
                                jumlah_poin: -5,
                                alasan: 'Terlambat apel pagi',
                            });
                        } else {
                            console.error('ScannerEngine belum ter-load!');
                        }
                    }, 1000);
                }
            }
        }
    </script>
    
    <!-- Load engine via Vite -->
    @vite(['resources/js/app.js'])
</body>
</html>
