<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class PengumumanController extends Controller
{
    public function index(): View
    {
        $pengumuman = Post::query()
            ->pengumuman()
            ->aktif()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get()
            ->map(fn (Post $post) => [
                'tanggal' => ($post->published_at ?? $post->created_at)?->toDateString(),
                'kategori' => $post->kategori,
                'judul' => $post->judul,
                'ringkasan' => $post->ringkasan,
                'penting' => (bool) $post->penting,
            ])
            ->all();

        return view('pengumuman', [
            'pengumuman' => $pengumuman,
            'kategoriTersedia' => collect($pengumuman)->pluck('kategori')->filter()->unique()->values()->all(),
        ]);
    }
}
