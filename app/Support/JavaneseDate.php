<?php

declare(strict_types=1);

namespace App\Support;

use Carbon\Carbon;
use Carbon\CarbonInterface;

final class JavaneseDate
{
    /** @var array<int, string> */
    private const DAYS = [
        0 => 'Minggu',
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
    ];

    /** @var array<int, string> */
    private const MONTHS = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    /**
     * Pasaran cycle starting from 1970-01-01 (Kamis Wage -> index 3).
     * Verified: 2024-01-01 is Senin Pahing ((19723 + 3) % 5 = 1 -> Pahing).
     *
     * @var array<int, string>
     */
    private const PASARAN = [
        0 => 'Legi',
        1 => 'Pahing',
        2 => 'Pon',
        3 => 'Wage',
        4 => 'Kliwon',
    ];

    /** @var array<string, string> */
    private const TZ_LABELS = [
        'Asia/Jakarta' => 'WIB',
        'Asia/Makassar' => 'WITA',
        'Asia/Jayapura' => 'WIT',
    ];

    public static function timezoneLabel(string $timezone): string
    {
        return self::TZ_LABELS[$timezone] ?? 'WIB';
    }

    public static function dayName(CarbonInterface $date): string
    {
        return self::DAYS[$date->dayOfWeek] ?? '';
    }

    public static function monthName(int $month): string
    {
        return self::MONTHS[$month] ?? '';
    }

    public static function pasaran(CarbonInterface $date): string
    {
        $epoch = Carbon::createFromDate(1970, 1, 1, 'UTC')->startOfDay();
        $target = Carbon::createFromDate($date->year, $date->month, $date->day, 'UTC')->startOfDay();
        $days = (int) $epoch->diffInDays($target, false);
        $index = (($days + 3) % 5 + 5) % 5;

        return self::PASARAN[$index];
    }

    public static function formatFull(CarbonInterface $date, bool $withPasaran = true): string
    {
        $day = self::dayName($date);
        if ($withPasaran) {
            $day .= ' ' . self::pasaran($date);
        }

        return sprintf('%s, %d %s %d', $day, $date->day, self::monthName($date->month), $date->year);
    }

    public static function formatShort(CarbonInterface $date): string
    {
        return sprintf('%02d . %02d . %04d', $date->day, $date->month, $date->year);
    }

    public static function formatDateIndo(CarbonInterface $date): string
    {
        return sprintf('%d %s %d', $date->day, self::monthName($date->month), $date->year);
    }

    public static function relativeTime(CarbonInterface $date): string
    {
        $now = Carbon::now();
        $diffSeconds = (int) max(0, $date->diffInSeconds($now, false));

        if ($diffSeconds < 60) {
            return 'Baru saja';
        }
        if ($diffSeconds < 3600) {
            $minutes = (int) floor($diffSeconds / 60);
            return "{$minutes} menit lalu";
        }
        if ($diffSeconds < 86400) {
            $hours = (int) floor($diffSeconds / 3600);
            return "{$hours} jam lalu";
        }
        if ($diffSeconds < 604800) {
            $days = (int) floor($diffSeconds / 86400);
            return "{$days} hari lalu";
        }
        if ($diffSeconds < 2592000) {
            $weeks = (int) floor($diffSeconds / 604800);
            return "{$weeks} minggu lalu";
        }

        return self::formatDateIndo($date);
    }
}
