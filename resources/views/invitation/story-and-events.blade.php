{{-- Love Story Timeline (Optional Section) --}}
@if($setting->show_love_story && $loveStories->isNotEmpty())
<section id="kisah" class="relative py-20 lg:py-28 bg-cream/70 overflow-hidden scroll-mt-16">
    <div class="relative z-10 mx-auto max-w-5xl px-5 sm:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16 reveal">
            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-sage mb-3">
                Perjalanan Kami
            </p>
            <h2 class="font-serif text-4xl sm:text-5xl font-medium text-espresso mb-4">
                Kisah Cinta
            </h2>
            <x-ornament.janur-divider />
        </div>

        <div class="relative">
            {{-- Vertical gold timeline rail --}}
            <div class="pointer-events-none absolute left-5 md:left-1/2 top-2 bottom-2 w-px md:-translate-x-1/2 bg-gradient-to-b from-transparent via-gold-muted/65 to-transparent"></div>

            <div class="space-y-12">
                @foreach($loveStories as $index => $story)
                    @php $isEven = $index % 2 === 0; @endphp
                    <article class="relative grid md:grid-cols-2 gap-6 md:gap-10 items-center reveal">
                        {{-- Timeline Node --}}
                        <span class="pointer-events-none absolute left-5 md:left-1/2 top-6 -translate-x-1/2 flex h-4 w-4 items-center justify-center rounded-full border-2 border-gold-muted bg-ivory shadow-xs z-10">
                            <span class="h-1.5 w-1.5 rounded-full bg-forest"></span>
                        </span>

                        {{-- Card Side --}}
                        <div class="pl-12 md:pl-0 {{ $isEven ? 'md:pr-8 md:text-right' : 'md:order-2 md:pl-8 md:text-left' }}">
                            <div class="pendopo-card rounded-2xl p-6 sm:p-7">
                                <span class="inline-block rounded-full bg-gold-cream/70 border border-gold-muted/40 px-3.5 py-1 text-[11px] font-semibold uppercase tracking-[0.18em] text-espresso mb-3">
                                    {{ $story->period_label }}
                                </span>
                                <h3 class="font-serif text-2xl sm:text-[26px] font-semibold text-espresso leading-snug mb-2.5">
                                    {{ $story->title }}
                                </h3>
                                <p class="text-sm leading-[1.8] text-espresso/80">
                                    {{ $story->story }}
                                </p>
                            </div>
                        </div>

                        {{-- Optional Photo Side --}}
                        <div class="pl-12 md:pl-0 {{ $isEven ? 'md:pl-8' : 'md:order-1 md:pr-8' }}">
                            @if($story->image_url)
                                <div class="overflow-hidden rounded-2xl border border-gold-muted/35 bg-white shadow-sm aspect-[4/3]">
                                    <img
                                        src="{{ $story->image_url }}"
                                        alt="{{ $story->title }}"
                                        class="h-full w-full object-cover transition duration-700 hover:scale-[1.03]"
                                        loading="lazy"
                                    >
                                </div>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

{{-- Rangkaian Acara Section --}}
@php $tz = $setting->timezone ?: 'Asia/Jakarta'; @endphp
<section id="acara" class="relative py-20 lg:py-28 bg-ivory overflow-hidden scroll-mt-16">
    <x-ornament.kawung-pattern id="events-kawung" opacity="0.04" color="#4B6B54" />

    <div class="relative z-10 mx-auto max-w-6xl px-5 sm:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16 reveal">
            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-sogan mb-3">
                Waktu &amp; Tempat
            </p>
            <h2 class="font-serif text-4xl sm:text-5xl font-medium text-espresso mb-4">
                Rangkaian Acara
            </h2>
            <x-ornament.janur-divider class="mb-5" />
            <p class="text-[15px] text-espresso/75 leading-relaxed">
                Dengan segala kerendahan hati, kami mengharapkan kehadiran Bapak/Ibu/Saudara/i pada rangkaian prosesi berikut.
            </p>
        </div>

        <div class="grid gap-7 {{ $events->count() >= 3 ? 'lg:grid-cols-3' : ($events->count() === 2 ? 'md:grid-cols-2 max-w-4xl mx-auto' : 'max-w-xl mx-auto') }}">
            @foreach($events as $event)
                @php
                    $eventDateLabel = \App\Support\JavaneseDate::formatFull($event->event_date, $setting->show_javanese_pasaran);
                    $timeRange = $event->formattedTimeRange($tz);
                @endphp
                <article class="pendopo-card rounded-3xl p-7 sm:p-8 flex flex-col justify-between text-center relative overflow-hidden reveal">
                    {{-- Subtle Top Arch Accent --}}
                    <div class="pointer-events-none absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-forest via-gold-muted to-forest"></div>

                    <div>
                        <div class="mx-auto mb-5 flex h-12 w-12 items-center justify-center rounded-full border border-gold-muted/50 bg-ivory text-forest">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="17" rx="2"/>
                                <path stroke-linecap="round" d="M8 2v4m8-4v4M3 10h18"/>
                            </svg>
                        </div>

                        <h3 class="font-serif text-3xl font-semibold text-espresso leading-tight mb-3">
                            {{ $event->title }}
                        </h3>

                        <div class="gold-rule w-20 mb-5"></div>

                        <p class="font-serif text-lg font-medium text-forest mb-1">
                            {{ $eventDateLabel }}
                        </p>
                        <p class="inline-flex items-center gap-1.5 rounded-full bg-cream px-4 py-1 text-xs font-semibold tracking-[0.08em] text-sogan mb-5">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" d="M12 7v5l3 2"/>
                            </svg>
                            <span>{{ $timeRange }}</span>
                        </p>

                        <h4 class="text-[15px] font-semibold text-espresso mb-1.5">
                            {{ $event->venue_name }}
                        </h4>
                        <p class="text-sm leading-relaxed text-espresso/75 mb-4">
                            {{ $event->address }}
                        </p>

                        @if($event->description)
                            <p class="text-xs leading-relaxed text-brown-soft italic mb-6">
                                {{ $event->description }}
                            </p>
                        @endif
                    </div>

                    <div class="flex flex-col gap-2.5 pt-4 border-t border-gold-muted/25">
                        @if($event->safe_maps_url)
                            <a
                                href="{{ $event->safe_maps_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-full bg-forest px-5 py-2.5 text-xs font-semibold uppercase tracking-[0.14em] text-ivory transition hover:bg-espresso"
                            >
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-5.686-7-11a7 7 0 1114 0c0 5.314-7 11-7 11z"/>
                                    <circle cx="12" cy="10" r="2.5"/>
                                </svg>
                                <span>Buka Google Maps</span>
                            </a>
                        @endif

                        <div class="grid grid-cols-2 gap-2">
                            <a
                                href="{{ $event->googleCalendarUrl($setting->couple_names, $tz) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full border border-gold-muted/60 bg-white px-3 py-2 text-[11px] font-semibold text-espresso transition hover:bg-gold-cream/55"
                            >
                                <svg class="w-3.5 h-3.5 text-sogan shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" d="M12 5v14M5 12h14"/>
                                </svg>
                                <span>Google Calendar</span>
                            </a>

                            <a
                                href="{{ route('events.ics', $event->slug) }}"
                                class="inline-flex min-h-[42px] items-center justify-center gap-1.5 rounded-full border border-sage/40 bg-cream/70 px-3 py-2 text-[11px] font-semibold text-forest transition hover:bg-sage/15"
                            >
                                <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v12m0 0l-4-4m4 4l4-4M5 20h14"/>
                                </svg>
                                <span>Unduh .ics</span>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
