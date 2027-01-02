<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-slate-800 leading-tight">Kelola Event &amp; Pendaftaran</h2>
            </div>
            <a href="{{ route('events.index') }}" target="_blank"
               class="inline-flex items-center gap-1.5 text-xs font-bold bg-[#EAF5EE] hover:bg-[#DCEEE5] text-[#155E4B] border border-[#D2E6DC] px-4 py-2 rounded-full transition self-start sm:self-auto">
                <span>Lihat Halaman Event</span>
            </a>
        </div>
    </x-slot>

    <div class="space-y-5"
         x-data="{
             showForm: false,
             newSponsors: [{ nama: '' }],
             editModal: false,
             editUrl: '',
             editNewSponsors: [],
             editData: {
                 judul: '',
                 pemateri: '',
                 tanggal: '',
                 waktu: '',
                 lokasi: '',
                 kuota: '',
                 deskripsi: '',
                 poster: '',
                 is_registration_open: false,
                 has_quiz: false,
                 registration_closed_at: '',
                 is_published: true,
                 sponsors: [],
                 delete_sponsors: []
             },
             addNewSponsor() {
                 this.newSponsors.push({ nama: '' });
             },
             removeNewSponsor(idx) {
                 this.newSponsors.splice(idx, 1);
             },
             addEditNewSponsor() {
                 this.editNewSponsors.push({ nama: '' });
             },
             removeEditNewSponsor(idx) {
                 this.editNewSponsors.splice(idx, 1);
             },
             openEdit(item, url) {
                 this.editUrl = url;
                 this.editNewSponsors = [];
                 this.editData = {
                     judul: item.judul || '',
                     pemateri: item.pemateri || '',
                     tanggal: item.tanggal || '',
                     waktu: item.waktu || '',
                     lokasi: item.lokasi || '',
                     kuota: item.kuota || '',
                     deskripsi: item.deskripsi || '',
                     poster: item.poster || '',
                     is_registration_open: Boolean(item.is_registration_open),
                     has_quiz: Boolean(item.has_quiz),
                     registration_closed_at: item.registration_closed_at || '',
                     is_published: Boolean(item.is_published),
                     sponsors: item.sponsors || [],
                     delete_sponsors: []
                 };
                 this.editModal = true;
             }
         }">

        <!-- Form Tambah Event -->
        <div class="bg-white p-3.5 sm:p-5 rounded-3xl border border-slate-100 shadow-xs space-y-4">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h3 class="font-extrabold text-sm sm:text-base text-slate-800">Daftar Event</h3>
                    <p class="text-[11px] text-slate-400">Total {{ $events->total() }} event tersimpan</p>
                </div>
                <button type="button" @click="showForm = !showForm"
                        class="text-xs font-extrabold bg-[#155E4B] hover:bg-[#0E4436] text-white px-4 sm:px-5 py-2.5 rounded-full shadow-xs transition active:scale-95 shrink-0">
                    <span x-text="showForm ? 'Tutup Form' : '+ Tambah Event'"></span>
                </button>
            </div>

            <form x-show="showForm" x-cloak action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data"
                  data-upload-progress="true" data-max-file-mb="5" data-max-files="15"
                  class="space-y-4 pt-3 border-t border-slate-100">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Judul Event <span class="text-rose-500">*</span></label>
                        <input type="text" name="judul" required placeholder="Contoh: Tabligh Akbar & Santunan Yatim"
                               class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#155E4B] focus:ring-[#155E4B]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Pemateri / Pengisi Acara</label>
                        <input type="text" name="pemateri" placeholder="Contoh: Ustadz Fulan, Lc."
                               class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#155E4B] focus:ring-[#155E4B]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Tanggal</label>
                        <input type="date" name="tanggal" value="{{ now()->toDateString() }}"
                               class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#155E4B] focus:ring-[#155E4B]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Waktu</label>
                        <input type="text" name="waktu" placeholder="08:00 - 11:30 WIB"
                               class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#155E4B] focus:ring-[#155E4B]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Lokasi</label>
                        <input type="text" name="lokasi" placeholder="Masjid Al Futuh"
                               class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#155E4B] focus:ring-[#155E4B]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Kuota Peserta (Opsional)</label>
                        <input type="number" name="kuota" min="1" placeholder="Kosong = Tanpa batas"
                               class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#155E4B] focus:ring-[#155E4B]">
                    </div>
                </div>

                <div class="bg-[#F8FAF8] border border-slate-200 rounded-2xl p-3.5 grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="space-y-1.5">
                        <label class="block text-[11px] font-bold text-slate-600 uppercase">Upload Poster Event (JPG/PNG/WebP, Maks 5 MB)</label>
                        <input type="file" name="poster" accept="image/*"
                               class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3.5 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#EAF5EE] file:text-[#155E4B] hover:file:bg-[#DCEEE5]">
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-[11px] font-bold text-slate-600 uppercase">Tutup Pendaftaran Pada (Tanggal &amp; Jam, Opsional)</label>
                        <input type="datetime-local" name="registration_closed_at"
                               class="w-full text-xs border border-slate-200 rounded-xl p-2 bg-white focus:border-[#155E4B] focus:ring-[#155E4B]">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Informasi Lengkap / Deskripsi Event</label>
                    <textarea name="deskripsi" rows="4" placeholder="Tuliskan detail acara, syarat peserta, fasilitas, atau catatan penting..."
                              class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#155E4B] focus:ring-[#155E4B]"></textarea>
                </div>

                <!-- Sponsor Kajian / Event -->
                <div class="bg-[#F0F6FA] border border-[#D6E6F2] rounded-2xl p-4 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <h4 class="text-xs font-extrabold text-[#2B5B84]">Sponsor Kajian / Event</h4>
                            <p class="text-[11px] text-slate-500">Logo sponsor akan tampil dengan bingkai bulat berjejer di bagian atas halaman pendaftaran.</p>
                        </div>
                        <button type="button" @click="addNewSponsor()"
                                class="text-[11px] font-extrabold bg-[#2B5B84] hover:bg-[#1E4363] text-white px-3.5 py-1.5 rounded-full shrink-0 transition">
                            + Tambah Sponsor
                        </button>
                    </div>

                    <div class="space-y-2.5">
                        <template x-for="(sp, idx) in newSponsors" :key="idx">
                            <div class="bg-white border border-[#D6E6F2] rounded-xl p-3 grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-center">
                                <div class="sm:col-span-5">
                                    <input type="text" :name="`sponsors[${idx}][nama]`" x-model="sp.nama"
                                           placeholder="Nama Sponsor (misal: Toko Berkah)"
                                           class="w-full text-xs border border-slate-200 rounded-xl p-2">
                                </div>
                                <div class="sm:col-span-6">
                                    <input type="file" :name="`sponsors[${idx}][logo]`" accept="image/*"
                                           class="w-full text-[11px] text-slate-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-full file:border-0 file:text-[11px] file:font-bold file:bg-[#F0F6FA] file:text-[#2B5B84]">
                                </div>
                                <div class="sm:col-span-1 flex justify-end">
                                    <button type="button" @click="removeNewSponsor(idx)" x-show="newSponsors.length > 1"
                                            class="text-xs font-bold text-rose-600 hover:bg-rose-50 px-2 py-1 rounded-lg">
                                        ✕
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                    <div class="flex flex-wrap items-center gap-4">
                        <label class="inline-flex items-center gap-2 text-xs font-bold text-[#155E4B] cursor-pointer">
                            <input type="checkbox" name="is_registration_open" value="1" checked class="rounded border-slate-300 text-[#155E4B] focus:ring-[#155E4B]">
                            <span>Aktifkan Tombol Pendaftaran</span>
                        </label>
                        <label class="inline-flex items-center gap-2 text-xs font-bold text-[#2B5B84] cursor-pointer">
                            <input type="checkbox" name="has_quiz" value="1" class="rounded border-slate-300 text-[#2B5B84] focus:ring-[#2B5B84]">
                            <span>Tersedia Quiz</span>
                        </label>
                        <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 cursor-pointer">
                            <input type="checkbox" name="is_published" value="1" checked class="rounded border-slate-300 text-[#155E4B] focus:ring-[#155E4B]">
                            <span>Tampilkan ke Publik</span>
                        </label>
                    </div>
                    <button type="submit" class="bg-[#155E4B] hover:bg-[#0E4436] text-white font-extrabold text-xs px-6 py-2.5 rounded-full shadow-sm active:scale-95 transition">
                        Simpan Event
                    </button>
                </div>
            </form>
        </div>

        <!-- Daftar Event (Ringkas) -->
        <div class="space-y-2.5">
            @forelse($events as $item)
                <div class="bg-white rounded-2xl border border-slate-100 p-3.5 sm:p-4 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        @if($item->poster)
                            <img src="{{ $item->poster_url }}" alt="{{ $item->judul }}"
                                 class="w-16 h-16 sm:w-20 sm:h-20 shrink-0 rounded-2xl object-cover bg-slate-100 border border-slate-200">
                        @else
                            <div class="w-16 h-16 sm:w-20 sm:h-20 shrink-0 rounded-2xl bg-[#EAF5EE] text-[#155E4B] border border-[#D2E6DC] flex items-center justify-center font-black text-xs">
                                EVENT
                            </div>
                        @endif

                        <div class="min-w-0 space-y-1">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded-full {{ $item->is_registration_open ? 'bg-[#EAF5EE] text-[#155E4B]' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $item->is_registration_open ? 'Daftar Aktif' : 'Info Saja' }}
                                </span>
                                @if(!$item->is_published)
                                    <span class="text-[10px] font-bold bg-amber-50 text-amber-700 px-2 py-0.5 rounded-full">Draft</span>
                                @endif
                                @if($item->tanggal)
                                    <span class="text-[11px] font-bold text-slate-400">{{ $item->tanggal->translatedFormat('d M Y') }}</span>
                                @endif
                            </div>

                            <h4 class="font-extrabold text-sm text-slate-800 truncate">{{ $item->judul }}</h4>

                            <p class="text-[11px] text-slate-500 truncate">
                                {{ $item->lokasi ?: ($item->pemateri ?: 'Yayasan Al Futuh') }}
                                @if($item->sponsors->count() > 0)
                                    • {{ $item->sponsors->count() }} Sponsor
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5 shrink-0 pt-2 sm:pt-0 border-t sm:border-t-0 border-slate-100">
                        <form action="{{ route('admin.events.toggle-registration', $item->id) }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="text-[11px] font-bold px-3 py-1.5 rounded-full border transition {{ $item->is_registration_open ? 'bg-amber-50 text-amber-800 border-amber-200 hover:bg-amber-100' : 'bg-[#EAF5EE] text-[#155E4B] border-[#D2E6DC] hover:bg-[#DCEEE5]' }}">
                                {{ $item->is_registration_open ? 'Tutup Daftar' : 'Buka Daftar' }}
                            </button>
                        </form>

                        <a href="{{ route('admin.events.registrations', $item->id) }}"
                           class="text-[11px] font-extrabold text-[#2B5B84] bg-[#F0F6FA] hover:bg-[#E2EEF6] border border-[#D6E6F2] px-3 py-1.5 rounded-full transition">
                            Peserta ({{ $item->registrations_count }})
                        </a>

                        @if($item->has_quiz)
                            <a href="{{ route('admin.events.quiz', $item->id) }}"
                               class="text-[11px] font-extrabold text-amber-800 bg-amber-50 hover:bg-amber-100 border border-amber-200 px-3 py-1.5 rounded-full transition">
                                Quiz ({{ $item->quiz_questions_count ?? 0 }})
                            </a>
                        @endif

                        @php
                            $eventEditPayload = [
                                'judul' => $item->judul,
                                'pemateri' => $item->pemateri,
                                'tanggal' => $item->tanggal ? $item->tanggal->format('Y-m-d') : '',
                                'waktu' => $item->waktu,
                                'lokasi' => $item->lokasi,
                                'kuota' => $item->kuota,
                                'deskripsi' => $item->deskripsi,
                                'poster' => $item->poster,
                                'is_registration_open' => (bool) $item->is_registration_open,
                                'has_quiz' => (bool) $item->has_quiz,
                                'registration_closed_at' => $item->registration_closed_at ? $item->registration_closed_at->format('Y-m-d\TH:i') : '',
                                'is_published' => (bool) $item->is_published,
                                'sponsors' => $item->sponsors->map(fn ($s) => [
                                    'id' => $s->id,
                                    'nama' => $s->nama,
                                    'logo' => $s->logo,
                                ])->values()->all(),
                            ];
                        @endphp
                        <button type="button"
                                @click='openEdit(@json($eventEditPayload), "{{ route('admin.events.update', $item->id) }}")'
                                class="text-[11px] font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 px-3 py-1.5 rounded-full transition">
                            Edit
                        </button>

                        <form action="{{ route('admin.events.destroy', $item->id) }}" method="POST"
                              onsubmit="return confirmSubmit(event, { title: 'Hapus Event?', text: 'Event beserta poster, sponsor, dan data pesertanya akan dihapus.', icon: 'warning', confirmButtonText: 'Ya, Hapus!', danger: true })">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-[11px] font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-full transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="bg-white p-10 text-center rounded-3xl border border-slate-100 text-xs text-slate-400">
                    Belum ada event. Klik <strong>+ Tambah Event</strong> untuk mulai membuat event baru.
                </div>
            @endforelse
        </div>

        @if(method_exists($events, 'links'))
            <div class="pt-2">{{ $events->links() }}</div>
        @endif

        <!-- Modal Edit Event -->
        <div x-show="editModal" x-cloak class="fixed inset-0 z-[60] overflow-y-auto flex items-start sm:items-center justify-center p-4 pb-24 sm:pb-4 bg-slate-900/60 backdrop-blur-xs" style="display: none;">
            <div @click.away="editModal = false" class="bg-white rounded-3xl max-w-xl w-full p-5 sm:p-6 shadow-2xl border border-slate-100 space-y-4 max-h-[84vh] sm:max-h-[90vh] overflow-y-auto my-auto">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h4 class="font-extrabold text-sm text-slate-800">Edit Event</h4>
                    <button type="button" @click="editModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
                </div>

                <form :action="editUrl" method="POST" enctype="multipart/form-data"
                      data-upload-progress="true" data-max-file-mb="5" data-max-files="15"
                      class="space-y-3">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Judul Event</label>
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

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Waktu</label>
                            <input type="text" name="waktu" x-model="editData.waktu" class="w-full text-xs border border-slate-200 rounded-xl p-2.5">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Lokasi</label>
                            <input type="text" name="lokasi" x-model="editData.lokasi" class="w-full text-xs border border-slate-200 rounded-xl p-2.5">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Kuota</label>
                            <input type="number" name="kuota" x-model="editData.kuota" min="1" class="w-full text-xs border border-slate-200 rounded-xl p-2.5">
                        </div>
                    </div>

                    <div class="bg-[#F8FAF8] border border-slate-200 rounded-2xl p-3 grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="space-y-1.5">
                            <label class="block text-[11px] font-bold text-slate-600 uppercase">Ganti Poster Event (Opsional)</label>
                            <input type="file" name="poster" accept="image/*"
                                   class="w-full text-xs text-slate-600 file:mr-3 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#EAF5EE] file:text-[#155E4B]">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-[11px] font-bold text-slate-600 uppercase">Tutup Pendaftaran Pada (Tanggal &amp; Jam)</label>
                            <input type="datetime-local" name="registration_closed_at" x-model="editData.registration_closed_at"
                                   class="w-full text-xs border border-slate-200 rounded-xl p-2 bg-white">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Deskripsi Lengkap</label>
                        <textarea name="deskripsi" rows="4" x-model="editData.deskripsi" class="w-full text-xs border border-slate-200 rounded-xl p-2.5"></textarea>
                    </div>

                    <!-- Sponsor Saat Ini & Tambah Baru -->
                    <div class="bg-[#F0F6FA] border border-[#D6E6F2] rounded-2xl p-3.5 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-extrabold text-[#2B5B84]">Sponsor Event</span>
                            <button type="button" @click="addEditNewSponsor()" class="text-[11px] font-extrabold bg-[#2B5B84] text-white px-3 py-1 rounded-full">
                                + Tambah Sponsor
                            </button>
                        </div>

                        <template x-if="editData.sponsors.length > 0">
                            <div class="space-y-1.5">
                                <template x-for="sp in editData.sponsors" :key="sp.id">
                                    <div class="flex items-center justify-between bg-white border border-[#D6E6F2] rounded-xl px-3 py-2 text-xs">
                                        <div class="flex items-center gap-2">
                                            <template x-if="sp.logo">
                                                <img :src="'/storage/' + sp.logo" class="w-6 h-6 rounded-full object-cover">
                                            </template>
                                            <span class="font-bold text-slate-700" x-text="sp.nama"></span>
                                        </div>
                                        <label class="inline-flex items-center gap-1 text-rose-600 font-bold cursor-pointer">
                                            <input type="checkbox" name="delete_sponsors[]" :value="sp.id" class="rounded border-slate-300 text-rose-600">
                                            <span>Hapus</span>
                                        </label>
                                    </div>
                                </template>
                            </div>
                        </template>

                        <template x-for="(sp, idx) in editNewSponsors" :key="idx">
                            <div class="bg-white border border-[#D6E6F2] rounded-xl p-2.5 grid grid-cols-1 sm:grid-cols-12 gap-2 items-center">
                                <div class="sm:col-span-5">
                                    <input type="text" :name="`sponsors[${idx}][nama]`" x-model="sp.nama" placeholder="Nama Sponsor" class="w-full text-xs border border-slate-200 rounded-xl p-2">
                                </div>
                                <div class="sm:col-span-6">
                                    <input type="file" :name="`sponsors[${idx}][logo]`" accept="image/*" class="w-full text-[11px] text-slate-600">
                                </div>
                                <div class="sm:col-span-1 text-right">
                                    <button type="button" @click="removeEditNewSponsor(idx)" class="text-xs font-bold text-rose-600 px-2">✕</button>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 pt-2">
                        <div class="flex flex-wrap items-center gap-4">
                            <label class="inline-flex items-center gap-2 text-xs font-bold text-[#155E4B] cursor-pointer">
                                <input type="checkbox" name="is_registration_open" value="1" x-model="editData.is_registration_open" class="rounded border-slate-300 text-[#155E4B]">
                                <span>Tombol Daftar Aktif</span>
                            </label>
                            <label class="inline-flex items-center gap-2 text-xs font-bold text-[#2B5B84] cursor-pointer">
                                <input type="checkbox" name="has_quiz" value="1" x-model="editData.has_quiz" class="rounded border-slate-300 text-[#2B5B84]">
                                <span>Tersedia Quiz</span>
                            </label>
                            <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 cursor-pointer">
                                <input type="checkbox" name="is_published" value="1" x-model="editData.is_published" class="rounded border-slate-300 text-[#155E4B]">
                                <span>Publikasikan</span>
                            </label>
                        </div>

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
