@extends('school.layouts.master')

@section('title', 'Papan Pengumuman Resmi | ' . ($settings['school_name'] ?? 'SIT Robbani Ogan Ilir'))
@section('meta_description', 'Pengumuman resmi, surat edaran akademik, informasi rekrutmen, dan jadwal penting SIT Robbani Ogan Ilir.')

@section('content')
<div class="bg-gradient-to-r from-emerald-950 via-[#00843d] to-emerald-900 text-white pt-3 pb-10 sm:pt-4 sm:pb-12">
    <x-robbani-watermark mode="hero-overlay" class="mb-4 sm:mb-5" />
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center sm:text-left">
        <nav class="text-xs text-emerald-200 mb-3 flex items-center justify-center sm:justify-start space-x-2">
            <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
            <span>/</span>
            <span>Informasi</span>
            <span>/</span>
            <span class="text-amber-300 font-semibold">Pengumuman</span>
        </nav>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Papan Pengumuman Resmi</h1>
        <p class="text-sm text-emerald-100 mt-2 font-light max-w-2xl mx-auto sm:mx-0">
            Informasi penting, surat edaran akademik, pengumuman SPMB, dan pemberitahuan resmi Yayasan Generasi Robbani Sumatera Selatan.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-14">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-8 grid grid-cols-1 md:grid-cols-2 gap-6 content-start">
            @forelse($announcementList ?? [] as $item)
                <div class="bg-white dark:bg-[#111a2e] rounded-3xl overflow-hidden shadow-sm hover:shadow-xl border border-gray-100 dark:border-slate-800 flex flex-col justify-between text-center sm:text-left transition">
                    <div>
                        <x-robbani-watermark mode="card-header" variant="adaptive" size="sm" />
                        <div class="p-6 pb-0">
                        <div class="flex items-center justify-center sm:justify-between flex-wrap gap-2 mb-2.5">
                            <span class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase text-[#00843d] dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/60 px-2.5 py-0.5 rounded-full">
                                <i class="fa-solid fa-bullhorn text-amber-500"></i>
                                {{ $item['category'] ?? 'Pengumuman' }}
                            </span>
                            <span class="text-[11px] text-gray-400">{{ $item['date'] ?? '' }}</span>
                        </div>
                        <h2 class="font-extrabold text-base text-gray-900 dark:text-white leading-snug">
                            <a href="{{ $item['link'] ?? route('school.berita') }}" class="hover:text-[#00843d] dark:hover:text-emerald-400 transition">
                                {{ $item['title'] ?? '' }}
                            </a>
                        </h2>
                        @if(!empty($item['summary']))
                            <p class="text-xs text-gray-600 dark:text-slate-300 mt-2 leading-relaxed">
                                {{ $item['summary'] }}
                            </p>
                        @endif
                        </div>
                    </div>
                    <div class="px-6 pb-6 pt-3 mt-4 border-t border-gray-100 dark:border-slate-800">
                        <a href="{{ $item['link'] ?? route('school.berita') }}" class="inline-flex items-center text-xs font-bold text-[#00843d] dark:text-emerald-400 hover:underline">
                            <span>Selengkapnya</span>
                            <i class="fa-solid fa-arrow-right ml-1.5 text-[10px]"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16 text-gray-500 bg-white dark:bg-[#111a2e] rounded-3xl border border-gray-100 dark:border-slate-800">
                    <i class="fa-solid fa-bullhorn text-4xl text-gray-300 mb-3 block"></i>
                    <span>Belum ada pengumuman resmi yang dipublikasikan.</span>
                </div>
            @endforelse
        </div>

        <aside class="lg:col-span-4 space-y-6">
            <div class="bg-white dark:bg-[#111a2e] p-6 rounded-3xl shadow-sm border border-gray-100 dark:border-slate-800">
                <div class="flex items-center justify-between pb-3 mb-4 border-b border-gray-100 dark:border-slate-800">
                    <h3 class="font-extrabold text-gray-900 dark:text-white text-base">Agenda Terdekat</h3>
                    <a href="{{ route('school.agenda') }}" class="text-xs font-bold text-amber-600 dark:text-amber-400 hover:underline">Semua &rarr;</a>
                </div>
                <div class="space-y-3">
                    @foreach(array_slice($agendaList ?? [], 0, 4) as $ag)
                        <div class="flex items-start gap-3 p-3 rounded-2xl bg-gray-50 dark:bg-slate-900">
                            <div class="w-11 h-11 rounded-xl bg-amber-100 dark:bg-amber-950/70 text-amber-800 dark:text-amber-300 text-center flex flex-col justify-center shrink-0">
                                <span class="text-sm font-black leading-none">{{ $ag['date_day'] ?? '-' }}</span>
                                <span class="text-[9px] font-bold uppercase">{{ $ag['date_month'] ?? '' }}</span>
                            </div>
                            <div class="min-w-0">
                                <h4 class="text-xs font-bold text-gray-900 dark:text-white line-clamp-2">{{ $ag['title'] ?? '' }}</h4>
                                <span class="text-[10px] text-gray-500">{{ $ag['location'] ?? '' }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
