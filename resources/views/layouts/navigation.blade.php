<nav x-data="{ open: false }" class="bg-white border-b border-slate-100 sticky top-0 z-40 shadow-sm">
    <!-- Primary Navigation Menu (Desktop & Mobile Header) -->
    <div class="max-w-5xl mx-auto px-4 sm:px-6">
        <div class="flex justify-between h-16 items-center">
            <!-- Logo & Brand -->
            <div class="flex items-center gap-3">
                <a href="{{ route('landing') }}" class="flex items-center gap-2.5">
                    <img src="{{ asset('images/icon-192.png') }}" alt="Al Futuh" class="w-10 h-10 object-contain rounded-xl">
                    <div>
                        <span class="font-extrabold text-lg text-[#155E4B] tracking-tight block leading-tight">Al Futuh</span>
                        <span class="text-[9px] font-bold text-slate-400 block tracking-[0.2em] uppercase">Berbagi &amp; Peduli</span>
                    </div>
                </a>
            </div>

            <!-- Desktop Links -->
            <div class="hidden md:flex md:items-center md:gap-1 text-xs font-bold">
                <a href="{{ route('landing') }}" class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('landing') ? 'text-[#155E4B] bg-[#F2F7F4]' : 'text-slate-600 hover:text-[#155E4B]' }}">
                    Beranda
                </a>
                <a href="{{ route('programs.index') }}" class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('programs.*') ? 'text-[#155E4B] bg-[#F2F7F4]' : 'text-slate-600 hover:text-[#155E4B]' }}">
                    Program
                </a>
                <a href="{{ route('donations.my-donations') }}" class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('donations.my-donations') ? 'text-[#155E4B] bg-[#F2F7F4]' : 'text-slate-600 hover:text-[#155E4B]' }}">
                    Riwayat
                </a>
                <a href="{{ route('transparansi') }}" class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('transparansi') ? 'text-[#155E4B] bg-[#F2F7F4]' : 'text-slate-600 hover:text-[#155E4B]' }}">
                    Transparansi
                </a>
                <a href="{{ route('kabars.index') }}" class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('kabars.*') ? 'text-[#155E4B] bg-[#F2F7F4]' : 'text-slate-600 hover:text-[#155E4B]' }}">
                    Kabar
                </a>
            </div>

            <!-- Right Actions (Auth / Admin) -->
            <div class="flex items-center gap-2">
                @auth
                    @if(!Auth::user()->isAdmin())
                        <a href="{{ route('profile.edit') }}" class="inline-flex items-center gap-1.5 text-xs font-bold bg-[#F2F7F4] text-[#155E4B] px-3.5 py-2 rounded-full border border-[#D2E6DC] hover:bg-[#E8F1EC] transition">
                            {{ Str::limit(Auth::user()->name, 12) }}
                        </a>
                    @endif

                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="p-2 text-slate-400 hover:text-slate-600 rounded-full hover:bg-slate-100">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            @if(Auth::user()->isAdmin())
                                <x-dropdown-link :href="route('dashboard')">Dashboard Admin</x-dropdown-link>
                                <x-dropdown-link :href="route('admin.users.index')">Kelola Pengguna &amp; Donatur</x-dropdown-link>
                                <x-dropdown-link :href="route('admin.laporan-internal.index')">Laporan Keuangan Internal</x-dropdown-link>
                                <x-dropdown-link :href="route('admin.donasi.index')">Verifikasi Donasi</x-dropdown-link>
                                <x-dropdown-link :href="route('admin.donasi.manual.create')">Input Manual Donasi</x-dropdown-link>
                                <x-dropdown-link :href="route('admin.penyaluran.index')">Penyaluran Dana</x-dropdown-link>
                                <x-dropdown-link :href="route('admin.programs.index')">Kelola Program</x-dropdown-link>
                            @endif
                            <x-dropdown-link :href="route('donations.my-donations')">Riwayat Donasi Saya</x-dropdown-link>
                            <x-dropdown-link :href="route('profile.edit')">Pengaturan Akun</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">Keluar (Logout)</x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="text-xs font-bold text-slate-700 hover:text-[#155E4B] px-3 py-2 transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="text-xs font-bold bg-[#155E4B] text-white px-4 py-2 rounded-full shadow-sm hover:bg-[#0E4436] active:scale-95 transition">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>
