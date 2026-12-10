# Use Case Description — PosyanduCare

Format: aktor, prasyarat, alur utama, alur alternatif/eksepsi, pascakondisi, aturan terkait.

---

## UC-02 Mencari & memfilter Posyandu
- **Aktor:** Pengunjung
- **Prasyarat:** —
- **Alur utama:**
  1. Pengunjung membuka "Cari Posyandu".
  2. Sistem menampilkan Posyandu aktif (9 per halaman) beserta jadwal terbit berikutnya.
  3. Pengunjung mengetik nama dan/atau memilih wilayah, kecamatan, kelurahan.
  4. Sistem menampilkan hasil sesuai filter dan jumlah hasil.
- **Alternatif:** 4a. Tidak ada hasil → sistem menampilkan keadaan kosong. 3a. Pengunjung memilih "Peta" → sistem menampilkan Posyandu yang memiliki koordinat.
- **Pascakondisi:** Tidak ada perubahan data.
- **Aturan:** BR-002.

## UC-03 Melihat detail Posyandu
- **Aktor:** Pengunjung
- **Alur utama:** 1. Pengunjung memilih "Lihat Detail". 2. Sistem menampilkan profil, jadwal mendatang, kegiatan sebelumnya, dan layanan aktif.
- **Eksepsi:** Posyandu nonaktif atau slug tidak ada → 404.
- **Aturan:** BR-002, BR-018, BR-022.

## UC-04 Melihat jadwal & kalender
- **Aktor:** Pengunjung
- **Alur utama:** 1. Pengunjung membuka "Jadwal" (default bulan berjalan). 2. Sistem menampilkan jadwal terbit dari Posyandu aktif pada bulan tersebut. 3. Pengunjung memfilter berdasarkan kata kunci, wilayah, bulan, Posyandu, status. 4. Pengunjung beralih ke "Kalender" → sistem menampilkan grid bulan dan jumlah kegiatan per tanggal.
- **Aturan:** BR-002, BR-018.

## UC-05 Melihat layanan
- **Alur utama:** Sistem mengelompokkan layanan aktif dari Posyandu aktif berdasarkan (kategori, nama), menampilkan deskripsi, persiapan, jumlah Posyandu penyedia, dan nama Posyandu. Pengunjung dapat mencari dan memfilter berdasarkan Posyandu/kategori.
- **Aturan:** BR-002, BR-022.

## UC-06 Membaca artikel
- **Alur utama:** 1. Pengunjung membuka "Edukasi". 2. Sistem menampilkan artikel unggulan (terbit terbaru) dan daftar artikel Published. 3. Pengunjung memfilter kategori atau mencari. 4. Pengunjung membuka artikel → sistem menampilkan konten, sumber, dan 3 artikel terkait.
- **Eksepsi:** Artikel draft/terjadwal dibuka lewat URL → 404.
- **Aturan:** BR-015, BR-028.

## UC-07 Checklist kunjungan
- **Alur utama:** Pengunjung mencentang item; peramban menyimpan status ke localStorage; tombol reset menghapus status. Server tidak menerima data apa pun.

---

## UC-08 Login
- **Aktor:** Admin, Kader
- **Prasyarat:** Akun dibuat (Admin via seeder, Kader via Admin).
- **Alur utama:**
  1. Pengguna membuka `/login` dan mengisi email & password.
  2. Sistem memvalidasi format input.
  3. Sistem memeriksa rate limit, kredensial, status aktif, dan (untuk Kader) keberadaan Posyandu.
  4. Sistem meregenerasi session, menyimpan `last_login_at`, dan mengarahkan ke dashboard sesuai peran.
- **Eksepsi:** 3a. Kredensial salah → pesan "Email atau password tidak sesuai." 3b. Akun nonaktif → "Akun Anda nonaktif. Hubungi Admin." 3c. Lebih dari 5 percobaan/menit → pesan tunggu.
- **Aturan:** BR-003, BR-016.

## UC-09 Logout
- **Alur utama:** Pengguna menekan Logout (POST + CSRF) → sistem logout, invalidasi session, regenerasi token, arahkan ke beranda.

---

## UC-10 Dashboard Admin
- **Alur utama:** Sistem menghitung (dari database) total Posyandu aktif/nonaktif, Kader aktif/total, jadwal total/akan datang, artikel terbit/draf, jumlah kegiatan 7 hari ke depan, Posyandu per kecamatan per kota, 5 jadwal mendatang, dan 6 aktivitas terbaru.

## UC-11 Kelola Posyandu
- **Aktor:** Admin
- **Alur utama (tambah):** 1. Admin menekan "Tambah Posyandu". 2. Mengisi form. 3. Sistem memvalidasi (nama unik, wilayah valid, email kontak valid, foto JPG/PNG ≤ 2 MB). 4. Sistem membuat slug, menyimpan, mencatat log. 5. Sistem kembali ke daftar dengan pesan sukses.
- **Alur ubah:** sama, dengan data terisi.
- **Alur nonaktifkan:** Admin mengubah status menjadi Nonaktif → Posyandu hilang dari situs publik; data tetap ada.
- **Alur hapus:** Admin menekan hapus dan mengonfirmasi → sistem memeriksa relasi. Bila kosong, data dihapus. Bila masih ada Kader/jadwal/layanan, sistem menolak: "Posyandu masih memiliki kader, jadwal, atau layanan. Nonaktifkan saja."
- **Aturan:** BR-020, BR-024, BR-030.

## UC-12 Kelola Kader & penugasan
- **Aktor:** Admin
- **Alur utama (tambah):** Admin mengisi nama, email, password awal, Posyandu, status → sistem memvalidasi (email unik, password sesuai BR-026, Posyandu ada) → menyimpan dengan `role = kader` (ditetapkan server) → log.
- **Alur pindah tugas:** Admin mengubah Posyandu penugasan → sistem menyimpan dan mencatat log "memindahkan penugasan ... ke ...". Kader langsung hanya melihat Posyandu baru pada request berikutnya.
- **Alur nonaktifkan:** status → Nonaktif; Kader tidak dapat login dan session aktifnya dikeluarkan.
- **Alur hapus:** akun dihapus; jadwal/layanan tetap ada (BR-021).
- **Eksepsi:** ID pada URL bukan Kader (mis. Admin) → 404.

## UC-13 / UC-18 Kelola jadwal
- **Aktor:** Admin (UC-13), Kader (UC-18)
- **Alur utama (tambah):**
  1. Pengguna menekan "Tambah Jadwal".
  2. Admin memilih Posyandu; Kader melihat Posyandunya terkunci dan lokasi terisi otomatis.
  3. Pengguna mengisi nama kegiatan, tanggal, jam mulai, jam selesai, lokasi, deskripsi, status kegiatan, status publikasi.
  4. Sistem memvalidasi (jam selesai > jam mulai, nilai status valid).
  5. Sistem menetapkan `posyandu_id` (Kader: dari akun), `created_by`, menyimpan, mencatat log.
- **Alur ubah:** sama; Kader hanya dapat membuka jadwal dengan `posyandu_id` miliknya.
- **Alur hapus:** hanya Admin.
- **Eksepsi:** Kader membuka/mengubah jadwal Posyandu lain → 403. Kader mengirim `DELETE` → 403/405. Kader menyisipkan `posyandu_id` lain di form → diabaikan.
- **Aturan:** BR-006, BR-007, BR-017..019.

## UC-14 / UC-19 Kelola layanan
- Sama dengan UC-13/UC-18 untuk entitas layanan: nama, kategori, deskripsi, persiapan, status aktif. Duplikat nama dalam satu Posyandu ditolak (BR-023). Kader tidak dapat menghapus (BR-008).

## UC-15 Kelola artikel
- **Aktor:** Admin
- **Alur utama:** 1. Admin menulis judul, ringkasan, konten, sumber, tanggal publikasi, kategori, thumbnail. 2. "Simpan draf" → status draft. 3. "Terbitkan" → status published. 4. Sistem membersihkan HTML konten, membuat slug unik, menyimpan `author_id` = Admin login, mencatat log.
- **Alur unpublish:** Admin menarik artikel → status draft → artikel hilang dari publik.
- **Alur hapus:** Admin mengonfirmasi → artikel dan berkas thumbnail unggahan dihapus.
- **Aturan:** BR-012, BR-027..029.

## UC-16 Kelola profil & password
- **Alur profil:** Admin mengubah nama, email, foto. Kader mengubah nama dan foto; email dan Posyandu read-only.
- **Alur password:** pengguna mengisi password saat ini, password baru, konfirmasi → sistem memverifikasi password saat ini dan aturan BR-026 → menyimpan hash baru dan meregenerasi session.
- **Eksepsi:** password saat ini salah → pesan galat.

## UC-17 Dashboard Kader
- **Alur utama:** Sistem menampilkan identitas Posyandu penugasan, kegiatan berikutnya, total jadwal, jadwal mendatang & draf, total layanan & aktif, daftar jadwal mendatang, dan aktivitas terakhir di Posyandu tersebut, semuanya di-scope `posyandu_id` akun.

## UC-20 Catat log aktivitas
- **Aktor:** Sistem
- **Pemicu:** setiap operasi tulis pada Posyandu, Kader, jadwal, layanan, dan artikel.
- **Data:** pelaku, nama & peran pelaku (snapshot), Posyandu terkait, aksi, jenis & ID subjek, deskripsi, waktu.
