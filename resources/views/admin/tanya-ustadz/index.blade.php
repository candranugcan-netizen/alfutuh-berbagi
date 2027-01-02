<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-slate-800 leading-tight">Kelola Tanya Ustadz</h2>
            </div>
            <a href="{{ route('islami.tanya-ustadz.index') }}" target="_blank"
               class="inline-flex items-center gap-1.5 text-xs font-bold bg-[#F0F6FA] hover:bg-[#E2EEF6] text-[#2B5B84] border border-[#D6E6F2] px-4 py-2 rounded-full transition self-start sm:self-auto">
                <span>Lihat Halaman Publik</span>
            </a>
        </div>
    </x-slot>

    <div class="space-y-5"
         x-data="{
             activeTab: @js($activeTab),
             editModal: false,
             editUrl: '',
             editData: {
                 category_id: '',
                 judul: '',
                 pertanyaan: '',
                 status: 'pending',
                 ustadz_penjawab: '',
                 jawaban: '',
                 catatan_admin: '',
                 is_published: false,
                 user_label: 'Anonim'
             },
             openEdit(item, url) {
                 this.editUrl = url;
                 this.editData = {
                     category_id: item.category_id || '',
                     judul: item.judul || '',
                     pertanyaan: item.pertanyaan || '',
                     status: item.status || 'pending',
                     ustadz_penjawab: item.ustadz_penjawab || '',
                     jawaban: item.jawaban || '',
                     catatan_admin: item.catatan_admin || '',
                     is_published: item.status === 'answered' ? Boolean(item.is_published) : true,
                     user_label: item.user_label || 'Anonim (akun dihapus)'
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
                <p class="font-extrabold">Tabel Tanya Ustadz belum tersedia di database.</p>
                <p>Jalankan migrasi terlebih dahulu (melalui <code>php artisan migrate</code> atau rute <code>/migrasi-aman-12345</code>) agar fitur ini aktif.</p>
            </div>
        @endif

        <!-- Ringkasan Status -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-3">
            <a href="{{ route('admin.tanya-ustadz.index', ['status' => 'pending']) }}"
               class="bg-white rounded-2xl border {{ $statusFilter === 'pending' ? 'border-amber-400 ring-1 ring-amber-200' : 'border-slate-100' }} p-3.5 shadow-xs transition">
                <p class="text-[10px] font-bold uppercase tracking-wider text-amber-700">Menunggu Kurasi</p>
                <p class="text-xl font-black text-slate-900 mt-0.5">{{ $counts['pending'] }}</p>
            </a>
            <a href="{{ route('admin.tanya-ustadz.index', ['status' => 'approved']) }}"
               class="bg-white rounded-2xl border {{ $statusFilter === 'approved' ? 'border-sky-400 ring-1 ring-sky-200' : 'border-slate-100' }} p-3.5 shadow-xs transition">
                <p class="text-[10px] font-bold uppercase tracking-wider text-sky-700">Menunggu Jawaban</p>
                <p class="text-xl font-black text-slate-900 mt-0.5">{{ $counts['approved'] }}</p>
            </a>
            <a href="{{ route('admin.tanya-ustadz.index', ['status' => 'answered']) }}"
               class="bg-white rounded-2xl border {{ $statusFilter === 'answered' ? 'border-emerald-400 ring-1 ring-emerald-200' : 'border-slate-100' }} p-3.5 shadow-xs transition">
                <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-700">Sudah Dijawab</p>
                <p class="text-xl font-black text-slate-900 mt-0.5">{{ $counts['answered'] }}</p>
            </a>
            <a href="{{ route('admin.tanya-ustadz.index', ['status' => 'rejected']) }}"
               class="bg-white rounded-2xl border {{ $statusFilter === 'rejected' ? 'border-rose-400 ring-1 ring-rose-200' : 'border-slate-100' }} p-3.5 shadow-xs transition">
                <p class="text-[10px] font-bold uppercase tracking-wider text-rose-700">Ditolak</p>
                <p class="text-xl font-black text-slate-900 mt-0.5">{{ $counts['rejected'] }}</p>
            </a>
        </div>

        <!-- Tabs -->
        <div class="grid grid-cols-2 gap-2 bg-white p-1.5 rounded-2xl border border-slate-100 shadow-xs">
            <a href="{{ route('admin.tanya-ustadz.index', ['tab' => 'pertanyaan']) }}"
               class="py-2.5 px-3 rounded-xl text-xs text-center transition flex items-center justify-center gap-2 {{ $activeTab === 'pertanyaan' ? 'bg-[#2B5B84] text-white font-extrabold shadow-xs' : 'text-slate-600 hover:bg-slate-50 font-bold' }}">
                <span>Daftar Pertanyaan</span>
                <span class="text-[10px] px-1.5 py-0.5 rounded-full {{ $activeTab === 'pertanyaan' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $counts['all'] }}</span>
            </a>
            <a href="{{ route('admin.tanya-ustadz.index', ['tab' => 'kategori']) }}"
               class="py-2.5 px-3 rounded-xl text-xs text-center transition flex items-center justify-center gap-2 {{ $activeTab === 'kategori' ? 'bg-[#2B5B84] text-white font-extrabold shadow-xs' : 'text-slate-600 hover:bg-slate-50 font-bold' }}">
                <span>Kelola Kategori</span>
                <span class="text-[10px] px-1.5 py-0.5 rounded-full {{ $activeTab === 'kategori' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $categories->count() }}</span>
            </a>
        </div>

        @if($activeTab === 'pertanyaan')
            <!-- Filter Bar -->
            <form action="{{ route('admin.tanya-ustadz.index') }}" method="GET"
                  class="bg-white rounded-2xl border border-slate-100 p-3.5 shadow-xs flex flex-col md:flex-row gap-2.5">
                <input type="text"
                       name="q"
                       value="{{ $search }}"
                       placeholder="Cari judul, isi pertanyaan, jawaban, atau nama ustadz..."
                       class="flex-1 text-xs rounded-xl border border-slate-200 focus:border-[#2B5B84] focus:ring-[#2B5B84]">

                <select name="status" class="text-xs rounded-xl border border-slate-200 focus:border-[#2B5B84] focus:ring-[#2B5B84]">
                    <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="pending" {{ $statusFilter === 'pending' ? 'selected' : '' }}>Menunggu Kurasi</option>
                    <option value="approved" {{ $statusFilter === 'approved' ? 'selected' : '' }}>Menunggu Jawaban</option>
                    <option value="answered" {{ $statusFilter === 'answered' ? 'selected' : '' }}>Sudah Dijawab</option>
                    <option value="rejected" {{ $statusFilter === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>

                <select name="category_id" class="text-xs rounded-xl border border-slate-200 focus:border-[#2B5B84] focus:ring-[#2B5B84]">
                    <option value="0">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $categoryFilter === $cat->id ? 'selected' : '' }}>{{ $cat->nama }}</option>
                    @endforeach
                </select>

                <button type="submit"
                        class="bg-[#2B5B84] hover:bg-[#1E4363] text-white font-bold text-xs px-5 py-2.5 rounded-xl transition shrink-0">
                    Filter
                </button>
            </form>

            <!-- List Pertanyaan -->
            <div class="space-y-3">
                @forelse($questions as $item)
                    @php
                        $payload = [
                            'category_id' => $item->category_id,
                            'judul' => $item->judul,
                            'pertanyaan' => $item->pertanyaan,
                            'status' => $item->status,
                            'ustadz_penjawab' => $item->ustadz_penjawab,
                            'jawaban' => $item->jawaban,
                            'catatan_admin' => $item->catatan_admin,
                            'is_published' => (bool) $item->is_published,
                            'user_label' => $item->user ? ($item->user->name . ' (' . $item->user->email . ')') : 'Anonim (akun dihapus)',
                        ];
                    @endphp
                    <article class="bg-white rounded-2xl border border-slate-100 p-4 sm:p-5 shadow-xs space-y-3">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-[10px] font-extrabold uppercase tracking-wider bg-[#F0F6FA] text-[#2B5B84] border border-[#D6E6F2] px-2.5 py-0.5 rounded-full">
                                    {{ $item->category?->nama ?? 'Umum' }}
                                </span>
                                <span class="text-[10px] font-extrabold px-2.5 py-0.5 rounded-full border {{ $item->status_badge_class }}">
                                    {{ $item->status_label }}
                                </span>
                            </div>
                            <span class="text-[11px] font-semibold text-slate-400">
                                {{ $item->created_at?->translatedFormat('d M Y, H:i') }}
                            </span>
                        </div>

                        <div class="space-y-1">
                            <h3 class="text-sm font-extrabold text-slate-900">{{ $item->judul }}</h3>
                            <p class="text-xs text-slate-600 leading-relaxed line-clamp-3">{{ $item->pertanyaan }}</p>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-slate-100 text-[11px]">
                            <div class="text-slate-500 space-y-0.5">
                                <p>Akun pengirim (hanya admin): <strong class="text-slate-700">{{ $item->user?->name ?? 'Akun dihapus' }}</strong> <span class="text-slate-400">— tampil anonim di publik</span></p>
                                @if($item->ustadz_penjawab)
                                    <p>Penjawab: <strong class="text-[#155E4B]">{{ $item->ustadz_penjawab }}</strong></p>
                                @endif
                            </div>

                            <div class="flex items-center gap-2">
                                @if($item->status === 'answered' && $item->is_published)
                                    <a href="{{ route('islami.tanya-ustadz.show', $item->slug) }}"
                                       target="_blank"
                                       class="text-xs font-bold text-[#2B5B84] bg-[#F0F6FA] hover:bg-[#E2EEF6] px-3 py-1.5 rounded-lg transition">
                                        Lihat
                                    </a>
                                @endif

                                <button type="button"
                                        @click="openEdit(@js($payload), @js(route('admin.tanya-ustadz.update', $item->id)))"
                                        class="text-xs font-bold text-white bg-[#155E4B] hover:bg-[#0E4436] px-3.5 py-1.5 rounded-lg transition">
                                    Kurasi / Jawab
                                </button>

                                <form action="{{ route('admin.tanya-ustadz.destroy', $item->id) }}" method="POST"
                                      onsubmit="return confirm('Hapus pertanyaan ini secara permanen?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-lg transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="bg-white rounded-2xl border border-slate-100 p-10 text-center text-xs text-slate-500">
                        Belum ada pertanyaan yang sesuai filter.
                    </div>
                @endforelse
            </div>

            @if(is_object($questions) && method_exists($questions, 'links') && $questions->hasPages())
                <div class="pt-2">{{ $questions->links() }}</div>
            @endif
        @else
            <!-- Tab Kelola Kategori -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
                <form action="{{ route('admin.tanya-ustadz.categories.store') }}" method="POST"
                      class="lg:col-span-4 bg-white rounded-2xl border border-slate-100 p-4 sm:p-5 shadow-xs space-y-3 self-start">
                    @csrf
                    <h3 class="text-sm font-extrabold text-slate-900">Tambah Kategori Baru</h3>
                    <div class="space-y-1">
                        <label for="cat-nama" class="text-xs font-bold text-slate-700">Nama Kategori</label>
                        <input id="cat-nama" type="text" name="nama" required maxlength="100"
                               placeholder="Contoh: Zakat & Waris"
                               class="w-full text-xs rounded-xl border border-slate-200 focus:border-[#2B5B84] focus:ring-[#2B5B84]">
                    </div>
                    <div class="space-y-1">
                        <label for="cat-urutan" class="text-xs font-bold text-slate-700">Urutan</label>
                        <input id="cat-urutan" type="number" name="urutan" min="0" max="999" value="{{ $categories->count() + 1 }}"
                               class="w-full text-xs rounded-xl border border-slate-200 focus:border-[#2B5B84] focus:ring-[#2B5B84]">
                    </div>
                    <button type="submit"
                            class="w-full bg-[#155E4B] hover:bg-[#0E4436] text-white font-bold text-xs py-2.5 rounded-xl transition">
                        Simpan Kategori
                    </button>
                </form>

                <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-100 p-4 sm:p-5 shadow-xs space-y-2.5">
                    <h3 class="text-sm font-extrabold text-slate-900">Daftar Kategori</h3>
                    @forelse($categories as $cat)
                        <div class="flex items-center justify-between gap-3 p-3 rounded-xl border border-slate-100 bg-slate-50/70">
                            <div class="min-w-0">
                                <p class="text-xs font-extrabold text-slate-900">{{ $cat->nama }}</p>
                                <p class="text-[11px] text-slate-500">Slug: <code>{{ $cat->slug }}</code> • {{ $cat->questions_count }} pertanyaan</p>
                            </div>
                            <form action="{{ route('admin.tanya-ustadz.categories.destroy', $cat->id) }}" method="POST"
                                  onsubmit="return confirm('Hapus kategori {{ $cat->nama }}? Pertanyaan terkait tetap tersimpan tanpa kategori.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-rose-700 hover:bg-rose-50 px-3 py-1.5 rounded-lg transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500 py-4 text-center">Belum ada kategori.</p>
                    @endforelse
                </div>
            </div>
        @endif

        <!-- Modal Kurasi & Jawab Pertanyaan -->
        <div x-show="editModal"
             x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6 bg-slate-900/60"
             style="display: none;">
            <div @click.away="editModal = false"
                 class="bg-white rounded-2xl max-w-2xl w-full max-h-[92vh] flex flex-col overflow-hidden shadow-2xl border border-slate-200">
                <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between shrink-0 bg-slate-50">
                    <div class="min-w-0">
                        <h3 class="text-sm font-extrabold text-slate-900">Kurasi &amp; Jawaban Ustadz</h3>
                        <p class="text-[11px] text-slate-500 truncate">Pengirim (internal): <span x-text="editData.user_label"></span></p>
                    </div>
                    <button type="button" @click="editModal = false"
                            class="w-8 h-8 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-200/70 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form :action="editUrl" method="POST" class="flex-1 min-h-0 overflow-y-auto p-5 space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="space-y-1">
                            <label class="text-xs font-bold text-slate-700">Kategori</label>
                            <select name="category_id" x-model="editData.category_id" required
                                    class="w-full text-xs rounded-xl border border-slate-200 focus:border-[#2B5B84] focus:ring-[#2B5B84]">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-1">
                            <label class="text-xs font-bold text-slate-700">Status Kurasi</label>
                            <select name="status" x-model="editData.status" required
                                    class="w-full text-xs rounded-xl border border-slate-200 focus:border-[#2B5B84] focus:ring-[#2B5B84]">
                                <option value="pending">Menunggu Kurasi</option>
                                <option value="approved">Disetujui (Menunggu Jawaban)</option>
                                <option value="answered">Sudah Dijawab</option>
                                <option value="rejected">Ditolak</option>
                            </select>
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-700">Judul Pertanyaan</label>
                        <input type="text" name="judul" x-model="editData.judul" required maxlength="255"
                               class="w-full text-xs rounded-xl border border-slate-200 focus:border-[#2B5B84] focus:ring-[#2B5B84]">
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-700">Isi Pertanyaan</label>
                        <textarea name="pertanyaan" rows="3" x-model="editData.pertanyaan" required
                                  class="w-full text-xs rounded-xl border border-slate-200 focus:border-[#2B5B84] focus:ring-[#2B5B84]"></textarea>
                    </div>

                    <div class="border-t border-slate-100 pt-3 space-y-3">
                        <div class="space-y-1">
                            <label class="text-xs font-bold text-slate-700">Nama Ustadz Penjawab (Opsional)</label>
                            <input type="text" name="ustadz_penjawab" x-model="editData.ustadz_penjawab" maxlength="150"
                                   placeholder="Contoh: Ustadz Fulan, Lc. (kosongkan untuk 'Tim Asatidz Al Futuh')"
                                   class="w-full text-xs rounded-xl border border-slate-200 focus:border-[#155E4B] focus:ring-[#155E4B]">
                        </div>

                        <div class="space-y-1">
                            <label class="text-xs font-bold text-slate-700">Jawaban Ustadz</label>
                            <textarea name="jawaban" rows="6" x-model="editData.jawaban"
                                      placeholder="Tuliskan jawaban lengkap beserta dalil/rujukan..."
                                      class="w-full text-xs rounded-xl border border-slate-200 focus:border-[#155E4B] focus:ring-[#155E4B]"></textarea>
                            <p class="text-[11px] text-slate-400">Wajib diisi jika status diubah ke <strong>Sudah Dijawab</strong>.</p>
                        </div>

                        <label x-show="editData.status === 'answered'" class="flex items-center gap-2 cursor-pointer select-none">
                            <input type="checkbox" name="is_published" value="1" x-model="editData.is_published"
                                   class="w-4 h-4 rounded border-slate-300 text-[#155E4B] focus:ring-[#155E4B]">
                            <span class="text-xs font-bold text-slate-800">Tampilkan di halaman publik Tanya Ustadz (anonim)</span>
                        </label>
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-700">Catatan Admin untuk Penanya (Opsional)</label>
                        <textarea name="catatan_admin" rows="2" x-model="editData.catatan_admin"
                                  placeholder="Misal: alasan penolakan atau informasi tambahan untuk penanya di halaman Pertanyaan Saya..."
                                  class="w-full text-xs rounded-xl border border-slate-200 focus:border-[#2B5B84] focus:ring-[#2B5B84]"></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                        <button type="button" @click="editModal = false"
                                class="text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 px-4 py-2.5 rounded-xl transition">
                            Batal
                        </button>
                        <button type="submit"
                                class="text-xs font-bold text-white bg-[#155E4B] hover:bg-[#0E4436] px-5 py-2.5 rounded-xl transition">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
