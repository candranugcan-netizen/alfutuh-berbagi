<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Kajian Islam - Al Futuh</title>

    <link rel="icon" type="image/png" href="{{ asset('images/icon-192.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/icon-192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/icon-192.png') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#2B5B84">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&family=manrope:500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#F7FAFC] text-slate-800 pb-20 min-h-screen"
      x-data="{
          tab: @js($activeTab),
          openRangkuman: null,
          copiedId: null,
          copyText(id, text) {
              if (!navigator.clipboard) return;
              navigator.clipboard.writeText(text).then(() => {
                  this.copiedId = id;
                  setTimeout(() => { this.copiedId = null; }, 2000);
              });
          }
      }">

    <!-- Top Header -->
    <header class="bg-white sticky top-0 z-40 border-b border-[#E2EEF6]">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <a href="{{ route('islami.index') }}"
                   class="w-9 h-9 rounded-full bg-[#F0F6FA] hover:bg-[#E2EEF6] border border-[#D6E6F2] flex items-center justify-center text-[#2B5B84] shrink-0 transition active:scale-95"
                   aria-label="Kembali ke Fitur Islami">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <div class="min-w-0">
                    <h1 class="font-extrabold text-base sm:text-lg text-[#2B5B84] leading-none truncate">Kajian Islam</h1>
                    <p class="text-[10px] font-bold text-slate-400 mt-0.5 truncate">Jadwal, Rekaman &amp; Rangkuman Kajian</p>
                </div>
            </div>

            <a href="{{ route('islami.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#2B5B84] hover:bg-[#E2EEF6] bg-[#F0F6FA] border border-[#D6E6F2] px-3.5 py-1.5 rounded-full transition shrink-0">
                <span>Fitur Islami</span>
            </a>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 pt-5 space-y-5">

        <!-- POP-UP PROMOSI GRUP WA MAJELIS TA'LIM MIFTAHUL KHAYR -->
        <div x-data="{
                showWaPopup: false,
                dontShowToday: false,
                init() {
                    try {
                        const hideDate = localStorage.getItem('alfutuh_kajian_wa_popup_hide_date');
                        const todayStr = new Date().toISOString().slice(0, 10);
                        if (hideDate === todayStr) return;
                    } catch (e) {}
                    setTimeout(() => { this.showWaPopup = true; }, 450);
                },
                closeWaPopup() {
                    this.showWaPopup = false;
                    if (this.dontShowToday) {
                        try {
                            localStorage.setItem('alfutuh_kajian_wa_popup_hide_date', new Date().toISOString().slice(0, 10));
                        } catch (e) {}
                    }
                }
            }"
            x-show="showWaPopup"
            x-cloak
            @keydown.escape.window="closeWaPopup()"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6"
            style="display: none;">

            <!-- Backdrop -->
            <div x-show="showWaPopup"
                 x-transition:enter="ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="closeWaPopup()"
                 class="fixed inset-0 bg-slate-900/55 backdrop-blur-xs"></div>

            <!-- Modal Card -->
            <div x-show="showWaPopup"
                 x-transition:enter="ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95"
                 class="relative z-10 bg-white rounded-3xl max-w-md w-full border border-emerald-200 shadow-2xl overflow-hidden">

                <!-- Header WhatsApp -->
                <div class="bg-gradient-to-r from-[#155E4B] to-[#25D366] text-white p-5 relative">
                    <button type="button" @click="closeWaPopup()"
                            class="absolute top-3.5 right-3.5 w-8 h-8 rounded-full bg-black/20 hover:bg-black/35 text-white flex items-center justify-center transition"
                            aria-label="Tutup Pop-up">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>

                    <div class="flex items-center gap-3 pr-8">
                        <div class="w-11 h-11 rounded-2xl bg-white/20 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 text-white fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.41a8.17 8.17 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.19 8.19 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.66c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.13-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.02-1.25-.75-.67-1.26-1.5-1.4-1.75-.15-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.35-.77-1.85-.2-.49-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.43 1.03 2.6.13.17 1.77 2.7 4.29 3.79.6.26 1.07.41 1.44.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.08.15-1.18-.06-.1-.23-.17-.48-.29z"/>
                            </svg>
                        </div>
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-wider bg-white/20 px-2.5 py-0.5 rounded-full">
                                Grup WhatsApp Kajian
                            </span>
                            <h2 class="text-base font-extrabold mt-1 leading-snug">Majelis Ta'lim Miftahul Khayr</h2>
                        </div>
                    </div>
                </div>

                <!-- Body -->
                <div class="p-5 space-y-4">
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Dapatkan informasi <strong>jadwal kajian terbaru, tautan live, rekaman, serta rangkuman faedah ilmu</strong> langsung di WhatsApp Anda bersama jamaah <strong>Majelis Ta'lim Miftahul Khayr</strong>.
                    </p>

                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" x-model="dontShowToday" class="rounded border-slate-300 text-[#155E4B] focus:ring-[#155E4B]">
                        <span class="text-xs text-slate-500 font-medium">Jangan tampilkan lagi hari ini</span>
                    </label>

                    <div class="flex flex-col sm:flex-row gap-2 pt-1">
                        <a href="https://chat.whatsapp.com/LXFhrf0EE1G1bIg5ZLNdxs"
                           target="_blank"
                           rel="noopener noreferrer"
                           @click="closeWaPopup()"
                           class="flex-1 inline-flex items-center justify-center gap-2 bg-[#25D366] hover:bg-[#1ebe5b] text-white font-extrabold text-xs px-4 py-3 rounded-full shadow-sm transition active:scale-95">
                            <span>Gabung Grup WA</span>
                            <span>→</span>
                        </a>
                        <button type="button" @click="closeWaPopup()"
                                class="sm:w-auto inline-flex items-center justify-center bg-slate-100 hover:bg-slate-200 text-slate-700 font-extrabold text-xs px-4 py-3 rounded-full transition active:scale-95">
                            Nanti Saja
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hero Card -->
        <div class="bg-[#2B5B84] rounded-3xl p-5 sm:p-6 text-white border border-[#1E4363] space-y-3">
            <span class="inline-flex items-center gap-1.5 bg-white/15 text-sky-50 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full uppercase tracking-wider">
                Majelis Ilmu Al Futuh
            </span>
            <h2 class="text-lg sm:text-xl font-extrabold">Pusat Informasi Kajian Yayasan</h2>
            <p class="text-xs text-sky-100/90 leading-relaxed">
                Ikuti jadwal kajian rutin &amp; tematik, simak ulang rekaman kajian, dan baca rangkuman faedah ilmiahnya.
            </p>
            <div class="pt-0.5">
                <a href="https://chat.whatsapp.com/LXFhrf0EE1G1bIg5ZLNdxs"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 bg-[#25D366] hover:bg-[#1ebe5b] text-white font-extrabold text-xs px-4 py-2 rounded-full shadow-sm transition active:scale-95">
                    <span>Gabung Grup WA Majelis Ta'lim Miftahul Khayr →</span>
                </a>
            </div>
        </div>

        <!-- 3 Tabs: Jadwal, Rekaman, Rangkuman -->
        <div class="grid grid-cols-3 gap-1.5 sm:gap-2 bg-white p-1.5 rounded-2xl border border-[#E2EEF6]">
            <button type="button" @click="tab = 'jadwal'"
                    :class="tab === 'jadwal' ? 'bg-[#2B5B84] text-white shadow-xs font-extrabold' : 'text-slate-600 hover:bg-[#F0F6FA] hover:text-[#2B5B84] font-bold'"
                    class="py-2.5 px-2 sm:px-3 rounded-xl text-[11px] sm:text-xs transition flex items-center justify-center gap-1.5">
                <span>Jadwal</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px]"
                      :class="tab === 'jadwal' ? 'bg-white/20 text-white' : 'bg-[#F0F6FA] text-[#2B5B84]'">{{ $jadwalKajians->count() }}</span>
            </button>

            <button type="button" @click="tab = 'rekaman'"
                    :class="tab === 'rekaman' ? 'bg-[#2B5B84] text-white shadow-xs font-extrabold' : 'text-slate-600 hover:bg-[#F0F6FA] hover:text-[#2B5B84] font-bold'"
                    class="py-2.5 px-2 sm:px-3 rounded-xl text-[11px] sm:text-xs transition flex items-center justify-center gap-1.5">
                <span>Rekaman</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px]"
                      :class="tab === 'rekaman' ? 'bg-white/20 text-white' : 'bg-[#F0F6FA] text-[#2B5B84]'">{{ $rekamanKajians->count() }}</span>
            </button>

            <button type="button" @click="tab = 'rangkuman'"
                    :class="tab === 'rangkuman' ? 'bg-[#2B5B84] text-white shadow-xs font-extrabold' : 'text-slate-600 hover:bg-[#F0F6FA] hover:text-[#2B5B84] font-bold'"
                    class="py-2.5 px-2 sm:px-3 rounded-xl text-[11px] sm:text-xs transition flex items-center justify-center gap-1.5">
                <span>Rangkuman</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px]"
                      :class="tab === 'rangkuman' ? 'bg-white/20 text-white' : 'bg-[#F0F6FA] text-[#2B5B84]'">{{ $rangkumanKajians->count() }}</span>
            </button>
        </div>

        <!-- TAB 1: JADWAL KAJIAN -->
        <section x-show="tab === 'jadwal'" x-cloak class="space-y-3">
            @forelse($jadwalKajians as $item)
                <div class="bg-white rounded-3xl border border-[#E2EEF6] p-4 sm:p-5 space-y-3 shadow-2xs">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider bg-[#F0F6FA] text-[#2B5B84] border border-[#D6E6F2] px-2.5 py-0.5 rounded-full">
                            Jadwal Kajian
                        </span>
                        @if($item->tanggal)
                            <span class="text-[11px] font-bold text-slate-500">
                                📅 {{ $item->tanggal->translatedFormat('l, d M Y') }}
                            </span>
                        @endif
                    </div>

                    <div>
                        <h3 class="font-extrabold text-sm sm:text-base text-slate-800">{{ $item->judul }}</h3>
                        @if($item->pemateri)
                            <p class="text-xs font-bold text-[#155E4B] mt-1">Pemateri: {{ $item->pemateri }}</p>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-slate-600 bg-[#F7FAFC] p-3 rounded-2xl border border-[#E2EEF6]">
                        <div class="flex items-center gap-2">
                            <span class="text-slate-400 font-bold">Waktu:</span>
                            <span class="font-semibold text-slate-700">{{ $item->waktu ?: 'Menyesuaikan jadwal' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-slate-400 font-bold">Lokasi:</span>
                            <span class="font-semibold text-slate-700">{{ $item->lokasi ?: 'Masjid / Majelis Al Futuh' }}</span>
                        </div>
                    </div>

                    @if($item->rangkuman)
                        <p class="text-xs text-slate-600 leading-relaxed">{{ $item->rangkuman }}</p>
                    @endif

                    @if($item->link_media)
                        <div class="pt-1">
                            <a href="{{ $item->link_media }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-1.5 bg-[#2B5B84] hover:bg-[#1E4363] text-white font-bold text-xs px-4 py-2 rounded-full transition active:scale-95">
                                <span>Buka Tautan / Live</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                        </div>
                    @endif
                </div>
            @empty
                <div class="bg-white rounded-3xl border border-[#E2EEF6] p-10 text-center space-y-2">
                    <p class="text-sm font-extrabold text-slate-700">Belum Ada Jadwal Kajian</p>
                    <p class="text-xs text-slate-400">Jadwal kajian terbaru akan tampil di sini setelah ditambahkan oleh admin.</p>
                </div>
            @endforelse
        </section>

        <!-- TAB 2: REKAMAN KAJIAN -->
        <section x-show="tab === 'rekaman'" x-cloak class="space-y-4">
            @forelse($rekamanKajians as $item)
                <div class="bg-white rounded-3xl border border-[#E2EEF6] p-4 sm:p-5 space-y-3 shadow-2xs">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider bg-rose-50 text-rose-700 border border-rose-200 px-2.5 py-0.5 rounded-full">
                            Rekaman Kajian
                        </span>
                        <div class="flex items-center gap-2 text-[11px] text-slate-400 font-semibold">
                            @if($item->durasi)
                                <span>⏱ {{ $item->durasi }}</span>
                            @endif
                            @if($item->tanggal)
                                <span>• {{ $item->tanggal->translatedFormat('d M Y') }}</span>
                            @endif
                        </div>
                    </div>

                    <div>
                        <h3 class="font-extrabold text-sm sm:text-base text-slate-800">{{ $item->judul }}</h3>
                        @if($item->pemateri)
                            <p class="text-xs font-bold text-[#155E4B] mt-1">Pemateri: {{ $item->pemateri }}</p>
                        @endif
                    </div>

                    @if($item->youtube_embed_url)
                        <div class="aspect-video w-full rounded-2xl overflow-hidden bg-slate-900 border border-[#E2EEF6]">
                            <iframe class="w-full h-full" src="{{ $item->youtube_embed_url }}" title="{{ $item->judul }}" allowfullscreen loading="lazy"></iframe>
                        </div>
                    @endif

                    @if($item->rangkuman)
                        <p class="text-xs text-slate-600 leading-relaxed">{{ $item->rangkuman }}</p>
                    @endif

                    @if($item->link_media)
                        <div>
                            <a href="{{ $item->link_media }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-1.5 bg-[#2B5B84] hover:bg-[#1E4363] text-white font-bold text-xs px-4 py-2 rounded-full transition active:scale-95">
                                <span>Putar Rekaman</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M10 9.5l5 2.5-5 2.5v-5z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                        </div>
                    @endif
                </div>
            @empty
                <div class="bg-white rounded-3xl border border-[#E2EEF6] p-10 text-center space-y-2">
                    <p class="text-sm font-extrabold text-slate-700">Belum Ada Rekaman Kajian</p>
                    <p class="text-xs text-slate-400">Rekaman video atau audio kajian akan tampil di sini setelah diunggah admin.</p>
                </div>
            @endforelse
        </section>

        <!-- TAB 3: RANGKUMAN KAJIAN -->
        <section x-show="tab === 'rangkuman'" x-cloak class="space-y-3">
            @forelse($rangkumanKajians as $item)
                <div class="bg-white rounded-3xl border border-[#E2EEF6] p-4 sm:p-5 space-y-3 shadow-2xs">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider bg-[#EAF5EE] text-[#155E4B] border border-[#D2E6DC] px-2.5 py-0.5 rounded-full">
                            Rangkuman Kajian
                        </span>
                        @if($item->tanggal)
                            <span class="text-[11px] font-bold text-slate-400">{{ $item->tanggal->translatedFormat('d M Y') }}</span>
                        @endif
                    </div>

                    <div>
                        <h3 class="font-extrabold text-sm sm:text-base text-slate-800">{{ $item->judul }}</h3>
                        @if($item->pemateri)
                            <p class="text-xs font-bold text-[#155E4B] mt-1">Pemateri: {{ $item->pemateri }}</p>
                        @endif
                    </div>

                    @if($item->rangkuman)
                        <div class="bg-[#F7FAFC] border border-[#E2EEF6] rounded-2xl p-3.5 text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line"
                             :class="openRangkuman === {{ $item->id }} ? '' : 'line-clamp-5'">{{ $item->rangkuman }}</div>
                    @endif

                    @if($item->rangkuman || $item->file_pdf)
                        <div class="flex flex-wrap items-center gap-2">
                            @if($item->rangkuman)
                                <button type="button"
                                        @click="openRangkuman = (openRangkuman === {{ $item->id }} ? null : {{ $item->id }})"
                                        class="text-xs font-extrabold text-[#2B5B84] bg-[#F0F6FA] hover:bg-[#E2EEF6] border border-[#D6E6F2] px-3.5 py-1.5 rounded-full transition">
                                    <span x-text="openRangkuman === {{ $item->id }} ? 'Ringkas' : 'Baca Lengkap'"></span>
                                </button>

                                <button type="button"
                                        @click="copyText({{ $item->id }}, @js($item->judul . ($item->pemateri ? ' - ' . $item->pemateri : '') . "\n\n" . $item->rangkuman))"
                                        class="text-xs font-bold text-[#155E4B] bg-[#EAF5EE] hover:bg-[#DCEEE5] border border-[#D2E6DC] px-3.5 py-1.5 rounded-full transition">
                                    <span x-text="copiedId === {{ $item->id }} ? 'Tersalin ✓' : 'Salin Rangkuman'"></span>
                                </button>
                            @endif

                            @if($item->file_pdf)
                                <a href="{{ $item->pdf_url }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1.5 text-xs font-extrabold text-white bg-[#2B5B84] hover:bg-[#1E4363] px-3.5 py-1.5 rounded-full transition active:scale-95">
                                    <span>📄 Buka PDF</span>
                                </a>
                                <a href="{{ $item->pdf_url }}" download
                                   class="inline-flex items-center gap-1.5 text-xs font-bold text-[#2B5B84] bg-[#F0F6FA] hover:bg-[#E2EEF6] border border-[#D6E6F2] px-3.5 py-1.5 rounded-full transition active:scale-95">
                                    <span>Unduh PDF ↓</span>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            @empty
                <div class="bg-white rounded-3xl border border-[#E2EEF6] p-10 text-center space-y-2">
                    <p class="text-sm font-extrabold text-slate-700">Belum Ada Rangkuman Kajian</p>
                    <p class="text-xs text-slate-400">Rangkuman dan catatan faedah kajian akan tampil di sini setelah ditambahkan admin.</p>
                </div>
            @endforelse
        </section>

    </main>

    <x-islami-bottom-nav />
</body>
</html>
