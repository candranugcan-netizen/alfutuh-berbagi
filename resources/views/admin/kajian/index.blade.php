<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-slate-800 leading-tight">Kelola Kajian Islam</h2>
            </div>
            <a href="{{ route('islami.kajian.index') }}" target="_blank"
               class="inline-flex items-center gap-1.5 text-xs font-bold bg-[#F0F6FA] hover:bg-[#E2EEF6] text-[#2B5B84] border border-[#D6E6F2] px-4 py-2 rounded-full transition self-start sm:self-auto">
                <span>Lihat Halaman Publik</span>
            </a>
        </div>
    </x-slot>

    <div class="space-y-5"
         x-data="{
             activeTab: @js($activeTab),
             showJadwalForm: false,
             showGalleryForm: false,
             selectedFilesCount: 0,
             editModal: false,
             editUrl: '',
             editData: {
                 judul: '',
                 pemateri: '',
                 tanggal: '',
                 waktu: '',
                 lokasi: '',
                 link_media: '',
                 rangkuman: '',
                 is_published: true
             },
             editGalleryModal: false,
             editGalleryUrl: '',
             editGalleryData: {
                 photos: [],
                 tanggal: '',
                 lokasi: '',
                 caption: '',
                 is_published: true
             },
             openEdit(item, url) {
                 this.editUrl = url;
                 this.editData = {
                     judul: item.judul || '',
                     pemateri: item.pemateri || '',
                     tanggal: item.tanggal || '',
                     waktu: item.waktu || '',
                     lokasi: item.lokasi || '',
                     link_media: item.link_media || '',
                     rangkuman: item.rangkuman || '',
                     is_published: Boolean(item.is_published)
                 };
                 this.editModal = true;
             },
             openEditGallery(item, url, photos) {
                 this.editGalleryUrl = url;
                 this.editGalleryData = {
                     photos: photos || [],
                     tanggal: item.tanggal || '',
                     lokasi: item.lokasi || '',
                     caption: item.caption || '',
                     is_published: Boolean(item.is_published)
                 };
                 this.editGalleryModal = true;
             }
         }">

        @if($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl text-xs space-y-1">
                @foreach($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Tab Switcher: Jadwal Kajian & Galeri Kajian -->
        <div class="grid grid-cols-2 gap-2 bg-white p-1.5 rounded-2xl border border-slate-100 shadow-xs">
            <a href="{{ route('admin.kajian.index', ['tab' => 'jadwal']) }}"
               class="py-2.5 px-3 rounded-xl text-xs text-center transition flex items-center justify-center gap-2 {{ $activeTab === 'jadwal' ? 'bg-[#2B5B84] text-white font-extrabold shadow-xs' : 'text-slate-600 hover:bg-slate-50 font-bold' }}">
                <span>Jadwal Kajian</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] {{ $activeTab === 'jadwal' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $jadwalCount }}</span>
            </a>
            <a href="{{ route('admin.kajian.index', ['tab' => 'galeri']) }}"
               class="py-2.5 px-3 rounded-xl text-xs text-center transition flex items-center justify-center gap-2 {{ $activeTab === 'galeri' ? 'bg-[#155E4B] text-white font-extrabold shadow-xs' : 'text-slate-600 hover:bg-slate-50 font-bold' }}">
                <span>Galeri Kajian</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] {{ $activeTab === 'galeri' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $galleryCount }}</span>
            </a>
        </div>

        <!-- ==================== TAB 1: JADWAL KAJIAN ==================== -->
        <div x-show="activeTab === 'jadwal'" class="space-y-4">
            <!-- Form Tambah Jadwal -->
            <div class="bg-white p-4 sm:p-6 rounded-3xl border border-slate-100 shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                    <div>
                        <h3 class="font-extrabold text-sm sm:text-base text-slate-800">Tambah Jadwal Kajian</h3>
                    </div>
                    <button type="button" @click="showJadwalForm = !showJadwalForm"
                            class="w-full sm:w-auto text-xs font-bold bg-[#2B5B84] hover:bg-[#1E4363] text-white px-5 py-2.5 rounded-full shadow-xs transition active:scale-95">
                        <span x-text="showJadwalForm ? 'Tutup Form' : '+ Tambah Jadwal'"></span>
                    </button>
                </div>

                <form x-show="showJadwalForm" x-cloak action="{{ route('admin.kajian.store') }}" method="POST" class="space-y-3 pt-3 border-t border-slate-100">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Judul Kajian <span class="text-rose-500">*</span></label>
                            <input type="text" name="judul" required placeholder="Contoh: Kajian Kitab Riyadhus Shalihin"
                                   class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#2B5B84] focus:ring-[#2B5B84]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Pemateri / Ustadz</label>
                            <input type="text" name="pemateri" placeholder="Contoh: Ustadz Fulan, Lc."
                                   class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#2B5B84] focus:ring-[#2B5B84]">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Tanggal</label>
                            <input type="date" name="tanggal" value="{{ now()->toDateString() }}"
                                   class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#2B5B84] focus:ring-[#2B5B84]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Waktu</label>
                            <input type="text" name="waktu" placeholder="Contoh: Ba'da Maghrib - 19:30 WIB"
                                   class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#2B5B84] focus:ring-[#2B5B84]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Lokasi</label>
                            <input type="text" name="lokasi" placeholder="Contoh: Masjid Al Futuh"
                                   class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#2B5B84] focus:ring-[#2B5B84]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Tautan Media / Live (Opsional)</label>
                        <input type="url" name="link_media" placeholder="https://youtube.com/..."
                               class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#2B5B84] focus:ring-[#2B5B84]">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Catatan Singkat (Opsional)</label>
                        <textarea name="rangkuman" rows="3" placeholder="Keterangan tambahan mengenai jadwal kajian..."
                                  class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#2B5B84] focus:ring-[#2B5B84]"></textarea>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 cursor-pointer">
                            <input type="checkbox" name="is_published" value="1" checked class="rounded border-slate-300 text-[#2B5B84] focus:ring-[#2B5B84]">
                            <span>Tampilkan ke Publik</span>
                        </label>
                        <button type="submit" class="bg-[#2B5B84] hover:bg-[#1E4363] text-white font-extrabold text-xs px-6 py-2.5 rounded-full shadow-sm active:scale-95 transition">
                            Simpan Jadwal
                        </button>
                    </div>
                </form>
            </div>

            <!-- Search Jadwal -->
            <form action="{{ route('admin.kajian.index') }}" method="GET" class="bg-white p-2.5 rounded-2xl border border-slate-100 flex gap-2 shadow-sm">
                <input type="hidden" name="tab" value="jadwal">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul kajian, pemateri, atau lokasi..."
                       class="flex-1 text-xs px-3.5 py-2 rounded-xl border border-slate-200 focus:border-[#2B5B84] focus:ring-[#2B5B84]">
                <button type="submit" class="bg-[#2B5B84] hover:bg-[#1E4363] text-white font-bold text-xs px-5 py-2 rounded-xl transition">Cari</button>
            </form>

            <!-- List Jadwal -->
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
                                    <span class="text-[11px] text-slate-500">{{ $item->tanggal->format('d M Y') }}</span>
                                @endif
                            </div>

                            @php
                                $kajianEditPayload = [
                                    'judul' => $item->judul,
                                    'pemateri' => $item->pemateri,
                                    'tanggal' => $item->tanggal ? $item->tanggal->format('Y-m-d') : '',
                                    'waktu' => $item->waktu,
                                    'lokasi' => $item->lokasi,
                                    'link_media' => $item->link_media,
                                    'rangkuman' => $item->rangkuman,
                                    'is_published' => (bool) $item->is_published,
                                ];
                            @endphp
                            <div class="flex items-center gap-2">
                                <button type="button"
                                        @click="openEdit(@js($kajianEditPayload), '{{ route('admin.kajian.update', $item->id) }}')"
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
                            <p class="text-xs text-slate-600 line-clamp-2 bg-[#F8FAF8] p-3 rounded-2xl border border-slate-100">{{ $item->rangkuman }}</p>
                        @endif
                    </div>
                @empty
                    <div class="bg-white p-10 text-center rounded-3xl border border-slate-100 text-xs text-slate-400">
                        Belum ada jadwal kajian. Klik <strong>+ Tambah Jadwal</strong> untuk menambahkan.
                    </div>
                @endforelse
            </div>

            @if(method_exists($kajians, 'links'))
                <div class="pt-2">{{ $kajians->links() }}</div>
            @endif
        </div>

        <!-- ==================== TAB 2: GALERI KAJIAN ==================== -->
        <div x-show="activeTab === 'galeri'" x-cloak class="space-y-4">
            <!-- Form Upload Multiple Images Galeri -->
            <div class="bg-white p-4 sm:p-6 rounded-3xl border border-slate-100 shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                    <div>
                        <h3 class="font-extrabold text-sm sm:text-base text-slate-800">Upload Foto Galeri Kajian</h3>
                    </div>
                    <button type="button" @click="showGalleryForm = !showGalleryForm"
                            class="w-full sm:w-auto text-xs font-bold bg-[#155E4B] hover:bg-[#0E4436] text-white px-5 py-2.5 rounded-full shadow-xs transition active:scale-95">
                        <span x-text="showGalleryForm ? 'Tutup Form' : '+ Upload Foto Galeri'"></span>
                    </button>
                </div>

                <form x-show="showGalleryForm" x-cloak action="{{ route('admin.kajian.gallery.store') }}" method="POST" enctype="multipart/form-data"
                      data-upload-progress="true" data-max-file-mb="10" data-max-files="20"
                      class="space-y-3 pt-3 border-t border-slate-100">
                    @csrf
                    <div class="bg-[#F8FAF8] border border-slate-200 rounded-2xl p-3.5 space-y-2">
                        <label class="block text-[11px] font-bold text-slate-700 uppercase">
                            Pilih Foto (Bisa Banyak Sekaligus, Otomatis Kompres WebP) <span class="text-rose-500">*</span>
                        </label>
                        <input type="file"
                               name="fotos[]"
                               multiple
                               required
                               accept="image/jpeg,image/png,image/jpg,image/webp"
                               @change="selectedFilesCount = $event.target.files ? $event.target.files.length : 0"
                               class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#EAF5EE] file:text-[#155E4B] hover:file:bg-[#DCEEE5]">
                        <p class="text-[11px] text-slate-500">
                            Maksimal 20 foto per unggah, maks 10 MB/foto (otomatis mengikuti batas server jika lebih kecil).
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Tanggal Foto <span class="text-rose-500">*</span></label>
                            <input type="date" name="tanggal" value="{{ now()->toDateString() }}" required
                                   class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#155E4B] focus:ring-[#155E4B]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Lokasi</label>
                            <input type="text" name="lokasi" placeholder="Contoh: Masjid Al Futuh, Gunungkidul"
                                   class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#155E4B] focus:ring-[#155E4B]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Caption Foto</label>
                        <textarea name="caption" rows="3" placeholder="Tuliskan caption dokumentasi kajian..."
                                  class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#155E4B] focus:ring-[#155E4B]"></textarea>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 cursor-pointer">
                            <input type="checkbox" name="is_published" value="1" checked class="rounded border-slate-300 text-[#155E4B] focus:ring-[#155E4B]">
                            <span>Tampilkan ke Publik</span>
                        </label>
                        <button type="submit" class="bg-[#155E4B] hover:bg-[#0E4436] text-white font-extrabold text-xs px-6 py-2.5 rounded-full shadow-sm active:scale-95 transition">
                            Upload Galeri
                        </button>
                    </div>
                </form>
            </div>

            <!-- Search Galeri -->
            <form action="{{ route('admin.kajian.index') }}" method="GET" class="bg-white p-2.5 rounded-2xl border border-slate-100 flex gap-2 shadow-sm">
                <input type="hidden" name="tab" value="galeri">
                <input type="text" name="qg" value="{{ request('qg') }}" placeholder="Cari lokasi atau caption foto..."
                       class="flex-1 text-xs px-3.5 py-2 rounded-xl border border-slate-200 focus:border-[#155E4B] focus:ring-[#155E4B]">
                <button type="submit" class="bg-[#155E4B] hover:bg-[#0E4436] text-white font-bold text-xs px-5 py-2 rounded-xl transition">Cari</button>
            </form>

            <!-- Grid 1:1 Daftar Postingan Galeri (1 Foto Utama per Postingan) -->
            @if($galleries->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                    @foreach($galleries as $gal)
                        @php
                            $galUrls = $gal->all_foto_urls;
                            $galPaths = $gal->all_foto_paths;
                            $galPhotosPayload = collect($galPaths)->map(fn ($p, $i) => [
                                'path' => $p,
                                'url' => $galUrls[$i] ?? asset('storage/' . $p),
                            ])->values();
                        @endphp
                        <div class="bg-white rounded-2xl border border-slate-100 shadow-xs overflow-hidden flex flex-col justify-between">
                            <div>
                                <div class="aspect-square w-full bg-slate-100 relative overflow-hidden">
                                    <img src="{{ $galUrls[0] ?? $gal->foto_url }}" alt="{{ $gal->caption ?: 'Foto Galeri' }}" class="w-full h-full object-cover">
                                    @if(!$gal->is_published)
                                        <span class="absolute top-2 left-2 text-[10px] font-bold bg-slate-900/80 text-white px-2 py-0.5 rounded-full">Draft</span>
                                    @endif
                                    @if($gal->photo_count > 1)
                                        <span class="absolute top-2 right-2 bg-slate-950/70 text-white text-[10px] font-extrabold px-2 py-0.5 rounded-md inline-flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <rect x="7" y="7" width="13" height="13" rx="2" stroke-width="2" fill="currentColor" fill-opacity="0.2"/>
                                                <path d="M4 16V6a2 2 0 0 1 2-2h10" stroke-width="2" stroke-linecap="round"/>
                                            </svg>
                                            <span>{{ $gal->photo_count }}</span>
                                        </span>
                                    @endif
                                </div>
                                <div class="p-3 space-y-1">
                                    <p class="text-[11px] font-extrabold text-[#155E4B]">{{ $gal->tanggal ? $gal->tanggal->format('d M Y') : '-' }}</p>
                                    @if($gal->lokasi)
                                        <p class="text-[11px] font-bold text-slate-700 truncate">{{ $gal->lokasi }}</p>
                                    @endif
                                    <p class="text-[11px] text-slate-500 line-clamp-2">{{ $gal->caption ?: 'Tanpa caption' }}</p>
                                </div>
                            </div>

                            @php
                                $galEditPayload = [
                                    'tanggal' => $gal->tanggal ? $gal->tanggal->format('Y-m-d') : '',
                                    'lokasi' => $gal->lokasi,
                                    'caption' => $gal->caption,
                                    'is_published' => (bool) $gal->is_published,
                                ];
                            @endphp
                            <div class="px-3 pb-3 flex items-center gap-1.5">
                                <button type="button"
                                        @click="openEditGallery(@js($galEditPayload), '{{ route('admin.kajian.gallery.update', $gal->id) }}', @js($galPhotosPayload))"
                                        class="flex-1 text-[11px] font-bold text-[#2B5B84] bg-[#F0F6FA] hover:bg-[#E2EEF6] py-1.5 rounded-lg transition">
                                    Edit
                                </button>
                                <form action="{{ route('admin.kajian.gallery.destroy', $gal->id) }}" method="POST"
                                      onsubmit="return confirmDelete(event, 'Hapus foto galeri ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-[11px] font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-lg transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white p-10 text-center rounded-3xl border border-slate-100 text-xs text-slate-400">
                    Belum ada foto galeri kajian. Klik <strong>+ Upload Foto Galeri</strong> untuk mengunggah beberapa foto sekaligus.
                </div>
            @endif

            @if(method_exists($galleries, 'links'))
                <div class="pt-2">{{ $galleries->links() }}</div>
            @endif
        </div>

        <!-- Modal Edit Jadwal Kajian -->
        <div x-show="editModal" x-cloak class="fixed inset-0 z-[60] overflow-y-auto flex items-start sm:items-center justify-center p-4 pb-24 sm:pb-4 bg-slate-900/60" style="display: none;">
            <div @click.away="editModal = false" class="bg-white rounded-2xl max-w-lg w-full p-5 sm:p-6 shadow-2xl border border-slate-100 space-y-4 max-h-[84vh] sm:max-h-[90vh] overflow-y-auto my-auto">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h4 class="font-extrabold text-sm text-slate-800">Edit Jadwal Kajian</h4>
                    <button type="button" @click="editModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
                </div>

                <form :action="editUrl" method="POST" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Judul</label>
                        <input type="text" name="judul" x-model="editData.judul" required class="w-full text-xs border border-slate-200 rounded-xl p-2.5">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Pemateri</label>
                            <input type="text" name="pemateri" x-model="editData.pemateri" class="w-full text-xs border border-slate-200 rounded-xl p-2.5">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Tanggal</label>
                            <input type="date" name="tanggal" x-model="editData.tanggal" class="w-full text-xs border border-slate-200 rounded-xl p-2.5">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Waktu</label>
                            <input type="text" name="waktu" x-model="editData.waktu" class="w-full text-xs border border-slate-200 rounded-xl p-2.5">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Lokasi</label>
                            <input type="text" name="lokasi" x-model="editData.lokasi" class="w-full text-xs border border-slate-200 rounded-xl p-2.5">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Tautan Media</label>
                        <input type="url" name="link_media" x-model="editData.link_media" class="w-full text-xs border border-slate-200 rounded-xl p-2.5">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Catatan</label>
                        <textarea name="rangkuman" rows="3" x-model="editData.rangkuman" class="w-full text-xs border border-slate-200 rounded-xl p-2.5"></textarea>
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 cursor-pointer">
                            <input type="checkbox" name="is_published" value="1" x-model="editData.is_published" class="rounded border-slate-300 text-[#2B5B84]">
                            <span>Publikasikan</span>
                        </label>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="editModal = false" class="text-xs font-bold text-slate-500 px-4 py-2 rounded-full hover:bg-slate-100">Batal</button>
                            <button type="submit" class="text-xs font-extrabold bg-[#2B5B84] hover:bg-[#1E4363] text-white px-5 py-2 rounded-full">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Edit Foto Galeri -->
        <div x-show="editGalleryModal" x-cloak class="fixed inset-0 z-[60] overflow-y-auto flex items-start sm:items-center justify-center p-4 pb-24 sm:pb-4 bg-slate-900/60" style="display: none;">
            <div @click.away="editGalleryModal = false" class="bg-white rounded-2xl max-w-lg w-full p-5 sm:p-6 shadow-2xl border border-slate-100 space-y-4 max-h-[84vh] sm:max-h-[90vh] overflow-y-auto my-auto">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h4 class="font-extrabold text-sm text-slate-800">Edit Foto Galeri</h4>
                    <button type="button" @click="editGalleryModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
                </div>

                <form :action="editGalleryUrl" method="POST" enctype="multipart/form-data"
                      data-upload-progress="true" data-max-file-mb="10" data-max-files="20"
                      class="space-y-3">
                    @csrf
                    @method('PUT')

                    <div class="space-y-2">
                        <label class="block text-[11px] font-bold text-slate-500 uppercase">Foto Saat Ini (Centang untuk Hapus)</label>
                        <div class="grid grid-cols-4 gap-2">
                            <template x-for="(p, idx) in editGalleryData.photos" :key="p.path">
                                <label class="relative aspect-square rounded-xl overflow-hidden border border-slate-200 cursor-pointer group">
                                    <img :src="p.url" alt="Preview" class="w-full h-full object-cover">
                                    <input type="checkbox" name="remove_fotos[]" :value="p.path"
                                           class="absolute top-1.5 right-1.5 w-4 h-4 rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                </label>
                            </template>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Tambah Foto Baru (Bisa Banyak, WebP)</label>
                        <input type="file" name="fotos[]" multiple accept="image/jpeg,image/png,image/jpg,image/webp" class="w-full text-xs text-slate-600">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Tanggal Foto <span class="text-rose-500">*</span></label>
                            <input type="date" name="tanggal" x-model="editGalleryData.tanggal" required class="w-full text-xs border border-slate-200 rounded-xl p-2.5">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Lokasi</label>
                            <input type="text" name="lokasi" x-model="editGalleryData.lokasi" class="w-full text-xs border border-slate-200 rounded-xl p-2.5">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Caption</label>
                        <textarea name="caption" rows="3" x-model="editGalleryData.caption" class="w-full text-xs border border-slate-200 rounded-xl p-2.5"></textarea>
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 cursor-pointer">
                            <input type="checkbox" name="is_published" value="1" x-model="editGalleryData.is_published" class="rounded border-slate-300 text-[#155E4B]">
                            <span>Publikasikan</span>
                        </label>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="editGalleryModal = false" class="text-xs font-bold text-slate-500 px-4 py-2 rounded-full hover:bg-slate-100">Batal</button>
                            <button type="submit" class="text-xs font-extrabold bg-[#155E4B] hover:bg-[#0E4436] text-white px-5 py-2 rounded-full">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
