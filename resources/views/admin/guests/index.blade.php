@extends('layouts.admin')

@section('title', 'Daftar Tamu & Generator Link')
@section('heading', 'Daftar Tamu & Link Undangan')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" action="{{ route('admin.guests.index') }}" class="flex flex-wrap items-center gap-2">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama atau WA..." class="min-h-[42px] rounded-full border border-gold-muted/45 bg-white px-4 text-sm w-56">
        <select name="category" class="min-h-[42px] rounded-full border border-gold-muted/45 bg-white px-4 text-sm">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        <button type="submit" class="min-h-[42px] rounded-full bg-cream border border-gold-muted/45 px-5 text-xs font-semibold text-espresso hover:bg-gold-cream/50 cursor-pointer">Filter</button>
    </form>

    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.guests.export') }}" class="inline-flex min-h-[42px] items-center rounded-full border border-forest/35 bg-white px-5 text-xs font-semibold text-forest hover:bg-cream">
            Ekspor CSV Tamu
        </a>
        <a href="{{ route('admin.guests.create') }}" class="inline-flex min-h-[42px] items-center rounded-full bg-forest px-5 text-xs font-semibold uppercase tracking-[0.12em] text-ivory hover:bg-espresso">
            + Tambah Tamu
        </a>
    </div>
</div>

<div class="pendopo-card rounded-3xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-cream/80 border-b border-gold-muted/25 text-[11px] uppercase tracking-wider text-sogan">
                <tr>
                    <th class="px-5 py-3.5">Nama Tamu</th>
                    <th class="px-4 py-3.5">Kategori</th>
                    <th class="px-4 py-3.5">WhatsApp</th>
                    <th class="px-4 py-3.5">Batas Pax</th>
                    <th class="px-4 py-3.5">Tindakan Link &amp; WA</th>
                    <th class="px-4 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gold-muted/15">
                @forelse($guests as $guest)
                    @php
                        $inviteUrl = $guest->invitationUrl();
                        $waUrl = $guest->whatsappUrl($setting);
                    @endphp
                    <tr class="hover:bg-ivory/70">
                        <td class="px-5 py-4">
                            <p class="font-semibold text-espresso">{{ $guest->name }}</p>
                            @if($guest->invitation_sent_at)
                                <span class="text-[10px] font-medium text-sage">✓ Ditandai terkirim {{ $guest->invitation_sent_at->format('d M Y') }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-4">
                            <span class="rounded-full bg-cream border border-gold-muted/30 px-2.5 py-0.5 text-[11px] font-medium text-espresso">{{ $guest->category }}</span>
                        </td>
                        <td class="px-4 py-4 text-xs text-espresso/80">{{ $guest->phone ?: '—' }}</td>
                        <td class="px-4 py-4 text-xs text-espresso/80">{{ $guest->max_pax ?? $setting->rsvp_max_pax }} org</td>
                        <td class="px-4 py-4">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <button
                                    type="button"
                                    data-copy-url="{{ $inviteUrl }}"
                                    onclick="window.copyTextToClipboard(this.dataset.copyUrl, this)"
                                    class="min-h-[34px] rounded-full border border-gold-muted/50 bg-white px-3 text-[11px] font-semibold text-espresso hover:bg-gold-cream/60 cursor-pointer"
                                >
                                    Salin Link
                                </button>
                                <a href="{{ $inviteUrl }}" target="_blank" rel="noopener" class="inline-flex min-h-[34px] items-center rounded-full border border-sage/40 bg-cream/60 px-3 text-[11px] font-semibold text-forest hover:bg-sage/15">
                                    Pratinjau
                                </a>
                                @if($waUrl)
                                    <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-[34px] items-center rounded-full bg-forest px-3 text-[11px] font-semibold text-gold-cream hover:bg-espresso">
                                        Kirim WA
                                    </a>
                                @endif
                                @if(!$guest->invitation_sent_at)
                                    <form method="POST" action="{{ route('admin.guests.mark-sent', $guest) }}">
                                        @csrf
                                        <button type="submit" class="min-h-[34px] rounded-full border border-gold-muted/35 px-2.5 text-[10px] font-medium text-brown-soft hover:text-forest cursor-pointer">Tandai Terkirim</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.guests.edit', $guest) }}" class="text-xs font-semibold text-sogan hover:text-forest">Ubah</a>
                                <form method="POST" action="{{ route('admin.guests.destroy', $guest) }}" onsubmit="return confirm('Hapus tamu ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-700 hover:underline cursor-pointer">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-sm text-brown-soft">Belum ada tamu yang terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-5">{{ $guests->links() }}</div>
@endsection
