@extends('school.layouts.master')

@section('title', 'Kontak & Lokasi Sekolah | ' . ($settings['school_name'] ?? 'SIT Robbani Ogan Ilir'))
@section('meta_description', 'Kontak resmi, nomor telepon, WhatsApp humas SPMB, email, dan peta lokasi SIT Robbani Ogan Ilir, Indralaya, Sumatera Selatan.')

@section('content')
@php
    $cPhone = $settings['contact_phone'] ?? '0811-747-472';
    $cPhoneDigits = preg_replace('/[^0-9]/', '', $cPhone);
    $cWaRaw = preg_replace('/[^0-9]/', '', $settings['contact_whatsapp'] ?? '');
    $cWaDigits = !empty($cWaRaw)
        ? (str_starts_with($cWaRaw, '0') ? ('62' . substr($cWaRaw, 1)) : $cWaRaw)
        : (str_starts_with($cPhoneDigits, '0') ? ('62' . substr($cPhoneDigits, 1)) : ($cPhoneDigits ?: '62811747472'));
    $cEmail = $settings['contact_email'] ?? 'info@sitrobbani.sch.id';
    $cHours = $settings['contact_hours'] ?? 'Jam kerja Senin–Jumat, 07.30–16.00 WIB.';
    $cAddress = $settings['contact_address'] ?? 'KPA SIT Robbani: Jl. Sarjana Blok A.25, Timbangan, Indralaya, Kab. Ogan Ilir, Sumatera Selatan';
    $cMapsEmbed = !empty($settings['contact_maps_embed'])
        ? $settings['contact_maps_embed']
        : 'https://maps.google.com/maps?q=SIT+Robbani+Indralaya+Ogan+Ilir&t=&z=15&ie=UTF8&iwloc=&output=embed';
@endphp

<div class="bg-gradient-to-r from-emerald-950 via-[#00843d] to-emerald-900 text-white pt-3 pb-10 sm:pt-4 sm:pb-12">
    <x-robbani-watermark mode="hero-overlay" class="mb-4 sm:mb-5" />
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center sm:text-left">
        <nav class="text-xs text-emerald-200 mb-3 flex items-center justify-center sm:justify-start space-x-2">
            <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
            <span>/</span>
            <span class="text-amber-300 font-semibold">Kontak &amp; Lokasi</span>
        </nav>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Hubungi SIT Robbani Ogan Ilir</h1>
        <p class="text-sm text-emerald-100 mt-2 font-light max-w-2xl mx-auto sm:mx-0">
            Kami siap melayani informasi seputar SPMB, kunjungan sekolah, kerja sama, dan layanan administrasi pendidikan.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-14 space-y-12">
    {{-- Google Maps Embed --}}
    <div class="rounded-3xl overflow-hidden shadow-xl border border-gray-100 dark:border-slate-800 h-80 sm:h-96">
        <iframe src="{{ $cMapsEmbed }}"
                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                title="Peta Lokasi SIT Robbani Ogan Ilir"></iframe>
    </div>

    {{-- 4 Contact Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white dark:bg-[#111a2e] p-6 rounded-3xl shadow-md border border-gray-100 dark:border-slate-800 space-y-3 text-center sm:text-left">
            <div class="w-12 h-12 rounded-2xl bg-emerald-100 dark:bg-emerald-950 text-[#00843d] dark:text-emerald-400 flex items-center justify-center text-xl mx-auto sm:mx-0">
                <i class="fa-solid fa-phone"></i>
            </div>
            <div>
                <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider block">Telepon Kantor</span>
                <a href="tel:{{ $cPhoneDigits ?: '0811747472' }}" class="text-base font-extrabold text-gray-900 dark:text-white hover:text-[#00843d] mt-1 block">{{ $cPhone }}</a>
                <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">{{ $cHours }}</p>
            </div>
        </div>

        <div class="bg-white dark:bg-[#111a2e] p-6 rounded-3xl shadow-md border border-gray-100 dark:border-slate-800 space-y-3 text-center sm:text-left">
            <div class="w-12 h-12 rounded-2xl bg-green-100 dark:bg-green-950 text-green-600 dark:text-green-400 flex items-center justify-center text-xl mx-auto sm:mx-0">
                <i class="fa-brands fa-whatsapp"></i>
            </div>
            <div>
                <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider block">WhatsApp Humas</span>
                <a href="https://wa.me/{{ $cWaDigits }}" target="_blank" rel="noopener" class="text-base font-extrabold text-gray-900 dark:text-white hover:text-[#00843d] mt-1 block">{{ $cPhone }}</a>
                <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">Konsultasi cepat SPMB &amp; informasi unit.</p>
            </div>
        </div>

        <div class="bg-white dark:bg-[#111a2e] p-6 rounded-3xl shadow-md border border-gray-100 dark:border-slate-800 space-y-3 text-center sm:text-left">
            <div class="w-12 h-12 rounded-2xl bg-amber-100 dark:bg-amber-950 text-amber-600 dark:text-amber-400 flex items-center justify-center text-xl mx-auto sm:mx-0">
                <i class="fa-solid fa-envelope"></i>
            </div>
            <div>
                <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider block">Email Resmi</span>
                <a href="mailto:{{ $cEmail }}" class="text-sm font-extrabold text-gray-900 dark:text-white hover:text-[#00843d] mt-1 block break-all">{{ $cEmail }}</a>
                <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">Surat menyurat &amp; kerja sama resmi.</p>
            </div>
        </div>

        <div class="bg-white dark:bg-[#111a2e] p-6 rounded-3xl shadow-md border border-gray-100 dark:border-slate-800 space-y-3 text-center sm:text-left">
            <div class="w-12 h-12 rounded-2xl bg-sky-100 dark:bg-sky-950 text-sky-600 dark:text-sky-400 flex items-center justify-center text-xl mx-auto sm:mx-0">
                <i class="fa-solid fa-location-dot"></i>
            </div>
            <div>
                <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider block">Alamat Sekolah</span>
                <p class="text-xs font-bold text-gray-900 dark:text-white mt-1 leading-relaxed">{{ $cAddress }}</p>
            </div>
        </div>
    </div>

    {{-- Quick Service Cards --}}
    <div class="bg-white dark:bg-[#111a2e] rounded-3xl p-8 shadow-lg border border-gray-100 dark:border-slate-800 space-y-6">
        <div class="text-center max-w-2xl mx-auto">
            <span class="text-xs font-bold text-[#00843d] dark:text-emerald-400 uppercase tracking-wider">Layanan Administrasi Online</span>
            <h2 class="text-2xl font-black text-gray-900 dark:text-white mt-1">Ajukan Permohonan Secara Langsung</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <a href="{{ route('school.layanan.kunjungan') }}" class="p-5 rounded-2xl bg-gray-50 dark:bg-slate-900 border border-gray-200 dark:border-slate-800 hover:border-[#00843d] transition group">
                <i class="fa-solid fa-bus text-2xl text-[#00843d] mb-3 block"></i>
                <h3 class="font-bold text-sm text-gray-900 dark:text-white group-hover:text-[#00843d]">Izin Kunjungan Sekolah</h3>
                <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">Studi banding atau silaturahmi kelembagaan.</p>
            </a>
            <a href="{{ route('school.layanan.kerjasama') }}" class="p-5 rounded-2xl bg-gray-50 dark:bg-slate-900 border border-gray-200 dark:border-slate-800 hover:border-[#00843d] transition group">
                <i class="fa-solid fa-handshake text-2xl text-amber-500 mb-3 block"></i>
                <h3 class="font-bold text-sm text-gray-900 dark:text-white group-hover:text-[#00843d]">Permohonan Kerja Sama</h3>
                <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">Sinergi program pendidikan, sosial &amp; MoU.</p>
            </a>
            <a href="{{ route('school.layanan.sewa') }}" class="p-5 rounded-2xl bg-gray-50 dark:bg-slate-900 border border-gray-200 dark:border-slate-800 hover:border-[#00843d] transition group">
                <i class="fa-solid fa-building-user text-2xl text-sky-600 mb-3 block"></i>
                <h3 class="font-bold text-sm text-gray-900 dark:text-white group-hover:text-[#00843d]">Pemanfaatan Sarana</h3>
                <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">Peminjaman atau sewa aula dan lapangan sekolah.</p>
            </a>
        </div>
    </div>
</div>
@endsection
