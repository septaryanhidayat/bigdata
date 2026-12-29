@extends('admin.layout')

@section('title', 'Konten Website')

@section('content')
@php
    $quickMenus = $quickMenus ?? [];
    $homePillars = $homePillars ?? [];
    $homeSpmbSteps = $homeSpmbSteps ?? [];
    $foundationProfile = $foundationProfile ?? (new \App\Http\Controllers\SchoolWebsiteController())->getFoundationProfile();
    $sejarahData = $sejarahData ?? (new \App\Http\Controllers\SchoolWebsiteController())->getSejarahData();
    $testimonialList = $testimonialList ?? [];
    $unitProfiles = $unitProfiles ?? [];
    $portalSettings = $portalSettings ?? [];
    $commentsList = $commentsList ?? collect();
    $pendingCommentsCount = $pendingCommentsCount ?? 0;
@endphp
<div class="space-y-5 w-full max-w-full">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h1 class="text-xl font-black text-slate-900">Konten Website</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola beranda, menu, profil, berita, komentar, dan media portal.</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('admin.settings.portal') }}" class="px-3.5 py-2 bg-slate-100 text-slate-700 font-bold text-xs rounded-xl hover:bg-slate-200 transition-colors flex items-center gap-1.5 border border-slate-200">
                <i class="fa-solid fa-palette"></i>
                <span>Tema</span>
            </a>
            <a href="{{ route('home') }}" target="_blank" class="px-4 py-2 bg-emerald-600 text-white font-bold text-xs rounded-xl hover:bg-emerald-700 transition-colors flex items-center gap-1.5 shadow-sm">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                <span>Buka Web</span>
            </a>
        </div>
    </div>

    <!-- Simple Tab Navigation -->
    <div class="bg-white p-3.5 rounded-2xl border border-slate-200 shadow-sm space-y-2.5">
        @if(empty($userUnit))
        <div class="flex flex-wrap items-center gap-1.5 pb-2.5 border-b border-slate-100">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mr-1.5">Utama:</span>

            <a href="{{ route('admin.cms.content', ['tab' => 'hero']) }}" class="px-3 py-1.5 rounded-xl font-bold text-xs flex items-center gap-1.5 transition-all {{ $activeTab === 'hero' ? 'bg-emerald-700 text-white shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200' }}">
                <i class="fa-solid fa-house"></i> <span>Beranda</span>
            </a>
            <a href="{{ route('admin.cms.content', ['tab' => 'quick_menu']) }}" class="px-3 py-1.5 rounded-xl font-bold text-xs flex items-center gap-1.5 transition-all {{ $activeTab === 'quick_menu' ? 'bg-emerald-700 text-white shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200' }}">
                <i class="fa-solid fa-bolt"></i> <span>Quick Menu</span>
            </a>
            <a href="{{ route('admin.cms.content', ['tab' => 'menu']) }}" class="px-3 py-1.5 rounded-xl font-bold text-xs flex items-center gap-1.5 transition-all {{ $activeTab === 'menu' ? 'bg-emerald-700 text-white shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200' }}">
                <i class="fa-solid fa-bars"></i> <span>Menu Atas</span>
            </a>
            <a href="{{ route('admin.cms.content', ['tab' => 'units']) }}" class="px-3 py-1.5 rounded-xl font-bold text-xs flex items-center gap-1.5 transition-all {{ $activeTab === 'units' ? 'bg-emerald-700 text-white shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200' }}">
                <i class="fa-solid fa-school"></i> <span>Unit &amp; Kepsek</span>
            </a>
            <a href="{{ route('admin.cms.content', ['tab' => 'foundation']) }}" class="px-3 py-1.5 rounded-xl font-bold text-xs flex items-center gap-1.5 transition-all {{ $activeTab === 'foundation' ? 'bg-emerald-700 text-white shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200' }}">
                <i class="fa-solid fa-landmark"></i> <span>Profil &amp; Sejarah</span>
            </a>
            <a href="{{ route('admin.cms.content', ['tab' => 'contact']) }}" class="px-3 py-1.5 rounded-xl font-bold text-xs flex items-center gap-1.5 transition-all {{ $activeTab === 'contact' ? 'bg-emerald-700 text-white shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200' }}">
                <i class="fa-solid fa-location-dot"></i> <span>Kontak</span>
            </a>
        </div>
        @endif

        <div class="flex flex-wrap items-center gap-1.5">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mr-1.5">Konten:</span>

            <a href="{{ route('admin.cms.content', ['tab' => 'news']) }}" class="px-3 py-1.5 rounded-xl font-bold text-xs flex items-center gap-1.5 transition-all {{ $activeTab === 'news' ? 'bg-emerald-700 text-white shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200' }}">
                <i class="fa-regular fa-newspaper"></i> <span>Berita ({{ count($newsList) }})</span>
            </a>
            <a href="{{ route('admin.cms.content', ['tab' => 'comments']) }}" class="px-3 py-1.5 rounded-xl font-bold text-xs flex items-center gap-1.5 transition-all {{ $activeTab === 'comments' ? 'bg-emerald-700 text-white shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200' }}">
                <i class="fa-regular fa-comments"></i>
                <span>Komentar ({{ $commentsList->count() }})</span>
                @if($pendingCommentsCount >0)
                <span class="px-1.5 py-0.2 rounded-full bg-amber-500 text-slate-950 text-[10px] font-black">{{ $pendingCommentsCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.cms.content', ['tab' => 'gallery']) }}" class="px-3 py-1.5 rounded-xl font-bold text-xs flex items-center gap-1.5 transition-all {{ $activeTab === 'gallery' ? 'bg-emerald-700 text-white shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200' }}">
                <i class="fa-regular fa-images"></i> <span>Galeri</span>
            </a>
            <a href="{{ route('admin.cms.content', ['tab' => 'video']) }}" class="px-3 py-1.5 rounded-xl font-bold text-xs flex items-center gap-1.5 transition-all {{ $activeTab === 'video' ? 'bg-emerald-700 text-white shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200' }}">
                <i class="fa-solid fa-circle-play"></i> <span>Video</span>
            </a>
            <a href="{{ route('admin.cms.content', ['tab' => 'agenda']) }}" class="px-3 py-1.5 rounded-xl font-bold text-xs flex items-center gap-1.5 transition-all {{ $activeTab === 'agenda' ? 'bg-emerald-700 text-white shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200' }}">
                <i class="fa-regular fa-calendar-check"></i> <span>Agenda</span>
            </a>
            <a href="{{ route('admin.cms.content', ['tab' => 'announcement']) }}" class="px-3 py-1.5 rounded-xl font-bold text-xs flex items-center gap-1.5 transition-all {{ $activeTab === 'announcement' ? 'bg-emerald-700 text-white shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200' }}">
                <i class="fa-solid fa-bullhorn"></i> <span>Pengumuman</span>
            </a>
            @if(empty($userUnit))
            <a href="{{ route('admin.cms.content', ['tab' => 'facility']) }}" class="px-3 py-1.5 rounded-xl font-bold text-xs flex items-center gap-1.5 transition-all {{ $activeTab === 'facility' ? 'bg-emerald-700 text-white shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200' }}">
                <i class="fa-solid fa-building-columns"></i> <span>Fasilitas</span>
            </a>
            <a href="{{ route('admin.cms.content', ['tab' => 'testimonial']) }}" class="px-3 py-1.5 rounded-xl font-bold text-xs flex items-center gap-1.5 transition-all {{ $activeTab === 'testimonial' ? 'bg-emerald-700 text-white shadow-xs' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 border border-slate-200' }}">
                <i class="fa-solid fa-quote-left"></i> <span>Testimoni</span>
            </a>
            @endif
        </div>
    </div>

    <!-- ==========================================================
         TAB: BERANDA UTAMA (HERO, 3 PILAR KEUNGGULAN & SPMB)
         ========================================================== -->
    @if($activeTab === 'hero')
    <form action="{{ route('admin.cms.content.update') }}"method="POST"enctype="multipart/form-data" class="space-y-6 text-xs">
        @csrf
        <input type="hidden" name="module" value="hero">

        <!-- 1. Hero Banner -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-5">
            <div class="border-b border-slate-200 pb-4">
                <h3 class="font-black text-base text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-panorama text-emerald-600"></i>
                    <span>Banner Utama Beranda &amp; Foto Latar Gedung</span>
                </h3>
                <p class="text-xs text-slate-500 mt-1">Atur teks badge, judul besar, deskripsi singkat, serta gambar latar belakang hero di halaman depan.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-6 space-y-4">
                    <div>
                        <label class="font-bold text-slate-800 block mb-1">Badge Atas Hero Banner</label>
                        <input type="text" name="hero_badge" value="{{ $heroSettings['hero_badge'] }}"required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-emerald-500 font-semibold">
                    </div>

                    <div>
                        <label class="font-bold text-slate-800 block mb-1">Judul Besar Banner</label>
                        <textarea name="hero_title"rows="2"required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-emerald-500 font-semibold">{{ $heroSettings['hero_title'] }}</textarea>
                    </div>

                    <div>
                        <label class="font-bold text-slate-800 block mb-1">Deskripsi Singkat Hero</label>
                        <textarea name="hero_desc"rows="3"required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-emerald-500 font-semibold">{{ $heroSettings['hero_desc'] }}</textarea>
                    </div>

                    <div>
                        <label class="font-bold text-slate-800 block mb-1">Upload Gambar Latar Hero Baru (Gedung / Masjid)</label>
                        <input type="file" name="hero_bg_file"accept="image/*" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-slate-50 text-xs font-semibold file:mr-3 file:py-1.5 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-600 file:text-white hover:file:bg-emerald-700 cursor-pointer" onchange="previewImage(this, 'heroBgLiveImg', null)">
                        <input type="hidden" name="hero_bg_image" value="{{ $heroSettings['hero_bg_image'] }}">
                    </div>
                </div>

                <div class="lg:col-span-6 space-y-2">
                    <label class="font-bold text-slate-800 block">Pratinjau Banner Beranda</label>
                    <div class="border border-slate-300 rounded-2xl p-6 relative overflow-hidden min-h-[290px] flex flex-col justify-center shadow-sm bg-slate-900">
                        <img id="heroBgLiveImg" src="{{ $heroSettings['hero_bg_image'] }}" alt="Hero BG" class="absolute inset-0 w-full h-full object-cover opacity-35">
                        <div class="relative z-10 bg-white/95 rounded-2xl p-5 space-y-2.5 shadow-lg">
                            <span class="inline-block bg-emerald-100 text-emerald-800 border border-emerald-200 px-3 py-1 rounded-full text-[10px] font-bold uppercase">
                                {{ $heroSettings['hero_badge'] }}
                            </span>
                            <h2 class="text-lg font-black text-slate-900 leading-snug">
                                {!! \App\Services\HtmlSanitizer::cleanRichHtml($heroSettings['hero_title'] ?? '') !!}
                            </h2>
                            <p class="text-xs text-slate-600 font-medium leading-relaxed">
                                {{ $heroSettings['hero_desc'] }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Tiga Pilar Keunggulan Utama (Jago IT, Mandiri, Pinter Ngaji) -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <div class="border-b border-slate-200 pb-3">
                <h3 class="font-black text-base text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-award text-emerald-600"></i>
                    <span>3 Kartu Pilar Keunggulan Beranda (Jago IT &bull; Mandiri &bull; Pinter Ngaji)</span>
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Ubah judul, label badge, ikon FontAwesome (contoh: <code>fa-solid fa-laptop-code</code>), dan uraian tiga pilar utama di bawah Quick Menu.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($homePillars as $pIdx => $pillar)
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="px-2.5 py-1 rounded-lg bg-emerald-700 text-white font-bold text-[10px] uppercase">Pilar #{{ $pIdx + 1 }}</span>
                        <span class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-sm">
                            <i class="{{ $pillar['icon'] ?? 'fa-solid fa-star' }}"></i>
                        </span>
                    </div>
                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Badge Kecil</label>
                        <input type="text" name="pillars[{{ $pIdx }}][badge]" value="{{ $pillar['badge'] ?? '' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                    </div>
                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Judul Pilar</label>
                        <input type="text" name="pillars[{{ $pIdx }}][title]" value="{{ $pillar['title'] ?? '' }}"required class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-bold">
                    </div>
                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Kelas Ikon FontAwesome</label>
                        <input type="text" name="pillars[{{ $pIdx }}][icon]" value="{{ $pillar['icon'] ?? 'fa-solid fa-star' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-mono text-[11px]">
                    </div>
                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Deskripsi Pilar</label>
                        <textarea name="pillars[{{ $pIdx }}][desc]"rows="3" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-medium">{{ $pillar['desc'] ?? '' }}</textarea>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- 3. Section SPMB di Beranda -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-200 pb-3">
                <div>
                    <h3 class="font-black text-base text-slate-900 flex items-center gap-2">
                        <i class="fa-solid fa-user-graduate text-emerald-600"></i>
                        <span>Section Sorotan SPMB &amp; 3 Langkah Pendaftaran di Beranda</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Mengatur blok ajakan pendaftaran murid baru yang tampil di tengah halaman utama.</p>
                </div>
                <a href="{{ route('admin.settings.spmb') }}" class="px-3.5 py-2 rounded-xl bg-amber-50 text-amber-800 border border-amber-200 font-bold text-xs hover:bg-amber-100 shrink-0">
                    <i class="fa-solid fa-gear mr-1"></i>Pengaturan Lengkap Landing SPMB
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Status Badge SPMB</label>
                    <input type="text" name="ppdb_status" value="{{ $heroSettings['ppdb_status'] }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 font-semibold">
                </div>
                <div class="md:col-span-2">
                    <label class="font-bold text-slate-700 block mb-1">Judul Section SPMB Beranda</label>
                    <input type="text" name="ppdb_title" value="{{ $heroSettings['ppdb_title'] }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 font-bold">
                </div>
            </div>
            <div>
                <label class="font-bold text-slate-700 block mb-1">Deskripsi Section SPMB Beranda</label>
                <textarea name="ppdb_desc"rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-300 font-medium">{{ $heroSettings['ppdb_desc'] }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
                @foreach($homeSpmbSteps as $sIdx => $st)
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-black text-emerald-700">LANGKAH {{ $st['step'] ?? ('0' . ($sIdx + 1)) }}</span>
                        <input type="hidden" name="spmb_steps[{{ $sIdx }}][step]" value="{{ $st['step'] ?? ('0' . ($sIdx + 1)) }}">
                    </div>
                    <input type="text" name="spmb_steps[{{ $sIdx }}][title]" value="{{ $st['title'] ?? '' }}" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-bold" placeholder="Judul langkah">
                    <textarea name="spmb_steps[{{ $sIdx }}][desc]"rows="2" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-medium" placeholder="Keterangan singkat">{{ $st['desc'] ?? '' }}</textarea>
                </div>
                @endforeach
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-6 py-3 bg-emerald-700 hover:bg-emerald-800 text-white font-black text-xs rounded-xl shadow-md transition-all flex items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Simpan Seluruh Konten Beranda</span>
            </button>
        </div>
    </form>
    @endif

    <!-- ==========================================================
         TAB: QUICK MENU BERANDA (FULL CRUD)
         ========================================================== -->
    @if($activeTab === 'quick_menu')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 text-xs">
        <!-- Left: Tambah Quick Menu Baru -->
        <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4 self-start">
            <div class="border-b border-slate-200 pb-3">
                <h3 class="font-black text-sm text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-circle-plus text-emerald-600"></i>
                    <span>Tambah Item Quick Menu Baru</span>
                </h3>
                <p class="text-[11px] text-slate-500 mt-0.5">Tambahkan tombol akses cepat yang melayang di bawah hero banner halaman utama.</p>
            </div>

            <form action="{{ route('admin.cms.content.add') }}"method="POST" class="space-y-3" x-data="{ pickedIcon: 'fa-solid fa-user-plus', pickedUrl: '/spmb' }">
                @csrf
                <input type="hidden" name="module" value="quick_menu">

                <div>
                    <label class="font-bold text-slate-700 block mb-1">Judul Menu Cepat *</label>
                    <input type="text" name="title"required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-bold" placeholder="Contoh: Pendaftaran SPMB">
                </div>

                <div>
                    <label class="font-bold text-slate-700 block mb-1">Sub-Judul Singkat</label>
                    <input type="text" name="subtitle" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-medium" placeholder="Contoh: Daftar Murid Baru">
                </div>

                <div>
                    <label class="font-bold text-slate-700 block mb-1">Pilih / Ketik URL Tujuan *</label>
                    <div class="space-y-1.5">
                        <select @change="if($event.target.value) pickedUrl = $event.target.value" class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 font-semibold text-slate-700">
                            <option value="">-- Pintasan Halaman Internal --</option>
                            <option value="/spmb">Portal SPMB (/spmb)</option>
                            <option value="/spmb/form">Formulir Daftar SPMB (/spmb/form)</option>
                            <option value="/spmb/tracking">Cek Status SPMB (/spmb/tracking)</option>
                            <option value="/unit">Daftar Unit Pendidikan (/unit)</option>
                            <option value="/unit/tkit">Unit KB - TKIT Robbani (/unit/tkit)</option>
                            <option value="/unit/sdit">Unit SD IT Robbani (/unit/sdit)</option>
                            <option value="/unit/smpit">Unit SMP IT Robbani (/unit/smpit)</option>
                            <option value="/unit/smait">Unit SMA IT Plus Robbani (/unit/smait)</option>
                            <option value="/profil">Profil Yayasan (/profil)</option>
                            <option value="/fasilitas">Sarana &amp; Fasilitas (/fasilitas)</option>
                            <option value="/berita">Berita &amp; Kegiatan (/berita)</option>
                            <option value="/artikel">Artikel &amp; Opini (/artikel)</option>
                            <option value="/galeri">Galeri Foto (/galeri)</option>
                            <option value="/video">Galeri Video (/video)</option>
                            <option value="/agenda">Agenda Kegiatan (/agenda)</option>
                            <option value="/pengumuman">Pengumuman Resmi (/pengumuman)</option>
                            <option value="/layanan">Layanan Publik (/layanan)</option>
                            <option value="/kontak">Kontak &amp; Lokasi (/kontak)</option>
                        </select>
                        <input type="text" name="url" x-model="pickedUrl"required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-mono text-[11px]" placeholder="/spmb atau https://...">
                    </div>
                </div>

                <div>
                    <label class="font-bold text-slate-700 block mb-1">Pilih Ikon (FontAwesome 6) *</label>
                    <div class="grid grid-cols-6 gap-1.5 mb-2 p-2 bg-slate-50 rounded-xl border border-slate-200">
                        @foreach([
                            'fa-solid fa-user-plus', 'fa-solid fa-school', 'fa-solid fa-landmark', 'fa-solid fa-newspaper',
                            'fa-solid fa-images', 'fa-solid fa-handshake-angle', 'fa-solid fa-graduation-cap', 'fa-solid fa-book-quran',
                            'fa-solid fa-building-columns', 'fa-solid fa-calendar-days', 'fa-solid fa-bullhorn', 'fa-solid fa-phone-volume'
                        ] as $presetIcon)
                        <button type="button" @click="pickedIcon = '{{ $presetIcon }}'" :class="pickedIcon === '{{ $presetIcon }}' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-700 border-slate-200 hover:bg-emerald-50'" class="h-8 rounded-lg border flex items-center justify-center transition cursor-pointer" title="{{ $presetIcon }}">
                            <i class="{{ $presetIcon }}"></i>
                        </button>
                        @endforeach
                    </div>
                    <input type="text" name="icon" x-model="pickedIcon"required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-mono text-[11px]">
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Warna Aksen Ikon</label>
                        <select name="color" class="w-full px-3 py-2 rounded-xl border border-slate-300 font-semibold">
                            <option value="emerald">Hijau Robbani</option>
                            <option value="amber">Emas / Amber</option>
                            <option value="blue">Biru Akademik</option>
                            <option value="teal">Teal / Toska</option>
                            <option value="purple">Ungu</option>
                            <option value="rose">Merah / Rose</option>
                        </select>
                    </div>
                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Urutan Tampil</label>
                        <input type="number" name="order" value="{{ count($quickMenus) + 1 }}"min="1" class="w-full px-3 py-2 rounded-xl border border-slate-300 font-bold">
                    </div>
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-black shadow-sm transition cursor-pointer">
                    <i class="fa-solid fa-plus mr-1"></i>Tambah Quick Menu
                </button>
            </form>
        </div>

        <!-- Right: Pengaturan Header Quick Menu & Daftar Item Existing -->
        <div class="lg:col-span-8 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-5">
            <div class="border-b border-slate-200 pb-3">
                <h3 class="font-black text-sm text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-bolt text-emerald-600"></i>
                    <span>Kelola Baris Quick Menu Halaman Utama ({{ count($quickMenus) }} Item)</span>
                </h3>
                <p class="text-[11px] text-slate-500 mt-0.5">Ubah judul bar Quick Menu, tombol CTA kanan, urutan, ikon, URL, status aktif, atau hapus item.</p>
            </div>

            <form action="{{ route('admin.cms.content.update') }}"method="POST" class="space-y-5">
                @csrf
                <input type="hidden" name="module" value="quick_menu">

                <!-- Header Bar Settings -->
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Judul Bar Quick Menu</label>
                        <input type="text" name="quick_menu_title" value="{{ $heroSettings['quick_menu_title'] ?? 'Akses Cepat Layanan & Informasi' }}" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-bold">
                    </div>
                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Sub-Judul Bar Quick Menu</label>
                        <input type="text" name="quick_menu_subtitle" value="{{ $heroSettings['quick_menu_subtitle'] ?? 'Navigasi langsung menuju layanan utama SIT Robbani Ogan Ilir' }}" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-medium">
                    </div>
                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Teks Tombol Kanan</label>
                        <input type="text" name="quick_menu_cta_text" value="{{ $heroSettings['quick_menu_cta_text'] ?? 'Cek Status Pendaftaran SPMB' }}" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-bold">
                    </div>
                    <div>
                        <label class="font-bold text-slate-700 block mb-1">URL Tombol Kanan</label>
                        <input type="text" name="quick_menu_cta_url" value="{{ $heroSettings['quick_menu_cta_url'] ?? '/spmb/tracking' }}" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-mono text-[11px]">
                    </div>
                </div>

                <!-- Quick Menu Items List -->
                <div class="space-y-3">
                    @foreach($quickMenus as $qIdx => $qm)
                    <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-3">
                                <span class="w-9 h-9 rounded-xl bg-emerald-700 text-white flex items-center justify-center text-sm shrink-0">
                                    <i class="{{ $qm['icon'] ?? 'fa-solid fa-compass' }}"></i>
                                </span>
                                <label class="inline-flex items-center gap-2 cursor-pointer">
                                    <input type="hidden" name="quick_menus[{{ $qIdx }}][is_active]" value="0">
                                    <input type="checkbox" name="quick_menus[{{ $qIdx }}][is_active]" value="1" {{ (!isset($qm['is_active']) || $qm['is_active']) ? 'checked' : '' }} class="w-4 h-4 text-emerald-600 rounded focus:ring-emerald-500">
                                    <span class="font-bold text-slate-800">Tampilkan</span>
                                </label>
                            </div>
                            <div class="flex items-center gap-2">
                                <label class="text-[11px] font-bold text-slate-500">Urutan:</label>
                                <input type="number" name="quick_menus[{{ $qIdx }}][order]" value="{{ $qm['order'] ?? ($qIdx + 1) }}"min="1" class="w-16 px-2 py-1 rounded-lg border border-slate-300 bg-white font-bold text-center">
                                <button type="button" onclick="confirmDeleteSingle('delete-qm-{{ $qIdx }}', '{{ addslashes($qm['title'] ?? '') }}')" class="px-3 py-1.5 bg-rose-50 text-rose-600 hover:bg-rose-100 rounded-lg font-bold cursor-pointer">
                                    <i class="fa-regular fa-trash-can mr-1"></i>Hapus
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-2.5">
                            <div>
                                <label class="text-[10px] font-bold text-slate-500 block mb-0.5">Judul</label>
                                <input type="text" name="quick_menus[{{ $qIdx }}][title]" value="{{ $qm['title'] ?? '' }}"required class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white font-bold">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-slate-500 block mb-0.5">Sub-Judul</label>
                                <input type="text" name="quick_menus[{{ $qIdx }}][subtitle]" value="{{ $qm['subtitle'] ?? '' }}" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white font-medium">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-slate-500 block mb-0.5">URL Tujuan</label>
                                <input type="text" name="quick_menus[{{ $qIdx }}][url]" value="{{ $qm['url'] ?? '/' }}"required class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white font-mono text-[11px]">
                            </div>
                            <div class="grid grid-cols-2 gap-1.5">
                                <div>
                                    <label class="text-[10px] font-bold text-slate-500 block mb-0.5">Ikon FA</label>
                                    <input type="text" name="quick_menus[{{ $qIdx }}][icon]" value="{{ $qm['icon'] ?? 'fa-solid fa-compass' }}" class="w-full px-2 py-1.5 rounded-lg border border-slate-300 bg-white font-mono text-[10px]">
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold text-slate-500 block mb-0.5">Warna</label>
                                    <select name="quick_menus[{{ $qIdx }}][color]" class="w-full px-2 py-1.5 rounded-lg border border-slate-300 bg-white font-semibold text-[11px]">
                                        @foreach(['emerald' => 'Hijau', 'amber' => 'Emas', 'blue' => 'Biru', 'teal' => 'Teal', 'purple' => 'Ungu', 'rose' => 'Rose'] as $cKey => $cLabel)
                                        <option value="{{ $cKey }}" {{ ($qm['color'] ?? 'emerald') === $cKey ? 'selected' : '' }}>{{ $cLabel }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="pt-3 border-t border-slate-200 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-black rounded-xl shadow-sm transition cursor-pointer">
                        <i class="fa-solid fa-floppy-disk mr-1.5"></i>Simpan Perubahan Quick Menu
                    </button>
                </div>
            </form>

            @foreach($quickMenus as $qIdx => $qm)
            <form id="delete-qm-{{ $qIdx }}"action="{{ route('admin.cms.content.delete') }}"method="POST" class="hidden">
                @csrf
                @method('DELETE')
                <input type="hidden" name="module" value="quick_menu">
                <input type="hidden" name="index" value="{{ $qIdx }}">
            </form>
            @endforeach
        </div>
    </div>
    @endif

    <!-- ==========================================================
         TAB: KELOLA MENU HEADER
         ========================================================== -->
    @if($activeTab === 'menu')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 text-xs">
        <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4 self-start">
            <h3 class="font-black text-sm text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-circle-plus text-emerald-600"></i>
                <span>Tambah Menu Header Baru</span>
            </h3>
            <form action="{{ route('admin.cms.content.add') }}"method="POST" class="space-y-3">
                @csrf
                <input type="hidden" name="module" value="menu">
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Nama Menu</label>
                    <input type="text" name="title"required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:border-emerald-500 font-semibold" placeholder="Contoh: SPMB / Beasiswa">
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">URL / Target Link</label>
                    <input type="text" name="url"required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold" placeholder="Contoh: /spmb atau /unit">
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-black shadow-sm cursor-pointer">Tambah Menu Header</button>
            </form>
        </div>

        <div class="lg:col-span-8 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <div class="border-b border-slate-200 pb-3">
                <h3 class="font-black text-sm text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-bars text-emerald-600"></i>
                    <span>Pengaturan &amp; Status Aktif Menu Header ({{ count($headerMenus) }})</span>
                </h3>
                <p class="text-[11px] text-slate-500 font-medium">Centang status aktif untuk menampilkan menu tambahan di bilah navigasi atas website.</p>
            </div>

            <form action="{{ route('admin.cms.content.update') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="module" value="menu">

                <div class="space-y-3">
                    @foreach($headerMenus as $mIdx => $mItem)
                    <div class="flex flex-col sm:flex-row items-center gap-3 p-3 bg-slate-50 border border-slate-200 rounded-xl">
                        <div class="flex items-center gap-2 shrink-0">
                            <input type="hidden" name="menus[{{ $mIdx }}][is_active]" value="0">
                            <input type="checkbox" name="menus[{{ $mIdx }}][is_active]" value="1" {{ (!isset($mItem['is_active']) || $mItem['is_active']) ? 'checked' : '' }} class="w-4 h-4 text-emerald-600 rounded focus:ring-emerald-500">
                            <span class="text-xs font-bold text-slate-700">Aktif</span>
                        </div>

                        <div class="flex-grow grid grid-cols-1 sm:grid-cols-2 gap-2 w-full">
                            <input type="text" name="menus[{{ $mIdx }}][title]" value="{{ $mItem['title'] }}"required class="px-3 py-2 rounded-xl border border-slate-300 bg-white font-bold text-xs" placeholder="Nama Menu">
                            <input type="text" name="menus[{{ $mIdx }}][url]" value="{{ $mItem['url'] }}"required class="px-3 py-2 rounded-xl border border-slate-300 bg-white font-medium text-xs text-slate-600" placeholder="URL">
                        </div>

                        <button type="button" onclick="confirmDeleteSingle('delete-menu-{{ $mIdx }}', '{{ addslashes($mItem['title']) }}')" class="px-3 py-2 bg-rose-50 text-rose-600 hover:bg-rose-100 rounded-xl font-bold text-xs shrink-0 cursor-pointer">
                            <i class="fa-regular fa-trash-can mr-1"></i>Hapus
                        </button>
                    </div>
                    @endforeach
                </div>

                <div class="pt-3 border-t border-slate-200 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-black text-xs rounded-xl shadow-sm cursor-pointer">Simpan Perubahan Menu</button>
                </div>
            </form>

            @foreach($headerMenus as $mIdx => $mItem)
            <form id="delete-menu-{{ $mIdx }}" action="{{ route('admin.cms.content.delete') }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
                <input type="hidden" name="module" value="menu">
                <input type="hidden" name="index" value="{{ $mIdx }}">
            </form>
            @endforeach
        </div>
    </div>
    @endif

    <!-- ==========================================================
         TAB: UNIT PENDIDIKAN & FOTO KEPALA SEKOLAH (TERHUBUNG KE DB PROFIL UNIT)
         ========================================================== -->
    @if($activeTab === 'units')
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-200 pb-4">
            <div>
                <h3 class="font-black text-base text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-school text-emerald-600"></i>
                    <span>Unit Pendidikan SIT Robbani &amp; Foto Kepala Sekolah</span>
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Data kartu unit pendidikan pada halaman utama (`/`), halaman Unit (`/unit`), dan Pimpinan (`/pimpinan`) terhubung otomatis ke Database Profil Unit. Klik tombol edit pada unit terkait untuk memperbarui foto Kepala Sekolah, sambutan, NPSN, akreditasi, dan statistik.</p>
            </div>
            <a href="{{ route('admin.settings.units') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs rounded-xl shrink-0">
                <i class="fa-solid fa-table-list mr-1.5"></i>Buka Daftar Master Unit
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">
            @foreach($unitProfiles as $uItem)
            <div class="rounded-2xl border border-slate-200 bg-slate-50 overflow-hidden flex flex-col justify-between shadow-xs">
                @php
                    $isAdminGrayAvatar = str_contains($uItem['principal_photo'] ?? '', 'gray') || str_contains($uItem['principal_photo'] ?? '', 'avatar');
                @endphp
                <div>
                    <div class="aspect-[4/5] w-full {{ $isAdminGrayAvatar ? 'bg-slate-200' : 'bg-gradient-to-b from-emerald-900 to-slate-900' }} relative overflow-hidden">
                        @if(!empty($uItem['principal_photo']))
                        <img src="{{ asset(ltrim($uItem['principal_photo'], '/')) }}" alt="{{ $uItem['principal_name'] }}" class="w-full h-full object-cover object-top" onerror="this.src='/images/principals/kepsek-smait-gray.svg'">
                        @else
                        <div class="w-full h-full flex flex-col items-center justify-center text-center p-6 text-white/80">
                            <img src="{{ asset(ltrim($uItem['logo'] ?? '/images/logo-robbani-official.png', '/')) }}" alt="{{ $uItem['name'] }}" class="w-20 h-20 object-contain mb-3 opacity-90">
                            <span class="text-xs font-bold uppercase tracking-wider text-amber-300">{{ $uItem['name'] }}</span>
                            <span class="text-[11px] text-emerald-100/80 mt-1">Foto Kepala Sekolah belum diunggah</span>
                        </div>
                        @endif
                        <div class="absolute top-3 left-3 flex items-center gap-1.5">
                            <span class="px-2.5 py-1 rounded-lg bg-emerald-700/95 text-white font-black text-[10px] uppercase shadow">{{ $uItem['akreditasi'] }}</span>
                        </div>
                    </div>

                    <div class="p-4 space-y-2">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-emerald-700">{{ $uItem['level'] }} &bull; {{ $uItem['category_type'] }}</div>
                        <h4 class="font-black text-sm text-slate-900">{{ $uItem['name'] }}</h4>
                        <div class="p-2.5 rounded-xl bg-white border border-slate-200 text-xs">
                            <div class="text-[10px] font-bold text-slate-400 uppercase">{{ $uItem['principal_title'] ?? 'Kepala Sekolah' }}</div>
                            <div class="font-bold text-slate-800 truncate">{{ $uItem['principal_name'] }}</div>
                        </div>
                        <div class="flex items-center justify-between text-[11px] text-slate-500 font-semibold pt-1">
                            <span>NPSN: {{ $uItem['npsn'] }}</span>
                            <span>{{ $uItem['students_count'] }} Murid</span>
                        </div>
                    </div>
                </div>

                <div class="p-3 bg-white border-t border-slate-200 grid grid-cols-2 gap-2">
                    <a href="{{ route('admin.settings.units.edit', ['code' => $uItem['code'], 'tab' => 'sambutan']) }}" class="px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px] text-center transition">
                        <i class="fa-solid fa-camera mr-1"></i>Foto Kepsek
                    </a>
                    <a href="{{ route('admin.settings.units.edit', ['code' => $uItem['code'], 'tab' => 'identitas']) }}" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-[11px] text-center transition">
                        <i class="fa-solid fa-pen-to-square mr-1"></i>Edit Profil
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- ==========================================================
         TAB: PROFIL YAYASAN, SAMBUTAN, VISI-MISI, PILAR & SEJARAH
         ========================================================== -->
    @if($activeTab === 'foundation')
    <form action="{{ route('admin.cms.foundation-profile.update') }}"method="POST"enctype="multipart/form-data" class="space-y-6 text-xs"
          x-data="{
              pillars: {{ Js::from($foundationProfile['pillars'] ?? []) }},
              sejarahItems: {{ Js::from($sejarahData['items'] ?? []) }},
              addPillar() { this.pillars.push({ title: '', desc: '', icon: 'fa-solid fa-star' }); },
              removePillar(i) { this.pillars.splice(i, 1); },
              addSejarah() { this.sejarahItems.push({ year: '{{ date('Y') }}', title: '', desc: '', icon: 'fa-solid fa-landmark' }); },
              removeSejarah(i) { this.sejarahItems.splice(i, 1); }
          }">
        @csrf

        <!-- 1. Identitas Yayasan & Sambutan Ketua -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-6">
            <div class="border-b border-slate-200 pb-4">
                <h3 class="font-black text-base text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-landmark text-emerald-600"></i>
                    <span>Profil Resmi Yayasan, Sambutan Ketua &amp; Visi-Misi</span>
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Mengatur konten halaman Beranda, Profil Yayasan (`/profil`), Sambutan (`/sambutan`), Visi &amp; Misi (`/visi-misi`), serta Dewan Pimpinan (`/pimpinan`).</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1">Nama Resmi Yayasan</label>
                        <input type="text" name="name" value="{{ $foundationProfile['name'] ?? '' }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1">Tagline / Deskripsi Singkat</label>
                        <input type="text" name="tagline" value="{{ $foundationProfile['tagline'] ?? '' }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl font-semibold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1">Tahun Berdiri Yayasan</label>
                        <input type="text" name="founded_year" value="{{ $foundationProfile['founded_year'] ?? '2014' }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl font-bold">
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1">Nama Ketua Yayasan</label>
                        <input type="text" name="chairman_name" value="{{ $foundationProfile['chairman_name'] ?? 'Sughesti Wulandari, S.Pd' }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1">Jabatan Resmi</label>
                        <input type="text" name="chairman_title" value="{{ $foundationProfile['chairman_title'] ?? 'Ketua Yayasan Generasi Robbani Sumatera Selatan' }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl font-semibold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1">Foto Resmi Ketua Yayasan</label>
                        <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-xl flex items-center gap-4">
                            <div class="w-16 h-20 rounded-xl overflow-hidden bg-slate-200 border border-emerald-500 shrink-0 relative">
                                <img id="chairmanPhotoPreview" src="{{ asset(ltrim($foundationProfile['chairman_photo'] ?? '/images/logo-robbani-official.png', '/')) }}" alt="Foto Ketua Yayasan" class="w-full h-full object-cover object-top">
                                <span id="chairmanPhotoBadge" class="hidden absolute bottom-0.5 inset-x-0.5 bg-emerald-600 text-white text-[8px] font-bold text-center py-0.5 rounded">BARU</span>
                            </div>
                            <div class="flex-1 space-y-1">
                                <input type="file" name="chairman_photo_file"accept="image/*" class="w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-600 file:text-white hover:file:bg-emerald-700 cursor-pointer" onchange="previewImage(this, 'chairmanPhotoPreview', 'chairmanPhotoBadge')">
                                <input type="hidden" name="chairman_photo" value="{{ $foundationProfile['chairman_photo'] ?? '' }}">
                                <p class="text-[10px] text-slate-400">Format JPG, PNG, atau WEBP.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-4 border-t border-slate-200 pt-5">
                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1">Teks Kata Sambutan Ketua Yayasan</label>
                    <textarea name="chairman_greeting"rows="5" class="w-full p-3.5 bg-slate-50 border border-slate-300 rounded-xl font-medium">{{ $foundationProfile['chairman_greeting'] ?? '' }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1">Visi Utama Yayasan</label>
                    <textarea name="vision"rows="3" class="w-full p-3.5 bg-slate-50 border border-slate-300 rounded-xl font-bold">{{ $foundationProfile['vision'] ?? '' }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1">Butir-Butir Misi Yayasan (Satu misi per baris)</label>
                    <textarea name="missions"rows="5" class="w-full p-3.5 bg-slate-50 border border-slate-300 rounded-xl font-medium">{{ implode("\n", $foundationProfile['missions'] ?? []) }}</textarea>
                </div>
            </div>
        </div>

        <!-- 2. Pilar Kurikulum Yayasan (/profil & /visi-misi) -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                <div>
                    <h3 class="font-black text-base text-slate-900 flex items-center gap-2">
                        <i class="fa-solid fa-layer-group text-emerald-600"></i>
                        <span>Pilar Pendidikan &amp; Kekhasan Yayasan (`/profil` &amp; `/visi-misi`)</span>
                    </h3>
                    <p class="text-xs text-slate-500">Tambah, ubah, atau hapus butir pilar kurikulum yayasan.</p>
                </div>
                <button type="button" @click="addPillar()" class="px-3.5 py-2 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold hover:bg-emerald-100 cursor-pointer">
                    <i class="fa-solid fa-plus mr-1"></i>Tambah Pilar
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <template x-for="(pl, pIdx) in pillars" :key="pIdx">
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-emerald-700" x-text="'Pilar #' + (pIdx + 1)"></span>
                            <button type="button" @click="removePillar(pIdx)" class="text-rose-600 hover:underline font-bold cursor-pointer">Hapus</button>
                        </div>
                        <div class="grid grid-cols-3 gap-2">
                            <div class="col-span-2">
                                <input type="text" :name="'pillars[' + pIdx + '][title]'" x-model="pl.title" placeholder="Judul Pilar" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-bold">
                            </div>
                            <div>
                                <input type="text" :name="'pillars[' + pIdx + '][icon]'" x-model="pl.icon" placeholder="fa-solid fa-star" class="w-full px-2.5 py-2 rounded-lg border border-slate-300 bg-white font-mono text-[11px]">
                            </div>
                        </div>
                        <textarea :name="'pillars[' + pIdx + '][desc]'" x-model="pl.desc"rows="2" placeholder="Deskripsi singkat pilar..." class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-medium"></textarea>
                    </div>
                </template>
            </div>
        </div>

        <!-- 3. Jejak Langkah & Sejarah Yayasan (/sejarah) -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                <div>
                    <h3 class="font-black text-base text-slate-900 flex items-center gap-2">
                        <i class="fa-solid fa-clock-rotate-left text-emerald-600"></i>
                        <span>Timeline Sejarah Yayasan (`/sejarah`)</span>
                    </h3>
                    <p class="text-xs text-slate-500">Kelola tonggak perjalanan sejarah Yayasan Generasi Robbani di halaman Sejarah.</p>
                </div>
                <button type="button" @click="addSejarah()" class="px-3.5 py-2 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold hover:bg-emerald-100 cursor-pointer">
                    <i class="fa-solid fa-plus mr-1"></i>Tambah Tonggak Sejarah
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Badge Halaman Sejarah</label>
                    <input type="text" name="sejarah_badge" value="{{ $sejarahData['badge'] ?? 'Jejak Langkah' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 font-semibold">
                </div>
                <div class="md:col-span-2">
                    <label class="font-bold text-slate-700 block mb-1">Judul Halaman Sejarah</label>
                    <input type="text" name="sejarah_title" value="{{ $sejarahData['title'] ?? '' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 font-bold">
                </div>
            </div>
            <div>
                <label class="font-bold text-slate-700 block mb-1">Sub-Judul Halaman Sejarah</label>
                <input type="text" name="sejarah_subtitle" value="{{ $sejarahData['subtitle'] ?? '' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 font-medium">
            </div>

            <div class="space-y-3">
                <template x-for="(sj, sIdx) in sejarahItems" :key="sIdx">
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-emerald-700" x-text="'Periode #' + (sIdx + 1)"></span>
                            <button type="button" @click="removeSejarah(sIdx)" class="text-rose-600 hover:underline font-bold cursor-pointer">Hapus</button>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-4 gap-2.5">
                            <div>
                                <label class="text-[10px] font-bold text-slate-500 block mb-0.5">Tahun / Periode</label>
                                <input type="text" :name="'sejarah_items[' + sIdx + '][year]'" x-model="sj.year" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white font-bold">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="text-[10px] font-bold text-slate-500 block mb-0.5">Judul Tonggak Sejarah</label>
                                <input type="text" :name="'sejarah_items[' + sIdx + '][title]'" x-model="sj.title" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white font-bold">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-slate-500 block mb-0.5">Ikon FontAwesome</label>
                                <input type="text" :name="'sejarah_items[' + sIdx + '][icon]'" x-model="sj.icon" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white font-mono text-[11px]">
                            </div>
                        </div>
                        <textarea :name="'sejarah_items[' + sIdx + '][desc]'" x-model="sj.desc"rows="2" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-medium" placeholder="Uraian perjalanan sejarah..."></textarea>
                    </div>
                </template>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-6 py-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-black text-xs shadow-md transition-all flex items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Simpan Profil Yayasan, Visi-Misi &amp; Sejarah</span>
            </button>
        </div>
    </form>
    @endif

    <!-- ==========================================================
         TAB: KONTAK, SOSIAL MEDIA & EMBED GOOGLE MAPS (/kontak & Footer)
         ========================================================== -->
    @if($activeTab === 'contact')
    <form action="{{ route('admin.cms.content.update') }}"method="POST" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-6 text-xs">
        @csrf
        <input type="hidden" name="module" value="contact">

        <div class="border-b border-slate-200 pb-4">
            <h3 class="font-black text-base text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-location-dot text-emerald-600"></i>
                <span>Informasi Kontak, Sosial Media &amp; Peta Lokasi (`/kontak`, Header &amp; Footer)</span>
            </h3>
            <p class="text-xs text-slate-500 mt-0.5">Perubahan pada halaman ini otomatis memperbarui Topbar, Footer, tombol WhatsApp, dan halaman Kontak &amp; Lokasi.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="font-bold text-slate-700 block mb-1">Nama Institusi / Portal Utama</label>
                <input type="text" name="school_name" value="{{ $portalSettings['school_name'] ?? '' }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-bold">
            </div>
            <div>
                <label class="font-bold text-slate-700 block mb-1">Tagline / Jargon Utama</label>
                <input type="text" name="tagline" value="{{ $portalSettings['tagline'] ?? '' }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold">
            </div>
            <div>
                <label class="font-bold text-slate-700 block mb-1">Nomor Telepon / Call Center</label>
                <input type="text" name="contact_phone" value="{{ $portalSettings['contact_phone'] ?? '' }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-bold">
            </div>
            <div>
                <label class="font-bold text-slate-700 block mb-1">Nomor WhatsApp Admin (Format 628...)</label>
                <input type="text" name="contact_whatsapp" value="{{ $portalSettings['contact_whatsapp'] ?? '' }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-bold" placeholder="6281379396649">
            </div>
            <div>
                <label class="font-bold text-slate-700 block mb-1">Alamat Email Resmi</label>
                <input type="email" name="contact_email" value="{{ $portalSettings['contact_email'] ?? '' }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold">
            </div>
            <div>
                <label class="font-bold text-slate-700 block mb-1">Jam Operasional Layanan</label>
                <input type="text" name="contact_hours" value="{{ $portalSettings['contact_hours'] ?? '' }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-semibold">
            </div>
        </div>

        <div>
            <label class="font-bold text-slate-700 block mb-1">Alamat Lengkap Sekretariat Yayasan</label>
            <textarea name="contact_address"rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-medium">{{ $portalSettings['contact_address'] ?? '' }}</textarea>
        </div>

        <div>
            <label class="font-bold text-slate-700 block mb-1">URL Embed Google Maps (src iframe)</label>
            <input type="text" name="contact_maps_embed" value="{{ $portalSettings['contact_maps_embed'] ?? '' }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 font-mono text-[11px]">
            <span class="text-[10px] text-slate-400 block mt-1">Masukkan URL <code>https://www.google.com/maps/embed?pb=...</code>dari menu Bagikan &rarr; Sematkan Peta di Google Maps.</span>
        </div>

        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-3">
            <span class="font-black text-slate-800 uppercase tracking-wider block">Tautan Media Sosial Resmi Yayasan</span>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="font-bold text-slate-600 block mb-1"><i class="fa-brands fa-youtube text-red-600 mr-1"></i>YouTube Channel URL</label>
                    <input type="url" name="social_youtube" value="{{ $portalSettings['social_youtube'] ?? '' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white">
                </div>
                <div>
                    <label class="font-bold text-slate-600 block mb-1"><i class="fa-brands fa-instagram text-pink-600 mr-1"></i>Instagram URL</label>
                    <input type="url" name="social_instagram" value="{{ $portalSettings['social_instagram'] ?? '' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white">
                </div>
                <div>
                    <label class="font-bold text-slate-600 block mb-1"><i class="fa-brands fa-facebook text-blue-600 mr-1"></i>Facebook URL</label>
                    <input type="url" name="social_facebook" value="{{ $portalSettings['social_facebook'] ?? '' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white">
                </div>
                <div>
                    <label class="font-bold text-slate-600 block mb-1"><i class="fa-brands fa-tiktok text-slate-900 mr-1"></i>TikTok URL</label>
                    <input type="url" name="social_tiktok" value="{{ $portalSettings['social_tiktok'] ?? '' }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white">
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-6 py-3 bg-emerald-700 hover:bg-emerald-800 text-white font-black rounded-xl shadow-sm transition cursor-pointer">
                <i class="fa-solid fa-floppy-disk mr-1.5"></i>Simpan Informasi Kontak &amp; Peta
            </button>
        </div>
    </form>
    @endif

    <!-- ==========================================================
         TAB: TESTIMONI WALI MURID & ALUMNI (FULL CRUD)
         ========================================================== -->
    @if($activeTab === 'testimonial')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 text-xs">
        <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4 self-start">
            <h3 class="font-black text-sm text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-circle-plus text-emerald-600"></i>
                <span>Tambah Testimoni Baru</span>
            </h3>
            <form action="{{ route('admin.cms.content.add') }}"method="POST"enctype="multipart/form-data" class="space-y-3">
                @csrf
                <input type="hidden" name="module" value="testimonial">
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Nama Wali Murid / Alumni *</label>
                    <input type="text" name="name"required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-bold" placeholder="Contoh: Bpk. H. Hendra Wijaya">
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Peran / Keterangan *</label>
                    <input type="text" name="role"required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold" placeholder="Contoh: Wali Murid SD IT Robbani">
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Rating Bintang</label>
                    <select name="rating" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-bold">
                        <option value="5">5 Bintang (Sangat Puas)</option>
                        <option value="4">4 Bintang</option>
                    </select>
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Foto Profil (Opsional)</label>
                    <input type="file" name="avatar_file"accept="image/*" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-slate-50 file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-emerald-600 file:text-white file:font-bold cursor-pointer">
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Isi Testimoni / Kesan *</label>
                    <textarea name="quote"rows="4"required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-medium" placeholder="Tuliskan kesan dan pesan..."></textarea>
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-black shadow-sm cursor-pointer">Simpan Testimoni</button>
            </form>
        </div>

        <div class="lg:col-span-8 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="font-black text-sm text-slate-900 border-b border-slate-200 pb-3">Daftar Testimoni Wali Murid &amp; Alumni ({{ count($testimonialList) }})</h3>
            <form action="{{ route('admin.cms.content.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="hidden" name="module" value="testimonial">
                <div class="space-y-3 max-h-[620px] overflow-y-auto pr-1">
                    @foreach($testimonialList as $idx => $tm)
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <img src="{{ $tm['avatar'] ?? '/images/avatar-gray-person.svg' }}" class="w-10 h-10 rounded-full object-cover border border-slate-300 bg-white" onerror="this.src='/images/avatar-gray-person.svg'">
                                <span class="font-bold text-slate-800">Testimoni #{{ $idx + 1 }}</span>
                            </div>
                            <button type="button" onclick="confirmDeleteSingle('delete-testi-{{ $idx }}', '{{ addslashes($tm['name'] ?? '') }}')" class="px-3 py-1 bg-rose-50 text-rose-600 hover:bg-rose-100 rounded-lg font-bold cursor-pointer">Hapus</button>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                            <input type="text" name="items[{{ $idx }}][name]" value="{{ $tm['name'] ?? '' }}" class="px-3 py-2 rounded-lg border border-slate-300 bg-white font-bold" placeholder="Nama">
                            <input type="text" name="items[{{ $idx }}][role]" value="{{ $tm['role'] ?? '' }}" class="px-3 py-2 rounded-lg border border-slate-300 bg-white font-semibold" placeholder="Peran">
                            <input type="file" name="items[{{ $idx }}][avatar_file]"accept="image/*" class="px-2 py-1.5 rounded-lg border border-slate-300 bg-white text-[11px]">
                            <input type="hidden" name="items[{{ $idx }}][avatar]" value="{{ $tm['avatar'] ?? '/images/avatar-gray-person.svg' }}">
                            <input type="hidden" name="items[{{ $idx }}][rating]" value="{{ $tm['rating'] ?? 5 }}">
                        </div>
                        <textarea name="items[{{ $idx }}][quote]"rows="2" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-medium">{{ $tm['quote'] ?? '' }}</textarea>
                    </div>
                    @endforeach
                </div>
                <div class="pt-3 border-t border-slate-200 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-black shadow-sm cursor-pointer">Simpan Perubahan Testimoni</button>
                </div>
            </form>

            @foreach($testimonialList as $idx => $tm)
            <form id="delete-testi-{{ $idx }}"action="{{ route('admin.cms.content.delete') }}"method="POST" class="hidden">
                @csrf
                @method('DELETE')
                <input type="hidden" name="module" value="testimonial">
                <input type="hidden" name="index" value="{{ $idx }}">
            </form>
            @endforeach
        </div>
    </div>
    @endif

    <!-- ==========================================================
         TAB: MODERASI KOMENTAR BERITA & ARTIKEL
         ========================================================== -->
    @if($activeTab === 'comments')
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-5 text-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-200 pb-3">
            <div>
                <h3 class="font-black text-base text-slate-900">Komentar Berita &amp; Artikel</h3>
                <p class="text-xs text-slate-500">Kelola, balas, tampilkan, atau hapus komentar pembaca.</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 font-bold">{{ $commentsList->count() }} Diskusi</span>
        </div>

        <div class="space-y-4">
            @forelse($commentsList as $cm)
                <div class="p-4 rounded-xl border {{ $cm->is_approved ? 'border-slate-200 bg-slate-50/70' : 'border-amber-300 bg-amber-50/60' }} space-y-3" x-data="{ openReply: false }">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="space-y-0.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <strong class="text-sm font-black text-slate-900">{{ $cm->author_name }}</strong>
                                <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold text-[10px]">{{ $cm->author_role }}</span>
                                <span class="px-2 py-0.5 rounded font-bold text-[10px] {{ $cm->is_approved ? 'bg-emerald-600 text-white' : 'bg-amber-500 text-slate-950' }}">
                                    {{ $cm->is_approved ? 'Tampil' : 'Menunggu' }}
                                </span>
                                <span class="text-[11px] text-slate-400">{{ $cm->created_at ? $cm->created_at->format('d M Y H:i') : '' }}</span>
                            </div>
                            <div class="text-[11px] text-slate-500">
                                Pada {{ $cm->post_type === 'artikel' ? 'Artikel' : 'Berita' }}:
                                <a href="{{ $cm->post_type === 'artikel' ? route('school.artikel.show', $cm->post_slug) : route('school.berita.show', $cm->post_slug) }}#komentar" target="_blank" class="font-bold text-emerald-700 hover:underline">
                                    {{ $cm->post_title ?: $cm->post_slug }}
                                </a>
                            </div>
                        </div>

                        <div class="flex items-center gap-1.5 shrink-0">
                            <button type="button" @click="openReply = !openReply" class="px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 font-bold cursor-pointer">
                                <i class="fa-solid fa-reply mr-1"></i>Balas
                            </button>
                            <form action="{{ route('admin.cms.comments.toggle', $cm->id) }}"method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 font-bold cursor-pointer">
                                    {{ $cm->is_approved ? 'Sembunyikan' : 'Tampilkan' }}
                                </button>
                            </form>
                            <form id="del-comment-{{ $cm->id }}"action="{{ route('admin.cms.comments.destroy', $cm->id) }}"method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="confirmDeleteSingle('del-comment-{{ $cm->id }}', '{{ addslashes($cm->author_name) }}')" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                    <p class="text-xs text-slate-800 bg-white p-3 rounded-lg border border-slate-200 whitespace-pre-line">{{ $cm->body }}</p>

                    @if($cm->replies && $cm->replies->count() >0)
                        <div class="pl-4 border-l-2 border-emerald-300 space-y-2">
                            @foreach($cm->replies as $rp)
                                <div class="p-2.5 rounded-lg bg-white border border-slate-200 flex items-start justify-between gap-2">
                                    <div class="space-y-0.5">
                                        <div class="flex items-center gap-1.5">
                                            <strong class="font-bold text-slate-900">{{ $rp->author_name }}</strong>
                                            @if($rp->is_admin_reply)
                                                <span class="px-1.5 py-0.5 rounded bg-emerald-700 text-white text-[9px] font-bold">Admin</span>
                                            @endif
                                            <span class="text-[10px] text-slate-400">{{ $rp->created_at ? $rp->created_at->format('d M Y H:i') : '' }}</span>
                                        </div>
                                        <p class="text-xs text-slate-700 whitespace-pre-line">{{ $rp->body }}</p>
                                    </div>
                                    <form id="del-comment-{{ $rp->id }}"action="{{ route('admin.cms.comments.destroy', $rp->id) }}"method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDeleteSingle('del-comment-{{ $rp->id }}', 'Balasan')" class="text-rose-600 hover:underline font-bold cursor-pointer">Hapus</button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <form x-show="openReply"x-cloak action="{{ route('admin.cms.comments.reply', $cm->id) }}"method="POST" class="flex flex-col sm:flex-row gap-2 pt-1">
                        @csrf
                        <input type="text" name="body"required maxlength="1200" placeholder="Tulis balasan resmi admin..." class="flex-1 px-3 py-2 rounded-lg border border-slate-300 bg-white font-medium">
                        <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-bold shrink-0 cursor-pointer">Kirim Balasan</button>
                    </form>
                </div>
            @empty
                <div class="p-10 text-center text-slate-400 bg-slate-50 rounded-xl border border-dashed border-slate-200">
                    Belum ada komentar masuk pada berita maupun artikel.
                </div>
            @endforelse
        </div>
    </div>
    @endif

    <!-- ==========================================================
         TAB: BERITA & ARTIKEL
         ========================================================== -->
    @if($activeTab === 'news')

    @php
        $unitLabelMap = [
            'tkit' => 'KB/TKIT Robbani',
            'sdit' => 'SD IT Robbani',
            'smpit' => 'SMP IT Robbani',
            'smait' => 'SMA IT Plus Robbani',
            'yayasan' => 'Yayasan',
        ];
    @endphp

    @if(!empty($userUnit))
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <i class="fa-solid fa-user-shield text-xl text-emerald-700"></i>
            <div>
                <strong class="font-black text-sm block">Mode Akses Unit: {{ $unitLabelMap[$userUnit] ?? strtoupper($userUnit) }}</strong>
                <p class="text-xs text-emerald-800">Anda mengelola publikasi berita dan artikel khusus unit <strong>{{ $unitLabelMap[$userUnit] ?? strtoupper($userUnit) }}</strong>.</p>
            </div>
        </div>
        <span class="px-3.5 py-1.5 bg-emerald-700 text-white font-black text-xs rounded-xl uppercase shrink-0">
            {{ $unitLabelMap[$userUnit] ?? strtoupper($userUnit) }}
        </span>
    </div>
    @elseif(!empty($isGlobalAdmin))
    <div class="p-4 rounded-2xl bg-slate-900 text-white flex flex-col lg:flex-row lg:items-center justify-between gap-4 shadow-sm">
        <div class="flex items-center gap-3">
            <i class="fa-solid fa-filter text-emerald-400 text-lg"></i>
            <div>
                <strong class="font-black text-sm block">Filter Berita &amp; Artikel Berdasarkan Unit Pendidikan</strong>
                <p class="text-xs text-slate-300">Berita unit otomatis tampil di portal utama dan hanya tampil pada halaman unit yang bersangkutan.</p>
            </div>
        </div>
        <div class="flex flex-wrap gap-1.5 bg-slate-950 p-1.5 rounded-xl border border-slate-800">
            <a href="{{ route('admin.cms.content', ['tab' => 'news', 'unit_filter' => 'all']) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all {{ ($selectedUnit ?? 'all') === 'all' ? 'bg-emerald-600 text-white' : 'text-slate-400 hover:text-white' }}">Semua ({{ $unitCounts['all'] ?? 0 }})</a>
            <a href="{{ route('admin.cms.content', ['tab' => 'news', 'unit_filter' => 'tkit']) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all {{ ($selectedUnit ?? '') === 'tkit' ? 'bg-amber-600 text-white' : 'text-slate-400 hover:text-white' }}">KB/TKIT ({{ $unitCounts['tkit'] ?? 0 }})</a>
            <a href="{{ route('admin.cms.content', ['tab' => 'news', 'unit_filter' => 'sdit']) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all {{ ($selectedUnit ?? '') === 'sdit' ? 'bg-blue-600 text-white' : 'text-slate-400 hover:text-white' }}">SD IT ({{ $unitCounts['sdit'] ?? 0 }})</a>
            <a href="{{ route('admin.cms.content', ['tab' => 'news', 'unit_filter' => 'smpit']) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all {{ ($selectedUnit ?? '') === 'smpit' ? 'bg-emerald-700 text-white' : 'text-slate-400 hover:text-white' }}">SMP IT ({{ $unitCounts['smpit'] ?? 0 }})</a>
            <a href="{{ route('admin.cms.content', ['tab' => 'news', 'unit_filter' => 'smait']) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all {{ ($selectedUnit ?? '') === 'smait' ? 'bg-purple-600 text-white' : 'text-slate-400 hover:text-white' }}">SMA IT Plus ({{ $unitCounts['smait'] ?? 0 }})</a>
            <a href="{{ route('admin.cms.content', ['tab' => 'news', 'unit_filter' => 'yayasan']) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all {{ ($selectedUnit ?? '') === 'yayasan' ? 'bg-slate-700 text-white' : 'text-slate-400 hover:text-white' }}">Yayasan ({{ $unitCounts['yayasan'] ?? 0 }})</a>
        </div>
    </div>
    @endif

    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-5" x-data="{ 
        selectedItems: [],
        searchQuery: '',
        selectedUnit: 'semua',
        currentPage: 1,
        perPage: 10,
        items: {{ Js::from($newsList) }},
        formatUnitLabel(u) {
            const code = (u || 'yayasan').toLowerCase();
            if (code === 'sdit') return 'SD IT';
            if (code === 'smpit') return 'SMP IT';
            if (code === 'smait') return 'SMA IT PLUS';
            if (code === 'tkit') return 'KB/TKIT';
            return code.toUpperCase();
        },
        get filteredItems() {
            return this.items.filter(item => {
                const matchesSearch = !this.searchQuery || (item.title || '').toLowerCase().includes(this.searchQuery.toLowerCase());
                const itemUnit = (item.unit || 'yayasan').toLowerCase();
                const matchesUnit = this.selectedUnit === 'semua' || itemUnit === this.selectedUnit.toLowerCase();
                return matchesSearch && matchesUnit;
            });
        },
        get totalPages() {
            return Math.ceil(this.filteredItems.length / this.perPage) || 1;
        },
        get paginatedItems() {
            const start = (this.currentPage - 1) * this.perPage;
            return this.filteredItems.slice(start, start + this.perPage);
        },
        get allSlugs() {
            return this.filteredItems.map(item => item.slug || item.title);
        },
        toggleSelectAll(checked) {
            this.selectedItems = checked ? [...this.allSlugs] : [];
        }
    }">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-200 pb-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <h3 class="font-black text-base text-slate-900 flex items-center gap-2">
                        <i class="fa-regular fa-newspaper text-emerald-600"></i>
                        <span>Daftar Publikasi Berita &amp; Artikel</span>
                    </h3>
                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-bold text-xs">
                        {{ count($newsList) }} Konten
                    </span>
                </div>
                <p class="text-xs text-slate-500">Dilengkapi editor kaya fitur (perataan teks, kutipan, unggah foto, video, audio, dan lampiran dokumen).</p>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('admin.cms.post.create') }}" class="px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs shadow-sm transition-all flex items-center gap-2">
                    <i class="fa-solid fa-pen-nib"></i>
                    <span>Tulis Berita / Artikel Baru</span>
                </a>
            </div>
        </div>

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 bg-slate-50 p-3.5 rounded-xl border border-slate-200">
            <div class="flex flex-wrap items-center gap-1.5">
                <span class="text-xs font-bold text-slate-600 mr-1">Unit:</span>
                <button type="button" @click="selectedUnit = 'semua'; currentPage = 1" :class="selectedUnit === 'semua' ? 'bg-emerald-700 text-white border-emerald-700' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100'" class="px-3 py-1.5 rounded-lg font-bold text-xs border transition-all cursor-pointer">Semua</button>
                <button type="button" @click="selectedUnit = 'tkit'; currentPage = 1" :class="selectedUnit === 'tkit' ? 'bg-emerald-700 text-white border-emerald-700' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100'" class="px-3 py-1.5 rounded-lg font-bold text-xs border transition-all cursor-pointer">KB/TKIT</button>
                <button type="button" @click="selectedUnit = 'sdit'; currentPage = 1" :class="selectedUnit === 'sdit' ? 'bg-emerald-700 text-white border-emerald-700' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100'" class="px-3 py-1.5 rounded-lg font-bold text-xs border transition-all cursor-pointer">SD IT</button>
                <button type="button" @click="selectedUnit = 'smpit'; currentPage = 1" :class="selectedUnit === 'smpit' ? 'bg-emerald-700 text-white border-emerald-700' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100'" class="px-3 py-1.5 rounded-lg font-bold text-xs border transition-all cursor-pointer">SMP IT</button>
                <button type="button" @click="selectedUnit = 'smait'; currentPage = 1" :class="selectedUnit === 'smait' ? 'bg-emerald-700 text-white border-emerald-700' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100'" class="px-3 py-1.5 rounded-lg font-bold text-xs border transition-all cursor-pointer">SMA IT Plus</button>
                <button type="button" @click="selectedUnit = 'yayasan'; currentPage = 1" :class="selectedUnit === 'yayasan' ? 'bg-emerald-700 text-white border-emerald-700' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100'" class="px-3 py-1.5 rounded-lg font-bold text-xs border transition-all cursor-pointer">Yayasan</button>
            </div>

            <div class="relative min-w-[240px]">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" x-model="searchQuery" @input="currentPage = 1" placeholder="Cari judul berita / artikel..." class="w-full pl-8 pr-3 py-2 bg-white border border-slate-300 rounded-xl text-xs font-semibold focus:outline-none focus:border-emerald-500">
            </div>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50 px-3.5 py-2.5 rounded-xl border border-slate-200">
            <div class="flex items-center gap-3">
                <label class="flex items-center gap-2 text-xs font-bold text-slate-700 cursor-pointer">
                    <input type="checkbox" @change="toggleSelectAll($event.target.checked)" :checked="selectedItems.length >0 && selectedItems.length === allSlugs.length" class="w-4 h-4 text-emerald-600 rounded border-slate-300">
                    <span>Pilih Semua</span>
                </label>
                <template x-if="selectedItems.length > 0">
                    <span class="text-xs font-bold text-rose-700 bg-rose-100 px-2.5 py-0.5 rounded-lg">
                        <strong x-text="selectedItems.length"></strong>dipilih
                    </span>
                </template>
            </div>

            <template x-if="selectedItems.length > 0">
                <button type="button" @click="confirmDeleteBulk('news', selectedItems)" class="px-3.5 py-1.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-lg transition-all cursor-pointer">
                    <i class="fa-regular fa-trash-can mr-1"></i>Hapus Terpilih
                </button>
            </template>
        </div>

        <div class="space-y-3">
            <template x-for="(news, idx) in paginatedItems" :key="news.slug || idx">
                <div class="p-3.5 rounded-xl border border-slate-200 bg-white hover:border-emerald-300 transition-all flex flex-col md:flex-row items-start md:items-center justify-between gap-4" :class="selectedItems.includes(news.slug || news.title) ? 'ring-2 ring-rose-500 bg-rose-50/30' : ''">
                    <div class="flex items-start md:items-center gap-3.5 min-w-0 flex-1">
                        <input type="checkbox" :value="news.slug || news.title" x-model="selectedItems" class="w-4 h-4 text-rose-600 rounded border-slate-300 cursor-pointer mt-1 md:mt-0 shrink-0">
                        <div class="w-20 h-14 rounded-lg overflow-hidden border border-slate-200 bg-slate-100 shrink-0">
                            <img :src="news.image || '/images/mockup_desktop_1.png'" :alt="news.title" class="w-full h-full object-cover" onerror="this.onerror=null; this.src='/images/logo-robbani-official.png';">
                        </div>
                        <div class="min-w-0 flex-1 space-y-1">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-800 font-bold text-[10px] uppercase border border-emerald-200" x-text="news.category || 'Berita'"></span>
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-bold text-[10px] uppercase" x-text="formatUnitLabel(news.unit)"></span>
                                <span class="text-[11px] text-slate-400" x-text="news.date || '-'"></span>
                            </div>
                            <h4 class="text-sm font-bold text-slate-900 line-clamp-1" x-text="news.title"></h4>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 self-end md:self-center shrink-0">
                        <a :href="'/berita/' + (news.slug || '')" target="_blank" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-lg transition">
                            <i class="fa-solid fa-arrow-up-right-from-square mr-1"></i>Lihat
                        </a>
                        <a :href="'/admin/cms/post/edit?slug=' + encodeURIComponent(news.slug || '')" class="px-3.5 py-1.5 bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white font-bold text-xs rounded-lg border border-emerald-200 transition">
                            <i class="fa-solid fa-pen mr-1"></i>Edit
                        </a>
                        <button type="button" @click="confirmDeleteSingle('delete-news-slug-' + (news.slug || idx), news.title)" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white font-bold text-xs rounded-lg border border-rose-200 transition cursor-pointer">
                            <i class="fa-regular fa-trash-can"></i>
                        </button>
                    </div>
                </div>
            </template>

            <template x-if="filteredItems.length === 0">
                <div class="p-10 text-center bg-slate-50 rounded-2xl border border-slate-200 text-slate-500 space-y-2">
                    <i class="fa-regular fa-folder-open text-2xl text-slate-400"></i>
                    <h4 class="font-bold text-sm text-slate-700">Tidak ada konten yang cocok dengan pencarian.</h4>
                </div>
            </template>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-3 border-t border-slate-200 text-xs font-semibold text-slate-600">
            <div>Halaman <strong x-text="currentPage"></strong>dari <strong x-text="totalPages"></strong>(<span x-text="filteredItems.length"></span>konten)</div>
            <div class="flex items-center gap-1.5">
                <button type="button" @click="if (currentPage >1) currentPage--" :disabled="currentPage === 1" class="px-3 py-1.5 rounded-lg bg-slate-100 border border-slate-200 disabled:opacity-40 cursor-pointer">Sebelumnya</button>
                <button type="button" @click="if (currentPage < totalPages) currentPage++" :disabled="currentPage === totalPages" class="px-3 py-1.5 rounded-lg bg-slate-100 border border-slate-200 disabled:opacity-40 cursor-pointer">Selanjutnya</button>
            </div>
        </div>

        @foreach($newsList as $idx => $news)
        <form id="delete-news-slug-{{ $news['slug'] ?? $idx }}"action="{{ route('admin.cms.content.delete') }}"method="POST" class="hidden">
            @csrf
            @method('DELETE')
            <input type="hidden" name="module" value="news">
            <input type="hidden" name="index" value="{{ $idx }}">
            <input type="hidden" name="slug" value="{{ $news['slug'] ?? '' }}">
            <input type="hidden" name="title" value="{{ $news['title'] ?? '' }}">
            <input type="hidden" name="unit_filter" value="{{ $selectedUnit ?? 'all' }}">
        </form>
        @endforeach
    </div>
    @endif

    <!-- ==========================================================
         TAB: VIDEO YOUTUBE
         ========================================================== -->
    @if($activeTab === 'video')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 text-xs">
        <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4 self-start">
            <h3 class="font-black text-sm text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-circle-play text-emerald-600"></i>
                <span>Tambah Video YouTube Baru</span>
            </h3>
            <form action="{{ route('admin.cms.content.add') }}"method="POST"enctype="multipart/form-data" class="space-y-3">
                @csrf
                <input type="hidden" name="module" value="video">
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Judul Video</label>
                    <input type="text" name="title"required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-bold">
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">YouTube Video ID (Contoh: Q-vZ49vP1_c)</label>
                    <input type="text" name="youtube_id" placeholder="Q-vZ49vP1_c"required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-mono">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Kategori</label>
                        <input type="text" name="category" value="Dokumentasi"required class="w-full px-3 py-2 rounded-xl border border-slate-300 font-semibold">
                    </div>
                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Durasi</label>
                        <input type="text" name="duration" value="05:00"required class="w-full px-3 py-2 rounded-xl border border-slate-300 font-semibold">
                    </div>
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Thumbnail Kustom (Opsional)</label>
                    <input type="file" name="thumbnail_file"accept="image/*" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-slate-50 file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-emerald-600 file:text-white file:font-bold cursor-pointer">
                    <input type="hidden" name="thumbnail" value="/images/mockup_desktop_1.png">
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Deskripsi Singkat</label>
                    <textarea name="desc"rows="2"required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-medium"></textarea>
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-black shadow-sm cursor-pointer">Simpan Video Baru</button>
            </form>
        </div>

        <div class="lg:col-span-8 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="font-black text-sm text-slate-900 border-b border-slate-200 pb-3">Daftar Video Dokumentasi ({{ count($videoList) }})</h3>
            <form action="{{ route('admin.cms.content.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="hidden" name="module" value="video">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-h-[600px] overflow-y-auto pr-1">
                    @foreach($videoList as $idx => $vid)
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-2.5">
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-xs bg-emerald-700 text-white px-2.5 py-0.5 rounded-lg">Video #{{ $idx + 1 }}</span>
                            <button type="button" onclick="confirmDeleteSingle('delete-video-{{ $idx }}', '{{ addslashes($vid['title']) }}')" class="px-2.5 py-1 bg-rose-50 text-rose-600 hover:bg-rose-100 rounded-lg font-bold cursor-pointer">Hapus</button>
                        </div>
                        <input type="text" name="items[{{ $idx }}][title]" value="{{ $vid['title'] }}" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-bold">
                        <div class="grid grid-cols-2 gap-2">
                            <input type="text" name="items[{{ $idx }}][category]" value="{{ $vid['category'] }}" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white font-semibold">
                            <input type="text" name="items[{{ $idx }}][duration]" value="{{ $vid['duration'] }}" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white font-semibold">
                        </div>
                        <input type="text" name="items[{{ $idx }}][youtube_id]" value="{{ $vid['youtube_id'] }}" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white font-mono" placeholder="YouTube ID">
                        <div class="flex items-center gap-3 bg-white p-2 rounded-lg border border-slate-200">
                            <img src="{{ $vid['thumbnail'] }}" class="w-14 h-10 object-cover rounded border border-slate-200 shrink-0" onerror="this.onerror=null; this.src='/images/logo-robbani-official.png';">
                            <input type="file" name="items[{{ $idx }}][thumbnail_file]"accept="image/*" class="w-full text-[11px]">
                            <input type="hidden" name="items[{{ $idx }}][thumbnail]" value="{{ $vid['thumbnail'] }}">
                        </div>
                        <textarea name="items[{{ $idx }}][desc]"rows="2" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white font-medium">{{ $vid['desc'] }}</textarea>
                    </div>
                    @endforeach
                </div>
                <div class="pt-3 border-t border-slate-200 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-black shadow-sm cursor-pointer">Simpan Perubahan Video</button>
                </div>
            </form>

            @foreach($videoList as $idx => $vid)
            <form id="delete-video-{{ $idx }}" action="{{ route('admin.cms.content.delete') }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
                <input type="hidden" name="module" value="video">
                <input type="hidden" name="index" value="{{ $idx }}">
            </form>
            @endforeach
        </div>
    </div>
    @endif

    <!-- ==========================================================
         TAB: AGENDA KEGIATAN
         ========================================================== -->
    @if($activeTab === 'agenda')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 text-xs">
        <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4 self-start">
            <h3 class="font-black text-sm text-slate-900 flex items-center gap-2">
                <i class="fa-regular fa-calendar-plus text-emerald-600"></i>
                <span>Tambah Agenda Baru</span>
            </h3>
            <form action="{{ route('admin.cms.content.add') }}"method="POST" class="space-y-3">
                @csrf
                <input type="hidden" name="module" value="agenda">
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Nama Agenda</label>
                    <input type="text" name="title"required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-bold">
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Tanggal</label>
                        <input type="text" name="date_day" placeholder="25"required class="w-full px-2.5 py-2 rounded-xl border border-slate-300 font-bold">
                    </div>
                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Bulan</label>
                        <input type="text" name="date_month" placeholder="AGU"required class="w-full px-2.5 py-2 rounded-xl border border-slate-300 font-bold">
                    </div>
                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Tahun</label>
                        <input type="text" name="year" value="{{ date('Y') }}"required class="w-full px-2.5 py-2 rounded-xl border border-slate-300 font-bold">
                    </div>
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Waktu</label>
                    <input type="text" name="time" value="08.00 WIB - Selesai"required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold">
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Lokasi</label>
                    <input type="text" name="location" value="Aula SIT Robbani"required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold">
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Kategori</label>
                    <input type="text" name="category" value="Akademik"required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold">
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-black shadow-sm cursor-pointer">Simpan Agenda Baru</button>
            </form>
        </div>

        <div class="lg:col-span-8 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="font-black text-sm text-slate-900 border-b border-slate-200 pb-3">Daftar Agenda Kegiatan ({{ count($agendaList) }})</h3>
            <form action="{{ route('admin.cms.content.update') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="module" value="agenda">
                <div class="space-y-3 max-h-[600px] overflow-y-auto pr-1">
                    @foreach($agendaList as $idx => $ag)
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 flex flex-col md:flex-row gap-3 items-center justify-between">
                        <div class="flex items-center gap-3 w-full">
                            <div class="w-12 h-12 bg-emerald-700 text-white rounded-xl flex flex-col items-center justify-center font-black shrink-0">
                                <span>{{ $ag['date_day'] ?? '01' }}</span>
                                <span class="text-[9px] uppercase">{{ $ag['date_month'] ?? 'JAN' }}</span>
                            </div>
                            <div class="w-full space-y-1.5">
                                <input type="text" name="items[{{ $idx }}][title]" value="{{ $ag['title'] ?? '' }}" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white font-bold">
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-1.5">
                                    <input type="text" name="items[{{ $idx }}][date_day]" value="{{ $ag['date_day'] ?? '' }}" class="px-2 py-1 rounded border border-slate-300 bg-white font-semibold" placeholder="Tgl">
                                    <input type="text" name="items[{{ $idx }}][date_month]" value="{{ $ag['date_month'] ?? '' }}" class="px-2 py-1 rounded border border-slate-300 bg-white font-semibold" placeholder="Bln">
                                    <input type="text" name="items[{{ $idx }}][time]" value="{{ $ag['time'] ?? '' }}" class="px-2 py-1 rounded border border-slate-300 bg-white" placeholder="Waktu">
                                    <input type="text" name="items[{{ $idx }}][location]" value="{{ $ag['location'] ?? '' }}" class="px-2 py-1 rounded border border-slate-300 bg-white" placeholder="Lokasi">
                                </div>
                                <input type="hidden" name="items[{{ $idx }}][year]" value="{{ $ag['year'] ?? date('Y') }}">
                                <input type="hidden" name="items[{{ $idx }}][category]" value="{{ $ag['category'] ?? 'Akademik' }}">
                            </div>
                        </div>
                        <button type="button" onclick="confirmDeleteSingle('delete-agenda-{{ $idx }}', '{{ addslashes($ag['title'] ?? '') }}')" class="px-3 py-1.5 bg-rose-50 text-rose-600 hover:bg-rose-100 rounded-lg font-bold shrink-0 cursor-pointer">Hapus</button>
                    </div>
                    @endforeach
                </div>
                <div class="pt-3 border-t border-slate-200 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-black shadow-sm cursor-pointer">Simpan Perubahan Agenda</button>
                </div>
            </form>

            @foreach($agendaList as $idx => $ag)
            <form id="delete-agenda-{{ $idx }}" action="{{ route('admin.cms.content.delete') }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
                <input type="hidden" name="module" value="agenda">
                <input type="hidden" name="index" value="{{ $idx }}">
            </form>
            @endforeach
        </div>
    </div>
    @endif

    <!-- ==========================================================
         TAB: PENGUMUMAN
         ========================================================== -->
    @if($activeTab === 'announcement')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 text-xs">
        <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4 self-start">
            <h3 class="font-black text-sm text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-bullhorn text-emerald-600"></i>
                <span>Tambah Pengumuman Baru</span>
            </h3>
            <form action="{{ route('admin.cms.content.add') }}"method="POST" class="space-y-3">
                @csrf
                <input type="hidden" name="module" value="announcement">
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Judul Pengumuman</label>
                    <input type="text" name="title"required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-bold">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Kategori</label>
                        <input type="text" name="category" value="Penting" required class="w-full px-3 py-2 rounded-xl border border-slate-300 font-semibold">
                    </div>
                    <div>
                        <label class="font-bold text-slate-700 block mb-1">Tanggal</label>
                        <input type="text" name="date" value="{{ date('d F Y') }}" required class="w-full px-3 py-2 rounded-xl border border-slate-300 font-semibold">
                    </div>
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Ringkasan Pengumuman</label>
                    <textarea name="summary"rows="3"required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-medium"></textarea>
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Tautan Tujuan</label>
                    <input type="text" name="link" value="/spmb"required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold">
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-black shadow-sm cursor-pointer">Simpan Pengumuman Baru</button>
            </form>
        </div>

        <div class="lg:col-span-8 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="font-black text-sm text-slate-900 border-b border-slate-200 pb-3">Daftar Pengumuman Resmi ({{ count($announcementList) }})</h3>
            <form action="{{ route('admin.cms.content.update') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="module" value="announcement">
                <div class="space-y-3 max-h-[600px] overflow-y-auto pr-1">
                    @foreach($announcementList as $idx => $ann)
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-2.5">
                        <div class="flex justify-between items-center">
                            <span class="px-2.5 py-0.5 rounded bg-amber-100 text-amber-800 font-bold text-[10px] uppercase">Pengumuman #{{ $idx + 1 }}</span>
                            <button type="button" onclick="confirmDeleteSingle('delete-ann-{{ $idx }}', '{{ addslashes($ann['title']) }}')" class="px-2.5 py-1 bg-rose-50 text-rose-600 hover:bg-rose-100 rounded-lg font-bold cursor-pointer">Hapus</button>
                        </div>
                        <input type="text" name="items[{{ $idx }}][title]" value="{{ $ann['title'] }}" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-bold">
                        <div class="grid grid-cols-2 gap-2">
                            <input type="text" name="items[{{ $idx }}][category]" value="{{ $ann['category'] }}" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white font-semibold">
                            <input type="text" name="items[{{ $idx }}][date]" value="{{ $ann['date'] }}" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white font-semibold">
                        </div>
                        <textarea name="items[{{ $idx }}][summary]"rows="2" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white font-medium">{{ $ann['summary'] }}</textarea>
                        <input type="text" name="items[{{ $idx }}][link]" value="{{ $ann['link'] }}" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white font-semibold text-slate-600">
                    </div>
                    @endforeach
                </div>
                <div class="pt-3 border-t border-slate-200 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-black shadow-sm cursor-pointer">Simpan Perubahan Pengumuman</button>
                </div>
            </form>

            @foreach($announcementList as $idx => $ann)
            <form id="delete-ann-{{ $idx }}" action="{{ route('admin.cms.content.delete') }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
                <input type="hidden" name="module" value="announcement">
                <input type="hidden" name="index" value="{{ $idx }}">
            </form>
            @endforeach
        </div>
    </div>
    @endif

    <!-- ==========================================================
         TAB: FASILITAS (/fasilitas)
         ========================================================== -->
    @if($activeTab === 'facility')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 text-xs">
        <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4 self-start">
            <h3 class="font-black text-sm text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-building-columns text-emerald-600"></i>
                <span>Tambah Fasilitas Baru</span>
            </h3>
            <form action="{{ route('admin.cms.content.add') }}"method="POST"enctype="multipart/form-data" class="space-y-3">
                @csrf
                <input type="hidden" name="module" value="facility">
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Nama Sarana / Fasilitas</label>
                    <input type="text" name="title"required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-bold">
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Kelas Ikon FontAwesome</label>
                    <input type="text" name="icon" value="fa-solid fa-building-columns"required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-mono text-[11px]">
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Foto Fasilitas (Opsional)</label>
                    <input type="file" name="image_file"accept="image/*" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-slate-50 file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-emerald-600 file:text-white file:font-bold cursor-pointer">
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Deskripsi Fasilitas</label>
                    <textarea name="desc"rows="3"required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-medium"></textarea>
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-black shadow-sm cursor-pointer">Simpan Fasilitas Baru</button>
            </form>
        </div>

        <div class="lg:col-span-8 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="font-black text-sm text-slate-900 border-b border-slate-200 pb-3">Daftar Sarana &amp; Prasarana ({{ count($facilityList) }})</h3>
            <form action="{{ route('admin.cms.content.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="hidden" name="module" value="facility">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-h-[600px] overflow-y-auto pr-1">
                    @foreach($facilityList as $idx => $fac)
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-2.5">
                        <div class="flex justify-between items-center">
                            <span class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold">
                                @if(str_contains($fac['icon'] ?? '', 'fa-'))
                                    <i class="{{ $fac['icon'] }}"></i>
                                @else
                                    <i class="fa-solid fa-building-columns"></i>
                                @endif
                            </span>
                            <button type="button" onclick="confirmDeleteSingle('delete-fac-{{ $idx }}', '{{ addslashes($fac['title']) }}')" class="px-2.5 py-1 bg-rose-50 text-rose-600 hover:bg-rose-100 rounded-lg font-bold cursor-pointer">Hapus</button>
                        </div>
                        <input type="text" name="items[{{ $idx }}][title]" value="{{ $fac['title'] }}" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-bold">
                        <input type="text" name="items[{{ $idx }}][icon]" value="{{ str_contains($fac['icon'] ?? '', 'fa-') ? $fac['icon'] : 'fa-solid fa-building-columns' }}" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white font-mono text-[11px]" placeholder="fa-solid fa-building-columns">
                        <textarea name="items[{{ $idx }}][desc]"rows="2" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white font-medium">{{ $fac['desc'] }}</textarea>
                        @if(!empty($fac['image']))
                        <input type="hidden" name="items[{{ $idx }}][image]" value="{{ $fac['image'] }}">
                        @endif
                    </div>
                    @endforeach
                </div>
                <div class="pt-3 border-t border-slate-200 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-black shadow-sm cursor-pointer">Simpan Perubahan Fasilitas</button>
                </div>
            </form>

            @foreach($facilityList as $idx => $fac)
            <form id="delete-fac-{{ $idx }}" action="{{ route('admin.cms.content.delete') }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
                <input type="hidden" name="module" value="facility">
                <input type="hidden" name="index" value="{{ $idx }}">
            </form>
            @endforeach
        </div>
    </div>
    @endif

    <!-- ==========================================================
         TAB: GALERI FOTO PORTAL (/galeri)
         ========================================================== -->
    @if($activeTab === 'gallery')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 text-xs">
        <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4 self-start">
            <h3 class="font-black text-sm text-slate-900 flex items-center gap-2">
                <i class="fa-regular fa-images text-emerald-600"></i>
                <span>Tambah Foto Galeri Portal</span>
            </h3>
            <form action="{{ route('admin.cms.content.add') }}"method="POST"enctype="multipart/form-data" class="space-y-3">
                @csrf
                <input type="hidden" name="module" value="gallery">
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Judul Foto</label>
                    <input type="text" name="title"required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-bold">
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Kategori</label>
                    <input type="text" name="category" value="Kegiatan Sekolah"required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-semibold">
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Upload File Foto *</label>
                    <input type="file" name="image_file"accept="image/*"required class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-slate-50 file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-emerald-600 file:text-white file:font-bold cursor-pointer">
                    <input type="hidden" name="image" value="">
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Deskripsi Foto</label>
                    <textarea name="desc"rows="2"required class="w-full px-3.5 py-2 rounded-xl border border-slate-300 font-medium"></textarea>
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-black shadow-sm cursor-pointer">Simpan Foto Galeri</button>
            </form>
        </div>

        <div class="lg:col-span-8 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-200 pb-3">
                <div>
                    <h3 class="font-black text-sm text-slate-900">Daftar Foto Galeri Portal Utama ({{ count($galleryList) }})</h3>
                    <p class="text-[11px] text-slate-500">Galeri unit sekolah (KB/TKIT, SD IT, SMP IT, SMA IT Plus) juga otomatis digabungkan pada halaman `/galeri` publik.</p>
                </div>
            </div>
            <form action="{{ route('admin.cms.content.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="hidden" name="module" value="gallery">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-h-[600px] overflow-y-auto pr-1">
                    @foreach($galleryList as $idx => $gal)
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-2.5">
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-xs bg-emerald-700 text-white px-2.5 py-0.5 rounded-lg">Foto #{{ $idx + 1 }}</span>
                            <button type="button" onclick="confirmDeleteSingle('delete-gal-{{ $idx }}', '{{ addslashes($gal['title'] ?? '') }}')" class="px-2.5 py-1 bg-rose-50 text-rose-600 hover:bg-rose-100 rounded-lg font-bold cursor-pointer">Hapus</button>
                        </div>
                        <input type="text" name="items[{{ $idx }}][title]" value="{{ $gal['title'] ?? '' }}" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-bold">
                        <input type="text" name="items[{{ $idx }}][category]" value="{{ $gal['category'] ?? '' }}" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white font-semibold">
                        <div class="flex items-center gap-3 bg-white p-2 rounded-lg border border-slate-200">
                            <img src="{{ $gal['image'] ?? '' }}" class="w-16 h-12 object-cover rounded border border-slate-200 shrink-0" onerror="this.onerror=null; this.src='/images/logo-robbani-official.png';">
                            <input type="file" name="items[{{ $idx }}][image_file]"accept="image/*" class="w-full text-[11px]">
                            <input type="hidden" name="items[{{ $idx }}][image]" value="{{ $gal['image'] ?? '' }}">
                        </div>
                        <textarea name="items[{{ $idx }}][desc]"rows="2" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white font-medium">{{ $gal['desc'] ?? '' }}</textarea>
                    </div>
                    @endforeach
                </div>
                <div class="pt-3 border-t border-slate-200 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-black shadow-sm cursor-pointer">Simpan Perubahan Galeri</button>
                </div>
            </form>

            @foreach($galleryList as $idx => $gal)
            <form id="delete-gal-{{ $idx }}" action="{{ route('admin.cms.content.delete') }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
                <input type="hidden" name="module" value="gallery">
                <input type="hidden" name="index" value="{{ $idx }}">
            </form>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Global Hidden Bulk Delete Form -->
    <form id="bulk-delete-form" action="{{ route('admin.cms.content.delete') }}" method="POST" class="hidden">
        @csrf
        @method('DELETE')
        <input type="hidden" name="module" id="bulk-delete-module" value="news">
        <input type="hidden" name="selected_items" id="bulk-delete-items" value="">
        <input type="hidden" name="unit_filter" value="{{ $selectedUnit ?? 'all' }}">
    </form>

</div>

@push('scripts')
<script>
function previewImage(input, previewId, badgeId) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var img = document.getElementById(previewId);
            if (img) img.src = e.target.result;
            if (badgeId) {
                var badge = document.getElementById(badgeId);
                if (badge) badge.classList.remove('hidden');
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function confirmDeleteSingle(formId, title) {
    var formEl = document.getElementById(formId);
    if (!formEl) return;
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Hapus Item Ini?',
            text: title ? ('"' + title + '"akan dihapus permanen.') : 'Item yang dihapus tidak dapat dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-2xl shadow-xl p-6',
                title: 'font-black text-slate-900 text-base',
                confirmButton: 'rounded-xl font-bold text-xs px-4 py-2',
                cancelButton: 'rounded-xl font-bold text-xs px-4 py-2'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                formEl.submit();
            }
        });
    } else if (confirm('Hapus item ini?')) {
        formEl.submit();
    }
}

function confirmDeleteBulk(moduleName, items) {
    if (!items || items.length === 0) return;
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Hapus ' + items.length + 'Item Sekaligus?',
            text: 'Seluruh item terpilih akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus (' + items.length + ')',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-2xl shadow-xl p-6',
                title: 'font-black text-slate-900 text-base',
                confirmButton: 'rounded-xl font-bold text-xs px-4 py-2',
                cancelButton: 'rounded-xl font-bold text-xs px-4 py-2'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('bulk-delete-form');
                document.getElementById('bulk-delete-module').value = moduleName;
                document.getElementById('bulk-delete-items').value = items.join(',');
                form.submit();
            }
        });
    } else if (confirm('Hapus ' + items.length + 'item terpilih?')) {
        const form = document.getElementById('bulk-delete-form');
        document.getElementById('bulk-delete-module').value = moduleName;
        document.getElementById('bulk-delete-items').value = items.join(',');
        form.submit();
    }
}
</script>
@endpush
@endsection
