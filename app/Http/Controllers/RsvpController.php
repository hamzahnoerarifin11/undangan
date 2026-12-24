<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreRsvpRequest;
use App\Models\Guest;
use App\Models\Rsvp;
use App\Models\WeddingSetting;
use App\Models\Wish;
use App\Support\SecurityHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RsvpController extends Controller
{
    public function store(StoreRsvpRequest $request): JsonResponse
    {
        // Honeypot check: pretend success without storing spam
        if (filled($request->input('website'))) {
            return response()->json([
                'message' => 'Matur nuwun, konfirmasi kehadiran Anda telah kami terima.',
                'rsvp' => null,
                'wish' => null,
            ]);
        }

        $setting = WeddingSetting::current();
        if (!$setting->rsvp_enabled) {
            return response()->json([
                'message' => 'Mohon maaf, formulir konfirmasi kehadiran saat ini telah ditutup.',
            ], 422);
        }

        $validated = $request->validated();
        $name = SecurityHelper::sanitizeGuestName($validated['name']);
        $phone = isset($validated['phone']) ? trim(strip_tags((string) $validated['phone'])) : null;
        $status = (string) $validated['attendance_status'];
        $maxPax = max(1, (int) $setting->rsvp_max_pax);
        $guestCount = $status === Rsvp::STATUS_TIDAK_HADIR
            ? 0
            : max(1, min($maxPax, (int) ($validated['guest_count'] ?? 1)));
        $messageText = isset($validated['message']) ? trim(strip_tags((string) $validated['message'])) : '';
        $ipHash = hash('sha256', (string) $request->ip() . '|' . config('app.key'));

        [$rsvp, $wish] = DB::transaction(function () use ($name, $phone, $status, $guestCount, $messageText, $ipHash): array {
            $matchedGuest = Guest::query()
                ->whereRaw('LOWER(name) = ?', [Str::lower($name)])
                ->first();

            $rsvp = Rsvp::query()->create([
                'guest_id' => $matchedGuest?->id,
                'name' => $name,
                'phone' => $phone ?: null,
                'attendance_status' => $status,
                'guest_count' => $guestCount,
                'message' => $messageText !== '' ? $messageText : null,
                'ip_hash' => $ipHash,
                'submitted_at' => now(),
            ]);

            $wish = null;
            if ($messageText !== '') {
                $wish = Wish::query()->create([
                    'rsvp_id' => $rsvp->id,
                    'name' => $name,
                    'attendance_status' => $status,
                    'message' => $messageText,
                    'is_approved' => true,
                    'ip_hash' => $ipHash,
                ]);
            }

            return [$rsvp, $wish];
        });

        return response()->json([
            'message' => 'Matur nuwun! Konfirmasi kehadiran Anda telah berhasil tersimpan.',
            'rsvp' => [
                'id' => $rsvp->id,
                'name' => $rsvp->name,
                'attendance_status' => $rsvp->attendance_status,
                'status_label' => $rsvp->status_label,
                'guest_count' => $rsvp->guest_count,
            ],
            'wish' => $wish ? [
                'id' => $wish->id,
                'name' => $wish->name,
                'attendance_status' => $wish->attendance_status,
                'status_label' => $wish->status_label,
                'message' => $wish->message,
                'relative_time' => $wish->relative_time,
            ] : null,
        ], 201);
    }
}
