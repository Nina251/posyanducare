<?php

return [
    /*
    | Kontak umum yang tampil di footer situs publik.
    */
    'contact_email' => env('POSYANDUCARE_CONTACT_EMAIL', 'halo@posyanducare.example'),

    /*
    | Mode demonstrasi: menampilkan label "Data demonstrasi" dan daftar email akun
    | demo di halaman login (tanpa password). Default nonaktif untuk produksi.
    */
    'demo_mode' => (bool) env('POSYANDUCARE_DEMO', false),
    'demo_kader_email' => env('POSYANDUCARE_DEMO_KADER_EMAIL', 'kader@posyanducare.example'),

    /*
    | Atribusi foto ilustrasi (lisensi CC BY-SA 4.0 mewajibkan atribusi).
    */
    'photo_credit' => 'Foto: Wikimedia Commons, CC BY-SA 4.0 (Lefaan).',

    /*
    | Konten statis dari desain Figma (bukan data operasional).
    */
    'home_features' => [
        ['title' => 'Jelas', 'text' => 'Jadwal, lokasi, dan layanan ditulis dengan bahasa sehari-hari.'],
        ['title' => 'Mudah dibuka', 'text' => 'Cukup dari ponsel, tanpa daftar dan tanpa login.'],
        ['title' => 'Tertata', 'text' => 'Data setiap Posyandu dikelola Admin dan kadernya sendiri.'],
        ['title' => 'Untuk keluarga', 'text' => 'Dirancang untuk ibu, ayah, dan wali yang sibuk.'],
    ],

    'home_checklist' => [
        ['title' => 'Buku KIA / KMS', 'text' => 'Selalu dibawa agar hasil timbang tercatat.'],
        ['title' => 'Identitas', 'text' => 'KTP orang tua atau Kartu Keluarga bila diminta.'],
        ['title' => 'Perlengkapan anak', 'text' => 'Popok, baju ganti, kain gendong untuk dacin.'],
        ['title' => 'Kebutuhan pribadi', 'text' => 'Air minum, camilan sehat, mainan kecil.'],
    ],

    'posyandu_flow' => [
        ['title' => 'Pendaftaran', 'text' => 'Serahkan Buku KIA ke kader di meja pertama.'],
        ['title' => 'Penimbangan & pengukuran', 'text' => 'Anak ditimbang dan diukur panjang atau tinggi badannya.'],
        ['title' => 'Pencatatan', 'text' => 'Hasil dicatat di KMS dan buku register Posyandu.'],
        ['title' => 'Penyuluhan', 'text' => 'Kader menjelaskan hasil dan memberi saran gizi.'],
        ['title' => 'Pelayanan kesehatan', 'text' => 'Imunisasi, vitamin A, atau pemeriksaan oleh bidan bila tersedia.'],
    ],

    'checklist_tips' => [
        'Cek lagi tanggal dan jam di halaman Jadwal.',
        'Datang di awal jam layanan agar antrean lebih pendek.',
        'Bila anak demam tinggi, sampaikan ke kader sebelum imunisasi.',
    ],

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
    | Checklist persiapan kunjungan (FR-PUB-016) — konten statis dari desain Figma
    | "Checklist". Status centang hanya di localStorage peramban, tidak disimpan di database.
    */
    'checklist' => [
        ['key' => 'dokumen', 'title' => 'Buku KIA / KMS', 'description' => 'Dokumen utama untuk mencatat hasil timbang dan imunisasi.', 'items' => [
            ['key' => 'buku-kia', 'label' => 'Buku KIA (buku merah muda)', 'hint' => 'Termasuk halaman KMS anak'],
            ['key' => 'kms-lama', 'label' => 'KMS lama, bila masih dipakai', 'hint' => 'Bawa juga bila anak pindah dari Posyandu lain'],
        ]],
        ['key' => 'identitas', 'title' => 'Identitas yang diperlukan', 'description' => 'Biasanya hanya diminta saat kunjungan pertama atau pindah Posyandu.', 'items' => [
            ['key' => 'ktp', 'label' => 'KTP orang tua atau wali', 'hint' => null],
            ['key' => 'kk', 'label' => 'Kartu Keluarga atau fotokopinya', 'hint' => 'Untuk pendaftaran anak baru'],
        ]],
        ['key' => 'perlengkapan', 'title' => 'Perlengkapan anak', 'description' => 'Membantu proses penimbangan dan pengukuran.', 'items' => [
            ['key' => 'kain-gendong', 'label' => 'Kain gendong atau sarung', 'hint' => 'Dipakai saat ditimbang dengan dacin'],
            ['key' => 'popok', 'label' => 'Popok cadangan', 'hint' => null],
            ['key' => 'baju-ganti', 'label' => 'Baju ganti yang tipis', 'hint' => 'Anak ditimbang dengan pakaian seringan mungkin'],
        ]],
        ['key' => 'pribadi', 'title' => 'Kebutuhan pribadi anak', 'description' => 'Agar anak tetap nyaman selama menunggu giliran.', 'items' => [
            ['key' => 'minum', 'label' => 'Air minum atau botol susu', 'hint' => null],
            ['key' => 'camilan', 'label' => 'Camilan sehat', 'hint' => 'Buah potong, roti, atau biskuit bayi'],
            ['key' => 'mainan', 'label' => 'Mainan kecil atau buku cerita', 'hint' => null],
            ['key' => 'tisu', 'label' => 'Tisu basah dan tisu kering', 'hint' => null],
        ]],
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
