<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Fitur Islami - Al Futuh</title>

    <!-- Favicon & PWA Icons -->
    <link rel="icon" type="image/png" href="{{ asset('images/icon-192.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/icon-192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/icon-192.png') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#2B5B84">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Al Futuh">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&family=manrope:500,600,700,800&family=amiri:400,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#F7FAFC] text-slate-800 pb-24 md:pb-12 min-h-screen"
      x-data="{
          comingSoonModal: false,
          dakwahModal: false,
          selectedFeature: ''
      }">

    <!-- Top Header (Flat & Biru Kalem) -->
    <header class="bg-white sticky top-0 z-40 border-b border-[#E2EEF6]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="{{ route('landing') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('images/icon-192.png') }}" alt="Al Futuh" class="w-10 h-10 object-contain rounded-xl">
                <div>
                    <h1 class="font-extrabold text-lg sm:text-xl text-[#2B5B84] leading-none tracking-tight">Al Futuh</h1>
                    <p class="text-[9px] font-bold text-[#155E4B] mt-0.5 uppercase tracking-[0.2em]">Fitur Islami</p>
                </div>
            </a>

            <!-- Desktop Navigation Menu -->
            <nav class="hidden md:flex items-center gap-6 text-xs font-bold text-slate-600">
                <a href="{{ route('landing') }}" class="hover:text-[#2B5B84] transition">Beranda</a>
                <a href="{{ route('islami.index') }}" class="text-[#2B5B84] hover:text-[#1E4363] transition">Fitur Islami</a>
                <a href="{{ route('programs.index') }}" class="hover:text-[#2B5B84] transition">Program</a>
                <a href="{{ route('donations.my-donations') }}" class="hover:text-[#2B5B84] transition">Riwayat</a>
                <a href="{{ route('transparansi') }}" class="hover:text-[#2B5B84] transition">Transparansi</a>
            </nav>

            <!-- Right Actions -->
            <div class="flex items-center gap-2">
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#155E4B] hover:bg-[#EAF5EE] bg-[#F2F7F4] border border-[#D2E6DC] px-3.5 py-1.5 sm:py-2 rounded-full transition active:scale-95">
                    <span>←</span>
                    <span>Beranda Donasi</span>
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 pt-5 space-y-6">

        <!-- 0. POP-UP NOTIF PENGEMBANGAN FITUR ISLAMI -->
        <div x-data="{
                showDevPopup: false,
                dontShowToday: false,
                init() {
                    const hideDate = localStorage.getItem('alfutuh_islami_popup_hide_date');
                    const todayStr = new Date().toISOString().slice(0, 10);
                    const seenSession = sessionStorage.getItem('alfutuh_islami_popup_seen');
                    if (hideDate === todayStr || seenSession) return;
                    setTimeout(() => { this.showDevPopup = true; }, 500);
                },
                closeDevPopup() {
                    this.showDevPopup = false;
                    sessionStorage.setItem('alfutuh_islami_popup_seen', 'true');
                    if (this.dontShowToday) {
                        localStorage.setItem('alfutuh_islami_popup_hide_date', new Date().toISOString().slice(0, 10));
                    }
                }
            }"
            x-show="showDevPopup"
            x-cloak
            @keydown.escape.window="closeDevPopup()"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6">

            <!-- Backdrop -->
            <div x-show="showDevPopup"
                 x-transition:enter="ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="closeDevPopup()"
                 class="fixed inset-0 bg-slate-900/55 backdrop-blur-xs"></div>

            <!-- Modal Card -->
            <div x-show="showDevPopup"
                 x-transition:enter="ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95"
                 class="relative z-10 bg-white rounded-3xl max-w-md w-full border border-amber-200 shadow-2xl overflow-hidden">

                <!-- Header Peringatan -->
                <div class="bg-amber-500 text-white p-5 relative">
                    <button type="button" @click="closeDevPopup()"
                            class="absolute top-3.5 right-3.5 w-8 h-8 rounded-full bg-black/20 hover:bg-black/35 text-white flex items-center justify-center transition"
                            aria-label="Tutup Pemberitahuan">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>

                    <div class="flex items-center gap-3 pr-8">
                        <div class="w-10 h-10 rounded-2xl bg-white/20 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-wider bg-white/20 px-2.5 py-0.5 rounded-full">
                                Dalam Pengembangan
                            </span>
                            <h2 class="text-base font-extrabold mt-1 leading-snug">Pemberitahuan Fitur Islami</h2>
                        </div>
                    </div>
                </div>

                <!-- Isi Pesan -->
                <div class="p-5 space-y-4">
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Halaman dan layanan Fitur Islami ini masih dalam tahap pengembangan. Kesalahan data maupun ketidaktepatan respons (termasuk pada fitur AI dan jadwal) masih mungkin terjadi.
                    </p>
                    <p class="text-xs text-slate-600 leading-relaxed bg-amber-50 border border-amber-100 rounded-2xl p-3">
                        Masukan, saran perbaikan, dan dukungan Anda sangat terbuka bagi tim pengembang. <strong>Apabila menemukan bug atau kesalahan pada sistem, silakan hubungi developer.</strong>
                    </p>

                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" x-model="dontShowToday" class="rounded border-slate-300 text-amber-500 focus:ring-amber-500">
                        <span class="text-xs text-slate-500 font-medium">Jangan tampilkan lagi hari ini</span>
                    </label>

                    <div class="flex flex-col sm:flex-row gap-2 pt-1">
                        <a href="https://wa.me/6285743377335"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="flex-1 inline-flex items-center justify-center gap-1.5 bg-amber-500 hover:bg-amber-600 text-white font-extrabold text-xs px-4 py-2.5 rounded-full transition active:scale-95">
                            <span>Hubungi Developer</span>
                        </a>
                        <button type="button" @click="closeDevPopup()"
                                class="flex-1 inline-flex items-center justify-center bg-slate-100 hover:bg-slate-200 text-slate-700 font-extrabold text-xs px-4 py-2.5 rounded-full transition active:scale-95">
                            Mengerti, Lanjutkan
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. BANNER JADWAL SHOLAT (FLAT & COMPACT) -->
        <x-jadwal-sholat-card :show-islami-button="false" />

        <!-- 3. TOMBOL GRID FITUR ISLAMI (4 FITUR UTAMA - FLAT & BULAT) -->
        <div class="space-y-3">

            <div class="grid grid-cols-4 gap-x-2 gap-y-4 sm:gap-4 px-1">
                <!-- 1. Al-Qur'an -->
                <a href="{{ route('islami.quran.index') }}"
                   class="group flex flex-col items-center text-center gap-1.5 transition active:scale-95">
                    <div class="relative w-13 h-13 sm:w-16 sm:h-16 rounded-full bg-[#F0F6FA] group-hover:bg-[#E2EEF6] border border-[#D6E6F2] flex items-center justify-center text-[#2B5B84] group-hover:scale-105 transition p-3 sm:p-4">
                        <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.5c-2.5-2-6-2.5-9-2v13c3-.5 6.5 0 9 2m0-13c2.5-2 6-2.5 9-2v13c-3-.5-6.5 0-9 2m0-13v13"/>
                        </svg>
                        <span class="absolute -top-1 -right-2 text-[7px] sm:text-[8px] font-extrabold bg-sky-100 text-sky-800 border border-sky-200 px-1.5 py-0.5 rounded-full leading-none">Pengembangan</span>
                    </div>
                    <span class="text-[10px] sm:text-xs font-bold text-slate-700 group-hover:text-[#2B5B84] leading-tight">Al-Qur'an</span>
                </a>

                <!-- 2. Hadits -->
                <a href="{{ route('islami.hadits.index') }}"
                   class="group flex flex-col items-center text-center gap-1.5 transition active:scale-95">
                    <div class="relative w-13 h-13 sm:w-16 sm:h-16 rounded-full bg-[#F0F6FA] group-hover:bg-[#E2EEF6] border border-[#D6E6F2] flex items-center justify-center text-[#2B5B84] group-hover:scale-105 transition p-3 sm:p-4">
                        <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"/>
                        </svg>
                        <span class="absolute -top-1 -right-2 text-[7px] sm:text-[8px] font-extrabold bg-sky-100 text-sky-800 border border-sky-200 px-1.5 py-0.5 rounded-full leading-none">Pengembangan</span>
                    </div>
                    <span class="text-[10px] sm:text-xs font-bold text-slate-700 group-hover:text-[#2B5B84] leading-tight">Hadits</span>
                </a>

                <!-- 3. Kajian -->
                <a href="{{ route('islami.kajian.index') }}"
                   class="group flex flex-col items-center text-center gap-1.5 transition active:scale-95">
                    <div class="relative w-13 h-13 sm:w-16 sm:h-16 rounded-full bg-[#F0F6FA] group-hover:bg-[#E2EEF6] border border-[#D6E6F2] flex items-center justify-center text-[#2B5B84] group-hover:scale-105 transition p-3 sm:p-4">
                        <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <rect x="3" y="5" width="18" height="14" rx="2.5" stroke-width="1.8"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 9.5l5 2.5-5 2.5v-5z"/>
                        </svg>
                        <span class="absolute -top-1 -right-2 text-[7px] sm:text-[8px] font-extrabold bg-sky-100 text-sky-800 border border-sky-200 px-1.5 py-0.5 rounded-full leading-none">Pengembangan</span>
                    </div>
                    <span class="text-[10px] sm:text-xs font-bold text-slate-700 group-hover:text-[#2B5B84] leading-tight">Kajian</span>
                </a>

                <!-- 7. Buletin (Dalam Pengembangan) -->
                <button type="button" @click="selectedFeature = 'Buletin'; comingSoonModal = true"
                        class="group flex flex-col items-center text-center gap-1.5 transition active:scale-95">
                    <div class="relative w-13 h-13 sm:w-16 sm:h-16 rounded-full bg-[#F0F6FA] group-hover:bg-[#E2EEF6] border border-[#D6E6F2] flex items-center justify-center text-[#2B5B84] group-hover:scale-105 transition p-3 sm:p-4">
                        <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                        </svg>
                        <span class="absolute -top-1 -right-1 text-[8px] font-extrabold bg-amber-100 text-amber-800 border border-amber-200 px-1.5 py-0.5 rounded-full leading-none">Segera</span>
                    </div>
                    <span class="text-[10px] sm:text-xs font-bold text-slate-700 group-hover:text-[#2B5B84] leading-tight">Buletin</span>
                </button>

                <!-- 8. Tanya Ustadz (Dalam Pengembangan) -->
                <button type="button" @click="selectedFeature = 'Tanya Ustadz'; comingSoonModal = true"
                        class="group flex flex-col items-center text-center gap-1.5 transition active:scale-95">
                    <div class="relative w-13 h-13 sm:w-16 sm:h-16 rounded-full bg-[#F0F6FA] group-hover:bg-[#E2EEF6] border border-[#D6E6F2] flex items-center justify-center text-[#2B5B84] group-hover:scale-105 transition p-3 sm:p-4">
                        <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                        </svg>
                        <span class="absolute -top-1 -right-1 text-[8px] font-extrabold bg-amber-100 text-amber-800 border border-amber-200 px-1.5 py-0.5 rounded-full leading-none">Segera</span>
                    </div>
                    <span class="text-[10px] sm:text-xs font-bold text-slate-700 group-hover:text-[#2B5B84] leading-tight">Tanya Ustadz</span>
                </button>
            </div>
        </div>

    </main>

    <!-- MODAL PILIHAN KHUTBAH & KULTUM AI -->
    <div x-show="dakwahModal" x-cloak
         @keydown.escape.window="dakwahModal = false"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50"
         style="display: none;">
        <div @click.away="dakwahModal = false"
             class="bg-white rounded-3xl max-w-sm w-full p-5 sm:p-6 space-y-4 shadow-xl border border-[#E2EEF6]">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#2B5B84] bg-[#F0F6FA] px-2.5 py-0.5 rounded-full border border-[#D6E6F2]">
                        Generatif Dakwah AI
                    </span>
                    <h4 class="font-extrabold text-base text-slate-800 mt-1">Pilih Jenis Naskah</h4>
                </div>
                <button type="button" @click="dakwahModal = false"
                        class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition"
                        aria-label="Tutup">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="space-y-2.5">
                <a href="{{ route('islami.khutbah.index') }}"
                   class="flex items-center gap-3 p-3.5 rounded-2xl bg-[#F7FAFC] hover:bg-[#F0F6FA] border border-[#E2EEF6] hover:border-[#93C5FD] transition group">
                    <div class="w-11 h-11 rounded-2xl bg-[#2B5B84] text-white flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/>
                        </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="font-extrabold text-sm text-slate-800 group-hover:text-[#2B5B84]">Khutbah Jumat AI</p>
                        <p class="text-[11px] text-slate-500">Naskah Khutbah Pertama &amp; Kedua</p>
                    </div>
                    <span class="text-slate-400 group-hover:text-[#2B5B84] font-bold">→</span>
                </a>

                <a href="{{ route('islami.kultum.index') }}"
                   class="flex items-center gap-3 p-3.5 rounded-2xl bg-[#F7FAFC] hover:bg-[#F0F6FA] border border-[#E2EEF6] hover:border-[#93C5FD] transition group">
                    <div class="w-11 h-11 rounded-2xl bg-[#155E4B] text-white flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                        </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="font-extrabold text-sm text-slate-800 group-hover:text-[#155E4B]">Kultum &amp; Ceramah AI</p>
                        <p class="text-[11px] text-slate-500">Materi kultum, pengajian &amp; tausiyah</p>
                    </div>
                    <span class="text-slate-400 group-hover:text-[#155E4B] font-bold">→</span>
                </a>
            </div>
        </div>
    </div>

    <!-- MODAL INFO PENGEMBANGAN BERTAHAP -->
    <div x-show="comingSoonModal" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50"
         style="display: none;">
        <div @click.away="comingSoonModal = false"
             class="bg-white rounded-3xl max-w-sm w-full p-6 text-center space-y-4 shadow-xl border border-[#E2EEF6]">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-amber-50 text-amber-600 border border-amber-200 flex items-center justify-center">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/>
                </svg>
            </div>
            <div class="space-y-1.5">
                <span class="inline-block text-[10px] font-extrabold uppercase tracking-wider bg-amber-100 text-amber-800 px-2.5 py-0.5 rounded-full">
                    Dalam Tahap Pengembangan
                </span>
                <h4 class="font-extrabold text-base text-slate-800" x-text="selectedFeature"></h4>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Fitur ini sedang dalam tahap pengembangan bertahap untuk memberikan pengalaman ibadah terbaik bagi Anda.
                </p>
            </div>
            <button type="button" @click="comingSoonModal = false"
                    class="w-full bg-[#2B5B84] hover:bg-[#1E4363] text-white font-bold text-xs py-2.5 rounded-full transition active:scale-95">
                Mengerti
            </button>
        </div>
    </div>

    <!-- Footer -->
    <footer class="max-w-5xl mx-auto px-4 sm:px-6 mt-10 text-center text-xs text-slate-400 space-y-2 border-t border-[#E2EEF6] pt-8 pb-4">
        <p class="font-bold text-slate-700 text-sm">Al Futuh</p>
        <p class="text-xs text-slate-500 font-semibold">Sub Yayasan dari Yayasan Tebar Dakwah Al Islamy</p>
        <p class="text-[11px] max-w-lg mx-auto text-slate-400">Klepu, Rejosari, Semin, Gunungkidul, Daerah Istimewa Yogyakarta • Izin Kemenkumham Nomor : AHU 0006697.AH.01.04</p>
        <p class="text-[10px] text-slate-400 pt-1">© {{ date('Y') }} Al Futuh Peduli. All rights reserved.</p>
    </footer>

    <x-islami-bottom-nav />

</body>
</html>
