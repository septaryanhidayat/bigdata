<!DOCTYPE html>
<html lang="id" 
      class="scroll-smooth" 
      x-data="{ 
          darkMode: localStorage.getItem('theme_mode') === 'dark', 
          mobileMenuOpen: false 
      }" 
      x-init="$watch('darkMode', val => { 
          localStorage.setItem('theme_mode', val ? 'dark' : 'light'); 
          if (val) { document.documentElement.classList.add('dark'); } 
          else { document.documentElement.classList.remove('dark'); } 
      })" 
      :class="darkMode ? 'dark' : ''">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content=" width=device-width, initial-scale=1.0">
    <script>
        if (localStorage.getItem('theme_mode') === 'dark') {
            document.documentElement.classList.add('dark');
        } else if (localStorage.getItem('theme_mode') === 'light') {
            document.documentElement.classList.remove('dark');
        }
    </script>
    <title>E-SPP &amp; Portal ARSI Mobile | {{ $settings['school_name'] }}</title>
    
    <!-- Favicon & Touch Icons -->
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('favicon.png') }}?v=11">
    <link rel="shortcut icon" href="{{ asset('favicon.png') }}?v=11">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon.png') }}?v=11">
    <link rel="image_src" href="{{ asset('images/og_share_robbani.png') }}?v=11">

    <!-- Open Graph / WhatsApp / Facebook Meta Tags -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="Yayasan Generasi Robbani Sumatera Selatan">
    <meta property="og:title" content="Pengecekan Tagihan E-SPP Online | SIT Robbani">
    <meta property="og:description" content="Layanan pengecekan tagihan SPP dan administrasi sekolah siswa SIT Robbani secara online &amp; transparan.">
    <meta property="og:image" content="{{ asset('images/og_share_robbani.png') }}?v=11">
    <meta property="og:image:secure_url" content="{{ asset('images/og_share_robbani.png') }}?v=11">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:locale" content="id_ID">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        theme: {
                            emerald: '#059669',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Google Fonts & Alpine.js -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" referrerpolicy="no-referrer" />
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; transition: background-color 0.3s, color 0.3s; }
        [x-cloak] { display: none !important; }
    </style>

    <!-- Smooth Scroll Reveal Animation Styles -->
    <style>
        .scroll-reveal, .reveal-fade-up, .reveal-scale-up, .reveal-slide-left, .reveal-slide-right {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .reveal-scale-up { transform: scale(0.93); }
        .reveal-slide-left { transform: translateX(-35px); }
        .reveal-slide-right { transform: translateX(35px); }

        .scroll-reveal.is-visible, .reveal-fade-up.is-visible, .reveal-scale-up.is-visible,
        .reveal-slide-left.is-visible, .reveal-slide-right.is-visible, .revealed {
            opacity: 1 !important;
            transform: translateY(0) scale(1) translateX(0) !important;
        }

        .delay-100 { transition-delay: 100ms; }
        .delay-200 { transition-delay: 200ms; }
        .delay-300 { transition-delay: 300ms; }
        .delay-400 { transition-delay: 400ms; }
        .delay-500 { transition-delay: 500ms; }
    </style>
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 antialiased min-h-screen flex flex-col justify-between">

    <!-- Sticky Glassmorphism Header Bar -->
    <header class="sticky top-0 z-50 transition-colors duration-300 bg-white/90 dark:bg-slate-900/90 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3.5 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <img x-show="!darkMode" src="{{ $settings['logo_light'] ?? '/images/logo-robbani-official.png' }}" class="h-10 w-auto object-contain" alt="Logo SIT Robbani" onerror="this.onerror=null; this.src='/images/logo-robbani-official.png';">
                <img x-show="darkMode" x-cloak src="{{ $settings['logo_dark'] ?? '/images/logo robbani dark.png' }}" class="h-10 w-auto object-contain" alt="Logo SIT Robbani" onerror="this.onerror=null; this.src='/images/logo-robbani-official.png';">
                <div>
                    <span class="font-black text-xs block text-emerald-700 dark:text-emerald-400 uppercase tracking-wider">PORTAL E-SPP ONLINE</span>
                    <span class="text-[10px] text-slate-500 dark:text-slate-400 font-bold block">SIT ROBBANI OGAN ILIR</span>
                </div>
            </a>

            <!-- Desktop Header Controls -->
            <div class="hidden md:flex items-center gap-2.5 text-xs font-extrabold">
                <a href="{{ route('home') }}" class="px-3 py-2 rounded-xl text-slate-700 dark:text-slate-300 hover:text-emerald-700 dark:hover:text-emerald-400 transition-colors">Beranda</a>
                <a href="{{ route('school.profil') }}" class="px-3 py-2 rounded-xl text-slate-700 dark:text-slate-300 hover:text-emerald-700 dark:hover:text-emerald-400 transition-colors">Profil</a>
                <a href="{{ route('school.layanan.kunjungan') }}" class="px-3 py-2 rounded-xl text-slate-700 dark:text-slate-300 hover:text-emerald-700 dark:hover:text-emerald-400 transition-colors">Layanan</a>
                <a href="{{ route('school.berita') }}" class="px-3 py-2 rounded-xl text-slate-700 dark:text-slate-300 hover:text-emerald-700 dark:hover:text-emerald-400 transition-colors">Berita</a>
                <a href="{{ route('school.artikel') }}" class="px-3 py-2 rounded-xl text-slate-700 dark:text-slate-300 hover:text-emerald-700 dark:hover:text-emerald-400 transition-colors">Artikel</a>
                <a href="{{ route('school.fasilitas') }}" class="px-3 py-2 rounded-xl text-slate-700 dark:text-slate-300 hover:text-emerald-700 dark:hover:text-emerald-400 transition-colors">Fasilitas</a>
                <a href="{{ route('school.espp') }}" class="px-3.5 py-2 rounded-xl bg-emerald-700 text-white font-black shadow-xs">E-SPP</a>

                <!-- Dark Mode Toggle Button (Default: Light Mode) -->
                <button @click="darkMode = !darkMode" title="Ganti Mode Terang / Malam" class="p-2 sm:px-3 sm:py-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-amber-300 hover:bg-slate-200 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 font-extrabold text-xs transition-all shadow-xs flex items-center gap-1.5">
                    <span x-show="!darkMode" class="flex items-center gap-1"><span class="hidden md:inline">Mode Malam</span></span>
                    <span x-show="darkMode" x-cloak class="flex items-center gap-1">☀ <span class="hidden md:inline">Mode Terang</span></span>
                </button>
            </div>

            <!-- Mobile Buttons (Dark Toggle & Hamburger) -->
            <div class="flex items-center gap-2 md:hidden">
                <button @click="darkMode = !darkMode" class="p-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-amber-300 border border-slate-200 dark:border-slate-700 text-xs font-bold">
                    <span x-show="!darkMode"></span>
                    <span x-show="darkMode" x-cloak>☀</span>
                </button>
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="px-3 py-2 rounded-xl bg-emerald-700 text-white font-extrabold text-xs shadow-xs border border-emerald-600 flex items-center gap-1.5">
                    <span x-show="!mobileMenuOpen" class="flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        <span>Menu</span>
                    </span>
                    <span x-show="mobileMenuOpen" x-cloak class="flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                        <span>Tutup</span>
                    </span>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation Menu Modal Overlay -->
        <div x-show="mobileMenuOpen" x-cloak @click.away="mobileMenuOpen = false" class="md:hidden pt-3 pb-2 border-t border-slate-200 dark:border-slate-800 mt-3 px-4">
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-4 shadow-2xl space-y-1.5">
                <a href="{{ route('home') }}" class="group flex items-center justify-between px-4 py-3 rounded-2xl font-extrabold text-xs text-slate-800 dark:text-slate-100 hover:bg-emerald-50 dark:hover:bg-slate-800 hover:text-emerald-700">
                    <span class="flex items-center gap-2"><span>Beranda Utama</span></span>
                    <span class="text-xs transition-transform group-hover:translate-x-1 font-black">➔</span>
                </a>
                <a href="{{ route('school.profil') }}" class="group flex items-center justify-between px-4 py-3 rounded-2xl font-extrabold text-xs text-slate-800 dark:text-slate-100 hover:bg-emerald-50 dark:hover:bg-slate-800 hover:text-emerald-700">
                    <span class="flex items-center gap-2"><span>Profil &amp; Sambutan</span></span>
                    <span class="text-xs transition-transform group-hover:translate-x-1 font-black">➔</span>
                </a>
                <a href="{{ route('school.berita') }}" class="group flex items-center justify-between px-4 py-3 rounded-2xl font-extrabold text-xs text-slate-800 dark:text-slate-100 hover:bg-emerald-50 dark:hover:bg-slate-800 hover:text-emerald-700">
                    <span class="flex items-center gap-2"><i class="fa-solid fa-newspaper text-emerald-600"></i> <span>Berita Sekolah</span></span>
                    <span class="text-xs transition-transform group-hover:translate-x-1 font-black">➔</span>
                </a>
                <a href="{{ route('school.artikel') }}" class="group flex items-center justify-between px-4 py-3 rounded-2xl font-extrabold text-xs text-slate-800 dark:text-slate-100 hover:bg-emerald-50 dark:hover:bg-slate-800 hover:text-emerald-700">
                    <span class="flex items-center gap-2"><span>Artikel Edukasi Islam</span></span>
                    <span class="text-xs transition-transform group-hover:translate-x-1 font-black">➔</span>
                </a>
                <a href="{{ route('school.fasilitas') }}" class="group flex items-center justify-between px-4 py-3 rounded-2xl font-extrabold text-xs text-slate-800 dark:text-slate-100 hover:bg-emerald-50 dark:hover:bg-slate-800 hover:text-emerald-700">
                    <span class="flex items-center gap-2"><i class="fa-solid fa-building text-emerald-600"></i> <span>Fasilitas Sekolah</span></span>
                    <span class="text-xs transition-transform group-hover:translate-x-1 font-black">➔</span>
                </a>
                <a href="{{ route('school.espp') }}" class="group flex items-center justify-between px-4 py-3 rounded-2xl font-extrabold text-xs bg-emerald-700 text-white shadow-md">
                    <span class="flex items-center gap-2"><span>Portal E-SPP Online</span></span>
                    <span class="text-[10px] font-black uppercase px-2 py-0.5 rounded bg-emerald-800">Aktif</span>
                </a>
                <div class="pt-2 border-t border-slate-200 dark:border-slate-800 flex flex-col gap-2">
                    <a href="{{ route('school.spmb') }}" class="w-full py-3 text-center rounded-2xl bg-gradient-to-r from-amber-500 to-orange-600 text-white font-black text-xs shadow-md flex items-center justify-center gap-2">
                        <span>Pendaftaran SPMB Online 2026/2027</span> ➔
                    </a>
                </div>
            </div>
        </div>
    </header>

    {{-- Official Watermark: Varian Berwarna in Light Mode, Varian Putih Transparan in Dark Mode --}}
    <x-robbani-watermark mode="portal-bar" variant="adaptive" alpineDark="darkMode" />

    <!-- Main Content -->
    <main class="py-8 sm:py-12 max-w-4xl mx-auto px-4 sm:px-6 space-y-8 flex-1">
        <div class="text-center space-y-3">
            <span class="px-3.5 py-1 rounded-full bg-emerald-100 dark:bg-slate-800 border border-emerald-300 dark:border-slate-700 text-emerald-800 dark:text-emerald-400 font-black text-xs uppercase shadow-xs">
                ROBBANI STUDENT INFORMATION
            </span>
            <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 dark:text-white leading-tight">
                Cek Tagihan &amp; Informasi SPP Realtime
            </h1>
            <p class="text-slate-600 dark:text-slate-400 text-xs sm:text-sm font-semibold">
                Masukkan NISN atau Nomor Induk Siswa untuk mengecek rincian tagihan SPP dan riwayat pembayaran.
            </p>
        </div>

        <form action="{{ route('school.espp') }}" method="GET" class="p-6 sm:p-8 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row gap-3">
                <input type="text" name="nisn" value="{{ request('nisn') }}" required placeholder="Masukkan NIS / NISN Siswa..." class="flex-1 px-4 py-3.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-xs font-bold text-slate-900 dark:text-white focus:outline-none focus:border-emerald-600">
                <button type="submit" class="px-6 py-3.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-black text-xs uppercase tracking-wider shadow-sm hover:scale-105 transition-transform">
                    Cek Status SPP ➔
                </button>
            </div>
        </form>

        @if(!empty($rateLimited))
            <div class="p-6 rounded-3xl bg-rose-500/10 border border-rose-500/30 text-rose-700 dark:text-rose-300 text-xs font-bold text-center space-y-1">
                <p>Terlalu banyak percobaan pencarian. Silakan tunggu 1 menit sebelum mencoba kembali.</p>
            </div>
        @elseif(request()->has('nisn'))
            @if($student)
            <div class="p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm space-y-4">
                <div class="flex items-center justify-between border-b pb-3 border-slate-200 dark:border-slate-800">
                    <div>
                        <h3 class="font-black text-base text-slate-900 dark:text-white">{{ $student->full_name ?? $student->name }}</h3>
                        <span class="text-xs text-slate-500 dark:text-slate-400 font-bold">NISN: {{ $student->nisn ?? $student->nis }} • Unit: {{ $student->school->code ?? 'SIT Robbani' }}</span>
                    </div>
                    <span class="px-3 py-1 bg-emerald-700 text-white font-black text-xs rounded-full">{{ strtoupper($student->status ?? 'AKTIF') }}</span>
                </div>

                <div class="space-y-3">
                    <h4 class="text-xs font-black text-emerald-700 dark:text-emerald-400 uppercase">Rincian Tagihan SPP:</h4>
                    @if($bills->count() > 0)
                        <div class="space-y-2">
                            @foreach($bills as $bill)
                            @php
                                $statusUpper = strtoupper($bill->status ?? 'UNPAID');
                                $isPaid = in_array($statusUpper, ['PAID', 'LUNAS'], true);
                                $isPartial = $statusUpper === 'PARTIAL';
                            @endphp
                            <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center justify-between">
                                <div>
                                    <span class="block text-xs font-bold text-slate-900 dark:text-white">{{ $bill->month_period ?? trim(($bill->month ?? '') . ' ' . ($bill->year ?? '')) }}</span>
                                    <span class="text-[11px] text-slate-500 dark:text-slate-400 font-medium">Rp {{ number_format((float) $bill->amount, 0, ',', '.') }}</span>
                                </div>
                                <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase {{ $isPaid ? 'bg-emerald-700 text-white' : ($isPartial ? 'bg-amber-500 text-white' : 'bg-red-500 text-white') }}">
                                    {{ $isPaid ? 'LUNAS' : ($isPartial ? 'DICICIL' : 'BELUM LUNAS') }}
                                </span>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-slate-500 dark:text-slate-400 italic">Tidak ada rincian tagihan SPP terpisah. Seluruh pembayaran terdata lunas.</p>
                    @endif
                </div>
            </div>
            @else
            <div class="p-6 rounded-3xl bg-amber-500/10 border border-amber-500/30 text-amber-700 dark:text-amber-300 text-xs font-bold text-center space-y-1">
                <p>Data siswa dengan NISN / NIS "{{ request('nisn') }}" tidak ditemukan.</p>
                <p class="text-[11px] font-normal text-amber-800 dark:text-amber-200">Silakan hubungi Tata Usaha atau WhatsApp Hotline 0811747472.</p>
            </div>
            @endif
        @endif

    </main>

    <!-- Footer -->
    <footer class="bg-white dark:bg-slate-950 text-slate-600 dark:text-slate-400 text-xs py-8 text-center border-t border-slate-200 dark:border-slate-800 transition-colors">
        <div class="max-w-7xl mx-auto px-4 space-y-2">
            <p>© {{ date('Y') }} {{ $settings['school_name'] }} (SIT Robbani Ogan Ilir, Sumatera Selatan).</p>
        </div>
    </footer>

    <!-- Robbani AI Assistant Chat Widget -->
    @include('components.chat-ai-widget')


    <!-- Universal Smooth Scroll Reveal IntersectionObserver -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const observerOptions = {
                root: null,
                rootMargin: '0px 0px -40px 0px',
                threshold: 0.05
            };

            const revealObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        entry.target.classList.add('revealed');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            const selectors = '.scroll-reveal, .reveal-fade-up, .reveal-scale-up, .reveal-slide-left, .reveal-slide-right';
            document.querySelectorAll(selectors).forEach(el => revealObserver.observe(el));
        });
    </script>
</body>
</html>
