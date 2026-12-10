# PosyanduCare — Project Instructions

Sistem informasi multi-Posyandu (Laravel 13 monolith, Blade, MySQL). Pengunjung tanpa login; Admin (global) dan Kader (satu Posyandu) mengelola data.

## Environment (Windows + Laragon) — WAJIB dibaca

- `php` di PATH adalah XAMPP 8.0 → **jangan dipakai**. Gunakan:
  `C:\laragon\bin\php\php-8.4.12-nts-Win32-vs17-x64\php.exe`
- Ekstensi `zip`, `curl`, `pdo_sqlite`, `sqlite3` tidak aktif di php.ini Laragon. Muat per perintah:
  `-d extension=pdo_sqlite -d extension=sqlite3 -d extension=gd` (test; gd untuk gambar palsu di test upload) dan `-d extension=zip -d extension=curl` (composer).
- Composer: `& $php -d extension=zip -d extension=curl C:\composer\composer.phar <cmd>`
- MySQL: Laragon MySQL 8.4 di **port 3307** (3306 dipakai service Windows MySQL80 yang bukan milik proyek). Jalankan bila belum hidup:
  `& "C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysqld.exe" --defaults-file="C:\laragon\bin\mysql\mysql-8.4.3-winx64\my.ini" --port=3307 --mysqlx=OFF --console`
- Database: `posyandu_care` (dev). Test memakai SQLite in-memory (`phpunit.xml`).
- Jalankan test: `& $php -d extension=pdo_sqlite -d extension=sqlite3 -d extension=gd vendor\bin\phpunit`
  (`php artisan test` meluncurkan proses PHP baru tanpa flag `-d`, jadi panggil phpunit langsung.)
- PowerShell 5.1: `Set-Content -Encoding utf8` menulis BOM → merusak file PHP. Gunakan tool Write/Edit.

## Larangan

- Jangan `migrate:fresh`, `db:wipe`, `migrate:reset`, drop database, atau force push tanpa persetujuan eksplisit pengguna.
- Jangan push ke GitHub tanpa persetujuan. Commit hanya pada checkpoint yang sudah diuji.
- Jangan mengubah konfigurasi global (PATH, php.ini Laragon, service Windows) tanpa persetujuan.
- Jangan menulis password produksi ke repository; kredensial demo hanya di `.env` (`SEED_*`).

## Arsitektur

`Route → Middleware (auth, active, role) → Controller → FormRequest → Policy → Service → Repository → Model`

- `app/Http/Controllers/{Admin,Kader,Public,Auth,Account}` — controller tipis.
- `app/Services` — business logic + pencatatan `activity_logs`.
- `app/Repositories` — seluruh query Eloquent (filter, scope publik, statistik).
- `app/Policies` — otorisasi per model; `app/Http/Middleware/EnsureUserHasRole|EnsureUserIsActive`.
- `app/Enums` — nilai tetap (peran, status, kategori). `config/regions.php` — data referensi wilayah.
- `resources/views/backend-testing` — Blade sementara untuk uji route, **bukan** desain final Figma.

## Business rules kunci (lihat docs/01-system-analysis/business-rules.md)

- Kader tepat satu Posyandu (`users.posyandu_id`, CHECK constraint); Admin `posyandu_id` NULL.
- Kader: lihat/tambah/ubah jadwal & layanan Posyandu sendiri, **tidak boleh hapus**; tidak boleh akses Posyandu lain, akun Kader, artikel.
- `posyandu_id` Kader selalu diambil dari akun login, tidak pernah dari request. Kolom sensitif tidak `$fillable`.
- Publik hanya: Posyandu aktif, jadwal `published` milik Posyandu aktif, layanan aktif, artikel `published` dengan `published_at <= today`.
- Hapus Posyandu hanya bila tanpa Kader/jadwal/layanan (FK RESTRICT); selain itu nonaktifkan.

## Dokumentasi

`docs/01-system-analysis`, `docs/02-database-design`, `docs/03-technical-design`, `docs/04-backend-documentation`, `PROJECT_PROGRESS.md`.
Desain Figma: file `UaOw9kUn0OVzGD4MSBNot6`, semua frame sudah dianalisis di `docs/05-frontend-design/figma-design-reference.md`.

## Frontend (acuan Figma)

- Figma adalah acuan visual; **jangan mengubah file Figma**. Frame halaman berupa bitmap datar, jadi pakai token frame Fondasi (`1:88`) dan screenshot `docs/05-frontend-design/screens/` (lokal, tidak di-commit).
- Stack: Blade + Bootstrap 5 + CSS token `--pc-*`, dibundel Vite (npm lokal proyek). Jangan Tailwind, React/Vue, atau CDN runtime.
- Font Archivo / Archivo Narrow; ikon Lucide SVG lokal; ilustrasi thumbnail SVG per `ThumbnailPreset`.
- Output selalu `{{ }}`; `{!! !!}` hanya untuk konten artikel yang sudah disanitasi.
- UI Kader tidak pernah menampilkan aksi hapus; Posyandu nonaktif tidak tampil di publik meski ada di desain.
- Angka di desain adalah contoh; tampilkan data dari database. Jangan tampilkan password demo di UI.

## Graphify

Knowledge graph di `graphify-out/` (tidak di-commit). Untuk pertanyaan struktur kode gunakan `graphify query`, `graphify callers`, `graphify path`. Setelah mengubah kode: `/graphify . --update`.
