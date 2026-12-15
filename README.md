AlumniKu

Sistem Informasi Data Alumni

1. Deskripsi Aplikasi

AlumniKu merupakan aplikasi berbasis web sederhana yang digunakan untuk mengelola data alumni. Aplikasi ini menyediakan fitur untuk menampilkan, menambahkan, mengubah, menghapus, dan mencari data alumni.

2. Teknologi yang Digunakan

- PHP
- CodeIgniter 3
- MySQL
- Bootstrap 5
- XAMPP
- Visual Studio Code

3. Persyaratan Instalasi

Sebelum menjalankan aplikasi, pastikan perangkat sudah memiliki:
1. XAMPP.
2. PHP yang sesuai dengan CodeIgniter 3.
3. MySQL.
4. Browser seperti Google Chrome.
5. File source code AlumniKu.

4. Petunjuk Instalasi

1. Instal XAMPP pada komputer.
2. Ekstrak folder aplikasi AlumniKu.
3. Pindahkan folder AlumniKu ke dalam direktori "C:\xampp\htdocs".
4. Jalankan aplikasi XAMPP.
5. Aktifkan Apache dan MySQL.
6. Buka phpMyAdmin melalui browser dengan alamat "http://localhost/phpmyadmin".

5. Konfigurasi Database

1. Buka phpMyAdmin.
2. Buat database baru dengan nama "db_alumniku".
3. Pilih database tersebut.
4. Klik menu Import.
5. Pilih file "db_alumniku.sql".
6. Klik Import atau Go untuk memasukkan database.

Konfigurasi koneksi database terdapat pada file:
"application/config/database.php"

Pengaturan database:
- Hostname: localhost
- Username: root
- Password: kosong (pengaturan standar XAMPP)
- Database: db_alumniku
- Database Driver: mysqli

6. Cara Menjalankan Aplikasi

1. Pastikan Apache dan MySQL dalam keadaan aktif.
2. Buka browser.
3. Masukkan alamat berikut:
   "http://localhost/AlumniKu"
4. Halaman utama AlumniKu akan ditampilkan.
5. Pilih menu Data Alumni untuk melihat data.
6. Gunakan fitur tambah, edit, hapus, dan pencarian untuk mengelola data alumni.

7. Struktur Database

Nama database: "db_alumniku"

Nama tabel: "alumni"

Kolom tabel:

- id
- nama
- tahun_masuk
- tahun_lulus
- pekerjaan
- created_at

8. Fitur Aplikasi

- Dashboard
- Menampilkan data alumni
- Menambahkan data alumni
- Mengubah data alumni
- Menghapus data alumni
- Pencarian data alumni

9. Pengembang

Nama Aplikasi: AlumniKu
Jenis Aplikasi: Sistem Informasi Data Alumni
Framework: CodeIgniter 3

10. Sumber dan Penggunaan Bantuan

Dalam proses pengembangan aplikasi AlumniKu, pengembang menggunakan bantuan ChatGPT (OpenAI) sebagai pendukung dalam memahami konsep pemrograman, penyusunan kode, dan penyelesaian kendala selama proses pembuatan aplikasi.

Teknologi dan sumber yang digunakan:

1. CodeIgniter 3 sebagai framework aplikasi.
2. Bootstrap 5 sebagai framework antarmuka.
3. MySQL sebagai sistem pengelolaan database.
4. Dokumentasi resmi CodeIgniter: https://codeigniter.com/userguide3/
5. Dokumentasi resmi Bootstrap: https://getbootstrap.com/
6. ChatGPT (OpenAI) sebagai alat bantu pembelajaran dan pengembangan kode.

Seluruh kode yang digunakan dipelajari, disesuaikan, dan diperiksa kembali oleh pengembang agar dapat dipahami serta dijelaskan saat demonstrasi aplikasi.