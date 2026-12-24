<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\JavaneseDate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Wish extends Model
{
    protected $fillable = [
        'rsvp_id',
        'name',
        'attendance_status',
        'message',
        'is_approved',
        'ip_hash',
    ];

    protected function casts(): array
    {
        return [
            'is_approved' => 'boolean',
        ];
    }

    public function rsvp(): BelongsTo
    {
        return $this->belongsTo(Rsvp::class);
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('is_approved', true);
    }

    public function getStatusLabelAttribute(): ?string
    {
        if (!$this->attendance_status) {
            return null;
        }

        return Rsvp::STATUS_LABELS[$this->attendance_status] ?? null;
    }

    public function getRelativeTimeAttribute(): string
    {
        return $this->created_at ? JavaneseDate::relativeTime($this->created_at) : 'Baru saja';
    }
}
