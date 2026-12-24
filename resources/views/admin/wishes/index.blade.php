@extends('layouts.admin')

@section('title', 'Buku Tamu & Ucapan')
@section('heading', 'Moderasi Ucapan & Doa')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" action="{{ route('admin.wishes.index') }}" class="flex flex-wrap items-center gap-2">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama atau isi ucapan..." class="min-h-[42px] rounded-full border border-gold-muted/45 bg-white px-4 text-sm w-60">
        <select name="visibility" class="min-h-[42px] rounded-full border border-gold-muted/45 bg-white px-4 text-sm">
            <option value="">Semua Ucapan</option>
            <option value="approved" @selected($visibility === 'approved')>Ditampilkan</option>
            <option value="hidden" @selected($visibility === 'hidden')>Disembunyikan</option>
        </select>
        <button type="submit" class="min-h-[42px] rounded-full bg-cream border border-gold-muted/45 px-5 text-xs font-semibold text-espresso hover:bg-gold-cream/50 cursor-pointer">Filter</button>
    </form>
</div>

<div class="space-y-4">
    @forelse($wishes as $wish)
        <article class="pendopo-card rounded-3xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-start justify-between gap-4 {{ $wish->is_approved ? '' : 'opacity-75 bg-cream/60' }}">
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2 mb-1.5">
                    <h2 class="font-semibold text-espresso">{{ $wish->name }}</h2>
                    @if($wish->status_label)
                        <span class="rounded-full bg-cream border border-gold-muted/35 px-2.5 py-0.5 text-[10px] font-semibold text-sogan">{{ $wish->status_label }}</span>
                    @endif
                    <span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $wish->is_approved ? 'bg-sage/15 text-forest' : 'bg-sogan/15 text-sogan' }}">
                        {{ $wish->is_approved ? 'Ditampilkan' : 'Disembunyikan' }}
                    </span>
                    <span class="text-[11px] text-brown-soft">{{ $wish->created_at?->format('d M Y H:i') }}</span>
                </div>
                <p class="text-sm leading-relaxed text-espresso/85 whitespace-pre-line break-words">{{ $wish->message }}</p>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <form method="POST" action="{{ route('admin.wishes.toggle', $wish) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="min-h-[38px] rounded-full border border-gold-muted/50 bg-white px-4 text-xs font-semibold text-espresso hover:bg-gold-cream/60 cursor-pointer">
                        {{ $wish->is_approved ? 'Sembunyikan' : 'Tampilkan' }}
                    </button>
                </form>
                <form method="POST" action="{{ route('admin.wishes.destroy', $wish) }}" onsubmit="return confirm('Hapus ucapan ini secara permanen?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="min-h-[38px] rounded-full border border-red-300 bg-red-50 px-4 text-xs font-semibold text-red-700 hover:bg-red-100 cursor-pointer">Hapus</button>
                </form>
            </div>
        </article>
    @empty
        <div class="pendopo-card rounded-3xl p-10 text-center text-sm text-brown-soft">
            Belum ada ucapan yang sesuai filter.
        </div>
    @endforelse
</div>

<div class="mt-5">{{ $wishes->links() }}</div>
@endsection
