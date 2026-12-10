# System Overview — PosyanduCare

| Atribut | Nilai |
|---|---|
| Dokumen | 01-system-analysis/system-overview.md |
| Versi | 1.0 |
| Tanggal | 10 Desember 2026 |
| Sumber kebutuhan | Brief proyek + desain Figma `UaOw9kUn0OVzGD4MSBNot6` (3 halaman, 29 frame) |

## 1. Latar belakang

Informasi jadwal, lokasi, dan layanan Posyandu biasanya tersebar di grup percakapan dan papan pengumuman RW. PosyanduCare menyatukan informasi itu dalam satu situs untuk banyak Posyandu sekaligus (Kota Malang dan Kota Batu pada data demonstrasi). Warga dapat menemukan Posyandu terdekat, melihat jadwal, dan membaca edukasi kesehatan balita tanpa login. Pengelolaan data dilakukan oleh Admin (akses global) dan Kader (akses terbatas pada satu Posyandu).

PosyanduCare **bukan rekam medis**. Sistem tidak menyimpan data anak, hasil penimbangan, atau imunisasi (lihat footer desain: "Informasi, bukan rekam medis").

## 2. Tujuan sistem

1. Menyediakan direktori Posyandu aktif yang dapat dicari dan difilter berdasarkan wilayah.
2. Menampilkan jadwal kegiatan seluruh Posyandu dalam bentuk daftar dan kalender.
3. Menampilkan informasi layanan per Posyandu beserta persiapannya.
4. Menerbitkan artikel edukasi kesehatan balita yang bersumber jelas.
5. Memberi Admin alat pengelolaan global dan memberi Kader alat pengelolaan Posyandu tempatnya bertugas.
6. Menjamin isolasi data antar-Posyandu bagi Kader di sisi backend.

## 3. Aktor

| Kode | Aktor | Autentikasi | Cakupan data |
|---|---|---|---|
| ACT-01 | Pengunjung (warga/orang tua) | Tidak perlu login | Data publik: Posyandu aktif, jadwal terbit, layanan aktif, artikel published |
| ACT-02 | Admin (mis. Admin Dinkes) | Wajib login | Global: seluruh Posyandu, akun Kader, jadwal, layanan, artikel |
| ACT-03 | Kader | Wajib login | Hanya Posyandu penugasannya (`users.posyandu_id`) |
| ACT-04 | Sistem (aktor sekunder) | — | Mencatat log aktivitas, menghitung ringkasan dashboard |

## 4. Konteks sistem

```mermaid
flowchart LR
    P([Pengunjung]) -- "cari Posyandu, lihat jadwal/layanan,\nbaca artikel, checklist" --> S[[PosyanduCare\nLaravel monolith]]
    A([Admin]) -- "kelola Posyandu, Kader, jadwal,\nlayanan, artikel, profil" --> S
    K([Kader]) -- "kelola jadwal & layanan\nPosyandu sendiri, profil" --> S
    S <--> DB[(MySQL\nposyandu_care)]
    S --> FS[(Storage publik\nfoto & thumbnail)]
    P -. "checklist tersimpan di\nlocalStorage peramban" .-> LS[(Browser)]
```

## 5. Modul sistem

| Kode | Modul | Aktor utama | Ringkasan |
|---|---|---|---|
| M-01 | Autentikasi | Admin, Kader | Login email/password berbasis session, logout, pembatasan akun nonaktif |
| M-02 | Informasi publik | Pengunjung | Beranda, cari Posyandu (daftar & peta), detail, jadwal (daftar & kalender), layanan, edukasi, checklist |
| M-03 | Manajemen Posyandu | Admin | CRUD, pencarian, filter wilayah/status, nonaktifkan |
| M-04 | Manajemen Kader | Admin | CRUD akun, penugasan satu Posyandu, status akun |
| M-05 | Manajemen Jadwal | Admin (semua), Kader (sendiri, tanpa hapus) | CRUD jadwal, status kegiatan, status publikasi |
| M-06 | Manajemen Layanan | Admin (semua), Kader (sendiri, tanpa hapus) | CRUD layanan, kategori, status aktif |
| M-07 | Manajemen Artikel | Admin | Draft, publish, unpublish, kategori, thumbnail, sumber |
| M-08 | Dashboard | Admin, Kader | Ringkasan dari database, jadwal mendatang, aktivitas terbaru |
| M-09 | Profil & Akun | Admin, Kader | Ubah nama/foto, email (Admin saja), ubah password |
| M-10 | Log Aktivitas | Sistem | Mencatat aksi pengelolaan untuk dashboard |

## 6. System flow tingkat tinggi

```mermaid
flowchart TD
    Start([Pengguna membuka situs]) --> Pub[Halaman publik]
    Pub -->|Klik Masuk Pengelola| Login[Form login]
    Login --> V{Kredensial valid\n& akun aktif?}
    V -- Tidak --> Err[Pesan galat, tetap di login] --> Login
    V -- Ya --> R{Peran?}
    R -- Admin --> AD[Dashboard Admin\nakses global]
    R -- Kader --> KD[Dashboard Kader\nscope posyandu_id]
    AD --> AM[Kelola Posyandu / Kader / Jadwal /\nLayanan / Artikel / Akun]
    KD --> KM[Kelola Jadwal & Layanan sendiri / Profil]
    AM --> Log[(Catat activity_logs)]
    KM --> Log
    AM & KM --> Out[Logout: invalidate session\n+ regenerate CSRF token]
    Out --> Pub
```

## 7. Arsitektur yang dipilih

- **Laravel 13 monolith** dengan Blade (frontend final dibangun pada tahap berikutnya dari Figma).
- Lapisan: **Route → Middleware → Controller → Form Request (validasi) → Policy (otorisasi) → Service (business logic) → Repository (query) → Eloquent Model → MySQL**.
- Tidak ada REST API terpisah dan tidak ada SPA, sesuai brief.

## 8. Inventaris desain Figma yang diperiksa

| Halaman Figma | Frame | Status pemeriksaan |
|---|---|---|
| 01 Situs publik | Cari Posyandu, Cari Posyandu — Peta, Detail Posyandu, Jadwal, Jadwal — Kalender, Layanan, Edukasi, Artikel, Checklist, Fondasi | Diperiksa (screenshot) |
| 01 Situs publik | Beranda — Desktop, Beranda — Mobile, Login, Cari Posyandu — Hasil kosong | **Belum diperiksa**: batas panggilan Figma MCP (Starter plan) tercapai. Kebutuhan disusun dari pola layar lain dan perlu dikonfirmasi |
| 02 Dashboard Admin | Dashboard, Data Posyandu, Form Tambah Posyandu, Data Kader, Form Tambah Kader, Jadwal Posyandu, Informasi Layanan, Artikel Edukasi, Tulis Artikel, Pengaturan Akun | Diperiksa |
| 02 Dashboard Admin | Data Posyandu Mobile | Tidak diperiksa (varian responsif, tidak menambah field) |
| 03 Dashboard Kader | Dashboard, Jadwal Posyandu, Form Tambah Jadwal, Informasi Layanan, Profil | Diperiksa |
| 03 Dashboard Kader | Dashboard Mobile | Tidak diperiksa (varian responsif) |

Catatan:
- Panel form "Tambah Posyandu" dan "Tambah Jadwal" terpotong oleh tinggi frame (konten drawer dapat di-scroll). Field yang tidak terlihat dicatat sebagai **asumsi** pada `scope-and-limitations.md` §4.
- Tidak ada frame form layanan. Field layanan diturunkan dari tabel admin/kader dan kartu layanan publik (nama, kategori, deskripsi, persiapan, status, Posyandu).

## 9. Temuan konflik desain vs business rule

| ID | Temuan | Keputusan |
|---|---|---|
| CF-01 | Frame "Cari Posyandu" menampilkan kartu "Posyandu Seruni Samaan" berlabel NONAKTIF di situs publik | Business rule menang: Posyandu nonaktif **tidak** ditampilkan publik (BR-002). Desain kartu nonaktif tidak diimplementasikan |
| CF-02 | Tabel "Data Kader" Admin memiliki ikon hapus, sementara brief menyebut "nonaktifkan akun Kader" | Keduanya disediakan: nonaktifkan (utama) dan hapus permanen dengan menjaga integritas relasi (BR-021) |
| CF-03 | Dashboard Admin memiliki aktivitas "menghapus layanan duplikat" | Ditangani dengan constraint UNIQUE (posyandu_id, name) agar duplikat tidak terjadi |
