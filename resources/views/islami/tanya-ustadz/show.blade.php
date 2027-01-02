<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>{{ $question->judul }} - Tanya Ustadz Al Futuh</title>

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
      x-data="{
          copied: false,
          copyLink() {
              const url = window.location.href;
              if (navigator.clipboard && navigator.clipboard.writeText) {
                  navigator.clipboard.writeText(url).then(() => {
                      this.copied = true;
                      setTimeout(() => { this.copied = false; }, 2200);
                  });
              }
          }
      }">

    <!-- Top Header -->
    <header class="bg-white sticky top-0 z-40 border-b border-[#E2EEF6]">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <a href="{{ route('islami.tanya-ustadz.index') }}"
                   class="w-9 h-9 rounded-full bg-[#F0F6FA] hover:bg-[#E2EEF6] border border-[#D6E6F2] flex items-center justify-center text-[#2B5B84] shrink-0 transition active:scale-95"
                   aria-label="Kembali ke Tanya Ustadz">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <h1 class="font-extrabold text-sm sm:text-base text-[#2B5B84] leading-none truncate">Detail Soal Jawab</h1>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <x-tanya-ustadz-notif-bell />
                <button type="button"
                        @click="copyLink()"
                        class="inline-flex items-center gap-1.5 text-xs font-bold text-[#2B5B84] bg-[#F0F6FA] hover:bg-[#E2EEF6] border border-[#D6E6F2] px-3.5 py-2 rounded-full transition shrink-0">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                    </svg>
                    <span x-text="copied ? 'Tersalin!' : 'Bagikan'">Bagikan</span>
                </button>
            </div>
        </div>
    </header>

    <main class="max-w-3xl mx-auto px-4 sm:px-6 pt-5 space-y-5">

        <!-- Kartu Pertanyaan -->
        <article class="bg-white rounded-2xl border border-[#E2EEF6] overflow-hidden">
            <div class="p-5 sm:p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <a href="{{ route('islami.tanya-ustadz.index', array_filter(['kategori' => $question->category?->slug])) }}"
                       class="text-[10px] font-extrabold uppercase tracking-wider bg-[#F0F6FA] text-[#2B5B84] border border-[#D6E6F2] px-2.5 py-1 rounded-full hover:bg-[#E2EEF6] transition">
                        {{ $question->category?->nama ?? 'Umum' }}
                    </a>
                    <div class="flex items-center gap-3 text-[11px] font-semibold text-slate-400">
                        <span>{{ ($question->answered_at ?? $question->updated_at)?->translatedFormat('l, d M Y') }}</span>
                        <span>•</span>
                        <span>{{ number_format($question->views_count, 0, ',', '.') }} dibaca</span>
                    </div>
                </div>

                <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 leading-snug">
                    {{ $question->judul }}
                </h2>

                <!-- Blok Pertanyaan (Anonim) -->
                <div class="bg-[#F7FAFC] border border-[#E2EEF6] rounded-xl p-4 space-y-2">
                    <div class="flex items-center gap-2 text-xs font-extrabold text-slate-700">
                        <span class="w-6 h-6 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="8" r="3.5" stroke-width="2"/>
                                <path d="M5 19c1.5-3.2 4-4.8 7-4.8s5.5 1.6 7 4.8" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <span>Pertanyaan (Penanya: Anonim)</span>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $question->pertanyaan }}</p>
                </div>
            </div>

            <!-- Blok Jawaban Ustadz -->
            <div class="bg-[#F2F7F4] border-t border-[#D2E6DC] p-5 sm:p-6 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-[#155E4B] text-white flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#155E4B]">Jawaban</p>
                            <p class="text-xs sm:text-sm font-extrabold text-slate-900">{{ $question->ustadz_penjawab ?: 'Tim Asatidz Al Futuh' }}</p>
                        </div>
                    </div>
                </div>

                <div class="text-sm text-slate-800 leading-relaxed whitespace-pre-line pt-1">{{ $question->jawaban }}</div>
            </div>
        </article>

        <!-- Ajukan Pertanyaan Lain -->
        <div class="bg-white rounded-2xl border border-[#E2EEF6] p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <p class="text-sm font-extrabold text-slate-900">Masih ada pertanyaan lain?</p>
                <p class="text-xs text-slate-500 mt-0.5">Kirim pertanyaan Anda secara anonim untuk dijawab oleh asatidz kami.</p>
            </div>
            <a href="{{ route('islami.tanya-ustadz.create') }}"
               class="inline-flex items-center justify-center gap-1.5 bg-[#155E4B] hover:bg-[#0E4436] text-white font-bold text-xs px-5 py-2.5 rounded-full transition active:scale-95 shrink-0">
                <span>Ajukan Pertanyaan</span>
            </a>
        </div>

        <!-- Pertanyaan Terkait -->
        @if($relatedQuestions->isNotEmpty())
            <section class="space-y-3">
                <h3 class="text-sm font-extrabold text-slate-900">Pertanyaan Terkait</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach($relatedQuestions as $rel)
                        <a href="{{ route('islami.tanya-ustadz.show', $rel->slug) }}"
                           class="bg-white rounded-2xl border border-[#E2EEF6] hover:border-[#BFD5E6] p-4 space-y-1.5 transition">
                            <span class="text-[10px] font-bold text-[#2B5B84]">{{ $rel->category?->nama ?? 'Umum' }}</span>
                            <h4 class="text-xs sm:text-sm font-extrabold text-slate-900 leading-snug line-clamp-2">{{ $rel->judul }}</h4>
                            <p class="text-[11px] text-slate-500">Dijawab: {{ $rel->ustadz_penjawab ?: 'Tim Asatidz Al Futuh' }}</p>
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
