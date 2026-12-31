@extends('school.layouts.master')

@section('title', 'Sejarah SIT Robbani | ' . ($foundationProfile['name'] ?? $settings['school_name']))
@section('meta_description', 'Perjalanan sejarah berdirinya Yayasan Generasi Robbani Sumatera Selatan dan perkembangan unit pendidikan SIT Robbani Ogan Ilir.')

@section('content')
@php
    $sj = $sejarahData ?? (new \App\Http\Controllers\SchoolWebsiteController())->getSejarahData();
    $sjItems = $sj['items'] ?? [];
@endphp

<div class="bg-gradient-to-r from-emerald-950 via-[#00843d] to-emerald-900 text-white pt-3 pb-10 sm:pt-4 sm:pb-12">
    <x-robbani-watermark mode="hero-overlay" class="mb-4 sm:mb-5" />
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center sm:text-left">
        <nav class="text-xs text-emerald-200 mb-3 flex items-center justify-center sm:justify-start space-x-2">
            <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
            <span>/</span>
            <span>Profil</span>
            <span>/</span>
            <span class="text-amber-300 font-semibold">Sejarah</span>
        </nav>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">{{ $sj['title'] ?? 'Sejarah SIT Robbani Ogan Ilir' }}</h1>
        <p class="text-sm text-emerald-100 mt-2 font-light max-w-2xl mx-auto sm:mx-0">
            {{ $sj['subtitle'] ?? ('Jejak pengabdian Yayasan Generasi Robbani Sumatera Selatan sejak tahun ' . ($foundationProfile['founded_year'] ?? '2014') . '.') }}
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-14">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <div class="lg:col-span-8">
            <div class="bg-white dark:bg-[#111a2e] rounded-3xl p-8 sm:p-10 shadow-xl border border-gray-100 dark:border-slate-800 space-y-6">
                <div class="flex flex-col sm:flex-row items-center text-center sm:text-left gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-100 dark:bg-emerald-950 text-[#00843d] dark:text-emerald-400 flex items-center justify-center text-xl shrink-0">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-[#00843d] dark:text-emerald-400 uppercase tracking-wider">{{ $sj['badge'] ?? 'Rekam Jejak' }}</span>
                        <h2 class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ $sj['title'] ?? 'Perjalanan & Perkembangan' }}</h2>
                    </div>
                </div>

                <div class="space-y-6 border-l-2 border-[#00843d]/40 pl-6 ml-3">
                    @foreach($sjItems as $idx => $item)
                        <div class="relative">
                            <span class="w-3.5 h-3.5 rounded-full {{ $idx === count($sjItems) - 1 ? 'bg-[#f59e0b]' : 'bg-[#00843d]' }} border-2 border-white dark:border-slate-900 absolute -left-[32px] top-1.5"></span>
                            <span class="text-xs font-black text-[#f59e0b] uppercase">{{ $item['year'] ?? ($item['badge'] ?? '') }}</span>
                            <h3 class="font-extrabold text-base text-gray-900 dark:text-white mt-0.5">{{ $item['title'] ?? '' }}</h3>
                            <p class="text-sm text-gray-600 dark:text-slate-300 mt-1 leading-relaxed">
                                {{ $item['desc'] ?? '' }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <aside class="lg:col-span-4 space-y-6">
            <div class="bg-white dark:bg-[#111a2e] rounded-3xl p-6 shadow-md border border-gray-100 dark:border-slate-800">
                <h3 class="font-extrabold text-gray-900 dark:text-white text-base pb-3 mb-4 border-b border-gray-100 dark:border-slate-800">Navigasi Profil</h3>
                <ul class="space-y-2 text-xs font-semibold">
                    <li><a href="{{ route('school.sambutan') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-800 text-gray-700 dark:text-slate-300"><span>Sambutan Ketua Yayasan</span><i class="fa-solid fa-chevron-right text-[10px]"></i></a></li>
                    <li><a href="{{ route('school.profil') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-800 text-gray-700 dark:text-slate-300"><span>Profil Singkat Yayasan</span><i class="fa-solid fa-chevron-right text-[10px]"></i></a></li>
                    <li><a href="{{ route('school.visi-misi') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-800 text-gray-700 dark:text-slate-300"><span>Visi, Misi &amp; 5 Pilar</span><i class="fa-solid fa-chevron-right text-[10px]"></i></a></li>
                    <li><a href="{{ route('school.sejarah') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl bg-emerald-50 dark:bg-slate-800 text-[#00843d] dark:text-emerald-400 font-bold"><span>Sejarah SIT Robbani</span><i class="fa-solid fa-chevron-right text-[10px]"></i></a></li>
                    <li><a href="{{ route('school.pimpinan') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-800 text-gray-700 dark:text-slate-300"><span>Pimpinan &amp; Kepala Unit</span><i class="fa-solid fa-chevron-right text-[10px]"></i></a></li>
                    <li><a href="{{ route('school.fasilitas') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-800 text-gray-700 dark:text-slate-300"><span>Sarana &amp; Fasilitas</span><i class="fa-solid fa-chevron-right text-[10px]"></i></a></li>
                </ul>
            </div>
        </aside>
    </div>
</div>
@endsection
