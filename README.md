# FlipPlay

FlipPlay adalah platform perpustakaan media digital untuk **Anime, Drama, Manga, dan Light Novel**. Pengguna bisa menelusuri katalog, menyimpan media ke koleksi pribadi, dan (untuk creator) mengelola katalog. Proyek ini dibangun sebagai tugas praktikum **Pemrograman Web** semester 6, Program Studi Informatika, Universitas Muhammadiyah Malang.

Backend memakai REST API Laravel 12 dengan autentikasi JWT. Frontend memakai HTML dan JavaScript modul tanpa framework, dengan Tailwind CSS.

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | Laravel 12, PHP 8.2+, JWT (`tymon/jwt-auth`) |
| Database | SQLite (bawaan), dapat diganti MySQL |
| Frontend | HTML, JavaScript modul, Tailwind CSS (CDN) |
| Pengujian | PHPUnit (`php artisan test`), Postman |

## Struktur repository

```
Pemrograman-Web/
├── README.md        dokumen ini
└── FlipPlay/
    ├── README.md    ringkasan proyek
    ├── DESIGN.md    panduan desain antarmuka
    ├── docs/        dokumentasi lengkap
    └── api/         backend Laravel dan frontend
        ├── app/, config/, database/, routes/, tests/
        ├── frontend/                  antarmuka (HTML + JavaScript)
        └── FLIPPLAY.postman_collection.json
```

## Instalasi dan konfigurasi

### Prasyarat

- PHP 8.2 atau lebih baru (cek dengan `php -v`)
- Composer
- Editor dengan extension **Live Server** (disarankan VS Code) untuk menjalankan frontend

Tidak perlu Node.js atau npm.

### Langkah instalasi backend

Jalankan perintah berikut dari folder `FlipPlay/api`:

```bash
cd FlipPlay/api
composer install
cp .env.example .env          # Windows PowerShell: copy .env.example .env
php artisan key:generate
php artisan jwt:secret
```

Buka file `.env`, lalu isi atau sesuaikan variabel berikut:

| Variabel | Keterangan |
|---|---|
| `APP_URL` | Isi `http://127.0.0.1:8000`. Nilai bawaan `http://localhost` sebaiknya diganti |
| `CREATOR_EMAIL` | Email akun creator yang akan dibuat oleh seeder |
| `CREATOR_PASSWORD` | Password akun creator (pilih sendiri, jangan dibagikan) |

Lalu jalankan:

```bash
php artisan migrate --seed    # membuat tabel dan data contoh
php artisan storage:link      # agar file cover bisa diakses
php artisan serve             # backend berjalan di http://127.0.0.1:8000
```

Biarkan perintah `php artisan serve` tetap berjalan selama menggunakan aplikasi.

### Menjalankan frontend

1. Buka folder `FlipPlay/api` di VS Code.
2. Klik kanan `frontend/katalog/Katalog.html`, lalu pilih **Open with Live Server**.
3. Alamat yang muncul biasanya `http://127.0.0.1:5500/frontend/katalog/Katalog.html`.

Jika memakai alamat lain, tambahkan alamat tersebut ke `allowed_origins` di `config/cors.php`, lalu jalankan `php artisan config:clear`.

Akun contoh dan detail konfigurasi lain ada di [dokumentasi instalasi](FlipPlay/docs/01-instalasi.md) dan [dokumentasi database](FlipPlay/docs/03-database.md).

## Fitur dan cara penggunaan

| Fitur | Peran | Cara menggunakan |
|---|---|---|
| Katalog media | Semua (tanpa login) | Buka halaman katalog. Gunakan kotak pencarian untuk mencari judul, atau tombol kategori untuk memfilter. Gunakan tombol Sebelumnya dan Berikutnya untuk berpindah halaman |
| Detail media | Semua | Klik kartu media di katalog. Halaman detail menampilkan informasi lengkap dan daftar pengguna yang mengoleksi media tersebut |
| Registrasi | Tamu | Buka halaman Daftar, isi nama, email, dan password (minimal 8 karakter), lalu kirim |
| Login dan logout | Tamu dan user | Buka halaman Login dan masukkan email serta password. Tombol Logout ada di header |
| Koleksi pribadi | User | Di halaman detail, klik "Tambah ke Koleksi". Untuk melihat daftar koleksi, buka menu "Koleksi Saya" |
| Creator Studio | Creator | Setelah login sebagai creator, buka menu "Creator Studio" untuk melihat semua karya |
| Tambah media | Creator | Di Creator Studio, klik "Tambah Konten", isi formulir, lalu unggah cover (opsional, JPG/PNG/WEBP maksimal 10 MB) |
| Ubah media | Creator | Di Creator Studio, klik "Edit" pada karya yang dipilih, ubah data, lalu simpan |
| Hapus media | Creator | Di Creator Studio, klik "Hapus", lalu konfirmasi di dialog |
| Pembatasan akses | Semua | User yang membuka Creator Studio akan diarahkan ke halaman akses ditolak. Tamu diarahkan ke halaman login |

Peran `user` dibuat saat registrasi. Peran `creator` hanya bisa dibuat lewat seeder, dengan nilai dari `CREATOR_EMAIL` dan `CREATOR_PASSWORD`.

## Pengujian API

Collection Postman ada di `FlipPlay/api/FLIPPLAY.postman_collection.json`. Impor file ini ke Postman, lalu buat environment dengan variabel `base_url` berisi `http://127.0.0.1:8000/api`.

Tes otomatis backend dijalankan dengan:

```bash
cd FlipPlay/api
php artisan test
```

Daftar endpoint lengkap ada di [dokumentasi API](FlipPlay/docs/04-api.md).

## Dokumentasi lengkap

| Topik | Tautan |
|---|---|
| Instalasi | [FlipPlay/docs/01-instalasi.md](FlipPlay/docs/01-instalasi.md) |
| Konfigurasi | [FlipPlay/docs/02-konfigurasi.md](FlipPlay/docs/02-konfigurasi.md) |
| Database | [FlipPlay/docs/03-database.md](FlipPlay/docs/03-database.md) |
| API | [FlipPlay/docs/04-api.md](FlipPlay/docs/04-api.md) |
| Frontend | [FlipPlay/docs/05-frontend.md](FlipPlay/docs/05-frontend.md) |
| Troubleshooting | [FlipPlay/docs/06-troubleshooting.md](FlipPlay/docs/06-troubleshooting.md) |
| Pengujian | [FlipPlay/docs/07-pengujian.md](FlipPlay/docs/07-pengujian.md) |

## Pembaruan pasca-UAP

### Deskripsi Development Challenge

*Akan diisi setelah UAP selesai.* Berisi deskripsi singkat fitur baru yang dikembangkan sesuai Development Challenge.

### Fitur yang belum selesai

*Akan diisi setelah UAP selesai, jika ada.* Berisi daftar fitur atau bagian implementasi yang belum selesai atau masih memiliki kendala.

## Lisensi

Belum ditentukan.