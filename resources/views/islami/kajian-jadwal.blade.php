<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Daftar Jadwal Kajian - Al Futuh</title>

    <link rel="icon" type="image/png" href="{{ asset('images/icon-192.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/icon-192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/icon-192.png') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#2B5B84">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&family=manrope:500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#F7FAFC] text-slate-800 pb-24 md:pb-12 min-h-screen">

    <!-- Top Header -->
    <header class="bg-white sticky top-0 z-40 border-b border-[#E2EEF6]">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <a href="{{ route('islami.kajian.index') }}"
                   class="w-9 h-9 rounded-full bg-[#F0F6FA] hover:bg-[#E2EEF6] border border-[#D6E6F2] flex items-center justify-center text-[#2B5B84] shrink-0 transition active:scale-95"
                   aria-label="Kembali ke Halaman Kajian">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <h1 class="font-extrabold text-base sm:text-lg text-[#2B5B84] leading-none truncate">Daftar Jadwal Kajian</h1>
            </div>

            <a href="{{ route('islami.kajian.index') }}"
               class="inline-flex items-center gap-1 text-xs font-bold text-[#2B5B84] hover:bg-[#E2EEF6] bg-[#F0F6FA] border border-[#D6E6F2] px-3.5 py-1.5 rounded-full transition shrink-0">
                <span>Galeri Kajian</span>
            </a>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 pt-5 space-y-5">

        <!-- Search -->
        <form action="{{ route('islami.kajian.jadwal') }}" method="GET" class="flex gap-2">
            <div class="relative flex-1">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul kajian, pemateri, atau lokasi..."
                       class="w-full text-xs pl-9 pr-4 py-2.5 rounded-full border border-[#D6E6F2] bg-white focus:border-[#2B5B84] focus:ring-[#2B5B84]">
                <span class="absolute left-3 top-2.5 text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="11" cy="11" r="6" stroke-width="1.8"/><path d="m16 16 4 4" stroke-width="1.8" stroke-linecap="round"/></svg>
                </span>
            </div>
            <button type="submit" class="bg-[#2B5B84] hover:bg-[#1E4363] text-white font-bold text-xs px-5 py-2.5 rounded-full transition shrink-0">
                Cari
            </button>
        </form>

        <!-- Daftar Jadwal Kajian -->
        <section class="space-y-3">
            @forelse($jadwalKajians as $item)
                <article class="bg-white rounded-2xl border border-[#E2EEF6] p-4 sm:p-5 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider bg-[#F0F6FA] text-[#2B5B84] border border-[#D6E6F2] px-2.5 py-0.5 rounded-full">
                            Jadwal Kajian
                        </span>
                        @if($item->tanggal)
                            <span class="text-[11px] font-bold text-slate-500">
                                {{ $item->tanggal->translatedFormat('l, d M Y') }}
                            </span>
                        @endif
                    </div>

                    <div>
                        <h2 class="font-extrabold text-sm sm:text-base text-slate-900">{{ $item->judul }}</h2>
                        @if($item->pemateri)
                            <p class="text-xs font-bold text-[#155E4B] mt-1">Pemateri: {{ $item->pemateri }}</p>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-slate-600 bg-[#F7FAFC] p-3 rounded-xl border border-[#E2EEF6]">
                        <div class="flex items-center gap-2">
                            <span class="text-slate-500 font-bold">Waktu:</span>
                            <span class="font-semibold text-slate-800">{{ $item->waktu ?: 'Menyesuaikan jadwal' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-slate-500 font-bold">Lokasi:</span>
                            <span class="font-semibold text-slate-800">{{ $item->lokasi ?: 'Majelis Al Futuh' }}</span>
                        </div>
                    </div>

                    @if($item->rangkuman)
                        <p class="text-xs text-slate-600 leading-relaxed">{{ $item->rangkuman }}</p>
                    @endif

                    @if($item->link_media)
                        <div class="pt-1">
                            <a href="{{ $item->link_media }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-1.5 bg-[#2B5B84] hover:bg-[#1E4363] text-white font-bold text-xs px-4 py-2 rounded-xl transition active:scale-95">
                                <span>Buka Tautan / Live</span>
                            </a>
                        </div>
                    @endif
                </article>
            @empty
                <div class="bg-white rounded-2xl border border-[#E2EEF6] p-10 text-center space-y-2">
                    <p class="text-sm font-extrabold text-slate-700">Belum Ada Jadwal Kajian</p>
                    <p class="text-xs text-slate-500">Jadwal kajian akan tampil di sini setelah ditambahkan oleh admin.</p>
                </div>
            @endforelse
        </section>

        @if(method_exists($jadwalKajians, 'links'))
            <div class="pt-2">{{ $jadwalKajians->links() }}</div>
        @endif

    </main>

    <x-public-footer />

    <x-islami-bottom-nav />
</body>
</html>
