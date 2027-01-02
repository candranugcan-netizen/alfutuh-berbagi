<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Al Futuh') }} - Berbagi Kebaikan, Menguatkan Umat</title>

        <!-- Favicon & PWA Icons -->
        <link rel="icon" type="image/png" href="{{ asset('images/icon-192.png') }}">
        <link rel="shortcut icon" type="image/png" href="{{ asset('images/icon-192.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('images/icon-192.png') }}">
        <link rel="manifest" href="{{ asset('manifest.json') }}">
        <meta name="theme-color" content="#155E4B">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="default">
        <meta name="apple-mobile-web-app-title" content="Al Futuh">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&family=manrope:500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- SweetAlert2 Mantap -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body class="font-sans antialiased bg-[#F8FAF8] text-slate-800 pb-24 md:pb-12 min-h-screen">
        <div class="min-h-screen flex flex-col justify-between">
            <div>
                @include('layouts.navigation')

                <!-- Header Slot -->
                @if (isset($header))
                    <header class="bg-white/95 backdrop-blur-sm border-b border-slate-100 sticky top-16 z-30 shadow-xs">
                        <div class="max-w-5xl mx-auto py-3.5 sm:py-4 px-4 sm:px-6">
                            {{ $header }}
                        </div>
                    </header>
                @endif

                <!-- Notifikasi Pesan Sukses / Error / Info -->
                @if (session('success') || session('error') || session('info'))
                    <div class="max-w-5xl mx-auto px-4 sm:px-6 pt-4">
                        @if (session('success'))
                            <div class="bg-[#EAF5EE] border border-[#D2E6DC] text-[#155E4B] px-4 py-3 rounded-2xl flex items-center justify-between shadow-xs mb-2">
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    <span class="text-xs sm:text-sm font-semibold">{{ session('success') }}</span>
                                </div>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl flex items-center justify-between shadow-xs mb-2">
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 9v4m0 4h.01M10.3 3.5 2.6 18a2 2 0 0 0 1.7 3h15.4a2 2 0 0 0 1.7-3L13.7 3.5a2 2 0 0 0-3.4 0Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    <span class="text-xs sm:text-sm font-semibold">{{ session('error') }}</span>
                                </div>
                            </div>
                        @endif

                        @if (session('info'))
                            <div class="bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 rounded-2xl flex items-center justify-between shadow-xs mb-2">
                                <div class="flex items-center gap-2.5">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke-width="1.8"/><path d="M12 11v5m0-8h.01" stroke-width="1.8" stroke-linecap="round"/></svg>
                                    <span class="text-xs sm:text-sm font-semibold">{{ session('info') }}</span>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Page Content -->
                <main class="max-w-5xl mx-auto px-4 sm:px-6 py-5 sm:py-6">
                    {{ $slot }}
                </main>
            </div>

            <!-- Global Footer -->
            <footer class="max-w-5xl mx-auto w-full px-4 sm:px-6 py-8 border-t border-slate-100 text-center text-xs text-slate-400 space-y-2">
                <p class="font-bold text-slate-700 text-sm">Al Futuh</p>
                <p class="text-xs text-slate-500 font-semibold">Sub Yayasan dari Yayasan Tebar Dakwah Al Islamy</p>
                <p class="text-[11px] max-w-lg mx-auto text-slate-400">Klepu, Rejosari, Semin, Gunungkidul, Daerah Istimewa Yogyakarta • Izin Kemenkumham Nomor : AHU 0006697.AH.01.04</p>
                <p class="text-[11px] text-slate-400">Platform donasi digital terpercaya untuk kemaslahatan umat, dakwah, dan pendidikan santri.</p>
                <p class="text-[10px] text-slate-400 pt-1">© {{ date('Y') }} Al Futuh Peduli. All rights reserved.</p>
            </footer>
        </div>

        @php
            $isAdminPage = request()->routeIs('admin.*') 
                || request()->routeIs('dashboard') 
                || request()->is('admin*') 
                || request()->is('dashboard*')
                || request()->is('keuangan*')
                || request()->is('kategori*')
                || request()->is('kegiatan*');
        @endphp

        <!-- Mobile Bottom Nav (Semua Halaman termasuk Admin) -->
        <x-mobile-bottom-nav />

        <!-- Floating Action Buttons (khusus Publik Donatur) -->
        @if(!$isAdminPage)
            <x-pwa-install-floating />
            <x-whatsapp-floating />
        @endif

        <!-- Floating Notification Donasi Baru Khusus Admin (Hanya di Halaman Admin) -->
        @if($isAdminPage && auth()->check() && auth()->user()->isAdmin())
            <x-admin-donation-floating-notification :is-admin-page="$isAdminPage" />
        @endif

        <!-- SweetAlert2 Configuration & Global Handlers -->
        <script>
            // Toast Notification Preset
            window.Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });

            window.toastSuccess = function(message) {
                Toast.fire({
                    icon: 'success',
                    title: message
                });
            };

            window.toastInfo = function(message) {
                Toast.fire({
                    icon: 'info',
                    title: message
                });
            };

            // SweetAlert General Confirmation Helper
            window.confirmSubmit = function(event, options = {}) {
                event.preventDefault();
                const form = event.target.closest('form') || event.target;
                const title = options.title || 'Konfirmasi Tindakan';
                const text = options.text || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
                const confirmButtonText = options.confirmButtonText || 'Ya, Lanjutkan';
                const cancelButtonText = options.cancelButtonText || 'Batal';
                const icon = options.icon || 'warning';
                const isDanger = options.danger !== false;

                Swal.fire({
                    title: title,
                    text: text,
                    icon: icon,
                    showCancelButton: true,
                    confirmButtonColor: isDanger ? '#dc2626' : (options.confirmButtonColor || '#155E4B'),
                    cancelButtonColor: '#64748b',
                    confirmButtonText: confirmButtonText,
                    cancelButtonText: cancelButtonText,
                    reverseButtons: true,
                    customClass: {
                        popup: 'rounded-3xl shadow-xl',
                        confirmButton: 'rounded-full font-bold px-5 py-2.5 text-xs',
                        cancelButton: 'rounded-full font-bold px-5 py-2.5 text-xs'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
                return false;
            };

            // SweetAlert Delete Confirmation Helper
            window.confirmDelete = function(event, message = 'Data yang dihapus tidak dapat dikembalikan!') {
                return confirmSubmit(event, {
                    title: 'Hapus Data?',
                    text: message,
                    icon: 'warning',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    danger: true
                });
            };

            // SweetAlert Flash Messages
            document.addEventListener('DOMContentLoaded', function() {
                @if (session('success'))
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: {!! json_encode(session('success')) !!},
                        showConfirmButton: false,
                        timer: 2500,
                        timerProgressBar: true,
                        customClass: {
                            popup: 'rounded-3xl'
                        }
                    });
                @endif

                @if (session('error'))
                    Swal.fire({
                        icon: 'error',
                        title: 'Mohon Maaf',
                        text: {!! json_encode(session('error')) !!},
                        confirmButtonColor: '#155E4B',
                        confirmButtonText: 'Tutup',
                        customClass: {
                            popup: 'rounded-3xl',
                            confirmButton: 'rounded-full font-bold px-5 py-2.5 text-xs'
                        }
                    });
                @endif

                @if (session('info'))
                    Swal.fire({
                        icon: 'info',
                        title: 'Informasi',
                        text: {!! json_encode(session('info')) !!},
                        confirmButtonColor: '#155E4B',
                        confirmButtonText: 'Mengerti',
                        customClass: {
                            popup: 'rounded-3xl',
                            confirmButton: 'rounded-full font-bold px-5 py-2.5 text-xs'
                        }
                    });
                @endif

                @if (session('status'))
                    @php
                        $statusMsg = session('status');
                        if ($statusMsg === 'profile-updated') {
                            $statusMsg = 'Profil berhasil diperbarui!';
                        } elseif ($statusMsg === 'password-updated') {
                            $statusMsg = 'Kata sandi berhasil diperbarui!';
                        }
                    @endphp
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: {!! json_encode($statusMsg) !!},
                        showConfirmButton: false,
                        timer: 2500,
                        timerProgressBar: true,
                        customClass: {
                            popup: 'rounded-3xl'
                        }
                    });
                @endif
            });
            // Auto-refresh token CSRF saat tab kembali aktif setelah ditinggal lama (proactive keep-alive)
            let lastPageActive = Date.now();
            document.addEventListener('visibilitychange', function() {
                if (document.visibilityState === 'visible') {
                    const elapsedMinutes = (Date.now() - lastPageActive) / 60000;
                    if (elapsedMinutes >= 15) {
                        fetch('{{ route('refresh-csrf') }}', {
                            headers: { 'X-Requested-With': 'XMLHttpRequest' }
                        })
                        .then(r => r.json())
                        .then(d => {
                            if (d.csrf_token) {
                                const meta = document.querySelector('meta[name="csrf-token"]');
                                if (meta) meta.setAttribute('content', d.csrf_token);
                                document.querySelectorAll('input[name="_token"]').forEach(el => {
                                    el.value = d.csrf_token;
                                });
                            }
                        })
                        .catch(() => {});
                    }
                    lastPageActive = Date.now();
                }
            });
        </script>

        @php
            $parseIniMb = function (string $val): float {
                $val = trim($val);
                if ($val === '' || $val === '-1') return 1024.0;
                $unit = strtolower(substr($val, -1));
                $num = (float) $val;
                return match ($unit) {
                    'g' => round($num * 1024, 1),
                    'm' => round($num, 1),
                    'k' => round($num / 1024, 2),
                    default => round($num / 1048576, 2),
                };
            };
            $serverUploadMaxMb = $parseIniMb((string) ini_get('upload_max_filesize'));
            $serverPostMaxMb = $parseIniMb((string) ini_get('post_max_size'));
            $serverMaxFiles = max(1, (int) ini_get('max_file_uploads'));
        @endphp

        <!-- Global Upload Progress Modal -->
        <div id="global-upload-overlay" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
            <div class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl border border-slate-100 text-center space-y-4">
                <div class="w-12 h-12 rounded-2xl bg-[#EAF5EE] text-[#155E4B] flex items-center justify-center mx-auto">
                    <svg class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                </div>
                <div class="space-y-1">
                    <h4 id="global-upload-title" class="text-sm sm:text-base font-extrabold text-slate-800">Mengunggah File...</h4>
                    <p id="global-upload-subtitle" class="text-xs text-slate-500">Mohon jangan tutup halaman sampai selesai.</p>
                </div>
                <div class="space-y-2">
                    <div class="flex items-center justify-between text-xs font-bold">
                        <span id="global-upload-bytes" class="text-slate-500">0 MB / 0 MB</span>
                        <span id="global-upload-percent" class="text-[#155E4B] font-black text-sm">0%</span>
                    </div>
                    <div class="w-full h-3 bg-slate-100 rounded-full overflow-hidden border border-slate-200">
                        <div id="global-upload-bar" class="h-full bg-[#155E4B] rounded-full transition-all duration-150 ease-out" style="width: 0%;"></div>
                    </div>
                </div>
                <button id="global-upload-cancel" type="button" class="text-xs font-bold text-slate-500 hover:text-rose-600 px-4 py-1.5 rounded-full hover:bg-slate-100 transition">
                    Batalkan Upload
                </button>
            </div>
        </div>

        <script>
            window.SERVER_UPLOAD_LIMITS = {
                maxFileMb: {{ $serverUploadMaxMb }},
                maxPostMb: {{ $serverPostMaxMb }},
                maxFiles: {{ $serverMaxFiles }}
            };

            (function () {
                const overlay = document.getElementById('global-upload-overlay');
                const titleEl = document.getElementById('global-upload-title');
                const subtitleEl = document.getElementById('global-upload-subtitle');
                const bytesEl = document.getElementById('global-upload-bytes');
                const percentEl = document.getElementById('global-upload-percent');
                const barEl = document.getElementById('global-upload-bar');
                const cancelBtn = document.getElementById('global-upload-cancel');

                let activeXhr = null;

                function formatMb(bytes) {
                    return (bytes / (1024 * 1024)).toFixed(2).replace('.', ',') + ' MB';
                }

                function showOverlay(totalBytes) {
                    if (!overlay) return;
                    titleEl.textContent = 'Mengunggah File...';
                    subtitleEl.textContent = 'Mohon jangan tutup halaman sampai selesai.';
                    bytesEl.textContent = '0,00 MB / ' + formatMb(totalBytes);
                    percentEl.textContent = '0%';
                    barEl.style.width = '0%';
                    cancelBtn.classList.remove('hidden');
                    overlay.classList.remove('hidden');
                    overlay.classList.add('flex');
                }

                function hideOverlay() {
                    if (!overlay) return;
                    overlay.classList.add('hidden');
                    overlay.classList.remove('flex');
                }

                if (cancelBtn) {
                    cancelBtn.addEventListener('click', function () {
                        if (activeXhr) {
                            activeXhr.abort();
                            activeXhr = null;
                        }
                        hideOverlay();
                    });
                }

                function validateFormFiles(form) {
                    const maxFileMbAttr = parseFloat(form.getAttribute('data-max-file-mb') || '10');
                    const maxFilesAttr = parseInt(form.getAttribute('data-max-files') || '20', 10);
                    const limits = window.SERVER_UPLOAD_LIMITS || { maxFileMb: 10, maxPostMb: 32, maxFiles: 20 };

                    const effectiveMaxFileMb = Math.min(maxFileMbAttr, limits.maxFileMb);
                    const effectiveMaxPostMb = Math.max(1, Number((limits.maxPostMb * 0.92).toFixed(1)));
                    const effectiveMaxFiles = Math.min(maxFilesAttr, limits.maxFiles);

                    const fileInputs = form.querySelectorAll('input[type="file"]');
                    const errors = [];
                    const warnings = [];
                    let totalBytes = 0;
                    let totalFiles = 0;

                    fileInputs.forEach(input => {
                        const files = Array.from(input.files || []);
                        files.forEach(file => {
                            totalFiles++;
                            totalBytes += file.size;
                            const fileMb = file.size / (1024 * 1024);

                            if (fileMb > effectiveMaxFileMb) {
                                errors.push(`"${file.name}" (${formatMb(file.size)}) melebihi batas per file (${effectiveMaxFileMb} MB).`);
                            } else if (fileMb > effectiveMaxFileMb * 0.8) {
                                warnings.push(`"${file.name}" (${formatMb(file.size)}) mendekati batas maksimal (${effectiveMaxFileMb} MB).`);
                            }
                        });
                    });

                    const totalMb = totalBytes / (1024 * 1024);
                    if (totalFiles > effectiveMaxFiles) {
                        errors.push(`Jumlah file dipilih (${totalFiles}) melebihi batas maksimal sekali unggah (${effectiveMaxFiles} file).`);
                    }
                    if (totalMb > effectiveMaxPostMb) {
                        errors.push(`Total ukuran semua file (${formatMb(totalBytes)}) melebihi batas server (~${effectiveMaxPostMb} MB). Kurangi jumlah atau ukuran file.`);
                    }

                    // Render inline warning box if present
                    let box = form.querySelector('.js-upload-warning-box');
                    if (!box) {
                        box = document.createElement('div');
                        box.className = 'js-upload-warning-box hidden rounded-2xl p-3 text-xs space-y-1 border';
                        const firstFile = form.querySelector('input[type="file"]');
                        if (firstFile && firstFile.parentElement) {
                            firstFile.parentElement.appendChild(box);
                        }
                    }

                    if (totalFiles === 0) {
                        box.className = 'js-upload-warning-box hidden rounded-2xl p-3 text-xs space-y-1 border';
                        box.innerHTML = '';
                    } else if (errors.length > 0) {
                        box.className = 'js-upload-warning-box rounded-2xl p-3 text-xs space-y-1 border bg-rose-50 border-rose-200 text-rose-700 font-semibold';
                        box.innerHTML =
                            `<p class="font-extrabold">Peringatan Batas Upload (${totalFiles} file • Total ${formatMb(totalBytes)}):</p>` +
                            errors.map(e => `<p>• ${e}</p>`).join('') +
                            `<p class="text-[11px] font-normal text-rose-600 pt-0.5">Batas server saat ini: maks ${limits.maxFileMb} MB/file, total ~${effectiveMaxPostMb} MB, maks ${limits.maxFiles} file/unggah.</p>`;
                    } else if (warnings.length > 0) {
                        box.className = 'js-upload-warning-box rounded-2xl p-3 text-xs space-y-1 border bg-amber-50 border-amber-200 text-amber-800 font-semibold';
                        box.innerHTML =
                            `<p class="font-extrabold">Info Upload (${totalFiles} file • Total ${formatMb(totalBytes)}):</p>` +
                            warnings.map(w => `<p>• ${w}</p>`).join('');
                    } else {
                        box.className = 'js-upload-warning-box rounded-2xl p-2.5 text-[11px] border bg-[#EAF5EE] border-[#D2E6DC] text-[#155E4B] font-bold';
                        box.innerHTML = `${totalFiles} file siap diunggah • Total ${formatMb(totalBytes)} (Batas server: maks ${limits.maxFileMb} MB/file, total ~${effectiveMaxPostMb} MB).`;
                    }

                    return { errors, totalBytes, totalFiles };
                }

                document.addEventListener('change', function (e) {
                    if (e.target && e.target.type === 'file') {
                        const form = e.target.closest('form[data-upload-progress="true"]');
                        if (form) {
                            validateFormFiles(form);
                        }
                    }
                });

                document.addEventListener('submit', function (e) {
                    const form = e.target;
                    if (!form || !form.matches || !form.matches('form[data-upload-progress="true"]')) return;
                    if (e.defaultPrevented) return;

                    const check = validateFormFiles(form);
                    if (check.errors.length > 0) {
                        e.preventDefault();
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Ukuran Upload Melebihi Batas',
                                html: check.errors.map(err => `<div class="text-xs text-left mb-1">• ${err}</div>`).join(''),
                                confirmButtonColor: '#155E4B',
                                confirmButtonText: 'Perbaiki File',
                                customClass: { popup: 'rounded-3xl' }
                            });
                        }
                        return;
                    }

                    // Hanya gunakan XHR progress bar jika benar-benar ada file yang diunggah
                    if (check.totalFiles === 0) return;

                    e.preventDefault();
                    const formData = new FormData(form);
                    const xhr = new XMLHttpRequest();
                    activeXhr = xhr;

                    showOverlay(check.totalBytes);

                    xhr.upload.addEventListener('progress', function (evt) {
                        if (!evt.lengthComputable) return;
                        const pct = Math.min(100, Math.round((evt.loaded / evt.total) * 100));
                        percentEl.textContent = pct + '%';
                        barEl.style.width = pct + '%';
                        bytesEl.textContent = formatMb(evt.loaded) + ' / ' + formatMb(evt.total);

                        if (pct >= 100) {
                            titleEl.textContent = 'Memproses & Mengompres...';
                            subtitleEl.textContent = 'Server sedang menyimpan dan mengoptimalkan file Anda.';
                            cancelBtn.classList.add('hidden');
                        }
                    });

                    xhr.addEventListener('load', function () {
                        activeXhr = null;
                        if (xhr.status === 413) {
                            hideOverlay();
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Ukuran File Terlalu Besar (413)',
                                    text: 'Total ukuran file yang diunggah melebihi batas server hosting. Kurangi jumlah foto atau perkecil ukurannya.',
                                    confirmButtonColor: '#155E4B',
                                    customClass: { popup: 'rounded-3xl' }
                                });
                            }
                            return;
                        }

                        if (xhr.status >= 200 && xhr.status < 400) {
                            if (xhr.responseURL) {
                                try {
                                    window.history.replaceState(null, '', xhr.responseURL);
                                } catch (err) {}
                            }
                            document.open();
                            document.write(xhr.responseText);
                            document.close();
                            return;
                        }

                        hideOverlay();
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'error',
                                title: 'Upload Gagal (' + xhr.status + ')',
                                text: 'Terjadi kendala saat mengunggah file. Silakan coba lagi dengan ukuran file lebih kecil.',
                                confirmButtonColor: '#155E4B',
                                customClass: { popup: 'rounded-3xl' }
                            });
                        }
                    });

                    xhr.addEventListener('error', function () {
                        activeXhr = null;
                        hideOverlay();
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'error',
                                title: 'Koneksi Terputus',
                                text: 'Gagal mengunggah file karena koneksi internet terputus. Silakan coba lagi.',
                                confirmButtonColor: '#155E4B',
                                customClass: { popup: 'rounded-3xl' }
                            });
                        }
                    });

                    xhr.open((form.getAttribute('method') || 'POST').toUpperCase(), form.getAttribute('action') || window.location.href, true);
                    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                    xhr.send(formData);
                });
            })();
        </script>

        <!-- PWA Service Worker Registration -->
        <script>
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', () => {
                    navigator.serviceWorker.register('/sw.js')
                        .then((reg) => console.log('Al Futuh PWA Ready!', reg.scope))
                        .catch((err) => console.log('SW Registration Failed:', err));
                });
            }
        </script>
    </body>
</html>
