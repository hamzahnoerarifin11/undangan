<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WeddingSetting;
use App\Support\MediaHelper;
use App\Support\SecurityHelper;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        $setting = WeddingSetting::current();
        $tz = $setting->timezone ?: 'Asia/Jakarta';
        $countdownInput = $setting->primary_event_datetime
            ? $setting->primary_event_datetime->copy()->setTimezone($tz)->format('Y-m-d\TH:i')
            : now($tz)->addDays(30)->format('Y-m-d\TH:i');

        $notesText = is_array($setting->guest_notes)
            ? implode("\n", $setting->guest_notes)
            : '';

        $swatches = is_array($setting->dresscode_swatches) && count($setting->dresscode_swatches) > 0
            ? $setting->dresscode_swatches
            : [
                ['label' => 'Coklat Espresso', 'hex' => '#3B2820'],
                ['label' => 'Hijau Tua', 'hex' => '#263E31'],
                ['label' => 'Putih Gading', 'hex' => '#FAF7F0'],
                ['label' => 'Kuning Janur', 'hex' => '#E7CE7B'],
            ];

        return view('admin.settings.edit', compact('setting', 'countdownInput', 'notesText', 'swatches'));
    }

    public function update(Request $request): RedirectResponse
    {
        $setting = WeddingSetting::current();

        $validated = $request->validate([
            'site_title' => ['required', 'string', 'max:160'],
            'monogram_initials' => ['required', 'string', 'max:16'],
            'couple_display_order' => ['required', Rule::in(['bride_first', 'groom_first'])],
            'cover_subtitle' => ['required', 'string', 'max:120'],

            'bride_nickname' => ['required', 'string', 'max:60'],
            'bride_full_name' => ['required', 'string', 'max:150'],
            'bride_title' => ['nullable', 'string', 'max:80'],
            'bride_child_order' => ['nullable', 'string', 'max:80'],
            'bride_father' => ['required', 'string', 'max:150'],
            'bride_mother' => ['required', 'string', 'max:150'],
            'bride_instagram' => ['nullable', 'url', 'max:200'],
            'bride_bio' => ['nullable', 'string', 'max:500'],

            'groom_nickname' => ['required', 'string', 'max:60'],
            'groom_full_name' => ['required', 'string', 'max:150'],
            'groom_title' => ['nullable', 'string', 'max:80'],
            'groom_child_order' => ['nullable', 'string', 'max:80'],
            'groom_father' => ['required', 'string', 'max:150'],
            'groom_mother' => ['required', 'string', 'max:150'],
            'groom_instagram' => ['nullable', 'url', 'max:200'],
            'groom_bio' => ['nullable', 'string', 'max:500'],

            'meta_description' => ['nullable', 'string', 'max:300'],
            'primary_event_datetime' => ['required', 'date'],
            'timezone' => ['required', Rule::in(['Asia/Jakarta', 'Asia/Makassar', 'Asia/Jayapura'])],

            'opening_greeting' => ['nullable', 'string', 'max:160'],
            'opening_subgreeting' => ['nullable', 'string', 'max:160'],
            'opening_message' => ['nullable', 'string', 'max:1500'],
            'quote_text' => ['nullable', 'string', 'max:1000'],
            'quote_source' => ['nullable', 'string', 'max:160'],

            'closing_greeting' => ['nullable', 'string', 'max:120'],
            'closing_message' => ['nullable', 'string', 'max:1500'],
            'closing_families_note' => ['nullable', 'string', 'max:1000'],

            'music_title' => ['nullable', 'string', 'max:160'],
            'music_url' => ['nullable', 'url', 'max:500'],
            'video_youtube_url' => ['nullable', 'url', 'max:500'],

            'dresscode_title' => ['nullable', 'string', 'max:120'],
            'dresscode_description' => ['nullable', 'string', 'max:1000'],
            'guest_notes_text' => ['nullable', 'string', 'max:2500'],
            'swatch_labels' => ['nullable', 'array', 'max:8'],
            'swatch_labels.*' => ['nullable', 'string', 'max:40'],
            'swatch_hexes' => ['nullable', 'array', 'max:8'],
            'swatch_hexes.*' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'parking_info' => ['nullable', 'string', 'max:1000'],
            'venue_access_info' => ['nullable', 'string', 'max:1000'],

            'rsvp_max_pax' => ['required', 'integer', 'min:1', 'max:20'],
            'rsvp_deadline_note' => ['nullable', 'string', 'max:180'],
            'wa_template' => ['nullable', 'string', 'max:2000'],

            'hero_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'bride_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'groom_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'og_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'music_file' => ['nullable', 'file', 'mimes:mp3,ogg,wav,m4a', 'max:15360'],
        ], [
            'video_youtube_url.url' => 'URL YouTube tidak valid.',
            'music_file.mimes' => 'File musik harus berformat MP3, OGG, WAV, atau M4A.',
            'music_file.max' => 'Ukuran file musik maksimal 15 MB.',
        ]);

        if (!empty($validated['video_youtube_url']) && SecurityHelper::youtubeEmbedUrl($validated['video_youtube_url']) === null) {
            return back()
                ->withInput()
                ->withErrors(['video_youtube_url' => 'Mohon masukkan tautan video YouTube yang valid (youtube.com atau youtu.be).']);
        }

        $tz = $validated['timezone'];
        $primaryDatetime = Carbon::parse($validated['primary_event_datetime'], $tz);

        $notes = collect(preg_split('/\r\n|\r|\n/', (string) ($validated['guest_notes_text'] ?? '')))
            ->map(fn (string $line): string => trim($line))
            ->filter()
            ->values()
            ->all();

        $swatches = [];
        $labels = $request->input('swatch_labels', []);
        $hexes = $request->input('swatch_hexes', []);
        foreach ($labels as $idx => $label) {
            $cleanLabel = trim((string) $label);
            $hex = trim((string) ($hexes[$idx] ?? ''));
            if ($cleanLabel !== '' && preg_match('/^#[0-9A-Fa-f]{6}$/', $hex) === 1) {
                $swatches[] = ['label' => $cleanLabel, 'hex' => strtoupper($hex)];
            }
        }

        $data = [
            'site_title' => $validated['site_title'],
            'monogram_initials' => $validated['monogram_initials'],
            'couple_display_order' => $validated['couple_display_order'],
            'cover_subtitle' => $validated['cover_subtitle'],
            'bride_nickname' => $validated['bride_nickname'],
            'bride_full_name' => $validated['bride_full_name'],
            'bride_title' => $validated['bride_title'] ?? null,
            'bride_child_order' => $validated['bride_child_order'] ?? null,
            'bride_father' => $validated['bride_father'],
            'bride_mother' => $validated['bride_mother'],
            'bride_instagram' => $validated['bride_instagram'] ?? null,
            'bride_bio' => $validated['bride_bio'] ?? null,
            'groom_nickname' => $validated['groom_nickname'],
            'groom_full_name' => $validated['groom_full_name'],
            'groom_title' => $validated['groom_title'] ?? null,
            'groom_child_order' => $validated['groom_child_order'] ?? null,
            'groom_father' => $validated['groom_father'],
            'groom_mother' => $validated['groom_mother'],
            'groom_instagram' => $validated['groom_instagram'] ?? null,
            'groom_bio' => $validated['groom_bio'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'primary_event_datetime' => $primaryDatetime,
            'timezone' => $tz,
            'show_javanese_pasaran' => $request->boolean('show_javanese_pasaran'),
            'opening_greeting' => $validated['opening_greeting'] ?? null,
            'opening_subgreeting' => $validated['opening_subgreeting'] ?? null,
            'opening_message' => $validated['opening_message'] ?? null,
            'quote_text' => $validated['quote_text'] ?? null,
            'quote_source' => $validated['quote_source'] ?? null,
            'closing_greeting' => $validated['closing_greeting'] ?? null,
            'closing_message' => $validated['closing_message'] ?? null,
            'closing_families_note' => $validated['closing_families_note'] ?? null,
            'music_title' => $validated['music_title'] ?? null,
            'music_url' => $validated['music_url'] ?? null,
            'video_youtube_url' => $validated['video_youtube_url'] ?? null,
            'dresscode_title' => $validated['dresscode_title'] ?? null,
            'dresscode_description' => $validated['dresscode_description'] ?? null,
            'dresscode_swatches' => $swatches,
            'guest_notes' => $notes,
            'parking_info' => $validated['parking_info'] ?? null,
            'venue_access_info' => $validated['venue_access_info'] ?? null,
            'rsvp_enabled' => $request->boolean('rsvp_enabled'),
            'rsvp_max_pax' => (int) $validated['rsvp_max_pax'],
            'rsvp_deadline_note' => $validated['rsvp_deadline_note'] ?? null,
            'show_love_story' => $request->boolean('show_love_story'),
            'show_gallery' => $request->boolean('show_gallery'),
            'show_video' => $request->boolean('show_video'),
            'show_dress_code' => $request->boolean('show_dress_code'),
            'show_wishes_attendance_badge' => $request->boolean('show_wishes_attendance_badge'),
            'wa_template' => $validated['wa_template'] ?? null,
        ];

        $fileMap = [
            'hero_photo' => ['column' => 'hero_photo_path', 'folder' => 'settings'],
            'bride_photo' => ['column' => 'bride_photo_path', 'folder' => 'settings'],
            'groom_photo' => ['column' => 'groom_photo_path', 'folder' => 'settings'],
            'og_image' => ['column' => 'og_image_path', 'folder' => 'settings'],
            'music_file' => ['column' => 'music_path', 'folder' => 'audio'],
        ];

        foreach ($fileMap as $input => $cfg) {
            if ($request->hasFile($input)) {
                $oldPath = $setting->{$cfg['column']};
                $data[$cfg['column']] = MediaHelper::storeUpload($request->file($input), $cfg['folder']);
                MediaHelper::deleteIfUploaded($oldPath);
            }
        }

        if ($request->boolean('remove_music_file') && $setting->music_path) {
            MediaHelper::deleteIfUploaded($setting->music_path);
            $data['music_path'] = null;
        }

        $setting->update($data);

        return redirect()->route('admin.settings.edit')
            ->with('status', 'Pengaturan undangan berhasil diperbarui.');
    }
}
