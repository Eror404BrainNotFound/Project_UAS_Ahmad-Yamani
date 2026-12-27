<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudyProgramRequest;
use App\Models\StudyProgram;
use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', StudyProgram::class);

        $q = trim((string) $request->query('q', ''));

        $items = StudyProgram::query()
            ->when($q !== '', function (Builder $query) use ($q) {
                $pola = '%'.$q.'%';
                $query->where(function (Builder $sub) use ($pola) {
                    $sub->whereLike('nama', $pola)
                        ->orWhereLike('jenjang', $pola)
                        ->orWhereLike('deskripsi', $pola)
                        ->orWhereLike('mitra', $pola);
                });
            })
            ->orderBy('urutan')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.program-studi.index', [
            'items' => $items,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', StudyProgram::class);

        return view('admin.program-studi.create', [
            'program' => new StudyProgram([
                'jenjang' => 'S1',
                'urutan' => 0,
                'status_aktif' => true,
            ]),
        ]);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['urutan'] = $data['urutan'] ?? 0;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = Media::simpan($request->file('gambar'), 'program-studi');
        }

        StudyProgram::query()->create($data);

        return redirect()
            ->route('admin.program-studi.index')
            ->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $program): View
    {
        $this->authorize('update', $program);

        return view('admin.program-studi.edit', [
            'program' => $program,
        ]);
    }

    public function update(StudyProgramRequest $request, StudyProgram $program): RedirectResponse
    {
        $this->authorize('update', $program);

        $data = $request->validated();
        $data['urutan'] = $data['urutan'] ?? 0;

        if (! $request->hasFile('gambar')) {
            unset($data['gambar']);
        }

        $gambarLama = $program->gambar;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = Media::simpan($request->file('gambar'), 'program-studi');
        }

        $program->update($data);

        if ($request->hasFile('gambar')) {
            Media::hapus($gambarLama);
        }

        return redirect()
            ->route('admin.program-studi.index')
            ->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $program): RedirectResponse
    {
        $this->authorize('delete', $program);

        Media::hapus($program->gambar);
        $program->delete();

        return redirect()
            ->route('admin.program-studi.index')
            ->with('status', 'Program studi berhasil dihapus.');
    }
}
