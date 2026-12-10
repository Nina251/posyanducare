# Panduan Integrasi Frontend Figma — PosyanduCare

Backend sudah menyediakan data lengkap ke view. Integrasi desain final cukup mengganti view `backend-testing` dengan view baru tanpa mengubah controller/service.

## Langkah
1. Periksa frame Figma yang **belum** dicek karena kuota MCP habis: **Beranda (1:41)**, **Login (1:57)**, **Cari Posyandu — Hasil kosong (7:7)**, serta seluruh varian mobile. Jangan menambah field database sebelum frame ini diperiksa.
2. Buat layout `resources/views/layouts/{public,panel}.blade.php` (Bootstrap 5 + aset lokal via Vite; ganti CDN).
3. Buat view final per halaman (mis. `resources/views/public/home.blade.php`) lalu ubah nama view di controller terkait. Variabel view tetap sama (tabel di bawah).
4. Chart.js untuk sebaran Posyandu per kecamatan di dashboard Admin (`$per_district`).
5. Peta: `mapPoints` (Posyandu aktif ber-koordinat + `nextPublicSchedule`) siap dipakai Leaflet/Google Maps.
6. Dropdown wilayah bertingkat: `RegionDirectory::tree()` (Admin) dan `regions` (publik: hanya wilayah yang memiliki Posyandu aktif).
7. Setelah mengganti view, jalankan seluruh test; test yang memeriksa teks tertentu (`assertSee`) mungkin perlu disesuaikan.

## Kontrak data view

| View sementara | Controller | Variabel |
|---|---|---|
| public/home | Public\HomeController | `active_posyandu_count`, `upcoming_schedules`, `latest_articles`, `service_groups`, `regions` |
| public/posyandu-index | Public\PosyanduController@index | `posyandus` (paginator, relasi `nextPublicSchedule`), `mapPoints`, `regions{cities,districts,villages}`, `filters` |
| public/posyandu-show | @show | `posyandu`, `upcoming`, `past`, `services` |
| public/schedules | Public\ScheduleController | `month` (CarbonImmutable), `schedules`, `calendar` (minggu × 7 hari: `date,in_month,is_today,count`), `posyanduOptions`, `regions`, `filters` |
| public/services | Public\ServiceController | `groups` (`name,category,description,preparation,posyandus`), `posyanduOptions`, `filters` |
| public/articles | Public\ArticleController@index | `featured`, `articles`, `filters` |
| public/article-show | @show | `article`, `related` |
| public/checklist | Public\ChecklistController | `groups` (dari `config/posyanducare.php`) |
| auth/login | Auth\LoginController | — (error di `$errors`, status di `session('status')`) |
| account/profile | Account\ProfileController | `user` (+`posyandu`) |
| admin/dashboard | Admin\DashboardController | `posyandu`, `kader`, `schedule`, `article`, `per_district`, `upcoming`, `activities` |
| kader/dashboard | Kader\DashboardController | `posyandu`, `next_schedule`, `schedule`, `service`, `upcoming`, `activities` |
| admin/posyandu/* | Admin\PosyanduController | `posyandus`, `filters`, `cities` / `posyandu`, `regions` |
| admin/kader/* | Admin\KaderController | `kaders`, `filters`, `posyanduOptions` / `kader` |
| schedules/* | Admin/Kader ScheduleController | `schedules`, `filters`, `posyanduOptions`, `routePrefix` / `schedule` |
| services/* | Admin/Kader ServiceController | `services`, `filters`, `posyanduOptions`, `routePrefix` / `service` |
| admin/article/* | Admin\ArticleController | `articles`, `filters` / `article` |

Helper tampilan: `ImageStorage::url($path)`, `ActivityLogService::sentence($log)`, `$posyandu->regionLabel()`, `$schedule->timeRange()`, `$article->readingMinutes()`, `$article->sourceList()`, label enum `->label()`, ikon kategori layanan `ServiceCategory::icon()`.

## Konflik desain yang sudah diputuskan
- CF-01: Figma menampilkan kartu Posyandu nonaktif di publik → mengikuti business rule (disembunyikan, detail 404).
- Lihat `docs/01-system-analysis/system-overview.md` untuk CF-02 dan CF-03.
