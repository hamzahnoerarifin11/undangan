@extends('layouts.admin')

@section('title', 'Rangkaian Acara')
@section('heading', 'Rangkaian Acara')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <p class="text-sm text-brown-soft">Kelola seluruh sesi acara pernikahan, lokasi, jadwal, dan tautan Google Maps.</p>
    <a href="{{ route('admin.events.create') }}" class="inline-flex min-h-[44px] items-center rounded-full bg-forest px-6 py-2.5 text-xs font-semibold uppercase tracking-[0.14em] text-ivory hover:bg-espresso transition">
        + Tambah Sesi Acara
    </a>
</div>

<div class="grid gap-5 md:grid-cols-2">
    @forelse($events as $event)
        <article class="pendopo-card rounded-3xl p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-start justify-between gap-3 mb-3">
                    <div>
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-brown-soft">Urutan #{{ $event->sort_order }}</span>
                        <h2 class="font-serif text-2xl font-semibold text-espresso">{{ $event->title }}</h2>
                    </div>
                    <span class="rounded-full px-3 py-1 text-[11px] font-semibold {{ $event->is_active ? 'bg-sage/15 text-forest' : 'bg-sogan/15 text-sogan' }}">
                        {{ $event->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>

                <p class="text-sm font-medium text-forest mb-1">
                    {{ \App\Support\JavaneseDate::formatFull($event->event_date, true) }} • {{ $event->formattedTimeRange() }}
                </p>
                <p class="text-sm font-semibold text-espresso mt-2">{{ $event->venue_name }}</p>
                <p class="text-xs text-espresso/75 leading-relaxed mt-1">{{ $event->address }}</p>
                @if($event->safe_maps_url)
                    <a href="{{ $event->safe_maps_url }}" target="_blank" rel="noopener noreferrer" class="inline-block mt-2 text-xs font-semibold text-sogan hover:text-forest underline">
                        Lihat di Google Maps ↗
                    </a>
                @endif
            </div>

            <div class="mt-5 pt-4 border-t border-gold-muted/20 flex items-center justify-between gap-2">
                <a href="{{ route('events.ics', $event->slug) }}" class="text-xs font-medium text-sage hover:text-forest">Unduh .ics</a>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.events.edit', $event) }}" class="rounded-full border border-gold-muted/50 bg-white px-4 py-1.5 text-xs font-semibold text-espresso hover:bg-gold-cream/50 transition">Ubah</a>
                    <form method="POST" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm('Hapus sesi acara ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="rounded-full border border-red-300 bg-red-50 px-4 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100 cursor-pointer">Hapus</button>
                    </form>
                </div>
            </div>
        </article>
    @empty
        <div class="md:col-span-2 pendopo-card rounded-3xl p-10 text-center text-sm text-brown-soft">
            Belum ada sesi acara. Klik <strong>Tambah Sesi Acara</strong> untuk membuat jadwal pertama.
        </div>
    @endforelse
</div>
@endsection
