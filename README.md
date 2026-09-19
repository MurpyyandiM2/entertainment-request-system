# Entertainment Request System — Hotel Gran Mahakam
**Internal Management System** — Digitalisasi form pengajuan entertainment hotel dengan alur persetujuan berjenjang dan notifikasi email otomatis.

© 2026 Hotel Gran Mahakam. Dibuat oleh **Murpyyandi Muslih**. Hak cipta dilindungi undang-undang.

---

## 📋 Deskripsi Sistem
Sistem Manajemen Entertainment Request berbasis web ini dirancang khusus untuk **Hotel Gran Mahakam** guna menggantikan formulir pengajuan manual berbasis kertas. Sistem ini menyediakan alur persetujuan (approval workflow) digital yang terintegrasi dari **Staff → Head of Department (HOD) → Financial Controller (FC) → General Manager (GM) → Cost Control**.

---

## 🚀 Teknologi yang Digunakan
- **Backend:** Laravel 9 (PHP >= 8.1)
- **Database:** MySQL / MariaDB
- **Frontend:** Tailwind CSS, Blade Templates
- **Authentication:** Laravel Auth (Username-based Authentication)
- **Export & Document:** Maatwebsite Excel, Browser Print to PDF (Layout A4 Standard)
- **Notification:** Laravel Mailables (SMTP Integration)

---

## ✨ Fitur Utama Sistem

### 1. **Admin Dashboard & Visual Branding**
- Visual Header Admin elegan dengan **Logo Hotel Gran Mahakam**.
- 5 Kartu Ringkasan Real-Time: Total Pengajuan, Menunggu, Disetujui, Ditolak, dan Total User.
- Widget Tabel **8 Pengajuan Terbaru** untuk pemantauan cepat.

### 2. **Manajemen User Terpusat (Administrator)**
- Pengelolaan pengguna terpusat melalui menu `/admin/users`.
- Pengaturan **6 Role**: `staff`, `Head of Department`, `Financial Controller`, `General Manager`, `Cost Control`, `Admin`.
- Pengisian **Email Pengguna** untuk pengiriman notifikasi otomatis.
- Pengisian **Gender / Jenis Kelamin** (`Male` / `Female`) untuk penentuan sapaan kehormatan otomatis (`Mr.` / `Ms.`) di email notifikasi.
- Fitur **Reset Password** pengguna ke default (`123456`).

### 3. **Alur Persetujuan Berjenjang (Approval Workflow)**
- Persetujuan Berjenjang:
  1. **Pengajuan (Pending)** oleh Staff.
  2. **Persetujuan HOD (Acknowledged)** oleh Head of Department.
  3. **Persetujuan FC / GM (Approved & Authorized)** oleh Financial Controller / General Manager.
- **Pencatatan Penolakan Spesifik:** Jika pengajuan ditolak, status penolakan akan menampilkan pejabat penolak pada kolomnya (`Ditolak oleh HOD`, `Ditolak oleh FC`, atau `Ditolak oleh GM`).

### 4. **Notifikasi Email Otomatis & Dynamic Gender Prefix**
- Notifikasi email otomatis pada setiap titik kritis alur pengajuan.
- Membaca gender penerima secara otomatis:
  - **Male** → `Dear Mr. [Nama] ([Role]),`
  - **Female** → `Dear Ms. [Nama] ([Role]),`
- **Format Kalimat Approval Baru:** Menyertakan informasi pengaju secara spesifik (`"submitted by [Nama Pengaju], which has been approved by the Head of Department (HOD)..."`).
- Penyesuaian gaya teks `Document No.` yang seragam dengan bidang lain (ukuran font 14px dan warna teks serasi).

### 5. **Preview Email Real-Time (Developer & Verification)**
- Route preview email dinamis yang mengambil data pengajuan **terbaru** (`latest('id')->first()`) dari database:
  - `/email-preview/new-request` — Preview tampilan email pengajuan baru ke HOD.
  - `/email-preview/approval` — Preview tampilan email persetujuan HOD ke FC.

### 6. **Laporan & Export Excel**
- Filter Laporan berdasarkan Status, Tanggal Pengajuan, dan Departemen.
- Export data laporan ke file Excel (`.xlsx`) dengan styling tabel dan warna status.

### 7. **Cetak PDF Resmi**
- Format cetak A4 profesional dengan logo dan header resmi Hotel Gran Mahakam.
- Menampilkan nama lengkap user masing-masing pejabat (**Prepared by**, **Acknowledged by HOD**, **Approved by FC**, **Authorized by GM**, **Recorded by Cost Control**) beserta tanggal & jam tanda tangan.

---

## 📘 Panduan Detail Administrator (Admin Guide)

Sebagai Administrator, Anda memiliki akses penuh untuk mengelola pengguna dan memantau seluruh sistem.

### 1. Akses & Login Admin
1. Buka aplikasi di browser dan masuk dengan akun Admin (Role: `Admin`).
2. Setelah berhasil login, Anda akan diarahkan ke **Admin Dashboard**.

### 2. Pengelolaan User (Manajemen User)
Buka menu **Manajemen User** pada navbar atas atau via URL `/admin/users`.

- **Menambah User Baru:**
  1. Klik tombol **+ Add New User**.
  2. Isi **Nama Lengkap**, **Username** (digunakan untuk login), **Email** (digunakan untuk menerima notifikasi email), **Department**, **Gender** (`Male` / `Female`), dan **Role**.
  3. *(Opsional)* Isi password, atau biarkan kosong agar sistem memberikan password default `123456`.
  4. Klik **Save User**.

- **Mengubah Data User & Gender:**
  1. Pada tabel user, klik tombol **Edit** pada baris user yang ingin diubah.
  2. Perbarui Nama, Username, Email, Department, Gender (`Male` / `Female`), atau Role.
  3. Jika ingin mengubah password user, isi kolom **New Password** (atau kosongkan jika password tidak diubah).
  4. Klik **Save Changes**.

- **Reset Password User:**
  1. Jika pengguna lupa password, klik tombol **Reset PW** di baris user tersebut.
  2. Password pengguna akan direset secara otomatis menjadi `123456`.

- **Menghapus User:**
  1. Klik tombol **Hapus** pada baris user (Anda tidak dapat menghapus akun Anda sendiri yang sedang terhubung).
  2. Konfirmasi penghapusan data.

### 3. Pemantauan & Laporan
- Gunakan **Dashboard** untuk memantau ringkasan statistik terkini.
- Gunakan menu **Report** untuk memfilter pengajuan berdasarkan rentang tanggal atau departemen, lalu klik tombol **Export Excel** untuk mengunduh laporan format `.xlsx`.

---

## 📧 Panduan Konfigurasi & Pengujian Email (Mail Setup)

Sistem menggunakan SMTP Laravel untuk mengirimkan email notifikasi.

### 1. Alur Pengiriman Email Notifikasi
- **Pengajuan Baru Dibuat:** Email dikirimkan ke pengguna dengan role `Head of Department` sesuai departemen pengaju.
- **Persetujuan HOD (Acknowledged):** Email notifikasi dikirimkan ke `Financial Controller` memberitahukan bahwa pengajuan telah disetujui HOD dan siap diperiksa.

### 2. Pengisian Email & Gender pada Manajemen User
> [!IMPORTANT]
> Agar notifikasi email terkirim dengan sebutan sapaan yang benar (`Mr.` / `Ms.`), pastikan akun user berwenang (**HOD**, **FC**, **GM**) telah memiliki alamat email dan pilihan **Gender** yang valid di menu **Manajemen User**.

### 3. Konfigurasi Mail pada File `.env`

Buka file `.env` di root proyek dan sesuaikan konfigurasi sesuai penyedia layanan mail yang digunakan:

#### A. Menggunakan cPanel Webmail / Official SMTP Hotel Gran Mahakam:
```ini
MAIL_MAILER=smtp
MAIL_HOST=mail.granmahakam.com
MAIL_PORT=465
MAIL_USERNAME=entertainment-request@granmahakam.com
MAIL_PASSWORD=your_email_password
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS="entertainment-request@granmahakam.com"
MAIL_FROM_NAME="Entertainment Request - Hotel Gran Mahakam"
```

#### B. Menggunakan Gmail SMTP:
```ini
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="your_email@gmail.com"
MAIL_FROM_NAME="Entertainment Request - Hotel Gran Mahakam"
```

#### C. Menggunakan Mailtrap / Mailpit (Untuk Testing Lokal):
```ini
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="no-reply@granmahakam.com"
MAIL_FROM_NAME="Entertainment Request System"
```

---

## 🌐 Panduan Deploy Website (Deployment Guide)

Berikut adalah panduan langkah demi langkah untuk melakukan deploy aplikasi ini ke server hosting/VPS.

### Persyaratan Server (Server Requirements)
- PHP >= 8.1
- Extension PHP: `BCMath`, `Ctype`, `Fileinfo`, `JSON`, `Mbstring`, `OpenSSL`, `PDO`, `Tokenizer`, `XML`, `GD` / `Zip` (untuk export Excel)
- Web Server: Apache atau Nginx
- Database: MySQL >= 5.7 atau MariaDB >= 10.2

---

### Metode 1: Deployment di cPanel (Shared Hosting)

1. **Persiapkan Archive File:**
   - Compress/ZIP seluruh folder proyek `entertainment-app` (sertakan folder `vendor`).

2. **Upload & Ekstrak File:**
   - Login ke cPanel → Buka **File Manager**.
   - Upload file ZIP di luar folder `public_html` (misalnya di root user `/home/username/entertainment-app`).
   - Ekstrak file ZIP tersebut.

3. **Pengaturan Document Root (Public Folder):**
   - Di cPanel, buka **Domains** atau **Subdomains**.
   - Ubah **Document Root** domain/subdomain agar mengarah ke folder `public` aplikasi:
     `/home/username/entertainment-app/public`

4. **Buat Database & Import Data:**
   - Di cPanel, buka **MySQL® Databases** → Buat database baru (misal: `user_entertainment`) dan buat user database dengan hak akses full.
   - Buka **phpMyAdmin** → Select database baru → Import file SQL database proyek Anda.

5. **Jalankan Migration Database (Gender Column):**
   - Jika melakukan update dari versi lama, jalankan perintah migration atau tambahkan kolom `gender` (VARCHAR 255, default `'Male'`) pada tabel `users`.

6. **Konfigurasi File `.env`:**
   - Edit file `.env` di folder proyek `/home/username/entertainment-app/.env`:
     ```ini
     APP_NAME="Entertainment Request"
     APP_ENV=production
     APP_KEY=base64:YourGeneratedAppKeyHere=
     APP_DEBUG=false
     APP_URL=https://entertainment.granmahakam.com

     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=user_entertainment
     DB_USERNAME=user_dbuser
     DB_PASSWORD=your_database_password

     # Konfigurasi Mail SMTP
     MAIL_MAILER=smtp
     MAIL_HOST=mail.granmahakam.com
     MAIL_PORT=465
     MAIL_USERNAME=entertainment-request@granmahakam.com
     MAIL_PASSWORD=your_email_password
     MAIL_ENCRYPTION=ssl
     MAIL_FROM_ADDRESS="entertainment-request@granmahakam.com"
     MAIL_FROM_NAME="Hotel Gran Mahakam"
     ```

7. **Set Hak Akses (Permissions):**
   - Pastikan folder `storage` dan `bootstrap/cache` memiliki permission `775` atau `755` agar aplikasi dapat menulis log dan cache.

---

### Metode 2: Deployment di VPS Linux (Nginx / Apache + SSH)

1. **Clone / Upload Source Code:**
   ```bash
   cd /var/www
   git clone <repository-url> entertainment-app
   cd entertainment-app
   ```

2. **Install Dependencies via Composer:**
   ```bash
   composer install --no-dev --optimize-autoloader
   ```

3. **Setup Environment & Application Key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi Database & Jalankan Migration:**
   Edit file `.env` untuk mengatur `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `APP_ENV=production`, `APP_DEBUG=false`, dan kredensial Mail SMTP.
   ```bash
   php artisan migrate --force
   ```

5. **Optimasi Cache Laravel:**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

6. **Set Permission Storage & Cache:**
   ```bash
   chown -R www-data:www-data /var/www/entertainment-app/storage /var/www/entertainment-app/bootstrap/cache
   chmod -R 775 /var/www/entertainment-app/storage /var/www/entertainment-app/bootstrap/cache
   ```

7. **Konfigurasi Nginx Server Block:**
   ```nginx
   server {
       listen 80;
       server_name entertainment.granmahakam.com;
       root /var/www/entertainment-app/public;

       add_header X-Frame-Options "SAMEORIGIN";
       add_header X-Content-Type-Options "nosniff";

       index index.php;

       charset utf-8;

       location / {
           try_files $uri $uri/ /index.php?$query_string;
       }

       location = /favicon.ico { access_log off; log_not_found off; }
       location = /robots.txt  { access_log off; log_not_found off; }

       error_page 404 /index.php;

       location ~ \.php$ {
           fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
           fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
           include fastcgi_params;
       }

       location ~ /\.(?!well-known).* {
           deny all;
       }
   }
   ```

8. **Restart Nginx:**
   ```bash
   sudo systemctl restart nginx
   ```

---

## 🛠 Troubleshooting Sering Ditemui

1. **Email Notifikasi Tidak Terkirim:**
   - Pastikan alamat email pengguna telah diisi pada menu **Manajemen User**.
   - Cek kredensial SMTP di `.env` (Host, Port, Username, Password).
   - Periksa file log di `storage/logs/laravel.log` untuk melihat pesan galat pengiriman email.

2. **Sapaan Email Notifikasi Menampilkan "Mr." Padahal Penerima Perempuan:**
   - Buka menu **Manajemen User** (`/admin/users`) → Klik **Edit** pada akun pengguna → Ubah pilihan **Gender** menjadi `Female (Ms.)` → Klik **Save Changes**.

3. **Error Permission Denied pada Storage:**
   - Jalankan `chmod -R 775 storage bootstrap/cache` di server.

4. **Halaman Blank / 500 Internal Server Error:**
   - Pastikan `php artisan key:generate` telah dijalankan.
   - Periksa versi PHP server (minimal PHP 8.1).
   - Cek `storage/logs/laravel.log` untuk membaca detail pesan error.

---

## 📞 Kontak & Pengembang
- **Pengembang:** Murpyyandi Muslih
- **Organisasi:** Hotel Gran Mahakam
- **Hak Cipta:** © 2026 Hotel Gran Mahakam. All rights reserved.