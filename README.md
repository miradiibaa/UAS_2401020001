# UAS Praktikum Pemrograman Web - Paket A (Reservasi Ruang Kampus)
Amira Azza Nuuradiba - 2401020001

## Menjalankan (PHP 8.2+, ekstensi pdo_sqlite)
Jika folder vendor tidak ada: `composer install`

    copy .env.example .env        (Linux/Mac: cp)
    php artisan key:generate
    type nul > database\database.sqlite   (Linux/Mac: touch database/database.sqlite)
    php artisan migrate:fresh --seed
    php artisan serve

Buka http://127.0.0.1:8000. Akun uji lokal: admin@example.test, pemohon_1@example.test, pemohon_2@example.test.
Kata sandi: Password123!

## Uji
    php artisan test

Catatan: starter disusun sendiri dari ketentuan soal.
