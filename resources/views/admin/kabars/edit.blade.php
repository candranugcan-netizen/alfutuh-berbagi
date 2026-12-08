<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-extrabold text-xl text-slate-800 leading-tight">Edit Kabar: {{ $kabar->judul }}</h2>
                <p class="text-xs text-slate-500">Perbarui dokumentasi dan informasi artikel kegiatan</p>
            </div>
            <a href="{{ route('admin.kabar.index') }}" class="text-xs font-bold text-slate-600 hover:text-[#155E4B] bg-white border border-slate-200 px-4 py-2 rounded-full transition">
                ← Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white p-6 sm:p-7 rounded-3xl border border-slate-100 shadow-sm space-y-4">
            <form action="{{ route('admin.kabar.update', $kabar->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Judul Artikel <span class="text-rose-500">*</span></label>
                    <input type="text" name="judul" value="{{ old('judul', $kabar->judul) }}" required
                        class="w-full text-xs font-bold border border-slate-200 rounded-2xl focus:border-[#155E4B] focus:ring-[#155E4B] p-3">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Terkait Program Donasi</label>
                        <select name="program_id" class="w-full text-xs border border-slate-200 rounded-2xl focus:border-[#155E4B] focus:ring-[#155E4B] p-3">
                            <option value="">-- Umum (Tidak Terikat Program) --</option>
                            @foreach($programs as $p)
                                <option value="{{ $p->id }}" {{ $kabar->program_id == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tanggal <span class="text-rose-500">*</span></label>
                        <input type="date" name="tanggal" value="{{ old('tanggal', $kabar->tanggal->format('Y-m-d')) }}" required
                            class="w-full text-xs border border-slate-200 rounded-2xl focus:border-[#155E4B] focus:ring-[#155E4B] p-3">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Ringkasan</label>
                    <textarea name="ringkasan" rows="2" class="w-full text-xs border border-slate-200 rounded-2xl focus:border-[#155E4B] focus:ring-[#155E4B] p-3">{{ old('ringkasan', $kabar->ringkasan) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Isi Berita Lengkap <span class="text-rose-500">*</span></label>
                    <textarea name="konten" rows="6" required class="w-full text-xs border border-slate-200 rounded-2xl focus:border-[#155E4B] focus:ring-[#155E4B] p-3">{{ old('konten', $kabar->konten) }}</textarea>
                </div>

                <div class="space-y-3.5 bg-[#F8FAF8] border border-slate-200 rounded-2xl p-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Foto 1 — Banner Utama</label>
                        @if($kabar->foto)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $kabar->foto) }}" alt="Foto Banner" class="h-28 rounded-2xl object-cover border border-slate-200">
                            </div>
                        @endif
                        <input type="file" name="foto" accept="image/*" class="w-full text-xs border border-slate-200 bg-white rounded-xl p-2">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-slate-200">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1.5">Foto 2 — Dalam Artikel</label>
                            @if($kabar->foto_2)
                                <div class="mb-2 space-y-1">
                                    <img src="{{ asset('storage/' . $kabar->foto_2) }}" alt="Foto 2" class="h-24 rounded-xl object-cover border border-slate-200">
                                    <label class="inline-flex items-center gap-1.5 text-[11px] font-bold text-rose-600 cursor-pointer">
                                        <input type="checkbox" name="remove_foto_2" value="1" class="rounded border-slate-300 text-rose-600">
                                        <span>Hapus Foto 2</span>
                                    </label>
                                </div>
                            @endif
                            <input type="file" name="foto_2" accept="image/*" class="w-full text-xs border border-slate-200 bg-white rounded-xl p-2">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1.5">Foto 3 — Dalam Artikel</label>
                            @if($kabar->foto_3)
                                <div class="mb-2 space-y-1">
                                    <img src="{{ asset('storage/' . $kabar->foto_3) }}" alt="Foto 3" class="h-24 rounded-xl object-cover border border-slate-200">
                                    <label class="inline-flex items-center gap-1.5 text-[11px] font-bold text-rose-600 cursor-pointer">
                                        <input type="checkbox" name="remove_foto_3" value="1" class="rounded border-slate-300 text-rose-600">
                                        <span>Hapus Foto 3</span>
                                    </label>
                                </div>
                            @endif
                            <input type="file" name="foto_3" accept="image/*" class="w-full text-xs border border-slate-200 bg-white rounded-xl p-2">
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" id="is_pub_edit" name="is_published" value="1" {{ $kabar->is_published ? 'checked' : '' }} class="rounded text-[#155E4B] focus:ring-[#155E4B]">
                    <label for="is_pub_edit" class="text-xs font-bold text-slate-700 cursor-pointer">Diterbitkan ke Publik</label>
                </div>

                <div class="pt-3 flex gap-3">
                    <a href="{{ route('admin.kabar.index') }}" class="w-1/3 text-center bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs py-3.5 rounded-full transition">
                        Batal
                    </a>
                    <button type="submit" class="w-2/3 bg-[#155E4B] hover:bg-[#0E4436] text-white font-extrabold text-xs py-3.5 rounded-full shadow-md shadow-[#155E4B]/20 active:scale-95 transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
