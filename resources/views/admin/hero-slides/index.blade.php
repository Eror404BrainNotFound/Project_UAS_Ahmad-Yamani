@extends('layouts.admin')

@section('title', 'Hero Slider - Portal Pengelola')

@section('content')
    <x-admin.page-header label="Konten Beranda" judul="Hero Slider" deskripsi="Kelola foto dan keterangan slider utama di halaman beranda.">
        <x-slot:aksi>
            <a href="{{ route('admin.hero-slides.create') }}" class="btn-primary !px-4 !py-2.5">
                <span class="material-symbols-outlined text-lg" aria-hidden="true">add</span>
                <span>Tambah Slide</span>
            </a>
        </x-slot:aksi>
    </x-admin.page-header>

    <div class="mt-gutter-lg">
        <x-admin.search :q="$q" placeholder="Cari judul, caption, atau alt..." />
    </div>

    <div class="mt-gutter-lg overflow-x-auto rounded-md border border-outline-variant bg-surface-container-low">
        <table class="w-full border-collapse text-left">
            <thead class="bg-surface-container">
                <tr>
                    <th scope="col" class="px-4 py-3 font-body text-label-md uppercase tracking-wide text-on-surface-variant">Gambar</th>
                    <th scope="col" class="px-4 py-3 font-body text-label-md uppercase tracking-wide text-on-surface-variant">Judul / Caption</th>
                    <th scope="col" class="px-4 py-3 font-body text-label-md uppercase tracking-wide text-on-surface-variant">Urutan</th>
                    <th scope="col" class="px-4 py-3 font-body text-label-md uppercase tracking-wide text-on-surface-variant">Status</th>
                    <th scope="col" class="px-4 py-3 text-right font-body text-label-md uppercase tracking-wide text-on-surface-variant">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($items as $hero)
                    <tr class="hover:bg-surface-container">
                        <td class="px-4 py-3">
                            @if ($hero->gambar)
                                <img src="{{ \App\Support\Media::url($hero->gambar) }}" alt="{{ $hero->gambar_alt ?: $hero->judul ?: 'Hero' }}" class="h-14 w-20 rounded border border-outline-variant object-cover">
                            @else
                                <span class="font-body text-body-sm text-on-surface-variant">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-body text-label-lg text-on-surface">{{ $hero->judul ?: '-' }}</p>
                            <p class="font-body text-body-sm text-on-surface-variant">{{ \Illuminate\Support\Str::limit($hero->caption, 70) }}</p>
                        </td>
                        <td class="px-4 py-3 font-body text-body-sm text-on-surface tabular-nums">{{ $hero->urutan }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex rounded px-2 py-1 font-body text-label-sm {{ $hero->status_aktif ? 'bg-primary-container text-primary' : 'bg-surface-container text-on-surface-variant' }}">
                                {{ $hero->status_aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route('admin.hero-slides.edit', $hero) }}" class="font-body text-label-md text-primary hover:underline">Ubah</a>
                            <form method="POST" action="{{ route('admin.hero-slides.destroy', $hero) }}" class="ml-3 inline" onsubmit="return confirm('Hapus slide ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-body text-label-md text-error hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center font-body text-body-md text-on-surface-variant">Belum ada slide yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-gutter-lg">
        <x-paginasi :paginator="$items" />
    </div>
@endsection
