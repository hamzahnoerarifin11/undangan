<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LoveStory;
use App\Support\MediaHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoveStoryController extends Controller
{
    public function index(): View
    {
        $stories = LoveStory::query()->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.stories.index', compact('stories'));
    }

    public function create(): View
    {
        $story = new LoveStory([
            'is_active' => true,
            'sort_order' => (int) (LoveStory::query()->max('sort_order') ?? 0) + 1,
        ]);

        return view('admin.stories.form', compact('story'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateStory($request);
        if ($request->hasFile('photo')) {
            $data['photo_path'] = MediaHelper::storeUpload($request->file('photo'), 'stories');
        }

        LoveStory::query()->create($data);

        return redirect()->route('admin.stories.index')
            ->with('status', 'Tahap kisah cinta berhasil ditambahkan.');
    }

    public function edit(LoveStory $story): View
    {
        return view('admin.stories.form', compact('story'));
    }

    public function update(Request $request, LoveStory $story): RedirectResponse
    {
        $data = $this->validateStory($request);
        if ($request->hasFile('photo')) {
            $oldPath = $story->photo_path;
            $data['photo_path'] = MediaHelper::storeUpload($request->file('photo'), 'stories');
            MediaHelper::deleteIfUploaded($oldPath);
        } elseif ($request->boolean('remove_photo')) {
            MediaHelper::deleteIfUploaded($story->photo_path);
            $data['photo_path'] = null;
        }

        $story->update($data);

        return redirect()->route('admin.stories.index')
            ->with('status', 'Kisah cinta berhasil diperbarui.');
    }

    public function destroy(LoveStory $story): RedirectResponse
    {
        MediaHelper::deleteIfUploaded($story->photo_path);
        $story->delete();

        return redirect()->route('admin.stories.index')
            ->with('status', 'Kisah cinta berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateStory(Request $request): array
    {
        $validated = $request->validate([
            'period_label' => ['required', 'string', 'max:60'],
            'title' => ['required', 'string', 'max:140'],
            'story' => ['required', 'string', 'max:2000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        return [
            'period_label' => $validated['period_label'],
            'title' => $validated['title'],
            'story' => $validated['story'],
            'sort_order' => (int) $validated['sort_order'],
            'is_active' => $request->boolean('is_active', true),
        ];
    }
}
