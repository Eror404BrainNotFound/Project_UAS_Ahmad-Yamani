@php
    $tautanPortal = [
        ['label' => 'Lowongan Kerja & Magang', 'url' => route('lowongan.index')],
        ['label' => 'Pengumuman Resmi', 'url' => route('pengumuman.index')],
        ['label' => 'Majalah & Berita Karier', 'url' => route('berita.index')],
        ['label' => 'Direktori Alumni Nusantara', 'url' => route('alumni.index')],
        ['label' => 'Profil & Visi-Misi', 'url' => route('profil')],
        ['label' => 'Program Studi', 'url' => route('program-studi')],
        ['label' => 'Fasilitas Pusat Karier', 'url' => route('fasilitas')],
        ['label' => 'Portal Pengelola (Admin)', 'url' => auth()->check() ? route('admin.dashboard') : route('login')],
    ];
@endphp

<footer class="bg-primary pt-section pb-gutter-xl text-on-primary">
    <div class="shell grid grid-cols-1 gap-gutter-xl border-b border-on-primary/20 pb-gutter-xl md:grid-cols-12">
        <div class="flex flex-col gap-gutter-md md:col-span-5">
            <div class="flex items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-2xl" aria-hidden="true">spa</span>
                <span class="font-headline text-headline-sm">Pusat Karier &amp; Alumni Nusantara</span>
            </div>
            <p class="max-w-prose font-body text-body-md text-on-primary/80">
                Gedung Grha Cendekia Lantai 1, Jl. Pendidikan Raya No. 18, Yogyakarta. Melayani mahasiswa, lulusan, dan mitra industri setiap Senin–Jumat pukul 08.00–16.30 WIB.
            </p>
        </div>

        <nav aria-label="Tautan portal" class="flex flex-col gap-gutter-sm md:col-span-3">
            <h3 class="font-body text-label-md uppercase tracking-widest text-on-primary/70">Jelajahi Portal</h3>
            <ul class="flex flex-col gap-gutter-sm">
                @foreach ($tautanPortal as $tautan)
                    <li>
                        <a
                            href="{{ $tautan['url'] }}"
                            @if ($tautan['url'] === '#') title="Segera hadir" @endif
                            class="rounded-sm font-body text-body-md text-on-primary transition-colors duration-state-change hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                        >
                            {{ $tautan['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="flex flex-col gap-gutter-sm md:col-span-4">
            <h3 class="font-body text-label-md uppercase tracking-widest text-on-primary/70">Sistem Informasi Terhubung</h3>
            <ul class="flex flex-col gap-gutter-sm">
                @foreach ($siteLinks ?? [] as $tautan)
                    <li>
                        <a
                            href="{{ $tautan['url'] }}"
                            class="inline-flex items-center gap-gutter-xs rounded-sm font-body text-body-md text-on-primary transition-colors duration-state-change hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                        >
                            {{ $tautan['label'] }}
                            <span class="material-symbols-outlined text-sm" aria-hidden="true">open_in_new</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="shell flex flex-col items-center justify-between gap-gutter-md pt-gutter-lg text-on-primary/70 sm:flex-row">
        <p class="font-body text-body-sm">© 2026 Pusat Karier dan Alumni Nusantara. Seluruh hak cipta dilindungi.</p>
        <p class="font-body text-body-sm">karier@nusantara.ac.id · (0274) 550-219</p>
    </div>
</footer>
