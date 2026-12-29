<!DOCTYPE html>
<html lang="id"
      class="scroll-smooth"
      x-data="{
          darkMode: localStorage.getItem('theme_mode') === 'dark',
          mobileMenuOpen: false
      }"
      x-init="$watch('darkMode', val => {
          localStorage.setItem('theme_mode', val ? 'dark' : 'light');
          if (val) { document.documentElement.classList.add('dark'); }
          else { document.documentElement.classList.remove('dark'); }
      })"
      :class="darkMode ? 'dark' : ''">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content=" width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <script>
        (function() {
            try {
                const savedTheme = localStorage.getItem('theme_mode');
                if (savedTheme === 'dark') {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                    if (!savedTheme) {
                        localStorage.setItem('theme_mode', 'light');
                    }
                }
            } catch (e) {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>

    @php
        $siteTitle = $settings['school_name'] ?? 'SIT Robbani Ogan Ilir';
        $siteDesc = $settings['hero_desc'] ?? 'Official Website Sekolah Islam Terpadu (SIT) Robbani Ogan Ilir (KB/TKIT, SD IT, SMP IT, SMA IT Plus) - Yayasan Generasi Robbani Sumatera Selatan.';
        $defaultOgImg = asset('images/og_share_robbani.png') . '?v=11';
        $pageOgImage = trim(View::yieldContent('og_image'));
        $ogImage = $pageOgImage !== '' ? $pageOgImage : $defaultOgImg;
    @endphp

    <title>@yield('title', $siteTitle . ' | Website Resmi SIT Robbani Ogan Ilir')</title>
    <meta name="description" content="@yield('meta_description', $siteDesc)">
    <meta name="keywords" content="@yield('meta_keywords', 'SIT Robbani Ogan Ilir, Sekolah Islam Terpadu Indralaya, KB TKIT Robbani, SD IT Robbani, SMP IT Robbani, SMA IT Plus Robbani, SPMB SIT Robbani 2026/2027, Yayasan Generasi Robbani Sumatera Selatan')">
    <meta name="author" content="SIT Robbani Ogan Ilir">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="theme-color" content="#00843d">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Favicon & Touch Icons -->
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('favicon.png') }}?v=11">
    <link rel="shortcut icon" href="{{ asset('favicon.png') }}?v=11">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon.png') }}?v=11">
    <link rel="image_src" href="{{ $ogImage }}">

    <!-- Open Graph / WhatsApp / Facebook -->
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="Yayasan Generasi Robbani Sumatera Selatan">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('og_title', View::yieldContent('title', $siteTitle))">
    <meta property="og:description" content="@yield('og_description', View::yieldContent('meta_description', $siteDesc))">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:secure_url" content="{{ $ogImage }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">

    <!-- Twitter Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="@yield('og_title', View::yieldContent('title', $siteTitle))">
    <meta name="twitter:description" content="@yield('og_description', View::yieldContent('meta_description', $siteDesc))">
    <meta name="twitter:image" content="{{ $ogImage }}">

    @stack('head_meta')

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800;900&family=Amiri:wght@400;700&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,500..700,0..1,0&display=swap">

    <!-- Tailwind CSS CDN with PPRU Design Tokens -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'system-ui', 'sans-serif'],
                        headline: ['Poppins', 'system-ui', 'sans-serif'],
                        body: ['Poppins', 'system-ui', 'sans-serif'],
                        arabic: ['Amiri', 'serif'],
                    },
                    colors: {
                        'school-green': '#00843d',
                        'school-green-dark': '#00632e',
                        'school-green-deep': '#053d1c',
                        'school-green-light': '#05a849',
                        'school-green-soft': '#ecfdf5',
                        'school-gold': '#f59e0b',
                        'school-gold-light': '#fcd116',
                        'school-gold-dark': '#d97706',
                        'school-sky': '#0284c7',
                        'school-dark': '#0f172a',
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            font-family: 'Poppins', system-ui, -apple-system, sans-serif;
            color: #333333;
            background-color: #ffffff;
            overflow-x: hidden;
            transition: background-color 0.25s ease, color 0.25s ease;
        }
        [x-cloak] { display: none !important; }
        .font-arabic { font-family: 'Amiri', serif; }
        .scrollbar-none::-webkit-scrollbar { display: none; }
        .scrollbar-none { -ms-overflow-style: none; scrollbar-width: none; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* Custom Scrollbar matching PPRU */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #00843d; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #00632e; }

        /* Scroll Reveal Animation */
        .reveal-fade-up {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.45s cubic-bezier(0.16, 1, 0.3, 1), transform 0.45s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .reveal-fade-up.is-revealed,
        .reveal-fade-up.is-visible {
            opacity: 1 !important;
            transform: translateY(0) !important;
        }
        .delay-1 { transition-delay: 60ms; }
        .delay-2 { transition-delay: 120ms; }
        .delay-3 { transition-delay: 180ms; }
        .delay-4 { transition-delay: 240ms; }

        /* Rich Media & SunEditor Content Styling */
        .prose-content {
            font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif;
            line-height: 1.85;
            color: #374151;
            word-break: break-word;
        }
        .prose-content p { margin-bottom: 1.25rem; }
        .prose-content p:not([style*="text-align"]):not([class*="ql-align-"]) {
            text-align: justify;
            text-justify: inter-word;
        }
        .prose-content .ql-align-center, .prose-content [style*="text-align: center"] { text-align: center !important; }
        .prose-content .ql-align-right, .prose-content [style*="text-align: right"] { text-align: right !important; }
        .prose-content .ql-align-left, .prose-content [style*="text-align: left"] { text-align: left !important; }
        .prose-content .ql-align-justify, .prose-content [style*="text-align: justify"] { text-align: justify !important; text-justify: inter-word; }
        .prose-content h1 { font-size: 1.75rem; font-weight: 800; color: #0f172a; margin-top: 2rem; margin-bottom: 1rem; }
        .prose-content h2 { font-size: 1.45rem; font-weight: 700; color: #111827; margin-top: 1.75rem; margin-bottom: 0.85rem; }
        .prose-content h3 { font-size: 1.25rem; font-weight: 600; color: #111827; margin-top: 1.5rem; margin-bottom: 0.75rem; }
        .prose-content h4 { font-size: 1.1rem; font-weight: 600; color: #1e293b; margin-top: 1.25rem; margin-bottom: 0.5rem; }
        .prose-content img { border-radius: 0.75rem; margin: 1.5rem auto; max-width: 100%; height: auto; display: block; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); }
        .prose-content a { color: #00843d; text-decoration: underline; text-underline-offset: 3px; font-weight: 500; }
        .prose-content a:hover { color: #d97706; }
        .prose-content ul { list-style-type: disc !important; margin-left: 1.75rem !important; margin-bottom: 1.25rem; }
        .prose-content ol { list-style-type: decimal !important; margin-left: 1.75rem !important; margin-bottom: 1.25rem; }
        .prose-content li { margin-bottom: 0.35rem; }
        .prose-content blockquote {
            border-left: 4px solid #00843d;
            padding: 1rem 1.25rem;
            font-style: italic;
            color: #334155;
            margin: 1.5rem 0;
            background-color: #f0fdf4;
            border-radius: 0 0.75rem 0.75rem 0;
        }
        .prose-content iframe { width: 100%; aspect-ratio: 16 / 9; border-radius: 1rem; margin: 1.5rem 0; border: none; }
        .prose-content video { width: 100%; max-height: 520px; border-radius: 1rem; margin: 1.5rem 0; background: #0f172a; }
        .prose-content audio { width: 100%; margin: 1.25rem 0; border-radius: 0.75rem; }
        .prose-content hr { border: none; border-top: 1px solid #e2e8f0; margin: 2rem 0; }
        .prose-content figure { margin: 1.5rem auto; text-align: center; }
        .prose-content figcaption { font-size: 0.85rem; color: #64748b; margin-top: 0.5rem; font-style: italic; }
        .prose-content table { width: 100%; border-collapse: collapse; margin: 1.5rem 0; font-size: 0.875rem; display: block; overflow-x: auto; }
        .prose-content th, .prose-content td { border: 1px solid #e2e8f0; padding: 0.6rem 0.85rem; }
        .prose-content th { background-color: #f8fafc; font-weight: 700; }
        .prose-content pre { background-color: #0f172a; color: #e2e8f0; padding: 1rem 1.25rem; border-radius: 0.75rem; overflow-x: auto; margin: 1.25rem 0; font-size: 0.85rem; }
        .prose-content code { background-color: #f1f5f9; color: #0f172a; padding: 0.15rem 0.35rem; border-radius: 0.25rem; font-size: 0.85rem; }
        .prose-content pre code { background-color: transparent; color: inherit; padding: 0; }
        .prose-content .robbani-doc-attachment {
            display: flex; align-items: center; gap: 0.75rem; padding: 0.9rem 1.15rem;
            border: 1px solid #d1fae5; background: #ecfdf5; border-radius: 0.85rem; margin: 1.25rem 0; text-decoration: none !important;
        }
        @media (max-width: 639px) {
            .prose-content p:not([style*="text-align"]):not([class*="ql-align-"]),
            .prose-content h1, .prose-content h2, .prose-content h3, .prose-content h4,
            .prose-content blockquote {
                text-align: center;
            }
            .prose-content img, .prose-content video, .prose-content iframe {
                margin-left: auto;
                margin-right: auto;
            }
            .prose-content .robbani-doc-attachment {
                justify-content: center;
                text-align: center;
            }
        }

        /* Global Dark Mode Styling matching PPRU */
        html.dark { color-scheme: dark; }
        html.dark body { background-color: #0b1120; color: #e2e8f0; }
        html.dark .bg-white { background-color: #111a2e !important; color: #e2e8f0; }
        html.dark .bg-slate-50, html.dark .bg-gray-50 { background-color: #0d1527 !important; }
        html.dark .bg-slate-100, html.dark .bg-gray-100 { background-color: #162036 !important; color: #e2e8f0; }
        html.dark .text-gray-900, html.dark .text-slate-900, html.dark .text-slate-800, html.dark .text-gray-800 { color: #f8fafc !important; }
        html.dark .text-gray-700, html.dark .text-slate-700, html.dark .text-gray-600, html.dark .text-slate-600 { color: #cbd5e1 !important; }
        html.dark .text-gray-500, html.dark .text-slate-500 { color: #94a3b8 !important; }
        html.dark [class*="border-slate-100"], html.dark [class*="border-slate-200"],
        html.dark [class*="border-gray-100"], html.dark [class*="border-gray-200"] { border-color: #1e293b !important; }
        html.dark .bg-emerald-50 { background-color: rgba(6, 78, 59, 0.28) !important; }
        html.dark .bg-amber-50 { background-color: rgba(120, 53, 15, 0.28) !important; }
        html.dark .bg-sky-50 { background-color: rgba(12, 74, 110, 0.28) !important; }
        html.dark input, html.dark select, html.dark textarea {
            background-color: #0f172a !important; color: #f1f5f9 !important; border-color: #334155 !important;
        }
        html.dark .prose-content, html.dark .prose-content p, html.dark .prose-content li,
        html.dark .prose-content span, html.dark .prose-content div { color: #e2e8f0 !important; }
        html.dark .prose-content h1, html.dark .prose-content h2, html.dark .prose-content h3,
        html.dark .prose-content h4, html.dark .prose-content strong, html.dark .prose-content b { color: #ffffff !important; }
        html.dark .prose-content blockquote { background-color: rgba(6, 78, 59, 0.25) !important; color: #a7f3d0 !important; border-left-color: #10b981 !important; }
        html.dark .prose-content th { background-color: #1e293b !important; color: #ffffff !important; border-color: #334155 !important; }
        html.dark .prose-content td { color: #e2e8f0 !important; border-color: #334155 !important; }
        html.dark .prose-content a { color: #34d399 !important; }
        html.dark .prose-content .robbani-doc-attachment { background: rgba(6, 78, 59, 0.28) !important; border-color: #065f46 !important; }
        html.dark ::-webkit-scrollbar-track { background: #0f172a; }
    </style>

    @stack('styles')
</head>
<body class="bg-white dark:bg-[#0b1120] text-gray-800 dark:text-slate-100 flex flex-col min-h-screen font-sans selection:bg-[#00843d] selection:text-white">

    @include('school.partials.header')

    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
            <div class="bg-emerald-50 dark:bg-emerald-950/60 border-l-4 border-[#00843d] p-4 rounded-r-xl shadow-sm flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-circle-check text-[#00843d] dark:text-emerald-400 text-lg"></i>
                    <p class="text-sm font-medium text-emerald-900 dark:text-emerald-200">{{ session('success') }}</p>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 p-1" aria-label="Tutup notifikasi">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
            <div class="bg-red-50 dark:bg-red-950/60 border-l-4 border-red-500 p-4 rounded-r-xl shadow-sm flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-triangle-exclamation text-red-500 text-lg"></i>
                    <p class="text-sm font-medium text-red-800 dark:text-red-200">{{ session('error') }}</p>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-800 p-1" aria-label="Tutup notifikasi error">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>
    @endif

    <main class="flex-grow">
        @yield('content')
    </main>

    @include('school.partials.footer')

    @include('components.chat-ai-widget')

    <!-- Back to Top Button -->
    <button id="backToTopBtn"
            type="button"
            onclick="window.scrollTo({ top: 0, behavior: 'smooth' })"
            aria-label="Kembali ke atas"
            class="fixed bottom-20 right-5 z-30 w-10 h-10 rounded-full bg-[#00843d] hover:bg-[#00632e] text-white shadow-lg flex items-center justify-center opacity-0 pointer-events-none transition-all duration-300 cursor-pointer border border-white/20">
        <i class="fa-solid fa-chevron-up text-sm"></i>
    </button>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const reveals = document.querySelectorAll('.reveal-fade-up');
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-revealed');
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.05, rootMargin: '0px 0px -30px 0px' });
                reveals.forEach(el => observer.observe(el));
            } else {
                reveals.forEach(el => {
                    el.classList.add('is-revealed');
                    el.classList.add('is-visible');
                });
            }

            // Immediately reveal elements above the fold
            setTimeout(() => {
                reveals.forEach(el => {
                    const rect = el.getBoundingClientRect();
                    if (rect.top < window.innerHeight + 60) {
                        el.classList.add('is-revealed');
                        el.classList.add('is-visible');
                    }
                });
            }, 80);

            const backBtn = document.getElementById('backToTopBtn');
            if (backBtn) {
                window.addEventListener('scroll', function () {
                    if (window.scrollY > 320) {
                        backBtn.classList.remove('opacity-0', 'pointer-events-none');
                        backBtn.classList.add('opacity-100', 'pointer-events-auto');
                    } else {
                        backBtn.classList.add('opacity-0', 'pointer-events-none');
                        backBtn.classList.remove('opacity-100', 'pointer-events-auto');
                    }
                });
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
