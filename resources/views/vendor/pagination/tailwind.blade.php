@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi Halaman" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        {{-- Mobile Compact View --}}
        <div class="flex items-center justify-between gap-2 sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center justify-center px-3.5 py-2 text-xs font-bold text-slate-300 bg-slate-50 border border-slate-200 rounded-xl cursor-not-allowed select-none">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                   class="inline-flex items-center justify-center px-3.5 py-2 text-xs font-bold text-[#2B5B84] bg-white border border-[#D6E6F2] rounded-xl hover:bg-[#F0F6FA] active:scale-95 transition">
                    Sebelumnya
                </a>
            @endif

            <span class="text-xs font-bold text-slate-600 tabular-nums">
                Hal. {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
            </span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                   class="inline-flex items-center justify-center px-3.5 py-2 text-xs font-bold text-[#2B5B84] bg-white border border-[#D6E6F2] rounded-xl hover:bg-[#F0F6FA] active:scale-95 transition">
                    Berikutnya
                </a>
            @else
                <span class="inline-flex items-center justify-center px-3.5 py-2 text-xs font-bold text-slate-300 bg-slate-50 border border-slate-200 rounded-xl cursor-not-allowed select-none">
                    Berikutnya
                </span>
            @endif
        </div>

        {{-- Desktop Info + Buttons --}}
        <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between gap-4">
            <p class="text-xs text-slate-500">
                Menampilkan
                <span class="font-bold text-slate-800">{{ $paginator->firstItem() }}</span>
                &ndash;
                <span class="font-bold text-slate-800">{{ $paginator->lastItem() }}</span>
                dari
                <span class="font-bold text-slate-800">{{ $paginator->total() }}</span>
                data
            </p>

            <div class="inline-flex items-center gap-1.5" aria-label="Daftar Halaman">
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true"
                          class="inline-flex items-center px-3 py-2 text-xs font-bold text-slate-300 bg-slate-50 border border-slate-200 rounded-xl cursor-not-allowed select-none">
                        Sebelumnya
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                       class="inline-flex items-center px-3 py-2 text-xs font-bold text-[#2B5B84] bg-white border border-[#D6E6F2] rounded-xl hover:bg-[#F0F6FA] active:scale-95 transition">
                        Sebelumnya
                    </a>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="inline-flex items-center px-2 py-2 text-xs font-bold text-slate-400 select-none">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page"
                                      class="inline-flex items-center justify-center min-w-[36px] px-3 py-2 text-xs font-extrabold text-white bg-[#2B5B84] border border-[#2B5B84] rounded-xl tabular-nums">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}"
                                   class="inline-flex items-center justify-center min-w-[36px] px-3 py-2 text-xs font-bold text-slate-700 bg-white border border-[#D6E6F2] rounded-xl hover:bg-[#F0F6FA] hover:text-[#2B5B84] transition tabular-nums"
                                   aria-label="Halaman {{ $page }}">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                       class="inline-flex items-center px-3 py-2 text-xs font-bold text-[#2B5B84] bg-white border border-[#D6E6F2] rounded-xl hover:bg-[#F0F6FA] active:scale-95 transition">
                        Berikutnya
                    </a>
                @else
                    <span aria-disabled="true"
                          class="inline-flex items-center px-3 py-2 text-xs font-bold text-slate-300 bg-slate-50 border border-slate-200 rounded-xl cursor-not-allowed select-none">
                        Berikutnya
                    </span>
                @endif
            </div>
        </div>
    </nav>
@endif
