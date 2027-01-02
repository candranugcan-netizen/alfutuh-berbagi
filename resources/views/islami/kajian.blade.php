<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
<body class="font-sans antialiased bg-[#F7FAFC] text-slate-800 pb-24 md:pb-12 min-h-screen"
      x-data="kajianGalleryPage({
          initialItems: @js($galleryItems),
          hasMore: @js($hasMoreGalleries),
          feedUrl: @js(route('islami.kajian.gallery')),
          viewUrlTemplate: @js(url('/islami/kajian/galeri/__ID__/view')),
          likeUrlTemplate: @js(url('/islami/kajian/galeri/__ID__/like')),
          csrfToken: @js(csrf_token())
      })"
      x-init="init()"
      @keydown.escape.window="closeModal()"
      @keydown.arrow-left.window="if (activeIndex !== null) prevPhoto()"
      @keydown.arrow-right.window="if (activeIndex !== null) nextPhoto()">

    <!-- Top Header -->
    <header class="bg-white sticky top-0 z-40 border-b border-[#E2EEF6]">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <a href="{{ route('landing') }}"
                   class="w-9 h-9 rounded-full bg-[#F0F6FA] hover:bg-[#E2EEF6] border border-[#D6E6F2] flex items-center justify-center text-[#2B5B84] shrink-0 transition active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2B5B84]"
                   aria-label="Kembali ke Beranda">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <h1 class="font-extrabold text-base sm:text-lg text-[#2B5B84] leading-none truncate">Kajian Islam</h1>
            </div>

            <a href="{{ route('islami.kajian.jadwal') }}"
               class="inline-flex items-center gap-1.5 text-xs font-bold text-[#2B5B84] hover:bg-[#E2EEF6] bg-[#F0F6FA] border border-[#D6E6F2] px-3.5 py-1.5 rounded-full transition shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2B5B84]">
                <span>Jadwal Kajian</span>
            </a>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 pt-5 space-y-6">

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
                 class="fixed inset-0 bg-slate-900/50"></div>

            <!-- Modal Card -->
            <div x-show="showWaPopup"
                 role="dialog"
                 aria-modal="true"
                 aria-labelledby="wa-modal-title"
                 x-transition:enter="ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-3 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-3 sm:scale-95"
                 class="relative z-10 bg-white rounded-2xl max-w-md w-full border border-[#D6E6F2] shadow-xl overflow-hidden">

                <!-- Header -->
                <div class="px-5 pt-5 pb-4 border-b border-[#E2EEF6] bg-[#F7FAFC] flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-[#155E4B] text-white flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.41a8.17 8.17 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.19 8.19 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.66c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.13-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.02-1.25-.75-.67-1.26-1.5-1.4-1.75-.15-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.35-.77-1.85-.2-.49-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.43 1.03 2.6.13.17 1.77 2.7 4.29 3.79.6.26 1.07.41 1.44.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.08.15-1.18-.06-.1-.23-.17-.48-.29z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#2B5B84]">Grup WhatsApp Kajian</p>
                            <h2 id="wa-modal-title" class="text-base font-extrabold text-slate-900 leading-snug truncate">Majelis Ta'lim Miftahul Khayr</h2>
                        </div>
                    </div>

                    <button type="button" @click="closeWaPopup()"
                            class="w-8 h-8 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-200/70 flex items-center justify-center shrink-0 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2B5B84]"
                            aria-label="Tutup Pop-up">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Body -->
                <div class="p-5 space-y-4">
                    <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                        Ikuti pembaruan kajian Yayasan Al Futuh langsung melalui WhatsApp bersama jamaah Majelis Ta'lim Miftahul Khayr:
                    </p>

                    <ul class="space-y-2 text-xs text-slate-700">
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-[#155E4B] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Pengingat jadwal kajian rutin dan tematik</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-[#155E4B] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Dokumentasi kegiatan dan info majelis ilmu</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-[#155E4B] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Tautan siaran langsung kajian saat berlangsung</span>
                        </li>
                    </ul>

                    <label class="flex items-center gap-2.5 pt-1 cursor-pointer select-none">
                        <input type="checkbox" x-model="dontShowToday"
                               class="w-4 h-4 rounded border-slate-300 text-[#2B5B84] focus:ring-[#2B5B84]">
                        <span class="text-xs text-slate-600 font-medium">Jangan tampilkan lagi hari ini</span>
                    </label>

                    <div class="flex flex-col sm:flex-row gap-2.5 pt-2 border-t border-slate-100">
                        <a href="https://chat.whatsapp.com/LXFhrf0EE1G1bIg5ZLNdxs"
                           target="_blank"
                           rel="noopener noreferrer"
                           @click="closeWaPopup()"
                           class="flex-1 inline-flex items-center justify-center gap-2 bg-[#155E4B] hover:bg-[#0E4436] text-white font-bold text-xs sm:text-sm px-4 py-2.5 rounded-xl transition active:scale-[0.99] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#155E4B] focus-visible:ring-offset-2">
                            <span>Gabung Grup WhatsApp</span>
                        </a>
                        <button type="button" @click="closeWaPopup()"
                                class="sm:w-auto inline-flex items-center justify-center bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 font-semibold text-xs sm:text-sm px-4 py-2.5 rounded-xl transition active:scale-[0.99] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2B5B84] focus-visible:ring-offset-2">
                            Nanti Saja
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. INFO GABUNG GRUP KAJIAN (DI TEMPAT YANG LEBIH TEPAT) -->
        <section class="bg-[#F0F6FA] border border-[#D6E6F2] rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3.5">
            <div class="flex items-start sm:items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-[#155E4B] text-white flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.41a8.17 8.17 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.19 8.19 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.66c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.13-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.02-1.25-.75-.67-1.26-1.5-1.4-1.75-.15-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.35-.77-1.85-.2-.49-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.43 1.03 2.6.13.17 1.77 2.7 4.29 3.79.6.26 1.07.41 1.44.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.08.15-1.18-.06-.1-.23-.17-.48-.29z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <h2 class="text-xs sm:text-sm font-extrabold text-slate-900">Grup WhatsApp Majelis Ta'lim Miftahul Khayr</h2>
                    <p class="text-xs text-slate-600 mt-0.5">Dapatkan pengingat jadwal kajian dan informasi majelis ilmu langsung di WhatsApp.</p>
                </div>
            </div>

            <a href="https://chat.whatsapp.com/LXFhrf0EE1G1bIg5ZLNdxs"
               target="_blank"
               rel="noopener noreferrer"
               class="inline-flex items-center justify-center gap-1.5 bg-[#155E4B] hover:bg-[#0E4436] text-white font-bold text-xs px-4 py-2.5 rounded-xl transition active:scale-95 shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#155E4B] focus-visible:ring-offset-2">
                <span>Gabung Grup WA</span>
            </a>
        </section>

        <!-- 1. SLIDE INFO 5 KAJIAN TERBARU -->
        <section x-data="{
                scrollLeft() { $refs.kajianSlider.scrollBy({ left: -300, behavior: 'smooth' }) },
                scrollRight() { $refs.kajianSlider.scrollBy({ left: 300, behavior: 'smooth' }) }
            }" class="space-y-3">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2 min-w-0">
                    <h2 class="text-sm sm:text-base font-extrabold text-slate-900 tracking-tight truncate">Info Kajian Terbaru</h2>
                    <span class="text-[10px] font-extrabold bg-[#F0F6FA] text-[#2B5B84] border border-[#D6E6F2] px-2 py-0.5 rounded-full shrink-0">
                        {{ $latestKajians->count() }}
                    </span>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    @if($latestKajians->count() > 1)
                        <div class="hidden sm:flex items-center gap-1">
                            <button type="button" @click="scrollLeft()"
                                    class="w-8 h-8 rounded-full bg-white border border-[#D6E6F2] text-[#2B5B84] hover:bg-[#F0F6FA] flex items-center justify-center transition active:scale-90"
                                    aria-label="Geser ke kiri">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                            <button type="button" @click="scrollRight()"
                                    class="w-8 h-8 rounded-full bg-white border border-[#D6E6F2] text-[#2B5B84] hover:bg-[#F0F6FA] flex items-center justify-center transition active:scale-90"
                                    aria-label="Geser ke kanan">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                        </div>
                    @endif

                    <a href="{{ route('islami.kajian.jadwal') }}"
                       class="inline-flex items-center gap-1 text-xs font-extrabold text-white bg-[#2B5B84] hover:bg-[#1E4363] px-3.5 py-1.5 rounded-full transition active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2B5B84]">
                        <span>Lihat Semua Jadwal</span>
                    </a>
                </div>
            </div>

            @if($latestKajians->isNotEmpty())
                <div x-ref="kajianSlider"
                     class="flex gap-3 overflow-x-auto pb-2 pt-0.5 scroll-smooth snap-x snap-mandatory scrollbar-none -mx-4 px-4 sm:mx-0 sm:px-0">
                    @foreach($latestKajians as $item)
                        <article class="w-[272px] sm:w-[300px] shrink-0 snap-start bg-white rounded-2xl border border-[#E2EEF6] p-4 flex flex-col justify-between gap-3">
                            <div class="space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[10px] font-bold text-[#2B5B84] bg-[#F0F6FA] border border-[#D6E6F2] px-2.5 py-0.5 rounded-full">
                                        {{ $item->tanggal ? $item->tanggal->translatedFormat('d M Y') : 'Jadwal Rutin' }}
                                    </span>
                                    @if($item->waktu)
                                        <span class="text-[11px] font-semibold text-slate-500 truncate">{{ $item->waktu }}</span>
                                    @endif
                                </div>

                                <h3 class="font-extrabold text-sm text-slate-900 leading-snug line-clamp-2">
                                    {{ $item->judul }}
                                </h3>

                                @if($item->pemateri)
                                    <p class="text-xs font-bold text-[#155E4B] truncate">
                                        {{ $item->pemateri }}
                                    </p>
                                @endif
                            </div>

                            <div class="pt-2 border-t border-slate-100 flex items-center justify-between gap-2 text-[11px]">
                                <span class="text-slate-600 truncate">
                                    {{ $item->lokasi ?: 'Majelis Al Futuh' }}
                                </span>
                                @if($item->link_media)
                                    <a href="{{ $item->link_media }}" target="_blank" rel="noopener noreferrer"
                                       class="font-bold text-[#2B5B84] hover:underline shrink-0">
                                        Tautan
                                    </a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-2xl border border-[#E2EEF6] p-6 text-center">
                    <p class="text-xs font-bold text-slate-600">Belum ada jadwal kajian terbaru saat ini.</p>
                </div>
            @endif
        </section>

        

        <!-- 3. GALERI KAJIAN (MODEL GRID 1x1 CLONE INSTAGRAM) -->
        <section class="space-y-3">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-sm sm:text-base font-extrabold text-slate-900 tracking-tight">Galeri Kajian</h2>
                <span class="text-xs font-bold text-slate-500">{{ $totalGalleryCount }} Postingan</span>
            </div>

            <template x-if="items.length === 0">
                <div class="bg-white rounded-2xl border border-[#E2EEF6] p-10 text-center space-y-1.5">
                    <p class="text-sm font-extrabold text-slate-700">Belum Ada Foto Galeri Kajian</p>
                    <p class="text-xs text-slate-500">Dokumentasi kegiatan kajian akan tampil di sini setelah diunggah admin.</p>
                </div>
            </template>

            <!-- Grid 1:1 per Tahun (3 Kolom ala Instagram, dengan Tanda Batas Tahun) -->
            <div x-show="items.length > 0" class="space-y-5">
                <template x-for="group in groupedItems" :key="'year-' + group.tahun">
                    <div class="space-y-2.5">
                        <!-- Pembatas Tahun -->
                        <div class="flex items-center gap-3">
                            <span class="inline-flex items-center gap-1.5 text-xs font-extrabold text-[#2B5B84] bg-[#F0F6FA] border border-[#D6E6F2] px-3 py-1 rounded-full shrink-0 tabular-nums">
                                <span x-text="group.tahun"></span>
                            </span>
                            <div class="h-px flex-1 bg-[#E2EEF6]"></div>
                            <span class="text-[11px] font-semibold text-slate-400 shrink-0 tabular-nums"
                                  x-text="group.photos.length + ' foto'"></span>
                        </div>

                        <div class="grid grid-cols-3 gap-1 sm:gap-2">
                            <template x-for="photo in group.photos" :key="photo.id">
                                <button type="button"
                                        @click="openModal(photo._index)"
                                        class="group relative aspect-square w-full overflow-hidden rounded-lg sm:rounded-xl bg-slate-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2B5B84]"
                                        :aria-label="'Lihat foto galeri ' + (photo.tanggal || '')">
                                    <img :src="photo.cover_url"
                                         :alt="photo.caption || 'Dokumentasi Kajian Al Futuh'"
                                         loading="lazy"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">

                                    <!-- Indikator Multi-Foto (Ala Instagram Carousel) -->
                                    <div x-show="photo.photo_count > 1"
                                         class="absolute top-1.5 right-1.5 sm:top-2 sm:right-2 bg-slate-950/65 text-white rounded-md px-1.5 py-1 flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <rect x="7" y="7" width="13" height="13" rx="2" stroke-width="2" fill="currentColor" fill-opacity="0.2"/>
                                            <path d="M4 16V6a2 2 0 0 1 2-2h10" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                        <span class="text-[10px] font-extrabold leading-none" x-text="photo.photo_count"></span>
                                    </div>

                                    <!-- Overlay Info Hover (Desktop) -->
                                    <div class="hidden sm:flex absolute inset-0 bg-slate-950/0 group-hover:bg-slate-950/45 transition-colors flex-col justify-end p-2.5">
                                        <div class="flex items-center justify-between gap-2 text-[11px] font-bold text-white opacity-0 group-hover:opacity-100 transition-opacity">
                                            <span class="truncate" x-text="photo.tanggal"></span>
                                            <div class="flex items-center gap-2 shrink-0 tabular-nums">
                                                <span class="inline-flex items-center gap-0.5">
                                                    <svg class="w-3.5 h-3.5" :class="photo.liked ? 'text-rose-400 fill-current' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                                    </svg>
                                                    <span x-text="photo.likes_count || 0"></span>
                                                </span>
                                                <span class="inline-flex items-center gap-0.5">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                        <circle cx="12" cy="12" r="3" stroke-width="2"/>
                                                    </svg>
                                                    <span x-text="photo.views_count || 0"></span>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </button>
                            </template>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Sentinel untuk Muat Bertahap saat Scroll ke Bawah -->
            <div x-ref="scrollSentinel" class="py-4 flex flex-col items-center justify-center gap-2">
                <template x-if="loading">
                    <div class="inline-flex items-center gap-2 text-xs font-bold text-[#2B5B84]">
                        <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        <span>Memuat foto lainnya...</span>
                    </div>
                </template>

                <template x-if="!loading && hasMore">
                    <button type="button" @click="loadMore()"
                            class="text-xs font-bold text-[#2B5B84] bg-[#F0F6FA] hover:bg-[#E2EEF6] border border-[#D6E6F2] px-4 py-2 rounded-xl transition">
                        Muat Foto Lainnya
                    </button>
                </template>
            </div>
        </section>

    </main>

    <!-- POP-UP LIGHTBOX FOTO GALERI -->
    <div x-show="activeIndex !== null"
         x-cloak
         role="dialog"
         aria-modal="true"
         aria-label="Detail Foto Galeri Kajian"
         class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6"
         style="display: none;">

        <!-- Backdrop -->
        <div x-show="activeIndex !== null"
             x-transition:enter="ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="closeModal()"
             class="fixed inset-0 bg-slate-950/80"></div>

        <!-- Modal Container (Otomatis 3:4 Vertikal / 4:3 Horizontal / 1:1 Kotak) -->
        <div x-show="activeIndex !== null"
             x-transition:enter="ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             :class="modalMaxWidthClass"
             class="relative z-10 bg-white rounded-2xl w-full max-h-[92vh] flex flex-col overflow-hidden border border-slate-200 shadow-2xl transition-[max-width] duration-200">

            <!-- Top Bar Modal -->
            <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between gap-3 shrink-0 bg-white">
                <div class="min-w-0">
                    <p class="text-xs font-extrabold text-slate-900 truncate" x-text="activePhoto?.lokasi || 'Dokumentasi Kajian Al Futuh'"></p>
                    <p class="text-[11px] font-semibold text-slate-500" x-text="activePhoto?.tanggal || ''"></p>
                </div>
                <button type="button" @click="closeModal()"
                        class="w-8 h-8 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-100 flex items-center justify-center transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2B5B84]"
                        aria-label="Tutup Foto">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Image Viewport (3:4 untuk vertikal, 4:3 untuk horizontal, 1:1 untuk kotak) -->
            <div :class="imageAspectClass"
                 class="relative w-full max-h-[65vh] bg-slate-950 overflow-hidden shrink-0">
                <img :src="activeSlideUrl"
                     :alt="activePhoto?.caption || 'Foto Galeri Kajian'"
                     @load="detectOrientation($event.target)"
                     @dblclick="toggleLike()"
                     class="w-full h-full object-cover object-center select-none cursor-pointer">

                <!-- Counter 1 / N untuk Postingan Multi-Foto -->
                <div x-show="activeSlides.length > 1"
                     class="absolute top-3 right-3 z-10 bg-slate-950/70 backdrop-blur-sm text-white text-[11px] font-bold px-2.5 py-1 rounded-full tabular-nums leading-none">
                    <span x-text="(slideIndex + 1) + ' / ' + activeSlides.length"></span>
                </div>

                <!-- Tombol Slide Sebelumnya -->
                <button type="button"
                        x-show="activeSlides.length > 1 && slideIndex > 0"
                        @click="prevPhoto()"
                        class="absolute left-3 top-1/2 -translate-y-1/2 z-10 w-8 h-8 rounded-full bg-white/90 hover:bg-white text-slate-900 shadow-md flex items-center justify-center transition active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2B5B84]"
                        aria-label="Foto sebelumnya">
                    <svg class="w-4 h-4 -translate-x-px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>

                <!-- Tombol Slide Berikutnya -->
                <button type="button"
                        x-show="activeSlides.length > 1 && slideIndex < activeSlides.length - 1"
                        @click="nextPhoto()"
                        class="absolute right-3 top-1/2 -translate-y-1/2 z-10 w-8 h-8 rounded-full bg-white/90 hover:bg-white text-slate-900 shadow-md flex items-center justify-center transition active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2B5B84]"
                        aria-label="Foto berikutnya">
                    <svg class="w-4 h-4 translate-x-px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>

                <!-- Dots Indikator Carousel -->
                <div x-show="activeSlides.length > 1"
                     class="absolute bottom-3 left-1/2 -translate-x-1/2 z-10 flex items-center gap-1.5 bg-slate-950/45 backdrop-blur-sm px-2.5 py-1.5 rounded-full">
                    <template x-for="(slideUrl, sIdx) in activeSlides" :key="'modal-dot-' + sIdx">
                        <button type="button"
                                @click="slideIndex = sIdx"
                                :class="slideIndex === sIdx ? 'w-3.5 bg-white' : 'w-1.5 bg-white/55 hover:bg-white/85'"
                                class="h-1.5 rounded-full transition-all"
                                :aria-label="'Slide ' + (sIdx + 1)"></button>
                    </template>
                </div>
            </div>

            <!-- Bar Aksi: Love/Like & Jumlah Tayangan -->
            <div class="px-4 py-2.5 border-b border-slate-100 bg-white flex items-center justify-between gap-3 shrink-0">
                <button type="button"
                        @click="toggleLike()"
                        :disabled="liking"
                        class="inline-flex items-center gap-1.5 text-xs font-bold transition active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500 rounded-lg px-1.5 py-1 -ml-1.5"
                        :class="activePhoto?.liked ? 'text-rose-600' : 'text-slate-700 hover:text-rose-600'"
                        :aria-label="activePhoto?.liked ? 'Batal suka' : 'Sukai foto'">
                    <svg class="w-5 h-5" :class="activePhoto?.liked ? 'fill-rose-600 text-rose-600' : 'fill-none'" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                    <span class="tabular-nums" x-text="(activePhoto?.likes_count ?? 0) + ' suka'"></span>
                </button>

                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 tabular-nums">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        <circle cx="12" cy="12" r="3" stroke-width="1.9"/>
                    </svg>
                    <span x-text="(activePhoto?.views_count ?? 0) + ' tayangan'"></span>
                </span>
            </div>

            <!-- Caption -->
            <div class="p-4 pt-3 space-y-1.5 flex-1 min-h-0 overflow-y-auto bg-white">
                <p x-show="activePhoto?.caption" class="text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line" x-text="activePhoto?.caption"></p>
                <p x-show="!activePhoto?.caption" class="text-xs text-slate-400 italic">Tidak ada keterangan tambahan.</p>
            </div>
        </div>
    </div>

    <x-public-footer />

    <x-islami-bottom-nav />

    <script>
        function kajianGalleryPage(config) {
            return {
                items: config.initialItems || [],
                hasMore: Boolean(config.hasMore),
                nextPage: 2,
                loading: false,
                liking: false,
                activeIndex: null,
                slideIndex: 0,
                orientationMap: {},
                currentOrientation: 'portrait',
                observer: null,

                get groupedItems() {
                    const groups = [];
                    const map = new Map();
                    this.items.forEach((item, idx) => {
                        const tahun = item.tahun || 'Lainnya';
                        if (!map.has(tahun)) {
                            const group = { tahun, photos: [] };
                            map.set(tahun, group);
                            groups.push(group);
                        }
                        map.get(tahun).photos.push({ ...item, _index: idx });
                    });
                    return groups;
                },

                get activePhoto() {
                    if (this.activeIndex === null) return null;
                    return this.items[this.activeIndex] || null;
                },

                get activeSlides() {
                    if (!this.activePhoto) return [];
                    if (Array.isArray(this.activePhoto.fotos) && this.activePhoto.fotos.length > 0) {
                        return this.activePhoto.fotos;
                    }
                    return this.activePhoto.cover_url ? [this.activePhoto.cover_url] : [];
                },

                get activeSlideUrl() {
                    return this.activeSlides[this.slideIndex] || this.activePhoto?.cover_url || '';
                },

                get imageAspectClass() {
                    const o = this.orientationMap[this.activeSlideUrl] || this.currentOrientation;
                    if (o === 'landscape') return 'aspect-[4/3]';
                    if (o === 'square') return 'aspect-square';
                    return 'aspect-[3/4]';
                },

                get modalMaxWidthClass() {
                    const o = this.orientationMap[this.activeSlideUrl] || this.currentOrientation;
                    if (o === 'landscape') return 'max-w-[640px]';
                    if (o === 'square') return 'max-w-[460px]';
                    return 'max-w-[420px]';
                },

                detectOrientation(imgEl) {
                    if (!imgEl || !imgEl.naturalWidth || !imgEl.naturalHeight) return;
                    let o = 'square';
                    if (imgEl.naturalHeight > imgEl.naturalWidth) {
                        o = 'portrait';
                    } else if (imgEl.naturalWidth > imgEl.naturalHeight) {
                        o = 'landscape';
                    }
                    this.currentOrientation = o;
                    if (this.activeSlideUrl) {
                        this.orientationMap[this.activeSlideUrl] = o;
                    }
                },

                init() {
                    if (this.hasMore && 'IntersectionObserver' in window && this.$refs.scrollSentinel) {
                        this.observer = new IntersectionObserver((entries) => {
                            entries.forEach((entry) => {
                                if (entry.isIntersecting && this.hasMore && !this.loading) {
                                    this.loadMore();
                                }
                            });
                        }, { rootMargin: '160px' });
                        this.observer.observe(this.$refs.scrollSentinel);
                    }
                },

                async loadMore() {
                    if (!this.hasMore || this.loading) return;
                    this.loading = true;
                    try {
                        const res = await fetch(config.feedUrl + '?page=' + this.nextPage, {
                            headers: { 'Accept': 'application/json' }
                        });
                        if (!res.ok) throw new Error('HTTP ' + res.status);
                        const data = await res.json();
                        if (Array.isArray(data.items) && data.items.length > 0) {
                            this.items.push(...data.items);
                        }
                        this.hasMore = Boolean(data.has_more);
                        if (data.next_page) {
                            this.nextPage = data.next_page;
                        }
                    } catch (e) {
                        // Silently allow manual retry button
                    } finally {
                        this.loading = false;
                    }
                },

                openModal(index) {
                    this.activeIndex = index;
                    this.slideIndex = 0;
                    const photo = this.items[index];
                    if (photo) {
                        const url = (Array.isArray(photo.fotos) && photo.fotos[0]) ? photo.fotos[0] : photo.cover_url;
                        if (url && this.orientationMap[url]) {
                            this.currentOrientation = this.orientationMap[url];
                        }
                        this.recordView(photo);
                    }
                },

                async recordView(photo) {
                    if (!photo || !photo.id || !config.viewUrlTemplate) return;
                    try {
                        const url = config.viewUrlTemplate.replace('__ID__', photo.id);
                        const res = await fetch(url, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': config.csrfToken || document.querySelector('meta[name=csrf-token]')?.content || '',
                                'Accept': 'application/json'
                            }
                        });
                        if (!res.ok) return;
                        const data = await res.json();
                        if (typeof data.views_count === 'number') {
                            photo.views_count = data.views_count;
                        }
                    } catch (e) {}
                },

                async toggleLike() {
                    const photo = this.activePhoto;
                    if (!photo || !photo.id || this.liking || !config.likeUrlTemplate) return;
                    this.liking = true;
                    try {
                        const url = config.likeUrlTemplate.replace('__ID__', photo.id);
                        const res = await fetch(url, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': config.csrfToken || document.querySelector('meta[name=csrf-token]')?.content || '',
                                'Accept': 'application/json'
                            }
                        });
                        if (!res.ok) return;
                        const data = await res.json();
                        if (typeof data.liked === 'boolean') {
                            photo.liked = data.liked;
                        }
                        if (typeof data.likes_count === 'number') {
                            photo.likes_count = data.likes_count;
                        }
                    } catch (e) {
                    } finally {
                        this.liking = false;
                    }
                },

                closeModal() {
                    this.activeIndex = null;
                    this.slideIndex = 0;
                },

                prevPhoto() {
                    if (this.slideIndex > 0) {
                        this.slideIndex--;
                    }
                },

                nextPhoto() {
                    if (this.slideIndex < this.activeSlides.length - 1) {
                        this.slideIndex++;
                    }
                }
            };
        }
    </script>
</body>
</html>
