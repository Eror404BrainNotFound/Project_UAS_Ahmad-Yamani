<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Support\Media;
use App\Support\Teks;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BeritaController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));

        $kategoriTersedia = Post::query()
            ->berita()
            ->aktif()
            ->whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori')
            ->all();

        $paginasi = Post::query()
            ->berita()
            ->aktif()
            ->when($kategori !== '', fn (Builder $query) => $query->where('kategori', $kategori))
            ->when($q !== '', function (Builder $query) use ($q) {
                $pola = '%'.$q.'%';
                $query->where(function (Builder $sub) use ($pola) {
                    $sub->whereLike('judul', $pola)
                        ->orWhereLike('kategori', $pola)
                        ->orWhereLike('ringkasan', $pola)
                        ->orWhereLike('isi', $pola)
                        ->orWhereLike('penulis', $pola);
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(5)
            ->through(fn (Post $post) => $this->kartuBerita($post))
            ->withQueryString();

        $koleksi = collect($paginasi->items());
        $beritaUtama = $paginasi->currentPage() === 1 ? $koleksi->first() : null;
        $daftarBerita = $beritaUtama ? $koleksi->slice(1)->values() : $koleksi;

        return view('berita.index', [
            'beritaUtama' => $beritaUtama,
            'daftarBerita' => $daftarBerita,
            'paginasi' => $paginasi,
            'q' => $q,
            'kategori' => $kategori,
            'kategoriTersedia' => $kategoriTersedia,
        ]);
    }

    public function show(string $slug): View
    {
        $post = Post::query()
            ->berita()
            ->aktif()
            ->where('slug', $slug)
            ->firstOrFail();

        $samaKategori = Post::query()
            ->berita()
            ->aktif()
            ->whereKeyNot($post->getKey())
            ->when($post->kategori, fn (Builder $query) => $query->where('kategori', $post->kategori))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        $kategoriLain = Post::query()
            ->berita()
            ->aktif()
            ->whereKeyNot($post->getKey())
            ->when($post->kategori, fn (Builder $query) => $query->where('kategori', '!=', $post->kategori))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        $terkait = $samaKategori
            ->concat($kategoriLain)
            ->unique('id')
            ->take(3)
            ->map(fn (Post $item) => $this->kartuBerita($item))
            ->values()
            ->all();

        return view('berita.show', [
            'berita' => $this->kartuBerita($post),
            'terkait' => $terkait,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function kartuBerita(Post $post): array
    {
        return [
            'slug' => $post->slug,
            'judul' => $post->judul,
            'kategori' => $post->kategori,
            'tanggal' => ($post->published_at ?? $post->created_at)?->toDateString(),
            'penulis' => $post->penulis,
            'menit_baca' => $post->menit_baca,
            'gambar' => Media::url($post->gambar),
            'gambar_alt' => $post->gambar_alt ?: $post->judul,
            'ringkasan' => $post->ringkasan,
            'isi' => Teks::paragraf($post->isi),
        ];
    }
}
