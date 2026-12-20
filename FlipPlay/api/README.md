# FlipPlay

Platform perpustakaan media digital untuk **Anime, Drama, Manga, dan Light Novel**. Dibangun dengan REST API Laravel 12 dan frontend JavaScript tanpa framework.

## Fitur

- **Katalog publik**: daftar media dengan pencarian dan pagination, bisa diakses tanpa login.
- **Autentikasi**: daftar, masuk, dan keluar menggunakan token JWT.
- **Dua peran**:
  - `user` mengelola koleksi pribadi.
  - `creator` mengelola katalog (tambah, ubah, dan hapus media).
- **Koleksi pribadi**: user menambah dan menghapus media dari koleksinya sendiri.
- **Cover media**: creator mengunggah gambar sampul (JPG, PNG, WEBP, maks 10 MB).

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | Laravel 12, PHP 8.2+, JWT |
| Database | SQLite (default), dapat diganti MySQL atau PostgreSQL |
| Frontend | HTML, JavaScript modul, Tailwind CSS (CDN) |

## Struktur folder

```
FlipPlay/
├── README.md        dokumen ini
├── DESIGN.md        panduan desain antarmuka
├── docs/            dokumentasi lengkap
└── api/             backend Laravel dan frontend
    ├── app/, config/, database/, routes/, tests/
    └── frontend/    antarmuka (HTML, JavaScript, Tailwind)
```

## Dokumentasi

| Topik | Isi | Tautan |
|---|---|---|
| Instalasi | Menjalankan backend dan frontend | [docs/01-instalasi.md](docs/01-instalasi.md) |
| Konfigurasi | Folder `config` dan variabel `.env` | [docs/02-konfigurasi.md](docs/02-konfigurasi.md) |
| Database | Tabel, migration, seeder, dan akun contoh | [docs/03-database.md](docs/03-database.md) |
| API | Endpoint, autentikasi, role, dan respons | [docs/04-api.md](docs/04-api.md) |
| Frontend | Struktur halaman dan alur | [docs/05-frontend.md](docs/05-frontend.md) |
| Troubleshooting | Masalah umum dan solusinya | [docs/06-troubleshooting.md](docs/06-troubleshooting.md) |
| Pengujian | Tes otomatis dan checklist manual | [docs/07-pengujian.md](docs/07-pengujian.md) |

## Memulai cepat

```bash
cd FlipPlay/api
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Lalu buka `frontend/katalog/Katalog.html` lewat Live Server. Panduan lengkap ada di [docs/01-instalasi.md](docs/01-instalasi.md).

## Tentang proyek

FlipPlay dibuat sebagai tugas praktikum **Pemrograman Web** semester 6, Program Studi Informatika, **Universitas Muhammadiyah Malang**.

## Lisensi

Belum ditentukan.
