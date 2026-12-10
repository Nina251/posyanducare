# Functional Requirements — PosyanduCare

Konvensi ID: `FR-PUB` (publik), `FR-AUTH` (autentikasi), `FR-ADM` (Admin), `FR-KAD` (Kader), `FR-SYS` (sistem). Kolom **Figma** menunjuk frame sumber kebutuhan. Prioritas: **M** = Must, **S** = Should, **C** = Could.

## 1. Publik (Pengunjung, tanpa login)

| ID | Kebutuhan | Figma | Prioritas |
|---|---|---|---|
| FR-PUB-001 | Sistem menampilkan Beranda berisi ringkasan jadwal mendatang, Posyandu, layanan, dan artikel terbaru yang berasal dari database | Beranda (belum diperiksa, lihat asumsi A-06) | M |
| FR-PUB-002 | Pengunjung dapat mencari Posyandu berdasarkan nama | Cari Posyandu | M |
| FR-PUB-003 | Pengunjung dapat memfilter Posyandu berdasarkan wilayah (kota/kabupaten), kecamatan, dan kelurahan, serta mereset filter | Cari Posyandu | M |
| FR-PUB-004 | Daftar Posyandu menampilkan nama, alamat, kecamatan, kota, jadwal berikutnya (tanggal & jam) atau "Belum ada jadwal terbit", dan dipaginasi | Cari Posyandu | M |
| FR-PUB-005 | Pengunjung dapat beralih ke tampilan peta yang memuat penanda Posyandu (koordinat opsional; tanpa koordinat Posyandu tetap tampil di daftar) | Cari Posyandu — Peta | S |
| FR-PUB-006 | Sistem menampilkan keadaan "hasil kosong" bila pencarian tidak menemukan Posyandu | Cari Posyandu — Hasil kosong | M |
| FR-PUB-007 | Pengunjung dapat membuka detail Posyandu: nama, wilayah, status, foto, jadwal berikutnya, deskripsi, lokasi kegiatan, alamat, wilayah, kontak, informasi tambahan | Detail Posyandu | M |
| FR-PUB-008 | Detail Posyandu menampilkan jadwal kegiatan mendatang dan "kegiatan sebelumnya" milik Posyandu tersebut | Detail Posyandu | M |
| FR-PUB-009 | Detail Posyandu menampilkan layanan aktif milik Posyandu tersebut beserta kategori | Detail Posyandu | M |
| FR-PUB-010 | Pengunjung dapat melihat daftar jadwal seluruh Posyandu dengan pencarian (Posyandu atau kegiatan), filter wilayah, bulan, Posyandu, dan status (Akan Datang/Selesai/Dibatalkan) | Jadwal | M |
| FR-PUB-011 | Pengunjung dapat melihat kalender bulanan yang menandai tanggal yang memiliki kegiatan beserta jumlahnya, dan filter yang sama dengan daftar | Jadwal — Kalender | M |
| FR-PUB-012 | Pengunjung dapat melihat layanan yang dikelompokkan per jenis layanan, dengan jumlah dan nama Posyandu yang menyediakan, deskripsi, dan persiapan | Layanan | M |
| FR-PUB-013 | Pengunjung dapat mencari layanan, memfilter berdasarkan Posyandu dan kategori | Layanan | M |
| FR-PUB-014 | Pengunjung dapat melihat daftar artikel edukasi berstatus Published, artikel unggulan terbaru, filter kategori, dan pencarian | Edukasi | M |
| FR-PUB-015 | Pengunjung dapat membaca detail artikel: judul, ringkasan, kategori, tanggal terbit, tanggal diperbarui, konten, sumber rujukan, disclaimer, dan artikel terkait satu kategori | Artikel | M |
| FR-PUB-016 | Pengunjung dapat menggunakan checklist persiapan kunjungan; status centang disimpan hanya di peramban (localStorage), tanpa login dan tanpa database | Checklist | M |
| FR-PUB-017 | Seluruh data publik hanya berasal dari Posyandu aktif, jadwal berstatus publikasi "Terbit", layanan aktif, dan artikel Published | Semua halaman publik | M |
| FR-PUB-018 | Sistem mengembalikan 404 bila pengunjung membuka detail Posyandu nonaktif atau artikel draft melalui URL langsung | — | M |

## 2. Autentikasi

| ID | Kebutuhan | Figma | Prioritas |
|---|---|---|---|
| FR-AUTH-001 | Admin dan Kader login menggunakan email dan password | Login (asumsi A-07) | M |
| FR-AUTH-002 | Sistem memvalidasi input login (email wajib & format email, password wajib) | Login | M |
| FR-AUTH-003 | Sistem menolak login dengan kredensial salah dengan pesan umum yang tidak membocorkan keberadaan akun | — | M |
| FR-AUTH-004 | Sistem menolak login akun nonaktif dan akun Kader tanpa Posyandu penugasan | Form Tambah Kader ("Akun nonaktif tidak dapat login") | M |
| FR-AUTH-005 | Sistem meregenerasi session ID setelah login berhasil dan menyimpan waktu login terakhir | Pengaturan Akun ("Login terakhir") | M |
| FR-AUTH-006 | Sistem mengarahkan Admin ke dashboard Admin dan Kader ke dashboard Kader setelah login | — | M |
| FR-AUTH-007 | Pengguna dapat logout; session diinvalidasi dan token CSRF diregenerasi | Sidebar "Logout" | M |
| FR-AUTH-008 | Sistem membatasi percobaan login (rate limit) per kombinasi email + IP | — | M |
| FR-AUTH-009 | Pengguna yang dinonaktifkan saat sedang login akan dikeluarkan pada request berikutnya | — | S |
| FR-AUTH-010 | Tidak ada registrasi akun publik | — | M |

## 3. Admin

| ID | Kebutuhan | Figma | Prioritas |
|---|---|---|---|
| FR-ADM-001 | Dashboard Admin menampilkan total Posyandu (aktif/nonaktif), total Kader (akun aktif), total jadwal (akan datang), total artikel (terbit/draf) | Admin — Dashboard | M |
| FR-ADM-002 | Dashboard Admin menampilkan jumlah kegiatan dalam tujuh hari ke depan | Admin — Dashboard | M |
| FR-ADM-003 | Dashboard Admin menampilkan statistik jumlah Posyandu per kecamatan, dikelompokkan per kota/kabupaten | Admin — Dashboard | M |
| FR-ADM-004 | Dashboard Admin menampilkan jadwal mendatang seluruh Posyandu dan aktivitas pengelolaan terbaru | Admin — Dashboard | M |
| FR-ADM-005 | Admin dapat melihat daftar Posyandu (nama, kota, kecamatan, kelurahan, alamat, jumlah kader, status) dengan pencarian nama, filter wilayah dan status, serta paginasi | Admin — Data Posyandu | M |
| FR-ADM-006 | Admin dapat menambah Posyandu: nama, deskripsi, provinsi, kota/kabupaten, kecamatan, kelurahan, alamat lengkap, lokasi kegiatan, kontak (opsional), informasi tambahan (opsional), foto (opsional), koordinat (opsional), status | Form Tambah Posyandu | M |
| FR-ADM-007 | Pilihan kota bergantung pada provinsi, kecamatan pada kota, dan kelurahan pada kecamatan; backend menolak kombinasi wilayah yang tidak valid | Form Tambah Posyandu | M |
| FR-ADM-008 | Admin dapat melihat detail dan mengubah data Posyandu | Data Posyandu (aksi lihat/ubah) | M |
| FR-ADM-009 | Admin dapat menonaktifkan/mengaktifkan Posyandu | Data Posyandu (Status) | M |
| FR-ADM-010 | Admin dapat menghapus Posyandu hanya bila tidak memiliki Kader, jadwal, dan layanan; bila masih memiliki data, sistem menolak dan menyarankan menonaktifkan | Data Posyandu (aksi hapus) | M |
| FR-ADM-011 | Admin dapat melihat daftar Kader (nama, sejak, email, Posyandu penugasan, status) dengan pencarian nama, filter Posyandu dan status akun, serta paginasi | Admin — Data Kader | M |
| FR-ADM-012 | Admin dapat membuat akun Kader: nama lengkap, email, password awal, Posyandu penugasan, status akun | Form Tambah Kader | M |
| FR-ADM-013 | Admin dapat mengubah data Kader termasuk memindahkan penugasan Posyandu dan mengganti password | Form Tambah Kader (catatan "memindahkan penugasan") | M |
| FR-ADM-014 | Admin dapat menonaktifkan dan mengaktifkan kembali akun Kader | Form Tambah Kader (Status akun) | M |
| FR-ADM-015 | Admin dapat menghapus akun Kader; jadwal dan layanan yang pernah dibuatnya tetap ada | Data Kader (aksi hapus) | S |
| FR-ADM-016 | Admin dapat melihat daftar jadwal seluruh Posyandu (tanggal, kegiatan, Posyandu, jam, lokasi, status, publikasi) dengan pencarian kegiatan atau Posyandu, filter Posyandu, bulan, status, dan paginasi | Admin — Jadwal Posyandu | M |
| FR-ADM-017 | Admin dapat menambah, melihat, mengubah, dan menghapus jadwal Posyandu mana pun | Admin — Jadwal Posyandu | M |
| FR-ADM-018 | Admin dapat melihat daftar layanan (nama, deskripsi, Posyandu, kategori, status) dengan pencarian, filter Posyandu dan kategori, serta paginasi | Admin — Informasi Layanan | M |
| FR-ADM-019 | Admin dapat menambah, melihat, mengubah, dan menghapus layanan Posyandu mana pun | Admin — Informasi Layanan | M |
| FR-ADM-020 | Admin dapat melihat daftar artikel (judul, tanggal diperbarui, kategori, tanggal publikasi, status) dengan pencarian judul, filter kategori dan status, serta paginasi | Admin — Artikel Edukasi | M |
| FR-ADM-021 | Admin dapat menulis artikel: judul, ringkasan (≤ 220 karakter), konten (rich text: H2, paragraf, tebal, miring, daftar, kutipan, tautan), sumber rujukan (satu per baris), tanggal publikasi, kategori, thumbnail (ilustrasi bawaan atau unggah JPG/PNG) | Admin — Tulis Artikel | M |
| FR-ADM-022 | Artikel baru disimpan sebagai Draft; Admin dapat langsung menerbitkan (Terbitkan) | Admin — Tulis Artikel | M |
| FR-ADM-023 | Admin dapat menerbitkan (publish) dan menarik kembali (unpublish) artikel | Admin — Tulis Artikel (status publikasi) | M |
| FR-ADM-024 | Admin dapat mengubah dan menghapus artikel | Admin — Artikel Edukasi | M |
| FR-ADM-025 | Admin dapat memperbarui nama, email, dan foto profil miliknya | Admin — Pengaturan Akun | M |
| FR-ADM-026 | Admin dapat mengubah password dengan memasukkan password saat ini, password baru, dan konfirmasi | Admin — Pengaturan Akun | M |
| FR-ADM-027 | Halaman akun menampilkan peran, hak akses, status, aktif sejak, dan login terakhir | Admin — Pengaturan Akun | M |

## 4. Kader

| ID | Kebutuhan | Figma | Prioritas |
|---|---|---|---|
| FR-KAD-001 | Dashboard Kader menampilkan identitas Posyandu penugasan (nama, lokasi kegiatan, kelurahan, kecamatan) dan kegiatan berikutnya | Kader — Dashboard | M |
| FR-KAD-002 | Dashboard Kader menampilkan total jadwal, jumlah jadwal mendatang (dan berapa yang masih draf), total layanan (dan berapa yang aktif) | Kader — Dashboard | M |
| FR-KAD-003 | Dashboard Kader menampilkan jadwal mendatang Posyandu sendiri dan aktivitas terakhir di Posyandu sendiri | Kader — Dashboard | M |
| FR-KAD-004 | Kader dapat melihat daftar jadwal Posyandu sendiri dengan pencarian, filter bulan dan status, serta paginasi | Kader — Jadwal Posyandu | M |
| FR-KAD-005 | Kader dapat menambah jadwal; Posyandu terisi otomatis dari akun dan tidak dapat dipilih; lokasi kegiatan terisi otomatis dari data Posyandu dan dapat diubah | Kader — Form Tambah Jadwal | M |
| FR-KAD-006 | Kader dapat melihat detail dan mengubah jadwal Posyandu sendiri, termasuk mengubah status menjadi Selesai atau Dibatalkan | Kader — Jadwal Posyandu | M |
| FR-KAD-007 | Kader tidak dapat menghapus jadwal | Kader — Jadwal Posyandu (banner kunci) | M |
| FR-KAD-008 | Kader dapat melihat daftar layanan Posyandu sendiri dengan pencarian, filter kategori, dan paginasi | Kader — Informasi Layanan | M |
| FR-KAD-009 | Kader dapat menambah, melihat, dan mengubah layanan Posyandu sendiri, termasuk menonaktifkannya | Kader — Informasi Layanan | M |
| FR-KAD-010 | Kader tidak dapat menghapus layanan | Kader — Informasi Layanan (banner kunci) | M |
| FR-KAD-011 | Kader dapat memperbarui nama dan foto profil; email dan Posyandu penugasan ditampilkan read-only | Kader — Profil | M |
| FR-KAD-012 | Kader dapat mengubah password sendiri | Kader — Profil | M |
| FR-KAD-013 | Kader tidak dapat mengakses data Posyandu lain, akun Kader lain, manajemen Posyandu, ataupun artikel, termasuk melalui URL langsung dan manipulasi parameter | — | M |

## 5. Sistem

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-SYS-001 | Sistem mencatat aktivitas pengelolaan (tambah/ubah/hapus/terbit/tarik/nonaktifkan/pindah tugas) beserta pelaku, peran, Posyandu terkait, dan waktu | M |
| FR-SYS-002 | Sistem menghasilkan slug unik untuk Posyandu dan artikel | M |
| FR-SYS-003 | Sistem menyediakan seeder data demonstrasi (Posyandu Melati, Mawar, Anggrek, dan lainnya) beserta akun demo Admin dan Kader yang kredensialnya dibaca dari environment | M |
| FR-SYS-004 | Sistem membersihkan HTML konten artikel dengan allowlist sebelum disimpan | M |
