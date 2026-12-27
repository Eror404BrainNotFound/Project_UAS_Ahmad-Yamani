<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Slug
{
    /**
     * Buat slug unik untuk model Eloquent berdasarkan teks sumber.
     *
     * @param  class-string<Model>  $modelClass
     */
    public static function unik(string $sumber, string $modelClass, ?int $abaikanId = null): string
    {
        $dasar = Str::slug($sumber);
        $dasar = $dasar !== '' ? $dasar : 'item';

        $kandidat = $dasar;
        $nomor = 2;

        while (
            $modelClass::query()
                ->where('slug', $kandidat)
                ->when($abaikanId !== null, fn ($query) => $query->whereKeyNot($abaikanId))
                ->exists()
        ) {
            $kandidat = $dasar.'-'.$nomor;
            $nomor++;
        }

        return $kandidat;
    }
}
