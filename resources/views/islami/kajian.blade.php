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
<body class="font-sans antialiased bg-[#F7FAFC] text-slate-800 pb-24 min-h-screen"
      x-data="{
          tab: @js($activeTab),
          galleryModal: false,
          activePost: null,
          activePhotoIndex: 0,
          pressTimer: null,
          touchStartX: 0,
          openPost(post) {
              this.activePost = post;
              this.activePhotoIndex = 0;
              this.galleryModal = true;
              document.body.classList.add('overflow-hidden');
          },
          closePost() {
              this.galleryModal = false;
              this.activePost = null;
              document.body.classList.remove('overflow-hidden');
          },
          startLongPress(post) {
              clearTimeout(this.pressTimer);
              this.pressTimer = setTimeout(() => {
                  if (navigator.vibrate) {
                      try { navigator.vibrate(25); } catch (e) {}
                  }
                  this.openPost(post);
              }, 380);
          },
          cancelLongPress() {
              clearTimeout(this.pressTimer);
          },
          nextPhoto() {
              if (!this.activePost || this.activePost.photos.length <= 1) return;
              this.activePhotoIndex = (this.activePhotoIndex + 1) % this.activePost.photos.length;
          },
          prevPhoto() {
              if (!this.activePost || this.activePost.photos.length <= 1) return;
              this.activePhotoIndex = (this.activePhotoIndex - 1 + this.activePost.photos.length) % this.activePost.photos.length;
          },
          handleSwipeStart(e) {
              this.touchStartX = e.changedTouches[0].screenX;
          },
          handleSwipeEnd(e) {
              const diff = e.changedTouches[0].screenX - this.touchStartX;
              if (Math.abs(diff) > 40) {
                  if (diff < 0) this.nextPhoto();
                  else this.prevPhoto();
              }
          }
      }"
      @keydown.escape.window="if (galleryModal) closePost()"
      @keydown.arrow-right.window="if (galleryModal) nextPhoto()"
      @keydown.arrow-left.window="if (galleryModal) prevPhoto()">

    <!-- Top Header -->
    <header class="bg-white sticky top-0 z-40 border-b border-[#E2EEF6]">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <a href="{{ route('landing') }}"
                   class="w-9 h-9 rounded-full bg-[#F0F6FA] hover:bg-[#E2EEF6] border border-[#D6E6F2] flex items-center justify-center text-[#2B5B84] shrink-0 transition active:scale-95"
                   aria-label="Kembali ke Beranda">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <div class="min-w-0">
                    <h1 class="font-extrabold text-base sm:text-lg text-[#2B5B84] leading-none truncate">Kajian Islam</h1>
                </div>
            </div>

            <a href="{{ route('landing') }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#2B5B84] hover:bg-[#E2EEF6] bg-[#F0F6FA] border border-[#D6E6F2] px-3.5 py-1.5 rounded-full transition shrink-0">
                <span>Beranda</span>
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

            <div x-show="showWaPopup"
                 x-transition:enter="ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="closeWaPopup()"
                 class="fixed inset-0 bg-slate-900/55 backdrop-blur-xs"></div>

            <div x-show="showWaPopup"
                 x-transition:enter="ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-3 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-3 sm:scale-95"
                 class="relative z-10 bg-white rounded-3xl max-w-sm w-full border border-slate-200/80 shadow-xl overflow-hidden">

                <div class="p-5 sm:p-6 space-y-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-2xl bg-[#EAF5EE] text-[#155E4B] border border-[#D2E6DC] flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.41a8.17 8.17 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.19 8.19 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.66c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.13-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.02-1.25-.75-.67-1.26-1.5-1.4-1.75-.15-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.35-.77-1.85-.2-.49-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.43 1.03 2.6.13.17 1.77 2.7 4.29 3.79.6.26 1.07.41 1.44.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.08.15-1.18-.06-.1-.23-.17-.48-.29z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-[11px] font-bold text-[#155E4B]">Grup WhatsApp Resmi</p>
                                <h2 class="text-base font-extrabold text-slate-900 leading-snug">Majelis Ta'lim Miftahul Khayr</h2>
                            </div>
                        </div>

                        <button type="button" @click="closeWaPopup()"
                                class="w-8 h-8 rounded-full text-slate-400 hover:text-slate-600 hover:bg-slate-100 flex items-center justify-center shrink-0 transition"
                                aria-label="Tutup Pop-up">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <div class="bg-[#F8FAF8] border border-slate-100 rounded-2xl p-3.5 space-y-2 text-xs text-slate-600">
                        <p class="font-semibold text-slate-700">Bergabung untuk mendapatkan pembaruan rutin:</p>
                        <ul class="space-y-1.5 text-[11px] text-slate-600">
                            <li class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#155E4B] shrink-0"></span>
                                <span>Info jadwal kajian &amp; lokasi majelis</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#155E4B] shrink-0"></span>
                                <span>Dokumentasi &amp; galeri kajian terbaru</span>
                            </li>
                        </ul>
                    </div>

                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" x-model="dontShowToday" class="rounded border-slate-300 text-[#155E4B] focus:ring-[#155E4B]">
                        <span class="text-xs text-slate-500 font-medium">Jangan tampilkan lagi hari ini</span>
                    </label>

                    <div class="flex items-center gap-2 pt-1">
                        <button type="button" @click="closeWaPopup()"
                                class="px-4 py-2.5 rounded-full border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 font-bold text-xs transition active:scale-95">
                            Nanti Saja
                        </button>
                        <a href="https://chat.whatsapp.com/LXFhrf0EE1G1bIg5ZLNdxs"
                           target="_blank"
                           rel="noopener noreferrer"
                           @click="closeWaPopup()"
                           class="flex-1 inline-flex items-center justify-center gap-1.5 bg-[#155E4B] hover:bg-[#0E4436] text-white font-extrabold text-xs px-4 py-2.5 rounded-full transition active:scale-95">
                            <span>Gabung Grup WhatsApp</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M5 12h14m-6-6 6 6-6 6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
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
                Ikuti jadwal kajian rutin &amp; tematik serta lihat dokumentasi kegiatan majelis ilmu kami.
            </p>
            <div class="pt-0.5">
                <a href="https://chat.whatsapp.com/LXFhrf0EE1G1bIg5ZLNdxs"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 bg-white hover:bg-sky-50 text-[#2B5B84] font-extrabold text-xs px-4 py-2 rounded-full transition active:scale-95">
                    <span>Gabung Grup WA Majelis Ta'lim Miftahul Khayr →</span>
                </a>
            </div>
        </div>

        <!-- 2 Tabs: Jadwal & Galeri -->
        <div class="grid grid-cols-2 gap-1.5 sm:gap-2 bg-white p-1.5 rounded-2xl border border-[#E2EEF6]">
            <button type="button" @click="tab = 'jadwal'"
                    :class="tab === 'jadwal' ? 'bg-[#2B5B84] text-white shadow-xs font-extrabold' : 'text-slate-600 hover:bg-[#F0F6FA] hover:text-[#2B5B84] font-bold'"
                    class="py-2.5 px-3 rounded-xl text-xs transition flex items-center justify-center gap-1.5">
                <span>Jadwal Kajian</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px]"
                      :class="tab === 'jadwal' ? 'bg-white/20 text-white' : 'bg-[#F0F6FA] text-[#2B5B84]'">{{ $jadwalKajians->count() }}</span>
            </button>

            <button type="button" @click="tab = 'galeri'"
                    :class="tab === 'galeri' ? 'bg-[#2B5B84] text-white shadow-xs font-extrabold' : 'text-slate-600 hover:bg-[#F0F6FA] hover:text-[#2B5B84] font-bold'"
                    class="py-2.5 px-3 rounded-xl text-xs transition flex items-center justify-center gap-1.5">
                <span>Galeri Kajian</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px]"
                      :class="tab === 'galeri' ? 'bg-white/20 text-white' : 'bg-[#F0F6FA] text-[#2B5B84]'">{{ $galeriKajians->count() }}</span>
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

        <!-- TAB 2: GALERI KAJIAN (INSTAGRAM-STYLE SQUARE GRID) -->
        <section x-show="tab === 'galeri'" x-cloak class="space-y-3">
            @if($galeriKajians->count() > 0)
                <p class="text-[11px] font-medium text-slate-400 text-center">
                    Tekan lama atau ketuk foto untuk melihat detail &amp; caption
                </p>

                <div class="grid grid-cols-3 gap-1 sm:gap-2">
                    @foreach($galeriKajians as $post)
                        @php
                            $cover = $post->photos->first();
                            $payload = [
                                'id' => $post->id,
                                'caption' => $post->caption,
                                'waktu' => $post->foto_at
                                    ? $post->foto_at->translatedFormat('l, d M Y • H:i') . ' WIB'
                                    : $post->created_at->translatedFormat('l, d M Y'),
                                'photos' => $post->photos->map(fn ($p) => [
                                    'url' => $p->url,
                                ])->values()->all(),
                            ];
                        @endphp
                        <button type="button"
                                @pointerdown="startLongPress(@js($payload))"
                                @pointerup="cancelLongPress()"
                                @pointerleave="cancelLongPress()"
                                @pointercancel="cancelLongPress()"
                                @click="openPost(@js($payload))"
                                @contextmenu.prevent
                                class="relative aspect-square w-full overflow-hidden rounded-lg sm:rounded-2xl bg-slate-200 select-none group focus:outline-none focus:ring-2 focus:ring-[#2B5B84]">
                            <img src="{{ $cover->url }}"
                                 alt="{{ \Illuminate\Support\Str::limit($post->caption ?: 'Dokumentasi Kajian Al Futuh', 60) }}"
                                 loading="lazy"
                                 draggable="false"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300 pointer-events-none">

                            @if($post->photos->count() > 1)
                                <span class="absolute top-1.5 right-1.5 sm:top-2.5 sm:right-2.5 text-white drop-shadow-[0_1px_3px_rgba(0,0,0,0.65)]">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="currentColor" viewBox="0 0 24 24" aria-label="Multi foto">
                                        <path d="M19 3H9a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2Zm0 12H9V5h10v10ZM5 7H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-1h-2v1H4V9h1V7Z"/>
                                    </svg>
                                </span>
                            @endif
                        </button>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-3xl border border-[#E2EEF6] p-10 text-center space-y-2">
                    <p class="text-sm font-extrabold text-slate-700">Belum Ada Foto Galeri</p>
                    <p class="text-xs text-slate-400">Dokumentasi kajian akan tampil di sini setelah diunggah oleh admin.</p>
                </div>
            @endif
        </section>

    </main>

    <!-- INSTAGRAM-STYLE POP-UP PREVIEW MODAL -->
    <div x-show="galleryModal"
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6"
         style="display: none;">

        <!-- Backdrop -->
        <div x-show="galleryModal"
             x-transition:enter="ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="closePost()"
             class="fixed inset-0 bg-slate-950/75 backdrop-blur-xs"></div>

        <!-- Post Card -->
        <template x-if="activePost">
            <div x-show="galleryModal"
                 x-transition:enter="ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="relative z-10 w-full max-w-md bg-white rounded-3xl overflow-hidden shadow-2xl border border-slate-200/80 max-h-[90vh] flex flex-col">

                <!-- Header -->
                <div class="flex items-center justify-between gap-3 px-4 py-3 border-b border-slate-100 shrink-0">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <img src="{{ asset('images/icon-192.png') }}" alt="Al Futuh" class="w-8 h-8 rounded-full object-contain bg-[#F8FAF8] border border-slate-200 p-0.5 shrink-0">
                        <div class="min-w-0">
                            <p class="text-xs font-extrabold text-slate-900 truncate leading-tight">Galeri Kajian Al Futuh</p>
                            <p class="text-[10px] font-medium text-slate-500 truncate" x-text="activePost.waktu"></p>
                        </div>
                    </div>
                    <button type="button" @click="closePost()"
                            class="w-8 h-8 rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center shrink-0 transition"
                            aria-label="Tutup">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                </div>

                <!-- Image Carousel -->
                <div class="relative aspect-square w-full bg-slate-900 shrink-0 overflow-hidden"
                     @touchstart="handleSwipeStart($event)"
                     @touchend="handleSwipeEnd($event)">
                    <img :src="activePost.photos[activePhotoIndex]?.url"
                         alt="Dokumentasi Kajian"
                         class="w-full h-full object-cover select-none">

                    <!-- Counter Badge -->
                    <template x-if="activePost.photos.length > 1">
                        <span class="absolute top-3 right-3 bg-slate-950/70 text-white text-[10px] font-bold px-2.5 py-1 rounded-full"
                              x-text="(activePhotoIndex + 1) + ' / ' + activePost.photos.length"></span>
                    </template>

                    <!-- Prev / Next Buttons -->
                    <template x-if="activePost.photos.length > 1">
                        <div>
                            <button type="button" @click.stop="prevPhoto()"
                                    class="absolute left-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-white/85 hover:bg-white text-slate-800 flex items-center justify-center shadow-md transition active:scale-90"
                                    aria-label="Foto sebelumnya">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                            <button type="button" @click.stop="nextPhoto()"
                                    class="absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-white/85 hover:bg-white text-slate-800 flex items-center justify-center shadow-md transition active:scale-90"
                                    aria-label="Foto berikutnya">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                        </div>
                    </template>

                    <!-- Dot Indicators -->
                    <template x-if="activePost.photos.length > 1">
                        <div class="absolute bottom-3 left-0 right-0 flex items-center justify-center gap-1.5">
                            <template x-for="(p, idx) in activePost.photos" :key="idx">
                                <button type="button" @click.stop="activePhotoIndex = idx"
                                        :class="activePhotoIndex === idx ? 'bg-white w-4' : 'bg-white/50 w-1.5'"
                                        class="h-1.5 rounded-full transition-all duration-200"></button>
                            </template>
                        </div>
                    </template>
                </div>

                <!-- Caption -->
                <div class="p-4 overflow-y-auto space-y-1.5">
                    <template x-if="activePost.caption">
                        <p class="text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line" x-text="activePost.caption"></p>
                    </template>
                    <template x-if="!activePost.caption">
                        <p class="text-xs text-slate-400 italic">Tidak ada caption.</p>
                    </template>
                    <p class="text-[10px] font-semibold text-slate-400 pt-1" x-text="activePost.waktu"></p>
                </div>
            </div>
        </template>
    </div>

    <x-islami-bottom-nav />
</body>
</html>
