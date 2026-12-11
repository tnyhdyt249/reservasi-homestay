# Sistem Informasi Reservasi Hotel & Homestay — Tonni Homstey
**Nama**: Tonni Hidayat |**NIM**: 231011403521 |**Kelas**: 07TPLP023


# Deskripsi
Aplikasi web sistem informasi reservasi hotel dan homestay berbasis **Laravel 13**, **MySQL**, dan **Bootstrap 5**. Aplikasi ini dirancang bergaya *company profile* yang mendigitalisasi proses pencarian ketersediaan kamar, pemesanan online (*anti-double booking*), pengelolaan data kamar, transaksi *check-in/check-out*, hingga pencetakan laporan okupansi dalam format PDF.

## Fitur Utama & Hak Akses (Role)
* **Tamu (`tamu`):** Registrasi mandiri, cek ketersediaan kamar berdasarkan tanggal, pemesanan kamar online dengan kode booking otomatis, dan pemantauan riwayat pada menu **Reservasi Saya**.
* **Resepsionis (`resepsionis`):** Mengelola status reservasi (*Confirmed*, *Check-In*, *Check-Out*, *Cancelled*) serta melihat dan mencetak **Laporan Okupansi Kamar** dalam format PDF.
* **Administrator (`admin`):** Mengelola data master kamar (CRUD kamar & unggah foto kamar) sekaligus memiliki seluruh akses operasional resepsionis.
* **Pengunjung Umum (`guest`):** Melihat profil penginapan, fasilitas, dan mengecek ketersediaan kamar tanpa login.

---

## Langkah-Langkah Instalasi

Pastikan perangkat Anda sudah terinstal **PHP >= 8.2**, **Composer**, **Node.js & NPM**, serta **MySQL** (Laragon/XAMPP).

1. **Instal Dependensi PHP dan Frontend**
   ```bash
   composer install
   npm install && npm run build
   ```

2. **Salin dan Konfigurasi File `.env`**
   ```bash
   cp .env.example .env
   ```
   Buka file `.env` dan sesuaikan pengaturan database MySQL Anda:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=tonni_homstey
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. **Generate Key Aplikasi dan Tautan Penyimpanan (`Storage Link`)**
   ```bash
   php artisan key:generate
   php artisan storage:link
   ```

4. **Migrasi Database dan Seeder Data Awal**
   Buat database kosong bernama `tonni_homstey` di MySQL/phpMyAdmin, lalu jalankan:
   ```bash
   php artisan migrate --seed
   ```

5. **Jalankan Server Lokal**
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui browser pada alamat `http://127.0.0.1:8000`.

---

## Akun Login Contoh (Setiap Role)

Gunakan akun berikut pada halaman `/login` untuk menguji setiap hak akses pengguna:

| Role | Nama Pengguna | Email | Password |
| :--- | :--- | :--- | :--- |
| **Administrator** | Administrator | `admin@tonnihomstey.com` | `password` |
| **Resepsionis** | Resepsionis Pagi | `resepsionis@tonnihomstey.com` | `password` |
| **Tamu** | Budi Tamu | `tamu@tonnihomstey.com` | `password` |

*(Catatan: Pengunjung juga dapat membuat akun tamu baru secara mandiri melalui halaman `/register`).*
