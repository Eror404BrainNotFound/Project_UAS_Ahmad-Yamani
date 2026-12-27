@extends('layouts.admin')

@section('title', $label . ' - Portal Pengelola')

@section('content')
    <x-admin.page-header label="Konten Redaksi" :judul="$label" :deskripsi="'Kelola daftar ' . strtolower($label) . ' yang tampil di portal publik.'">
        <x-slot:aksi>
            <a href="{{ route($rute . '.create') }}" class="btn-primary !px-4 !py-2.5">
                <span class="material-symbols-outlined text-lg" aria-hidden="true">add</span>
                <span>Tambah {{ $label }}</span>
            </a>
        </x-slot:aksi>
    </x-admin.page-header>

    <div class="mt-gutter-lg">
        <x-admin.search :q="$q" :placeholder="'Cari judul, kategori, atau penulis...'" />
    </div>

    <div class="mt-gutter-lg overflow-x-auto rounded-md border border-outline-variant bg-surface-container-low">
        <table class="w-full border-collapse text-left">
            <thead class="bg-surface-container">
                <tr>
                    <th scope="col" class="px-4 py-3 font-body text-label-md uppercase tracking-wide text-on-surface-variant">Judul</th>
                    <th scope="col" class="px-4 py-3 font-body text-label-md uppercase tracking-wide text-on-surface-variant">Kategori</th>
                    <th scope="col" class="px-4 py-3 font-body text-label-md uppercase tracking-wide text-on-surface-variant">Tanggal</th>
                    <th scope="col" class="px-4 py-3 font-body text-label-md uppercase tracking-wide text-on-surface-variant">Status</th>
                    <th scope="col" class="px-4 py-3 text-right font-body text-label-md uppercase tracking-wide text-on-surface-variant">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($posts as $post)
                    <tr class="hover:bg-surface-container">
                        <td class="px-4 py-3">
                            <div class="flex items-start gap-3">
                                @if ($post->gambar)
                                    <img src="{{ \App\Support\Media::url($post->gambar) }}" alt="{{ $post->gambar_alt ?: $post->judul }}" class="hidden h-12 w-16 shrink-0 rounded border border-outline-variant object-cover sm:block">
                                @endif
                                <div class="min-w-0">
                                    <p class="font-body text-label-lg text-on-surface">{{ $post->judul }}</p>
                                    <p class="font-body text-body-sm text-on-surface-variant">Slug: {{ $post->slug }}</p>
                                    @if ($tipe === \App\Models\Post::TYPE_PENGUMUMAN && $post->penting)
                                        <span class="mt-1 inline-flex rounded-full bg-accent-container px-2 py-0.5 font-body text-label-sm text-on-accent-container">Penting</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 font-body text-body-sm text-on-surface">{{ $post->kategori ?: '-' }}</td>
                        <td class="whitespace-nowrap px-4 py-3 font-body text-body-sm text-on-surface-variant tabular-nums">
                            {{ ($post->published_at ?? $post->created_at)?->translatedFormat('j M Y') ?? '-' }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex rounded px-2 py-1 font-body text-label-sm {{ $post->status_aktif ? 'bg-primary-container text-primary' : 'bg-surface-container text-on-surface-variant' }}">
                                {{ $post->status_aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route($rute . '.edit', $post) }}" class="font-body text-label-md text-primary hover:underline">Ubah</a>
                            <form method="POST" action="{{ route($rute . '.destroy', $post) }}" class="ml-3 inline" onsubmit="return confirm('Hapus konten ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-body text-label-md text-error hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center font-body text-body-md text-on-surface-variant">Belum ada {{ strtolower($label) }} yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-gutter-lg">
        <x-paginasi :paginator="$posts" />
    </div>
@endsection
