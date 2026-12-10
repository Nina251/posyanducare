# Laporan Pengujian — PosyanduCare

Tanggal: 2026-12-10 · PHPUnit 12.5 · SQLite in-memory · `RefreshDatabase`

**Hasil: 87 test, 465 assertion, semua lulus.**

| File | Test | Cakupan |
|---|---|---|
| Feature/Auth/AuthenticationTest | 13 | Login Admin/Kader + redirect dashboard, password salah, email tak dikenal (pesan generik), akun nonaktif, rate limit, validasi, logout, tamu diarahkan ke login, user login membuka /login, nonaktif saat sesi berjalan, tidak ada registrasi |
| Feature/Admin/AuthorizationTest | 9 | Admin membuka semua halaman, Admin melihat jadwal semua Posyandu, Kader 403 di area Admin, Admin 403 di area Kader, Kader tidak bisa kelola artikel/Posyandu/akun Kader, Kader tanpa route hapus (405) & Policy menolak delete, Admin tidak bisa mengubah Admin lain lewat route Kader |
| Feature/Admin/PosyanduManagementTest | 7 | Create + slug + foto + log, validasi wilayah/duplikat/email/file, update + nonaktifkan, unique ignore self, filter + paginasi, hapus tanpa dependen, tolak hapus dengan jadwal/kader |
| Feature/Admin/KaderManagementTest | 5 | Peran dipaksa kader, email lowercase, password hash; validasi email unik/password lemah/Posyandu; reassign + nonaktif tanpa ubah password + log; filter; hapus |
| Feature/Admin/ScheduleAndServiceManagementTest | 7 | Create jadwal, validasi jam/enum/tanggal, log status_changed, filter (search/bulan/Posyandu/publikasi/bulan invalid), hapus, layanan unik per Posyandu, update + filter layanan |
| Feature/Admin/ArticleManagementTest | 6 | Draft + author + slug unik, sanitasi XSS, validasi, terbitkan/draf + log, thumbnail diganti & dihapus bersama artikel, filter |
| Feature/Admin/DashboardTest | 2 | Angka dashboard sesuai database; database kosong → 0 |
| Feature/Kader/KaderScopeTest | 7 | Hanya data Posyandu sendiri, filter `posyandu_id` diabaikan, tampering `posyandu_id` saat create/update, IDOR 403, layanan sendiri, dashboard ter-scope |
| Feature/Public/PublicPagesTest | 8 | Halaman publik tanpa login, Posyandu nonaktif tersembunyi + filter wilayah, detail hanya jadwal terbit & layanan aktif, 404 nonaktif, jadwal + kalender (draf & Posyandu nonaktif tersembunyi), layanan dikelompokkan, artikel published & tanggal ≤ hari ini, checklist |
| Feature/Database/DatabaseIntegrityTest | 7 | Tabel/kolom migrasi, seeder konsisten & idempoten, tanpa orphan, relasi, FK menolak parent tak ada, FK RESTRICT, log tetap saat user dihapus |
| Feature/Security/SecurityTest | 10 | SQLi di filter, parameter array, XSS ter-escape, CSRF ditolak, form memuat token, IDOR, Kader tidak bisa ubah penugasan/peran/email, mass assignment, password hash & hidden, author artikel tidak bisa dipalsukan |
| Feature/Account/ProfileTest | 3 | Admin ubah nama/email, avatar + batas ukuran, ubah password (password lama, konfirmasi, kekuatan) |
| Unit/SupportTest | 3 | RegionDirectory, ArticleContentSanitizer, SlugGenerator |

## Verifikasi tambahan di MySQL (database dev `posyandu_care`)
- Migrasi dan seeder berhasil; seeder dijalankan ulang tanpa perubahan jumlah data.
- CHECK `users_role_posyandu_check` & `schedules_time_check` aktif (ERROR 3819), FK menolak orphan (ERROR 1452) dan penghapusan Posyandu berelasi (ERROR 1451). Uji dilakukan dalam transaksi yang di-rollback.
- Uji HTTP (`artisan serve` + curl): seluruh halaman publik 200, Posyandu nonaktif 404, login Admin → `/admin`, login Kader → `/kader`, Kader → `/admin` 403, POST tanpa CSRF 419, angka dashboard sesuai data seed (7 Posyandu aktif, 7 Kader aktif, 18 jadwal akan datang, 7 artikel terbit).

## Catatan
- CHECK constraint hanya dibuat di MySQL; di SQLite (test) aturan yang sama dijaga oleh validasi FormRequest.
- Ekstensi `gd` dimuat hanya untuk membuat gambar palsu di test upload.

## Error yang ditemukan & diperbaiki selama Phase 9
| Masalah | Perbaikan |
|---|---|
| Test upload error "GD extension is not installed" | Muat `-d extension=gd` saat menjalankan test (DLL tersedia di Laragon) |
| Test edukasi gagal karena blok "artikel unggulan" tetap menampilkan judul saat filter kategori | Assertion diubah ke data paginasi `articles` (perilaku aplikasi benar) |
| Pint: format import/kurung | `vendor\bin\pint` diterapkan |
