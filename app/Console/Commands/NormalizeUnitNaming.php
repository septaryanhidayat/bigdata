<?php

namespace App\Console\Commands;

use App\Models\School;
use App\Models\SiteSetting;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class NormalizeUnitNaming extends Command
{
    protected $signature = 'robbani:normalize-naming';
    protected $description = 'Normalize Rabbani -> Robbani, SD IT, SMP IT, SMA IT Plus Robbani, and strip em-dashes/decorative emojis in DB display fields';

    public function handle(): int
    {
        // 1. Normalize School table names (keep school code TKIT, SDIT, SMPIT, SMAIT intact)
        $schoolNameMap = [
            'TKIT'  => 'KB/TKIT Robbani',
            'SDIT'  => 'SD IT Robbani',
            'SMPIT' => 'SMP IT Robbani',
            'SMAIT' => 'SMA IT Plus Robbani',
        ];

        $updatedSchools = 0;
        foreach ($schoolNameMap as $code => $targetName) {
            $schools = School::whereRaw('UPPER(code) = ?', [$code])->get();
            foreach ($schools as $school) {
                $newName = $this->cleanText((string) $school->name);
                if (in_array($code, ['SDIT', 'SMPIT', 'SMAIT'], true)) {
                    $newName = $targetName;
                }
                if ($school->name !== $newName) {
                    $school->name = $newName;
                    $school->save();
                    $updatedSchools++;
                }
            }
        }

        // 2. Normalize SiteSetting values safely (recursive JSON-aware, skipping URLs/paths/codes/slugs/emails)
        $updatedSettings = 0;
        $settings = SiteSetting::all();
        foreach ($settings as $setting) {
            $raw = (string) $setting->value;
            if ($raw === '') {
                continue;
            }

            $key = (string) $setting->key;
            if ($this->isProtectedKey($key)) {
                continue;
            }

            $decoded = json_decode($raw, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $cleanedArray = $this->cleanRecursive($decoded);
                $encoded = json_encode($cleanedArray, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                if (is_string($encoded) && $encoded !== $raw) {
                    $setting->value = $encoded;
                    $setting->save();
                    $updatedSettings++;
                }
            } else {
                if ($this->looksLikePathOrUrl($raw)) {
                    continue;
                }
                $cleaned = $this->cleanText($raw);
                if ($cleaned !== $raw) {
                    $setting->value = $cleaned;
                    $setting->save();
                    $updatedSettings++;
                }
            }
        }

        Cache::flush();
        $this->info("Normalized {$updatedSchools} school row(s) and {$updatedSettings} site_settings row(s).");

        return self::SUCCESS;
    }

    private function cleanRecursive(array $data): array
    {
        foreach ($data as $k => $v) {
            if (is_array($v)) {
                $data[$k] = $this->cleanRecursive($v);
            } elseif (is_string($v)) {
                $keyName = is_string($k) ? strtolower($k) : '';
                if ($keyName === 'icon' || str_ends_with($keyName, '_icon')) {
                    $data[$k] = $this->normalizeIconValue($v);
                    continue;
                }
                if ($this->isProtectedKey($keyName) || $this->looksLikePathOrUrl($v)) {
                    continue;
                }
                // Preserve internal unit codes ONLY on unit/code fields (not display labels or categories)
                if (in_array($keyName, ['unit', 'code', 'unit_code', 'school_code', 'key'], true)
                    && in_array($v, ['TKIT', 'SDIT', 'SMPIT', 'SMAIT', 'tkit', 'sdit', 'smpit', 'smait'], true)) {
                    continue;
                }
                $data[$k] = $this->cleanText($v);
            }
        }
        return $data;
    }

    private function isProtectedKey(string $key): bool
    {
        $key = strtolower($key);
        foreach ([
            'slug', 'url', 'href', 'link', 'path', 'image', 'photo', 'avatar', 'logo', 'favicon',
            'cover', 'file', 'filename', 'pdf', 'thumb', 'thumbnail', 'video_id', 'youtube',
            'email', 'code', 'unit_code', 'school_code', 'icon', 'color', 'theme', 'embed', 'map',
        ] as $token) {
            if ($key === $token || str_ends_with($key, '_' . $token) || str_starts_with($key, $token . '_')) {
                return true;
            }
        }
        return false;
    }

    private function looksLikePathOrUrl(string $val): bool
    {
        $t = trim($val);
        if ($t === '') {
            return false;
        }
        if (preg_match('#^(https?://|mailto:|tel:|/images/|/uploads/|/storage/|/downloads/|/unit/|/berita/|/artikel/)#i', $t)) {
            return true;
        }
        if (preg_match('/\.(webp|png|jpe?g|gif|svg|pdf|xml|mp4|mp3|ico)$/i', $t)) {
            return true;
        }
        if (filter_var($t, FILTER_VALIDATE_EMAIL)) {
            return true;
        }
        return false;
    }

    private function cleanText(string $text): string
    {
        // 1. Spelling Rabbani -> Robbani (case-preserving)
        $text = str_replace(['RABBANI', 'Rabbani', 'rabbani'], ['ROBBANI', 'Robbani', 'robbani'], $text);

        // 2. Replace em-dashes with clean hyphen
        $text = str_replace([' — ', '—', '&mdash;', '&#8212;'], [' - ', ' - ', '-', '-'], $text);

        // 3. Strip decorative cartoon emojis while keeping normal text/punctuation
        $text = preg_replace('/[\x{1F300}-\x{1F9FF}\x{1FA70}-\x{1FAFF}\x{2728}\x{26A0}\x{2705}\x{274C}\x{2B50}\x{26A1}\x{FE0F}]/u', '', $text) ?? $text;

        // 4. Unit display naming normalization (avoid touching URLs/emails/filenames inside HTML attributes)
        if (!str_contains($text, '<a ') && !str_contains($text, '<img ') && !str_contains($text, 'src=')) {
            $text = $this->normalizeUnitTokens($text);
        } else {
            // HTML content: normalize only text nodes outside tags
            $parts = preg_split('/(<[^>]+>)/', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
            if (is_array($parts)) {
                foreach ($parts as $idx => $part) {
                    if ($idx % 2 === 0 && $part !== '') {
                        $parts[$idx] = $this->normalizeUnitTokens($part);
                    }
                }
                $text = implode('', $parts);
            }
        }

        // Collapse accidental double spaces (preserve newlines)
        $text = preg_replace('/[ \t]{2,}/', ' ', $text) ?? $text;

        return trim($text);
    }

    private function normalizeIconValue(string $v): string
    {
        $t = trim($v);
        if ($t === '' || str_contains($t, 'fa-')) {
            return $t ?: 'fa-solid fa-star';
        }
        $map = [
            '📖' => 'fa-solid fa-book-quran',
            '📚' => 'fa-solid fa-book',
            '💻' => 'fa-solid fa-laptop-code',
            '🎓' => 'fa-solid fa-graduation-cap',
            '🏹' => 'fa-solid fa-bullseye',
            '🏊' => 'fa-solid fa-person-swimming',
            '🕌' => 'fa-solid fa-mosque',
            '🏛' => 'fa-solid fa-landmark',
            '🏢' => 'fa-solid fa-building',
            '🧪' => 'fa-solid fa-flask',
            '🎙' => 'fa-solid fa-microphone',
            '🎨' => 'fa-solid fa-palette',
            '🤲' => 'fa-solid fa-hands-praying',
            '🏀' => 'fa-solid fa-basketball',
            '🏸' => 'fa-solid fa-table-tennis-paddle-ball',
            '🏕' => 'fa-solid fa-campground',
            '🍱' => 'fa-solid fa-utensils',
            '🌍' => 'fa-solid fa-globe',
            '📱' => 'fa-solid fa-tablet-screen-button',
            '📹' => 'fa-solid fa-video',
            '🧩' => 'fa-solid fa-puzzle-piece',
            '🎒' => 'fa-solid fa-school',
            '🌿' => 'fa-solid fa-seedling',
            '💧' => 'fa-solid fa-droplet',
            '🧼' => 'fa-solid fa-hand-sparkles',
            '🚾' => 'fa-solid fa-restroom',
            '🗣' => 'fa-solid fa-comments',
            '🌟' => 'fa-solid fa-star',
            '⭐' => 'fa-solid fa-star',
        ];
        foreach ($map as $em => $fa) {
            if (mb_strpos($t, $em) !== false) {
                return $fa;
            }
        }
        // If plain ascii identifier (like Material symbol name), keep it; if emoji, return clean FA icon
        if (preg_match('/^[a-z0-9_\-\s]+$/i', $t)) {
            return $t;
        }
        return 'fa-solid fa-star';
    }

    private function normalizeUnitTokens(string $s): string
    {
        // SMAIT / SMA IT Robbani -> SMA IT Plus Robbani
        $s = preg_replace('/\bSMA\s*IT\s+ROBBANI\b/', 'SMA IT PLUS ROBBANI', $s) ?? $s;
        $s = preg_replace('/\bSMA\s*IT\s+Robbani\b/', 'SMA IT Plus Robbani', $s) ?? $s;
        $s = preg_replace('/\bSMAIT\b(?!\s*Plus)/', 'SMA IT Plus', $s) ?? $s;
        $s = preg_replace('/\bSMA\s+IT\s+Plus\s+Plus\b/i', 'SMA IT Plus', $s) ?? $s;

        // SDIT -> SD IT, SMPIT -> SMP IT (uppercase word boundary only, so sdit/smpit lowercase slugs/emails stay untouched)
        $s = preg_replace('/\bSDIT\b/', 'SD IT', $s) ?? $s;
        $s = preg_replace('/\bSMPIT\b/', 'SMP IT', $s) ?? $s;

        return $s;
    }
}
