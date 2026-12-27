<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FacilityRequest;
use App\Models\Facility;
use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Facility::class);

        $q = trim((string) $request->query('q', ''));

        $items = Facility::query()
            ->when($q !== '', function (Builder $query) use ($q) {
                $pola = '%'.$q.'%';
                $query->where(function (Builder $sub) use ($pola) {
                    $sub->whereLike('nama', $pola)
                        ->orWhereLike('deskripsi', $pola)
                        ->orWhereLike('gambar_alt', $pola);
                });
            })
            ->orderBy('urutan')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.fasilitas.index', [
            'items' => $items,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Facility::class);

        return view('admin.fasilitas.create', [
            'facility' => new Facility(['urutan' => 0, 'status_aktif' => true]),
        ]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['urutan'] = $data['urutan'] ?? 0;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = Media::simpan($request->file('gambar'), 'fasilitas');
        }

        Facility::query()->create($data);

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('status', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        $this->authorize('update', $facility);

        return view('admin.fasilitas.edit', [
            'facility' => $facility,
        ]);
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $this->authorize('update', $facility);

        $data = $request->validated();
        $data['urutan'] = $data['urutan'] ?? 0;

        if (! $request->hasFile('gambar')) {
            unset($data['gambar']);
        }

        $gambarLama = $facility->gambar;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = Media::simpan($request->file('gambar'), 'fasilitas');
        }

        $facility->update($data);

        if ($request->hasFile('gambar')) {
            Media::hapus($gambarLama);
        }

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $this->authorize('delete', $facility);

        Media::hapus($facility->gambar);
        $facility->delete();

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('status', 'Fasilitas berhasil dihapus.');
    }
}
