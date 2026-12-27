@extends('layouts.admin')

@section('title', 'Manajemen Pengguna - Portal Pengelola')

@section('content')
    <x-admin.page-header
        label="Manajemen Pengguna"
        judul="Daftar Pengguna"
        deskripsi="Akun admin dan editor yang dapat mengakses portal pengelola."
    >
        <x-slot:aksi>
            <a href="{{ route('admin.users.create') }}" class="btn-primary !px-4 !py-2.5">
                <span class="material-symbols-outlined text-lg" aria-hidden="true">person_add</span>
                <span>Tambah Pengguna</span>
            </a>
        </x-slot:aksi>
    </x-admin.page-header>

    <div class="mt-gutter-lg">
        <x-admin.search :q="$q" placeholder="Cari nama, email, atau role..." />
    </div>

    <div class="mt-gutter-lg overflow-x-auto rounded-md border border-outline-variant bg-surface-container-low">
        <table class="w-full border-collapse text-left">
            <thead class="bg-surface-container">
                <tr>
                    <th scope="col" class="px-4 py-3 font-body text-label-md uppercase tracking-wide text-on-surface-variant">Nama</th>
                    <th scope="col" class="px-4 py-3 font-body text-label-md uppercase tracking-wide text-on-surface-variant">Email</th>
                    <th scope="col" class="px-4 py-3 font-body text-label-md uppercase tracking-wide text-on-surface-variant">Role</th>
                    <th scope="col" class="px-4 py-3 font-body text-label-md uppercase tracking-wide text-on-surface-variant">Terdaftar</th>
                    <th scope="col" class="px-4 py-3 text-right font-body text-label-md uppercase tracking-wide text-on-surface-variant">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($items as $user)
                    <tr class="hover:bg-surface-container">
                        <td class="px-4 py-3 font-body text-body-md text-on-surface">
                            {{ $user->name }}
                            @if ($user->is(auth()->user()))
                                <span class="ml-1 rounded bg-primary-container px-1.5 py-0.5 font-body text-label-sm text-primary">Anda</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-body text-body-md text-on-surface">{{ $user->email }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex rounded px-2 py-1 font-body text-label-sm {{ $user->isAdmin() ? 'bg-primary-container text-primary' : 'bg-surface-container text-on-surface-variant' }}">
                                {{ $user->isAdmin() ? 'Admin' : 'Editor' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 font-body text-body-sm text-on-surface-variant tabular-nums">{{ $user->created_at?->translatedFormat('j M Y') ?? '-' }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route('admin.users.edit', $user) }}" class="font-body text-label-md text-primary hover:underline">Ubah</a>
                            @if (! $user->is(auth()->user()))
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="ml-3 inline" onsubmit="return confirm('Hapus pengguna ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-body text-label-md text-error hover:underline">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center font-body text-body-md text-on-surface-variant">Belum ada pengguna yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-gutter-lg">
        <x-paginasi :paginator="$items" />
    </div>
@endsection
