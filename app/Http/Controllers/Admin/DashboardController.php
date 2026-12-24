<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\GalleryItem;
use App\Models\Guest;
use App\Models\LoveStory;
use App\Models\Rsvp;
use App\Models\WeddingSetting;
use App\Models\Wish;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $setting = WeddingSetting::current();

        $stats = [
            'total_guests' => Guest::query()->count(),
            'rsvp_hadir' => Rsvp::query()->where('attendance_status', Rsvp::STATUS_HADIR)->count(),
            'rsvp_tidak_hadir' => Rsvp::query()->where('attendance_status', Rsvp::STATUS_TIDAK_HADIR)->count(),
            'rsvp_ragu' => Rsvp::query()->where('attendance_status', Rsvp::STATUS_RAGU)->count(),
            'estimated_pax' => (int) Rsvp::query()
                ->where('attendance_status', Rsvp::STATUS_HADIR)
                ->sum('guest_count'),
            'total_wishes' => Wish::query()->count(),
            'hidden_wishes' => Wish::query()->where('is_approved', false)->count(),
            'events_count' => Event::query()->count(),
            'gallery_count' => GalleryItem::query()->count(),
            'stories_count' => LoveStory::query()->count(),
        ];

        $recentRsvps = Rsvp::query()->latest()->limit(6)->get();
        $recentWishes = Wish::query()->latest()->limit(5)->get();

        return view('admin.dashboard', compact('setting', 'stats', 'recentRsvps', 'recentWishes'));
    }
}
