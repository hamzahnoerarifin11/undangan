<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\GalleryItem;
use App\Models\LoveStory;
use App\Models\WeddingSetting;
use App\Models\Wish;
use App\Support\SecurityHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class InvitationController extends Controller
{
    public function show(Request $request): View
    {
        $setting = WeddingSetting::current();
        $events = Event::query()->activeOrdered()->get();
        $loveStories = $setting->show_love_story
            ? LoveStory::query()->activeOrdered()->get()
            : collect();
        $galleryItems = $setting->show_gallery
            ? GalleryItem::query()->activeOrdered()->get()
            : collect();
        $wishes = Wish::query()
            ->approved()
            ->latest()
            ->paginate(6);

        $guestName = SecurityHelper::sanitizeGuestName($request->query('to'));
        $displayGuestName = $guestName !== '' ? $guestName : 'Tamu Undangan';

        $galleryPayload = $galleryItems->values()->map(fn (GalleryItem $item): array => [
            'id' => $item->id,
            'src' => $item->image_url,
            'title' => $item->title ?? $setting->couple_names,
            'caption' => $item->caption ?? '',
        ])->all();

        $coupleProfiles = [
            'bride' => [
                'role' => 'Mempelai Wanita',
                'nickname' => $setting->bride_nickname,
                'full_name' => $setting->bride_full_name,
                'title' => $setting->bride_title,
                'child_order' => $setting->bride_child_order,
                'father' => $setting->bride_father,
                'mother' => $setting->bride_mother,
                'instagram' => SecurityHelper::safeHttpUrl($setting->bride_instagram),
                'instagram_handle' => $setting->bride_instagram
                    ? '@' . ltrim((string) basename((string) parse_url($setting->bride_instagram, PHP_URL_PATH)), '@')
                    : null,
                'bio' => $setting->bride_bio,
                'photo' => $setting->bride_image_url,
            ],
            'groom' => [
                'role' => 'Mempelai Pria',
                'nickname' => $setting->groom_nickname,
                'full_name' => $setting->groom_full_name,
                'title' => $setting->groom_title,
                'child_order' => $setting->groom_child_order,
                'father' => $setting->groom_father,
                'mother' => $setting->groom_mother,
                'instagram' => SecurityHelper::safeHttpUrl($setting->groom_instagram),
                'instagram_handle' => $setting->groom_instagram
                    ? '@' . ltrim((string) basename((string) parse_url($setting->groom_instagram, PHP_URL_PATH)), '@')
                    : null,
                'bio' => $setting->groom_bio,
                'photo' => $setting->groom_image_url,
            ],
        ];

        $orderedProfiles = $setting->couple_display_order === 'groom_first'
            ? [$coupleProfiles['groom'], $coupleProfiles['bride']]
            : [$coupleProfiles['bride'], $coupleProfiles['groom']];

        return view('invitation', compact(
            'setting',
            'events',
            'loveStories',
            'galleryItems',
            'galleryPayload',
            'wishes',
            'guestName',
            'displayGuestName',
            'orderedProfiles',
        ));
    }

    public function downloadIcs(Event $event): Response
    {
        abort_unless($event->is_active, 404);

        $setting = WeddingSetting::current();
        $tz = $setting->timezone ?: 'Asia/Jakarta';
        $startUtc = $event->startDateTime($tz)->utc()->format('Ymd\THis\Z');
        $endUtc = $event->endDateTime($tz)->utc()->format('Ymd\THis\Z');
        $stampUtc = now()->utc()->format('Ymd\THis\Z');

        $escape = static function (string $value): string {
            $value = str_replace('\\', '\\\\', $value);
            $value = str_replace(["\r\n", "\r", "\n"], '\\n', $value);
            $value = str_replace(',', '\,', $value);
            return str_replace(';', '\;', $value);
        };

        $summary = "{$event->title} – {$setting->couple_names}";
        $location = "{$event->venue_name}, {$event->address}";
        $description = trim(($event->description ? $event->description . "\n\n" : '')
            . "Undangan Pernikahan {$setting->couple_names}\n"
            . ($event->safe_maps_url ? "Peta Lokasi: {$event->safe_maps_url}\n" : '')
            . url('/'));

        $uid = "event-{$event->id}-" . md5((string) config('app.key')) . '@' . (parse_url(url('/'), PHP_URL_HOST) ?: 'undangan.local');

        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//Undangan Jawa Modern//ID',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'BEGIN:VEVENT',
            "UID:{$uid}",
            "DTSTAMP:{$stampUtc}",
            "DTSTART:{$startUtc}",
            "DTEND:{$endUtc}",
            'SUMMARY:' . $escape($summary),
            'LOCATION:' . $escape($location),
            'DESCRIPTION:' . $escape($description),
            'STATUS:CONFIRMED',
            'END:VEVENT',
            'END:VCALENDAR',
        ];

        $content = implode("\r\n", $lines) . "\r\n";
        $filename = preg_replace('/[^a-z0-9\-]+/i', '-', $event->slug) . '.ics';

        return response($content, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'no-store, max-age=0',
        ]);
    }
}
