@extends('school.layouts.master')

@section('title', 'Galeri Dokumentasi Foto | ' . ($settings['school_name'] ?? 'SIT Robbani Ogan Ilir'))
@section('meta_description', 'Album foto kegiatan belajar mengajar, tahfidz Al-Qur\'an, pembiasaan ibadah, dan prestasi siswa SIT Robbani Ogan Ilir.')

@section('content')
{{-- HERO HEADER (Mirrored from PPRU) --}}
<div class="bg-gradient-to-r from-emerald-950 via-[#00843d] to-emerald-900 text-white pt-3 pb-10 sm:pt-4 sm:pb-12">
    <x-robbani-watermark mode="hero-overlay" class="mb-4 sm:mb-5" />
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center sm:text-left">
        <nav class="text-xs text-emerald-200 mb-3 flex items-center justify-center sm:justify-start space-x-2">
            <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
            <span>/</span>
            <span>Galeri</span>
            <span>/</span>
            <span class="text-amber-300 font-semibold">Galeri Foto</span>
        </nav>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Galeri Foto SIT Robbani</h1>
        <p class="text-sm text-emerald-100 mt-2 font-light max-w-2xl mx-auto sm:mx-0">
            Rekam jejak visual dinamika belajar, pembiasaan karakter Islami, kegiatan unit KB/TKIT, SD IT, SMP IT, dan SMA IT Plus Robbani Ogan Ilir.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-14 space-y-10"
     x-data="{
         selectedCat: '{{ $activeCategory ?? 'all' }}',
         lightboxOpen: false,
         activeImg: '',
         activeTitle: '',
         activeDesc: ''
     }">

    {{-- Category Filter Pills --}}
    <div class="flex flex-wrap items-center justify-center gap-2">
        <button type="button" @click="selectedCat = 'all'"
                :class="selectedCat === 'all' ? 'bg-[#00843d] text-white border-[#00843d] shadow' : 'bg-white dark:bg-[#111a2e] text-slate-700 dark:text-slate-200 border-slate-200 dark:border-slate-700 hover:border-[#00843d]'"
                class="px-4 py-2 rounded-full text-xs font-bold border transition cursor-pointer">
            Semua Foto ({{ count($galleryList ?? []) }})
        </button>
        @foreach($categories ?? [] as $cat)
            <button type="button" @click="selectedCat = {{ Js::from($cat) }}"
                    :class="selectedCat === {{ Js::from($cat) }} ? 'bg-[#00843d] text-white border-[#00843d] shadow' : 'bg-white dark:bg-[#111a2e] text-slate-700 dark:text-slate-200 border-slate-200 dark:border-slate-700 hover:border-[#00843d]'"
                    class="px-4 py-2 rounded-full text-xs font-bold border transition cursor-pointer">
                {{ $cat }}
            </button>
        @endforeach
    </div>

    {{-- Photo Grid --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
        @forelse($galleryList ?? [] as $idx => $img)
            @php
                $imgUrl = $img['image'] ?? ($img['url'] ?? '');
                $imgCat = $img['category'] ?? 'Kegiatan';
                $imgTitle = $img['title'] ?? 'Dokumentasi SIT Robbani';
                $imgDesc = $img['desc'] ?? '';
            @endphp
            @if(!empty($imgUrl))
                <div x-show="selectedCat === 'all' || selectedCat === {{ Js::from($imgCat) }}"
                     class="group relative rounded-2xl overflow-hidden bg-gray-100 dark:bg-slate-800 shadow-md hover:shadow-2xl transition transform hover:-translate-y-1 aspect-square cursor-pointer border border-gray-100 dark:border-slate-800"
                     @click="activeImg = {{ Js::from($imgUrl) }}; activeTitle = {{ Js::from($imgTitle) }}; activeDesc = {{ Js::from($imgDesc) }}; lightboxOpen = true">
                    <img src="{{ $imgUrl }}" alt="{{ $imgTitle }}" loading="lazy"
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-500"
                         onerror="this.onerror=null;this.src='/images/logo-robbani-official.png';this.className='w-full h-full object-contain p-4 bg-white';">
                    <x-robbani-watermark mode="media-scrim" size="sm" />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/15 to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex flex-col justify-end p-4">
                        <span class="text-[10px] font-bold uppercase text-amber-300">{{ $imgCat }}</span>
                        <span class="text-white text-xs font-bold line-clamp-2 leading-snug mt-0.5">{{ $imgTitle }}</span>
                        <span class="text-[10px] text-emerald-300 mt-1 font-semibold inline-flex items-center">
                            <i class="fa-solid fa-magnifying-glass-plus mr-1"></i> Perbesar Foto
                        </span>
                    </div>
                </div>
            @endif
        @empty
            <div class="col-span-full text-center py-16 text-gray-500 bg-white dark:bg-[#111a2e] rounded-3xl border border-gray-100 dark:border-slate-800">
                <i class="fa-regular fa-images text-4xl text-gray-300 mb-3 block"></i>
                <span>Belum ada foto dokumentasi yang dipublikasikan.</span>
            </div>
        @endforelse
    </div>

    {{-- Lightbox Modal --}}
    <div x-show="lightboxOpen" x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         class="fixed inset-0 z-[70] bg-black/90 flex items-center justify-center p-4 backdrop-blur-sm"
         @keydown.escape.window="lightboxOpen = false">
        <button @click="lightboxOpen = false" type="button" class="absolute top-5 right-5 w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center text-xl cursor-pointer" aria-label="Tutup">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <div class="max-w-4xl w-full flex flex-col items-center" @click.away="lightboxOpen = false">
            <div class="relative rounded-2xl overflow-hidden shadow-2xl border border-white/20 bg-slate-950">
                <x-robbani-watermark mode="media-scrim" size="lg" />
                <img :src="activeImg" :alt="activeTitle" class="max-h-[75vh] w-auto object-contain block mx-auto">
            </div>
            <p class="text-white text-sm font-bold mt-4 text-center px-4" x-text="activeTitle"></p>
            <p x-show="activeDesc" class="text-slate-300 text-xs mt-1 text-center max-w-xl px-4" x-text="activeDesc"></p>
        </div>
    </div>
</div>
@endsection
