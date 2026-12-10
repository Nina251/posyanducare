# PosyanduCare

Sistem informasi multi-Posyandu berbasis Laravel 13 (monolit Blade + MySQL). Pengunjung dapat mencari Posyandu, melihat jadwal, layanan, artikel edukasi, dan checklist kunjungan tanpa login. Admin mengelola seluruh data; Kader mengelola jadwal dan layanan Posyandu-nya sendiri.

## Stack
Laravel 13 · PHP 8.4 · MySQL 8.4 (Laragon) · Blade · Bootstrap 5 · PHPUnit 12 · Symfony HtmlSanitizer

## Mulai cepat (Windows + Laragon)
```powershell
$php = "C:\laragon\bin\php\php-8.4.12-nts-Win32-vs17-x64\php.exe"
& $php -d extension=zip -d extension=curl C:\composer\composer.phar install
Copy-Item .env.example .env   # isi DB (port 3307) dan SEED_ADMIN_PASSWORD / SEED_KADER_PASSWORD
& $php artisan key:generate
& $php artisan migrate --seed
& $php artisan storage:link
& $php artisan serve --port=8000
```
Detail lengkap: [docs/04-backend-documentation/setup-and-running.md](docs/04-backend-documentation/setup-and-running.md).

## Akun demo
- Admin: `admin@posyanducare.example`
- Kader: `kader@posyanducare.example` (Posyandu Melati 05)

Password diambil dari `.env` (`SEED_ADMIN_PASSWORD`, `SEED_KADER_PASSWORD`).

## Test
```powershell
& $php -d extension=pdo_sqlite -d extension=sqlite3 -d extension=gd vendor\bin\phpunit
```

## Dokumentasi
| Folder | Isi |
|---|---|
| `docs/01-system-analysis` | Kebutuhan, business rules, use case, hak akses, acceptance criteria |
| `docs/02-database-design` | ERD, kamus data, normalisasi, constraint, pemetaan UI–DB |
| `docs/03-technical-design` | Arsitektur, peta route, desain keamanan |
| `docs/04-backend-documentation` | Modul backend, setup, laporan test, panduan integrasi Figma |
| `docs/05-frontend-design` | Analisis desain Figma: token, komponen, spesifikasi halaman, aturan frontend |
| `PROJECT_PROGRESS.md` | Status per phase |

Tampilan di `resources/views/backend-testing` bersifat sementara untuk uji backend, bukan desain final.
