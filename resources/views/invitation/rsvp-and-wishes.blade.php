{{-- RSVP & Wishes Wall Section --}}
<section id="rsvp" class="relative py-20 lg:py-28 bg-forest text-ivory overflow-hidden scroll-mt-16">
    <x-ornament.truntum-pattern id="rsvp-truntum" opacity="0.055" color="#E7CE7B" />

    <div class="relative z-10 mx-auto max-w-6xl px-5 sm:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14 reveal">
            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-janur/90 mb-3">
                Konfirmasi &amp; Doa Restu
            </p>
            <h2 class="font-serif text-4xl sm:text-5xl font-medium text-gold-cream mb-4">
                RSVP &amp; Buku Tamu
            </h2>
            <x-ornament.janur-divider tone="light" class="mb-4" />
            <p class="text-sm leading-relaxed text-ivory/85">
                {{ $setting->rsvp_deadline_note ?: 'Mohon berkenan mengonfirmasi kehadiran Anda dan meninggalkan doa terbaik bagi kedua mempelai.' }}
            </p>
        </div>

        <div class="grid gap-8 lg:grid-cols-12 items-start">
            {{-- RSVP Form Column --}}
            <div class="lg:col-span-5 reveal">
                <div class="rounded-3xl border border-janur/30 bg-ivory text-espresso p-7 sm:p-8 shadow-2xl">
                    <h3 class="font-serif text-3xl font-semibold text-espresso mb-1">
                        Konfirmasi Kehadiran
                    </h3>
                    <p class="text-sm text-brown-soft mb-6">
                        Isi formulir singkat berikut tanpa perlu memuat ulang halaman.
                    </p>

                    @if($setting->rsvp_enabled)
                        <form @submit.prevent="submitRsvp()" class="space-y-4" novalidate>
                            {{-- Honeypot anti-spam --}}
                            <div class="sr-only" aria-hidden="true">
                                <label for="rsvp-website">Website</label>
                                <input id="rsvp-website" type="text" name="website" x-model="rsvpForm.website" tabindex="-1" autocomplete="off">
                            </div>

                            <div>
                                <label for="rsvp-name" class="block text-xs font-semibold uppercase tracking-[0.14em] text-sogan mb-1.5">
                                    Nama Lengkap <span class="text-red-700">*</span>
                                </label>
                                <input
                                    id="rsvp-name"
                                    type="text"
                                    x-model="rsvpForm.name"
                                    required
                                    maxlength="120"
                                    placeholder="Masukkan nama Anda"
                                    class="w-full min-h-[46px] rounded-xl border border-gold-muted/45 bg-white px-4 py-2.5 text-sm text-espresso placeholder:text-brown-soft/60 focus:border-forest focus:ring-2 focus:ring-forest/15 outline-none"
                                >
                                <p x-show="rsvpFieldErrors.name" x-text="rsvpFieldErrors.name?.[0]" class="mt-1 text-xs text-red-700"></p>
                            </div>

                            <div>
                                <label for="rsvp-phone" class="block text-xs font-semibold uppercase tracking-[0.14em] text-sogan mb-1.5">
                                    Nomor WhatsApp <span class="font-normal text-brown-soft normal-case">(opsional)</span>
                                </label>
                                <input
                                    id="rsvp-phone"
                                    type="tel"
                                    x-model="rsvpForm.phone"
                                    maxlength="30"
                                    placeholder="Contoh: 0812xxxxxxxx"
                                    class="w-full min-h-[46px] rounded-xl border border-gold-muted/45 bg-white px-4 py-2.5 text-sm text-espresso placeholder:text-brown-soft/60 focus:border-forest focus:ring-2 focus:ring-forest/15 outline-none"
                                >
                            </div>

                            <div>
                                <span class="block text-xs font-semibold uppercase tracking-[0.14em] text-sogan mb-2">
                                    Status Kehadiran <span class="text-red-700">*</span>
                                </span>
                                <div class="grid grid-cols-3 gap-2">
                                    <button
                                        type="button"
                                        @click="rsvpForm.attendance_status = 'hadir'; if (rsvpForm.guest_count < 1) rsvpForm.guest_count = 1;"
                                        class="min-h-[44px] rounded-xl border px-2 py-2 text-xs font-semibold transition cursor-pointer"
                                        :class="rsvpForm.attendance_status === 'hadir' ? 'border-forest bg-forest text-ivory' : 'border-gold-muted/45 bg-white text-espresso hover:bg-cream'"
                                    >
                                        Hadir
                                    </button>
                                    <button
                                        type="button"
                                        @click="rsvpForm.attendance_status = 'ragu'; if (rsvpForm.guest_count < 1) rsvpForm.guest_count = 1;"
                                        class="min-h-[44px] rounded-xl border px-2 py-2 text-xs font-semibold transition cursor-pointer"
                                        :class="rsvpForm.attendance_status === 'ragu' ? 'border-gold-muted bg-gold-cream text-espresso' : 'border-gold-muted/45 bg-white text-espresso hover:bg-cream'"
                                    >
                                        Masih Ragu
                                    </button>
                                    <button
                                        type="button"
                                        @click="rsvpForm.attendance_status = 'tidak_hadir'"
                                        class="min-h-[44px] rounded-xl border px-2 py-2 text-xs font-semibold transition cursor-pointer"
                                        :class="rsvpForm.attendance_status === 'tidak_hadir' ? 'border-sogan bg-sogan text-ivory' : 'border-gold-muted/45 bg-white text-espresso hover:bg-cream'"
                                    >
                                        Tidak Hadir
                                    </button>
                                </div>
                                <p x-show="rsvpFieldErrors.attendance_status" x-text="rsvpFieldErrors.attendance_status?.[0]" class="mt-1 text-xs text-red-700"></p>
                            </div>

                            <div x-show="rsvpForm.attendance_status !== 'tidak_hadir'" x-transition>
                                <label for="rsvp-count" class="block text-xs font-semibold uppercase tracking-[0.14em] text-sogan mb-1.5">
                                    Jumlah Tamu <span class="font-normal text-brown-soft normal-case">(maks. {{ $setting->rsvp_max_pax }} orang)</span>
                                </label>
                                <select
                                    id="rsvp-count"
                                    x-model.number="rsvpForm.guest_count"
                                    class="w-full min-h-[46px] rounded-xl border border-gold-muted/45 bg-white px-4 py-2.5 text-sm text-espresso focus:border-forest focus:ring-2 focus:ring-forest/15 outline-none"
                                >
                                    @for($i = 1; $i <= $setting->rsvp_max_pax; $i++)
                                        <option value="{{ $i }}">{{ $i }} Orang</option>
                                    @endfor
                                </select>
                                <p x-show="rsvpFieldErrors.guest_count" x-text="rsvpFieldErrors.guest_count?.[0]" class="mt-1 text-xs text-red-700"></p>
                            </div>

                            <div>
                                <label for="rsvp-message" class="block text-xs font-semibold uppercase tracking-[0.14em] text-sogan mb-1.5">
                                    Ucapan &amp; Doa <span class="font-normal text-brown-soft normal-case">(opsional)</span>
                                </label>
                                <textarea
                                    id="rsvp-message"
                                    x-model="rsvpForm.message"
                                    rows="3"
                                    maxlength="1000"
                                    placeholder="Tuliskan doa restu hangat untuk {{ $setting->couple_names }}..."
                                    class="w-full rounded-xl border border-gold-muted/45 bg-white px-4 py-3 text-sm text-espresso placeholder:text-brown-soft/60 focus:border-forest focus:ring-2 focus:ring-forest/15 outline-none resize-y"
                                ></textarea>
                                <p x-show="rsvpFieldErrors.message" x-text="rsvpFieldErrors.message?.[0]" class="mt-1 text-xs text-red-700"></p>
                            </div>

                            <div x-show="rsvpError" x-cloak class="rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-xs text-red-800" x-text="rsvpError"></div>
                            <div x-show="rsvpSuccess" x-cloak class="rounded-xl border border-sage/40 bg-sage/12 px-4 py-3 text-xs font-medium text-forest" x-text="rsvpSuccess"></div>

                            <button
                                type="submit"
                                :disabled="rsvpSubmitting"
                                class="inline-flex min-h-[48px] w-full items-center justify-center gap-2 rounded-full bg-forest px-6 py-3 text-xs font-semibold uppercase tracking-[0.18em] text-ivory transition hover:bg-espresso disabled:opacity-60 cursor-pointer"
                            >
                                <span x-show="!rsvpSubmitting">Kirim Konfirmasi</span>
                                <span x-show="rsvpSubmitting" x-cloak>Menyimpan...</span>
                            </button>
                        </form>
                    @else
                        <div class="rounded-2xl border border-gold-muted/40 bg-cream px-5 py-6 text-center">
                            <p class="font-serif text-xl text-espresso mb-1">Konfirmasi Kehadiran Telah Ditutup</p>
                            <p class="text-xs text-brown-soft">Anda tetap dapat mengirimkan ucapan dan doa restu melalui buku tamu di samping.</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Wishes Wall Column --}}
            <div id="ucapan" class="lg:col-span-7 reveal">
                <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
                    <div>
                        <h3 class="font-serif text-3xl text-gold-cream leading-tight">
                            Ucapan &amp; Doa Restu
                        </h3>
                        <p class="text-xs text-ivory/75 mt-1">
                            <span x-text="wishesTotal"></span> doa &amp; harapan hangat tersampaikan
                        </p>
                    </div>
                    <button
                        type="button"
                        @click="openWishModal()"
                        class="inline-flex min-h-[44px] items-center gap-2 rounded-full border border-janur/60 bg-ivory/10 px-5 py-2 text-xs font-semibold uppercase tracking-[0.14em] text-gold-cream transition hover:bg-gold-cream hover:text-forest cursor-pointer"
                    >
                        <span>Tulis Ucapan</span>
                    </button>
                </div>

                <div class="space-y-4 max-h-[600px] overflow-y-auto pr-1" aria-live="polite">
                    <template x-if="wishes.length === 0">
                        <div class="rounded-2xl border border-janur/25 bg-ivory/8 p-8 text-center">
                            <p class="font-serif text-2xl text-gold-cream mb-1">Jadilah yang Pertama</p>
                            <p class="text-sm text-ivory/80">Kirimkan untaian doa terbaik untuk perjalanan baru {{ $setting->couple_names }}.</p>
                        </div>
                    </template>

                    <template x-for="wish in wishes" :key="wish.id">
                        <article class="rounded-2xl border border-gold-muted/25 bg-ivory text-espresso p-5 sm:p-6 shadow-md">
                            <div class="flex items-start justify-between gap-3 mb-2.5">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-cream border border-gold-muted/40 font-serif text-sm font-semibold text-forest" x-text="initials(wish.name)"></span>
                                    <div class="min-w-0">
                                        <p class="font-semibold text-sm text-espresso truncate" x-text="wish.name"></p>
                                        <p class="text-[11px] text-brown-soft" x-text="wish.relative_time"></p>
                                    </div>
                                </div>

                                <template x-if="showAttendanceBadge && wish.status_label">
                                    <span
                                        class="shrink-0 rounded-full border px-3 py-1 text-[11px] font-semibold"
                                        :class="badgeClasses(wish.attendance_status)"
                                        x-text="wish.status_label"
                                    ></span>
                                </template>
                            </div>

                            <p class="text-sm leading-relaxed text-espresso/85 whitespace-pre-line break-words" x-text="wish.message"></p>
                        </article>
                    </template>
                </div>

                <div x-show="wishesHasMore" class="mt-6 text-center">
                    <button
                        type="button"
                        @click="loadMoreWishes()"
                        :disabled="wishesLoading"
                        class="inline-flex min-h-[44px] items-center gap-2 rounded-full border border-janur/50 bg-ivory/10 px-6 py-2.5 text-xs font-semibold uppercase tracking-[0.16em] text-gold-cream transition hover:bg-ivory/20 disabled:opacity-60 cursor-pointer"
                    >
                        <span x-show="!wishesLoading">Muat Lebih Banyak</span>
                        <span x-show="wishesLoading" x-cloak>Memuat...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Standalone Wish Modal --}}
<div
    x-cloak
    x-show="wishModalOpen"
    @click.self="closeWishModal()"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    class="fixed inset-0 z-[70] flex items-center justify-center bg-espresso/80 px-4 py-6 backdrop-blur-sm"
    role="dialog"
    aria-modal="true"
    aria-label="Kirim ucapan dan doa restu"
>
    <div class="w-full max-w-md rounded-3xl border border-gold-muted/40 bg-ivory p-7 text-espresso shadow-2xl">
        <div class="flex items-start justify-between gap-4 mb-5">
            <div>
                <h3 class="font-serif text-3xl font-semibold text-espresso">Kirim Ucapan &amp; Doa</h3>
                <p class="text-xs text-brown-soft mt-1">Untaian doa terbaik untuk {{ $setting->couple_names }}</p>
            </div>
            <button
                type="button"
                @click="closeWishModal()"
                class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-gold-muted/40 bg-white text-espresso hover:bg-cream cursor-pointer"
                aria-label="Tutup modal ucapan"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>

        <form @submit.prevent="submitWish()" class="space-y-4" novalidate>
            <div class="sr-only" aria-hidden="true">
                <input type="text" name="website" x-model="wishForm.website" tabindex="-1" autocomplete="off">
            </div>

            <div>
                <label for="wish-name" class="block text-xs font-semibold uppercase tracking-[0.14em] text-sogan mb-1.5">Nama Anda</label>
                <input
                    id="wish-name"
                    type="text"
                    x-model="wishForm.name"
                    required
                    maxlength="120"
                    class="w-full min-h-[46px] rounded-xl border border-gold-muted/45 bg-white px-4 py-2.5 text-sm text-espresso focus:border-forest outline-none"
                >
                <p x-show="wishFieldErrors.name" x-text="wishFieldErrors.name?.[0]" class="mt-1 text-xs text-red-700"></p>
            </div>

            <div>
                <label for="wish-status" class="block text-xs font-semibold uppercase tracking-[0.14em] text-sogan mb-1.5">Status Kehadiran (opsional)</label>
                <select
                    id="wish-status"
                    x-model="wishForm.attendance_status"
                    class="w-full min-h-[46px] rounded-xl border border-gold-muted/45 bg-white px-4 py-2.5 text-sm text-espresso focus:border-forest outline-none"
                >
                    <option value="">Tidak dicantumkan</option>
                    <option value="hadir">Hadir</option>
                    <option value="ragu">Masih Ragu</option>
                    <option value="tidak_hadir">Tidak Hadir</option>
                </select>
            </div>

            <div>
                <label for="wish-message" class="block text-xs font-semibold uppercase tracking-[0.14em] text-sogan mb-1.5">Ucapan &amp; Doa</label>
                <textarea
                    id="wish-message"
                    x-model="wishForm.message"
                    rows="4"
                    required
                    maxlength="1000"
                    placeholder="Tulis doa dan harapan baik..."
                    class="w-full rounded-xl border border-gold-muted/45 bg-white px-4 py-3 text-sm text-espresso focus:border-forest outline-none"
                ></textarea>
                <p x-show="wishFieldErrors.message" x-text="wishFieldErrors.message?.[0]" class="mt-1 text-xs text-red-700"></p>
            </div>

            <div x-show="wishError" x-cloak class="rounded-xl border border-red-300 bg-red-50 px-4 py-2.5 text-xs text-red-800" x-text="wishError"></div>

            <button
                type="submit"
                :disabled="wishSubmitting"
                class="inline-flex min-h-[46px] w-full items-center justify-center rounded-full bg-forest px-6 py-3 text-xs font-semibold uppercase tracking-[0.18em] text-ivory transition hover:bg-espresso disabled:opacity-60 cursor-pointer"
            >
                <span x-show="!wishSubmitting">Kirim Doa Restu</span>
                <span x-show="wishSubmitting" x-cloak>Mengirim...</span>
            </button>
        </form>
    </div>
</div>
