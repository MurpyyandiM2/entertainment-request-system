<p align="center">
  <img src="public/img/Logo%20Hotel%20Gran%20Mahakam.png" alt="Logo Hotel Gran Mahakam" width="220" style="margin-bottom: 15px;" />
</p>

<h1 align="center">Entertainment Request System — Hotel Gran Mahakam</h1>

<p align="center">
  <strong>Internal Digital Workflow & Fiscal Authorization System</strong><br>
  Digitalisasi formulir pengajuan entertainment hotel dengan alur persetujuan berjenjang (multi-tier approval workflow), ekspor laporan keuangan, dan notifikasi email otomatis.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-9.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 9" />
  <img src="https://img.shields.io/badge/PHP-%3E%3D8.1-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.1" />
  <img src="https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="Tailwind CSS" />
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL" />
  <img src="https://img.shields.io/badge/Security-Hardened-22c55e?style=for-the-badge&logo=cloudflare&logoColor=white" alt="Security Hardened" />
</p>

<p align="center">
  © 2026 <strong>Hotel Gran Mahakam Jakarta</strong>. Crafted by <strong>Murpyyandi Muslih</strong>.
</p>

---

## 📸 Antarmuka Sistem (Interface Showcase)

### 1. Portal Login Modern & Aman
Tampilan autentikasi minimalis dengan branding resmi Hotel Gran Mahakam, dilengkapi proteksi rate limiting (*brute force protection*) dan password visibility toggle.

<p align="center">
  <img src="docs/img/01-login-page.png" alt="Portal Login" width="100%" />
</p>

---

### 2. Dashboard Administrator
Pusat kontrol eksekutif untuk memantau ringkasan pengajuan real-time (Active Submission, Awaiting HOD, Acknowledged, Authorized, Declined), filter lintas departemen, dan akses cepat ke manajemen pengguna.

<p align="center">
  <img src="docs/img/02-admin-dashboard.png" alt="Dashboard Administrator" width="100%" />
</p>

---

### 3. Dashboard Staff & Departemen
Tampilan beranda yang disesuaikan secara dinamis dengan departemen pengguna yang sedang masuk, menyajikan riwayat pengajuan dokumen, status persetujuan, dan opsi pencetakan form resmi.

<p align="center">
  <img src="docs/img/03-staff-dashboard.png" alt="Dashboard Staff" width="100%" />
</p>

---

### 4. Laporan Rekapitulasi & Ekspor Excel (.xlsx)
Modul audit komprehensif untuk menyaring pengajuan entertainment berdasarkan rentang tanggal, status persetujuan, dan departemen, dilengkapi fitur satu-klik ekspor ke Microsoft Excel dengan sanitasi formula injection.

<p align="center">
  <img src="docs/img/04-report-export.png" alt="Laporan Rekapitulasi" width="100%" />
</p>

---

### 5. Manajemen Akses & Pengguna (User Management)
Pengelolaan akun internal terpusat dengan kendali hak akses 6 peran (Staff, HOD, FC, GM, Cost Control, Admin), konfigurasi gender untuk personalisasi sapaan email (`Mr.` / `Ms.`), serta fitur reset password instan.

<p align="center">
  <img src="docs/img/05-user-management.png" alt="Manajemen Akses Pengguna" width="100%" />
</p>

---

### 6. Formulir Pengajuan Digital (New Application)
Formulir input pengajuan interaktif dengan auto-formatting mata uang Rupiah, validasi tanggal pelaksanaan, rincian banquet/order items, dan estimasi penerimaan (expected revenue).

<p align="center">
  <img src="docs/img/06-create-request.png" alt="Form Pengajuan Digital" width="100%" />
</p>

---

## 📋 Deskripsi & Latar Belakang Sistem

Sistem Manajemen Entertainment Request berbasis web ini dirancang khusus untuk **Hotel Gran Mahakam** guna menggantikan proses manual berbasis kertas (*paperless office*). 

Sistem mengotomatisasi siklus hidup pengajuan biaya jamuan/hiburan bisnis hotel, mulai dari inisiasi pengajuan oleh staf operasional hingga otorisasi final oleh General Manager dan verifikasi Cost Control, dengan kepatuhan audit yang ketat serta notifikasi email real-time di setiap tahapan.

---

## ⚡ Alur Persetujuan Dokumen (Approval Workflow)

```mermaid
graph TD
    A[Staff / Pemohon] -->|1. Submit Request| B(Status: Pending)
    B -->|2. Notifikasi Email| C[Head of Department]
    C -->|Reject| R1[Status: Rejected / Ditolak HOD]
    C -->|Acknowledge| D(Status: Acknowledged)
    D -->|3. Notifikasi Email| E[Financial Controller]
    E -->|Reject| R2[Status: Rejected / Ditolak FC]
    E -->|Approve| F(Status: Approved)
    F -->|4. Persetujuan Final| G[General Manager]
    G -->|Reject| R3[Status: Rejected / Ditolak GM]
    G -->|Authorize| H(Status: Authorized)
    H -->|5. Audit & Arsip| I[Cost Control / Accounting]
```

1. **Pengajuan (Pending):** Staf mengisi form pengajuan digital. Dokumen mendapatkan nomor unik otomatis (contoh: `REQ/FO/10/26/0001`).
2. **Persetujuan HOD (Acknowledged):** Kepala departemen memeriksa detail keperluan dan estimasi revenue.
3. **Persetujuan FC (Approved):** Financial Controller memverifikasi anggaran dan kesesuaian fiskal.
4. **Otorisasi GM (Authorized):** General Manager memberikan wewenang final pelaksanaan entertainment.
5. **Pencatatan Cost Control:** Staf Cost Control mencatat realisasi biaya aktual setelah acara selesai.

---

## 🛡️ Arsitektur Keamanan & Standar Audit

Aplikasi telah melalui proses audit keamanan menyeluruh dan mematuhi standar keamanan aplikasi web modern:

- **100% Kebal SQL Injection:** Seluruh kueri basis data dibangun menggunakan Eloquent ORM dan PDO Prepared Statements (`?` parameter binding). Tidak ada penggunaan `whereRaw()`, `DB::raw()`, atau perangkaian string SQL manual.
- **Proteksi Brute Force & Rate Limiting:** Endpoint login dilindungi oleh middleware `throttle:5,1` (maksimal 5 percobaan gagal per menit).
- **Security Headers Lengkap:** Diperkuat melalui middleware khusus dengan:
  - `Content-Security-Policy (CSP)`
  - `X-Frame-Options: SAMEORIGIN` (Mencegah Clickjacking)
  - `X-Content-Type-Options: nosniff` (Mencegah MIME Sniffing)
  - `Referrer-Policy: strict-origin-when-cross-origin`
  - `Strict-Transport-Security (HSTS)`
  - `Permissions-Policy: geolocation=(), microphone=(), camera=()`
- **Dukungan Cloudflare Reverse Proxy:** Mengonfigurasi `TrustProxies` untuk memetakan header `CF-Connecting-IP` dan rentang IP resmi Cloudflare secara akurat.
- **Mitigasi CSV/Excel Formula Injection (CWE-1236):** Sanitasi karakter berisiko (`=`, `+`, `-`, `@`, `\t`, `\r`) pada seluruh sel laporan ekspor Excel sebelum file diunduh.
- **Proteksi CSRF:** Token CSRF divalidasi pada seluruh formulir mutasi data (`POST`, `PUT`, `DELETE`).

---

## 🚀 Teknologi yang Digunakan

- **Backend:** Laravel 9 (PHP >= 8.1)
- **Database:** MySQL / MariaDB
- **Frontend & Styling:** Tailwind CSS, Custom Glassmorphism UI, Blade Templates
- **Autentikasi:** Laravel Auth dengan Username & Bcrypt Password Hashing
- **Laporan & Ekspor:** Maatwebsite Excel (PhpSpreadsheet) & Browser Native Print Engine (Layout Standar A4)
- **Email Service:** Laravel Mailables dengan Integrasi SMTP

---

## 📘 Panduan Pengguna & Administrator

### 1. Hak Akses Berdasarkan Role

| Role | Akses Dashboard | Buat Pengajuan | Setujui / Tolak | Manajemen User | Ekspor Laporan |
| :--- | :---: | :---: | :---: | :---: | :---: |
| **Staff** | Departemen Sendiri | Ya | Tidak | Tidak | Tidak |
| **Head of Department (HOD)** | Departemen Sendiri | Ya | Ya (Tahap Acknowledge) | Tidak | Ya |
| **Financial Controller (FC)** | Seluruh Hotel | Ya | Ya (Tahap Approve) | Tidak | Ya |
| **General Manager (GM)** | Seluruh Hotel | Ya | Ya (Tahap Authorize) | Tidak | Ya |
| **Cost Control** | Seluruh Hotel | Ya | Ya (Record Cost) | Tidak | Ya |
| **Admin** | Admin Console | Ya | Ya (Super Admin) | Ya | Ya |

### 2. Notifikasi Email & Sapaan Sopan Santun (Honorific Prefix)
Sistem secara otomatis menyesuaikan tata krama sapaan di dalam email resmi sesuai pilihan **Gender** akun pengguna:
- **Male:** `"Dear Mr. [Nama Pengguna] ([Jabatan]),"`
- **Female:** `"Dear Ms. [Nama Pengguna] ([Jabatan]),"`

---

## ⚙️ Panduan Instalasi Lokal (Local Development)

### 1. Clone Repositori
```bash
git clone https://github.com/MurpyyandiM2/entertainment-request-system.git
cd entertainment-request-system
```

### 2. Install Dependensi Composer
```bash
composer install
```

### 3. Konfigurasi Environment File
Salin file template `.env.example` menjadi `.env`:
```bash
cp .env.example .env
php artisan key:generate
```

Sesuaikan konfigurasi database Anda di dalam file `.env`:
```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=entertainment_db
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Migrasi Database & Seeding
```bash
php artisan migrate --seed
```

### 5. Jalankan Server Pengembangan
```bash
php artisan serve
```
Aplikasi dapat diakses melalui browser di `http://127.0.0.1:8000`.

---

## 🌐 Panduan Deployment Server (Production)

### Metode 1: Deployment cPanel (Shared Hosting)
1. **Upload File Proyek:** Upload seluruh file aplikasi ke direktori di luar `public_html` (misal: `/home/username/entertainment-app`).
2. **Atur Document Root:** Arahkan Document Root domain atau subdomain ke folder `/home/username/entertainment-app/public`.
3. **Database Setup:** Buat database baru di cPanel **MySQL® Databases**, lalu import file database SQL via **phpMyAdmin**.
4. **Edit File `.env`:** Sesuaikan `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, dan kredensial database & SMTP.
5. **Set Izin Folder:** Pastikan folder `storage` dan `bootstrap/cache` memiliki permission `775` atau `755`.

### Metode 2: Deployment VPS Linux (Nginx + PHP-FPM)
```bash
# Set direktori & permission
sudo chown -R www-data:www-data /var/www/entertainment-app/storage /var/www/entertainment-app/bootstrap/cache
sudo chmod -R 775 /var/www/entertainment-app/storage /var/www/entertainment-app/bootstrap/cache

# Optimasi Cache Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 👥 Pengembang & Hak Cipta

- **Lead Developer:** [Murpyyandi Muslih](https://github.com/MurpyyandiM2)
- **Instansi:** Hotel Gran Mahakam, Jakarta Selatan
- **Lisensi:** Proprietary — Khusus untuk penggunaan internal Hotel Gran Mahakam.
