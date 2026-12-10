@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-wrap items-center justify-between gap-3">
        <p class="font-term text-[10px] uppercase tracking-[0.14em] text-ink-faint">
            Halaman {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
        </p>

        <div class="flex flex-wrap items-center gap-1">
            {{-- Sebelumnya --}}
            @if ($paginator->onFirstPage())
                <span class="inline-flex h-7 items-center gap-1 rounded-sm border-[1.5px] border-paper-line bg-paper px-2 font-term text-[10px] font-bold text-ink-faint opacity-60">
                    ← <span class="hidden sm:inline">Sebelumnya</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                   class="inline-flex h-7 items-center gap-1 rounded-sm border-[1.5px] border-paper-line bg-white px-2 font-term text-[10px] font-bold text-ink-soft transition hover:border-brand-700 hover:text-brand-800">
                    ← <span class="hidden sm:inline">Sebelumnya</span>
                </a>
            @endif

            {{-- Nomor halaman --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="grid h-7 min-w-7 place-items-center px-1 font-term text-[10px] text-ink-faint">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="grid h-7 min-w-7 place-items-center rounded-sm border-[1.5px] border-brand-900 bg-brand-800 px-2 font-term text-[10px] font-bold text-white">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="grid h-7 min-w-7 place-items-center rounded-sm border-[1.5px] border-paper-line bg-white px-2 font-term text-[10px] font-bold text-ink-soft transition hover:border-brand-700 hover:text-brand-800">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Berikutnya --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                   class="inline-flex h-7 items-center gap-1 rounded-sm border-[1.5px] border-paper-line bg-white px-2 font-term text-[10px] font-bold text-ink-soft transition hover:border-brand-700 hover:text-brand-800">
                    <span class="hidden sm:inline">Berikutnya</span> →
                </a>
            @else
                <span class="inline-flex h-7 items-center gap-1 rounded-sm border-[1.5px] border-paper-line bg-paper px-2 font-term text-[10px] font-bold text-ink-faint opacity-60">
                    <span class="hidden sm:inline">Berikutnya</span> →
                </span>
            @endif
        </div>
    </nav>
@endif
