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

function createPetalBurst() {
  const colors = ['#FFF5E8', '#F2B8C2', '#E8C57B', '#F7D2C4', '#FAF2E4'];
  for (let i = 0; i < 30; i++) {
    const el = document.createElement('span');
    const size = 7 + Math.random() * 11;
    const angle = (Math.PI * 2 * i) / 28 + (Math.random() - 0.5) * 0.35;
    const dist = 120 + Math.random() * 260;
    el.style.cssText = `
      position: fixed; left: 50%; top: 50%;
      width: ${size}px; height: ${size * 0.7}px;
      border-radius: 999px 2px 999px 2px;
      background: ${colors[i % colors.length]};
      box-shadow: 0 0 12px rgba(216, 122, 138, 0.65);
      pointer-events: none; z-index: 65;
      transform: translate(-50%, -50%) scale(1);
      transition: transform ${900 + Math.random() * 700}ms cubic-bezier(0.16, 1, 0.3, 1), opacity 1100ms ease;
    `;
    document.body.appendChild(el);
    requestAnimationFrame(() => {
      el.style.transform = `translate(calc(-50% + ${Math.cos(angle) * dist}px), calc(-50% + ${Math.sin(angle) * dist - 40}px)) rotate(${Math.random() * 540}deg) scale(0.3)`;
      el.style.opacity = '0';
    });
    setTimeout(() => el.remove(), 1700);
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

  setting: structuredClone(DEFAULT_INVITATION_DATA.setting),
  events: structuredClone(DEFAULT_INVITATION_DATA.events),
  stories: structuredClone(DEFAULT_INVITATION_DATA.stories),
  gallery: structuredClone(DEFAULT_INVITATION_DATA.gallery),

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

  // Ambient floating blush rose, peach & white melati petals, birds, butterflies, fireflies & sparkles
  petals: Array.from({ length: 18 }, (_, i) => ({
    id: i,
    kind: i % 3 === 0 ? 'blossom' : 'petal',
    left: `${(i * 5.6 + 2) % 97}%`,
    size: i % 3 === 0 ? 15 + (i % 4) * 3 : 11 + (i % 5) * 3,
    duration: `${10 + (i % 6) * 2.2}s`,
    delay: `${-(i * 1.15)}s`,
    color: i % 4 === 0 ? '#FFFDF8' : i % 4 === 1 ? '#F6DCE0' : i % 4 === 2 ? '#F3D0B8' : '#F8E8C2',
  })),
  butterflies: [
    { id: 1, colorA: '#C7B8FF', colorB: '#6E5CC4', duration: '15s', delay: '-2s', top: '42%', scale: 1 },
    { id: 2, colorA: '#FFD08A', colorB: '#C86D3B', duration: '18s', delay: '-9s', top: '62%', scale: 0.85 },
    { id: 3, colorA: '#FFF3E6', colorB: '#E2A4B0', duration: '21s', delay: '-14s', top: '28%', scale: 0.78 },
  ],
  birds: [
    { id: 1, top: '16%', duration: '19s', delay: '-2s', size: 18 },
    { id: 2, top: '20%', duration: '22s', delay: '-4.2s', size: 14 },
    { id: 3, top: '14%', duration: '25s', delay: '-11s', size: 16 },
    { id: 4, top: '24%', duration: '21s', delay: '-13.5s', size: 12 },
  ],
  dustMotes: Array.from({ length: 18 }, (_, i) => ({
    id: i,
    left: `${(i * 5.8 + 3) % 96}%`,
    top: `${12 + ((i * 19) % 80)}%`,
    size: 3 + (i % 4) * 2,
    duration: `${3.6 + (i % 5) * 1.1}s`,
    delay: `${-(i * 0.7)}s`,
  })),
  fireflies: Array.from({ length: 12 }, (_, i) => ({
    id: i,
    left: `${(i * 8.4 + 4) % 94}%`,
    top: `${15 + ((i * 23) % 72)}%`,
    size: 8 + (i % 4) * 5,
    duration: `${6 + (i % 5) * 1.8}s`,
    delay: `${-(i * 1.1)}s`,
  })),
  sparkles: Array.from({ length: 10 }, (_, i) => ({
    id: i,
    left: `${(i * 10.3 + 5) % 94}%`,
    top: `${(i * 13.7 + 8) % 88}%`,
    size: 12 + (i % 3) * 6,
    duration: `${3.8 + (i % 4) * 1.2}s`,
    delay: `${-(i * 0.9)}s`,
  })),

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
    return String(raw || 'Sekar').toUpperCase();
  },

  get secondCoupleNameUpper(): string {
    const s = this.setting;
    const raw = s.couple_display_order === 'groom_first' ? s.bride_nickname : s.groom_nickname;
    return String(raw || 'Bima').toUpperCase();
  },

  get paxOptions(): number[] {
    const max = Math.max(1, Number(this.setting.rsvp_max_pax || 5));
    return Array.from({ length: max }, (_, i) => i + 1);
  },

  init() {
    this.decorateFallbackDates();
    document.body.classList.add('overflow-hidden');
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
      document.body.classList.remove('overflow-hidden');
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
    try {
      await navigator.clipboard.writeText(url);
      this.showToast('Tautan undangan berhasil disalin!');
    } catch {
      this.showToast('Salin tautan dari bilah alamat browser Anda.');
    }
  },

  openInvitation() {
    createPetalBurst();
    this.coverOpen = false;
    document.body.classList.remove('overflow-hidden');
    this.tryPlayAudio();
    (this as any).$nextTick(() => {
      registerScrollReveal();
      document.getElementById('hero')?.scrollIntoView({ behavior: 'auto', block: 'start' });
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
      document.body.classList.remove('overflow-hidden');
    }
    document.getElementById(id)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
  },

  icsDownloadUrl(slug: string): string {
    return `${this.apiBase}/api/events/${encodeURIComponent(slug)}/calendar.ics`;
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
    if (status === 'hadir') return 'bg-[#4A0D1C]/10 text-[#4A0D1C] border-[#4A0D1C]/25';
    if (status === 'tidak_hadir') return 'bg-[#D87A8A]/18 text-[#6E182B] border-[#D87A8A]/40';
    return 'bg-[#E8C584]/35 text-[#36161E] border-[#C89B4B]/45';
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
