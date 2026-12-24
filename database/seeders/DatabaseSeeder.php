<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Event;
use App\Models\GalleryItem;
use App\Models\Guest;
use App\Models\LoveStory;
use App\Models\Rsvp;
use App\Models\User;
use App\Models\WeddingSetting;
use App\Models\Wish;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedAdminUser();

        $tz = 'Asia/Jakarta';
        $weddingDate = Carbon::now($tz)->addDays(30)->startOfDay();
        // Choose nearest Saturday around ~30 days from now so countdown is active and feels natural
        if ($weddingDate->dayOfWeek !== Carbon::SATURDAY) {
            $weddingDate = $weddingDate->copy()->next(Carbon::SATURDAY);
        }

        if (WeddingSetting::query()->doesntExist()) {
            WeddingSetting::query()->create([
                'site_title' => 'Undangan Pernikahan Sekar & Bima',
                'monogram_initials' => 'S & B',
                'couple_display_order' => 'bride_first',
                'cover_subtitle' => 'Pawiwahan Agung',

                // Mempelai Wanita
                'bride_nickname' => 'Sekar',
                'bride_full_name' => 'Sekar Ayu Prameswari',
                'bride_title' => 'S.Ars.',
                'bride_child_order' => 'Putri pertama dari',
                'bride_father' => 'Bapak Ir. Hendro Wijaya',
                'bride_mother' => 'Ibu Ratna Kusumawardani',
                'bride_instagram' => 'https://instagram.com/sekar.prameswari',
                'bride_bio' => 'Arsitek lanskap yang mencintai ketenangan rumah joglo, aroma melati pagi, dan secangkir wedang jahe hangat.',
                'bride_photo_path' => 'images/bride.jpg',

                // Mempelai Pria
                'groom_nickname' => 'Bima',
                'groom_full_name' => 'Bima Arya Dananjaya',
                'groom_title' => 'S.T.',
                'groom_child_order' => 'Putra kedua dari',
                'groom_father' => 'Bapak Drs. Bambang Suryono',
                'groom_mother' => 'Ibu Sri Hartati',
                'groom_instagram' => 'https://instagram.com/bima.dananjaya',
                'groom_bio' => 'Insinyur sipil yang gemar fotografi film, menyusuri sudut bersejarah Yogyakarta, dan menikmati musik keroncong.',
                'groom_photo_path' => 'images/groom.jpg',

                // Hero & SEO
                'hero_photo_path' => 'images/hero.jpg',
                'og_image_path' => 'images/og-cover.jpg',
                'meta_description' => 'Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami mengundang Anda untuk hadir serta memberikan doa restu pada pernikahan Sekar & Bima di Yogyakarta.',
                'primary_event_datetime' => $weddingDate->copy()->setTime(8, 0, 0),
                'timezone' => $tz,
                'show_javanese_pasaran' => true,

                // Salam & Kutipan
                'opening_greeting' => 'Assalamu’alaikum Warahmatullahi Wabarakatuh',
                'opening_subgreeting' => 'Sugeng Rawuh, Salam Sejahtera untuk Kita Semua',
                'opening_message' => 'Dengan memohon rahmat dan ridho Allah Subhanahu wa Ta’ala, kami bermaksud menyelenggarakan akad nikah dan resepsi pernikahan putra-putri kami. Kehadiran serta doa restu Bapak/Ibu/Saudara/i merupakan kebahagiaan yang tiada ternilai bagi kami.',
                'quote_text' => '“Dan di antara tanda-tanda kebesaran-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang.”',
                'quote_source' => 'QS. Ar-Rum: 21',

                // Penutup
                'closing_greeting' => 'Matur Nuwun',
                'closing_message' => 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu kepada kedua mempelai. Atas kehadiran dan doa restunya, kami haturkan terima kasih yang sebesar-besarnya.',
                'closing_families_note' => "Kami yang berbahagia,\nKeluarga Besar Bapak Ir. Hendro Wijaya & Ibu Ratna Kusumawardani\nKeluarga Besar Bapak Drs. Bambang Suryono & Ibu Sri Hartati",

                // Media & Musik
                'music_path' => null,
                'music_url' => null,
                'music_title' => 'Gamelan Slendro Lembut (Ambient Default)',
                'video_youtube_url' => null,

                // Dress Code & Panduan Kehadiran
                'dresscode_title' => 'Panduan Busana & Kehadiran',
                'dresscode_description' => 'Demi keharmonisan suasana pendopo Jawa modern, kami mengajak para tamu untuk mengenakan busana bernuansa hangat dan natural — seperti kebaya, batik sogan, kemeja tenun, atau busana formal sopan.',
                'dresscode_swatches' => [
                    ['label' => 'Coklat Espresso', 'hex' => '#3B2820'],
                    ['label' => 'Coklat Sogan', 'hex' => '#6D4C3D'],
                    ['label' => 'Hijau Tua', 'hex' => '#263E31'],
                    ['label' => 'Hijau Sage', 'hex' => '#4B6B54'],
                    ['label' => 'Putih Gading', 'hex' => '#FAF7F0'],
                    ['label' => 'Kuning Janur', 'hex' => '#E7CE7B'],
                ],
                'guest_notes' => [
                    'Mohon hadir 15 menit sebelum sesi acara dimulai agar prosesi berjalan khidmat dan nyaman.',
                    'Suasana pendopo bersifat semi-outdoor dengan lantai batu alam; kami sarankan alas kaki yang nyaman.',
                    'Mohon menjaga ketenangan selama prosesi Akad Nikah dan Temu Manten berlangsung.',
                    'Abadikan momen bahagia Anda bersama kami dan bagikan doa terbaik melalui buku tamu digital.',
                ],
                'parking_info' => 'Area parkir kendaraan roda dua dan roda empat tersedia di pelataran selatan Pendopo Ageng Sasana Mulya dengan petugas vallet yang siap membantu.',
                'venue_access_info' => 'Berjarak sekitar 15 menit dari Stasiun Tugu Yogyakarta dan 10 menit dari Alun-Alun Kidul. Akses ramah kursi roda tersedia di gerbang utama timur.',

                // RSVP & Toggles
                'rsvp_enabled' => true,
                'rsvp_max_pax' => 5,
                'rsvp_deadline_note' => 'Mohon kesediaan konfirmasi kehadiran paling lambat 7 hari sebelum hari acara.',
                'show_love_story' => true,
                'show_gallery' => true,
                'show_video' => false,
                'show_dress_code' => true,
                'show_wishes_attendance_badge' => true,

                // Template pesan undangan WhatsApp
                'wa_template' => "Sugeng rawuh Bapak/Ibu/Saudara/i {name},\n\nDengan penuh rasa syukur dan hormat, kami mengundang Anda untuk hadir serta memberikan doa restu pada acara pernikahan kami:\n\n{couple}\n{date}\n\nInformasi lengkap acara dan konfirmasi kehadiran dapat diakses melalui tautan undangan berikut:\n{url}\n\nKehadiran Anda merupakan kehormatan dan kebahagiaan bagi keluarga kami. Matur nuwun.\n\nSalam hangat,\n{couple}",
            ]);
        }

        if (Event::query()->doesntExist()) {
            $events = [
                [
                    'title' => 'Akad Nikah',
                    'slug' => 'akad-nikah',
                    'event_date' => $weddingDate->toDateString(),
                    'start_time' => '08:00:00',
                    'end_time' => '10:00:00',
                    'is_until_finish' => false,
                    'venue_name' => 'Pendopo Ageng Sasana Mulya',
                    'address' => 'Jl. Prawirotaman No. 48, Brontokusuman, Mergangsan, Yogyakarta 55153',
                    'maps_url' => 'https://maps.google.com/?q=-7.8190,110.3712',
                    'latitude' => -7.8190000,
                    'longitude' => 110.3712000,
                    'description' => 'Prosesi ijab kabul berlangsung secara khidmat di serambi utama pendopo bersama keluarga inti dan kerabat dekat.',
                    'sort_order' => 1,
                    'is_active' => true,
                ],
                [
                    'title' => 'Panggih / Temu Manten',
                    'slug' => 'panggih-temu-manten',
                    'event_date' => $weddingDate->toDateString(),
                    'start_time' => '10:30:00',
                    'end_time' => '11:30:00',
                    'is_until_finish' => false,
                    'venue_name' => 'Pelataran Joglo Sasana Mulya',
                    'address' => 'Jl. Prawirotaman No. 48, Brontokusuman, Mergangsan, Yogyakarta 55153',
                    'maps_url' => 'https://maps.google.com/?q=-7.8190,110.3712',
                    'latitude' => -7.8190000,
                    'longitude' => 110.3712000,
                    'description' => 'Rangkaian adat Jawa penuh makna meliputi balangan gantal, wijikan, sinduran, dan sungkeman sebagai ungkapan bakti kepada orang tua.',
                    'sort_order' => 2,
                    'is_active' => true,
                ],
                [
                    'title' => 'Resepsi Pernikahan',
                    'slug' => 'resepsi-pernikahan',
                    'event_date' => $weddingDate->toDateString(),
                    'start_time' => '12:00:00',
                    'end_time' => '15:00:00',
                    'is_until_finish' => false,
                    'venue_name' => 'Taman & Pendopo Sasana Mulya',
                    'address' => 'Jl. Prawirotaman No. 48, Brontokusuman, Mergangsan, Yogyakarta 55153',
                    'maps_url' => 'https://maps.google.com/?q=-7.8190,110.3712',
                    'latitude' => -7.8190000,
                    'longitude' => 110.3712000,
                    'description' => 'Jamuan silaturahmi hangat diiringi gending Jawa lembut di bawah naungan pohon kamboja dan lampu pendopo.',
                    'sort_order' => 3,
                    'is_active' => true,
                ],
            ];

            foreach ($events as $event) {
                Event::query()->create($event);
            }
        }

        if (LoveStory::query()->doesntExist()) {
            $stories = [
                [
                    'period_label' => 'Agustus 2022',
                    'title' => 'Pertemuan Pertama di Kotabaru',
                    'story' => 'Berawal dari proyek restorasi bangunan heritage di kawasan Kotabaru, Yogyakarta. Diskusi panjang mengenai struktur kayu jati dan tata taman rupanya membuka percakapan yang tak pernah benar-benar usai.',
                    'photo_path' => 'images/gallery-1.jpg',
                    'sort_order' => 1,
                    'is_active' => true,
                ],
                [
                    'period_label' => 'November 2023',
                    'title' => 'Berjalan dengan Irama yang Sama',
                    'story' => 'Musim hujan tahun itu menjadi saksi perjalanan kami saling mengenal lebih dekat — berbagi secangkir kopi tubruk sepulang kerja, saling mendukung mimpi, dan belajar menyimak dalam diam.',
                    'photo_path' => 'images/gallery-2.jpg',
                    'sort_order' => 2,
                    'is_active' => true,
                ],
                [
                    'period_label' => 'Juni 2025',
                    'title' => 'Niat Baik & Silaturahmi Keluarga',
                    'story' => 'Di tengah kehangatan rumah keluarga di Yogyakarta, kedua keluarga besar duduk bersama dalam suasana guyub rukun, memohon restu serta mendoakan langkah kami menuju ikatan suci.',
                    'photo_path' => 'images/gallery-3.jpg',
                    'sort_order' => 3,
                    'is_active' => true,
                ],
                [
                    'period_label' => 'Januari 2027',
                    'title' => 'Menuju Babak Baru',
                    'story' => 'Dengan hati yang tenang dan penuh rasa syukur, kami melangkah memasuki hari yang telah lama dinantikan untuk membangun rumah tangga yang sakinah, mawaddah, dan warahmah.',
                    'photo_path' => 'images/hero.jpg',
                    'sort_order' => 4,
                    'is_active' => true,
                ],
            ];

            foreach ($stories as $story) {
                LoveStory::query()->create($story);
            }
        }

        if (GalleryItem::query()->doesntExist()) {
            $gallery = [
                [
                    'title' => 'Berjalan Menuju Teduhnya Joglo',
                    'caption' => 'Langkah kecil bersama di beranda kayu jati ditemani semilir pagi Yogyakarta.',
                    'image_path' => 'images/gallery-1.jpg',
                    'orientation' => 'landscape',
                    'sort_order' => 1,
                    'is_active' => true,
                ],
                [
                    'title' => 'Sinar Pagi di Pendopo',
                    'caption' => 'Kebersamaan yang sederhana dalam hangatnya busana kebaya dan beskap sogan.',
                    'image_path' => 'images/hero.jpg',
                    'orientation' => 'portrait',
                    'sort_order' => 2,
                    'is_active' => true,
                ],
                [
                    'title' => 'Melati & Batik Kawung',
                    'caption' => 'Simbol kesucian niat dan harapan harmoni yang abadi dalam adat Jawa.',
                    'image_path' => 'images/gallery-2.jpg',
                    'orientation' => 'portrait',
                    'sort_order' => 3,
                    'is_active' => true,
                ],
                [
                    'title' => 'Tenang di Serambi',
                    'caption' => 'Menanti hari bahagia dalam kehangatan cahaya lentera kuningan.',
                    'image_path' => 'images/gallery-3.jpg',
                    'orientation' => 'portrait',
                    'sort_order' => 4,
                    'is_active' => true,
                ],
                [
                    'title' => 'Sekar Ayu',
                    'caption' => 'Anggun dalam kesederhanaan kebaya gading dan ronce melati.',
                    'image_path' => 'images/bride.jpg',
                    'orientation' => 'portrait',
                    'sort_order' => 5,
                    'is_active' => true,
                ],
                [
                    'title' => 'Bima Arya',
                    'caption' => 'Bersahaja dalam balutan beskap espresso dan jarik sogan.',
                    'image_path' => 'images/groom.jpg',
                    'orientation' => 'portrait',
                    'sort_order' => 6,
                    'is_active' => true,
                ],
                [
                    'title' => 'Sasana Mulya',
                    'caption' => 'Pelataran pendopo yang dipersiapkan hangat untuk menyambut kehadiran Anda.',
                    'image_path' => 'images/gallery-4.jpg',
                    'orientation' => 'landscape',
                    'sort_order' => 7,
                    'is_active' => true,
                ],
            ];

            foreach ($gallery as $item) {
                GalleryItem::query()->create($item);
            }
        }

        if (Guest::query()->doesntExist()) {
            $guests = [
                ['name' => 'Bapak Budi Santoso & Keluarga', 'category' => 'Keluarga', 'phone' => '081234567801', 'max_pax' => 4],
                ['name' => 'Ibu Kartini Wulandari', 'category' => 'Kerabat', 'phone' => '081234567802', 'max_pax' => 2],
                ['name' => 'Dimas Pratama', 'category' => 'Teman', 'phone' => '081234567803', 'max_pax' => 2],
                ['name' => 'Nadia Larasati & Partner', 'category' => 'Kantor', 'phone' => '081234567804', 'max_pax' => 2],
                ['name' => 'Keluarga Besar Bapak Wahyu Hidayat', 'category' => 'Keluarga', 'phone' => '081234567805', 'max_pax' => 5],
                ['name' => 'Raka Mahendra', 'category' => 'Teman', 'phone' => '081234567806', 'max_pax' => 2],
            ];

            foreach ($guests as $guest) {
                Guest::query()->create([
                    ...$guest,
                    'slug' => Str::slug($guest['name']),
                ]);
            }
        }

        if (Rsvp::query()->doesntExist()) {
            $seedRsvps = [
                [
                    'name' => 'Bapak Budi Santoso & Keluarga',
                    'phone' => '081234567801',
                    'attendance_status' => Rsvp::STATUS_HADIR,
                    'guest_count' => 3,
                    'message' => 'Alhamdulillah, selamat menempuh hidup baru untuk Sekar dan Bima. Semoga menjadi keluarga yang sakinah, mawaddah, warahmah serta senantiasa dilimpahi keberkahan. InsyaAllah kami sekeluarga hadir.',
                    'hours_ago' => 3,
                ],
                [
                    'name' => 'Nadia Larasati',
                    'phone' => '081234567804',
                    'attendance_status' => Rsvp::STATUS_HADIR,
                    'guest_count' => 2,
                    'message' => 'Selamat berbahagia Sekar & Bima! Turut bersyukur melihat perjalanan kalian berdua hingga hari istimewa ini. Semoga langgeng dan selalu penuh cinta.',
                    'hours_ago' => 11,
                ],
                [
                    'name' => 'Raka Mahendra',
                    'phone' => '081234567806',
                    'attendance_status' => Rsvp::STATUS_RAGU,
                    'guest_count' => 1,
                    'message' => 'Selamat untuk Sekar dan Bima, semoga seluruh rangkaian acara berjalan lancar dan penuh kebahagiaan. Saya sedang menyesuaikan jadwal tugas agar bisa hadir.',
                    'hours_ago' => 26,
                ],
                [
                    'name' => 'Ibu Kartini Wulandari',
                    'phone' => '081234567802',
                    'attendance_status' => Rsvp::STATUS_TIDAK_HADIR,
                    'guest_count' => 0,
                    'message' => 'Mohon maaf belum bisa hadir langsung ke Yogyakarta karena berhalangan jadwal. Doa terbaik dari kami sekeluarga, semoga Sekar dan Bima selalu rukun dan bahagia selamanya.',
                    'hours_ago' => 52,
                ],
            ];

            foreach ($seedRsvps as $entry) {
                $timestamp = Carbon::now()->subHours($entry['hours_ago']);
                $guest = Guest::query()->where('name', 'like', '%' . explode('&', $entry['name'])[0] . '%')->first();

                $rsvp = Rsvp::query()->create([
                    'guest_id' => $guest?->id,
                    'name' => $entry['name'],
                    'phone' => $entry['phone'],
                    'attendance_status' => $entry['attendance_status'],
                    'guest_count' => $entry['guest_count'],
                    'message' => $entry['message'],
                    'submitted_at' => $timestamp,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ]);

                Wish::query()->create([
                    'rsvp_id' => $rsvp->id,
                    'name' => $entry['name'],
                    'attendance_status' => $entry['attendance_status'],
                    'message' => $entry['message'],
                    'is_approved' => true,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ]);
            }
        }
    }

    private function seedAdminUser(): void
    {
        $email = (string) env('ADMIN_DEFAULT_EMAIL', 'admin@undangan.test');
        $password = (string) env('ADMIN_DEFAULT_PASSWORD', '');

        if (User::query()->where('email', $email)->exists()) {
            return;
        }

        if ($password === '') {
            if (app()->environment('production')) {
                $this->command?->warn(
                    'ADMIN_DEFAULT_PASSWORD belum diatur di environment produksi. Akun admin tidak dibuat otomatis.'
                );
                return;
            }

            // Generate a random password in local dev if not configured, never hardcode a weak prod secret
            $password = env('ADMIN_FALLBACK_LOCAL', Str::random(20));
            $this->command?->info("Admin lokal dibuat: {$email} (password diambil dari env atau acak — atur ADMIN_DEFAULT_PASSWORD di .env).");
        }

        User::query()->create([
            'name' => 'Administrator Undangan',
            'email' => $email,
            'password' => Hash::make($password),
            'is_admin' => true,
            'email_verified_at' => now(),
        ]);
    }
}
