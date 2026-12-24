<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wish;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $visibility = trim((string) $request->query('visibility', ''));

        $wishes = Wish::query()
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search): void {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            }))
            ->when($visibility === 'approved', fn ($q) => $q->where('is_approved', true))
            ->when($visibility === 'hidden', fn ($q) => $q->where('is_approved', false))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.wishes.index', compact('wishes', 'search', 'visibility'));
    }

    public function toggleApproval(Wish $wish): RedirectResponse
    {
        $wish->update(['is_approved' => !$wish->is_approved]);

        $msg = $wish->is_approved
            ? 'Ucapan kini ditampilkan di halaman undangan.'
            : 'Ucapan disembunyikan dari halaman undangan.';

        return back()->with('status', $msg);
    }

    public function destroy(Wish $wish): RedirectResponse
    {
        $wish->delete();

        return back()->with('status', 'Ucapan berhasil dihapus.');
    }
}
