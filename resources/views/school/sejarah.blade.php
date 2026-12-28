@extends('school.layouts.master')

@section('title', 'Sejarah SIT Robbani | ' . ($foundationProfile['name'] ?? $settings['school_name']))
@section('meta_description', 'Perjalanan sejarah berdirinya Yayasan Generasi Robbani Sumatera Selatan dan perkembangan unit pendidikan SIT Robbani Ogan Ilir.')

@section('content')
<div class="bg-gradient-to-r from-emerald-950 via-[#00843d] to-emerald-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-xs text-emerald-200 mb-3 flex items-center space-x-2">
            <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
            <span>/</span>
            <span>Profil</span>
            <span>/</span>
            <span class="text-amber-300 font-semibold">Sejarah</span>
        </nav>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Sejarah SIT Robbani Ogan Ilir</h1>
        <p class="text-sm text-emerald-100 mt-2 font-light max-w-2xl">
            Jejak pengabdian Yayasan Generasi Robbani Sumatera Selatan sejak tahun {{ $foundationProfile['founded_year'] ?? '2014' }}.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-14">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <div class="lg:col-span-8">
            <div class="bg-white dark:bg-[#111a2e] rounded-3xl p-8 sm:p-10 shadow-xl border border-gray-100 dark:border-slate-800 space-y-6">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-100 dark:bg-emerald-950 text-[#00843d] dark:text-emerald-400 flex items-center justify-center text-xl shrink-0">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-[#00843d] dark:text-emerald-400 uppercase tracking-wider">Rekam Jejak</span>
                        <h2 class="text-2xl font-extrabold text-gray-900 dark:text-white">Perjalanan &amp; Perkembangan</h2>
                    </div>
                </div>

                <div class="space-y-6 border-l-2 border-[#00843d]/40 pl-6 ml-3">
                    <div class="relative">
                        <span class="w-3.5 h-3.5 rounded-full bg-[#00843d] border-2 border-white dark:border-slate-900 absolute -left-[32px] top-1.5"></span>
                        <span class="text-xs font-black text-[#f59e0b] uppercase">{{ $foundationProfile['founded_year'] ?? '2014' }} • Pendirian Yayasan</span>
                        <h3 class="font-extrabold text-base text-gray-900 dark:text-white mt-0.5">Lahirnya Yayasan Generasi Robbani Sumatera Selatan</h3>
                        <p class="text-sm text-gray-600 dark:text-slate-300 mt-1 leading-relaxed">
                            Berawal dari tekad kuat untuk menghadirkan pendidikan Islam terpadu berkualitas di Kabupaten Ogan Ilir, Yayasan Generasi Robbani Sumatera Selatan didirikan sebagai wadah pembinaan generasi Qur'ani, mandiri, dan berdaya saing.
                        </p>
                    </div>
                    <div class="relative">
                        <span class="w-3.5 h-3.5 rounded-full bg-[#00843d] border-2 border-white dark:border-slate-900 absolute -left-[32px] top-1.5"></span>
                        <span class="text-xs font-black text-[#f59e0b] uppercase">Pengembangan Jenjang</span>
                        <h3 class="font-extrabold text-base text-gray-900 dark:text-white mt-0.5">Pertumbuhan Unit KB/TKIT, SDIT, SMPIT &amp; SMAIT</h3>
                        <p class="text-sm text-gray-600 dark:text-slate-300 mt-1 leading-relaxed">
                            Secara bertahap yayasan mengembangkan layanan pendidikan berkesinambungan mulai dari jenjang KB/TKIT Robbani (Terakreditasi A), SDIT Robbani (Terakreditasi B), SMPIT Robbani (Terakreditasi B), hingga tahap pengembangan SMAIT Robbani.
                        </p>
                    </div>
                    <div class="relative">
                        <span class="w-3.5 h-3.5 rounded-full bg-[#f59e0b] border-2 border-white dark:border-slate-900 absolute -left-[32px] top-1.5"></span>
                        <span class="text-xs font-black text-[#f59e0b] uppercase">Era Transformasi Digital</span>
                        <h3 class="font-extrabold text-base text-gray-900 dark:text-white mt-0.5">Digitalisasi Ekosistem Sekolah Terpadu</h3>
                        <p class="text-sm text-gray-600 dark:text-slate-300 mt-1 leading-relaxed">
                            SIT Robbani Ogan Ilir mengintegrasikan sistem akademik, keuangan E-SPP (ARSI), penerimaan murid baru online (SPMB), E-Library, dan portal informasi resmi guna memberikan layanan prima kepada wali murid dan masyarakat.
                        </p>
                    </div>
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
