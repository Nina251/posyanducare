# Activity Diagrams — PosyanduCare

## AD-01 Login

```mermaid
flowchart TD
    A([Mulai]) --> B[Buka /login]
    B --> C[Isi email & password, kirim POST + CSRF]
    C --> D{Format valid?}
    D -- Tidak --> E[Tampilkan galat validasi] --> C
    D -- Ya --> F{Melebihi 5 percobaan/menit?}
    F -- Ya --> G[Tolak: tunggu N detik] --> C
    F -- Tidak --> H{Kredensial cocok?}
    H -- Tidak --> I[Tambah hit rate limiter\nPesan umum: email/password tidak sesuai] --> C
    H -- Ya --> J{Akun aktif? Kader punya Posyandu?}
    J -- Tidak --> K[Logout paksa, pesan akun nonaktif] --> C
    J -- Ya --> L[Regenerasi session\nsimpan last_login_at\nreset rate limiter]
    L --> M{Peran}
    M -- admin --> N[/admin/dashboard/]
    M -- kader --> O[/kader/dashboard/]
    N & O --> Z([Selesai])
```

## AD-02 Kader menambah jadwal (isolasi Posyandu)

```mermaid
flowchart TD
    A([Mulai]) --> B[Kader membuka Tambah Jadwal]
    B --> C{Middleware auth, active, role:kader}
    C -- Gagal --> X[Redirect login / 403]
    C -- Lolos --> D[Form: Posyandu terkunci,\nlokasi default dari posyandus.activity_location]
    D --> E[Kader mengisi & mengirim]
    E --> F[Form Request: validasi field\nposyandu_id dari request TIDAK dibaca]
    F -- Gagal --> G[Kembali dengan galat] --> E
    F -- Lolos --> H[Policy create: role kader & punya posyandu]
    H --> I[ScheduleService: posyandu_id = user.posyandu_id\ncreated_by = user.id]
    I --> J[(INSERT schedules)]
    J --> K[(INSERT activity_logs)]
    K --> L[Redirect daftar + pesan sukses]
    L --> Z([Selesai])
```

## AD-03 Kader mengubah / menghapus jadwal melalui URL langsung

```mermaid
flowchart TD
    A([Request /kader/jadwal/{id}/edit]) --> B[Route model binding memuat jadwal]
    B --> C{schedule.posyandu_id == user.posyandu_id?}
    C -- Tidak --> D[403 Forbidden]
    C -- Ya --> E[Tampilkan form / proses update]
    F([Request DELETE /kader/jadwal/{id}]) --> G[Tidak ada route DELETE di area Kader → 405]
    H([Request DELETE /admin/jadwal/{id} oleh Kader]) --> I[Middleware role:admin → 403]
```

## AD-04 Admin mengelola Posyandu (hapus vs nonaktifkan)

```mermaid
flowchart TD
    A([Admin menekan Hapus]) --> B[Konfirmasi]
    B --> C{Posyandu punya kader / jadwal / layanan?}
    C -- Ya --> D[Tolak penghapusan\nPesan: nonaktifkan saja]
    D --> E{Admin menonaktifkan?}
    E -- Ya --> F[(UPDATE is_active = false)] --> G[Hilang dari publik, data tetap]
    E -- Tidak --> Z([Selesai])
    C -- Tidak --> H[(DELETE posyandus)\nhapus berkas foto]
    H --> I[(INSERT activity_logs)] --> Z
    G --> I
```

## AD-05 Admin membuat akun Kader & penugasan

```mermaid
flowchart TD
    A([Mulai]) --> B[Admin mengisi nama, email, password awal, Posyandu, status]
    B --> C{Validasi: email unik, password ≥ 8 huruf+angka,\nPosyandu ada}
    C -- Gagal --> D[Galat] --> B
    C -- Lolos --> E[KaderService: role = kader ditetapkan server\npassword di-hash]
    E --> F[(INSERT users)]
    F --> G[(INSERT activity_logs)]
    G --> H([Selesai])
```

## AD-06 Admin menulis & menerbitkan artikel

```mermaid
flowchart TD
    A([Mulai]) --> B[Isi judul, ringkasan, konten, sumber,\ntanggal, kategori, thumbnail]
    B --> C{Tombol}
    C -- Simpan draf --> D[status = draft]
    C -- Terbitkan --> E[status = published]
    D & E --> F{Validasi}
    F -- Gagal --> B
    F -- Lolos --> G[Sanitasi HTML konten (allowlist)\nslug unik, author_id = admin]
    G --> H[(INSERT/UPDATE articles)] --> I[(activity_logs)]
    I --> J{published & published_at ≤ hari ini?}
    J -- Ya --> K[Tampil di /edukasi]
    J -- Tidak --> L[Tidak tampil publik]
```

## AD-07 Pengunjung mencari Posyandu & membuka detail

```mermaid
flowchart TD
    A([Mulai]) --> B[Buka /posyandu]
    B --> C[Isi nama / pilih wilayah, kecamatan, kelurahan]
    C --> D[(SELECT posyandus WHERE is_active = 1 AND filter\n+ jadwal terbit berikutnya)]
    D --> E{Ada hasil?}
    E -- Tidak --> F[Keadaan kosong + Reset filter]
    E -- Ya --> G[Kartu Posyandu, paginasi]
    G --> H[Lihat Detail /posyandu/{slug}]
    H --> I{Posyandu aktif?}
    I -- Tidak --> J[404]
    I -- Ya --> K[Profil + jadwal terbit + layanan aktif]
```

## AD-08 Ubah password

```mermaid
flowchart TD
    A([Mulai]) --> B[Isi password saat ini, baru, konfirmasi]
    B --> C{current_password cocok?}
    C -- Tidak --> D[Galat] --> B
    C -- Ya --> E{Baru ≥ 8, huruf+angka, terkonfirmasi?}
    E -- Tidak --> D
    E -- Ya --> F[(UPDATE users.password = hash)] --> G[Regenerasi session] --> H([Selesai])
```
