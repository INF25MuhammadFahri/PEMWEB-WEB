# PEMWEB-WEB — SIBATA (Laravel 13)

Sistem Informasi Tata Lahan Sawah Jawa Barat (SIBATA) untuk pemetaan dan evaluasi kelayakan alih fungsi lahan sawah menjadi kawasan Data Center AI, dimigrasi dari Node.js/Express ke Laravel 13.

## Menjalankan Proyek

1. Salin `.env.example` menjadi `.env` dan sesuaikan konfigurasi database MySQL (`DB_DATABASE=sibata_db`).
2. Jalankan instalasi & migrasi:
   ```bash
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```
3. Akun default hasil seeder:
   - Admin/Manager: username `admin`, password `admin`
   - Viewer: username `joko`, password `uong`
