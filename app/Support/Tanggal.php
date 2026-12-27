<?php

namespace App\Support;

use Illuminate\Support\Carbon;

class Tanggal
{
    public static function panjang(?string $tanggal): string
    {
        if (! $tanggal) {
            return '-';
        }

        return Carbon::parse($tanggal)->locale('id')->translatedFormat('j F Y');
    }

    public static function singkat(?string $tanggal): string
    {
        if (! $tanggal) {
            return '-';
        }

        return Carbon::parse($tanggal)->locale('id')->translatedFormat('j M Y');
    }

    public static function sisaHari(string $batas): int
    {
        return (int) Carbon::today()->diffInDays(Carbon::parse($batas)->startOfDay(), false);
    }

    public static function segeraDitutup(string $batas): bool
    {
        $sisa = self::sisaHari($batas);

        return $sisa >= 0 && $sisa <= 7;
    }
}
