@extends('school.layouts.master')

@section('title', 'Visi, Misi & 5 Pilar | ' . ($foundationProfile['name'] ?? $settings['school_name']))
@section('meta_description', 'Visi, Misi, dan 5 Pilar Kurikulum Utama Yayasan Generasi Robbani Sumatera Selatan - SIT Robbani Ogan Ilir.')

@section('content')
<div class="bg-gradient-to-r from-emerald-950 via-[#00843d] to-emerald-900 text-white pt-3 pb-10 sm:pt-4 sm:pb-12">
    <x-robbani-watermark mode="hero-overlay" class="mb-4 sm:mb-5" />
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center sm:text-left">
        <nav class="text-xs text-emerald-200 mb-3 flex items-center justify-center sm:justify-start space-x-2">
            <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
            <span>/</span>
            <span>Profil</span>
            <span>/</span>
            <span class="text-amber-300 font-semibold">Visi &amp; Misi</span>
        </nav>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Visi, Misi &amp; 5 Pilar Kurikulum</h1>
        <p class="text-sm text-emerald-100 mt-2 font-light max-w-2xl mx-auto sm:mx-0">
            Arah perjuangan dan fondasi pendidikan Islam terpadu SIT Robbani Ogan Ilir.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-14">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <div class="lg:col-span-8 space-y-8">
            {{-- Visi --}}
            <div class="bg-white dark:bg-[#111a2e] rounded-3xl p-8 sm:p-10 shadow-xl border border-gray-100 dark:border-slate-800 text-center sm:text-left">
                <div class="flex flex-col sm:flex-row items-center gap-3 mb-5">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-100 dark:bg-emerald-950 text-[#00843d] dark:text-emerald-400 flex items-center justify-center text-xl shrink-0">
                        <i class="fa-solid fa-compass"></i>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-[#00843d] dark:text-emerald-400 uppercase tracking-wider block">Arah Strategis</span>
                        <h2 class="text-2xl font-extrabold text-gray-900 dark:text-white">Visi Yayasan</h2>
                    </div>
                </div>
                <div class="bg-gradient-to-r from-emerald-50 to-amber-50 dark:from-slate-800 dark:to-slate-900 p-6 rounded-2xl sm:border-l-4 border-[#00843d]">
                    <p class="text-lg sm:text-xl font-bold text-gray-900 dark:text-white italic leading-relaxed">
                        "{{ $foundationProfile['vision'] ?? '' }}"
                    </p>
                </div>
            </div>

            {{-- Misi --}}
            <div class="bg-white dark:bg-[#111a2e] rounded-3xl p-8 sm:p-10 shadow-xl border border-gray-100 dark:border-slate-800 text-center sm:text-left">
                <div class="flex flex-col sm:flex-row items-center gap-3 mb-6">
                    <div class="w-12 h-12 rounded-2xl bg-amber-100 dark:bg-amber-950 text-amber-600 dark:text-amber-400 flex items-center justify-center text-xl shrink-0">
                        <i class="fa-solid fa-list-check"></i>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-amber-600 dark:text-amber-400 uppercase tracking-wider block">Komitmen Utama</span>
                        <h2 class="text-2xl font-extrabold text-gray-900 dark:text-white">Misi Yayasan</h2>
                    </div>
                </div>
                <div class="space-y-4">
                    @foreach($foundationProfile['missions'] ?? [] as $idx => $m)
                        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-3 sm:gap-4 p-4 rounded-2xl bg-gray-50 dark:bg-slate-900 border border-gray-100 dark:border-slate-800">
                            <div class="w-9 h-9 rounded-xl bg-[#00843d] text-white font-black text-sm flex items-center justify-center shrink-0">
                                {{ $idx + 1 }}
                            </div>
                            <p class="text-sm text-gray-700 dark:text-slate-300 leading-relaxed">{{ $m }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- 5 Pilar --}}
            <div class="bg-white dark:bg-[#111a2e] rounded-3xl p-8 sm:p-10 shadow-xl border border-gray-100 dark:border-slate-800 text-center sm:text-left">
                <div class="flex flex-col sm:flex-row items-center gap-3 mb-6">
                    <div class="w-12 h-12 rounded-2xl bg-sky-100 dark:bg-sky-950 text-sky-600 dark:text-sky-400 flex items-center justify-center text-xl shrink-0">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-sky-600 dark:text-sky-400 uppercase tracking-wider block">Kekhasan JSIT</span>
                        <h2 class="text-2xl font-extrabold text-gray-900 dark:text-white">5 Pilar Kurikulum SIT Robbani</h2>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($foundationProfile['pillars'] ?? [] as $idx => $p)
                        @php
                            $pillarIcons = ['fa-book-quran', 'fa-hand-holding-heart', 'fa-graduation-cap', 'fa-laptop-code', 'fa-handshake'];
                        @endphp
                        <div class="p-5 rounded-2xl bg-emerald-50/60 dark:bg-slate-900 border border-emerald-100 dark:border-slate-800 space-y-2 text-center sm:text-left">
                            <div class="w-10 h-10 rounded-xl bg-[#00843d] text-white flex items-center justify-center text-sm mx-auto sm:mx-0">
                                @if(!empty($p['icon']) && str_contains($p['icon'], 'fa-'))
                                    <i class="{{ $p['icon'] }}"></i>
                                @else
                                    <i class="fa-solid {{ $pillarIcons[$idx % count($pillarIcons)] }}"></i>
                                @endif
                            </div>
                            <h3 class="font-bold text-sm text-gray-900 dark:text-white">{{ $p['title'] ?? '' }}</h3>
                            <p class="text-xs text-gray-600 dark:text-slate-300 leading-relaxed">{{ $p['desc'] ?? '' }}</p>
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
                    <li><a href="{{ route('school.visi-misi') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl bg-emerald-50 dark:bg-slate-800 text-[#00843d] dark:text-emerald-400 font-bold"><span>Visi, Misi &amp; 5 Pilar</span><i class="fa-solid fa-chevron-right text-[10px]"></i></a></li>
                    <li><a href="{{ route('school.sejarah') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-800 text-gray-700 dark:text-slate-300"><span>Sejarah SIT Robbani</span><i class="fa-solid fa-chevron-right text-[10px]"></i></a></li>
                    <li><a href="{{ route('school.pimpinan') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-800 text-gray-700 dark:text-slate-300"><span>Pimpinan &amp; Kepala Unit</span><i class="fa-solid fa-chevron-right text-[10px]"></i></a></li>
                    <li><a href="{{ route('school.fasilitas') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-800 text-gray-700 dark:text-slate-300"><span>Sarana &amp; Fasilitas</span><i class="fa-solid fa-chevron-right text-[10px]"></i></a></li>
                </ul>
            </div>
        </aside>
    </div>
</div>
@endsection
