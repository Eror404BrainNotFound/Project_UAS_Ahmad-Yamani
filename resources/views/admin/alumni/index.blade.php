@extends('layouts.admin')

@section('title', 'Alumni - Portal Pengelola')

@section('content')
    <x-admin.page-header label="Data Karier" judul="Direktori Alumni" deskripsi="Kelola data alumni. Informasi kontak pribadi tidak disimpan dan tidak ditampilkan di direktori publik.">
        <x-slot:aksi>
            <a href="{{ route('admin.alumni.create') }}" class="btn-primary !px-4 !py-2.5">
                <span class="material-symbols-outlined text-lg" aria-hidden="true">add</span>
                <span>Tambah Alumni</span>
            </a>
        </x-slot:aksi>
    </x-admin.page-header>

    <div class="mt-gutter-lg">
        <x-admin.search :q="$q" placeholder="Cari nama, program studi, pekerjaan, atau instansi..." />
    </div>

    <div class="mt-gutter-lg overflow-x-auto rounded-md border border-outline-variant bg-surface-container-low">
        <table class="w-full border-collapse text-left">
            <thead class="bg-surface-container">
                <tr>
                    <th scope="col" class="px-4 py-3 font-body text-label-md uppercase tracking-wide text-on-surface-variant">Alumni</th>
                    <th scope="col" class="px-4 py-3 font-body text-label-md uppercase tracking-wide text-on-surface-variant">Program Studi</th>
                    <th scope="col" class="px-4 py-3 font-body text-label-md uppercase tracking-wide text-on-surface-variant">Tahun Lulus</th>
                    <th scope="col" class="px-4 py-3 font-body text-label-md uppercase tracking-wide text-on-surface-variant">Pekerjaan</th>
                    <th scope="col" class="px-4 py-3 text-right font-body text-label-md uppercase tracking-wide text-on-surface-variant">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($items as $alumni)
                    <tr class="hover:bg-surface-container">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                @if ($alumni->foto)
                                    <img src="{{ \App\Support\Media::url($alumni->foto) }}" alt="Foto {{ $alumni->nama }}" class="h-10 w-10 shrink-0 rounded-full border border-outline-variant object-cover">
                                @endif
                                <div>
                                    <p class="font-body text-label-lg text-on-surface">{{ $alumni->nama }}</p>
                                    <p class="font-body text-body-sm text-on-surface-variant">{{ $alumni->slug }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 font-body text-body-sm text-on-surface">{{ $alumni->program_studi }}</td>
                        <td class="px-4 py-3 font-body text-body-sm text-on-surface tabular-nums">{{ $alumni->tahun_lulus }}</td>
                        <td class="px-4 py-3 font-body text-body-sm text-on-surface-variant">
                            {{ $alumni->pekerjaan ?: '-' }}
                            @if ($alumni->instansi)
                                <span class="block">{{ $alumni->instansi }}</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route('admin.alumni.edit', $alumni) }}" class="font-body text-label-md text-primary hover:underline">Ubah</a>
                            <form method="POST" action="{{ route('admin.alumni.destroy', $alumni) }}" class="ml-3 inline" onsubmit="return confirm('Hapus data alumni ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-body text-label-md text-error hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center font-body text-body-md text-on-surface-variant">Belum ada alumni yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-gutter-lg">
        <x-paginasi :paginator="$items" />
    </div>
@endsection
