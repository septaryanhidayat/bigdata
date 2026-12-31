@extends('school.layouts.master')

@section('title', 'Pimpinan & Kepala Unit | ' . ($foundationProfile['name'] ?? $settings['school_name']))
@section('meta_description', 'Struktur pimpinan Yayasan Generasi Robbani Sumatera Selatan dan Kepala Unit KB/TKIT, SD IT, SMP IT, serta SMA IT Plus Robbani Ogan Ilir.')

@section('content')
@php
    $chairPhoto = (!empty($foundationProfile['chairman_photo']) && !str_contains($foundationProfile['chairman_photo'], 'logo-robbani'))
        ? $foundationProfile['chairman_photo']
        : '/images/sughesti_wulandari.webp';
@endphp

<div class="bg-gradient-to-r from-emerald-950 via-[#00843d] to-emerald-900 text-white pt-3 pb-10 sm:pt-4 sm:pb-12">
    <x-robbani-watermark mode="hero-overlay" class="mb-4 sm:mb-5" />
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center sm:text-left">
        <nav class="text-xs text-emerald-200 mb-3 flex items-center justify-center sm:justify-start space-x-2">
            <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
            <span>/</span>
            <span>Profil</span>
            <span>/</span>
            <span class="text-amber-300 font-semibold">Pimpinan &amp; Kepala Unit</span>
        </nav>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Pimpinan Yayasan &amp; Kepala Unit</h1>
        <p class="text-sm text-emerald-100 mt-2 font-light max-w-2xl mx-auto sm:mx-0">
            Jajaran pimpinan pengelola Yayasan Generasi Robbani Sumatera Selatan dan para kepala unit pendidikan SIT Robbani.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-14">
    {{-- Ketua Yayasan --}}
    <div class="max-w-sm mx-auto">
        <div class="bg-white dark:bg-[#111a2e] rounded-3xl p-6 text-center shadow-xl border-2 border-[#00843d]/40 space-y-4">
            <div class="w-48 aspect-[4/5] mx-auto rounded-2xl overflow-hidden border-4 border-[#00843d] bg-white shadow-md">
                <img src="{{ asset(ltrim($chairPhoto, '/')) }}" alt="{{ $foundationProfile['chairman_name'] }}" class="w-full h-full object-cover object-top" onerror="this.onerror=null;this.src='/images/sughesti_wulandari.webp'">
            </div>
            <div>
                <h2 class="text-lg font-black text-gray-900 dark:text-white">{{ $foundationProfile['chairman_name'] ?? 'Sughesti Wulandari, S.Pd' }}</h2>
                <span class="inline-block mt-1 px-4 py-1 rounded-full bg-emerald-50 dark:bg-emerald-950/60 text-[#00843d] dark:text-emerald-300 text-xs font-bold border border-emerald-200 dark:border-emerald-800">
                    {{ $foundationProfile['chairman_title'] ?? 'Ketua Yayasan' }}
                </span>
            </div>
        </div>
    </div>

    {{-- Kepala Unit --}}
    <div class="space-y-6">
        <div class="text-center max-w-2xl mx-auto">
            <span class="text-xs font-bold uppercase tracking-wider text-[#00843d] dark:text-emerald-400">Manajemen Unit Pendidikan</span>
            <h2 class="text-2xl sm:text-3xl font-black text-gray-900 dark:text-white mt-1">Kepala Unit Sekolah SIT Robbani</h2>
            <div class="w-16 h-1 bg-[#f59e0b] mx-auto mt-2.5 rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach(['tkit', 'sdit', 'smpit', 'smait'] as $code)
                @php
                    $up = $unitProfiles[$code] ?? [];
                    $uName = $up['name'] ?? ($code === 'smait' ? 'SMA IT Plus Robbani' : (strtoupper($code) . ' Robbani'));
                    $pPhoto = $up['principal_photo'] ?? ($code === 'smait' ? '/images/principals/kepsek-smait-gray.svg' : '');
                    $isGrayAvatar = str_contains($pPhoto, 'gray') || str_contains($pPhoto, 'avatar');
                    $hasPhoto = !empty($pPhoto);
                @endphp
                <div class="bg-white dark:bg-[#111a2e] rounded-3xl p-4 shadow-md border border-gray-100 dark:border-slate-800 text-center flex flex-col justify-between space-y-4">
                    <div class="space-y-3">
                        <div class="aspect-[4/5] rounded-2xl overflow-hidden {{ $isGrayAvatar ? 'bg-slate-200 dark:bg-slate-800' : 'bg-gradient-to-b from-[#053d1c] via-emerald-900 to-slate-950' }}">
                            @if($hasPhoto)
                                <img src="{{ asset(ltrim($pPhoto, '/')) }}" alt="{{ $up['principal_name'] ?? 'Kepala Unit' }}" class="w-full h-full object-cover object-top" onerror="this.onerror=null;this.src='/images/principals/kepsek-smait-gray.svg'">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center p-6 text-white">
                                    <img src="{{ asset(ltrim($up['logo'] ?? '/images/logo-robbani-official.png', '/')) }}" alt="{{ $uName }}" class="w-20 h-20 object-contain mb-3">
                                    <span class="text-xs font-bold text-amber-300">{{ $uName }}</span>
                                    <span class="text-[11px] text-emerald-100/80 mt-1">{{ $up['principal_name'] ?? 'Fulan' }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="px-1">
                            <h3 class="font-extrabold text-sm text-gray-900 dark:text-white">{{ $up['principal_name'] ?? ($code === 'smait' ? 'Fulan' : 'Segera Hadir') }}</h3>
                            <p class="text-xs text-[#00843d] dark:text-emerald-400 font-semibold mt-0.5">{{ $up['principal_title'] ?? ('Kepala ' . $uName) }}</p>
                        </div>
                    </div>
                    <a href="{{ route('school.unit', $code) }}" class="w-full py-2.5 rounded-xl bg-emerald-50 dark:bg-slate-800 hover:bg-[#00843d] text-[#00843d] dark:text-emerald-300 hover:text-white font-bold text-xs transition block">
                        Portal {{ $uName }} &rarr;
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
