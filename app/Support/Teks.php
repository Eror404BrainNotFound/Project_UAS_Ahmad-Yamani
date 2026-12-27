<?php

namespace App\Support;

class Teks
{
    /**
     * Pecah teks menjadi paragraf berdasarkan baris kosong.
     *
     * @return array<int, string>
     */
    public static function paragraf(?string $teks): array
    {
        if (blank($teks)) {
            return [];
        }

        $bagian = preg_split('/\R{2,}/u', trim($teks)) ?: [];

        return array_values(array_filter(
            array_map('trim', $bagian),
            fn (string $paragraf) => $paragraf !== ''
        ));
    }

    /**
     * Pecah teks menjadi baris dan buang penomoran di awal baris.
     *
     * @return array<int, string>
     */
    public static function baris(?string $teks): array
    {
        if (blank($teks)) {
            return [];
        }

        $baris = preg_split('/\R/u', trim($teks)) ?: [];

        $bersih = array_map(
            fn (string $item) => (string) preg_replace('/^\s*(?:\d+[\.\)]|[-•*])\s*/u', '', trim($item)),
            $baris
        );

        return array_values(array_filter($bersih, fn (string $item) => $item !== ''));
    }
}
