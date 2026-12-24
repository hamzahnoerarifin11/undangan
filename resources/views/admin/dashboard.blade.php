@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('heading', 'Dashboard Undangan')

@section('content')
    <div class="mb-7 flex flex-wrap items-center justify-between gap-4 rounded-3xl bg-forest text-ivory p-6 sm:p-7 relative overflow-hidden">
        <x-ornament.truntum-pattern id="dash-truntum" opacity="0.06" color="#E7CE7B" />
        <div class="relative z-10">
            <p class="text-[11px] uppercase tracking-[0.26em] text-janur/90 mb-1">Ringkasan Aktif</p>
            <h2 class="font-serif text-3xl text-gold-cream">{{ $setting->couple_names }}</h2>
            <p class="text-xs text-ivory/80 mt-1">
                {{ $setting->primary_event_datetime ? \App\Support\JavaneseDate::formatFull($setting->primary_event_datetime->copy()->setTimezone($setting->timezone ?: 'Asia/Jakarta'), $setting->show_javanese_pasaran) : '' }}
            </p>
        </div>
        <div class="relative z-10 flex flex-wrap gap-2.5">
            <a href="{{ route('admin.settings.edit') }}" class="inline-flex min-h-[42px] items-center rounded-full bg-gold-cream px-5 py-2 text-xs font-semibold text-forest hover:bg-janur transition">
                Ubah Data Undangan
            </a>
            <a href="{{ route('admin.guests.index') }}" class="inline-flex min-h-[42px] items-center rounded-full border border-janur/55 bg-ivory/15 px-5 py-2 text-xs font-semibold text-gold-cream hover:bg-ivory/25 transition">
                Tamu &amp; Link WA
            </a>
            <a href="{{ route('admin.rsvps.export') }}" class="inline-flex min-h-[42px] items-center rounded-full border border-janur/50 bg-ivory/10 px-5 py-2 text-xs font-semibold text-ivory hover:bg-ivory/20 transition">
                Ekspor CSV RSVP
            </a>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
        <div class="pendopo-card rounded-2xl p-5">
            <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-brown-soft">Total Tamu</p>
            <p class="font-serif text-3xl font-semibold text-espresso mt-1 tabular-nums">{{ $stats['total_guests'] }}</p>
        </div>
        <div class="pendopo-card rounded-2xl p-5">
            <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-sage">RSVP Hadir</p>
            <p class="font-serif text-3xl font-semibold text-forest mt-1 tabular-nums">{{ $stats['rsvp_hadir'] }}</p>
        </div>
        <div class="pendopo-card rounded-2xl p-5">
            <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-sogan">Tidak Hadir</p>
            <p class="font-serif text-3xl font-semibold text-sogan mt-1 tabular-nums">{{ $stats['rsvp_tidak_hadir'] }}</p>
        </div>
        <div class="pendopo-card rounded-2xl p-5">
            <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-brown-soft">Masih Ragu</p>
            <p class="font-serif text-3xl font-semibold text-espresso mt-1 tabular-nums">{{ $stats['rsvp_ragu'] }}</p>
        </div>
        <div class="rounded-2xl border border-gold-muted/45 bg-gold-cream/45 p-5">
            <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-sogan">Estimasi Pax</p>
            <p class="font-serif text-3xl font-semibold text-espresso mt-1 tabular-nums">{{ $stats['estimated_pax'] }}</p>
        </div>
        <div class="pendopo-card rounded-2xl p-5">
            <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-brown-soft">Total Ucapan</p>
            <p class="font-serif text-3xl font-semibold text-forest mt-1 tabular-nums">{{ $stats['total_wishes'] }}</p>
            @if($stats['hidden_wishes'] > 0)
                <p class="text-[10px] text-sogan mt-1">{{ $stats['hidden_wishes'] }} disembunyikan</p>
            @endif
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        {{-- Recent RSVPs --}}
        <section class="pendopo-card rounded-3xl p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-serif text-2xl font-semibold text-espresso">Konfirmasi RSVP Terbaru</h3>
                <a href="{{ route('admin.rsvps.index') }}" class="text-xs font-semibold text-forest hover:text-sogan">Lihat semua →</a>
            </div>
            <div class="divide-y divide-gold-muted/20">
                @forelse($recentRsvps as $rsvp)
                    <div class="py-3 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-espresso truncate">{{ $rsvp->name }}</p>
                            <p class="text-xs text-brown-soft">{{ $rsvp->guest_count }} pax • {{ $rsvp->created_at?->diffForHumans() }}</p>
                        </div>
                        <span class="shrink-0 rounded-full px-3 py-1 text-[11px] font-semibold border {{ $rsvp->attendance_status === 'hadir' ? 'bg-forest/10 text-forest border-forest/20' : ($rsvp->attendance_status === 'tidak_hadir' ? 'bg-sogan/12 text-sogan border-sogan/25' : 'bg-janur/35 text-espresso border-gold-muted/40') }}">
                            {{ $rsvp->status_label }}
                        </span>
                    </div>
                @empty
                    <p class="py-6 text-sm text-brown-soft text-center">Belum ada konfirmasi RSVP masuk.</p>
                @endforelse
            </div>
        </section>

        {{-- Recent Wishes --}}
        <section class="pendopo-card rounded-3xl p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-serif text-2xl font-semibold text-espresso">Ucapan Terbaru</h3>
                <a href="{{ route('admin.wishes.index') }}" class="text-xs font-semibold text-forest hover:text-sogan">Moderasi →</a>
            </div>
            <div class="divide-y divide-gold-muted/20">
                @forelse($recentWishes as $wish)
                    <div class="py-3">
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <p class="text-sm font-semibold text-espresso truncate">{{ $wish->name }}</p>
                            <span class="text-[10px] font-semibold uppercase tracking-wider {{ $wish->is_approved ? 'text-sage' : 'text-sogan' }}">
                                {{ $wish->is_approved ? 'Tampil' : 'Sembunyi' }}
                            </span>
                        </div>
                        <p class="text-xs text-espresso/80 line-clamp-2">{{ $wish->message }}</p>
                    </div>
                @empty
                    <p class="py-6 text-sm text-brown-soft text-center">Belum ada ucapan yang masuk.</p>
                @endforelse
            </div>
        </section>
    </div>

    {{-- Quick Content Counters --}}
    <div class="mt-6 grid grid-cols-3 gap-4 text-center">
        <a href="{{ route('admin.events.index') }}" class="pendopo-card-cream rounded-2xl p-4 hover:bg-gold-cream/35 transition">
            <p class="font-serif text-2xl font-semibold text-forest">{{ $stats['events_count'] }}</p>
            <p class="text-xs text-sogan">Sesi Acara</p>
        </a>
        <a href="{{ route('admin.stories.index') }}" class="pendopo-card-cream rounded-2xl p-4 hover:bg-gold-cream/35 transition">
            <p class="font-serif text-2xl font-semibold text-forest">{{ $stats['stories_count'] }}</p>
            <p class="text-xs text-sogan">Tahap Kisah</p>
        </a>
        <a href="{{ route('admin.gallery.index') }}" class="pendopo-card-cream rounded-2xl p-4 hover:bg-gold-cream/35 transition">
            <p class="font-serif text-2xl font-semibold text-forest">{{ $stats['gallery_count'] }}</p>
            <p class="text-xs text-sogan">Foto Galeri</p>
        </a>
    </div>
@endsection
