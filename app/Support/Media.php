<?php

namespace App\Support;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class Media
{
    /**
     * Nama disk diambil dari konfigurasi portal.media.disk.
     */
    public static function diskName(): string
    {
        return (string) config('portal.media.disk', 'public');
    }

    public static function disk(): Filesystem
    {
        return Storage::disk(self::diskName());
    }

    /**
     * Simpan berkas unggahan ke disk dari konfigurasi.
     */
    public static function simpan(UploadedFile $file, string $folder): string
    {
        $direktori = trim((string) config('portal.media.directory', 'portal'), '/');
        $tujuan = $direktori !== '' ? $direktori.'/'.trim($folder, '/') : trim($folder, '/');

        $path = $file->store($tujuan, self::diskName());

        if ($path === false) {
            throw new RuntimeException('Gagal menyimpan berkas unggahan.');
        }

        return $path;
    }

    /**
     * Hapus berkas lama dari disk bila ada. Path gambar bawaan publik dilewati.
     */
    public static function hapus(?string $path): void
    {
        if (blank($path) || Str::startsWith($path, ['http://', 'https://', 'data:'])) {
            return;
        }

        $disk = self::disk();

        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }

    /**
     * URL tampilan media melalui disk Storage yang dikonfigurasi.
     * Data contoh lama yang masih berada di public/images tetap didukung.
     */
    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', 'data:'])) {
            return $path;
        }

        $disk = self::disk();

        if ($disk->exists($path)) {
            return $disk->url($path);
        }

        if (is_file(public_path($path))) {
            return asset($path);
        }

        return $disk->url($path);
    }
}
