<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\HeroSlideRequest;
use App\Models\HeroSlide;
use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', HeroSlide::class);

        $q = trim((string) $request->query('q', ''));

        $items = HeroSlide::query()
            ->when($q !== '', function (Builder $query) use ($q) {
                $pola = '%'.$q.'%';
                $query->where(function (Builder $sub) use ($pola) {
                    $sub->whereLike('judul', $pola)
                        ->orWhereLike('caption', $pola)
                        ->orWhereLike('gambar_alt', $pola);
                });
            })
            ->orderBy('urutan')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.hero-slides.index', [
            'items' => $items,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', HeroSlide::class);

        return view('admin.hero-slides.create', [
            'hero' => new HeroSlide(['urutan' => 0, 'status_aktif' => true]),
        ]);
    }

    public function store(HeroSlideRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['urutan'] = $data['urutan'] ?? 0;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = Media::simpan($request->file('gambar'), 'hero-slides');
        }

        HeroSlide::query()->create($data);

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('status', 'Hero slider berhasil ditambahkan.');
    }

    public function edit(HeroSlide $hero): View
    {
        $this->authorize('update', $hero);

        return view('admin.hero-slides.edit', [
            'hero' => $hero,
        ]);
    }

    public function update(HeroSlideRequest $request, HeroSlide $hero): RedirectResponse
    {
        $this->authorize('update', $hero);

        $data = $request->validated();
        $data['urutan'] = $data['urutan'] ?? 0;

        if (! $request->hasFile('gambar')) {
            unset($data['gambar']);
        }

        $gambarLama = $hero->gambar;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = Media::simpan($request->file('gambar'), 'hero-slides');
        }

        $hero->update($data);

        if ($request->hasFile('gambar')) {
            Media::hapus($gambarLama);
        }

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('status', 'Hero slider berhasil diperbarui.');
    }

    public function destroy(HeroSlide $hero): RedirectResponse
    {
        $this->authorize('delete', $hero);

        Media::hapus($hero->gambar);
        $hero->delete();

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('status', 'Hero slider berhasil dihapus.');
    }
}
