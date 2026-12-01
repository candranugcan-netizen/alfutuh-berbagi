<!-- PWA MOBILE BOTTOM NAVIGATION BAR (FITUR ISLAMI) -->
<div class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-[#E2EEF6] z-50 px-2 py-1.5 pb-[max(.5rem,env(safe-area-inset-bottom))] no-print">
    <div class="flex justify-between items-end relative">
        <a href="{{ route('landing') }}" class="flex flex-1 flex-col items-center gap-1 text-[10px] text-slate-400 font-medium hover:text-[#2B5B84]">
            <x-alfutuh-beranda-icon class="w-5 h-5" />
            <span>Beranda</span>
        </a>

        <a href="{{ route('islami.index') }}" class="flex flex-1 flex-col items-center gap-1 text-[10px] text-[#2B5B84] font-extrabold">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.5c-2.5-2-6-2.5-9-2v13c3-.5 6.5 0 9 2m0-13c2.5-2 6-2.5 9-2v13c-3-.5-6.5 0-9 2m0-13v13"/>
            </svg>
            <span>Islami</span>
        </a>

        @php
            $quickOperasional = \App\Models\Program::where('slug', 'sedekah-operasional-dakwah-yayasan')
                ->orWhere('nama', 'like', '%operasional%')
                ->first() ?? \App\Models\Program::where('is_active', true)->first();
            $quickDonateUrl = $quickOperasional ? route('programs.show', $quickOperasional->slug) : route('programs.index');
        @endphp
        <div class="flex-1 flex justify-center -mt-6">
            <a href="{{ $quickDonateUrl }}" class="group relative flex flex-col items-center focus:outline-none" aria-label="Aksi Cepat Donasi">
                <div class="w-14 h-14 rounded-full bg-[#155E4B] text-white flex flex-col items-center justify-center shadow-md border-[3.5px] border-white group-active:scale-95 transition-transform duration-200">
                    <svg class="w-6 h-6 text-white group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                    </svg>
                </div>
                <span class="text-[9px] font-black text-[#155E4B] tracking-tight mt-0.5">Donasi</span>
            </a>
        </div>

        <a href="{{ route('donations.my-donations') }}" class="flex flex-1 flex-col items-center gap-1 text-[10px] text-slate-400 font-medium hover:text-[#2B5B84]">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="12" r="9" stroke-width="1.8"/>
                <path d="M12 7v5l3 3" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span>Riwayat</span>
        </a>

        @auth
            @if(Auth::user()->isAdmin())
                <a href="{{ route('dashboard') }}" class="flex flex-1 flex-col items-center gap-1 text-[10px] text-slate-400 font-medium hover:text-[#2B5B84]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 3l7 3v5c0 5-3.5 8.5-7 10-3.5-1.5-7-5-7-10V6l7-3Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M9.5 12.2l1.8 1.8 3.5-3.8" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>Admin</span>
                </a>
            @else
                <a href="{{ route('profile.edit') }}" class="flex flex-1 flex-col items-center gap-1 text-[10px] text-slate-400 font-medium hover:text-[#2B5B84]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="8" r="4" stroke-width="1.8"/>
                        <path d="M4 20c1.5-4 4-6 8-6s6.5 2 8 6" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                    <span>Akun</span>
                </a>
            @endif
        @else
            <a href="{{ route('login') }}" class="flex flex-1 flex-col items-center gap-1 text-[10px] text-slate-400 font-medium hover:text-[#2B5B84]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="8" r="4" stroke-width="1.8"/>
                    <path d="M4 20c1.5-4 4-6 8-6s6.5 2 8 6" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
                <span>Akun</span>
            </a>
        @endauth
    </div>
</div>
