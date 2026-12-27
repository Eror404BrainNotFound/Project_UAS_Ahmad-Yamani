<?php

namespace App\Http\Controllers;

use App\Models\JobVacancy;
use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LowonganController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $jenis = trim((string) $request->query('jenis', ''));

        $dasar = JobVacancy::query()->aktif();

        $totalAktif = (clone $dasar)->count();

        $jumlahPerJenis = collect(JobVacancy::JENIS)
            ->mapWithKeys(fn (string $item) => [
                $item => (clone $dasar)->where('jenis', $item)->count(),
            ])
            ->all();

        $lowongan = (clone $dasar)
            ->when($jenis !== '' && in_array($jenis, JobVacancy::JENIS, true), fn (Builder $query) => $query->where('jenis', $jenis))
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
            ->paginate(5)
            ->through(fn (JobVacancy $job) => $this->kartuLowongan($job))
            ->withQueryString();

        return view('lowongan.index', [
            'lowongan' => $lowongan,
            'q' => $q,
            'jenis' => $jenis,
            'jenisTersedia' => JobVacancy::JENIS,
            'jumlahPerJenis' => $jumlahPerJenis,
            'totalAktif' => $totalAktif,
        ]);
    }

    public function show(string $slug): View
    {
        $job = JobVacancy::query()
            ->aktif()
            ->where('slug', $slug)
            ->firstOrFail();

        $lainnya = JobVacancy::query()
            ->aktif()
            ->whereKeyNot($job->getKey())
            ->orderBy('batas_lamaran')
            ->orderBy('id')
            ->take(3)
            ->get()
            ->map(fn (JobVacancy $item) => $this->kartuLowongan($item))
            ->all();

        return view('lowongan.show', [
            'lowongan' => $this->kartuLowongan($job),
            'lainnya' => $lainnya,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function kartuLowongan(JobVacancy $job): array
    {
        return [
            'slug' => $job->slug,
            'judul' => $job->judul,
            'perusahaan' => $job->perusahaan,
            'lokasi' => $job->lokasi,
            'jenis' => $job->jenis,
            'deskripsi' => $job->deskripsi,
            'batas_lamaran' => $job->batas_lamaran?->toDateString(),
            'tautan_lamar' => $job->tautan_lamar,
            'logo' => Media::url($job->logo),
            'status_aktif' => $job->status_aktif,
        ];
    }
}
