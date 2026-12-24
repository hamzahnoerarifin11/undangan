@extends('layouts.admin')

@section('title', 'Pengaturan Undangan')
@section('heading', 'Pengaturan Undangan')

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-8">
    @csrf
    @method('PUT')

    {{-- 1. Identitas Umum & SEO --}}
    <section class="pendopo-card rounded-3xl p-6 sm:p-8 space-y-5">
        <h2 class="font-serif text-2xl font-semibold text-forest border-b border-gold-muted/25 pb-3">Identitas Umum, Countdown &amp; SEO</h2>
        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Judul Halaman / Browser</label>
                <input type="text" name="site_title" value="{{ old('site_title', $setting->site_title) }}" required class="w-full min-h-[44px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Subjudul Sampul (Cover)</label>
                <input type="text" name="cover_subtitle" value="{{ old('cover_subtitle', $setting->cover_subtitle) }}" required class="w-full min-h-[44px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Inisial Monogram</label>
                <input type="text" name="monogram_initials" value="{{ old('monogram_initials', $setting->monogram_initials) }}" required maxlength="16" class="w-full min-h-[44px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Urutan Tampil Nama Mempelai</label>
                <select name="couple_display_order" class="w-full min-h-[44px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3.5 text-sm">
                    <option value="bride_first" @selected(old('couple_display_order', $setting->couple_display_order) === 'bride_first')>Wanita &amp; Pria</option>
                    <option value="groom_first" @selected(old('couple_display_order', $setting->couple_display_order) === 'groom_first')>Pria &amp; Wanita</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Tanggal &amp; Jam Countdown Utama</label>
                <input type="datetime-local" name="primary_event_datetime" value="{{ old('primary_event_datetime', $countdownInput) }}" required class="w-full min-h-[44px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Zona Waktu Acara</label>
                <select name="timezone" class="w-full min-h-[44px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3.5 text-sm">
                    <option value="Asia/Jakarta" @selected(old('timezone', $setting->timezone) === 'Asia/Jakarta')>WIB (Asia/Jakarta)</option>
                    <option value="Asia/Makassar" @selected(old('timezone', $setting->timezone) === 'Asia/Makassar')>WITA (Asia/Makassar)</option>
                    <option value="Asia/Jayapura" @selected(old('timezone', $setting->timezone) === 'Asia/Jayapura')>WIT (Asia/Jayapura)</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Deskripsi Meta / Social Share (WhatsApp OG)</label>
                <textarea name="meta_description" rows="2" maxlength="300" class="w-full rounded-xl border border-gold-muted/45 bg-ivory/50 px-3.5 py-2.5 text-sm">{{ old('meta_description', $setting->meta_description) }}</textarea>
            </div>
            <div class="md:col-span-2 flex flex-wrap gap-6 pt-1">
                <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                    <input type="checkbox" name="show_javanese_pasaran" value="1" @checked(old('show_javanese_pasaran', $setting->show_javanese_pasaran)) class="rounded border-gold-muted text-forest">
                    <span>Tampilkan pasaran Jawa (contoh: <em>Sabtu Legi</em>)</span>
                </label>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 pt-3 border-t border-gold-muted/20">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Foto Hero Utama (JPG/PNG/WebP, maks 5MB)</label>
                @if($setting->hero_image_url)
                    <img src="{{ $setting->hero_image_url }}" alt="Hero preview" class="h-24 w-20 object-cover rounded-xl border border-gold-muted/30 mb-2">
                @endif
                <input type="file" name="hero_photo" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-espresso file:mr-3 file:rounded-full file:border-0 file:bg-forest file:px-4 file:py-2 file:text-xs file:font-semibold file:text-ivory">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Gambar Preview Share / OG (1200×630)</label>
                @if($setting->og_image_url)
                    <img src="{{ $setting->og_image_url }}" alt="OG preview" class="h-24 w-44 object-cover rounded-xl border border-gold-muted/30 mb-2">
                @endif
                <input type="file" name="og_image" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-espresso file:mr-3 file:rounded-full file:border-0 file:bg-forest file:px-4 file:py-2 file:text-xs file:font-semibold file:text-ivory">
            </div>
        </div>
    </section>

    {{-- 2. Profil Kedua Mempelai --}}
    <div class="grid gap-6 lg:grid-cols-2">
        {{-- Mempelai Wanita --}}
        <section class="pendopo-card rounded-3xl p-6 sm:p-7 space-y-4">
            <h2 class="font-serif text-2xl font-semibold text-forest border-b border-gold-muted/25 pb-2">Mempelai Wanita</h2>
            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Nama Panggilan</label>
                    <input type="text" name="bride_nickname" value="{{ old('bride_nickname', $setting->bride_nickname) }}" required class="w-full min-h-[42px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Gelar (opsional)</label>
                    <input type="text" name="bride_title" value="{{ old('bride_title', $setting->bride_title) }}" class="w-full min-h-[42px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Nama Lengkap</label>
                <input type="text" name="bride_full_name" value="{{ old('bride_full_name', $setting->bride_full_name) }}" required class="w-full min-h-[42px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Urutan Anak</label>
                <input type="text" name="bride_child_order" value="{{ old('bride_child_order', $setting->bride_child_order) }}" placeholder="Putri pertama dari" class="w-full min-h-[42px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 text-sm">
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Nama Ayah</label>
                    <input type="text" name="bride_father" value="{{ old('bride_father', $setting->bride_father) }}" required class="w-full min-h-[42px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Nama Ibu</label>
                    <input type="text" name="bride_mother" value="{{ old('bride_mother', $setting->bride_mother) }}" required class="w-full min-h-[42px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">URL Instagram (opsional)</label>
                <input type="url" name="bride_instagram" value="{{ old('bride_instagram', $setting->bride_instagram) }}" class="w-full min-h-[42px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Bio Singkat</label>
                <textarea name="bride_bio" rows="2" class="w-full rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 py-2 text-sm">{{ old('bride_bio', $setting->bride_bio) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Foto Mempelai Wanita</label>
                @if($setting->bride_image_url)
                    <img src="{{ $setting->bride_image_url }}" alt="Foto mempelai wanita" class="h-20 w-16 object-cover rounded-xl border border-gold-muted/30 mb-2">
                @endif
                <input type="file" name="bride_photo" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs file:mr-3 file:rounded-full file:border-0 file:bg-forest file:px-4 file:py-2 file:text-xs file:font-semibold file:text-ivory">
            </div>
        </section>

        {{-- Mempelai Pria --}}
        <section class="pendopo-card rounded-3xl p-6 sm:p-7 space-y-4">
            <h2 class="font-serif text-2xl font-semibold text-forest border-b border-gold-muted/25 pb-2">Mempelai Pria</h2>
            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Nama Panggilan</label>
                    <input type="text" name="groom_nickname" value="{{ old('groom_nickname', $setting->groom_nickname) }}" required class="w-full min-h-[42px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Gelar (opsional)</label>
                    <input type="text" name="groom_title" value="{{ old('groom_title', $setting->groom_title) }}" class="w-full min-h-[42px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Nama Lengkap</label>
                <input type="text" name="groom_full_name" value="{{ old('groom_full_name', $setting->groom_full_name) }}" required class="w-full min-h-[42px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Urutan Anak</label>
                <input type="text" name="groom_child_order" value="{{ old('groom_child_order', $setting->groom_child_order) }}" placeholder="Putra kedua dari" class="w-full min-h-[42px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 text-sm">
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Nama Ayah</label>
                    <input type="text" name="groom_father" value="{{ old('groom_father', $setting->groom_father) }}" required class="w-full min-h-[42px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Nama Ibu</label>
                    <input type="text" name="groom_mother" value="{{ old('groom_mother', $setting->groom_mother) }}" required class="w-full min-h-[42px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">URL Instagram (opsional)</label>
                <input type="url" name="groom_instagram" value="{{ old('groom_instagram', $setting->groom_instagram) }}" class="w-full min-h-[42px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Bio Singkat</label>
                <textarea name="groom_bio" rows="2" class="w-full rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 py-2 text-sm">{{ old('groom_bio', $setting->groom_bio) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Foto Mempelai Pria</label>
                @if($setting->groom_image_url)
                    <img src="{{ $setting->groom_image_url }}" alt="Foto mempelai pria" class="h-20 w-16 object-cover rounded-xl border border-gold-muted/30 mb-2">
                @endif
                <input type="file" name="groom_photo" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs file:mr-3 file:rounded-full file:border-0 file:bg-forest file:px-4 file:py-2 file:text-xs file:font-semibold file:text-ivory">
            </div>
        </section>
    </div>

    {{-- 3. Salam, Kutipan & Penutup --}}
    <section class="pendopo-card rounded-3xl p-6 sm:p-8 space-y-4">
        <h2 class="font-serif text-2xl font-semibold text-forest border-b border-gold-muted/25 pb-3">Salam Pembuka, Kutipan &amp; Penutup</h2>
        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Salam Utama</label>
                <input type="text" name="opening_greeting" value="{{ old('opening_greeting', $setting->opening_greeting) }}" class="w-full min-h-[42px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Salam Jawa / Pendamping</label>
                <input type="text" name="opening_subgreeting" value="{{ old('opening_subgreeting', $setting->opening_subgreeting) }}" class="w-full min-h-[42px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Pesan Pembuka</label>
                <textarea name="opening_message" rows="3" class="w-full rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 py-2 text-sm">{{ old('opening_message', $setting->opening_message) }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Kutipan Suci / Pepatah Jawa</label>
                <textarea name="quote_text" rows="2" class="w-full rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 py-2 text-sm">{{ old('quote_text', $setting->quote_text) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Sumber Kutipan</label>
                <input type="text" name="quote_source" value="{{ old('quote_source', $setting->quote_source) }}" class="w-full min-h-[42px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Ucapan Penutup</label>
                <input type="text" name="closing_greeting" value="{{ old('closing_greeting', $setting->closing_greeting) }}" placeholder="Matur Nuwun" class="w-full min-h-[42px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Pesan Penutup</label>
                <textarea name="closing_message" rows="2" class="w-full rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 py-2 text-sm">{{ old('closing_message', $setting->closing_message) }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Keluarga yang Mengundang (footer)</label>
                <textarea name="closing_families_note" rows="3" class="w-full rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 py-2 text-sm">{{ old('closing_families_note', $setting->closing_families_note) }}</textarea>
            </div>
        </div>
    </section>

    {{-- 4. Musik Latar & Video Opsional --}}
    <section class="pendopo-card rounded-3xl p-6 sm:p-8 space-y-4">
        <h2 class="font-serif text-2xl font-semibold text-forest border-b border-gold-muted/25 pb-3">Musik Latar &amp; Video Opsional</h2>
        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Judul Musik</label>
                <input type="text" name="music_title" value="{{ old('music_title', $setting->music_title) }}" class="w-full min-h-[42px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">URL Audio Eksternal (opsional)</label>
                <input type="url" name="music_url" value="{{ old('music_url', $setting->music_url) }}" placeholder="https://.../gamelan.mp3" class="w-full min-h-[42px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1.5">Upload File Musik (.mp3 / .ogg / .wav / .m4a, maks 15MB)</label>
                <input type="file" name="music_file" accept=".mp3,.ogg,.wav,.m4a,audio/*" class="block w-full text-xs file:mr-3 file:rounded-full file:border-0 file:bg-forest file:px-4 file:py-2 file:text-xs file:font-semibold file:text-ivory">
                <p class="text-[11px] text-brown-soft mt-1.5">Jika belum mengunggah musik, sistem otomatis memutar instrumen gamelan slendro ambient bawaan di <code>public/audio/gamelan-ambient.wav</code>.</p>
                @if($setting->music_path)
                    <label class="inline-flex items-center gap-2 text-xs text-sogan mt-2 cursor-pointer">
                        <input type="checkbox" name="remove_music_file" value="1" class="rounded border-gold-muted">
                        <span>Hapus file musik unggahan dan kembali ke default</span>
                    </label>
                @endif
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">URL Video YouTube Opsional</label>
                <input type="url" name="video_youtube_url" value="{{ old('video_youtube_url', $setting->video_youtube_url) }}" placeholder="https://www.youtube.com/watch?v=..." class="w-full min-h-[42px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 text-sm">
                <p class="text-[11px] text-brown-soft mt-1">Hanya tampil di halaman undangan bila opsi “Tampilkan Video” dicentang dan URL diisi.</p>
            </div>
        </div>
    </section>

    {{-- 5. Dress Code & Panduan Tamu --}}
    <section class="pendopo-card rounded-3xl p-6 sm:p-8 space-y-4">
        <h2 class="font-serif text-2xl font-semibold text-forest border-b border-gold-muted/25 pb-3">Panduan Kehadiran &amp; Dress Code</h2>
        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Judul Section</label>
                <input type="text" name="dresscode_title" value="{{ old('dresscode_title', $setting->dresscode_title) }}" class="w-full min-h-[42px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Deskripsi Rekomendasi Busana</label>
                <textarea name="dresscode_description" rows="2" class="w-full rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 py-2 text-sm">{{ old('dresscode_description', $setting->dresscode_description) }}</textarea>
            </div>
            <div class="md:col-span-2">
                <p class="text-xs font-semibold uppercase tracking-wider text-sogan mb-2">Palet Warna Busana (Swatch)</p>
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @for($i = 0; $i < 6; $i++)
                        @php $sw = $swatches[$i] ?? ['label' => '', 'hex' => '#3B2820']; @endphp
                        <div class="flex items-center gap-2 rounded-xl border border-gold-muted/35 bg-ivory/50 p-2">
                            <input type="color" name="swatch_hexes[]" value="{{ $sw['hex'] }}" class="h-9 w-10 rounded cursor-pointer border-0 bg-transparent">
                            <input type="text" name="swatch_labels[]" value="{{ $sw['label'] }}" placeholder="Nama warna" class="w-full bg-transparent text-xs outline-none">
                        </div>
                    @endfor
                </div>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Catatan Kenyamanan (1 baris per poin)</label>
                <textarea name="guest_notes_text" rows="4" class="w-full rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 py-2 text-sm">{{ old('guest_notes_text', $notesText) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Informasi Parkir</label>
                <textarea name="parking_info" rows="2" class="w-full rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 py-2 text-sm">{{ old('parking_info', $setting->parking_info) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Informasi Akses Lokasi</label>
                <textarea name="venue_access_info" rows="2" class="w-full rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 py-2 text-sm">{{ old('venue_access_info', $setting->venue_access_info) }}</textarea>
            </div>
        </div>
    </section>

    {{-- 6. RSVP, Toggle Section & Template WhatsApp --}}
    <section class="pendopo-card rounded-3xl p-6 sm:p-8 space-y-5">
        <h2 class="font-serif text-2xl font-semibold text-forest border-b border-gold-muted/25 pb-3">Pengaturan RSVP, Visibilitas Section &amp; Template WhatsApp</h2>
        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Batas Maksimal Tamu per RSVP (Pax)</label>
                <input type="number" name="rsvp_max_pax" min="1" max="20" value="{{ old('rsvp_max_pax', $setting->rsvp_max_pax) }}" required class="w-full min-h-[42px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Catatan Tenggat Konfirmasi</label>
                <input type="text" name="rsvp_deadline_note" value="{{ old('rsvp_deadline_note', $setting->rsvp_deadline_note) }}" class="w-full min-h-[42px] rounded-xl border border-gold-muted/45 bg-ivory/50 px-3 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 pt-2">
            <label class="flex items-center gap-2.5 rounded-xl border border-gold-muted/30 bg-ivory/60 px-4 py-3 text-sm cursor-pointer">
                <input type="checkbox" name="rsvp_enabled" value="1" @checked(old('rsvp_enabled', $setting->rsvp_enabled)) class="rounded border-gold-muted text-forest">
                <span>Aktifkan Form RSVP</span>
            </label>
            <label class="flex items-center gap-2.5 rounded-xl border border-gold-muted/30 bg-ivory/60 px-4 py-3 text-sm cursor-pointer">
                <input type="checkbox" name="show_love_story" value="1" @checked(old('show_love_story', $setting->show_love_story)) class="rounded border-gold-muted text-forest">
                <span>Tampilkan Kisah Cinta</span>
            </label>
            <label class="flex items-center gap-2.5 rounded-xl border border-gold-muted/30 bg-ivory/60 px-4 py-3 text-sm cursor-pointer">
                <input type="checkbox" name="show_gallery" value="1" @checked(old('show_gallery', $setting->show_gallery)) class="rounded border-gold-muted text-forest">
                <span>Tampilkan Galeri Foto</span>
            </label>
            <label class="flex items-center gap-2.5 rounded-xl border border-gold-muted/30 bg-ivory/60 px-4 py-3 text-sm cursor-pointer">
                <input type="checkbox" name="show_video" value="1" @checked(old('show_video', $setting->show_video)) class="rounded border-gold-muted text-forest">
                <span>Tampilkan Video YouTube</span>
            </label>
            <label class="flex items-center gap-2.5 rounded-xl border border-gold-muted/30 bg-ivory/60 px-4 py-3 text-sm cursor-pointer">
                <input type="checkbox" name="show_dress_code" value="1" @checked(old('show_dress_code', $setting->show_dress_code)) class="rounded border-gold-muted text-forest">
                <span>Tampilkan Dress Code</span>
            </label>
            <label class="flex items-center gap-2.5 rounded-xl border border-gold-muted/30 bg-ivory/60 px-4 py-3 text-sm cursor-pointer">
                <input type="checkbox" name="show_wishes_attendance_badge" value="1" @checked(old('show_wishes_attendance_badge', $setting->show_wishes_attendance_badge)) class="rounded border-gold-muted text-forest">
                <span>Tampilkan Badge di Ucapan</span>
            </label>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-sogan mb-1">Template Pesan Undangan WhatsApp</label>
            <textarea name="wa_template" rows="6" class="w-full rounded-xl border border-gold-muted/45 bg-ivory/50 px-3.5 py-2.5 text-sm">{{ old('wa_template', $setting->wa_template) }}</textarea>
            <p class="text-[11px] text-brown-soft mt-1.5">Placeholder yang tersedia: <code>{name}</code>, <code>{couple}</code>, <code>{date}</code>, <code>{url}</code>.</p>
        </div>
    </section>

    <div class="sticky bottom-4 z-10 flex justify-end">
        <button type="submit" class="inline-flex min-h-[48px] items-center justify-center rounded-full bg-forest px-8 py-3 text-xs font-semibold uppercase tracking-[0.18em] text-ivory shadow-xl transition hover:bg-espresso cursor-pointer">
            Simpan Semua Pengaturan
        </button>
    </div>
</form>
@endsection
