@props(['paginator'])

@if ($paginator->hasPages())
    @php
        $halamanIni = $paginator->currentPage();
        $halamanAkhir = $paginator->lastPage();
        $nomor = [];

        for ($i = 1; $i <= $halamanAkhir; $i++) {
            if ($i === 1 || $i === $halamanAkhir || abs($i - $halamanIni) <= 1) {
                $nomor[] = $i;
            } elseif (end($nomor) !== '...') {
                $nomor[] = '...';
            }
        }
    @endphp

    <nav aria-label="Navigasi halaman" {{ $attributes->merge(['class' => 'flex flex-col items-center justify-between gap-gutter-md border-t border-outline-variant pt-gutter-lg sm:flex-row']) }}>
        <p class="font-body text-body-sm text-on-surface-variant tabular-nums">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
        </p>

        <div class="flex items-center gap-gutter-xs">
            @if ($paginator->onFirstPage())
                <span class="btn-icon cursor-not-allowed opacity-40" aria-disabled="true" aria-label="Halaman sebelumnya">
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">arrow_back</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn-icon" aria-label="Halaman sebelumnya">
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">arrow_back</span>
                </a>
            @endif

            <ol class="flex items-center gap-gutter-xs">
                @foreach ($nomor as $item)
                    <li>
                        @if ($item === '...')
                            <span class="inline-flex h-10 items-center px-1 font-body text-label-lg text-on-surface-variant" aria-hidden="true">…</span>
                        @elseif ($item === $halamanIni)
                            <span aria-current="page" class="inline-flex h-10 min-w-10 items-center justify-center rounded-full bg-primary px-3 font-body text-label-lg text-on-primary tabular-nums">
                                {{ $item }}
                            </span>
                        @else
                            <a href="{{ $paginator->url($item) }}" aria-label="Halaman {{ $item }}" class="inline-flex h-10 min-w-10 items-center justify-center rounded-full border border-outline-variant bg-surface-container-low px-3 font-body text-label-lg text-on-surface tabular-nums transition-colors duration-state-change ease-state-change hover:bg-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                                {{ $item }}
                            </a>
                        @endif
                    </li>
                @endforeach
            </ol>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn-icon" aria-label="Halaman berikutnya">
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">arrow_forward</span>
                </a>
            @else
                <span class="btn-icon cursor-not-allowed opacity-40" aria-disabled="true" aria-label="Halaman berikutnya">
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">arrow_forward</span>
                </span>
            @endif
        </div>
    </nav>
@endif
