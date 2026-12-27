@extends('layouts.admin')

@section('title', 'Tautan - Portal Pengelola')

@section('content')
    <x-admin.page-header label="Konten Footer" judul="Tautan Sistem Informasi" deskripsi="Kelola tautan sistem informasi yang tampil di footer portal.">
        <x-slot:aksi>
            <a href="{{ route('admin.tautan.create') }}" class="btn-primary !px-4 !py-2.5">
                <span class="material-symbols-outlined text-lg" aria-hidden="true">add</span>
                <span>Tambah Tautan</span>
            </a>
        </x-slot:aksi>
    </x-admin.page-header>

    <div class="mt-gutter-lg">
        <x-admin.search :q="$q" placeholder="Cari label, URL, atau kategori..." />
    </div>

    <div class="mt-gutter-lg overflow-x-auto rounded-md border border-outline-variant bg-surface-container-low">
        <table class="w-full border-collapse text-left">
            <thead class="bg-surface-container">
                <tr>
                    <th scope="col" class="px-4 py-3 font-body text-label-md uppercase tracking-wide text-on-surface-variant">Label</th>
                    <th scope="col" class="px-4 py-3 font-body text-label-md uppercase tracking-wide text-on-surface-variant">URL</th>
                    <th scope="col" class="px-4 py-3 font-body text-label-md uppercase tracking-wide text-on-surface-variant">Kategori</th>
                    <th scope="col" class="px-4 py-3 font-body text-label-md uppercase tracking-wide text-on-surface-variant">Urutan</th>
                    <th scope="col" class="px-4 py-3 font-body text-label-md uppercase tracking-wide text-on-surface-variant">Status</th>
                    <th scope="col" class="px-4 py-3 text-right font-body text-label-md uppercase tracking-wide text-on-surface-variant">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($items as $link)
                    <tr class="hover:bg-surface-container">
                        <td class="px-4 py-3 font-body text-label-lg text-on-surface">{{ $link->label }}</td>
                        <td class="max-w-xs truncate px-4 py-3 font-body text-body-sm text-on-surface-variant">{{ $link->url }}</td>
                        <td class="px-4 py-3 font-body text-body-sm text-on-surface">{{ $link->kategori ?: '-' }}</td>
                        <td class="px-4 py-3 font-body text-body-sm text-on-surface tabular-nums">{{ $link->urutan }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex rounded px-2 py-1 font-body text-label-sm {{ $link->status_aktif ? 'bg-primary-container text-primary' : 'bg-surface-container text-on-surface-variant' }}">
                                {{ $link->status_aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route('admin.tautan.edit', $link) }}" class="font-body text-label-md text-primary hover:underline">Ubah</a>
                            <form method="POST" action="{{ route('admin.tautan.destroy', $link) }}" class="ml-3 inline" onsubmit="return confirm('Hapus tautan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-body text-label-md text-error hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center font-body text-body-md text-on-surface-variant">Belum ada tautan yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-gutter-lg">
        <x-paginasi :paginator="$items" />
    </div>
@endsection
