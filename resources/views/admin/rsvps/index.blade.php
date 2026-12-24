@extends('layouts.admin')

@section('title', 'Data RSVP')
@section('heading', 'Data Konfirmasi Kehadiran (RSVP)')

@section('content')
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
    <div class="pendopo-card rounded-2xl p-4"><p class="text-[11px] uppercase tracking-wider text-sage font-semibold">Hadir</p><p class="font-serif text-3xl text-forest font-semibold">{{ $summary['hadir'] }}</p></div>
    <div class="pendopo-card rounded-2xl p-4"><p class="text-[11px] uppercase tracking-wider text-sogan font-semibold">Tidak Hadir</p><p class="font-serif text-3xl text-sogan font-semibold">{{ $summary['tidak_hadir'] }}</p></div>
    <div class="pendopo-card rounded-2xl p-4"><p class="text-[11px] uppercase tracking-wider text-brown-soft font-semibold">Masih Ragu</p><p class="font-serif text-3xl text-espresso font-semibold">{{ $summary['ragu'] }}</p></div>
    <div class="rounded-2xl border border-gold-muted/45 bg-gold-cream/45 p-4"><p class="text-[11px] uppercase tracking-wider text-sogan font-semibold">Estimasi Pax</p><p class="font-serif text-3xl text-espresso font-semibold">{{ $summary['pax'] }}</p></div>
</div>

<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" action="{{ route('admin.rsvps.index') }}" class="flex flex-wrap items-center gap-2">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama, WA, ucapan..." class="min-h-[42px] rounded-full border border-gold-muted/45 bg-white px-4 text-sm w-60">
        <select name="status" class="min-h-[42px] rounded-full border border-gold-muted/45 bg-white px-4 text-sm">
            <option value="">Semua Status</option>
            <option value="hadir" @selected($status === 'hadir')>Hadir</option>
            <option value="ragu" @selected($status === 'ragu')>Masih Ragu</option>
            <option value="tidak_hadir" @selected($status === 'tidak_hadir')>Tidak Hadir</option>
        </select>
        <button type="submit" class="min-h-[42px] rounded-full bg-cream border border-gold-muted/45 px-5 text-xs font-semibold text-espresso hover:bg-gold-cream/50 cursor-pointer">Filter</button>
    </form>

    <a href="{{ route('admin.rsvps.export', array_filter(['status' => $status])) }}" class="inline-flex min-h-[42px] items-center rounded-full bg-forest px-5 text-xs font-semibold uppercase tracking-[0.12em] text-ivory hover:bg-espresso">
        Ekspor CSV RSVP
    </a>
</div>

<div class="pendopo-card rounded-3xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-cream/80 border-b border-gold-muted/25 text-[11px] uppercase tracking-wider text-sogan">
                <tr>
                    <th class="px-5 py-3.5">Nama</th>
                    <th class="px-4 py-3.5">WhatsApp</th>
                    <th class="px-4 py-3.5">Status</th>
                    <th class="px-4 py-3.5">Pax</th>
                    <th class="px-4 py-3.5">Ucapan</th>
                    <th class="px-4 py-3.5">Waktu</th>
                    <th class="px-4 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gold-muted/15">
                @forelse($rsvps as $rsvp)
                    <tr class="hover:bg-ivory/70">
                        <td class="px-5 py-4 font-semibold text-espresso">{{ $rsvp->name }}</td>
                        <td class="px-4 py-4 text-xs text-espresso/80">{{ $rsvp->phone ?: '—' }}</td>
                        <td class="px-4 py-4">
                            <span class="rounded-full border px-3 py-1 text-[11px] font-semibold {{ $rsvp->attendance_status === 'hadir' ? 'bg-forest/10 text-forest border-forest/20' : ($rsvp->attendance_status === 'tidak_hadir' ? 'bg-sogan/12 text-sogan border-sogan/25' : 'bg-janur/35 text-espresso border-gold-muted/40') }}">
                                {{ $rsvp->status_label }}
                            </span>
                        </td>
                        <td class="px-4 py-4 text-xs font-medium text-espresso">{{ $rsvp->guest_count }}</td>
                        <td class="px-4 py-4 text-xs text-espresso/80 max-w-xs">{{ $rsvp->message ? \Illuminate\Support\Str::limit($rsvp->message, 100) : '—' }}</td>
                        <td class="px-4 py-4 text-xs text-brown-soft whitespace-nowrap">{{ $rsvp->created_at?->format('d M Y H:i') }}</td>
                        <td class="px-4 py-4 text-right">
                            <form method="POST" action="{{ route('admin.rsvps.destroy', $rsvp) }}" onsubmit="return confirm('Hapus data RSVP ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-red-700 hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-sm text-brown-soft">Belum ada data RSVP.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-5">{{ $rsvps->links() }}</div>
@endsection
