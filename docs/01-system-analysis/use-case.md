# Use Case Diagram — PosyanduCare

Mermaid tidak memiliki notasi UML use case asli; diagram berikut memakai flowchart: aktor sebagai node bulat, use case sebagai node elips (`([ ])`), batas sistem sebagai subgraph. `<<include>>` ditulis pada label panah.

## 1. Daftar use case

| ID | Use case | Aktor | FR terkait |
|---|---|---|---|
| UC-01 | Melihat beranda | Pengunjung | FR-PUB-001 |
| UC-02 | Mencari & memfilter Posyandu | Pengunjung | FR-PUB-002..006 |
| UC-03 | Melihat detail Posyandu | Pengunjung | FR-PUB-007..009, 018 |
| UC-04 | Melihat jadwal (daftar & kalender) | Pengunjung | FR-PUB-010, 011 |
| UC-05 | Melihat informasi layanan | Pengunjung | FR-PUB-012, 013 |
| UC-06 | Membaca artikel edukasi | Pengunjung | FR-PUB-014, 015 |
| UC-07 | Menggunakan checklist kunjungan | Pengunjung | FR-PUB-016 |
| UC-08 | Login | Admin, Kader | FR-AUTH-001..006, 008 |
| UC-09 | Logout | Admin, Kader | FR-AUTH-007 |
| UC-10 | Melihat dashboard Admin | Admin | FR-ADM-001..004 |
| UC-11 | Mengelola Posyandu | Admin | FR-ADM-005..010 |
| UC-12 | Mengelola akun Kader & penugasan | Admin | FR-ADM-011..015 |
| UC-13 | Mengelola jadwal (global) | Admin | FR-ADM-016, 017 |
| UC-14 | Mengelola layanan (global) | Admin | FR-ADM-018, 019 |
| UC-15 | Mengelola artikel | Admin | FR-ADM-020..024 |
| UC-16 | Mengelola profil & password | Admin, Kader | FR-ADM-025..027, FR-KAD-011, 012 |
| UC-17 | Melihat dashboard Kader | Kader | FR-KAD-001..003 |
| UC-18 | Mengelola jadwal Posyandu sendiri (tanpa hapus) | Kader | FR-KAD-004..007 |
| UC-19 | Mengelola layanan Posyandu sendiri (tanpa hapus) | Kader | FR-KAD-008..010 |
| UC-20 | Mencatat log aktivitas | Sistem | FR-SYS-001 |

## 2. Diagram

```mermaid
flowchart LR
    Guest((Pengunjung))
    Admin((Admin))
    Kader((Kader))
    Sys((Sistem))

    subgraph PosyanduCare
        direction TB
        UC01([UC-01 Melihat beranda])
        UC02([UC-02 Mencari & memfilter Posyandu])
        UC03([UC-03 Melihat detail Posyandu])
        UC04([UC-04 Melihat jadwal & kalender])
        UC05([UC-05 Melihat layanan])
        UC06([UC-06 Membaca artikel])
        UC07([UC-07 Checklist kunjungan])
        UC08([UC-08 Login])
        UC09([UC-09 Logout])
        UC10([UC-10 Dashboard Admin])
        UC11([UC-11 Kelola Posyandu])
        UC12([UC-12 Kelola Kader & penugasan])
        UC13([UC-13 Kelola jadwal global])
        UC14([UC-14 Kelola layanan global])
        UC15([UC-15 Kelola artikel])
        UC16([UC-16 Kelola profil & password])
        UC17([UC-17 Dashboard Kader])
        UC18([UC-18 Kelola jadwal sendiri])
        UC19([UC-19 Kelola layanan sendiri])
        UC20([UC-20 Catat log aktivitas])
    end

    Guest --- UC01 & UC02 & UC03 & UC04 & UC05 & UC06 & UC07
    Admin --- UC08 & UC09 & UC10 & UC11 & UC12 & UC13 & UC14 & UC15 & UC16
    Kader --- UC08 & UC09 & UC16 & UC17 & UC18 & UC19

    UC10 -. "<<include>>" .-> UC08
    UC17 -. "<<include>>" .-> UC08
    UC11 -. "<<include>>" .-> UC20
    UC12 -. "<<include>>" .-> UC20
    UC13 -. "<<include>>" .-> UC20
    UC14 -. "<<include>>" .-> UC20
    UC15 -. "<<include>>" .-> UC20
    UC18 -. "<<include>>" .-> UC20
    UC19 -. "<<include>>" .-> UC20
    UC02 -. "<<extend>>" .-> UC03
    UC20 --- Sys
```

## 3. Generalisasi aktor

Admin dan Kader sama-sama "Pengelola" (pengguna terautentikasi) yang mewarisi UC-08, UC-09, dan UC-16. Kedua aktor juga dapat mengakses seluruh use case Pengunjung melalui tautan "Lihat situs publik".
