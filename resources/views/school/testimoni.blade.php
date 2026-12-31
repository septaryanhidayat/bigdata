@extends('school.layouts.master')

@section('title', 'Testimoni Wali Murid & Alumni | ' . ($settings['school_name'] ?? 'SIT Robbani Ogan Ilir'))
@section('meta_description', 'Kesan, apresiasi, dan pengalaman wali murid, siswa, dan alumni tentang mutu pendidikan di SIT Robbani Ogan Ilir.')

@section('content')
<div class="bg-gradient-to-r from-emerald-950 via-[#00843d] to-emerald-900 text-white pt-3 pb-10 sm:pt-4 sm:pb-12">
    <x-robbani-watermark mode="hero-overlay" class="mb-4 sm:mb-5" />
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center sm:text-left">
        <nav class="text-xs text-emerald-200 mb-3 flex items-center justify-center sm:justify-start space-x-2">
            <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
            <span>/</span>
            <span>Informasi</span>
            <span>/</span>
            <span class="text-amber-300 font-semibold">Testimoni</span>
        </nav>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Testimoni Wali Murid &amp; Alumni</h1>
        <p class="text-sm text-emerald-100 mt-2 font-light max-w-2xl mx-auto sm:mx-0">
            Pengalaman nyata para orang tua murid, peserta didik, dan alumni terhadap pembinaan karakter dan akademik di SIT Robbani Ogan Ilir.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
        @foreach($testimonialList ?? [] as $t)
            <div class="bg-white dark:bg-[#111a2e] p-7 rounded-3xl shadow-md border border-gray-100 dark:border-slate-800 flex flex-col justify-between space-y-6 hover:shadow-xl text-center sm:text-left transition">
                <div class="space-y-3">
                    <i class="fa-solid fa-quote-left text-3xl text-emerald-200 dark:text-emerald-800"></i>
                    <p class="text-sm text-gray-700 dark:text-slate-300 italic leading-relaxed">
                        "{{ $t['text'] }}"
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row items-center gap-3 pt-4 border-t border-gray-100 dark:border-slate-800">
                    <div class="w-12 h-12 rounded-full bg-slate-100 border border-slate-200 overflow-hidden shrink-0">
                        <img src="{{ asset($t['avatar'] ?? '/images/avatar-gray-person.svg') }}" alt="{{ $t['name'] }}" class="w-full h-full object-cover">
                    </div>
                    <div class="min-w-0">
                        <span class="block font-bold text-sm text-gray-900 dark:text-white truncate">{{ $t['name'] }}</span>
                        <span class="block text-xs text-[#00843d] dark:text-emerald-400 font-semibold truncate">{{ $t['title'] }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
