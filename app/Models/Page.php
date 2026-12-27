<?php

namespace App\Models;

use App\Support\Teks;
use Database\Factories\PageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'judul',
    'slug',
    'ringkasan',
    'konten',
    'gambar',
    'meta_judul',
    'meta_deskripsi',
    'status_aktif',
])]
class Page extends Model
{
    /** @use HasFactory<PageFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'status_aktif' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Teks visi. Bila konten memuat penanda "Visi:", ambil bagian tersebut;
     * jika tidak, gunakan ringkasan halaman.
     */
    public function visi(): ?string
    {
        foreach (Teks::paragraf($this->konten) as $paragraf) {
            if (preg_match('/^Visi\s*:\s*(.+)$/isu', $paragraf, $cocok)) {
                return trim((string) preg_replace('/\s+/u', ' ', $cocok[1]));
            }
        }

        return $this->ringkasan;
    }

    /**
     * Daftar misi yang tersimpan satu baris per butir pada kolom konten.
     * Penanda "Visi:" dan "Misi:" dibuang dari hasil.
     *
     * @return array<int, string>
     */
    public function misi(): array
    {
        $teks = (string) $this->konten;
        $posisi = mb_stripos($teks, 'Misi:');

        if ($posisi !== false) {
            $teks = mb_substr($teks, $posisi + mb_strlen('Misi:'));
        } else {
            $teks = (string) preg_replace('/^\s*Visi\s*:.*$/imu', '', $teks);
        }

        return Teks::baris($teks);
    }

    /**
     * Daftar paragraf konten halaman.
     *
     * @return array<int, string>
     */
    public function paragraf(): array
    {
        return Teks::paragraf($this->konten);
    }
}
