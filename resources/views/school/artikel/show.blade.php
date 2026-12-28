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
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        if (localStorage.getItem('theme_mode') === 'dark') {
            document.documentElement.classList.add('dark');
        } else if (localStorage.getItem('theme_mode') === 'light') {
            document.documentElement.classList.remove('dark');
        }
    </script>
    <title>{{ $article['title'] }} | {{ $settings['school_name'] ?? 'SIT Robbani Ogan Ilir' }}</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($article['content'] ?? ''))), 160) }}">
    
    <!-- Favicon & Touch Icons -->
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('favicon.png') }}?v=11">
    <link rel="shortcut icon" href="{{ asset('favicon.png') }}?v=11">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon.png') }}?v=11">
    @php
        $rawArtImg = $article['image'] ?? '/images/og_share_robbani.png';
        $fullArtImg = str_starts_with($rawArtImg, 'http') ? $rawArtImg : asset(ltrim($rawArtImg, '/'));
    @endphp
    <link rel="image_src" href="{{ $fullArtImg }}">

    <!-- Open Graph / Facebook / WhatsApp SEO -->
    <meta property="og:type" content="article">
    <meta property="og:site_name" content="Yayasan Generasi Robbani Sumatera Selatan">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $article['title'] }}">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($article['content'] ?? ''))), 160) }}">
    <meta property="og:image" content="{{ $fullArtImg }}">
    <meta property="og:image:secure_url" content="{{ $fullArtImg }}">
    <meta property="og:locale" content="id_ID">

    <!-- Twitter Card SEO -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="{{ $article['title'] }}">
    <meta name="twitter:description" content="{{ \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($article['content'] ?? ''))), 160) }}">
    <meta name="twitter:image" content="{{ $fullArtImg }}">
    
    <!-- Tailwind CSS CDN with darkMode: 'class' -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        theme: {
                            emerald: '#059669',
                            teal: '#0d9488',
                            orange: '#ea580c',
                            blue: '#2563eb',
                            purple: '#9333ea',
                        }
                    },
                    fontFamily: {
                        sans: ["Inter", "sans-serif"],
                        headline: ["Montserrat", "sans-serif"],
                        body: ["Inter", "sans-serif"],
                    }
                }
            }
        }
    </script>
    
    <!-- Google Fonts & Alpine.js -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Montserrat:wght@700;800;900&family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" referrerpolicy="no-referrer" />
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; transition: background-color 0.3s, color 0.3s; }
        .font-headline { font-family: 'Montserrat', sans-serif; }
        [x-cloak] { display: none !important; }

        /* Typography & Alignment-Aware Article Content */
        .prose-content {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            font-size: 1.05rem;
            line-height: 1.95;
            word-break: break-word;
            letter-spacing: -0.011em;
        }
        @media (min-width: 640px) {
            .prose-content {
                font-size: 1.125rem;
                line-height: 2.0;
            }
        }
        .prose-content p,
        .prose-content div:not(.wp-block-columns):not(.row):not(.se-component):not(.se-video-container) {
            margin-bottom: 1.35rem;
            line-height: 1.95;
        }
        .prose-content p:not([style*="text-align"]):not(.ql-align-center):not(.ql-align-right):not(.ql-align-left) {
            text-align: justify;
            text-justify: inter-word;
        }
        .prose-content .ql-align-center { text-align: center !important; }
        .prose-content .ql-align-right { text-align: right !important; }
        .prose-content .ql-align-justify { text-align: justify !important; text-justify: inter-word; }
        .prose-content .ql-align-left { text-align: left !important; }
        .prose-content h1 {
            font-size: 1.7rem;
            font-weight: 900;
            margin-top: 2.25rem;
            margin-bottom: 1rem;
            line-height: 1.3;
            color: #0f172a;
        }
        .dark .prose-content h1 { color: #f8fafc; }
        .prose-content h2 {
            font-size: 1.45rem;
            font-weight: 900;
            margin-top: 2.25rem;
            margin-bottom: 1rem;
            line-height: 1.35;
            color: #0f172a;
        }
        .dark .prose-content h2 { color: #f8fafc; }
        .prose-content h3 {
            font-size: 1.25rem;
            font-weight: 800;
            margin-top: 1.75rem;
            margin-bottom: 0.85rem;
            color: #1e293b;
        }
        .dark .prose-content h3 { color: #f1f5f9; }
        .prose-content h4 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-top: 1.5rem;
            margin-bottom: 0.75rem;
            color: #334155;
        }
        .dark .prose-content h4 { color: #e2e8f0; }
        .prose-content strong {
            font-weight: 800;
            color: #0f172a;
        }
        .dark .prose-content strong { color: #ffffff; }
        .prose-content ul, .prose-content ol {
            margin-bottom: 1.5rem;
            padding-left: 1.5rem;
        }
        .prose-content ul { list-style-type: disc; }
        .prose-content ol { list-style-type: decimal; }
        .prose-content li { margin-bottom: 0.6rem; line-height: 1.8; }
        .prose-content blockquote {
            border-left: 4px solid #059669;
            padding: 1rem 1.35rem;
            margin: 1.75rem 0;
            background: rgba(5, 150, 105, 0.07);
            border-radius: 0 1.25rem 1.25rem 0;
            font-style: italic;
            font-family: 'Lora', Georgia, serif;
            font-size: 1.1rem;
        }
        .prose-content hr {
            border: 0;
            border-top: 2px solid rgba(148, 163, 184, 0.35);
            margin: 2rem 0;
        }
        .prose-content pre {
            background: #0f172a;
            color: #e2e8f0;
            padding: 1rem 1.25rem;
            border-radius: 0.875rem;
            overflow-x: auto;
            font-size: 0.9rem;
            margin: 1.5rem 0;
        }
        .prose-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 1.5rem 0;
            overflow-x: auto;
            display: block;
        }
        .prose-content th, .prose-content td {
            border: 1px solid rgba(148, 163, 184, 0.4);
            padding: 0.65rem 0.9rem;
            text-align: left;
            font-size: 0.95rem;
        }
        .prose-content th {
            background: rgba(5, 150, 105, 0.1);
            font-weight: 800;
        }
        .prose-content video, .prose-content iframe {
            max-width: 100%;
            border-radius: 1rem;
            margin: 1.5rem auto;
            display: block;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }
        .prose-content iframe {
            width: 100%;
            aspect-ratio: 16 / 9;
            min-height: 320px;
        }
        .prose-content audio {
            width: 100%;
            margin: 1.25rem 0;
            display: block;
            border-radius: 0.75rem;
        }
        .prose-content figure {
            margin: 1.5rem auto;
            text-align: center;
        }
        .prose-content figcaption {
            font-size: 0.85rem;
            color: #64748b;
            margin-top: 0.5rem;
            font-style: italic;
        }
        .prose-content .robbani-doc-attachment {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.75rem 1.15rem;
            background: #ecfdf5;
            border: 1px solid #86efac;
            border-radius: 0.875rem;
            color: #065f46;
            font-weight: 700;
            text-decoration: none;
            margin: 0.5rem 0;
        }
        .dark .prose-content .robbani-doc-attachment {
            background: #0d2a14;
            border-color: #166534;
            color: #86efac;
        }

        /* Responsive Article Images Fix */
        .prose-content img {
            max-width: 100%;
            height: auto !important;
            border-radius: 1rem;
            margin: 1.5rem auto;
            display: block;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
            object-fit: contain;
        }

        /* Constraint small inline icons / cliparts that shouldn't stretch */
        .prose-content img.inline-icon-img,
        .prose-content img[src*="icon"],
        .prose-content img[src*="emoji"],
        .prose-content img[src*="smiley"],
        .prose-content img[src*="pin"],
        .prose-content img[src*="globe"],
        .prose-content img[src*="phone"],
        .prose-content img[src*="book"],
        .prose-content img[src*="clipart"],
        .prose-content img.wp-smiley,
        .prose-content img.emoji {
            max-width: 52px !important;
            max-height: 52px !important;
            width: auto !important;
            height: auto !important;
            display: inline-block !important;
            margin: 0.25rem 0.5rem !important;
            vertical-align: middle !important;
            border-radius: 0.375rem !important;
            box-shadow: none !important;
        }
    </style>

    <!-- Smooth Scroll Reveal Animation Styles -->
    <style>
        .scroll-reveal, .reveal-fade-up, .reveal-scale-up, .reveal-slide-left, .reveal-slide-right {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .reveal-scale-up { transform: scale(0.93); }
        .reveal-slide-left { transform: translateX(-35px); }
        .reveal-slide-right { transform: translateX(35px); }

        .scroll-reveal.is-visible, .reveal-fade-up.is-visible, .reveal-scale-up.is-visible,
        .reveal-slide-left.is-visible, .reveal-slide-right.is-visible, .revealed {
            opacity: 1 !important;
            transform: translateY(0) scale(1) translateX(0) !important;
        }

        .delay-100 { transition-delay: 100ms; }
        .delay-200 { transition-delay: 200ms; }
        .delay-300 { transition-delay: 300ms; }
        .delay-400 { transition-delay: 400ms; }
        .delay-500 { transition-delay: 500ms; }
    </style>
</head>
<body class="bg-slate-50 dark:bg-[#060e07] text-slate-900 dark:text-[#f7fee7] antialiased min-h-screen pb-24 lg:pb-12 transition-colors duration-300">

    @include('school.partials.header')

    <!-- Main Container: 2-Column Desktop Layout -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-10">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- SISI KIRI (lg:col-span-8): ARTIKEL UTAMA -->
            <article class="lg:col-span-8 space-y-6">
                
                <!-- Breadcrumbs & Category Badge -->
                <div class="space-y-3">
                    <div class="flex flex-wrap items-center gap-2 text-xs font-bold text-slate-500 dark:text-slate-400">
                        <a href="{{ route('home') }}" class="hover:text-emerald-600 dark:hover:text-[#c6f634]">Beranda</a>
                        <span>/</span>
                        <a href="{{ route('school.artikel') }}" class="hover:text-emerald-600 dark:hover:text-[#c6f634]">Artikel</a>
                        <span>/</span>
                        <span class="text-slate-800 dark:text-slate-200 font-extrabold">{{ $article['category'] ?? 'Edukasi Islam' }}</span>
                    </div>

                    <span class="px-3.5 py-1 rounded-full text-xs font-black text-white uppercase shadow-sm bg-emerald-700 inline-block">
                        {{ $article['category'] ?? 'Artikel' }}
                    </span>

                    <!-- Headline Title -->
                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold font-headline text-slate-900 dark:text-white leading-tight tracking-tight">
                        {{ $article['title'] }}
                    </h1>

                    <!-- Author & Metadata Line -->
                    <div class="flex flex-wrap items-center gap-3 text-xs font-bold text-slate-500 dark:text-slate-400 border-y border-slate-200 dark:border-[#1a3d1e] py-3.5">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-full bg-emerald-700 text-white font-black flex items-center justify-center text-[10px] shadow-xs">
                                {{ strtoupper(substr($article['author'] ?? 'U', 0, 2)) }}
                            </div>
                            <span class="text-slate-900 dark:text-slate-200 font-extrabold">{{ $article['author'] ?? 'Ustadz Pembina SIT Robbani' }}</span>
                        </div>
                        <span>•</span>
                        <span>🗓️ {{ $article['date'] }}</span>
                        <span>•</span>
                        <span>⏱️ 4 Menit Baca</span>
                        <span>•</span>
                        <span>📖 Rubrik Edukasi &amp; Karakter</span>
                    </div>
                </div>

                <!-- Featured Hero Image (Tampilan Penuh & Utuh Tanpa Terpotong) -->
                <div class="bg-white dark:bg-[#07170a] rounded-3xl overflow-hidden border border-slate-200 dark:border-[#1a3d1e] shadow-md">
                    <div class="relative w-full bg-slate-100 dark:bg-[#030904] flex items-center justify-center p-2 sm:p-4 md:p-6 overflow-hidden min-h-[220px]">
                        <!-- Ambient Blur Effect in Background -->
                        <div class="absolute inset-0 bg-cover bg-center blur-2xl opacity-20 dark:opacity-25 scale-110 pointer-events-none select-none" style="background-image: url('{{ $article['image'] }}');"></div>
                        <img src="{{ $article['image'] }}" 
                             alt="{{ $article['title'] }}" 
                             class="relative z-10 w-auto h-auto max-w-full max-h-[650px] sm:max-h-[750px] object-contain rounded-xl sm:rounded-2xl shadow-sm mx-auto block transition-transform duration-300" 
                             loading="eager"
                             onerror="this.onerror=null; this.src='/images/logo-robbani-official.png'; this.className='relative z-10 w-full max-w-xs p-8 object-contain bg-white dark:bg-transparent';">
                    </div>
                    <div class="p-3 sm:p-3.5 bg-slate-50 dark:bg-[#0a1f0e] text-[10px] sm:text-[11px] text-slate-600 dark:text-slate-300 text-center font-bold border-t border-slate-200 dark:border-[#1a3d1e] flex items-center justify-center gap-1.5">
                        <span>📷</span> Dokumentasi rubrik edukasi &amp; wacana {{ $settings['school_name'] ?? 'SIT Robbani' }}.
                    </div>
                </div>

                <!-- Main Content Text Box -->
                <div class="bg-white dark:bg-[#07170a] p-6 sm:p-9 rounded-3xl border border-slate-200 dark:border-[#1a3d1e] shadow-sm text-slate-800 dark:text-slate-200 prose-content">
                    {!! $article['content'] !!}
                </div>

                <!-- Interactive Compact Social Share Action Bar (WA, FB, IG, Telegram, TikTok, Threads, X, Copy Link) -->
                <div class="p-3 sm:p-4 rounded-2xl bg-slate-50 dark:bg-[#07170a] border border-slate-200 dark:border-[#1a3d1e] flex flex-col sm:flex-row items-center justify-between gap-3 shadow-xs">
                    <div class="space-y-0.5 text-center sm:text-left">
                        <span class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider flex items-center justify-center sm:justify-start gap-1.5">
                            <span>🚀</span> <span>Bagikan Artikel Ini:</span>
                        </span>
                        <span class="text-[10px] sm:text-[11px] text-slate-500 dark:text-slate-400 font-medium block">Tebarkan ilmu dan kebaikan artikel SIT Robbani ke media sosial</span>
                    </div>
                    
                    <!-- Icon Social Buttons (Compact Single Row Fit) -->
                    <div class="flex items-center justify-center gap-1.5 shrink-0">
                        <!-- WhatsApp -->
                        <a href="https://api.whatsapp.com/send?text={{ urlencode($article['title'] . ' ' . request()->fullUrl()) }}" target="_blank" title="Bagikan ke WhatsApp" class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg sm:rounded-xl bg-[#25D366] hover:bg-[#1fa951] text-white flex items-center justify-center shadow-xs hover:scale-110 transition-all">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-1.157 4.228 4.278-1.121z"/></svg>
                        </a>

                        <!-- Facebook -->
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" target="_blank" title="Bagikan ke Facebook" class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg sm:rounded-xl bg-[#1877F2] hover:bg-[#145dbb] text-white flex items-center justify-center shadow-xs hover:scale-110 transition-all">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>

                        <!-- Instagram -->
                        <button onclick="navigator.clipboard.writeText(window.location.href); alert('Link disalin! Buka Instagram dan tempel di Story / Bio Anda.');" title="Bagikan ke Instagram" class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg sm:rounded-xl bg-gradient-to-tr from-[#f09433] via-[#dc2743] to-[#bc1888] text-white flex items-center justify-center shadow-xs hover:scale-110 transition-all">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </button>

                        <!-- Telegram -->
                        <a href="https://t.me/share/url?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($article['title']) }}" target="_blank" title="Bagikan ke Telegram" class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg sm:rounded-xl bg-[#229ED9] hover:bg-[#1c80b0] text-white flex items-center justify-center shadow-xs hover:scale-110 transition-all">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 0c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.446 1.394c-.16.16-.295.295-.605.295l.213-3.053 5.56-5.023c.242-.213-.054-.333-.373-.121l-6.871 4.326-2.962-.924c-.643-.204-.657-.643.136-.953l11.57-4.461c.537-.196 1.006.128.832.941z"/></svg>
                        </a>

                        <!-- TikTok -->
                        <button onclick="navigator.clipboard.writeText(window.location.href); alert('Link disalin! Buka TikTok dan bagikan ke teman Anda.');" title="Bagikan ke TikTok" class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg sm:rounded-xl bg-[#000000] hover:bg-slate-900 text-white flex items-center justify-center shadow-xs hover:scale-110 transition-all border border-slate-800">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.67 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.82.57-1.31 1.56-1.3 2.56.02 1.03.58 1.98 1.46 2.47.88.5 2 .48 2.85-.02.77-.47 1.25-1.35 1.26-2.25.02-4.8.01-9.6.01-14.4z"/></svg>
                        </button>

                        <!-- Threads -->
                        <a href="https://www.threads.net/intent/post?text={{ urlencode($article['title'] . ' ' . request()->fullUrl()) }}" target="_blank" title="Bagikan ke Threads" class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg sm:rounded-xl bg-[#000000] hover:bg-slate-900 text-white flex items-center justify-center shadow-xs hover:scale-110 transition-all border border-slate-800">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.186 24h-.007c-3.582-.024-6.333-1.254-8.176-3.657C2.295 18.2 1.5 15.244 1.5 11.83 1.5 8.397 2.292 5.43 3.988 3.321 5.82 1.034 8.57 0 12.18 0c3.55 0 6.275 1.01 8.098 3.003 1.706 1.865 2.522 4.478 2.522 7.842v1.272c0 2.27-.584 4.093-1.737 5.418-1.127 1.295-2.73 1.986-4.762 1.986-1.748 0-3.178-.54-4.25-1.605-1.074-1.066-1.62-2.527-1.62-4.342 0-1.808.544-3.267 1.616-4.337 1.07-1.068 2.497-1.61 4.24-1.61 1.294 0 2.428.32 3.37.952.126-1.716-.277-3.012-1.198-3.854-.925-.845-2.355-1.273-4.25-1.273-2.617 0-4.526.688-5.674 2.046-1.07 1.266-1.583 3.19-1.583 5.717 0 2.54.512 4.47 1.583 5.736 1.15 1.358 3.057 2.046 5.674 2.046 1.702 0 3.177-.32 4.382-.952.164 1.344.02 2.378-.426 3.076-.59.92-1.652 1.386-3.16 1.386-1.505 0-2.564-.466-3.15-1.386-.184-.288-.337-.645-.457-1.07l-2.072.563c.204.815.516 1.5.934 2.054 1.026 1.36 2.68 2.05 4.917 2.05 2.235 0 3.89-.69 4.918-2.05.772-.888 1.168-2.18 1.168-3.84v-1.27c0-2.774-.63-4.887-1.874-6.28C17.387 2.87 15.116 2.04 12.18 2.04c-2.935 0-5.206.83-6.748 2.467-1.42 1.507-2.13 3.738-2.13 6.63 0 2.893.71 5.124 2.13 6.63 1.542 1.637 3.813 2.467 6.748 2.467 1.688 0 3.167-.325 4.394-.966.19 1.378.026 2.443-.492 3.166-.69 1.07-1.92 1.614-3.656 1.614-1.737 0-2.966-.544-3.656-1.614-.23-.357-.403-.787-.517-1.29l-2.07.562c.204.872.548 1.603 1.032 2.193z"/></svg>
                        </a>

                        <!-- X / Twitter -->
                        <a href="https://twitter.com/intent/tweet?text={{ urlencode($article['title']) }}&url={{ urlencode(request()->fullUrl()) }}" target="_blank" title="Bagikan ke X (Twitter)" class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg sm:rounded-xl bg-[#000000] hover:bg-slate-900 text-white flex items-center justify-center shadow-xs hover:scale-110 transition-all border border-slate-800">
                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </a>

                        <!-- Copy Direct Link (Pure SVG Icon) -->
                        <button onclick="navigator.clipboard.writeText(window.location.href); alert('Tautan artikel berhasil disalin ke clipboard!');" title="Salin Tautan" class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg sm:rounded-xl bg-slate-700 hover:bg-slate-800 text-white flex items-center justify-center shadow-xs hover:scale-110 transition-all">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M16 1H8C6.9 1 6 1.9 6 3v1H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2v-1h2c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2h-2V3c0-1.1-.9-2-2-2zm-6 2h4v2h-4V3zm6 17H4V6h2v12h10v2zm2-3H8V6h10v11z"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Navigation Previous / Next Article Bar -->
                <div class="pt-4 border-t border-slate-200 dark:border-[#1a3d1e] flex flex-col sm:flex-row items-center justify-between gap-3">
                    <a href="{{ route('school.artikel') }}" class="w-full sm:w-auto px-5 py-3 rounded-2xl bg-white dark:bg-[#07170a] border border-slate-200 dark:border-[#1a3d1e] text-slate-800 dark:text-slate-200 font-extrabold text-xs hover:border-emerald-500 hover:text-emerald-700 dark:hover:text-[#c6f634] transition-all shadow-xs flex items-center justify-center gap-2">
                        <span>← Lihat Artikel Lainnya</span>
                    </a>
                    <a href="{{ route('home') }}" class="w-full sm:w-auto px-5 py-3 rounded-2xl bg-emerald-700 hover:bg-emerald-800 text-white font-black text-xs transition-all shadow-md flex items-center justify-center gap-2">
                        <span>Kembali ke Beranda Utama 🏠</span>
                    </a>
                </div>

            </article>

            <!-- SISI KANAN (lg:col-span-4): SIDEBAR WIDGETS -->
            <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">
                
                <!-- WIDGET 1: Artikel Terkait Lainnya -->
                <div class="bg-white dark:bg-[#07170a] p-5 rounded-3xl border border-slate-200 dark:border-[#1a3d1e] shadow-sm space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 dark:border-[#143319] pb-3">
                        <h4 class="font-black text-xs text-slate-900 dark:text-white uppercase tracking-wider flex items-center gap-1.5">
                            <span>📖</span> Artikel Pilihan Lainnya
                        </h4>
                        <a href="{{ route('school.artikel') }}" class="text-[10px] font-black text-emerald-700 dark:text-[#c6f634] hover:underline">Semua →</a>
                    </div>

                    <div class="space-y-3">
                        @foreach($recentArticles ?? [] as $ra)
                        <a href="{{ route('school.artikel.show', $ra['slug'] ?? \Illuminate\Support\Str::slug($ra['title'])) }}" class="flex items-center gap-3 group p-2 rounded-2xl hover:bg-slate-50 dark:hover:bg-[#0a1f0e] border border-transparent hover:border-slate-200 dark:hover:border-[#1a3d1e] transition-all">
                            <div class="w-20 h-16 rounded-xl overflow-hidden bg-slate-900 shrink-0 border border-slate-200 dark:border-[#1a3d1e]">
                                <img src="{{ $ra['image'] }}" alt="{{ $ra['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" onerror="this.onerror=null; this.src='/images/logo-robbani-official.png'; this.className='w-full h-full object-contain p-2 bg-white';">
                            </div>
                            <div class="space-y-1 min-w-0 flex-1">
                                <span class="text-[9px] font-black text-emerald-700 dark:text-[#c6f634] uppercase block">{{ $ra['category'] ?? 'Edukasi' }}</span>
                                <h5 class="text-xs font-bold text-slate-900 dark:text-white group-hover:text-emerald-600 dark:group-hover:text-[#c6f634] line-clamp-2 leading-snug transition-colors">{{ $ra['title'] }}</h5>
                                <span class="text-[9px] text-slate-400 font-bold block">🗓️ {{ $ra['date'] }}</span>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>

                <!-- WIDGET 2: Akses Unit Sekolah -->
                <div class="bg-white dark:bg-[#07170a] p-5 rounded-3xl border border-slate-200 dark:border-[#1a3d1e] shadow-sm space-y-3">
                    <h4 class="font-black text-xs text-slate-900 dark:text-white uppercase tracking-wider flex items-center gap-2 border-b border-slate-100 dark:border-[#143319] pb-3">
                        <span>🏷️</span> Profil Unit Sekolah
                    </h4>
                    <div class="grid grid-cols-2 gap-2 pt-1">
                        <a href="{{ route('school.unit', 'tkit') }}" class="p-2.5 rounded-2xl bg-emerald-50 dark:bg-[#0a1f0e] border border-emerald-200/80 dark:border-[#1a3d1e] text-emerald-800 dark:text-emerald-300 font-extrabold text-xs hover:bg-emerald-700 hover:text-white transition-all flex items-center justify-between">
                            <span>🧸 KB/TKIT</span>
                            <span class="text-[10px]">➔</span>
                        </a>
                        <a href="{{ route('school.unit', 'sdit') }}" class="p-2.5 rounded-2xl bg-orange-50 dark:bg-[#0a1f0e] border border-orange-200/80 dark:border-[#1a3d1e] text-orange-800 dark:text-orange-300 font-extrabold text-xs hover:bg-orange-600 hover:text-white transition-all flex items-center justify-between">
                            <span>🏫 SDIT</span>
                            <span class="text-[10px]">➔</span>
                        </a>
                        <a href="{{ route('school.unit', 'smpit') }}" class="p-2.5 rounded-2xl bg-blue-50 dark:bg-[#0a1f0e] border border-blue-200/80 dark:border-[#1a3d1e] text-blue-800 dark:text-blue-300 font-extrabold text-xs hover:bg-blue-600 hover:text-white transition-all flex items-center justify-between">
                            <span>📚 SMPIT</span>
                            <span class="text-[10px]">➔</span>
                        </a>
                        <a href="{{ route('school.unit', 'smait') }}" class="p-2.5 rounded-2xl bg-purple-50 dark:bg-[#0a1f0e] border border-purple-200/80 dark:border-[#1a3d1e] text-purple-800 dark:text-purple-300 font-extrabold text-xs hover:bg-purple-600 hover:text-white transition-all flex items-center justify-between">
                            <span>🎓 SMAIT</span>
                            <span class="text-[10px]">➔</span>
                        </a>
                    </div>
                </div>

                <!-- WIDGET 3: Banner Callout SPMB Online 2026/2027 -->
                <div class="p-6 rounded-3xl bg-gradient-to-br from-emerald-800 via-teal-900 to-slate-950 text-white space-y-4 shadow-lg border border-emerald-700/50">
                    <div class="space-y-1.5">
                        <span class="px-2.5 py-0.5 rounded-full bg-amber-400 text-slate-950 text-[9px] font-black uppercase shadow-xs">SPMB 2026/2027</span>
                        <h4 class="text-lg font-black font-headline tracking-tight">Pendaftaran Siswa Baru Telah Dibuka</h4>
                        <p class="text-xs text-slate-200 font-medium leading-relaxed">
                            Penerimaan siswa baru KB/TKIT, SDIT, SMPIT, dan SMAIT Robbani Ogan Ilir tahun ajaran 2026/2027.
                        </p>
                    </div>
                    <a href="{{ route('school.spmb') }}" class="w-full py-3 rounded-2xl bg-gradient-to-r from-amber-400 to-orange-500 hover:from-amber-300 hover:to-orange-400 text-slate-950 font-black text-xs text-center shadow-md block transition-all hover:scale-[1.02]">
                        Daftar SPMB Online ➔
                    </a>
                </div>

            </aside>

        </div>

    </main>

    <!-- Auto-Constraint Small Inline Icons Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const proseImages = document.querySelectorAll('.prose-content img');
            proseImages.forEach(function(img) {
                if ((img.naturalWidth > 0 && img.naturalWidth <= 128) || (img.naturalHeight > 0 && img.naturalHeight <= 128)) {
                    img.classList.add('inline-icon-img');
                }
                img.addEventListener('load', function() {
                    if (img.naturalWidth <= 128 || img.naturalHeight <= 128) {
                        img.classList.add('inline-icon-img');
                    }
                });
            });
        });
    </script>

    @include('school.partials.footer')


    <!-- Universal Smooth Scroll Reveal IntersectionObserver -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const observerOptions = {
                root: null,
                rootMargin: '0px 0px -40px 0px',
                threshold: 0.05
            };

            const revealObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        entry.target.classList.add('revealed');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            const selectors = '.scroll-reveal, .reveal-fade-up, .reveal-scale-up, .reveal-slide-left, .reveal-slide-right';
            document.querySelectorAll(selectors).forEach(el => revealObserver.observe(el));
        });
    </script>
    @include('components.chat-ai-widget')
</body>
</html>
