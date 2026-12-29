<!DOCTYPE html>
<html lang="id" class="h-full theme-emerald">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content=" width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') - SIT Robbani</title>

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"crossorigin="anonymous"referrerpolicy="no-referrer" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        :root, html.theme-emerald, body.theme-emerald {
            --theme-gradient-primary: linear-gradient(135deg, #00843d 0%, #059669 60%, #0d9488 100%);
            --theme-accent: #00843d;
            --theme-accent-dark: #053d1c;
            --theme-accent-light: #ecfdf5;
            --theme-text-accent: #047857;
        }
        html.theme-ocean, body.theme-ocean {
            --theme-gradient-primary: linear-gradient(135deg, #2563eb 0%, #4f46e5 50%, #7c3aed 100%);
            --theme-accent: #2563eb;
            --theme-accent-dark: #1d4ed8;
            --theme-accent-light: #eff6ff;
            --theme-text-accent: #1d4ed8;
        }
        html.theme-magenta, body.theme-magenta {
            --theme-gradient-primary: linear-gradient(135deg, #db2777 0%, #c026d3 50%, #7c3aed 100%);
            --theme-accent: #db2777;
            --theme-accent-dark: #be185d;
            --theme-accent-light: #fdf2f8;
            --theme-text-accent: #be185d;
        }
        html.theme-sunset, body.theme-sunset {
            --theme-gradient-primary: linear-gradient(135deg, #e11d48 0%, #ea580c 50%, #ca8a04 100%);
            --theme-accent: #e11d48;
            --theme-accent-dark: #be123c;
            --theme-accent-light: #fff1f2;
            --theme-text-accent: #be123c;
        }
        html.theme-gold, body.theme-gold {
            --theme-gradient-primary: linear-gradient(135deg, #d97706 0%, #b45309 50%, #78350f 100%);
            --theme-accent: #d97706;
            --theme-accent-dark: #b45309;
            --theme-accent-light: #fffbeb;
            --theme-text-accent: #b45309;
        }

        .bg-theme-gradient { background: var(--theme-gradient-primary) !important; }
        .bg-theme-accent { background-color: var(--theme-accent) !important; }
        .bg-theme-dark { background-color: var(--theme-accent-dark) !important; }
        .bg-theme-light { background-color: var(--theme-accent-light) !important; }
        .text-theme-accent { color: var(--theme-accent) !important; }
        .text-theme-dark { color: var(--theme-text-accent) !important; }
        .border-theme-accent { border-color: var(--theme-accent) !important; }

        .nav-link-active {
            background: var(--theme-gradient-primary) !important;
            color: #ffffff !important;
            box-shadow: 0 6px 16px -4px rgba(0, 132, 61, 0.35);
        }
        .nav-sublink-active {
            color: #34d399 !important;
            background-color: rgba(16, 185, 129, 0.12);
            font-weight: 800;
        }
        #adminSidebar::-webkit-scrollbar { width: 5px; }
        #adminSidebar::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 9999px; }
    </style>

    <script>
        const savedTheme = localStorage.getItem('smartedu_admin_theme') || 'theme-emerald';
        document.documentElement.className = 'h-full ' + savedTheme;
    </script>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex flex-col md:flex-row theme-emerald" id="adminBody">

    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebarMobileBackdrop" onclick="toggleMobileSidebar()" class="fixed inset-0 bg-slate-950/70 backdrop-blur-xs z-40 hidden md:hidden transition-opacity duration-300"></div>

    @php
        $user = Auth::user();
        $isOnlyTeacher = $user && $user->isTeacher() && !$user->isHeadmaster() && !$user->isSuperAdmin() && !$user->isYayasan();
        if ($user && $user->school_id && !$user->isSuperAdmin() && !$user->isYayasan() && !$user->isHumas()) {
            $sidebarSchoolId = $user->school_id;
            session(['dashboard_school_id' => $user->school_id]);
        } else {
            $sidebarSchoolId = session('dashboard_school_id', 'all');
        }
        $sidebarSchools = \App\Models\School::all();

        // Active group detection for smart auto-expand
        $grpWebActive = request()->routeIs('admin.cms.*') || request()->routeIs('admin.settings.portal') || request()->routeIs('admin.settings') || request()->routeIs('admin.settings.units*') || request()->routeIs('admin.settings.sales') || request()->routeIs('admin.public-services.*') || request()->routeIs('admin.faqs.*') || request()->routeIs('admin.ai-trainer.*');
        $grpSpmbActive = request()->routeIs('admin.ppdb-admin.*') || request()->routeIs('admin.settings.spmb*');
        $grpMasterActive = request()->routeIs('admin.master.*');
        $grpAcademicActive = request()->routeIs('admin.academic.*') || request()->routeIs('admin.lms.*') || request()->routeIs('admin.cbt.*');
        $grpStudentActive = request()->routeIs('admin.attendance.*') || request()->routeIs('admin.bk.*') || request()->routeIs('admin.bpi.*');
        $grpHrisActive = request()->routeIs('admin.employees.*') || request()->routeIs('admin.payroll.*') || request()->routeIs('admin.mobile.*');
        $grpFinanceActive = request()->routeIs('admin.finance.*') || request()->routeIs('admin.savings.*') || request()->routeIs('admin.canteen.*');
        $grpFacilityActive = request()->routeIs('admin.library.*') || request()->routeIs('admin.sarpras.*') || request()->routeIs('admin.letters.*');
        $grpSystemActive = request()->routeIs('admin.users.*') || request()->routeIs('admin.modules.*');
    @endphp

    <!-- Clean Structured Sidebar -->
    <aside id="adminSidebar" class="fixed inset-y-0 left-0 z-50 w-72 max-w-[86vw] md:max-w-none md:sticky md:top-0 md:h-screen md:w-64 xl:w-72 -translate-x-full md:translate-x-0 bg-[#0b131f] text-white shrink-0 p-4 flex flex-col justify-between border-r border-slate-800/90 shadow-2xl transition-transform duration-300 ease-in-out overflow-y-auto overflow-x-hidden">
        <div class="space-y-4">

            <!-- Brand Header -->
            <div class="flex items-center justify-between px-1">
                <a href="{{ $isOnlyTeacher ? route('admin.academic.grades') : route('admin.dashboard') }}" class="flex items-center gap-2.5 overflow-hidden group">
                    <div class="w-9 h-9 rounded-xl bg-white p-1 flex items-center justify-center shadow-sm shrink-0">
                        <img src="{{ asset('images/logo-robbani-official.png') }}" alt="SIT Robbani" class="w-full h-full object-contain" onerror="this.style.display='none'">
                    </div>
                    <div class="overflow-hidden">
                        <h2 class="font-black text-sm tracking-tight leading-none text-white flex items-center gap-1.5">
                            <span>SIT Robbani</span>
                            <span class="w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
                        </h2>
                        <p class="text-[10px] text-slate-400 font-semibold tracking-wide mt-1 truncate">{{ $isOnlyTeacher ? 'Portal e-Rapor Guru' : 'Admin & Sistem Terpadu' }}</p>
                    </div>
                </a>

                <button onclick="toggleMobileSidebar()" title="Tutup Menu" class="md:hidden w-7 h-7 rounded-lg bg-slate-800 text-slate-300 hover:text-white flex items-center justify-center text-xs shrink-0 cursor-pointer">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Active Unit / Scope Selector -->
            @if($user && $user->isHumas())
            <div class="p-2.5 rounded-xl bg-slate-900/90 border border-slate-800 flex items-center justify-between text-xs">
                <span class="text-slate-300 font-semibold flex items-center gap-2 truncate">
                    <i class="fa-solid fa-bullhorn text-emerald-400"></i>
                    <span class="truncate">Humas Portal &amp; Unit</span>
                </span>
                <span class="px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300 text-[10px] font-bold">Aktif</span>
            </div>
            @elseif($user && $user->school_id && !$user->isSuperAdmin() && !$user->isYayasan())
            <div class="p-2.5 rounded-xl bg-slate-900/90 border border-slate-800 flex items-center justify-between gap-2 text-xs">
                <div class="flex items-center gap-2 min-w-0">
                    <i class="fa-solid fa-school text-emerald-400 shrink-0"></i>
                    <span class="font-bold text-white truncate">{{ $user->school->name ?? 'Unit Sekolah' }}</span>
                </div>
                <i class="fa-solid fa-lock text-[10px] text-slate-500 shrink-0" title="Terkunci pada unit"></i>
            </div>
            @elseif(!$isOnlyTeacher)
            <div class="p-2.5 rounded-xl bg-slate-900/90 border border-slate-800 space-y-1.5">
                <div class="flex items-center justify-between text-[10px] font-bold text-slate-400">
                    <span class="uppercase tracking-wider">Filter Unit Kerja</span>
                    <span class="text-emerald-400">{{ $sidebarSchoolId === 'all' ? 'Semua Unit' : 'Per Unit' }}</span>
                </div>
                <form action="{{ route('admin.master.switch-school') }}" method="POST">
                    @csrf
                    <select name="school_id" onchange="this.form.submit()" class="w-full px-2.5 py-1.5 rounded-lg bg-slate-950 text-white font-bold text-xs border border-slate-700 focus:outline-none focus:border-emerald-500 cursor-pointer">
                        <option value="all" {{ $sidebarSchoolId == 'all' ? 'selected' : '' }}>Semua Unit (Yayasan)</option>
                        @foreach($sidebarSchools as $sc)
                            <option value="{{ $sc->id }}" {{ $sidebarSchoolId == $sc->id ? 'selected' : '' }}>{{ $sc->name }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
            @endif

            <!-- Quick Search Menu Filter inside Sidebar -->
            <div class="space-y-1.5">
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-[11px]"></i>
                    <input type="text" id="sidebarMenuSearch" oninput="filterSidebarMenus(this.value)" placeholder="Cari menu atau modul..." class="w-full pl-8 pr-7 py-2 rounded-xl bg-slate-900/90 border border-slate-800 text-xs font-semibold text-white placeholder:text-slate-500 focus:outline-none focus:border-emerald-500">
                    <button type="button" id="sidebarSearchClear" onclick="clearSidebarSearch()" class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white text-xs cursor-pointer">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </button>
                </div>
                @if(!$isOnlyTeacher)
                <div class="flex items-center justify-between px-1 text-[10px] text-slate-400 font-semibold">
                    <span>Kategori Menu</span>
                    <button type="button" onclick="toggleAllSidebarGroups()" id="btnToggleAllGroups" class="text-emerald-400 hover:text-emerald-300 font-bold cursor-pointer">
                        Buka Semua
                    </button>
                </div>
                @endif
            </div>

            <!-- Structured Navigation Accordion -->
            <nav class="space-y-1.5 text-xs font-semibold" id="sidebarNav">

                @if(!$isOnlyTeacher)
                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}" data-search="dashboard beranda statistik analitik utama" class="nav-searchable flex items-center justify-between px-3 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.dashboard') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                    <div class="flex items-center gap-2.5">
                        <i class="fa-solid fa-gauge-high w-4 text-center text-xs opacity-90"></i>
                        <span>Dashboard</span>
                    </div>
                </a>
                @endif

                {{-- 1. WEBSITE --}}
                @if(!$isOnlyTeacher && $user && $user->canAccessModule('settings'))
                <div class="sidebar-group rounded-xl border border-slate-800/80 bg-slate-900/40 overflow-hidden" data-group="grpWeb" data-default-open="{{ ($grpWebActive || request()->routeIs('admin.dashboard')) ? '1' : '0' }}">
                    <button type="button" onclick="toggleSidebarGroup('grpWeb')" class="w-full px-3 py-2.5 flex items-center justify-between text-left text-[11px] font-bold uppercase tracking-wider text-slate-300 hover:text-white hover:bg-slate-800/50 transition cursor-pointer">
                        <span class="flex items-center gap-2">
                            <i class="fa-solid fa-globe w-4 text-center text-emerald-400"></i>
                            <span>Website</span>
                        </span>
                        <i class="fa-solid fa-chevron-down text-[10px] text-slate-500 transition-transform duration-200 group-chevron"></i>
                    </button>
                    <div class="group-items px-1.5 pb-2 space-y-0.5">
                        @if($user->school_id && !$user->isSuperAdmin() && !$user->isYayasan() && !$user->isHumas())
                            @php $uCode = strtolower($user->school->code ?? 'sdit'); @endphp
                            <a href="{{ route('admin.settings.units.edit', $uCode) }}" data-search="profil web unit kepala sekolah kepsek" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.settings.units.edit') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                                <i class="fa-solid fa-school w-4 text-center text-xs"></i>
                                <span>Profil Unit</span>
                            </a>
                            <a href="{{ route('admin.cms.content', ['tab' => 'news']) }}" data-search="berita artikel publikasi unit" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.cms.content') && request('tab') !== 'comments' ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                                <i class="fa-regular fa-newspaper w-4 text-center text-xs"></i>
                                <span>Berita Unit</span>
                            </a>
                            <a href="{{ route('admin.cms.content', ['tab' => 'comments']) }}" data-search="komentar diskusi unit" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request('tab') === 'comments' ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                                <i class="fa-regular fa-comments w-4 text-center text-xs"></i>
                                <span>Komentar</span>
                            </a>
                            <a href="{{ route('admin.cms.post.create') }}" data-search="tulis tambah berita artikel baru" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.cms.post.*') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                                <i class="fa-solid fa-pen-nib w-4 text-center text-xs"></i>
                                <span>Tulis Berita</span>
                            </a>
                        @else
                            <a href="{{ route('admin.cms.content') }}" data-search="kelola konten web halaman utama beranda hero banner" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.cms.content') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                                <i class="fa-solid fa-sliders w-4 text-center text-xs"></i>
                                <span>Konten Web</span>
                            </a>
                            <div class="pl-6 pr-1 py-1 space-y-0.5 border-l border-slate-800 ml-4">
                                <a href="{{ route('admin.cms.content', ['tab' => 'quick_menu']) }}" data-search="quick menu akses cepat crud beranda" class="nav-searchable block px-2.5 py-1.5 rounded-lg text-[11px] transition {{ request('tab') === 'quick_menu' ? 'nav-sublink-active' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">Quick Menu</a>
                                <a href="{{ route('admin.cms.content', ['tab' => 'foundation']) }}" data-search="profil yayasan sambutan visi misi sejarah" class="nav-searchable block px-2.5 py-1.5 rounded-lg text-[11px] transition {{ request('tab') === 'foundation' ? 'nav-sublink-active' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">Profil &amp; Sejarah</a>
                                <a href="{{ route('admin.cms.content', ['tab' => 'news']) }}" data-search="berita artikel opini pengumuman agenda" class="nav-searchable block px-2.5 py-1.5 rounded-lg text-[11px] transition {{ request('tab') === 'news' ? 'nav-sublink-active' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">Berita &amp; Artikel</a>
                                <a href="{{ route('admin.cms.content', ['tab' => 'comments']) }}" data-search="komentar diskusi balasan pembaca" class="nav-searchable block px-2.5 py-1.5 rounded-lg text-[11px] transition {{ request('tab') === 'comments' ? 'nav-sublink-active' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">Komentar</a>
                                <a href="{{ route('admin.cms.content', ['tab' => 'gallery']) }}" data-search="galeri foto video testimoni fasilitas" class="nav-searchable block px-2.5 py-1.5 rounded-lg text-[11px] transition {{ in_array(request('tab'), ['gallery','video','testimonial','facility']) ? 'nav-sublink-active' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">Galeri &amp; Media</a>
                                <a href="{{ route('admin.cms.content', ['tab' => 'contact']) }}" data-search="kontak alamat peta google maps whatsapp sosmed" class="nav-searchable block px-2.5 py-1.5 rounded-lg text-[11px] transition {{ request('tab') === 'contact' ? 'nav-sublink-active' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">Kontak &amp; Peta</a>
                            </div>

                            <a href="{{ route('admin.cms.post.create') }}" data-search="tulis tambah berita artikel posting editor" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.cms.post.*') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                                <i class="fa-solid fa-pen-nib w-4 text-center text-xs"></i>
                                <span>Tulis Berita</span>
                            </a>
                            <a href="{{ route('admin.settings.units') }}" data-search="profil unit pendidikan kepala sekolah foto kepsek tk sd it smp it sma it plus" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.settings.units*') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                                <i class="fa-solid fa-school w-4 text-center text-xs"></i>
                                <span>Unit Sekolah</span>
                            </a>
                            <a href="{{ route('admin.settings.portal') }}" data-search="logo favicon tema warna identitas web portal" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.settings.portal') || request()->routeIs('admin.settings') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                                <i class="fa-solid fa-palette w-4 text-center text-xs"></i>
                                <span>Logo &amp; Tema</span>
                            </a>
                            <a href="{{ route('admin.public-services.index') }}" data-search="layanan publik kunjungan kerjasama sewa fasilitas" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.public-services.*') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                                <i class="fa-solid fa-envelope-open-text w-4 text-center text-xs"></i>
                                <span>Layanan Publik</span>
                            </a>
                            @if(!$user->isHumas())
                            <a href="{{ route('admin.faqs.index') }}" data-search="faq tanya jawab bantuan" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.faqs.*') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                                <i class="fa-regular fa-circle-question w-4 text-center text-xs"></i>
                                <span>FAQ</span>
                            </a>
                            <a href="{{ route('admin.ai-trainer.index') }}" data-search="asisten chatbot basis pengetahuan knowledge" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.ai-trainer.*') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                                <i class="fa-solid fa-comments w-4 text-center text-xs"></i>
                                <span>Chatbot</span>
                            </a>
                            @endif
                        @endif
                    </div>
                </div>
                @endif

                {{-- 2. SPMB --}}
                @if(!$isOnlyTeacher && $user && ($user->canAccessModule('cbt_ppdb') || $user->canAccessModule('settings')))
                <div class="sidebar-group rounded-xl border border-slate-800/80 bg-slate-900/40 overflow-hidden" data-group="grpSpmb" data-default-open="{{ $grpSpmbActive ? '1' : '0' }}">
                    <button type="button" onclick="toggleSidebarGroup('grpSpmb')" class="w-full px-3 py-2.5 flex items-center justify-between text-left text-[11px] font-bold uppercase tracking-wider text-slate-300 hover:text-white hover:bg-slate-800/50 transition cursor-pointer">
                        <span class="flex items-center gap-2">
                            <i class="fa-solid fa-user-graduate w-4 text-center text-amber-400"></i>
                            <span>SPMB</span>
                        </span>
                        <i class="fa-solid fa-chevron-down text-[10px] text-slate-500 transition-transform duration-200 group-chevron"></i>
                    </button>
                    <div class="group-items px-1.5 pb-2 space-y-0.5">
                        @if($user->canAccessModule('cbt_ppdb'))
                        <a href="{{ route('admin.ppdb-admin.index') }}" data-search="spmb ppdb pendaftar murid baru verifikasi" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.ppdb-admin.*') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-solid fa-clipboard-check w-4 text-center text-xs"></i>
                            <span>Pendaftar</span>
                        </a>
                        @endif
                        @if($user->canAccessModule('settings') || $user->canAccessModule('cbt_ppdb'))
                        <a href="{{ route('admin.settings.spmb') }}" data-search="pengaturan landing form syarat biaya rekening spmb" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.settings.spmb*') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-solid fa-file-pen w-4 text-center text-xs"></i>
                            <span>Pengaturan SPMB</span>
                        </a>
                        @endif
                    </div>
                </div>
                @endif

                {{-- 3. MASTER DATA --}}
                @if(!$isOnlyTeacher && $user && $user->canAccessModule('master'))
                <div class="sidebar-group rounded-xl border border-slate-800/80 bg-slate-900/40 overflow-hidden" data-group="grpMaster" data-default-open="{{ $grpMasterActive ? '1' : '0' }}">
                    <button type="button" onclick="toggleSidebarGroup('grpMaster')" class="w-full px-3 py-2.5 flex items-center justify-between text-left text-[11px] font-bold uppercase tracking-wider text-slate-300 hover:text-white hover:bg-slate-800/50 transition cursor-pointer">
                        <span class="flex items-center gap-2">
                            <i class="fa-solid fa-database w-4 text-center text-sky-400"></i>
                            <span>Master Data</span>
                        </span>
                        <i class="fa-solid fa-chevron-down text-[10px] text-slate-500 transition-transform duration-200 group-chevron"></i>
                    </button>
                    <div class="group-items px-1.5 pb-2 space-y-0.5">
                        <a href="{{ route('admin.master.index') }}" data-search="master data hub ringkasan" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.master.index') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-solid fa-cubes w-4 text-center text-xs"></i>
                            <span>Ringkasan</span>
                        </a>
                        <a href="{{ route('admin.master.schools') }}" data-search="unit sekolah npsn yayasan" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.master.schools') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-solid fa-building-columns w-4 text-center text-xs"></i>
                            <span>Data Unit</span>
                        </a>
                        <a href="{{ route('admin.master.students') }}" data-search="data murid siswa nisn rfid" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.master.students') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-solid fa-users w-4 text-center text-xs"></i>
                            <span>Data Murid</span>
                        </a>
                        <a href="{{ route('admin.master.classrooms') }}" data-search="tingkat rombel kelas wali kelas" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.master.classrooms') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-solid fa-chalkboard w-4 text-center text-xs"></i>
                            <span>Kelas &amp; Rombel</span>
                        </a>
                        <a href="{{ route('admin.master.curriculums') }}" data-search="kurikulum tahun ajaran semester" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.master.curriculums') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-solid fa-book-bookmark w-4 text-center text-xs"></i>
                            <span>Kurikulum</span>
                        </a>
                        <a href="{{ route('admin.master.references') }}" data-search="referensi mata pelajaran mapel ruangan" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.master.references') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-solid fa-list-check w-4 text-center text-xs"></i>
                            <span>Mapel &amp; Ruang</span>
                        </a>
                    </div>
                </div>
                @endif

                {{-- 4. AKADEMIK --}}
                @php
                    $canViewAcademicGroup = $user && ($user->canAccessModule('academic') || (!$isOnlyTeacher && ($user->canAccessModule('lms') || $user->canAccessModule('cbt_ppdb'))));
                @endphp
                @if($canViewAcademicGroup)
                <div class="sidebar-group rounded-xl border border-slate-800/80 bg-slate-900/40 overflow-hidden" data-group="grpAcademic" data-default-open="{{ ($grpAcademicActive || $isOnlyTeacher) ? '1' : '0' }}">
                    <button type="button" onclick="toggleSidebarGroup('grpAcademic')" class="w-full px-3 py-2.5 flex items-center justify-between text-left text-[11px] font-bold uppercase tracking-wider text-slate-300 hover:text-white hover:bg-slate-800/50 transition cursor-pointer">
                        <span class="flex items-center gap-2">
                            <i class="fa-solid fa-graduation-cap w-4 text-center text-purple-400"></i>
                            <span>Akademik</span>
                        </span>
                        <i class="fa-solid fa-chevron-down text-[10px] text-slate-500 transition-transform duration-200 group-chevron"></i>
                    </button>
                    <div class="group-items px-1.5 pb-2 space-y-0.5">
                        @if($user->canAccessModule('academic'))
                        <a href="{{ route('admin.academic.grades') }}" data-search="erapor e-rapor nilai rapor sit" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.academic.grades*') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-solid fa-book-open w-4 text-center text-xs"></i>
                            <span>e-Rapor</span>
                        </a>
                        <a href="{{ route('admin.academic.schedules') }}" data-search="jadwal kbm pelajaran mingguan" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.academic.schedules') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-regular fa-calendar-days w-4 text-center text-xs"></i>
                            <span>Jadwal KBM</span>
                        </a>
                        <a href="{{ route('admin.academic.journals') }}" data-search="jurnal kbm mengajar guru" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.academic.journals') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-solid fa-clipboard-list w-4 text-center text-xs"></i>
                            <span>Jurnal Guru</span>
                        </a>
                        @endif
                        @if(!$isOnlyTeacher && $user->canAccessModule('lms'))
                        <a href="{{ route('admin.lms.index') }}" data-search="elearning lms materi tugas modul" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.lms.*') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-solid fa-laptop-file w-4 text-center text-xs"></i>
                            <span>E-Learning</span>
                        </a>
                        @endif
                        @if(!$isOnlyTeacher && $user->canAccessModule('cbt_ppdb'))
                        <a href="{{ route('admin.cbt.index') }}" data-search="cbt ujian online bank soal" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.cbt.*') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-solid fa-desktop w-4 text-center text-xs"></i>
                            <span>Ujian CBT</span>
                        </a>
                        @endif
                    </div>
                </div>
                @endif

                {{-- 5. KESISWAAN --}}
                @php
                    $canViewStudentGroup = !$isOnlyTeacher && $user && ($user->canAccessModule('attendance') || $user->canAccessModule('bk') || $user->canAccessModule('bpi'));
                @endphp
                @if($canViewStudentGroup)
                <div class="sidebar-group rounded-xl border border-slate-800/80 bg-slate-900/40 overflow-hidden" data-group="grpStudent" data-default-open="{{ $grpStudentActive ? '1' : '0' }}">
                    <button type="button" onclick="toggleSidebarGroup('grpStudent')" class="w-full px-3 py-2.5 flex items-center justify-between text-left text-[11px] font-bold uppercase tracking-wider text-slate-300 hover:text-white hover:bg-slate-800/50 transition cursor-pointer">
                        <span class="flex items-center gap-2">
                            <i class="fa-solid fa-id-card-clip w-4 text-center text-teal-400"></i>
                            <span>Kesiswaan</span>
                        </span>
                        <i class="fa-solid fa-chevron-down text-[10px] text-slate-500 transition-transform duration-200 group-chevron"></i>
                    </button>
                    <div class="group-items px-1.5 pb-2 space-y-0.5">
                        @if($user->canAccessModule('attendance'))
                        <a href="{{ route('admin.attendance.index') }}" data-search="presensi absensi rfid gate kehadiran murid" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.attendance.index') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-solid fa-id-badge w-4 text-center text-xs"></i>
                            <span>Presensi RFID</span>
                        </a>
                        <a href="{{ route('admin.attendance.leaves') }}" data-search="pengajuan izin sakit murid absen" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.attendance.leaves') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-solid fa-notes-medical w-4 text-center text-xs"></i>
                            <span>Izin &amp; Sakit</span>
                        </a>
                        @endif
                        @if($user->canAccessModule('bk'))
                        <a href="{{ route('admin.bk.index') }}" data-search="bk bimbingan konseling poin pelanggaran prestasi" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.bk.*') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-solid fa-user-shield w-4 text-center text-xs"></i>
                            <span>Konseling BK</span>
                        </a>
                        @endif
                        @if($user->canAccessModule('bpi'))
                        <a href="{{ route('admin.bpi.index') }}" data-search="mutabaah bpi bina pribadi islami halaqah" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.bpi.*') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-solid fa-book-quran w-4 text-center text-xs"></i>
                            <span>Mutaba'ah BPI</span>
                        </a>
                        @endif
                    </div>
                </div>
                @endif

                {{-- 6. KEPEGAWAIAN --}}
                @if(!$isOnlyTeacher && $user && $user->canAccessModule('hris'))
                <div class="sidebar-group rounded-xl border border-slate-800/80 bg-slate-900/40 overflow-hidden" data-group="grpHris" data-default-open="{{ $grpHrisActive ? '1' : '0' }}">
                    <button type="button" onclick="toggleSidebarGroup('grpHris')" class="w-full px-3 py-2.5 flex items-center justify-between text-left text-[11px] font-bold uppercase tracking-wider text-slate-300 hover:text-white hover:bg-slate-800/50 transition cursor-pointer">
                        <span class="flex items-center gap-2">
                            <i class="fa-solid fa-user-tie w-4 text-center text-cyan-400"></i>
                            <span>Kepegawaian</span>
                        </span>
                        <i class="fa-solid fa-chevron-down text-[10px] text-slate-500 transition-transform duration-200 group-chevron"></i>
                    </button>
                    <div class="group-items px-1.5 pb-2 space-y-0.5">
                        <a href="{{ route('admin.employees.index') }}" data-search="pegawai guru staf sdm berkas induk" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.employees.*') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-solid fa-address-card w-4 text-center text-xs"></i>
                            <span>Data Pegawai</span>
                        </a>
                        <a href="{{ route('admin.payroll.index') }}" data-search="gaji payroll slip tunjangan pegawai" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.payroll.*') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-solid fa-money-check-dollar w-4 text-center text-xs"></i>
                            <span>Penggajian</span>
                        </a>
                        <a href="{{ route('admin.mobile.index') }}" data-search="presensi mobile hris aplikasi guru" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.mobile.index') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-solid fa-mobile-screen-button w-4 text-center text-xs"></i>
                            <span>Presensi Mobile</span>
                        </a>
                        <a href="{{ route('admin.mobile.faces') }}" data-search="face id biometrik wajah pegawai" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.mobile.faces') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-solid fa-camera-rotate w-4 text-center text-xs"></i>
                            <span>Face ID</span>
                        </a>
                        <a href="{{ route('admin.mobile.geofence') }}" data-search="geofence gps koordinat lokasi absen" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.mobile.geofence*') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-solid fa-location-crosshairs w-4 text-center text-xs"></i>
                            <span>Geofence GPS</span>
                        </a>
                    </div>
                </div>
                @endif

                {{-- 7. KEUANGAN --}}
                @php
                    $canViewFinanceGroup = !$isOnlyTeacher && $user && ($user->canAccessModule('finance') || $user->canAccessModule('savings') || $user->canAccessModule('canteen'));
                @endphp
                @if($canViewFinanceGroup)
                <div class="sidebar-group rounded-xl border border-slate-800/80 bg-slate-900/40 overflow-hidden" data-group="grpFinance" data-default-open="{{ $grpFinanceActive ? '1' : '0' }}">
                    <button type="button" onclick="toggleSidebarGroup('grpFinance')" class="w-full px-3 py-2.5 flex items-center justify-between text-left text-[11px] font-bold uppercase tracking-wider text-slate-300 hover:text-white hover:bg-slate-800/50 transition cursor-pointer">
                        <span class="flex items-center gap-2">
                            <i class="fa-solid fa-wallet w-4 text-center text-emerald-400"></i>
                            <span>Keuangan</span>
                        </span>
                        <i class="fa-solid fa-chevron-down text-[10px] text-slate-500 transition-transform duration-200 group-chevron"></i>
                    </button>
                    <div class="group-items px-1.5 pb-2 space-y-0.5">
                        @if($user->canAccessModule('finance'))
                        <a href="{{ route('admin.finance.spp-bills') }}" data-search="spp tagihan pembayaran kasir kwitansi arsi" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.finance.spp-bills') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-solid fa-file-invoice-dollar w-4 text-center text-xs"></i>
                            <span>Kasir SPP</span>
                        </a>
                        <a href="{{ route('admin.finance.coa') }}" data-search="coa jurnal umum akuntansi laporan keuangan" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.finance.coa') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-solid fa-chart-pie w-4 text-center text-xs"></i>
                            <span>Akuntansi</span>
                        </a>
                        @endif
                        @if($user->canAccessModule('savings'))
                        <a href="{{ route('admin.savings.index') }}" data-search="tabungan murid teller saldo" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.savings.*') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-solid fa-piggy-bank w-4 text-center text-xs"></i>
                            <span>Tabungan</span>
                        </a>
                        @endif
                        @if($user->canAccessModule('canteen'))
                        <a href="{{ route('admin.canteen.index') }}" data-search="pos kantin koperasi cashless transaksi" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.canteen.*') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-solid fa-cash-register w-4 text-center text-xs"></i>
                            <span>Kantin POS</span>
                        </a>
                        @endif
                    </div>
                </div>
                @endif

                {{-- 8. SARPRAS & SURAT --}}
                @php
                    $canViewFacilityGroup = !$isOnlyTeacher && $user && ($user->canAccessModule('library') || $user->canAccessModule('sarpras') || $user->canAccessModule('letters'));
                @endphp
                @if($canViewFacilityGroup)
                <div class="sidebar-group rounded-xl border border-slate-800/80 bg-slate-900/40 overflow-hidden" data-group="grpFacility" data-default-open="{{ $grpFacilityActive ? '1' : '0' }}">
                    <button type="button" onclick="toggleSidebarGroup('grpFacility')" class="w-full px-3 py-2.5 flex items-center justify-between text-left text-[11px] font-bold uppercase tracking-wider text-slate-300 hover:text-white hover:bg-slate-800/50 transition cursor-pointer">
                        <span class="flex items-center gap-2">
                            <i class="fa-solid fa-folder-tree w-4 text-center text-orange-400"></i>
                            <span>Sarpras &amp; Surat</span>
                        </span>
                        <i class="fa-solid fa-chevron-down text-[10px] text-slate-500 transition-transform duration-200 group-chevron"></i>
                    </button>
                    <div class="group-items px-1.5 pb-2 space-y-0.5">
                        @if($user->canAccessModule('library'))
                        <a href="{{ route('admin.library.index') }}" data-search="perpustakaan buku pinjam elibrary" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.library.*') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-solid fa-book w-4 text-center text-xs"></i>
                            <span>Perpustakaan</span>
                        </a>
                        @endif
                        @if($user->canAccessModule('sarpras'))
                        <a href="{{ route('admin.sarpras.index') }}" data-search="sarpras inventaris aset barang barcode" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.sarpras.*') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-solid fa-boxes-stacked w-4 text-center text-xs"></i>
                            <span>Inventaris</span>
                        </a>
                        @endif
                        @if($user->canAccessModule('letters'))
                        <a href="{{ route('admin.letters.index') }}" data-search="persuratan eoffice surat masuk keluar disposisi tte" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.letters.index') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-solid fa-file-signature w-4 text-center text-xs"></i>
                            <span>Persuratan</span>
                        </a>
                        <div class="pl-6 pr-1 py-1 space-y-0.5 border-l border-slate-800 ml-4">
                            <a href="{{ route('admin.letters.incoming') }}" data-search="buku agenda surat masuk" class="nav-searchable block px-2.5 py-1.5 rounded-lg text-[11px] transition {{ request()->routeIs('admin.letters.incoming') ? 'nav-sublink-active' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">Surat Masuk</a>
                            <a href="{{ route('admin.letters.outgoing') }}" data-search="surat keluar draft nomor" class="nav-searchable block px-2.5 py-1.5 rounded-lg text-[11px] transition {{ request()->routeIs('admin.letters.outgoing') ? 'nav-sublink-active' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">Surat Keluar</a>
                            <a href="{{ route('admin.letters.dispositions') }}" data-search="lembar disposisi pimpinan" class="nav-searchable block px-2.5 py-1.5 rounded-lg text-[11px] transition {{ request()->routeIs('admin.letters.dispositions') ? 'nav-sublink-active' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">Disposisi</a>
                            <a href="{{ route('admin.letters.tte-queue') }}" data-search="antrian tte tanda tangan elektronik" class="nav-searchable block px-2.5 py-1.5 rounded-lg text-[11px] transition {{ request()->routeIs('admin.letters.tte-queue') ? 'nav-sublink-active' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">Antrian TTE</a>
                            <a href="{{ route('admin.letters.templates') }}" data-search="template format surat baku" class="nav-searchable block px-2.5 py-1.5 rounded-lg text-[11px] transition {{ request()->routeIs('admin.letters.templates') ? 'nav-sublink-active' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">Template</a>
                            <a href="{{ route('admin.letters.archive') }}" data-search="arsip digital efiling dokumen" class="nav-searchable block px-2.5 py-1.5 rounded-lg text-[11px] transition {{ request()->routeIs('admin.letters.archive') ? 'nav-sublink-active' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">Arsip</a>
                        </div>
                        @endif
                    </div>
                </div>
                @endif

                {{-- 9. SISTEM --}}
                @if(!$isOnlyTeacher && $user && $user->canAccessModule('settings') && !$user->isHumas() && (!$user->school_id || $user->isSuperAdmin() || $user->isYayasan()))
                <div class="sidebar-group rounded-xl border border-slate-800/80 bg-slate-900/40 overflow-hidden" data-group="grpSystem" data-default-open="{{ $grpSystemActive ? '1' : '0' }}">
                    <button type="button" onclick="toggleSidebarGroup('grpSystem')" class="w-full px-3 py-2.5 flex items-center justify-between text-left text-[11px] font-bold uppercase tracking-wider text-slate-300 hover:text-white hover:bg-slate-800/50 transition cursor-pointer">
                        <span class="flex items-center gap-2">
                            <i class="fa-solid fa-gears w-4 text-center text-slate-400"></i>
                            <span>Sistem</span>
                        </span>
                        <i class="fa-solid fa-chevron-down text-[10px] text-slate-500 transition-transform duration-200 group-chevron"></i>
                    </button>
                    <div class="group-items px-1.5 pb-2 space-y-0.5">
                        <a href="{{ route('admin.users.index') }}" data-search="manajemen akun user pengguna role password" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.users.*') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-solid fa-users-gear w-4 text-center text-xs"></i>
                            <span>Akun &amp; Role</span>
                        </a>
                        <a href="{{ route('admin.modules.index') }}" data-search="modul fitur sistem aktif nonaktif" class="nav-searchable flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition {{ request()->routeIs('admin.modules.*') ? 'nav-link-active font-bold' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                            <i class="fa-solid fa-puzzle-piece w-4 text-center text-xs"></i>
                            <span>Modul</span>
                        </a>
                    </div>
                </div>
                @endif

            </nav>
        </div>

        <!-- Sidebar Bottom User & Logout -->
        <div class="pt-4 mt-4 border-t border-slate-800/90 space-y-2.5">
            <div class="flex items-center gap-2.5 px-1">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name ?? 'Admin') }}&background=00843d&color=ffffff&bold=true" alt="Avatar" class="w-8 h-8 rounded-full border border-emerald-500 shrink-0">
                <div class="min-w-0 flex-1">
                    <div class="text-xs font-bold text-white truncate">{{ $user->name ?? 'Administrator' }}</div>
                    <div class="text-[10px] text-emerald-400 font-semibold truncate">{{ $user->role_name_label ?? 'Super Admin' }}</div>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <a href="{{ route('home') }}" target="_blank" class="py-2 px-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 font-bold text-[11px] flex items-center justify-center gap-1.5 transition">
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                    <span>Web Utama</span>
                </a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" onclick="confirmAdminLogout(event)" class="w-full py-2 px-2.5 rounded-xl bg-rose-600/90 hover:bg-rose-600 text-white font-bold text-[11px] flex items-center justify-center gap-1.5 transition cursor-pointer">
                        <i class="fa-solid fa-right-from-bracket text-[10px]"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

        <!-- Top Bar Header -->
        <header class="bg-white/95 backdrop-blur-md border-b border-slate-200/80 px-4 sm:px-6 py-3 flex items-center justify-between gap-4 sticky top-0 z-20 shadow-2xs">

            <div class="flex items-center gap-3 flex-1 max-w-xl">
                <button onclick="toggleMobileSidebar()" title="Buka Menu Sidebar" class="md:hidden w-9 h-9 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 flex items-center justify-center border border-slate-200 cursor-pointer">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <a href="{{ route('home') }}" target="_blank" class="hidden sm:inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 font-bold text-xs transition shrink-0">
                    <i class="fa-solid fa-globe text-xs"></i>
                    <span>Lihat Website</span>
                </a>

                <!-- Working Global Module Quick Search (Ctrl + K) -->
                <div class="hidden md:flex items-center gap-2 bg-slate-100 hover:bg-slate-100/80 px-3.5 py-2 rounded-xl flex-1 border border-slate-200/80 focus-within:border-emerald-500 focus-within:bg-white transition">
                    <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs"></i>
                    <input type="text" id="topbarQuickSearch" oninput="filterSidebarMenus(this.value, true)"onkeydown="if(event.key==='Enter'){jumpFirstFilteredMenu();}" placeholder="Cari menu cepat (misal: Quick Menu, Kepsek, Berita, SPMB, SPP)..." class="bg-transparent border-none text-xs font-semibold focus:outline-none focus:ring-0 w-full p-0 text-slate-800 placeholder:text-slate-400">
                    <kbd class="hidden xl:inline-block px-1.5 py-0.5 text-[9px] font-mono font-bold text-slate-400 bg-white rounded border border-slate-200 shrink-0">Ctrl K</kbd>
                </div>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <!-- 5 Theme Color Presets -->
                <div class="hidden sm:flex items-center gap-1.5 bg-slate-100 p-1.5 rounded-xl border border-slate-200">
                    <button onclick="setAdminTheme('theme-emerald')" data-theme="theme-emerald" title="Tema Hijau SIT Robbani" class="theme-btn w-5 h-5 rounded-full border-2 border-white shadow-xs hover:scale-110 transition cursor-pointer" style="background: linear-gradient(135deg, #00843d 0%, #059669 100%);"></button>
                    <button onclick="setAdminTheme('theme-ocean')" data-theme="theme-ocean" title="Tema Biru" class="theme-btn w-5 h-5 rounded-full border-2 border-white shadow-xs hover:scale-110 transition cursor-pointer" style="background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);"></button>
                    <button onclick="setAdminTheme('theme-gold')" data-theme="theme-gold" title="Tema Emas" class="theme-btn w-5 h-5 rounded-full border-2 border-white shadow-xs hover:scale-110 transition cursor-pointer" style="background: linear-gradient(135deg, #d97706 0%, #b45309 100%);"></button>
                    <button onclick="setAdminTheme('theme-sunset')" data-theme="theme-sunset" title="Tema Coral" class="theme-btn w-5 h-5 rounded-full border-2 border-white shadow-xs hover:scale-110 transition cursor-pointer" style="background: linear-gradient(135deg, #e11d48 0%, #ea580c 100%);"></button>
                    <button onclick="setAdminTheme('theme-magenta')" data-theme="theme-magenta" title="Tema Ungu" class="theme-btn w-5 h-5 rounded-full border-2 border-white shadow-xs hover:scale-110 transition cursor-pointer" style="background: linear-gradient(135deg, #db2777 0%, #7c3aed 100%);"></button>
                </div>

                @php
                    $topUserPhoto = ($user && $user->avatar)
                        ? (str_starts_with($user->avatar, 'http') ? $user->avatar : asset($user->avatar))
                        : 'https://ui-avatars.com/api/?name=' . urlencode($user->name ?? 'Admin') . '&background=00843d&color=ffffff&bold=true';
                @endphp
                <div class="flex items-center gap-2.5 pl-2 sm:border-l border-slate-200">
                    <img src="{{ $topUserPhoto }}" class="w-8 h-8 rounded-full object-cover border border-slate-300">
                    <div class="hidden lg:block text-left">
                        <span class="block text-xs font-bold text-slate-900 leading-tight">{{ $user->name ?? 'Administrator' }}</span>
                        <span class="block text-[10px] text-emerald-700 font-bold">{{ $user->role_name_label ?? 'Admin Portal' }}</span>
                    </div>
                    <form action="{{ route('admin.logout') }}"method="POST" class="inline-block">
                        @csrf
                        <button type="submit" onclick="confirmAdminLogout(event)" title="Keluar" class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-rose-50 hover:text-rose-700 text-slate-700 border border-slate-200 transition flex items-center gap-1.5 text-xs font-bold cursor-pointer">
                            <i class="fa-solid fa-right-from-bracket text-xs"></i>
                            <span class="hidden md:inline">Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <!-- Main Body Area -->
        <main class="flex-1 p-5 md:p-7 overflow-y-auto bg-slate-50">
            @yield('content')
        </main>
    </div>

    <script>
        function setAdminTheme(themeName) {
            document.documentElement.className = 'h-full ' + themeName;
            document.body.className = document.body.className.replace(/theme-\w+/g, '').trim() + ' ' + themeName;
            localStorage.setItem('smartedu_admin_theme', themeName);

            document.querySelectorAll('.theme-btn').forEach(btn => {
                if (btn.dataset.theme === themeName) {
                    btn.style.boxShadow = '0 0 0 2px #ffffff, 0 0 0 4px #0f172a';
                    btn.style.transform = 'scale(1.12)';
                } else {
                    btn.style.boxShadow = 'none';
                    btn.style.transform = 'scale(1)';
                }
            });

            window.dispatchEvent(new CustomEvent('adminThemeChanged', { detail: { theme: themeName } }));
        }

        function toggleMobileSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('sidebarMobileBackdrop');
            if (!sidebar) return;
            const isOpen = sidebar.classList.contains('translate-x-0');
            if (isOpen) {
                sidebar.classList.remove('translate-x-0');
                sidebar.classList.add('-translate-x-full');
                if (backdrop) backdrop.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            } else {
                sidebar.classList.remove('-translate-x-full');
                sidebar.classList.add('translate-x-0');
                if (backdrop) backdrop.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }
        }

        function setGroupOpenState(groupEl, isOpen) {
            if (!groupEl) return;
            const items = groupEl.querySelector('.group-items');
            const chevron = groupEl.querySelector('.group-chevron');
            if (items) items.style.display = isOpen ? 'block' : 'none';
            if (chevron) chevron.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(-90deg)';
            groupEl.dataset.open = isOpen ? '1' : '0';
        }

        function toggleSidebarGroup(groupName) {
            const groupEl = document.querySelector('.sidebar-group[data-group="' + groupName + '"]');
            if (!groupEl) return;
            const nextState = groupEl.dataset.open !== '1';
            setGroupOpenState(groupEl, nextState);
            try {
                const states = JSON.parse(localStorage.getItem('robbani_sidebar_groups') || '{}');
                states[groupName] = nextState ? 1 : 0;
                localStorage.setItem('robbani_sidebar_groups', JSON.stringify(states));
            } catch (e) {}
            updateToggleAllLabel();
        }

        function toggleAllSidebarGroups() {
            const groups = document.querySelectorAll('.sidebar-group');
            const anyClosed = Array.from(groups).some(g => g.dataset.open !== '1');
            const states = {};
            groups.forEach(g => {
                setGroupOpenState(g, anyClosed);
                states[g.dataset.group] = anyClosed ? 1 : 0;
            });
            try { localStorage.setItem('robbani_sidebar_groups', JSON.stringify(states)); } catch (e) {}
            updateToggleAllLabel();
        }

        function updateToggleAllLabel() {
            const btn = document.getElementById('btnToggleAllGroups');
            if (!btn) return;
            const groups = document.querySelectorAll('.sidebar-group');
            const anyClosed = Array.from(groups).some(g => g.dataset.open !== '1');
            btn.textContent = anyClosed ? 'Buka Semua' : 'Ringkas Menu';
        }

        function filterSidebarMenus(query, fromTopbar = false) {
            const q = (query || '').trim().toLowerCase();
            const sideInput = document.getElementById('sidebarMenuSearch');
            const topInput = document.getElementById('topbarQuickSearch');
            const clearBtn = document.getElementById('sidebarSearchClear');

            if (fromTopbar && sideInput && sideInput.value !== query) sideInput.value = query;
            if (!fromTopbar && topInput && topInput.value !== query) topInput.value = query;
            if (clearBtn) clearBtn.classList.toggle('hidden', q.length === 0);

            const groups = document.querySelectorAll('.sidebar-group');
            if (!q) {
                document.querySelectorAll('.nav-searchable').forEach(el => el.style.display = '');
                groups.forEach(g => {
                    g.style.display = '';
                    setGroupOpenState(g, g.dataset.open === '1');
                });
                return;
            }

            // Filter top-level standalone links
            document.querySelectorAll('#sidebarNav > .nav-searchable').forEach(link => {
                const hay = (link.textContent + ' ' + (link.dataset.search || '')).toLowerCase();
                link.style.display = hay.includes(q) ? '' : 'none';
            });

            groups.forEach(group => {
                let hasMatch = false;
                group.querySelectorAll('.nav-searchable').forEach(link => {
                    const hay = (link.textContent + ' ' + (link.dataset.search || '')).toLowerCase();
                    if (hay.includes(q)) {
                        link.style.display = '';
                        hasMatch = true;
                    } else {
                        link.style.display = 'none';
                    }
                });
                group.style.display = hasMatch ? '' : 'none';
                if (hasMatch) {
                    const items = group.querySelector('.group-items');
                    if (items) items.style.display = 'block';
                }
            });
        }

        function clearSidebarSearch() {
            filterSidebarMenus('');
            const sideInput = document.getElementById('sidebarMenuSearch');
            const topInput = document.getElementById('topbarQuickSearch');
            if (sideInput) sideInput.value = '';
            if (topInput) topInput.value = '';
        }

        function jumpFirstFilteredMenu() {
            const visible = Array.from(document.querySelectorAll('#sidebarNav a.nav-searchable'))
                .find(a => a.offsetParent !== null);
            if (visible && visible.href) {
                window.location.href = visible.href;
            }
        }

        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                const topInput = document.getElementById('topbarQuickSearch');
                const sideInput = document.getElementById('sidebarMenuSearch');
                if (topInput && topInput.offsetParent !== null) {
                    topInput.focus();
                    topInput.select();
                } else if (sideInput) {
                    sideInput.focus();
                    sideInput.select();
                }
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            const savedTheme = localStorage.getItem('smartedu_admin_theme') || 'theme-emerald';
            setAdminTheme(savedTheme);

            let savedStates = {};
            try { savedStates = JSON.parse(localStorage.getItem('robbani_sidebar_groups') || '{}'); } catch (e) {}

            document.querySelectorAll('.sidebar-group').forEach(group => {
                const name = group.dataset.group;
                const forceOpen = group.dataset.defaultOpen === '1';
                const isOpen = forceOpen || savedStates[name] === 1;
                setGroupOpenState(group, isOpen);
            });
            updateToggleAllLabel();
        });

        // Snappy SweetAlert2 Toast & Dialog Helpers (Shortened Timers)
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 1500,
            timerProgressBar: true,
            background: '#0f172a',
            color: '#ffffff',
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            },
            customClass: {
                popup: 'rounded-xl border border-slate-800 shadow-xl text-xs font-bold'
            }
        });

        window.smartAlert = {
            toast: function(icon, title, timer = 1500) {
                return Toast.fire({ icon, title, timer });
            },
            confirmDelete: function(event, form, title = 'Konfirmasi Hapus Data', text = 'Apakah Anda yakin ingin menghapus data ini?') {
                event.preventDefault();
                Swal.fire({
                    title: title,
                    text: text,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#e11d48',
                    cancelButtonColor: '#475569',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    background: '#0f172a',
                    color: '#ffffff',
                    customClass: {
                        popup: 'rounded-2xl border border-slate-800 shadow-2xl p-6 text-xs',
                        confirmButton: 'rounded-xl font-bold px-4 py-2 text-xs',
                        cancelButton: 'rounded-xl font-bold px-4 py-2 text-xs'
                    }
                }).then((result) => {
                    if (result.isConfirmed) form.submit();
                });
            }
        };

        document.addEventListener('submit', function(e) {
            const form = e.target;
            const confirmMsg = form.getAttribute('data-confirm');
            if (confirmMsg && !form.dataset.confirmed) {
                e.preventDefault();
                Swal.fire({
                    title: 'Konfirmasi Tindakan',
                    text: confirmMsg,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#00843d',
                    cancelButtonColor: '#475569',
                    confirmButtonText: 'Ya, Lanjutkan',
                    cancelButtonText: 'Batal',
                    background: '#0f172a',
                    color: '#ffffff',
                    customClass: {
                        popup: 'rounded-2xl border border-slate-800 shadow-2xl p-6 text-xs',
                        confirmButton: 'rounded-xl font-bold px-4 py-2 text-xs',
                        cancelButton: 'rounded-xl font-bold px-4 py-2 text-xs'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.dataset.confirmed = "true";
                        form.submit();
                    }
                });
            }
        });

        function confirmAdminLogout(event) {
            event.preventDefault();
            const form = event.currentTarget.closest('form');
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Keluar dari Dashboard?',
                    text: 'Sesi login Anda akan diakhiri.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#e11d48',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Keluar',
                    cancelButtonText: 'Batal',
                    customClass: {
                        popup: 'rounded-2xl shadow-xl p-6 text-xs',
                        confirmButton: 'rounded-xl font-bold px-4 py-2 text-xs',
                        cancelButton: 'rounded-xl font-bold px-4 py-2 text-xs'
                    }
                }).then((result) => {
                    if (result.isConfirmed) form.submit();
                });
            } else if (confirm('Keluar dari Dashboard Admin?')) {
                form.submit();
            }
        }
    </script>

    <!-- Snappy SweetAlert2 Session Flash Notifications -->
    @if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: @json(session('success')),
                timer: 1500,
                timerProgressBar: true,
                showConfirmButton: false,
                background: '#0f172a',
                color: '#ffffff',
                iconColor: '#10b981',
                customClass: {
                    popup: 'rounded-2xl border border-slate-800 shadow-2xl px-4 py-3 text-xs font-bold'
                }
            });
        });
    </script>
    @endif

    @if(session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan',
                text: @json(session('error')),
                timer: 2200,
                timerProgressBar: true,
                showConfirmButton: true,
                confirmButtonText: 'Tutup',
                confirmButtonColor: '#e11d48',
                background: '#0f172a',
                color: '#ffffff',
                iconColor: '#f43f5e',
                customClass: {
                    popup: 'rounded-2xl border border-slate-800 shadow-2xl p-6 text-xs',
                    confirmButton: 'rounded-xl font-bold px-4 py-2 text-xs'
                }
            });
        });
    </script>
    @endif

    @if(session('warning'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'warning',
                title: @json(session('warning')),
                timer: 1800,
                timerProgressBar: true,
                showConfirmButton: false,
                background: '#0f172a',
                color: '#ffffff',
                iconColor: '#f59e0b',
                customClass: {
                    popup: 'rounded-2xl border border-slate-800 shadow-2xl px-4 py-3 text-xs font-bold'
                }
            });
        });
    </script>
    @endif

    @if(session('info'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'info',
                title: @json(session('info')),
                timer: 1500,
                timerProgressBar: true,
                showConfirmButton: false,
                background: '#0f172a',
                color: '#ffffff',
                iconColor: '#3b82f6',
                customClass: {
                    popup: 'rounded-2xl border border-slate-800 shadow-2xl px-4 py-3 text-xs font-bold'
                }
            });
        });
    </script>
    @endif

    @if(isset($errors) && $errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            let errorHtml = '<ul style="text-align: left; font-size: 0.8rem; padding-left: 1.2rem; list-style-type: disc; color: #fca5a5;">';
            @foreach($errors->all() as $error)
                errorHtml += '<li style="margin-bottom: 3px;">' + @json($error) + '</li>';
            @endforeach
            errorHtml += '</ul>';

            Swal.fire({
                icon: 'error',
                title: 'Validasi Data Gagal',
                html: errorHtml,
                timer: 1800,
                timerProgressBar: true,
                showConfirmButton: true,
                confirmButtonText: 'Periksa',
                confirmButtonColor: '#e11d48',
                background: '#0f172a',
                color: '#ffffff',
                iconColor: '#f43f5e',
                customClass: {
                    popup: 'rounded-2xl border border-slate-800 shadow-2xl p-6 text-xs',
                    confirmButton: 'rounded-xl font-bold px-4 py-2 text-xs'
                }
            });
        });
    </script>
    @endif

    @stack('scripts')
</body>
</html>
