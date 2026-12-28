<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>{{ $buletin->judul }} - Buletin Al Futuh</title>

    <link rel="icon" type="image/png" href="{{ asset('images/icon-192.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/icon-192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/icon-192.png') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#155E4B">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&family=lora:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased pb-24 md:pb-12 min-h-screen transition-colors duration-200"
      x-data="{
          viewMode: @js(!empty($contentBlocks) ? 'baca' : 'pdf'),
          fontSize: 16,
          theme: 'light',
          copied: false,
          incFont() { this.fontSize = Math.min(22, this.fontSize + 1); },
          decFont() { this.fontSize = Math.max(13, this.fontSize - 1); },
          async shareBuletin() {
              const shareData = {
                  title: @js($buletin->judul),
                  text: @js($buletin->ringkasan ?: ('Buletin ' . $buletin->periode_label . ' Al Futuh: ' . $buletin->judul)),
                  url: window.location.href
              };
              if (navigator.share) {
                  try {
                      await navigator.share(shareData);
                      return;
                  } catch (e) {
                      if (e && e.name === 'AbortError') return;
                  }
              }
              if (navigator.clipboard && navigator.clipboard.writeText) {
                  await navigator.clipboard.writeText(window.location.href);
                  this.copied = true;
                  setTimeout(() => { this.copied = false; }, 2200);
              }
          }
      }"
      :class="theme === 'sepia' ? 'bg-[#F5EFE2] text-[#3B3022]' : 'bg-[#F7FAFC] text-slate-800'">

    <!-- Top Header -->
    <header class="bg-white/95 backdrop-blur-md sticky top-0 z-40 border-b border-[#E2EEF6]">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-2.5">
            <div class="flex items-center gap-2.5 min-w-0">
                <a href="{{ route('islami.buletin.index') }}"
                   class="w-9 h-9 rounded-full bg-[#F0F6FA] hover:bg-[#E2EEF6] border border-[#D6E6F2] flex items-center justify-center text-[#2B5B84] shrink-0 transition active:scale-95"
                   aria-label="Kembali ke Rak Buletin">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <h1 class="font-extrabold text-sm sm:text-base text-[#2B5B84] leading-none truncate">{{ $buletin->judul }}</h1>
            </div>

            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                <x-tanya-ustadz-notif-bell />
                <button type="button"
                        @click="shareBuletin()"
                        class="w-9 h-9 rounded-full bg-[#F0F6FA] hover:bg-[#E2EEF6] border border-[#D6E6F2] text-[#2B5B84] flex items-center justify-center transition active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2B5B84]"
                        :aria-label="copied ? 'Tautan tersalin' : 'Bagikan Buletin'"
                        :title="copied ? 'Tersalin' : 'Bagikan'">
                    <svg x-show="!copied" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                    </svg>
                    <svg x-show="copied" x-cloak class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/>
                    </svg>
                </button>
                <a href="{{ route('islami.buletin.download', $buletin->slug) }}"
                   download
                   class="w-9 h-9 rounded-full bg-[#155E4B] hover:bg-[#0E4436] text-white flex items-center justify-center transition active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#155E4B]"
                   aria-label="Unduh PDF"
                   title="Unduh PDF">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/>
                    </svg>
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 pt-5 space-y-5">

        @if(session('error'))
            <div class="bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl px-4 py-3 text-xs font-semibold">
                {{ session('error') }}
            </div>
        @endif

        <!-- Kontrol Mode Baca & Ukuran Huruf -->
        <div class="bg-white rounded-2xl border border-[#E2EEF6] p-3 flex flex-wrap items-center justify-between gap-2.5">
            <div class="flex items-center gap-1.5">
                @if(!empty($contentBlocks))
                    <button type="button" @click="viewMode = 'baca'"
                            :class="viewMode === 'baca' ? 'bg-[#155E4B] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                            class="text-xs font-bold px-3.5 py-1.5 rounded-xl transition">
                        Mode Baca
                    </button>
                @endif
                @if($buletin->pdf_url)
                    <button type="button" @click="viewMode = 'pdf'"
                            :class="viewMode === 'pdf' ? 'bg-[#2B5B84] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                            class="text-xs font-bold px-3.5 py-1.5 rounded-xl transition">
                        Tampilan PDF
                    </button>
                @endif
            </div>

            <div x-show="viewMode === 'baca'" class="flex items-center gap-1.5">
                <button type="button" @click="decFont()"
                        class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition"
                        aria-label="Perkecil huruf">A-</button>
                <span class="text-[11px] font-bold text-slate-500 w-7 text-center tabular-nums" x-text="fontSize"></span>
                <button type="button" @click="incFont()"
                        class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition"
                        aria-label="Perbesar huruf">A+</button>
                <span class="w-px h-5 bg-slate-200 mx-0.5"></span>
                <button type="button" @click="theme = theme === 'sepia' ? 'light' : 'sepia'"
                        :class="theme === 'sepia' ? 'bg-[#EFE3C8] text-[#5C4626] border-[#D8C5A0]' : 'bg-slate-100 text-slate-700 border-transparent'"
                        class="px-2.5 h-8 rounded-lg border text-[11px] font-bold transition">
                    <span x-text="theme === 'sepia' ? 'Terang' : 'Sepia'"></span>
                </button>
            </div>
        </div>

        <!-- MODE BACA NYAMAN (DESKTOP & PONSEL) -->
        @if(!empty($contentBlocks))
            <article x-show="viewMode === 'baca'"
                     :class="theme === 'sepia' ? 'bg-[#FBF6EB] border-[#E4D5B7] text-[#3B3022]' : 'bg-white border-[#E2EEF6] text-slate-800'"
                     class="rounded-3xl border p-5 sm:p-8 lg:p-10 shadow-xs space-y-5 transition-colors">

                <div class="space-y-2.5 pb-5 border-b" :class="theme === 'sepia' ? 'border-[#E4D5B7]' : 'border-slate-100'">
                    <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold">
                        <span class="px-2.5 py-0.5 rounded-full {{ $buletin->periode === 'bulanan' ? 'bg-[#F0F6FA] text-[#2B5B84] border border-[#D6E6F2]' : 'bg-[#EAF5EE] text-[#155E4B] border border-[#D2E6DC]' }}">
                            Buletin {{ $buletin->periode_label }}
                        </span>
                        @if($buletin->edisi)
                            <span class="opacity-70">{{ $buletin->edisi }}</span>
                        @endif
                        @if($buletin->kategori)
                            <span class="opacity-70">· {{ $buletin->kategori }}</span>
                        @endif
                    </div>

                    <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold leading-snug" style="font-family: 'Lora', Georgia, serif;">
                        {{ $buletin->judul }}
                    </h2>

                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs opacity-75 font-medium">
                        <span>{{ $buletin->penulis ?: 'Tim Redaksi Al Futuh' }}</span>
                        <span>·</span>
                        <span>{{ $buletin->tanggal_terbit?->translatedFormat('l, d F Y') }}</span>
                        <span>·</span>
                        <span>{{ number_format($buletin->views_count, 0, ',', '.') }} dibaca</span>
                        <span>·</span>
                        <span>{{ number_format($buletin->downloads_count, 0, ',', '.') }} diunduh</span>
                    </div>
                </div>

                @if($buletin->ringkasan)
                    <div :class="theme === 'sepia' ? 'bg-[#F2E9D5] border-[#B89452]' : 'bg-[#F2F7F4] border-[#155E4B]'"
                         class="border-l-4 rounded-r-xl px-4 py-3 text-sm italic opacity-90 leading-relaxed"
                         style="font-family: 'Lora', Georgia, serif;">
                        {{ $buletin->ringkasan }}
                    </div>
                @endif

                <div class="space-y-4 leading-relaxed max-w-[70ch]"
                     :style="'font-size: ' + fontSize + 'px; font-family: Lora, Georgia, serif; line-height: 1.85;'">
                    @foreach($contentBlocks as $block)
                        @if($block['type'] === 'heading')
                            <h3 class="font-bold pt-2 text-[1.2em] text-[#155E4B]">{{ $block['text'] }}</h3>
                        @elseif($block['type'] === 'quote')
                            <blockquote :class="theme === 'sepia' ? 'bg-[#F2E9D5] border-[#C9A25B]' : 'bg-slate-50 border-amber-500'"
                                        class="border-l-4 rounded-r-xl px-4 py-3 italic text-[0.95em]">
                                {!! nl2br(e($block['text'])) !!}
                            </blockquote>
                        @elseif($block['type'] === 'bullet')
                            <p class="pl-5 relative">
                                <span class="absolute left-1 font-bold text-[#155E4B]">&bull;</span>
                                {{ $block['text'] }}
                            </p>
                        @else
                            <p>{!! nl2br(e($block['text'])) !!}</p>
                        @endif
                    @endforeach
                </div>

                <div class="pt-5 border-t flex flex-col sm:flex-row sm:items-center justify-between gap-3"
                     :class="theme === 'sepia' ? 'border-[#E4D5B7]' : 'border-slate-100'">
                    <p class="text-xs opacity-70 font-medium">Simpan edisi ini dalam format PDF untuk dibaca kapan saja secara offline.</p>
                    <a href="{{ route('islami.buletin.download', $buletin->slug) }}"
                       download
                       class="inline-flex items-center justify-center gap-1.5 bg-[#155E4B] hover:bg-[#0E4436] text-white font-bold text-xs px-5 py-2.5 rounded-xl transition shrink-0">
                        <span>Unduh PDF Sekarang</span>
                    </a>
                </div>
            </article>
        @endif

        <!-- MODE PRATINJAU PDF -->
        @if($buletin->pdf_url)
            <section x-show="viewMode === 'pdf'" x-cloak class="bg-white rounded-2xl border border-[#E2EEF6] overflow-hidden shadow-xs">
                <div class="p-3 bg-[#F7FAFC] border-b border-[#E2EEF6] flex flex-wrap items-center justify-between gap-2 text-xs">
                    <span class="font-bold text-slate-700">Pratinjau Dokumen PDF</span>
                    <a href="{{ route('islami.buletin.download', $buletin->slug) }}"
                       download
                       class="font-bold text-[#2B5B84] hover:underline">
                        Unduh Langsung PDF
                    </a>
                </div>

                <div class="hidden sm:block bg-slate-200">
                    <iframe src="{{ $buletin->pdf_url }}#toolbar=1"
                            class="w-full h-[78vh] border-0"
                            title="PDF {{ $buletin->judul }}"></iframe>
                </div>

                <!-- Fallback ramah mobile untuk browser ponsel yang tidak merender iframe PDF -->
                <div class="sm:hidden p-6 text-center space-y-3">
                    <div class="w-12 h-12 rounded-2xl bg-[#F0F6FA] text-[#2B5B84] mx-auto flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 21h10a2 2 0 002-2V9l-5-5H7a2 2 0 00-2 2v13a2 2 0 002 2z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14 4v5h5"/>
                        </svg>
                    </div>
                    <p class="text-xs font-bold text-slate-800">{{ $buletin->judul }}</p>
                    <p class="text-[11px] text-slate-500">Untuk kenyamanan membaca PDF di layar ponsel, unduh langsung file PDF atau gunakan Mode Baca.</p>
                    <a href="{{ route('islami.buletin.download', $buletin->slug) }}"
                       download
                       class="inline-flex items-center justify-center w-full bg-[#155E4B] text-white font-bold text-xs py-3 rounded-xl">
                        Unduh PDF Sekarang
                    </a>
                </div>
            </section>
        @endif

        <!-- Buletin Lainnya -->
        @if($relatedBuletins->isNotEmpty())
            <section class="space-y-3 pt-2">
                <h3 class="text-sm font-extrabold text-slate-900">Edisi Buletin Lainnya</h3>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    @foreach($relatedBuletins as $rel)
                        <a href="{{ route('islami.buletin.show', $rel->slug) }}"
                           class="bg-white rounded-2xl border border-[#E2EEF6] hover:border-[#BFD5E6] p-3 space-y-1 transition">
                            <span class="text-[10px] font-bold {{ $rel->periode === 'bulanan' ? 'text-[#2B5B84]' : 'text-[#155E4B]' }}">
                                {{ $rel->periode_label }}
                            </span>
                            <p class="text-xs font-extrabold text-slate-900 leading-snug line-clamp-2">{{ $rel->judul }}</p>
                            <p class="text-[10px] text-slate-500">{{ $rel->tanggal_terbit?->translatedFormat('d M Y') }}</p>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

    </main>

    <x-public-footer />

    <x-islami-bottom-nav />
</body>
</html>
