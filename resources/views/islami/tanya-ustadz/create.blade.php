<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Ajukan Pertanyaan - Tanya Ustadz Al Futuh</title>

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
        <div class="max-w-3xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <a href="{{ route('islami.tanya-ustadz.index') }}"
                   class="w-9 h-9 rounded-full bg-[#F0F6FA] hover:bg-[#E2EEF6] border border-[#D6E6F2] flex items-center justify-center text-[#2B5B84] shrink-0 transition active:scale-95"
                   aria-label="Kembali ke Tanya Ustadz">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <h1 class="font-extrabold text-base sm:text-lg text-[#2B5B84] leading-none truncate">Ajukan Pertanyaan</h1>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <x-tanya-ustadz-notif-bell />
                @auth
                    <a href="{{ route('islami.tanya-ustadz.my-questions') }}"
                       class="text-xs font-bold text-[#2B5B84] bg-[#F0F6FA] hover:bg-[#E2EEF6] border border-[#D6E6F2] px-3.5 py-2 rounded-full transition shrink-0">
                        Riwayat Saya
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="max-w-3xl mx-auto px-4 sm:px-6 pt-5 space-y-5">

        @guest
            <!-- Gate untuk Pengguna yang Belum Mendaftar / Masuk -->
            <section class="bg-white rounded-2xl border border-[#E2EEF6] p-6 sm:p-8 text-center space-y-5">
                <div class="w-14 h-14 rounded-2xl bg-[#F0F6FA] border border-[#D6E6F2] text-[#2B5B84] mx-auto flex items-center justify-center">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>

                <div class="space-y-2 max-w-md mx-auto">
                    <h2 class="text-lg font-extrabold text-slate-900">Masuk atau Daftar Terlebih Dahulu</h2>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Fitur mengajukan pertanyaan ke ustadz khusus untuk pengguna terdaftar agar Anda dapat memantau status kurasi dan jawaban. Jangan khawatir, <strong>identitas Anda tetap tampil anonim</strong> di halaman publik.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-1">
                    <a href="{{ route('register') }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center bg-[#155E4B] hover:bg-[#0E4436] text-white font-bold text-xs sm:text-sm px-6 py-3 rounded-xl transition active:scale-95">
                        Daftar Akun Baru
                    </a>
                    <a href="{{ route('login') }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center bg-white hover:bg-[#F0F6FA] text-[#2B5B84] border border-[#D6E6F2] font-bold text-xs sm:text-sm px-6 py-3 rounded-xl transition active:scale-95">
                        Sudah Punya Akun? Masuk
                    </a>
                </div>
            </section>
        @else
            <!-- Form Pertanyaan dengan Deteksi Pertanyaan Serupa -->
            <div x-data="tanyaUstadzForm({
                    similarUrl: @js(route('islami.tanya-ustadz.similar')),
                    initialJudul: @js(old('judul', '')),
                    initialPertanyaan: @js(old('pertanyaan', '')),
                    initialCategory: @js(old('category_id', ''))
                })"
                class="space-y-4">

                <!-- Info Anonimitas & Kurasi -->
                <div class="bg-[#F0F6FA] border border-[#D6E6F2] rounded-2xl p-4 flex items-start gap-3">
                    <div class="w-8 h-8 rounded-xl bg-[#2B5B84] text-white flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <div class="text-xs text-slate-700 leading-relaxed space-y-1">
                        <p class="font-extrabold text-slate-900">Identitas Anda Dijamin Anonim</p>
                        <p>Nama dan akun Anda tidak akan pernah ditampilkan kepada publik. Setiap pertanyaan dikurasi admin terlebih dahulu, lalu akan tampil di halaman publik setelah dijawab oleh ustadz.</p>
                    </div>
                </div>

                @if($errors->any())
                    <div class="bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl px-4 py-3 text-xs space-y-1">
                        @foreach($errors->all() as $error)
                            <p>• {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('islami.tanya-ustadz.store') }}" method="POST"
                      class="bg-white rounded-2xl border border-[#E2EEF6] p-5 sm:p-6 space-y-4">
                    @csrf

                    <!-- Kategori -->
                    <div class="space-y-1.5">
                        <label for="category_id" class="block text-xs font-extrabold text-slate-800">
                            Kategori Pertanyaan <span class="text-rose-500">*</span>
                        </label>
                        <select id="category_id"
                                name="category_id"
                                x-model="categoryId"
                                @change="scheduleCheck()"
                                required
                                class="w-full text-xs sm:text-sm rounded-xl border border-[#D6E6F2] bg-white focus:border-[#2B5B84] focus:ring-[#2B5B84]">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ (string) old('category_id') === (string) $cat->id ? 'selected' : '' }}>
                                    {{ $cat->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Judul Pertanyaan -->
                    <div class="space-y-1.5">
                        <label for="judul" class="block text-xs font-extrabold text-slate-800">
                            Judul / Ringkasan Pertanyaan <span class="text-rose-500">*</span>
                        </label>
                        <input id="judul"
                               type="text"
                               name="judul"
                               x-model="judul"
                               @input="scheduleCheck()"
                               required
                               maxlength="200"
                               placeholder="Contoh: Hukum shalat tahajud sebelum tidur malam"
                               class="w-full text-xs sm:text-sm rounded-xl border border-[#D6E6F2] bg-white focus:border-[#2B5B84] focus:ring-[#2B5B84]">
                        <p class="text-[11px] text-slate-400">Minimal 8 karakter, buat singkat dan jelas.</p>
                    </div>

                    <!-- Rekomendasi Pertanyaan Serupa (Real-time) -->
                    <div x-show="checking || suggestions.length > 0"
                         x-cloak
                         class="bg-amber-50/90 border border-amber-200 rounded-2xl p-4 space-y-2.5"
                         style="display: none;">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-xs font-extrabold text-amber-900 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Pertanyaan serupa yang sudah pernah dijawab</span>
                            </p>
                            <span x-show="checking" class="text-[10px] font-bold text-amber-700">Mencari...</span>
                        </div>

                        <div x-show="suggestions.length > 0" class="space-y-2">
                            <template x-for="item in suggestions" :key="item.id">
                                <a :href="item.url"
                                   class="block bg-white border border-amber-200/80 hover:border-amber-400 rounded-xl p-3 transition">
                                    <div class="flex items-center justify-between gap-2 mb-1">
                                        <span class="text-[10px] font-bold text-[#2B5B84]" x-text="item.category"></span>
                                        <span class="text-[10px] font-semibold text-emerald-700">Lihat Jawaban</span>
                                    </div>
                                    <p class="text-xs font-extrabold text-slate-900 leading-snug" x-text="item.judul"></p>
                                    <p class="text-[11px] text-slate-600 mt-1 line-clamp-2" x-text="item.snippet"></p>
                                </a>
                            </template>
                            <p class="text-[11px] text-amber-800">Jika pertanyaan Anda berbeda, silakan lanjutkan mengirim form di bawah ini.</p>
                        </div>
                    </div>

                    <!-- Isi Pertanyaan -->
                    <div class="space-y-1.5">
                        <label for="pertanyaan" class="block text-xs font-extrabold text-slate-800">
                            Uraian Pertanyaan <span class="text-rose-500">*</span>
                        </label>
                        <textarea id="pertanyaan"
                                  name="pertanyaan"
                                  rows="6"
                                  x-model="pertanyaan"
                                  @input="scheduleCheck()"
                                  required
                                  maxlength="3000"
                                  placeholder="Tuliskan pertanyaan Anda dengan jelas beserta konteks yang diperlukan agar ustadz dapat menjawab dengan tepat..."
                                  class="w-full text-xs sm:text-sm rounded-xl border border-[#D6E6F2] bg-white focus:border-[#2B5B84] focus:ring-[#2B5B84]"></textarea>
                        <div class="flex items-center justify-between text-[11px] text-slate-400">
                            <span>Minimal 20 karakter.</span>
                            <span x-text="pertanyaan.length + ' / 3000'">0 / 3000</span>
                        </div>
                    </div>

                    <div class="pt-2 flex flex-col sm:flex-row gap-2.5">
                        <button type="submit"
                                class="flex-1 bg-[#155E4B] hover:bg-[#0E4436] text-white font-bold text-xs sm:text-sm px-6 py-3 rounded-xl transition active:scale-[0.99]">
                            Kirim Pertanyaan (Anonim)
                        </button>
                        <a href="{{ route('islami.tanya-ustadz.index') }}"
                           class="inline-flex items-center justify-center bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 font-semibold text-xs sm:text-sm px-5 py-3 rounded-xl transition">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        @endguest

    </main>

    <x-public-footer />

    <x-islami-bottom-nav />

    @auth
        <script>
            function tanyaUstadzForm(config) {
                return {
                    judul: config.initialJudul || '',
                    pertanyaan: config.initialPertanyaan || '',
                    categoryId: config.initialCategory || '',
                    suggestions: [],
                    checking: false,
                    timer: null,
                    abortController: null,

                    scheduleCheck() {
                        clearTimeout(this.timer);
                        const combined = (this.judul + ' ' + this.pertanyaan).trim();
                        if (combined.length < 6) {
                            this.suggestions = [];
                            this.checking = false;
                            return;
                        }
                        this.timer = setTimeout(() => {
                            this.fetchSimilar();
                        }, 450);
                    },

                    async fetchSimilar() {
                        if (this.abortController) {
                            this.abortController.abort();
                        }
                        this.abortController = new AbortController();
                        this.checking = true;

                        try {
                            const params = new URLSearchParams({
                                judul: this.judul,
                                pertanyaan: this.pertanyaan,
                                category_id: this.categoryId || ''
                            });
                            const res = await fetch(config.similarUrl + '?' + params.toString(), {
                                headers: { 'Accept': 'application/json' },
                                signal: this.abortController.signal
                            });
                            if (!res.ok) return;
                            const data = await res.json();
                            this.suggestions = Array.isArray(data.items) ? data.items : [];
                        } catch (e) {
                            if (e.name !== 'AbortError') {
                                this.suggestions = [];
                            }
                        } finally {
                            this.checking = false;
                        }
                    }
                };
            }
        </script>
    @endauth
</body>
</html>
