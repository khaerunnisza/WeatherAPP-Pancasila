<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Siaga Banjir & Cuaca Bojongsoang</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome for Premium Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js for Rainfall Analytics -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- SweetAlert2 for Premium Notifications -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Tailwind CSS (Vite setup) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Custom CSS for Advanced Glassmorphism and Micro-Animations (Royal Blue & Light Cream Theme) -->
    <style>
        body {
            font-family: 'Plus Jakarta Sans', 'Outfit', sans-serif;
            background: linear-gradient(160deg, #f0f4ff 0%, #e8f0fe 50%, #f5f7ff 100%) !important;
            color: #1e293b !important;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Clean White Cards */
        .glass-card {
            background: #ffffff !important;
            backdrop-filter: none;
            border: 1px solid rgba(59, 130, 246, 0.15) !important;
            box-shadow: 0 4px 24px rgba(59, 130, 246, 0.07), 0 1px 6px rgba(0, 0, 0, 0.05) !important;
            border-radius: 1.25rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            color: #1e293b !important;
        }

        .glass-card:hover {
            background: #f8fbff !important;
            border-color: rgba(59, 130, 246, 0.3) !important;
            box-shadow: 0 12px 40px rgba(59, 130, 246, 0.1), 0 4px 12px rgba(0, 0, 0, 0.06) !important;
            transform: translateY(-2px);
        }

        /* Inputs — Light with Blue Focus */
        .glass-input {
            background: #f1f5f9 !important;
            border: 1px solid rgba(59, 130, 246, 0.2) !important;
            color: #1e293b !important;
            border-radius: 0.75rem;
            transition: all 0.3s;
        }

        .glass-input::placeholder {
            color: #94a3b8 !important;
        }

        .glass-input:focus {
            outline: none;
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12) !important;
            background: #ffffff !important;
        }

        .glass-input option {
            background: #ffffff;
            color: #1e293b;
        }

        /* Text — High contrast dark-on-light */
        h1, h2, h3, h4, h5 {
            color: #0f172a !important;
        }

        /* .text-white class stays white (used in blue header & buttons) */
        .text-white {
            color: #ffffff !important;
        }

        /* Muted text — readable medium gray, NOT too dark */
        .text-slate-300 { color: #475569 !important; }
        .text-slate-400 { color: #64748b !important; }
        .text-slate-500 { color: #94a3b8 !important; }
        .text-slate-600 { color: #475569 !important; }
        .text-slate-800 { color: #1e293b !important; }
        .text-slate-900 { color: #0f172a !important; }

        /* Inner sub-card slots — very light blue-gray */
        .bg-slate-950, 
        .bg-slate-950\/50, 
        .bg-slate-950\/40, 
        .bg-slate-950\/30,
        .bg-slate-950\/60, 
        .bg-slate-900, 
        .bg-slate-900\/60, 
        .bg-slate-900\/95,
        .bg-blue-950\/10 {
            background-color: #eff6ff !important;
            border-color: rgba(59, 130, 246, 0.1) !important;
            color: #1e293b !important;
        }

        .border-white\/5, .border-white\/10 {
            border-color: rgba(59, 130, 246, 0.1) !important;
        }

        /* Warning status — readable on white card */
        .bg-emerald-500\/20 {
            background-color: rgba(16, 185, 129, 0.1) !important;
            border-color: rgba(16, 185, 129, 0.35) !important;
        }
        .text-emerald-400 { color: #059669 !important; }

        .bg-yellow-500\/20 {
            background-color: rgba(234, 179, 8, 0.12) !important;
            border-color: rgba(234, 179, 8, 0.4) !important;
        }
        .text-yellow-400 { color: #92400e !important; }

        .bg-amber-500\/20 {
            background-color: rgba(245, 158, 11, 0.12) !important;
            border-color: rgba(245, 158, 11, 0.4) !important;
        }
        .text-amber-400 { color: #b45309 !important; }

        .bg-red-500\/20 {
            background-color: rgba(239, 68, 68, 0.1) !important;
            border-color: rgba(239, 68, 68, 0.35) !important;
        }
        .text-red-400 { color: #dc2626 !important; }

        .text-blue-400  { color: #1d4ed8 !important; }
        .text-indigo-400 { color: #4338ca !important; }

        /* Pulsing Animations */
        @keyframes pulse-emerald {
            0%, 100% { box-shadow: 0 0 0 0 rgba(110, 231, 183, 0.4); }
            50% { box-shadow: 0 0 20px 8px rgba(110, 231, 183, 0.2); }
        }
        @keyframes pulse-yellow {
            0%, 100% { box-shadow: 0 0 0 0 rgba(253, 230, 138, 0.4); }
            50% { box-shadow: 0 0 20px 8px rgba(253, 230, 138, 0.2); }
        }
        @keyframes pulse-amber {
            0%, 100% { box-shadow: 0 0 0 0 rgba(252, 211, 77, 0.4); }
            50% { box-shadow: 0 0 22px 10px rgba(252, 211, 77, 0.25); }
        }
        @keyframes pulse-red {
            0%, 100% { box-shadow: 0 0 0 0 rgba(252, 165, 165, 0.5); }
            50% { box-shadow: 0 0 25px 12px rgba(252, 165, 165, 0.3); }
        }

        .pulse-emerald { animation: pulse-emerald 2.5s infinite; }
        .pulse-yellow  { animation: pulse-yellow 2.5s infinite; }
        .pulse-amber   { animation: pulse-amber 2.2s infinite; }
        .pulse-red     { animation: pulse-red 1.8s infinite; }

        .flash-red { animation: flash-bg 1.2s infinite alternate; }

        @keyframes flash-bg {
            0%   { background-color: rgba(239, 68, 68, 0.08); }
            100% { background-color: rgba(239, 68, 68, 0.25); }
        }

        /* Royal Blue Theme Gradients */
        .gradient-text-pancasila {
            background: linear-gradient(90deg, #1e40af, #1d4ed8, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .gradient-text-blue {
            background: linear-gradient(90deg, #1e40af, #1d4ed8, #2563eb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Map District Cards — Light Blue Tint */
        .map-district {
            background-color: #f0f7ff !important;
            border: 1px solid rgba(59, 130, 246, 0.15) !important;
            transition: all 0.4s ease;
        }

        .map-district:hover {
            transform: scale(1.03);
            border-color: rgba(59, 130, 246, 0.35) !important;
            background-color: #dbeafe !important;
        }

        /* Navbar — White Clean */
        nav {
            background-color: rgba(255, 255, 255, 0.97) !important;
            border-bottom: 1px solid rgba(59, 130, 246, 0.15) !important;
            box-shadow: 0 1px 12px rgba(59, 130, 246, 0.06);
        }

        /* Navbar text — dark (not affected by card white override) */
        nav h1, nav p, nav span {
            color: #0f172a !important;
        }

        /* Header Banner — Royal Blue Gradient */
        header {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%) !important;
            border: none !important;
        }

        /* White text inside blue header */
        header h2, header p, header span, header div {
            color: #ffffff !important;
        }

        /* Modals */
        #report-modal, #task-modal {
            background-color: rgba(15, 23, 42, 0.5) !important;
            backdrop-filter: blur(8px);
        }
        .glass-card.max-w-lg {
            background: #ffffff !important;
        }

        /* Simulation Panel — White */
        #simulation-panel {
            background-color: #ffffff !important;
            border-left: 2px solid rgba(59, 130, 246, 0.2) !important;
            color: #1e293b !important;
            box-shadow: -8px 0 32px rgba(59, 130, 246, 0.07);
        }
        #simulation-panel h4, #simulation-panel span, 
        #simulation-panel p, #simulation-panel label {
            color: #1e293b !important;
        }

        /* Footer — Light Gray */
        footer {
            background-color: #f1f5f9 !important;
            border-top: 1px solid rgba(59, 130, 246, 0.12) !important;
            color: #64748b !important;
        }
        footer span, footer div {
            color: #64748b !important;
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: rgba(59, 130, 246, 0.25); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(59, 130, 246, 0.5); }

        /* Navbar badge overrides */
        .bg-slate-800 { background-color: #f1f5f9 !important; }
        .border-slate-700 { border-color: rgba(59, 130, 246, 0.2) !important; }

        /* SweetAlert2 — White popup with blue accent */
        .swal2-popup {
            background: #ffffff !important;
            color: #1e293b !important;
            border: 1px solid rgba(59, 130, 246, 0.2) !important;
            border-radius: 1.25rem !important;
            box-shadow: 0 20px 60px rgba(59, 130, 246, 0.12) !important;
        }
        .swal2-title { color: #0f172a !important; }
        .swal2-html-container { color: #475569 !important; }
        .swal2-confirm {
            background-color: #2563eb !important;
            color: #ffffff !important;
            border-radius: 0.75rem !important;
            font-weight: 700 !important;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3) !important;
        }
        .swal2-icon { border-color: rgba(59, 130, 246, 0.3) !important; }
    </style>
</head>
<body class="antialiased">

    <!-- Top Glow Effects -->
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-blue-600/10 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute top-10 right-1/4 w-[450px] h-[450px] bg-emerald-600/5 rounded-full blur-[150px] pointer-events-none"></div>

    <!-- MAIN NAVBAR -->
    <nav class="sticky top-0 z-50 w-full px-6 py-4 border-b border-white/5 bg-slate-950/70 backdrop-blur-md">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center shadow-lg shadow-blue-500/30">
                    <i class="fa-solid fa-shield-halved text-white text-xl"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold tracking-tight text-black flex items-center gap-2">
                        Weather APP <span class="text-xs bg-red-500/20 text-red-400 px-2 py-0.5 rounded-full font-mono"></span>
                    </h1>
                    <p class="text-xs text-slate-400 font-medium">Sistem Deteksi Cuaca & Siaga Banjir Kecamatan Bojongsoang</p>
                </div>
            </div>
            
            <!-- Navigation Links & Pancasila Badges -->
            <div class="flex items-center gap-3 flex-wrap justify-center">
                <button onclick="toggleSimulation()" class="text-xs bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white px-4 py-1.5 rounded-lg font-semibold flex items-center gap-2 transition shadow-md shadow-blue-500/20 cursor-pointer">
                    <i class="fa-solid fa-sliders"></i> Panel Simulasi
                </button>
            </div>
        </div>
    </nav>

    <!-- SIMULATION OVERLAY PANEL -->
    <div id="simulation-panel" class="hidden fixed inset-y-0 right-0 z-50 w-full sm:w-96 bg-slate-900/95 border-l border-white/10 shadow-2xl p-6 backdrop-blur-xl flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between pb-4 border-b border-white/10 mb-6">
                <div class="flex items-center gap-2 text-amber-500 font-bold">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>PANEL SIMULASI BENCANA</span>
                </div>
                <button onclick="toggleSimulation()" class="text-slate-400 hover:text-slate-800 cursor-pointer text-lg">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <p class="text-xs text-slate-400 mb-6 leading-relaxed">
                Gunakan kontrol simulasi di bawah ini untuk mensimulasikan kondisi ekstrem demi pengujian sistem, presentasi proyek, atau perencanaan evakuasi.
            </p>

            <!-- Toggle Simulation -->
            <div class="flex items-center justify-between mb-6 bg-slate-950/60 p-3.5 rounded-xl border border-white/5">
                <span class="text-sm font-semibold text-slate-300">Aktifkan Mode Simulasi</span>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" id="sim-toggle" class="sr-only peer" onchange="toggleSimMode()">
                    <div class="w-11 h-6 bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                </label>
            </div>

            <!-- Curah Hujan Slider -->
            <div class="mb-6 opacity-50" id="sim-slider-curah-container">
                <div class="flex justify-between text-xs font-semibold mb-2">
                    <span class="text-slate-300">Curah Hujan (Rainfall)</span>
                    <span class="text-blue-400 font-mono" id="sim-curah-value">0.0 mm</span>
                </div>
                <input type="range" id="sim-curah" min="0" max="120" step="0.5" value="0" disabled oninput="updateSimData()" class="w-full h-1.5 bg-slate-700 rounded-lg appearance-none cursor-pointer accent-blue-500">
                <div class="flex justify-between text-[10px] text-slate-500 mt-1">
                    <span>Aman (0-5mm)</span>
                    <span>Lebat (20-50mm)</span>
                    <span>Ekstrem (>50mm)</span>
                </div>
            </div>

            <!-- Durasi Hujan Slider -->
            <div class="mb-6 opacity-50" id="sim-slider-durasi-container">
                <div class="flex justify-between text-xs font-semibold mb-2">
                    <span class="text-slate-300">Durasi Hujan kontinu</span>
                    <span class="text-blue-400 font-mono" id="sim-durasi-value">0.0 Jam</span>
                </div>
                <input type="range" id="sim-durasi" min="0" max="18" step="0.5" value="0" disabled oninput="updateSimData()" class="w-full h-1.5 bg-slate-700 rounded-lg appearance-none cursor-pointer accent-blue-500">
                <div class="flex justify-between text-[10px] text-slate-500 mt-1">
                    <span>Singkat (&lt;1j)</span>
                    <span>Sedang (1-3j)</span>
                    <span>Ekstrem (&gt;6j)</span>
                </div>
            </div>
            
            <!-- Warning Status Simulation Preview -->
            <div class="p-4 rounded-xl border border-dashed border-white/10 bg-slate-950/30">
                <h4 class="text-xs font-bold text-slate-400 mb-2">OUTPUT SIMULASI PERINGATAN</h4>
                <div class="flex items-center gap-3">
                    <div id="sim-preview-badge" class="px-3 py-1 rounded-full text-xs font-black tracking-wider bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                        AMAN
                    </div>
                    <span id="sim-preview-desc" class="text-xs text-slate-400 leading-normal">
                        Kondisi aman, tidak terdeteksi potensi hujan banjir.
                    </span>
                </div>
            </div>
        </div>

        <div class="border-t border-white/10 pt-4 mt-6">
            <div class="text-[10px] text-slate-500 text-center leading-relaxed">
                Model simulasi ini disesuaikan dengan kontur topografi Bojongsoang yang berada di dataran rendah dekat Sungai Citarum.
            </div>
        </div>
    </div>

    <!-- MAIN BODY CONTAINER -->
    <main class="max-w-7xl mx-auto px-6 py-8">
        
        <!-- MITIGATION BANNER HEADER -->
        <header class="mb-10 text-center md:text-left flex flex-col md:flex-row justify-between items-center gap-6 bg-gradient-to-r from-slate-900 to-slate-900/60 p-6 rounded-2xl border border-white/5 relative overflow-hidden">
            <div class="absolute -right-16 -top-16 w-44 h-44 bg-blue-500/5 rounded-full blur-3xl pointer-events-none"></div>
            <div class="z-10">
                <span class="inline-block text-xs font-semibold px-3 py-1 bg-gradient-to-r from-blue-500/10 to-indigo-600/10 border border-blue-500/20 rounded-full text-white mb-3 uppercase tracking-wider">
                    <i class="fa-solid fa-circle-info mr-1"></i> Sistem Layanan Peringatan Dini
                </span>
                <h2 class="text-2xl md:text-3xl font-extrabold text-white leading-tight">
                    Siaga Cuaca & Peringatan Banjir Bojongsoang
                </h2>
                <p class="text-black mt-2 max-w-2xl text-sm leading-relaxed">
                    Sistem sensor otomatis yang memantau curah hujan berkala dan memetakan potensi risiko banjir untuk wilayah Kecamatan Bojongsoang secara instan demi keselamatan warga.
                </p>
            </div>
            
            <!-- Sensor Status Graphic -->
            <div class="flex items-center gap-4 bg-slate-950/70 p-4 rounded-xl border border-white/5 shadow-inner min-w-[240px] justify-center">
                <i class="fa-solid fa-satellite-dish text-4xl text-blue-500"></i>
                <div class="text-left">
                    <div class="text-xs text-slate-400 font-bold">STATUS OPERASIONAL</div>
                    <div class="text-sm font-extrabold text-white">Satelit Open-Meteo</div>
                    <div class="text-[10px] text-emerald-400 flex items-center gap-1 font-semibold mt-0.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                        <span>Koneksi Real-time Aktif</span>
                    </div>
                </div>
            </div>
        </header>

        <!-- TOP GRID: WARNING STATUS CORE AND GENERAL TELEMETRY -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            
            <!-- CORE WARNING DISPLAY (AMAN, WASPADA, SIAGA, AWAS) -->
            <div id="warning-card-outer" class="lg:col-span-2 glass-card p-6 flex flex-col justify-between min-h-[360px] relative overflow-hidden">
                <div class="absolute -right-24 -bottom-24 w-80 h-80 rounded-full blur-3xl pointer-events-none opacity-20" id="warning-glow"></div>
                
                <div class="flex justify-between items-start z-10">
                    <div>
                        <div class="flex items-center gap-2 text-slate-400 text-xs font-bold uppercase tracking-wider mb-1">
                            <i class="fa-solid fa-satellite-dish"></i>
                            <span>STATUS PERINGATAN DINI BANJIR</span>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900">Sistem Sensor Curah Hujan & Durasi</h3>
                    </div>
                    <span id="source-badge" class="text-[10px] bg-slate-800 text-slate-400 px-2.5 py-1 rounded-full font-semibold border border-white/5 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span>Data Satelit Live</span>
                    </span>
                </div>

                <!-- HUGE DYNAMIC STATUS CENTER -->
                <div class="my-6 flex flex-col md:flex-row items-center justify-between gap-6 z-10">
                    <div class="flex flex-col items-center md:items-start text-center md:text-left">
                        <span class="text-xs text-slate-400 font-semibold mb-1 uppercase tracking-widest">TINGKAT BAHAYA</span>
                        <div id="warning-status-badge" class="text-5xl font-black tracking-widest px-8 py-3 rounded-2xl bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 shadow-lg shadow-emerald-500/10 uppercase transition duration-500 pulse-emerald">
                            AMAN
                        </div>
                    </div>

                    <!-- RAIN TELEMETRIES (CURAH HUJAN & DURASI HUJAN REQUIRED) -->
                    <div class="grid grid-cols-2 gap-4 w-full md:w-auto min-w-[280px]">
                        <!-- CURAH HUJAN -->
                        <div class="bg-slate-950/50 p-4 rounded-xl border border-white/5 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-blue-500/10 flex items-center justify-center text-blue-400 text-lg">
                                <i class="fa-solid fa-cloud-showers-heavy"></i>
                            </div>
                            <div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase">Curah Hujan</div>
                                <div class="text-xl font-black text-slate-900 font-mono" id="val-curah">0.0 mm</div>
                            </div>
                        </div>
                        <!-- DURASI HUJAN -->
                        <div class="bg-slate-950/50 p-4 rounded-xl border border-white/5 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-indigo-500/10 flex items-center justify-center text-indigo-400 text-lg">
                                <i class="fa-solid fa-clock"></i>
                            </div>
                            <div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase">Durasi Hujan</div>
                                <div class="text-xl font-black text-slate-900 font-mono" id="val-durasi">0.0 Jam</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- DESCRIPTION & ADVICE BOX -->
                <div class="bg-slate-950/40 p-4 rounded-xl border border-white/5 z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div class="flex-1">
                        <div class="text-xs font-bold text-slate-400 mb-1 flex items-center gap-1.5">
                            <i class="fa-solid fa-circle-info"></i>
                            <span>Analisis Cuaca & Instruksi Keamanan</span>
                        </div>
                        <p id="warning-desc" class="text-xs text-slate-300 leading-relaxed font-medium">
                            Kondisi cuaca Bojongsoang terpantau aman. Aktivitas warga dapat berjalan normal.
                        </p>
                    </div>
                    <button id="alert-action-btn" class="w-full md:w-auto text-xs bg-slate-800 hover:bg-slate-700 text-slate-200 px-4 py-2.5 rounded-lg font-bold transition duration-300 flex items-center justify-center gap-2 border border-white/5 cursor-pointer">
                        <i class="fa-solid fa-circle-check"></i> <span>Aman Beraktivitas</span>
                    </button>
                </div>
            </div>

            <!-- DETAILED TELEMETRY CARD -->
            <div class="glass-card p-6 flex flex-col justify-between">
                <div class="flex items-center gap-2 text-slate-400 text-xs font-bold uppercase tracking-wider mb-4">
                    <i class="fa-solid fa-wind text-blue-400"></i>
                    <span>TELEMETRI CUACA TERPERINCI</span>
                </div>

                <div class="flex items-center gap-4 mb-6">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-blue-500/20 to-indigo-500/20 border border-white/10 flex items-center justify-center text-4xl text-blue-400" id="weather-icon">
                        <i class="fa-solid fa-cloud-sun"></i>
                    </div>
                    <div>
                        <div class="text-xs text-slate-400 font-bold" id="weather-status-desc">Cerah Berawan</div>
                        <div class="text-3xl font-black text-slate-900 font-mono mt-0.5" id="weather-temp">26.5°C</div>
                        <div class="text-[10px] text-slate-400">Sensasi Realistis: <span id="weather-feels">28.0°C</span></div>
                    </div>
                </div>

                <!-- Secondary Weather Info Columns -->
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div class="bg-slate-950/30 p-3 rounded-lg border border-white/5">
                        <div class="text-[9px] text-slate-500 font-bold uppercase">Kelembapan Udara</div>
                        <div class="text-sm font-extrabold text-slate-900 mt-0.5 flex items-center gap-1.5">
                            <i class="fa-solid fa-droplet text-blue-400 text-xs"></i>
                            <span id="weather-humidity">82%</span>
                        </div>
                    </div>
                    <div class="bg-slate-950/30 p-3 rounded-lg border border-white/5">
                        <div class="text-[9px] text-slate-500 font-bold uppercase">Kecepatan Angin</div>
                        <div class="text-sm font-extrabold text-slate-900 mt-0.5 flex items-center gap-1.5">
                            <i class="fa-solid fa-wind text-slate-400 text-xs"></i>
                            <span id="weather-wind">8.5 km/j</span>
                        </div>
                    </div>
                </div>

                <div class="bg-blue-950/10 p-3 rounded-lg border border-blue-500/10 flex items-start gap-2.5">
                    <i class="fa-solid fa-location-dot text-blue-400 text-sm mt-0.5"></i>
                    <div>
                        <div class="text-[10px] font-bold text-blue-400">Koordinat Bojongsoang</div>
                        <p class="text-[10px] text-slate-400 leading-normal mt-0.5">
                            Lintang -6.9744, Bujur 107.6394. Posisi rawan banjir cekungan Bandung selatan.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- MID GRID: INTERACTIVE DISTRICT MAP & WEATHER CHART -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            
            <!-- DISTRICT VULNERABILITY MAP -->
            <div class="glass-card p-6 flex flex-col justify-between min-h-[380px]">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2 text-slate-400 text-xs font-bold uppercase tracking-wider">
                            <i class="fa-solid fa-map-location-dot text-emerald-400"></i>
                            <span>PETA RISIKO KERAWANAN BANJIR (BOJONGSOANG)</span>
                        </div>
                        <span class="text-[9px] bg-slate-800 text-emerald-400 border border-emerald-500/20 px-2 py-0.5 rounded-full font-bold">Interaktif</span>
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed mb-6">
                        Peta distrik Bojongsoang yang memperlihatkan kerentanan daerah berdasarkan aliran drainase dan letak Sungai Citarum. Warna desa berubah dinamis seiring curah hujan.
                    </p>
                </div>

                <!-- VECTOR MAP SHAPES (CSS CARDS REPRESENTING TOPOGRAPHY) -->
                <div class="flex flex-col gap-2.5 my-2">
                    
                    <!-- TEGALLUAR (High risk) -->
                    <div id="map-tegalluar" class="map-district bg-slate-950/60 p-3 rounded-xl border border-white/5 flex items-center justify-between transition duration-300">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shadow-lg shadow-emerald-500/20" id="dot-tegalluar"></span>
                            <div>
                                <h4 class="text-xs font-bold text-black">Desa Tegalluar</h4>
                                <p class="text-[9px] text-slate-500">Kawasan Cekungan & Stasiun KCIC</p>
                            </div>
                        </div>
                        <span class="text-[9px] font-bold text-emerald-400 bg-emerald-500/10 px-2 py-0.5 rounded border border-emerald-500/10 uppercase" id="badge-tegalluar">Aman</span>
                    </div>

                    <!-- DESA BOJONGSOANG (Extreme risk) -->
                    <div id="map-bojongsoang-desa" class="map-district bg-slate-950/60 p-3 rounded-xl border border-white/5 flex items-center justify-between transition duration-300">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shadow-lg shadow-emerald-500/20" id="dot-bojongsoang-desa"></span>
                            <div>
                                <h4 class="text-xs font-bold text-black">Desa Bojongsoang (Cienteung)</h4>
                                <p class="text-[9px] text-slate-500">Bantaran Sungai Citarum Utama</p>
                            </div>
                        </div>
                        <span class="text-[9px] font-bold text-emerald-400 bg-emerald-500/10 px-2 py-0.5 rounded border border-emerald-500/10 uppercase" id="badge-bojongsoang-desa">Aman</span>
                    </div>

                    <!-- BOJONGSARI (High Risk) -->
                    <div id="map-bojongsari" class="map-district bg-slate-950/60 p-3 rounded-xl border border-white/5 flex items-center justify-between transition duration-300">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shadow-lg shadow-emerald-500/20" id="dot-bojongsari"></span>
                            <div>
                                <h4 class="text-xs font-bold text-black">Desa Bojongsari</h4>
                                <p class="text-[9px] text-slate-500">Daerah Tangkapan Air Citarum</p>
                            </div>
                        </div>
                        <span class="text-[9px] font-bold text-emerald-400 bg-emerald-500/10 px-2 py-0.5 rounded border border-emerald-500/10 uppercase" id="badge-bojongsari">Aman</span>
                    </div>

                    <!-- LENGKONG (Moderate Risk) -->
                    <div id="map-lengkong" class="map-district bg-slate-950/60 p-3 rounded-xl border border-white/5 flex items-center justify-between transition duration-300">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shadow-lg shadow-emerald-500/20" id="dot-lengkong"></span>
                            <div>
                                <h4 class="text-xs font-bold text-black">Desa Lengkong</h4>
                                <p class="text-[9px] text-slate-500">Dataran Sedang & Kampus Telkom</p>
                            </div>
                        </div>
                        <span class="text-[9px] font-bold text-emerald-400 bg-emerald-500/10 px-2 py-0.5 rounded border border-emerald-500/10 uppercase" id="badge-lengkong">Aman</span>
                    </div>

                    <!-- CIPAGALO (Low Risk) -->
                    <div id="map-cipagalo" class="map-district bg-slate-950/60 p-3 rounded-xl border border-white/5 flex items-center justify-between transition duration-300">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shadow-lg shadow-emerald-500/20" id="dot-cipagalo"></span>
                            <div>
                                <h4 class="text-xs font-bold text-black">Desa Cipagalo</h4>
                                <p class="text-[9px] text-slate-500">Kawasan Pemukiman Atas & Hulu</p>
                            </div>
                        </div>
                        <span class="text-[9px] font-bold text-emerald-400 bg-emerald-500/10 px-2 py-0.5 rounded border border-emerald-500/10 uppercase" id="badge-cipagalo">Aman</span>
                    </div>
                </div>

                <div class="text-[9px] text-slate-500 text-center leading-normal mt-4">
                    *Zona merah pekat menandakan banjir meluas. Segera cari area dataran tinggi seperti Gedung Telkom University.
                </div>
            </div>

            <!-- ANALYTICS RAINFALL CHART -->
            <div class="lg:col-span-2 glass-card p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2 text-slate-400 text-xs font-bold uppercase tracking-wider">
                            <i class="fa-solid fa-chart-line text-blue-400"></i>
                            <span>GRAFIK PREDIKSI CURAH HUJAN (24 JAM KEDEPAN)</span>
                        </div>
                        <span class="text-[10px] bg-slate-800 text-blue-400 px-2.5 py-1 rounded-full font-bold border border-white/5 font-mono" id="chart-time-label">Asia/Jakarta</span>
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed mb-6">
                        Prakiraan hujan berkala jam-demi-jam di Bojongsoang yang ditarik secara real-time untuk memetakan kapan intensitas curah hujan tertinggi terjadi.
                    </p>
                </div>

                <!-- CHART CANVAS CONTAINER -->
                <div class="w-full h-64 bg-slate-950/40 p-3 rounded-xl border border-white/5 relative">
                    <canvas id="weather-chart" class="w-full h-full"></canvas>
                </div>
                
                <div class="flex items-center justify-between text-[10px] text-slate-500 mt-4 leading-normal">
                    <span>*Grafik di-refresh otomatis setiap 10 menit</span>
                    <span class="font-semibold text-slate-400">Sumber: Satelit Open-Meteo & BMKG API</span>
                </div>
            </div>
        </div>

        <!-- COMMUNITY SECTION: GOTONG ROYONG AND FLOOD REPORTS (PANCASILA DIRECT CONNECTION) -->
        <section class="mb-12">
            
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-6 border-b border-white/10 pb-4">
                <div>
                    <h3 class="text-xl font-extrabold text-black flex items-center gap-2">
                        <i class="fa-solid fa-people-group text-amber-500"></i>
                        <span>Pusat Gotong Royong Digital</span>
                    </h3>
                    <p class="text-slate-400 text-xs mt-1">
                        Solidaritas masyarakat Bojongsoang: Melaporkan titik genangan dan mengorganisir kerja bakti mitigasi banjir
                    </p>
                </div>
                
                <!-- Floating trigger buttons for reporting -->
                <div class="flex gap-2.5 w-full md:w-auto">
                    <button onclick="openModal('report-modal')" class="flex-1 md:flex-initial text-xs bg-red-600/20 hover:bg-red-600/30 text-red-400 border border-red-500/30 px-4 py-2 rounded-lg font-bold transition flex items-center justify-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-bullhorn animate-bounce"></i> Laporkan Banjir
                    </button>
                    <button onclick="openModal('task-modal')" class="flex-1 md:flex-initial text-xs bg-amber-500/20 hover:bg-amber-500/30 text-amber-400 border border-amber-500/30 px-4 py-2 rounded-lg font-bold transition flex items-center justify-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-handshake-angle"></i> Inisiasi Gotong Royong
                    </button>
                </div>
            </div>

            <!-- COMMUNITY GRID -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                
                <!-- COLUMN 1: LIVE CITIZEN FLOOD REPORTS -->
                <div class="glass-card p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-sm font-black text-gray flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
                                <span>Laporan Genangan & Air Warga</span>
                            </h4>
                            <span class="text-[10px] bg-slate-900 border border-white/5 text-slate-400 px-2 py-0.5 rounded" id="report-count">0 Laporan Aktif</span>
                        </div>
                        <p class="text-xs text-slate-400 leading-relaxed mb-6">
                            Laporan langsung (crowdsourced) dari warga Bojongsoang yang memperlihatkan titik banjir secara real-time di lapangan.
                        </p>
                    </div>

                    <!-- REPORT CARDS DYNAMIC FEED -->
                    <div class="flex flex-col gap-4 overflow-y-auto max-h-[360px] pr-2 shadow-inner" id="reports-feed">
                        <!-- Loading State -->
                        <div class="text-center py-10 text-slate-500 text-xs">
                            <i class="fa-solid fa-spinner animate-spin text-xl mb-2 block"></i>
                            <span>Memuat laporan warga...</span>
                        </div>
                    </div>
                </div>

                <!-- COLUMN 2: GOTONG ROYONG TASKS BOARD -->
                <div class="glass-card p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-sm font-black text-gray flex items-center gap-2">
                                <i class="fa-solid fa-handshake text-amber-400"></i>
                                <span>Aksi Gotong Royong & Kerja Bakti</span>
                            </h4>
                            <span class="text-[10px] bg-slate-900 border border-white/5 text-slate-400 px-2 py-0.5 rounded" id="task-count">0 Aksi Terbuka</span>
                        </div>
                        <p class="text-xs text-slate-400 leading-relaxed mb-6">
                            Mari bergotong-royong! Gabung bersama tim relawan warga untuk membersihkan saluran air, membantu dapur umum, atau ronda pintu air.
                        </p>
                    </div>

                    <!-- COMMUNITY TASKS FEED -->
                    <div class="flex flex-col gap-4 overflow-y-auto max-h-[360px] pr-2 shadow-inner" id="tasks-feed">
                        <!-- Loading State -->
                        <div class="text-center py-10 text-slate-500 text-xs">
                            <i class="fa-solid fa-spinner animate-spin text-xl mb-2 block"></i>
                            <span>Memuat aksi warga...</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="border-t border-white/5 bg-slate-950 py-8 px-6 mt-12 text-center">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-slate-500">
            <div>
                &copy; 2026 Deteksi Cuaca & Siaga Banjir Kecamatan Bojongsoang.
            </div>
            <div class="text-[10px] text-slate-600">
                Peringatan dini didasarkan pada perhitungan meteorologi ilmiah curah hujan berkelanjutan.
            </div>
        </div>
    </footer>

    <!-- MODAL 1: SUBMIT FLOOD REPORT -->
    <div id="report-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="glass-card w-full max-w-lg p-6 bg-slate-900 border border-white/10 shadow-2xl relative">
            <button onclick="closeModal('report-modal')" class="absolute top-4 right-4 text-slate-400 hover:text-white cursor-pointer">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>

            <h3 class="text-lg font-black mb-2 flex items-center gap-2 text-red-600">
                <i class="fa-solid fa-bullhorn animate-pulse"></i>
                <span>Laporkan Titik Genangan Air</span>
            </h3>
            <p class="text-xs text-slate-400 mb-6 leading-relaxed">
                Tuliskan kondisi riil banjir di tempat Anda untuk membantu memetakan daerah rawan bagi sesama warga Bojongsoang.
            </p>

            <form id="report-form" onsubmit="submitFloodReport(event)">
                <!-- Reporter Name -->
                <div class="mb-4">
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-2">Nama Pelapor / Warga</label>
                    <input type="text" id="rep-name" required placeholder="Contoh: Pak Herman RT 02" class="w-full glass-input p-3 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
                </div>

                <!-- Location -->
                <div class="mb-4">
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-2">Lokasi Genangan</label>
                    <select id="rep-location" required class="w-full glass-input p-3 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500">
                        <option value="" disabled selected>Pilih Desa / Lokasi</option>
                        <option value="Kampung Cienteung (RT 03/RW 20)">Kampung Cienteung (Bantaran Kali)</option>
                        <option value="Jalan Raya Bojongsoang (Depan Griya)">Jalan Raya Bojongsoang</option>
                        <option value="Desa Tegalluar (Area Dekat KCIC)">Desa Tegalluar</option>
                        <option value="Desa Bojongsari (Komplek Asri)">Desa Bojongsari</option>
                        <option value="Desa Lengkong (Dekat Telkom)">Desa Lengkong</option>
                        <option value="Desa Cipagalo (Dekat Hulu)">Desa Cipagalo</option>
                    </select>
                </div>

                <!-- Water Level -->
                <div class="mb-4">
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-2">Ketinggian Air (cm)</label>
                    <div class="flex items-center gap-3">
                        <input type="number" id="rep-level" required min="5" max="300" placeholder="Contoh: 40" class="w-full glass-input p-3 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500 font-mono">
                        <span class="text-sm font-bold text-slate-400 font-mono">CM</span>
                    </div>
                    <span class="text-[10px] text-slate-500 mt-1 block">5 - 30cm (Semata kaki), 30 - 70cm (Selutut), >100cm (Pinggang / Dada)</span>
                </div>

                <!-- Description -->
                <div class="mb-6">
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-2">Deskripsi Kondisi Lapangan</label>
                    <textarea id="rep-desc" rows="3" placeholder="Tuliskan detail kondisi saat ini (misal: air mengalir deras, hujan lebat masih turun, butuh perahu karet, dll)" class="w-full glass-input p-3 text-sm focus:border-red-500 focus:ring-1 focus:ring-red-500"></textarea>
                </div>

                <!-- Buttons -->
                <div class="flex gap-3">
                    <button type="button" onclick="closeModal('report-modal')" class="flex-1 bg-slate-800 hover:bg-slate-700 text-slate-400 hover:text-white py-3 rounded-xl font-bold transition text-xs cursor-pointer">
                        Batalkan
                    </button>
                    <button type="submit" class="flex-1 bg-red-600 hover:bg-red-500 text-white py-3 rounded-xl font-bold transition text-xs shadow-lg shadow-red-500/20 cursor-pointer">
                        <i class="fa-solid fa-paper-plane mr-1.5"></i> Kirim Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 2: INITIATE COMMUNITY TASK -->
    <div id="task-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="glass-card w-full max-w-lg p-6 bg-slate-900 border border-white/10 shadow-2xl relative">
            <button onclick="closeModal('task-modal')" class="absolute top-4 right-4 text-slate-400 hover:text-white cursor-pointer">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>

            <h3 class="text-lg font-black mb-2 flex items-center gap-2 text-amber-700">
                <i class="fa-solid fa-handshake-angle"></i>
                <span>Inisiasi Aksi Gotong Royong Baru</span>
            </h3>
            <p class="text-xs text-slate-400 mb-6 leading-relaxed">
                Buatlah inisiatif aksi sosial nyata seperti kerja bakti pembersihan sungai atau penggalangan bantuan untuk digerakkan secara bersama
            </p>

            <form id="task-form" onsubmit="submitCommunityTask(event)">
                <!-- Task Title -->
                <div class="mb-4">
                    <label class="block text-xs font-bold text-slate-300 uppercase mb-2">Nama Aksi Gotong Royong</label>
                    <input type="text" id="task-title" required placeholder="Contoh: Kerja Bakti Selokan RT 03" class="w-full glass-input p-3 text-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
                </div>

                <!-- Location -->
                <div class="mb-4">
                    <label class="block text-xs font-bold text-slate-300 uppercase mb-2">Lokasi Kegiatan</label>
                    <input type="text" id="task-location" required placeholder="Contoh: Desa Bojongsoang RT 03/RW 20" class="w-full glass-input p-3 text-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500">
                </div>

                <!-- Description -->
                <div class="mb-6">
                    <label class="block text-xs font-bold text-slate-300 uppercase mb-2">Rincian Kegiatan</label>
                    <textarea id="task-desc" rows="4" required placeholder="Rinci kegiatan yang akan dilakukan (Contoh: Mengangkat sampah plastik penyumbat gorong-gorong, warga diminta membawa cangkul/garukan sampah masing-masing)" class="w-full glass-input p-3 text-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500"></textarea>
                </div>

                <!-- Buttons -->
                <div class="flex gap-3">
                    <button type="button" onclick="closeModal('task-modal')" class="flex-1 bg-slate-800 hover:bg-slate-700 text-slate-400 hover:text-white py-3 rounded-xl font-bold transition text-xs cursor-pointer">
                        Batalkan
                    </button>
                    <button type="submit" class="flex-1 bg-amber-500 hover:bg-amber-400 text-slate-950 py-3 rounded-xl font-black transition text-xs shadow-lg shadow-amber-500/20 cursor-pointer">
                        <i class="fa-solid fa-people-carry-box mr-1.5"></i> Mulai Gotong Royong
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MAIN DASHBOARD CORE LOGIC (JAVASCRIPT) -->
    <script>
        // Global variables
        let isSimulating = false;
        let originalWeatherData = null;
        let reportsData = [];
        let tasksData = [];
        let weatherChart = null;
        window.hasTriggeredFloodAlert = false;
        window.hasTriggeredEwsAlert = false;

        // Fetch dashboard data on initialization
        document.addEventListener('DOMContentLoaded', () => {
            fetchDashboardData();
        });

        // Toggle Simulation Panel Overlay
        function toggleSimulation() {
            const panel = document.getElementById('simulation-panel');
            panel.classList.toggle('hidden');
        }

        // Toggle Simulation Mode Checked/Unchecked
        function toggleSimMode() {
            const isChecked = document.getElementById('sim-toggle').checked;
            isSimulating = isChecked;
            
            // Enable or disable inputs
            const curahSlider = document.getElementById('sim-curah');
            const durasiSlider = document.getElementById('sim-durasi');
            const curahCont = document.getElementById('sim-slider-curah-container');
            const durasiCont = document.getElementById('sim-slider-durasi-container');
            
            if (isChecked) {
                curahSlider.removeAttribute('disabled');
                durasiSlider.removeAttribute('disabled');
                curahCont.classList.remove('opacity-50');
                durasiCont.classList.remove('opacity-50');
                
                // Set initial values
                curahSlider.value = 15;
                durasiSlider.value = 2;
                
                // Notify user
                Swal.fire({
                    icon: 'warning',
                    title: 'Mode Simulasi Aktif!',
                    text: 'Ubah slider curah hujan & durasi di panel kanan untuk mendemonstrasikan perubahan status kebencanaan dan visualisasi peta.',
                    confirmButtonColor: '#3b82f6',
                    background: '#1e293b',
                    color: '#f8fafc'
                });
                
                updateSimData();
            } else {
                curahSlider.setAttribute('disabled', 'true');
                durasiSlider.setAttribute('disabled', 'true');
                curahCont.classList.add('opacity-50');
                durasiCont.classList.add('opacity-50');
                
                // Return to real weather
                if (originalWeatherData) {
                    applyWeatherData(originalWeatherData);
                }
                
                Swal.fire({
                    icon: 'info',
                    title: 'Mode Simulasi Dinonaktifkan',
                    text: 'Sistem kembali menampilkan data real-time satelit cuaca Bojongsoang.',
                    confirmButtonColor: '#10b981',
                    background: '#1e293b',
                    color: '#f8fafc'
                });
            }
        }

        // Fetch Core Data from Controller API
        function fetchDashboardData() {
            fetch('/api/dashboard')
                .then(response => response.json())
                .then(res => {
                    if (res.success) {
                        originalWeatherData = res.weather;
                        reportsData = res.reports;
                        tasksData = res.tasks;

                        // Render
                        if (!isSimulating) {
                            applyWeatherData(res.weather);
                        }
                        renderReports();
                        renderTasks();
                        initChart(res.weather.precipitation);
                    }
                })
                .catch(err => {
                    console.error('Error fetching dashboard:', err);
                });
        }

        // Apply Weather Data to GUI
        function applyWeatherData(data) {
            // Curah Hujan
            document.getElementById('val-curah').innerText = `${data.precipitation.toFixed(1)} mm`;
            // Durasi Hujan
            document.getElementById('val-durasi').innerText = `${data.rain_duration.toFixed(1)} Jam`;
            
            // Warnings Status Core Badge
            const badge = document.getElementById('warning-status-badge');
            const cardOuter = document.getElementById('warning-card-outer');
            const desc = document.getElementById('warning-desc');
            const actionBtn = document.getElementById('alert-action-btn');
            const glow = document.getElementById('warning-glow');

            badge.innerText = data.warning_status;
            desc.innerText = data.status_description;

            // Reset classes
            badge.className = 'text-5xl font-black tracking-widest px-8 py-3 rounded-2xl border shadow-lg uppercase transition duration-500 ';
            cardOuter.className = 'lg:col-span-2 glass-card p-6 flex flex-col justify-between min-h-[360px] relative overflow-hidden ';
            actionBtn.className = 'w-full md:w-auto text-xs px-4 py-2.5 rounded-lg font-bold transition duration-300 flex items-center justify-center gap-2 border border-white/5 cursor-pointer ';

            // Color-code the alerts
            if (data.warning_status === 'AMAN') {
                badge.classList.add('bg-emerald-500/20', 'text-emerald-400', 'border-emerald-500/30', 'pulse-emerald');
                actionBtn.classList.add('bg-emerald-600/10', 'hover:bg-emerald-600/20', 'text-emerald-400');
                actionBtn.innerHTML = '<i class="fa-solid fa-circle-check"></i> <span>Aman Beraktivitas</span>';
                glow.style.backgroundColor = 'rgba(16, 185, 129, 0.3)';
                updateMapColors('AMAN');
            } else if (data.warning_status === 'WASPADA') {
                badge.classList.add('bg-yellow-500/20', 'text-yellow-400', 'border-yellow-500/30', 'pulse-yellow');
                actionBtn.classList.add('bg-yellow-600/10', 'hover:bg-yellow-600/20', 'text-yellow-400');
                actionBtn.innerHTML = '<i class="fa-solid fa-triangle-exclamation"></i> <span>Waspada Genangan</span>';
                glow.style.backgroundColor = 'rgba(234, 179, 8, 0.3)';
                updateMapColors('WASPADA');
            } else if (data.warning_status === 'SIAGA') {
                badge.classList.add('bg-amber-500/20', 'text-amber-400', 'border-amber-500/30', 'pulse-amber');
                actionBtn.classList.add('bg-amber-600/20', 'hover:bg-amber-600/30', 'text-amber-400', 'animate-pulse');
                actionBtn.innerHTML = '<i class="fa-solid fa-person-running"></i> <span>Bersiap Evakuasi</span>';
                glow.style.backgroundColor = 'rgba(245, 158, 11, 0.4)';
                updateMapColors('SIAGA');
            } else if (data.warning_status === 'AWAS') {
                badge.classList.add('bg-red-500/20', 'text-red-400', 'border-red-500/30', 'pulse-red');
                cardOuter.classList.add('flash-red');
                actionBtn.classList.add('bg-red-600', 'hover:bg-red-500', 'text-white', 'animate-bounce');
                actionBtn.innerHTML = '<i class="fa-solid fa-bullhorn"></i> <span>EVAKUASI SEKARANG</span>';
                glow.style.backgroundColor = 'rgba(239, 68, 68, 0.5)';
                updateMapColors('AWAS');
            }

            // General Telemetry Panel Update
            document.getElementById('weather-temp').innerText = `${data.temp.toFixed(1)}°C`;
            document.getElementById('weather-feels').innerText = `${data.feels_like.toFixed(1)}°C`;
            document.getElementById('weather-humidity').innerText = `${data.humidity}%`;
            document.getElementById('weather-wind').innerText = `${data.wind_speed.toFixed(1)} km/j`;
            document.getElementById('weather-status-desc').innerText = data.description;

            // Icon Mapping
            const iconContainer = document.getElementById('weather-icon');
            iconContainer.className = 'w-16 h-16 rounded-2xl border flex items-center justify-center text-4xl ';
            if (data.warning_status === 'AMAN') {
                iconContainer.classList.add('bg-emerald-500/10', 'border-emerald-500/20', 'text-emerald-400');
                iconContainer.innerHTML = '<i class="fa-solid fa-cloud-sun"></i>';
            } else if (data.warning_status === 'WASPADA') {
                iconContainer.classList.add('bg-yellow-500/10', 'border-yellow-500/20', 'text-yellow-400');
                iconContainer.innerHTML = '<i class="fa-solid fa-cloud-rain"></i>';
            } else {
                iconContainer.classList.add('bg-red-500/10', 'border-red-500/20', 'text-red-400');
                iconContainer.innerHTML = '<i class="fa-solid fa-cloud-showers-heavy"></i>';
            }

            // Early Warning System (EWS): Pop-up Warning if rain has been falling for 2 hours or more
            if (data.rain_duration >= 2.0) {
                if (data.precipitation >= 20.0) {
                    // Critical flood danger alert
                    if (!window.hasTriggeredFloodAlert) {
                        window.hasTriggeredFloodAlert = true;
                        if (window.hasTriggeredEwsAlert) {
                            Swal.close();
                            window.hasTriggeredEwsAlert = false;
                        }
                        Swal.fire({
                            icon: 'error',
                            title: '🚨 PERINGATAN BAHAYA BANJIR!',
                            html: `
                                <div class="text-left text-xs leading-relaxed">
                                    <p class="mb-2 font-bold text-red-600 text-sm">Peringatan Kritis Sensor Bojongsoang!</p>
                                    <p class="mb-2">Telah terdeteksi <strong>Hujan Deras Kontinu selama ${data.rain_duration.toFixed(1)} Jam</strong> dengan akumulasi curah hujan mencapai <strong>${data.precipitation.toFixed(1)} mm</strong>.</p>
                                    <p class="mb-2 font-semibold">Dampak Terkini:</p>
                                    <ul class="list-disc pl-4 mb-3">
                                        <li>Aliran air drainase di Jalan Raya Bojongsoang terpantau meluap.</li>
                                        <li>Kawasan rawan banjir (seperti Cienteung & Tegalluar) terancam banjir tinggi.</li>
                                    </ul>
                                    <p class="font-bold text-red-600">SEGERA LAKUKAN LANGKAH ANTISIPASI DAN BERSIAP EVAKUASI!</p>
                                </div>
                            `,
                            confirmButtonColor: '#dc2626',
                            confirmButtonText: '<i class="fa-solid fa-person-running mr-1"></i> Saya Mengerti & Bersiap',
                            allowOutsideClick: false
                        });
                    }
                } else {
                    // EWS Waspada flood alert
                    if (!window.hasTriggeredEwsAlert) {
                        window.hasTriggeredEwsAlert = true;
                        if (window.hasTriggeredFloodAlert) {
                            Swal.close();
                            window.hasTriggeredFloodAlert = false;
                        }
                        Swal.fire({
                            icon: 'warning',
                            title: '⚠️ EARLY WARNING SYSTEM: WASPADA BANJIR!',
                            html: `
                                <div class="text-left text-xs leading-relaxed">
                                    <p class="mb-2 font-bold text-amber-600 text-sm">Peringatan Dini Cuaca Bojongsoang!</p>
                                    <p class="mb-2">Telah terdeteksi kondisi <strong>Hujan Terus-Menerus selama ${data.rain_duration.toFixed(1)} Jam</strong> dengan curah hujan <strong>${data.precipitation.toFixed(1)} mm</strong>.</p>
                                    <p class="mb-2">Sesuai dengan protokol mitigasi bencana Bojongsoang, durasi hujan melebihi 2 jam meningkatkan status kesiapsiagaan menjadi <strong>WASPADA BANJIR</strong>.</p>
                                    <p class="mb-2 font-semibold">Instruksi Keselamatan:</p>
                                    <ul class="list-disc pl-4 mb-3">
                                        <li>Pantau ketinggian air selokan dan saluran pembuangan di sekitar rumah Anda.</li>
                                        <li>Amankan dokumen dan barang elektronik penting ke tempat yang lebih tinggi.</li>
                                        <li>Jauhi bantaran Sungai Citarum dan saluran drainase utama.</li>
                                    </ul>
                                    <p class="font-bold text-amber-600 text-center mt-2">Tetap tenang dan siaga!</p>
                                </div>
                            `,
                            confirmButtonColor: '#d97706',
                            confirmButtonText: '<i class="fa-solid fa-eye mr-1"></i> Pantau Situasi',
                            allowOutsideClick: false
                        });
                    }
                }
            } else {
                // Reset alert trigger flags when duration is below 2 hours
                window.hasTriggeredFloodAlert = false;
                window.hasTriggeredEwsAlert = false;
            }
        }

        // Live Dynamic Map Coloring
        function updateMapColors(status) {
            const cipagalo = { dot: 'dot-cipagalo', badge: 'badge-cipagalo', map: 'map-cipagalo' };
            const lengkong = { dot: 'dot-lengkong', badge: 'badge-lengkong', map: 'map-lengkong' };
            const bojongsari = { dot: 'dot-bojongsari', badge: 'badge-bojongsari', map: 'map-bojongsari' };
            const tegalluar = { dot: 'dot-tegalluar', badge: 'badge-tegalluar', map: 'map-tegalluar' };
            const bojongsoang = { dot: 'dot-bojongsoang-desa', badge: 'badge-bojongsoang-desa', map: 'map-bojongsoang-desa' };

            // Helper to set element state
            function setDistState(dist, color, label) {
                const dot = document.getElementById(dist.dot);
                const badge = document.getElementById(dist.badge);
                const map = document.getElementById(dist.map);

                if (!dot || !badge || !map) return;

                // Reset
                dot.className = 'w-2.5 h-2.5 rounded-full ';
                badge.className = 'text-[9px] font-bold px-2 py-0.5 rounded border uppercase ';
                map.className = 'map-district p-3 rounded-xl border flex items-center justify-between transition duration-300 ';

                if (color === 'emerald') {
                    dot.classList.add('bg-emerald-500', 'shadow-lg', 'shadow-emerald-500/20');
                    badge.classList.add('text-emerald-400', 'bg-emerald-500/10', 'border-emerald-500/10');
                    map.classList.add('bg-slate-950/60', 'border-white/5');
                } else if (color === 'yellow') {
                    dot.classList.add('bg-yellow-500', 'shadow-lg', 'shadow-yellow-500/20');
                    badge.classList.add('text-yellow-400', 'bg-yellow-500/10', 'border-yellow-500/10');
                    map.classList.add('bg-slate-900/60', 'border-yellow-500/10');
                } else if (color === 'amber') {
                    dot.classList.add('bg-amber-500', 'shadow-lg', 'shadow-amber-500/20', 'animate-ping');
                    badge.classList.add('text-amber-400', 'bg-amber-500/10', 'border-amber-500/10');
                    map.classList.add('bg-slate-900/70', 'border-amber-500/20');
                } else if (color === 'red') {
                    dot.classList.add('bg-red-500', 'shadow-lg', 'shadow-red-500/20', 'animate-ping');
                    badge.classList.add('text-red-400', 'bg-red-500/10', 'border-red-500/10');
                    map.classList.add('bg-red-950/20', 'border-red-500/20');
                }
                badge.innerText = label;
            }

            if (status === 'AMAN') {
                setDistState(cipagalo, 'emerald', 'Aman');
                setDistState(lengkong, 'emerald', 'Aman');
                setDistState(bojongsari, 'emerald', 'Aman');
                setDistState(tegalluar, 'emerald', 'Aman');
                setDistState(bojongsoang, 'emerald', 'Aman');
            } else if (status === 'WASPADA') {
                setDistState(cipagalo, 'emerald', 'Aman');
                setDistState(lengkong, 'emerald', 'Aman');
                setDistState(bojongsari, 'yellow', 'Waspada');
                setDistState(tegalluar, 'yellow', 'Waspada');
                setDistState(bojongsoang, 'yellow', 'Waspada');
            } else if (status === 'SIAGA') {
                setDistState(cipagalo, 'yellow', 'Waspada');
                setDistState(lengkong, 'yellow', 'Waspada');
                setDistState(bojongsari, 'amber', 'Siaga');
                setDistState(tegalluar, 'amber', 'Siaga');
                setDistState(bojongsoang, 'amber', 'Siaga');
            } else if (status === 'AWAS') {
                setDistState(cipagalo, 'yellow', 'Waspada');
                setDistState(lengkong, 'amber', 'Siaga');
                setDistState(bojongsari, 'red', 'AWAS / BANJIR');
                setDistState(tegalluar, 'red', 'AWAS / BANJIR');
                setDistState(bojongsoang, 'red', 'AWAS / BANJIR');
            }
        }

        // Live Simulation Data Computations & Visuals
        function updateSimData() {
            if (!isSimulating) return;

            const curahVal = parseFloat(document.getElementById('sim-curah').value);
            const durasiVal = parseFloat(document.getElementById('sim-durasi').value);

            // Display text
            document.getElementById('sim-curah-value').innerText = `${curahVal.toFixed(1)} mm`;
            document.getElementById('sim-durasi-value').innerText = `${durasiVal.toFixed(1)} Jam`;

            // Calculate state
            let status = 'AMAN';
            let color = 'emerald';
            let desc = 'Kondisi cuaca Bojongsoang terpantau aman. Aktivitas warga dapat berjalan normal.';

            if (curahVal > 50.0 || durasiVal > 6.0) {
                status = 'AWAS';
                color = 'red';
                desc = 'Bahaya! Curah hujan ekstrem terdeteksi. Risiko banjir besar di area rawan (Cienteung, Tegalluar). Segera lakukan gotong royong evakuasi mandiri!';
            } else if (curahVal > 20.0 || durasiVal > 3.0) {
                status = 'SIAGA';
                color = 'amber';
                desc = 'Siaga! Curah hujan tinggi berlangsung lama. Genangan air mulai naik di beberapa gang Cienteung. Amankan barang berharga ke lantai atas.';
            } else if (curahVal > 5.0 || durasiVal > 1.0) {
                status = 'WASPADA';
                color = 'yellow';
                desc = 'Waspada! Hujan sedang terpantau kontinu. Potensi genangan air 10-20 cm di jalan utama raya Bojongsoang. Kurangi kecepatan berkendara.';
            }

            // Update Simulation panel output preview
            const previewBadge = document.getElementById('sim-preview-badge');
            previewBadge.innerText = status;
            previewBadge.className = `px-3 py-1 rounded-full text-xs font-black tracking-wider uppercase border `;
            
            if (color === 'emerald') previewBadge.classList.add('bg-emerald-500/20', 'text-emerald-400', 'border-emerald-500/30');
            if (color === 'yellow') previewBadge.classList.add('bg-yellow-500/20', 'text-yellow-400', 'border-yellow-500/30');
            if (color === 'amber') previewBadge.classList.add('bg-amber-500/20', 'text-amber-400', 'border-amber-500/30');
            if (color === 'red') previewBadge.classList.add('bg-red-500/20', 'text-red-400', 'border-red-500/30');

            document.getElementById('sim-preview-desc').innerText = desc;

            // Generate full synthetic weather dataset for DOM
            const simulatedWeather = {
                temp: 26.5 - (durasiVal * 0.4), // Rain cools down temp
                feels_like: 28.0 - (durasiVal * 0.3),
                humidity: Math.min(82 + Math.round(durasiVal * 3), 100),
                precipitation: curahVal,
                rain_duration: durasiVal,
                wind_speed: 8.5 + (curahVal * 0.25),
                weather_code: curahVal > 50 ? 95 : (curahVal > 20 ? 65 : (curahVal > 5 ? 61 : 3)),
                description: curahVal > 50 ? 'Hujan Badai Petir Ekstrem' : (curahVal > 20 ? 'Hujan Lebat Berkelanjutan' : (curahVal > 5 ? 'Hujan Ringan-Sedang' : 'Mendung Tipis')),
                warning_status: status,
                warning_color: color,
                status_description: desc
            };

            applyWeatherData(simulatedWeather);
            updateChartData(curahVal);
        }

        // Render Reports feed
        function renderReports() {
            const feed = document.getElementById('reports-feed');
            const count = document.getElementById('report-count');
            
            if (reportsData.length === 0) {
                feed.innerHTML = `
                    <div class="text-center py-10 text-slate-500 text-xs">
                        <i class="fa-solid fa-folder-open text-xl mb-2 block"></i>
                        <span>Belum ada laporan genangan masuk hari ini. Aman!</span>
                    </div>`;
                count.innerText = '0 Laporan Aktif';
                return;
            }

            count.innerText = `${reportsData.length} Laporan Aktif`;
            feed.innerHTML = reportsData.map(rep => {
                const date = new Date(rep.created_at);
                const timeStr = date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB';
                
                // Color mapping for water level severity
                let levelColor = 'text-yellow-400 bg-yellow-500/10 border-yellow-500/20';
                if (rep.water_level > 80) {
                    levelColor = 'text-red-400 bg-red-500/10 border-red-500/20';
                } else if (rep.water_level < 30) {
                    levelColor = 'text-emerald-400 bg-emerald-500/10 border-emerald-500/20';
                }

                // Status tag mapping
                let statusBadge = `<span class="text-[9px] font-bold text-slate-400 bg-slate-900 border border-slate-700 px-2 py-0.5 rounded">Menunggu Verifikasi</span>`;
                if (rep.status === 'Verified') {
                    statusBadge = `<span class="text-[9px] font-bold text-blue-400 bg-blue-500/10 border border-blue-500/20 px-2 py-0.5 rounded flex items-center gap-1"><i class="fa-solid fa-circle-check"></i> Terverifikasi</span>`;
                } else if (rep.status === 'Resolved') {
                    statusBadge = `<span class="text-[9px] font-bold text-emerald-400 bg-emerald-500/10 border border-emerald-500/20 px-2 py-0.5 rounded flex items-center gap-1"><i class="fa-solid fa-check-double"></i> Surut / Selesai</span>`;
                }

                return `
                <div class="bg-slate-950/60 p-4 rounded-xl border border-white/5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1.5 flex-wrap">
                            <span class="text-xs font-bold text-slate-900">${rep.reporter_name}</span>
                            <span class="text-[10px] text-slate-500 font-mono">${timeStr}</span>
                            ${statusBadge}
                        </div>
                        <div class="text-[11px] text-slate-400 mb-1 flex items-center gap-1">
                            <i class="fa-solid fa-location-dot text-slate-500 text-xs"></i>
                            <span class="font-semibold text-slate-300">${rep.location}</span>
                        </div>
                        <p class="text-xs text-slate-400 leading-relaxed font-medium">${rep.description}</p>
                    </div>
                    <div class="flex flex-col items-center md:items-end justify-center min-w-[90px] p-2 bg-slate-900/60 rounded-lg border border-white/5">
                        <span class="text-[9px] text-slate-500 font-bold uppercase">Ketinggian Air</span>
                        <div class="text-xl font-black font-mono mt-0.5 ${levelColor.split(' ')[0]}">${rep.water_level} cm</div>
                        <span class="text-[8px] text-slate-500 mt-0.5">Water gauge</span>
                    </div>
                </div>
                `;
            }).join('');
        }

        // Render Gotong Royong Tasks Board
        function renderTasks() {
            const feed = document.getElementById('tasks-feed');
            const count = document.getElementById('task-count');

            if (tasksData.length === 0) {
                feed.innerHTML = `
                    <div class="text-center py-10 text-slate-500 text-xs">
                        <i class="fa-solid fa-handshake-slash text-xl mb-2 block"></i>
                        <span>Belum ada rencana gotong royong saat ini.</span>
                    </div>`;
                count.innerText = '0 Aksi Terbuka';
                return;
            }

            count.innerText = `${tasksData.length} Aksi Terbuka`;
            feed.innerHTML = tasksData.map(task => {
                let statusBadge = `<span class="text-[9px] font-bold text-amber-400 bg-amber-500/10 border border-amber-500/20 px-2 py-0.5 rounded">Persiapan</span>`;
                if (task.status === 'Aktif') {
                    statusBadge = `<span class="text-[9px] font-bold text-red-400 bg-red-500/10 border border-red-500/20 px-2 py-0.5 rounded flex items-center gap-1 animate-pulse"><i class="fa-solid fa-fire-flame-simple"></i> Berlangsung</span>`;
                } else if (task.status === 'Selesai') {
                    statusBadge = `<span class="text-[9px] font-bold text-emerald-400 bg-emerald-500/10 border border-emerald-500/20 px-2 py-0.5 rounded flex items-center gap-1"><i class="fa-solid fa-check"></i> Selesai</span>`;
                }

                return `
                <div class="bg-slate-950/60 p-4 rounded-xl border border-white/5 flex flex-col justify-between gap-4">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-black text-slate-900">${task.title}</span>
                            ${statusBadge}
                        </div>
                        <div class="text-[10px] text-slate-400 font-bold mb-2 flex items-center gap-1">
                            <i class="fa-solid fa-location-dot text-slate-500 text-xs"></i>
                            <span>${task.location}</span>
                        </div>
                        <p class="text-xs text-slate-400 leading-relaxed">${task.description}</p>
                    </div>

                    <div class="flex items-center justify-between border-t border-white/5 pt-3.5 mt-1">
                        <div class="flex items-center gap-2">
                            <div class="flex -space-x-2">
                                <div class="w-6 h-6 rounded-full bg-blue-500/20 border border-white/10 flex items-center justify-center text-[9px] font-bold text-blue-400">W</div>
                                <div class="w-6 h-6 rounded-full bg-amber-500/20 border border-white/10 flex items-center justify-center text-[9px] font-bold text-amber-400">R</div>
                                <div class="w-6 h-6 rounded-full bg-emerald-500/20 border border-white/10 flex items-center justify-center text-[9px] font-bold text-emerald-400">G</div>
                            </div>
                            <span class="text-[10px] text-slate-400 font-bold font-mono">
                                <span id="vol-count-${task.id}">${task.volunteers_count}</span> Warga Terdaftar
                            </span>
                        </div>

                        ${task.status !== 'Selesai' ? `
                        <button onclick="joinGotongRoyong(${task.id})" class="text-[10px] bg-amber-500 hover:bg-amber-400 text-slate-950 px-3.5 py-1.5 rounded-lg font-extrabold transition flex items-center gap-1.5 cursor-pointer">
                            <i class="fa-solid fa-handshake"></i> Ikut Aksi
                        </button>
                        ` : `
                        <span class="text-[10px] text-emerald-400 font-bold flex items-center gap-1"><i class="fa-solid fa-circle-check"></i> Kontribusi Selesai</span>
                        `}
                    </div>
                </div>
                `;
            }).join('');
        }

        // Action Join gotong royong via backend API
        function joinGotongRoyong(id) {
            fetch(`/api/tasks/${id}/join`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Aksi Gotong Royong Dicatat!',
                        text: 'Luar biasa! Terima kasih atas solidaritas Anda.',
                        confirmButtonColor: '#f59e0b',
                        background: '#1e293b',
                        color: '#f8fafc'
                    });

                    // Update UI internally to avoid full reload
                    const volEl = document.getElementById(`vol-count-${id}`);
                    if (volEl) {
                        volEl.innerText = parseInt(volEl.innerText) + 1;
                    }
                    
                    // Re-sync after alert
                    setTimeout(fetchDashboardData, 1000);
                }
            })
            .catch(err => console.error(err));
        }

        // Submit Flood report via backend API
        function submitFloodReport(event) {
            event.preventDefault();
            
            const payload = {
                reporter_name: document.getElementById('rep-name').value,
                location: document.getElementById('rep-location').value,
                water_level: parseInt(document.getElementById('rep-level').value),
                description: document.getElementById('rep-desc').value,
            };

            fetch('/api/reports', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(payload)
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    closeModal('report-modal');
                    Swal.fire({
                        icon: 'success',
                        title: 'Laporan Dikirim!',
                        text: 'Terima kasih, laporan Anda membantu memetakan bencana untuk keselamatan sesama warga.',
                        confirmButtonColor: '#ef4444',
                        background: '#1e293b',
                        color: '#f8fafc'
                    });
                    
                    // Reset form
                    document.getElementById('report-form').reset();
                    // Refetch
                    fetchDashboardData();
                }
            })
            .catch(err => {
                console.error(err);
                Swal.fire({
                    icon: 'error',
                    title: 'Laporan Gagal',
                    text: 'Terjadi kendala dalam pengiriman laporan. Silakan coba lagi.',
                    confirmButtonColor: '#3b82f6',
                    background: '#1e293b',
                    color: '#f8fafc'
                });
            });
        }

        // Submit Gotong Royong Task via backend API
        function submitCommunityTask(event) {
            event.preventDefault();

            const payload = {
                title: document.getElementById('task-title').value,
                location: document.getElementById('task-location').value,
                description: document.getElementById('task-desc').value,
            };

            fetch('/api/tasks', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(payload)
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    closeModal('task-modal');
                    Swal.fire({
                        icon: 'success',
                        title: 'Inisiasi Gotong Royong Sukses!',
                        text: 'Aksi kepedulian Anda telah terbit di papan pengumuman.',
                        confirmButtonColor: '#f59e0b',
                        background: '#1e293b',
                        color: '#f8fafc'
                    });

                    // Reset form
                    document.getElementById('task-form').reset();
                    // Refetch
                    fetchDashboardData();
                }
            })
            .catch(err => {
                console.error(err);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Membuat Aksi',
                    text: 'Terjadi kendala dalam pengiriman aksi gotong-royong.',
                    confirmButtonColor: '#3b82f6',
                    background: '#1e293b',
                    color: '#f8fafc'
                });
            });
        }

        // Modal triggers
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
        }

        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
        }

        // Highcharts / Chart JS initialization
        function initChart(liveRainSum) {
            const ctx = document.getElementById('weather-chart').getContext('2d');
            
            // Build simple mock hourly curve centered around current liveRainSum
            const rainSum = liveRainSum || 1.2;
            const labels = ['06:00', '08:00', '10:00', '12:00', '14:00', '16:00', '18:00', '20:00', '22:00', '00:00', '02:00', '04:00'];
            const dataPoints = [0, 0, 0.2, 0.5, rainSum * 0.8, rainSum * 1.5, rainSum * 2.2, rainSum * 1.2, rainSum * 0.4, 0, 0, 0];

            weatherChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Intensitas Curah Hujan (mm/jam)',
                        data: dataPoints,
                        borderColor: '#3b82f6',
                        borderWidth: 3,
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#60a5fa',
                        pointBorderColor: '#1d4ed8',
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(255, 255, 255, 0.05)',
                                drawTicks: false
                            },
                            ticks: {
                                color: '#94a3b8',
                                font: { size: 10 }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#94a3b8',
                                font: { size: 10 }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            titleColor: '#fff',
                            bodyColor: '#3b82f6',
                            borderColor: 'rgba(255,255,255,0.1)',
                            borderWidth: 1,
                            cornerRadius: 8,
                            padding: 10
                        }
                    }
                }
            });
        }

        // Live dynamic chart updates for simulation sliders
        function updateChartData(sliderValue) {
            if (!weatherChart) return;
            
            // Recompute synthetic hourly distribution of rain intensity
            const mult = sliderValue || 1.0;
            const syntheticPoints = [
                0, 
                0, 
                mult * 0.1, 
                mult * 0.3, 
                mult * 0.9, 
                mult * 1.6, 
                mult * 2.5, 
                mult * 1.3, 
                mult * 0.4, 
                mult * 0.1, 
                0, 
                0
            ];

            weatherChart.data.datasets[0].data = syntheticPoints;
            
            // Adjust chart color for heavy/danger simulations
            if (sliderValue > 50.0) {
                weatherChart.data.datasets[0].borderColor = '#ef4444';
                weatherChart.data.datasets[0].backgroundColor = 'rgba(239, 68, 68, 0.1)';
                weatherChart.data.datasets[0].pointBackgroundColor = '#f87171';
                weatherChart.data.datasets[0].pointBorderColor = '#991b1b';
            } else if (sliderValue > 20.0) {
                weatherChart.data.datasets[0].borderColor = '#f59e0b';
                weatherChart.data.datasets[0].backgroundColor = 'rgba(245, 158, 11, 0.1)';
                weatherChart.data.datasets[0].pointBackgroundColor = '#fbbf24';
                weatherChart.data.datasets[0].pointBorderColor = '#9a3412';
            } else {
                weatherChart.data.datasets[0].borderColor = '#3b82f6';
                weatherChart.data.datasets[0].backgroundColor = 'rgba(59, 130, 246, 0.1)';
                weatherChart.data.datasets[0].pointBackgroundColor = '#60a5fa';
                weatherChart.data.datasets[0].pointBorderColor = '#1d4ed8';
            }

            weatherChart.update();
        }
    </script>
</body>
</html>
