<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Akun Admin Awal
    |--------------------------------------------------------------------------
    |
    | Kredensial admin awal dibaca dari environment melalui berkas config ini.
    | Jangan menuliskan kredensial langsung di kode atau seeder.
    |
    */

    'admin' => [
        'name' => env('ADMIN_NAME', 'Administrator Portal'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Penyimpanan Media
    |--------------------------------------------------------------------------
    |
    | Disk filesystem dipilih lewat konfigurasi (bukan path tetap di kode).
    | Di produksi disk "public" dapat diganti ke "s3" atau disk Supabase lain
    | tanpa mengubah kode aplikasi.
    |
    */

    'media' => [
        'disk' => env('PORTAL_MEDIA_DISK', 'public'),
        'directory' => env('PORTAL_MEDIA_DIRECTORY', 'portal'),
    ],

];
