# Constraints — PosyanduCare

## 1. Primary key

Semua tabel bisnis: `id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY`.

## 2. Foreign key

| FK | Kolom → Induk | ON DELETE | ON UPDATE | Alasan |
|---|---|---|---|---|
| users_posyandu_id_foreign | users.posyandu_id → posyandus.id | RESTRICT | RESTRICT | Kader tidak boleh kehilangan penugasan diam-diam (BR-005, BR-020). ON UPDATE RESTRICT karena MySQL melarang CHECK constraint (`users_role_posyandu_check`) pada kolom FK yang memiliki referential action (error 3823) |
| schedules_posyandu_id_foreign | schedules.posyandu_id → posyandus.id | RESTRICT | CASCADE | Jadwal tidak boleh orphan; hapus Posyandu harus eksplisit |
| schedules_created_by_foreign | schedules.created_by → users.id | SET NULL | CASCADE | Jadwal tetap ada saat Kader dihapus (BR-021) |
| schedules_updated_by_foreign | schedules.updated_by → users.id | SET NULL | CASCADE | Sama |
| services_posyandu_id_foreign | services.posyandu_id → posyandus.id | RESTRICT | CASCADE | Sama dengan jadwal |
| services_created_by_foreign | services.created_by → users.id | SET NULL | CASCADE | BR-021 |
| services_updated_by_foreign | services.updated_by → users.id | SET NULL | CASCADE | BR-021 |
| articles_author_id_foreign | articles.author_id → users.id | RESTRICT | CASCADE | Artikel wajib memiliki penulis |
| activity_logs_user_id_foreign | activity_logs.user_id → users.id | SET NULL | CASCADE | Log historis dipertahankan |
| activity_logs_posyandu_id_foreign | activity_logs.posyandu_id → posyandus.id | SET NULL | CASCADE | Log historis dipertahankan |

ON UPDATE CASCADE tidak berdampak praktis (PK tidak pernah diubah) namun aman.

## 3. UNIQUE

| Constraint | Kolom |
|---|---|
| posyandus_name_unique | posyandus.name |
| posyandus_slug_unique | posyandus.slug |
| users_email_unique | users.email |
| services_posyandu_id_name_unique | services.posyandu_id, services.name |
| articles_slug_unique | articles.slug |

## 4. CHECK (MySQL 8.0.16+ menegakkan CHECK)

| Constraint | Ekspresi |
|---|---|
| users_role_posyandu_check | `(role = 'admin' AND posyandu_id IS NULL) OR (role = 'kader' AND posyandu_id IS NOT NULL)` |
| schedules_time_check | `end_time > start_time` |

Kolom ENUM juga membatasi nilai `role`, `status`, `publication_status`, `category`. Pada SQLite (pengujian) Laravel membuat ENUM sebagai CHECK `IN (...)`. CHECK kustom hanya dipasang pada driver MySQL; aturan yang sama ditegakkan juga di Form Request dan Service.

## 5. NOT NULL

Seluruh kolom ditandai `–` pada kolom **N** di `data-dictionary.md` adalah NOT NULL.

## 6. Index (selain PK/UQ/FK)

| Index | Kolom | Melayani |
|---|---|---|
| posyandus (is_active, city, district) | filter publik wilayah/kecamatan + statistik dashboard | FR-PUB-003, FR-ADM-003 |
| posyandus (village) | filter kelurahan | FR-PUB-003 |
| users (role, is_active) | hitung Kader aktif, filter status | FR-ADM-001, 011 |
| schedules (posyandu_id, date) | jadwal per Posyandu & bulan | FR-KAD-004, FR-PUB-008 |
| schedules (publication_status, date) | jadwal publik per bulan, kalender | FR-PUB-010, 011 |
| schedules (status) | filter status | FR-ADM-016 |
| services (category, is_active) | filter kategori publik | FR-PUB-013 |
| articles (status, published_at) | daftar artikel published terurut | FR-PUB-014 |
| articles (category) | filter kategori | FR-ADM-020 |
| activity_logs (posyandu_id, created_at) | aktivitas Kader | FR-KAD-003 |
| activity_logs (created_at) | aktivitas Admin | FR-ADM-004 |

Laravel otomatis membuat index untuk setiap kolom FK di MySQL (InnoDB).

## 7. Soft delete vs status nonaktif

| Entitas | Mekanisme | Alasan |
|---|---|---|
| Posyandu | `is_active` + hapus fisik bersyarat | Brief: "Delete atau nonaktifkan sesuai integritas data" |
| User (Kader) | `is_active` + hapus fisik | Nonaktif = tidak bisa login; hapus fisik tidak merusak data (SET NULL) |
| Service | `is_active` + hapus fisik oleh Admin | Kader menonaktifkan, Admin menghapus |
| Schedule | `status = dibatalkan` + hapus fisik oleh Admin | Pembatalan oleh Kader |
| Article | `status = draft` (unpublish) + hapus fisik | |

**SoftDeletes Laravel tidak dipakai**: status aktif/nonaktif sudah memenuhi kebutuhan "sembunyikan tanpa menghapus", dan soft delete akan menggandakan semantik (nonaktif vs terhapus) serta mempersulit UNIQUE constraint (nama/email yang "terhapus" tetap terkunci).
