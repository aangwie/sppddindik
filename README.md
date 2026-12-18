# 🚀 Aplikasi SPPD Lembaga (Sistem Perintah Perjalanan Dinas)

Aplikasi berbasis web untuk memanajemen penerbitan Surat Perintah Perjalanan Dinas (SPPD), Surat Tugas (SPT), dan Laporan Perjalanan Dinas secara otomatis dan terintegrasi untuk instansi/lembaga.

Aplikasi ini mendukung **Multi-User** (Superadmin & Admin Lembaga) dan dilengkapi fitur cetak PDF sesuai standar format dinas.

![Status](https://img.shields.io/badge/Status-Production_Ready-green)
![Framework](https://img.shields.io/badge/Laravel-11%2F12-red)
![Style](https://img.shields.io/badge/Tailwind-CSS-blue)

## ✨ Fitur Unggulan

### 🔐 Hak Akses & Keamanan
* **Superadmin:** Mengelola Master Data (Jabatan, Golongan), Data Lembaga, Pengaturan SMTP, dan Update Aplikasi.
* **Admin Lembaga:** Mengelola Data Pegawai, Membuat SPPD, dan Cetak Laporan khusus lembagnya sendiri.
* **Fitur Lupa Password:** Reset password via Email (SMTP Dinamis).
* **Enkripsi:** Password terenkripsi menggunakan Bcrypt; kredensial SMTP dan token sensitif dienkripsi at-rest.
* **Perlindungan Keamanan:** Rate limiting login/reset password, token reset password ter-hash & kedaluwarsa, header keamanan (CSP, HSTS, X-Frame-Options), isolasi data antar lembaga, dan validasi input ketat.

### 🏢 Manajemen Data
* **Master Data:** Jabatan, Pangkat/Golongan (Terpusat).
* **Data Pegawai:** Lengkap dengan NIP, Jabatan, dan Golongan.
* **Profil Pemda & Lembaga:** Logo Pemda, Kop Surat, dan Kode Lembaga yang dapat disesuaikan.

### 📄 Persuratan (SPPD)
* **Penomoran Otomatis:** Format nomor surat dinamis sesuai kode lembaga.
* **Cetak PDF Resmi (4 Halaman):**
    1.  Halaman SPPD (Depan).
    2.  Halaman Pengesahan (Belakang).
    3.  Surat Perintah Tugas (SPT).
    4.  Laporan Perjalanan Dinas.
* **Tanda Tangan Dinamis:** Menyesuaikan pejabat penandatangan (Kepala Lembaga/Plt/An.).

### ⚙️ Utilitas Sistem
* **Tools Pemeliharaan:** Bersihkan cache/config dan jalankan migrasi dari dashboard dengan konfirmasi password superadmin. Pembaruan kode aplikasi dilakukan melalui proses deployment terkontrol (SSH/CI-CD).
* **SMTP Setting UI:** Konfigurasi email server langsung dari dashboard tanpa edit `.env` (password tidak pernah ditampilkan kembali).

---

## 🛠️ Teknologi yang Digunakan

* **Backend:** Laravel Framework (PHP 8.2+)
* **Frontend:** Blade Templates, Tailwind CSS (via CDN), Alpine.js
* **Database:** MySQL / MariaDB
* **PDF Generator:** `barryvdh/laravel-dompdf`
* **Version Control:** Git

---

## 💻 Persyaratan Sistem (Server Requirements)

Sebelum menginstal, pastikan server/komputer Anda memiliki:
* PHP >= 8.1
* Composer
* MySQL Database
* Git
* Ekstensi PHP: BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML.

---

## 🚀 Instalasi (Localhost)

Ikuti langkah-langkah ini untuk menjalankan aplikasi di komputer lokal:

### 1. Clone Repository
```bash
git clone [https://github.com/username-anda/sppd-sekolah.git](https://github.com/username-anda/sppd-sekolah.git)
cd sppd-sekolah
```
### 2. Install Dependencies
```bash
composer install
```
### 3. Konfigurasi Environment
Duplikat file `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```
Buka file `.env` dan atur koneksi database:
```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_sppd
DB_USERNAME=root
DB_PASSWORD=
```
### 4. Generate Key & Storage Link
Generate Key & Storage Link
```bash
php artisan key:generate
php artisan storage:link
```
### 5. Migrasi & Seeder (PENTING)
Jalankan migrasi terlebih dahulu:
```bash
php artisan migrate
```
Untuk membuat akun superadmin awal tanpa menaruh kredensial di source code, set variabel berikut di `.env`:
```bash
SEED_SUPERADMIN_EMAIL=admin@domain-anda.go.id
SEED_SUPERADMIN_PASSWORD=gunakan-password-kuat-minimal-10-karakter
```
Lalu jalankan:
```bash
php artisan db:seed
```
Pengaturan SMTP dapat diisi melalui menu **Pengaturan Email** setelah login, atau melalui variabel `MAIL_*` di `.env`.

### 6. Jalankan Aplikasi
```bash
php artisan serve
```
Akses aplikasi di: http://localhost:8000

---
### 🌐 Petunjuk Deployment (Hosting / cPanel)
Untuk hosting tanpa akses terminal (Shared Hosting), disarankan menggunakan struktur folder terpisah:
1. Folder `laravel_sppd`: Letakkan seluruh file project (kecuali isi folder `public`) di folder sejajar `public_html`.
2. Folder `public_html`: Pindahkan isi folder `public` dari project ke sini.
3. Edit `index.php`: Sesuaikan path require di `public_html/index.php` agar mengarah ke folder `laravel_sppd`.

### Pembaruan Aplikasi
Pembaruan kode dilakukan melalui terminal/SSH server atau pipeline CI/CD, bukan melalui endpoint web. Jalankan `git pull`, `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force`, dan `php artisan optimize` sesuai prosedur deployment Anda.
---
### Developed with ❤️ using Laravel