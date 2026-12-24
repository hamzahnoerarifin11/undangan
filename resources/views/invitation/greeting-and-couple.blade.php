{{-- Opening Greeting & Philosophical Quote --}}
<section class="relative bg-forest text-ivory py-20 lg:py-24 overflow-hidden">
    <x-ornament.truntum-pattern id="quote-truntum" opacity="0.06" color="#E7CE7B" />

    <div class="relative z-10 mx-auto max-w-3xl px-6 text-center reveal">
        <x-ornament.gunungan class="w-12 h-16 text-janur/80 mx-auto mb-5" />

        @if($setting->opening_greeting)
            <h2 class="font-serif text-2xl sm:text-3xl font-medium text-gold-cream tracking-wide mb-2">
                {{ $setting->opening_greeting }}
            </h2>
        @endif

        @if($setting->opening_subgreeting)
            <p class="font-serif italic text-lg text-ivory/85 mb-6">
                {{ $setting->opening_subgreeting }}
            </p>
        @endif

        @if($setting->opening_message)
            <p class="mx-auto max-w-2xl text-[15px] leading-[1.85] text-ivory/88 mb-10">
                {{ $setting->opening_message }}
            </p>
        @endif

        <x-ornament.janur-divider tone="light" class="mb-9" />

        @if($setting->quote_text)
            <blockquote class="mx-auto max-w-2xl">
                <p class="font-serif italic text-xl sm:text-2xl leading-relaxed text-gold-cream/95 mb-4">
                    {{ $setting->quote_text }}
                </p>
                @if($setting->quote_source)
                    <cite class="not-italic text-xs font-semibold uppercase tracking-[0.26em] text-janur/90">
                        — {{ $setting->quote_source }} —
                    </cite>
                @endif
            </blockquote>
        @endif
    </div>
</section>

{{-- Couple Profiles Section --}}
<section id="mempelai" class="relative py-20 lg:py-28 bg-ivory overflow-hidden scroll-mt-16">
    <div class="relative z-10 mx-auto max-w-6xl px-5 sm:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16 reveal">
            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-sogan mb-3">
                Assalamu’alaikum • Sugeng Rawuh
            </p>
            <h2 class="font-serif text-4xl sm:text-5xl font-medium text-espresso mb-4">
                Mempelai yang Berbahagia
            </h2>
            <x-ornament.janur-divider />
        </div>

        <div class="grid items-stretch gap-10 lg:grid-cols-11 lg:gap-6">
            @foreach($orderedProfiles as $idx => $profile)
                @if($idx === 1)
                    {{-- Center calligraphic ampersand --}}
                    <div class="lg:col-span-1 flex items-center justify-center reveal" aria-hidden="true">
                        <div class="flex lg:flex-col items-center gap-4">
                            <span class="h-px w-14 lg:h-16 lg:w-px bg-gold-muted/50"></span>
                            <span class="font-script text-6xl text-gold-muted leading-none">&amp;</span>
                            <span class="h-px w-14 lg:h-16 lg:w-px bg-gold-muted/50"></span>
                        </div>
                    </div>
                @endif

                <article class="lg:col-span-5 pendopo-card rounded-3xl p-7 sm:p-9 text-center flex flex-col items-center justify-between reveal relative overflow-hidden">
                    <x-ornament.corner-ornament class="pointer-events-none absolute top-4 left-4 w-7 h-7 text-gold-muted/45" />
                    <x-ornament.corner-ornament class="pointer-events-none absolute top-4 right-4 w-7 h-7 text-gold-muted/45 rotate-90" />

                    <div class="w-full flex flex-col items-center">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.26em] text-sage mb-5">
                            {{ $profile['role'] }}
                        </p>

                        <div class="relative mb-7">
                            <div class="pointer-events-none absolute -inset-2 joglo-arch border border-gold-muted/45"></div>
                            <div class="relative w-52 h-64 sm:w-56 sm:h-72 overflow-hidden joglo-arch bg-cream shadow-md">
                                <img
                                    src="{{ $profile['photo'] }}"
                                    alt="{{ $profile['full_name'] }}"
                                    class="h-full w-full object-cover object-top"
                                    loading="lazy"
                                >
                            </div>
                        </div>

                        <h3 class="font-script text-4xl sm:text-[42px] text-sogan leading-tight mb-1">
                            {{ $profile['nickname'] }}
                        </h3>

                        <p class="font-serif text-2xl font-semibold text-espresso leading-snug mb-3">
                            {{ $profile['full_name'] }}@if($profile['title']), <span class="text-xl font-medium">{{ $profile['title'] }}</span>@endif
                        </p>

                        <div class="gold-rule w-24 mb-4"></div>

                        <p class="text-xs font-medium uppercase tracking-[0.14em] text-brown-soft mb-1">
                            {{ $profile['child_order'] ?: 'Buah hati dari' }}
                        </p>
                        <p class="text-[15px] font-medium text-espresso/90 leading-relaxed mb-4">
                            {{ $profile['father'] }}<br>
                            <span class="text-brown-soft">&amp;</span> {{ $profile['mother'] }}
                        </p>

                        @if($profile['bio'])
                            <p class="text-sm leading-relaxed text-espresso/75 max-w-xs mb-5">
                                {{ $profile['bio'] }}
                            </p>
                        @endif
                    </div>

                    @if($profile['instagram'])
                        <a
                            href="{{ $profile['instagram'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex min-h-[42px] items-center gap-2 rounded-full border border-gold-muted/50 bg-ivory px-4 py-2 text-xs font-medium text-espresso transition hover:bg-gold-cream/60"
                        >
                            <svg class="w-4 h-4 text-sogan" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="5"/>
                                <circle cx="12" cy="12" r="4"/>
                                <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>
                            </svg>
                            <span>{{ $profile['instagram_handle'] ?: 'Instagram' }}</span>
                        </a>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- Real-Time Countdown Timer --}}
<section class="relative bg-espresso text-ivory py-16 lg:py-20 overflow-hidden">
    <x-ornament.kawung-pattern id="countdown-kawung" opacity="0.055" color="#F5E7B2" />

    <div class="relative z-10 mx-auto max-w-4xl px-5 sm:px-8 text-center reveal">
        <p class="text-xs font-semibold uppercase tracking-[0.28em] text-janur/90 mb-2" x-text="countdownLabel">
            Menuju Hari Bahagia
        </p>
        <h2 class="font-serif text-3xl sm:text-4xl font-medium text-ivory mb-8">
            Hitung Mundur Menuju Akad
        </h2>

        <template x-if="countdownMode === 'counting'">
            <div class="grid grid-cols-4 gap-3 sm:gap-5 max-w-2xl mx-auto" aria-live="polite">
                <div class="rounded-2xl border border-janur/30 bg-ivory/8 py-5 px-2 sm:py-6 sm:px-4 backdrop-blur-xs">
                    <div class="font-serif text-3xl sm:text-5xl font-semibold text-gold-cream tabular-nums" x-text="days">00</div>
                    <div class="mt-1 text-[10px] sm:text-xs uppercase tracking-[0.22em] text-ivory/80">Hari</div>
                </div>
                <div class="rounded-2xl border border-janur/30 bg-ivory/8 py-5 px-2 sm:py-6 sm:px-4 backdrop-blur-xs">
                    <div class="font-serif text-3xl sm:text-5xl font-semibold text-gold-cream tabular-nums" x-text="hours">00</div>
                    <div class="mt-1 text-[10px] sm:text-xs uppercase tracking-[0.22em] text-ivory/80">Jam</div>
                </div>
                <div class="rounded-2xl border border-janur/30 bg-ivory/8 py-5 px-2 sm:py-6 sm:px-4 backdrop-blur-xs">
                    <div class="font-serif text-3xl sm:text-5xl font-semibold text-gold-cream tabular-nums" x-text="minutes">00</div>
                    <div class="mt-1 text-[10px] sm:text-xs uppercase tracking-[0.22em] text-ivory/80">Menit</div>
                </div>
                <div class="rounded-2xl border border-janur/30 bg-ivory/8 py-5 px-2 sm:py-6 sm:px-4 backdrop-blur-xs">
                    <div class="font-serif text-3xl sm:text-5xl font-semibold text-gold-cream tabular-nums" x-text="seconds">00</div>
                    <div class="mt-1 text-[10px] sm:text-xs uppercase tracking-[0.22em] text-ivory/80">Detik</div>
                </div>
            </div>
        </template>

        <template x-if="countdownMode === 'today'">
            <div class="mx-auto max-w-xl rounded-2xl border border-janur/40 bg-ivory/10 px-6 py-7">
                <p class="font-serif text-2xl sm:text-3xl text-gold-cream mb-2">Alhamdulillah, Hari Bahagia Telah Tiba</p>
                <p class="text-sm text-ivory/85">Kami menantikan kehadiran dan doa restu Bapak/Ibu/Saudara/i di pendopo acara.</p>
            </div>
        </template>

        <template x-if="countdownMode === 'passed'">
            <div class="mx-auto max-w-xl rounded-2xl border border-janur/40 bg-ivory/10 px-6 py-7">
                <p class="font-serif text-2xl sm:text-3xl text-gold-cream mb-2">Matur Nuwun atas Doa &amp; Kehadiran Anda</p>
                <p class="text-sm text-ivory/85">Rangkaian acara pernikahan telah berlangsung dengan penuh khidmat dan kebahagiaan.</p>
            </div>
        </template>

        <p class="mt-6 text-xs tracking-[0.14em] text-ivory/75">
            @if($setting->primary_event_datetime)
                {{ \App\Support\JavaneseDate::formatFull($setting->primary_event_datetime->copy()->setTimezone($setting->timezone ?: 'Asia/Jakarta'), $setting->show_javanese_pasaran) }}
                • {{ $setting->primary_event_datetime->copy()->setTimezone($setting->timezone ?: 'Asia/Jakarta')->format('H:i') }} {{ $setting->timezone_label }}
            @endif
        </p>
    </div>
</section>
