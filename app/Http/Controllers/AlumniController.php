<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AlumniController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $tahun = trim((string) $request->query('tahun', ''));
        $prodi = trim((string) $request->query('prodi', ''));

        $tahunTersedia = Alumni::query()
            ->distinct()
            ->orderByDesc('tahun_lulus')
            ->pluck('tahun_lulus')
            ->map(fn ($item) => (int) $item)
            ->all();

        $prodiTersedia = Alumni::query()
            ->whereNotNull('program_studi')
            ->distinct()
            ->orderBy('program_studi')
            ->pluck('program_studi')
            ->all();

        $filterTahun = $tahun !== '' && in_array((int) $tahun, $tahunTersedia, true) ? (int) $tahun : null;
        $filterProdi = $prodi !== '' && in_array($prodi, $prodiTersedia, true) ? $prodi : null;

        $paginasi = Alumni::query()
            ->when($q !== '', fn (Builder $query) => $query->whereLike('nama', '%'.$q.'%'))
            ->when($filterTahun !== null, fn (Builder $query) => $query->where('tahun_lulus', $filterTahun))
            ->when($filterProdi !== null, fn (Builder $query) => $query->where('program_studi', $filterProdi))
            ->orderBy('id')
            ->paginate(8)
            ->through(fn (Alumni $alumni) => [
                'nama' => $alumni->nama,
                'slug' => $alumni->slug,
                'program_studi' => $alumni->program_studi,
                'tahun_lulus' => $alumni->tahun_lulus,
                'pekerjaan' => $alumni->pekerjaan,
                'instansi' => $alumni->instansi,
                'foto' => Media::url($alumni->foto),
            ])
            ->withQueryString();

        return view('alumni.index', [
            'alumni' => $paginasi,
            'q' => $q,
            'tahun' => $filterTahun !== null ? (string) $filterTahun : '',
            'prodi' => $filterProdi ?? '',
            'tahunTersedia' => $tahunTersedia,
            'prodiTersedia' => $prodiTersedia,
            'totalAlumni' => Alumni::query()->count(),
        ]);
    }
}
