import Alpine from 'alpinejs';
import { API_BASE_URL } from './config';
import { DEFAULT_INVITATION_DATA } from './default-data';

const DAYS_ID = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
const MONTHS_ID = [
  '', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
  'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
];
const PASARAN = ['Legi', 'Pahing', 'Pon', 'Wage', 'Kliwon'];

function parseYmd(dateStr: string) {
  const m = String(dateStr || '').slice(0, 10).match(/^(\d{4})-(\d{2})-(\d{2})$/);
  if (!m) {
    const n = new Date();
    return { year: n.getFullYear(), month: n.getMonth() + 1, day: n.getDate() };
  }
  return { year: Number(m[1]), month: Number(m[2]), day: Number(m[3]) };
}

function formatFullDateClient(dateStr: string, withPasaran = true): string {
  const { year, month, day } = parseYmd(dateStr);
  const ms = Date.UTC(year, month - 1, day);
  const dow = new Date(ms).getUTCDay();
  const days = Math.floor(ms / 86400000);
  const p = PASARAN[(((days + 3) % 5) + 5) % 5];
  const dayLabel = withPasaran ? `${DAYS_ID[dow]} ${p}` : DAYS_ID[dow];
  return `${dayLabel}, ${day} ${MONTHS_ID[month]} ${year}`;
}

function formatShortDateClient(dateStr: string): string {
  const { year, month, day } = parseYmd(dateStr);
  return `${String(day).padStart(2, '0')} . ${String(month).padStart(2, '0')} . ${year}`;
}

function formatTimeHm(iso: string, tz: string): string {
  try {
    const d = new Date(iso);
    return new Intl.DateTimeFormat('id-ID', {
      timeZone: tz || 'Asia/Jakarta',
      hour: '2-digit',
      minute: '2-digit',
      hour12: false,
    }).format(d).replace('.', ':');
  } catch {
    return '08:00';
  }
}

function registerScrollReveal() {
  const elements = document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale');
  if (!elements.length) return;
  if (!('IntersectionObserver' in window)) {
    elements.forEach((el) => el.classList.add('is-visible'));
    return;
  }
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.06, rootMargin: '0px 0px -16px 0px' }
  );
  elements.forEach((el) => observer.observe(el));

  // Cross-device safety net: ensure elements already in/near viewport never stay stuck invisible
  const revealVisible = () => {
    const vh = window.innerHeight || document.documentElement.clientHeight;
    elements.forEach((el) => {
      const rect = el.getBoundingClientRect();
      if (rect.top < vh * 1.15 && rect.bottom > -vh * 0.25) {
        el.classList.add('is-visible');
      }
    });
  };
  revealVisible();
  window.addEventListener('scroll', revealVisible, { passive: true });
}

function lockPageScroll(locked: boolean) {
  document.documentElement.classList.toggle('cover-locked', locked);
  document.body.classList.toggle('cover-locked', locked);
  if (locked) {
    window.scrollTo(0, 0);
  }
}

function buildDeviceIcs(ev: any, coupleNames: string, tz: string): string {
  const esc = (v: string) =>
    String(v || '').replace(/\\/g, '\\\\').replace(/;/g, '\\;').replace(/,/g, '\\,').replace(/\r?\n/g, '\\n');
  const offset = tz === 'Asia/Makassar' ? '+08:00' : tz === 'Asia/Jayapura' ? '+09:00' : '+07:00';
  const dStr = String(ev.event_date || '').slice(0, 10);
  const startHm = String(ev.start_time || '08:00').slice(0, 5);
  const startDate = new Date(`${dStr}T${startHm}:00${offset}`);
  const endDate =
    !ev.is_until_finish && ev.end_time
      ? new Date(`${dStr}T${String(ev.end_time).slice(0, 5)}:00${offset}`)
      : new Date(startDate.getTime() + 2 * 3600000);
  const fmt = (d: Date) => d.toISOString().replace(/[-:]/g, '').replace(/\.\d{3}Z$/, 'Z');

  return [
    'BEGIN:VCALENDAR',
    'VERSION:2.0',
    'PRODID:-//Undangan Digital//ID',
    'CALSCALE:GREGORIAN',
    'METHOD:PUBLISH',
    'BEGIN:VEVENT',
    `UID:${ev.slug || 'acara'}-${Date.now()}@undangan`,
    `DTSTAMP:${fmt(new Date())}`,
    `DTSTART:${fmt(startDate)}`,
    `DTEND:${fmt(endDate)}`,
    `SUMMARY:${esc(`${ev.title} – ${coupleNames}`)}`,
    `DESCRIPTION:${esc(ev.description || `Undangan Pernikahan ${coupleNames}`)}`,
    `LOCATION:${esc(`${ev.venue_name}, ${ev.address}`)}`,
    'END:VEVENT',
    'END:VCALENDAR',
  ].join('\r\n');
}

function buildGoogleCalLink(ev: any, coupleNames: string, tz: string): string {
  const offset = tz === 'Asia/Makassar' ? '+08:00' : tz === 'Asia/Jayapura' ? '+09:00' : '+07:00';
  const dStr = String(ev.event_date || '').slice(0, 10);
  const startHm = String(ev.start_time || '08:00').slice(0, 5);
  const startDate = new Date(`${dStr}T${startHm}:00${offset}`);
  const endDate =
    !ev.is_until_finish && ev.end_time
      ? new Date(`${dStr}T${String(ev.end_time).slice(0, 5)}:00${offset}`)
      : new Date(startDate.getTime() + 2 * 3600000);
  const fmt = (d: Date) => d.toISOString().replace(/[-:]/g, '').replace(/\.\d{3}Z$/, 'Z');
  const params = new URLSearchParams({
    action: 'TEMPLATE',
    text: `${ev.title} – ${coupleNames}`,
    dates: `${fmt(startDate)}/${fmt(endDate)}`,
    details: ev.description || `Undangan Pernikahan ${coupleNames}`,
    location: `${ev.venue_name}, ${ev.address}`,
  });
  return `https://calendar.google.com/calendar/render?${params.toString()}`;
}

function deepClone<T>(value: T): T {
  try {
    return JSON.parse(JSON.stringify(value));
  } catch {
    return value;
  }
}

function getGuestNameFromUrl(): string {
  const params = new URLSearchParams(window.location.search);
  const raw = params.get('to') || params.get('kepada') || '';
  return raw.replace(/\s+/g, ' ').trim().slice(0, 120);
}

(window as any).Alpine = Alpine;

Alpine.data('weddingApp', () => ({
  apiBase: API_BASE_URL.replace(/\/+$/, ''),
  loadingRemote: true,
  apiOnline: false,

  setting: deepClone(DEFAULT_INVITATION_DATA.setting),
  events: deepClone(DEFAULT_INVITATION_DATA.events),
  stories: deepClone(DEFAULT_INVITATION_DATA.stories),
  gallery: deepClone(DEFAULT_INVITATION_DATA.gallery),

  initialGuestName: getGuestNameFromUrl(),
  get displayGuestName(): string {
    return this.initialGuestName || 'Tamu Undangan';
  },

  coverOpen: true,
  isPlaying: false,
  activeSection: 'hero',
  scrollProgress: 0,
  toastMessage: '',
  toastTimer: null as any,
  touchLockHandler: null as ((e: TouchEvent) => void) | null,

  // Countdown
  countdownLabel: 'Menuju Hari Bahagia',
  countdownMode: 'counting' as 'counting' | 'today' | 'passed',
  days: '00',
  hours: '00',
  minutes: '00',
  seconds: '00',
  countdownInterval: null as any,

  // Lightbox
  lightboxOpen: false,
  lightboxIndex: 0,
  touchStartX: 0,
  touchEndX: 0,

  // RSVP form
  rsvpForm: {
    name: getGuestNameFromUrl(),
    phone: '',
    attendance_status: 'hadir',
    guest_count: 1,
    message: '',
    website: '',
  },
  rsvpSubmitting: false,
  rsvpSuccess: '',
  rsvpError: '',
  rsvpFieldErrors: {} as Record<string, string[]>,

  // Wishes
  wishModalOpen: false,
  wishForm: {
    name: getGuestNameFromUrl(),
    attendance_status: '',
    message: '',
    website: '',
  },
  wishSubmitting: false,
  wishError: '',
  wishFieldErrors: {} as Record<string, string[]>,

  wishes: [] as any[],
  wishesPage: 1,
  wishesHasMore: false,
  wishesTotal: 0,
  wishesLoading: false,

  get orderedProfiles(): any[] {
    const s = this.setting;
    const bride = {
      role: 'Mempelai Wanita',
      nickname: s.bride_nickname,
      full_name: s.bride_full_name,
      title: s.bride_title,
      child_order: s.bride_child_order,
      father: s.bride_father,
      mother: s.bride_mother,
      bio: s.bride_bio,
      photo: s.bride_photo_url || 'images/bride.jpg',
      instagram: s.bride_instagram_safe || s.bride_instagram,
      instagram_handle: s.bride_instagram_handle || 'Instagram',
    };
    const groom = {
      role: 'Mempelai Pria',
      nickname: s.groom_nickname,
      full_name: s.groom_full_name,
      title: s.groom_title,
      child_order: s.groom_child_order,
      father: s.groom_father,
      mother: s.groom_mother,
      bio: s.groom_bio,
      photo: s.groom_photo_url || 'images/groom.jpg',
      instagram: s.groom_instagram_safe || s.groom_instagram,
      instagram_handle: s.groom_instagram_handle || 'Instagram',
    };
    return s.couple_display_order === 'groom_first' ? [groom, bride] : [bride, groom];
  },

  get coverDateText(): string {
    const iso = this.setting.primary_event_datetime;
    return formatFullDateClient(iso, Boolean(this.setting.show_javanese_pasaran));
  },

  get shortDateText(): string {
    return formatShortDateClient(this.setting.primary_event_datetime);
  },

  get primaryTimeText(): string {
    return `${formatTimeHm(this.setting.primary_event_datetime, this.setting.timezone)} ${this.setting.timezone_label || 'WIB'}`;
  },

  get firstEvent(): any {
    return this.events[0] || null;
  },

  get firstCoupleNameUpper(): string {
    const s = this.setting;
    const raw = s.couple_display_order === 'groom_first' ? s.groom_nickname : s.bride_nickname;
    return String(raw || 'Ameilinda').toUpperCase();
  },

  get secondCoupleNameUpper(): string {
    const s = this.setting;
    const raw = s.couple_display_order === 'groom_first' ? s.bride_nickname : s.groom_nickname;
    return String(raw || 'Hamzah').toUpperCase();
  },

  get paxOptions(): number[] {
    const max = Math.max(1, Number(this.setting.rsvp_max_pax || 5));
    return Array.from({ length: max }, (_, i) => i + 1);
  },

  init() {
    this.decorateFallbackDates();
    lockPageScroll(true);
    this.touchLockHandler = (e: TouchEvent) => {
      if (this.coverOpen && e.cancelable) e.preventDefault();
    };
    document.addEventListener('touchmove', this.touchLockHandler, { passive: false });
    this.updateCountdown();
    this.countdownInterval = setInterval(() => this.updateCountdown(), 1000);
    this.setupSectionObserver();
    this.setupKeyboardListeners();
    this.setupScrollProgress();

    if (
      window.location.hash &&
      ['#mempelai', '#kisah', '#acara', '#galeri', '#panduan', '#rsvp', '#ucapan'].includes(window.location.hash)
    ) {
      this.coverOpen = false;
      lockPageScroll(false);
    }

    const audio = (this as any).$refs?.bgAudio as HTMLAudioElement | undefined;
    if (audio) {
      audio.volume = 0.42;
      audio.addEventListener('play', () => { this.isPlaying = true; });
      audio.addEventListener('pause', () => { this.isPlaying = false; });
    }

    (this as any).$nextTick(() => registerScrollReveal());
    this.fetchLiveInvitation();
  },

  decorateFallbackDates() {
    const withPasaran = Boolean(this.setting.show_javanese_pasaran);
    this.events = this.events.map((e: any) => ({
      ...e,
      date_label: e.date_label || formatFullDateClient(e.event_date, withPasaran),
      short_date: e.short_date || formatShortDateClient(e.event_date),
    }));
  },

  async fetchLiveInvitation() {
    try {
      const res = await fetch(`${this.apiBase}/api/invitation`, {
        headers: { Accept: 'application/json' },
      });
      if (!res.ok) return;
      const data = await res.json();
      if (data.setting) {
        this.setting = { ...this.setting, ...data.setting };
        document.title = this.setting.site_title || `Undangan Pernikahan ${this.setting.couple_names}`;
      }
      if (Array.isArray(data.events) && data.events.length) this.events = data.events;
      if (Array.isArray(data.stories)) this.stories = data.stories;
      if (Array.isArray(data.gallery)) this.gallery = data.gallery;
      if (data.wishes) {
        this.wishes = data.wishes.items || [];
        this.wishesPage = data.wishes.current_page || 1;
        this.wishesHasMore = Boolean(data.wishes.has_more);
        this.wishesTotal = Number(data.wishes.total || 0);
      }
      this.apiOnline = true;
      this.updateCountdown();
      (this as any).$nextTick(() => registerScrollReveal());
    } catch {
      // Gracefully keep instant fallback snapshot visible
    } finally {
      this.loadingRemote = false;
    }
  },

  setupScrollProgress() {
    const update = () => {
      const doc = document.documentElement;
      const max = Math.max(1, doc.scrollHeight - window.innerHeight);
      this.scrollProgress = Math.min(100, Math.max(0, (window.scrollY / max) * 100));
    };
    window.addEventListener('scroll', update, { passive: true });
    update();
  },

  async shareInvitation() {
    const url = window.location.href;
    const title = this.setting.site_title || `Undangan Pernikahan ${this.setting.couple_names}`;
    if (navigator.share) {
      try {
        await navigator.share({ title, url });
        return;
      } catch {
        // Fallback to copy
      }
    }
    if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
      try {
        await navigator.clipboard.writeText(url);
        this.showToast('Tautan undangan berhasil disalin!');
        return;
      } catch {
        // Fallback below
      }
    }
    try {
      const ta = document.createElement('textarea');
      ta.value = url;
      ta.setAttribute('readonly', '');
      ta.style.position = 'fixed';
      ta.style.left = '-9999px';
      document.body.appendChild(ta);
      ta.select();
      document.execCommand('copy');
      document.body.removeChild(ta);
      this.showToast('Tautan undangan berhasil disalin!');
    } catch {
      this.showToast('Salin tautan dari bilah alamat browser Anda.');
    }
  },

  openInvitation() {
    this.coverOpen = false;
    lockPageScroll(false);
    this.tryPlayAudio();
    (this as any).$nextTick(() => {
      registerScrollReveal();
      window.scrollTo(0, 0);
    });
  },

  tryPlayAudio() {
    const audio = (this as any).$refs?.bgAudio as HTMLAudioElement | undefined;
    if (!audio) return;
    const p = audio.play();
    if (p && typeof p.then === 'function') {
      p.then(() => { this.isPlaying = true; }).catch(() => { this.isPlaying = false; });
    }
  },

  toggleAudio() {
    const audio = (this as any).$refs?.bgAudio as HTMLAudioElement | undefined;
    if (!audio) return;
    if (audio.paused) this.tryPlayAudio();
    else { audio.pause(); this.isPlaying = false; }
  },

  updateCountdown() {
    const targetTime = new Date(this.setting.primary_event_datetime).getTime();
    if (Number.isNaN(targetTime)) return;
    const diff = targetTime - Date.now();
    if (diff > 0) {
      this.countdownMode = 'counting';
      this.countdownLabel = 'Menuju Hari Bahagia';
      const totalSec = Math.floor(diff / 1000);
      this.days = String(Math.floor(totalSec / 86400)).padStart(2, '0');
      this.hours = String(Math.floor((totalSec % 86400) / 3600)).padStart(2, '0');
      this.minutes = String(Math.floor((totalSec % 3600) / 60)).padStart(2, '0');
      this.seconds = String(totalSec % 60).padStart(2, '0');
      return;
    }
    const elapsedHours = Math.abs(diff) / 3600000;
    if (elapsedHours < 18) {
      this.countdownMode = 'today';
      this.countdownLabel = 'Hari Bahagia Telah Tiba';
    } else {
      this.countdownMode = 'passed';
      this.countdownLabel = 'Terima Kasih atas Doa Restu Anda';
    }
    this.days = this.hours = this.minutes = this.seconds = '00';
  },

  setupSectionObserver() {
    const ids = ['hero', 'mempelai', 'kisah', 'acara', 'galeri', 'rsvp', 'ucapan'];
    const sections = ids.map((id) => document.getElementById(id)).filter(Boolean) as HTMLElement[];
    if (!sections.length || !('IntersectionObserver' in window)) return;
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) this.activeSection = entry.target.id;
        });
      },
      { rootMargin: '-30% 0px -55% 0px', threshold: 0.01 }
    );
    sections.forEach((sec) => observer.observe(sec));
  },

  scrollToSection(id: string) {
    if (this.coverOpen) {
      this.coverOpen = false;
      lockPageScroll(false);
    }
    document.getElementById(id)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
  },

  saveToDeviceCalendar(ev: any) {
    if (!ev) return;
    const coupleNames = this.setting.couple_names || 'Ameilinda & Hamzah';
    const tz = this.setting.timezone || 'Asia/Jakarta';
    const ua = navigator.userAgent || '';
    const isApple = /iPhone|iPad|iPod|Macintosh/i.test(ua) && !/Chrome|Edg|Android/i.test(ua);

    if (isApple) {
      const ics = buildDeviceIcs(ev, coupleNames, tz);
      const blob = new Blob([ics], { type: 'text/calendar;charset=utf-8' });
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = `${ev.slug || 'undangan'}.ics`;
      document.body.appendChild(a);
      a.click();
      a.remove();
      setTimeout(() => URL.revokeObjectURL(url), 4000);
      this.showToast('Membuka kalender perangkat Anda…');
      return;
    }

    const calUrl = ev.google_calendar_url || buildGoogleCalLink(ev, coupleNames, tz);
    window.open(calUrl, '_blank', 'noopener,noreferrer');
  },

  openLightbox(index: number) {
    if (!this.gallery.length) return;
    this.lightboxIndex = Math.max(0, Math.min(this.gallery.length - 1, index));
    this.lightboxOpen = true;
    document.body.classList.add('overflow-hidden');
  },

  closeLightbox() {
    this.lightboxOpen = false;
    if (!this.coverOpen && !this.wishModalOpen) document.body.classList.remove('overflow-hidden');
  },

  nextPhoto() {
    if (!this.gallery.length) return;
    this.lightboxIndex = (this.lightboxIndex + 1) % this.gallery.length;
  },

  prevPhoto() {
    if (!this.gallery.length) return;
    this.lightboxIndex = (this.lightboxIndex - 1 + this.gallery.length) % this.gallery.length;
  },

  get activePhoto(): any {
    return this.gallery[this.lightboxIndex] || null;
  },

  onTouchStart(e: TouchEvent) {
    this.touchStartX = e.changedTouches?.[0]?.screenX ?? 0;
  },

  onTouchEnd(e: TouchEvent) {
    this.touchEndX = e.changedTouches?.[0]?.screenX ?? 0;
    const delta = this.touchStartX - this.touchEndX;
    if (Math.abs(delta) > 45) {
      if (delta > 0) this.nextPhoto();
      else this.prevPhoto();
    }
  },

  setupKeyboardListeners() {
    window.addEventListener('keydown', (e) => {
      if (this.lightboxOpen) {
        if (e.key === 'Escape') this.closeLightbox();
        if (e.key === 'ArrowRight') this.nextPhoto();
        if (e.key === 'ArrowLeft') this.prevPhoto();
      } else if (this.wishModalOpen && e.key === 'Escape') {
        this.closeWishModal();
      }
    });
  },

  async submitRsvp() {
    if (this.rsvpSubmitting) return;
    this.rsvpSubmitting = true;
    this.rsvpError = '';
    this.rsvpSuccess = '';
    this.rsvpFieldErrors = {};
    try {
      const payload = {
        ...this.rsvpForm,
        guest_count: this.rsvpForm.attendance_status === 'tidak_hadir' ? 0 : Number(this.rsvpForm.guest_count || 1),
      };
      const res = await fetch(`${this.apiBase}/api/rsvp`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify(payload),
      });
      const data = await res.json().catch(() => ({}));
      if (res.status === 422) {
        this.rsvpFieldErrors = data.errors || {};
        this.rsvpError = data.message || 'Mohon periksa kembali isian formulir Anda.';
        return;
      }
      if (!res.ok) {
        this.rsvpError = data.message || 'Gagal menyimpan konfirmasi.';
        return;
      }
      this.rsvpSuccess = data.message || 'Matur nuwun, konfirmasi kehadiran Anda berhasil tersimpan.';
      if (data.wish) {
        this.wishes.unshift(data.wish);
        this.wishesTotal += 1;
      }
      this.rsvpForm.message = '';
      this.showToast(this.rsvpSuccess);
    } catch {
      this.rsvpError = 'Koneksi terganggu. Silakan coba kembali.';
    } finally {
      this.rsvpSubmitting = false;
    }
  },

  openWishModal() {
    this.wishError = '';
    this.wishFieldErrors = {};
    if (!this.wishForm.name && this.rsvpForm.name) this.wishForm.name = this.rsvpForm.name;
    this.wishModalOpen = true;
    document.body.classList.add('overflow-hidden');
  },

  closeWishModal() {
    this.wishModalOpen = false;
    if (!this.coverOpen && !this.lightboxOpen) document.body.classList.remove('overflow-hidden');
  },

  async submitWish() {
    if (this.wishSubmitting) return;
    this.wishSubmitting = true;
    this.wishError = '';
    this.wishFieldErrors = {};
    try {
      const res = await fetch(`${this.apiBase}/api/wishes`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify(this.wishForm),
      });
      const data = await res.json().catch(() => ({}));
      if (res.status === 422) {
        this.wishFieldErrors = data.errors || {};
        this.wishError = data.message || 'Mohon periksa kembali ucapan Anda.';
        return;
      }
      if (!res.ok) {
        this.wishError = data.message || 'Gagal mengirim ucapan.';
        return;
      }
      if (data.wish) {
        this.wishes.unshift(data.wish);
        this.wishesTotal += 1;
      }
      this.wishForm.message = '';
      this.closeWishModal();
      this.showToast(data.message || 'Matur nuwun atas doa dan ucapan Anda.');
    } catch {
      this.wishError = 'Koneksi terganggu. Silakan coba kembali.';
    } finally {
      this.wishSubmitting = false;
    }
  },

  async loadMoreWishes() {
    if (this.wishesLoading || !this.wishesHasMore) return;
    this.wishesLoading = true;
    try {
      const nextPage = this.wishesPage + 1;
      const res = await fetch(`${this.apiBase}/api/wishes?page=${nextPage}`, {
        headers: { Accept: 'application/json' },
      });
      if (!res.ok) return;
      const data = await res.json();
      const seen = new Set(this.wishes.map((w: any) => w.id));
      (data.items || []).forEach((item: any) => {
        if (!seen.has(item.id)) this.wishes.push(item);
      });
      this.wishesPage = data.current_page || nextPage;
      this.wishesHasMore = Boolean(data.has_more);
      if (typeof data.total === 'number') this.wishesTotal = data.total;
    } finally {
      this.wishesLoading = false;
    }
  },

  badgeClasses(status: string): string {
    if (status === 'hadir') return 'badge-hadir';
    if (status === 'tidak_hadir') return 'badge-tidak-hadir';
    return 'badge-ragu';
  },

  initials(name: string): string {
    if (!name) return 'T';
    return String(name).trim().split(/\s+/).slice(0, 2).map((p) => p.charAt(0).toUpperCase()).join('');
  },

  showToast(msg: string) {
    this.toastMessage = msg;
    if (this.toastTimer) clearTimeout(this.toastTimer);
    this.toastTimer = setTimeout(() => { this.toastMessage = ''; }, 4200);
  },
}));

Alpine.start();
