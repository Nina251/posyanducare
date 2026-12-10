# Referensi Desain Figma — PosyanduCare

Dokumen ini adalah acuan implementasi frontend Laravel Blade. **Desain tidak diubah**; dokumen hanya mencatat isi desain dan cara menerjemahkannya ke kode.

- File Figma: `UaOw9kUn0OVzGD4MSBNot6` (3 halaman, 30 frame + 1 lembar fondasi)
- Diperiksa: 2026-12-10, seluruh frame (desktop dan mobile)
- Screenshot referensi lokal: `docs/05-frontend-design/screens/` (tidak di-commit; nama file tercantum di tabel §2)

## 1. Temuan penting sebelum implementasi

1. **Setiap frame halaman adalah satu gambar datar (bitmap)**, tanpa layer, komponen, auto-layout, atau Code Connect. `get_design_context` hanya mengembalikan gambar. Akibatnya:
   - Nilai CSS (padding, radius, shadow) tidak dapat diekstrak otomatis; diukur dari screenshot 1440 px (1 px desain = 1 px CSS).
   - Satu-satunya sumber token resmi adalah frame **"Fondasi — Kalender Warga"** (node `1:88`), yang memiliki Figma Variables (§3).
   - Aset (foto, ilustrasi thumbnail, logo, ikon) tidak dapat diunduh terpisah dari Figma (§7).
2. Desain memakai label prototipe **"Data demonstrasi"** dan teks footer "Seluruh nama Posyandu, jadwal, dan angka di prototipe ini adalah data demonstrasi". Angka di desain adalah contoh. Implementasi **wajib** memakai angka dari database (business rule: tidak ada statistik palsu).
3. Angka merah besar di kanan header setiap halaman (mis. "10") adalah **tanggal hari ini** (motif kalender), bukan jumlah data. Frame dibuat pada Kamis, 10 Desember 2026.

## 2. Inventaris frame

### 01 Situs publik (page `0:1`)

| Frame | Node | Ukuran | Screenshot | Route |
|---|---|---|---|---|
| Fondasi — Kalender Warga | 1:88 | 1147×1134 | — | (token) |
| Beranda — Desktop | 1:41 | 1440×6336 | p_beranda.png | `public.home` |
| Cari Posyandu (daftar) | 1:43 | 1440×1778 | p_cari.png | `public.posyandu.index` |
| Cari Posyandu — Peta | 7:3 | 1440×1520 | p_peta.png | `public.posyandu.index?view=peta` |
| Cari Posyandu — Hasil kosong | 7:7 | 1440×900 | p_kosong.png | `public.posyandu.index` (0 hasil) |
| Detail Posyandu | 1:45 | 1440×3373 | p_detail.png | `public.posyandu.show` |
| Jadwal (daftar) | 1:47 | 1440×2732 | p_jadwal.png | `public.jadwal.index` |
| Jadwal — Kalender | 7:5 | 1440×1578 | p_kalender.png | `public.jadwal.index?view=kalender` |
| Layanan | 1:49 | 1440×1998 | p_layanan.png | `public.layanan.index` |
| Edukasi | 1:51 | 1440×2956 | p_edukasi.png | `public.artikel.index` |
| Artikel | 1:53 | 1440×3545 | p_artikel.png | `public.artikel.show` |
| Checklist | 1:55 | 1440×2034 | p_checklist.png | `public.checklist` |
| Login | 1:57 | 1440×900 | p_login.png | `login` |
| Beranda — Mobile | 1:59 | 390×10420 | m_beranda.png | `public.home` (≤ 576 px) |

### 02 Dashboard Admin (page `1:60`)

| Frame | Node | Screenshot | Route |
|---|---|---|---|
| Admin — Dashboard | 1:62 | a_dashboard.png | `admin.dashboard` |
| Admin — Data Posyandu | 1:64 | a_posyandu.png | `admin.posyandu.index` |
| Admin — Form Tambah Posyandu (drawer) | 7:19 | a_form_posyandu.png | `admin.posyandu.create/edit` |
| Admin — Data Posyandu Mobile | 1:68 | m_admin_posyandu.png | `admin.posyandu.index` (mobile) |
| Admin — Data Kader | 7:9 | a_kader.png | `admin.kader.index` |
| Admin — Form Tambah Kader (drawer) | 7:21 | a_form_kader.png | `admin.kader.create/edit` |
| Admin — Jadwal Posyandu | 7:11 | a_jadwal.png | `admin.jadwal.index` |
| Admin — Informasi Layanan | 7:13 | a_layanan.png | `admin.layanan.index` |
| Admin — Artikel Edukasi | 7:15 | a_artikel.png | `admin.artikel.index` |
| Admin — Tulis Artikel | 1:66 | a_tulis_artikel.png | `admin.artikel.create/edit` |
| Admin — Pengaturan Akun | 7:17 | a_akun.png | `account.edit` (Admin) |

### 03 Dashboard Kader (page `1:69`)

| Frame | Node | Screenshot | Route |
|---|---|---|---|
| Kader — Dashboard | 1:71 | k_dashboard.png | `kader.dashboard` |
| Kader — Dashboard Mobile | 1:77 | m_kader_dashboard.png | `kader.dashboard` (mobile) |
| Kader — Jadwal Posyandu | 1:73 | k_jadwal.png | `kader.jadwal.index` |
| Kader — Form Tambah Jadwal (drawer) | 7:25 | k_form_jadwal.png | `kader.jadwal.create/edit` |
| Kader — Informasi Layanan | 7:23 | k_layanan.png | `kader.layanan.index` |
| Kader — Profil | 1:75 | k_profil.png | `account.edit` (Kader) |

**Tidak ada frame** untuk: form Jadwal/Layanan versi Admin, form Layanan Kader, halaman detail (show) di panel, halaman error 403/404/419, dan empty state selain "Cari Posyandu — Hasil kosong". Halaman ini diturunkan dari pola yang ada (§6.4), tanpa elemen visual baru.

## 3. Token desain (resmi, dari Figma Variables node `1:88`)

Arah visual: **"Kalender Warga"**, yaitu kertas kalender, tinta hitam, lingkaran spidol merah di tanggal Posyandu, stempel status, dan lembar sobekan tanggal.

### 3.1 Warna inti

| Token | Hex | Pemakaian |
|---|---|---|
| `--pc-paper` | `#FBFBF7` | Latar halaman |
| `--pc-ink` | `#161616` | Teks utama, garis 1 px, footer, tombol hitam, pill aktif |
| `--pc-red` (Merah Kalender) | `#D8262E` | Tanggal hari ini/Minggu, lingkaran tanggal kegiatan, angka header, aksen "Hari ini", Logout, wajib `*` |
| `--pc-green` (Hijau Posyandu) | `#0F6B4A` | Navbar publik, sidebar brand, tombol primer, stempel "Akan Datang", status Aktif/Terbit |
| `--pc-yellow` (Kuning Penanda) | `#FFD23F` | Garis aktif navbar, tahun kalender, tombol CTA di latar hijau, avatar Kader, angka checklist |

### 3.2 Warna turunan (diukur dari screenshot, bukan Variables)

| Token usulan | Hex (±) | Pemakaian |
|---|---|---|
| `--pc-paper-2` | `#F2F2EA` | Latar section selang-seling, sidebar panel |
| `--pc-white` | `#FFFFFF` | Kartu, tabel, input |
| `--pc-line` | `#DADAD5` | Garis antarbaris tabel/list |
| `--pc-muted` | `#6B6B6B` | Teks sekunder, caption |
| `--pc-mint` | `#E4EFE9` | Lingkaran ikon layanan, chip kategori artikel, panel "Posyandu tempat bertugas" |
| `--pc-green-2` | `#3E8D6D` | Bar grafik Kota Batu (hijau muda) |
| `--pc-yellow-soft` | `#FFF3C4` | Callout info, badge "Data demonstrasi", sel "Hari ini" kalender |
| `--pc-red-soft` | `#FCE4E4` | Baris "HARI INI" di tabel panel, ikon aksi hapus di aktivitas |
| `--pc-chip` | `#F0EEE6` | Chip filter tidak aktif, chip kecamatan |

### 3.3 Tipografi

| Token | Font | Ukuran/line-height | Pemakaian |
|---|---|---|---|
| Display | Archivo Narrow Bold 700 | 64/64 | Judul hero halaman publik, nama bulan kalender |
| H1 | Archivo Narrow Bold 700 | 42/44 | Judul section, judul halaman panel |
| H2 | Archivo Bold 700 | 24/30 | Judul kartu/panel besar |
| Body | Archivo Regular 400 | 17/27 | Paragraf |
| Label | Archivo SemiBold 600 | 14/20 | Label form, kepala tabel UPPERCASE (letter-spacing ±0.08em), stempel status |

- Angka tanggal besar (12, 13, 14…) memakai Archivo Narrow Bold.
- Font: Google Fonts / Bunny Fonts "Archivo" dan "Archivo Narrow" (lisensi OFL). Muat lewat Vite (`laravel-vite-plugin/fonts` dengan `bunny()`), bukan CDN runtime.

### 3.4 Ukuran dan bentuk (diukur)

| Elemen | Nilai |
|---|---|
| Lebar konten publik | 1240 px (margin 100 px pada 1440) |
| Navbar publik | tinggi 70 px, hijau, garis bawah 3 px hijau tua |
| Sidebar panel | lebar 264 px; topbar tinggi 67 px; konten padding 28 px |
| Radius | input/tombol 6–8 px; kartu 10–12 px; chip/pill 999 px |
| Border | 1 px Ink untuk kotak filter, kartu utama, tabel atas; 1 px `--pc-line` antarbaris |
| Input | tinggi 46 px, border 1 px abu, ikon kiri (search) |
| Tombol primer | tinggi 44 px, hijau, teks putih semibold, ikon kiri |
| Tombol sekunder | outline 1 px Ink, latar putih |
| Bayangan | Hampir tidak ada; kalender hero memakai bayangan lembut besar |

## 4. Komponen yang berulang (calon Blade component)

| Komponen | Terlihat di | Catatan implementasi |
|---|---|---|
| `x-public.navbar` | semua publik | Logo + 6 menu + tombol "Masuk Pengelola" (ikon gembok). Menu aktif: garis kuning bawah. Mobile: tombol "Menu" (offcanvas) |
| `x-public.footer` | semua publik | Latar Ink, 4 kolom (brand, Informasi, Untuk Keluarga, Kontak), atribusi foto Wikimedia CC BY-SA 4.0 |
| `x-page-header` | semua publik | Breadcrumb, Display title, deskripsi, **tanggal hari ini** merah besar kanan, garis bawah 1 px Ink |
| `x-calendar-month` | Beranda, Jadwal Kalender | Header hijau ("Desember" Display putih, tahun kuning, pegangan putih di atas), grid Sen–Min, Minggu merah, tanggal luar bulan pudar, **lingkaran merah = ada kegiatan**, badge hitam bulat = jumlah > 1, sel kuning "HARI INI", legenda. Data: `PublicInformationService::calendar()` |
| `x-date-tear` (sobekan tanggal) | Beranda, Detail | Kotak garis putus-putus atas, tanggal merah besar + bulan, nama Posyandu, jam, lokasi, stempel status |
| `x-status-stamp` | jadwal & artikel | Stempel miring ±2°, huruf kapital, border 2 px: AKAN DATANG (hijau), SELESAI (abu), DIBATALKAN (merah, judul dicoret), DRAF (kuning tua), PUBLISHED (hijau), AKTIF/NONAKTIF |
| `x-status-dot` | tabel panel | Titik + teks: Aktif/Terbit (hijau), Nonaktif/Draf (abu) |
| `x-schedule-row` | Beranda, Jadwal, Detail | Tanggal besar (merah bila Minggu) + hari/bulan/tahun kecil, judul + Posyandu, jam (ikon jam), lokasi (ikon pin), stempel. Pemisah "● HARI INI · KAMIS, 10 DESEMBER 2026" merah |
| `x-posyandu-card` | Beranda, Cari, Peta popup | Nama, alamat + kecamatan/kota (ikon pin), garis putus-putus, mini-kalender (bulan hijau + tanggal; tanggal merah bila Minggu) "Jadwal berikutnya", chip kecamatan, "Lihat Detail →". Tanpa jadwal: "— belum", "Belum ada jadwal terbit" |
| `x-service-tile` | Beranda, Layanan, Detail | Grid 3 kolom dengan garis; ikon dalam lingkaran mint; chip kategori; judul; deskripsi; "Persiapan:"; "Tersedia di N Posyandu: A, B, C, +n lainnya" |
| `x-article-card` | Beranda, Edukasi, Terkait | Thumbnail ilustrasi (radius 10, border Ink), chip kategori mint, tanggal, judul bold, ringkasan |
| `x-filter-box` | Cari, Jadwal, Layanan, panel | Kotak border Ink radius 12; label kecil di atas field; tombol "Reset filter" outline |
| `x-pill-group` | Jadwal, Layanan, Edukasi | Pill filter; aktif = latar Ink teks putih |
| `x-view-toggle` | Cari, Jadwal | Segmented "Daftar / Peta" atau "Daftar / Kalender"; aktif hitam |
| `x-pagination` | semua daftar | Kotak 36 px, aktif hitam; "Menampilkan 1–8 dari 16 data" di panel |
| `x-empty-state` | Hasil kosong | Kotak garis putus-putus, ilustrasi kalender, judul, saran, tombol hijau "Reset filter" |
| `x-callout` | Checklist, Artikel, Login, Detail | Kuning lembut (info), putih + ikon segitiga merah (disclaimer), putus-putus abu + gembok (aturan Kader) |
| `x-panel.sidebar` | semua panel | Brand hijau, kotak peran ("Admin · Akses global · N Posyandu" / "Kader · Posyandu X"), menu ikon; aktif = kotak border Ink + ikon merah; bawah: "Lihat situs publik", "Logout" merah |
| `x-panel.topbar` | semua panel | Breadcrumb; tanggal merah + "Kamis, Desember 2026"; pill avatar (inisial, hijau untuk Admin, kuning untuk Kader) + nama + peran |
| `x-stat-card` | dashboard | Label, ikon kanan atas, angka besar Archivo Narrow, keterangan kecil |
| `x-data-table` | panel | Header UPPERCASE abu, garis bawah Ink, baris 74 px, aksi ikon (lihat/ubah/hapus) |
| `x-drawer-form` | form panel | Offcanvas kanan lebar ±560 px, overlay gelap; judul + "Kolom bertanda * wajib diisi."; tombol tutup kotak hijau; footer sticky "Batal" + "✓ Simpan …" |
| `x-activity-item` | dashboard | Lingkaran ikon sesuai aksi (+ mint, pensil kuning, tong sampah merah muda), kalimat dengan nama tebal, waktu |

## 5. Spesifikasi per halaman

### 5.1 Publik

- **Beranda**: hero dua kolom ("Tandai tanggal Posyandu anak Anda bulan ini.", kotak pencarian nama + kecamatan + tombol hijau, tautan "Pelajari Layanan →", info jumlah Posyandu aktif) dengan kalender bulan ini dan sobekan jadwal terdekat. Lalu:
  1. "Semua Posyandu di satu kalender": foto + 4 poin.
  2. "Telusuri per kecamatan": daftar 2 kolom kecamatan + jumlah Posyandu + kota, tombol "Buka peta & daftar".
  3. "Posyandu pilihan bulan ini": 3 kartu.
  4. "Kegiatan dalam dua minggu ke depan": daftar jadwal + pemisah hari ini.
  5. "Layanan di Posyandu": 6 tile.
  6. "Bacaan singkat untuk orang tua": 3 artikel.
  7. CTA hijau checklist: 4 kelompok bernomor kuning.
  8. Footer.
- **Cari Posyandu**: header, filter (nama, wilayah/kota, kecamatan, kelurahan, reset), "N Posyandu ditemukan", toggle Daftar/Peta, grid 3 kartu, paginasi. **Peta**: kanvas peta dengan pin bernomor merah (pin terpilih hijau), popup kartu Posyandu, label "Peta demonstrasi, posisi tidak akurat". **Hasil kosong**: empty state.
- **Detail Posyandu**:
  - Header berisi nama, wilayah, stempel AKTIF, "← Kembali ke daftar Posyandu", dan tanggal kegiatan berikutnya (merah besar).
  - Tab jangkar: Ringkasan, Jadwal, Layanan, Kegiatan.
  - Ringkasan: foto, sobekan jadwal berikutnya, deskripsi, tabel info (Lokasi kegiatan, Alamat, Wilayah, Kontak), tombol "Siapkan checklist kunjungan".
  - "Jadwal kegiatan" berisi jadwal mendatang dan "Kegiatan sebelumnya".
  - "Layanan di Posyandu ini" (N layanan).
  - "Alur kegiatan di hari Posyandu" (5 langkah) beserta callout "Info tambahan" (= `additional_info`) dan callout disclaimer rekam medis.
- **Jadwal**: filter (cari, wilayah, bulan, Posyandu, reset), pill status, toggle Daftar/Kalender, "N kegiatan pada {Bulan}", daftar per tanggal (pemisah HARI INI; dibatalkan dicoret + stempel merah). Mode kalender: kalender besar; mengetuk tanggal menyaring daftar.
- **Layanan**: filter (cari, Posyandu, reset), pill kategori, "N jenis layanan", tile layanan lengkap (Persiapan + daftar Posyandu, maksimal 3 nama lalu "+n lainnya").
- **Edukasi**: artikel unggulan besar (ilustrasi kiri, kategori/tanggal/judul Display/ringkasan/"Baca artikel →"), pill kategori + kotak cari, grid 3 kartu, callout disclaimer.
- **Artikel**: breadcrumb (Beranda › Edukasi › Kategori), judul H1 besar, ringkasan, chip kategori, "Terbit … · Diperbarui …", ilustrasi besar, konten (lebar baca ±700 px; H2 Archivo Narrow; `blockquote` tampil sebagai callout kuning), disclaimer, "Sumber rujukan" bernomor, "Konten terakhir ditinjau pada {updated_at}", sidebar sticky ("Tanyakan langsung di Posyandu" + tombol cari, "← Kembali ke semua artikel"), "Artikel terkait".
- **Checklist**: header dengan tanda centang merah besar, 4 kelompok bernomor (Archivo Narrow besar), item kotak centang; sidebar sticky "0/11 barang sudah disiapkan" + progress bar + "Reset checklist", callout kuning "Sebelum berangkat" (3 tips, tautan Jadwal).
- **Login**: kolom kiri hijau (logo, Display "Kalender Posyandu dirawat oleh **kader dan admin**." dengan kuning, 2 kartu peran), kolom kanan (← Kembali ke situs, "Masuk pengelola", catatan tanpa pendaftaran publik, Email, Password + ikon mata, "Ingat saya", "Lupa password? Hubungi Admin.", tombol hijau penuh "Login", callout akun demonstrasi).

### 5.2 Panel (Admin dan Kader)

- **Dashboard Admin**:
  - Kartu sapaan ("Selamat pagi, Admin.", ringkasan "Ada N kegiatan dalam tujuh hari ke depan", email, peran, login terakhir) dengan sobekan tanggal hari ini di kanan.
  - 4 stat card (Posyandu, Kader, Jadwal, Artikel).
  - "Jumlah Posyandu per kecamatan": bar horizontal per kota; Kota Malang hijau, Kota Batu hijau muda. Bisa dibuat HTML/CSS murni, Chart.js opsional.
  - Aksi cepat (4 tombol), "Jadwal mendatang" (tabel + baris HARI INI), "Aktivitas pengelolaan terbaru".
- **Data Posyandu / Kader / Jadwal / Layanan / Artikel**: judul H1 + deskripsi + tombol hijau "+ Tambah …", kotak filter, tabel, paginasi. Kolom sesuai screenshot. Artikel: thumbnail mini, stempel DRAFT/PUBLISHED.
- **Form Posyandu / Kader / Jadwal**: drawer kanan (§4). Wilayah bertingkat: Kecamatan "Pilih kota dulu", Kelurahan "Pilih kecamatan dulu". Teks bantuan di bawah field (mis. "Dipakai untuk login.", "Akun nonaktif tidak dapat login.", "Satu akun hanya untuk satu Posyandu…").
- **Tulis Artikel**: halaman penuh dua kolom.
  - Kiri: Judul (input besar Archivo Narrow), Ringkasan (penghitung 0/220), editor (toolbar H2, P, B, I, daftar, daftar bernomor, kutipan, tautan; "0 kata · sekitar 1 menit membaca"), Sumber referensi.
  - Kanan: panel "Publikasi" (stempel status, radio Draft/Published, tanggal, kategori, pratinjau thumbnail + 7 chip preset + unggah, "Simpan draf" / "✓ Terbitkan") dan callout disclaimer.
- **Pengaturan Akun / Profil**: "Data diri" (avatar inisial besar + unggah, Nama, Email; untuk Kader email abu read-only + "Email login hanya dapat diubah oleh Admin." + kotak gembok "Posyandu tempat bertugas"), "Ubah password" (tombol hitam), panel kanan "Informasi akun" (Peran, Hak akses, Status, Aktif sejak, Login terakhir).
- **Dashboard Kader**: sapaan + kegiatan berikutnya + panel mint Posyandu tempat bertugas + tanggal hari ini; 3 stat card; jadwal mendatang; Aksi cepat (Tambah Jadwal, Tambah Layanan, Lihat halaman publik); Aktivitas terakhir.
- **Jadwal / Layanan Kader**: callout gembok "tidak dapat dihapus oleh kader…". Tidak ada kolom Posyandu, aksi hanya lihat dan ubah. Form jadwal menampilkan kotak gembok "Posyandu: … Jadwal otomatis tercatat untuk Posyandu tempat Anda bertugas", dan lokasi terisi otomatis dari `activity_location`.

### 5.3 Responsif (dari 3 frame mobile 390 px)

- Publik: navbar menjadi logo + tombol "☰ Menu"; hero satu kolom (judul → paragraf → kotak cari bertumpuk → kalender → sobekan); section bertumpuk.
- Panel: sidebar disembunyikan (hamburger → offcanvas), topbar berisi tanggal merah + avatar; filter bertumpuk; tabel **scroll horizontal**, bukan menjadi kartu; stat card 2 kolom.
- Breakpoint: Bootstrap `lg` (992 px) untuk sidebar dan navbar; `md` untuk grid 3 → 2 kolom; `sm` satu kolom.

## 6. Pemetaan desain ke data backend

### 6.1 Sudah tersedia

Seluruh daftar, filter, statistik dashboard, kalender, kelompok layanan, artikel unggulan/terkait, `created_at` ("Sejak…", "Aktif sejak"), `last_login_at`, `readingMinutes()`, `wordCount()`, `sourceList()`, `ServiceCategory::icon()` (nama ikon Lucide), `ThumbnailPreset` (7 preset = 7 ilustrasi di desain), dan `ActivityLogService::sentence()`.

### 6.2 Perlu tambahan kecil di backend (tanpa field database baru)

| Kebutuhan desain | Usulan |
|---|---|
| Beranda "Telusuri per kecamatan" (jumlah Posyandu aktif per kecamatan) | Ekspos `PosyanduRepository::countPerDistrict()` lewat `PublicInformationService::home()` |
| Beranda "Posyandu pilihan bulan ini" (3 kartu) | Ambil 3 Posyandu aktif dengan jadwal terbit terdekat (query baru di repository) |
| Beranda hero: kalender bulan ini + jadwal terdekat | Pakai `calendar()` dan `upcoming()` yang ada |
| Toggle Daftar/Peta dan Daftar/Kalender | Parameter `view` di controller (whitelist) |
| Klik tanggal kalender menyaring daftar | Parameter `date=Y-m-d` (validasi di repository) |
| Detail "Alur kegiatan" 5 langkah, Checklist "Sebelum berangkat" 3 tips, CTA Beranda 4 kelompok | Konten statis di `config/posyanducare.php` (checklist sudah ada) |
| Artikel "Diperbarui" / "Konten terakhir ditinjau" | `updated_at` |
| Ikon "Pengukuran Tinggi/Panjang Badan" (penggaris) berbeda dari "Penimbangan" (timbangan), padahal kategorinya sama | Ikon saat ini diturunkan dari kategori, jadi keduanya menjadi `scale`. Selisih kecil; dicatat, tidak menambah kolom |
| Badge "Data demonstrasi" | Tampilkan hanya bila `POSYANDUCARE_DEMO=true` (flag baru di config, default `false` untuk produksi) |

### 6.3 Konflik dengan business rule / keamanan (diputuskan mengikuti aturan)

| ID | Desain | Keputusan |
|---|---|---|
| CF-01 | Kartu Posyandu **NONAKTIF** tampil di Cari Posyandu publik | Tidak ditampilkan (BR-002); komponen stempel NONAKTIF dipakai di panel Admin saja |
| CF-04 | Callout Login menampilkan akun demo **beserta password "demo1234"** | Password tidak boleh tampil di UI/repo. Callout hanya muncul bila mode demo aktif dan hanya menyebut email |
| CF-05 | Teks "data demonstrasi" di footer dan header daftar | Hanya tampil di mode demo |

### 6.4 Halaman tanpa frame (diturunkan dari pola yang ada)

Form Jadwal/Layanan Admin (drawer jadwal Kader + field Posyandu), form Layanan Kader, halaman show di panel (gaya tabel info "Informasi akun"), konfirmasi hapus (modal kecil, tombol merah), halaman error 403/404/419 (layout publik + empty state), dan empty state tabel panel.

## 7. Aset

| Aset | Status | Tindakan |
|---|---|---|
| Logo (kalender kuning + centang merah) | Hanya ada dalam bitmap | Gambar ulang sebagai SVG mengikuti bentuk di desain, tanpa mengubah desainnya; ekspor dari Figma bila pemilik desain punya versi vektor |
| Ikon UI (search, pin, jam, kalender, mata, pensil, tong sampah, gembok, perisai, pengguna, gedung, hati, buku, timbangan, penggaris, suntikan, pil, garpu-sendok, upload, panah) | Gayanya cocok dengan **Lucide** (outline 1.5–2 px) | Pakai SVG Lucide (lisensi ISC) dan simpan lokal di `resources/svg/lucide/` |
| 7 ilustrasi thumbnail (grafik KMS, isi piringku, MPASI, balok mainan, timbangan dacin, termometer, cuci tangan) | Hanya bitmap | Buat ulang sebagai SVG di `public/images/thumbnails/{preset}.svg` sesuai `ThumbnailPreset`; warna latar per preset mengikuti desain (mint, kuning, krem, merah, hijau, merah muda, mint) |
| Foto kegiatan Posyandu | Foto Wikimedia Commons, CC BY-SA 4.0 (atribusi di footer: Lefaan, Kanoman123, Refki Assadiky, Yansen Ricco, Moh. Aripin) | Unduh **file asli** dari Wikimedia, simpan di `public/images/`, dan pertahankan atribusi. Foto Posyandu di detail memakai `photo_path`, dengan fallback ke foto ini |
| Ilustrasi empty state (kalender kecil) | Bitmap | SVG sederhana |
| Peta | Ilustrasi skematis (bukan peta nyata) | Lihat keputusan terbuka §9 |

Tidak memakai URL aset sementara dari Figma (kedaluwarsa 7 hari).

## 8. Aturan implementasi frontend (untuk agen/pengembang)

1. **Stack**: Blade + **Bootstrap 5** (sesuai keputusan proyek) + CSS kustom berbasis token §3, dibundel **Vite** (`npm install`, `npm run build`). Skeleton Laravel memakai Tailwind 4 dan font Instrument Sans: **ganti** dengan Bootstrap 5 + Archivo/Archivo Narrow; jangan memakai keduanya bersamaan. Tidak memakai CDN di runtime.
2. Token sebagai CSS custom properties (`--pc-*`) di `resources/css/tokens.css`, dipetakan ke variabel Bootstrap (`--bs-primary: var(--pc-green)`, `--bs-body-bg: var(--pc-paper)`, `--bs-body-color: var(--pc-ink)`, `--bs-body-font-family: Archivo`). Jangan menulis hex langsung di Blade.
3. Struktur view:
   - `resources/views/layouts/{public,panel,auth}.blade.php`
   - `resources/views/components/...` (§4)
   - `resources/views/public/*`, `resources/views/admin/*`, `resources/views/kader/*`, `resources/views/account/*`, `resources/views/auth/login.blade.php`
4. Controller tetap. Ganti hanya nama view; kontrak data ada di `docs/04-backend-documentation/frontend-integration-guide.md`. Data tambahan mengikuti §6.2 lewat Service/Repository, bukan query di Blade.
5. Teks UI mengikuti desain kata per kata (Bahasa Indonesia, sentence case).
6. Semua output memakai `{{ }}`; `{!! !!}` hanya untuk `article.content` yang sudah disanitasi.
7. Aksesibilitas:
   - kontras teks di atas hijau minimal AA (putih di atas `#0F6B4A` aman);
   - label untuk setiap input;
   - `aria-current="page"` pada menu aktif;
   - kalender memakai `<table>` dengan `aria-label` per tanggal ("12 Desember, 2 kegiatan");
   - stempel status juga berupa teks (bukan hanya warna).
8. Interaksi JS minimal (vanilla, `resources/js`): drawer form, toggle password, dropdown wilayah bertingkat (data dari `config/regions.php` sebagai JSON di halaman), checklist localStorage, penghitung karakter/kata, editor artikel, dan mode tampilan.
9. Validasi tetap di backend. Bila validasi drawer gagal, drawer dibuka kembali dengan pesan error (`old()` + `$errors`).
10. Uji: setelah mengganti view, jalankan seluruh test, lalu bandingkan setiap halaman dengan screenshot di `screens/` pada lebar 1440 dan 390.

## 9. Keputusan terbuka (perlu persetujuan pemilik proyek)

1. **Peta Cari Posyandu**: desain berupa ilustrasi skematis "posisi tidak akurat". Pilihan: (a) Leaflet + OpenStreetMap dengan koordinat nyata (butuh koneksi tile eksternal), atau (b) peta skematis statis sesuai desain.
2. **Editor artikel**: toolbar desain butuh editor rich-text kecil. Pilihan: Tiptap (npm, dibundel Vite) atau editor `contenteditable` buatan sendiri. Keduanya tetap disanitasi di backend.
3. **Mode demo**: setuju menambah flag `POSYANDUCARE_DEMO` untuk badge "Data demonstrasi" dan callout akun demo (tanpa password)?
