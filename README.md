# Sistem Manajemen Klub & Gaji — UAS Keamanan Sistem Informasi

Aplikasi web manajemen data klub, pemain, karyawan, dan penggajian berbasis **Laravel 12** dan **Filament 3** yang dijalankan dalam lingkungan **Docker**, dibuat untuk UAS Keamanan Sistem Informasi dengan fokus pada kontrol akses, perlindungan data sensitif, dan jejak audit.

## Fitur Utama

- **Manajemen Data (CRUD):** Pengelolaan data Club, Pemain, Karyawan, dan Gaji melalui controller Laravel dan panel admin Filament.
- **Proteksi Data Gaji Sensitif:** Verifikasi password tambahan sebelum membuka detail data gaji (`gajis/{gaji}/show-secure`).
- **Role & Permission (RBAC):** Pengaturan hak akses berbasis peran menggunakan **Filament Shield**.
- **Audit Log Aktivitas:** Pencatatan aktivitas pengguna melalui **Filament Logger** beserta widget **Latest Access Logs** di dashboard admin.
- **HTTPS Lokal dengan Nginx:** Konfigurasi reverse proxy Nginx dengan redirect otomatis HTTP ke HTTPS (`uassuryawan.test`).

## Teknologi

- **Framework:** Laravel 12, Filament 3, Livewire
- **Keamanan & Logging:** Filament Shield, Filament Logger
- **Infrastruktur:** Docker, Docker Compose, Nginx, MariaDB 10.11, PHP 8.2+

## Menjalankan Dengan Docker

Prasyarat: **Docker Desktop** dan **[mkcert](https://github.com/FiloSottile/mkcert)** (jika ingin membuat ulang sertifikat lokal).

1. Tambahkan entri berikut ke berkas `hosts` di perangkat kamu:
   ```text
   127.0.0.1 uassuryawan.test
   ```
2. Buat berkas `.env` di direktori utama repositori dengan isi:
   ```env
   COMPOSE_PROJECT_NAME=uassuryawan
   PROJECT_NAME=uassuryawan
   ```
3. Jalankan kontainer Docker:
   ```bash
   docker compose up -d --build
   ```
4. Jalankan migrasi dan seeder database (Club, Pemain, Karyawan, Gaji, Role, dan User awal):
   ```bash
   docker compose exec php php artisan migrate --seed
   ```
5. Buka `https://uassuryawan.test/admin` di browser.

## Dokumentasi Tambahan

Laporan analisis keamanan tersedia pada berkas [`Laporan_analisis.pdf`](./Laporan_analisis.pdf).
