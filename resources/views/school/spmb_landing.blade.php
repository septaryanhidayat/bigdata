<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>SPMB SIT Robbani Ogan Ilir T.A 2026/2027 | Sistem Penerimaan Murid Baru</title>
    <meta name="description" content="Official Portal Sistem Penerimaan Murid Baru (SPMB) Sekolah Islam Terpadu Robbani Ogan Ilir T.A 2026/2027. Jenjang TPA, KB, TKIT, SDIT, SMPIT, dan SMAIT.">
    
    <!-- Favicon & Touch Icons -->
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('favicon.png') }}?v=12">
    <link rel="shortcut icon" href="{{ asset('favicon.png') }}?v=12">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon.png') }}?v=12">
    
    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="Yayasan Generasi Robbani Sumatera Selatan">
    <meta property="og:title" content="SPMB Online 2026/2027 - Sekolah Islam Terpadu Robbani Ogan Ilir">
    <meta property="og:description" content="Penerimaan Murid Baru SIT Robbani Ogan Ilir T.A 2026/2027. Sekolah Berbasis Digital Pertama dengan Pendidikan Karakter di Ogan Ilir.">
    <meta property="og:image" content="{{ asset('images/logo robbani light.png') }}">
    <meta name="theme-color" content="#047857">

    <!-- Fonts & Scripts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
            -webkit-tap-highlight-color: transparent;
        }

        /* Smooth Fade-Up Animation */
        .fade-up {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.65s cubic-bezier(0.16, 1, 0.3, 1), transform 0.65s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .fade-up.in-view {
            opacity: 1 !important;
            transform: translateY(0) !important;
        }
        .delay-1 { transition-delay: 100ms; }
        .delay-2 { transition-delay: 200ms; }
        .delay-3 { transition-delay: 300ms; }

        /* Responsive button with guaranteed no-clipping */
        .btn-responsive {
            white-space: normal;
            word-break: break-word;
            line-height: 1.25;
            min-height: 48px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        /* Card Hover Effect */
        .unit-card {
            transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .unit-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 35px -10px rgba(15, 23, 42, 0.12);
        }

        /* Hero Background with Islamic Pattern & Modern Depth */
        .hero-bg {
            background-color: #064e3b;
            background-image: 
                radial-gradient(rgba(16, 185, 129, 0.22) 1.5px, transparent 1.5px),
                radial-gradient(rgba(245, 158, 11, 0.12) 1.5px, #033d2e 1.5px);
            background-size: 32px 32px;
            background-position: 0 0, 16px 16px;
        }
    </style>
</head>
<body class="antialiased" x-data="spmbLandingApp()">

    <!-- 1. TOP ANNOUNCEMENT BAR (DESKTOP ONLY, HAPUS DI HP AGAR TIDAK TERPOTONG) -->
    <div class="hidden sm:block bg-emerald-950 text-emerald-200 text-xs py-1.5 sm:py-2 px-3 sm:px-4 border-b border-emerald-900/60">
        <div class="max-w-6xl mx-auto flex items-center justify-between text-xs gap-2">
            <div class="flex items-center gap-1.5 sm:gap-2 min-w-0 shrink">
                <span class="px-2.5 py-0.5 rounded-full text-[9px] sm:text-[10px] font-black bg-amber-400 text-slate-950 uppercase tracking-wide whitespace-nowrap shrink-0 inline-flex items-center leading-normal shadow-xs">
                    {{ $spmb['announcement_badge'] ?? 'Gelombang 1' }}
                </span>
                <span class="font-bold text-[11px] sm:text-xs text-white truncate">
                    {{ $spmb['announcement_date'] ?? '12 Sept – 31 Des 2026' }}
                </span>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ $spmb['wa_link'] ?? 'https://wa.me/62811747472' }}" target="_blank" class="text-[11px] sm:text-xs font-bold text-emerald-300 hover:text-white transition-colors flex items-center gap-1 whitespace-nowrap">
                    <span>💬</span>
                    <span>WA Panitia: {{ $spmb['wa_number'] ?? '0811-747-472' }}</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 2. HEADER NAVIGASI (LOGO SAJA DI KIRI ATAS - UKURAN SLEEK & PROPORSIONAL) -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200 shadow-xs">
        <div class="max-w-6xl mx-auto px-3 sm:px-6">
            <div class="flex items-center justify-between h-14 sm:h-16 gap-2">
                <!-- Brand / Logo (Logo Saja Tanpa Teks) -->
                <a href="{{ url('/') }}" class="flex items-center shrink-0" title="Beranda SPMB SIT Robbani">
                    <img src="{{ asset('images/logo robbani light.png') }}" alt="Logo SIT Robbani" class="h-7 sm:h-8.5 w-auto object-contain shrink-0" onerror="this.src='{{ asset('favicon.png') }}'">
                </a>

                <!-- Desktop Nav Links -->
                <nav class="hidden md:flex items-center gap-6 text-xs font-bold text-slate-600">
                    <a href="#daftar" class="hover:text-emerald-700 transition-colors">Pilihan Unit</a>
                    <a href="#program" class="hover:text-emerald-700 transition-colors">Program</a>
                    <a href="#syarat-biaya" class="hover:text-emerald-700 transition-colors">Syarat Berkas</a>
                    <a href="#cek-status" class="hover:text-emerald-700 transition-colors">Cek Status</a>
                </nav>

                <!-- Actions (Responsive: Never Wraps or Overlaps) -->
                <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                    <a href="https://sitrobbani.sch.id" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-slate-700 hover:text-emerald-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition-all whitespace-nowrap shrink-0" title="Kunjungi Website Utama SIT Robbani">
                        <span>🌐 Web Utama</span>
                    </a>
                    <a href="https://sitrobbani.sch.id" class="sm:hidden px-2 py-1.5 text-[11px] font-extrabold text-slate-700 hover:text-emerald-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition-all shrink-0 whitespace-nowrap flex items-center gap-1" title="Website Utama SIT Robbani">
                        <span>🌐</span>
                        <span class="text-[10px]">Web</span>
                    </a>
                    <a href="#cek-status" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition-all shrink-0 whitespace-nowrap">
                        <span>Cek Status</span>
                    </a>
                    <a href="#daftar" class="px-3 sm:px-4 py-1.5 sm:py-2 text-xs font-black text-white bg-emerald-700 hover:bg-emerald-800 rounded-xl shadow-xs transition-all shrink-0 whitespace-nowrap">
                        Daftar
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- 3. HERO UTAMA (RATA TENGAH DI HP, KONTEN DINAMIS DARI DASHBOARD ADMIN) -->
    <section class="relative hero-bg text-white pt-8 pb-14 sm:pt-16 sm:pb-20 overflow-hidden">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                
                <!-- Teks Hero -->
                <div class="lg:col-span-7 space-y-4 sm:space-y-6 text-center lg:text-left flex flex-col items-center lg:items-start">
                    <div class="inline-flex items-center gap-2 px-3.5 sm:px-4 py-1.5 rounded-full bg-emerald-800/90 border border-emerald-600/60 text-emerald-200 text-[10px] sm:text-xs font-bold shadow-sm max-w-full text-center">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse shrink-0"></span>
                        <span class="truncate sm:whitespace-normal">{{ $spmb['hero_badge'] ?? 'SPMB Online SIT Robbani T.A. 2026/2027' }}</span>
                    </div>

                    <h1 class="text-xl sm:text-3xl lg:text-5xl font-black text-white leading-snug sm:leading-tight tracking-tight text-center lg:text-left max-w-2xl">
                        {{ $spmb['hero_title'] ?? 'Sekolah Berbasis Digital Pertama dengan Pendidikan Karakter di Ogan Ilir' }}
                    </h1>

                    <p class="text-xs sm:text-base text-emerald-100/95 font-medium leading-relaxed max-w-xl mx-auto lg:mx-0 text-center lg:text-left">
                        {{ $spmb['hero_desc'] ?? '"Mewujudkan Generasi Cerdas dan Berakhlak Mulia di Era Digital". Pendaftaran mudah dari HP Anda, tanpa repot antre panjang.' }}
                    </p>

                    <!-- Tombol Aksi Hero (Teks Singkat, Bebas Terpotong, Rata Tengah di Mobile) -->
                    <div class="pt-2 flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3 w-full sm:w-auto">
                        <a href="#daftar" class="btn-responsive w-full sm:w-auto px-6 py-3.5 rounded-2xl bg-amber-400 hover:bg-amber-300 text-slate-950 font-black text-xs sm:text-sm shadow-xl shadow-amber-500/25 transition-all transform hover:-translate-y-0.5">
                            <span>👉 Pilih Unit Sekolah</span>
                        </a>
                        <a href="#cek-status" class="btn-responsive w-full sm:w-auto px-6 py-3.5 rounded-2xl bg-emerald-800/90 hover:bg-emerald-800 text-white border border-emerald-600/70 font-bold text-xs sm:text-sm transition-all">
                            <span>🔍 Cek Status Pendaftaran</span>
                        </a>
                    </div>

                    <!-- 3 Poin Kemudahan (Rata Tengah di HP) -->
                    <div class="pt-2 flex flex-wrap items-center justify-center lg:justify-start gap-2 text-[10px] sm:text-[11px] font-bold text-emerald-200 text-center">
                        <span class="px-2.5 sm:px-3 py-1 rounded-lg bg-emerald-900/70 border border-emerald-700/50">{{ $spmb['hero_point1'] ?? '✓ Bisa Daftar dari HP' }}</span>
                        <span class="px-2.5 sm:px-3 py-1 rounded-lg bg-emerald-900/70 border border-emerald-700/50">{{ $spmb['hero_point2'] ?? '✓ Berkas Cukup Difoto' }}</span>
                        <span class="px-2.5 sm:px-3 py-1 rounded-lg bg-emerald-900/70 border border-emerald-700/50">{{ $spmb['hero_point3'] ?? '✓ Bantuan Panitia 24 Jam' }}</span>
                    </div>
                </div>

                <!-- Ilustrasi Robot Mascot Hero (Eye-catching & Menarik) -->
                <div class="lg:col-span-5 flex justify-center lg:justify-end fade-up delay-1">
                    <div class="relative w-full max-w-[340px] sm:max-w-[440px] lg:max-w-[500px] mx-auto">
                        <!-- Glow Ambient Circle -->
                        <div class="w-64 h-64 sm:w-96 sm:h-96 rounded-full bg-gradient-to-tr from-emerald-400/25 via-teal-300/20 to-amber-400/30 blur-3xl absolute inset-0 m-auto pointer-events-none animate-pulse"></div>
                        
                        <!-- Floating Robot Mascot with Laptop Background -->
                        <div class="relative z-10 p-2 sm:p-4 group">
                            <img 
                                src="{{ asset(ltrim($spmb['hero_image'] ?? 'images/spmb/robot-mascot-hero.png', '/')) }}" 
                                alt="Maskot Resmi SIT Robbani" 
                                class="w-full h-auto object-contain mx-auto filter drop-shadow-[0_20px_35px_rgba(0,0,0,0.55)] transform group-hover:scale-105 transition-transform duration-500"
                                onerror="this.src='{{ asset('images/spmb/robot-mascot-hero.png') }}'"
                            >
                            
                            <!-- Tagline Resmi Sekolah Di Bawah Maskot (Menggantikan Robbi) -->
                            <div class="absolute -bottom-3 sm:bottom-0 left-1/2 -translate-x-1/2 px-3 sm:px-5 py-1.5 sm:py-2 rounded-full bg-slate-950/90 backdrop-blur-md border border-amber-400/80 text-[9px] sm:text-xs font-black uppercase tracking-wider shadow-2xl flex items-center justify-center gap-1.5 sm:gap-2 whitespace-nowrap max-w-[95%]">
                                <span class="text-amber-400">⚡ MANDIRI</span>
                                <span class="text-slate-500">•</span>
                                <span class="text-emerald-400">📖 PINTER NGAJI</span>
                                <span class="text-slate-500">•</span>
                                <span class="text-cyan-400">💻 JAGO IT!</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- 3b. BANNER HIGHLIGHT RESMI & BROSUR SPMB (Menyatu Harmonis dengan Background Hero, Tanpa Gap & Bebas Terpotong di Mobile) -->
            <div class="pt-4 sm:pt-8">
                <div class="bg-slate-950/75 backdrop-blur-xl rounded-3xl p-5 sm:p-8 lg:p-10 text-white shadow-2xl border border-emerald-500/30 relative overflow-hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 items-center">
                        
                        {{-- FLYER RESMI (FULL RATIO, FRAME EMAS MEWAH TANPA TERPOTONG) --}}
                        <div class="lg:col-span-5 flex justify-center">
                            <div class="w-full max-w-[270px] sm:max-w-[320px] mx-auto rounded-3xl overflow-hidden shadow-2xl border-2 sm:border-4 border-amber-400/90 ring-4 ring-amber-400/20 bg-slate-950 p-1 sm:p-1.5 group transition-transform duration-300 hover:scale-[1.02]">
                                <img src="{{ asset(ltrim($spmb['banner_flyer'] ?? '/images/spmb/banner_spmb_official.jpg', '/')) }}" 
                                     alt="Brosur Resmi SPMB SIT Robbani" 
                                     class="w-full h-auto rounded-2xl object-contain block mx-auto"
                                     onerror="this.onerror=null; this.src='/images/spmb/banner_spmb_official.jpg';">
                            </div>
                        </div>

                        {{-- INFORMASI BENEFIT & EVENT SISI KANAN --}}
                        <div class="lg:col-span-7 space-y-4 sm:space-y-5 text-center lg:text-left">
                            <div class="inline-flex items-center space-x-2 bg-amber-400/20 text-amber-300 border border-amber-400/30 px-3.5 py-1.5 rounded-full text-[10px] sm:text-xs font-bold uppercase tracking-wider">
                                <span>✨</span>
                                <span>{{ $spmb['banner_badge'] ?? 'Pendaftaran Tahun Ajaran 2026/2027' }}</span>
                            </div>
                            <h2 class="text-xl sm:text-3xl lg:text-4xl font-black text-white tracking-tight leading-tight">
                                {{ $spmb['banner_title'] ?? 'SPMB Gelombang Exclusive & Class Meeting Semester Genap' }}
                            </h2>
                            <p class="text-xs sm:text-sm text-slate-100 font-normal leading-relaxed max-w-2xl mx-auto lg:mx-0 text-center lg:text-left">
                                {{ $spmb['banner_desc'] ?? 'Wujudkan impian pendidikan ananda bersama SIT Robbani Ogan Ilir. Pembelajaran terintegrasi tahfidz mutqin, penguatan sains-teknologi, dan pembentukan karakter kepemimpinan islami.' }}
                            </p>

                            {{-- 3 KARTU BENEFIT --}}
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 sm:gap-3 pt-2 text-center sm:text-center">
                                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-3 sm:p-3.5 border border-white/10 flex sm:flex-col items-center justify-center space-x-3 sm:space-x-0">
                                    <span class="text-xl text-amber-400 mb-0 sm:mb-1 shrink-0">🏛️</span>
                                    <div class="text-left sm:text-center">
                                        <h4 class="text-xs font-bold text-white">{{ $spmb['banner_benefit1_title'] ?? 'Kuota Terbatas' }}</h4>
                                        <p class="text-[10px] text-slate-200">{{ $spmb['banner_benefit1_sub'] ?? '24 Siswa / Kelas' }}</p>
                                    </div>
                                </div>
                                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-3 sm:p-3.5 border border-white/10 flex sm:flex-col items-center justify-center space-x-3 sm:space-x-0">
                                    <span class="text-xl text-amber-400 mb-0 sm:mb-1 shrink-0">🎁</span>
                                    <div class="text-left sm:text-center">
                                        <h4 class="text-xs font-bold text-white">{{ $spmb['banner_benefit2_title'] ?? 'Cashback SPMB' }}</h4>
                                        <p class="text-[10px] text-slate-200">{{ $spmb['banner_benefit2_sub'] ?? 'Potongan Uang Masuk' }}</p>
                                    </div>
                                </div>
                                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-3 sm:p-3.5 border border-white/10 flex sm:flex-col items-center justify-center space-x-3 sm:space-x-0">
                                    <span class="text-xl text-amber-400 mb-0 sm:mb-1 shrink-0">🏆</span>
                                    <div class="text-left sm:text-center">
                                        <h4 class="text-xs font-bold text-white">{{ $spmb['banner_benefit3_title'] ?? 'Class Meeting' }}</h4>
                                        <p class="text-[10px] text-slate-200">{{ $spmb['banner_benefit3_sub'] ?? 'Lomba Antar Sekolah' }}</p>
                                    </div>
                                </div>
                            </div>

                            {{-- TOMBOL AKSI --}}
                            <div class="pt-3 flex flex-col sm:flex-row items-stretch sm:items-center justify-center lg:justify-start gap-2.5 sm:gap-3 w-full sm:w-auto">
                                <a href="#daftar" 
                                   class="w-full sm:w-auto px-7 py-3 rounded-full font-black text-xs uppercase tracking-wider bg-gradient-to-r from-amber-400 via-amber-500 to-amber-600 text-slate-950 shadow-lg shadow-amber-500/25 hover:shadow-amber-500/40 hover:scale-105 active:scale-95 transition duration-200 flex items-center justify-center space-x-2">
                                    <span>🎓</span>
                                    <span>{{ $spmb['banner_btn_primary_text'] ?? 'Daftar Sekarang' }}</span>
                                </a>
                                <a href="{{ $spmb['wa_link'] ?? 'https://wa.me/62811747472' }}" 
                                   target="_blank" 
                                   rel="noopener noreferrer"
                                   class="w-full sm:w-auto px-6 py-3 rounded-full font-bold text-xs uppercase tracking-wider bg-white/10 hover:bg-white/20 text-white border border-white/20 backdrop-blur-md transition flex items-center justify-center space-x-2">
                                    <span>💬</span>
                                    <span>{{ $spmb['banner_btn_secondary_text'] ?? 'Hubungi Panitia SPMB' }}</span>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- 4. SECTION: PILIHAN UNIT SEKOLAH (DINAMIS CMS & RATA TENGAH DI HP) -->
    <section id="daftar" class="py-14 sm:py-20 bg-slate-100/70 border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 space-y-10">
            
            <!-- Judul Section -->
            <div class="text-center space-y-2 fade-up">
                <span class="px-3.5 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-800 uppercase tracking-wider">
                    Silahkan Pilih Salah Satu
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                    Tujuan Pendaftaran Unit Sekolah
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 max-w-xl mx-auto font-medium">
                    Klik tombol "Daftar Sekarang" pada unit pendidikan yang dituju untuk langsung mengisi formulir resmi:
                </p>
            </div>

            <!-- Banner Promo Khusus 10 Pendaftar Pertama (Desain Sleek, Simetris & Responsif Tanpa Teks Terpotong) -->
            <div class="max-w-4xl mx-auto fade-up">
                <div class="p-4 sm:p-6 rounded-3xl bg-gradient-to-r from-amber-400 via-amber-500 to-amber-600 text-slate-950 shadow-xl shadow-amber-500/20 border-2 border-amber-300/80 flex flex-col md:flex-row items-center justify-between gap-4 sm:gap-6">
                    
                    <!-- Sisi Kiri: Informasi Promo -->
                    <div class="flex items-center gap-3.5 sm:gap-4 text-left w-full md:w-auto">
                        <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-slate-950 text-amber-300 flex items-center justify-center text-2xl sm:text-3xl shrink-0 shadow-md">
                            🎁
                        </div>
                        <div class="space-y-0.5 min-w-0 flex-1">
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-slate-950 text-amber-300 text-[10px] font-black uppercase tracking-wider">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-ping"></span>
                                <span>Promo Khusus</span>
                            </div>
                            <h3 class="text-sm sm:text-base font-black leading-snug text-slate-950 tracking-tight">
                                PROMO KHUSUS 10 PENDAFTAR PERTAMA!
                            </h3>
                            <p class="text-[11px] sm:text-xs text-slate-900 font-semibold leading-tight">
                                Dapatkan potongan biaya pendaftaran langsung saat mendaftar online.
                            </p>
                            <p class="text-[10px] text-slate-950/80 font-bold">
                                *) Terbatas untuk 10 pendaftar pertama di masing-masing unit, jika kuota masih ada.
                            </p>
                        </div>
                    </div>

                    <!-- Sisi Kanan: Kartu Nominal Potongan (Grid Responsif Rapi Tanpa Teks Terpotong) -->
                    <div class="grid grid-cols-2 gap-2 sm:gap-3 w-full md:w-auto shrink-0">
                        <div class="px-3.5 py-2.5 rounded-2xl bg-white/95 backdrop-blur-md shadow-xs text-center border border-white/90 flex flex-col justify-center min-w-[130px] sm:min-w-[145px]">
                            <span class="text-[10px] font-black uppercase tracking-wide text-slate-500">SD, SMP & SMA</span>
                            <div class="text-xs sm:text-sm font-black text-emerald-800 font-mono tracking-tight whitespace-nowrap mt-0.5">
                                Potongan 1 Juta<span class="text-rose-600 font-black text-xs">*</span>
                            </div>
                        </div>
                        <div class="px-3.5 py-2.5 rounded-2xl bg-white/95 backdrop-blur-md shadow-xs text-center border border-white/90 flex flex-col justify-center min-w-[130px] sm:min-w-[145px]">
                            <span class="text-[10px] font-black uppercase tracking-wide text-slate-500">KB & TK</span>
                            <div class="text-xs sm:text-sm font-black text-emerald-800 font-mono tracking-tight whitespace-nowrap mt-0.5">
                                Potongan 500 Rb<span class="text-rose-600 font-black text-xs">*</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Grid Kartu Unit Dinamis dari CMS Admin Dashboard (Sesuai Referensi Pengguna) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 items-stretch">
                @foreach(($spmb['units'] ?? []) as $uCode => $unit)
                    @if(!empty($unit['is_active']))
                        @php
                            $tuition = $unit['tuition'] ?? null;
                            $regFee = $tuition['registration'] ?? ($unit['fee'] ?? 0);
                        @endphp
                        <div class="group bg-white rounded-3xl p-5 sm:p-6 lg:p-7 border border-slate-200/90 hover:border-emerald-500 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between space-y-4 fade-up text-center"
                             x-data="{ showTuition: false, activeVariant: 'non_boarding' }">
                            
                            <div class="space-y-3">
                                <!-- Nama Unit (Hanya 1 Kalimat Sesuai Permintaan) -->
                                <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                                    {{ $unit['name'] ?? $uCode }}
                                </h3>

                                <!-- Alamat Lengkap Unit -->
                                <p class="text-[11px] sm:text-xs text-slate-600 font-medium leading-relaxed px-1 min-h-[44px] flex items-center justify-center">
                                    {{ $unit['address'] ?? '' }}
                                </p>

                                <!-- Mascot Character Circle (Ukuran Ringkas & Seimbang) -->
                                <div class="py-1 flex items-center justify-center">
                                    <div class="relative w-36 h-36 sm:w-44 sm:h-44 flex items-center justify-center transition-transform duration-300 group-hover:scale-105">
                                        <img 
                                            src="{{ asset(ltrim($unit['image'] ?? '', '/')) }}?v=5" 
                                            alt="{{ $unit['name'] ?? $uCode }}" 
                                            class="w-full h-full object-contain filter drop-shadow-md"
                                            onerror="this.src='{{ asset('images/logo robbani light.png') }}'"
                                        >
                                    </div>
                                </div>

                                                 <!-- INFORMASI BIAYA PENDIDIKAN RESMI -->
                                <div class="space-y-2 pt-1 text-left">
                                    
                                    <!-- 1. BIAYA PENDAFTARAN (Dibuat TERPISAH dari tabel dan diletakkan DI ATAS rincian biaya pendidikan) -->
                                    <div class="px-3.5 py-2.5 rounded-xl bg-amber-50 border border-amber-300/80 flex items-center justify-between text-left shadow-2xs">
                                        <div class="flex items-center gap-2">
                                            <span class="w-6 h-6 rounded-lg bg-amber-200/70 text-amber-900 flex items-center justify-center text-xs shrink-0">
                                                📝
                                            </span>
                                            <span class="text-xs font-bold text-amber-950">
                                                Uang Pendaftaran
                                            </span>
                                        </div>
                                        <div class="text-right">
                                            <span class="text-xs sm:text-sm font-black text-amber-950 font-mono">
                                                Rp {{ number_format($regFee, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- 2. PROMO BADGE (Jika ada potongan 10 pendaftar pertama) -->
                                    @if(!empty($tuition['promo']))
                                        <div class="px-3 py-1.5 rounded-xl bg-amber-50/90 border border-amber-200 text-amber-950 flex items-center justify-center gap-1.5 text-[11px] font-extrabold shadow-2xs text-center">
                                            <span class="text-xs">🎉</span>
                                            <span class="leading-none">{{ rtrim($tuition['promo'], '*') }}<span class="text-rose-600 font-black text-xs">*</span></span>
                                        </div>
                                    @endif

                                    <!-- 3. ACCORDION RINCIAN BIAYA PENDIDIKAN (DEFAULT: HIDDEN) -->
                                    @if(!empty($tuition))
                                        <div class="space-y-2">
                                            <!-- Accordion Trigger Button (Jelas Sebagai Tombol yang Dapat Diklik & Simetris, Tanpa Nominal Total Saat Tertutup) -->
                                            <button type="button" 
                                                    @click="showTuition = !showTuition"
                                                    class="w-full py-2.5 px-3.5 rounded-xl font-bold text-xs flex items-center justify-between transition-all duration-200 cursor-pointer shadow-xs border-2 select-none group/acc"
                                                    :class="showTuition 
                                                        ? 'bg-emerald-800 border-emerald-900 text-white shadow-sm' 
                                                        : 'bg-emerald-50/80 hover:bg-emerald-100 text-emerald-950 border-emerald-500/60 hover:border-emerald-600'">
                                                <div class="flex items-center gap-2">
                                                    <span class="w-6 h-6 rounded-lg flex items-center justify-center text-xs shrink-0 transition-colors"
                                                          :class="showTuition ? 'bg-white/20 text-white' : 'bg-emerald-200/80 text-emerald-900'">
                                                        📋
                                                    </span>
                                                    <span class="text-xs font-extrabold tracking-tight" 
                                                          x-text="showTuition ? 'Sembunyikan Rincian Biaya' : 'Lihat Rincian Biaya Pendidikan'">
                                                        Lihat Rincian Biaya Pendidikan
                                                    </span>
                                                </div>
                                                <div class="flex items-center gap-1.5 shrink-0">
                                                    <span class="text-[11px] font-bold" 
                                                          :class="showTuition ? 'text-emerald-100' : 'text-emerald-800'"
                                                          x-text="showTuition ? 'Tutup' : 'Buka'">
                                                        Buka
                                                    </span>
                                                    <div class="w-5 h-5 rounded-full flex items-center justify-center transition-transform duration-300"
                                                         :class="showTuition ? 'bg-white/20 rotate-180 text-white' : 'bg-emerald-200/90 text-emerald-900'">
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path>
                                                        </svg>
                                                    </div>
                                                </div>
                                            </button>

                                            <!-- Dropdown Rincian Biaya (Animated Collapse) -->
                                            <div x-show="showTuition" 
                                                 x-collapse
                                                 x-cloak
                                                 class="rounded-2xl border border-slate-200/90 overflow-hidden bg-white shadow-sm transition-all duration-300">
                                                
                                                @if(($tuition['type'] ?? '') === 'variants')
                                                    <!-- Header SMA dengan Toggle Tab Non Boarding / Boarding -->
                                                    <div class="bg-slate-100/90 p-2 border-b border-slate-200 flex items-center justify-between gap-1.5">
                                                        <span class="text-[10px] font-black uppercase tracking-wider text-slate-700 px-1 flex items-center gap-1">
                                                            <span>📊</span> <span>Biaya SMA IT Plus Robbani</span>
                                                        </span>
                                                        <div class="inline-flex p-0.5 rounded-xl bg-slate-200/90 text-[10px] font-black">
                                                            <button type="button" 
                                                                    @click="activeVariant = 'non_boarding'" 
                                                                    :class="activeVariant === 'non_boarding' ? 'bg-white text-emerald-900 shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                                                                    class="px-2.5 py-1 rounded-lg transition-all cursor-pointer">
                                                                Non Boarding
                                                            </button>
                                                            <button type="button" 
                                                                    @click="activeVariant = 'boarding'" 
                                                                    :class="activeVariant === 'boarding' ? 'bg-white text-emerald-900 shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                                                                    class="px-2.5 py-1 rounded-lg transition-all cursor-pointer">
                                                                Boarding
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <!-- SMA Non Boarding -->
                                                    <div x-show="activeVariant === 'non_boarding'" class="transition-all">
                                                        <table class="w-full text-xs text-left">
                                                            <tbody class="divide-y divide-slate-100">
                                                                @foreach($tuition['variants']['non_boarding']['items'] as $item)
                                                                    <tr class="hover:bg-slate-50/80 transition-colors">
                                                                        <td class="py-2 px-3 text-slate-600 font-semibold">{{ $item['label'] }}</td>
                                                                        <td class="py-2 px-3 text-right font-mono font-bold text-slate-900">
                                                                            Rp {{ number_format($item['amount'], 0, ',', '.') }}
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                            <tfoot>
                                                                <tr class="bg-gradient-to-r from-[#004532] to-emerald-900 text-white font-black border-t-2 border-emerald-950">
                                                                    <td class="py-2.5 px-3 text-amber-300 font-black tracking-wide text-[10px] uppercase">
                                                                        TOTAL
                                                                    </td>
                                                                    <td class="py-2.5 px-3 text-right font-mono text-xs sm:text-sm text-amber-300">
                                                                        Rp {{ number_format($tuition['variants']['non_boarding']['total'], 0, ',', '.') }}
                                                                    </td>
                                                                </tr>
                                                            </tfoot>
                                                        </table>
                                                    </div>

                                                    <!-- SMA Boarding -->
                                                    <div x-show="activeVariant === 'boarding'" x-cloak class="transition-all">
                                                        <table class="w-full text-xs text-left">
                                                            <tbody class="divide-y divide-slate-100">
                                                                @foreach($tuition['variants']['boarding']['items'] as $item)
                                                                    <tr class="hover:bg-slate-50/80 transition-colors">
                                                                        <td class="py-2 px-3 text-slate-600 font-semibold">{{ $item['label'] }}</td>
                                                                        <td class="py-2 px-3 text-right font-mono font-bold text-slate-900">
                                                                            Rp {{ number_format($item['amount'], 0, ',', '.') }}
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                            <tfoot>
                                                                <tr class="bg-gradient-to-r from-[#004532] to-emerald-900 text-white font-black border-t-2 border-emerald-950">
                                                                    <td class="py-2.5 px-3 text-amber-300 font-black tracking-wide text-[10px] uppercase">
                                                                        TOTAL
                                                                    </td>
                                                                    <td class="py-2.5 px-3 text-right font-mono text-xs sm:text-sm text-amber-300">
                                                                        Rp {{ number_format($tuition['variants']['boarding']['total'], 0, ',', '.') }}
                                                                    </td>
                                                                </tr>
                                                            </tfoot>
                                                        </table>
                                                    </div>

                                                @else
                                                    <!-- Unit Tunggal (TPA, KB, TKIT, SDIT, SMPIT) -->
                                                    <div class="bg-slate-100/90 py-1.5 px-3 border-b border-slate-200 flex items-center justify-between">
                                                        <span class="text-[10px] font-black uppercase tracking-wider text-slate-700 flex items-center gap-1">
                                                            <span>📊</span> <span>Rincian Biaya Pendidikan</span>
                                                        </span>
                                                        <span class="text-[9px] font-bold text-emerald-800 bg-emerald-100/80 px-2 py-0.5 rounded-full">
                                                            {{ $unit['name'] ?? $uCode }}
                                                        </span>
                                                    </div>

                                                    <table class="w-full text-xs text-left">
                                                        <tbody class="divide-y divide-slate-100">
                                                            @foreach(($tuition['items'] ?? []) as $item)
                                                                <tr class="hover:bg-slate-50/80 transition-colors">
                                                                    <td class="py-2 px-3 text-slate-600 font-semibold">{{ $item['label'] }}</td>
                                                                    <td class="py-2 px-3 text-right font-mono font-bold text-slate-900">
                                                                        Rp {{ number_format($item['amount'], 0, ',', '.') }}
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                        <tfoot>
                                                            <tr class="bg-gradient-to-r from-[#004532] to-emerald-900 text-white font-black border-t-2 border-emerald-950">
                                                                <td class="py-2.5 px-3 text-amber-300 font-black tracking-wide text-[10px] uppercase">
                                                                    TOTAL
                                                                </td>
                                                                <td class="py-2.5 px-3 text-right font-mono text-xs sm:text-sm text-amber-300">
                                                                    Rp {{ number_format($tuition['total'] ?? 0, 0, ',', '.') }}
                                                                </td>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                @endif

                                            </div>
                                        </div>
                                    @endif

                                </div>
                            </div>

                            <!-- Tombol Daftar Sekarang Sesuai Desain Referensi -->
                            <div class="pt-2">
                                <a href="{{ url('/daftar?unit=' . ($unit['code'] ?? $uCode)) }}" class="w-full py-3.5 px-6 rounded-2xl bg-[#004532] hover:bg-[#065f46] text-white font-extrabold text-xs sm:text-sm shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 group/btn">
                                    <span class="text-base">👆</span>
                                    <span>Daftar Sekarang</span>
                                </a>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
            
            <!-- Keterangan Promo Tanda Bintang (*) - Desain Rapi & Tanda Bintang Sejajar di HP -->
            <div class="max-w-2xl mx-auto text-center fade-up pt-2 px-3">
                <div class="inline-flex items-start justify-center gap-2 px-4 py-2.5 rounded-2xl bg-white/95 border border-slate-200/90 shadow-2xs text-left sm:text-center text-[11px] sm:text-xs text-slate-600">
                    <span class="text-rose-600 font-black text-sm shrink-0 leading-none mt-0.5">*</span>
                    <span class="font-medium leading-relaxed">
                        Potongan biaya pendidikan terbatas khusus untuk 10 pendaftar pertama di masing-masing unit, jika kuota masih ada.
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. SECTION: PROGRAM UNGGULAN (DIPERBESAR & TAMBAH 1 KEUNGGULAN AI) -->
    <section id="program" class="py-14 sm:py-20 bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 space-y-10">
            <div class="text-center space-y-2 fade-up">
                <span class="px-3.5 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-800 uppercase tracking-wider">
                    Program Unggulan
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                    {{ $spmb['program_title'] ?? 'Keunggulan Sekolah Islam Terpadu Robbani' }}
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 max-w-xl mx-auto font-medium">
                    {{ $spmb['program_desc'] ?? 'Kombinasi kurikulum nasional berstandar, kekhasan JSIT, nilai Al-Qur\'an, dan teknologi modern.' }}
                </p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-5 items-stretch">
                @foreach($spmb['programs'] as $prog)
                    <div class="group p-4 sm:p-5 rounded-3xl bg-slate-50 border border-slate-200/90 hover:bg-white text-center hover:shadow-xl hover:border-emerald-300 transition-all duration-300 fade-up flex flex-col justify-between h-full">
                        <div class="space-y-3 flex flex-col items-center">
                            <div class="w-28 h-28 sm:w-32 sm:h-32 lg:w-32 lg:h-32 xl:w-36 xl:h-36 mx-auto flex items-center justify-center p-1 rounded-2xl bg-white shadow-sm border border-slate-100 group-hover:scale-105 transition-transform duration-300 shrink-0">
                                <img 
                                    src="{{ asset(ltrim($prog['image'] ?? '', '/')) }}" 
                                    alt="{{ $prog['title'] ?? '' }}" 
                                    class="w-full h-full object-contain filter drop-shadow-sm"
                                    onerror="this.src='{{ asset('images/logo robbani light.png') }}'"
                                >
                            </div>
                            <h3 class="font-black text-xs sm:text-sm text-slate-900 leading-snug text-center min-h-[36px] sm:min-h-[40px] flex items-center justify-center px-1">
                                {{ $prog['title'] ?? '' }}
                            </h3>
                        </div>
                        <div class="mt-3 pt-2.5 border-t border-slate-200/60 min-h-[42px] flex items-center justify-center">
                            <p class="text-[10px] sm:text-[11px] text-slate-500 leading-snug text-center font-medium">
                                {{ $prog['desc'] ?? '' }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 6. SECTION: SYARAT BERKAS & REKENING RESMI (DINAMIS CMS & RATA TENGAH DI HP) -->
    <section id="syarat-biaya" class="py-14 sm:py-20 bg-slate-50 border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">

                <!-- Syarat & Berkas -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-5 fade-up delay-1 text-center sm:text-left">
                    <div class="flex flex-col sm:flex-row items-center sm:items-start justify-center sm:justify-start gap-3 border-b border-slate-100 pb-4 text-center sm:text-left">
                        <span class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-800 flex items-center justify-center text-2xl font-bold shrink-0 mx-auto sm:mx-0">
                            📋
                        </span>
                        <div>
                            <h3 class="font-black text-lg text-slate-900">{{ $spmb['syarat_title'] ?? 'Kelengkapan Berkas Pendaftaran' }}</h3>
                            <p class="text-xs text-slate-500">{{ $spmb['syarat_desc'] ?? 'Cukup difoto menggunakan kamera HP Anda' }}</p>
                        </div>
                    </div>

                    <div class="space-y-3 text-xs text-slate-700">
                        @foreach($spmb['syarat_items'] as $sIdx => $sItem)
                        <div class="p-3.5 rounded-2xl {{ $loop->first ? 'bg-emerald-50/80 border border-emerald-300' : 'bg-slate-50 border border-slate-200' }} flex flex-col sm:flex-row items-center sm:items-start text-center sm:text-left gap-2 sm:gap-3">
                            <span class="text-emerald-700 font-black text-base shrink-0">✓</span>
                            <div>
                                <strong class="{{ $loop->first ? 'text-emerald-950 font-black' : 'text-slate-900 font-bold' }} text-xs block">
                                    {{ $sIdx + 1 }}. {{ $sItem['title'] }} {{ !empty($sItem['is_mandatory']) ? '(Wajib)' : '' }}
                                </strong>
                                <span class="text-[11px] {{ $loop->first ? 'text-emerald-800 font-medium' : 'text-slate-500' }}">
                                    {{ $sItem['desc'] }}
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="p-3.5 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-950 flex flex-col sm:flex-row items-center sm:items-start text-center sm:text-left gap-2.5">
                        <span class="text-lg shrink-0">💡</span>
                        <p class="leading-relaxed text-[11px]">
                            <strong>Tips untuk Orang Tua:</strong> {{ $spmb['syarat_tips'] ?? 'Tidak perlu mesin scanner atau pergi ke warnet. Semua dokumen cukup difoto dengan kamera HP Anda.' }}
                        </p>
                    </div>
                </div>

                <!-- Rekening Pembayaran Resmi Yayasan -->
                <div class="bg-gradient-to-br from-emerald-900 to-emerald-950 text-white rounded-3xl p-6 sm:p-8 border border-emerald-800 shadow-xl space-y-6 fade-up delay-2 text-center sm:text-left">
                    <div class="flex flex-col sm:flex-row items-center sm:items-start justify-center sm:justify-start gap-3 border-b border-emerald-800/80 pb-4 text-center sm:text-left">
                        <span class="w-12 h-12 rounded-2xl bg-emerald-800 text-amber-300 flex items-center justify-center text-2xl font-bold shrink-0 mx-auto sm:mx-0">
                            💳
                        </span>
                        <div>
                            <h3 class="font-black text-lg text-white">Rekening Resmi Pembayaran</h3>
                            <p class="text-xs text-emerald-200">Yayasan Generasi Robbani Sumatera Selatan</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        @foreach($spmb['banks'] as $bank)
                        <div class="p-4 sm:p-5 rounded-2xl bg-emerald-900/60 border border-emerald-700/60 space-y-2 text-center sm:text-left">
                            <div class="flex flex-col sm:flex-row items-center justify-center sm:justify-between gap-2">
                                <span class="text-xs font-bold text-emerald-300">{{ $bank['bank_name'] }}</span>
                                <button @click="copyToClipboard('{{ $bank['account_number'] }}', '{{ $bank['bank_name'] }}')" type="button" class="px-3 py-1 rounded-xl bg-emerald-800 hover:bg-emerald-700 text-white text-[11px] font-bold transition-all shadow-xs">
                                    <span x-text="copiedBank === '{{ $bank['bank_name'] }}' ? '✓ Tersalin' : 'Salin Nomor'"></span>
                                </button>
                            </div>
                            <div class="font-mono text-2xl sm:text-3xl font-black text-amber-300 tracking-wider">
                                {{ $bank['account_number'] }}
                            </div>
                            <p class="text-xs text-emerald-200">a.n. <strong>{{ $bank['account_holder'] }}</strong></p>
                        </div>
                        @endforeach
                    </div>

                    <!-- Ketentuan Singkat -->
                    <div class="p-3.5 rounded-2xl bg-emerald-950 border border-emerald-800 text-[11px] text-emerald-200 leading-relaxed space-y-1 text-center sm:text-left">
                        <p>• {{ $spmb['payment_note'] ?? 'Rincian biaya formulir pendaftaran tertera langsung pada halaman formulir isian masing-masing unit.' }}</p>
                        <p>• Pembayaran juga dapat dilakukan langsung di Kantor Pusat Administrasi (KPA) SIT Robbani Ogan Ilir.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 7. SECTION: CEK STATUS PENDAFTARAN & UNDUH FORMULIR PDF (RATA TENGAH DI HP) -->
    <section id="cek-status" class="py-14 sm:py-20 bg-white border-b border-slate-200">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 space-y-6">
            <div class="text-center space-y-2 fade-up">
                <span class="w-12 h-12 mx-auto rounded-2xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xl shadow-xs">
                    🔍
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                    Cek Status & Unduh Formulir PDF
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 max-w-lg mx-auto font-medium">
                    Sudah pernah mendaftar? Masukkan Nomor Registrasi SPMB atau Nomor WhatsApp yang didaftarkan:
                </p>
            </div>

            <!-- Form Pencarian Sederhana -->
            <form @submit.prevent="checkStatus()" class="bg-slate-50 p-4 sm:p-6 rounded-3xl border border-slate-200 shadow-sm space-y-3 fade-up delay-1">
                <div class="flex flex-col sm:flex-row gap-2.5">
                    <input 
                        type="text" 
                        x-model="searchQuery" 
                        placeholder="Contoh: 08123456789 atau SPMB-2026-..." 
                        class="w-full px-4 py-3.5 rounded-2xl bg-white border border-slate-300 text-base sm:text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-emerald-600 transition-all text-center sm:text-left"
                        required
                    >
                    <button 
                        type="submit" 
                        :disabled="isLoading"
                        class="btn-responsive px-6 py-3.5 rounded-2xl bg-emerald-700 hover:bg-emerald-800 disabled:opacity-50 text-white font-black text-xs shrink-0 shadow-md transition-all"
                    >
                        <span x-show="!isLoading">Cari Data Saya ➔</span>
                        <span x-show="isLoading" x-cloak>Mencari...</span>
                    </button>
                </div>
                <p class="text-[11px] text-slate-400 text-center">
                    Gunakan nomor WhatsApp orang tua yang diisikan saat pendaftaran.
                </p>
            </form>

            <!-- Kartu Hasil Pencarian -->
            <div x-show="searchResult" x-cloak class="p-5 sm:p-6 rounded-3xl border transition-all text-center sm:text-left" :class="searchResult?.found ? 'bg-white border-emerald-200 shadow-md' : 'bg-rose-50 border-rose-200'">
                
                <!-- Ditemukan -->
                <template x-if="searchResult?.found">
                    <div class="space-y-4">
                        <div class="flex flex-col sm:flex-row items-center justify-between border-b border-slate-100 pb-3 gap-2 text-center sm:text-left">
                            <div>
                                <span class="text-[10px] font-black text-emerald-700 uppercase tracking-wider block">Data Pendaftaran Ditemukan</span>
                                <h4 class="text-lg font-black text-slate-900" x-text="searchResult.registration.full_name"></h4>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-black uppercase inline-block mx-auto sm:mx-0" :class="{
                                'bg-emerald-100 text-emerald-800': searchResult.registration.status === 'PASSED',
                                'bg-amber-100 text-amber-800': searchResult.registration.status === 'PENDING',
                                'bg-rose-100 text-rose-800': searchResult.registration.status === 'REJECTED'
                            }" x-text="searchResult.registration.status === 'PASSED' ? '✓ Diterima / Lulus' : (searchResult.registration.status === 'PENDING' ? '⏳ Verifikasi Berkas' : 'Belum Lulus')"></span>
                        </div>

                        <div class="grid grid-cols-2 gap-3 text-xs text-center sm:text-left">
                            <div class="p-2.5 rounded-xl bg-slate-50">
                                <span class="text-[10px] text-slate-400 block font-semibold">No. Registrasi:</span>
                                <span class="font-mono font-bold text-slate-800" x-text="searchResult.registration.registration_number"></span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-slate-50">
                                <span class="text-[10px] text-slate-400 block font-semibold">Unit Sekolah:</span>
                                <span class="font-bold text-emerald-800" x-text="searchResult.registration.target_level"></span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-slate-50">
                                <span class="text-[10px] text-slate-400 block font-semibold">Nama Orang Tua:</span>
                                <span class="font-bold text-slate-800" x-text="searchResult.registration.parent_name"></span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-slate-50">
                                <span class="text-[10px] text-slate-400 block font-semibold">Status Berkas:</span>
                                <span class="font-bold text-emerald-800" x-text="searchResult.registration.status === 'PASSED' ? 'Diterima' : 'Dalam Proses'"></span>
                            </div>
                        </div>

                        <!-- Tombol Unduh PDF Singkat & Jelas -->
                        <div class="pt-2 flex flex-col sm:flex-row gap-2.5 justify-center sm:justify-start">
                            <a :href="searchResult.registration.pdf_url" target="_blank" class="btn-responsive w-full py-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-amber-300 font-bold text-xs shadow-sm">
                                <span>🖨️ Unduh Formulir PDF</span>
                            </a>
                            <a :href="'https://wa.me/' + (searchResult.registration.unit_wa_clean || '{{ preg_replace('/[^0-9]/', '', $spmb['wa_number'] ?? '6285377193977') }}') + '?text=' + encodeURIComponent('Assalamu\'alaikum saya ingin konfirmasi SPMB ' + (searchResult.registration.registration_number || ''))" target="_blank" class="btn-responsive w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-sm">
                                <span>💬 Konfirmasi WA (<span x-text="searchResult.registration.unit_wa_number || '{{ $spmb['wa_number'] ?? '0853-7719-3977' }}'"></span>)</span>
                            </a>
                        </div>
                    </div>
                </template>

                <!-- Tidak Ditemukan -->
                <template x-if="searchResult && !searchResult?.found">
                    <div class="text-center py-3 space-y-1 text-xs text-rose-800">
                        <span class="text-2xl">⚠️</span>
                        <p class="font-bold text-sm" x-text="searchResult.message || 'Data pendaftaran tidak ditemukan.'"></p>
                        <p class="text-[11px] text-rose-600">
                            Pastikan nomor WhatsApp atau nomor pendaftaran Anda sudah benar.
                        </p>
                    </div>
                </template>

            </div>
        </div>
    </section>

    <!-- 8. SECTION: TESTIMONI WALI MURID (DINAMIS CMS & RATA TENGAH DI HP) -->
    <section class="py-14 sm:py-20 bg-slate-50 border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 space-y-10">
            <div class="text-center space-y-2 fade-up">
                <span class="px-3.5 py-1 rounded-full text-xs font-black bg-slate-200 text-slate-700 uppercase tracking-wider">
                    Testimonial
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                    Apa Kata Mereka Tentang SIT Robbani?
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 max-w-xl mx-auto font-medium">
                    Pengalaman nyata para orang tua wali murid yang mempercayakan pendidikan ananda di SIT Robbani.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($spmb['testimonials'] as $testi)
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between space-y-4 fade-up text-center sm:text-left">
                        <p class="text-xs text-slate-600 leading-relaxed italic text-center sm:text-left">
                            "{{ $testi['quote'] ?? '' }}"
                        </p>
                        <div class="border-t border-slate-100 pt-3 flex flex-col sm:flex-row items-center sm:items-start justify-center sm:justify-start gap-3 text-center sm:text-left">
                            <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-800 font-black flex items-center justify-center text-xs shrink-0 mx-auto sm:mx-0">
                                {{ $testi['initials'] ?? substr($testi['name'] ?? 'W', 0, 2) }}
                            </div>
                            <div>
                                <strong class="text-xs font-black text-slate-900 block">{{ $testi['name'] ?? '' }}</strong>
                                <span class="text-[10px] text-slate-400">{{ $testi['role'] ?? '' }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 9. SECTION: BANTUAN WHATSAPP LANGSUNG (RATA TENGAH) -->
    <section class="py-14 bg-white border-b border-slate-200">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 text-center space-y-4 fade-up">
            <div class="w-14 h-14 mx-auto rounded-3xl bg-emerald-100 text-emerald-800 flex items-center justify-center text-2xl shadow-xs">
                🤝
            </div>
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900">
                Butuh Bantuan Pendaftaran?
            </h2>
            <p class="text-xs sm:text-sm text-slate-600 max-w-lg mx-auto leading-relaxed">
                Bila Anda mengalami kesulitan saat mengisi formulir online, panitia SPMB SIT Robbani siap memandu Anda langkah demi langkah via WhatsApp sampai selesai.
            </p>
            <div class="pt-2">
                <a href="{{ $spmb['wa_link'] ?? 'https://wa.me/62811747472' }}" target="_blank" class="btn-responsive px-6 py-3.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs shadow-lg shadow-emerald-600/25 transition-all">
                    <span>💬 Hubungi Panitia via WhatsApp ({{ $spmb['wa_number'] ?? '0811-747-472' }})</span>
                </a>
            </div>
        </div>
    </section>

    <!-- 10. FOOTER (MODERN 4-COLUMN INSTITUTIONAL FOOTER - RATA TENGAH DI HP) -->
    <footer class="bg-slate-950 text-slate-300 text-xs pt-14 sm:pt-16 pb-12 border-t border-slate-800/80">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 space-y-10 sm:space-y-12">
            <!-- 4 Columns Grid (Rata Tengah di HP, Rata Kiri di Desktop) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 sm:gap-10 text-center md:text-left">
                
                <!-- Col 1: Brand & Foundation (Logo Saja Tanpa Teks Sesuai Instruksi) -->
                <div class="space-y-4 flex flex-col items-center md:items-start text-center md:text-left">
                    <div class="flex items-center justify-center md:justify-start">
                        <img src="{{ asset('images/logo-robbani-official.png') }}" alt="Logo SIT Robbani" class="h-10 sm:h-11 w-auto object-contain" onerror="this.src='{{ asset('favicon.png') }}'">
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed max-w-sm mx-auto md:mx-0">
                        Di bawah naungan <strong>Yayasan Generasi Robbani Sumatera Selatan</strong>. Menyelenggarakan pendidikan Islam terpadu yang unggul, berakhlak karimah, dan berwawasan global.
                    </p>
                    <div class="pt-1 flex justify-center md:justify-start">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-950/80 border border-emerald-700/60 text-emerald-300 text-[11px] font-bold shadow-xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                            <span>Afiliasi JSIT Indonesia</span>
                        </span>
                    </div>
                </div>

                <!-- Col 2: Pilihan Jenjang Pendidikan -->
                <div class="space-y-4 text-center md:text-left">
                    <h4 class="text-white font-black text-sm uppercase tracking-wider flex items-center justify-center md:justify-start gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span>Jenjang Sekolah</span>
                    </h4>
                    <ul class="space-y-2 text-xs text-slate-400">
                        @if(!empty($spmb['units']))
                            @foreach($spmb['units'] as $uCode => $u)
                                @if(!empty($u['is_active']))
                                <li>
                                    <a href="{{ route('school.spmb.form', ['unit' => $u['code'] ?? $uCode]) }}" class="hover:text-emerald-400 transition-colors block text-center md:text-left">
                                        {{ $u['name'] ?? $uCode }}
                                    </a>
                                </li>
                                @endif
                            @endforeach
                        @else
                            <li><a href="#daftar" class="hover:text-emerald-400 transition-colors block text-center md:text-left">TPA Robbani (0 - 3 Tahun)</a></li>
                            <li><a href="#daftar" class="hover:text-emerald-400 transition-colors block text-center md:text-left">KB Robbani (3 - 4 Tahun)</a></li>
                            <li><a href="#daftar" class="hover:text-emerald-400 transition-colors block text-center md:text-left">TK IT Robbani (4 - 6 Tahun)</a></li>
                            <li><a href="#daftar" class="hover:text-emerald-400 transition-colors block text-center md:text-left">SD IT Robbani (SD Unggulan)</a></li>
                            <li><a href="#daftar" class="hover:text-emerald-400 transition-colors block text-center md:text-left">SMP IT Robbani (Boarding & Full Day)</a></li>
                            <li><a href="#daftar" class="hover:text-emerald-400 transition-colors block text-center md:text-left">SMA IT Robbani (Tahfidz & Sains)</a></li>
                        @endif
                    </ul>
                </div>

                <!-- Col 3: Layanan & Informasi SPMB -->
                <div class="space-y-4 text-center md:text-left">
                    <h4 class="text-white font-black text-sm uppercase tracking-wider flex items-center justify-center md:justify-start gap-2">
                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                        <span>Informasi SPMB</span>
                    </h4>
                    <ul class="space-y-2 text-xs text-slate-400">
                        <li>
                            <a href="#jadwal" class="hover:text-emerald-400 transition-colors block text-center md:text-left">
                                Jadwal Gelombang & Kuota
                            </a>
                        </li>
                        <li>
                            <a href="#syarat-biaya" class="hover:text-emerald-400 transition-colors block text-center md:text-left">
                                Persyaratan Berkas Pendaftaran
                            </a>
                        </li>
                        <li>
                            <a href="#syarat-biaya" class="hover:text-emerald-400 transition-colors block text-center md:text-left">
                                Rekening Resmi & Biaya Formulir
                            </a>
                        </li>
                        <li>
                            <a href="#cek-status" class="hover:text-emerald-400 transition-colors block text-center md:text-left">
                                Cek Status Kelulusan / Berkas
                            </a>
                        </li>
                        <li>
                            <a href="{{ $spmb['brochure_url'] ?? '#' }}" target="_blank" class="hover:text-emerald-400 transition-colors block text-center md:text-left">
                                Unduh Brosur SPMB Lengkap
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Col 4: Sekretariat & Narahubung -->
                <div class="space-y-4 flex flex-col items-center md:items-start text-center md:text-left">
                    <h4 class="text-white font-black text-sm uppercase tracking-wider flex items-center justify-center md:justify-start gap-2">
                        <span class="w-2 h-2 rounded-full bg-cyan-500"></span>
                        <span>Sekretariat SPMB</span>
                    </h4>
                    <div class="space-y-2.5 text-xs text-slate-400 leading-relaxed max-w-sm mx-auto md:mx-0">
                        <p class="flex flex-col sm:flex-row items-center justify-center md:justify-start gap-1 sm:gap-2 text-center md:text-left">
                            <span class="text-emerald-400 shrink-0">📍</span>
                            <span>Jl. Sarjana Blok C No. 14-17 & Jl. Lintas Timur Km 35, Kel. Timbangan, Kec. Indralaya Utara, Kab. Ogan Ilir, Sumatera Selatan 30662</span>
                        </p>
                        <p class="flex items-center justify-center md:justify-start gap-2 text-center md:text-left">
                            <span class="text-emerald-400 shrink-0">🕒</span>
                            <span>Senin – Sabtu: 07.30 – 16.00 WIB</span>
                        </p>
                    </div>
                    <div class="pt-2 w-full max-w-sm mx-auto md:mx-0">
                        <a href="{{ $spmb['wa_link'] ?? 'https://wa.me/62811747472' }}" target="_blank" class="w-full py-2.5 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-600 text-white font-bold text-xs sm:text-sm flex items-center justify-center gap-2 transition-all shadow-sm whitespace-nowrap">
                            <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                            <span class="whitespace-nowrap">WhatsApp Panitia ({{ $spmb['wa_number'] ?? '0811-747-472' }})</span>
                        </a>
                    </div>
                </div>

            </div>

            <!-- Bottom Copyright Bar -->
            <div class="pt-8 border-t border-slate-900 flex flex-col md:flex-row items-center justify-between gap-4 text-[11px] text-slate-400 text-center md:text-left">
                <p class="text-center md:text-left">&copy; {{ date('Y') }} SIT Robbani Ogan Ilir. Hak Cipta Dilindungi Undang-Undang.</p>
                <div class="flex items-center justify-center gap-4 text-slate-400">
                    <span>Sistem Informasi SPMB SmartEdu</span>
                    <span>•</span>
                    <a href="#" onclick="window.scrollTo({top: 0, behavior: 'smooth'}); return false;" class="hover:text-emerald-400 transition-colors">Kembali ke Atas ↑</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- TOAST NOTIFICATION COPY -->
    <div x-show="toastMessage" x-cloak class="fixed top-5 right-5 z-50 px-4 py-2.5 rounded-xl bg-slate-900 text-amber-300 font-bold text-xs shadow-2xl transition-all" x-text="toastMessage"></div>

    <!-- Scripts: Alpine.js + IntersectionObserver Fade-Up -->
    <script>
        function spmbLandingApp() {
            return {
                searchQuery: '',
                isLoading: false,
                searchResult: null,
                copiedBank: null,
                toastMessage: '',

                copyToClipboard(text, bankName) {
                    if (navigator.clipboard) {
                        navigator.clipboard.writeText(text);
                    } else {
                        const tempInput = document.createElement("input");
                        tempInput.value = text;
                        document.body.appendChild(tempInput);
                        tempInput.select();
                        document.execCommand("copy");
                        document.body.removeChild(tempInput);
                    }
                    this.copiedBank = bankName;
                    this.toastMessage = `No. Rekening ${bankName} berhasil disalin!`;
                    setTimeout(() => {
                        this.copiedBank = null;
                        this.toastMessage = '';
                    }, 2500);
                },

                async checkStatus() {
                    if (!this.searchQuery) return;
                    this.isLoading = true;
                    this.searchResult = null;

                    try {
                        @php
                            $checkStatusEndpoint = route((request()->routeIs('subdomain.spmb*') || str_starts_with(request()->getHost(), 'spmb.') || str_starts_with(request()->getHost(), 'ppdb.')) ? 'subdomain.spmb.check-status' : 'school.spmb.check-status');
                        @endphp
                        const response = await fetch(`{{ $checkStatusEndpoint }}?q=${encodeURIComponent(this.searchQuery)}`, {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });
                        const data = await response.json();
                        this.searchResult = data;
                    } catch (e) {
                        this.searchResult = {
                            found: false,
                            message: 'Terjadi kendala saat memeriksa data. Silakan coba lagi.'
                        };
                    } finally {
                        this.isLoading = false;
                    }
                }
            };
        }

        // IntersectionObserver for Silky-Smooth Fade-Up Animations Across All Sections
        document.addEventListener('DOMContentLoaded', function () {
            // Auto-tag sections, articles, cards and grid elements if not tagged
            document.querySelectorAll('section, article, .unit-card, .grid > div, footer > div > div').forEach((el) => {
                if (!el.classList.contains('fade-up') && !el.closest('header') && !el.closest('nav') && el.tagName !== 'HEADER' && el.tagName !== 'NAV') {
                    el.classList.add('fade-up');
                }
            });

            const elements = document.querySelectorAll('.fade-up');
            
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('in-view');
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.05,
                    rootMargin: '0px 0px -20px 0px'
                });

                elements.forEach(el => observer.observe(el));
            } else {
                elements.forEach(el => el.classList.add('in-view'));
            }

            // Fallback for elements already in viewport
            setTimeout(() => {
                elements.forEach(el => {
                    const rect = el.getBoundingClientRect();
                    if (rect.top < window.innerHeight + 80) {
                        el.classList.add('in-view');
                    }
                });
            }, 60);
        });
    </script>
    @include('components.floating-translate')
    @include('components.chat-ai-widget')
</body>
</html>
