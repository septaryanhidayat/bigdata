@extends('school.layouts.master')

@section('title', 'Galeri Video & Dokumentasi | ' . ($settings['school_name'] ?? 'SIT Robbani Ogan Ilir'))
@section('meta_description', 'Kumpulan video dokumentasi kegiatan, wisuda tahfidz, manasik haji cilik, dan profil unit SIT Robbani Ogan Ilir.')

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
            <span class="text-amber-300 font-semibold">Galeri Video</span>
        </nav>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Galeri Video SIT Robbani</h1>
        <p class="text-sm text-emerald-100 mt-2 font-light max-w-2xl mx-auto sm:mx-0">
            Dokumentasi audio visual resmi dari kanal YouTube SIT Robbani Ogan Ilir: after movie kegiatan, wisuda tahfidz, dan profil unit.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-14 space-y-10"
     x-data="{ selectedCat: '{{ $activeCategory ?? 'all' }}' }">

    {{-- Category Filter Pills --}}
    <div class="flex flex-wrap items-center justify-center gap-2">
        <button type="button" @click="selectedCat = 'all'"
                :class="selectedCat === 'all' ? 'bg-[#00843d] text-white border-[#00843d] shadow' : 'bg-white dark:bg-[#111a2e] text-slate-700 dark:text-slate-200 border-slate-200 dark:border-slate-700 hover:border-[#00843d]'"
                class="px-4 py-2 rounded-full text-xs font-bold border transition cursor-pointer">
            Semua Video ({{ count($videoList ?? []) }})
        </button>
        @foreach($categories ?? [] as $cat)
            <button type="button" @click="selectedCat = {{ Js::from($cat) }}"
                    :class="selectedCat === {{ Js::from($cat) }} ? 'bg-[#00843d] text-white border-[#00843d] shadow' : 'bg-white dark:bg-[#111a2e] text-slate-700 dark:text-slate-200 border-slate-200 dark:border-slate-700 hover:border-[#00843d]'"
                    class="px-4 py-2 rounded-full text-xs font-bold border transition cursor-pointer">
                {{ $cat }}
            </button>
        @endforeach
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
        @forelse($videoList ?? [] as $vid)
            @php
                $ytId = $vid['youtube_id'] ?? '';
                $vCat = $vid['category'] ?? 'Dokumentasi';
                $vThumb = $vid['thumbnail'] ?? ($vid['image'] ?? ($ytId ? "https://img.youtube.com/vi/{$ytId}/hqdefault.jpg" : '/images/logo-robbani-official.png'));
            @endphp
            <div x-show="selectedCat === 'all' || selectedCat === {{ Js::from($vCat) }}"
                 class="bg-white dark:bg-[#111a2e] rounded-3xl overflow-hidden shadow-md hover:shadow-xl border border-gray-100 dark:border-slate-800 flex flex-col justify-between group">
                <div>
                    <button type="button"
                            class="w-full relative pb-[56.25%] h-0 bg-black overflow-hidden cursor-pointer block focus:outline-none"
                            onclick="playRobbaniVideo(this, '{{ e($ytId) }}', '{{ e(addslashes($vid['title'] ?? '')) }}')"
                            aria-label="Putar video: {{ $vid['title'] ?? '' }}">
                        <img src="{{ $vThumb }}" alt="{{ $vid['title'] ?? '' }}" loading="lazy"
                             class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        <x-robbani-watermark mode="media-scrim" size="sm" />
                        <div class="absolute inset-0 bg-black/30 group-hover:bg-black/15 transition flex items-center justify-center">
                            <div class="w-14 h-14 rounded-full bg-red-600/95 text-white flex items-center justify-center shadow-xl group-hover:scale-110 transition">
                                <i class="fa-solid fa-play text-xl ml-1"></i>
                            </div>
                        </div>
                        @if(!empty($vid['duration']))
                            <span class="absolute bottom-2.5 right-2.5 bg-black/80 text-white text-[10px] font-bold px-2 py-0.5 rounded">{{ $vid['duration'] }}</span>
                        @endif
                    </button>
                    <div class="p-6 text-center sm:text-left">
                        <span class="inline-block text-[10px] font-bold uppercase tracking-wider text-[#00843d] dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/60 px-2.5 py-0.5 rounded-full mb-2">
                            {{ $vCat }}
                        </span>
                        <h3 class="font-extrabold text-sm sm:text-base text-gray-900 dark:text-white group-hover:text-[#00843d] dark:group-hover:text-emerald-400 transition line-clamp-2 leading-snug">
                            {{ $vid['title'] ?? '' }}
                        </h3>
                        @if(!empty($vid['desc']))
                            <p class="text-xs text-gray-600 dark:text-slate-300 line-clamp-3 mt-2 leading-relaxed">
                                {{ strip_tags($vid['desc']) }}
                            </p>
                        @endif
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-gray-100 dark:border-slate-800 flex items-center justify-between text-xs text-gray-500 dark:text-slate-400">
                    <span class="inline-flex items-center text-red-600 dark:text-red-400 font-bold">
                        <i class="fa-brands fa-youtube mr-1.5 text-sm"></i> SIT Robbani TV
                    </span>
                    <span>Ogan Ilir</span>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-16 text-gray-500 bg-white dark:bg-[#111a2e] rounded-3xl border border-gray-100 dark:border-slate-800">
                <i class="fa-solid fa-video text-4xl text-gray-300 mb-3 block"></i>
                <span>Belum ada video dokumentasi yang tersedia.</span>
            </div>
        @endforelse
    </div>
</div>

@push('scripts')
<script>
function playRobbaniVideo(el, id, title) {
    if (!id) return;
    el.onclick = null;
    const iframe = document.createElement('iframe');
    iframe.className = 'absolute inset-0 w-full h-full';
    iframe.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(id) + '?autoplay=1&rel=0';
    iframe.title = title || 'YouTube Video';
    iframe.frameBorder = '0';
    iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
    iframe.allowFullscreen = true;
    el.innerHTML = '';
    el.appendChild(iframe);
}
</script>
@endpush
@endsection
