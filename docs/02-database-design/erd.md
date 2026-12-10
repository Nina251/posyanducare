# ERD — PosyanduCare

Diagram Mermaid ER. Notasi cardinality: `||` tepat satu, `o|` nol atau satu, `o{` nol atau banyak.

```mermaid
erDiagram
    POSYANDUS ||--o{ USERS : "menugaskan (kader)"
    POSYANDUS ||--o{ SCHEDULES : "memiliki"
    POSYANDUS ||--o{ SERVICES : "menyediakan"
    POSYANDUS |o--o{ ACTIVITY_LOGS : "konteks"
    USERS ||--o{ ARTICLES : "menulis (admin)"
    USERS |o--o{ SCHEDULES : "membuat (created_by)"
    USERS |o--o{ SCHEDULES : "mengubah (updated_by)"
    USERS |o--o{ SERVICES : "membuat (created_by)"
    USERS |o--o{ SERVICES : "mengubah (updated_by)"
    USERS |o--o{ ACTIVITY_LOGS : "melakukan"

    POSYANDUS {
        bigint id PK
        varchar name UK
        varchar slug UK
        text description
        varchar province
        varchar city
        varchar district
        varchar village
        varchar address
        varchar activity_location
        varchar contact_email "nullable"
        text additional_info "nullable"
        varchar photo_path "nullable"
        decimal latitude "nullable"
        decimal longitude "nullable"
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }
    USERS {
        bigint id PK
        varchar name
        varchar email UK
        varchar password
        enum role "admin|kader"
        bigint posyandu_id FK "nullable; wajib untuk kader"
        boolean is_active
        varchar avatar_path "nullable"
        timestamp last_login_at "nullable"
        varchar remember_token "nullable"
        timestamp created_at
        timestamp updated_at
    }
    SCHEDULES {
        bigint id PK
        bigint posyandu_id FK
        varchar title
        date date
        time start_time
        time end_time
        varchar location
        text description
        enum status "akan_datang|selesai|dibatalkan"
        enum publication_status "draft|published"
        bigint created_by FK "nullable"
        bigint updated_by FK "nullable"
        timestamp created_at
        timestamp updated_at
    }
    SERVICES {
        bigint id PK
        bigint posyandu_id FK
        varchar name "UK bersama posyandu_id"
        enum category
        text description
        text preparation "nullable"
        boolean is_active
        bigint created_by FK "nullable"
        bigint updated_by FK "nullable"
        timestamp created_at
        timestamp updated_at
    }
    ARTICLES {
        bigint id PK
        bigint author_id FK
        varchar title
        varchar slug UK
        varchar excerpt
        longtext content
        text sources
        enum category
        varchar thumbnail_preset "nullable"
        varchar thumbnail_path "nullable"
        enum status "draft|published"
        date published_at "nullable"
        timestamp created_at
        timestamp updated_at
    }
    ACTIVITY_LOGS {
        bigint id PK
        bigint user_id FK "nullable"
        varchar actor_name
        varchar actor_role
        bigint posyandu_id FK "nullable"
        varchar action
        varchar subject_type
        bigint subject_id "nullable, tanpa FK"
        varchar description
        timestamp created_at
    }
```

## Validasi internal ERD

| Pemeriksaan | Hasil |
|---|---|
| Semua entitas dari `entity-analysis.md` tersedia | ✅ 6 entitas bisnis |
| Kader → tepat satu Posyandu (BR-005) | ✅ `users.posyandu_id` satu kolom; wajib untuk kader via CHECK |
| Admin tidak terikat Posyandu (BR-004) | ✅ `posyandu_id` NULL untuk admin via CHECK |
| Jadwal & layanan → tepat satu Posyandu (BR-013) | ✅ `posyandu_id` NOT NULL |
| Artikel umum, tanpa Posyandu (BR-012) | ✅ tidak ada `posyandu_id` |
| Setiap FK menunjuk tabel induk yang benar | ✅ lihat `constraints.md` |
| Tidak ada siklus FK yang menyulitkan urutan migrasi | ✅ `posyandus` tidak mereferensi `users`; urutan: posyandus → users → schedules/services/articles → activity_logs |
| Relasi bertentangan | Tidak ditemukan |
