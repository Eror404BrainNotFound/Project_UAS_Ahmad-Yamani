<?php

namespace App\Models;

use Database\Factories\JobVacancyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'judul',
    'slug',
    'perusahaan',
    'lokasi',
    'jenis',
    'deskripsi',
    'batas_lamaran',
    'tautan_lamar',
    'logo',
    'status_aktif',
])]
class JobVacancy extends Model
{
    /** @use HasFactory<JobVacancyFactory> */
    use HasFactory;

    /**
     * Tabel lowongan kerja tetap bernama "jobs" sesuai PRD.
     * Tabel antrean Laravel memakai "queue_jobs".
     */
    protected $table = 'jobs';

    public const JENIS_PENUH_WAKTU = 'Penuh Waktu';

    public const JENIS_PARUH_WAKTU = 'Paruh Waktu';

    public const JENIS_MAGANG = 'Magang';

    public const JENIS = [
        self::JENIS_PENUH_WAKTU,
        self::JENIS_PARUH_WAKTU,
        self::JENIS_MAGANG,
    ];

    protected function casts(): array
    {
        return [
            'batas_lamaran' => 'date',
            'status_aktif' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function creator(): BelongsTo
    {
        return $this->user();
    }

    /**
     * Lowongan yang aktif dan belum melewati batas lamaran.
     */
    public function scopeAktif(Builder $query): Builder
    {
        return $query
            ->where('status_aktif', true)
            ->where('batas_lamaran', '>=', today()->toDateString());
    }
}
