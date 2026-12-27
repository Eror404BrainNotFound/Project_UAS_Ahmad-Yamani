@extends('layouts.admin')

@section('title', 'Lowongan Kerja - Portal Pengelola')

@section('content')
    <x-admin.page-header label="Data Karier" judul="Lowongan Kerja" deskripsi="Kelola lowongan kerja dan magang. Lowongan kedaluwarsa atau nonaktif tidak tampil di portal publik.">
        <x-slot:aksi>
            <a href="{{ route('admin.lowongan.create') }}" class="btn-primary !px-4 !py-2.5">
                <span class="material-symbols-outlined text-lg" aria-hidden="true">add</span>
                <span>Tambah Lowongan</span>
            </a>
        </x-slot:aksi>
    </x-admin.page-header>

    <div class="mt-gutter-lg">
        <x-admin.search :q="$q" placeholder="Cari posisi, perusahaan, lokasi, atau jenis..." />
    </div>

    <div class="mt-gutter-lg overflow-x-auto rounded-md border border-outline-variant bg-surface-container-low">
        <table class="w-full border-collapse text-left">
            <thead class="bg-surface-container">
                <tr>
                    <th scope="col" class="px-4 py-3 font-body text-label-md uppercase tracking-wide text-on-surface-variant">Posisi</th>
                    <th scope="col" class="px-4 py-3 font-body text-label-md uppercase tracking-wide text-on-surface-variant">Perusahaan</th>
                    <th scope="col" class="px-4 py-3 font-body text-label-md uppercase tracking-wide text-on-surface-variant">Jenis</th>
                    <th scope="col" class="px-4 py-3 font-body text-label-md uppercase tracking-wide text-on-surface-variant">Batas Lamaran</th>
                    <th scope="col" class="px-4 py-3 font-body text-label-md uppercase tracking-wide text-on-surface-variant">Status</th>
                    <th scope="col" class="px-4 py-3 text-right font-body text-label-md uppercase tracking-wide text-on-surface-variant">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($items as $job)
                    <tr class="hover:bg-surface-container">
                        <td class="px-4 py-3">
                            <p class="font-body text-label-lg text-on-surface">{{ $job->judul }}</p>
                            <p class="font-body text-body-sm text-on-surface-variant">{{ $job->lokasi }} &middot; {{ $job->slug }}</p>
                        </td>
                        <td class="px-4 py-3 font-body text-body-sm text-on-surface">{{ $job->perusahaan }}</td>
                        <td class="px-4 py-3 font-body text-body-sm text-on-surface">{{ $job->jenis }}</td>
                        <td class="whitespace-nowrap px-4 py-3 font-body text-body-sm text-on-surface-variant tabular-nums">
                            {{ $job->batas_lamaran?->translatedFormat('j M Y') ?? '-' }}
                            @if ($job->batas_lamaran && $job->batas_lamaran->lt(today()))
                                <span class="mt-1 block font-body text-label-sm text-error">Kedaluwarsa</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex rounded px-2 py-1 font-body text-label-sm {{ $job->status_aktif ? 'bg-primary-container text-primary' : 'bg-surface-container text-on-surface-variant' }}">
                                {{ $job->status_aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route('admin.lowongan.edit', $job) }}" class="font-body text-label-md text-primary hover:underline">Ubah</a>
                            <form method="POST" action="{{ route('admin.lowongan.destroy', $job) }}" class="ml-3 inline" onsubmit="return confirm('Hapus lowongan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-body text-label-md text-error hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center font-body text-body-md text-on-surface-variant">Belum ada lowongan yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-gutter-lg">
        <x-paginasi :paginator="$items" />
    </div>
@endsection
