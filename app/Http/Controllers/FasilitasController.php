<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Support\Media;
use Illuminate\View\View;

class FasilitasController extends Controller
{
    public function index(): View
    {
        $fasilitas = Facility::query()
            ->where('status_aktif', true)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get()
            ->map(fn (Facility $facility) => [
                'nama' => $facility->nama,
                'slug' => $facility->slug,
                'deskripsi' => $facility->deskripsi,
                'gambar' => Media::url($facility->gambar),
                'gambar_alt' => $facility->gambar_alt ?: $facility->nama,
            ])
            ->all();

        return view('fasilitas', [
            'fasilitas' => $fasilitas,
        ]);
    }
}
