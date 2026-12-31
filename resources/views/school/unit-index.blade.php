@extends('school.layouts.master')

@section('title', 'Unit Pendidikan | ' . ($settings['school_name'] ?? 'SIT Robbani Ogan Ilir'))
@section('meta_description', 'Katalog 4 unit pendidikan Islam terpadu di bawah naungan Yayasan Generasi Robbani Sumatera Selatan: KB/TKIT, SD IT, SMP IT, dan SMA IT Plus Robbani.')

@section('content')
@php
    $phoneDigits = preg_replace('/[^0-9]/', '', $settings['contact_phone'] ?? '0811747472');
    $waRaw = preg_replace('/[^0-9]/', '', $settings['contact_whatsapp'] ?? '');
    $waDigits = !empty($waRaw)
        ? (str_starts_with($waRaw, '0') ? ('62' . substr($waRaw, 1)) : $waRaw)
        : (str_starts_with($phoneDigits, '0') ? ('62' . substr($phoneDigits, 1)) : ($phoneDigits ?: '62811747472'));
@endphp

<div class="bg-gradient-to-r from-emerald-950 via-[#00843d] to-emerald-900 text-white pt-3 pb-10 sm:pt-4 sm:pb-12">
    <x-robbani-watermark mode="hero-overlay" class="mb-4 sm:mb-5" />
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center sm:text-left">
        <nav class="text-xs text-emerald-200 mb-3 flex items-center justify-center sm:justify-start space-x-2">
            <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
            <span>/</span>
            <span class="text-amber-300 font-semibold">Unit Sekolah</span>
        </nav>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">4 Unit Pendidikan SIT Robbani</h1>
        <p class="text-sm text-emerald-100 mt-2 font-light max-w-2xl mx-auto sm:mx-0">
            Layanan pendidikan Islam terpadu berjenjang dan berkesinambungan dari usia dini (KB/TKIT), dasar (SD IT), menengah pertama (SMP IT), hingga menengah atas (SMA IT Plus Robbani).
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-12">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        @foreach(['tkit', 'sdit', 'smpit', 'smait'] as $code)
            @php
                $up = $unitProfiles[$code] ?? [];
                $schoolObj = isset($schoolsKeyed) ? ($schoolsKeyed[strtoupper($code)] ?? null) : null;
                $uName = $up['name'] ?? ($code === 'smait' ? 'SMA IT Plus Robbani' : (strtoupper($code) . ' Robbani'));
                $uLogo = $up['logo'] ?? '/images/logo-robbani-official.png';
                $kepsekPhoto = $up['principal_photo'] ?? ($code === 'smait' ? '/images/principals/kepsek-smait-gray.svg' : '');
                $isGrayAvatar = str_contains($kepsekPhoto, 'gray') || str_contains($kepsekPhoto, 'avatar');
                $hasRealPhoto = !empty($kepsekPhoto);
                $kepsekName = $up['principal_name'] ?? ($code === 'smait' ? 'Fulan' : 'Segera Hadir');
                $kepsekTitle = $up['principal_title'] ?? ('Kepala ' . $uName);
                $sCount = $schoolObj ? ($schoolObj->students_count ?? 0) : ($up['students_count'] ?? 0);
                $eCount = $schoolObj ? ($schoolObj->employees_count ?? 0) : ($up['employees_count'] ?? 0);
                $cCount = $schoolObj ? ($schoolObj->classrooms_count ?? 0) : ($up['classrooms_count'] ?? 0);
            @endphp
            <div class="bg-white dark:bg-[#111a2e] rounded-3xl overflow-hidden shadow-md hover:shadow-2xl border border-gray-100 dark:border-slate-800 hover:border-[#00843d]/60 transition grid grid-cols-1 sm:grid-cols-12 group">
                {{-- Left: Kepala Sekolah Portrait (5 cols) --}}
                <a href="{{ route('school.unit', $code) }}" class="sm:col-span-5 aspect-[4/5] sm:aspect-auto sm:min-h-full relative overflow-hidden {{ $isGrayAvatar ? 'bg-slate-200 dark:bg-slate-800' : 'bg-gradient-to-b from-[#053d1c] via-emerald-900 to-slate-950' }} block">
                    @if($hasRealPhoto)
                        <img src="{{ asset(ltrim($kepsekPhoto, '/')) }}"
                             alt="{{ $kepsekName }} - {{ $uName }}"
                             loading="lazy"
                             class="w-full h-full object-cover object-top group-hover:scale-[1.03] transition duration-500"
                             onerror="this.onerror=null;this.src='/images/principals/kepsek-smait-gray.svg';">
                    @else
                        <div class="w-full h-full min-h-[280px] flex flex-col items-center justify-center p-6 text-center text-white">
                            <div class="w-20 h-20 rounded-2xl bg-white/95 p-2.5 shadow-lg border-2 border-[#f59e0b]/60 mb-3">
                                <img src="{{ asset(ltrim($uLogo, '/')) }}" alt="{{ $uName }}" class="w-full h-full object-contain">
                            </div>
                            <span class="px-3 py-1 rounded-full bg-[#f59e0b] text-slate-950 text-[10px] font-black uppercase">{{ $up['badge'] ?? 'Tahap Persiapan' }}</span>
                            <span class="text-sm font-black mt-2">{{ $uName }}</span>
                            <span class="text-[11px] text-emerald-100/80 mt-0.5">{{ $kepsekName }}</span>
                        </div>
                    @endif
                </a>

                {{-- Right: Unit Profile & Actions (7 cols) --}}
                <div class="sm:col-span-7 p-6 flex flex-col justify-between gap-5 text-center sm:text-left">
                    <div class="space-y-3.5">
                        <div class="flex flex-col sm:flex-row items-center gap-3">
                            <div class="w-12 h-12 rounded-2xl bg-white p-1.5 border border-gray-200 dark:border-slate-700 shadow-xs shrink-0 flex items-center justify-center">
                                <img src="{{ asset(ltrim($uLogo, '/')) }}" alt="{{ $uName }}" class="w-full h-full object-contain" onerror="this.onerror=null;this.src='/images/logo-robbani-official.png'">
                            </div>
                            <div class="min-w-0">
                                <span class="text-[11px] font-black text-[#f59e0b] uppercase tracking-wider block">{{ $up['level'] ?? strtoupper($code) }}</span>
                                <h2 class="text-lg sm:text-xl font-black text-gray-900 dark:text-white leading-tight">{{ $uName }}</h2>
                                <span class="inline-flex items-center justify-center sm:justify-start gap-1 text-[11px] font-bold text-[#00843d] dark:text-emerald-400 mt-0.5">
                                    <i class="fa-solid fa-certificate text-amber-500"></i>
                                    {{ $up['badge'] ?? 'Terakreditasi' }} &bull; {{ $up['category_type'] ?? 'Fullday School' }}
                                </span>
                            </div>
                        </div>

                        <div class="p-3 rounded-2xl bg-emerald-50/70 dark:bg-slate-900 border border-emerald-100 dark:border-slate-800 flex flex-col sm:flex-row items-center gap-2.5 sm:gap-3 text-center sm:text-left">
                            <div class="w-9 h-9 rounded-xl bg-[#00843d] text-white flex items-center justify-center text-xs shrink-0">
                                <i class="fa-solid fa-user-tie"></i>
                            </div>
                            <div class="min-w-0">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-[#00843d] dark:text-emerald-400">{{ $kepsekTitle }}</span>
                                <strong class="block text-xs sm:text-sm font-extrabold text-gray-900 dark:text-white truncate">{{ $kepsekName }}</strong>
                            </div>
                        </div>

                        <p class="text-xs sm:text-sm text-gray-600 dark:text-slate-300 leading-relaxed line-clamp-3">
                            {{ $up['desc'] ?? '' }}
                        </p>

                        <div class="grid grid-cols-3 gap-2 text-center pt-1">
                            <div class="bg-emerald-50 dark:bg-slate-900 rounded-xl p-2.5 border border-emerald-100 dark:border-slate-800">
                                <span class="block text-base font-black text-[#00843d] dark:text-emerald-400">{{ $sCount }}</span>
                                <span class="text-[10px] font-bold text-gray-500 uppercase">Murid</span>
                            </div>
                            <div class="bg-amber-50 dark:bg-slate-900 rounded-xl p-2.5 border border-amber-100 dark:border-slate-800">
                                <span class="block text-base font-black text-amber-600 dark:text-amber-400">{{ $eCount }}</span>
                                <span class="text-[10px] font-bold text-gray-500 uppercase">Pendidik</span>
                            </div>
                            <div class="bg-sky-50 dark:bg-slate-900 rounded-xl p-2.5 border border-sky-100 dark:border-slate-800">
                                <span class="block text-base font-black text-sky-600 dark:text-sky-400">{{ $cCount }}</span>
                                <span class="text-[10px] font-bold text-gray-500 uppercase">Rombel</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3.5 border-t border-gray-100 dark:border-slate-800 flex flex-wrap gap-2.5">
                        <a href="{{ route('school.unit', $code) }}" class="flex-1 text-center bg-[#00843d] hover:bg-emerald-800 text-white font-bold text-xs px-4 py-2.5 rounded-xl transition inline-flex items-center justify-center gap-1.5">
                            <span>Portal Unit</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                        <a href="{{ route('school.spmb', ['unit' => $code]) }}" class="bg-[#f59e0b] hover:bg-[#d97706] text-slate-950 font-black text-xs px-4 py-2.5 rounded-xl transition inline-flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-graduation-cap"></i>
                            <span>Daftar SPMB</span>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="bg-gradient-to-r from-[#00843d] via-emerald-800 to-emerald-900 rounded-3xl p-8 text-white shadow-xl flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="space-y-1 text-center md:text-left">
            <h3 class="text-xl sm:text-2xl font-black">Butuh Bantuan Memilih Jenjang Pendidikan?</h3>
            <p class="text-xs sm:text-sm text-emerald-100 max-w-xl">Hubungi layanan informasi SPMB SIT Robbani Ogan Ilir untuk konsultasi kurikulum dan jadwal kunjungan sekolah.</p>
        </div>
        <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener" class="bg-[#25D366] hover:bg-[#1EBE5D] text-white font-bold text-sm px-6 py-3 rounded-full shadow-lg inline-flex items-center gap-2 shrink-0">
            <i class="fa-brands fa-whatsapp text-base"></i>
            <span>Chat WhatsApp Humas</span>
        </a>
    </div>
</div>
@endsection
