# PEMWEB-WEB — AGRIDATA (Laravel 13)

**AGRIDATA (Sistem Informasi Tata Lahan Pertanian & Kesiapan Data Center AI Jawa Barat)** adalah aplikasi web berbasis **Laravel 13** untuk pemetaan, pendataan, dan evaluasi kelayakan alih fungsi lahan sawah menjadi kawasan Data Center AI dengan mempertimbangkan regulasi LP2B (UU No. 41/2009), profil risiko bencana, dan kedekatan infrastruktur teknis.

---

## Prasyarat Sistem

- **PHP** `^8.3` (dikembangkan dan diuji pada **PHP 8.4.14**)
- **Composer** (`2.x`)
- **MySQL** (`8.x` / MariaDB)
- **Node.js & npm** *(opsional, hanya jika ingin memodifikasi asset Vite)*

---

## Petunjuk Instalasi & Menjalankan Proyek

1. **Clone repository:**
   ```bash
   git clone https://github.com/INF25MuhammadFahri/PEMWEB-WEB.git
   cd PEMWEB-WEB
   ```

2. **Instalasi dependency PHP (Composer):**
   ```bash
   composer install
   ```

3. **Konfigurasi file environment (`.env`):**
   Salin file `.env.example` menjadi `.env`, lalu generate `APP_KEY`:
   - **Windows (PowerShell / CMD):**
     ```powershell
     copy .env.example .env
     php artisan key:generate
     ```
   - **Linux / macOS:**
     ```bash
     cp .env.example .env
     php artisan key:generate
     ```

4. **Siapkan database MySQL:**
   Pastikan service MySQL berjalan, lalu buat database `agridata_db`:
   ```sql
   CREATE DATABASE IF NOT EXISTS agridata_db;
   ```
   Sesuaikan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di file `.env` jika berbeda dengan pengaturan lokal Anda.

5. **Jalankan Migration & Seeder:**
   Perintah berikut akan membuat seluruh tabel (`users`, `kabupaten_kota`, `wilayah`, `pemilik`, `status_lahan`, `data_sawah`, `infrastruktur`, `sawah_infrastruktur`, `kandidat_lokasi`) beserta data awal:
   ```bash
   php artisan migrate --seed
   ```

6. **Jalankan server lokal Laravel:**
   ```bash
   php artisan serve
   ```
   Buka browser dan akses **`http://127.0.0.1:8000`**.

---

## Akun Default (Hasil Seeder)

| Peran | Username | Password | Hak Akses |
| :--- | :--- | :--- | :--- |
| Admin / Manager | `admin` | `admin` | Dashboard, Panel Admin (`/admin`), Manajemen Akun (`/account_manager`), Profil (`/user_account`) |
| Viewer | `joko` | `uong` | Dashboard, Profil Akun (`/user_account`) |

---

## Pengujian (Testing)

Untuk menjalankan test suite (menggunakan konfigurasi SQLite in-memory di `phpunit.xml`):

```bash
php artisan test
```

---

## Video Presentasi & Demonstrasi
Tonton video presentasi tugas akhir Kelompok 8 (Kelas B) melalui tautan berikut:
https://youtu.be/tSmeIsr9KOo

---

## Anggota Kelompok 8 (Kelas B - Informatika UNTIRTA)
- Muhammad Fahri (3337250021)
- Fauzan Al-Anshori (3337250066)
- Muhamad Hafidz Pratama (3337250092)
- Mohammad Fachri Amrullah (3337250096)
- Muhammad Rafli Zidaie Rahmani (3337250156)
