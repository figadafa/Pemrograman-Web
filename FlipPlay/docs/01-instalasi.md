# Instalasi

Panduan ini menjalankan FlipPlay di komputer lokal.

## Prasyarat

| Kebutuhan | Versi | Catatan |
|---|---|---|
| PHP | 8.2 atau lebih baru | Cek dengan `php -v` |
| Composer | Terbaru | Untuk mengunduh dependensi PHP |
| Editor | Bebas | VS Code dengan extension **Live Server** memudahkan menjalankan frontend |
| Database | SQLite (bawaan) | MySQL bisa dipakai, lihat [02-konfigurasi.md](02-konfigurasi.md) |

Tidak perlu Node.js atau npm. Frontend berupa HTML dan JavaScript biasa, dan Tailwind dimuat dari CDN.

## 1. Masuk ke folder backend

```bash
cd FlipPlay/api
```

## 2. Instal dependensi

```bash
composer install
```

## 3. Siapkan file `.env`

```bash
cp .env.example .env          # Windows PowerShell: copy .env.example .env
php artisan key:generate
php artisan jwt:secret
```

Lalu sesuaikan nilai berikut di `.env`:

```
APP_URL=http://127.0.0.1:8000
CREATOR_EMAIL=creator@example.com
CREATOR_PASSWORD=ganti-dengan-password-pilihan
```

Penjelasan setiap variabel ada di [02-konfigurasi.md](02-konfigurasi.md).

## 4. Buat database dan isi data contoh

```bash
php artisan migrate --seed
```

Perintah ini membuat tabel dan mengisi data contoh. Untuk mengulang dari awal, gunakan `php artisan migrate:fresh --seed`. Perintah ini menghapus semua data.

## 5. Buat link untuk file cover

```bash
php artisan storage:link
```

Jika muncul pesan `link already exists`, link sudah ada dan tidak perlu dibuat ulang.

## 6. Jalankan backend

```bash
php artisan serve
```

Backend berjalan di `http://127.0.0.1:8000`. Biarkan proses ini berjalan selama memakai aplikasi.

## 7. Jalankan frontend

1. Buka folder `api` di editor.
2. Klik kanan `frontend/katalog/Katalog.html`, lalu pilih **Open with Live Server**.
3. Alamat yang muncul biasanya `http://127.0.0.1:5500/frontend/katalog/Katalog.html`.

Jika memakai server lain selain Live Server, tambahkan alamatnya ke `allowed_origins` di `config/cors.php` (lihat [02-konfigurasi.md](02-konfigurasi.md)).

## Verifikasi

Buka `http://127.0.0.1:8000/api/media` di browser. Respons harus berupa JSON dengan `data` berisi daftar media.