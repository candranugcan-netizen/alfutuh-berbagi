@props([
    'isAdminPage' => false,
])

@php
    $pollUrl = route('admin.donasi.notifications.poll');
    $vapidKeyUrl = route('admin.donasi.notifications.vapid-key');
    $subscribeUrl = route('admin.donasi.notifications.subscribe');
    $testPushUrl = route('admin.donasi.notifications.test-push');
    $appIconUrl = asset('images/icon-192.png');
    $donasiIndexUrl = route('admin.donasi.index', ['status' => 'pending_verification']);
    $controlPositionClass = $isAdminPage
        ? 'bottom-[5.5rem] right-3.5 sm:right-5 md:bottom-7 md:right-7'
        : 'bottom-[13rem] right-3.5 sm:right-5 md:bottom-[9.5rem] md:right-7';
@endphp

<!-- 1. Floating Heads-Up Notification Banner (Mobile & Desktop) -->
<div id="admin-floating-donation-banner"
     class="fixed top-[4.5rem] left-3 right-3 sm:left-auto sm:right-5 sm:w-[24.5rem] z-50 invisible pointer-events-none opacity-0 -translate-y-4 transition-all duration-300 ease-out"
     role="status"
     aria-live="polite"
     aria-hidden="true">
    <div class="bg-white/95 backdrop-blur-md border border-emerald-200/90 rounded-3xl shadow-[0_20px_50px_rgba(15,23,42,0.18)] overflow-hidden">
        <!-- Top Accent Bar -->
        <div id="admin-notif-accent" class="h-1.5 w-full bg-gradient-to-r from-[#155E4B] via-emerald-500 to-amber-400"></div>

        <div class="p-4 space-y-3">
            <!-- Header Row -->
            <div class="flex items-start justify-between gap-2">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div id="admin-notif-icon-wrap" class="w-10 h-10 rounded-2xl bg-white border border-slate-100 flex items-center justify-center shrink-0 relative shadow-xs">
                        <img src="{{ $appIconUrl }}" alt="Al Futuh" class="w-10 h-10 rounded-2xl object-cover">
                        <span class="absolute -top-0.5 -right-0.5 flex h-3 w-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500 border border-white"></span>
                        </span>
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <span id="admin-notif-badge" class="text-[10px] font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-full bg-[#EAF5EE] text-[#155E4B]">
                                Donasi Baru Masuk
                            </span>
                            <span id="admin-notif-time" class="text-[10px] font-medium text-slate-400">Baru saja</span>
                        </div>
                        <p id="admin-notif-donor" class="text-sm font-extrabold text-slate-800 truncate mt-0.5">Hamba Allah</p>
                    </div>
                </div>

                <button id="admin-notif-close-btn" type="button"
                        class="w-8 h-8 rounded-full text-slate-400 hover:text-slate-600 hover:bg-slate-100 flex items-center justify-center shrink-0 transition"
                        aria-label="Tutup notifikasi">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M6 18L18 6M6 6l12 12" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>

            <!-- Donation Details Box -->
            <div class="bg-[#F8FAF8] border border-slate-100 rounded-2xl p-3 flex items-center justify-between gap-3">
                <div class="min-w-0 space-y-0.5">
                    <p id="admin-notif-program" class="text-xs font-bold text-slate-700 truncate">Program Donasi</p>
                    <p class="text-[11px] text-slate-500 truncate">
                        <span id="admin-notif-code" class="font-mono font-semibold text-slate-600">ALF-...</span>
                        <span>•</span>
                        <span id="admin-notif-bank">Transfer Bank</span>
                    </p>
                </div>
                <div class="text-right shrink-0">
                    <p class="text-[10px] font-bold text-slate-400 uppercase">Nominal</p>
                    <p id="admin-notif-nominal" class="text-sm sm:text-base font-black text-[#155E4B]">Rp 0</p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-2">
                <a id="admin-notif-action-link" href="{{ $donasiIndexUrl }}"
                   class="flex-1 inline-flex items-center justify-center gap-1.5 bg-[#155E4B] hover:bg-[#0E4436] text-white font-extrabold text-xs py-2.5 px-4 rounded-full shadow-sm active:scale-95 transition">
                    <span>Cek &amp; Verifikasi</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M5 12h14m-6-6 6 6-6 6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
                <button id="admin-notif-next-btn" type="button"
                        class="hidden bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 font-extrabold text-xs py-2.5 px-3.5 rounded-full active:scale-95 transition whitespace-nowrap">
                    Berikutnya (0)
                </button>
            </div>
        </div>
    </div>
</div>

<!-- 2. Floating Admin Bell Control & Mobile Push Settings -->
<div id="admin-notif-control" class="fixed {{ $controlPositionClass }} z-40 flex flex-col items-end gap-2.5">
    <!-- Popover Settings Panel -->
    <div id="admin-notif-panel"
         class="hidden w-72 sm:w-80 bg-white/95 backdrop-blur-md border border-slate-200 rounded-3xl shadow-2xl p-4 space-y-3 text-left">
        <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-2.5">
            <div>
                <p class="text-xs font-extrabold text-slate-800">Notifikasi Donasi HP</p>
                <p class="text-[10px] text-slate-500">Notifikasi mengambang real-time admin</p>
            </div>
            <button id="admin-notif-panel-close" type="button"
                    class="w-7 h-7 rounded-full text-slate-400 hover:text-slate-600 hover:bg-slate-100 flex items-center justify-center"
                    aria-label="Tutup panel pengaturan notifikasi">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
        </div>

        <!-- Permission Status & Action -->
        <div class="bg-[#F8FAF8] border border-slate-100 rounded-2xl p-3 space-y-2">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold text-slate-700">Notifikasi Layar HP</span>
                <span id="admin-notif-perm-badge" class="text-[10px] font-extrabold px-2 py-0.5 rounded-full bg-slate-200 text-slate-700">
                    Memeriksa...
                </span>
            </div>
            <p id="admin-notif-perm-desc" class="text-[10px] text-slate-500 leading-relaxed">
                Aktifkan agar notifikasi muncul mengambang di layar HP saat ada donasi masuk.
            </p>
            <button id="admin-notif-enable-btn" type="button"
                    class="hidden w-full bg-[#155E4B] hover:bg-[#0E4436] text-white font-extrabold text-[11px] py-2 px-3 rounded-full shadow-xs active:scale-95 transition">
                Aktifkan Notifikasi Layar HP
            </button>
        </div>

        <!-- Sound & Vibration Toggle -->
        <div class="flex items-center justify-between bg-[#F8FAF8] border border-slate-100 rounded-2xl px-3 py-2.5">
            <div>
                <p class="text-[11px] font-bold text-slate-700">Suara &amp; Getar HP</p>
                <p class="text-[10px] text-slate-400">Bunyi lembut saat donasi masuk</p>
            </div>
            <button id="admin-notif-sound-toggle" type="button"
                    class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out bg-[#155E4B]"
                    role="switch" aria-checked="true" aria-label="Toggle suara dan getar">
                <span id="admin-notif-sound-knob" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-sm transition duration-200 ease-in-out translate-x-5"></span>
            </button>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-2 gap-2 pt-0.5">
            <button id="admin-notif-test-btn" type="button"
                    class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-[11px] py-2 px-3 rounded-full active:scale-95 transition">
                Tes Notifikasi
            </button>
            <a href="{{ $donasiIndexUrl }}"
               class="bg-amber-500 hover:bg-amber-600 text-white font-extrabold text-[11px] py-2 px-3 rounded-full text-center shadow-xs active:scale-95 transition">
                Verifikasi (<span id="admin-notif-panel-pending">0</span>)
            </a>
        </div>
    </div>

    <!-- Floating Bell Pill Button -->
    <button id="admin-notif-bell-btn" type="button"
            class="group relative flex items-center gap-2 bg-[#155E4B] hover:bg-[#0E4436] text-white w-12 h-12 md:w-auto md:h-auto md:px-4 md:py-3 rounded-full shadow-lg shadow-[#155E4B]/35 border border-white/25 active:scale-95 transition-all duration-300 justify-center"
            aria-label="Notifikasi Donasi Admin"
            title="Notifikasi Donasi HP Admin">
        <svg class="w-5 h-5 text-white shrink-0 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <span class="hidden md:inline font-bold text-xs tracking-tight whitespace-nowrap">Notif Donasi</span>

        <!-- Pending Count Badge -->
        <span id="admin-notif-bell-badge"
              class="hidden absolute -top-1 -right-1 min-w-[1.15rem] h-[1.15rem] px-1 rounded-full bg-amber-400 text-slate-900 text-[10px] font-black items-center justify-center border-2 border-white shadow-xs">
            0
        </span>
    </button>
</div>

<script>
    (function () {
        const POLL_URL = @json($pollUrl);
        const VAPID_KEY_URL = @json($vapidKeyUrl);
        const SUBSCRIBE_URL = @json($subscribeUrl);
        const TEST_PUSH_URL = @json($testPushUrl);
        const APP_ICON_URL = @json($appIconUrl);
        const DONASI_INDEX_URL = @json($donasiIndexUrl);
        const POLL_INTERVAL_MS = 12000;
        const AUTO_HIDE_MS = 20000;

        const STORAGE_LAST_ID = 'alfutuh_admin_last_donation_id';
        const STORAGE_LAST_UPDATED = 'alfutuh_admin_last_donation_updated_at';
        const STORAGE_SOUND_ENABLED = 'alfutuh_admin_notif_sound';

        const banner = document.getElementById('admin-floating-donation-banner');
        const accentEl = document.getElementById('admin-notif-accent');
        const iconWrapEl = document.getElementById('admin-notif-icon-wrap');
        const badgeEl = document.getElementById('admin-notif-badge');
        const timeEl = document.getElementById('admin-notif-time');
        const donorEl = document.getElementById('admin-notif-donor');
        const programEl = document.getElementById('admin-notif-program');
        const codeEl = document.getElementById('admin-notif-code');
        const bankEl = document.getElementById('admin-notif-bank');
        const nominalEl = document.getElementById('admin-notif-nominal');
        const actionLinkEl = document.getElementById('admin-notif-action-link');
        const closeBtn = document.getElementById('admin-notif-close-btn');
        const nextBtn = document.getElementById('admin-notif-next-btn');

        const bellBtn = document.getElementById('admin-notif-bell-btn');
        const bellBadge = document.getElementById('admin-notif-bell-badge');
        const panel = document.getElementById('admin-notif-panel');
        const panelClose = document.getElementById('admin-notif-panel-close');
        const permBadge = document.getElementById('admin-notif-perm-badge');
        const permDesc = document.getElementById('admin-notif-perm-desc');
        const enableBtn = document.getElementById('admin-notif-enable-btn');
        const soundToggle = document.getElementById('admin-notif-sound-toggle');
        const soundKnob = document.getElementById('admin-notif-sound-knob');
        const testBtn = document.getElementById('admin-notif-test-btn');
        const panelPendingEl = document.getElementById('admin-notif-panel-pending');

        let queue = [];
        let hideTimer = null;
        let pollTimer = null;
        let isPolling = false;
        let soundEnabled = true;

        try {
            const savedSound = localStorage.getItem(STORAGE_SOUND_ENABLED);
            soundEnabled = savedSound === null ? true : savedSound === '1';
        } catch (e) {
            soundEnabled = true;
        }

        function syncSoundUI() {
            if (!soundToggle || !soundKnob) return;
            soundToggle.setAttribute('aria-checked', soundEnabled ? 'true' : 'false');
            if (soundEnabled) {
                soundToggle.classList.remove('bg-slate-300');
                soundToggle.classList.add('bg-[#155E4B]');
                soundKnob.classList.remove('translate-x-0');
                soundKnob.classList.add('translate-x-5');
            } else {
                soundToggle.classList.remove('bg-[#155E4B]');
                soundToggle.classList.add('bg-slate-300');
                soundKnob.classList.remove('translate-x-5');
                soundKnob.classList.add('translate-x-0');
            }
        }

        function syncPermissionUI() {
            if (!permBadge || !permDesc || !enableBtn) return;

            if (!('Notification' in window)) {
                permBadge.textContent = 'Dalam App';
                permBadge.className = 'text-[10px] font-extrabold px-2 py-0.5 rounded-full bg-sky-100 text-sky-700';
                permDesc.textContent = 'Browser ini menggunakan notifikasi mengambang di dalam aplikasi.';
                enableBtn.classList.add('hidden');
                return;
            }

            const perm = Notification.permission;
            if (perm === 'granted') {
                permBadge.textContent = 'Aktif';
                permBadge.className = 'text-[10px] font-extrabold px-2 py-0.5 rounded-full bg-[#EAF5EE] text-[#155E4B]';
                permDesc.textContent = 'Notifikasi mengambang akan muncul di layar HP saat ada donasi baru.';
                enableBtn.classList.add('hidden');
            } else if (perm === 'denied') {
                permBadge.textContent = 'Diblokir';
                permBadge.className = 'text-[10px] font-extrabold px-2 py-0.5 rounded-full bg-rose-100 text-rose-700';
                permDesc.textContent = 'Izin notifikasi diblokir. Aktifkan melalui pengaturan izin situs di browser HP Anda.';
                enableBtn.classList.add('hidden');
            } else {
                permBadge.textContent = 'Belum Aktif';
                permBadge.className = 'text-[10px] font-extrabold px-2 py-0.5 rounded-full bg-amber-100 text-amber-800';
                permDesc.textContent = 'Tekan tombol di bawah agar notifikasi donasi bisa muncul mengambang di layar HP.';
                enableBtn.classList.remove('hidden');
            }
        }

        function updatePendingCount(count) {
            const num = Number(count) || 0;
            if (panelPendingEl) {
                panelPendingEl.textContent = String(num);
            }
            if (bellBadge) {
                if (num > 0) {
                    bellBadge.textContent = num > 99 ? '99+' : String(num);
                    bellBadge.classList.remove('hidden');
                    bellBadge.classList.add('inline-flex');
                } else {
                    bellBadge.classList.add('hidden');
                    bellBadge.classList.remove('inline-flex');
                }
            }
        }

        function playChimeAndVibrate() {
            if (!soundEnabled) return;

            try {
                if (navigator.vibrate) {
                    navigator.vibrate([180, 80, 180]);
                }
            } catch (e) {}

            try {
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                if (!AudioCtx) return;
                const ctx = new AudioCtx();
                const now = ctx.currentTime;

                const notes = [659.25, 880]; // E5 -> A5 pleasant chime
                notes.forEach((freq, idx) => {
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(freq, now + idx * 0.14);
                    gain.gain.setValueAtTime(0.001, now + idx * 0.14);
                    gain.gain.exponentialRampToValueAtTime(0.12, now + idx * 0.14 + 0.02);
                    gain.gain.exponentialRampToValueAtTime(0.001, now + idx * 0.14 + 0.35);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start(now + idx * 0.14);
                    osc.stop(now + idx * 0.14 + 0.36);
                });
            } catch (e) {}
        }

        function showMobileOSNotification(item) {
            if (!('Notification' in window) || Notification.permission !== 'granted') return;

            const isProof = item.event_type === 'proof_uploaded';
            const title = isProof
                ? 'Bukti Transfer Masuk! ' + item.nominal_formatted
                : 'Donasi Baru! ' + item.nominal_formatted;

            const body = item.nama_donatur + ' • ' + item.program_nama + ' (' + item.kode_donasi + ')';
            const options = {
                body: body,
                icon: APP_ICON_URL,
                vibrate: [200, 100, 200],
                tag: 'alfutuh-donation-' + item.id + '-' + item.event_type,
                renotify: true,
                requireInteraction: false,
                data: {
                    url: item.url || DONASI_INDEX_URL
                }
            };

            if ('serviceWorker' in navigator) {
                navigator.serviceWorker.ready
                    .then((reg) => {
                        if (reg && typeof reg.showNotification === 'function') {
                            return reg.showNotification(title, options);
                        }
                        new Notification(title, options);
                    })
                    .catch(() => {
                        try {
                            new Notification(title, options);
                        } catch (e) {}
                    });
            } else {
                try {
                    new Notification(title, options);
                } catch (e) {}
            }
        }

        function renderBanner(item) {
            if (!banner || !item) return;

            const isProof = item.event_type === 'proof_uploaded' || item.status === 'pending_verification';

            if (badgeEl) {
                badgeEl.textContent = isProof ? 'Menunggu Verifikasi' : 'Donasi Baru Masuk';
                badgeEl.className = isProof
                    ? 'text-[10px] font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-full bg-amber-100 text-amber-800'
                    : 'text-[10px] font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-full bg-[#EAF5EE] text-[#155E4B]';
            }

            if (accentEl) {
                accentEl.className = isProof
                    ? 'h-1.5 w-full bg-gradient-to-r from-amber-500 via-amber-400 to-[#155E4B]'
                    : 'h-1.5 w-full bg-gradient-to-r from-[#155E4B] via-emerald-500 to-amber-400';
            }

            if (iconWrapEl) {
                iconWrapEl.className = isProof
                    ? 'w-10 h-10 rounded-2xl bg-white border border-amber-200 flex items-center justify-center shrink-0 relative shadow-xs'
                    : 'w-10 h-10 rounded-2xl bg-white border border-emerald-200 flex items-center justify-center shrink-0 relative shadow-xs';
            }

            if (timeEl) timeEl.textContent = item.created_at_human || 'Baru saja';
            if (donorEl) donorEl.textContent = item.nama_donatur || 'Hamba Allah';
            if (programEl) programEl.textContent = item.program_nama || 'Program Donasi';
            if (codeEl) codeEl.textContent = item.kode_donasi || '-';
            if (bankEl) bankEl.textContent = item.bank_tujuan || 'Transfer';
            if (nominalEl) nominalEl.textContent = item.nominal_formatted || 'Rp 0';

            if (actionLinkEl) {
                const safeUrl = (typeof item.url === 'string' && item.url.startsWith('/'))
                    ? item.url
                    : (typeof item.url === 'string' && item.url.startsWith(window.location.origin) ? item.url : DONASI_INDEX_URL);
                actionLinkEl.setAttribute('href', safeUrl);
            }

            if (nextBtn) {
                if (queue.length > 0) {
                    nextBtn.textContent = 'Berikutnya (' + queue.length + ')';
                    nextBtn.classList.remove('hidden');
                } else {
                    nextBtn.classList.add('hidden');
                }
            }

            banner.setAttribute('aria-hidden', 'false');
            banner.classList.remove('invisible', 'opacity-0', '-translate-y-4', 'pointer-events-none');
            banner.classList.add('visible', 'opacity-100', 'translate-y-0', 'pointer-events-auto');

            clearTimeout(hideTimer);
            hideTimer = setTimeout(() => {
                dismissCurrentBanner();
            }, AUTO_HIDE_MS);
        }

        function dismissCurrentBanner() {
            clearTimeout(hideTimer);
            if (queue.length > 0) {
                const nextItem = queue.shift();
                renderBanner(nextItem);
                return;
            }
            if (!banner) return;
            banner.setAttribute('aria-hidden', 'true');
            banner.classList.add('invisible', 'opacity-0', '-translate-y-4', 'pointer-events-none');
            banner.classList.remove('visible', 'opacity-100', 'translate-y-0', 'pointer-events-auto');
        }

        function enqueueNotifications(items) {
            if (!Array.isArray(items) || items.length === 0) return;

            const isBannerVisible = banner && !banner.classList.contains('opacity-0');
            items.forEach((item) => {
                queue.push(item);
                showMobileOSNotification(item);
            });

            playChimeAndVibrate();

            if (!isBannerVisible) {
                const first = queue.shift();
                renderBanner(first);
            } else if (nextBtn && queue.length > 0) {
                nextBtn.textContent = 'Berikutnya (' + queue.length + ')';
                nextBtn.classList.remove('hidden');
            }
        }

        async function pollDonations() {
            if (isPolling) return;
            isPolling = true;

            try {
                let sinceId = 0;
                let sinceUpdated = '';

                try {
                    sinceId = parseInt(localStorage.getItem(STORAGE_LAST_ID) || '0', 10) || 0;
                    sinceUpdated = localStorage.getItem(STORAGE_LAST_UPDATED) || '';
                } catch (e) {}

                const url = new URL(POLL_URL, window.location.origin);
                if (sinceId > 0) url.searchParams.set('since_id', String(sinceId));
                if (sinceUpdated) url.searchParams.set('since_updated_at', sinceUpdated);

                const response = await fetch(url.toString(), {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                });

                if (!response.ok) return;
                const data = await response.json();

                updatePendingCount(data.pending_verification_count);

                if (Array.isArray(data.notifications) && data.notifications.length > 0) {
                    enqueueNotifications(data.notifications);
                }

                try {
                    if (typeof data.latest_id === 'number' && data.latest_id >= sinceId) {
                        localStorage.setItem(STORAGE_LAST_ID, String(data.latest_id));
                    }
                    if (data.server_time) {
                        localStorage.setItem(STORAGE_LAST_UPDATED, data.server_time);
                    }
                } catch (e) {}
            } catch (e) {
                // Silent fail on transient network error
            } finally {
                isPolling = false;
            }
        }

        function startPolling() {
            clearInterval(pollTimer);
            pollDonations();
            pollTimer = setInterval(() => {
                if (document.visibilityState === 'visible') {
                    pollDonations();
                }
            }, POLL_INTERVAL_MS);
        }

        // Event Listeners
        if (closeBtn) {
            closeBtn.addEventListener('click', () => {
                queue = [];
                dismissCurrentBanner();
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                dismissCurrentBanner();
            });
        }

        if (bellBtn && panel) {
            bellBtn.addEventListener('click', () => {
                panel.classList.toggle('hidden');
                syncPermissionUI();
            });
        }

        if (panelClose && panel) {
            panelClose.addEventListener('click', () => {
                panel.classList.add('hidden');
            });
        }

        function urlBase64ToUint8Array(base64String) {
            const padding = '='.repeat((4 - base64String.length % 4) % 4);
            const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
            const rawData = window.atob(base64);
            const outputArray = new Uint8Array(rawData.length);
            for (let i = 0; i < rawData.length; ++i) {
                outputArray[i] = rawData.charCodeAt(i);
            }
            return outputArray;
        }

        function getCsrfToken() {
            const meta = document.querySelector('meta[name="csrf-token"]');
            return meta ? meta.getAttribute('content') : '';
        }

        async function ensurePushSubscription() {
            if (!('serviceWorker' in navigator) || !('PushManager' in window)) return false;
            if (!('Notification' in window) || Notification.permission !== 'granted') return false;

            try {
                const registration = await navigator.serviceWorker.ready;
                let subscription = await registration.pushManager.getSubscription();

                if (!subscription) {
                    const keyRes = await fetch(VAPID_KEY_URL, {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        credentials: 'same-origin'
                    });
                    if (!keyRes.ok) return false;
                    const keyData = await keyRes.json();
                    if (!keyData.public_key) return false;

                    subscription = await registration.pushManager.subscribe({
                        userVisibleOnly: true,
                        applicationServerKey: urlBase64ToUint8Array(keyData.public_key)
                    });
                }

                const subJson = subscription.toJSON();
                await fetch(SUBSCRIBE_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken(),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({
                        endpoint: subJson.endpoint,
                        keys: subJson.keys,
                        content_encoding: 'aes128gcm'
                    })
                });
                return true;
            } catch (e) {
                return false;
            }
        }

        if (enableBtn) {
            enableBtn.addEventListener('click', async () => {
                if (!('Notification' in window)) return;
                try {
                    const result = await Notification.requestPermission();
                    syncPermissionUI();
                    if (result === 'granted') {
                        await ensurePushSubscription();
                        playChimeAndVibrate();
                    }
                } catch (e) {}
            });
        }

        if (soundToggle) {
            soundToggle.addEventListener('click', () => {
                soundEnabled = !soundEnabled;
                try {
                    localStorage.setItem(STORAGE_SOUND_ENABLED, soundEnabled ? '1' : '0');
                } catch (e) {}
                syncSoundUI();
                if (soundEnabled) playChimeAndVibrate();
            });
        }

        if (testBtn) {
            testBtn.addEventListener('click', async () => {
                if (panel) panel.classList.add('hidden');
                if ('Notification' in window && Notification.permission === 'granted') {
                    await ensurePushSubscription();
                    fetch(TEST_PUSH_URL, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': getCsrfToken(),
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        credentials: 'same-origin'
                    }).catch(() => {});
                }
                enqueueNotifications([{
                    id: Date.now(),
                    kode_donasi: 'ALF-TES-001',
                    nama_donatur: 'Hamba Allah (Contoh)',
                    program_nama: 'Sedekah Operasional Dakwah',
                    nominal_formatted: 'Rp 100.000',
                    bank_tujuan: 'BSI / QRIS',
                    status: 'pending_verification',
                    event_type: 'proof_uploaded',
                    created_at_human: 'Baru saja',
                    url: DONASI_INDEX_URL
                }]);
            });
        }

        document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'visible') {
                pollDonations();
            }
        });

        // Init
        syncSoundUI();
        syncPermissionUI();
        ensurePushSubscription();
        startPolling();
    })();
</script>
