# Normalization — PosyanduCare

## 1. Bentuk tidak normal (UNF)

Data mentah dari layar "Data Posyandu" dan "Jadwal" bila disatukan dalam satu lembar:

| posyandu | wilayah | kader (berulang) | jadwal (berulang) | layanan (berulang) |
|---|---|---|---|---|
| Posyandu Melati 05 | Merjosari, Lowokwaru, Kota Malang | Sri Wahyuni; Endang Lestari | 14 Des 08:00–11:00 Balita Desember; 11 Jan … | Penimbangan Balita; Imunisasi … |

Terdapat grup berulang (kader, jadwal, layanan) dalam satu baris.

## 2. 1NF

Grup berulang dipisah menjadi baris/tabel sendiri dan setiap sel atomik:
- Rentang jam "08:00–11:00 WIB" dipecah menjadi `start_time`, `end_time`.
- Wilayah "Kec. Lowokwaru, Kota Malang" dipecah menjadi `province`, `city`, `district`, `village`.
- Sumber rujukan artikel disimpan sebagai teks multi-baris dalam satu atribut `sources`. Atribut ini tidak dipecah karena selalu dibaca/ditulis utuh, tidak pernah dicari per butir, dan tidak dirujuk entitas lain. Ini keputusan sadar; bila kelak sumber perlu dikelola terpisah, buat tabel `article_sources`.

## 3. 2NF

Semua tabel memakai PK tunggal surrogate (`id`), sehingga tidak ada ketergantungan parsial. Kunci kandidat komposit `services (posyandu_id, name)`: atribut non-kunci (category, description, …) bergantung pada keseluruhan pasangan, bukan hanya `posyandu_id` → memenuhi 2NF.

## 4. 3NF

Pemeriksaan ketergantungan transitif:

| Tabel | Potensi transitif | Analisis | Keputusan |
|---|---|---|---|
| users | `posyandu_id → nama posyandu` | Nama Posyandu tidak disimpan di `users`; diambil lewat relasi | ✅ 3NF |
| schedules | `posyandu_id → location`? | `location` adalah lokasi **kegiatan tertentu** (dapat dipindah), hanya diisi default dari Posyandu. Bukan turunan | ✅ 3NF |
| services | `category → ikon` | Ikon tidak disimpan; dihitung dari enum | ✅ 3NF |
| articles | `author_id → nama penulis` | Tidak disimpan | ✅ 3NF |
| activity_logs | `user_id → actor_name, actor_role` | Disengaja sebagai **snapshot historis**: nilai mencerminkan keadaan saat kejadian dan harus tetap ada walau user dihapus/diubah. Bukan redundansi yang berisiko anomali update karena log tidak pernah diubah | Denormalisasi terkontrol |
| posyandus | `village → district → city → province` | Secara umum nama kelurahan **tidak unik** di Indonesia (ada banyak kelurahan bernama sama di kecamatan berbeda), sehingga `village` sendiri tidak menentukan `district`. Hierarki referensi disimpan di `config/regions.php` dan divalidasi (BR-030). Kolom wilayah adalah bagian dari **alamat** Posyandu | Diterima; lihat catatan |

**Catatan wilayah.** Normalisasi penuh akan memerlukan tabel `provinces`, `regencies`, `districts`, `villages` (±83.000 baris kelurahan nasional). Untuk cakupan proyek (2 kota, ±60 kelurahan, tanpa UI pengelolaan wilayah), tabel referensi itu menambah kompleksitas tanpa manfaat sebanding. Risiko anomali (salah eja/kombinasi tidak valid) dikendalikan oleh validasi `ValidRegion` terhadap konfigurasi. Jika cakupan meluas ke data wilayah nasional, migrasi ke tabel `regions` dengan `posyandus.village_id` dapat dilakukan tanpa mengubah tabel lain.

## 5. Kesimpulan

Seluruh tabel bisnis memenuhi **3NF**, dengan satu denormalisasi terkontrol (`activity_logs.actor_name/actor_role`) untuk kebutuhan audit historis, dan satu keputusan desain terdokumentasi (wilayah sebagai atribut alamat yang divalidasi terhadap data referensi).
