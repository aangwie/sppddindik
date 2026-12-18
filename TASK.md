# TASK — Audit Remediation SPPD

Dokumen ini mencatat implementasi perbaikan prioritas audit keamanan pada aplikasi Laravel SPPD di repositori ini.

**Status:** implementasi lokal selesai, perubahan belum di-commit/di-push.  
**Verifikasi lokal:** `php artisan test` — **21 test lulus (178 assertion)**; migrasi SQLite sementara berhasil; `php artisan route:list` berhasil; `bash scripts/security-scan.sh` lulus.  
**Catatan:** database lokal `.env` (MySQL) sengaja tidak diubah. Migrasi perlu dijalankan saat deployment.

---

## 1. Prioritas 0–72 Jam

### K-01 — Hapus DB dump dari Git dan rencanakan rotasi kredensial

Sudah dilakukan:
- Menghapus `database/sppd_sekolah.sql` dari tracking Git (`git rm`, staging deletion).
- Menghapus file debug `public/fix_storage.php`.
- Menambahkan perlindungan di `.gitignore` agar dump/backup database tidak ikut ter-commit (`*.sql`, `*.sql.gz`, `database/backups/`, `storage/app/backups/`).
- Mengamankan `.env.example` dengan default produksi yang lebih ketat:
  - `APP_ENV=production`, `APP_DEBUG=false`, `LOG_LEVEL=warning`
  - `SESSION_ENCRYPT=true`, `SESSION_SECURE_COOKIE=true`
  - `ALLOW_PUBLIC_REGISTRATION=false`
  - kredensial seed (`SEED_SUPERADMIN_EMAIL`, `SEED_SUPERADMIN_PASSWORD`) dikosongkan
- Menghapus kredensial hardcoded dari `DatabaseSeeder`, `SmtpSeeder`, dan dokumentasi README:
  - `DatabaseSeeder` hanya membuat superadmin jika `SEED_SUPERADMIN_EMAIL` dan `SEED_SUPERADMIN_PASSWORD` diisi melalui environment; password minimal 10 karakter.
  - `SmtpSeeder` hanya mengisi konfigurasi SMTP dari environment `MAIL_*` dan dilewati jika `MAIL_HOST` kosong.
  - README tidak lagi mencantumkan akun/password default dan menjelaskan prosedur seed/env.
- Menambahkan header keamanan tambahan di `public/.htaccess` sebagai lapisan pertahanan server.

**Belum bisa dilakukan dari kode lokal (wajib saat deployment):** menghapus dump dari *riwayat* Git dan rotasi kredensial yang sudah terlanjur terekspos. Langkah manual ada di bagian [Langkah Wajib Pasca-Deploy](#langkah-wajib-pasca-deploy).

### K-02 — Amankan alur reset password dan autentikasi

Sudah dilakukan:
- Migrasi `2026_12_18_000300_harden_password_reset_tokens.php`:
  - Menambah kolom `expires_at` pada `password_reset_tokens`.
  - Menghapus seluruh token reset lama (plaintext) serta menginvalidasi sesi dan `remember_token` lama agar token bocor tidak dapat dipakai.
- `ForgotPasswordController` ditulis ulang:
  - Token acak dibuat di memori, yang disimpan hanya **hash** (`Hash::make`) di database.
  - Token berlaku **60 menit** dan dihapus setelah dipakai/kedaluwarsa.
  - Respons permintaan reset selalu generik (tidak membocorkan apakah email terdaftar atau tidak).
  - Perubahan password dilakukan dalam transaksi + `lockForUpdate`.
  - Reset password menginvalidasi seluruh sesi user dan merotasi `remember_token`.
  - Kegagalan pengiriman email tidak membocorkan detail ke pengguna.
- Rate limiting pada `routes/web.php`:
  - Login: 5 percobaan/menit
  - Registrasi: 3 percobaan/menit
  - Lupa password: 3 percobaan/menit
  - Reset password: 5 percobaan/menit
- Kebijakan password terpusat di `app/Support/PasswordPolicy.php`: minimal **10 karakter**, mengandung huruf dan angka. Diterapkan pada registrasi, reset password, reset password oleh superadmin, dan ganti password profil.
- Registrasi publik dinonaktifkan secara default melalui `config/app.php` (`ALLOW_PUBLIC_REGISTRATION=false`). Jika diaktifkan:
  - Validasi ketat kode lembaga (`regex`, unik, tidak boleh memakai kode yang sudah dihapus/tombstone).
  - Validasi email unik, nama, alamat, dan kebijakan password.
  - Transaksi pembuatan lembaga + user admin lembaga.
- Perubahan email/password pada profil admin lembaga dan profil superadmin mewajibkan `current_password`; sesi lain diinvalidasi saat email/password berubah (`SessionSecurity::invalidateOtherSessions`).
- Superadmin yang mereset password admin lembaga juga menginvalidasi sesi user tersebut dan menghapus token reset terkait.
- Form login/register/reset menyesuaikan atribut `autocomplete`, `minlength`, dan teks kebijakan password.
- Konfigurasi sesi: `secure` cookie default `true` saat `APP_ENV=production` (`config/session.php`).

### K-03 — Perbaiki stored XSS

Sudah dilakukan:
- Menghapus interpolasi Blade ke dalam handler inline `onsubmit="..."` pada form hapus lembaga di `resources/views/admin/lembaga/index.blade.php`.
  - Konfirmasi sekarang memakai atribut `data-confirm` yang di-escape oleh Blade.
- Menghapus seluruh inline event handler (`onsubmit`, `onchange`, `onclick`, `onerror`) dari view dan memindahkan perilakunya ke file eksternal `public/js/app.js`:
  - Konfirmasi submit berbasis `data-confirm`
  - Auto-submit (`data-auto-submit`)
  - Redirect tahun (`data-year-redirect`)
  - Preview gambar (`data-image-preview`)
  - Tambah/hapus baris dinamis (`data-row-add`, `data-row-remove`, `data-row-number`)
  - Copy nilai (`data-copy-value-from`, `data-copy-value-to`)
- Menambahkan `app/Http/Middleware/SecurityHeaders.php` dan mendaftarkannya secara global di `bootstrap/app.php`:
  - CSP per-request dengan nonce (`$cspNonce` dibagikan ke view)
  - `X-Content-Type-Options: nosniff`
  - `X-Frame-Options: SAMEORIGIN`
  - `Referrer-Policy: strict-origin-when-cross-origin`
  - `Permissions-Policy: camera=(), microphone=(), geolocation=()`
  - `Strict-Transport-Security` hanya saat request HTTPS
- Layout `layouts/app.blade.php` dan `layouts/auth.blade.php`:
  - Semua inline `<script>` memakai nonce.
  - Aset CDN di-pin ke versi spesifik dan diberi **SRI (integrity)** + `crossorigin="anonymous"`: Tailwind browser, Alpine.js, SweetAlert2, jQuery, DataTables + Responsive, Select2.
  - Script internal `public/js/app.js` dimuat dari origin sendiri.
- Semua view lain yang memiliki `<script>` inline (Dasar Hukum, Pemda, KOP Khusus, SPPD, Surat Tugas Khusus, Pegawai Edit) diberi nonce.
- Menghapus `onerror` inline di `welcome.blade.php`, mengganti placeholder logo eksternal `via.placeholder.com` dengan aset lokal `public/images/logo-placeholder.svg`.
- Placeholder dan pesan validasi password di view disesuaikan dengan kebijakan minimal 10 karakter.

**Catatan CSP saat ini:** `script-src` masih mengizinkan `'unsafe-eval'` karena build standar Alpine/CDN membutuhkannya, dan `style-src` masih mengizinkan `'unsafe-inline'` untuk Tailwind browser CDN serta style dinamis. Roadmap peningkatan ada di bagian [Roadmap](#roadmap-berkelanjutan).

---

## 2. Prioritas Minggu Pertama

### T-01 s.d. T-04 — Isolasi tenant dan kontrol akses data

Sudah dilakukan:
- Menambahkan trait global scope `app/Models/Concerns/BelongsToTenant.php`:
  - Untuk user `admin_lembaga`, query Eloquent otomatis dibatasi `kode_lembaga` milik user.
  - Diterapkan pada model `Lembaga`, `Pegawai`, `Sppd`, `KopKhusus`, dan `DasarHukum`.
- Menambahkan Policies:
  - `app/Policies/LembagaPolicy.php` (khusus superadmin)
  - `app/Policies/PegawaiPolicy.php` (admin lembaga, hanya tenant sendiri)
  - `app/Policies/SppdPolicy.php` (admin lembaga tenant sendiri atau superadmin; aksi `view`, `update`, `delete`, `print`)
  - `app/Policies/KopKhususPolicy.php` (admin lembaga tenant sendiri)
- `PegawaiController`:
  - Hanya `admin_lembaga` yang boleh mengakses menu data pegawai (superadmin ditolak 403).
  - Query edit/update/destroy dibatasi `kode_lembaga` user + `Gate::authorize`.
  - Hanya field tervalidasi yang disimpan; `kode_lembaga` selalu dari user login.
- `SppdController`:
  - Role gate (`admin_lembaga` atau `superadmin`) pada semua aksi.
  - Semua query edit/update/destroy/print dibatasi tenant untuk admin lembaga.
  - Validasi `pegawai_ids.*` menggunakan `Rule::exists` dengan syarat `kode_lembaga` sesuai tenant SPPD/lembaga terpilih.
  - Payload dibangun eksplisit; `kode_lembaga`, `jenis`, dan `status` tidak dapat dimanipulasi dari request dan ditetapkan server.
  - Validasi nomor surat unik per `(kode_lembaga, jenis, nomor_surat)` dan tanggal kembali >= tanggal berangkat.
  - Simpan/update/delete dalam transaksi; hapus SPPD juga membersihkan pivot `sppd_pegawai`.
  - Dukungan superadmin memilih lembaga melalui parameter `kode_lembaga` dengan validasi keberadaan lembaga.
- `SuratTugasKhususController`:
  - Role gate khusus `admin_lembaga`.
  - Validasi `kop_khusus_id` dan `pegawai_ids.*` dibatasi ke tenant yang sama.
  - Payload eksplisit; `kode_lembaga`, `jenis='khusus'`, dan `status='Baru'` ditetapkan server.
  - Nomor surat unik per tenant/jenis; update/delete/print dibatasi tenant; transaksi + pembersihan pivot.
- `KopKhususController`:
  - Role gate dan `Gate::authorize`; query serta upload/hapus logo dibatasi tenant.
- `DasarHukumController`:
  - `getLembaga` menolak admin lembaga yang mencoba memilih/mengubah sesi ke kode lembaga lain (403); superadmin tetap boleh memilih lembaga.
  - Update lintas tenant sudah ditolak 403, validasi array dasar hukum diperketat.
- `LembagaController`:
  - `Gate::authorize('manage', Lembaga::class)` pada semua aksi superadmin.
  - Hapus lembaga dijalankan dalam transaksi dan membersihkan data terkait: sesi, token reset, pivot SPPD, SPPD, pegawai, kop khusus + file logo, dasar hukum, user, lalu lembaga.
  - Menulis tombstone ke tabel `lembaga_tombstones` agar kode lembaga yang sudah dihapus tidak dapat diregistrasi ulang.
- `PegawaiController`, `MasterDataController`, `SmtpController`, `LembagaProfileController`, `SuperadminProfileController` menggunakan validasi dan payload eksplisit; model `Sppd` dan model terkait menggunakan `$fillable` yang ketat (menghapus `$guarded` longgar).
- Migrasi `2026_12_18_000330_add_status_to_sppds_table.php`:
  - Menambah kolom `status` default `Baru`.
  - Membuat indeks unik `(kode_lembaga, jenis, nomor_surat)` hanya jika tidak ada data duplikat; jika duplikat masih ada, migrasi memberi log peringatan agar dibersihkan dulu.
- Routes resource `sppd` dan `pegawai` tidak lagi mengekspos route `show` yang tidak memiliki method controller.

### T-05 / T-06 — Rahasia di database dan file sensitif

Sudah dilakukan:
- `SmtpSetting`:
  - Kolom `mail_password` memakai cast khusus `app/Casts/EncryptedSecret.php` yang mengenkripsi saat disimpan, mendekripsi saat dibaca, dan tetap membaca plaintext lama sebelum migrasi (fallback aman).
  - `mail_password` masuk `$hidden` sehingga tidak ikut serialisasi.
- `AppSetting`:
  - `getSecret($key)` / `setSecret($key, $value)` menggunakan `Crypt` untuk membaca/menulis rahasia terenkripsi, dengan fallback plaintext untuk kompatibilitas data lama.
- Migrasi `2026_12_18_000320_encrypt_secrets_at_rest.php`:
  - Mengenkripsi nilai lama yang masih plaintext pada `app_settings` (`github_token`) dan `smtp_settings.mail_password` tanpa mendekripsi ganda.
  - `down()` sengaja tidak mengembalikan rahasia menjadi plaintext.
- `SmtpController` / view `admin/smtp/index.blade.php`:
  - Password SMTP lama **tidak pernah ditampilkan kembali** ke form.
  - Field password kosong berarti mempertahankan password lama; hanya diisi jika ingin mengganti.
  - Validasi field SMTP diperketat; tidak menerima field di luar daftar tervalidasi.
- `resources/views/lembaga/pengaturan.blade.php` menambahkan field `current_password` yang wajib saat mengubah email/password.
- Menghapus `public/fix_storage.php` (file debug yang berpotensi disalahgunakan).
- README diperbarui: menghapus klaim/akun default dan menjelaskan seed berbasis environment serta deployment update manual.

### T-07 — Kunci/nonaktifkan endpoint update berbahaya

Sudah dilakukan:
- `AppUpdateController` disederhanakan drastis:
  - Menghapus seluruh aksi lama yang berisiko (`git pull`, `shell_exec`, symlink/copy `public_html`, simpan token, dan endpoint proses update otomatis).
  - Hanya menyisakan `index` (informasi pembaruan manual) dan `maintenance`.
- `maintenance` hanya menerima tiga aksi aman: `clear-config`, `clear-cache`, `migrate`.
- Setiap aksi maintenance wajib password superadmin saat ini melalui `MaintenanceRequest`:
  - `action` harus salah satu dari tiga nilai di atas.
  - `current_password` wajib dan harus valid.
  - Hanya bisa diakses role superadmin (middleware `IsSuperadmin` + authorize FormRequest).
- Route lama dihapus; route baru:
  - `GET /update-aplikasi` → `app.update.index`
  - `POST /update-aplikasi/maintenance` → `app.update.maintenance`
- View `resources/views/admin/update/index.blade.php` ditulis ulang: tidak ada lagi form/JS yang memanggil route lama atau menampilkan shell token.
- Semua aksi tetap berada di balik CSRF dan konfirmasi `data-confirm`.

---

## 3. Prioritas Sprint Berikutnya (S-01 s.d. S-09)

Implementasi yang sudah masuk pada sprint ini:
- **Auth hardening (S-01/S-02):**
  - Rate limiting login/register/forgot/reset.
  - Password policy konsisten (min. 10, huruf + angka).
  - Registrasi publik mati secara default + tombstone kode lembaga.
  - `current_password` untuk perubahan email/password profil.
  - Invalidasi sesi + rotasi `remember_token` saat reset/ganti password.
  - `SESSION_ENCRYPT=true` dan `SESSION_SECURE_COOKIE=true` di `.env.example`; default secure cookie di production; `SessionSecurity` helper.
- **Header keamanan & CSP (S-03):**
  - Middleware `SecurityHeaders` global; CSP nonce per request; HSTS pada HTTPS; header keamanan lain; `.htaccess` tambahan.
  - CDN di-pin versi + SRI; inline script diberi nonce; inline event handler dihapus dan diganti `public/js/app.js`.
- **Validasi input (S-04):**
  - FormRequest `StorePegawaiRequest`, `UpdatePegawaiRequest`, `MaintenanceRequest`.
  - Validasi ketat dan payload eksplisit di controller; `Rule::exists` ber-scope tenant; `$fillable` ketat; `validated()` dipakai untuk field yang disimpan.
  - Validasi `nomor_surat` unik per tenant/jenis dan tanggal perjalanan.
- **State field / transisi awal (S-05):**
  - Menambahkan kolom `status` default `Baru` pada `sppds` dan konstanta `Sppd::STATUS_BARU`.
  - `kode_lembaga`, `jenis`, dan `status` ditetapkan server; request tidak dapat mengubahnya.
  - **Catatan:** alur persetujuan/transisi status lengkap (mis. draft → diajukan → disetujui → selesai) belum diimplementasikan karena membutuhkan keputusan bisnis; kolom dan kontrol server sudah disiapkan sebagai fondasi.
- **Pembersihan file debug (S-06):**
  - `public/fix_storage.php` dihapus.
  - Inline `onerror` dan placeholder eksternal dibersihkan.
  - View update tidak lagi memuat UI/script lama.
- **Hardening lain (S-07 s.d. S-09):**
  - Session cookie aman, regenerasi session saat login, invalidasi session saat logout/perubahan kredensial.
  - Validasi tambahan pada controller master data, profil, reset password, dan upload logo.
  - Migrasi mengamankan token reset lama, sesi lama, dan rahasia plaintext.
  - Validasi email reset menggunakan pesan generik untuk mencegah enumerasi akun.

---

## 4. Prioritas Berkelanjutan

### Policies, global scope, FormRequests
- Policies baru: `LembagaPolicy`, `PegawaiPolicy`, `SppdPolicy`, `KopKhususPolicy`.
- Global tenant scope: `App\Models\Concerns\BelongsToTenant` diterapkan pada lima model inti.
- FormRequests: `StorePegawaiRequest`, `UpdatePegawaiRequest`, `MaintenanceRequest`.
- Controller keamanan utama menambahkan pengecekan role/gate eksplisit selain scope query.

### Cross-tenant & security regression tests
- `tests/Feature/SecurityHardeningTest.php`:
  - Redirect root + header keamanan + kecocokan nonce CSP.
  - Registrasi publik default mati; validasi password, tombstone, dan registrasi valid.
  - Rate limit login.
  - Reset password: token ter-hash, expiry, token kedaluwarsa, password lemah, penghapusan token, invalidasi sesi, rotasi remember token.
  - Enkripsi + penyembunyian password SMTP, password kosong tidak menimpa password lama, `AppSetting` secret + fallback plaintext lama.
  - Route update berbahaya dihapus; maintenance hanya superadmin + `current_password` + aksi aman.
  - Stored XSS pada nama lembaga ter-escape dan form memakai `data-confirm`.
- `tests/Feature/TenantIsolationTest.php`:
  - Admin lembaga tidak bisa melihat/mengubah/menghapus pegawai, SPPD, surat tugas khusus, kop khusus, atau dasar hukum milik tenant lain.
  - Validasi cross-tenant `pegawai_ids` dan `kop_khusus_id`.
  - Mass assignment `kode_lembaga`/`jenis`/`status` tidak berpengaruh; pivot SPPD tetap benar.
  - Superadmin ditolak dari menu khusus admin lembaga; admin lembaga ditolak dari menu superadmin.
  - Hapus lembaga membersihkan seluruh data terkait dan membuat tombstone yang memblokir registrasi ulang.
- `tests/Feature/ExampleTest.php` disesuaikan: route `/` memang redirect ke login.
- `phpunit.xml` dikonfigurasi memakai SQLite in-memory agar test tidak menyentuh database lokal.

### Secret scanning, SAST ringan, dan CI
- `scripts/security-scan.sh`: pemindaian pola secret umum pada file yang dilacak/untracked non-ignore Git.
- `.github/workflows/security-ci.yml`:
  - `composer install`
  - secret scan
  - `php -l` untuk seluruh file PHP di `app`, `bootstrap`, `config`, `database`, `routes`, `tests`
  - `composer audit` (informasional, tidak memblokir karena ketergantungan upstream)
  - test suite `php artisan test` dengan SQLite in-memory dan `APP_KEY` acak per run CI.

### Roadmap penguatan lanjutan
- Ganti CDN Tailwind/Alpine dengan build lokal/self-hosted; hapus `'unsafe-eval'` dan `style-src 'unsafe-inline'` dari CSP setelah migrasi ke build yang tidak membutuhkan eval.
- Tambahkan SAST yang lebih kuat (Semgrep/PHPStan) dan secret scanning khusus (gitleaks) di CI.
- Implementasikan state machine persetujuan SPPD secara lengkap sesuai kebutuhan bisnis (transisi status, aktor yang berwenang, audit trail).
- Tambahkan audit log perubahan data sensitif dan monitoring login gagal.
- Pertimbangkan kebijakan rotasi kunci enkripsi (`APP_KEY`) dan manajemen secret terpusat.

---

## 5. Daftar Migrasi Baru

1. `database/migrations/2026_12_18_000300_harden_password_reset_tokens.php`
   - Menambah `expires_at`, mengosongkan token reset lama, sesi, dan `remember_token`.
2. `database/migrations/2026_12_18_000310_add_lembaga_tombstones_table.php`
   - Membuat tabel `lembaga_tombstones`.
3. `database/migrations/2026_12_18_000320_encrypt_secrets_at_rest.php`
   - Mengenkripsi `app_settings.value` untuk `github_token` dan `smtp_settings.mail_password` yang masih plaintext.
4. `database/migrations/2026_12_18_000330_add_status_to_sppds_table.php`
   - Menambah `status` default `Baru` dan indeks unik `(kode_lembaga, jenis, nomor_surat)` bila tidak ada duplikat.

### Menjalankan migrasi & verifikasi
```bash
# Di lingkungan target (setelah backup database)
php artisan migrate --force

# Verifikasi lokal
php artisan route:list
php artisan test
bash scripts/security-scan.sh
```

Jika `sppds` sudah memiliki data duplikat `(kode_lembaga, jenis, nomor_surat)`, migrasi `000330` akan melewati pembuatan indeks unik dan mencatat peringatan di log. Bersihkan duplikat terlebih dahulu, lalu buat indeks unik secara manual atau jalankan ulang proses migrasi yang sesuai.

---

## Langkah Wajib Pasca-Deploy

### 1. Backup dan deployment aplikasi
- Backup database produksi sebelum menjalankan migrasi.
- Deploy kode, jalankan `composer install --no-dev --optimize-autoloader`, lalu `php artisan migrate --force`.
- Setelah perubahan konfigurasi/session:
  - `SESSION_ENCRYPT=true` dan `SESSION_SECURE_COOKIE=true` akan membuat sesi lama tidak berlaku; pengguna perlu login ulang.
  - Pastikan HTTPS aktif sebelum memaksa cookie secure.
- Jangan menaruh `.env` produksi ke Git.

### 2. Penanganan `APP_KEY` dan rahasia terenkripsi
- Migrasi `000320` mengenkripsi rahasia lama memakai `APP_KEY` yang aktif saat migrasi dijalankan.
- Jika `APP_KEY` **tidak dirotasi**, migrasi cukup dijalankan dan password SMTP/token GitHub lama tetap dapat dibaca.
- Jika `APP_KEY` **dirotasi**, lakukan hati-hati:
  1. Jalankan migrasi dengan `APP_KEY` lama terlebih dahulu (atau pastikan seluruh rahasia sudah dalam bentuk plaintext sebelum rotasi).
  2. Ganti `APP_KEY`.
  3. Masukkan ulang password SMTP melalui menu **Pengaturan Email** dan token terkait melalui mekanisme yang sesuai agar dienkripsi dengan kunci baru.
  - Jangan hanya mengganti `APP_KEY` tanpa memasukkan ulang rahasia karena data terenkripsi dengan kunci lama tidak dapat didekripsi.
- File `.env` lokal tidak diubah pada pekerjaan ini; pastikan konfigurasi produksi mengikuti `.env.example`.

### 3. Hapus dump dari riwayat Git (wajib, tidak cukup `git rm`)
File `database/sppd_sekolah.sql` sudah dihapus dari working tree/index, tetapi **masih ada di riwayat commit lama** (salah satunya commit `a146f28`). Remote: `https://github.com/aangwie/sppddindik.git`.

Langkah yang perlu dilakukan operator repositori:
1. Buat backup mirror/clone repositori dan koordinasikan dengan seluruh kolaborator agar tidak ada push selama penulisan ulang sejarah.
2. Gunakan `git filter-repo` atau BFG Repo-Cleaner untuk menghapus path `database/sppd_sekolah.sql` (dan file sensitif lain seperti `public/fix_storage.php`) dari **seluruh riwayat**, lalu bersihkan reflog/gc.
3. Force-push branch yang sudah dibersihkan ke remote.
4. Minta semua kolaborator melakukan clone ulang atau reset keras ke riwayat baru; hapus fork/cache/PR lama yang masih menyimpan objek lama.
5. Jika repositori publik/pernah diakses pihak tidak berwenang, anggap seluruh kredensial yang pernah ada di dump sudah bocor.

### 4. Rotasi kredensial yang terlanjur terekspos
Segera rotasi semua kredensial yang pernah ada di dump, seeder lama, atau riwayat Git:
- Password user database MySQL dan user database lain yang pernah dipakai aplikasi.
- Password akun admin lembaga dan superadmin yang pernah dibuat dari seeder default.
- Password SMTP/email dan token layanan email.
- GitHub Personal Access Token (PAT) yang pernah disimpan di pengaturan aplikasi atau riwayat.
- `APP_KEY` bila pernah ikut terekspos (ikuti prosedur rotasi di atas dan masukkan ulang rahasia terenkripsi).
- Kredensial lain yang muncul di file dump/backup (hosting, SSH, FTP, panel, dan sebagainya).
- Pastikan `database/sppd_sekolah.sql` tidak ada lagi di artifact CI, cache server, atau folder backup yang dapat diakses publik.

---

## Ringkasan File Penting yang Ditambahkan/Diubah

Baru:
- `app/Casts/EncryptedSecret.php`
- `app/Http/Middleware/SecurityHeaders.php`
- `app/Http/Requests/MaintenanceRequest.php`
- `app/Http/Requests/StorePegawaiRequest.php`
- `app/Http/Requests/UpdatePegawaiRequest.php`
- `app/Models/Concerns/BelongsToTenant.php`
- `app/Policies/LembagaPolicy.php`
- `app/Policies/PegawaiPolicy.php`
- `app/Policies/SppdPolicy.php`
- `app/Policies/KopKhususPolicy.php`
- `app/Support/PasswordPolicy.php`
- `app/Support/SessionSecurity.php`
- 4 migrasi pada bagian [Daftar Migrasi Baru](#5-daftar-migrasi-baru)
- `public/js/app.js`
- `public/images/logo-placeholder.svg`
- `scripts/security-scan.sh`
- `.github/workflows/security-ci.yml`
- `tests/Concerns/CreatesTenantFixtures.php`
- `tests/Feature/SecurityHardeningTest.php`
- `tests/Feature/TenantIsolationTest.php`

Dihapus:
- `database/sppd_sekolah.sql` (dari index Git)
- `public/fix_storage.php`

Diubah antara lain:
- Controller: `AuthController`, `ForgotPasswordController`, `LembagaController`, `LembagaProfileController`, `SuperadminProfileController`, `PegawaiController`, `SppdController`, `SuratTugasKhususController`, `KopKhususController`, `DasarHukumController`, `MasterDataController`, `SmtpController`, `AppUpdateController`.
- Model: `Sppd`, `SmtpSetting`, `AppSetting`, `Pegawai`, `Lembaga`, `KopKhusus`, `DasarHukum`, `Pemda`, serta master data terkait.
- Konfigurasi: `bootstrap/app.php`, `config/app.php`, `config/session.php`, `routes/web.php`, `phpunit.xml`, `.env.example`, `.gitignore`, `public/.htaccess`, `README.md`.
- View: layout `app` & `auth`, halaman admin/lembaga, dasar hukum, master, pemda, smtp, update, auth, kop khusus, pegawai, sppd, surat tugas khusus, welcome.
- Seeder: `DatabaseSeeder`, `SmtpSeeder`.
