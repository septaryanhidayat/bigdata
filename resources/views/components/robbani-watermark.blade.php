@props([
    'mode' => 'portal-bar',     // 'portal-bar' | 'hero-overlay' | 'media-scrim' | 'card-header'
    'variant' => 'adaptive',    // 'adaptive' (color on light, white on dark) | 'color' | 'white'
    'scrim' => false,           // true adds a subtle top gradient scrim on uneven photography backgrounds
    'size' => 'md',             // 'sm' | 'md' | 'lg'
    'alpineDark' => null,       // optional Alpine expression (e.g. 'darkMode') for pages without html.dark sync
    'class' => '',
])

@php
    $colorSrc = asset('images/watermark/robbani-logo-strip-color.png');
    $whiteSrc = asset('images/watermark/robbani-logo-strip-white.png');
    $altText  = 'JSIT Indonesia, International English Program Mentari Group, Robbani Excellent Program, Digital School, SIT Robbani, Wafa';

    $imgSizeClass = match ($mode) {
        'media-scrim' => match ($size) {
            'sm' => 'w-[88%] max-w-[230px] h-auto',
            'lg' => 'w-[88%] max-w-[460px] sm:max-w-[540px] h-auto',
            default => 'w-[86%] max-w-[290px] sm:max-w-[330px] h-auto',
        },
        'card-header' => match ($size) {
            'sm' => 'w-full max-w-[280px] sm:max-w-[360px] h-auto',
            'lg' => 'w-full max-w-[340px] sm:max-w-[520px] h-auto',
            default => 'w-full max-w-[310px] sm:max-w-[430px] h-auto',
        },
        'hero-overlay' => match ($size) {
            'sm' => 'w-full max-w-[310px] sm:max-w-[440px] md:max-w-[500px] h-auto',
            'lg' => 'w-full max-w-[340px] sm:max-w-[520px] md:max-w-[620px] h-auto',
            default => 'w-full max-w-[330px] sm:max-w-[480px] md:max-w-[560px] h-auto',
        },
        default => match ($size) {
            'sm' => 'w-full max-w-[300px] sm:max-w-[430px] md:max-w-[490px] h-auto',
            'lg' => 'w-full max-w-[340px] sm:max-w-[520px] md:max-w-[620px] h-auto',
            default => 'w-full max-w-[330px] sm:max-w-[480px] md:max-w-[560px] h-auto',
        },
    };
@endphp

@if($mode === 'media-scrim')
    {{-- Top Gradient Scrim + White Transparent Watermark for Event Photos, Lightboxes & Video Thumbnails --}}
    <div class="absolute inset-x-0 top-0 z-10 pointer-events-none select-none bg-gradient-to-b from-slate-950/80 via-slate-950/40 to-transparent pt-2 pb-4 px-3 flex items-center justify-center {{ $class }}">
        <img src="{{ $whiteSrc }}"
             alt="{{ $altText }}"
             width="1802"
             height="172"
             loading="lazy"
             decoding="async"
             class="{{ $imgSizeClass }} object-contain mx-auto block drop-shadow-sm">
    </div>
@elseif($mode === 'hero-overlay')
    {{-- Top Symmetrical Watermark Bar inside Dark Gradient / Full-Photo Hero Banners --}}
    <div class="w-full select-none relative z-20 {{ $scrim ? 'bg-gradient-to-b from-slate-950/75 via-slate-950/30 to-transparent pt-3.5 pb-3' : 'pt-1 pb-3.5 mb-2 border-b border-white/10' }} px-4 {{ $class }}">
        <div class="max-w-7xl mx-auto flex items-center justify-center">
            <img src="{{ $whiteSrc }}"
                 alt="{{ $altText }}"
                 width="1802"
                 height="172"
                 decoding="async"
                 class="{{ $imgSizeClass }} object-contain mx-auto block opacity-95 drop-shadow-sm">
        </div>
    </div>
@elseif($mode === 'card-header')
    {{-- Top Symmetrical Watermark Strip inside Light Flyers, Announcement Boards & Brochures --}}
    <div class="w-full select-none {{ $variant === 'white' ? 'bg-slate-900/90 border-b border-white/10' : 'bg-white dark:bg-slate-900/90 border-b border-slate-200/80 dark:border-slate-800' }} py-2.5 px-4 flex items-center justify-center {{ $class }}">
        @if($variant === 'white')
            <img src="{{ $whiteSrc }}" alt="{{ $altText }}" width="1802" height="172" decoding="async" class="{{ $imgSizeClass }} object-contain mx-auto block">
        @elseif($variant === 'color')
            <img src="{{ $colorSrc }}" alt="{{ $altText }}" width="1802" height="172" decoding="async" class="{{ $imgSizeClass }} object-contain mx-auto block">
        @elseif($alpineDark)
            <img x-show="!({{ $alpineDark }})" src="{{ $colorSrc }}" alt="{{ $altText }}" width="1802" height="172" decoding="async" class="{{ $imgSizeClass }} object-contain mx-auto block">
            <img x-show="{{ $alpineDark }}" x-cloak src="{{ $whiteSrc }}" alt="{{ $altText }}" width="1802" height="172" decoding="async" class="{{ $imgSizeClass }} object-contain mx-auto block">
        @else
            <img src="{{ $colorSrc }}" alt="{{ $altText }}" width="1802" height="172" decoding="async" class="{{ $imgSizeClass }} object-contain mx-auto block dark:hidden">
            <img src="{{ $whiteSrc }}" alt="{{ $altText }}" width="1802" height="172" decoding="async" class="{{ $imgSizeClass }} object-contain mx-auto hidden dark:block">
        @endif
    </div>
@else
    {{-- mode === 'portal-bar': Symmetrical Top Header Bar for Light / Adaptive / Dark Portal Pages --}}
    <div class="w-full select-none {{ $variant === 'white' ? 'bg-slate-950/90 border-b border-white/10' : ($variant === 'color' ? 'bg-white border-b border-slate-200/80' : 'bg-white/95 dark:bg-[#07111e]/95 border-b border-slate-200/80 dark:border-slate-800/90') }} py-2.5 sm:py-3 px-4 {{ $class }}">
        <div class="max-w-7xl mx-auto flex items-center justify-center">
            @if($variant === 'white')
                <img src="{{ $whiteSrc }}" alt="{{ $altText }}" width="1802" height="172" decoding="async" class="{{ $imgSizeClass }} object-contain mx-auto block">
            @elseif($variant === 'color')
                <img src="{{ $colorSrc }}" alt="{{ $altText }}" width="1802" height="172" decoding="async" class="{{ $imgSizeClass }} object-contain mx-auto block">
            @elseif($alpineDark)
                <img x-show="!({{ $alpineDark }})" src="{{ $colorSrc }}" alt="{{ $altText }}" width="1802" height="172" decoding="async" class="{{ $imgSizeClass }} object-contain mx-auto block">
                <img x-show="{{ $alpineDark }}" x-cloak src="{{ $whiteSrc }}" alt="{{ $altText }}" width="1802" height="172" decoding="async" class="{{ $imgSizeClass }} object-contain mx-auto block">
            @else
                <img src="{{ $colorSrc }}" alt="{{ $altText }}" width="1802" height="172" decoding="async" class="{{ $imgSizeClass }} object-contain mx-auto block dark:hidden">
                <img src="{{ $whiteSrc }}" alt="{{ $altText }}" width="1802" height="172" decoding="async" class="{{ $imgSizeClass }} object-contain mx-auto hidden dark:block">
            @endif
        </div>
    </div>
@endif
