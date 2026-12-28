import 'dotenv/config';
import { Pool } from 'pg';
import { hashPassword } from '../api/lib/security';
import { slugify } from '../api/lib/security';

const connectionString = process.env.DATABASE_URL_UNPOOLED || process.env.DATABASE_URL;
if (!connectionString) {
  console.error('DATABASE_URL_UNPOOLED / DATABASE_URL belum diatur di .env');
  process.exit(1);
}

const pool = new Pool({ connectionString });

async function main() {
  console.log('[init-db] Creating tables...');
  await pool.query(`
    CREATE TABLE IF NOT EXISTS admin_users (
      id SERIAL PRIMARY KEY,
      name VARCHAR(120) NOT NULL,
      email VARCHAR(190) UNIQUE NOT NULL,
      password_hash TEXT NOT NULL,
      is_admin BOOLEAN NOT NULL DEFAULT TRUE,
      created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
      updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
    );

    CREATE TABLE IF NOT EXISTS wedding_settings (
      id SERIAL PRIMARY KEY,
      site_title VARCHAR(200) NOT NULL,
      monogram_initials VARCHAR(20) NOT NULL DEFAULT 'S & B',
      couple_display_order VARCHAR(20) NOT NULL DEFAULT 'bride_first',
      cover_subtitle VARCHAR(120) NOT NULL DEFAULT 'Pawiwahan Agung',
      bride_nickname VARCHAR(60) NOT NULL,
      bride_full_name VARCHAR(160) NOT NULL,
      bride_title VARCHAR(80),
      bride_child_order VARCHAR(120),
      bride_father VARCHAR(160),
      bride_mother VARCHAR(160),
      bride_instagram TEXT,
      bride_bio TEXT,
      bride_photo_path TEXT,
      groom_nickname VARCHAR(60) NOT NULL,
      groom_full_name VARCHAR(160) NOT NULL,
      groom_title VARCHAR(80),
      groom_child_order VARCHAR(120),
      groom_father VARCHAR(160),
      groom_mother VARCHAR(160),
      groom_instagram TEXT,
      groom_bio TEXT,
      groom_photo_path TEXT,
      hero_photo_path TEXT,
      og_image_path TEXT,
      meta_description TEXT,
      primary_event_datetime TIMESTAMPTZ,
      timezone VARCHAR(60) NOT NULL DEFAULT 'Asia/Jakarta',
      show_javanese_pasaran BOOLEAN NOT NULL DEFAULT TRUE,
      opening_greeting TEXT,
      opening_subgreeting TEXT,
      opening_message TEXT,
      quote_text TEXT,
      quote_source VARCHAR(160),
      closing_greeting VARCHAR(160),
      closing_message TEXT,
      closing_families_note TEXT,
      music_url TEXT,
      music_title VARCHAR(160),
      video_youtube_url TEXT,
      dresscode_title VARCHAR(160),
      dresscode_description TEXT,
      dresscode_swatches JSONB NOT NULL DEFAULT '[]'::jsonb,
      guest_notes JSONB NOT NULL DEFAULT '[]'::jsonb,
      parking_info TEXT,
      venue_access_info TEXT,
      rsvp_enabled BOOLEAN NOT NULL DEFAULT TRUE,
      rsvp_max_pax INT NOT NULL DEFAULT 5,
      rsvp_deadline_note TEXT,
      show_love_story BOOLEAN NOT NULL DEFAULT TRUE,
      show_gallery BOOLEAN NOT NULL DEFAULT TRUE,
      show_video BOOLEAN NOT NULL DEFAULT FALSE,
      show_dress_code BOOLEAN NOT NULL DEFAULT TRUE,
      show_wishes_attendance_badge BOOLEAN NOT NULL DEFAULT TRUE,
      wa_template TEXT,
      created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
      updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
    );

    CREATE TABLE IF NOT EXISTS events (
      id SERIAL PRIMARY KEY,
      title VARCHAR(160) NOT NULL,
      slug VARCHAR(160) NOT NULL UNIQUE,
      event_date DATE NOT NULL,
      start_time VARCHAR(20) NOT NULL,
      end_time VARCHAR(20),
      is_until_finish BOOLEAN NOT NULL DEFAULT FALSE,
      venue_name VARCHAR(200) NOT NULL,
      address TEXT NOT NULL,
      maps_url TEXT,
      description TEXT,
      sort_order INT NOT NULL DEFAULT 0,
      is_active BOOLEAN NOT NULL DEFAULT TRUE,
      created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
      updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
    );

    CREATE TABLE IF NOT EXISTS love_stories (
      id SERIAL PRIMARY KEY,
      period_label VARCHAR(100) NOT NULL DEFAULT '',
      title VARCHAR(180) NOT NULL,
      story TEXT NOT NULL,
      photo_path TEXT,
      sort_order INT NOT NULL DEFAULT 0,
      is_active BOOLEAN NOT NULL DEFAULT TRUE,
      created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
      updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
    );

    CREATE TABLE IF NOT EXISTS gallery_items (
      id SERIAL PRIMARY KEY,
      title VARCHAR(180),
      caption TEXT,
      image_path TEXT NOT NULL,
      orientation VARCHAR(30) NOT NULL DEFAULT 'portrait',
      sort_order INT NOT NULL DEFAULT 0,
      is_active BOOLEAN NOT NULL DEFAULT TRUE,
      created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
      updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
    );

    CREATE TABLE IF NOT EXISTS guests (
      id SERIAL PRIMARY KEY,
      name VARCHAR(180) NOT NULL,
      slug VARCHAR(180) NOT NULL,
      category VARCHAR(80),
      phone VARCHAR(40),
      max_pax INT NOT NULL DEFAULT 2,
      notes TEXT,
      sent_at TIMESTAMPTZ,
      created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
      updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
    );

    CREATE TABLE IF NOT EXISTS rsvps (
      id SERIAL PRIMARY KEY,
      guest_id INT REFERENCES guests(id) ON DELETE SET NULL,
      name VARCHAR(180) NOT NULL,
      phone VARCHAR(40),
      attendance_status VARCHAR(24) NOT NULL CHECK (attendance_status IN ('hadir','ragu','tidak_hadir')),
      guest_count INT NOT NULL DEFAULT 1,
      message TEXT,
      submitted_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
      created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
      updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
    );

    CREATE TABLE IF NOT EXISTS wishes (
      id SERIAL PRIMARY KEY,
      rsvp_id INT REFERENCES rsvps(id) ON DELETE SET NULL,
      name VARCHAR(180) NOT NULL,
      attendance_status VARCHAR(24),
      message TEXT NOT NULL,
      is_approved BOOLEAN NOT NULL DEFAULT TRUE,
      created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
      updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
    );

    CREATE TABLE IF NOT EXISTS media_files (
      id SERIAL PRIMARY KEY,
      filename VARCHAR(255) NOT NULL,
      mime_type VARCHAR(120) NOT NULL,
      size_bytes INT NOT NULL,
      data BYTEA NOT NULL,
      created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
    );
  `);

  // Seed admin user from .env
  const adminEmail = (process.env.ADMIN_DEFAULT_EMAIL || 'admin@undangan.test').trim().toLowerCase();
  const adminPassword = process.env.ADMIN_DEFAULT_PASSWORD || '';
  if (adminPassword) {
    const existing = await pool.query('SELECT id FROM admin_users WHERE LOWER(email) = $1', [adminEmail]);
    if (existing.rowCount === 0) {
      await pool.query(
        'INSERT INTO admin_users (name, email, password_hash, is_admin) VALUES ($1, $2, $3, TRUE)',
        ['Administrator Undangan', adminEmail, hashPassword(adminPassword)]
      );
      console.log(`[init-db] Admin user seeded: ${adminEmail}`);
    } else {
      console.log(`[init-db] Admin user already exists: ${adminEmail}`);
    }
  } else {
    console.warn('[init-db] ADMIN_DEFAULT_PASSWORD kosong — akun admin dilewati.');
  }

  // Pick nearest Saturday ~30 days ahead
  const wedding = new Date(Date.now() + 30 * 86400000);
  while (wedding.getDay() !== 6) {
    wedding.setDate(wedding.getDate() + 1);
  }
  const ymd = wedding.toISOString().slice(0, 10);
  const primaryIso = `${ymd}T08:00:00+07:00`;

  const setCount = await pool.query('SELECT COUNT(*)::int AS c FROM wedding_settings');
  if (setCount.rows[0].c === 0) {
    await pool.query(
      `INSERT INTO wedding_settings (
        site_title, monogram_initials, couple_display_order, cover_subtitle,
        bride_nickname, bride_full_name, bride_title, bride_child_order, bride_father, bride_mother, bride_instagram, bride_bio, bride_photo_path,
        groom_nickname, groom_full_name, groom_title, groom_child_order, groom_father, groom_mother, groom_instagram, groom_bio, groom_photo_path,
        hero_photo_path, og_image_path, meta_description, primary_event_datetime, timezone, show_javanese_pasaran,
        opening_greeting, opening_subgreeting, opening_message, quote_text, quote_source,
        closing_greeting, closing_message, closing_families_note,
        music_url, music_title, video_youtube_url,
        dresscode_title, dresscode_description, dresscode_swatches, guest_notes, parking_info, venue_access_info,
        rsvp_enabled, rsvp_max_pax, rsvp_deadline_note,
        show_love_story, show_gallery, show_video, show_dress_code, show_wishes_attendance_badge, wa_template
      ) VALUES (
        $1,$2,$3,$4,$5,$6,$7,$8,$9,$10,$11,$12,$13,$14,$15,$16,$17,$18,$19,$20,$21,$22,$23,$24,$25,$26,$27,$28,
        $29,$30,$31,$32,$33,$34,$35,$36,$37,$38,$39,$40,$41,$42::jsonb,$43::jsonb,$44,$45,$46,$47,$48,$49,$50,$51,$52,$53,$54
      )`,
      [
        'Undangan Pernikahan Sekar & Bima',
        'S & B',
        'bride_first',
        'Pawiwahan Agung',
        'Sekar',
        'Sekar Ayu Prameswari',
        'S.Ars.',
        'Putri pertama dari',
        'Bapak Ir. Hendro Wijaya',
        'Ibu Ratna Kusumawardani',
        'https://instagram.com/sekar.prameswari',
        'Arsitek lanskap yang mencintai ketenangan rumah joglo, aroma melati pagi, dan secangkir wedang jahe hangat.',
        'images/bride.jpg',
        'Bima',
        'Bima Arya Dananjaya',
        'S.T.',
        'Putra kedua dari',
        'Bapak Drs. Bambang Suryono',
        'Ibu Sri Hartati',
        'https://instagram.com/bima.dananjaya',
        'Insinyur sipil yang gemar fotografi film, menyusuri sudut bersejarah Yogyakarta, dan menikmati musik keroncong.',
        'images/groom.jpg',
        'images/hero.jpg',
        'images/og-cover.jpg',
        'Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami mengundang Anda untuk hadir serta memberikan doa restu pada pernikahan Sekar & Bima di Yogyakarta.',
        primaryIso,
        'Asia/Jakarta',
        true,
        'Assalamu’alaikum Warahmatullahi Wabarakatuh',
        'Sugeng Rawuh, Salam Sejahtera untuk Kita Semua',
        'Dengan memohon rahmat dan ridho Allah Subhanahu wa Ta’ala, kami bermaksud menyelenggarakan akad nikah dan resepsi pernikahan putra-putri kami. Kehadiran serta doa restu Bapak/Ibu/Saudara/i merupakan kebahagiaan yang tiada ternilai bagi kami.',
        '“Dan di antara tanda-tanda kebesaran-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang.”',
        'QS. Ar-Rum: 21',
        'Matur Nuwun',
        'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu kepada kedua mempelai. Atas kehadiran dan doa restunya, kami haturkan terima kasih yang sebesar-besarnya.',
        'Kami yang berbahagia,\nKeluarga Besar Bapak Ir. Hendro Wijaya & Ibu Ratna Kusumawardani\nKeluarga Besar Bapak Drs. Bambang Suryono & Ibu Sri Hartati',
        null,
        'Gamelan Slendro Lembut (Ambient Default)',
        null,
        'Panduan Busana & Kehadiran',
        'Demi keharmonisan suasana pendopo Jawa modern, kami mengajak para tamu untuk mengenakan busana bernuansa hangat dan natural — seperti kebaya, batik sogan, kemeja tenun, atau busana formal sopan.',
        JSON.stringify([
          { label: 'Coklat Espresso', hex: '#3B2820' },
          { label: 'Coklat Sogan', hex: '#6D4C3D' },
          { label: 'Hijau Tua', hex: '#263E31' },
          { label: 'Hijau Sage', hex: '#4B6B54' },
          { label: 'Putih Gading', hex: '#FAF7F0' },
          { label: 'Kuning Janur', hex: '#E7CE7B' },
        ]),
        JSON.stringify([
          'Mohon hadir 15 menit sebelum sesi acara dimulai agar prosesi berjalan khidmat dan nyaman.',
          'Suasana pendopo bersifat semi-outdoor dengan lantai batu alam; kami sarankan alas kaki yang nyaman.',
          'Mohon menjaga ketenangan selama prosesi Akad Nikah dan Temu Manten berlangsung.',
          'Abadikan momen bahagia Anda bersama kami dan bagikan doa terbaik melalui buku tamu digital.',
        ]),
        'Area parkir kendaraan roda dua dan roda empat tersedia di pelataran selatan Pendopo Ageng Sasana Mulya dengan petugas vallet yang siap membantu.',
        'Berjarak sekitar 15 menit dari Stasiun Tugu Yogyakarta dan 10 menit dari Alun-Alun Kidul. Akses ramah kursi roda tersedia di gerbang utama timur.',
        true,
        5,
        'Mohon kesediaan konfirmasi kehadiran paling lambat 7 hari sebelum hari acara.',
        true,
        true,
        false,
        true,
        true,
        'Sugeng rawuh Bapak/Ibu/Saudara/i {name},\n\nDengan penuh rasa syukur dan hormat, kami mengundang Anda untuk hadir serta memberikan doa restu pada acara pernikahan kami:\n\n{couple}\n{date}\n\nInformasi lengkap acara dan konfirmasi kehadiran dapat diakses melalui tautan undangan berikut:\n{url}\n\nKehadiran Anda merupakan kehormatan dan kebahagiaan bagi keluarga kami. Matur nuwun.\n\nSalam hangat,\n{couple}',
      ]
    );
    console.log('[init-db] wedding_settings seeded.');
  }

  if ((await pool.query('SELECT COUNT(*)::int AS c FROM events')).rows[0].c === 0) {
    const events = [
      ['Akad Nikah', 'akad-nikah', ymd, '08:00:00', '10:00:00', false, 'Pendopo Ageng Sasana Mulya', 'Jl. Prawirotaman No. 48, Brontokusuman, Mergangsan, Yogyakarta 55153', 'https://maps.google.com/?q=-7.8190,110.3712', 'Prosesi ijab kabul berlangsung secara khidmat di serambi utama pendopo bersama keluarga inti dan kerabat dekat.', 1],
      ['Panggih / Temu Manten', 'panggih-temu-manten', ymd, '10:30:00', '11:30:00', false, 'Pelataran Joglo Sasana Mulya', 'Jl. Prawirotaman No. 48, Brontokusuman, Mergangsan, Yogyakarta 55153', 'https://maps.google.com/?q=-7.8190,110.3712', 'Rangkaian adat Jawa penuh makna meliputi balangan gantal, wijikan, sinduran, dan sungkeman sebagai ungkapan bakti kepada orang tua.', 2],
      ['Resepsi Pernikahan', 'resepsi-pernikahan', ymd, '12:00:00', '15:00:00', false, 'Taman & Pendopo Sasana Mulya', 'Jl. Prawirotaman No. 48, Brontokusuman, Mergangsan, Yogyakarta 55153', 'https://maps.google.com/?q=-7.8190,110.3712', 'Jamuan silaturahmi hangat diiringi gending Jawa lembut di bawah naungan pohon kamboja dan lampu pendopo.', 3],
    ];
    for (const ev of events) {
      await pool.query(
        'INSERT INTO events (title, slug, event_date, start_time, end_time, is_until_finish, venue_name, address, maps_url, description, sort_order, is_active) VALUES ($1,$2,$3,$4,$5,$6,$7,$8,$9,$10,$11,TRUE)',
        ev
      );
    }
    console.log('[init-db] events seeded.');
  }

  if ((await pool.query('SELECT COUNT(*)::int AS c FROM love_stories')).rows[0].c === 0) {
    const stories = [
      ['Agustus 2022', 'Pertemuan Pertama di Kotabaru', 'Berawal dari proyek restorasi bangunan heritage di kawasan Kotabaru, Yogyakarta. Diskusi panjang mengenai struktur kayu jati dan tata taman rupanya membuka percakapan yang tak pernah benar-benar usai.', 'images/gallery-1.jpg', 1],
      ['November 2023', 'Berjalan dengan Irama yang Sama', 'Musim hujan tahun itu menjadi saksi perjalanan kami saling mengenal lebih dekat — berbagi secangkir kopi tubruk sepulang kerja, saling mendukung mimpi, dan belajar menyimak dalam diam.', 'images/gallery-2.jpg', 2],
      ['Juni 2025', 'Niat Baik & Silaturahmi Keluarga', 'Di tengah kehangatan rumah keluarga di Yogyakarta, kedua keluarga besar duduk bersama dalam suasana guyub rukun, memohon restu serta mendoakan langkah kami menuju ikatan suci.', 'images/gallery-3.jpg', 3],
      ['Januari 2027', 'Menuju Babak Baru', 'Dengan hati yang tenang dan penuh rasa syukur, kami melangkah memasuki hari yang telah lama dinantikan untuk membangun rumah tangga yang sakinah, mawaddah, dan warahmah.', 'images/hero.jpg', 4],
    ];
    for (const s of stories) {
      await pool.query(
        'INSERT INTO love_stories (period_label, title, story, photo_path, sort_order, is_active) VALUES ($1,$2,$3,$4,$5,TRUE)',
        s
      );
    }
    console.log('[init-db] love_stories seeded.');
  }

  if ((await pool.query('SELECT COUNT(*)::int AS c FROM gallery_items')).rows[0].c === 0) {
    const gallery = [
      ['Berjalan Menuju Teduhnya Joglo', 'Langkah kecil bersama di beranda kayu jati ditemani semilir pagi Yogyakarta.', 'images/gallery-1.jpg', 'landscape', 1],
      ['Sinar Pagi di Pendopo', 'Kebersamaan yang sederhana dalam hangatnya busana kebaya dan beskap sogan.', 'images/hero.jpg', 'portrait', 2],
      ['Melati & Batik Kawung', 'Simbol kesucian niat dan harapan harmoni yang abadi dalam adat Jawa.', 'images/gallery-2.jpg', 'portrait', 3],
      ['Tenang di Serambi', 'Menanti hari bahagia dalam kehangatan cahaya lentera kuningan.', 'images/gallery-3.jpg', 'portrait', 4],
      ['Sekar Ayu', 'Anggun dalam kesederhanaan kebaya gading dan ronce melati.', 'images/bride.jpg', 'portrait', 5],
      ['Bima Arya', 'Bersahaja dalam balutan beskap espresso dan jarik sogan.', 'images/groom.jpg', 'portrait', 6],
      ['Sasana Mulya', 'Pelataran pendopo yang dipersiapkan hangat untuk menyambut kehadiran Anda.', 'images/gallery-4.jpg', 'landscape', 7],
    ];
    for (const g of gallery) {
      await pool.query(
        'INSERT INTO gallery_items (title, caption, image_path, orientation, sort_order, is_active) VALUES ($1,$2,$3,$4,$5,TRUE)',
        g
      );
    }
    console.log('[init-db] gallery_items seeded.');
  }

  if ((await pool.query('SELECT COUNT(*)::int AS c FROM guests')).rows[0].c === 0) {
    const guests = [
      ['Bapak Budi Santoso & Keluarga', 'Keluarga', '081234567801', 4],
      ['Ibu Kartini Wulandari', 'Kerabat', '081234567802', 2],
      ['Dimas Pratama', 'Teman', '081234567803', 2],
      ['Nadia Larasati & Partner', 'Kantor', '081234567804', 2],
      ['Keluarga Besar Bapak Wahyu Hidayat', 'Keluarga', '081234567805', 5],
      ['Raka Mahendra', 'Teman', '081234567806', 2],
    ];
    for (const [name, category, phone, maxPax] of guests) {
      await pool.query(
        'INSERT INTO guests (name, slug, category, phone, max_pax) VALUES ($1,$2,$3,$4,$5)',
        [name, slugify(String(name)), category, phone, maxPax]
      );
    }
    console.log('[init-db] guests seeded.');
  }

  if ((await pool.query('SELECT COUNT(*)::int AS c FROM rsvps')).rows[0].c === 0) {
    const seedRsvps = [
      ['Bapak Budi Santoso & Keluarga', '081234567801', 'hadir', 3, 'Alhamdulillah, selamat menempuh hidup baru untuk Sekar dan Bima. Semoga menjadi keluarga yang sakinah, mawaddah, warahmah serta senantiasa dilimpahi keberkahan. InsyaAllah kami sekeluarga hadir.', 3],
      ['Nadia Larasati', '081234567804', 'hadir', 2, 'Selamat berbahagia Sekar & Bima! Turut bersyukur melihat perjalanan kalian berdua hingga hari istimewa ini. Semoga langgeng dan selalu penuh cinta.', 11],
      ['Raka Mahendra', '081234567806', 'ragu', 1, 'Selamat untuk Sekar dan Bima, semoga seluruh rangkaian acara berjalan lancar dan penuh kebahagiaan. Saya sedang menyesuaikan jadwal tugas agar bisa hadir.', 26],
      ['Ibu Kartini Wulandari', '081234567802', 'tidak_hadir', 0, 'Mohon maaf belum bisa hadir langsung ke Yogyakarta karena berhalangan jadwal. Doa terbaik dari kami sekeluarga, semoga Sekar dan Bima selalu rukun dan bahagia selamanya.', 52],
    ];
    for (const [name, phone, status, count, msg, hoursAgo] of seedRsvps) {
      const ts = new Date(Date.now() - Number(hoursAgo) * 3600000);
      const rRes = await pool.query(
        'INSERT INTO rsvps (name, phone, attendance_status, guest_count, message, submitted_at, created_at, updated_at) VALUES ($1,$2,$3,$4,$5,$6,$6,$6) RETURNING id',
        [name, phone, status, count, msg, ts]
      );
      await pool.query(
        'INSERT INTO wishes (rsvp_id, name, attendance_status, message, is_approved, created_at, updated_at) VALUES ($1,$2,$3,$4,TRUE,$5,$5)',
        [rRes.rows[0].id, name, status, msg, ts]
      );
    }
    console.log('[init-db] rsvps & wishes seeded.');
  }

  console.log('[init-db] Done!');
  await pool.end();
}

main().catch((err) => {
  console.error('[init-db] Error:', err);
  process.exit(1);
});
