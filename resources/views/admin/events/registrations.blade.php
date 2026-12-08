<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-slate-800 leading-tight">Peserta Terdaftar</h2>
                <p class="text-xs text-slate-500">{{ $event->judul }} • Total {{ $registrations->total() }} pendaftar</p>
            </div>
            <a href="{{ route('admin.events.index') }}"
               class="inline-flex items-center gap-1.5 text-xs font-bold bg-[#EAF5EE] hover:bg-[#DCEEE5] text-[#155E4B] border border-[#D2E6DC] px-4 py-2 rounded-full transition self-start sm:self-auto">
                <span>← Kembali ke Kelola Event</span>
            </a>
        </div>
    </x-slot>

    <div class="space-y-4">
        <div class="bg-white rounded-3xl border border-slate-100 p-4 sm:p-5 shadow-xs space-y-3">
            @forelse($registrations as $reg)
                <div class="p-3.5 rounded-2xl border border-slate-100 bg-[#F8FAF8] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-[11px] font-bold bg-[#EAF5EE] text-[#155E4B] border border-[#D2E6DC] px-2.5 py-0.5 rounded-full">
                                {{ $reg->kode_pendaftaran }}
                            </span>
                            <span class="text-[11px] text-slate-400">{{ $reg->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
                        </div>
                        <p class="text-sm font-extrabold text-slate-800">{{ $reg->nama_lengkap }}</p>
                        <p class="text-xs text-slate-600">
                            HP/WA:
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $reg->no_hp) }}" target="_blank" class="font-bold text-[#155E4B] hover:underline">
                                {{ $reg->no_hp }}
                            </a>
                        </p>
                        <p class="text-xs text-slate-500">Alamat: {{ $reg->alamat }}</p>
                    </div>

                    <form action="{{ route('admin.events.registrations.destroy', $reg->id) }}" method="POST"
                          onsubmit="return confirmSubmit(event, { title: 'Hapus Peserta?', text: 'Data pendaftaran ini akan dihapus.', icon: 'warning', confirmButtonText: 'Ya, Hapus!', danger: true })">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 px-3.5 py-1.5 rounded-full transition">
                            Hapus
                        </button>
                    </form>
                </div>
            @empty
                <div class="text-center py-10 text-xs text-slate-400">
                    Belum ada peserta yang mendaftar pada event ini.
                </div>
            @endforelse
        </div>

        @if(method_exists($registrations, 'links'))
            <div>{{ $registrations->links() }}</div>
        @endif
    </div>
</x-app-layout>
