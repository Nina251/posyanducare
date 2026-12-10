# Access Control Matrix — PosyanduCare

Legenda: ✅ diizinkan · ❌ ditolak · 🔒 diizinkan **hanya** untuk data dengan `posyandu_id` = Posyandu penugasan akun · — tidak relevan.

Penegakan berlapis: **(1)** middleware `auth` + `active` + `role:{admin|kader}` per grup route, **(2)** Policy per model, **(3)** query di-scope `posyandu_id` di Service/Repository untuk Kader, **(4)** Form Request tidak menerima kolom sensitif.

## 1. Matriks per sumber daya

| Sumber daya / aksi | Pengunjung | Admin | Kader |
|---|---|---|---|
| **Halaman publik** (beranda, cari, detail, jadwal, layanan, edukasi, checklist) | ✅ (data aktif/terbit saja) | ✅ | ✅ |
| Login | ✅ | — | — |
| Logout | — | ✅ | ✅ |
| Dashboard Admin | ❌ redirect login | ✅ | ❌ 403 |
| Dashboard Kader | ❌ redirect login | ❌ 403 | ✅ |
| **Posyandu** — lihat daftar/detail (admin) | ❌ | ✅ | ❌ |
| Posyandu — tambah / ubah | ❌ | ✅ | ❌ |
| Posyandu — nonaktifkan | ❌ | ✅ | ❌ |
| Posyandu — hapus | ❌ | ✅ (bila tanpa relasi) | ❌ |
| **Akun Kader** — lihat / tambah / ubah | ❌ | ✅ | ❌ |
| Akun Kader — ubah penugasan | ❌ | ✅ | ❌ (termasuk penugasan sendiri) |
| Akun Kader — nonaktifkan / hapus | ❌ | ✅ | ❌ |
| **Jadwal** — lihat daftar/detail | ✅ publik (terbit) | ✅ semua | 🔒 |
| Jadwal — tambah | ❌ | ✅ (pilih Posyandu) | 🔒 (Posyandu otomatis) |
| Jadwal — ubah (termasuk status) | ❌ | ✅ | 🔒 |
| Jadwal — hapus | ❌ | ✅ | ❌ |
| **Layanan** — lihat daftar/detail | ✅ publik (aktif) | ✅ semua | 🔒 |
| Layanan — tambah | ❌ | ✅ | 🔒 |
| Layanan — ubah / nonaktifkan | ❌ | ✅ | 🔒 |
| Layanan — hapus | ❌ | ✅ | ❌ |
| **Artikel** — lihat publik | ✅ (published) | ✅ | ✅ |
| Artikel — kelola (CRUD, publish, unpublish) | ❌ | ✅ | ❌ |
| **Profil sendiri** — nama, foto | ❌ | ✅ | ✅ |
| Profil sendiri — email | ❌ | ✅ | ❌ (read-only) |
| Profil sendiri — Posyandu penugasan | — | — | ❌ (read-only) |
| Password sendiri | ❌ | ✅ | ✅ |
| Log aktivitas — lihat | ❌ | ✅ semua | 🔒 |

## 2. Pemetaan route → penegak

| Prefix route | Middleware | Policy/scoping |
|---|---|---|
| `/`, `/posyandu*`, `/jadwal*`, `/layanan`, `/edukasi*`, `/checklist` | `web` | Scope publik di repository |
| `/login` | `guest`, `throttle` | `AuthService` |
| `/logout`, `/akun*` | `auth`, `active` | Pemilik akun = `auth()->user()` |
| `/admin/*` | `auth`, `active`, `role:admin` | `PosyanduPolicy`, `KaderPolicy` (User), `SchedulePolicy`, `ServicePolicy`, `ArticlePolicy` |
| `/kader/*` | `auth`, `active`, `role:kader` | `SchedulePolicy`, `ServicePolicy` (cek `posyandu_id`) + query di-scope `posyandu_id` |

## 3. Respons penolakan

| Situasi | Respons |
|---|---|
| Tamu membuka area admin/kader | 302 → `/login` |
| Peran salah (Kader → `/admin/*`, Admin → `/kader/*`) | 403 |
| Kader membuka jadwal/layanan Posyandu lain | 403 |
| Kader mengirim DELETE ke route kader | 405 (route tidak ada) |
| Detail publik Posyandu nonaktif / artikel draft | 404 |
| Akun dinonaktifkan saat login | Logout paksa → `/login` dengan pesan |
