# Frontend

Frontend berada di `api/frontend/` dan berupa halaman HTML dengan JavaScript modul. Tidak ada proses build.

## Struktur

```
api/frontend/
├── js/                     kode bersama, dipakai semua halaman
│   ├── config.js           alamat API dan daftar halaman
│   ├── tailwind-config.js  warna, font, dan spacing
│   ├── api.js              satu-satunya fungsi untuk request ke backend
│   ├── session.js          token, peran, guard, dan penanganan 401/403
│   ├── layout.js           header dan footer, menu sesuai peran
│   └── ui.js               kartu, badge, pagination, dan error per field
├── katalog/                daftar media (halaman utama)
├── detail-media/           detail, tambah atau hapus koleksi, aksi creator
├── koleksi/                "Koleksi Saya": koleksi user yang sedang login
├── login/                  masuk (menampilkan pesan jika sesi berakhir)
├── register/               daftar akun baru
├── creator-studio/         daftar karya creator, hapus lewat dialog konfirmasi
├── form-konten/            tambah dan ubah media (satu halaman)
└── akses-ditolak/          ditampilkan jika user membuka halaman creator
```

## Alur halaman

| Dari | Aksi | Tujuan |
|---|---|---|
| Katalog | Klik kartu | Detail |
| Detail (tamu) | Klik "Masuk untuk menyimpan" | Login |
| Detail (login) | Klik "Tambah ke Koleksi" | Tombol berubah menjadi "Hapus dari Koleksi" |
| Koleksi Saya | Dibuka tanpa login | Login |
| Login | Berhasil | Halaman sebelumnya, atau katalog |
| Halaman yang butuh login | Sesi berakhir (401) | Login dengan pesan sesi berakhir |
| Creator Studio | Dibuka tanpa login | Login |
| Creator Studio | Dibuka sebagai `user` | Akses ditolak |
| Creator Studio | Tambah atau ubah | Form konten |
| Form konten | Simpan berhasil | Tetap di halaman dengan pesan sukses |

## Aturan kode

- Semua request lewat `api.js`. Jangan memanggil `fetch` langsung dari halaman, kecuali untuk login.
- Teks dari API selalu dimasukkan lewat `textContent`, bukan `innerHTML`, agar aman dari XSS.
- Error validasi (422) ditampilkan di bawah field yang sesuai lewat `showFieldErrors` di `ui.js`.
- `config.js` menghitung lokasi folder frontend dari posisi file-nya sendiri, sehingga tidak bergantung pada folder root server.

## Menjalankan

Jalankan frontend dengan server statis, misalnya Live Server di VS Code. Buka folder `api` sebagai root, lalu buka `frontend/katalog/Katalog.html`.

Pastikan tab Console tidak menampilkan error merah.