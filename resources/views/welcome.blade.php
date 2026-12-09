<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Al Futuh - Berbagi Kebaikan, Menguatkan Umat</title>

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

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data="{ mobileMenu: false }" class="font-sans antialiased bg-[#F8FAF8] text-slate-800 pb-24 md:pb-12 min-h-screen">

    <!-- Top Header -->
    <header class="bg-white sticky top-0 z-40 border-b border-slate-100 shadow-xs">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="{{ route('landing') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('images/icon-192.png') }}" alt="Al Futuh" class="w-10 h-10 object-contain rounded-xl">
                <div>
                    <h1 class="font-extrabold text-lg sm:text-xl text-[#155E4B] leading-none tracking-tight">Al Futuh</h1>
                    <p class="text-[9px] font-bold text-slate-400 mt-0.5 uppercase tracking-[0.2em]">Berbagi &amp; Peduli</p>
                </div>
            </a>

            <!-- Desktop Navigation Menu -->
            <nav class="hidden md:flex items-center gap-6 text-xs font-bold text-slate-600">
                <a href="{{ route('landing') }}" class="text-[#155E4B] hover:text-[#0E4436] transition">Beranda</a>
                <a href="{{ route('programs.index') }}" class="hover:text-[#155E4B] transition">Program</a>
                <a href="{{ route('donations.my-donations') }}" class="hover:text-[#155E4B] transition">Riwayat</a>
                <a href="{{ route('transparansi') }}" class="hover:text-[#155E4B] transition">Transparansi</a>
                <a href="{{ route('kabars.index') }}" class="hover:text-[#155E4B] transition">Kabar</a>
            </nav>

            <!-- Right Actions (Desktop) -->
            <div class="hidden md:flex items-center gap-3">
                @php
                    $quickOperasional = $operasionalProgram ?? (\App\Models\Program::where('slug', 'sedekah-operasional-dakwah-yayasan')
                        ->orWhere('nama', 'like', '%operasional%')
                        ->first() ?? ($featuredPrograms->first() ?? $programs->first()));
                    $donateUrl = $quickOperasional ? route('programs.show', $quickOperasional->slug) : route('programs.index');
                @endphp
                <a href="{{ $donateUrl }}" class="inline-flex items-center gap-1.5 bg-[#155E4B] hover:bg-[#0E4436] text-white text-xs font-bold px-4 py-2 rounded-full shadow-sm active:scale-95 transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <span>Donasi Sekarang</span>
                </a>

                @auth
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('dashboard') }}" class="text-xs font-bold bg-[#EAF5EE] text-[#155E4B] px-3.5 py-2 rounded-full border border-[#D2E6DC] hover:bg-[#DCEEE5] transition">
                            Admin
                        </a>
                    @else
                        <a href="{{ route('profile.edit') }}" class="text-xs font-bold text-slate-700 hover:text-[#155E4B] px-2 py-1 transition">
                            {{ Str::limit(Auth::user()->name, 12) }}
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="text-xs font-bold text-slate-600 hover:text-[#155E4B] px-2 py-1 transition">
                        Masuk
                    </a>
                @endauth
            </div>

            <!-- Mobile Hamburger Menu Button -->
            <button @click="mobileMenu = !mobileMenu" class="md:hidden p-2 text-slate-700 hover:text-[#155E4B] rounded-xl focus:outline-none" aria-label="Menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!mobileMenu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="mobileMenu" style="display: none;" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Mobile Drawer Navigation Dropdown -->
        <div x-show="mobileMenu" x-cloak @click.away="mobileMenu = false" class="md:hidden bg-white border-b border-slate-100 px-4 py-3 space-y-2 shadow-lg">
            <a href="{{ route('landing') }}" class="block px-3 py-2 rounded-xl text-xs font-bold text-[#155E4B] bg-[#F2F7F4]">Beranda</a>
            <a href="{{ route('programs.index') }}" class="block px-3 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-50">Program Donasi</a>
            <a href="{{ route('donations.my-donations') }}" class="block px-3 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-50">Riwayat Donasi</a>
            <a href="{{ route('transparansi') }}" class="block px-3 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-50">Laporan Transparansi</a>
            <a href="{{ route('kabars.index') }}" class="block px-3 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-50">Kabar Terbaru</a>
            <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
                @auth
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('dashboard') }}" class="text-xs font-bold bg-[#155E4B] text-white px-4 py-2 rounded-full">Dashboard Admin</a>
                    @else
                        <a href="{{ route('profile.edit') }}" class="text-xs font-bold text-[#155E4B]">Akun: {{ Auth::user()->name }}</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="text-xs font-bold text-slate-600">Masuk</a>
                    <a href="{{ route('register') }}" class="text-xs font-bold bg-[#155E4B] text-white px-4 py-1.5 rounded-full">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 py-5 sm:py-6 space-y-6">

    <!-- CARD PINTASAN FITUR ISLAMI -->
        <div class="bg-[#F0F6FA] rounded-3xl border border-[#D6E6F2] p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3.5">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-2xl bg-[#2B5B84] text-white flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.5c-2.5-2-6-2.5-9-2v13c3-.5 6.5 0 9 2m0-13c2.5-2 6-2.5 9-2v13c-3-.5-6.5 0-9 2m0-13v13"/>
                    </svg>
                </div>
                <div class="space-y-0.5">
                    <div class="flex items-center gap-2">
                        <h3 class="font-extrabold text-sm sm:text-base text-slate-800 tracking-tight">Fitur Islami &amp; Jadwal Sholat</h3>
                        <span class="text-[9px] font-extrabold bg-white text-[#2B5B84] border border-[#D6E6F2] px-2 py-0.5 rounded-full">Baru</span>
                    </div>
                    <p class="text-[11px] sm:text-xs text-slate-600 leading-snug">
                        Cek jadwal sholat, ayat &amp; hadits harian, doa shahih, kalkulator zakat, serta pengingat amalan sunnah.
                    </p>
                </div>
            </div>
            <a href="{{ route('islami.index') }}"
               class="inline-flex items-center justify-center gap-1.5 bg-[#2B5B84] hover:bg-[#1E4363] text-white font-extrabold text-xs px-5 py-2.5 rounded-full active:scale-95 transition shrink-0">
                <span>Buka Fitur Islami</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>

        <!-- HERO SECTION -->
        @php
            $featured = $operasionalProgram ?? ($featuredPrograms->first() ?? $programs->first());
            $heroUrl = $featured ? route('programs.show', $featured->slug) : route('programs.index');
            $heroDonateUrl = $heroUrl;
        @endphp

        <!-- DESKTOP HERO (Laptop View) -->
        <div class="hidden md:grid md:grid-cols-12 gap-8 bg-white rounded-3xl p-8 lg:p-10 border border-slate-100 shadow-sm items-center">
            <div class="md:col-span-6 space-y-5">
                <div class="inline-flex items-center gap-2 bg-[#F2F7F4] text-[#155E4B] px-3.5 py-1 rounded-full text-xs font-bold border border-[#D2E6DC]">
                    <span class="w-2 h-2 rounded-full bg-[#155E4B]"></span>
                    Al Futuh Berbagi
                </div>
                <h2 class="text-3xl lg:text-4xl font-extrabold text-[#155E4B] leading-tight tracking-tight">
                    Berbagi Kebaikan,<br>Menguatkan Umat
                </h2>
                <p class="text-sm text-slate-500 leading-relaxed max-w-md">
                    Salurkan donasi terbaik melalui Al Futuh untuk kemaslahatan bersama, dakwah, pendidikan santri, dan perawatan fasilitas ibadah.
                </p>
                <div class="pt-2 flex items-center gap-3">
                    <a href="{{ $heroDonateUrl }}" class="inline-flex items-center gap-2 bg-[#155E4B] hover:bg-[#0E4436] text-white font-bold text-sm px-7 py-3.5 rounded-full shadow-lg shadow-[#155E4B]/20 transition active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <span>Donasi Sekarang</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    <a href="{{ $heroUrl }}" class="text-xs font-bold text-slate-600 hover:text-[#155E4B] px-5 py-3.5 rounded-full hover:bg-slate-50 transition border border-transparent hover:border-slate-200">
                        Detail Program →
                    </a>
                </div>
            </div>
            <div class="md:col-span-6">
                <div class="relative rounded-3xl overflow-hidden shadow-md aspect-video border border-slate-100">
                    @if($featured && $featured->banner)
                        <img src="{{ asset('storage/' . $featured->banner) }}" alt="Al Futuh" class="w-full h-full object-cover">
                    @else
                        <img src="{{ asset('images/mosque-hero.svg') }}" alt="Masjid Al Futuh" class="w-full h-full object-cover">
                    @endif
                </div>
            </div>
        </div>

        <!-- MOBILE HERO (Screen 1 View) -->
        <div class="md:hidden bg-white rounded-3xl overflow-hidden border border-slate-100 shadow-sm">
            <div class="relative h-48 sm:h-56 w-full bg-slate-100 overflow-hidden">
                @if($featured && $featured->banner)
                    <img src="{{ asset('storage/' . $featured->banner) }}" alt="{{ $featured->nama }}" class="w-full h-full object-cover">
                @else
                    <img src="{{ asset('images/mosque-hero.svg') }}" alt="Masjid Al Futuh" class="w-full h-full object-cover">
                @endif

                <div class="absolute -bottom-1 left-0 right-0 leading-none">
                    <svg viewBox="0 0 500 40" preserveAspectRatio="none" class="w-full h-8 text-white fill-current">
                        <path d="M0,0 C150,38 350,38 500,0 L500,40 L0,40 Z"></path>
                    </svg>
                </div>
            </div>

            <div class="p-5 pt-2 text-center space-y-3">
                <h2 class="text-xl sm:text-2xl font-extrabold text-[#155E4B] leading-tight tracking-tight">
                    Berbagi Kebaikan,<br>Menguatkan Umat
                </h2>
                <p class="text-xs text-slate-500">
                    Salurkan donasi terbaik melalui Al Futuh
                </p>

                <div class="pt-2">
                    <a href="{{ $heroDonateUrl }}" class="inline-flex items-center justify-center gap-2 w-full bg-[#155E4B] hover:bg-[#0E4436] text-white font-bold text-xs sm:text-sm px-6 py-3.5 rounded-full shadow-lg shadow-[#155E4B]/20 active:scale-95 transition">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <span>Donasi Sekarang</span>
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- 4 MENU UTAMA (Berbagi, Event, Islami, Kabar) - Small, Bulat & Berjejer 4 -->
        <div class="grid grid-cols-4 gap-2 sm:gap-4 bg-white p-3.5 sm:p-4 rounded-3xl border border-slate-100 shadow-xs">
            <!-- 1. Berbagi (Logo Al Futuh Berbagi SVG -> Menu Program) -->
            <a href="{{ route('programs.index') }}" class="group flex flex-col items-center text-center gap-1.5 transition active:scale-95">
                <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-[#155E4B] group-hover:bg-[#0E4436] flex items-center justify-center text-white group-hover:scale-105 transition shadow-xs p-2.5">
                    <img src="{{ asset('images/Al_Futuh_Berbagi.svg') }}" alt="Al Futuh Berbagi" class="w-full h-full object-contain brightness-0 invert">
                </div>
                <span class="text-[11px] sm:text-xs font-extrabold text-slate-800 group-hover:text-[#155E4B] leading-tight">Berbagi</span>
            </a>

            <!-- 2. Event (-> Halaman Event) -->
            <a href="{{ route('events.index') }}" class="group flex flex-col items-center text-center gap-1.5 transition active:scale-95">
                <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-[#155E4B] group-hover:bg-[#0E4436] flex items-center justify-center text-white group-hover:scale-105 transition shadow-xs">
                    <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="17" rx="2.5" stroke-width="1.8"/>
                        <path stroke-linecap="round" stroke-width="1.8" d="M8 2.5V5.5M16 2.5V5.5M3 9.5h18"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.5 14.5l1.8 1.8 3.5-3.5"/>
                    </svg>
                </div>
                <span class="text-[11px] sm:text-xs font-extrabold text-slate-800 group-hover:text-[#155E4B] leading-tight">Event</span>
            </a>

            <!-- 3. Islami (-> Halaman Fitur Islami) -->
            <a href="{{ route('islami.index') }}" class="group flex flex-col items-center text-center gap-1.5 transition active:scale-95">
                <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-[#155E4B] group-hover:bg-[#0E4436] flex items-center justify-center text-white group-hover:scale-105 transition shadow-xs">
                    <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16.5 6.5l.6 1.3 1.4.2-1 1 .2 1.4-1.2-.7-1.2.7.2-1.4-1-1 1.4-.2.6-1.3z"/>
                    </svg>
                </div>
                <span class="text-[11px] sm:text-xs font-extrabold text-slate-800 group-hover:text-[#155E4B] leading-tight">Islami</span>
            </a>

            <!-- 4. Kabar (-> Halaman Kabar Berita) -->
            <a href="{{ route('kabars.index') }}" class="group flex flex-col items-center text-center gap-1.5 transition active:scale-95">
                <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-[#155E4B] group-hover:bg-[#0E4436] flex items-center justify-center text-white group-hover:scale-105 transition shadow-xs">
                    <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                </div>
                <span class="text-[11px] sm:text-xs font-extrabold text-slate-800 group-hover:text-[#155E4B] leading-tight">Kabar</span>
            </a>
        </div>

        <!-- NOTIFIKASI KHUSUS: SISA DONASI OPERASIONAL UMUM MENIPIS -->
        @if($operasionalProgram && in_array($operasionalProgram->status_sisa, ['critical', 'warning', 'empty']))
            @php
                $opSisa = $operasionalProgram->sisa_donasi;
                $opPct = $operasionalProgram->persentase_sisa;
                $isCritical = ($operasionalProgram->status_sisa === 'critical' || $operasionalProgram->status_sisa === 'empty');
            @endphp
            <div class="rounded-3xl p-4 sm:p-5 {{ $isCritical ? 'bg-gradient-to-r from-rose-50 via-red-50 to-amber-50 border-2 border-rose-300' : 'bg-gradient-to-r from-amber-50 via-yellow-50 to-orange-50 border-2 border-amber-300' }} shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3.5">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-2xl {{ $isCritical ? 'bg-rose-500 text-white animate-bounce' : 'bg-amber-500 text-white' }} flex items-center justify-center shrink-0 shadow-sm mt-0.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <div class="space-y-1">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="text-[10px] font-black uppercase tracking-wider px-2.5 py-0.5 rounded-full {{ $isCritical ? 'bg-rose-600 text-white' : 'bg-amber-700 text-white' }}">
                                    Perhatian Donasi Operasional
                                </span>
                                <span class="text-xs font-black {{ $isCritical ? 'text-rose-700' : 'text-amber-800' }}">
                                    Sisa Dana Tinggal {{ $opPct }}% (Rp {{ number_format($opSisa, 0, ',', '.') }})
                                </span>
                            </div>
                            <h4 class="text-xs sm:text-sm font-extrabold text-slate-800 leading-snug">
                                Dana Operasional &amp; Dakwah Yayasan Sedang Menipis
                            </h4>
                            <p class="text-[11px] sm:text-xs text-slate-600 leading-relaxed max-w-2xl">
                                Donasi operasional umum digunakan langsung untuk membiayai kelangsungan santri TPA, Gerakan Berantas Buta Huruf Al-Qur'an (Gebraq), dan sarana dakwah. Mari salurkan sedekah terbaik Anda agar aktivitas keumatan tetap berjalan lancar.
                            </p>
                        </div>
                    </div>
                    <div class="shrink-0 self-end sm:self-center">
                        <a href="{{ route('programs.show', $operasionalProgram->slug) }}" class="inline-flex items-center justify-center gap-2 {{ $isCritical ? 'bg-rose-600 hover:bg-rose-700' : 'bg-amber-600 hover:bg-amber-700' }} text-white font-black text-xs py-2.5 px-5 rounded-full shadow-md active:scale-95 transition">
                            <span>Top Up Donasi Operasional</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <!-- 1. BAGIAN PROGRAM UNGGULAN (BISA DIGESER KANAN-KIRI) -->
        <div x-data="{
                scrollLeft() { $refs.featuredScroll.scrollBy({ left: -320, behavior: 'smooth' }) },
                scrollRight() { $refs.featuredScroll.scrollBy({ left: 320, behavior: 'smooth' }) }
            }" class="space-y-3.5">
            <div class="flex items-center justify-between px-1">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#155E4B]"></span>
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-800 tracking-tight">Program Unggulan</h3>
                    </div>
                    
                </div>
                <div class="flex items-center gap-2">
                    <!-- Tombol Navigasi Geser (Desktop) -->
                    <div class="hidden sm:flex items-center gap-1">
                        <button type="button" @click="scrollLeft()" class="w-8 h-8 rounded-full bg-white border border-slate-200 text-slate-600 hover:text-[#155E4B] hover:border-[#155E4B] flex items-center justify-center transition active:scale-90 shadow-2xs" aria-label="Geser ke kiri">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <button type="button" @click="scrollRight()" class="w-8 h-8 rounded-full bg-white border border-slate-200 text-slate-600 hover:text-[#155E4B] hover:border-[#155E4B] flex items-center justify-center transition active:scale-90 shadow-2xs" aria-label="Geser ke kanan">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                    </div>
                    <!-- Pintasan Halaman Penuh -->
                    <a href="{{ route('programs.index') }}" class="text-xs font-bold text-[#155E4B] hover:text-[#0E4436] inline-flex items-center gap-1 bg-[#EAF5EE] px-3.5 py-1.5 rounded-full border border-[#D2E6DC] transition active:scale-95 shadow-2xs">
                        <span>Lihat Semua</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </div>
            </div>

            <!-- Kontainer Geser Kanan-Kiri Program Unggulan -->
            <div x-ref="featuredScroll" class="flex gap-3 sm:gap-3.5 overflow-x-auto pb-2.5 pt-1 scroll-smooth snap-x snap-mandatory scrollbar-none -mx-4 px-4 sm:mx-0 sm:px-0">
                @forelse($featuredPrograms as $item)
                    @php
                        $sisaDana = $item->sisa_donasi;
                        $pctSisa = $item->persentase_sisa;
                        $statusSisa = $item->status_sisa;
                        $isOperasional = $item->is_operasional;
                    @endphp
                    <a href="{{ route('programs.show', $item->slug) }}" class="w-[215px] sm:w-[245px] shrink-0 snap-start bg-white rounded-2xl border {{ ($isOperasional && in_array($statusSisa, ['critical', 'warning', 'empty'])) ? 'border-amber-300 ring-2 ring-amber-100 shadow-sm' : 'border-slate-100 shadow-xs' }} overflow-hidden hover:shadow-md transition flex flex-col justify-between group relative">
                        <div>
                            <div class="h-28 sm:h-32 w-full bg-slate-100 relative overflow-hidden">
                                @if($item->banner)
                                    <img src="{{ asset('storage/' . $item->banner) }}" alt="{{ $item->nama }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                @else
                                    <img src="{{ asset('images/mosque-hero.svg') }}" alt="{{ $item->nama }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                @endif
                                <div class="absolute top-2 left-2 flex items-center gap-1 flex-wrap">
                                    <span class="text-[9px] font-bold bg-white/95 backdrop-blur-md text-[#155E4B] px-2 py-0.5 rounded-full shadow-sm">
                                        {{ $item->kategori }}
                                    </span>
                                    <span class="text-[9px] font-extrabold bg-amber-400 text-amber-950 px-2 py-0.5 rounded-full shadow-sm inline-flex items-center gap-0.5">
                                        ⭐ Unggulan
                                    </span>
                                </div>

                                <!-- Badge Highlight Sisa Donasi di Pojok Gambar -->
                                <div class="absolute bottom-2 right-2">
                                    @if($statusSisa === 'critical' || $statusSisa === 'empty')
                                        <span class="inline-flex items-center gap-1 text-[9px] font-black bg-rose-600/95 text-white px-2 py-0.5 rounded-full shadow-md backdrop-blur-xs animate-pulse">
                                            <span class="w-1 h-1 rounded-full bg-white"></span>
                                            Sisa: {{ $pctSisa }}%
                                        </span>
                                    @elseif($statusSisa === 'warning')
                                        <span class="inline-flex items-center gap-1 text-[9px] font-black bg-amber-500/95 text-white px-2 py-0.5 rounded-full shadow-md backdrop-blur-xs">
                                            <span class="w-1 h-1 rounded-full bg-white"></span>
                                            Sisa: {{ $pctSisa }}%
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-[9px] font-black bg-emerald-600/95 text-white px-2 py-0.5 rounded-full shadow-md backdrop-blur-xs">
                                            <span class="w-1 h-1 rounded-full bg-white"></span>
                                            Sisa: {{ $pctSisa }}%
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="p-3 space-y-2">
                                <h4 class="font-extrabold text-xs text-slate-800 line-clamp-2 group-hover:text-[#155E4B] transition leading-snug">
                                    {{ $item->nama }}
                                </h4>

                                <!-- Card Metrik: Sisa Donasi Tersisa -->
                                <div class="p-2 rounded-xl bg-[#F8FAF8] border border-slate-100">
                                    <div class="flex justify-between items-center text-[10px]">
                                        <span class="text-slate-500 font-semibold">Sisa Dana</span>
                                        @if($statusSisa === 'critical' || $statusSisa === 'empty')
                                            <span class="font-black text-rose-600">
                                                Rp {{ number_format($sisaDana, 0, ',', '.') }}
                                            </span>
                                        @elseif($statusSisa === 'warning')
                                            <span class="font-black text-amber-700">
                                                Rp {{ number_format($sisaDana, 0, ',', '.') }}
                                            </span>
                                        @else
                                            <span class="font-black text-emerald-700">
                                                Rp {{ number_format($sisaDana, 0, ',', '.') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Progress Bar Sisa Dana Berwarna -->
                                <div class="space-y-1">
                                    <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                        @if($statusSisa === 'critical' || $statusSisa === 'empty')
                                            <div class="bg-rose-500 h-1.5 rounded-full" style="width: {{ $pctSisa }}%"></div>
                                        @elseif($statusSisa === 'warning')
                                            <div class="bg-amber-500 h-1.5 rounded-full" style="width: {{ $pctSisa }}%"></div>
                                        @else
                                            <div class="bg-emerald-600 h-1.5 rounded-full" style="width: {{ $pctSisa }}%"></div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="w-full p-6 text-center bg-white rounded-2xl border border-slate-100 text-slate-400 text-xs">
                        Belum ada program unggulan aktif.
                    </div>
                @endforelse
            </div>
        </div>

        @if(isset($kabarPhotos) && $kabarPhotos->isNotEmpty())
            <!-- CAROUSEL FOTO BERITA (5 BERITA TERAKHIR - SLIDESHOW OTOMATIS) -->
            <div x-data="{
                    slides: @js($kabarPhotos),
                    active: 0,
                    paused: false,
                    timer: null,
                    init() {
                        if (this.slides.length > 1) {
                            this.timer = setInterval(() => {
                                if (!this.paused) this.next();
                            }, 3000);
                        }
                    },
                    next() {
                        this.active = (this.active + 1) % this.slides.length;
                    },
                    prev() {
                        this.active = (this.active - 1 + this.slides.length) % this.slides.length;
                    }
                }"
                @mouseenter="paused = true"
                @mouseleave="paused = false"
                class="space-y-3">
                <div class="flex items-center justify-between px-1">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#155E4B]"></span>
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-800 tracking-tight">Galeri Kabar Kegiatan</h3>
                    </div>
                    <a href="{{ route('kabars.index') }}" class="text-xs font-bold text-[#155E4B] hover:text-[#0E4436] inline-flex items-center gap-1 bg-[#EAF5EE] px-3.5 py-1.5 rounded-full border border-[#D2E6DC] transition active:scale-95 shadow-2xs">
                        <span>Semua Kabar</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </div>

                <div class="relative rounded-3xl overflow-hidden border border-slate-100 shadow-sm bg-slate-900 aspect-[16/9] sm:aspect-[21/9]">
                    <template x-for="(slide, idx) in slides" :key="idx">
                        <a :href="'{{ url('/kabar') }}/' + slide.slug"
                           x-show="active === idx"
                           x-transition:enter="transition ease-out duration-500"
                           x-transition:enter-start="opacity-0"
                           x-transition:enter-end="opacity-100"
                           x-transition:leave="transition ease-in duration-300"
                           x-transition:leave-start="opacity-100"
                           x-transition:leave-end="opacity-0"
                           class="absolute inset-0 block">
                            <img :src="slide.url" :alt="slide.judul" class="w-full h-full object-cover">
                            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950/85 via-slate-950/40 to-transparent p-4 sm:p-5 pt-12 text-white">
                                <span x-show="slide.tanggal" class="inline-block text-[10px] font-bold bg-[#155E4B] text-white px-2.5 py-0.5 rounded-full mb-1" x-text="slide.tanggal"></span>
                                <h4 class="text-xs sm:text-sm font-extrabold line-clamp-2 leading-snug" x-text="slide.judul"></h4>
                            </div>
                        </a>
                    </template>

                    <!-- Navigasi Kiri & Kanan -->
                    <template x-if="slides.length > 1">
                        <div>
                            <button type="button" @click.prevent="prev()"
                                    class="absolute left-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/40 hover:bg-black/60 text-white flex items-center justify-center transition active:scale-90 z-10"
                                    aria-label="Slide Sebelumnya">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                            <button type="button" @click.prevent="next()"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/40 hover:bg-black/60 text-white flex items-center justify-center transition active:scale-90 z-10"
                                    aria-label="Slide Berikutnya">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>

                            <!-- Dots Indikator -->
                            <div class="absolute bottom-3 right-4 flex items-center gap-1.5 z-10">
                                <template x-for="(slide, idx) in slides" :key="'dot-' + idx">
                                    <button type="button" @click.prevent="active = idx"
                                            :class="active === idx ? 'w-5 bg-white' : 'w-1.5 bg-white/50 hover:bg-white/80'"
                                            class="h-1.5 rounded-full transition-all duration-300"
                                            :aria-label="'Slide ' + (idx + 1)"></button>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        @endif

        <!-- 2. BAGIAN PROGRAM TERBARU (BISA DIGESER KANAN-KIRI, 3 PENGGALANGAN DANA TERBARU) -->
        <div x-data="{
                scrollLeft() { $refs.latestScroll.scrollBy({ left: -320, behavior: 'smooth' }) },
                scrollRight() { $refs.latestScroll.scrollBy({ left: 320, behavior: 'smooth' }) }
            }" class="space-y-3.5">
            <div class="flex items-center justify-between px-1">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span>
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-800 tracking-tight">Program Terbaru</h3>
                    </div>
                    
                </div>
                <div class="flex items-center gap-2">
                    <!-- Tombol Navigasi Geser (Desktop) -->
                    <div class="hidden sm:flex items-center gap-1">
                        <button type="button" @click="scrollLeft()" class="w-8 h-8 rounded-full bg-white border border-slate-200 text-slate-600 hover:text-[#155E4B] hover:border-[#155E4B] flex items-center justify-center transition active:scale-90 shadow-2xs" aria-label="Geser ke kiri">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <button type="button" @click="scrollRight()" class="w-8 h-8 rounded-full bg-white border border-slate-200 text-slate-600 hover:text-[#155E4B] hover:border-[#155E4B] flex items-center justify-center transition active:scale-90 shadow-2xs" aria-label="Geser ke kanan">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                    </div>
                    <!-- Pintasan Halaman Penuh -->
                    <a href="{{ route('programs.index') }}" class="text-xs font-bold text-[#155E4B] hover:text-[#0E4436] inline-flex items-center gap-1 bg-[#EAF5EE] px-3.5 py-1.5 rounded-full border border-[#D2E6DC] transition active:scale-95 shadow-2xs">
                        <span>Lihat Semua</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </div>
            </div>

            <!-- Kontainer Geser Kanan-Kiri 3 Program Terbaru -->
            <div x-ref="latestScroll" class="flex gap-3 sm:gap-3.5 overflow-x-auto pb-2.5 pt-1 scroll-smooth snap-x snap-mandatory scrollbar-none -mx-4 px-4 sm:mx-0 sm:px-0">
                @forelse($latestPrograms as $item)
                    @php
                        $sisaDana = $item->sisa_donasi;
                        $pctSisa = $item->persentase_sisa;
                        $statusSisa = $item->status_sisa;
                        $isOperasional = $item->is_operasional;
                    @endphp
                    <a href="{{ route('programs.show', $item->slug) }}" class="w-[215px] sm:w-[245px] shrink-0 snap-start bg-white rounded-2xl border {{ ($isOperasional && in_array($statusSisa, ['critical', 'warning', 'empty'])) ? 'border-amber-300 ring-2 ring-amber-100 shadow-sm' : 'border-slate-100 shadow-xs' }} overflow-hidden hover:shadow-md transition flex flex-col justify-between group relative">
                        <div>
                            <div class="h-28 sm:h-32 w-full bg-slate-100 relative overflow-hidden">
                                @if($item->banner)
                                    <img src="{{ asset('storage/' . $item->banner) }}" alt="{{ $item->nama }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                @else
                                    <img src="{{ asset('images/mosque-hero.svg') }}" alt="{{ $item->nama }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                @endif
                                <div class="absolute top-2 left-2 flex items-center gap-1 flex-wrap">
                                    <span class="text-[9px] font-bold bg-white/95 backdrop-blur-md text-[#155E4B] px-2 py-0.5 rounded-full shadow-sm">
                                        {{ $item->kategori }}
                                    </span>
                                    <span class="text-[9px] font-extrabold bg-blue-500 text-white px-2 py-0.5 rounded-full shadow-sm inline-flex items-center gap-0.5">
                                        Baru
                                    </span>
                                </div>

                                <!-- Badge Highlight Sisa Donasi di Pojok Gambar -->
                                <div class="absolute bottom-2 right-2">
                                    @if($statusSisa === 'critical' || $statusSisa === 'empty')
                                        <span class="inline-flex items-center gap-1 text-[9px] font-black bg-rose-600/95 text-white px-2 py-0.5 rounded-full shadow-md backdrop-blur-xs animate-pulse">
                                            <span class="w-1 h-1 rounded-full bg-white"></span>
                                            Sisa: {{ $pctSisa }}%
                                        </span>
                                    @elseif($statusSisa === 'warning')
                                        <span class="inline-flex items-center gap-1 text-[9px] font-black bg-amber-500/95 text-white px-2 py-0.5 rounded-full shadow-md backdrop-blur-xs">
                                            <span class="w-1 h-1 rounded-full bg-white"></span>
                                            Sisa: {{ $pctSisa }}%
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-[9px] font-black bg-emerald-600/95 text-white px-2 py-0.5 rounded-full shadow-md backdrop-blur-xs">
                                            <span class="w-1 h-1 rounded-full bg-white"></span>
                                            Sisa: {{ $pctSisa }}%
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="p-3 space-y-2">
                                <h4 class="font-extrabold text-xs text-slate-800 line-clamp-2 group-hover:text-[#155E4B] transition leading-snug">
                                    {{ $item->nama }}
                                </h4>

                                <!-- Card Metrik: Sisa Donasi Tersisa -->
                                <div class="p-2 rounded-xl bg-[#F8FAF8] border border-slate-100">
                                    <div class="flex justify-between items-center text-[10px]">
                                        <span class="text-slate-500 font-semibold">Sisa Dana</span>
                                        @if($statusSisa === 'critical' || $statusSisa === 'empty')
                                            <span class="font-black text-rose-600">
                                                Rp {{ number_format($sisaDana, 0, ',', '.') }}
                                            </span>
                                        @elseif($statusSisa === 'warning')
                                            <span class="font-black text-amber-700">
                                                Rp {{ number_format($sisaDana, 0, ',', '.') }}
                                            </span>
                                        @else
                                            <span class="font-black text-emerald-700">
                                                Rp {{ number_format($sisaDana, 0, ',', '.') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Progress Bar Sisa Dana Berwarna -->
                                <div class="space-y-1">
                                    <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                        @if($statusSisa === 'critical' || $statusSisa === 'empty')
                                            <div class="bg-rose-500 h-1.5 rounded-full" style="width: {{ $pctSisa }}%"></div>
                                        @elseif($statusSisa === 'warning')
                                            <div class="bg-amber-500 h-1.5 rounded-full" style="width: {{ $pctSisa }}%"></div>
                                        @else
                                            <div class="bg-emerald-600 h-1.5 rounded-full" style="width: {{ $pctSisa }}%"></div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="w-full p-6 text-center bg-white rounded-2xl border border-slate-100 text-slate-400 text-xs">
                        Belum ada program terbaru.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- SLIDESHOW EVENT (DI BAWAH PROGRAM TERBARU) -->
        <div x-data="{
                slides: @js($homeEvents),
                active: 0,
                paused: false,
                timer: null,
                init() {
                    if (this.slides.length > 1) {
                        this.timer = setInterval(() => {
                            if (!this.paused) this.next();
                        }, 3000);
                    }
                },
                next() {
                    this.active = (this.active + 1) % this.slides.length;
                },
                prev() {
                    this.active = (this.active - 1 + this.slides.length) % this.slides.length;
                }
            }"
            @mouseenter="paused = true"
            @mouseleave="paused = false"
            class="space-y-3">
            <div class="flex items-center justify-between px-1">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#155E4B]"></span>
                    <h3 class="text-sm sm:text-base font-extrabold text-slate-800 tracking-tight">Event &amp; Kegiatan</h3>
                </div>
                <a href="{{ route('events.index') }}" class="text-xs font-bold text-[#155E4B] hover:text-[#0E4436] inline-flex items-center gap-1 bg-[#EAF5EE] px-3.5 py-1.5 rounded-full border border-[#D2E6DC] transition active:scale-95 shadow-2xs">
                    <span>Semua Event</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            </div>

            @if($homeEvents->isNotEmpty())
                <div class="relative rounded-3xl overflow-hidden border border-slate-100 shadow-sm bg-slate-900 aspect-[4/3] sm:aspect-[16/9]">
                    <template x-for="(slide, idx) in slides" :key="slide.slug">
                        <a :href="slide.url"
                           x-show="active === idx"
                           x-transition:enter="transition ease-out duration-500"
                           x-transition:enter-start="opacity-0"
                           x-transition:enter-end="opacity-100"
                           x-transition:leave="transition ease-in duration-300"
                           x-transition:leave-start="opacity-100"
                           x-transition:leave-end="opacity-0"
                           class="absolute inset-0 block group">
                            <img :src="slide.poster || '{{ asset('images/mosque-hero.svg') }}'" :alt="slide.judul" class="w-full h-full object-cover group-hover:scale-[1.02] transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/30 to-transparent"></div>
                            <div class="absolute inset-x-0 bottom-0 p-4 sm:p-6 pt-12 text-white">
                                <span :class="slide.status === 'Akan Datang' ? 'bg-[#155E4B]' : 'bg-slate-600'"
                                      class="inline-block text-[10px] font-extrabold px-2.5 py-1 rounded-full mb-2"
                                      x-text="slide.status"></span>
                                <p class="text-[10px] sm:text-xs font-semibold text-white/80 mb-1">
                                    <span x-text="slide.tanggal"></span>
                                    <span class="mx-1">•</span>
                                    <span x-text="slide.lokasi"></span>
                                </p>
                                <h4 class="text-sm sm:text-lg font-extrabold line-clamp-2 leading-snug" x-text="slide.judul"></h4>
                            </div>
                        </a>
                    </template>

                    @if($homeEvents->count() > 1)
                        <button type="button" @click.prevent="prev()"
                                class="absolute left-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/40 hover:bg-black/60 text-white flex items-center justify-center transition active:scale-90 z-10"
                                aria-label="Event sebelumnya">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <button type="button" @click.prevent="next()"
                                class="absolute right-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/40 hover:bg-black/60 text-white flex items-center justify-center transition active:scale-90 z-10"
                                aria-label="Event berikutnya">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <div class="absolute bottom-3 right-4 flex items-center gap-1.5 z-10">
                            <template x-for="(slide, idx) in slides" :key="'event-dot-' + idx">
                                <button type="button" @click.prevent="active = idx"
                                        :class="active === idx ? 'w-5 bg-white' : 'w-1.5 bg-white/50 hover:bg-white/80'"
                                        class="h-1.5 rounded-full transition-all duration-300"
                                        :aria-label="'Event ' + (idx + 1)"></button>
                            </template>
                        </div>
                    @endif
                </div>
            @else
                <div class="bg-white rounded-3xl border border-slate-100 p-6 text-center">
                    <p class="text-xs text-slate-500">Belum ada event yang dipublikasikan.</p>
                </div>
            @endif
        </div>

        <!-- 3. BAGIAN BERITA & KABAR TERBARU (GESER KE SAMPING, UKURAN SEPERTI CARD DONASI) -->
        <div x-data="{
                scrollLeft() { $refs.kabarScroll.scrollBy({ left: -260, behavior: 'smooth' }) },
                scrollRight() { $refs.kabarScroll.scrollBy({ left: 260, behavior: 'smooth' }) }
            }" class="space-y-3.5">
            <div class="flex items-center justify-between px-1">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-800 tracking-tight">Kabar &amp; Berita Terbaru</h3>
                    </div>
                    
                </div>
                <div class="flex items-center gap-2">
                    <!-- Tombol Navigasi Geser (Desktop) -->
                    <div class="hidden sm:flex items-center gap-1">
                        <button type="button" @click="scrollLeft()" class="w-8 h-8 rounded-full bg-white border border-slate-200 text-slate-600 hover:text-[#155E4B] hover:border-[#155E4B] flex items-center justify-center transition active:scale-90 shadow-2xs" aria-label="Geser ke kiri">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <button type="button" @click="scrollRight()" class="w-8 h-8 rounded-full bg-white border border-slate-200 text-slate-600 hover:text-[#155E4B] hover:border-[#155E4B] flex items-center justify-center transition active:scale-90 shadow-2xs" aria-label="Geser ke kanan">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                    </div>
                    <!-- Pintasan Halaman Penuh Berita -->
                    <a href="{{ route('kabars.index') }}" class="text-xs font-bold text-[#155E4B] hover:text-[#0E4436] inline-flex items-center gap-1 bg-[#EAF5EE] px-3.5 py-1.5 rounded-full border border-[#D2E6DC] transition active:scale-95 shadow-2xs">
                        <span>Lihat Semua</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </div>
            </div>

            <!-- Kontainer Geser Kanan-Kiri Berita Terbaru -->
            <div x-ref="kabarScroll" class="flex gap-3 sm:gap-3.5 overflow-x-auto pb-2.5 pt-1 scroll-smooth snap-x snap-mandatory scrollbar-none -mx-4 px-4 sm:mx-0 sm:px-0">
                @forelse($kabars->take(4) as $kabar)
                    <a href="{{ route('kabars.show', $kabar->slug) }}" class="w-[215px] sm:w-[245px] shrink-0 snap-start bg-white rounded-2xl border border-slate-100 overflow-hidden shadow-xs hover:shadow-md transition flex flex-col justify-between group">
                        <div>
                            <div class="h-28 sm:h-32 w-full bg-slate-100 relative overflow-hidden">
                                @if($kabar->foto)
                                    <img src="{{ asset('storage/' . $kabar->foto) }}" alt="{{ $kabar->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                @else
                                    <img src="{{ asset('images/mosque-hero.svg') }}" alt="{{ $kabar->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                @endif
                                @if($kabar->program)
                                    <div class="absolute top-2 left-2 right-2">
                                        <span class="inline-block max-w-full truncate text-[9px] font-bold bg-white/95 backdrop-blur-md text-[#155E4B] px-2 py-0.5 rounded-full shadow-sm">
                                            {{ $kabar->program->nama }}
                                        </span>
                                    </div>
                                @endif
                            </div>

                            <div class="p-3 space-y-1.5">
                                <span class="text-[9px] font-bold text-slate-400 block">
                                    📅 {{ $kabar->tanggal ? $kabar->tanggal->format('d M Y') : '-' }}
                                </span>
                                <h4 class="font-extrabold text-xs text-slate-800 leading-snug line-clamp-2 group-hover:text-[#155E4B] transition">
                                    {{ $kabar->judul }}
                                </h4>
                                <p class="text-[10px] text-slate-500 line-clamp-2 leading-relaxed">
                                    {{ $kabar->ringkasan ?: Str::limit(strip_tags($kabar->konten), 70) }}
                                </p>
                            </div>
                        </div>

                        <div class="p-3 pt-0">
                            <span class="text-[10px] font-extrabold text-[#155E4B] inline-flex items-center gap-1 group-hover:translate-x-1 transition-transform">
                                <span>Baca Selengkapnya</span>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="w-full p-6 text-center bg-white rounded-2xl border border-slate-100 text-slate-400 text-xs">
                        Belum ada berita atau kabar terbaru yang diterbitkan.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- DOA & DUKUNGAN DONATUR (KECIL & BISA DIGESER KE SAMPING) -->
        @if($recentDonations->isNotEmpty())
            <div x-data="{
                    scrollLeft() { $refs.doaScroll.scrollBy({ left: -280, behavior: 'smooth' }) },
                    scrollRight() { $refs.doaScroll.scrollBy({ left: 280, behavior: 'smooth' }) }
                }" class="space-y-3">
                <div class="flex items-center justify-between px-1">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-800 tracking-tight">Doa &amp; Dukungan Donatur</h3>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <!-- Tombol Navigasi Geser (Desktop) -->
                        <div class="hidden sm:flex items-center gap-1">
                            <button type="button" @click="scrollLeft()" class="w-8 h-8 rounded-full bg-white border border-slate-200 text-slate-600 hover:text-[#155E4B] hover:border-[#155E4B] flex items-center justify-center transition active:scale-90 shadow-2xs" aria-label="Geser ke kiri">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                            <button type="button" @click="scrollRight()" class="w-8 h-8 rounded-full bg-white border border-slate-200 text-slate-600 hover:text-[#155E4B] hover:border-[#155E4B] flex items-center justify-center transition active:scale-90 shadow-2xs" aria-label="Geser ke kanan">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                        </div>
                        <a href="{{ route('donations.doa') }}" class="text-xs font-bold text-[#155E4B] hover:text-[#0E4436] inline-flex items-center gap-1 bg-[#EAF5EE] px-3.5 py-1.5 rounded-full border border-[#D2E6DC] transition active:scale-95 shadow-2xs">
                            <span>Lihat Semua</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
                    </div>
                </div>

                <div x-ref="doaScroll" class="flex gap-3 overflow-x-auto pb-2.5 pt-1 scroll-smooth snap-x snap-mandatory scrollbar-none -mx-4 px-4 sm:mx-0 sm:px-0">
                    @foreach($recentDonations as $d)
                        <div class="w-[225px] sm:w-[260px] shrink-0 snap-start p-3 bg-white rounded-2xl border border-slate-100 shadow-xs flex flex-col justify-between space-y-2">
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between gap-2 text-[10px]">
                                    <span class="font-extrabold text-slate-800 truncate">{{ $d->displayName }}</span>
                                    <span class="text-[9px] text-slate-400 shrink-0">{{ $d->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-[11px] text-slate-600 italic line-clamp-3 leading-relaxed">"{{ $d->doa }}"</p>
                            </div>
                            <p class="text-[9px] font-bold text-[#155E4B] truncate pt-1 border-t border-slate-50">
                                {{ $d->program->nama }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        

    </main>

    <!-- Footer -->
    <footer class="max-w-5xl mx-auto px-4 sm:px-6 mt-10 text-center text-xs text-slate-400 space-y-2 border-t border-slate-100 pt-8 pb-4">
        <p class="font-bold text-slate-700 text-sm">Al Futuh</p>
        <p class="text-xs text-slate-500 font-semibold">Sub Yayasan dari Yayasan Tebar Dakwah Al Islamy</p>
        <p class="text-[11px] max-w-lg mx-auto text-slate-400">Klepu, Rejosari, Semin, Gunungkidul, Daerah Istimewa Yogyakarta • Izin Kemenkumham Nomor : AHU 0006697.AH.01.04</p>
        <p class="text-[11px] max-w-md mx-auto text-slate-400">Salurkan donasi terbaik untuk kemaslahatan bersama melalui platform digital terpercaya.</p>
        <p class="text-[10px] text-slate-400 pt-1">© {{ date('Y') }} Al Futuh Peduli. All rights reserved.</p>
    </footer>

    <!-- PWA MOBILE BOTTOM NAVIGATION BAR WITH BIG CENTER ACTION BUTTON -->
    <div class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-slate-200 z-50 px-2 py-1.5 pb-[max(.5rem,env(safe-area-inset-bottom))] shadow-[0_-4px_20px_rgba(15,23,42,.08)]">
        <div class="flex justify-between items-end relative">
            <!-- 1. Beranda -->
            <a href="{{ route('landing') }}" class="flex flex-1 flex-col items-center gap-1 text-[10px] text-[#155E4B] font-extrabold">
                <x-alfutuh-beranda-icon class="w-5 h-5" />
                <span>Beranda</span>
            </a>

            <!-- 2. Program -->
            <a href="{{ route('programs.index') }}" class="flex flex-1 flex-col items-center gap-1 text-[10px] text-slate-400 font-medium hover:text-[#155E4B]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <rect x="3" y="3" width="7" height="7" rx="1.5" stroke-width="1.8"/>
                    <rect x="14" y="3" width="7" height="7" rx="1.5" stroke-width="1.8"/>
                    <rect x="3" y="14" width="7" height="7" rx="1.5" stroke-width="1.8"/>
                    <rect x="14" y="14" width="7" height="7" rx="1.5" stroke-width="1.8"/>
                </svg>
                <span>Program</span>
            </a>

            <!-- 3. TOMBOL BESAR DI TENGAH (AKSI CEPAT DONASI OPERASIONAL UMUM) -->
            @php
                $quickOperasional = $operasionalProgram ?? (\App\Models\Program::where('slug', 'sedekah-operasional-dakwah-yayasan')
                    ->orWhere('nama', 'like', '%operasional%')
                    ->first() ?? \App\Models\Program::where('is_active', true)->first());
                $quickDonateUrl = $quickOperasional ? route('programs.show', $quickOperasional->slug) : route('programs.index');
            @endphp
            <div class="flex-1 flex justify-center -mt-6">
                <a href="{{ $quickDonateUrl }}" class="group relative flex flex-col items-center focus:outline-none" aria-label="Aksi Cepat Donasi Operasional Umum">
                    <div class="w-14 h-14 rounded-full bg-gradient-to-br from-[#1c775e] to-[#155E4B] text-white flex flex-col items-center justify-center shadow-lg shadow-[#155E4B]/40 border-[3.5px] border-white group-active:scale-95 transition-transform duration-200">
                        <svg class="w-6 h-6 text-white group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                        </svg>
                    </div>
                    <span class="text-[9px] font-black text-[#155E4B] tracking-tight mt-0.5">Donasi</span>
                </a>
            </div>

            <!-- 4. Riwayat -->
            <a href="{{ route('donations.my-donations') }}" class="flex flex-1 flex-col items-center gap-1 text-[10px] text-slate-400 font-medium hover:text-[#155E4B]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" stroke-width="1.8"/>
                    <path d="M12 7v5l3 3" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>Riwayat</span>
            </a>

            <!-- 5. Akun -->
            @auth
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('dashboard') }}" class="flex flex-1 flex-col items-center gap-1 text-[10px] text-slate-400 font-medium hover:text-[#155E4B]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 3l7 3v5c0 5-3.5 8.5-7 10-3.5-1.5-7-5-7-10V6l7-3Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M9.5 12.2l1.8 1.8 3.5-3.8" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>Admin</span>
                    </a>
                @else
                    <a href="{{ route('profile.edit') }}" class="flex flex-1 flex-col items-center gap-1 text-[10px] text-slate-400 font-medium hover:text-[#155E4B]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="8" r="4" stroke-width="1.8"/>
                            <path d="M4 20c1.5-4 4-6 8-6s6.5 2 8 6" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                        <span>Akun</span>
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}" class="flex flex-1 flex-col items-center gap-1 text-[10px] text-slate-400 font-medium hover:text-[#155E4B]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="8" r="4" stroke-width="1.8"/>
                        <path d="M4 20c1.5-4 4-6 8-6s6.5 2 8 6" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                    <span>Akun</span>
                </a>
            @endauth
        </div>
    </div>

    <!-- FLOATING ACTION BUTTONS (PWA Install & WhatsApp) -->
    <x-pwa-install-floating />
    <x-whatsapp-floating />

    <!-- POP-UP PROMOSI DONASI OPERASIONAL UMUM -->
    <x-popup-operasional :program="$operasionalProgram ?? null" />

    <!-- Service Worker Registration & CSRF Auto-Refresh -->
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js');
            });
        }

        // Auto-refresh token CSRF saat tab kembali aktif setelah ditinggal lama (proactive keep-alive)
        let lastWelcomeActive = Date.now();
        document.addEventListener('visibilitychange', function() {
            if (document.visibilityState === 'visible') {
                const elapsedMinutes = (Date.now() - lastWelcomeActive) / 60000;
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
                lastWelcomeActive = Date.now();
            }
        });
    </script>
</body>
</html>
