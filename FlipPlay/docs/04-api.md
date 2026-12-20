# API

Base URL: `http://127.0.0.1:8000/api`

Semua respons berformat JSON. Sertakan header `Accept: application/json` pada setiap request agar Laravel membalas JSON, bukan halaman HTML.

## Autentikasi

Login menghasilkan token JWT. Kirim token di header:

```
Authorization: Bearer <token>
```

## Peran

| Peran | Akses |
|---|---|
| Tamu (tanpa login) | Melihat katalog dan detail media |
| `user` | Semua di atas, plus mengelola koleksi sendiri |
| `creator` | Semua di atas, plus mengelola media di `/creator/media` |

## Daftar endpoint

| Method | Endpoint | Auth | Peran | Keterangan |
|---|---|---|---|---|
| POST | `/auth/register` | Tidak | Tamu | Daftar akun baru dengan peran `user` |
| POST | `/auth/login` | Tidak | Tamu | Mengembalikan `token` dan `user` |
| GET | `/auth/me` | Token | Semua yang login | Data user yang sedang login |
| POST | `/auth/logout` | Token | Semua yang login | Mencabut token |
| GET | `/media` | Tidak | Semua | Daftar media, 10 per halaman. Parameter: `page`, `search` |
| GET | `/media/{id}` | Tidak | Semua | Detail media, termasuk `users` yang mengoleksi |
| GET | `/creator/media` | Token | `creator` | Daftar media, 10 per halaman |
| POST | `/creator/media` | Token | `creator` | Tambah media. Form-data, dapat disertai `thumbnail` |
| GET | `/creator/media/{id}` | Token | `creator` | Detail media untuk form ubah |
| PATCH | `/creator/media/{id}` | Token | `creator` | Ubah media. Jika ada file, kirim POST dengan `_method=PATCH` |
| DELETE | `/creator/media/{id}` | Token | `creator` | Hapus media |
| GET | `/users/{user}/collection` | Token | Pemilik | Koleksi user |
| POST | `/users/{user}/collection` | Token | Pemilik | Tambah ke koleksi. Body: `media_id` |
| DELETE | `/users/{user}/collection/{media}` | Token | Pemilik | Hapus dari koleksi |

Pemilik berarti hanya user yang sedang login yang bisa mengubah koleksinya sendiri. Mengubah koleksi user lain menghasilkan 403.

Untuk memastikan daftar ini sesuai dengan kode:

```bash
php artisan route:list --path=api
```

## Bentuk respons

| Endpoint | Status | Respons |
|---|---|---|
| `POST /auth/login` | 200 | `{ "message", "user", "token" }` |
| `POST /auth/register` | 201 | `{ "message", "user" }` |
| `GET /auth/me` | 200 | `{ "user": {...} }` |
| `POST /auth/logout` | 200 | `{ "message" }` |
| `GET /media` | 200 | `{ "data": [...], "links", "meta" }` |
| `GET /media/{id}` | 200 | `{ "data": {...} }` |
| `POST /creator/media` | 201 | `{ "data": {...} }` |
| `PATCH /creator/media/{id}` | 200 | `{ "data": {...} }` |
| `DELETE /creator/media/{id}` | 200 | `{ "message": "Media berhasil dihapus" }` |
| `GET /users/{id}/collection` | 200 | `{ "data": { "id", "name", "media": [...] } }` |
| `POST /users/{id}/collection` | 201 | `{ "message": "Ditambahkan ke koleksi" }` |
| `DELETE /users/{id}/collection/{media}` | 200 | `{ "message": "Dihapus dari koleksi" }` |

## Kode status

| Status | Arti |
|---|---|
| 200 | Berhasil |
| 201 | Data baru berhasil dibuat |
| 401 | Belum login, atau token tidak valid |
| 403 | Sudah login, tetapi peran atau kepemilikan tidak sesuai |
| 404 | Data tidak ditemukan |
| 409 | Data sudah ada (misalnya media sudah ada di koleksi) |
| 422 | Validasi gagal. Pesan per field ada di `errors` |

Contoh respons 422:

```json
{
  "message": "Judul media sudah ada",
  "errors": {
    "title": ["Judul media sudah ada"]
  }
}
```

## Aturan validasi media

| Field | Aturan |
|---|---|
| `title` | Wajib, maksimal 255 karakter, unik |
| `category` | Wajib: `Anime`, `Drama`, `Manga`, atau `Light Novel` |
| `creator` | Wajib, maksimal 255 karakter |
| `year` | Wajib, angka 1900 sampai 2100 |
| `thumbnail` | Opsional, JPG, PNG, atau WEBP, maksimal 10 MB |
| Lainnya | Opsional: `studio`, `country`, `genre`, `total_volumes`, `duration_minutes`, `total_chapters` |