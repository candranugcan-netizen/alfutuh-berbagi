<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-slate-800 leading-tight">Kelola Quiz Event</h2>
                <p class="text-xs text-slate-500">{{ $event->judul }} • {{ $questions->count() }} Soal Tersimpan</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if($questions->count() > 0)
                    <a href="{{ route('events.quiz', $event->slug) }}" target="_blank"
                       class="inline-flex items-center gap-1.5 text-xs font-bold bg-[#EAF5EE] hover:bg-[#DCEEE5] text-[#155E4B] border border-[#D2E6DC] px-4 py-2 rounded-full transition">
                        <span>Lihat Halaman Quiz</span>
                    </a>
                @endif
                <a href="{{ route('admin.events.index') }}"
                   class="inline-flex items-center gap-1.5 text-xs font-bold bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-full transition">
                    <span>Kembali ke Event</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-5"
         x-data="{
             showManualForm: false,
             editModal: false,
             editUrl: '',
             editData: {
                 pertanyaan: '',
                 pilihan_a: '',
                 pilihan_b: '',
                 pilihan_c: '',
                 pilihan_d: '',
                 pilihan_e: '',
                 jawaban_benar: 'A'
             },
             openEdit(q, url) {
                 this.editUrl = url;
                 this.editData = {
                     pertanyaan: q.pertanyaan || '',
                     pilihan_a: q.pilihan_a || '',
                     pilihan_b: q.pilihan_b || '',
                     pilihan_c: q.pilihan_c || '',
                     pilihan_d: q.pilihan_d || '',
                     pilihan_e: q.pilihan_e || '',
                     jawaban_benar: q.jawaban_benar || 'A'
                 };
                 this.editModal = true;
             }
         }">

        <!-- 0. Pengaturan Token Quiz Tertutup -->
        <div class="bg-white p-4 sm:p-6 rounded-3xl border border-amber-200 shadow-xs space-y-3"
             x-data="{
                 token: @js($event->quiz_token ?? ''),
                 copied: false,
                 copyToken() {
                     if (!this.token || !navigator.clipboard) return;
                     navigator.clipboard.writeText(this.token).then(() => {
                         this.copied = true;
                         setTimeout(() => { this.copied = false; }, 2000);
                     });
                 }
             }">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <span class="inline-block text-[10px] font-extrabold uppercase tracking-wider bg-amber-100 text-amber-800 px-2.5 py-0.5 rounded-full">
                        Quiz Tertutup (Token)
                    </span>
                    <h3 class="font-extrabold text-sm sm:text-base text-slate-800 mt-1">Token Akses Quiz</h3>
                    <p class="text-[11px] text-slate-500">Peserta wajib memasukkan token ini untuk membuka dan mengerjakan soal quiz.</p>
                </div>

                <button type="button" @click="copyToken()"
                        class="inline-flex items-center justify-center gap-1.5 text-xs font-bold bg-[#EAF5EE] hover:bg-[#DCEEE5] text-[#155E4B] border border-[#D2E6DC] px-4 py-2 rounded-full transition self-start sm:self-auto">
                    <span x-text="copied ? 'Token Disalin ✓' : 'Salin Token'"></span>
                </button>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 pt-2 border-t border-slate-100">
                <form action="{{ route('admin.events.quiz.token', $event->id) }}" method="POST" class="flex-1 flex flex-col sm:flex-row gap-2">
                    @csrf
                    <input type="text" name="quiz_token" x-model="token" required minlength="3" maxlength="30"
                           placeholder="Contoh: KAJIAN01"
                           class="flex-1 font-mono uppercase font-black tracking-widest text-sm border border-slate-200 rounded-2xl px-4 py-2.5 focus:border-[#155E4B] focus:ring-[#155E4B]">
                    <button type="submit"
                            class="bg-[#155E4B] hover:bg-[#0E4436] text-white font-extrabold text-xs px-5 py-2.5 rounded-full shadow-xs transition active:scale-95 shrink-0">
                        Simpan Token
                    </button>
                </form>

                <form action="{{ route('admin.events.quiz.token', $event->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="randomize" value="1">
                    <button type="submit"
                            class="w-full sm:w-auto bg-amber-500 hover:bg-amber-600 text-white font-extrabold text-xs px-5 py-2.5 rounded-full shadow-xs transition active:scale-95 shrink-0">
                        Acak Token
                    </button>
                </form>
            </div>
        </div>

        <!-- 1. Import Excel Quiz -->
        <div class="bg-white p-4 sm:p-6 rounded-3xl border border-slate-100 shadow-xs space-y-3.5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                <div>
                    <h3 class="font-extrabold text-sm sm:text-base text-slate-800">Import Soal Quiz via Excel</h3>
                    <p class="text-[11px] text-slate-500">Format kolom: <code class="bg-slate-100 px-1.5 py-0.5 rounded">pertanyaan, pilihan_a, pilihan_b, pilihan_c, pilihan_d, pilihan_e_opsional, jawaban_benar</code></p>
                </div>
                <a href="{{ route('admin.events.quiz.template', $event->id) }}"
                   class="inline-flex items-center justify-center gap-1.5 text-xs font-extrabold bg-[#F0F6FA] hover:bg-[#E2EEF6] text-[#2B5B84] border border-[#D6E6F2] px-4 py-2 rounded-full transition self-start sm:self-auto">
                    <span>Download Template Excel</span>
                </a>
            </div>

            <form action="{{ route('admin.events.quiz.import', $event->id) }}" method="POST" enctype="multipart/form-data"
                  class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 pt-2 border-t border-slate-100">
                @csrf
                <input type="file" name="file_excel" accept=".xlsx,.xls,.csv" required
                       class="flex-1 text-xs text-slate-600 border border-slate-200 rounded-2xl p-2 file:mr-3 file:py-1.5 file:px-3.5 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#EAF5EE] file:text-[#155E4B]">
                <button type="submit"
                        class="bg-[#2B5B84] hover:bg-[#1E4363] text-white font-extrabold text-xs px-5 py-2.5 rounded-full shadow-xs transition active:scale-95 shrink-0">
                    Import Soal Excel
                </button>
            </form>
        </div>

        <!-- 2. Tambah Soal Manual -->
        <div class="bg-white p-4 sm:p-6 rounded-3xl border border-slate-100 shadow-xs space-y-4">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h3 class="font-extrabold text-sm sm:text-base text-slate-800">Input Soal Manual</h3>
                    <p class="text-[11px] text-slate-400">Pilihan ganda 4 opsi (A-D) atau 5 opsi (A-E opsional)</p>
                </div>
                <button type="button" @click="showManualForm = !showManualForm"
                        class="text-xs font-extrabold bg-[#155E4B] hover:bg-[#0E4436] text-white px-4 py-2.5 rounded-full shadow-xs transition active:scale-95 shrink-0">
                    <span x-text="showManualForm ? 'Tutup Form' : '+ Tambah Soal Manual'"></span>
                </button>
            </div>

            <form x-show="showManualForm" x-cloak action="{{ route('admin.events.quiz.store', $event->id) }}" method="POST" class="space-y-3 pt-3 border-t border-slate-100">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Pertanyaan <span class="text-rose-500">*</span></label>
                    <textarea name="pertanyaan" rows="2" required placeholder="Tuliskan pertanyaan quiz..."
                              class="w-full text-xs border border-slate-200 rounded-xl p-2.5 focus:border-[#155E4B] focus:ring-[#155E4B]"></textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Pilihan A <span class="text-rose-500">*</span></label>
                        <input type="text" name="pilihan_a" required class="w-full text-xs border border-slate-200 rounded-xl p-2.5">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Pilihan B <span class="text-rose-500">*</span></label>
                        <input type="text" name="pilihan_b" required class="w-full text-xs border border-slate-200 rounded-xl p-2.5">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Pilihan C <span class="text-rose-500">*</span></label>
                        <input type="text" name="pilihan_c" required class="w-full text-xs border border-slate-200 rounded-xl p-2.5">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Pilihan D <span class="text-rose-500">*</span></label>
                        <input type="text" name="pilihan_d" required class="w-full text-xs border border-slate-200 rounded-xl p-2.5">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Pilihan E (Opsional)</label>
                        <input type="text" name="pilihan_e" placeholder="Kosongkan jika hanya 4 pilihan" class="w-full text-xs border border-slate-200 rounded-xl p-2.5">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Jawaban Benar <span class="text-rose-500">*</span></label>
                        <select name="jawaban_benar" required class="w-full text-xs border border-slate-200 rounded-xl p-2.5 bg-white">
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                            <option value="E">E (jika Pilihan E diisi)</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end pt-1">
                    <button type="submit" class="bg-[#155E4B] hover:bg-[#0E4436] text-white font-extrabold text-xs px-6 py-2.5 rounded-full shadow-sm active:scale-95 transition">
                        Simpan Soal
                    </button>
                </div>
            </form>
        </div>

        <!-- 3. Daftar Soal Quiz -->
        <div class="space-y-3">
            @forelse($questions as $idx => $q)
                <div class="bg-white rounded-3xl border border-slate-100 p-4 sm:p-5 shadow-xs space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="space-y-1">
                            <span class="inline-block text-[10px] font-extrabold uppercase bg-[#EAF5EE] text-[#155E4B] px-2.5 py-0.5 rounded-full">
                                Soal #{{ $idx + 1 }} • Kunci: {{ $q->jawaban_benar }}
                            </span>
                            <p class="text-xs sm:text-sm font-extrabold text-slate-800 leading-relaxed">{{ $q->pertanyaan }}</p>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button type="button"
                                    @click='openEdit(@json($q), "{{ route('admin.events.quiz.update', $q->id) }}")'
                                    class="text-[11px] font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 px-3 py-1.5 rounded-full transition">
                                Edit
                            </button>
                            <form action="{{ route('admin.events.quiz.destroy', $q->id) }}" method="POST"
                                  onsubmit="return confirmDelete(event, 'Hapus soal quiz ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[11px] font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-full transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                        @foreach($q->options as $key => $val)
                            <div class="px-3 py-2 rounded-xl border {{ $q->jawaban_benar === $key ? 'bg-[#EAF5EE] border-[#155E4B]/40 text-[#155E4B] font-bold' : 'bg-[#F8FAF8] border-slate-100 text-slate-600' }}">
                                <span class="font-extrabold">{{ $key }}.</span> {{ $val }}
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="bg-white p-10 text-center rounded-3xl border border-slate-100 text-xs text-slate-400">
                    Belum ada soal quiz. Tambahkan soal secara manual atau import melalui file Excel.
                </div>
            @endforelse
        </div>

        <!-- 4. Hasil Peserta Quiz -->
        <div class="bg-white p-4 sm:p-6 rounded-3xl border border-slate-100 shadow-xs space-y-3">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                <div>
                    <h3 class="font-extrabold text-sm sm:text-base text-slate-800">Hasil Peserta Quiz</h3>
                    <p class="text-[11px] text-slate-400">Daftar peserta yang telah mengerjakan quiz</p>
                </div>
                <span class="text-xs font-extrabold text-[#155E4B] bg-[#EAF5EE] px-3 py-1 rounded-full">
                    {{ $attempts->total() }} Peserta
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[10px] uppercase text-slate-400 font-bold">
                            <th class="py-2.5 px-3">Nama Peserta</th>
                            <th class="py-2.5 px-3">No. HP</th>
                            <th class="py-2.5 px-3">Benar</th>
                            <th class="py-2.5 px-3">Skor</th>
                            <th class="py-2.5 px-3">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($attempts as $att)
                            <tr>
                                <td class="py-2.5 px-3 font-bold text-slate-800">{{ $att->nama_peserta }}</td>
                                <td class="py-2.5 px-3 text-slate-500">{{ $att->no_hp ?: '-' }}</td>
                                <td class="py-2.5 px-3 font-semibold text-slate-700">{{ $att->jumlah_benar }} / {{ $att->total_soal }}</td>
                                <td class="py-2.5 px-3">
                                    <span class="font-black text-[#155E4B] bg-[#EAF5EE] px-2.5 py-0.5 rounded-full">{{ $att->skor }}</span>
                                </td>
                                <td class="py-2.5 px-3 text-slate-400">{{ $att->created_at->translatedFormat('d M Y, H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-slate-400">Belum ada peserta yang mengerjakan quiz.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(method_exists($attempts, 'links'))
                <div>{{ $attempts->links() }}</div>
            @endif
        </div>

        <!-- Modal Edit Soal -->
        <div x-show="editModal" x-cloak class="fixed inset-0 z-[60] overflow-y-auto flex items-start sm:items-center justify-center p-4 pb-24 sm:pb-4 bg-slate-900/60 backdrop-blur-xs" style="display: none;">
            <div @click.away="editModal = false" class="bg-white rounded-3xl max-w-lg w-full p-5 sm:p-6 shadow-2xl border border-slate-100 space-y-4 max-h-[84vh] sm:max-h-[90vh] overflow-y-auto my-auto">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h4 class="font-extrabold text-sm text-slate-800">Edit Soal Quiz</h4>
                    <button type="button" @click="editModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
                </div>

                <form :action="editUrl" method="POST" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Pertanyaan</label>
                        <textarea name="pertanyaan" rows="2" x-model="editData.pertanyaan" required class="w-full text-xs border border-slate-200 rounded-xl p-2.5"></textarea>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Pilihan A</label>
                            <input type="text" name="pilihan_a" x-model="editData.pilihan_a" required class="w-full text-xs border border-slate-200 rounded-xl p-2">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Pilihan B</label>
                            <input type="text" name="pilihan_b" x-model="editData.pilihan_b" required class="w-full text-xs border border-slate-200 rounded-xl p-2">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Pilihan C</label>
                            <input type="text" name="pilihan_c" x-model="editData.pilihan_c" required class="w-full text-xs border border-slate-200 rounded-xl p-2">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Pilihan D</label>
                            <input type="text" name="pilihan_d" x-model="editData.pilihan_d" required class="w-full text-xs border border-slate-200 rounded-xl p-2">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Pilihan E (Opsional)</label>
                            <input type="text" name="pilihan_e" x-model="editData.pilihan_e" class="w-full text-xs border border-slate-200 rounded-xl p-2">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Jawaban Benar</label>
                            <select name="jawaban_benar" x-model="editData.jawaban_benar" class="w-full text-xs border border-slate-200 rounded-xl p-2 bg-white">
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                                <option value="E">E</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="editModal = false" class="text-xs font-bold text-slate-500 px-4 py-2 rounded-full hover:bg-slate-100">Batal</button>
                        <button type="submit" class="text-xs font-extrabold bg-[#155E4B] hover:bg-[#0E4436] text-white px-5 py-2 rounded-full">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
