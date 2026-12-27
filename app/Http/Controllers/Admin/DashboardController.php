<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use App\Models\JobVacancy;
use App\Models\Post;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalLowonganAktif' => JobVacancy::query()->aktif()->count(),
            'totalBerita' => Post::query()->berita()->aktif()->count(),
            'totalPengumuman' => Post::query()->pengumuman()->aktif()->count(),
            'totalAlumni' => Alumni::query()->count(),
            'totalPengguna' => User::query()->count(),
        ]);
    }
}
