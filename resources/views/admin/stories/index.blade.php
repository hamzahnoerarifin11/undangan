@extends('layouts.admin')

@section('title', 'Kisah Cinta')
@section('heading', 'Kisah Cinta (Love Story)')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <p class="text-sm text-brown-soft">Atur alur timeline perjalanan hubungan yang tampil di undangan.</p>
    <a href="{{ route('admin.stories.create') }}" class="inline-flex min-h-[44px] items-center rounded-full bg-forest px-6 py-2.5 text-xs font-semibold uppercase tracking-[0.14em] text-ivory hover:bg-espresso transition">
        + Tambah Tahap
    </a>
</div>

<div class="space-y-4">
    @forelse($stories as $story)
        <article class="pendopo-card rounded-3xl p-5 sm:p-6 flex flex-col sm:flex-row gap-5 items-start sm:items-center">
            @if($story->image_url)
                <img src="{{ $story->image_url }}" alt="{{ $story->title }}" class="h-24 w-32 shrink-0 rounded-2xl object-cover border border-gold-muted/30">
            @endif
            <div class="flex-1 min-w-0">
                <div class="flex flex-wrap items-center gap-2 mb-1">
                    <span class="rounded-full bg-gold-cream/70 px-3 py-0.5 text-[11px] font-semibold text-espresso">{{ $story->period_label }}</span>
                    <span class="text-[11px] text-brown-soft">Urutan #{{ $story->sort_order }}</span>
                    <span class="text-[11px] font-semibold {{ $story->is_active ? 'text-sage' : 'text-sogan' }}">{{ $story->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                </div>
                <h2 class="font-serif text-2xl font-semibold text-espresso">{{ $story->title }}</h2>
                <p class="text-sm text-espresso/80 mt-1 line-clamp-2">{{ $story->story }}</p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('admin.stories.edit', $story) }}" class="rounded-full border border-gold-muted/50 bg-white px-4 py-1.5 text-xs font-semibold text-espresso hover:bg-gold-cream/50">Ubah</a>
                <form method="POST" action="{{ route('admin.stories.destroy', $story) }}" onsubmit="return confirm('Hapus tahap kisah cinta ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="rounded-full border border-red-300 bg-red-50 px-4 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100 cursor-pointer">Hapus</button>
                </form>
            </div>
        </article>
    @empty
        <div class="pendopo-card rounded-3xl p-10 text-center text-sm text-brown-soft">
            Belum ada item kisah cinta.
        </div>
    @endforelse
</div>
@endsection
