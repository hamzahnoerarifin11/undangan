@extends('layouts.admin')

@section('title', $story->exists ? 'Ubah Kisah' : 'Tambah Kisah')
@section('heading', $story->exists ? 'Ubah Tahap Kisah Cinta' : 'Tambah Tahap Kisah Cinta')

@section('content')
<form method="POST" action="{{ $story->exists ? route('admin.stories.update', $story) : route('admin.stories.store') }}" enctype="multipart/form-data" class="pendopo-card rounded-3xl p-6 sm:p-8 max-w-2xl space-y-5">
    @csrf
    @if($story->exists) @method('PUT') @endif

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Periode / Tahun *</label>
            <input type="text" name="period_label" value="{{ old('period_label', $story->period_label) }}" required placeholder="Contoh: Agustus 2022" class="w-full min-h-[44px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3.5 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Urutan Tampil</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $story->sort_order ?? 1) }}" min="0" required class="w-full min-h-[44px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3.5 text-sm">
        </div>
    </div>

    <div>
        <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Judul Tahap *</label>
        <input type="text" name="title" value="{{ old('title', $story->title) }}" required class="w-full min-h-[44px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3.5 text-sm">
    </div>

    <div>
        <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Cerita Singkat *</label>
        <textarea name="story" rows="4" required class="w-full rounded-xl border border-gold-muted/45 bg-ivory/50 px-3.5 py-2.5 text-sm">{{ old('story', $story->story) }}</textarea>
    </div>

    <div>
        <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Foto Opsional (JPG/PNG/WebP, maks 5MB)</label>
        @if($story->image_url)
            <div class="mb-2 flex items-center gap-4">
                <img src="{{ $story->image_url }}" alt="{{ $story->title }}" class="h-20 w-28 rounded-xl object-cover border border-gold-muted/30">
                <label class="inline-flex items-center gap-2 text-xs text-sogan cursor-pointer">
                    <input type="checkbox" name="remove_photo" value="1" class="rounded border-gold-muted">
                    <span>Hapus foto saat ini</span>
                </label>
            </div>
        @endif
        <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs file:mr-3 file:rounded-full file:border-0 file:bg-forest file:px-4 file:py-2 file:text-xs file:font-semibold file:text-ivory">
    </div>

    <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $story->is_active ?? true)) class="rounded border-gold-muted text-forest">
        <span>Tampilkan tahap ini di undangan publik</span>
    </label>

    <div class="flex items-center gap-3 pt-2">
        <button type="submit" class="inline-flex min-h-[46px] items-center rounded-full bg-forest px-7 py-2.5 text-xs font-semibold uppercase tracking-[0.16em] text-ivory hover:bg-espresso cursor-pointer">Simpan</button>
        <a href="{{ route('admin.stories.index') }}" class="text-xs font-semibold text-sogan hover:text-espresso px-3">Batal</a>
    </div>
</form>
@endsection
