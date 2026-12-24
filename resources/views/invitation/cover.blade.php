{{-- Opening Gate / Fullscreen Cover --}}
@php
    $tz = $setting->timezone ?: 'Asia/Jakarta';
    $mainDate = $setting->primary_event_datetime
        ? $setting->primary_event_datetime->copy()->setTimezone($tz)
        : now($tz)->addDays(30);
    $coverDateText = \App\Support\JavaneseDate::formatFull($mainDate, $setting->show_javanese_pasaran);
@endphp

<div
    class="cover-gate fixed inset-0 z-50 flex flex-col items-center justify-center bg-forest text-ivory px-6 py-10 overflow-y-auto"
    :class="{ 'is-opened': !coverOpen }"
    role="dialog"
    aria-modal="true"
    aria-label="Sampul Undangan Pernikahan {{ $setting->couple_names }}"
    :aria-hidden="(!coverOpen).toString()"
>
    {{-- Low-opacity Batik Kawung & Radial Warm Vignette --}}
    <x-ornament.kawung-pattern id="cover-kawung" opacity="0.065" color="#E7CE7B" />
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_50%_35%,rgba(196,164,83,0.14)_0%,rgba(38,62,49,0.2)_45%,rgba(22,38,29,0.72)_100%)]"></div>

    {{-- Subtle Corner Accents --}}
    <x-ornament.corner-ornament class="pointer-events-none absolute top-5 left-5 w-9 h-9 text-janur/35" />
    <x-ornament.corner-ornament class="pointer-events-none absolute top-5 right-5 w-9 h-9 text-janur/35 rotate-90" />
    <x-ornament.corner-ornament class="pointer-events-none absolute bottom-5 left-5 w-9 h-9 text-janur/35 -rotate-90" />
    <x-ornament.corner-ornament class="pointer-events-none absolute bottom-5 right-5 w-9 h-9 text-janur/35 rotate-180" />

    <div class="relative z-10 flex w-full max-w-md flex-col items-center text-center">
        {{-- Silhouette Gunungan --}}
        <x-ornament.gunungan class="w-14 h-20 text-janur/80 mb-3" />

        <p class="text-[11px] font-medium uppercase tracking-[0.34em] text-gold-cream/90 mb-3">
            {{ $setting->cover_subtitle ?: 'Pawiwahan Agung' }}
        </p>

        {{-- Monogram Crest --}}
        <x-ornament.monogram :initials="$setting->monogram_initials" tone="light" size="md" class="mb-4" />

        {{-- Couple Names --}}
        <h1 class="font-script text-5xl sm:text-6xl text-gold-cream leading-tight tracking-wide mb-2">
            {{ $setting->couple_names }}
        </h1>

        <p class="font-serif text-base sm:text-lg tracking-[0.12em] text-ivory/90 mb-5">
            {{ $coverDateText }}
        </p>

        <x-ornament.janur-divider tone="light" class="mb-7" />

        {{-- Personalized Recipient Card --}}
        <div class="w-full rounded-2xl border border-janur/30 bg-ivory/8 px-6 py-5 backdrop-blur-xs mb-7">
            <p class="text-xs uppercase tracking-[0.22em] text-gold-cream/80 mb-1.5">
                Kepada Yth. Bapak/Ibu/Saudara/i
            </p>
            <p class="font-serif text-2xl sm:text-[26px] font-medium text-ivory leading-snug break-words" data-testid="cover-guest-name">
                {{ $displayGuestName }}
            </p>
            <p class="text-[11px] text-ivory/75 mt-2">
                Mohon maaf apabila terdapat kekeliruan penulisan nama atau gelar.
            </p>
        </div>

        {{-- Open CTA --}}
        <button
            type="button"
            @click="openInvitation()"
            class="group inline-flex min-h-[48px] items-center justify-center gap-3 rounded-full border border-janur/80 bg-gold-cream px-8 py-3.5 text-sm font-semibold tracking-[0.14em] uppercase text-forest shadow-[0_14px_34px_-14px_rgba(0,0,0,0.45)] transition duration-300 hover:bg-janur hover:-translate-y-0.5 cursor-pointer"
        >
            <svg class="w-4 h-4 transition-transform duration-300 group-hover:scale-110" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8.5l8.1 5.4a1.6 1.6 0 001.8 0L21 8.5M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <span>Buka Undangan</span>
        </button>

        <p class="mt-4 text-[11px] tracking-[0.08em] text-ivory/65">
            Ketuk tombol di atas untuk membuka undangan &amp; alunan gending lembut
        </p>
    </div>
</div>
