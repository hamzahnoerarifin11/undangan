<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Rsvp extends Model
{
    public const STATUS_HADIR = 'hadir';
    public const STATUS_TIDAK_HADIR = 'tidak_hadir';
    public const STATUS_RAGU = 'ragu';

    public const STATUS_LABELS = [
        self::STATUS_HADIR => 'Hadir',
        self::STATUS_TIDAK_HADIR => 'Tidak Hadir',
        self::STATUS_RAGU => 'Masih Ragu',
    ];

    protected $fillable = [
        'guest_id',
        'name',
        'phone',
        'attendance_status',
        'guest_count',
        'message',
        'ip_hash',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'guest_count' => 'integer',
            'submitted_at' => 'datetime',
        ];
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    public function wish(): HasOne
    {
        return $this->hasOne(Wish::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->attendance_status] ?? ucfirst((string) $this->attendance_status);
    }
}
