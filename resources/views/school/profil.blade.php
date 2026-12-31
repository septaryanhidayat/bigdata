@extends('school.layouts.master')

@section('title', 'Profil Resmi Yayasan | ' . ($foundationProfile['name'] ?? $settings['school_name']))
@section('meta_description', 'Profil resmi, sambutan pimpinan, visi misi, 5 pilar kurikulum, dan 4 unit pendidikan Yayasan Generasi Robbani Sumatera Selatan - SIT Robbani Ogan Ilir.')

@section('content')
@php
    $chairPhoto = (!empty($foundationProfile['chairman_photo']) && !str_contains($foundationProfile['chairman_photo'], 'logo-robbani'))
        ? $foundationProfile['chairman_photo']
        : '/images/sughesti_wulandari.webp';
@endphp

<div class="bg-gradient-to-r from-emerald-950 via-[#00843d] to-emerald-900 text-white pt-3 pb-10 sm:pt-4 sm:pb-12">
    <x-robbani-watermark mode="hero-overlay" class="mb-4 sm:mb-5" />
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-xs text-emerald-200 mb-3 flex items-center justify-center sm:justify-start space-x-2">
            <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
            <span>/</span>
            <span class="text-amber-300 font-semibold">Profil Yayasan</span>
        </nav>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-center sm:text-left">{{ $foundationProfile['name'] ?? $settings['school_name'] }}</h1>
        <p class="text-sm text-emerald-100 mt-2 font-light max-w-3xl mx-auto sm:mx-0 text-center sm:text-left">
            {{ $foundationProfile['tagline'] ?? '' }} - Didirikan tahun {{ $foundationProfile['founded_year'] ?? '2014' }} di Indralaya, Kabupaten Ogan Ilir, Sumatera Selatan.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-14">
    {{-- Sambutan Ringkas --}}
    <div class="bg-white dark:bg-[#111a2e] border border-gray-100 dark:border-slate-800 rounded-3xl p-6 sm:p-10 shadow-xl grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-4 text-center space-y-3">
            <div class="w-48 h-48 mx-auto rounded-3xl overflow-hidden border-4 border-[#00843d] shadow-xl bg-white p-1">
                <img src="{{ asset($chairPhoto) }}" alt="{{ $foundationProfile['chairman_name'] }}" class="w-full h-full object-cover object-top rounded-2xl" onerror="this.onerror=null;this.src='/images/sughesti_wulandari.webp'">
            </div>
            <div>
                <h3 class="text-lg font-black text-gray-900 dark:text-white">{{ $foundationProfile['chairman_name'] }}</h3>
                <span class="text-xs font-bold text-[#00843d] dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-950/60 px-3.5 py-1 rounded-full inline-block mt-1">
                    {{ $foundationProfile['chairman_title'] }}
                </span>
            </div>
        </div>
        <div class="lg:col-span-8 space-y-4 text-center sm:text-left">
            <span class="inline-block px-3 py-1 rounded-full bg-amber-100 dark:bg-amber-950/70 text-amber-800 dark:text-amber-300 text-xs font-bold uppercase">Kata Sambutan Resmi</span>
            <h2 class="text-2xl sm:text-3xl font-black text-gray-900 dark:text-white leading-tight">
                Membangun Peradaban Robbani Berbasis Al-Qur'an &amp; Sains Digital
            </h2>
            <div class="prose-content text-sm leading-relaxed sm:border-l-4 sm:border-[#00843d] sm:pl-4 text-center sm:text-left">
                {!! \App\Services\HtmlSanitizer::cleanRichHtml($foundationProfile['chairman_greeting'] ?? '') !!}
            </div>
            <div class="pt-2 flex flex-wrap justify-center sm:justify-start gap-3">
                <a href="{{ route('school.spmb') }}" class="px-6 py-3 rounded-full bg-[#00843d] hover:bg-emerald-800 text-white font-bold text-xs shadow transition inline-flex items-center gap-2">
                    <i class="fa-solid fa-graduation-cap"></i><span>Daftar SPMB Online</span>
                </a>
                <a href="{{ route('school.kontak') }}" class="px-6 py-3 rounded-full bg-[#f59e0b] hover:bg-[#d97706] text-slate-950 font-black text-xs shadow transition inline-flex items-center gap-2">
                    <i class="fa-solid fa-phone"></i><span>Hubungi Sekretariat</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Visi & Misi --}}
    <div class="space-y-6">
        <div class="bg-gradient-to-r from-[#053d1c] via-[#00843d] to-emerald-800 text-white p-8 sm:p-10 rounded-3xl shadow-xl text-center space-y-3">
            <span class="inline-block px-4 py-1 rounded-full bg-[#f59e0b] text-slate-950 text-xs font-black uppercase tracking-wider">Visi Utama Yayasan</span>
            <p class="text-lg sm:text-2xl font-extrabold leading-snug max-w-4xl mx-auto italic">
                "{{ $foundationProfile['vision'] }}"
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach($foundationProfile['missions'] ?? [] as $idx => $m)
                <div class="bg-white dark:bg-[#111a2e] border border-gray-100 dark:border-slate-800 rounded-3xl p-6 shadow-sm flex items-start gap-4">
                    <div class="w-11 h-11 rounded-2xl bg-[#f59e0b] text-slate-950 font-black text-base flex items-center justify-center shrink-0">
                        {{ $idx + 1 }}
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-[#00843d] dark:text-emerald-400 uppercase tracking-wider">Misi #{{ $idx + 1 }}</h3>
                        <p class="text-sm text-gray-700 dark:text-slate-300 mt-1 leading-relaxed">{{ $m }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Sub-halaman Profil Terkait --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <a href="{{ route('school.visi-misi') }}" class="bg-white dark:bg-[#111a2e] p-6 rounded-3xl border border-gray-100 dark:border-slate-800 hover:border-[#00843d] shadow-sm transition group">
            <i class="fa-solid fa-compass text-2xl text-[#00843d] mb-3 block"></i>
            <h3 class="font-bold text-sm text-gray-900 dark:text-white group-hover:text-[#00843d]">Visi, Misi &amp; 5 Pilar</h3>
            <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">Lihat fondasi kurikulum JSIT.</p>
        </a>
        <a href="{{ route('school.sejarah') }}" class="bg-white dark:bg-[#111a2e] p-6 rounded-3xl border border-gray-100 dark:border-slate-800 hover:border-[#00843d] shadow-sm transition group">
            <i class="fa-solid fa-clock-rotate-left text-2xl text-amber-500 mb-3 block"></i>
            <h3 class="font-bold text-sm text-gray-900 dark:text-white group-hover:text-[#00843d]">Sejarah Yayasan</h3>
            <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">Rekam jejak sejak {{ $foundationProfile['founded_year'] ?? '2014' }}.</p>
        </a>
        <a href="{{ route('school.pimpinan') }}" class="bg-white dark:bg-[#111a2e] p-6 rounded-3xl border border-gray-100 dark:border-slate-800 hover:border-[#00843d] shadow-sm transition group">
            <i class="fa-solid fa-sitemap text-2xl text-sky-600 mb-3 block"></i>
            <h3 class="font-bold text-sm text-gray-900 dark:text-white group-hover:text-[#00843d]">Pimpinan &amp; Kepala Unit</h3>
            <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">Struktur manajemen sekolah.</p>
        </a>
        <a href="{{ route('school.unit.index') }}" class="bg-white dark:bg-[#111a2e] p-6 rounded-3xl border border-gray-100 dark:border-slate-800 hover:border-[#00843d] shadow-sm transition group">
            <i class="fa-solid fa-building-columns text-2xl text-indigo-600 mb-3 block"></i>
            <h3 class="font-bold text-sm text-gray-900 dark:text-white group-hover:text-[#00843d]">4 Unit Pendidikan</h3>
            <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">KB/TKIT, SD IT, SMP IT &amp; SMA IT Plus.</p>
        </a>
    </div>
</div>
@endsection
