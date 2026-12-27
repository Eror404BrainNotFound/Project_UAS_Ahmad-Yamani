<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\JobVacancyRequest;
use App\Models\JobVacancy;
use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobVacancyController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', JobVacancy::class);

        $q = trim((string) $request->query('q', ''));

        $items = JobVacancy::query()
            ->when($q !== '', function (Builder $query) use ($q) {
                $pola = '%'.$q.'%';
                $query->where(function (Builder $sub) use ($pola) {
                    $sub->whereLike('judul', $pola)
                        ->orWhereLike('perusahaan', $pola)
                        ->orWhereLike('lokasi', $pola)
                        ->orWhereLike('jenis', $pola);
                });
            })
            ->orderBy('batas_lamaran')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.lowongan.index', [
            'items' => $items,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', JobVacancy::class);

        return view('admin.lowongan.create', [
            'job' => new JobVacancy([
                'jenis' => JobVacancy::JENIS_PENUH_WAKTU,
                'status_aktif' => true,
                'batas_lamaran' => now()->addMonth()->toDateString(),
            ]),
        ]);
    }

    public function store(JobVacancyRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        if ($request->hasFile('logo')) {
            $data['logo'] = Media::simpan($request->file('logo'), 'lowongan');
        }

        JobVacancy::query()->create($data);

        return redirect()
            ->route('admin.lowongan.index')
            ->with('status', 'Lowongan kerja berhasil ditambahkan.');
    }

    public function edit(JobVacancy $job): View
    {
        $this->authorize('update', $job);

        return view('admin.lowongan.edit', [
            'job' => $job,
        ]);
    }

    public function update(JobVacancyRequest $request, JobVacancy $job): RedirectResponse
    {
        $this->authorize('update', $job);

        $data = $request->validated();

        if (! $request->hasFile('logo')) {
            unset($data['logo']);
        }

        $logoLama = $job->logo;

        if ($request->hasFile('logo')) {
            $data['logo'] = Media::simpan($request->file('logo'), 'lowongan');
        }

        $job->update($data);

        if ($request->hasFile('logo')) {
            Media::hapus($logoLama);
        }

        return redirect()
            ->route('admin.lowongan.index')
            ->with('status', 'Lowongan kerja berhasil diperbarui.');
    }

    public function destroy(JobVacancy $job): RedirectResponse
    {
        $this->authorize('delete', $job);

        Media::hapus($job->logo);
        $job->delete();

        return redirect()
            ->route('admin.lowongan.index')
            ->with('status', 'Lowongan kerja berhasil dihapus.');
    }
}
