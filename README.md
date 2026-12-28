<p align="center">
    <img src="public/assets/logo/SSP-Main-Logo.png" width="180" alt="Smart Student Planner Logo">
</p>

<h1 align="center">Smart Student Planner (SSP)</h1>

<p align="center">
    Aplikasi web manajemen produktivitas akademik untuk membantu mahasiswa mengorganisasi tugas, jadwal belajar mandiri, dan tenggat waktu akademik dalam satu platform terintegrasi.
</p>

---

## Tentang Aplikasi

**Smart Student Planner (SSP)** adalah aplikasi berbasis web yang dibangun menggunakan **Laravel 13** dengan arsitektur **MVC**. Aplikasi ini dirancang untuk mengatasi permasalahan mahasiswa dalam memantau deadline tugas atau ujian, menyusun jadwal belajar mandiri, serta melihat seluruh aktivitas akademik dalam satu kalender terpusat.

SSP memisahkan hak akses menjadi dua peran utama:
- **Mahasiswa (`user`)**: Mengelola mata kuliah, tugas, jadwal belajar, kalender akademik, serta profil pribadi.
- **Administrator (`admin`)**: Memantau pertumbuhan pengguna terdaftar dan mengelola akun pengguna (mahasiswa maupun admin).

---

## Fitur Utama

### Akses Umum (Autentikasi)
- **Login & Register:** Masuk atau mendaftar akun baru menggunakan email dan password.
- **Login / Register Google:** Autentikasi cepat menggunakan akun Google.
- **Lupa & Reset Password:** Mengirim link reset password ke email untuk mengganti password baru.

### Akses Mahasiswa (`user`)
- **Dashboard:** Menampilkan ringkasan status tugas, deadline terdekat, jadwal hari ini, dan daftar mata kuliah.
- **Master Data Mata Kuliah:** Mengelola daftar mata kuliah pribadi mahasiswa.
- **Manajemen Tugas:** Mencatat, memfilter, mengunggah lampiran/jawaban, serta memantau status dan deadline tugas.
- **Manajemen Jadwal Belajar:** Menyusun jadwal belajar mandiri per mata kuliah dan menandai progres penyelesaiannya.
- **Schedule (Kalender Akademik):** Menampilkan gabungan tugas dan jadwal belajar dalam tampilan kalender serta daftar deadline mendatang.
- **Profil Pengguna:** Mengubah informasi pribadi (nama, pekerjaan, no. telepon, institusi, email) dan foto profil.

### Akses Admin (`admin`)
- **Dashboard Admin:** Menampilkan total akun, jumlah akun per role (`admin` dan `user`), serta grafik pertambahan pendaftar harian.
- **Management User:** Melihat daftar akun, menambah akun baru (`user` atau `admin`), dan menghapus akun.

---

## Teknologi yang Digunakan

- **Backend:** PHP `^8.3`, Laravel Framework `^13.17` (MVC & Eloquent ORM)
- **Frontend:** Laravel Blade Template, Bootstrap `5.3.3`, jQuery `3.7.1`, Vanilla JavaScript
- **Tabel & Visualisasi Data:**
  - [Yajra Laravel DataTables](https://github.com/yajra/laravel-datatables) (`yajra/laravel-datatables-oracle ^13.3`) + DataTables `2.1.8`
  - [Chart.js](https://www.chartjs.org/) (`4.4.6`)
- **Autentikasi Pihak Ketiga:** Laravel Socialite (`laravel/socialite ^5.33`) untuk Google OAuth
- **Database:** MySQL (didukung juga SQLite untuk development lokal)

---

## Prasyarat Sistem

Pastikan perangkat Anda sudah terpasang:
- **PHP >= 8.3**
- **Composer**
- **MySQL** (misalnya pakai web server Laragon / XAMPP) atau **SQLite**
- **Git**

---

## Cara Instalasi dari GitHub

### 1. Clone Repository
```bash
git clone https://github.com/MDafaAzharya/Smart-Student-Planner.git
cd Smart-Student-Planner
```

### 2. Install Dependensi PHP
```bash
composer install
```

### 3. Salin File Environment & Generate App Key
```bash
cp .env.example .env
php artisan key:generate
```
> Di Windows PowerShell atau Command Prompt, Anda dapat menggunakan `copy .env.example .env`.

### 4. Konfigurasi Database di `.env`
Sesuaikan koneksi database di file `.env` (contoh menggunakan MySQL):
```env
APP_NAME="Smart Student Planner"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smart_student_planner
DB_USERNAME=root
DB_PASSWORD=
```
Pastikan database `smart_student_planner` sudah dibuat terlebih dahulu di MySQL Anda.

### 5. (Opsional) Konfigurasi Google OAuth & Email Reset Password
Jika ingin menggunakan login Google dan pengiriman email reset password, isi variabel berikut di `.env`:
```env
GOOGLE_CLIENT_ID=your-google-client-id
GOOGLE_CLIENT_SECRET=your-google-client-secret
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback

MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-mail-username
MAIL_PASSWORD=your-mail-password
MAIL_FROM_ADDRESS="no-reply@ssp.test"
MAIL_FROM_NAME="${APP_NAME}"
```
> Tanpa konfigurasi SMTP, `MAIL_MAILER=log` akan menyimpan email reset password ke `storage/logs/laravel.log`.

### 6. Jalankan Migrasi & Seeder
```bash
php artisan migrate
```
Jika ingin langsung mengisi akun demo (`mahasiswa@ssp.test` dan `admin@ssp.test` dengan password default `password`):
```bash
php artisan db:seed
```

### 7. Buat Storage Symlink & Jalankan Server
```bash
php artisan storage:link
php artisan serve
```
Buka aplikasi melalui browser di:
```text
http://localhost:8000
```

---

## Akun Demo (Jika Menjalankan `db:seed`)

| Role | Email | Password |
| :--- | :--- | :--- |
| **Mahasiswa (`user`)** | `mahasiswa@ssp.test` | `password` |
| **Admin (`admin`)** | `admin@ssp.test` | `password` |
