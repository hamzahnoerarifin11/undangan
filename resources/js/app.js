import Alpine from 'alpinejs';

window.Alpine = Alpine;

function registerScrollReveal() {
    const elements = document.querySelectorAll('.reveal');
    if (!elements.length) return;

    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced || !('IntersectionObserver' in window)) {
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
        { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
    );

    elements.forEach((el) => observer.observe(el));
}

Alpine.data('weddingApp', (config) => ({
    coverOpen: true,
    isPlaying: false,
    audioReady: false,
    audioBlockedHint: false,
    activeSection: 'hero',
    toastMessage: '',
    toastType: 'success',
    toastTimer: null,

    // Countdown state
    targetIso: config.countdownIso,
    countdownLabel: 'Menuju Hari Bahagia',
    countdownMode: 'counting', // counting | today | passed
    days: '00',
    hours: '00',
    minutes: '00',
    seconds: '00',
    countdownInterval: null,

    // Gallery lightbox state
    gallery: Array.isArray(config.gallery) ? config.gallery : [],
    lightboxOpen: false,
    lightboxIndex: 0,
    touchStartX: 0,
    touchEndX: 0,

    // RSVP & Wishes AJAX state
    rsvpUrl: config.rsvpUrl,
    wishesUrl: config.wishesUrl,
    csrfToken: config.csrfToken,
    maxPax: Number(config.maxPax || 5),
    showAttendanceBadge: Boolean(config.showAttendanceBadge),

    rsvpForm: {
        name: config.initialGuestName || '',
        phone: '',
        attendance_status: 'hadir',
        guest_count: 1,
        message: '',
        website: '',
    },
    rsvpSubmitting: false,
    rsvpSuccess: '',
    rsvpError: '',
    rsvpFieldErrors: {},

    wishModalOpen: false,
    wishForm: {
        name: config.initialGuestName || '',
        attendance_status: '',
        message: '',
        website: '',
    },
    wishSubmitting: false,
    wishError: '',
    wishFieldErrors: {},

    wishes: Array.isArray(config.initialWishes) ? config.initialWishes : [],
    wishesPage: Number(config.wishesPage || 1),
    wishesHasMore: Boolean(config.wishesHasMore),
    wishesTotal: Number(config.wishesTotal || 0),
    wishesLoading: false,

    init() {
        document.body.classList.add('overflow-hidden');
        this.updateCountdown();
        this.countdownInterval = setInterval(() => this.updateCountdown(), 1000);
        this.setupSectionObserver();
        this.setupKeyboardListeners();

        // Allow direct opening if user navigated via anchor like #acara
        if (window.location.hash && ['#mempelai', '#kisah', '#acara', '#galeri', '#panduan', '#rsvp', '#ucapan'].includes(window.location.hash)) {
            this.coverOpen = false;
            document.body.classList.remove('overflow-hidden');
        }

        const audio = this.$refs.bgAudio;
        if (audio) {
            audio.volume = 0.42;
            audio.addEventListener('canplay', () => {
                this.audioReady = true;
            });
            audio.addEventListener('play', () => {
                this.isPlaying = true;
                this.audioBlockedHint = false;
            });
            audio.addEventListener('pause', () => {
                this.isPlaying = false;
            });
        }

        this.$nextTick(() => registerScrollReveal());
    },

    openInvitation() {
        this.coverOpen = false;
        document.body.classList.remove('overflow-hidden');
        this.tryPlayAudio(true);
        this.$nextTick(() => {
            registerScrollReveal();
            const hero = document.getElementById('hero');
            if (hero) {
                hero.scrollIntoView({ behavior: 'auto', block: 'start' });
            }
        });
    },

    tryPlayAudio(fromUserGesture = false) {
        const audio = this.$refs.bgAudio;
        if (!audio) return;

        const playPromise = audio.play();
        if (playPromise && typeof playPromise.then === 'function') {
            playPromise
                .then(() => {
                    this.isPlaying = true;
                    this.audioBlockedHint = false;
                })
                .catch(() => {
                    this.isPlaying = false;
                    if (fromUserGesture) {
                        this.audioBlockedHint = true;
                    }
                });
        }
    },

    toggleAudio() {
        const audio = this.$refs.bgAudio;
        if (!audio) return;

        if (audio.paused) {
            this.tryPlayAudio(true);
        } else {
            audio.pause();
            this.isPlaying = false;
        }
    },

    updateCountdown() {
        const targetTime = new Date(this.targetIso).getTime();
        if (Number.isNaN(targetTime)) return;

        const now = Date.now();
        const diff = targetTime - now;

        if (diff > 0) {
            this.countdownMode = 'counting';
            this.countdownLabel = 'Menuju Hari Bahagia';
            const totalSec = Math.floor(diff / 1000);
            const d = Math.floor(totalSec / 86400);
            const h = Math.floor((totalSec % 86400) / 3600);
            const m = Math.floor((totalSec % 3600) / 60);
            const s = totalSec % 60;

            this.days = String(d).padStart(2, '0');
            this.hours = String(h).padStart(2, '0');
            this.minutes = String(m).padStart(2, '0');
            this.seconds = String(s).padStart(2, '0');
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
        this.days = '00';
        this.hours = '00';
        this.minutes = '00';
        this.seconds = '00';
    },

    setupSectionObserver() {
        const ids = ['hero', 'mempelai', 'kisah', 'acara', 'galeri', 'rsvp', 'ucapan'];
        const sections = ids.map((id) => document.getElementById(id)).filter(Boolean);
        if (!sections.length || !('IntersectionObserver' in window)) return;

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        this.activeSection = entry.target.id;
                    }
                });
            },
            { rootMargin: '-30% 0px -55% 0px', threshold: 0.01 }
        );

        sections.forEach((sec) => observer.observe(sec));
    },

    scrollToSection(id) {
        if (this.coverOpen) {
            this.coverOpen = false;
            document.body.classList.remove('overflow-hidden');
        }
        const el = document.getElementById(id);
        if (el) {
            el.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    },

    // Lightbox controls
    openLightbox(index) {
        if (!this.gallery.length) return;
        this.lightboxIndex = Math.max(0, Math.min(this.gallery.length - 1, index));
        this.lightboxOpen = true;
        document.body.classList.add('overflow-hidden');
    },

    closeLightbox() {
        this.lightboxOpen = false;
        if (!this.coverOpen && !this.wishModalOpen) {
            document.body.classList.remove('overflow-hidden');
        }
    },

    nextPhoto() {
        if (!this.gallery.length) return;
        this.lightboxIndex = (this.lightboxIndex + 1) % this.gallery.length;
    },

    prevPhoto() {
        if (!this.gallery.length) return;
        this.lightboxIndex = (this.lightboxIndex - 1 + this.gallery.length) % this.gallery.length;
    },

    get activePhoto() {
        return this.gallery[this.lightboxIndex] || null;
    },

    onTouchStart(e) {
        this.touchStartX = e.changedTouches?.[0]?.screenX ?? 0;
    },

    onTouchEnd(e) {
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

    // RSVP submit via fetch
    async submitRsvp() {
        if (this.rsvpSubmitting) return;
        this.rsvpSubmitting = true;
        this.rsvpError = '';
        this.rsvpSuccess = '';
        this.rsvpFieldErrors = {};

        try {
            const payload = {
                ...this.rsvpForm,
                guest_count: this.rsvpForm.attendance_status === 'tidak_hadir'
                    ? 0
                    : Number(this.rsvpForm.guest_count || 1),
            };

            const res = await fetch(this.rsvpUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken,
                },
                body: JSON.stringify(payload),
            });

            const data = await res.json().catch(() => ({}));

            if (res.status === 422) {
                this.rsvpFieldErrors = data.errors || {};
                this.rsvpError = data.message || 'Mohon periksa kembali isian formulir Anda.';
                return;
            }

            if (res.status === 429) {
                this.rsvpError = 'Terlalu banyak pengiriman dalam waktu singkat. Mohon tunggu sebentar lalu coba lagi.';
                return;
            }

            if (!res.ok) {
                this.rsvpError = data.message || 'Terjadi kendala saat menyimpan konfirmasi. Silakan coba beberapa saat lagi.';
                return;
            }

            this.rsvpSuccess = data.message || 'Matur nuwun, konfirmasi kehadiran Anda berhasil tersimpan.';
            if (data.wish) {
                this.wishes.unshift(data.wish);
                this.wishesTotal += 1;
            }
            this.rsvpForm.message = '';
            this.showToast(this.rsvpSuccess, 'success');
        } catch {
            this.rsvpError = 'Koneksi terganggu. Pastikan perangkat Anda terhubung internet dan coba kembali.';
        } finally {
            this.rsvpSubmitting = false;
        }
    },

    // Standalone Wish modal
    openWishModal() {
        this.wishError = '';
        this.wishFieldErrors = {};
        if (!this.wishForm.name && this.rsvpForm.name) {
            this.wishForm.name = this.rsvpForm.name;
        }
        this.wishModalOpen = true;
        document.body.classList.add('overflow-hidden');
    },

    closeWishModal() {
        this.wishModalOpen = false;
        if (!this.coverOpen && !this.lightboxOpen) {
            document.body.classList.remove('overflow-hidden');
        }
    },

    async submitWish() {
        if (this.wishSubmitting) return;
        this.wishSubmitting = true;
        this.wishError = '';
        this.wishFieldErrors = {};

        try {
            const res = await fetch(this.wishesUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken,
                },
                body: JSON.stringify(this.wishForm),
            });

            const data = await res.json().catch(() => ({}));

            if (res.status === 422) {
                this.wishFieldErrors = data.errors || {};
                this.wishError = data.message || 'Mohon periksa kembali ucapan Anda.';
                return;
            }

            if (res.status === 429) {
                this.wishError = 'Terlalu banyak pengiriman. Mohon tunggu sejenak.';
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
            this.showToast(data.message || 'Matur nuwun atas doa dan ucapan Anda.', 'success');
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
            const res = await fetch(`${this.wishesUrl}?page=${nextPage}`, {
                headers: { Accept: 'application/json' },
            });
            if (!res.ok) return;
            const data = await res.json();
            const existingIds = new Set(this.wishes.map((w) => w.id));
            (data.items || []).forEach((item) => {
                if (!existingIds.has(item.id)) {
                    this.wishes.push(item);
                }
            });
            this.wishesPage = data.current_page || nextPage;
            this.wishesHasMore = Boolean(data.has_more);
            if (typeof data.total === 'number') this.wishesTotal = data.total;
        } finally {
            this.wishesLoading = false;
        }
    },

    badgeClasses(status) {
        if (status === 'hadir') {
            return 'bg-[#263E31]/10 text-[#263E31] border-[#263E31]/20';
        }
        if (status === 'tidak_hadir') {
            return 'bg-[#6D4C3D]/12 text-[#6D4C3D] border-[#6D4C3D]/25';
        }
        return 'bg-[#E7CE7B]/35 text-[#3B2820] border-[#C4A453]/40';
    },

    initials(name) {
        if (!name) return 'T';
        return String(name)
            .trim()
            .split(/\s+/)
            .slice(0, 2)
            .map((p) => p.charAt(0).toUpperCase())
            .join('');
    },

    showToast(msg, type = 'success') {
        this.toastMessage = msg;
        this.toastType = type;
        if (this.toastTimer) clearTimeout(this.toastTimer);
        this.toastTimer = setTimeout(() => {
            this.toastMessage = '';
        }, 4200);
    },
}));

window.copyTextToClipboard = async function (text, buttonEl = null) {
    try {
        if (navigator.clipboard && window.isSecureContext) {
            await navigator.clipboard.writeText(text);
        } else {
            const ta = document.createElement('textarea');
            ta.value = text;
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.focus();
            ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
        }
        if (buttonEl) {
            const original = buttonEl.dataset.originalLabel || buttonEl.textContent;
            buttonEl.dataset.originalLabel = original;
            buttonEl.textContent = 'Tersalin!';
            setTimeout(() => {
                buttonEl.textContent = original;
            }, 1800);
        }
        return true;
    } catch {
        return false;
    }
};

Alpine.start();
