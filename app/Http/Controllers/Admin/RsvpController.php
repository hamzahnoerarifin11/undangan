<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rsvp;
use App\Support\SecurityHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RsvpController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));

        $rsvps = Rsvp::query()
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search): void {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            }))
            ->when(in_array($status, [Rsvp::STATUS_HADIR, Rsvp::STATUS_TIDAK_HADIR, Rsvp::STATUS_RAGU], true),
                fn ($q) => $q->where('attendance_status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $summary = [
            'hadir' => Rsvp::query()->where('attendance_status', Rsvp::STATUS_HADIR)->count(),
            'tidak_hadir' => Rsvp::query()->where('attendance_status', Rsvp::STATUS_TIDAK_HADIR)->count(),
            'ragu' => Rsvp::query()->where('attendance_status', Rsvp::STATUS_RAGU)->count(),
            'pax' => (int) Rsvp::query()->where('attendance_status', Rsvp::STATUS_HADIR)->sum('guest_count'),
        ];

        return view('admin.rsvps.index', compact('rsvps', 'summary', 'search', 'status'));
    }

    public function destroy(Rsvp $rsvp): RedirectResponse
    {
        $rsvp->delete();

        return redirect()->route('admin.rsvps.index')
            ->with('status', 'Data RSVP berhasil dihapus.');
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $status = trim((string) $request->query('status', ''));
        $filename = 'data-rsvp-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($status): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Nama', 'No. WhatsApp', 'Status Kehadiran', 'Jumlah Tamu (Pax)', 'Ucapan', 'Waktu Konfirmasi']);

            Rsvp::query()
                ->when(in_array($status, [Rsvp::STATUS_HADIR, Rsvp::STATUS_TIDAK_HADIR, Rsvp::STATUS_RAGU], true),
                    fn ($q) => $q->where('attendance_status', $status))
                ->latest()
                ->chunk(200, function ($rows) use ($handle): void {
                    foreach ($rows as $rsvp) {
                        fputcsv($handle, [
                            SecurityHelper::csvCell($rsvp->name),
                            SecurityHelper::csvCell($rsvp->phone ?? ''),
                            SecurityHelper::csvCell($rsvp->status_label),
                            SecurityHelper::csvCell($rsvp->guest_count),
                            SecurityHelper::csvCell($rsvp->message ?? ''),
                            SecurityHelper::csvCell($rsvp->submitted_at?->format('Y-m-d H:i') ?? $rsvp->created_at?->format('Y-m-d H:i') ?? ''),
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'no-store, max-age=0',
        ]);
    }
}
