# Peta Route — PosyanduCare

Sumber: `routes/web.php`. Total 65 route aplikasi (`php artisan route:list --except-vendor`).

## Publik (tanpa login)

| Method | URI | Nama | Controller | Catatan |
|---|---|---|---|---|
| GET | `/` | public.home | Public\HomeController | Jumlah Posyandu aktif, jadwal terdekat, layanan, artikel terbaru |
| GET | `/posyandu` | public.posyandu.index | Public\PosyanduController@index | `search`, `city`, `district`, `village`; paginasi 9 |
| GET | `/posyandu/{slug}` | public.posyandu.show | @show | 404 bila nonaktif/tidak ada |
| GET | `/jadwal` | public.jadwal.index | Public\ScheduleController@index | `month=YYYY-MM`, `search`, `city`, `posyandu_id`, `status`; daftar + kalender |
| GET | `/layanan` | public.layanan.index | Public\ServiceController | `search`, `posyandu_id`, `category`; dikelompokkan |
| GET | `/edukasi` | public.artikel.index | Public\ArticleController@index | `search`, `category`; paginasi 9 |
| GET | `/edukasi/{slug}` | public.artikel.show | @show | 404 bila draft/tanggal terbit di masa depan |
| GET | `/checklist` | public.checklist | Public\ChecklistController | Statis; localStorage |

## Autentikasi

| Method | URI | Nama | Middleware |
|---|---|---|---|
| GET | `/login` | login | guest |
| POST | `/login` | login.store | guest, throttle:10,1 (+ RateLimiter 5/menit per email+IP di AuthService) |
| POST | `/logout` | logout | auth |

Tidak ada route registrasi (FR-AUTH-010).

## Akun sendiri — `auth, active`

| Method | URI | Nama |
|---|---|---|
| GET | `/akun` | account.edit |
| PUT | `/akun/profil` | account.update |
| PUT | `/akun/password` | account.password |

## Admin — `auth, active, role:admin`, prefix `/admin`

| Resource | URI dasar | Parameter | Aksi |
|---|---|---|---|
| Dashboard | `/admin` | — | GET |
| Posyandu | `/admin/posyandu` | `{posyandu}` | index, create, store, show, edit, update, destroy |
| Kader | `/admin/kader` | `{kader}` (User) | index, create, store, show, edit, update, destroy |
| Jadwal | `/admin/jadwal` | `{schedule}` | index, create, store, show, edit, update, destroy |
| Layanan | `/admin/layanan` | `{service}` | index, create, store, show, edit, update, destroy |
| Artikel | `/admin/artikel` | `{article}` | resource + `PATCH {article}/terbitkan`, `PATCH {article}/draf` |

Filter index Admin: Posyandu `search, city, status(aktif|nonaktif)`; Kader `search, posyandu_id, status`; Jadwal `search, posyandu_id, month, status, publication`; Layanan `search, posyandu_id, category`; Artikel `search, category, status`.

## Kader — `auth, active, role:kader`, prefix `/kader`

| Resource | URI dasar | Aksi |
|---|---|---|
| Dashboard | `/kader` | GET |
| Jadwal | `/kader/jadwal` | index, create, store, show, edit, update (**tanpa destroy**) |
| Layanan | `/kader/layanan` | index, create, store, show, edit, update (**tanpa destroy**) |

Data selalu dibatasi `posyandu_id` akun; parameter `posyandu_id` dari request diabaikan.
