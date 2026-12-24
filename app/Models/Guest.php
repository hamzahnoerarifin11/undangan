<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\JavaneseDate;
use App\Support\SecurityHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Guest extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'category',
        'phone',
        'max_pax',
        'invitation_sent_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'max_pax' => 'integer',
            'invitation_sent_at' => 'datetime',
        ];
    }

    public function rsvps(): HasMany
    {
        return $this->hasMany(Rsvp::class);
    }

    public function invitationUrl(): string
    {
        return url('/?to=' . rawurlencode($this->name));
    }

    public function whatsappUrl(WeddingSetting $setting): ?string
    {
        $number = SecurityHelper::whatsappNumber($this->phone);
        if (!$number) {
            return null;
        }

        $dateStr = $setting->primary_event_datetime
            ? JavaneseDate::formatFull(
                $setting->primary_event_datetime->copy()->setTimezone($setting->timezone ?: 'Asia/Jakarta'),
                $setting->show_javanese_pasaran
            )
            : '';

        $template = trim((string) $setting->wa_template);
        if ($template === '') {
            $template = "Sugeng rawuh Bapak/Ibu/Saudara/i {name},\n\n"
                . "Dengan penuh rasa syukur dan kebahagiaan, kami bermaksud mengundang Anda untuk hadir serta memberikan doa restu pada acara pernikahan kami, {couple}, yang insyaAllah dilaksanakan pada {date}.\n\n"
                . "Tautan undangan digital:\n{url}\n\n"
                . "Merupakan suatu kehormatan bagi kami apabila Anda berkenan hadir. Matur nuwun.\n\n"
                . "Salam hangat,\n{couple}";
        }

        $message = str_replace(
            ['{name}', '{couple}', '{date}', '{url}'],
            [$this->name, $setting->couple_names, $dateStr, $this->invitationUrl()],
            $template
        );

        return "https://wa.me/{$number}?text=" . rawurlencode($message);
    }
}
