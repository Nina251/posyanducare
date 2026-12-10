# Scope and Limitations — PosyanduCare

## 1. Dalam cakupan (fase backend ini)

- System Analysis, Database Design, inisialisasi Laravel 13, implementasi database MySQL.
- Autentikasi session Admin/Kader, otorisasi berbasis peran & Posyandu.
- Backend modul: Posyandu, Kader, Jadwal, Layanan, Artikel, Profil, Dashboard, Data Publik, Log Aktivitas.
- Blade **sementara** (`resources/views/backend-testing`) yang sederhana untuk menguji route; bukan implementasi desain Figma.
- Feature & unit test.

## 2. Di luar cakupan

| Item | Alasan |
|---|---|
| Frontend high-fidelity sesuai Figma (Bootstrap 5, Chart.js) | Tahap berikutnya, setelah backend stabil |
| Rekam medis anak (berat, tinggi, imunisasi per anak) | Desain menegaskan "Informasi, bukan rekam medis" |
| Registrasi publik, lupa password via email | Tidak ada di brief/desain; Admin mengganti password Kader |
| Manajemen akun Admin lain / multi-level Admin | Tidak ada frame; Admin dibuat melalui seeder |
| REST API / aplikasi mobile terpisah | Brief: monolith Laravel |
| Notifikasi email/WhatsApp | Tidak ada di desain |
| Peta interaktif dengan geocoding nyata | Desain berlabel "Peta demonstrasi, posisi tidak akurat"; backend hanya menyediakan koordinat opsional |
| Data referensi wilayah seluruh Indonesia | Data referensi dibatasi pada Jawa Timur: Kota Malang & Kota Batu (sesuai data demonstrasi). Dapat diperluas di `config/regions.php` |

## 3. Batasan teknis lingkungan

| Batasan | Dampak | Penanganan |
|---|---|---|
| PHP di PATH adalah XAMPP 8.0.30, tidak memenuhi Laravel 13 | Perintah `php`/`composer` default tidak dapat dipakai | Memakai `C:\laragon\bin\php\php-8.4.12-nts-Win32-vs17-x64\php.exe` secara eksplisit |
| Ekstensi `zip`, `curl`, `pdo_sqlite`, `sqlite3`, `intl` tidak aktif di `php.ini` Laragon | Composer & test SQLite gagal tanpa ekstensi | Dimuat per perintah dengan `-d extension=...`. Rekomendasi: aktifkan lewat menu Laragon |
| Port 3306 dipakai service Windows **MySQL80** (berpassword, bukan Laragon) | MySQL Laragon tidak bisa berjalan di 3306 | MySQL Laragon 8.4 dijalankan di port **3307** (lihat `PROJECT_PROGRESS.md`) |
| Kuota Figma MCP (Starter plan) habis setelah 22 frame | Frame Beranda, Login, Hasil kosong, dan varian mobile belum diperiksa | Kebutuhan disusun dari pola layar lain (asumsi A-06, A-07) |

## 4. Asumsi

| ID | Asumsi | Dasar |
|---|---|---|
| A-01 | Bagian form "Tambah Posyandu" yang terpotong memuat **foto Posyandu** dan **status**; koordinat peta opsional | Detail Posyandu menampilkan foto & label AKTIF; tabel admin punya kolom Status; Cari Posyandu — Peta butuh posisi |
| A-02 | Bagian form "Tambah Jadwal" yang terpotong tidak memuat field lain selain status kegiatan & status publikasi | Kolom tabel jadwal: tanggal, kegiatan, jam, lokasi, status, publikasi |
| A-03 | Form layanan memuat: Posyandu (admin), nama, kategori, deskripsi, persiapan (opsional), status | Kolom tabel & kartu layanan publik |
| A-04 | Kategori layanan tetap: Penimbangan & Pengukuran, Imunisasi, Vitamin A, PMT, Penyuluhan & Kelas, Ibu Hamil | Chip filter halaman Layanan |
| A-05 | Kategori artikel tetap: KMS & Tumbuh Kembang, Gizi & Nutrisi, Perkembangan Balita, Kesehatan Anak | Chip filter halaman Edukasi |
| A-06 | Beranda menampilkan ringkasan dari data yang sama (jadwal mendatang, Posyandu, layanan, artikel terbaru) | Frame Beranda belum diperiksa |
| A-07 | Login memakai email + password | Form Tambah Kader: "Email — Dipakai untuk login" |
| A-08 | Status kegiatan jadwal diubah manual oleh pengelola (tidak otomatis berubah saat tanggal lewat) | Dashboard Admin: "menandai jadwal ... sebagai Selesai" |
| A-09 | Thumbnail artikel dapat berupa salah satu ilustrasi bawaan (Grafik KMS, Isi Piringku, MPASI, Balok mainan, Timbangan dacin, Termometer, Cuci tangan) atau gambar unggahan | Figma Tulis Artikel |
| A-10 | Relasi many-to-many jadwal ↔ layanan **tidak** dibutuhkan | Tidak ada field pemilihan layanan pada form/tabel jadwal yang diperiksa (lihat `02-database-design/entity-analysis.md`) |
