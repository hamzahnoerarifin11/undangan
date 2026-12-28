import { Hono } from 'hono';
import { cors } from 'hono/cors';
import { Pool } from 'pg';
import { parseEnv } from '@neon/env';
import { attachDatabasePool } from '@neon/functions';
import config from '../neon';
import {
  buildGoogleCalendarUrl,
  buildIcsContent,
  formatFullDateStr,
  formatShortDateStr,
  formatTimeRange,
  relativeTimeIndo,
  timezoneLabel,
} from './lib/javanese-date';
import {
  csvCell,
  hashPassword,
  instagramHandle,
  safeHttpUrl,
  safeUrl,
  signToken,
  slugify,
  verifyPassword,
  verifyToken,
  youtubeEmbedUrl,
  type TokenPayload,
} from './lib/security';

const env = parseEnv(config, ['DATABASE_URL']);
const pool = new Pool({ connectionString: env.postgres.databaseUrl, max: 5 });
attachDatabasePool(pool);

const TOKEN_SECRET = process.env.ADMIN_TOKEN_SECRET || '';
const ALLOWED_ORIGINS = (
  process.env.ALLOWED_ORIGINS ||
  'https://hamzahnoerarifin11.github.io,http://localhost:5173,http://127.0.0.1:5173,http://localhost:4173,http://127.0.0.1:4173'
)
  .split(',')
  .map((o) => o.trim())
  .filter(Boolean);

const STATUS_LABELS: Record<string, string> = {
  hadir: 'Hadir',
  ragu: 'Masih Ragu',
  tidak_hadir: 'Tidak Hadir',
};

type Variables = {
  admin: TokenPayload;
};

const app = new Hono<{ Variables: Variables }>();

app.use(
  '*',
  cors({
    origin: (origin) => {
      if (!origin) return '*';
      if (ALLOWED_ORIGINS.includes('*') || ALLOWED_ORIGINS.includes(origin)) {
        return origin;
      }
      if (/^https:\/\/[a-z0-9-]+\.vercel\.app$/i.test(origin)) {
        return origin;
      }
      if (/^https?:\/\/(localhost|127\.0\.0\.1)(:\d+)?$/.test(origin)) {
        return origin;
      }
      return '';
    },
    allowMethods: ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],
    allowHeaders: ['Content-Type', 'Authorization'],
    exposeHeaders: ['Content-Disposition'],
    maxAge: 86400,
  })
);

// Helpers
function formatCoupleNames(s: Record<string, any>): string {
  const bride = s.bride_nickname || 'Sekar';
  const groom = s.groom_nickname || 'Bima';
  return s.couple_display_order === 'groom_first' ? `${groom} & ${bride}` : `${bride} & ${groom}`;
}

function serializeSetting(row: Record<string, any>): Record<string, any> {
  const tz = row.timezone || 'Asia/Jakarta';
  const coupleNames = formatCoupleNames(row);
  return {
    ...row,
    couple_names: coupleNames,
    timezone_label: timezoneLabel(tz),
    bride_photo_url: safeUrl(row.bride_photo_path) || 'images/bride.jpg',
    groom_photo_url: safeUrl(row.groom_photo_path) || 'images/groom.jpg',
    hero_image_url: safeUrl(row.hero_photo_path) || 'images/hero.jpg',
    og_image_url: safeUrl(row.og_image_path) || 'images/og-cover.jpg',
    bride_instagram_safe: safeHttpUrl(row.bride_instagram),
    bride_instagram_handle: instagramHandle(row.bride_instagram),
    groom_instagram_safe: safeHttpUrl(row.groom_instagram),
    groom_instagram_handle: instagramHandle(row.groom_instagram),
    resolved_music_url: safeUrl(row.music_url) || 'audio/gamelan-ambient.wav',
    youtube_embed_url: youtubeEmbedUrl(row.video_youtube_url),
    dresscode_swatches: Array.isArray(row.dresscode_swatches) ? row.dresscode_swatches : [],
    guest_notes: Array.isArray(row.guest_notes) ? row.guest_notes : [],
  };
}

function serializeEvent(row: Record<string, any>, coupleNames: string, tz: string, withPasaran: boolean) {
  const dateStr =
    row.event_date instanceof Date
      ? row.event_date.toISOString().slice(0, 10)
      : String(row.event_date).slice(0, 10);
  return {
    ...row,
    event_date: dateStr,
    date_label: formatFullDateStr(dateStr, withPasaran),
    short_date: formatShortDateStr(dateStr),
    time_range: formatTimeRange(row.start_time, row.end_time, Boolean(row.is_until_finish), tz),
    safe_maps_url: safeHttpUrl(row.maps_url),
    google_calendar_url: buildGoogleCalendarUrl(
      {
        title: row.title,
        event_date: dateStr,
        start_time: row.start_time,
        end_time: row.end_time,
        is_until_finish: Boolean(row.is_until_finish),
        venue_name: row.venue_name,
        address: row.address,
        description: row.description,
      },
      coupleNames,
      tz
    ),
  };
}

function serializeWish(row: Record<string, any>) {
  return {
    id: row.id,
    name: row.name,
    attendance_status: row.attendance_status || '',
    status_label: row.attendance_status ? STATUS_LABELS[row.attendance_status] || '' : '',
    message: row.message,
    is_approved: Boolean(row.is_approved),
    relative_time: relativeTimeIndo(row.created_at),
    created_at: row.created_at,
  };
}

// Health check
app.get('/', (c) =>
  c.json({
    ok: true,
    service: 'Undangan Jawa Modern API (Node.js + Hono + Neon Functions)',
    timestamp: new Date().toISOString(),
  })
);
app.get('/health', (c) => c.json({ ok: true }));

const MAX_IMAGE_BYTES = 3 * 1024 * 1024; // 3 MB
const MAX_AUDIO_BYTES = 5 * 1024 * 1024; // 5 MB
const ALLOWED_MIME_TYPES = new Set([
  'image/jpeg',
  'image/png',
  'image/webp',
  'image/gif',
  'audio/mpeg',
  'audio/mp3',
  'audio/wav',
  'audio/x-wav',
  'audio/ogg',
  'audio/mp4',
  'audio/x-m4a',
  'audio/aac',
]);

// Serve uploaded media files permanently from PostgreSQL
app.get('/api/media/:id', async (c) => {
  const id = Number.parseInt(c.req.param('id'), 10);
  if (!Number.isFinite(id) || id <= 0) {
    return c.json({ message: 'ID media tidak valid.' }, 400);
  }
  const res = await pool.query(
    'SELECT filename, mime_type, data, size_bytes FROM media_files WHERE id = $1 LIMIT 1',
    [id]
  );
  const file = res.rows[0];
  if (!file) return c.json({ message: 'File media tidak ditemukan.' }, 404);

  const safeFilename = String(file.filename || 'media').replace(/[^\w.\-]/g, '_');
  const bytes = new Uint8Array(file.data);
  return new Response(bytes, {
    headers: {
      'Content-Type': file.mime_type || 'application/octet-stream',
      'Content-Length': String(bytes.byteLength),
      'Content-Disposition': `inline; filename="${safeFilename}"`,
      'Cache-Control': 'public, max-age=31536000, immutable',
      'X-Content-Type-Options': 'nosniff',
    },
  });
});

// ---------------------------------------------------------------------------
// PUBLIC ENDPOINTS
// ---------------------------------------------------------------------------

app.get('/api/invitation', async (c) => {
  const [settingsRes, eventsRes, storiesRes, galleryRes, wishesRes, countRes] = await Promise.all([
    pool.query('SELECT * FROM wedding_settings ORDER BY id ASC LIMIT 1'),
    pool.query('SELECT * FROM events WHERE is_active = TRUE ORDER BY sort_order ASC, id ASC'),
    pool.query('SELECT * FROM love_stories WHERE is_active = TRUE ORDER BY sort_order ASC, id ASC'),
    pool.query('SELECT * FROM gallery_items WHERE is_active = TRUE ORDER BY sort_order ASC, id ASC'),
    pool.query('SELECT * FROM wishes WHERE is_approved = TRUE ORDER BY created_at DESC, id DESC LIMIT 10'),
    pool.query('SELECT COUNT(*)::int AS total FROM wishes WHERE is_approved = TRUE'),
  ]);

  const rawSetting = settingsRes.rows[0];
  if (!rawSetting) {
    return c.json({ message: 'Data undangan belum diinisialisasi.' }, 404);
  }

  const setting = serializeSetting(rawSetting);
  const tz = setting.timezone || 'Asia/Jakarta';
  const withPasaran = Boolean(setting.show_javanese_pasaran);
  const totalWishes = countRes.rows[0]?.total ?? 0;

  return c.json({
    setting,
    events: eventsRes.rows.map((e) => serializeEvent(e, setting.couple_names, tz, withPasaran)),
    stories: storiesRes.rows.map((s) => ({
      ...s,
      image_url: safeUrl(s.photo_path),
    })),
    gallery: galleryRes.rows.map((g) => ({
      ...g,
      src: safeUrl(g.image_path) || g.image_path,
      image_url: safeUrl(g.image_path) || g.image_path,
    })),
    wishes: {
      items: wishesRes.rows.map(serializeWish),
      current_page: 1,
      total: totalWishes,
      has_more: totalWishes > 10,
    },
  });
});

app.get('/api/events/:slug/calendar.ics', async (c) => {
  const slug = c.req.param('slug');
  const [evRes, setRes] = await Promise.all([
    pool.query('SELECT * FROM events WHERE slug = $1 AND is_active = TRUE LIMIT 1', [slug]),
    pool.query('SELECT * FROM wedding_settings ORDER BY id ASC LIMIT 1'),
  ]);
  const event = evRes.rows[0];
  if (!event) return c.json({ message: 'Acara tidak ditemukan.' }, 404);
  const setting = setRes.rows[0] || {};
  const coupleNames = formatCoupleNames(setting);
  const tz = setting.timezone || 'Asia/Jakarta';
  const dateStr =
    event.event_date instanceof Date
      ? event.event_date.toISOString().slice(0, 10)
      : String(event.event_date).slice(0, 10);

  const ics = buildIcsContent({ ...event, event_date: dateStr }, coupleNames, tz);
  return new Response(ics, {
    headers: {
      'Content-Type': 'text/calendar; charset=utf-8',
      'Content-Disposition': `attachment; filename="${event.slug}.ics"`,
    },
  });
});

app.get('/api/wishes', async (c) => {
  const page = Math.max(1, Number.parseInt(c.req.query('page') || '1', 10) || 1);
  const perPage = 10;
  const offset = (page - 1) * perPage;

  const [rowsRes, countRes] = await Promise.all([
    pool.query(
      'SELECT * FROM wishes WHERE is_approved = TRUE ORDER BY created_at DESC, id DESC LIMIT $1 OFFSET $2',
      [perPage, offset]
    ),
    pool.query('SELECT COUNT(*)::int AS total FROM wishes WHERE is_approved = TRUE'),
  ]);
  const total = countRes.rows[0]?.total ?? 0;

  return c.json({
    items: rowsRes.rows.map(serializeWish),
    current_page: page,
    total,
    has_more: offset + rowsRes.rows.length < total,
  });
});

app.post('/api/rsvp', async (c) => {
  const body = await c.req.json().catch(() => null);
  if (!body || typeof body !== 'object') {
    return c.json({ message: 'Format data tidak valid.' }, 400);
  }
  // Honeypot anti-spam
  if (String(body.website || '').trim() !== '') {
    return c.json({ message: 'Matur nuwun, konfirmasi kehadiran Anda telah kami terima.' });
  }

  const settingRes = await pool.query('SELECT rsvp_enabled, rsvp_max_pax FROM wedding_settings ORDER BY id ASC LIMIT 1');
  const setting = settingRes.rows[0];
  if (setting && setting.rsvp_enabled === false) {
    return c.json({ message: 'Konfirmasi kehadiran saat ini telah ditutup.' }, 422);
  }
  const maxPax = Number(setting?.rsvp_max_pax || 5);

  const name = String(body.name || '').trim();
  const phone = String(body.phone || '').trim().slice(0, 30) || null;
  const attendance = String(body.attendance_status || '').trim();
  const message = String(body.message || '').trim() || null;
  let guestCount = Number.parseInt(String(body.guest_count ?? '1'), 10);

  const errors: Record<string, string[]> = {};
  if (name.length < 2 || name.length > 120) errors.name = ['Nama lengkap wajib diisi (2–120 karakter).'];
  if (!['hadir', 'ragu', 'tidak_hadir'].includes(attendance)) {
    errors.attendance_status = ['Pilih salah satu status kehadiran.'];
  }
  if (attendance === 'tidak_hadir') {
    guestCount = 0;
  } else if (Number.isNaN(guestCount) || guestCount < 1 || guestCount > maxPax) {
    errors.guest_count = [`Jumlah tamu harus antara 1 sampai ${maxPax} orang.`];
  }
  if (message && message.length > 1000) errors.message = ['Ucapan maksimal 1.000 karakter.'];

  if (Object.keys(errors).length > 0) {
    return c.json({ message: Object.values(errors)[0][0], errors }, 422);
  }

  const guestMatch = await pool.query(
    'SELECT id FROM guests WHERE LOWER(name) = LOWER($1) LIMIT 1',
    [name]
  );
  const guestId = guestMatch.rows[0]?.id ?? null;

  const rsvpInsert = await pool.query(
    `INSERT INTO rsvps (guest_id, name, phone, attendance_status, guest_count, message, submitted_at, created_at, updated_at)
     VALUES ($1, $2, $3, $4, $5, $6, NOW(), NOW(), NOW())
     RETURNING *`,
    [guestId, name, phone, attendance, guestCount, message]
  );
  const rsvp = rsvpInsert.rows[0];

  let wishPayload = null;
  if (message) {
    const wishInsert = await pool.query(
      `INSERT INTO wishes (rsvp_id, name, attendance_status, message, is_approved, created_at, updated_at)
       VALUES ($1, $2, $3, $4, TRUE, NOW(), NOW())
       RETURNING *`,
      [rsvp.id, name, attendance, message]
    );
    wishPayload = serializeWish(wishInsert.rows[0]);
  }

  return c.json(
    {
      message: 'Matur nuwun, konfirmasi kehadiran Anda berhasil tersimpan.',
      rsvp,
      wish: wishPayload,
    },
    201
  );
});

app.post('/api/wishes', async (c) => {
  const body = await c.req.json().catch(() => null);
  if (!body || typeof body !== 'object') {
    return c.json({ message: 'Format data tidak valid.' }, 400);
  }
  if (String(body.website || '').trim() !== '') {
    return c.json({ message: 'Matur nuwun atas doa restu Anda.' });
  }

  const name = String(body.name || '').trim();
  const statusRaw = String(body.attendance_status || '').trim();
  const attendance = ['hadir', 'ragu', 'tidak_hadir'].includes(statusRaw) ? statusRaw : null;
  const message = String(body.message || '').trim();

  const errors: Record<string, string[]> = {};
  if (name.length < 2 || name.length > 120) errors.name = ['Nama wajib diisi (2–120 karakter).'];
  if (message.length < 3 || message.length > 1000) errors.message = ['Ucapan wajib diisi (3–1.000 karakter).'];
  if (Object.keys(errors).length > 0) {
    return c.json({ message: Object.values(errors)[0][0], errors }, 422);
  }

  const res = await pool.query(
    `INSERT INTO wishes (name, attendance_status, message, is_approved, created_at, updated_at)
     VALUES ($1, $2, $3, TRUE, NOW(), NOW())
     RETURNING *`,
    [name, attendance, message]
  );

  return c.json(
    {
      message: 'Matur nuwun atas doa dan ucapan hangat Anda.',
      wish: serializeWish(res.rows[0]),
    },
    201
  );
});

// ---------------------------------------------------------------------------
// ADMIN AUTH & PROTECTED ROUTES
// ---------------------------------------------------------------------------

app.post('/api/admin/login', async (c) => {
  if (!TOKEN_SECRET) {
    return c.json({ message: 'ADMIN_TOKEN_SECRET belum dikonfigurasi di server.' }, 500);
  }
  const body = await c.req.json().catch(() => null);
  const email = String(body?.email || '').trim().toLowerCase();
  const password = String(body?.password || '');

  if (!email || !password) {
    return c.json({ message: 'Email dan kata sandi wajib diisi.' }, 422);
  }

  const userRes = await pool.query(
    'SELECT id, name, email, password_hash, is_admin FROM admin_users WHERE LOWER(email) = $1 LIMIT 1',
    [email]
  );
  const user = userRes.rows[0];
  if (!user || !user.is_admin || !verifyPassword(password, user.password_hash)) {
    return c.json({ message: 'Email atau kata sandi tidak sesuai.' }, 401);
  }

  const token = signToken({ sub: user.id, email: user.email, name: user.name }, TOKEN_SECRET, 86400 * 7);
  return c.json({
    token,
    user: { id: user.id, name: user.name, email: user.email },
  });
});

app.use('/api/admin/*', async (c, next) => {
  if (c.req.path === '/api/admin/login' || c.req.method === 'OPTIONS') {
    return next();
  }
  if (!TOKEN_SECRET) {
    return c.json({ message: 'Server auth belum siap.' }, 500);
  }
  const auth = c.req.header('Authorization') || '';
  const token = auth.startsWith('Bearer ') ? auth.slice(7).trim() : '';
  const payload = verifyToken(token, TOKEN_SECRET);
  if (!payload) {
    return c.json({ message: 'Sesi admin tidak valid atau sudah kedaluwarsa. Silakan login kembali.' }, 401);
  }
  c.set('admin', payload);
  await next();
});

app.get('/api/admin/me', (c) => c.json({ user: c.get('admin') }));

app.get('/api/admin/dashboard', async (c) => {
  const [guestStats, rsvpStats, wishStats, recentRsvps, recentWishes] = await Promise.all([
    pool.query(`SELECT COUNT(*)::int AS total, COUNT(*) FILTER (WHERE sent_at IS NOT NULL)::int AS sent FROM guests`),
    pool.query(`
      SELECT
        COUNT(*)::int AS total,
        COUNT(*) FILTER (WHERE attendance_status = 'hadir')::int AS hadir_count,
        COALESCE(SUM(guest_count) FILTER (WHERE attendance_status = 'hadir'), 0)::int AS hadir_pax,
        COUNT(*) FILTER (WHERE attendance_status = 'ragu')::int AS ragu_count,
        COUNT(*) FILTER (WHERE attendance_status = 'tidak_hadir')::int AS tidak_hadir_count
      FROM rsvps
    `),
    pool.query(`
      SELECT
        COUNT(*)::int AS total,
        COUNT(*) FILTER (WHERE is_approved = TRUE)::int AS approved,
        COUNT(*) FILTER (WHERE is_approved = FALSE)::int AS hidden
      FROM wishes
    `),
    pool.query('SELECT * FROM rsvps ORDER BY created_at DESC LIMIT 6'),
    pool.query('SELECT * FROM wishes ORDER BY created_at DESC LIMIT 6'),
  ]);

  return c.json({
    stats: {
      guests_total: guestStats.rows[0].total,
      guests_sent: guestStats.rows[0].sent,
      rsvps_total: rsvpStats.rows[0].total,
      hadir_count: rsvpStats.rows[0].hadir_count,
      hadir_pax: rsvpStats.rows[0].hadir_pax,
      ragu_count: rsvpStats.rows[0].ragu_count,
      tidak_hadir_count: rsvpStats.rows[0].tidak_hadir_count,
      wishes_total: wishStats.rows[0].total,
      wishes_approved: wishStats.rows[0].approved,
      wishes_hidden: wishStats.rows[0].hidden,
    },
    recent_rsvps: recentRsvps.rows,
    recent_wishes: recentWishes.rows.map(serializeWish),
  });
});

// Media Upload & Library (stored persistently in Neon PostgreSQL)
app.get('/api/admin/media', async (c) => {
  const res = await pool.query(
    'SELECT id, filename, mime_type, size_bytes, created_at FROM media_files ORDER BY id DESC LIMIT 100'
  );
  const origin = new URL(c.req.url).origin;
  return c.json({
    items: res.rows.map((r) => ({
      ...r,
      url: `${origin}/api/media/${r.id}`,
      is_audio: String(r.mime_type || '').startsWith('audio/'),
    })),
  });
});

app.post('/api/admin/upload', async (c) => {
  const ct = c.req.header('content-type') || '';
  let filename = 'upload';
  let mimeType = '';
  let buffer: Buffer | null = null;

  if (ct.includes('multipart/form-data')) {
    const form = await c.req.formData().catch(() => null);
    const file = form?.get('file');
    if (!(file instanceof File)) {
      return c.json({ message: 'File tidak ditemukan pada permintaan upload.' }, 422);
    }
    filename = String(file.name || 'upload').slice(0, 200);
    mimeType = String(file.type || '').toLowerCase();
    buffer = Buffer.from(await file.arrayBuffer());
  } else {
    const body = await c.req.json().catch(() => null);
    if (!body?.data_url || typeof body.data_url !== 'string') {
      return c.json({ message: 'Format upload tidak valid.' }, 422);
    }
    const match = body.data_url.match(/^data:([^;]+);base64,(.+)$/);
    if (!match) {
      return c.json({ message: 'Format data URL base64 tidak valid.' }, 422);
    }
    mimeType = match[1].toLowerCase().trim();
    filename = String(body.filename || 'upload').slice(0, 200);
    buffer = Buffer.from(match[2], 'base64');
  }

  if (!ALLOWED_MIME_TYPES.has(mimeType)) {
    return c.json(
      { message: `Tipe file "${mimeType || 'tidak diketahui'}" tidak didukung. Gunakan JPG, PNG, WebP, GIF, MP3, WAV, OGG, atau M4A.` },
      422
    );
  }
  const isAudio = mimeType.startsWith('audio/');
  const maxBytes = isAudio ? MAX_AUDIO_BYTES : MAX_IMAGE_BYTES;
  if (!buffer || buffer.byteLength === 0) {
    return c.json({ message: 'File kosong.' }, 422);
  }
  if (buffer.byteLength > maxBytes) {
    const mb = Math.round(maxBytes / (1024 * 1024));
    return c.json({ message: `Ukuran file melebihi batas ${mb} MB.` }, 422);
  }

  const ins = await pool.query(
    `INSERT INTO media_files (filename, mime_type, size_bytes, data, created_at)
     VALUES ($1, $2, $3, $4, NOW())
     RETURNING id, filename, mime_type, size_bytes, created_at`,
    [filename, mimeType, buffer.byteLength, buffer]
  );
  const row = ins.rows[0];
  const origin = new URL(c.req.url).origin;
  return c.json(
    {
      message: 'File berhasil diunggah!',
      item: {
        ...row,
        url: `${origin}/api/media/${row.id}`,
        is_audio: isAudio,
      },
    },
    201
  );
});

app.delete('/api/admin/media/:id', async (c) => {
  const id = Number.parseInt(c.req.param('id'), 10);
  if (!Number.isFinite(id) || id <= 0) {
    return c.json({ message: 'ID media tidak valid.' }, 400);
  }
  await pool.query('DELETE FROM media_files WHERE id = $1', [id]);
  return c.json({ message: 'File media dihapus dari perpustakaan.' });
});

// Change admin password
app.put('/api/admin/password', async (c) => {
  const admin = c.get('admin');
  const body = await c.req.json().catch(() => null);
  const currentPassword = String(body?.current_password || '');
  const newPassword = String(body?.new_password || '');
  if (!currentPassword || newPassword.length < 8) {
    return c.json({ message: 'Kata sandi saat ini wajib diisi dan kata sandi baru minimal 8 karakter.' }, 422);
  }
  const uRes = await pool.query('SELECT id, password_hash FROM admin_users WHERE id = $1 LIMIT 1', [admin.sub]);
  const user = uRes.rows[0];
  if (!user || !verifyPassword(currentPassword, user.password_hash)) {
    return c.json({ message: 'Kata sandi saat ini salah.' }, 401);
  }
  await pool.query('UPDATE admin_users SET password_hash = $1, updated_at = NOW() WHERE id = $2', [
    hashPassword(newPassword),
    admin.sub,
  ]);
  return c.json({ message: 'Kata sandi admin berhasil diperbarui.' });
});

// Settings
app.get('/api/admin/settings', async (c) => {
  const res = await pool.query('SELECT * FROM wedding_settings ORDER BY id ASC LIMIT 1');
  if (!res.rows[0]) return c.json({ message: 'Pengaturan tidak ditemukan.' }, 404);
  return c.json({ setting: serializeSetting(res.rows[0]) });
});

app.put('/api/admin/settings', async (c) => {
  const body = await c.req.json().catch(() => null);
  if (!body || typeof body !== 'object') return c.json({ message: 'Body tidak valid.' }, 400);

  const curRes = await pool.query('SELECT id FROM wedding_settings ORDER BY id ASC LIMIT 1');
  const id = curRes.rows[0]?.id;
  if (!id) return c.json({ message: 'Pengaturan belum diinisialisasi.' }, 404);

  const allowedFields = [
    'site_title',
    'monogram_initials',
    'couple_display_order',
    'cover_subtitle',
    'bride_nickname',
    'bride_full_name',
    'bride_title',
    'bride_child_order',
    'bride_father',
    'bride_mother',
    'bride_instagram',
    'bride_bio',
    'bride_photo_path',
    'groom_nickname',
    'groom_full_name',
    'groom_title',
    'groom_child_order',
    'groom_father',
    'groom_mother',
    'groom_instagram',
    'groom_bio',
    'groom_photo_path',
    'hero_photo_path',
    'og_image_path',
    'meta_description',
    'primary_event_datetime',
    'timezone',
    'show_javanese_pasaran',
    'opening_greeting',
    'opening_subgreeting',
    'opening_message',
    'quote_text',
    'quote_source',
    'closing_greeting',
    'closing_message',
    'closing_families_note',
    'music_url',
    'music_title',
    'video_youtube_url',
    'dresscode_title',
    'dresscode_description',
    'dresscode_swatches',
    'guest_notes',
    'parking_info',
    'venue_access_info',
    'rsvp_enabled',
    'rsvp_max_pax',
    'rsvp_deadline_note',
    'show_love_story',
    'show_gallery',
    'show_video',
    'show_dress_code',
    'show_wishes_attendance_badge',
    'wa_template',
  ];

  const jsonFields = new Set(['dresscode_swatches', 'guest_notes']);
  const boolFields = new Set([
    'show_javanese_pasaran',
    'rsvp_enabled',
    'show_love_story',
    'show_gallery',
    'show_video',
    'show_dress_code',
    'show_wishes_attendance_badge',
  ]);
  const urlFields = new Set([
    'bride_photo_path',
    'groom_photo_path',
    'hero_photo_path',
    'og_image_path',
    'music_url',
  ]);
  const updates: string[] = [];
  const values: unknown[] = [];

  for (const field of allowedFields) {
    if (Object.prototype.hasOwnProperty.call(body, field)) {
      let val: unknown = body[field];
      if (jsonFields.has(field)) {
        val = JSON.stringify(Array.isArray(val) ? val : []);
      } else if (boolFields.has(field)) {
        val = Boolean(val);
      } else if (field === 'rsvp_max_pax') {
        val = Math.max(1, Math.min(20, Number.parseInt(String(val ?? '5'), 10) || 5));
      } else if (field === 'primary_event_datetime') {
        val = val ? String(val).trim() : null;
      } else if (urlFields.has(field)) {
        val = val ? safeUrl(String(val)) : null;
      } else if (field === 'bride_instagram' || field === 'groom_instagram' || field === 'video_youtube_url') {
        val = val ? safeHttpUrl(String(val)) : null;
      } else if (val === '') {
        val = null;
      }
      values.push(val);
      updates.push(`${field} = $${values.length}`);
    }
  }
  if (updates.length === 0) return c.json({ message: 'Tidak ada perubahan.' }, 400);

  values.push(id);
  const res = await pool.query(
    `UPDATE wedding_settings SET ${updates.join(', ')}, updated_at = NOW() WHERE id = $${values.length} RETURNING *`,
    values
  );
  return c.json({ message: 'Pengaturan undangan berhasil disimpan.', setting: serializeSetting(res.rows[0]) });
});

// Events CRUD
app.get('/api/admin/events', async (c) => {
  const res = await pool.query('SELECT * FROM events ORDER BY sort_order ASC, id ASC');
  return c.json({
    items: res.rows.map((e) => ({
      ...e,
      event_date: e.event_date instanceof Date ? e.event_date.toISOString().slice(0, 10) : String(e.event_date).slice(0, 10),
    })),
  });
});

app.post('/api/admin/events', async (c) => {
  const b = await c.req.json().catch(() => null);
  if (!b?.title || !b?.event_date || !b?.start_time || !b?.venue_name || !b?.address) {
    return c.json({ message: 'Judul, tanggal, jam mulai, lokasi, dan alamat wajib diisi.' }, 422);
  }
  const slug = slugify(b.slug || b.title) || `acara-${Date.now()}`;
  const res = await pool.query(
    `INSERT INTO events (title, slug, event_date, start_time, end_time, is_until_finish, venue_name, address, maps_url, description, sort_order, is_active, created_at, updated_at)
     VALUES ($1,$2,$3,$4,$5,$6,$7,$8,$9,$10,$11,$12,NOW(),NOW()) RETURNING *`,
    [
      b.title,
      slug,
      b.event_date,
      b.start_time,
      b.end_time || null,
      Boolean(b.is_until_finish),
      b.venue_name,
      b.address,
      safeHttpUrl(b.maps_url),
      b.description || null,
      Number(b.sort_order || 0),
      b.is_active !== false,
    ]
  );
  return c.json({ message: 'Acara ditambahkan.', item: res.rows[0] }, 201);
});

app.put('/api/admin/events/:id', async (c) => {
  const id = Number(c.req.param('id'));
  const b = await c.req.json().catch(() => null);
  if (!b?.title || !b?.event_date || !b?.start_time || !b?.venue_name || !b?.address) {
    return c.json({ message: 'Judul, tanggal, jam mulai, lokasi, dan alamat wajib diisi.' }, 422);
  }
  const slug = slugify(b.slug || b.title) || `acara-${id}`;
  const res = await pool.query(
    `UPDATE events SET title=$1, slug=$2, event_date=$3, start_time=$4, end_time=$5, is_until_finish=$6,
     venue_name=$7, address=$8, maps_url=$9, description=$10, sort_order=$11, is_active=$12, updated_at=NOW()
     WHERE id=$13 RETURNING *`,
    [
      b.title,
      slug,
      b.event_date,
      b.start_time,
      b.end_time || null,
      Boolean(b.is_until_finish),
      b.venue_name,
      b.address,
      safeHttpUrl(b.maps_url),
      b.description || null,
      Number(b.sort_order || 0),
      b.is_active !== false,
      id,
    ]
  );
  if (!res.rows[0]) return c.json({ message: 'Acara tidak ditemukan.' }, 404);
  return c.json({ message: 'Acara diperbarui.', item: res.rows[0] });
});

app.delete('/api/admin/events/:id', async (c) => {
  const id = Number(c.req.param('id'));
  await pool.query('DELETE FROM events WHERE id = $1', [id]);
  return c.json({ message: 'Acara dihapus.' });
});

// Love Stories CRUD
app.get('/api/admin/stories', async (c) => {
  const res = await pool.query('SELECT * FROM love_stories ORDER BY sort_order ASC, id ASC');
  return c.json({ items: res.rows });
});

app.post('/api/admin/stories', async (c) => {
  const b = await c.req.json().catch(() => null);
  if (!b?.title || !b?.story) return c.json({ message: 'Judul dan cerita wajib diisi.' }, 422);
  const res = await pool.query(
    `INSERT INTO love_stories (period_label, title, story, photo_path, sort_order, is_active, created_at, updated_at)
     VALUES ($1,$2,$3,$4,$5,$6,NOW(),NOW()) RETURNING *`,
    [b.period_label || '', b.title, b.story, safeUrl(b.photo_path), Number(b.sort_order || 0), b.is_active !== false]
  );
  return c.json({ message: 'Kisah ditambahkan.', item: res.rows[0] }, 201);
});

app.put('/api/admin/stories/:id', async (c) => {
  const id = Number(c.req.param('id'));
  const b = await c.req.json().catch(() => null);
  if (!b?.title || !b?.story) return c.json({ message: 'Judul dan cerita wajib diisi.' }, 422);
  const res = await pool.query(
    `UPDATE love_stories SET period_label=$1, title=$2, story=$3, photo_path=$4, sort_order=$5, is_active=$6, updated_at=NOW()
     WHERE id=$7 RETURNING *`,
    [b.period_label || '', b.title, b.story, safeUrl(b.photo_path), Number(b.sort_order || 0), b.is_active !== false, id]
  );
  if (!res.rows[0]) return c.json({ message: 'Kisah tidak ditemukan.' }, 404);
  return c.json({ message: 'Kisah diperbarui.', item: res.rows[0] });
});

app.delete('/api/admin/stories/:id', async (c) => {
  await pool.query('DELETE FROM love_stories WHERE id = $1', [Number(c.req.param('id'))]);
  return c.json({ message: 'Kisah dihapus.' });
});

// Gallery CRUD
app.get('/api/admin/gallery', async (c) => {
  const res = await pool.query('SELECT * FROM gallery_items ORDER BY sort_order ASC, id ASC');
  return c.json({ items: res.rows });
});

app.post('/api/admin/gallery', async (c) => {
  const b = await c.req.json().catch(() => null);
  const imagePath = safeUrl(b?.image_path);
  if (!imagePath) return c.json({ message: 'URL foto galeri wajib valid (https:// atau images/...).' }, 422);
  const res = await pool.query(
    `INSERT INTO gallery_items (title, caption, image_path, orientation, sort_order, is_active, created_at, updated_at)
     VALUES ($1,$2,$3,$4,$5,$6,NOW(),NOW()) RETURNING *`,
    [b.title || null, b.caption || null, imagePath, b.orientation || 'portrait', Number(b.sort_order || 0), b.is_active !== false]
  );
  return c.json({ message: 'Foto galeri ditambahkan.', item: res.rows[0] }, 201);
});

app.put('/api/admin/gallery/:id', async (c) => {
  const id = Number(c.req.param('id'));
  const b = await c.req.json().catch(() => null);
  const imagePath = safeUrl(b?.image_path);
  if (!imagePath) return c.json({ message: 'URL foto galeri wajib valid.' }, 422);
  const res = await pool.query(
    `UPDATE gallery_items SET title=$1, caption=$2, image_path=$3, orientation=$4, sort_order=$5, is_active=$6, updated_at=NOW()
     WHERE id=$7 RETURNING *`,
    [b.title || null, b.caption || null, imagePath, b.orientation || 'portrait', Number(b.sort_order || 0), b.is_active !== false, id]
  );
  if (!res.rows[0]) return c.json({ message: 'Foto tidak ditemukan.' }, 404);
  return c.json({ message: 'Foto diperbarui.', item: res.rows[0] });
});

app.delete('/api/admin/gallery/:id', async (c) => {
  await pool.query('DELETE FROM gallery_items WHERE id = $1', [Number(c.req.param('id'))]);
  return c.json({ message: 'Foto dihapus.' });
});

// Guests CRUD & CSV export
app.get('/api/admin/guests', async (c) => {
  const q = String(c.req.query('q') || '').trim();
  const res = q
    ? await pool.query(
        'SELECT * FROM guests WHERE LOWER(name) LIKE LOWER($1) OR LOWER(COALESCE(category, \'\')) LIKE LOWER($1) ORDER BY created_at DESC, id DESC',
        [`%${q}%`]
      )
    : await pool.query('SELECT * FROM guests ORDER BY created_at DESC, id DESC');
  return c.json({ items: res.rows });
});

app.get('/api/admin/guests/export', async (c) => {
  const res = await pool.query('SELECT name, category, phone, max_pax, sent_at, notes FROM guests ORDER BY name ASC');
  const lines = [['Nama', 'Kategori', 'No WhatsApp', 'Maks Pax', 'Waktu Kirim', 'Catatan'].map(csvCell).join(',')];
  for (const r of res.rows) {
    lines.push([r.name, r.category, r.phone, r.max_pax, r.sent_at || '', r.notes || ''].map(csvCell).join(','));
  }
  return new Response('\uFEFF' + lines.join('\r\n'), {
    headers: {
      'Content-Type': 'text/csv; charset=utf-8',
      'Content-Disposition': 'attachment; filename="daftar-tamu.csv"',
    },
  });
});

app.post('/api/admin/guests', async (c) => {
  const b = await c.req.json().catch(() => null);
  if (!b?.name) return c.json({ message: 'Nama tamu wajib diisi.' }, 422);
  const slug = slugify(b.name) || `tamu-${Date.now()}`;
  const res = await pool.query(
    `INSERT INTO guests (name, slug, category, phone, max_pax, notes, created_at, updated_at)
     VALUES ($1,$2,$3,$4,$5,$6,NOW(),NOW()) RETURNING *`,
    [b.name, slug, b.category || null, b.phone || null, Number(b.max_pax || 2), b.notes || null]
  );
  return c.json({ message: 'Tamu ditambahkan.', item: res.rows[0] }, 201);
});

app.put('/api/admin/guests/:id', async (c) => {
  const id = Number(c.req.param('id'));
  const b = await c.req.json().catch(() => null);
  if (!b?.name) return c.json({ message: 'Nama tamu wajib diisi.' }, 422);
  const slug = slugify(b.name) || `tamu-${id}`;
  const res = await pool.query(
    `UPDATE guests SET name=$1, slug=$2, category=$3, phone=$4, max_pax=$5, notes=$6, updated_at=NOW()
     WHERE id=$7 RETURNING *`,
    [b.name, slug, b.category || null, b.phone || null, Number(b.max_pax || 2), b.notes || null, id]
  );
  if (!res.rows[0]) return c.json({ message: 'Tamu tidak ditemukan.' }, 404);
  return c.json({ message: 'Data tamu diperbarui.', item: res.rows[0] });
});

app.post('/api/admin/guests/:id/mark-sent', async (c) => {
  const id = Number(c.req.param('id'));
  const res = await pool.query(
    'UPDATE guests SET sent_at = NOW(), updated_at = NOW() WHERE id = $1 RETURNING *',
    [id]
  );
  if (!res.rows[0]) return c.json({ message: 'Tamu tidak ditemukan.' }, 404);
  return c.json({ message: 'Ditandai terkirim.', item: res.rows[0] });
});

app.delete('/api/admin/guests/:id', async (c) => {
  await pool.query('DELETE FROM guests WHERE id = $1', [Number(c.req.param('id'))]);
  return c.json({ message: 'Tamu dihapus.' });
});

// RSVPs
app.get('/api/admin/rsvps', async (c) => {
  const status = String(c.req.query('status') || '').trim();
  const res = ['hadir', 'ragu', 'tidak_hadir'].includes(status)
    ? await pool.query('SELECT * FROM rsvps WHERE attendance_status = $1 ORDER BY created_at DESC', [status])
    : await pool.query('SELECT * FROM rsvps ORDER BY created_at DESC');
  return c.json({ items: res.rows });
});

app.get('/api/admin/rsvps/export', async (c) => {
  const res = await pool.query('SELECT name, phone, attendance_status, guest_count, message, submitted_at FROM rsvps ORDER BY created_at DESC');
  const lines = [['Nama', 'No WhatsApp', 'Status', 'Jumlah Tamu', 'Pesan', 'Waktu Kirim'].map(csvCell).join(',')];
  for (const r of res.rows) {
    lines.push([r.name, r.phone || '', STATUS_LABELS[r.attendance_status] || r.attendance_status, r.guest_count, r.message || '', r.submitted_at || ''].map(csvCell).join(','));
  }
  return new Response('\uFEFF' + lines.join('\r\n'), {
    headers: {
      'Content-Type': 'text/csv; charset=utf-8',
      'Content-Disposition': 'attachment; filename="rekap-rsvp.csv"',
    },
  });
});

app.delete('/api/admin/rsvps/:id', async (c) => {
  await pool.query('DELETE FROM rsvps WHERE id = $1', [Number(c.req.param('id'))]);
  return c.json({ message: 'Data RSVP dihapus.' });
});

// Wishes moderation
app.get('/api/admin/wishes', async (c) => {
  const res = await pool.query('SELECT * FROM wishes ORDER BY created_at DESC, id DESC');
  return c.json({ items: res.rows.map(serializeWish) });
});

app.patch('/api/admin/wishes/:id/toggle', async (c) => {
  const id = Number(c.req.param('id'));
  const res = await pool.query(
    'UPDATE wishes SET is_approved = NOT is_approved, updated_at = NOW() WHERE id = $1 RETURNING *',
    [id]
  );
  if (!res.rows[0]) return c.json({ message: 'Ucapan tidak ditemukan.' }, 404);
  return c.json({ message: 'Status tampil ucapan diperbarui.', item: serializeWish(res.rows[0]) });
});

app.delete('/api/admin/wishes/:id', async (c) => {
  await pool.query('DELETE FROM wishes WHERE id = $1', [Number(c.req.param('id'))]);
  return c.json({ message: 'Ucapan dihapus.' });
});

app.notFound((c) => c.json({ message: 'Endpoint tidak ditemukan.' }, 404));
app.onError((err, c) => {
  console.error('[undangan-api] Error:', err);
  return c.json({ message: 'Terjadi kesalahan pada server.' }, 500);
});

export default app;
