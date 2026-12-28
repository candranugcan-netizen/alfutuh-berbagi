<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-slate-800 leading-tight">Kelola Kajian Islam</h2>
            </div>
            <a href="{{ route('islami.kajian.index', ['tab' => $activeTab]) }}" target="_blank"
               class="inline-flex items-center gap-1.5 text-xs font-bold bg-[#F0F6FA] hover:bg-[#E2EEF6] text-[#2B5B84] border border-[#D6E6F2] px-4 py-2 rounded-full transition self-start sm:self-auto">
                <span>Lihat Halaman Publik →</span>
            </a>
        </div>
    </x-slot>

    <div class="space-y-5"
         x-data="{
             tab: @js($activeTab),
             showJadwalForm: false,
             showGaleriForm: false,
             newPreviews: [],
             editJadwalModal: false,
             editJadwalUrl: '',
             editJadwalData: {
                 judul: '',
                 pemateri: '',
                 tanggal: '',
                 waktu: '',
                 lokasi: '',
                 link_media: '',
                 rangkuman: '',
                 is_published: true
             },
             editGaleriModal: false,
             editGaleriUrl: '',
             editGaleriData: {
                 caption: '',
                 foto_at: '',
                 is_published: true,
                 photos: [],
                 delete_photos: []
             },
             editNewPreviews: [],
             openEditJadwal(item, url) {
                 this.editJadwalUrl = url;
                 this.editJadwalData = {
                     judul: item.judul || '',
                     pemateri: item.pemateri || '',
                     tanggal: item.tanggal ? item.tanggal.slice(0, 10) : '',
                     waktu: item.waktu || '',
                     lokasi: item.lokasi || '',
                     link_media: item.link_media || '',
                     rangkuman: item.rangkuman || '',
                     is_published: Boolean(item.is_published)
                 };
                 this.editJadwalModal = true;
             },
             openEditGaleri(item, url) {
                 this.editGaleriUrl = url;
                 this.editNewPreviews = [];
                 this.editGaleriData = {
                     caption: item.caption || '',
                     foto_at: item.foto_at ? item.foto_at.slice(0, 16) : '',
                     is_published: Boolean(item.is_published),
                     photos: item.photos || [],
                     delete_photos: []
                 };
                 this.editGaleriModal = true;
             },
             previewFiles(event, target) {
                 const files = Array.from(event.target.files || []);
                 const urls = files.map(f => URL.createObjectURL(f));
                 if (target === 'new') {
                     this.newPreviews = urls;
                 } else {
                     this.editNewPreviews = urls;
                 }
             }
         }">

        <!-- 2 Tabs: Jadwal & Galeri -->
        <div class="grid grid-cols-2 gap-2 bg-white p-1.5 rounded-2xl border border-slate-100 shadow-xs">
            <a href="{{ route('admin.kajian.index', ['tab' => 'jadwal']) }}"
               class="py-2.5 px-3 rounded-xl text-xs transition flex items-center justify-center gap-1.5 {{ $activeTab === 'jadwal' ? 'bg-[#2B5B84] text-white font-extrabold shadow-xs' : 'text-slate-600 hover:bg-slate-50 font-bold' }}">
                <span>Jadwal Kajian</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $activeTab === 'jadwal' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $counts['jadwal'] }}</span>
            </a>

            <a href="{{ route('admin.kajian.index', ['tab' => 'galeri']) }}"
               class="py-2.5 px-3 rounded-xl text-xs transition flex items-center justify-center gap-1.5 {{ $activeTab === 'galeri' ? 'bg-[#155E4B] text-white font-extrabold shadow-xs' : 'text-slate-600 hover:bg-slate-50 font-bold' }}">
                <span>Galeri Kajian</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $activeTab === 'galeri' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $counts['galeri'] }}</span>
            </a>
        </div>

        <!-- ========================================================= -->
        <!-- TAB 1: JADWAL KAJIAN                                      -->
        <!-- ========================================================= -->
        <div x-show="tab === 'jadwal'" x-cloak class="space-y-4">

            <!-- Form Tambah Jadwal Kajian -->
            <div class="bg-white p-4 sm:p-6 rounded-3xl border border-slate-100 shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                    <div>
                        <h3 class="font-extrabold text-sm sm:text-base text-slate-800">Tambah Jadwal Kajian Baru</h3>
                    </div>
                    <button type="button" @click="showJadwalForm = !showJadwalForm"
                            class="w-full sm:w-auto text-xs font-bold bg-[#155E4B] hover:bg-[#0E4436] text-white px-5 py-2.5 rounded-full shadow-xs transition active:scale-95">
                        <span x-text="showJadwalForm ? 'Tutup Form' : '+ Tambah Jadwal'"></span>
                    </button>
                </div>

                <form x-show="showJadwalForm" x-cloak action="{{ route('admin.kajian.store') }}" method="POST" class="space-y-3 pt-3 border-t border-slate-100">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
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
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Waktu</label>
                            <input type="text" name="waktu" placeholder="Contoh: Ba'da Maghrib - 19:30 WIB"
                                   class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#155E4B] focus:ring-[#155E4B]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Lokasi</label>
                            <input type="text" name="lokasi" placeholder="Contoh: Masjid Al Futuh / Live YouTube"
                                   class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#155E4B] focus:ring-[#155E4B]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Tautan Live / Peta Lokasi (Opsional)</label>
                        <input type="url" name="link_media" placeholder="https://youtube.com/live/..."
                               class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#155E4B] focus:ring-[#155E4B]">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Catatan / Keterangan Tambahan</label>
                        <textarea name="rangkuman" rows="3" placeholder="Tuliskan keterangan tambahan jika ada..."
                                  class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#155E4B] focus:ring-[#155E4B]"></textarea>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 cursor-pointer">
                            <input type="checkbox" name="is_published" value="1" checked class="rounded border-slate-300 text-[#155E4B] focus:ring-[#155E4B]">
                            <span>Tampilkan ke Publik</span>
                        </label>
                        <button type="submit" class="bg-[#155E4B] hover:bg-[#0E4436] text-white font-extrabold text-xs px-6 py-2.5 rounded-full shadow-sm active:scale-95 transition">
                            Simpan Jadwal
                        </button>
                    </div>
                </form>
            </div>

            <!-- Search Jadwal -->
            <form action="{{ route('admin.kajian.index') }}" method="GET" class="bg-white p-2.5 rounded-2xl border border-slate-100 flex gap-2 shadow-sm">
                <input type="hidden" name="tab" value="jadwal">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul kajian, nama ustadz, atau lokasi..."
                       class="flex-1 text-xs px-3.5 py-2 rounded-xl border border-slate-200 focus:border-[#155E4B] focus:ring-[#155E4B]">
                <button type="submit" class="bg-[#155E4B] hover:bg-[#0E4436] text-white font-bold text-xs px-5 py-2 rounded-xl transition">Cari</button>
            </form>

            <!-- List Jadwal Kajian -->
            <div class="space-y-3">
                @forelse($kajians as $item)
                    <div class="bg-white p-4 sm:p-5 rounded-3xl border border-slate-100 shadow-sm space-y-2.5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-[10px] font-extrabold uppercase px-2.5 py-0.5 rounded-full bg-[#F0F6FA] text-[#2B5B84] border border-[#D6E6F2]">
                                    Jadwal Kajian
                                </span>
                                @if(!$item->is_published)
                                    <span class="text-[10px] font-bold bg-slate-100 text-slate-500 px-2 py-0.5 rounded-full">Draft</span>
                                @endif
                                @if($item->tanggal)
                                    <span class="text-[11px] text-slate-400">📅 {{ $item->tanggal->translatedFormat('d M Y') }}</span>
                                @endif
                            </div>

                            <div class="flex items-center gap-2">
                                <button type="button"
                                        @click="openEditJadwal(@js($item), '{{ route('admin.kajian.update', $item->id) }}')"
                                        class="text-xs font-bold text-[#2B5B84] bg-[#F0F6FA] hover:bg-[#E2EEF6] px-3 py-1.5 rounded-full transition">
                                    Edit
                                </button>
                                <form action="{{ route('admin.kajian.destroy', $item->id) }}" method="POST"
                                      onsubmit="return confirmDelete(event, 'Hapus jadwal kajian &quot;{{ addslashes($item->judul) }}&quot;?')">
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

                        @if($item->waktu || $item->lokasi)
                            <p class="text-[11px] text-slate-500">
                                @if($item->waktu) <span>Waktu: {{ $item->waktu }}</span> @endif
                                @if($item->lokasi) <span>• Lokasi: {{ $item->lokasi }}</span> @endif
                            </p>
                        @endif

                        @if($item->rangkuman)
                            <p class="text-xs text-slate-600 line-clamp-3 bg-[#F8FAF8] p-3 rounded-2xl border border-slate-100">{{ $item->rangkuman }}</p>
                        @endif
                    </div>
                @empty
                    <div class="bg-white p-10 text-center rounded-3xl border border-slate-100 text-xs text-slate-400">
                        Belum ada jadwal kajian. Klik <strong>+ Tambah Jadwal</strong> untuk mulai menambahkan.
                    </div>
                @endforelse
            </div>

            @if(method_exists($kajians, 'links'))
                <div class="pt-2">{{ $kajians->links() }}</div>
            @endif
        </div>

        <!-- ========================================================= -->
        <!-- TAB 2: GALERI KAJIAN (MULTI-IMAGE, WEBP, INSTAGRAM STYLE) -->
        <!-- ========================================================= -->
        <div x-show="tab === 'galeri'" x-cloak class="space-y-4">

            <!-- Form Upload Postingan Galeri -->
            <div class="bg-white p-4 sm:p-6 rounded-3xl border border-slate-100 shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                    <div>
                        <h3 class="font-extrabold text-sm sm:text-base text-slate-800">Upload Galeri Kajian Baru</h3>
                        <p class="text-[11px] text-slate-400">Bisa pilih banyak foto sekaligus • otomatis dikompres ke WebP</p>
                    </div>
                    <button type="button" @click="showGaleriForm = !showGaleriForm"
                            class="w-full sm:w-auto text-xs font-bold bg-[#155E4B] hover:bg-[#0E4436] text-white px-5 py-2.5 rounded-full shadow-xs transition active:scale-95">
                        <span x-text="showGaleriForm ? 'Tutup Form' : '+ Upload Foto Galeri'"></span>
                    </button>
                </div>

                <form x-show="showGaleriForm" x-cloak action="{{ route('admin.kajian.galeri.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5 pt-3 border-t border-slate-100">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Pilih Foto (Multi-Image, Maks 20 Foto) <span class="text-rose-500">*</span></label>
                        <input type="file" name="images[]" accept="image/*" multiple required
                               @change="previewFiles($event, 'new')"
                               class="w-full text-xs text-slate-600 border border-slate-200 rounded-xl p-2 file:mr-3 file:py-1.5 file:px-3.5 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#EAF5EE] file:text-[#155E4B] hover:file:bg-[#DCEEE5]">

                        <!-- Preview Grid -->
                        <div x-show="newPreviews.length > 0" class="grid grid-cols-4 sm:grid-cols-6 gap-2 mt-2.5">
                            <template x-for="(src, idx) in newPreviews" :key="idx">
                                <div class="aspect-square rounded-xl overflow-hidden border border-slate-200 bg-slate-100">
                                    <img :src="src" alt="" class="w-full h-full object-cover">
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Waktu Foto / Dokumentasi</label>
                            <input type="datetime-local" name="foto_at" value="{{ now()->format('Y-m-d\TH:i') }}"
                                   class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#155E4B] focus:ring-[#155E4B]">
                        </div>
                        <div class="flex items-end pb-2">
                            <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 cursor-pointer">
                                <input type="checkbox" name="is_published" value="1" checked class="rounded border-slate-300 text-[#155E4B] focus:ring-[#155E4B]">
                                <span>Tampilkan ke Publik</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Caption</label>
                        <textarea name="caption" rows="3" placeholder="Tuliskan caption atau keterangan dokumentasi kajian..."
                                  class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#155E4B] focus:ring-[#155E4B]"></textarea>
                    </div>

                    <div class="flex justify-end pt-1">
                        <button type="submit" class="bg-[#155E4B] hover:bg-[#0E4436] text-white font-extrabold text-xs px-6 py-2.5 rounded-full shadow-sm active:scale-95 transition">
                            Upload &amp; Kompres WebP
                        </button>
                    </div>
                </form>
            </div>

            <!-- Grid Galeri Admin -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3.5">
                @forelse($galeris as $post)
                    @php
                        $cover = $post->photos->first();
                        $photoCount = $post->photos->count();
                    @endphp
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-xs overflow-hidden flex flex-col justify-between">
                        <div>
                            <div class="aspect-square w-full bg-slate-100 relative overflow-hidden">
                                @if($cover)
                                    <img src="{{ $cover->url }}" alt="Foto Kajian" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-xs text-slate-400">Tidak ada foto</div>
                                @endif

                                @if($photoCount > 1)
                                    <span class="absolute top-2.5 right-2.5 bg-slate-900/75 text-white text-[10px] font-bold px-2 py-0.5 rounded-full inline-flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="7" width="13" height="13" rx="2" stroke-width="2"/><path d="M8 7V5a2 2 0 012-2h9a2 2 0 012 2v9a2 2 0 01-2 2h-2" stroke-width="2"/></svg>
                                        <span>{{ $photoCount }}</span>
                                    </span>
                                @endif

                                @if(!$post->is_published)
                                    <span class="absolute top-2.5 left-2.5 bg-amber-100 text-amber-800 text-[10px] font-bold px-2 py-0.5 rounded-full">Draft</span>
                                @endif
                            </div>

                            <div class="p-3 space-y-1.5">
                                <p class="text-[11px] font-semibold text-slate-400">
                                    {{ $post->foto_at ? $post->foto_at->translatedFormat('d M Y, H:i') . ' WIB' : $post->created_at->translatedFormat('d M Y') }}
                                </p>
                                <p class="text-xs text-slate-700 line-clamp-2 leading-relaxed">
                                    {{ $post->caption ?: 'Tanpa caption' }}
                                </p>
                            </div>
                        </div>

                        <div class="px-3 pb-3 pt-1 flex items-center gap-2">
                            <button type="button"
                                    @click="openEditGaleri(@js($post), '{{ route('admin.kajian.galeri.update', $post->id) }}')"
                                    class="flex-1 text-xs font-bold text-[#2B5B84] bg-[#F0F6FA] hover:bg-[#E2EEF6] py-1.5 rounded-full transition">
                                Edit
                            </button>
                            <form action="{{ route('admin.kajian.galeri.destroy', $post->id) }}" method="POST"
                                  onsubmit="return confirmDelete(event, 'Hapus postingan galeri beserta semua fotonya?')" class="flex-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 py-1.5 rounded-full transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="sm:col-span-2 md:col-span-3 bg-white p-10 text-center rounded-3xl border border-slate-100 text-xs text-slate-400">
                        Belum ada foto di galeri kajian. Klik <strong>+ Upload Foto Galeri</strong> untuk menambahkan dokumentasi.
                    </div>
                @endforelse
            </div>

            @if(method_exists($galeris, 'links'))
                <div class="pt-2">{{ $galeris->links() }}</div>
            @endif
        </div>

        <!-- Modal Edit Jadwal Kajian -->
        <div x-show="editJadwalModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs" style="display: none;">
            <div @click.away="editJadwalModal = false" class="bg-white rounded-3xl max-w-lg w-full p-5 sm:p-6 shadow-2xl border border-slate-100 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h4 class="font-extrabold text-sm text-slate-800">Edit Jadwal Kajian</h4>
                    <button type="button" @click="editJadwalModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
                </div>

                <form :action="editJadwalUrl" method="POST" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Judul</label>
                        <input type="text" name="judul" x-model="editJadwalData.judul" required class="w-full text-xs border border-slate-200 rounded-xl p-2.5">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Pemateri</label>
                            <input type="text" name="pemateri" x-model="editJadwalData.pemateri" class="w-full text-xs border border-slate-200 rounded-xl p-2.5">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Tanggal</label>
                            <input type="date" name="tanggal" x-model="editJadwalData.tanggal" class="w-full text-xs border border-slate-200 rounded-xl p-2.5">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Waktu</label>
                            <input type="text" name="waktu" x-model="editJadwalData.waktu" class="w-full text-xs border border-slate-200 rounded-xl p-2.5">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Lokasi</label>
                            <input type="text" name="lokasi" x-model="editJadwalData.lokasi" class="w-full text-xs border border-slate-200 rounded-xl p-2.5">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Tautan Live / Peta</label>
                        <input type="url" name="link_media" x-model="editJadwalData.link_media" class="w-full text-xs border border-slate-200 rounded-xl p-2.5">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Catatan</label>
                        <textarea name="rangkuman" rows="3" x-model="editJadwalData.rangkuman" class="w-full text-xs border border-slate-200 rounded-xl p-2.5"></textarea>
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 cursor-pointer">
                            <input type="checkbox" name="is_published" value="1" x-model="editJadwalData.is_published" class="rounded border-slate-300 text-[#155E4B]">
                            <span>Publikasikan</span>
                        </label>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="editJadwalModal = false" class="text-xs font-bold text-slate-500 px-4 py-2 rounded-full hover:bg-slate-100">Batal</button>
                            <button type="submit" class="text-xs font-extrabold bg-[#155E4B] hover:bg-[#0E4436] text-white px-5 py-2 rounded-full">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Edit Galeri Kajian -->
        <div x-show="editGaleriModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs" style="display: none;">
            <div @click.away="editGaleriModal = false" class="bg-white rounded-3xl max-w-lg w-full p-5 sm:p-6 shadow-2xl border border-slate-100 space-y-4 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h4 class="font-extrabold text-sm text-slate-800">Edit Postingan Galeri</h4>
                    <button type="button" @click="editGaleriModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
                </div>

                <form :action="editGaleriUrl" method="POST" enctype="multipart/form-data" class="space-y-3.5">
                    @csrf
                    @method('PUT')

                    <!-- Foto Saat Ini -->
                    <template x-if="editGaleriData.photos.length > 0">
                        <div class="space-y-1.5">
                            <label class="block text-[11px] font-bold text-slate-500 uppercase">Foto Saat Ini (centang untuk hapus)</label>
                            <div class="grid grid-cols-3 gap-2">
                                <template x-for="ph in editGaleriData.photos" :key="ph.id">
                                    <label class="relative aspect-square rounded-xl overflow-hidden border border-slate-200 cursor-pointer block group">
                                        <img :src="'/storage/' + ph.path" alt="" class="w-full h-full object-cover">
                                        <span class="absolute top-1.5 right-1.5 bg-white/90 rounded-md px-1.5 py-0.5 flex items-center gap-1 text-[10px] font-bold text-rose-600 shadow-xs">
                                            <input type="checkbox" name="delete_photos[]" :value="ph.id" class="rounded border-slate-300 text-rose-600 w-3 h-3">
                                            <span>Hapus</span>
                                        </span>
                                    </label>
                                </template>
                            </div>
                        </div>
                    </template>

                    <!-- Tambah Foto Baru -->
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Tambah Foto Baru (Opsional, otomatis WebP)</label>
                        <input type="file" name="images[]" accept="image/*" multiple
                               @change="previewFiles($event, 'edit')"
                               class="w-full text-xs text-slate-600 border border-slate-200 rounded-xl p-2 file:mr-3 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#EAF5EE] file:text-[#155E4B]">
                        <div x-show="editNewPreviews.length > 0" class="grid grid-cols-4 gap-2 mt-2">
                            <template x-for="(src, idx) in editNewPreviews" :key="idx">
                                <div class="aspect-square rounded-xl overflow-hidden border border-slate-200 bg-slate-100">
                                    <img :src="src" alt="" class="w-full h-full object-cover">
                                </div>
                            </template>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Waktu Foto / Dokumentasi</label>
                        <input type="datetime-local" name="foto_at" x-model="editGaleriData.foto_at" class="w-full text-xs border border-slate-200 rounded-xl p-2.5">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Caption</label>
                        <textarea name="caption" rows="3" x-model="editGaleriData.caption" class="w-full text-xs border border-slate-200 rounded-xl p-2.5"></textarea>
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 cursor-pointer">
                            <input type="checkbox" name="is_published" value="1" x-model="editGaleriData.is_published" class="rounded border-slate-300 text-[#155E4B]">
                            <span>Publikasikan</span>
                        </label>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="editGaleriModal = false" class="text-xs font-bold text-slate-500 px-4 py-2 rounded-full hover:bg-slate-100">Batal</button>
                            <button type="submit" class="text-xs font-extrabold bg-[#155E4B] hover:bg-[#0E4436] text-white px-5 py-2 rounded-full">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
