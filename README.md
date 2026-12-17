# laravel-test-landingpage

Proyek Laravel 13 sederhana dengan halaman landing page, login, register, dan dashboard bawaan Livewire Starter Kit.

## Halaman yang Tersedia

- **Landing Page (`/`)**: Halaman utama berisi ringkasan fitur, pratinjau struktur form login dan register, serta navigasi ke halaman masuk, daftar, dan dashboard.
- **Login (`/login`)**: Form masuk dengan input `email` dan `password`.
- **Register (`/register`)**: Form pendaftaran dengan input `email`, `password`, dan `password_confirmation` (Ulangi Password). Nama pengguna dibuat otomatis dari prefix email dan dapat diubah di pengaturan profil.
- **Dashboard (`/dashboard`)**: Dashboard bawaan Laravel 13 Livewire Starter Kit beserta menu pengaturan akun (`/settings/profile`, `/settings/appearance`, `/settings/security`).

## Menjalankan Proyek Secara Lokal

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

## Akun Bawaan (Seeder)

Menjalankan `php artisan db:seed` (atau `php artisan migrate --seed`) membuat akun uji berikut:

| Email | Password |
| :--- | :--- |
| `admin@example.com` | `password` |
| `user@example.com` | `password` |

## Pengujian

```bash
composer test
```
