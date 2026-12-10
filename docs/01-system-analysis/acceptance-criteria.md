# Acceptance Criteria — PosyanduCare

Format Given / When / Then. Kolom **Test** diisi dengan nama kelas test otomatis setelah PHASE 9.

## Autentikasi

| ID | Kriteria | FR |
|---|---|---|
| AC-AUTH-01 | Given Admin aktif, when login dengan kredensial benar, then diarahkan ke `/admin/dashboard` dan session diregenerasi | FR-AUTH-001, 005, 006 |
| AC-AUTH-02 | Given Kader aktif, when login benar, then diarahkan ke `/kader/dashboard` | FR-AUTH-006 |
| AC-AUTH-03 | Given password salah, when login, then tetap tamu dan muncul galat pada field email | FR-AUTH-003 |
| AC-AUTH-04 | Given akun nonaktif, when login dengan password benar, then ditolak | FR-AUTH-004 |
| AC-AUTH-05 | Given pengguna login, when logout, then menjadi tamu | FR-AUTH-007 |
| AC-AUTH-06 | Given tamu, when membuka `/admin/dashboard` atau `/kader/dashboard`, then diarahkan ke `/login` | NFR-SEC-003 |
| AC-AUTH-07 | Given 5 percobaan gagal, when percobaan ke-6, then ditolak karena throttle | FR-AUTH-008 |
| AC-AUTH-08 | Given Kader sedang login lalu dinonaktifkan Admin, when request berikutnya, then dikeluarkan | FR-AUTH-009 |

## Otorisasi & isolasi

| ID | Kriteria | BR |
|---|---|---|
| AC-AUTHZ-01 | Admin dapat membuka daftar/detail Posyandu, Kader, jadwal, layanan, artikel milik siapa pun | BR-004 |
| AC-AUTHZ-02 | Daftar jadwal & layanan Kader hanya berisi data Posyandu sendiri | BR-006 |
| AC-AUTHZ-03 | Kader membuka/mengubah jadwal atau layanan Posyandu lain → 403 | BR-006 |
| AC-AUTHZ-04 | Kader tidak dapat menghapus jadwal maupun layanan (route kader 405, route admin 403) dan data tetap ada | BR-007, BR-008 |
| AC-AUTHZ-05 | Kader membuka area artikel, Posyandu, atau Kader admin → 403 | BR-009 |
| AC-AUTHZ-06 | Kader mengirim `posyandu_id` lain saat membuat/mengubah jadwal atau layanan → data tersimpan pada Posyandu Kader sendiri | BR-006, NFR-SEC-004 |
| AC-AUTHZ-07 | Kader mengirim `posyandu_id`, `role`, `email`, atau `is_active` saat mengubah profil → nilai tidak berubah | BR-010, BR-025 |
| AC-AUTHZ-08 | Admin membuka `/admin/kader/{id}` untuk ID akun Admin → 404 | UC-12 |

## Posyandu

| ID | Kriteria |
|---|---|
| AC-POS-01 | Admin menambah Posyandu valid → tersimpan, slug terbentuk, log tercatat |
| AC-POS-02 | Nama duplikat, wilayah tidak valid, atau field wajib kosong → galat validasi |
| AC-POS-03 | Pencarian nama & filter wilayah/status pada daftar admin mengembalikan data yang sesuai dan dipaginasi |
| AC-POS-04 | Hapus Posyandu tanpa relasi → terhapus; dengan relasi → ditolak, data tetap |
| AC-POS-05 | Posyandu dinonaktifkan → tidak tampil di `/posyandu`, detailnya 404, jadwal & layanannya hilang dari publik |

## Kader

| ID | Kriteria |
|---|---|
| AC-KAD-01 | Admin membuat Kader → `role = kader`, password ter-hash, `posyandu_id` sesuai pilihan |
| AC-KAD-02 | Tanpa Posyandu atau email duplikat → galat validasi |
| AC-KAD-03 | Admin memindahkan penugasan → Kader hanya melihat data Posyandu baru |
| AC-KAD-04 | Admin menonaktifkan Kader → Kader tidak dapat login |
| AC-KAD-05 | Admin menghapus Kader → jadwal buatan Kader tetap ada dengan `created_by = NULL` |

## Jadwal

| ID | Kriteria |
|---|---|
| AC-SCH-01 | Admin membuat jadwal untuk Posyandu mana pun; Kader membuat jadwal untuk Posyandu sendiri |
| AC-SCH-02 | Jam selesai ≤ jam mulai → galat validasi |
| AC-SCH-03 | Filter Posyandu, bulan, status, dan pencarian bekerja; hasil dipaginasi |
| AC-SCH-04 | Admin menghapus jadwal → terhapus dan tercatat di log |
| AC-SCH-05 | Jadwal Draf tidak tampil di publik; jadwal Terbit tampil |

## Layanan

| ID | Kriteria |
|---|---|
| AC-SRV-01 | Admin/Kader membuat layanan valid; nama duplikat dalam Posyandu yang sama ditolak |
| AC-SRV-02 | Layanan nonaktif tidak tampil di publik |
| AC-SRV-03 | Admin menghapus layanan; Kader tidak dapat |

## Artikel

| ID | Kriteria |
|---|---|
| AC-ART-01 | Admin membuat artikel draft; artikel tidak tampil publik |
| AC-ART-02 | Admin menerbitkan → tampil di `/edukasi`; unpublish → hilang |
| AC-ART-03 | Ringkasan > 220 karakter atau sumber kosong → galat |
| AC-ART-04 | Konten berisi `<script>` / atribut `onerror` → dibersihkan sebelum disimpan |
| AC-ART-05 | Filter kategori, status, pencarian bekerja; hapus artikel berhasil |

## Data publik

| ID | Kriteria |
|---|---|
| AC-PUB-01 | Pencarian nama dan filter wilayah/kecamatan/kelurahan mengembalikan Posyandu aktif yang sesuai |
| AC-PUB-02 | Detail Posyandu menampilkan jadwal terbit dan layanan aktif milik Posyandu itu saja |
| AC-PUB-03 | Daftar & kalender jadwal sesuai bulan, status, wilayah, Posyandu |
| AC-PUB-04 | Halaman layanan mengelompokkan layanan sejenis dan menghitung jumlah Posyandu penyedia |
| AC-PUB-05 | Hanya artikel published (tanggal ≤ hari ini) yang tampil; artikel draft via URL → 404 |

## Dashboard

| ID | Kriteria |
|---|---|
| AC-DSH-01 | Angka ringkasan Admin sama dengan hasil hitung langsung dari database |
| AC-DSH-02 | Angka ringkasan Kader hanya menghitung data Posyandu Kader |

## Keamanan

| ID | Kriteria |
|---|---|
| AC-SEC-01 | Input berisi payload SQL injection pada pencarian tidak menyebabkan galat dan tidak membocorkan data |
| AC-SEC-02 | Payload XSS pada nama Posyandu tampil ter-escape |
| AC-SEC-03 | POST tanpa token CSRF ditolak (419) |
| AC-SEC-04 | IDOR: Kader tidak dapat membaca/mengubah resource Posyandu lain dengan mengganti ID |
| AC-SEC-05 | Mass assignment: kolom `role`, `is_active`, `posyandu_id` tidak dapat diisi oleh pengguna tanpa hak |
| AC-SEC-06 | Kolom password tersimpan sebagai hash bcrypt |

## Database

| ID | Kriteria |
|---|---|
| AC-DB-01 | Seluruh migrasi berjalan di MySQL dan SQLite |
| AC-DB-02 | Relasi model mengembalikan data yang benar |
| AC-DB-03 | FK menolak `posyandu_id` yang tidak ada dan menolak penghapusan Posyandu yang masih direferensikan |
| AC-DB-04 | Seeder berhasil dan tidak ada data orphan |
