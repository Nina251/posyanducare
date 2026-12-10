# Relationship Analysis — PosyanduCare

| # | Relasi | Cardinality | Implementasi | Aturan delete | Eloquent |
|---|---|---|---|---|---|
| R-01 | Posyandu — Kader | 1 : 0..N (Kader → tepat 1) | `users.posyandu_id` → `posyandus.id` | RESTRICT: Posyandu dengan Kader tidak dapat dihapus (BR-020) | `Posyandu::kaders()` hasMany (where role=kader); `User::posyandu()` belongsTo |
| R-02 | Posyandu — Jadwal | 1 : 0..N | `schedules.posyandu_id` NOT NULL | RESTRICT | `Posyandu::schedules()`; `Schedule::posyandu()` |
| R-03 | Posyandu — Layanan | 1 : 0..N | `services.posyandu_id` NOT NULL | RESTRICT | `Posyandu::services()`; `Service::posyandu()` |
| R-04 | Jadwal — Layanan | Tidak ada relasi langsung | — | — | Dianalisis di `entity-analysis.md`: pivot tidak dibuat (A-10). Keduanya terhubung tidak langsung lewat Posyandu yang sama |
| R-05 | User — Jadwal yang dibuat/diubah | 0..1 : 0..N (dua relasi) | `schedules.created_by`, `schedules.updated_by` → `users.id`, nullable | SET NULL: menghapus Kader tidak menghapus jadwal (BR-021) | `Schedule::creator()`, `Schedule::editor()` |
| R-06 | User — Layanan yang dibuat/diubah | 0..1 : 0..N | `services.created_by`, `services.updated_by` | SET NULL | `Service::creator()`, `Service::editor()` |
| R-07 | Admin — Artikel | 1 : 0..N | `articles.author_id` NOT NULL → `users.id` | RESTRICT: penulis tidak dapat dihapus selama punya artikel (Admin memang tidak dapat dihapus via UI) | `Article::author()`; `User::articles()` |
| R-08 | User — Log aktivitas | 0..1 : 0..N | `activity_logs.user_id` nullable | SET NULL; `actor_name`/`actor_role` menyimpan snapshot pelaku | `ActivityLog::user()` |
| R-09 | Posyandu — Log aktivitas | 0..1 : 0..N | `activity_logs.posyandu_id` nullable | SET NULL: log tetap ada setelah Posyandu dihapus | `ActivityLog::posyandu()` |
| R-10 | Log — subjek (polimorfik ringan) | N : 0..1 | `subject_type` + `subject_id`, **tanpa FK** | — | Subjek boleh sudah terhapus; log bersifat historis |

## Catatan desain

- **Mengapa Kader & Admin satu tabel?** Keduanya memakai mekanisme autentikasi yang sama dan memiliki atribut identik. Perbedaan peran ditangani kolom `role` + CHECK constraint, sehingga tidak perlu tabel `kaders` terpisah yang hanya berisi `posyandu_id` (relasi 1:1 yang tidak memberi manfaat).
- **Mengapa satu kolom `posyandu_id`, bukan tabel penugasan?** Business rule menetapkan satu Kader tepat satu Posyandu dan tidak ada kebutuhan riwayat penugasan pada desain; riwayat perpindahan tercatat di `activity_logs` ("memindahkan penugasan ... ke ...").
- **Posyandu → banyak Kader**: desain Data Posyandu menampilkan "Jumlah kader" bernilai 0, 1, atau 2, sehingga 0..N.
