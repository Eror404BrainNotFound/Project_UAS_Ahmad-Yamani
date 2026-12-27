<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;
use Illuminate\View\View;

class ProgramStudiController extends Controller
{
    public function index(): View
    {
        $programStudi = StudyProgram::query()
            ->where('status_aktif', true)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get()
            ->map(fn (StudyProgram $program) => [
                'nama' => $program->nama,
                'slug' => $program->slug,
                'jenjang' => $program->jenjang,
                'deskripsi' => $program->deskripsi,
                'prospek' => $program->prospek_karier ?? [],
                'terserap' => $program->persentase_terserap !== null ? $program->persentase_terserap.'%' : '-',
                'mitra' => $program->mitra ?: '-',
            ])
            ->all();

        return view('program-studi', [
            'programStudi' => $programStudi,
        ]);
    }
}
