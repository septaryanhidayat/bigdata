@extends('school.layouts.master')

@section('title', 'Sambutan Ketua Yayasan | ' . ($foundationProfile['name'] ?? $settings['school_name']))
@section('meta_description', 'Sambutan resmi Ketua Yayasan Generasi Robbani Sumatera Selatan, penyelenggara SIT Robbani Ogan Ilir.')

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
            <span class="text-amber-300 font-semibold">Sambutan Ketua Yayasan</span>
        </nav>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Sambutan Ketua Yayasan</h1>
        <p class="text-sm text-emerald-100 mt-2 font-light max-w-2xl mx-auto sm:mx-0">
            {{ $foundationProfile['name'] ?? 'Yayasan Generasi Robbani Sumatera Selatan' }}
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-14">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <div class="lg:col-span-8">
            <div class="bg-white dark:bg-[#111a2e] rounded-3xl p-6 sm:p-10 shadow-xl border border-gray-100 dark:border-slate-800 space-y-6">
                <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6 pb-6 border-b border-gray-100 dark:border-slate-800">
                    <div class="w-36 h-44 rounded-2xl overflow-hidden border-4 border-[#00843d] shadow-md shrink-0 bg-white">
                        <img src="{{ asset($chairPhoto) }}" alt="{{ $foundationProfile['chairman_name'] ?? 'Sughesti Wulandari, S.Pd' }}" class="w-full h-full object-cover object-top" onerror="this.onerror=null;this.src='/images/sughesti_wulandari.webp'">
                    </div>
                    <div class="text-center sm:text-left space-y-1.5">
                        <span class="inline-block px-3 py-1 rounded-full bg-emerald-50 dark:bg-emerald-950/60 text-[#00843d] dark:text-emerald-300 text-xs font-bold uppercase tracking-wider">Pimpinan Yayasan</span>
                        <h2 class="text-xl sm:text-2xl font-black text-gray-900 dark:text-white">{{ $foundationProfile['chairman_name'] ?? 'Sughesti Wulandari, S.Pd' }}</h2>
                        <p class="text-sm text-gray-600 dark:text-slate-300 font-medium">{{ $foundationProfile['chairman_title'] ?? 'Ketua Yayasan Generasi Robbani Sumatera Selatan' }}</p>
                    </div>
                </div>

                <div class="prose-content text-sm sm:text-base leading-relaxed text-center sm:text-left">
                    {!! \App\Services\HtmlSanitizer::cleanRichHtml($foundationProfile['chairman_greeting'] ?? '') !!}
                </div>

                <div class="pt-4 flex flex-wrap justify-center sm:justify-start gap-3">
                    <a href="{{ route('school.visi-misi') }}" class="bg-[#00843d] hover:bg-emerald-800 text-white font-bold text-xs px-6 py-3 rounded-full shadow transition inline-flex items-center gap-2">
                        <span>Visi, Misi &amp; 5 Pilar</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                    <a href="{{ route('school.spmb') }}" class="bg-[#f59e0b] hover:bg-[#d97706] text-slate-950 font-black text-xs px-6 py-3 rounded-full shadow transition inline-flex items-center gap-2">
                        <i class="fa-solid fa-graduation-cap"></i>
                        <span>Daftar SPMB Online</span>
                    </a>
                </div>
            </div>
        </div>

        <aside class="lg:col-span-4 space-y-6">
            <div class="bg-white dark:bg-[#111a2e] rounded-3xl p-6 shadow-md border border-gray-100 dark:border-slate-800">
                <h3 class="font-extrabold text-gray-900 dark:text-white text-base pb-3 mb-4 border-b border-gray-100 dark:border-slate-800">Navigasi Profil</h3>
                <ul class="space-y-2 text-xs font-semibold">
                    <li><a href="{{ route('school.sambutan') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl bg-emerald-50 dark:bg-slate-800 text-[#00843d] dark:text-emerald-400 font-bold"><span>Sambutan Ketua Yayasan</span><i class="fa-solid fa-chevron-right text-[10px]"></i></a></li>
                    <li><a href="{{ route('school.profil') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-800 text-gray-700 dark:text-slate-300"><span>Profil Singkat Yayasan</span><i class="fa-solid fa-chevron-right text-[10px]"></i></a></li>
                    <li><a href="{{ route('school.visi-misi') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-800 text-gray-700 dark:text-slate-300"><span>Visi, Misi &amp; 5 Pilar</span><i class="fa-solid fa-chevron-right text-[10px]"></i></a></li>
                    <li><a href="{{ route('school.sejarah') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-800 text-gray-700 dark:text-slate-300"><span>Sejarah SIT Robbani</span><i class="fa-solid fa-chevron-right text-[10px]"></i></a></li>
                    <li><a href="{{ route('school.pimpinan') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-800 text-gray-700 dark:text-slate-300"><span>Pimpinan &amp; Kepala Unit</span><i class="fa-solid fa-chevron-right text-[10px]"></i></a></li>
                    <li><a href="{{ route('school.fasilitas') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-800 text-gray-700 dark:text-slate-300"><span>Sarana &amp; Fasilitas</span><i class="fa-solid fa-chevron-right text-[10px]"></i></a></li>
                </ul>
            </div>

            <div class="bg-white dark:bg-[#111a2e] rounded-3xl p-6 shadow-md border border-gray-100 dark:border-slate-800">
                <div class="flex items-center justify-between pb-3 mb-4 border-b border-gray-100 dark:border-slate-800">
                    <h3 class="font-extrabold text-gray-900 dark:text-white text-base">Berita Terbaru</h3>
                    <a href="{{ route('school.berita') }}" class="text-xs font-bold text-[#00843d] hover:underline">Semua &rarr;</a>
                </div>
                <div class="space-y-3">
                    @foreach($recentNews ?? [] as $rn)
                        <a href="{{ route('school.berita.show', $rn['slug']) }}" class="flex items-center gap-3 group">
                            <img src="{{ $rn['image'] ?? '/images/logo-robbani-official.png' }}" alt="{{ $rn['title'] }}" class="w-16 h-16 rounded-xl object-cover shrink-0 bg-gray-100" onerror="this.onerror=null;this.src='/images/logo-robbani-official.png';">
                            <div class="min-w-0">
                                <h4 class="text-xs font-bold text-gray-900 dark:text-white group-hover:text-[#00843d] line-clamp-2">{{ $rn['title'] }}</h4>
                                <span class="text-[10px] text-gray-400">{{ $rn['date'] ?? '' }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
