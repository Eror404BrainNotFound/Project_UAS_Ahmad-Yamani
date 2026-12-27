<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TestimonialRequest;
use App\Models\Alumni;
use App\Models\Testimonial;
use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Testimonial::class);

        $q = trim((string) $request->query('q', ''));

        $items = Testimonial::query()
            ->when($q !== '', function (Builder $query) use ($q) {
                $pola = '%'.$q.'%';
                $query->where(function (Builder $sub) use ($pola) {
                    $sub->whereLike('nama', $pola)
                        ->orWhereLike('keterangan', $pola)
                        ->orWhereLike('kutipan', $pola);
                });
            })
            ->orderBy('urutan')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.testimoni.index', [
            'items' => $items,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Testimonial::class);

        return view('admin.testimoni.create', [
            'testimonial' => new Testimonial(['urutan' => 0, 'status_aktif' => true]),
            'alumniList' => Alumni::query()->orderBy('nama')->get(['id', 'nama']),
        ]);
    }

    public function store(TestimonialRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['urutan'] = $data['urutan'] ?? 0;

        if ($request->hasFile('foto')) {
            $data['foto'] = Media::simpan($request->file('foto'), 'testimoni');
        }

        Testimonial::query()->create($data);

        return redirect()
            ->route('admin.testimoni.index')
            ->with('status', 'Testimoni berhasil ditambahkan.');
    }

    public function edit(Testimonial $testimonial): View
    {
        $this->authorize('update', $testimonial);

        return view('admin.testimoni.edit', [
            'testimonial' => $testimonial,
            'alumniList' => Alumni::query()->orderBy('nama')->get(['id', 'nama']),
        ]);
    }

    public function update(TestimonialRequest $request, Testimonial $testimonial): RedirectResponse
    {
        $this->authorize('update', $testimonial);

        $data = $request->validated();
        $data['urutan'] = $data['urutan'] ?? 0;

        if (! $request->hasFile('foto')) {
            unset($data['foto']);
        }

        $fotoLama = $testimonial->foto;

        if ($request->hasFile('foto')) {
            $data['foto'] = Media::simpan($request->file('foto'), 'testimoni');
        }

        $testimonial->update($data);

        if ($request->hasFile('foto')) {
            Media::hapus($fotoLama);
        }

        return redirect()
            ->route('admin.testimoni.index')
            ->with('status', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $this->authorize('delete', $testimonial);

        Media::hapus($testimonial->foto);
        $testimonial->delete();

        return redirect()
            ->route('admin.testimoni.index')
            ->with('status', 'Testimoni berhasil dihapus.');
    }
}
