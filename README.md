# Miáo — Laravel 13 + MySQL

Sistem informasi manajemen produktivitas berbasis web (Pemrograman Internet, 26STIE05X020).

## Kebutuhan
- PHP 8.5.13 atau lebih baru (minimal 8.4.1, karena composer.lock dibuat dengan PHP 8.5)
- Composer 2
- MySQL / MariaDB (bawaan Laragon)

## Menjalankan di Laragon
1. Ekstrak folder ini ke `C:\laragon\www\Miao_UAS`.
2. Buat database kosong bernama `miao_uas` (Laragon > Database).
3. Buka Terminal Laragon di folder project, lalu jalankan:
   ```
   composer install
   copy .env.example .env
   php artisan key:generate
   php artisan migrate
   php artisan serve
   ```
4. Buka http://127.0.0.1:8000

## Catatan
- Zona waktu aplikasi: `Asia/Makassar` (atur lewat `APP_TIMEZONE` di `.env`).
- Session dan cache memakai driver `file`.
- Login dibatasi 5 percobaan per menit.
- Untuk hosting: `APP_ENV=production`, `APP_DEBUG=false`, lalu `php artisan migrate --force`
  dan `php artisan config:cache`.
