{{-- Closing & Footer --}}
<footer class="relative bg-ivory text-espresso pt-20 pb-28 md:pb-14 overflow-hidden border-t border-gold-muted/30">
    <x-ornament.kawung-pattern id="footer-kawung" opacity="0.04" color="#6D4C3D" />

    <div class="relative z-10 mx-auto max-w-3xl px-6 text-center reveal">
        <x-ornament.gunungan class="w-12 h-16 text-gold-muted mx-auto mb-4" />

        <h2 class="font-script text-5xl sm:text-6xl text-sogan mb-4">
            {{ $setting->closing_greeting ?: 'Matur Nuwun' }}
        </h2>

        @if($setting->closing_message)
            <p class="mx-auto max-w-2xl text-[15px] leading-[1.85] text-espresso/85 mb-8">
                {{ $setting->closing_message }}
            </p>
        @endif

        <x-ornament.janur-divider class="mb-7" />

        <p class="font-serif text-3xl sm:text-4xl font-semibold text-forest mb-4">
            {{ $setting->couple_names }}
        </p>

        @if($setting->closing_families_note)
            <p class="text-xs sm:text-sm leading-relaxed text-brown-soft whitespace-pre-line mb-9">
                {{ $setting->closing_families_note }}
            </p>
        @endif

        <button
            type="button"
            @click="scrollToSection('hero')"
            class="inline-flex min-h-[44px] items-center gap-2 rounded-full border border-gold-muted/60 bg-white px-6 py-2.5 text-xs font-semibold uppercase tracking-[0.16em] text-espresso transition hover:bg-gold-cream/60 cursor-pointer mb-10"
        >
            <svg class="w-4 h-4 text-sogan" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 19V5m0 0l-5 5m5-5l5 5"/>
            </svg>
            <span>Kembali ke Atas</span>
        </button>

        <div class="gold-rule max-w-md mx-auto mb-6"></div>
        <p class="text-[11px] tracking-[0.16em] uppercase text-brown-soft/80">
            Undangan Pernikahan Digital • {{ $setting->couple_names }}
        </p>
    </div>
</footer>

{{-- Desktop Minimal Top Navigation --}}
<nav
    x-cloak
    x-show="!coverOpen"
    x-transition.opacity
    aria-label="Navigasi utama undangan"
    class="hidden md:flex fixed top-4 left-1/2 -translate-x-1/2 z-40 items-center gap-1 whitespace-nowrap rounded-full px-3 py-1.5 nav-glass-light shadow-[0_12px_30px_-14px_rgba(59,40,32,0.28)]"
>
    @php
        $navItems = [
            ['id' => 'hero', 'label' => 'Beranda', 'short' => 'Beranda'],
            ['id' => 'mempelai', 'label' => 'Mempelai', 'short' => 'Mempelai'],
            ['id' => 'acara', 'label' => 'Acara', 'short' => 'Acara'],
            ...($setting->show_gallery && $galleryItems->isNotEmpty() ? [['id' => 'galeri', 'label' => 'Galeri', 'short' => 'Galeri']] : []),
            ['id' => 'rsvp', 'label' => 'RSVP & Ucapan', 'short' => 'RSVP'],
        ];
    @endphp
    <span class="shrink-0 whitespace-nowrap px-3 font-serif text-sm font-semibold tracking-[0.16em] text-forest border-r border-gold-muted/35 mr-1">
        {{ $setting->monogram_initials }}
    </span>
    @foreach($navItems as $item)
        <button
            type="button"
            @click="scrollToSection('{{ $item['id'] }}')"
            class="shrink-0 whitespace-nowrap min-h-[38px] rounded-full px-3.5 lg:px-4 py-1.5 text-xs font-medium tracking-[0.06em] transition cursor-pointer"
            :class="activeSection === '{{ $item['id'] }}' || ('{{ $item['id'] }}' === 'rsvp' && activeSection === 'ucapan')
                ? 'bg-forest text-ivory'
                : 'text-espresso/80 hover:text-forest hover:bg-cream'"
        >
            <span class="lg:hidden">{{ $item['short'] }}</span>
            <span class="hidden lg:inline">{{ $item['label'] }}</span>
        </button>
    @endforeach
</nav>

{{-- Mobile Sticky Bottom Glass Navigation Bar --}}
<nav
    x-cloak
    x-show="!coverOpen"
    x-transition.opacity
    aria-label="Navigasi cepat mobile"
    class="md:hidden fixed inset-x-3 bottom-3 z-40 grid grid-cols-5 items-center rounded-2xl px-1.5 py-1.5 nav-glass-dark text-ivory shadow-[0_16px_38px_-14px_rgba(0,0,0,0.5)]"
>
    <button
        type="button"
        @click="scrollToSection('hero')"
        class="flex min-h-[48px] flex-col items-center justify-center gap-0.5 rounded-xl px-1 transition cursor-pointer"
        :class="activeSection === 'hero' ? 'bg-ivory/15 text-gold-cream' : 'text-ivory/80'"
    >
        <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z"/>
        </svg>
        <span class="text-[10px] font-medium">Beranda</span>
    </button>

    <button
        type="button"
        @click="scrollToSection('mempelai')"
        class="flex min-h-[48px] flex-col items-center justify-center gap-0.5 rounded-xl px-1 transition cursor-pointer"
        :class="activeSection === 'mempelai' ? 'bg-ivory/15 text-gold-cream' : 'text-ivory/80'"
    >
        <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 20.5s-7-4.5-9-9.5A5.2 5.2 0 0112 7a5.2 5.2 0 019 4c-2 5-9 9.5-9 9.5z"/>
        </svg>
        <span class="text-[10px] font-medium">Mempelai</span>
    </button>

    <button
        type="button"
        @click="scrollToSection('acara')"
        class="flex min-h-[48px] flex-col items-center justify-center gap-0.5 rounded-xl px-1 transition cursor-pointer"
        :class="activeSection === 'acara' ? 'bg-ivory/15 text-gold-cream' : 'text-ivory/80'"
    >
        <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
            <rect x="3" y="4" width="18" height="17" rx="2"/>
            <path stroke-linecap="round" d="M8 2v4m8-4v4M3 10h18"/>
        </svg>
        <span class="text-[10px] font-medium">Acara</span>
    </button>

    <button
        type="button"
        @click="scrollToSection('{{ $setting->show_gallery && $galleryItems->isNotEmpty() ? 'galeri' : 'kisah' }}')"
        class="flex min-h-[48px] flex-col items-center justify-center gap-0.5 rounded-xl px-1 transition cursor-pointer"
        :class="activeSection === 'galeri' || activeSection === 'kisah' ? 'bg-ivory/15 text-gold-cream' : 'text-ivory/80'"
    >
        <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
            <rect x="3" y="5" width="18" height="14" rx="2"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 15l5-5 4 4 3-3 6 6"/>
            <circle cx="8.5" cy="9.5" r="1.2" fill="currentColor" stroke="none"/>
        </svg>
        <span class="text-[10px] font-medium">Galeri</span>
    </button>

    <button
        type="button"
        @click="scrollToSection('rsvp')"
        class="flex min-h-[48px] flex-col items-center justify-center gap-0.5 rounded-xl px-1 transition cursor-pointer"
        :class="activeSection === 'rsvp' || activeSection === 'ucapan' ? 'bg-ivory/15 text-gold-cream' : 'text-ivory/80'"
    >
        <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h12a2 2 0 012 2v8a2 2 0 01-2 2h-6l-4 4v-4H6a2 2 0 01-2-2V6z"/>
        </svg>
        <span class="text-[10px] font-medium">RSVP</span>
    </button>
</nav>

{{-- Floating Background Audio Player --}}
@if($setting->resolved_music_url)
    <audio x-ref="bgAudio" src="{{ $setting->resolved_music_url }}" preload="none" loop></audio>

    <button
        x-cloak
        x-show="!coverOpen"
        x-transition.opacity
        type="button"
        @click="toggleAudio()"
        class="fixed right-4 bottom-20 md:bottom-6 md:right-6 z-40 inline-flex h-12 w-12 items-center justify-center rounded-full border border-janur/55 bg-forest text-gold-cream shadow-[0_12px_28px_-10px_rgba(38,62,49,0.7)] transition hover:bg-espresso cursor-pointer"
        :aria-label="isPlaying ? 'Jeda musik latar' : 'Putar musik latar'"
        :title="isPlaying ? 'Jeda musik' : 'Putar musik'"
    >
        <span x-show="isPlaying" class="flex items-end gap-[3px] h-4" aria-hidden="true">
            <span class="audio-wave-bar"></span>
            <span class="audio-wave-bar"></span>
            <span class="audio-wave-bar"></span>
        </span>
        <svg x-show="!isPlaying" class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M8 5.14v13.72a1 1 0 001.52.85l10.6-6.86a1 1 0 000-1.7L9.52 4.29A1 1 0 008 5.14z"/>
        </svg>
    </button>
@endif

{{-- Subtle Toast Notification --}}
<div
    x-cloak
    x-show="toastMessage !== ''"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-y-4"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 translate-y-4"
    class="fixed top-5 right-5 z-[80] max-w-sm rounded-2xl border border-janur/50 bg-forest px-5 py-3.5 text-sm text-ivory shadow-xl"
    role="status"
    aria-live="polite"
>
    <p x-text="toastMessage"></p>
</div>
