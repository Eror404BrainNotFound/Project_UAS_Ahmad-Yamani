<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\JobVacancy;
use App\Models\Page;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Support\Media;
use App\Support\Teks;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function index(): View
    {
        $heroSlides = HeroSlide::query()
            ->where('status_aktif', true)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get()
            ->map(fn (HeroSlide $slide) => [
                'gambar' => Media::url($slide->gambar),
                'alt' => $slide->gambar_alt ?: ($slide->judul ?: 'Hero slider'),
                'caption' => $slide->caption ?: $slide->judul,
                'judul' => $slide->judul,
                'tautan' => $slide->tautan,
                'teks_tautan' => $slide->teks_tautan,
            ])
            ->all();

        $statistik = [
            ['angka' => JobVacancy::query()->aktif()->count().'+', 'label' => 'Lowongan aktif saat ini'],
            ['angka' => number_format(Alumni::query()->count(), 0, ',', '.'), 'label' => 'Alumni terdaftar'],
            ['angka' => (string) StudyProgram::query()->where('status_aktif', true)->count(), 'label' => 'Program studi aktif'],
        ];

        $sambutanPage = Page::query()
            ->where('slug', 'sambutan')
            ->where('status_aktif', true)
            ->first();

        $sambutan = $sambutanPage ? [
            'nama' => $sambutanPage->meta_judul ?: $sambutanPage->judul,
            'jabatan' => $sambutanPage->meta_deskripsi ?: '',
            'foto' => Media::url($sambutanPage->gambar),
            'kutipan' => $sambutanPage->ringkasan ?: '',
            'paragraf' => implode(' ', Teks::paragraf($sambutanPage->konten)),
        ] : null;

        $lowonganTerbaru = JobVacancy::query()
            ->aktif()
            ->orderBy('batas_lamaran')
            ->orderBy('id')
            ->take(4)
            ->get()
            ->map(fn (JobVacancy $job) => [
                'slug' => $job->slug,
                'judul' => $job->judul,
                'perusahaan' => $job->perusahaan,
                'lokasi' => $job->lokasi,
                'jenis' => $job->jenis,
                'batas_lamaran' => $job->batas_lamaran?->toDateString(),
            ])
            ->all();

        $berita = Post::query()
            ->berita()
            ->aktif()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get()
            ->map(fn (Post $post) => $this->kartuBerita($post))
            ->values();

        $pengumuman = Post::query()
            ->pengumuman()
            ->aktif()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get()
            ->map(fn (Post $post) => [
                'tanggal' => ($post->published_at ?? $post->created_at)?->toDateString(),
                'kategori' => $post->kategori,
                'judul' => $post->judul,
                'ringkasan' => $post->ringkasan,
                'penting' => (bool) $post->penting,
            ])
            ->all();

        $visiMisiPage = Page::query()
            ->where('slug', 'visi-misi')
            ->where('status_aktif', true)
            ->first();

        $visiMisi = [];

        if ($visiMisiPage) {
            $visiMisi[] = [
                'nomor' => '01',
                'judul' => 'Visi',
                'deskripsi' => $visiMisiPage->visi(),
            ];

            $misi = $visiMisiPage->misi();
            if ($misi !== []) {
                $visiMisi[] = [
                    'nomor' => '02',
                    'judul' => 'Misi',
                    'deskripsi' => implode(' ', $misi),
                ];
            }
        }

        $programStudi = StudyProgram::query()
            ->where('status_aktif', true)
            ->orderBy('urutan')
            ->orderBy('id')
            ->take(4)
            ->get()
            ->map(fn (StudyProgram $program) => [
                'nama' => $program->nama,
                'deskripsi' => $program->deskripsi,
                'terserap' => $program->persentase_terserap !== null
                    ? $program->persentase_terserap.'% terserap dalam 6 bulan'
                    : '-',
                'mitra' => $program->mitra ?: '-',
            ])
            ->all();

        $fasilitas = Facility::query()
            ->where('status_aktif', true)
            ->orderBy('urutan')
            ->orderBy('id')
            ->take(3)
            ->get()
            ->map(fn (Facility $facility) => [
                'nama' => $facility->nama,
                'deskripsi' => $facility->deskripsi,
                'gambar' => Media::url($facility->gambar),
                'gambar_alt' => $facility->gambar_alt ?: $facility->nama,
            ])
            ->all();

        $testimoni = Testimonial::query()
            ->where('status_aktif', true)
            ->orderBy('urutan')
            ->orderBy('id')
            ->take(2)
            ->get()
            ->map(fn (Testimonial $testimonial) => [
                'kutipan' => $testimonial->kutipan,
                'nama' => $testimonial->nama,
                'keterangan' => $testimonial->keterangan,
                'foto' => Media::url($testimonial->foto),
            ])
            ->all();

        return view('beranda', [
            'heroSlides' => $heroSlides,
            'statistik' => $statistik,
            'sambutan' => $sambutan,
            'lowonganTerbaru' => $lowonganTerbaru,
            'beritaUtama' => $berita->first(),
            'beritaPendamping' => $berita->slice(1, 2)->values()->all(),
            'pengumuman' => $pengumuman,
            'visiMisi' => $visiMisi,
            'programStudi' => $programStudi,
            'fasilitas' => $fasilitas,
            'testimoni' => $testimoni,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function kartuBerita(Post $post): array
    {
        return [
            'slug' => $post->slug,
            'judul' => $post->judul,
            'kategori' => $post->kategori,
            'tanggal' => ($post->published_at ?? $post->created_at)?->toDateString(),
            'penulis' => $post->penulis,
            'menit_baca' => $post->menit_baca,
            'gambar' => Media::url($post->gambar),
            'gambar_alt' => $post->gambar_alt ?: $post->judul,
            'ringkasan' => $post->ringkasan,
            'isi' => Teks::paragraf($post->isi),
        ];
    }
}
