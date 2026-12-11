# PROJECT_PROGRESS — PosyanduCare

Terakhir diperbarui: 2026-12-11

| Phase | Status | Bukti |
|---|---|---|
| 1. System Analysis | Selesai | `docs/01-system-analysis` (10 dokumen) |
| 2. Database Design | Selesai | `docs/02-database-design` (8 dokumen, ERD Mermaid) |
| 3. Project Init | Selesai | Laravel 13.46 + PHP 8.4.12 Laragon, MySQL 8.4.3 |
| 4. DB Implementation | Selesai | 7 migrasi, factories, seeder idempoten; FK/UNIQUE/CHECK diverifikasi di MySQL — commit `b1fc9da` |
| 5. Auth & Authorization | Selesai | Login/logout, rate limit, middleware `active`/`role`, 5 Policy |
| 6. Backend CRUD | Selesai | Posyandu, Kader, Jadwal, Layanan, Artikel, Profil |
| 7. Public Data Controllers | Selesai | Beranda, Cari Posyandu, detail, jadwal + kalender, layanan, edukasi, checklist |
| 8. Dashboard Data Logic | Selesai | DashboardService Admin & Kader, angka dari database |
| 9. Testing & Debugging | Selesai | 87 test / 465 assertion lulus; uji HTTP manual; Pint — commit `b8e5af4` |
| 10. Completion Report | Selesai | `docs/04-backend-documentation`, README |
| 11. Analisis desain Figma | Selesai | 30 frame diperiksa; `docs/05-frontend-design/figma-design-reference.md` |
| 12. FE — Foundation | Selesai | Bootstrap 5.3 + Sass token `--pc-*`, Archivo (fontsource), ikon Lucide lokal, Chart.js, Leaflet via Vite; Tailwind dilepas |
| 13. FE — Website publik | Selesai | Beranda, Cari Posyandu (daftar + peta Leaflet), detail, Jadwal (daftar + kalender), Layanan, Edukasi + artikel, Checklist (localStorage), Login; dicek visual vs Figma pada 1440px |
| 14. FE — Dashboard Admin | Selesai | Layout panel (sidebar, topbar), dashboard (sapaan, 4 statistik, grafik Chart.js per kecamatan, jadwal mendatang, aktivitas), CRUD Posyandu/Kader/Jadwal/Layanan/Artikel dengan laci form, editor artikel, Pengaturan Akun; diuji Playwright (validasi, wilayah bertingkat, tambah/ubah/hapus) |
| 15. FE — Dashboard Kader | Selesai | Dashboard (sapaan, kegiatan berikutnya, panel Posyandu bertugas, 3 statistik, jadwal mendatang, aksi cepat, aktivitas), Jadwal & Layanan dengan callout gembok dan tanpa aksi hapus, form dengan Posyandu terkunci + lokasi otomatis, Profil (email read-only); diuji Playwright: 0 tombol hapus, Posyandu lain & area Admin 403 |
| 16. FE — Responsive, keamanan, uji akhir | Selesai | Halaman error 403/404/419/429/500/503 (pola empty-state), tombol navbar "Dashboard" saat sudah login; perbaikan mobile 390px (beranda, judul halaman, tabel scroll, sidebar overlay); keamanan: `{!! !!}` hanya untuk konten artikel tersanitasi (tips checklist kini di-escape), semua form POST ber-`@csrf`, tanpa inline JS; 87 test / 465 assertion lulus |

## Keputusan frontend
- Peta: Leaflet + tile OpenStreetMap, pin dari koordinat yang dicatat Admin (label jujur di peta).
- Grafik: Chart.js bar horizontal. Editor artikel: contenteditable ringan tanpa dependensi, disanitasi di backend.
- Mode demo: `POSYANDUCARE_DEMO` (default `false`) menampilkan label "Data demonstrasi" dan email demo — password tidak pernah ditampilkan.
- Foto kegiatan: Wikimedia Commons CC BY-SA 4.0 (`public/images/CREDITS.md`).
- Teks empty state Cari Posyandu mengikuti desain ("Posyandu tidak ditemukan"); assertion test disesuaikan.
- `tests/TestCase` memanggil `withoutVite()` agar test tidak bergantung pada hasil build.

## Data seed (database dev)
8 Posyandu (1 nonaktif), 9 user (1 Admin, 8 Kader; 1 nonaktif), 27 jadwal (1 draf, 1 dibatalkan), 22 layanan, 8 artikel (7 terbit, 1 draf).

## Catatan environment
- Port 3307 kini dipakai MariaDB XAMPP (bukan milik proyek). Selama sesi ini Laragon MySQL dijalankan di port 3308 dan server dev memakai `DB_PORT=3308` sebagai variabel lingkungan (`.env` tidak diubah).

## Belum dikerjakan / keterbatasan
- View sementara `resources/views/backend-testing` tidak lagi dipakai controller (dibiarkan, tidak dihapus).
- Pesan validasi Bahasa Indonesia: `lang/id/validation.php`.
- Frame Figma berupa bitmap datar; token resmi hanya dari frame Fondasi.
- Lupa password tidak dibuat (reset dilakukan Admin).
- Belum push ke GitHub (menunggu persetujuan).

## Langkah berikutnya
1. Review oleh pengguna, lalu persetujuan push ke GitHub.
2. Opsional: jadikan skenario Playwright sebagai test browser otomatis.
3. Opsional: bersihkan entri `activity_logs` dari sesi uji Playwright di database dev.
