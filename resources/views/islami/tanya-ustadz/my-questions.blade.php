<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Pertanyaan Saya - Tanya Ustadz Al Futuh</title>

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
                <a href="{{ route('islami.tanya-ustadz.index') }}"
                   class="w-9 h-9 rounded-full bg-[#F0F6FA] hover:bg-[#E2EEF6] border border-[#D6E6F2] flex items-center justify-center text-[#2B5B84] shrink-0 transition active:scale-95"
                   aria-label="Kembali ke Tanya Ustadz">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <h1 class="font-extrabold text-base sm:text-lg text-[#2B5B84] leading-none truncate">Pertanyaan Saya</h1>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <x-tanya-ustadz-notif-bell />
                <a href="{{ route('islami.tanya-ustadz.create') }}"
                   class="inline-flex items-center gap-1.5 text-xs font-bold text-white bg-[#155E4B] hover:bg-[#0E4436] px-3.5 py-2 rounded-full transition shrink-0">
                    <span>Ajukan Baru</span>
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 pt-5 space-y-4">

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-2xl px-4 py-3 text-xs font-semibold leading-relaxed">
                {{ session('success') }}
            </div>
        @endif

        <section class="space-y-3">
            @forelse($questions as $item)
                <article class="bg-white rounded-2xl border border-[#E2EEF6] p-4 sm:p-5 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-[10px] font-extrabold uppercase tracking-wider bg-[#F0F6FA] text-[#2B5B84] border border-[#D6E6F2] px-2.5 py-0.5 rounded-full">
                                {{ $item->category?->nama ?? 'Umum' }}
                            </span>
                            <span class="text-[10px] font-extrabold px-2.5 py-0.5 rounded-full border {{ $item->status_badge_class }}">
                                {{ $item->status_label }}
                            </span>
                        </div>
                        <span class="text-[11px] font-semibold text-slate-400">
                            {{ $item->created_at?->translatedFormat('d M Y, H:i') }}
                        </span>
                    </div>

                    <div class="space-y-1">
                        <h2 class="text-sm sm:text-base font-extrabold text-slate-900 leading-snug">{{ $item->judul }}</h2>
                        <p class="text-xs text-slate-600 leading-relaxed whitespace-pre-line">{{ $item->pertanyaan }}</p>
                    </div>

                    @if($item->catatan_admin)
                        <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-xs text-amber-900 space-y-0.5">
                            <p class="font-extrabold">Catatan Admin:</p>
                            <p>{{ $item->catatan_admin }}</p>
                        </div>
                    @endif

                    @if($item->status === \App\Models\TanyaUstadzQuestion::STATUS_ANSWERED && $item->jawaban)
                        <div class="bg-[#F2F7F4] border border-[#D2E6DC] rounded-xl p-3.5 space-y-2">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="text-[11px] font-extrabold text-[#155E4B]">
                                    Dijawab oleh: {{ $item->ustadz_penjawab ?: 'Tim Asatidz Al Futuh' }}
                                </p>
                                @if($item->is_published)
                                    <a href="{{ route('islami.tanya-ustadz.show', $item->slug) }}"
                                       class="text-[11px] font-extrabold text-[#2B5B84] hover:underline">
                                        Buka di Halaman Publik
                                    </a>
                                @endif
                            </div>
                            <p class="text-xs text-slate-800 leading-relaxed whitespace-pre-line line-clamp-4">{{ $item->jawaban }}</p>
                        </div>
                    @endif
                </article>
            @empty
                <div class="bg-white rounded-2xl border border-[#E2EEF6] p-10 text-center space-y-3">
                    <p class="text-sm font-extrabold text-slate-800">Anda Belum Mengajukan Pertanyaan</p>
                    <p class="text-xs text-slate-500">Pertanyaan yang Anda kirim akan muncul di sini beserta status kurasinya. Identitas Anda tetap anonim di halaman publik.</p>
                    <a href="{{ route('islami.tanya-ustadz.create') }}"
                       class="inline-flex items-center justify-center bg-[#155E4B] hover:bg-[#0E4436] text-white font-bold text-xs px-5 py-2.5 rounded-full transition">
                        Ajukan Pertanyaan Sekarang
                    </a>
                </div>
            @endforelse
        </section>

        @if(method_exists($questions, 'links') && $questions->hasPages())
            <div class="pt-2">{{ $questions->links() }}</div>
        @endif

    </main>

    <x-public-footer />

    <x-islami-bottom-nav />
</body>
</html>
