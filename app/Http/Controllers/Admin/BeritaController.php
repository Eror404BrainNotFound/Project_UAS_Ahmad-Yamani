<?php

namespace App\Http\Controllers\Admin;

use App\Models\Post;

class BeritaController extends PostController
{
    protected string $tipe = Post::TYPE_BERITA;

    protected string $rute = 'admin.berita';

    protected string $label = 'Berita';
}
