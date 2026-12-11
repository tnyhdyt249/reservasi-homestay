# Sistem Informasi Reservasi Hotel & Homestay — Tonni Homstey

Aplikasi web sistem informasi reservasi hotel dan homestay berbasis **Laravel 13**, **MySQL**, dan **Bootstrap 5**. Aplikasi ini dirancang bergaya *company profile* yang mendigitalisasi proses pencarian ketersediaan kamar, pemesanan online (*anti-double booking*), pengelolaan data kamar, transaksi *check-in/check-out*, hingga pencetakan laporan okupansi dalam format PDF.

## Fitur Utama & Hak Akses (Role)
* **Tamu (`tamu`):** Registrasi mandiri, cek ketersediaan kamar berdasarkan tanggal, pemesanan kamar online dengan kode booking otomatis, dan pemantauan riwayat pada menu **Reservasi Saya**.
* **Resepsionis (`resepsionis`):** Mengelola status reservasi (*Confirmed*, *Check-In*, *Check-Out*, *Cancelled*) serta melihat dan mencetak **Laporan Okupansi Kamar** dalam format PDF.
* **Administrator (`admin`):** Mengelola data master kamar (CRUD kamar & unggah foto kamar) sekaligus memiliki seluruh akses operasional resepsionis.
* **Pengunjung Umum (`guest`):** Melihat profil penginapan, fasilitas, dan mengecek ketersediaan kamar tanpa login.

---

## Langkah-Langkah Instalasi

Pastikan komputer Anda sudah terinstal **PHP >= 8.2**, **Composer**, **Node.js & NPM**, serta **MySQL** (Laragon/XAMPP).

1. **Clone Repository / Ekstrak Proyek**
   ```bash
   git clone <url-repository-github-anda>
   cd tonni-homstey
