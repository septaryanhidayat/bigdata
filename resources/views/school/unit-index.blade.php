@extends('school.layouts.master')

@section('title', 'Unit Pendidikan | ' . ($settings['school_name'] ?? 'SIT Robbani Ogan Ilir'))
@section('meta_description', 'Katalog 4 unit pendidikan Islam terpadu di bawah naungan Yayasan Generasi Robbani Sumatera Selatan: KB/TKIT, SDIT, SMPIT, dan SMAIT Robbani.')

@section('content')
@php
    $phoneDigits = preg_replace('/[^0-9]/', '', $settings['contact_phone'] ?? '0811747472');
    $waDigits = str_starts_with($phoneDigits, '0') ? ('62' . substr($phoneDigits, 1)) : ($phoneDigits ?: '62811747472');
@endphp

<div class="bg-gradient-to-r from-emerald-950 via-[#00843d] to-emerald-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-xs text-emerald-200 mb-3 flex items-center space-x-2">
            <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
            <span>/</span>
            <span class="text-amber-300 font-semibold">Unit Sekolah</span>
        </nav>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">4 Unit Pendidikan SIT Robbani</h1>
        <p class="text-sm text-emerald-100 mt-2 font-light max-w-2xl">
            Layanan pendidikan Islam terpadu berjenjang dan berkesinambungan dari usia dini (PAUD) hingga sekolah menengah atas (SMA).
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-12">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-7">
        @foreach(['tkit', 'sdit', 'smpit', 'smait'] as $code)
            @php
                $up = $unitProfiles[$code] ?? [];
                $schoolObj = isset($schoolsKeyed) ? ($schoolsKeyed[strtoupper($code)] ?? null) : null;
            @endphp
            <div class="bg-white dark:bg-[#111a2e] rounded-3xl p-7 shadow-md hover:shadow-xl border border-gray-100 dark:border-slate-800 flex flex-col justify-between gap-6 transition">
                <div class="space-y-4">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 rounded-2xl bg-white p-2 border border-gray-200 dark:border-slate-700 shadow-xs shrink-0 flex items-center justify-center">
                                <img src="{{ asset($up['logo'] ?? '/images/logo-robbani-official.png') }}" alt="{{ $up['name'] ?? strtoupper($code) }}" class="w-full h-full object-contain" onerror="this.onerror=null;this.src='/images/logo-robbani-official.png'">
                            </div>
                            <div>
                                <span class="text-[11px] font-black text-[#f59e0b] uppercase tracking-wider">{{ $up['level'] ?? strtoupper($code) }}</span>
                                <h2 class="text-xl font-black text-gray-900 dark:text-white">{{ $up['name'] ?? strtoupper($code) . ' Robbani' }}</h2>
                                <span class="inline-flex items-center gap-1 text-[11px] font-bold text-[#00843d] dark:text-emerald-400">
                                    <i class="fa-solid fa-certificate text-amber-500"></i>
                                    {{ $up['badge'] ?? 'Terakreditasi' }} • {{ $up['category_type'] ?? 'Fullday School' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <p class="text-sm text-gray-600 dark:text-slate-300 leading-relaxed">
                        {{ $up['desc'] ?? '' }}
                    </p>

                    <div class="grid grid-cols-3 gap-3 text-center pt-2">
                        <div class="bg-emerald-50 dark:bg-slate-900 rounded-2xl p-3 border border-emerald-100 dark:border-slate-800">
                            <span class="block text-lg font-black text-[#00843d] dark:text-emerald-400">{{ $schoolObj->students_count ?? 0 }}</span>
                            <span class="text-[10px] font-bold text-gray-500 uppercase">Siswa</span>
                        </div>
                        <div class="bg-amber-50 dark:bg-slate-900 rounded-2xl p-3 border border-amber-100 dark:border-slate-800">
                            <span class="block text-lg font-black text-amber-600 dark:text-amber-400">{{ $schoolObj->employees_count ?? 0 }}</span>
                            <span class="text-[10px] font-bold text-gray-500 uppercase">Pendidik</span>
                        </div>
                        <div class="bg-sky-50 dark:bg-slate-900 rounded-2xl p-3 border border-sky-100 dark:border-slate-800">
                            <span class="block text-lg font-black text-sky-600 dark:text-sky-400">{{ $schoolObj->classrooms_count ?? 0 }}</span>
                            <span class="text-[10px] font-bold text-gray-500 uppercase">Rombel</span>
                        </div>
                    </div>

                    @if(!empty($up['principal_name']) && $up['principal_name'] !== '—')
                        <div class="flex items-center gap-3 pt-2 text-xs text-gray-600 dark:text-slate-300">
                            <i class="fa-solid fa-user-tie text-[#00843d]"></i>
                            <span>{{ $up['principal_title'] ?? 'Kepala Sekolah' }}: <strong class="text-gray-900 dark:text-white">{{ $up['principal_name'] }}</strong></span>
                        </div>
                    @endif
                </div>

                <div class="pt-4 border-t border-gray-100 dark:border-slate-800 flex flex-wrap gap-3">
                    <a href="{{ route('school.unit', $code) }}" class="flex-1 text-center bg-[#00843d] hover:bg-emerald-800 text-white font-bold text-xs px-5 py-3 rounded-xl transition inline-flex items-center justify-center gap-2">
                        <span>Buka Portal Unit</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                    <a href="{{ route('school.spmb', ['unit' => $code]) }}" class="bg-[#f59e0b] hover:bg-[#d97706] text-slate-950 font-black text-xs px-5 py-3 rounded-xl transition inline-flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-graduation-cap"></i>
                        <span>Daftar SPMB</span>
                    </a>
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
