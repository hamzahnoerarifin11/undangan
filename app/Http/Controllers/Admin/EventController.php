<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::query()->orderBy('sort_order')->orderBy('event_date')->orderBy('start_time')->get();

        return view('admin.events.index', compact('events'));
    }

    public function create(): View
    {
        $event = new Event([
            'is_active' => true,
            'sort_order' => (int) (Event::query()->max('sort_order') ?? 0) + 1,
        ]);

        return view('admin.events.form', compact('event'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateEvent($request);
        $data['slug'] = $this->uniqueSlug($data['title']);

        Event::query()->create($data);

        return redirect()->route('admin.events.index')
            ->with('status', 'Rangkaian acara baru berhasil ditambahkan.');
    }

    public function edit(Event $event): View
    {
        return view('admin.events.form', compact('event'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $data = $this->validateEvent($request);
        if ($data['title'] !== $event->title) {
            $data['slug'] = $this->uniqueSlug($data['title'], $event->id);
        }

        $event->update($data);

        return redirect()->route('admin.events.index')
            ->with('status', 'Rangkaian acara berhasil diperbarui.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return redirect()->route('admin.events.index')
            ->with('status', 'Rangkaian acara berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateEvent(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'event_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i'],
            'venue_name' => ['required', 'string', 'max:160'],
            'address' => ['required', 'string', 'max:1000'],
            'maps_url' => ['nullable', 'url', 'max:500'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ]);

        return [
            ...$validated,
            'start_time' => $validated['start_time'] . ':00',
            'end_time' => !empty($validated['end_time']) && !$request->boolean('is_until_finish')
                ? $validated['end_time'] . ':00'
                : null,
            'is_until_finish' => $request->boolean('is_until_finish'),
            'is_active' => $request->boolean('is_active', true),
        ];
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'acara';
        $slug = $base;
        $counter = 2;

        while (Event::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
