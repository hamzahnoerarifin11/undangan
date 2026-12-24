@extends('layouts.admin')

@section('title', 'Galeri Foto')
@section('heading', 'Galeri Foto Prewedding')

@section('content')
{{-- Multi Upload Form --}}
<section class="pendopo-card rounded-3xl p-6 sm:p-7 mb-8">
    <h2 class="font-serif text-2xl font-semibold text-forest mb-1">Unggah Foto Baru</h2>
    <p class="text-xs text-brown-soft mb-5">Mendukung unggah beberapa foto sekaligus (JPG/PNG/WebP, maks 5 MB per foto).</p>

    <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data" class="grid gap-4 md:grid-cols-2">
        @csrf
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Pilih Foto (bisa lebih dari satu) *</label>
            <input type="file" name="photos[]" multiple required accept="image/jpeg,image/png,image/webp" class="block w-full rounded-xl border border-dashed border-gold-muted/60 bg-ivory/60 p-4 text-xs file:mr-4 file:rounded-full file:border-0 file:bg-forest file:px-4 file:py-2 file:text-xs file:font-semibold file:text-ivory">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Judul Default (opsional)</label>
            <input type="text" name="title" placeholder="Mis. Momen di Pendopo" class="w-full min-h-[42px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Orientasi (opsional, deteksi otomatis)</label>
            <select name="orientation" class="w-full min-h-[42px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 text-sm">
                <option value="">Otomatis</option>
                <option value="portrait">Portrait</option>
                <option value="landscape">Landscape</option>
                <option value="square">Square</option>
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Caption Singkat (opsional)</label>
            <input type="text" name="caption" class="w-full min-h-[42px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 text-sm">
        </div>
        <div class="md:col-span-2">
            <button type="submit" class="inline-flex min-h-[44px] items-center rounded-full bg-forest px-7 py-2.5 text-xs font-semibold uppercase tracking-[0.16em] text-ivory hover:bg-espresso cursor-pointer">
                Unggah ke Galeri
            </button>
        </div>
    </form>
</section>

{{-- Existing Gallery Grid --}}
<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
    @forelse($items as $item)
        <article class="pendopo-card rounded-3xl overflow-hidden flex flex-col">
            <div class="relative aspect-[4/3] bg-cream overflow-hidden">
                <img src="{{ $item->image_url }}" alt="{{ $item->title ?: 'Foto galeri' }}" class="h-full w-full object-cover" loading="lazy">
                <span class="absolute top-3 left-3 rounded-full bg-espresso/75 px-3 py-1 text-[10px] font-semibold uppercase tracking-wider text-gold-cream">
                    #{{ $item->sort_order }} • {{ $item->is_active ? 'Tampil' : 'Sembunyi' }}
                </span>
            </div>

            <form method="POST" action="{{ route('admin.gallery.update', $item) }}" class="p-4 space-y-2.5 flex-1 flex flex-col justify-between">
                @csrf @method('PUT')
                <div class="space-y-2">
                    <input type="text" name="title" value="{{ $item->title }}" placeholder="Judul foto" class="w-full rounded-lg border border-gold-muted/40 bg-ivory/50 px-3 py-1.5 text-xs font-medium">
                    <textarea name="caption" rows="2" placeholder="Caption singkat" class="w-full rounded-lg border border-gold-muted/40 bg-ivory/50 px-3 py-1.5 text-xs">{{ $item->caption }}</textarea>
                    <div class="grid grid-cols-2 gap-2">
                        <select name="orientation" class="rounded-lg border border-gold-muted/40 bg-ivory/50 px-2 py-1.5 text-xs">
                            <option value="portrait" @selected($item->orientation === 'portrait')>Portrait</option>
                            <option value="landscape" @selected($item->orientation === 'landscape')>Landscape</option>
                            <option value="square" @selected($item->orientation === 'square')>Square</option>
                        </select>
                        <input type="number" name="sort_order" value="{{ $item->sort_order }}" min="0" class="rounded-lg border border-gold-muted/40 bg-ivory/50 px-2 py-1.5 text-xs">
                    </div>
                    <label class="inline-flex items-center gap-2 text-xs cursor-pointer">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" @checked($item->is_active) class="rounded border-gold-muted text-forest">
                        <span>Tampilkan di undangan</span>
                    </label>
                </div>

                <div class="flex items-center justify-between pt-2 border-t border-gold-muted/20">
                    <button type="submit" class="rounded-full bg-forest px-4 py-1.5 text-[11px] font-semibold text-ivory hover:bg-espresso cursor-pointer">Simpan</button>
                    <button type="submit" form="delete-gallery-{{ $item->id }}" class="text-[11px] font-semibold text-red-700 hover:underline cursor-pointer">Hapus</button>
                </div>
            </form>
            <form id="delete-gallery-{{ $item->id }}" method="POST" action="{{ route('admin.gallery.destroy', $item) }}" onsubmit="return confirm('Hapus foto ini dari galeri?')" class="hidden">
                @csrf @method('DELETE')
            </form>
        </article>
    @empty
        <div class="sm:col-span-2 lg:col-span-3 pendopo-card rounded-3xl p-10 text-center text-sm text-brown-soft">
            Belum ada foto di galeri.
        </div>
    @endforelse
</div>
@endsection
