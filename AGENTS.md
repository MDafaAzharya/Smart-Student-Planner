<laravel-boost-guidelines>
# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.
</laravel-boost-guidelines>

<Project Guidelines>

# Smart Student Planner (SSP) — Pedoman Proyek

## 1. Gambaran Umum Proyek

Smart Student Planner (SSP) adalah aplikasi berbasis web yang dirancang untuk membantu mahasiswa mengelola dan mengorganisasi aktivitas akademik secara lebih efektif.

Sistem ini dikembangkan untuk mengatasi permasalahan mahasiswa dalam mengelola tugas, memantau tenggat waktu pengumpulan, menentukan prioritas pekerjaan, menyusun jadwal belajar, serta memantau aktivitas akademik.

SSP mengintegrasikan manajemen tugas, manajemen jadwal belajar, dan kalender akademik ke dalam satu platform sehingga mahasiswa dapat mengelola seluruh tanggung jawab akademiknya secara lebih terstruktur.

### Tujuan Utama
- Membantu mahasiswa mengorganisasi dan mengelola tugas akademik.
- Membantu mahasiswa memantau tenggat waktu dan status penyelesaian tugas.
- Membantu mahasiswa menyusun dan mengelola jadwal belajar mandiri.
- Menyediakan kalender terpusat untuk memantau aktivitas akademik.
- Membantu mahasiswa memahami beban akademik dan perkembangan aktivitas belajarnya.

## 2. Teknologi yang Digunakan

Project ini menggunakan teknologi berikut:

- **Framework:** Laravel 13
- **Backend:** PHP
- **Frontend:** Blade Template Engine
- **CSS Framework:** Bootstrap CSS
- **Database:** MySQL
- **Arsitektur:** Laravel MVC (Model-View-Controller)

Selalu prioritaskan teknologi dan konvensi yang sudah digunakan dalam project ini. Jangan menambahkan framework atau library baru tanpa alasan teknis yang jelas.

## 3. Hak Akses Pengguna (User Roles)

SSP memiliki dua jenis pengguna utama:

### 3.1 Mahasiswa (User)

Mahasiswa merupakan pengguna utama aplikasi.

Hak akses mahasiswa meliputi:
- Mengakses dashboard pribadi.
- Mengelola tugas akademik.
- Mengelola jadwal belajar.
- Mengelola dan memantau aktivitas akademik melalui kalender.
- Melihat ringkasan aktivitas dan perkembangan akademik.
- Mengelola informasi akademik pribadi.

### 3.2 Admin

Admin bertanggung jawab dalam pengelolaan akun pengguna.

Hak akses admin meliputi:
- Mengakses dashboard admin.
- Melihat daftar pengguna yang terdaftar.
- Membuat akun pengguna baru.
- Melihat detail informasi pengguna.
- Mengubah informasi pengguna.
- Menghapus akun pengguna.

Pastikan pembatasan hak akses diterapkan dengan benar. Mahasiswa tidak boleh mengakses fitur administratif tanpa izin yang sesuai.

## 4. Fitur Utama

### 4.1 Autentikasi (Authentication)

Sistem autentikasi digunakan untuk mengatur akses pengguna ke dalam aplikasi.

Fitur yang tersedia:
- Registrasi akun.
- Login dan logout.
- Lupa password.
- Reset password.
- Konfirmasi password.

Sistem harus melakukan validasi kredensial pengguna dan melindungi halaman yang membutuhkan autentikasi dari akses tidak sah.

### 4.2 Dashboard

Dashboard merupakan halaman utama yang menampilkan ringkasan aktivitas akademik mahasiswa.

Komponen yang ditampilkan meliputi:
- Total tugas.
- Jumlah tugas yang telah selesai.
- Jumlah tugas yang sedang dikerjakan.
- Jumlah tugas yang belum dikerjakan.
- Tenggat waktu tugas terdekat.
- Jadwal belajar hari ini.
- Ringkasan kalender akademik.
- Daftar mata kuliah.
- Ringkasan perkembangan belajar.

Dashboard harus menyajikan informasi penting secara ringkas dan mudah dipahami.

### 4.3 Manajemen Tugas (Task Management)

Fitur Manajemen Tugas digunakan untuk mencatat, mengorganisasi, dan memantau seluruh tugas akademik mahasiswa.

Informasi tugas meliputi:
- Nama tugas.
- Deskripsi tugas.
- Mata kuliah.
- Jenis tugas.
- Tempat pengumpulan.
- Tenggat waktu (deadline).
- Estimasi durasi pengerjaan.
- Catatan.
- Lampiran file tugas.
- File jawaban atau hasil pengerjaan.
- Status pengerjaan.

Fitur utama:
- Menambahkan tugas.
- Melihat daftar dan detail tugas.
- Mengubah informasi tugas.
- Menghapus tugas.
- Mengubah status pengerjaan.
- Mengunggah dan mengelola file tugas.
- Memfilter tugas berdasarkan mata kuliah.
- Mengelompokkan tugas berdasarkan tenggat waktu.

Kategori tugas berdasarkan waktu:
- Mendatang.
- Lalu.
- Terlambat.

Status tugas:
- Selesai.
- Proses.
- Belum.
- Terlambat.
- Mendesak.

### 4.4 Manajemen Jadwal Belajar (Study Schedule Management)

Fitur Manajemen Jadwal Belajar digunakan untuk membantu mahasiswa menyusun dan memantau aktivitas belajar mandiri.

Informasi jadwal belajar meliputi:
- Materi atau topik pembelajaran.
- Mata kuliah.
- Tanggal belajar.
- Estimasi durasi belajar.
- Status penyelesaian.

Fitur utama:
- Menambahkan jadwal belajar.
- Melihat daftar jadwal belajar.
- Mengubah informasi jadwal.
- Menghapus jadwal.
- Mengubah status penyelesaian jadwal.
- Memfilter jadwal berdasarkan mata kuliah.
- Memfilter jadwal berdasarkan status.

### 4.5 Kalender Akademik (Schedule)

Fitur Schedule mengintegrasikan tugas dan jadwal belajar ke dalam satu tampilan kalender.

Fitur utama:
- Menampilkan aktivitas akademik dalam bentuk kalender.
- Menyediakan tampilan mingguan dan bulanan.
- Menampilkan tenggat waktu pengumpulan tugas.
- Menampilkan jadwal belajar.
- Menampilkan kegiatan akademik dan ujian apabila didukung oleh struktur data yang diterapkan.
- Membedakan jenis aktivitas menggunakan warna.
- Memfilter aktivitas berdasarkan mata kuliah.
- Melihat detail aktivitas berdasarkan tanggal yang dipilih.
- Menampilkan daftar tenggat waktu yang akan datang.

Kalender harus mengambil dan menampilkan informasi yang relevan dari modul Manajemen Tugas dan Manajemen Jadwal Belajar.

### 4.6 Statistik dan Perkembangan Belajar (Statistics and Learning Progress)

Bagian statistik digunakan untuk membantu mahasiswa memahami beban tugas dan perkembangan aktivitas akademiknya.

Prioritaskan penggunaan data aktual yang tersimpan dalam database, bukan angka statis atau data yang ditulis secara langsung (hardcoded).

## 5. Pedoman Pengembangan

Ikuti pedoman berikut ketika mengembangkan atau memodifikasi aplikasi.

### 5.1 Backend dan Laravel
- Ikuti konvensi dan struktur Laravel 13.
- Gunakan arsitektur MVC secara tepat.
- Pastikan logika bisnis terorganisasi dengan baik.
- Gunakan Eloquent ORM untuk interaksi database apabila sesuai.
- Gunakan Form Request atau mekanisme validasi Laravel yang sesuai.
- Gunakan migration untuk perubahan struktur database.
- Gunakan named routes apabila diperlukan.
- Gunakan middleware untuk autentikasi dan otorisasi.
- Terapkan praktik keamanan Laravel.

### 5.2 Frontend dan Blade
- Gunakan Blade Components dan Layouts untuk membuat komponen UI yang dapat digunakan kembali.
- Gunakan Bootstrap CSS untuk styling dan tampilan responsif.
- Pertahankan struktur HTML yang bersih dan mudah dipelihara.
- Hindari duplikasi template Blade yang tidak diperlukan.
- Pastikan form menampilkan pesan validasi yang jelas.
- Pertahankan konsistensi desain antarhalaman.
- Pastikan aplikasi dapat digunakan pada desktop maupun perangkat mobile.

### 5.3 Database
- Gunakan MySQL sebagai database utama.
- Rancang tabel berdasarkan kebutuhan aplikasi.
- Gunakan primary key dan foreign key yang sesuai.
- Definisikan relasi antarmodel menggunakan Eloquent Relationships.
- Pastikan data yang berkaitan dengan pengguna terhubung dengan pemiliknya.
- Hindari duplikasi data yang tidak diperlukan.
- Gunakan database transaction apabila beberapa operasi saling berkaitan dan harus berhasil atau gagal secara bersamaan.

### 5.4 Keamanan Sistem
- Lakukan validasi terhadap setiap input pengguna.
- Lindungi aplikasi dari akses yang tidak memiliki izin.
- Pastikan pengguna hanya dapat mengakses dan mengubah data miliknya sendiri.
- Gunakan perlindungan CSRF dari Laravel.
- Jangan mengekspos password, kredensial sensitif, atau informasi pribadi.
- Validasi jenis dan ukuran file yang diunggah.
- Pastikan pengguna tidak dapat mengakses tugas, jadwal, dan data pribadi milik pengguna lain.

## 6. Instruksi Kerja AI Agent

Ketika mengerjakan project ini, AI Agent wajib mengikuti instruksi berikut:

1. Pahami struktur project yang sudah ada sebelum melakukan perubahan.
2. Periksa file yang berkaitan, seperti Model, Controller, Route, Migration, dan Blade Template sebelum mengembangkan fitur.
3. Ikuti konvensi penulisan kode dan pola penamaan yang sudah digunakan.
4. Gunakan kembali komponen, fungsi, dan implementasi yang sudah tersedia apabila memungkinkan.
5. Jangan membuat fungsi ganda apabila implementasi yang sudah ada dapat dikembangkan.
6. Jangan mengubah file atau fitur lain yang tidak berkaitan dengan permintaan.
7. Hindari penambahan dependensi yang tidak diperlukan dan solusi yang terlalu kompleks.
8. Pastikan fitur baru sesuai dengan struktur database dan arsitektur aplikasi.
9. Selalu pertimbangkan autentikasi, otorisasi, validasi, dan kepemilikan data pengguna.
10. Jelaskan keputusan implementasi yang penting serta identifikasi file yang dibuat atau diubah.

### Aturan Penting
- Jangan menganggap suatu fitur sudah tersedia hanya karena tercantum dalam dokumentasi proyek.
- Periksa codebase untuk mengetahui kondisi implementasi yang sebenarnya.
- Jangan mengarang nama kolom database, relasi, route, atau method tanpa memeriksa implementasi yang tersedia.
- Jangan menghapus fungsi yang sudah ada tanpa instruksi eksplisit.
- Apabila terdapat kebutuhan yang ambigu atau bertentangan dengan arsitektur saat ini, jelaskan permasalahannya sebelum melakukan perubahan besar.
- Utamakan implementasi yang sederhana, mudah dipelihara, dan dapat dikembangkan.

## 7. Metode Pengembangan

Project ini menggunakan metode pengembangan perangkat lunak Agile.

Pengembangan dilakukan secara bertahap melalui beberapa iterasi.

Setiap siklus pengembangan secara umum meliputi:

1. **Analisis Kebutuhan:** Memahami kebutuhan dan tujuan fitur.
2. **Perancangan:** Merencanakan struktur database, logika aplikasi, dan antarmuka pengguna.
3. **Implementasi:** Mengembangkan dan mengintegrasikan fitur.
4. **Pengujian:** Memastikan fitur berjalan sesuai kebutuhan dan mengidentifikasi kesalahan.
5. **Evaluasi:** Meninjau hasil implementasi dan mengumpulkan masukan.
6. **Iterasi:** Memperbaiki fitur yang sudah ada atau mengembangkan fitur berikutnya sesuai prioritas.

Utamakan pengembangan berdasarkan ruang lingkup MVP yang telah disepakati.

## 8. Ruang Lingkup dan Prioritas Proyek

Fokus utama SSP adalah manajemen tugas dan perencanaan aktivitas akademik pribadi mahasiswa.

Tiga modul utama aplikasi adalah:

1. Manajemen Tugas.
2. Manajemen Jadwal Belajar.
3. Kalender Akademik (Schedule).

Fitur autentikasi, dashboard, dan manajemen pengguna oleh admin merupakan fitur pendukung ketiga modul utama tersebut.

Jangan memperluas aplikasi menjadi sistem informasi akademik universitas (SIAKAD) secara keseluruhan. Pertahankan fokus pengembangan pada produktivitas pribadi mahasiswa dan pengelolaan aktivitas akademik.

## 9. Pallet Warna

- primer: #163A70
- sekunder: #38B6A0
- aksen: #F2B84B

---

**Nama Proyek:** Smart Student Planner (SSP)  
**Jenis Proyek:** Aplikasi Manajemen Produktivitas Akademik Berbasis Web  
**Metode Pengembangan:** Agile  
**Pengguna Utama:** Mahasiswa  
**Tujuan Utama:** Membantu mahasiswa mengelola tugas, jadwal belajar, dan tenggat waktu akademik melalui satu platform terintegrasi.


</Project Guidelines>