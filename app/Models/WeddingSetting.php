<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\JavaneseDate;
use App\Support\MediaHelper;
use App\Support\SecurityHelper;
use Illuminate\Database\Eloquent\Model;

class WeddingSetting extends Model
{
    protected $fillable = [
        'site_title',
        'monogram_initials',
        'couple_display_order',
        'cover_subtitle',
        'bride_nickname',
        'bride_full_name',
        'bride_title',
        'bride_child_order',
        'bride_father',
        'bride_mother',
        'bride_instagram',
        'bride_bio',
        'bride_photo_path',
        'groom_nickname',
        'groom_full_name',
        'groom_title',
        'groom_child_order',
        'groom_father',
        'groom_mother',
        'groom_instagram',
        'groom_bio',
        'groom_photo_path',
        'hero_photo_path',
        'og_image_path',
        'meta_description',
        'primary_event_datetime',
        'timezone',
        'show_javanese_pasaran',
        'opening_greeting',
        'opening_subgreeting',
        'opening_message',
        'quote_text',
        'quote_source',
        'closing_greeting',
        'closing_message',
        'closing_families_note',
        'music_path',
        'music_url',
        'music_title',
        'video_youtube_url',
        'dresscode_title',
        'dresscode_description',
        'dresscode_swatches',
        'guest_notes',
        'parking_info',
        'venue_access_info',
        'rsvp_enabled',
        'rsvp_max_pax',
        'rsvp_deadline_note',
        'show_love_story',
        'show_gallery',
        'show_video',
        'show_dress_code',
        'show_wishes_attendance_badge',
        'wa_template',
    ];

    protected function casts(): array
    {
        return [
            'primary_event_datetime' => 'datetime',
            'show_javanese_pasaran' => 'boolean',
            'dresscode_swatches' => 'array',
            'guest_notes' => 'array',
            'rsvp_enabled' => 'boolean',
            'rsvp_max_pax' => 'integer',
            'show_love_story' => 'boolean',
            'show_gallery' => 'boolean',
            'show_video' => 'boolean',
            'show_dress_code' => 'boolean',
            'show_wishes_attendance_badge' => 'boolean',
        ];
    }

    public static function current(): self
    {
        return static::query()->firstOrFail();
    }

    public function getCoupleNamesAttribute(): string
    {
        if ($this->couple_display_order === 'groom_first') {
            return "{$this->groom_nickname} & {$this->bride_nickname}";
        }

        return "{$this->bride_nickname} & {$this->groom_nickname}";
    }

    public function getTimezoneLabelAttribute(): string
    {
        return JavaneseDate::timezoneLabel($this->timezone ?: 'Asia/Jakarta');
    }

    public function getHeroImageUrlAttribute(): ?string
    {
        return MediaHelper::url($this->hero_photo_path, 'images/hero.jpg');
    }

    public function getBrideImageUrlAttribute(): ?string
    {
        return MediaHelper::url($this->bride_photo_path, 'images/bride.jpg');
    }

    public function getGroomImageUrlAttribute(): ?string
    {
        return MediaHelper::url($this->groom_photo_path, 'images/groom.jpg');
    }

    public function getOgImageUrlAttribute(): ?string
    {
        return MediaHelper::url($this->og_image_path, 'images/og-cover.jpg');
    }

    public function getResolvedMusicUrlAttribute(): ?string
    {
        if ($this->music_path) {
            return MediaHelper::url($this->music_path);
        }

        $safeExternal = SecurityHelper::safeHttpUrl($this->music_url);
        if ($safeExternal) {
            return $safeExternal;
        }

        return asset('audio/gamelan-ambient.wav');
    }

    public function getYoutubeEmbedUrlAttribute(): ?string
    {
        return SecurityHelper::youtubeEmbedUrl($this->video_youtube_url);
    }

    public function getCountdownIsoAttribute(): string
    {
        $tz = $this->timezone ?: 'Asia/Jakarta';
        $dt = $this->primary_event_datetime
            ? $this->primary_event_datetime->copy()->setTimezone($tz)
            : now($tz)->addDays(30);

        return $dt->toIso8601String();
    }
}
