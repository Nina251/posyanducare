# Entity Analysis — PosyanduCare

## 1. Kandidat entitas dan keputusan

| Kandidat | Keputusan | Alasan |
|---|---|---|
| `users` | **Dibuat** | Admin & Kader login dengan email/password; satu tabel dengan kolom `role` karena atribut identik (nama, email, password, foto, status, login terakhir). Kader membawa `posyandu_id` |
| `posyandus` | **Dibuat** | Entitas inti multi-Posyandu (profil, wilayah, lokasi, kontak, foto, status) |
| `schedules` | **Dibuat** | Jadwal kegiatan per Posyandu (Figma Jadwal, Form Tambah Jadwal) |
| `services` | **Dibuat** | Layanan per Posyandu (Figma Informasi Layanan: "Setiap layanan terikat ke satu Posyandu") |
| `articles` | **Dibuat** | Artikel edukasi umum (Figma Artikel Edukasi, Tulis Artikel) |
| `activity_logs` | **Dibuat** | Manfaat jelas: Dashboard Admin "Aktivitas pengelolaan terbaru" dan Dashboard Kader "Aktivitas terakhir" menampilkan pelaku, aksi, subjek, Posyandu, waktu |
| `schedule_services` (M:N) | **Tidak dibuat** | Form Tambah Jadwal dan tabel jadwal tidak memiliki field pemilihan layanan; nama kegiatan bersifat teks bebas ("Vitamin A & Penimbangan"). Menambah pivot tanpa UI akan menghasilkan data yang tidak pernah terisi. Dapat ditambahkan kemudian tanpa mengubah tabel lain |
| `regions` (provinsi/kota/kecamatan/kelurahan) | **Tidak dibuat sebagai tabel** | Data referensi kecil, statis, dan hanya dipakai untuk validasi & dropdown. Disimpan di `config/regions.php`; Posyandu menyimpan nama wilayah (lihat `normalization.md` §4) |
| `categories` (layanan/artikel) | **Tidak dibuat** | Daftar kategori tetap pada desain (6 layanan, 4 artikel), tanpa UI pengelolaan kategori. Diimplementasikan sebagai PHP backed enum + kolom ENUM |
| `roles` / `permissions` | **Tidak dibuat** | Hanya dua peran tetap; matriks akses statis (Policy) |
| `checklists` | **Tidak dibuat** | Checklist disimpan di localStorage peramban (Figma: "Tersimpan di ponsel ini saja, tanpa login") |
| `password_reset_tokens` | **Tidak dibuat** | Tidak ada fitur lupa password |
| `sessions`, `cache`, `cache_locks` | Dibuat (infrastruktur Laravel) | Driver session & cache `database`; dipakai juga oleh rate limiter login. Bukan entitas bisnis |

## 2. Entitas final dan atributnya (ringkas)

| Entitas | Atribut bisnis | Sumber Figma |
|---|---|---|
| **User** | name, email, password, role, posyandu_id, is_active, avatar_path, last_login_at, created_at ("Sejak"/"Aktif sejak") | Form Tambah Kader, Data Kader, Pengaturan Akun, Profil |
| **Posyandu** | name, slug, description, province, city, district, village, address, activity_location, contact_email, additional_info, photo_path, latitude, longitude, is_active | Form Tambah Posyandu, Data Posyandu, Detail Posyandu, Cari — Peta |
| **Schedule** | posyandu_id, title, date, start_time, end_time, location, description, status, publication_status, created_by, updated_by | Form Tambah Jadwal, tabel jadwal Admin/Kader, Jadwal publik |
| **Service** | posyandu_id, name, category, description, preparation, is_active, created_by, updated_by | Informasi Layanan Admin/Kader, Layanan publik |
| **Article** | author_id, title, slug, excerpt, content, sources, category, thumbnail_preset, thumbnail_path, status, published_at, updated_at ("Diperbarui") | Tulis Artikel, Artikel Edukasi, Edukasi, Artikel |
| **ActivityLog** | user_id, actor_name, actor_role, posyandu_id, action, subject_type, subject_id, description, created_at | Dashboard Admin & Kader |

## 3. Atribut turunan (tidak disimpan)

| Nilai di UI | Diturunkan dari |
|---|---|
| Jumlah kader per Posyandu | `COUNT(users WHERE role='kader' AND posyandu_id = ?)` |
| Jadwal berikutnya pada kartu Posyandu | `MIN(date)` jadwal terbit dengan `date ≥ today`, status akan_datang |
| Hari (Senin, Selasa…) | `schedules.date` |
| "Tersedia di N Posyandu" | `COUNT(DISTINCT posyandu_id)` per (category, name) |
| "0 kata · sekitar 1 menit membaca" | Hitung kata dari `articles.content` |
| Inisial avatar (SW, AD) | `users.name` |
| Ikon layanan | `services.category` |
| Statistik per kecamatan | `GROUP BY city, district` |
