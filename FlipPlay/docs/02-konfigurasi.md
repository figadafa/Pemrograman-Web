# Konfigurasi

Konfigurasi terbagi dua: file `.env` untuk nilai yang berbeda di setiap komputer, dan folder `config/` untuk aturan yang sama di semua lingkungan.

## Folder `api/config/`

| File | Fungsi | Catatan |
|---|---|---|
| `app.php` | Nama aplikasi, zona waktu, dan URL dasar | `APP_URL` dipakai untuk membuat URL cover |
| `auth.php` | Guard dan provider autentikasi | Guard `api` memakai token JWT |
| `cors.php` | Izin akses dari origin lain (browser) | Berisi origin Live Server |
| `database.php` | Koneksi database | Diatur lewat `DB_CONNECTION` di `.env` |
| `jwt.php` | Pengaturan token JWT | Masa berlaku dari `JWT_TTL` (menit) |
| `filesystems.php` | Lokasi penyimpanan file | Disk `public` untuk cover, diakses lewat `storage:link` |

## CORS

Browser memblokir halaman dari satu alamat memanggil API di alamat lain, kecuali API mengizinkannya. File `config/cors.php` berisi izin tersebut:

```php
'allowed_origins' => [
    'http://127.0.0.1:5500',
    'http://localhost:5500',
],
```

Jika frontend dijalankan di port lain, tambahkan alamatnya ke array ini, lalu jalankan `php artisan config:clear`.

## Variabel `.env`

| Variabel | Contoh | Fungsi |
|---|---|---|
| `APP_URL` | `http://127.0.0.1:8000` | Alamat dasar untuk URL cover. Nilai bawaan `http://localhost` sebaiknya diganti |
| `APP_KEY` | (hasil `key:generate`) | Kunci enkripsi Laravel. Jangan dibagikan |
| `DB_CONNECTION` | `sqlite` | Jenis database |
| `JWT_SECRET` | (hasil `jwt:secret`) | Kunci untuk menandatangani token |
| `JWT_TTL` | `60` | Masa berlaku token dalam menit |
| `CREATOR_EMAIL` | `creator@example.com` | Email akun creator dari `CreatorSeeder` |
| `CREATOR_PASSWORD` | (pilih sendiri) | Password akun creator |

Setelah mengubah `.env` atau file di `config/`, jalankan:

```bash
php artisan config:clear
```

## Catatan keamanan

- Jangan commit `.env` ke repositori. File ini sudah masuk `.gitignore`.
- Password pada data contoh hanya untuk lingkungan lokal. Ganti sebelum dipakai di mana pun selain komputer sendiri.
- Jika `CREATOR_EMAIL` atau `CREATOR_PASSWORD` kosong, `CreatorSeeder` hanya menampilkan peringatan dan akun creator tidak dibuat.