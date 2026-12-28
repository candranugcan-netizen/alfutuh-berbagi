<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Tanya Ustadz - Al Futuh</title>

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
                <a href="{{ route('landing') }}"
                   class="w-9 h-9 rounded-full bg-[#F0F6FA] hover:bg-[#E2EEF6] border border-[#D6E6F2] flex items-center justify-center text-[#2B5B84] shrink-0 transition active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2B5B84]"
                   aria-label="Kembali ke Beranda">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <h1 class="font-extrabold text-base sm:text-lg text-[#2B5B84] leading-none truncate">Tanya Ustadz</h1>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <x-tanya-ustadz-notif-bell />
                @auth
                    <a href="{{ route('islami.tanya-ustadz.my-questions') }}"
                       class="hidden sm:inline-flex items-center gap-1.5 text-xs font-bold text-[#2B5B84] hover:bg-[#E2EEF6] bg-[#F0F6FA] border border-[#D6E6F2] px-3.5 py-2 rounded-full transition">
                        <span>Pertanyaan Saya</span>
                    </a>
                @endauth
                <a href="{{ route('islami.tanya-ustadz.create') }}"
                   class="inline-flex items-center gap-1.5 text-xs font-bold text-white bg-[#155E4B] hover:bg-[#0E4436] px-3.5 py-2 rounded-full transition active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#155E4B]">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M12 5v14m-7-7h14"/>
                    </svg>
                    <span>Ajukan Pertanyaan</span>
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 pt-5 space-y-5">

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-2xl px-4 py-3 text-xs font-semibold leading-relaxed">
                {{ session('success') }}
            </div>
        @endif

        <!-- Banner Ringkas Privasi & Akses -->
        <section class="bg-[#F0F6FA] border border-[#D6E6F2] rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-start gap-3 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-[#2B5B84] text-white flex items-center justify-center shrink-0 mt-0.5 sm:mt-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"/>
                    </svg>
                </div>
                <div class="space-y-0.5 min-w-0">
                    <p class="text-xs sm:text-sm font-extrabold text-slate-900">Privasi Terjaga &amp; Terkurasi</p>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Identitas penanya selalu ditampilkan secara <strong>anonim</strong>. Seluruh soal jawab dikurasi admin dan dijawab asatidz sebelum tampil publik.
                    </p>
                </div>
            </div>
            @auth
                <a href="{{ route('islami.tanya-ustadz.my-questions') }}"
                   class="sm:hidden inline-flex items-center justify-center text-xs font-bold text-[#2B5B84] bg-white border border-[#D6E6F2] px-3.5 py-2 rounded-xl transition shrink-0">
                    Lihat Riwayat Pertanyaan Saya
                </a>
            @endauth
        </section>

        <!-- Pencarian & Urutkan -->
        <form action="{{ route('islami.tanya-ustadz.index') }}" method="GET" class="space-y-3">
            @if($selectedCategorySlug !== '')
                <input type="hidden" name="kategori" value="{{ $selectedCategorySlug }}">
            @endif

            <div class="flex flex-col sm:flex-row gap-2">
                <div class="relative flex-1">
                    <input type="text"
                           name="q"
                           value="{{ $search }}"
                           placeholder="Cari pertanyaan, kata kunci, atau nama ustadz..."
                           class="w-full text-xs sm:text-sm pl-9 pr-9 py-2.5 rounded-xl border border-[#D6E6F2] bg-white focus:border-[#2B5B84] focus:ring-[#2B5B84]">
                    <span class="absolute left-3 top-2.5 sm:top-3 text-slate-400 pointer-events-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="11" cy="11" r="6" stroke-width="1.9"/><path d="m16 16 4 4" stroke-width="1.9" stroke-linecap="round"/></svg>
                    </span>
                    @if($search !== '')
                        <a href="{{ route('islami.tanya-ustadz.index', array_filter(['kategori' => $selectedCategorySlug, 'urut' => $sort === 'populer' ? 'populer' : null])) }}"
                           class="absolute right-2.5 top-2.5 text-slate-400 hover:text-slate-700"
                           aria-label="Hapus pencarian">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </a>
                    @endif
                </div>

                <div class="flex gap-2">
                    <select name="urut"
                            onchange="this.form.submit()"
                            class="text-xs font-semibold text-slate-700 bg-white border border-[#D6E6F2] rounded-xl px-3 py-2.5 pr-8 focus:border-[#2B5B84] focus:ring-[#2B5B84]">
                        <option value="terbaru" {{ $sort === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                        <option value="populer" {{ $sort === 'populer' ? 'selected' : '' }}>Terpopuler</option>
                    </select>

                    <button type="submit"
                            class="bg-[#2B5B84] hover:bg-[#1E4363] text-white font-bold text-xs px-5 py-2.5 rounded-xl transition shrink-0">
                        Cari
                    </button>
                </div>
            </div>
        </form>

        <!-- Filter Kategori -->
        @if($categories->isNotEmpty())
            <div class="flex gap-2 overflow-x-auto pb-1 scrollbar-none -mx-4 px-4 sm:mx-0 sm:px-0">
                <a href="{{ route('islami.tanya-ustadz.index', array_filter(['q' => $search, 'urut' => $sort === 'populer' ? 'populer' : null])) }}"
                   class="shrink-0 inline-flex items-center gap-1.5 text-xs font-bold px-3.5 py-2 rounded-full border transition {{ $selectedCategorySlug === '' ? 'bg-[#2B5B84] text-white border-[#2B5B84]' : 'bg-white text-slate-600 border-[#D6E6F2] hover:bg-[#F0F6FA]' }}">
                    <span>Semua</span>
                    <span class="text-[10px] px-1.5 py-0.5 rounded-full {{ $selectedCategorySlug === '' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $totalPublished }}</span>
                </a>

                @foreach($categories as $cat)
                    <a href="{{ route('islami.tanya-ustadz.index', array_filter(['kategori' => $cat->slug, 'q' => $search, 'urut' => $sort === 'populer' ? 'populer' : null])) }}"
                       class="shrink-0 inline-flex items-center gap-1.5 text-xs font-bold px-3.5 py-2 rounded-full border transition {{ $selectedCategorySlug === $cat->slug ? 'bg-[#2B5B84] text-white border-[#2B5B84]' : 'bg-white text-slate-600 border-[#D6E6F2] hover:bg-[#F0F6FA]' }}">
                        <span>{{ $cat->nama }}</span>
                        <span class="text-[10px] px-1.5 py-0.5 rounded-full {{ $selectedCategorySlug === $cat->slug ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $cat->published_count }}</span>
                    </a>
                @endforeach
            </div>
        @endif

        <!-- Daftar Soal Jawab -->
        <section class="space-y-3">
            @if($search !== '' || $selectedCategorySlug !== '')
                <div class="flex items-center justify-between gap-2 text-xs text-slate-500">
                    <p>
                        Menampilkan <strong class="text-slate-800">{{ $questions->total() }}</strong> jawaban
                        @if($search !== '')
                            untuk "<strong class="text-slate-800">{{ $search }}</strong>"
                        @endif
                    </p>
                    <a href="{{ route('islami.tanya-ustadz.index') }}" class="font-bold text-[#2B5B84] hover:underline">Reset Filter</a>
                </div>
            @endif

            @forelse($questions as $item)
                <article class="bg-white rounded-2xl border border-[#E2EEF6] hover:border-[#BFD5E6] p-4 sm:p-5 transition space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-[10px] font-extrabold uppercase tracking-wider bg-[#F0F6FA] text-[#2B5B84] border border-[#D6E6F2] px-2.5 py-0.5 rounded-full">
                                {{ $item->category?->nama ?? 'Umum' }}
                            </span>
                            <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-500">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="12" cy="8" r="3.5" stroke-width="1.8"/>
                                    <path d="M5 19c1.5-3.2 4-4.8 7-4.8s5.5 1.6 7 4.8" stroke-width="1.8" stroke-linecap="round"/>
                                </svg>
                                <span>Anonim</span>
                            </span>
                        </div>

                        <span class="text-[11px] font-semibold text-slate-400">
                            {{ ($item->answered_at ?? $item->updated_at)?->translatedFormat('d M Y') }}
                        </span>
                    </div>

                    <a href="{{ route('islami.tanya-ustadz.show', $item->slug) }}" class="block group space-y-1.5">
                        <h2 class="font-extrabold text-sm sm:text-base text-slate-900 group-hover:text-[#2B5B84] transition leading-snug">
                            {{ $item->judul }}
                        </h2>
                        <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed line-clamp-2">
                            {{ \Illuminate\Support\Str::limit(strip_tags((string) $item->jawaban), 180) }}
                        </p>
                    </a>

                    <div class="pt-2.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-[11px]">
                        <div class="flex items-center gap-3 text-slate-500">
                            <span class="font-bold text-[#155E4B]">
                                Dijawab: {{ $item->ustadz_penjawab ?: 'Tim Asatidz Al Futuh' }}
                            </span>
                            <span class="inline-flex items-center gap-1 text-slate-400">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    <circle cx="12" cy="12" r="3" stroke-width="1.8"/>
                                </svg>
                                <span>{{ number_format($item->views_count, 0, ',', '.') }}</span>
                            </span>
                        </div>

                        <a href="{{ route('islami.tanya-ustadz.show', $item->slug) }}"
                           class="inline-flex items-center font-extrabold text-[#2B5B84] hover:underline">
                            <span>Baca Jawaban</span>
                        </a>
                    </div>
                </article>
            @empty
                <div class="bg-white rounded-2xl border border-[#E2EEF6] p-10 text-center space-y-3">
                    <div class="w-12 h-12 rounded-2xl bg-[#F0F6FA] text-[#2B5B84] mx-auto flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                        </svg>
                    </div>
                    <div class="space-y-1">
                        <p class="text-sm font-extrabold text-slate-800">Belum Ada Soal Jawab Ditemukan</p>
                        <p class="text-xs text-slate-500 max-w-sm mx-auto">
                            @if($search !== '' || $selectedCategorySlug !== '')
                                Coba ubah kata kunci pencarian atau pilih kategori lain.
                            @else
                                Pertanyaan yang telah dikurasi dan dijawab ustadz akan tampil di halaman ini.
                            @endif
                        </p>
                    </div>
                    <a href="{{ route('islami.tanya-ustadz.create') }}"
                       class="inline-flex items-center gap-1.5 bg-[#155E4B] hover:bg-[#0E4436] text-white font-bold text-xs px-5 py-2.5 rounded-full transition">
                        <span>Ajukan Pertanyaan Pertama</span>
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
