# Modul Backend — PosyanduCare

Status: seluruh modul selesai dan diuji (87 test lulus, lihat `testing-report.md`).

| Modul | Controller | FormRequest | Service | Repository | Policy |
|---|---|---|---|---|---|
| Autentikasi | Auth\LoginController | Auth\LoginRequest | AuthService | — | — |
| Akun sendiri | Account\ProfileController | Account\UpdateProfileRequest, UpdatePasswordRequest | ProfileService | — | — |
| Posyandu (Admin) | Admin\PosyanduController | Admin\PosyanduRequest | PosyanduService | PosyanduRepository | PosyanduPolicy |
| Kader (Admin) | Admin\KaderController | Admin\KaderRequest | KaderService | UserRepository | UserPolicy |
| Jadwal | Admin\ScheduleController, Kader\ScheduleController | Admin\ScheduleRequest, Kader\ScheduleRequest (trait ScheduleRules) | ScheduleService | ScheduleRepository | SchedulePolicy |
| Layanan | Admin\ServiceController, Kader\ServiceController | Admin\ServiceRequest, Kader\ServiceRequest (trait ServiceRules) | ServiceManagementService | ServiceRepository | ServicePolicy |
| Artikel (Admin) | Admin\ArticleController | Admin\ArticleRequest | ArticleService | ArticleRepository | ArticlePolicy |
| Dashboard | Admin\DashboardController, Kader\DashboardController | — | DashboardService | semua repository | middleware role |
| Informasi publik | Public\{Home,Posyandu,Schedule,Service,Article,Checklist}Controller | — | PublicInformationService | Posyandu/Schedule/Service/ArticleRepository | — (scope publik) |
| Log aktivitas | — | — | ActivityLogService | ActivityLogRepository | — |

## Posyandu
- CRUD, slug unik otomatis (berubah saat nama berubah), foto opsional (JPG/PNG ≤ 2 MB), koordinat opsional.
- Validasi wilayah bertingkat terhadap `config/regions.php` (BR-030), nama unik.
- Filter: pencarian nama, kota, status aktif/nonaktif; paginasi 8.
- Hapus hanya bila tanpa Kader/jadwal/layanan (`BusinessRuleException` → pesan error); selain itu nonaktifkan.
- Log: `created`, `updated`, `activated`, `deactivated`, `deleted`.

## Kader
- Admin membuat akun; peran selalu `kader` dari server; email dinormalisasi huruf kecil; password ≥ 8 huruf+angka (hash bcrypt).
- Ubah: nama, email, password opsional, penugasan Posyandu (reassign), status aktif.
- Filter: pencarian nama/email, Posyandu, status.
- Log: `created`, `updated`, `reassigned`, `activated`, `deactivated`, `deleted`.

## Jadwal
- Field: Posyandu (Admin saja), nama kegiatan, tanggal, jam mulai/selesai (`end_time > start_time`, juga CHECK MySQL), lokasi, deskripsi, status kegiatan (Akan Datang/Selesai/Dibatalkan), status publikasi (Draf/Terbit).
- Filter: pencarian (judul/nama Posyandu), Posyandu (Admin), bulan `YYYY-MM`, status, publikasi; paginasi Admin 8 / Kader 10.
- Kader: tambah/ubah untuk Posyandu sendiri; tidak bisa hapus; tidak bisa memindahkan jadwal.
- Log: `created`, `updated`, `status_changed`, `deleted`.

## Layanan
- Field: Posyandu (Admin), nama (unik per Posyandu), kategori (6 enum), deskripsi, persiapan, status aktif.
- Aturan Kader sama dengan jadwal.

## Artikel
- Admin saja. Field: judul, ringkasan ≤ 220, konten HTML terbatas (disanitasi), sumber (satu per baris), kategori (4 enum), ilustrasi preset atau unggahan thumbnail, status Draf/Terbit, tanggal publikasi.
- Aksi `terbitkan` (tanggal default hari ini bila kosong) dan `draf`.
- Filter: pencarian judul/ringkasan, kategori, status.
- Publik hanya `published` dengan `published_at <= hari ini`.

## Dashboard
- **Admin**: Posyandu (total/aktif/nonaktif), Kader (total/aktif), jadwal (total, akan datang, draf akan datang, 7 hari ke depan), artikel (total/terbit/draf), sebaran Posyandu aktif per kota-kecamatan, 5 jadwal terdekat, 6 aktivitas terbaru.
- **Kader**: identitas Posyandu, kegiatan berikutnya, statistik jadwal & layanan Posyandu sendiri, 5 jadwal mendatang, 5 aktivitas Posyandu.
- Semua angka dihitung dari database; tidak ada nilai hardcoded (diuji dengan database kosong → 0).

## Informasi publik
- Beranda, Cari Posyandu (pencarian + filter kota/kecamatan/kelurahan + titik peta), detail Posyandu (jadwal mendatang, riwayat 5 terakhir, layanan aktif), jadwal per bulan + kalender Senin–Minggu dengan jumlah kegiatan per hari, layanan dikelompokkan per (kategori, nama) beserta daftar Posyandu, edukasi (unggulan + daftar + detail + artikel terkait satu kategori), checklist 11 item (localStorage).
- Scope: Posyandu aktif, jadwal `published` milik Posyandu aktif, layanan aktif milik Posyandu aktif, artikel published.
