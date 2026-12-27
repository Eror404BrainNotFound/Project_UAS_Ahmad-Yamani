<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AlumniRequest;
use App\Models\Alumni;
use App\Models\StudyProgram;
use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AlumniController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Alumni::class);

        $q = trim((string) $request->query('q', ''));

        $items = Alumni::query()
            ->when($q !== '', function (Builder $query) use ($q) {
                $pola = '%'.$q.'%';
                $query->where(function (Builder $sub) use ($pola) {
                    $sub->whereLike('nama', $pola)
                        ->orWhereLike('program_studi', $pola)
                        ->orWhereLike('pekerjaan', $pola)
                        ->orWhereLike('instansi', $pola);
                });
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.alumni.index', [
            'items' => $items,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Alumni::class);

        return view('admin.alumni.create', [
            'alumni' => new Alumni(['tahun_lulus' => now()->year]),
            'programList' => StudyProgram::query()->orderBy('nama')->get(['id', 'nama']),
        ]);
    }

    public function store(AlumniRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data = $this->selaraskanProgram($data);

        if ($request->hasFile('foto')) {
            $data['foto'] = Media::simpan($request->file('foto'), 'alumni');
        }

        Alumni::query()->create($data);

        return redirect()
            ->route('admin.alumni.index')
            ->with('status', 'Alumni berhasil ditambahkan.');
    }

    public function edit(Alumni $alumni): View
    {
        $this->authorize('update', $alumni);

        return view('admin.alumni.edit', [
            'alumni' => $alumni,
            'programList' => StudyProgram::query()->orderBy('nama')->get(['id', 'nama']),
        ]);
    }

    public function update(AlumniRequest $request, Alumni $alumni): RedirectResponse
    {
        $this->authorize('update', $alumni);

        $data = $request->validated();
        $data = $this->selaraskanProgram($data);

        if (! $request->hasFile('foto')) {
            unset($data['foto']);
        }

        $fotoLama = $alumni->foto;

        if ($request->hasFile('foto')) {
            $data['foto'] = Media::simpan($request->file('foto'), 'alumni');
        }

        $alumni->update($data);

        if ($request->hasFile('foto')) {
            Media::hapus($fotoLama);
        }

        return redirect()
            ->route('admin.alumni.index')
            ->with('status', 'Alumni berhasil diperbarui.');
    }

    public function destroy(Alumni $alumni): RedirectResponse
    {
        $this->authorize('delete', $alumni);

        Media::hapus($alumni->foto);
        $alumni->delete();

        return redirect()
            ->route('admin.alumni.index')
            ->with('status', 'Alumni berhasil dihapus.');
    }

    /**
     * Bila relasi program studi dipilih, selaraskan nama program studi.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function selaraskanProgram(array $data): array
    {
        if (! empty($data['study_program_id'])) {
            $program = StudyProgram::query()->find($data['study_program_id']);
            if ($program) {
                $data['program_studi'] = $program->nama;
            }
        }

        return $data;
    }
}
