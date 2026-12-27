<?php

namespace App\Models;

use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'type',
    'judul',
    'slug',
    'kategori',
    'ringkasan',
    'isi',
    'gambar',
    'gambar_alt',
    'penulis',
    'menit_baca',
    'penting',
    'status_aktif',
    'published_at',
])]
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory;

    public const TYPE_BERITA = 'berita';

    public const TYPE_PENGUMUMAN = 'pengumuman';

    protected function casts(): array
    {
        return [
            'menit_baca' => 'integer',
            'penting' => 'boolean',
            'status_aktif' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeBerita(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_BERITA);
    }

    public function scopePengumuman(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_PENGUMUMAN);
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status_aktif', true);
    }
}
