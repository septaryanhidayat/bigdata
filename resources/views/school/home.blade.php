@extends('school.layouts.master')

@section('title', ($settings['school_name'] ?? 'SIT Robbani Ogan Ilir') . ' | Website Resmi SIT Robbani Ogan Ilir')
@section('meta_description', $settings['hero_desc'] ?? 'Official Website Sekolah Islam Terpadu (SIT) Robbani Ogan Ilir (KB/TKIT, SD IT, SMP IT, SMA IT Plus Robbani) - Yayasan Generasi Robbani Sumatera Selatan.')

@push('head_meta')
    <link rel="preload" as="image" href="{{ !empty($settings['hero_bg_image']) ? str_replace(' ', '%20', $settings['hero_bg_image']) : asset('uploads/cms/hero_bg_6a7f4563c3595_1786725731.webp') }}" fetchpriority="high">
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
            'streetAddress' => 'Jl. Sarjana Blok A.25, Timbangan',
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
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush

@section('content')
@php
    $heroBg = !empty($settings['hero_bg_image']) ? str_replace(' ', '%20', $settings['hero_bg_image']) : asset('uploads/cms/hero_bg_6a7f4563c3595_1786725731.webp');
    $cleanHeroBadge = trim(preg_replace('/^[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}\s]+/u', '', strip_tags($settings['hero_badge'] ?? 'SPMB Online 2026/2027 Telah Dibuka')));
    $heroOpacity = max(45, min(92, (float) (!empty($settings['hero_banner_opacity']) ? $settings['hero_banner_opacity'] : 72))) / 100;

    $featuredNews = $newsList[0] ?? null;
    $sideNews = array_slice($newsList ?? [], 1, 4);

    $galleryPhotos = collect($galleryList ?? [])->filter(fn($g) => !empty($g['image'] ?? ($g['url'] ?? '')))->values();
    $galleryRow1 = $galleryPhotos->take(max(4, min(8, (int) ceil($galleryPhotos->count() / 2))))->map(fn($g) => [
        'url' => $g['image'] ?? ($g['url'] ?? ''),
        'title' => $g['title'] ?? 'Dokumentasi SIT Robbani',
        'category' => $g['category'] ?? 'Kegiatan',
    ])->values()->all();
    $galleryRow2 = $galleryPhotos->slice(count($galleryRow1))->take(8)->map(fn($g) => [
        'url' => $g['image'] ?? ($g['url'] ?? ''),
        'title' => $g['title'] ?? 'Dokumentasi SIT Robbani',
        'category' => $g['category'] ?? 'Kegiatan',
    ])->values()->all();
    if (empty($galleryRow2)) {
        $galleryRow2 = $galleryRow1;
    }

    $unitMeta = [
        'tkit' => ['level' => 'PAUD / TK', 'badge' => 'Akreditasi A', 'type' => 'Sentra & Bermain', 'logo' => '/images/logo_tkit.png', 'tag_class' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/80 dark:text-emerald-300'],
        'sdit' => ['level' => 'SD', 'badge' => 'Akreditasi B', 'type' => 'Fullday School', 'logo' => '/images/logo_sdit.png', 'tag_class' => 'bg-amber-100 text-amber-800 dark:bg-amber-950/80 dark:text-amber-300'],
        'smpit' => ['level' => 'SMP', 'badge' => 'Akreditasi B', 'type' => 'Fullday School', 'logo' => '/images/logo_smpit.png', 'tag_class' => 'bg-sky-100 text-sky-800 dark:bg-sky-950/80 dark:text-sky-300'],
        'smait' => ['level' => 'SMA', 'badge' => 'Pengembangan', 'type' => 'Sains & IT', 'logo' => '/images/logo_smait.png', 'tag_class' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-950/80 dark:text-indigo-300'],
    ];

    $chairPhoto = (!empty($settings['principal_photo']) && !str_contains($settings['principal_photo'], 'logo-robbani'))
        ? $settings['principal_photo']
        : '/images/sughesti_wulandari.webp';

    $phoneDigits = preg_replace('/[^0-9]/', '', $settings['contact_phone'] ?? '0811747472');
    $waRaw = preg_replace('/[^0-9]/', '', $settings['contact_whatsapp'] ?? '');
    $waDigits = !empty($waRaw)
        ? (str_starts_with($waRaw, '0') ? ('62' . substr($waRaw, 1)) : $waRaw)
        : (str_starts_with($phoneDigits, '0') ? ('62' . substr($phoneDigits, 1)) : ($phoneDigits ?: '62811747472'));
@endphp

{{-- ========================================================
     SECTION 1: HERO BANNER + REALTIME PRAYER SCHEDULE WIDGET
     (Mirrored from PPRU Hero System with Solid Readable Prayer Panel)
     ======================================================== --}}
<section class="relative bg-gray-950 overflow-hidden bg-cover bg-center bg-no-repeat"
         style="background-image: url('{{ $heroBg }}');">
    <div class="absolute inset-0 bg-gradient-to-t from-gray-950 via-gray-950/70 to-[#053d1c]/70" style="opacity: {{ $heroOpacity }};"></div>
    <div class="absolute inset-0 bg-[radial-gradient(#00843d_1px,transparent_1px)] [background-size:24px_24px] opacity-20 pointer-events-none"></div>

    {{-- Official Watermark: Varian Putih Transparan on Full-Photography Hero Banner + Top Scrim --}}
    <x-robbani-watermark mode="hero-overlay" :scrim="true" size="lg" />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-20 sm:pt-10 sm:pb-24 lg:pt-12 lg:pb-28 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">

            {{-- Left: Hero Headline & Actions (7 cols) --}}
            <div class="lg:col-span-7 text-center lg:text-left text-white space-y-4 sm:space-y-5">
                <div class="inline-flex items-center space-x-2 px-4 py-1.5 rounded-full text-[11px] sm:text-xs font-bold uppercase tracking-wider bg-[#00843d]/95 text-white shadow-lg border border-white/20">
                    <span class="w-2 h-2 rounded-full bg-[#fcd116] animate-pulse shrink-0"></span>
                    <span>{{ $cleanHeroBadge ?: 'SPMB Online 2026/2027 Telah Dibuka' }}</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl xl:text-6xl font-black tracking-tight leading-tight drop-shadow-xl">
                    {!! \App\Services\HtmlSanitizer::cleanRichHtml($settings['hero_title'] ?? 'Sekolah Islam Terpadu Robbani Ogan Ilir') !!}
                </h1>

                <p class="text-xs sm:text-base lg:text-lg text-gray-100 font-normal max-w-2xl mx-auto lg:mx-0 leading-relaxed drop-shadow">
                    {{ $settings['hero_desc'] ?? 'Mencetak Generasi Qur\'ani, Berakhlak Mulia, Cerdas, dan Berprestasi Nasional di Kabupaten Ogan Ilir, Sumatera Selatan.' }}
                </p>

                <div class="pt-2 flex flex-wrap items-center justify-center lg:justify-start gap-3">
                    <a href="{{ route('school.spmb') }}"
                       class="inline-flex items-center justify-center bg-gradient-to-r from-[#f59e0b] to-amber-500 hover:from-amber-500 hover:to-amber-600 text-slate-950 px-6 sm:px-8 py-3 rounded-full font-black text-xs sm:text-sm shadow-xl transition transform hover:scale-105">
                        <i class="fa-solid fa-graduation-cap mr-2 text-xs"></i>
                        <span>Daftar SPMB Online</span>
                        <i class="fa-solid fa-arrow-right ml-2 text-xs"></i>
                    </a>
                    <a href="{{ route('school.profil') }}"
                       class="inline-flex items-center justify-center bg-[#00843d] hover:bg-emerald-800 text-white px-6 sm:px-8 py-3 rounded-full font-bold text-xs sm:text-sm shadow-xl transition border border-white/25 transform hover:scale-105">
                        <i class="fa-solid fa-landmark-dome mr-2 text-xs"></i>
                        <span>Profil Yayasan</span>
                    </a>
                </div>

                <div class="flex flex-wrap justify-center lg:justify-start gap-x-5 gap-y-2 text-xs font-semibold text-emerald-100 pt-2">
                    <span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-circle-check text-[#fcd116]"></i> Jago IT</span>
                    <span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-circle-check text-[#fcd116]"></i> Mandiri</span>
                    <span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-circle-check text-[#fcd116]"></i> Pinter Ngaji</span>
                    <span class="inline-flex items-center gap-1.5"><i class="fa-solid fa-circle-check text-[#fcd116]"></i> Kurikulum JSIT</span>
                </div>
            </div>

            {{-- Right: Solid High-Contrast Realtime Prayer Schedule Card (5 cols) --}}
            <div class="lg:col-span-5" x-data="{
                selectedLoc: 'indralaya_utara',
                liveTimeStr: '--:--:-- WIB',
                liveDateStr: '',
                hijriDateStr: '',
                nextPrayerKey: 'ashar',
                nextPrayerName: 'Ashar',
                nextPrayerTime: '15:28',
                prevPrayerName: 'Dzuhur',
                countdownStr: '--:--:--',
                progressPercent: 0,
                isAdzanNow: false,
                locations: {
                    'indralaya_utara': { name: 'Indralaya Utara (Pusat)', qibla: '295.2° NW', tz: 'WIB', subuh: '04:47', dzuhur: '12:08', ashar: '15:28', maghrib: '18:10', isya: '19:21' },
                    'indralaya': { name: 'Kec. Indralaya', qibla: '295.2° NW', tz: 'WIB', subuh: '04:47', dzuhur: '12:08', ashar: '15:28', maghrib: '18:10', isya: '19:21' },
                    'indralaya_selatan': { name: 'Indralaya Selatan', qibla: '295.2° NW', tz: 'WIB', subuh: '04:47', dzuhur: '12:08', ashar: '15:28', maghrib: '18:10', isya: '19:21' },
                    'pemulutan': { name: 'Kec. Pemulutan', qibla: '295.1° NW', tz: 'WIB', subuh: '04:46', dzuhur: '12:07', ashar: '15:27', maghrib: '18:09', isya: '19:20' },
                    'tanjung_batu': { name: 'Kec. Tanjung Batu', qibla: '295.3° NW', tz: 'WIB', subuh: '04:47', dzuhur: '12:08', ashar: '15:28', maghrib: '18:10', isya: '19:21' },
                    'tanjung_raja': { name: 'Kec. Tanjung Raja', qibla: '295.2° NW', tz: 'WIB', subuh: '04:47', dzuhur: '12:08', ashar: '15:28', maghrib: '18:10', isya: '19:21' },
                    'palembang': { name: 'Kota Palembang', qibla: '295.0° NW', tz: 'WIB', subuh: '04:46', dzuhur: '12:07', ashar: '15:27', maghrib: '18:09', isya: '19:20' },
                    'prabumulih': { name: 'Kota Prabumulih', qibla: '295.4° NW', tz: 'WIB', subuh: '04:49', dzuhur: '12:10', ashar: '15:30', maghrib: '18:12', isya: '19:23' }
                },
                toSec(hhmm) {
                    const p = hhmm.split(':');
                    return (parseInt(p[0], 10) * 3600) + (parseInt(p[1], 10) * 60);
                },
                fmtDur(sec) {
                    const s = Math.max(0, Math.floor(sec));
                    const h = String(Math.floor(s / 3600)).padStart(2, '0');
                    const m = String(Math.floor((s % 3600) / 60)).padStart(2, '0');
                    const r = String(s % 60).padStart(2, '0');
                    return h + ':' + m + ':' + r;
                },
                updateClock() {
                    const now = new Date();
                    const loc = this.locations[this.selectedLoc] || this.locations['indralaya_utara'];
                    const hh = String(now.getHours()).padStart(2, '0');
                    const mm = String(now.getMinutes()).padStart(2, '0');
                    const ss = String(now.getSeconds()).padStart(2, '0');
                    this.liveTimeStr = hh + ':' + mm + ':' + ss + ' ' + loc.tz;
                    try {
                        this.liveDateStr = new Intl.DateTimeFormat('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }).format(now);
                    } catch(e) {
                        this.liveDateStr = now.toLocaleDateString('id-ID');
                    }
                    try {
                        this.hijriDateStr = new Intl.DateTimeFormat('id-ID-u-ca-islamic', { day: 'numeric', month: 'long', year: 'numeric' }).format(now) + ' H';
                    } catch(e) {
                        this.hijriDateStr = '';
                    }

                    const cur = now.getHours() * 3600 + now.getMinutes() * 60 + now.getSeconds();
                    const order = [
                        { key: 'subuh', name: 'Subuh', time: loc.subuh },
                        { key: 'dzuhur', name: 'Dzuhur', time: loc.dzuhur },
                        { key: 'ashar', name: 'Ashar', time: loc.ashar },
                        { key: 'maghrib', name: 'Maghrib', time: loc.maghrib },
                        { key: 'isya', name: 'Isya', time: loc.isya }
                    ];

                    this.isAdzanNow = order.some(o => Math.abs(cur - this.toSec(o.time)) <= 45);
                    let nextIdx = order.findIndex(o => this.toSec(o.time) >cur);
                    let prevSec, nextSec;
                    if (nextIdx === -1) {
                        this.nextPrayerKey = order[0].key;
                        this.nextPrayerName = order[0].name;
                        this.nextPrayerTime = order[0].time;
                        this.prevPrayerName = order[4].name;
                        prevSec = this.toSec(order[4].time);
                        nextSec = this.toSec(order[0].time) + 86400;
                    } else {
                        const prevIdx = (nextIdx - 1 + order.length) % order.length;
                        this.nextPrayerKey = order[nextIdx].key;
                        this.nextPrayerName = order[nextIdx].name;
                        this.nextPrayerTime = order[nextIdx].time;
                        this.prevPrayerName = order[prevIdx].name;
                        prevSec = this.toSec(order[prevIdx].time) - (nextIdx === 0 ? 86400 : 0);
                        nextSec = this.toSec(order[nextIdx].time);
                    }
                    const rem = nextSec - cur;
                    this.countdownStr = this.fmtDur(rem);
                    const totalSpan = Math.max(1, nextSec - prevSec);
                    this.progressPercent = Math.min(100, Math.max(0, Math.round(((cur - prevSec) / totalSpan) * 100)));
                }
            }" x-init="updateClock(); setInterval(() => updateClock(), 1000);">
                <div class="bg-[#0f172a] border border-slate-700/90 rounded-3xl p-5 sm:p-6 shadow-2xl text-white space-y-4">
                    {{-- Header Lokasi & Kiblat --}}
                    <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-700/80">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-emerald-400">
                                <i class="fa-solid fa-location-dot"></i>
                                <span>Jadwal Sholat Realtime</span>
                            </div>
                            <select x-model="selectedLoc" @change="updateClock()" aria-label="Pilih lokasi jadwal sholat"
                                    class="mt-1 w-full bg-slate-800 border border-slate-600 text-white text-xs font-bold rounded-xl px-2.5 py-1.5 focus:outline-none focus:ring-2 focus:ring-[#f59e0b]">
                                <template x-for="(val, key) in locations" :key="key">
                                    <option :value="key" x-text="val.name"></option>
                                </template>
                            </select>
                        </div>
                        <div class="shrink-0 text-right bg-emerald-950 border border-emerald-700/70 px-3 py-2 rounded-xl">
                            <span class="block text-[9px] uppercase font-bold text-emerald-300 tracking-wider">Kiblat</span>
                            <span class="block text-xs font-black text-[#fcd116]" x-text="locations[selectedLoc].qibla">295.2° NW</span>
                        </div>
                    </div>

                    {{-- Live Time & Date --}}
                    <div class="bg-slate-800/95 border border-slate-700 rounded-2xl p-3.5 flex items-center justify-between gap-3">
                        <div>
                            <span class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-300">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                Waktu Sekarang
                            </span>
                            <div class="text-lg sm:text-xl font-black font-mono text-[#fcd116] tracking-wide mt-0.5" x-text="liveTimeStr">--:--:-- WIB</div>
                        </div>
                        <div class="text-right">
                            <div class="text-[11px] font-semibold text-slate-200" x-text="liveDateStr"></div>
                            <span x-show="hijriDateStr" class="inline-block mt-1 px-2 py-0.5 rounded-full bg-[#00843d] text-white text-[10px] font-bold" x-text="hijriDateStr"></span>
                        </div>
                    </div>

                    {{-- Next Prayer Countdown + Progress Bar --}}
                    <div class="bg-slate-800/90 border border-slate-700 rounded-2xl p-3.5 space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-300 block">
                                    <i class="fa-regular fa-clock text-[#fcd116] mr-1"></i>
                                    <span x-text="isAdzanNow ? 'Waktunya Sholat:' : 'Sholat Berikutnya:'"></span>
                                </span>
                                <div class="text-base sm:text-lg font-black text-white leading-tight mt-0.5">
                                    <span class="text-[#fcd116]" x-text="nextPrayerName">Ashar</span>
                                    <span class="ml-1.5 font-mono text-sm text-emerald-300" x-text="nextPrayerTime + ' WIB'">15:28 WIB</span>
                                </div>
                            </div>
                            <div class="bg-amber-500/20 border border-amber-400/50 text-[#fcd116] px-3 py-1.5 rounded-xl font-mono text-xs font-black shrink-0">
                                -<span x-text="countdownStr">00:00:00</span>
                            </div>
                        </div>
                        <div class="space-y-1">
                            <div class="w-full h-2 bg-slate-900 rounded-full overflow-hidden border border-slate-700">
                                <div class="h-full bg-gradient-to-r from-[#00843d] via-emerald-400 to-[#fcd116] rounded-full transition-all duration-700"
                                     :style="'width: ' + progressPercent + '%'"></div>
                            </div>
                            <div class="flex justify-between text-[9px] font-bold uppercase tracking-wider text-slate-400">
                                <span x-text="'Dari ' + prevPrayerName"></span>
                                <span class="text-emerald-300" x-text="progressPercent + '% terlewati'"></span>
                                <span x-text="'Menuju ' + nextPrayerName"></span>
                            </div>
                        </div>
                    </div>

                    {{-- 5 Prayer Times Grid --}}
                    <div class="grid grid-cols-5 gap-1.5 sm:gap-2 text-center">
                        @foreach([
                            ['key' => 'subuh', 'label' => 'Subuh', 'icon' => 'fa-cloud-sun'],
                            ['key' => 'dzuhur', 'label' => 'Dzuhur', 'icon' => 'fa-sun'],
                            ['key' => 'ashar', 'label' => 'Ashar', 'icon' => 'fa-sun'],
                            ['key' => 'maghrib', 'label' => 'Maghrib', 'icon' => 'fa-cloud-moon'],
                            ['key' => 'isya', 'label' => 'Isya', 'icon' => 'fa-moon'],
                        ] as $pr)
                            <div class="rounded-xl p-2 border transition-all"
                                 :class="nextPrayerKey === '{{ $pr['key'] }}'
                                     ? 'bg-[#f59e0b] border-amber-300 text-slate-950 shadow-lg scale-[1.03]'
                                     : 'bg-slate-800 border-slate-700 text-white'">
                                <i class="fa-solid {{ $pr['icon'] }} text-[10px] mb-1 block"
                                   :class="nextPrayerKey === '{{ $pr['key'] }}' ? 'text-slate-950' : 'text-emerald-400'"></i>
                                <span class="block text-[9px] font-bold uppercase tracking-wider">{{ $pr['label'] }}</span>
                                <span class="block text-[11px] sm:text-xs font-black font-mono mt-0.5" x-text="locations[selectedLoc].{{ $pr['key'] }}"></span>
                                <span x-show="nextPrayerKey === '{{ $pr['key'] }}'" class="mt-0.5 inline-block text-[8px] font-black uppercase px-1.5 py-0.5 rounded bg-slate-950 text-[#fcd116]">NEXT</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ========================================================
     SECTION 2: FLOATING QUICK MENU (Dynamic CRUD via Admin CMS)
     ======================================================== --}}
<div class="max-w-6xl mx-auto px-3 sm:px-6 relative z-30 -mt-8 sm:-mt-10 mb-8 sm:mb-12 reveal-fade-up">
    <div class="bg-white dark:bg-[#111a2e] rounded-3xl shadow-2xl border border-gray-100 dark:border-slate-800 p-3.5 sm:p-6 md:p-7">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 mb-4 sm:mb-5 border-b border-gray-100 dark:border-slate-800">
            <div class="text-center sm:text-left">
                <h2 class="text-base sm:text-lg font-black text-gray-900 dark:text-white tracking-tight flex items-center justify-center sm:justify-start gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#00843d] inline-block animate-pulse"></span>
                    <span>{{ $settings['quick_menu_title'] ?? 'Menu Utama & Akses Cepat SIT Robbani' }}</span>
                </h2>
                <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5">{{ $settings['quick_menu_subtitle'] ?? 'Navigasi langsung ke halaman khusus informasi, pendaftaran, galeri, dan layanan sekolah' }}</p>
            </div>
            <div class="flex items-center justify-center sm:justify-end">
                <a href="{{ $settings['quick_menu_cta_url'] ?? route('school.layanan') }}"
                   class="bg-gradient-to-r from-[#00843d] to-emerald-700 hover:from-emerald-700 hover:to-emerald-800 text-white text-xs font-black px-4 py-2.5 rounded-full transition shadow inline-flex items-center space-x-1.5">
                    <i class="fa-solid fa-handshake-angle text-[11px]"></i>
                    <span>{{ $settings['quick_menu_cta_text'] ?? 'Portal Layanan Terpadu' }}</span>
                </a>
            </div>
        </div>

        @php
            $qmItems = !empty($quickMenus) && is_array($quickMenus) ? $quickMenus : (new \App\Http\Controllers\SchoolWebsiteController())->getQuickMenus();
            $qmColorMap = [
                'amber' => 'bg-amber-50 dark:bg-amber-950/60 border-amber-200 dark:border-amber-800 text-amber-600 dark:text-amber-400',
                'blue' => 'bg-sky-50 dark:bg-sky-950/60 border-sky-200 dark:border-sky-800 text-sky-600 dark:text-sky-400',
                'teal' => 'bg-teal-50 dark:bg-teal-950/60 border-teal-200 dark:border-teal-800 text-teal-600 dark:text-teal-400',
                'purple' => 'bg-purple-50 dark:bg-purple-950/60 border-purple-200 dark:border-purple-800 text-purple-600 dark:text-purple-400',
                'rose' => 'bg-rose-50 dark:bg-rose-950/60 border-rose-200 dark:border-rose-800 text-rose-600 dark:text-rose-400',
                'emerald' => 'bg-emerald-50 dark:bg-slate-800 border-emerald-200 dark:border-slate-700 text-[#00843d] dark:text-emerald-400',
            ];
        @endphp

        <div class="grid grid-cols-4 lg:grid-cols-8 gap-1.5 sm:gap-3 text-center">
            @foreach($qmItems as $qm)
                @php
                    $qmBadgeCls = $qmColorMap[$qm['color'] ?? 'emerald'] ?? $qmColorMap['emerald'];
                @endphp
                <a href="{{ $qm['url'] ?? '/' }}"
                   class="group w-full flex flex-col items-center justify-start sm:justify-between text-center px-1 py-2 sm:py-3.5 sm:px-2 rounded-2xl border border-slate-100 sm:border-slate-200/90 dark:border-slate-800 sm:dark:border-slate-700 hover:border-[#00843d] bg-slate-50/50 sm:bg-white dark:bg-slate-900 hover:bg-gradient-to-b hover:from-[#00632e] hover:to-emerald-950 shadow-2xs sm:shadow-xs hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 sm:min-h-[108px]">
                    <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl border {{ $qmBadgeCls }} group-hover:bg-[#00843d] group-hover:text-white group-hover:border-emerald-400 flex items-center justify-center mx-auto mb-1.5 shadow-xs group-hover:scale-110 transition-all shrink-0">
                        <i class="{{ $qm['icon'] ?? 'fa-solid fa-compass' }} text-base sm:text-lg"></i>
                    </div>
                    <div class="w-full min-w-0">
                        <span class="text-[10px] sm:text-xs font-bold sm:font-extrabold tracking-tight text-slate-800 dark:text-slate-100 group-hover:text-white leading-tight line-clamp-2 break-words block w-full transition-colors">
                            {{ $qm['title'] ?? ($qm['name'] ?? 'Menu') }}
                        </span>
                        @if(!empty($qm['subtitle']))
                        <span class="text-[9px] text-slate-400 group-hover:text-emerald-200 leading-tight hidden sm:block truncate mt-0.5">
                            {{ $qm['subtitle'] }}
                        </span>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</div>

{{-- ========================================================
     SECTION 3: TRISULA KEUNGGULAN SIT ROBBANI (Dynamic via CMS)
     ======================================================== --}}
<section class="w-full bg-white dark:bg-[#0b1120] py-14 sm:py-20 border-b border-slate-200/80 dark:border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10 sm:space-y-12">
        <div class="text-center max-w-2xl mx-auto space-y-2 reveal-fade-up">
            <span class="text-xs font-bold uppercase tracking-widest text-[#00843d] dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 px-3.5 py-1 rounded-full inline-block">
                3 Pilar Utama Karakter
            </span>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-black text-gray-900 dark:text-white tracking-tight">
                Keunggulan Pendidikan SIT Robbani
            </h2>
            <p class="text-xs sm:text-sm text-gray-600 dark:text-slate-400">
                Kurikulum terpadu berbasis JSIT &amp; Kurikulum Merdeka untuk membentuk generasi Qur'ani yang berprestasi di era digital.
            </p>
        </div>

        @php
            $pillarsToRender = (!empty($homePillars) && is_array($homePillars))
                ? $homePillars
                : (new \App\Http\Controllers\SchoolWebsiteController())->getHomePillars();
            $pillarThemes = [
                ['hover' => 'hover:border-sky-500', 'icon_bg' => 'bg-gradient-to-br from-sky-500 to-blue-600 text-white', 'text' => 'text-sky-700 dark:text-sky-400', 'footer' => 'Ekosistem Digital Terpadu'],
                ['hover' => 'hover:border-[#00843d]', 'icon_bg' => 'bg-gradient-to-br from-[#00843d] to-emerald-600 text-white', 'text' => 'text-[#00843d] dark:text-emerald-400', 'footer' => 'BPI & Pembiasaan Harian'],
                ['hover' => 'hover:border-amber-400', 'icon_bg' => 'bg-gradient-to-br from-amber-400 to-amber-600 text-slate-950', 'text' => 'text-amber-700 dark:text-amber-400', 'footer' => 'Hafalan Mutqin & Tartil'],
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
            @foreach($pillarsToRender as $pIdx => $pl)
                @php
                    $pt = $pillarThemes[$pIdx % count($pillarThemes)];
                @endphp
                <div class="bg-slate-50 dark:bg-[#111a2e] rounded-3xl p-7 sm:p-8 border border-slate-200/90 dark:border-slate-800 {{ $pt['hover'] }} transition-all duration-300 transform hover:-translate-y-1.5 flex flex-col justify-between group shadow-xs hover:shadow-xl text-center sm:text-left reveal-fade-up delay-{{ ($pIdx % 3) + 1 }}">
                    <div class="space-y-4">
                        <div class="w-14 h-14 rounded-2xl {{ $pt['icon_bg'] }} flex items-center justify-center text-2xl shadow-lg mx-auto sm:mx-0 group-hover:scale-110 transition">
                            <i class="{{ $pl['icon'] ?? 'fa-solid fa-star' }}"></i>
                        </div>
                        <div>
                            <span class="text-[10px] font-black uppercase tracking-wider {{ $pt['text'] }} block">{{ $pl['badge'] ?? 'Pilar Utama' }}</span>
                            <h3 class="text-xl font-black text-gray-900 dark:text-white mt-1">{{ $pl['title'] ?? '' }}</h3>
                        </div>
                        <p class="text-xs sm:text-sm text-gray-600 dark:text-slate-300 leading-relaxed">
                            {{ $pl['desc'] ?? '' }}
                        </p>
                    </div>
                    <div class="pt-5 mt-6 border-t border-slate-200/80 dark:border-slate-700 flex items-center justify-center sm:justify-between gap-2 text-xs font-bold {{ $pt['text'] }}">
                        <span>{{ $pl['footer'] ?? $pt['footer'] }}</span>
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ========================================================
     SECTION 4: SAMBUTAN KETUA YAYASAN (Mirrored from PPRU)
     ======================================================== --}}
<section class="py-14 sm:py-20 bg-white dark:bg-[#0b1120] overflow-hidden">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">

            {{-- Foto Ketua Yayasan --}}
            <div class="lg:col-span-5 reveal-fade-up delay-1">
                <div class="max-w-sm sm:max-w-md mx-auto relative">
                    <div class="absolute -top-4 -left-4 w-20 h-20 border-t-4 border-l-4 border-[#f59e0b] rounded-tl-3xl z-0"></div>
                    <div class="absolute -bottom-4 -right-4 w-20 h-20 border-b-4 border-r-4 border-[#00843d] rounded-br-3xl z-0"></div>
                    <div class="relative z-10 rounded-3xl overflow-hidden shadow-2xl border-4 border-white dark:border-slate-800 bg-gradient-to-b from-emerald-50 to-emerald-100 aspect-[4/5]">
                        <img src="{{ asset($chairPhoto) }}"
                             alt="{{ $settings['principal_name'] ?? 'Sughesti Wulandari, S.Pd' }}"
                             class="w-full h-full object-cover object-top transform hover:scale-105 transition duration-500"
                             onerror="this.onerror=null;this.src='/images/sughesti_wulandari.webp'">
                        <div class="absolute inset-0 bg-gradient-to-t from-gray-950/85 via-transparent to-transparent flex items-end p-5">
                            <div class="text-white">
                                <span class="inline-block px-2.5 py-0.5 bg-[#f59e0b] text-slate-950 rounded-full text-[10px] font-black uppercase tracking-wider mb-1">
                                    Pimpinan Yayasan
                                </span>
                                <p class="font-extrabold text-base sm:text-lg leading-tight">
                                    {{ $settings['principal_name'] ?? 'Sughesti Wulandari, S.Pd' }}
                                </p>
                                <p class="text-xs text-emerald-200 mt-0.5">
                                    {{ $settings['principal_title'] ?? 'Ketua Yayasan Generasi Robbani Sumatera Selatan' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Isi Sambutan --}}
            <div class="lg:col-span-7 space-y-4 reveal-fade-up delay-2 text-center lg:text-left">
                <div class="inline-flex items-center space-x-2 text-xs font-bold uppercase tracking-wider text-[#00843d] dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/60 px-3 py-1 rounded-full">
                    <i class="fa-solid fa-quote-left text-xs"></i>
                    <span>Kata Sambutan Ketua Yayasan</span>
                </div>

                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-gray-900 dark:text-white tracking-tight leading-tight">
                    Membangun Generasi Qur'ani, Cerdas, dan Berakhlak Mulia
                </h2>

                <p class="font-arabic text-lg sm:text-xl text-[#00843d] dark:text-emerald-400 leading-relaxed text-center lg:text-left" dir="rtl">
                    بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ • السَّلاَمُ عَلَيْكُمْ وَرَحْمَةُ اللهِ وَبَرَكَاتُهُ
                </p>

                <p class="text-xs sm:text-sm text-gray-700 dark:text-slate-300 leading-relaxed">
                    {{ $settings['principal_greeting'] ?? 'Assalamu\'alaikum Warahmatullahi Wabarakatuh. Selamat datang di portal resmi Yayasan Generasi Robbani Sumatera Selatan. Kami berkomitmen mendidik ananda menjadi pribadi beriman, bertakwa, berakhlak karimah, hafidz Al-Qur\'an, serta menguasai ilmu pengetahuan dan teknologi.' }}
                </p>

                <div class="w-20 h-1 bg-[#00843d] mx-auto lg:mx-0 my-3 rounded-full"></div>

                <div class="flex flex-wrap items-center justify-center lg:justify-start gap-3 pt-2">
                    <a href="{{ route('school.sambutan') }}" class="bg-[#00843d] hover:bg-emerald-800 text-white px-6 py-2.5 rounded-full font-bold text-xs sm:text-sm shadow-md transition inline-flex items-center space-x-2">
                        <i class="fa-solid fa-book-open text-xs"></i>
                        <span>Sambutan Lengkap</span>
                    </a>
                    <a href="{{ route('school.visi-misi') }}" class="bg-gray-900 dark:bg-slate-800 hover:bg-black text-white px-6 py-2.5 rounded-full font-bold text-xs sm:text-sm shadow-md transition inline-flex items-center space-x-2">
                        <span>Visi, Misi &amp; 5 Pilar</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                    <a href="{{ route('school.profil') }}" class="text-[#00843d] dark:text-emerald-400 hover:underline font-bold text-xs sm:text-sm px-3 py-2 inline-flex items-center space-x-1.5">
                        <span>Profil Yayasan</span>
                        <i class="fa-solid fa-circle-chevron-right text-xs"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ========================================================
     SECTION 5: 4 UNIT PENDIDIKAN SIT ROBBANI + FOTO KEPALA SEKOLAH
     (Connected Live to unit_profile_{code} & Schools DB)
     ======================================================== --}}
<section class="py-16 sm:py-20 bg-slate-50 dark:bg-[#0d1527] border-y border-gray-200/80 dark:border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-col md:flex-row items-center md:items-end justify-between text-center md:text-left gap-4 mb-10 reveal-fade-up">
            <div>
                <div class="inline-flex items-center space-x-2 px-3 py-1 bg-emerald-100 dark:bg-emerald-950/70 text-[#00843d] dark:text-emerald-300 rounded-full text-xs font-bold uppercase tracking-wider mb-2">
                    <i class="fa-solid fa-graduation-cap text-xs"></i>
                    <span>Jenjang &amp; Pimpinan Unit Pendidikan</span>
                </div>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-gray-900 dark:text-white tracking-tight">
                    Unit Pendidikan SIT Robbani
                </h2>
                <p class="text-xs sm:text-sm text-gray-600 dark:text-slate-400 mt-1 max-w-2xl mx-auto md:mx-0">
                    Pendidikan Islam terpadu berjenjang mulai dari usia dini (KB/TKIT), dasar (SD IT), menengah pertama (SMP IT), hingga menengah atas (SMA IT Plus Robbani).
                </p>
            </div>
            <a href="{{ route('school.unit.index') }}" class="inline-flex items-center text-xs sm:text-sm font-bold text-[#00843d] dark:text-emerald-400 hover:underline shrink-0">
                <span>Katalog Semua Unit</span>
                <i class="fa-solid fa-arrow-right ml-1.5 text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach(['tkit', 'sdit', 'smpit', 'smait'] as $idx => $code)
                @php
                    $up = $unitProfiles[$code] ?? [];
                    $meta = $unitMeta[$code];
                    $schoolObj = isset($schoolsKeyed) ? ($schoolsKeyed[strtoupper($code)] ?? null) : null;
                    $unitName = $up['name'] ?? ($code === 'smait' ? 'SMA IT Plus Robbani' : (strtoupper($code) . ' Robbani'));
                    $unitLogo = !empty($up['logo']) ? $up['logo'] : $meta['logo'];
                    $unitLevel = $up['level'] ?? $meta['level'];
                    $unitBadge = $up['akreditasi'] ?? ($up['badge'] ?? $meta['badge']);
                    $unitCategory = $up['category_type'] ?? $meta['type'];
                    $kepsekPhoto = $up['principal_photo'] ?? ($code === 'smait' ? '/images/principals/kepsek-smait-gray.svg' : '');
                    $isGrayAvatar = str_contains($kepsekPhoto, 'gray') || str_contains($kepsekPhoto, 'avatar');
                    $hasKepsekPhoto = !empty($kepsekPhoto);
                    $kepsekName = $up['principal_name'] ?? ($code === 'smait' ? 'Fulan' : 'Segera Hadir');
                    $kepsekTitle = $up['principal_title'] ?? ('Kepala ' . $unitName);
                    $studentCount = $schoolObj ? ($schoolObj->students_count ?? 0) : ($up['students_count'] ?? 0);
                    $teacherCount = $schoolObj ? ($schoolObj->employees_count ?? 0) : ($up['employees_count'] ?? 0);
                @endphp
                <div class="bg-white dark:bg-[#111a2e] rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl border border-gray-200/80 dark:border-slate-800 hover:border-[#00843d]/70 transition-all duration-300 flex flex-col justify-between group transform hover:-translate-y-1.5 reveal-fade-up delay-{{ $idx + 1 }}">
                    <div>
                        {{-- Portrait Kepala Sekolah Frame (4:5) --}}
                        <a href="{{ route('school.unit', $code) }}" class="block relative aspect-[4/5] w-full overflow-hidden {{ $isGrayAvatar ? 'bg-slate-200 dark:bg-slate-800' : 'bg-gradient-to-b from-[#053d1c] via-emerald-900 to-slate-950' }}">
                            @if($hasKepsekPhoto)
                                <img src="{{ asset(ltrim($kepsekPhoto, '/')) }}"
                                     alt="{{ $kepsekName }} - {{ $unitName }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover object-top group-hover:scale-[1.03] transition duration-500"
                                     onerror="this.onerror=null;this.src='/images/principals/kepsek-smait-gray.svg';">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center p-6 text-center relative">
                                    <div class="absolute inset-0 bg-[radial-gradient(#f59e0b_1px,transparent_1px)] [background-size:20px_20px] opacity-15"></div>
                                    <div class="w-24 h-24 rounded-3xl bg-white/95 p-3 shadow-xl border-2 border-[#f59e0b]/60 flex items-center justify-center mb-4 relative z-10">
                                        <img src="{{ asset(ltrim($unitLogo, '/')) }}" alt="{{ $unitName }}" class="w-full h-full object-contain" onerror="this.onerror=null;this.src='/images/logo-robbani-official.png'">
                                    </div>
                                    <span class="px-3 py-1 rounded-full bg-[#f59e0b] text-slate-950 text-[10px] font-black uppercase tracking-wider relative z-10">
                                        {{ $unitBadge }}
                                    </span>
                                    <h4 class="text-base font-black text-white mt-2.5 relative z-10">{{ $unitName }}</h4>
                                    <p class="text-[11px] text-emerald-100/85 mt-1 relative z-10">{{ $kepsekName }}</p>
                                </div>
                            @endif

                            {{-- Floating Top Badges --}}
                            <div class="absolute top-3 inset-x-3 flex items-center justify-between gap-2 pointer-events-none">
                                <span class="px-2.5 py-1 rounded-full bg-[#053d1c]/90 backdrop-blur-xs text-white border border-emerald-400/30 text-[10px] font-bold uppercase tracking-wider shadow">
                                    <i class="fa-solid fa-certificate text-[#fcd116] mr-1"></i>{{ $unitBadge }}
                                </span>
                                <span class="px-2.5 py-1 rounded-full bg-white/95 text-slate-900 text-[10px] font-extrabold uppercase tracking-wider shadow">
                                    {{ $unitCategory }}
                                </span>
                            </div>
                        </a>

                        {{-- Card Body --}}
                        <div class="p-5 space-y-3 text-center sm:text-left">
                            <div class="flex flex-col sm:flex-row items-center gap-2.5 sm:gap-3">
                                <div class="w-11 h-11 rounded-xl bg-white dark:bg-slate-800 p-1.5 shadow-xs border border-emerald-100 dark:border-slate-700 flex items-center justify-center shrink-0">
                                    <img src="{{ asset(ltrim($unitLogo, '/')) }}" alt="Logo {{ $unitName }}" class="w-full h-full object-contain" onerror="this.onerror=null;this.src='/images/logo-robbani-official.png'">
                                </div>
                                <div class="min-w-0">
                                    <span class="text-[10px] font-black text-[#f59e0b] uppercase tracking-wider block">{{ $unitLevel }}</span>
                                    <h3 class="text-base font-black text-gray-900 dark:text-white group-hover:text-[#00843d] dark:group-hover:text-emerald-400 transition leading-snug">
                                        <a href="{{ route('school.unit', $code) }}">{{ $unitName }}</a>
                                    </h3>
                                </div>
                            </div>

                            {{-- Kepala Sekolah Box --}}
                            <div class="p-2.5 rounded-2xl bg-emerald-50/70 dark:bg-slate-900/90 border border-emerald-100 dark:border-slate-800 flex flex-col sm:flex-row items-center gap-2 sm:gap-2.5 text-center sm:text-left">
                                <div class="w-8 h-8 rounded-xl bg-[#00843d] text-white flex items-center justify-center text-xs shrink-0">
                                    <i class="fa-solid fa-user-tie"></i>
                                </div>
                                <div class="min-w-0">
                                    <span class="block text-[9px] font-bold uppercase tracking-wider text-[#00843d] dark:text-emerald-400 truncate">{{ $kepsekTitle }}</span>
                                    <span class="block text-xs font-extrabold text-gray-900 dark:text-white truncate">{{ $kepsekName }}</span>
                                </div>
                            </div>

                            <p class="text-xs text-gray-600 dark:text-slate-300 line-clamp-2 leading-relaxed">
                                {{ $up['desc'] ?? '' }}
                            </p>

                            <div class="flex items-center justify-center sm:justify-between gap-4 text-[11px] font-semibold text-slate-500 dark:text-slate-400 pt-1">
                                <span><i class="fa-solid fa-users text-[#00843d] mr-1"></i>{{ $studentCount }} Murid</span>
                                <span><i class="fa-solid fa-chalkboard-user text-amber-500 mr-1"></i>{{ $teacherCount }} Pendidik</span>
                            </div>
                        </div>
                    </div>

                    <div class="px-5 py-3.5 bg-gray-50/80 dark:bg-slate-900/60 border-t border-gray-100 dark:border-slate-800 flex items-center justify-center sm:justify-between gap-3">
                        <a href="{{ route('school.unit', $code) }}" class="text-xs font-extrabold text-[#00843d] dark:text-emerald-400 hover:underline inline-flex items-center">
                            <span>Portal Unit</span>
                            <i class="fa-solid fa-arrow-right ml-1.5 text-[10px]"></i>
                        </a>
                        <a href="{{ route('school.spmb', ['unit' => $code]) }}" class="px-3 py-1.5 rounded-full bg-[#f59e0b] hover:bg-[#d97706] text-slate-950 font-black text-[11px] shadow-xs transition inline-flex items-center gap-1" title="Daftar SPMB {{ $unitName }}">
                            <i class="fa-solid fa-graduation-cap text-[10px]"></i>
                            <span>Daftar SPMB</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Consultation Banner (Mirrored from PPRU) --}}
        <div class="mt-10 bg-gradient-to-r from-[#00843d] via-emerald-800 to-emerald-900 rounded-3xl p-6 sm:p-8 text-white shadow-xl flex flex-col md:flex-row items-center justify-between gap-6 reveal-fade-up">
            <div class="space-y-1 text-center md:text-left">
                <span class="text-[11px] font-bold uppercase tracking-wider text-amber-300">Konsultasi Peminatan Unit</span>
                <h3 class="text-lg sm:text-2xl font-black">Butuh Informasi Lebih Lanjut Seputar Jenjang Pendidikan?</h3>
                <p class="text-xs sm:text-sm text-emerald-100 max-w-xl">
                    Tim Humas &amp; Panitia SPMB siap membantu menjelaskan kurikulum, target tahfidz, fasilitas, dan jadwal pendaftaran setiap unit.
                </p>
            </div>
            <div class="shrink-0 flex flex-wrap gap-3 justify-center">
                <a href="https://wa.me/{{ $waDigits }}?text={{ urlencode('Assalamu\'alaikum, saya ingin berkonsultasi mengenai pilihan unit sekolah di SIT Robbani Ogan Ilir.') }}" target="_blank" rel="noopener"
                   class="bg-[#25D366] hover:bg-[#1EBE5D] text-white font-bold text-xs sm:text-sm px-6 py-3 rounded-full shadow-lg transition inline-flex items-center space-x-2">
                    <i class="fa-brands fa-whatsapp text-base"></i>
                    <span>Konsultasi WhatsApp</span>
                </a>
                <a href="{{ route('school.kontak') }}" class="bg-white/15 hover:bg-white/25 text-white font-bold text-xs sm:text-sm px-5 py-3 rounded-full border border-white/25 transition">
                    Lokasi &amp; Kontak
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ========================================================
     SECTION 6: SPMB SPOTLIGHT (Mirrored from PPRU PSB Section)
     ======================================================== --}}
<section class="py-16 sm:py-20 bg-gray-900 text-white overflow-hidden relative">
    <div class="absolute inset-0 bg-[radial-gradient(#00843d_1.5px,transparent_1.5px)] [background-size:28px_28px] opacity-20 pointer-events-none"></div>
    <div class="absolute top-0 right-0 w-96 h-96 bg-[#00843d]/20 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-[#f59e0b]/15 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center max-w-3xl mx-auto mb-10 reveal-fade-up">
            <span class="inline-block px-3.5 py-1 bg-[#f59e0b]/20 text-[#fcd116] border border-[#f59e0b]/40 rounded-full text-xs font-black uppercase tracking-widest mb-3">
                {{ $settings['ppdb_status'] ?? 'SPMB 2026/2027 Telah Dibuka' }}
            </span>
            <h2 class="text-2xl sm:text-4xl lg:text-5xl font-black tracking-tight text-white leading-tight">
                {{ $settings['ppdb_title'] ?? 'Sistem Penerimaan Murid Baru (SPMB)' }}
            </h2>
            <p class="text-xs sm:text-base text-gray-300 mt-3 max-w-2xl mx-auto leading-relaxed">
                {{ $settings['ppdb_desc'] ?? 'Ayo menjadi bagian dari SIT Robbani Ogan Ilir untuk jenjang KB/TKIT, SD IT, SMP IT, dan SMA IT Plus Robbani melalui pendaftaran online.' }}
            </p>
            <div class="w-16 h-1 bg-[#f59e0b] mx-auto mt-4 rounded-full"></div>
        </div>

        @php
            $spmbStepsRender = (!empty($homeSpmbSteps) && is_array($homeSpmbSteps))
                ? $homeSpmbSteps
                : (new \App\Http\Controllers\SchoolWebsiteController())->getHomeSpmbSteps();
            $stepBadgeStyles = [
                'bg-emerald-500/20 text-emerald-400 border-emerald-500',
                'bg-amber-400/20 text-amber-300 border-amber-400',
                'bg-sky-400/20 text-sky-300 border-sky-400',
            ];
        @endphp

        <div class="bg-gray-800/60 rounded-3xl p-6 sm:p-8 border border-gray-700/70 reveal-fade-up">
            <h3 class="text-center font-bold text-sm sm:text-base text-gray-200 mb-6">
                Alur Pendaftaran Murid Baru dalam {{ count($spmbStepsRender) }} Langkah Praktis
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
                @foreach($spmbStepsRender as $stIdx => $stItem)
                <div class="flex flex-col items-center space-y-2">
                    <div class="w-12 h-12 rounded-full border {{ $stepBadgeStyles[$stIdx % count($stepBadgeStyles)] }} flex items-center justify-center font-black text-lg">
                        {{ $stIdx + 1 }}
                    </div>
                    <h4 class="font-bold text-sm text-white">{{ $stItem['title'] ?? '' }}</h4>
                    <p class="text-xs text-gray-400 max-w-xs">{{ $stItem['desc'] ?? '' }}</p>
                </div>
                @endforeach
            </div>
            <div class="pt-7 mt-6 border-t border-gray-700/70 flex flex-wrap items-center justify-center gap-3.5">
                <a href="{{ route('school.spmb.form') }}" class="bg-gradient-to-r from-[#f59e0b] to-amber-500 hover:from-amber-500 hover:to-amber-600 text-slate-950 font-black text-xs sm:text-sm px-8 py-3 rounded-full shadow-xl transition transform hover:scale-105">
                    <i class="fa-solid fa-pen-to-square mr-2"></i>
                    <span>Isi Formulir Pendaftaran</span>
                </a>
                <a href="{{ route('school.spmb') }}" class="bg-white/10 hover:bg-white/20 text-white font-bold text-xs sm:text-sm px-6 py-3 rounded-full border border-white/25 transition">
                    <i class="fa-solid fa-circle-info mr-2"></i>
                    <span>Informasi &amp; Cek Status SPMB</span>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ========================================================
     SECTION 7: BERITA SEKOLAH TERBARU (Mirrored from PPRU)
     ======================================================== --}}
<section class="py-14 sm:py-20 bg-gray-50 dark:bg-[#0d1527] border-b border-gray-200/80 dark:border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="mb-8 flex flex-col sm:flex-row items-center justify-between text-center sm:text-left gap-3 reveal-fade-up">
            <div>
                <div class="inline-flex items-center space-x-2 px-3 py-1 bg-emerald-100 dark:bg-emerald-950/70 text-[#00843d] dark:text-emerald-300 rounded-full text-xs font-bold uppercase tracking-wider mb-2">
                    <i class="fa-solid fa-newspaper text-xs"></i>
                    <span>Warta &amp; Informasi</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-black text-gray-900 dark:text-white tracking-tight">
                    Berita Sekolah &amp; Kegiatan Unit
                </h2>
                <div class="w-12 h-1 bg-[#f59e0b] mt-1.5 mx-auto sm:mx-0 rounded-full"></div>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('school.artikel') }}" class="text-xs sm:text-sm font-bold text-slate-600 dark:text-slate-300 hover:text-[#00843d] transition">
                    Artikel Edukasi
                </a>
                <a href="{{ route('school.berita') }}" class="text-xs sm:text-sm font-bold text-[#00843d] dark:text-emerald-400 hover:underline flex items-center">
                    <span>Lihat Semua Berita</span>
                    <i class="fa-solid fa-arrow-right ml-1.5 text-xs"></i>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            @if($featuredNews)
                <div class="lg:col-span-7 reveal-fade-up delay-1">
                    <article class="bg-white dark:bg-[#111a2e] rounded-3xl shadow-sm hover:shadow-xl overflow-hidden border border-gray-100 dark:border-slate-800 h-full flex flex-col group transition duration-300">
                        <div class="relative h-64 sm:h-80 overflow-hidden bg-gray-100 dark:bg-slate-800">
                            <img src="{{ $featuredNews['image'] ?? '/images/logo-robbani-official.png' }}"
                                 alt="{{ $featuredNews['title'] }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                 onerror="this.onerror=null;this.src='/images/logo-robbani-official.png';this.className='w-full h-full object-contain p-8 bg-white';">
                            <x-robbani-watermark mode="media-scrim" size="md" />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-transparent to-transparent pointer-events-none"></div>
                            <span class="absolute top-12 sm:top-14 left-4 bg-[#00843d] text-white text-[11px] font-bold px-3 py-1 rounded-full shadow-md z-10">
                                {{ $featuredNews['category'] ?? 'Berita Sekolah' }}
                            </span>
                            <div class="absolute bottom-4 left-4 right-4 text-white text-xs flex items-center space-x-3">
                                <span><i class="fa-regular fa-calendar mr-1 text-amber-400"></i>{{ $featuredNews['date'] ?? '' }}</span>
                                @if(!empty($featuredNews['author']))
                                    <span><i class="fa-regular fa-user mr-1 text-emerald-400"></i>{{ $featuredNews['author'] }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="p-5 sm:p-7 flex-1 flex flex-col justify-between text-center sm:text-left">
                            <div class="space-y-2.5">
                                <h3 class="text-lg sm:text-2xl font-black text-gray-900 dark:text-white group-hover:text-[#00843d] dark:group-hover:text-emerald-400 transition line-clamp-2 leading-snug">
                                    <a href="{{ route('school.berita.show', $featuredNews['slug']) }}">
                                        {{ $featuredNews['title'] }}
                                    </a>
                                </h3>
                                <p class="text-xs sm:text-sm text-gray-600 dark:text-slate-300 line-clamp-3 leading-relaxed">
                                    {{ $featuredNews['excerpt'] ?? \Illuminate\Support\Str::limit(strip_tags($featuredNews['content'] ?? ''), 160) }}
                                </p>
                            </div>
                            <div class="pt-5 mt-5 border-t border-gray-100 dark:border-slate-800 flex items-center justify-center sm:justify-between gap-4">
                                <span class="text-xs font-bold text-[#00843d] dark:text-emerald-400">Warta SIT Robbani</span>
                                <a href="{{ route('school.berita.show', $featuredNews['slug']) }}" class="text-xs font-bold text-gray-900 dark:text-white hover:text-[#00843d] flex items-center">
                                    <span>Baca Selengkapnya</span>
                                    <i class="fa-solid fa-arrow-right ml-1.5 text-xs text-[#00843d]"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            @endif

            <div class="lg:col-span-5 space-y-4">
                @foreach($sideNews as $idx => $sn)
                    <article class="bg-white dark:bg-[#111a2e] rounded-2xl p-3.5 sm:p-4 shadow-xs hover:shadow-md border border-gray-100 dark:border-slate-800 hover:border-[#00843d]/40 transition flex flex-col sm:flex-row items-center text-center sm:text-left gap-3.5 group reveal-fade-up delay-{{ ($idx % 4) + 1 }}">
                        <div class="w-full h-40 sm:w-28 sm:h-24 rounded-2xl overflow-hidden bg-gray-100 dark:bg-slate-800 shrink-0">
                            <img src="{{ $sn['image'] ?? '/images/logo-robbani-official.png' }}"
                                 alt="{{ $sn['title'] }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                                 onerror="this.onerror=null;this.src='/images/logo-robbani-official.png';this.className='w-full h-full object-contain p-3 bg-white';">
                        </div>
                        <div class="flex-1 min-w-0 space-y-1">
                            <div class="text-[10px] text-gray-500 dark:text-slate-400 flex items-center justify-center sm:justify-start gap-2 flex-wrap">
                                <span class="font-bold text-[#00843d] dark:text-emerald-400 truncate max-w-[140px]">{{ $sn['category'] ?? 'Berita' }}</span>
                                <span>• {{ $sn['date'] ?? '' }}</span>
                            </div>
                            <h4 class="font-bold text-xs sm:text-sm text-gray-900 dark:text-white group-hover:text-[#00843d] dark:group-hover:text-emerald-400 transition line-clamp-2 leading-snug">
                                <a href="{{ route('school.berita.show', $sn['slug']) }}">
                                    {{ $sn['title'] }}
                                </a>
                            </h4>
                            <p class="text-[11px] text-gray-500 dark:text-slate-400 line-clamp-1">
                                {{ $sn['excerpt'] ?? \Illuminate\Support\Str::limit(strip_tags($sn['content'] ?? ''), 90) }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ========================================================
     SECTION 8: STATISTIK & PENCAPAIAN (Real DB Counters)
     ======================================================== --}}
<section class="py-12 sm:py-14 bg-gradient-to-r from-[#00843d] via-emerald-800 to-[#00843d] text-white overflow-hidden relative">
    <div class="absolute inset-0 bg-[radial-gradient(white_1px,transparent_1px)] [background-size:24px_24px] opacity-10 pointer-events-none"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 text-center">
            <div class="p-5 bg-white/10 backdrop-blur-xs rounded-3xl border border-white/15">
                <div class="text-3xl sm:text-5xl font-black text-amber-400 mb-1 tracking-tight">{{ count($schools ?? []) ?: 4 }}</div>
                <div class="text-xs font-bold uppercase tracking-wider text-emerald-100">Unit Pendidikan</div>
                <p class="text-[11px] text-emerald-100/80 mt-1">KB/TKIT, SD IT, SMP IT &amp; SMA IT Plus</p>
            </div>
            <div class="p-5 bg-white/10 backdrop-blur-xs rounded-3xl border border-white/15">
                <div class="text-3xl sm:text-5xl font-black text-amber-400 mb-1 tracking-tight">{{ number_format($totalStudents ?? 0) }}</div>
                <div class="text-xs font-bold uppercase tracking-wider text-emerald-100">Murid Terdata</div>
                <p class="text-[11px] text-emerald-100/80 mt-1">Peserta didik aktif di sistem</p>
            </div>
            <div class="p-5 bg-white/10 backdrop-blur-xs rounded-3xl border border-white/15">
                <div class="text-3xl sm:text-5xl font-black text-amber-400 mb-1 tracking-tight">{{ number_format($totalEmployees ?? 0) }}</div>
                <div class="text-xs font-bold uppercase tracking-wider text-emerald-100">Pendidik &amp; Staf</div>
                <p class="text-[11px] text-emerald-100/80 mt-1">SDM terintegrasi yayasan</p>
            </div>
            <div class="p-5 bg-white/10 backdrop-blur-xs rounded-3xl border border-white/15">
                <div class="text-3xl sm:text-5xl font-black text-amber-400 mb-1 tracking-tight">{{ number_format($totalClassrooms ?? 0) }}</div>
                <div class="text-xs font-bold uppercase tracking-wider text-emerald-100">Rombongan Belajar</div>
                <p class="text-[11px] text-emerald-100/80 mt-1">Ruang kelas nyaman &amp; kondusif</p>
            </div>
        </div>
    </div>
</section>

{{-- ========================================================
     SECTION 9: GALERI FOTO KEGIATAN (Mirrored from PPRU 2-Row Carousel)
     ======================================================== --}}
<section class="py-16 sm:py-20 bg-gray-950 text-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-10 reveal-fade-up">
            <span class="inline-block px-3 py-1 bg-white/10 text-emerald-300 rounded-full text-xs font-bold uppercase tracking-wider mb-2">
                Dokumentasi Visual
            </span>
            <h2 class="text-2xl sm:text-4xl font-black text-white tracking-tight">
                Galeri Kegiatan SIT Robbani
            </h2>
            <p class="text-xs sm:text-sm text-gray-400 mt-2">
                Potret aktivitas belajar mengajar, tahfidz, pembiasaan ibadah, dan prestasi siswa di seluruh unit
            </p>
            <div class="w-16 h-1 bg-[#f59e0b] mx-auto mt-3 rounded-full"></div>
        </div>

        @if(count($galleryRow1) > 0)
        <div class="space-y-6">
            {{-- Row 1 --}}
            <div x-data="{
                current: 0,
                items: {{ Js::from($galleryRow1) }},
                perView: 3,
                timer: null,
                updatePerView() { this.perView = window.innerWidth < 640 ? 1 : (window.innerWidth < 1024 ? 2 : 3); },
                maxIndex() { return Math.max(0, this.items.length - this.perView); },
                next() { this.current = this.current >= this.maxIndex() ? 0 : this.current + 1; },
                prev() { this.current = this.current <= 0 ? this.maxIndex() : this.current - 1; },
                start() { this.timer = setInterval(() => this.next(), 4200); },
                stop() { clearInterval(this.timer); }
            }" x-init="updatePerView(); window.addEventListener('resize', () => updatePerView()); start()" @mouseenter="stop()" @mouseleave="start()" class="relative">
                <div class="overflow-hidden py-1">
                    <div class="flex transition-transform duration-700 ease-out" :style="'transform: translateX(-' + (current * (100 / perView)) + '%)'">
                        <template x-for="(item, idx) in items" :key="idx">
                            <div class="shrink-0 px-2 sm:px-3" :style="'width: ' + (100 / perView) + '%'">
                                <a href="{{ route('school.galeri') }}" class="block relative h-60 sm:h-72 rounded-3xl overflow-hidden shadow-2xl bg-neutral-900 border border-neutral-800 group">
                                    <img :src="item.url" :alt="item.title" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" loading="lazy" onerror="this.onerror=null;this.src='/images/logo-robbani-official.png';">
                                    <x-robbani-watermark mode="media-scrim" size="sm" />
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/20 to-transparent flex items-end p-5">
                                        <div>
                                            <span class="text-[10px] font-bold uppercase text-amber-300" x-text="item.category"></span>
                                            <span class="block text-xs sm:text-sm font-bold text-white leading-snug" x-text="item.title"></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </template>
                    </div>
                </div>
                <button @click="prev()" type="button" class="absolute left-1 sm:left-2 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/70 hover:bg-[#00843d] text-white flex items-center justify-center border border-white/20 shadow-lg z-20 cursor-pointer" aria-label="Foto sebelumnya">
                    <i class="fa-solid fa-chevron-left text-xs"></i>
                </button>
                <button @click="next()" type="button" class="absolute right-1 sm:right-2 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/70 hover:bg-[#00843d] text-white flex items-center justify-center border border-white/20 shadow-lg z-20 cursor-pointer" aria-label="Foto berikutnya">
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                </button>
            </div>
        </div>
        @endif

        <div class="text-center mt-10">
            <a href="{{ route('school.galeri') }}" class="inline-flex items-center space-x-2.5 bg-[#00843d] hover:bg-emerald-700 text-white text-xs sm:text-sm font-black px-8 py-3.5 rounded-2xl shadow-xl transition transform hover:scale-105">
                <i class="fa-regular fa-images text-base"></i>
                <span>Buka Halaman Galeri Foto</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>
    </div>
</section>

{{-- ========================================================
     SECTION 10: GALERI VIDEO & DOKUMENTASI (Mirrored from PPRU)
     ======================================================== --}}
<section class="py-14 sm:py-18 bg-gray-900 text-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10 reveal-fade-up">
            <span class="inline-block px-3 py-1 bg-red-500/20 text-red-400 rounded-full text-xs font-bold uppercase tracking-wider mb-2">
                <i class="fa-brands fa-youtube mr-1"></i> Dokumentasi Audio Visual
            </span>
            <h2 class="text-2xl sm:text-3xl font-black tracking-tight text-white">
                Video Kegiatan SIT Robbani
            </h2>
            <p class="text-xs sm:text-sm text-gray-400 mt-1">
                After movie kegiatan sekolah, wisuda tahfidz, manasik haji cilik, dan profil unit SIT Robbani Ogan Ilir
            </p>
            <div class="w-16 h-1 bg-[#f59e0b] mx-auto mt-3 rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach(array_slice($videoList ?? [], 0, 3) as $v)
                @php
                    $ytId = $v['youtube_id'] ?? '';
                    $thumb = $v['thumbnail'] ?? ($v['image'] ?? ($ytId ? "https://img.youtube.com/vi/{$ytId}/hqdefault.jpg" : '/images/logo-robbani-official.png'));
                @endphp
                <div class="bg-gray-800/80 rounded-2xl overflow-hidden shadow-lg border border-gray-700/60 group hover:border-[#00843d] transition">
                    <a href="{{ route('school.video') }}" class="block aspect-video relative overflow-hidden bg-black">
                        <img src="{{ $thumb }}" alt="{{ $v['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" loading="lazy">
                        <x-robbani-watermark mode="media-scrim" size="sm" />
                        <div class="absolute inset-0 bg-black/30 group-hover:bg-black/15 transition flex items-center justify-center">
                            <div class="w-14 h-14 rounded-full bg-red-600/95 text-white flex items-center justify-center shadow-xl group-hover:scale-110 transition">
                                <i class="fa-solid fa-play text-lg ml-0.5"></i>
                            </div>
                        </div>
                        @if(!empty($v['duration']))
                            <span class="absolute bottom-2 right-2 bg-black/80 text-white text-[10px] font-bold px-2 py-0.5 rounded">{{ $v['duration'] }}</span>
                        @endif
                    </a>
                    <div class="p-4 text-center sm:text-left">
                        <span class="text-[10px] font-bold uppercase text-amber-400">{{ $v['category'] ?? 'Video' }}</span>
                        <h3 class="font-bold text-xs sm:text-sm text-white group-hover:text-amber-300 transition line-clamp-2 mt-0.5">
                            {{ $v['title'] }}
                        </h3>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-10">
            <a href="{{ route('school.video') }}" class="inline-flex items-center bg-red-600 hover:bg-red-700 text-white text-xs sm:text-sm font-bold px-7 py-3 rounded-full shadow transition">
                <i class="fa-brands fa-youtube mr-2 text-base"></i>
                <span>Lihat Seluruh Video</span>
            </a>
        </div>
    </div>
</section>

{{-- ========================================================
     SECTION 11: PENGUMUMAN & AGENDA KEGIATAN (Mirrored from PPRU)
     ======================================================== --}}
<section class="py-14 sm:py-20 bg-white dark:bg-[#0b1120]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            {{-- Pengumuman --}}
            <div class="bg-gray-50 dark:bg-[#111a2e] rounded-3xl border border-gray-200/80 dark:border-slate-800 overflow-hidden reveal-fade-up delay-1">
                <x-robbani-watermark mode="card-header" variant="adaptive" size="sm" />
                <div class="p-6">
                <div class="flex items-center justify-between pb-3 mb-4 border-b border-gray-200 dark:border-slate-700">
                    <h2 class="text-base sm:text-lg font-black text-gray-900 dark:text-white flex items-center">
                        <i class="fa-solid fa-bullhorn text-[#00843d] dark:text-emerald-400 mr-2"></i> Pengumuman Resmi
                    </h2>
                    <a href="{{ route('school.pengumuman') }}" class="text-xs text-[#00843d] dark:text-emerald-400 hover:underline font-bold">Semua &rarr;</a>
                </div>
                <div class="space-y-3">
                    @foreach(array_slice($announcementList ?? [], 0, 4) as $ann)
                        <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-gray-100 dark:border-slate-800 hover:border-[#00843d] transition shadow-xs">
                            <div class="flex items-center justify-between gap-2 text-[10px]">
                                <span class="font-bold text-amber-600 dark:text-amber-400 uppercase tracking-wider">{{ $ann['category'] ?? 'Pengumuman' }}</span>
                                <span class="text-gray-400">{{ $ann['date'] ?? '' }}</span>
                            </div>
                            <h3 class="text-xs sm:text-sm font-bold text-gray-900 dark:text-white hover:text-[#00843d] transition mt-1 line-clamp-2">
                                <a href="{{ $ann['link'] ?? route('school.pengumuman') }}">{{ $ann['title'] }}</a>
                            </h3>
                        </div>
                    @endforeach
                </div>
                </div>
            </div>

            {{-- Agenda --}}
            <div class="bg-gray-50 dark:bg-[#111a2e] p-6 rounded-3xl border border-gray-200/80 dark:border-slate-800 reveal-fade-up delay-2">
                <div class="flex items-center justify-between pb-3 mb-4 border-b border-gray-200 dark:border-slate-700">
                    <h2 class="text-base sm:text-lg font-black text-gray-900 dark:text-white flex items-center">
                        <i class="fa-solid fa-calendar-days text-amber-500 mr-2"></i> Agenda Kegiatan
                    </h2>
                    <a href="{{ route('school.agenda') }}" class="text-xs text-amber-600 dark:text-amber-400 hover:underline font-bold">Semua &rarr;</a>
                </div>
                <div class="space-y-3">
                    @foreach(array_slice($agendaList ?? [], 0, 4) as $ag)
                        <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-gray-100 dark:border-slate-800 hover:border-amber-400 transition shadow-xs flex items-start space-x-3.5">
                            <div class="bg-amber-100 dark:bg-amber-950/70 text-amber-800 dark:text-amber-300 rounded-xl p-2 text-center shrink-0 w-14">
                                <span class="block text-base font-black leading-tight">{{ $ag['date_day'] ?? '-' }}</span>
                                <span class="block text-[10px] uppercase font-bold">{{ $ag['date_month'] ?? '-' }}</span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <h3 class="text-xs sm:text-sm font-bold text-gray-900 dark:text-white line-clamp-2">{{ $ag['title'] }}</h3>
                                <p class="text-[11px] text-gray-500 dark:text-slate-400 mt-1">
                                    <i class="fa-solid fa-location-dot text-gray-400 mr-1"></i>{{ $ag['location'] ?? 'SIT Robbani Ogan Ilir' }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ========================================================
     SECTION 12: TESTIMONI WALI MURID, SISWA & ALUMNI
     ======================================================== --}}
<section class="py-14 sm:py-20 bg-gray-50 dark:bg-[#0d1527] border-t border-gray-200/80 dark:border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10 reveal-fade-up">
            <span class="inline-block px-3 py-1 bg-emerald-100 dark:bg-emerald-950/70 text-[#00843d] dark:text-emerald-300 rounded-full text-xs font-bold uppercase tracking-wider mb-2">
                Kesan &amp; Pengalaman
            </span>
            <h2 class="text-2xl sm:text-3xl font-black text-gray-900 dark:text-white tracking-tight">
                Testimoni Wali Murid &amp; Alumni
            </h2>
            <div class="w-16 h-1 bg-[#00843d] mx-auto mt-2.5 rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach(array_slice($testimonialList ?? [], 0, 4) as $idx => $t)
                <div class="bg-white dark:bg-[#111a2e] p-5 sm:p-6 rounded-3xl border border-gray-100 dark:border-slate-800 shadow-sm hover:shadow-md transition flex flex-col justify-between text-center sm:text-left reveal-fade-up delay-{{ $idx + 1 }}">
                    <div class="space-y-3">
                        <div class="text-[#f59e0b] text-2xl"><i class="fa-solid fa-quote-left"></i></div>
                        <p class="text-xs sm:text-sm text-gray-700 dark:text-slate-300 leading-relaxed italic line-clamp-4">
                            "{{ $t['text'] }}"
                        </p>
                    </div>
                    <div class="pt-4 mt-4 border-t border-gray-100 dark:border-slate-800 flex flex-col sm:flex-row items-center gap-2.5 sm:gap-3">
                        <div class="w-10 h-10 rounded-full overflow-hidden bg-slate-100 border border-slate-200 shrink-0">
                            <img src="{{ asset($t['avatar'] ?? '/images/avatar-gray-person.svg') }}" alt="{{ $t['name'] }}" class="w-full h-full object-cover">
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-bold text-xs text-gray-900 dark:text-white truncate">{{ $t['name'] }}</h3>
                            <p class="text-[11px] text-[#00843d] dark:text-emerald-400 font-semibold truncate">{{ $t['title'] ?? 'Wali Murid / Alumni' }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-10">
            <a href="{{ route('school.testimoni') }}" class="inline-flex items-center bg-gray-900 dark:bg-slate-800 hover:bg-black text-white font-bold text-xs sm:text-sm px-7 py-3 rounded-full shadow transition">
                <span>Lihat Seluruh Testimoni</span>
                <i class="fa-solid fa-comments ml-2 text-xs"></i>
            </a>
        </div>
    </div>
</section>
@endsection
