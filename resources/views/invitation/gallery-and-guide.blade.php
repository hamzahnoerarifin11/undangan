{{-- Gallery Section & Optional YouTube Video --}}
@if(($setting->show_gallery && $galleryItems->isNotEmpty()) || ($setting->show_video && $setting->youtube_embed_url))
<section id="galeri" class="relative py-20 lg:py-28 bg-cream/65 overflow-hidden scroll-mt-16">
    <div class="relative z-10 mx-auto max-w-6xl px-5 sm:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14 reveal">
            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-sage mb-3">
                Potret Kebersamaan
            </p>
            <h2 class="font-serif text-4xl sm:text-5xl font-medium text-espresso mb-4">
                Galeri Momen
            </h2>
            <x-ornament.janur-divider class="mb-4" />
            <p class="text-sm text-espresso/75">
                Ketuk foto untuk memperbesar dan menikmati setiap bingkai cerita kami.
            </p>
        </div>

        @if($setting->show_gallery && $galleryItems->isNotEmpty())
            {{-- Responsive Masonry / Editorial Columns --}}
            <div class="columns-2 md:columns-3 gap-4 sm:gap-5 space-y-4 sm:space-y-5">
                @foreach($galleryItems as $index => $item)
                    <button
                        type="button"
                        @click="openLightbox({{ $index }})"
                        class="group relative block w-full break-inside-avoid overflow-hidden rounded-2xl border border-gold-muted/35 bg-white text-left shadow-sm transition duration-500 hover:shadow-lg cursor-pointer reveal"
                        aria-label="Perbesar foto {{ $item->title ?: ('Galeri ' . ($index + 1)) }}"
                    >
                        <img
                            src="{{ $item->image_url }}"
                            alt="{{ $item->title ?: ('Foto prewedding ' . $setting->couple_names) }}"
                            class="w-full h-auto object-cover transition duration-700 ease-out group-hover:scale-[1.04]"
                            loading="lazy"
                        >
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-espresso/65 via-transparent to-transparent opacity-0 transition duration-300 group-hover:opacity-100"></div>
                        @if($item->title)
                            <div class="pointer-events-none absolute inset-x-0 bottom-0 p-4 translate-y-2 opacity-0 transition duration-300 group-hover:translate-y-0 group-hover:opacity-100">
                                <p class="font-serif text-lg text-gold-cream leading-tight">{{ $item->title }}</p>
                            </div>
                        @endif
                    </button>
                @endforeach
            </div>
        @endif

        @if($setting->show_video && $setting->youtube_embed_url)
            <div class="mt-14 max-w-3xl mx-auto reveal">
                <div class="overflow-hidden rounded-3xl border border-gold-muted/40 bg-forest shadow-lg p-2 sm:p-3">
                    <div class="relative aspect-video w-full overflow-hidden rounded-2xl bg-espresso">
                        <iframe
                            src="{{ $setting->youtube_embed_url }}"
                            title="Video Prewedding {{ $setting->couple_names }}"
                            class="h-full w-full"
                            loading="lazy"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen
                        ></iframe>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
@endif

{{-- Lightbox Modal (Interactive: Prev/Next, Keyboard, Mobile Swipe) --}}
<div
    x-cloak
    x-show="lightboxOpen"
    x-transition:enter="transition ease-out duration-250"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    @touchstart.passive="onTouchStart($event)"
    @touchend.passive="onTouchEnd($event)"
    @click.self="closeLightbox()"
    class="fixed inset-0 z-[70] flex flex-col items-center justify-center bg-espresso/95 px-4 py-6 backdrop-blur-md"
    role="dialog"
    aria-modal="true"
    aria-label="Pratinjau foto galeri"
>
    {{-- Top Bar --}}
    <div class="absolute inset-x-0 top-0 flex items-center justify-between px-5 py-4 z-20">
        <span class="text-xs font-medium tracking-[0.2em] text-gold-cream/90" x-text="(lightboxIndex + 1) + ' / ' + gallery.length"></span>
        <button
            type="button"
            @click="closeLightbox()"
            class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-janur/40 bg-forest/70 text-ivory transition hover:bg-forest cursor-pointer"
            aria-label="Tutup pratinjau galeri"
        >
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18"/>
            </svg>
        </button>
    </div>

    {{-- Prev Button --}}
    <button
        type="button"
        @click.stop="prevPhoto()"
        class="absolute left-3 sm:left-6 top-1/2 -translate-y-1/2 z-20 inline-flex h-11 w-11 items-center justify-center rounded-full border border-janur/40 bg-forest/75 text-ivory transition hover:bg-forest cursor-pointer"
        aria-label="Foto sebelumnya"
    >
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 6l-6 6 6 6"/>
        </svg>
    </button>

    {{-- Image Frame --}}
    <div class="relative max-w-4xl w-full flex flex-col items-center justify-center px-10 sm:px-16" @click.self="closeLightbox()">
        <template x-if="activePhoto">
            <figure class="flex flex-col items-center">
                <img
                    :src="activePhoto.src"
                    :alt="activePhoto.title || 'Foto galeri'"
                    class="max-h-[72vh] w-auto max-w-full rounded-2xl border border-janur/30 object-contain shadow-2xl"
                >
                <figcaption class="mt-4 text-center max-w-xl">
                    <p class="font-serif text-xl sm:text-2xl text-gold-cream" x-text="activePhoto.title"></p>
                    <p class="mt-1 text-sm text-ivory/80" x-show="activePhoto.caption" x-text="activePhoto.caption"></p>
                </figcaption>
            </figure>
        </template>
    </div>

    {{-- Next Button --}}
    <button
        type="button"
        @click.stop="nextPhoto()"
        class="absolute right-3 sm:right-6 top-1/2 -translate-y-1/2 z-20 inline-flex h-11 w-11 items-center justify-center rounded-full border border-janur/40 bg-forest/75 text-ivory transition hover:bg-forest cursor-pointer"
        aria-label="Foto berikutnya"
    >
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"/>
        </svg>
    </button>
</div>

{{-- Panduan Kehadiran & Dress Code (Optional Section) --}}
@if($setting->show_dress_code)
<section id="panduan" class="relative py-20 lg:py-24 bg-ivory overflow-hidden">
    <div class="relative z-10 mx-auto max-w-5xl px-5 sm:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14 reveal">
            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-sogan mb-3">
                Informasi Tambahan
            </p>
            <h2 class="font-serif text-4xl sm:text-5xl font-medium text-espresso mb-4">
                {{ $setting->dresscode_title ?: 'Panduan Busana & Kehadiran' }}
            </h2>
            <x-ornament.janur-divider />
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            {{-- Dress Code Swatches --}}
            <article class="pendopo-card rounded-3xl p-7 sm:p-8 reveal">
                <h3 class="font-serif text-2xl font-semibold text-forest mb-3">Palet Busana Disarankan</h3>
                @if($setting->dresscode_description)
                    <p class="text-sm leading-relaxed text-espresso/80 mb-6">
                        {{ $setting->dresscode_description }}
                    </p>
                @endif

                @php
                    $swatches = is_array($setting->dresscode_swatches) && count($setting->dresscode_swatches)
                        ? $setting->dresscode_swatches
                        : [
                            ['label' => 'Coklat Espresso', 'hex' => '#3B2820'],
                            ['label' => 'Hijau Tua', 'hex' => '#263E31'],
                            ['label' => 'Putih Gading', 'hex' => '#FAF7F0'],
                            ['label' => 'Kuning Janur', 'hex' => '#E7CE7B'],
                        ];
                @endphp

                <div class="grid grid-cols-3 sm:grid-cols-6 md:grid-cols-3 gap-4">
                    @foreach($swatches as $swatch)
                        <div class="flex flex-col items-center text-center gap-2">
                            <span
                                class="h-12 w-12 rounded-full border border-espresso/20 shadow-inner"
                                style="background-color: {{ $swatch['hex'] }};"
                                aria-hidden="true"
                            ></span>
                            <span class="text-[11px] font-medium text-espresso/85 leading-tight">{{ $swatch['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </article>

            {{-- Guest Notes, Parking & Venue Access --}}
            <article class="pendopo-card-cream rounded-3xl p-7 sm:p-8 space-y-5 reveal">
                @if(is_array($setting->guest_notes) && count($setting->guest_notes))
                    <div>
                        <h3 class="font-serif text-2xl font-semibold text-forest mb-3">Catatan Kenyamanan</h3>
                        <ul class="space-y-2.5 text-sm text-espresso/85">
                            @foreach($setting->guest_notes as $note)
                                <li class="flex items-start gap-3">
                                    <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-gold-muted"></span>
                                    <span class="leading-relaxed">{{ $note }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if($setting->parking_info || $setting->venue_access_info)
                    <div class="pt-4 border-t border-gold-muted/30 space-y-3 text-sm text-espresso/80">
                        @if($setting->parking_info)
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-sogan mb-1">Area Parkir</p>
                                <p class="leading-relaxed">{{ $setting->parking_info }}</p>
                            </div>
                        @endif
                        @if($setting->venue_access_info)
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-sogan mb-1">Akses Lokasi</p>
                                <p class="leading-relaxed">{{ $setting->venue_access_info }}</p>
                            </div>
                        @endif
                    </div>
                @endif
            </article>
        </div>
    </div>
</section>
@endif
