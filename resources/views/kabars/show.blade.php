<x-app-layout>
    <div class="max-w-2xl mx-auto space-y-6"
         x-data="{
             copied: false,
             async shareArticle() {
                 const shareData = {
                     title: @js($kabar->judul),
                     text: @js($kabar->ringkasan ?: \Illuminate\Support\Str::limit(strip_tags((string) $kabar->konten), 120)),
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
         }">
        <div class="bg-white p-5 md:p-6 rounded-3xl border border-slate-100 shadow-sm space-y-4">
            <!-- Header Artikel -->
            <div class="space-y-2.5">
                @if($kabar->program)
                    <a href="{{ route('programs.show', $kabar->program->slug) }}" class="inline-block text-[10px] font-bold bg-[#EAF5EE] text-[#155E4B] px-3 py-1 rounded-full border border-[#D2E6DC]">
                        Program: {{ $kabar->program->nama }}
                    </a>
                @endif
                <h1 class="text-xl md:text-2xl font-black text-slate-800 leading-snug">
                    {{ $kabar->judul }}
                </h1>
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5 sm:gap-2 pt-0.5">
                    <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1 text-[11px] text-slate-400">
                        <span>Dipublikasikan {{ $kabar->tanggal->translatedFormat('d M Y') }}</span>
                        <span>•</span>
                        <span>Oleh <strong class="text-slate-600">{{ $kabar->penulis }}</strong></span>
                        <span>•</span>
                        <span class="inline-flex items-center gap-1 font-semibold text-slate-500">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                <circle cx="12" cy="12" r="3" stroke-width="1.8"/>
                            </svg>
                            <span>{{ number_format($kabar->views_count ?? 0, 0, ',', '.') }} dibaca</span>
                        </span>
                    </div>

                    <button type="button"
                            @click="shareArticle()"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 text-xs sm:text-[11px] font-bold text-[#2B5B84] bg-[#F0F6FA] hover:bg-[#E2EEF6] border border-[#D6E6F2] px-4 sm:px-3 py-2.5 sm:py-1.5 rounded-xl sm:rounded-full transition active:scale-[0.99] shrink-0">
                        <svg x-show="!copied" class="w-4 h-4 sm:w-3.5 sm:h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                        </svg>
                        <svg x-show="copied" x-cloak class="w-4 h-4 sm:w-3.5 sm:h-3.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true" style="display: none;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span x-text="copied ? 'Tautan Tersalin' : 'Bagikan'">Bagikan</span>
                    </button>
                </div>
            </div>

            <!-- Foto Utama -->
            @if($kabar->foto)
                <div class="w-full rounded-2xl overflow-hidden max-h-96 bg-slate-100">
                    <img src="{{ asset('storage/' . $kabar->foto) }}" alt="{{ $kabar->judul }}" class="w-full h-full object-cover">
                </div>
            @endif

            <!-- Konten Lengkap (Foto 2 & 3 disisipkan setiap setelah 2 paragraf) -->
            @php
                $rawContent = trim((string) $kabar->konten);
                $paragraphs = preg_split("/\r?\n(?:\s*\r?\n)+/", $rawContent) ?: [];
                if (count($paragraphs) <= 1 && str_contains($rawContent, "\n")) {
                    $paragraphs = preg_split("/\r?\n/", $rawContent) ?: [];
                }
                $paragraphs = array_values(array_filter(array_map('trim', $paragraphs), fn ($p) => $p !== ''));
                $articlePhotos = array_values(array_filter([$kabar->foto_2, $kabar->foto_3]));
                $photoIdx = 0;
            @endphp

            <div class="text-xs md:text-sm text-slate-700 leading-relaxed space-y-3.5 pt-2">
                @foreach($paragraphs as $i => $para)
                    <p class="whitespace-pre-line">{{ $para }}</p>

                    @if((($i + 1) % 2 === 0) && isset($articlePhotos[$photoIdx]))
                        <div class="rounded-2xl overflow-hidden bg-slate-100 border border-slate-100 max-h-96 my-2">
                            <img src="{{ asset('storage/' . $articlePhotos[$photoIdx]) }}" alt="{{ $kabar->judul }} - Dokumentasi {{ $photoIdx + 2 }}" class="w-full h-full object-cover">
                        </div>
                        @php $photoIdx++; @endphp
                    @endif
                @endforeach

                @if($photoIdx < count($articlePhotos))
                    @php $remainingPhotos = array_slice($articlePhotos, $photoIdx); @endphp
                    <div class="grid grid-cols-1 {{ count($remainingPhotos) > 1 ? 'sm:grid-cols-2' : '' }} gap-3 pt-1">
                        @foreach($remainingPhotos as $rIdx => $photoPath)
                            <div class="rounded-2xl overflow-hidden bg-slate-100 border border-slate-100 max-h-80">
                                <img src="{{ asset('storage/' . $photoPath) }}" alt="{{ $kabar->judul }} - Dokumentasi {{ $photoIdx + $rIdx + 2 }}" class="w-full h-full object-cover">
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            @if($kabar->program)
                <!-- Ajakan Donasi Terkait -->
                <div class="mt-6 p-4 bg-[#F2F7F4] rounded-2xl border border-[#D2E6DC] flex items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold text-[#155E4B]">Mari terus dukung program ini</p>
                        <p class="text-[11px] text-slate-500">{{ $kabar->program->nama }}</p>
                    </div>
                    <a href="{{ route('donations.create', $kabar->program->slug) }}" class="bg-[#155E4B] hover:bg-[#0E4436] text-white font-bold text-xs px-5 py-2.5 rounded-full transition shadow-sm shrink-0">
                        Donasi Sekarang
                    </a>
                </div>
            @endif
        </div>

        <!-- Artikel Lainnya -->
        @if($otherKabars->isNotEmpty())
            <div class="space-y-3 pt-2">
                <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider px-1">Kabar Lainnya</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    @foreach($otherKabars as $ok)
                        <a href="{{ route('kabars.show', $ok->slug) }}" class="bg-white p-3.5 rounded-2xl border border-slate-100 shadow-sm hover:border-[#155E4B] transition space-y-1 block">
                            <span class="text-[10px] font-bold text-[#155E4B]">{{ $ok->tanggal->format('d M Y') }}</span>
                            <h4 class="font-bold text-xs text-slate-800 line-clamp-2">{{ $ok->judul }}</h4>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
