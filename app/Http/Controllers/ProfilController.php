<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\JobVacancy;
use App\Models\Page;
use App\Models\StudyProgram;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function index(): View
    {
        $profil = Page::query()
            ->where('slug', 'profil')
            ->where('status_aktif', true)
            ->first();

        $visiMisi = Page::query()
            ->where('slug', 'visi-misi')
            ->where('status_aktif', true)
            ->first();

        return view('profil', [
            'pengantar' => $profil ? implode(' ', $profil->paragraf()) : '',
            'visi' => $visiMisi?->visi() ?? '',
            'misi' => $visiMisi?->misi() ?? [],
            'sasaran' => [
                ['angka' => number_format(Alumni::query()->count(), 0, ',', '.').'+', 'label' => 'Alumni terdaftar'],
                ['angka' => (string) StudyProgram::query()->where('status_aktif', true)->count(), 'label' => 'Program studi aktif'],
                ['angka' => (string) JobVacancy::query()->aktif()->count(), 'label' => 'Lowongan aktif'],
            ],
        ]);
    }
}
