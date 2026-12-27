<?php

namespace App\Models;

use Database\Factories\AlumniFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'study_program_id',
    'nama',
    'slug',
    'program_studi',
    'tahun_lulus',
    'pekerjaan',
    'instansi',
    'foto',
])]
class Alumni extends Model
{
    /** @use HasFactory<AlumniFactory> */
    use HasFactory;

    /**
     * Nama tabel mengikuti PRD: "alumni" (bukan bentuk plural otomatis).
     */
    protected $table = 'alumni';

    protected function casts(): array
    {
        return [
            'tahun_lulus' => 'integer',
        ];
    }

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function testimonials(): HasMany
    {
        return $this->hasMany(Testimonial::class);
    }
}
