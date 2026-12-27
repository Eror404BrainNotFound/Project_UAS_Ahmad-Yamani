@php
    $navKiri = [
        ['label' => 'Beranda', 'url' => route('beranda'), 'aktif' => request()->routeIs('beranda')],
        ['label' => 'Profil', 'url' => route('profil'), 'aktif' => request()->routeIs('profil')],
        ['label' => 'Program Studi', 'url' => route('program-studi'), 'aktif' => request()->routeIs('program-studi')],
        ['label' => 'Fasilitas', 'url' => route('fasilitas'), 'aktif' => request()->routeIs('fasilitas')],
    ];

    $navKanan = [
        ['label' => 'Lowongan', 'url' => route('lowongan.index'), 'aktif' => request()->routeIs('lowongan.*')],
        ['label' => 'Berita', 'url' => route('berita.index'), 'aktif' => request()->routeIs('berita.*')],
        ['label' => 'Pengumuman', 'url' => route('pengumuman.index'), 'aktif' => request()->routeIs('pengumuman.*')],
        ['label' => 'Alumni', 'url' => route('alumni.index'), 'aktif' => request()->routeIs('alumni.*')],
    ];

    $navMobile = array_merge($navKiri, $navKanan);

    $adminUrl = auth()->check() ? route('admin.dashboard') : route('login');
    $adminLabel = auth()->check() ? 'Dashboard Admin' : 'Masuk Admin';
@endphp

<header
    class="sticky top-0 z-40 border-b border-outline-variant bg-surface/95 backdrop-blur supports-[backdrop-filter]:bg-surface/90"
    x-data="mobileMenu()"
    x-on:keydown.escape.window="close()"
>
    {{-- Navigasi desktop --}}
    <div class="shell hidden grid-cols-3 items-center py-5 xl:grid">
        <nav aria-label="Navigasi kiri" class="flex items-center gap-gutter-lg 2xl:gap-gutter-xl">
            @foreach ($navKiri as $item)
                <a
                    href="{{ $item['url'] }}"
                    @if ($item['aktif']) aria-current="page" @endif
                    class="whitespace-nowrap border-b-2 pb-1 font-body text-label-lg transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-4 {{ $item['aktif'] ? 'border-primary text-primary' : 'border-transparent text-on-surface-variant hover:text-primary' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <a href="{{ route('beranda') }}" class="group flex flex-col items-center justify-center text-center" aria-label="Pusat Karier & Alumni Nusantara — Beranda">
            <span class="flex items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-2xl text-primary" aria-hidden="true">spa</span>
                <span class="font-headline text-headline-sm tracking-tight text-primary">Nusantara</span>
            </span>
            <span class="font-body text-label-sm uppercase tracking-widest text-on-surface-variant">Pusat Karier &amp; Alumni</span>
        </a>

        <nav aria-label="Navigasi kanan" class="flex items-center justify-end gap-gutter-lg 2xl:gap-gutter-xl">
            @foreach ($navKanan as $item)
                <a
                    href="{{ $item['url'] }}"
                    @if ($item['aktif']) aria-current="page" @endif
                    class="whitespace-nowrap border-b-2 pb-1 font-body text-label-lg transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-4 {{ $item['aktif'] ? 'border-primary text-primary' : 'border-transparent text-on-surface-variant hover:text-primary' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
            <a
                href="{{ $adminUrl }}"
                class="inline-flex items-center gap-gutter-xs whitespace-nowrap rounded border border-outline-variant bg-surface-container-low px-gutter-md py-2 font-body text-label-lg text-primary transition-colors duration-state-change ease-state-change hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 focus-visible:ring-offset-surface"
            >
                {{ $adminLabel }}
            </a>
        </nav>
    </div>

    {{-- Navigasi mobile --}}
    <div class="shell flex items-center justify-between py-4 xl:hidden">
        <button
            type="button"
            class="btn-icon"
            x-on:click="toggle()"
            x-bind:aria-expanded="open.toString()"
            x-bind:aria-label="open ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
            aria-controls="menu-mobile"
        >
            <span class="material-symbols-outlined text-2xl" x-show="!open" aria-hidden="true">menu</span>
            <span class="material-symbols-outlined text-2xl" x-show="open" x-cloak aria-hidden="true">close</span>
        </button>

        <a href="{{ route('beranda') }}" class="flex flex-col items-center justify-center text-center" aria-label="Pusat Karier & Alumni Nusantara — Beranda">
            <span class="flex items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-xl text-primary" aria-hidden="true">spa</span>
                <span class="font-headline text-headline-sm tracking-tight text-primary">Nusantara</span>
            </span>
            <span class="font-body text-label-sm uppercase tracking-widest text-on-surface-variant">Pusat Karier &amp; Alumni</span>
        </a>

        <span class="h-10 w-10" aria-hidden="true"></span>
    </div>

    <div
        id="menu-mobile"
        x-show="open"
        x-cloak
        x-transition:enter="transition duration-surface-enter ease-surface-enter"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition duration-surface-exit ease-surface-exit"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="border-t border-outline-variant bg-surface xl:hidden"
    >
        <nav aria-label="Navigasi mobile" class="shell flex flex-col gap-gutter-xs py-gutter-md">
            @foreach ($navMobile as $item)
                <a
                    href="{{ $item['url'] }}"
                    x-on:click="close()"
                    @if ($item['aktif']) aria-current="page" @endif
                    class="flex items-center justify-between rounded px-gutter-md py-3 font-body text-body-md transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary {{ $item['aktif'] ? 'bg-primary-container text-label-lg text-primary' : 'text-on-surface hover:bg-surface-container' }}"
                >
                    {{ $item['label'] }}
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">chevron_right</span>
                </a>
            @endforeach

            <a
                href="{{ $adminUrl }}"
                x-on:click="close()"
                class="btn-outline mt-gutter-sm w-full"
            >
                {{ $adminLabel }}
            </a>
        </nav>
    </div>
</header>
