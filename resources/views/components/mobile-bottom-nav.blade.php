@props(['operasionalProgram' => null])

<!-- PWA MOBILE FLOATING PILL BOTTOM NAVIGATION BAR -->
<div x-data="{
        compact: false,
        lastY: 0,
        ticking: false,
        init() {
            this.lastY = window.scrollY || 0;
            window.addEventListener('scroll', () => {
                if (this.ticking) return;
                this.ticking = true;
                window.requestAnimationFrame(() => {
                    const y = window.scrollY || 0;
                    const delta = y - this.lastY;
                    if (y <= 24) {
                        this.compact = false;
                    } else if (delta > 6 && y > 40) {
                        this.compact = true;
                    } else if (delta < -6) {
                        this.compact = false;
                    }
                    this.lastY = y;
                    this.ticking = false;
                });
            }, { passive: true });
        }
     }"
     class="md:hidden fixed bottom-3 left-3 right-3 z-50 pb-[env(safe-area-inset-bottom)] pointer-events-none no-print">
    <div :class="compact ? 'max-w-[3rem] h-12 px-0 py-0' : 'max-w-md px-3 py-2 mx-auto'"
         :style="compact ? 'max-width: 3rem; height: 3rem; padding: 0;' : ''"
         class="pointer-events-auto w-full bg-white/95 backdrop-blur-md border border-slate-200/90 rounded-full shadow-[0_10px_30px_rgba(15,23,42,0.14)] transition-all duration-300 ease-out">
        <div :class="compact ? 'justify-center h-full' : 'justify-between'"
             class="flex items-center relative">
            <!-- 1. Beranda -->
            <a href="{{ route('landing') }}"
               :class="compact ? 'w-12 h-12 justify-center gap-0 flex-none' : 'flex-1 flex-col gap-0.5'"
               class="flex items-center text-[10px] transition-all duration-200 {{ request()->routeIs('landing') ? 'text-[#155E4B] font-extrabold' : 'text-slate-400 font-medium hover:text-[#155E4B]' }}"
               aria-label="Beranda">
                <x-alfutuh-beranda-icon class="w-5 h-5 shrink-0" />
                <span x-show="!compact" class="transition-opacity duration-150">Beranda</span>
            </a>

            <!-- 2. Program -->
            <a href="{{ route('programs.index') }}"
               :class="compact ? 'opacity-0 scale-75 w-0 flex-none overflow-hidden pointer-events-none' : 'opacity-100 scale-100 flex-1'"
               class="flex flex-col items-center gap-0.5 text-[10px] transition-all duration-200 {{ request()->routeIs('programs.*') ? 'text-[#155E4B] font-extrabold' : 'text-slate-400 font-medium hover:text-[#155E4B]' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <rect x="3" y="3" width="7" height="7" rx="1.5" stroke-width="1.8"/>
                    <rect x="14" y="3" width="7" height="7" rx="1.5" stroke-width="1.8"/>
                    <rect x="3" y="14" width="7" height="7" rx="1.5" stroke-width="1.8"/>
                    <rect x="14" y="14" width="7" height="7" rx="1.5" stroke-width="1.8"/>
                </svg>
                <span>Program</span>
            </a>

            <!-- 3. TOMBOL BESAR DI TENGAH (AKSI CEPAT DONASI OPERASIONAL UMUM) -->
            @php
                $quickOperasional = $operasionalProgram ?? (\App\Models\Program::where('slug', 'sedekah-operasional-dakwah-yayasan')
                    ->orWhere('nama', 'like', '%operasional%')
                    ->first() ?? \App\Models\Program::where('is_active', true)->first());
                $quickDonateUrl = $quickOperasional ? route('programs.show', $quickOperasional->slug) : route('programs.index');
            @endphp
            <div :class="compact ? 'opacity-0 scale-50 w-0 flex-none overflow-hidden pointer-events-none' : 'opacity-100 scale-100 flex-1'"
                 class="flex justify-center transition-all duration-200">
                <a href="{{ $quickDonateUrl }}" class="group relative flex flex-col items-center -mt-5 focus:outline-none" aria-label="Aksi Cepat Donasi Operasional Umum">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-[#1c775e] to-[#155E4B] text-white flex items-center justify-center shadow-lg shadow-[#155E4B]/35 border-[3px] border-white group-active:scale-95 transition-transform duration-200">
                        <svg class="w-6 h-6 text-white group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                        </svg>
                    </div>
                    <span class="text-[9px] font-black text-[#155E4B] tracking-tight mt-0.5">Donasi</span>
                </a>
            </div>

            <!-- 4. Riwayat -->
            <a href="{{ route('donations.my-donations') }}"
               :class="compact ? 'opacity-0 scale-75 w-0 flex-none overflow-hidden pointer-events-none' : 'opacity-100 scale-100 flex-1'"
               class="flex flex-col items-center gap-0.5 text-[10px] transition-all duration-200 {{ request()->routeIs('donations.my-donations') ? 'text-[#155E4B] font-extrabold' : 'text-slate-400 font-medium hover:text-[#155E4B]' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" stroke-width="1.8"/>
                    <path d="M12 7v5l3 3" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>Riwayat</span>
            </a>

            <!-- 5. Akun -->
            @auth
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('dashboard') }}"
                       :class="compact ? 'opacity-0 scale-75 w-0 flex-none overflow-hidden pointer-events-none' : 'opacity-100 scale-100 flex-1'"
                       class="flex flex-col items-center gap-0.5 text-[10px] transition-all duration-200 {{ (request()->routeIs('dashboard') || request()->routeIs('admin.*')) ? 'text-[#155E4B] font-extrabold' : 'text-slate-400 font-medium hover:text-[#155E4B]' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 3l7 3v5c0 5-3.5 8.5-7 10-3.5-1.5-7-5-7-10V6l7-3Z" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M9.5 12.2l1.8 1.8 3.5-3.8" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>Admin</span>
                    </a>
                @else
                    <a href="{{ route('profile.edit') }}"
                       :class="compact ? 'opacity-0 scale-75 w-0 flex-none overflow-hidden pointer-events-none' : 'opacity-100 scale-100 flex-1'"
                       class="flex flex-col items-center gap-0.5 text-[10px] transition-all duration-200 {{ request()->routeIs('profile.*') ? 'text-[#155E4B] font-extrabold' : 'text-slate-400 font-medium hover:text-[#155E4B]' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="8" r="4" stroke-width="1.8"/>
                            <path d="M4 20c1.5-4 4-6 8-6s6.5 2 8 6" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                        <span>Akun</span>
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}"
                   :class="compact ? 'opacity-0 scale-75 w-0 flex-none overflow-hidden pointer-events-none' : 'opacity-100 scale-100 flex-1'"
                   class="flex flex-col items-center gap-0.5 text-[10px] transition-all duration-200 {{ request()->routeIs('login') ? 'text-[#155E4B] font-extrabold' : 'text-slate-400 font-medium hover:text-[#155E4B]' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="8" r="4" stroke-width="1.8"/>
                        <path d="M4 20c1.5-4 4-6 8-6s6.5 2 8 6" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                    <span>Akun</span>
                </a>
            @endauth
        </div>
    </div>
</div>
