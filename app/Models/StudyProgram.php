<?php

namespace App\Models;

use Database\Factories\StudyProgramFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'nama',
    'slug',
    'jenjang',
    'deskripsi',
    'prospek_karier',
    'persentase_terserap',
    'mitra',
    'gambar',
    'urutan',
    'status_aktif',
])]
class StudyProgram extends Model
{
    /** @use HasFactory<StudyProgramFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'prospek_karier' => 'array',
            'persentase_terserap' => 'integer',
            'urutan' => 'integer',
            'status_aktif' => 'boolean',
        ];
    }

    public function alumni(): HasMany
    {
        return $this->hasMany(Alumni::class);
    }
}
