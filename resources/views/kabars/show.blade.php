<x-app-layout>
    <div class="max-w-2xl mx-auto space-y-6">
        <div class="bg-white p-5 md:p-6 rounded-3xl border border-slate-100 shadow-sm space-y-4">
            <!-- Header Artikel -->
            <div class="space-y-2">
                @if($kabar->program)
                    <a href="{{ route('programs.show', $kabar->program->slug) }}" class="inline-block text-[10px] font-bold bg-[#EAF5EE] text-[#155E4B] px-3 py-1 rounded-full border border-[#D2E6DC]">
                        Program: {{ $kabar->program->nama }}
                    </a>
                @endif
                <h1 class="text-xl md:text-2xl font-black text-slate-800 leading-snug">
                    {{ $kabar->judul }}
                </h1>
                <p class="text-[11px] text-slate-400">
                    Dipublikasikan pada {{ $kabar->tanggal->format('d M Y') }} • Oleh <strong class="text-slate-600">{{ $kabar->penulis }}</strong>
                </p>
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
