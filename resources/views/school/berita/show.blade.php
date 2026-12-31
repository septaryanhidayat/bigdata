@extends('school.layouts.master')

@php
    $plainDesc = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($news['content'] ?? ''))), 160);
    $rawNewsImg = $news['image'] ?? '/images/logo-robbani-official.png';
    $fullNewsImg = str_starts_with($rawNewsImg, 'http') ? $rawNewsImg : asset(ltrim($rawNewsImg, '/'));
    $displayCategory = str_replace(['SDIT', 'SMPIT', 'SMAIT'], ['SD IT', 'SMP IT', 'SMA IT Plus'], $news['category'] ?? 'Berita');
@endphp

@section('title', ($news['title'] ?? 'Berita') . ' | ' . ($settings['school_name'] ?? 'SIT Robbani Ogan Ilir'))
@section('meta_description', $plainDesc)
@section('og_type', 'article')
@section('og_image', $fullNewsImg)

@push('head_meta')
    <script type="application/ld+json">
    {!! json_encode([
      '@context' => 'https://schema.org',
      '@type' => 'NewsArticle',
      'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => url()->current()],
      'headline' => $news['title'] ?? '',
      'image' => [$fullNewsImg],
      'datePublished' => date('c', strtotime($news['date'] ?? 'now')),
      'dateModified' => date('c'),
      'author' => ['@type' => 'Organization', 'name' => $news['author'] ?? 'Humas SIT Robbani', 'url' => url('/')],
      'publisher' => [
        '@type' => 'EducationalOrganization',
        'name' => 'SIT Robbani Ogan Ilir',
        'logo' => ['@type' => 'ImageObject', 'url' => url('/images/logo-robbani-official.png')]
      ],
      'description' => $plainDesc
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush

@section('content')
{{-- Official Watermark: Varian Berwarna on Light Portal Header, Varian Putih Transparan on Dark Mode --}}
<x-robbani-watermark mode="portal-bar" variant="adaptive" />

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        {{-- Main News Article Column --}}
        <article class="lg:col-span-8 space-y-6">
            <div class="space-y-3 text-center sm:text-left">
                <nav class="flex flex-wrap items-center justify-center sm:justify-start gap-1.5 text-xs font-semibold text-gray-500 dark:text-slate-400">
                    <a href="{{ route('home') }}" class="hover:text-[#00843d]">Beranda</a>
                    <span>/</span>
                    <a href="{{ route('school.berita') }}" class="hover:text-[#00843d]">Berita</a>
                    <span>/</span>
                    <span class="text-gray-800 dark:text-slate-200 font-bold">{{ $displayCategory }}</span>
                </nav>

                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#00843d] text-white uppercase">
                        {{ $displayCategory }}
                    </span>
                    <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 dark:bg-slate-800 text-[#00843d] dark:text-emerald-300 border border-emerald-200 dark:border-slate-700">
                        Publikasi Resmi
                    </span>
                </div>

                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black text-gray-900 dark:text-white leading-tight tracking-tight">
                    {{ $news['title'] }}
                </h1>

                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-3 text-xs font-semibold text-gray-500 dark:text-slate-400 border-y border-gray-200 dark:border-slate-800 py-3">
                    <span class="inline-flex items-center gap-1.5 text-gray-900 dark:text-slate-200 font-bold">
                        <i class="fa-regular fa-user text-[#00843d]"></i>
                        {{ $news['author'] ?? 'Humas SIT Robbani' }}
                    </span>
                    <span>&bull;</span>
                    <span class="inline-flex items-center gap-1.5">
                        <i class="fa-regular fa-calendar text-amber-500"></i>
                        {{ $news['date'] ?? '' }}
                    </span>
                    <span>&bull;</span>
                    <a href="#komentar" class="inline-flex items-center gap-1.5 hover:text-[#00843d]">
                        <i class="fa-regular fa-comments text-[#00843d]"></i>
                        {{ $commentsCount ?? 0 }} Komentar
                    </a>
                </div>
            </div>

            {{-- Featured Image --}}
            <div class="bg-white dark:bg-[#111a2e] rounded-3xl overflow-hidden border border-gray-200/80 dark:border-slate-800 shadow-sm">
                <div class="relative w-full bg-gray-100 dark:bg-slate-950 flex items-center justify-center pt-10 pb-3 px-3 sm:pt-12 sm:pb-5 sm:px-5 overflow-hidden min-h-[220px]">
                    <x-robbani-watermark mode="media-scrim" size="md" />
                    <img src="{{ $news['image'] }}"
                         alt="{{ $news['title'] }}"
                         class="w-auto h-auto max-w-full max-h-[620px] object-contain rounded-2xl mx-auto block"
                         loading="eager"
                         onerror="this.onerror=null; this.src='/images/logo-robbani-official.png'; this.className='w-40 h-40 p-4 object-contain mx-auto';">
                </div>
                <div class="p-3 bg-gray-50 dark:bg-slate-900 text-[11px] text-gray-500 dark:text-slate-400 text-center font-semibold border-t border-gray-100 dark:border-slate-800">
                    Dokumentasi kegiatan {{ $displayCategory }} SIT Robbani Ogan Ilir.
                </div>
            </div>

            {{-- Article Rich Content (Sanitized against XSS) --}}
            <div class="bg-white dark:bg-[#111a2e] p-5 sm:p-8 lg:p-9 rounded-3xl border border-gray-200/80 dark:border-slate-800 shadow-sm text-gray-800 dark:text-slate-200 prose-content">
                {!! \App\Services\HtmlSanitizer::cleanRichHtml($news['content'] ?? '') !!}
            </div>

            {{-- Share Bar --}}
            <div class="p-4 sm:p-5 rounded-2xl bg-white dark:bg-[#111a2e] border border-gray-200/80 dark:border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-3 text-center sm:text-left shadow-xs">
                <div>
                    <span class="text-xs font-extrabold text-gray-900 dark:text-white uppercase tracking-wider block">Bagikan Berita Ini</span>
                    <span class="text-[11px] text-gray-500 dark:text-slate-400">Sebarkan kabar kegiatan SIT Robbani Ogan Ilir</span>
                </div>
                <div class="flex items-center justify-center gap-2 shrink-0">
                    <a href="https://api.whatsapp.com/send?text={{ urlencode($news['title'] . ' ' . request()->fullUrl()) }}" target="_blank" rel="noopener" title="WhatsApp" class="w-9 h-9 rounded-xl bg-[#25D366] hover:opacity-90 text-white flex items-center justify-center transition">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" target="_blank" rel="noopener" title="Facebook" class="w-9 h-9 rounded-xl bg-[#1877F2] hover:opacity-90 text-white flex items-center justify-center transition">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="https://t.me/share/url?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($news['title']) }}" target="_blank" rel="noopener" title="Telegram" class="w-9 h-9 rounded-xl bg-[#229ED9] hover:opacity-90 text-white flex items-center justify-center transition">
                        <i class="fa-brands fa-telegram"></i>
                    </a>
                    <a href="https://twitter.com/intent/tweet?text={{ urlencode($news['title']) }}&url={{ urlencode(request()->fullUrl()) }}" target="_blank" rel="noopener" title="X" class="w-9 h-9 rounded-xl bg-gray-900 hover:bg-black text-white flex items-center justify-center transition">
                        <i class="fa-brands fa-x-twitter"></i>
                    </a>
                    <button type="button" onclick="navigator.clipboard.writeText(window.location.href);" title="Salin Tautan" class="w-9 h-9 rounded-xl bg-gray-200 dark:bg-slate-800 hover:bg-[#00843d] hover:text-white text-gray-700 dark:text-slate-200 flex items-center justify-center transition cursor-pointer">
                        <i class="fa-solid fa-link text-xs"></i>
                    </button>
                </div>
            </div>

            {{-- Comments Section --}}
            @include('school.partials.comments', [
                'post' => $news,
                'postType' => 'berita',
                'canonicalSlug' => $canonicalSlug ?? ($news['slug'] ?? ''),
                'comments' => $comments ?? collect(),
                'commentsCount' => $commentsCount ?? 0,
            ])

            {{-- Bottom Navigation --}}
            <div class="pt-2 flex flex-col sm:flex-row items-center justify-between gap-3">
                <a href="{{ route('school.berita') }}" class="w-full sm:w-auto px-5 py-3 rounded-2xl bg-white dark:bg-[#111a2e] border border-gray-200 dark:border-slate-800 text-gray-800 dark:text-slate-200 font-bold text-xs hover:border-[#00843d] transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i>
                    <span>Lihat Semua Berita</span>
                </a>
                <a href="{{ route('home') }}" class="w-full sm:w-auto px-5 py-3 rounded-2xl bg-[#00843d] hover:bg-emerald-800 text-white font-bold text-xs transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-house text-[10px]"></i>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>
        </article>

        {{-- Right Sidebar --}}
        <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">
            {{-- Berita Terkini --}}
            <div class="bg-white dark:bg-[#111a2e] p-5 rounded-3xl border border-gray-200/80 dark:border-slate-800 shadow-sm space-y-4">
                <div class="flex items-center justify-between border-b border-gray-100 dark:border-slate-800 pb-3">
                    <h4 class="font-extrabold text-xs text-gray-900 dark:text-white uppercase tracking-wider flex items-center gap-2">
                        <i class="fa-regular fa-newspaper text-[#00843d]"></i>
                        <span>Berita Terkini</span>
                    </h4>
                    <a href="{{ route('school.berita') }}" class="text-xs font-bold text-[#00843d] dark:text-emerald-400 hover:underline">Semua</a>
                </div>
                <div class="space-y-3">
                    @foreach($recentNews as $rn)
                    <a href="{{ route('school.berita.show', $rn['slug'] ?? \Illuminate\Support\Str::slug($rn['title'])) }}" class="flex items-center gap-3 group p-2 rounded-2xl hover:bg-gray-50 dark:hover:bg-slate-900 transition">
                        <div class="w-20 h-16 rounded-xl overflow-hidden bg-gray-100 dark:bg-slate-800 shrink-0">
                            <img src="{{ $rn['image'] }}" alt="{{ $rn['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" onerror="this.onerror=null; this.src='/images/logo-robbani-official.png';">
                        </div>
                        <div class="min-w-0 flex-1 space-y-0.5 text-left">
                            <span class="text-[10px] font-bold text-[#00843d] dark:text-emerald-400 uppercase block">{{ str_replace(['SDIT','SMPIT','SMAIT'], ['SD IT','SMP IT','SMA IT Plus'], $rn['category'] ?? 'Berita') }}</span>
                            <h5 class="text-xs font-bold text-gray-900 dark:text-white group-hover:text-[#00843d] line-clamp-2 leading-snug">{{ $rn['title'] }}</h5>
                            <span class="text-[10px] text-gray-400 block">{{ $rn['date'] ?? '' }}</span>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>

            {{-- Unit Pendidikan --}}
            <div class="bg-white dark:bg-[#111a2e] p-5 rounded-3xl border border-gray-200/80 dark:border-slate-800 shadow-sm space-y-3">
                <h4 class="font-extrabold text-xs text-gray-900 dark:text-white uppercase tracking-wider flex items-center justify-center sm:justify-start gap-2 border-b border-gray-100 dark:border-slate-800 pb-3">
                    <i class="fa-solid fa-school text-[#00843d]"></i>
                    <span>Unit Pendidikan</span>
                </h4>
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('school.unit', 'tkit') }}" class="p-2.5 rounded-xl bg-emerald-50 dark:bg-slate-900 border border-emerald-100 dark:border-slate-800 text-emerald-800 dark:text-emerald-300 font-bold text-xs hover:bg-[#00843d] hover:text-white transition text-center">KB / TKIT</a>
                    <a href="{{ route('school.unit', 'sdit') }}" class="p-2.5 rounded-xl bg-emerald-50 dark:bg-slate-900 border border-emerald-100 dark:border-slate-800 text-emerald-800 dark:text-emerald-300 font-bold text-xs hover:bg-[#00843d] hover:text-white transition text-center">SD IT</a>
                    <a href="{{ route('school.unit', 'smpit') }}" class="p-2.5 rounded-xl bg-emerald-50 dark:bg-slate-900 border border-emerald-100 dark:border-slate-800 text-emerald-800 dark:text-emerald-300 font-bold text-xs hover:bg-[#00843d] hover:text-white transition text-center">SMP IT</a>
                    <a href="{{ route('school.unit', 'smait') }}" class="p-2.5 rounded-xl bg-emerald-50 dark:bg-slate-900 border border-emerald-100 dark:border-slate-800 text-emerald-800 dark:text-emerald-300 font-bold text-xs hover:bg-[#00843d] hover:text-white transition text-center">SMA IT Plus</a>
                </div>
            </div>

            {{-- Callout SPMB --}}
            <div class="p-6 rounded-3xl bg-gradient-to-br from-[#053d1c] via-[#00843d] to-emerald-900 text-white space-y-3.5 shadow-lg text-center sm:text-left">
                <span class="inline-block px-3 py-0.5 rounded-full bg-[#f59e0b] text-slate-950 text-[10px] font-black uppercase">SPMB 2026/2027</span>
                <h4 class="text-lg font-black leading-tight">Pendaftaran Murid Baru Telah Dibuka</h4>
                <p class="text-xs text-emerald-100 leading-relaxed">
                    Penerimaan murid baru KB/TKIT, SD IT, SMP IT, dan SMA IT Plus Robbani Ogan Ilir.
                </p>
                <a href="{{ route('school.spmb') }}" class="w-full py-3 rounded-full bg-[#f59e0b] hover:bg-[#d97706] text-slate-950 font-black text-xs text-center shadow block transition">
                    Daftar SPMB Online
                </a>
            </div>
        </aside>

    </div>
</div>
@endsection
