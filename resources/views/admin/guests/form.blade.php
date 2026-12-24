@extends('layouts.admin')

@section('title', $guest->exists ? 'Ubah Tamu' : 'Tambah Tamu')
@section('heading', $guest->exists ? 'Ubah Data Tamu' : 'Tambah Tamu Undangan')

@section('content')
<form method="POST" action="{{ $guest->exists ? route('admin.guests.update', $guest) : route('admin.guests.store') }}" class="pendopo-card rounded-3xl p-6 sm:p-8 max-w-xl space-y-4">
    @csrf
    @if($guest->exists) @method('PUT') @endif

    <div>
        <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Nama Tamu / Keluarga *</label>
        <input type="text" name="name" value="{{ old('name', $guest->name) }}" required maxlength="120" placeholder="Contoh: Bapak Ahmad Wijaya & Keluarga" class="w-full min-h-[44px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3.5 text-sm">
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Kategori / Grup *</label>
            <input type="text" name="category" list="guest-categories" value="{{ old('category', $guest->category ?? 'Teman') }}" required maxlength="60" class="w-full min-h-[44px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3.5 text-sm">
            <datalist id="guest-categories">
                <option value="Keluarga">
                <option value="Kerabat">
                <option value="Kantor">
                <option value="Teman">
                <option value="VIP">
            </datalist>
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Batas Pax (opsional)</label>
            <input type="number" name="max_pax" min="1" max="20" value="{{ old('max_pax', $guest->max_pax) }}" class="w-full min-h-[44px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3.5 text-sm">
        </div>
    </div>

    <div>
        <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Nomor WhatsApp (opsional)</label>
        <input type="tel" name="phone" value="{{ old('phone', $guest->phone) }}" placeholder="0812xxxxxxxx" class="w-full min-h-[44px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3.5 text-sm">
    </div>

    <div>
        <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Catatan Internal (opsional)</label>
        <input type="text" name="notes" value="{{ old('notes', $guest->notes) }}" maxlength="255" class="w-full min-h-[44px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3.5 text-sm">
    </div>

    <div class="flex items-center gap-3 pt-3">
        <button type="submit" class="inline-flex min-h-[46px] items-center rounded-full bg-forest px-7 py-2.5 text-xs font-semibold uppercase tracking-[0.16em] text-ivory hover:bg-espresso cursor-pointer">Simpan</button>
        <a href="{{ route('admin.guests.index') }}" class="text-xs font-semibold text-sogan hover:text-espresso px-3">Batal</a>
    </div>
</form>
@endsection
