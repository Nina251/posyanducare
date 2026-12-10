# UI-to-Database Mapping — PosyanduCare

Setiap field/kolom yang terlihat di frame Figma dipetakan ke tabel.kolom atau ke nilai turunan.

## Admin — Form Tambah Posyandu

| Label Figma | Wajib | Tabel.kolom | Validasi |
|---|---|---|---|
| Nama Posyandu | ✔ | posyandus.name | string ≤150, unique |
| Deskripsi | ✔ | posyandus.description | string ≤2000 |
| Provinsi | ✔ | posyandus.province | ada di config regions |
| Kota/Kabupaten | ✔ | posyandus.city | anak dari provinsi |
| Kecamatan | ✔ | posyandus.district | anak dari kota |
| Kelurahan | ✔ | posyandus.village | anak dari kecamatan |
| Alamat lengkap | ✔ | posyandus.address | string ≤255 |
| Lokasi kegiatan | ✔ | posyandus.activity_location | string ≤150 |
| Kontak (opsional) | – | posyandus.contact_email | email ≤150 |
| Informasi tambahan (opsional) | – | posyandus.additional_info | string ≤2000 |
| *(asumsi A-01)* Foto | – | posyandus.photo_path | image jpg/png ≤2 MB |
| *(asumsi A-01)* Status | ✔ | posyandus.is_active | boolean |
| *(asumsi A-01)* Koordinat | – | posyandus.latitude, longitude | numeric -90..90 / -180..180 |

## Admin — Data Posyandu (tabel)

| Kolom | Sumber |
|---|---|
| Nama Posyandu / Kota Malang | posyandus.name / posyandus.city |
| Kecamatan, Kelurahan, Alamat | posyandus.district, village, address |
| Jumlah kader | COUNT users (kader) per posyandu (`withCount`) |
| Status | posyandus.is_active |
| Filter Wilayah / Status / Cari nama | city / is_active / name LIKE |
| Sidebar "Akses global · 16 Posyandu" | COUNT posyandus |

## Admin — Form Tambah Kader & Data Kader

| Label | Wajib | Tabel.kolom | Catatan |
|---|---|---|---|
| Nama lengkap | ✔ | users.name | ≤100 |
| Email | ✔ | users.email | unique |
| Password awal | ✔ (create) | users.password | hash; opsional saat edit |
| Posyandu penugasan | ✔ | users.posyandu_id | exists posyandus |
| Status akun | ✔ | users.is_active | Aktif/Nonaktif |
| — (ditetapkan server) | | users.role = 'kader' | tidak dari input |
| Inisial avatar, "Sejak 2 Mar 2024" | | users.name, users.created_at | |
| Posyandu penugasan (tabel) | | posyandus.name via relasi | |
| Filter Posyandu / Status akun | | posyandu_id / is_active | |

## Admin & Kader — Jadwal (form + tabel)

| Label | Wajib | Tabel.kolom | Catatan |
|---|---|---|---|
| Posyandu (Admin memilih; Kader terkunci) | ✔ | schedules.posyandu_id | Kader: dari users.posyandu_id |
| Nama kegiatan | ✔ | schedules.title | ≤150 |
| Tanggal | ✔ | schedules.date | date |
| Jam mulai / Jam selesai | ✔ | schedules.start_time / end_time | H:i, selesai > mulai |
| Lokasi kegiatan | ✔ | schedules.location | default posyandus.activity_location |
| Deskripsi | ✔ | schedules.description | |
| Status kegiatan | ✔ | schedules.status | Akan Datang/Selesai/Dibatalkan |
| Status publikasi | ✔ | schedules.publication_status | Draf/Terbit |
| Tabel: Tanggal (angka, hari, bulan) | | schedules.date | |
| Tabel: Kegiatan + nama Posyandu | | title + posyandus.name | |
| Tabel: Jam "08:00–11:00 WIB" | | start_time–end_time | |
| Filter Cari kegiatan atau Posyandu / Posyandu / Tanggal (bulan) / Status | | title, posyandus.name LIKE / posyandu_id / YEAR-MONTH(date) / status | |

## Admin & Kader — Informasi Layanan

| Label | Tabel.kolom |
|---|---|
| Layanan (nama + deskripsi terpotong) | services.name, services.description |
| Ikon | turunan services.category |
| Posyandu | services.posyandu_id → posyandus.name |
| Kategori | services.category |
| Status Aktif | services.is_active |
| Persiapan (kartu publik) | services.preparation |
| Filter Posyandu / Kategori / Cari | posyandu_id / category / name LIKE |

## Admin — Tulis Artikel & Artikel Edukasi

| Label | Wajib | Tabel.kolom |
|---|---|---|
| Judul | ✔ | articles.title (+ slug otomatis) |
| Ringkasan (0/220) | ✔ | articles.excerpt |
| Konten artikel (rich text) | ✔ | articles.content (HTML tersanitasi) |
| Sumber referensi | ✔ | articles.sources |
| Status publikasi Draft/Published | ✔ | articles.status |
| Tanggal publikasi | ✔ | articles.published_at |
| Kategori | ✔ | articles.category |
| Thumbnail ilustrasi / unggah | – | articles.thumbnail_preset / thumbnail_path |
| Tabel: Diperbarui | | articles.updated_at |
| "Admin Dinkes" (penulis) | | articles.author_id → users.name |

## Pengaturan Akun (Admin) & Profil (Kader)

| Label | Tabel.kolom | Admin | Kader |
|---|---|---|---|
| Foto profil | users.avatar_path | ubah | ubah |
| Nama | users.name | ubah | ubah |
| Email | users.email | ubah | read-only |
| Posyandu tempat bertugas | users.posyandu_id → posyandus | — | read-only |
| Password saat ini / baru / ulangi | users.password | ubah | ubah |
| Peran | users.role | tampil | tampil |
| Hak akses | turunan role (+ nama Posyandu) | tampil | tampil |
| Status | users.is_active | tampil | tampil |
| Aktif sejak | users.created_at | tampil | tampil |
| Login terakhir | users.last_login_at | tampil | tampil |

## Dashboard Admin

| Elemen | Query |
|---|---|
| Total Posyandu 16 · 15 aktif · 1 nonaktif | COUNT posyandus GROUP BY is_active |
| Total Kader 14 · 13 akun aktif | COUNT users role=kader, + is_active |
| Total Jadwal 24 · 16 akan datang | COUNT schedules, + status=akan_datang AND date ≥ today |
| Total Artikel 8 · 7 terbit · 1 draf | COUNT articles GROUP BY status |
| "Ada 6 kegiatan dalam tujuh hari ke depan" | COUNT schedules date BETWEEN today AND today+6, status akan_datang |
| Jumlah Posyandu per kecamatan per kota | COUNT posyandus aktif GROUP BY city, district |
| Jadwal mendatang | schedules date ≥ today ORDER BY date, start_time LIMIT 5 + posyandus.name |
| Aktivitas pengelolaan terbaru | activity_logs ORDER BY created_at DESC LIMIT 6 |
| Email, Peran, Login terakhir | users.email, role, last_login_at |

## Dashboard Kader

| Elemen | Query (semua `WHERE posyandu_id = user.posyandu_id`) |
|---|---|
| Posyandu tempat bertugas (nama, lokasi, kel., kec.) | posyandus |
| Kegiatan berikutnya | schedules date ≥ today, status akan_datang, ORDER BY date LIMIT 1 |
| Total jadwal | COUNT schedules |
| Jadwal mendatang · N masih draf | COUNT date ≥ today & akan_datang; + publication_status=draft |
| Total layanan · N aktif | COUNT services; + is_active |
| Aktivitas terakhir | activity_logs WHERE posyandu_id ORDER BY created_at DESC LIMIT 5 |

## Situs publik

| Halaman | Elemen | Sumber |
|---|---|---|
| Cari Posyandu | kartu: nama, alamat, kec., kota, jadwal berikutnya, chip kecamatan | posyandus + subquery jadwal terbit berikutnya |
| Cari Posyandu | "16 Posyandu ditemukan" | COUNT hasil filter |
| Cari — Peta | penanda | posyandus.latitude/longitude |
| Detail Posyandu | judul, wilayah, AKTIF, foto, jadwal berikutnya, deskripsi, lokasi, alamat, wilayah, kontak, info tambahan | posyandus.* |
| Detail Posyandu | Jadwal kegiatan / Kegiatan sebelumnya | schedules terbit, date ≥ today / < today |
| Detail Posyandu | Layanan di Posyandu ini | services aktif |
| Detail Posyandu | "Alur kegiatan di hari Posyandu" (5 meja) | Konten statis (bukan data) |
| Jadwal (daftar/kalender) | tanggal, kegiatan, Posyandu, jam, lokasi + kelurahan, status | schedules + posyandus |
| Layanan | kartu dikelompokkan, "Tersedia di N Posyandu: …" | services aktif GROUP BY category, name |
| Edukasi | unggulan, kartu, kategori, tanggal | articles published |
| Artikel | judul, ringkasan, kategori, Terbit, Diperbarui, konten, sumber rujukan, "Konten terakhir ditinjau" (updated_at), artikel terkait | articles |
| Checklist | 11 item, 4 kelompok | Statis + localStorage |
| Footer kontak | halo@posyanducare.example | Konfigurasi aplikasi (`config/posyanducare.php`) |
