# Troubleshooting

## Tampilan halaman polos (tanpa warna, border, atau font)

- Pastikan `frontend/js/tailwind-config.js` dimuat **sebelum** script CDN Tailwind di `<head>`.
- Pastikan ukuran file `tailwind-config.js` sekitar 2 KB. Jika jauh lebih kecil, isinya belum lengkap.
- Muat ulang paksa dengan **Ctrl+F5** agar tidak memakai cache.
- Di Console jalankan `getComputedStyle(document.body).backgroundColor`. Hasil `rgb(245, 241, 232)` berarti konfigurasi berjalan.

## Halaman frontend tidak bisa dibuka (connection refused)

Server frontend belum berjalan. Jalankan Live Server dari folder `api`.

## Error 404 untuk file frontend

Server dijalankan dari folder yang salah. Gunakan folder `api` sebagai root. Pastikan juga nama file sama persis dengan yang dipanggil di `js/config.js`, termasuk huruf besar dan kecil.

## "blocked by CORS policy"

- Pastikan `config/cors.php` berisi alamat frontend (`http://127.0.0.1:5500`).
- Jalankan `php artisan config:clear`.
- Restart `php artisan serve`.

## Respons berupa HTML dengan status 200 atau 302

Header `Accept: application/json` tidak dikirim. Laravel lalu mengalihkan respons error ke halaman depan. Tambahkan header tersebut di Postman atau HTTP client lain. Frontend sudah menambahkannya otomatis.

## 401 Unauthorized

Token tidak ada, sudah kedaluwarsa, atau tidak valid. Login ulang. Frontend menghapus token secara otomatis dan mengarahkan ke halaman login.

## 403 Forbidden

Login sebagai `user`, tetapi endpoint hanya untuk `creator`. Login dengan akun creator dari `CreatorSeeder`.

## Gambar cover tidak muncul

1. Pastikan `APP_URL` di `.env` sesuai alamat server, lalu jalankan `php artisan config:clear`.
2. Pastikan `php artisan storage:link` sudah dijalankan. Di Windows, link `public/storage` harus berupa junction atau symbolic link ke `storage/app/public`.
3. Buka URL cover langsung di browser. Jika 404, pastikan file ada di `storage/app/public/`.

## Unggahan gagal

- Batas `upload_max_filesize` dan `post_max_size` di `php.ini` harus minimal 10 MB. Cek dengan `php -i | grep -E "upload_max_filesize|post_max_size"`.
- File harus berformat JPG, PNG, atau WEBP dan berukuran maksimal 10 MB.

## Error 500 saat menjalankan `artisan`

Biasanya `APP_KEY` belum dibuat atau dependensi belum terpasang. Jalankan:

```bash
composer install
php artisan key:generate
php artisan config:clear
```

## Migration gagal karena tabel sudah ada

Database sudah berisi tabel tersebut. Gunakan `php artisan migrate:fresh --seed` untuk membuat ulang dari awal. Perintah ini menghapus semua data.