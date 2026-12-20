# Database

## Tabel

| Tabel | Isi | Kolom utama |
|---|---|---|
| `users` | Akun pengguna | `id`, `name`, `email`, `password`, `role` (default `user`) |
| `media` | Katalog media | `id`, `title` (unik), `category`, `creator`, `year`, `studio`, `country`, `genre`, `total_volumes`, `duration_minutes`, `total_chapters`, `thumbnail_path` |
| `media_user` | Pivot koleksi | `media_id`, `user_id`, `unique(media_id, user_id)` |

Relasi:

- Satu user bisa mengoleksi banyak media, dan satu media bisa dikoleksi banyak user. Relasi ini memakai `belongsToMany` lewat tabel `media_user`.
- Jika media atau user dihapus, baris di `media_user` ikut terhapus (`cascadeOnDelete`).

## Migration

Migration adalah file PHP yang mendefinisikan struktur tabel. Lokasi: `api/database/migrations/`.

| File | Membuat |
|---|---|
| `0001_01_01_000000_create_users_table.php` | Tabel `users` |
| `0001_01_01_000001_create_cache_table.php` | Tabel cache |
| `0001_01_01_000002_create_jobs_table.php` | Tabel jobs |
| `..._create_media_table.php` | Tabel `media` |
| `..._create_media_user_table.php` | Tabel pivot `media_user` |
| `2026_12_06_000001_add_role_to_users_table.php` | Kolom `role` pada `users` |
| `2026_12_06_000002_add_thumbnail_path_to_media_table.php` | Kolom `thumbnail_path` pada `media` |

Menjalankan migration:

```bash
php artisan migrate                 # menambah tabel yang belum ada
php artisan migrate:fresh --seed    # menghapus semua data, lalu mengisi ulang
```

## Seeder

| Seeder | Isi |
|---|---|
| `DatabaseSeeder` | Memanggil `CreatorSeeder`, lalu membuat 3 user contoh dan 6 media contoh dengan relasi koleksi |
| `CreatorSeeder` | Membuat akun creator dari `CREATOR_EMAIL` dan `CREATOR_PASSWORD` |

Data contoh:

- User A mengoleksi 6 media, user B mengoleksi 3 media, dan user C belum mengoleksi apa pun.
- Media contoh: Sousou no Frieren, Moving, Ao no Hako (Blue Box), 86: Eighty-Six, Kusuriya no Hitorigoto, dan Sakamoto Days.

## Akun contoh

Hanya untuk pengembangan lokal.

| Peran | Email | Password | Sumber |
|---|---|---|---|
| User | `a@example.com` | `password` | `DatabaseSeeder` |
| User | `b@example.com` | `password` | `DatabaseSeeder` |
| User | `c@example.com` | `password` | `DatabaseSeeder` |
| Creator | Nilai `CREATOR_EMAIL` | Nilai `CREATOR_PASSWORD` | `CreatorSeeder` |

Akun user juga bisa dibuat lewat halaman Daftar. Akun creator hanya bisa dibuat lewat seeder, karena role tidak bisa dipilih saat mendaftar.

## Memeriksa isi database

```bash
php artisan tinker --execute="echo App\Models\Media::count() . ' media, ' . App\Models\User::count() . ' user';"
```