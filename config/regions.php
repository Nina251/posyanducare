<?php

/*
|--------------------------------------------------------------------------
| Data referensi wilayah
|--------------------------------------------------------------------------
|
| Hierarki provinsi → kota/kabupaten → kecamatan → [kelurahan/desa].
| Dipakai untuk dropdown bertingkat dan validasi (BR-030). Cakupan awal
| mengikuti data demonstrasi (Kota Malang & Kota Batu, Jawa Timur) dan dapat
| diperluas tanpa perubahan skema database.
|
*/

return [
    'Jawa Timur' => [
        'Kota Malang' => [
            'Blimbing' => [
                'Arjosari', 'Balearjosari', 'Blimbing', 'Bunulrejo', 'Jodipan', 'Kesatrian',
                'Pandanwangi', 'Polehan', 'Polowijen', 'Purwantoro', 'Purwodadi',
            ],
            'Kedungkandang' => [
                'Arjowinangun', 'Bumiayu', 'Buring', 'Cemorokandang', 'Kedungkandang', 'Kotalama',
                'Lesanpuro', 'Madyopuro', 'Mergosono', 'Sawojajar', 'Tlogowaru', 'Wonokoyo',
            ],
            'Klojen' => [
                'Bareng', 'Gadingkasri', 'Kasin', 'Kauman', 'Kidul Dalem', 'Klojen',
                'Oro-oro Dowo', 'Penanggungan', 'Rampal Celaket', 'Samaan', 'Sukoharjo',
            ],
            'Lowokwaru' => [
                'Dinoyo', 'Jatimulyo', 'Ketawanggede', 'Lowokwaru', 'Merjosari', 'Mojolangu',
                'Sumbersari', 'Tasikmadu', 'Tlogomas', 'Tulusrejo', 'Tunggulwulung', 'Tunjungsekar',
            ],
            'Sukun' => [
                'Bakalan Krajan', 'Bandulan', 'Bandungrejosari', 'Ciptomulyo', 'Gadang', 'Karangbesuki',
                'Kebonsari', 'Mulyorejo', 'Pisang Candi', 'Sukun', 'Tanjungrejo',
            ],
        ],
        'Kota Batu' => [
            'Batu' => [
                'Ngaglik', 'Oro-oro Ombo', 'Pesanggrahan', 'Sidomulyo', 'Sisir', 'Songgokerto',
                'Sumberejo', 'Temas',
            ],
            'Bumiaji' => [
                'Bulukerto', 'Bumiaji', 'Giripurno', 'Gunungsari', 'Pandanrejo', 'Punten',
                'Sumberbrantas', 'Sumbergondo', 'Tulungrejo',
            ],
            'Junrejo' => [
                'Beji', 'Dadaprejo', 'Junrejo', 'Mojorejo', 'Pendem', 'Tlekung', 'Torongrejo',
            ],
        ],
    ],
];
