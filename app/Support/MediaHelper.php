<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

final class MediaHelper
{
    public static function disk(): string
    {
        $configured = (string) config('filesystems.media_disk', 'public');
        return array_key_exists($configured, (array) config('filesystems.disks', []))
            ? $configured
            : 'public';
    }

    public static function url(?string $path, ?string $fallback = null): ?string
    {
        $candidate = trim((string) $path);
        if ($candidate === '') {
            return $fallback ? self::url($fallback) : null;
        }

        if (Str::startsWith($candidate, ['https://', 'http://'])) {
            return $candidate;
        }

        // Bundled public assets (images/... or audio/...)
        if (Str::startsWith($candidate, ['images/', 'audio/'])) {
            return asset($candidate);
        }

        // Uploaded files on configured media disk (public or S3-compatible)
        $clean = ltrim(Str::after($candidate, 'storage/'), '/');
        if (Str::startsWith($candidate, 'storage/')) {
            return Storage::disk(self::disk())->url($clean);
        }

        return Storage::disk(self::disk())->url(ltrim($candidate, '/'));
    }

    public static function storeUpload(UploadedFile $file, string $folder): string
    {
        $disk = self::disk();
        $safeFolder = 'uploads/' . trim($folder, '/');
        $extension = strtolower($file->getClientOriginalExtension() ?: ($file->guessExtension() ?? 'bin'));
        $filename = Str::uuid()->toString() . '.' . preg_replace('/[^a-z0-9]/', '', $extension);

        $stored = $file->storeAs($safeFolder, $filename, [
            'disk' => $disk,
            'visibility' => 'public',
        ]);

        if ($stored === false) {
            throw new \RuntimeException('Gagal menyimpan berkas yang diunggah.');
        }

        return $stored;
    }

    public static function deleteIfUploaded(?string $path): void
    {
        if (!$path) {
            return;
        }

        $clean = ltrim(trim($path), '/');
        if (!Str::startsWith($clean, 'uploads/')) {
            // Never delete bundled default assets or external URLs
            return;
        }

        $disk = Storage::disk(self::disk());
        if ($disk->exists($clean)) {
            $disk->delete($clean);
        }
    }
}
