<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\WeddingSetting;
use App\Support\SecurityHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GuestController extends Controller
{
    public function index(Request $request): View
    {
        $setting = WeddingSetting::current();
        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));

        $guests = Guest::query()
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search): void {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            }))
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $categories = Guest::query()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('admin.guests.index', compact('guests', 'setting', 'categories', 'search', 'category'));
    }

    public function create(): View
    {
        $guest = new Guest(['category' => 'Teman']);
        return view('admin.guests.form', compact('guest'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateGuest($request);
        $data['slug'] = Str::slug($data['name']);

        Guest::query()->create($data);

        return redirect()->route('admin.guests.index')
            ->with('status', 'Data tamu undangan berhasil ditambahkan.');
    }

    public function edit(Guest $guest): View
    {
        return view('admin.guests.form', compact('guest'));
    }

    public function update(Request $request, Guest $guest): RedirectResponse
    {
        $data = $this->validateGuest($request);
        $data['slug'] = Str::slug($data['name']);

        $guest->update($data);

        return redirect()->route('admin.guests.index')
            ->with('status', 'Data tamu undangan berhasil diperbarui.');
    }

    public function destroy(Guest $guest): RedirectResponse
    {
        $guest->delete();

        return redirect()->route('admin.guests.index')
            ->with('status', 'Data tamu undangan berhasil dihapus.');
    }

    public function markSent(Guest $guest): RedirectResponse
    {
        $guest->update(['invitation_sent_at' => now()]);

        return back()->with('status', "Status undangan untuk {$guest->name} ditandai sudah dikirim.");
    }

    public function exportCsv(): StreamedResponse
    {
        $setting = WeddingSetting::current();
        $filename = 'daftar-tamu-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($setting): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }
            // UTF-8 BOM for clean Excel display
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Nama Tamu', 'Kategori', 'No. WhatsApp', 'Batas Pax', 'Link Undangan', 'Terkirim Pada', 'Catatan']);

            Guest::query()->orderBy('name')->chunk(200, function ($rows) use ($handle, $setting): void {
                foreach ($rows as $guest) {
                    fputcsv($handle, [
                        SecurityHelper::csvCell($guest->name),
                        SecurityHelper::csvCell($guest->category),
                        SecurityHelper::csvCell($guest->phone ?? ''),
                        SecurityHelper::csvCell($guest->max_pax ?? $setting->rsvp_max_pax),
                        SecurityHelper::csvCell($guest->invitationUrl()),
                        SecurityHelper::csvCell($guest->invitation_sent_at?->format('Y-m-d H:i') ?? ''),
                        SecurityHelper::csvCell($guest->notes ?? ''),
                    ]);
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'no-store, max-age=0',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateGuest(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:60'],
            'phone' => ['nullable', 'string', 'max:30'],
            'max_pax' => ['nullable', 'integer', 'min:1', 'max:20'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
