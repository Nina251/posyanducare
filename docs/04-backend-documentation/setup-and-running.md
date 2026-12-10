# Setup & Menjalankan — PosyanduCare (Windows + Laragon)

## Prasyarat yang sudah diperiksa
- PHP 8.4.12 Laragon: `C:\laragon\bin\php\php-8.4.12-nts-Win32-vs17-x64\php.exe` (PHP 8.0 XAMPP di PATH **tidak** dipakai).
- MySQL 8.4.3 Laragon pada **port 3307** (port 3306 dipakai service Windows `MySQL80` yang bukan milik proyek).
- Composer: `C:\composer\composer.phar`.

```powershell
$php = "C:\laragon\bin\php\php-8.4.12-nts-Win32-vs17-x64\php.exe"
```

## 1. Menyalakan MySQL (bila belum)
```powershell
& "C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysqld.exe" --defaults-file="C:\laragon\bin\mysql\mysql-8.4.3-winx64\my.ini" --port=3307 --mysqlx=OFF --console
```
Catatan: tombol "Start All" Laragon akan mencoba port 3306 dan bentrok dengan `MySQL80`. Ubah port MySQL Laragon ke 3307 lewat menu Laragon bila ingin memakai tombol tersebut.

## 2. Instalasi (sekali)
```powershell
& $php -d extension=zip -d extension=curl C:\composer\composer.phar install
Copy-Item .env.example .env        # lalu isi SEED_ADMIN_PASSWORD dan SEED_KADER_PASSWORD
& $php artisan key:generate
& $php artisan migrate             # database posyandu_care harus sudah dibuat
& $php artisan db:seed             # idempoten, aman dijalankan ulang
& $php artisan storage:link
```

## 3. Menjalankan aplikasi
```powershell
& $php artisan serve --port=8000
```
Buka http://127.0.0.1:8000. Panel pengelola: `/login`.

## 4. Akun demo
| Peran | Email | Password |
|---|---|---|
| Admin | `admin@posyanducare.example` | nilai `SEED_ADMIN_PASSWORD` di `.env` |
| Kader (Posyandu Melati 05) | `kader@posyanducare.example` | nilai `SEED_KADER_PASSWORD` di `.env` |
| Kader lain | lihat `database/seeders/KaderSeeder.php` | `SEED_KADER_PASSWORD` |

Bila `SEED_*` kosong, seeder membuat password acak dan mencetaknya di konsol. Jangan menaruh password produksi di repository.

## 5. Menjalankan test
```powershell
& $php -d extension=pdo_sqlite -d extension=sqlite3 -d extension=gd vendor\bin\phpunit
```
Test memakai SQLite in-memory (`phpunit.xml`), tidak menyentuh database dev. `php artisan test` tidak dipakai karena memulai proses PHP baru tanpa flag `-d`.

## 6. Rekomendasi (opsional, butuh persetujuan karena mengubah konfigurasi global)
Aktifkan ekstensi `zip`, `curl`, `pdo_sqlite`, `sqlite3`, `gd`, `intl` lewat menu Laragon → PHP → Extensions agar flag `-d` tidak diperlukan.
