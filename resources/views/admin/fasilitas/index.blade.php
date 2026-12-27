@extends('layouts.admin')

@section('title', 'Fasilitas - Portal Pengelola')

@section('content')
    <x-admin.page-header label="Konten Beranda" judul="Fasilitas" deskripsi="Kelola daftar fasilitas Pusat Karier yang tampil di portal.">
        <x-slot:aksi>
            <a href="{{ route('admin.fasilitas.create') }}" class="btn-primary !px-4 !py-2.5">
                <span class="material-symbols-outlined text-lg" aria-hidden="true">add</span>
                <span>Tambah Fasilitas</span>
            </a>
        </x-slot:aksi>
    </x-admin.page-header>

    <div class="mt-gutter-lg">
        <x-admin.search :q="$q" placeholder="Cari nama atau deskripsi fasilitas..." />
    </div>

    <div class="mt-gutter-lg overflow-x-auto rounded-md border border-outline-variant bg-surface-container-low">
        <table class="w-full border-collapse text-left">
            <thead class="bg-surface-container">
                <tr>
                    <th scope="col" class="px-4 py-3 font-body text-label-md uppercase tracking-wide text-on-surface-variant">Fasilitas</th>
                    <th scope="col" class="px-4 py-3 font-body text-label-md uppercase tracking-wide text-on-surface-variant">Urutan</th>
                    <th scope="col" class="px-4 py-3 font-body text-label-md uppercase tracking-wide text-on-surface-variant">Status</th>
                    <th scope="col" class="px-4 py-3 text-right font-body text-label-md uppercase tracking-wide text-on-surface-variant">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($items as $facility)
                    <tr class="hover:bg-surface-container">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                @if ($facility->gambar)
                                    <img src="{{ \App\Support\Media::url($facility->gambar) }}" alt="{{ $facility->gambar_alt ?: $facility->nama }}" class="h-12 w-16 shrink-0 rounded border border-outline-variant object-cover">
                                @endif
                                <div>
                                    <p class="font-body text-label-lg text-on-surface">{{ $facility->nama }}</p>
                                    <p class="font-body text-body-sm text-on-surface-variant">{{ \Illuminate\Support\Str::limit($facility->deskripsi, 80) }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 font-body text-body-sm text-on-surface tabular-nums">{{ $facility->urutan }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex rounded px-2 py-1 font-body text-label-sm {{ $facility->status_aktif ? 'bg-primary-container text-primary' : 'bg-surface-container text-on-surface-variant' }}">
                                {{ $facility->status_aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route('admin.fasilitas.edit', $facility) }}" class="font-body text-label-md text-primary hover:underline">Ubah</a>
                            <form method="POST" action="{{ route('admin.fasilitas.destroy', $facility) }}" class="ml-3 inline" onsubmit="return confirm('Hapus fasilitas ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-body text-label-md text-error hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center font-body text-body-md text-on-surface-variant">Belum ada fasilitas yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-gutter-lg">
        <x-paginasi :paginator="$items" />
    </div>
@endsection
