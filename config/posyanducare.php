<?php

return [
    /*
    | Kontak umum yang tampil di footer situs publik.
    */
    'contact_email' => env('POSYANDUCARE_CONTACT_EMAIL', 'halo@posyanducare.example'),

    /*
    | Ukuran halaman (paginasi) per konteks.
    */
    'per_page' => [
        'public_posyandu' => 9,
        'public_articles' => 9,
        'admin' => 8,
        'kader' => 10,
    ],

    /*
    | Batas unggahan (kilobyte).
    */
    'upload_max_kb' => [
        'avatar' => 1024,
        'posyandu_photo' => 2048,
        'article_thumbnail' => 2048,
    ],

    /*
    | Kredensial akun demo untuk seeder. Jangan isi nilai produksi di repository;
    | isi lewat .env. Bila password kosong, seeder membuat password acak dan
    | mencetaknya ke konsol.
    */
    'seed' => [
        'admin_name' => env('SEED_ADMIN_NAME', 'Admin Dinkes'),
        'admin_email' => env('SEED_ADMIN_EMAIL', 'admin@posyanducare.example'),
        'admin_password' => env('SEED_ADMIN_PASSWORD'),
        'kader_password' => env('SEED_KADER_PASSWORD'),
    ],
];
