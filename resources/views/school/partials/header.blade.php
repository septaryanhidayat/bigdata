<!-- TOP ANNOUNCEMENT MINI BAR (DESKTOP) -->
<div class="hidden sm:block bg-[#022c22] dark:bg-slate-950 text-white py-2 text-xs font-medium relative z-50 border-b border-emerald-900/60 dark:border-slate-800">
    <div class="max-w-6xl mx-auto px-5 sm:px-8 lg:px-12 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3 text-emerald-100">
            <span class="inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[15px] text-amber-400">campaign</span>
                <span>SPMB Online 2026/2027 Telah Dibuka</span>
            </span>
            <a href="{{ route('school.spmb') }}" class="underline font-bold text-amber-300 hover:text-amber-200 transition-colors">Daftar Sekarang &rarr;</a>
        </div>
        <div class="flex items-center gap-4 text-xs shrink-0">
            <a href="https://wa.me/62811747472" target="_blank" rel="noopener" class="text-emerald-100 hover:text-amber-300 transition-colors inline-flex items-center gap-1.5 font-medium">
                <span class="material-symbols-outlined text-[15px] text-amber-300">call</span>
                <span>Hotline: 0811-747-472</span>
            </a>
            <span class="text-white/25">|</span>
            <a href="{{ route('login') }}" class="text-white hover:text-amber-300 transition-colors inline-flex items-center gap-1.5 font-semibold">
                <span class="material-symbols-outlined text-[15px] text-amber-300">lock</span>
                <span>Login Portal</span>
            </a>
        </div>
    </div>
</div>

<!-- MAIN NAVIGATION BAR -->
<nav class="bg-white/95 dark:bg-slate-900/95 backdrop-blur-md border-b border-slate-200/80 dark:border-slate-800 sticky top-0 left-0 w-full z-40 h-16 sm:h-[72px] shadow-xs transition-all">
    <div class="max-w-6xl mx-auto px-5 sm:px-8 lg:px-12 h-full flex justify-between items-center gap-4">

        <!-- Logo Kiri Atas -->
        <div class="flex items-center shrink-0">
            <a href="{{ route('home') }}" class="flex items-center shrink-0" title="SIT Robbani Ogan Ilir">
                <img alt="SIT Robbani Logo" width="150" height="38" fetchpriority="high" class="h-8 sm:h-9 max-h-9 w-auto object-contain dark:hidden" src="{{ $settings['logo_light'] ?? '/images/logo-robbani-official.png' }}" onerror="this.onerror=null; this.src='/images/logo-robbani-official.png';">
                <img alt="SIT Robbani Logo" width="150" height="38" fetchpriority="high" class="h-8 sm:h-9 max-h-9 w-auto object-contain hidden dark:block" src="{{ $settings['logo_dark'] ?? '/images/logo robbani dark.png' }}" onerror="this.onerror=null; this.src='/images/logo-robbani-official.png';">
            </a>
        </div>

        <!-- Desktop Menu -->
        <div class="hidden lg:flex space-x-1 items-center font-bold text-xs text-slate-700 dark:text-slate-200">
            @php
                $currentUrl = url()->current();
            @endphp

            <a class="px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('home') || $currentUrl === route('home') ? 'text-emerald-800 dark:text-amber-300 bg-emerald-50 dark:bg-slate-800 font-extrabold' : 'hover:text-emerald-700 dark:hover:text-amber-300 hover:bg-slate-50 dark:hover:bg-slate-800/70' }}" href="{{ route('home') }}">
                Beranda
            </a>

            <a class="px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('school.profil*') || str_contains($currentUrl, '/profil') ? 'text-emerald-800 dark:text-amber-300 bg-emerald-50 dark:bg-slate-800 font-extrabold' : 'hover:text-emerald-700 dark:hover:text-amber-300 hover:bg-slate-50 dark:hover:bg-slate-800/70' }}" href="{{ route('school.profil') }}">
                Profil
            </a>

            <!-- Dropdown Unit Sekolah -->
            <div class="relative" x-data="{ unitOpen: false }" @mouseenter="unitOpen = true" @mouseleave="unitOpen = false">
                <button type="button" @click="unitOpen = !unitOpen" class="px-3 py-2 rounded-xl transition-colors inline-flex items-center gap-1 font-bold cursor-pointer {{ request()->routeIs('school.unit*') || str_contains($currentUrl, '/unit/') ? 'text-emerald-800 dark:text-amber-300 bg-emerald-50 dark:bg-slate-800 font-extrabold' : 'hover:text-emerald-700 dark:hover:text-amber-300 hover:bg-slate-50 dark:hover:bg-slate-800/70' }}">
                    <span>Unit Sekolah</span>
                    <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="unitOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="unitOpen" x-cloak
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 translate-y-1"
                     class="absolute top-full left-0 mt-1.5 w-64 rounded-2xl bg-white dark:bg-slate-900 shadow-2xl border border-slate-200/80 dark:border-slate-800 p-2 z-50">
                    <a href="{{ route('school.unit', 'tkit') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-emerald-50 dark:hover:bg-slate-800 hover:text-emerald-800 dark:hover:text-amber-300 transition-colors">
                        <span class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-slate-800 text-emerald-700 dark:text-emerald-400 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[18px]">child_care</span>
                        </span>
                        <div>
                            <span class="block font-bold">KB / TKIT Robbani</span>
                            <span class="text-[10px] text-slate-400 font-normal">Pendidikan Anak Usia Dini</span>
                        </div>
                    </a>
                    <a href="{{ route('school.unit', 'sdit') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-emerald-50 dark:hover:bg-slate-800 hover:text-emerald-800 dark:hover:text-amber-300 transition-colors">
                        <span class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-slate-800 text-amber-700 dark:text-amber-400 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[18px]">school</span>
                        </span>
                        <div>
                            <span class="block font-bold">SDIT Robbani</span>
                            <span class="text-[10px] text-slate-400 font-normal">Sekolah Dasar Islam Terpadu</span>
                        </div>
                    </a>
                    <a href="{{ route('school.unit', 'smpit') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-emerald-50 dark:hover:bg-slate-800 hover:text-emerald-800 dark:hover:text-amber-300 transition-colors">
                        <span class="w-8 h-8 rounded-lg bg-sky-50 dark:bg-slate-800 text-sky-700 dark:text-sky-400 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[18px]">menu_book</span>
                        </span>
                        <div>
                            <span class="block font-bold">SMPIT Robbani</span>
                            <span class="text-[10px] text-slate-400 font-normal">Sekolah Menengah Pertama</span>
                        </div>
                    </a>
                    <a href="{{ route('school.unit', 'smait') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-emerald-50 dark:hover:bg-slate-800 hover:text-emerald-800 dark:hover:text-amber-300 transition-colors">
                        <span class="w-8 h-8 rounded-lg bg-indigo-50 dark:bg-slate-800 text-indigo-700 dark:text-indigo-400 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[18px]">account_balance</span>
                        </span>
                        <div>
                            <span class="block font-bold">SMAIT Robbani</span>
                            <span class="text-[10px] text-slate-400 font-normal">Sekolah Menengah Atas</span>
                        </div>
                    </a>
                    <div class="border-t border-slate-100 dark:border-slate-800 mt-1 pt-1.5">
                        <a href="{{ url('/#unit-sekolah') }}" class="flex items-center justify-between px-3 py-1.5 rounded-lg text-[11px] font-bold text-emerald-700 dark:text-amber-300 hover:bg-emerald-50 dark:hover:bg-slate-800 transition-colors">
                            <span>Lihat Semua Unit</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

            <a class="px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('school.layanan*') || str_contains($currentUrl, '/layanan') ? 'text-emerald-800 dark:text-amber-300 bg-emerald-50 dark:bg-slate-800 font-extrabold' : 'hover:text-emerald-700 dark:hover:text-amber-300 hover:bg-slate-50 dark:hover:bg-slate-800/70' }}" href="{{ route('school.layanan') }}">
                Layanan
            </a>

            <a class="px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('school.fasilitas*') || str_contains($currentUrl, '/fasilitas') ? 'text-emerald-800 dark:text-amber-300 bg-emerald-50 dark:bg-slate-800 font-extrabold' : 'hover:text-emerald-700 dark:hover:text-amber-300 hover:bg-slate-50 dark:hover:bg-slate-800/70' }}" href="{{ route('school.fasilitas') }}">
                Fasilitas
            </a>

            <a class="px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('school.berita*') || str_contains($currentUrl, '/berita') ? 'text-emerald-800 dark:text-amber-300 bg-emerald-50 dark:bg-slate-800 font-extrabold' : 'hover:text-emerald-700 dark:hover:text-amber-300 hover:bg-slate-50 dark:hover:bg-slate-800/70' }}" href="{{ route('school.berita') }}">
                Berita
            </a>

            <a class="px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('school.artikel*') || str_contains($currentUrl, '/artikel') ? 'text-emerald-800 dark:text-amber-300 bg-emerald-50 dark:bg-slate-800 font-extrabold' : 'hover:text-emerald-700 dark:hover:text-amber-300 hover:bg-slate-50 dark:hover:bg-slate-800/70' }}" href="{{ route('school.artikel') }}">
                Artikel
            </a>

            <a class="px-3 py-2 rounded-xl transition-colors hover:text-emerald-700 dark:hover:text-amber-300 hover:bg-slate-50 dark:hover:bg-slate-800/70" href="{{ url('/#galeri-sekolah') }}">
                Galeri
            </a>
        </div>

        <!-- Tombol Aksi Kanan -->
        <div class="flex items-center gap-2 shrink-0">
            <button @click="darkMode = !darkMode"
                    type="button"
                    aria-label="Ganti Mode Gelap / Terang"
                    title="Ganti Mode Gelap / Terang"
                    class="w-9 h-9 rounded-full flex items-center justify-center border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-amber-400 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors cursor-pointer shrink-0">
                <span class="material-symbols-outlined text-[18px]" x-show="!darkMode">dark_mode</span>
                <span class="material-symbols-outlined text-[18px]" x-show="darkMode" x-cloak>light_mode</span>
            </button>

            <a class="px-4 sm:px-5 py-2 bg-gradient-to-r from-amber-400 via-amber-500 to-amber-600 hover:brightness-105 text-slate-950 font-black text-xs uppercase tracking-wider rounded-full transition-all flex items-center gap-1.5 shadow-md whitespace-nowrap shrink-0" href="{{ route('school.spmb') }}" title="Pendaftaran SPMB Online">
                <span>SPMB</span>
                <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
            </a>

            <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" aria-label="Buka Menu Navigasi Mobile" class="lg:hidden p-2 rounded-xl text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors shrink-0">
                <span class="material-symbols-outlined text-[20px]" x-show="!mobileMenuOpen">menu</span>
                <span class="material-symbols-outlined text-[20px]" x-show="mobileMenuOpen" x-cloak>close</span>
            </button>
        </div>
    </div>
</nav>

<!-- Mobile Menu Drawer -->
<div x-show="mobileMenuOpen" x-cloak @click.away="mobileMenuOpen = false" class="lg:hidden fixed inset-x-4 top-20 z-50 bg-white/98 dark:bg-slate-900/98 backdrop-blur-xl border border-slate-200 dark:border-slate-800 p-4 rounded-2xl space-y-1 shadow-2xl max-h-[85vh] overflow-y-auto" x-data="{ mobileUnitOpen: false }">
    <div class="p-2.5 rounded-xl bg-[#004532] text-center text-white mb-2">
        <span class="text-[9px] font-bold uppercase text-amber-300 tracking-widest block">Tagline Resmi Sekolah</span>
        <div class="text-[11px] font-extrabold tracking-wide mt-0.5 text-white flex items-center justify-center gap-2">
            <span>Mandiri</span>
            <span class="text-white/40">•</span>
            <span>Pinter Ngaji</span>
            <span class="text-white/40">•</span>
            <span>Jago IT</span>
        </div>
    </div>

    <a @click="mobileMenuOpen = false" href="{{ route('home') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl font-bold text-xs {{ request()->routeIs('home') ? 'bg-emerald-700 text-white' : 'text-slate-800 dark:text-slate-100 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
        <span class="flex items-center gap-2.5">
            <span class="material-symbols-outlined text-[18px]">home</span>
            <span>Beranda Utama</span>
        </span>
        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
    </a>

    <a @click="mobileMenuOpen = false" href="{{ route('school.profil') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl font-bold text-xs {{ request()->routeIs('school.profil*') ? 'bg-emerald-700 text-white' : 'text-slate-800 dark:text-slate-100 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
        <span class="flex items-center gap-2.5">
            <span class="material-symbols-outlined text-[18px]">account_balance</span>
            <span>Profil Yayasan</span>
        </span>
        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
    </a>

    <div class="rounded-xl border border-slate-200 dark:border-slate-800 overflow-hidden">
        <button type="button" @click="mobileUnitOpen = !mobileUnitOpen" class="w-full flex items-center justify-between px-3.5 py-2.5 font-bold text-xs text-slate-800 dark:text-slate-100 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
            <span class="flex items-center gap-2.5">
                <span class="material-symbols-outlined text-[18px]">school</span>
                <span>4 Unit Pendidikan</span>
            </span>
            <span class="material-symbols-outlined text-[16px] transition-transform" :class="mobileUnitOpen ? 'rotate-180' : ''">expand_more</span>
        </button>
        <div x-show="mobileUnitOpen" x-cloak class="bg-slate-50 dark:bg-slate-950/60 p-2 space-y-1 border-t border-slate-200 dark:border-slate-800">
            <a @click="mobileMenuOpen = false" href="{{ route('school.unit', 'tkit') }}" class="flex items-center justify-between px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-300 hover:text-emerald-700">
                <span>KB / TKIT Robbani</span>
                <span class="text-[10px] text-slate-400">PAUD</span>
            </a>
            <a @click="mobileMenuOpen = false" href="{{ route('school.unit', 'sdit') }}" class="flex items-center justify-between px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-300 hover:text-emerald-700">
                <span>SDIT Robbani</span>
                <span class="text-[10px] text-slate-400">SD</span>
            </a>
            <a @click="mobileMenuOpen = false" href="{{ route('school.unit', 'smpit') }}" class="flex items-center justify-between px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-300 hover:text-emerald-700">
                <span>SMPIT Robbani</span>
                <span class="text-[10px] text-slate-400">SMP</span>
            </a>
            <a @click="mobileMenuOpen = false" href="{{ route('school.unit', 'smait') }}" class="flex items-center justify-between px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-300 hover:text-emerald-700">
                <span>SMAIT Robbani</span>
                <span class="text-[10px] text-slate-400">SMA</span>
            </a>
        </div>
    </div>

    <a @click="mobileMenuOpen = false" href="{{ route('school.layanan') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl font-bold text-xs {{ request()->routeIs('school.layanan*') ? 'bg-emerald-700 text-white' : 'text-slate-800 dark:text-slate-100 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
        <span class="flex items-center gap-2.5">
            <span class="material-symbols-outlined text-[18px]">support_agent</span>
            <span>Layanan Publik Terpadu</span>
        </span>
        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
    </a>

    <a @click="mobileMenuOpen = false" href="{{ route('school.fasilitas') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl font-bold text-xs {{ request()->routeIs('school.fasilitas*') ? 'bg-emerald-700 text-white' : 'text-slate-800 dark:text-slate-100 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
        <span class="flex items-center gap-2.5">
            <span class="material-symbols-outlined text-[18px]">apartment</span>
            <span>Fasilitas Sekolah</span>
        </span>
        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
    </a>

    <a @click="mobileMenuOpen = false" href="{{ route('school.berita') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl font-bold text-xs {{ request()->routeIs('school.berita*') ? 'bg-emerald-700 text-white' : 'text-slate-800 dark:text-slate-100 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
        <span class="flex items-center gap-2.5">
            <span class="material-symbols-outlined text-[18px]">newspaper</span>
            <span>Berita Kampus</span>
        </span>
        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
    </a>

    <a @click="mobileMenuOpen = false" href="{{ route('school.artikel') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl font-bold text-xs {{ request()->routeIs('school.artikel*') ? 'bg-emerald-700 text-white' : 'text-slate-800 dark:text-slate-100 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
        <span class="flex items-center gap-2.5">
            <span class="material-symbols-outlined text-[18px]">menu_book</span>
            <span>Artikel Edukasi</span>
        </span>
        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
    </a>

    <a @click="mobileMenuOpen = false" href="{{ url('/#galeri-sekolah') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl font-bold text-xs text-slate-800 dark:text-slate-100 hover:bg-slate-100 dark:hover:bg-slate-800">
        <span class="flex items-center gap-2.5">
            <span class="material-symbols-outlined text-[18px]">photo_library</span>
            <span>Galeri Dokumentasi</span>
        </span>
        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
    </a>

    <div class="pt-2 border-t border-slate-200 dark:border-slate-800 flex flex-col gap-2">
        <button type="button" @click="darkMode = !darkMode" class="w-full py-2.5 px-3.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-100 font-bold text-xs border border-slate-200 dark:border-slate-700 flex items-center justify-between cursor-pointer">
            <span class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]" x-show="!darkMode">dark_mode</span>
                <span class="material-symbols-outlined text-[18px]" x-show="darkMode" x-cloak>light_mode</span>
                <span x-text="darkMode ? 'Mode Terang' : 'Mode Gelap'"></span>
            </span>
            <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-slate-200 dark:bg-slate-700" x-text="darkMode ? 'DARK' : 'LIGHT'"></span>
        </button>
        <a href="{{ route('school.spmb') }}" class="w-full py-2.5 text-center rounded-xl bg-gradient-to-r from-amber-400 to-amber-500 text-slate-950 font-black text-xs shadow flex items-center justify-center gap-1.5">
            <span>Pendaftaran SPMB Online</span>
            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
        </a>
        <a href="{{ route('admin.dashboard') }}" class="w-full py-2.5 text-center rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-200 font-bold text-xs border border-slate-200 dark:border-slate-700 flex items-center justify-center gap-1.5">
            <span class="material-symbols-outlined text-[16px] text-emerald-700 dark:text-amber-400">lock</span>
            <span>Portal Login Guru &amp; Admin</span>
        </a>
    </div>
</div>
