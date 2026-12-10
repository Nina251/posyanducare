# Desain Keamanan — PosyanduCare

| Ancaman | Kontrol | Lokasi | Diuji di |
|---|---|---|---|
| Akses tanpa login | Middleware `auth` → redirect `/login` | `routes/web.php`, `bootstrap/app.php` | AuthenticationTest |
| Akses lintas peran | Middleware `role:admin|kader` → 403 | `EnsureUserHasRole` | AuthorizationTest |
| Akun nonaktif masih bersesi | Middleware `active` logout + invalidate session | `EnsureUserIsActive` | AuthenticationTest |
| IDOR (Kader membuka data Posyandu lain) | Policy membandingkan `posyandu_id` (int cast) | `SchedulePolicy`, `ServicePolicy` | KaderScopeTest, SecurityTest |
| Tampering `posyandu_id` | Service memakai `$actor->posyandu_id` untuk Kader; Kader FormRequest tidak memvalidasi/menerima field | `ScheduleService`, `ServiceManagementService` | KaderScopeTest |
| Kader menghapus data | Tidak ada route destroy Kader; Policy `delete` hanya Admin | routes, Policy | AuthorizationTest |
| Mass assignment | `role`, `posyandu_id`, `is_active` (User), `posyandu_id/created_by/updated_by`, `author_id/slug` tidak `$fillable`; diisi via `forceFill` di repository | Models | SecurityTest |
| SQL injection | Eloquent binding; LIKE di-escape `addcslashes`; filter enum dicek `in_array(values)`; input array diabaikan | Repositories, `Controller::filters()` | SecurityTest |
| XSS | Blade `{{ }}` escaping; konten artikel disanitasi allowlist (Symfony HtmlSanitizer) saat disimpan; `{!! !!}` hanya untuk konten tersanitasi | `ArticleContentSanitizer` | SecurityTest, ArticleManagementTest, SupportTest |
| CSRF | Middleware `ValidateCsrfToken` (grup web); `@csrf` di semua form | Laravel | SecurityTest, uji HTTP (419) |
| Brute force login | RateLimiter 5 kali/60 dtk per email+IP + `throttle:10,1` route | `AuthService` | AuthenticationTest |
| Enumerasi akun | Pesan generik "Email atau password tidak sesuai."; `Hash::check` dummy | `AuthService` | AuthenticationTest |
| Session fixation | `session()->regenerate()` setelah login; invalidate saat logout | `AuthService` | — |
| Password | Cast `hashed` (bcrypt); minimal 8 karakter huruf+angka; ubah password wajib `current_password` | `User`, FormRequests | SecurityTest, ProfileTest |
| Upload berbahaya | `image`, `mimes:jpg,jpeg,png`, batas KB dari config; nama file acak (`store()`) | FormRequests, `ImageStorage` | PosyanduManagementTest, ProfileTest |
| Kredensial di repo | Password demo hanya di `.env` (`SEED_*`), `.env.example` kosong; seeder membuat password acak bila kosong | `config/posyanducare.php`, seeders | — |
| Integritas data | FK RESTRICT/SET NULL, UNIQUE, CHECK (MySQL) | migrations | DatabaseIntegrityTest + uji manual MySQL |
