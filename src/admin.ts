import Alpine from 'alpinejs';
import { API_BASE_URL } from './config';

(window as any).Alpine = Alpine;

const TOKEN_KEY = 'undangan_admin_token';

const TZ_OFFSETS: Record<string, string> = {
  'Asia/Jakarta': '+07:00',
  'Asia/Makassar': '+08:00',
  'Asia/Jayapura': '+09:00',
};

function isoToLocalInput(iso: string | null | undefined, tz = 'Asia/Jakarta'): string {
  if (!iso) return '';
  const d = new Date(iso);
  if (Number.isNaN(d.getTime())) return '';
  try {
    const parts = new Intl.DateTimeFormat('en-CA', {
      timeZone: tz,
      year: 'numeric',
      month: '2-digit',
      day: '2-digit',
      hour: '2-digit',
      minute: '2-digit',
      hour12: false,
    }).formatToParts(d);
    const map: Record<string, string> = {};
    for (const p of parts) map[p.type] = p.value;
    const hh = map.hour === '24' ? '00' : map.hour;
    return `${map.year}-${map.month}-${map.day}T${hh}:${map.minute}`;
  } catch {
    return d.toISOString().slice(0, 16);
  }
}

function localInputToIso(val: string, tz = 'Asia/Jakarta'): string | null {
  if (!val) return null;
  const trimmed = String(val).trim();
  if (/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}/.test(trimmed)) {
    const offset = TZ_OFFSETS[tz] || '+07:00';
    return `${trimmed.slice(0, 16)}:00${offset}`;
  }
  return trimmed;
}

function formatBytes(bytes: number): string {
  if (!bytes) return '0 B';
  if (bytes < 1024) return `${bytes} B`;
  if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;
  return `${(bytes / (1024 * 1024)).toFixed(2)} MB`;
}

/**
 * Compress image client-side via Canvas to WebP/JPEG so uploads are fast
 * and use minimal Neon PostgreSQL storage while staying sharp on mobile & desktop.
 */
async function compressImageFile(file: File, maxDim = 1600, quality = 0.84): Promise<File> {
  if (!file.type.startsWith('image/') || file.type === 'image/gif') {
    return file;
  }
  if (file.size <= 220 * 1024 && file.type === 'image/webp') {
    return file;
  }
  return new Promise((resolve) => {
    const img = new Image();
    const url = URL.createObjectURL(file);
    img.onload = () => {
      URL.revokeObjectURL(url);
      let { width, height } = img;
      if (width > maxDim || height > maxDim) {
        if (width >= height) {
          height = Math.round((height * maxDim) / width);
          width = maxDim;
        } else {
          width = Math.round((width * maxDim) / height);
          height = maxDim;
        }
      }
      const canvas = document.createElement('canvas');
      canvas.width = width;
      canvas.height = height;
      const ctx = canvas.getContext('2d');
      if (!ctx) return resolve(file);
      ctx.drawImage(img, 0, 0, width, height);
      canvas.toBlob(
        (blob) => {
          if (!blob || blob.size >= file.size) return resolve(file);
          const newName = file.name.replace(/\.[^.]+$/, '') + '.webp';
          resolve(new File([blob], newName, { type: 'image/webp' }));
        },
        'image/webp',
        quality
      );
    };
    img.onerror = () => {
      URL.revokeObjectURL(url);
      resolve(file);
    };
    img.src = url;
  });
}

function fileToDataUrl(file: File): Promise<string> {
  return new Promise((resolve, reject) => {
    const reader = new FileReader();
    reader.onload = () => resolve(String(reader.result));
    reader.onerror = () => reject(new Error('Gagal membaca file.'));
    reader.readAsDataURL(file);
  });
}

Alpine.data('adminApp', () => ({
  apiBase: API_BASE_URL.replace(/\/+$/, ''),
  token: localStorage.getItem(TOKEN_KEY) || '',
  user: null as any,
  authChecked: false,
  mobileMenuOpen: false,

  loginForm: { email: '', password: '' },
  loginLoading: false,
  loginError: '',

  tab: 'dashboard' as
    | 'dashboard'
    | 'settings'
    | 'events'
    | 'stories'
    | 'gallery'
    | 'guests'
    | 'rsvps'
    | 'wishes'
    | 'media',
  settingsTab: 'identity' as
    | 'identity'
    | 'couple'
    | 'greeting'
    | 'media'
    | 'dresscode'
    | 'rsvp'
    | 'closing'
    | 'account',

  toast: '',
  toastType: 'success' as 'success' | 'error',
  toastTimer: null as any,
  uploadingKey: '',

  // Media library picker modal
  mediaItems: [] as any[],
  pickerOpen: false,
  pickerMode: 'image' as 'image' | 'audio',
  pickerCallback: null as ((url: string) => void) | null,

  stats: {} as any,
  recentRsvps: [] as any[],
  recentWishes: [] as any[],

  settings: {} as any,
  primaryDateLocal: '',
  swatches: [] as { label: string; hex: string }[],
  guestNotes: [] as string[],
  savingSettings: false,

  passwordForm: { current_password: '', new_password: '', confirm_password: '' },
  savingPassword: false,

  events: [] as any[],
  eventForm: {
    id: null as number | null,
    title: '',
    event_date: '',
    start_time: '08:00',
    end_time: '10:00',
    is_until_finish: false,
    venue_name: '',
    address: '',
    maps_url: '',
    description: '',
    sort_order: 1,
    is_active: true,
  },

  stories: [] as any[],
  storyForm: {
    id: null as number | null,
    period_label: '',
    title: '',
    story: '',
    photo_path: '',
    sort_order: 1,
    is_active: true,
  },

  gallery: [] as any[],
  galleryForm: {
    id: null as number | null,
    title: '',
    caption: '',
    image_path: '',
    orientation: 'portrait',
    sort_order: 1,
    is_active: true,
  },
  multiUploading: false,

  guests: [] as any[],
  guestSearch: '',
  guestForm: {
    id: null as number | null,
    name: '',
    category: 'Keluarga',
    phone: '',
    max_pax: 2,
    notes: '',
  },

  rsvps: [] as any[],
  rsvpFilter: '',

  wishes: [] as any[],
  wishFilter: 'all' as 'all' | 'approved' | 'hidden',

  async init() {
    if (this.token) {
      const ok = await this.verifySession();
      if (ok) await this.loadAll();
    }
    this.authChecked = true;
  },

  get navItems() {
    return [
      { id: 'dashboard', label: 'Ringkasan', icon: 'home' },
      { id: 'settings', label: 'Edit Undangan', icon: 'edit' },
      { id: 'events', label: 'Rangkaian Acara', icon: 'calendar' },
      { id: 'stories', label: 'Kisah Cinta', icon: 'heart' },
      { id: 'gallery', label: 'Galeri Foto', icon: 'image' },
      { id: 'guests', label: 'Daftar Tamu', icon: 'users' },
      { id: 'rsvps', label: 'Data RSVP', icon: 'check' },
      { id: 'wishes', label: 'Ucapan & Doa', icon: 'chat' },
      { id: 'media', label: 'File Media', icon: 'folder' },
    ];
  },

  get filteredWishes() {
    if (this.wishFilter === 'approved') return this.wishes.filter((w: any) => w.is_approved);
    if (this.wishFilter === 'hidden') return this.wishes.filter((w: any) => !w.is_approved);
    return this.wishes;
  },

  get filteredMedia() {
    if (this.pickerMode === 'audio') return this.mediaItems.filter((m: any) => m.is_audio);
    return this.mediaItems.filter((m: any) => !m.is_audio);
  },

  get hadirPct(): number {
    const t = Math.max(1, Number(this.stats.rsvps_total || 0));
    return Math.round((Number(this.stats.hadir_count || 0) / t) * 100);
  },
  get raguPct(): number {
    const t = Math.max(1, Number(this.stats.rsvps_total || 0));
    return Math.round((Number(this.stats.ragu_count || 0) / t) * 100);
  },
  get tidakHadirPct(): number {
    const t = Math.max(1, Number(this.stats.rsvps_total || 0));
    return Math.round((Number(this.stats.tidak_hadir_count || 0) / t) * 100);
  },

  formatBytes,

  resolvePreviewUrl(path: string | null | undefined, fallback = ''): string {
    const raw = String(path || '').trim();
    if (!raw) return fallback;
    return raw;
  },

  switchTab(id: string) {
    this.tab = id as any;
    this.mobileMenuOpen = false;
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
      this.showToast('Sugeng rawuh! Berhasil masuk ke Panel Admin.');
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
      this.loadMedia(),
    ]);
  },

  // -------------------------------------------------------------------------
  // FILE UPLOAD & MEDIA LIBRARY
  // -------------------------------------------------------------------------
  async loadMedia() {
    const res = await this.apiFetch('/api/admin/media');
    if (res.ok) this.mediaItems = (await res.json()).items || [];
  },

  async uploadFileToServer(file: File, isAudio = false): Promise<string | null> {
    try {
      const prepared = isAudio ? file : await compressImageFile(file);
      const dataUrl = await fileToDataUrl(prepared);
      const res = await this.apiFetch('/api/admin/upload', {
        method: 'POST',
        body: JSON.stringify({
          filename: prepared.name,
          data_url: dataUrl,
        }),
      });
      const data = await res.json().catch(() => ({}));
      if (!res.ok) {
        this.showToast(data.message || 'Upload file gagal.', 'error');
        return null;
      }
      if (data.item) {
        this.mediaItems.unshift(data.item);
        return data.item.url;
      }
      return null;
    } catch {
      this.showToast('Gagal mengunggah file. Periksa ukuran atau koneksi internet.', 'error');
      return null;
    }
  },

  async handleSettingUpload(event: Event, field: string, isAudio = false) {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0];
    if (!file) return;
    this.uploadingKey = field;
    const url = await this.uploadFileToServer(file, isAudio);
    if (url) {
      this.settings[field] = url;
      this.showToast('File berhasil diunggah! Jangan lupa klik "Simpan Semua Perubahan".');
    }
    this.uploadingKey = '';
    input.value = '';
  },

  async handleStoryUpload(event: Event) {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0];
    if (!file) return;
    this.uploadingKey = 'story';
    const url = await this.uploadFileToServer(file, false);
    if (url) {
      this.storyForm.photo_path = url;
      this.showToast('Foto kisah berhasil diunggah!');
    }
    this.uploadingKey = '';
    input.value = '';
  },

  async handleGallerySingleUpload(event: Event) {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0];
    if (!file) return;
    this.uploadingKey = 'gallery';
    const url = await this.uploadFileToServer(file, false);
    if (url) {
      this.galleryForm.image_path = url;
      if (!this.galleryForm.title) {
        this.galleryForm.title = file.name.replace(/\.[^.]+$/, '').replace(/[-_]+/g, ' ');
      }
      this.showToast('Foto galeri berhasil diunggah! Klik Simpan untuk menambahkan.');
    }
    this.uploadingKey = '';
    input.value = '';
  },

  async handleGalleryMultiUpload(event: Event) {
    const input = event.target as HTMLInputElement;
    const files = Array.from(input.files || []);
    if (!files.length) return;
    this.multiUploading = true;
    let success = 0;
    for (const file of files) {
      const url = await this.uploadFileToServer(file, false);
      if (url) {
        const title = file.name.replace(/\.[^.]+$/, '').replace(/[-_]+/g, ' ');
        const res = await this.apiFetch('/api/admin/gallery', {
          method: 'POST',
          body: JSON.stringify({
            title,
            caption: '',
            image_path: url,
            orientation: 'portrait',
            sort_order: this.gallery.length + success + 1,
            is_active: true,
          }),
        });
        if (res.ok) success += 1;
      }
    }
    await this.loadGallery();
    this.multiUploading = false;
    input.value = '';
    this.showToast(`${success} dari ${files.length} foto berhasil ditambahkan ke galeri!`);
  },

  openMediaPicker(mode: 'image' | 'audio', callback: (url: string) => void) {
    this.pickerMode = mode;
    this.pickerCallback = callback;
    this.pickerOpen = true;
  },

  selectFromPicker(url: string) {
    if (this.pickerCallback) this.pickerCallback(url);
    this.pickerOpen = false;
    this.pickerCallback = null;
    this.showToast('File dipilih dari perpustakaan!');
  },

  async deleteMedia(id: number) {
    if (!confirm('Hapus file ini dari perpustakaan? Pastikan tidak sedang dipakai di undangan.')) return;
    const res = await this.apiFetch(`/api/admin/media/${id}`, { method: 'DELETE' });
    if (res.ok) {
      this.mediaItems = this.mediaItems.filter((m: any) => m.id !== id);
      this.showToast('File media dihapus.');
    }
  },

  async copyText(text: string, label = 'Teks') {
    try {
      await navigator.clipboard.writeText(text);
      this.showToast(`${label} berhasil disalin!`);
    } catch {
      this.showToast(`Gagal menyalin ${label}.`, 'error');
    }
  },

  // -------------------------------------------------------------------------
  // DASHBOARD & SETTINGS
  // -------------------------------------------------------------------------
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
      this.primaryDateLocal = isoToLocalInput(
        this.settings.primary_event_datetime,
        this.settings.timezone || 'Asia/Jakarta'
      );
      this.swatches = Array.isArray(this.settings.dresscode_swatches)
        ? this.settings.dresscode_swatches.map((s: any) => ({
            label: s.label || 'Warna',
            hex: s.hex || '#263E31',
          }))
        : [];
      this.guestNotes = Array.isArray(this.settings.guest_notes)
        ? [...this.settings.guest_notes]
        : [];
    }
  },

  addSwatch() {
    this.swatches.push({ label: 'Warna Baru', hex: '#4B6B54' });
  },
  removeSwatch(idx: number) {
    this.swatches.splice(idx, 1);
  },

  addGuestNote() {
    this.guestNotes.push('');
  },
  removeGuestNote(idx: number) {
    this.guestNotes.splice(idx, 1);
  },

  insertWaTag(tag: string) {
    this.settings.wa_template = (this.settings.wa_template || '') + tag;
  },

  async toggleDressCode() {
    const nextVal = !this.settings.show_dress_code;
    this.settings.show_dress_code = nextVal;
    this.savingSettings = true;
    try {
      const res = await this.apiFetch('/api/admin/settings', {
        method: 'PUT',
        body: JSON.stringify({ show_dress_code: nextVal }),
      });
      const d = await res.json().catch(() => ({}));
      if (res.ok) {
        this.settings = { ...this.settings, show_dress_code: Boolean(d.setting?.show_dress_code) };
        this.showToast(
          nextVal
            ? 'Bagian Panduan & Dress Code DIAKTIFKAN (tampil di undangan).'
            : 'Bagian Panduan & Dress Code DINONAKTIFKAN (disembunyikan dari undangan).'
        );
      } else {
        this.settings.show_dress_code = !nextVal;
        this.showToast(d.message || 'Gagal mengubah status Dress Code.', 'error');
      }
    } finally {
      this.savingSettings = false;
    }
  },

  async saveSettings() {
    this.savingSettings = true;
    try {
      const tz = this.settings.timezone || 'Asia/Jakarta';
      const primary_event_datetime = localInputToIso(this.primaryDateLocal, tz);
      const guest_notes = this.guestNotes.map((n: string) => String(n || '').trim()).filter(Boolean);
      const dresscode_swatches = this.swatches
        .filter((s: { label: string; hex: string }) => s.label?.trim())
        .map((s: { label: string; hex: string }) => ({
          label: s.label.trim(),
          hex: /^#[0-9a-fA-F]{3,6}$/.test(s.hex || '') ? s.hex : '#263E31',
        }));

      const res = await this.apiFetch('/api/admin/settings', {
        method: 'PUT',
        body: JSON.stringify({
          ...this.settings,
          primary_event_datetime,
          guest_notes,
          dresscode_swatches,
        }),
      });
      const d = await res.json().catch(() => ({}));
      if (res.ok) {
        this.settings = d.setting;
        this.primaryDateLocal = isoToLocalInput(
          this.settings.primary_event_datetime,
          this.settings.timezone || 'Asia/Jakarta'
        );
        this.showToast('Semua perubahan undangan berhasil disimpan!');
      } else {
        this.showToast(d.message || 'Gagal menyimpan pengaturan.', 'error');
      }
    } finally {
      this.savingSettings = false;
    }
  },

  async changePassword() {
    if (this.passwordForm.new_password.length < 8) {
      this.showToast('Kata sandi baru minimal 8 karakter.', 'error');
      return;
    }
    if (this.passwordForm.new_password !== this.passwordForm.confirm_password) {
      this.showToast('Konfirmasi kata sandi baru tidak cocok.', 'error');
      return;
    }
    this.savingPassword = true;
    try {
      const res = await this.apiFetch('/api/admin/password', {
        method: 'PUT',
        body: JSON.stringify({
          current_password: this.passwordForm.current_password,
          new_password: this.passwordForm.new_password,
        }),
      });
      const d = await res.json().catch(() => ({}));
      if (res.ok) {
        this.passwordForm = { current_password: '', new_password: '', confirm_password: '' };
        this.showToast(d.message || 'Kata sandi diperbarui.');
      } else {
        this.showToast(d.message || 'Gagal memperbarui kata sandi.', 'error');
      }
    } finally {
      this.savingPassword = false;
    }
  },

  // -------------------------------------------------------------------------
  // EVENTS
  // -------------------------------------------------------------------------
  async loadEvents() {
    const res = await this.apiFetch('/api/admin/events');
    if (res.ok) this.events = (await res.json()).items || [];
  },
  editEvent(e: any) {
    this.eventForm = {
      ...e,
      start_time: String(e.start_time || '').slice(0, 5),
      end_time: e.end_time ? String(e.end_time).slice(0, 5) : '',
    };
    window.scrollTo({ top: 0, behavior: 'smooth' });
  },
  resetEventForm() {
    this.eventForm = {
      id: null,
      title: '',
      event_date: '',
      start_time: '08:00',
      end_time: '10:00',
      is_until_finish: false,
      venue_name: '',
      address: '',
      maps_url: '',
      description: '',
      sort_order: this.events.length + 1,
      is_active: true,
    };
  },
  async saveEvent() {
    const isEdit = Boolean(this.eventForm.id);
    const res = await this.apiFetch(
      isEdit ? `/api/admin/events/${this.eventForm.id}` : '/api/admin/events',
      { method: isEdit ? 'PUT' : 'POST', body: JSON.stringify(this.eventForm) }
    );
    const d = await res.json().catch(() => ({}));
    if (res.ok) {
      this.resetEventForm();
      await this.loadEvents();
      this.showToast(d.message || 'Acara disimpan.');
    } else {
      this.showToast(d.message || 'Gagal menyimpan acara.', 'error');
    }
  },
  async deleteEvent(id: number) {
    if (!confirm('Hapus acara ini?')) return;
    await this.apiFetch(`/api/admin/events/${id}`, { method: 'DELETE' });
    await this.loadEvents();
    this.showToast('Acara dihapus.');
  },

  // -------------------------------------------------------------------------
  // LOVE STORIES
  // -------------------------------------------------------------------------
  async loadStories() {
    const res = await this.apiFetch('/api/admin/stories');
    if (res.ok) this.stories = (await res.json()).items || [];
  },
  editStory(s: any) {
    this.storyForm = { ...s };
    window.scrollTo({ top: 0, behavior: 'smooth' });
  },
  resetStoryForm() {
    this.storyForm = {
      id: null,
      period_label: '',
      title: '',
      story: '',
      photo_path: '',
      sort_order: this.stories.length + 1,
      is_active: true,
    };
  },
  async saveStory() {
    const isEdit = Boolean(this.storyForm.id);
    const res = await this.apiFetch(
      isEdit ? `/api/admin/stories/${this.storyForm.id}` : '/api/admin/stories',
      { method: isEdit ? 'PUT' : 'POST', body: JSON.stringify(this.storyForm) }
    );
    const d = await res.json().catch(() => ({}));
    if (res.ok) {
      this.resetStoryForm();
      await this.loadStories();
      this.showToast(d.message || 'Kisah disimpan.');
    } else {
      this.showToast(d.message || 'Gagal menyimpan kisah.', 'error');
    }
  },
  async deleteStory(id: number) {
    if (!confirm('Hapus kisah ini?')) return;
    await this.apiFetch(`/api/admin/stories/${id}`, { method: 'DELETE' });
    await this.loadStories();
    this.showToast('Kisah dihapus.');
  },

  // -------------------------------------------------------------------------
  // GALLERY
  // -------------------------------------------------------------------------
  async loadGallery() {
    const res = await this.apiFetch('/api/admin/gallery');
    if (res.ok) this.gallery = (await res.json()).items || [];
  },
  editGallery(g: any) {
    this.galleryForm = { ...g };
    window.scrollTo({ top: 0, behavior: 'smooth' });
  },
  resetGalleryForm() {
    this.galleryForm = {
      id: null,
      title: '',
      caption: '',
      image_path: '',
      orientation: 'portrait',
      sort_order: this.gallery.length + 1,
      is_active: true,
    };
  },
  async saveGallery() {
    const isEdit = Boolean(this.galleryForm.id);
    const res = await this.apiFetch(
      isEdit ? `/api/admin/gallery/${this.galleryForm.id}` : '/api/admin/gallery',
      { method: isEdit ? 'PUT' : 'POST', body: JSON.stringify(this.galleryForm) }
    );
    const d = await res.json().catch(() => ({}));
    if (res.ok) {
      this.resetGalleryForm();
      await this.loadGallery();
      this.showToast(d.message || 'Foto galeri disimpan.');
    } else {
      this.showToast(d.message || 'Gagal menyimpan foto.', 'error');
    }
  },
  async deleteGallery(id: number) {
    if (!confirm('Hapus foto ini dari galeri?')) return;
    await this.apiFetch(`/api/admin/gallery/${id}`, { method: 'DELETE' });
    await this.loadGallery();
    this.showToast('Foto dihapus.');
  },

  // -------------------------------------------------------------------------
  // GUESTS
  // -------------------------------------------------------------------------
  async loadGuests() {
    const qs = this.guestSearch ? `?q=${encodeURIComponent(this.guestSearch)}` : '';
    const res = await this.apiFetch(`/api/admin/guests${qs}`);
    if (res.ok) this.guests = (await res.json()).items || [];
  },
  editGuest(g: any) {
    this.guestForm = { ...g };
    window.scrollTo({ top: 0, behavior: 'smooth' });
  },
  resetGuestForm() {
    this.guestForm = { id: null, name: '', category: 'Keluarga', phone: '', max_pax: 2, notes: '' };
  },
  async saveGuest() {
    const isEdit = Boolean(this.guestForm.id);
    const res = await this.apiFetch(
      isEdit ? `/api/admin/guests/${this.guestForm.id}` : '/api/admin/guests',
      { method: isEdit ? 'PUT' : 'POST', body: JSON.stringify(this.guestForm) }
    );
    const d = await res.json().catch(() => ({}));
    if (res.ok) {
      this.resetGuestForm();
      await Promise.all([this.loadGuests(), this.loadDashboard()]);
      this.showToast(d.message || 'Tamu disimpan.');
    } else {
      this.showToast(d.message || 'Gagal menyimpan tamu.', 'error');
    }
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
    const tpl = (
      this.settings.wa_template ||
      'Sugeng rawuh {name}, kami mengundang Anda pada pernikahan {couple}.\n{url}'
    )
      .replaceAll('{name}', guest.name)
      .replaceAll('{couple}', couple)
      .replaceAll('{date}', this.events[0]?.event_date || '')
      .replaceAll('{url}', url);
    let phone = String(guest.phone || '').replace(/\D+/g, '');
    if (phone.startsWith('0')) phone = '62' + phone.slice(1);
    return phone
      ? `https://wa.me/${phone}?text=${encodeURIComponent(tpl)}`
      : `https://wa.me/?text=${encodeURIComponent(tpl)}`;
  },
  async markSent(id: number) {
    await this.apiFetch(`/api/admin/guests/${id}/mark-sent`, { method: 'POST' });
    await Promise.all([this.loadGuests(), this.loadDashboard()]);
    this.showToast('Ditandai sudah dikirim!');
  },

  // -------------------------------------------------------------------------
  // RSVPS & WISHES
  // -------------------------------------------------------------------------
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

  showToast(msg: string, type: 'success' | 'error' = 'success') {
    this.toast = msg;
    this.toastType = type;
    if (this.toastTimer) clearTimeout(this.toastTimer);
    this.toastTimer = setTimeout(() => {
      this.toast = '';
    }, 3800);
  },
}));

Alpine.start();
