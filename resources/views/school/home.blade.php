<!DOCTYPE html>
<html lang="id"
      class="scroll-smooth"
      x-data="{
          darkMode: localStorage.getItem('theme_mode') === 'dark',
          mobileMenuOpen: false,
          activeVideoUrl: null,
          activeVideoTitle: null,
          activeLightboxImage: null,
          activeLightboxTitle: null,
          activeAnnouncement: null
      }"
      x-init="$watch('darkMode', val => {
          localStorage.setItem('theme_mode', val ? 'dark' : 'light');
          if (val) { document.documentElement.classList.add('dark'); }
          else { document.documentElement.classList.remove('dark'); }
      })"
      :class="darkMode ? 'dark' : ''">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        if (localStorage.getItem('theme_mode') === 'dark') {
            document.documentElement.classList.add('dark');
        } else if (localStorage.getItem('theme_mode') === 'light') {
            document.documentElement.classList.remove('dark');
        }
    </script>
    <meta name="theme-color" content="#004532">
    <title>{{ $settings['school_name'] }} | Website Resmi SIT Robbani Ogan Ilir</title>
    <meta name="description" content="{{ $settings['hero_desc'] }}">
    <meta name="keywords" content="SIT Robbani Ogan Ilir, Sekolah Islam Terpadu Indralaya, KB TKIT Robbani, SDIT Robbani, SMPIT Robbani, SMAIT Robbani, SPMB SIT Robbani 2026/2027, Yayasan Generasi Robbani, Sekolah Islam Unggulan Sumatera Selatan">
    <meta name="author" content="SIT Robbani Ogan Ilir">
    <link rel="canonical" href="{{ url('/') }}">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">

    <!-- Favicon & Touch Icons -->
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('favicon.png') }}?v=11">
    <link rel="shortcut icon" href="{{ asset('favicon.png') }}?v=11">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon.png') }}?v=11">
    <link rel="image_src" href="{{ asset('images/og_share_robbani.png') }}?v=11">

    <!-- Open Graph / WhatsApp / Facebook Meta Tags -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:site_name" content="Yayasan Generasi Robbani Sumatera Selatan">
    <meta property="og:title" content="{{ $settings['school_name'] }} | Website Resmi SIT Robbani">
    <meta property="og:description" content="Official Portal Sekolah Islam Terpadu (SIT) Robbani Ogan Ilir (KB/TKIT, SDIT, SMPIT, SMAIT) - Yayasan Generasi Robbani Sumatera Selatan.">
    <meta property="og:image" content="{{ asset('images/og_share_robbani.png') }}?v=11">
    <meta property="og:image:secure_url" content="{{ asset('images/og_share_robbani.png') }}?v=11">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="SIT Robbani Ogan Ilir - Yayasan Generasi Robbani Sumatera Selatan">
    <meta property="og:locale" content="id_ID">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url('/') }}">
    <meta name="twitter:title" content="{{ $settings['school_name'] }} | Website Resmi">
    <meta name="twitter:description" content="Official Portal Sekolah Islam Terpadu (SIT) Robbani Ogan Ilir (KB/TKIT, SDIT, SMPIT, SMAIT).">
    <meta name="twitter:image" content="{{ asset('images/og_share_robbani.png') }}?v=11">

    <!-- Schema.org EducationalOrganization & WebSite Structured Data -->
    <script type="application/ld+json">
    {!! json_encode([
      '@context' => 'https://schema.org',
      '@graph' => [
        [
          '@type' => 'EducationalOrganization',
          '@id' => url('/') . '#organization',
          'name' => $settings['school_name'] ?? 'SIT Robbani Ogan Ilir',
          'url' => url('/'),
          'logo' => asset('images/logo-robbani-official.png'),
          'description' => $settings['hero_desc'] ?? '',
          'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Jl. Lintas Timur Km 35 Indralaya',
            'addressLocality' => 'Indralaya',
            'addressRegion' => 'Sumatera Selatan',
            'addressCountry' => 'ID'
          ],
          'contactPoint' => [
            '@type' => 'ContactPoint',
            'telephone' => '+62811747472',
            'contactType' => 'customer service'
          ]
        ],
        [
          '@type' => 'WebSite',
          '@id' => url('/') . '#website',
          'url' => url('/'),
          'name' => 'SIT Robbani Ogan Ilir',
          'publisher' => ['@id' => url('/') . '#organization']
        ]
      ]
    ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) !!}
    </script>

    <!-- Fonts, Icons & Styles -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="image" href="{{ $settings['logo_light'] ?? '/images/logo-robbani-official.png' }}" fetchpriority="high">
    <link rel="preload" as="image" href="{{ !empty($settings['hero_bg_image']) ? str_replace(' ', '%20', $settings['hero_bg_image']) : asset('uploads/cms/hero_bg_6a7f4563c3595_1786725731.webp') }}" fetchpriority="high">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,500..700,0..1,0&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" referrerpolicy="no-referrer" />

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'system-ui', 'sans-serif'],
                        headline: ['Poppins', 'system-ui', 'sans-serif'],
                        body: ['Poppins', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            font-family: 'Poppins', system-ui, -apple-system, sans-serif;
            color: #1e293b;
            background-color: #f8fafc;
            overflow-x: hidden;
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        [x-cloak] { display: none !important; }
        .scrollbar-none::-webkit-scrollbar { display: none; }
        .scrollbar-none { -ms-overflow-style: none; scrollbar-width: none; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 600, 'GRAD' 0, 'opsz' 24;
        }
        .material-symbols-outlined[data-weight="fill"] {
            font-variation-settings: 'FILL' 1, 'wght' 600, 'GRAD' 0, 'opsz' 24;
        }

        /* Subtle Reveal Animation */
        .reveal-fade-up {
            opacity: 0;
            transform: translate3d(0, 18px, 0);
            transition: opacity 0.6s cubic-bezier(0.16, 1, 0.3, 1), transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .reveal-fade-up.is-visible,
        .reveal-fade-up.is-revealed {
            opacity: 1 !important;
            transform: translate3d(0, 0, 0) !important;
        }

        /* Unified Dark Mode Surface Tokens Matching Unit Pages */
        html.dark, html.dark body {
            background-color: #070d18 !important;
            color: #f1f5f9 !important;
        }
        html.dark .surface-card {
            background-color: #0f172a !important;
            border-color: #1e293b !important;
        }
        html.dark .surface-muted {
            background-color: #162238 !important;
            border-color: #1e293b !important;
        }
        /* Prayer Widget Solid Surface */
        .prayer-widget-card {
            background-color: #0f172a !important;
            border-color: #334155 !important;
            color: #ffffff !important;
        }
        html.dark .prayer-widget-card {
            background-color: #0b1322 !important;
            border-color: #1e293b !important;
        }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-800 antialiased selection:bg-emerald-600 selection:text-white flex flex-col min-h-screen">

    @include('school.partials.header')

    <main class="flex-grow">

        {{-- ========================================================
             SESI 1: HERO BANNER + REALTIME PRAYER SCHEDULE WIDGET
             ======================================================== --}}
        <section class="relative bg-slate-950 overflow-hidden bg-cover bg-center bg-no-repeat pt-10 pb-20 sm:pt-14 sm:pb-24 lg:pt-16 lg:pb-28"
                 style="background-image: url('{{ !empty($settings['hero_bg_image']) ? str_replace(' ', '%20', $settings['hero_bg_image']) : asset('uploads/cms/hero_bg_6a7f4563c3595_1786725731.webp') }}');">
            <div class="absolute inset-0 bg-gradient-to-r from-[#022c22]/90 via-slate-950/75 to-slate-950/85" style="opacity: {{ ((float) (!empty($settings['hero_banner_opacity']) ? $settings['hero_banner_opacity'] : 82)) / 100 }};"></div>

            <div class="max-w-6xl mx-auto px-5 sm:px-8 lg:px-12 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">

                    <!-- Left Column: Hero Copy & CTA (lg:col-span-7) -->
                    <div class="lg:col-span-7 space-y-4 sm:space-y-5 text-center lg:text-left flex flex-col items-center lg:items-start text-white reveal-fade-up is-visible">
                        @php
                            $cleanHeroBadge = trim(preg_replace('/^[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}\s]+/u', '', strip_tags($settings['hero_badge'] ?? 'Penerimaan Peserta Didik Baru 2026/2027')));
                        @endphp
                        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-[11px] font-extrabold uppercase tracking-wider bg-amber-400 text-slate-950 shadow-lg">
                            <i class="fa-solid fa-star text-[10px]"></i>
                            <span>{{ $cleanHeroBadge ?: 'Penerimaan Peserta Didik Baru 2026/2027' }}</span>
                        </span>

                        <h1 class="text-2xl sm:text-4xl lg:text-5xl font-black tracking-tight leading-tight text-white drop-shadow-md">
                            {!! $settings['hero_title'] !!}
                        </h1>

                        <p class="text-xs sm:text-sm md:text-base text-slate-200 font-light leading-relaxed max-w-2xl">
                            {{ $settings['hero_desc'] }}
                        </p>

                        <div class="pt-2 flex flex-col sm:flex-row items-stretch sm:items-center justify-center lg:justify-start gap-3 w-full sm:w-auto">
                            <a href="{{ route('school.spmb') }}"
                               class="px-6 py-3 rounded-full font-black text-xs uppercase tracking-wider bg-gradient-to-r from-amber-400 via-amber-500 to-amber-600 text-slate-950 shadow-xl hover:brightness-105 transition flex items-center justify-center gap-2">
                                <i class="fa-solid fa-graduation-cap"></i>
                                <span>Formulir SPMB Online</span>
                            </a>
                            <a href="{{ route('school.profil') }}"
                               class="px-6 py-3 rounded-full font-bold text-xs uppercase tracking-wider bg-white/10 hover:bg-white/20 text-white border border-white/30 backdrop-blur-md transition flex items-center justify-center gap-2">
                                <i class="fa-solid fa-compass"></i>
                                <span>Profil Yayasan</span>
                            </a>
                        </div>

                        <div class="flex flex-wrap justify-center lg:justify-start gap-x-4 gap-y-2 text-[11px] font-semibold text-emerald-100/90 pt-2">
                            <span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-check text-amber-400"></i> Mandiri</span>
                            <span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-check text-amber-400"></i> Pinter Ngaji</span>
                            <span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-check text-amber-400"></i> Jago IT</span>
                            <span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-check text-amber-400"></i> Kurikulum JSIT</span>
                        </div>
                    </div>

                    <!-- Right Column: Realtime Prayer Schedule Widget (lg:col-span-5) -->
                    <div class="lg:col-span-5 reveal-fade-up is-visible" x-data="{
                        selectedLoc: 'indralaya_utara',
                        liveTimeStr: '',
                        liveDateStr: '',
                        hijriDateStr: '',
                        nextPrayerKey: 'ashar',
                        nextPrayerName: 'Ashar',
                        nextPrayerTime: '15:28',
                        prevPrayerName: 'Dzuhur',
                        countdownStr: '',
                        progressPercent: 0,
                        isAdzanNow: false,
                        audioPlaying: false,
                        locations: {
                            'indralaya_utara': { name: 'Kec. Indralaya Utara (Pusat)', qibla: '295.2° NW', tz: 'WIB', subuh: '04:47', dzuhur: '12:08', ashar: '15:28', maghrib: '18:10', isya: '19:21' },
                            'indralaya': { name: 'Kec. Indralaya', qibla: '295.2° NW', tz: 'WIB', subuh: '04:47', dzuhur: '12:08', ashar: '15:28', maghrib: '18:10', isya: '19:21' },
                            'indralaya_selatan': { name: 'Kec. Indralaya Selatan', qibla: '295.2° NW', tz: 'WIB', subuh: '04:47', dzuhur: '12:08', ashar: '15:28', maghrib: '18:10', isya: '19:21' },
                            'pemulutan': { name: 'Kec. Pemulutan', qibla: '295.1° NW', tz: 'WIB', subuh: '04:46', dzuhur: '12:07', ashar: '15:27', maghrib: '18:09', isya: '19:20' },
                            'pemulutan_barat': { name: 'Kec. Pemulutan Barat', qibla: '295.1° NW', tz: 'WIB', subuh: '04:46', dzuhur: '12:07', ashar: '15:27', maghrib: '18:09', isya: '19:20' },
                            'pemulutan_selatan': { name: 'Kec. Pemulutan Selatan', qibla: '295.1° NW', tz: 'WIB', subuh: '04:46', dzuhur: '12:07', ashar: '15:27', maghrib: '18:09', isya: '19:20' },
                            'tanjung_batu': { name: 'Kec. Tanjung Batu', qibla: '295.3° NW', tz: 'WIB', subuh: '04:47', dzuhur: '12:08', ashar: '15:28', maghrib: '18:10', isya: '19:21' },
                            'tanjung_raja': { name: 'Kec. Tanjung Raja', qibla: '295.3° NW', tz: 'WIB', subuh: '04:47', dzuhur: '12:08', ashar: '15:28', maghrib: '18:10', isya: '19:21' },
                            'payaraman': { name: 'Kec. Payaraman', qibla: '295.3° NW', tz: 'WIB', subuh: '04:47', dzuhur: '12:08', ashar: '15:28', maghrib: '18:10', isya: '19:21' },
                            'rantau_alai': { name: 'Kec. Rantau Alai', qibla: '295.3° NW', tz: 'WIB', subuh: '04:47', dzuhur: '12:08', ashar: '15:28', maghrib: '18:10', isya: '19:21' },
                            'rantau_panjang': { name: 'Kec. Rantau Panjang', qibla: '295.3° NW', tz: 'WIB', subuh: '04:47', dzuhur: '12:08', ashar: '15:28', maghrib: '18:10', isya: '19:21' },
                            'sungai_pinang': { name: 'Kec. Sungai Pinang', qibla: '295.3° NW', tz: 'WIB', subuh: '04:47', dzuhur: '12:08', ashar: '15:28', maghrib: '18:10', isya: '19:21' },
                            'kandis': { name: 'Kec. Kandis', qibla: '295.3° NW', tz: 'WIB', subuh: '04:47', dzuhur: '12:08', ashar: '15:28', maghrib: '18:10', isya: '19:21' },
                            'lubuk_keliat': { name: 'Kec. Lubuk Keliat', qibla: '295.4° NW', tz: 'WIB', subuh: '04:48', dzuhur: '12:09', ashar: '15:29', maghrib: '18:11', isya: '19:22' },
                            'muara_kuang': { name: 'Kec. Muara Kuang', qibla: '295.4° NW', tz: 'WIB', subuh: '04:48', dzuhur: '12:09', ashar: '15:29', maghrib: '18:11', isya: '19:22' },
                            'rambang_kuang': { name: 'Kec. Rambang Kuang', qibla: '295.4° NW', tz: 'WIB', subuh: '04:48', dzuhur: '12:09', ashar: '15:29', maghrib: '18:11', isya: '19:22' },
                            'palembang': { name: 'Sumsel (Palembang)', qibla: '295.1° NW', tz: 'WIB', subuh: '04:46', dzuhur: '12:07', ashar: '15:27', maghrib: '18:09', isya: '19:20' },
                            'jakarta': { name: 'DKI Jakarta (Pusat)', qibla: '295.0° NW', tz: 'WIB', subuh: '04:43', dzuhur: '12:01', ashar: '15:22', maghrib: '18:01', isya: '19:12' },
                            'bandung': { name: 'Jawa Barat (Bandung)', qibla: '295.0° NW', tz: 'WIB', subuh: '04:40', dzuhur: '11:58', ashar: '15:19', maghrib: '17:58', isya: '19:09' },
                            'semarang': { name: 'Jawa Tengah (Semarang)', qibla: '294.7° NW', tz: 'WIB', subuh: '04:26', dzuhur: '11:44', ashar: '15:05', maghrib: '17:44', isya: '18:55' },
                            'yogyakarta': { name: 'DI Yogyakarta', qibla: '294.6° NW', tz: 'WIB', subuh: '04:26', dzuhur: '11:44', ashar: '15:05', maghrib: '17:44', isya: '18:55' },
                            'surabaya': { name: 'Jawa Timur (Surabaya)', qibla: '294.4° NW', tz: 'WIB', subuh: '04:15', dzuhur: '11:33', ashar: '14:54', maghrib: '17:33', isya: '18:44' },
                            'medan': { name: 'Sumut (Medan)', qibla: '292.5° NW', tz: 'WIB', subuh: '05:04', dzuhur: '12:28', ashar: '15:49', maghrib: '18:32', isya: '19:43' },
                            'padang': { name: 'Sumbar (Padang)', qibla: '294.1° NW', tz: 'WIB', subuh: '04:58', dzuhur: '12:20', ashar: '15:41', maghrib: '18:23', isya: '19:34' },
                            'pekanbaru': { name: 'Riau (Pekanbaru)', qibla: '293.4° NW', tz: 'WIB', subuh: '04:53', dzuhur: '12:15', ashar: '15:36', maghrib: '18:18', isya: '19:29' },
                            'lampung': { name: 'Lampung (Bandar Lampung)', qibla: '295.2° NW', tz: 'WIB', subuh: '04:44', dzuhur: '12:04', ashar: '15:25', maghrib: '18:05', isya: '19:16' },
                            'denpasar': { name: 'Bali (Denpasar)', qibla: '293.8° NW', tz: 'WITA', subuh: '05:06', dzuhur: '12:24', ashar: '15:45', maghrib: '18:24', isya: '19:35' },
                            'makassar': { name: 'Sulsel (Makassar)', qibla: '292.1° NW', tz: 'WITA', subuh: '04:49', dzuhur: '12:10', ashar: '15:31', maghrib: '18:09', isya: '19:20' },
                            'jayapura': { name: 'Papua (Jayapura)', qibla: '288.6° NW', tz: 'WIT', subuh: '04:16', dzuhur: '11:37', ashar: '14:57', maghrib: '17:39', isya: '18:49' }
                        },
                        init() {
                            try {
                                this.hijriDateStr = new Intl.DateTimeFormat('id-ID-u-ca-islamic', { day: 'numeric', month: 'long', year: 'numeric' }).format(new Date()) + ' H';
                            } catch (e) {
                                this.hijriDateStr = 'Kalender Hijriah';
                            }
                            this.updateClock();
                            setInterval(() => { this.updateClock(); }, 1000);
                        },
                        toSeconds(timeStr) {
                            if (!timeStr) return 0;
                            const p = timeStr.split(':');
                            return parseInt(p[0], 10) * 3600 + parseInt(p[1], 10) * 60;
                        },
                        updateClock() {
                            const now = new Date();
                            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                            this.liveDateStr = days[now.getDay()] + ', ' + now.getDate() + ' ' + months[now.getMonth()] + ' ' + now.getFullYear();

                            const loc = this.locations[this.selectedLoc] || this.locations['indralaya_utara'];
                            const tz = loc.tz || 'WIB';

                            const h = String(now.getHours()).padStart(2, '0');
                            const m = String(now.getMinutes()).padStart(2, '0');
                            const s = String(now.getSeconds()).padStart(2, '0');
                            this.liveTimeStr = h + ':' + m + ':' + s + ' ' + tz;

                            const curSec = now.getHours() * 3600 + now.getMinutes() * 60 + now.getSeconds();
                            const sSubuh = this.toSeconds(loc.subuh);
                            const sDzuhur = this.toSeconds(loc.dzuhur);
                            const sAshar = this.toSeconds(loc.ashar);
                            const sMaghrib = this.toSeconds(loc.maghrib);
                            const sIsya = this.toSeconds(loc.isya);

                            let nextK = 'subuh', nextN = 'Subuh', nextT = loc.subuh, prevN = 'Isya', prevSec = sIsya - 86400, nextSec = sSubuh, rem = 0;

                            if (curSec < sSubuh) {
                                nextK = 'subuh'; nextN = 'Subuh'; nextT = loc.subuh; prevN = 'Isya'; prevSec = sIsya - 86400; nextSec = sSubuh; rem = sSubuh - curSec;
                            } else if (curSec < sDzuhur) {
                                nextK = 'dzuhur'; nextN = 'Dzuhur'; nextT = loc.dzuhur; prevN = 'Subuh'; prevSec = sSubuh; nextSec = sDzuhur; rem = sDzuhur - curSec;
                            } else if (curSec < sAshar) {
                                nextK = 'ashar'; nextN = 'Ashar'; nextT = loc.ashar; prevN = 'Dzuhur'; prevSec = sDzuhur; nextSec = sAshar; rem = sAshar - curSec;
                            } else if (curSec < sMaghrib) {
                                nextK = 'maghrib'; nextN = 'Maghrib'; nextT = loc.maghrib; prevN = 'Ashar'; prevSec = sAshar; nextSec = sMaghrib; rem = sMaghrib - curSec;
                            } else if (curSec < sIsya) {
                                nextK = 'isya'; nextN = 'Isya'; nextT = loc.isya; prevN = 'Maghrib'; prevSec = sMaghrib; nextSec = sIsya; rem = sIsya - curSec;
                            } else {
                                nextK = 'subuh'; nextN = 'Subuh (Besok)'; nextT = loc.subuh; prevN = 'Isya'; prevSec = sIsya; nextSec = sSubuh + 86400; rem = (86400 - curSec) + sSubuh;
                            }

                            this.nextPrayerKey = nextK;
                            this.nextPrayerName = nextN;
                            this.nextPrayerTime = nextT + ' ' + tz;
                            this.prevPrayerName = prevN;

                            const rH = String(Math.floor(rem / 3600)).padStart(2, '0');
                            const rM = String(Math.floor((rem % 3600) / 60)).padStart(2, '0');
                            const rS = String(rem % 60).padStart(2, '0');
                            this.countdownStr = rH + ':' + rM + ':' + rS;

                            const span = nextSec - prevSec;
                            const elap = curSec < prevSec ? (curSec + 86400 - prevSec) : (curSec - prevSec);
                            this.progressPercent = span > 0 ? Math.min(100, Math.max(0, Math.round((elap / span) * 100))) : 50;
                            this.isAdzanNow = (elap <= 600 && elap >= 0);
                        },
                        playBellChime() {
                            try {
                                const AudioContext = window.AudioContext || window.webkitAudioContext;
                                if (!AudioContext) return;
                                const ctx = new AudioContext();
                                const osc = ctx.createOscillator();
                                const gain = ctx.createGain();
                                osc.connect(gain);
                                gain.connect(ctx.destination);
                                osc.type = 'sine';
                                osc.frequency.setValueAtTime(587.33, ctx.currentTime);
                                osc.frequency.exponentialRampToValueAtTime(880.00, ctx.currentTime + 0.3);
                                gain.gain.setValueAtTime(0.25, ctx.currentTime);
                                gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 1.2);
                                osc.start();
                                osc.stop(ctx.currentTime + 1.2);
                                this.audioPlaying = true;
                                setTimeout(() => { this.audioPlaying = false; }, 1300);
                            } catch(e) {}
                        }
                    }">
                        <div class="prayer-widget-card rounded-3xl p-4 sm:p-5 border-2 shadow-2xl space-y-3">
                            <div class="flex items-center justify-between gap-2 border-b border-slate-700 pb-2.5">
                                <div class="min-w-0 flex-1 space-y-1">
                                    <div class="flex items-center gap-1.5 text-[11px] font-bold text-emerald-400">
                                        <span class="material-symbols-outlined text-[15px] text-emerald-400">location_on</span>
                                        <select x-model="selectedLoc" @change="updateClock()" aria-label="Pilih Wilayah Jadwal Sholat" class="bg-slate-800 text-white border border-slate-600 rounded-xl px-2.5 py-1 text-[11px] font-semibold focus:outline-none focus:ring-2 focus:ring-emerald-400 cursor-pointer max-w-[180px] sm:max-w-[220px] truncate" style="background-color: #1e293b; color: #ffffff;">
                                            <optgroup label="Kabupaten Ogan Ilir (16 Kecamatan)">
                                                <option value="indralaya_utara">Kec. Indralaya Utara (Pusat)</option>
                                                <option value="indralaya">Kec. Indralaya</option>
                                                <option value="indralaya_selatan">Kec. Indralaya Selatan</option>
                                                <option value="pemulutan">Kec. Pemulutan</option>
                                                <option value="pemulutan_barat">Kec. Pemulutan Barat</option>
                                                <option value="pemulutan_selatan">Kec. Pemulutan Selatan</option>
                                                <option value="tanjung_batu">Kec. Tanjung Batu</option>
                                                <option value="tanjung_raja">Kec. Tanjung Raja</option>
                                                <option value="payaraman">Kec. Payaraman</option>
                                                <option value="rantau_alai">Kec. Rantau Alai</option>
                                                <option value="rantau_panjang">Kec. Rantau Panjang</option>
                                                <option value="sungai_pinang">Kec. Sungai Pinang</option>
                                                <option value="kandis">Kec. Kandis</option>
                                                <option value="lubuk_keliat">Kec. Lubuk Keliat</option>
                                                <option value="muara_kuang">Kec. Muara Kuang</option>
                                                <option value="rambang_kuang">Kec. Rambang Kuang</option>
                                            </optgroup>
                                            <optgroup label="Kota Besar Indonesia">
                                                <option value="palembang">Palembang (Sumsel)</option>
                                                <option value="jakarta">DKI Jakarta</option>
                                                <option value="bandung">Bandung</option>
                                                <option value="semarang">Semarang</option>
                                                <option value="yogyakarta">Yogyakarta</option>
                                                <option value="surabaya">Surabaya</option>
                                                <option value="medan">Medan</option>
                                                <option value="padang">Padang</option>
                                                <option value="pekanbaru">Pekanbaru</option>
                                                <option value="lampung">Bandar Lampung</option>
                                                <option value="denpasar">Denpasar</option>
                                                <option value="makassar">Makassar</option>
                                                <option value="jayapura">Jayapura</option>
                                            </optgroup>
                                        </select>
                                    </div>
                                    <div class="text-xs font-extrabold text-white flex items-center gap-1.5">
                                        <span>Jadwal Sholat Realtime</span>
                                        <span class="inline-block w-2 h-2 rounded-full bg-emerald-400"></span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button type="button" @click="playBellChime()" title="Tes Suara Pengingat" class="w-7 h-7 rounded-full bg-slate-800 hover:bg-emerald-700 text-emerald-300 hover:text-white border border-slate-600 flex items-center justify-center cursor-pointer transition-colors" style="background-color: #1e293b;">
                                        <span class="material-symbols-outlined text-[14px]">notifications_active</span>
                                    </button>
                                    <div class="bg-emerald-700 text-white px-2.5 py-1 rounded-full text-[10px] font-bold flex items-center gap-1 border border-emerald-500">
                                        <span class="material-symbols-outlined text-[13px]">explore</span>
                                        <span x-text="locations[selectedLoc].qibla"></span>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-2xl p-2.5 sm:p-3 border border-slate-700 flex justify-between items-center text-xs" style="background-color: #1e293b !important;">
                                <div>
                                    <span class="text-[9px] font-bold text-emerald-400 uppercase tracking-wider block">Waktu Sekarang</span>
                                    <span class="font-extrabold text-amber-300 text-base sm:text-lg font-mono tracking-wider" style="color: #fcd34d !important;" x-text="liveTimeStr"></span>
                                </div>
                                <div class="text-right space-y-0.5">
                                    <span class="text-[10px] font-semibold text-slate-200 block" x-text="liveDateStr"></span>
                                    <span class="text-[9px] font-bold text-white px-2 py-0.5 rounded-full inline-block border border-emerald-500 bg-emerald-700" x-text="hijriDateStr"></span>
                                </div>
                            </div>

                            <div class="rounded-2xl p-3 border border-emerald-500/60 space-y-2" style="background-color: #064e3b !important;">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <span class="text-[9px] font-bold text-emerald-200 uppercase tracking-wider flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[13px]">alarm</span>
                                            <span>Sholat Berikutnya</span>
                                        </span>
                                        <div class="text-base sm:text-lg font-black text-amber-300 flex items-baseline gap-2" style="color: #fcd34d !important;">
                                            <span x-text="nextPrayerName"></span>
                                            <span class="text-xs font-bold text-white" x-text="nextPrayerTime"></span>
                                        </div>
                                    </div>
                                    <div class="px-2.5 py-1 rounded-xl text-[11px] font-extrabold font-mono flex items-center gap-1" style="background-color: #022c22 !important; color: #fcd34d !important; border: 1px solid #f59e0b !important;">
                                        <span class="material-symbols-outlined text-[13px]">hourglass_top</span>
                                        <span x-text="'- ' + countdownStr"></span>
                                    </div>
                                </div>
                                <div class="space-y-1">
                                    <div class="flex justify-between items-center text-[9px] text-emerald-200 font-semibold uppercase">
                                        <span x-text="'Dari ' + prevPrayerName"></span>
                                        <span x-text="progressPercent + '% terlewati'"></span>
                                        <span x-text="'Menuju ' + nextPrayerName"></span>
                                    </div>
                                    <div class="w-full rounded-full h-1.5 overflow-hidden" style="background-color: #022c22 !important;">
                                        <div class="h-1.5 rounded-full transition-all duration-700" style="background: linear-gradient(90deg, #10b981 0%, #f59e0b 100%) !important;" :style="'width: ' + progressPercent + '%'"></div>
                                    </div>
                                </div>
                                <template x-if="isAdzanNow">
                                    <div class="border border-emerald-400 text-white px-2.5 py-1.5 rounded-xl text-[10px] font-bold text-center flex items-center justify-center gap-1.5 bg-emerald-700">
                                        <i class="fa-solid fa-mosque"></i>
                                        <span x-text="'Waktu ' + prevPrayerName + ' telah masuk. Mari tunaikan sholat.'"></span>
                                    </div>
                                </template>
                            </div>

                            <div class="grid grid-cols-5 gap-1.5 pt-0.5">
                                @foreach([['subuh', 'wb_twilight', 'Subuh'], ['dzuhur', 'wb_sunny', 'Dzuhur'], ['ashar', 'partly_cloudy_day', 'Ashar'], ['maghrib', 'bedtime', 'Maghrib'], ['isya', 'nights_stay', 'Isya']] as [$pKey, $pIcon, $pLabel])
                                <div :class="nextPrayerKey === '{{ $pKey }}' ? 'border-2 border-amber-400 shadow-lg scale-[1.03]' : 'border border-slate-700'" class="p-1.5 sm:p-2 rounded-xl text-center flex flex-col justify-center items-center transition-all" :style="nextPrayerKey === '{{ $pKey }}' ? 'background-color: #fbbf24 !important; color: #020617 !important;' : 'background-color: #1e293b !important; color: #ffffff !important;'">
                                    <span class="material-symbols-outlined text-[14px]" :style="nextPrayerKey === '{{ $pKey }}' ? 'color: #020617 !important;' : 'color: #94a3b8 !important;'">{{ $pIcon }}</span>
                                    <div class="text-[8px] sm:text-[9px] font-bold uppercase tracking-tight mt-0.5" :style="nextPrayerKey === '{{ $pKey }}' ? 'color: #020617 !important;' : 'color: #94a3b8 !important;'">{{ $pLabel }}</div>
                                    <div class="text-[10px] sm:text-xs font-extrabold whitespace-nowrap" :style="nextPrayerKey === '{{ $pKey }}' ? 'color: #020617 !important;' : 'color: #ffffff !important;'" x-text="locations[selectedLoc].{{ $pKey }}"></div>
                                    <template x-if="nextPrayerKey === '{{ $pKey }}'">
                                        <span class="text-[7px] font-black uppercase px-1 rounded mt-0.5 bg-slate-950 text-amber-300">NEXT</span>
                                    </template>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        {{-- ========================================================
             SESI 2: FLOATING QUICK ACTION HUB (8 Kartu Akses Cepat Ala Halaman Unit)
             ======================================================== --}}
        <section class="-mt-10 sm:-mt-12 relative z-30 max-w-6xl mx-auto px-5 sm:px-8 lg:px-12">
            <div class="surface-card bg-white rounded-3xl p-3 sm:p-6 shadow-2xl border border-slate-200/80">
                <div class="grid grid-cols-4 lg:grid-cols-8 gap-2 sm:gap-4 text-center">
                    <a href="{{ route('school.spmb') }}" class="group p-2 sm:p-3 rounded-2xl hover:bg-slate-100 dark:hover:bg-slate-800 transition flex flex-col items-center">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-lg sm:text-xl mb-1.5 group-hover:scale-110 transition">
                            <i class="fa-solid fa-graduation-cap"></i>
                        </div>
                        <span class="text-[10px] sm:text-xs font-bold text-slate-800 dark:text-slate-100 group-hover:text-emerald-700 dark:group-hover:text-amber-300 line-clamp-1">SPMB</span>
                    </a>

                    <a href="{{ route('school.profil') }}" class="group p-2 sm:p-3 rounded-2xl hover:bg-slate-100 dark:hover:bg-slate-800 transition flex flex-col items-center">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center text-lg sm:text-xl mb-1.5 group-hover:scale-110 transition">
                            <i class="fa-solid fa-landmark"></i>
                        </div>
                        <span class="text-[10px] sm:text-xs font-bold text-slate-800 dark:text-slate-100 group-hover:text-amber-600 dark:group-hover:text-amber-300 line-clamp-1">Profil</span>
                    </a>

                    <a href="#unit-sekolah" class="group p-2 sm:p-3 rounded-2xl hover:bg-slate-100 dark:hover:bg-slate-800 transition flex flex-col items-center">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-sky-100 text-sky-700 flex items-center justify-center text-lg sm:text-xl mb-1.5 group-hover:scale-110 transition">
                            <i class="fa-solid fa-school"></i>
                        </div>
                        <span class="text-[10px] sm:text-xs font-bold text-slate-800 dark:text-slate-100 group-hover:text-sky-700 dark:group-hover:text-amber-300 line-clamp-1">Unit</span>
                    </a>

                    <a href="#smartedu-ekosistem" class="group p-2 sm:p-3 rounded-2xl hover:bg-slate-100 dark:hover:bg-slate-800 transition flex flex-col items-center">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-teal-100 text-teal-700 flex items-center justify-center text-lg sm:text-xl mb-1.5 group-hover:scale-110 transition">
                            <i class="fa-solid fa-cubes"></i>
                        </div>
                        <span class="text-[10px] sm:text-xs font-bold text-slate-800 dark:text-slate-100 group-hover:text-teal-700 dark:group-hover:text-amber-300 line-clamp-1">SmartEdu</span>
                    </a>

                    <a href="{{ route('school.berita') }}" class="group p-2 sm:p-3 rounded-2xl hover:bg-slate-100 dark:hover:bg-slate-800 transition flex flex-col items-center">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-orange-100 text-orange-700 flex items-center justify-center text-lg sm:text-xl mb-1.5 group-hover:scale-110 transition">
                            <i class="fa-solid fa-newspaper"></i>
                        </div>
                        <span class="text-[10px] sm:text-xs font-bold text-slate-800 dark:text-slate-100 group-hover:text-orange-600 dark:group-hover:text-amber-300 line-clamp-1">Berita</span>
                    </a>

                    <a href="{{ route('school.artikel') }}" class="group p-2 sm:p-3 rounded-2xl hover:bg-slate-100 dark:hover:bg-slate-800 transition flex flex-col items-center">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-lg sm:text-xl mb-1.5 group-hover:scale-110 transition">
                            <i class="fa-solid fa-book-open"></i>
                        </div>
                        <span class="text-[10px] sm:text-xs font-bold text-slate-800 dark:text-slate-100 group-hover:text-indigo-700 dark:group-hover:text-amber-300 line-clamp-1">Artikel</span>
                    </a>

                    <a href="{{ route('school.espp') }}" class="group p-2 sm:p-3 rounded-2xl hover:bg-slate-100 dark:hover:bg-slate-800 transition flex flex-col items-center">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-cyan-100 text-cyan-700 flex items-center justify-center text-lg sm:text-xl mb-1.5 group-hover:scale-110 transition">
                            <i class="fa-solid fa-credit-card"></i>
                        </div>
                        <span class="text-[10px] sm:text-xs font-bold text-slate-800 dark:text-slate-100 group-hover:text-cyan-700 dark:group-hover:text-amber-300 line-clamp-1">Cek E-SPP</span>
                    </a>

                    <a href="{{ route('school.layanan') }}" class="group p-2 sm:p-3 rounded-2xl hover:bg-slate-100 dark:hover:bg-slate-800 transition flex flex-col items-center">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-rose-100 text-rose-700 flex items-center justify-center text-lg sm:text-xl mb-1.5 group-hover:scale-110 transition">
                            <i class="fa-solid fa-handshake-angle"></i>
                        </div>
                        <span class="text-[10px] sm:text-xs font-bold text-slate-800 dark:text-slate-100 group-hover:text-rose-700 dark:group-hover:text-amber-300 line-clamp-1">Layanan</span>
                    </a>
                </div>
            </div>
        </section>

        {{-- ========================================================
             SESI 3: HIGHLIGHT BANNER PENERIMAAN SISWA BARU (SPMB)
             ======================================================== --}}
        <section class="py-10 sm:py-14 max-w-6xl mx-auto px-5 sm:px-8 lg:px-12">
            <div class="bg-gradient-to-r from-[#004532] via-[#065f46] to-[#022c22] rounded-3xl p-6 sm:p-10 text-white shadow-2xl border border-emerald-800/60 reveal-fade-up">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-4 flex justify-center">
                        <div class="w-full max-w-[240px] sm:max-w-[270px] rounded-2xl overflow-hidden shadow-2xl border-4 border-amber-400/50 bg-slate-900 aspect-[3/4]">
                            <img src="{{ asset('/images/spmb/banner_spmb_official.jpg') }}"
                                 alt="Brosur Resmi SPMB SIT Robbani"
                                 loading="lazy"
                                 class="w-full h-full object-cover"
                                 onerror="this.onerror=null; this.src='/images/logo-robbani-official.png';">
                        </div>
                    </div>

                    <div class="lg:col-span-8 space-y-4 text-center lg:text-left">
                        <div class="inline-flex items-center gap-2 bg-amber-400/20 text-amber-300 border border-amber-400/30 px-3.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider">
                            <i class="fa-solid fa-bullhorn"></i>
                            <span>Pendaftaran Tahun Ajaran 2026/2027</span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight leading-tight">
                            Penerimaan Peserta Didik Baru (SPMB) Terpadu SIT Robbani
                        </h2>
                        <p class="text-xs sm:text-sm text-emerald-100/90 font-light leading-relaxed max-w-2xl mx-auto lg:mx-0">
                            Bergabung bersama ekosistem pendidikan Islam terpadu unggulan di Ogan Ilir mulai jenjang KB/TKIT, SDIT, SMPIT hingga tahap persiapan SMAIT dengan kurikulum terpadu JSIT &amp; Merdeka.
                        </p>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1 text-left">
                            <div class="bg-white/10 border border-white/15 rounded-2xl p-3.5 flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-amber-400/20 text-amber-300 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-layer-group"></i>
                                </div>
                                <div>
                                    <h4 class="text-xs font-bold text-white">Berjenjang</h4>
                                    <p class="text-[10px] text-emerald-100">PAUD hingga Menengah</p>
                                </div>
                            </div>
                            <div class="bg-white/10 border border-white/15 rounded-2xl p-3.5 flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-amber-400/20 text-amber-300 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-book-quran"></i>
                                </div>
                                <div>
                                    <h4 class="text-xs font-bold text-white">Tahfidz Mutqin</h4>
                                    <p class="text-[10px] text-emerald-100">Bimbingan Terukur</p>
                                </div>
                            </div>
                            <div class="bg-white/10 border border-white/15 rounded-2xl p-3.5 flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-amber-400/20 text-amber-300 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-laptop-code"></i>
                                </div>
                                <div>
                                    <h4 class="text-xs font-bold text-white">SmartEdu IT</h4>
                                    <p class="text-[10px] text-emerald-100">Presensi &amp; E-SPP Online</p>
                                </div>
                            </div>
                        </div>

                        <div class="pt-2 flex flex-col sm:flex-row items-stretch sm:items-center justify-center lg:justify-start gap-3">
                            <a href="{{ route('school.spmb') }}" class="px-7 py-3 rounded-full font-black text-xs uppercase tracking-wider bg-gradient-to-r from-amber-400 via-amber-500 to-amber-600 text-slate-950 shadow-lg hover:brightness-105 transition flex items-center justify-center gap-2">
                                <i class="fa-solid fa-graduation-cap"></i>
                                <span>Daftar SPMB Online</span>
                            </a>
                            <a href="https://api.whatsapp.com/send?phone=62811747472" target="_blank" rel="noopener" class="px-6 py-3 rounded-full font-bold text-xs uppercase tracking-wider bg-white/10 hover:bg-white/20 text-white border border-white/25 transition flex items-center justify-center gap-2">
                                <i class="fa-brands fa-whatsapp text-emerald-300 text-sm"></i>
                                <span>Hubungi Panitia SPMB</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ========================================================
             SESI 4: SAMBUTAN KETUA YAYASAN (Gaya Kartu Halaman Unit)
             ======================================================== --}}
        <section class="py-8 sm:py-12 max-w-6xl mx-auto px-5 sm:px-8 lg:px-12">
            <div class="surface-card bg-white rounded-3xl p-6 sm:p-10 shadow-xl border border-slate-200/80 reveal-fade-up">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-4 flex justify-center">
                        <div class="w-48 h-60 sm:w-56 sm:h-72 rounded-2xl overflow-hidden shadow-xl border-4 border-white dark:border-slate-800 ring-4 ring-slate-100 dark:ring-slate-800 bg-slate-50 relative group">
                            <img width="240" height="300" loading="lazy" decoding="async"
                                 src="{{ !empty($settings['principal_photo']) && !str_contains($settings['principal_photo'], 'principal_photo_6a7f525a6292e') && !str_contains($settings['principal_photo'], 'SmartEdu') ? asset($settings['principal_photo']) : asset('images/sughesti_wulandari.webp') }}"
                                 alt="{{ $settings['principal_name'] ?? 'Sughesti Wulandari, S.Pd' }}"
                                 class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-500"
                                 onerror="this.onerror=null; this.src='{{ asset('images/sughesti_wulandari.webp') }}';">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>
                            <div class="absolute bottom-3 inset-x-0 text-center text-white px-2">
                                <span class="block text-xs font-extrabold truncate">{{ $settings['principal_name'] }}</span>
                                <span class="inline-block bg-amber-400 text-slate-950 font-black text-[9px] uppercase px-2.5 py-0.5 rounded-full mt-1">Ketua Yayasan</span>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-8 space-y-4 text-center lg:text-left">
                        <div class="inline-flex items-center gap-2 bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-amber-300 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">
                            <i class="fa-solid fa-user-tie text-emerald-700 dark:text-amber-400"></i>
                            <span>{{ $settings['principal_title'] }}</span>
                        </div>
                        <h2 class="text-xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-tight">
                            Membangun Generasi Qur'ani, Cerdas &amp; Berkarakter Mulia
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed italic">
                            "{{ $settings['principal_greeting'] }}"
                        </p>
                        <div class="pt-2 flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3">
                            <a href="{{ route('school.profil') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full text-xs font-bold bg-emerald-700 hover:bg-emerald-800 text-white shadow-md transition">
                                <span>Baca Sambutan Lengkap</span>
                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </a>
                            <a href="{{ route('school.profil') }}#visi-misi" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full text-xs font-bold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-200 dark:hover:bg-slate-700 transition">
                                <span>Visi &amp; Misi Yayasan</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ========================================================
             SESI 5: 4 UNIT PENDIDIKAN SIT ROBBANI
             ======================================================== --}}
        <section id="unit-sekolah" class="py-10 sm:py-14 max-w-6xl mx-auto px-5 sm:px-8 lg:px-12 space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-4 border-b border-slate-200 dark:border-slate-800 text-center sm:text-left">
                <div class="space-y-1">
                    <span class="text-xs font-black uppercase tracking-wider text-emerald-700 dark:text-amber-400 block">Jenjang Pendidikan</span>
                    <h2 class="text-xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">Unit Pendidikan SIT Robbani</h2>
                </div>
                <p class="text-xs text-slate-500 dark:text-slate-400 max-w-md">Pendidikan berjenjang terpadu dari tingkat usia dini hingga tingkat menengah atas.</p>
            </div>

            @php
                $isSmaitActive = isset($schoolsKeyed['SMAIT']) ? (bool)$schoolsKeyed['SMAIT']->is_active : false;
                $unitCards = [
                    ['code' => 'tkit', 'label' => 'KB/TKIT Robbani', 'logo' => '/images/logo_tkit.png', 'fallback_photo' => '/uploads/media/ani-oktar-yansi-spd-i-scaled_0a6337c9.jpg', 'desc' => 'Kelompok Bermain & TK Islam Terpadu Terakreditasi A.', 'border' => 'border-orange-500 hover:border-orange-500', 'title_cls' => 'text-orange-600 dark:text-orange-400', 'btn_cls' => 'border-orange-600 text-orange-700 hover:bg-orange-600 hover:text-white dark:border-orange-500 dark:text-orange-300', 'active' => true],
                    ['code' => 'sdit', 'label' => 'SDIT Robbani', 'logo' => '/images/logo_sdit.png', 'fallback_photo' => '/uploads/media/gtk_sd_nur-amalia-s-pd_99acbccf.png', 'desc' => 'Sekolah Dasar Islam Terpadu Terakreditasi B & Program Tahfidz.', 'border' => 'border-emerald-500 hover:border-emerald-500', 'title_cls' => 'text-emerald-700 dark:text-emerald-400', 'btn_cls' => 'border-emerald-700 text-emerald-800 hover:bg-emerald-700 hover:text-white dark:border-emerald-500 dark:text-emerald-300', 'active' => true],
                    ['code' => 'smpit', 'label' => 'SMPIT Robbani', 'logo' => '/images/logo_smpit.png', 'fallback_photo' => '/uploads/media/kepsek_smp_whatsapp-image-2024-12-03-at-104531-1_094bd24f.jpeg', 'desc' => 'Sekolah Menengah Pertama Islam Terpadu Terakreditasi B (Fullday School).', 'border' => 'border-blue-500 hover:border-blue-500', 'title_cls' => 'text-blue-600 dark:text-blue-400', 'btn_cls' => 'border-blue-600 text-blue-700 hover:bg-blue-600 hover:text-white dark:border-blue-500 dark:text-blue-300', 'active' => true],
                    ['code' => 'smait', 'label' => 'SMAIT Robbani', 'logo' => '/images/logo_smait.png', 'fallback_photo' => '', 'desc' => 'Sekolah Menengah Atas dengan program unggulan sains & IT.', 'border' => 'border-purple-500 hover:border-purple-500', 'title_cls' => 'text-purple-600 dark:text-purple-400', 'btn_cls' => 'border-purple-600 text-purple-700 hover:bg-purple-600 hover:text-white dark:border-purple-500 dark:text-purple-300', 'active' => $isSmaitActive],
                ];
            @endphp

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
                @foreach($unitCards as $uc)
                @php $prof = $unitProfiles[$uc['code']] ?? []; @endphp
                <div class="surface-card bg-white rounded-3xl p-4 sm:p-5 text-center shadow-lg border border-slate-200/80 hover:-translate-y-1 transition duration-300 flex flex-col justify-between relative group reveal-fade-up">
                    @if($uc['code'] === 'smait' && !$uc['active'])
                        <span class="absolute top-3 right-3 px-2.5 py-0.5 rounded-full bg-amber-400 text-slate-950 font-black text-[9px] uppercase tracking-wider inline-flex items-center gap-1">
                            <i class="fa-solid fa-clock"></i> Segera Dibuka
                        </span>
                    @endif
                    <div>
                        <div class="h-10 mb-3 flex items-center justify-center">
                            <img src="{{ $uc['logo'] }}" alt="Logo {{ $uc['label'] }}" width="120" height="36" loading="lazy" decoding="async" class="max-h-9 w-auto object-contain">
                        </div>

                        @if($uc['code'] === 'smait' && empty($prof['principal_photo']))
                        <div class="w-28 h-36 sm:w-32 sm:h-40 mx-auto mb-3 rounded-2xl border-2 border-dashed border-purple-400/60 bg-slate-50 dark:bg-slate-800/60 flex flex-col items-center justify-center">
                            <i class="fa-solid fa-user-graduate text-3xl text-slate-300 dark:text-slate-600"></i>
                            <span class="text-[9px] font-bold text-slate-400 mt-1.5 uppercase">Tahap Persiapan</span>
                        </div>
                        @else
                        <div class="w-28 h-36 sm:w-32 sm:h-40 mx-auto mb-3 rounded-2xl overflow-hidden border-2 {{ $uc['border'] }} shadow-md bg-slate-100 dark:bg-slate-800">
                            <img src="{{ $prof['principal_photo'] ?? $uc['fallback_photo'] }}" alt="{{ $prof['principal_name'] ?? $uc['label'] }}" width="128" height="160" loading="lazy" decoding="async" class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-500" onerror="this.onerror=null; this.src='/images/logo-robbani-official.png';">
                        </div>
                        @endif

                        <h3 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white mb-1">{{ $uc['label'] }}</h3>

                        <div class="surface-muted bg-slate-50 p-2 rounded-xl border border-slate-200/80 mb-3 space-y-0.5">
                            <span class="text-xs font-bold text-slate-900 dark:text-white block truncate">{{ $prof['principal_name'] ?? '—' }}</span>
                            <span class="text-[10px] font-bold {{ $uc['title_cls'] }} block uppercase truncate">{{ $prof['principal_title'] ?? ('Kepala ' . $uc['label']) }}</span>
                        </div>

                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mb-4 leading-relaxed line-clamp-2">{{ $uc['desc'] }}</p>
                    </div>

                    @if($uc['active'])
                        <a href="{{ route('school.unit', $uc['code']) }}" class="inline-flex items-center justify-center gap-1.5 px-3 py-2 border {{ $uc['btn_cls'] }} font-bold rounded-full transition-colors text-[11px] sm:text-xs w-full">
                            <span>Detail Unit</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    @else
                        <button type="button" onclick="Swal.fire({icon: 'info', title: 'SMAIT Robbani — Segera Dibuka', text: 'Unit SMAIT Robbani Ogan Ilir saat ini dalam tahap persiapan operasional & fasilitas. Informasi pendaftaran resmi akan diumumkan segera.', confirmButtonColor: '#059669', confirmButtonText: 'Siap, Mengerti'})" class="inline-flex items-center justify-center gap-1.5 px-3 py-2 border border-amber-500/70 bg-amber-50 dark:bg-slate-800 text-amber-800 dark:text-amber-300 font-bold rounded-full text-[11px] sm:text-xs w-full cursor-pointer">
                            <i class="fa-solid fa-clock"></i>
                            <span>Segera Dibuka</span>
                        </button>
                    @endif
                </div>
                @endforeach
            </div>
        </section>

        {{-- ========================================================
             SESI 6: WARTA, BERITA TERKINI & KABAR PER UNIT (Unit SESI 5 Style)
             ======================================================== --}}
        <section id="berita" class="py-10 sm:py-14 max-w-6xl mx-auto px-5 sm:px-8 lg:px-12 space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-4 border-b border-slate-200 dark:border-slate-800 text-center sm:text-left">
                <div class="space-y-1">
                    <span class="text-xs font-black uppercase tracking-wider text-emerald-700 dark:text-amber-400 block">Kabar Terkini</span>
                    <h2 class="text-xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">Warta &amp; Informasi Kampus</h2>
                </div>
                <a href="{{ route('school.berita') }}" class="inline-flex items-center justify-center sm:justify-start gap-1.5 text-xs font-bold text-emerald-700 dark:text-amber-300 hover:underline shrink-0">
                    <span>Lihat Semua Berita</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                @if(count($newsList) > 0)
                    @php $topNews = $newsList[0]; @endphp
                    <div class="lg:col-span-7 surface-card bg-white rounded-3xl overflow-hidden shadow-xl border border-slate-200/80 group flex flex-col justify-between reveal-fade-up">
                        <div>
                            <div class="relative h-60 sm:h-72 overflow-hidden bg-slate-900">
                                <img width="600" height="340" loading="lazy" decoding="async" src="{{ $topNews['image'] }}" alt="{{ $topNews['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" onerror="this.onerror=null; this.src='/images/logo-robbani-official.png'; this.className='w-full h-full object-contain p-6 bg-white';">
                                <span class="absolute top-4 left-4 bg-emerald-700 text-white text-[10px] font-bold uppercase tracking-wider px-3 py-1 rounded-full shadow">
                                    {{ $topNews['category'] ?? 'Berita Utama' }}
                                </span>
                            </div>
                            <div class="p-6 space-y-2.5">
                                <span class="text-xs text-slate-400 font-medium flex items-center gap-1.5">
                                    <i class="fa-regular fa-clock"></i>
                                    <span>{{ $topNews['date'] }}</span>
                                </span>
                                <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 dark:text-white group-hover:text-emerald-700 dark:group-hover:text-amber-300 transition leading-snug">
                                    <a href="{{ route('school.berita.show', $topNews['slug'] ?? \Illuminate\Support\Str::slug($topNews['title'])) }}">{{ $topNews['title'] }}</a>
                                </h3>
                                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 line-clamp-2 leading-relaxed">
                                    {{ $topNews['excerpt'] ?? $topNews['summary'] ?? '' }}
                                </p>
                            </div>
                        </div>
                        <div class="px-6 pb-6">
                            <a href="{{ route('school.berita.show', $topNews['slug'] ?? \Illuminate\Support\Str::slug($topNews['title'])) }}" class="text-emerald-700 dark:text-amber-300 font-bold text-xs inline-flex items-center gap-1.5 hover:underline">
                                <span>Baca Selengkapnya</span>
                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-5 space-y-3 flex flex-col justify-between">
                        @foreach(array_slice($newsList, 1, 5) as $sideNews)
                        <a href="{{ route('school.berita.show', $sideNews['slug'] ?? \Illuminate\Support\Str::slug($sideNews['title'])) }}"
                           class="surface-card bg-white rounded-2xl p-3.5 shadow-sm hover:shadow-md border border-slate-200/80 hover:border-emerald-500 transition group flex items-center gap-3.5 reveal-fade-up">
                            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl overflow-hidden bg-slate-100 dark:bg-slate-800 shrink-0">
                                <img width="80" height="80" loading="lazy" decoding="async" src="{{ $sideNews['image'] }}" alt="{{ $sideNews['title'] }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-300" onerror="this.onerror=null; this.src='/images/logo-robbani-official.png'; this.className='w-full h-full object-contain p-2 bg-white';">
                            </div>
                            <div class="space-y-1 min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-2 text-[10px] text-slate-400 font-medium">
                                    <span>{{ $sideNews['date'] }}</span>
                                    <span class="px-2 py-0.5 rounded bg-emerald-50 dark:bg-slate-800 text-emerald-700 dark:text-amber-300 font-bold uppercase text-[9px] truncate max-w-[110px]">{{ $sideNews['category'] ?? 'Berita' }}</span>
                                </div>
                                <h4 class="text-xs font-bold text-slate-900 dark:text-white group-hover:text-emerald-700 dark:group-hover:text-amber-300 transition line-clamp-2 leading-snug">
                                    {{ $sideNews['title'] }}
                                </h4>
                            </div>
                        </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Filter Tab Kabar Khusus Unit Sekolah -->
            <div id="agenda-sekolah" x-data="{ activeUnitTab: 'all' }" class="pt-8 border-t border-slate-200 dark:border-slate-800 space-y-5">
                <div class="flex flex-col md:flex-row items-center justify-between gap-3 text-center md:text-left">
                    <div>
                        <span class="text-[11px] font-black uppercase tracking-wider text-emerald-700 dark:text-amber-400 block">Kabar Khusus Unit</span>
                        <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 dark:text-white">Berita &amp; Kegiatan Per Unit Sekolah</h3>
                    </div>

                    <div class="flex items-center gap-1.5 sm:gap-2 overflow-x-auto pb-1 scrollbar-none w-full md:w-auto justify-start sm:justify-center">
                        <button type="button" @click="activeUnitTab = 'all'" :class="activeUnitTab === 'all' ? 'bg-emerald-700 text-white shadow' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700'" class="px-3.5 py-2 rounded-full font-bold text-[11px] sm:text-xs shrink-0 transition inline-flex items-center gap-1.5 cursor-pointer">
                            <i class="fa-solid fa-border-all text-[10px]"></i>
                            <span>Semua Unit</span>
                        </button>
                        <button type="button" @click="activeUnitTab = 'tkit'" :class="activeUnitTab === 'tkit' ? 'bg-emerald-700 text-white shadow' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700'" class="px-3.5 py-2 rounded-full font-bold text-[11px] sm:text-xs shrink-0 transition cursor-pointer">
                            KB/TKIT
                        </button>
                        <button type="button" @click="activeUnitTab = 'sdit'" :class="activeUnitTab === 'sdit' ? 'bg-orange-600 text-white shadow' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700'" class="px-3.5 py-2 rounded-full font-bold text-[11px] sm:text-xs shrink-0 transition cursor-pointer">
                            SDIT
                        </button>
                        <button type="button" @click="activeUnitTab = 'smpit'" :class="activeUnitTab === 'smpit' ? 'bg-blue-600 text-white shadow' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700'" class="px-3.5 py-2 rounded-full font-bold text-[11px] sm:text-xs shrink-0 transition cursor-pointer">
                            SMPIT
                        </button>
                        <button type="button" @click="activeUnitTab = 'smait'" :class="activeUnitTab === 'smait' ? 'bg-purple-600 text-white shadow' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700'" class="px-3.5 py-2 rounded-full font-bold text-[11px] sm:text-xs shrink-0 transition cursor-pointer">
                            SMAIT
                        </button>
                    </div>
                </div>

                @php
                    $showcaseNews = [];
                    $collectedSlugs = [];
                    foreach (['tkit', 'sdit', 'smpit', 'smait'] as $uTarget) {
                        $uCount = 0;
                        foreach ($newsList as $nItem) {
                            $u = strtolower($nItem['unit'] ?? 'yayasan');
                            $c = strtolower($nItem['category'] ?? '');
                            $t = strtolower($nItem['title'] ?? '');
                            if ($u === $uTarget || str_contains($c, $uTarget) || str_contains($t, $uTarget)) {
                                $sKey = $nItem['slug'] ?? $nItem['title'];
                                if (!isset($collectedSlugs[$sKey])) {
                                    $collectedSlugs[$sKey] = true;
                                    $showcaseNews[] = $nItem;
                                    $uCount++;
                                }
                            }
                            if ($uCount >= 4) break;
                        }
                    }
                    foreach ($newsList as $nItem) {
                        $sKey = $nItem['slug'] ?? $nItem['title'];
                        if (!isset($collectedSlugs[$sKey])) {
                            $collectedSlugs[$sKey] = true;
                            $showcaseNews[] = $nItem;
                        }
                        if (count($showcaseNews) >= 24) break;
                    }
                    if (empty($showcaseNews)) $showcaseNews = array_slice($newsList, 0, 12);
                @endphp

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                    @foreach($showcaseNews as $item)
                    @php
                        $uCode = strtolower($item['unit'] ?? 'yayasan');
                        $catStr = strtolower($item['category'] ?? '');
                        $badgeColor = match($uCode) {
                            'tkit' => 'bg-emerald-700 text-white',
                            'sdit' => 'bg-orange-600 text-white',
                            'smpit' => 'bg-blue-600 text-white',
                            'smait' => 'bg-purple-600 text-white',
                            default => 'bg-slate-800 text-white',
                        };
                        $linkSlug = $item['slug'] ?? \Illuminate\Support\Str::slug($item['title']);
                    @endphp
                    <div x-show="activeUnitTab === 'all' ? $el.dataset.index < 8 : (activeUnitTab === '{{ $uCode }}' || '{{ $catStr }}'.includes(activeUnitTab))" data-index="{{ $loop->index }}" x-transition class="surface-card bg-white border border-slate-200/80 rounded-2xl p-3 sm:p-4 shadow-xs hover:shadow-md hover:border-emerald-500 transition flex flex-col justify-between group space-y-2.5">
                        <div class="space-y-2">
                            <a href="{{ route('school.berita.show', $linkSlug) }}" class="block relative h-28 sm:h-36 overflow-hidden rounded-xl bg-slate-900">
                                <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" width="400" height="240" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" onerror="this.onerror=null; this.src='/images/logo-robbani-official.png'; this.className='w-full h-full object-contain p-3 bg-white';">
                                <span class="absolute top-2 left-2 {{ $badgeColor }} px-2 py-0.5 rounded-md text-[9px] font-bold uppercase shadow">
                                    {{ strtoupper($item['unit'] ?? $item['category'] ?? 'Berita') }}
                                </span>
                            </a>
                            <div class="space-y-1">
                                <span class="text-[10px] text-slate-400 font-medium flex items-center gap-1">
                                    <i class="fa-regular fa-calendar"></i>
                                    <span>{{ $item['date'] }}</span>
                                </span>
                                <a href="{{ route('school.berita.show', $linkSlug) }}" class="block">
                                    <h4 class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white group-hover:text-emerald-700 dark:group-hover:text-amber-300 transition-colors line-clamp-2 leading-snug">
                                        {{ $item['title'] }}
                                    </h4>
                                </a>
                            </div>
                        </div>
                        <a href="{{ route('school.berita.show', $linkSlug) }}" class="text-[11px] font-bold text-emerald-700 dark:text-amber-300 hover:underline inline-flex items-center gap-1 pt-1">
                            <span>Baca Berita</span>
                            <i class="fa-solid fa-arrow-right text-[9px]"></i>
                        </a>
                    </div>
                    @endforeach
                </div>

                @if(count($newsList) > 8)
                <div class="pt-2 text-center">
                    <a href="{{ route('school.berita') }}" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs shadow-md transition">
                        <span>Lihat Seluruh Berita &amp; Artikel ({{ count($newsList) + count($articleList) }})</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
                @endif
            </div>
        </section>

        {{-- ========================================================
             SESI 7: EKOSISTEM DIGITAL SMARTEDU (Clean FontAwesome Icons)
             ======================================================== --}}
        <section id="smartedu-ekosistem" class="py-10 sm:py-14 max-w-6xl mx-auto px-5 sm:px-8 lg:px-12" x-data="{ activeModuleTab: 'akademik' }">
            <div class="surface-card bg-white rounded-3xl p-6 sm:p-10 shadow-xl border border-slate-200/80 space-y-6 reveal-fade-up">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-slate-200 dark:border-slate-800 pb-4">
                    <div class="space-y-1">
                        <span class="text-xs font-black uppercase tracking-wider text-emerald-700 dark:text-amber-400 block">Smart Education Platform</span>
                        <h2 class="text-xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">Ekosistem Digital Sekolah</h2>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300">Platform digital terintegrasi satu pintu untuk seluruh civitas akademika SIT Robbani.</p>
                    </div>
                    <a href="{{ route('admin.login') }}" class="px-5 py-2.5 rounded-full bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs shadow transition inline-flex items-center justify-center gap-2 shrink-0">
                        <i class="fa-solid fa-lock"></i>
                        <span>Login Admin &amp; Guru</span>
                    </a>
                </div>

                @php
                    $smartEduTabs = [
                        'akademik' => ['label' => 'Akademik & KBM', 'sub' => 'LMS, CBT, E-Rapor, Presensi', 'icon' => 'fa-graduation-cap', 'items' => [
                            ['fa-book-open', 'LMS & Kelas Online', 'Interaktif', 'Materi ajar multimedia, bank soal, tugas & kuis online per rombel.'],
                            ['fa-laptop-file', 'CBT Ujian & Asesmen', 'Anti-Curang', 'Ujian komputer otomatis, acak butir soal, timer & analisis instan.'],
                            ['fa-chart-column', 'E-Rapor Merdeka', 'PDF Resmi', 'Leger nilai formatif & sumatif otomatis, cetak rapor standar Diknas.'],
                            ['fa-user-check', 'Presensi Digital Realtime', 'Otomatis', 'Pencatatan kehadiran siswa & GTK harian via gate & rekap akurat.'],
                            ['fa-chalkboard-user', 'Jurnal Mengajar Guru', 'KBM', 'Agenda tatap muka kelas, capaian materi & supervisi kepala sekolah.'],
                            ['fa-calendar-days', 'Jadwal & Kalender', 'Sinkron', 'Plotting jam mengajar guru, roling kelas & kalender akademik terpadu.'],
                        ]],
                        'keuangan' => ['label' => 'Keuangan & POS', 'sub' => 'SPP, Tabungan, Kantin RFID', 'icon' => 'fa-credit-card', 'items' => [
                            ['fa-file-invoice-dollar', 'Tagihan SPP & E-Billing', 'Otomatis', 'Manajemen pos SPP per unit, kasir & cetak kuitansi PDF resmi.'],
                            ['fa-piggy-bank', 'Tabungan Siswa Digital', 'Realtime', 'Buku tabungan digital, setor/tarik cepat & transparansi wali murid.'],
                            ['fa-utensils', 'Kantin Smart RFID POS', 'Cashless', 'Transaksi non-tunai kartu RFID siswa & batas jajan harian.'],
                            ['fa-scale-balanced', 'Laporan Kas & Audit', 'Konsolidasi', 'Rekap arus kas 4 unit, kontrol tunggakan & audit yayasan.'],
                            ['fa-bell', 'Notifikasi Tagihan WA', 'Otomatis WA', 'Pengiriman pesan tagihan & konfirmasi bayar ke nomor orang tua.'],
                            ['fa-building-columns', 'Integrasi VA & QRIS', 'Bank Syariah', 'Kemudahan pembayaran melalui Virtual Account & QRIS terverifikasi.'],
                        ]],
                        'persuratan' => ['label' => 'Persuratan & TTE', 'sub' => 'Agenda, QR SHA-256, Disposisi', 'icon' => 'fa-envelope-open-text', 'items' => [
                            ['fa-inbox', 'Persuratan & Agenda', 'E-Office', 'Buku agenda surat masuk/keluar, format KOP unit & nomor otomatis.'],
                            ['fa-qrcode', 'TTE Digital & QR Verifikasi', 'SHA-256', 'Tanda tangan elektronik pimpinan ber-QR Code & validasi publik.'],
                            ['fa-diagram-project', 'Disposisi Instruksi', 'Berjenjang', 'Alur instruksi pimpinan yayasan & kepala sekolah ke staf.'],
                            ['fa-shield-halved', 'Isolasi Data Per-Unit', 'Multi-Tenant', 'Pemisahan data 4 unit aman oleh administrator masing-masing unit.'],
                        ]],
                        'karakter' => ['label' => 'Karakter & Keislaman', 'sub' => 'BPI, Tahfidz Tracker, BK', 'icon' => 'fa-mosque', 'items' => [
                            ['fa-people-group', 'Bina Pribadi Islami (BPI)', 'Halaqah', 'Kelompok mentoring halaqah, materi adab & pembinaan musyrif.'],
                            ['fa-book-quran', 'Mutabaah & Tahfidz Tracker', 'Mutqin', 'Pantau setoran hafalan ziyadah/murajaah & ibadah harian.'],
                            ['fa-user-shield', 'Bimbingan Konseling', 'Holistik', 'Konseling siswa, catatan pembinaan adab & rekam prestasi.'],
                            ['fa-award', 'Kartu Prestasi & Ekskul', 'Potensi', 'Pemetaan bakat siswa serta pencatatan juara lomba & penghargaan.'],
                        ]],
                        'manajemen' => ['label' => 'Fasilitas & SDM', 'sub' => 'E-Library, Sarpras, HRIS, CMS', 'icon' => 'fa-building', 'items' => [
                            ['fa-book', 'E-Library & Sirkulasi', 'Barcode', 'Katalog buku online, peminjaman & pengembalian via scanner.'],
                            ['fa-boxes-stacked', 'Sarpras & Inventaris QR', 'Terdata', 'Inventaris aset ruangan, kode QR aset & jadwal pemeliharaan.'],
                            ['fa-id-card-clip', 'HRIS & Payroll Pegawai', 'E-Slip Gaji', 'Database GTK terpadu, rekap absen & cetak slip gaji digital.'],
                            ['fa-globe', 'CMS Portal & Unit', 'Publikasi', 'Pengelolaan berita, artikel, video & profil unit sekolah.'],
                        ]],
                        'ai_assistant' => ['label' => 'Asisten AI & Layanan', 'sub' => 'Chatbot 24/7 & Database RAG', 'icon' => 'fa-headset', 'items' => [
                            ['fa-comments', 'Asisten Informasi 24 Jam', 'Interaktif', 'Menjawab pertanyaan orang tua terkait SPMB, unit & layanan sekolah.'],
                            ['fa-file-pdf', 'Basis Pengetahuan PDF', 'Terstruktur', 'Merujuk pada pedoman SPMB, kurikulum & profil resmi sekolah.'],
                            ['fa-database', 'Sinkronisasi SmartEdu', 'Realtime', 'Tersambung dengan informasi unit aktif & alur layanan publik.'],
                        ]],
                    ];
                @endphp

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                    <div class="lg:col-span-4 space-y-2">
                        @foreach($smartEduTabs as $tKey => $tab)
                        <button type="button" @click="activeModuleTab = '{{ $tKey }}'"
                                :class="activeModuleTab === '{{ $tKey }}' ? 'bg-emerald-700 text-white border-emerald-700 shadow-md' : 'surface-muted bg-slate-50 text-slate-800 dark:text-slate-200 border-slate-200/80 hover:border-emerald-500'"
                                class="w-full text-left p-3 rounded-2xl border transition flex items-center justify-between gap-3 cursor-pointer">
                            <div class="flex items-center gap-3 min-w-0">
                                <div :class="activeModuleTab === '{{ $tKey }}' ? 'bg-white/20 text-white' : 'bg-emerald-100 dark:bg-slate-800 text-emerald-700 dark:text-amber-300'"
                                     class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0">
                                    <i class="fa-solid {{ $tab['icon'] }} text-sm"></i>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-xs font-extrabold truncate">{{ $tab['label'] }}</div>
                                    <div :class="activeModuleTab === '{{ $tKey }}' ? 'text-emerald-100' : 'text-slate-500 dark:text-slate-400'" class="text-[10px] truncate">{{ $tab['sub'] }}</div>
                                </div>
                            </div>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-black/10 shrink-0">{{ count($tab['items']) }}</span>
                        </button>
                        @endforeach
                    </div>

                    <div class="lg:col-span-8">
                        @foreach($smartEduTabs as $tKey => $tab)
                        <div x-show="activeModuleTab === '{{ $tKey }}'" x-transition.opacity class="grid grid-cols-1 sm:grid-cols-2 gap-3.5" @if($tKey !== 'akademik') x-cloak @endif>
                            @foreach($tab['items'] as [$ic, $mTitle, $mBadge, $mDesc])
                            <div class="surface-muted bg-slate-50 rounded-2xl p-4 border border-slate-200/80 flex items-start gap-3">
                                <div class="w-10 h-10 rounded-xl bg-emerald-700 text-white flex items-center justify-center shrink-0">
                                    <i class="fa-solid {{ $ic }} text-sm"></i>
                                </div>
                                <div class="space-y-1 min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <h4 class="text-xs font-extrabold text-slate-900 dark:text-white truncate">{{ $mTitle }}</h4>
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-100 dark:bg-slate-800 text-emerald-800 dark:text-amber-300 text-[9px] font-bold uppercase shrink-0">{{ $mBadge }}</span>
                                    </div>
                                    <p class="text-[11px] text-slate-600 dark:text-slate-300 leading-relaxed line-clamp-2">{{ $mDesc }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endforeach

                        @if(true)
                        <div class="mt-4 pt-4 border-t border-slate-200 dark:border-slate-800 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500 dark:text-slate-400">
                            <span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-circle-check text-emerald-600"></i> Terintegrasi untuk 4 Unit Sekolah dalam satu sistem</span>
                            <button type="button" @click="window.dispatchEvent(new CustomEvent('open-robbani-ai'))" class="text-emerald-700 dark:text-amber-300 font-bold hover:underline inline-flex items-center gap-1 cursor-pointer">
                                <i class="fa-solid fa-comments"></i>
                                <span>Tanya Informasi via Layanan Virtual</span>
                            </button>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        {{-- ========================================================
             SESI 8: GALERI VIDEO DOKUMENTASI (Exact Unit Dark Section Band)
             ======================================================== --}}
        <section id="video-profil" class="py-12 sm:py-16 bg-slate-950 text-white">
            <div class="max-w-6xl mx-auto px-5 sm:px-8 lg:px-12 space-y-8">
                <div class="text-center space-y-2">
                    <span class="text-xs font-black uppercase tracking-wider text-amber-400 block">Dokumentasi Multimedia</span>
                    <h2 class="text-xl sm:text-3xl font-extrabold text-white tracking-tight">Galeri Video Resmi SIT Robbani</h2>
                    <div class="w-16 h-1 bg-red-600 rounded-full mx-auto"></div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach(array_slice($videoList, 0, 6) as $vid)
                    <div @click="activeVideoUrl = 'https://www.youtube.com/embed/{{ $vid['youtube_id'] }}?autoplay=1'; activeVideoTitle = '{{ addslashes($vid['title']) }}'"
                         class="bg-slate-900 rounded-2xl overflow-hidden border border-slate-800 shadow-xl group cursor-pointer flex flex-col justify-between reveal-fade-up">
                        <div class="relative h-44 sm:h-48 bg-slate-800 flex items-center justify-center overflow-hidden">
                            <img src="{{ $vid['thumbnail'] }}" alt="{{ $vid['title'] }}" width="400" height="225" loading="lazy" class="w-full h-full object-cover opacity-85 group-hover:scale-105 transition duration-500">
                            <div class="absolute inset-0 bg-black/25 group-hover:bg-black/10 transition"></div>
                            <button type="button" class="absolute w-12 h-12 rounded-full bg-red-600 text-white flex items-center justify-center text-lg shadow-lg group-hover:scale-110 transition cursor-pointer" aria-label="Putar Video">
                                <i class="fa-solid fa-play"></i>
                            </button>
                            <span class="absolute top-3 left-3 bg-emerald-700 text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase">{{ $vid['category'] }}</span>
                            <span class="absolute bottom-3 right-3 bg-black/75 text-white text-[10px] font-bold px-2 py-0.5 rounded">{{ $vid['duration'] }}</span>
                        </div>
                        <div class="p-4 space-y-1">
                            <h3 class="text-xs sm:text-sm font-bold text-white line-clamp-2 leading-snug">{{ $vid['title'] }}</h3>
                            <p class="text-[11px] text-slate-400 line-clamp-1">{{ $vid['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="text-center">
                    <a href="https://www.youtube.com/@sitrobbanioganilir8496" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-7 py-2.5 rounded-full font-bold text-xs bg-red-600 hover:bg-red-700 text-white shadow-lg transition">
                        <i class="fa-brands fa-youtube text-base"></i>
                        <span>Kunjungi Saluran YouTube Resmi</span>
                    </a>
                </div>
            </div>
        </section>

        {{-- ========================================================
             SESI 9: PENGUMUMAN RESMI & AGENDA AKADEMIK (Unit SESI 9 Style)
             ======================================================== --}}
        <section id="agenda-pengumuman" class="py-10 sm:py-14 max-w-6xl mx-auto px-5 sm:px-8 lg:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-8 items-stretch">

                <!-- Pengumuman -->
                <div class="surface-card bg-white rounded-3xl p-6 sm:p-8 shadow-xl border border-slate-200/80 flex flex-col justify-between space-y-5 reveal-fade-up">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-800">
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white flex items-center gap-2">
                                <i class="fa-solid fa-bullhorn text-emerald-700 dark:text-amber-400"></i>
                                <span>Pengumuman Resmi</span>
                            </h3>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 dark:text-amber-300 bg-emerald-50 dark:bg-slate-800 px-2.5 py-1 rounded-full">
                                Warta Kampus
                            </span>
                        </div>
                        <div class="space-y-3">
                            @foreach(array_slice($announcementList, 0, 3) as $ann)
                            <div @click="activeAnnouncement = {{ Js::from($ann) }}"
                                 class="surface-muted p-4 rounded-2xl bg-slate-50 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200/80 hover:border-amber-400 transition cursor-pointer group space-y-1.5">
                                <div class="flex items-center justify-between text-[10px] font-bold text-emerald-700 dark:text-amber-300 uppercase">
                                    <span>{{ $ann['category'] }}</span>
                                    <span class="text-slate-400 font-normal">{{ $ann['date'] }}</span>
                                </div>
                                <h4 class="text-xs font-bold text-slate-900 dark:text-white group-hover:text-emerald-700 dark:group-hover:text-amber-300 transition line-clamp-2">
                                    {{ $ann['title'] }}
                                </h4>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400 line-clamp-2">{{ $ann['summary'] }}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="pt-3 border-t border-slate-200 dark:border-slate-800">
                        <a href="{{ route('school.berita') }}" class="w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-2xl text-xs font-bold bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-200 transition">
                            <span>Lihat Semua Pengumuman</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>

                <!-- Agenda -->
                <div class="surface-card bg-white rounded-3xl p-6 sm:p-8 shadow-xl border border-slate-200/80 flex flex-col justify-between space-y-5 reveal-fade-up">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-800">
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white flex items-center gap-2">
                                <i class="fa-solid fa-calendar-days text-emerald-700 dark:text-amber-400"></i>
                                <span>Agenda Kegiatan</span>
                            </h3>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-slate-800 px-2.5 py-1 rounded-full">
                                TA 2026/2027
                            </span>
                        </div>
                        <div class="space-y-3">
                            @foreach(array_slice($agendaList, 0, 5) as $agenda)
                            <div class="surface-muted flex items-center gap-3.5 p-3 rounded-2xl bg-slate-50 border border-slate-200/80 hover:border-amber-400 transition">
                                <div class="w-12 py-1.5 rounded-xl bg-emerald-700 text-white shadow-sm flex flex-col items-center justify-center shrink-0 leading-tight">
                                    <span class="text-xs font-black">{{ $agenda['date_day'] }}</span>
                                    <span class="text-[9px] font-bold uppercase">{{ $agenda['date_month'] }}</span>
                                </div>
                                <div class="space-y-0.5 min-w-0 flex-1">
                                    <h4 class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ $agenda['title'] }}</h4>
                                    <div class="flex flex-wrap gap-3 text-[10px] text-slate-500 dark:text-slate-400">
                                        <span class="inline-flex items-center gap-1"><i class="fa-regular fa-clock"></i> {{ $agenda['time'] }}</span>
                                        <span class="inline-flex items-center gap-1 truncate"><i class="fa-solid fa-location-dot text-amber-500"></i> {{ $agenda['location'] }}</span>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="pt-3 border-t border-slate-200 dark:border-slate-800">
                        <a href="{{ route('school.layanan') }}" class="w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-2xl text-xs font-bold bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-200 transition">
                            <span>Portal Informasi Layanan</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>

            </div>
        </section>

        {{-- ========================================================
             SESI 10: SARANA PRASARANA & GALERI FOTO KAMPUS
             ======================================================== --}}
        <section id="sarana-prasarana" class="py-10 sm:py-14 max-w-6xl mx-auto px-5 sm:px-8 lg:px-12 space-y-8">
            <div class="text-center space-y-2">
                <span class="text-xs font-black uppercase tracking-wider text-emerald-700 dark:text-amber-400 block">Fasilitas Kampus</span>
                <h2 class="text-xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">Sarana &amp; Prasarana Sekolah</h2>
                <div class="w-16 h-1 bg-amber-400 rounded-full mx-auto"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($facilityList as $fac)
                @php
                    $fLow = strtolower($fac['title'] ?? '');
                    $fIcon = match(true) {
                        str_contains($fLow, 'ac') || str_contains($fLow, 'kelas') => 'fa-snowflake',
                        str_contains($fLow, 'masjid') || str_contains($fLow, 'ibadah') => 'fa-mosque',
                        str_contains($fLow, 'perpustakaan') || str_contains($fLow, 'buku') => 'fa-book',
                        str_contains($fLow, 'komputer') || str_contains($fLow, 'lab') => 'fa-computer',
                        str_contains($fLow, 'olahraga') || str_contains($fLow, 'lapangan') || str_contains($fLow, 'playground') => 'fa-futbol',
                        default => 'fa-shield-halved',
                    };
                @endphp
                <div class="surface-card bg-white rounded-3xl p-6 shadow-lg border border-slate-200/80 hover:border-amber-400 hover:-translate-y-1 transition space-y-3 reveal-fade-up">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-700 text-amber-300 flex items-center justify-center text-lg shrink-0">
                            <i class="fa-solid {{ $fIcon }}"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white">{{ $fac['title'] }}</h3>
                            <span class="text-[10px] font-bold text-emerald-700 dark:text-amber-400 uppercase">Fasilitas Unggulan</span>
                        </div>
                    </div>
                    <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">{{ $fac['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </section>

        <!-- Galeri Foto Carousel -->
        <section id="galeri-sekolah" class="py-10 sm:py-14 max-w-6xl mx-auto px-5 sm:px-8 lg:px-12 space-y-8 overflow-hidden"
                 x-data="{
                     currentIndex: 0,
                     items: {{ json_encode($galleryList) }},
                     timer: null,
                     init() { this.timer = setInterval(() => { this.next(); }, 4500); },
                     next() { if (this.items.length > 0) this.currentIndex = (this.currentIndex + 1) % this.items.length; },
                     prev() { if (this.items.length > 0) this.currentIndex = (this.currentIndex - 1 + this.items.length) % this.items.length; },
                     getVisibleItems() {
                         let res = [];
                         let max = Math.min(6, this.items.length);
                         for (let i = 0; i < max; i++) {
                             res.push(this.items[(this.currentIndex + i) % this.items.length]);
                         }
                         return res;
                     }
                 }"
                 @mouseenter="clearInterval(timer)"
                 @mouseleave="timer = setInterval(() => { next(); }, 4500)">
            <div class="flex flex-col sm:flex-row justify-between items-center sm:items-end gap-4 border-b border-slate-200 dark:border-slate-800 pb-4 text-center sm:text-left">
                <div>
                    <span class="text-xs font-black uppercase tracking-wider text-emerald-700 dark:text-amber-400 block">Dokumentasi Foto</span>
                    <h2 class="text-xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">Galeri Kegiatan Kampus</h2>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" @click="prev()" class="w-9 h-9 rounded-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 hover:bg-emerald-700 hover:text-white flex items-center justify-center transition shadow-xs cursor-pointer" aria-label="Foto Sebelumnya">
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                    </button>
                    <button type="button" @click="next()" class="w-9 h-9 rounded-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 hover:bg-emerald-700 hover:text-white flex items-center justify-center transition shadow-xs cursor-pointer" aria-label="Foto Berikutnya">
                        <i class="fa-solid fa-chevron-right text-xs"></i>
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                <template x-for="(item, idx) in getVisibleItems()" :key="idx + '-' + item.title">
                    <div class="surface-card bg-white rounded-2xl overflow-hidden shadow-md border border-slate-200/80 group cursor-pointer hover:border-emerald-500 transition flex flex-col">
                        <div class="relative h-40 sm:h-52 overflow-hidden bg-slate-900">
                            <img :src="item.image" :alt="item.title" width="380" height="240" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" onerror="this.onerror=null; this.src='/images/logo-robbani-official.png';">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-transparent to-transparent"></div>
                            <span class="absolute top-2.5 left-2.5 bg-amber-400 text-slate-950 text-[9px] font-black px-2 py-0.5 rounded uppercase" x-text="item.category"></span>
                            <button type="button" @click="activeLightboxImage = item.image; activeLightboxTitle = item.title" class="absolute bottom-2.5 right-2.5 w-8 h-8 rounded-full bg-black/50 hover:bg-black/80 text-white flex items-center justify-center transition cursor-pointer" aria-label="Perbesar Foto">
                                <i class="fa-solid fa-magnifying-glass-plus text-xs"></i>
                            </button>
                        </div>
                        <div class="p-3.5 space-y-1">
                            <h3 class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white line-clamp-1" x-text="item.title"></h3>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 line-clamp-2" x-text="item.desc"></p>
                        </div>
                    </div>
                </template>
            </div>
        </section>

        {{-- ========================================================
             SESI 11: TESTIMONI & BOTTOM 3 ACTION CARDS (Unit SESI 13 & 14)
             ======================================================== --}}
        <section id="testimonial-wall" class="py-10 sm:py-14 max-w-6xl mx-auto px-5 sm:px-8 lg:px-12 space-y-8">
            <div class="text-center space-y-2">
                <span class="text-xs font-black uppercase tracking-wider text-emerald-700 dark:text-amber-400 block">Kesan &amp; Kepercayaan</span>
                <h2 class="text-xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">Testimoni Wali Murid &amp; Alumni</h2>
                <div class="w-16 h-1 bg-amber-400 rounded-full mx-auto"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach(array_slice($testimonialList, 0, 6) as $testi)
                <div class="surface-card bg-white rounded-3xl p-6 shadow-lg border border-slate-200/80 flex flex-col justify-between space-y-4 reveal-fade-up">
                    <div class="space-y-2.5">
                        <div class="flex items-center justify-between">
                            <i class="fa-solid fa-quote-left text-xl text-emerald-600 dark:text-amber-400"></i>
                            <div class="flex items-center gap-0.5 text-amber-400 text-[10px]">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </div>
                        </div>
                        <p class="text-xs italic text-slate-600 dark:text-slate-300 leading-relaxed">"{{ $testi['text'] }}"</p>
                    </div>
                    <div class="flex items-center gap-3 pt-3 border-t border-slate-200/80 dark:border-slate-800">
                        <img src="{{ str_starts_with($testi['avatar'] ?? '', 'http') ? $testi['avatar'] : asset($testi['avatar'] ?? '/images/avatar-gray-person.svg') }}" alt="{{ $testi['name'] }}" width="40" height="40" loading="lazy" class="w-10 h-10 rounded-full object-cover border border-emerald-600 bg-slate-100" onerror="this.onerror=null; this.src='/images/avatar-gray-person.svg';">
                        <div>
                            <h4 class="text-xs font-bold text-slate-900 dark:text-white leading-tight">{{ $testi['name'] }}</h4>
                            <span class="text-[10px] text-emerald-700 dark:text-amber-400 font-semibold block leading-tight">{{ $testi['title'] }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- 3 Bottom Quick Action Cards (Unit SESI 14 Signature) -->
            <div class="pt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="{{ route('school.spmb') }}" class="surface-card bg-white rounded-2xl p-5 shadow-lg border-t-4 border-emerald-600 hover:shadow-xl transition flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-slate-800 text-emerald-700 dark:text-amber-300 flex items-center justify-center text-xl shrink-0">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-slate-900 dark:text-white">Pendaftaran SPMB Online</h4>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">Buka formulir pendaftaran siswa baru</p>
                    </div>
                </a>

                <a href="https://api.whatsapp.com/send?phone=62811747472" target="_blank" rel="noopener" class="surface-card bg-white rounded-2xl p-5 shadow-lg border-t-4 border-amber-500 hover:shadow-xl transition flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 dark:bg-slate-800 text-amber-600 dark:text-amber-300 flex items-center justify-center text-xl shrink-0">
                        <i class="fa-brands fa-whatsapp"></i>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-slate-900 dark:text-white">Chat WhatsApp Hotline</h4>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">Konsultasi langsung tim sekretariat</p>
                    </div>
                </a>

                <a href="{{ route('school.layanan') }}" class="surface-card bg-white rounded-2xl p-5 shadow-lg border-t-4 border-sky-600 hover:shadow-xl transition flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-sky-50 dark:bg-slate-800 text-sky-600 dark:text-sky-300 flex items-center justify-center text-xl shrink-0">
                        <i class="fa-solid fa-handshake-angle"></i>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-slate-900 dark:text-white">Portal Layanan Terpadu</h4>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">Izin kunjungan, MoU &amp; sarana</p>
                    </div>
                </a>
            </div>
        </section>

    </main>

    @include('school.partials.footer')

    <!-- Modal Detail Pengumuman -->
    <div x-show="activeAnnouncement" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm" @keydown.escape.window="activeAnnouncement = null">
        <div class="surface-card relative w-full max-w-lg bg-white rounded-3xl shadow-2xl border border-slate-200 p-6 sm:p-8 space-y-4" @click.outside="activeAnnouncement = null">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-800">
                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-700 text-white" x-text="activeAnnouncement?.category || 'Pengumuman Resmi'"></span>
                <button type="button" @click="activeAnnouncement = null" class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 flex items-center justify-center cursor-pointer">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="space-y-2">
                <span class="text-xs text-slate-400 flex items-center gap-1.5">
                    <i class="fa-regular fa-calendar"></i>
                    <span x-text="activeAnnouncement?.date || 'Terbaru'"></span>
                </span>
                <h3 class="text-base sm:text-lg font-extrabold text-slate-900 dark:text-white leading-snug" x-text="activeAnnouncement?.title"></h3>
                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed" x-text="activeAnnouncement?.summary"></p>
            </div>
            <div class="pt-3 border-t border-slate-200 dark:border-slate-800 flex items-center justify-end gap-3">
                <button type="button" @click="activeAnnouncement = null" class="px-5 py-2 rounded-full text-xs font-bold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 cursor-pointer">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Modal Video Player -->
    <div x-show="activeVideoUrl" x-cloak class="fixed inset-0 z-50 bg-black/85 backdrop-blur-md flex items-center justify-center p-4" @keydown.escape.window="activeVideoUrl = null">
        <div class="bg-slate-950 border border-slate-800 rounded-2xl overflow-hidden w-full max-w-4xl shadow-2xl" @click.outside="activeVideoUrl = null">
            <div class="flex justify-between items-center px-4 py-3 border-b border-slate-800 text-white">
                <h3 class="text-xs sm:text-sm font-bold truncate pr-4" x-text="activeVideoTitle || 'Video Resmi SIT Robbani'"></h3>
                <button type="button" @click="activeVideoUrl = null" class="w-8 h-8 rounded-full bg-slate-800 hover:bg-slate-700 text-white flex items-center justify-center cursor-pointer">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="relative pt-[56.25%] bg-black">
                <iframe :src="activeVideoUrl" class="absolute inset-0 w-full h-full border-0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
            </div>
        </div>
    </div>

    <!-- Modal Photo Lightbox -->
    <div x-show="activeLightboxImage" x-cloak class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md flex items-center justify-center p-4" @keydown.escape.window="activeLightboxImage = null">
        <div class="relative max-w-4xl max-h-[90vh] flex flex-col items-center" @click.outside="activeLightboxImage = null">
            <button type="button" @click="activeLightboxImage = null" class="mb-3 self-end px-4 py-1.5 rounded-full bg-white/15 hover:bg-white/25 text-white font-bold text-xs cursor-pointer">
                <i class="fa-solid fa-xmark mr-1"></i> Tutup
            </button>
            <img :src="activeLightboxImage" :alt="activeLightboxTitle" class="max-w-full max-h-[75vh] rounded-2xl shadow-2xl object-contain border border-white/15">
            <p class="text-white font-semibold text-xs sm:text-sm text-center mt-3 bg-black/60 px-4 py-2 rounded-xl" x-text="activeLightboxTitle"></p>
        </div>
    </div>

    <!-- Scroll Reveal Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const els = document.querySelectorAll('.reveal-fade-up');
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.05, rootMargin: '0px 0px -20px 0px' });
                els.forEach(el => observer.observe(el));
            } else {
                els.forEach(el => el.classList.add('is-visible'));
            }
        });
    </script>

    @include('components.chat-ai-widget')
</body>
</html>
