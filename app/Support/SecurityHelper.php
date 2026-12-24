<?php

declare(strict_types=1);

namespace App\Support;

final class SecurityHelper
{
    /**
     * Sanitize guest name from query string ?to= while keeping natural Indonesian characters.
     */
    public static function sanitizeGuestName(?string $raw): string
    {
        if ($raw === null) {
            return '';
        }

        // Remove HTML tags and control characters, collapse spaces
        $clean = strip_tags($raw);
        $clean = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $clean) ?? '';
        $clean = preg_replace('/\s+/u', ' ', trim($clean)) ?? '';

        return mb_substr($clean, 0, 100);
    }

    /**
     * Neutralize spreadsheet formula injection in CSV exports (Excel / LibreOffice / Google Sheets).
     */
    public static function csvCell(mixed $value): string
    {
        $str = (string) ($value ?? '');
        $str = str_replace(["\r\n", "\r"], "\n", $str);

        if ($str !== '' && preg_match('/^[=+\-@\t]/', $str) === 1) {
            return "'" . $str;
        }

        return $str;
    }

    /**
     * Validate and convert a YouTube URL into a safe privacy-enhanced embed URL.
     */
    public static function youtubeEmbedUrl(?string $url): ?string
    {
        $raw = trim((string) $url);
        if ($raw === '') {
            return null;
        }

        $parts = parse_url($raw);
        if (!is_array($parts) || !isset($parts['host'])) {
            return null;
        }

        $scheme = strtolower($parts['scheme'] ?? '');
        if (!in_array($scheme, ['http', 'https'], true)) {
            return null;
        }

        $host = strtolower($parts['host']);
        $host = preg_replace('/^www\./', '', $host) ?? $host;
        $path = $parts['path'] ?? '';
        $videoId = null;

        if ($host === 'youtu.be') {
            $videoId = trim($path, '/');
        } elseif (in_array($host, ['youtube.com', 'm.youtube.com', 'youtube-nocookie.com'], true)) {
            if (str_starts_with($path, '/embed/')) {
                $videoId = substr($path, 7);
            } elseif (str_starts_with($path, '/shorts/')) {
                $videoId = substr($path, 8);
            } elseif (isset($parts['query'])) {
                parse_str($parts['query'], $query);
                if (isset($query['v']) && is_string($query['v'])) {
                    $videoId = $query['v'];
                }
            }
        }

        if (!$videoId) {
            return null;
        }

        $videoId = explode('/', $videoId)[0];
        if (preg_match('/^[A-Za-z0-9_-]{11}$/', $videoId) !== 1) {
            return null;
        }

        return "https://www.youtube-nocookie.com/embed/{$videoId}?rel=0&modestbranding=1";
    }

    /**
     * Ensure external link uses http or https only.
     */
    public static function safeHttpUrl(?string $url): ?string
    {
        $raw = trim((string) $url);
        if ($raw === '') {
            return null;
        }

        if (!filter_var($raw, FILTER_VALIDATE_URL)) {
            return null;
        }

        $scheme = strtolower((string) parse_url($raw, PHP_URL_SCHEME));
        return in_array($scheme, ['http', 'https'], true) ? $raw : null;
    }

    /**
     * Normalize Indonesian phone number for wa.me link (digits only, leading 0 -> 62).
     */
    public static function whatsappNumber(?string $phone): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone) ?? '';
        if ($digits === '' || strlen($digits) < 8) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62' . $digits;
        }

        return $digits;
    }
}
