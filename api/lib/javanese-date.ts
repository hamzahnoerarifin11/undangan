export const DAYS_ID = [
  'Minggu',
  'Senin',
  'Selasa',
  'Rabu',
  'Kamis',
  'Jumat',
  'Sabtu',
] as const;

export const MONTHS_ID = [
  '',
  'Januari',
  'Februari',
  'Maret',
  'April',
  'Mei',
  'Juni',
  'Juli',
  'Agustus',
  'September',
  'Oktober',
  'November',
  'Desember',
] as const;

/**
 * Pasaran cycle starting from 1970-01-01 (Kamis Wage -> index 3).
 * Verified: 2024-01-01 is Senin Pahing ((19723 + 3) % 5 = 1 -> Pahing).
 */
export const PASARAN = ['Legi', 'Pahing', 'Pon', 'Wage', 'Kliwon'] as const;

export const TZ_LABELS: Record<string, string> = {
  'Asia/Jakarta': 'WIB',
  'Asia/Makassar': 'WITA',
  'Asia/Jayapura': 'WIT',
};

export const TZ_OFFSETS: Record<string, string> = {
  'Asia/Jakarta': '+07:00',
  'Asia/Makassar': '+08:00',
  'Asia/Jayapura': '+09:00',
};

export function timezoneLabel(tz?: string | null): string {
  return TZ_LABELS[tz || 'Asia/Jakarta'] ?? 'WIB';
}

export function getDatePartsInTz(input: string | Date, tz = 'Asia/Jakarta') {
  const date = input instanceof Date ? input : new Date(input);
  if (Number.isNaN(date.getTime())) {
    return getDatePartsInTz(new Date(), tz);
  }
  const fmt = new Intl.DateTimeFormat('en-CA', {
    timeZone: tz,
    year: 'numeric',
    month: '2-digit',
    day: '2-digit',
    hour: '2-digit',
    minute: '2-digit',
    second: '2-digit',
    hour12: false,
  });
  const map: Record<string, string> = {};
  for (const part of fmt.formatToParts(date)) {
    map[part.type] = part.value;
  }
  const year = Number(map.year);
  const month = Number(map.month);
  const day = Number(map.day);
  const hour = Number(map.hour === '24' ? '0' : map.hour);
  const minute = Number(map.minute);
  const utcDay = new Date(Date.UTC(year, month - 1, day)).getUTCDay();
  return { year, month, day, hour, minute, dayOfWeek: utcDay };
}

export function parseLocalDateStr(dateStr: string): { year: number; month: number; day: number } {
  const m = String(dateStr).slice(0, 10).match(/^(\d{4})-(\d{2})-(\d{2})$/);
  if (!m) {
    const now = getDatePartsInTz(new Date());
    return { year: now.year, month: now.month, day: now.day };
  }
  return { year: Number(m[1]), month: Number(m[2]), day: Number(m[3]) };
}

export function pasaranFromYmd(year: number, month: number, day: number): string {
  const targetMs = Date.UTC(year, month - 1, day);
  const days = Math.floor(targetMs / 86400000);
  const index = (((days + 3) % 5) + 5) % 5;
  return PASARAN[index];
}

export function formatFullDateStr(dateStr: string, withPasaran = true): string {
  const { year, month, day } = parseLocalDateStr(dateStr);
  const dow = new Date(Date.UTC(year, month - 1, day)).getUTCDay();
  const dayLabel = withPasaran ? `${DAYS_ID[dow]} ${pasaranFromYmd(year, month, day)}` : DAYS_ID[dow];
  return `${dayLabel}, ${day} ${MONTHS_ID[month]} ${year}`;
}

export function formatShortDateStr(dateStr: string): string {
  const { year, month, day } = parseLocalDateStr(dateStr);
  return `${String(day).padStart(2, '0')} . ${String(month).padStart(2, '0')} . ${year}`;
}

export function formatDateIndo(date: Date): string {
  const p = getDatePartsInTz(date, 'Asia/Jakarta');
  return `${p.day} ${MONTHS_ID[p.month]} ${p.year}`;
}

export function relativeTimeIndo(input: string | Date): string {
  const date = input instanceof Date ? input : new Date(input);
  if (Number.isNaN(date.getTime())) return '';
  const diffSeconds = Math.max(0, Math.floor((Date.now() - date.getTime()) / 1000));
  if (diffSeconds < 60) return 'Baru saja';
  if (diffSeconds < 3600) return `${Math.floor(diffSeconds / 60)} menit lalu`;
  if (diffSeconds < 86400) return `${Math.floor(diffSeconds / 3600)} jam lalu`;
  if (diffSeconds < 604800) return `${Math.floor(diffSeconds / 86400)} hari lalu`;
  if (diffSeconds < 2592000) return `${Math.floor(diffSeconds / 604800)} minggu lalu`;
  return formatDateIndo(date);
}

export function formatTimeRange(
  startTime: string,
  endTime: string | null | undefined,
  isUntilFinish: boolean,
  tz: string
): string {
  const s = String(startTime).slice(0, 5);
  const label = timezoneLabel(tz);
  if (isUntilFinish || !endTime) {
    return `${s} ${label} – Selesai`;
  }
  const e = String(endTime).slice(0, 5);
  return `${s} – ${e} ${label}`;
}

function toUtcIcsTimestamp(dateStr: string, timeStr: string, tz: string): string {
  const { year, month, day } = parseLocalDateStr(dateStr);
  const [hh = '08', mm = '00'] = String(timeStr).split(':');
  const offset = TZ_OFFSETS[tz] ?? '+07:00';
  const iso = `${String(year).padStart(4, '0')}-${String(month).padStart(2, '0')}-${String(day).padStart(2, '0')}T${hh.padStart(2, '0')}:${mm.padStart(2, '0')}:00${offset}`;
  const d = new Date(iso);
  return d.toISOString().replace(/[-:]/g, '').replace(/\.\d{3}Z$/, 'Z');
}

function addHoursIcs(dateStr: string, timeStr: string, tz: string, hoursToAdd: number): string {
  const { year, month, day } = parseLocalDateStr(dateStr);
  const [hh = '08', mm = '00'] = String(timeStr).split(':');
  const offset = TZ_OFFSETS[tz] ?? '+07:00';
  const iso = `${String(year).padStart(4, '0')}-${String(month).padStart(2, '0')}-${String(day).padStart(2, '0')}T${hh.padStart(2, '0')}:${mm.padStart(2, '0')}:00${offset}`;
  const d = new Date(new Date(iso).getTime() + hoursToAdd * 3600 * 1000);
  return d.toISOString().replace(/[-:]/g, '').replace(/\.\d{3}Z$/, 'Z');
}

export function buildGoogleCalendarUrl(
  event: {
    title: string;
    event_date: string;
    start_time: string;
    end_time?: string | null;
    is_until_finish?: boolean;
    venue_name: string;
    address: string;
    description?: string | null;
  },
  coupleNames: string,
  tz: string
): string {
  const start = toUtcIcsTimestamp(event.event_date, event.start_time, tz);
  const end =
    !event.is_until_finish && event.end_time
      ? toUtcIcsTimestamp(event.event_date, event.end_time, tz)
      : addHoursIcs(event.event_date, event.start_time, tz, 2);

  const params = new URLSearchParams({
    action: 'TEMPLATE',
    text: `${event.title} – ${coupleNames}`,
    dates: `${start}/${end}`,
    details: event.description || `Undangan Pernikahan ${coupleNames}`,
    location: `${event.venue_name}, ${event.address}`,
  });
  return `https://calendar.google.com/calendar/render?${params.toString()}`;
}

export function buildIcsContent(
  event: {
    slug: string;
    title: string;
    event_date: string;
    start_time: string;
    end_time?: string | null;
    is_until_finish?: boolean;
    venue_name: string;
    address: string;
    description?: string | null;
  },
  coupleNames: string,
  tz: string
): string {
  const esc = (v: string) =>
    v.replace(/\\/g, '\\\\').replace(/;/g, '\\;').replace(/,/g, '\\,').replace(/\r?\n/g, '\\n');

  const start = toUtcIcsTimestamp(event.event_date, event.start_time, tz);
  const end =
    !event.is_until_finish && event.end_time
      ? toUtcIcsTimestamp(event.event_date, event.end_time, tz)
      : addHoursIcs(event.event_date, event.start_time, tz, 2);
  const dtStamp = new Date().toISOString().replace(/[-:]/g, '').replace(/\.\d{3}Z$/, 'Z');

  return [
    'BEGIN:VCALENDAR',
    'VERSION:2.0',
    'PRODID:-//Undangan Jawa Modern//ID',
    'CALSCALE:GREGORIAN',
    'METHOD:PUBLISH',
    'BEGIN:VEVENT',
    `UID:${event.slug}@undangan-jawa-modern`,
    `DTSTAMP:${dtStamp}`,
    `DTSTART:${start}`,
    `DTEND:${end}`,
    `SUMMARY:${esc(`${event.title} – ${coupleNames}`)}`,
    `DESCRIPTION:${esc(event.description || `Undangan Pernikahan ${coupleNames}`)}`,
    `LOCATION:${esc(`${event.venue_name}, ${event.address}`)}`,
    'END:VEVENT',
    'END:VCALENDAR',
  ].join('\r\n');
}
