# Arsitektur Teknis — PosyanduCare

## 1. Gaya arsitektur

Monolit Laravel 13 (PHP 8.4) dengan Blade (server-side rendering), session auth, dan MySQL 8.4. Tidak ada REST API terpisah atau SPA. Seluruh otorisasi diterapkan di backend.

```
HTTP Request
  → Route (routes/web.php)
  → Middleware: web (session, CSRF) → auth → active → role:{admin|kader}
  → Controller (tipis)                 app/Http/Controllers/{Public,Auth,Account,Admin,Kader}
  → FormRequest (validasi + authorize) app/Http/Requests/{Auth,Account,Admin,Kader,Concerns}
  → Policy (otorisasi per model)       app/Policies
  → Service (business logic, transaksi, activity log)   app/Services
  → Repository (seluruh query Eloquent)                 app/Repositories
  → Model (Eloquent, casts, relasi, scope)              app/Models
  → MySQL (FK, UNIQUE, CHECK)
```

## 2. Lapisan dan tanggung jawab

| Lapisan | Isi | Aturan |
|---|---|---|
| Route | Grup `public.*`, `login/logout`, `account.*`, `admin.*`, `kader.*` | Kader tidak memiliki route `destroy` |
| Middleware | `EnsureUserIsActive` (`active`), `EnsureUserHasRole` (`role`) | Akun nonaktif/kader tanpa Posyandu dikeluarkan dari sesi |
| Controller | Ambil input, panggil service, kembalikan view/redirect | Tidak berisi query; filter query-string disaring `Controller::filters()` (skalar saja, maks 100 karakter) |
| FormRequest | Aturan validasi, pesan Bahasa Indonesia, `authorize()` via Policy | Kader tidak pernah mengirim `posyandu_id` yang dipakai |
| Policy | `PosyanduPolicy`, `UserPolicy`, `SchedulePolicy`, `ServicePolicy`, `ArticlePolicy` | Kader: hanya `posyandu_id` sendiri; `delete` jadwal/layanan hanya Admin |
| Service | `PosyanduService`, `KaderService`, `ScheduleService`, `ServiceManagementService`, `ArticleService`, `ProfileService`, `AuthService`, `DashboardService`, `PublicInformationService`, `ActivityLogService` | Transaksi DB, slug, upload, pencatatan aktivitas |
| Repository | `PosyanduRepository`, `UserRepository`, `ScheduleRepository`, `ServiceRepository`, `ArticleRepository`, `ActivityLogRepository` | Satu-satunya tempat query; LIKE di-escape; scope publik |
| Model | `User`, `Posyandu`, `Schedule`, `Service`, `Article`, `ActivityLog` | Kolom sensitif (`role`, `posyandu_id`, `author_id`, `created_by`, `slug`) tidak `$fillable` |
| Support | `RegionDirectory`, `ArticleContentSanitizer`, `ImageStorage`, `SlugGenerator` | Utilitas tanpa state |
| Enum | `UserRole`, `ScheduleStatus`, `PublicationStatus`, `ArticleStatus`, `ServiceCategory`, `ArticleCategory`, `ThumbnailPreset` | Nilai tetap + label Indonesia |

## 3. Konfigurasi

| File | Isi |
|---|---|
| `config/posyanducare.php` | Kontak, ukuran paginasi, batas unggahan, konten checklist, kredensial seeder (dari `.env`) |
| `config/regions.php` | Hierarki wilayah Jawa Timur → Kota Malang/Kota Batu → kecamatan → kelurahan |
| `.env` | DB (port 3307), `SEED_*` (password demo), `APP_TIMEZONE=Asia/Jakarta`, `APP_LOCALE=id` |

## 4. Penyimpanan file

Disk `public` (`storage/app/public`, ditautkan `public/storage` via `php artisan storage:link`):
`posyandu-photos/`, `article-thumbnails/`, `avatars/`. File lama dihapus saat diganti atau saat entitas dihapus.

## 5. Activity log

Setiap create/update/delete/status change dicatat `ActivityLogService::record()` dengan snapshot `actor_name`, `actor_role`, dan `posyandu_id` sehingga log tetap terbaca bila akun dihapus (`user_id` → NULL).
Dashboard Admin menampilkan 6 log terbaru global; dashboard Kader hanya log Posyandu-nya.

## 6. Pemetaan desain

Tampilan di `resources/views/backend-testing` **sementara** untuk uji route dan data. Integrasi desain Figma final dijelaskan di `docs/04-backend-documentation/frontend-integration-guide.md`.
