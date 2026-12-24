<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreWishRequest;
use App\Models\Wish;
use App\Support\SecurityHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WishController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $page = max(1, (int) $request->query('page', 1));
        $wishes = Wish::query()
            ->approved()
            ->latest()
            ->paginate(6, ['*'], 'page', $page);

        return response()->json([
            'items' => collect($wishes->items())->map(fn (Wish $wish): array => [
                'id' => $wish->id,
                'name' => $wish->name,
                'attendance_status' => $wish->attendance_status,
                'status_label' => $wish->status_label,
                'message' => $wish->message,
                'relative_time' => $wish->relative_time,
            ])->values()->all(),
            'current_page' => $wishes->currentPage(),
            'has_more' => $wishes->hasMorePages(),
            'total' => $wishes->total(),
        ]);
    }

    public function store(StoreWishRequest $request): JsonResponse
    {
        if (filled($request->input('website'))) {
            return response()->json([
                'message' => 'Matur nuwun atas ucapan dan doa restunya.',
                'wish' => null,
            ]);
        }

        $validated = $request->validated();
        $name = SecurityHelper::sanitizeGuestName($validated['name']);
        $messageText = trim(strip_tags((string) $validated['message']));
        $status = $validated['attendance_status'] ?? null;

        $wish = Wish::query()->create([
            'name' => $name,
            'attendance_status' => $status ?: null,
            'message' => $messageText,
            'is_approved' => true,
            'ip_hash' => hash('sha256', (string) $request->ip() . '|' . config('app.key')),
        ]);

        return response()->json([
            'message' => 'Matur nuwun atas doa dan ucapan hangat yang Anda sampaikan.',
            'wish' => [
                'id' => $wish->id,
                'name' => $wish->name,
                'attendance_status' => $wish->attendance_status,
                'status_label' => $wish->status_label,
                'message' => $wish->message,
                'relative_time' => $wish->relative_time,
            ],
        ], 201);
    }
}
