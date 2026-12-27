@php
    $user = auth()->user();
    $roleLabels = [
        \App\Models\User::ROLE_ADMIN => 'Admin',
        \App\Models\User::ROLE_EDITOR => 'Editor',
    ];

    $menuUtama = [
        ['label' => 'Ringkasan', 'ikon' => 'dashboard', 'rute' => 'admin.dashboard', 'aktif' => request()->routeIs('admin.dashboard')],
    ];

    $menuKonten = array_values(array_filter([
        ['label' => 'Berita', 'ikon' => 'newspaper', 'rute' => 'admin.berita.index', 'aktif' => request()->routeIs('admin.berita.*')],
        ['label' => 'Pengumuman', 'ikon' => 'campaign', 'rute' => 'admin.pengumuman.index', 'aktif' => request()->routeIs('admin.pengumuman.*')],
        $user?->can('viewAny', \App\Models\HeroSlide::class) ? ['label' => 'Hero Slider', 'ikon' => 'imagesmode', 'rute' => 'admin.hero-slides.index', 'aktif' => request()->routeIs('admin.hero-slides.*')] : null,
        $user?->can('viewAny', \App\Models\Page::class) ? ['label' => 'Halaman', 'ikon' => 'description', 'rute' => 'admin.pages.index', 'aktif' => request()->routeIs('admin.pages.*')] : null,
        $user?->can('viewAny', \App\Models\StudyProgram::class) ? ['label' => 'Program Studi', 'ikon' => 'school', 'rute' => 'admin.program-studi.index', 'aktif' => request()->routeIs('admin.program-studi.*')] : null,
        $user?->can('viewAny', \App\Models\Facility::class) ? ['label' => 'Fasilitas', 'ikon' => 'apartment', 'rute' => 'admin.fasilitas.index', 'aktif' => request()->routeIs('admin.fasilitas.*')] : null,
        $user?->can('viewAny', \App\Models\Testimonial::class) ? ['label' => 'Testimoni', 'ikon' => 'format_quote', 'rute' => 'admin.testimoni.index', 'aktif' => request()->routeIs('admin.testimoni.*')] : null,
        $user?->can('viewAny', \App\Models\SiteLink::class) ? ['label' => 'Tautan', 'ikon' => 'link', 'rute' => 'admin.tautan.index', 'aktif' => request()->routeIs('admin.tautan.*')] : null,
    ]));

    $menuData = array_values(array_filter([
        $user?->can('viewAny', \App\Models\JobVacancy::class) ? ['label' => 'Lowongan Kerja', 'ikon' => 'work', 'rute' => 'admin.lowongan.index', 'aktif' => request()->routeIs('admin.lowongan.*')] : null,
        $user?->can('viewAny', \App\Models\Alumni::class) ? ['label' => 'Alumni', 'ikon' => 'groups', 'rute' => 'admin.alumni.index', 'aktif' => request()->routeIs('admin.alumni.*')] : null,
        $user?->can('viewAny', \App\Models\User::class) ? ['label' => 'Pengguna', 'ikon' => 'manage_accounts', 'rute' => 'admin.users.index', 'aktif' => request()->routeIs('admin.users.*')] : null,
    ]));
@endphp

<div class="flex h-full flex-col justify-between gap-gutter-xl">
    <div class="flex flex-col gap-gutter-xl">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-gutter-sm border-b border-on-primary/20 pb-gutter-md" aria-label="Dasbor Portal Pengelola">
            <span class="material-symbols-outlined text-2xl" aria-hidden="true">spa</span>
            <span class="flex flex-col">
                <span class="font-headline text-title-md leading-tight">Nusantara</span>
                <span class="font-body text-label-sm text-on-primary/70">Panel Admin</span>
            </span>
        </a>

        <nav aria-label="Menu admin" class="flex flex-col gap-gutter-xs">
            @foreach ($menuUtama as $item)
                <a href="{{ route($item['rute']) }}" @if ($item['aktif']) aria-current="page" @endif
                    class="flex items-center gap-gutter-sm rounded px-gutter-md py-2.5 font-body text-label-lg transition-colors {{ $item['aktif'] ? 'bg-on-primary/15 text-on-primary' : 'text-on-primary/80 hover:bg-on-primary/10 hover:text-on-primary' }}">
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">{{ $item['ikon'] }}</span>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach

            @if (count($menuKonten) > 0)
                <p class="mt-gutter-md px-gutter-md font-body text-label-sm uppercase tracking-widest text-on-primary/50">Konten</p>
                @foreach ($menuKonten as $item)
                    <a href="{{ route($item['rute']) }}" @if ($item['aktif']) aria-current="page" @endif
                        class="flex items-center gap-gutter-sm rounded px-gutter-md py-2.5 font-body text-label-lg transition-colors {{ $item['aktif'] ? 'bg-on-primary/15 text-on-primary' : 'text-on-primary/80 hover:bg-on-primary/10 hover:text-on-primary' }}">
                        <span class="material-symbols-outlined text-lg" aria-hidden="true">{{ $item['ikon'] }}</span>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            @endif

            @if (count($menuData) > 0)
                <p class="mt-gutter-md px-gutter-md font-body text-label-sm uppercase tracking-widest text-on-primary/50">Data</p>
                @foreach ($menuData as $item)
                    <a href="{{ route($item['rute']) }}" @if ($item['aktif']) aria-current="page" @endif
                        class="flex items-center gap-gutter-sm rounded px-gutter-md py-2.5 font-body text-label-lg transition-colors {{ $item['aktif'] ? 'bg-on-primary/15 text-on-primary' : 'text-on-primary/80 hover:bg-on-primary/10 hover:text-on-primary' }}">
                        <span class="material-symbols-outlined text-lg" aria-hidden="true">{{ $item['ikon'] }}</span>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            @endif

            <a href="{{ route('beranda') }}" class="mt-gutter-sm flex items-center gap-gutter-sm rounded px-gutter-md py-2.5 font-body text-label-lg text-on-primary/80 transition-colors hover:bg-on-primary/10 hover:text-on-primary">
                <span class="material-symbols-outlined text-lg" aria-hidden="true">public</span>
                <span>Lihat Portal Publik</span>
            </a>
        </nav>
    </div>

    <div class="flex flex-col gap-gutter-sm border-t border-on-primary/20 pt-gutter-md">
        <div class="flex items-center gap-gutter-sm">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-accent font-body text-label-md text-on-accent" aria-hidden="true">
                {{ strtoupper(mb_substr((string) $user?->name, 0, 1)) }}
            </span>
            <span class="flex min-w-0 flex-col">
                <span class="truncate font-body text-label-md text-on-primary">{{ $user?->name }}</span>
                <span class="font-body text-body-sm text-on-primary/70">{{ $roleLabels[$user?->role] ?? $user?->role }}</span>
            </span>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="inline-flex items-center gap-gutter-xs font-body text-label-md text-on-primary/80 transition-colors hover:text-on-primary">
                <span class="material-symbols-outlined text-base" aria-hidden="true">logout</span>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</div>
