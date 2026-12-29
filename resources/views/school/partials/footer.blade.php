@php
    $footerPhone = $settings['contact_phone'] ?? '0811-747-472';
    $footerPhoneDigits = preg_replace('/[^0-9]/', '', $footerPhone);
    $footerWaRaw = preg_replace('/[^0-9]/', '', $settings['contact_whatsapp'] ?? '');
    $footerWaDigits = !empty($footerWaRaw)
        ? (str_starts_with($footerWaRaw, '0') ? ('62' . substr($footerWaRaw, 1)) : $footerWaRaw)
        : (str_starts_with($footerPhoneDigits, '0') ? ('62' . substr($footerPhoneDigits, 1)) : ($footerPhoneDigits ?: '62811747472'));
    $footerEmail = $settings['contact_email'] ?? 'info@sitrobbani.sch.id';
    $footerAddress = $settings['contact_address'] ?? 'KPA SIT Robbani: Jl. Sarjana Blok A.25, Timbangan, Indralaya, Kab. Ogan Ilir, Sumatera Selatan';
    $footerYt = $settings['social_youtube'] ?? 'https://www.youtube.com/@sitrobbanioganilir8496';
    $footerIg = $settings['social_instagram'] ?? 'https://instagram.com/sitrobbani';
    $footerFb = $settings['social_facebook'] ?? 'https://facebook.com/sitrobbani';
    $footerTt = $settings['social_tiktok'] ?? '';
@endphp

{{-- UNIFIED PPRU-STYLE INSTITUTIONAL FOOTER --}}
<footer class="bg-[#0b131f] text-white pt-10 sm:pt-14 pb-8 border-t-4 border-[#f59e0b] relative z-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- 1. INFORMATION / SPMB CALLOUT BAR (Mirrored from PPRU) --}}
        <div class="bg-gradient-to-r from-[#006830] via-[#00843d] to-[#044c23] rounded-3xl px-6 sm:px-10 py-6 sm:py-7 mb-12 shadow-2xl flex flex-col md:flex-row items-center justify-between gap-5 text-center md:text-left border border-emerald-500/40">
            <div>
                <span class="text-xs uppercase tracking-wider text-[#fcd116] font-extrabold block mb-1">Penerimaan Murid Baru 2026/2027</span>
                <h2 class="text-xl sm:text-2xl font-black text-white tracking-tight">Bergabunglah Bersama Keluarga Besar SIT Robbani</h2>
                <p class="text-xs text-emerald-100 font-light mt-1">Pendaftaran online dibuka untuk jenjang KB/TKIT, SD IT, SMP IT, dan SMA IT Plus Robbani Ogan Ilir.</p>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-3 shrink-0">
                <a href="{{ route('school.spmb') }}" class="bg-[#f59e0b] hover:bg-[#d97706] text-slate-950 font-black text-xs sm:text-sm px-6 py-3 rounded-full shadow-lg transition inline-flex items-center space-x-2">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <span>Daftar SPMB</span>
                </a>
                <a href="{{ route('school.kontak') }}" class="bg-white/15 hover:bg-white/25 text-white font-bold text-xs sm:text-sm px-5 py-3 rounded-full border border-white/25 transition inline-flex items-center space-x-2">
                    <i class="fa-solid fa-phone"></i>
                    <span>Hubungi Kami</span>
                </a>
            </div>
        </div>

        {{-- 2. MAIN FOOTER GRID (4 Columns) --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-10 items-start text-center md:text-left">

            {{-- Col 1: Identitas Resmi (4 cols) --}}
            <div class="lg:col-span-4 space-y-4 flex flex-col items-center md:items-start">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    <img alt="SIT Robbani Logo" width="180" height="48" loading="lazy"
                         class="h-11 sm:h-12 w-auto object-contain"
                         src="{{ $settings['logo_dark'] ?? ($settings['logo_light'] ?? '/images/logo-robbani-official.png') }}"
                         onerror="this.onerror=null; this.src='/images/logo-robbani-official.png';">
                </a>
                <div class="inline-flex flex-wrap items-center justify-center md:justify-start gap-2 px-3.5 py-1.5 rounded-xl bg-slate-900/90 border border-amber-400/35 text-[10px] font-extrabold uppercase tracking-wider">
                    <span class="text-cyan-400">Jago IT</span>
                    <span class="text-slate-600">•</span>
                    <span class="text-amber-400">Mandiri</span>
                    <span class="text-slate-600">•</span>
                    <span class="text-emerald-400">Pinter Ngaji</span>
                </div>
                <p class="text-xs text-gray-300 font-light leading-relaxed max-w-sm">
                    {{ $settings['school_name'] ?? 'Yayasan Generasi Robbani Sumatera Selatan' }} - Menyelenggarakan pendidikan Islam terpadu yang memadukan kurikulum nasional, kekhasan JSIT, tahfidz Al-Qur'an, dan literasi digital di Ogan Ilir.
                </p>
                <div class="pt-1 flex flex-col items-center md:items-start">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-400 block mb-2.5">Media Sosial Resmi:</span>
                    <div class="flex flex-wrap items-center justify-center md:justify-start gap-2.5">
                        @if(!empty($footerYt))
                        <a href="{{ $footerYt }}" target="_blank" rel="noopener" class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#ff0000] text-white flex items-center justify-center transition hover:scale-110" aria-label="YouTube">
                            <i class="fa-brands fa-youtube text-sm"></i>
                        </a>
                        @endif
                        @if(!empty($footerIg))
                        <a href="{{ $footerIg }}" target="_blank" rel="noopener" class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#e1306c] text-white flex items-center justify-center transition hover:scale-110" aria-label="Instagram">
                            <i class="fa-brands fa-instagram text-sm"></i>
                        </a>
                        @endif
                        @if(!empty($footerFb))
                        <a href="{{ $footerFb }}" target="_blank" rel="noopener" class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#1877f2] text-white flex items-center justify-center transition hover:scale-110" aria-label="Facebook">
                            <i class="fa-brands fa-facebook-f text-sm"></i>
                        </a>
                        @endif
                        @if(!empty($footerTt))
                        <a href="{{ $footerTt }}" target="_blank" rel="noopener" class="w-9 h-9 rounded-full bg-white/10 hover:bg-black text-white flex items-center justify-center transition hover:scale-110" aria-label="TikTok">
                            <i class="fa-brands fa-tiktok text-sm"></i>
                        </a>
                        @endif
                        <a href="https://wa.me/{{ $footerWaDigits }}" target="_blank" rel="noopener" class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#25d366] text-white flex items-center justify-center transition hover:scale-110" aria-label="WhatsApp">
                            <i class="fa-brands fa-whatsapp text-sm"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Col 2: Unit Pendidikan (3 cols) --}}
            <div class="lg:col-span-3 space-y-3 flex flex-col items-center md:items-start w-full">
                <h3 class="font-extrabold text-[#f59e0b] text-sm uppercase tracking-wider flex items-center justify-center md:justify-start gap-2 border-b border-gray-800 pb-2 w-full">
                    <i class="fa-solid fa-building-columns text-xs"></i>
                    <span>Unit Pendidikan</span>
                </h3>
                <ul class="space-y-2.5 text-xs text-gray-300 w-full">
                    <li><a href="{{ route('school.unit', 'tkit') }}" class="hover:text-[#fcd116] transition inline-flex items-center"><i class="fa-solid fa-angle-right text-[10px] text-emerald-500 mr-2"></i>KB / TKIT Robbani</a></li>
                    <li><a href="{{ route('school.unit', 'sdit') }}" class="hover:text-[#fcd116] transition inline-flex items-center"><i class="fa-solid fa-angle-right text-[10px] text-emerald-500 mr-2"></i>SD IT Robbani</a></li>
                    <li><a href="{{ route('school.unit', 'smpit') }}" class="hover:text-[#fcd116] transition inline-flex items-center"><i class="fa-solid fa-angle-right text-[10px] text-emerald-500 mr-2"></i>SMP IT Robbani</a></li>
                    <li><a href="{{ route('school.unit', 'smait') }}" class="hover:text-[#fcd116] transition inline-flex items-center"><i class="fa-solid fa-angle-right text-[10px] text-emerald-500 mr-2"></i>SMA IT Plus Robbani</a></li>
                    <li class="pt-1"><a href="{{ route('school.unit.index') }}" class="font-bold text-[#f59e0b] hover:underline">Katalog Seluruh Unit &rarr;</a></li>
                </ul>
            </div>

            {{-- Col 3: Tautan Cepat (2 cols) --}}
            <div class="lg:col-span-2 space-y-3 flex flex-col items-center md:items-start w-full">
                <h3 class="font-extrabold text-[#f59e0b] text-sm uppercase tracking-wider flex items-center justify-center md:justify-start gap-2 border-b border-gray-800 pb-2 w-full">
                    <i class="fa-solid fa-link text-xs"></i>
                    <span>Tautan Cepat</span>
                </h3>
                <ul class="space-y-2 text-xs text-gray-300 w-full">
                    <li><a href="{{ route('school.profil') }}" class="hover:text-[#fcd116] transition block">Profil Yayasan</a></li>
                    <li><a href="{{ route('school.visi-misi') }}" class="hover:text-[#fcd116] transition block">Visi &amp; Misi</a></li>
                    <li><a href="{{ route('school.fasilitas') }}" class="hover:text-[#fcd116] transition block">Sarana &amp; Fasilitas</a></li>
                    <li><a href="{{ route('school.berita') }}" class="hover:text-[#fcd116] transition block">Berita Sekolah</a></li>
                    <li><a href="{{ route('school.artikel') }}" class="hover:text-[#fcd116] transition block">Artikel Edukasi</a></li>
                    <li><a href="{{ route('school.galeri') }}" class="hover:text-[#fcd116] transition block">Galeri Foto</a></li>
                    <li><a href="{{ route('school.video') }}" class="hover:text-[#fcd116] transition block">Galeri Video</a></li>
                    <li><a href="{{ route('school.agenda') }}" class="hover:text-[#fcd116] transition block">Agenda &amp; Kalender</a></li>
                    <li><a href="{{ route('school.pengumuman') }}" class="hover:text-[#fcd116] transition block">Pengumuman Resmi</a></li>
                </ul>
            </div>

            {{-- Col 4: Alamat, Kontak & Portal (3 cols) --}}
            <div class="lg:col-span-3 space-y-3 flex flex-col items-center md:items-start w-full">
                <h3 class="font-extrabold text-[#f59e0b] text-sm uppercase tracking-wider flex items-center justify-center md:justify-start gap-2 border-b border-gray-800 pb-2 w-full">
                    <i class="fa-solid fa-location-dot text-xs"></i>
                    <span>Alamat &amp; Kontak</span>
                </h3>
                <div class="space-y-2.5 text-xs text-gray-300 leading-relaxed flex flex-col items-center md:items-start">
                    <p class="flex items-start justify-center md:justify-start gap-2 text-center md:text-left">
                        <i class="fa-solid fa-map-pin text-[#f59e0b] mt-1 shrink-0"></i>
                        <span>{{ $footerAddress }}</span>
                    </p>
                    <p class="flex items-center gap-2">
                        <i class="fa-solid fa-phone text-[#f59e0b] shrink-0"></i>
                        <a href="tel:{{ $footerPhoneDigits ?: '0811747472' }}" class="hover:text-[#fcd116]">{{ $footerPhone }}</a>
                    </p>
                    <p class="flex items-center gap-2">
                        <i class="fa-solid fa-envelope text-[#f59e0b] shrink-0"></i>
                        <a href="mailto:{{ $footerEmail }}" class="hover:text-[#fcd116]">{{ $footerEmail }}</a>
                    </p>
                </div>

                <div class="pt-3 border-t border-gray-800/80 w-full space-y-1.5 text-xs">
                    <a href="{{ route('school.espp') }}" class="text-amber-300 hover:underline font-semibold flex items-center justify-center md:justify-start gap-1.5">
                        <i class="fa-solid fa-credit-card text-[11px]"></i>
                        <span>Portal Cek E-SPP (ARSI)</span>
                    </a>
                    <a href="{{ route('login') }}" class="text-emerald-400 hover:underline font-semibold flex items-center justify-center md:justify-start gap-1.5">
                        <i class="fa-solid fa-lock text-[11px]"></i>
                        <span>Login Portal Guru &amp; Admin</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- 3. BOTTOM SUB-FOOTER --}}
        <div class="mt-12 pt-6 border-t border-gray-800/80 flex flex-col sm:flex-row justify-between items-center text-xs text-gray-400 gap-3 text-center sm:text-left">
            <p>&copy; {{ date('Y') }} <strong>{{ $settings['school_name'] ?? 'SIT Robbani Ogan Ilir' }}</strong>. All rights reserved.</p>
            <a href="https://berandadigital.net" target="_blank" rel="noopener" class="text-gray-400 hover:text-white transition font-medium">
                Beranda Teknologi Digital SIT Robbani
            </a>
        </div>
    </div>
</footer>

@include('components.floating-translate')
