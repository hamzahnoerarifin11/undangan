{{-- Editorial Hero Section --}}
@php
    $tz = $setting->timezone ?: 'Asia/Jakarta';
    $mainDate = $setting->primary_event_datetime
        ? $setting->primary_event_datetime->copy()->setTimezone($tz)
        : now($tz)->addDays(30);
    $heroDateText = \App\Support\JavaneseDate::formatFull($mainDate, $setting->show_javanese_pasaran);
    $shortDate = \App\Support\JavaneseDate::formatShort($mainDate);
    $firstEvent = $events->first();
@endphp

<section id="hero" class="relative overflow-hidden bg-ivory pt-20 pb-20 lg:pt-32 lg:pb-28">
    <x-ornament.kawung-pattern id="hero-kawung" opacity="0.045" color="#6D4C3D" />

    <div class="relative z-10 mx-auto max-w-6xl px-5 sm:px-8">
        <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-10">
            {{-- Left / Top Editorial Typography --}}
            <div class="order-2 lg:order-1 lg:col-span-6 text-center lg:text-left reveal">
                <div class="inline-flex items-center gap-3 mb-5">
                    <span class="h-px w-8 bg-gold-muted/70"></span>
                    <span class="text-xs font-semibold uppercase tracking-[0.28em] text-sogan">
                        {{ $setting->cover_subtitle ?: 'Pawiwahan Agung' }}
                    </span>
                    <span class="h-px w-8 bg-gold-muted/70 lg:hidden"></span>
                </div>

                <h2 class="font-serif text-5xl sm:text-6xl xl:text-[68px] font-medium leading-[1.06] text-espresso tracking-tight mb-4">
                    @if($setting->couple_display_order === 'groom_first')
                        {{ $setting->groom_nickname }}
                        <span class="font-script text-gold-muted font-normal px-1 text-5xl sm:text-6xl">&amp;</span>
                        {{ $setting->bride_nickname }}
                    @else
                        {{ $setting->bride_nickname }}
                        <span class="font-script text-gold-muted font-normal px-1 text-5xl sm:text-6xl">&amp;</span>
                        {{ $setting->groom_nickname }}
                    @endif
                </h2>

                <p class="font-serif italic text-xl sm:text-2xl text-sage mb-6">
                    {{ $heroDateText }}
                </p>

                <p class="mx-auto lg:mx-0 max-w-lg text-[15px] leading-relaxed text-espresso/80 mb-8">
                    Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami mengundang Bapak/Ibu/Saudara/i
                    <span class="font-semibold text-forest">{{ $displayGuestName }}</span>
                    untuk menghadiri hari bahagia kami.
                </p>

                <div class="flex flex-wrap items-center justify-center lg:justify-start gap-3.5">
                    <button
                        type="button"
                        @click="scrollToSection('acara')"
                        class="inline-flex min-h-[46px] items-center gap-2.5 rounded-full bg-forest px-7 py-3 text-xs font-semibold uppercase tracking-[0.18em] text-ivory shadow-[0_14px_28px_-14px_rgba(38,62,49,0.65)] transition hover:bg-espresso cursor-pointer"
                    >
                        <span>Lihat Rangkaian Acara</span>
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m0 0l-5-5m5 5l5-5"/>
                        </svg>
                    </button>

                    @if($firstEvent)
                        <a
                            href="{{ route('events.ics', $firstEvent->slug) }}"
                            class="inline-flex min-h-[46px] items-center gap-2 rounded-full border border-gold-muted/70 bg-white/80 px-6 py-3 text-xs font-semibold uppercase tracking-[0.16em] text-espresso transition hover:bg-gold-cream/55"
                        >
                            <svg class="w-4 h-4 text-sogan" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="17" rx="2"/>
                                <path stroke-linecap="round" d="M8 2v4m8-4v4M3 10h18"/>
                            </svg>
                            <span>Simpan Tanggal</span>
                        </a>
                    @endif
                </div>

                {{-- Minimal Numeric Date Stamp --}}
                <div class="mt-10 pt-6 border-t border-gold-muted/30 flex items-center justify-center lg:justify-start gap-6 text-xs uppercase tracking-[0.22em] text-brown-soft">
                    <span class="font-semibold text-espresso">{{ $shortDate }}</span>
                    <span class="h-1 w-1 rounded-full bg-gold-muted"></span>
                    <span>{{ $firstEvent?->venue_name ?? 'Yogyakarta' }}</span>
                </div>
            </div>

            {{-- Right / Arch Portrait Frame --}}
            <div class="order-1 lg:order-2 lg:col-span-6 flex justify-center reveal">
                <div class="relative w-full max-w-[360px] sm:max-w-[420px]">
                    {{-- Offset decorative arch outline --}}
                    <div class="pointer-events-none absolute -inset-3 translate-x-3 translate-y-3 joglo-arch border border-gold-muted/55"></div>

                    {{-- Subtle top Gunungan emblem --}}
                    <div class="pointer-events-none absolute -top-9 left-1/2 -translate-x-1/2 z-20 flex flex-col items-center">
                        <div class="rounded-full bg-ivory px-3 py-1 border border-gold-muted/40 shadow-xs">
                            <span class="font-serif text-sm tracking-[0.2em] text-forest">{{ $setting->monogram_initials }}</span>
                        </div>
                    </div>

                    <div class="relative aspect-[3/4] w-full overflow-hidden joglo-arch border-4 border-white bg-cream shadow-[0_28px_60px_-28px_rgba(59,40,32,0.35)]">
                        <img
                            src="{{ $setting->hero_image_url }}"
                            alt="Potret pernikahan {{ $setting->couple_names }}"
                            class="h-full w-full object-cover object-top"
                            fetchpriority="high"
                        >
                        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-28 bg-gradient-to-t from-espresso/50 via-espresso/15 to-transparent"></div>
                        <div class="absolute inset-x-0 bottom-5 text-center">
                            <p class="font-script text-3xl text-gold-cream drop-shadow-sm">{{ $setting->couple_names }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
