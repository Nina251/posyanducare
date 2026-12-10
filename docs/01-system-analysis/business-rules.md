# Business Rules — PosyanduCare

BR-001 s.d. BR-015 berasal langsung dari brief yang telah disepakati dan **tidak boleh diubah**. BR-016 dan seterusnya adalah aturan turunan dari desain Figma dan analisis; masing-masing mencantumkan sumbernya.

## 1. Aturan yang disepakati (brief)

| ID | Aturan | Penegakan |
|---|---|---|
| BR-001 | Sistem mendukung banyak Posyandu. Setiap Posyandu memiliki profil, lokasi, jadwal, dan layanan sendiri, dan seluruh data dikelola dalam satu database | Skema `posyandus` 1:N `schedules`, `services`, `users(kader)` |
| BR-002 | Pengunjung hanya melihat Posyandu aktif. Posyandu nonaktif tidak tampil di situs publik, begitu juga jadwal dan layanannya | Scope `active()` di repository publik; 404 untuk detail nonaktif |
| BR-003 | Tidak ada registrasi akun publik. Akun Kader dibuat oleh Admin | Tidak ada route register; `KaderService::create` hanya lewat route admin |
| BR-004 | Admin memiliki akses global dan tidak terikat pada satu Posyandu (`posyandu_id` = NULL) | CHECK constraint + Form Request |
| BR-005 | Satu Kader hanya memiliki satu Posyandu penugasan; Kader tanpa Posyandu tidak diperbolehkan | Kolom tunggal `users.posyandu_id` + CHECK constraint `role='kader' ⇒ posyandu_id IS NOT NULL` |
| BR-006 | Kader hanya dapat mengakses data Posyandu tempatnya bertugas | Middleware `role:kader`, query di-scope `posyandu_id` akun, Policy membandingkan `posyandu_id` |
| BR-007 | Kader dapat melihat, menambah, dan mengubah jadwal Posyandu sendiri tetapi tidak boleh menghapus | `SchedulePolicy::delete` hanya Admin; tidak ada route delete di area Kader |
| BR-008 | Kader dapat melihat, menambah, dan mengubah layanan Posyandu sendiri tetapi tidak boleh menghapus | `ServicePolicy::delete` hanya Admin |
| BR-009 | Kader tidak dapat mengelola Posyandu lain, akun Kader lain, maupun artikel | Middleware `role:admin` pada route terkait + Policy |
| BR-010 | Kader tidak dapat mengubah sendiri Posyandu penugasannya | Form Request profil tidak menerima `posyandu_id`; kolom tidak ada di `$fillable` profil |
| BR-011 | Admin dan Kader dapat mengelola profil dan password sendiri | `ProfileController` |
| BR-012 | Artikel edukasi bersifat umum (tidak terkait Posyandu) dan hanya dikelola Admin | `articles` tanpa `posyandu_id`; `ArticlePolicy` |
| BR-013 | Jadwal dan layanan selalu terkait dengan satu Posyandu | `posyandu_id` NOT NULL + FK |
| BR-014 | Penghapusan data harus mempertahankan integritas relasi | FK `RESTRICT` / `SET NULL` sesuai `constraints.md` |
| BR-015 | Publik hanya menampilkan artikel berstatus Published | Scope `published()` |

## 2. Aturan turunan

| ID | Aturan | Sumber | Penegakan |
|---|---|---|---|
| BR-016 | Akun nonaktif tidak dapat login; akun yang dinonaktifkan saat sedang login dikeluarkan pada request berikutnya | Figma Form Tambah Kader: "Akun nonaktif tidak dapat login." | `AuthService`, middleware `EnsureUserIsActive` |
| BR-017 | Jadwal memiliki status kegiatan `akan_datang`, `selesai`, `dibatalkan`. Kader membatalkan kegiatan dengan mengubah status menjadi Dibatalkan, bukan dengan menghapus | Figma Fondasi (label), banner Kader Jadwal | Enum `ScheduleStatus` |
| BR-018 | Jadwal memiliki status publikasi `draft` / `published` (Draf/Terbit). Jadwal Draf tidak tampil di situs publik | Figma Form Tambah Jadwal, kolom "Publikasi" | Scope `publiclyVisible()` |
| BR-019 | Jam selesai jadwal harus lebih besar dari jam mulai | Figma Form Tambah Jadwal | Form Request `after:start_time` |
| BR-020 | Posyandu hanya dapat dihapus bila tidak memiliki Kader, jadwal, dan layanan; selain itu harus dinonaktifkan | Brief "Delete atau nonaktifkan sesuai integritas data" | `PosyanduService::delete` + FK `RESTRICT` |
| BR-021 | Menghapus akun Kader tidak menghapus jadwal/layanan yang dibuatnya; kolom `created_by`/`updated_by` menjadi NULL dan log aktivitas tetap menyimpan nama pelaku | Brief BR-014, Figma Data Kader (aksi hapus) | FK `SET NULL`, `activity_logs.actor_name` |
| BR-022 | Layanan nonaktif tidak tampil di situs publik; Kader menonaktifkan layanan yang sedang tidak tersedia | Figma banner Kader Layanan | Scope `active()` |
| BR-023 | Nama layanan unik di dalam satu Posyandu | Figma aktivitas "menghapus layanan duplikat" | UNIQUE (`posyandu_id`, `name`) |
| BR-024 | Nama Posyandu unik di seluruh sistem | Nama dipakai sebagai identitas di semua tabel desain | UNIQUE (`name`) |
| BR-025 | Email akun unik dan hanya dapat diubah Kader melalui Admin; Admin dapat mengubah email sendiri | Figma Kader Profil: "Email login hanya dapat diubah oleh Admin." | Form Request profil berbeda per peran |
| BR-026 | Password minimal 8 karakter dan mengandung huruf serta angka | Figma Pengaturan Akun | `Password::min(8)->letters()->numbers()` |
| BR-027 | Ringkasan artikel maksimal 220 karakter; sumber rujukan wajib diisi (satu sumber per baris) | Figma Tulis Artikel | Form Request |
| BR-028 | Artikel baru berstatus Draft sampai diterbitkan. Artikel tampil publik bila `status = published` dan `published_at ≤ hari ini` | Figma Tulis Artikel: "disimpan sebagai draf sampai Anda menerbitkannya" | Scope `published()` |
| BR-029 | Unpublish mengembalikan status artikel menjadi Draft | Brief (Unpublish) | `ArticleService::unpublish` |
| BR-030 | Wilayah Posyandu (provinsi → kota/kabupaten → kecamatan → kelurahan) harus merupakan kombinasi yang valid menurut data referensi wilayah | Figma dropdown bertingkat | Rule `ValidRegion` + `config/regions.php` |
| BR-031 | Admin tidak dapat menonaktifkan atau menghapus akunnya sendiri, dan pengelolaan akun Admin lain di luar cakupan | Mencegah terkuncinya sistem | Tidak ada route kelola Admin |
| BR-032 | Saat Kader membuat jadwal, lokasi kegiatan diisi otomatis dari `posyandus.activity_location` dan dapat diubah | Figma Form Tambah Jadwal | Default nilai form |
| BR-033 | Setiap aksi pengelolaan dicatat ke log aktivitas; Kader hanya melihat log Posyandu sendiri | Figma Dashboard Admin & Kader | `ActivityLogService` |
