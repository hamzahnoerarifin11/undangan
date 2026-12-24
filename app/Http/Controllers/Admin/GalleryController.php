<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Support\MediaHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $items = GalleryItem::query()->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.gallery.index', compact('items'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'photos' => ['required', 'array', 'min:1', 'max:12'],
            'photos.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'title' => ['nullable', 'string', 'max:140'],
            'caption' => ['nullable', 'string', 'max:280'],
            'orientation' => ['nullable', Rule::in(['portrait', 'landscape', 'square'])],
        ], [
            'photos.required' => 'Pilih minimal satu foto untuk diunggah.',
            'photos.*.image' => 'Semua berkas harus berupa gambar.',
            'photos.*.mimes' => 'Format gambar yang didukung: JPG, JPEG, PNG, atau WebP.',
            'photos.*.max' => 'Ukuran maksimal tiap foto adalah 5 MB.',
        ]);

        $nextOrder = (int) (GalleryItem::query()->max('sort_order') ?? 0) + 1;
        $uploadedCount = 0;

        foreach ($request->file('photos', []) as $file) {
            $path = MediaHelper::storeUpload($file, 'gallery');
            $orientation = $request->input('orientation');
            if (!$orientation) {
                $size = @getimagesize($file->getRealPath());
                if (is_array($size) && $size[0] > 0 && $size[1] > 0) {
                    $ratio = $size[0] / $size[1];
                    $orientation = $ratio > 1.15 ? 'landscape' : ($ratio < 0.85 ? 'portrait' : 'square');
                } else {
                    $orientation = 'portrait';
                }
            }

            GalleryItem::query()->create([
                'title' => $request->input('title') ?: null,
                'caption' => $request->input('caption') ?: null,
                'image_path' => $path,
                'orientation' => $orientation,
                'sort_order' => $nextOrder++,
                'is_active' => true,
            ]);
            $uploadedCount++;
        }

        return redirect()->route('admin.gallery.index')
            ->with('status', "{$uploadedCount} foto galeri berhasil diunggah.");
    }

    public function update(Request $request, GalleryItem $gallery): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:140'],
            'caption' => ['nullable', 'string', 'max:280'],
            'orientation' => ['required', Rule::in(['portrait', 'landscape', 'square'])],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ]);

        $gallery->update([
            ...$validated,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.gallery.index')
            ->with('status', 'Informasi foto galeri berhasil diperbarui.');
    }

    public function destroy(GalleryItem $gallery): RedirectResponse
    {
        MediaHelper::deleteIfUploaded($gallery->image_path);
        $gallery->delete();

        return redirect()->route('admin.gallery.index')
            ->with('status', 'Foto galeri berhasil dihapus.');
    }
}
