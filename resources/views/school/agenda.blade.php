@extends('school.layouts.master')

@section('title', 'Agenda Akademik & Kegiatan | ' . ($settings['school_name'] ?? 'SIT Robbani Ogan Ilir'))
@section('meta_description', 'Kalender dan jadwal agenda kegiatan akademik, tahfidz, lomba, dan pembagian rapor SIT Robbani Ogan Ilir.')

@section('content')
<div class="bg-gradient-to-r from-emerald-950 via-[#00843d] to-emerald-900 text-white pt-3 pb-10 sm:pt-4 sm:pb-12">
    <x-robbani-watermark mode="hero-overlay" class="mb-4 sm:mb-5" />
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center sm:text-left">
        <nav class="text-xs text-emerald-200 mb-3 flex items-center justify-center sm:justify-start space-x-2">
            <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
            <span>/</span>
            <span>Informasi</span>
            <span>/</span>
            <span class="text-amber-300 font-semibold">Agenda Kegiatan</span>
        </nav>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Agenda Akademik &amp; Kegiatan</h1>
        <p class="text-sm text-emerald-100 mt-2 font-light max-w-2xl mx-auto sm:mx-0">
            Jadwal kegiatan belajar mengajar, asesmen digital, supercamp tahfidz, dan acara resmi SIT Robbani Ogan Ilir.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-14">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-8 space-y-5">
            @forelse($agendaList ?? [] as $ag)
                <div class="bg-white dark:bg-[#111a2e] p-6 rounded-3xl shadow-sm hover:shadow-xl border border-gray-100 dark:border-slate-800 flex flex-col sm:flex-row items-center sm:items-start text-center sm:text-left gap-5 transition">
                    <div class="bg-emerald-50 dark:bg-slate-800 border-2 border-emerald-200 dark:border-emerald-700/60 rounded-2xl p-4 text-center flex flex-col items-center justify-center shrink-0 w-24 h-24">
                        <span class="text-3xl font-black text-[#00843d] dark:text-emerald-400 leading-none">{{ $ag['date_day'] ?? '-' }}</span>
                        <span class="text-xs uppercase font-extrabold text-gray-700 dark:text-slate-300 mt-1">{{ $ag['date_month'] ?? '' }}</span>
                        <span class="text-[10px] font-bold text-gray-500">{{ $ag['year'] ?? '' }}</span>
                    </div>
                    <div class="flex-1 space-y-2">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amber-100 dark:bg-amber-950/70 text-amber-800 dark:text-amber-300">
                            {{ $ag['category'] ?? 'Kegiatan' }}
                        </span>
                        <h2 class="text-base sm:text-lg font-extrabold text-gray-900 dark:text-white leading-snug">
                            {{ $ag['title'] ?? '' }}
                        </h2>
                        <div class="flex flex-wrap justify-center sm:justify-start gap-x-5 gap-y-1 text-xs text-gray-500 dark:text-slate-400">
                            @if(!empty($ag['time']))
                                <span><i class="fa-regular fa-clock text-[#00843d] mr-1.5"></i>{{ $ag['time'] }}</span>
                            @endif
                            @if(!empty($ag['location']))
                                <span><i class="fa-solid fa-location-dot text-amber-500 mr-1.5"></i>{{ $ag['location'] }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-16 text-gray-500 bg-white dark:bg-[#111a2e] rounded-3xl border border-gray-100 dark:border-slate-800">
                    <i class="fa-regular fa-calendar-xmark text-4xl text-gray-300 mb-3 block"></i>
                    <span>Belum ada agenda kegiatan yang dijadwalkan.</span>
                </div>
            @endforelse
        </div>

        <aside class="lg:col-span-4 space-y-6">
            <div class="bg-white dark:bg-[#111a2e] p-6 rounded-3xl shadow-sm border border-gray-100 dark:border-slate-800">
                <div class="flex items-center justify-between pb-3 mb-4 border-b border-gray-100 dark:border-slate-800">
                    <h3 class="font-extrabold text-gray-900 dark:text-white text-base">Pengumuman Resmi</h3>
                    <a href="{{ route('school.pengumuman') }}" class="text-xs font-bold text-[#00843d] dark:text-emerald-400 hover:underline">Semua &rarr;</a>
                </div>
                <div class="space-y-3">
                    @foreach(array_slice($announcementList ?? [], 0, 4) as $ann)
                        <a href="{{ $ann['link'] ?? route('school.pengumuman') }}" class="block p-3 rounded-2xl bg-gray-50 dark:bg-slate-900 hover:border-[#00843d] border border-transparent transition">
                            <span class="text-[10px] font-bold text-amber-600 dark:text-amber-400 uppercase">{{ $ann['date'] ?? '' }}</span>
                            <h4 class="text-xs font-bold text-gray-900 dark:text-white line-clamp-2 mt-0.5">{{ $ann['title'] ?? '' }}</h4>
                        </a>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
