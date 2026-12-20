# Pengujian

## 1. Tes otomatis (PHPUnit)

Tes backend ada di `api/tests/Feature/MediaApiTest.php`. Tes mencakup daftar dan pencarian media, tambah dan validasi duplikat, pembatasan peran, detail, ubah, hapus, serta koleksi (termasuk respons 409).

```bash
cd FlipPlay/api
php artisan test
```

## 2. Pengujian API manual

Gunakan Postman, Insomnia, atau curl. Buat environment dengan variabel `base_url` = `http://127.0.0.1:8000/api`.

| No | Skenario | Method dan endpoint | Hasil yang diharapkan |
|---|---|---|---|
| 1 | Daftar media | GET `/media` | 200, ada `data` dan `meta` |
| 2 | Cari judul | GET `/media?search=a` | 200, hanya judul yang cocok |
| 3 | Detail media | GET `/media/1` | 200, ada `users` |
| 4 | Media tidak ada | GET `/media/9999` | 404 |
| 5 | Login salah | POST `/auth/login` dengan password salah | 401 |
| 6 | Login creator | POST `/auth/login` | 200, ada `token` |
| 7 | Tambah media tanpa login | POST `/creator/media` tanpa token | 401 |
| 8 | Tambah media sebagai user | POST `/creator/media` dengan token user | 403 |
| 9 | Tambah media valid | POST `/creator/media` (form-data) | 201 |
| 10 | Judul kosong | POST `/creator/media` dengan `title` kosong | 422 |
| 11 | Judul duplikat | POST `/creator/media` dengan judul yang sudah ada | 422 |
| 12 | Ubah media | POST `/creator/media/{id}` dengan `_method=PATCH` | 200 |
| 13 | Tambah ke koleksi | POST `/users/{id}/collection` dengan `media_id` | 201 |
| 14 | Tambah lagi | POST yang sama | 409 |
| 15 | Lihat koleksi | GET `/users/{id}/collection` | 200, ada `media` |
| 16 | Hapus dari koleksi | DELETE `/users/{id}/collection/{media}` | 200 |
| 17 | Hapus lagi | DELETE yang sama | 404 |
| 18 | Hapus media | DELETE `/creator/media/{id}` | 200 |

Contoh curl untuk login:

```bash
curl -X POST http://127.0.0.1:8000/api/auth/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"email":"a@example.com","password":"password"}'
```

## 3. Pengujian frontend

| Langkah | Hasil yang diharapkan |
|---|---|
| Buka katalog sebagai tamu | Daftar media tampil, pagination berfungsi |
| Login sebagai user | Menu Creator Studio tidak tampil, badge "User", menu "Koleksi Saya" tampil |
| Buka Creator Studio sebagai user | Halaman akses ditolak |
| Tambah ke koleksi dari detail | Tombol berubah menjadi "Hapus dari Koleksi" |
| Buka "Koleksi Saya" | Daftar koleksi user yang sedang login |
| Login sebagai creator lalu tambah konten | Pesan sukses, konten muncul di katalog |
| Hapus konten lalu pilih Batal | Tidak ada perubahan |
| Hapus konten lalu pilih Hapus | Konten hilang dari daftar |