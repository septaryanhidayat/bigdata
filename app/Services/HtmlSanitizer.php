<?php

namespace App\Services;

class HtmlSanitizer
{
    /**
     * Sanitize rich HTML content from CMS editors to prevent stored XSS
     * while preserving formatting, images, video/audio, tables, and trusted embeds.
     */
    public static function cleanRichHtml(?string $html): string
    {
        if ($html === null || $html === '') {
            return '';
        }

        // 1. Remove dangerous executable / metadata tags and their inner contents
        $blockedWithContent = ['script', 'object', 'embed', 'applet', 'style', 'base', 'meta', 'link', 'form'];
        foreach ($blockedWithContent as $tag) {
            $html = preg_replace('#<' . $tag . '\b[^>]*>.*?</' . $tag . '>#is', '', $html) ?? $html;
            $html = preg_replace('#<' . $tag . '\b[^>]*/?>#is', '', $html) ?? $html;
        }

        // 2. Strip all inline event handler attributes (onclick, onerror, onload, onmouseover, etc.)
        $html = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html) ?? $html;

        // 3. Neutralize javascript:, vbscript:, and data:text/html URIs in href/src/action/poster
        $html = preg_replace_callback(
            '/\b(href|src|action|poster|formaction)\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i',
            function (array $m): string {
                $attr = $m[1];
                $rawVal = trim($m[2], "\"'");
                $decoded = html_entity_decode($rawVal, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $normalized = preg_replace('/[\x00-\x20]+/', '', strtolower($decoded)) ?? '';
                if (
                    str_starts_with($normalized, 'javascript:') ||
                    str_starts_with($normalized, 'vbscript:') ||
                    str_starts_with($normalized, 'data:text/html') ||
                    str_starts_with($normalized, 'data:application/')
                ) {
                    return $attr . '="#"';
                }
                return $m[0];
            },
            $html
        ) ?? $html;

        // 4. Restrict <iframe>tags strictly to trusted video/maps/docs embed providers
        $html = preg_replace_callback(
            '#<iframe\b([^>]*)>(.*?)</iframe>#is',
            function (array $m): string {
                $attrs = $m[1];
                if (!preg_match('/\bsrc\s*=\s*(?:"([^"]*)"|\'([^\']*)\')/i', $attrs, $srcMatch)) {
                    return '';
                }
                $src = trim(($srcMatch[1] ?? '') !== '' ? $srcMatch[1] : ($srcMatch[2] ?? ''));
                if (!self::isTrustedIframeSrc($src)) {
                    return '';
                }
                return '<iframe src="' . htmlspecialchars($src, ENT_QUOTES, 'UTF-8') . '" class="w-full aspect-video rounded-2xl" loading="lazy"allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>';
            },
            $html
        ) ?? $html;

        return $html;
    }

    /**
     * Sanitize navigation / button URLs against javascript: or data: schemes.
     */
    public static function cleanUrl(?string $url, string $default = '/'): string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return $default;
        }
        $decoded = html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $normalized = preg_replace('/[\x00-\x20]+/', '', strtolower($decoded)) ?? '';
        if (
            str_starts_with($normalized, 'javascript:') ||
            str_starts_with($normalized, 'vbscript:') ||
            str_starts_with($normalized, 'data:')
        ) {
            return $default;
        }
        return $url;
    }

    /**
     * Validate Google Maps iframe embed URL.
     */
    public static function cleanMapsEmbed(?string $url): string
    {
        $fallback = 'https://maps.google.com/maps?q=SIT+Robbani+Indralaya+Ogan+Ilir&t=&z=15&ie=UTF8&iwloc=&output=embed';
        $url = trim((string) $url);
        if ($url === '') {
            return $fallback;
        }
        if (preg_match('#^https://(www\.)?(google\.com/maps|maps\.google\.com/maps)#i', $url)) {
            return $url;
        }
        return $fallback;
    }

    private static function isTrustedIframeSrc(string $src): bool
    {
        if (!str_starts_with($src, 'https://')) {
            return false;
        }
        $host = strtolower((string) parse_url($src, PHP_URL_HOST));
        $trustedHosts = [
            'www.youtube.com',
            'youtube.com',
            'www.youtube-nocookie.com',
            'youtube-nocookie.com',
            'player.vimeo.com',
            'www.google.com',
            'maps.google.com',
            'drive.google.com',
            'docs.google.com',
        ];
        return in_array($host, $trustedHosts, true);
    }
}
