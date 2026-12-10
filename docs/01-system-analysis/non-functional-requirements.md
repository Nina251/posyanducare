# Non-Functional Requirements — PosyanduCare

| ID | Kategori | Kebutuhan | Cara verifikasi |
|---|---|---|---|
| NFR-SEC-001 | Keamanan | Password disimpan dengan hash bcrypt (Laravel `hashed` cast); tidak pernah plaintext | Unit/feature test memeriksa kolom `password` ≠ input dan `Hash::check` |
| NFR-SEC-002 | Keamanan | Seluruh form state-changing dilindungi token CSRF | Feature test request tanpa token → 419 |
| NFR-SEC-003 | Keamanan | Otorisasi diterapkan di backend (middleware peran + Policy + scoping query), tidak bergantung pada tampilan | Feature test akses URL langsung |
| NFR-SEC-004 | Keamanan | `posyandu_id` untuk Kader selalu diambil dari akun login; nilai dari request diabaikan | Feature test manipulasi `posyandu_id` |
| NFR-SEC-005 | Keamanan | Query memakai Eloquent/Query Builder dengan parameter binding; tidak ada SQL mentah yang menggabungkan input | Code review + test input `' OR 1=1 --` |
| NFR-SEC-006 | Keamanan | Output Blade di-escape (`{{ }}`); konten artikel HTML dibersihkan dengan allowlist sebelum disimpan | Unit test sanitizer, feature test `<script>` |
| NFR-SEC-007 | Keamanan | Model memakai `$fillable` eksplisit; kolom sensitif (`role`, `posyandu_id`, `is_active`, `author_id`, `created_by`) tidak diisi dari input mentah | Feature test mass assignment |
| NFR-SEC-008 | Keamanan | Login dibatasi 5 percobaan per menit per email+IP | Feature test percobaan ke-6 ditolak |
| NFR-SEC-009 | Keamanan | Session diregenerasi saat login; diinvalidasi saat logout | Feature test |
| NFR-SEC-010 | Keamanan | Unggahan berkas hanya JPG/PNG, ukuran maks 1 MB (foto profil) dan 2 MB (foto Posyandu, thumbnail), disimpan dengan nama acak | Validasi Form Request |
| NFR-SEC-011 | Keamanan | Kredensial akun demo dibaca dari `.env`, tidak ditulis di repository | Review `.env.example` |
| NFR-PERF-001 | Kinerja | Seluruh daftar dipaginasi (publik 9–12/halaman, admin 8–10/halaman) | Feature test |
| NFR-PERF-002 | Kinerja | Kolom filter/pencarian utama diberi index; relasi di-eager-load untuk menghindari N+1 | Review migration & repository |
| NFR-PERF-003 | Kinerja | Halaman publik merespons < 500 ms pada data demonstrasi di mesin pengembangan | Uji manual |
| NFR-MAIN-001 | Maintainability | Pola Controller → Service → Repository → Model; controller tipis | Review struktur |
| NFR-MAIN-002 | Maintainability | Nilai enumerasi (peran, status, kategori) didefinisikan satu kali sebagai PHP backed enum | Review `app/Enums` |
| NFR-MAIN-003 | Maintainability | Kode mengikuti PSR-12 (Laravel Pint) | `vendor/bin/pint --test` |
| NFR-USE-001 | Usability | Bahasa antarmuka dan pesan validasi Bahasa Indonesia | Feature test pesan |
| NFR-USE-002 | Usability | Zona waktu `Asia/Jakarta` (WIB) untuk tanggal/jam jadwal | Konfigurasi `config/app.php` |
| NFR-COMP-001 | Kompatibilitas | PHP 8.4, Laravel 13, MySQL 8.4 (Laragon); pengujian dapat berjalan di SQLite in-memory | Menjalankan migrasi di kedua driver |
| NFR-DATA-001 | Integritas | Foreign key dengan aturan delete eksplisit; tidak ada data orphan | Test FK & orphan check |
| NFR-DATA-002 | Integritas | Akun Kader wajib punya `posyandu_id`; Admin tidak punya (CHECK constraint di MySQL + validasi aplikasi) | Test |
| NFR-PRIV-001 | Privasi | Tidak menyimpan data kesehatan anak; checklist hanya di peramban | Review skema |
| NFR-TEST-001 | Testability | Feature & unit test mencakup autentikasi, otorisasi, CRUD, data publik, keamanan; semua lulus sebelum dinyatakan selesai | `phpunit` |
