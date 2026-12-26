@php
    $isInfoOnly = ($infoOnly ?? false) || !$event->is_registration_open;
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>{{ $isInfoOnly ? 'Informasi Event' : 'Pendaftaran' }} {{ $event->judul }} - Al Futuh</title>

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
        <div class="max-w-4xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <a href="{{ route('events.index') }}"
                   class="w-9 h-9 rounded-full bg-[#EAF5EE] hover:bg-[#DCEEE5] border border-[#D2E6DC] flex items-center justify-center text-[#155E4B] shrink-0 transition active:scale-95"
                   aria-label="Kembali ke Daftar Event">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <div class="min-w-0">
                    <h1 class="font-extrabold text-sm sm:text-base text-[#155E4B] leading-none truncate">{{ $isInfoOnly ? 'Informasi Event' : 'Pendaftaran Event' }}</h1>
                    <p class="text-[10px] font-bold text-slate-400 mt-0.5 truncate">{{ $event->judul }}</p>
                </div>
            </div>

            <a href="{{ route('events.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#155E4B] hover:bg-[#DCEEE5] bg-[#EAF5EE] border border-[#D2E6DC] px-3.5 py-1.5 rounded-full transition shrink-0">
                <span>Semua Event</span>
            </a>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 pt-5 space-y-5">

        <!-- 1. SPONSOR KAJIAN / EVENT (DI BAGIAN ATAS DENGAN CLIP BULAT BERJEJER) -->
        @if($event->sponsors->count() > 0)
            <div class="bg-white rounded-3xl border border-slate-100 p-4 sm:p-5 shadow-xs text-center space-y-3">
                <p class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-[#155E4B]">Didukung Oleh :</p>
                <div class="flex flex-wrap items-center justify-center gap-4 sm:gap-6">
                    @foreach($event->sponsors as $sp)
                        <div class="flex flex-col items-center gap-1.5 max-w-[96px]">
                            <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full border-2 border-[#D2E6DC] bg-[#F8FAF8] overflow-hidden flex items-center justify-center shadow-2xs">
                                @if($sp->logo)
                                    <img src="{{ $sp->logo_url }}" alt="{{ $sp->nama }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-sm font-black text-[#155E4B]">{{ strtoupper(mb_substr($sp->nama, 0, 2)) }}</span>
                                @endif
                            </div>
                            <span class="text-[11px] font-bold text-slate-700 leading-tight text-center">{{ $sp->nama }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Konfirmasi Sukses Pendaftaran -->
        @if(session('registration_success'))
            @php $reg = session('registration_success'); @endphp
            <div class="bg-[#EAF5EE] border border-[#D2E6DC] rounded-3xl p-5 sm:p-6 space-y-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#155E4B] text-white flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                    <div>
                        <h2 class="text-sm sm:text-base font-extrabold text-[#155E4B]">Pendaftaran Berhasil!</h2>
                        <p class="text-xs text-slate-600">Kode Pendaftaran: <strong class="font-mono text-[#155E4B]">{{ $reg['kode'] }}</strong></p>
                    </div>
                </div>
                <div class="bg-white rounded-2xl p-3.5 border border-[#D2E6DC] text-xs space-y-1 text-slate-700">
                    <p><strong>Nama:</strong> {{ $reg['nama_lengkap'] }}</p>
                    <p><strong>Nomor HP:</strong> {{ $reg['no_hp'] }}</p>
                    <p><strong>Alamat:</strong> {{ $reg['alamat'] }}</p>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold px-4 py-3 rounded-2xl">
                {{ session('error') }}
            </div>
        @endif

        <!-- TIMER COUNTDOWN MENUJU EVENT & INFO BATAS PENDAFTARAN -->
        <div x-data="{
                eventIso: @js($event->event_start_iso),
                closedIso: @js($event->registration_closed_at?->toIso8601String()),
                days: '00',
                hours: '00',
                minutes: '00',
                seconds: '00',
                eventStarted: false,
                regClosed: {{ $event->is_registration_expired ? 'true' : 'false' }},
                init() {
                    this.tick();
                    setInterval(() => this.tick(), 1000);
                },
                tick() {
                    const now = Date.now();
                    if (this.closedIso) {
                        const closedMs = new Date(this.closedIso).getTime();
                        if (!isNaN(closedMs) && now >= closedMs) {
                            this.regClosed = true;
                        }
                    }
                    if (!this.eventIso) return;
                    const diff = new Date(this.eventIso).getTime() - now;
                    if (isNaN(diff) || diff <= 0) {
                        this.eventStarted = true;
                        this.days = '00'; this.hours = '00'; this.minutes = '00'; this.seconds = '00';
                        return;
                    }
                    const d = Math.floor(diff / 86400000);
                    const h = Math.floor((diff % 86400000) / 3600000);
                    const m = Math.floor((diff % 3600000) / 60000);
                    const s = Math.floor((diff % 60000) / 1000);
                    this.days = String(d).padStart(2, '0');
                    this.hours = String(h).padStart(2, '0');
                    this.minutes = String(m).padStart(2, '0');
                    this.seconds = String(s).padStart(2, '0');
                }
            }"
             x-init="init()"
             class="space-y-5">

            @if($event->event_start_iso)
                <div class="bg-white text-slate-800 rounded-3xl p-4 sm:p-5 border border-slate-200 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1">
                        
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-800">
                            <span x-text="eventStarted ? 'Acara Sedang / Telah Berlangsung' : 'Menuju Pelaksanaan Event'"></span>
                        </h3>
                        @if($event->is_registration_open && $event->registration_closed_at)
                            <p class="text-[11px] text-slate-500">
                                Pendaftaran ditutup: <strong class="text-slate-700">{{ $event->registration_closed_at->translatedFormat('d M Y, H:i') }} WIB</strong>
                            </p>
                        @endif
                    </div>

                    <div class="grid grid-cols-4 gap-2 shrink-0">
                        <div class="bg-[#F8FAF8] border border-slate-200 rounded-2xl px-3 py-2 text-center min-w-[54px]">
                            <span class="block text-lg sm:text-xl font-black text-slate-800 leading-none" x-text="days">00</span>
                            <span class="text-[9px] font-bold text-slate-400 uppercase">Hari</span>
                        </div>
                        <div class="bg-[#F8FAF8] border border-slate-200 rounded-2xl px-3 py-2 text-center min-w-[54px]">
                            <span class="block text-lg sm:text-xl font-black text-slate-800 leading-none" x-text="hours">00</span>
                            <span class="text-[9px] font-bold text-slate-400 uppercase">Jam</span>
                        </div>
                        <div class="bg-[#F8FAF8] border border-slate-200 rounded-2xl px-3 py-2 text-center min-w-[54px]">
                            <span class="block text-lg sm:text-xl font-black text-slate-800 leading-none" x-text="minutes">00</span>
                            <span class="text-[9px] font-bold text-slate-400 uppercase">Menit</span>
                        </div>
                        <div class="bg-[#F8FAF8] border border-slate-200 rounded-2xl px-3 py-2 text-center min-w-[54px]">
                            <span class="block text-lg sm:text-xl font-black text-slate-800 leading-none" x-text="seconds">00</span>
                            <span class="text-[9px] font-bold text-slate-400 uppercase">Detik</span>
                        </div>
                    </div>
                </div>
            @elseif($event->is_registration_open && $event->registration_closed_at)
                <div class="bg-white border border-slate-200 rounded-2xl px-4 py-3 text-xs font-bold text-slate-700">
                    Batas Pendaftaran: {{ $event->registration_closed_at->translatedFormat('d M Y, H:i') }} WIB
                </div>
            @endif

            @if($event->has_quiz && ($event->quiz_questions_count ?? 0) > 0)
                <div class="flex justify-center">
                    <a href="{{ route('events.quiz', $event->slug) }}"
                       class="inline-flex items-center justify-center gap-2 bg-amber-500 hover:bg-amber-600 text-white font-extrabold text-xs sm:text-sm px-7 py-3 rounded-full shadow-md shadow-amber-500/20 transition active:scale-95">
                        <span>Ikuti Quiz Event ({{ $event->quiz_questions_count }} Soal) →</span>
                    </a>
                </div>
            @endif

        <!-- 2. INFORMASI EVENT LENGKAP & FORMULIR PENDAFTARAN -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

            <!-- Informasi Event Lengkap -->
            <div class="{{ $isInfoOnly ? 'lg:col-span-12' : 'lg:col-span-7' }} bg-white rounded-3xl border border-slate-100 shadow-xs overflow-hidden">
                @if($event->poster)
                    <div class="w-full bg-slate-100 border-b border-slate-100">
                        <img src="{{ $event->poster_url }}" alt="{{ $event->judul }}" class="w-full max-h-[420px] object-cover">
                    </div>
                @endif

                <div class="p-5 sm:p-6 space-y-4">
                    <div>
                        <span class="inline-block text-[10px] font-extrabold uppercase tracking-wider bg-[#EAF5EE] text-[#155E4B] border border-[#D2E6DC] px-2.5 py-0.5 rounded-full">
                            Informasi Event Lengkap
                        </span>
                        <h2 class="text-lg sm:text-xl font-extrabold text-slate-800 mt-2">{{ $event->judul }}</h2>
                        @if($event->pemateri)
                            <p class="text-xs sm:text-sm font-bold text-[#155E4B] mt-1">Pemateri: {{ $event->pemateri }}</p>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 bg-[#F8FAF8] border border-slate-100 rounded-2xl p-3.5 text-xs">
                        <div>
                            <span class="text-slate-400 font-bold block text-[10px] uppercase">Tanggal</span>
                            <span class="font-bold text-slate-700">{{ $event->tanggal ? $event->tanggal->translatedFormat('l, d M Y') : 'Menyesuaikan' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 font-bold block text-[10px] uppercase">Waktu</span>
                            <span class="font-bold text-slate-700">{{ $event->waktu ?: 'Menyesuaikan' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 font-bold block text-[10px] uppercase">Lokasi</span>
                            <span class="font-bold text-slate-700">{{ $event->lokasi ?: 'Masjid / Majelis Al Futuh' }}</span>
                        </div>
                        @if($event->is_registration_open)
                            <div>
                                <span class="text-slate-400 font-bold block text-[10px] uppercase">Peserta Terdaftar</span>
                                <span class="font-bold text-slate-700">
                                    {{ $event->registrations_count }}
                                    @if($event->kuota)
                                        / {{ $event->kuota }} Kuota
                                    @else
                                        Peserta
                                    @endif
                                </span>
                            </div>
                        @endif
                    </div>

                    @if($event->deskripsi)
                        <div class="space-y-1.5">
                            <h3 class="text-xs font-extrabold text-slate-700 uppercase tracking-wider">Deskripsi &amp; Ketentuan</h3>
                            <div class="text-xs sm:text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ $event->deskripsi }}</div>
                        </div>
                    @endif
                </div>
            </div>

            @if(!$isInfoOnly)
            <!-- Formulir Pendaftaran -->
            <div class="lg:col-span-5 bg-white rounded-3xl border border-slate-100 p-5 sm:p-6 shadow-xs space-y-4">
                <div>
                    <h3 class="text-base font-extrabold text-[#155E4B]">Formulir Pendaftaran</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Silakan lengkapi data diri Anda untuk mengikuti event ini.</p>
                </div>

                @if($event->is_registration_expired)
                    <div class="bg-rose-50 border border-rose-200 rounded-2xl p-4 text-xs font-bold text-rose-700 text-center">
                        Pendaftaran telah ditutup pada {{ $event->registration_closed_at->translatedFormat('d M Y, H:i') }} WIB.
                    </div>
                @elseif($event->is_quota_full)
                    <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 text-xs font-bold text-amber-800 text-center">
                        Mohon maaf, kuota pendaftaran untuk event ini sudah penuh.
                    </div>
                @else
                    <div x-show="regClosed" x-cloak class="bg-rose-50 border border-rose-200 rounded-2xl p-4 text-xs font-bold text-rose-700 text-center">
                        Waktu pendaftaran telah berakhir.
                    </div>
                    <form x-show="!regClosed" action="{{ route('events.register.store', $event->slug) }}" method="POST" class="space-y-3.5">
                        @csrf

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required maxlength="150"
                                   placeholder="Masukkan nama lengkap Anda"
                                   class="w-full rounded-2xl border-slate-200 bg-[#F8FAF8] focus:border-[#155E4B] focus:ring-[#155E4B] text-xs sm:text-sm font-semibold">
                            @error('nama_lengkap')
                                <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nomor HP / WhatsApp <span class="text-rose-500">*</span></label>
                            <input type="tel" name="no_hp" value="{{ old('no_hp') }}" required maxlength="30"
                                   placeholder="Contoh: 081234567890"
                                   class="w-full rounded-2xl border-slate-200 bg-[#F8FAF8] focus:border-[#155E4B] focus:ring-[#155E4B] text-xs sm:text-sm font-semibold">
                            @error('no_hp')
                                <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Lengkap <span class="text-rose-500">*</span></label>
                            <textarea name="alamat" rows="3" required maxlength="500"
                                      placeholder="Masukkan alamat domisili lengkap"
                                      class="w-full rounded-2xl border-slate-200 bg-[#F8FAF8] focus:border-[#155E4B] focus:ring-[#155E4B] text-xs sm:text-sm font-medium">{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                                class="w-full bg-[#155E4B] hover:bg-[#0E4436] text-white font-extrabold text-xs sm:text-sm py-3 px-5 rounded-full shadow-sm transition active:scale-95">
                            Daftar Event Sekarang
                        </button>
                    </form>
                @endif
            </div>
            @endif

        </div>
        </div>

    </main>

    <x-public-footer />

    <x-mobile-bottom-nav />

</body>
</html>
