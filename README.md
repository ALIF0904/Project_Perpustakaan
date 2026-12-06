# E-Library SMPN 3 Pekalongan

## Deskripsi
E-Library SMPN 3 Pekalongan merupakan aplikasi sistem informasi perpustakaan berbasis web yang dikembangkan untuk membantu pengelolaan administrasi perpustakaan sekolah, mulai dari pengelolaan buku, anggota, hingga transaksi peminjaman dan pengembalian.

## Fitur Utama
- **Dashboard** – Menampilkan ringkasan informasi perpustakaan.
- **Manajemen Buku** – Mengelola data buku dan stok buku.
- **Manajemen Anggota** – Mengelola data anggota perpustakaan.
- **Sirkulasi Buku** – Mengelola transaksi peminjaman dan pengembalian.
- **Perpanjangan Peminjaman** – Memfasilitasi perpanjangan masa peminjaman.
- **Riwayat Sirkulasi** – Menyimpan data transaksi pengembalian.
- **Laporan Sirkulasi** – Menampilkan dan mencetak laporan transaksi.

## Teknologi yang Digunakan
- PHP Native
- MySQL
- HTML, CSS, dan JavaScript
- Bootstrap
- AdminLTE
- jQuery
- Laragon sebagai local development environment

## Persyaratan
- PHP
- MySQL atau MariaDB
- Laragon atau XAMPP
- Browser

## Cara Instalasi dan Menjalankan

1. Clone repository:
   ```bash
   git clone https://github.com/ALIF0904/Project_Perpustakaan.git
   ```

2. Pindahkan folder project ke:
   ```text
   C:\laragon\www\
   ```

3. Jalankan Laragon dan aktifkan Apache serta MySQL.

4. Buka phpMyAdmin melalui:
   ```text
   http://localhost/phpmyadmin
   ```

5. Buat database sesuai konfigurasi pada file koneksi aplikasi.

6. Import file database SQL yang disediakan.

7. Sesuaikan konfigurasi database pada:
   ```text
   inc/koneksi.php
   ```

8. Jalankan aplikasi melalui browser:
   ```text
   http://localhost/perpustakaan-main/
   ```

## Developer
Moh. Fachri Alif


* Tampilan Login

Login dengan
username : admin
password : admin

![image](https://github.com/ALIF0904/Project_Perpustakaan/blob/ec328cbe35f4a904423fdd80145670c5d7cbefbb/Screenshots/Login.png)


* Tampilan Dashboard

 ![image](https://github.com/ALIF0904/Project_Perpustakaan/blob/84a85d8d43a5517a50616dcc20dba96d8d87f942/Screenshots/Dashboard.png)

 
* Tampilan Data Buku

![image](https://github.com/ALIF0904/Project_Perpustakaan/blob/84a85d8d43a5517a50616dcc20dba96d8d87f942/Screenshots/Data%20Buku.png)
![image](https://github.com/ALIF0904/Project_Perpustakaan/blob/84a85d8d43a5517a50616dcc20dba96d8d87f942/Screenshots/Tambah%20Buku.png)



* Tampilan Data Anggota

![image](https://github.com/ALIF0904/Project_Perpustakaan/blob/84a85d8d43a5517a50616dcc20dba96d8d87f942/Screenshots/Data%20Anggota.png)
![image](https://github.com/ALIF0904/Project_Perpustakaan/blob/84a85d8d43a5517a50616dcc20dba96d8d87f942/Screenshots/Tambah%20Anggota.png)
![image](https://github.com/ALIF0904/Project_Perpustakaan/blob/84a85d8d43a5517a50616dcc20dba96d8d87f942/Screenshots/Print%20Anggota.png)



* Tampilan Sirkulasi

![image](https://github.com/ALIF0904/Project_Perpustakaan/blob/84a85d8d43a5517a50616dcc20dba96d8d87f942/Screenshots/Sirkulasi.png)
![image](https://github.com/ALIF0904/Project_Perpustakaan/blob/84a85d8d43a5517a50616dcc20dba96d8d87f942/Screenshots/Tambah%20Sirkulasi.png)


* Tampilan Laporan Sirkulasi

![image](https://user-images.githubusercontent.com/70128349/224611522-ec88068a-0dc8-4d3f-8485-a9e880036f2e.png)
![image](https://github.com/ALIF0904/Project_Perpustakaan/blob/84a85d8d43a5517a50616dcc20dba96d8d87f942/Screenshots/Print%20Sirkulasi.png)
