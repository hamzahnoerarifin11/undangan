// Instant fallback snapshot so the page renders immediately with zero blank screen,
// then seamlessly hydrates live data from Neon Functions + PostgreSQL.

const fallbackDate = (() => {
  const d = new Date(Date.now() + 30 * 86400000);
  while (d.getDay() !== 6) d.setDate(d.getDate() + 1);
  return d.toISOString().slice(0, 10);
})();

export const DEFAULT_INVITATION_DATA = {
  setting: {
    site_title: 'Undangan Pernikahan Sekar & Bima',
    couple_names: 'Sekar & Bima',
    monogram_initials: 'S & B',
    couple_display_order: 'bride_first',
    cover_subtitle: 'Pawiwahan Agung',
    bride_nickname: 'Sekar',
    bride_full_name: 'Sekar Ayu Prameswari',
    bride_title: 'S.Ars.',
    bride_child_order: 'Putri pertama dari',
    bride_father: 'Bapak Ir. Hendro Wijaya',
    bride_mother: 'Ibu Ratna Kusumawardani',
    bride_instagram: 'https://instagram.com/sekar.prameswari',
    bride_instagram_safe: 'https://instagram.com/sekar.prameswari',
    bride_instagram_handle: '@sekar.prameswari',
    bride_bio:
      'Arsitek lanskap yang mencintai ketenangan rumah joglo, aroma melati pagi, dan secangkir wedang jahe hangat.',
    bride_photo_url: 'images/bride.jpg',
    groom_nickname: 'Bima',
    groom_full_name: 'Bima Arya Dananjaya',
    groom_title: 'S.T.',
    groom_child_order: 'Putra kedua dari',
    groom_father: 'Bapak Drs. Bambang Suryono',
    groom_mother: 'Ibu Sri Hartati',
    groom_instagram: 'https://instagram.com/bima.dananjaya',
    groom_instagram_safe: 'https://instagram.com/bima.dananjaya',
    groom_instagram_handle: '@bima.dananjaya',
    groom_bio:
      'Insinyur sipil yang gemar fotografi film, menyusuri sudut bersejarah Yogyakarta, dan menikmati musik keroncong.',
    groom_photo_url: 'images/groom.jpg',
    hero_image_url: 'images/hero.jpg',
    og_image_url: 'images/og-cover.jpg',
    meta_description:
      'Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami mengundang Anda untuk hadir serta memberikan doa restu pada pernikahan Sekar & Bima di Yogyakarta.',
    primary_event_datetime: `${fallbackDate}T08:00:00+07:00`,
    timezone: 'Asia/Jakarta',
    timezone_label: 'WIB',
    show_javanese_pasaran: true,
    opening_greeting: 'Assalamu’alaikum Warahmatullahi Wabarakatuh',
    opening_subgreeting: 'Sugeng Rawuh, Salam Sejahtera untuk Kita Semua',
    opening_message:
      'Dengan memohon rahmat dan ridho Allah Subhanahu wa Ta’ala, kami bermaksud menyelenggarakan akad nikah dan resepsi pernikahan putra-putri kami. Kehadiran serta doa restu Bapak/Ibu/Saudara/i merupakan kebahagiaan yang tiada ternilai bagi kami.',
    quote_text:
      '“Dan di antara tanda-tanda kebesaran-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang.”',
    quote_source: 'QS. Ar-Rum: 21',
    closing_greeting: 'Matur Nuwun',
    closing_message:
      'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu kepada kedua mempelai. Atas kehadiran dan doa restunya, kami haturkan terima kasih yang sebesar-besarnya.',
    closing_families_note:
      'Kami yang berbahagia,\nKeluarga Besar Bapak Ir. Hendro Wijaya & Ibu Ratna Kusumawardani\nKeluarga Besar Bapak Drs. Bambang Suryono & Ibu Sri Hartati',
    resolved_music_url: 'audio/gamelan-ambient.wav',
    music_title: 'Gamelan Slendro Lembut (Ambient Default)',
    youtube_embed_url: null as string | null,
    dresscode_title: 'Panduan Busana & Kehadiran',
    dresscode_description:
      'Demi keharmonisan suasana pendopo Jawa modern, kami mengajak para tamu untuk mengenakan busana bernuansa hangat dan natural — seperti kebaya, batik sogan, kemeja tenun, atau busana formal sopan.',
    dresscode_swatches: [
      { label: 'Coklat Espresso', hex: '#3B2820' },
      { label: 'Coklat Sogan', hex: '#6D4C3D' },
      { label: 'Hijau Tua', hex: '#263E31' },
      { label: 'Hijau Sage', hex: '#4B6B54' },
      { label: 'Putih Gading', hex: '#FAF7F0' },
      { label: 'Kuning Janur', hex: '#E7CE7B' },
    ],
    guest_notes: [
      'Mohon hadir 15 menit sebelum sesi acara dimulai agar prosesi berjalan khidmat dan nyaman.',
      'Suasana pendopo bersifat semi-outdoor dengan lantai batu alam; kami sarankan alas kaki yang nyaman.',
      'Mohon menjaga ketenangan selama prosesi Akad Nikah dan Temu Manten berlangsung.',
      'Abadikan momen bahagia Anda bersama kami dan bagikan doa terbaik melalui buku tamu digital.',
    ],
    parking_info:
      'Area parkir kendaraan roda dua dan roda empat tersedia di pelataran selatan Pendopo Ageng Sasana Mulya dengan petugas vallet yang siap membantu.',
    venue_access_info:
      'Berjarak sekitar 15 menit dari Stasiun Tugu Yogyakarta dan 10 menit dari Alun-Alun Kidul. Akses ramah kursi roda tersedia di gerbang utama timur.',
    rsvp_enabled: true,
    rsvp_max_pax: 5,
    rsvp_deadline_note:
      'Mohon kesediaan konfirmasi kehadiran paling lambat 7 hari sebelum hari acara.',
    show_love_story: true,
    show_gallery: true,
    show_video: false,
    show_dress_code: true,
    show_wishes_attendance_badge: true,
  },
  events: [
    {
      id: 1,
      title: 'Akad Nikah',
      slug: 'akad-nikah',
      event_date: fallbackDate,
      start_time: '08:00:00',
      end_time: '10:00:00',
      is_until_finish: false,
      date_label: '',
      short_date: '',
      time_range: '08:00 – 10:00 WIB',
      venue_name: 'Pendopo Ageng Sasana Mulya',
      address: 'Jl. Prawirotaman No. 48, Brontokusuman, Mergangsan, Yogyakarta 55153',
      safe_maps_url: 'https://maps.google.com/?q=-7.8190,110.3712',
      google_calendar_url: '',
      description:
        'Prosesi ijab kabul berlangsung secara khidmat di serambi utama pendopo bersama keluarga inti dan kerabat dekat.',
    },
    {
      id: 2,
      title: 'Panggih / Temu Manten',
      slug: 'panggih-temu-manten',
      event_date: fallbackDate,
      start_time: '10:30:00',
      end_time: '11:30:00',
      is_until_finish: false,
      date_label: '',
      short_date: '',
      time_range: '10:30 – 11:30 WIB',
      venue_name: 'Pelataran Joglo Sasana Mulya',
      address: 'Jl. Prawirotaman No. 48, Brontokusuman, Mergangsan, Yogyakarta 55153',
      safe_maps_url: 'https://maps.google.com/?q=-7.8190,110.3712',
      google_calendar_url: '',
      description:
        'Rangkaian adat Jawa penuh makna meliputi balangan gantal, wijikan, sinduran, dan sungkeman sebagai ungkapan bakti kepada orang tua.',
    },
    {
      id: 3,
      title: 'Resepsi Pernikahan',
      slug: 'resepsi-pernikahan',
      event_date: fallbackDate,
      start_time: '12:00:00',
      end_time: '15:00:00',
      is_until_finish: false,
      date_label: '',
      short_date: '',
      time_range: '12:00 – 15:00 WIB',
      venue_name: 'Taman & Pendopo Sasana Mulya',
      address: 'Jl. Prawirotaman No. 48, Brontokusuman, Mergangsan, Yogyakarta 55153',
      safe_maps_url: 'https://maps.google.com/?q=-7.8190,110.3712',
      google_calendar_url: '',
      description:
        'Jamuan silaturahmi hangat diiringi gending Jawa lembut di bawah naungan pohon kamboja dan lampu pendopo.',
    },
  ],
  stories: [
    {
      id: 1,
      period_label: 'Agustus 2022',
      title: 'Pertemuan Pertama di Kotabaru',
      story:
        'Berawal dari proyek restorasi bangunan heritage di kawasan Kotabaru, Yogyakarta. Diskusi panjang mengenai struktur kayu jati dan tata taman rupanya membuka percakapan yang tak pernah benar-benar usai.',
      image_url: 'images/gallery-1.jpg',
    },
    {
      id: 2,
      period_label: 'November 2023',
      title: 'Berjalan dengan Irama yang Sama',
      story:
        'Musim hujan tahun itu menjadi saksi perjalanan kami saling mengenal lebih dekat — berbagi secangkir kopi tubruk sepulang kerja, saling mendukung mimpi, dan belajar menyimak dalam diam.',
      image_url: 'images/gallery-2.jpg',
    },
    {
      id: 3,
      period_label: 'Juni 2025',
      title: 'Niat Baik & Silaturahmi Keluarga',
      story:
        'Di tengah kehangatan rumah keluarga di Yogyakarta, kedua keluarga besar duduk bersama dalam suasana guyub rukun, memohon restu serta mendoakan langkah kami menuju ikatan suci.',
      image_url: 'images/gallery-3.jpg',
    },
    {
      id: 4,
      period_label: 'Januari 2027',
      title: 'Menuju Babak Baru',
      story:
        'Dengan hati yang tenang dan penuh rasa syukur, kami melangkah memasuki hari yang telah lama dinantikan untuk membangun rumah tangga yang sakinah, mawaddah, dan warahmah.',
      image_url: 'images/hero.jpg',
    },
  ],
  gallery: [
    { id: 1, title: 'Berjalan Menuju Teduhnya Joglo', caption: 'Langkah kecil bersama di beranda kayu jati ditemani semilir pagi Yogyakarta.', src: 'images/gallery-1.jpg' },
    { id: 2, title: 'Sinar Pagi di Pendopo', caption: 'Kebersamaan yang sederhana dalam hangatnya busana kebaya dan beskap sogan.', src: 'images/hero.jpg' },
    { id: 3, title: 'Melati & Batik Kawung', caption: 'Simbol kesucian niat dan harapan harmoni yang abadi dalam adat Jawa.', src: 'images/gallery-2.jpg' },
    { id: 4, title: 'Tenang di Serambi', caption: 'Menanti hari bahagia dalam kehangatan cahaya lentera kuningan.', src: 'images/gallery-3.jpg' },
    { id: 5, title: 'Sekar Ayu', caption: 'Anggun dalam kesederhanaan kebaya gading dan ronce melati.', src: 'images/bride.jpg' },
    { id: 6, title: 'Bima Arya', caption: 'Bersahaja dalam balutan beskap espresso dan jarik sogan.', src: 'images/groom.jpg' },
    { id: 7, title: 'Sasana Mulya', caption: 'Pelataran pendopo yang dipersiapkan hangat untuk menyambut kehadiran Anda.', src: 'images/gallery-4.jpg' },
  ],
  wishes: {
    items: [] as any[],
    current_page: 1,
    total: 0,
    has_more: false,
  },
};
