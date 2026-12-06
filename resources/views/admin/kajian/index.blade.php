<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-slate-800 leading-tight">Kelola Kajian Islam</h2>
                <p class="text-xs text-slate-500">Atur Jadwal Kajian, Rekaman Kajian, dan Rangkuman Kajian untuk jamaah</p>
            </div>
            <a href="{{ route('islami.kajian.index') }}" target="_blank"
               class="inline-flex items-center gap-1.5 text-xs font-bold bg-[#F0F6FA] hover:bg-[#E2EEF6] text-[#2B5B84] border border-[#D6E6F2] px-4 py-2 rounded-full transition self-start sm:self-auto">
                <span>Lihat Halaman Publik →</span>
            </a>
        </div>
    </x-slot>

    <div class="space-y-5"
         x-data="{
             showForm: false,
             jenis: 'jadwal',
             editModal: false,
             editUrl: '',
             editData: {
                 jenis: 'jadwal',
                 judul: '',
                 pemateri: '',
                 tanggal: '',
                 waktu: '',
                 lokasi: '',
                 link_media: '',
                 durasi: '',
                 rangkuman: '',
                 file_pdf: '',
                 remove_pdf: false,
                 is_published: true
             },
             openEdit(item, url) {
                 this.editUrl = url;
                 this.editData = {
                     jenis: item.jenis || 'jadwal',
                     judul: item.judul || '',
                     pemateri: item.pemateri || '',
                     tanggal: item.tanggal ? item.tanggal.slice(0, 10) : '',
                     waktu: item.waktu || '',
                     lokasi: item.lokasi || '',
                     link_media: item.link_media || '',
                     durasi: item.durasi || '',
                     rangkuman: item.rangkuman || '',
                     file_pdf: item.file_pdf || '',
                     remove_pdf: false,
                     is_published: Boolean(item.is_published)
                 };
                 this.editModal = true;
             }
         }">

        <!-- Form Tambah Kajian -->
        <div class="bg-white p-4 sm:p-6 rounded-3xl border border-slate-100 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                <div>
                    <h3 class="font-extrabold text-sm sm:text-base text-slate-800">Tambah Konten Kajian Baru</h3>
                    <p class="text-xs text-slate-400">Pilih tipe: Jadwal Kajian, Rekaman Kajian, atau Rangkuman Kajian</p>
                </div>
                <button type="button" @click="showForm = !showForm"
                        class="w-full sm:w-auto text-xs font-bold bg-[#155E4B] hover:bg-[#0E4436] text-white px-5 py-2.5 rounded-full shadow-xs transition active:scale-95">
                    <span x-text="showForm ? 'Tutup Form' : '+ Tambah Kajian'"></span>
                </button>
            </div>

            <form x-show="showForm" x-cloak action="{{ route('admin.kajian.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3 pt-3 border-t border-slate-100">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Jenis Konten <span class="text-rose-500">*</span></label>
                        <select name="jenis" x-model="jenis" required class="w-full text-xs border border-slate-200 rounded-xl p-2.5 bg-white focus:border-[#155E4B] focus:ring-[#155E4B]">
                            <option value="jadwal">Jadwal Kajian</option>
                            <option value="rekaman">Rekaman Kajian</option>
                            <option value="rangkuman">Rangkuman Kajian</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Judul Kajian <span class="text-rose-500">*</span></label>
                        <input type="text" name="judul" required placeholder="Contoh: Kajian Kitab Riyadhus Shalihin"
                               class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#155E4B] focus:ring-[#155E4B]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Pemateri / Ustadz</label>
                        <input type="text" name="pemateri" placeholder="Contoh: Ustadz Fulan, Lc."
                               class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#155E4B] focus:ring-[#155E4B]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Tanggal</label>
                        <input type="date" name="tanggal" value="{{ now()->toDateString() }}"
                               class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#155E4B] focus:ring-[#155E4B]">
                    </div>
                    <div x-show="jenis === 'jadwal'">
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Waktu</label>
                        <input type="text" name="waktu" placeholder="Contoh: Ba'da Maghrib - 19:30 WIB"
                               class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#155E4B] focus:ring-[#155E4B]">
                    </div>
                    <div x-show="jenis === 'jadwal'">
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Lokasi</label>
                        <input type="text" name="lokasi" placeholder="Contoh: Masjid Al Futuh / Live YouTube"
                               class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#155E4B] focus:ring-[#155E4B]">
                    </div>
                    <div x-show="jenis === 'rekaman'">
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Durasi</label>
                        <input type="text" name="durasi" placeholder="Contoh: 45 Menit"
                               class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#155E4B] focus:ring-[#155E4B]">
                    </div>
                </div>

                <div x-show="jenis !== 'rangkuman'">
                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Tautan Media (YouTube / Live / Audio URL)</label>
                    <input type="url" name="link_media" placeholder="https://youtube.com/watch?v=..."
                           class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#155E4B] focus:ring-[#155E4B]">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1"
                           x-text="jenis === 'rangkuman' ? 'Isi Rangkuman / Faedah Kajian' : 'Catatan / Deskripsi Singkat'"></label>
                    <textarea name="rangkuman" rows="4" placeholder="Tuliskan poin-poin faedah kajian atau keterangan tambahan..."
                              class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#155E4B] focus:ring-[#155E4B]"></textarea>
                </div>

                <div x-show="jenis === 'rangkuman'" class="bg-[#F8FAF8] border border-slate-200 rounded-2xl p-3 space-y-1.5">
                    <label class="block text-[11px] font-bold text-slate-600 uppercase">Upload File PDF Rangkuman (Opsional, Maks 10 MB)</label>
                    <input type="file" name="file_pdf" accept="application/pdf,.pdf"
                           class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3.5 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#EAF5EE] file:text-[#155E4B] hover:file:bg-[#DCEEE5]">
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 cursor-pointer">
                        <input type="checkbox" name="is_published" value="1" checked class="rounded border-slate-300 text-[#155E4B] focus:ring-[#155E4B]">
                        <span>Tampilkan ke Publik</span>
                    </label>
                    <button type="submit" class="bg-[#155E4B] hover:bg-[#0E4436] text-white font-extrabold text-xs px-6 py-2.5 rounded-full shadow-sm active:scale-95 transition">
                        Simpan Kajian
                    </button>
                </div>
            </form>
        </div>

        <!-- Filter Tabs -->
        <div class="flex gap-2 overflow-x-auto pb-1 scrollbar-none text-xs">
            <a href="{{ route('admin.kajian.index', ['jenis' => 'all']) }}"
               class="px-4 py-2 rounded-full font-bold whitespace-nowrap transition {{ $jenis === 'all' ? 'bg-slate-900 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200' }}">
                Semua ({{ $counts['all'] }})
            </a>
            <a href="{{ route('admin.kajian.index', ['jenis' => 'jadwal']) }}"
               class="px-4 py-2 rounded-full font-bold whitespace-nowrap transition {{ $jenis === 'jadwal' ? 'bg-[#2B5B84] text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200' }}">
                Jadwal Kajian ({{ $counts['jadwal'] }})
            </a>
            <a href="{{ route('admin.kajian.index', ['jenis' => 'rekaman']) }}"
               class="px-4 py-2 rounded-full font-bold whitespace-nowrap transition {{ $jenis === 'rekaman' ? 'bg-rose-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200' }}">
                Rekaman Kajian ({{ $counts['rekaman'] }})
            </a>
            <a href="{{ route('admin.kajian.index', ['jenis' => 'rangkuman']) }}"
               class="px-4 py-2 rounded-full font-bold whitespace-nowrap transition {{ $jenis === 'rangkuman' ? 'bg-[#155E4B] text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200' }}">
                Rangkuman Kajian ({{ $counts['rangkuman'] }})
            </a>
        </div>

        <!-- Search -->
        <form action="{{ route('admin.kajian.index') }}" method="GET" class="bg-white p-2.5 rounded-2xl border border-slate-100 flex gap-2 shadow-sm">
            <input type="hidden" name="jenis" value="{{ $jenis }}">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul kajian, nama ustadz, atau lokasi..."
                   class="flex-1 text-xs px-3.5 py-2 rounded-xl border border-slate-200 focus:border-[#155E4B] focus:ring-[#155E4B]">
            <button type="submit" class="bg-[#155E4B] hover:bg-[#0E4436] text-white font-bold text-xs px-5 py-2 rounded-xl transition">Cari</button>
        </form>

        <!-- List Kajian -->
        <div class="space-y-3">
            @forelse($kajians as $item)
                <div class="bg-white p-4 sm:p-5 rounded-3xl border border-slate-100 shadow-sm space-y-2.5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-[10px] font-extrabold uppercase px-2.5 py-0.5 rounded-full
                                @if($item->jenis === 'jadwal') bg-[#F0F6FA] text-[#2B5B84] border border-[#D6E6F2]
                                @elseif($item->jenis === 'rekaman') bg-rose-50 text-rose-700 border border-rose-200
                                @else bg-[#EAF5EE] text-[#155E4B] border border-[#D2E6DC] @endif">
                                {{ $item->jenis_label }}
                            </span>
                            @if(!$item->is_published)
                                <span class="text-[10px] font-bold bg-slate-100 text-slate-500 px-2 py-0.5 rounded-full">Draft</span>
                            @endif
                            @if($item->tanggal)
                                <span class="text-[11px] text-slate-400">📅 {{ $item->tanggal->format('d M Y') }}</span>
                            @endif
                        </div>

                        <div class="flex items-center gap-2">
                            <button type="button"
                                    @click="openEdit(@js($item), '{{ route('admin.kajian.update', $item->id) }}')"
                                    class="text-xs font-bold text-[#2B5B84] bg-[#F0F6FA] hover:bg-[#E2EEF6] px-3 py-1.5 rounded-full transition">
                                Edit
                            </button>
                            <form action="{{ route('admin.kajian.destroy', $item->id) }}" method="POST"
                                  onsubmit="return confirmDelete(event, 'Hapus data kajian &quot;{{ addslashes($item->judul) }}&quot;?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-full transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                    <div>
                        <h4 class="font-extrabold text-sm text-slate-800">{{ $item->judul }}</h4>
                        @if($item->pemateri)
                            <p class="text-xs text-[#155E4B] font-bold mt-0.5">{{ $item->pemateri }}</p>
                        @endif
                    </div>

                    @if($item->waktu || $item->lokasi || $item->durasi)
                        <p class="text-[11px] text-slate-500">
                            @if($item->waktu) <span>Waktu: {{ $item->waktu }}</span> @endif
                            @if($item->lokasi) <span>• Lokasi: {{ $item->lokasi }}</span> @endif
                            @if($item->durasi) <span>• Durasi: {{ $item->durasi }}</span> @endif
                        </p>
                    @endif

                    @if($item->rangkuman)
                        <p class="text-xs text-slate-600 line-clamp-3 bg-[#F8FAF8] p-3 rounded-2xl border border-slate-100">{{ $item->rangkuman }}</p>
                    @endif

                    @if($item->file_pdf)
                        <div class="pt-1">
                            <a href="{{ $item->pdf_url }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-1.5 text-[11px] font-bold text-[#155E4B] bg-[#EAF5EE] hover:bg-[#DCEEE5] border border-[#D2E6DC] px-3 py-1 rounded-full transition">
                                <span>📄 File PDF Rangkuman</span>
                            </a>
                        </div>
                    @endif
                </div>
            @empty
                <div class="bg-white p-10 text-center rounded-3xl border border-slate-100 text-xs text-slate-400">
                    Belum ada data kajian. Klik <strong>+ Tambah Kajian</strong> untuk mulai mengisi jadwal, rekaman, atau rangkuman kajian.
                </div>
            @endforelse
        </div>

        @if(method_exists($kajians, 'links'))
            <div class="pt-2">{{ $kajians->links() }}</div>
        @endif

        <!-- Modal Edit Kajian -->
        <div x-show="editModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs" style="display: none;">
            <div @click.away="editModal = false" class="bg-white rounded-3xl max-w-lg w-full p-5 sm:p-6 shadow-2xl border border-slate-100 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h4 class="font-extrabold text-sm text-slate-800">Edit Data Kajian</h4>
                    <button type="button" @click="editModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
                </div>

                <form :action="editUrl" method="POST" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Jenis</label>
                            <select name="jenis" x-model="editData.jenis" class="w-full text-xs border border-slate-200 rounded-xl p-2.5 bg-white">
                                <option value="jadwal">Jadwal Kajian</option>
                                <option value="rekaman">Rekaman Kajian</option>
                                <option value="rangkuman">Rangkuman Kajian</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Tanggal</label>
                            <input type="date" name="tanggal" x-model="editData.tanggal" class="w-full text-xs border border-slate-200 rounded-xl p-2.5">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Judul</label>
                        <input type="text" name="judul" x-model="editData.judul" required class="w-full text-xs border border-slate-200 rounded-xl p-2.5">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Pemateri</label>
                            <input type="text" name="pemateri" x-model="editData.pemateri" class="w-full text-xs border border-slate-200 rounded-xl p-2.5">
                        </div>
                        <div x-show="editData.jenis === 'rekaman'">
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Durasi</label>
                            <input type="text" name="durasi" x-model="editData.durasi" class="w-full text-xs border border-slate-200 rounded-xl p-2.5">
                        </div>
                        <div x-show="editData.jenis === 'jadwal'">
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Waktu</label>
                            <input type="text" name="waktu" x-model="editData.waktu" class="w-full text-xs border border-slate-200 rounded-xl p-2.5">
                        </div>
                    </div>

                    <div x-show="editData.jenis === 'jadwal'">
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Lokasi</label>
                        <input type="text" name="lokasi" x-model="editData.lokasi" class="w-full text-xs border border-slate-200 rounded-xl p-2.5">
                    </div>

                    <div x-show="editData.jenis !== 'rangkuman'">
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Tautan Media</label>
                        <input type="url" name="link_media" x-model="editData.link_media" class="w-full text-xs border border-slate-200 rounded-xl p-2.5">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Rangkuman / Catatan</label>
                        <textarea name="rangkuman" rows="4" x-model="editData.rangkuman" class="w-full text-xs border border-slate-200 rounded-xl p-2.5"></textarea>
                    </div>

                    <div x-show="editData.jenis === 'rangkuman'" class="bg-[#F8FAF8] border border-slate-200 rounded-2xl p-3 space-y-2">
                        <label class="block text-[11px] font-bold text-slate-600 uppercase">File PDF Rangkuman (Maks 10 MB)</label>
                        <template x-if="editData.file_pdf">
                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs bg-white border border-slate-200 rounded-xl px-3 py-2">
                                <a :href="'/storage/' + editData.file_pdf" target="_blank" class="font-bold text-[#155E4B] hover:underline">
                                    📄 Lihat PDF Saat Ini
                                </a>
                                <label class="inline-flex items-center gap-1.5 text-rose-600 font-bold cursor-pointer">
                                    <input type="checkbox" name="remove_pdf" value="1" x-model="editData.remove_pdf" class="rounded border-slate-300 text-rose-600">
                                    <span>Hapus PDF</span>
                                </label>
                            </div>
                        </template>
                        <input type="file" name="file_pdf" accept="application/pdf,.pdf"
                               class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3.5 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#EAF5EE] file:text-[#155E4B] hover:file:bg-[#DCEEE5]">
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 cursor-pointer">
                            <input type="checkbox" name="is_published" value="1" x-model="editData.is_published" class="rounded border-slate-300 text-[#155E4B]">
                            <span>Publikasikan</span>
                        </label>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="editModal = false" class="text-xs font-bold text-slate-500 px-4 py-2 rounded-full hover:bg-slate-100">Batal</button>
                            <button type="submit" class="text-xs font-extrabold bg-[#155E4B] hover:bg-[#0E4436] text-white px-5 py-2 rounded-full">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
