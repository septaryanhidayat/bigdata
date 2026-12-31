@extends('school.layouts.master')

@section('title', 'Sarana & Fasilitas Sekolah | ' . ($settings['school_name'] ?? 'SIT Robbani Ogan Ilir'))
@section('meta_description', 'Sarana dan prasarana belajar modern, ruang kelas ber-AC, masjid, perpustakaan digital, laboratorium komputer, dan keamanan 24 jam SIT Robbani Ogan Ilir.')

@section('content')
<div class="bg-gradient-to-r from-emerald-950 via-[#00843d] to-emerald-900 text-white pt-3 pb-10 sm:pt-4 sm:pb-12">
    <x-robbani-watermark mode="hero-overlay" class="mb-4 sm:mb-5" />
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center sm:text-left">
        <nav class="text-xs text-emerald-200 mb-3 flex items-center justify-center sm:justify-start space-x-2">
            <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
            <span>/</span>
            <span>Profil</span>
            <span>/</span>
            <span class="text-amber-300 font-semibold">Sarana &amp; Fasilitas</span>
        </nav>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Sarana &amp; Fasilitas Sekolah</h1>
        <p class="text-sm text-emerald-100 mt-2 font-light max-w-2xl mx-auto sm:mx-0">
            SIT Robbani Ogan Ilir dilengkapi sarana penunjang akademik, ibadah, olahraga, literasi digital, dan keamanan terpadu 24 jam.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-12">
    @php
        $facIcons = ['fa-snowflake', 'fa-mosque', 'fa-book-open-reader', 'fa-computer', 'fa-futbol', 'fa-shield-halved'];
    @endphp
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($facilityList ?? [] as $idx => $fac)
            <div class="p-6 sm:p-7 rounded-3xl bg-white dark:bg-[#111a2e] border border-gray-100 dark:border-slate-800 shadow-md hover:shadow-xl hover:border-[#00843d]/60 transition-all space-y-4 flex flex-col justify-between text-center sm:text-left group">
                <div class="space-y-4">
                    @if(!empty($fac['image']))
                        <div class="h-44 rounded-2xl overflow-hidden bg-slate-100 dark:bg-slate-800">
                            <img src="{{ $fac['image'] }}" alt="{{ $fac['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" loading="lazy" onerror="this.onerror=null;this.src='/images/logo-robbani-official.png';">
                        </div>
                    @endif
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 dark:bg-emerald-950/70 text-[#00843d] dark:text-emerald-400 border border-emerald-100 dark:border-emerald-800 flex items-center justify-center text-xl mx-auto sm:mx-0">
                        @if(!empty($fac['icon']) && str_contains($fac['icon'], 'fa-'))
                            <i class="{{ $fac['icon'] }}"></i>
                        @else
                            <i class="fa-solid {{ $facIcons[$idx % count($facIcons)] }}"></i>
                        @endif
                    </div>
                    <h2 class="text-lg font-black text-gray-900 dark:text-white group-hover:text-[#00843d] dark:group-hover:text-emerald-400 transition">
                        {{ $fac['title'] }}
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-600 dark:text-slate-300 leading-relaxed">
                        {{ $fac['desc'] }}
                    </p>
                </div>
                <div class="pt-3 border-t border-gray-100 dark:border-slate-800 text-xs font-bold text-[#00843d] dark:text-emerald-400 flex items-center justify-center sm:justify-start gap-1.5">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>Siap Digunakan Pembelajaran</span>
                </div>
            </div>
        @endforeach
    </div>

    <div class="p-7 sm:p-9 rounded-3xl bg-gradient-to-r from-[#053d1c] via-[#00843d] to-emerald-800 text-white flex flex-col md:flex-row items-center justify-between gap-6 shadow-xl">
        <div class="space-y-1.5 text-center md:text-left">
            <h3 class="text-xl font-black">Ingin Memanfaatkan Fasilitas Sekolah Kami?</h3>
            <p class="text-xs sm:text-sm text-emerald-100">Aula pertemuan, lapangan olahraga, dan sarana sekolah dapat diajukan untuk kegiatan resmi institusi atau masyarakat.</p>
        </div>
        <a href="{{ route('school.layanan.sewa') }}" class="px-6 py-3 rounded-full bg-[#f59e0b] hover:bg-[#d97706] text-slate-950 font-black text-xs sm:text-sm shadow-lg transition whitespace-nowrap inline-flex items-center gap-2">
            <span>Permohonan Sewa Fasilitas</span>
            <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
    </div>
</div>
@endsection
