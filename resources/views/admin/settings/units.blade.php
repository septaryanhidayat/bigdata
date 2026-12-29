@extends('admin.layout')

@section('title', 'Unit Sekolah')

@section('content')
@php
    $websiteCtrl = app(\App\Http\Controllers\SchoolWebsiteController::class);
    $unitSummaryMap = collect($websiteCtrl->getUnitProfilesSummary())->keyBy('code');
@endphp
<div class="max-w-6xl space-y-6">
    <!-- Sub-navigation Tabs -->
    <div class="flex flex-wrap items-center gap-2 border-b border-slate-200 pb-3">
        @if(Auth::user()->isSuperAdmin() || Auth::user()->isYayasan() || Auth::user()->isHumas())
        <a href="{{ route('admin.settings.portal') }}" class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 transition-colors flex items-center gap-1.5">
            <i class="fa-solid fa-palette"></i> <span>Logo &amp; Tema Portal</span>
        </a>
        <a href="{{ route('admin.cms.content') }}" class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 transition-colors flex items-center gap-1.5">
            <i class="fa-solid fa-sliders"></i> <span>Konten Halaman Utama</span>
        </a>
        @endif
        <a href="{{ route('admin.settings.units') }}" class="px-4 py-2 rounded-xl text-xs font-bold bg-emerald-700 text-white shadow-sm flex items-center gap-1.5">
            <i class="fa-solid fa-school"></i> <span>Profil Unit &amp; Kepala Sekolah</span>
        </a>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Unit Sekolah</h1>
            <p class="text-xs text-slate-600 font-medium mt-1">Kelola identitas, foto Kepala Sekolah, NPSN, akreditasi, dewan guru, galeri, dan konten portal masing-masing unit (KB/TKIT, SD IT, SMP IT, SMA IT Plus Robbani).</p>
        </div>
        @if(Auth::user()->canAccessModule('master'))
        <a href="{{ route('admin.master.schools') }}" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shadow-sm shrink-0">
            <i class="fa-solid fa-database mr-1.5"></i>Master Data Unit
        </a>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">
        @foreach($schools as $sc)
        @php
            $uCode = strtolower($sc->code);
            $uProfile = $unitSummaryMap->get($uCode, []);
            $kepsekPhoto = $uProfile['principal_photo'] ?? '/images/principals/kepsek-smait-gray.svg';
            $isGrayAvatar = str_contains($kepsekPhoto, 'gray') || str_contains($kepsekPhoto, 'avatar');
            $kepsekName = $uProfile['principal_name'] ?? $sc->principal_name;
            $displayName = $uProfile['name'] ?? $sc->name;
        @endphp
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col justify-between">
            <div>
                <div class="aspect-[4/5] w-full {{ $isGrayAvatar ? 'bg-slate-200' : 'bg-gradient-to-b from-emerald-900 to-slate-900' }} relative overflow-hidden">
                    @if(!empty($kepsekPhoto))
                    <img src="{{ asset(ltrim($kepsekPhoto, '/')) }}" alt="{{ $kepsekName }}" class="w-full h-full object-cover object-top" onerror="this.src='/images/principals/kepsek-smait-gray.svg'">
                    @else
                    <div class="w-full h-full flex flex-col items-center justify-center p-6 text-center text-white">
                        <img src="{{ asset(ltrim($uProfile['logo'] ?? ($sc->logo_url ?: '/images/logo-robbani-official.png'), '/')) }}" alt="{{ $displayName }}" class="w-20 h-20 object-contain mb-3">
                        <span class="text-xs font-bold text-amber-300">{{ $displayName }}</span>
                        <span class="text-[11px] text-emerald-100/80 mt-1">Klik Edit untuk unggah foto Kepala Sekolah</span>
                    </div>
                    @endif
                    <div class="absolute top-3 left-3 flex items-center gap-1.5">
                        <span class="px-2.5 py-1 rounded-lg text-[10px] font-black text-white shadow" style="background-color: {{ $sc->theme_color ?? '#00843d' }}">
                            {{ $uProfile['akreditasi'] ?? 'Terakreditasi' }}
                        </span>
                    </div>
                </div>

                <div class="p-4 space-y-2.5">
                    <div class="flex items-center justify-between text-[11px] font-bold text-slate-400">
                        <span>{{ $uProfile['level'] ?? $sc->code }}</span>
                        <span>NPSN: {{ $uProfile['npsn'] ?? $sc->npsn }}</span>
                    </div>
                    <h3 class="text-base font-black text-slate-900">{{ $displayName }}</h3>
                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                        <div class="text-[10px] font-bold text-slate-400 uppercase">{{ $uProfile['principal_title'] ?? 'Kepala Sekolah' }}</div>
                        <div class="font-bold text-slate-800 truncate">{{ $kepsekName }}</div>
                    </div>
                    <div class="pt-1 flex items-center justify-between text-[11px] text-slate-500 font-semibold">
                        <span>{{ $sc->students_count }} Murid</span>
                        <span>{{ $sc->employees_count }} Guru</span>
                        <span>{{ $sc->classrooms_count }} Kelas</span>
                    </div>
                </div>
            </div>

            <div class="p-3 bg-slate-50 border-t border-slate-200 flex items-center justify-between gap-2">
                <a href="{{ route('school.unit', $uCode) }}" target="_blank" class="px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-100 transition">
                    <i class="fa-solid fa-arrow-up-right-from-square mr-1"></i>Web Unit
                </a>
                <a href="{{ route('admin.settings.units.edit', $uCode) }}" class="flex-1 px-3 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold text-center shadow-xs transition">
                    <i class="fa-solid fa-pen-to-square mr-1"></i>Edit Profil &amp; Kepsek
                </a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
