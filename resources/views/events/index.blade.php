<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Event &amp; Kegiatan - Al Futuh</title>

    <link rel="icon" type="image/png" href="{{ asset('images/icon-192.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/icon-192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/icon-192.png') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#155E4B">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&family=manrope:500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#F8FAF8] text-slate-800 pb-24 md:pb-12 min-h-screen">

    <!-- Top Header -->
    <header class="bg-white sticky top-0 z-40 border-b border-slate-100 shadow-xs">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <a href="{{ route('landing') }}"
                   class="w-9 h-9 rounded-full bg-[#EAF5EE] hover:bg-[#DCEEE5] border border-[#D2E6DC] flex items-center justify-center text-[#155E4B] shrink-0 transition active:scale-95"
                   aria-label="Kembali ke Beranda">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <div class="min-w-0">
                    <h1 class="font-extrabold text-base sm:text-lg text-[#155E4B] leading-none truncate">Al Futuh</h1>
                    <p class="text-[9px] font-bold text-slate-400 mt-0.5 uppercase tracking-[0.2em] truncate">Event &amp; Kegiatan</p>
                </div>
            </div>

            <a href="{{ route('landing') }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#155E4B] hover:bg-[#DCEEE5] bg-[#EAF5EE] border border-[#D2E6DC] px-3.5 py-1.5 rounded-full transition shrink-0">
                <span>Beranda</span>
            </a>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 pt-5 space-y-6">

        @if(session('info'))
            <div class="bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold px-4 py-3 rounded-2xl">
                {{ session('info') }}
            </div>
        @endif

        <!-- Header Page (Seperti Halaman Programs) -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-xl sm:text-2xl font-black text-slate-800 tracking-tight">Event &amp; Kegiatan</h2>
                <p class="text-xs text-slate-500 mt-0.5">Ikuti berbagai agenda dakwah, kajian akbar, dan kegiatan sosial Yayasan Al Futuh</p>
            </div>
            <form action="{{ route('events.index') }}" method="GET" class="w-full sm:w-72">
                <div class="relative">
                    <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Cari event atau kajian..."
                           class="w-full text-xs pl-9 pr-4 py-2.5 rounded-full border border-slate-200 bg-white focus:border-[#155E4B] focus:ring-[#155E4B]">
                    <span class="absolute left-3 top-2.5 text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="11" cy="11" r="6" stroke-width="1.8"/><path d="m16 16 4 4" stroke-width="1.8" stroke-linecap="round"/></svg>
                    </span>
                </div>
            </form>
        </div>

        <!-- SECTION 1: EVENT AKAN DATANG -->
        <section x-data="{
                scrollLeft() { $refs.upcomingScroll.scrollBy({ left: -300, behavior: 'smooth' }) },
                scrollRight() { $refs.upcomingScroll.scrollBy({ left: 300, behavior: 'smooth' }) }
            }" class="space-y-3">
            <div class="flex items-center justify-between px-1">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#155E4B]"></span>
                    <h3 class="text-sm sm:text-base font-extrabold text-slate-800 tracking-tight">Event Akan Datang</h3>
                    <span class="text-[10px] font-extrabold bg-[#EAF5EE] text-[#155E4B] border border-[#D2E6DC] px-2 py-0.5 rounded-full">
                        {{ $upcomingEvents->count() }}
                    </span>
                </div>

                @if($upcomingEvents->count() > 1)
                    <div class="hidden sm:flex items-center gap-1">
                        <button type="button" @click="scrollLeft()" class="w-8 h-8 rounded-full bg-white border border-slate-200 text-slate-600 hover:text-[#155E4B] hover:border-[#155E4B] flex items-center justify-center transition active:scale-90 shadow-2xs" aria-label="Geser ke kiri">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <button type="button" @click="scrollRight()" class="w-8 h-8 rounded-full bg-white border border-slate-200 text-slate-600 hover:text-[#155E4B] hover:border-[#155E4B] flex items-center justify-center transition active:scale-90 shadow-2xs" aria-label="Geser ke kanan">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                    </div>
                @endif
            </div>

            @if($upcomingEvents->count() > 0)
                <div x-ref="upcomingScroll"
                     class="{{ $upcomingEvents->count() > 1 ? 'flex gap-3 sm:gap-3.5 overflow-x-auto pb-2.5 pt-1 scroll-smooth snap-x snap-mandatory scrollbar-none -mx-4 px-4 sm:mx-0 sm:px-0' : 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5' }}">
                    @foreach($upcomingEvents as $item)
                        <article class="{{ $upcomingEvents->count() > 1 ? 'w-[240px] sm:w-[270px] shrink-0 snap-start' : '' }} bg-white rounded-2xl border border-slate-100 shadow-xs overflow-hidden hover:shadow-md transition flex flex-col justify-between group">
                            <div>
                                <div class="h-36 sm:h-40 w-full bg-slate-100 relative overflow-hidden">
                                    @if($item->poster)
                                        <img src="{{ $item->poster_url }}" alt="{{ $item->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                    @else
                                        <img src="{{ asset('images/mosque-hero.svg') }}" alt="{{ $item->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                    @endif

                                    <div class="absolute top-2.5 left-2.5">
                                        @if($item->is_registration_open && !$item->is_registration_expired)
                                            <span class="text-[9px] font-extrabold uppercase px-2.5 py-0.5 rounded-full shadow-xs bg-[#155E4B] text-white">
                                                Pendaftaran Dibuka
                                            </span>
                                        @elseif($item->is_registration_open && $item->is_registration_expired)
                                            <span class="text-[9px] font-extrabold uppercase px-2.5 py-0.5 rounded-full shadow-xs bg-rose-600 text-white">
                                                Pendaftaran Ditutup
                                            </span>
                                        @else
                                            <span class="text-[9px] font-extrabold uppercase px-2.5 py-0.5 rounded-full shadow-xs bg-white/95 text-slate-700">
                                                Info Event
                                            </span>
                                        @endif
                                    </div>

                                    @if($item->tanggal)
                                        <div class="absolute bottom-2 right-2">
                                            <span class="text-[10px] font-bold bg-white/95 text-slate-700 px-2.5 py-0.5 rounded-full shadow-xs">
                                                {{ $item->tanggal->translatedFormat('d M Y') }}
                                            </span>
                                        </div>
                                    @endif
                                </div>

                                <div class="p-3.5 space-y-1.5">
                                    <h4 class="font-extrabold text-xs sm:text-sm text-slate-800 line-clamp-2 leading-snug group-hover:text-[#155E4B] transition">
                                        {{ $item->judul }}
                                    </h4>
                                    <p class="text-[11px] text-slate-500 truncate">
                                        {{ $item->lokasi ?: ($item->pemateri ?: 'Yayasan Al Futuh') }}
                                    </p>
                                </div>
                            </div>

                            <div class="px-3.5 pb-3.5 pt-1 space-y-1.5">
                                @if($item->is_registration_open)
                                    @if($item->is_registration_expired)
                                        <a href="{{ route('events.show', $item->slug) }}"
                                           class="w-full inline-flex items-center justify-center gap-1 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-[11px] py-2 px-3 rounded-full transition">
                                            <span>Info Lengkap</span>
                                            <span>→</span>
                                        </a>
                                    @elseif($item->is_quota_full)
                                        <a href="{{ route('events.show', $item->slug) }}"
                                           class="w-full inline-flex items-center justify-center gap-1 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-[11px] py-2 px-3 rounded-full transition">
                                            <span>Kuota Penuh • Info</span>
                                            <span>→</span>
                                        </a>
                                    @else
                                        <a href="{{ route('events.register', $item->slug) }}"
                                           class="w-full inline-flex items-center justify-center gap-1 bg-[#155E4B] hover:bg-[#0E4436] text-white font-extrabold text-[11px] py-2 px-3 rounded-full transition active:scale-95">
                                            <span>Daftar Sekarang</span>
                                            <span>→</span>
                                        </a>
                                    @endif
                                @else
                                    <a href="{{ route('events.show', $item->slug) }}"
                                       class="w-full inline-flex items-center justify-center gap-1 bg-[#EAF5EE] hover:bg-[#DCEEE5] text-[#155E4B] border border-[#D2E6DC] font-extrabold text-[11px] py-2 px-3 rounded-full transition active:scale-95">
                                        <span>Info Lengkap</span>
                                        <span>→</span>
                                    </a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-3xl border border-slate-100 p-8 text-center space-y-1">
                    <p class="text-xs sm:text-sm font-extrabold text-slate-700">Belum Ada Event Akan Datang</p>
                    <p class="text-[11px] text-slate-400">Agenda event terbaru akan tampil di sini setelah ditambahkan admin.</p>
                </div>
            @endif
        </section>

        <!-- SECTION 2: EVENT SUDAH BERLANGSUNG -->
        <section x-data="{
                scrollLeft() { $refs.pastScroll.scrollBy({ left: -300, behavior: 'smooth' }) },
                scrollRight() { $refs.pastScroll.scrollBy({ left: 300, behavior: 'smooth' }) }
            }" class="space-y-3">
            <div class="flex items-center justify-between px-1">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-slate-400"></span>
                    <h3 class="text-sm sm:text-base font-extrabold text-slate-800 tracking-tight">Event Sudah Berlangsung</h3>
                    <span class="text-[10px] font-extrabold bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full">
                        {{ $pastEvents->count() }}
                    </span>
                </div>

                @if($pastEvents->count() > 1)
                    <div class="hidden sm:flex items-center gap-1">
                        <button type="button" @click="scrollLeft()" class="w-8 h-8 rounded-full bg-white border border-slate-200 text-slate-600 hover:text-[#155E4B] hover:border-[#155E4B] flex items-center justify-center transition active:scale-90 shadow-2xs" aria-label="Geser ke kiri">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <button type="button" @click="scrollRight()" class="w-8 h-8 rounded-full bg-white border border-slate-200 text-slate-600 hover:text-[#155E4B] hover:border-[#155E4B] flex items-center justify-center transition active:scale-90 shadow-2xs" aria-label="Geser ke kanan">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                    </div>
                @endif
            </div>

            @if($pastEvents->count() > 0)
                <div x-ref="pastScroll"
                     class="{{ $pastEvents->count() > 1 ? 'flex gap-3 sm:gap-3.5 overflow-x-auto pb-2.5 pt-1 scroll-smooth snap-x snap-mandatory scrollbar-none -mx-4 px-4 sm:mx-0 sm:px-0' : 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5' }}">
                    @foreach($pastEvents as $item)
                        <article class="{{ $pastEvents->count() > 1 ? 'w-[240px] sm:w-[270px] shrink-0 snap-start' : '' }} bg-white rounded-2xl border border-slate-100 shadow-xs overflow-hidden flex flex-col justify-between opacity-90">
                            <div>
                                <div class="h-36 sm:h-40 w-full bg-slate-100 relative overflow-hidden">
                                    @if($item->poster)
                                        <img src="{{ $item->poster_url }}" alt="{{ $item->judul }}" class="w-full h-full object-cover grayscale-[25%]">
                                    @else
                                        <img src="{{ asset('images/mosque-hero.svg') }}" alt="{{ $item->judul }}" class="w-full h-full object-cover grayscale-[25%]">
                                    @endif

                                    <div class="absolute top-2.5 left-2.5">
                                        <span class="text-[9px] font-extrabold uppercase px-2.5 py-0.5 rounded-full bg-slate-800/80 text-white">
                                            Selesai
                                        </span>
                                    </div>

                                    @if($item->tanggal)
                                        <div class="absolute bottom-2 right-2">
                                            <span class="text-[10px] font-bold bg-white/95 text-slate-600 px-2.5 py-0.5 rounded-full shadow-xs">
                                                {{ $item->tanggal->translatedFormat('d M Y') }}
                                            </span>
                                        </div>
                                    @endif
                                </div>

                                <div class="p-3.5 space-y-1.5">
                                    <h4 class="font-extrabold text-xs sm:text-sm text-slate-700 line-clamp-2 leading-snug">
                                        {{ $item->judul }}
                                    </h4>
                                    <p class="text-[11px] text-slate-400 truncate">
                                        {{ $item->lokasi ?: ($item->pemateri ?: 'Yayasan Al Futuh') }}
                                    </p>
                                </div>
                            </div>

                            <div class="px-3.5 pb-3.5 pt-1">
                                <a href="{{ route('events.show', $item->slug) }}"
                                   class="w-full inline-flex items-center justify-center gap-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-[11px] py-2 px-3 rounded-full transition active:scale-95">
                                    <span>Info Lengkap</span>
                                    <span>→</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-3xl border border-slate-100 p-8 text-center space-y-1">
                    <p class="text-xs sm:text-sm font-extrabold text-slate-600">Belum Ada Riwayat Event</p>
                    <p class="text-[11px] text-slate-400">Event yang telah selesai dilaksanakan akan tampil di bagian ini.</p>
                </div>
            @endif
        </section>

    </main>

    <x-mobile-bottom-nav />

</body>
</html>
