# FlipPlay API

Backend Laravel 12 untuk FlipPlay. Frontend berada di folder `frontend/` di dalam folder ini.

Dokumentasi lengkap: [../../README.md](../../README.md)

## Mulai cepat

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Setelah itu, buka `frontend/katalog/Katalog.html` lewat Live Server dengan folder ini sebagai root.
