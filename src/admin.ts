import Alpine from 'alpinejs';
import { API_BASE_URL } from './config';

(window as any).Alpine = Alpine;

const TOKEN_KEY = 'undangan_admin_token';

Alpine.data('adminApp', () => ({
  apiBase: API_BASE_URL.replace(/\/+$/, ''),
  token: localStorage.getItem(TOKEN_KEY) || '',
  user: null as any,
  authChecked: false,

  loginForm: { email: '', password: '' },
  loginLoading: false,
  loginError: '',

  tab: 'dashboard' as 'dashboard' | 'settings' | 'events' | 'stories' | 'gallery' | 'guests' | 'rsvps' | 'wishes',
  toast: '',
  toastTimer: null as any,

  stats: {} as any,
  recentRsvps: [] as any[],
  recentWishes: [] as any[],

  settings: {} as any,
  guestNotesText: '',
  swatchesText: '',
  savingSettings: false,

  events: [] as any[],
  eventForm: { id: null as number | null, title: '', event_date: '', start_time: '08:00', end_time: '10:00', is_until_finish: false, venue_name: '', address: '', maps_url: '', description: '', sort_order: 1, is_active: true },

  stories: [] as any[],
  storyForm: { id: null as number | null, period_label: '', title: '', story: '', photo_path: '', sort_order: 1, is_active: true },

  gallery: [] as any[],
  galleryForm: { id: null as number | null, title: '', caption: '', image_path: '', orientation: 'portrait', sort_order: 1, is_active: true },

  guests: [] as any[],
  guestSearch: '',
  guestForm: { id: null as number | null, name: '', category: 'Keluarga', phone: '', max_pax: 2, notes: '' },

  rsvps: [] as any[],
  rsvpFilter: '',

  wishes: [] as any[],

  async init() {
    if (this.token) {
      const ok = await this.verifySession();
      if (ok) await this.loadAll();
    }
    this.authChecked = true;
  },

  headers() {
    return {
      'Content-Type': 'application/json',
      Accept: 'application/json',
      ...(this.token ? { Authorization: `Bearer ${this.token}` } : {}),
    };
  },

  async apiFetch(path: string, opts: RequestInit = {}) {
    const res = await fetch(`${this.apiBase}${path}`, {
      ...opts,
      headers: { ...this.headers(), ...(opts.headers || {}) },
    });
    if (res.status === 401 && path !== '/api/admin/login') {
      this.logout();
      throw new Error('Sesi berakhir, silakan login kembali.');
    }
    return res;
  },

  async verifySession(): Promise<boolean> {
    try {
      const res = await this.apiFetch('/api/admin/me');
      if (!res.ok) return false;
      const data = await res.json();
      this.user = data.user;
      return true;
    } catch {
      return false;
    }
  },

  async login() {
    this.loginLoading = true;
    this.loginError = '';
    try {
      const res = await fetch(`${this.apiBase}/api/admin/login`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify(this.loginForm),
      });
      const data = await res.json().catch(() => ({}));
      if (!res.ok) {
        this.loginError = data.message || 'Login gagal.';
        return;
      }
      this.token = data.token;
      this.user = data.user;
      localStorage.setItem(TOKEN_KEY, this.token);
      this.loginForm.password = '';
      await this.loadAll();
      this.showToast('Berhasil masuk ke Panel Admin.');
    } catch {
      this.loginError = 'Tidak dapat terhubung ke server API.';
    } finally {
      this.loginLoading = false;
    }
  },

  logout() {
    this.token = '';
    this.user = null;
    localStorage.removeItem(TOKEN_KEY);
  },

  async loadAll() {
    await Promise.all([
      this.loadDashboard(),
      this.loadSettings(),
      this.loadEvents(),
      this.loadStories(),
      this.loadGallery(),
      this.loadGuests(),
      this.loadRsvps(),
      this.loadWishes(),
    ]);
  },

  async loadDashboard() {
    const res = await this.apiFetch('/api/admin/dashboard');
    if (res.ok) {
      const d = await res.json();
      this.stats = d.stats || {};
      this.recentRsvps = d.recent_rsvps || [];
      this.recentWishes = d.recent_wishes || [];
    }
  },

  async loadSettings() {
    const res = await this.apiFetch('/api/admin/settings');
    if (res.ok) {
      const d = await res.json();
      this.settings = d.setting || {};
      this.guestNotesText = Array.isArray(this.settings.guest_notes) ? this.settings.guest_notes.join('\n') : '';
      this.swatchesText = Array.isArray(this.settings.dresscode_swatches)
        ? this.settings.dresscode_swatches.map((s: any) => `${s.label}|${s.hex}`).join('\n')
        : '';
    }
  },

  async saveSettings() {
    this.savingSettings = true;
    try {
      const guest_notes = this.guestNotesText.split('\n').map((l: string) => l.trim()).filter(Boolean);
      const dresscode_swatches = this.swatchesText
        .split('\n')
        .map((l: string) => l.trim())
        .filter(Boolean)
        .map((l: string) => {
          const [label, hex] = l.split('|').map((x: string) => x.trim());
          return { label: label || 'Warna', hex: /^#[0-9a-fA-F]{3,6}$/.test(hex || '') ? hex : '#263E31' };
        });
      const res = await this.apiFetch('/api/admin/settings', {
        method: 'PUT',
        body: JSON.stringify({ ...this.settings, guest_notes, dresscode_swatches }),
      });
      const d = await res.json();
      if (res.ok) {
        this.settings = d.setting;
        this.showToast(d.message || 'Pengaturan disimpan.');
      } else {
        this.showToast(d.message || 'Gagal menyimpan.');
      }
    } finally {
      this.savingSettings = false;
    }
  },

  // Events
  async loadEvents() {
    const res = await this.apiFetch('/api/admin/events');
    if (res.ok) this.events = (await res.json()).items || [];
  },
  editEvent(e: any) { this.eventForm = { ...e }; },
  resetEventForm() {
    this.eventForm = { id: null, title: '', event_date: '', start_time: '08:00', end_time: '10:00', is_until_finish: false, venue_name: '', address: '', maps_url: '', description: '', sort_order: this.events.length + 1, is_active: true };
  },
  async saveEvent() {
    const isEdit = Boolean(this.eventForm.id);
    const res = await this.apiFetch(isEdit ? `/api/admin/events/${this.eventForm.id}` : '/api/admin/events', {
      method: isEdit ? 'PUT' : 'POST',
      body: JSON.stringify(this.eventForm),
    });
    const d = await res.json();
    if (res.ok) { this.resetEventForm(); await this.loadEvents(); this.showToast(d.message); }
    else this.showToast(d.message || 'Gagal menyimpan acara.');
  },
  async deleteEvent(id: number) {
    if (!confirm('Hapus acara ini?')) return;
    await this.apiFetch(`/api/admin/events/${id}`, { method: 'DELETE' });
    await this.loadEvents();
    this.showToast('Acara dihapus.');
  },

  // Stories
  async loadStories() {
    const res = await this.apiFetch('/api/admin/stories');
    if (res.ok) this.stories = (await res.json()).items || [];
  },
  editStory(s: any) { this.storyForm = { ...s }; },
  resetStoryForm() {
    this.storyForm = { id: null, period_label: '', title: '', story: '', photo_path: '', sort_order: this.stories.length + 1, is_active: true };
  },
  async saveStory() {
    const isEdit = Boolean(this.storyForm.id);
    const res = await this.apiFetch(isEdit ? `/api/admin/stories/${this.storyForm.id}` : '/api/admin/stories', {
      method: isEdit ? 'PUT' : 'POST',
      body: JSON.stringify(this.storyForm),
    });
    const d = await res.json();
    if (res.ok) { this.resetStoryForm(); await this.loadStories(); this.showToast(d.message); }
    else this.showToast(d.message || 'Gagal menyimpan kisah.');
  },
  async deleteStory(id: number) {
    if (!confirm('Hapus kisah ini?')) return;
    await this.apiFetch(`/api/admin/stories/${id}`, { method: 'DELETE' });
    await this.loadStories();
    this.showToast('Kisah dihapus.');
  },

  // Gallery
  async loadGallery() {
    const res = await this.apiFetch('/api/admin/gallery');
    if (res.ok) this.gallery = (await res.json()).items || [];
  },
  editGallery(g: any) { this.galleryForm = { ...g }; },
  resetGalleryForm() {
    this.galleryForm = { id: null, title: '', caption: '', image_path: '', orientation: 'portrait', sort_order: this.gallery.length + 1, is_active: true };
  },
  async saveGallery() {
    const isEdit = Boolean(this.galleryForm.id);
    const res = await this.apiFetch(isEdit ? `/api/admin/gallery/${this.galleryForm.id}` : '/api/admin/gallery', {
      method: isEdit ? 'PUT' : 'POST',
      body: JSON.stringify(this.galleryForm),
    });
    const d = await res.json();
    if (res.ok) { this.resetGalleryForm(); await this.loadGallery(); this.showToast(d.message); }
    else this.showToast(d.message || 'Gagal menyimpan foto.');
  },
  async deleteGallery(id: number) {
    if (!confirm('Hapus foto ini?')) return;
    await this.apiFetch(`/api/admin/gallery/${id}`, { method: 'DELETE' });
    await this.loadGallery();
    this.showToast('Foto dihapus.');
  },

  // Guests
  async loadGuests() {
    const qs = this.guestSearch ? `?q=${encodeURIComponent(this.guestSearch)}` : '';
    const res = await this.apiFetch(`/api/admin/guests${qs}`);
    if (res.ok) this.guests = (await res.json()).items || [];
  },
  editGuest(g: any) { this.guestForm = { ...g }; },
  resetGuestForm() {
    this.guestForm = { id: null, name: '', category: 'Keluarga', phone: '', max_pax: 2, notes: '' };
  },
  async saveGuest() {
    const isEdit = Boolean(this.guestForm.id);
    const res = await this.apiFetch(isEdit ? `/api/admin/guests/${this.guestForm.id}` : '/api/admin/guests', {
      method: isEdit ? 'PUT' : 'POST',
      body: JSON.stringify(this.guestForm),
    });
    const d = await res.json();
    if (res.ok) { this.resetGuestForm(); await Promise.all([this.loadGuests(), this.loadDashboard()]); this.showToast(d.message); }
    else this.showToast(d.message || 'Gagal menyimpan tamu.');
  },
  async deleteGuest(id: number) {
    if (!confirm('Hapus tamu ini?')) return;
    await this.apiFetch(`/api/admin/guests/${id}`, { method: 'DELETE' });
    await Promise.all([this.loadGuests(), this.loadDashboard()]);
    this.showToast('Tamu dihapus.');
  },
  invitationUrlFor(name: string): string {
    const base = window.location.href.replace(/admin\.html.*$/, '');
    return `${base}?to=${encodeURIComponent(name)}`;
  },
  waLinkFor(guest: any): string {
    const couple = this.settings.couple_names || 'Sekar & Bima';
    const url = this.invitationUrlFor(guest.name);
    const tpl = (this.settings.wa_template || 'Sugeng rawuh {name}, kami mengundang Anda pada pernikahan {couple}.\n{url}')
      .replaceAll('{name}', guest.name)
      .replaceAll('{couple}', couple)
      .replaceAll('{date}', this.events[0]?.event_date || '')
      .replaceAll('{url}', url);
    let phone = String(guest.phone || '').replace(/\D+/g, '');
    if (phone.startsWith('0')) phone = '62' + phone.slice(1);
    return phone ? `https://wa.me/${phone}?text=${encodeURIComponent(tpl)}` : `https://wa.me/?text=${encodeURIComponent(tpl)}`;
  },
  async copyGuestLink(name: string) {
    try {
      await navigator.clipboard.writeText(this.invitationUrlFor(name));
      this.showToast('Tautan undangan disalin!');
    } catch {
      this.showToast('Gagal menyalin tautan.');
    }
  },
  async markSent(id: number) {
    await this.apiFetch(`/api/admin/guests/${id}/mark-sent`, { method: 'POST' });
    await Promise.all([this.loadGuests(), this.loadDashboard()]);
    this.showToast('Ditandai terkirim.');
  },

  // RSVPs
  async loadRsvps() {
    const qs = this.rsvpFilter ? `?status=${encodeURIComponent(this.rsvpFilter)}` : '';
    const res = await this.apiFetch(`/api/admin/rsvps${qs}`);
    if (res.ok) this.rsvps = (await res.json()).items || [];
  },
  async deleteRsvp(id: number) {
    if (!confirm('Hapus data RSVP ini?')) return;
    await this.apiFetch(`/api/admin/rsvps/${id}`, { method: 'DELETE' });
    await Promise.all([this.loadRsvps(), this.loadDashboard()]);
    this.showToast('RSVP dihapus.');
  },

  // Wishes
  async loadWishes() {
    const res = await this.apiFetch('/api/admin/wishes');
    if (res.ok) this.wishes = (await res.json()).items || [];
  },
  async toggleWish(id: number) {
    await this.apiFetch(`/api/admin/wishes/${id}/toggle`, { method: 'PATCH' });
    await Promise.all([this.loadWishes(), this.loadDashboard()]);
    this.showToast('Status ucapan diperbarui.');
  },
  async deleteWish(id: number) {
    if (!confirm('Hapus ucapan ini?')) return;
    await this.apiFetch(`/api/admin/wishes/${id}`, { method: 'DELETE' });
    await Promise.all([this.loadWishes(), this.loadDashboard()]);
    this.showToast('Ucapan dihapus.');
  },

  async downloadCsv(path: string, filename: string) {
    const res = await this.apiFetch(path);
    if (!res.ok) return;
    const blob = await res.blob();
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = filename;
    document.body.appendChild(a);
    a.click();
    a.remove();
    URL.revokeObjectURL(url);
  },

  showToast(msg: string) {
    this.toast = msg;
    if (this.toastTimer) clearTimeout(this.toastTimer);
    this.toastTimer = setTimeout(() => { this.toast = ''; }, 3500);
  },
}));

Alpine.start();
