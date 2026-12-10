# Database Implementation Plan — PosyanduCare

## 1. Lingkungan

| Item | Nilai |
|---|---|
| Server | MySQL 8.4.3 milik Laragon (`C:\laragon\bin\mysql\mysql-8.4.3-winx64`) |
| Port | **3307** (3306 dipakai service Windows MySQL80) |
| Database pengembangan | `posyandu_care` (utf8mb4_unicode_ci) |
| Database pengujian | SQLite in-memory (`phpunit.xml`) |

## 2. Urutan migration

| # | File | Isi |
|---|---|---|
| 1 | `0000_12_31_000000_create_posyandus_table` | posyandus + index (prefix lebih awal agar dieksekusi sebelum users) |
| 2 | `0001_01_01_000000_create_users_table` | users (FK posyandu, ON UPDATE RESTRICT) + sessions; CHECK role/posyandu (MySQL) |
| 3 | `0001_01_01_000002_create_cache_table` | cache, cache_locks (bawaan Laravel) |
| 4 | `2026_12_10_000001_create_schedules_table` | schedules + CHECK waktu (MySQL) |
| 5 | `2026_12_10_000002_create_services_table` | services + UNIQUE komposit |
| 6 | `2026_12_10_000003_create_articles_table` | articles |
| 7 | `2026_12_10_000004_create_activity_logs_table` | activity_logs |

Migration bawaan `jobs` dan `password_reset_tokens` tidak dipakai (queue `sync`, tanpa reset password).

## 3. Model & relasi

| Model | Relasi |
|---|---|
| Posyandu | hasMany users (`kaders`), hasMany schedules, hasMany services, hasMany activityLogs |
| User | belongsTo posyandu, hasMany articles (author) |
| Schedule | belongsTo posyandu, belongsTo creator/editor (User) |
| Service | belongsTo posyandu, belongsTo creator/editor |
| Article | belongsTo author (User) |
| ActivityLog | belongsTo user, belongsTo posyandu |

Enum PHP: `UserRole`, `ScheduleStatus`, `PublicationStatus`, `ServiceCategory`, `ArticleCategory`, `ArticleStatus`.

## 4. Seeder

| Seeder | Isi |
|---|---|
| `AdminSeeder` | 1 Admin, email & password dari `.env` (`SEED_ADMIN_EMAIL`, `SEED_ADMIN_PASSWORD`). Bila password kosong, dibuat acak dan dicetak di konsol |
| `PosyanduSeeder` | 8 Posyandu: Melati 05, Mawar Dinoyo, Anggrek Kauman, Kenanga 12, Dahlia 03, Seruni Samaan (nonaktif), Kemuning Beji, Lavender Punten |
| `KaderSeeder` | Kader demo; password dari `SEED_KADER_PASSWORD` |
| `ServiceSeeder` | Layanan per Posyandu sesuai desain |
| `ScheduleSeeder` | Jadwal relatif terhadap tanggal seeding (lampau, akan datang, draf, dibatalkan) |
| `ArticleSeeder` | 8 artikel (7 published, 1 draft) |
| `ActivityLogSeeder` | Tidak ada; log terbentuk dari aksi nyata |

Seeder idempoten (`updateOrCreate` berdasarkan kunci unik) agar `db:seed` dapat dijalankan ulang tanpa duplikasi.

## 5. Verifikasi setelah migrasi

1. `php artisan migrate --pretend` ditinjau sebelum eksekusi.
2. `php artisan migrate` pada `posyandu_care` (database baru, kosong — non-destruktif).
3. `SHOW CREATE TABLE` untuk memastikan FK, UNIQUE, CHECK.
4. `php artisan db:seed`.
5. Query orphan: jadwal/layanan tanpa Posyandu, Kader tanpa Posyandu, Admin dengan Posyandu → harus 0.
6. Uji FK: insert `posyandu_id` fiktif harus gagal; delete Posyandu yang punya jadwal harus gagal.
