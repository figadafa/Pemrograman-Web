# FlipPlay

FlipPlay adalah aplikasi perpustakaan media digital (Anime, Drama, Manga, Light Novel) yang dibangun dengan Laravel 12 dan Tailwind CSS.

## Cara Instalasi

1. Masuk ke folder `api`:
   ```bash
   cd api
   ```
2. Salin file `.env.example` menjadi `.env` dan buat application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Install dependensi PHP dan Node.js:
   ```bash
   composer install
   npm install
   ```
4. Jalankan migrasi dan seeder database dev:
   ```bash
   php artisan migrate:fresh --seed
   ```

## Cara Menjalankan

1. Jalankan development server Laravel:
   ```bash
   php artisan serve
   ```
2. Jalankan build asset Vite (di terminal terpisah):
   ```bash
   npm run dev
   ```

## Daftar Halaman Web (Blade)

- `GET /` - Redirect ke Katalog (`/media`)
- `GET /media` - Katalog media (dengan pencarian `?search=`)
- `GET /media/create` - Formulir tambah media baru
- `GET /media/{media}` - Detail media & manajemen koleksi
- `GET /koleksi` - Koleksi pribadi per pengguna (`?user=id`)

## Daftar Endpoint API (JSON)

- `GET /api/media` - Daftar media (dengan `?search=`, pagination)
- `POST /api/media` - Tambah media baru
- `GET /api/media/{media}` - Detail media beserta relasi users
- `PUT/PATCH /api/media/{media}` - Ubah media
- `DELETE /api/media/{media}` - Hapus media
- `GET /api/users/{user}/collection` - Lihat koleksi pengguna
- `POST /api/users/{user}/collection` - Tambah media ke koleksi pengguna (body: `{ "media_id": n }`)
- `DELETE /api/users/{user}/collection/{media}` - Hapus media dari koleksi pengguna
