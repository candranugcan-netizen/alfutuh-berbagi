<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-slate-800 leading-tight">Kelola Buletin Al Futuh</h2>
            </div>
            <a href="{{ route('islami.buletin.index') }}"
               class="inline-flex items-center gap-1.5 text-xs font-bold bg-[#F0F6FA] hover:bg-[#E2EEF6] text-[#2B5B84] border border-[#D6E6F2] px-4 py-2 rounded-full transition self-start sm:self-auto">
                <span>Lihat Rak Buletin</span>
            </a>
        </div>
    </x-slot>

    <div class="space-y-5"
         x-data="{
             activeTab: @js($activeTab),
             previewEdisiUrl: @js(route('admin.buletin.preview-edition')),
             defaultEdisiMap: @js($defaultEdisi ?? ['pekanan' => 'Edisi #01', 'bulanan' => 'Edisi #01']),
             tplPeriode: @js(old('periode', 'pekanan')),
             tplTanggal: @js(old('tanggal_terbit', $defaultTanggal ?? date('Y-m-d'))),
             tplEdisi: @js(old('edisi', $defaultEdisi['pekanan'] ?? 'Edisi #01')),
             upPeriode: @js(old('periode', 'pekanan')),
             upTanggal: @js(old('tanggal_terbit', $defaultTanggal ?? date('Y-m-d'))),
             upEdisi: @js(old('edisi', $defaultEdisi['pekanan'] ?? 'Edisi #01')),
             async refreshEdisi(mode) {
                 const periode = mode === 'upload' ? this.upPeriode : this.tplPeriode;
                 const tanggal = mode === 'upload' ? this.upTanggal : this.tplTanggal;
                 try {
                     const params = new URLSearchParams({ periode, tanggal });
                     const res = await fetch(this.previewEdisiUrl + '?' + params.toString(), {
                         headers: { 'Accept': 'application/json' }
                     });
                     if (!res.ok) return;
                     const data = await res.json();
                     if (data.edisi) {
                         if (mode === 'upload') {
                             this.upEdisi = data.edisi;
                         } else {
                             this.tplEdisi = data.edisi;
                         }
                     }
                 } catch (e) {}
             },
             editModal: false,
             editUrl: '',
             editData: {
                 judul: '',
                 edisi: '',
                 periode: 'pekanan',
                 tanggal_terbit: '',
                 penulis: '',
                 kategori: '',
                 ringkasan: '',
                 konten: '',
                 is_published: true,
                 regenerate_pdf: false
             },
             openEdit(item, url) {
                 this.editUrl = url;
                 this.editData = {
                     judul: item.judul || '',
                     edisi: item.edisi || '',
                     periode: item.periode || 'pekanan',
                     tanggal_terbit: item.tanggal_terbit ? item.tanggal_terbit.slice(0, 10) : '',
                     penulis: item.penulis || '',
                     kategori: item.kategori || '',
                     ringkasan: item.ringkasan || '',
                     konten: item.konten || '',
                     is_published: Boolean(item.is_published),
                     regenerate_pdf: false
                 };
                 this.editModal = true;
             }
         }">

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-xs font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl text-xs space-y-1">
                @foreach($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if(!$tableReady)
            <div class="bg-amber-50 border border-amber-200 text-amber-900 rounded-2xl p-5 text-xs space-y-2">
                <p class="font-extrabold">Tabel Buletin belum tersedia di database.</p>
                <p>Jalankan migrasi terlebih dahulu (<code>php artisan migrate</code> atau <code>/migrasi-aman-12345</code>).</p>
            </div>
        @endif

        <!-- Ringkasan Statistik -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-3">
            <div class="bg-white rounded-2xl border border-slate-100 p-3.5 shadow-xs">
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Total Buletin</p>
                <p class="text-xl font-black text-slate-900 mt-0.5">{{ $stats['all'] }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-100 p-3.5 shadow-xs">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#155E4B]">Pekanan</p>
                <p class="text-xl font-black text-[#155E4B] mt-0.5">{{ $stats['pekanan'] }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-100 p-3.5 shadow-xs">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#2B5B84]">Bulanan</p>
                <p class="text-xl font-black text-[#2B5B84] mt-0.5">{{ $stats['bulanan'] }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-100 p-3.5 shadow-xs">
                <p class="text-[10px] font-bold uppercase tracking-wider text-amber-700">Total Unduhan</p>
                <p class="text-xl font-black text-slate-900 mt-0.5">{{ number_format($stats['downloads'], 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Tabs: Daftar, Upload PDF Manual, Template PDF (Ketik/Copas) -->
        <div class="grid grid-cols-3 gap-1.5 bg-white p-1.5 rounded-2xl border border-slate-100 shadow-xs">
            <a href="{{ route('admin.buletin.index', ['tab' => 'daftar']) }}"
               class="py-2.5 px-2 rounded-xl text-xs text-center transition {{ $activeTab === 'daftar' ? 'bg-[#2B5B84] text-white font-extrabold shadow-xs' : 'text-slate-600 hover:bg-slate-50 font-bold' }}">
                Daftar Buletin
            </a>
            <a href="{{ route('admin.buletin.index', ['tab' => 'template']) }}"
               class="py-2.5 px-2 rounded-xl text-xs text-center transition {{ $activeTab === 'template' ? 'bg-[#155E4B] text-white font-extrabold shadow-xs' : 'text-slate-600 hover:bg-slate-50 font-bold' }}">
                Template PDF
            </a>
            <a href="{{ route('admin.buletin.index', ['tab' => 'upload']) }}"
               class="py-2.5 px-2 rounded-xl text-xs text-center transition {{ $activeTab === 'upload' ? 'bg-[#2B5B84] text-white font-extrabold shadow-xs' : 'text-slate-600 hover:bg-slate-50 font-bold' }}">
                Upload PDF
            </a>
        </div>

        @if($activeTab === 'daftar')
            <!-- Filter -->
            <form action="{{ route('admin.buletin.index') }}" method="GET"
                  class="bg-white rounded-2xl border border-slate-100 p-3.5 shadow-xs flex flex-col sm:flex-row gap-2.5">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul, edisi, atau penulis..."
                       class="flex-1 text-xs rounded-xl border border-slate-200 focus:border-[#2B5B84] focus:ring-[#2B5B84]">
                <select name="periode" class="text-xs rounded-xl border border-slate-200 focus:border-[#2B5B84] focus:ring-[#2B5B84]">
                    <option value="">Semua Periode</option>
                    <option value="pekanan" {{ $periode === 'pekanan' ? 'selected' : '' }}>Pekanan</option>
                    <option value="bulanan" {{ $periode === 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                </select>
                <button type="submit" class="bg-[#2B5B84] hover:bg-[#1E4363] text-white font-bold text-xs px-5 py-2.5 rounded-xl transition shrink-0">
                    Filter
                </button>
            </form>

            <!-- Daftar Buletin -->
            <div class="space-y-3">
                @forelse($buletins as $item)
                    @php
                        $payload = [
                            'judul' => $item->judul,
                            'edisi' => $item->edisi,
                            'periode' => $item->periode,
                            'tanggal_terbit' => $item->tanggal_terbit?->toDateString(),
                            'penulis' => $item->penulis,
                            'kategori' => $item->kategori,
                            'ringkasan' => $item->ringkasan,
                            'konten' => $item->konten,
                            'is_published' => (bool) $item->is_published,
                        ];
                    @endphp
                    <article class="bg-white rounded-2xl border border-slate-100 p-4 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3.5">
                        <div class="flex items-start gap-3.5 min-w-0">
                            <div class="w-14 h-[74px] rounded-lg overflow-hidden shrink-0 flex items-center justify-center text-white text-[9px] font-bold text-center p-1 {{ $item->periode === 'bulanan' ? 'bg-[#2B5B84]' : 'bg-[#155E4B]' }}">
                                @if($item->cover_url)
                                    <img src="{{ $item->cover_url }}" alt="{{ $item->judul }}" class="w-full h-full object-cover">
                                @else
                                    <span>{{ strtoupper($item->periode_label) }}</span>
                                @endif
                            </div>

                            <div class="min-w-0 space-y-1">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="text-[10px] font-extrabold px-2 py-0.5 rounded-full {{ $item->periode === 'bulanan' ? 'bg-[#F0F6FA] text-[#2B5B84]' : 'bg-[#EAF5EE] text-[#155E4B]' }}">
                                        {{ $item->periode_label }}
                                    </span>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $item->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $item->is_published ? 'Terbit' : 'Draf' }}
                                    </span>
                                    <span class="text-[10px] font-semibold text-slate-400">
                                        {{ $item->sumber === 'template' ? 'Template PDF' : 'Upload Manual' }}
                                    </span>
                                </div>
                                <h3 class="text-sm font-extrabold text-slate-900 truncate">{{ $item->judul }}</h3>
                                <p class="text-[11px] text-slate-500">
                                    {{ $item->tanggal_terbit?->translatedFormat('d M Y') }}
                                    @if($item->edisi) · {{ $item->edisi }} @endif
                                    · {{ number_format($item->views_count, 0, ',', '.') }} dibaca
                                    · {{ number_format($item->downloads_count, 0, ',', '.') }} unduhan
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <a href="{{ route('admin.buletin.download', $item->id) }}"
                               download
                               class="text-xs font-bold text-[#2B5B84] bg-[#F0F6FA] hover:bg-[#E2EEF6] px-3 py-1.5 rounded-lg transition">
                                Unduh PDF
                            </a>
                            <button type="button"
                                    @click="openEdit(@js($payload), @js(route('admin.buletin.update', $item->id)))"
                                    class="text-xs font-bold text-white bg-[#155E4B] hover:bg-[#0E4436] px-3 py-1.5 rounded-lg transition">
                                Edit
                            </button>
                            <form action="{{ route('admin.buletin.destroy', $item->id) }}" method="POST"
                                  onsubmit="return confirm('Hapus buletin ini beserta file PDF-nya?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-lg transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="bg-white rounded-2xl border border-slate-100 p-10 text-center text-xs text-slate-500">
                        Belum ada buletin. Gunakan tab <strong>Template PDF</strong> untuk mengetik/copas langsung ke PDF atau <strong>Upload PDF</strong> untuk unggah file manual.
                    </div>
                @endforelse
            </div>

            @if(is_object($buletins) && method_exists($buletins, 'links') && $buletins->hasPages())
                <div class="pt-2">{{ $buletins->links() }}</div>
            @endif

        @elseif($activeTab === 'template')
            <!-- Form Buat Buletin Otomatis dari Template PDF (Ketik / Copas Teks) -->
            <form action="{{ route('admin.buletin.template.store') }}" method="POST" enctype="multipart/form-data"
                  data-upload-progress="true"
                  class="bg-white rounded-2xl border border-slate-100 p-5 sm:p-6 shadow-xs space-y-4">
                @csrf

                <div class="bg-[#EAF5EE] border border-[#D2E6DC] rounded-xl p-3.5 text-xs text-[#155E4B] space-y-1">
                    <p class="font-extrabold">Template PDF Otomatis Buletin Al Futuh</p>
                    <p>Cukup ketik atau tempel (copy-paste) naskah di bawah ini. Sistem akan menata otomatis ke template PDF A4 siap baca dan siap unduh.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="space-y-1 sm:col-span-2">
                        <label class="text-xs font-extrabold text-slate-700">Judul Buletin *</label>
                        <input type="text" name="judul" value="{{ old('judul') }}" required maxlength="255"
                               placeholder="Contoh: Menjaga Keikhlasan dalam Beramal"
                               class="w-full text-xs sm:text-sm rounded-xl border border-slate-200 focus:border-[#155E4B] focus:ring-[#155E4B]">
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-extrabold text-slate-700">Periode *</label>
                        <select name="periode" x-model="tplPeriode" @change="refreshEdisi('template')" required class="w-full text-xs rounded-xl border border-slate-200 focus:border-[#155E4B] focus:ring-[#155E4B]">
                            <option value="pekanan">Buletin Pekanan</option>
                            <option value="bulanan">Buletin Bulanan</option>
                        </select>
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-extrabold text-slate-700">Tanggal Terbit *</label>
                        <input type="date" name="tanggal_terbit" x-model="tplTanggal" @change="refreshEdisi('template')" required
                               class="w-full text-xs rounded-xl border border-slate-200 focus:border-[#155E4B] focus:ring-[#155E4B]">
                    </div>

                    <div class="space-y-1">
                        <div class="flex items-center justify-between gap-2">
                            <label class="text-xs font-extrabold text-slate-700">Edisi (Otomatis)</label>
                            <button type="button" @click="refreshEdisi('template')" class="text-[10px] font-bold text-[#2B5B84] hover:underline">Reset Otomatis</button>
                        </div>
                        <input type="text" name="edisi" x-model="tplEdisi" maxlength="100"
                               placeholder="Otomatis: Edisi #01 · Bulan Tahun M / H"
                               class="w-full text-xs rounded-xl border border-slate-200 focus:border-[#155E4B] focus:ring-[#155E4B]">
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-extrabold text-slate-700">Kategori</label>
                        <input type="text" name="kategori" value="{{ old('kategori') }}" maxlength="100"
                               placeholder="Contoh: Tazkiyatun Nafs, Fiqih, Aqidah"
                               class="w-full text-xs rounded-xl border border-slate-200 focus:border-[#155E4B] focus:ring-[#155E4B]">
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-extrabold text-slate-700">Penulis / Redaksi</label>
                        <input type="text" name="penulis" value="{{ old('penulis') }}" maxlength="150"
                               placeholder="Contoh: Tim Redaksi Al Futuh"
                               class="w-full text-xs rounded-xl border border-slate-200 focus:border-[#155E4B] focus:ring-[#155E4B]">
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-extrabold text-slate-700">Sampul Cover (Opsional, WebP)</label>
                        <input type="file" name="cover_image" accept="image/jpeg,image/png,image/webp"
                               class="w-full text-xs rounded-xl border border-slate-200 bg-white file:mr-3 file:py-2 file:px-3 file:border-0 file:bg-[#F0F6FA] file:text-[#2B5B84] file:font-bold">
                    </div>

                    <div class="space-y-1 sm:col-span-2">
                        <label class="text-xs font-extrabold text-slate-700">Ringkasan / Pengantar Singkat</label>
                        <textarea name="ringkasan" rows="2" maxlength="1000"
                                  placeholder="Tampil sebagai kotak pengantar di bagian atas buletin PDF dan halaman rak..."
                                  class="w-full text-xs rounded-xl border border-slate-200 focus:border-[#155E4B] focus:ring-[#155E4B]">{{ old('ringkasan') }}</textarea>
                    </div>

                    <div class="space-y-1.5 sm:col-span-2">
                        <label class="text-xs font-extrabold text-slate-700">Isi Naskah Buletin (Ketik atau Copy-Paste) *</label>
                        <textarea name="konten" rows="14" required
                                  placeholder="Ketik atau tempel naskah buletin di sini...

Gunakan baris kosong untuk memisahkan paragraf.
## Subjudul untuk membuat judul bagian
> Kutipan ayat atau hadits untuk tampilan kotak kutipan
- Poin pertama untuk daftar bullet"
                                  class="w-full text-xs sm:text-sm leading-relaxed rounded-xl border border-slate-200 focus:border-[#155E4B] focus:ring-[#155E4B] font-serif">{{ old('konten') }}</textarea>
                        <p class="text-[11px] text-slate-500">
                            Format otomatis: <code>## Subjudul</code>, <code>&gt; Kutipan</code>, <code>- Daftar poin</code>, dan baris kosong antar paragraf.
                        </p>
                    </div>
                </div>

                <label class="flex items-center gap-2 cursor-pointer select-none">
                    <input type="checkbox" name="is_published" value="1" checked
                           class="w-4 h-4 rounded border-slate-300 text-[#155E4B] focus:ring-[#155E4B]">
                    <span class="text-xs font-bold text-slate-700">Langsung terbitkan di halaman publik Buletin</span>
                </label>

                <div class="flex flex-col sm:flex-row gap-2.5 pt-2 border-t border-slate-100">
                    <button type="submit"
                            class="flex-1 bg-[#155E4B] hover:bg-[#0E4436] text-white font-bold text-xs sm:text-sm py-3 px-5 rounded-xl transition">
                        Generate &amp; Unggah ke Rak Buletin
                    </button>
                    <button type="submit"
                            formaction="{{ route('admin.buletin.template.download') }}"
                            class="sm:w-auto inline-flex items-center justify-center bg-[#F0F6FA] hover:bg-[#E2EEF6] text-[#2B5B84] border border-[#D6E6F2] font-bold text-xs sm:text-sm py-3 px-5 rounded-xl transition">
                        Unduh PDF Template Saja
                    </button>
                </div>
            </form>

        @else
            <!-- Form Upload PDF Buletin Manual -->
            <form action="{{ route('admin.buletin.upload.store') }}" method="POST" enctype="multipart/form-data"
                  data-upload-progress="true"
                  class="bg-white rounded-2xl border border-slate-100 p-5 sm:p-6 shadow-xs space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="space-y-1 sm:col-span-2">
                        <label class="text-xs font-extrabold text-slate-700">Judul Buletin *</label>
                        <input type="text" name="judul" value="{{ old('judul') }}" required maxlength="255"
                               placeholder="Contoh: Buletin Al Futuh Edisi Jum'at Berkah"
                               class="w-full text-xs sm:text-sm rounded-xl border border-slate-200 focus:border-[#2B5B84] focus:ring-[#2B5B84]">
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-extrabold text-slate-700">Periode *</label>
                        <select name="periode" x-model="upPeriode" @change="refreshEdisi('upload')" required class="w-full text-xs rounded-xl border border-slate-200 focus:border-[#2B5B84] focus:ring-[#2B5B84]">
                            <option value="pekanan">Buletin Pekanan</option>
                            <option value="bulanan">Buletin Bulanan</option>
                        </select>
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-extrabold text-slate-700">Tanggal Terbit *</label>
                        <input type="date" name="tanggal_terbit" x-model="upTanggal" @change="refreshEdisi('upload')" required
                               class="w-full text-xs rounded-xl border border-slate-200 focus:border-[#2B5B84] focus:ring-[#2B5B84]">
                    </div>

                    <div class="space-y-1">
                        <div class="flex items-center justify-between gap-2">
                            <label class="text-xs font-extrabold text-slate-700">Edisi (Otomatis)</label>
                            <button type="button" @click="refreshEdisi('upload')" class="text-[10px] font-bold text-[#2B5B84] hover:underline">Reset Otomatis</button>
                        </div>
                        <input type="text" name="edisi" x-model="upEdisi" maxlength="100"
                               placeholder="Otomatis: Edisi #01 · Bulan Tahun M / H"
                               class="w-full text-xs rounded-xl border border-slate-200 focus:border-[#2B5B84] focus:ring-[#2B5B84]">
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-extrabold text-slate-700">Kategori</label>
                        <input type="text" name="kategori" value="{{ old('kategori') }}" maxlength="100"
                               placeholder="Contoh: Fiqih, Akhlak, Dakwah"
                               class="w-full text-xs rounded-xl border border-slate-200 focus:border-[#2B5B84] focus:ring-[#2B5B84]">
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-extrabold text-slate-700">Penulis / Redaksi</label>
                        <input type="text" name="penulis" value="{{ old('penulis') }}" maxlength="150"
                               placeholder="Contoh: Tim Redaksi Al Futuh"
                               class="w-full text-xs rounded-xl border border-slate-200 focus:border-[#2B5B84] focus:ring-[#2B5B84]">
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-extrabold text-slate-700">Sampul Cover (Opsional, WebP)</label>
                        <input type="file" name="cover_image" accept="image/jpeg,image/png,image/webp"
                               class="w-full text-xs rounded-xl border border-slate-200 bg-white file:mr-3 file:py-2 file:px-3 file:border-0 file:bg-[#F0F6FA] file:text-[#2B5B84] file:font-bold">
                    </div>

                    <div class="space-y-1 sm:col-span-2">
                        <label class="text-xs font-extrabold text-slate-700">File PDF Buletin (Maks. 20 MB) *</label>
                        <input type="file" name="file_pdf" accept="application/pdf" required
                               class="w-full text-xs rounded-xl border border-slate-200 bg-white file:mr-3 file:py-2.5 file:px-4 file:border-0 file:bg-[#2B5B84] file:text-white file:font-bold">
                    </div>

                    <div class="space-y-1 sm:col-span-2">
                        <label class="text-xs font-extrabold text-slate-700">Ringkasan Singkat</label>
                        <textarea name="ringkasan" rows="2" maxlength="1000"
                                  class="w-full text-xs rounded-xl border border-slate-200 focus:border-[#2B5B84] focus:ring-[#2B5B84]">{{ old('ringkasan') }}</textarea>
                    </div>

                    <div class="space-y-1 sm:col-span-2">
                        <label class="text-xs font-extrabold text-slate-700">Teks Baca Online (Opsional)</label>
                        <textarea name="konten" rows="5"
                                  placeholder="Jika diisi, pembaca ponsel dapat menikmati mode baca nyaman tanpa harus membuka file PDF."
                                  class="w-full text-xs rounded-xl border border-slate-200 focus:border-[#2B5B84] focus:ring-[#2B5B84]">{{ old('konten') }}</textarea>
                    </div>
                </div>

                <label class="flex items-center gap-2 cursor-pointer select-none">
                    <input type="checkbox" name="is_published" value="1" checked
                           class="w-4 h-4 rounded border-slate-300 text-[#2B5B84] focus:ring-[#2B5B84]">
                    <span class="text-xs font-bold text-slate-700">Langsung terbitkan di halaman publik Buletin</span>
                </label>

                <button type="submit"
                        class="w-full sm:w-auto bg-[#2B5B84] hover:bg-[#1E4363] text-white font-bold text-xs sm:text-sm py-3 px-6 rounded-xl transition">
                    Unggah Buletin PDF
                </button>
            </form>
        @endif

        <!-- Modal Edit Buletin -->
        <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6 bg-slate-900/60" style="display: none;">
            <div @click.away="editModal = false"
                 class="bg-white rounded-2xl max-w-2xl w-full max-h-[92vh] flex flex-col overflow-hidden shadow-2xl border border-slate-200">
                <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between shrink-0 bg-slate-50">
                    <h3 class="text-sm font-extrabold text-slate-900">Edit Buletin</h3>
                    <button type="button" @click="editModal = false" class="w-8 h-8 rounded-lg text-slate-500 hover:bg-slate-200/70 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form :action="editUrl" method="POST" enctype="multipart/form-data"
                      data-upload-progress="true"
                      class="flex-1 min-h-0 overflow-y-auto p-5 space-y-3.5">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="sm:col-span-2 space-y-1">
                            <label class="text-xs font-bold text-slate-700">Judul Buletin</label>
                            <input type="text" name="judul" x-model="editData.judul" required class="w-full text-xs rounded-xl border border-slate-200">
                        </div>
                        <div class="space-y-1">
                            <label class="text-xs font-bold text-slate-700">Periode</label>
                            <select name="periode" x-model="editData.periode" class="w-full text-xs rounded-xl border border-slate-200">
                                <option value="pekanan">Pekanan</option>
                                <option value="bulanan">Bulanan</option>
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label class="text-xs font-bold text-slate-700">Tanggal Terbit</label>
                            <input type="date" name="tanggal_terbit" x-model="editData.tanggal_terbit" required class="w-full text-xs rounded-xl border border-slate-200">
                        </div>
                        <div class="space-y-1">
                            <label class="text-xs font-bold text-slate-700">Edisi</label>
                            <input type="text" name="edisi" x-model="editData.edisi" class="w-full text-xs rounded-xl border border-slate-200">
                        </div>
                        <div class="space-y-1">
                            <label class="text-xs font-bold text-slate-700">Kategori</label>
                            <input type="text" name="kategori" x-model="editData.kategori" class="w-full text-xs rounded-xl border border-slate-200">
                        </div>
                        <div class="sm:col-span-2 space-y-1">
                            <label class="text-xs font-bold text-slate-700">Penulis</label>
                            <input type="text" name="penulis" x-model="editData.penulis" class="w-full text-xs rounded-xl border border-slate-200">
                        </div>
                        <div class="space-y-1">
                            <label class="text-xs font-bold text-slate-700">Ganti Cover (Opsional)</label>
                            <input type="file" name="cover_image" accept="image/jpeg,image/png,image/webp"
                                   class="w-full text-xs text-slate-600 rounded-xl border border-slate-200 bg-white overflow-hidden file:mr-3 file:py-2 file:px-3.5 file:border-0 file:bg-[#F0F6FA] hover:file:bg-[#E2EEF6] file:text-[#2B5B84] file:font-bold file:cursor-pointer file:transition">
                            <p class="text-[10px] text-slate-400">JPG, PNG, atau WEBP (maks. 5 MB)</p>
                        </div>
                        <div class="space-y-1">
                            <label class="text-xs font-bold text-slate-700">Ganti PDF (Opsional)</label>
                            <input type="file" name="file_pdf" accept="application/pdf"
                                   class="w-full text-xs text-slate-600 rounded-xl border border-slate-200 bg-white overflow-hidden file:mr-3 file:py-2 file:px-3.5 file:border-0 file:bg-[#2B5B84] hover:file:bg-[#1E4363] file:text-white file:font-bold file:cursor-pointer file:transition">
                            <p class="text-[10px] text-slate-400">Format PDF (maks. 20 MB)</p>
                        </div>
                        <div class="sm:col-span-2 space-y-1">
                            <label class="text-xs font-bold text-slate-700">Ringkasan</label>
                            <textarea name="ringkasan" rows="2" x-model="editData.ringkasan" class="w-full text-xs rounded-xl border border-slate-200"></textarea>
                        </div>
                        <div class="sm:col-span-2 space-y-1">
                            <label class="text-xs font-bold text-slate-700">Isi Naskah (Mode Baca / Template PDF)</label>
                            <textarea name="konten" rows="6" x-model="editData.konten" class="w-full text-xs rounded-xl border border-slate-200 font-serif"></textarea>
                        </div>
                    </div>

                    <div class="space-y-2 pt-1">
                        <label class="flex items-center gap-2 cursor-pointer select-none">
                            <input type="checkbox" name="regenerate_pdf" value="1" x-model="editData.regenerate_pdf"
                                   class="w-4 h-4 rounded border-slate-300 text-[#2B5B84]">
                            <span class="text-xs font-semibold text-slate-700">Generate ulang file PDF dari teks naskah template</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer select-none">
                            <input type="checkbox" name="is_published" value="1" x-model="editData.is_published"
                                   class="w-4 h-4 rounded border-slate-300 text-[#155E4B]">
                            <span class="text-xs font-bold text-slate-800">Tampilkan di rak publik Buletin</span>
                        </label>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button" @click="editModal = false" class="text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 px-4 py-2.5 rounded-xl">
                            Batal
                        </button>
                        <button type="submit" class="text-xs font-bold text-white bg-[#155E4B] hover:bg-[#0E4436] px-5 py-2.5 rounded-xl">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
