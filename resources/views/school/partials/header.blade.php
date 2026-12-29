@php
    $phoneRaw = $settings['contact_phone'] ?? '0811-747-472';
    $phoneDigits = preg_replace('/[^0-9]/', '', $phoneRaw);
    $waRaw = preg_replace('/[^0-9]/', '', $settings['contact_whatsapp'] ?? '');
    $waDigits = !empty($waRaw)
        ? (str_starts_with($waRaw, '0') ? ('62' . substr($waRaw, 1)) : $waRaw)
        : (str_starts_with($phoneDigits, '0') ? ('62' . substr($phoneDigits, 1)) : ($phoneDigits ?: '62811747472'));
    $emailOfficial = $settings['contact_email'] ?? 'info@sitrobbani.sch.id';
    $addressMini = $settings['contact_address'] ?? 'Indralaya, Kab. Ogan Ilir, Sumatera Selatan';
    $socialYt = $settings['social_youtube'] ?? 'https://www.youtube.com/@sitrobbanioganilir8496';
    $socialIg = $settings['social_instagram'] ?? 'https://instagram.com/sitrobbani';
    $socialFb = $settings['social_facebook'] ?? 'https://facebook.com/sitrobbani';
    $socialTt = $settings['social_tiktok'] ?? '';

    $isHome = request()->routeIs('home');
    $isProfil = request()->routeIs('school.profil', 'school.sambutan', 'school.visi-misi', 'school.sejarah', 'school.pimpinan', 'school.fasilitas');
    $isUnit = request()->routeIs('school.unit', 'school.unit.*');
    $isInfo = request()->routeIs('school.berita*', 'school.artikel*', 'school.agenda', 'school.pengumuman', 'school.testimoni');
    $isGaleri = request()->routeIs('school.galeri', 'school.video');
    $isLayanan = request()->routeIs('school.layanan*', 'school.espp', 'school.kontak');
@endphp

{{-- TOP MINI BAR (Mirrored from PPRU: #053d1c) --}}
<div class="bg-[#053d1c] text-white text-xs py-2 border-b border-green-900/70 hidden sm:block">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center gap-4">
        <div class="flex items-center space-x-4 sm:space-x-5 min-w-0">
            <a href="tel:{{ $phoneDigits ?: '0811747472' }}" class="flex items-center text-emerald-100 hover:text-[#f59e0b] transition font-semibold shrink-0">
                <i class="fa-solid fa-phone mr-1.5 text-[#f59e0b]"></i>
                <span>{{ $phoneRaw }}</span>
            </a>
            <span class="text-emerald-800">|</span>
            <a href="mailto:{{ $emailOfficial }}" class="flex items-center text-emerald-100 hover:text-[#f59e0b] transition font-semibold shrink-0">
                <i class="fa-solid fa-envelope mr-1.5 text-[#f59e0b]"></i>
                <span>{{ $emailOfficial }}</span>
            </a>
            <span class="hidden md:inline text-emerald-800">|</span>
            <span class="hidden md:flex items-center text-emerald-200 truncate">
                <i class="fa-solid fa-location-dot mr-1.5 text-[#f59e0b] shrink-0"></i>
                <span class="truncate">{{ $addressMini }}</span>
            </span>
        </div>

        <div class="flex items-center space-x-3 shrink-0">
            @if(!empty($socialYt))
            <a href="{{ $socialYt }}" target="_blank" rel="noopener" class="text-emerald-200 hover:text-[#f59e0b] transition" aria-label="YouTube SIT Robbani" title="YouTube">
                <i class="fa-brands fa-youtube"></i>
            </a>
            @endif
            @if(!empty($socialIg))
            <a href="{{ $socialIg }}" target="_blank" rel="noopener" class="text-emerald-200 hover:text-[#f59e0b] transition" aria-label="Instagram SIT Robbani" title="Instagram">
                <i class="fa-brands fa-instagram"></i>
            </a>
            @endif
            @if(!empty($socialFb))
            <a href="{{ $socialFb }}" target="_blank" rel="noopener" class="text-emerald-200 hover:text-[#f59e0b] transition" aria-label="Facebook SIT Robbani" title="Facebook">
                <i class="fa-brands fa-facebook-f"></i>
            </a>
            @endif
            @if(!empty($socialTt))
            <a href="{{ $socialTt }}" target="_blank" rel="noopener" class="text-emerald-200 hover:text-[#f59e0b] transition" aria-label="TikTok SIT Robbani" title="TikTok">
                <i class="fa-brands fa-tiktok"></i>
            </a>
            @endif
            <span class="text-emerald-800">|</span>
            <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener" class="text-emerald-200 hover:text-[#f59e0b] transition flex items-center space-x-1.5 font-semibold">
                <i class="fa-brands fa-whatsapp text-emerald-400"></i>
                <span class="text-[11px]">Helpdesk</span>
            </a>
        </div>
    </div>
</div>

{{-- MAIN STICKY NAVBAR (Mirrored from PPRU: #00843d Islamic Green + #f59e0b Gold) --}}
<header class="sticky top-0 z-50 bg-[#00843d] shadow-lg border-b border-emerald-600/50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-[72px] sm:h-20 gap-3">

            {{-- OFFICIAL LOGO --}}
            <a href="{{ route('home') }}" class="flex items-center group shrink-0 py-1" aria-label="Beranda SIT Robbani Ogan Ilir">
                <img src="{{ $settings['logo_dark'] ?? ($settings['logo_light'] ?? '/images/logo-robbani-official.png') }}"
                     alt="SIT Robbani Ogan Ilir"
                     class="h-10 sm:h-11 md:h-12 w-auto object-contain transform group-hover:scale-105 transition duration-300 drop-shadow-md"
                     onerror="this.onerror=null;this.src='/images/logo-robbani-official.png'">
            </a>

            {{-- DESKTOP NAVIGATION (Dedicated Multi-Page Dropdowns, ZERO # anchors) --}}
            <nav class="hidden lg:flex items-center space-x-0.5 xl:space-x-1 font-semibold text-[13px] xl:text-[14px] text-white" aria-label="Navigasi Utama">

                {{-- 1. Beranda --}}
                <a href="{{ route('home') }}"
                   class="px-3.5 py-2 rounded-xl font-bold hover:bg-black/25 hover:text-[#fcd116] transition whitespace-nowrap {{ $isHome ? 'bg-black/25 text-[#fcd116] ring-1 ring-amber-400/40' : 'text-white' }}">
                    Beranda
                </a>

                {{-- 2. Profil (Dropdown) --}}
                <div class="relative py-2" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                    <button type="button" @click="open = !open"
                            class="px-3.5 py-2 rounded-xl font-bold inline-flex items-center hover:bg-black/25 hover:text-[#fcd116] transition whitespace-nowrap cursor-pointer {{ $isProfil ? 'bg-black/25 text-[#fcd116] ring-1 ring-amber-400/40' : 'text-white' }}">
                        <span>Profil</span>
                        <i class="fa-solid fa-chevron-down text-[10px] ml-1.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="open" x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="absolute left-0 top-full pt-1 w-64 z-50">
                        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-800 py-2 text-slate-800 dark:text-slate-100">
                            <a href="{{ route('school.sambutan') }}" class="flex items-center px-4 py-2.5 text-xs font-semibold hover:bg-[#00843d] hover:text-white transition rounded-lg mx-1.5 group/sub">
                                <i class="fa-solid fa-user-tie w-5 text-[#00843d] dark:text-emerald-400 group-hover/sub:text-white mr-2.5 text-sm"></i>
                                <span>Sambutan Ketua Yayasan</span>
                            </a>
                            <a href="{{ route('school.profil') }}" class="flex items-center px-4 py-2.5 text-xs font-semibold hover:bg-[#00843d] hover:text-white transition rounded-lg mx-1.5 group/sub">
                                <i class="fa-solid fa-landmark-dome w-5 text-[#00843d] dark:text-emerald-400 group-hover/sub:text-white mr-2.5 text-sm"></i>
                                <span>Profil Singkat Yayasan</span>
                            </a>
                            <a href="{{ route('school.visi-misi') }}" class="flex items-center px-4 py-2.5 text-xs font-semibold hover:bg-[#00843d] hover:text-white transition rounded-lg mx-1.5 group/sub">
                                <i class="fa-solid fa-compass w-5 text-[#00843d] dark:text-emerald-400 group-hover/sub:text-white mr-2.5 text-sm"></i>
                                <span>Visi, Misi &amp; 5 Pilar</span>
                            </a>
                            <a href="{{ route('school.sejarah') }}" class="flex items-center px-4 py-2.5 text-xs font-semibold hover:bg-[#00843d] hover:text-white transition rounded-lg mx-1.5 group/sub">
                                <i class="fa-solid fa-clock-rotate-left w-5 text-[#00843d] dark:text-emerald-400 group-hover/sub:text-white mr-2.5 text-sm"></i>
                                <span>Sejarah SIT Robbani</span>
                            </a>
                            <div class="border-t border-gray-100 dark:border-slate-800 my-1"></div>
                            <a href="{{ route('school.pimpinan') }}" class="flex items-center px-4 py-2.5 text-xs font-semibold hover:bg-[#00843d] hover:text-white transition rounded-lg mx-1.5 group/sub">
                                <i class="fa-solid fa-sitemap w-5 text-[#00843d] dark:text-emerald-400 group-hover/sub:text-white mr-2.5 text-sm"></i>
                                <span>Pimpinan &amp; Kepala Unit</span>
                            </a>
                            <a href="{{ route('school.fasilitas') }}" class="flex items-center px-4 py-2.5 text-xs font-semibold hover:bg-[#00843d] hover:text-white transition rounded-lg mx-1.5 group/sub">
                                <i class="fa-solid fa-layer-group w-5 text-[#00843d] dark:text-emerald-400 group-hover/sub:text-white mr-2.5 text-sm"></i>
                                <span>Sarana &amp; Fasilitas</span>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- 3. Unit Sekolah (Dropdown) --}}
                <div class="relative py-2" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                    <button type="button" @click="open = !open"
                            class="px-3.5 py-2 rounded-xl font-bold inline-flex items-center hover:bg-black/25 hover:text-[#fcd116] transition whitespace-nowrap cursor-pointer {{ $isUnit ? 'bg-black/25 text-[#fcd116] ring-1 ring-amber-400/40' : 'text-white' }}">
                        <span>Unit Sekolah</span>
                        <i class="fa-solid fa-chevron-down text-[10px] ml-1.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="open" x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="absolute left-0 top-full pt-1 w-72 z-50">
                        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-800 py-2.5 text-slate-800 dark:text-slate-100">
                            <div class="px-4 py-1.5 border-b border-gray-100 dark:border-slate-800 flex items-center justify-between mb-1">
                                <span class="text-[11px] font-black text-[#00843d] dark:text-emerald-400 uppercase tracking-wider">Unit Pendidikan</span>
                                <a href="{{ route('school.unit.index') }}" class="text-[10px] font-bold text-[#00843d] dark:text-emerald-400 hover:underline">Semua Unit &rarr;</a>
                            </div>
                            @php
                                $navUnits = [
                                    ['code' => 'tkit', 'name' => 'KB / TKIT Robbani', 'tag' => 'PAUD', 'sub' => 'Pendidikan Anak Usia Dini'],
                                    ['code' => 'sdit', 'name' => 'SD IT Robbani', 'tag' => 'SD', 'sub' => 'Sekolah Dasar Islam Terpadu'],
                                    ['code' => 'smpit', 'name' => 'SMP IT Robbani', 'tag' => 'SMP', 'sub' => 'Sekolah Menengah Pertama'],
                                    ['code' => 'smait', 'name' => 'SMA IT Plus Robbani', 'tag' => 'SMA', 'sub' => 'Sekolah Menengah Atas'],
                                ];
                            @endphp
                            @foreach($navUnits as $nu)
                                <a href="{{ route('school.unit', $nu['code']) }}" class="block px-4 py-2 text-xs hover:bg-[#00843d] hover:text-white transition rounded-lg mx-1.5 group/item">
                                    <div class="flex items-center justify-between">
                                        <span class="font-bold">{{ $nu['name'] }}</span>
                                        <span class="text-[9px] bg-emerald-100 dark:bg-emerald-950 text-[#00843d] dark:text-emerald-300 group-hover/item:bg-white/20 group-hover/item:text-white px-1.5 py-0.5 rounded font-bold">{{ $nu['tag'] }}</span>
                                    </div>
                                    <span class="text-[10px] text-slate-400 group-hover/item:text-emerald-100 block">{{ $nu['sub'] }}</span>
                                </a>
                            @endforeach
                            <div class="border-t border-gray-100 dark:border-slate-800 mt-1.5 pt-2 px-4">
                                <a href="{{ route('school.unit.index') }}" class="text-xs font-black text-[#00843d] dark:text-emerald-400 hover:underline flex items-center justify-between">
                                    <span>Katalog &amp; Perbandingan Unit</span>
                                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 4. Informasi (Dropdown) --}}
                <div class="relative py-2" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                    <button type="button" @click="open = !open"
                            class="px-3.5 py-2 rounded-xl font-bold inline-flex items-center hover:bg-black/25 hover:text-[#fcd116] transition whitespace-nowrap cursor-pointer {{ $isInfo ? 'bg-black/25 text-[#fcd116] ring-1 ring-amber-400/40' : 'text-white' }}">
                        <span>Informasi</span>
                        <i class="fa-solid fa-chevron-down text-[10px] ml-1.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="open" x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="absolute left-0 top-full pt-1 w-64 z-50">
                        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-800 py-2 text-slate-800 dark:text-slate-100">
                            <a href="{{ route('school.berita') }}" class="flex items-center px-4 py-2.5 text-xs font-semibold hover:bg-[#00843d] hover:text-white transition rounded-lg mx-1.5 group/sub">
                                <i class="fa-solid fa-newspaper w-5 text-[#00843d] dark:text-emerald-400 group-hover/sub:text-white mr-2.5 text-sm"></i>
                                <span>Berita Sekolah</span>
                            </a>
                            <a href="{{ route('school.artikel') }}" class="flex items-center px-4 py-2.5 text-xs font-semibold hover:bg-[#00843d] hover:text-white transition rounded-lg mx-1.5 group/sub">
                                <i class="fa-solid fa-book-open w-5 text-[#00843d] dark:text-emerald-400 group-hover/sub:text-white mr-2.5 text-sm"></i>
                                <span>Artikel Edukasi</span>
                            </a>
                            <div class="border-t border-gray-100 dark:border-slate-800 my-1"></div>
                            <a href="{{ route('school.agenda') }}" class="flex items-center px-4 py-2.5 text-xs font-semibold hover:bg-[#00843d] hover:text-white transition rounded-lg mx-1.5 group/sub">
                                <i class="fa-solid fa-calendar-days w-5 text-amber-500 group-hover/sub:text-white mr-2.5 text-sm"></i>
                                <span>Agenda Kegiatan</span>
                            </a>
                            <a href="{{ route('school.pengumuman') }}" class="flex items-center px-4 py-2.5 text-xs font-semibold hover:bg-[#00843d] hover:text-white transition rounded-lg mx-1.5 group/sub">
                                <i class="fa-solid fa-bullhorn w-5 text-[#00843d] dark:text-emerald-400 group-hover/sub:text-white mr-2.5 text-sm"></i>
                                <span>Pengumuman Resmi</span>
                            </a>
                            <a href="{{ route('school.testimoni') }}" class="flex items-center px-4 py-2.5 text-xs font-semibold hover:bg-[#00843d] hover:text-white transition rounded-lg mx-1.5 group/sub">
                                <i class="fa-solid fa-comments w-5 text-sky-600 group-hover/sub:text-white mr-2.5 text-sm"></i>
                                <span>Testimoni Wali Murid</span>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- 5. Galeri (Dropdown to Dedicated Photo & Video Pages) --}}
                <div class="relative py-2" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                    <button type="button" @click="open = !open"
                            class="px-3.5 py-2 rounded-xl font-bold inline-flex items-center hover:bg-black/25 hover:text-[#fcd116] transition whitespace-nowrap cursor-pointer {{ $isGaleri ? 'bg-black/25 text-[#fcd116] ring-1 ring-amber-400/40' : 'text-white' }}">
                        <span>Galeri</span>
                        <i class="fa-solid fa-chevron-down text-[10px] ml-1.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="open" x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="absolute left-0 top-full pt-1 w-60 z-50">
                        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-800 py-2 text-slate-800 dark:text-slate-100">
                            <a href="{{ route('school.galeri') }}" class="flex items-center px-4 py-2.5 text-xs font-semibold hover:bg-[#00843d] hover:text-white transition rounded-lg mx-1.5 group/sub">
                                <i class="fa-regular fa-images w-5 text-[#00843d] dark:text-emerald-400 group-hover/sub:text-white mr-2.5 text-sm"></i>
                                <span>Galeri Foto Kegiatan</span>
                            </a>
                            <a href="{{ route('school.video') }}" class="flex items-center px-4 py-2.5 text-xs font-semibold hover:bg-[#00843d] hover:text-white transition rounded-lg mx-1.5 group/sub">
                                <i class="fa-brands fa-youtube w-5 text-red-500 group-hover/sub:text-white mr-2.5 text-sm"></i>
                                <span>Galeri Video</span>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- 6. Layanan (Dropdown) --}}
                <div class="relative py-2" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                    <button type="button" @click="open = !open"
                            class="px-3.5 py-2 rounded-xl font-bold inline-flex items-center hover:bg-black/25 hover:text-[#fcd116] transition whitespace-nowrap cursor-pointer {{ $isLayanan ? 'bg-black/25 text-[#fcd116] ring-1 ring-amber-400/40' : 'text-white' }}">
                        <span>Layanan</span>
                        <i class="fa-solid fa-chevron-down text-[10px] ml-1.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="open" x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="absolute right-0 xl:right-auto xl:left-0 top-full pt-1 w-72 z-50">
                        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-800 py-2.5 text-slate-800 dark:text-slate-100">
                            <div class="px-4 py-1.5 bg-emerald-50/90 dark:bg-slate-800 border-b border-gray-100 dark:border-slate-700 flex items-center justify-between mb-1">
                                <span class="text-[11px] font-black text-[#00843d] dark:text-emerald-400 uppercase tracking-wider flex items-center">
                                    <i class="fa-solid fa-handshake-angle mr-1.5 text-amber-500"></i>
                                    Layanan Publik
                                </span>
                                <span class="text-[9px] bg-[#00843d] text-white px-2 py-0.5 rounded-full font-bold uppercase">Online</span>
                            </div>
                            <a href="{{ route('school.layanan.kunjungan') }}" class="block px-4 py-2 text-xs hover:bg-[#00843d] hover:text-white transition rounded-lg mx-1.5 group/item">
                                <div class="flex items-start gap-2.5">
                                    <i class="fa-solid fa-bus text-[#00843d] dark:text-emerald-400 group-hover/item:text-white mt-0.5"></i>
                                    <div>
                                        <span class="font-bold block">Izin Kunjungan Sekolah</span>
                                        <span class="text-[10px] text-slate-400 group-hover/item:text-emerald-100 block">Studi banding &amp; kunjungan dinas</span>
                                    </div>
                                </div>
                            </a>
                            <a href="{{ route('school.layanan.kerjasama') }}" class="block px-4 py-2 text-xs hover:bg-[#00843d] hover:text-white transition rounded-lg mx-1.5 group/item">
                                <div class="flex items-start gap-2.5">
                                    <i class="fa-solid fa-handshake text-[#00843d] dark:text-emerald-400 group-hover/item:text-white mt-0.5"></i>
                                    <div>
                                        <span class="font-bold block">Permohonan Kerja Sama</span>
                                        <span class="text-[10px] text-slate-400 group-hover/item:text-emerald-100 block">Kemitraan &amp; MoU kelembagaan</span>
                                    </div>
                                </div>
                            </a>
                            <a href="{{ route('school.layanan.sewa') }}" class="block px-4 py-2 text-xs hover:bg-[#00843d] hover:text-white transition rounded-lg mx-1.5 group/item">
                                <div class="flex items-start gap-2.5">
                                    <i class="fa-solid fa-building-user text-[#00843d] dark:text-emerald-400 group-hover/item:text-white mt-0.5"></i>
                                    <div>
                                        <span class="font-bold block">Pemanfaatan Sarana</span>
                                        <span class="text-[10px] text-slate-400 group-hover/item:text-emerald-100 block">Aula, lapangan &amp; fasilitas sekolah</span>
                                    </div>
                                </div>
                            </a>
                            <div class="border-t border-gray-100 dark:border-slate-800 my-1.5"></div>
                            <a href="{{ route('school.layanan') }}" class="flex items-center px-4 py-2 text-xs font-semibold hover:bg-[#00843d] hover:text-white transition rounded-lg mx-1.5 group/sub">
                                <i class="fa-solid fa-circle-nodes w-5 text-[#00843d] dark:text-emerald-400 group-hover/sub:text-white mr-2 text-sm"></i>
                                <span>Portal Layanan Terpadu</span>
                            </a>
                            <a href="{{ route('school.espp') }}" class="flex items-center px-4 py-2 text-xs font-semibold hover:bg-[#00843d] hover:text-white transition rounded-lg mx-1.5 group/sub">
                                <i class="fa-solid fa-credit-card w-5 text-amber-500 group-hover/sub:text-white mr-2 text-sm"></i>
                                <span>Cek Tagihan E-SPP (ARSI)</span>
                            </a>
                            <a href="{{ route('school.kontak') }}" class="flex items-center px-4 py-2 text-xs font-semibold hover:bg-[#00843d] hover:text-white transition rounded-lg mx-1.5 group/sub">
                                <i class="fa-solid fa-address-book w-5 text-[#00843d] dark:text-emerald-400 group-hover/sub:text-white mr-2 text-sm"></i>
                                <span>Kontak &amp; Lokasi Sekolah</span>
                            </a>
                        </div>
                    </div>
                </div>
            </nav>

            {{-- RIGHT ACTION BUTTONS (Mirrored from PPRU: Theme Toggle + Gold SPMB + Login) --}}
            <div class="hidden lg:flex items-center space-x-2 xl:space-x-2.5 shrink-0">
                <button @click="darkMode = !darkMode"
                        type="button"
                        aria-label="Ganti mode gelap atau terang"
                        title="Ganti Mode Gelap / Terang"
                        class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition cursor-pointer text-sm border border-white/15">
                    <i class="fa-solid fa-moon text-emerald-100" x-show="!darkMode"></i>
                    <i class="fa-solid fa-sun text-amber-300" x-show="darkMode" x-cloak></i>
                </button>

                <a href="{{ route('school.spmb') }}"
                   class="bg-[#f59e0b] hover:bg-[#d97706] text-slate-950 px-4 xl:px-5 py-2 rounded-full text-xs font-black shadow-md hover:shadow-lg transition flex items-center space-x-1.5 transform hover:scale-105 whitespace-nowrap">
                    <i class="fa-solid fa-graduation-cap text-xs"></i>
                    <span>SPMB</span>
                </a>

                <a href="{{ route('login') }}"
                   class="text-white/95 hover:text-[#fcd116] px-3 py-1.5 text-xs font-bold transition flex items-center space-x-1.5 rounded-xl hover:bg-black/20 whitespace-nowrap">
                    <i class="fa-solid fa-lock text-[11px]"></i>
                    <span>Login</span>
                </a>
            </div>

            {{-- MOBILE TOP RIGHT --}}
            <div class="flex lg:hidden items-center space-x-1.5 shrink-0">
                <button @click="darkMode = !darkMode"
                        type="button"
                        aria-label="Ganti mode gelap atau terang"
                        class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer transition">
                    <i class="fa-solid fa-moon text-emerald-100 text-sm" x-show="!darkMode"></i>
                    <i class="fa-solid fa-sun text-amber-300 text-sm" x-show="darkMode" x-cloak></i>
                </button>
                <button @click="mobileMenuOpen = !mobileMenuOpen"
                        type="button"
                        aria-label="Buka Menu Navigasi"
                        class="text-white hover:text-[#fcd116] p-2 rounded-lg min-w-[42px] min-h-[42px] flex items-center justify-center cursor-pointer">
                    <i class="fa-solid fa-bars text-xl" x-show="!mobileMenuOpen"></i>
                    <i class="fa-solid fa-xmark text-xl" x-show="mobileMenuOpen" x-cloak></i>
                </button>
            </div>
        </div>
    </div>

    {{-- MOBILE MENU DRAWER (Mirrored from PPRU) --}}
    <div x-show="mobileMenuOpen" x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         @click.away="mobileMenuOpen = false"
         class="lg:hidden bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 border-t-2 border-[#f59e0b] px-5 pt-4 pb-6 space-y-2 shadow-2xl max-h-[82vh] overflow-y-auto">

        <form action="{{ route('school.berita') }}" method="GET" class="relative mb-3">
            <input type="text" name="q" placeholder="Cari berita &amp; informasi sekolah..." aria-label="Cari berita" value="{{ request('q') }}"
                   class="w-full bg-slate-100 dark:bg-slate-800 text-xs text-slate-800 dark:text-slate-100 rounded-full pl-9 pr-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#00843d] border border-slate-200 dark:border-slate-700">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-slate-400 text-xs"></i>
        </form>

        <a @click="mobileMenuOpen = false" href="{{ route('home') }}" class="flex items-center px-3.5 py-2.5 rounded-xl font-bold text-sm {{ $isHome ? 'bg-emerald-50 dark:bg-slate-800 text-[#00843d] dark:text-emerald-400' : 'hover:bg-slate-100 dark:hover:bg-slate-800' }}">
            <i class="fa-solid fa-house w-5 mr-2 text-[#00843d] dark:text-emerald-400"></i>
            <span>Beranda</span>
        </a>

        <details class="group">
            <summary class="flex justify-between items-center px-3.5 py-2.5 rounded-xl font-bold text-sm hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer list-none">
                <span><i class="fa-solid fa-landmark-dome w-5 mr-2 text-[#00843d] dark:text-emerald-400"></i> Profil Yayasan</span>
                <i class="fa-solid fa-chevron-down text-xs group-open:rotate-180 transition"></i>
            </summary>
            <div class="pl-8 pt-1 pb-1 space-y-1 text-xs font-semibold">
                <a @click="mobileMenuOpen = false" href="{{ route('school.sambutan') }}" class="block py-2 hover:text-[#00843d]">Sambutan Ketua Yayasan</a>
                <a @click="mobileMenuOpen = false" href="{{ route('school.profil') }}" class="block py-2 hover:text-[#00843d]">Profil Singkat Yayasan</a>
                <a @click="mobileMenuOpen = false" href="{{ route('school.visi-misi') }}" class="block py-2 hover:text-[#00843d]">Visi, Misi &amp; 5 Pilar</a>
                <a @click="mobileMenuOpen = false" href="{{ route('school.sejarah') }}" class="block py-2 hover:text-[#00843d]">Sejarah SIT Robbani</a>
                <a @click="mobileMenuOpen = false" href="{{ route('school.pimpinan') }}" class="block py-2 hover:text-[#00843d]">Pimpinan &amp; Kepala Unit</a>
                <a @click="mobileMenuOpen = false" href="{{ route('school.fasilitas') }}" class="block py-2 hover:text-[#00843d]">Sarana &amp; Fasilitas</a>
            </div>
        </details>

        <details class="group">
            <summary class="flex justify-between items-center px-3.5 py-2.5 rounded-xl font-bold text-sm hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer list-none">
                <span><i class="fa-solid fa-school w-5 mr-2 text-[#00843d] dark:text-emerald-400"></i> Unit Sekolah</span>
                <i class="fa-solid fa-chevron-down text-xs group-open:rotate-180 transition"></i>
            </summary>
            <div class="pl-8 pt-1 pb-1 space-y-1 text-xs font-semibold">
                <a @click="mobileMenuOpen = false" href="{{ route('school.unit.index') }}" class="block py-2 font-bold text-[#00843d] dark:text-emerald-400">Katalog Semua Unit</a>
                <a @click="mobileMenuOpen = false" href="{{ route('school.unit', 'tkit') }}" class="block py-2 hover:text-[#00843d]">KB / TKIT Robbani</a>
                <a @click="mobileMenuOpen = false" href="{{ route('school.unit', 'sdit') }}" class="block py-2 hover:text-[#00843d]">SD IT Robbani</a>
                <a @click="mobileMenuOpen = false" href="{{ route('school.unit', 'smpit') }}" class="block py-2 hover:text-[#00843d]">SMP IT Robbani</a>
                <a @click="mobileMenuOpen = false" href="{{ route('school.unit', 'smait') }}" class="block py-2 hover:text-[#00843d]">SMA IT Plus Robbani</a>
            </div>
        </details>

        <details class="group">
            <summary class="flex justify-between items-center px-3.5 py-2.5 rounded-xl font-bold text-sm hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer list-none">
                <span><i class="fa-solid fa-newspaper w-5 mr-2 text-[#00843d] dark:text-emerald-400"></i> Informasi</span>
                <i class="fa-solid fa-chevron-down text-xs group-open:rotate-180 transition"></i>
            </summary>
            <div class="pl-8 pt-1 pb-1 space-y-1 text-xs font-semibold">
                <a @click="mobileMenuOpen = false" href="{{ route('school.berita') }}" class="block py-2 hover:text-[#00843d]">Berita Sekolah</a>
                <a @click="mobileMenuOpen = false" href="{{ route('school.artikel') }}" class="block py-2 hover:text-[#00843d]">Artikel Edukasi</a>
                <a @click="mobileMenuOpen = false" href="{{ route('school.agenda') }}" class="block py-2 hover:text-[#00843d]">Agenda Kegiatan</a>
                <a @click="mobileMenuOpen = false" href="{{ route('school.pengumuman') }}" class="block py-2 hover:text-[#00843d]">Pengumuman Resmi</a>
                <a @click="mobileMenuOpen = false" href="{{ route('school.testimoni') }}" class="block py-2 hover:text-[#00843d]">Testimoni Wali Murid</a>
            </div>
        </details>

        <details class="group">
            <summary class="flex justify-between items-center px-3.5 py-2.5 rounded-xl font-bold text-sm hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer list-none">
                <span><i class="fa-regular fa-images w-5 mr-2 text-[#00843d] dark:text-emerald-400"></i> Galeri</span>
                <i class="fa-solid fa-chevron-down text-xs group-open:rotate-180 transition"></i>
            </summary>
            <div class="pl-8 pt-1 pb-1 space-y-1 text-xs font-semibold">
                <a @click="mobileMenuOpen = false" href="{{ route('school.galeri') }}" class="block py-2 hover:text-[#00843d]">Galeri Foto Kegiatan</a>
                <a @click="mobileMenuOpen = false" href="{{ route('school.video') }}" class="block py-2 hover:text-[#00843d]">Galeri Video</a>
            </div>
        </details>

        <details class="group">
            <summary class="flex justify-between items-center px-3.5 py-2.5 rounded-xl font-bold text-sm hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer list-none">
                <span><i class="fa-solid fa-handshake-angle w-5 mr-2 text-[#00843d] dark:text-emerald-400"></i> Layanan</span>
                <i class="fa-solid fa-chevron-down text-xs group-open:rotate-180 transition"></i>
            </summary>
            <div class="pl-8 pt-1 pb-1 space-y-1 text-xs font-semibold">
                <a @click="mobileMenuOpen = false" href="{{ route('school.layanan') }}" class="block py-2 font-bold text-[#00843d] dark:text-emerald-400">Portal Layanan Terpadu</a>
                <a @click="mobileMenuOpen = false" href="{{ route('school.layanan.kunjungan') }}" class="block py-2 hover:text-[#00843d]">Izin Kunjungan Sekolah</a>
                <a @click="mobileMenuOpen = false" href="{{ route('school.layanan.kerjasama') }}" class="block py-2 hover:text-[#00843d]">Permohonan Kerja Sama</a>
                <a @click="mobileMenuOpen = false" href="{{ route('school.layanan.sewa') }}" class="block py-2 hover:text-[#00843d]">Pemanfaatan Sarana</a>
                <a @click="mobileMenuOpen = false" href="{{ route('school.espp') }}" class="block py-2 hover:text-[#00843d]">Cek Tagihan E-SPP</a>
                <a @click="mobileMenuOpen = false" href="{{ route('school.kontak') }}" class="block py-2 hover:text-[#00843d]">Kontak &amp; Lokasi</a>
            </div>
        </details>

        <div class="pt-3 mt-2 border-t border-slate-200 dark:border-slate-800 grid grid-cols-2 gap-2.5">
            <a @click="mobileMenuOpen = false" href="{{ route('school.spmb') }}" class="py-2.5 text-center rounded-xl bg-[#f59e0b] hover:bg-[#d97706] text-slate-950 font-black text-xs shadow flex items-center justify-center gap-1.5">
                <i class="fa-solid fa-graduation-cap"></i>
                <span>SPMB Online</span>
            </a>
            <a @click="mobileMenuOpen = false" href="{{ route('login') }}" class="py-2.5 text-center rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-100 font-bold text-xs border border-slate-200 dark:border-slate-700 flex items-center justify-center gap-1.5">
                <i class="fa-solid fa-lock text-[#00843d] dark:text-emerald-400"></i>
                <span>Login Portal</span>
            </a>
        </div>
    </div>
</header>
