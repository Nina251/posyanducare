# Data Dictionary — PosyanduCare

Database: `posyandu_care` · Engine InnoDB · Charset `utf8mb4` · Collation `utf8mb4_unicode_ci`.
Singkatan: **PK** primary key, **FK** foreign key, **UQ** unique, **IX** index, **N** nullable.

## 1. `posyandus`

| Kolom | Tipe MySQL | PK/FK | N | UQ | Default | IX | Deskripsi |
|---|---|---|---|---|---|---|---|
| id | BIGINT UNSIGNED AUTO_INCREMENT | PK | – | ✔ | – | ✔ | ID Posyandu |
| name | VARCHAR(150) | | – | ✔ | – | ✔ | Nama, mis. "Posyandu Melati 05" |
| slug | VARCHAR(170) | | – | ✔ | – | ✔ | Slug URL publik |
| description | TEXT | | – | | – | | Siapa yang dilayani & kapan kegiatan berlangsung |
| province | VARCHAR(100) | | – | | – | | Provinsi (validasi `config/regions.php`) |
| city | VARCHAR(100) | | – | | – | ✔ (komposit) | Kota/Kabupaten = "Wilayah" pada filter |
| district | VARCHAR(100) | | – | | – | ✔ (komposit) | Kecamatan |
| village | VARCHAR(100) | | – | | – | ✔ (komposit) | Kelurahan/Desa |
| address | VARCHAR(255) | | – | | – | | Alamat lengkap (jalan, RT/RW) |
| activity_location | VARCHAR(150) | | – | | – | | Lokasi kegiatan, mis. "Balai RW 05 Merjosari" |
| contact_email | VARCHAR(150) | | ✔ | | NULL | | Kontak publik (opsional) |
| additional_info | TEXT | | ✔ | | NULL | | Fasilitas, akses, catatan untuk warga |
| photo_path | VARCHAR(255) | | ✔ | | NULL | | Path foto di disk `public` |
| latitude | DECIMAL(10,7) | | ✔ | | NULL | | Koordinat peta (opsional) |
| longitude | DECIMAL(10,7) | | ✔ | | NULL | | Koordinat peta (opsional) |
| is_active | TINYINT(1) | | – | | 1 | ✔ | Aktif = tampil publik |
| created_at, updated_at | TIMESTAMP | | ✔ | | NULL | | Timestamp Laravel |

Index: `posyandus_is_active_city_district_index (is_active, city, district)`, `posyandus_village_index (village)`.

## 2. `users`

| Kolom | Tipe MySQL | PK/FK | N | UQ | Default | IX | Deskripsi |
|---|---|---|---|---|---|---|---|
| id | BIGINT UNSIGNED AI | PK | – | ✔ | – | ✔ | |
| name | VARCHAR(100) | | – | | – | | Nama lengkap |
| email | VARCHAR(150) | | – | ✔ | – | ✔ | Email login |
| password | VARCHAR(255) | | – | | – | | Hash bcrypt |
| role | ENUM('admin','kader') | | – | | 'kader' | ✔ | Peran |
| posyandu_id | BIGINT UNSIGNED | FK → posyandus.id | ✔ | | NULL | ✔ | Wajib untuk kader, NULL untuk admin |
| is_active | TINYINT(1) | | – | | 1 | ✔ | Akun nonaktif tidak dapat login |
| avatar_path | VARCHAR(255) | | ✔ | | NULL | | Foto profil |
| last_login_at | TIMESTAMP | | ✔ | | NULL | | Login terakhir |
| remember_token | VARCHAR(100) | | ✔ | | NULL | | Token "ingat saya" Laravel |
| created_at, updated_at | TIMESTAMP | | ✔ | | NULL | | `created_at` = "Aktif sejak" |

CHECK: `users_role_posyandu_check`: `(role = 'admin' AND posyandu_id IS NULL) OR (role = 'kader' AND posyandu_id IS NOT NULL)`.
Index: `users_role_is_active_index (role, is_active)`.

## 3. `schedules`

| Kolom | Tipe MySQL | PK/FK | N | UQ | Default | IX | Deskripsi |
|---|---|---|---|---|---|---|---|
| id | BIGINT UNSIGNED AI | PK | – | ✔ | – | ✔ | |
| posyandu_id | BIGINT UNSIGNED | FK → posyandus.id | – | | – | ✔ | Posyandu penyelenggara |
| title | VARCHAR(150) | | – | | – | | Nama kegiatan |
| date | DATE | | – | | – | ✔ | Tanggal kegiatan |
| start_time | TIME | | – | | – | | Jam mulai (WIB) |
| end_time | TIME | | – | | – | | Jam selesai (> start_time) |
| location | VARCHAR(150) | | – | | – | | Lokasi kegiatan |
| description | TEXT | | – | | – | | Layanan tersedia & yang perlu dibawa |
| status | ENUM('akan_datang','selesai','dibatalkan') | | – | | 'akan_datang' | ✔ | Status kegiatan |
| publication_status | ENUM('draft','published') | | – | | 'published' | ✔ | Draf/Terbit (default form: Terbit) |
| created_by | BIGINT UNSIGNED | FK → users.id | ✔ | | NULL | ✔ | Pembuat |
| updated_by | BIGINT UNSIGNED | FK → users.id | ✔ | | NULL | ✔ | Pengubah terakhir |
| created_at, updated_at | TIMESTAMP | | ✔ | | NULL | | |

Index: `schedules_posyandu_id_date_index (posyandu_id, date)`, `schedules_publication_status_date_index (publication_status, date)`, `schedules_status_index (status)`.
CHECK (MySQL): `schedules_time_check`: `end_time > start_time`.

## 4. `services`

| Kolom | Tipe MySQL | PK/FK | N | UQ | Default | IX | Deskripsi |
|---|---|---|---|---|---|---|---|
| id | BIGINT UNSIGNED AI | PK | – | ✔ | – | ✔ | |
| posyandu_id | BIGINT UNSIGNED | FK → posyandus.id | – | ✔ (komposit) | – | ✔ | Posyandu penyedia |
| name | VARCHAR(150) | | – | ✔ (komposit) | – | | Nama layanan |
| category | ENUM('penimbangan_pengukuran','imunisasi','vitamin_a','pmt','penyuluhan_kelas','ibu_hamil') | | – | | – | ✔ | Kategori |
| description | TEXT | | – | | – | | Penjelasan layanan |
| preparation | TEXT | | ✔ | | NULL | | Persiapan bagi warga |
| is_active | TINYINT(1) | | – | | 1 | ✔ | Nonaktif = tidak tampil publik |
| created_by | BIGINT UNSIGNED | FK → users.id | ✔ | | NULL | ✔ | |
| updated_by | BIGINT UNSIGNED | FK → users.id | ✔ | | NULL | ✔ | |
| created_at, updated_at | TIMESTAMP | | ✔ | | NULL | | |

UNIQUE: `services_posyandu_id_name_unique (posyandu_id, name)`. Index: `services_category_is_active_index (category, is_active)`.

## 5. `articles`

| Kolom | Tipe MySQL | PK/FK | N | UQ | Default | IX | Deskripsi |
|---|---|---|---|---|---|---|---|
| id | BIGINT UNSIGNED AI | PK | – | ✔ | – | ✔ | |
| author_id | BIGINT UNSIGNED | FK → users.id | – | | – | ✔ | Admin penulis |
| title | VARCHAR(200) | | – | | – | | Judul |
| slug | VARCHAR(220) | | – | ✔ | – | ✔ | Slug URL |
| excerpt | VARCHAR(220) | | – | | – | | Ringkasan ≤ 220 karakter |
| content | LONGTEXT | | – | | – | | HTML tersanitasi |
| sources | TEXT | | – | | – | | Sumber rujukan, satu per baris (nama `references` dihindari karena kata kunci SQL) |
| category | ENUM('kms_tumbuh_kembang','gizi_nutrisi','perkembangan_balita','kesehatan_anak') | | – | | – | ✔ | Kategori |
| thumbnail_preset | VARCHAR(50) | | ✔ | | NULL | | Kunci ilustrasi bawaan |
| thumbnail_path | VARCHAR(255) | | ✔ | | NULL | | Gambar unggahan (diprioritaskan bila ada) |
| status | ENUM('draft','published') | | – | | 'draft' | ✔ | Status publikasi |
| published_at | DATE | | ✔ | | NULL | ✔ | Tanggal publikasi |
| created_at, updated_at | TIMESTAMP | | ✔ | | NULL | | `updated_at` = "Diperbarui" |

Index: `articles_status_published_at_index (status, published_at)`, `articles_category_index (category)`.

## 6. `activity_logs`

| Kolom | Tipe MySQL | PK/FK | N | UQ | Default | IX | Deskripsi |
|---|---|---|---|---|---|---|---|
| id | BIGINT UNSIGNED AI | PK | – | ✔ | – | ✔ | |
| user_id | BIGINT UNSIGNED | FK → users.id | ✔ | | NULL | ✔ | Pelaku |
| actor_name | VARCHAR(100) | | – | | – | | Snapshot nama pelaku |
| actor_role | VARCHAR(20) | | – | | – | | Snapshot peran pelaku |
| posyandu_id | BIGINT UNSIGNED | FK → posyandus.id | ✔ | | NULL | ✔ (komposit) | Posyandu terkait (filter Kader) |
| action | VARCHAR(30) | | – | | – | | created, updated, deleted, published, unpublished, activated, deactivated, reassigned |
| subject_type | VARCHAR(50) | | – | | – | | posyandu, kader, schedule, service, article |
| subject_id | BIGINT UNSIGNED | | ✔ | | NULL | | ID subjek (tanpa FK) |
| description | VARCHAR(255) | | – | | – | | Kalimat siap tampil |
| created_at | TIMESTAMP | | ✔ | | CURRENT_TIMESTAMP | ✔ | Waktu kejadian (log immutable, tanpa `updated_at`) |

Index: `activity_logs_posyandu_id_created_at_index`, `activity_logs_created_at_index`.

## 7. Tabel infrastruktur Laravel

`sessions` (driver session database), `cache`, `cache_locks` (driver cache & rate limiter), `migrations`. Tidak memuat data bisnis.
