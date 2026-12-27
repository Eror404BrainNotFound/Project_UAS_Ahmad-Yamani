<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PageRequest;
use App\Models\Page;
use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Page::class);

        $q = trim((string) $request->query('q', ''));

        $items = Page::query()
            ->when($q !== '', function (Builder $query) use ($q) {
                $pola = '%'.$q.'%';
                $query->where(function (Builder $sub) use ($pola) {
                    $sub->whereLike('judul', $pola)
                        ->orWhereLike('slug', $pola)
                        ->orWhereLike('ringkasan', $pola)
                        ->orWhereLike('konten', $pola);
                });
            })
            ->orderBy('judul')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pages.index', [
            'items' => $items,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Page::class);

        return view('admin.pages.create', [
            'page' => new Page(['status_aktif' => true]),
        ]);
    }

    public function store(PageRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = Media::simpan($request->file('gambar'), 'pages');
        }

        Page::query()->create($data);

        return redirect()
            ->route('admin.pages.index')
            ->with('status', 'Halaman berhasil ditambahkan.');
    }

    public function edit(Page $page): View
    {
        $this->authorize('update', $page);

        return view('admin.pages.edit', [
            'page' => $page,
        ]);
    }

    public function update(PageRequest $request, Page $page): RedirectResponse
    {
        $this->authorize('update', $page);

        $data = $request->validated();

        if (! $request->hasFile('gambar')) {
            unset($data['gambar']);
        }

        $gambarLama = $page->gambar;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = Media::simpan($request->file('gambar'), 'pages');
        }

        $page->update($data);

        if ($request->hasFile('gambar')) {
            Media::hapus($gambarLama);
        }

        return redirect()
            ->route('admin.pages.index')
            ->with('status', 'Halaman berhasil diperbarui.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        $this->authorize('delete', $page);

        Media::hapus($page->gambar);
        $page->delete();

        return redirect()
            ->route('admin.pages.index')
            ->with('status', 'Halaman berhasil dihapus.');
    }
}
