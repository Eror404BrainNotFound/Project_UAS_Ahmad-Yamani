<?php

namespace App\Http\Controllers\Admin;

use App\Models\Post;

class PengumumanController extends PostController
{
    protected string $tipe = Post::TYPE_PENGUMUMAN;

    protected string $rute = 'admin.pengumuman';

    protected string $label = 'Pengumuman';
}
