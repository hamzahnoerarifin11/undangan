@extends('layouts.admin')

@section('title', $event->exists ? 'Ubah Acara' : 'Tambah Acara')
@section('heading', $event->exists ? 'Ubah Sesi Acara' : 'Tambah Sesi Acara')

@section('content')
<form method="POST" action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}" class="pendopo-card rounded-3xl p-6 sm:p-8 max-w-3xl space-y-5">
    @csrf
    @if($event->exists) @method('PUT') @endif

    <div class="grid gap-4 md:grid-cols-2">
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Nama Sesi Acara *</label>
            <input type="text" name="title" value="{{ old('title', $event->title) }}" required placeholder="Contoh: Akad Nikah / Resepsi" class="w-full min-h-[44px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3.5 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Tanggal *</label>
            <input type="date" name="event_date" value="{{ old('event_date', $event->event_date?->format('Y-m-d')) }}" required class="w-full min-h-[44px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3.5 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Urutan Tampil</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $event->sort_order ?? 1) }}" min="0" required class="w-full min-h-[44px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3.5 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Jam Mulai *</label>
            <input type="time" name="start_time" value="{{ old('start_time', $event->start_time ? substr($event->start_time, 0, 5) : '08:00') }}" required class="w-full min-h-[44px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3.5 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Jam Selesai</label>
            <input type="time" name="end_time" value="{{ old('end_time', $event->end_time ? substr($event->end_time, 0, 5) : '') }}" class="w-full min-h-[44px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3.5 text-sm">
            <label class="inline-flex items-center gap-2 text-xs text-espresso/80 mt-2 cursor-pointer">
                <input type="checkbox" name="is_until_finish" value="1" @checked(old('is_until_finish', $event->is_until_finish)) class="rounded border-gold-muted text-forest">
                <span>Hingga selesai</span>
            </label>
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Nama Tempat / Gedung / Pendopo *</label>
            <input type="text" name="venue_name" value="{{ old('venue_name', $event->venue_name) }}" required class="w-full min-h-[44px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3.5 text-sm">
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Alamat Lengkap *</label>
            <textarea name="address" rows="2" required class="w-full rounded-xl border border-gold-muted/45 bg-ivory/50 px-3.5 py-2.5 text-sm">{{ old('address', $event->address) }}</textarea>
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Link Google Maps (opsional)</label>
            <input type="url" name="maps_url" value="{{ old('maps_url', $event->maps_url) }}" placeholder="https://maps.google.com/?q=..." class="w-full min-h-[44px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3.5 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Latitude (opsional)</label>
            <input type="number" step="0.0000001" name="latitude" value="{{ old('latitude', $event->latitude) }}" class="w-full min-h-[44px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3.5 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Longitude (opsional)</label>
            <input type="number" step="0.0000001" name="longitude" value="{{ old('longitude', $event->longitude) }}" class="w-full min-h-[44px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3.5 text-sm">
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Deskripsi Singkat (opsional)</label>
            <textarea name="description" rows="2" class="w-full rounded-xl border border-gold-muted/45 bg-ivory/50 px-3.5 py-2.5 text-sm">{{ old('description', $event->description) }}</textarea>
        </div>
        <div class="md:col-span-2">
            <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $event->is_active ?? true)) class="rounded border-gold-muted text-forest">
                <span>Tampilkan acara ini di undangan publik</span>
            </label>
        </div>
    </div>

    <div class="flex items-center gap-3 pt-3">
        <button type="submit" class="inline-flex min-h-[46px] items-center rounded-full bg-forest px-7 py-2.5 text-xs font-semibold uppercase tracking-[0.16em] text-ivory hover:bg-espresso cursor-pointer">
            Simpan Acara
        </button>
        <a href="{{ route('admin.events.index') }}" class="text-xs font-semibold text-sogan hover:text-espresso px-3">Batal</a>
    </div>
</form>
@endsection
