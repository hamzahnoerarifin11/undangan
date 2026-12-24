<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\JavaneseDate;
use App\Support\SecurityHelper;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'event_date',
        'start_time',
        'end_time',
        'is_until_finish',
        'venue_name',
        'address',
        'maps_url',
        'latitude',
        'longitude',
        'description',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'is_until_finish' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function scopeActiveOrdered(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('event_date')
            ->orderBy('start_time');
    }

    public function startDateTime(string $timezone = 'Asia/Jakarta'): Carbon
    {
        $dateStr = $this->event_date->format('Y-m-d');
        $timeStr = substr((string) $this->start_time, 0, 8);

        return Carbon::parse("{$dateStr} {$timeStr}", $timezone);
    }

    public function endDateTime(string $timezone = 'Asia/Jakarta'): Carbon
    {
        $dateStr = $this->event_date->format('Y-m-d');
        if ($this->end_time && !$this->is_until_finish) {
            $timeStr = substr((string) $this->end_time, 0, 8);
            $end = Carbon::parse("{$dateStr} {$timeStr}", $timezone);
            $start = $this->startDateTime($timezone);
            if ($end->lte($start)) {
                $end->addDay();
            }
            return $end;
        }

        return $this->startDateTime($timezone)->addHours(2);
    }

    public function formattedTimeRange(string $timezone = 'Asia/Jakarta'): string
    {
        $tzLabel = JavaneseDate::timezoneLabel($timezone);
        $start = substr((string) $this->start_time, 0, 5);
        $end = $this->is_until_finish || !$this->end_time
            ? 'Selesai'
            : substr((string) $this->end_time, 0, 5);

        return $end === 'Selesai'
            ? "{$start} {$tzLabel} – Selesai"
            : "{$start} – {$end} {$tzLabel}";
    }

    public function getSafeMapsUrlAttribute(): ?string
    {
        $safe = SecurityHelper::safeHttpUrl($this->maps_url);
        if ($safe) {
            return $safe;
        }

        if ($this->latitude !== null && $this->longitude !== null) {
            return "https://www.google.com/maps?q={$this->latitude},{$this->longitude}";
        }

        return null;
    }

    public function googleCalendarUrl(string $coupleNames, string $timezone = 'Asia/Jakarta'): string
    {
        $start = $this->startDateTime($timezone)->utc()->format('Ymd\THis\Z');
        $end = $this->endDateTime($timezone)->utc()->format('Ymd\THis\Z');
        $params = [
            'action' => 'TEMPLATE',
            'text' => "{$this->title} – {$coupleNames}",
            'dates' => "{$start}/{$end}",
            'details' => trim(($this->description ? $this->description . "\n\n" : '') . "Pernikahan {$coupleNames}"),
            'location' => "{$this->venue_name}, {$this->address}",
        ];

        return 'https://calendar.google.com/calendar/render?' . http_build_query($params);
    }
}
