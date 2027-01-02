<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Buletin Al Futuh - Perpustakaan Digital</title>

    <link rel="icon" type="image/png" href="{{ asset('images/icon-192.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/icon-192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/icon-192.png') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#155E4B">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&family=lora:500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#F7FAFC] text-slate-800 pb-24 md:pb-12 min-h-screen">

    <!-- Top Header -->
    <header class="bg-white sticky top-0 z-40 border-b border-[#E2EEF6]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <a href="{{ route('landing') }}"
                   class="w-9 h-9 rounded-full bg-[#F0F6FA] hover:bg-[#E2EEF6] border border-[#D6E6F2] flex items-center justify-center text-[#2B5B84] shrink-0 transition active:scale-95"
                   aria-label="Kembali ke Beranda">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <h1 class="font-extrabold text-base sm:text-lg text-[#2B5B84] leading-none truncate">Buletin Al Futuh</h1>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <x-tanya-ustadz-notif-bell />
                <span class="hidden sm:inline-flex items-center text-[11px] font-bold bg-[#EAF5EE] text-[#155E4B] border border-[#D2E6DC] px-3 py-1.5 rounded-full">
                    {{ $counts['all'] }} Edisi
                </span>
            </div>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 pt-5 space-y-6">

        <!-- Edisi Terbaru Sorotan (Hero Biblio) -->
        @if($featuredBuletin)
            @php
                $isFeaturedMonthly = $featuredBuletin->periode === 'bulanan';
            @endphp
            <section class="bg-white rounded-3xl border border-[#E2EEF6] overflow-hidden shadow-xs grid grid-cols-1 md:grid-cols-12">
                <div class="md:col-span-4 lg:col-span-3 p-5 flex items-center justify-center bg-gradient-to-br {{ $isFeaturedMonthly ? 'from-[#EFF6FB] to-[#DCEAF5]' : 'from-[#EAF5EE] to-[#D2E6DC]' }}">
                    <a href="{{ route('islami.buletin.show', $featuredBuletin->slug) }}"
                       class="group relative w-40 sm:w-44 md:w-full max-w-[190px] aspect-[3/4] rounded-r-xl rounded-l-sm overflow-hidden shadow-lg transition-transform duration-300 group-hover:-translate-y-1 flex flex-col justify-between {{ $isFeaturedMonthly ? 'bg-[#2B5B84]' : 'bg-[#155E4B]' }} text-white">
                        <!-- Spine Efek Buku -->
                        <span class="absolute inset-y-0 left-0 w-2.5 bg-black/20 pointer-events-none z-10"></span>

                        @if($featuredBuletin->cover_url)
                            <img src="{{ $featuredBuletin->cover_url }}" alt="{{ $featuredBuletin->judul }}" class="w-full h-full object-cover">
                        @else
                            <div class="p-4 pl-5 flex flex-col justify-between h-full">
                                <div class="space-y-1">
                                    <span class="inline-block text-[9px] font-extrabold uppercase tracking-widest bg-white/20 px-2 py-0.5 rounded">
                                        {{ $featuredBuletin->periode_label }}
                                    </span>
                                    @if($featuredBuletin->edisi)
                                        <p class="text-[10px] font-bold text-white/80">{{ $featuredBuletin->edisi }}</p>
                                    @endif
                                </div>
                                <div class="space-y-1.5">
                                    <p class="text-sm font-bold leading-snug line-clamp-4" style="font-family: 'Lora', Georgia, serif;">
                                        {{ $featuredBuletin->judul }}
                                    </p>
                                    <p class="text-[9px] font-semibold text-white/75 truncate">
                                        {{ $featuredBuletin->penulis ?: 'Tim Redaksi Al Futuh' }}
                                    </p>
                                </div>
                            </div>
                        @endif
                    </a>
                </div>

                <div class="md:col-span-8 lg:col-span-9 p-5 sm:p-6 flex flex-col justify-center space-y-3.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-full {{ $isFeaturedMonthly ? 'bg-[#F0F6FA] text-[#2B5B84] border border-[#D6E6F2]' : 'bg-[#EAF5EE] text-[#155E4B] border border-[#D2E6DC]' }}">
                            Edisi Terbaru · {{ $featuredBuletin->periode_label }}
                        </span>
                        @if($featuredBuletin->edisi)
                            <span class="text-[11px] font-bold text-slate-500">{{ $featuredBuletin->edisi }}</span>
                        @endif
                        @if($featuredBuletin->kategori)
                            <span class="text-[11px] font-semibold text-slate-400">· {{ $featuredBuletin->kategori }}</span>
                        @endif
                    </div>

                    <h2 class="text-lg sm:text-2xl font-extrabold text-slate-900 leading-snug">
                        <a href="{{ route('islami.buletin.show', $featuredBuletin->slug) }}" class="hover:text-[#155E4B] transition">
                            {{ $featuredBuletin->judul }}
                        </a>
                    </h2>

                    @if($featuredBuletin->ringkasan)
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed line-clamp-3">{{ $featuredBuletin->ringkasan }}</p>
                    @endif

                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-[11px] font-semibold text-slate-500">
                        <span>{{ $featuredBuletin->penulis ?: 'Tim Redaksi Al Futuh' }}</span>
                        <span>{{ $featuredBuletin->tanggal_terbit?->translatedFormat('d M Y') }}</span>
                        <span>{{ number_format($featuredBuletin->downloads_count, 0, ',', '.') }} unduhan</span>
                    </div>

                    <div class="flex flex-wrap gap-2.5 pt-1">
                        <a href="{{ route('islami.buletin.show', $featuredBuletin->slug) }}"
                           class="inline-flex items-center justify-center gap-1.5 bg-[#155E4B] hover:bg-[#0E4436] text-white font-bold text-xs sm:text-sm px-5 py-2.5 rounded-xl transition active:scale-95">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.5c-2.5-2-6-2.5-9-2v13c3-.5 6.5 0 9 2m0-13c2.5-2 6-2.5 9-2v13c-3-.5-6.5 0-9 2m0-13v13"/>
                            </svg>
                            <span>Baca Sekarang</span>
                        </a>
                        <a href="{{ route('islami.buletin.download', $featuredBuletin->slug) }}"
                           download
                           class="w-10 h-10 inline-flex items-center justify-center bg-white hover:bg-[#F0F6FA] text-[#2B5B84] border border-[#D6E6F2] rounded-xl transition active:scale-95 shrink-0"
                           aria-label="Unduh PDF"
                           title="Unduh PDF">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/>
                            </svg>
                        </a>
                        <button type="button"
                                x-data="{ copied: false }"
                                @click="
                                    const url = @js(route('islami.buletin.show', $featuredBuletin->slug));
                                    const title = @js($featuredBuletin->judul);
                                    if (navigator.share) { navigator.share({ title, url }).catch(() => {}); }
                                    else if (navigator.clipboard) { navigator.clipboard.writeText(url).then(() => { copied = true; setTimeout(() => copied = false, 2000); }); }
                                "
                                class="w-10 h-10 inline-flex items-center justify-center bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 rounded-xl transition active:scale-95 shrink-0"
                                :aria-label="copied ? 'Tautan tersalin' : 'Bagikan Buletin'"
                                :title="copied ? 'Tersalin' : 'Bagikan'">
                            <svg x-show="!copied" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                            </svg>
                            <svg x-show="copied" x-cloak class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true" style="display: none;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </section>
        @endif

        <!-- Pencarian & Filter Rak Biblio -->
        <section class="space-y-3">
            <form action="{{ route('islami.buletin.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2">
                @if($periode !== '')
                    <input type="hidden" name="periode" value="{{ $periode }}">
                @endif
                @if($kategori !== '')
                    <input type="hidden" name="kategori" value="{{ $kategori }}">
                @endif

                <div class="relative flex-1">
                    <input type="text"
                           name="q"
                           value="{{ $search }}"
                           placeholder="Cari judul buletin, edisi, penulis, atau topik..."
                           class="w-full text-xs sm:text-sm pl-9 pr-4 py-2.5 rounded-xl border border-[#D6E6F2] bg-white focus:border-[#2B5B84] focus:ring-[#2B5B84]">
                    <span class="absolute left-3 top-2.5 sm:top-3 text-slate-400 pointer-events-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="11" cy="11" r="6" stroke-width="1.9"/><path d="m16 16 4 4" stroke-width="1.9" stroke-linecap="round"/></svg>
                    </span>
                </div>

                <div class="flex gap-2">
                    <select name="urut" onchange="this.form.submit()"
                            class="text-xs font-semibold text-slate-700 bg-white border border-[#D6E6F2] rounded-xl px-3 py-2.5 pr-8 focus:border-[#2B5B84] focus:ring-[#2B5B84]">
                        <option value="terbaru" {{ $sort === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                        <option value="populer" {{ $sort === 'populer' ? 'selected' : '' }}>Terpopuler</option>
                    </select>
                    <button type="submit" class="bg-[#2B5B84] hover:bg-[#1E4363] text-white font-bold text-xs px-5 py-2.5 rounded-xl transition shrink-0">
                        Cari
                    </button>
                </div>
            </form>

            <!-- Filter Periode & Kategori -->
            <div class="flex gap-2 overflow-x-auto pb-1 scrollbar-none -mx-4 px-4 sm:mx-0 sm:px-0">
                <a href="{{ route('islami.buletin.index', array_filter(['q' => $search, 'urut' => $sort === 'populer' ? 'populer' : null])) }}"
                   class="shrink-0 text-xs font-bold px-3.5 py-2 rounded-full border transition {{ $periode === '' && $kategori === '' ? 'bg-[#2B5B84] text-white border-[#2B5B84]' : 'bg-white text-slate-600 border-[#D6E6F2] hover:bg-[#F0F6FA]' }}">
                    Semua ({{ $counts['all'] }})
                </a>
                <a href="{{ route('islami.buletin.index', array_filter(['periode' => 'pekanan', 'q' => $search, 'urut' => $sort === 'populer' ? 'populer' : null])) }}"
                   class="shrink-0 text-xs font-bold px-3.5 py-2 rounded-full border transition {{ $periode === 'pekanan' ? 'bg-[#155E4B] text-white border-[#155E4B]' : 'bg-white text-slate-600 border-[#D6E6F2] hover:bg-[#EAF5EE]' }}">
                    Pekanan ({{ $counts['pekanan'] }})
                </a>
                <a href="{{ route('islami.buletin.index', array_filter(['periode' => 'bulanan', 'q' => $search, 'urut' => $sort === 'populer' ? 'populer' : null])) }}"
                   class="shrink-0 text-xs font-bold px-3.5 py-2 rounded-full border transition {{ $periode === 'bulanan' ? 'bg-[#2B5B84] text-white border-[#2B5B84]' : 'bg-white text-slate-600 border-[#D6E6F2] hover:bg-[#F0F6FA]' }}">
                    Bulanan ({{ $counts['bulanan'] }})
                </a>

                @foreach($categories as $cat)
                    <a href="{{ route('islami.buletin.index', array_filter(['kategori' => $cat, 'periode' => $periode, 'q' => $search, 'urut' => $sort === 'populer' ? 'populer' : null])) }}"
                       class="shrink-0 text-xs font-bold px-3.5 py-2 rounded-full border transition {{ $kategori === $cat ? 'bg-slate-800 text-white border-slate-800' : 'bg-white text-slate-600 border-[#D6E6F2] hover:bg-slate-50' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>
        </section>

        <!-- Rak Grid Buletin (Ala Biblio Perpustakaan Digital) -->
        <section class="space-y-4">
            @if($buletins->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3.5 sm:gap-5">
                    @foreach($buletins as $item)
                        @php
                            $isMonthly = $item->periode === 'bulanan';
                        @endphp
                        <article class="group bg-white rounded-2xl border border-[#E2EEF6] hover:border-[#BFD5E6] overflow-hidden flex flex-col transition shadow-xs hover:shadow-md">
                            <!-- Sampul Buku 3:4 -->
                            <a href="{{ route('islami.buletin.show', $item->slug) }}"
                               class="relative block aspect-[3/4] w-full overflow-hidden {{ $isMonthly ? 'bg-[#2B5B84]' : 'bg-[#155E4B]' }}">
                                <!-- Efek Spine Buku -->
                                <span class="absolute inset-y-0 left-0 w-2 bg-black/20 pointer-events-none z-10"></span>

                                @if($item->cover_url)
                                    <img src="{{ $item->cover_url }}"
                                         alt="{{ $item->judul }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="h-full p-3.5 pl-4 flex flex-col justify-between text-white">
                                        <div class="space-y-1">
                                            <span class="inline-block text-[9px] font-extrabold uppercase tracking-wider bg-white/20 px-2 py-0.5 rounded">
                                                {{ $item->periode_label }}
                                            </span>
                                            @if($item->edisi)
                                                <p class="text-[10px] font-semibold text-white/80 truncate">{{ $item->edisi }}</p>
                                            @endif
                                        </div>
                                        <div class="space-y-1.5">
                                            <p class="text-[9px] font-bold uppercase tracking-widest text-white/65">Buletin Al Futuh</p>
                                            <h3 class="text-xs sm:text-sm font-bold leading-snug line-clamp-4" style="font-family: 'Lora', Georgia, serif;">
                                                {{ $item->judul }}
                                            </h3>
                                        </div>
                                    </div>
                                @endif

                                <!-- Badge Periode di pojok saat pakai cover gambar -->
                                @if($item->cover_url)
                                    <span class="absolute top-2 right-2 z-10 text-[9px] font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-full text-white {{ $isMonthly ? 'bg-[#2B5B84]/90' : 'bg-[#155E4B]/90' }}">
                                        {{ $item->periode_label }}
                                    </span>
                                @endif
                            </a>

                            <!-- Info & Aksi Bawah Sampul -->
                            <div class="p-3 flex-1 flex flex-col justify-between gap-2.5">
                                <div class="space-y-1">
                                    <a href="{{ route('islami.buletin.show', $item->slug) }}"
                                       class="block text-xs font-extrabold text-slate-900 group-hover:text-[#2B5B84] leading-snug line-clamp-2 transition">
                                        {{ $item->judul }}
                                    </a>
                                    <p class="text-[10px] font-semibold text-slate-500 truncate">
                                        {{ $item->tanggal_terbit?->translatedFormat('d M Y') }}
                                        @if($item->edisi) · {{ $item->edisi }} @endif
                                    </p>
                                </div>

                                <div class="grid grid-cols-2 gap-1.5 pt-2 border-t border-slate-100">
                                    <a href="{{ route('islami.buletin.show', $item->slug) }}"
                                       class="inline-flex items-center justify-center text-[11px] font-bold text-[#155E4B] bg-[#EAF5EE] hover:bg-[#DCEEE5] py-1.5 rounded-lg transition">
                                        Baca
                                    </a>
                                    <a href="{{ route('islami.buletin.download', $item->slug) }}"
                                       download
                                       class="inline-flex items-center justify-center text-[11px] font-bold text-[#2B5B84] bg-[#F0F6FA] hover:bg-[#E2EEF6] py-1.5 rounded-lg transition">
                                        Unduh
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-2xl border border-[#E2EEF6] p-12 text-center space-y-2">
                    <div class="w-12 h-12 rounded-2xl bg-[#F0F6FA] text-[#2B5B84] mx-auto flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.5c-2.5-2-6-2.5-9-2v13c3-.5 6.5 0 9 2m0-13c2.5-2 6-2.5 9-2v13c-3-.5-6.5 0-9 2m0-13v13"/>
                        </svg>
                    </div>
                    <p class="text-sm font-extrabold text-slate-800">Belum Ada Buletin Ditemukan</p>
                    <p class="text-xs text-slate-500">Buletin pekanan dan bulanan Al Futuh akan tampil di rak ini setelah diterbitkan admin.</p>
                </div>
            @endif

            @if(method_exists($buletins, 'hasPages') && $buletins->hasPages())
                <div class="pt-3">{{ $buletins->links() }}</div>
            @endif
        </section>

    </main>

    <x-public-footer />

    <x-islami-bottom-nav />
</body>
</html>
