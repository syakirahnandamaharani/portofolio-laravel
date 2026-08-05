<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syakirah Maharani | Portfolio</title>
    
    <!-- TAILWIND CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- ALPINE JS UNTUK ANIMASI SCROLL & INTERAKSI INTERAKTIF -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        denim: {
                            100: '#e0e7ff',
                            200: '#c7d2fe',
                            300: '#a5b4fc',
                            500: '#3b82f6',
                            600: '#2563eb',
                            800: '#1e3a8a',
                            900: '#111827',
                            nav: '#1b2a4a'
                        }
                    }
                }
            }
        }
    </script>

    <style>
        /* MENGHINDARI FLICKER ALPINE JS SEBELUM DI-LOAD */
        [x-cloak] { display: none !important; }

        /* ==================== BACKGROUND KREASI TIAP SECTION ==================== */

        /* SECTION 1: RETRO GRID LINES & LASER SCAN */
        .bg-section-1 {
            background-size: 32px 32px;
            background-image: 
                linear-gradient(to right, rgba(37, 99, 235, 0.08) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(37, 99, 235, 0.08) 1px, transparent 1px);
        }

        @keyframes scanline {
            0% { transform: translateY(-100%); }
            100% { transform: translateY(1000%); }
        }

        .animate-scan {
            animation: scanline 8s linear infinite;
        }

        /* SECTION 2: BUBBLES ANIMATION */
        .bg-section-2 {
            background: linear-gradient(135deg, #f8fafc 0%, #eff6ff 100%);
        }

        @keyframes bubbleRise {
            0% {
                transform: translateY(100px) scale(0.8);
                opacity: 0;
            }
            50% {
                opacity: 0.6;
            }
            100% {
                transform: translateY(-500px) scale(1.2);
                opacity: 0;
            }
        }

        .bubble {
            position: absolute;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, rgba(59, 130, 246, 0.25), rgba(147, 197, 253, 0.05));
            border: 1px solid rgba(147, 197, 253, 0.3);
            animation: bubbleRise 12s infinite ease-in-out;
            pointer-events: none;
        }

        .bubble:nth-child(1) { width: 90px; h-90px; left: 10%; animation-duration: 10s; animation-delay: 0s; }
        .bubble:nth-child(2) { width: 140px; h-140px; left: 25%; animation-duration: 15s; animation-delay: 2s; }
        .bubble:nth-child(3) { width: 60px; h-60px; left: 45%; animation-duration: 8s; animation-delay: 1s; }
        .bubble:nth-child(4) { width: 110px; h-110px; left: 70%; animation-duration: 14s; animation-delay: 4s; }
        .bubble:nth-child(5) { width: 80px; h-80px; left: 85%; animation-duration: 11s; animation-delay: 3s; }

        /* SECTION 3: RADIAL TECH DOTS */
        .bg-section-3 {
            background-color: #fafafa;
            background-image: radial-gradient(rgba(30, 58, 138, 0.12) 1.5px, transparent 1.5px);
            background-size: 20px 20px;
        }

        /* SECTION 4: GLOWING WAVE & MESH GRADIENT */
        .bg-section-4 {
            background: #0f172a;
        }

        @keyframes floatGlow {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(30px, -20px) scale(1.15); }
        }

        .animate-glow-blob {
            animation: floatGlow 8s ease-in-out infinite;
        }

        /* SECTION 5: GEOMETRIC CROSSES MESH */
        .bg-section-5 {
            background-color: #f8fafc;
            background-image:  radial-gradient(#2563eb 0.65px, transparent 0.65px), radial-gradient(#2563eb 0.65px, #f8fafc 0.65px);
            background-size: 26px 26px;
            background-position: 0 0, 13px 13px;
            opacity: 0.95;
        }

        /* ==================== MARQUEE & UTILITIES ==================== */
        @keyframes marqueeSmooth {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }

        .marquee-container {
            display: flex;
            width: max-content;
            animation: marqueeSmooth 20s linear infinite;
        }

        .marquee-container:hover {
            animation-play-state: paused;
        }

        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }

        @keyframes pulseGlow {
            0%, 100% { opacity: 0.4; transform: scale(1); }
            50% { opacity: 0.8; transform: scale(1.05); }
        }

        .animate-float {
            animation: floatSlow 4s ease-in-out infinite;
        }

        .animate-glow {
            animation: pulseGlow 3s ease-in-out infinite;
        }

        .motion-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .motion-card:hover {
            transform: translateY(-6px) scale(1.01);
            box-shadow: 10px 10px 0px #111827;
        }
    </style>
</head>
<body x-data="{ activeCategory: 'all' }" class="bg-slate-50 text-slate-800 font-sans antialiased min-h-screen flex flex-col justify-between overflow-x-hidden">

    <!-- NAVBAR -->
    <nav class="w-full bg-white/90 backdrop-blur-md border-b-2 border-denim-900 sticky top-0 z-50 px-8 py-4">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <a href="#about" class="flex items-center gap-2 group cursor-pointer">
                <div class="w-3.5 h-3.5 bg-blue-600 rounded-sm group-hover:rotate-45 transition-transform duration-300"></div>
                <span class="font-extrabold text-denim-900 text-lg tracking-tight uppercase">SYAKIRAH <span class="text-blue-600">.DEV</span></span>
            </a>
            <div class="hidden md:flex items-center gap-8 text-xs font-bold uppercase tracking-wider text-denim-900">
                <a href="#about" class="hover:text-blue-600 hover:scale-105 transition-all">ABOUT</a>
                <a href="#projects" class="hover:text-blue-600 hover:scale-105 transition-all">PROJECTS</a>
                <a href="#skills" class="hover:text-blue-600 hover:scale-105 transition-all">SKILLS</a>
                <a href="#vision" class="hover:text-blue-600 hover:scale-105 transition-all">VISION</a>
                <a href="#contact" class="bg-denim-900 text-white px-5 py-2.5 rounded-lg hover:bg-blue-600 hover:shadow-lg transition-all active:scale-95">CONTACT ME</a>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="w-full">

        <!-- SECTION 1: HERO / ABOUT (BACKGROUND 1: RETRO GRID LINES & SCANNER) -->
        <section id="about" class="relative overflow-hidden bg-section-1 border-b-2 border-denim-900/10 py-16">
            <!-- SCANNING LINE EFFECT -->
            <div class="absolute inset-x-0 h-16 bg-gradient-to-b from-blue-500/0 via-blue-500/10 to-blue-500/0 pointer-events-none animate-scan"></div>

            <div class="max-w-6xl mx-auto px-6 relative z-10"
                 x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)">
                
                <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center transition-all duration-700 transform"
                     :class="show ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'">
                    
                    <!-- LEFT COLUMN -->
                    <div class="md:col-span-7">
                        <span class="text-xs font-bold text-denim-900 border-2 border-denim-900 bg-blue-100/80 px-3 py-1 rounded-md uppercase tracking-wider inline-block mb-6 shadow-[2px_2px_0px_#111827] hover:rotate-1 transition-transform">
                            SMK TELKOM MAKASSAR
                        </span>
                        
                        <h1 class="text-4xl md:text-5xl font-black text-denim-900 leading-tight tracking-tight mb-3">
                            BUILDING HIGH QUALITY <br>
                            <span class="text-blue-600 relative inline-block underline decoration-blue-500 decoration-4 underline-offset-4 hover:scale-105 transition-transform origin-left">DESKTOP APPS</span>
                        </h1>

                        <p class="text-sm font-extrabold text-blue-900 tracking-wider uppercase mb-6">
                            SYAKIRAH MAHARANI — DESKTOP APP DEVELOPER
                        </p>

                        <div class="bg-white/90 backdrop-blur-sm border-l-4 border-blue-600 p-4 rounded-r-xl mb-8 shadow-sm hover:border-blue-800 transition-colors">
                            <p class="text-slate-700 text-sm font-medium italic">
                                "Creating intuitive, high performance, and visually appealing desktop software."
                            </p>
                        </div>

                        <div class="flex flex-wrap gap-4 text-xs font-bold">
                            <a href="#projects" class="bg-denim-900 text-white px-6 py-3 rounded-xl border-2 border-denim-900 shadow-[4px_4px_0px_#2563eb] hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all">
                                EXPLORE PROJECTS ↗
                            </a>
                            <a href="#contact" class="bg-white text-denim-900 px-6 py-3 rounded-xl border-2 border-denim-900 shadow-[4px_4px_0px_#111827] hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all">
                                CONTACT ME
                            </a>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN: DEVELOPER PROFILE CARD -->
                    <div class="md:col-span-5 flex justify-center animate-float">
                        <div class="w-full bg-white border-2 border-denim-900 rounded-2xl p-6 shadow-[8px_8px_0px_#111827] relative overflow-hidden group">
                            <div class="absolute -right-10 -top-10 w-32 h-32 bg-blue-400/20 rounded-full blur-2xl animate-glow"></div>

                            <div class="flex justify-between items-center mb-4 border-b border-slate-200 pb-3">
                                <span class="text-xs font-mono font-bold text-slate-700 tracking-wider uppercase">DEVELOPER PROFILE</span>
                                <div class="flex gap-1.5">
                                    <div class="w-2.5 h-2.5 rounded-full bg-blue-200 group-hover:scale-125 transition-transform"></div>
                                    <div class="w-2.5 h-2.5 rounded-full bg-blue-400 group-hover:scale-125 transition-transform delay-75"></div>
                                    <div class="w-2.5 h-2.5 rounded-full bg-blue-600 group-hover:scale-125 transition-transform delay-150"></div>
                                </div>
                            </div>

                            <div class="space-y-3 font-mono text-xs">
                                <div class="flex"><span class="text-blue-600 font-bold w-24">NAME:</span> <span class="text-slate-800 font-semibold">Syakirah Maharani</span></div>
                                <div class="flex"><span class="text-blue-600 font-bold w-24">ROLE:</span> <span class="text-slate-800 font-semibold">Desktop App Dev</span></div>
                                <div class="flex"><span class="text-blue-600 font-bold w-24">CORE:</span> <span class="text-slate-800 font-semibold">C#, Java, C++</span></div>
                                <div class="flex"><span class="text-blue-600 font-bold w-24">LOCATION:</span> <span class="text-slate-800 font-semibold">Makassar, ID</span></div>
                            </div>

                            <div class="mt-6 pt-4 border-t border-slate-100 flex justify-between items-center">
                                <span class="text-[11px] font-mono text-blue-600 font-bold uppercase">STATUS</span>
                                <span class="bg-blue-100 text-blue-800 font-mono text-[11px] font-bold px-3 py-1 rounded-md border border-blue-200 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-blue-600 animate-ping"></span>
                                    Available
                                </span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- SECTION 2: FEATURED PROJECTS (BACKGROUND 2: FLOATING BUBBLES) -->
        <section id="projects" class="relative overflow-hidden bg-section-2 border-b-2 border-denim-900/10 py-16"
                 x-data="{ 
                     openModal: false, 
                     selectedProject: {},
                     showProject(title, category, image, desc, tags, fullDesc, features) {
                         this.selectedProject = { title, category, image, desc, tags, fullDesc, features };
                         this.openModal = true;
                     }
                 }">
            
            <!-- BUBBLES CONTAINER -->
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div class="bubble"></div>
                <div class="bubble"></div>
                <div class="bubble"></div>
                <div class="bubble"></div>
                <div class="bubble"></div>
            </div>

            <div class="max-w-6xl mx-auto px-6 relative z-10">
                <div class="flex justify-between items-center mb-10 border-b-2 border-denim-900 pb-4 bg-white/50 backdrop-blur-xs p-2 rounded-xl">
                    <div>
                        <span class="text-xs font-extrabold text-blue-600 uppercase tracking-widest block mb-1">Portfolio</span>
                        <h2 class="text-3xl md:text-4xl font-extrabold text-denim-900">FEATURED PROJECTS</h2>
                    </div>
                    <span class="text-xs font-bold text-blue-900 border border-blue-300 px-3 py-1 rounded-full bg-blue-50 uppercase tracking-wider animate-pulse">
                        SELECTED WORKS ✦
                    </span>
                </div>

                <!-- GRID 3 KOLOM -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">

                    <!-- CARD 1 -->
                    <div class="bg-white/95 border-2 border-denim-900 rounded-2xl p-5 shadow-[6px_6px_0px_#111827] flex flex-col justify-between motion-card">
                        <div>
                            <div class="w-full h-48 border-2 border-denim-900 rounded-xl overflow-hidden mb-5 relative bg-slate-100 group">
                                <span class="absolute top-3 left-3 bg-denim-900 text-white text-[10px] font-extrabold uppercase px-2.5 py-1 rounded-md z-10">
                                    MOBILE APP
                                </span>
                                <img src="{{ asset('images/To-Do List.png') }}" alt="To Do List App" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            </div>

                            <h3 class="text-base font-extrabold text-denim-900 mb-2 uppercase tracking-tight">
                                TO-DO LIST KIRESHAA APP
                            </h3>
                            <p class="text-xs text-slate-600 leading-relaxed mb-4">
                                Aplikasi manajemen tugas harian siswa yang membantu mengatur jadwal mata pelajaran dan pengumpulan tugas sekolah agar lebih terorganisir.
                            </p>

                            <div class="flex flex-wrap gap-1.5 mb-6">
                                <span class="text-[11px] font-bold bg-blue-50 text-blue-900 border border-blue-200 px-2.5 py-1 rounded-md">React Native</span>
                                <span class="text-[11px] font-bold bg-blue-50 text-blue-900 border border-blue-200 px-2.5 py-1 rounded-md">JavaScript</span>
                            </div>
                        </div>

                        <button 
                            @click="showProject(
                                'TO-DO LIST KIRESHAA APP',
                                'MOBILE APP',
                                '{{ asset('images/To-Do List.png') }}',
                                'Aplikasi manajemen tugas harian siswa yang membantu mengatur jadwal mata pelajaran dan pengumpulan tugas sekolah agar lebih terorganisir.',
                                ['React Native', 'JavaScript'],
                                'Kireshaa App dirancang khusus untuk membantu para siswa mengatasi kebingungan dalam mengelola tugas sekolah yang menumpuk. Dengan antarmuka yang bersih dan intuitif, aplikasi ini menyediakan pengingat jadwal otomatis, penanda prioritas tugas, serta grafik progress penyelesaian.',
                                ['Notifikasi Pengingat Tugas Otomatis', 'Kategori Berdasarkan Mata Pelajaran', 'Kalkulasi Progress Tugas Harian', 'Mode Offline & Sync Local Storage']
                            )"
                            class="w-full text-center bg-denim-900 hover:bg-blue-600 text-white font-mono text-xs font-extrabold py-3 rounded-xl border-2 border-denim-900 transition-colors block active:scale-95">
                            VIEW PROJECT ↗
                        </button>
                    </div>

                    <!-- CARD 2 -->
                    <div class="bg-white/95 border-2 border-denim-900 rounded-2xl p-5 shadow-[6px_6px_0px_#111827] flex flex-col justify-between motion-card">
                        <div>
                            <div class="w-full h-48 border-2 border-denim-900 rounded-xl overflow-hidden mb-5 relative bg-slate-100 group">
                                <span class="absolute top-3 left-3 bg-denim-900 text-white text-[10px] font-extrabold uppercase px-2.5 py-1 rounded-md z-10">
                                    TABLET & POS APP
                                </span>
                                <img src="{{ asset('images/TNS2.jpeg') }}" alt="Kasir App" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            </div>

                            <h3 class="text-base font-extrabold text-denim-900 mb-2 uppercase tracking-tight">
                                TNS PROJECT APLIKASI KASIR RESTORAN SIJA PETTARANI
                            </h3>
                            <p class="text-xs text-slate-600 leading-relaxed mb-4">
                                Sistem kasir berbasis tablet untuk warkop dan café yang mencakup pencatatan transaksi cepat, rekap bahan baku, dan laporan keuangan harian.
                            </p>

                            <div class="flex flex-wrap gap-1.5 mb-6">
                                <span class="text-[11px] font-bold bg-blue-50 text-blue-900 border border-blue-200 px-2.5 py-1 rounded-md">Laravel</span>
                                <span class="text-[11px] font-bold bg-blue-50 text-blue-900 border border-blue-200 px-2.5 py-1 rounded-md">React</span>
                                <span class="text-[11px] font-bold bg-blue-50 text-blue-900 border border-blue-200 px-2.5 py-1 rounded-md">Vue</span>
                            </div>
                        </div>

                        <button 
                            @click="showProject(
                                'TNS PROJECT APLIKASI KASIR RESTORAN SIJA PETTARANI',
                                'TABLET & POS APP',
                                '{{ asset('images/TNS2.jpeg') }}',
                                'Sistem kasir berbasis tablet untuk warkop dan café yang mencakup pencatatan transaksi cepat, rekap bahan baku, dan laporan keuangan harian.',
                                ['Laravel', 'React', 'Vue'],
                                'Aplikasi Kasir POS ini dikembangkan untuk mempercepat alur pelayanan pada bisnis F&B. Terintegrasi langsung dengan manajemen stok dapur secara real-time dan pencetakan struk cepat untuk operasional yang optimal.',
                                ['Manajemen Meja & Pesanan Interaktif', 'Pencatatan Rekap Bahan Baku Otomatis', 'Laporan Penjualan & Keuangan Harian', 'Integrasi Kasir Multi-Kasir']
                            )"
                            class="w-full text-center bg-denim-900 hover:bg-blue-600 text-white font-mono text-xs font-extrabold py-3 rounded-xl border-2 border-denim-900 transition-colors block active:scale-95">
                            VIEW PROJECT ↗
                        </button>
                    </div>

                    <!-- CARD 3 -->
                    <div class="bg-white/95 border-2 border-denim-900 rounded-2xl p-5 shadow-[6px_6px_0px_#111827] flex flex-col justify-between relative motion-card">
                        <span class="absolute -top-3 -right-3 bg-blue-600 text-white border-2 border-denim-900 text-[10px] font-extrabold px-3 py-1 rounded-full shadow-sm z-20 animate-bounce">
                            MUST SEE ⭐️
                        </span>

                        <div>
                            <div class="w-full h-48 border-2 border-denim-900 rounded-xl overflow-hidden mb-5 relative bg-slate-100 group">
                                <span class="absolute top-3 left-3 bg-denim-900 text-white text-[10px] font-extrabold uppercase px-2.5 py-1 rounded-md z-10">
                                    MOBILE APP
                                </span>
                                <img src="{{ asset('images/NuScent.png') }}" alt="Nusantara Scent" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            </div>

                            <h3 class="text-base font-extrabold text-denim-900 mb-2 uppercase tracking-tight">
                                NUSANTARA SCENT APLIKASI INOVASI PENGHUBUNG ANTARA PETANI AROMATIK DAN INDUSTRI WEWANGIAN
                            </h3>
                            <p class="text-xs text-slate-600 leading-relaxed mb-4">
                                Aplikasi mobile pengelolaan stok dan penjualan hasil tani secara real-time untuk memudahkan transaksi koperasi dengan pembeli.
                            </p>

                            <div class="flex flex-wrap gap-1.5 mb-6">
                                <span class="text-[11px] font-bold bg-blue-50 text-blue-900 border border-blue-200 px-2.5 py-1 rounded-md">Flutter</span>
                                <span class="text-[11px] font-bold bg-blue-50 text-blue-900 border border-blue-200 px-2.5 py-1 rounded-md">UI/UX</span>
                                <span class="text-[11px] font-bold bg-blue-50 text-blue-900 border border-blue-200 px-2.5 py-1 rounded-md">Laravel</span>
                            </div>
                        </div>

                        <button 
                            @click="showProject(
                                'NUSANTARA SCENT APLIKASI INOVASI PENGHUBUNG ANTARA PETANI AROMATIK DAN INDUSTRI WEWANGIAN',
                                'MOBILE APP',
                                '{{ asset('images/NuScent.png') }}',
                                'Aplikasi mobile pengelolaan stok dan penjualan hasil tani secara real-time untuk memudahkan transaksi koperasi dengan pembeli.',
                                ['Flutter', 'UI/UX', 'Laravel'],
                                'Nusantara Scent menghubungkan langsung para petani tanaman aromatik (seperti Nilam, Cendana, dan Lemon Balm) dengan para pelaku industri wewangian secara langsung untuk transparansi stok dan efisiensi rantai pasok.',
                                ['Pencatatan Hasil Panen & Cek Kualitas Real-time', 'Marketplace B2B Langsung Koperasi', 'Tracking Pengiriman & Logistik Transparan', 'Peta Persebaran Komoditas Aromatik']
                            )"
                            class="w-full text-center bg-denim-900 hover:bg-blue-600 text-white font-mono text-xs font-extrabold py-3 rounded-xl border-2 border-denim-900 transition-colors block active:scale-95">
                            VIEW PROJECT ↗
                        </button>
                    </div>

                </div>
            </div>

            <!-- MODAL POP-UP -->
            <div 
                x-show="openModal" 
                x-cloak
                class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 sm:p-6"
                role="dialog" 
                aria-modal="true">
                
                <div 
                    x-show="openModal"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    @click="openModal = false"
                    class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"></div>

                <div 
                    x-show="openModal"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-90 translate-y-8"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                    x-transition:leave-end="opacity-0 scale-90 translate-y-8"
                    class="relative bg-white border-2 border-denim-900 rounded-2xl shadow-[10px_10px_0px_#111827] w-full max-w-2xl overflow-hidden z-10 max-h-[85vh] flex flex-col">
                    
                    <div class="flex items-center justify-between p-5 border-b-2 border-denim-900 bg-slate-50">
                        <div class="flex items-center gap-2">
                            <span class="bg-blue-600 text-white text-[10px] font-extrabold px-2.5 py-1 rounded-md uppercase" x-text="selectedProject.category"></span>
                            <h3 class="text-sm font-extrabold text-denim-900 uppercase tracking-tight truncate max-w-sm" x-text="selectedProject.title"></h3>
                        </div>
                        <button 
                            @click="openModal = false" 
                            class="bg-white hover:bg-red-500 hover:text-white text-denim-900 rounded-lg border-2 border-denim-900 p-1 shadow-[2px_2px_0px_#111827] transition-all active:translate-x-0.5 active:translate-y-0.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="p-6 overflow-y-auto space-y-5">
                        <div class="w-full h-56 border-2 border-denim-900 rounded-xl overflow-hidden bg-slate-100 shadow-[4px_4px_0px_#111827]">
                            <img :src="selectedProject.image" :alt="selectedProject.title" class="w-full h-full object-cover">
                        </div>

                        <div>
                            <h4 class="text-xs font-mono font-bold text-blue-600 uppercase tracking-wider mb-1">DETAIL PROJECT</h4>
                            <p class="text-xs text-slate-700 leading-relaxed font-medium" x-text="selectedProject.fullDesc"></p>
                        </div>

                        <div>
                            <h4 class="text-xs font-mono font-bold text-blue-600 uppercase tracking-wider mb-2">FITUR UTAMA</h4>
                            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <template x-for="feature in selectedProject.features" :key="feature">
                                    <li class="flex items-center gap-2 bg-blue-50/60 p-2.5 rounded-lg border border-blue-200 font-bold text-[11px] text-denim-900">
                                        <span class="w-2 h-2 rounded-full bg-blue-600 shrink-0"></span>
                                        <span x-text="feature"></span>
                                    </li>
                                </template>
                            </ul>
                        </div>

                        <div>
                            <h4 class="text-xs font-mono font-bold text-blue-600 uppercase tracking-wider mb-2">TEKNOLOGI</h4>
                            <div class="flex flex-wrap gap-1.5">
                                <template x-for="tag in selectedProject.tags" :key="tag">
                                    <span class="text-[11px] font-bold bg-blue-50 text-blue-900 border border-blue-200 px-3 py-1 rounded-md" x-text="tag"></span>
                                </template>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 border-t-2 border-denim-900 bg-slate-50 flex justify-end gap-3">
                        <button 
                            @click="openModal = false"
                            class="px-5 py-2.5 rounded-xl border-2 border-denim-900 bg-white font-mono text-xs font-extrabold text-denim-900 shadow-[3px_3px_0px_#111827] hover:bg-slate-100 active:translate-x-0.5 active:translate-y-0.5 transition-all">
                            CLOSE
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 3: SKILLS (BACKGROUND 3: RADIAL TECH DOTS) -->
        <section id="skills" class="relative bg-section-3 border-b-2 border-denim-900/10 py-16">
            <div class="max-w-6xl mx-auto px-6 relative z-10">
                <div class="mb-10 border-b-2 border-denim-900 pb-4 flex justify-between items-end bg-white/70 backdrop-blur-xs p-2 rounded-xl">
                    <div>
                        <span class="text-xs font-extrabold text-blue-600 uppercase tracking-widest block mb-1">Capabilities</span>
                        <h2 class="text-3xl md:text-4xl font-extrabold text-denim-900">TECHNICAL SKILLS</h2>
                    </div>
                    <!-- FILTER RESET BUTTON -->
                    <button 
                        x-show="activeCategory !== 'all'" 
                        @click="activeCategory = 'all'" 
                        class="text-xs font-bold text-blue-600 underline hover:text-denim-900 transition-colors">
                        Reset Filter
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- CATEGORY 1 -->
                    <div 
                        :class="activeCategory === 'all' || activeCategory === 'lang' ? 'opacity-100 scale-100' : 'opacity-40 scale-95'"
                        class="bg-white/95 border-2 border-denim-900 rounded-2xl p-6 shadow-[6px_6px_0px_#111827] motion-card transition-all">
                        <h3 class="font-extrabold text-denim-900 mb-4 text-sm uppercase tracking-wider border-b border-slate-200 pb-2 flex items-center gap-2">
                            <span class="w-2.5 h-2.5 bg-blue-600 rounded-sm"></span> Programming Languages
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            <button @click="activeCategory = 'lang'" class="text-xs font-bold bg-blue-50 text-blue-900 border border-blue-200 px-3 py-1.5 rounded-lg hover:bg-blue-600 hover:text-white active:scale-95 transition-all">C#</button>
                            <button @click="activeCategory = 'lang'" class="text-xs font-bold bg-blue-50 text-blue-900 border border-blue-200 px-3 py-1.5 rounded-lg hover:bg-blue-600 hover:text-white active:scale-95 transition-all">C++</button>
                            <button @click="activeCategory = 'lang'" class="text-xs font-bold bg-blue-50 text-blue-900 border border-blue-200 px-3 py-1.5 rounded-lg hover:bg-blue-600 hover:text-white active:scale-95 transition-all">Java</button>
                            <button @click="activeCategory = 'lang'" class="text-xs font-bold bg-blue-50 text-blue-900 border border-blue-200 px-3 py-1.5 rounded-lg hover:bg-blue-600 hover:text-white active:scale-95 transition-all">Python</button>
                            <button @click="activeCategory = 'lang'" class="text-xs font-bold bg-blue-50 text-blue-900 border border-blue-200 px-3 py-1.5 rounded-lg hover:bg-blue-600 hover:text-white active:scale-95 transition-all">PHP / SQL</button>
                        </div>
                    </div>

                    <!-- CATEGORY 2 -->
                    <div 
                        :class="activeCategory === 'all' || activeCategory === 'framework' ? 'opacity-100 scale-100' : 'opacity-40 scale-95'"
                        class="bg-white/95 border-2 border-denim-900 rounded-2xl p-6 shadow-[6px_6px_0px_#111827] motion-card transition-all">
                        <h3 class="font-extrabold text-denim-900 mb-4 text-sm uppercase tracking-wider border-b border-slate-200 pb-2 flex items-center gap-2">
                            <span class="w-2.5 h-2.5 bg-blue-600 rounded-sm"></span> Frameworks & Dev
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            <button @click="activeCategory = 'framework'" class="text-xs font-bold bg-blue-50 text-blue-900 border border-blue-200 px-3 py-1.5 rounded-lg hover:bg-blue-600 hover:text-white active:scale-95 transition-all">.NET Core / WPF</button>
                            <button @click="activeCategory = 'framework'" class="text-xs font-bold bg-blue-50 text-blue-900 border border-blue-200 px-3 py-1.5 rounded-lg hover:bg-blue-600 hover:text-white active:scale-95 transition-all">Laravel</button>
                            <button @click="activeCategory = 'framework'" class="text-xs font-bold bg-blue-50 text-blue-900 border border-blue-200 px-3 py-1.5 rounded-lg hover:bg-blue-600 hover:text-white active:scale-95 transition-all">React Native</button>
                            <button @click="activeCategory = 'framework'" class="text-xs font-bold bg-blue-50 text-blue-900 border border-blue-200 px-3 py-1.5 rounded-lg hover:bg-blue-600 hover:text-white active:scale-95 transition-all">Flutter</button>
                        </div>
                    </div>

                    <!-- CATEGORY 3 -->
                    <div 
                        :class="activeCategory === 'all' || activeCategory === 'tools' ? 'opacity-100 scale-100' : 'opacity-40 scale-95'"
                        class="bg-white/95 border-2 border-denim-900 rounded-2xl p-6 shadow-[6px_6px_0px_#111827] motion-card transition-all">
                        <h3 class="font-extrabold text-denim-900 mb-4 text-sm uppercase tracking-wider border-b border-slate-200 pb-2 flex items-center gap-2">
                            <span class="w-2.5 h-2.5 bg-blue-600 rounded-sm"></span> Tools & Environments
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            <button @click="activeCategory = 'tools'" class="text-xs font-bold bg-blue-50 text-blue-900 border border-blue-200 px-3 py-1.5 rounded-lg hover:bg-blue-600 hover:text-white active:scale-95 transition-all">Visual Studio</button>
                            <button @click="activeCategory = 'tools'" class="text-xs font-bold bg-blue-50 text-blue-900 border border-blue-200 px-3 py-1.5 rounded-lg hover:bg-blue-600 hover:text-white active:scale-95 transition-all">VS Code</button>
                            <button @click="activeCategory = 'tools'" class="text-xs font-bold bg-blue-50 text-blue-900 border border-blue-200 px-3 py-1.5 rounded-lg hover:bg-blue-600 hover:text-white active:scale-95 transition-all">Git & GitHub</button>
                            <button @click="activeCategory = 'tools'" class="text-xs font-bold bg-blue-50 text-blue-900 border border-blue-200 px-3 py-1.5 rounded-lg hover:bg-blue-600 hover:text-white active:scale-95 transition-all">MySQL / SQLite</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 4: VISION (BACKGROUND 4: GLOWING CYBER WAVES) -->
        <section id="vision" class="relative overflow-hidden bg-section-4 border-b-2 border-denim-900/10 py-16">
            <!-- GLOWING AMBIENT LIGHTS -->
            <div class="absolute top-1/4 left-10 w-72 h-72 bg-blue-600/30 rounded-full blur-3xl pointer-events-none animate-glow-blob"></div>
            <div class="absolute bottom-10 right-10 w-96 h-96 bg-indigo-600/20 rounded-full blur-3xl pointer-events-none animate-glow-blob" style="animation-delay: -4s;"></div>

            <div class="max-w-6xl mx-auto px-6 relative z-10">
                <div class="mb-8 border-b-2 border-slate-700 pb-4">
                    <span class="text-xs font-extrabold text-blue-400 uppercase tracking-widest block mb-1">Aspirations</span>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-white">CAREER VISION</h2>
                </div>

                <div class="bg-slate-900/90 backdrop-blur-md text-white border-2 border-blue-500 rounded-2xl p-8 shadow-[8px_8px_0px_#2563eb] hover:shadow-[12px_12px_0px_#2563eb] transition-all duration-300">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="w-3 h-3 bg-blue-400 rounded-full animate-ping"></span>
                        <span class="text-xs font-bold text-blue-300 uppercase tracking-widest">CAREER GOALS & VISION</span>
                    </div>
                    <h3 class="text-2xl md:text-3xl font-black mb-4">FUTURE ASPIRATIONS</h3>
                    <p class="text-sm md:text-base leading-relaxed font-medium text-slate-200">
                        Menjadi Senior Desktop & Systems Software Engineer yang mampu merancang aplikasi berskala besar, efisien dalam manajemen memori, dan memberikan pengalaman pengguna (UX) yang responsif serta intuitif.
                    </p>
                </div>
            </div>
        </section>

        <!-- SECTION 5: CONTACT ME (BACKGROUND 5: GEOMETRIC CROSS MESH) -->
        <section id="contact" class="relative bg-section-5 py-16 mb-12">
            <div class="max-w-6xl mx-auto px-6 relative z-10">
                <div class="mb-10 border-b-2 border-denim-900 pb-4 bg-white/60 backdrop-blur-xs p-2 rounded-xl">
                    <span class="text-xs font-extrabold text-blue-600 uppercase tracking-widest block mb-1">Get In Touch</span>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-denim-900">CONTACT ME</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- EMAIL CARD -->
                    <a href="mailto:syakirah@example.com" class="bg-white/95 border-2 border-denim-900 rounded-2xl p-6 shadow-[6px_6px_0px_#111827] motion-card flex flex-col justify-between group active:scale-95">
                        <div>
                            <div class="w-12 h-12 bg-blue-100 border-2 border-denim-900 rounded-xl flex items-center justify-center text-blue-600 mb-4 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                                ✉️
                            </div>
                            <span class="text-xs font-mono font-bold text-blue-600 uppercase">EMAIL</span>
                            <h3 class="font-extrabold text-denim-900 text-lg mt-1 mb-2">Send an Email</h3>
                            <p class="text-xs text-slate-600">Hubungi langsung via email untuk diskusi project atau kolaborasi.</p>
                        </div>
                        <span class="mt-6 text-xs font-bold text-blue-600 flex items-center gap-1 group-hover:translate-x-1 transition-transform">
                            syakirah@example.com ↗
                        </span>
                    </a>

                    <!-- WHATSAPP CARD -->
                    <a href="https://wa.me/" target="_blank" class="bg-white/95 border-2 border-denim-900 rounded-2xl p-6 shadow-[6px_6px_0px_#111827] motion-card flex flex-col justify-between group active:scale-95">
                        <div>
                            <div class="w-12 h-12 bg-emerald-100 border-2 border-denim-900 rounded-xl flex items-center justify-center text-emerald-600 mb-4 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                                💬
                            </div>
                            <span class="text-xs font-mono font-bold text-emerald-600 uppercase">WHATSAPP</span>
                            <h3 class="font-extrabold text-denim-900 text-lg mt-1 mb-2">Direct Message</h3>
                            <p class="text-xs text-slate-600">Konsultasi cepat via WhatsApp messenger.</p>
                        </div>
                        <span class="mt-6 text-xs font-bold text-emerald-600 flex items-center gap-1 group-hover:translate-x-1 transition-transform">
                            Chat on WhatsApp ↗
                        </span>
                    </a>

                    <!-- LINKEDIN / GITHUB CARD -->
                    <a href="https://github.com" target="_blank" class="bg-white/95 border-2 border-denim-900 rounded-2xl p-6 shadow-[6px_6px_0px_#111827] motion-card flex flex-col justify-between group active:scale-95">
                        <div>
                            <div class="w-12 h-12 bg-slate-100 border-2 border-denim-900 rounded-xl flex items-center justify-center text-slate-900 mb-4 group-hover:bg-denim-900 group-hover:text-white transition-colors">
                                💻
                            </div>
                            <span class="text-xs font-mono font-bold text-slate-600 uppercase">SOCIAL MEDIA</span>
                            <h3 class="font-extrabold text-denim-900 text-lg mt-1 mb-2">GitHub & Socials</h3>
                            <p class="text-xs text-slate-600">Lihat repository kode & profil jaringan profesional.</p>
                        </div>
                        <span class="mt-6 text-xs font-bold text-denim-900 flex items-center gap-1 group-hover:translate-x-1 transition-transform">
                            Visit Profiles ↗
                        </span>
                    </a>
                </div>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="w-full bg-[#1b2a4a] text-white border-t-2 border-denim-900 overflow-hidden relative">
        <div class="py-3 text-center text-[11px] font-medium border-b border-slate-700/50 text-slate-300">
            © {{ date('Y') }} Syakirah Maharani — SMK Telkom Makassar
        </div>
        
        <div class="py-4 overflow-hidden w-full flex items-center bg-[#15223c]">
            <div class="marquee-container whitespace-nowrap font-mono text-xs font-bold tracking-wider opacity-90 select-none">
                <div class="inline-flex gap-8 px-4">
                    <span class="text-blue-400">✦ TO-DO LIST KIRESHAA APP</span>
                    <span class="text-slate-200">✦ TNS PROJECT KASIR RESTORAN SIJA PETTARANI</span>
                    <span class="text-emerald-400">✦ 🌿 NUSANTARA SCENT (NUSCENT)</span>
                    <span class="text-blue-300">✦ SYAKIRAH MAHARANI</span>
                    <span class="text-slate-200">✦ SMK TELKOM MAKASSAR</span>
                    <span class="text-amber-300">✦ PORTFOLIO {{ date('Y') }}</span>
                </div>
                <div class="inline-flex gap-8 px-4">
                    <span class="text-blue-400">✦ TO-DO LIST KIRESHAA APP</span>
                    <span class="text-slate-200">✦ TNS PROJECT KASIR RESTORAN SIJA PETTARANI</span>
                    <span class="text-emerald-400">✦ 🌿 NUSANTARA SCENT (NUSCENT)</span>
                    <span class="text-blue-300">✦ SYAKIRAH MAHARANI</span>
                    <span class="text-slate-200">✦ SMK TELKOM MAKASSAR</span>
                    <span class="text-amber-300">✦ PORTFOLIO {{ date('Y') }}</span>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>