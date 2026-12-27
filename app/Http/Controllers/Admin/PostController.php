<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Models\Post;
use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

abstract class PostController extends Controller
{
    protected string $tipe;

    protected string $rute;

    protected string $label;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Post::class);

        $q = trim((string) $request->query('q', ''));

        $posts = Post::query()
            ->where('type', $this->tipe)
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
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', [
            'posts' => $posts,
            'q' => $q,
            'tipe' => $this->tipe,
            'rute' => $this->rute,
            'label' => $this->label,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Post::class);

        return view('admin.posts.create', [
            'post' => new Post([
                'type' => $this->tipe,
                'penulis' => auth()->user()->name,
                'status_aktif' => true,
                'penting' => false,
            ]),
            'tipe' => $this->tipe,
            'rute' => $this->rute,
            'label' => $this->label,
        ]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['type'] = $this->tipe;
        $data['user_id'] = $request->user()->id;
        $this->normalisasi($data);

        if (empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('gambar')) {
            $data['gambar'] = Media::simpan($request->file('gambar'), 'posts');
        }

        Post::query()->create($data);

        return redirect()
            ->route($this->rute.'.index')
            ->with('status', $this->label.' berhasil ditambahkan.');
    }

    public function edit(Post $post): View
    {
        abort_if($post->type !== $this->tipe, 404);

        $this->authorize('update', $post);

        return view('admin.posts.edit', [
            'post' => $post,
            'tipe' => $this->tipe,
            'rute' => $this->rute,
            'label' => $this->label,
        ]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        abort_if($post->type !== $this->tipe, 404);

        $this->authorize('update', $post);

        $data = $request->validated();
        $this->normalisasi($data);

        if (! $request->hasFile('gambar')) {
            unset($data['gambar']);
        }

        $gambarLama = $post->gambar;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = Media::simpan($request->file('gambar'), 'posts');
        }

        $post->update($data);

        if ($request->hasFile('gambar')) {
            Media::hapus($gambarLama);
        }

        return redirect()
            ->route($this->rute.'.index')
            ->with('status', $this->label.' berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        abort_if($post->type !== $this->tipe, 404);

        $this->authorize('delete', $post);

        Media::hapus($post->gambar);
        $post->delete();

        return redirect()
            ->route($this->rute.'.index')
            ->with('status', $this->label.' berhasil dihapus.');
    }

    /**
     * Samakan field opsional dengan jenis kontennya.
     *
     * @param  array<string, mixed>  $data
     */
    protected function normalisasi(array &$data): void
    {
        if ($this->tipe === Post::TYPE_PENGUMUMAN) {
            $data['menit_baca'] = null;
        } else {
            $data['penting'] = false;
        }
    }
}
