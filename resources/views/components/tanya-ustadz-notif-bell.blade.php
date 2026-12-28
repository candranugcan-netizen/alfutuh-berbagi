@auth
    @php
        $hasTuTable = \Illuminate\Support\Facades\Schema::hasTable('tanya_ustadz_questions');
        $hasReadCol = $hasTuTable && \Illuminate\Support\Facades\Schema::hasColumn('tanya_ustadz_questions', 'user_read_at');

        $tuAnswered = collect();
        $tuUnreadCount = 0;

        if ($hasTuTable) {
            $baseTuQuery = \App\Models\TanyaUstadzQuestion::query()
                ->where('user_id', auth()->id())
                ->where('status', \App\Models\TanyaUstadzQuestion::STATUS_ANSWERED)
                ->whereNotNull('jawaban');

            $tuAnswered = (clone $baseTuQuery)
                ->orderByDesc('answered_at')
                ->orderByDesc('id')
                ->take(5)
                ->get(['id', 'slug', 'judul', 'ustadz_penjawab', 'is_published', 'answered_at', 'updated_at', ...($hasReadCol ? ['user_read_at'] : [])]);

            $tuUnreadCount = $hasReadCol
                ? (clone $baseTuQuery)->whereNull('user_read_at')->count()
                : $tuAnswered->count();
        }
    @endphp

    <div x-data="{
            open: false,
            unread: @js($tuUnreadCount),
            marking: false,
            async markAllRead() {
                if (this.unread === 0 || this.marking) return;
                this.marking = true;
                try {
                    const token = document.querySelector('meta[name=csrf-token]')?.content || '{{ csrf_token() }}';
                    const res = await fetch('{{ route('islami.tanya-ustadz.notifications.read') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': token,
                            'Accept': 'application/json'
                        }
                    });
                    if (res.ok) {
                        this.unread = 0;
                    }
                } catch (e) {
                } finally {
                    this.marking = false;
                }
            }
        }"
         @keydown.escape.window="open = false"
         class="relative shrink-0">
        <button type="button"
                @click="open = !open"
                class="relative w-9 h-9 rounded-full bg-[#F0F6FA] hover:bg-[#E2EEF6] border border-[#D6E6F2] text-[#2B5B84] flex items-center justify-center transition active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2B5B84]"
                aria-label="Notifikasi jawaban Tanya Ustadz"
                title="Notifikasi Tanya Ustadz">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>

            <span x-show="unread > 0"
                  x-cloak
                  x-text="unread > 9 ? '9+' : unread"
                  class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-600 text-white text-[10px] font-extrabold flex items-center justify-center border-2 border-white leading-none tabular-nums"
                  style="display: none;"></span>
        </button>

        <!-- Dropdown Panel -->
        <div x-show="open"
             x-cloak
             @click.away="open = false"
             x-transition:enter="ease-out duration-150"
             x-transition:enter-start="opacity-0 scale-95 translate-y-1"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="ease-in duration-100"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="fixed sm:absolute right-3 sm:right-0 top-16 sm:top-11 w-[calc(100vw-1.5rem)] max-w-xs sm:w-80 bg-white rounded-2xl border border-[#D6E6F2] shadow-xl overflow-hidden z-50"
             style="display: none;">

            <div class="px-4 py-3 bg-[#F7FAFC] border-b border-[#E2EEF6] flex items-center justify-between gap-2">
                <p class="text-xs font-extrabold text-slate-900">Notifikasi Tanya Ustadz</p>
                <button type="button"
                        x-show="unread > 0"
                        @click="markAllRead()"
                        class="text-[11px] font-bold text-[#2B5B84] hover:underline">
                    Tandai dibaca
                </button>
            </div>

            <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                @forelse($tuAnswered as $notifItem)
                    @php
                        $isUnread = $hasReadCol ? is_null($notifItem->user_read_at) : true;
                        $targetUrl = $notifItem->is_published
                            ? route('islami.tanya-ustadz.show', $notifItem->slug)
                            : route('islami.tanya-ustadz.my-questions');
                    @endphp
                    <a href="{{ $targetUrl }}"
                       class="block px-4 py-3 hover:bg-[#F7FAFC] transition {{ $isUnread ? 'bg-[#F0F6FA]/70' : 'bg-white' }}">
                        <div class="flex items-start gap-2.5">
                            <span class="w-2 h-2 rounded-full mt-1.5 shrink-0 {{ $isUnread ? 'bg-rose-500' : 'bg-emerald-500' }}"></span>
                            <div class="min-w-0 flex-1 space-y-0.5">
                                <p class="text-[11px] font-bold text-[#155E4B]">Pertanyaan Anda telah dijawab</p>
                                <p class="text-xs font-extrabold text-slate-900 leading-snug line-clamp-2">{{ $notifItem->judul }}</p>
                                <p class="text-[10px] text-slate-500">
                                    {{ $notifItem->ustadz_penjawab ?: 'Tim Asatidz Al Futuh' }}
                                    ·
                                    {{ ($notifItem->answered_at ?? $notifItem->updated_at)?->translatedFormat('d M Y') }}
                                </p>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="px-4 py-7 text-center space-y-1">
                        <p class="text-xs font-bold text-slate-700">Belum ada notifikasi jawaban</p>
                        <p class="text-[11px] text-slate-500">Jika pertanyaan Anda sudah dijawab ustadz, pemberitahuan akan muncul di sini.</p>
                    </div>
                @endforelse
            </div>

            <a href="{{ route('islami.tanya-ustadz.my-questions') }}"
               class="block px-4 py-2.5 text-center text-xs font-extrabold text-[#2B5B84] bg-[#F7FAFC] border-t border-[#E2EEF6] hover:bg-[#F0F6FA] transition">
                Lihat Semua Pertanyaan Saya
            </a>
        </div>
    </div>
@endauth
