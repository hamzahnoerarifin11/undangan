# Undangan Pernikahan Digital Jawa Modern (Laravel 12)

Aplikasi web undangan pernikahan digital bertema **Jawa Modern** berbasis **Laravel 12**, Blade components modular, Tailwind CSS v4, Alpine.js, dan Vite. Dilengkapi **Panel Admin** terproteksi autentikasi, personalisasi tamu (`?to=`), kalender `.ics`, RSVP & buku tamu AJAX real-time, serta siap di-deploy ke cloud dengan Docker & HTTPS.

---

## Fitur Utama

- **Sampul Pembuka (Opening Gate)** bernuansa hijau tua (`#263E31`) dengan motif Batik Kawung & Gunungan inline SVG, personalisasi `?to=Nama+Tamu` aman anti-XSS, serta tombol **Buka Undangan** yang memicu musik latar.
- **Pemutar Musik Latar** dengan instrumen gamelan slendro ambient bawaan (`public/audio/gamelan-ambient.wav`) dan dukungan unggah file `.mp3` / `.ogg` / `.wav` / `.m4a` melalui Panel Admin.
- **Editorial Hero, Salam Pembuka & Kutipan**, **Profil Kedua Mempelai** berbingkai lengkung Joglo, dan **Hitung Mundur Real-Time** sesuai zona waktu (`WIB` / `WITA` / `WIT`).
- **Kisah Cinta (Love Story Timeline)** dinamis dan opsional.
- **Rangkaian Acara** multi-sesi lengkap dengan **pasaran Jawa otomatis** (*Legi, Pahing, Pon, Wage, Kliwon*), tautan **Google Maps**, **Google Calendar**, dan **unduh file kalender `.ics`** dinamis.
- **Galeri Foto Responsif** dengan *lazy loading*, **Lightbox Modal** (prev/next, keyboard `ArrowLeft`/`ArrowRight`/`Escape`, gestur swipe HP), dan embed video YouTube opsional (`youtube-nocookie.com`).
- **Panduan Kehadiran & Dress Code** dengan color swatch palet Jawa modern, catatan tamu, info parkir, dan akses lokasi.
- **RSVP AJAX & Buku Tamu / Ucapan & Doa** tanpa reload halaman, validasi Form Request, rate limiting, honeypot anti-spam, moderasi ucapan, dan pagination "Muat Lebih Banyak".
- **Navigasi Cepat Sticky** (glassmorphic bottom bar di mobile, top bar minimalis di desktop).
- **SEO & Social Share Preview** (Open Graph `og:*` & Twitter Card + favicon monogram SVG).
- **Panel Admin (`/admin`)**: dashboard statistik, pengaturan undangan lengkap, CRUD acara, kisah cinta, galeri multi-upload, daftar tamu + generator link & kirim WhatsApp, filter & hapus RSVP, moderasi ucapan, serta **ekspor CSV** dengan perlindungan formula-injection.

> Aplikasi ini dirancang bersih berfokus pada silaturahmi, informasi acara, konfirmasi kehadiran, serta doa restu tamu undangan.

---

## Struktur Aset Penting

- `public/images/` — foto default (`hero.jpg`, `bride.jpg`, `groom.jpg`, `gallery-1.jpg` s.d. `gallery-4.jpg`, `og-cover.jpg`).
- `public/audio/gamelan-ambient.wav` — instrumen gamelan slendro ambient default.
- `public/favicon.svg` — ikon monogram browser.
- `resources/views/components/ornament/` — komponen inline SVG (`gunungan`, `kawung-pattern`, `truntum-pattern`, `janur-divider`, `monogram`, `corner-ornament`).
- `resources/css/app.css` — token palet warna Jawa modern & aturan aksesibilitas/reduced motion.
- Foto & musik yang diunggah lewat Panel Admin disimpan pada disk `MEDIA_DISK` (default: `public` → `storage/app/public/uploads/...`), dan dapat diarahkan ke object storage S3/Cloudflare R2 via `.env`.

---

## Instalasi & Menjalankan Lokal

### Prasyarat
- PHP `>= 8.2` (ekstensi: `pdo_sqlite`/`pdo_mysql`/`pdo_pgsql`, `gd`, `intl`, `mbstring`, `openssl`, `fileinfo`, `zip`, `curl`, `exif`)
- Composer 2
- Node.js 20+ & npm

### Langkah-langkah
```bash
composer install
cp .env.example .env
php artisan key:generate
# Atur ADMIN_DEFAULT_EMAIL dan ADMIN_DEFAULT_PASSWORD di .env
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve --port=8088
```

Akses:
- Undangan publik: `http://127.0.0.1:8088/?to=Budi+Santoso`
- Panel Admin: `http://127.0.0.1:8088/admin`

### Menjalankan Pengujian Otomatis
```bash
php artisan test
```

---

## Panduan Deployment Produksi (Docker + HTTPS)

Repositori sudah dilengkapi konfigurasi multi-stage production container:
- `Dockerfile` (Node 22 build → Composer `--no-dev` → PHP 8.3-FPM + Nginx + Supervisor)
- `docker/nginx.conf.template`, `docker/php.ini`, `docker/supervisord.conf`, `docker/entrypoint.sh`
- `render.yaml` (Blueprint Render: Docker + Managed PostgreSQL + Persistent Disk 1 GB untuk upload media)
- `railway.json` (Konfigurasi build Dockerfile & healthcheck `/up` untuk Railway)

### Variabel Lingkungan Wajib Produksi
| Variabel | Keterangan |
|---|---|
| `APP_KEY` | Dihasilkan dengan `php artisan key:generate --show` |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_URL` | URL publik HTTPS penuh, mis. `https://undangan-sekarbima.onrender.com` |
| `SESSION_SECURE_COOKIE` | `true` |
| `DB_CONNECTION` | `pgsql` atau `mysql` |
| `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Kredensial database terkelola |
| `MEDIA_DISK` | `public` (dengan Persistent Disk/Volume) atau `s3` (S3/R2) |
| `ADMIN_DEFAULT_EMAIL` | Email login awal admin |
| `ADMIN_DEFAULT_PASSWORD` | Password kuat awal admin (wajib diisi saat deploy pertama) |

### Opsi Platform Cloud
1. **Railway** (Docker + PostgreSQL + Volume `/var/www/html/storage/app/public`) — sangat cepat, HTTPS otomatis, dan mendukung domain kustom.
2. **Render** (Blueprint `render.yaml`: Docker + PostgreSQL + Persistent Disk 1 GB) — HTTPS otomatis; persistent disk memerlukan paket Web Service Starter berbayar.
3. **VPS (Docker + Reverse Proxy Caddy/Nginx)** — gunakan image dari `Dockerfile`, pasang volume persisten untuk `storage/app/public` dan database eksternal/container PostgreSQL dengan TLS otomatis.

### Mengganti Domain Kustom
1. Tambahkan domain (mis. `nikah.sekarbima.id`) di dashboard hosting (Railway / Render).
2. Buat DNS record (`CNAME` atau `A`) sesuai instruksi platform di penyedia domain Anda.
3. Tunggu sertifikat TLS/HTTPS terbit otomatis.
4. Perbarui `APP_URL=https://nikah.sekarbima.id` pada environment variables, lalu redeploy/restart agar cache config & link undangan WhatsApp memakai domain baru.
