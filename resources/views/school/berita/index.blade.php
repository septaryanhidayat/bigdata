@extends('school.layouts.master')

@section('title', 'Berita Sekolah & Pengumuman | ' . ($settings['school_name'] ?? 'SIT Robbani Ogan Ilir'))
@section('meta_description', 'Informasi resmi seputar Haflah, Wisuda Tahfidz, Prestasi Siswa, dan Kegiatan Unit KB/TKIT, SD IT, SMP IT, SMA IT Plus Robbani Ogan Ilir.')

@section('content')
<div class="bg-gradient-to-r from-emerald-950 via-[#00843d] to-emerald-900 text-white pt-3 pb-10 sm:pt-4 sm:pb-12">
    <x-robbani-watermark mode="hero-overlay" class="mb-4 sm:mb-5" />
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center sm:text-left">
        <nav class="text-xs text-emerald-200 mb-3 flex items-center justify-center sm:justify-start space-x-2">
            <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
            <span>/</span>
            <span>Informasi</span>
            <span>/</span>
            <span class="text-amber-300 font-semibold">Berita Sekolah</span>
        </nav>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Berita, Kegiatan &amp; Prestasi</h1>
        <p class="text-sm text-emerald-100 mt-2 font-light max-w-2xl mx-auto sm:mx-0">
            Seluruh berita resmi yayasan serta kegiatan unit KB/TKIT, SD IT, SMP IT, dan SMA IT Plus Robbani Ogan Ilir.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-8"
     x-data="{ activeCategory: '{{ $activeCategory ?? 'all' }}', searchQuery: {{ Js::from(request('q', '')) }} }">

    {{-- Filter & Search Bar --}}
    <div class="bg-white dark:bg-[#111a2e] rounded-3xl p-4 sm:p-5 shadow-sm border border-gray-100 dark:border-slate-800 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center justify-center lg:justify-start gap-2">
            @foreach([
                ['key' => 'all', 'label' => 'Semua Berita'],
                ['key' => 'tkit', 'label' => 'KB/TKIT'],
                ['key' => 'sdit', 'label' => 'SD IT'],
                ['key' => 'smpit', 'label' => 'SMP IT'],
                ['key' => 'smait', 'label' => 'SMA IT Plus'],
                ['key' => 'yayasan', 'label' => 'Yayasan'],
            ] as $tab)
                <button type="button" @click="activeCategory = '{{ $tab['key'] }}'"
                        :class="activeCategory === '{{ $tab['key'] }}' ? 'bg-[#00843d] text-white border-[#00843d] shadow-sm' : 'bg-gray-50 dark:bg-slate-900 text-slate-700 dark:text-slate-300 border-gray-200 dark:border-slate-700 hover:border-[#00843d]'"
                        class="px-4 py-1.5 rounded-full text-xs font-bold border transition cursor-pointer">
                    {{ $tab['label'] }}
                </button>
            @endforeach
        </div>
        <div class="relative w-full lg:w-72 shrink-0">
            <input type="text" x-model="searchQuery" placeholder="Cari judul berita..."
                   class="w-full rounded-full bg-gray-50 dark:bg-slate-900 border border-gray-200 dark:border-slate-700 pl-9 pr-4 py-2 text-xs focus:ring-2 focus:ring-[#00843d] focus:border-[#00843d]">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-2.5 text-gray-400 text-xs"></i>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6">
        @foreach($newsList as $news)
            @php
                $u = strtolower($news['unit'] ?? 'yayasan');
                $rawCat = strtolower($news['category'] ?? 'berita');
                $rawCatCompact = str_replace(' ', '', $rawCat);
                $rawTitle = strtolower($news['title'] ?? '');
                $badgeBg = match($u) {
                    'tkit' => 'bg-amber-600 text-white',
                    'sdit' => 'bg-[#00843d] text-white',
                    'smpit' => 'bg-sky-600 text-white',
                    'smait' => 'bg-indigo-600 text-white',
                    default => 'bg-slate-800 text-white'
                };
            @endphp
            <article x-show="(activeCategory === 'all' || activeCategory === '{{ $u }}' || {{ Js::from($rawCatCompact) }}.includes(activeCategory)) && (!searchQuery || {{ Js::from($rawTitle) }}.includes(searchQuery.toLowerCase()) || {{ Js::from($rawCat) }}.includes(searchQuery.toLowerCase()))"
                     class="bg-white dark:bg-[#111a2e] border border-gray-100 dark:border-slate-800 rounded-3xl overflow-hidden flex flex-col justify-between group shadow-sm hover:shadow-xl hover:border-[#00843d]/50 transition-all">
                <div>
                    <a href="{{ route('school.berita.show', $news['slug'] ?? \Illuminate\Support\Str::slug($news['title'])) }}" class="block relative h-44 bg-slate-900 overflow-hidden">
                        <img src="{{ $news['image'] }}" alt="{{ $news['title'] }}" loading="lazy"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                             onerror="this.onerror=null; this.src='/images/logo-robbani-official.png'; this.className='w-full h-full object-contain p-4 bg-white';">
                        <x-robbani-watermark mode="media-scrim" size="sm" />
                        <span class="absolute bottom-3 left-3 px-2.5 py-1 rounded-full {{ $badgeBg }} font-bold text-[10px] shadow-sm z-10">
                            {{ $news['category'] ?? 'Berita' }}
                        </span>
                    </a>
                    <div class="p-5 space-y-2 text-center sm:text-left">
                        <span class="text-[10px] font-semibold text-gray-400 flex items-center justify-center sm:justify-start gap-1.5">
                            <i class="fa-regular fa-calendar text-[#00843d]"></i>
                            <span>{{ $news['date'] }}</span>
                        </span>
                        <h2 class="text-xs sm:text-sm font-extrabold text-gray-900 dark:text-white line-clamp-2 group-hover:text-[#00843d] dark:group-hover:text-emerald-400 transition leading-snug">
                            <a href="{{ route('school.berita.show', $news['slug'] ?? \Illuminate\Support\Str::slug($news['title'])) }}">{{ $news['title'] }}</a>
                        </h2>
                        <p class="text-xs text-gray-600 dark:text-slate-300 line-clamp-3 leading-relaxed">
                            {{ $news['excerpt'] ?? $news['summary'] ?? '' }}
                        </p>
                    </div>
                </div>
                <div class="px-5 pb-5 pt-2 border-t border-gray-100 dark:border-slate-800 text-center sm:text-left">
                    <a href="{{ route('school.berita.show', $news['slug'] ?? \Illuminate\Support\Str::slug($news['title'])) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#00843d] dark:text-emerald-400 hover:underline">
                        <span>Baca Selengkapnya</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
            </article>
        @endforeach
    </div>
</div>
@endsection
